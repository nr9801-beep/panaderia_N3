<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseDetailRequest;
use App\Models\PurchaseDetails;
use App\Models\Purchase;
use App\Models\Ingredient;

class PurchaseDetailController extends Controller
{
    public function index()
    {
        $purchaseDetails = PurchaseDetails::with([
            'purchase',
            'ingredient'
        ])->get();

        return view(
            'purchase_details.index',
            compact('purchaseDetails')
        );
    }

    public function create()
    {
        $purchaseDetail = new PurchaseDetails();

        $purchases = Purchase::all();

        $ingredients = Ingredient::all();

        return view(
            'purchase_details.create',
            compact(
                'purchaseDetail',
                'purchases',
                'ingredients'
            )
        );
    }

    public function store(PurchaseDetailRequest $request)
    {
        $data = $request->validated();

        $data['subtotal'] =
            $data['quantity'] *
            $data['unit_price'];

        PurchaseDetails::create($data);

        return redirect()
            ->route('purchase-details.index')
            ->with(
                'success',
                'Detalle de compra registrado exitosamente.'
            );
    }

    public function show(string $id)
    {
        $purchaseDetail = PurchaseDetails::with([
            'purchase',
            'ingredient'
        ])->findOrFail($id);

        return view(
            'purchase_details.show',
            compact('purchaseDetail')
        );
    }

    public function edit(string $id)
    {
        $purchaseDetail = PurchaseDetails::findOrFail($id);

        $purchases = Purchase::all();

        $ingredients = Ingredient::all();

        return view(
            'purchase_details.edit',
            compact(
                'purchaseDetail',
                'purchases',
                'ingredients'
            )
        );
    }

    public function update(
        PurchaseDetailRequest $request,
        string $id
    ) {
        $purchaseDetail = PurchaseDetails::findOrFail($id);

        $data = $request->validated();

        $data['subtotal'] =
            $data['quantity'] *
            $data['unit_price'];

        $purchaseDetail->update($data);

        return redirect()
            ->route('purchase-details.index')
            ->with(
                'success',
                'Detalle de compra actualizado.'
            );
    }

    public function destroy(string $id)
    {
        $purchaseDetail = PurchaseDetails::findOrFail($id);

        $purchaseDetail->delete();

        return redirect()
            ->route('purchase-details.index')
            ->with(
                'success',
                'Detalle de compra eliminado correctamente.'
            );
    }
}

// namespace App\Http\Controllers;

// use App\Http\Requests\PurchaseDetailRequest;
// use Illuminate\Http\Request;
// use App\Models\PurchaseDetails;
// use App\Models\Purchase;
// use App\Models\Ingredient;
// class PurchaseDetailController extends Controller
// {
//     public function index() {
//         $purchaseDetails = PurchaseDetails::with('purchase','ingredient')->get();
//         return view('purchase_details.index', compact('purchaseDetails'));
//     }

//     public function create() {
//         $purchaseDetails = new PurchaseDetails();
//         $purchases = Purchase::all();
//         $ingredients = Ingredient::all();
//         return view('purchase_details.create', compact('purchaseDetails','purchases','ingredients'));
//     }

//     public function store(PurchaseDetailRequest $request) {

//         $data = $request->validated();

//         $data['subtotal'] =
//         $data['quantity'] *
//         $data['unit_price'];

//         PurchaseDetails::create($data);
//         return redirect()->route('purchase-details.index')->with('success','el detalle de compra se a registrado exitosamente.');
//     }

//     public function show(string $id) {
//         $purchaseDetail = PurchaseDetails::with('purchaseDetail','purchase')->findOrFail($id);
//         return view('purchase_details.show', compact('purchaseDetail'));
//     }

//     public function edit(string $id) {
//         $purchaseDetail = PurchaseDetails::findOrFail( $id );
//         $purchases = Purchase::all();
//         $ingredients = Ingredient::all();
//         return view('purchase_details.edit', compact('purchaseDetail','purchases','ingredients'));
//     }

//     public function update(PurchaseDetailRequest $request, PurchaseDetails $purchaseDetail) {
//         //$purchaseDetail = PurchaseDetails::findOrFail( $id );
//         $data = $request->validated();

//         $data['subtotal'] =
//         $data['quantity'] *
//         $data['unit_price'];

//         $purchaseDetail->update($data);
//         return redirect()->route('purchase-details.index')->with('success','los detalles de compras actualizado.');
//     }

//     public function destroy(string $id) {
//         $purchaseDetail = Purchase::findOrFail($id);
//         $purchaseDetail->delete();
//         return redirect()->route('purchase-details.index')->with('success',' detalles de compras se eliminaron correctamente.');
//     }
// }
