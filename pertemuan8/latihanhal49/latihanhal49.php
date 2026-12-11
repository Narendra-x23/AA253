<?php
// LATIHAN 7
// PENGHITUNG JUMLAH LOGIN MENGGUNAKAN COOKIE

// 1. TUJUAN
// Membuat aplikasi penghitung jumlah login (counter) menggunakan Cookie.
// Cookie digunakan untuk menyimpan jumlah login pada browser pengguna.
// Jumlah login akan bertambah setiap kali pengguna berhasil login.


// 2. STRUKTUR FOLDER
// AA253
// └── pertemuan8
//     └── latihanhal49
//         ├── index.php
//         └── latihan7.php


// 3. KONSEP COOKIE
// Cookie merupakan data kecil yang disimpan pada browser pengguna.
// Cookie dapat digunakan untuk menyimpan informasi tertentu.
// Pada latihan ini, Cookie digunakan untuk menyimpan jumlah login.
// Cookie yang digunakan memiliki nama login_count.
// Masa berlaku Cookie diatur selama 30 hari.


// 4. KODE PROGRAM
// File: index.php

// <?php
// $pesan = '';
// $jumlah_login = $_COOKIE['login_count'] ?? 0;
//
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//
//     $username = $_POST['user'] ?? '';
//     $password = $_POST['pass'] ?? '';
//
//     if ($username === 'admin' && $password === '123') {
//
//         $jumlah_login++;
//
//         setcookie('login_count', $jumlah_login, time() + (86400 * 30));
//
//         $pesan = 'Login berhasil!';
//     } else {
//         $pesan = 'Username atau password salah!';
//     }
// }
// ?>
//
// <!DOCTYPE html>
// <html>
// <head>
//     <title>Latihan 7 - Login Counter</title>
// </head>
// <body>
//
//     <h2>Login Counter Menggunakan Cookie</h2>
//
//     <?php
//     if ($pesan !== '') {
//         echo '<p>' . htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') . '</p>';
//     }
//
//     if ($pesan === 'Login berhasil!') {
//         echo '<p>Jumlah login: ' . $jumlah_login . '</p>';
//     }
//     ?>
//
//     <form method="POST" action="">
//         <label>Username:</label>
//         <input type="text" name="user">
//         <br><br>
//
//         <label>Password:</label>
//         <input type="password" name="pass">
//         <br><br>
//
//         <button type="submit">Login</button>
//     </form>
//
// </body>
// </html>


// 5. PENJELASAN KODE PROGRAM
// a. Mengambil jumlah login dari Cookie
// $jumlah_login = $_COOKIE['login_count'] ?? 0;
// Digunakan untuk mengambil nilai Cookie login_count.
// Jika Cookie belum tersedia, jumlah login dimulai dari 0.
//
// b. Memeriksa metode pengiriman form
// $_SERVER['REQUEST_METHOD'] === 'POST'
// Digunakan untuk memeriksa apakah form login telah dikirim menggunakan POST.
//
// c. Mengambil username dan password
// $_POST['user']
// $_POST['pass']
// Digunakan untuk mengambil data username dan password dari form.
//
// d. Memeriksa username dan password
// Username yang digunakan adalah admin.
// Password yang digunakan adalah 123.
// Jika keduanya benar, proses login berhasil.
//
// e. Menambah jumlah login
// $jumlah_login++;
// Digunakan untuk menambah jumlah login sebanyak satu setiap kali login berhasil.
//
// f. Menyimpan jumlah login menggunakan Cookie
// setcookie('login_count', $jumlah_login, time() + (86400 * 30));
// Digunakan untuk menyimpan jumlah login ke dalam Cookie.
// Cookie berlaku selama 30 hari.
//
// g. Menampilkan hasil login
// Jika login berhasil, aplikasi menampilkan pesan Login berhasil!
// Aplikasi juga menampilkan jumlah login pengguna.
//
// h. Menampilkan form login
// Form menggunakan method POST untuk mengirimkan username dan password.
// Pengguna memasukkan username dan password sebelum melakukan login.


// 6. LANGKAH MENJALANKAN PROGRAM
// 1. Membuat folder latihanhal49 di dalam pertemuan8.
// 2. Membuat file index.php di dalam folder latihanhal49.
// 3. Memasukkan kode program ke dalam index.php.
// 4. Menjalankan XAMPP dengan mengaktifkan Apache.
// 5. Membuka browser.
// 6. Mengakses alamat:
// http://localhost/AA253/pertemuan8/latihanhal49/index.php
// 7. Memasukkan username dan password.
// 8. Menekan tombol Login untuk menjalankan program.


// 7. PENGUJIAN PROGRAM
// Pengujian pertama:
// Username: admin
// Password: 123
// Hasil: Login berhasil!
// Jumlah login: 1
//
// Pengujian kedua:
// Username: admin
// Password: 123
// Hasil: Login berhasil!
// Jumlah login: 2
//
// Hasil pengujian menunjukkan bahwa jumlah login bertambah setiap kali
// pengguna berhasil melakukan login.


// 8. KESIMPULAN
// Aplikasi penghitung jumlah login menggunakan Cookie berhasil dibuat.
// Cookie login_count dapat menyimpan jumlah login pada browser pengguna.
// Setiap login berhasil akan menambah jumlah login sebanyak satu.
// Pada latihan ini, Cookie diatur agar berlaku selama 30 hari.
?>