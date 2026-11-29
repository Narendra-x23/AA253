<?php
require_once 'User.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $user = new User();

    $data = $user->readAll();

    echo "Data berhasil ditampilkan";
} catch (mysqli_sql_exception $e) {
    echo "Terjadi kesalahan pada database.";

    error_log($e->getMessage(), 3, __DIR__ . "/error.log");
}
?>