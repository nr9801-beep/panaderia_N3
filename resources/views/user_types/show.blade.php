@extends('layouts.panel')

@section('title', 'Detalle de Tipo de Usuario')

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header border-0">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="mb-0">
                            Información de Tipo de Usuario
                        </h3>
                    </div>
                    <div class="col text-right">
                        <a href="{{ route('user-types.index') }}"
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
                        <p>{{ $userType->id }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Nombre:</strong>
                        <p>{{ $userType->name }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <strong>Descripcción:</strong>
                        <p>{{ $userType->description }}</p>
                    </div>
                </div>
                <div class="row">

                    <div class="col-md-6">
                        <strong>Creado:</strong>
                        <p>{{ $userType->create_at}}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Actualizado:</strong>
                        <p>{{ $userType->updated_at }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
