<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the customer login form.
 * Laravel runs this before the controller method; if a rule fails, the user
 * is sent back with error messages and the method never runs.
 */
class LoginCustomerRequest extends FormRequest
{
    /**
     * Always true: who may access this is decided by route middleware and controller checks.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Both fields are required. Whether they are correct is checked in the controller.
     */
    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'password' => 'required|string',
        ];
    }
}
