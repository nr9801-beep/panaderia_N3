<?php

namespace App\Http\Controllers;

use App\Http\Requests\IngredientRequest;
use Illuminate\Http\Request;
use App\Models\Ingredient;
use App\Models\Supplier;
use App\Models\UnitMeasure;

class IngredientController extends Controller
{
    public function index() {
        $ingredients = Ingredient::with('supplier','unitMeasure')->get();
        return view('Ingredients.index', compact('ingredients'));
    }

    public function create() {
        $ingredient = new Ingredient();
        $suppliers = Supplier::all();
        $unitMeasures = UnitMeasure::all();
        return view('ingredients.create', compact('ingredient','suppliers','unitMeasures'));
    }

    public function store(IngredientRequest $request) {
        Ingredient::create($request->validated());
        return redirect()->route('ingredients.index')->with('success','Ingredientes registrado exitosamente.');
    }

    public function show(string $id) {
        $ingredient = Ingredient::with('supplier','unitMeasure')->findOrFail($id);
        return view('ingredients.show', compact('ingredient'));
    }

    public function edit(string $id) {
        $ingredient = Ingredient::findOrFail( $id );
        $suppliers = Supplier::all();
        $unitMeasures = UnitMeasure::all();
        return view('ingredients.edit', compact('ingredient','suppliers','unitMeasures'));
    }

    public function update(IngredientRequest $request, string $id) {
        $ingredients = Ingredient::findOrFail( $id );
        $ingredients->update($request->validated());
        return redirect()->route('ingredients.index')->with('success','Ingredientes actualizado.');
    }

    public function destroy(string $id) {
        $ingredients = Ingredient::findOrFail($id);
        $ingredients->delete();
        return redirect()->route('ingredients.index')->with('success',' los ingrdientes se eliminado correctamente.');
    }
}
