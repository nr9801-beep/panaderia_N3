<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email'=> 'required|email|max:255|unique:users,email',
            'password'=> 'required|string|min:8|confirmed',
            'profile_image'=> 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'employee_id'=> 'required|exists:employees,id',
            'user_type_id'=> 'required|exists:user_types,id',
            'status'=> 'required|in:active, inactive',
        ];
    }
}
