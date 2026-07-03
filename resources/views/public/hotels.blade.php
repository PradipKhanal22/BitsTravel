<x-public.layouts.main title="Hotels">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Accommodation</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Find Your Perfect Stay</h1>
                <p class="text-white/80 text-lg">Discover handpicked hotels worldwide for the ultimate comfort.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Hotels']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="bg-white rounded-2xl shadow-soft p-6 mb-8">
                <div class="grid md:grid-cols-5 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-dark mb-1">Destination</label>
                        <input type="text" placeholder="Where are you going?" class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Check In</label>
                        <input type="date" class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Check Out</label>
                        <input type="date" class="input-field">
                    </div>
                    <div class="flex items-end">
                        <button class="w-full btn-primary">Search Hotels</button>
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($hotels as $hotel)
                    <a href="{{ route('hotels.show', $hotel->slug) }}" class="card group overflow-hidden">
                        <div class="relative h-56 overflow-hidden">
                            @if($hotel->featured_image)
                                <img src="{{ asset('storage/' . $hotel->featured_image) }}" alt="{{ $hotel->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" loading="lazy">
                            @endif
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-lg">
                                <span class="text-sm font-bold text-primary">${{ number_format($hotel->price_from, 0) }}</span>
                                <span class="text-xs text-dark-400">/night</span>
                            </div>
                        </div>
                        <div class="p-5">
                            <h3 class="text-lg font-bold text-dark group-hover:text-primary transition-colors mb-2">{{ $hotel->name }}</h3>
                            <div class="flex items-center gap-2 mb-3">
                                @for($i = 0; $i < $hotel->stars; $i++)
                                    <svg class="w-4 h-4 text-secondary" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                @endfor
                            </div>
                            <div class="flex items-center gap-2 text-sm text-dark-400">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                                {{ $hotel->destination?->name ?? 'Unknown' }}
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-dark-500">No hotels available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</x-public.layouts.main>
