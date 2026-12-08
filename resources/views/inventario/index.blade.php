@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-header">
            <h3 class="page__heading">Inventario de Celulares</h3>
        </div>
        <div class="section-body">
            
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><i class="fas fa-exclamation-triangle"></i> Revisa los siguientes errores:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
            @hasanyrole('Administrador|Super Usuario')
                <div class="row mb-4">
                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                        <div class="card card-statistic-1 shadow-sm mb-3" style="border-left: 4px solid #47c363 !important;">
                            <div class="card-icon bg-success text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border-radius: 4px;">
                                <i class="fas fa-cash-register fa-2x"></i>
                            </div>
                            <div class="card-wrap pl-3">
                                <div class="card-header p-0">
                                    <h4 class="text-muted small font-weight-bold text-uppercase mb-0">Precio Total Venta</h4>
                                </div>
                                <div class="card-body p-0">
                                    <h3 class="font-weight-bold text-success" style="font-size: 1.5rem;">${{ number_format($totalVenta, 2) }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                        <div class="card card-statistic-1 shadow-sm mb-3" style="border-left: 4px solid #6777ef !important;">
                            <div class="card-icon bg-primary text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border-radius: 4px;">
                                <i class="fas fa-boxes fa-2x"></i>
                            </div>
                            <div class="card-wrap pl-3">
                                <div class="card-header p-0">
                                    <h4 class="text-muted small font-weight-bold text-uppercase mb-0">Total de Artículos (Stock)</h4>
                                </div>
                                <div class="card-body p-0">
                                    <h3 class="font-weight-bold text-primary" style="font-size: 1.5rem;">{{ number_format($totalEquipos) }} <span class="small text-muted" style="font-size: 14px; font-weight: normal;">Pzas</span></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endhasanyrole

            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            
                            <ul class="nav nav-pills mb-4" id="inventarioTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active font-weight-bold" id="stock-tab" data-toggle="tab" href="#stock" role="tab" aria-controls="stock" aria-selected="true">
                                        <i class="fas fa-boxes"></i> Stock general Credicells
                                    </a>
                                </li>
                                @hasanyrole('Vendedor')
                                <li class="nav-item">
                                    <a class="nav-link text-success font-weight-bold" id="mi-sucursal-tab" data-toggle="tab" href="#mi-sucursal" role="tab" aria-controls="mi-sucursal" aria-selected="false">
                                        <i class="fas fa-store"></i> Mi Sucursal ({{ auth()->user()->local->nombre ?? 'Mi Tienda' }})
                                    </a>
                                </li>
                                @endhasanyrole
                                <li class="nav-item">
                                    <a class="nav-link font-weight-bold text-success" id="vendidos-tab" data-toggle="tab" href="#vendidos" role="tab" aria-controls="vendidos" aria-selected="false">
                                        <i class="fas fa-history"></i> Historial de Vendidos
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link font-weight-bold text-dark" id="eliminados-tab" data-toggle="tab" href="#eliminados" role="tab" aria-controls="eliminados" aria-selected="false">
                                        <i class="fas fa-trash-alt"></i> Historial de Eliminados
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content" id="inventarioTabsContent">
                                
                                {{-- TAB 1: STOCK ACTIVO --}}
                                <div class="tab-pane fade show active" id="stock" role="tabpanel" aria-labelledby="stock-tab">
                                    @hasanyrole('Administrador|Super Usuario')
                                        <a class="btn btn-warning font-weight-bold mb-3" href="{{ route('inventarios.create') }}" onclick="crear_equipo();"> 
                                            + Nuevo Equipo
                                       </a>
                                    @endhasanyrole    
                                    <div class="table-responsive">
                                        <table id="table_stock" class="table table-striped" style="width:100%">
                                            <thead style="background-color: #0b5fa5;">
                                                <th style="color: #fff;">IMEI</th>
                                                <th style="color: #fff;">Equipo / Marca</th>
                                                <th style="color: #fff;">Especificaciones</th>
                                                <th style="color: #fff;">Local / Sucursal</th>
                                                <th style="color: #fff;">Precios Comercialización</th>
                                                <th style="color: #fff;">Estatus</th>
                                                <th style="color: #fff; width: 180px;" class="text-center">Acciones</th>
                                            </thead>
                                            <tbody class="contenidobusqueda">
                                                @foreach($inventarios as $equipo)                                                        
                                                    <tr>
                                                        <td class="align-middle font-weight-bold">{{ $equipo->imei }}</td>
                                                        <td class="align-middle">
                                                            <span class="badge badge-dark text-uppercase font-weight-bold" style="font-size: 10px;">{{ $equipo->marca }}</span>
                                                            <div class="font-weight-600 text-dark mt-1">{{ $equipo->modelo }}</div>
                                                        </td>
                                                        <td class="align-middle small">
                                                            <strong>Color:</strong> {{ $equipo->color }}<br>
                                                            <strong>Capacidad:</strong> {{ $equipo->almacenamiento }} / {{ $equipo->ram }}
                                                        </td>
                                                        <td class="align-middle">
                                                            <span class="text-primary font-weight-bold">{{ $equipo->local->nombre ?? 'N/A' }}</span>
                                                        </td>
                                                        <td class="align-middle text-nowrap">
                                                            @hasanyrole('Super Usuario|Administrador')
                                                                <span class="text-success font-weight-bold">Venta: ${{ number_format($equipo->precio_venta, 2) }}</span><br>
                                                                <span class="text-info font-weight-bold">Compra: ${{ number_format($equipo->precio_compra, 2) }}</span><br>
                                                                <span class="text-success font-weight-bold">Contado: ${{ number_format($equipo->precio_contado, 2) }}</span><br>
                                                                <span class="text-info font-weight-bold">Crédito: ${{ number_format($equipo->precio_credito, 2) }}</span>
                                                            @else
                                                                <span class="text-muted small"><i class="fas fa-lock"></i> Precios Protegidos</span>
                                                            @endhasanyrole
                                                        </td>
                                                        <td class="align-middle">
                                                            @if($equipo->estatus == 'Disponible')
                                                                <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Disponible</span>
                                                            @elseif($equipo->estatus == 'Apartado')
                                                                <span class="badge badge-warning px-2 py-1 text-dark"><i class="fas fa-clock mr-1"></i> Apartado</span>
                                                            @elseif($equipo->estatus == 'Vendido')
                                                                <span class="badge badge-primary px-2 py-1"><i class="fas fa-shopping-cart mr-1"></i> Vendido</span>
                                                            @elseif($equipo->estatus == 'Eliminado')
                                                                <span class="badge badge-danger px-2 py-1"><i class="fas fa-trash-alt mr-1"></i> Eliminado</span>
                                                            @else
                                                                <span class="badge badge-secondary px-2 py-1">{{ $equipo->estatus }}</span>
                                                            @endif

                                                            @if($equipo->fecha_estatus)
                                                                <div class="small text-muted mt-1" style="font-size: 11px;">
                                                                    <i class="fas fa-clock"></i> {{ \Carbon\Carbon::parse($equipo->fecha_estatus)->format('d/m/Y H:i') }}
                                                                </div>
                                                            @endif
                                                        </td>
                                                        <td class="align-middle text-center">
                                                            <div class="d-inline-flex align-items-center">
                                                                <button type="button" class="btn btn-sm btn-secondary text-white font-weight-bold shadow-sm mr-2 btn-ver-detalles" 
                                                                        data-imei="{{ $equipo->imei }}"
                                                                        data-marca="{{ $equipo->marca }}"
                                                                        data-modelo="{{ $equipo->modelo }}"
                                                                        data-color="{{ $equipo->color }}"
                                                                        data-memoria="{{ $equipo->almacenamiento }} / {{ $equipo->ram }}"
                                                                        data-local="{{ $equipo->local->nombre ?? 'N/A' }}"
                                                                        data-proveedor="{{ $equipo->proveedor->nombre ?? 'Sin Proveedor asignado' }}"
                                                                        data-observaciones="{{ $equipo->detalles_fisicos ?? 'Sin observaciones estéticas registradas.' }}"
                                                                        data-factura="{{ $equipo->numero_factura ?? 'N/A' }}"
                                                                        data-compra="${{ number_format($equipo->precio_compra, 2) }}"
                                                                        data-venta="${{ number_format($equipo->precio_venta, 2) }}"
                                                                        data-utilidad="${{ number_format($equipo->precio_venta - $equipo->precio_compra, 2) }}"
                                                                        data-foto="{{ $equipo->foto_principal ?? asset('assets/img/no-image.png') }}"
                                                                        style="border-radius: 4px;">
                                                                    <i class="fas fa-eye"></i> Detalles
                                                                </button>

                                                                <div class="dropdown d-inline">
                                                                    <button class="btn btn-sm btn-outline-primary dropdown-toggle font-weight-bold" type="button" 
                                                                            id="dropdownMenuButton{{ $equipo->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius: 4px;">
                                                                        <i class="fas fa-cog"></i> Acciones
                                                                    </button>
                                                                    
                                                                    <div class="dropdown-menu dropdown-menu-right shadow border-0 mt-2" aria-labelledby="dropdownMenuButton{{ $equipo->id }}">
                                                                        <h6 class="dropdown-header text-muted small font-weight-bold text-uppercase">Gestión de Artículo</h6>
                                                                        
                                                                        <a class="dropdown-item text-primary font-weight-600 btn-abrir-galeria" href="#" 
                                                                           data-id="{{ $equipo->id }}" data-titulo="{{ $equipo->marca }} {{ $equipo->modelo }}">
                                                                            <i class="fas fa-images fa-fw mr-2"></i> Galería de Fotos
                                                                        </a>

                                                                        @if($equipo->estatus == 'Disponible' && (auth()->user()->hasRole('Super Usuario') || (auth()->user()->hasRole('Vendedor') && auth()->user()->local_id == $equipo->local_id)))
                                                                            <a class="dropdown-item text-info font-weight-600 btn-abrir-estatus" href="#" 
                                                                                data-id="{{ $equipo->id }}" 
                                                                                data-marca="{{ $equipo->marca }}" 
                                                                                data-modelo="{{ $equipo->modelo }}" 
                                                                                data-imei="{{ $equipo->imei }}"
                                                                                data-action="{{ route('inventarios.cambiarEstatus', $equipo->id) }}">
                                                                                <i class="fas fa-toggle-on fa-fw mr-2"></i> Cambiar Estatus
                                                                            </a>
                                                                        @else
                                                                            <a class="dropdown-item text-muted disabled" href="#" title="No puedes operar este artículo">
                                                                                <i class="fas fa-toggle-off fa-fw mr-2"></i> Cambiar Estatus
                                                                            </a>
                                                                        @endif

                                                                        @can('mover-locales')
                                                                            <a class="dropdown-item text-dark font-weight-600 btn-abrir-traspaso" href="#" 
                                                                            data-id="{{ $equipo->id }}" 
                                                                            data-local-id="{{ $equipo->local_id }}" 
                                                                            data-local-nombre="{{ $equipo->local->nombre ?? 'N/A' }}"
                                                                            data-action="{{ route('inventarios.traspasarLocal', $equipo->id) }}">
                                                                                <i class="fas fa-exchange-alt fa-fw mr-2"></i> Traspasar Local
                                                                            </a>

                                                                            <a class="dropdown-item text-warning font-weight-600 btn-abrir-copiar" href="#" 
                                                                                data-marca="{{ $equipo->marca }}"
                                                                                data-modelo="{{ $equipo->modelo }}"
                                                                                data-color="{{ $equipo->color }}"
                                                                                data-almacenamiento="{{ $equipo->almacenamiento }}"
                                                                                data-ram="{{ $equipo->ram }}"
                                                                                data-local-id="{{ $equipo->local_id }}"
                                                                                data-proveedor-id="{{ $equipo->proveedor_id }}"
                                                                                data-factura="{{ $equipo->numero_factura }}"
                                                                                data-compra="{{ $equipo->precio_compra }}"
                                                                                data-venta="{{ $equipo->precio_venta }}"
                                                                                data-contado="{{ $equipo->precio_contado }}"
                                                                                data-credito="{{ $equipo->precio_credito }}"
                                                                                data-almacen="{{ $equipo->almacen }}"
                                                                                data-detalles="{{ $equipo->detalles_fisicos }}">
                                                                                <i class="fas fa-copy fa-fw mr-2"></i> Duplicar / Copiar Equipo
                                                                            </a>
                                                                        @endcan

                                                                        
                                                                        <div class="dropdown-divider"></div>
                                                                        <h6 class="dropdown-header text-muted small font-weight-bold text-uppercase">Mantenimiento</h6>

                                                                        @can('editar-inventario')
                                                                            <a class="dropdown-item text-primary font-weight-600" href="{{ route('inventarios.edit', $equipo->id) }}" onclick="editar_equipo();">
                                                                                <i class="fas fa-edit fa-fw mr-2"></i> Editar Datos
                                                                            </a>
                                                                        @endcan

                                                                        @can('borrar-inventario')
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item text-danger font-weight-bold btn-abrir-eliminar" href="#" 
                                                                               data-id="{{ $equipo->id }}" data-equipo="{{ $equipo->marca }} {{ $equipo->modelo }}" data-imei="{{ $equipo->imei }}">
                                                                                <i class="fas fa-trash-alt fa-fw mr-2"></i> Eliminar Equipo
                                                                            </a>
                                                                        @endcan

                                                                        
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                {{-- TAB 2: MI SUCURSAL --}}
                                <div class="tab-pane fade" id="mi-sucursal" role="tabpanel" aria-labelledby="mi-sucursal-tab">
                                    <div class="table-responsive">
                                        <table id="table_mi_sucursal" class="table table-striped table-hover" style="width:100%">
                                            <thead style="background-color: #28a745;">
                                                <th style="color: #fff;">IMEI</th>
                                                <th style="color: #fff;">Equipo / Marca</th>
                                                <th style="color: #fff;">Proveedor / Factura</th>
                                                <th style="color: #fff;">Ubicación</th>
                                                <th style="color: #fff;">Color / Almacén</th>
                                                <th style="color: #fff;">Precios Comerciales</th>
                                                <th style="color: #fff;" class="text-center">Acciones</th>
                                            </thead>
                                            <tbody>
                                                @foreach($misInventarios as $miEquipo)
                                                    <tr>
                                                        <td class="align-middle font-weight-bold">{{ $miEquipo->imei }}</td>
                                                        <td class="align-middle">
                                                            <span class="badge badge-success text-uppercase font-weight-bold" style="font-size: 9px;">{{ $miEquipo->marca }}</span>
                                                            <div class="font-weight-600 text-dark mt-1">{{ $miEquipo->modelo }}</div>
                                                        </td>
                                                        <td class="align-middle small">
                                                            <strong>Prov:</strong> {{ $miEquipo->proveedor->nombre ?? 'N/A' }}<br>
                                                            <strong>Fact:</strong> {{ $miEquipo->numero_factura ?? 'N/A' }}
                                                        </td>
                                                        <td class="align-middle font-weight-bold text-primary">{{ $miEquipo->local->nombre ?? 'N/A' }}</td>
                                                        <td class="align-middle small">
                                                            <strong>Color:</strong> {{ $miEquipo->color }}<br>
                                                            <strong>Mem:</strong> {{ $miEquipo->almacenamiento }} / {{ $miEquipo->ram }} RAM
                                                        </td>
                                                        <td class="align-middle text-nowrap">
                                                            @hasanyrole('Super Usuario|Administrador')
                                                                <span class="text-success font-weight-bold">Venta: ${{ number_format($miEquipo->precio_venta, 2) }}</span><br>
                                                                <span class="text-info font-weight-bold">Compra: ${{ number_format($miEquipo->precio_compra, 2) }}</span>
                                                            @else
                                                                <span class="text-muted small"><i class="fas fa-lock"></i> Precios Protegidos</span>
                                                            @endhasanyrole
                                                        </td>
                                                        <td class="align-middle text-center">
                                                            @if(auth()->user()->hasRole('Super Usuario') || ( (auth()->user()->hasRole('Vendedor') && auth()->user()->local_id == $miEquipo->local_id)) )
                                                                <a class="btn btn-sm btn-primary font-weight-bold shadow-sm btn-abrir-estatus" href="#" 
                                                                data-id="{{ $miEquipo->id }}" 
                                                                data-marca="{{ $miEquipo->marca }}" 
                                                                data-modelo="{{ $miEquipo->modelo }}" 
                                                                data-imei="{{ $miEquipo->imei }}"
                                                                data-action="{{ route('inventarios.cambiarEstatus', $miEquipo->id) }}"
                                                                style="font-size: 11px;">
                                                                    <i class="fas fa-shopping-cart"></i> Registrar Venta
                                                                </a>
                                                            @else
                                                                <span class="text-muted small"><i class="fas fa-lock"></i> Restringido</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                {{-- TAB 3: VENDIDOS --}}
                                <div class="tab-pane fade" id="vendidos" role="tabpanel" aria-labelledby="vendidos-tab">
                                    <div class="alert alert-light border shadow-sm mb-3 font-weight-bold text-dark">
                                        <i class="fas fa-history text-success"></i> Registro Histórico de Teléfonos Celulares Vendidos
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table_vendidos" class="table table-striped table-hover" style="width:100%">
                                            <thead style="background-color: #343a40;">
                                                <th style="color: #fff;">IMEI</th>
                                                <th style="color: #fff;">Equipo / Marca</th>
                                                <th style="color: #fff;">Proveedor / Factura</th>
                                                <th style="color: #fff;">Ubicación Salida</th>
                                                <th style="color: #fff;" class="text-center">Forma de Venta</th>
                                                <th style="color: #fff;">Precios (Margen)</th>
                                                <th style="color: #fff;">Fecha de Venta</th>
                                                <th style="color: #fff;" class="text-center">Acciones</th>
                                            </thead>
                                            <tbody>
                                                @foreach($historialVendidos as $vendido)
                                                    <tr>
                                                        <td class="align-middle font-weight-bold">{{ $vendido->imei }}</td>
                                                        <td class="align-middle">
                                                            <span class="badge badge-dark text-uppercase font-weight-bold" style="font-size: 9px;">{{ $vendido->marca }}</span>
                                                            <div class="font-weight-600 text-dark mt-1">{{ $vendido->modelo }}</div>
                                                        </td>
                                                        <td class="align-middle small">
                                                            <strong>Prov:</strong> {{ $vendido->proveedor->nombre ?? 'N/A' }}<br>
                                                            <strong>Fact:</strong> {{ $vendido->numero_factura ?? 'N/A' }}
                                                        </td>
                                                        <td class="align-middle font-weight-bold text-primary">{{ $vendido->local->nombre ?? 'N/A' }}</td>
                                                        <td class="align-middle text-center">
                                                            <span class="badge badge-warning px-2 py-1 text-dark font-weight-bold"><i class="fas fa-credit-card"></i> {{ strtoupper($vendido->tipo_venta) }}</span>
                                                        </td>
                                                        <td class="align-middle text-nowrap">
                                                            @hasanyrole('Super Usuario|Administrador')
                                                                <span class="text-success small font-weight-bold">Venta: ${{ number_format($vendido->precio_venta, 2) }}</span><br>
                                                                <span class="text-muted small">Costo: ${{ number_format($vendido->precio_compra, 2) }}</span>
                                                            @else
                                                                <span class="text-muted small"><i class="fas fa-lock"></i> Costo/Precio Protegido</span>
                                                            @endhasanyrole 
                                                        </td>
                                                        <td class="align-middle small text-muted">
                                                            <i class="fas fa-calendar-alt"></i> {{ $vendido->fecha_estatus ? \Carbon\Carbon::parse($vendido->fecha_estatus)->format('d/m/Y H:i') : $vendido->updated_at->format('d/m/Y H:i') }}
                                                        </td>
                                                        <td class="align-middle text-center">
                                                            @if(auth()->user()->hasRole('Super Usuario') || (auth()->user()->hasRole('Vendedor') && auth()->user()->local_id == $vendido->local_id))
                                                                {{-- Botón 1: Editar Venta --}}
                                                                <button type="button" 
                                                                    class="btn btn-sm btn-info btn-abrir-editar-venta"
                                                                    data-equipo="{{ $vendido->marca ?? '' }} {{ $vendido->modelo ?? '' }}"
                                                                    data-imei="{{ $vendido->imei ?? '' }}"
                                                                    data-local="{{ $vendido->local->nombre ?? $vendido->local_id ?? 'N/A' }}"
                                                                    data-fecha="{{ $vendido->fecha_estatus ? \Carbon\Carbon::parse($vendido->fecha_estatus)->format('Y-m-d') : date('Y-m-d') }}"
                                                                    data-tipo="{{ $vendido->tipo_venta ?? 'Contado' }}"
                                                                    data-precio="{{ $vendido->precio_venta ?? 0 }}"
                                                                    data-vendedor="{{ $vendido->vendedor_nombre ?? '' }}"
                                                                    data-cliente="{{ $vendido->cliente_nombre ?? '' }}"
                                                                    data-telefono="{{ $vendido->cliente_telefono ?? '' }}"
                                                                    data-direccion="{{ $vendido->cliente_direccion ?? '' }}"
                                                                    data-ine="{{ $vendido->cliente_ine_texto ?? '' }}"
                                                                    data-tiene-ine="{{ $vendido->identificacion_path ? '1' : '0' }}"
                                                                    data-enganche="{{ optional($vendido->credito)->enganche_inicial ?? 0 }}"
                                                                    data-dia-pago="{{ optional($vendido->credito)->dia_pago ?? 'LUNES' }}"
                                                                    data-pagos='@json(optional($vendido->credito)->pagos ?? [])'
                                                                    data-comision="{{ $vendido->comision_tienda }}"
                                                                    data-comision="{{ $vendido->comision_tienda }}"
                                                                    data-action="{{ route('inventarios.actualizarVenta', $vendido->id) }}">
                                                                    <i class="fas fa-edit"></i> Editar Venta
                                                                </button>

                                                                {{-- Botón 2: Regresar Stock --}}
                                                                <button type="button" class="btn btn-sm btn-outline-warning font-weight-bold shadow-sm btn-abrir-regresar-stock" 
                                                                        data-id="{{ $vendido->id }}"
                                                                        data-equipo="{{ $vendido->marca }} {{ $vendido->modelo }}"
                                                                        data-imei="{{ $vendido->imei }}"
                                                                        data-cliente="{{ $vendido->cliente_nombre ?? 'No registrado' }}"
                                                                        data-action="{{ route('inventarios.regresarStock', $vendido->id) }}"
                                                                        style="border-radius: 4px; font-size: 11px;">
                                                                    <i class="fas fa-undo"></i> Regresar Stock
                                                                </button>
                                                            @else
                                                                <span class="text-muted small italic"><i class="fas fa-lock"></i> Bloqueado</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                {{-- TAB 4: ELIMINADOS --}}
                                <div class="tab-pane fade" id="eliminados" role="tabpanel" aria-labelledby="eliminados-tab">
                                    <div class="alert alert-light border shadow-sm mb-3 font-weight-bold text-dark">
                                        <i class="fas fa-trash-alt text-danger"></i> Registro Histórico de Equipos Removidos o Dados de Baja
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table_eliminados" class="table table-striped table-hover" style="width:100%">
                                            <thead style="background-color: #6c757d;">
                                                <th style="color: #fff;">IMEI</th>
                                                <th style="color: #fff;">Equipo / Marca</th>
                                                <th style="color: #fff;">Sucursal de Origen</th>
                                                <th style="color: #fff;">Costo Compra</th>
                                                <th style="color: #fff;">Motivo / Razón de la Baja</th>
                                                <th style="color: #fff;">Fecha de Eliminación</th>
                                                <th style="color: #fff;" class="text-center">Acciones</th>
                                            </thead>
                                            <tbody>
                                                @foreach($historialEliminados as $eliminado)
                                                    <tr>
                                                        <td class="align-middle font-weight-bold">{{ $eliminado->imei }}</td>
                                                        <td class="align-middle">
                                                            <span class="badge badge-secondary text-uppercase font-weight-bold" style="font-size: 9px;">{{ $eliminado->marca }}</span>
                                                            <div class="text-dark font-weight-600 mt-1">{{ $eliminado->modelo }}</div>
                                                        </td>
                                                        <td class="align-middle font-weight-bold text-primary">{{ $eliminado->local->nombre ?? 'N/A' }}</td>
                                                        @hasanyrole('Super Usuario|Administrador')
                                                            <td class="align-middle text-danger font-weight-bold">${{ number_format($eliminado->precio_compra, 2) }}</td>
                                                        @else
                                                            <td class="align-middle text-muted small"><i class="fas fa-lock"></i> Oculto</td>
                                                        @endhasanyrole
                                                        <td class="align-middle text-dark small" style="max-width: 250px; white-space: normal;">
                                                            {{ $eliminado->motivo_eliminacion ?? 'No se especificó un motivo.' }}
                                                        </td>
                                                        <td class="align-middle small text-muted">
                                                            <i class="fas fa-calendar-alt"></i> {{ $eliminado->fecha_estatus ? \Carbon\Carbon::parse($eliminado->fecha_estatus)->format('d/m/Y H:i') : $eliminado->updated_at->format('d/m/Y H:i') }}
                                                        </td>
                                                        <td class="align-middle text-center">
                                                            @if(auth()->user()->hasRole('Super Usuario') || (auth()->user()->hasRole('Vendedor') && auth()->user()->local_id == $eliminado->local_id))
                                                                <form action="{{ route('inventarios.regresarStock', $eliminado->id) }}" method="POST" 
                                                                    onsubmit="crear_equipo();" 
                                                                    style="display: inline;">
                                                                    @csrf
                                                                    <button type="submit" class="btn btn-sm btn-outline-warning font-weight-bold shadow-sm" style="border-radius: 4px; font-size: 11px;">
                                                                        <i class="fas fa-undo"></i> Regresar Stock
                                                                    </button>
                                                                </form>
                                                            @else
                                                                <span class="text-muted small italic"><i class="fas fa-lock"></i> Bloqueado</span>
                                                            @endif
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
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- MODALES ÚNICOS REUTILIZABLES (FUERA DE BUCLES) -->
    <!-- ========================================== -->

    <!-- MODAL GALERÍA -->
    <div class="modal fade" id="modalGaleriaUnico" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold" id="tituloGaleriaModal">
                        <i class="fas fa-images"></i> Galería de Fotos
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body text-dark">
                    <form id="formSubirFotos" action="" method="POST" enctype="multipart/form-data" class="mb-4 bg-light p-3 rounded border">
                        @csrf
                        <label class="font-weight-bold text-dark"><i class="fas fa-upload"></i> Subir Nuevas Fotografías:</label>
                        <div class="input-group">
                            <input type="file" name="fotos[]" class="form-control-file" multiple accept="image/*" required>
                            <button type="submit" class="btn btn-success btn-sm font-weight-bold px-3">
                                <i class="fas fa-plus"></i> Cargar Imágenes
                            </button>
                        </div>
                        <small class="text-muted d-block mt-1">La última foto agregada pasará a ser la portada/vista principal automáticamente.</small>
                    </form>

                    <h6 class="font-weight-bold mb-3">Imágenes Cargadas</h6>
                    <div class="row" id="contenedorFotosGaleria">
                        <!-- Carga dinámica vía AJAX -->
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DETALLES -->
    <div class="modal fade" id="modalDetallesUnico" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header text-white" style="background-color: #0b5fa5;">
                    <h5 class="modal-title font-weight-bold" id="detallesTitulo">Detalles Completos</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body text-dark">
                    <div class="row">
                        <div class="col-md-6 border-right">
                            <h6 class="font-weight-bold text-primary mb-3"><i class="fas fa-info-circle"></i> Información del Equipo</h6>
                            <p class="mb-2"><strong>IMEI / Serie:</strong> <span class="text-muted" id="detallesImei"></span></p>
                            <p class="mb-2"><strong>Color Estético:</strong> <span class="text-muted" id="detallesColor"></span></p>
                            <p class="mb-2"><strong>Capacidad / RAM:</strong> <span class="text-muted" id="detallesMemoria"></span></p>
                            <p class="mb-2"><strong>Sucursal / Local:</strong> <span class="text-muted" id="detallesLocal"></span></p>
                            <p class="mb-2"><strong>Proveedor Adquisición:</strong> <span class="text-primary font-weight-bold" id="detallesProveedor"></span></p>
                            <p class="mb-2"><strong>Observaciones Físicas:</strong></p>
                            <p class="small text-muted p-2 bg-light rounded border" id="detallesObservaciones"></p>
                            
                            <div class="row mt-3 border-top pt-2">
                                <div class="col-6">
                                    <p class="mb-1 small text-muted">Control de Adquisición</p>
                                    <p class="mb-2"><strong>Factura:</strong> <span class="text-dark" id="detallesFactura"></span></p>
                                    @hasanyrole('Super Usuario|Administrador')
                                        <p class="mb-2"><strong>Costo Compra:</strong> <span class="text-danger font-weight-bold" id="detallesCompra"></span></p>
                                    @else
                                        <p class="mb-2"><strong>Costo Compra:</strong> <span class="text-muted small"><i class="fas fa-lock"></i> Oculto</span></p>
                                    @endhasanyrole
                                </div>
                                <div class="col-6">
                                    <p class="mb-1 small text-muted">Margen Comercial</p>
                                    @hasanyrole('Super Usuario|Administrador')
                                        <p class="mb-2"><strong>Precio Venta:</strong> <span class="text-success font-weight-bold" id="detallesVenta"></span></p>
                                        <p class="mb-2"><strong>Utilidad:</strong> <span class="badge badge-light text-dark font-weight-bold" id="detallesUtilidad"></span></p>
                                    @else
                                        <p class="mb-2"><strong>Precio Venta:</strong> <span class="text-muted small"><i class="fas fa-lock"></i> Oculto</span></p>
                                    @endhasanyrole
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 text-center">
                            <h6 class="font-weight-bold text-primary mb-3 text-left"><i class="fas fa-images"></i> Fotografía Principal</h6>
                            <div class="mb-4">
                                <img id="detallesFoto" src="" alt="Foto" class="img-fluid rounded border shadow-sm" style="max-height: 180px; object-fit: contain;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Cerrar Ventana</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CAMBIAR ESTATUS / CONCLUIR VENTA -->
    <div class="modal fade" id="modalConcluirUnico" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header text-white" style="background-color: #0b5fa5;">
                    <h5 class="modal-title font-weight-bold">Concluir Estatus de Equipo</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <form id="formCambiarEstatus" action="" method="POST" enctype="multipart/form-data" onsubmit="crear_equipo();">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body text-dark">
                        <div class="text-center mb-3">
                            <span class="badge badge-dark text-uppercase font-weight-bold mb-1" id="estatusMarca"></span>
                            <h6 class="font-weight-bold text-dark mb-1" id="estatusModelo"></h6>
                            <small class="text-muted d-block">IMEI: <span id="estatusImei"></span></small>
                        </div>
                        <hr class="my-3">
                        <div class="form-group">
                            <label for="selectEstatusGeneral" class="font-weight-bold">Estatus del Artículo:</label>
                            <select name="estatus" id="selectEstatusGeneral" class="form-control" required>
                                <option value="Disponible">Disponible</option>
                                <option value="Apartado">Apartado</option>
                                <option value="Vendido">Vendido</option>
                            </select>
                        </div>

                        <div id="seccionVentaGeneral" style="display: none;" class="bg-light p-3 rounded border border-warning">
                            <h6 class="text-danger font-weight-bold mb-3"><i class="fas fa-shopping-basket"></i> Detalles de la Operación Financiera</h6>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark">Fecha Real de Venta *</label>
                                    <input type="date" name="fecha_venta" id="inputFechaVenta" class="form-control font-weight-bold" value="{{ date('Y-m-d') }}">
                                    <small class="text-muted">Indica qué día se concretó el pago/enganche.</small>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold">Opción / Método de Venta *</label>
                                    <select name="tipo_venta" id="selectTipoVenta" class="form-control text-dark font-weight-bold">
                                        <option value="Contado">Contado</option>
                                        <option value="Crédito PayJoy">Crédito PayJoy</option>
                                        <option value="Crédito Credicells">Crédito Credicells</option>
                                        <option value="Crédito KrediYa">Crédito KrediYa</option>
                                    </select>
                                </div>
                            </div>

                            <hr class="my-2">
                            <h6 class="text-dark font-weight-bold mb-3"><i class="fas fa-user-tag text-warning"></i> Datos del Vendedor</h6>
                            <div class="row">
                                <div class="col-md-12 form-group">
                                    <label class="small font-weight-bold text-dark">Nombre Completo del Vendedor *</label>
                                    <input type="text" name="vendedor_nombre" id="inputVendedorNombre" 
                                           class="form-control font-weight-bold" 
                                           value="{{ auth()->user()->name }}" 
                                           placeholder="Ej: Irvin Bedolla" 
                                           style="border: 2px solid #FA8607;">
                                    <small class="text-muted">Escribe o confirma el nombre del ejecutivo que atendió la venta.</small>
                                </div>
                            </div>

                            <hr class="my-2">
                            <h6 class="text-primary font-weight-bold mb-3"><i class="fas fa-user-check"></i> Datos de Identificación del Cliente</h6>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="small font-weight-bold">Nombre Completo del Cliente:</label>
                                    <input type="text" name="cliente_nombre" class="form-control" placeholder="Juan Pérez" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="small font-weight-bold">Teléfono de Contacto:</label>
                                    <input type="text" name="cliente_telefono" class="form-control" placeholder="443XXXXXXX">
                                </div>
                                <div class="col-md-12 form-group">
                                    <label class="small font-weight-bold">Dirección Completa:</label>
                                    <input type="text" name="cliente_direccion" class="form-control" placeholder="Calle y Número">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="small font-weight-bold">Clave de Elector (INE):</label>
                                    <input type="text" name="cliente_ine_texto" class="form-control" placeholder="IDMEX12345">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="small font-weight-bold">Foto / Escaneo del INE:</label>
                                    <input type="file" name="cliente_ine_foto" class="form-control-file" accept="image/*,application/pdf">
                                </div>
                                
                            </div>


                            <div class="row">
                                <!-- BLOQUE DINÁMICO PARA CRÉDITOS CREDICELLS -->
                                <div id="bloqueCredicells" style="display: none;" class="mt-3 p-3 bg-white rounded border border-info text-dark">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="text-info font-weight-bold mb-0">
                                            <i class="fas fa-file-invoice-dollar"></i> Condiciones del Crédito Credicells
                                        </h6>
                                        <button type="button" class="btn btn-sm btn-outline-info font-weight-bold" id="btnAgregarFilaPago">
                                            <i class="fas fa-plus"></i> + Agregar Pago Manual
                                        </button>
                                    </div>

                                    <div class="row">
                                        <!-- COMISIÓN TIENDA -->
                                        @hasanyrole('Super Usuario|Administrador')
                                            <div class="col-md-4 form-group">
                                                <label class="font-weight-bold">Comisión Tienda ($)</label>
                                                <input type="number" step="0.01" name="comision_tienda" class="form-control font-weight-bold" value="1200.00" required>
                                            </div>
                                        @else
                                            {{-- Oculto para los demás usuarios pero envía el valor de 1200.00 por defecto --}}
                                            <input type="hidden" name="comision_tienda" value="1200.00">
                                        @endhasanyrole
                                        <div class="col-md-4 form-group">
                                            <label class="small font-weight-bold">Enganche Inicial ($) *</label>
                                            <input type="number" step="0.01" name="enganche_inicial" id="inputEnganche" class="form-control font-weight-bold" value="0.00">
                                        </div>
                                        <div class="col-md-4 form-group">
                                            <label class="small font-weight-bold">Día de Pago *</label>
                                            <select name="dia_pago" class="form-control font-weight-bold">
                                                <option value="LUNES">Lunes</option>
                                                <option value="MARTES">Martes</option>
                                                <option value="MIÉRCOLES">Miércoles</option>
                                                <option value="JUEVES">Jueves</option>
                                                <option value="VIERNES">Viernes</option>
                                                <option value="SÁBADO">Sábado</option>
                                                <option value="DOMINGO">Domingo</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 form-group">
                                            <label class="small font-weight-bold">Fecha 1er Pago *</label>
                                            <input type="date" id="inputFechaPrimerPago" name="fecha_primer_pago" class="form-control font-weight-bold" value="{{ date('Y-m-d') }}">
                                        </div>
                                        <div class="col-md-4 form-group">
                                            <label class="small font-weight-bold text-primary">No. de Semanas *</label>
                                            <input type="number" id="inputNumSemanas" class="form-control font-weight-bold border-primary" placeholder="Ej: 48" min="1">
                                        </div>
                                    </div>

                                    <div class="row bg-light p-2 rounded mb-3 border align-items-end">
                                        <div class="col-md-6 form-group mb-0">
                                            <label class="small font-weight-bold text-success">Monto Semanal ($) *</label>
                                            <input type="number" step="0.01" id="inputMontoSemanal" class="form-control font-weight-bold border-success" placeholder="Ej: 150.00">
                                        </div>
                                        <div class="col-md-6 form-group mb-0">
                                            <button type="button" class="btn btn-primary font-weight-bold btn-block" id="btnGenerarTablaAutomática">
                                                <i class="fas fa-magic"></i> Generar Tabla Automática
                                            </button>
                                        </div>
                                    </div>

                                    <hr class="my-2">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="small font-weight-bold text-dark mb-0">Desglose de Pagos Acordados:</h6>
                                        <span class="badge badge-info font-weight-bold" id="totalPagosContador">0 Parcialidades</span>
                                    </div>
                                    
                                    <div id="contenedorPagosDinamicos" style="max-height: 250px; overflow-y: auto;" class="p-1 border rounded">
                                        <!-- Las 48 filas se construirán aquí automáticamente -->
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success font-weight-bold px-4">Confirmar y Registrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @can('mover-locales')
        <!-- MODAL TRASPASO -->
        <div class="modal fade" id="modalTraspasoUnico" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title font-weight-bold"><i class="fas fa-exchange-alt"></i> Traspasar Sucursal de Equipo</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <form id="formTraspaso" action="" method="POST" onsubmit="crear_equipo();">
                        @csrf
                        @method('PATCH')
                        <div class="modal-body text-dark">
                            <div class="bg-light p-3 rounded mb-3 border text-center">
                                <span class="small text-muted d-block">Ubicación Actual:</span>
                                <strong class="text-primary font-weight-bold" id="traspasoLocalActual" style="font-size: 15px;"></strong>
                            </div>
                            <div class="form-group">
                                <label for="selectTraspasoLocal" class="font-weight-bold">Seleccionar Sucursal de Destino:</label>
                                <select name="local_id" id="selectTraspasoLocal" class="form-control" required>
                                    <option value="">-- Seleccione el nuevo destino --</option>
                                    @foreach($locales as $local)
                                        <option value="{{ $local->id }}">{{ $local->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-success font-weight-bold px-4">Confirmar Traspaso</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcan

    @can('borrar-inventario')
        <!-- MODAL ELIMINAR -->
        <div class="modal fade" id="modalEliminarUnico" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title font-weight-bold"><i class="fas fa-exclamation-triangle"></i> Confirmar Baja de Equipo</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <form id="formEliminar" method="POST" action="" onsubmit="crear_equipo();">
                        @csrf
                        @method('DELETE')
                        <div class="modal-body text-dark">
                            <p>¿Estás seguro de que deseas dar de baja el equipo <strong id="eliminarNombre"></strong> (IMEI: <span id="eliminarImei"></span>)?</p>
                            <div class="form-group mt-3">
                                <label class="font-weight-bold text-danger">Justificación / Motivo de la Baja *</label>
                                <textarea name="motivo_eliminacion" class="form-control" rows="3" placeholder="Escriba aquí la razón del borrado contable..." required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger font-weight-bold px-4">Confirmar Eliminación</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcan

    <!-- MODAL EDITAR VENTA -->
    <div class="modal fade" id="modalEditarVentaUnico" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-edit"></i> Editar Información de Venta - <span id="editVentaEquipo"></span>
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <form id="formEditarVenta" action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="modal-body text-dark">
                        <div class="alert alert-light border small mb-3">
                            <strong>IMEI:</strong> <span id="editVentaImei"></span> | 
                            <strong>Sucursal:</strong> <span id="editVentaLocal"></span>
                        </div>

                        <h6 class="text-primary font-weight-bold mb-3"><i class="fas fa-shopping-basket"></i> Operación Financiera</h6>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold small">Fecha de Venta *</label>
                                <input type="date" name="fecha_venta" id="editFechaVenta" class="form-control font-weight-bold" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold small">Método de Venta *</label>
                                <select name="tipo_venta" id="editTipoVenta" class="form-control font-weight-bold text-dark" required>
                                    <option value="Contado">Contado</option>
                                    <option value="Crédito PayJoy">Crédito PayJoy</option>
                                    <option value="Crédito Credicells">Crédito Credicells</option>
                                    <option value="Crédito KrediYa">Crédito KrediYa</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold small">Precio Venta ($) *</label>
                                <input type="number" step="0.01" name="precio_venta" id="editPrecioVenta" class="form-control font-weight-bold" required>
                            </div>
                        </div>

                        <hr class="my-2">
                        <h6 class="text-dark font-weight-bold mb-3"><i class="fas fa-user-tag text-warning"></i> Datos del Vendedor</h6>
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label class="font-weight-bold small">Nombre del Vendedor *</label>
                                <input type="text" name="vendedor_nombre" id="editVendedorNombre" class="form-control font-weight-bold" required placeholder="Nombre completo del vendedor">
                            </div>
                        </div>

                        <hr class="my-2">
                        <h6 class="text-primary font-weight-bold mb-3"><i class="fas fa-user-check"></i> Datos del Cliente</h6>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="small font-weight-bold">Nombre del Cliente:</label>
                                <input type="text" name="cliente_nombre" id="editClienteNombre" class="form-control">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="small font-weight-bold">Teléfono de Contacto:</label>
                                <input type="text" name="cliente_telefono" id="editClienteTelefono" class="form-control">
                            </div>
                            <div class="col-md-12 form-group">
                                <label class="small font-weight-bold">Dirección Completa:</label>
                                <input type="text" name="cliente_direccion" id="editClienteDireccion" class="form-control">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="small font-weight-bold">Clave de Elector (INE):</label>
                                <input type="text" name="cliente_ine_texto" id="editClienteIne" class="form-control">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="small font-weight-bold">Actualizar Foto INE (Opcional):</label>
                                <input type="file" name="cliente_ine_foto" class="form-control-file" accept="image/*,application/pdf">
                                <small id="msgTieneIne" class="text-success d-none mt-1"><i class="fas fa-paperclip"></i> Ya cuenta con archivo guardado</small>
                            </div>
                        </div>
                    </div>

                        <!-- BLOQUE EDITAR CREDICELLS -->
                        <div id="editBloqueCredicells" style="display: none;" class="mt-3 p-3 bg-white rounded border border-info text-dark">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="text-info font-weight-bold mb-0">
                                    <i class="fas fa-file-invoice-dollar"></i> Editar Plan de Pagos Credicells
                                </h6>
                                <button type="button" class="btn btn-sm btn-outline-info font-weight-bold" id="editBtnAgregarFilaPago">
                                    <i class="fas fa-plus"></i> + Agregar Pago
                                </button>
                            </div>

                            <div class="row">
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold">Comisión Tienda ($)</label>
                                    <input type="number" step="0.01" name="comision_tienda" id="editComisionTienda" class="form-control font-weight-bold" >
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="small font-weight-bold">Enganche ($)</label>
                                    <input type="number" step="0.01" name="enganche_inicial" id="editEnganche" class="form-control font-weight-bold">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="small font-weight-bold">Día de Pago</label>
                                    <select name="dia_pago" id="editDiaPago" class="form-control font-weight-bold">
                                        <option value="LUNES">Lunes</option>
                                        <option value="MARTES">Martes</option>
                                        <option value="MIÉRCOLES">Miércoles</option>
                                        <option value="JUEVES">Jueves</option>
                                        <option value="VIERNES">Viernes</option>
                                        <option value="SÁBADO">Sábado</option>
                                        <option value="DOMINGO">Domingo</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-3 form-group">
                                    <label class="small font-weight-bold">No. Semanas</label>
                                    <input type="number" id="editNumSemanas" class="form-control font-weight-bold border-primary" placeholder="Ej: 48">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="small font-weight-bold">Monto Semanal ($)</label>
                                    <input type="number" step="0.01" id="editMontoSemanal" class="form-control font-weight-bold border-success" placeholder="Ej: 150">
                                </div>
                            </div>

                            <div class="mb-3 text-right">
                                <button type="button" class="btn btn-sm btn-primary font-weight-bold" id="editBtnRegenerarTabla">
                                    <i class="fas fa-sync-alt"></i> Regenerar Pagos Semanales
                                </button>
                            </div>

                            <hr class="my-2">
                            <h6 class="small font-weight-bold text-dark mb-2">Desglose de Parcialidades:</h6>
                            <div id="editContenedorPagos" style="max-height: 250px; overflow-y: auto;" class="p-1 border rounded">
                                <!-- Las filas de pagos se cargarán dinámicamente -->
                            </div>
                        </div>

                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-info font-weight-bold text-white px-4">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL REGRESAR A STOCK -->
    <div class="modal fade" id="modalRegresarStockUnico" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-undo"></i> Revertir Venta y Regresar a Inventario</h5>
                    <button type="button" class="close text-dark" data-dismiss="modal">&times;</button>
                </div>
                <form id="formRegresarStock" action="" method="POST" onsubmit="crear_equipo();">
                    @csrf
                    <div class="modal-body text-dark">
                        <div class="alert alert-light border shadow-sm small mb-3">
                            <strong>Equipo:</strong> <span id="regresarEquipo"></span><br>
                            <strong>IMEI:</strong> <span id="regresarImei"></span><br>
                            <strong>Cliente actual:</strong> <span id="regresarCliente"></span>
                        </div>
                        
                        <p class="small text-muted mb-2">
                            Al confirmar esta acción, el teléfono volverá a estar <strong>Disponible</strong> para su venta y los datos personales del comprador serán eliminados del registro activo.
                        </p>

                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Motivo / Razón del Regreso a Inventario *</label>
                            <textarea name="motivo_regreso" class="form-control" rows="3" placeholder="Ejemplo: Venta cancelada por el cliente, crédito PayJoy rechazado, cambio de equipo..." required></textarea>
                            <small class="text-muted">Esta nota se guardará automáticamente en las observaciones del equipo.</small>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-warning font-weight-bold text-dark px-4">Confirmar y Regresar a Stock</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL COPIAR / DUPLICAR EQUIPO -->
    <div class="modal fade" id="modalCopiarUnico" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-copy"></i> Registrar Nuevo Equipo a partir de Plantilla
                    </h5>
                    <button type="button" class="close text-dark" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('inventarios.store') }}" method="POST" onsubmit="crear_equipo();">
                    @csrf
                    <div class="modal-body text-dark">
                        <div class="alert alert-warning small mb-3">
                            <i class="fas fa-info-circle"></i> Los datos principales han sido copiados. <strong>Ingresa el nuevo IMEI y ajusta el color o especificaciones necesarias.</strong>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-danger">Nuevo IMEI / Serie *</label>
                                <input type="text" name="imei" class="form-control font-weight-bold border-danger" placeholder="Ingrese el IMEI único" required autofocus>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Color Estético *</label>
                                <input type="text" name="color" id="copiarColor" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Marca *</label>
                                <input type="text" name="marca" id="copiarMarca" class="form-control" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Modelo *</label>
                                <input type="text" name="modelo" id="copiarModelo" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Almacenamiento *</label>
                                <input type="text" name="almacenamiento" id="copiarAlmacenamiento" class="form-control" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">RAM *</label>
                                <input type="text" name="ram" id="copiarRam" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Sucursal / Local *</label>
                                <select name="local_id" id="copiarLocalId" class="form-control" required>
                                    @foreach($locales as $local)
                                        <option value="{{ $local->id }}">{{ $local->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Proveedor</label>
                                <select name="proveedor_id" id="copiarProveedorId" class="form-control">
                                    <option value="">-- Sin Proveedor --</option>
                                    @foreach(\App\Models\Proveedor::all() as $prov)
                                        <option value="{{ $prov->id }}">{{ $prov->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold">Precio Compra ($)</label>
                                <input type="number" step="0.01" name="precio_compra" id="copiarCompra" class="form-control" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold">Precio Venta ($)</label>
                                <input type="number" step="0.01" name="precio_venta" id="copiarVenta" class="form-control" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold">Precio Contado ($)</label>
                                <input type="number" step="0.01" name="precio_contado" id="copiarContado" class="form-control" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold">Precio Crédito ($)</label>
                                <input type="number" step="0.01" name="precio_credito" id="copiarCredito" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Número de Factura</label>
                                <input type="text" name="numero_factura" id="copiarFactura" class="form-control">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Almacén / Ubicación interna</label>
                                <input type="text" name="almacen" id="copiarAlmacen" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Detalles / Observaciones Físicas</label>
                            <textarea name="detalles_fisicos" id="copiarDetalles" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-warning font-weight-bold text-dark px-4">
                            <i class="fas fa-save"></i> Guardar Nuevo Equipo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

<div id="nuevo_equipo" style="display: none;">
    <div class="loader"></div>
</div>

@section('scripts')
    <script>
        function crear_equipo() { $('#nuevo_equipo').show(); }
        function editar_equipo() { $('#nuevo_equipo').show(); }

        $(document).ready(function() {
            // DataTables
            const idiomaEspanol = {
                "processing": "Procesando...",
                "lengthMenu": "Mostrar _MENU_ registros",
                "zeroRecords": "No se encontraron resultados",
                "emptyTable": "Ningún dato disponible en esta tabla",
                "info": "Mostrando del _START_ al _END_ de un total de _TOTAL_ registros",
                "infoEmpty": "Mostrando del 0 al 0 de 0 registros",
                "infoFiltered": "(filtrado de un total de _MAX_ registros)",
                "search": "Buscar:",
                "loadingRecords": "Cargando...",
                "paginate": { "first": "Primero", "last": "Último", "next": "Siguiente", "previous": "Anterior" }
            };

            $('#table_stock').DataTable({ language: idiomaEspanol });
            $('#table_vendidos').DataTable({ language: idiomaEspanol, order: [[6, 'desc']] });
            $('#table_eliminados').DataTable({ language: idiomaEspanol, order: [[5, 'desc']] });
            $('#table_mi_sucursal').DataTable({ language: idiomaEspanol });

            $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
                $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
            });

            // ==========================================
            // LOGICA JS DE DISPARO DE MODALES REUTILIZABLES
            // ==========================================

            // 1. Ver Detalles
            $(document).on('click', '.btn-ver-detalles', function() {
                let btn = $(this);
                $('#detallesTitulo').text('Detalles Completos: ' + btn.data('marca') + ' ' + btn.data('modelo'));
                $('#detallesImei').text(btn.data('imei'));
                $('#detallesColor').text(btn.data('color'));
                $('#detallesMemoria').text(btn.data('memoria'));
                $('#detallesLocal').text(btn.data('local'));
                $('#detallesProveedor').text(btn.data('proveedor'));
                $('#detallesObservaciones').text(btn.data('observaciones'));
                $('#detallesFactura').text(btn.data('factura'));
                $('#detallesCompra').text(btn.data('compra'));
                $('#detallesVenta').text(btn.data('venta'));
                $('#detallesUtilidad').text(btn.data('utilidad'));
                $('#detallesFoto').attr('src', btn.data('foto'));
                $('#modalDetallesUnico').modal('show');
            });

            // Base URL del sistema generada por Laravel (incluye /crediacel en local)
            const BASE_URL = "{{ url('/') }}";

            // 2. Galería de fotos (Carga dinámica vía AJAX)
            $(document).on('click', '.btn-abrir-galeria', function(e) {
                e.preventDefault();
                let id = $(this).data('id');
                let titulo = $(this).data('titulo');
                $('#tituloGaleriaModal').html('<i class="fas fa-images"></i> Galería de Fotos - ' + titulo);
                
                // RUTA CORREGIDA: Apunta a /crediacel/inventarios/{id}/agregar-fotos
                $('#formSubirFotos').attr('action', BASE_URL + '/inventarios/' + id + '/agregar-fotos');
                
                $('#contenedorFotosGaleria').html('<div class="col-12 text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>');
                $('#modalGaleriaUnico').modal('show');

                // GET CORREGIDO: Apunta a /crediacel/inventarios/{id}/fotos
                $.get(BASE_URL + '/inventarios/' + id + '/fotos', function(fotos) {
                    let html = '';
                    if (fotos && fotos.length > 0) {
                        fotos.forEach(function(img, index) {
                            let nombre = img.foto_path.split('/').pop();
                            let urlFoto = BASE_URL + '/ver-foto/' + nombre;
                            let esPortada = index === 0;
                            html += `
                                <div class="col-md-4 col-6 mb-3">
                                    <div class="card shadow-sm border ${esPortada ? 'border-success' : ''}">
                                        ${esPortada ? '<span class="badge badge-success position-absolute m-1 px-2 py-1" style="top:0; left:0; z-index:10;">★ Portada Principal</span>' : ''}
                                        <a href="${urlFoto}" target="_blank">
                                            <img src="${urlFoto}" class="card-img-top img-fluid" style="height: 160px; object-fit: contain; background: #f8f9fa;">
                                        </a>
                                        <div class="card-footer p-2 d-flex justify-content-between align-items-center bg-light">
                                            <a href="${BASE_URL}/inventarios/fotos/${img.id}/descargar" class="btn btn-xs btn-outline-primary font-weight-bold">
                                                <i class="fas fa-download"></i> Descargar
                                            </a>
                                            <form action="${BASE_URL}/inventarios/fotos/${img.id}" method="POST" onsubmit="return confirm('¿Eliminar esta foto?');">
                                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                <input type="hidden" name="_method" value="DELETE">
                                                <button type="submit" class="btn btn-xs btn-outline-danger font-weight-bold">
                                                    <i class="fas fa-trash-alt"></i> Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>`;
                        });
                    } else {
                        html = '<div class="col-12 text-center text-muted py-4">No hay fotografías cargadas para este equipo.</div>';
                    }
                    $('#contenedorFotosGaleria').html(html);
                });
            });

            /// 3. Cambiar Estatus / Registrar Venta
            $(document).on('click', '.btn-abrir-estatus', function(e) {
                e.preventDefault();
                let btn = $(this);
                let actionUrl = btn.data('action');
                
                $('#estatusMarca').text(btn.data('marca'));
                $('#estatusModelo').text(btn.data('modelo'));
                $('#estatusImei').text(btn.data('imei'));
                
                // Asignar la ruta
                $('#formCambiarEstatus').attr('action', actionUrl);
                
                // Si viene desde "Registrar Venta", forzamos la selección a "Vendido"
                $('#selectEstatusGeneral').val('Vendido');
                
                // FORZAR EL DESPLEGABLE: Evaluamos de inmediato para mostrar los datos del cliente
                evaluarSeccionVenta();
                
                $('#selectTipoVenta').trigger('change');
                $('#modalConcluirUnico').modal('show');
            });

            // Función para mostrar/ocultar los campos del cliente según el estatus
            function evaluarSeccionVenta() {
                let estatus = $('#selectEstatusGeneral').val();
                if (estatus === 'Vendido') {
                    $('#seccionVentaGeneral').slideDown();
                    $('#selectTipoVenta, #inputFechaVenta, #inputVendedorNombre').attr('required', true);
                } else {
                    $('#seccionVentaGeneral').slideUp();
                    $('#selectTipoVenta, #inputFechaVenta, #inputVendedorNombre').attr('required', false);
                }
            }

            // Evento al cambiar manualmente la opción del desplegable
            $(document).on('change', '#selectEstatusGeneral', function() {
                evaluarSeccionVenta();
            });

            // 4. Traspaso
            $(document).on('click', '.btn-abrir-traspaso', function(e) {
                e.preventDefault();
                let btn = $(this);
                let actionUrl = btn.data('action');
                let localId = btn.data('local-id');
                
                $('#traspasoLocalActual').text(btn.data('local-nombre'));
                
                // Asigna la ruta exacta que calculó Laravel en el servidor
                $('#formTraspaso').attr('action', actionUrl);
                
                $('#selectTraspasoLocal option').show();
                $('#selectTraspasoLocal option[value="' + localId + '"]').hide();
                $('#selectTraspasoLocal').val('');
                
                $('#modalTraspasoUnico').modal('show');
            });

            // 5. Eliminar
            $(document).on('click', '.btn-abrir-eliminar', function(e) {
                e.preventDefault();
                let id = $(this).data('id');
                $('#eliminarNombre').text($(this).data('equipo'));
                $('#eliminarImei').text($(this).data('imei'));
                $('#formEliminar').attr('action', BASE_URL + '/inventarios/' + id);
                $('#modalEliminarUnico').modal('show');
            });


            // Toggle visibilidad y estado de inputs Credicells en Modal Editar
            $(document).on('change', '#editTipoVenta', function() {
                if ($(this).val() === 'Crédito Credicells') {
                    $('#editBloqueCredicells').slideDown();
                    $('#editBloqueCredicells input, #editBloqueCredicells select').prop('disabled', false);
                } else {
                    $('#editBloqueCredicells').slideUp();
                    $('#editBloqueCredicells input, #editBloqueCredicells select').prop('disabled', true);
                }
            });

            // 6. Editar Venta
            $(document).on('click', '.btn-abrir-editar-venta', function() {
                let btn = $(this);
                let tipoVenta = btn.attr('data-tipo');

                // Asignar Encabezado
                $('#editVentaEquipo').text(btn.attr('data-equipo') || 'N/A');
                $('#editVentaImei').text(btn.attr('data-imei') || 'N/A');
                $('#editVentaLocal').text(btn.attr('data-local') || 'N/A');

                // Asignar Campos Principales
                $('#editFechaVenta').val(btn.attr('data-fecha'));
                $('#editTipoVenta').val(btn.attr('data-tipo'));
                $('#editPrecioVenta').val(btn.attr('data-precio'));
                $('#editVendedorNombre').val(btn.attr('data-vendedor'));
                
                // Asignar Datos del Cliente
                $('#editClienteNombre').val(btn.attr('data-cliente'));
                $('#editClienteTelefono').val(btn.attr('data-telefono'));
                $('#editClienteDireccion').val(btn.attr('data-direccion'));
                $('#editClienteIne').val(btn.attr('data-ine'));
                // 2. Asignar la comisión proveniente de la BD (si no existe, usa 0 o vacio)
                let comisionGuardada = btn.attr('data-comision');
                $('#editComisionTienda').val(comisionGuardada !== undefined ? comisionGuardada : '');

                if (btn.attr('data-tiene-ine') === '1') {
                    $('#msgTieneIne').removeClass('d-none');
                } else {
                    $('#msgTieneIne').addClass('d-none');
                }

                // Cargar datos de Credicells
                $('#editEnganche').val(btn.attr('data-enganche') || 0);
                $('#editDiaPago').val(btn.attr('data-dia-pago') || 'LUNES');
                
                // Cargar tabla de pagos agendados pasados por JSON
                $('#editContenedorPagos').empty();
                let rawPagos = btn.attr('data-pagos');
                let pagos = [];

                try {
                    pagos = JSON.parse(rawPagos);
                } catch (e) {
                    pagos = [];
                }

                if (Array.isArray(pagos) && pagos.length > 0) {
                    pagos.forEach((pago, index) => {
                        // Mapeo seguro a los nombres reales en la base de datos
                        let fecha = pago.fecha_programada || pago.fecha_pago || '';
                        let monto = pago.monto_programado || pago.monto || '';
                        agregarFilaEditarPago(index + 1, fecha, monto);
                    });
                }

                // Disparar cambio para mostrar u ocultar el bloque dinámico Credicells
                $('#editTipoVenta').trigger('change');

                // Asignar la ruta de destino al formulario
                $('#formEditarVenta').attr('action', btn.attr('data-action'));
                
                // Habilitar campos que pudieran haber quedado disabled
                $('#formEditarVenta input, #formEditarVenta select').prop('disabled', false);

                // Abrir modal
                $('#modalEditarVentaUnico').modal('show');
            });

            // Función auxiliar para agregar filas al contenedor de edición
            function agregarFilaEditarPago(num, fecha = '', monto = '') {
                let fila = `
                    <div class="row fila-pago mb-2 align-items-center">
                        <div class="col-1 text-center font-weight-bold text-muted small">#${num}</div>
                        <div class="col-5">
                            <input type="date" name="pagos_fechas[]" class="form-control form-control-sm font-weight-bold" value="${fecha}" required>
                        </div>
                        <div class="col-5">
                            <input type="number" step="0.01" name="pagos_montos[]" class="form-control form-control-sm font-weight-bold" value="${monto}" required>
                        </div>
                        <div class="col-1 text-center">
                            <button type="button" class="btn btn-xs btn-outline-danger btn-quitar-fila">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>`;
                $('#editContenedorPagos').append(fila);
            }

            // Botón Agregar Pago Individual en Editar
            $(document).on('click', '#editBtnAgregarFilaPago', function() {
                let num = $('#editContenedorPagos .fila-pago').length + 1;
                agregarFilaEditarPago(num);
            });

            // Botón Eliminar Fila en Editar
            $(document).on('click', '#editContenedorPagos .btn-quitar-fila', function() {
                $(this).closest('.fila-pago').remove();
            });

            // Regenerar Pagos Semanales Automáticamente en Editar
            $(document).on('click', '#editBtnRegenerarTabla', function() {
                let semanas = parseInt($('#editNumSemanas').val());
                let monto = parseFloat($('#editMontoSemanal').val());
                let fechaBase = $('#editFechaVenta').val();

                if (!semanas || !monto || !fechaBase) {
                    alert('Ingresa el número de semanas, monto semanal y verifica la fecha de venta.');
                    return;
                }

                $('#editContenedorPagos').empty();
                let fecha = new Date(fechaBase + 'T00:00:00');

                for (let i = 1; i <= semanas; i++) {
                    let yyyy = fecha.getFullYear();
                    let mm = String(fecha.getMonth() + 1).padStart(2, '0');
                    let dd = String(fecha.getDate()).padStart(2, '0');
                    
                    agregarFilaEditarPago(i, `${yyyy}-${mm}-${dd}`, monto.toFixed(2));
                    fecha.setDate(fecha.getDate() + 7);
                }
            });

            // 7. Regresar Stock
            $(document).on('click', '.btn-abrir-regresar-stock', function() {
                let btn = $(this);
                
                $('#regresarEquipo').text(btn.data('equipo'));
                $('#regresarImei').text(btn.data('imei'));
                $('#regresarCliente').text(btn.data('cliente'));
                
                // Asigna la ruta calculada por Laravel
                $('#formRegresarStock').attr('action', btn.data('action'));
                $('#modalRegresarStockUnico').modal('show');
            });

            //8 copiar
            // Function: Abrir modal Copiar / Duplicar Equipo
            $(document).on('click', '.btn-abrir-copiar', function(e) {
                e.preventDefault();
                let btn = $(this);

                // Asignar los valores del equipo origen al nuevo formulario
                $('#copiarMarca').val(btn.data('marca'));
                $('#copiarModelo').val(btn.data('modelo'));
                $('#copiarColor').val(btn.data('color'));
                $('#copiarAlmacenamiento').val(btn.data('almacenamiento'));
                $('#copiarRam').val(btn.data('ram'));
                $('#copiarLocalId').val(btn.data('local-id'));
                $('#copiarProveedorId').val(btn.data('proveedor-id'));
                $('#copiarFactura').val(btn.data('factura'));
                $('#copiarCompra').val(btn.data('compra'));
                $('#copiarVenta').val(btn.data('venta'));
                $('#copiarContado').val(btn.data('contado'));
                $('#copiarCredito').val(btn.data('credito'));
                $('#copiarAlmacen').val(btn.data('almacen'));
                $('#copiarDetalles').val(btn.data('detalles'));

                // Limpiar el campo IMEI para obligar a escribir el nuevo
                $('input[name="imei"]').val('');

                $('#modalCopiarUnico').modal('show');
            });

            $(document).on('change', '#selectTipoVenta', function() {
                if ($(this).val() === 'Crédito Credicells') {
                    $('#bloqueCredicells').slideDown();
                    $('#bloqueCredicells input, #bloqueCredicells select').prop('disabled', false);
                    $('#contenedorPagosDinamicos input').prop('required', true);
                } else {
                    $('#bloqueCredicells').slideUp();
                    $('#bloqueCredicells input, #bloqueCredicells select').prop('disabled', true);
                    $('#contenedorPagosDinamicos input').prop('required', false);
                }
            });

            // Agregar nueva fila de pago
            $(document).on('click', '#btnAgregarFilaPago', function() {
                let hoy = new Date().toISOString().split('T')[0];
                let nuevaFila = `
                    <div class="row fila-pago mb-2 align-items-center">
                        <div class="col-5">
                            <input type="date" name="pagos_fechas[]" class="form-control form-control-sm font-weight-bold" value="${hoy}" required>
                        </div>
                        <div class="col-5">
                            <input type="number" step="0.01" name="pagos_montos[]" class="form-control form-control-sm font-weight-bold" placeholder="Monto ($)" required>
                        </div>
                        <div class="col-2 text-center">
                            <button type="button" class="btn btn-xs btn-outline-danger btn-quitar-fila">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>`;
                $('#contenedorPagosDinamicos').append(nuevaFila);
            });

            // Eliminar fila de pago
            $(document).on('click', '.btn-quitar-fila', function() {
                if ($('.fila-pago').length > 1) {
                    $(this).closest('.fila-pago').remove();
                }
            });

            // Generación automática de N pagos semanales
            $(document).on('click', '#btnGenerarTablaAutomática', function() {
                let numSemanas = parseInt($('#inputNumSemanas').val());
                let montoSemanal = parseFloat($('#inputMontoSemanal').val());
                let fechaInicialVal = $('#inputFechaPrimerPago').val();

                if (!numSemanas || numSemanas <= 0) {
                    alert('Por favor ingresa un número de semanas válido (ejemplo: 48).');
                    return;
                }

                if (!montoSemanal || montoSemanal <= 0) {
                    alert('Por favor ingresa el monto a cobrar cada semana.');
                    return;
                }

                if (!fechaInicialVal) {
                    alert('Selecciona la fecha del primer pago.');
                    return;
                }

                // Vaciar tabla previa
                $('#contenedorPagosDinamicos').empty();

                let fechaActual = new Date(fechaInicialVal + 'T00:00:00');

                for (let i = 1; i <= numSemanas; i++) {
                    // Formatear fecha a YYYY-MM-DD
                    let yyyy = fechaActual.getFullYear();
                    let mm = String(fechaActual.getMonth() + 1).padStart(2, '0');
                    let dd = String(fechaActual.getDate()).padStart(2, '0');
                    let fechaString = `${yyyy}-${mm}-${dd}`;

                    let fila = `
                        <div class="row fila-pago mb-2 align-items-center">
                            <div class="col-1 text-center font-weight-bold text-muted small">
                                #${i}
                            </div>
                            <div class="col-5">
                                <input type="date" name="pagos_fechas[]" class="form-control form-control-sm font-weight-bold" value="${fechaString}" required>
                            </div>
                            <div class="col-5">
                                <input type="number" step="0.01" name="pagos_montos[]" class="form-control form-control-sm font-weight-bold" value="${montoSemanal.toFixed(2)}" required>
                            </div>
                            <div class="col-1 text-center">
                                <button type="button" class="btn btn-xs btn-outline-danger btn-quitar-fila">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>`;

                    $('#contenedorPagosDinamicos').append(fila);

                    // Sumar 7 días a la fecha para el siguiente pago semanal
                    fechaActual.setDate(fechaActual.getDate() + 7);
                }

                // Actualizar contador
                $('#totalPagosContador').text(`${numSemanas} Parcialidades Generadas`);
            });
        });
    </script>
@endsection