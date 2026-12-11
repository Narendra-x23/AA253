<?php

// LATIHAN 5
// AUDIT KEAMANAN

// Tujuan:
// 1. Mengidentifikasi celah keamanan pada program PHP.
// 2. Menjelaskan ancaman dari setiap celah keamanan.
// 3. Memperbaiki kelemahan keamanan pada program.
// 4. Menerapkan password_hash() dan password_verify().
// 5. Mengamankan session dan cookie.
// 6. Mencegah serangan Cross-Site Scripting (XSS).
// 7. Melakukan validasi input pengguna.


// A. PERSIAPAN

// Langkah 1 - Membuat folder latihan

// Membuat folder latihan5 di dalam folder pertemuan8.

// Struktur folder:
// AA253
//   pertemuan8
//     latihan5


// Langkah 2 - Membuat file index.php

// File index.php digunakan sebagai file utama untuk praktik
// audit keamanan dan perbaikan kode.


// Langkah 3 - Menyalin file koneksi.php

// Menyalin file koneksi.php dari folder latihan4
// ke dalam folder latihan5.

// File asli di folder latihan4 tetap dipertahankan.

// Isi file koneksi.php:

// <?php
// $host = "localhost";
// $dbname = "perpustakaan_db";
// $username = "root";
// $password = "";
//
// try {
//     $pdo = new PDO(
//         "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
//         $username,
//         $password
//     );
//
// } catch (PDOException $e) {
//     die("Koneksi gagal: " . $e->getMessage());
// }
// ?>

// Penjelasan:
// Host menggunakan localhost.
// Database menggunakan perpustakaan_db.
// Username database menggunakan root.
// Password database dikosongkan sesuai konfigurasi XAMPP.
// Koneksi database menggunakan PDO.
// Charset menggunakan utf8mb4.
// Jika koneksi gagal, program menampilkan pesan kesalahan.


// B. PEMERIKSAAN DATABASE

// Langkah 4 - Memeriksa database

// Membuka phpMyAdmin.
// Memilih database perpustakaan_db.
// Membuka tabel users.
// Memeriksa struktur tabel melalui menu Structure.

// Struktur tabel users:

// id        : int(11), Primary Key, Auto Increment
// username  : varchar(50)
// nama      : varchar(100)
// email     : varchar(100)
// password  : varchar(255)
// role      : enum('admin', 'editor', 'viewer')

// Penjelasan:
// Tabel users digunakan untuk menyimpan data akun pengguna.
// Kolom password memiliki tipe varchar(255), sehingga dapat
// menampung hasil password_hash().
// Kolom role digunakan untuk menentukan hak akses pengguna.


// Langkah 5 - Memastikan akun admin masih dapat digunakan

// Membuka halaman login Latihan 4.
// Melakukan login menggunakan:
//
// Username : admin
// Password : 123

// Hasil:
// Login berhasil sebagai Admin.

// Penjelasan:
// Akun admin dari Latihan 4 tetap digunakan pada Latihan 5.
// Database dan data akun tidak dibuat ulang.
// Data akun yang sudah ada tetap dipertahankan.


// C. KODE AWAL

// Langkah 6 - Memasukkan kode awal dari dosen

// Kode berikut merupakan kode awal yang digunakan untuk
// praktik audit keamanan.

// Isi awal file index.php:

// <?php
// session_start();
//
// if ($_POST['user'] == "admin" &&
//     $_POST['pass'] == "123") {
//
//     $_SESSION['login'] = true;
//     setcookie('role', 'admin', time() + 86400 * 365);
// }
//
// echo "Halo " . $_GET['nama'];
// ?>

// Penjelasan:
// Kode melakukan pemeriksaan username dan password
// secara langsung di dalam program.
// Jika login berhasil, program menyimpan status login
// ke dalam session dan menyimpan role ke dalam cookie.
// Nama pengguna ditampilkan langsung dari parameter GET.
//
// Kode tersebut masih memiliki beberapa kelemahan keamanan
// yang perlu diperiksa dan diperbaiki.


