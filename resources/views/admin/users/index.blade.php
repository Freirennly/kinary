<x-admin-layout title="Kinarya | Manajemen Pengguna" header="Manajemen Pengguna">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-tertiary/70 text-sm">Kelola akses pengguna (Admin & UMKM).</p>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-primary text-white text-sm font-medium rounded-xl hover:bg-primary/90 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Pengguna
        </a>
    </div>

    @if(session('error'))
        <div class="mb-6 bg-red-50 text-red-800 px-4 py-3 rounded-xl border border-red-200 text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white border border-neutral-300 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-neutral/50 border-b border-neutral-300 text-sm text-tertiary">
                        <th class="px-6 py-4 font-semibold">Nama</th>
                        <th class="px-6 py-4 font-semibold">Email</th>
                        <th class="px-6 py-4 font-semibold">Role</th>
                        <th class="px-6 py-4 font-semibold">Tgl Dibuat</th>
                        <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 text-sm">
                    @forelse($users as $user)
                        <tr class="hover:bg-neutral/30 transition-colors">
                            <td class="px-6 py-4 font-medium text-tertiary">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-tertiary/70">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-medium rounded-full {{ $user->role === 'admin' ? 'bg-primary/10 text-primary' : 'bg-blue-100 text-blue-700' }}">
                                    {{ strtoupper($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-tertiary/60">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center text-primary hover:text-primary/70 transition-colors">Edit</a>
                                
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 transition-colors ml-3">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-tertiary/60">
                                Belum ada pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($users->hasPages())
        <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-2 text-sm text-tertiary">
                <label for="per_page">Tampilkan:</label>
                <select id="per_page" onchange="window.location.href=this.value" class="border border-neutral-300 rounded-md py-1.5 px-3 focus:ring-primary focus:border-primary text-left bg-white">
                    @php $currentPerPage = request('per_page', 15); @endphp
                    <option value="{{ request()->fullUrlWithQuery(['per_page' => 15, 'page' => 1]) }}" {{ $currentPerPage == 15 ? 'selected' : '' }}>15</option>
                    <option value="{{ request()->fullUrlWithQuery(['per_page' => 20, 'page' => 1]) }}" {{ $currentPerPage == 20 ? 'selected' : '' }}>20</option>
                    <option value="{{ request()->fullUrlWithQuery(['per_page' => 50, 'page' => 1]) }}" {{ $currentPerPage == 50 ? 'selected' : '' }}>50</option>
                    <option value="{{ request()->fullUrlWithQuery(['per_page' => 'all', 'page' => 1]) }}" {{ $currentPerPage == 'all' ? 'selected' : '' }}>Semua (Max 100)</option>
                </select>
            </div>
            <div class="flex-grow flex sm:justify-end">
                {{ $users->links() }}
            </div>
        </div>
    @endif
</x-admin-layout>
