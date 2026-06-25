@extends('layouts.panel')

@section('title', 'Editar Ingrediente')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3>Editar Productos</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('products.update', $product) }}"
            method="POST">
            @csrf
            @method('PUT')
            @include('products.form')
            <button type="submit"
                    class="btn btn-warning">
                Actualizar
            </button>
            <a href="{{ route('products.index') }}"
            class="btn btn-secondary">
                Cancelar
            </a>
        </form>
    </div>
</div>
@endsection
