<?php

// LATIHAN 5 – PENANGANAN ERROR

// Database: perpustakaan_db


// 1. Tambahkan try/catch pada pemanggilan create() lalu daftarkan email yang sama dua kali.

// File: test.php

require_once 'User.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $user = new User();

    $user->create("Andi", "andi@mail.com", "rahasia");
    echo "Data tersimpan";
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        echo "Email sudah terdaftar!";
    } else {
        echo "Terjadi kesalahan pada database.";
    }

    error_log($e->getMessage());
}


// 2. Tampilkan pesan berbeda untuk error 1062 dan error lain.

// Error 1062 digunakan ketika email yang dimasukkan sudah ada.

// Kode program:

try {
    $user = new User();

    $user->create("Andi", "andi@mail.com", "rahasia");
    echo "Data tersimpan";
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        echo "Email sudah terdaftar!";
    } else {
        echo "Terjadi kesalahan pada database.";
    }

    error_log($e->getMessage());
}


// 3. Sengaja salah menulis nama tabel di SELECT; catat kode errornya.

// Nama tabel sengaja dibuat salah menjadi tabel_salah.

// Pada User.php untuk pengujian:
// $query = "SELECT * FROM tabel_salah ORDER BY id DESC";

// Kode pengujian:

try {
    $user = new User();

    $data = $user->readAll();

    echo "Data berhasil ditampilkan";
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        echo "Email sudah terdaftar!";
    } else {
        echo "Terjadi kesalahan pada database.";
        echo "<br>Kode error: " . $e->getCode();
    }

    error_log($e->getMessage());
}

// Hasil pengujian:
// Kode error: 1146


// 4. Simpan pesan error teknis ke file log, bukan ke layar pengguna.

// Pesan error teknis disimpan ke file error.log
// dan pengguna hanya melihat pesan umum.

// Kode pengujian:

try {
    $user = new User();

    $data = $user->readAll();

    echo "Data berhasil ditampilkan";
} catch (mysqli_sql_exception $e) {
    echo "Terjadi kesalahan pada database.";

    error_log($e->getMessage(), 3, __DIR__ . "/error.log");
}


// Hasil pengujian:
// Browser:
// Terjadi kesalahan pada database.

// File:
// error.log

// Pesan error teknis disimpan di dalam file error.log.


?>