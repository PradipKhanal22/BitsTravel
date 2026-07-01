<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'BitsTravel') }}</title>
    
    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|poppins:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    {{-- Scripts --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-dark antialiased bg-light">
    <script>
        // Redirect to home
        window.location.href = '{{ route("home") }}';
    </script>
    <noscript>
        <div class="min-h-screen flex items-center justify-center">
            <a href="{{ route('home') }}" class="btn-primary">Go to Homepage</a>
        </div>
    </noscript>
</body>
</html>
