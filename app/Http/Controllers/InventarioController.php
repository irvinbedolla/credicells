<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use NumberToWords\NumberToWords; // para convertir números(cantidades) a letras
use DateTime;
use Carbon\Carbon;
use App\Models\Inventario;
use App\Models\User;
use App\Models\Local;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Proveedor;
use App\Models\Marca;
use App\Models\InventarioImagen;
use App\Models\Credito;
use App\Models\CreditoPago;
use Illuminate\Support\Facades\Log;
    

class InventarioController extends Controller{


    public function index()
    {
        $user = auth()->user();

        $esAdmin = $user->hasRole('Super Usuario') || $user->hasRole('Administrador');
        $localId = $user->local_id ?? 0;

        // 1. Stock General (TODOS ven todos los equipos activos de todas las sucursales)
        $inventarios = Inventario::with(['local', 'proveedor', 'imagenes'])
            ->where('estatus', '=', 'Disponible')
            ->get();

        // 2. Historial de Vendidos (RESTRINGIDO por sucursal si es Vendedor)
        $historialVendidos = Inventario::with(['local', 'proveedor', 'imagenes'])
            ->where('estatus', 'Vendido')
            ->when(!$esAdmin, function ($query) use ($localId) {
                return $query->where('local_id', $localId);
            })
            ->get();

        // 3. Historial de Eliminados (RESTRINGIDO por sucursal si es Vendedor)
        $historialEliminados = Inventario::with(['local', 'proveedor', 'imagenes'])
            ->where('estatus', 'Eliminado')
            ->when(!$esAdmin, function ($query) use ($localId) {
                return $query->where('local_id', $localId);
            })
            ->get();

        // 4. Mi Sucursal (Solo teléfonos de la sucursal del usuario)
        $misInventarios = Inventario::with(['local', 'proveedor', 'imagenes'])
            ->where('local_id', $localId)
            ->where('estatus', 'Disponible')
            ->get();

        // Totales calculados sobre el stock disponible general o filtrado
        $totalVenta = $inventarios->where('estatus', 'Disponible')->sum('precio_venta');
        $totalEquipos = $inventarios->where('estatus', 'Disponible')->count();
        $locales = \App\Models\Local::all();

        return view('inventario.index', compact(
            'inventarios', 
            'misInventarios', 
            'historialVendidos', 
            'historialEliminados', 
            'totalVenta', 
            'totalEquipos',
            'locales'
        ));
    }

