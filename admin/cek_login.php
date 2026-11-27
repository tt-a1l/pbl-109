<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin'])) {
    // path absolut terhadap folder aplikasi agar benar dari /pages maupun /admin
    $dasar = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/\\');
    header("Location: $dasar/admin/login.php");
    exit;
}
