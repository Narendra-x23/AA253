<?php

// LATIHAN 4 – EKSPERIMEN DAN TIMEOUT

// A. TUJUAN LATIHAN

// Latihan 4 membahas eksperimen dan keamanan session pada PHP.
// Latihan ini terdiri dari tiga bagian, yaitu Dasar, Menengah, dan Tantangan.

// 1. Dasar
// Melakukan manipulasi nilai PHPSESSID melalui DevTools,
// kemudian menghapus Cookie dan mengamati perilaku aplikasi.

// 2. Menengah
// Menerapkan idle timeout selama 2 menit.
// Jika session kedaluwarsa, pengguna diarahkan kembali ke login.php
// dengan pesan "Sesi Anda berakhir".

// 3. Tantangan
// Menyimpan hash User-Agent ke dalam session dan membandingkannya
// pada setiap request.
// Jika User-Agent berbeda, sistem melakukan logout paksa.
// Kemudian membahas kelemahan metode tersebut.


// B. PERSIAPAN FOLDER DAN FILE

// 1. Membuat folder latihan4 di dalam folder pertemuan8.

// Struktur folder:
// AA253
// └── pertemuan8
//     └── latihan4

// 2. Menyalin file dari folder latihanhal26 ke folder latihan4.

// File yang disalin:
// - admin.php
// - beranda.php
// - dashboard.php
// - editor.php
// - koneksi.php
// - login.php
// - logout.php
// - proses_login.php

// 3. Memastikan seluruh file berada di dalam folder latihan4.

// 4. Sistem login menggunakan database perpustakaan_db
// dan tabel users yang sudah dibuat pada latihan sebelumnya.

// 5. Membuka halaman login melalui browser:
// http://localhost/AA253/pertemuan8/latihan4/login.php


// C. LATIHAN DASAR – MANIPULASI DI DEVTOOLS

// 1. Tujuan Praktik

// Mengamati perilaku aplikasi ketika nilai PHPSESSID diubah
// melalui DevTools dan ketika Cookie PHPSESSID dihapus.

// 2. Langkah-Langkah Praktik

// a. Menjalankan Apache dan MySQL melalui XAMPP.
// b. Membuka browser Google Chrome.
// c. Mengakses halaman login.php.
// d. Login menggunakan akun Admin yang sudah tersedia.
// e. Memastikan halaman Admin menampilkan tulisan:
//    Selamat datang, Admin admin
// f. Menekan tombol F12 untuk membuka DevTools.
// g. Membuka tab Application.
// h. Memilih Storage, kemudian Cookies dan localhost.
// i. Mencari Cookie bernama PHPSESSID.

// Pada tabel Cookie terdapat tiga baris:
// - consent
// - nama_pengunjung
// - PHPSESSID

// Cookie consent dan nama_pengunjung berasal dari latihan sebelumnya.
// Pada praktik ini, Cookie yang digunakan adalah PHPSESSID.

// 3. Melihat Informasi PHPSESSID

// Setelah memilih PHPSESSID, informasi yang terlihat adalah:
// - Name: PHPSESSID
// - Value: nilai acak berupa huruf dan angka
// - Domain: localhost
// - Path: /
// - Expires: Session
// - Size: 35

// PHPSESSID merupakan identitas session yang digunakan browser
// untuk berhubungan dengan data session yang tersimpan di server.

// 4. Mengubah Nilai PHPSESSID

// Langkah-langkah:
// a. Memilih baris PHPSESSID pada tabel Cookie.
// b. Mengklik dua kali bagian Value.
// c. Mengubah nilai PHPSESSID menjadi:
//    NARENDRA12345
// d. Menekan Enter.
// e. Kembali ke halaman Admin.
// f. Menekan tombol Refresh (F5).

// Hasil Pengamatan:

// Setelah nilai PHPSESSID diubah, halaman menampilkan:
// Akses ditolak!

