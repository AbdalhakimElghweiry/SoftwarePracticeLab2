<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates editing a menu item.
 * Laravel runs this before the controller method; if a rule fails, the user
 * is sent back with error messages and the method never runs.
 */
class UpdateMenuItemRequest extends FormRequest
{
    /**
     * Always true: who may access this is decided by route middleware and controller checks.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * "sometimes" = check a field only if it was sent. Same limits as when creating.
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:20',
            'price' => 'sometimes|required|integer|min:1',
            'section_id' => 'sometimes|required|integer|exists:sections,id',
        ];
    }
}
