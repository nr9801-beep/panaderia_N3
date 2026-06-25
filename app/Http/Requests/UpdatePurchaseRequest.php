<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePurchaseRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'purchase_date' => 'required|date',
            'total_amount'=> 'required|numeric|min:0',
            'invoice_number'=> 'nullable|string|max:50',
            'status'=> 'required|in:pending,completed,cancelled',

            'supplier_id'=> 'required|exists:suppliers,id',
            'employee_id'=> 'required|exists:employees,id',
        ];
    }
}
