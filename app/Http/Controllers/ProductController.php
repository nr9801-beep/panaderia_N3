<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\UnitMeasure;
class ProductController extends Controller
{
    public function index() {
        $products = Product::with('recipe','unitMeasure')->get();
        return view('products.index', compact('products'));
    }

    public function create() {
        $product = new Product();
        $recipes = Recipe::all();
        $unitMeasures = UnitMeasure::all();
        return view('products.create', compact('product','recipes','unitMeasures'));
    }

    public function store(StoreProductRequest $request) {
        Product::create($request->validated());
        return redirect()->route('products.index')->with('success','los productos se a registrado exitosamente.');
    }

    public function show(string $id) {
        $product = Product::with('recipe','unitMeasure')->findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function edit(string $id) {
        $product = Product::findOrFail( $id );
        $recipes = Recipe::all();
        $unitMeasures = UnitMeasure::all();
        return view('products.edit', compact('product','recipes','unitMeasures'));
    }

    public function update(UpdateProductRequest $request, string $id) {
        $product = Product::findOrFail( $id );
        $product->update($request->validated());
        return redirect()->route('products.index')->with('success','productos actualizado.');
    }

    public function destroy(string $id) {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')->with('success',' los productos se eliminado correctamente.');
    }
}
