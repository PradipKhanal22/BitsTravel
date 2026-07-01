<x-public.layouts.main title="Destinations">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Explore</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Popular Destinations</h1>
                <p class="text-white/80 text-lg">Discover breathtaking destinations loved by travelers worldwide.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Destinations']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['title' => 'Bali', 'country' => 'Indonesia', 'tours' => '32 Tours', 'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=600&q=80'],
                    ['title' => 'Swiss Alps', 'country' => 'Switzerland', 'tours' => '18 Tours', 'image' => 'https://images.unsplash.com/photo-1531366936337-7c912a4589a7?w=600&q=80'],
                    ['title' => 'Santorini', 'country' => 'Greece', 'tours' => '24 Tours', 'image' => 'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?w=600&q=80'],
                    ['title' => 'Dubai', 'country' => 'UAE', 'tours' => '28 Tours', 'image' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=600&q=80'],
                    ['title' => 'Kyoto', 'country' => 'Japan', 'tours' => '21 Tours', 'image' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=600&q=80'],
                    ['title' => 'Paris', 'country' => 'France', 'tours' => '35 Tours', 'image' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=600&q=80'],
                    ['title' => 'Maldives', 'country' => 'Maldives', 'tours' => '15 Tours', 'image' => 'https://images.unsplash.com/photo-1514282401047-d79a71a3934d?w=600&q=80'],
                    ['title' => 'New York', 'country' => 'USA', 'tours' => '42 Tours', 'image' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=600&q=80'],
                ] as $dest)
                    <x-public.destination-card 
                        :image="$dest['image']"
                        :title="$dest['title']"
                        :country="$dest['country']"
                        :tours="$dest['tours']"
                        href="#"
                    />
                @endforeach
            </div>
        </div>
    </section>
</x-public.layouts.main>
