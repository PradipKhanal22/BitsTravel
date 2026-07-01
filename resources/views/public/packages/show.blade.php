<x-public.layouts.main title="Package Details">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Package</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Thailand Getaway</h1>
                <p class="text-white/80 text-lg">5 Days / 4 Nights of tropical paradise</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Packages', 'href' => route('packages.index')], ['label' => 'Thailand Getaway']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-8">
                    <img src="https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?w=800&q=80" alt="Thailand" class="rounded-2xl h-80 w-full object-cover" loading="lazy">

                    <div class="bg-white rounded-2xl p-8 shadow-soft">
                        <h2 class="text-2xl font-bold text-dark mb-4">Package Overview</h2>
                        <p class="text-dark-500">Experience the best of Thailand with our all-inclusive 5-day package. From the bustling streets of Bangkok to the serene beaches of Phuket, this package covers it all.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-soft">
                        <h2 class="text-2xl font-bold text-dark mb-6">What's Included</h2>
                        <div class="grid md:grid-cols-2 gap-4">
                            @foreach(['Round-trip flights', '4 nights hotel accommodation', 'Daily breakfast', 'Airport transfers', 'City tour with guide', 'Entrance fees', 'Travel insurance', '24/7 support'] as $item)
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-tertiary" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                    <span class="text-dark-600">{{ $item }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl p-6 shadow-soft sticky top-24">
                        <div class="text-center mb-6">
                            <span class="text-sm text-dark-400">Starting from</span>
                            <div class="text-4xl font-bold text-primary">$699</div>
                            <span class="text-sm text-dark-400">per person</span>
                        </div>
                        <a href="{{ route('booking.index') }}" class="w-full btn-primary mb-3">Book Now</a>
                        <a href="{{ route('contact') }}" class="w-full btn-outline">Inquire</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.main>
