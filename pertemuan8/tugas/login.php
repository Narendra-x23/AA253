<?php
require_once __DIR__ . '/auth.php';

if (isset($_SESSION['user_id'])) {
    redirect('index.php');
}

require_once __DIR__ . '/class/Autentikasi.php';

$autentikasi = new Autentikasi();
$error = '';
$pesanTimeout = getFlash('timeout');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password harus diisi.';
    } else {
        try {
            if ($autentikasi->login($username, $password)) {
                redirect('index.php');
            }

            $error = 'Username atau password salah.';
        } catch (Throwable $e) {
            error_log('Login gagal: ' . $e->getMessage());
            $error = 'Terjadi kesalahan. Silakan coba kembali.';
        }
    }
}

require_once __DIR__ . '/includes/Header.php';
?>

<h2>Login Aplikasi Perpustakaan</h2>

<?php if ($pesanTimeout): ?>
    <p><?= e($pesanTimeout) ?></p>
<?php endif; ?>

<?php if ($error !== ''): ?>
    <p><?= e($error) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Username</label><br>
    <input type="text" name="username" required>
    <br><br>

    <label>Password</label><br>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">Login</button>
</form>

</main>
</body>
</html>