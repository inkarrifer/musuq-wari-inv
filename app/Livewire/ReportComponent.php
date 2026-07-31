<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination; // NUEVO: 1. Importar el rasgo de paginación
use App\Models\Movement;
use App\Models\Product;
use App\Models\User;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class ReportComponent extends Component
{
    use WithPagination; // NUEVO: 2. Usar el rasgo en la clase

    public $owner_id = '';
    public $start_date = '';
    public $end_date = '';

    // Filtro de Producto Autocompletable
    public $product_id = '';
    public $search_product = '';
    public $selected_product_name = '';
    public $showDropdown = false;

    public $perPage = 10; // NUEVO: 3. Variable para la cantidad por página

    public function mount()
    {
        if (!auth()->user()->hasRole('Admin')) {
            abort(403, 'Acceso denegado: Solo los administradores pueden ver los reportes financieros.');
        }
    }

    public function updatedOwnerId()
    {
        $this->resetProduct();
        $this->resetPage(); // NUEVO: 4. Resetear a página 1 al cambiar de dueño
    }

    // NUEVO: 5. Resetear a página 1 al usar los demás filtros
    public function updatedStartDate() { $this->resetPage(); }
    public function updatedEndDate() { $this->resetPage(); }
    public function updatedPerPage() { $this->resetPage(); }

    public function updatedSearchProduct()
    {
        $this->showDropdown = true;
    }

    public function selectProduct($id, $name)
    {
        $this->product_id = $id;
        $this->selected_product_name = $name;
        $this->search_product = '';
        $this->showDropdown = false;
        $this->resetPage(); // NUEVO: Resetear página al elegir producto
    }

    public function resetProduct()
    {
        $this->product_id = '';
        $this->selected_product_name = '';
        $this->search_product = '';
        $this->showDropdown = false;
        $this->resetPage(); // NUEVO: Resetear página al limpiar producto
    }

    // NUEVO: 6. Cambiamos el nombre de getFilteredData a getFilteredQuery 
    // y le quitamos el ->get() para que devuelva la consulta, no los datos finales.
    private function getFilteredQuery()
    {
        $query = Movement::with(['product.owner', 'registrar']);

        if ($this->owner_id) {
            $query->whereHas('product', function ($q) {
                $q->where('user_id', $this->owner_id);
            });
        }

        if ($this->product_id) {
            $query->where('product_id', $this->product_id);
        }

        if ($this->start_date) {
            $query->whereDate('created_at', '>=', $this->start_date);
        }
        if ($this->end_date) {
            $query->whereDate('created_at', '<=', $this->end_date);
        }

        return $query->latest(); 
    }

    public function exportExcel()
    {
        // NUEVO: 7. Usamos el ->get() aquí para el Excel (para exportar TODO)
        $movements = $this->getFilteredQuery()->get(); 
        
        return response()->streamDownload(function() use($movements) {
            $file = fopen('php://output', 'w');
            fputs($file, $bom =(chr(0xEF) . chr(0xBB) . chr(0xBF))); 
            
            fputcsv($file, ['Fecha', 'Tipo', 'Producto', 'Dueño del Capital', 'Cantidad', 'Costo/Precio Unit.', 'Total Operación', 'Registrado Por']);

            $inversion = 0;
            $ventas = 0;

            foreach ($movements as $m) {
                $isEntry = $m->type === 'entry';
                $unitPrice = $isEntry ? $m->unit_cost : $m->unit_price;
                $total = $m->quantity * $unitPrice;
                
                if ($isEntry) { $inversion += $total; } else { $ventas += $total; }

                fputcsv($file, [
                    $m->created_at->format('d/m/Y'),
                    $isEntry ? 'COMPRA' : 'VENTA',
                    $m->product->name,
                    $m->product->owner->name,
                    $m->quantity,
                    $unitPrice,
                    $total,
                    $m->registrar->name
                ]);
            }

            // Filas de cierre con el Balance Financiero para el Excel
            fputcsv($file, []);
            fputcsv($file, ['', '', '', '', '', '', 'TOTAL INVERTIDO (COMPRAS):', 'S/. ' . number_format($inversion, 2)]);
            fputcsv($file, ['', '', '', '', '', '', 'TOTAL INGRESOS (VENTAS):', 'S/. ' . number_format($ventas, 2)]);
            fputcsv($file, ['', '', '', '', '', '', 'GANANCIA NETA:', 'S/. ' . number_format($ventas - $inversion, 2)]);
            
            fclose($file);
        }, 'reporte-movimientos-financieros.csv');
    }

    public function render()
    {
        $productsList = collect([]);
        if ($this->showDropdown && !$this->product_id) {
            $pQuery = Product::query();
            if ($this->owner_id) { $pQuery->where('user_id', $this->owner_id); }
            if (strlen($this->search_product) > 0) {
                $pQuery->where(function($q) {
                    $q->where('name', 'like', '%' . $this->search_product . '%');
                });
            }
            $productsList = $pQuery->orderBy('name')->take(6)->get();
        }

        // NUEVO: 8. Obtenemos la consulta base (Query Builder)
        $query = $this->getFilteredQuery();
        
        // Clonamos la consulta y usamos ->get() para calcular los totales de las tarjetas
        // (Así suma toda la información filtrada, no solo los 10 registros de la página)
        $allMovements = (clone $query)->get();
        
        $inversion_total = $allMovements->where('type', 'entry')->sum(fn($m) => $m->quantity * $m->unit_cost);
        $ventas_totales = $allMovements->where('type', 'exit')->sum(fn($m) => $m->quantity * $m->unit_price);
        $ganancia_neta = $ventas_totales - $inversion_total;

        return view('livewire.report-component', [
            'users' => User::orderBy('name')->get(),
            'productsList' => $productsList,
            // NUEVO: 9. Solo paginamos al momento de enviar a la tabla en la vista
            'movements' => $query->paginate($this->perPage),
            'inversion_total' => $inversion_total,
            'ventas_totales' => $ventas_totales,
            'ganancia_neta' => $ganancia_neta,
        ]);
    }
}