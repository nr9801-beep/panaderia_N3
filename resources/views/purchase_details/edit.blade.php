@extends('layouts.panel')

@section('title', 'Editar Detalle')

@section('content')

<div class="card shadow">

    <div class="card-header">
        <h3>Editar Detalle de Compra</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('purchase-details.update', $purchaseDetail) }}"
              method="POST">

            @csrf
            @method('PUT')

            @include('purchase_details.form')

            <button type="submit"
                    class="btn btn-warning">
                Actualizar
            </button>

            <a href="{{ route('purchase-details.index') }}"
               class="btn btn-secondary">
                Cancelar
            </a>

        </form>

    </div>

</div>

@endsection
