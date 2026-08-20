<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin - Kinarya' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        window.mapConfig = {
            centerLat: {{ env('MAP_CENTER_LAT', 'null') }},
            centerLng: {{ env('MAP_CENTER_LNG', 'null') }}
        };
    </script>
    @stack('styles')
</head>
<body class="font-sans text-tertiary bg-neutral/30 antialiased min-h-screen flex flex-col md:flex-row">
    <!-- Sidebar -->
    <aside class="w-full md:w-64 bg-white border-r border-neutral-300 flex flex-col shrink-0" x-data="{ open: false }">
        <div class="h-16 flex items-center justify-between px-6 border-b border-neutral-300">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center"><img src="{{ asset('images/Logo.png') }}" alt="Kinarya" class="h-8 w-auto"></a>
            <button @click="open = !open" class="md:hidden text-tertiary hover:text-primary">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
        </div>
        <nav :class="open ? 'block' : 'hidden'" class="md:block flex-grow px-4 py-6 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-primary/10 text-primary' : 'text-tertiary/70 hover:bg-neutral hover:text-primary' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.umkm.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.umkm.*') ? 'bg-primary/10 text-primary' : 'text-tertiary/70 hover:bg-neutral hover:text-primary' }}">
                Data UMKM
            </a>
            <div class="space-y-1">
                <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.products.index', 'admin.products.edit', 'admin.products.create') && !request()->routeIs('admin.products.import.*') ? 'bg-primary/10 text-primary' : 'text-tertiary/70 hover:bg-neutral hover:text-primary' }}">
                    Kelola Produk
                </a>
                
                @if(request()->routeIs('admin.products.*'))
                <div class="pl-8 pr-4 py-1 space-y-1">
                    <a href="{{ route('admin.products.index') }}" class="block text-sm transition-colors {{ request()->routeIs('admin.products.index') ? 'text-primary font-medium' : 'text-tertiary/60 hover:text-primary' }}">
                        Daftar Produk
                    </a>
                    <a href="{{ route('admin.products.create') }}" class="block text-sm transition-colors {{ request()->routeIs('admin.products.create') ? 'text-primary font-medium' : 'text-tertiary/60 hover:text-primary' }}">
                        Tambah Produk
                    </a>
                    <a href="{{ route('admin.products.import.index') }}" class="block text-sm transition-colors {{ request()->routeIs('admin.products.import.*') ? 'text-primary font-medium' : 'text-tertiary/60 hover:text-primary' }}">
                        Import Produk
                    </a>
                </div>
                @endif
            </div>
            
            @can('admin')
            <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-primary/10 text-primary' : 'text-tertiary/70 hover:bg-neutral hover:text-primary' }}">
                Manajemen Pengguna
            </a>
            @endcan
            
            <div class="pt-6 mt-6 border-t border-neutral-300">
                <a href="{{ route('home') }}" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors text-tertiary/70 hover:bg-neutral hover:text-primary">
                    Lihat Website
                </a>
                <form action="{{ route('logout') }}" method="POST" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full text-left flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors text-red-600 hover:bg-red-50">
                        Logout
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-neutral-300 flex items-center px-6 lg:px-10 justify-between shrink-0">
            <h2 class="font-heading font-semibold text-xl text-tertiary">{{ $header ?? '' }}</h2>
            <div class="text-sm font-medium text-tertiary/60 hidden sm:block">
                {{ auth()->user()->name }}
            </div>
        </header>

        <div class="flex-grow p-6 lg:p-10 overflow-auto">
            @if(session('success'))
                <div class="mb-6 bg-green-50 text-green-800 px-4 py-3 rounded-xl border border-green-200 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            {{ $slot }}
        </div>
    </main>

    @stack('scripts')
</body>
</html>
