@csrf
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Kolom Kiri -->
    <div class="space-y-6">
        <div class="bg-white p-6 rounded-2xl border border-neutral-300 shadow-sm space-y-5">
            <h3 class="font-heading font-semibold text-lg text-primary border-b border-neutral-200 pb-3">Informasi Utama</h3>
            
            <div>
                <label for="name" class="block text-sm font-medium text-tertiary mb-1">Nama UMKM <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $umkm->name ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm">
                @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="owner_name" class="block text-sm font-medium text-tertiary mb-1">Nama Pemilik</label>
                <input type="text" name="owner_name" id="owner_name" value="{{ old('owner_name', $umkm->owner_name ?? '') }}" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm">
                @error('owner_name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="category" class="block text-sm font-medium text-tertiary mb-1">Kategori <span class="text-red-500">*</span></label>
                <input type="text" name="category" id="category" value="{{ old('category', $umkm->category ?? '') }}" required placeholder="Contoh: Kuliner, Fashion, dll" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm">
                @error('category') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-tertiary mb-1">Deskripsi Singkat</label>
                <textarea name="description" id="description" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm">{{ old('description', $umkm->description ?? '') }}</textarea>
                @error('description') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            
            <div class="flex items-center gap-3 bg-neutral/30 p-4 rounded-xl">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $umkm->is_active ?? true) ? 'checked' : '' }} class="w-5 h-5 rounded text-primary focus:ring-primary">
                <label for="is_active" class="text-sm font-medium text-tertiary">UMKM Aktif (Tampil di Publik)</label>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-neutral-300 shadow-sm space-y-5">
            <h3 class="font-heading font-semibold text-lg text-primary border-b border-neutral-200 pb-3">Kontak & Media</h3>
            
            <div>
                <label for="phone" class="block text-sm font-medium text-tertiary mb-1">Nomor Telepon</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $umkm->phone ?? '') }}" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm">
                @error('phone') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="whatsapp" class="block text-sm font-medium text-tertiary mb-1">WhatsApp (Format: 628xxx)</label>
                <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp', $umkm->whatsapp ?? '') }}" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm">
                @error('whatsapp') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="instagram" class="block text-sm font-medium text-tertiary mb-1">Instagram Username (@)</label>
                <input type="text" name="instagram" id="instagram" value="{{ old('instagram', $umkm->instagram ?? '') }}" placeholder="@username" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm">
                @error('instagram') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-tertiary mb-2">Foto UMKM (Maks. 3 Foto)</label>
                
                @if(isset($umkm) && count($umkm->umkm_images) > 0)
                    <div class="mb-4">
                        <p class="text-xs text-tertiary/70 mb-2">{{ count($umkm->umkm_images) }}/3 foto digunakan.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            @foreach($umkm->umkm_images as $img)
                            <div class="relative group rounded-xl overflow-hidden border border-neutral-200">
                                <img src="{{ Storage::url($img->path) }}" class="w-full h-24 object-cover">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <button type="button" class="text-white text-xs bg-red-600 px-3 py-1.5 rounded-lg hover:bg-red-700 font-medium"
                                            onclick="if(confirm('Hapus foto ini?')) { document.getElementById('delete-img-{{ $img->id }}').submit(); }">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                @elseif(isset($umkm) && $umkm->image)
                    <div class="mb-4">
                        <p class="text-xs text-tertiary/70 mb-2">Foto lama (1/3)</p>
                        <img src="{{ Storage::url($umkm->image) }}" class="h-24 rounded-xl object-cover border border-neutral-200">
                    </div>
                @endif

                @php
                    $existingCount = isset($umkm) ? count($umkm->umkm_images) : (isset($umkm) && $umkm->image ? 1 : 0);
                    $remaining = 3 - $existingCount;
                @endphp

                @if($remaining > 0)
                <input type="file" name="images[]" id="images" multiple accept="image/*" class="w-full text-sm text-tertiary file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-colors"
                       onchange="checkFiles(this, {{ $remaining }})">
                <p class="text-xs text-tertiary/60 mt-1">Anda dapat mengupload maksimal {{ $remaining }} foto baru. (Maks 2MB/foto, format JPG/PNG/WEBP)</p>
                <div id="image-preview-container" class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-3 hidden"></div>
                @error('images') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                @error('images.*') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                @else
                <p class="text-sm font-medium text-orange-600 bg-orange-50 p-3 rounded-lg border border-orange-200">Batas maksimal 3 foto telah tercapai. Hapus foto lama untuk menambah foto baru.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Kolom Kanan -->
    <div class="space-y-6">
        <div class="bg-white p-6 rounded-2xl border border-neutral-300 shadow-sm space-y-5">
            <h3 class="font-heading font-semibold text-lg text-primary border-b border-neutral-200 pb-3">Lokasi (GIS)</h3>
            
            <div>
                <label for="address" class="block text-sm font-medium text-tertiary mb-1">Alamat Lengkap</label>
                <textarea name="address" id="address" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm">{{ old('address', $umkm->address ?? '') }}</textarea>
                @error('address') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="google_maps_url" class="block text-sm font-medium text-tertiary mb-1">Link Google Maps</label>
                <input type="url" name="google_maps_url" id="google_maps_url" value="{{ old('google_maps_url', $umkm->google_maps_url ?? '') }}" placeholder="Contoh: https://maps.app.goo.gl/xxxx" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm">
                <p class="text-xs text-tertiary/60 mt-1">Anda bisa menempelkan link Google Maps jika tidak ingin memasukkan koordinat secara manual.</p>
                @error('google_maps_url') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="paste_coordinate" class="block text-sm font-medium text-tertiary mb-1">Lokasi</label>
                <input type="text" id="paste_coordinate" placeholder="Contoh: -7.3907359, 109.7699339" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm">
                <p class="text-xs text-tertiary/60 mt-1">Tempel koordinat dari Google Maps, contoh: -7.3907359, 109.7699339</p>
                <p id="paste_error" class="text-xs text-red-500 mt-1 hidden"></p>
            </div>

            <div class="mt-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-2 gap-2">
                    <p class="text-sm text-tertiary font-medium">Tentukan lokasi UMKM</p>
                    <div class="flex gap-2">
                        <button type="button" id="btn-set-location" class="text-xs bg-primary/10 text-primary px-3 py-1.5 rounded-lg hover:bg-primary/20 transition-colors font-medium">Atur lokasi di peta</button>
                        <button type="button" id="btn-my-location" class="text-xs bg-neutral text-tertiary border border-neutral-300 px-3 py-1.5 rounded-lg hover:bg-neutral-200 transition-colors font-medium">Gunakan lokasi saya</button>
                    </div>
                </div>
                <div id="location-status" class="hidden mb-2 text-xs font-medium p-2.5 rounded-lg border"></div>
                <div class="rounded-xl overflow-hidden border border-neutral-300 h-[300px] z-0 relative mb-3">
                    <div id="admin-map" class="w-full h-full z-10 relative"></div>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-2">
                    <div>
                        <label for="latitude" class="block text-xs font-medium text-tertiary mb-1">Latitude</label>
                        <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $umkm->latitude ?? '') }}" class="w-full px-3 py-2 rounded-lg border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm bg-neutral/30" readonly>
                        @error('latitude') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="longitude" class="block text-xs font-medium text-tertiary mb-1">Longitude</label>
                        <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $umkm->longitude ?? '') }}" class="w-full px-3 py-2 rounded-lg border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm bg-neutral/30" readonly>
                        @error('longitude') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>
                <p class="text-xs text-tertiary/60">Klik peta atau gunakan lokasi perangkat untuk menentukan posisi.</p>
            </div>
            
            <div>
                <label for="opening_hours" class="block text-sm font-medium text-tertiary mb-1 mt-4">Jam Operasional (Bebas)</label>
                <input type="text" name="opening_hours" id="opening_hours" value="{{ old('opening_hours', $umkm->opening_hours ?? '') }}" placeholder="Contoh: 08:00 - 17:00 (Setiap Hari)" class="w-full px-4 py-2.5 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm">
                @error('opening_hours') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 mt-8">
            <a href="{{ route('admin.umkm.index') }}" class="w-full sm:w-auto font-medium text-tertiary/70 hover:text-tertiary text-center py-2.5 rounded-xl border border-transparent hover:border-neutral-200 transition-colors">Batal</a>
            <x-button type="submit" variant="primary" class="w-full sm:w-auto justify-center px-8 py-2.5">Simpan Data UMKM</x-button>
        </div>
    </div>
