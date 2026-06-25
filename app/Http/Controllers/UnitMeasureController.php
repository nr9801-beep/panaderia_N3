<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUnitMeasureRequest;
use App\Http\Requests\UpdateUnitMeasureRequest;
use Illuminate\Http\Request;
use App\Models\UnitMeasure;

class UnitMeasureController extends Controller
{
    public function index() {
        $unitMeasures = UnitMeasure::all();
        return view('unit_measures.index', compact('unitMeasures'));
    }

    public function create() {
        $unitMeasure = new UnitMeasure();
        return view('unit_measures.create', compact('unitMeasure'));
    }

    public function store(StoreUnitMeasureRequest $request) {
        UnitMeasure::create($request->validated());
        return redirect()->route('unit-measures.index')->with('success',' La unidad de medida se registrado exitosamente.');
    }

    public function show(string $id) {
        $unitMeasure = UnitMeasure::findOrFail($id);
        return view('unit_measures.show', compact('unitMeasure'));
    }

    public function edit(string $id) {
        $unitMeasure = UnitMeasure::findOrFail($id);
        return view('unit_measures.edit', compact('unitMeasure'));
    }

    public function update(UpdateUnitMeasureRequest $request, string $id) {
        $unitMeasure = UnitMeasure::findOrFail($id);
        $unitMeasure->update($request->validated());
        return redirect()->route('unit-measures.index')->with('success','unidad de medida actualizado.');
    }

    public function destroy(string $id) {
        $unitMeasure = UnitMeasure::findOrFail($id);
        $unitMeasure->delete();
        return redirect()->route('unit-measures.index')->with('success','unidad de media eliminado correctamente.');
    }
}
