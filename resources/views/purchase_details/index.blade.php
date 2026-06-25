@extends('layouts.panel')

@section('title', 'Detalles de Compras')

@section('content')

<div class="card shadow">
    <div class="card-header border-0">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="mb-0">
                    Detalles de Compras
                </h3>
            </div>
            <div class="col text-right">
                <a href="{{ route('purchase-details.create') }}"
                class="btn btn-primary btn-sm">
                    Nuevo Detalle
                </a>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-items-center table-flush">
            <thead class="thead-light">
                <tr>
                    <th>ID</th>
                    <th>Compra</th>
                    <th>Ingrediente</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Subtotal</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchaseDetails as $purchaseDetail)
                    <tr>
                        <td>
                            {{ $purchaseDetail->id }}
                        </td>
                        <td>
                            Compra #{{ $purchaseDetail->purchase->id }}
                        </td>
                        <td>
                            {{ $purchaseDetail->ingredient->name }}
                        </td>
                        <td>
                            {{ $purchaseDetail->quantity }}
                        </td>
                        <td>
                            C$ {{ number_format($purchaseDetail->unit_price,2) }}
                        </td>
                        <td>
                            C$ {{ number_format($purchaseDetail->subtotal,2) }}
                        </td>
                        <td>
                            <a href="{{ route('purchase-details.show', $purchaseDetail) }}"
                            class="btn btn-info btn-sm">
                                Ver
                            </a>
                            <a href="{{ route('purchase-details.edit', $purchaseDetail) }}"
                            class="btn btn-warning btn-sm">
                                Editar
                            </a>
                            <form action="{{ route('purchase-details.destroy', $purchaseDetail) }}"
                                method="POST"
                                style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Eliminar detalle?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7"
                            class="text-center">
                            No existen detalles registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
