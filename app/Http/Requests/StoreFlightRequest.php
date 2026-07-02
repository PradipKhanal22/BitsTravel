<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFlightRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'airline' => 'required|string|max:255',
            'flight_number' => 'nullable|string|max:20',
            'departure_city' => 'required|string|max:255',
            'arrival_city' => 'required|string|max:255',
            'departure_airport' => 'nullable|string|max:255',
            'arrival_airport' => 'nullable|string|max:255',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'duration_minutes' => 'required|integer|min:1',
            'baggage' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'class_type' => 'nullable|in:economy,business,first',
            'seats_available' => 'nullable|integer|min:0',
            'featured' => 'boolean',
            'status' => 'boolean',
        ];
    }
}
