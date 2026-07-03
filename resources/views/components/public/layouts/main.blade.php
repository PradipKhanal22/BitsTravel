<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ $title ?? config('app.name', 'BitsTravel') }} | Premium Travel & Tour Booking</title>
    <meta name="description" content="{{ $description ?? 'Discover amazing places with exclusive deals on flights, hotels, and tour packages. Book your dream vacation with BitsTravel.' }}">
    
    <!-- Open Graph -->
    <meta property="og:title" content="{{ $title ?? config('app.name', 'BitsTravel') }}">
    <meta property="og:description" content="{{ $description ?? 'Discover amazing places with exclusive deals on flights, hotels, and tour packages.' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? config('app.name', 'BitsTravel') }}">
    <meta name="twitter:description" content="{{ $description ?? 'Discover amazing places with exclusive deals on flights, hotels, and tour packages.' }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|poppins:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')

    <style>
        .toast-enter { animation: toastSlideIn 0.3s ease-out; }
        .toast-exit { animation: toastSlideOut 0.3s ease-in forwards; }
        @keyframes toastSlideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes toastSlideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    </style>
</head>
<body class="font-sans text-dark antialiased bg-light">
    {{-- Header --}}
    <x-public.header />
    
    {{-- Main Content --}}
    <main>
        {{ $slot }}
    </main>
    
    {{-- Footer --}}
    <x-public.footer />
    
    {{-- Mobile Menu --}}
    <x-public.mobile-menu />
    
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Toast Notifications -->
    @if(session('success') || session('error'))
    <div x-data="toast()" x-init="init()" class="fixed top-5 right-5 z-[9999] flex flex-col gap-3">
        @if(session('success'))
        <div x-show="show" x-transition:enter="toast-enter" x-transition:leave="toast-exit"
             class="flex items-center gap-3 bg-[#0d9488] text-white px-5 py-4 rounded-2xl shadow-2xl min-w-[320px] max-w-[420px]">
            <div class="flex-shrink-0 w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="flex-1">
                <p class="font-semibold text-sm">Success</p>
                <p class="text-sm text-white/90">{{ session('success') }}</p>
            </div>
            <button @click="close()" class="flex-shrink-0 text-white/70 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        @endif
        @if(session('error'))
        <div x-show="show" x-transition:enter="toast-enter" x-transition:leave="toast-exit"
             class="flex items-center gap-3 bg-red-600 text-white px-5 py-4 rounded-2xl shadow-2xl min-w-[320px] max-w-[420px]">
            <div class="flex-shrink-0 w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="flex-1">
                <p class="font-semibold text-sm">Error</p>
                <p class="text-sm text-white/90">{{ session('error') }}</p>
            </div>
            <button @click="close()" class="flex-shrink-0 text-white/70 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        @endif
    </div>
    @endif

    <script>
        function toast() {
            return {
                show: false,
                init() {
                    this.show = true;
                    setTimeout(() => { this.close(); }, 4000);
                },
                close() {
                    this.show = false;
                }
            }
        }
    </script>
    
    @stack('scripts')
</body>
</html>
