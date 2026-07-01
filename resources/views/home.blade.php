<x-public.layouts.main>
    {{-- Hero Section --}}
    <section class="relative pt-28 lg:pt-32 pb-12">
        {{-- Background --}}
        <div class="absolute top-0 left-0 right-0 bottom-0 lg:bottom-16 overflow-hidden -z-10">
            <img
                src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1920&q=80"
                alt="Travel Background"
                class="w-full h-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-dark/90 via-dark/60 to-transparent"></div>
        </div>

        <div class="container-custom relative z-10">
            {{-- Hero Text --}}
            <div class="max-w-2xl text-white mb-8 lg:mb-12 animate-fade-in-up">
                <span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full text-sm font-medium mb-6">
                    <span class="w-2 h-2 bg-secondary rounded-full animate-pulse"></span>
                    Best Travel Agency of the Year
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-4l font-bold mb-6 leading-tight">
                    Explore More, <br class="hidden md:block">
                    <span class="text-secondary">Travel Better</span>
                </h1>
                <p class="text-lg text-white/80 mb-8 max-w-xl">
                    Discover amazing places with exclusive deals on flights, hotels, and tour packages.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('tours.index') }}" class="btn-secondary px-6 py-2 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-center">
                        Explore Now
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Floating Booking Form --}}
            <div class="bg-white rounded-3xl p-6 md:p-8 shadow-2xl border border-gray-100 animate-fade-in-up transition-all duration-300 max-w-6xl mx-auto">
                <div x-data="{ activeTab: 'flights' }">
                    {{-- Tabs --}}
                    <div class="flex flex-wrap items-center gap-4 md:gap-8 border-b border-gray-100 mb-6 pb-0 overflow-x-auto scrollbar-hide">
                        <button
                            @click="activeTab = 'flights'"
                            class="relative pb-4 text-sm font-semibold transition-colors flex items-center gap-2 whitespace-nowrap"
                            :class="activeTab === 'flights' ? 'text-primary' : 'text-gray-500 hover:text-dark'"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
                            Flights
                            <span class="absolute bottom-0 left-0 w-full h-[3px] bg-primary transition-transform duration-300 origin-left rounded-t-full" :class="activeTab === 'flights' ? 'scale-x-100' : 'scale-x-0'"></span>
                        </button>

                        <button
                            @click="activeTab = 'hotels'"
                            class="relative pb-4 text-sm font-semibold transition-colors flex items-center gap-2 whitespace-nowrap"
                            :class="activeTab === 'hotels' ? 'text-primary' : 'text-gray-500 hover:text-dark'"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                            Hotels
                            <span class="absolute bottom-0 left-0 w-full h-[3px] bg-primary transition-transform duration-300 origin-left rounded-t-full" :class="activeTab === 'hotels' ? 'scale-x-100' : 'scale-x-0'"></span>
                        </button>

                        <button
                            @click="activeTab = 'tours'"
                            class="relative pb-4 text-sm font-semibold transition-colors flex items-center gap-2 whitespace-nowrap"
                            :class="activeTab === 'tours' ? 'text-primary' : 'text-gray-500 hover:text-dark'"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            Tours
                            <span class="absolute bottom-0 left-0 w-full h-[3px] bg-primary transition-transform duration-300 origin-left rounded-t-full" :class="activeTab === 'tours' ? 'scale-x-100' : 'scale-x-0'"></span>
                        </button>

                        <button
                            @click="activeTab = 'activities'"
                            class="relative pb-4 text-sm font-semibold transition-colors flex items-center gap-2 whitespace-nowrap"
                            :class="activeTab === 'activities' ? 'text-primary' : 'text-gray-500 hover:text-dark'"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            Activities
                            <span class="absolute bottom-0 left-0 w-full h-[3px] bg-primary transition-transform duration-300 origin-left rounded-t-full" :class="activeTab === 'activities' ? 'scale-x-100' : 'scale-x-0'"></span>
                        </button>

                        <button
                            @click="activeTab = 'visa'"
                            class="relative pb-4 text-sm font-semibold transition-colors flex items-center gap-2 whitespace-nowrap"
                            :class="activeTab === 'visa' ? 'text-primary' : 'text-gray-500 hover:text-dark'"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            Visa
                            <span class="absolute bottom-0 left-0 w-full h-[3px] bg-primary transition-transform duration-300 origin-left rounded-t-full" :class="activeTab === 'visa' ? 'scale-x-100' : 'scale-x-0'"></span>
                        </button>
                    </div>

                    {{-- Form Contents container --}}
                    <div class="relative min-h-[120px]">

                        {{-- Flights Form --}}
                        <div x-show="activeTab === 'flights'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                            <form>
                                <div class="flex gap-6 mb-4">
                                    <label class="flex items-center gap-2 text-sm font-medium text-dark-600 cursor-pointer group">
                                        <input type="radio" name="trip-type" value="one-way" class="text-primary focus:ring-primary w-4 h-4 transition-all">
                                        <span class="group-hover:text-primary transition-colors">One Way</span>
                                    </label>
                                    <label class="flex items-center gap-2 text-sm font-medium text-dark-600 cursor-pointer group">
                                        <input type="radio" name="trip-type" value="round-trip" checked class="text-primary focus:ring-primary w-4 h-4 transition-all">
                                        <span class="group-hover:text-primary transition-colors">Round Trip</span>
                                    </label>
                                    <label class="flex items-center gap-2 text-sm font-medium text-dark-600 cursor-pointer group">
                                        <input type="radio" name="trip-type" value="multi-city" class="text-primary focus:ring-primary w-4 h-4 transition-all">
                                        <span class="group-hover:text-primary transition-colors">Multi City</span>
                                    </label>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">From</label>
                                        <input type="text" placeholder="New York (NYC)" class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">To</label>
                                        <input type="text" placeholder="Paris (PAR)" class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Depart</label>
                                        <input type="date" class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Return</label>
                                        <input type="date" class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Passengers</label>
                                        <select class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                            <option>1 Passenger</option>
                                            <option>2 Passengers</option>
                                            <option>3 Passengers</option>
                                            <option>4+ Passengers</option>
                                        </select>
                                    </div>
                                    <div class="lg:col-span-1">
                                        <button type="submit" class="w-full bg-primary hover:bg-primary-600 text-white font-semibold rounded-xl px-4 h-[50px] transition-all hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                            Search <span class="hidden lg:hidden xl:inline">Flights</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- Hotels Form --}}
                        <div x-show="activeTab === 'hotels'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                            <form>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4 items-end mt-8">
                                    <div class="lg:col-span-2">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Destination</label>
                                        <input type="text" placeholder="Where are you going?" class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Check In</label>
                                        <input type="date" class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Check Out</label>
                                        <input type="date" class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="lg:col-span-1 grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-500 mb-1">Rooms</label>
                                            <select class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-2 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3+</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-500 mb-1">Guests</label>
                                            <select class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-2 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3+</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="lg:col-span-1">
                                        <button type="submit" class="w-full bg-primary hover:bg-primary-600 text-white font-semibold rounded-xl px-4 h-[50px] transition-all hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                            Search <span class="hidden lg:hidden xl:inline">Hotels</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- Tours Form --}}
                        <div x-show="activeTab === 'tours'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                            <form>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end mt-8">
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Destination</label>
                                        <input type="text" placeholder="Where to?" class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Tour Type</label>
                                        <select class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                            <option>Adventure</option>
                                            <option>Cultural</option>
                                            <option>Beach</option>
                                            <option>Luxury</option>
                                        </select>
                                    </div>
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Budget</label>
                                        <select class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                            <option>$0 - $500</option>
                                            <option>$500 - $1000</option>
                                            <option>$1000 - $2000</option>
                                            <option>$2000+</option>
                                        </select>
                                    </div>
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Travel Date</label>
                                        <input type="date" class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="lg:col-span-1">
                                        <button type="submit" class="w-full bg-primary hover:bg-primary-600 text-white font-semibold rounded-xl px-4 h-[50px] transition-all hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                            Search <span class="hidden lg:hidden xl:inline">Tours</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- Activities Form --}}
                        <div x-show="activeTab === 'activities'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                            <form>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 items-end mt-8">
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Destination</label>
                                        <input type="text" placeholder="Where are you going?" class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Activity Type</label>
                                        <select class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                            <option>Water Sports</option>
                                            <option>Hiking</option>
                                            <option>Sightseeing</option>
                                            <option>Food & Drinks</option>
                                        </select>
                                    </div>
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Date</label>
                                        <input type="date" class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="lg:col-span-1">
                                        <button type="submit" class="w-full bg-primary hover:bg-primary-600 text-white font-semibold rounded-xl px-4 h-[50px] transition-all hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                            Search Activities
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- Visa Form --}}
                        <div x-show="activeTab === 'visa'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                            <form>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 items-end mt-8">
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Nationality</label>
                                        <input type="text" placeholder="Your nationality" class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Destination</label>
                                        <input type="text" placeholder="Travel to" class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Travel Date</label>
                                        <input type="date" class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="lg:col-span-1">
                                        <button type="submit" class="w-full bg-primary hover:bg-primary-600 text-white font-semibold rounded-xl px-4 h-[50px] transition-all hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                            Check Visa
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section class="py-12 bg-white border-b border-gray-100">
        <div class="container-custom">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="flex items-center gap-4 p-4">
                    <div class="w-14 h-14 bg-primary-50 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-dark text-sm">Best Price Guarantee</h4>
                        <p class="text-xs text-dark-400">Get the best deals for your trips</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-4">
                    <div class="w-14 h-14 bg-tertiary-50 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-tertiary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-dark text-sm">24/7 Customer Support</h4>
                        <p class="text-xs text-dark-400">We're here to help you anytime</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-4">
                    <div class="w-14 h-14 bg-secondary-50 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-dark text-sm">Easy & Secure Booking</h4>
                        <p class="text-xs text-dark-400">Book with confidence in minutes</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-4">
                    <div class="w-14 h-14 bg-primary-50 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-dark text-sm">Trusted by Millions</h4>
                        <p class="text-xs text-dark-400">Join thousands of happy travelers</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Popular Destinations --}}
    <section class="section-padding">
        <div class="container-custom">
            <x-public.section-title
                subtitle="Popular Destinations"
                title="Top Places Around the World"
            >
                Handpicked destinations loved by travelers. Where will your next adventure take you?
            </x-public.section-title>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                <x-public.destination-card
                    image="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=600&q=80"
                    title="Bali"
                    country="Indonesia"
                    tours="32 Tours"
                    href="#"
                />
                <x-public.destination-card
                    image="https://images.unsplash.com/photo-1531366936337-7c912a4589a7?w=600&q=80"
                    title="Swiss Alps"
                    country="Switzerland"
                    tours="18 Tours"
                    href="#"
                />
                <x-public.destination-card
                    image="https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?w=600&q=80"
                    title="Santorini"
                    country="Greece"
                    tours="24 Tours"
                    href="#"
                />
                <x-public.destination-card
                    image="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=600&q=80"
                    title="Dubai"
                    country="UAE"
                    tours="28 Tours"
                    href="#"
                />
                <x-public.destination-card
                    image="https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=600&q=80"
                    title="Kyoto"
                    country="Japan"
                    tours="21 Tours"
                    href="#"
                />
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('destinations.index') }}" class="btn-outline">
                    View All Destinations
                </a>
            </div>
        </div>
    </section>

    {{-- Tour Categories --}}
    <section class="section-padding bg-white">
        <div class="container-custom">
            <x-public.section-title
                subtitle="Discover by Experience"
                title="Find Your Perfect Tour"
            >
                From relaxing getaways to thrilling adventures, we have the perfect tour for you.
            </x-public.section-title>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                <a href="#" class="text-center p-6 rounded-2xl border border-gray-100 hover:border-primary-200 hover:shadow-soft transition-all duration-300 group">
                    <div class="w-16 h-16 mx-auto mb-4 bg-tertiary-50 rounded-2xl flex items-center justify-center group-hover:bg-tertiary group-hover:scale-110 transition-all duration-300">
                        <svg class="w-8 h-8 text-tertiary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-dark group-hover:text-primary transition-colors">Beach Holidays</h4>
                    <p class="text-xs text-dark-400 mt-1">Relax on the world's most beautiful beaches</p>
                </a>

                <a href="#" class="text-center p-6 rounded-2xl border border-gray-100 hover:border-primary-200 hover:shadow-soft transition-all duration-300 group">
                    <div class="w-16 h-16 mx-auto mb-4 bg-secondary-50 rounded-2xl flex items-center justify-center group-hover:bg-secondary group-hover:scale-110 transition-all duration-300">
                        <svg class="w-8 h-8 text-secondary group-hover:text-dark transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-dark group-hover:text-primary transition-colors">Adventure</h4>
                    <p class="text-xs text-dark-400 mt-1">Thrilling activities and exploration</p>
                </a>

                <a href="#" class="text-center p-6 rounded-2xl border border-gray-100 hover:border-primary-200 hover:shadow-soft transition-all duration-300 group">
                    <div class="w-16 h-16 mx-auto mb-4 bg-primary-50 rounded-2xl flex items-center justify-center group-hover:bg-primary group-hover:scale-110 transition-all duration-300">
                        <svg class="w-8 h-8 text-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-dark group-hover:text-primary transition-colors">Cultural Tours</h4>
                    <p class="text-xs text-dark-400 mt-1">Explore history, heritage & more</p>
                </a>

                <a href="#" class="text-center p-6 rounded-2xl border border-gray-100 hover:border-primary-200 hover:shadow-soft transition-all duration-300 group">
                    <div class="w-16 h-16 mx-auto mb-4 bg-green-50 rounded-2xl flex items-center justify-center group-hover:bg-green-500 group-hover:scale-110 transition-all duration-300">
                        <svg class="w-8 h-8 text-green-500 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-dark group-hover:text-primary transition-colors">Family Friendly</h4>
                    <p class="text-xs text-dark-400 mt-1">Trips designed for unforgettable moments</p>
                </a>

                <a href="#" class="text-center p-6 rounded-2xl border border-gray-100 hover:border-primary-200 hover:shadow-soft transition-all duration-300 group">
                    <div class="w-16 h-16 mx-auto mb-4 bg-purple-50 rounded-2xl flex items-center justify-center group-hover:bg-purple-500 group-hover:scale-110 transition-all duration-300">
                        <svg class="w-8 h-8 text-purple-500 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-dark group-hover:text-primary transition-colors">Luxury Escapes</h4>
                    <p class="text-xs text-dark-400 mt-1">Indulge in comfort and luxury</p>
                </a>
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('tours.index') }}" class="btn-outline">
                    Explore All Tours
                </a>
            </div>
        </div>
    </section>

    {{-- Exclusive Deals --}}
    <section class="section-padding bg-gray-50">
        <div class="container-custom">
            <x-public.section-title
                subtitle="Special Offers"
                title="Exclusive Deals Just For You"
            >
                Grab the best travel deals and save more on your dream vacations.
            </x-public.section-title>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <x-public.offer-card
                    image="https://images.unsplash.com/photo-1512100356356-de1b84283e18?w=600&q=80"
                    title="Maldives Escape"
                    duration="4 Days / 3 Nights"
                    price="499"
                    originalPrice="699"
                    discount="30"
                    rating="4.9"
                    href="#"
                />
                <x-public.offer-card
                    image="https://images.unsplash.com/photo-1499856871958-5b9627545d1a?w=600&q=80"
                    title="Europe Delight"
                    duration="6 Days / 5 Nights"
                    price="899"
                    originalPrice="1099"
                    discount="20"
                    rating="4.8"
                    href="#"
                />
                <x-public.offer-card
                    image="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=600&q=80"
                    title="Dubai Adventure"
                    duration="5 Days / 4 Nights"
                    price="599"
                    originalPrice="799"
                    discount="25"
                    rating="4.7"
                    href="#"
                />
            </div>
        </div>
    </section>

    {{-- Newsletter Banner --}}
    <section class="section-padding bg-gray-50 pt-0">
        <div class="container-custom">
            <div class="bg-primary rounded-[2rem] relative overflow-hidden flex flex-col md:flex-row items-center justify-between px-8 py-12 md:px-16 md:py-16 shadow-2xl">

                {{-- Abstract BG elements --}}
                <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-white/5 blur-3xl pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-secondary/10 blur-3xl pointer-events-none"></div>

                {{-- Content --}}
                <div class="relative z-10 w-full md:w-1/2 lg:w-3/5 mb-8 md:mb-0">
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-4 leading-tight tracking-tight">
                        Get Exclusive Travel Deals<br>Straight to Your Inbox
                    </h2>
                    <p class="text-white/90 text-sm md:text-base lg:text-lg mb-8 max-w-md">
                        Subscribe to our newsletter and never miss a great deal!
                    </p>
                    <form class="flex items-center bg-white rounded-full p-1.5 md:p-2 max-w-xl shadow-xl">
                        <input type="email" placeholder="Enter your email address" class="flex-1 bg-transparent border-none text-dark px-4 md:px-6 py-2 md:py-3 outline-none focus:ring-0 text-sm md:text-base placeholder-gray-400" required>
                        <button type="submit" class="bg-secondary hover:bg-secondary-600 text-dark font-bold py-3 md:py-4 px-8 md:px-10 rounded-full transition-colors whitespace-nowrap shadow-sm text-sm md:text-base">
                            Subscribe
                        </button>
                    </form>
                </div>

                {{-- Decorative Plane SVG --}}
                <div class="hidden lg:block absolute top-[20%] right-[38%] z-20 pointer-events-none">
                    <svg width="250" height="90" viewBox="0 0 250 90" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0 75 C 40 75, 50 20, 80 20 C 110 20, 110 80, 150 80 C 190 80, 200 40, 240 25" stroke="white" stroke-opacity="0.7" stroke-width="2.5" stroke-dasharray="6 8" stroke-linecap="round"/>
                        <g transform="translate(240, 20) rotate(15)">
                            <path d="M21.9 14.1L27.6 12L24.6 26.2C24.3 27.7 22.8 28.5 21.4 28.2L18.7 27.4C17.3 27.1 16.7 25.6 17.1 24.3L18.3 18L0.9 13C-0.4 12.6 -0.1 10.6 1.3 10.5L15.4 9L18.6 1.8C19.2 0.4 20.8 -0.3 22.2 0.1C23.7 0.6 24.3 2.2 23.8 3.7L21.9 14.1Z" fill="white"/>
                        </g>
                    </svg>
                </div>

                {{-- Decoration / Image --}}
                <div class="relative z-10 w-full md:w-1/2 lg:w-2/5 flex justify-end">
                    <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=600&q=80" alt="Travel Newsletter" class="w-full max-w-[360px] rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.4)] object-cover h-[280px] transform hover:scale-105 transition-transform duration-500">
                </div>

            </div>
        </div>
    </section>

    {{-- Best Travel Packages --}}
    <section class="section-padding">
        <div class="container-custom">
            <x-public.section-title
                subtitle="Handpicked for You"
                title="Best Travel Packages"
            >
                Choose from our most popular travel packages and make your trip unforgettable.
            </x-public.section-title>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <x-public.package-card
                    image="https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?w=600&q=80"
                    title="Thailand Getaway"
                    duration="5 Days / 4 Nights"
                    price="699"
                    :includes="['Flights', 'Hotel', 'Tours']"
                    href="#"
                />
                <x-public.package-card
                    image="https://images.unsplash.com/photo-1503614472-8c93d56e92ce?w=600&q=80"
                    title="Canada Explorer"
                    duration="7 Days / 6 Nights"
                    price="999"
                    :includes="['Flights', 'Hotel', 'Visa']"
                    href="#"
                />
                <x-public.package-card
                    image="https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=600&q=80"
                    title="Singapore City Tour"
                    duration="4 Days / 3 Nights"
                    price="799"
                    :includes="['Flights', 'Hotel']"
                    href="#"
                />
            </div>
        </div>
    </section>

    {{-- Stats Section --}}
    <section class="py-16 gradient-primary relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-1/4 w-64 h-64 bg-white rounded-full"></div>
            <div class="absolute bottom-0 right-1/4 w-48 h-48 bg-white rounded-full"></div>
        </div>
        <div class="container-custom relative z-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <x-public.counter
                    icon="<svg class='w-8 h-8' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'></path></svg>"
                    title="Years of Experience"
                    value="10"
                    suffix="+"
                />
                <x-public.counter
                    icon="<svg class='w-8 h-8' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'></path></svg>"
                    title="Happy Travelers"
                    value="500"
                    suffix="K+"
                />
                <x-public.counter
                    icon="<svg class='w-8 h-8' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z'></path></svg>"
                    title="Top Destinations"
                    value="150"
                    suffix="+"
                />
                <x-public.counter
                    icon="<svg class='w-8 h-8' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z'></path></svg>"
                    title="Support"
                    value="24"
                    suffix="/7"
                />
            </div>
        </div>
    </section>

    {{-- Why Choose Us --}}
    <section class="section-padding">
        <div class="container-custom">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                {{-- Left Content --}}
                <div>
                    <span class="inline-block text-sm font-semibold text-primary uppercase tracking-wider mb-3">Why Travel With Us</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-dark mb-6">
                        We Make Travel Easy & Memorable
                    </h2>
                    <p class="text-dark-500 mb-8">
                        Our mission is to make your travel experience smooth, affordable, and unforgettable.
                    </p>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-dark mb-1">Best Price Guarantee</h4>
                                <p class="text-sm text-dark-400">Get the best deals always</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-secondary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-dark mb-1">Handpicked Hotels</h4>
                                <p class="text-sm text-dark-400">Comfortable stays worldwide</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-tertiary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-tertiary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-dark mb-1">Safe & Secure Booking</h4>
                                <p class="text-sm text-dark-400">Your safety is our priority</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-dark mb-1">Customizable Tours</h4>
                                <p class="text-sm text-dark-400">Travel your way, your style</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Images --}}
                <div class="relative">
                    <div class="relative z-10">
                        <img
                            src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=600&q=80"
                            alt="Travel Experience"
                            class="rounded-3xl shadow-large w-full"
                            loading="lazy"
                        >
                    </div>
                    <div class="absolute -top-6 -right-6 w-32 h-32 bg-secondary rounded-3xl -z-10"></div>
                    <div class="absolute -bottom-6 -left-6 w-48 h-48 bg-primary-100 rounded-3xl -z-10"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="section-padding bg-gray-50">
        <div class="container-custom">
            <x-public.section-title
                subtitle="What Travelers Say"
                title="Trusted by Thousands"
            >
                Real stories from happy travelers who explored the world with us.
            </x-public.section-title>

            <div class="grid md:grid-cols-3 gap-8">
                <x-public.testimonial-card
                    avatar="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&q=80"
                    name="Sarah Johnson"
                    location="United States"
                    :rating="5"
                    text="The trip to Bali was amazing! Everything was perfectly organized and stress-free."
                />
                <x-public.testimonial-card
                    avatar="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=80"
                    name="Michael Brown"
                    location="Canada"
                    :rating="5"
                    text="Excellent service and great prices. I will definitely book again!"
                />
                <x-public.testimonial-card
                    avatar="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&q=80"
                    name="Emma Davis"
                    location="Australia"
                    :rating="5"
                    text="Our family trip to Europe was unforgettable. Highly recommended!"
                />
            </div>
        </div>
    </section>

    {{-- CTA Banner --}}
    <x-public.cta-banner
        title="Ready to Take Off?"
        description="Let's Make Your Dream Trip Happen Today!"
        buttonText="Book Your Trip Now"
        buttonHref="{{ route('booking.index') }}"
    />

    {{-- Blog Section --}}
    <section class="section-padding">
        <div class="container-custom">
            <x-public.section-title
                subtitle="Travel Tips & News"
                title="Stay Inspired"
            >
                Read the latest travel tips, guides, and stories from around the world.
            </x-public.section-title>

            <div class="grid md:grid-cols-3 gap-8">
                <x-public.blog-card
                    image="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=600&q=80"
                    title="Top 10 Beaches You Must Visit in 2025"
                    excerpt="Discover the most beautiful beaches around the world that should be on your bucket list."
                    date="May 18, 2025"
                    category="Travel Tips"
                    author="Admin"
                    href="#"
                />
                <x-public.blog-card
                    image="https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=600&q=80"
                    title="How to Pack Smart for Any Trip"
                    excerpt="Expert packing tips to help you travel light while having everything you need."
                    date="May 15, 2025"
                    category="Guides"
                    author="Admin"
                    href="#"
                />
                <x-public.blog-card
                    image="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&q=80"
                    title="Best Budget Destinations for 2025"
                    excerpt="Explore affordable travel destinations that offer incredible experiences without breaking the bank."
                    date="May 10, 2025"
                    category="Destinations"
                    author="Admin"
                    href="#"
                />
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('blog.index') }}" class="btn-outline">
                    View All Articles
                </a>
            </div>
        </div>
    </section>

    {{-- Newsletter --}}
    <x-public.newsletter />
</x-public.layouts.main>
