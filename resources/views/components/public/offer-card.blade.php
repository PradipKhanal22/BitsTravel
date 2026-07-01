@props(['image', 'title', 'duration', 'price', 'originalPrice', 'discount', 'rating' => '4.8', 'href' => '#'])

<a href="{{ $href }}" class="card group overflow-hidden">
    {{-- Image --}}
    <div class="relative h-48 overflow-hidden">
        <img 
            src="{{ $image }}" 
            alt="{{ $title }}" 
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
            loading="lazy"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-dark/60 via-transparent to-transparent"></div>
        
        {{-- Discount Badge --}}
        @if($discount)
            <div class="absolute top-3 left-3">
                <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-lg">
                    Save {{ $discount }}%
                </span>
            </div>
        @endif
    </div>

    {{-- Content --}}
    <div class="p-4">
        <div class="flex items-center gap-2 mb-2">
            <div class="flex items-center gap-1">
                <svg class="w-3.5 h-3.5 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                <span class="text-xs font-semibold text-dark">{{ $rating }}</span>
            </div>
            <span class="text-xs text-dark-400">{{ $duration }}</span>
        </div>
        
        <h3 class="text-base font-bold text-dark group-hover:text-primary transition-colors mb-2">
            {{ $title }}
        </h3>
        
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="text-lg font-bold text-primary">${{ $price }}</span>
                @if($originalPrice)
                    <span class="text-sm text-dark-400 line-through">${{ $originalPrice }}</span>
                @endif
            </div>
            <span class="text-xs font-semibold text-primary group-hover:text-secondary transition-colors">
                Book Now
            </span>
        </div>
    </div>
</a>
