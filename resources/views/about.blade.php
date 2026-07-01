<x-public.layouts.main title="About Us">
    {{-- Hero --}}
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">About BitsTravel</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">We Make Travel Easy & Memorable</h1>
                <p class="text-white/80 text-lg">Your trusted travel partner for flights, hotels, tours, and unforgettable experiences worldwide.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'About Us']]" />

    {{-- About Content --}}
    <section class="section-padding">
        <div class="container-custom">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="inline-block text-sm font-semibold text-primary uppercase tracking-wider mb-3">Our Story</span>
                    <h2 class="text-3xl font-bold text-dark mb-6">We're on a Mission to Make Travel Accessible</h2>
                    <p class="text-dark-500 mb-4">Founded in 2015, BitsTravel has grown from a small startup to one of the leading travel agencies in the world. We've helped over 500,000 travelers explore more than 150 destinations across the globe.</p>
                    <p class="text-dark-500 mb-6">Our team of passionate travel experts works tirelessly to curate the best experiences, negotiate exclusive deals, and ensure every journey is seamless from start to finish.</p>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-tertiary-50 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-tertiary" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            </div>
                            <span class="font-medium text-dark">500K+ Happy Travelers</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-tertiary-50 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-tertiary" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            </div>
                            <span class="font-medium text-dark">150+ Destinations</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-tertiary-50 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-tertiary" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            </div>
                            <span class="font-medium text-dark">24/7 Support</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-tertiary-50 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-tertiary" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            </div>
                            <span class="font-medium text-dark">Best Price Guarantee</span>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=600&q=80" alt="Travel Experience" class="rounded-3xl shadow-large w-full" loading="lazy">
                    <div class="absolute -bottom-6 -left-6 bg-white rounded-2xl shadow-large p-6">
                        <div class="text-3xl font-bold text-primary">10+</div>
                        <div class="text-sm text-dark-500">Years Experience</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <x-public.stats :stats="[
        ['value' => '500000', 'label' => 'Happy Travelers'],
        ['value' => '150', 'label' => 'Top Destinations'],
        ['value' => '200', 'label' => 'Travel Experts'],
        ['value' => '24', 'label' => '7 Support']
    ]" />

    {{-- Mission & Vision --}}
    <section class="section-padding">
        <div class="container-custom">
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-white rounded-3xl p-8 shadow-soft border border-gray-100">
                    <div class="w-16 h-16 bg-primary-50 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark mb-4">Our Mission</h3>
                    <p class="text-dark-500">To make travel accessible, affordable, and unforgettable for everyone. We believe every journey should be a seamless experience filled with incredible memories.</p>
                </div>
                <div class="bg-white rounded-3xl p-8 shadow-soft border border-gray-100">
                    <div class="w-16 h-16 bg-secondary-50 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark mb-4">Our Vision</h3>
                    <p class="text-dark-500">To become the world's most trusted travel platform, connecting people with incredible destinations while promoting sustainable and responsible tourism.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Team --}}
    <section class="section-padding bg-gray-50">
        <div class="container-custom">
            <x-public.section-title subtitle="Our Team" title="Meet the Experts">
                Our passionate team of travel experts is dedicated to making your dream trips come true.
            </x-public.section-title>

            <div class="grid md:grid-cols-4 gap-8">
                @foreach([
                    ['name' => 'John Smith', 'role' => 'CEO & Founder', 'image' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=300&q=80'],
                    ['name' => 'Sarah Johnson', 'role' => 'Travel Director', 'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=300&q=80'],
                    ['name' => 'Mike Chen', 'role' => 'Head of Operations', 'image' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=300&q=80'],
                    ['name' => 'Emily Davis', 'role' => 'Customer Success', 'image' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=300&q=80'],
                ] as $member)
                    <div class="bg-white rounded-2xl overflow-hidden shadow-soft border border-gray-100 group">
                        <div class="h-64 overflow-hidden">
                            <img src="{{ $member['image'] }}" alt="{{ $member['name'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" loading="lazy">
                        </div>
                        <div class="p-6 text-center">
                            <h4 class="font-bold text-dark">{{ $member['name'] }}</h4>
                            <p class="text-sm text-primary">{{ $member['role'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-public.cta-banner 
        title="Ready to Start Your Adventure?"
        description="Let us help you plan your next dream vacation."
        buttonText="Contact Us"
        buttonHref="{{ route('contact') }}"
    />
</x-public.layouts.main>
