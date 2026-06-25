<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRecipeRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'=> 'required|string|max:50',
            'description'=> 'nullable|string|max:255',
            'preparation_time'=> 'required|integer|min:1',
            'instructions'=> 'required|string',
            'status' => 'required|in:active,inactive',
        ];
    }
}
