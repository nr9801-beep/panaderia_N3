{{-- @extends('layouts.panel')

@section('title', 'Nuevo Proveedor')

@section('content')

        <div class="card shadow">
            <div class="card-header">
                <h3 class="mb-0">Registrar Proveedores</h3>
            </div>
            <div class="card-body">
                <form
            action="{{ route('suppliers.store') }}"
            method="POST"
        >

                @csrf
                @include('suppliers.form')
                <button
                    type="submit"
                    class="btn btn-primary"
                    >
                    Guardar
                </button>
                <a href="{{ route('suppliers.index') }}"
                class="btn btn-secondary"
                >Cancelar
                </a>
            </form>
            </div>
        </div>
@endsection --}}

@extends('layouts.panel')

@section('title', 'Nuevo Proveedor')

@section('content')

<div class="card shadow">

    <div class="card-header">
        <h3 class="mb-0">
            Registrar Proveedor
        </h3>
    </div>

    <div class="card-body">

        <form
            action="{{ route('suppliers.store') }}"
            method="POST"
        >

            @csrf

            @include('suppliers.form')

            <button
                type="submit"
                class="btn btn-primary"
            >
                Guardar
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

@endsection
