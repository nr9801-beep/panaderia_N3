@extends('layouts.panel')

@section('title', 'Detalle de Compra')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <div class="row">
            <div class="col">
                <h3>Información de la Compra</h3>
            </div>
            <div class="col text-right">
                <a href="{{ route('purchases.index') }}"
                class="btn btn-primary btn-sm">
                    Volver
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <p><strong>ID:</strong> {{ $purchase->id }}</p>
        <p><strong>Fecha:</strong> {{ $purchase->purchase_date }}</p>
        <p><strong>Proveedor:</strong> {{ $purchase->supplier->name }}</p>
        <p><strong>Empleado:</strong> {{ $purchase->employee->first_name }} {{ $purchase->employee->last_name }}</p>
        <p><strong>Factura:</strong> {{ $purchase->invoice_number ?? 'Sin factura' }}</p>
        <p><strong>Total:</strong> C$ {{ $purchase->total_amount }}</p>
        <p>
            <strong>Estado:</strong>
            @if($purchase->status == 'pending')
                <span class="badge badge-warning">Pendiente</span>
            @elseif($purchase->status == 'completed')
                <span class="badge badge-success">Completada</span>
            @else
                <span class="badge badge-danger">Cancelada</span>
            @endif
        </p>
    </div>
</div>

@endsection
