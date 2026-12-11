<?php
session_start();

require 'cek_session.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== "editor") {
    die("Akses ditolak!");
}

echo "Selamat datang, Editor " . $_SESSION['user'];
?>