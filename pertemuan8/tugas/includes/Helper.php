<?php

// Mengamankan teks sebelum ditampilkan ke halaman HTML.
function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

// Mengarahkan pengguna ke halaman lain.
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

// Menyimpan pesan sementara dalam session.
function setFlash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

// Mengambil pesan sementara dari session.
function getFlash(string $key): ?string
{
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }

    $message = $_SESSION['flash'][$key];

    unset($_SESSION['flash'][$key]);

    return $message;
}