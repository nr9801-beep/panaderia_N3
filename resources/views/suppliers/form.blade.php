<div class="row">
    <div class="col-md-6">
        <div class="from-group">
            <label>Nombre</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name', $suppliers->name ?? '') }}"
            >
            @error('first_name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Contacto Personal</label>
            <input
                type="text"
                name="contact_person"
                class="form-control "
                value="{{ old('contact_person', $suppliers->contact_person ?? '') }}"
            >
            @error('contact_person')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Teléfono</label>
            <input
                type="text"
                name="phone"
                class="form-control "
                value="{{ old('phone', $suppliers->phone ?? '') }}"
            >
            @error('phone')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Correo Electronico</label>
            <input
                type="email"
                name="email"
                class="form-control @error('email') is-invalid
                    @enderror "
                value="{{ old('email', $suppliers->email ?? '') }}"
            >
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label>Dirección</label>
                <textarea
                    name="address"
                    rows="3"
                    class="form-control @error('address') is-invalid
                    @enderror"
                    value="{{ old('address', $suppliers->address ?? '') }}"
                ></textarea>
                @error('address')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>
    </div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Estado</label>
                <select
                    name="status"
                    class="form-control @error('status') is-invalid @enderror"
                    >
                    <option value="">Seleccione</option>
                    <option value="active" {{ old('status', $suppliers->status) == 'active' ? 'selected' : ''  }}
                        >Activo</option>

                    <option value="inactive" {{ old('status', $suppliers->status) == 'inactive' ? 'selected' : ''  }}
                        >Inactivo</option>
                </select>
            @error('status')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>
