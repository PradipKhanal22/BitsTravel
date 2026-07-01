@props(['image', 'title', 'duration', 'price', 'originalPrice' => null, 'includes' => [], 'href' => '#'])

<a href="{{ $href }}" class="card group overflow-hidden">
    {{-- Image --}}
    <div class="relative h-52 overflow-hidden">
        <img 
            src="{{ $image }}" 
            alt="{{ $title }}" 
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
            loading="lazy"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-dark/60 via-transparent to-transparent"></div>
        
        {{-- Price Badge --}}
        <div class="absolute top-4 left-4">
            <span class="bg-secondary text-dark text-sm font-bold px-3 py-1 rounded-lg">
                ${{ $price }}
            </span>
        </div>
        
        @if($originalPrice)
            <div class="absolute top-4 right-4">
                <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-lg">
                    Save ${{ $originalPrice - $price }}
                </span>
            </div>
        @endif
    </div>

    {{-- Content --}}
    <div class="p-5">
        <h3 class="text-lg font-bold text-dark group-hover:text-primary transition-colors mb-2">
            {{ $title }}
        </h3>
        
        <div class="flex items-center gap-2 text-sm text-dark-500 mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            {{ $duration }}
        </div>

        {{-- Includes --}}
        @if(count($includes) > 0)
            <div class="flex flex-wrap gap-2 mb-4">
                @foreach($includes as $include)
                    <span class="inline-flex items-center gap-1 text-xs text-dark-500 bg-gray-50 px-2 py-1 rounded-lg">
                        <svg class="w-3 h-3 text-tertiary" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>
                        {{ $include }}
                    </span>
                @endforeach
            </div>
        @endif

        {{-- CTA --}}
        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
            <span class="text-sm text-dark-500">Per person</span>
            <span class="text-sm font-semibold text-primary group-hover:text-secondary transition-colors flex items-center gap-1">
                View Details
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </span>
        </div>
    </div>
</a>
