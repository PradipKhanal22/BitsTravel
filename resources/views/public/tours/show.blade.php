<x-public.layouts.main title="Tour Details">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Tour Package</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Bali Paradise Escape</h1>
                <p class="text-white/80 text-lg">Experience the magic of Bali with our curated tour package.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Tours', 'href' => route('tours.index')], ['label' => 'Bali Paradise Escape']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid lg:grid-cols-3 gap-8">
                {{-- Main Content --}}
                <div class="lg:col-span-2 space-y-8">
                    {{-- Gallery --}}
                    <div class="grid grid-cols-2 gap-4">
                        <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800&q=80" alt="Bali Tour" class="col-span-2 rounded-2xl h-80 object-cover" loading="lazy">
                        <img src="https://images.unsplash.com/photo-1555400038-63f5ba517a47?w=400&q=80" alt="Bali Temple" class="rounded-2xl h-48 object-cover" loading="lazy">
                        <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=400&q=80" alt="Bali Beach" class="rounded-2xl h-48 object-cover" loading="lazy">
                    </div>

                    {{-- Description --}}
                    <div class="bg-white rounded-2xl p-8 shadow-soft">
                        <h2 class="text-2xl font-bold text-dark mb-4">Tour Overview</h2>
                        <p class="text-dark-500 mb-4">Discover the enchanting beauty of Bali with our carefully crafted 6-day tour package. From ancient temples to pristine beaches, this tour covers all the highlights of this tropical paradise.</p>
                        <p class="text-dark-500">Experience traditional Balinese culture, witness stunning sunsets, and create memories that will last a lifetime.</p>
                    </div>

                    {{-- Itinerary --}}
                    <div class="bg-white rounded-2xl p-8 shadow-soft">
                        <h2 class="text-2xl font-bold text-dark mb-6">Itinerary</h2>
                        <div class="space-y-6">
                            @foreach([
                                ['day' => 'Day 1', 'title' => 'Arrival in Bali', 'description' => 'Arrive at Ngurah Rai International Airport. Transfer to your hotel in Seminyak. Welcome dinner at a local restaurant.'],
                                ['day' => 'Day 2', 'title' => 'Temple Tour', 'description' => 'Visit Tanah Lot Temple and Uluwatu Temple. Watch the traditional Kecak fire dance performance.'],
                                ['day' => 'Day 3', 'title' => 'Ubud Exploration', 'description' => 'Explore the Ubud Monkey Forest. Visit Tegallalang Rice Terraces. Traditional Balinese cooking class.'],
                                ['day' => 'Day 4', 'title' => 'Water Activities', 'description' => 'Snorkeling at Nusa Penida Island. Visit Crystal Bay and Angel\'s Billabong.'],
                                ['day' => 'Day 5', 'title' => 'Leisure Day', 'description' => 'Free day to explore at your own pace. Optional spa treatments or shopping. Farewell dinner.'],
                                ['day' => 'Day 6', 'title' => 'Departure', 'description' => 'Breakfast at the hotel. Transfer to the airport for your departure flight.'],
                            ] as $day)
                                <div class="flex gap-4">
                                    <div class="w-16 h-16 bg-primary-50 rounded-2xl flex items-center justify-center flex-shrink-0">
                                        <span class="text-primary font-bold text-sm">{{ $day['day'] }}</span>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-dark mb-1">{{ $day['title'] }}</h4>
                                        <p class="text-sm text-dark-500">{{ $day['description'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Inclusions --}}
                    <div class="bg-white rounded-2xl p-8 shadow-soft">
                        <h2 class="text-2xl font-bold text-dark mb-6">What's Included</h2>
                        <div class="grid md:grid-cols-2 gap-4">
                            @foreach(['5 nights accommodation', 'Daily breakfast', 'Airport transfers', 'All tours & activities', 'English-speaking guide', 'Entrance fees', 'Snorkeling equipment', 'Welcome & farewell dinner'] as $item)
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-tertiary" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                    <span class="text-dark-600">{{ $item }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl p-6 shadow-soft sticky top-24">
                        <div class="text-center mb-6">
                            <span class="text-sm text-dark-400">From</span>
                            <div class="text-4xl font-bold text-primary">$599</div>
                            <span class="text-sm text-dark-400">per person</span>
                        </div>

                        <div class="space-y-4 mb-6">
                            <div class="flex items-center justify-between py-3 border-b border-gray-100">
                                <span class="text-sm text-dark-500">Duration</span>
                                <span class="font-medium text-dark">6 Days / 5 Nights</span>
                            </div>
                            <div class="flex items-center justify-between py-3 border-b border-gray-100">
                                <span class="text-sm text-dark-500">Group Size</span>
                                <span class="font-medium text-dark">2-10 People</span>
                            </div>
                            <div class="flex items-center justify-between py-3 border-b border-gray-100">
                                <span class="text-sm text-dark-500">Language</span>
                                <span class="font-medium text-dark">English</span>
                            </div>
                            <div class="flex items-center justify-between py-3">
                                <span class="text-sm text-dark-500">Difficulty</span>
                                <span class="font-medium text-dark">Easy</span>
                            </div>
                        </div>

                        <a href="{{ route('booking.index') }}" class="w-full btn-primary mb-3">Book Now</a>
                        <a href="{{ route('contact') }}" class="w-full btn-outline">Inquire</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.main>
