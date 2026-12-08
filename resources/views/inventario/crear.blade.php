@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-header">
            <h3 class="page__heading">Inventario de Celulares</h3>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="text-center mb-4">Alta de Equipo Celular</h3>
                             
                            @if ($errors->any())
                                <div class="alert alert-dark alert-dismissible fade show" role="alert">
                                    <strong>¡Revise los campos!</strong>
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('inventarios.store') }}" id="form_inventario" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    
                                   


                                    <div class="row text-dark">
                                        <div class="col-xs-12 col-sm-12 col-md-4 mb-3">
                                            <div class="form-group">
                                                <label for="local_id">Local / Sucursal de Asignación</label>
                                                <select name="local_id" class="form-control" required>
                                                    <option value="">Seleccione el local</option>
                                                    @foreach($locales as $local)
                                                        <option value="{{ $local->id }}" {{ old('local_id') == $local->id ? 'selected' : '' }}>{{ $local->nombre }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xs-12 col-sm-12 col-md-4 mb-3">
                                            <div class="form-group">
                                                <label class="font-weight-bold">Marca *</label>
                                                <select name="marca" class="form-control" required>
                                                    <option value="">-- Seleccione Marca --</option>
                                                    @foreach($marcas as $marca)
                                                        <option value="{{ $marca->nombre }}" {{ old('marca') == $marca->nombre ? 'selected' : '' }}>
                                                            {{ $marca->nombre }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div class="invalid-feedback">La marca es obligatoria.</div>
                                            </div>
                                        </div>

                                        <div class="col-xs-12 col-sm-12 col-md-4 mb-3">
                                            <div class="form-group">
                                                <label class="font-weight-bold">Modelo *</label>
                                                <input type="text" name="modelo" class="form-control" value="{{ old('modelo') }}" placeholder="Ej. Galaxy A07 o iPhone 13" required>
                                                <div class="invalid-feedback">El modelo es obligatorio.</div>
                                            </div>
                                        </div>

                                        <div class="col-xs-12 col-sm-12 col-md-4 mb-3">
                                            <div class="form-group">
                                                <label class="font-weight-bold">Color *</label>
                                                <select name="color" class="form-control" required>
                                                    <option value="">-- Seleccione Color --</option>
                                                    @foreach(['Negro', 'Azul', 'Morado', 'Gris', 'Plata', 'Blanco', 'Oro', 'Verde', 'Rojo', 'Púrpura','Naranja','Violeta','Sin Color'] as $color)
                                                        <option value="{{ $color }}" {{ old('color') == $color ? 'selected' : '' }}>{{ $color }}</option>
                                                    @endforeach
                                                </select>
                                                <div class="invalid-feedback">El color es obligatorio.</div>
                                            </div>
                                        </div>

                                        <div class="col-xs-12 col-sm-12 col-md-4 mb-3">
                                            <div class="form-group">
                                                <label class="font-weight-bold">Capacidad Almacenamiento *</label>
                                                <select name="almacenamiento" class="form-control" required>
                                                    <option value="">-- Seleccione Capacidad --</option>
                                                    @foreach(['32 GB', '64 GB', '128 GB', '256 GB', '512 GB', '1 TB'] as $storage)
                                                        <option value="{{ $storage }}" {{ old('almacenamiento') == $storage ? 'selected' : '' }}>{{ $storage }}</option>
                                                    @endforeach
                                                </select>
                                                <div class="invalid-feedback">El almacenamiento es obligatorio.</div>
                                            </div>
                                        </div>

                                        <div class="col-xs-12 col-sm-12 col-md-4 mb-3">
                                            <div class="form-group">
                                                <label class="font-weight-bold">Memoria RAM *</label>
                                                <select name="ram" class="form-control" required>
                                                    <option value="">-- Seleccione RAM --</option>
                                                    @foreach(['3 GB', '4 GB', '6 GB', '8 GB', '12 GB', '16 GB'] as $ram)
                                                        <option value="{{ $ram }}" {{ old('ram') == $ram ? 'selected' : '' }}>{{ $ram }} RAM</option>
                                                    @endforeach
                                                </select>
                                                <div class="invalid-feedback">La memoria RAM es obligatoria.</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xs-12 col-sm-12 col-md-6 mb-3">
                                        <div class="form-group">
                                            <label for="imei">IMEI / Número de Serie</label>
                                            <input type="text" name="imei" class="form-control" placeholder="Ingrese los 15 dígitos del IMEI" value="{{ old('imei') }}" required>
                                        </div>
                                    </div>

                                   
                                    <div class="col-xs-12 col-sm-12 col-md-6 mb-3">
                                        <div class="form-group">
                                            <label for="precio_contado">Precio de Contado</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">$</span>
                                                </div>
                                                <input type="number" step="0.01" name="precio_contado" class="form-control" placeholder="0.00" value="{{ old('precio_contado') }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xs-12 col-sm-12 col-md-6 mb-3">
                                        <div class="form-group">
                                            <label for="precio_credito">Precio a Crédito (Total)</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">$</span>
                                                </div>
                                                <input type="number" step="0.01" name="precio_credito" class="form-control" placeholder="0.00" value="{{ old('precio_credito') }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xs-12 col-sm-12 col-md-6 mb-3">
                                        <div class="form-group">
                                            <label for="foto">Fotografía del Equipo</label>
                                            <input type="file" name="foto" class="form-control" accept="image/*">
                                            <small class="text-muted">Formatos permitidos: JPG, PNG. Máximo 2MB.</small>
                                        </div>
                                    </div>

                                    <div class="col-xs-12 col-sm-12 col-md-6 mb-3">
                                        <div class="form-group">
                                            <label for="identificacion">Identificación Oficial (INE / Pasaporte)</label>
                                            <input type="file" name="identificacion" class="form-control" accept="image/*,application/pdf">
                                            <small class="text-muted">Formatos permitidos: JPG, PNG, PDF. Máximo 2MB.</small>
                                        </div>
                                    </div>

                                    <div class="col-xs-12 col-sm-12 col-md-6 mb-3">
                                        <div class="form-group">
                                            <label for="almacen">Almacén / Bodega de Origen</label>
                                            <input type="text" name="almacen" class="form-control" placeholder="Ej: Almacén General, Bodega Norte" value="{{ old('almacen') }}" required>
                                        </div>
                                    </div>

                                    <div class="col-xs-12 col-sm-12 col-md-6 mb-3">
                                        <div class="form-group">
                                            <label for="estatus">Estatus Inicial del Equipo</label>
                                            <select name="estatus" class="form-control" required>
                                                <option value="Disponible" {{ old('estatus') == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                                                <option value="Apartado" {{ old('estatus') == 'Apartado' ? 'selected' : '' }}>Apartado</option>
                                                <option value="Vendido" {{ old('estatus') == 'Vendido' ? 'selected' : '' }}>Vendido</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-xs-12 col-sm-12 col-md-6 mb-4">
                                        <div class="form-group">
                                            <label for="proveedor_id" class="font-weight-bold">Proveedor que Surtirá el Equipo</label>
                                            <select name="proveedor_id" class="form-control">
                                                <option value="">-- Seleccione Proveedor (Opcional) --</option>
                                                @foreach($proveedores as $prov)
                                                    <option value="{{ $prov->id }}" {{ old('proveedor_id') == $prov->id ? 'selected' : '' }}>
                                                        {{ $prov->nombre }} @if($prov->rfc) ({{ $prov->rfc }}) @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-xs-12 col-sm-12 col-md-4 mb-4">
                                            <div class="form-group text-dark">
                                                <label for="numero_factura" class="font-weight-bold">No. de Factura / Nota</label>
                                                <input type="text" name="numero_factura" class="form-control" 
                                                    value="{{ old('numero_factura', $equipo->numero_factura ?? '') }}" placeholder="Ej: FAC-1234">
                                            </div>
                                        </div>

                                        <div class="col-xs-12 col-sm-12 col-md-4 mb-4">
                                            <div class="form-group">
                                                <label class="font-weight-bold">Precio Compra *</label>
                                                <input type="number" step="0.01" name="precio_compra" id="precio_compra" class="form-control" value="{{ old('precio_compra') }}" required>
                                            </div>
                                        </div>

                                        <div class="col-xs-12 col-sm-12 col-md-4 mb-4">
                                            <div class="form-group">
                                                <label class="font-weight-bold">Precio Venta (Calculado Automático) *</label>
                                                <input type="number" step="0.01" name="precio_venta" id="precio_venta" class="form-control" value="{{ old('precio_venta') }}" required readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xs-12 col-sm-12 col-md-12 mb-4">
                                        <div class="form-group">
                                            <label for="detalles_fisicos">Detalles Físicos / Observaciones</label>
                                            <textarea name="detalles_fisicos" class="form-control" rows="2" placeholder="Ej: Ningún detalle, estética de 10 o cuenta con leves rayones en tapa trasera">{{ old('detalles_fisicos') }}</textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12 text-right">
                                        <button type="submit" class="btn text-white font-weight-bold px-4" style="background-color: #0b5fa5;">
                                            Guardar en Inventario
                                        </button>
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

<div id="menu_carga" style="display: none;">
    <div class="loader"></div>
</div>

@section('scripts')
    <script>
        // Activa el loader al enviar el formulario para evitar doble clic
        const inventarioForm = document.getElementById('form_inventario');
        if(inventarioForm) {
            inventarioForm.addEventListener('submit', function() {
                $('#menu_carga').show();
            });
        }

        // CÁLCULOS EN TIEMPO REAL
        $(document).ready(function() {
            // Escuchar cambios en el input de precio de compra
            $('#precio_compra').on('input', function() {
                let precioCompra = parseFloat($(this).val());

                if (!isNaN(precioCompra) && precioCompra > 0) {
                    // 💡 CORREGIDO: Todo junto para evitar el SyntaxError
                    let precioVentaProyectado = precioCompra / (1 - 0.10);
                    
                    // Asignar el resultado al campo de venta redondeado a 2 decimales
                    $('#precio_venta').val(precioVentaProyectado.toFixed(2));
                } else {
                    $('#precio_venta').val('');
                }
            });
        });
    </script>
@endsection