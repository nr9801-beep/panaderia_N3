<div class="row">

    <div class="col-md-6">
        <div class="form-group">
            <label>Nombre</label>
            <input
                type="text"
                name="first_name"
                class="form-control @error('first_name') is-invalid @enderror"
                value="{{ old('first_name', $employee->first_name ?? '') }}"
            >
            @error('first_name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Apellido</label>
            <input
                type="text"
                name="last_name"
                class="form-control @error('last_name') is-invalid @enderror"
                value="{{ old('last_name', $employee->last_name ?? '') }}"
            >
            @error('last_name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Teléfono</label>
            <input
                type="text"
                name="phone"
                class="form-control @error('phone') is-invalid @enderror"
                value="{{ old('phone', $employee->phone ?? '') }}"
            >
            @error('phone')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Correo Electrónico</label>
            <input
                type="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $employee->email ?? '') }}"
            >
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Cargo</label>
            <input
                type="text"
                name="position"
                class="form-control @error('position') is-invalid @enderror"
                value="{{ old('position', $employee->position ?? '') }}"
            >
            @error('position')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Fecha de Contratación</label>
            <input
                type="date"
                name="hire_date"
                class="form-control @error('hire_date') is-invalid @enderror"
                value="{{ old('hire_date', $employee->hire_date ?? '') }}"
            >
            @error('hire_date')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Carnet</label>
            <input
                type="text"
                name="carnet"
                class="form-control @error('carnet') is-invalid @enderror"
                value="{{ old('carnet', $employee->carnet ?? '') }}"
            >
            @error('carnet')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Estado</label>
            <select
                name="status"
                class="form-control @error('status') is-invalid @enderror"
            >
                <option value="">Seleccione</option>
                <option value="active"
                    {{ old('status', $employee->status ?? '') == 'active' ? 'selected' : '' }}>
                    Activo
                </option>
                <option value="inactive"
                    {{ old('status', $employee->status ?? '') == 'inactive' ? 'selected' : '' }}>
                    Inactivo
                </option>
            </select>
            @error('status')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>
