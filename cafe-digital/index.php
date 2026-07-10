<?php
// index.php — Landing page, pilih masuk sebagai user atau admin
session_start();

// Deteksi base path (agar berjalan di subfolder maupun root)
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cafe Digital — Selamat Datang</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body class="landing-body">

<div class="landing-wrapper">
    <div class="landing-logo">☕</div>
    <h1 class="landing-title">Cafe Digital</h1>
    <p class="landing-sub">Sistem Pemesanan & Manajemen Cafe Modern</p>

    <div class="landing-cards">

        <div class="landing-card user-card">
            <div class="lcard-icon">🧑‍💻</div>
            <h2>Saya Pelanggan</h2>
            <p>Lihat menu, pesan makanan & minuman, dan lacak status pesanan kamu.</p>
            <a href="user/login.php" class="btn btn-primary btn-block">Masuk sebagai Pelanggan</a>
            <a href="user/register.php" class="btn btn-outline btn-block" style="margin-top:8px">Daftar Akun Baru</a>
            <hr class="lcard-divider">
            <a href="user/menu.php" class="lcard-guest">Lihat menu tanpa login →</a>
        </div>

        <div class="landing-card admin-card">
            <div class="lcard-icon">🛠️</div>
            <h2>Saya Admin</h2>
            <p>Kelola menu, kategori, dan pantau semua pesanan masuk dari pelanggan.</p>
            <a href="admin/login.php" class="btn btn-espresso btn-block">Masuk sebagai Admin</a>
        </div>

    </div>
</div>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> Cafe Digital — Dibuat dengan ☕ dan PHP</p>
</footer>

</body>
</html>
