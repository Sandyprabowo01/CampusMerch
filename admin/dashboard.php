<?php
session_start();
include '../config/database.php';

// Cek login & admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Statistik
$total_produk = $conn->query("SELECT COUNT(*) as total FROM produk")->fetch_assoc()['total'];
$total_pesanan = $conn->query("SELECT COUNT(*) as total FROM pesanan")->fetch_assoc()['total'];
$pesanan_baru = $conn->query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'menunggu'")->fetch_assoc()['total'];
$total_pendapatan = $conn->query("SELECT SUM(total_harga) as total FROM pesanan WHERE status = 'selesai'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CampusMerch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .sidebar { min-height: 100vh; background: #343a40; }
        .sidebar a { color: white; text-decoration: none; padding: 10px 15px; display: block; }
        .sidebar a:hover, .sidebar a.active { background: #495057; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <div class="p-3 text-center border-bottom">
                <h5 class="text-white mb-0"><i class="bi bi-shop"></i> CampusMerch</h5>
                <small class="text-warning">ADMIN</small>
            </div>
            <a href="dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="produk.php"><i class="bi bi-box-seam"></i> Kelola Produk</a>
            <a href="pesanan.php"><i class="bi bi-cart-check"></i> Kelola Pesanan</a>
            <a href="../index.php"><i class="bi bi-house"></i> Lihat Website</a>
            <a href="laporan.php"><i class="bi bi-graph-up"></i> Laporan</a>
            <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>

        </div>
        
        <!-- Content -->
        <div class="col-md-10 p-4">
            <h3 class="mb-4">Dashboard Admin</h3>
            
            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h1><i class="bi bi-box-seam"></i> <?= $total_produk; ?></h1>
                            <p class="mb-0">Total Produk</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body">
                            <h1><i class="bi bi-cart"></i> <?= $pesanan_baru; ?></h1>
                            <p class="mb-0">Pesanan Baru</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h1><i class="bi bi-cart-check"></i> <?= $total_pesanan; ?></h1>
                            <p class="mb-0">Total Pesanan</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5>Rp <?= number_format($total_pendapatan ?: 0, 0, ',', '.'); ?></h5>
                            <p class="mb-0">Total Pendapatan</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Pesanan Terbaru -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Pesanan Terbaru</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = $conn->query("
                                SELECT pesanan.*, users.nama_lengkap 
                                FROM pesanan 
                                JOIN users ON pesanan.id_user = users.id_user 
                                ORDER BY pesanan.id_pesanan DESC LIMIT 5
                            ");
                            while($p = $query->fetch_assoc()):
                            ?>
                            <tr>
                                <td>#<?= $p['id_pesanan']; ?></td>
                                <td><?= $p['nama_lengkap']; ?></td>
                                <td><?= date('d M Y', strtotime($p['tanggal_pesanan'])); ?></td>
                                <td>Rp <?= number_format($p['total_harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="badge bg-<?= $p['status'] == 'selesai' ? 'success' : ($p['status'] == 'dibatalkan' ? 'danger' : 'warning'); ?>">
                                        <?= $p['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="pesanan.php?detail=<?= $p['id_pesanan']; ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>