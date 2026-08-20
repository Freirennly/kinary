<x-layout title="Kinarya | Produk" description="Temukan berbagai produk lokal unggulan dari UMKM di Desa Karanganyar, Wonosobo.">
    <div class="bg-primary/5 py-12 md:py-20 border-b border-primary/10">
        <div class="container max-w-6xl mx-auto text-center">
            <h1 class="text-sm font-bold tracking-widest text-primary uppercase mb-3">PRODUK LOKAL</h1>
            <h2 class="font-heading text-4xl md:text-5xl font-bold text-tertiary mb-6">Temukan produk dari UMKM Karanganyar.</h2>
            <p class="text-tertiary/70 text-lg max-w-2xl mx-auto mb-10">Jelajahi berbagai produk dan karya asli buatan masyarakat Desa Karanganyar. Dukung perekonomian lokal dengan membeli langsung dari UMKM kami.</p>
            
            <form action="{{ route('product.index') }}" method="GET" class="max-w-3xl mx-auto flex flex-col md:flex-row gap-3">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-tertiary/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..." class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-base shadow-sm">
                </div>
                
                <select name="umkm" class="px-4 py-3.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-base bg-white w-full md:w-64 shadow-sm" onchange="this.form.submit()">
                    <option value="">Semua UMKM</option>
                    @foreach($umkms as $umkm)
                        <option value="{{ $umkm->slug }}" {{ request('umkm') == $umkm->slug ? 'selected' : '' }}>{{ $umkm->name }}</option>
                    @endforeach
                </select>
                
                <button type="submit" class="bg-primary text-white font-medium px-8 py-3.5 rounded-xl hover:bg-primary/90 transition-colors shadow-sm">Cari</button>
                @if(request('search') || request('umkm'))
                    <a href="{{ route('product.index') }}" class="flex items-center justify-center font-medium text-tertiary/60 hover:text-tertiary px-4">Reset pencarian</a>
                @endif
            </form>
        </div>
    </div>

    <div class="container py-12 md:py-20 max-w-6xl mx-auto">
        @if($products->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($products as $product)
                <a href="{{ route('product.show', $product->slug) }}" class="group bg-white rounded-2xl overflow-hidden border border-neutral-200 hover:border-primary/30 transition-all hover:shadow-lg hover:-translate-y-1 block flex flex-col h-full">
                    <div class="aspect-[4/3] bg-neutral overflow-hidden relative shrink-0">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }} - {{ $product->umkm->name }}" class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-500" loading="lazy">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-tertiary/30">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <h3 class="font-bold text-lg text-tertiary group-hover:text-primary transition-colors mb-1 line-clamp-1">{{ $product->name }}</h3>
                        <p class="text-xs font-medium text-tertiary/50 mb-3 uppercase tracking-wider">{{ $product->umkm->name }} • {{ $product->umkm->category }}</p>
                        <div class="text-primary font-bold text-xl mb-4 mt-auto">
                            {{ $product->price ? 'Rp' . number_format($product->price, 0, ',', '.') : 'Harga belum tersedia' }}
                        </div>
                        <div class="w-full bg-neutral-100 text-tertiary font-medium py-2.5 rounded-lg text-center group-hover:bg-primary group-hover:text-white transition-colors text-sm">
                            Lihat Produk
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            <div class="mt-12 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-2 text-sm text-tertiary">
                    <label for="per_page">Tampilkan:</label>
                    <select id="per_page" onchange="window.location.href=this.value" class="border border-neutral-300 rounded-md py-1 px-2 focus:ring-primary focus:border-primary text-left">
                        @php $currentPerPage = request('per_page', 15); @endphp
                        <option value="{{ request()->fullUrlWithQuery(['per_page' => 15, 'page' => 1]) }}" {{ $currentPerPage == 15 ? 'selected' : '' }}>15</option>
                        <option value="{{ request()->fullUrlWithQuery(['per_page' => 20, 'page' => 1]) }}" {{ $currentPerPage == 20 ? 'selected' : '' }}>20</option>
                        <option value="{{ request()->fullUrlWithQuery(['per_page' => 50, 'page' => 1]) }}" {{ $currentPerPage == 50 ? 'selected' : '' }}>50</option>
                        <option value="{{ request()->fullUrlWithQuery(['per_page' => 'all', 'page' => 1]) }}" {{ $currentPerPage == 'all' ? 'selected' : '' }}>Semua (Max 100)</option>
                    </select>
                </div>
                <div class="flex-grow flex sm:justify-end">
                    {{ $products->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-20 bg-neutral/30 rounded-3xl border border-neutral-200">
                <svg class="w-16 h-16 text-tertiary/20 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <h3 class="text-xl font-bold text-tertiary mb-2">Produk tidak ditemukan</h3>
                <p class="text-tertiary/60">Belum ada produk yang sesuai dengan kriteria pencarian Anda.</p>
            </div>
        @endif
    </div>
</x-layout>
