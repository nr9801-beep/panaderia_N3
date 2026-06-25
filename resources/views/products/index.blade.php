@extends('layouts.panel')

@section('title', 'Ingredientes')

@section('content')

<div class="col">
@if (session('succeess'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button"
                    class="button"
                    data-dismiss="alert">
                <span>&times;</span>
                </button>
        </div>
        @endif
    <div class="card show">
    <div class="card-header border-0">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="mb-0">
                    Productos
                </h3>
            </div>
            <div class="col text-right">
                <a href="{{ route('products.create') }}"
                class="btn btn-primary btn-sm">
                    Nuevo Producto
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
                    <th>Tipo</th>
                    <th>Receta</th>
                    <th>Unidad</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th width="180">
                        Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->type_product }}</td>
                        <td>{{ $product->recipe->name }}</td>
                        <td>{{ $product->unitMeasure->name }}</td>
                        <td>C${{ $product->selling_price }}</td>
                        <td>
                            @if($product->status == 'active')
                                <span class="badge badge-success">
                                    Activo
                                </span>
                            @else
                                <span class="badge badge-danger">
                                    Inactivo
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('products.show', $product) }}"
                            class="btn btn-info btn-sm">
                                Ver
                            </a>
                            <a href="{{ route('products.edit', $product) }}"
                            class="btn btn-warning btn-sm">
                                Editar
                            </a>
                            <form action="{{ route('products.destroy', $product) }}"
                                method="POST"
                                style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Eliminar Producto?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            No existen productos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>


@endsection
