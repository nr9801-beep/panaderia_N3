@extends('layouts.panel')

@section('title', 'Detalle del proveedor')

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header border-0">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="mb-0">
                            Información del Proveedor
                        </h3>
                    </div>
                    <div class="col text-right">
                        <a href="{{ route('suppliers.index') }}"
                        class="btn btn-sm btn-primary"><i class="fas fa-arrow-left"
                        ></i>
                            Volver
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <strong>ID:</strong>
                        <p>{{ $supplier->id }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Nombre:</strong>
                        <p>{{ $supplier->name }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Contacto Personal:</strong>
                        <p>{{ $supplier->contact_person }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Teléfono:</strong>
                        <p>{{ $supplier->phone }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Correo Electronico:</strong>
                        <p>{{ $supplier->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Dirección</strong>
                        <p>{{ $supplier->address }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Estado:</strong>
                        <p>
                            @if($supplier->status == 'active')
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
                        <p>{{ $supplier->created_at }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
