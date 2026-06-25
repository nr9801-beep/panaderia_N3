@extends('layouts.panel')

@section('title', 'Compras')

@section('content')

<div class="card shadow">
    <div class="card-header border-0">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="mb-0">
                    Compras
                </h3>
            </div>
            <div class="col text-right">
                <a href="{{ route('purchases.create') }}"
                class="btn btn-primary btn-sm">
                    Nueva Compra
                </a>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-items-center table-flush">
            <thead class="thead-light">
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Proveedor</th>
                    <th>Empleado</th>
                    <th>Factura</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th width="180" >Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchases as $purchase)
                    <tr>
                        <td>{{ $purchase->id }}</td>
                        <td>{{ $purchase->purchase_date }}</td>
                        <td>{{ $purchase->supplier->name }}</td>
                        <td>
                            {{ $purchase->employee->first_name }}
                            {{ $purchase->employee->last_name }}
                        </td>
                        <td>{{ $purchase->invoice_number }}</td>
                        <td>C$ {{ $purchase->total_amount }}</td>
                        <td>
                            @if($purchase->status == 'pending')
                                <span class="badge badge-warning">
                                    Pendiente
                                </span>
                            @elseif($purchase->status == 'completed')
                                <span class="badge badge-success">
                                    Completada
                                </span>
                            @else
                                <span class="badge badge-danger">
                                    Cancelada
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('purchases.show', $purchase) }}"
                            class="btn btn-info btn-sm">
                                Ver
                            </a>
                            <a href="{{ route('purchases.edit', $purchase) }}"
                            class="btn btn-warning btn-sm">
                                Editar
                            </a>
                            <form action="{{ route('purchases.destroy', $purchase) }}"
                                method="POST"
                                style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Eliminar compra?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            No existen compras registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
