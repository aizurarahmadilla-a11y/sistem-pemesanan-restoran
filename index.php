<?php require 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Restoran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4e73df;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            color: #4e73df !important;
            font-size: 1.5rem;
        }
        
        .card-stat {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            color: white;
            overflow: hidden;
            position: relative;
        }
        
        .card-stat:hover {
            transform: translateY(-5px);
        }
        
        .card-stat::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
        }
        
        .card-stat.bg-primary { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); }
        .card-stat.bg-success { background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); }
        .card-stat.bg-info { background: linear-gradient(135deg, #36b9cc 0%, #258391 100%); }
        .card-stat.bg-warning { background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); }
        
        .stat-icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }
        
        .menu-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
            background: white;
            height: 100%;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .menu-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .welcome-section {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-utensils me-2"></i>RestoranKu
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php"><i class="fas fa-home me-1"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pelanggan.php"><i class="fas fa-users me-1"></i> Pelanggan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="menu.php"><i class="fas fa-utensils me-1"></i> Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pesanan.php"><i class="fas fa-shopping-cart me-1"></i> Pesanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="laporan.php"><i class="fas fa-chart-line me-1"></i> Laporan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Welcome Section -->
        <div class="welcome-section text-center">
            <h1 class="display-5 fw-bold text-primary mb-2">
                <i class="fas fa-chart-line me-2"></i>Dashboard Restoran
            </h1>
            <p class="text-muted">Sistem Manajemen Pemesanan Restoran Modern</p>
            <p class="mb-0 text-secondary"><i class="far fa-calendar-alt me-2"></i><?= date('d F Y') ?></p>
        </div>

        <?php
        $total_pelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM pelanggan"))['jumlah'];
        $total_menu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM menu"))['jumlah'];
        $total_pesanan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM pesanan"))['jumlah'];
        $total_pendapatan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_bayar) as total FROM bayar"))['total'] ?? 0;
        ?>
        
        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card-stat bg-primary p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75">Total Pelanggan</p>
                            <h2 class="mb-0 fw-bold"><?= $total_pelanggan ?></h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card-stat bg-success p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75">Variasi Menu</p>
                            <h2 class="mb-0 fw-bold"><?= $total_menu ?></h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card-stat bg-info p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75">Total Pesanan</p>
                            <h2 class="mb-0 fw-bold"><?= $total_pesanan ?></h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card-stat bg-warning p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75">Total Pendapatan</p>
                            <h3 class="mb-0 fw-bold">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Cards -->
        <h4 class="text-white mb-3"><i class="fas fa-th-large me-2"></i>Menu Utama</h4>
        <div class="row g-4">
            <div class="col-md-4">
                <a href="pelanggan.php" class="text-decoration-none">
                    <div class="menu-card p-4 text-center">
                        <div class="menu-icon bg-primary bg-opacity-10 text-primary mx-auto">
                            <i class="fas fa-users"></i>
                        </div>
                        <h5 class="fw-bold">Kelola Pelanggan</h5>
                        <p class="text-muted mb-3">Tambah, edit, dan kelola data pelanggan</p>
                        <span class="btn btn-primary btn-sm">Akses <i class="fas fa-arrow-right ms-1"></i></span>
                    </div>
                </a>
            </div>
            
            <div class="col-md-4">
                <a href="menu.php" class="text-decoration-none">
                    <div class="menu-card p-4 text-center">
                        <div class="menu-icon bg-success bg-opacity-10 text-success mx-auto">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <h5 class="fw-bold">Kelola Menu</h5>
                        <p class="text-muted mb-3">Kelola daftar menu dan harga</p>
                        <span class="btn btn-success btn-sm">Akses <i class="fas fa-arrow-right ms-1"></i></span>
                    </div>
                </a>
            </div>
            
            <div class="col-md-4">
                <a href="pesanan.php" class="text-decoration-none">
                    <div class="menu-card p-4 text-center">
                        <div class="menu-icon bg-warning bg-opacity-10 text-warning mx-auto">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h5 class="fw-bold">Transaksi Pesanan</h5>
                        <p class="text-muted mb-3">Buat dan kelola pesanan pelanggan</p>
                        <span class="btn btn-warning btn-sm">Akses <i class="fas fa-arrow-right ms-1"></i></span>
                    </div>
                </a>
            </div>
            
            <div class="col-md-4">
                <a href="laporan.php" class="text-decoration-none">
                    <div class="menu-card p-4 text-center">
                        <div class="menu-icon bg-info bg-opacity-10 text-info mx-auto">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h5 class="fw-bold">Laporan Penjualan</h5>
                        <p class="text-muted mb-3">Lihat laporan dan statistik penjualan</p>
                        <span class="btn btn-info btn-sm text-white">Akses <i class="fas fa-arrow-right ms-1"></i></span>
                    </div>
                </a>
            </div>
            
            <div class="col-md-4">
                <a href="pembayaran.php" class="text-decoration-none">
                    <div class="menu-card p-4 text-center">
                        <div class="menu-icon bg-danger bg-opacity-10 text-danger mx-auto">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h5 class="fw-bold">Pembayaran</h5>
                        <p class="text-muted mb-3">Proses pembayaran pesanan</p>
                        <span class="btn btn-danger btn-sm">Akses <i class="fas fa-arrow-right ms-1"></i></span>
                    </div>
                </a>
            </div>
            
            <div class="col-md-4">
                <div class="menu-card p-4 text-center">
                    <div class="menu-icon bg-secondary bg-opacity-10 text-secondary mx-auto">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h5 class="fw-bold">Informasi</h5>
                    <p class="text-muted mb-3">Sistem Restoran v1.0</p>
                    <span class="badge bg-secondary">Aktif</span>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>