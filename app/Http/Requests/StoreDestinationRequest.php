<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDestinationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('highlights') && is_string($this->input('highlights'))) {
            $highlights = collect(preg_split('/\r\n|\r|\n/', $this->input('highlights')))
                ->map(fn ($highlight) => trim($highlight))
                ->filter()
                ->values()
                ->all();

            $this->merge([
                'highlights' => $highlights ?: null,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'country_id' => 'required|exists:countries,id',
            'city_id' => 'nullable|exists:cities,id',
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'gallery.*' => 'nullable|image|max:2048',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'highlights' => 'nullable|array',
            'highlights.*' => 'nullable|string|max:255',
            'weather' => 'nullable|string|max:255',
            'best_time' => 'nullable|string|max:255',
            'map_embed' => 'nullable|string',
            'featured' => 'boolean',
            'status' => 'boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
        ];
    }
}
