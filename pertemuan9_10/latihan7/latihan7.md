LATIHAN 7 – AUTHENTICATION

1. Persiapan Database

Latihan ini menggunakan database "perpustakaan_db" yang sudah dibuat pada latihan sebelumnya.

Database memiliki tabel "users" untuk menyimpan data pengguna. Tabel tersebut sudah tersedia dengan struktur:

Nama Kolom| Keterangan
id| ID pengguna
username| Username pengguna
nama| Nama pengguna
email| Email pengguna
password| Password dalam bentuk hash

Password pada tabel "users" menggunakan format hash bcrypt ("$2y$"). Oleh karena itu, proses login menggunakan fungsi "password_verify()" untuk memeriksa password asli dengan hash yang tersimpan.

Membuat Tabel api_tokens

Tabel "api_tokens" digunakan untuk menyimpan token autentikasi yang dihasilkan ketika pengguna berhasil login.

Jalankan perintah SQL berikut melalui phpMyAdmin:

CREATE TABLE api_tokens (
    token VARCHAR(64) PRIMARY KEY,
    user_id INT NOT NULL,
    expired_at DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

Keterangan:

- "token" menyimpan token autentikasi.
- "user_id" menghubungkan token dengan pengguna pada tabel "users".
- "expired_at" menyimpan waktu kedaluwarsa token.
- Token berlaku selama 1 jam.

2. Struktur Folder dan File

Struktur folder Latihan 7:

pertemuan9_10/
├── latihan5/
│   └── latihan5.php
├── latihan6/
│   └── latihan6.php
└── latihan7/
    ├── login.php
    ├── auth.php
    └── latihan7.md

File yang digunakan:

- "login.php" untuk proses login dan pembuatan token.
- "auth.php" untuk memeriksa API Key dan Bearer Token.
- "latihan5.php" untuk GET menggunakan API Key.
- "latihan6.php" untuk POST, PUT, dan DELETE menggunakan Bearer Token.

3. Implementasi Kode PHP

A. File login.php

File "login.php" digunakan untuk memeriksa username dan password pengguna. Jika login berhasil, sistem membuat token acak dan menyimpannya ke tabel "api_tokens".

Kode lengkap:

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

Keterangan:

1. "date_default_timezone_set("Asia/Makassar")" mengatur zona waktu PHP sesuai WITA.
2. "password_verify()" memeriksa password yang dimasukkan pengguna.
3. "random_bytes(32)" menghasilkan token acak.
4. "bin2hex()" mengubah token menjadi format hexadecimal.
5. "time() + 3600" menentukan masa berlaku token selama satu jam.
6. Token disimpan ke tabel "api_tokens".

B. File auth.php

File "auth.php" berisi fungsi autentikasi untuk memeriksa API Key dan Bearer Token.

Kode lengkap:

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

Keterangan:

1. "API_KEY" menyimpan kunci untuk mengakses endpoint GET.
2. "cekApiKey()" memeriksa API Key yang dikirim melalui header "X-API-KEY".
3. "cekBearerToken()" memeriksa token yang dikirim melalui header "Authorization".
4. Token dicocokkan dengan data pada tabel "api_tokens".
5. Token hanya diterima apabila waktu kedaluwarsanya masih berlaku.
6. Jika autentikasi gagal, sistem memberikan respons "401 Unauthorized".

C. Perubahan File latihan5.php

File "latihan5.php" digunakan untuk menampilkan seluruh data buku atau mencari buku berdasarkan ID.

Pada latihan ini ditambahkan pemanggilan "auth.php" dan fungsi "cekApiKey()" agar endpoint GET hanya dapat diakses menggunakan API Key yang benar.

Kode lengkap:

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

Perubahan utama terdapat pada:

- "require_once" untuk memanggil file "auth.php".
- "cekApiKey()" untuk memeriksa API Key sebelum data buku ditampilkan.

D. Perubahan File latihan6.php

File "latihan6.php" digunakan untuk melakukan operasi POST, PUT, dan DELETE pada tabel "buku".

Pada latihan ini ditambahkan pemanggilan "auth.php" dan fungsi "cekBearerToken($db)" agar setiap operasi POST, PUT, dan DELETE membutuhkan Bearer Token yang valid.

Kode lengkap:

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

    // Mengambil data JSON
    $data = json_decode(file_get_contents("php://input"), true) ?? [];

    // Proses POST
    if ($method === "POST") {

        // Memeriksa judul dan penulis
        if (empty($data['judul']) || empty($data['penulis'])) {
            http_response_code(400);
            echo json_encode([
                "error" => "Judul dan penulis wajib diisi"
            ], JSON_PRETTY_PRINT);
            exit;
        }

        // Memeriksa format tahun
        if (!isset($data['tahun']) ||
            !preg_match('/^\d{4}$/', (string) $data['tahun'])) {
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

    // Proses PUT
    if ($method === "PUT") {

        // Mengambil ID buku
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        // Memeriksa ID
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode([
                "error" => "ID buku tidak valid"
            ], JSON_PRETTY_PRINT);
            exit;
        }

        // Memeriksa keberadaan buku
        $query = $db->prepare(
            "SELECT id FROM buku WHERE id = ?"
        );
        $query->execute([$id]);

        if (!$query->fetch(PDO::FETCH_ASSOC)) {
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
        if (!isset($data['tahun']) ||
            !preg_match('/^\d{4}$/', (string) $data['tahun'])) {
            http_response_code(422);
            echo json_encode([
                "error" => "Tahun harus berupa 4 digit angka"
            ], JSON_PRETTY_PRINT);
            exit;
        }

        // Memperbarui data buku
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

    // Proses DELETE
    if ($method === "DELETE") {

        // Mengambil ID buku
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        // Memeriksa ID
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode([
                "error" => "ID buku tidak valid"
            ], JSON_PRETTY_PRINT);
            exit;
        }

        // Memeriksa keberadaan buku
        $query = $db->prepare(
            "SELECT id FROM buku WHERE id = ?"
        );
        $query->execute([$id]);

        if (!$query->fetch(PDO::FETCH_ASSOC)) {
            http_response_code(404);
            echo json_encode([
                "error" => "Data buku tidak ditemukan"
            ], JSON_PRETTY_PRINT);
            exit;
        }

        // Menghapus data buku
        $query = $db->prepare(
            "DELETE FROM buku WHERE id = ?"
        );
        $query->execute([$id]);

        http_response_code(200);
        echo json_encode([
            "pesan" => "Data buku berhasil dihapus"
        ], JSON_PRETTY_PRINT);
        exit;
    }

    // Jika metode tidak didukung
    http_response_code(405);
    echo json_encode([
        "error" => "Metode request tidak diizinkan"
    ], JSON_PRETTY_PRINT);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "error" => "Terjadi kesalahan pada server"
    ], JSON_PRETTY_PRINT);
}
?>