// D. TUGAS AUDIT KEAMANAN

// Langkah 7 - Mengidentifikasi celah keamanan

// TUGAS 1
// Identifikasi minimal lima celah keamanan pada kode program
// dan jelaskan ancaman yang dapat terjadi.

// Jawaban:

// 1. Kredensial hard-coded dan password plaintext

// Penjelasan:
// Username dan password ditulis langsung di dalam kode PHP.
// Contohnya adalah username admin dan password 123.
// Cara tersebut tidak aman karena kredensial dapat diketahui
// apabila seseorang memperoleh akses ke source code.
//
// Ancaman:
// Informasi login dapat diketahui oleh pihak yang tidak berhak.
// Penyerang dapat menggunakan kredensial tersebut untuk
// mencoba masuk ke aplikasi.
//
// Perbaikan:
// Menyimpan data akun di dalam database.
// Password disimpan menggunakan password_hash().
// Pemeriksaan password dilakukan menggunakan password_verify().


// 2. Tidak menggunakan session_regenerate_id(true)

// Penjelasan:
// Kode awal tidak mengganti session ID setelah pengguna
// berhasil melakukan login.
//
// Ancaman:
// Kondisi tersebut dapat membuka peluang serangan
// Session Fixation.
// Penyerang dapat mencoba memanfaatkan session ID
// yang sudah diketahui sebelumnya.
//
// Perbaikan:
// Menggunakan session_regenerate_id(true) setelah login berhasil.
// Fungsi tersebut menghasilkan session ID baru dan menghapus
// session ID lama.


// 3. Role disimpan di dalam cookie

// Penjelasan:
// Kode awal menggunakan setcookie() untuk menyimpan role admin.
// Cookie disimpan pada sisi browser pengguna dan dapat
// dimanipulasi apabila tidak dilindungi dengan benar.
//
// Ancaman:
// Pengguna dapat mencoba mengubah nilai cookie.
// Apabila aplikasi mempercayai nilai role dari cookie,
// seseorang dapat mencoba memperoleh hak akses yang tidak sesuai.
//
// Perbaikan:
// Menyimpan role pengguna di dalam session menggunakan
// $_SESSION['role'].
// Role diambil dari database setelah proses login berhasil.


// 4. Cookie tidak memiliki atribut keamanan dan masa berlaku
// terlalu lama

// Penjelasan:
// Kode awal membuat cookie role dengan masa berlaku satu tahun.
// Cookie tersebut juga tidak menggunakan atribut HttpOnly
// dan Secure.
//
// Ancaman:
// Cookie yang tidak memiliki perlindungan memadai dapat
// meningkatkan risiko pencurian atau penyalahgunaan cookie.
// Masa berlaku yang terlalu lama juga memperpanjang waktu
// cookie dapat digunakan.
//
// Perbaikan:
// Menggunakan atribut HttpOnly untuk mencegah JavaScript
// membaca cookie session.
// Menggunakan atribut Secure agar cookie hanya dikirim
// melalui koneksi HTTPS.
// Menggunakan masa berlaku yang sesuai kebutuhan.
// Menggunakan SameSite untuk membantu membatasi pengiriman
// cookie lintas situs.


// 5. Cross-Site Scripting (XSS)

// Penjelasan:
// Kode awal menampilkan nilai $_GET['nama'] secara langsung
// menggunakan echo tanpa melakukan pengamanan.
//
// Ancaman:
// Penyerang dapat memasukkan kode HTML atau JavaScript
// melalui parameter URL.
// Jika browser menjalankan kode tersebut, serangan XSS
// dapat terjadi.
//
// Perbaikan:
// Menggunakan htmlspecialchars() untuk mengamankan output.
// Parameter ENT_QUOTES digunakan untuk mengubah karakter
// tanda petik tunggal dan ganda.
// Charset menggunakan UTF-8.


// 6. Tidak ada pemeriksaan dan validasi input POST

