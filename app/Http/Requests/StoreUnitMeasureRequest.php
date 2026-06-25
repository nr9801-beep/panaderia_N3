<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUnitMeasureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:50|unique:unit_measures,name',
            'abbreviation' => 'required|string|max:10|unique:unit_measures,abbreviation',
            'description' => 'nullable|string',
        ];
    }
}
