<?php 

namespace App\Http\Controllers;

use App\Models\Credito;
use App\Models\CreditoPago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CobranzaController extends Controller
{
    public function index()
    {
        // Créditos activos con saldo pendiente
        $creditosActivos = Credito::with(['inventario', 'pagos'])
            ->where('estatus', 'Activo')
            ->get()
            ->unique('inventario_id');

        // Historial de créditos pagados por completo
        $creditosLiquidados = Credito::with(['inventario', 'pagos'])
            ->where('estatus', 'Liquidado')
            ->get()
            ->unique('inventario_id');

        return view('cobranza.index', compact('creditosActivos', 'creditosLiquidados'));
    }

    public function registrarPago(Request $request, $pagoId)
    {
        $pago = CreditoPago::findOrFail($pagoId);
        
        $pago->update([
            'monto_pagado'    => $request->monto_pagado,
            'fecha_pago_real' => now(),
            'observaciones'   => $request->observaciones,
            'estatus'         => 'Pagado'
        ]);

        // Actualizar el saldo pendiente
        $credito = $pago->credito;
        $nuevoSaldo = $credito->saldo_pendiente - $request->monto_pagado;
        
        // 💡 Si el saldo llega a 0, se marca automáticamente como Liquidado
        $credito->update([
            'saldo_pendiente' => max(0, $nuevoSaldo),
            'estatus'         => $nuevoSaldo <= 0 ? 'Liquidado' : 'Activo'
        ]);

        return redirect()->back()->with('success', 'Pago registrado correctamente.');
    }

    /**
     * Permite agregar un pago / semana adicional al cliente
     */
    public function agregarPagoExtra(Request $request, $creditoId)
    {
        $request->validate([
            'monto_programado' => 'required|numeric|min:1',
            'fecha_programada' => 'required|date'
        ]);

        DB::transaction(function () use ($request, $creditoId) {
            $credito = Credito::findOrFail($creditoId);
            $ultimoPago = $credito->pagos()->orderBy('numero_pago', 'desc')->first();
            
            $siguienteNumeroPago = $ultimoPago ? ($ultimoPago->numero_pago + 1) : 1;
            $nuevoSaldo = $credito->saldo_pendiente + $request->monto_programado;

            // 1. Crear la nueva parcialidad extra
            CreditoPago::create([
                'credito_id'       => $credito->id,
                'numero_pago'      => $siguienteNumeroPago,
                'fecha_programada' => $request->fecha_programada,
                'monto_programado' => $request->monto_programado,
                'saldo_restante'   => $nuevoSaldo,
                'observaciones'   => $request->observaciones ?? 'Pago extraordinario / Semana extra',
                'estatus'          => 'Pendiente'
            ]);

            // 2. Actualizar el total de semanas y saldo del crédito
            $credito->update([
                'numero_semanas'  => $credito->numero_semanas + 1,
                'saldo_pendiente' => $nuevoSaldo
            ]);
        });

        return redirect()->back()->with('success', 'Nueva semana / pago agregado a la tabla correctamente.');
    }
    
    public function actualizarPagos(Request $request, $id)
    {
        DB::beginTransaction();
    
        try {
            $credito = Credito::findOrFail($id);
    
            // 1. Actualizar datos generales del crédito
            $credito->dia_pago         = $request->dia_pago;
            $credito->enganche_inicial = $request->enganche_inicial ?? 0;
    
            // IDs recibidos desde el formulario (excluye nulos/vacíos)
            $idsRecibidos = array_filter($request->pago_id ?? []);
    
            // 2. BORRADO FÍSICO: Eliminar abonos quitados en la interfaz
            if (!empty($idsRecibidos)) {
                CreditoPago::where('credito_id', $credito->id)
                    ->whereNotIn('id', $idsRecibidos)
                    ->delete();
            } else {
                // Si el usuario vació la tabla completa
                CreditoPago::where('credito_id', $credito->id)->delete();
            }
    
            // 3. ACTUALIZAR O CREAR LAS PARCIALIDADES RESTANTES
            if ($request->has('pago_id') && is_array($request->pago_id)) {
                foreach ($request->pago_id as $index => $pagoId) {
                    $fechaProg = $request->fecha_programada[$index] ?? null;
                    $montoProg = $request->monto_programado[$index] ?? 0;
                    $estatus   = strtoupper($request->estatus_pago[$index] ?? 'PENDIENTE');
    
                    if ($fechaProg) {
                        if (!empty($pagoId)) {
                            $pago = CreditoPago::find($pagoId);
                            if ($pago) {
                                $pago->numero_pago      = $index + 1;
                                $pago->fecha_programada = $fechaProg;
                                $pago->monto_programado = $montoProg;
                                $pago->estatus          = $estatus;
    
                                if ($estatus === 'PAGADO') {
                                    $pago->monto_pagado    = $montoProg;
                                    $pago->saldo_restante  = 0;
                                    $pago->fecha_pago_real = $pago->fecha_pago_real ?? now();
                                } else {
                                    $pago->monto_pagado    = 0;
                                    $pago->saldo_restante  = $montoProg;
                                    $pago->fecha_pago_real = null;
                                }
    
                                $pago->save();
                            }
                        } else {
                            CreditoPago::create([
                                'credito_id'       => $credito->id,
                                'numero_pago'      => $index + 1,
                                'fecha_programada' => $fechaProg,
                                'monto_programado' => $montoProg,
                                'monto_pagado'     => ($estatus === 'PAGADO') ? $montoProg : 0,
                                'saldo_restante'   => ($estatus === 'PAGADO') ? 0 : $montoProg,
                                'estatus'          => $estatus,
                                'fecha_pago_real'  => ($estatus === 'PAGADO') ? now() : null,
                            ]);
                        }
                    }
                }
            }
    
            // 4. VERIFICAR CANTIDAD DE PAGOS VIGENTES
            $totalPagos = CreditoPago::where('credito_id', $credito->id)->count();
    
            // 💡 CONDICIÓN AGREGADA: Si ya no tiene pagos agendados, se elimina el Crédito por completo
            if ($totalPagos === 0) {
                $credito->delete();
    
                DB::commit();
    
                return redirect()->back()->with('success', 'El crédito no contenía pagos agendados y fue eliminado correctamente.');
            }
    
            // 5. RECALCULAR SALDOS Y ESTATUS DEL CRÉDITO SI AÚN TIENE PAGOS
            $credito->numero_semanas = $totalPagos;
    
            $totalPagado = CreditoPago::where('credito_id', $credito->id)
                ->where('estatus', 'PAGADO')
                ->sum('monto_pagado');
    
            $saldoPendiente = ($credito->total_credito - $credito->enganche_inicial) - $totalPagado;
            $credito->saldo_pendiente = max(0, $saldoPendiente);
    
            if ($credito->saldo_pendiente <= 0) {
                $credito->estatus = 'LIQUIDADO';
            } else {
                $credito->estatus = 'ACTIVO';
            }
    
            $credito->save();
    
            DB::commit();
    
            return redirect()->back()->with('success', 'El plan de pagos y el estatus del crédito se actualizaron correctamente.');
    
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error al actualizar/borrar pagos de crédito: " . $e->getMessage());
    
            return redirect()->back()->with('error', 'Ocurrió un error al guardar los cambios: ' . (string)$e->getMessage());
        }
    }
}