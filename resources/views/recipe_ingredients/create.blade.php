@extends('layouts.panel')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3>Agregar Ingrediente a Receta</h3>
    </div>
    <div class="card-body">
        <form
            action="{{ route('recipe-ingredients.store') }}"
            method="POST">
            @csrf
            @include('recipe_ingredients.form')
            <button
                type="submit"
                class="btn btn-primary">
                Guardar
            </button>
        </form>
    </div>
</div>

@endsection
