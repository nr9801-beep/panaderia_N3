@extends('layouts.panel')

@section('title', 'Nuevo Ingrediente')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3>Nuevo Producto</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('products.store') }}"
            method="POST">
            @csrf
            @include('products.form')
            <button type="submit"
                    class="btn btn-primary">
                Guardar
            </button>
            <a href="{{ route('products.index') }}"
            class="btn btn-secondary">
                Cancelar
            </a>
        </form>
    </div>
</div>

@endsection
