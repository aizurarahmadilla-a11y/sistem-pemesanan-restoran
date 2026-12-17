<?php
require 'koneksi.php';

$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');

$query = "SELECT b.*, p.tgl_pesan, pel.nama_pelanggan 
          FROM bayar b 
          JOIN pesanan p ON b.id_pesanan = p.id_pesanan 
          JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan 
          WHERE b.tgl_bayar BETWEEN '$tgl_awal' AND '$tgl_akhir'
          ORDER BY b.tgl_bayar DESC";
$laporan = mysqli_query($koneksi, $query);

$total_pendapatan = mysqli_fetch_assoc(mysqli_query($koneksi, 
    "SELECT SUM(total_bayar) as total FROM bayar WHERE tgl_bayar BETWEEN '$tgl_awal' AND '$tgl_akhir'"))['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan - Sistem Restoran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Sistem Restoran</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h3>Laporan Penjualan</h3>
        
        <form method="get" class="row g-3 mb-4">
            <div class="col-auto">
                <label>Dari Tanggal</label>
                <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal ?>">
            </div>
            <div class="col-auto">
                <label>Sampai Tanggal</label>
                <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir ?>">
            </div>
            <div class="col-auto">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>

        <div class="alert alert-info">
            <strong>Total Pendapatan:</strong> Rp <?= number_format($total_pendapatan, 0, ',', '.') ?>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tgl Bayar</th>
                    <th>ID Pesanan</th>
                    <th>Nama Pelanggan</th>
                    <th>Total Harga</th>
                    <th>Total Bayar</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($laporan)) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['tgl_bayar'] ?></td>
                    <td><?= $row['id_pesanan'] ?></td>
                    <td><?= $row['nama_pelanggan'] ?></td>
                    <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>
</body>
</html>