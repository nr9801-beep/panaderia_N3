<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRecipeRequest;
use App\Http\Requests\UpdateRecipeRequest;
use Illuminate\Http\Request;
use App\Models\Recipe;
class RecipeController extends Controller
{
    public function index() {
        $recipes = Recipe::all();
        return view('recipes.index', compact('recipes'));
    }

    public function create() {
        $recipe = new Recipe();
        return view('recipes.create', compact('recipe'));
    }

    public function store(StoreRecipeRequest $request) {
        Recipe::create($request->validated());
        return redirect()->route('recipes.index')->with('success',' La receta se a registrado exitosamente.');
    }

    public function show(string $id) {
        $recipe = Recipe::findOrFail($id);
        return view('recipes.show', compact('recipe'));
    }

    public function edit(string $id) {
        $recipe = Recipe::findOrFail($id);
        return view('recipes.edit', compact('recipe'));
    }

    public function update(UpdateRecipeRequest $request, string $id) {
        $recipe = Recipe::findOrFail($id);
        $recipe->update($request->validated());
        return redirect()->route('recipes.index')->with('success','La receta se actualizado.');
    }

    public function destroy(string $id) {
        $recipe = Recipe::findOrFail($id);
        $recipe->delete();
        return redirect()->route('recipes.index')->with('success','la receta eliminado correctamente.');
    }
}
