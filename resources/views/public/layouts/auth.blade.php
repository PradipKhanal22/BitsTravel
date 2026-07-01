<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ $title ?? config('app.name', 'BitsTravel') }} | Premium Travel & Tour Booking</title>
    <meta name="description" content="{{ $description ?? 'Discover amazing places with exclusive deals on flights, hotels, and tour packages. Book your dream vacation with BitsTravel.' }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|poppins:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-dark antialiased bg-light min-h-screen flex flex-col">
    {{-- Header --}}
    <x-public.header />
    
    {{-- Main Content --}}
    <main class="flex-1">
        {{ $slot }}
    </main>
    
    {{-- Footer --}}
    <x-public.footer />
    
    @stack('scripts')
</body>
</html>
