@extends('layouts.panel')

@section('title', 'Nueva Receta')

@section('content')

<div class="card shadow">

    <div class="card-header">
        <h3>Nueva Receta</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('recipes.store') }}"
            method="POST">

            @csrf

            @include('recipes.form')

            <button type="submit"
                    class="btn btn-primary">
                Guardar
            </button>

            <a href="{{ route('recipes.index') }}"
            class="btn btn-secondary">
                Cancelar
            </a>

        </form>

    </div>

</div>

@endsection
