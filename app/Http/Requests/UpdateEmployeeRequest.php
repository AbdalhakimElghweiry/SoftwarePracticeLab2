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
            'name' => 'sometimes|required|string|max:255',
            'role' => 'sometimes|required|string|in:admin,operation',
            'email' => ['sometimes', 'email', 'max:255',
                Rule::unique('employees', 'email')->ignore($this->route('employee'))],
            'password' => 'nullable|string|min:8',
        ];
    }
}
