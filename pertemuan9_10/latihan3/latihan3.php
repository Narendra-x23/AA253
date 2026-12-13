<?php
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

// Decode JSON menjadi array asosiatif
$data = json_decode($json, true);

// Menampilkan judul buku
echo "<br><br>Judul Buku: ";
echo $data["judul"];
?>