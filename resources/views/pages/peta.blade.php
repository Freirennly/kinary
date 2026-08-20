<x-layout title="Kinarya | Peta Desa" description="Peta interaktif persebaran UMKM di Desa Karanganyar. Eksplorasi lokasi dan temukan usaha terdekat.">
    @push('scripts')
        @vite('resources/js/map.js')
    @endpush

    <div class="container py-8 flex flex-col h-[calc(100vh-80px)]" x-data="{
        initMapView() {
            const umkms = {{ Js::from($umkms) }};
            if(window.initMap) {
                window.initMap('main-map', umkms, true);
            } else {
                window.addEventListener('load', () => {
                    setTimeout(() => window.initMap('main-map', umkms, true), 500);
                });
            }
        }
    }" x-init="initMapView">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="font-heading text-3xl font-bold text-primary mb-2">Temukan UMKM</h1>
                <p class="text-tertiary/80">Jelajahi lokasi UMKM yang tersebar di wilayah Karanganyar.</p>
            </div>
            <a href="{{ route('peta.cetak', request()->query()) }}" class="inline-flex items-center justify-center gap-2 bg-neutral text-tertiary border border-neutral-300 font-medium px-4 py-2.5 rounded-xl hover:bg-neutral-200 transition-colors text-sm whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Peta
            </a>
        </div>
        
        <!-- Filters -->
        <form action="{{ route('peta.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 mb-6 bg-neutral/30 p-4 rounded-2xl border border-neutral/50 shadow-sm">
            <div class="flex-grow">
                <label for="search" class="sr-only">Cari UMKM</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari UMKM..." class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm">
            </div>
            <div class="w-full md:w-56">
                <label for="category" class="sr-only">Kategori</label>
                <select name="category" id="category" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary bg-white appearance-none text-sm">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 w-full md:w-auto">
                <x-button type="submit" variant="primary" class="flex-1 md:flex-none justify-center py-2.5 px-6 text-sm">Cari</x-button>
                @if(request()->hasAny(['search', 'category']))
                    <x-button href="{{ route('peta.index') }}" variant="ghost" class="flex-1 md:flex-none justify-center py-2.5 px-4 text-sm">Reset</x-button>
                @endif
            </div>
        </form>

        <div class="flex-grow rounded-2xl border border-neutral-300 relative overflow-hidden shadow-sm bg-neutral/10">
            @if($umkms->isEmpty())
                <div class="absolute inset-0 z-10 flex flex-col items-center justify-center bg-white/90 backdrop-blur-sm text-center p-6">
                    <div class="bg-neutral p-4 rounded-full text-tertiary/50 mb-4">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="font-heading font-semibold text-xl text-primary mb-2">Lokasi Tidak Ditemukan</h3>
                    <p class="text-tertiary/70 max-w-md">Tidak ada data UMKM dengan koordinat lokasi yang sesuai dengan pencarian Anda saat ini.</p>
                </div>
            @endif
            
            <div id="main-map" class="w-full h-full" aria-label="Peta Interaktif UMKM"></div>
        </div>
    </div>
</x-layout>
