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
                    <form class="bg-white rounded-3xl p-8 shadow-soft space-y-8">
                        <div>
                            <h3 class="text-xl font-bold text-dark mb-6 flex items-center gap-3">
                                <span class="w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center text-sm">1</span>
                                Personal Information
                            </h3>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">First Name</label>
                                    <input type="text" placeholder="John" class="input-field">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">Last Name</label>
                                    <input type="text" placeholder="Doe" class="input-field">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">Email</label>
                                    <input type="email" placeholder="john@example.com" class="input-field">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">Phone</label>
                                    <input type="tel" placeholder="+1 (555) 123-4567" class="input-field">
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
                                    <input type="text" placeholder="Where are you going?" class="input-field">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">Number of Travelers</label>
                                    <select class="input-field">
                                        <option>1 Traveler</option>
                                        <option>2 Travelers</option>
                                        <option>3 Travelers</option>
                                        <option>4+ Travelers</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">Travel Date</label>
                                    <input type="date" class="input-field">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">Return Date</label>
                                    <input type="date" class="input-field">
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
                                <textarea rows="4" placeholder="Any special requirements or requests..." class="input-field resize-none"></textarea>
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
                            <div class="flex gap-4">
                                <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=100&q=80" alt="Bali Tour" class="w-20 h-20 rounded-xl object-cover" loading="lazy">
                                <div>
                                    <h4 class="font-bold text-dark text-sm">Bali Paradise Escape</h4>
                                    <p class="text-xs text-dark-400">6 Days / 5 Nights</p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3 mb-6 pb-6 border-b border-gray-100">
                            <div class="flex justify-between text-sm">
                                <span class="text-dark-500">Base Price (2 adults)</span>
                                <span class="text-dark">$1,198</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-dark-500">Taxes & Fees</span>
                                <span class="text-dark">$120</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-dark-500">Travel Insurance</span>
                                <span class="text-dark">$49</span>
                            </div>
                        </div>

                        <div class="flex justify-between font-bold text-lg mb-6">
                            <span class="text-dark">Total</span>
                            <span class="text-primary">$1,367</span>
                        </div>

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
