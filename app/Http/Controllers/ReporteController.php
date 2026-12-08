<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventario;
use App\Models\Local;
use App\Models\Proveedor;
use App\Models\Credito;
use App\Models\CreditoPago;
use Carbon\Carbon;
use PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\InventarioExport;

class ReporteController extends Controller
{
    public function index()
    {
        $locales = Local::all();
        $proveedores = Proveedor::orderBy('nombre', 'asc')->get();
        return view('reportes.index', compact('locales', 'proveedores'));
    }

    public function generar(Request $request)
    {
        // 1. REPORTE ESPECIAL 1: Abonos Cobrados (Flujo de Caja)
        if ($request->tipo_reporte == 'abonos_cobrados') {
            $abonos = CreditoPago::with(['credito.inventario'])
                ->where('estatus', 'Pagado')
                ->whereBetween('fecha_pago_real', [$request->fecha_inicio . ' 00:00:00', $request->fecha_fin . ' 23:59:59'])
                ->orderBy('fecha_pago_real', 'desc')
                ->get();

            $data = [
                'titulo'       => 'REPORTE DE ABONOS COBRADOS',
                'abonos'       => $abonos,
                'inicio'       => $request->fecha_inicio,
                'fin'          => $request->fecha_fin,
                'total_cobrado'=> $abonos->sum('monto_pagado')
            ];

            $pdf = PDF::loadView('reportes.pdf_abonos', $data)->setPaper('letter', 'portrait');
            return $pdf->stream('Reporte_Abonos_' . time() . '.pdf');
        }

        // 2. REPORTE ESPECIAL 2: Saldos Pendientes por Recuperar (Cartera)
        if ($request->tipo_reporte == 'saldos_pendientes') {
            $creditosPendientes = Credito::with(['inventario', 'pagos'])
                ->where('estatus', 'Activo')
                ->where('saldo_pendiente', '>', 0)
                ->orderBy('saldo_pendiente', 'desc')
                ->get();

            $data = [
                'titulo'            => 'REPORTE DE SALDOS PENDIENTES POR COBRAR',
                'creditos'          => $creditosPendientes,
                'total_por_cobrar'  => $creditosPendientes->sum('saldo_pendiente')
            ];

            $pdf = PDF::loadView('reportes.pdf_pendientes', $data)->setPaper('letter', 'landscape');
            return $pdf->stream('Reporte_Saldos_Pendientes_' . time() . '.pdf');
        }

        if ($request->tipo_reporte == 'credicells_consolidado') {
            $creditos = Credito::with(['inventario', 'pagos'])
                ->whereBetween('created_at', [$request->fecha_inicio . ' 00:00:00', $request->fecha_fin . ' 23:59:59'])
                ->orderBy('created_at', 'desc')
                ->get();
        
            $abonosCobrados = $creditos->flatMap->pagos->filter(function($pago) {
                return strtoupper(trim($pago->estatus)) === 'PAGADO';
            })->sum(function($pago) {
                return $pago->monto_pagado > 0 ? $pago->monto_pagado : $pago->monto_programado;
            });
        
            $totales = [
                'compra'          => $creditos->sum(fn($c) => $c->inventario->precio_compra ?? 0),
                'comision_tienda' => $creditos->sum(fn($c) => $c->inventario->comision_tienda ?? 1200), // 💡 Total Comisión
                'venta'           => $creditos->sum('total_credito'),
                'enganches'       => $creditos->sum('enganche_inicial'),
                'abonos_cobrados' => $abonosCobrados,
                'saldo_pendiente' => $creditos->sum('saldo_pendiente')
            ];
        
            $data = [
                'titulo'   => 'REPORTE CONSOLIDADO DE CRÉDITOS CREDICELLS',
                'creditos' => $creditos,
                'totales'  => $totales,
                'inicio'   => $request->fecha_inicio,
                'fin'      => $request->fecha_fin
            ];
        
            $pdf = PDF::loadView('reportes.pdf_credicells_consolidado', $data)->setPaper('letter', 'landscape');
            return $pdf->stream('Reporte_Consolidado_Credicells_' . time() . '.pdf');
        }
        
        if ($request->tipo_reporte == 'credicells_vendedores') {
            $query = Credito::with(['inventario.local', 'pagos'])
                ->whereBetween('created_at', [
                    $request->fecha_inicio . ' 00:00:00',
                    $request->fecha_fin . ' 23:59:59'
                ]);
        
            // 1. Filtro por Sucursal (a través de la relación inventario)
            // Nota: Si la columna 'local_id' está directo en la tabla 'creditos', cambia esto por: $query->where('local_id', $request->local_id);
            if ($request->filled('local_id') && $request->local_id !== 'todos') {
                $query->whereHas('inventario', function ($q) use ($request) {
                    $q->where('local_id', $request->local_id);
                });
            }
        
            // 2. Filtro por Vendedor (ajusta 'vendedor' si tu columna se llama distinto, ej. 'vendedor_nombre' o en inventario)
            if ($request->filled('vendedor_nombre')) {
                $vendedor = trim($request->vendedor_nombre);
                $query->where(function ($q) use ($vendedor) {
                    $q->where('vendedor', 'LIKE', "%{$vendedor}%")
                      ->orWhereHas('inventario', function ($subQ) use ($vendedor) {
                          $subQ->where('vendedor', 'LIKE', "%{$vendedor}%");
                      });
                });
            }
        
            $creditos = $query->orderBy('created_at', 'desc')->get();
        
            $abonosCobrados = $creditos->flatMap->pagos->filter(function ($pago) {
                return strtoupper(trim($pago->estatus)) === 'PAGADO';
            })->sum(function ($pago) {
                return $pago->monto_pagado > 0 ? $pago->monto_pagado : $pago->monto_programado;
            });
        
            $totales = [
                'compra'          => $creditos->sum(fn($c) => $c->inventario->precio_compra ?? 0),
                'comision_tienda' => $creditos->sum(fn($c) => $c->inventario->comision_tienda ?? 1200),
                'venta'           => $creditos->sum('total_credito'),
                'enganches'       => $creditos->sum('enganche_inicial'),
                'abonos_cobrados' => $abonosCobrados,
                'saldo_pendiente' => $creditos->sum('saldo_pendiente')
            ];
        
            // 3. Evaluar el formato solicitado (Excel vs PDF)
            if ($request->formato === 'excel') {
                return Excel::download(
                    new \App\Exports\CredicellsVendedoresExport($creditos, $totales, $request->fecha_inicio, $request->fecha_fin),
                    'Reporte_Vendedor_Credicells_' . date('Ymd_His') . '.xlsx'
                );
            }
        
            $data = [
                'titulo'          => 'REPORTE CREDITO CREDICELLS',
                'creditos'        => $creditos,
                'totales'         => $totales,
                'inicio'          => $request->fecha_inicio,
                'fin'             => $request->fecha_fin,
                'vendedor_filtro' => $request->vendedor_nombre ?? null
            ];
        
            $pdf = PDF::loadView('reportes.pdf_credicells_vendedor', $data)->setPaper('letter', 'landscape');
            return $pdf->stream('Reporte_Vendedor_Credicells_' . time() . '.pdf');
        }

        // --- Mantiene la lógica previa para Inventario general, Ventas, Excel y Gráficas ---
        $query = Inventario::with(['local', 'proveedor', 'credito.pagos']);

        if (in_array($request->tipo_reporte, ['ventas', 'eliminado'])) {
            $query->whereBetween('fecha_estatus', [$request->fecha_inicio . ' 00:00:00', $request->fecha_fin . ' 23:59:59']);
        }

        if ($request->tipo_reporte == 'inventario') {
            $query->whereIn('estatus', ['Disponible', 'Apartado']); 
        } else if ($request->tipo_reporte == 'ventas') {
            $query->where('estatus', 'Vendido');
            if ($request->has('sub_tipo_venta') && $request->sub_tipo_venta != 'todos') {
                $query->where('tipo_venta', $request->sub_tipo_venta);
            }
        } else if ($request->tipo_reporte == 'eliminado') {
            $query->where('estatus', 'Eliminado');
        }

        if ($request->local_id && $request->local_id != 'todos') {
            $query->where('local_id', $request->local_id);
        }

        $columnaOrden = ($request->tipo_reporte == 'inventario') ? 'created_at' : 'fecha_estatus';
        $resultados = $query->orderBy($columnaOrden, 'desc')->get();
        $mostrarPrecio = $request->boolean('mostrar_precio');

        switch ($request->formato) {
            case 'pdf':
                return $this->exportarPDF($resultados, $request, $mostrarPrecio);
            case 'excel':
                return Excel::download(new InventarioExport($resultados, $request->tipo_reporte, $mostrarPrecio), 'reporte_' . date('Ymd_His') . '.xlsx');
            case 'grafica':
                return $this->mostrarGrafica($resultados, $request);
        }
    }

