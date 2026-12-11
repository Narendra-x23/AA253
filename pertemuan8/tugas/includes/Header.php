<?php

require_once __DIR__ . '/Helper.php';

$pageTitle = $pageTitle ?? 'Perpustakaan';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> - Perpustakaan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
            color: #222;
        }

        header {
            background: #243447;
            color: white;
            padding: 16px 24px;
        }

        header h1 {
            margin: 0 0 8px;
            font-size: 22px;
        }

        nav {
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
        }

        main {
            max-width: 1050px;
            margin: 24px auto;
            padding: 0 16px;
        }

        .panel {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .pesan {
            padding: 10px 12px;
            border-radius: 5px;
            margin-bottom: 14px;
            background: #e8f4e8;
        }

        .error {
            background: #fdeaea;
        }

        input, button {
            padding: 9px;
            margin: 4px 0;
        }

        input {
            max-width: 100%;
            box-sizing: border-box;
        }

        button, .tombol {
            background: #245b91;
            color: white;
            border: 0;
            padding: 9px 13px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .hapus {
            background: #a83232;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #edf1f5;
        }

        .form-baris {
            display: grid;
            gap: 8px;
            max-width: 420px;
        }
    </style>
</head>

<body>

<header>
    <h1>Perpustakaan</h1>

    <?php if (isset($_SESSION['user_id'])): ?>

        <nav>
            <span>
                Pengguna:
                <?= e($_SESSION['nama'] ?? '') ?>
                (<?= e($_SESSION['role'] ?? '') ?>)
            </span>

            <a href="index.php">Data Buku</a>
            <a href="KebijakanAkses.php">Kebijakan Akses</a>
            <a href="logout.php">Logout</a>
        </nav>

    <?php endif; ?>
</header>

<main>