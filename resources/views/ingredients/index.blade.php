@extends('layouts.panel')

@section('title', 'Ingredientes')

@section('content')

<div class="card shadow">
    <div class="card-header border-0">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="mb-0">
                    Ingredientes
                </h3>
            </div>
            <div class="col text-right">
                <a href="{{ route('ingredients.create') }}"
                class="btn btn-primary btn-sm">
                    Nuevo Ingrediente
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
                    <th>Proveedor</th>
                    <th>Unidad</th>
                    <th>Stock</th>
                    <th>Costo</th>
                    <th>Estado</th>
                    <th width="180">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ingredients as $ingredient)
                    <tr>
                        <td>{{ $ingredient->id }}</td>
                        <td>{{ $ingredient->name }}</td>
                        <td>{{ $ingredient->supplier->name }}</td>
                        <td>{{ $ingredient->unitMeasure->name }}</td>
                        <td>{{ $ingredient->stock_quantity }}</td>
                        <td>{{ $ingredient->unit_cost }}</td>
                        <td>
                            @if($ingredient->status == 'active')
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
                            <a href="{{ route('ingredients.show', $ingredient) }}"
                            class="btn btn-info btn-sm">
                                Ver
                            </a>
                            <a href="{{ route('ingredients.edit', $ingredient) }}"
                            class="btn btn-warning btn-sm">
                                Editar
                            </a>
                            <form action="{{ route('ingredients.destroy', $ingredient) }}"
                                method="POST"
                                style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Eliminar ingrediente?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">
                            No existen ingredientes registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