// Penjelasan:
// Kode awal langsung menggunakan $_POST['user'] dan
// $_POST['pass'] tanpa memeriksa apakah data tersebut tersedia.
//
// Ancaman:
// Program dapat menghasilkan peringatan ketika data POST
// tidak tersedia.
// Input kosong atau tidak sesuai dapat diproses tanpa
// pemeriksaan yang memadai.
//
// Perbaikan:
// Menggunakan operator ?? untuk memberikan nilai awal
// apabila input tidak tersedia.
// Menggunakan trim() untuk menghapus spasi di awal dan akhir
// username.
// Melakukan pemeriksaan agar username dan password tidak kosong.


// Kesimpulan Tugas 1:
//
// Enam celah keamanan berhasil diidentifikasi.
// Setiap celah memiliki ancaman yang berbeda dan perlu
// diperbaiki agar aplikasi lebih aman.


// E. PERBAIKAN KODE PROGRAM

// Langkah 8 - Menghubungkan database

// File index.php menggunakan file koneksi.php.
// Koneksi dilakukan menggunakan PDO.
// Database yang digunakan adalah perpustakaan_db.
// Tabel pengguna yang digunakan adalah users.


// Langkah 9 - Memperbaiki kredensial dan password

// Program tidak lagi menggunakan username dan password
// yang ditulis langsung di dalam kode.
// Data akun diambil dari tabel users.
//
// Pemeriksaan password menggunakan password_verify().


// Langkah 10 - Memperbaiki session ID

// Setelah login berhasil, program menjalankan:
//
// session_regenerate_id(true);
//
// Tujuan:
// Mengganti session ID setelah login berhasil.
// Mengurangi risiko Session Fixation.


// Langkah 11 - Memperbaiki penyimpanan role

// Role tidak lagi disimpan menggunakan cookie role.
// Role diambil dari database dan disimpan ke dalam session.
//
// $_SESSION['login'] = true;
// $_SESSION['user'] = $user['username'];
// $_SESSION['role'] = $user['role'];


// Langkah 12 - Mengamankan cookie session

// Pengaturan cookie session dilakukan sebelum session_start().
//
// session_set_cookie_params([
//     'lifetime' => 0,
//     'path' => '/',
//     'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
//     'httponly' => true,
//     'samesite' => 'Lax'
// ]);
//
// Penjelasan:
// lifetime bernilai 0 berarti cookie berlaku selama sesi browser.
// path menggunakan / agar cookie berlaku pada seluruh path situs.
// secure bernilai true jika aplikasi menggunakan HTTPS.
// httponly bernilai true agar JavaScript tidak dapat membaca
// cookie session.
// samesite menggunakan Lax untuk membantu membatasi pengiriman
// cookie lintas situs.
//
// Pada praktik localhost yang menggunakan HTTP:
// HttpOnly aktif.
// Secure tidak aktif.
// SameSite bernilai Lax.
// Expires / Max-Age menampilkan Session.


// Langkah 13 - Mengamankan output nama

// Menggunakan kode:
//
// $nama = htmlspecialchars(
//     $_GET['nama'] ?? '',
//     ENT_QUOTES,
//     "UTF-8"
// );
//
// Penjelasan:
// Input nama dari URL diperiksa menggunakan operator ??.
// Jika parameter nama tidak tersedia, nilainya menjadi string kosong.
// htmlspecialchars() mengubah karakter khusus HTML menjadi
// bentuk yang aman untuk ditampilkan sebagai teks.


// Langkah 14 - Memperbaiki validasi input

// Menggunakan pemeriksaan metode request:
//
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//
//     $username = trim($_POST['user'] ?? '');
//     $password = $_POST['pass'] ?? '';
//
//     if ($username === '' || $password === '') {
//         $pesan = "Username dan password harus diisi!";
//     }
// }
//
// Penjelasan:
// Program hanya memproses login ketika menerima metode POST.
// Operator ?? digunakan untuk menghindari akses input
// yang belum tersedia.
// Program menolak proses login apabila username atau
// password kosong.


