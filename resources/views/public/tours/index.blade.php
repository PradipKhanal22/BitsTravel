<x-public.layouts.main title="Tours">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Explore</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Our Amazing Tours</h1>
                <p class="text-white/80 text-lg">Discover incredible tour packages designed to create unforgettable memories.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Tours']]" />

    <section class="section-padding">
        <div class="container-custom">
            {{-- Filters --}}
            <div class="bg-white rounded-2xl shadow-soft p-6 mb-8">
                <div class="grid md:grid-cols-5 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Destination</label>
                        <select class="input-field">
                            <option>All Destinations</option>
                            <option>Bali</option>
                            <option>Santorini</option>
                            <option>Dubai</option>
                            <option>Paris</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Tour Type</label>
                        <select class="input-field">
                            <option>All Types</option>
                            <option>Adventure</option>
                            <option>Cultural</option>
                            <option>Beach</option>
                            <option>Luxury</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Duration</label>
                        <select class="input-field">
                            <option>Any Duration</option>
                            <option>1-3 Days</option>
                            <option>4-7 Days</option>
                            <option>8+ Days</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dark mb-1">Budget</label>
                        <select class="input-field">
                            <option>Any Budget</option>
                            <option>Under $500</option>
                            <option>$500 - $1000</option>
                            <option>$1000+</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button class="w-full btn-primary">Search</button>
                    </div>
                </div>
            </div>

            {{-- Tours Grid --}}
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach([
                    ['title' => 'Bali Paradise Escape', 'location' => 'Bali, Indonesia', 'price' => '599', 'duration' => '6 Days', 'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=600&q=80', 'rating' => '4.9', 'reviews' => '156'],
                    ['title' => 'Santorini Romance', 'location' => 'Santorini, Greece', 'price' => '899', 'duration' => '7 Days', 'image' => 'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?w=600&q=80', 'rating' => '4.8', 'reviews' => '98'],
                    ['title' => 'Swiss Alps Adventure', 'location' => 'Switzerland', 'price' => '1299', 'duration' => '10 Days', 'image' => 'https://images.unsplash.com/photo-1531366936337-7c912a4589a7?w=600&q=80', 'rating' => '4.9', 'reviews' => '203'],
                    ['title' => 'Dubai Luxury Experience', 'location' => 'Dubai, UAE', 'price' => '799', 'duration' => '5 Days', 'image' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=600&q=80', 'rating' => '4.7', 'reviews' => '176'],
                    ['title' => 'Kyoto Cultural Journey', 'location' => 'Kyoto, Japan', 'price' => '1099', 'duration' => '8 Days', 'image' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=600&q=80', 'rating' => '4.9', 'reviews' => '142'],
                    ['title' => 'Maldives Beach Paradise', 'location' => 'Maldives', 'price' => '1499', 'duration' => '7 Days', 'image' => 'https://images.unsplash.com/photo-1514282401047-d79a71a3934d?w=600&q=80', 'rating' => '5.0', 'reviews' => '89'],
                ] as $tour)
                    <x-public.tour-card 
                        :image="$tour['image']"
                        :title="$tour['title']"
                        :location="$tour['location']"
                        :price="$tour['price']"
                        :duration="$tour['duration']"
                        :rating="$tour['rating']"
                        :reviews="$tour['reviews']"
                        href="#"
                    />
                @endforeach
            </div>

            <div class="mt-12">
                <x-public.pagination :paginator="new \Illuminate\Pagination\LengthAwarePaginator([], 60, 12, 1, ['path' => request()->url()])" />
            </div>
        </div>
    </section>
</x-public.layouts.main>
