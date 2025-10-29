<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HallReservationRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ];
    }
}
