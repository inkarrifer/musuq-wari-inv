<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Financiero - Musuq Wari</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; line-height: 1.4; }
        .header { margin-bottom: 20px; border-bottom: 2px solid #ddd; padding-bottom: 10px; }
        .title { font-size: 20px; font-weight: bold; margin: 0; color: #111; }
        .subtitle { font-size: 12px; color: #555; margin-top: 3px; }
        
        /* Cuadro de Parámetros/Filtros */
        .filters-box { background-color: #f9f9f9; border: 1px solid #e5e5e5; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        .filters-title { font-weight: bold; font-size: 10px; color: #666; text-transform: uppercase; margin-bottom: 5px; }
        .filter-item { margin-bottom: 2px; color: #444; }

        /* Estructura de Tarjetas Financieras */
        .kpi-table { width: 100%; margin-bottom: 25px; border-collapse: separate; border-spacing: 10px 0; }
        .kpi-card { background: #fff; border: 1px solid #e5e5e5; padding: 12px; border-radius: 4px; }
        .kpi-label { font-size: 9px; text-transform: uppercase; color: #666; font-weight: bold; }
        .kpi-value { font-size: 15px; font-weight: bold; margin-top: 4px; color: #222; }
        
        /* Bordes de color para las tarjetas */
        .border-red { border-left: 4px solid #ef4444; }
        .border-green { border-left: 4px solid #22c55e; }
        .border-indigo { border-left: 4px solid #4f46e5; }

        /* Tabla de movimientos */
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data-table th, table.data-table td { border: 1px solid #e5e5e5; padding: 8px; text-align: left; }
        table.data-table th { background-color: #1f2937; color: #ffffff; font-weight: bold; font-size: 9px; text-transform: uppercase; }
        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }
        .compra-text { color: #b91c1c; font-weight: bold; }
        .venta-text { color: #166534; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h1 class="title">Taller Musuq Wari</h1>
        <div class="subtitle">Reporte de Auditoría Financiera de Inventarios</div>
        <div class="subtitle">Fecha de impresión: {{ $fecha }}</div>
    </div>

    <div class="filters-box">
        <div class="filters-title">Filtros Activos en esta Consulta</div>
        <div class="filter-item"><strong>Rango de Fechas:</strong> Desde {{ $start_date ?: 'el inicio' }} hasta {{ $end_date ?: 'hoy' }}</div>
        <div class="filter-item"><strong>Dueño del Capital:</strong> {{ $owner_name }}</div>
        <div class="filter-item"><strong>Producto Evaluado:</strong> {{ $product_name }}</div>
    </div>

    <table class="kpi-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="kpi-card border-red" width="33%">
                <div class="kpi-label">Total Invertido (Compras)</div>
                <div class="kpi-value">S/. {{ number_format($inversion_total, 2) }}</div>
            </td>
            <td class="kpi-card border-green" width="33%">
                <div class="kpi-label">Total Ingresos (Ventas)</div>
                <div class="kpi-value">S/. {{ number_format($ventas_totales, 2) }}</div>
            </td>
            <td class="kpi-card border-indigo" width="33%">
                <div class="kpi-label">Ganancia Neta Obtenida</div>
                <div class="kpi-value" style="color: {{ $ganancia_neta >= 0 ? '#4f46e5' : '#b91c1c' }}">
                    S/. {{ number_format($ganancia_neta, 2) }}
                </div>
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
                <th class="text-right">Total Transacción</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movements as $m)
            <tr>
                <td>{{ $m->created_at->format('d/m/Y') }}</td>
                <td>
                    <span class="{{ $m->type === 'entry' ? 'compra-text' : 'venta-text' }}">
                        {{ $m->type === 'entry' ? 'COMPRA' : 'VENTA' }}
                    </span>
                </td>
                <td>{{ $m->product->name }}</td>
                <td>{{ $m->product->owner->name }}</td>
                <td class="text-center">{{ $m->quantity }}</td>
                <td class="text-right" style="font-weight: bold;">
                    {{ $m->type === 'entry' ? '-' : '+' }} S/. {{ number_format($m->quantity * ($m->type === 'entry' ? $m->unit_cost : $m->unit_price), 2) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>