// Hal tersebut terjadi karena nilai PHPSESSID yang baru
// tidak lagi merujuk pada session login Admin sebelumnya.
// Akibatnya, data session login tidak ditemukan oleh aplikasi.

// 5. Menghapus Cookie PHPSESSID

// Langkah-langkah:
// a. Kembali ke DevTools.
// b. Membuka Application, Storage, Cookies, kemudian localhost.
// c. Memilih satu kali baris PHPSESSID.
// d. Menekan tombol Delete pada keyboard.
// e. Memastikan PHPSESSID sudah hilang dari daftar Cookie.
// f. Membiarkan Cookie consent dan nama_pengunjung tetap ada.
// g. Kembali ke halaman Admin.
// h. Menekan tombol Refresh (F5).

// Hasil Pengamatan:

// Setelah PHPSESSID dihapus dan halaman di-refresh,
// halaman menampilkan tulisan:
// Akses ditolak!

// Hal ini menunjukkan bahwa browser tidak lagi memiliki
// identitas session yang digunakan untuk mengenali login sebelumnya.

// 6. Kode admin.php Sebelum Perubahan

// Pada awal praktik, file admin.php menggunakan kode berikut:

// <?php
// session_start();
//
// if (!isset($_SESSION['login']) || $_SESSION['role'] !== "admin") {
//     die("Akses ditolak!");
// }
//
// echo "Selamat datang, Admin " . $_SESSION['user'];
// ?>

// 7. Kesimpulan Latihan Dasar

// PHPSESSID berfungsi sebagai pengenal session yang menghubungkan
// browser dengan data session yang tersimpan di server.

// Ketika nilai PHPSESSID diubah atau Cookie tersebut dihapus,
// aplikasi tidak dapat mengenali session login sebelumnya.

// Akibatnya, akses ke halaman Admin ditolak.


// D. LATIHAN MENENGAH – IDLE TIMEOUT 2 MENIT

// 1. Tujuan Praktik

// Menerapkan batas waktu session selama 2 menit.

// Jika pengguna tidak melakukan aktivitas selama lebih dari 2 menit,
// sistem mengakhiri session dan mengarahkan pengguna kembali
// ke login.php dengan pesan:
// Sesi Anda berakhir.

// 2. Mengubah File proses_login.php

// File proses_login.php digunakan untuk memproses login pengguna.

// Pada bagian login berhasil, ditambahkan session last_activity
// untuk menyimpan waktu aktivitas pengguna ketika berhasil login.

// Kode lengkap proses_login.php setelah perubahan:

// <?php
// session_start();
//
// require 'koneksi.php';
//
// $stmt = $pdo->prepare(
//     "SELECT * FROM users WHERE username = ?"
// );
//
// $stmt->execute([$_POST['username']]);
// $u = $stmt->fetch(PDO::FETCH_ASSOC);
//
// if ($u && password_verify($_POST['password'], $u['password'])) {
//     session_regenerate_id(true);
//
//     $_SESSION['login'] = true;
//     $_SESSION['user'] = $u['username'];
//     $_SESSION['role'] = $u['role'];
//     $_SESSION['last_activity'] = time();
//
//     header("Location: dashboard.php");
//     exit();
// }
//
// echo "Login gagal";
// ?>

// Penjelasan:
// - session_start() memulai session.
// - require 'koneksi.php' menghubungkan file dengan database.
// - prepare() menyiapkan perintah SQL untuk mencari username.
// - execute() menjalankan perintah SQL.
// - fetch() mengambil data pengguna dari database.
// - password_verify() memeriksa password yang dimasukkan.
// - session_regenerate_id(true) membuat ID session baru setelah login.
// - $_SESSION['login'] menyimpan status login.
// - $_SESSION['user'] menyimpan username.
// - $_SESSION['role'] menyimpan role pengguna.
// - $_SESSION['last_activity'] menyimpan waktu aktivitas terakhir.
// - time() mengambil waktu saat ini.

