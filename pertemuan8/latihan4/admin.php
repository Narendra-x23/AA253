<?php
session_start();

require 'cek_session.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== "admin") {
    die("Akses ditolak!");
}

echo "Selamat datang, Admin " . $_SESSION['user'];
?>