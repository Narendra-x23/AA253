LATIHAN 3 – JSON

1. JSON Objek untuk 1 Buku

Berikut contoh JSON objek yang berisi data satu buku:

{
    "judul": "Pemrograman PHP",
    "penulis": "Andi",
    "tahun": 2024,
    "tersedia": true
}

2. JSON Array Berisi 2 Buku

Berikut contoh JSON array yang berisi dua data buku:

[
    {
        "judul": "Pemrograman PHP",
        "penulis": "Andi",
        "tahun": 2024,
        "tersedia": true
    },
    {
        "judul": "Belajar MySQL",
        "penulis": "Budi",
        "tahun": 2023,
        "tersedia": false
    }
]

3. Mengubah Array Asosiatif PHP Menjadi JSON dengan json_encode

Array asosiatif PHP dapat diubah menjadi format JSON menggunakan fungsi "json_encode()". Fungsi ini digunakan untuk mengubah data array PHP menjadi string JSON.

Kode nomor 3:

// Array asosiatif untuk data buku
$buku = [
    "judul" => "Pemrograman PHP",
    "penulis" => "Andi",
    "tahun" => 2024,
    "tersedia" => true
];

// Mengubah array PHP menjadi JSON
$json = json_encode($buku);

echo "Data JSON:<br>";
echo $json;

4. Decode JSON dan Menampilkan Judul Buku dengan echo

JSON yang sudah dibuat kemudian diubah kembali menjadi array asosiatif menggunakan fungsi "json_decode()". Setelah itu, judul buku ditampilkan menggunakan "echo".

Kode nomor 4:

// Decode JSON menjadi array asosiatif
$data = json_decode($json, true);

// Menampilkan judul buku
echo "<br><br>Judul Buku: ";
echo $data["judul"];

Kesimpulan

Fungsi "json_encode()" digunakan untuk mengubah array PHP menjadi JSON, sedangkan "json_decode()" digunakan untuk mengubah JSON kembali menjadi array PHP. Data yang sudah di-decode dapat diakses dan ditampilkan menggunakan "echo".