// F. KODE LENGKAP AKHIR INDEX.PHP

// Langkah 15 - Mengganti seluruh isi index.php

// Setelah melakukan perbaikan, seluruh kode index.php
// diganti dengan kode lengkap berikut.
//
// Kode akhir index.php:
//
// <?php
// session_set_cookie_params([
//     'lifetime' => 0,
//     'path' => '/',
//     'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
//     'httponly' => true,
//     'samesite' => 'Lax'
// ]);
//
// session_start();
//
// require 'koneksi.php';
//
// $pesan = '';
//
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//
//     $username = trim($_POST['user'] ?? '');
//     $password = $_POST['pass'] ?? '';
//
//     if ($username === '' || $password === '') {
//         $pesan = "Username dan password harus diisi!";
//     } else {
//
//         $stmt = $pdo->prepare(
//             "SELECT * FROM users WHERE username = ?"
//         );
//
//         $stmt->execute([$username]);
//         $user = $stmt->fetch(PDO::FETCH_ASSOC);
//
//         if ($user && password_verify($password, $user['password'])) {
//
//             session_regenerate_id(true);
//
//             $_SESSION['login'] = true;
//             $_SESSION['user'] = $user['username'];
//             $_SESSION['role'] = $user['role'];
//
//             $pesan = "Login berhasil!";
//         } else {
//             $pesan = "Login gagal!";
//         }
//     }
// }
//
// $nama = htmlspecialchars(
//     $_GET['nama'] ?? '',
//     ENT_QUOTES,
//     "UTF-8"
// );
// ?>
//
// <!DOCTYPE html>
// <html>
// <head>
//     <title>Latihan 5 - Audit Keamanan</title>
// </head>
// <body>
//
//     <h2>Login Latihan 5</h2>
//
//     <?php
//     if ($pesan !== '') {
//         echo "<p>" . htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") . "</p>";
//
//         if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
//             echo "<p>Role: " . htmlspecialchars($_SESSION['role'], ENT_QUOTES, "UTF-8") . "</p>";
//         }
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
//     <?php
//     if ($nama !== '') {
//         echo "<p>Halo " . $nama . "</p>";
//     }
//     ?>
//
// </body>
// </html>


// G. PENGUJIAN PROGRAM

// Langkah 16 - Membuka halaman Latihan 5

// Membuka browser dan menjalankan XAMPP.
// Memastikan Apache dan MySQL dalam keadaan aktif.
//
// Alamat yang digunakan:
//
// http://localhost/AA253/pertemuan8/latihan5/index.php
//
// Pada awalnya halaman hanya menampilkan hasil PHP karena
// form login belum dimasukkan.
// Setelah itu, index.php diperbaiki dengan menambahkan
// struktur HTML dan form login.
//
// Hasil:
// Form username dan password berhasil ditampilkan.


// Langkah 17 - Menguji parameter nama

// Membuka alamat:
//
// http://localhost/AA253/pertemuan8/latihan5/index.php?nama=Narendra
//
// Hasil:
// Halo Narendra
//
// Penjelasan:
// Parameter nama berhasil ditampilkan pada halaman.


// Langkah 18 - Menguji login admin

// Mengisi form login menggunakan:
//
// Username : admin
// Password : 123
//
// Menekan tombol Login.
//
// Hasil:
// Login berhasil!
//
// Penjelasan:
// Data admin berhasil ditemukan di database.
// Password berhasil diperiksa menggunakan password_verify().
// Session login berhasil dibuat.


// Langkah 19 - Menguji penyimpanan role

// Setelah login berhasil, program menampilkan role pengguna.
//
// Kode yang digunakan:
//
// echo "<p>Role: " . htmlspecialchars($_SESSION['role'], ENT_QUOTES, "UTF-8") . "</p>";
//
// Hasil:
// Login berhasil!
// Role: admin
//
// Penjelasan:
// Role admin berhasil diambil dari database dan disimpan
// ke dalam session.


// Langkah 20 - Memeriksa cookie

