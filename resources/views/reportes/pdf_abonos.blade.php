<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $titulo }}</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table th, .table td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        .table th { background-color: #28a745; color: white; }
        .total-box { margin-top: 15px; text-align: right; font-size: 14px; font-weight: bold; color: #28a745; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $titulo }}</h2>
        <p>Rango de Fechas: <strong>{{ \Carbon\Carbon::parse($inicio)->format('d/m/Y') }}</strong> al <strong>{{ \Carbon\Carbon::parse($fin)->format('d/m/Y') }}</strong></p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Fecha y Hora</th>
                <th>Cliente</th>
                <th>Teléfono</th>
                <th>Equipo / IMEI</th>
                <th>Parcialidad</th>
                <th>Monto Abonado</th>
                <th>Observación</th>
            </tr>
        </thead>
        <tbody>
            @forelse($abonos as $a)
            <tr>
                <td>{{ \Carbon\Carbon::parse($a->fecha_pago_real)->format('d/m/Y H:i') }}</td>
                <td><strong>{{ $a->credito->cliente_nombre ?? 'N/A' }}</strong></td>
                <td>{{ $a->credito->cliente_telefono ?? '-' }}</td>
                <td>{{ $a->credito->inventario->marca ?? '' }} {{ $a->credito->inventario->modelo ?? '' }}<br><small>{{ $a->credito->inventario->imei ?? '' }}</small></td>
                <td>{{ $a->numero_pago }}/{{ $a->credito->numero_semanas }}</td>
                <td style="color: green; font-weight: bold;">${{ number_format($a->monto_pagado, 2) }}</td>
                <td>{{ $a->observaciones ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">No se encontraron abonos en el período seleccionado.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total-box">
        Total Ingresado por Abonos: ${{ number_format($total_cobrado, 2) }}
    </div>
</body>
</html>