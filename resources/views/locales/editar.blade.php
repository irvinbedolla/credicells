@extends('layouts.app_editar')

@section('content')
    <section class="section">
        <div class="section-header">
            <h3 class="page__heading">Editar Sucursal</h3>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h3 class="text-center mb-4">Modificar Datos del Local</h3>

                            @if ($errors->any())
                                <div class="alert alert-dark alert-dismissible fade show" role="alert">
                                    <strong>¡Revise los campos!</strong>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                </div>
                            @endif

                            <form action="{{ route('locales.update', $local->id) }}" method="POST" onsubmit="mostrar_loader();">
                                @csrf
                                @method('PATCH')
                                
                                <div class="form-group text-dark">
                                    <label for="nombre" class="font-weight-bold">Nombre del Local</label>
                                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $local->nombre) }}" required>
                                </div>

                                <div class="form-group text-dark">
                                    <label for="telefono" class="font-weight-bold">Teléfono / WhatsApp</label>
                                    <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $local->telefono) }}">
                                </div>

                                <div class="form-group text-dark">
                                    <label for="direccion" class="font-weight-bold">Dirección Completa</label>
                                    <textarea name="direccion" class="form-control" rows="3" style="resize:none;">{{ old('direccion', $local->direccion) }}</textarea>
                                </div>

                                <div class="text-right mt-4">
                                    <a href="{{ route('locales') }}" class="btn btn-secondary mr-2">Cancelar</a>
                                    <button type="submit" class="btn btn-primary px-4">Actualizar Local</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div id="menu_carga" style="display: none;"><div class="loader"></div></div>
@endsection

@section('scripts')
    <script> function mostrar_loader() { $('#menu_carga').show(); } </script>
@endsection