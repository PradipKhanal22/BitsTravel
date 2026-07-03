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
                @forelse($tours as $tour)
                    <x-public.tour-card 
                        :image="$tour->featured_image_url"
                        :title="$tour->title"
                        :location="$tour->destination?->name ?? 'Unknown'"
                        :price="$tour->price"
                        :duration="$tour->duration"
                        href="{{ route('tours.show', $tour->slug) }}"
                    />
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-dark-500">No tours available at the moment.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                <x-public.pagination :paginator="new \Illuminate\Pagination\LengthAwarePaginator([], 60, 12, 1, ['path' => request()->url()])" />
            </div>
        </div>
    </section>
</x-public.layouts.main>
