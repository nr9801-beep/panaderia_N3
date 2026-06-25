@extends('layouts.panel')

@section('title', 'Empleados')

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
                            Lista de Empleados
                        </h3>
                    </div>
                    <div class="col text-right">
                        <a href="{{ route('employees.create') }}"
                        class="btn btn-sm btn-primary">
                            Nuevo Empleado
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
                            <th>Apellido</th>
                            <th>Cargo</th>
                            <th>Correo</th>
                            <th>Estado</th>
                            <th width="180">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                            <tr>
                                <td>
                                    {{ $employee->id }}
                                </td>
                                <td>
                                    {{ $employee->first_name }}
                                </td>
                                <td>
                                    {{ $employee->last_name }}
                                </td>
                                <td>
                                    {{ $employee->position }}
                                </td>
                                <td>
                                    {{ $employee->email }}
                                </td>
                                <td>
                                    @if($employee->status == 'active')
                                        <span class="badge badge-success ">
                                            Activo
                                        </span>
                                    @else
                                        <span class="badge badge-danger">
                                            Inactivo
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('employees.show', $employee) }}"
                                    class="btn btn-info btn-sm">
                                        Ver
                                    </a>
                                    <a href="{{ route('employees.edit', $employee) }}"
                                    class="btn btn-warning btn-sm">
                                        Editar
                                    </a>
                                    <form
                                        action="{{ route('employees.destroy', $employee) }}"
                                        method="POST"
                                        style="display:inline-block"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('¿Desea eliminar este empleado?')"
                                        >
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    No hay empleados registrados.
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