// 3. Membuat File cek_session.php

// Membuat file baru bernama cek_session.php di dalam folder latihan4.

// File ini digunakan untuk memeriksa batas waktu session.

// Kode cek_session.php pada tahap Menengah:

// <?php
// if (isset($_SESSION['last_activity'])) {
//     if (time() - $_SESSION['last_activity'] > 120) {
//         session_unset();
//         session_destroy();
//
//         header("Location: login.php?pesan=timeout");
//         exit();
//     }
// }
//
// $_SESSION['last_activity'] = time();
// ?>

// Penjelasan:
// - isset() memeriksa apakah data last_activity tersedia.
// - time() mengambil waktu saat ini.
// - 120 merupakan batas waktu 120 detik atau 2 menit.
// - Jika waktu tidak aktif melebihi 120 detik, session dihapus.
// - session_unset() menghapus seluruh variabel session.
// - session_destroy() menghancurkan session.
// - header() mengarahkan pengguna ke login.php.
// - Parameter pesan=timeout digunakan untuk menampilkan pesan timeout.
// - Jika belum melewati batas waktu, last_activity diperbarui.

// 4. Mengubah File admin.php

// Menambahkan pemanggilan cek_session.php agar halaman Admin
// melakukan pemeriksaan waktu session.

// Kode lengkap admin.php:

// <?php
// session_start();
//
// require 'cek_session.php';
//
// if (!isset($_SESSION['login']) || $_SESSION['role'] !== "admin") {
//     die("Akses ditolak!");
// }
//
// echo "Selamat datang, Admin " . $_SESSION['user'];
// ?>

// Penjelasan:
// - session_start() memulai session.
// - require 'cek_session.php' menjalankan pemeriksaan session.
// - Sistem memeriksa apakah pengguna sudah login.
// - Sistem memeriksa apakah role pengguna adalah admin.
// - Jika tidak sesuai, muncul tulisan Akses ditolak!
// - Jika sesuai, muncul tulisan Selamat datang, Admin.

// 5. Mengubah File editor.php

// Menambahkan pemanggilan cek_session.php agar halaman Editor
// juga melakukan pemeriksaan waktu session.

// Kode lengkap editor.php:

// <?php
// session_start();
//
// require 'cek_session.php';
//
// if (!isset($_SESSION['login']) || $_SESSION['role'] !== "editor") {
//     die("Akses ditolak!");
// }
//
// echo "Selamat datang, Editor " . $_SESSION['user'];
// ?>

// Penjelasan:
// - session_start() memulai session.
// - require 'cek_session.php' menjalankan pemeriksaan session.
// - Sistem memeriksa apakah pengguna sudah login.
// - Sistem memeriksa apakah role pengguna adalah editor.
// - Jika tidak sesuai, muncul tulisan Akses ditolak!
// - Jika sesuai, muncul tulisan Selamat datang, Editor.

// 6. Mengubah File beranda.php

// Menambahkan pemanggilan cek_session.php agar halaman Viewer
// juga melakukan pemeriksaan waktu session.

// Kode lengkap beranda.php:

// <?php
// session_start();
//
// require 'cek_session.php';
//
// if (!isset($_SESSION['login']) || $_SESSION['role'] !== "viewer") {
//     die("Akses ditolak!");
// }
//
// echo "Selamat datang, Viewer " . $_SESSION['user'];
// ?>

// Penjelasan:
// - session_start() memulai session.
// - require 'cek_session.php' menjalankan pemeriksaan session.
// - Sistem memeriksa apakah pengguna sudah login.
// - Sistem memeriksa apakah role pengguna adalah viewer.
// - Jika tidak sesuai, muncul tulisan Akses ditolak!
// - Jika sesuai, muncul tulisan Selamat datang, Viewer.

// 7. Mengubah File login.php

// File login.php digunakan untuk menampilkan form login
// dan pesan ketika session berakhir.

