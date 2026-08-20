<x-admin-layout title="Kinarya | Edit Produk">
    <div class="mb-8">
        <h1 class="font-heading text-2xl font-bold text-tertiary">Edit Produk</h1>
        <p class="text-sm text-tertiary/70 mt-1">Perbarui informasi produk UMKM</p>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.products._form')
    </form>
</x-admin-layout>
