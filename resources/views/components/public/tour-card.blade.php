@props(['image', 'title', 'location', 'price', 'rating' => '4.8', 'reviews' => '124', 'duration' => '5 Days', 'href' => '#'])

<a href="{{ $href }}" class="card group overflow-hidden">
    {{-- Image --}}
    <div class="relative h-56 overflow-hidden">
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
                From ${{ $price }}
            </span>
        </div>
        
        {{-- Duration Badge --}}
        <div class="absolute top-4 right-4">
            <span class="bg-white/90 backdrop-blur-sm text-dark text-sm font-medium px-3 py-1 rounded-lg">
                {{ $duration }}
            </span>
        </div>
        
        {{-- Location --}}
        <div class="absolute bottom-4 left-4 flex items-center gap-2">
            <svg class="w-4 h-4 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
            </svg>
            <span class="text-white text-sm font-medium">{{ $location }}</span>
        </div>
    </div>

    {{-- Content --}}
    <div class="p-5">
        <h3 class="text-lg font-bold text-dark group-hover:text-primary transition-colors mb-2">
            {{ $title }}
        </h3>
        
        {{-- Rating --}}
        <div class="flex items-center gap-2 mb-4">
            <div class="flex items-center gap-1">
                <svg class="w-4 h-4 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                <span class="text-sm font-semibold text-dark">{{ $rating }}</span>
            </div>
            <span class="text-sm text-dark-400">({{ $reviews }} reviews)</span>
        </div>

        {{-- CTA --}}
        <div class="flex items-center justify-between">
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
