@extends('layouts.panel')

@section('title','Proveedor')

@section('content')

<div class="row">
    <div class="col">
        @if (session('succeess'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button"
                    class="button"
                    data-dismiss="alert">
                <span>&times;</span>
                </button>
        </div>
        @endif
        <div class="card show">
            <div class="card-header border-0">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="mb-0">
                            Lista de Proveedores
                        </h3>
                    </div>
                    <div class="col text-right">
                        <a href="{{ route('suppliers.create') }}"
                        class="btn btn-sm btn-primary">
                            Nuevo Proveedor
                        </a>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table align-items-center table-flush">
                    <thead class="thead-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Contacto Personal</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Dirección</th>
                            <th>Estado</th>
                            <th width="180">
                                Acciones
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($suppliers as $supplier )
                            <tr>
                                <td>
                                    {{ $supplier->id }}
                                </td>
                                <td>
                                    {{ $supplier->name }}
                                </td>
                                <td>
                                    {{ $supplier->contact_person }}
                                </td>
                                <td>
                                    {{ $supplier->phone }}
                                </td>
                                <td>
                                    {{ $supplier->email }}
                                </td>
                                <td>
                                    {{ $supplier->address }}
                                </td>
                                <td>
                                    @if($supplier->status == 'active')
                                        <span class="badge badge-success">
                                            Activo
                                        </span>
                                    @else
                                        <span class="badge badge-danger">
                                            Inactivo
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('suppliers.show', $supplier) }}"
                                    class="btn btn-info btn-sm">
                                        Ver
                                    </a>
                                    <a href="{{ route('suppliers.edit', $suppliers) }}"
                                    class="btn btn-warning btn-sm">
                                        Editar
                                    </a>
                                    <form
                                        action="{{ route('suppliers.destroy', $supplier) }}"
                                        method="POST"
                                        style="display:inline-block"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('¿Desea eliminar este proveedor?')"
                                        >
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    No hay Proveedores registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
