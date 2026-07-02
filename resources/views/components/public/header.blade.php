@php
    $isHome = request()->routeIs('home');
@endphp

<header
    x-data="{ scrolled: window.scrollY > 50, mobileOpen: false, isHome: @js($isHome) }"
    @scroll.window="scrolled = (window.scrollY > 50)"
    x-bind:class="scrolled ? 'bg-white/95 backdrop-blur-lg shadow-soft py-2' : (isHome ? 'bg-transparent py-4' : 'bg-white shadow-soft py-4')"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
>
    <div class="container-custom">
        <div class="flex items-center justify-between">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-10 h-10 bg-secondary rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="text-xl font-bold transition-colors" x-bind:class="isHome && !scrolled ? 'text-white' : 'text-dark'">
                    Bits<span class="text-secondary">Travel</span>
                </span>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden lg:flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-sm font-medium transition-colors {{ request()->routeIs('home') ? 'text-secondary' : 'text-dark-600 hover:text-primary' }}" x-bind:class="@js(request()->routeIs('home')) ? '' : (isHome && !scrolled ? 'text-white/90 hover:text-white' : '')">Home</a>

                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button class="flex items-center gap-1 text-sm font-medium transition-colors" x-bind:class="isHome && !scrolled ? 'text-white/90 hover:text-white' : 'text-dark-600 hover:text-primary'">
                        Tours
                        <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div
                        x-show="open"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="absolute top-full left-0 mt-2 w-48 bg-white rounded-xl shadow-large border border-gray-100 py-2"
                    >
                        <a href="{{ route('tours.index') }}" class="block px-4 py-2 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary transition-colors">All Tours</a>
                        <a href="{{ route('tours.index', ['category' => 'adventure']) }}" class="block px-4 py-2 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary transition-colors">Adventure Tours</a>
                        <a href="{{ route('tours.index', ['category' => 'cultural']) }}" class="block px-4 py-2 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary transition-colors">Cultural Tours</a>
                        <a href="{{ route('tours.index', ['category' => 'beach']) }}" class="block px-4 py-2 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary transition-colors">Beach Holidays</a>
                        <a href="{{ route('tours.index', ['category' => 'luxury']) }}" class="block px-4 py-2 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary transition-colors">Luxury Escapes</a>
                    </div>
                </div>

                <a href="{{ route('destinations.index') }}" class="text-sm font-medium transition-colors {{ request()->routeIs('destinations.*') ? 'text-secondary' : 'text-dark-600 hover:text-primary' }}" x-bind:class="@js(request()->routeIs('destinations.*')) ? '' : (isHome && !scrolled ? 'text-white/90 hover:text-white' : '')">Destinations</a>
                <a href="{{ route('packages.index') }}" class="text-sm font-medium transition-colors {{ request()->routeIs('packages.*') ? 'text-secondary' : 'text-dark-600 hover:text-primary' }}" x-bind:class="@js(request()->routeIs('packages.*')) ? '' : (isHome && !scrolled ? 'text-white/90 hover:text-white' : '')">Packages</a>
                <a href="{{ route('blog.index') }}" class="text-sm font-medium transition-colors {{ request()->routeIs('blog.*') ? 'text-secondary' : 'text-dark-600 hover:text-primary' }}" x-bind:class="@js(request()->routeIs('blog.*')) ? '' : (isHome && !scrolled ? 'text-white/90 hover:text-white' : '')">Blog</a>
                <a href="{{ route('contact') }}" class="text-sm font-medium transition-colors {{ request()->routeIs('contact') ? 'text-secondary' : 'text-dark-600 hover:text-primary' }}" x-bind:class="@js(request()->routeIs('contact')) ? '' : (isHome && !scrolled ? 'text-white/90 hover:text-white' : '')">Contact</a>
            </nav>

            {{-- Right Actions --}}
            <div class="hidden lg:flex items-center gap-4">
                {{-- Language Selector --}}
                <div class="relative" x-data="{ open: false }">
                    <button
                        @click="open = !open"
                        class="flex items-center gap-1 text-sm font-medium transition-colors"
                        x-bind:class="isHome && !scrolled ? 'text-white/90 hover:text-white' : 'text-dark-600 hover:text-primary'"
                    >
                        <span>English</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div
                        x-show="open"
                        @click.away="open = false"
                        x-transition
                        class="absolute top-full right-0 mt-2 w-32 bg-white rounded-xl shadow-large border border-gray-100 py-2"
                    >
                        <a href="#" class="block px-4 py-2 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary">English</a>
                        <a href="#" class="block px-4 py-2 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary">Francais</a>
                        <a href="#" class="block px-4 py-2 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary">Deutsch</a>
                    </div>
                </div>

                {{-- Currency Selector --}}
                <div class="relative" x-data="{ open: false }">
                    <button
                        @click="open = !open"
                        class="flex items-center gap-1 text-sm font-medium transition-colors"
                        x-bind:class="isHome && !scrolled ? 'text-white/90 hover:text-white' : 'text-dark-600 hover:text-primary'"
                    >
                        <span>USD</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div
                        x-show="open"
                        @click.away="open = false"
                        x-transition
                        class="absolute top-full right-0 mt-2 w-32 bg-white rounded-xl shadow-large border border-gray-100 py-2"
                    >
                        <a href="#" class="block px-4 py-2 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary">USD ($)</a>
                        <a href="#" class="block px-4 py-2 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary">EUR (&euro;)</a>
                        <a href="#" class="block px-4 py-2 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary">GBP (&pound;)</a>
                    </div>
                </div>

                {{-- Auth Links --}}
                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button
                            @click="open = !open"
                            @click.away="open = false"
                            class="flex items-center gap-2 text-sm font-medium transition-colors"
                            x-bind:class="isHome && !scrolled ? 'text-white/90 hover:text-white' : 'text-dark-600 hover:text-primary'"
                        >
                            <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center">
                                <span class="text-primary-700 font-semibold text-xs">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            </div>
                            <span>Hi, {{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div
                            x-show="open"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-2"
                            class="absolute top-full right-0 mt-2 w-48 bg-white rounded-xl shadow-large border border-gray-100 py-2"
                        >
                            @if(auth()->user()->isAdmin)
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary transition-colors">
                                    <i class="fas fa-tachometer-alt mr-2"></i> Admin Panel
                                </a>
                                <hr class="my-1 border-gray-100">
                            @endif
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary transition-colors">
                                <i class="fas fa-user mr-2"></i> My Profile
                            </a>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-dark-600 hover:bg-primary-50 hover:text-primary transition-colors">
                                <i class="fas fa-key mr-2"></i> Change Password
                            </a>
                            <hr class="my-1 border-gray-100">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium transition-colors" x-bind:class="isHome && !scrolled ? 'text-white/90 hover:text-white' : 'text-dark-600 hover:text-primary'">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="btn-primary text-sm">
                        Register
                    </a>
                @endauth

                {{-- Book Now --}}
                <a href="{{ route('booking.index') }}" class="btn-secondary text-sm">
                    Book Now
                </a>
            </div>

            {{-- Mobile Menu Button --}}
            <button
                @click="$dispatch('toggle-mobile-menu')"
                class="lg:hidden p-2 rounded-xl transition-colors"
                x-bind:class="isHome && !scrolled ? 'text-white hover:bg-white/10' : 'text-dark hover:bg-gray-100'"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>
</header>