Perubahan utama terdapat pada:

- Pemanggilan file "auth.php".
- Koneksi ke database.
- Pemanggilan "cekBearerToken($db)" sebelum operasi POST, PUT, dan DELETE dijalankan.

4. Pengujian Menggunakan Postman

Pengujian dilakukan menggunakan Postman untuk memastikan proses login, API Key, dan Bearer Token berjalan dengan baik.

A. Pengujian Login

Method: POST

URL:

http://localhost/AA253/pertemuan9_10/latihan7/login.php

Body → raw → JSON:

{
    "username": "USERNAME_KAMU",
    "password": "PASSWORD_ASLI_KAMU"
}

Hasil pengujian:

- Status: "200 OK"
- Pesan: "Login berhasil".
- Token berhasil dibuat.
- Token berhasil disimpan ke tabel "api_tokens".
- Masa berlaku token selama 1 jam.

Token digunakan untuk pengujian operasi POST, PUT, dan DELETE.

B. Pengujian GET Menggunakan API Key

Method: GET

URL:

http://localhost/AA253/pertemuan9_10/latihan5/latihan5.php

Headers:

Key| Value
X-API-KEY| perpustakaan123

Hasil pengujian:

- Status: "200 OK".
- Lima data buku berhasil ditampilkan.
- Data sesuai dengan isi tabel "buku" pada database.

C. Pengujian GET Tanpa API Key

Pengujian dilakukan dengan menghapus atau menonaktifkan header "X-API-KEY".

Hasil pengujian:

