# PANDUAN PENGELOLAAN HOSTING KINARYA

Panduan ini disusun bagi operator Desa atau petugas teknis untuk mengakses dan mengelola server hosting aplikasi Kinarya. Server menggunakan panel kontrol cPanel.

## 1. Informasi Akses
- **URL cPanel:** [URL CPANEL]
- **Username Hosting:** [USERNAME HOSTING]
- **Password:** [DIBERIKAN SECARA TERPISAH]

> **Peringatan:** Jaga kerahasiaan password hosting. Hanya berikan akses kepada operator yang berwenang.

## 2. Pengenalan Fitur Utama cPanel

### a. File Manager
Fitur ini digunakan untuk melihat file-file aplikasi.
- Seluruh *source code* proyek Laravel berada pada *root folder* yang telah disesuaikan (biasanya di luar `public_html` atau di dalam folder khusus).
- Folder `public` pada Laravel diposisikan agar dapat diakses dari luar (misal: isinya disalin/dihubungkan ke `public_html`).
- **File Konfigurasi (.env):** Disinilah pengaturan *database*, nama aplikasi, dan konfigurasi server diatur.

### b. MySQL Databases dan phpMyAdmin
- **MySQL Databases:** Digunakan jika Anda perlu membuat atau mengubah pengguna database.
- **phpMyAdmin:** Digunakan untuk melihat dan mengelola isi tabel database secara langsung. **Hati-hati** saat mengubah data secara manual dari sini karena dapat mengganggu fungsi website.

### c. SSL/TLS Status
Pastikan fitur **AutoSSL** (Run AutoSSL) aktif agar website dapat diakses dengan aman menggunakan koneksi HTTPS (gembok hijau di browser). Domain yang terdaftar akan secara otomatis diperbarui sertifikatnya.

## 3. Storage dan Upload File (Gambar)
- Semua foto (profil UMKM, produk, dll) disimpan di folder *storage* (`storage/app/public/`).
- Agar gambar dapat tampil di web, harus ada *symbolic link* yang menghubungkannya ke direktori publik (`public/storage`).
- **Penting (File Permissions):** Pastikan folder terkait upload memiliki *permission* yang benar (biasanya `755`) agar aplikasi memiliki hak akses untuk menyimpan dan membaca gambar baru.

## 4. Cache
Aplikasi Laravel menyimpan file sementara (cache) agar proses load lebih cepat. Jika Anda baru saja memperbarui konfigurasi server, terkadang aplikasi tidak langsung mendeteksinya.
Dalam kondisi ini, mungkin diperlukan penghapusan *route cache* atau *config cache* yang bisa dilakukan melalui akses terminal SSH (jika disediakan cPanel) dengan perintah:
`php artisan config:clear`
`php artisan route:clear`
Atau melalui *route* khusus yang dibangun oleh *developer* (jika ada).

## 5. Hal-Hal yang Dilarang (TIDAK BOLEH DILAKUKAN)
Demi menjaga website tetap aktif dan data aman, **JANGAN PERNAH** melakukan hal-hal berikut:
1. **Menghapus isi folder `vendor/`**: Ini akan menyebabkan website rusak seketika (error 500).
2. **Mengubah file konfigurasi `.env` tanpa panduan developer**: Salah penulisan titik atau spasi bisa membuat aplikasi berhenti beroperasi.
3. **Mengganti APP_KEY**: Hal ini dapat merusak seluruh proses otentikasi dan *password hashing* di sistem.
4. **Menghapus atau mereset database via phpMyAdmin (Drop Database)**: Seluruh data UMKM dan pengguna akan hilang permanen tanpa bisa dikembalikan, kecuali terdapat backup.
5. **Mengubah struktur direktori di `public_html` secara acak**.
