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
                @forelse($packages as $package)
                    <x-public.package-card 
                        :image="$package->image_url"
                        :title="$package->title"
                        :duration="$package->duration"
                        :price="$package->price"
                        :includes="$package->includes ?? []"
                        href="{{ route('packages.show', $package->slug) }}"
                    />
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-dark-500">No packages available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</x-public.layouts.main>
