<?php
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {

    $user_agent_sekarang = hash('sha256', $_SERVER['HTTP_USER_AGENT']);

    if (
        !isset($_SESSION['user_agent']) ||
        !hash_equals($_SESSION['user_agent'], $user_agent_sekarang)
    ) {
        session_unset();
        session_destroy();

        header("Location: login.php");
        exit();
    }

    if (time() - $_SESSION['last_activity'] > 120) {
        session_unset();
        session_destroy();

        header("Location: login.php?pesan=timeout");
        exit();
    }

    $_SESSION['last_activity'] = time();
}
?>