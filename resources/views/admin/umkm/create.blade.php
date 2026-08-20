<x-admin-layout title="Kinarya | Tambah UMKM">
    <x-slot:header>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.umkm.index') }}" class="text-tertiary/50 hover:text-primary">Data UMKM</a>
            <span class="text-tertiary/30">/</span>
            <span>Tambah Baru</span>
        </div>
    </x-slot>

    <form action="{{ route('admin.umkm.store') }}" method="POST" enctype="multipart/form-data">
        @include('admin.umkm._form')
    </form>
</x-admin-layout>
