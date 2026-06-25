@extends('layouts.panel')

@section('title', 'Nueva Compra')

@section('content')
<div class="card shadow">
    <div class="card-header">
        <h3>Nueva Compra</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('purchases.store') }}"
            method="POST">
            @csrf
            @include('purchases.form')
            <button type="submit"
                    class="btn btn-primary">
                Guardar
            </button>
            <a href="{{ route('purchases.index') }}"
            class="btn btn-secondary">
                Cancelar
            </a>
        </form>
    </div>
</div>

@endsection
