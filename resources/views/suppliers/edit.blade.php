@extends('layouts.panel')

@section('title','Editar Proveedor')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header">
                <h3 class="mb-0">Editar Proveedor</h3>
            </div>
            <div class="card-body">
                <form
                    action="{{ route('suppliers.update', $suppliers) }}"
                    method="POST"
                    >
                    @csrf
                    @method('PUT')
                    @include('suppliers.form')
                    <button
                        type="submit"
                        class="btn btn-warning"
                        >
                        Actualizar
                    </button>
                    <a
                        href="{{ route('suppliers.index') }}"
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
