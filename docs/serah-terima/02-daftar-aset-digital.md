# DAFTAR ASET DIGITAL KINARYA

Dokumen ini berisi daftar aset digital yang diserahterimakan dari Tim Pengembang kepada Pemerintah Desa Karanganyar untuk keperluan pengelolaan aplikasi Kinarya (Smart Village Geographic Information System).

| No | Aset | Deskripsi | Lokasi/Media | Status | Keterangan |
|---|---|---|---|---|---|
| 1 | Source Code Aplikasi | Kode program (Laravel 12, PHP 8.2) | GitHub Repository | Diserahkan | - |
| 2 | GitHub Repository | Tempat penyimpanan dan manajemen versi kode | [URL GITHUB] | Diserahkan | Akses admin/collaborator diberikan terpisah. |
| 3 | Domain | Alamat website aplikasi Kinarya | https://kinaryakaranganyar.id | Aktif | - |
| 4 | Hosting/Server | Layanan cPanel untuk menampung aplikasi dan data | Diberikan secara terpisah kepada pihak penerima. | Aktif | Digunakan untuk Production. |
| 5 | Database | Basis data MySQL yang menyimpan data UMKM dan produk | cPanel / phpMyAdmin | Aktif | Diberikan secara terpisah kepada pihak penerima. |
| 6 | SSL / HTTPS | Sertifikat keamanan akses website (AutoSSL) | Hosting | Aktif | Konfigurasi bawaan cPanel/LiteSpeed. |
| 7 | Akun Administrator | Akun untuk mengelola UMKM, Produk, dan Pengguna | Aplikasi web | Diserahkan | Diberikan secara terpisah kepada pihak penerima. |
| 8 | File Upload (Gambar) | Media (foto UMKM, foto produk) yang telah diunggah | `public/storage/umkms` dll. | Tersedia | Tersimpan di storage server. |
| 9 | Dokumentasi Serah Terima | Panduan teknis, user manual, checklist, dsb. | Folder `docs/serah-terima/` pada Source Code | Diserahkan | - |
| 10 | File Konfigurasi `.env` | Konfigurasi server production | Root project di Hosting | Aktif | Diberikan secara terpisah kepada pihak penerima. |
| 11 | Sistem Backup | Fasilitas backup pada server | cPanel Backup | Tersedia | - |

> **Catatan:**
> Seluruh kredensial sensitif seperti password akun, API key, password database, maupun akses cPanel **tidak** dicantumkan dalam dokumen ini demi keamanan. Seluruh informasi tersebut **diberikan secara terpisah kepada pihak penerima**.
