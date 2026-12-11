<?php

/*
DOKUMENTASI LATIHAN HALAMAN 26
Mata Kuliah: Pengembangan Sistem Backend
Materi: Sistem Pembatasan Akses Berbasis Role

A. TUJUAN LATIHAN

Membuat sistem login dengan pembatasan akses berdasarkan
role pengguna, yaitu Admin, Editor, dan Viewer.

Ketentuan latihan berdasarkan PPT halaman 26:

1. Melanjutkan sistem login dari contoh sebelumnya.
2. Menambahkan tabel users untuk menyimpan username dan password.
3. Menambahkan role pada setiap pengguna.
4. Admin dapat mengakses admin.php.
5. Editor tidak dapat mengakses admin.php, tetapi dapat
   mengakses editor.php.
6. Viewer hanya dapat melihat halaman beranda.php.


B. PERSIAPAN DATABASE

Database yang digunakan:
perpustakaan_db

Tabel yang digunakan:
users

Sebelumnya tabel users sudah tersedia di database
perpustakaan_db.

Struktur tabel kemudian disesuaikan dengan menambahkan
kolom username dan role.

Struktur tabel users setelah penyesuaian:

1. id
2. username
3. nama
4. email
5. password
6. role

Tipe data role menggunakan ENUM dengan pilihan:
- admin
- editor
- viewer

Setelah struktur tabel disesuaikan, dibuat tiga akun
untuk keperluan pengujian.

Akun Admin:
Username: admin
Password: 123
Role: admin

Akun Editor:
Username: editor
Password: 123
Role: editor

Akun Viewer:
Username: viewer
Password: 123
Role: viewer

Password disimpan dalam bentuk hash agar tidak
tersimpan sebagai teks biasa di database.


C. MEMBUAT FOLDER LATIHAN

Membuat folder latihanhal26 di dalam folder pertemuan8.

Di dalam folder tersebut dibuat beberapa file PHP
untuk membangun sistem login dan pembatasan akses.


D. LANGKAH-LANGKAH PRAKTIK

LANGKAH 1. MEMBUAT HALAMAN LOGIN

Membuat file login.php.

File ini digunakan untuk menampilkan formulir login
yang berisi kolom username dan password.

Kode login.php:

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

    <h2>Login</h2>

    <form action="proses_login.php" method="post">
        <input type="text" name="username" placeholder="Username">
        <br><br>

        <input type="password" name="password" placeholder="Password">
        <br><br>

        <button type="submit">Login</button>
    </form>

</body>
</html>


LANGKAH 2. MEMBUAT KONEKSI DATABASE

Membuat file koneksi.php.

File ini digunakan untuk menghubungkan program PHP
dengan database perpustakaan_db menggunakan PDO.

Kode koneksi.php:

<?php
$host = "localhost";
$dbname = "perpustakaan_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>


LANGKAH 3. MEMBUAT PROSES LOGIN

Membuat file proses_login.php.

File ini digunakan untuk memeriksa username dan
password yang dimasukkan pengguna dengan data
yang tersimpan di tabel users.

Jika username dan password sesuai, sistem akan
membuat session dan menyimpan informasi pengguna
serta role yang dimilikinya.

Kode proses_login.php:

<?php
session_start();

require 'koneksi.php';

$stmt = $pdo->prepare(
    "SELECT * FROM users WHERE username = ?"
);

$stmt->execute([$_POST['username']]);
$u = $stmt->fetch(PDO::FETCH_ASSOC);

if ($u && password_verify($_POST['password'], $u['password'])) {
    session_regenerate_id(true);

    $_SESSION['login'] = true;
    $_SESSION['user'] = $u['username'];
    $_SESSION['role'] = $u['role'];

    header("Location: dashboard.php");
    exit();
}

echo "Login gagal";
?>


LANGKAH 4. MEMBUAT DASHBOARD

Membuat file dashboard.php.

File ini digunakan untuk mengarahkan pengguna
ke halaman berdasarkan role yang dimilikinya.

Jika pengguna memiliki role admin, sistem akan
mengarahkan ke admin.php.

Jika pengguna memiliki role editor, sistem akan
mengarahkan ke editor.php.

Jika pengguna memiliki role viewer, sistem akan
mengarahkan ke beranda.php.

Kode dashboard.php:

<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] === "admin") {
    header("Location: admin.php");
    exit();
} elseif ($_SESSION['role'] === "editor") {
    header("Location: editor.php");
    exit();
} elseif ($_SESSION['role'] === "viewer") {
    header("Location: beranda.php");
    exit();
} else {
    echo "Role tidak dikenal";
}
?>


LANGKAH 5. MEMBUAT HALAMAN ADMIN

Membuat file admin.php.

Halaman ini hanya dapat diakses oleh pengguna
yang sudah login dan memiliki role admin.

Jika pengguna bukan admin, sistem akan menampilkan
pesan Akses ditolak!

Kode admin.php:

<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== "admin") {
    die("Akses ditolak!");
}

echo "Selamat datang, Admin " . $_SESSION['user'];
?>


LANGKAH 6. MEMBUAT HALAMAN EDITOR

Membuat file editor.php.

Halaman ini hanya dapat diakses oleh pengguna
yang sudah login dan memiliki role editor.

Jika pengguna bukan editor, sistem akan menampilkan
pesan Akses ditolak!

Kode editor.php:

<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== "editor") {
    die("Akses ditolak!");
}

echo "Selamat datang, Editor " . $_SESSION['user'];
?>


LANGKAH 7. MEMBUAT HALAMAN BERANDA

Membuat file beranda.php.

Halaman ini hanya dapat diakses oleh pengguna
yang sudah login dan memiliki role viewer.

Jika pengguna bukan viewer, sistem akan menampilkan
pesan Akses ditolak!

Kode beranda.php:

<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== "viewer") {
    die("Akses ditolak!");
}

echo "Selamat datang, Viewer " . $_SESSION['user'];
?>


LANGKAH 8. MEMBUAT LOGOUT

Membuat file logout.php.

File ini digunakan untuk mengakhiri session pengguna
dan mengembalikan pengguna ke halaman login.

Kode logout.php:

<?php
session_start();

session_unset();
session_destroy();

header("Location: login.php");
exit();
?>


E. PEMERIKSAAN DAN PERBAIKAN PASSWORD

Pada pengujian awal, login menggunakan username
admin dan password 123 mengalami kegagalan.

Untuk memeriksa penyebabnya, dibuat file sementara
bernama cek_password.php.

File tersebut digunakan untuk memeriksa apakah
password 123 cocok dengan hash yang tersimpan
di database.

Kode cek_password.php:

<?php
require 'koneksi.php';

$stmt = $pdo->prepare(
    "SELECT username, password FROM users WHERE username = ?"
);

$stmt->execute(['admin']);
$u = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$u) {
    die("Akun admin tidak ditemukan.");
}

if (password_verify("123", $u['password'])) {
    echo "Password 123 cocok!";
} else {
    echo "Password 123 tidak cocok!";
}
?>

Hasil pemeriksaan pertama:

Password 123 tidak cocok!

Karena password tidak cocok, selanjutnya dibuat
file sementara bernama perbaiki_password.php.

File ini digunakan untuk membuat hash baru dari
password 123 dan memperbarui password ketiga akun
di database.

Kode perbaiki_password.php:

<?php
require 'koneksi.php';

$password = password_hash("123", PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "UPDATE users SET password = ?
     WHERE username IN ('admin', 'editor', 'viewer')"
);

$stmt->execute([$password]);

echo "Password ketiga akun berhasil diperbarui!";
?>

Setelah file tersebut dijalankan, muncul pesan:

Password ketiga akun berhasil diperbarui!

Dengan demikian, ketiga akun sudah menggunakan
password 123.

Setelah proses pemeriksaan dan perbaikan selesai,
file cek_password.php dan perbaiki_password.php
dihapus karena hanya digunakan untuk keperluan
sementara.

Password ketiga akun tetap tersimpan di database
meskipun kedua file tersebut sudah dihapus.


F. MENJALANKAN PROGRAM

Setelah seluruh file PHP selesai dibuat, program
dijalankan menggunakan XAMPP.

Langkah-langkah menjalankan program:

1. Membuka aplikasi XAMPP.
2. Mengaktifkan Apache.
3. Mengaktifkan MySQL.
4. Membuka browser Google Chrome.
5. Membuka halaman login melalui alamat:

http://localhost/AA253/pertemuan8/latihanhal26/login.php

6. Memasukkan username dan password sesuai akun
   yang ingin diuji.
7. Menekan tombol Login.
8. Memeriksa halaman yang ditampilkan berdasarkan role.


G. HASIL PENGUJIAN

PENGUJIAN AKUN ADMIN

Username: admin
Password: 123

Setelah menekan tombol Login, sistem berhasil
mengarahkan pengguna ke halaman admin.php.

Output yang muncul:

Selamat datang, Admin admin

Kemudian dilakukan pengujian dengan membuka
halaman editor.php secara langsung.

Output yang muncul:

Akses ditolak!

Hasil pengujian:
- admin.php berhasil diakses.
- editor.php ditolak.


PENGUJIAN AKUN EDITOR

Sebelum berganti akun, dilakukan logout melalui
file logout.php.

Setelah kembali ke halaman login, dimasukkan:

Username: editor
Password: 123

Setelah menekan tombol Login, sistem berhasil
mengarahkan pengguna ke halaman editor.php.

Output yang muncul:

Selamat datang, Editor editor

Kemudian dilakukan pengujian dengan membuka
halaman admin.php secara langsung.

Output yang muncul:

Akses ditolak!

Halaman editor.php juga berhasil dibuka kembali.

Hasil pengujian:
- editor.php berhasil diakses.
- admin.php ditolak.


PENGUJIAN AKUN VIEWER

Sebelum berganti akun, dilakukan logout melalui
file logout.php.

Setelah kembali ke halaman login, dimasukkan:

Username: viewer
Password: 123

Setelah menekan tombol Login, sistem berhasil
mengarahkan pengguna ke halaman beranda.php.

Output yang muncul:

Selamat datang, Viewer viewer

Kemudian dilakukan pengujian dengan membuka
halaman admin.php dan editor.php secara langsung.

Output pada halaman admin.php:

Akses ditolak!

Output pada halaman editor.php:

Akses ditolak!

Hasil pengujian:
- beranda.php berhasil diakses.
- admin.php ditolak.
- editor.php ditolak.


H. KESIMPULAN

Berdasarkan praktik yang telah dilakukan, sistem
login dan pembatasan akses berbasis role berhasil
dibuat dan diuji menggunakan tiga akun pengguna,
yaitu Admin, Editor, dan Viewer.

Setiap pengguna berhasil diarahkan ke halaman
yang sesuai dengan role masing-masing.

Admin berhasil mengakses admin.php, Editor berhasil
mengakses editor.php, dan Viewer berhasil mengakses
beranda.php.

Ketika pengguna mencoba membuka halaman yang bukan
hak aksesnya, sistem berhasil menampilkan pesan
Akses ditolak!

Dengan demikian, sistem pembatasan akses berbasis
role berhasil berjalan sesuai dengan ketentuan
latihan pada PPT halaman 26.

*/
?>