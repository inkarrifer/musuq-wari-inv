<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Productos</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .title { font-size: 20px; font-weight: bold; margin: 0; }
        .subtitle { font-size: 12px; color: #666; margin-top: 3px; }
        
        .filters-box { background-color: #f9f9f9; border: 1px solid #e5e5e5; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .filters-title { font-weight: bold; font-size: 10px; color: #666; text-transform: uppercase; margin-bottom: 5px; }
        .filter-item { margin-bottom: 2px; color: #444; }

        table.data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data-table th, table.data-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        table.data-table th { background-color: #1f2937; color: #fff; font-weight: bold; font-size: 10px; text-transform: uppercase; }
        .text-center { text-align: center !important; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">Taller Musuq Wari</h1>
        <div class="subtitle">Catálogo de Productos y Estado de Stock</div>
        <div class="subtitle">Fecha de impresión: {{ $fecha }}</div>
    </div>

    <!-- Bloque de Filtros -->
    <div class="filters-box">
        <div class="filters-title">Filtros Activos</div>
        <div class="filter-item"><strong>Dueño:</strong> {{ $owner_name }}</div>
        <div class="filter-item"><strong>Categoría:</strong> {{ $category_name }}</div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Dueño</th>
                <th class="text-center">Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
            <tr>
                <td>{{ $p->sku ?? 'N/A' }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->category->name }}</td>
                <td>{{ $p->owner->name }}</td>
                <td class="text-center"><strong>{{ $p->stock }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>