- Status: "401 Unauthorized".
- Pesan: "API Key tidak valid".

Hal ini menunjukkan bahwa endpoint GET menolak permintaan tanpa API Key yang benar.

D. Pengujian POST Menggunakan Bearer Token

Method: POST

URL:

http://localhost/AA253/pertemuan9_10/latihan6/latihan6.php

Headers:

Key| Value
Authorization| Bearer TOKEN_LOGIN

Body → raw → JSON:

{
    "judul": "Belajar REST API",
    "penulis": "Agung Surya Narendra",
    "tahun": 2025,
    "stok": 10
}

Hasil pengujian:

- Status: "201 Created".
- Pesan: "Data buku berhasil ditambahkan".
- ID buku yang dihasilkan: "10".

Data berhasil ditambahkan ke tabel "buku".

E. Pengujian PUT Menggunakan Bearer Token

Method: PUT

URL:

http://localhost/AA253/pertemuan9_10/latihan6/latihan6.php?id=10

Headers:

Key| Value
Authorization| Bearer TOKEN_LOGIN

Body → raw → JSON:

{
    "judul": "Belajar REST API - Revisi",
    "penulis": "Agung Surya Narendra",
    "tahun": 2026,
    "stok": 12
}

Hasil pengujian:

- Status: "200 OK".
- Pesan: "Data buku berhasil diperbarui".

Data buku dengan ID 10 berhasil diperbarui.

F. Pengujian PUT dengan ID Tidak Ditemukan

Method: PUT

URL:

http://localhost/AA253/pertemuan9_10/latihan6/latihan6.php?id=999

Headers: Menggunakan Bearer Token yang masih berlaku.

Body: Menggunakan data JSON yang sama seperti pengujian PUT sebelumnya.

Hasil pengujian:

- Status: "404 Not Found".
- Pesan: "Data buku tidak ditemukan".

Sistem berhasil mendeteksi bahwa ID 999 tidak tersedia.

G. Pengujian DELETE Menggunakan Bearer Token

Method: DELETE

URL:

http://localhost/AA253/pertemuan9_10/latihan6/latihan6.php?id=10

Headers:

Key| Value
Authorization| Bearer TOKEN_LOGIN

Body: Kosong.

Hasil pengujian:

- Status: "200 OK".
- Pesan: "Data buku berhasil dihapus".

Data buku dengan ID 10 berhasil dihapus dari database.

H. Pengujian DELETE dengan ID Tidak Ditemukan

Method: DELETE

URL:

http://localhost/AA253/pertemuan9_10/latihan6/latihan6.php?id=999

Headers: Menggunakan Bearer Token yang masih berlaku.

Body: Kosong.

Hasil pengujian:

- Status: "404 Not Found".
- Pesan: "Data buku tidak ditemukan".

Sistem berhasil mendeteksi bahwa data buku dengan ID 999 tidak tersedia.

5. Rekapitulasi Hasil Pengujian

No.| Pengujian| Hasil yang Diharapkan| Hasil Aktual
1| Login berhasil| 200 OK| Berhasil
2| GET dengan API Key| 200 OK| Berhasil
3| GET tanpa API Key| 401 Unauthorized| Berhasil
4| POST dengan Bearer Token| 201 Created| Berhasil
5| PUT ID 10| 200 OK| Berhasil
6| PUT ID 999| 404 Not Found| Berhasil
7| DELETE ID 10| 200 OK| Berhasil
8| DELETE ID 999| 404 Not Found| Berhasil

Seluruh pengujian berhasil sesuai dengan hasil yang diharapkan.

6. Kesimpulan

Berdasarkan latihan yang telah dilakukan, sistem autentikasi API berhasil diterapkan pada aplikasi perpustakaan.

Proses login menggunakan username dan password yang tersimpan pada tabel "users". Jika login berhasil, sistem menghasilkan Bearer Token dan menyimpannya ke tabel "api_tokens" dengan masa berlaku selama satu jam.

API Key digunakan untuk melindungi akses GET, sedangkan Bearer Token digunakan untuk melindungi operasi POST, PUT, dan DELETE.

Berdasarkan hasil pengujian melalui Postman, seluruh proses autentikasi dan pengelolaan data buku berjalan sesuai dengan hasil yang diharapkan.