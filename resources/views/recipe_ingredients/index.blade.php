@extends('layouts.panel')

@section('title', 'Ingredientes por Receta')

@section('content')

<div class="card shadow">
    <div class="card-header border-0">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="mb-0">
                    Ingredientes por Receta
                </h3>
            </div>
            <div class="col text-right">
                <a href="{{ route('recipe-ingredients.create') }}"
                class="btn btn-primary btn-sm">
                    Nuevo Registro
                </a>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-items-center table-flush">
            <thead class="thead-light">
                <tr>
                    <th>ID</th>
                    <th>Receta</th>
                    <th>Ingrediente</th>
                    <th>Cantidad Requerida</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recipeIngredients as $recipeIngredient)
                    <tr>
                        <td>
                            {{ $recipeIngredient->id }}
                        </td>
                        <td>
                            {{ $recipeIngredient->recipe->name }}
                        </td>
                        <td>
                            {{ $recipeIngredient->ingredient->name }}
                        </td>
                        <td>
                            {{ $recipeIngredient->quantity_required }}
                        </td>
                        <td>
                            <a href="{{ route('recipe-ingredients.show', $recipeIngredient) }}"
                            class="btn btn-info btn-sm">
                                Ver
                            </a>
                            <a href="{{ route('recipe-ingredients.edit', $recipeIngredient) }}"
                            class="btn btn-warning btn-sm">
                                Editar
                            </a>
                            <form action="{{ route('recipe-ingredients.destroy', $recipeIngredient) }}"
                                method="POST"
                                style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Eliminar registro?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5"
                            class="text-center">
                            No existen registros.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
