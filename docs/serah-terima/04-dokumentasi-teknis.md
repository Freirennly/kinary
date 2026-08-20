# DOKUMENTASI TEKNIS KINARYA

Dokumen ini ditujukan bagi Web Developer atau Programmer yang akan melanjutkan, memelihara, atau mengembangkan lebih lanjut sistem informasi Kinarya.

## 1. Overview
Kinarya adalah aplikasi *Smart Village Geographic Information System* (WebGIS) untuk memetakan dan mengelola katalog UMKM di Desa Karanganyar. Aplikasi ini menyediakan halaman publik (peta dan katalog produk/UMKM) dan halaman administrator untuk manajemen data.

## 2. Technology Stack
- **Framework:** Laravel 12.0
- **Language:** PHP 8.2+
- **Database:** MySQL
- **Frontend Assets:** Vite, Tailwind CSS 4.0.0, AlpineJS
- **GIS/Map:** Leaflet.js, Leaflet.markercluster
- **Server (Production):** LiteSpeed / cPanel

## 3. Architecture & Directory Structure
Mengikuti struktur standar Laravel MVC:
- `app/Models/`: Definisi Eloquent ORM.
- `app/Http/Controllers/`: Berisi logika request (dibagi antara Controller umum dan folder `Admin/` untuk dashboard).
- `app/Http/Requests/`: Form request untuk validasi.
- `resources/views/`: Blade templates (dibagi menjadi `admin/`, `pages/`, `components/`, dll).
- `routes/web.php`: Seluruh route web.
- `public/`: Direktori yang menjadi *document root* web server.

## 4. Database Schema & Relationships
Terdapat tabel-tabel utama:
- `users`: Menyimpan data admin/user. Memiliki kolom `role` (admin/umkm).
- `umkms`: Menyimpan data profil UMKM (nama, kategori, koordinat latitude/longitude, kontak).
- `umkm_images`: Menyimpan banyak foto untuk satu UMKM. (Relasi: `Umkm` `hasMany` `UmkmImage`).
- `products`: Menyimpan data produk jualan. (Relasi: `Product` `belongsTo` `Umkm`).

## 5. Routes & Middleware
- Route publik (`/`, `/umkm`, `/produk`, `/peta`, `/peta/cetak`).
- Route otentikasi (`/login`, `/logout`).
- Route Admin (prefix: `/admin`), dilindungi oleh middleware `auth`.
- Route User Management (`/admin/users`) dilindungi oleh middleware `can:admin` (didefinisikan pada `AppServiceProvider` melalui fitur Gate).

## 6. Authentication & Authorization
- Autentikasi bawaan Laravel dengan model `User`.
- `AppServiceProvider` mendaftarkan Gate `admin` untuk membatasi aksi krusial hanya kepada *role* `admin`.
- Pada `UserController`, terdapat logika perlindungan terhadap penghapusan atau *downgrade* akun admin terakhir.
- Pembuatan akun diwajibkan menggunakan domain email `@kinarya.id`.

## 7. Storage & Image Upload
- **Disk yang digunakan:** `public`.
- **Lokasi Upload:** Folder `storage/app/public/umkms` (atau folder serupa).
- **Akses URL:** Membutuhkan *symbolic link* dari `public/storage` ke `storage/app/public`.
- Fitur unggah gambar pada `UmkmController` menangani unggahan hingga 3 gambar (disimpan di `umkm_images`) serta *fallback* 1 gambar profil di tabel `umkms`. Penghapusan UMKM juga akan menghapus fisik file gambar menggunakan `Storage::disk('public')->delete()`.

## 8. Frontend Assets (Vite & Tailwind)
- Proses kompilasi menggunakan Vite (`npm run dev` atau `npm run build`).
- Tailwind CSS terintegrasi untuk styling antarmuka. Komponen *map* dan *marker clustering* memanfaatkan library CSS dari Leaflet.

## 9. Environment & Deployment (Production)
Pengaturan di `.env`:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `SESSION_DRIVER=file`
- `CACHE_STORE=file`
- `QUEUE_CONNECTION=sync`
- Database disesuaikan dengan MySQL server cPanel.
- Koordinat peta pusat (`MAP_CENTER_LAT`, `MAP_CENTER_LNG`) sudah terkonfigurasi.

## 10. Database Migration & Seeder
- Menjalankan migrasi: `php artisan migrate`.
- Sistem inisialisasi / seeder tidak terdokumentasi khusus untuk production di file ini, pastikan data disuntik secara hati-hati (menggunakan seeder jika ada, namun *forensic audit* menunjukkan data UMKM akan direkam via GUI atau fitur import).

## 11. Maintenance & Troubleshooting
Apabila melakukan update di server production:
1. Akses SSH / Terminal pada cPanel.
2. Jangan jalankan `php artisan migrate:fresh` karena akan menghapus seluruh data produksi!
3. Jika mengubah kode aset (CSS/JS), pastikan menjalankan `npm run build` di lokal dan mengunggah folder `public/build` yang baru, atau menjalankan *build process* di server (jika Node.js tersedia).
4. Gunakan `php artisan route:clear` atau `config:clear` jika perubahan konfigurasi tidak langsung tampil.
