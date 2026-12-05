<?php
require_once __DIR__ . '/crypto.php';

$host     = "localhost";
$user     = "root";
$password = "";
$database = "db_simbar";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal, silakan coba lagi: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");
