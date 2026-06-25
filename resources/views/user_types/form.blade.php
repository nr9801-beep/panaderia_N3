<div class="row">
    <div class="col-md-6">
        <div class="from-group">
            <label>Nombre</label>
            <input
                type="text"
                name="name"
                class="from-control @error('name') is-invalid @enderror"
                value="{{ old('name', $userType->name ?? '') }}"
                >
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
        </div>
    </div>
    <div class="row">
        <div class="from-group">
            <label>Descripcción</label>
            <textarea
            name="description"
            rows="2"
            class="from-control @error('description') is-invalid @enderror"
            value="{{ old('description', $userType->description ?? '') }}"
            ></textarea>
            @error('description')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>
