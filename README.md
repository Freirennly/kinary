# Kinarya

Smart Village Geographic Information System

Aplikasi berbasis web untuk mendigitalisasi dan memetakan potensi usaha mikro, kecil, dan menengah (UMKM) serta produk unggulan di wilayah Desa Karanganyar. Proyek ini memadukan direktori UMKM publik dengan sistem pemetaan geografis (WebGIS) interaktif.

## Fitur Utama

- Landing page informatif
- Direktori UMKM dan Profil UMKM
- Katalog Produk
- WebGIS / Peta Sebaran UMKM Interaktif (Leaflet)
- Cetak Peta / Print Map (A4 PDF/Layout)
- Authentication dan otorisasi aman
- User management (Pengelolaan akses Admin)
- Upload foto profil UMKM dan multi-foto galeri (maks. 3)
- Import produk massal via CSV/Excel
- Dashboard Administrator

## Technology Stack

- **Backend:** Laravel 12.x (PHP 8.2+)
- **Database:** MySQL
- **Frontend:** Blade Templating, Tailwind CSS 4.x, AlpineJS
- **Maps:** Leaflet.js, Leaflet.markercluster
- **Asset Bundler:** Vite

## System Requirements

- PHP 8.2 atau lebih baru
- Ekstensi PHP: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML
- MySQL 8.0+ / MariaDB 10.3+
- Composer
- Node.js & NPM (untuk build aset)

## Installation & Setup

1. **Clone repository ini**
   ```bash
   git clone [URL_GITHUB]
   cd Kinarya
   ```

2. **Install dependensi PHP & Node**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment**
   Salin file template environment dan sesuaikan konfigurasinya:
   ```bash
   cp .env.example .env
   ```
   Atur koneksi database (`DB_*`), URL aplikasi (`APP_URL`), dan pusat peta (`MAP_CENTER_LAT`, `MAP_CENTER_LNG`) pada file `.env`. Jangan lupa mengonfigurasi email/password admin bawaan jika ingin di-seed.

4. **Generate App Key**
   ```bash
   php artisan key:generate
   ```

5. **Database Setup (Migration & Seeder)**
   Jalankan migrasi untuk membuat tabel. Tambahkan `--seed` jika Anda berada di environment lokal/testing untuk memuat data awal.
   ```bash
   php artisan migrate
   ```

6. **Storage Setup**
   Hubungkan direktori storage ke direktori publik agar gambar dapat diakses:
   ```bash
   php artisan storage:link
   ```

7. **Build Frontend Assets**
   ```bash
   npm run build
   ```
   (Atau gunakan `npm run dev` untuk *hot-reloading* saat pengembangan).

## Production Deployment

Langkah-langkah berikut direkomendasikan saat memperbarui atau merilis kode di server produksi (hosting/cPanel):

1. **Pull perubahan terbaru** dari repositori utama.
2. **Install dependensi produksi (tanpa paket dev)**:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
3. **Build Aset**:
   ```bash
   npm install
   npm run build
   ```
4. **Jalankan Migrasi secara aman** (JANGAN gunakan `:fresh`):
   ```bash
   php artisan migrate --force
   ```
5. **Clear dan Cache Konfigurasi Baru**:
   ```bash
   php artisan optimize:clear
   php artisan config:cache
   php artisan event:cache
   php artisan route:cache
   php artisan view:cache
   ```

## Link Production
- Website: https://kinaryakaranganyar.id

---
*Catatan Keamanan: Jaga kerahasiaan file `.env` di lingkungan produksi. Jangan pernah meng-commit file `.env` maupun direktori `vendor/` dan file unggahan (`storage/app/public/`) ke dalam repository ini.*
