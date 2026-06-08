<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['user_id'];

// Update notifikasi (auto baca)
$notif = $conn->query("SELECT * FROM notifikasi WHERE id_user = $id_user AND status_notif = 'belum' ORDER BY tanggal DESC");
if($notif) {
    while($n = $notif->fetch_assoc()) {
        $conn->query("UPDATE notifikasi SET status_notif = 'sudah' WHERE id_notif = " . $n['id_notif']);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - CampusMerch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .status-menunggu { background: #fff3cd; }
        .status-diproses { background: #cfe2ff; }
        .status-dikirim { background: #d1e7dd; }
        .status-selesai { background: #198754; color: white; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-bag"></i> Pesanan Saya</h2>
    
    <?php if(isset($_GET['berhasil'])): ?>
    <div class="alert alert-success">
        <i class="bi bi-check-circle"></i> Pesanan berhasil dibuat! Silakan tunggu konfirmasi dari admin.
    </div>
    <?php endif; ?>
    
    <?php
    $query = $conn->query("
        SELECT * FROM pesanan 
        WHERE id_user = $id_user 
        ORDER BY tanggal_pesanan DESC
    ");
    ?>
    
    <div class="row">
        <?php while($pesanan = $query->fetch_assoc()): ?>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>Order #<?= $pesanan['id_pesanan']; ?></strong>
                    <span class="badge bg-<?= $pesanan['status'] == 'selesai' ? 'success' : ($pesanan['status'] == 'dibatalkan' ? 'danger' : 'warning'); ?>">
                        <?= ucfirst($pesanan['status']); ?>
                    </span>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-1">
                        <i class="bi bi-calendar"></i> <?= date('d M Y H:i', strtotime($pesanan['tanggal_pesanan'])); ?>
                    </p>
                    
                    <!-- ALAMAT PENGIRIMAN -->
                    <?php if(!empty($pesanan['alamat_kirim'])): ?>
                    <p class="small mb-2">
                        <i class="bi bi-geo-alt"></i> <strong>Dikirim ke:</strong><br>
                        <?= nl2br($pesanan['alamat_kirim']); ?>
                    </p>
                    <?php endif; ?>
                    
                    <h5>Detail Produk:</h5>
                    <ul class="list-group mb-3">
                        <?php
                        $detail = $conn->query("
                            SELECT dp.*, p.nama_produk 
                            FROM detail_pesanan dp
                            JOIN produk p ON dp.id_produk = p.id_produk
                            WHERE dp.id_pesanan = " . $pesanan['id_pesanan']
                        );
                        while($d = $detail->fetch_assoc()):
                        ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><?= $d['jumlah']; ?>x <?= $d['nama_produk']; ?></span>
                            <span>Rp <?= number_format($d['jumlah'] * $d['harga_saat_pesan'], 0, ',', '.'); ?></span>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                    
                    <h4 class="text-end text-primary">Total: Rp <?= number_format($pesanan['total_harga'], 0, ',', '.'); ?></h4>
                    <?php if($pesanan['metode_pembayaran']): ?>
                    <p class="small"><strong>Pembayaran:</strong> <?= $pesanan['metode_pembayaran']; ?></p>
                    <?php endif; ?>
                    <?php if($pesanan['catatan']): ?>
                    <p class="small text-muted mt-2"><strong>Catatan:</strong> <?= $pesanan['catatan']; ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
        
        <?php if($query->num_rows == 0): ?>
        <div class="col-12 text-center">
            <p class="text-muted">Belum ada pesanan.</p>
            <a href="../index.php" class="btn btn-primary">Belanja Sekarang</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>