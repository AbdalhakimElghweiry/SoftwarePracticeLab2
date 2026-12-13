<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:20',
            'price' => 'sometimes|required|integer|min:1',
            'section_id' => 'sometimes|required|integer|exists:sections,id',
        ];
    }
}
