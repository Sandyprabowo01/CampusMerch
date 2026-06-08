<?php
// Navbar untuk halaman user
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">
            <i class="bi bi-shop"></i> CampusMerch
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="../index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="../index.php#katalog">Katalog</a></li>
            </ul>
            <?php
                // Hitung notifikasi belum dibaca
                $jml_notif = $conn->query("
                    SELECT COUNT(*) as jml FROM notifikasi 
                    WHERE id_user = " . $_SESSION['user_id'] . " AND status_notif = 'belum'
                ")->fetch_assoc()['jml'];
                ?>

                <li class="nav-item">
                    <a class="nav-link" href="pesanan_saya.php">
                        <i class="bi bi-bell"></i> 
                        Notification<?php if($jml_notif > 0): ?>
                            <span class="badge bg-danger"><?= $jml_notif; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="keranjang.php"><i class="bi bi-cart3"></i> Keranjang</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?= $_SESSION['nama']; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="pesanan_saya.php">Pesanan Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>