@props(['variant' => 'primary', 'size' => 'sm'])

@php
    $variants = [
        'primary' => 'bg-primary-50 text-primary',
        'secondary' => 'bg-secondary-50 text-secondary-700',
        'tertiary' => 'bg-tertiary-50 text-tertiary-700',
        'success' => 'bg-green-50 text-green-700',
        'warning' => 'bg-yellow-50 text-yellow-700',
        'danger' => 'bg-red-50 text-red-700',
        'info' => 'bg-blue-50 text-blue-700',
        'gray' => 'bg-gray-100 text-gray-700',
    ];
    
    $sizes = [
        'xs' => 'px-2 py-0.5 text-xs',
        'sm' => 'px-3 py-1 text-xs',
        'md' => 'px-4 py-1.5 text-sm',
    ];
    
    $classes = 'inline-flex items-center font-semibold rounded-full ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['sm']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