// Membuka Developer Tools menggunakan F12.
// Memilih Application.
// Membuka Storage.
// Memilih Cookies.
// Memilih localhost.
//
// Hasil pemeriksaan:
// Cookie consent masih ada.
// Cookie nama_pengunjung masih ada.
// Cookie PHPSESSID masih ada.
// Cookie role tidak ditemukan.
//
// Penjelasan:
// Cookie role tidak lagi dibuat oleh program Latihan 5.
// Role disimpan di dalam session.
// PHPSESSID tetap digunakan untuk mengelola session PHP.


// Langkah 21 - Menguji perlindungan XSS

// Membuka alamat berikut:
//
// http://localhost/AA253/pertemuan8/latihan5/index.php?nama=%3Cscript%3Ealert('Narendra')%3C/script%3E
//
// Hasil yang ditampilkan:
//
// Halo <script>alert('Narendra')</script>
//
// Penjelasan:
// Kode JavaScript ditampilkan sebagai teks biasa.
// Tidak muncul pop-up alert.
// Browser tidak menjalankan kode JavaScript tersebut.
// Hal ini menunjukkan bahwa htmlspecialchars()
// berhasil mengamankan output nama dari pengujian XSS.


// Langkah 22 - Menguji validasi input kosong

// Membuka kembali halaman Latihan 5.
// Membiarkan username kosong.
// Membiarkan password kosong.
// Menekan tombol Login.
//
// Hasil:
//
// Username dan password harus diisi!
//
// Penjelasan:
// Sistem berhasil menolak proses login ketika input
// username dan password tidak diisi.


// Langkah 23 - Menguji password yang salah

// Mengisi form menggunakan:
//
// Username : admin
// Password : salah123
//
// Menekan tombol Login.
//
// Hasil:
//
// Login gagal!
//
// Penjelasan:
// Sistem menolak login karena password tidak cocok
// dengan password hash yang tersimpan di database.


// Langkah 24 - Menguji atribut cookie session

// Mengatur cookie session menggunakan session_set_cookie_params().
// Menghapus cookie PHPSESSID lama melalui Developer Tools.
// Melakukan refresh halaman agar PHP membuat cookie session baru.
// Memeriksa kembali atribut cookie PHPSESSID.
//
// Hasil pemeriksaan:
//
// Expires / Max-Age : Session
// HttpOnly          : Dicentang
// Secure            : Tidak dicentang
// SameSite          : Lax
//
// Penjelasan:
// HttpOnly sudah aktif.
// Secure tidak aktif karena praktik dilakukan melalui HTTP localhost.
// SameSite menggunakan Lax.
// Masa berlaku cookie adalah selama sesi browser.


// H. PENGUJIAN PASSWORD HASH

// Langkah 25 - Membuat password hash

// Untuk memahami proses pembuatan password hash,
// dibuat file sementara bernama buat_hash.php.
//
// Isi file buat_hash.php:
//
// <?php
//
// $password = "123";
//
// $hash = password_hash($password, PASSWORD_DEFAULT);
//
// echo "Password asli: " . $password;
// echo "<br><br>";
//
// echo "Password hash: " . $hash;
//
// ?>
//
// File dijalankan melalui alamat:
//
// http://localhost/AA253/pertemuan8/latihan5/buat_hash.php
//
// Hasil hash yang diperoleh:
//
// $2y$10$t9TE210lY4Z1f91RV3wzZub6PboFFtPVNw/J1w01EnXHGYn7B/SYO
//
// Penjelasan:
// password_hash() menghasilkan bentuk hash dari password 123.
// Hasil hash tidak sama dengan password aslinya.
// Algoritma yang digunakan pada hasil tersebut adalah bcrypt.
// Setiap pemanggilan password_hash() dapat menghasilkan
// hash berbeda walaupun password yang digunakan sama.


// Langkah 26 - Menguji password_verify()

