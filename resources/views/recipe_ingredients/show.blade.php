@extends('layouts.panel')

@section('title', 'Detalle de Ingrediente de Receta')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <div class="row">
            <div class="col">
                <h3>Detalle de Ingrediente de Receta</h3>
            </div>
            <div class="col text-right">
                <a href="{{ route('recipe-ingredients.index') }}"
                class="btn btn-primary btn-sm">
                    Volver
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <p>
            <strong>ID:</strong>
            {{ $recipeIngredient->id }}
        </p>
        <p>
            <strong>Receta:</strong>
            {{ $recipeIngredient->recipe->name }}
        </p>
        <p>
            <strong>Ingrediente:</strong>
            {{ $recipeIngredient->ingredient->name }}
        </p>
        <p>
            <strong>Cantidad requerida:</strong>
            {{ $recipeIngredient->quantity_required }}
        </p>
    </div>
</div>

@endsection
