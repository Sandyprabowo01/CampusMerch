<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['user_id'];

if(isset($_POST['beli_direct'])) {
    $id_produk = (int)$_POST['id_produk'];
    $produk = $conn->query("SELECT * FROM produk WHERE id_produk = $id_produk")->fetch_assoc();
    if(!$produk || $produk['stok'] < 1) {
        echo "<script>alert('Stok habis!'); window.history.back();</script>";
        exit;
    }
    $items = [$produk];
    $total = $produk['harga'];
    $satu_produk = true;
} else {
    $q = $conn->query("SELECT k.*, p.nama_produk, p.harga FROM keranjang k JOIN produk p ON k.id_produk = p.id_produk WHERE k.id_user = $id_user");
    $items = [];
    $total = 0;
    $satu_produk = false;
    while($r = $q->fetch_assoc()) {
        $total += $r['jumlah'] * $r['harga'];
        $items[] = $r;
    }
}

if(isset($_POST['checkout'])) {
    $alamat = addslashes($_POST['alamat']);
    $catatan = addslashes($_POST['catatan']);
    $metode = $_POST['metode'];
    
    $conn->query("INSERT INTO pesanan (id_user, total_harga, status, catatan, alamat_kirim, metode_pembayaran) VALUES ($id_user, $total, 'menunggu', '$catatan', '$alamat', '$metode')");
    $id_pesan = $conn->insert_id;
    
    if($satu_produk) {
        $conn->query("INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga_saat_pesan) VALUES ($id_pesan, $id_produk, 1, $total)");
        $conn->query("UPDATE produk SET stok = stok - 1 WHERE id_produk = $id_produk");
    } else {
        $q = $conn->query("SELECT * FROM keranjang WHERE id_user = $id_user");
        while($r = $q->fetch_assoc()) {
            $conn->query("INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga_saat_pesan) VALUES ($id_pesan, ".$r['id_produk'].", ".$r['jumlah'].", (SELECT harga FROM produk WHERE id_produk = ".$r['id_produk']."))");
            $conn->query("UPDATE produk SET stok = stok - ".$r['jumlah']." WHERE id_produk = ".$r['id_produk']);
        }
        $conn->query("DELETE FROM keranjang WHERE id_user = $id_user");
    }
    
    header("Location: pesanan_saya.php?berhasil=1");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">
    <h2>Checkout</h2>
    
    <form method="POST">
    <table class="table table-bordered">
        <thead class="table-primary">
            <tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Total</th></tr>
        </thead>
        <tbody>
            <?php
            foreach($items as $r) {
                $sub = $r['harga'];
                $jm = 1;
                if(!$satu_produk) { $sub = $r['jumlah'] * $r['harga']; $jm = $r['jumlah']; }
                echo "<tr><td>".$r['nama_produk']."</td><td>Rp ".number_format($r['harga'])."</td><td>".$jm."</td><td>Rp ".number_format($sub)."</td></tr>";
            }
            if(count($items) == 0) echo "<tr><td colspan=4 class='text-center'>Tidak ada produk</td></tr>";
            ?>
        </tbody>
    </table>
    
    <?php if(count($items) > 0): ?>
    <?php if($satu_produk): ?>
    <input type="hidden" name="beli_direct" value="1">
    <input type="hidden" name="id_produk" value="<?php echo $id_produk; ?>">
    <?php endif; ?>
    
    <div class="row mt-4">
        <div class="col-md-6">
            <label><strong>Alamat</strong></label>
            <textarea name="alamat" class="form-control" rows="4" required></textarea>
        </div>
        
        <div class="col-md-6">
            <label><strong>Pembayaran</strong></label>
            
            <div class="form-check mb-2">
                <input type="radio" name="metode" value="COD" checked> <strong>💵 COD</strong>
            </div>
            <div class="form-check mb-2">
                <input type="radio" name="metode" value="BRI - 901308219526"> <strong>🏦 BRI</strong> - 9013-0821-9526
            </div>
            <div class="form-check mb-2">
                <input type="radio" name="metode" value="BCA - 901308219526"> <strong>🏦 BCA</strong> - 9013-0821-9526
            </div>
            <div class="form-check mb-2">
                <input type="radio" name="metode" value="MANDIRI - 901308219526"> <strong>🏦 MANDIRI</strong> - 9013-0821-9526
            </div>
            <div class="form-check mb-2">
                <input type="radio" name="metode" value="QRIS" onClick="document.getElementById('boxQRIS').style.display='block';document.getElementById('boxEwallet').style.display='none';"> <strong>🖼️ QRIS (Klik untuk lihat)</strong>
            </div>
            <div id="boxQRIS" style="border:2px solid #28a745; border-radius:10px; padding:15px; margin-top:10px; text-align:center; background:#f0fff0;">
                <strong>Scan QRIS CampusMerch</strong><br>
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=CampusMerch" style="margin-top:10px;">
            </div>
            
            <div class="form-check mb-2">
                <input type="radio" name="metode" value="DANA - 0895428347285" onClick="document.getElementById('boxQRIS').style.display='none';document.getElementById('boxEwallet').style.display='block';"> <strong>📱 DANA</strong>
            </div>
            <div class="form-check mb-2">
                <input type="radio" name="metode" value="OVO - 0895428347285" onClick="document.getElementById('boxQRIS').style.display='none';document.getElementById('boxEwallet').style.display='block';"> <strong>📱 OVO</strong>
            </div>
            <div class="form-check mb-2">
                <input type="radio" name="metode" value="GoPay - 0895428347285" onClick="document.getElementById('boxQRIS').style.display='none';document.getElementById('boxEwallet').style.display='block';"> <strong>📱 GoPay</strong>
            </div>
            <div id="boxEwallet" style="display:none; border:2px solid #28a745; border-radius:10px; padding:15px; margin-top:10px;">
                <strong>Hubungi:</strong> 0895-4283-47285<br>
                <strong>Atas Nama:</strong> CampusMerch
            </div>
            
            <h3 class="mt-3">Total: Rp <?php echo number_format($total); ?></h3>
            <button type="submit" name="checkout" class="btn btn-danger w-100 btn-lg">Pesan Sekarang</button>
        </div>
    </div>
    <?php endif; ?>
    </form>
</div>

</body>
</html>