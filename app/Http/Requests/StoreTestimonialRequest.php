<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'review' => 'required|string|max:2000',
            'rating' => 'required|integer|min:1|max:5',
            'featured' => 'boolean',
            'status' => 'boolean',
        ];
    }
}
