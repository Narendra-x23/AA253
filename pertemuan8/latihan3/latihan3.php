<?php

// LATIHAN 3 - OPERASI COOKIE

// 1. TUJUAN LATIHAN
//
// Latihan ini bertujuan untuk memahami penggunaan Cookie
// pada PHP.
//
// Cookie digunakan untuk menyimpan informasi kecil pada
// browser pengguna sehingga informasi tersebut tetap
// tersedia ketika halaman dibuka kembali.
//
// Pada latihan ini terdapat tiga bagian:
// 1. Dasar - Pilihan Tema
// 2. Menengah - Sapaan Pengunjung
// 3. Tantangan - Banner Persetujuan Cookie


// 2. PERSIAPAN FOLDER DAN FILE
//
// Membuat folder latihan3 di dalam folder pertemuan8.
//
// Struktur folder:
//
// AA253
// └── pertemuan8
//     └── latihan3
//         ├── pilih_tema.php
//         ├── halaman.php
//         ├── sapaan.php
//         ├── persetujuan.php
//         └── latihan3.php
//
// File PHP digunakan untuk menjalankan praktik.
// File latihan3.php digunakan sebagai dokumentasi
// langkah-langkah dan kode program yang telah dibuat.


// 3. DASAR - PILIHAN TEMA
//
// Tujuan:
// Membuat pilihan tema terang dan gelap menggunakan
// Cookie.
//
// Cookie akan menyimpan pilihan tema selama 30 hari.
//
// LANGKAH 1:
// Membuat file bernama pilih_tema.php.
//
// Kode program pilih_tema.php:
//
// <?php
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $tema = $_POST['tema'] ?? '';
//
//     if ($tema === 'terang' || $tema === 'gelap') {
//         setcookie('tema', $tema, time() + (30 * 24 * 60 * 60), '/');
//
//         header("Location: halaman.php");
//         exit();
//     }
// }
// ?>
//
// <!DOCTYPE html>
// <html>
// <head>
//     <title>Pilih Tema</title>
// </head>
// <body>
//
//     <h2>Pilih Tema</h2>
//
//     <form method="post">
//         <label>
//             <input type="radio" name="tema" value="terang" required>
//             Tema Terang
//         </label>
//
//         <br><br>
//
//         <label>
//             <input type="radio" name="tema" value="gelap">
//             Tema Gelap
//         </label>
//
//         <br><br>
//
//         <button type="submit">Simpan Tema</button>
//     </form>
//
// </body>
// </html>
//
// PENJELASAN:
// 1. Program memeriksa apakah form dikirim menggunakan POST.
// 2. Pilihan tema diambil dari input bernama tema.
// 3. Jika pengguna memilih terang atau gelap, program
//    menyimpan pilihan tersebut ke dalam Cookie.
// 4. Cookie disimpan selama 30 hari.
// 5. Setelah disimpan, pengguna diarahkan ke halaman.php.
//
// LANGKAH 2:
// Membuat file bernama halaman.php.
//
// Kode program halaman.php:
//
// <?php
// $tema = $_COOKIE['tema'] ?? 'terang';
//
// if ($tema === 'gelap') {
//     $warnaLatar = '#222222';
//     $warnaTeks = '#ffffff';
// } else {
//     $warnaLatar = '#ffffff';
//     $warnaTeks = '#000000';
// }
//
// if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset'])) {
//     setcookie('tema', '', time() - 3600, '/');
//
//     header("Location: pilih_tema.php");
//     exit();
// }
// ?>
//
// <!DOCTYPE html>
// <html>
// <head>
//     <title>Halaman Tema</title>
// </head>
// <body style="background-color: <?php echo $warnaLatar; ?>; color: <?php echo $warnaTeks; ?>;">
//
//     <h2>Halaman dengan Pilihan Tema</h2>
//
//     <p>Tema yang sedang digunakan: <?php echo htmlspecialchars($tema); ?></p>
//
//     <form method="post">
//         <button type="submit" name="reset">Reset Tema</button>
//     </form>
//
//     <br>
//
//     <a href="pilih_tema.php" style="color: <?php echo $warnaTeks; ?>;">
//         Pilih Tema Kembali
//     </a>
//
// </body>
// </html>
//
// PENJELASAN:
// 1. Program membaca pilihan tema dari Cookie.
// 2. Jika Cookie belum tersedia, tema yang digunakan
//    secara default adalah terang.
// 3. Jika tema gelap dipilih, warna latar menjadi gelap
//    dan warna teks menjadi putih.
// 4. Jika tema terang dipilih, warna latar menjadi putih
//    dan warna teks menjadi hitam.
// 5. Tombol Reset Tema digunakan untuk menghapus Cookie.
// 6. Setelah Cookie dihapus, pengguna diarahkan kembali
//    ke halaman pilih_tema.php.
//
// LANGKAH 3 - PENGUJIAN:
// 1. Membuka pilih_tema.php melalui browser.
// 2. Memilih Tema Terang, kemudian menekan Simpan Tema.
// 3. Memastikan halaman menampilkan latar putih.
// 4. Memastikan tulisan tema yang digunakan adalah terang.
// 5. Kembali memilih Tema Gelap.
// 6. Memastikan halaman menampilkan latar gelap dengan
//    tulisan berwarna putih.
// 7. Menekan tombol Reset Tema.
// 8. Memastikan Cookie dihapus dan halaman kembali
//    menggunakan tema terang.
//
// HASIL PENGAMATAN:
// 1. Tema Terang berhasil ditampilkan.
// 2. Tema Gelap berhasil ditampilkan.
// 3. Tombol Reset Tema berhasil menghapus Cookie.
// 4. Setelah Cookie dihapus, tampilan kembali ke tema terang.
//
// KESIMPULAN BAGIAN DASAR:
// Cookie berhasil digunakan untuk menyimpan pilihan tema
// pengguna selama 30 hari. Pengguna juga dapat menghapus
// pilihan tema melalui tombol Reset Tema.


