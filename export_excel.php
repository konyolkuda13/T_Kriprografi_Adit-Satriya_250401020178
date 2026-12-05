<?php
include "auth.php";
include "koneksi.php";

$data = mysqli_query($koneksi, "SELECT id, kode_barang, nama_barang, kategori, stok, harga FROM barang ORDER BY id ASC");
if (!$data) {
    die("Query Error : " . mysqli_error($koneksi));
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=rekap_barang_" . date('dmY') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<table border="1">
    <tr>
        <th>ID</th><th>Kode Barang</th><th>Nama Barang</th><th>Kategori</th><th>Stok</th><th>Harga</th>
    </tr>
    <?php while ($r = mysqli_fetch_assoc($data)) { $row = dekripsi_barang($r); ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['kode_barang']); ?></td>
        <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
        <td><?php echo htmlspecialchars($row['kategori']); ?></td>
        <td><?php echo $row['stok']; ?></td>
        <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
    </tr>
    <?php } ?>
</table>
