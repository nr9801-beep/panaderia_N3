@extends('layouts.panel')

@section('title','Editar Proveedor')

@section('content')

        <div class="card shadow">
            <div class="card-header">
                <h3>Editar Receta</h3>
            </div>
            <div class="card-body">
                <form
                    action="{{ route('recipes.update', $recipe) }}"
                    method="POST"
                    >
                    @csrf
                    @method('PUT')
                    @include('recipes.form')
                    <button
                        type="submit"
                        class="btn btn-warning"
                        >
                        Actualizar
                    </button>
                    <a
                        href="{{ route('recipes.index') }}"
                        class="btn btn-secondary"
                        >
                        Cancelar
                    </a>
                </form>
            </div>
        </div>

@endsection
