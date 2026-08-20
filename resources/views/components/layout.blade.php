<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $description ?? 'Eksplorasi potensi, UMKM, dan pemetaan Desa Karanganyar secara digital.' }}">
    <title>{{ $title ?? 'Kinarya' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <script>
        window.mapConfig = {
            centerLat: {{ env('MAP_CENTER_LAT', 'null') }},
            centerLng: {{ env('MAP_CENTER_LNG', 'null') }}
        };
    </script>
</head>
<body class="font-sans text-tertiary bg-white antialiased min-h-screen flex flex-col">
    <x-navbar />
    
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <x-footer />

    @stack('scripts')
</body>
</html>
