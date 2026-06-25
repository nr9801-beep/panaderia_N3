@extends('layouts.panel')

@section('title', 'Detalle del Ingrediente')

@section('content')

<div class="col-md-12">
    <div class="card shadow">
        <div class="card-header">
            <div class="row">
                <div class="col">
                    <h3>Información del Ingrediente</h3>
                </div>
                <div class="col text-right">
                    <a href="{{ route('ingredients.index') }}"
                    class="btn btn-primary btn-sm"><i class="fas fa-arrow-left"
                        ></i>
                        Volver
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID:</strong> {{ $ingredient->id }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Nombre:</strong> {{ $ingredient->name }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Proveedor:</strong> {{ $ingredient->supplier->name }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Unidad:</strong> {{ $ingredient->unitMeasure->name }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Stock:</strong> {{ $ingredient->stock_quantity }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Stock Mínimo:</strong> {{ $ingredient->minimum_stock }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Costo Unitario:</strong> C$ {{ $ingredient->unit_cost }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Última Compra:</strong> {{ $ingredient->last_purchase_date }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Descripción:</strong> {{ $ingredient->description }}</p>
                </div>
            </div>
            <p>
                <strong>Estado:</strong>
                @if($ingredient->status == 'active')
                    <span class="badge badge-success">
                        Activo
                    </span>
                @else
                    <span class="badge badge-danger">
                        Inactivo
                    </span>
                @endif
            </p>
        </div>
    </div>
</div>

@endsection
