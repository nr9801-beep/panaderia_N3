<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Receta</label>
            <select
                name="recipe_id"
                class="form-control">
                <option value="">
                    Seleccione una receta
                </option>
                @foreach($recipes as $recipe)
                    <option
                        value="{{ $recipe->id }}"
                        {{ old('recipe_id', $recipeIngredient->recipe_id ?? '') == $recipe->id ? 'selected' : '' }}>
                        {{ $recipe->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Ingrediente</label>
            <select
                name="ingredient_id"
                class="form-control">
                <option value="">
                    Seleccione un ingrediente
                </option>
                @foreach($ingredients as $ingredient)
                    <option
                        value="{{ $ingredient->id }}"
                        {{ old('ingredient_id', $recipeIngredient->ingredient_id ?? '') == $ingredient->id ? 'selected' : '' }}>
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
            <label>Cantidad requerida</label>
            <input
                type="number"
                step="0.01"
                min="0.01"
                name="quantity_required"
                class="form-control"
                value="{{ old('quantity_required', $recipeIngredient->quantity_required ?? '') }}">
        </div>
    </div>
</div>
