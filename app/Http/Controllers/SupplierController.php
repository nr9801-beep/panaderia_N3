<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index() {
        $suppliers = Supplier::all();
        return view('suppliers.index', compact('suppliers'));
    }

    public function create() {
        $suppliers = new Supplier();
        return view('suppliers.create', compact('suppliers'));
    }

    public function store(StoreSupplierRequest $request) {
        Supplier::create($request->validated());
        return redirect()->route('suppliers.index')->with('success','Proveedor registrado exitosamente.');
    }

    public function show(string $id) {
        $supplier = Supplier::findOrFail($id);
        return view('suppliers.show', compact('supplier'));
    }

    public function edit(string $id) {
        $suppliers = Supplier::findOrFail($id);
        return view('suppliers.edit', compact('suppliers'));
    }

    public function update(UpdateSupplierRequest $request, string $id) {
        $supplier = Supplier::findOrFail($id);
        $supplier->update($request->validated());
        return redirect()->route('suppliers.index')->with('success','Supplier actualizado.');
    }

    public function destroy(string $id) {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success','Supplier eliminado correctamente.');
    }
}
