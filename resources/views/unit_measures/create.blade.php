@extends('layouts.panel')

@section('title', 'Nueva Unidad de Medida')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3>Nueva Unidad de Medida</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('unit-measures.store') }}"
            method="POST">
            @csrf
            @include('unit_measures.form')
            <button type="submit"
                    class="btn btn-primary">
                Guardar
            </button>
            <a href="{{ route('unit-measures.index') }}"
            class="btn btn-secondary">
                Cancelar
            </a>
        </form>
    </div>
</div>

@endsection
