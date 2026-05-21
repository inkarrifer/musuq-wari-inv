<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Movement;
use App\Models\Product;
use App\Models\User;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class ReportComponent extends Component
{
    public $owner_id = '';
    public $start_date = '';
    public $end_date = '';

    // Filtro de Producto Autocompletable
    public $product_id = '';
    public $search_product = '';
    public $selected_product_name = '';
    public $showDropdown = false;

    public function mount()
    {
        if (!auth()->user()->hasRole('Admin')) {
            abort(403, 'Acceso denegado: Solo los administradores pueden ver los reportes financieros.');
        }
    }

    public function updatedOwnerId()
    {
        $this->resetProduct();
    }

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
    }

    public function resetProduct()
    {
        $this->product_id = '';
        $this->selected_product_name = '';
        $this->search_product = '';
        $this->showDropdown = false;
    }

    private function getFilteredData()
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

        return $query->latest()->get();
    }

    public function exportExcel()
    {
        $movements = $this->getFilteredData();
        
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

        $movements = $this->getFilteredData();
        $inversion_total = $movements->where('type', 'entry')->sum(fn($m) => $m->quantity * $m->unit_cost);
        $ventas_totales = $movements->where('type', 'exit')->sum(fn($m) => $m->quantity * $m->unit_price);
        $ganancia_neta = $ventas_totales - $inversion_total;

        return view('livewire.report-component', [
            'users' => User::orderBy('name')->get(),
            'productsList' => $productsList,
            'movements' => $movements,
            'inversion_total' => $inversion_total,
            'ventas_totales' => $ventas_totales,
            'ganancia_neta' => $ganancia_neta,
        ]);
    }
}