// Kode lengkap login.php:

// <?php
// session_start();
// ?>
//
// <!DOCTYPE html>
// <html>
// <head>
//     <title>Login</title>
// </head>
// <body>
//
//     <h2>Login</h2>
//
//     <?php
//     if (isset($_GET['pesan']) && $_GET['pesan'] == 'timeout') {
//         echo "<p>Sesi Anda berakhir</p>";
//     }
//     ?>
//
//     <form action="proses_login.php" method="post">
//         <input type="text" name="username" placeholder="Username">
//         <br><br>
//
//         <input type="password" name="password" placeholder="Password">
//         <br><br>
//
//         <button type="submit">Login</button>
//     </form>
//
// </body>
// </html>

// Penjelasan:
// - session_start() memulai session.
// - $_GET['pesan'] memeriksa parameter pesan dari URL.
// - Jika parameter bernilai timeout, halaman menampilkan
//   tulisan Sesi Anda berakhir.
// - Form login tetap digunakan untuk memasukkan username dan password.

// 8. Memeriksa File dashboard.php

// File dashboard.php tidak mengalami perubahan.
// File ini bertugas mengarahkan pengguna ke halaman sesuai role.

// Kode lengkap dashboard.php:

// <?php
// session_start();
//
// if (!isset($_SESSION['login'])) {
//     header("Location: login.php");
//     exit();
// }
//
// if ($_SESSION['role'] === "admin") {
//     header("Location: admin.php");
//     exit();
// } elseif ($_SESSION['role'] === "editor") {
//     header("Location: editor.php");
//     exit();
// } elseif ($_SESSION['role'] === "viewer") {
//     header("Location: beranda.php");
//     exit();
// } else {
//     echo "Role tidak dikenal";
// }
// ?>

// Penjelasan:
// - Jika pengguna belum login, diarahkan ke login.php.
// - Jika role admin, diarahkan ke admin.php.
// - Jika role editor, diarahkan ke editor.php.
// - Jika role viewer, diarahkan ke beranda.php.
// - Jika role tidak dikenal, muncul tulisan Role tidak dikenal.

// 9. Pengujian Idle Timeout 2 Menit

// Langkah-langkah:
// a. Membuka alamat:
//    http://localhost/AA253/pertemuan8/latihan4/login.php
// b. Login menggunakan akun Admin.
// c. Memastikan halaman Admin berhasil dibuka.
// d. Membiarkan halaman tanpa aktivitas selama lebih dari 2 menit.
// e. Setelah waktu tersebut lewat, menekan Refresh (F5).

// Hasil Pengujian:

// Setelah halaman di-refresh, sistem mengakhiri session
// dan mengarahkan pengguna kembali ke halaman login.

// Pada halaman login muncul tulisan:
// Sesi Anda berakhir

// Pengguna diminta melakukan login ulang.

// Catatan:
// Pemeriksaan timeout dilakukan ketika halaman yang dilindungi
// diakses atau di-refresh.
// Pengalihan tidak terjadi otomatis tepat saat dua menit berlalu.

// 10. Kesimpulan Latihan Menengah

// Idle timeout berhasil diterapkan dengan batas waktu 2 menit
// atau 120 detik.

// Sistem memeriksa waktu aktivitas terakhir pengguna.
// Jika sudah melewati batas waktu, session dihapus
// dan pengguna diarahkan kembali ke halaman login
// dengan pesan Sesi Anda berakhir.

// Pemeriksaan timeout dipasang pada halaman Admin, Editor, dan Viewer.


// E. LATIHAN TANTANGAN – SESSION USER-AGENT HASH

// 1. Tujuan Praktik

// Menyimpan hash User-Agent browser ke dalam session,
// kemudian membandingkannya pada setiap request.

// Jika User-Agent yang digunakan berbeda dari User-Agent ketika login,
// sistem menghapus session dan memaksa pengguna logout.

