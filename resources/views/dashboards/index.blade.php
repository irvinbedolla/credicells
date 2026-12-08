<div class="main-content">
    <section class="section">
        <div class="section-header d-flex justify-content-between align-items-center">
            <div>
                <h3 class="page__heading mb-0">Panel de Control - Credicells</h3>
                <small class="text-muted">
                    @if($esSuperUsuario)
                        <i class="fas fa-globe text-primary mr-1"></i> Supervisión Global (Todos los Locales)
                    @else
                        <i class="fas fa-store text-warning mr-1"></i> Sucursal: <strong>{{ auth()->user()->local->nombre ?? 'Asignada' }}</strong>
                    @endif
                </small>
            </div>
            <span class="badge badge-primary px-3 py-2 font-weight-bold" style="background-color: #0b5fa5;">
                {{ implode(', ', $userRole) }}
            </span>
        </div>

        <div class="section-body">
            
            {{-- ========================================================= --}}
            {{-- VISTA EXCLUSIVA SUPER USUARIO: PENDIENTES DE TODOS LOS LOCALES --}}
            {{-- ========================================================= --}}
            @if($esSuperUsuario)
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="card card-statistic-1 shadow-sm" style="border-left: 4px solid #FA8607;">
                            <div class="card-icon text-white" style="background-color: #FA8607;">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header"><h4>Ventas Pendientes (Global)</h4></div>
                                <div class="card-body">{{ $ventasPendientesGlobales->count() }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="card card-statistic-1 shadow-sm" style="border-left: 4px solid #0b5fa5;">
                            <div class="card-icon text-white" style="background-color: #0b5fa5;">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header"><h4>Stock Disponible Total</h4></div>
                                <div class="card-body">{{ $equiposDisponibles }} <small class="text-muted" style="font-size: 13px;">pzas</small></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-12 col-12">
                        <div class="card card-statistic-1 shadow-sm" style="border-left: 4px solid #dc3545;">
                            <div class="card-icon bg-danger text-white">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header"><h4>Cobros Atrasados (Global)</h4></div>
                                <div class="card-body">{{ $cobrosAtrasados->count() }} <small class="text-muted" style="font-size: 13px;">pagos</small></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TABLA DE VENTAS PENDIENTES DE TODOS LOS LOCALES --}}
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-header d-flex justify-content-between align-items-center" style="border-bottom: 2px solid #0b5fa5;">
                                <h4 class="text-dark mb-0">
                                    <i class="fas fa-store-alt text-primary mr-2"></i> Ventas Pendientes por Concluir / Entregar (Todos los Locales)
                                </h4>
                                <a href="{{ route('ventas_linea.index') }}" class="btn btn-sm btn-primary font-weight-bold">
                                    Ir a Ventas en Línea <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead style="background-color: #0b5fa5;">
                                            <tr>
                                                <th style="color: #fff;">Sucursal / Local</th>
                                                <th style="color: #fff;">Equipo / IMEI</th>
                                                <th style="color: #fff;">Cliente</th>
                                                <th style="color: #fff;">Teléfono</th>
                                                <th style="color: #fff;">Tipo</th>
                                                <th style="color: #fff;">Estatus</th>
                                                <th style="color: #fff;">Fecha Registro</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($ventasPendientesGlobales as $pendiente)
                                                <tr>
                                                    <td class="font-weight-bold text-primary">
                                                        {{ $pendiente->local->nombre ?? 'Sin Local' }}
                                                    </td>
                                                    <td>
                                                        <strong>{{ $pendiente->marca }} {{ $pendiente->modelo }}</strong><br>
                                                        <small class="text-muted">IMEI: {{ $pendiente->imei }}</small>
                                                    </td>
                                                    <td>{{ $pendiente->cliente_nombre ?? 'N/A' }}</td>
                                                    <td>{{ $pendiente->cliente_telefono ?? 'N/A' }}</td>
                                                    <td>
                                                        <span class="badge badge-info">{{ $pendiente->tipo_venta ?? 'Apartado' }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ $pendiente->estatus == 'Pagado Web' ? 'badge-warning text-dark' : 'badge-secondary' }} font-weight-bold">
                                                            {{ $pendiente->estatus }}
                                                        </span>
                                                    </td>
                                                    <td class="small text-muted">
                                                        {{ $pendiente->fecha_estatus ? \Carbon\Carbon::parse($pendiente->fecha_estatus)->format('d/m/Y H:i') : 'N/A' }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center py-4 text-muted">
                                                        No hay ventas pendientes o apartados activos en ninguna sucursal.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ========================================================= --}}
            {{-- VISTA PARA DEMÁS USUARIOS: VENTAS ACTUALES Y COBROS ATRASADOS --}}
            {{-- ========================================================= --}}
            @if(!$esSuperUsuario)
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="card card-statistic-1 shadow-sm" style="border-left: 4px solid #28a745;">
                            <div class="card-icon bg-success text-white">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header"><h4>Ventas del Mes (Local)</h4></div>
                                <div class="card-body">{{ $ventasMes }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="card card-statistic-1 shadow-sm" style="border-left: 4px solid #0b5fa5;">
                            <div class="card-icon text-white" style="background-color: #0b5fa5;">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header"><h4>Cobros Actuales (Semana)</h4></div>
                                <div class="card-body">{{ $cobrosActuales->count() }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="card card-statistic-1 shadow-sm" style="border-left: 4px solid #dc3545;">
                            <div class="card-icon bg-danger text-white">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header"><h4>Ventas Atrasadas de Cobro</h4></div>
                                <div class="card-body text-danger">{{ $cobrosAtrasados->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    {{-- APARTADO 1: VENTAS / COBROS ACTUALES --}}
                    <div class="col-lg-6 col-md-12 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-header d-flex justify-content-between align-items-center" style="border-bottom: 2px solid #28a745;">
                                <h4 class="text-dark mb-0" style="font-size: 1rem;">
                                    <i class="fas fa-calendar-alt text-success mr-2"></i> Ventas y Cobros Actuales (Próximos 7 días)
                                </h4>
                                <a href="{{ route('cobranza') }}" class="btn btn-xs btn-outline-success font-weight-bold">Ver Cobranza</a>
                            </div>
                            <div class="card-body p-3">
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped">
                                        <thead style="background-color: #28a745;">
                                            <tr>
                                                <th style="color: #fff;">Cliente</th>
                                                <th style="color: #fff;">Equipo</th>
                                                <th style="color: #fff;">Fecha Pago</th>
                                                <th style="color: #fff;">Monto</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($cobrosActuales as $actual)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $actual->credito->cliente_nombre ?? 'N/A' }}</strong><br>
                                                        <small class="text-muted">{{ $actual->credito->cliente_telefono ?? '' }}</small>
                                                    </td>
                                                    <td class="small">
                                                        {{ $actual->credito->inventario->marca ?? '' }} {{ $actual->credito->inventario->modelo ?? '' }}
                                                    </td>
                                                    <td>
                                                        @php $esHoy = \Carbon\Carbon::parse($actual->fecha_programada)->isToday(); @endphp
                                                        <span class="badge {{ $esHoy ? 'badge-warning text-dark' : 'badge-light border' }}">
                                                            {{ $esHoy ? 'HOY' : \Carbon\Carbon::parse($actual->fecha_programada)->format('d/m/Y') }}
                                                        </span>
                                                    </td>
                                                    <td class="font-weight-bold text-success">
                                                        ${{ number_format($actual->monto_programado, 2) }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center py-4 text-muted small">
                                                        No hay pagos programados para los próximos 7 días en esta sucursal.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- APARTADO 2: VENTAS ATRASADAS DE COBRO --}}
                    <div class="col-lg-6 col-md-12 mb-4">
                        <div class="card shadow-sm h-100" style="border-top: 3px solid #dc3545;">
                            <div class="card-header d-flex justify-content-between align-items-center" style="border-bottom: 2px solid #dc3545;">
                                <h4 class="text-danger mb-0" style="font-size: 1rem;">
                                    <i class="fas fa-exclamation-triangle mr-2"></i> Ventas Atrasadas de Cobro
                                </h4>
                                <span class="badge badge-danger font-weight-bold">{{ $cobrosAtrasados->count() }} Vencidos</span>
                            </div>
                            <div class="card-body p-3">
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped">
                                        <thead class="bg-danger">
                                            <tr>
                                                <th style="color: #fff;">Cliente</th>
                                                <th style="color: #fff;">Días Atraso</th>
                                                <th style="color: #fff;">Monto</th>
                                                <th class="text-center" style="color: #fff;">Gestionar</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($cobrosAtrasados as $atrasado)
                                                @php
                                                    $diasAtraso = \Carbon\Carbon::parse($atrasado->fecha_programada)->diffInDays(now());
                                                    $tel = preg_replace('/[^0-9]/', '', $atrasado->credito->cliente_telefono ?? '');
                                                    if (strlen($tel) == 10) $tel = '52' . $tel;
                                                    $msgCobro = rawurlencode("Hola {$atrasado->credito->cliente_nombre}, te recordamos de CREDICELLS que tienes un pago vencido desde el " . \Carbon\Carbon::parse($atrasado->fecha_programada)->format('d/m/Y') . " por $" . number_format($atrasado->monto_programado, 2) . ". Quedamos atentos a tu abono.");
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <strong>{{ $atrasado->credito->cliente_nombre ?? 'N/A' }}</strong><br>
                                                        <small class="text-muted">{{ $atrasado->credito->inventario->modelo ?? '' }} (Pago #{{ $atrasado->numero_pago }})</small>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-danger font-weight-bold">
                                                            {{ $diasAtraso }} {{ $diasAtraso == 1 ? 'día' : 'días' }}
                                                        </span><br>
                                                        <small class="text-muted" style="font-size: 10px;">Venció: {{ \Carbon\Carbon::parse($atrasado->fecha_programada)->format('d/m/Y') }}</small>
                                                    </td>
                                                    <td class="font-weight-bold text-danger">
                                                        ${{ number_format($atrasado->monto_programado, 2) }}
                                                    </td>
                                                    <td class="text-center">
                                                        @if($tel)
                                                            <a href="https://wa.me/{{ $tel }}?text={{ $msgCobro }}" target="_blank" class="btn btn-xs btn-success font-weight-bold" title="Enviar recordatorio por WhatsApp">
                                                                <i class="fab fa-whatsapp"></i> Cobrar
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center py-4 text-success small font-weight-bold">
                                                        <i class="fas fa-smile-beam mr-1"></i> ¡Excelente! No hay pagos atrasados en esta sucursal.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </section>
</div>