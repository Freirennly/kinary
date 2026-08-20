<x-layout title="Kinarya | UMKM" description="Jelajahi UMKM dan usaha lokal Desa Karanganyar, Kecamatan Sukoharjo, Kabupaten Wonosobo.">
    <div class="bg-neutral/30 border-b border-neutral/50">
        <div class="container py-12 md:py-16 text-center max-w-4xl mx-auto">
            <span class="inline-block font-semibold text-primary tracking-wider text-sm uppercase mb-3">KATALOG UMKM</span>
            <h1 class="font-heading text-4xl md:text-5xl font-bold text-tertiary mb-4">Temukan UMKM Karanganyar</h1>
            <p class="text-tertiary/70 text-lg mb-10 max-w-2xl mx-auto">
                Jelajahi usaha dan produk lokal dari Desa Karanganyar.
            </p>

            <form action="{{ route('umkm.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 max-w-3xl mx-auto bg-white p-2 rounded-2xl shadow-sm border border-neutral-300">
                <div class="flex-grow flex items-center px-4">
                    <svg class="w-5 h-5 text-tertiary/40 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <label for="search" class="sr-only">Cari UMKM</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari UMKM..." class="w-full py-3 bg-transparent border-none focus:outline-none focus:ring-0 text-tertiary placeholder:text-tertiary/40">
                </div>
                <div class="w-full md:w-56 border-t md:border-t-0 md:border-l border-neutral-200">
                    <label for="category" class="sr-only">Kategori</label>
                    <select name="category" id="category" class="w-full px-4 py-3 bg-transparent border-none focus:outline-none focus:ring-0 appearance-none text-tertiary cursor-pointer">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="bg-primary text-white font-medium px-8 py-3 rounded-xl hover:bg-primary/90 transition-colors shrink-0">Cari</button>
            </form>
        </div>
    </div>

    <section class="container py-12">
        @if($featuredUmkms && $featuredUmkms->isNotEmpty())
        <div class="mb-16">
            <h2 class="font-heading font-bold text-2xl text-tertiary mb-6">Pilihan UMKM</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                @foreach($featuredUmkms as $umkm)
                    <a href="{{ route('umkm.show', $umkm) }}" class="group block bg-white rounded-2xl overflow-hidden border border-neutral-300 shadow-sm hover:shadow-md transition-shadow">
                        <div class="aspect-[4/3] bg-neutral relative overflow-hidden">
                            <img src="{{ Storage::url($umkm->image) }}" alt="{{ $umkm->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.02]" loading="eager">
                            <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-medium text-tertiary">{{ $umkm->category }}</div>
                        </div>
                        <div class="p-5">
                            <h3 class="font-heading font-semibold text-lg text-primary mb-2">{{ $umkm->name }}</h3>
                            <p class="text-tertiary/70 text-sm mb-4 line-clamp-2">{{ $umkm->description }}</p>
                            <span class="text-primary font-medium text-sm inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                                Lihat detail <span aria-hidden="true">→</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        <div class="flex flex-col sm:flex-row items-center justify-between mb-8 gap-4 border-b border-neutral-200 pb-4">
            <div class="flex items-center gap-3 text-sm text-tertiary/70">
                <span class="font-medium bg-neutral px-3 py-1 rounded-lg">{{ $totalUmkms }} UMKM</span>
                <span class="font-medium bg-neutral px-3 py-1 rounded-lg">{{ $totalCategories }} Kategori</span>
            </div>
            @if(request()->hasAny(['search', 'category']))
                <a href="{{ route('umkm.index') }}" class="text-sm font-medium text-tertiary/60 hover:text-primary transition-colors">Hapus Filter</a>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            @forelse($umkms as $umkm)
                <a href="{{ route('umkm.show', $umkm) }}" class="group block bg-white rounded-2xl overflow-hidden border border-neutral-300 hover:border-primary/30 transition-colors">
                    <div class="aspect-[4/3] bg-neutral relative overflow-hidden">
                        @if($umkm->image)
                            <img src="{{ Storage::url($umkm->image) }}" alt="{{ $umkm->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.02]" loading="lazy">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-neutral-200 text-tertiary/50 transition-transform duration-500 group-hover:scale-[1.02]">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                        <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-medium text-tertiary">{{ $umkm->category }}</div>
                    </div>
                    <div class="p-5">
                        <h3 class="font-heading font-semibold text-lg text-primary mb-2">{{ $umkm->name }}</h3>
                        <p class="text-tertiary/70 text-sm mb-4 line-clamp-2">{{ $umkm->description }}</p>
                        @if($umkm->address)
                            <p class="text-tertiary/60 text-xs mb-4 truncate flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                {{ $umkm->address }}
                            </p>
                        @endif
                        <span class="text-primary font-medium text-sm inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            Lihat detail <span aria-hidden="true">→</span>
                        </span>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-16 text-center">
                    <div class="bg-neutral/50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-tertiary/40">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <h3 class="font-heading font-semibold text-2xl text-tertiary mb-2">UMKM tidak ditemukan</h3>
                    <p class="text-tertiary/70 mb-6">Coba gunakan kata kunci atau kategori lain.</p>
                    <a href="{{ route('umkm.index') }}" class="inline-flex items-center justify-center bg-primary text-white font-medium px-6 py-2.5 rounded-xl hover:bg-primary/90 transition-colors">Reset pencarian</a>
                </div>
            @endforelse
        </div>

        @if($umkms->hasPages())
            <div class="mt-12 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-2 text-sm text-tertiary">
                    <label for="per_page">Tampilkan:</label>
                    <select id="per_page" onchange="window.location.href=this.value" class="border border-neutral-300 rounded-md py-1 px-2 focus:ring-primary focus:border-primary">
                        @php $currentPerPage = request('per_page', 15); @endphp
                        <option value="{{ request()->fullUrlWithQuery(['per_page' => 15, 'page' => 1]) }}" {{ $currentPerPage == 15 ? 'selected' : '' }}>15</option>
                        <option value="{{ request()->fullUrlWithQuery(['per_page' => 20, 'page' => 1]) }}" {{ $currentPerPage == 20 ? 'selected' : '' }}>20</option>
                        <option value="{{ request()->fullUrlWithQuery(['per_page' => 50, 'page' => 1]) }}" {{ $currentPerPage == 50 ? 'selected' : '' }}>50</option>
                        <option value="{{ request()->fullUrlWithQuery(['per_page' => 'all', 'page' => 1]) }}" {{ $currentPerPage == 'all' ? 'selected' : '' }}>Semua (Max 100)</option>
                    </select>
                </div>
                <div class="flex-grow flex sm:justify-end">
                    {{ $umkms->links() }}
                </div>
            </div>
        @endif
    </section>
</x-layout>
