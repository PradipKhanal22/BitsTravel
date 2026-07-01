@props(['image', 'title', 'country', 'tours' => '24 Tours', 'href' => '#'])

<a href="{{ $href }}" class="group relative h-72 rounded-2xl overflow-hidden">
    <img 
        src="{{ $image }}" 
        alt="{{ $title }}" 
        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
        loading="lazy"
    >
    <div class="absolute inset-0 bg-gradient-to-t from-dark/80 via-dark/20 to-transparent"></div>
    
    {{-- Content --}}
    <div class="absolute bottom-0 left-0 right-0 p-6">
        <h3 class="text-xl font-bold text-white mb-1">{{ $title }}</h3>
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
            </svg>
            <span class="text-white/80 text-sm">{{ $country }}</span>
        </div>
        <span class="inline-block mt-2 text-sm text-secondary font-medium">{{ $tours }}</span>
    </div>

    {{-- Hover Arrow --}}
    <div class="absolute top-4 right-4 w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-y-2 group-hover:translate-y-0">
        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
        </svg>
    </div>
</a>
