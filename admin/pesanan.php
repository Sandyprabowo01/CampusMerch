<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Update status pesanan
if(isset($_POST['update_status'])) {
    $id = $_POST['id_pesanan'];
    $status = $_POST['status'];
    $conn->query("UPDATE pesanan SET status = '$status' WHERE id_pesanan = $id");
    
    // Kirim notifikasi ke user
    $ps = $conn->query("SELECT id_user FROM pesanan WHERE id_pesanan = $id")->fetch_assoc();
    if($ps) {
        $id_user = $ps['id_user'];
        $conn->query("INSERT INTO notifikasi (id_user, pesan) VALUES ($id_user, 'Pesanan #$id: $status')");
    }
    
    header("Location: pesanan.php");
    exit;
}

// Filter status
$filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$where = $filter != 'all' ? " WHERE pesanan.status = '$filter'" : "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - CampusMerch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>.sidebar { min-height: 100vh; background: #343a40; } .sidebar a { color: white; text-decoration: none; padding: 10px 15px; display: block; } .sidebar a:hover, .sidebar a.active { background: #495057; }</style>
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
            <a href="pesanan.php" class="active"><i class="bi bi-cart-check"></i> Kelola Pesanan</a>
            <a href="../index.php"><i class="bi bi-house"></i> Lihat Website</a>
            <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
        
        <div class="col-md-10 p-4">
            <h3 class="mb-4">Kelola Pesanan</h3>
            
            <!-- Filter -->
            <div class="mb-3">
                <a href="pesanan.php?status=all" class="btn btn-sm btn<?= $filter == 'all' ? '-primary' : '-outline-primary'; ?>">Semua</a>
                <a href="pesanan.php?status=menunggu" class="btn btn-sm btn<?= $filter == 'menunggu' ? '-primary' : '-outline-primary'; ?>">Menunggu</a>
                <a href="pesanan.php?status=diproses" class="btn btn-sm btn<?= $filter == 'diproses' ? '-primary' : '-outline-primary'; ?>">Diproses</a>
                <a href="pesanan.php?status=dikirim" class="btn btn-sm btn<?= $filter == 'dikirim' ? '-primary' : '-outline-primary'; ?>">Dikirim</a>
                <a href="pesanan.php?status=selesai" class="btn btn-sm btn<?= $filter == 'selesai' ? '-primary' : '-outline-primary'; ?>">Selesai</a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <table class="table table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>Order ID</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Metode</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = $conn->query("
                                SELECT pesanan.*, users.nama_lengkap, users.no_hp 
                                FROM pesanan 
                                JOIN users ON pesanan.id_user = users.id_user 
                                $where
                                ORDER BY pesanan.id_pesanan DESC
                            ");
                            while($p = $query->fetch_assoc()):
                            $color = ['menunggu'=>'warning','diproses'=>'info','dikirim'=>'primary','selesai'=>'success','dibatalkan'=>'danger'];
                            ?>
                            <tr>
                                <td>#<?= $p['id_pesanan']; ?></td>
                                <td>
                                    <strong><?= $p['nama_lengkap']; ?></strong><br>
                                    <small class="text-muted"><?= $p['no_hp']; ?></small>
                                </td>
                                <td><?= date('d M Y H:i', strtotime($p['tanggal_pesanan'])); ?></td>
                                <td>Rp <?= number_format($p['total_harga'], 0, ',', '.'); ?></td>
                                <td><?= number_format($p['total_harga'], 0, ',', '.'); ?></td>
								<td><?= $p['metode_pembayaran'] ?: '-'; ?></td>
                                <td>
                                    <form method="POST" action="pesanan.php">
                                        <input type="hidden" name="id_pesanan" value="<?= $p['id_pesanan']; ?>">
                                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                            <option value="menunggu" <?= $p['status']=='menunggu'?'selected':''; ?>>Menunggu</option>
                                            <option value="diproses" <?= $p['status']=='diproses'?'selected':''; ?>>Diproses</option>
                                            <option value="dikirim" <?= $p['status']=='dikirim'?'selected':''; ?>>Dikirim</option>
                                            <option value="selesai" <?= $p['status']=='selesai'?'selected':''; ?>>Selesai</option>
                                            <option value="dibatalkan" <?= $p['status']=='dibatalkan'?'selected':''; ?>>Dibatalkan</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detail<?= $p['id_pesanan']; ?>">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Modal Detail -->
                            <div class="modal fade" id="detail<?= $p['id_pesanan']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Detail Pesanan #<?= $p['id_pesanan']; ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Pelanggan:</strong> <?= $p['nama_lengkap']; ?></p>
                                            <p><strong>No. HP:</strong> <?= $p['no_hp']; ?></p>
                                            <p><strong>Tanggal:</strong> <?= date('d M Y H:i', strtotime($p['tanggal_pesanan'])); ?></p>
                                            <p><strong>Alamat Kirim:</strong> <?= $p['alamat_kirim']; ?></p>
                                            <hr>
                                            <h6>Produk:</h6>
                                            <ul>
                                                <?php
                                                $det = $conn->query("
                                                    SELECT dp.*, p.nama_produk 
                                                    FROM detail_pesanan dp
                                                    JOIN produk p ON dp.id_produk = p.id_produk
                                                    WHERE dp.id_pesanan = " . $p['id_pesanan']
                                                );
                                                while($d = $det->fetch_assoc()):
                                                ?>
                                                <li><?= $d['jumlah']; ?>x <?= $d['nama_produk']; ?> - Rp <?= number_format($d['jumlah']*$d['harga_saat_pesan'], 0, ',', '.'); ?></li>
                                                <?php endwhile; ?>
                                            </ul>
                                            <hr>
                                            <h5>Total: Rp <?= number_format($p['total_harga'], 0, ',', '.'); ?></h5>
                                            <?php if($p['catatan']): ?>
                                            <p class="mt-2"><strong>Catatan:</strong> <?= $p['catatan']; ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                            
                            <?php if($query->num_rows == 0): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">Tidak ada pesanan</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>