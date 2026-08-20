<x-admin-layout title="Kinarya | Preview Import">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-heading text-2xl font-bold text-tertiary">Preview Import</h1>
            <p class="text-sm text-tertiary/70 mt-1">Review data hasil pencocokan (matching) sebelum melakukan import final.</p>
        </div>
        <form action="{{ route('admin.products.import.cancel') }}" method="POST">
            @csrf
            <button type="submit" class="inline-flex items-center justify-center gap-2 bg-neutral-200 text-tertiary font-medium px-5 py-2.5 rounded-xl hover:bg-neutral-300 transition-colors shrink-0 text-sm">
                Batalkan & Kembali
            </button>
        </form>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl border border-neutral-300 shadow-sm text-center">
            <div class="text-2xl font-bold text-tertiary">{{ $stats['total'] }}</div>
            <div class="text-xs text-tertiary/70 uppercase tracking-wider font-medium mt-1">TOTAL DATA</div>
        </div>
        <div class="bg-green-50 p-4 rounded-xl border border-green-200 shadow-sm text-center">
            <div class="text-2xl font-bold text-green-700">{{ $stats['matched'] }}</div>
            <div class="text-xs text-green-700/70 uppercase tracking-wider font-medium mt-1">MATCHED</div>
        </div>
        <div class="bg-red-50 p-4 rounded-xl border border-red-200 shadow-sm text-center">
            <div class="text-2xl font-bold text-red-700">{{ $stats['unmatched'] }}</div>
            <div class="text-xs text-red-700/70 uppercase tracking-wider font-medium mt-1">UNMATCHED</div>
        </div>
        <div class="bg-yellow-50 p-4 rounded-xl border border-yellow-200 shadow-sm text-center">
            <div class="text-2xl font-bold text-yellow-700">{{ $stats['ambiguous'] }}</div>
            <div class="text-xs text-yellow-700/70 uppercase tracking-wider font-medium mt-1">AMBIGUOUS</div>
        </div>
        <div class="bg-orange-50 p-4 rounded-xl border border-orange-200 shadow-sm text-center">
            <div class="text-2xl font-bold text-orange-700">{{ $stats['invalid'] }}</div>
            <div class="text-xs text-orange-700/70 uppercase tracking-wider font-medium mt-1">INVALID</div>
        </div>
        <div class="bg-neutral-100 p-4 rounded-xl border border-neutral-300 shadow-sm text-center">
            <div class="text-2xl font-bold text-tertiary/70">{{ $stats['duplicate'] }}</div>
            <div class="text-xs text-tertiary/50 uppercase tracking-wider font-medium mt-1">DUPLICATE</div>
        </div>
        <div class="bg-primary/10 p-4 rounded-xl border border-primary/20 shadow-sm text-center col-span-2 md:col-span-4 lg:col-span-1">
            <div class="text-2xl font-bold text-primary">{{ $toInsertCount }}</div>
            <div class="text-xs text-primary/70 uppercase tracking-wider font-medium mt-1">READY</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-neutral-300 shadow-sm overflow-hidden mb-8">
        <div class="p-5 border-b border-neutral-200 bg-neutral/20 flex flex-col md:flex-row gap-4 justify-between items-center">
            <form action="{{ route('admin.products.import.preview') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full max-w-2xl">
                <div class="relative flex-1">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama UMKM atau produk..." class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm bg-white">
                </div>
                
                <select name="filter" class="px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm bg-white w-full sm:w-48" onchange="this.form.submit()">
                    <option value="all" {{ $filter == 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="ready" {{ $filter == 'ready' ? 'selected' : '' }}>Ready</option>
                    <option value="unmatched" {{ $filter == 'unmatched' ? 'selected' : '' }}>Unmatched</option>
                    <option value="ambiguous" {{ $filter == 'ambiguous' ? 'selected' : '' }}>Ambiguous</option>
                    <option value="invalid" {{ $filter == 'invalid' ? 'selected' : '' }}>Invalid</option>
                    <option value="duplicate" {{ $filter == 'duplicate' ? 'selected' : '' }}>Duplicate</option>
                </select>
                
                <button type="submit" class="bg-neutral text-tertiary border border-neutral-300 px-5 py-2.5 rounded-xl font-medium hover:bg-neutral-200 transition-colors text-sm shrink-0">Filter</button>
            </form>

            @if($toInsertCount > 0)
                <form action="{{ route('admin.products.import.commit') }}" method="POST" onsubmit="return confirm('{{ $toInsertCount }} produk akan ditambahkan ke katalog.\n\nData UMKM existing tidak akan diubah.\nProduk duplicate dan data bermasalah tidak akan diimport.\n\nLanjutkan?');">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center gap-2 bg-primary text-white font-medium px-6 py-2.5 rounded-xl hover:bg-primary/90 transition-colors whitespace-nowrap">
                        Import {{ $toInsertCount }} Produk
                    </button>
                </form>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-neutral/30 text-tertiary/70 border-b border-neutral-200">
                    <tr>
                        <th class="px-6 py-4 font-semibold">No</th>
                        <th class="px-6 py-4 font-semibold">UMKM</th>
                        <th class="px-6 py-4 font-semibold">Produk</th>
                        <th class="px-6 py-4 font-semibold">Harga</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200">
                    @forelse($preview as $index => $row)
                        <tr class="hover:bg-neutral/10 transition-colors">
                            <td class="px-6 py-4 text-tertiary/50">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 text-tertiary/80">{{ $row['umkm'] ?: '-' }}</td>
                            <td class="px-6 py-4 font-medium text-tertiary">{{ $row['product'] ?: '-' }}</td>
                            <td class="px-6 py-4 text-tertiary/80">
                                {{ $row['price'] ? 'Rp' . number_format($row['price'], 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($row['status'] === 'READY')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-primary/10 text-primary border border-primary/20">READY</span>
                                @elseif($row['status'] === 'UNMATCHED')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-red-100 text-red-700 border border-red-200">UNMATCHED</span>
                                @elseif($row['status'] === 'AMBIGUOUS')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-yellow-100 text-yellow-700 border border-yellow-200">AMBIGUOUS</span>
                                @elseif($row['status'] === 'DUPLICATE')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-neutral-200 text-tertiary/70 border border-neutral-300">DUPLICATE</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-orange-100 text-orange-700 border border-orange-200">INVALID</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-tertiary/70">
                                <div class="flex flex-col gap-1">
                                    <span>{{ $row['problem'] ?: '-' }}</span>
                                    @if(isset($row['image_status']) && $row['image_status'] !== 'IMAGE_EMPTY')
                                        <span class="text-xs font-medium text-orange-600">{{ $row['image_status'] }}: Gambar diabaikan</span>
                                    @elseif(isset($row['image_status']) && $row['image_status'] === 'IMAGE_EMPTY')
                                        <span class="text-xs font-medium text-tertiary/50">IMAGE_EMPTY</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-tertiary/50">
                                Tidak ada data yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
