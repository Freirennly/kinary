<x-admin-layout title="Kinarya | Dashboard">
    <x-slot:header>Dashboard</x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-neutral-300 shadow-sm">
            <p class="text-tertiary/60 text-sm font-medium mb-1">Total UMKM</p>
            <p class="font-heading text-4xl font-bold text-primary">{{ $totalUmkm }}</p>
        </div>
        
        <div class="bg-white p-6 rounded-2xl border border-neutral-300 shadow-sm">
            <p class="text-tertiary/60 text-sm font-medium mb-1">UMKM Aktif</p>
            <p class="font-heading text-4xl font-bold text-primary">{{ $activeUmkm }}</p>
        </div>
        
        <div class="bg-white p-6 rounded-2xl border border-neutral-300 shadow-sm">
            <p class="text-tertiary/60 text-sm font-medium mb-1">Kategori</p>
            <p class="font-heading text-4xl font-bold text-primary">{{ $totalCategory }}</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-neutral-300 shadow-sm flex flex-col gap-4">
            <div>
                <p class="text-tertiary/60 text-sm font-medium mb-1">Total Produk</p>
                <p class="font-heading text-2xl font-bold text-primary">{{ $totalProducts }}</p>
            </div>
            <div class="pt-4 border-t border-neutral-100 flex gap-4">
                <div>
                    <p class="text-tertiary/60 text-sm font-medium mb-1">Dengan Foto</p>
                    <p class="font-heading text-xl font-bold text-green-600">{{ $products_with_image ?? 0 }}</p>
                </div>
                <div>
                    <p class="text-tertiary/60 text-sm font-medium mb-1">Tanpa Foto</p>
                    <p class="font-heading text-xl font-bold text-red-500">{{ $products_without_image ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-neutral-300 shadow-sm flex flex-col gap-4">
            <div>
                <p class="text-tertiary/60 text-sm font-medium mb-1">Map Ready (Koordinat)</p>
                <p class="font-heading text-2xl font-bold text-primary">{{ $withCoord }}</p>
            </div>
            <div class="pt-4 border-t border-neutral-100">
                <p class="text-tertiary/60 text-sm font-medium mb-1">Tanpa Koordinat</p>
                <p class="font-heading text-xl font-bold text-red-500">{{ $withoutCoord }}</p>
            </div>
        </div>
    </div>
</x-admin-layout>
