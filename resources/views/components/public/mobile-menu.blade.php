{{-- Mobile Menu --}}
<div 
    x-data="{ open: false }" 
    @toggle-mobile-menu.window="open = !open"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-[60]"
>
    {{-- Backdrop --}}
    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="open = false"
        class="absolute inset-0 bg-dark/60 backdrop-blur-sm"
    ></div>

    {{-- Panel --}}
    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="absolute right-0 top-0 h-full w-80 bg-white shadow-large"
    >
        <div class="flex flex-col h-full">
            {{-- Header --}}
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-secondary rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-dark">Bits<span class="text-secondary">Travel</span></span>
                </a>
                <button @click="open = false" class="p-2 text-dark-500 hover:text-dark hover:bg-gray-100 rounded-xl transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 overflow-y-auto p-6">
                <div class="space-y-1">
                    <a href="{{ route('home') }}" class="block px-4 py-3 text-dark font-medium rounded-xl hover:bg-primary-50 hover:text-primary transition-colors">Home</a>
                    <a href="{{ route('tours.index') }}" class="block px-4 py-3 text-dark font-medium rounded-xl hover:bg-primary-50 hover:text-primary transition-colors">Tours</a>
                    <a href="{{ route('destinations.index') }}" class="block px-4 py-3 text-dark font-medium rounded-xl hover:bg-primary-50 hover:text-primary transition-colors">Destinations</a>
                    <a href="{{ route('packages.index') }}" class="block px-4 py-3 text-dark font-medium rounded-xl hover:bg-primary-50 hover:text-primary transition-colors">Packages</a>
                    <a href="{{ route('blog.index') }}" class="block px-4 py-3 text-dark font-medium rounded-xl hover:bg-primary-50 hover:text-primary transition-colors">Blog</a>
                    <a href="{{ route('contact') }}" class="block px-4 py-3 text-dark font-medium rounded-xl hover:bg-primary-50 hover:text-primary transition-colors">Contact</a>
                </div>

                <div class="mt-8 pt-8 border-t border-gray-100">
                    <h4 class="text-sm font-semibold text-dark-400 uppercase tracking-wider mb-4">Services</h4>
                    <div class="space-y-1">
                        <a href="{{ route('hotels') }}" class="block px-4 py-3 text-dark font-medium rounded-xl hover:bg-primary-50 hover:text-primary transition-colors">Hotels</a>
                        <a href="{{ route('flights') }}" class="block px-4 py-3 text-dark font-medium rounded-xl hover:bg-primary-50 hover:text-primary transition-colors">Flights</a>
                        <a href="{{ route('activities') }}" class="block px-4 py-3 text-dark font-medium rounded-xl hover:bg-primary-50 hover:text-primary transition-colors">Activities</a>
                        <a href="{{ route('visa') }}" class="block px-4 py-3 text-dark font-medium rounded-xl hover:bg-primary-50 hover:text-primary transition-colors">Visa</a>
                    </div>
                </div>
            </nav>

            {{-- Footer --}}
            <div class="p-6 border-t border-gray-100">
                @auth
                    <div class="flex items-center gap-3 mb-4 pb-4 border-b border-gray-100">
                        <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center">
                            <span class="text-primary-700 font-semibold">{{ auth()->user()->isAdmin ? 'A' : substr(auth()->user()->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-dark">Hi, {{ auth()->user()->isAdmin ? 'Admin' : auth()->user()->name }}</p>
                            <p class="text-xs text-dark-400">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    @if(auth()->user()->isAdmin)
                        <a href="{{ route('admin.dashboard') }}" class="w-full btn-outline mb-3 text-sm">
                            <i class="fas fa-tachometer-alt mr-2"></i> Admin Panel
                        </a>
                    @endif
                    <a href="{{ auth()->user()->isAdmin ? route('admin.profile') : route('profile.edit') }}" class="w-full btn-outline mb-3 text-sm">
                        <i class="fas fa-user mr-2"></i> My Profile
                    </a>
                    <a href="{{ auth()->user()->isAdmin ? route('admin.password.change') : route('profile.edit') }}" class="w-full btn-outline mb-3 text-sm">
                        <i class="fas fa-key mr-2"></i> Change Password
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold py-3 px-4 rounded-xl transition text-sm">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="w-full btn-outline mb-3">Login</a>
                    <a href="{{ route('register') }}" class="w-full btn-primary mb-3">Register</a>
                @endauth
                <a href="{{ route('booking.index') }}" class="w-full btn-secondary mt-3">Book Now</a>
            </div>
        </div>
    </div>
</div>
