<?php
$host = "localhost";
$dbname = "perpustakaan_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>