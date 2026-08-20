# SOP BACKUP DAN RESTORE KINARYA

Dokumen Standar Operasional Prosedur (SOP) ini digunakan sebagai panduan mengamankan (backup) dan mengembalikan (restore) data serta aplikasi Kinarya jika terjadi kegagalan sistem.

## 1. Ruang Lingkup Backup
Item yang **wajib** di-backup secara rutin meliputi:
- **Basis Data (Database MySQL):** Berisi semua data teks UMKM, Produk, dan Pengguna.
- **File Unggahan (Uploaded Media):** Direktori `storage/app/public` yang menyimpan gambar dan file.
- **Konfigurasi Server:** File `.env` yang berada di server.
- **Source Code:** Tersedia dan otomatis di-backup melalui GitHub.

## 2. Prosedur Backup Manual via cPanel

Disarankan dilakukan **minimal 1 kali dalam sebulan** atau **sebelum melakukan perubahan/update besar** pada sistem.

### a. Backup Database
1. Buka cPanel dan masuk ke menu **phpMyAdmin**.
2. Pilih basis data aplikasi di panel sebelah kiri.
3. Klik menu **Export** di tab atas.
4. Pilih metode ekspor *Quick*. Format: **SQL**.
5. Klik **Go** / Ekspor. Simpan file SQL tersebut di komputer / *cloud storage* aman.

### b. Backup Gambar dan Berkas Upload
1. Buka **File Manager** di cPanel.
2. Navigasikan ke direktori penyimpanan file proyek (`storage/app/public/`).
3. Tandai folder/berkas di dalamnya, kemudian klik **Compress** (pilih format ZIP).
4. Setelah file ZIP berhasil dibuat, unduh ke penyimpanan lokal/aman Anda.
5. Hapus kembali file ZIP dari server untuk menghemat *disk space*.

### c. Backup Konfigurasi Khusus
1. Di dalam File Manager, masuk ke *root* proyek.
2. Pastikan file tersembunyi (*hidden files*) ditampilkan (menu *Settings* -> centang *Show Hidden Files*).
3. Unduh file `.env` sebagai cadangan referensi kredensial.

## 3. Mekanisme Backup Otomatis
Bergantung pada layanan hosting (cPanel) yang digunakan, fitur **JetBackup** atau fasilitas bawaan cPanel biasanya diaktifkan oleh pihak penyedia hosting (harian/mingguan).
Jika tersedia, operator desa dapat mengakses fitur JetBackup dari halaman utama cPanel untuk melihat jadwal backup yang sudah ada.

## 4. Prosedur Restore (Pengembalian Data)

Jika terjadi *error* kritis atau kehilangan data:

### a. Restore Database (Data Teks UMKM dll)
1. Buka cPanel dan masuk ke **phpMyAdmin**.
2. Pilih basis data tujuan. Pastikan data yang ada dihapus terlebih dahulu jika *error* sangat parah (harap konsultasikan ke teknisi web sebelum melakukan *Drop All Tables*).
3. Klik menu **Import**.
4. Pilih file konfigurasi berektensi `.sql` yang telah di-backup.
5. Klik **Go** / Import.

### b. Restore File Media/Gambar
1. Buka **File Manager**.
2. Buka folder penyimpanan `storage/app/public/`.
3. Unggah file ZIP hasil backup menggunakan tombol **Upload**.
4. Setelah proses unggah selesai, klik kanan pada file ZIP dan pilih **Extract**. Timpa (*overwrite*) data jika diminta.

### c. Memperbaiki Symbolic Link Storage
Jika file gambar tetap tidak tampil pasca-restore, mungkin *symbolic link* terputus. Hal ini dapat diperbaiki melalui akses Terminal/SSH cPanel dengan menjalankan perintah:
`php artisan storage:link` di *root* proyek aplikasi, atau dengan menghapus *shortcut* `storage` di folder `public/` dan mengulangi proses *link* dari awal sesuai prosedur Laravel.
