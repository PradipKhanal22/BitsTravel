<x-public.layouts.main title="Activities">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Experiences</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Exciting Activities</h1>
                <p class="text-white/80 text-lg">Discover thrilling activities and experiences around the world.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Activities']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($activities as $activity)
                    <div class="card group overflow-hidden">
                        <div class="relative h-56 overflow-hidden">
                            @if($activity->image_url)
                                <img src="{{ $activity->image_url }}" alt="{{ $activity->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" loading="lazy">
                            @endif
                            <div class="absolute top-4 left-4 bg-secondary text-dark text-sm font-bold px-3 py-1 rounded-lg">${{ number_format($activity->price, 0) }}</div>
                            @if($activity->duration)
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-lg text-xs font-medium">{{ $activity->duration }}</div>
                            @endif
                        </div>
                        <div class="p-5">
                            <h3 class="text-lg font-bold text-dark group-hover:text-primary transition-colors mb-2">{{ $activity->title }}</h3>
                            <div class="flex items-center gap-4 text-sm text-dark-400">
                                @if($activity->destination)
                                    <div class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/></svg>
                                        {{ $activity->destination->name }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-dark-500">No activities available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</x-public.layouts.main>
