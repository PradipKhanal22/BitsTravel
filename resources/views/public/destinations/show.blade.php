<x-public.layouts.main title="Destination Details">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Destination</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Bali, Indonesia</h1>
                <p class="text-white/80 text-lg">Discover the Island of the Gods with its stunning temples, beaches, and culture.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Destinations', 'href' => route('destinations.index')], ['label' => 'Bali']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-8">
                    <div class="grid grid-cols-2 gap-4">
                        <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800&q=80" alt="Bali" class="col-span-2 rounded-2xl h-80 object-cover" loading="lazy">
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-soft">
                        <h2 class="text-2xl font-bold text-dark mb-4">About Bali</h2>
                        <p class="text-dark-500 mb-4">Bali, known as the Island of the Gods, is one of the most popular tourist destinations in the world. With its stunning rice terraces, ancient temples, beautiful beaches, and vibrant culture, Bali offers something for every traveler.</p>
                        <p class="text-dark-500">From the artistic hub of Ubud to the beach clubs of Seminyak and the spiritual temples of Uluwatu, Bali is a destination that will leave you enchanted.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-soft">
                        <h2 class="text-2xl font-bold text-dark mb-6">Top Attractions</h2>
                        <div class="grid md:grid-cols-2 gap-4">
                            @foreach(['Tanah Lot Temple', 'Ubud Monkey Forest', 'Tegallalang Rice Terraces', 'Uluwatu Temple', 'Seminyak Beach', 'Mount Batur'] as $attraction)
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-secondary" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <span class="text-dark-600">{{ $attraction }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl p-6 shadow-soft sticky top-24">
                        <h3 class="text-lg font-bold text-dark mb-4">Quick Info</h3>
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                                <div>
                                    <div class="text-sm text-dark-400">Location</div>
                                    <div class="font-medium text-dark">Southeast Asia</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <div>
                                    <div class="text-sm text-dark-400">Best Time to Visit</div>
                                    <div class="font-medium text-dark">April - October</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" /></svg>
                                <div>
                                    <div class="text-sm text-dark-400">Language</div>
                                    <div class="font-medium text-dark">Indonesian</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.main>
