<?php

namespace App\Http\Controllers;

use App\Http\Requests\InventaryMovementRequest;
use Illuminate\Http\Request;
use App\Models\InventaryMovement;
use App\Models\Employee;
use App\Models\Ingredient;
class InventaryMovementController extends Controller
{
        public function index() {
        $inventoryMovements = InventaryMovement::with('employee,ingredient')->get();
        return view('inventary_movements.index', compact('inventoryMovements'));
    }

    public function create() {
        $inventoryMovements = new InventaryMovement();
        $employees = Employee::all();
        $ingredients = Ingredient::all();
        return view('inventary_movements.create', compact('inventoryMovements','employees','ingredients'));
    }

    public function store(InventaryMovementRequest $request) {
        InventaryMovement::create($request->validated());
        return redirect()->route('inventary-movements.index')->with('success','movimiento registrado exitosamente.');
    }

    public function show(string $id) {
        $inventoryMovement = InventaryMovement::with('employee,ingredient')->findOrFail($id);
        return view('inventary_movements.show', compact('inventoryMovement'));
    }

    public function edit(string $id) {
        $inventoryMovements =  InventaryMovement::findOrFail( $id );
        $employees = Employee::all();
        $ingredients = Ingredient::all();
        return view('inventary_movements.edit', compact('inventoryMovements','employees','ingredients'));
    }

    public function update(InventaryMovementRequest $request, string $id) {
        $inventoryMovement = InventaryMovement::findOrFail( $id );
        $inventoryMovement->update($request->validated());
        return redirect()->route('inventary-movements.index')->with('success','movimineto actualizado correctamente.');
    }

    public function destroy(string $id) {
        $inventoryMovement = InventaryMovement::findOrFail($id);
        $inventoryMovement->delete();
        return redirect()->route('inventary-movements.index')->with('success',' movimiento se eliminado correctamente.');
    }
}
