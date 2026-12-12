<?php
require_once __DIR__ . '/auth.php';
requireLogin();

require_once __DIR__ . '/includes/Header.php';
?>

<h2>Kebijakan Hak Akses</h2>

<p>Berikut adalah pembagian hak akses pengguna dalam aplikasi perpustakaan:</p>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Hak Akses</th>
            <th>Admin</th>
            <th>Editor</th>
            <th>Viewer</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Melihat data buku</td>
            <td>Ya</td>
            <td>Ya</td>
            <td>Ya</td>
        </tr>
        <tr>
            <td>Mencari data buku</td>
            <td>Ya</td>
            <td>Ya</td>
            <td>Ya</td>
        </tr>
        <tr>
            <td>Menambah data buku</td>
            <td>Ya</td>
            <td>Ya</td>
            <td>Tidak</td>
        </tr>
        <tr>
            <td>Mengedit data buku</td>
            <td>Ya</td>
            <td>Ya</td>
            <td>Tidak</td>
        </tr>
        <tr>
            <td>Menghapus data buku</td>
            <td>Ya</td>
            <td>Tidak</td>
            <td>Tidak</td>
        </tr>
    </tbody>
</table>

</main>
</body>
</html>