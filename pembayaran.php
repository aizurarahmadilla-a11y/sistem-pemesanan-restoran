<?php
require 'koneksi.php';

if (!isset($_GET['id_pesanan'])) {
    header("Location: pesanan.php");
    exit;
}

$id_pesanan = $_GET['id_pesanan'];

$cek = mysqli_query($koneksi, "SELECT * FROM bayar WHERE id_pesanan = $id_pesanan");
if (mysqli_num_rows($cek) > 0) {
    header("Location: pesanan.php");
    exit;
}

$detail = mysqli_query($koneksi, "SELECT dp.*, m.harga 
            FROM detail_pesanan dp 
            JOIN menu m ON dp.id_menu = m.id_menu 
            WHERE dp.id_pesanan = $id_pesanan");

$total_harga = 0;
while ($row = mysqli_fetch_assoc($detail)) {
    $total_harga += ($row['harga'] * $row['jumlah']);
}

if (isset($_POST['bayar'])) {
    $tgl_bayar = $_POST['tgl_bayar'];
    $total_bayar = $_POST['total_bayar'];
    
    mysqli_query($koneksi, "INSERT INTO bayar (id_pesanan, tgl_bayar, total_harga, total_bayar) 
                VALUES ('$id_pesanan', '$tgl_bayar', '$total_harga', '$total_bayar')");
    
    header("Location: pesanan.php");
    exit;
}

$pesanan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT p.*, pel.nama_pelanggan 
            FROM pesanan p 
            JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan 
            WHERE p.id_pesanan = $id_pesanan"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran - Sistem Restoran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Pembayaran Pesanan #<?= $id_pesanan ?></h4>
                    </div>
                    <div class="card-body">
                        <p><strong>Nama Pelanggan:</strong> <?= $pesanan['nama_pelanggan'] ?></p>
                        <p><strong>Tanggal Pesan:</strong> <?= $pesanan['tgl_pesan'] ?></p>
                        <hr>
                        <h5>Total Harga: Rp <?= number_format($total_harga, 0, ',', '.') ?></h5>
                        
                        <form method="post" class="mt-4">
                            <input type="hidden" name="total_bayar" value="<?= $total_harga ?>">
                            <div class="mb-3">
                                <label>Tanggal Bayar</label>
                                <input type="date" name="tgl_bayar" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Total Bayar</label>
                                <input type="text" class="form-control" value="Rp <?= number_format($total_harga, 0, ',', '.') ?>" readonly>
                            </div>
                            <button type="submit" name="bayar" class="btn btn-success w-100">Konfirmasi Pembayaran</button>
                            <a href="pesanan.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>