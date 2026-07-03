@php
    $isHome = request()->routeIs('home');
@endphp

<header x-data="{ scrolled: window.scrollY > 50, mobileOpen: false, isHome: @js($isHome) }" @scroll.window="scrolled = (window.scrollY > 50)"
    x-bind:class="scrolled ? 'bg-white/90 backdrop-blur-xl shadow-soft py-2' : (isHome ? 'bg-transparent py-3' : 'bg-white/90 backdrop-blur-xl shadow-soft py-2')"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 ease-out">
    <div class="container-custom">
        <div class="flex items-center justify-between">

            {{-- Logo - Far Left --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <div class="w-10 h-10 bg-secondary rounded-xl flex items-center justify-center shadow-sm">
                    <svg class="w-6 h-6 text-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="text-xl font-bold transition-colors duration-300"
                    x-bind:class="isHome && !scrolled ? 'text-white' : 'text-dark'">
                    Bits<span class="text-secondary">Travel</span>
                </span>
            </a>

            {{-- Center Navigation --}}
            <nav class="hidden lg:flex items-center gap-1 absolute left-1/2 -translate-x-1/2">
                <a href="{{ route('home') }}"
                    class="px-4 py-2 text-sm font-medium transition-all duration-300 rounded-full {{ request()->routeIs('home') ? 'text-secondary' : '' }}"
                    x-bind:class="request()->routeIs('home') ? '' : (isHome && !scrolled ? 'text-white/90 hover:text-white hover:bg-white/10' : 'text-dark-600 hover:text-primary hover:bg-primary-50')">Home</a>

                <div class="relative" x-data="{ open: false }" @mouseenter="open = true"
                    @mouseleave="open = false">
                    <button class="flex items-center gap-1 px-4 py-2 text-sm font-medium transition-all duration-300 rounded-full"
                        x-bind:class="isHome && !scrolled ? 'text-white/90 hover:text-white hover:bg-white/10' : 'text-dark-600 hover:text-primary hover:bg-primary-50'">
                        Tours
                        <svg class="w-3.5 h-3.5 transition-transform duration-300" :class="open ? 'rotate-180' : ''" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                        class="absolute top-full left-1/2 -translate-x-1/2 mt-3 w-52 bg-white rounded-2xl shadow-large border border-gray-100/80 py-2 overflow-hidden">
                        <a href="{{ route('tours.index') }}"
                            class="block px-5 py-2.5 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary transition-all duration-200">All
                            Tours</a>
                        <a href="{{ route('tours.index', ['category' => 'adventure']) }}"
                            class="block px-5 py-2.5 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary transition-all duration-200">Adventure
                            Tours</a>
                        <a href="{{ route('tours.index', ['category' => 'cultural']) }}"
                            class="block px-5 py-2.5 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary transition-all duration-200">Cultural
                            Tours</a>
                        <a href="{{ route('tours.index', ['category' => 'beach']) }}"
                            class="block px-5 py-2.5 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary transition-all duration-200">Beach
                            Holidays</a>
                        <a href="{{ route('tours.index', ['category' => 'luxury']) }}"
                            class="block px-5 py-2.5 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary transition-all duration-200">Luxury
                            Escapes</a>
                    </div>
                </div>

                <a href="{{ route('destinations.index') }}"
                    class="px-4 py-2 text-sm font-medium transition-all duration-300 rounded-full {{ request()->routeIs('destinations.*') ? 'text-secondary' : '' }}"
                    x-bind:class="@js(request()->routeIs('destinations.*')) ? '' : (isHome && !scrolled ? 'text-white/90 hover:text-white hover:bg-white/10' : 'text-dark-600 hover:text-primary hover:bg-primary-50')">Destinations</a>
                <a href="{{ route('packages.index') }}"
                    class="px-4 py-2 text-sm font-medium transition-all duration-300 rounded-full {{ request()->routeIs('packages.*') ? 'text-secondary' : '' }}"
                    x-bind:class="@js(request()->routeIs('packages.*')) ? '' : (isHome && !scrolled ? 'text-white/90 hover:text-white hover:bg-white/10' : 'text-dark-600 hover:text-primary hover:bg-primary-50')">Packages</a>
                <a href="{{ route('blog.index') }}"
                    class="px-4 py-2 text-sm font-medium transition-all duration-300 rounded-full {{ request()->routeIs('blog.*') ? 'text-secondary' : '' }}"
                    x-bind:class="@js(request()->routeIs('blog.*')) ? '' : (isHome && !scrolled ? 'text-white/90 hover:text-white hover:bg-white/10' : 'text-dark-600 hover:text-primary hover:bg-primary-50')">Blog</a>

                <a href="{{ route('contact') }}"
                    class="px-4 py-2 text-sm font-medium transition-all duration-300 rounded-full {{ request()->routeIs('contact') ? 'text-secondary' : '' }}"
                    x-bind:class="@js(request()->routeIs('contact')) ? '' : (isHome && !scrolled ? 'text-white/90 hover:text-white hover:bg-white/10' : 'text-dark-600 hover:text-primary hover:bg-primary-50')">Contact</a>

                {{-- Book Now CTA --}}
                <a href="{{ route('booking.index') }}"
                    class="ml-1 px-5 py-2 text-sm font-semibold bg-secondary text-dark rounded-full shadow-md hover:shadow-lg hover:bg-secondary-600 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300">
                    Book Now
                </a>
            </nav>

            {{-- Far Right - Auth / Profile --}}
            <div class="hidden lg:flex items-center gap-3 shrink-0">
                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false"
                            class="flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-full transition-all duration-300 hover:shadow-md"
                            x-bind:class="isHome && !scrolled ? 'hover:bg-white/10' : 'hover:bg-gray-100'">
                            @if(auth()->user()->avatar)
                                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-9 h-9 rounded-full object-cover shadow-sm ring-2 ring-white/30">
                            @else
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-secondary to-secondary-600 flex items-center justify-center shadow-sm ring-2 ring-white/30">
                                    <span class="text-dark font-bold text-sm">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                </div>
                            @endif
                            <div class="flex flex-col items-start">
                                <span class="text-xs font-medium leading-tight transition-colors"
                                    x-bind:class="isHome && !scrolled ? 'text-white/80' : 'text-dark-400'">Hi,</span>
                                <span class="text-sm font-semibold leading-tight transition-colors"
                                    x-bind:class="isHome && !scrolled ? 'text-white' : 'text-dark'">{{ auth()->user()->isAdmin ? 'Admin' : auth()->user()->name }}</span>
                            </div>
                            <svg class="w-4 h-4 transition-transform duration-300" :class="open ? 'rotate-180' : ''"
                                x-bind:class="isHome && !scrolled ? 'text-white/60' : 'text-dark-400'"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                            x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                            class="absolute top-full right-0 mt-3 w-56 bg-white rounded-2xl shadow-large border border-gray-100/80 py-2 overflow-hidden">
                            <div class="px-5 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-dark">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-dark-400 mt-0.5">{{ auth()->user()->email }}</p>
                            </div>
                            @if(auth()->user()->isAdmin)
                                <a href="{{ route('admin.dashboard') }}"
                                    class="flex items-center gap-3 px-5 py-2.5 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary transition-all duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                    Admin Panel
                                </a>
                            @endif
                            <a href="{{ auth()->user()->isAdmin ? route('admin.profile') : route('profile.edit') }}"
                                class="flex items-center gap-3 px-5 py-2.5 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                My Profile
                            </a>
                            <a href="{{ auth()->user()->isAdmin ? route('admin.password.change') : route('profile.edit') }}"
                                class="flex items-center gap-3 px-5 py-2.5 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                </svg>
                                Change Password
                            </a>
                            <div class="border-t border-gray-100 mt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="flex items-center gap-3 w-full px-5 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-all duration-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium transition-all duration-300 px-4 py-2 rounded-full"
                        x-bind:class="isHome && !scrolled ? 'text-white/90 hover:text-white hover:bg-white/10' : 'text-dark-600 hover:text-primary hover:bg-primary-50'">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                        class="text-sm font-semibold px-5 py-2 bg-primary text-white rounded-full transition-all duration-300 hover:bg-primary-700 hover:shadow-md hover:-translate-y-0.5 active:translate-y-0">
                        Register
                    </a>
                @endauth
            </div>

            {{-- Mobile Menu Button --}}
            <button @click="$dispatch('toggle-mobile-menu')" class="lg:hidden p-2 rounded-xl transition-all duration-300"
                x-bind:class="isHome && !scrolled ? 'text-white hover:bg-white/10' : 'text-dark hover:bg-gray-100'">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>
</header>
