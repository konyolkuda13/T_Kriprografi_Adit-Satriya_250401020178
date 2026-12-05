<?php
include "auth.php";
include "koneksi.php";

$data = mysqli_query($koneksi, "SELECT id, kode_barang, nama_barang, kategori, stok, harga FROM barang ORDER BY id ASC");
if (!$data) {
    die("Query Error : " . mysqli_error($koneksi));
}

// Mode "cipher": tampilkan data mentah (terenkripsi) seperti tersimpan di database
$mode_cipher = isset($_GET['mode']) && $_GET['mode'] === 'cipher';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIMBAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-1">Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?></h3>
            <p class="text-muted mb-0">Sistem Inventaris Barang Gudang (data dienkripsi Stream XOR)</p>
        </div>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h5 class="mb-0">Data Barang
                    <span class="badge <?php echo $mode_cipher ? 'bg-dark' : 'bg-success'; ?>">
                        <?php echo $mode_cipher ? 'Ciphertext (isi database)' : 'Plaintext (terdekripsi)'; ?>
                    </span>
                </h5>

                <form action="cetak_pdf.php" method="GET" target="_blank" class="d-flex gap-2 align-items-center flex-wrap">
                    <?php if ($mode_cipher) { ?>
                        <a href="dashboard.php" class="btn btn-outline-success text-nowrap">Lihat Plaintext</a>
                    <?php } else { ?>
                        <a href="dashboard.php?mode=cipher" class="btn btn-outline-dark text-nowrap">Lihat Ciphertext</a>
                    <?php } ?>
                    <input type="date" name="dari" class="form-control" required>
                    <input type="date" name="sampai" class="form-control" required>
                    <button type="submit" class="btn btn-info text-nowrap">Unduh Laporan</button>
                    <a href="export_excel.php" class="btn btn-success text-nowrap">Unduh Rekap</a>
                    <a href="tambah.php" class="btn btn-primary text-nowrap">Tambah Barang</a>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Stok</th><th>Harga</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($r = mysqli_fetch_assoc($data)) { ?>
                        <tr>
                        <?php if ($mode_cipher) { ?>
                            <td><?php echo $r['id']; ?></td>
                            <td class="small text-break"><code><?php echo htmlspecialchars($r['kode_barang']); ?></code></td>
                            <td class="small text-break"><code><?php echo htmlspecialchars($r['nama_barang']); ?></code></td>
                            <td class="small text-break"><code><?php echo htmlspecialchars($r['kategori']); ?></code></td>
                            <td class="small text-break"><code><?php echo htmlspecialchars($r['stok']); ?></code></td>
                            <td class="small text-break"><code><?php echo htmlspecialchars($r['harga']); ?></code></td>
                        <?php } else { $row = dekripsi_barang($r); ?>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['kode_barang']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kategori']); ?></span></td>
                            <td><?php echo $row['stok']; ?></td>
                            <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                        <?php } ?>
                            <td class="text-center text-nowrap">
                                <a href="edit.php?id=<?php echo $r['id']; ?>" class="btn btn-warning btn-sm" onclick="return confirm('Apakah Anda yakin ingin mengubah data ini?')">Edit</a>
                                <a href="hapus.php?id=<?php echo $r['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="text-muted text-center mt-3">
        <small>SIMBAR &copy; Tugas1 Kriptografi <?php echo date('Y'); ?></small>
    </div>
</div>
</body>
</html>
