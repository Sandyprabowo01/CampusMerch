<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['user_id'];

// Update profile
if(isset($_POST['update'])) {
    $nama = $_POST['nama_lengkap'];
    $no_hp = $_POST['no_hp'];
    
    $stmt = $conn->prepare("UPDATE users SET nama_lengkap = ?, no_hp = ? WHERE id_user = ?");
    $stmt->bind_param("ssi", $nama, $no_hp, $id_user);
    
    if($stmt->execute()) {
        $_SESSION['nama'] = $nama;
        $success = "Profile berhasil diupdate!";
    } else {
        $error = "Gagal update!";
    }
}

// Ambil data user
$user = $conn->query("SELECT * FROM users WHERE id_user = $id_user")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - CampusMerch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .profile-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            height: 150px;
        }
        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 5px solid white;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #adb5bd;
            margin-top: -60px;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Header -->
            <div class="card mb-4">
                <div class="profile-header"></div>
                <div class="text-center">
                    <div class="profile-img mx-auto">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h4 class="mt-3"><?= $user['nama_lengkap']; ?></h4>
                    <p class="text-muted"><?= $user['email']; ?></p>
                </div>
            </div>
            
            <!-- Form Update -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person-gear"></i> Edit Profile</h5>
                </div>
                <div class="card-body">
                    <?php if(isset($success)): ?>
                    <div class="alert alert-success"><?= $success; ?></div>
                    <?php endif; ?>
                    
                    <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?= $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama_lengkap" value="<?= $user['nama_lengkap']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?= $user['email']; ?>" disabled>
                            <small class="text-muted">Email tidak bisa diubah</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="text" class="form-control" name="no_hp" value="<?= $user['no_hp']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Anggota sejak</label>
                            <input type="text" class="form-control" value="<?= date('d F Y', strtotime($user['tanggal_daftar'])); ?>" disabled>
                        </div>
                        <button type="submit" name="update" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>