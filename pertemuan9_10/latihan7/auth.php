<?php
// API Key untuk mengakses GET
define("API_KEY", "perpustakaan123");

// Mengatur format respons menjadi JSON
header("Content-Type: application/json; charset=UTF-8");

// Fungsi untuk memeriksa API Key
function cekApiKey() {
    $headers = getallheaders();

    $apiKey = $headers['X-API-KEY']
        ?? $headers['x-api-key']
        ?? '';

    if ($apiKey !== API_KEY) {
        http_response_code(401);
        echo json_encode([
            "error" => "API Key tidak valid"
        ], JSON_PRETTY_PRINT);
        exit;
    }
}

// Fungsi untuk memeriksa Bearer Token
function cekBearerToken($db) {
    $headers = getallheaders();

    $authorization = $headers['Authorization']
        ?? $headers['authorization']
        ?? '';

    // Memeriksa format Bearer Token
    if (!preg_match('/^Bearer\s+(.+)$/i', $authorization, $matches)) {
        http_response_code(401);
        echo json_encode([
            "error" => "Bearer Token wajib disertakan"
        ], JSON_PRETTY_PRINT);
        exit;
    }

    $token = $matches[1];

    // Mencari token di database
    $query = $db->prepare(
        "SELECT * FROM api_tokens
         WHERE token = ? AND expired_at > NOW()"
    );

    $query->execute([$token]);
    $data = $query->fetch(PDO::FETCH_ASSOC);

    // Memeriksa apakah token valid
    if (!$data) {
        http_response_code(401);
        echo json_encode([
            "error" => "Token tidak valid atau sudah kedaluwarsa"
        ], JSON_PRETTY_PRINT);
        exit;
    }

    return $data;
}
?>