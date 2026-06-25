<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Fecha de Compra</label>
            <input type="date"
                name="purchase_date"
                class="form-control"
                value="{{ old('purchase_date', $purchase->purchase_date ?? '') }}">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Número de Factura</label>
            <input type="text"
                name="invoice_number"
                class="form-control"
                value="{{ old('invoice_number', $purchase->invoice_number ?? '') }}">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Proveedor</label>
            <select name="supplier_id"
                    class="form-control">
                <option value="">
                    Seleccione un proveedor
                </option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}"
                        {{ old('supplier_id', $purchase->supplier_id ?? '') == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Empleado</label>
            <select name="employee_id"
                    class="form-control">
                <option value="">
                    Seleccione un empleado
                </option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}"
                        {{ old('employee_id', $purchase->employee_id ?? '') == $employee->id ? 'selected' : '' }}>
                        {{ $employee->first_name }}
                        {{ $employee->last_name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Total</label>
            <input type="number"
                step="0.01"
                name="total_amount"
                class="form-control"
                value="{{ old('total_amount', $purchase->total_amount ?? '') }}">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Estado</label>
            <select name="status"
                    class="form-control">
                <option value="pending"
                    {{ old('status', $purchase->status ?? '') == 'pending' ? 'selected' : '' }}>
                    Pendiente
                </option>
                <option value="completed"
                    {{ old('status', $purchase->status ?? '') == 'completed' ? 'selected' : '' }}>
                    Completada
                </option>
                <option value="cancelled"
                    {{ old('status', $purchase->status ?? '') == 'cancelled' ? 'selected' : '' }}>
                    Cancelada
                </option>
            </select>
        </div>
    </div>
</div>
