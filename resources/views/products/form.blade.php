<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Nombre</label>
            <input type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $product->name ?? '') }}">
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Tipo de Producto</label>
            <input type="text"
                name="type_product"
                class="form-control"
                value="{{ old('type_product', $product->type_product ?? '') }}">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Receta</label>
            <select name="recipe_id"
                    class="form-control @error('recipe_id') is-invalid @enderror">
                <option value="">Seleccione una recerta</option>
                @foreach($recipes as $recipe)
                    <option value="{{ $recipe->id }}"
                        {{ old('recipe_id', $product->recipe_id ?? '') == $recipe->id ? 'selected' : '' }}>
                        {{ $recipe->name }}
                    </option>
                @endforeach
            </select>
            @error('recipe_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Unidad de Medida</label>
            <select name="unit_measure_id"
                    class="form-control @error('unit_measure_id') is-invalid @enderror">
                <option value="">Seleccione una unidad de Medida</option>
                @foreach($unitMeasures as $unitMeasure)
                    <option value="{{ $unitMeasure->id }}"
                        {{ old('unit_measure_id', $product->unit_measure_id ?? '') == $unitMeasure->id ? 'selected' : '' }}>
                        {{ $unitMeasure->name }}
                    </option>
                @endforeach
            </select>
            @error('unit_measure_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Precio de Venta</label>
            <input type="number"
                step="0.01"
                name="selling_price"
                class="form-control"
                value="{{ old('selling_price', $product->selling_price ?? '') }}">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Estado</label>
            <select name="status" class="form-control">
                <option value="active"
                    {{ old('status', $product->status ?? '') == 'active' ? 'selected' : '' }}>
                    Activo
                </option>
                <option value="inactive"
                    {{ old('status', $product->status ?? '') == 'inactive' ? 'selected' : '' }}>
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
                    class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
        </div>
    </div>

</div>
