<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="csrf-token" content="{{ csrf_token() }}"/>
        <title>Credicells - Panel de Control</title>
        <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
        
        <!-- Bootstrap y Estilos Principales usando url() -->
        <link href="{{ url('public/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css"/>
        <link href="//fonts.googleapis.com/css?family=Lato&display=swap" rel="stylesheet">
        <link href="{{ url('public/assets/css/all.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ url('public/assets/css/iziToast.min.css') }}" rel="stylesheet">
        <link href="{{ url('public/assets/css/sweetalert.css') }}" rel="stylesheet" type="text/css"/>
        <link href="{{ url('public/assets/css/select2.min.css') }}" rel="stylesheet" type="text/css"/>
        
        <!-- Favicon -->
        <link rel="icon" href="{{ url('public/assets/images/credicel.png') }}" type="image/png">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

        <!-- Template CSS (Stisla) -->
        <link rel="stylesheet" href="{{ url('public/assets/css/style.css') }}">
        <link rel="stylesheet" href="{{ url('public/assets/css/components.css') }}">

        <!-- Select2 y jQuery -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

        <style>
            .loader {
                position: fixed;
                left: 0px;
                top: 0px;
                width: 100%;
                height: 100%;
                z-index: 9999;
                background: url("{{ url('public/assets/images/pageLoader.gif') }}") 50% 50% no-repeat rgb(249,249,249);
                opacity: .8;
            }
            .main-navbar .navbar-right .nav-link-user img,
            .navbar-right .dropdown .nav-link-user img {
                width: 140px !important;
                height: auto !important;
                max-height: 60px !important;
                border-radius: 4px !important;
            }
            /* Ajuste limpio del logo en la barra superior azul */
            .main-navbar .navbar-right .nav-link-user img {
                width: auto !important;
                height: 36px !important;
                background: #ffffff;
                padding: 3px 8px;
                border-radius: 6px !important;
            }
            /* Asegurar que la barra superior tenga el azul corporativo */
            .navbar-bg, .main-navbar {
                background-color: #0b5fa5 !important;
            }
            .card-statistic-1 .card-icon {
                line-height: 75px !important;
                font-size: 24px !important;
            }
        </style>

        @livewireStyles
        @yield('page_css')
        @yield('css')
    </head>

    <body>
        <div id="app">
            <div class="main-wrapper main-wrapper-1">
                <div class="navbar-bg"></div>
                <nav class="navbar navbar-expand-lg main-navbar" style="color: #0b5fa5 !important;">
                    <form class="form-inline mr-auto" action="#">
                        <ul class="navbar-nav mr-3">
                            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
                        </ul>
                    </form>
                    <ul class="navbar-nav navbar-right">
                        @if(\Illuminate\Support\Facades\Auth::user())
                            <li class="dropdown">
                                <a href="#" data-toggle="dropdown"
                                class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                                    <img alt="image" src="{{ url('public/assets/images/credicel.png') }}"
                                        class="rounded-circle mr-1 thumbnail-rounded user-thumbnail">
                                    <div class="d-sm-none d-lg-inline-block">
                                        Hola, {{ \Illuminate\Support\Facades\Auth::user()->name }}</div>
                                </a>

                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="{{ route('password_cambiar') }}" class="dropdown-item has-icon text-success">
                                        <i class="bi bi-pass"></i> Cambiar contraseña
                                    </a>
                                    <a href="{{ url('logout') }}" class="dropdown-item has-icon text-danger" onclick="event.preventDefault(); localStorage.clear(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-door-open"></i> Salir
                                    </a>
                                    <form id="logout-form" action="{{ url('/logout') }}" method="POST" class="d-none">
                                        {{ csrf_field() }}
                                    </form>
                                </div>
                            </li>
                        @endif
                    </ul>
                </nav>

                <div class="main-sidebar main-sidebar-postion">
                    <aside id="sidebar-wrapper">
                        <div class="sidebar-brand">
                            <img class="navbar-brand-full app-header-logo" src="{{ url('public/assets/images/credicel.png') }}" width="110"
                                alt="Credicells Logo">
                            <a href="{{ url('/') }}"></a>
                        </div>
                        <ul class="sidebar-menu">
                            @include('layouts.menu')
                        </ul>
                    </aside>
                </div>

                <div class="main-content">
                    <section class="section">
                        <div class="section-header d-flex justify-content-between align-items-center shadow-sm rounded bg-white px-4 py-3 mb-4">
                            <div>
                                <h3 class="page__heading mb-0 text-dark font-weight-bold" style="font-size: 1.35rem;">Panel de Control - Credicells</h3>
                                <small class="text-muted">
                                    @if($esSuperUsuario)
                                        <i class="fas fa-globe text-primary mr-1"></i> Supervisión Global (Todas las Sucursales)
                                    @else
                                        <i class="fas fa-store text-warning mr-1"></i> Sucursal: <strong>{{ auth()->user()->local->nombre ?? 'Asignada' }}</strong>
                                    @endif
                                </small>
                            </div>
                            <span class="badge text-white px-3 py-2 font-weight-bold shadow-sm" style="background-color: #0b5fa5; border-radius: 50px;">
                                <i class="fas fa-user-shield mr-1"></i> {{ implode(', ', $userRole) }}
                            </span>
                        </div>

                        <div class="section-body">
                            
                            {{-- ========================================================= --}}
                            {{-- FILA 1: TARJETAS KPI UNIFICADAS (4 COLUMNAS SIMÉTRICAS)   --}}
                            {{-- ========================================================= --}}
                            <div class="row">
                                <!-- KPI 1: Stock Disponible -->
                                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                                    <div class="card card-statistic-1 shadow-sm border-0" style="border-left: 4px solid #0b5fa5 !important;">
                                        <div class="card-icon text-white" style="background-color: #0b5fa5;">
                                            <i class="fas fa-mobile-alt"></i>
                                        </div>
                                        <div class="card-wrap">
                                            <div class="card-header"><h4>Stock Disponible</h4></div>
                                            <div class="card-body">{{ $equiposDisponibles }} <small class="text-muted" style="font-size: 12px;">pzas</small></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- KPI 2: Ventas del Mes -->
                                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                                    <div class="card card-statistic-1 shadow-sm border-0" style="border-left: 4px solid #28a745 !important;">
                                        <div class="card-icon bg-success text-white">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                        <div class="card-wrap">
                                            <div class="card-header"><h4>Ventas ({{ ucfirst(now()->translatedFormat('M')) }})</h4></div>
                                            <div class="card-body">{{ $ventasMes }} <small class="text-muted" style="font-size: 12px;">eq.</small></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- KPI 3: Cobros Pendientes de la Semana -->
                                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                                    <div class="card card-statistic-1 shadow-sm border-0" style="border-left: 4px solid #FA8607 !important;">
                                        <div class="card-icon text-white" style="background-color: #FA8607;">
                                            <i class="fas fa-calendar-check"></i>
                                        </div>
                                        <div class="card-wrap">
                                            <div class="card-header"><h4>Cobros Semana</h4></div>
                                            <div class="card-body">{{ $cobrosActuales->count() }} <small class="text-muted" style="font-size: 12px;">pend.</small></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- KPI 4: Cobros Atrasados -->
                                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                                    <div class="card card-statistic-1 shadow-sm border-0" style="border-left: 4px solid #dc3545 !important;">
                                        <div class="card-icon bg-danger text-white">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </div>
                                        <div class="card-wrap">
                                            <div class="card-header"><h4>Cobros Atrasados</h4></div>
                                            <div class="card-body text-danger">{{ $cobrosAtrasados->count() }} <small class="text-muted" style="font-size: 12px;">venc.</small></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- ========================================================= --}}
                            {{-- FILA 2: GRÁFICAS ESTADÍSTICAS                             --}}
                            {{-- ========================================================= --}}
                            <div class="row mb-4">
                                <div class="col-lg-12 col-md-12 mb-4 mb-lg-0">
                                    <div class="card shadow-sm border-0 h-100">
                                        <div class="card-header bg-white d-flex justify-content-between align-items-center" style="border-bottom: 2px solid #0b5fa5;">
                                            <h4 class="text-dark mb-0 font-weight-bold" style="font-size: 0.95rem;">
                                                <i class="fas fa-chart-bar text-primary mr-2"></i> 
                                                {{ $esSuperUsuario ? 'Ventas Mensuales Globales (Últimos 6 Meses)' : 'Ventas de mi Sucursal (Últimos 6 Meses)' }}
                                            </h4>
                                        </div>
                                        <div class="card-body">
                                            <div style="position: relative; height: 260px; width: 100%;">
                                                <canvas id="graficaVentasMensuales"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                           

                            {{-- ========================================================= --}}
                            {{-- FILA 4: COBROS FALTANTES (ATRASADOS Y SEMANA PENDIENTES)  --}}
                            {{-- Super Usuario ve TODOS | Demás usuarios solo su SUCURSAL  --}}
                            {{-- ========================================================= --}}
                            <div class="row">
                                {{-- TABLA A: COBROS ATRASADOS DE COBRO --}}
                                <div class="col-lg-6 col-md-12 mb-4">
                                    <div class="card shadow-sm border-0 h-100" style="border-top: 3px solid #dc3545 !important;">
                                        <div class="card-header bg-white d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #f1f5f9;">
                                            <h4 class="text-danger mb-0 font-weight-bold" style="font-size: 0.95rem;">
                                                <i class="fas fa-exclamation-circle mr-2"></i> 
                                                {{ $esSuperUsuario ? 'Cobros Atrasados (Todas las Sucursales)' : 'Cobros Atrasados (Mi Sucursal)' }}
                                            </h4>
                                            <span class="badge badge-danger font-weight-bold">{{ $cobrosAtrasados->count() }} Vencidos</span>
                                        </div>
                                        <div class="card-body p-3">
                                            <div class="table-responsive" style="max-height: 360px; overflow-y: auto;">
                                                <table class="table table-sm table-striped table-hover mb-0">
                                                    <thead class="bg-danger sticky-top">
                                                        <tr>
                                                            @if($esSuperUsuario)
                                                                <th style="color: #fff;">Sucursal</th>
                                                            @endif
                                                            <th style="color: #fff;">Cliente</th>
                                                            <th style="color: #fff;">Atraso</th>
                                                            <th style="color: #fff;">Monto</th>
                                                            <th class="text-center" style="color: #fff;">Acción</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($cobrosAtrasados as $atrasado)
                                                            @php
                                                                $diasAtraso = \Carbon\Carbon::parse($atrasado->fecha_programada)->diffInDays(now());
                                                                
                                                                // Limpiar teléfono del cliente y asegurar lada 52
                                                                $tel = preg_replace('/[^0-9]/', '', $atrasado->credito->cliente_telefono ?? '');
                                                                if (strlen($tel) == 10) $tel = '52' . $tel;

                                                                // Suma directa: ya viene filtrada desde el controlador (estatus Pendiente y fecha <= hoy)
                                                                $acumuladoPendiente = $atrasado->credito->pagos->sum('monto_programado');

                                                                $msgCobro = rawurlencode(
                                                                    "Hola {$atrasado->credito->cliente_nombre}, te recordamos de CREDICELLS que tienes un saldo acumulado pendiente a la fecha por $" . 
                                                                    number_format($acumuladoPendiente, 2) . 
                                                                    " (con atraso desde el " . \Carbon\Carbon::parse($atrasado->fecha_programada)->format('d/m/Y') . 
                                                                    "). Quedamos atentos a tu abono."
                                                                );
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
                                                                    ${{ number_format($atrasado->monto_programado, 2) }}<br>
                                                                    <small class="text-muted" style="font-size: 10px;">Total pend: ${{ number_format($acumuladoPendiente, 2) }}</small>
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
                                                                <td colspan="{{ $esSuperUsuario ? 5 : 4 }}" class="text-center py-4 text-success small font-weight-bold">
                                                                    <i class="fas fa-check-circle mr-1"></i> ¡Excelente! No hay pagos atrasados.
                                                                </td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- TABLA B: COBROS DE LA SEMANA PENDIENTES --}}
                                <div class="col-lg-6 col-md-12 mb-4">
                                    <div class="card shadow-sm border-0 h-100" style="border-top: 3px solid #FA8607 !important;">
                                        <div class="card-header bg-white d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #f1f5f9;">
                                            <h4 class="text-dark mb-0 font-weight-bold" style="font-size: 0.95rem;">
                                                <i class="fas fa-calendar-alt text-warning mr-2"></i> 
                                                {{ $esSuperUsuario ? 'Cobros de la Semana (Todas las Sucursales)' : 'Cobros de la Semana (Mi Sucursal)' }}
                                            </h4>
                                        </div>
                                        <div class="card-body p-3">
                                            <div class="table-responsive" style="max-height: 360px; overflow-y: auto;">
                                                <table class="table table-sm table-striped table-hover mb-0">
                                                    <thead style="background-color: #FA8607;" class="sticky-top">
                                                        <tr>
                                                            @if($esSuperUsuario)
                                                                <th style="color: #fff;">Sucursal</th>
                                                            @endif
                                                            <th style="color: #fff;">Cliente</th>
                                                            <th style="color: #fff;">Equipo</th>
                                                            <th style="color: #fff;">Vencimiento</th>
                                                            <th style="color: #fff;">Monto</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($cobrosActuales as $actual)
                                                            <tr>
                                                                @if($esSuperUsuario)
                                                                    <td class="align-middle small font-weight-bold text-primary">
                                                                        {{ $actual->credito->inventario->local->nombre ?? 'N/A' }}
                                                                    </td>
                                                                @endif
                                                                <td class="align-middle">
                                                                    <strong>{{ $actual->credito->cliente_nombre ?? 'N/A' }}</strong><br>
                                                                    <small class="text-muted">{{ $actual->credito->cliente_telefono ?? '' }}</small>
                                                                </td>
                                                                <td class="align-middle small">
                                                                    {{ $actual->credito->inventario->marca ?? '' }} {{ $actual->credito->inventario->modelo ?? '' }}
                                                                </td>
                                                                <td class="align-middle">
                                                                    @php $esHoy = \Carbon\Carbon::parse($actual->fecha_programada)->isToday(); @endphp
                                                                    <span class="badge {{ $esHoy ? 'badge-warning text-dark font-weight-bold' : 'badge-light border' }}">
                                                                        {{ $esHoy ? 'HOY' : \Carbon\Carbon::parse($actual->fecha_programada)->format('d/m/Y') }}
                                                                    </span>
                                                                </td>
                                                                <td class="align-middle font-weight-bold text-success">
                                                                    ${{ number_format($actual->monto_programado, 2) }}
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="{{ $esSuperUsuario ? 5 : 4 }}" class="text-center py-4 text-muted small">
                                                                    No hay pagos programados para los próximos 7 días.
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

                        </div>
                    </section>
                </div>

                <footer class="main-footer">
                    <div class="footer-left">
                        Todos los derechos reservados &copy; {{ date('Y') }} <strong>CREDICELLS</strong>
                    </div>
                </footer>
            </div>
        </div>

        <div id="menu_carga" style="display: none;">
            <div>.</div>
            <div class="loader"></div>
        </div>

        <!-- Scripts usando url() -->
        <script src="{{ url('public/assets/js/jquery.min.js') }}"></script>
        <script src="{{ url('public/assets/js/popper.min.js') }}"></script>
        <script src="{{ url('public/assets/js/bootstrap.min.js') }}"></script>
        <script src="{{ url('public/assets/js/sweetalert.min.js') }}"></script>
        <script src="{{ url('public/assets/js/select2.min.js') }}"></script>
        <script src="{{ url('public/assets/js/jquery.nicescroll.js') }}"></script>

        <!-- Template JS File -->
        <script src="{{ url('public/assets/js/stisla.js') }}"></script>
        <script src="{{ url('public/assets/js/scripts.js') }}"></script>
        <script src="{{ url('public/assets/js/profile.js') }}"></script>
        <script src="{{ url('public/assets/js/custom.js') }}"></script>
        <script src="{{ url('public/assets/js/general/menu.js') }}"></script>

        @yield('page_js')
        @yield('scripts')

        <!-- Librería Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // 1. Gráfica de Barras: Ventas de los últimos 6 meses
                const ctxVentas = document.getElementById('graficaVentasMensuales');
                if (ctxVentas) {
                    new Chart(ctxVentas, {
                        type: 'bar',
                        data: {
                            labels: @json($mesesLabels),
                            datasets: [{
                                label: 'Equipos Vendidos',
                                data: @json($ventasMensualesData),
                                backgroundColor: 'rgba(11, 95, 165, 0.85)',
                                borderColor: '#0b5fa5',
                                borderWidth: 2,
                                borderRadius: 8,
                                hoverBackgroundColor: '#FA8607'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: { stepSize: 1, precision: 0 }
                                },
                                x: {
                                    grid: { display: false }
                                }
                            }
                        }
                    });
                }

                // 2. Gráfica de Dona: Sucursales (Admin) o Métodos de Venta (Local)
                const ctxSecundaria = document.getElementById('graficaSecundaria');
                if (ctxSecundaria) {
                    new Chart(ctxSecundaria, {
                        type: 'doughnut',
                        data: {
                            labels: @json($graficaSecundariaLabels),
                            datasets: [{
                                data: @json($graficaSecundariaData),
                                backgroundColor: [
                                    '#0b5fa5', // Azul Credicells
                                    '#FA8607', // Naranja Credicells
                                    '#28a745', // Verde
                                    '#17a2b8', // Cian
                                    '#6f42c1', // Morado
                                    '#dc3545'  // Rojo
                                ],
                                borderWidth: 2,
                                borderColor: '#ffffff'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '65%',
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        boxWidth: 12,
                                        padding: 15,
                                        font: { size: 12 }
                                    }
                                }
                            }
                        }
                    });
                }
            });
        </script>
    </body>
</html>