<?php
// Dipanggil di halaman yang wajib login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}
