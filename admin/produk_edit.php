<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$produk = $conn->query("SELECT * FROM produk WHERE id_produk = $id")->fetch_assoc();

if(!$produk) {
    header("Location: produk.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_produk'];
    $id_kat = $_POST['id_kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $produk['gambar'];
    
    if($_FILES['gambar']['name']) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $ext_arr = ['jpg', 'jpeg', 'png', 'gif'];
        
        if(in_array($ext, $ext_arr)) {
            $gambar_baru = time() . '_' . rand(1000,9999) . '.' . $ext;
            $folder = '../assets/images/produk/';
            
            // Hapus gambar lama
            if($gambar && file_exists($folder . $gambar)) {
                unlink($folder . $gambar);
            }
            
            move_uploaded_file($_FILES['gambar']['tmp_name'], $folder . $gambar_baru);
            $gambar = $gambar_baru;
        }
    }
    
    $stmt = $conn->prepare("UPDATE produk SET nama_produk=?, id_kategori=?, harga=?, stok=?, deskripsi=?, gambar=? WHERE id_produk=?");
    $stmt->bind_param("siisssi", $nama, $id_kat, $harga, $stok, $deskripsi, $gambar, $id);
    
    if($stmt->execute()) {
        header("Location: produk.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - CampusMerch</title>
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
            <a href="produk.php" class="active"><i class="bi bi-box-seam"></i> Kelola Produk</a>
            <a href="pesanan.php"><i class="bi bi-cart-check"></i> Kelola Pesanan</a>
        </div>
        
        <div class="col-md-10 p-4">
            <h3 class="mb-4">Edit Produk</h3>
            
            <div class="card" style="max-width: 600px;">
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" name="nama_produk" value="<?= $produk['nama_produk']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="id_kategori" required>
                                <?php
                                $kat = $conn->query("SELECT * FROM kategori");
                                while($k = $kat->fetch_assoc()):
                                ?>
                                <option value="<?= $k['id_kategori']; ?>" <?= $k['id_kategori'] == $produk['id_kategori'] ? 'selected' : ''; ?>>
                                    <?= $k['nama_kategori']; ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga (Rp)</label>
                                <input type="number" class="form-control" name="harga" value="<?= $produk['harga']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stok</label>
                                <input type="number" class="form-control" name="stok" value="<?= $produk['stok']; ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea class="form-control" name="deskripsi" rows="3"><?= $produk['deskripsi']; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gambar Produk</label>
                            <?php if($produk['gambar']): ?>
                            <div class="mb-2">
                                <img src="../assets/images/produk/<?= $produk['gambar']; ?>" style="width: 100px; height: 100px; object-fit: cover;" class="img-thumbnail">
                            </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" name="gambar" accept="image/*">
                            <small class="text-muted">Kosongkan jika tidak ingin ganti gambar</small>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="produk.php" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>