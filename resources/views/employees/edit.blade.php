@extends('layouts.panel')

@section('title', 'Editar Empleado')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header">
                <h3 class="mb-0">Editar Empleado</h3>
            </div>
            <div class="card-body">
                <form
                    action="{{ route('employees.update', $employee) }}"
                    method="POST"
                >
                    @csrf
                    @method('PUT')
                    @include('employees.form')
                    <button
                        type="submit"
                        class="btn btn-warning"
                    >
                        Actualizar
                    </button>
                    <a
                        href="{{ route('employees.index') }}"
                        class="btn btn-secondary"
                    >
                        Cancelar
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
