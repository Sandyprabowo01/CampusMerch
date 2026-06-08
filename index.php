<?php
session_start();
include 'config/database.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusMerch - Official Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        :root { --primary: #E60E0E; --dark: #1a1a1a; --gray: #f5f5f5; --light: #ffffff; }
        body { background: var(--light); color: var(--dark); }
        
        .navbar { background: var(--light); box-shadow: 0 2px 10px rgba(0,0,0,0.08); position: sticky; top: 0; z-index: 1000; }
        .navbar-brand { font-weight: 800; font-size: 24px; color: var(--primary) !important; }
        .nav-link { font-weight: 500; color: var(--dark) !important; font-size: 14px; }
        .nav-link:hover { color: var(--primary) !important; }
        
        .hero {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                        url('assets/images/produk/hero.jpg') center/cover;
            height: 70vh; min-height: 500px;
            display: flex; align-items: center;
        }
        .hero h1 { font-size: 60px; font-weight: 800; color: white; line-height: 1.1; }
        .hero h1 span { color: var(--primary); }
        
        .banner { background: var(--dark); padding: 15px 0; }
        
        .kategori-card { background: var(--gray); border-radius: 12px; padding: 20px; text-align: center; transition: all 0.3s; cursor: pointer; border: 2px solid transparent; }
        .kategori-card:hover, .kategori-card.active { background: var(--primary); color: white; border-color: var(--primary); }
        
        .product-card { background: var(--light); border-radius: 8px; overflow: hidden; transition: all 0.3s; border: 1px solid #eee; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .product-img { height: 250px; background: #f8f8f8; display: flex; align-items: center; justify-content: center; position: relative; }
        .product-img img { width: 100%; height: 100%; object-fit: contain; padding: 20px; }
        .product-badge { position: absolute; top: 10px; left: 10px; background: var(--primary); color: white; padding: 4px 12px; font-size: 12px; font-weight: 600; border-radius: 4px; }
        .product-info { padding: 15px; }
        .product-title { font-weight: 600; font-size: 14px; margin-bottom: 5px; }
        .product-price { font-size: 18px; font-weight: 700; color: var(--primary); }
        
        .btn-erigo { background: var(--primary); color: white; font-weight: 600; padding: 10px 20px; border-radius: 6px; border: none; }
        .btn-erigo:hover { background: #cc0a0a; color: white; }
        
        .section-title { font-size: 24px; font-weight: 700; margin-bottom: 30px; }
        .section-title::after { content: ''; display: block; width: 40px; height: 4px; background: var(--primary); margin-top: 8px; }
        
        footer { background: var(--dark); color: white; padding: 50px 0 20px; }
        footer h5 { font-weight: 600; margin-bottom: 20px; }
        footer a { color: #999; text-decoration: none; display: block; margin-bottom: 10px; }
        footer a:hover { color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">CampusMerch</a>
        <div class="d-flex align-items-center gap-3">
            <a href="user/keranjang.php"><i class="bi bi-bag fs-5"></i></a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-person fs-5"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="user/pesanan_saya.php">Pesanan Saya</a></li>
                        <li><a class="dropdown-item" href="user/profile.php">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-dark btn-sm">Login</a>
                <a href="register.php" class="btn btn-erigo btn-sm">Daftar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="banner">
    <div class="container"><p class="text-center text-white mb-0"><i class="bi bi-truck"></i> FREE ONGKIR kampus | <i class="bi bi-gift"></i> Gratis sticker</p></div>
</div>

<section class="hero">
    <div class="container">
        <h1 class="text-white mb-4">STYLE<br><span>KAMPUSMU</span></h1>
        <p class="text-white-50 fs-5 mb-4">Koleksi merchandise resmi kampus. Hoodie, kaos, aksesori dan masih banyak lagi.</p>
        <a href="#katalog" class="btn btn-erigo btn-lg">BELANJA SEKARANG</a>
    </div>
</section>

<!-- LOGO SLIDER -->
<section class="py-4 bg-white">
    <div class="container">
        <h6 class="text-center text-muted mb-4">PRODUK CampusMerch UMSU</h6>
        <div style="overflow: hidden;">
            <div style="display: flex; width: calc(260px * 11); animation: slide 40s linear infinite;">
                <div style="width: 250px; text-align: center; flex-shrink: 0;"><img src="assets/images/produk/logo1.png" style="height: 150px; object-fit: contain;"></div>
                <div style="width: 250px; text-align: center; flex-shrink: 0;"><img src="assets/images/produk/logo2.png" style="height: 150px; object-fit: contain;"></div>
                <div style="width: 250px; text-align: center; flex-shrink: 0;"><img src="assets/images/produk/logo3.png" style="height: 150px; object-fit: contain;"></div>
                <div style="width: 250px; text-align: center; flex-shrink: 0;"><img src="assets/images/produk/logo4.png" style="height: 150px; object-fit: contain;"></div>
                <div style="width: 250px; text-align: center; flex-shrink: 0;"><img src="assets/images/produk/logo5.png" style="height: 150px; object-fit: contain;"></div>
                <div style="width: 70px; flex-shrink: 0;"></div>
                <div style="width: 250px; text-align: center; flex-shrink: 0;"><img src="assets/images/produk/logo1.png" style="height: 150px; object-fit: contain;"></div>
                <div style="width: 250px; text-align: center; flex-shrink: 0;"><img src="assets/images/produk/logo2.png" style="height: 150px; object-fit: contain;"></div>
                <div style="width: 250px; text-align: center; flex-shrink: 0;"><img src="assets/images/produk/logo3.png" style="height: 150px; object-fit: contain;"></div>
                <div style="width: 250px; text-align: center; flex-shrink: 0;"><img src="assets/images/produk/logo4.png" style="height: 150px; object-fit: contain;"></div>
                <div style="width: 250px; text-align: center; flex-shrink: 0;"><img src="assets/images/produk/logo5.png" style="height: 150px; object-fit: contain;"></div>
            </div>
        </div>
    </div>
</section>

<style>@keyframes slide { 0% { transform: translateX(0); } 100% { transform: translateX(calc(-260px * 5)); } }</style>

<section class="py-5">
    <div class="container">
        <div class="row g-3">
            <?php $kat = $conn->query("SELECT * FROM kategori"); while($k = $kat->fetch_assoc()): ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="?kategori=<?= $k['id_kategori']; ?>" class="text-decoration-none">
                    <div class="kategori-card <?= (isset($_GET['kategori']) && $_GET['kategori']==$k['id_kategori']) ? 'active' : ''; ?>">
                        <i class="bi bi-archive fs-4 d-block mb-2"></i><strong><?= $k['nama_kategori']; ?></strong>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section class="py-5 bg-light" id="katalog">
    <div class="container">
        <h2 class="section-title">PRODUK KAMI</h2>
        <div class="row g-4">
            <?php
            $where = " WHERE status = 'aktif'";
            if(isset($_GET['kategori']) && $_GET['kategori'] != 'all') { $where .= " AND id_kategori = " . $_GET['kategori']; }
            $query = $conn->query("SELECT * FROM produk" . $where);
            while($p = $query->fetch_assoc()):
            ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card">
                    <div class="product-img">
                        <?php if($p['gambar']): ?>
                        <img src="assets/images/produk/<?= $p['gambar']; ?>">
                        <?php else: ?><i class="bi bi-image fs-1 text-muted"></i><?php endif; ?>
                        <span class="product-badge">READY</span>
                    </div>
                    <div class="product-info">
                        <h6 class="product-title"><?= $p['nama_produk']; ?></h6>
                        <p class="product-price">Rp <?= number_format($p['harga'], 0, ',', '.'); ?></p>
                        <?php if($p['stok'] > 0): ?>
                        <div class="d-grid gap-2">
                            <!-- Keranjang -->
                            <form action="user/keranjang.php" method="POST">
                                <input type="hidden" name="tambah_keranjang" value="1">
                                <input type="hidden" name="id_produk" value="<?= $p['id_produk']; ?>">
                                <button type="submit" class="btn btn-outline-secondary w-100">Keranjang</button>
                            </form>

                            <!-- Beli Sekarang - LANGSUNG CHECKOUT -->
                            <form action="user/checkout.php" method="POST">
                                <input type="hidden" name="beli_direct" value="1">
                                <input type="hidden" name="id_produk" value="<?= $p['id_produk']; ?>">
                                <button type="submit" class="btn btn-primary w-100">Beli Sekarang</button>
                            </form>
                        </div>
                        <?php else: ?>
                        <button class="btn btn-secondary w-100" disabled>HABIS</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Tentang -->
<section id="tentang" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center section-title">TENTANG KAMI</h2>
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <p class="lead">CampusMerch adalah toko merchandise resmi kampus. Kami menyediakan berbagai produk berkualitas seperti hoodie, kaos, aksesori, dan masih banyak lagi untuk mahasiswa dan alumni.</p>
                <hr class="my-4">
                <div class="row">
                    <div class="col-4">
                        <h3 class="fw-bold text-primary">23+</h3>
                        <small>Produk</small>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold text-primary">1000+</h3>
                        <small>Mahasiswa</small>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold text-primary">4.9</h3>
                        <small>Rating</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="py-5">
    <div class="container">
        <div class="row">
            <!-- Kolom 1 -->
            <div class="col-md-4 mb-4">
                <h5 style="color: var(--primary); font-weight: 800;">CampusMerch</h5>
                <p class="text-white-50">Official merchandise kampus. Kualitas terbaik untuk mahasiswa dan alumni.</p>
                <div class="d-flex gap-3">
                    <a href="#"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="#"><i class="bi bi-whatsapp fs-5"></i></a>
                    <a href="#"><i class="bi bi-envelope fs-5"></i></a>
                </div>
            </div>
            
            <!-- Kolom 2 -->
            <div class="col-md-4 mb-4">
                <h5>PRODUK</h5>
                <a href="#">Apparel</a>
                <a href="#">Alat Tulis</a>
                <a href="#">Wadah Minum</a>
                <a href="#">Aksesori</a>
                <a href="#">Paket Wisuda</a>
            </div>
            
            <!-- Kolom 3 -->
            <div class="col-md-4 mb-4">
                <h5>HUBUNGI KAMI</h5>
                <p class="text-white-50 mb-1"><i class="bi bi-whatsapp"></i> 0895-4283-47285</p>
                <p class="text-white-50 mb-3"><i class="bi bi-envelope"></i> partnership@campusmerch.co.id</p>
                
                <h6 class="text-white mt-4 mb-2">Layanan Pengaduan Konsumen</h6>
                <p class="text-white-50 small mb-1">Direktorat Jenderal Perlindungan Konsumen</p>
                <p class="text-white-50 small mb-1">dan Tertib Niaga, Kemendag RI</p>
                <p class="text-white-50 small"><i class="bi bi-whatsapp"></i> 0853-1111-1010 (WhatsApp)</p>
                
                <h6 class="text-white mt-4 mb-2">Toko Offline</h6>
                <p class="text-white-50 small">
                    <strong>CampusMerch</strong><br>
                    Ruko Grand Galaxy City, Jl. Tembung No.96<br>
                    RT.001/RW.002, Bandar Setia<br>
                    Medan Tembung, Medan 17148
                </p>
            </div>
        </div>
        
        <hr class="my-4" style="border-color: #333;">
        
        <div class="text-center">
            <p class="text-white-50 mb-0">&copy; 2024 CampusMerch. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>