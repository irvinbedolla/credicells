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
        .table th { background-color: #dc3545; color: white; }
        .total-box { margin-top: 15px; text-align: right; font-size: 14px; font-weight: bold; color: #dc3545; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $titulo }}</h2>
        <p>Fecha de Corte: <strong>{{ date('d/m/Y H:i') }}</strong></p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Teléfono</th>
                <th>Equipo / IMEI</th>
                <th>Día Pago</th>
                <th>Total Crédito</th>
                <th>Enganche</th>
                <th>Cobrado a la Fecha</th>
                <th>Saldo Pendiente</th>
            </tr>
        </thead>
        <tbody>
            @forelse($creditos as $c)
            @php
                $cobrado = $c->pagos->where('estatus', 'Pagado')->sum('monto_pagado');
            @endphp
            <tr>
                <td><strong>{{ $c->cliente_nombre }}</strong></td>
                <td>{{ $c->cliente_telefono }}</td>
                <td>{{ $c->inventario->marca ?? '' }} {{ $c->inventario->modelo ?? '' }}<br><small>{{ $c->inventario->imei ?? '' }}</small></td>
                <td>{{ $c->dia_pago }}</td>
                <td>${{ number_format($c->total_credito, 2) }}</td>
                <td>${{ number_format($c->enganche_inicial, 2) }}</td>
                <td style="color: green;">${{ number_format($cobrado, 2) }}</td>
                <td style="color: red; font-weight: bold;">${{ number_format($c->saldo_pendiente, 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center;">No hay créditos activos pendientes por cobrar.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total-box">
        Total Cartera por Recuperar: ${{ number_format($total_por_cobrar, 2) }}
    </div>
</body>
</html>