// Untuk menguji hash yang dihasilkan, dibuat file sementara
// bernama tes_hash.php.
//
// Isi file tes_hash.php:
//
// <?php
//
// $password = "123";
//
// $hash = '$2y$10$t9TE210lY4Z1f91RV3wzZub6PboFFtPVNw/J1w01EnXHGYn7B/SYO';
//
// if (password_verify($password, $hash)) {
//     echo "Password cocok!";
// } else {
//     echo "Password tidak cocok!";
// }
//
// ?>
//
// File dijalankan melalui alamat:
//
// http://localhost/AA253/pertemuan8/latihan5/tes_hash.php
//
// Hasil:
//
// Password cocok!
//
// Penjelasan:
// password_verify() berhasil memeriksa password 123
// terhadap hash yang telah dibuat sebelumnya.


// Langkah 27 - Memeriksa password di database

// Membuka phpMyAdmin.
// Memilih database perpustakaan_db.
// Membuka tabel users.
// Memilih tab Browse.
// Mencari akun dengan username admin.
// Memeriksa isi kolom password.
//
// Hasil:
// Isi kolom password terlihat dalam bentuk hash.
//
// Penjelasan:
// Password akun admin memang telah tersimpan dalam bentuk hash.
// Akun admin tetap dapat digunakan untuk login menggunakan
// password 123.
// Tidak dilakukan penghapusan atau pembuatan ulang akun admin.


// Langkah 28 - Menghapus file sementara

// Setelah pengujian selesai, file berikut dihapus:
//
// buat_hash.php
// tes_hash.php
//
// Alasan:
// Kedua file hanya digunakan sebagai alat pengujian sementara.
// File tersebut bukan bagian dari file utama yang dikumpulkan.
// Hasil pembelajaran password_hash() dan password_verify()
// tetap dicatat dalam dokumentasi latihan5.php.


// I. STRUKTUR FOLDER AKHIR

// Struktur folder setelah latihan selesai:
//
// AA253
//   pertemuan8
//     latihan5
//       index.php
//       koneksi.php
//       latihan5.php
//
// Keterangan:
// index.php berisi program praktik audit keamanan.
// koneksi.php berisi pengaturan koneksi database.
// latihan5.php berisi dokumentasi langkah dan hasil latihan.


// J. KESIMPULAN

// Berdasarkan praktik Latihan 5, dapat disimpulkan bahwa
// audit keamanan diperlukan untuk mengetahui kelemahan
// yang terdapat pada sebuah aplikasi.
//
// Enam celah keamanan berhasil diidentifikasi, yaitu:
//
// 1. Kredensial hard-coded dan password plaintext.
// 2. Tidak adanya regenerasi session ID setelah login.
// 3. Penyimpanan role di dalam cookie.
// 4. Cookie tidak memiliki atribut keamanan dan masa berlaku
//    terlalu lama.
// 5. Tidak adanya pengamanan output terhadap serangan XSS.
// 6. Tidak adanya pemeriksaan dan validasi input POST.
//
// Perbaikan dilakukan dengan menggunakan:
//
// 1. password_hash() dan password_verify().
// 2. session_regenerate_id(true).
// 3. Penyimpanan role menggunakan session.
// 4. Pengaturan cookie HttpOnly, Secure, SameSite,
//    dan masa berlaku session.
// 5. htmlspecialchars().
// 6. Pemeriksaan metode request, operator ??, trim(),
//    dan validasi input.
//
// Pengujian menunjukkan bahwa login admin berhasil,
// role tersimpan di session, cookie role tidak ditemukan,
// input XSS tidak dijalankan oleh browser, input kosong ditolak,
// password salah ditolak, serta atribut keamanan cookie
// session telah diterapkan.
//
// Dengan demikian, praktik audit keamanan Latihan 5
// telah diselesaikan berdasarkan materi yang dipelajari.
//
// Catatan:
// Praktik ini merupakan pembelajaran dasar keamanan aplikasi.
// Untuk penerapan pada proyek yang lebih besar, pemeriksaan
// keamanan tambahan tetap diperlukan.

?>