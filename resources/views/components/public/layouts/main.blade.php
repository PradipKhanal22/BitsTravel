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
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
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
    
    @stack('scripts')
</body>
</html>
