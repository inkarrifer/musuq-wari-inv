<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Movement;
use App\Models\User;
use Livewire\Attributes\Layout;
use Barryvdh\DomPDF\Facade\Pdf;

#[Layout('layouts.app')]
class ReportComponent extends Component
{
    public $owner_id = '';
    public $start_date = '';
    public $end_date = '';

    public function mount()
    {
        if (!auth()->user()->hasRole('Admin')) {
            abort(403, 'Acceso denegado: Solo los administradores pueden ver los reportes financieros.');
        }
    }

    // Centralizamos la consulta para no repetir código
    private function getFilteredData()
    {
        $query = Movement::with(['product.owner', 'registrar']);

        if ($this->owner_id) {
            $query->whereHas('product', function ($q) {
                $q->where('user_id', $this->owner_id);
            });
        }
        if ($this->start_date) {
            $query->whereDate('created_at', '>=', $this->start_date);
        }
        if ($this->end_date) {
            $query->whereDate('created_at', '<=', $this->end_date);
        }

        return $query->latest()->get();
    }

    public function exportPdf()
    {
        $movements = $this->getFilteredData();
        
        $inversion_total = $movements->where('type', 'entry')->sum(fn($m) => $m->quantity * $m->unit_cost);
        $ventas_totales = $movements->where('type', 'exit')->sum(fn($m) => $m->quantity * $m->unit_price);

        // Generamos el PDF apuntando a una vista que crearemos ahora
        $pdf = Pdf::loadView('pdf.report', [
            'movements' => $movements,
            'inversion_total' => $inversion_total,
            'ventas_totales' => $ventas_totales,
            'fecha' => now()->format('d/m/Y H:i')
        ]);

        // Retornamos la descarga
        return response()->streamDownload(fn () => print($pdf->output()), 'reporte-financiero.pdf');
    }

    public function exportExcel()
    {
        $movements = $this->getFilteredData();
        
        // Cambiamos stream() por streamDownload() para que Livewire lo intercepte correctamente
        return response()->streamDownload(function() use($movements) {
            $file = fopen('php://output', 'w');
            // Agregamos BOM para que Excel lea las tildes (UTF-8) correctamente
            fputs($file, $bom =(chr(0xEF) . chr(0xBB) . chr(0xBF))); 
            
            // Cabeceras
            fputcsv($file, ['Fecha', 'Tipo', 'Producto', 'Dueño del Capital', 'Cantidad', 'Costo Unit.', 'Precio Venta Unit.', 'Total Operacion', 'Registrado Por']);

            // Filas
            foreach ($movements as $m) {
                $total = $m->quantity * ($m->type === 'entry' ? $m->unit_cost : $m->unit_price);
                fputcsv($file, [
                    $m->created_at->format('d/m/Y'),
                    $m->type === 'entry' ? 'COMPRA' : 'VENTA',
                    $m->product->name,
                    $m->product->owner->name,
                    $m->quantity,
                    $m->unit_cost,
                    $m->unit_price,
                    $total,
                    $m->registrar->name
                ]);
            }
            fclose($file);
        }, 'reporte-movimientos.csv');
    }

    public function render()
    {
        $movements = $this->getFilteredData();
        
        $inversion_total = $movements->where('type', 'entry')->sum(fn($m) => $m->quantity * $m->unit_cost);
        $ventas_totales = $movements->where('type', 'exit')->sum(fn($m) => $m->quantity * $m->unit_price);

        return view('livewire.report-component', [
            'users' => User::orderBy('name')->get(),
            'movements' => $movements,
            'inversion_total' => $inversion_total,
            'ventas_totales' => $ventas_totales,
        ]);
    }
}
