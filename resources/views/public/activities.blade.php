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
                @foreach([
                    ['title' => 'Scuba Diving in Bali', 'location' => 'Bali, Indonesia', 'price' => '89', 'duration' => '4 Hours', 'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=600&q=80', 'rating' => '4.9'],
                    ['title' => 'Safari Adventure', 'location' => 'Kenya, Africa', 'price' => '199', 'duration' => 'Full Day', 'image' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=600&q=80', 'rating' => '4.8'],
                    ['title' => 'Hot Air Balloon Ride', 'location' => 'Cappadocia, Turkey', 'price' => '250', 'duration' => '3 Hours', 'image' => 'https://images.unsplash.com/photo-1507608616759-54f48f0af0ee?w=600&q=80', 'rating' => '5.0'],
                    ['title' => 'Skydiving Experience', 'location' => 'Dubai, UAE', 'price' => '350', 'duration' => '2 Hours', 'image' => 'https://images.unsplash.com/photo-1521673461164-de300ebcfb17?w=600&q=80', 'rating' => '4.7'],
                    ['title' => 'Wine Tasting Tour', 'location' => 'Tuscany, Italy', 'price' => '120', 'duration' => '5 Hours', 'image' => 'https://images.unsplash.com/photo-1506377247377-2a5b3b417ebb?w=600&q=80', 'rating' => '4.8'],
                    ['title' => 'Northern Lights Tour', 'location' => 'Iceland', 'price' => '180', 'duration' => '6 Hours', 'image' => 'https://images.unsplash.com/photo-1483347756197-71ef80e95f73?w=600&q=80', 'rating' => '4.9'],
                ] as $activity)
                    <div class="card group overflow-hidden">
                        <div class="relative h-56 overflow-hidden">
                            <img src="{{ $activity['image'] }}" alt="{{ $activity['title'] }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" loading="lazy">
                            <div class="absolute top-4 left-4 bg-secondary text-dark text-sm font-bold px-3 py-1 rounded-lg">${{ $activity['price'] }}</div>
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-lg text-xs font-medium">{{ $activity['duration'] }}</div>
                        </div>
                        <div class="p-5">
                            <h3 class="text-lg font-bold text-dark group-hover:text-primary transition-colors mb-2">{{ $activity['title'] }}</h3>
                            <div class="flex items-center gap-4 text-sm text-dark-400">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-secondary" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    {{ $activity['rating'] }}
                                </div>
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/></svg>
                                    {{ $activity['location'] }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-public.layouts.main>
