<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()->role, ['admin', 'superadmin']);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'price_per_day' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            // Brand, Year, License Plate typically static or strict update, but consistent with Controller logic:
            'year' => 'sometimes|integer|min:1900|max:' . (date('Y') + 1),
            'brand_id' => 'sometimes|exists:brands,id',
        ];
    }
}
