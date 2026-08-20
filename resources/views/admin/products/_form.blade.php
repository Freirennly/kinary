@csrf
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <div class="space-y-6">
        <div class="bg-white p-6 rounded-2xl border border-neutral-300 shadow-sm space-y-5">
            <h3 class="font-heading font-semibold text-lg text-primary border-b border-neutral-200 pb-3">Informasi Utama</h3>
            
            <div>
                <label for="umkm_id" class="block text-sm font-medium text-tertiary mb-1">Pilih UMKM <span class="text-red-500">*</span></label>
                <select name="umkm_id" id="umkm_id" required class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm bg-white">
                    <option value="">Pilih UMKM yang memiliki produk ini.</option>
                    @foreach($umkms as $umkm)
                        <option value="{{ $umkm->id }}" {{ old('umkm_id', $product->umkm_id ?? '') == $umkm->id ? 'selected' : '' }}>{{ $umkm->name }}</option>
                    @endforeach
                </select>
                @error('umkm_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-tertiary mb-1">Nama Produk <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $product->name ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm">
                <p class="text-xs text-tertiary/60 mt-1">Nama barang atau jasa yang ditawarkan.</p>
                @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="price" class="block text-sm font-medium text-tertiary mb-1">Harga (Rp)</label>
                <input type="number" name="price" id="price" value="{{ old('price', $product->price ?? '') }}" min="0" placeholder="Contoh: 15000" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm">
                <p class="text-xs text-tertiary/60 mt-1">Masukkan angka tanpa perlu menulis Rp. Kosongkan jika harga belum tersedia.</p>
                @error('price') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center gap-3 bg-neutral/30 p-4 rounded-xl">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }} class="w-5 h-5 rounded text-primary focus:ring-primary">
                <label for="is_active" class="text-sm font-medium text-tertiary">Produk Aktif (Tampil di Katalog)</label>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white p-6 rounded-2xl border border-neutral-300 shadow-sm space-y-5">
            <h3 class="font-heading font-semibold text-lg text-primary border-b border-neutral-200 pb-3">Detail Tambahan</h3>
            
            <div>
                <label for="description" class="block text-sm font-medium text-tertiary mb-1">Deskripsi Produk</label>
                <textarea name="description" id="description" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm">{{ old('description', $product->description ?? '') }}</textarea>
                @error('description') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div x-data="imagePreview('{{ isset($product) && $product->image ? Storage::url($product->image) : '' }}')">
                <label class="block text-sm font-medium text-tertiary mb-2">Foto Produk</label>
                
                <div x-show="imageUrl" class="mb-4 relative w-32 h-32" style="display: none;">
                    <img :src="imageUrl" class="w-full h-full rounded-xl object-cover border border-neutral-200">
                </div>
                
                @if(isset($product) && $product->image)
                    <div class="flex items-center gap-2 mb-4">
                        <input type="checkbox" name="remove_image" id="remove_image" value="1" class="w-4 h-4 rounded text-red-600 focus:ring-red-500">
                        <label for="remove_image" class="text-sm text-red-600 font-medium">Hapus gambar ini</label>
                    </div>
                @endif
                
                <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/jpg,image/webp" @change="fileChosen" class="w-full text-sm text-tertiary file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-colors">
                <p class="text-xs text-tertiary/60 mt-1">Gunakan foto produk yang jelas. Maksimal 2 MB.</p>
                @error('image') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 mt-8">
            <a href="{{ route('admin.products.index') }}" class="w-full sm:w-auto font-medium text-tertiary/70 hover:text-tertiary text-center py-2.5 rounded-xl border border-transparent hover:border-neutral-200 transition-colors">Batal</a>
            <button type="submit" class="w-full sm:w-auto bg-primary text-white px-8 py-2.5 rounded-xl font-medium hover:bg-primary/90 transition-colors">Simpan Produk</button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('imagePreview', (initialUrl) => ({
            imageUrl: initialUrl,
            fileChosen(event) {
                const file = event.target.files[0];
                if (file) {
                    this.imageUrl = URL.createObjectURL(file);
                    const removeCheckbox = document.getElementById('remove_image');
                    if (removeCheckbox) removeCheckbox.checked = false;
                }
            }
        }))
    })
</script>
