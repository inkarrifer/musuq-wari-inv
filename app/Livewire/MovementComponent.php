<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Movement;
use App\Models\Product;
use App\Models\User;
use Livewire\Attributes\Layout;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\WithPagination; // NUEVO 1: Importar Paginación

#[Layout('layouts.app')]
class MovementComponent extends Component
{
    use WithPagination; // NUEVO 2: Usar Paginación

    public $perPage = 10; // NUEVO 3: Variable de cantidad por página

    public $type = 'entry', $quantity, $unit_cost, $unit_price, $provider, $comments;
    
    public $target_user_id; 
    public $product_id;
    public $search_product = ''; 
    public $selected_product_name = '';
    public $movement_id; // <-- Nueva variable
    
    // Nueva variable para controlar si mostramos la lista tipo Combo Box
    public $showDropdown = false; 

    public function mount()
    {
        $this->target_user_id = auth()->id();
    }

    public function updatedTargetUserId()
    {
        $this->resetProduct();
        $this->resetPage(); // NUEVO 4: Volver a la página 1 si el Admin cambia de dueño
    }

    // NUEVO 5: Volver a la página 1 si cambias la cantidad a mostrar
    public function updatedPerPage() 
    { 
        $this->resetPage(); 
    }

    // Cada vez que escribes algo, automáticamente se abre la lista de sugerencias
    public function updatedSearchProduct()
    {
        $this->showDropdown = true;
    }

    public function selectProduct($id, $name, $stock)
    {
        $this->product_id = $id;
        $this->selected_product_name = $name . ' (Stock actual: ' . $stock . ')';
        $this->search_product = ''; 
        $this->showDropdown = false; // Cerramos la lista
    }

    public function resetProduct()
    {
        $this->product_id = null;
        $this->selected_product_name = '';
        $this->search_product = '';
        $this->showDropdown = false;
    }

    public function edit($id)
    {
        $movement = Movement::with('product')->findOrFail($id);
        
        $this->movement_id = $movement->id;
        $this->target_user_id = $movement->product->user_id;
        $this->product_id = $movement->product_id;
        
        // Simulamos la selección en el Combo Box inteligente
        $this->selected_product_name = $movement->product->name . ' (Stock actual: ' . $movement->product->stock . ')';
        
        $this->type = $movement->type;
        $this->quantity = $movement->quantity;
        $this->unit_cost = $movement->unit_cost;
        $this->unit_price = $movement->unit_price;
        $this->provider = $movement->provider;
        $this->comments = $movement->comments;
        $this->showDropdown = false;
    }

    public function cancelEdit()
    {
        $this->reset(['movement_id', 'product_id', 'selected_product_name', 'search_product', 'showDropdown', 'quantity', 'unit_cost', 'unit_price', 'provider', 'comments']);
    }

    public function delete($id)
    {
        Movement::findOrFail($id)->delete();
        session()->flash('message', 'Movimiento eliminado. El stock se ha recalculado automáticamente.');
    }

    public function save()
    {
        $rules = [
            'target_user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:entry,exit',
            'quantity' => 'required|integer|min:1',
            'comments' => 'nullable|string',
        ];

        if ($this->type === 'entry') {
            $rules['unit_cost'] = 'required|numeric|min:0';
            $rules['provider'] = 'nullable|string';
            $this->unit_price = 0; 
        } else {
            $rules['unit_price'] = 'required|numeric|min:0';
            $this->unit_cost = 0; 
            $this->provider = null;
            
            // Verificación de stock (ignorando la cantidad del movimiento actual si estamos editando)
            $product = Product::find($this->product_id);
            
            // Calculamos cuánto stock real hay disponible para esta operación
            $stockDisponible = $product->stock;
            if ($this->movement_id) {
                $movimientoActual = Movement::find($this->movement_id);
                // Si estamos editando una salida, devolvemos temporalmente esa cantidad al stock disponible
                if ($movimientoActual->type === 'exit') {
                    $stockDisponible += $movimientoActual->quantity;
                }
            }

            if ($stockDisponible < $this->quantity) {
                $this->addError('quantity', 'Stock insuficiente. Solo tienes ' . $stockDisponible . ' unidades disponibles.');
                return;
            }
        }

        $this->validate($rules);

        Movement::updateOrCreate(
            ['id' => $this->movement_id],
            [
                'product_id' => $this->product_id,
                'user_id' => auth()->id(),
                'type' => $this->type,
                'quantity' => $this->quantity,
                'unit_cost' => $this->unit_cost ?: 0,
                'unit_price' => $this->unit_price ?: 0,
                'provider' => $this->provider,
                'comments' => $this->comments,
            ]
        );

        $this->cancelEdit();
        session()->flash('message', 'Movimiento registrado/actualizado con éxito.');
    }

