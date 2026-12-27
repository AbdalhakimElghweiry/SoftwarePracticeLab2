<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates editing an employee.
 * Laravel runs this before the controller method; if a rule fails, the user
 * is sent back with error messages and the method never runs.
 */
class UpdateEmployeeRequest extends FormRequest
{
    /**
     * Always true: who may access this is decided by route middleware and controller checks.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * "sometimes" = check a field only if it was sent. The email check ignores this employee's own row. An empty password is allowed.
     */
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
