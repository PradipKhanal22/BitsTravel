<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCountryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'iso_code' => 'nullable|string|max:10',
            'phone_code' => 'nullable|string|max:10',
            'currency' => 'nullable|string|max:10',
            'flag' => 'nullable|string|max:255',
            'status' => 'boolean',
        ];
    }
}
