
@extends('layouts.panel')

@section('title', 'Detalle del Empleado')

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header border-0">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="mb-0">
                            Información del Empleado
                        </h3>
                    </div>
                    <div class="col text-right">
                        <a href="{{ route('employees.index') }}"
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
                        <p>{{ $employee->id }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Nombre:</strong>
                        <p>{{ $employee->first_name }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Apellido:</strong>
                        <p>{{ $employee->last_name }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Teléfono:</strong>
                        <p>{{ $employee->phone }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Correo:</strong>
                        <p>{{ $employee->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Cargo:</strong>
                        <p>{{ $employee->position }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Fecha de Contratación:</strong>
                        <p>{{ $employee->hire_date }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Carnet:</strong>
                        <p>{{ $employee->carnet }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Estado:</strong>
                        <p>
                            @if($employee->status == 'active')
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
                        <p>{{ $employee->created_at }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
