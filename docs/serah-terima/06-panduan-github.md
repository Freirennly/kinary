# PANDUAN PENGELOLAAN GITHUB KINARYA

Panduan ini merupakan referensi bagi *developer* atau tim pengembang dari pihak Pemerintah Desa Karanganyar terkait cara kerja dan pengelolaan repositori kode (GitHub).

## 1. Informasi Repository
- **URL Repository:** [URL GITHUB]
- *Source code* utama (yang di-deploy ke production) berada pada *branch* rilis yang telah disepakati (misal: `main` atau `Ver-1.0`).

## 2. Akses Collaborator
Bagi *developer* baru yang akan melanjutkan pengelolaan, mintalah akses (sebagai *collaborator*) ke pengelola *repository* saat ini atau *Organization Owner*. Akses akan diberikan pada level yang sesuai (biasanya *Write* atau *Maintain*).

## 3. Struktur Branch & Commit
- Gunakan fitur *branch* terpisah jika ingin mengembangkan fitur baru, jangan langsung melakukan komit ke *branch* utama yang terhubung ke server produksi.
- Berikan pesan komit (*commit message*) yang jelas agar mudah dilacak jika terjadi masalah.

## 4. Keamanan dan .gitignore
Proyek ini menggunakan file `.gitignore` untuk mencegah terunggahnya file sensitif ke internet. File yang DILARANG KERAS diunggah (di-commit) ke GitHub antara lain:
- File konfigurasi `.env` yang berisi kredensial production.
- Direktori `vendor/` (library eksternal, ukurannya sangat besar dan spesifik per *environment*).
- Direktori `node_modules/` (library aset frontend).
- File upload *storage* (`storage/app/public` atau `public/storage`).
- Segala file kredensial atau *password list* tambahan.

## 5. Clone dan Setup di Lokal (Bagi Developer)
Bila ingin memodifikasi *source code* Kinarya di komputer lokal, lakukan prosedur berikut:
1. Jalankan `git clone [URL GITHUB]`
2. Buka folder proyek.
3. Salin `.env.example` menjadi `.env`.
4. Jalankan perintah instalasi pustaka:
   - `composer install`
   - `npm install`
5. Atur konfigurasi database lokal di `.env`.
6. Jalankan migrasi basis data (bersama data bawaan jika tersedia):
   `php artisan migrate`
7. *Generate* kunci aplikasi:
   `php artisan key:generate`
8. Buat *symbolic link* untuk gambar:
   `php artisan storage:link`
9. *Build* aset frontend (Vite/Tailwind):
   `npm run build` (atau `npm run dev` untuk pengembangan aktif).

## 6. Proses Deployment ke Server
Saat *source code* telah dimodifikasi dan stabil di lokal:
- Perubahan yang telah disetujui dapat di-push atau di-*merge* ke *branch* produksi di GitHub.
- Unggah file-file yang berubah tersebut ke cPanel/Hosting.
- *Atau*, jika server mendukung *Git version control* via cPanel, lakukan proses *pull* dari repositori. Ingatlah untuk selalu menjalankan *build assets* (`npm run build`) dan *migration* secara aman (tanpa menghapus data).
