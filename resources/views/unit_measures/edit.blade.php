@extends('layouts.panel')

@section('title', 'Editar Unidad de Medida')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3>Editar Unidad de Medida</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('unit-measures.update', $unitMeasure) }}"
            method="POST">
            @csrf
            @method('PUT')
            @include('unit_measures.form')
            <button type="submit"
                    class="btn btn-warning">
                Actualizar
            </button>
            <a href="{{ route('unit-measures.index') }}"
            class="btn btn-secondary">
                Cancelar
            </a>
        </form>
    </div>
</div>

@endsection
