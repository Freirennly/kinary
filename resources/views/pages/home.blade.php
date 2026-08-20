<x-layout title="Kinarya | Beranda" description="Selamat datang di Kinarya. Jelajahi potensi UMKM, lokasi, dan informasi Desa Karanganyar, Kecamatan Sukoharjo, Kabupaten Wonosobo.">
    @push('scripts')
        @vite('resources/js/map.js')
    @endpush
    
    <!-- 1. HERO -->
    <section class="container py-10 md:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-5 order-2 lg:order-1 flex flex-col items-start">
                <h1 class="font-heading text-4xl md:text-5xl lg:text-6xl font-bold text-primary leading-[1.1] text-balance mb-6">
                    Temukan cerita dan potensi Karanganyar.
                </h1>
                <p class="text-lg text-tertiary/80 mb-8 max-w-md text-balance leading-relaxed">
                    Jelajahi UMKM, potensi lokal, dan informasi Desa Karanganyar dalam satu tempat.
                </p>
                <div class="flex flex-wrap gap-4 w-full sm:w-auto">
                    <x-button href="{{ route('umkm.index') }}" variant="primary" class="w-full sm:w-auto justify-center">Jelajahi UMKM</x-button>
                    <x-button href="{{ route('peta.index') }}" variant="outline" class="w-full sm:w-auto justify-center">Lihat Peta</x-button>
                </div>
            </div>
            
            <div class="lg:col-span-7 order-1 lg:order-2">
                <div class="rounded-3xl overflow-hidden aspect-[4/3] lg:aspect-[3/2] w-full bg-neutral relative group">
                    <img src="{{ asset('images/Images 2.jpeg') }}" alt="Pemandangan Desa Karanganyar" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-[1.02]" loading="eager">
                </div>
            </div>
        </div>
    </section>

    <!-- 2. INTRO / ABOUT -->
    <section class="py-16 md:py-24 bg-neutral/30 mt-8 md:mt-12">
        <div class="container">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-20 items-center">
                <div class="rounded-3xl overflow-hidden aspect-square md:aspect-[4/5] bg-neutral group">
                    <img src="{{ asset('images/Images 1.jpeg') }}" alt="Aktivitas Desa Karanganyar" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-[1.02]" loading="lazy">
                </div>
                <div>
                    <h2 class="font-heading text-3xl md:text-4xl lg:text-5xl font-bold text-primary mb-6 text-balance">
                        Lebih dekat dengan Karanganyar.
                    </h2>
                    <p class="text-lg text-tertiary/80 mb-6 leading-relaxed text-balance">
                        Desa Karanganyar bukan sekadar tempat di peta. Ini adalah ruang hidup bagi masyarakat yang terus berinovasi, merawat tradisi, dan membangun masa depan bersama.
                    </p>
                    <p class="text-lg text-tertiary/80 mb-8 leading-relaxed text-balance">
                        Kami mengundang Anda untuk melihat langsung bagaimana keseharian, karya, dan semangat masyarakat menghidupkan setiap sudut desa ini.
                    </p>
                    <x-button href="{{ route('tentang') }}" variant="secondary">Kenali Karanganyar</x-button>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. UMKM DISCOVERY -->
    <section class="container py-16 md:py-24">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <h2 class="font-heading text-3xl md:text-4xl font-bold text-primary mb-4">Temukan UMKM Karanganyar.</h2>
                <p class="text-lg text-tertiary/80">Kenali berbagai usaha lokal yang tumbuh dan berkembang di Karanganyar.</p>
            </div>
            <x-button href="{{ route('umkm.index') }}" variant="ghost" class="hidden md:inline-flex group">
                Lihat Semua UMKM 
                <span class="transition-transform group-hover:translate-x-1">→</span>
            </x-button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            @forelse($featuredUmkms as $umkm)
                <a href="{{ route('umkm.show', $umkm) }}" class="group block">
                    <div class="rounded-2xl overflow-hidden aspect-[4/3] bg-neutral mb-4 relative">
                        @if($umkm->image)
                            <img src="{{ Storage::url($umkm->image) }}" alt="{{ $umkm->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.02]" loading="lazy">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-neutral-200 text-tertiary/50 transition-transform duration-500 group-hover:scale-[1.02]">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                        <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-medium text-tertiary shadow-sm">{{ $umkm->category }}</div>
                    </div>
                    <h3 class="font-heading font-semibold text-xl text-primary mb-1">{{ $umkm->name }}</h3>
                    <p class="text-tertiary/70 text-sm mb-3 truncate">{{ $umkm->address ?? 'Karanganyar' }}</p>
                    <span class="text-primary font-medium text-sm inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                        Lihat detail <span aria-hidden="true">→</span>
                    </span>
                </a>
            @empty
                <div class="col-span-full py-12 text-center bg-neutral/50 rounded-2xl">
                    <p class="text-tertiary/60">Belum ada data UMKM saat ini.</p>
                </div>
            @endforelse
        </div>
        
        <div class="mt-10 md:hidden flex justify-center">
            <x-button href="{{ route('umkm.index') }}" variant="outline" class="w-full justify-center">Lihat Semua UMKM</x-button>
        </div>
    </section>

    <!-- 3.5. PRODUCT DISCOVERY -->
    @if(isset($latestProducts) && $latestProducts->count() > 0)
    <section class="container py-16 md:py-24 border-t border-neutral-200">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <h2 class="font-heading text-3xl md:text-4xl font-bold text-primary mb-4">Produk Lokal</h2>
                <p class="text-lg text-tertiary/80">Temukan produk berkualitas dari UMKM Desa Karanganyar.</p>
            </div>
            <x-button href="{{ route('product.index') }}" variant="ghost" class="hidden md:inline-flex group">
                Lihat Semua Produk 
                <span class="transition-transform group-hover:translate-x-1">→</span>
            </x-button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            @foreach($latestProducts as $product)
                <a href="{{ route('product.show', $product->slug) }}" class="group bg-white rounded-2xl overflow-hidden border border-neutral-200 hover:border-primary/30 transition-all hover:shadow-lg hover:-translate-y-1 block flex flex-col h-full">
                    <div class="aspect-[4/3] bg-neutral overflow-hidden relative shrink-0">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-500" loading="lazy">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-tertiary/30">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <h3 class="font-bold text-lg text-tertiary group-hover:text-primary transition-colors mb-1 line-clamp-1">{{ $product->name }}</h3>
                        <p class="text-xs font-medium text-tertiary/50 mb-3 uppercase tracking-wider">{{ $product->umkm->name }}</p>
                        <div class="text-primary font-bold text-xl mb-4 mt-auto">
                            {{ $product->price ? 'Rp' . number_format($product->price, 0, ',', '.') : 'Harga belum tersedia' }}
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        
        <div class="mt-10 md:hidden flex justify-center">
            <x-button href="{{ route('product.index') }}" variant="outline" class="w-full justify-center">Lihat Semua Produk</x-button>
        </div>
    </section>
    @endif

    <!-- 4. MAP PREVIEW -->
    <section class="py-16 md:py-24 bg-primary text-white">
        <div class="container">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
                <div class="w-full lg:w-1/2">
                    <h2 class="font-heading text-3xl md:text-4xl lg:text-5xl font-bold mb-6 text-balance text-secondary">
                        Lihat Karanganyar dari dekat.
                    </h2>
                    <p class="text-lg text-white/80 mb-8 max-w-lg leading-relaxed">
                        Jelajahi lokasi UMKM yang telah terdata melalui peta interaktif. 
                        Temukan titik-titik usaha dengan mudah dan kenali potensi wilayah Karanganyar secara menyeluruh.
                    </p>
                    <x-button href="{{ route('peta.index') }}" variant="secondary">Jelajahi Peta</x-button>
                </div>
                
                <div class="w-full lg:w-1/2">
                    <div class="rounded-3xl overflow-hidden bg-neutral border border-white/20 aspect-video md:aspect-[4/3] relative shadow-lg" x-data="{
                        initHomeMap() {
                            const umkms = {{ Js::from($mapUmkms) }};
                            if(window.initMap) {
                                window.initMap('home-map', umkms, false, true);
                            } else {
                                window.addEventListener('load', () => {
                                    setTimeout(() => window.initMap('home-map', umkms, false, true), 500);
                                });
                            }
                        }
                    }" x-init="initHomeMap">
                        <div id="home-map" class="w-full h-full z-10" aria-label="Peta Interaktif UMKM"></div>
                        @if($mapUmkms->isEmpty())
                            <div class="absolute inset-0 z-20 flex flex-col items-center justify-center bg-primary text-center p-6 text-white">
                                <div class="bg-white/10 p-4 rounded-full mb-4">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                </div>
                                <p class="text-white/80">Peta belum tersedia saat ini.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. STATISTICS -->
    <section class="py-16 md:py-24 border-b border-neutral/50">
        <div class="container">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center divide-y md:divide-y-0 md:divide-x divide-neutral-300">
                <div class="py-6 md:py-0">
                    <p class="font-heading text-5xl md:text-6xl font-bold text-primary mb-2">{{ $totalUmkm }}</p>
                    <p class="text-tertiary/70 font-medium text-lg">UMKM</p>
                </div>
                <div class="py-6 md:py-0">
                    <p class="font-heading text-5xl md:text-6xl font-bold text-primary mb-2">{{ $totalCategory }}</p>
                    <p class="text-tertiary/70 font-medium text-lg">Kategori</p>
                </div>
                <div class="py-6 md:py-0">
                    <p class="font-heading text-5xl md:text-6xl font-bold text-primary mb-2">1</p>
                    <p class="text-tertiary/70 font-medium text-lg">Desa</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. FINAL CTA -->
    <section class="container py-16 md:py-24">
        <div class="bg-neutral rounded-3xl p-8 md:p-16 lg:p-20 text-center relative overflow-hidden">
            <div class="relative z-10 max-w-2xl mx-auto">
                <h2 class="font-heading text-4xl md:text-5xl font-bold text-primary mb-6 text-balance">
                    Masih banyak yang bisa ditemukan.
                </h2>
                <p class="text-lg text-tertiary/80 mb-10 text-balance mx-auto">
                    Jelajahi lebih banyak cerita, usaha, dan potensi dari Desa Karanganyar. 
                    Mulai perjalanan Anda sekarang.
                </p>
                <x-button href="{{ route('umkm.index') }}" variant="primary" class="px-8 py-4 text-lg">Mulai Menjelajah</x-button>
            </div>
        </div>
    </section>
</x-layout>
