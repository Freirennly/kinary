<x-admin-layout title="Kinarya | Manajemen UMKM">
    <x-slot:header>Data UMKM</x-slot>

    <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <form action="{{ route('admin.umkm.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama..." class="px-4 py-2 rounded-xl border border-neutral-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary w-full sm:w-auto">
            <select name="category" class="px-4 py-2 rounded-xl border border-neutral-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary bg-white w-full sm:w-auto">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            <div class="flex flex-wrap gap-2 w-full sm:w-auto">
                <x-button type="submit" variant="outline" class="py-2 text-sm">Terapkan Filter</x-button>
                @if(request()->hasAny(['search', 'category']) && (request('search') != '' || request('category') != ''))
                    <x-button href="{{ route('admin.umkm.index') }}" variant="ghost" class="py-2 text-sm text-tertiary/60">Reset Filter</x-button>
                @endif
            </div>
        </form>

        <x-button href="{{ route('admin.umkm.create') }}" variant="primary" class="shrink-0 py-2.5 w-full md:w-auto justify-center">
            + Tambah UMKM
        </x-button>
    </div>

    @php
        $activeFilters = 0;
        if(request('search')) $activeFilters++;
        if(request('category')) $activeFilters++;
    @endphp
    @if($activeFilters > 0)
        <div class="mb-4 text-sm font-medium text-primary">
            <span class="bg-primary/10 px-3 py-1 rounded-md">Filter Aktif: {{ $activeFilters }}</span>
        </div>
    @endif

    <!-- Desktop Table -->
    <div class="bg-white rounded-2xl border border-neutral-300 overflow-hidden shadow-sm hidden lg:block">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-neutral/50 border-b border-neutral-300 text-sm text-tertiary/70">
                        <th class="p-4 font-semibold w-16">Foto</th>
                        <th class="p-4 font-semibold">Nama UMKM</th>
                        <th class="p-4 font-semibold">Kategori</th>
                        <th class="p-4 font-semibold">Status</th>
                        <th class="p-4 font-semibold">Peta</th>
                        <th class="p-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200">
                    @forelse($umkms as $umkm)
                    <tr class="hover:bg-neutral/10 transition-colors">
                        <td class="p-4">
                            <div class="w-10 h-10 rounded-lg overflow-hidden bg-neutral-200">
                                @if($umkm->image)
                                    <img src="{{ Storage::url($umkm->image) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-tertiary/30">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="p-4 font-medium text-tertiary">{{ $umkm->name }}</td>
                        <td class="p-4 text-sm text-tertiary/70">{{ $umkm->category }}</td>
                        <td class="p-4">
                            @if($umkm->is_active)
                                <span class="inline-flex items-center px-2 py-1 rounded-md bg-green-50 text-green-700 text-xs font-semibold ring-1 ring-inset ring-green-600/20">Aktif</span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 rounded-md bg-red-50 text-red-700 text-xs font-semibold ring-1 ring-inset ring-red-600/10">Nonaktif</span>
                            @endif
                        </td>
                        <td class="p-4">
                            @if($umkm->latitude && $umkm->longitude)
                                <span class="inline-flex items-center text-xs text-primary font-medium gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                    Tersedia
                                </span>
                            @else
                                <span class="text-xs text-tertiary/40 italic">Kosong</span>
                            @endif
                        </td>
                        <td class="p-4 text-right">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('admin.umkm.edit', $umkm) }}" class="text-sm font-medium text-primary hover:underline">Edit</a>
                                <form action="{{ route('admin.umkm.destroy', $umkm) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus UMKM ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-medium text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-tertiary/60">
                            Belum ada data UMKM. <a href="{{ route('admin.umkm.create') }}" class="text-primary hover:underline">Tambah data baru</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile Cards -->
    <div class="lg:hidden flex flex-col gap-4">
        @forelse($umkms as $umkm)
        <div class="bg-white rounded-2xl border border-neutral-300 overflow-hidden shadow-sm p-4">
            <div class="flex gap-4 items-start mb-4">
                <div class="w-16 h-16 rounded-xl overflow-hidden bg-neutral-200 shrink-0 border border-neutral-300">
                    @if($umkm->image)
                        <img src="{{ Storage::url($umkm->image) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-tertiary/30">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    @endif
                </div>
                <div class="flex-grow min-w-0">
                    <h3 class="font-semibold text-tertiary truncate text-base mb-1">{{ $umkm->name }}</h3>
                    <p class="text-sm text-tertiary/70 mb-2">{{ $umkm->category }}</p>
                    <div class="flex flex-wrap items-center gap-2">
                        @if($umkm->is_active)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-green-50 text-green-700 text-[11px] font-semibold ring-1 ring-inset ring-green-600/20">Aktif</span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-red-50 text-red-700 text-[11px] font-semibold ring-1 ring-inset ring-red-600/10">Nonaktif</span>
                        @endif
                        @if($umkm->latitude && $umkm->longitude)
                            <span class="inline-flex items-center text-[11px] text-primary font-medium gap-1 bg-primary/5 px-2 py-0.5 rounded-md">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                Peta
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-neutral-100">
                <a href="{{ route('admin.umkm.edit', $umkm) }}" class="text-sm font-medium text-primary hover:bg-primary/5 px-4 py-2 rounded-lg transition-colors inline-flex items-center justify-center min-w-[80px]">Edit</a>
                <form action="{{ route('admin.umkm.destroy', $umkm) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus UMKM ini?');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm font-medium text-red-600 hover:bg-red-50 px-4 py-2 rounded-lg transition-colors inline-flex items-center justify-center min-w-[80px]">Hapus</button>
                </form>
            </div>
        </div>
        @empty
            <div class="bg-white rounded-2xl border border-neutral-300 p-8 text-center text-tertiary/60 shadow-sm">
                Belum ada data UMKM. <br><a href="{{ route('admin.umkm.create') }}" class="text-primary hover:underline font-medium mt-2 inline-block">Tambah data baru</a>
            </div>
        @endforelse
    </div>
    
    @if($umkms->hasPages())
        <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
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
                {{ $umkms->links() }}
            </div>
        </div>
    @endif
</x-admin-layout>
