
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Compra</label>
            <select name="purchase_id"
                    class="form-control">
                <option value="">
                    Seleccione una compra
                </option>
                @foreach($purchases as $purchase)
                    <option value="{{ $purchase->id }}"
                        {{ old('purchase_id', $purchaseDetail->purchase_id ?? '') == $purchase->id ? 'selected' : '' }}>
                        Compra #{{ $purchase->id }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Ingrediente</label>
            <select name="ingredient_id"
                    class="form-control">
                <option value="">
                    Seleccione un ingrediente
                </option>
                @foreach($ingredients as $ingredient)
                    <option value="{{ $ingredient->id }}"
                        {{ old('ingredient_id', $purchaseDetail->ingredient_id ?? '') == $ingredient->id ? 'selected' : '' }}>
                        {{ $ingredient->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Cantidad</label>
            <input type="number"
                step="0.01"
                min="0.01"
                name="quantity"
                class="form-control"
                value="{{ old('quantity', $purchaseDetail->quantity ?? '') }}">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Precio Unitario</label>
            <input type="number"
                step="0.01"
                min="0.01"
                name="unit_price"
                class="form-control"
                value="{{ old('unit_price', $purchaseDetail->unit_price ?? '') }}">
        </div>
    </div>
</div>
