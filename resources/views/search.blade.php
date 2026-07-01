<x-public.layouts.main title="Search Results">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Search</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Search Results</h1>
                <div class="mt-6">
                    <form class="flex gap-4">
                        <input type="text" placeholder="Search tours, destinations, packages..." class="flex-1 px-5 py-4 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/60 focus:outline-none focus:border-secondary transition-colors">
                        <button type="submit" class="btn-secondary">Search</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Search Results']]" />

    <section class="section-padding">
        <div class="container-custom">
            <p class="text-dark-500 mb-8">Showing 6 results for "Bali"</p>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach([
                    ['title' => 'Bali Paradise Escape', 'location' => 'Bali, Indonesia', 'price' => '599', 'duration' => '6 Days', 'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=600&q=80', 'rating' => '4.9', 'reviews' => '156', 'type' => 'tour'],
                    ['title' => 'The Ritz-Carlton Bali', 'location' => 'Bali, Indonesia', 'price' => '350', 'duration' => 'per night', 'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=600&q=80', 'rating' => '4.9', 'reviews' => '89', 'type' => 'hotel'],
                    ['title' => 'Scuba Diving in Bali', 'location' => 'Bali, Indonesia', 'price' => '89', 'duration' => '4 Hours', 'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=600&q=80', 'rating' => '4.9', 'reviews' => '67', 'type' => 'activity'],
                ] as $result)
                    <div class="card group overflow-hidden">
                        <div class="relative h-56 overflow-hidden">
                            <img src="{{ $result['image'] }}" alt="{{ $result['title'] }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" loading="lazy">
                            <div class="absolute top-4 left-4 bg-primary text-white text-xs font-semibold px-3 py-1 rounded-lg capitalize">{{ $result['type'] }}</div>
                            <div class="absolute top-4 right-4 bg-secondary text-dark text-sm font-bold px-3 py-1 rounded-lg">${{ $result['price'] }}</div>
                        </div>
                        <div class="p-5">
                            <h3 class="text-lg font-bold text-dark group-hover:text-primary transition-colors mb-2">{{ $result['title'] }}</h3>
                            <div class="flex items-center gap-2 text-sm text-dark-400 mb-3">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <span class="font-semibold text-dark">{{ $result['rating'] }}</span>
                                <span>({{ $result['reviews'] }})</span>
                            </div>
                            <div class="flex items-center gap-2 text-sm text-dark-400">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/></svg>
                                {{ $result['location'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-public.layouts.main>
