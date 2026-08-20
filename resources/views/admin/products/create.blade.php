<x-admin-layout title="Kinarya | Tambah Produk">
    <div class="mb-8">
        <h1 class="font-heading text-2xl font-bold text-tertiary">Tambah Produk</h1>
        <p class="text-sm text-tertiary/70 mt-1">Tambahkan produk baru ke dalam katalog UMKM</p>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @include('admin.products._form')
    </form>
</x-admin-layout>