// 2. Mengubah File proses_login.php

// Pada bagian ini, kode proses_login.php diperbarui
// dengan menambahkan penyimpanan hash User-Agent.

// Kode lengkap proses_login.php:

// <?php
// session_start();
//
// require 'koneksi.php';
//
// $stmt = $pdo->prepare(
//     "SELECT * FROM users WHERE username = ?"
// );
//
// $stmt->execute([$_POST['username']]);
// $u = $stmt->fetch(PDO::FETCH_ASSOC);
//
// if ($u && password_verify($_POST['password'], $u['password'])) {
//     session_regenerate_id(true);
//
//     $_SESSION['login'] = true;
//     $_SESSION['user'] = $u['username'];
//     $_SESSION['role'] = $u['role'];
//     $_SESSION['last_activity'] = time();
//     $_SESSION['user_agent'] = hash('sha256', $_SERVER['HTTP_USER_AGENT']);
//
//     header("Location: dashboard.php");
//     exit();
// }
//
// echo "Login gagal";
// ?>

// Penjelasan:
// - Session login, user, dan role tetap digunakan.
// - last_activity tetap digunakan untuk idle timeout.
// - user_agent menyimpan hash User-Agent browser.
// - hash() menggunakan algoritma SHA-256.
// - $_SERVER['HTTP_USER_AGENT'] mengambil informasi User-Agent browser.

// Kode yang ditambahkan:

// $_SESSION['user_agent'] = hash('sha256', $_SERVER['HTTP_USER_AGENT']);

// Kode tersebut menyimpan hasil hash User-Agent browser
// ke dalam session ketika pengguna berhasil login.

// 3. Mengubah File cek_session.php

// File cek_session.php diperbarui agar sistem dapat melakukan
// dua pemeriksaan, yaitu idle timeout dan User-Agent Hash.

// Kode lengkap cek_session.php setelah perubahan:

// <?php
// if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
//
//     $user_agent_sekarang = hash('sha256', $_SERVER['HTTP_USER_AGENT']);
//
//     if (
//         !isset($_SESSION['user_agent']) ||
//         !hash_equals($_SESSION['user_agent'], $user_agent_sekarang)
//     ) {
//         session_unset();
//         session_destroy();
//
//         header("Location: login.php");
//         exit();
//     }
//
//     if (time() - $_SESSION['last_activity'] > 120) {
//         session_unset();
//         session_destroy();
//
//         header("Location: login.php?pesan=timeout");
//         exit();
//     }
//
//     $_SESSION['last_activity'] = time();
// }
// ?>

// Penjelasan:
// - Pemeriksaan dijalankan jika pengguna sudah login.
// - hash('sha256', $_SERVER['HTTP_USER_AGENT'])
//   membuat hash dari User-Agent browser saat ini.
// - hash_equals() membandingkan hash yang tersimpan
//   dengan hash browser saat ini.
// - Jika hash berbeda, session dihapus.
// - Pengguna diarahkan ke login.php tanpa parameter timeout.
// - Jika waktu tidak aktif melebihi 120 detik,
//   session juga dihapus.
// - Pengguna diarahkan ke login.php dengan pesan timeout.
// - Jika kedua pemeriksaan berhasil, waktu aktivitas diperbarui.

// 4. Pengujian Login dengan User-Agent

// Langkah-langkah:
// a. Membuka halaman login.php.
// b. Login menggunakan akun Admin.
// c. Memastikan halaman Admin berhasil dibuka.
// d. Memastikan muncul tulisan:
//    Selamat datang, Admin admin.
// e. Tidak menunggu 2 menit karena pengujian berikutnya
//    dilakukan dengan mengubah User-Agent browser.

// 5. Mengubah User-Agent melalui DevTools

