<?php

// LATIHAN 4 – KONEKSI PHP DAN MYSQL

// Database: perpustakaan_db


// 1. Buat config/Database.php dengan koneksi ke perpustakaan_db.

// File: config/Database.php

class Database {
    protected $conn;

    public function __construct() {
        $this->connect();
        echo "Terhubung";
    }

    protected function connect() {
        $host = "localhost";
        $user = "root";
        $pass = "";
        $db   = "perpustakaan_db";

        $this->conn = new mysqli($host, $user, $pass, $db);

        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }
}


// 2. Tambahkan echo "Terhubung" pada konstruktor, uji lewat browser.

// Pengujian dilakukan menggunakan test.php.


/*
Isi test.php:

require_once 'config/Database.php';

$db = new Database();
*/


// 3. Ubah nama database jadi salah, catat error.

// Contoh:
// $db = "perpustakaan_salah";

// Hasil:
// Fatal error / mysqli_sql_exception karena database tidak ditemukan.


// 4. Ubah password MySQL jadi salah, bandingkan.

// Contoh:
// $pass = "password_salah";

// Hasil:
// Fatal error / mysqli_sql_exception karena akses user root ditolak.


// 5. Mengapa die() dengan pesan detail tidak cocok di production?

// die() dengan pesan error yang terlalu detail tidak cocok digunakan
// di production karena dapat menampilkan informasi penting tentang sistem,
// seperti nama database atau informasi koneksi. Informasi tersebut dapat
// dimanfaatkan oleh orang yang tidak bertanggung jawab. Di production,
// error sebaiknya dicatat di server dan pengguna hanya diberikan pesan
// error yang umum.

?>