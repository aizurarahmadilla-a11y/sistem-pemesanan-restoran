<?php
require 'koneksi.php';

if (!isset($_GET['id_pesanan'])) {
    header("Location: pesanan.php");
    exit;
}

$id_pesanan = $_GET['id_pesanan'];

if (isset($_POST['tambah_detail'])) {
    $id_menu = $_POST['id_menu'];
    $jumlah = $_POST['jumlah'];
    
    mysqli_query($koneksi, "INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah) VALUES ('$id_pesanan', '$id_menu', '$jumlah')");
    header("Location: detail_pesanan.php?id_pesanan=$id_pesanan");
}

if (isset($_GET['hapus_detail'])) {
    $id = $_GET['hapus_detail'];
    mysqli_query($koneksi, "DELETE FROM detail_pesanan WHERE id_detail = $id");
    header("Location: detail_pesanan.php?id_pesanan=$id_pesanan");
}

$pesanan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT p.*, pel.nama_pelanggan, pel.alamat, pel.no_hp 
            FROM pesanan p 
            JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan 
            WHERE p.id_pesanan = $id_pesanan"));

$detail = mysqli_query($koneksi, "SELECT dp.*, m.nama_menu, m.harga 
            FROM detail_pesanan dp 
            JOIN menu m ON dp.id_menu = m.id_menu 
            WHERE dp.id_pesanan = $id_pesanan");

$menu = mysqli_query($koneksi, "SELECT * FROM menu ORDER BY nama_menu");

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Pesanan - Sistem Restoran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="pesanan.php">Kembali</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h3>Detail Pesanan #<?= $id_pesanan ?></h3>
        
        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Nama:</strong> <?= $pesanan['nama_pelanggan'] ?></p>
                        <p><strong>Alamat:</strong> <?= $pesanan['alamat'] ?></p>
                        <p><strong>No HP:</strong> <?= $pesanan['no_hp'] ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Tanggal Pesan:</strong> <?= $pesanan['tgl_pesan'] ?></p>
                        <p><strong>ID Pesanan:</strong> <?= $pesanan['id_pesanan'] ?></p>
                    </div>
                </div>
            </div>
        </div>

        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Menu</button>
        
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Menu</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($detail)) : 
                    $subtotal = $row['harga'] * $row['jumlah'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nama_menu'] ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                    <td>
                        <a href="?id_pesanan=<?= $id_pesanan ?>&hapus_detail=<?= $row['id_detail'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total:</th>
                    <th colspan="2">Rp <?= number_format($total, 0, ',', '.') ?></th>
                </tr>
            </tfoot>
        </table>

        <?php
        $cek_bayar = mysqli_query($koneksi, "SELECT * FROM bayar WHERE id_pesanan = $id_pesanan");
        if (mysqli_num_rows($cek_bayar) == 0) :
        ?>
        <a href="pembayaran.php?id_pesanan=<?= $id_pesanan ?>" class="btn btn-success">Proses Pembayaran</a>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="modalTambah">
        <div class="modal-dialog">
            <form method="post" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Menu ke Pesanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Pilih Menu</label>
                        <select name="id_menu" class="form-control" required>
                            <option value="">Pilih Menu</option>
                            <?php while ($m = mysqli_fetch_assoc($menu)) : ?>
                            <option value="<?= $m['id_menu'] ?>"><?= $m['nama_menu'] ?> - Rp <?= number_format($m['harga']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="tambah_detail" class="btn btn-primary">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>