<x-admin-layout title="Kinarya | Laporan Import">
    <div class="mb-8">
        <h1 class="font-heading text-2xl font-bold text-tertiary">IMPORT BERHASIL</h1>
        <p class="text-sm text-tertiary/70 mt-1">Laporan ringkasan hasil proses import data produk.</p>
    </div>

    <div class="bg-white rounded-2xl border border-neutral-300 shadow-sm overflow-hidden max-w-2xl">
        <div class="p-6 border-b border-neutral-200 bg-green-50/50">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-green-800">Proses Import Selesai</h2>
                    <p class="text-sm text-green-700/80">{{ $report['inserted'] }} produk berhasil ditambahkan ke dalam database tanpa merusak data UMKM.</p>
                </div>
            </div>
        </div>

        <div class="p-6">
            <h3 class="text-sm font-bold text-tertiary mb-4 uppercase tracking-wider">Ringkasan Data</h3>
            
            <div class="space-y-3">
                <div class="flex justify-between items-center py-2 border-b border-neutral-100">
                    <span class="text-tertiary/70 text-sm font-medium">Total Baris File</span>
                    <span class="font-bold text-tertiary">{{ $report['total'] }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-neutral-100">
                    <span class="text-tertiary/70 text-sm font-medium">Berhasil Diimport (READY)</span>
                    <span class="font-bold text-green-600">{{ $report['inserted'] }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-neutral-100">
                    <span class="text-tertiary/70 text-sm font-medium">Data Duplicate</span>
                    <span class="font-bold text-tertiary/50">{{ $report['duplicate'] }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-neutral-100">
                    <span class="text-tertiary/70 text-sm font-medium">UMKM Unmatched</span>
                    <span class="font-bold text-red-600">{{ $report['unmatched'] }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-neutral-100">
                    <span class="text-tertiary/70 text-sm font-medium">UMKM Ambiguous</span>
                    <span class="font-bold text-yellow-600">{{ $report['ambiguous'] }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-neutral-100">
                    <span class="text-tertiary/70 text-sm font-medium">Data Invalid</span>
                    <span class="font-bold text-orange-600">{{ $report['invalid'] }}</span>
                </div>
            </div>
            
            <div class="mt-8 bg-neutral/30 rounded-xl p-5 flex items-center justify-between border border-neutral-200">
                <div>
                    <span class="block text-xs font-bold text-tertiary/50 uppercase tracking-wider mb-1">Status Katalog</span>
                    <span class="text-sm font-medium text-tertiary">Total Produk Sekarang</span>
                </div>
                <span class="text-2xl font-bold text-primary">{{ $report['current_products'] }}</span>
            </div>

            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-end">
                <a href="{{ route('admin.products.import.index') }}" class="inline-flex items-center justify-center bg-white border border-neutral-300 text-tertiary px-6 py-2.5 rounded-xl font-medium hover:bg-neutral-50 transition-colors text-sm">
                    Import Lagi
                </a>
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center bg-primary text-white px-6 py-2.5 rounded-xl font-medium hover:bg-primary/90 transition-colors text-sm">
                    Lihat Produk
                </a>
            </div>
        </div>
    </div>
</x-admin-layout>
