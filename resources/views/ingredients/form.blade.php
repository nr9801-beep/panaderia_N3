<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Nombre</label>
            <input type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $ingredient->name ?? '') }}">
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Proveedor</label>
            <select name="supplier_id"
                    class="form-control @error('supplier_id') is-invalid @enderror">
                <option value="">Seleccione un proveedor</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}"
                        {{ old('supplier_id', $ingredient->supplier_id ?? '') == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
            @error('supplier_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Unidad de Medida</label>
            <select name="unit_measure_id"
                    class="form-control @error('unit_measure_id') is-invalid @enderror">
                <option value="">Seleccione una unidad</option>
                @foreach($unitMeasures as $unitMeasure)
                    <option value="{{ $unitMeasure->id }}"
                        {{ old('unit_measure_id', $ingredient->unit_measure_id ?? '') == $unitMeasure->id ? 'selected' : '' }}>
                        {{ $unitMeasure->name }}
                    </option>
                @endforeach
            </select>
            @error('unit_measure_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Costo Unitario</label>
            <input type="number"
                step="0.01"
                name="unit_cost"
                class="form-control"
                value="{{ old('unit_cost', $ingredient->unit_cost ?? '') }}">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Stock Actual</label>
            <input type="number"
                step="0.01"
                name="stock_quantity"
                class="form-control"
                value="{{ old('stock_quantity', $ingredient->stock_quantity ?? '') }}">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Stock Mínimo</label>
            <input type="number"
                step="0.01"
                name="minimum_stock"
                class="form-control"
                value="{{ old('minimum_stock', $ingredient->minimum_stock ?? '') }}">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Fecha Última Compra</label>
            <input type="date"
                name="last_purchase_date"
                class="form-control"
                value="{{ old('last_purchase_date', $ingredient->last_purchase_date ?? '') }}">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Estado</label>
            <select name="status" class="form-control">
                <option value="active"
                    {{ old('status', $ingredient->status ?? '') == 'active' ? 'selected' : '' }}>
                    Activo
                </option>
                <option value="inactive"
                    {{ old('status', $ingredient->status ?? '') == 'inactive' ? 'selected' : '' }}>
                    Inactivo
                </option>
            </select>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label>Descripción</label>
            <textarea name="description"
                    rows="3"
                    class="form-control">{{ old('description', $ingredient->description ?? '') }}</textarea>
        </div>
    </div>

</div>