</div>

@push('scripts')
    @vite('resources/js/map.js')
    <script>
        function checkFiles(input, maxFiles) {
            const container = document.getElementById('image-preview-container');
            container.innerHTML = '';
            
            if (input.files.length > maxFiles) {
                alert('Anda hanya dapat mengupload maksimal ' + maxFiles + ' foto baru.');
                input.value = '';
                container.classList.add('hidden');
                return;
            }

            if (input.files.length > 0) {
                container.classList.remove('hidden');
                Array.from(input.files).forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        div.className = 'relative rounded-xl overflow-hidden border border-neutral-200';
                        div.innerHTML = `<img src="${e.target.result}" class="w-full h-24 object-cover">
                                         <div class="absolute top-1 right-1 bg-black/50 text-white text-[10px] px-1.5 py-0.5 rounded">Baru</div>`;
                        container.appendChild(div);
                    }
                    reader.readAsDataURL(file);
                });
            } else {
                container.classList.add('hidden');
            }
        }

        document.addEventListener("DOMContentLoaded", () => {
            const currentLat = parseFloat(document.getElementById('latitude').value);
            const currentLng = parseFloat(document.getElementById('longitude').value);
            
            if(window.initMapPicker) {
                window.initMapPicker('admin-map', 'latitude', 'longitude', currentLat, currentLng);
            } else {
                window.addEventListener('load', () => {
                    setTimeout(() => window.initMapPicker('admin-map', 'latitude', 'longitude', currentLat, currentLng), 500);
                });
            }
        });
    </script>
@endpush
