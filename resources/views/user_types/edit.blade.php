@extends('layouts.panel')

@section('title','Editar Tipo de Usuario')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header">
                <h3 class="mb-0">Editar Tipo de Usuario</h3>
            </div>
            <div class="card-header">
                <form
                    action="{{ route('user-types.update', $userType) }}"
                    method="POST"
                >
                @csrf
                @method('PUT')
                @include('user_types.form')

                <button
                type="submit"
                class="btn btn-warning">Actualizar</button>
                <a href="{{ route('user-types.index') }}"
                class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
