@extends('layouts.panel')

@section('title', 'Detalle de Compra')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <div class="row">
            <div class="col">
                <h3>Información del Detalle de Compra</h3>
            </div>
            <div class="col text-right">
                <a href="{{ route('purchase-details.index') }}"
                class="btn btn-primary btn-sm">
                    Volver
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <p>
            <strong>ID:</strong>
            {{ $purchaseDetail->id }}
        </p>
        <p>
            <strong>Compra:</strong>
            #{{ $purchaseDetail->purchase->id }}
        </p>
        <p>
            <strong>Ingrediente:</strong>
            {{ $purchaseDetail->ingredient->name }}
        </p>
        <p>
            <strong>Cantidad:</strong>
            {{ $purchaseDetail->quantity }}
        </p>
        <p>
            <strong>Precio Unitario:</strong>
            C$ {{ number_format($purchaseDetail->unit_price,2) }}
        </p>
        <p>
            <strong>Subtotal:</strong>
            C$ {{ number_format($purchaseDetail->subtotal,2) }}
        </p>
    </div>
</div>
@endsection
