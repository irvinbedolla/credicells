@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-header">
            <h3 class="page__heading">Administración de Locales / Sucursales</h3>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                </div>
                            @endif
                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                </div>
                            @endif

                            @can('crear-locales')
                                <a class="btn btn-warning font-weight-bold mb-3" href="{{ route('locales.create') }}" onclick="mostrar_loader();"> 
                                    + Nueva Sucursal
                                </a>
                            @endcan
                            <div class="table-responsive">
                                <table class="table table-striped" style="width:100%">
                                    <thead style="background-color: #0b5fa5;">
                                        <th style="color: #fff;">ID</th>
                                        <th style="color: #fff;">Nombre de la Sucursal</th>
                                        <th style="color: #fff;">Dirección</th>
                                        <th style="color: #fff;">Teléfono de Contacto</th>
                                        <th style="color: #fff; width: 180px;">Acciones</th>
                                    </thead>
                                    <tbody>
                                        @foreach($locales as $local)
                                            <tr>
                                                <td class="align-middle font-weight-bold">{{ $local->id }}</td>
                                                <td class="align-middle text-dark font-weight-600">{{ $local->nombre }}</td>
                                                <td class="align-middle text-muted small">{{ $local->direccion ?? 'Sin dirección registrada' }}</td>
                                                <td class="align-middle">{{ $local->telefono ?? 'N/A' }}</td>
                                                <td class="align-middle">
                                                    <div class="d-flex align-items-center gap-1">
                                                        @can('editar-locales')
                                                        <a class="btn btn-info text-white mr-1" href="{{ route('locales.edit', $local->id) }}" onclick="mostrar_loader();">
                                                            Editar
                                                        </a>
                                                        @endcan
                                                        @can('borrar-locales')
                                                            <form method="POST" action="{{ route('locales.destroy', $local->id) }}" class="m-0 p-0">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="btn btn-danger" type="submit" onclick="return confirm('¿Estás seguro de eliminar esta sucursal?');">
                                                                    Eliminar
                                                                </button>
                                                            </form>
                                                        @endcan
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="pagination justify-content-end mt-3">
                                {{ $locales->links('pagination::bootstrap-4') }}
                            </div>                      
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div id="menu_carga" style="display: none;">
        <div class="loader"></div>
    </div>
@endsection

@section('scripts')
    <script>
        function mostrar_loader() {
            $('#menu_carga').show();
        }
    </script>
@endsection