<x-public.layouts.main>
    {{-- Hero Section --}}
    <section class="relative min-h-[70vh] md:min-h-[80vh] lg:min-h-[85vh] flex flex-col justify-center overflow-hidden pt-2 pb-0">
        {{-- Background Image --}}
        <div class="absolute inset-0 -z-20">
            <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1920&q=80" alt="Travel Background"
                class="w-full h-full object-cover object-center">
        </div>

        {{-- Gradient Overlay for Text Readability --}}
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-dark/95 via-dark/70 to-dark/20"></div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-dark/40 via-transparent to-transparent"></div>

        {{-- Airplane Flight Path Animation --}}
        <div class="absolute inset-0 -z-5 overflow-hidden pointer-events-none">
            <svg class="absolute w-full h-full" viewBox="0 0 1440 800" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M-100 600 Q 400 200, 800 350 T 1540 150" stroke="rgba(255,255,255,0.08)" stroke-width="1.5"
                    stroke-dasharray="8 6" fill="none" />
            </svg>
            {{-- Animated Airplane --}}
            <div class="absolute airplane-path">
                <svg class="w-8 h-8 text-white/30 transform -rotate-45" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z" />
                </svg>
            </div>
            {{-- Floating Travel Icons --}}
            <div class="absolute top-[15%] right-[20%] animate-float opacity-20">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="absolute top-[30%] right-[35%] animate-float opacity-15" style="animation-delay: 2s;">
                <svg class="w-6 h-6 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                </svg>
            </div>
            <div class="absolute top-[50%] right-[10%] animate-float opacity-10" style="animation-delay: 4s;">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" />
                </svg>
            </div>
        </div>

        <div class="container-custom relative z-10 pb-4 lg:pb-8">
            <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center mb-4 lg:mb-6">
                {{-- Left Content --}}
                <div class="text-white animate-fade-in-up">
                    {{-- Premium Badge --}}
                    <span
                        class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/15 px-4 py-2 rounded-full text-sm font-medium mb-6">
                        <svg class="w-4 h-4 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                        </svg>
                        Best Travel Agency of the Year
                    </span>

                    {{-- Main Headline --}}
                    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-4xl font-bold mb-4 md:mb-5 leading-[1.1] tracking-tight">
                        Explore More, <br class="hidden md:block">
                        <span class="text-secondary">Travel Better</span>
                    </h1>

                    {{-- Description --}}
                    <p class="text-sm sm:text-base lg:text-lg text-white/70 mb-6 md:mb-8 max-w-lg leading-relaxed">
                        Discover amazing places with exclusive deals on flights, hotels, and tour packages.
                    </p>

                    {{-- Trust Features --}}
                    <div class="flex flex-wrap items-center gap-4 md:gap-5 lg:gap-6">
                        <div class="flex items-center gap-2 md:gap-2.5">
                            <div
                                class="w-9 h-9 md:w-10 md:h-10 rounded-full bg-white/10 backdrop-blur-sm flex items-center justify-center">
                                <svg class="w-4 h-4 md:w-5 md:h-5 text-secondary" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs md:text-sm font-semibold text-white">Best Price</p>
                                <p class="text-[10px] md:text-xs text-white/50">Guaranteed</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 md:gap-2.5">
                            <div
                                class="w-9 h-9 md:w-10 md:h-10 rounded-full bg-white/10 backdrop-blur-sm flex items-center justify-center">
                                <svg class="w-4 h-4 md:w-5 md:h-5 text-secondary" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs md:text-sm font-semibold text-white">Safe & Secure</p>
                                <p class="text-[10px] md:text-xs text-white/50">Book with confidence</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 md:gap-2.5">
                            <div
                                class="w-9 h-9 md:w-10 md:h-10 rounded-full bg-white/10 backdrop-blur-sm flex items-center justify-center">
                                <svg class="w-4 h-4 md:w-5 md:h-5 text-secondary" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs md:text-sm font-semibold text-white">24/7 Support</p>
                                <p class="text-[10px] md:text-xs text-white/50">We're here to help</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right - Floating Promo Card --}}
                <div class="hidden lg:flex justify-end items-center animate-fade-in-up" style="animation-delay: 0.2s;">
                    <div
                        class="w-80 bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl p-5 shadow-2xl mt-8">
                        <div class="relative mb-4 rounded-2xl overflow-hidden h-40">
                            <img src="https://images.unsplash.com/photo-1573843981267-be1999ff37cd?w=600&q=80"
                                alt="Summer Getaway" class="w-full h-full object-cover">
                            <div
                                class="absolute top-3 left-3 bg-secondary text-dark text-xs font-bold px-3 py-1 rounded-full">
                                30% OFF</div>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-1">Summer Getaway</h3>
                        <p class="text-sm text-white/60 mb-3">Escape to paradise with special offers on beach resorts.
                        </p>
                        <div class="flex items-center justify-between">
                            <a href="#"
                                class="inline-flex items-center gap-2 bg-white text-dark text-sm font-semibold px-4 py-2 rounded-full hover:bg-secondary hover:text-dark transition-all duration-300">
                                Explore Deals
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </a>
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                </svg>
                                <span class="text-sm font-semibold text-white">4.9</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Floating Booking Form --}}
    <section class="relative z-20 -mt-12 md:-mt-16 lg:-mt-24 mb-4 px-4 md:px-0">
        <div class="container-custom">
            <div
                class="bg-white/95 backdrop-blur-xl rounded-3xl p-4 sm:p-6 md:p-8 shadow-2xl border border-gray-100 max-w-6xl mx-auto">
                <div x-data="{ activeTab: 'flights' }">
                    {{-- Tabs --}}
                    <div
                        class="flex items-center gap-3 md:gap-8 border-b border-gray-100 mb-4 md:mb-6 pb-0 overflow-x-auto scrollbar-hide">
                        <button @click="activeTab = 'flights'"
                            class="relative pb-3 md:pb-4 text-xs md:text-sm font-semibold transition-colors flex items-center gap-1.5 md:gap-2 whitespace-nowrap"
                            :class="activeTab === 'flights' ? 'text-primary' : 'text-gray-500 hover:text-dark'">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                            Flights
                            <span
                                class="absolute bottom-0 left-0 w-full h-[3px] bg-primary transition-transform duration-300 origin-left rounded-t-full"
                                :class="activeTab === 'flights' ? 'scale-x-100' : 'scale-x-0'"></span>
                        </button>

                        <button @click="activeTab = 'hotels'"
                            class="relative pb-3 md:pb-4 text-xs md:text-sm font-semibold transition-colors flex items-center gap-1.5 md:gap-2 whitespace-nowrap"
                            :class="activeTab === 'hotels' ? 'text-primary' : 'text-gray-500 hover:text-dark'">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            Hotels
                            <span
                                class="absolute bottom-0 left-0 w-full h-[3px] bg-primary transition-transform duration-300 origin-left rounded-t-full"
                                :class="activeTab === 'hotels' ? 'scale-x-100' : 'scale-x-0'"></span>
                        </button>

                        <button @click="activeTab = 'tours'"
                            class="relative pb-3 md:pb-4 text-xs md:text-sm font-semibold transition-colors flex items-center gap-1.5 md:gap-2 whitespace-nowrap"
                            :class="activeTab === 'tours' ? 'text-primary' : 'text-gray-500 hover:text-dark'">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Tours
                            <span
                                class="absolute bottom-0 left-0 w-full h-[3px] bg-primary transition-transform duration-300 origin-left rounded-t-full"
                                :class="activeTab === 'tours' ? 'scale-x-100' : 'scale-x-0'"></span>
                        </button>

                        <button @click="activeTab = 'activities'"
                            class="relative pb-3 md:pb-4 text-xs md:text-sm font-semibold transition-colors flex items-center gap-1.5 md:gap-2 whitespace-nowrap"
                            :class="activeTab === 'activities' ? 'text-primary' : 'text-gray-500 hover:text-dark'">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Activities
                            <span
                                class="absolute bottom-0 left-0 w-full h-[3px] bg-primary transition-transform duration-300 origin-left rounded-t-full"
                                :class="activeTab === 'activities' ? 'scale-x-100' : 'scale-x-0'"></span>
                        </button>

                        <button @click="activeTab = 'visa'"
                            class="relative pb-3 md:pb-4 text-xs md:text-sm font-semibold transition-colors flex items-center gap-1.5 md:gap-2 whitespace-nowrap"
                            :class="activeTab === 'visa' ? 'text-primary' : 'text-gray-500 hover:text-dark'">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Visa
                            <span
                                class="absolute bottom-0 left-0 w-full h-[3px] bg-primary transition-transform duration-300 origin-left rounded-t-full"
                                :class="activeTab === 'visa' ? 'scale-x-100' : 'scale-x-0'"></span>
                        </button>
                    </div>

                    {{-- Form Contents container --}}
                    <div class="relative min-h-[120px]">

                        {{-- Flights Form --}}
                        <div x-show="activeTab === 'flights'" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                            <form>
                                <div class="flex flex-wrap gap-4 md:gap-6 mb-4">
                                    <label
                                        class="flex items-center gap-2 text-sm font-medium text-dark-600 cursor-pointer group">
                                        <input type="radio" name="trip-type" value="one-way"
                                            class="text-primary focus:ring-primary w-4 h-4 transition-all">
                                        <span class="group-hover:text-primary transition-colors">One Way</span>
                                    </label>
                                    <label
                                        class="flex items-center gap-2 text-sm font-medium text-dark-600 cursor-pointer group">
                                        <input type="radio" name="trip-type" value="round-trip" checked
                                            class="text-primary focus:ring-primary w-4 h-4 transition-all">
                                        <span class="group-hover:text-primary transition-colors">Round Trip</span>
                                    </label>
                                    <label
                                        class="flex items-center gap-2 text-sm font-medium text-dark-600 cursor-pointer group">
                                        <input type="radio" name="trip-type" value="multi-city"
                                            class="text-primary focus:ring-primary w-4 h-4 transition-all">
                                        <span class="group-hover:text-primary transition-colors">Multi City</span>
                                    </label>
                                </div>
                                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 md:gap-4 items-end">
                                    <div class="col-span-2 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">From</label>
                                        <input type="text" placeholder="New York (NYC)"
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="col-span-2 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">To</label>
                                        <input type="text" placeholder="Paris (PAR)"
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="col-span-1 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Depart</label>
                                        <input type="date"
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="col-span-1 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Return</label>
                                        <input type="date"
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="col-span-1 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Passengers</label>
                                        <select
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                            <option>1 Passenger</option>
                                            <option>2 Passengers</option>
                                            <option>3 Passengers</option>
                                            <option>4+ Passengers</option>
                                        </select>
                                    </div>
                                    <div class="col-span-2 md:col-span-1 lg:col-span-1">
                                        <button type="submit"
                                            class="w-full bg-primary hover:bg-primary-600 text-white font-semibold rounded-xl px-4 h-[44px] md:h-[50px] transition-all hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                            Search <span class="hidden lg:hidden xl:inline">Flights</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- Hotels Form --}}
                        <div x-show="activeTab === 'hotels'" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                            <form>
                                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 md:gap-4 items-end mt-6 md:mt-8">
                                    <div class="col-span-2 md:col-span-2 lg:col-span-2">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Destination</label>
                                        <input type="text" placeholder="Where are you going?"
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="col-span-1 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Check In</label>
                                        <input type="date"
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="col-span-1 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Check Out</label>
                                        <input type="date"
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="col-span-2 md:col-span-1 lg:col-span-1 grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-500 mb-1">Rooms</label>
                                            <select
                                                class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-2 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3+</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-500 mb-1">Guests</label>
                                            <select
                                                class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-2 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3+</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-span-2 md:col-span-1 lg:col-span-1">
                                        <button type="submit"
                                            class="w-full bg-primary hover:bg-primary-600 text-white font-semibold rounded-xl px-4 h-[44px] md:h-[50px] transition-all hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                            Search <span class="hidden lg:hidden xl:inline">Hotels</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- Tours Form --}}
                        <div x-show="activeTab === 'tours'" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                            <form>
                                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 md:gap-4 items-end mt-6 md:mt-8">
                                    <div class="col-span-2 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Destination</label>
                                        <input type="text" placeholder="Where to?"
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="col-span-1 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Tour Type</label>
                                        <select
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                            <option>Adventure</option>
                                            <option>Cultural</option>
                                            <option>Beach</option>
                                            <option>Luxury</option>
                                        </select>
                                    </div>
                                    <div class="col-span-1 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Budget</label>
                                        <select
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                            <option>$0 - $500</option>
                                            <option>$500 - $1000</option>
                                            <option>$1000 - $2000</option>
                                            <option>$2000+</option>
                                        </select>
                                    </div>
                                    <div class="col-span-1 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Travel Date</label>
                                        <input type="date"
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="col-span-2 md:col-span-1 lg:col-span-1">
                                        <button type="submit"
                                            class="w-full bg-primary hover:bg-primary-600 text-white font-semibold rounded-xl px-4 h-[44px] md:h-[50px] transition-all hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                            Search <span class="hidden lg:hidden xl:inline">Tours</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- Activities Form --}}
                        <div x-show="activeTab === 'activities'" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                            <form>
                                <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 items-end mt-6 md:mt-8">
                                    <div class="col-span-2 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Destination</label>
                                        <input type="text" placeholder="Where are you going?"
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="col-span-1 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Activity Type</label>
                                        <select
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                            <option>Water Sports</option>
                                            <option>Hiking</option>
                                            <option>Sightseeing</option>
                                            <option>Food & Drinks</option>
                                        </select>
                                    </div>
                                    <div class="col-span-1 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Date</label>
                                        <input type="date"
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="col-span-2 md:col-span-2 lg:col-span-1">
                                        <button type="submit"
                                            class="w-full bg-primary hover:bg-primary-600 text-white font-semibold rounded-xl px-4 h-[44px] md:h-[50px] transition-all hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                            Search Activities
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- Visa Form --}}
                        <div x-show="activeTab === 'visa'" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                            <form>
                                <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 items-end mt-6 md:mt-8">
                                    <div class="col-span-2 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Nationality</label>
                                        <input type="text" placeholder="Your nationality"
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="col-span-2 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Destination</label>
                                        <input type="text" placeholder="Travel to"
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="col-span-1 md:col-span-1 lg:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500 mb-1">Travel Date</label>
                                        <input type="date"
                                            class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-3 md:px-4 py-2.5 md:py-3 h-[44px] md:h-[50px] focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-gray-300 transition-all outline-none">
                                    </div>
                                    <div class="col-span-1 md:col-span-1 lg:col-span-1">
                                        <button type="submit"
                                            class="w-full bg-primary hover:bg-primary-600 text-white font-semibold rounded-xl px-4 h-[44px] md:h-[50px] transition-all hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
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

    {{-- Trusted by Top Airlines --}}
    <section class="py-8 bg-white border-b border-gray-100">
        <div class="container-custom">
            <div class="flex flex-col md:flex-row items-center justify-center gap-6 md:gap-10">
                <span class="text-sm font-semibold text-dark-400 whitespace-nowrap">Trusted by<br class="md:hidden">
                    Top Airlines</span>
                <div class="w-px h-8 bg-gray-200 hidden md:block"></div>
                <div class="flex flex-wrap items-center justify-center gap-6 md:gap-10 opacity-40">
                    <span class="text-base font-bold text-dark-600 tracking-wide">American Airlines</span>
                    <span class="text-base font-bold text-dark-600 tracking-wider">DELTA</span>
                    <span class="text-base font-bold text-dark-600 tracking-wide">UNITED</span>
                    <span class="text-base font-bold text-dark-600 italic">Emirates</span>
                    <span class="text-base font-bold text-dark-600 tracking-tight">QATAR</span>
                    <span class="text-base font-bold text-dark-600">TURKISH AIRLINES</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section class="py-8 md:py-12 bg-white border-b border-gray-100">
        <div class="container-custom">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <div class="flex items-center gap-3 md:gap-4 p-3 md:p-4">
                    <div class="w-11 h-11 md:w-14 md:h-14 bg-primary-50 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 md:w-7 md:h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-dark text-xs md:text-sm">Best Price Guarantee</h4>
                        <p class="text-xs text-dark-400 hidden sm:block">Get the best deals for your trips</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 md:gap-4 p-3 md:p-4">
                    <div class="w-11 h-11 md:w-14 md:h-14 bg-tertiary-50 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 md:w-7 md:h-7 text-tertiary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-dark text-xs md:text-sm">24/7 Customer Support</h4>
                        <p class="text-xs text-dark-400 hidden sm:block">We're here to help you anytime</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 md:gap-4 p-3 md:p-4">
                    <div class="w-11 h-11 md:w-14 md:h-14 bg-secondary-50 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 md:w-7 md:h-7 text-secondary" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-dark text-xs md:text-sm">Easy & Secure Booking</h4>
                        <p class="text-xs text-dark-400 hidden sm:block">Book with confidence in minutes</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 md:gap-4 p-3 md:p-4">
                    <div class="w-11 h-11 md:w-14 md:h-14 bg-primary-50 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 md:w-7 md:h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-dark text-xs md:text-sm">Trusted by Millions</h4>
                        <p class="text-xs text-dark-400 hidden sm:block">Join thousands of happy travelers</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Popular Destinations --}}
    <section class="section-padding">
        <div class="container-custom">
            <x-public.section-title subtitle="Popular Destinations" title="Top Places Around the World">
                Handpicked destinations loved by travelers. Where will your next adventure take you?
            </x-public.section-title>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 md:gap-6">
                @forelse($popular_destinations->take(5) as $destination)
                    <x-public.destination-card :image="$destination->image_url ?? ''" :title="$destination->name" :country="$destination->country?->name ?? ''" :tours="($destination->tours_count ?? 0) . ' Tours'"
                        href="{{ route('destinations.show', $destination->slug) }}" />
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-dark-400">No destinations available yet.</p>
                    </div>
                @endforelse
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
            <x-public.section-title subtitle="Discover by Experience" title="Find Your Perfect Tour">
                From relaxing getaways to thrilling adventures, we have the perfect tour for you.
            </x-public.section-title>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 md:gap-6">
                <a href="#"
                    class="text-center p-4 md:p-6 rounded-2xl border border-gray-100 hover:border-primary-200 hover:shadow-soft transition-all duration-300 group">
                    <div
                        class="w-12 h-12 md:w-16 md:h-16 mx-auto mb-3 md:mb-4 bg-tertiary-50 rounded-2xl flex items-center justify-center group-hover:bg-tertiary group-hover:scale-110 transition-all duration-300">
                        <svg class="w-6 h-6 md:w-8 md:h-8 text-tertiary group-hover:text-white transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-sm md:text-base text-dark group-hover:text-primary transition-colors">Beach Holidays</h4>
                    <p class="text-xs text-dark-400 mt-1">Relax on the world's most beautiful beaches</p>
                </a>

                <a href="#"
                    class="text-center p-4 md:p-6 rounded-2xl border border-gray-100 hover:border-primary-200 hover:shadow-soft transition-all duration-300 group">
                    <div
                        class="w-12 h-12 md:w-16 md:h-16 mx-auto mb-3 md:mb-4 bg-secondary-50 rounded-2xl flex items-center justify-center group-hover:bg-secondary group-hover:scale-110 transition-all duration-300">
                        <svg class="w-6 h-6 md:w-8 md:h-8 text-secondary group-hover:text-dark transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-sm md:text-base text-dark group-hover:text-primary transition-colors">Adventure</h4>
                    <p class="text-xs text-dark-400 mt-1">Thrilling activities and exploration</p>
                </a>

                <a href="#"
                    class="text-center p-4 md:p-6 rounded-2xl border border-gray-100 hover:border-primary-200 hover:shadow-soft transition-all duration-300 group">
                    <div
                        class="w-12 h-12 md:w-16 md:h-16 mx-auto mb-3 md:mb-4 bg-primary-50 rounded-2xl flex items-center justify-center group-hover:bg-primary group-hover:scale-110 transition-all duration-300">
                        <svg class="w-6 h-6 md:w-8 md:h-8 text-primary group-hover:text-white transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-sm md:text-base text-dark group-hover:text-primary transition-colors">Cultural Tours</h4>
                    <p class="text-xs text-dark-400 mt-1">Explore history, heritage & more</p>
                </a>

                <a href="#"
                    class="text-center p-4 md:p-6 rounded-2xl border border-gray-100 hover:border-primary-200 hover:shadow-soft transition-all duration-300 group">
                    <div
                        class="w-12 h-12 md:w-16 md:h-16 mx-auto mb-3 md:mb-4 bg-green-50 rounded-2xl flex items-center justify-center group-hover:bg-green-500 group-hover:scale-110 transition-all duration-300">
                        <svg class="w-6 h-6 md:w-8 md:h-8 text-green-500 group-hover:text-white transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-sm md:text-base text-dark group-hover:text-primary transition-colors">Family Friendly</h4>
                    <p class="text-xs text-dark-400 mt-1">Trips designed for unforgettable moments</p>
                </a>

                <a href="#"
                    class="text-center p-4 md:p-6 rounded-2xl border border-gray-100 hover:border-primary-200 hover:shadow-soft transition-all duration-300 group">
                    <div
                        class="w-12 h-12 md:w-16 md:h-16 mx-auto mb-3 md:mb-4 bg-purple-50 rounded-2xl flex items-center justify-center group-hover:bg-purple-500 group-hover:scale-110 transition-all duration-300">
                        <svg class="w-6 h-6 md:w-8 md:h-8 text-purple-500 group-hover:text-white transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-sm md:text-base text-dark group-hover:text-primary transition-colors">Luxury Escapes</h4>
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
            <x-public.section-title subtitle="Special Offers" title="Exclusive Deals Just For You">
                Grab the best travel deals and save more on your dream vacations.
            </x-public.section-title>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <x-public.offer-card image="https://images.unsplash.com/photo-1512100356356-de1b84283e18?w=600&q=80"
                    title="Maldives Escape" duration="4 Days / 3 Nights" price="499" originalPrice="699"
                    discount="30" rating="4.9" href="#" />
                <x-public.offer-card image="https://images.unsplash.com/photo-1499856871958-5b9627545d1a?w=600&q=80"
                    title="Europe Delight" duration="6 Days / 5 Nights" price="899" originalPrice="1099"
                    discount="20" rating="4.8" href="#" />
                <x-public.offer-card image="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=600&q=80"
                    title="Dubai Adventure" duration="5 Days / 4 Nights" price="599" originalPrice="799"
                    discount="25" rating="4.7" href="#" />
            </div>
        </div>
    </section>

    {{-- Best Travel Packages --}}
    <section class="section-padding">
        <div class="container-custom">
            <x-public.section-title subtitle="Handpicked for You" title="Best Travel Packages">
                Choose from our most popular travel packages and make your trip unforgettable.
            </x-public.section-title>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($featured_packages->take(3) as $package)
                    <x-public.package-card :image="$package->image_url" :title="$package->title" :duration="$package->duration" :price="$package->price"
                        :includes="$package->includes ?? []" href="{{ route('packages.show', $package->slug) }}" />
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-dark-400">No packages available yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Stats Section --}}
    <section class="py-10 md:py-16 gradient-primary relative overflow-hidden">
        <div class="container-custom relative z-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
                <x-public.counter
                    icon="<svg class='w-6 h-6 md:w-8 md:h-8' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'></path></svg>"
                    title="Years of Experience" value="10" suffix="+" />
                <x-public.counter
                    icon="<svg class='w-6 h-6 md:w-8 md:h-8' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'></path></svg>"
                    title="Happy Travelers" value="500" suffix="K+" />
                <x-public.counter
                    icon="<svg class='w-6 h-6 md:w-8 md:h-8' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z'></path></svg>"
                    title="Top Destinations" value="150" suffix="+" />
                <x-public.counter
                    icon="<svg class='w-6 h-6 md:w-8 md:h-8' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z'></path></svg>"
                    title="Support" value="24" suffix="/7" />
            </div>
        </div>
    </section>

    {{-- Why Choose Us --}}
    <section class="py-12 md:py-16 lg:section-padding">
        <div class="container-custom">
            <div class="grid lg:grid-cols-2 gap-8 md:gap-12 items-center">
                {{-- Left Content --}}
                <div>
                    <span class="inline-block text-sm font-semibold text-primary uppercase tracking-wider mb-3">Why
                        Travel With Us</span>
                    <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-dark mb-4 md:mb-6">
                        We Make Travel Easy & Memorable
                    </h2>
                    <p class="text-dark-500 mb-6 md:mb-8">
                        Our mission is to make your travel experience smooth, affordable, and unforgettable.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6">
                        <div class="flex items-start gap-3 md:gap-4">
                            <div
                                class="w-10 h-10 md:w-12 md:h-12 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-primary" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-dark text-sm mb-1">Best Price Guarantee</h4>
                                <p class="text-xs text-dark-400">Get the best deals always</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 md:gap-4">
                            <div
                                class="w-10 h-10 md:w-12 md:h-12 bg-secondary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-secondary" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-dark text-sm mb-1">Handpicked Hotels</h4>
                                <p class="text-xs text-dark-400">Comfortable stays worldwide</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 md:gap-4">
                            <div
                                class="w-10 h-10 md:w-12 md:h-12 bg-tertiary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-tertiary" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-dark text-sm mb-1">Safe & Secure Booking</h4>
                                <p class="text-xs text-dark-400">Your safety is our priority</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 md:gap-4">
                            <div
                                class="w-10 h-10 md:w-12 md:h-12 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 md:w-6 md:h-6 text-primary" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-dark text-sm mb-1">Customizable Tours</h4>
                                <p class="text-xs text-dark-400">Travel your way, your style</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Images --}}
                <div class="relative">
                    <div class="relative z-10">
                        <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=600&q=80"
                            alt="Travel Experience" class="rounded-3xl shadow-large w-full" loading="lazy">
                    </div>
                    <div class="absolute -top-6 -right-6 w-32 h-32 bg-secondary rounded-3xl -z-10"></div>
                    <div class="absolute -bottom-6 -left-6 w-48 h-48 bg-primary-100 rounded-3xl -z-10"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="section-padding">
        <div class="container-custom">
            <x-public.section-title
                subtitle="Reviews"
                title="What Travelers Say"
            >
                Real stories from happy travelers who explored the world with us.
            </x-public.section-title>

            <div class="swiper testimonial-swiper pb-12">
                <div class="swiper-wrapper">
                    @forelse($testimonials as $testimonial)
                        <div class="swiper-slide">
                            <x-public.testimonial-card
                                :avatar="$testimonial->image_url"
                                :name="$testimonial->name"
                                :location="$testimonial->designation"
                                :rating="$testimonial->rating"
                                :text="$testimonial->review"
                            />
                        </div>
                    @empty
                        <div class="swiper-slide">
                            <div class="text-center py-12">
                                <p class="text-dark-400">No testimonials available yet.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    {{-- Blog Section --}}
    <section class="section-padding">
        <div class="container-custom">
            <x-public.section-title subtitle="Travel Tips & News" title="Stay Inspired">
                Read the latest travel tips, guides, and stories from around the world.
            </x-public.section-title>

            <div class="grid md:grid-cols-3 gap-8">
                <x-public.blog-card image="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=600&q=80"
                    title="Top 10 Beaches You Must Visit in 2025"
                    excerpt="Discover the most beautiful beaches around the world that should be on your bucket list."
                    date="May 18, 2025" category="Travel Tips" author="Admin" href="#" />
                <x-public.blog-card image="https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=600&q=80"
                    title="How to Pack Smart for Any Trip"
                    excerpt="Expert packing tips to help you travel light while having everything you need."
                    date="May 15, 2025" category="Guides" author="Admin" href="#" />
                <x-public.blog-card image="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&q=80"
                    title="Best Budget Destinations for 2025"
                    excerpt="Explore affordable travel destinations that offer incredible experiences without breaking the bank."
                    date="May 10, 2025" category="Destinations" author="Admin" href="#" />
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('blog.index') }}" class="btn-outline">
                    View All Articles
                </a>
            </div>
        </div>
    </section>

    {{-- CTA Banner --}}
    <x-public.cta-banner title="Ready to Take Off?" description="Let's Make Your Dream Trip Happen Today!"
        buttonText="Book Your Trip Now" buttonHref="{{ route('booking.index') }}"
        backgroundClass="bg-gradient-to-r from-[#14b9a8] via-[#0fa7b4] to-[#0b5f79]"
        image="https://images.unsplash.com/photo-1606768666853-403c90a981ad?q=80&w=1600&auto=format&fit=crop"
        imageClass="w-full h-[250px] md:h-full max-w-[470px] object-cover object-[58%_50%] shadow-[0_24px_60px_rgba(11,31,61,0.30)] rounded-[1.5rem]" />

    <style>
        .testimonial-swiper {
            overflow: hidden;
            position: relative;
        }
        .testimonial-swiper .swiper-wrapper {
            transition-timing-function: linear;
        }
        .testimonial-swiper .swiper-slide {
            height: auto;
        }
        .testimonial-swiper .swiper-slide > div {
            height: 100%;
        }
        .testimonial-swiper .swiper-pagination {
            position: relative;
            margin-top: 1rem;
        }
        .testimonial-swiper .swiper-pagination-bullet {
            width: 10px;
            height: 10px;
            background: #d1d5db;
            opacity: 1;
            transition: all 0.3s ease;
        }
        .testimonial-swiper .swiper-pagination-bullet-active {
            background: #0fa7b4;
            width: 12px;
            height: 12px;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Swiper('.testimonial-swiper', {
                loop: true,
                slidesPerView: 1,
                spaceBetween: 24,
                grabCursor: true,
                mousewheel: {
                    enabled: true,
                    forceToAxis: true,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                breakpoints: {
                    640: {
                        slidesPerView: 2,
                    },
                    1024: {
                        slidesPerView: 3,
                    },
                },
                speed: 600,
                freeMode: false,
            });
        });
    </script>

    </x-public.layouts.main>
