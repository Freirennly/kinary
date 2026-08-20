<x-layout title="Kinarya | {{ $product->name }}" description="Produk {{ $product->name }} dari UMKM {{ $product->umkm->name }} Desa Karanganyar.">
    <div class="container py-8 md:py-12 max-w-5xl mx-auto">
        <div class="mb-8">
            <a href="{{ route('product.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-tertiary/70 hover:text-primary transition-colors">
                <span aria-hidden="true">←</span> Kembali ke Katalog Produk
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16">
            <div>
                <div class="rounded-3xl overflow-hidden aspect-[4/3] bg-neutral border border-neutral-300">
                    @if($product->image)
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }} - {{ $product->umkm->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-tertiary/20">
                            <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                    @endif
                </div>
            </div>

            <div class="flex flex-col">
                <h1 class="font-heading text-3xl md:text-4xl font-bold text-tertiary mb-4 leading-tight">{{ $product->name }}</h1>
                
                <div class="text-primary font-bold text-3xl mb-6">
                    {{ $product->price ? 'Rp' . number_format($product->price, 0, ',', '.') : 'Harga belum tersedia' }}
                </div>
                
                <div class="prose prose-lg text-tertiary/80 mb-10">
                    <p class="leading-relaxed">{{ $product->description ?? 'Deskripsi produk belum tersedia.' }}</p>
                </div>

                <div class="mt-auto bg-neutral/30 rounded-2xl p-6 border border-neutral-200">
                    <p class="text-xs font-bold text-tertiary/50 uppercase tracking-widest mb-2">Informasi Penjual</p>
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <div>
                            <h3 class="font-heading font-bold text-xl text-tertiary mb-1">{{ $product->umkm->name }}</h3>
                            <p class="text-sm font-medium text-tertiary/60">{{ $product->umkm->category }}</p>
                        </div>
                        <a href="{{ route('umkm.show', $product->umkm->slug) }}" class="text-sm font-medium text-primary hover:underline whitespace-nowrap">
                            Lihat UMKM
                        </a>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        @if($product->umkm->whatsapp)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $product->umkm->whatsapp) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 bg-primary text-white font-medium px-5 py-3 rounded-xl hover:bg-primary/90 transition-colors flex-1">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                                Hubungi UMKM
                            </a>
                        @endif
                        
                        @if($product->umkm->google_maps_url)
                            <a href="{{ $product->umkm->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 bg-neutral text-tertiary border border-neutral-300 font-medium px-5 py-3 rounded-xl hover:bg-neutral-200 transition-colors flex-1">
                                Buka Lokasi di Google Maps
                            </a>
                        @elseif($product->umkm->latitude && $product->umkm->longitude)
                            <a href="{{ route('peta.index', ['search' => $product->umkm->name]) }}" class="inline-flex items-center justify-center gap-2 bg-neutral text-tertiary border border-neutral-300 font-medium px-5 py-3 rounded-xl hover:bg-neutral-200 transition-colors flex-1">
                                Lihat di Peta
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
