<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Caja (Gastos y Pagos)</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-right { text-align: right; }
        .total { font-weight: bold; font-size: 14px; margin-top: 20px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Reporte de Caja - Pagos a Artesanos</h2>
        <p>Generado el: {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Pagado A (Artesano)</th>
                <th>Motivo</th>
                <th>Cajero</th>
                <th class="text-right">Monto (S/)</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($expenses as $expense)
                @php $total += $expense->amount; @endphp
                <tr>
                    <td>{{ $expense->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $expense->artesano->name ?? 'N/A' }}</td>
                    <td>{{ ucfirst($expense->reason) }}</td>
                    <td>{{ $expense->user->name }}</td>
                    <td class="text-right">{{ number_format($expense->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total Retiros: S/ {{ number_format($total, 2) }}
    </div>
</body>
</html>