<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ExpenseComponent extends Component
{
    use WithPagination;

    // Campos del formulario
    public $expense_id;
    public $amount;
    public $reason = 'otros gastos';
    public $artesano_id;
    
    // Bandera para la interfaz
    public $isEditMode = false;

    // Campos de filtros de búsqueda
    public $filter_artesano;
    public $filter_date_from;
    public $filter_date_to;

    protected $rules = [
        'amount' => 'required|numeric|min:0.1',
        'reason' => 'nullable|string|max:255',
        'artesano_id' => 'required|exists:users,id',
    ];

    public function mount()
    {
        $this->filter_date_from = now()->startOfMonth()->format('Y-m-d');
        $this->filter_date_to = now()->endOfMonth()->format('Y-m-d');
    }

    public function updatedFilterArtesano() { $this->resetPage(); }
    public function updatedFilterDateFrom() { $this->resetPage(); }
    public function updatedFilterDateTo() { $this->resetPage(); }

    // --- MÉTODOS CRUD ---
    public function save()
    {
        $this->validate();

        if ($this->isEditMode) {
            $expense = Expense::findOrFail($this->expense_id);
            $expense->update([
                'artesano_id' => $this->artesano_id,
                'amount' => $this->amount,
                'reason' => empty($this->reason) ? 'otros gastos' : $this->reason,
            ]);
            session()->flash('message', 'Pago actualizado exitosamente.');
        } else {
            Expense::create([
                'user_id' => Auth::id(),
                'artesano_id' => $this->artesano_id,
                'amount' => $this->amount,
                'reason' => empty($this->reason) ? 'otros gastos' : $this->reason,
            ]);
            session()->flash('message', 'Pago registrado exitosamente.');
        }
        
        $this->cancelEdit();
    }

    public function edit($id)
    {
        $expense = Expense::findOrFail($id);
        $this->expense_id = $expense->id;
        $this->artesano_id = $expense->artesano_id;
        $this->amount = $expense->amount;
        $this->reason = $expense->reason;
        
        $this->isEditMode = true;
    }

    public function delete($id)
    {
        Expense::findOrFail($id)->delete();
        session()->flash('message', 'Registro eliminado correctamente.');
    }

    public function cancelEdit()
    {
        $this->reset(['amount', 'artesano_id', 'expense_id', 'isEditMode']);
        $this->reason = 'otros gastos';
    }

    // --- HELPER PARA FILTROS ---
    private function getFilteredQuery()
    {
        $query = Expense::with(['user', 'artesano']);

        if ($this->filter_artesano) {
            $query->where('artesano_id', $this->filter_artesano);
        }
        if ($this->filter_date_from) {
            $query->whereDate('created_at', '>=', $this->filter_date_from);
        }
        if ($this->filter_date_to) {
            $query->whereDate('created_at', '<=', $this->filter_date_to);
        }

        return $query->latest();
    }

    // --- MÉTODOS DE EXPORTACIÓN ---
    public function exportExcel()
    {
        $expenses = $this->getFilteredQuery()->get();
        $csvData = "Fecha,Pagado A (Artesano),Motivo,Registrado Por,Monto\n";
        
        foreach ($expenses as $e) {
            $fecha = $e->created_at->format('d/m/Y H:i');
            $artesano = $e->artesano ? $e->artesano->name : 'N/A';
            $monto = number_format($e->amount, 2, '.', '');
            $csvData .= "{$fecha},{$artesano},{$e->reason},{$e->user->name},{$monto}\n";
        }

        return response()->streamDownload(function () use ($csvData) {
            echo "\xEF\xBB\xBF"; 
            echo $csvData;
        }, 'reporte_caja_gastos.csv');
    }

    public function exportPDF()
    {
        $expenses = $this->getFilteredQuery()->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.expenses', compact('expenses'));
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'reporte_caja_gastos.pdf');
    }

    public function render()
    {
        $artesanos = User::all();
        
        // 1. Obtenemos la consulta con los filtros aplicados
        $query = $this->getFilteredQuery();
        
        // 2. Calculamos el total dinámico (suma de montos) ANTES de la paginación
        $totalExpenses = $query->sum('amount');

        // 3. Paginamos los resultados de forma normal
        $expenses = $query->paginate(10);
        
        return view('livewire.expense-component', [
            'expenses' => $expenses,
            'artesanos' => $artesanos,
            'totalExpenses' => $totalExpenses // Enviamos esta nueva variable a la vista
        ])->layout('layouts.app');
    }
}