// 4. MENENGAH - SAPAAN PENGUNJUNG
//
// Tujuan:
// Menyimpan nama pengunjung menggunakan Cookie.
//
// Ketika pengunjung membuka halaman kembali, program
// menampilkan sapaan berdasarkan nama yang tersimpan.
//
// LANGKAH 1:
// Membuat file bernama sapaan.php.
//
// Kode program sapaan.php:
//
// <?php
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $nama = trim($_POST['nama'] ?? '');
//
//     if ($nama !== '') {
//         setcookie('nama_pengunjung', $nama, time() + (30 * 24 * 60 * 60), '/');
//
//         header("Location: sapaan.php");
//         exit();
//     }
// }
//
// $namaPengunjung = $_COOKIE['nama_pengunjung'] ?? '';
// ?>
//
// <!DOCTYPE html>
// <html>
// <head>
//     <title>Sapaan Pengunjung</title>
// </head>
// <body>
//
//     <h2>Sapaan Pengunjung</h2>
//
//     <?php if ($namaPengunjung !== ''): ?>
//
//         <p>
//             Selamat datang kembali,
//             <?php echo htmlspecialchars($namaPengunjung, ENT_QUOTES, 'UTF-8'); ?>
//         </p>
//
//     <?php else: ?>
//
//         <form method="post">
//             <label>Masukkan nama:</label>
//             <input type="text" name="nama" required>
//
//             <button type="submit">Simpan Nama</button>
//         </form>
//
//     <?php endif; ?>
//
// </body>
// </html>
//
// PENJELASAN:
// 1. Program memeriksa apakah form telah dikirim.
// 2. Nama pengunjung diambil dari input bernama nama.
// 3. Fungsi trim() digunakan untuk menghapus spasi
//    berlebih di awal dan akhir nama.
// 4. Jika nama tidak kosong, program menyimpannya
//    ke dalam Cookie.
// 5. Cookie nama pengunjung disimpan selama 30 hari.
// 6. Setelah nama disimpan, halaman dimuat kembali.
// 7. Program membaca nama dari Cookie.
// 8. Jika nama tersedia, halaman menampilkan sapaan
//    "Selamat datang kembali" diikuti nama pengunjung.
// 9. Fungsi htmlspecialchars() digunakan untuk
//    mengamankan tampilan nama agar karakter HTML
//    khusus tidak dijalankan sebagai kode HTML.
//
// CATATAN:
// Durasi Cookie 30 hari pada bagian ini merupakan
// pilihan implementasi yang digunakan dalam praktik.
// Instruksi PPT berfokus pada penyimpanan nama pengunjung
// dan penggunaan htmlspecialchars().
//
// LANGKAH 2 - PENGUJIAN:
// 1. Membuka file sapaan.php melalui browser.
// 2. Memasukkan nama pengunjung:
//    Agung Surya Narendra
// 3. Menekan tombol Simpan Nama.
// 4. Memastikan halaman menampilkan:
//    "Selamat datang kembali, Agung Surya Narendra"
// 5. Menutup tab browser.
// 6. Membuka kembali halaman sapaan.php melalui tab baru.
// 7. Memastikan nama pengunjung tetap ditampilkan.
//
// HASIL PENGAMATAN:
// 1. Nama Agung Surya Narendra berhasil disimpan.
// 2. Halaman menampilkan sapaan dengan nama yang benar.
// 3. Setelah tab ditutup dan halaman dibuka kembali,
//    nama tetap tersimpan dan ditampilkan.
//
// KESIMPULAN BAGIAN MENENGAH:
// Cookie berhasil digunakan untuk menyimpan nama pengunjung.
// Nama tetap tersedia ketika halaman dibuka kembali,
// meskipun tab browser sebelumnya sudah ditutup.


