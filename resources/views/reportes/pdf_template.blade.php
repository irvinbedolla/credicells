<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }}</title>
    <style>
        @page {
            margin: 1.5cm;
        }
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            color: #333333;
            font-size: 11px;
            line-height: 1.4;
        }
        /* Encabezado Corporativo */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .header-logo {
            font-size: 24px;
            font-weight: bold;
            color: #0B5FA5;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header-title {
            text-align: right;
            font-size: 14px;
            font-weight: bold;
            color: #555555;
        }
        .header-meta {
            text-align: right;
            font-size: 10px;
            color: #777777;
        }
        
        /* Barra de información de filtros */
        .info-bar {
            background-color: #F8F9FA;
            border-left: 4px solid #0B5FA5;
            padding: 8px 12px;
            margin-bottom: 20px;
            font-size: 10px;
        }

        /* Tabla de Contenido principal con cuadrícula completa */
        .main-table {
            width: 100%;
            border-collapse: collapse; /* Hace que los bordes se unan en una sola línea limpia */
            margin-bottom: 20px;
            background-color: #FFFFFF;
        }

        /* 💡 LÍNEAS PARA LOS ENCABEZADOS */
        .main-table th {
            background-color: #056CB9; /* Tu Azul Corporativo */
            color: #FFFFFF;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            padding: 9px 8px;
            border: 1px solid #04528D; /* Borde un poco más oscuro para la cabecera */
            text-align: left;
        }

        /* 💡 REGLAS Y LÍNEAS PARA SEPARAR COLUMNAS Y RENGLONES (CELDAS) */
        .main-table td {
            padding: 8px;
            /* Un borde gris claro de 1 píxel sólido que separa perfectamente filas y columnas */
            border: 1px solid #DDDDDD; 
            vertical-align: middle;
            font-size: 10px;
        }

        /* Mantenemos un fondo alterno muy sutil para facilitar aún más la lectura por renglones */
        .main-table tr:nth-child(even) {
            background-color: #F8FAFC; 
        }

        .main-table tr:nth-child(even) {
            background-color: #F9F9F9;
        }

        /* Utilidades de texto y formato */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .text-uppercase { text-transform: uppercase; }
        
        .badge {
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            display: inline-block;
        }
        .badge-success { background-color: #D4EDDA; color: #155724; }
        .badge-danger { background-color: #F8D7DA; color: #721C24; }
        .badge-warning { background-color: #FFF3CD; color: #856404; }

        /* Bloque de Totales / Resumen Financiero */
        .totals-table {
            width: 40%;
            float: right;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .totals-table td {
            padding: 6px 8px;
            border: 1px solid #E0E0E0;
        }
        .totals-bg {
            background-color: #F1F3F5;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td class="header-logo">Credicells</td>
            <td class="header-title">{{ $titulo }}</td>
        </tr>
        <tr>
            <td><small style="color: #777777;">Sistema de Control de Inventarios</small></td>
            <td class="header-meta">Fecha de Emisión: {{ date('d/m/Y H:i') }}</td>
        </tr>
    </table>

    <div class="info-bar">
        <strong>Período del Reporte:</strong> Desde el {{ \Carbon\Carbon::parse($inicio)->format('d/m/Y') }} hasta el {{ \Carbon\Carbon::parse($fin)->format('d/m/Y') }}
    </div>

    <table class="main-table">
        <thead>
            <tr>
                <th>IMEI</th>
                <th>Equipo</th>
                <th>Proveedor</th>
                <th>Sucursal</th>
                @if($mostrar_precio)
                    <th>Precio Venta</th>
                @endif
                @if($tipo_reporte == 'ventas')
                    <th style="text-align: center;">Fecha Venta</th>
                    <th style="text-align: center;">Método de Venta</th>
                    <th>Cliente</th>
                @else
                    <th style="text-align: center;">Estatus</th>
                @endif
                <th>Vendedor</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td class="font-bold text-center">{{ $item->imei }}</td>
                    <td>
                        <span class="font-bold text-uppercase" style="font-size: 9px;">[{{ $item->marca }}]</span><br>
                        {{ $item->modelo }}
                    </td>
                    <td>{{ $item->proveedor->nombre ?? 'Sin Proveedor' }}</td>
                    <td>{{ $item->local->nombre ?? 'N/A' }}</td>
                    @if($mostrar_precio)
                        <td class="text-right font-bold" style="color: #2F855A;">${{ number_format($item->precio_venta, 2) }}</td>
                    @endif
                    
                    @if($tipo_reporte == 'ventas')
                        <td class="text-center">{{ $item->fecha_estatus ? \Carbon\Carbon::parse($item->fecha_estatus)->format('d/m/Y') : 'N/A' }}</td>
                        <td class="text-center font-bold">{{ $item->tipo_venta ?? 'Contado' }}</td>
                        <td>{{ $item->cliente_nombre ?? 'N/A' }}</td>
                    @else
                        <td class="text-center">
                            @if($item->estatus == 'Disponible')
                                <span class="badge badge-success">Disponible</span>
                            @elseif($item->estatus == 'Eliminado')
                                <span class="badge badge-danger">Eliminado</span>
                            @else
                                <span class="badge badge-warning">{{ $item->estatus }}</span>
                            @endif
                        </td>
                    @endif
                    <td><strong>{{ $item->vendedor_nombre ?? 'N/A' }}</strong></td>
                </tr>
            @empty
                @endforelse
        </tbody>
    </table>

    @if($items->count() > 0)
        <table class="totals-table">
            <tr>
                <td>Total de Artículos:</td>
                <td class="text-right font-bold">{{ number_format($items->count()) }} Pzas</td>
            </tr>
            @if($mostrar_precio)
                <tr>
                    <td>Inversión Total (Compra):</td>
                    <td class="text-right font-bold" style="color: #C53030;">${{ number_format($total_compra, 2) }}</td>
                </tr>
                <tr class="totals-bg">
                    <td style="color: #0B5FA5;">Valor Total en Venta:</td>
                    <td class="text-right font-bold" style="color: #2F855A;">${{ number_format($total_venta, 2) }}</td>
                </tr>
            @endif
        </table>
    @endif

</body>
</html>