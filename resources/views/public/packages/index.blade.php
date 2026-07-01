<x-public.layouts.main title="Travel Packages">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Packages</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Best Travel Packages</h1>
                <p class="text-white/80 text-lg">Choose from our curated travel packages for the perfect vacation.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Packages']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach([
                    ['title' => 'Thailand Getaway', 'duration' => '5 Days / 4 Nights', 'price' => '699', 'image' => 'https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?w=600&q=80', 'includes' => ['Flights', 'Hotel', 'Tours']],
                    ['title' => 'Canada Explorer', 'duration' => '7 Days / 6 Nights', 'price' => '999', 'image' => 'https://images.unsplash.com/photo-1517134191118-9d595e4c8c2c?w=600&q=80', 'includes' => ['Flights', 'Hotel', 'Visa']],
                    ['title' => 'Singapore City Tour', 'duration' => '4 Days / 3 Nights', 'price' => '799', 'image' => 'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=600&q=80', 'includes' => ['Flights', 'Hotel']],
                    ['title' => 'European Dream', 'duration' => '10 Days / 9 Nights', 'price' => '1899', 'image' => 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?w=600&q=80', 'includes' => ['Flights', 'Hotel', 'Tours', 'Visa']],
                    ['title' => 'Maldives Paradise', 'duration' => '6 Days / 5 Nights', 'price' => '1299', 'image' => 'https://images.unsplash.com/photo-1514282401047-d79a71a3934d?w=600&q=80', 'includes' => ['Flights', 'Hotel', 'Transfers']],
                    ['title' => 'Japan Discovery', 'duration' => '8 Days / 7 Nights', 'price' => '1599', 'image' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=600&q=80', 'includes' => ['Flights', 'Hotel', 'Tours']],
                ] as $package)
                    <x-public.package-card 
                        :image="$package['image']"
                        :title="$package['title']"
                        :duration="$package['duration']"
                        :price="$package['price']"
                        :includes="$package['includes']"
                        href="#"
                    />
                @endforeach
            </div>
        </div>
    </section>
</x-public.layouts.main>
