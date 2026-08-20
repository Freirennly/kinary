<x-admin-layout title="Kinarya | Kelola Produk">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-heading text-2xl font-bold text-tertiary">Data Produk</h1>
            <p class="text-sm text-tertiary/70 mt-1">Kelola data katalog produk UMKM Desa Karanganyar</p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('admin.products.import.index') }}" class="inline-flex items-center justify-center gap-2 bg-neutral-200 text-tertiary font-medium px-5 py-2.5 rounded-xl hover:bg-neutral-300 transition-colors text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                Import Produk
            </a>
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center gap-2 bg-primary text-white font-medium px-5 py-2.5 rounded-xl hover:bg-primary/90 transition-colors text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Tambah Produk
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-neutral-300 shadow-sm overflow-hidden mb-6">
        <div class="p-5 border-b border-neutral-200 bg-neutral/20 flex flex-col md:flex-row gap-4">
            <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-tertiary/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm bg-white">
                </div>
                
                <select name="umkm_id" class="px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm bg-white w-full sm:w-48" onchange="this.form.submit()">
                    <option value="">Semua UMKM</option>
                    @foreach($umkms as $umkm)
                        <option value="{{ $umkm->id }}" {{ request('umkm_id') == $umkm->id ? 'selected' : '' }}>{{ $umkm->name }}</option>
                    @endforeach
                </select>

                <select name="status" class="px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm bg-white w-full sm:w-32" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>

                <select name="image_status" class="px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm bg-white w-full sm:w-36" onchange="this.form.submit()">
                    <option value="">Semua Foto</option>
                    <option value="with_image" {{ request('image_status') === 'with_image' ? 'selected' : '' }}>Dengan Foto</option>
                    <option value="without_image" {{ request('image_status') === 'without_image' ? 'selected' : '' }}>Tanpa Foto</option>
                </select>
                
                <div class="flex flex-wrap gap-2 w-full sm:w-auto shrink-0 mt-2 sm:mt-0">
                    <button type="submit" class="bg-neutral text-tertiary border border-neutral-300 px-5 py-2.5 rounded-xl font-medium hover:bg-neutral-200 transition-colors text-sm">Terapkan Filter</button>
                    @if(request('search') || request('umkm_id') || request('status') || request('image_status'))
                        <a href="{{ route('admin.products.index') }}" class="flex items-center justify-center text-sm font-medium text-tertiary/70 hover:text-tertiary px-3">Reset Filter</a>
                    @endif
                </div>
            </form>
        </div>

        @php
            $activeFilters = 0;
            if(request('search')) $activeFilters++;
            if(request('umkm_id')) $activeFilters++;
            if(request('status')) $activeFilters++;
            if(request('image_status')) $activeFilters++;
        @endphp
        @if($activeFilters > 0)
            <div class="px-5 py-3 border-b border-neutral-200 bg-white">
                <span class="text-xs font-medium text-primary bg-primary/10 px-3 py-1 rounded-md">Filter Aktif: {{ $activeFilters }}</span>
            </div>
        @endif

        <!-- Desktop Table -->
        <div class="overflow-x-auto hidden lg:block">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-neutral/30 text-tertiary/70 border-b border-neutral-200">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Produk</th>
                        <th class="px-6 py-4 font-semibold">UMKM</th>
                        <th class="px-6 py-4 font-semibold">Harga</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200">
                    @forelse($products as $product)
                        <tr class="hover:bg-neutral/10 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-neutral-200 overflow-hidden shrink-0 border border-neutral-300">
                                        @if($product->image)
                                            <img src="{{ Storage::url($product->image) }}" class="w-full h-full object-cover" loading="lazy">
                                        @else
                                            <svg class="w-full h-full text-tertiary/30 p-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        @endif
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-medium text-tertiary">{{ $product->name }}</span>
                                        @if($product->image)
                                            <span class="text-xs text-green-600 font-medium">Foto tersedia</span>
                                        @else
                                            <span class="text-xs text-tertiary/50">Belum ada foto</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-tertiary/80">{{ $product->umkm->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-tertiary/80">
                                {{ $product->price ? 'Rp' . number_format($product->price, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($product->is_active)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-green-100 text-green-700 border border-green-200">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-neutral-200 text-tertiary/70 border border-neutral-300">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="inline-flex items-center gap-1 text-sm font-medium text-primary hover:underline">
                                    Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm font-medium text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-tertiary/50">
                                Belum ada data produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile Cards -->
    <div class="lg:hidden flex flex-col gap-4 mb-6">
        @forelse($products as $product)
        <div class="bg-white rounded-2xl border border-neutral-300 overflow-hidden shadow-sm p-4">
            <div class="flex gap-4 items-start mb-4">
                <div class="w-16 h-16 rounded-xl bg-neutral-200 overflow-hidden shrink-0 border border-neutral-300">
                    @if($product->image)
                        <img src="{{ Storage::url($product->image) }}" class="w-full h-full object-cover" loading="lazy">
                    @else
                        <svg class="w-full h-full text-tertiary/30 p-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    @endif
                </div>
                <div class="flex-grow min-w-0">
                    <h3 class="font-semibold text-tertiary truncate text-base mb-1">{{ $product->name }}</h3>
                    <p class="text-sm text-tertiary/80 mb-2 truncate">UMKM: {{ $product->umkm->name ?? '-' }}</p>
                    <div class="flex flex-wrap items-center gap-2">
                        @if($product->is_active)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-green-50 text-green-700 text-[11px] font-semibold ring-1 ring-inset ring-green-600/20">Aktif</span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-neutral-100 text-tertiary/70 text-[11px] font-semibold ring-1 ring-inset ring-neutral-300">Nonaktif</span>
                        @endif
                        <span class="inline-flex items-center text-[11px] font-medium text-tertiary bg-neutral-100 px-2 py-0.5 rounded-md">
                            {{ $product->price ? 'Rp' . number_format($product->price, 0, ',', '.') : '-' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-neutral-100">
                <a href="{{ route('admin.products.edit', $product->id) }}" class="text-sm font-medium text-primary hover:bg-primary/5 px-4 py-2 rounded-lg transition-colors inline-flex items-center justify-center min-w-[80px]">Edit</a>
                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-sm font-medium text-red-600 hover:bg-red-50 px-4 py-2 rounded-lg transition-colors inline-flex items-center justify-center min-w-[80px]">Hapus</button>
                </form>
            </div>
        </div>
        @empty
            <div class="bg-white rounded-2xl border border-neutral-300 p-8 text-center text-tertiary/60 shadow-sm">
                Belum ada data produk.
            </div>
        @endforelse
    </div>

    @if($products->hasPages())
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-2 text-sm text-tertiary">
                <label for="per_page">Tampilkan:</label>
                <select id="per_page" onchange="window.location.href=this.value" class="border border-neutral-300 rounded-md py-1.5 px-3 focus:ring-primary focus:border-primary text-left bg-white">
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
    @endif
</x-admin-layout>
