@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading"><i class="fas fa-file-chart-line"></i> Centro de Reportes Financieros</h3>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm border-left-primary" style="border-left: 4px solid #0b5fa5 !important;">
                    <div class="card-header bg-light">
                        <h4 class="text-dark font-weight-bold">Filtros de Consolidación</h4>
                    </div>
                    <div class="card-body text-dark">
                        <form action="{{ route('reportes.generar') }}" method="POST" target="_blank" id="formReportes">
                            @csrf
                            <div class="row">
                                <!-- 💡 SE AGREGARON LOS IDS 'fecha_inicio' Y 'fecha_fin' -->
                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Fecha Inicio:</label>
                                    <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" value="{{ date('Y-m-01') }}" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Fecha Fin:</label>
                                    <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>

                                <!-- Selector de Tipo de Reporte Principal -->
                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold text-dark">Tipo de Reporte *</label>
                                    <select name="tipo_reporte" id="selectTipoReporte" class="form-control font-weight-bold">
                                        <option value="inventario">Inventario Actual (Disponible)</option>
                                        <option value="ventas">Inventario (Ventas)</option>
                                        <!--
                                        <option value="abonos_cobrados">Abonos Cobrados Credicells</option>
                                        <option value="saldos_pendientes">Saldos Pendientes Credicells</option>
                                        -->
                                        <option value="credicells_consolidado">Créditos Credicells Ejecutivo</option>
                                        <option value="credicells_vendedores">Créditos Credicells Vendedores</option>
                                        <option value="eliminado">Inventario (Eliminado)</option>
                                    </select>
                                </div>

                                <!-- Desplegable Filtro solo para Ventas -->
                                <div class="col-md-3 mb-3" id="contenedor_sub_venta" style="display: none;">
                                    <label class="font-weight-bold text-success">Filtro solo para Ventas</label>
                                    <select name="sub_tipo_venta" id="sub_tipo_venta" class="form-control font-weight-bold">
                                        <option value="todos">-- Todas las Ventas --</option>
                                        <option value="Contado">Reporte: Ventas de Contado</option>
                                        <option value="Crédito PayJoy">Reporte: Crédito PayJoy</option>
                                        <option value="Crédito Credicells">Reporte: Crédito Credicells</option>
                                        <option value="Crédito KrediYa">Reporte: Crédito KrediYa</option>
                                    </select>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Sucursal / Almacén:</label>
                                    <select name="local_id" class="form-control">
                                        <option value="todos">-- Todos las Sucursales --</option>
                                        @foreach($locales as $local)
                                            <option value="{{ $local->id }}">{{ $local->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Opción para mostrar/ocultar precio de venta -->
                                <div class="form-group mb-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="mostrar_precio" name="mostrar_precio" value="1" checked>
                                        <label class="custom-control-label font-weight-bold" for="mostrar_precio">
                                            Incluir columna "Precio de Venta" en el reporte
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Proveedor:</label>
                                    <select name="proveedor_id" class="form-control">
                                        <option value="todos">-- Todos los Proveedores --</option>
                                        @foreach($proveedores as $prov)
                                            <option value="{{ $prov->id }}">{{ $prov->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="font-weight-bold">Filtrar por Vendedor:</label>
                                    <input type="text" name="vendedor_nombre" class="form-control" placeholder="Ej: Irvin Bedolla">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="font-weight-bold d-block">Formato de Exportación:</label>
                                    <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                        <label class="btn btn-outline-danger active w-33 font-weight-bold">
                                            <input type="radio" name="formato" value="pdf" checked> <i class="fas fa-file-pdf"></i> PDF
                                        </label>
                                        <label class="btn btn-outline-success w-33 font-weight-bold">
                                            <input type="radio" name="formato" value="excel"> <i class="fas fa-file-excel"></i> Excel
                                        </label>
                                        <label class="btn btn-outline-info w-34 font-weight-bold">
                                            <input type="radio" name="formato" value="grafica"> <i class="fas fa-chart-bar"></i> Gráfica
                                        </label>
                                    </div>
                                </div>


                                <div class="col-md-5 mb-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-block font-weight-bold shadow-sm py-2" style="font-size:15px;">
                                        <i class="fas fa-cog"></i> Procesar y Generar Reporte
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

@section('scripts')
    <script>
        $(document).ready(function() {
            // Ejecutar una vez al cargar la página para aplicar el estado inicial correcto
            manejarCambioReporte($('#tipo_reporte').val());

            // Escuchar el cambio en el selector
            $('#tipo_reporte').on('change', function() {
                manejarCambioReporte($(this).val());
            });

            function manejarCambioReporte(valor) {
                if (valor === 'ventas') {
                    $('#contenedor_sub_venta').slideDown();
                    // Habilitar fechas y hacerlas obligatorias
                    $('#fecha_inicio, #fecha_fin')
                        .prop('disabled', false)
                        .prop('required', true)
                        .css('opacity', '1');
                } else if (valor === 'inventario') {
                    $('#contenedor_sub_venta').slideUp();
                    $('#sub_tipo_venta').val('todos');
                    // 💡 Apagar fechas: removemos 'required' para que deje enviar el formulario
                    $('#fecha_inicio, #fecha_fin')
                        .prop('disabled', true)
                        .prop('required', false)
                        .css('opacity', '0.4');
                } else {
                    $('#contenedor_sub_venta').slideUp();
                    $('#sub_tipo_venta').val('todos');
                    // Para eliminados sí se ocupan las fechas
                    $('#fecha_inicio, #fecha_fin')
                        .prop('disabled', false)
                        .prop('required', true)
                        .css('opacity', '1');
                }
            }

            $(document).on('change', '#selectTipoReporte', function() {
                let tipo = $(this).val();

                // 1. Mostrar filtro secundario solo si es "ventas"
                if (tipo === 'ventas') {
                    $('#contenedor_sub_venta').slideDown();
                } else {
                    $('#contenedor_sub_venta').slideUp();
                    $('#sub_tipo_venta').val('todos');
                }

                // 2. Bloquear/Deshabilitar rango de fechas para "Inventario Actual" y "Saldos Pendientes"
                if (tipo === 'inventario' || tipo === 'saldos_pendientes') {
                    $('#contenedor_fechas').slideUp();
                    $('#fecha_inicio, #fecha_fin').attr('disabled', true);
                } else {
                    $('#contenedor_fechas').slideDown();
                    $('#fecha_inicio, #fecha_fin').attr('disabled', false);
                }
            });

        // Ejecutar al cargar la página para aplicar el estado inicial
        $('#selectTipoReporte').trigger('change');
        });

    </script>
@endsection