// 5. TANTANGAN - BANNER PERSETUJUAN COOKIE
//
// Tujuan:
// Membuat banner persetujuan penggunaan Cookie.
//
// Banner akan ditampilkan jika Cookie consent belum ada.
// Setelah pengguna menekan tombol Setuju, program akan
// menyimpan Cookie consent selama 1 tahun.
//
// LANGKAH 1:
// Membuat file bernama persetujuan.php.
//
// Kode program persetujuan.php:
//
// <?php
// if (isset($_POST['setuju'])) {
//     setcookie('consent', 'yes', time() + (365 * 24 * 60 * 60), '/');
//
//     header("Location: persetujuan.php");
//     exit();
// }
//
// $consent = $_COOKIE['consent'] ?? '';
// ?>
//
// <!DOCTYPE html>
// <html>
// <head>
//     <title>Persetujuan Cookie</title>
// </head>
// <body>
//
//     <h2>Halaman Persetujuan Cookie</h2>
//
//     <?php if ($consent !== 'yes'): ?>
//
//         <div style="background-color: #eeeeee; padding: 15px;">
//             <p>Website ini menggunakan cookie. Apakah Anda setuju?</p>
//
//             <form method="post">
//                 <button type="submit" name="setuju">Setuju</button>
//             </form>
//         </div>
//
//     <?php else: ?>
//
//         <p>Terima kasih, Anda telah menyetujui penggunaan cookie.</p>
//
//     <?php endif; ?>
//
// </body>
// </html>
//
// PENJELASAN:
// 1. Program memeriksa apakah tombol Setuju telah diklik.
// 2. Jika tombol diklik, program menyimpan Cookie
//    dengan nama consent dan nilai yes.
// 3. Cookie disimpan selama 1 tahun.
// 4. Setelah Cookie disimpan, halaman dimuat kembali.
// 5. Program memeriksa apakah Cookie consent sudah ada.
// 6. Jika Cookie belum tersedia, banner persetujuan
//    dan tombol Setuju akan ditampilkan.
// 7. Jika Cookie sudah bernilai yes, banner tidak
//    ditampilkan dan halaman menampilkan pesan terima kasih.
//
// LANGKAH 2 - PENGUJIAN:
// 1. Membuka file persetujuan.php melalui browser.
// 2. Memastikan banner menampilkan pesan:
//    "Website ini menggunakan cookie. Apakah Anda setuju?"
// 3. Memastikan tombol Setuju tersedia.
// 4. Menekan tombol Setuju.
// 5. Memastikan banner menghilang.
// 6. Memastikan muncul pesan:
//    "Terima kasih, Anda telah menyetujui penggunaan cookie."
// 7. Menutup tab browser.
// 8. Membuka kembali halaman persetujuan.php melalui tab baru.
// 9. Memastikan pesan terima kasih tetap muncul dan banner
//    tidak ditampilkan kembali.
//
// HASIL PENGAMATAN:
// 1. Banner persetujuan berhasil ditampilkan sebelum
//    pengguna menyetujui penggunaan Cookie.
// 2. Tombol Setuju berhasil menyimpan persetujuan.
// 3. Setelah disetujui, banner menghilang.
// 4. Pesan terima kasih tetap muncul setelah halaman dibuka
//    kembali melalui tab browser yang baru.
// 5. Judul "Halaman Persetujuan Cookie" tetap ditampilkan
//    karena merupakan bagian dari halaman.
//
// KESIMPULAN BAGIAN TANTANGAN:
// Cookie berhasil digunakan untuk menyimpan status
// persetujuan pengguna selama 1 tahun. Setelah pengguna
// menyetujui penggunaan Cookie, banner tidak ditampilkan
// kembali selama Cookie persetujuan masih tersedia.


// 6. KESIMPULAN KESELURUHAN
//
// Berdasarkan praktik Latihan 3 - Operasi Cookie,
// dapat disimpulkan bahwa Cookie dapat digunakan untuk
// menyimpan informasi pengguna pada browser.
//
// Tiga praktik yang telah berhasil dilakukan:
//
// 1. Dasar - Pilihan Tema
//    Cookie digunakan untuk menyimpan pilihan tema terang
//    atau gelap selama 30 hari. Pilihan dapat dihapus
//    menggunakan tombol Reset Tema.
//
// 2. Menengah - Sapaan Pengunjung
//    Cookie digunakan untuk menyimpan nama pengunjung.
//    Nama tetap ditampilkan ketika halaman dibuka kembali.
//
// 3. Tantangan - Banner Persetujuan Cookie
//    Cookie digunakan untuk menyimpan status persetujuan
//    pengguna selama 1 tahun. Banner tidak muncul kembali
//    setelah pengguna menekan tombol Setuju.
//
// Dengan latihan ini, penggunaan Cookie pada PHP dapat
// dipahami melalui penyimpanan pilihan tema, nama
// pengunjung, dan status persetujuan pengguna.
//
// Latihan 3 - Operasi Cookie selesai.

?>