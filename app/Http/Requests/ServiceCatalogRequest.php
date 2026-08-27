<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceCatalogRequest extends FormRequest
{
    public function authorize(): bool
    {
        // True karena sudah dilindungi middleware auth:sanctum di route
        return true;
    }

    public function rules(): array
    {
        return [
            'title'          => 'required|string|max:255',
            'category'       => 'required|string|max:100',
            'description'    => 'required|string',
            'starting_price' => 'nullable|integer|min:0',
            'is_active'      => 'boolean',
        ];
    }
}