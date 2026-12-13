Latihan 5 – GET (Mengambil Data Buku)

1. Tujuan Latihan

Pada latihan ini dilakukan pembuatan endpoint GET menggunakan PHP dan database MySQL. Endpoint GET digunakan untuk mengambil data buku dari tabel "buku", baik seluruh data maupun satu data berdasarkan ID.

Sesuai materi, latihan ini mencakup:

- Menyiapkan tabel buku dengan 5 data.
- Membuat endpoint GET untuk menampilkan seluruh buku.
- Membuat endpoint GET untuk menampilkan buku berdasarkan ID.
- Menampilkan respons 404 dalam format JSON jika ID tidak ditemukan.
- Menguji endpoint melalui browser dan memeriksa header Content-Type menggunakan Developer Tools.

2. Persiapan Folder dan File

Membuat folder "latihan5" di dalam folder "pertemuan9_10".

Di dalam folder tersebut dibuat dua file:

- "latihan5.md" sebagai dokumentasi pengerjaan.
- "latihan5.php" sebagai file program PHP.

3. Persiapan Database

Database yang digunakan adalah "perpustakaan_db", dengan tabel "buku" yang sudah tersedia dari latihan sebelumnya.

Langkah-langkah persiapan:

1. Membuka XAMPP dan menjalankan Apache serta MySQL.
2. Membuka phpMyAdmin melalui browser.
3. Memilih database "perpustakaan_db".
4. Membuka tabel "buku" dan memeriksa data yang sudah tersedia.
5. Menambahkan satu data buku baru melalui menu Insert.

Data buku kelima yang ditambahkan:

Kolom| Isi
id| 5
judul| Belajar Pemrograman Web
penulis| Rina
tahun| 2024
stok| 6

ID buku diatur menjadi 5 agar urutan data menjadi ID 1 sampai 5.

Setelah penambahan selesai, tabel "buku" memiliki 5 data yang dapat digunakan untuk pengujian endpoint GET.

4. Pembuatan Program GET

Membuka file "latihan5.php" melalui Visual Studio Code, kemudian menuliskan kode berikut.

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

5. Penjelasan Kode

Beberapa bagian penting dari program tersebut:

1. "header("Content-Type: application/json; charset=UTF-8")" digunakan untuk menentukan bahwa respons yang dikirimkan menggunakan format JSON dengan encoding UTF-8.

2. "new PDO()" digunakan untuk menghubungkan program PHP dengan database "perpustakaan_db".

3. "$_GET['id']" digunakan untuk mengambil parameter ID dari URL.

4. "SELECT * FROM buku" digunakan untuk mengambil seluruh data buku dari tabel "buku".

5. "fetchAll(PDO::FETCH_ASSOC)" digunakan untuk mengambil seluruh hasil query dalam bentuk array asosiatif.

6. "SELECT * FROM buku WHERE id = ?" digunakan untuk mencari satu data buku berdasarkan ID.

7. "http_response_code(200)" menunjukkan bahwa permintaan berhasil.

8. "http_response_code(404)" menunjukkan bahwa data buku yang dicari tidak ditemukan.

9. "json_encode()" digunakan untuk mengubah data PHP menjadi format JSON.

10. "JSON_PRETTY_PRINT" digunakan agar tampilan JSON lebih rapi dan mudah dibaca.

11. "try-catch" digunakan untuk menangani kesalahan saat proses koneksi atau query database.

6. Pengujian Program

Setelah kode selesai ditulis, file disimpan dan pengujian dilakukan melalui browser.

A. Pengujian GET Seluruh Data Buku

Membuka URL berikut:

"http://localhost/AA253/pertemuan9_10/latihan5/latihan5.php"

Hasil pengujian:

Program berhasil menampilkan seluruh 5 data buku yang terdapat di dalam database "perpustakaan_db" dalam format JSON.

Tampilan JSON menggunakan "JSON_PRETTY_PRINT" sehingga data lebih rapi dan mudah dibaca.

Kesimpulan: Pengambilan seluruh data buku berhasil dengan status HTTP 200 OK.

B. Pengujian GET Berdasarkan ID

Membuka URL berikut:

"http://localhost/AA253/pertemuan9_10/latihan5/latihan5.php?id=1"

Hasil pengujian:

Program berhasil menampilkan satu data buku yang memiliki ID 1. Data buku lainnya tidak ikut ditampilkan.

Kesimpulan: Pengambilan data berdasarkan ID berhasil dengan status HTTP 200 OK.

C. Pengujian ID yang Tidak Ditemukan

Membuka URL berikut:

"http://localhost/AA253/pertemuan9_10/latihan5/latihan5.php?id=999"

Hasil pengujian:

Program menampilkan pesan JSON berikut:

{
    "error": "Data buku tidak ditemukan"
}

Kesimpulan: Program berhasil mendeteksi ID yang tidak tersedia dan memberikan respons HTTP 404 Not Found.

D. Pemeriksaan Content-Type Menggunakan Developer Tools

Pemeriksaan dilakukan untuk memastikan respons dari program menggunakan format JSON.

Langkah-langkah:

1. Membuka halaman pengujian melalui browser.
2. Menekan tombol F12 untuk membuka Developer Tools.
3. Memilih tab Network.
4. Melakukan refresh halaman menggunakan Ctrl + R.
5. Memilih baris "latihan5.php?id=999" pada daftar Network.
6. Membuka tab Headers.
7. Melihat bagian Response Headers.

Hasil pemeriksaan menunjukkan:

"Content-Type: application/json; charset=UTF-8"

Kesimpulan: Header Content-Type sudah sesuai karena respons program dikirimkan dalam format JSON dengan encoding UTF-8.

7. Kesimpulan

Berdasarkan latihan yang telah dilakukan, endpoint GET berhasil dibuat dan diuji menggunakan PHP serta database MySQL.

Program berhasil menampilkan seluruh data buku, mengambil satu data berdasarkan ID, serta memberikan respons 404 apabila data tidak ditemukan. Pemeriksaan melalui Developer Tools juga menunjukkan bahwa header Content-Type sudah menggunakan "application/json; charset=UTF-8".

Dengan demikian, Latihan 5 – GET telah selesai dikerjakan sesuai dengan materi dosen.