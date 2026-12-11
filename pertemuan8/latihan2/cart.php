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