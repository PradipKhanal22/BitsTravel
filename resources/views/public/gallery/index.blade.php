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
                @forelse($albums as $album)
                    <div class="break-inside-avoid overflow-hidden rounded-2xl group cursor-pointer">
                        @if($album->cover_image)
                            <img src="{{ $album->cover_image_url }}" alt="{{ $album->title }}" class="w-full object-cover group-hover:scale-110 transition-transform duration-500" loading="lazy">
                        @endif
                        <div class="p-3 bg-white">
                            <h4 class="font-bold text-dark text-sm">{{ $album->title }}</h4>
                            <p class="text-xs text-dark-400">{{ $album->items_count }} photos</p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-dark-500">No gallery albums available yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</x-public.layouts.main>