// Langkah-langkah:
// a. Menekan F12 untuk membuka DevTools.
// b. Mengklik ikon tiga titik di pojok kanan atas DevTools.
// c. Memilih More tools.
// d. Memilih Network conditions.
// e. Mencari bagian User agent.
// f. Menghilangkan centang Use browser default.
// g. Memilih User-Agent yang berbeda dari browser awal.
// h. Pada pengujian ini dipilih Chrome – Android Mobile.

// Setelah User-Agent berubah, halaman tidak langsung di-refresh.
// Pengujian dilanjutkan dengan kembali ke halaman Admin.

// 6. Menguji Perubahan User-Agent

// Langkah-langkah:
// a. Memastikan pilihan User-Agent sudah berbeda.
// b. Kembali ke halaman Admin.
// c. Menekan Refresh (F5).
// d. Mengamati hasil yang muncul pada browser.

// Hasil Pengujian:

// Setelah User-Agent diubah dan halaman di-refresh,
// sistem mendeteksi bahwa User-Agent berbeda
// dari yang tersimpan ketika login.

// Sistem kemudian menghapus session
// dan mengarahkan pengguna kembali ke halaman login.

// Pada halaman login muncul form:
// - Username
// - Password
// - Tombol Login

// Tidak muncul pesan Sesi Anda berakhir.

// Hal ini terjadi karena pengguna dikeluarkan akibat perbedaan
// User-Agent, bukan karena idle timeout.

// 7. Mengembalikan Pengaturan User-Agent

// Setelah pengujian selesai, pengaturan User-Agent dikembalikan
// seperti semula.

// Langkah-langkah:
// a. Membuka kembali Network conditions.
// b. Memberikan centang pada Use browser default.
// c. Memastikan browser kembali menggunakan User-Agent bawaan Chrome.

// 8. Kelemahan User-Agent Hash

// Metode User-Agent Hash memiliki beberapa kelemahan.

// a. User-Agent dapat dipalsukan atau diubah.

// Pengguna dapat mengubah informasi User-Agent melalui
// pengaturan browser atau DevTools.

// b. User-Agent dapat berubah.

// Pembaruan browser atau perubahan perangkat dapat membuat
// pengguna dianggap berbeda dan dipaksa login ulang.

// c. User-Agent tidak unik untuk setiap pengguna.

// Banyak pengguna dapat memiliki User-Agent yang sama
// sehingga User-Agent bukan identitas unik setiap pengguna.

// 9. Kesimpulan Latihan Tantangan

// Pemeriksaan User-Agent Hash berhasil diterapkan.

// Ketika pengguna login, sistem menyimpan hash User-Agent
// ke dalam session.

// Setiap request pada halaman yang dilindungi akan membandingkan
// hash tersebut dengan User-Agent saat ini.

// Jika berbeda, sistem menghapus session
// dan mengarahkan pengguna kembali ke halaman login.

// Namun, metode ini memiliki kelemahan karena User-Agent
// dapat dipalsukan atau berubah.

// Oleh karena itu, User-Agent Hash hanya dapat digunakan
// sebagai lapisan keamanan tambahan dan bukan satu-satunya
// perlindungan session.


// F. KESIMPULAN KESELURUHAN LATIHAN 4

// Pada Latihan 4 telah dilakukan tiga praktik
// mengenai eksperimen dan keamanan session PHP.

// 1. Dasar
// Mengubah dan menghapus PHPSESSID melalui DevTools
// untuk mengamati dampaknya terhadap akses login.

// 2. Menengah
// Menerapkan idle timeout selama 2 menit agar session berakhir
// ketika pengguna tidak aktif selama lebih dari 120 detik.

// 3. Tantangan
// Menerapkan pemeriksaan hash User-Agent untuk mendeteksi
// perubahan browser dan melakukan logout paksa.

// Dari seluruh praktik tersebut dapat dipahami bahwa session
// digunakan untuk mempertahankan status login pengguna.

// Pengelolaan session yang baik diperlukan agar akses aplikasi
// tetap terkontrol dan keamanan pengguna lebih terjaga.

?>