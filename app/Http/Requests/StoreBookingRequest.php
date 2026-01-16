<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Auth middleware handles this
    }

    public function rules(): array
    {
        return [
            'start_date' => 'required|date|after:today',
            'end_date' => 'required|date|after_or_equal:start_date',
        ];
    }
    
    public function messages(): array
    {
        return [
            'start_date.after' => 'Booking date must be in the future.',
            'end_date.after_or_equal' => 'End date cannot be before start date.'
        ];
    }
}
