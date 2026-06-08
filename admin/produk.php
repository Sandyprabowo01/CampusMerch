<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Proses hapus produk
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM produk WHERE id_produk = $id");
    header("Location: produk.php");
    exit;
}

// Proses toggle status
if(isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];
    $conn->query("UPDATE produk SET status = '$status' WHERE id_produk = $id");
    header("Location: produk.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - CampusMerch</title>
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
            <a href="produk.php" class="active"><i class="bi bi-box-seam"></i> Kelola Produk</a>
            <a href="pesanan.php"><i class="bi bi-cart-check"></i> Kelola Pesanan</a>
            <a href="../index.php"><i class="bi bi-house"></i> Lihat Website</a>
            <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
        
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Kelola Produk</h3>
                <a href="produk_tambah.php" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Produk
                </a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <table class="table table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>Gambar</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = $conn->query("
                                SELECT p.*, k.nama_kategori 
                                FROM produk p 
                                LEFT JOIN kategori k ON p.id_kategori = k.id_kategori 
                                ORDER BY p.id_produk DESC
                            ");
                            while($p = $query->fetch_assoc()):
                            ?>
                            <tr>
                                <td>
                                    <?php if($p['gambar']): ?>
                                    <img src="../assets/images/produk/<?= $p['gambar']; ?>" style="width: 40px; height: 40px; object-fit: cover;" class="img-thumbnail">
                                    <?php else: ?>
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="bi bi-image"></i>
                                    </div>
                                    <?php endif; ?>
                                </td>
                                <td><?= $p['nama_produk']; ?></td>
                                <td><?= $p['nama_kategori']; ?></td>
                                <td>Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                                <td><?= $p['stok']; ?></td>
                                <td>
                                    <a href="produk.php?id=<?= $p['id_produk']; ?>&status=<?= $p['status'] == 'aktif' ? 'nonaktif' : 'aktif'; ?>" 
                                       class="badge bg-<?= $p['status'] == 'aktif' ? 'success' : 'secondary'; ?> text-decoration-none">
                                        <?= $p['status']; ?>
                                    </a>
                                </td>
                                <td>
                                    <a href="produk_edit.php?id=<?= $p['id_produk']; ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="produk.php?hapus=<?= $p['id_produk']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus produk?')">
                                        <i class="bi bi-trash"></i>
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