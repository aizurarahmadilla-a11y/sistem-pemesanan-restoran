<?php
require 'koneksi.php';

if (isset($_POST['tambah_pesanan'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $tgl_pesan = $_POST['tgl_pesan'];
    
    mysqli_query($koneksi, "INSERT INTO pesanan (id_pelanggan, tgl_pesan) VALUES ('$id_pelanggan', '$tgl_pesan')");
    $id_pesanan_baru = mysqli_insert_id($koneksi);
    
    header("Location: detail_pesanan.php?id_pesanan=$id_pesanan_baru");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM pesanan WHERE id_pesanan = $id");
    header("Location: pesanan.php");
}

$query = "SELECT p.*, pel.nama_pelanggan 
          FROM pesanan p 
          JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan 
          ORDER BY p.id_pesanan DESC";
$pesanan = mysqli_query($koneksi, $query);
$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY nama_pelanggan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pesanan - Sistem Restoran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Sistem Restoran</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h3>Daftar Pesanan</h3>
        
        <button class="btn btn-warning mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">Buat Pesanan Baru</button>
        <a href="index.php" class="btn btn-secondary mb-3">Kembali</a>
        
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Pesanan</th>
                    <th>Nama Pelanggan</th>
                    <th>Tanggal Pesan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($pesanan)) : 
                    $cek_bayar = mysqli_query($koneksi, "SELECT * FROM bayar WHERE id_pesanan = {$row['id_pesanan']}");
                    $status = mysqli_num_rows($cek_bayar) > 0 ? 'Lunas' : 'Belum Bayar';
                    $badge = $status == 'Lunas' ? 'success' : 'warning';
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['id_pesanan'] ?></td>
                    <td><?= $row['nama_pelanggan'] ?></td>
                    <td><?= $row['tgl_pesan'] ?></td>
                    <td><span class="badge bg-<?= $badge ?>"><?= $status ?></span></td>
                    <td>
                        <a href="detail_pesanan.php?id_pesanan=<?= $row['id_pesanan'] ?>" class="btn btn-info btn-sm">Detail</a>
                        <?php if ($status == 'Belum Bayar') : ?>
                        <a href="pembayaran.php?id_pesanan=<?= $row['id_pesanan'] ?>" class="btn btn-success btn-sm">Bayar</a>
                        <?php endif; ?>
                        <a href="?hapus=<?= $row['id_pesanan'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="modalTambah">
        <div class="modal-dialog">
            <form method="post" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buat Pesanan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Pelanggan</label>
                        <select name="id_pelanggan" class="form-control" required>
                            <option value="">Pilih Pelanggan</option>
                            <?php while ($pel = mysqli_fetch_assoc($pelanggan)) : ?>
                            <option value="<?= $pel['id_pelanggan'] ?>"><?= $pel['nama_pelanggan'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Tanggal Pesan</label>
                        <input type="date" name="tgl_pesan" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="tambah_pesanan" class="btn btn-primary">Buat Pesanan</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>