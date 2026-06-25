@extends('layouts.panel')

@section('title', 'Nuevo Tipo de Usuario')

@section('content')

<div class="row">
    <div class=" col-md-12">
        <div class="card shadow">
            <div class="card-header">
                <h3 class="mb-0">Registrar tipo de usuario</h3>
            </div>
            <div class="card-header">
                <div class="card-boby">
                    <form action="{{ route('user-types.store') }}"
                        method="POST">

                        @csrf
                        @include('user_types.form')
                        <button
                        type="submit"
                        class="btn btn-primary"> Guardar </button>

                        <a
                            href="{{ route('user-types.index') }}"
                            class="btn btn-secondary"> Cancelar
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
