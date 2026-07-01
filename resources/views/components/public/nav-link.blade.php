@props(['href' => '#', 'active' => false, 'light' => false])

<a 
    href="{{ $href }}" 
    class="text-sm font-medium transition-colors {{ $active ? 'text-secondary' : ($light ? 'text-white/90 hover:text-white' : 'text-dark-600 hover:text-primary') }}"
    {{ $attributes }}
>
    {{ $slot }}
</a>
