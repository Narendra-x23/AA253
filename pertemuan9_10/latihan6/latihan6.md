LATIHAN 6 – POST, PUT, DAN DELETE

1. Persiapan

Sebelum menjalankan latihan, beberapa hal yang perlu disiapkan:

1. Menjalankan Apache dan MySQL melalui XAMPP.
2. Menggunakan database "perpustakaan_db".
3. Menggunakan tabel "buku" yang sudah tersedia.
4. Membuka project "AA253" melalui VS Code.
5. Menggunakan Postman untuk menguji API.

Struktur folder:

AA253/
└── pertemuan9_10/
    └── latihan6/
        ├── latihan6.php
        └── latihan6.md

2. Instruksi Latihan

Pada latihan ini dilakukan beberapa operasi terhadap data buku:

1. POST digunakan untuk menambahkan data buku.
2. Judul dan penulis wajib diisi. Jika kosong, API memberikan respons 400 Bad Request.
3. Tahun harus berupa 4 digit angka. Jika format tidak sesuai, API memberikan respons 422 Unprocessable Entity.
4. PUT digunakan untuk mengubah data buku berdasarkan ID.
5. DELETE digunakan untuk menghapus data buku berdasarkan ID.
6. Jika ID buku tidak ditemukan, API memberikan respons 404 Not Found.
7. Kesalahan database ditangani menggunakan try-catch PDOException agar pesan kesalahan database tidak ditampilkan secara langsung.

3. Implementasi Kode PHP

File: "latihan6.php"

Kode lengkap yang digunakan:

<?php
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

4. Pengujian Menggunakan Postman

Pengujian dilakukan menggunakan Postman dengan URL utama:

http://localhost/AA253/pertemuan9_10/latihan6/latihan6.php

A. Pengujian POST – Menambahkan Buku

Metode: POST

Body: raw – JSON

Data yang dikirim:

{
  "judul": "Belajar REST API",
  "penulis": "Agung Surya Narendra",
  "tahun": 2025,
  "stok": 10
}

Hasil pengujian:

- Status: 201 Created.
- Pesan: "Data buku berhasil ditambahkan".
- ID data yang ditambahkan: 9.

Data berhasil masuk ke tabel "buku" pada database "perpustakaan_db".

B. Pengujian POST – Judul Kosong

Metode: POST

Data yang dikirim:

{
  "judul": "",
  "penulis": "Agung Surya Narendra",
  "tahun": 2025,
  "stok": 10
}

Hasil pengujian:

- Status: 400 Bad Request.
- Pesan: "Judul dan penulis wajib diisi".

Pengujian berhasil karena API menolak data dengan judul kosong.

C. Pengujian POST – Tahun Tidak Valid

Metode: POST

Data yang dikirim:

{
  "judul": "Belajar Database",
  "penulis": "Agung Surya Narendra",
  "tahun": "abc",
  "stok": 10
}

Hasil pengujian:

- Status: 422 Unprocessable Entity.
- Pesan: "Tahun harus berupa 4 digit angka".

Pengujian berhasil karena API menolak tahun yang tidak sesuai format.

D. Pengujian PUT – Mengubah Data Buku

Metode: PUT

URL:

http://localhost/AA253/pertemuan9_10/latihan6/latihan6.php?id=9

Data yang dikirim:

{
  "judul": "Belajar REST API - Revisi",
  "penulis": "Agung Surya Narendra",
  "tahun": 2026,
  "stok": 12
}

Hasil pengujian:

- Status: 200 OK.
- Pesan: "Data buku berhasil diperbarui".

Pengujian berhasil karena data buku dengan ID 9 berhasil diperbarui.

E. Pengujian PUT – ID Tidak Ditemukan

Metode: PUT

URL:

http://localhost/AA253/pertemuan9_10/latihan6/latihan6.php?id=999

Body JSON tetap menggunakan data pengujian sebelumnya.

Hasil pengujian:

- Status: 404 Not Found.
- Pesan: "Data buku tidak ditemukan".

Pengujian berhasil karena API dapat mendeteksi ID buku yang tidak tersedia.

F. Pengujian DELETE – Menghapus Data Buku

Metode: DELETE

URL:

http://localhost/AA253/pertemuan9_10/latihan6/latihan6.php?id=9

Hasil pengujian:

- Status: 200 OK.
- Pesan: "Data buku berhasil dihapus".

Pengujian berhasil karena data buku dengan ID 9 berhasil dihapus dari database.

G. Pengujian DELETE – ID Tidak Ditemukan

Metode: DELETE

URL:

http://localhost/AA253/pertemuan9_10/latihan6/latihan6.php?id=999

Hasil pengujian:

- Status: 404 Not Found.
- Pesan: "Data buku tidak ditemukan".

Pengujian berhasil karena API memberikan respons yang sesuai ketika data buku tidak ditemukan.

5. Rekapitulasi Hasil Pengujian

No.| Pengujian| Hasil
1| POST menambahkan buku| 201 Created
2| POST judul kosong| 400 Bad Request
3| POST tahun tidak valid| 422 Unprocessable Entity
4| PUT mengubah buku ID 9| 200 OK
5| PUT menggunakan ID 999| 404 Not Found
6| DELETE menghapus buku ID 9| 200 OK
7| DELETE menggunakan ID 999| 404 Not Found

6. Kesimpulan

Berdasarkan hasil latihan dan pengujian menggunakan Postman, metode POST, PUT, dan DELETE berhasil diterapkan pada REST API menggunakan PHP dan database MySQL.

POST berhasil digunakan untuk menambahkan data buku, PUT berhasil digunakan untuk memperbarui data buku, sedangkan DELETE berhasil digunakan untuk menghapus data buku.

Validasi data dan ID juga berjalan sesuai dengan hasil yang diharapkan. API dapat memberikan kode respons HTTP yang sesuai, seperti 201 Created, 400 Bad Request, 422 Unprocessable Entity, 200 OK, dan 404 Not Found.

Dengan demikian, Latihan 6 berhasil diselesaikan.