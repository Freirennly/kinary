<x-layout title="Kinarya | {{ $umkm->name }}" description="Informasi detail mengenai {{ $umkm->name }}, UMKM kategori {{ $umkm->category }} di Desa Karanganyar.">
    <div class="container py-8 md:py-12 max-w-6xl mx-auto">
        <div class="mb-8">
            <a href="{{ route('umkm.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-tertiary/70 hover:text-primary transition-colors">
                <span aria-hidden="true">←</span> Kembali ke Katalog UMKM
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16">
            <div class="lg:col-span-7">
                <div class="rounded-3xl overflow-hidden bg-neutral mb-4 relative border border-neutral-300" x-data="{ activeImage: 0 }">
                    @php
                        $images = $umkm->umkm_images->count() > 0 ? $umkm->umkm_images : ($umkm->image ? collect([(object)['path' => $umkm->image]]) : collect([]));
                    @endphp

                    @if($images->count() > 0)
                        <div class="aspect-[4/3] w-full relative">
                            @foreach($images as $index => $img)
                            <img src="{{ Storage::url($img->path) }}" alt="{{ $umkm->name }}" 
                                 class="w-full h-full object-cover absolute top-0 left-0 transition-opacity duration-300"
                                 x-show="activeImage === {{ $index }}">
                            @endforeach
                            <div class="absolute top-6 left-6 bg-white/95 backdrop-blur-sm px-4 py-1.5 rounded-full text-sm font-medium text-tertiary z-10">{{ $umkm->category }}</div>
                        </div>
                        
                        @if($images->count() > 1)
                        <div class="flex gap-2 p-3 overflow-x-auto bg-white/50 backdrop-blur border-t border-neutral-200">
                            @foreach($images as $index => $img)
                            <button @click="activeImage = {{ $index }}" 
                                    class="h-16 w-24 shrink-0 rounded-lg overflow-hidden border-2 transition-colors focus:outline-none"
                                    :class="activeImage === {{ $index }} ? 'border-primary' : 'border-transparent hover:border-primary/50'">
                                <img src="{{ Storage::url($img->path) }}" class="w-full h-full object-cover">
                            </button>
                            @endforeach
                        </div>
                        @endif
                    @else
                        <div class="aspect-[4/3] w-full flex items-center justify-center bg-neutral-200 text-tertiary/50">
                            <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <div class="absolute top-6 left-6 bg-white/95 backdrop-blur-sm px-4 py-1.5 rounded-full text-sm font-medium text-tertiary z-10">{{ $umkm->category }}</div>
                    @endif
                </div>

                @if($umkm->latitude && $umkm->longitude)
                    <div class="border border-neutral-300 rounded-3xl p-6 bg-white shadow-sm mt-8">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-heading font-bold text-xl text-tertiary">Lokasi</h3>
                            <a href="{{ route('peta.index', ['search' => $umkm->name]) }}" class="text-sm font-medium text-primary hover:underline inline-flex items-center gap-1">
                                Lihat di Peta <span aria-hidden="true">→</span>
                            </a>
                        </div>
                        <div class="h-64 rounded-xl overflow-hidden border border-neutral-200 relative z-0">
                            <div id="detail-map" class="w-full h-full z-10 relative" aria-label="Peta lokasi {{ $umkm->name }}"></div>
                        </div>
                        <p class="text-xs text-tertiary/60 mt-3">{{ $umkm->address }} (Lat: {{ $umkm->latitude }}, Lng: {{ $umkm->longitude }})</p>
                    </div>

                    @push('scripts')
                        @vite('resources/js/map.js')
                        <script>
                            document.addEventListener("DOMContentLoaded", () => {
                                const lat = {{ $umkm->latitude }};
                                const lng = {{ $umkm->longitude }};
                                const mapContainer = document.getElementById('detail-map');
                                
                                if(mapContainer && window.L) {
                                    const map = L.map('detail-map', {
                                        zoomControl: false,
                                        scrollWheelZoom: false,
                                        dragging: false
                                    }).setView([lat, lng], 16);
                                    
                                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                        attribution: '&copy; OpenStreetMap contributors'
                                    }).addTo(map);
                                    
                                    L.marker([lat, lng]).addTo(map);
                                }
                            });
                        </script>
                    @endpush
                @endif
            </div>

            <div class="lg:col-span-5">
                <h1 class="font-heading text-4xl md:text-5xl font-bold text-tertiary mb-2 leading-tight">{{ $umkm->name }}</h1>
                @if($umkm->owner_name)
                    <p class="text-tertiary/60 font-medium mb-6">Oleh: {{ $umkm->owner_name }}</p>
                @else
                    <div class="mb-6"></div>
                @endif
                
                <div class="prose prose-lg text-tertiary/80 mb-10">
                    <p class="leading-relaxed">{{ $umkm->description ?? 'Deskripsi belum tersedia.' }}</p>
                </div>

                <div class="space-y-6 border-t border-neutral-200 pt-8">
                    @if($umkm->address)
                    <div class="flex gap-4 items-start">
                        <div class="bg-neutral p-3 rounded-xl text-primary shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-tertiary mb-1">Alamat</h3>
                            <p class="text-tertiary/70">{{ $umkm->address }}</p>
                        </div>
                    </div>
                    @endif

                    @if($umkm->opening_hours)
                    <div class="flex gap-4 items-start">
                        <div class="bg-neutral p-3 rounded-xl text-primary shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-tertiary mb-1">Jam Operasional</h3>
                            <p class="text-tertiary/70">{{ $umkm->opening_hours }}</p>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="mt-10 flex flex-wrap gap-4">
                    @if($umkm->whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->whatsapp) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 bg-primary text-white font-medium px-6 py-3.5 rounded-xl hover:bg-primary/90 transition-colors flex-1 md:flex-none">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                            Hubungi via WhatsApp
                        </a>
                    @endif

                    @if($umkm->instagram)
                        <a href="https://instagram.com/{{ ltrim($umkm->instagram, '@') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 bg-transparent text-tertiary border border-neutral-300 font-medium px-6 py-3.5 rounded-xl hover:bg-neutral transition-colors flex-1 md:flex-none">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                            Instagram
                        </a>
                    @endif
                    @if($umkm->google_maps_url)
                        <a href="{{ $umkm->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 bg-transparent text-tertiary border border-neutral-300 font-medium px-6 py-3.5 rounded-xl hover:bg-neutral transition-colors flex-1 md:flex-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Buka Lokasi di Google Maps
                        </a>
                    @endif
                    
                    @if(!$umkm->whatsapp && !$umkm->instagram && !$umkm->google_maps_url)
                        <div class="w-full sm:w-auto px-6 py-3.5 bg-neutral-100 rounded-xl text-tertiary/60 font-medium text-sm text-center">
                            Informasi kontak belum tersedia.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    @if(isset($products) && $products->count() > 0)
    <div class="container pb-12 max-w-6xl mx-auto">
        <div class="pt-12 border-t border-neutral-200">
            <h2 class="font-heading text-3xl font-bold text-tertiary mb-8">Produk dari {{ $umkm->name }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($products as $product)
                <a href="{{ route('product.show', $product->slug) }}" class="group bg-white rounded-2xl overflow-hidden border border-neutral-200 hover:border-primary/30 transition-all hover:shadow-lg hover:-translate-y-1 block">
                    <div class="aspect-[4/3] bg-neutral overflow-hidden relative">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-500" loading="lazy">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-tertiary/30">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-lg text-tertiary group-hover:text-primary transition-colors mb-2 line-clamp-1">{{ $product->name }}</h3>
                        <p class="text-sm text-tertiary/70 line-clamp-2 mb-4">{{ $product->description }}</p>
                        <div class="text-primary font-bold">
                            {{ $product->price ? 'Rp' . number_format($product->price, 0, ',', '.') : 'Harga belum tersedia' }}
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            @if($umkm->products()->where('is_active', true)->count() > 6)
                <div class="mt-8 text-center">
                    <a href="{{ route('product.index', ['umkm' => $umkm->slug]) }}" class="inline-flex items-center gap-2 bg-neutral text-tertiary border border-neutral-300 font-medium px-6 py-3 rounded-xl hover:bg-neutral-200 transition-colors">
                        Lihat semua produk <span aria-hidden="true">→</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
    @endif
</x-layout>
