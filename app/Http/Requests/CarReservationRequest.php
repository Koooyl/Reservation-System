<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CarReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'resource_id' => 'required|exists:resources,id',
            'start_time' => 'required|date|after_or_equal:now',
            'end_time' => 'required|date|after:start_time',
            'purpose' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'passenger_count' => 'nullable|integer|min:0',
        ];
    }
}