    private function getExportData()
    {
        $user = auth()->user();
        $isAdmin = $user->hasRole('Admin');
        
        // Usamos la misma lógica que en el render
        $query = Movement::with(['product.owner', 'registrar'])->latest();
        
        if (!$isAdmin) {
            $query->whereHas('product', function($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        } else {
            if ($this->target_user_id) {
                $query->whereHas('product', function($q) {
                    $q->where('user_id', $this->target_user_id);
                });
            }
        }
        return $query->get();
    }

    public function exportPdf()
    {
        $movements = $this->getExportData();
        $pdf = Pdf::loadView('pdf.movements', [
            'movements' => $movements, 
            'fecha' => now()->format('d/m/Y H:i'),
            'dueño' => User::find($this->target_user_id)->name ?? 'Todos'
        ]);
        return response()->streamDownload(fn () => print($pdf->output()), 'historial-inventario.pdf');
    }

    public function exportExcel()
    {
        $movements = $this->getExportData();
        return response()->streamDownload(function() use($movements) {
            $file = fopen('php://output', 'w');
            fputs($file, $bom =(chr(0xEF) . chr(0xBB) . chr(0xBF))); 
            fputcsv($file, ['Fecha', 'Tipo', 'Producto', 'Dueño', 'Cantidad', 'Monto Unit.', 'Digitado Por']);
            foreach ($movements as $m) {
                fputcsv($file, [
                    $m->created_at->format('d/m/Y H:i'),
                    $m->type === 'entry' ? 'ENTRADA' : 'SALIDA',
                    $m->product->name,
                    $m->product->owner->name,
                    $m->quantity,
                    $m->type === 'entry' ? $m->unit_cost : $m->unit_price,
                    $m->registrar->name
                ]);
            }
            fclose($file);
        }, 'historial-inventario.csv');
    }

    public function render()
    {
        $user = auth()->user();
        $isAdmin = $user->hasRole('Admin');

        $users = $isAdmin ? User::orderBy('name')->get() : collect([]);

        // Lógica Híbrida: Si showDropdown es verdadero, traemos los productos.
        // Si escribió algo, los filtramos. Si no escribió nada, traemos TODOS los productos del dueño.
        $productsList = collect([]);
        if ($this->showDropdown && !$this->product_id) {
            $query = Product::where('user_id', $this->target_user_id);
            
            if (strlen($this->search_product) > 0) {
                $query->where(function($q) {
                    $q->where('name', 'like', '%' . $this->search_product . '%')
                          ->orWhere('sku', 'like', '%' . $this->search_product . '%');
                });
            }
            $productsList = $query->orderBy('name')->get();
        }

        // NUEVO 6: Quitar el ->take(20) de la consulta
        $movementsQuery = Movement::with(['product.owner', 'registrar'])->latest();

        if (!$isAdmin) {
            $movementsQuery->whereHas('product', function($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        } else {
            if ($this->target_user_id) {
                $movementsQuery->whereHas('product', function($q) {
                    $q->where('user_id', $this->target_user_id);
                });
            }
        }

        return view('livewire.movement-component', [
            'users' => $users,
            'productsList' => $productsList,
            // NUEVO 7: Cambiar ->get() por ->paginate()
            'movements' => $movementsQuery->paginate($this->perPage),
            'isAdmin' => $isAdmin
        ]);
    }
}
