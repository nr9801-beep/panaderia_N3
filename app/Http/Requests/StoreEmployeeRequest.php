<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class StoreEmployeeRequest extends FormRequest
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
            'email' => 'nullable|email|max:100|unique:employees,email',
            'position' => 'required|string|max:100',
            'hire_date' => 'required|date',
            'carnet' => 'required|string|max:20|unique:employees,carnet',
            'status' => 'required|in:active,inactive',
        ];
    }
    public function attributes(): array
    {
        return trans('attributes');
    }
}
