@props(['image', 'title', 'excerpt', 'date', 'category' => 'Travel Tips', 'author' => 'Admin', 'href' => '#'])

<a href="{{ $href }}" class="card group overflow-hidden">
    {{-- Image --}}
    <div class="relative h-52 overflow-hidden">
        <img 
            src="{{ $image }}" 
            alt="{{ $title }}" 
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
            loading="lazy"
        >
        <div class="absolute top-4 left-4">
            <span class="bg-primary text-white text-xs font-semibold px-3 py-1 rounded-lg">
                {{ $category }}
            </span>
        </div>
    </div>

    {{-- Content --}}
    <div class="p-5">
        <div class="flex items-center gap-4 text-sm text-dark-400 mb-3">
            <div class="flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                {{ $date }}
            </div>
            <div class="flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                {{ $author }}
            </div>
        </div>
        
        <h3 class="text-lg font-bold text-dark group-hover:text-primary transition-colors mb-2 line-clamp-2">
            {{ $title }}
        </h3>
        
        <p class="text-sm text-dark-500 mb-4 line-clamp-2">
            {{ $excerpt }}
        </p>
        
        <span class="text-sm font-semibold text-primary group-hover:text-secondary transition-colors flex items-center gap-1">
            Read More
            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </span>
    </div>
</a>
