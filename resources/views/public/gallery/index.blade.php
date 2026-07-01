<x-public.layouts.main title="Gallery">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Photos</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Travel Gallery</h1>
                <p class="text-white/80 text-lg">Browse through our collection of stunning travel photos.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Gallery']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="flex flex-wrap justify-center gap-4 mb-8">
                <button class="px-5 py-2 rounded-xl bg-primary text-white text-sm font-medium">All</button>
                <button class="px-5 py-2 rounded-xl bg-gray-100 text-dark-600 hover:bg-gray-200 text-sm font-medium transition-colors">Beaches</button>
                <button class="px-5 py-2 rounded-xl bg-gray-100 text-dark-600 hover:bg-gray-200 text-sm font-medium transition-colors">Mountains</button>
                <button class="px-5 py-2 rounded-xl bg-gray-100 text-dark-600 hover:bg-gray-200 text-sm font-medium transition-colors">Cities</button>
                <button class="px-5 py-2 rounded-xl bg-gray-100 text-dark-600 hover:bg-gray-200 text-sm font-medium transition-colors">Nature</button>
            </div>

            <div class="columns-2 md:columns-3 lg:columns-4 gap-4 space-y-4">
                @foreach([
                    'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&q=80',
                    'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=600&q=80',
                    'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=600&q=80',
                    'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=600&q=80',
                    'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?w=600&q=80',
                    'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=600&q=80',
                    'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=600&q=80',
                    'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=600&q=80',
                    'https://images.unsplash.com/photo-1514282401047-d79a71a3934d?w=600&q=80',
                    'https://images.unsplash.com/photo-1531366936337-7c912a4589a7?w=600&q=80',
                    'https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?w=600&q=80',
                    'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=600&q=80',
                ] as $image)
                    <div class="break-inside-avoid overflow-hidden rounded-2xl group cursor-pointer">
                        <img src="{{ $image }}" alt="Gallery Image" class="w-full object-cover group-hover:scale-110 transition-transform duration-500" loading="lazy">
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-public.layouts.main>
