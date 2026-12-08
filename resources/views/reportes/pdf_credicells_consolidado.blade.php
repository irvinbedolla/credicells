<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $titulo }}</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 2px solid #0b5fa5; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #0b5fa5; font-size: 16px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table th, .table td { border: 1px solid #b8daff; padding: 6px 5px; text-align: left; vertical-align: middle; }
        .table th { background-color: #0b5fa5; color: white; font-size: 9px; text-transform: uppercase; }
        
        .status-badge { padding: 4px 6px; border-radius: 4px; font-weight: bold; font-size: 9px; text-align: center; display: inline-block; }
        .status-al-dia { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .status-atraso { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        
        /* 💡 ESTRUCTURA SIMÉTRICA PARA LAS CAJAS DE SUMATORIAS */
        .summary-table {
            width: 100%;
            margin-top: 15px;
            border-collapse: separate;
            border-spacing: 6px 0;
        }
        .summary-box {
            width: 16.66%;
            background-color: #f8f9fa;
            border: 1px solid #d0d7de;
            padding: 8px 4px;
            text-align: center;
            border-radius: 5px;
            vertical-align: middle;
        }
        .summary-title {
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            color: #555;
            margin-bottom: 3px;
            letter-spacing: 0.3px;
        }
        .summary-amount {
            font-size: 11px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $titulo }}</h2>
        <p style="margin: 3px 0;">Período: <strong>{{ \Carbon\Carbon::parse($inicio)->format('d/m/Y') }}</strong> al <strong>{{ \Carbon\Carbon::parse($fin)->format('d/m/Y') }}</strong></p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Cliente / Contacto</th>
                <th>Equipo / IMEI</th>
                <th>Costo Compra</th>
                <th>Comisión Tienda</th>
                <th>Costo de Venta a Crédito</th>
                <th>Enganche</th>
                <th>Abonos</th>
                <th>Saldo Pendiente</th>
                <th style="text-align: center;">Estatus Cartera</th>
            </tr>
        </thead>
        <tbody>
            @forelse($creditos as $credito)
                @php
                    $hoy = \Carbon\Carbon::now()->startOfDay();

                    $cobradoAbonos = $credito->pagos->filter(function($pago) {
                        return strtoupper(trim($pago->estatus)) === 'PAGADO';
                    })->sum(function($pago) {
                        return $pago->monto_pagado > 0 ? $pago->monto_pagado : $pago->monto_programado;
                    });

                    $primerPagoVencido = $credito->pagos->filter(function($pago) use ($hoy) {
                        $estatus = strtoupper(trim($pago->estatus));
                        $fechaProg = \Carbon\Carbon::parse($pago->fecha_programada)->startOfDay();
                        return ($estatus !== 'PAGADO') && ($fechaProg < $hoy);
                    })->sortBy('fecha_programada')->first();

                    $diasAtraso = 0;
                    if ($primerPagoVencido) {
                        $fechaVencimiento = \Carbon\Carbon::parse($primerPagoVencido->fecha_programada)->startOfDay();
                        $diasAtraso = (int) $fechaVencimiento->diffInDays($hoy);
                    }

                    $costoCompra = $credito->inventario->precio_compra ?? 0;
                    $comisionTienda = $credito->inventario->comision_tienda ?? 1200;
                    $estatusCredito = strtoupper(trim($credito->estatus));
                @endphp
                <tr>
                    <td>
                        <strong>{{ $credito->cliente_nombre }}</strong><br>
                        <small>Tel: {{ $credito->cliente_telefono ?? 'N/A' }}</small><br>
                        <small style="color: #666;">Día pago: {{ $credito->dia_pago }}</small>
                    </td>
                    <td>
                        <strong>{{ $credito->inventario->marca ?? '' }} {{ $credito->inventario->modelo ?? '' }}</strong><br>
                        <small>IMEI: {{ $credito->inventario->imei ?? 'N/A' }}</small>
                    </td>
                    <td style="color: #c82333;">${{ number_format($costoCompra, 2) }}</td>
                    <td style="color: #6f42c1; font-weight: bold;">${{ number_format($comisionTienda, 2) }}</td>
                    <td style="color: #0062cc;">${{ number_format($credito->total_credito, 2) }}</td>
                    <td>${{ number_format($credito->enganche_inicial, 2) }}</td>
                    <td style="color: #28a745; font-weight: bold;">${{ number_format($cobradoAbonos, 2) }}</td>
                    <td style="color: #dc3545; font-weight: bold;">${{ number_format($credito->saldo_pendiente, 2) }}</td>
                    <td style="text-align: center;">
                        @if($credito->saldo_pendiente <= 0 || $estatusCredito === 'LIQUIDADO')
                            <span class="status-badge status-al-dia">LIQUIDADO</span>
                        @elseif($diasAtraso > 0)
                            <span class="status-badge status-atraso">
                                CON ATRASO ({{ $diasAtraso }} {{ $diasAtraso == 1 ? 'DÍA' : 'DÍAS' }})
                            </span>
                        @else
                            <span class="status-badge status-al-dia">AL DÍA</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 15px;">No se encontraron créditos registrados en el período seleccionado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- 💡 TABLA DE SUMATORIAS 100% SIMÉTRICA Y ALINEADA -->
    <table class="summary-table">
        <tr>
            <td class="summary-box">
                <div class="summary-title">Total creditos</div>
                <div class="summary-amount" style="color: #dc3545;">{{ $creditos->count() }}</div>
            </td>
            <td class="summary-box">
                <div class="summary-title">Costo Compra</div>
                <div class="summary-amount" style="color: #c82333;">${{ number_format($totales['compra'], 2) }}</div>
            </td>
            <td class="summary-box">
                <div class="summary-title">Comisión Tienda</div>
                <div class="summary-amount" style="color: #6f42c1;">${{ number_format($totales['comision_tienda'], 2) }}</div>
            </td>
            <td class="summary-box">
                <div class="summary-title">Costo Venta (Crédito)</div>
                <div class="summary-amount" style="color: #0062cc;">${{ number_format($totales['venta'], 2) }}</div>
            </td>
            <td class="summary-box">
                <div class="summary-title">Enganches Cobrados</div>
                <div class="summary-amount" style="color: #17a2b8;">${{ number_format($totales['enganches'], 2) }}</div>
            </td>
            <td class="summary-box">
                <div class="summary-title">Abonos Recaudados</div>
                <div class="summary-amount" style="color: #28a745;">${{ number_format($totales['abonos_cobrados'], 2) }}</div>
            </td>
            <td class="summary-box">
                <div class="summary-title">Saldo Restante</div>
                <div class="summary-amount" style="color: #dc3545;">${{ number_format($totales['saldo_pendiente'], 2) }}</div>
            </td>
        </tr>
    </table>
</body>
</html>