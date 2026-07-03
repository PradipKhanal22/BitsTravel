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
                @forelse($destinations as $destination)
                    <x-public.destination-card 
                        :image="$destination->image_url"
                        :title="$destination->name"
                        :country="$destination->country?->name ?? 'Unknown'"
                        :tours="$destination->tours->count() . ' Tours'"
                        href="{{ route('destinations.show', $destination->slug) }}"
                    />
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-dark-500">No destinations available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</x-public.layouts.main>
