@props(['avatar' => '', 'name', 'location', 'rating' => 5, 'text'])

@php
    $initials = '';
    if (!empty($name)) {
        $parts = explode(' ', trim($name));
        $initials = strtoupper(mb_substr($parts[0], 0, 1));
        if (count($parts) > 1) {
            $initials .= strtoupper(mb_substr(end($parts), 0, 1));
        }
    }
@endphp

<div class="bg-white rounded-2xl p-6 shadow-soft border border-gray-100">
    {{-- Quote Icon --}}
    <div class="mb-4">
        <svg class="w-10 h-10 text-secondary/30" fill="currentColor" viewBox="0 0 24 24">
            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
        </svg>
    </div>

    {{-- Rating --}}
    <div class="flex items-center gap-1 mb-4">
        @for($i = 0; $i < $rating; $i++)
            <svg class="w-5 h-5 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
            </svg>
        @endfor
    </div>

    {{-- Text --}}
    <p class="text-dark-600 mb-6 leading-relaxed">
        "{{ $text }}"
    </p>

    {{-- Author --}}
    <div class="flex items-center gap-4">
        @if(!empty($avatar))
            <img 
                src="{{ $avatar }}" 
                alt="{{ $name }}" 
                class="w-12 h-12 rounded-full object-cover"
                loading="lazy"
            >
        @else
            <div class="w-12 h-12 rounded-full bg-secondary/10 flex items-center justify-center">
                <span class="text-secondary font-bold text-sm">{{ $initials }}</span>
            </div>
        @endif
        <div>
            <h4 class="font-semibold text-dark">{{ $name }}</h4>
            <p class="text-sm text-dark-400">{{ $location }}</p>
        </div>
    </div>
</div>
