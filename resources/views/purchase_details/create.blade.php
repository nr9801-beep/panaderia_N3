@extends('layouts.panel')

@section('title', 'Nuevo Detalle de Compra')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3>Nuevo Detalle de Compra</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('purchase-details.store') }}"
            method="POST">
            @csrf
            @include('purchase_details.form')
            <button type="submit"
                    class="btn btn-primary">
                Guardar
            </button>
            <a href="{{ route('purchase-details.index') }}"
            class="btn btn-secondary">
                Cancelar
            </a>
        </form>
    </div>
</div>
@endsection
