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
            'name' => 'required|string|max:255',
            'role' => 'required|string|in:admin,operation',
            'email' => 'required|email|max:255|unique:employees,email',
            'password' => 'required|string|min:8',
        ];
    }
}
