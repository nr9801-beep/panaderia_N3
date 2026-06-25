@extends('layouts.panel')

@section('title', 'Unidades de Medida')

@section('content')

<div class="card shadow">
    <div class="card-header border-0">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="mb-0">
                    Unidades de Medida
                </h3>
            </div>
            <div class="col text-right">
                <a href="{{ route('unit-measures.create') }}"
                class="btn btn-primary btn-sm">
                    Nueva Unidad
                </a>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-items-center table-flush">
            <thead class="thead-light">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Abreviatura</th>
                    <th>Descripción</th>
                    <th width="180">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($unitMeasures as $unitMeasure)
                    <tr>
                        <td>{{ $unitMeasure->id }}</td>
                        <td>{{ $unitMeasure->name }}</td>
                        <td>{{ $unitMeasure->abbreviation }}</td>
                        <td>{{ $unitMeasure->description }}</td>
                        <td>
                            <a href="{{ route('unit-measures.show', $unitMeasure) }}"
                            class="btn btn-info btn-sm">
                                Ver
                            </a>
                            <a href="{{ route('unit-measures.edit', $unitMeasure) }}"
                            class="btn btn-warning btn-sm">
                                Editar
                            </a>
                            <form action="{{ route('unit-measures.destroy', $unitMeasure) }}"
                                method="POST"
                                style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Desea eliminar este registro?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            No existen registros.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
