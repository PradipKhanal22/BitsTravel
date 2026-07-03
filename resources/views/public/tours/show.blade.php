<x-public.layouts.main title="{{ $tour->title }}">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Tour Package</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">{{ $tour->title }}</h1>
                <p class="text-white/80 text-lg">Discover {{ $tour->destination?->name ?? 'this amazing destination' }} with our curated tour package.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Tours', 'href' => route('tours.index')], ['label' => $tour->title]]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid lg:grid-cols-3 gap-8">
                {{-- Main Content --}}
                <div class="lg:col-span-2 space-y-8">
                    {{-- Gallery --}}
                    <div class="grid grid-cols-2 gap-4">
                        @if($tour->featured_image_url)
                            <img src="{{ $tour->featured_image_url }}" alt="{{ $tour->title }}" class="col-span-2 rounded-2xl h-80 object-cover" loading="lazy">
                        @endif
                        @if(!empty($tour->gallery) && count($tour->gallery) > 0)
                            @foreach(array_slice($tour->gallery, 0, 2) as $galleryImage)
                                <img src="{{ asset('storage/' . $galleryImage) }}" alt="{{ $tour->title }} Gallery" class="rounded-2xl h-48 object-cover" loading="lazy">
                            @endforeach
                        @endif
                    </div>

                    {{-- Description --}}
                    <div class="bg-white rounded-2xl p-8 shadow-soft">
                        <h2 class="text-2xl font-bold text-dark mb-4">Tour Overview</h2>
                        <div class="text-dark-500 mb-4">{!! nl2br(e($tour->overview)) !!}</div>
                    </div>

                    {{-- Itinerary --}}
                    @if(!empty($tour->itinerary) && count($tour->itinerary) > 0)
                        <div class="bg-white rounded-2xl p-8 shadow-soft">
                            <h2 class="text-2xl font-bold text-dark mb-6">Itinerary</h2>
                            <div class="space-y-6">
                                @foreach($tour->itinerary as $index => $day)
                                    <div class="flex gap-4">
                                        <div class="w-16 h-16 bg-primary-50 rounded-2xl flex items-center justify-center flex-shrink-0">
                                            <span class="text-primary font-bold text-sm">Day {{ $index + 1 }}</span>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-dark mb-1">{{ $day['title'] ?? 'Day ' . ($index + 1) }}</h4>
                                            <p class="text-sm text-dark-500">{{ $day['description'] ?? '' }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Inclusions --}}
                    @if(!empty($tour->includes) && count($tour->includes) > 0)
                        <div class="bg-white rounded-2xl p-8 shadow-soft">
                            <h2 class="text-2xl font-bold text-dark mb-6">What's Included</h2>
                            <div class="grid md:grid-cols-2 gap-4">
                                @foreach($tour->includes as $item)
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 text-tertiary" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                        <span class="text-dark-600">{{ $item }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Excludes --}}
                    @if(!empty($tour->excludes) && count($tour->excludes) > 0)
                        <div class="bg-white rounded-2xl p-8 shadow-soft">
                            <h2 class="text-2xl font-bold text-dark mb-6">What's Not Included</h2>
                            <div class="grid md:grid-cols-2 gap-4">
                                @foreach($tour->excludes as $item)
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
                                        <span class="text-dark-600">{{ $item }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl p-6 shadow-soft sticky top-24">
                        <div class="text-center mb-6">
                            <span class="text-sm text-dark-400">From</span>
                            <div class="text-4xl font-bold text-primary">${{ number_format($tour->price, 0) }}</div>
                            <span class="text-sm text-dark-400">per person</span>
                        </div>

                        <div class="space-y-4 mb-6">
                            <div class="flex items-center justify-between py-3 border-b border-gray-100">
                                <span class="text-sm text-dark-500">Duration</span>
                                <span class="font-medium text-dark">{{ $tour->duration }}</span>
                            </div>
                            @if($tour->group_size)
                                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                                    <span class="text-sm text-dark-500">Group Size</span>
                                    <span class="font-medium text-dark">{{ $tour->group_size }}</span>
                                </div>
                            @endif
                            @if($tour->language)
                                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                                    <span class="text-sm text-dark-500">Language</span>
                                    <span class="font-medium text-dark">{{ $tour->language }}</span>
                                </div>
                            @endif
                            @if($tour->difficulty)
                                <div class="flex items-center justify-between py-3">
                                    <span class="text-sm text-dark-500">Difficulty</span>
                                    <span class="font-medium text-dark">{{ $tour->difficulty }}</span>
                                </div>
                            @endif
                        </div>

                        <a href="{{ route('booking.index', ['type' => 'tour', 'id' => $tour->id]) }}" class="w-full btn-primary mb-3">Book Now</a>
                        <a href="{{ route('contact') }}" class="w-full btn-outline">Inquire</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.main>
