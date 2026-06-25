@extends('layouts.panel')

@section('title', 'Detalle de la Receta')

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header border-0">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="mb-0">
                            Información de la Receta
                        </h3>
                    </div>
                    <div class="col text-right">
                        <a href="{{ route('recipes.index') }}"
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
                        <p>{{ $recipe->id }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Nombre:</strong>
                        <p>{{ $recipe->name }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Descripción:</strong>
                        <p>{{ $recipe->description }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Tiempo de Preparción:</strong>
                        <p>{{ $recipe->preparation_time }} minutos</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Instruccones</strong>
                        <p>{{ $recipe->instructions }}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <strong>Estado:</strong>
                        <p>
                            @if($recipe->status == 'active')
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
                        <p>{{ $recipe->created_at }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
