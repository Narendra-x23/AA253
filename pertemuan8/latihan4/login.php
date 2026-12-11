<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

    <h2>Login</h2>

    <?php
    if (isset($_GET['pesan']) && $_GET['pesan'] == 'timeout') {
        echo "<p>Sesi Anda berakhir</p>";
    }
    ?>

    <form action="proses_login.php" method="post">
        <input type="text" name="username" placeholder="Username">
        <br><br>

        <input type="password" name="password" placeholder="Password">
        <br><br>

        <button type="submit">Login</button>
    </form>

</body>
</html>