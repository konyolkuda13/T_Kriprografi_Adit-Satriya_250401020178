<?php
include "auth.php";
include "koneksi.php";

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT * FROM barang WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$raw = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$raw) {
    echo "<script>alert('Data barang tidak ditemukan'); window.location='dashboard.php';</script>";
    exit;
}

if (isset($_POST['update'])) {
    $kode_barang = xor_encrypt($_POST['kode_barang']);
    $nama_barang = xor_encrypt($_POST['nama_barang']);
    $kategori    = xor_encrypt($_POST['kategori']);
    $stok        = xor_encrypt((int) $_POST['stok']);
    $harga       = xor_encrypt((float) $_POST['harga']);

    $stmt = mysqli_prepare($koneksi, "UPDATE barang SET kode_barang=?, nama_barang=?, kategori=?, stok=?, harga=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssssi", $kode_barang, $nama_barang, $kategori, $stok, $harga, $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data berhasil diubah'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Data gagal diubah'); window.location='edit.php?id=$id';</script>";
    }
    exit;
}

// Dekripsi data untuk ditampilkan di form
$row = dekripsi_barang($raw);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang - SIMBAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning py-3">
                    <h4 class="mb-0">Edit Barang</h4>
                    <small>Sistem Inventaris Barang Gudang</small>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="kode_barang" class="form-label">Kode Barang</label>
                            <input type="text" name="kode_barang" id="kode_barang" class="form-control"
                                value="<?php echo htmlspecialchars($row['kode_barang']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" id="nama_barang" class="form-control"
                                value="<?php echo htmlspecialchars($row['nama_barang']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select name="kategori" id="kategori" class="form-select" required>
                                <?php foreach (['Elektronik', 'Pakaian', 'Makanan'] as $k) { ?>
                                <option value="<?php echo $k; ?>" <?php if (strtolower($row['kategori']) == strtolower($k)) echo "selected"; ?>>
                                    <?php echo $k; ?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="stok" class="form-label">Stok</label>
                            <input type="number" name="stok" id="stok" class="form-control" value="<?php echo $row['stok']; ?>" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga" id="harga" class="form-control" value="<?php echo $row['harga']; ?>" min="0" required>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" name="update" class="btn btn-warning">Update</button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-muted text-center">
                    <small>SIMBAR &copy; Tugas1 Kriptografi <?php echo date('Y'); ?></small>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
