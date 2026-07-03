<footer class="bg-dark text-white">
    {{-- Main Footer --}}
    <div class="container-custom py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            {{-- Company Info --}}
            <div>
                <a href="{{ route('home') }}" class="flex items-center gap-2 mb-6">
                    <div class="w-10 h-10 bg-secondary rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold">Bits<span class="text-secondary">Travel</span></span>
                </a>
                <p class="text-gray-400 text-sm leading-relaxed mb-6">
                    Your trusted travel partner for flights, hotels, tours, and unforgettable experiences worldwide.
                </p>
                {{-- Social Icons --}}
                <div class="flex items-center gap-4">
                    <a href="#" class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center hover:bg-secondary hover:text-dark transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center hover:bg-secondary hover:text-dark transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 01.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.631-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12.017 24c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641 0 12.017 0z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center hover:bg-secondary hover:text-dark transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center hover:bg-secondary hover:text-dark transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zM9 16V8l8 3.993L9 16z"/></svg>
                    </a>
                </div>
            </div>

            {{-- Company Links --}}
            <div>
                <h4 class="text-lg font-semibold mb-6">Company</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-secondary transition-colors text-sm">About Us</a></li>
                    <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-secondary transition-colors text-sm">Careers</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-secondary transition-colors text-sm">Press</a></li>
                    <li><a href="{{ route('blog.index') }}" class="text-gray-400 hover:text-secondary transition-colors text-sm">Blog</a></li>
                </ul>
            </div>

            {{-- Support Links --}}
            <div>
                <h4 class="text-lg font-semibold mb-6">Support</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('faq') }}" class="text-gray-400 hover:text-secondary transition-colors text-sm">Help Center</a></li>
                    <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-secondary transition-colors text-sm">Contact Us</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-secondary transition-colors text-sm">Privacy Policy</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-secondary transition-colors text-sm">Terms & Conditions</a></li>
                </ul>
            </div>

            {{-- Newsletter --}}
            <div>
                <h4 class="text-lg font-semibold mb-6">Newsletter</h4>
                <p class="text-gray-400 text-sm mb-4">Subscribe to get exclusive travel deals and updates.</p>
                <form action="{{ route('subscribe') }}" method="POST" class="space-y-3">
                    @csrf
                    <input 
                        type="email" 
                        name="email"
                        placeholder="Enter your email" 
                        class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/60 text-sm focus:outline-none focus:border-secondary transition-colors"
                        required
                    >
                    <button type="submit" class="w-full btn-secondary text-sm">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Bottom Footer --}}
    <div class="border-t border-white/10">
        <div class="container-custom py-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-gray-400 text-sm">
                    &copy; {{ date('Y') }} BitsTravel. All rights reserved.
                </p>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2">
                        <div class="w-10 h-6 bg-white/10 rounded flex items-center justify-center">
                            <span class="text-xs font-semibold">VISA</span>
                        </div>
                        <div class="w-10 h-6 bg-white/10 rounded flex items-center justify-center">
                            <span class="text-xs font-semibold">MC</span>
                        </div>
                        <div class="w-10 h-6 bg-white/10 rounded flex items-center justify-center">
                            <span class="text-xs font-semibold">AMEX</span>
                        </div>
                        <div class="w-10 h-6 bg-white/10 rounded flex items-center justify-center">
                            <span class="text-xs font-semibold">PP</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
