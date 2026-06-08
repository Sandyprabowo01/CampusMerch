<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['user_id'];
$alamat = $_POST['alamat'];
$metode = $_POST['metode'];
$catatan = $_POST['catatan'] ?? '';
$total = $_POST['total'];

// Insert pesanan
$conn->query("INSERT INTO pesanan (id_user, total_harga, status, catatan, alamat_kirim, metode_pembayaran) VALUES ($id_user, $total, 'menunggu', '$catatan', '$alamat', '$metode')");
$id_pesanan = $conn->insert_id;

// Insert detail & kurang stok
$keranjang = $conn->query("SELECT * FROM keranjang WHERE id_user = $id_user");
while($k = $keranjang->fetch_assoc()) {
    $harga = $conn->query("SELECT harga FROM produk WHERE id_produk = " . $k['id_produk'])->fetch_assoc();
    $conn->query("INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga_saat_pesan) VALUES ($id_pesanan, " . $k['id_produk'] . ", " . $k['jumlah'] . ", " . $harga['harga'] . ")");
    $conn->query("UPDATE produk SET stok = stok - " . $k['jumlah'] . " WHERE id_produk = " . $k['id_produk']);
}

// Hapus keranjang
$conn->query("DELETE FROM keranjang WHERE id_user = $id_user");

header("Location: pesanan_saya.php?berhasil=1");
exit;
?>