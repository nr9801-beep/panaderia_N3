@extends('layouts.panel')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3>Editar Ingrediente de Receta</h3>
    </div>
    <div class="card-body">
        <form
            action="{{ route('recipe-ingredients.update', $recipeIngredients) }}"
            method="POST">
            @csrf
            @method('PUT')
            @include('recipe_ingredients.form')
            <button
                type="submit"
                class="btn btn-warning">
                Actualizar
            </button>
        </form>
    </div>
</div>

@endsection
