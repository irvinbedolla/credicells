@extends('layouts.app_editar')

@section('content')
    <section class="section">
        <div class="section-header">
            <h3 class="page__heading">Editar Equipo Celular</h3>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h3 class="text-center mb-4">Modificar Datos del Equipo</h3>
                             
                            @if ($errors->any())
                                <div class="alert alert-dark alert-dismissible fade show" role="alert">
                                    <strong>¡Revise los campos!</strong>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif

                            <form action="{{ route('inventarios.update', $equipo->id) }}" method="POST" enctype="multipart/form-data" onsubmit="mostrar_loader();">
                                @csrf
                                @method('PUT')
                                
                                <div class="row text-dark">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label for="imei" class="font-weight-bold">IMEI / Número de Serie</label>
                                            <input type="text" name="imei" class="form-control" value="{{ old('imei', $equipo->imei) }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label for="local_id" class="font-weight-bold">Sucursal / Local</label>
                                            <select name="local_id" class="form-control" required>
                                                <option value="">Seleccione una sucursal</option>
                                                @foreach($locales as $local)
                                                    <option value="{{ $local->id }}" {{ old('local_id', $equipo->local_id) == $local->id ? 'selected' : '' }}>
                                                        {{ $local->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-xs-12 col-sm-12 col-md-6 mb-4">
                                        <div class="form-group text-dark">
                                            <label for="proveedor_id" class="font-weight-bold">Proveedor de Adquisición</label>
                                            <select name="proveedor_id" class="form-control">
                                                <option value="">-- Seleccione Proveedor (Opcional) --</option>
                                                @foreach($proveedores as $prov)
                                                    <option value="{{ $prov->id }}" {{ old('proveedor_id', $equipo->proveedor_id) == $prov->id ? 'selected' : '' }}>
                                                        {{ $prov->nombre }} @if($prov->rfc) ({{ $prov->rfc }}) @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>


                                        <div class="col-xs-12 col-sm-12 col-md-6 mb-6">
                                            <div class="form-group text-dark">
                                                <label for="numero_factura" class="font-weight-bold">No. de Factura / Nota</label>
                                                <input type="text" name="numero_factura" class="form-control" 
                                                    value="{{ old('numero_factura', $equipo->numero_factura ?? '') }}" placeholder="Ej: FAC-1234">
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <div class="form-group">
                                                <label class="font-weight-bold">Precio Compra *</label>
                                                <input type="number" step="0.01" name="precio_compra" id="precio_compra" class="form-control" value="{{ old('precio_compra', $equipo->precio_compra) }}" required>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <div class="form-group">
                                                <label class="font-weight-bold">Precio Venta *</label>
                                                <input type="number" step="0.01" name="precio_venta" id="precio_venta" class="form-control" value="{{ old('precio_venta', $equipo->precio_venta) }}" required readonly>
                                            </div>
                                        </div>


                                        <div class="row text-dark">
                                            <div class="col-xs-12 col-sm-12 col-md-4 mb-3">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Marca *</label>
                                                    <select name="marca" class="form-control" required>
                                                    @foreach($marcas as $marca)
                                                        <option value="{{ $marca->nombre }}" {{ (old('marca', $equipo->marca) == $marca->nombre) ? 'selected' : '' }}>
                                                            {{ $marca->nombre }}
                                                        </option>
                                                    @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-xs-12 col-sm-12 col-md-4 mb-3">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Modelo *</label>
                                                    <input type="text" name="modelo" class="form-control" value="{{ old('modelo', $equipo->modelo) }}" required>
                                                </div>
                                            </div>

                                            <div class="col-xs-12 col-sm-12 col-md-4 mb-3">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Color Estético *</label>
                                                    <select name="color" class="form-control" required>
                                                        @foreach(['Negro', 'Azul', 'Morado', 'Gris', 'Plata', 'Blanco', 'Oro', 'Verde', 'Rojo', 'Púrpura', 'Naranja','Violeta','Sin Color'] as $color)
                                                            <option value="{{ $color }}" {{ old('color', $equipo->color) == $color ? 'selected' : '' }}>{{ $color }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-xs-12 col-sm-12 col-md-6 mb-3">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Capacidad Almacenamiento *</label>
                                                    <select name="almacenamiento" class="form-control" required>
                                                        @foreach(['32 GB', '64 GB', '128 GB', '256 GB', '512 GB', '1 TB'] as $storage)
                                                            <option value="{{ $storage }}" {{ old('almacenamiento', $equipo->almacenamiento) == $storage ? 'selected' : '' }}>{{ $storage }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-xs-12 col-sm-12 col-md-6 mb-3">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Memoria RAM *</label>
                                                    <select name="ram" class="form-control" required>
                                                        @foreach(['3 GB', '4 GB', '6 GB', '8 GB', '12 GB', '16 GB'] as $ram)
                                                            <option value="{{ $ram }}" {{ old('ram', $equipo->ram) == $ram ? 'selected' : '' }}>{{ $ram }} RAM</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label for="almacen" class="font-weight-bold">Almacén de Origen</label>
                                            <input type="text" name="almacen" class="form-control" value="{{ old('almacen', $equipo->almacen) }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label for="precio_contado" class="font-weight-bold">Precio Contado ($)</label>
                                            <input type="number" step="0.01" name="precio_contado" class="form-control" value="{{ old('precio_contado', $equipo->precio_contado) }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label for="precio_credito" class="font-weight-bold">Precio Crédito ($)</label>
                                            <input type="number" step="0.01" name="precio_credito" class="form-control" value="{{ old('precio_credito', $equipo->precio_credito) }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label for="estatus" class="font-weight-bold">Estatus del Equipo</label>
                                            <select name="estatus" class="form-control" required>
                                                <option value="Disponible" {{ old('estatus', $equipo->estatus) == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                                                <option value="Apartado" {{ old('estatus', $equipo->estatus) == 'Apartado' ? 'selected' : '' }}>Apartado</option>
                                                <option value="Vendido" {{ old('estatus', $equipo->estatus) == 'Vendido' ? 'selected' : '' }}>Vendido</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mb-4">
                                        <div class="form-group">
                                            <label for="detalles_fisicos" class="font-weight-bold">Observaciones / Detalles Físicos</label>
                                            <textarea name="detalles_fisicos" class="form-control" rows="3" style="resize: none;">{{ old('detalles_fisicos', $equipo->detalles_fisicos) }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <div class="p-3 bg-light rounded border">
                                            <label for="foto" class="font-weight-bold d-block">Fotografía del Celular</label>
                                            <div class="mb-3 text-center">
                                                <span class="small text-muted d-block mb-1">Foto Actual:</span>
                                                @if($equipo->foto_path)
                                                    <img src="{{ asset('storage/' . $equipo->foto_path) }}" alt="Foto Celular" class="img-thumbnail shadow-sm" style="max-height: 120px; object-fit: contain;">
                                                @else
                                                    <span class="text-muted small d-block p-2 bg-white rounded border">Sin foto registrada</span>
                                                @endif
                                            </div>
                                            <input type="file" name="foto" class="form-control-file" accept="image/*">
                                            <small class="text-muted d-block mt-1">Selecciona un archivo solo si deseas reemplazar la foto actual (Formatos: jpeg, png, jpg. Máx 2MB).</small>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <div class="p-3 bg-light rounded border">
                                            <label for="identificacion" class="font-weight-bold d-block">Identificación Oficial (Cliente)</label>
                                            <div class="mb-3 text-center">
                                                <span class="small text-muted d-block mb-1">Identificación Actual:</span>
                                                @if($equipo->identificacion_path)
                                                    @if(pathinfo($equipo->identificacion_path, PATHINFO_EXTENSION) === 'pdf')
                                                        <a href="{{ asset('storage/' . $equipo->identificacion_path) }}" target="_blank" class="btn btn-outline-danger btn-sm my-3">
                                                            <i class="fas fa-file-pdf"></i> Ver PDF Registrado
                                                        </a>
                                                    @else
                                                        <img src="{{ asset('storage/' . $equipo->identificacion_path) }}" alt="Identificación" class="img-thumbnail shadow-sm" style="max-height: 120px; object-fit: contain;">
                                                    @endif
                                                @else
                                                    <span class="text-muted small d-block p-2 bg-white rounded border">Sin identificación oficial adjunta</span>
                                                @endif
                                            </div>
                                            <input type="file" name="identificacion" class="form-control-file" accept="image/*,application/pdf">
                                            <small class="text-muted d-block mt-1">Selecciona un archivo solo si deseas reemplazar el actual (Formatos: jpeg, png, jpg, pdf. Máx 2MB).</small>
                                        </div>
                                    </div>

                                    <div class="col-md-12 text-right mt-2">
                                        <a href="{{ route('inventarios') }}" class="btn btn-secondary font-weight-bold px-4mr-2">Cancelar</a>
                                        <button type="submit" class="btn btn-primary font-weight-bold px-4">Actualizar Equipo</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

<div id="nuevo_equipo" style="display: none;">
    <div class="loader"></div>
</div>

@section('scripts')
    <script>
        // Activa el loader al enviar el formulario
        const inventarioForm = document.getElementById('form_inventario');
        if(inventarioForm) {
            inventarioForm.addEventListener('submit', function() {
                $('#menu_carga').show();
            });
        }

        // CÁLCULO AUTOMÁTICO EN TIEMPO REAL (MARGEN 10%)
        $(document).ready(function() {
            
            // 💡 Función reutilizable para calcular el precio
            function calcularPrecioVenta() {
                let precioCompra = parseFloat($('#precio_compra').val());

                if (!isNaN(precioCompra) && precioCompra > 0) {
                    let precioVentaProyectado = precioCompra / (1 - 0.10);
                    $('#precio_venta').val(precioVentaProyectado.toFixed(2));
                } else {
                    $('#precio_venta').val('');
                }
            }

            // 1. Ejecutar el cálculo inmediatamente al cargar la página por primera vez
            calcularPrecioVenta();

            // 2. Volver a calcular cada vez que el usuario modifique el campo de compra
            $('#precio_compra').on('input', function() {
                calcularPrecioVenta();
            });
        });
    </script>
@endsection