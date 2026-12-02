<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'guest_id' => 'required|integer|exists:guests,id',
            'room_id' => 'required|integer|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'total_price' => 'required|numeric|min:0.01|max:999999.99|regex:/^\d+(\.\d{1,2})?$/',
            'status' => 'required|string|in:Confirmed,Cancelled,Completed,Pending',
        ];
    }

    public function messages(): array
    {
        return [
            'total_price.regex' => 'Price must have maximum 2 decimal places.',
            'total_price.min' => 'Price must be greater than zero.',
            'check_out.after' => 'Check-out date must be after check-in date.',
        ];
    }
}
