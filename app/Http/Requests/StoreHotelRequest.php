<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHotelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'stars' => 'required|integer|min:1|max:5',
            'destination_id' => 'required|exists:destinations,id',
            'featured_image' => 'nullable|image|max:2048',
            'gallery.*' => 'nullable|image|max:2048',
            'amenities' => 'nullable|array',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'price_from' => 'nullable|numeric|min:0',
            'featured' => 'boolean',
            'status' => 'boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ];
    }
}
