<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Productos</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .title { font-size: 24px; font-weight: bold; margin: 0; }
        .subtitle { font-size: 14px; color: #666; }
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data-table th, table.data-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        table.data-table th { background-color: #f4f4f4; font-weight: bold; }
        .text-center { text-align: center !important; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">Taller Musuq Wari</h1>
        <div class="subtitle">Catálogo de Productos y Estado de Stock</div>
        <div class="subtitle">Generado el: {{ $fecha }}</div>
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