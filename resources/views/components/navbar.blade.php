<nav class="bg-white border-b border-neutral/50 sticky top-0 z-50 transition-colors" x-data="{ mobileMenuOpen: false }">
    <div class="container py-4 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <img src="{{ asset('images/Logo.png') }}" alt="Kinarya" class="h-8 w-auto">
        </a>

        <!-- Desktop Navigation -->
        <div class="hidden md:flex items-center gap-8">
            <a href="{{ route('home') }}" class="text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('home') ? 'text-primary' : 'text-tertiary' }}">Beranda</a>
            <a href="{{ route('umkm.index') }}" class="text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('umkm.*') ? 'text-primary' : 'text-tertiary' }}">UMKM</a>
            <a href="{{ route('product.index') }}" class="text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('product.*') ? 'text-primary' : 'text-tertiary' }}">Produk</a>
            <a href="{{ route('peta.index') }}" class="text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('peta.*') ? 'text-primary' : 'text-tertiary' }}">Peta Desa</a>
            <a href="{{ route('tentang') }}" class="text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('tentang') ? 'text-primary' : 'text-tertiary' }}">Tentang</a>
        </div>

        <div class="hidden md:flex items-center gap-4">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium bg-neutral-100 text-tertiary px-4 py-2 rounded-lg hover:bg-neutral-200 transition-colors">Kembali ke Dashboard</a>
            @else
                @if(!request()->routeIs('login'))
                <a href="{{ route('login') }}" class="text-sm font-medium transition-colors hover:text-primary text-tertiary">Login</a>
                @endif
            @endauth
            @if(!request()->routeIs('login'))
            <x-button href="{{ route('peta.index') }}" variant="primary">Jelajahi Peta</x-button>
            @endif
        </div>

        <!-- Mobile Menu Button -->
        <button type="button" class="md:hidden p-2 text-tertiary focus:outline-none" @click="mobileMenuOpen = !mobileMenuOpen">
            <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            <svg x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    <!-- Mobile Navigation -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden bg-white border-b border-neutral px-4 py-4 space-y-4"
         style="display: none;">
        <a href="{{ route('home') }}" class="block text-base font-medium {{ request()->routeIs('home') ? 'text-primary' : 'text-tertiary' }}">Beranda</a>
        <a href="{{ route('umkm.index') }}" class="block text-base font-medium {{ request()->routeIs('umkm.*') ? 'text-primary' : 'text-tertiary' }}">UMKM</a>
        <a href="{{ route('product.index') }}" class="block text-base font-medium {{ request()->routeIs('product.*') ? 'text-primary' : 'text-tertiary' }}">Produk</a>
        <a href="{{ route('peta.index') }}" class="block text-base font-medium {{ request()->routeIs('peta.*') ? 'text-primary' : 'text-tertiary' }}">Peta Desa</a>
        <a href="{{ route('tentang') }}" class="block text-base font-medium {{ request()->routeIs('tentang') ? 'text-primary' : 'text-tertiary' }}">Tentang</a>
        <div class="pt-2 space-y-2">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="block text-center text-sm font-medium bg-neutral-100 text-tertiary px-4 py-3 rounded-xl hover:bg-neutral-200 transition-colors w-full">Kembali ke Dashboard</a>
            @else
                @if(!request()->routeIs('login'))
                <a href="{{ route('login') }}" class="block text-center text-sm font-medium text-tertiary px-4 py-3 border border-neutral-300 rounded-xl hover:bg-neutral-100 transition-colors w-full">Login</a>
                @endif
            @endauth
            @if(!request()->routeIs('login'))
            <x-button href="{{ route('peta.index') }}" variant="primary" class="w-full justify-center">Jelajahi Peta</x-button>
            @endif
        </div>
    </div>
</nav>
