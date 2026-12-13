<?php
// Memanggil file autentikasi
require_once __DIR__ . '/../latihan7/auth.php';

// Mengatur format respons menjadi JSON
header("Content-Type: application/json; charset=UTF-8");

try {
    // Memeriksa API Key
    cekApiKey();

    // Koneksi ke database
    $db = new PDO(
        "mysql:host=localhost;dbname=perpustakaan_db;charset=utf8mb4",
        "root",
        ""
    );

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Memeriksa apakah ada parameter id
    $id = isset($_GET['id']) ? (int) $_GET['id'] : null;

    // Jika id tidak diberikan, tampilkan semua buku
    if ($id === null) {
        $query = $db->query("SELECT * FROM buku");
        $data = $query->fetchAll(PDO::FETCH_ASSOC);

        http_response_code(200);
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit;
    }

    // Jika id diberikan, cari buku berdasarkan id
    $query = $db->prepare("SELECT * FROM buku WHERE id = ?");
    $query->execute([$id]);
    $data = $query->fetch(PDO::FETCH_ASSOC);

    // Jika buku tidak ditemukan
    if (!$data) {
        http_response_code(404);
        echo json_encode([
            "error" => "Data buku tidak ditemukan"
        ], JSON_PRETTY_PRINT);
        exit;
    }

    // Jika buku ditemukan
    http_response_code(200);
    echo json_encode($data, JSON_PRETTY_PRINT);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "error" => "Terjadi kesalahan pada server"
    ], JSON_PRETTY_PRINT);
}
?>