<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kinarya | 403</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F5F0E1] font-sans antialiased text-[#222222] flex items-center justify-center min-h-screen p-4">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-sm p-8 text-center border border-neutral-200">
        <img src="{{ asset('images/Logo.png') }}" alt="Kinarya" class="w-16 h-16 mx-auto mb-6">
        <h1 class="font-heading text-4xl font-bold text-[#800000] mb-2">403</h1>
        <h2 class="text-xl font-semibold mb-4">Akses tidak diizinkan.</h2>
        <p class="text-[#222222]/70 mb-8">Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.</p>
        
        @auth
            <a href="{{ route('admin.dashboard') }}" class="inline-flex justify-center px-6 py-3 border border-transparent text-sm font-medium rounded-xl text-white bg-[#800000] hover:bg-[#800000]/90 transition-colors">
                Kembali ke Dashboard
            </a>
        @else
            <a href="{{ url('/') }}" class="inline-flex justify-center px-6 py-3 border border-transparent text-sm font-medium rounded-xl text-white bg-[#800000] hover:bg-[#800000]/90 transition-colors">
                Kembali ke Beranda
            </a>
        @endauth
    </div>
</body>
</html>
