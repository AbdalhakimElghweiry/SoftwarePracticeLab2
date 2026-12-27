<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates creating a menu item.
 * Laravel runs this before the controller method; if a rule fails, the user
 * is sent back with error messages and the method never runs.
 */
class StoreMenuItemRequest extends FormRequest
{
    /**
     * Always true: who may access this is decided by route middleware and controller checks.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Name up to 20 characters, price a whole number of 1 or more, and an existing section.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:20',
            'price' => 'required|integer|min:1',
            'section_id' => 'required|integer|exists:sections,id',
        ];
    }
}
