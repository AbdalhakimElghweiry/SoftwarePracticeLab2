<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates editing a section.
 * Laravel runs this before the controller method; if a rule fails, the user
 * is sent back with error messages and the method never runs.
 */
class UpdateSectionRequest extends FormRequest
{
    /**
     * Always true: who may access this is decided by route middleware and controller checks.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * "sometimes" = check the name only if it was sent.
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
        ];
    }
}
