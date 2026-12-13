<?php
// Mengatur zona waktu Bali (WITA)
date_default_timezone_set("Asia/Makassar");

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

    // Mengambil data JSON
    $data = json_decode(file_get_contents("php://input"), true) ?? [];

    // Memeriksa username dan password
    if (empty($data['username']) || empty($data['password'])) {
        http_response_code(400);
        echo json_encode([
            "error" => "Username dan password wajib diisi"
        ], JSON_PRETTY_PRINT);
        exit;
    }

    // Mencari pengguna berdasarkan username
    $query = $db->prepare(
        "SELECT * FROM users WHERE username = ?"
    );
    $query->execute([$data['username']]);

    $user = $query->fetch(PDO::FETCH_ASSOC);

    // Memeriksa password
    if (!$user || !password_verify($data['password'], $user['password'])) {
        http_response_code(401);
        echo json_encode([
            "error" => "Username atau password salah"
        ], JSON_PRETTY_PRINT);
        exit;
    }

    // Membuat token acak
    $token = bin2hex(random_bytes(32));

    // Menentukan waktu kedaluwarsa selama 1 jam
    $expired_at = date("Y-m-d H:i:s", time() + 3600);

    // Menyimpan token ke database
    $query = $db->prepare(
        "INSERT INTO api_tokens (token, user_id, expired_at)
         VALUES (?, ?, ?)"
    );

    $query->execute([
        $token,
        $user['id'],
        $expired_at
    ]);

    // Mengirim respons berhasil
    http_response_code(200);
    echo json_encode([
        "pesan" => "Login berhasil",
        "token" => $token,
        "expired_at" => $expired_at
    ], JSON_PRETTY_PRINT);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "error" => "Terjadi kesalahan pada server"
    ], JSON_PRETTY_PRINT);
}
?>