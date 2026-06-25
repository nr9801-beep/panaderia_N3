<div class="row">

    <div class="col-md-6">
        <div class="form-group">

            <label>Nombre</label>

            <input
                type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $unitMeasure->name ?? '') }}"
            >

            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror

        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">

            <label>Abreviatura</label>

            <input
                type="text"
                name="abbreviation"
                class="form-control @error('abbreviation') is-invalid @enderror"
                value="{{ old('abbreviation', $unitMeasure->abbreviation ?? '') }}"
            >

            @error('abbreviation')
                <small class="text-danger">{{ $message }}</small>
            @enderror

        </div>
    </div>

</div>

<div class="row">

    <div class="col-md-12">
        <div class="form-group">

            <label>Descripción</label>

            <textarea
                name="description"
                rows="4"
                class="form-control @error('description') is-invalid @enderror"
            >{{ old('description', $unitMeasure->description ?? '') }}</textarea>

            @error('description')
                <small class="text-danger">{{ $message }}</small>
            @enderror

        </div>
    </div>

</div>
