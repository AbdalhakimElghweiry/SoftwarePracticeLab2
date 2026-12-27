<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates changing a cart quantity.
 * Laravel runs this before the controller method; if a rule fails, the user
 * is sent back with error messages and the method never runs.
 */
class UpdateCartItemRequest extends FormRequest
{
    /**
     * Always true: who may access this is decided by route middleware and controller checks.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * The new quantity must be from 1 to 99.
     */
    public function rules(): array
    {
        return [
            'qty' => 'required|integer|min:1|max:99',
        ];
    }
}
