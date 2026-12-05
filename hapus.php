<?php
include "auth.php";
include "koneksi.php";

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "DELETE FROM barang WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
$hapus = mysqli_stmt_execute($stmt);

$pesan = $hapus ? 'Data berhasil dihapus' : 'Data gagal dihapus';
echo "<script>alert('$pesan'); window.location='dashboard.php';</script>";
