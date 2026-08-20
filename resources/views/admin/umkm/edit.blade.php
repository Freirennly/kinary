<x-admin-layout title="Kinarya | Edit UMKM">
    <x-slot:header>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.umkm.index') }}" class="text-tertiary/50 hover:text-primary truncate max-w-[150px] sm:max-w-none">Data UMKM</a>
            <span class="text-tertiary/30">/</span>
            <span class="truncate">Edit {{ $umkm->name }}</span>
        </div>
    </x-slot>

    <form action="{{ route('admin.umkm.update', $umkm) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.umkm._form', ['umkm' => $umkm])
    </form>

    @foreach($umkm->umkm_images as $img)
    <form id="delete-img-{{ $img->id }}" action="{{ route('admin.umkm.image.destroy', [$umkm, $img]) }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>
    @endforeach
</x-admin-layout>
