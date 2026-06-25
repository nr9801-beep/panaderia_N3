
@extends('layouts.panel')

@section('title', 'Tipo de Usuario')

@section('content')

<div class="row">
    <div class="col">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button type="button"
                        class="close"
                        data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif
        <div class="card shadow">

            <div class="card-header border-0">

                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="mb-0">
                            Tipo de Usuario
                        </h3>
                    </div>

                    <div class="col text-right">
                        <a href="{{ route('user-types.create') }}"
                        class="btn btn-sm btn-primary">
                            Nuevo Tipo de Usuario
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
                            <th>Descripción</th>
                            <th width="180">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($userTypes as $userType)
                            <tr>
                                <td>
                                    {{ $userType->id }}
                                </td>
                                <td>
                                    {{ $userType->name }}
                                </td>
                                <td>
                                    {{ $userType->description }}
                                </td>

                                <td>
                                    <a href="{{ route('user-types.show', $userType) }}"
                                    class="btn btn-info btn-sm">
                                        Ver
                                    </a>
                                    <a href="{{ route('user-types.edit', $userType) }}"
                                    class="btn btn-warning btn-sm">
                                        Editar
                                    </a>
                                    <form
                                        action="{{ route('user-types.destroy', $userType) }}"
                                        method="POST"
                                        style="display:inline-block"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('¿Desea eliminar a este tipo de usuario?')"
                                        >
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">
                                    No hay usuarios registrados.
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
