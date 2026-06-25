<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Nombre</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name', $recipe->name ?? '') }}"
                >
                @error('name')
                    <small class="tex-danger">{{ $message }}</small>
                @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Tiempo de Preparación (minutos)</label>
            <input
                type="number"
                name="preparation_time"
                class="form-control"
                value="{{ old('preparation_time', $recipe->preparation_time ?? '') }}"
                >
                @error('preparation_time')
                    <small class="tex-danger">{{ $message }}</small>
                @enderror
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>Descripción</label>
            <textarea
                name="description"
                rows="2"
                class="form-control"
                ></textarea>{{ old('description', $recipe->description ?? '') }}
                </textarea>
                {{-- @error('description')
                    <small class="tex-danger">{{ $message }}</small>
                @enderror --}}
        </div>
    </div>

    {{-- si da error es por que falta la migracion y modelos --}}
    <div class="col-md-12">
        <div class="form-group">
            <label>instrucciones</label>
            <textarea
                name="instructions"
                rows="4"
                class="form-control">
            {{ old('instructions', $recipe->instructions ?? '') }}
        </textarea>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>Estado</label>
                <select
                    name="status"
                    class="form-control @error('status') is-invalid @enderror"
                    >
                    <option value="">Seleccione</option>
                    <option value="active" {{ old('status', $recipe->status) == 'active' ? 'selected' : ''  }}
                        >Activo</option>
                    <option value="inactive" {{ old('status', $recipe->status) == 'inactive' ? 'selected' : ''  }}
                        >Inactivo</option>
                </select>
            @error('status')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>
