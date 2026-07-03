<x-public.layouts.main title="Booking">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Reserve</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Book Your Trip</h1>
                <p class="text-white/80 text-lg">Complete your booking in just a few simple steps.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Booking']]" />

    <section class="section-padding">
        <div class="container-custom">
            <div class="grid lg:grid-cols-3 gap-8">
                {{-- Booking Form --}}
                <div class="lg:col-span-2">
                    <form action="{{ route('booking.store') }}" method="POST" class="bg-white rounded-3xl p-8 shadow-soft space-y-8">
                        @csrf
                        <input type="hidden" name="booking_type" value="{{ $type ?? 'tour' }}">
                        <input type="hidden" name="bookable_id" value="{{ $bookable?->id ?? '' }}">

                        <div>
                            <h3 class="text-xl font-bold text-dark mb-6 flex items-center gap-3">
                                <span class="w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center text-sm">1</span>
                                Personal Information
                            </h3>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">First Name</label>
                                    <input type="text" name="first_name" value="{{ $user?->name ? explode(' ', $user->name)[0] ?? '' : '' }}" placeholder="John" class="input-field" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">Last Name</label>
                                    <input type="text" name="last_name" value="{{ $user?->name ? explode(' ', $user->name)[1] ?? '' : '' }}" placeholder="Doe" class="input-field" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">Email</label>
                                    <input type="email" name="email" value="{{ $user?->email ?? '' }}" placeholder="john@example.com" class="input-field" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">Phone</label>
                                    <input type="tel" name="phone" value="{{ $user?->phone ?? '' }}" placeholder="+1 (555) 123-4567" class="input-field">
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-xl font-bold text-dark mb-6 flex items-center gap-3">
                                <span class="w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center text-sm">2</span>
                                Trip Details
                            </h3>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">Destination</label>
                                    <input type="text" value="{{ $bookable?->destination?->name ?? ($bookable?->destination ?? '') }}" placeholder="Where are you going?" class="input-field" readonly>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">Number of Travelers</label>
                                    <select name="guests" class="input-field">
                                        <option value="1">1 Traveler</option>
                                        <option value="2" selected>2 Travelers</option>
                                        <option value="3">3 Travelers</option>
                                        <option value="4">4+ Travelers</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">Travel Date</label>
                                    <input type="date" name="travel_date" class="input-field" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">Duration</label>
                                    <input type="text" value="{{ $bookable?->duration ?? '-' }}" class="input-field" readonly>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-xl font-bold text-dark mb-6 flex items-center gap-3">
                                <span class="w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center text-sm">3</span>
                                Special Requests
                            </h3>
                            <div>
                                <label class="block text-sm font-medium text-dark mb-1">Additional Information</label>
                                <textarea name="notes" rows="4" placeholder="Any special requirements or requests..." class="input-field resize-none"></textarea>
                            </div>
                        </div>

                        <button type="submit" class="w-full btn-primary text-lg py-4">
                            Complete Booking
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </button>
                    </form>
                </div>

                {{-- Order Summary --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-3xl p-6 shadow-soft sticky top-24">
                        <h3 class="text-xl font-bold text-dark mb-6">Booking Summary</h3>

                        <div class="space-y-4 mb-6">
                            @if($bookable)
                                <div class="flex gap-4">
                                    @if(method_exists($bookable, 'getFeaturedImageUrlAttribute') && $bookable->featured_image_url)
                                        <img src="{{ $bookable->featured_image_url }}" alt="{{ $bookable->title ?? $bookable->name }}" class="w-20 h-20 rounded-xl object-cover" loading="lazy">
                                    @elseif(method_exists($bookable, 'getImageUrlAttribute') && $bookable->image_url)
                                        <img src="{{ $bookable->image_url }}" alt="{{ $bookable->title ?? $bookable->name }}" class="w-20 h-20 rounded-xl object-cover" loading="lazy">
                                    @elseif($bookable->featured_image ?? null)
                                        <img src="{{ asset('storage/' . $bookable->featured_image) }}" alt="{{ $bookable->title ?? $bookable->name }}" class="w-20 h-20 rounded-xl object-cover" loading="lazy">
                                    @else
                                        <div class="w-20 h-20 rounded-xl bg-gray-100 flex items-center justify-center">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        </div>
                                    @endif
                                    <div>
                                        <h4 class="font-bold text-dark text-sm">{{ $bookable->title ?? $bookable->name }}</h4>
                                        <p class="text-xs text-dark-400">{{ $bookable->duration ?? '' }}</p>
                                        @if($bookable->destination ?? null)
                                            <p class="text-xs text-dark-400">{{ $bookable->destination->name ?? $bookable->destination }}</p>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <p class="text-sm text-dark-400">No item selected. <a href="{{ route('tours.index') }}" class="text-primary hover:underline">Browse tours</a></p>
                            @endif
                        </div>

                        @if($bookable)
                            <div class="space-y-3 mb-6 pb-6 border-b border-gray-100">
                                <div class="flex justify-between text-sm">
                                    <span class="text-dark-500">Price per person</span>
                                    <span class="text-dark">${{ number_format($bookable->effective_price ?? $bookable->price ?? 0, 2) }}</span>
                                </div>
                                @if($bookable->sale_price ?? null)
                                    <div class="flex justify-between text-sm">
                                        <span class="text-dark-500">Sale Price</span>
                                        <span class="text-green-600">${{ number_format($bookable->sale_price, 2) }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="flex justify-between font-bold text-lg mb-6">
                                <span class="text-dark">Starting from</span>
                                <span class="text-primary">${{ number_format($bookable->effective_price ?? $bookable->price ?? 0, 0) }}</span>
                            </div>
                        @endif

                        <div class="bg-gray-50 rounded-xl p-4">
                            <div class="flex items-center gap-2 text-sm text-dark-500">
                                <svg class="w-5 h-5 text-tertiary" fill="currentColor" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                <span>Secure booking with SSL encryption</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.main>
