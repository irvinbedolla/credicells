@extends('layouts.app')



@section('content')
    <section class="section">
        <div class="section-header">
            <h3 class="page__heading"><i class="fas fa-hand-holding-usd"></i> Módulo de Cobranza y Ventas a Crédito</h3>
        </div>
        <div class="section-body">
            <div class="card shadow-sm">
                <div class="card-body">
                    
                    {{-- NAV TABS (Bootstrap 5) --}}
                    <ul class="nav nav-pills mb-4" id="cobranzaTabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active font-weight-bold" id="activos-tab" data-bs-toggle="pill" data-bs-target="#activos" type="button" role="tab">
                                <i class="fas fa-clock text-warning"></i> Créditos Activos ({{ $creditosActivos->count() }})
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link font-weight-bold text-success" id="liquidados-tab" data-bs-toggle="pill" data-bs-target="#liquidados" type="button" role="tab">
                                <i class="fas fa-check-circle"></i> Historial de Liquidados ({{ $creditosLiquidados->count() }})
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="cobranzaTabsContent">
                        
                        {{-- TAB 1: CRÉDITOS ACTIVOS --}}
                        <div class="tab-pane fade show active" id="activos" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-striped" id="tabla_activos">
                                    <thead class="bg-primary text-white">
                                        <th style="color: #fff;">Cliente</th>
                                        <th style="color: #fff;">Teléfono</th>
                                        <th style="color: #fff;">Equipo / IMEI</th>
                                        <th style="color: #fff;">Día Pago</th>
                                        <th style="color: #fff;">Saldo Pendiente</th>
                                        <th style="color: #fff;" class="text-center">Acciones</th>
                                    </thead>
                                    <tbody>
                                        @foreach($creditosActivos as $c)
                                        <tr>
                                            <td class="font-weight-bold">{{ $c->cliente_nombre }}</td>
                                            <td>{{ $c->cliente_telefono }}</td>
                                            <td>{{ $c->inventario->modelo ?? 'N/A' }}<br><small class="text-muted">{{ $c->inventario->imei }}</small></td>
                                            <td><span class="badge bg-warning text-dark">{{ $c->dia_pago }}</span></td>
                                            <td class="text-danger font-weight-bold">${{ number_format($c->saldo_pendiente, 2) }}</td>
                                            <td class="text-center align-middle">
                                                <div class="d-flex justify-content-center align-items-center gap-1">
                                                    <button type="button" class="btn btn-sm btn-info font-weight-bold text-white" data-bs-toggle="modal" data-bs-target="#modalPagosActivo{{ $c->id }}">
                                                        <i class="fas fa-list-ol"></i> Ver Tabla de Pagos
                                                    </button>
                                                    <button type="button" 
                                                        class="btn btn-sm btn-warning font-weight-bold text-white btn-abrir-editar-credito"
                                                        data-id="{{ $c->id }}"
                                                        data-cliente="{{ $c->cliente_nombre }}"
                                                        data-equipo="{{ $c->inventario->marca ?? '' }} {{ $c->inventario->modelo ?? '' }}"
                                                        data-imei="{{ $c->inventario->imei ?? '' }}"
                                                        data-enganche="{{ $c->enganche_inicial }}"
                                                        data-dia-pago="{{ $c->dia_pago }}"
                                                        data-pagos='@json($c->pagos)'
                                                        data-action="{{ route('creditos.actualizarPagos', $c->id) }}">
                                                        <i class="fas fa-edit"></i> Editar Crédito
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- TAB 2: HISTORIAL DE LIQUIDADOS --}}
                            <div class="tab-pane fade" id="liquidados" role="tabpanel">
                                <div class="alert alert-light border font-weight-bold text-dark mb-3">
                                    <i class="fas fa-history text-success"></i> Registro histórico de equipos financiados cuyos pagos fueron cubiertos al 100%.
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped" id="tabla_liquidados">
                                        <thead class="bg-success text-white">
                                            <th>Cliente</th>
                                            <th>Teléfono</th>
                                            <th>Equipo / IMEI</th>
                                            <th>Total Cobrado</th>
                                            <th>Fecha de Liquidación</th>
                                            <th class="text-center">Acciones</th>
                                        </thead>
                                        <tbody>
                                            @foreach($creditosLiquidados as $cL)
                                            @php
                                                $ultimoAbono = $cL->pagos->where('estatus', 'Pagado')->sortByDesc('fecha_pago_real')->first();
                                            @endphp
                                            <tr>
                                                <td class="font-weight-bold">{{ $cL->cliente_nombre }}</td>
                                                <td>{{ $cL->cliente_telefono }}</td>
                                                <td>{{ $cL->inventario->modelo ?? 'N/A' }}<br><small class="text-muted">{{ $cL->inventario->imei }}</small></td>
                                                <td class="text-success font-weight-bold">${{ number_format($cL->total_credito, 2) }}</td>
                                                <td>
                                                    <i class="fas fa-calendar-check text-success"></i> 
                                                    {{ $ultimoAbono && $ultimoAbono->fecha_pago_real ? \Carbon\Carbon::parse($ultimoAbono->fecha_pago_real)->format('d/m/Y H:i') : $cL->updated_at->format('d/m/Y') }}
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-outline-success font-weight-bold" data-bs-toggle="modal" data-bs-target="#modalPagosLiquidado{{ $cL->id }}">
                                                        <i class="fas fa-receipt"></i> Consultar Historial
                                                    </button>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MODALES PARA CRÉDITOS ACTIVOS (Bootstrap 5) --}}
    @foreach($creditosActivos as $c)
        <div class="modal fade" id="modalPagosActivo{{ $c->id }}" data-bs-backdrop="static" data-bs-keyboard="false" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-info text-white">
                        <h5 class="modal-title font-weight-bold">
                            <i class="fas fa-list-ol"></i> Historial de Pagos: {{ $c->cliente_nombre }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-dark">
                        <div class="row mb-3 bg-light p-2 rounded border">
                            <div class="col-md-4"><strong>Total Crédito:</strong> ${{ number_format($c->total_credito, 2) }}</div>
                            <div class="col-md-4"><strong>Enganche:</strong> ${{ number_format($c->enganche_inicial, 2) }}</div>
                            <div class="col-md-4">
                                <strong>Saldo Pendiente:</strong> 
                                <span class="text-danger font-weight-bold">${{ number_format($c->saldo_pendiente, 2) }}</span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="font-weight-bold text-dark mb-0">Tabla de Amortización</h6>
                            <button class="btn btn-sm btn-success font-weight-bold" type="button" data-bs-toggle="collapse" data-bs-target="#formPagoExtraActivo{{ $c->id }}">
                                <i class="fas fa-plus-circle"></i> + Agregar Pago Extra
                            </button>
                        </div>

                        <div class="collapse mb-3" id="formPagoExtraActivo{{ $c->id }}">
                            <form action="{{ route('cobranza.agregarPagoExtra', $c->id) }}" method="POST" class="bg-light p-3 rounded border border-success">
                                @csrf
                                <h6 class="text-success font-weight-bold small mb-2"><i class="fas fa-plus"></i> Nueva Parcialidad Extraordinaria</h6>
                                <div class="row">
                                    <div class="col-md-4 form-group mb-2">
                                        <label class="small font-weight-bold">Monto ($) *</label>
                                        <input type="number" step="0.01" name="monto_programado" class="form-control form-control-sm font-weight-bold" value="{{ $c->monto_semanal }}" required>
                                    </div>
                                    <div class="col-md-4 form-group mb-2">
                                        <label class="small font-weight-bold">Fecha Programada *</label>
                                        <input type="date" name="fecha_programada" class="form-control form-control-sm font-weight-bold" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                    <div class="col-md-4 form-group mb-2">
                                        <label class="small font-weight-bold">Concepto / Nota</label>
                                        <input type="text" name="observaciones" class="form-control form-control-sm" placeholder="Ej. Reestructuración">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-xs btn-success font-weight-bold mt-1 px-3">Confirmar y Añadir a la Tabla</button>
                            </form>
                        </div>

                        <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
                            <table class="table table-sm table-bordered">
                                <thead class="bg-dark text-white">
                                    <th>No. Sem</th>
                                    <th>Fecha Prog.</th>
                                    <th>Monto Prog.</th>
                                    <th>Estado</th>
                                    <th>Observaciones</th>
                                    <th>Acción</th>
                                </thead>
                                <tbody>
                                    @foreach($c->pagos as $p)
                                    <tr class="{{ $p->estatus == 'Pagado' ? 'table-success' : '' }}">
                                        <td class="font-weight-bold">{{ $p->numero_pago }}/{{ $c->numero_semanas }}</td>
                                        <td>{{ \Carbon\Carbon::parse($p->fecha_programada)->format('d/m/Y') }}</td>
                                        <td>${{ number_format($p->monto_programado, 2) }}</td>
                                        <td>
                                            @if($p->estatus == 'Pagado')
                                                <span class="badge bg-success"><i class="fas fa-check"></i> Pagado</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Pendiente</span>
                                            @endif
                                        </td>
                                        <td><small>{{ $p->observaciones ?? '-' }}</small></td>
                                        <td>
                                            @if($p->estatus == 'Pendiente')
                                                <form action="{{ route('cobranza.registrarPago', $p->id) }}" method="POST" class="d-flex">
                                                    @csrf
                                                    <input type="hidden" name="monto_pagado" value="{{ $p->monto_programado }}">
                                                    <input type="text" name="observaciones" class="form-control form-control-sm mr-1" placeholder="Nota de depósito">
                                                    <button type="submit" class="btn btn-xs btn-success font-weight-bold">Abonar</button>
                                                </form>
                                            @else
                                                <small class="text-success font-weight-bold">
                                                    {{ $p->fecha_pago_real ? \Carbon\Carbon::parse($p->fecha_pago_real)->format('d/m/Y H:i') : 'Pagado' }}
                                                </small>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary font-weight-bold" data-bs-dismiss="modal">Cerrar Ventana</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    {{-- MODALES PARA HISTORIAL LIQUIDADOS (Bootstrap 5) --}}
    @foreach($creditosLiquidados as $cL)
        <div class="modal fade" id="modalPagosLiquidado{{ $cL->id }}" data-bs-backdrop="static" data-bs-keyboard="false" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title font-weight-bold">
                            <i class="fas fa-check-circle"></i> Historial de Pagos: {{ $cL->cliente_nombre }} (Liquidado)
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-dark">
                        <div class="row mb-3 bg-light p-2 rounded border">
                            <div class="col-md-4"><strong>Total Crédito:</strong> ${{ number_format($cL->total_credito, 2) }}</div>
                            <div class="col-md-4"><strong>Enganche:</strong> ${{ number_format($cL->enganche_inicial, 2) }}</div>
                            <div class="col-md-4">
                                <strong>Saldo Pendiente:</strong> 
                                <span class="text-success font-weight-bold">$0.00 (Liquidado)</span>
                            </div>
                        </div>

                        <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
                            <table class="table table-sm table-bordered">
                                <thead class="bg-dark text-white">
                                    <th>No. Sem</th>
                                    <th>Fecha Prog.</th>
                                    <th>Monto Prog.</th>
                                    <th>Estado</th>
                                    <th>Observaciones / Comprobante</th>
                                    <th>Fecha de Pago</th>
                                </thead>
                                <tbody>
                                    @foreach($cL->pagos as $p)
                                    <tr class="table-success">
                                        <td class="font-weight-bold">{{ $p->numero_pago }}/{{ $cL->numero_semanas }}</td>
                                        <td>{{ \Carbon\Carbon::parse($p->fecha_programada)->format('d/m/Y') }}</td>
                                        <td>${{ number_format($p->monto_programado, 2) }}</td>
                                        <td><span class="badge bg-success"><i class="fas fa-check"></i> Pagado</span></td>
                                        <td><small class="text-dark">{{ $p->observaciones ?? '-' }}</small></td>
                                        <td>
                                            <small class="text-success font-weight-bold">
                                                <i class="fas fa-calendar-check"></i> 
                                                {{ $p->fecha_pago_real ? \Carbon\Carbon::parse($p->fecha_pago_real)->format('d/m/Y H:i') : 'Pagado' }}
                                            </small>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary font-weight-bold" data-bs-dismiss="modal">Cerrar Ventana</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <div class="modal fade" id="modalEditarCreditoPagos" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-edit"></i> Editar Plan de Pagos - <span id="lblClienteCredito"></span>
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
            
                <form id="formEditarCreditoPagos" method="POST" action="">
                    @csrf
                    @method('PUT')

                    <div class="modal-body text-dark">
                        <div class="alert alert-light border small mb-3">
                            <strong>Equipo:</strong> <span id="lblEquipoCredito"></span> | 
                            <strong>IMEI:</strong> <span id="lblImeiCredito"></span>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold small">Día de Pago Preferente</label>
                                <select name="dia_pago" id="editCreditoDiaPago" class="form-control font-weight-bold">
                                    <option value="LUNES">Lunes</option>
                                    <option value="MARTES">Martes</option>
                                    <option value="MIÉRCOLES">Miércoles</option>
                                    <option value="JUEVES">Jueves</option>
                                    <option value="VIERNES">Viernes</option>
                                    <option value="SÁBADO">Sábado</option>
                                    <option value="DOMINGO">Domingo</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold small">Enganche Inicial ($)</label>
                                <input type="number" step="0.01" name="enganche_inicial" id="editCreditoEnganche" class="form-control font-weight-bold">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="font-weight-bold text-primary mb-0">
                                <i class="fas fa-list-ol"></i> Desglose de Parcialidades y Estatus
                            </h6>
                            <!-- BOTÓN PARA ELIMINAR TODOS LOS PAGOS DE UN SOLO CLIC -->
                            <button type="button" class="btn btn-sm btn-outline-danger font-weight-bold" id="btnVaciarTodosPagos">
                                <i class="fas fa-trash-alt mr-1"></i> Eliminar Todos los Pagos
                            </button>
                        </div>

                        <div class="row font-weight-bold small bg-light py-2 border-bottom text-muted mb-2">
                            <div class="col-1 text-center">#</div>
                            <div class="col-4">Fecha Programada</div>
                            <div class="col-3">Monto ($)</div>
                            <div class="col-3">Estatus del Pago</div>
                            <div class="col-1 text-center">Borrar</div>
                        </div>

                        <div id="contenedorEditarPagosCredito" style="max-height: 350px; overflow-y: auto;" class="pr-2">
                            <!-- Las filas se renderizan dinámicamente -->
                        </div>
                    </div>

                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-warning font-weight-bold text-white px-4">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {

            // Idioma estándar en español para DataTables
            const idiomaEspanol = {
                "sProcessing":     "Procesando...",
                "sLengthMenu":     "Mostrar _MENU_ registros",
                "sZeroRecords":    "No se encontraron resultados",
                "sEmptyTable":     "Ningún dato disponible en esta tabla",
                "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
                "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
                "sSearch":         "Buscar:",
                "oPaginate": {
                    "sFirst":    "Primero",
                    "sLast":     "Último",
                    "sNext":     "Siguiente",
                    "sPrevious": "Anterior"
                }
            };

            // Inicializar DataTables usando las clases y contenedores nativos del tema
            $('#tabla_activos').DataTable({
                "language": idiomaEspanol,
                "pageLength": 10,
                "responsive": true,
                "columnDefs": [
                    { "orderable": false, "targets": [5] } // No ordenar la columna de Acciones
                ]
            });

            $('#tabla_liquidados').DataTable({
                "language": idiomaEspanol,
                "pageLength": 10,
                "responsive": true,
                "columnDefs": [
                    { "orderable": false, "targets": [5] }
                ]
            });

            // Reajuste automático al cambiar entre las pestañas de Activos / Liquidados
            $('button[data-bs-toggle="pill"]').on('shown.bs.tab', function (e) {
                $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
            });

            // Mover modales al body para prevenir superposición de capas
            $('.modal').appendTo('body');

            // Cierre seguro de modales
            $(document).on('click', '[data-bs-dismiss="modal"], [data-dismiss="modal"]', function (e) {
                e.preventDefault();
                if (document.activeElement) document.activeElement.blur();
                var $modal = $(this).closest('.modal');$modal.modal('hide');

                setTimeout(function() {
                    $('.modal-backdrop').remove();$('body').removeClass('modal-open').css({'overflow': 'auto', 'padding-right': '0px'});
                }, 150);
            });

            // Cargar datos en el modal de edición de crédito
            $(document).on('click', '.btn-abrir-editar-credito', function() {
                let btn = $(this);

                $('#lblClienteCredito').text(btn.attr('data-cliente'));
                $('#lblEquipoCredito').text(btn.attr('data-equipo'));
                $('#lblImeiCredito').text(btn.attr('data-imei'));

                $('#editCreditoDiaPago').val(btn.attr('data-dia-pago') || 'LUNES');
                $('#editCreditoEnganche').val(btn.attr('data-enganche') || 0);

                $('#formEditarCreditoPagos').attr('action', btn.attr('data-action'));

                let contenedor = $('#contenedorEditarPagosCredito');
                contenedor.empty();

                let rawPagos = btn.attr('data-pagos');
                let pagos = [];

                try {
                    pagos = JSON.parse(rawPagos);
                } catch (e) {
                    pagos = [];
                }

                if (Array.isArray(pagos) && pagos.length > 0) {
                    pagos.forEach((pago, index) => {
                        let idPago = pago.id || '';
                        let fecha = pago.fecha_programada ? pago.fecha_programada.substring(0, 10) : '';
                        let monto = pago.monto_programado || 0;
                        let estatus = (pago.estatus || 'PENDIENTE').toUpperCase();

                        let fila = `
                            <div class="row mb-2 align-items-center py-1 border-bottom fila-pago-item">
                                <input type="hidden" name="pago_id[]" value="${idPago}">
                                <div class="col-1 text-center font-weight-bold text-secondary numero-pago-lbl">${index + 1}</div>
                                <div class="col-4">
                                    <input type="date" name="fecha_programada[]" class="form-control form-control-sm font-weight-bold" value="${fecha}" required>
                                </div>
                                <div class="col-3">
                                    <input type="number" step="0.01" name="monto_programado[]" class="form-control form-control-sm font-weight-bold" value="${monto}" required>
                                </div>
                                <div class="col-3">
                                    <select name="estatus_pago[]" class="form-control form-control-sm font-weight-bold ${getEstatusColor(estatus)}">
                                        <option value="PENDIENTE" ${estatus === 'PENDIENTE' ? 'selected' : ''}>PENDIENTE</option>
                                        <option value="PAGADO" ${estatus === 'PAGADO' ? 'selected' : ''}>PAGADO</option>
                                        <option value="VENCIDO" ${estatus === 'VENCIDO' ? 'selected' : ''}>VENCIDO</option>
                                        <option value="CANCELADO" ${estatus === 'CANCELADO' ? 'selected' : ''}>CANCELADO</option>
                                    </select>
                                </div>
                                <div class="col-1 text-center">
                                    <button type="button" class="btn btn-xs btn-outline-danger btn-eliminar-pago-fila font-weight-bold" title="Eliminar pago" style="padding: 2px 8px; font-size: 14px; line-height: 1;">
                                        &times;
                                    </button>
                                </div>
                            </div>
                        `;
                        contenedor.append(fila);
                    });
                } else {
                    contenedor.html('<div class="alert alert-warning text-center alert-sin-pagos">Este crédito no tiene pagos agendados.</div>');
                }

                $('#modalEditarCreditoPagos').modal('show');
            });

            // 1. ELIMINAR UN PAGO INDIVIDUAL
            $(document).on('click', '.btn-eliminar-pago-fila', function() {$(this).closest('.fila-pago-item').remove();
                reorganizarNumeracionPagos();
            });

            // 2. ELIMINAR TODOS LOS PAGOS JUNTOS
            $(document).on('click', '#btnVaciarTodosPagos', function() {
                if ($('#contenedorEditarPagosCredito .fila-pago-item').length === 0) {
                    return;
                }

                if (confirm('¿Estás seguro de que deseas eliminar TODOS los pagos de este plan?')) {
                    $('#contenedorEditarPagosCredito').empty().html(
                        '<div class="alert alert-warning text-center alert-sin-pagos">Este crédito no tiene pagos agendados.</div>'
                    );
                }
            });

            // Función auxiliar para renumerar los números (#1, #2, #3...) tras eliminar filas individuales
            function reorganizarNumeracionPagos() {
                let filas = $('#contenedorEditarPagosCredito .fila-pago-item');
                if (filas.length === 0) {
                    $('#contenedorEditarPagosCredito').html(
                        '<div class="alert alert-warning text-center alert-sin-pagos">Este crédito no tiene pagos agendados.</div>'
                    );
                } else {
                    filas.each(function(index) {
                        $(this).find('.numero-pago-lbl').text(index + 1);
                    });
                }
            }

            function getEstatusColor(estatus) {
                if (estatus === 'PAGADO') return 'text-success';
                if (estatus === 'VENCIDO') return 'text-danger';
                return 'text-primary';
            }

            // Recalcular fechas subsecuentes en cascada al modificar una fecha de pago
            $(document).on('change', 'input[name="fecha_programada[]"]', function() {
                let inputModificado = $(this);
                let nuevaFechaBaseVal = inputModificado.val();

                if (!nuevaFechaBaseVal) return;

                // Obtener todas las filas de pagos del modal
                let filas = $('#contenedorEditarPagosCredito .row');
                let indiceModificado = filas.index(inputModificado.closest('.row'));

                // Crear objeto Date seguro en zona horaria local
                let fechaActual = new Date(nuevaFechaBaseVal + 'T00:00:00');

                // Recorrer únicamente las filas posteriores a la fila modificada
                filas.each(function(index) {
                    if (index > indiceModificado) {
                        // Sumar 7 días a la fecha base para el siguiente pago
                        fechaActual.setDate(fechaActual.getDate() + 7);

                        let yyyy = fechaActual.getFullYear();
                        let mm = String(fechaActual.getMonth() + 1).padStart(2, '0');
                        let dd = String(fechaActual.getDate()).padStart(2, '0');
                        let fechaFormateada = `${yyyy}-${mm}-${dd}`;

                        // Asignar la nueva fecha calculada al input de la fila subsecuente
                        $(this).find('input[name="fecha_programada[]"]').val(fechaFormateada);
                    }
                });
            });
        });
    </script>
@endsection