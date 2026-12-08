<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Inventario;
use App\Models\Credito;
use App\Models\CreditoPago;
use App\Models\Local;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        addVendors(['amcharts', 'amcharts-maps', 'amcharts-stock']);
        
        $user = auth()->user();
        $userRole = $user->roles->pluck('name')->all();
        $esSuperUsuario = $user->hasRole('Super Usuario');
        $hoy = Carbon::today();

        // 1. Indicadores Generales
        $queryInventario = Inventario::query();
        if (!$esSuperUsuario) {
            $queryInventario->where('local_id', $user->local_id);
        }

        $equiposDisponibles = (clone $queryInventario)->where('estatus', 'Disponible')->count();
        $ventasMes = (clone $queryInventario)
            ->where('estatus', 'Vendido')
            ->whereMonth('fecha_estatus', now()->month)
            ->whereYear('fecha_estatus', now()->year)
            ->count();

        // 2. Ventas Pendientes Globales (Super Usuario)
        $ventasPendientesGlobales = collect();
        if ($esSuperUsuario) {
            $ventasPendientesGlobales = Inventario::with('local')
                ->whereIn('estatus', ['Pagado Web', 'Apartado'])
                ->orderBy('fecha_estatus', 'asc')
                ->get();
        }

        // 3. Cobros Faltantes (Atrasados y de la Semana Pendientes)
        $queryPagos = CreditoPago::with([
                'credito.inventario.local',
                // 💡 Cargar ÚNICAMENTE los pagos pendientes cuya fecha NO sea mayor a hoy
                'credito.pagos' => function ($q) use ($hoy) {
                    $q->where('estatus', 'Pendiente')
                      ->whereDate('fecha_programada', '<=', $hoy);
                }
            ])
            ->where('estatus', 'Pendiente')
            ->whereHas('credito', function ($q) {
                $q->where('estatus', 'Activo');
            });

        // Condición: Super Usuario ve TODO; los demás únicamente de su sucursal
        if (!$esSuperUsuario) {
            $queryPagos->whereHas('credito.inventario', function ($q) use ($user) {
                $q->where('local_id', $user->local_id);
            });
        }

        // Cobros de la semana pendientes (Hoy y próximos 7 días)
        $cobrosActuales = (clone $queryPagos)
            ->whereDate('fecha_programada', '>=', $hoy)
            ->whereDate('fecha_programada', '<=', $hoy->copy()->addDays(7))
            ->orderBy('fecha_programada', 'asc')
            ->get();

        // Cobros atrasados (Vencidos antes de hoy)
        $cobrosAtrasados = (clone $queryPagos)
            ->whereDate('fecha_programada', '<', $hoy)
            ->orderBy('fecha_programada', 'asc')
            ->get();

        // =========================================================
        // 4. DATOS PARA LAS GRÁFICAS (Chart.js)
        // =========================================================
        
        // Gráfica A: Ventas de los últimos 6 meses (Global o por Local)
        $mesesLabels = [];
        $ventasMensualesData = [];

        for ($i = 5; $i >= 0; $i--) {
            $fecha = now()->subMonths($i);
            $mesesLabels[] = ucfirst($fecha->translatedFormat('M Y'));

            $qMes = Inventario::where('estatus', 'Vendido')
                ->whereMonth('fecha_estatus', $fecha->month)
                ->whereYear('fecha_estatus', $fecha->year);

            if (!$esSuperUsuario) {
                $qMes->where('local_id', $user->local_id);
            }

            $ventasMensualesData[] = $qMes->count();
        }

        // Gráfica B: Comparativa por Sucursal (Super Usuario) o Tipos de Venta (Local)
        $graficaSecundariaLabels = [];
        $graficaSecundariaData = [];

        if ($esSuperUsuario) {
            // Ventas del mes actual agrupadas por Local
            $ventasPorLocal = Inventario::select('local_id', DB::raw('count(*) as total'))
                ->where('estatus', 'Vendido')
                ->whereMonth('fecha_estatus', now()->month)
                ->whereYear('fecha_estatus', now()->year)
                ->with('local')
                ->groupBy('local_id')
                ->get();

            foreach ($ventasPorLocal as $item) {
                $graficaSecundariaLabels[] = $item->local->nombre ?? 'Sin Local';
                $graficaSecundariaData[] = $item->total;
            }
        } else {
            // Ventas del mes actual agrupadas por Tipo de Venta en su sucursal
            $ventasPorTipo = Inventario::select('tipo_venta', DB::raw('count(*) as total'))
                ->where('estatus', 'Vendido')
                ->where('local_id', $user->local_id)
                ->whereMonth('fecha_estatus', now()->month)
                ->whereYear('fecha_estatus', now()->year)
                ->groupBy('tipo_venta')
                ->get();

            foreach ($ventasPorTipo as $item) {
                $graficaSecundariaLabels[] = $item->tipo_venta ?? 'Contado';
                $graficaSecundariaData[] = $item->total;
            }
        }

        return view('pages/dashboards.index', compact(
            'userRole',
            'esSuperUsuario',
            'equiposDisponibles',
            'ventasMes',
            'ventasPendientesGlobales',
            'cobrosActuales',
            'cobrosAtrasados',
            'mesesLabels',
            'ventasMensualesData',
            'graficaSecundariaLabels',
            'graficaSecundariaData'
        ));
    }
}