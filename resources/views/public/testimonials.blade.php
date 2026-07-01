<x-public.layouts.main title="Testimonials">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Reviews</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">What Travelers Say</h1>
                <p class="text-white/80 text-lg">Real stories from happy travelers who explored the world with us.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Testimonials']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach([
                    ['name' => 'Sarah Johnson', 'location' => 'United States', 'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&q=80', 'text' => 'The trip to Bali was amazing! Everything was perfectly organized and stress-free. The hotels were stunning and the tours were incredible.'],
                    ['name' => 'Michael Brown', 'location' => 'Canada', 'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=80', 'text' => 'Excellent service and great prices. I will definitely book again! The customer support was amazing and helped us with everything.'],
                    ['name' => 'Emma Davis', 'location' => 'Australia', 'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&q=80', 'text' => 'Our family trip to Europe was unforgettable. Highly recommended! The kids loved every moment of it.'],
                    ['name' => 'James Wilson', 'location' => 'United Kingdom', 'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&q=80', 'text' => 'Perfect honeymoon destination! The Maldives package exceeded all our expectations.'],
                    ['name' => 'Lisa Chen', 'location' => 'Singapore', 'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&q=80', 'text' => 'The Japan tour was absolutely fantastic. Every detail was taken care of. Will definitely use BitsTravel again.'],
                    ['name' => 'Robert Garcia', 'location' => 'Spain', 'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&q=80', 'text' => 'Great value for money. The Switzerland package was worth every penny. Amazing scenery and experiences.'],
                ] as $review)
                    <x-public.testimonial-card 
                        :avatar="$review['avatar']"
                        :name="$review['name']"
                        :location="$review['location']"
                        :rating="5"
                        :text="$review['text']"
                    />
                @endforeach
            </div>
        </div>
    </section>

    <x-public.newsletter />
</x-public.layouts.main>
