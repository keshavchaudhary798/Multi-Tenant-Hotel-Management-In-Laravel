<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoomTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'base_price' => 'required|numeric|min:0.01|max:999999.99|regex:/^\d+(\.\d{1,2})?$/',
            'capacity' => 'required|integer|min:1|max:999',
        ];
    }

    public function messages(): array
    {
        return [
            'base_price.regex' => 'Price must have maximum 2 decimal places.',
            'base_price.min' => 'Price must be greater than zero.',
            'capacity.min' => 'Capacity must be at least 1.',
        ];
    }
}
