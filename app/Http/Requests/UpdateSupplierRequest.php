<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:50',

            'contact_person' => 'required|string|max:30',
            'phone' => 'required|string|max:15',
            'email' => [
                'required','email','max:100',
                Rule::unique('suppliers')->ignore($this->supplier),
            ],
            'address' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ];
    }
}
