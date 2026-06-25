<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseDetailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'quantity' => 'required|numeric|min:0.01',

            'unit_price' => 'required|numeric|min:0.01',

            // 'subtotal' => 'required|numeric|min:0',

            'purchase_id' => 'required|exists:purchases,id',

            'ingredient_id' => 'required|exists:ingredients,id',
        ];
    }
}
