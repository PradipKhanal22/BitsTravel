@props(['title', 'description', 'buttonText' => 'Book Now', 'buttonHref' => '#', 'image' => null])

<section class="py-20 bg-gradient-to-br from-tertiary to-tertiary-700 relative overflow-hidden">
    {{-- Background Decorations --}}
    <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
    
    <div class="container-custom relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-12">
            {{-- Content --}}
            <div class="flex-1 text-center lg:text-left">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                    {{ $title }}
                </h2>
                <p class="text-white/80 text-lg mb-8 max-w-lg">
                    {{ $description }}
                </p>
                <a href="{{ $buttonHref }}" class="btn-white">
                    {{ $buttonText }}
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
            
            {{-- Image --}}
            @if($image)
                <div class="flex-1 relative">
                    <img src="{{ $image }}" alt="CTA" class="w-full max-w-md mx-auto" loading="lazy">
                </div>
            @else
                <div class="flex-1 relative">
                    <div class="relative w-full max-w-md mx-auto">
                        <div class="absolute -top-4 -left-4 w-20 h-20 bg-secondary/20 rounded-2xl rotate-12"></div>
                        <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-white/10 rounded-full"></div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-3xl p-8 border border-white/20">
                            <svg class="w-24 h-24 text-white/80 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
