<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUnitMeasureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:50',
                Rule::unique('unit_measures')->ignore($this->unit_measure),
            ],
            'abbreviation' => ['required','string','max:10',
                Rule::unique('unit_measures')->ignore($this->unit_measure),
            ],

            'description' => 'nullable|string',
        ];
    }
}
