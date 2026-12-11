<?php

// LATIHAN 1 - KONSEP SESSION


// 1. DASAR - PENGAMATAN SESSION

// Langkah 1: Buat file index.php.

// Langkah 2: Masukkan kode berikut ke index.php:
//
// <?php
// session_start();
// echo "Latihan 1 - Konsep Session";
// ? >

// Langkah 3: Simpan file dan jalankan Apache di XAMPP.

// Langkah 4: Buka browser dengan alamat:
// http://localhost/AA253/pertemuan8/latihan1/index.php

// Langkah 5: Tekan F12, lalu pilih Application.

// Langkah 6: Pilih Storage > Cookies > http://localhost.

// Langkah 7: Amati cookie PHPSESSID.

// Hasil pengamatan:
// Name    : PHPSESSID
// Value   : Kode unik yang dibuat otomatis oleh PHP.
// Max-Age : Session.

// Kesimpulan:
// PHP berhasil membuat session melalui cookie PHPSESSID.
// Value merupakan kode unik untuk membedakan sesi pengguna,
// sedangkan Max-Age Session menunjukkan cookie berlaku
// selama sesi browser.


// 2. MENENGAH - JENIS PENYIMPANAN DATA

// a. Tema Gelap (Dark Mode) - Cookie
// Untuk menyimpan pilihan tema pengguna.

// b. Isi Keranjang Belanja - Session
// Untuk menyimpan sementara barang yang dipilih pengguna.

// c. Password Pengguna - Database
// Untuk menyimpan password dalam bentuk hash.

// d. Jumlah Kunjungan - Cookie atau Database
// Cookie untuk menghitung kunjungan browser tertentu,
// Database untuk menyimpan riwayat secara permanen.

// e. Role Pengguna - Database
// Untuk menyimpan hak akses Admin, Editor, dan Viewer.


// 3. TANTANGAN - KERANJANG BELANJA

// Pertanyaan:
// Mengapa keranjang belanja pengunjung biasanya hilang
// ketika browser ditutup, tetapi bisa tetap ada setelah login?

// Jawaban:
// Sebelum login, keranjang belanja biasanya disimpan
// menggunakan Session sehingga dapat hilang ketika sesi
// berakhir atau browser ditutup.
//
// Setelah login, keranjang dapat disimpan ke Database
// berdasarkan akun pengguna sehingga tetap tersedia
// ketika pengguna kembali membuka website.

// Kesimpulan:
// Session menyimpan data sementara.
// Cookie membantu mengingat identitas browser.
// Database menyimpan data secara permanen.

?>