@extends('layouts.panel')

@section('title', 'Detalle del Ingrediente')

@section('content')

<div class="col-md-12">
    <div class="card shadow">
        <div class="card-header">
            <div class="row">
                <div class="col">
                    <h3>Información de los Productos</h3>
                </div>
                <div class="col text-right">
                    <a href="{{ route('products.index') }}"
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
                    <p><strong>ID:</strong> {{ $product->id }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Nombre:</strong> {{ $product->name }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Tipo de Producto:</strong> {{ $product->type_product}}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Receta:</strong> {{ $product->recipe->name }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Unidad de Medida:</strong> {{ $product->unitMeasure->name }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Precio:</strong> C${{ $product->selling_price }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Descripción:</strong> {{ $product->description }}</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <p>
                        <strong>Estado:</strong>
                        @if($product->status == 'active')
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
                <div class="col-md-6">
                        <strong>Registrado:</strong>
                        <p>{{ $product->created_at }}</p>
                    </div>
            </div>
        </div>
    </div>
</div>

@endsection
