@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium text-dark mb-1']) }}>
    {{ $value ?? $slot }}
</label>