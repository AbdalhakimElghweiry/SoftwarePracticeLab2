<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates adding an item to the cart.
 * Laravel runs this before the controller method; if a rule fails, the user
 * is sent back with error messages and the method never runs.
 */
class AddToCartRequest extends FormRequest
{
    /**
     * Always true: who may access this is decided by route middleware and controller checks.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * The item must exist. The quantity is optional, from 1 to 99.
     */
    public function rules(): array
    {
        return [
            'item_id' => 'required|integer|exists:menu_items,id',
            'qty' => 'sometimes|integer|min:1|max:99',
        ];
    }
}
