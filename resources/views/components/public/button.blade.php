@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'type' => 'button', 'block' => false, 'icon' => false])

@php
    $baseClasses = 'inline-flex items-center justify-center font-semibold rounded-xl transition-all duration-300 hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0';
    
    $variants = [
        'primary' => 'bg-primary text-white hover:bg-primary-700',
        'secondary' => 'bg-secondary text-dark hover:bg-secondary-600',
        'tertiary' => 'bg-tertiary text-white hover:bg-tertiary-700',
        'outline' => 'border-2 border-primary text-primary hover:bg-primary hover:text-white',
        'outline-white' => 'border-2 border-white text-white hover:bg-white hover:text-primary',
        'white' => 'bg-white text-primary hover:bg-gray-50',
        'ghost' => 'text-dark hover:bg-gray-100',
        'danger' => 'bg-red-500 text-white hover:bg-red-600',
    ];
    
    $sizes = [
        'sm' => 'px-4 py-2 text-sm',
        'md' => 'px-6 py-3 text-sm',
        'lg' => 'px-8 py-4 text-base',
    ];
    
    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
    
    if($block) {
        $classes .= ' w-full';
    }
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