    public function create()
    {
        $locales = Local::all();
        $proveedores = Proveedor::orderBy('nombre', 'asc')->get();
        
        // 💡 Obtenemos todas las marcas ordenadas alfabéticamente
        $marcas = Marca::orderBy('nombre', 'asc')->get();

        return view('inventario.crear', compact('locales', 'proveedores', 'marcas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'imei'           => 'required|unique:inventarios,imei',
            'marca'          => 'required|string',
            'modelo'         => 'required|string',
            'color'          => 'required|string',
            'almacenamiento' => 'required|string',
            'ram'            => 'required|string',
            'local_id'       => 'required|exists:locales,id',
            'precio_compra'  => 'required|numeric',
            'precio_venta'   => 'required|numeric',
            'precio_contado' => 'required|numeric',
            'precio_credito' => 'required|numeric',
        ], [
            'imei.unique'   => 'El IMEI ingresado ya se encuentra registrado en el sistema.',
            'imei.required' => 'El campo IMEI es obligatorio.'
        ]);

        DB::transaction(function () use ($request) {
            Inventario::create([
                'local_id'         => $request->local_id,
                'proveedor_id'     => $request->proveedor_id ?? null,
                'numero_factura'   => $request->numero_factura ?? null,
                'precio_compra'    => $request->precio_compra,
                'precio_venta'     => $request->precio_venta,
                'precio_contado'   => $request->precio_contado,
                'precio_credito'   => $request->precio_credito,
                'marca'            => mb_strtoupper($request->marca),
                'modelo'           => $request->modelo,
                'imei'             => trim($request->imei),
                'color'            => $request->color,
                'almacenamiento'   => $request->almacenamiento,
                'ram'              => $request->ram,
                // 💡 Asignar fallback 'ALMACEN' si $request->almacen viene vacío
                'almacen'          => !empty($request->almacen) ? $request->almacen : 'ALMACEN',
                'detalles_fisicos' => $request->detalles_fisicos ?? null,
                'estatus'          => 'Disponible',
                'fecha_estatus'    => now()
            ]);
        });

        return redirect()->route('inventarios')->with('success', 'Nuevo equipo registrado correctamente.');
    }
    public function edit($id)
    {
        $equipo = Inventario::findOrFail($id);
        $locales = Local::all();
        $proveedores = Proveedor::orderBy('nombre', 'asc')->get();
        
        // 💡 Obtenemos todas las marcas ordenadas alfabéticamente
        $marcas = Marca::orderBy('nombre', 'asc')->get();

        return view('inventario.edit', compact('equipo', 'locales', 'proveedores', 'marcas'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $equipo = Inventario::findOrFail($id);

        // Validación ignorando el IMEI actual del mismo registro para que permita guardar si no cambió
        $request->validate([
            'local_id'         => 'required|exists:locales,id',
            'marca'            => 'required|string|max:255',
            'modelo'           => 'required|string|max:255',
            'imei'             => 'required|string|max:100|unique:inventarios,imei,' . $equipo->id,
            'color'            => 'required|string|max:100',
            'almacenamiento'   => 'required|string|max:50',
            'ram'              => 'required|string|max:50',
            'precio_contado'   => 'required|numeric|min:0',
            'precio_credito'   => 'required|numeric|min:0',
            'almacen'          => 'required|string|max:255',
            'estatus'          => 'required|in:Disponible,Apartado,Vendido',
            'detalles_fisicos' => 'nullable|string',
            'foto'             => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'identificacion'   => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        $datos = $request->except(['foto', 'identificacion']);

        // Controlar subida de la nueva foto del celular
        if ($request->hasFile('foto')) {
            // Eliminamos la foto anterior del disco si existe
            if ($equipo->foto_path && Storage::disk('public')->exists($equipo->foto_path)) {
                Storage::disk('public')->delete($equipo->foto_path);
            }
            // Guardamos la nueva
            $datos['foto_path'] = $request->file('foto')->store('celulares', 'public');
        }

        // Controlar subida de la nueva Identificación Oficial
        if ($request->hasFile('identificacion')) {
            // Eliminamos el archivo anterior (imagen o PDF) del disco si existe
            if ($equipo->identificacion_path && Storage::disk('public')->exists($equipo->identificacion_path)) {
                Storage::disk('public')->delete($equipo->identificacion_path);
            }
            // Guardamos el nuevo archivo
            $datos['identificacion_path'] = $request->file('identificacion')->store('identificaciones', 'public');
        }

        // Actualizamos los datos en la base de datos
        $equipo->update($datos);

        return redirect()->route('inventarios')
                         ->with('success', 'Los datos del equipo celular han sido actualizados con éxito.');
    }

    public function destroy(Request $request, $id)
    {
        $request->validate([
            'motivo_eliminacion' => 'required|string|max:500'
        ]);

        $equipo = Inventario::findOrFail($id);
        
        $equipo->estatus = 'Eliminado';
        $equipo->fecha_estatus = now();
        $equipo->motivo_eliminacion = $request->motivo_eliminacion;
                $equipo->user_id_movimiento = auth()->id(); 

        $equipo->save();
        
        return redirect()->route('inventarios')->with('success', 'El equipo se movió al historial de bajas correctamente.');
    }

    public function cambiarEstatus(Request $request, $id)
    {
        $request->validate([
            'estatus' => 'required|in:Disponible,Apartado,Vendido'
        ]);

        DB::transaction(function () use ($request, $id) {
            $datosActualizar = [
                'estatus'            => $request->estatus,
                'fecha_estatus'      => $request->fecha_venta ?? now(),
                'user_id_movimiento' => auth()->id()
            ];

            // 1. Si cambia a Vendido, adjuntamos la información de la operación
            if ($request->estatus === 'Vendido') {
                $datosActualizar['tipo_venta']        = $request->tipo_venta;
                $datosActualizar['vendedor_nombre']   = $request->vendedor_nombre;
                $datosActualizar['cliente_nombre']    = $request->cliente_nombre;
                $datosActualizar['cliente_telefono']  = $request->cliente_telefono;
                $datosActualizar['cliente_direccion'] = $request->cliente_direccion;
                $datosActualizar['cliente_ine_texto'] = $request->cliente_ine_texto;

                // 💡 ASIGNAR COMISIÓN SOLO SI ES CRÉDITO CREDICELLS
                if ($request->tipo_venta === 'Crédito Credicells') {
                    $datosActualizar['comision_tienda'] = $request->comision_tienda ?? 0;
                } else {
                    $datosActualizar['comision_tienda'] = 0; // Se reinicia si no es Credicells
                }

                if ($request->hasFile('cliente_ine_foto')) {
                    $path = $request->file('cliente_ine_foto')->store('identificaciones', 'public');
                    $datosActualizar['identificacion_path'] = $path;
                }
            }

            // 2. Actualizar el registro del inventario
            $equipo = Inventario::findOrFail($id);
            $equipo->update($datosActualizar);

            // 3. Generación del Crédito Credicells con pagos dinámicos
            if ($request->estatus === 'Vendido' && $request->tipo_venta === 'Crédito Credicells') {
                $fechas = $request->pagos_fechas ?? [];
                $montos = $request->pagos_montos ?? [];
                
                $enganche = $request->enganche_inicial ?? 0;
                $saldoFinanciar = array_sum($montos);
                $totalCredito = $saldoFinanciar + $enganche;
                $cantidadPagos = count($fechas);
            
                // Busca si ya existe un crédito para este equipo o crea uno nuevo
                $credito = Credito::updateOrCreate(
                    ['inventario_id' => $equipo->id],
                    [
                        'cliente_nombre'   => $request->cliente_nombre,
                        'cliente_telefono' => $request->cliente_telefono,
                        'dia_pago'         => $request->dia_pago,
                        'total_credito'    => $totalCredito,
                        'enganche_inicial' => $enganche,
                        'numero_semanas'   => $cantidadPagos,
                        'monto_semanal'    => $cantidadPagos > 0 ? ($saldoFinanciar / $cantidadPagos) : 0,
                        'saldo_pendiente'  => $saldoFinanciar,
                        'estatus'          => 'Activo'
                    ]
                );
            
                // Limpiar parcialidades anteriores para evitar duplicados si se re-registra la venta
                $credito->pagos()->delete();
            
                // Insertar las N parcialidades enviadas dinámicamente
                $saldoAcumulado = $saldoFinanciar;
                foreach ($fechas as $index => $fecha) {
                    $monto = $montos[$index] ?? 0;
                    $saldoAcumulado -= $monto;
            
                    CreditoPago::create([
                        'credito_id'       => $credito->id,
                        'numero_pago'      => $index + 1,
                        'fecha_programada' => $fecha,
                        'monto_programado' => $monto,
                        'saldo_restante'   => max(0, $saldoAcumulado),
                        'estatus'          => 'Pendiente'
                    ]);
                }
            }
        });

        return redirect()->route('inventarios')->with('success', 'Estatus actualizado correctamente.');    
    }

    public function traspasarLocal(Request $request, $id)
    {
        $request->validate([
            'local_id' => 'required|exists:locales,id'
        ]);

        // Ejecución rápida mediante Transacción SQL para evitar bloqueos
        DB::transaction(function () use ($request, $id) {
            Inventario::where('id', $id)->update([
                'local_id' => $request->local_id,
                'updated_at' => now()
            ]);
        });

        return redirect()->route('inventarios')->with('success', 'Equipo traspasado correctamente.');
    }

    public function regresarStock(Request $request, $id)
    {
        $equipo = Inventario::findOrFail($id);
        $user = auth()->user();

        // Validar autorización por Rol y Sucursal
        if ($user->hasRole('Super Usuario') || ($user->hasRole('Vendedor') && $user->local_id == $equipo->local_id)) {
            
            // 1. Revertir el estatus
            $equipo->estatus = 'Disponible';
            $equipo->fecha_estatus = now();

            // 2. Anexar el motivo a las observaciones/detalles físicos del equipo
            $motivo = $request->input('motivo_regreso', 'No se especificó motivo de cancelación.');
            $registroNota = "\n[" . date('d/m/Y H:i') . " - Cancelación/Devolución por " . $user->name . "]: " . $motivo;
            
            $equipo->detalles_fisicos = trim($equipo->detalles_fisicos . " " . $registroNota);

            // 3. Limpiar los datos del comprador anterior
            $equipo->tipo_venta = null;
            $equipo->cliente_nombre = null;
            $equipo->cliente_telefono = null;
            $equipo->cliente_direccion = null;
            $equipo->cliente_ine_texto = null;
            $equipo->user_id_movimiento = null;

            if ($equipo->identificacion_path) {
                \Storage::disk('public')->delete($equipo->identificacion_path);
                $equipo->identificacion_path = null;
            }

            $equipo->save();

            return redirect()->back()->with('success', 'El equipo regresó a Stock Disponible y se registraron las observaciones.');
        }

        abort(403, 'No tienes autorización para realizar esta operación.');
    }
    
    public function actualizarVenta(Request $request, $id)
    {
        // 1. REGISTRO DE ENTRADA EN LOGS
        Log::info("=== INICIO ACTUALIZAR VENTA ID: {$id} ===");
        Log::info("Datos recibidos en Request:", $request->all());

        // 2. Transacción de Base de Datos
        DB::beginTransaction();

        try {
            $equipo = Inventario::findOrFail($id);

            // Actualizar campos principales en Inventario
            $equipo->fecha_estatus   = $request->fecha_venta . ' ' . date('H:i:s');
            $equipo->tipo_venta      = $request->tipo_venta;
            $equipo->precio_venta    = $request->precio_venta;
            $equipo->vendedor_nombre = $request->vendedor_nombre;
            $equipo->comision_tienda = $request->comision_tienda ?? 0;

            // Actualizar cliente
            $equipo->cliente_nombre    = $request->cliente_nombre;
            $equipo->cliente_telefono  = $request->cliente_telefono;
            $equipo->cliente_direccion = $request->cliente_direccion;
            $equipo->cliente_ine_texto = $request->cliente_ine_texto;

            // Foto INE
            if ($request->hasFile('cliente_ine_foto')) {
                if ($equipo->identificacion_path) {
                    Storage::disk('public')->delete($equipo->identificacion_path);
                }
                $equipo->identificacion_path = $request->file('cliente_ine_foto')->store('identificaciones', 'public');
            }

            $guardadoEquipo = $equipo->save();
            Log::info("Inventario guardado con éxito:", ['resultado' => $guardadoEquipo]);

            // Manejo de Crédito Credicells
            if ($request->tipo_venta === 'Crédito Credicells') {

                $montoTotal   = $request->precio_venta ?? 0;
                $enganche     = $request->enganche_inicial ?? 0;
                $numSemanas   = is_array($request->pagos_fechas) ? count($request->pagos_fechas) : 0;
                $montoSemanal = $request->pagos_montos[0] ?? 0;
                $saldoPend    = $montoTotal - $enganche;

                // Se agregan todos los campos NOT NULL al segundo parámetro de firstOrCreate
                $credito = Credito::firstOrCreate(
                    ['inventario_id' => $equipo->id],
                    [
                        'cliente_nombre'   => $request->cliente_nombre ?? 'Cliente no registrado',
                        'cliente_telefono' => $request->cliente_telefono ?? '',
                        'dia_pago'         => $request->dia_pago ?? 'LUNES',
                        'total_credito'    => $montoTotal,
                        'enganche_inicial' => $enganche,
                        'numero_semanas'   => $numSemanas,
                        'monto_semanal'    => $montoSemanal,
                        'saldo_pendiente'  => $saldoPend,
                        'estatus'          => 'ACTIVO'
                    ]
                );

                // Se actualiza por si el crédito ya existía
                $credito->update([
                    'cliente_nombre'   => $request->cliente_nombre,
                    'cliente_telefono' => $request->cliente_telefono,
                    'dia_pago'         => $request->dia_pago,
                    'total_credito'    => $montoTotal,
                    'enganche_inicial' => $enganche,
                    'numero_semanas'   => $numSemanas,
                    'monto_semanal'    => $montoSemanal,
                    'saldo_pendiente'  => $saldoPend,
                ]);

                Log::info("Crédito actualizado correctamente ID:", ['credito_id' => $credito->id]);

                // Limpiar y guardar la nueva tabla de pagos
                CreditoPago::where('credito_id', $credito->id)->delete();

                if ($request->has('pagos_fechas') && is_array($request->pagos_fechas)) {
                    $contadorPagos = 0;
                    foreach ($request->pagos_fechas as $index => $fecha) {
                        if (!empty($fecha) && isset($request->pagos_montos[$index])) {
                            CreditoPago::create([
                                'credito_id'       => $credito->id,
                                'numero_pago'      => $index + 1,
                                'fecha_programada' => $fecha,
                                'monto_programado' => $request->pagos_montos[$index],
                                'monto_pagado'     => 0,
                                'saldo_restante'   => $request->pagos_montos[$index],
                                'estatus'          => 'PENDIENTE',
                            ]);
                            $contadorPagos++;
                        }
                    }
                    Log::info("Total de parcialidades recreadas:", ['cantidad' => $contadorPagos]);
                } else {
                    Log::warning("Atención: No se recibieron arreglos de 'pagos_fechas' en la solicitud.");
                }

            } else {
                // Si cambió a un método sin crédito (Contado, PayJoy, KrediYa)
                $credito = Credito::where('inventario_id', $equipo->id)->first();
                if ($credito) {
                    CreditoPago::where('credito_id', $credito->id)->delete();
                    $credito->delete();
                    Log::info("Crédito anterior eliminado por cambio de método de venta.");
                }
            }

            // Confirmar transacción
            DB::commit();
            Log::info("=== TRANSACCIÓN EXITOSA Y GUARDADA CON ÉXITO ===");

            return redirect()->back()->with('success', 'La venta y el plan de pagos se actualizaron correctamente.');

        } catch (\Exception $e) {
            // Rollback en caso de excepción
            DB::rollBack();
            
            Log::error("!!! ERROR AL GUARDAR LA VENTA !!!", [
                'mensaje' => $e->getMessage(),
                'linea'   => $e->getLine(),
                'archivo' => $e->getFile()
            ]);

            $mensajeError = (string) $e->getMessage();

            return redirect()->back()->with('error', 'Ocurrió un error al guardar: ' . $mensajeError);
        }
    }

    // Guardar fotos adicionales desde el modal de la galería
    public function agregarFotos(Request $request, $id)
    {
        $request->validate([
            'fotos.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096'
        ]);

        $equipo = Inventario::findOrFail($id);

        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $file) {
                $path = $file->store('inventario', 'public');
                $equipo->imagenes()->create(['foto_path' => $path]);
            }
        }

        return back()->with('success', 'Fotografías agregadas correctamente.');
    }

    // Eliminar una fotografía específica
    public function eliminarFoto($id)
    {
    $imagen = InventarioImagen::findOrFail($id);
    Storage::disk('public')->delete($imagen->foto_path);
    $imagen->delete();

    return back()->with('success', 'Fotografía eliminada.');
    }

    public function obtenerFotosJSON($id)
    {
        $equipo = Inventario::with('imagenes')->findOrFail($id);
        return response()->json($equipo->imagenes);
    }

    public function qr(){
        return view('QR.qr');
    }
}