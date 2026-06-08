<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Filter tanggal
$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');

// Query laporan
$laporan = $conn->query("
    SELECT p.tanggal_pesanan, p.status, p.total_harga, u.nama_lengkap
    FROM pesanan p
    JOIN users u ON p.id_user = u.id_user
    WHERE p.tanggal_pesanan BETWEEN '$tgl_awal' AND '$tgl_akhir 23:59:59'
    ORDER BY p.tanggal_pesanan DESC
");

// Total
$total_pesanan = 0;
$total_pendapatan = 0;
while($row = $laporan->fetch_assoc()) {
    $total_pesanan++;
    if($row['status'] != 'dibatalkan') {
        $total_pendapatan += $row['total_harga'];
    }
}

// Reset untuk ditampilkan ulang
$laporan = $conn->query("
    SELECT p.tanggal_pesanan, p.status, p.total_harga, u.nama_lengkap
    FROM pesanan p
    JOIN users u ON p.id_user = u.id_user
    WHERE p.tanggal_pesanan BETWEEN '$tgl_awal' AND '$tgl_akhir 23:59:59'
    ORDER BY p.tanggal_pesanan DESC
");

// Produk terlaris
$terlaris = $conn->query("
    SELECT p.nama_produk, SUM(dp.jumlah) as total_jual
    FROM detail_pesanan dp
    JOIN produk p ON dp.id_produk = p.id_produk
    JOIN pesanan ps ON dp.id_pesanan = ps.id_pesanan
    WHERE ps.tanggal_pesanan BETWEEN '$tgl_awal' AND '$tgl_akhir 23:59:59'
    AND ps.status != 'dibatalkan'
    GROUP BY dp.id_produk
    ORDER BY total_jual DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - CampusMerch</title>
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
        <div class="col-md-2 sidebar p-0">
            <div class="p-3 text-center border-bottom">
                <h5 class="text-white mb-0"><i class="bi bi-shop"></i> CampusMerch</h5>
                <small class="text-warning">ADMIN</small>
            </div>
            <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="produk.php"><i class="bi bi-box-seam"></i> Kelola Produk</a>
            <a href="pesanan.php"><i class="bi bi-cart-check"></i> Kelola Pesanan</a>
            <a href="laporan.php" class="active"><i class="bi bi-graph-up"></i> Laporan</a>
        </div>
        
        <div class="col-md-10 p-4">
            <h3 class="mb-4">📊 Laporan Penjualan</h3>
            
            <!-- Filter Tanggal -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Awal</label>
                            <input type="date" class="form-control" name="tgl_awal" value="<?= $tgl_awal; ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" class="form-control" name="tgl_akhir" value="<?= $tgl_akhir; ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary d-block w-100">
                                <i class="bi bi-search"></i> Tampilkan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Ringkasan -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h3><i class="bi bi-cart-check"></i> <?= $total_pesanan; ?></h3>
                            <p class="mb-0">Total Pesanan</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h3>Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></h3>
                            <p class="mb-0">Total Pendapatan</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-warning text-dark">
                        <div class="card-body">
                            <h3>Rp <?= $total_pesanan > 0 ? number_format($total_pendapatan / $total_pesanan, 0, ',', '.') : 0; ?></h3>
                            <p class="mb-0">Rata-rata/Pesanan</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Produk Terlaris -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-trophy"></i> Produk Terlaris</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Produk</th>
                                <th>Terjual</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while($t = $terlaris->fetch_assoc()): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $t['nama_produk']; ?></td>
                                <td><span class="badge bg-success"><?= $t['total_jual']; ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if($terlaris->num_rows == 0): ?>
                            <tr><td colspan="3" class="text-center">Belum ada penjualan</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Detail Pesanan -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Detail Pesanan</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $laporan->fetch_assoc()): ?>
                            <tr>
                                <td><?= date('d M Y H:i', strtotime($row['tanggal_pesanan'])); ?></td>
                                <td><?= $row['nama_lengkap']; ?></td>
                                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="badge bg-<?= $row['status'] == 'selesai' ? 'success' : ($row['status'] == 'dibatalkan' ? 'danger' : 'warning'); ?>">
                                        <?= $row['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if($laporan->num_rows == 0): ?>
                            <tr><td colspan="4" class="text-center">Tidak ada pesanan</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>