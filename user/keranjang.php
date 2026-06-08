<?php
session_start();
include '../config/database.php';

// Cek login
if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['user_id'];

// ============================================
// BELI SEKARANG - Langsung Checkout!
// ============================================
if(isset($_POST['beli_sekarang'])) {
    $id_produk = (int)$_POST['id_produk'];
    $jumlah = 1;
    
    $produk = $conn->query("SELECT * FROM produk WHERE id_produk = $id_produk")->fetch_assoc();
    
    if($produk && $produk['stok'] > 0) {
        $harga = $produk['harga'];
        $total = $harga * $jumlah;
        
        $conn->query("INSERT INTO pesanan (id_user, total_harga, status) VALUES ($id_user, $total, 'menunggu')");
        $id_pesanan = $conn->insert_id;
        
        $conn->query("INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga_saat_pesan) VALUES ($id_pesanan, $id_produk, $jumlah, $harga)");
        
        $conn->query("UPDATE produk SET stok = stok - $jumlah WHERE id_produk = $id_produk");
        
        header("Location: pesanan_saya.php?pesanan=yes");
        exit;
    }
}

// ============================================
// TAMBAH KE KERANJANG
// ============================================
if(isset($_POST['tambah_keranjang'])) {
    $id_produk = (int)$_POST['id_produk'];
    $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 1;
    
    // Cek stok
    $p = $conn->query("SELECT stok FROM produk WHERE id_produk = $id_produk")->fetch_assoc();
    
    if($jumlah > $p['stok']) {
        $error = "Stok tidak cukup!";
    } else {
        // Cek sudah ada di keranjang
        $cek = $conn->query("SELECT * FROM keranjang WHERE id_user = $id_user AND id_produk = $id_produk");
        
        if($cek->num_rows > 0) {
            $k = $cek->fetch_assoc();
            $conn->query("UPDATE keranjang SET jumlah = jumlah + $jumlah WHERE id_keranjang = " . $k['id_keranjang']);
        } else {
            $conn->query("INSERT INTO keranjang (id_user, id_produk, jumlah) VALUES ($id_user, $id_produk, $jumlah)");
        }
        
        header("Location: keranjang.php");
        exit;
    }
}

// ============================================
// HAPUS DARI KERANJANG
// ============================================
if(isset($_GET['hapus'])) {
    $conn->query("DELETE FROM keranjang WHERE id_keranjang = " . (int)$_GET['hapus'] . " AND id_user = $id_user");
    header("Location: keranjang.php");
    exit;
}

// ============================================
// UPDATE JUMLAH
// ============================================
if(isset($_POST['update_jumlah'])) {
    foreach($_POST['jumlah'] as $id => $jml) {
        if($jml > 0) {
            $conn->query("UPDATE keranjang SET jumlah = $jml WHERE id_keranjang = " . (int)$id . " AND id_user = $id_user");
        }
    }
    header("Location: keranjang.php");
    exit;
}

// ============================================
// CHECKOUT / PESAN SEKARANG
// ============================================
if(isset($_POST['checkout'])) {
    $catatan = $_POST['catatan'] ?? '';
    $alamat = $_POST['alamat_kirim'] ?? '';
    
    // Hitung total
    $result = $conn->query("SELECT k.jumlah, p.harga FROM keranjang k JOIN produk p ON k.id_produk = p.id_produk WHERE k.id_user = $id_user");
    $total = 0;
    while($r = $result->fetch_assoc()) {
        $total += $r['jumlah'] * $r['harga'];
    }
    
    // Insert pesanan
    $conn->query("INSERT INTO pesanan (id_user, total_harga, status, catatan) VALUES ($id_user, $total, 'menunggu', '$catatan')");
    $id_pesanan = $conn->insert_id;
    
    // Insert detail & kurang stok
    $result = $conn->query("SELECT k.id_produk, k.jumlah, p.harga FROM keranjang k JOIN produk p ON k.id_produk = p.id_produk WHERE k.id_user = $id_user");
    while($r = $result->fetch_assoc()) {
        $conn->query("INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga_saat_pesan) VALUES ($id_pesanan, " . $r['id_produk'] . ", " . $r['jumlah'] . ", " . $r['harga'] . ")");
        $conn->query("UPDATE produk SET stok = stok - " . $r['jumlah'] . " WHERE id_produk = " . $r['id_produk']);
    }
    
    // Hapus keranjang
    $conn->query("DELETE FROM keranjang WHERE id_user = $id_user");
    
    header("Location: pesanan_saya.php?berhasil=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - CampusMerch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-cart3"></i> Keranjang Belanja</h2>
    
    <?php if(isset($error)): ?>
    <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>
    
    <form method="POST">
    <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead class="table-primary">
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("
                    SELECT k.id_keranjang, k.id_produk, k.jumlah, p.nama_produk, p.harga, p.gambar
                    FROM keranjang k
                    JOIN produk p ON k.id_produk = p.id_produk
                    WHERE k.id_user = $id_user
                ");
                
                $total = 0;
                while($row = $result->fetch_assoc()):
                    $subtotal = $row['jumlah'] * $row['harga'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td><strong><?= $row['nama_produk']; ?></strong></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td style="width: 120px;">
                        <input type="number" class="form-control" name="jumlah[<?= $row['id_keranjang']; ?>]" value="<?= $row['jumlah']; ?>" min="1">
                    </td>
                    <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                    <td>
                        <a href="keranjang.php?hapus=<?= $row['id_keranjang']; ?>" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
                
                <?php if($result->num_rows == 0): ?>
                <tr><td colspan="5" class="text-center text-muted">Keranjang kosong</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if($result->num_rows > 0): ?>
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5>Catatan</h5>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Catatan..."></textarea>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5>Total</h5>
                    <h3 class="text-primary mb-3">Rp <?= number_format($total, 0, ',', '.'); ?></h3>
                    <button type="submit" name="update_jumlah" class="btn btn-outline-secondary">Update</button>
<a href="checkout.php" class="btn btn-primary">Pesan Sekarang</a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    </form>
    
    <div class="mt-3">
        <a href="../index.php" class="btn btn-link">&larr; Belanja Lagi</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>