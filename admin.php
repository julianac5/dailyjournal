<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION["username"];
$foto = $_SESSION["foto"] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Porsche Daily Journal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <style>
        body { background: #f4f5f7; color: #212529; }
        .navbar { background: #212529; }
        .hero { background: linear-gradient(120deg, #212529, #495057); color: white; border-radius: 18px; }
        .panel { border: 0; border-radius: 16px; box-shadow: 0 8px 24px rgba(0,0,0,.06); }
        .profile-icon {
            width: 64px; height: 64px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            background: #e9ecef; color: #212529; font-size: 1.8rem; overflow: hidden;
        }
        .profile-icon img { width: 100%; height: 100%; object-fit: cover; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="admin.php"><i class="bi bi-car-front-fill me-2"></i>Porsche Daily Journal</a>
        <a class="btn btn-outline-light btn-sm" href="logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
    </div>
</nav>

<main class="container py-5">
    <section class="hero p-4 p-md-5 mb-4">
        <span class="badge text-bg-light mb-3">ADMIN DASHBOARD</span>
        <h1 class="display-6 fw-bold">Selamat datang, <?= htmlspecialchars($username, ENT_QUOTES, "UTF-8") ?>!</h1>
        <p class="lead mb-0">Anda berhasil login ke halaman admin Porsche Daily Journal.</p>
    </section>

    <div class="row g-4">
        <div class="col-md-6">
            <section class="card panel h-100">
                <div class="card-body p-4">
                    <i class="bi bi-journal-text fs-2 text-secondary"></i>
                    <h2 class="h5 mt-3">Kelola Article</h2>
                    <p class="text-secondary">Tambah, lihat, ubah, dan hapus data artikel.</p>
                    <a href="article.php" class="btn btn-dark"><i class="bi bi-pencil-square me-2"></i>Buka Article</a>
                </div>
            </section>
        </div>
        <div class="col-md-6">
            <section class="card panel h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="profile-icon">
                            <?php if ($foto !== ""): ?>
                                <img src="<?= htmlspecialchars($foto, ENT_QUOTES, "UTF-8") ?>" alt="Foto pengguna">
                            <?php else: ?>
                                <i class="bi bi-person-fill"></i>
                            <?php endif; ?>
                        </div>
                        <div>
                            <h2 class="h5 mb-1">Informasi Akun</h2>
                            <span class="text-secondary">Pengguna yang sedang login</span>
                        </div>
                    </div>
                    <p class="mb-1"><strong>Username:</strong> <?= htmlspecialchars($username, ENT_QUOTES, "UTF-8") ?></p>
                    <p class="mb-0"><strong>Status:</strong> <span class="badge text-bg-success">Login</span></p>
                </div>
            </section>
        </div>
        <div class="col-md-6">
            <section class="card panel h-100">
                <div class="card-body p-4">
                    <i class="bi bi-journal-richtext fs-2 text-secondary"></i>
                    <h2 class="h5 mt-3">Halaman Website</h2>
                    <p class="text-secondary">Buka halaman Porsche Daily Journal.</p>
                    <a href="index 1.html" class="btn btn-dark"><i class="bi bi-box-arrow-up-right me-2"></i>Buka Website</a>
                </div>
            </section>
        </div>
    </div>

    <div class="d-flex justify-content-end mt-4">
        <a href="logout.php" class="btn btn-outline-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar dari Akun</a>
    </div>
</main>
</body>
</html>
