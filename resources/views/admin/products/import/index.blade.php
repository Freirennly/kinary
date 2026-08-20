<x-admin-layout title="Kinarya | Import Produk">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-heading text-2xl font-bold text-tertiary">Import Produk</h1>
            <p class="text-sm text-tertiary/70 mt-1">Unggah data produk dari CSV atau Excel untuk dicocokkan dengan UMKM yang sudah terdaftar.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center gap-2 bg-neutral-200 text-tertiary font-medium px-5 py-2.5 rounded-xl hover:bg-neutral-300 transition-colors shrink-0 text-sm">
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-start gap-3">
            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div class="text-sm font-medium">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-neutral-300 shadow-sm overflow-hidden max-w-4xl">
        
        <div class="p-6 border-b border-neutral-200 flex flex-wrap gap-4 items-center bg-neutral/20">
            <div class="flex items-center gap-2 text-sm font-medium">
                <span class="flex items-center justify-center w-6 h-6 rounded-full bg-primary text-white text-xs">1</span>
                <span class="text-tertiary">Template</span>
            </div>
            <div class="w-8 h-px bg-neutral-300"></div>
            <div class="flex items-center gap-2 text-sm font-medium">
                <span class="flex items-center justify-center w-6 h-6 rounded-full bg-primary text-white text-xs">2</span>
                <span class="text-tertiary">Upload</span>
            </div>
            <div class="w-8 h-px bg-neutral-300 hidden sm:block"></div>
            <div class="flex items-center gap-2 text-sm font-medium text-tertiary/50 hidden sm:flex">
                <span class="flex items-center justify-center w-6 h-6 rounded-full bg-neutral-200 text-tertiary text-xs">3</span>
                <span>Review</span>
            </div>
            <div class="w-8 h-px bg-neutral-300 hidden md:block"></div>
            <div class="flex items-center gap-2 text-sm font-medium text-tertiary/50 hidden md:flex">
                <span class="flex items-center justify-center w-6 h-6 rounded-full bg-neutral-200 text-tertiary text-xs">4</span>
                <span>Import</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-0 divide-y md:divide-y-0 md:divide-x divide-neutral-200">
            <!-- Left side: Form -->
            <div class="p-6">
                <form action="{{ route('admin.products.import.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-tertiary mb-2">File CSV / XLSX</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-neutral-300 border-dashed rounded-xl">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-tertiary/40" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex flex-col sm:flex-row text-sm text-tertiary justify-center gap-1 sm:gap-2">
                                    <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-primary hover:text-primary/80 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary">
                                        <span>Pilih file</span>
                                        <input id="file-upload" name="file" type="file" class="sr-only" accept=".csv,.xlsx">
                                    </label>
                                    <p>atau drag and drop</p>
                                </div>
                                <p class="text-xs text-tertiary/60 pt-1">
                                    CSV, XLSX up to 5MB
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-primary text-white font-medium px-6 py-2.5 rounded-xl hover:bg-primary/90 transition-colors">
                            Upload & Preview
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Right side: Guide & Download -->
            <div class="p-6 bg-neutral/10">
                <h3 class="text-sm font-bold text-tertiary mb-4 uppercase tracking-wider">Persiapan Data</h3>
                
                <div class="flex flex-col sm:flex-row gap-3 mb-6">
                    <a href="{{ route('admin.products.import.template') }}" class="flex-1 inline-flex items-center justify-center gap-2 bg-white border border-neutral-300 text-tertiary font-medium px-4 py-2 rounded-xl hover:bg-neutral-50 transition-colors text-sm shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Download Template
                    </a>
                    
                    <a href="{{ route('admin.products.import.umkm_reference') }}" class="flex-1 inline-flex items-center justify-center gap-2 bg-white border border-neutral-300 text-tertiary font-medium px-4 py-2 rounded-xl hover:bg-neutral-50 transition-colors text-sm shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Daftar UMKM
                    </a>
                </div>

                <div class="space-y-4">
                    <div>
                        <h4 class="text-sm font-semibold text-tertiary mb-1">Panduan Pengisian:</h4>
                        <ul class="text-sm text-tertiary/80 space-y-3 mt-3">
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-primary shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <div>
                                    <span class="font-medium text-tertiary">UMKM:</span> Gunakan nama UMKM persis seperti daftar referensi. Jangan mengarang nama UMKM.
                                </div>
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-primary shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <div>
                                    <span class="font-medium text-tertiary">Nama Produk:</span> Nama produk yang benar-benar dijual/dihasilkan UMKM. Wajib diisi.
                                </div>
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-primary shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <div>
                                    <span class="font-medium text-tertiary">Harga:</span> Gunakan angka atau format rupiah (contoh: 10000, 10.000, Rp10.000). Kosongkan jika tidak ada.
                                </div>
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-primary shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <div>
                                    <span class="font-medium text-tertiary">Image:</span> Gambar produk tidak perlu diisi saat import. Anda dapat menambahkan foto setelah produk berhasil diimport melalui menu Edit Produk.
                                </div>
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-primary shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <div>
                                    <span class="font-medium text-tertiary">Status:</span> Gunakan 1 (Aktif) atau 0 (Nonaktif).
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
