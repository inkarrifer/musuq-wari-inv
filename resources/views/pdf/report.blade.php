<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Financiero</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .title { font-size: 24px; font-weight: bold; margin: 0; }
        .subtitle { font-size: 14px; color: #666; }
        .summary-box { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .summary-box td { padding: 10px; border: 1px solid #ddd; width: 50%; text-align: center; }
        .amount { font-size: 18px; font-weight: bold; color: #000; }
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data-table th, table.data-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        table.data-table th { background-color: #f4f4f4; font-weight: bold; }
        .text-right { text-align: right !important; }
        .text-center { text-align: center !important; }
        .entry { color: #059669; font-weight: bold; }
        .exit { color: #2563eb; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h1 class="title">Taller Musuq Wari</h1>
        <div class="subtitle">Reporte Financiero y de Movimientos de Inventario</div>
        <div class="subtitle">Generado el: {{ $fecha }}</div>
    </div>

    <table class="summary-box">
        <tr>
            <td>
                <div>Total Inversión (Compras)</div>
                <div class="amount">S/. {{ number_format($inversion_total, 2) }}</div>
            </td>
            <td>
                <div>Total Ingresos (Ventas)</div>
                <div class="amount">S/. {{ number_format($ventas_totales, 2) }}</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Tipo</th>
                <th>Producto</th>
                <th>Dueño</th>
                <th class="text-center">Cant.</th>
                <th class="text-right">Total (S/.)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movements as $m)
            <tr>
                <td>{{ $m->created_at->format('d/m/Y') }}</td>
                <td class="{{ $m->type === 'entry' ? 'entry' : 'exit' }}">
                    {{ $m->type === 'entry' ? 'COMPRA' : 'VENTA' }}
                </td>
                <td>{{ $m->product->name }}</td>
                <td>{{ $m->product->owner->name }}</td>
                <td class="text-center">{{ $m->quantity }}</td>
                <td class="text-right">
                    {{ number_format($m->quantity * ($m->type === 'entry' ? $m->unit_cost : $m->unit_price), 2) }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">No hay registros para este reporte.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>