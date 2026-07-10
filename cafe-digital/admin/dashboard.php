<?php
session_start();
define('BASE_USER',  '../user');
define('BASE_ADMIN', '../admin');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdminLogin();

$totalMenu     = $pdo->query("SELECT COUNT(*) FROM menu")->fetchColumn();
$totalUser     = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$pesananHariIni= $pdo->query("SELECT COUNT(*) FROM pesanan WHERE DATE(tanggal_pesan)=CURDATE()")->fetchColumn();
$pendapatanH   = $pdo->query("SELECT COALESCE(SUM(total_harga),0) FROM pesanan WHERE DATE(tanggal_pesan)=CURDATE() AND status_pesanan!='dibatalkan'")->fetchColumn();
$menunggu      = $pdo->query("SELECT COUNT(*) FROM pesanan WHERE status_pesanan='menunggu'")->fetchColumn();

$pesananTerbaru = $pdo->query(
    "SELECT p.id_pesanan, p.nama_pemesan, p.no_meja, p.total_harga, p.status_pesanan, p.tanggal_pesan
     FROM pesanan p ORDER BY p.tanggal_pesan DESC LIMIT 8"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard Admin — Cafe Digital</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-body">

<?php include 'partials/sidebar.php'; ?>

<main class="admin-content">
    <header class="admin-topbar">
        <h1>Dashboard</h1>
        <div class="admin-user-info">
            👤 <?= sanitize($_SESSION['admin_nama']) ?>
            <a href="logout.php" class="btn btn-sm btn-outline">Logout</a>
        </div>
    </header>

    <div class="stat-grid">
        <div class="stat-card" style="--stat-color:var(--terracotta)">
            <span class="stat-icon">🍽️</span>
            <div><p class="stat-number"><?= $totalMenu ?></p><p class="stat-label">Total Menu</p></div>
        </div>
        <div class="stat-card" style="--stat-color:#4D7EA8">
            <span class="stat-icon">👥</span>
            <div><p class="stat-number"><?= $totalUser ?></p><p class="stat-label">Pelanggan Terdaftar</p></div>
        </div>
        <div class="stat-card" style="--stat-color:var(--hijau-daun)">
            <span class="stat-icon">🧾</span>
            <div><p class="stat-number"><?= $pesananHariIni ?></p><p class="stat-label">Pesanan Hari Ini</p></div>
        </div>
        <div class="stat-card" style="--stat-color:var(--kuning-madu)">
            <span class="stat-icon">⏳</span>
            <div><p class="stat-number"><?= $menunggu ?></p><p class="stat-label">Menunggu Diproses</p></div>
        </div>
        <div class="stat-card" style="--stat-color:#8B5CF6">
            <span class="stat-icon">💰</span>
            <div><p class="stat-number"><?= formatRupiah($pendapatanH) ?></p><p class="stat-label">Pendapatan Hari Ini</p></div>
        </div>
    </div>

    <div class="section-header">
        <h2>Pesanan Terbaru</h2>
        <a href="pesanan.php" class="btn btn-secondary btn-sm">Lihat Semua →</a>
    </div>
    <table class="table">
        <thead>
            <tr><th>#</th><th>Pemesan</th><th>Meja</th><th>Total</th><th>Status</th><th>Waktu</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php if (empty($pesananTerbaru)): ?>
            <tr><td colspan="7" class="empty-state">Belum ada pesanan hari ini.</td></tr>
        <?php endif; ?>
        <?php foreach ($pesananTerbaru as $p): ?>
            <tr>
                <td>#<?= $p['id_pesanan'] ?></td>
                <td><?= sanitize($p['nama_pemesan']) ?></td>
                <td><?= sanitize($p['no_meja'] ?: '-') ?></td>
                <td><?= formatRupiah($p['total_harga']) ?></td>
                <td><span class="status-badge status-<?= $p['status_pesanan'] ?>"><?= ucfirst($p['status_pesanan']) ?></span></td>
                <td><?= date('d/m H:i', strtotime($p['tanggal_pesan'])) ?></td>
                <td><a href="pesanan.php?detail=<?= $p['id_pesanan'] ?>" class="btn btn-sm btn-secondary">Detail</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>

</body>
</html>
