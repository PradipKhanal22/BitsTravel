@props(['title', 'description', 'buttonText' => 'Book Now', 'buttonHref' => '#', 'image' => null])

<section class="section-padding bg-gray-50 pb-32">
    <div class="container-custom">
        <div class="bg-[#13b5a1] rounded-3xl relative flex flex-col md:flex-row items-center justify-between px-8 py-12 md:px-12 md:py-16 shadow-xl overflow-visible">
            
            {{-- Content --}}
            <div class="relative z-10 w-full md:w-1/2 lg:w-3/5 text-center md:text-left">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-3">
                    {{ $title }}
                </h2>
                <p class="text-white text-base md:text-lg mb-8 max-w-md mx-auto md:mx-0">
                    {{ $description }}
                </p>
                <a href="{{ $buttonHref }}" class="inline-flex items-center gap-3 bg-white text-dark font-bold py-2.5 px-6 md:px-8 rounded-full hover:bg-gray-100 transition-colors shadow-md group">
                    <span class="text-sm md:text-base">{{ $buttonText }}</span>
                    <span class="w-8 h-8 rounded-full bg-[#0b1f3d] text-white flex items-center justify-center transition-transform group-hover:translate-x-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </span>
                </a>
            </div>
            
            {{-- Image --}}
            <div class="relative z-10 w-full md:w-1/2 lg:w-2/5 flex justify-end md:absolute md:right-8 md:top-8 md:bottom-8 mt-12 md:mt-0 pointer-events-none">
                @if($image)
                    <img src="{{ $image }}" alt="CTA" class="w-full h-full object-cover shadow-xl rounded-2xl" loading="lazy">
                @else
                    {{-- Default Image --}}
                    <img src="https://images.unsplash.com/photo-1530521954074-e64f6810b32d?w=800&q=80" alt="Traveler at airport" class="w-full h-[250px] md:h-full max-w-[400px] object-cover shadow-xl rounded-2xl" loading="lazy">
                @endif
            </div>
            
        </div>
    </div>
</section>
