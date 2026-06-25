<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateIngredientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:50',
            'description' => 'nullable|max:255',
            'stock_quantity' => 'required|numeric|min:0',
            'minimum_stock' => 'required|numeric|min:0',
            'last_purchase_date' => 'nullable|date',
            'unit_cost' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
            'supplier_id' => 'required|exists:suppliers,id',
            'unit_measure_id' => 'required|exists:unit_measures,id',
        ];
    }
}
