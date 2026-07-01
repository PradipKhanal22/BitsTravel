<x-public.layouts.main title="Checkout">
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-primary to-primary-800">
        <div class="container-custom">
            <div class="max-w-2xl">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Secure</span>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Checkout</h1>
                <p class="text-white/80 text-lg">Complete your payment securely.</p>
            </div>
        </div>
    </section>

    <x-public.breadcrumb :items="[['label' => 'Booking', 'href' => route('booking.index')], ['label' => 'Checkout']]" />

    <section class="section-padding">
        <div class="container-custom max-w-4xl">
            <div class="grid lg:grid-cols-2 gap-8">
                {{-- Payment Form --}}
                <div class="bg-white rounded-3xl p-8 shadow-soft">
                    <h3 class="text-xl font-bold text-dark mb-6">Payment Method</h3>
                    
                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <label class="flex items-center gap-3 p-4 border-2 border-primary rounded-xl cursor-pointer flex-1">
                                <input type="radio" name="payment" value="card" checked class="text-primary focus:ring-primary">
                                <span class="font-medium text-dark">Credit Card</span>
                            </label>
                            <label class="flex items-center gap-3 p-4 border-2 border-gray-200 rounded-xl cursor-pointer flex-1 hover:border-gray-300">
                                <input type="radio" name="payment" value="paypal" class="text-primary focus:ring-primary">
                                <span class="font-medium text-dark">PayPal</span>
                            </label>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-dark mb-1">Card Number</label>
                                <input type="text" placeholder="1234 5678 9012 3456" class="input-field">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">Expiry Date</label>
                                    <input type="text" placeholder="MM/YY" class="input-field">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-dark mb-1">CVV</label>
                                    <input type="text" placeholder="123" class="input-field">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-dark mb-1">Cardholder Name</label>
                                <input type="text" placeholder="John Doe" class="input-field">
                            </div>
                        </div>

                        <button type="submit" class="w-full btn-primary text-lg py-4">
                            Pay $1,367
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        </button>
                    </div>
                </div>

                {{-- Order Summary --}}
                <div class="bg-white rounded-3xl p-8 shadow-soft">
                    <h3 class="text-xl font-bold text-dark mb-6">Order Summary</h3>
                    
                    <div class="flex gap-4 mb-6 pb-6 border-b border-gray-100">
                        <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=100&q=80" alt="Bali Tour" class="w-20 h-20 rounded-xl object-cover" loading="lazy">
                        <div>
                            <h4 class="font-bold text-dark">Bali Paradise Escape</h4>
                            <p class="text-sm text-dark-400">6 Days / 5 Nights</p>
                            <p class="text-sm text-dark-400">2 Adults</p>
                        </div>
                    </div>

                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-sm">
                            <span class="text-dark-500">Base Price</span>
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

                    <div class="flex justify-between font-bold text-lg mb-6 pb-6 border-b border-gray-100">
                        <span class="text-dark">Total</span>
                        <span class="text-primary">$1,367</span>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center gap-2 text-sm text-dark-500">
                            <svg class="w-5 h-5 text-tertiary" fill="currentColor" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <span>256-bit SSL encryption</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-dark-500">
                            <svg class="w-5 h-5 text-tertiary" fill="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Secure payment processing</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.main>
