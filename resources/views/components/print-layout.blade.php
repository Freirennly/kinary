<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Kinarya - Peta Persebaran UMKM' }}</title>
    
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
<body class="font-sans antialiased bg-neutral-100 print:bg-white text-tertiary">
    {{ $slot }}

    @stack('scripts')
</body>
</html>
