<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'phone' => 'nullable|string|max:15',
            'email' => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('employees')->ignore($this->employee),
            ],
            'position' => 'required|string|max:100',
            'hire_date' => 'required|date',
            'carnet' => [
                'required',
                'string',
                'max:20',
                Rule::unique('employees')->ignore($this->employee),
            ],

            'status' => 'required|in:active,inactive',
        ];
    }
}
