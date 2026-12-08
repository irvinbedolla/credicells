@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">Gestión de Marcas de Celulares</h3>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert" data-bs-dismiss="alert">&times;</button>
                            </div>
                        @endif

                        @hasanyrole('Super Usuario')
                            <button type="button" class="btn btn-primary font-weight-bold mb-3" data-toggle="modal" data-target="#modalCrearMarca" data-bs-toggle="modal" data-bs-target="#modalCrearMarca">
                                + Agregar Nueva Marca
                            </button>
                        @endhasanyrole
                        <!-- 💡 TABLA DE MARCAS (SIN MODALES DENTRO) -->
                        <div class="table-responsive">
                            <table class="table table-striped" style="width:100%">
                                <thead style="background-color: #0b5fa5;">
                                    <th style="color: #fff;">Nombre de la Marca</th>
                                    <th style="color: #fff;" class="text-center">Acciones</th>
                                </thead>
                                <tbody>
                                    @foreach($marcas as $marca)
                                        <tr>
                                            <td class="align-middle font-weight-bold text-dark">{{ $marca->nombre }}</td>
                                            <td class="align-middle text-center">
                                                @can('editar-locales')
                                                    <button class="btn btn-sm btn-info text-white font-weight-bold" data-toggle="modal" data-target="#modalEditarMarca{{ $marca->id }}" data-bs-toggle="modal" data-bs-target="#modalEditarMarca{{ $marca->id }}">
                                                        <i class="fas fa-edit"></i> Editar
                                                    </button>
                                                @endcan
                                                @can('borrar-locales')
                                                    <form method="POST" action="{{ route('marcas.destroy', $marca->id) }}" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-danger font-weight-bold" type="submit" onclick="return confirm('¿Estás seguro de eliminar esta marca?');">
                                                            <i class="fas fa-trash-alt"></i> Eliminar
                                                        </button>
                                                    </form>
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="pagination justify-content-end mt-3">
                            {{ $marcas->links('pagination::bootstrap-4') }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 💡 MODAL CREAR MARCA (FUERA DE LA TABLA) -->
<div class="modal fade" id="modalCrearMarca" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold">Agregar Nueva Marca</h5>
                <button type="button" class="close text-white" data-dismiss="modal" data-bs-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('marcas.store') }}" method="POST">
                @csrf
                <div class="modal-body text-dark">
                    <div class="form-group">
                        <label class="font-weight-bold">Nombre de la Marca:</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej: SAMSUNG, APPLE, MOTOROLA..." required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">Guardar Marca</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 💡 MODALES EDITAR MARCA (RECORDERADOS FUERA DE LA TABLA) -->
@foreach($marcas as $marca)
    <div class="modal fade" id="modalEditarMarca{{ $marca->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title font-weight-bold">Editar Marca</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" data-bs-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('marcas.update', $marca->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body text-dark">
                        <div class="form-group">
                            <label class="font-weight-bold">Nombre de la Marca:</label>
                            <input type="text" name="nombre" class="form-control" value="{{ $marca->nombre }}" required>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-info font-weight-bold">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // 1. Mover todos los modales al <body> para evitar que queden atrapados en capas CSS
            $('.modal').appendTo("body");

            // 2. Evento Global de Bootstrap: Limpieza profunda al ocultar CUALQUIER modal
            $(document).on('hidden.bs.modal', '.modal', function () {
                $('.modal-backdrop').remove(); // Remueve el fondo gris
                $('body').removeClass('modal-open').css({
                    'overflow': 'auto',
                    'padding-right': '0px'
                });
            });

            // 3. Forzar cierre al dar clic en botones "Cancelar" o "X"
            $(document).on('click', '[data-dismiss="modal"], [data-bs-dismiss="modal"]', function (e) {
                e.preventDefault();
                var $modal = $(this).closest('.modal');
                $modal.modal('hide');
                
                // Limpieza de respaldo con ligero retraso
                setTimeout(function() {
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open').css({
                        'overflow': 'auto',
                        'padding-right': '0px'
                    });
                }, 10);
            });
        });
    </script>
@endsection