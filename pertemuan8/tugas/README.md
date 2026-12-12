# Aplikasi Perpustakaan

Aplikasi perpustakaan berbasis PHP dan MySQL dengan sistem login, session, dan pembagian hak akses pengguna (Role-Based Access Control).

## Teknologi
- PHP
- MySQL
- XAMPP
- PDO

## Struktur Folder
- `class/` - Berisi class Autentikasi, Buku, dan Pengguna.
- `config/` - Konfigurasi koneksi database.
- `includes/` - Header dan fungsi bantuan.
- `auth.php` - Pengaturan session dan pemeriksaan login.
- `login.php` - Halaman login.
- `logout.php` - Proses logout.
- `index.php` - Halaman utama data buku.
- `tambah.php` - Menambahkan data buku.
- `edit.php` - Mengedit data buku.
- `KebijakanAkses.php` - Informasi pembagian hak akses.

## Cara Menjalankan
1. Jalankan Apache dan MySQL melalui XAMPP.
2. Buka phpMyAdmin.
3. Import database `perpustakaan_db.sql`.
4. Pastikan nama database adalah `perpustakaan_db`.
5. Simpan folder proyek di dalam `htdocs`.
6. Buka aplikasi melalui browser:

   http://localhost/AA253/pertemuan8/tugas/login.php

## Pembagian Hak Akses

| Fitur | Admin | Editor | Viewer |
|---|---|---|---|
| Melihat data | Ya | Ya | Ya |
| Mencari data | Ya | Ya | Ya |
| Menambah data | Ya | Ya | Tidak |
| Mengedit data | Ya | Ya | Tidak |
| Menghapus data | Ya | Tidak | Tidak |

## Keamanan Session
- Session ID diperbarui setelah login.
- Session berakhir setelah 15 menit tidak aktif.
- Cookie session menggunakan HttpOnly dan SameSite.
- Pengguna harus login sebelum mengakses halaman utama.
- Hak akses diperiksa pada halaman yang membutuhkan pembatasan akses.
- Logout mengakhiri session pengguna.
-