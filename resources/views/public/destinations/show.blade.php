<x-public.layouts.main title="{{ $destination->name }}">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Destination</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">{{ $destination->name }}</h1>
                <p class="text-white/80 text-lg">{{ $destination->short_description ?? $destination->description }}</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Destinations', 'href' => route('destinations.index')], ['label' => $destination->name]]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-8">
                    {{-- Gallery --}}
                    <div class="grid grid-cols-2 gap-4">
                        @if($destination->image_url)
                            <img src="{{ $destination->image_url }}" alt="{{ $destination->name }}" class="col-span-2 rounded-2xl h-80 object-cover" loading="lazy">
                        @endif
                        @if(!empty($destination->gallery) && count($destination->gallery) > 0)
                            @foreach(array_slice($destination->gallery, 0, 2) as $galleryImage)
                                <img src="{{ asset('storage/' . $galleryImage) }}" alt="{{ $destination->name }} Gallery" class="rounded-2xl h-48 object-cover" loading="lazy">
                            @endforeach
                        @endif
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-soft">
                        <h2 class="text-2xl font-bold text-dark mb-4">About {{ $destination->name }}</h2>
                        <div class="text-dark-500">{!! nl2br(e($destination->description)) !!}</div>
                    </div>

                    {{-- Highlights --}}
                    @if(!empty($destination->highlights) && count($destination->highlights) > 0)
                        <div class="bg-white rounded-2xl p-8 shadow-soft">
                            <h2 class="text-2xl font-bold text-dark mb-6">Top Attractions</h2>
                            <div class="grid md:grid-cols-2 gap-4">
                                @foreach($destination->highlights as $highlight)
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 text-secondary" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                        <span class="text-dark-600">{{ $highlight }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Weather --}}
                    @if($destination->weather)
                        <div class="bg-white rounded-2xl p-8 shadow-soft">
                            <h2 class="text-2xl font-bold text-dark mb-4">Weather</h2>
                            <p class="text-dark-500">{{ $destination->weather }}</p>
                        </div>
                    @endif

                    {{-- Best Time to Visit --}}
                    @if($destination->best_time)
                        <div class="bg-white rounded-2xl p-8 shadow-soft">
                            <h2 class="text-2xl font-bold text-dark mb-4">Best Time to Visit</h2>
                            <p class="text-dark-500">{{ $destination->best_time }}</p>
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl p-6 shadow-soft sticky top-24">
                        <h3 class="text-lg font-bold text-dark mb-4">Quick Info</h3>
                        <div class="space-y-4">
                            @if($destination->country)
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                                    <div>
                                        <div class="text-sm text-dark-400">Location</div>
                                        <div class="font-medium text-dark">{{ $destination->country->name }}</div>
                                    </div>
                                </div>
                            @endif
                            @if($destination->best_time)
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    <div>
                                        <div class="text-sm text-dark-400">Best Time to Visit</div>
                                        <div class="font-medium text-dark">{{ $destination->best_time }}</div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.main>
