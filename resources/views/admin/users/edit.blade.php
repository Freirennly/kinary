<x-admin-layout title="Kinarya | Edit Pengguna" header="Edit Pengguna">
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-sm font-medium text-tertiary/60 hover:text-primary transition-colors">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>

    @if($errors->has('role'))
        <div class="mb-6 bg-red-50 text-red-800 px-4 py-3 rounded-xl border border-red-200 text-sm font-medium">
            {{ $errors->first('role') }}
        </div>
    @endif

    <div class="bg-white border border-neutral-300 rounded-2xl p-6 lg:p-8 shadow-sm max-w-3xl">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-semibold text-tertiary">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-4 py-3 rounded-xl border border-neutral-300 bg-neutral/30 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-semibold text-tertiary">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required placeholder="nama@kinarya.id"
                           class="w-full px-4 py-3 rounded-xl border border-neutral-300 bg-neutral/30 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm @error('email') border-red-500 @enderror">
                    <p class="text-xs text-tertiary/60">Gunakan alamat email dengan domain @kinarya.id.</p>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="role" class="block text-sm font-semibold text-tertiary">Role / Akses</label>
                <select name="role" id="role" required class="w-full px-4 py-3 rounded-xl border border-neutral-300 bg-neutral/30 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm appearance-none cursor-pointer @error('role') border-red-500 @enderror">
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin (Akses Penuh)</option>
                    <option value="umkm" {{ old('role', $user->role) === 'umkm' ? 'selected' : '' }}>UMKM (Akses Terbatas)</option>
                </select>
                <p class="text-xs text-tertiary/60 mt-1">Perhatian: Anda tidak dapat mengubah status admin terakhir menjadi UMKM.</p>
            </div>
            
            <div class="pt-6 mt-6 border-t border-neutral-200">
                <h3 class="text-sm font-semibold text-tertiary mb-4">Ubah Password (Opsional)</h3>
                <p class="text-xs text-tertiary/60 mb-4">Biarkan kosong jika tidak ingin mengubah password.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-semibold text-tertiary">Password Baru</label>
                        <input type="password" name="password" id="password" minlength="8"
                               class="w-full px-4 py-3 rounded-xl border border-neutral-300 bg-neutral/30 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="space-y-2">
                        <label for="password_confirmation" class="block text-sm font-semibold text-tertiary">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" minlength="8"
                               class="w-full px-4 py-3 rounded-xl border border-neutral-300 bg-neutral/30 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm">
                    </div>
                </div>
            </div>
            
            <div class="pt-6 mt-6 border-t border-neutral-200">
                <button type="submit" class="w-full md:w-auto px-8 py-3 bg-primary text-white text-sm font-medium rounded-xl hover:bg-primary/90 transition-colors">
                    Perbarui Pengguna
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
