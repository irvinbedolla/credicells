@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">Proveedores</h3>
    </div>
    <div class="section-body">
        <div class="card shadow-sm">
            <div class="card-body text-dark">
                <h3 class="text-center mb-4">Alta de Proveedor</h3>

                <form class="needs-validation" novalidate method="POST" action="{{ route('proveedores.store') }}" onsubmit="mostrar_loader();">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Nombre / Razón Social *</label>
                            <input type="text" class="form-control" name="nombre" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">RFC</label>
                            <input type="text" class="form-control text-uppercase" name="rfc" maxlength="13">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Teléfono de Contacto</label>
                            <input type="text" class="form-control" name="telefono">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Correo Electrónico</label>
                            <input type="email" class="form-control" name="email">
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="font-weight-bold">Dirección Física/Fiscal</label>
                            <input type="text" class="form-control" name="direccion">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold">Días de Crédito Plazo</label>
                            <input type="number" class="form-control" name="dias_credito" value="0" min="0">
                        </div>
                        <div class="col-md-12 mb-4">
                            <label class="font-weight-bold">Observaciones / Cuentas Bancarias</label>
                            <textarea class="form-control" name="observaciones" rows="3"></textarea>
                        </div>
                        <div class="col-md-12 text-right">
                            <a href="{{ route('proveedores.index') }}" class="btn btn-secondary mr-2">Cancelar</a>
                            <button type="submit" class="btn btn-primary px-4">Guardar Proveedor</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

<div id="nuevo_equipo" style="display: none;"><div class="loader"></div></div>

@section('scripts')
<script>
    function mostrar_loader() { $('#nuevo_equipo').show(); }
</script>
@endsection