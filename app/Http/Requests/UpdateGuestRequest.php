<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGuestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $guestId = $this->route('guest')->id;

        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:guests,email,' . $guestId,
            'phone' => 'nullable|string|max:20|regex:/^[0-9\-\+\(\)\s]+$/',
            'id_card_type' => 'nullable|string|in:passport,national_id,drivers_license,other',
            'id_card_number' => 'nullable|string|unique:guests,id_card_number,' . $guestId,
            'id_proof' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_vip' => 'boolean',
            'is_blacklisted' => 'boolean',
            'preferences' => 'nullable|string|max:500'
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'A guest with this email already exists.',
            'id_card_number.unique' => 'A guest with this ID number already exists.',
            'phone.regex' => 'Please enter a valid phone number.',
            'id_proof.mimes' => 'ID proof must be a JPEG, PNG, JPG, or GIF image.',
        ];
    }
}
