@extends('layouts.panel')

@section('title', 'Nuevo Ingrediente')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3>Nuevo Ingrediente</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('ingredients.store') }}"
            method="POST">
            @csrf
            @include('ingredients.form')
            <button type="submit"
                    class="btn btn-primary">
                Guardar
            </button>
            <a href="{{ route('ingredients.index') }}"
            class="btn btn-secondary">
                Cancelar
            </a>
        </form>
    </div>
</div>

@endsection
