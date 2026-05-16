<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Movimientos</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .title { font-size: 24px; font-weight: bold; margin: 0; }
        .subtitle { font-size: 14px; color: #666; }
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data-table th, table.data-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        table.data-table th { background-color: #f4f4f4; font-weight: bold; }
        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }
        .entry { color: #059669; font-weight: bold; }
        .exit { color: #2563eb; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">Taller Musuq Wari</h1>
        <div class="subtitle">Historial de Entradas y Salidas (Filtro: {{ $dueño }})</div>
        <div class="subtitle">Generado el: {{ $fecha }}</div>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Tipo</th>
                <th>Producto</th>
                <th class="text-center">Cant.</th>
                <th class="text-right">Monto Unit.</th>
                <th>Digitado por</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movements as $m)
            <tr>
                <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                <td class="{{ $m->type === 'entry' ? 'entry' : 'exit' }}">{{ $m->type === 'entry' ? 'ENTRADA' : 'SALIDA' }}</td>
                <td>{{ $m->product->name }}</td>
                <td class="text-center"><strong>{{ $m->quantity }}</strong></td>
                <td class="text-right">S/. {{ number_format($m->type === 'entry' ? $m->unit_cost : $m->unit_price, 2) }}</td>
                <td>{{ $m->registrar->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>