    private function exportarPDF($resultados, $request, $mostrarPrecio = true)
    {
        $subTitulo = 'TODAS LAS VENTAS';
        if ($request->tipo_reporte == 'ventas' && $request->sub_tipo_venta != 'todos') {
            $subTitulo = 'VENTAS A ' . strtoupper($request->sub_tipo_venta);
        }

        // Totales financieros generales
        $totalCompra = $resultados->sum('precio_compra');
        $totalVenta = $resultados->sum('precio_venta');

        // Totales específicos acumulados para ventas a crédito en el PDF
        $totalEnganches = 0;
        $totalCobradoCredito = 0;
        $totalSaldoPendiente = 0;

        foreach ($resultados as $item) {
            if ($item->credito) {
                $totalEnganches += $item->credito->enganche_inicial;
                $totalCobradoCredito += $item->credito->pagos->where('estatus', 'Pagado')->sum('monto_pagado');
                $totalSaldoPendiente += $item->credito->saldo_pendiente;
            }
        }

        $data = [
            'titulo'               => $request->tipo_reporte == 'ventas' ? $subTitulo : 'REPORTE DE ' . strtoupper($request->tipo_reporte),
            'items'                => $resultados,
            'inicio'               => $request->fecha_inicio,
            'fin'                  => $request->fecha_fin,
            'vendedor_filtro'      => $request->vendedor_nombre ?? null,
            'total_compra'         => $totalCompra,
            'total_venta'          => $totalVenta,
            'total_enganches'      => $totalEnganches,
            'total_cobrado_cred'   => $totalCobradoCredito,
            'total_saldo_pendiente' => $totalSaldoPendiente,
            'tipo_reporte'         => $request->tipo_reporte,
            'sub_tipo_venta'       => $request->sub_tipo_venta ?? null,
            'mostrar_precio'       => $mostrarPrecio
        ];

        $pdf = PDF::loadView('reportes.pdf_template', $data)->setPaper('letter', 'landscape');
        return $pdf->stream('Reporte_' . time() . '.pdf');
    }

    private function mostrarGrafica($resultados, $request)
    {
        $datosGrafica = $resultados->groupBy('marca')->map(function ($row) {
            return [
                'cantidad'  => $row->count(),
                'inversion' => $row->sum('precio_compra'),
                'venta'     => $row->sum('precio_venta')
            ];
        });

        return view('reportes.graficas', compact('datosGrafica', 'request'));
    }
}