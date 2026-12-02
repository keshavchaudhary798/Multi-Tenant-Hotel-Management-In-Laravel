<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $roomId = $this->route('room')->id;

        return [
            'room_number' => 'required|string|unique:rooms,room_number,' . $roomId,
            'room_type_id' => 'required|integer|exists:room_types,id',
            'status' => 'required|string|in:Available,Occupied,Dirty,Maintenance',
        ];
    }

    public function messages(): array
    {
        return [
            'room_number.unique' => 'This room number already exists.',
            'status.in' => 'Status must be one of: Available, Occupied, Dirty, or Maintenance.',
        ];
    }
}
