<?php
include "auth.php";
include "koneksi.php";

if (isset($_POST['simpan'])) {
    // Semua field dienkripsi (Stream XOR) sebelum masuk database
    $kode_barang = xor_encrypt($_POST['kode_barang']);
    $nama_barang = xor_encrypt($_POST['nama_barang']);
    $kategori    = xor_encrypt($_POST['kategori']);
    $stok        = xor_encrypt((int) $_POST['stok']);
    $harga       = xor_encrypt((float) $_POST['harga']);

    $stmt = mysqli_prepare($koneksi, "INSERT INTO barang (kode_barang, nama_barang, kategori, stok, harga) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssss", $kode_barang, $nama_barang, $kategori, $stok, $harga);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data berhasil ditambahkan'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Data gagal ditambahkan'); window.location='tambah.php';</script>";
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang - SIMBAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0">Tambah Barang</h4>
                    <small>Sistem Inventaris Barang Gudang</small>
                </div>
                <div class="card-body p-4">
                    <form method="post">
                        <div class="mb-3">
                            <label for="kode_barang" class="form-label">Kode Barang</label>
                            <input type="text" class="form-control" id="kode_barang" name="kode_barang" placeholder="Contoh: BRG001" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Masukkan nama barang" required>
                        </div>
                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select class="form-select" id="kategori" name="kategori" required>
                                <option value="" selected disabled>Pilih Kategori</option>
                                <option value="Elektronik">Elektronik</option>
                                <option value="Pakaian">Pakaian</option>
                                <option value="Makanan">Makanan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="stok" class="form-label">Stok</label>
                            <input type="number" class="form-control" id="stok" name="stok" placeholder="Masukkan jumlah stok" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="harga" name="harga" placeholder="Masukkan harga" min="0" required>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-muted text-center">
                    <small>SIMBAR &copy; UAS WEB <?php echo date('Y'); ?></small>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
