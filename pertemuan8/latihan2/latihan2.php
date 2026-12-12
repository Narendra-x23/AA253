<?php

// LATIHAN 2 - SESSION DASAR


// 1. BAGIAN DASAR - COUNTER KUNJUNGAN

// Langkah 1: Membuat file counter.php di dalam folder latihan2.

// Langkah 2: Memasukkan kode berikut ke dalam counter.php.

/*
<?php
session_start();

if (!isset($_SESSION["kunjungan"])) {
    $_SESSION["kunjungan"] = 0;
}

if (isset($_POST["reset"])) {
    $_SESSION["kunjungan"] = 0;
} else {
    $_SESSION["kunjungan"]++;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Counter Kunjungan</title>
</head>
<body>

    <h1>Counter Kunjungan</h1>

    <p>Jumlah Kunjungan: <?php echo $_SESSION["kunjungan"]; ?></p>

    <form method="post">
        <button type="submit" name="reset">Reset</button>
    </form>

</body>
</html>
*/

// Langkah 3: Menyimpan file dan membuka counter.php
// melalui browser menggunakan localhost.

// Langkah 4: Mengamati jumlah kunjungan dan mencoba tombol Reset.

// Hasil:
// Jumlah kunjungan berhasil ditampilkan.
// Tombol Reset berhasil ditampilkan dan digunakan.


// 2. BAGIAN MENENGAH - KERANJANG BELANJA

// Langkah 1: Membuat file cart.php di dalam folder latihan2.

// Langkah 2: Memasukkan kode berikut ke dalam cart.php.

/*
<?php
session_start();

// Data produk
$produk = [
    1 => [
        "nama" => "Buku PHP",
        "harga" => 50000
    ],
    2 => [
        "nama" => "Buku Java",
        "harga" => 60000
    ],
    3 => [
        "nama" => "Buku MySQL",
        "harga" => 45000
    ]
];

// Membuat keranjang jika belum ada
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

// Menambahkan produk ke keranjang
if (isset($_POST["tambah"])) {
    $id = $_POST["id"];
    $jumlah = (int) $_POST["jumlah"];

    if (isset($produk[$id]) && $jumlah > 0) {
        if (isset($_SESSION["cart"][$id])) {
            $_SESSION["cart"][$id] += $jumlah;
        } else {
            $_SESSION["cart"][$id] = $jumlah;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
</head>
<body>

    <h1>Daftar Produk</h1>

    <?php foreach ($produk as $id => $item) { ?>
        <p>
            <?php echo $item["nama"]; ?> -
            Rp<?php echo number_format($item["harga"]); ?>
        </p>

        <form method="post">
            <input type="hidden" name="id"
                   value="<?php echo $id; ?>">

            <input type="number" name="jumlah"
                   value="1" min="1">

            <button type="submit" name="tambah">
                Tambah ke Keranjang
            </button>
        </form>
    <?php } ?>

    <hr>

    <h2>Keranjang Belanja</h2>

    <?php
    $total = 0;

    foreach ($_SESSION["cart"] as $id => $jumlah) {
        $nama = $produk[$id]["nama"];
        $harga = $produk[$id]["harga"];
        $subtotal = $harga * $jumlah;

        $total += $subtotal;

        echo "<p>";
        echo $nama . " | Jumlah: " . $jumlah;
        echo " | Subtotal: Rp" . number_format($subtotal);
        echo "</p>";
    }
    ?>

    <h3>Total Belanja: Rp<?php echo number_format($total); ?></h3>

</body>
</html>
*/

// Langkah 3: Menyimpan file dan membuka cart.php
// melalui browser menggunakan localhost.

// Langkah 4: Mencoba menambahkan produk ke keranjang.

// Langkah 5: Menguji penambahan jumlah produk yang sama.

// Hasil:
// Buku PHP berhasil ditambahkan sebanyak 2.
// Buku Java berhasil ditambahkan sebanyak 1.
// Subtotal Buku PHP menjadi Rp100.000.
// Total belanja menjadi Rp160.000.


// 3. BAGIAN TANTANGAN - FLASH MESSAGE

// Langkah 1: Membuat file flash.php di dalam folder latihan2.

// Langkah 2: Memasukkan kode berikut ke dalam flash.php.

/*
<?php
session_start();

// Simulasi login gagal
if (isset($_POST["login"])) {
    $_SESSION["flash"] = "Login gagal! Username atau password salah.";

    header("Location: flash.php");
    exit;
}

// Mengambil pesan flash
$pesan = $_SESSION["flash"] ?? null;

// Menghapus pesan setelah diambil
unset($_SESSION["flash"]);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Flash Message</title>
</head>
<body>

    <h1>Login</h1>

    <?php if ($pesan) { ?>
        <p><?php echo $pesan; ?></p>
    <?php } ?>

    <form method="post">
        <button type="submit" name="login">
            Login
        </button>
    </form>

</body>
</html>
*/

// Langkah 3: Menyimpan file dan membuka flash.php
// melalui browser menggunakan localhost.

// Langkah 4: Menekan tombol Login untuk menampilkan
// pesan gagal login.

// Langkah 5: Melakukan refresh halaman untuk menguji
// apakah pesan menghilang.

// Hasil:
// Pesan gagal login berhasil ditampilkan.
// Pesan menghilang setelah halaman di-refresh.


// KESIMPULAN:
// Latihan 2 berhasil diselesaikan.
// Memahami penggunaan session untuk menghitung kunjungan,
// menyimpan keranjang belanja, dan menampilkan Flash Message.

?>