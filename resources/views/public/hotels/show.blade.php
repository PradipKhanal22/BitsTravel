<x-public.layouts.main title="{{ $hotel->name }}">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Accommodation</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">{{ $hotel->name }}</h1>
                <p class="text-white/80 text-lg">{{ $hotel->description }}</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Hotels', 'href' => route('hotels')], ['label' => $hotel->name]]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid lg:grid-cols-3 gap-8">
                {{-- Main Content --}}
                <div class="lg:col-span-2 space-y-8">
                    {{-- Gallery --}}
                    <div class="grid grid-cols-2 gap-4">
                        @if($hotel->featured_image)
                            <img src="{{ asset('storage/' . $hotel->featured_image) }}" alt="{{ $hotel->name }}" class="col-span-2 rounded-2xl h-80 object-cover" loading="lazy">
                        @endif
                        @if(!empty($hotel->gallery) && count($hotel->gallery) > 0)
                            @foreach(array_slice($hotel->gallery, 0, 2) as $galleryImage)
                                <img src="{{ asset('storage/' . $galleryImage) }}" alt="{{ $hotel->name }} Gallery" class="rounded-2xl h-48 object-cover" loading="lazy">
                            @endforeach
                        @endif
                    </div>

                    {{-- Description --}}
                    <div class="bg-white rounded-2xl p-8 shadow-soft">
                        <h2 class="text-2xl font-bold text-dark mb-4">About This Hotel</h2>
                        <div class="text-dark-500">{!! nl2br(e($hotel->description)) !!}</div>
                    </div>

                    {{-- Amenities --}}
                    @if(!empty($hotel->amenities) && count($hotel->amenities) > 0)
                        <div class="bg-white rounded-2xl p-8 shadow-soft">
                            <h2 class="text-2xl font-bold text-dark mb-6">Hotel Amenities</h2>
                            <div class="grid md:grid-cols-3 gap-4">
                                @foreach($hotel->amenities as $amenity)
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 text-tertiary" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                        <span class="text-dark-600 text-sm">{{ $amenity }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Reviews --}}
                    <div class="bg-white rounded-2xl p-8 shadow-soft">
                        <h2 class="text-2xl font-bold text-dark mb-6">Guest Reviews</h2>
                        <div class="space-y-6">
                            @if($hotel->reviews && $hotel->reviews->count() > 0)
                                @foreach($hotel->reviews as $review)
                                    <div class="pb-6 border-b border-gray-100 last:border-0 last:pb-0">
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="font-bold text-dark">{{ $review->user->name ?? 'Guest' }}</span>
                                            <span class="text-xs text-dark-400">{{ $review->created_at->format('M Y') }}</span>
                                        </div>
                                        <div class="flex items-center gap-1 mb-2">
                                            @for($i = 0; $i < $review->rating; $i++)
                                                <svg class="w-4 h-4 text-secondary" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                            @endfor
                                        </div>
                                        <p class="text-dark-500 text-sm">{{ $review->comment }}</p>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-dark-400 text-sm">No reviews yet.</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl p-6 shadow-soft sticky top-24">
                        <div class="text-center mb-6">
                            <span class="text-sm text-dark-400">Starting from</span>
                            <div class="text-4xl font-bold text-primary">${{ number_format($hotel->price_from, 0) }}</div>
                            <span class="text-sm text-dark-400">per night</span>
                        </div>

                        <form class="space-y-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-dark mb-1">Check In</label>
                                <input type="date" class="input-field">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-dark mb-1">Check Out</label>
                                <input type="date" class="input-field">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-dark mb-1">Guests</label>
                                <select class="input-field">
                                    <option>1 Guest</option>
                                    <option>2 Guests</option>
                                    <option>3 Guests</option>
                                    <option>4+ Guests</option>
                                </select>
                            </div>
                        </form>

                        <a href="{{ route('booking.index', ['type' => 'hotel', 'id' => $hotel->id]) }}" class="w-full btn-primary mb-3">Book Now</a>
                        <a href="{{ route('contact') }}" class="w-full btn-outline">Inquire</a>

                        <div class="mt-6 space-y-3">
                            <div class="flex items-center gap-2 text-sm text-dark-500">
                                <svg class="w-5 h-5 text-tertiary" fill="currentColor" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                <span>Free cancellation available</span>
                            </div>
                            <div class="flex items-center gap-2 text-sm text-dark-500">
                                <svg class="w-5 h-5 text-tertiary" fill="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Best price guarantee</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.main>
