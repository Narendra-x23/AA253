<?php
// Memanggil file autentikasi
require_once __DIR__ . '/../latihan7/auth.php';

// Mengatur format respons menjadi JSON
header("Content-Type: application/json; charset=UTF-8");

try {
    // Koneksi ke database
    $db = new PDO(
        "mysql:host=localhost;dbname=perpustakaan_db;charset=utf8mb4",
        "root",
        ""
    );

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Mengambil metode request
    $method = $_SERVER['REQUEST_METHOD'];

    // Memeriksa Bearer Token
    cekBearerToken($db);

    // Mengambil data JSON dari request
    $data = json_decode(file_get_contents("php://input"), true) ?? [];

    // Mengambil parameter id
    $id = isset($_GET['id']) ? (int) $_GET['id'] : null;


    // =========================
    // POST - MENAMBAHKAN BUKU
    // =========================
    if ($method === 'POST') {

        // Memeriksa judul dan penulis
        if (empty($data['judul']) || empty($data['penulis'])) {
            http_response_code(400);
            echo json_encode([
                "error" => "Judul dan penulis wajib diisi"
            ], JSON_PRETTY_PRINT);
            exit;
        }

        // Memeriksa format tahun
        if (!isset($data['tahun']) || !preg_match('/^\d{4}$/', (string) $data['tahun'])) {
            http_response_code(422);
            echo json_encode([
                "error" => "Tahun harus berupa 4 digit angka"
            ], JSON_PRETTY_PRINT);
            exit;
        }

        // Menambahkan data buku
        $query = $db->prepare(
            "INSERT INTO buku (judul, penulis, tahun, stok)
             VALUES (?, ?, ?, ?)"
        );

        $query->execute([
            $data['judul'],
            $data['penulis'],
            $data['tahun'],
            $data['stok'] ?? 0
        ]);

        http_response_code(201);
        echo json_encode([
            "pesan" => "Data buku berhasil ditambahkan",
            "id" => $db->lastInsertId()
        ], JSON_PRETTY_PRINT);
        exit;
    }


    // =========================
    // PUT - MENGUBAH DATA BUKU
    // =========================
    elseif ($method === 'PUT') {

        // Memeriksa parameter id
        if (!$id || $id <= 0) {
            http_response_code(400);
            echo json_encode([
                "error" => "ID buku wajib diisi"
            ], JSON_PRETTY_PRINT);
            exit;
        }

        // Memeriksa apakah buku tersedia
        $cek = $db->prepare("SELECT id FROM buku WHERE id = ?");
        $cek->execute([$id]);

        if (!$cek->fetch()) {
            http_response_code(404);
            echo json_encode([
                "error" => "Data buku tidak ditemukan"
            ], JSON_PRETTY_PRINT);
            exit;
        }

        // Memeriksa judul dan penulis
        if (empty($data['judul']) || empty($data['penulis'])) {
            http_response_code(400);
            echo json_encode([
                "error" => "Judul dan penulis wajib diisi"
            ], JSON_PRETTY_PRINT);
            exit;
        }

        // Memeriksa format tahun
        if (!isset($data['tahun']) || !preg_match('/^\d{4}$/', (string) $data['tahun'])) {
            http_response_code(422);
            echo json_encode([
                "error" => "Tahun harus berupa 4 digit angka"
            ], JSON_PRETTY_PRINT);
            exit;
        }

        // Mengubah data buku
        $query = $db->prepare(
            "UPDATE buku
             SET judul = ?, penulis = ?, tahun = ?, stok = ?
             WHERE id = ?"
        );

        $query->execute([
            $data['judul'],
            $data['penulis'],
            $data['tahun'],
            $data['stok'] ?? 0,
            $id
        ]);

        http_response_code(200);
        echo json_encode([
            "pesan" => "Data buku berhasil diperbarui"
        ], JSON_PRETTY_PRINT);
        exit;
    }


    // =========================
    // DELETE - MENGHAPUS BUKU
    // =========================
    elseif ($method === 'DELETE') {

        // Memeriksa parameter id
        if (!$id || $id <= 0) {
            http_response_code(400);
            echo json_encode([
                "error" => "ID buku wajib diisi"
            ], JSON_PRETTY_PRINT);
            exit;
        }

        // Memeriksa apakah buku tersedia
        $cek = $db->prepare("SELECT id FROM buku WHERE id = ?");
        $cek->execute([$id]);

        if (!$cek->fetch()) {
            http_response_code(404);
            echo json_encode([
                "error" => "Data buku tidak ditemukan"
            ], JSON_PRETTY_PRINT);
            exit;
        }

        // Menghapus data buku
        $query = $db->prepare("DELETE FROM buku WHERE id = ?");
        $query->execute([$id]);

        http_response_code(200);
        echo json_encode([
            "pesan" => "Data buku berhasil dihapus"
        ], JSON_PRETTY_PRINT);
        exit;
    }


    // =========================
    // METODE REQUEST TIDAK DIDUKUNG
    // =========================
    else {
        http_response_code(405);
        echo json_encode([
            "error" => "Metode request tidak diizinkan"
        ], JSON_PRETTY_PRINT);
        exit;
    }

} catch (PDOException $e) {
    // Menangani kesalahan database
    http_response_code(500);
    echo json_encode([
        "error" => "Terjadi kesalahan pada server"
    ], JSON_PRETTY_PRINT);
}
?>