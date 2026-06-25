@extends('layouts.panel')

@section('title', 'Editar Compra')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3>Editar Compra</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('purchases.update', $purchase) }}"
            method="POST">
            @csrf
            @method('PUT')
            @include('purchases.form')
            <button type="submit"
                    class="btn btn-warning">
                Actualizar
            </button>
            <a href="{{ route('purchases.index') }}"
            class="btn btn-secondary">
                Cancelar
            </a>
        </form>
    </div>
</div>

@endsection
