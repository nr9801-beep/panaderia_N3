@extends('layouts.panel')

@section('title', 'Detalle Unidad de Medida')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <div class="row">
            <div class="col">
                <h3>Información de la Unidad de Medida</h3>
            </div>
            <div class="col text-right">
                <a href="{{ route('unit-measures.index') }}"
                class="btn btn-primary btn-sm">
                    Volver
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <p>
            <strong>ID:</strong>
            {{ $unitMeasure->id }}
        </p>
        <p>
            <strong>Nombre:</strong>
            {{ $unitMeasure->name }}
        </p>
        <p>
            <strong>Abreviatura:</strong>
            {{ $unitMeasure->abbreviation }}
        </p>
        <p>
            <strong>Descripción:</strong>
            {{ $unitMeasure->description }}
        </p>
    </div>
</div>

@endsection
