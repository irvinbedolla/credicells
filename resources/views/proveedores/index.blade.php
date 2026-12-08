@extends('layouts.app')

@section('content')
<section class="section">
    <div class="section-header">
        <h3 class="page__heading">Administración de Proveedores</h3>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        @can('crear-proveedores')
                            <a class="btn btn-warning font-weight-bold mb-3" href="{{ route('proveedores.create') }}"> 
                                + Nuevo Proveedor
                            </a>
                        @endcan
                        <div class="table-responsive">
                            <table id="tabla_proveedores" class="table table-striped w-100">
                                <thead style="background-color: #0b5fa5;">
                                    <th style="color: #fff;">Nombre / Razón Social</th>
                                    <th style="color: #fff;">Contacto</th>
                                    <th style="color: #fff;">Dirección</th>
                                    <th style="color: #fff;">Condiciones</th>
                                    <th style="color: #fff; width: 200px;">Acciones</th>
                                </thead>
                                <tbody class="text-dark">
                                    @foreach($proveedores as $p)
                                        <tr>
                                            <td class="align-middle">
                                                <span class="font-weight-bold text-uppercase">{{ $p->nombre }}</span>
                                                @if($p->rfc)<div class="small text-muted">RFC: {{ $p->rfc }}</div>@endif
                                            </td>
                                            <td class="align-middle small">
                                                <strong>Tel:</strong> {{ $p->telefono ?? 'N/A' }}<br>
                                                <strong>Email:</strong> {{ $p->email ?? 'N/A' }}
                                            </td>
                                            <td class="align-middle small">{{ $p->direccion ?? 'No registrada' }}</td>
                                            <td class="align-middle text-nowrap">
                                                @if($p->dias_credito > 0)
                                                    <span class="badge badge-info">Crédito: {{ $p->dias_credito }} días</span>
                                                @else
                                                    <span class="badge badge-success">Contado</span>
                                                @endif
                                            </td>
                                            <td class="align-middle">
                                                <div class="d-flex gap-1">
                                                @can('editar-proveedores')
                                                    <a class="btn btn-info btn-sm text-white mr-1" href="{{ route('proveedores.edit', $p->id) }}">
                                                        Editar
                                                    </a>
                                                @endcan
                                                @can('borrar-proveedor')
                                                    <form method="POST" action="{{ route('proveedores.destroy', $p->id) }}" class="m-0 p-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('¿Eliminar este proveedor?');">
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
                            {{ $proveedores->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection