<?php
include "auth.php";
require_once 'dompdf/autoload.inc.php';
include "koneksi.php";

use Dompdf\Dompdf;
use Dompdf\Options;

$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) {
    die("Format tanggal tidak valid.");
}
if ($dari > $sampai) {
    die("Tanggal awal tidak boleh lebih besar dari tanggal akhir.");
}

$data = mysqli_query($koneksi, "SELECT id, kode_barang, nama_barang, kategori, stok, harga FROM barang ORDER BY id ASC");

if (!$data) {
    die("Query Error: " . mysqli_error($koneksi));
}

$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);

$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
@page { size: A4; margin: 18mm 15mm 18mm 15mm; }
body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #000; }
.kop { text-align: center; border-bottom: 3px solid #000; padding-bottom: 8px; margin-bottom: 15px; }
.kop h2 { margin: 0; font-size: 18px; }
.kop h3 { margin: 3px 0; font-size: 14px; }
.kop p { margin: 2px 0; font-size: 10px; }
.judul { text-align: center; margin-bottom: 15px; }
.judul h3 { margin: 0; font-size: 15px; }
.periode { margin-top: 5px; font-size: 11px; }
table { width: 100%; border-collapse: collapse; margin-top: 10px; }
th { background-color: #e9ecef; text-align: center; }
th, td { border: 1px solid #000; padding: 6px; }
.center { text-align: center; }
.right { text-align: right; }
.total { font-weight: bold; background-color: #f2f2f2; }
.ttd { width: 200px; margin-left: auto; margin-top: 35px; text-align: center; }
</style>
</head>
<body>

<div class="kop">
    <h2>PT. SIMBAR INDONESIA</h2>
    <h3>SISTEM INVENTARIS BARANG</h3>
    <p>Universitas Siber Asia</p>
    <p>Jalan Harsono RM No.1, RT.9/RW.4, Ragunan, Kecamatan Pasar Minggu, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta</p>
</div>

<div class="judul">
    <h3>LAPORAN STOK BARANG</h3>
    <div class="periode">Periode: ' . date('d-m-Y', strtotime($dari)) . ' s/d ' . date('d-m-Y', strtotime($sampai)) . '</div>
</div>

<table>
<thead>
<tr>
    <th width="6%">No</th>
    <th width="15%">Kode Barang</th>
    <th width="30%">Nama Barang</th>
    <th width="18%">Kategori</th>
    <th width="10%">Stok</th>
    <th width="21%">Harga</th>
</tr>
</thead>
<tbody>';

$no = 1;
$totalStok = 0;
$totalNilai = 0;

while ($r = mysqli_fetch_assoc($data)) {
    $row = dekripsi_barang($r); // dekripsi Stream XOR
    $totalStok += $row['stok'];
    $totalNilai += $row['stok'] * $row['harga'];

    $html .= '<tr>
        <td class="center">' . $no++ . '</td>
        <td>' . htmlspecialchars($row['kode_barang']) . '</td>
        <td>' . htmlspecialchars($row['nama_barang']) . '</td>
        <td>' . htmlspecialchars($row['kategori']) . '</td>
        <td class="center">' . $row['stok'] . '</td>
        <td class="right">Rp ' . number_format($row['harga'], 0, ',', '.') . '</td>
    </tr>';
}

$html .= '<tr class="total">
    <td colspan="4" class="right">TOTAL</td>
    <td class="center">' . $totalStok . '</td>
    <td class="right">Rp ' . number_format($totalNilai, 0, ',', '.') . '</td>
</tr>
</tbody>
</table>

<div class="ttd">
    <p>Mengetahui,</p>
    <br><br><br>
    <strong>Kepala Gudang</strong>
</div>

</body>
</html>';

$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$namaFile = 'laporan_stok_' . date('dmY', strtotime($dari)) . '-' . date('dmY', strtotime($sampai)) . '.pdf';

$dompdf->stream($namaFile, ['Attachment' => false]);
?>