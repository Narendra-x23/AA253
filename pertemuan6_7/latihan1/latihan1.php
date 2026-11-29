<?php

// LATIHAN 1 – KONSEP BASIS DATA

echo "<h2>Latihan 1 – Konsep Basis Data</h2>";


// 1
echo "<h3>1. Sebutkan 3 fitur pada situs e-commerce yang tidak mungkin dibuat tanpa database.</h3>";

echo "1. Login dan akun pengguna<br>";
echo "2. Keranjang belanja<br>";
echo "3. Riwayat transaksi<br>";


// 2
echo "<h3>2. Gambarkan alur pengguna menekan “Login” sampai dashboard tampil (browser, PHP, MySQL).</h3>";

echo "Browser<br>";
echo "↓ HTTP Request<br>";
echo "Server PHP<br>";
echo "↓ SQL Query<br>";
echo "MySQL<br>";
echo "↓ Result Set<br>";
echo "PHP<br>";
echo "↓ HTML Response<br>";
echo "Browser<br>";
echo "↓<br>";
echo "Dashboard<br>";


// 3
echo "<h3>3. Pada tabel users di slide sebelumnya: sebutkan jumlah kolom, jumlah baris, dan kolom yang cocok menjadi identitas unik.</h3>";

echo "Jumlah kolom: 3<br>";
echo "Jumlah baris: 3<br>";
echo "Kolom yang cocok menjadi identitas unik: id<br>";


// 4
echo "<h3>4. Mengapa password tidak boleh disimpan sebagai teks biasa? (jawab singkat, dibahas lagi di Pertemuan 7).</h3>";

echo "Password tidak boleh disimpan sebagai teks biasa karena jika database mengalami kebocoran, password pengguna dapat diketahui oleh pihak lain.<br>";
echo "Password sebaiknya disimpan dalam bentuk hash agar lebih aman.";

?>