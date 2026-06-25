@extends('layouts.panel')

@section('title','Receta')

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
                            Lista de Recetas
                        </h3>
                    </div>
                    <div class="col text-right">
                        <a href="{{ route('recipes.create') }}"
                        class="btn btn-sm btn-primary">
                            Nueva Receta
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
                            <th>Tiempo de Preparción</th>
                            <th>Instruccones</th>
                            <th>Estado</th>
                            <th width="180">
                                Acciones
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recipes as $recipe )
                            <tr>
                                <td>
                                    {{ $recipe->id }}
                                </td>
                                <td>
                                    {{ $recipe->name }}
                                </td>
                                <td>
                                    {{ $recipe->description }}
                                </td>
                                <td>
                                    {{ $recipe->preparation_time }} minutos
                                </td>
                                <td>
                                    {{ $recipe->instructions }}
                                </td>
                                <td>
                                    @if($recipe->status == 'active')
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
                                    <a href="{{ route('recipes.show', $recipe) }}"
                                    class="btn btn-info btn-sm">
                                        Ver
                                    </a>
                                    <a href="{{ route('recipes.edit', $recipe) }}"
                                    class="btn btn-warning btn-sm">
                                        Editar
                                    </a>
                                    <form
                                        action="{{ route('recipes.destroy', $recipe) }}"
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
