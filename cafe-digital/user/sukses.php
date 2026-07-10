<?php
session_start();
define('BASE_USER',  '../user');
define('BASE_ADMIN', '../admin');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT p.*, GROUP_CONCAT(CONCAT(m.nama_menu,' x',d.jumlah) SEPARATOR ', ') AS items
                        FROM pesanan p
                        LEFT JOIN detail_pesanan d ON d.id_pesanan = p.id_pesanan
                        LEFT JOIN menu m ON m.id_menu = d.id_menu
                        WHERE p.id_pesanan = ? GROUP BY p.id_pesanan");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) { header('Location: menu.php'); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pesanan Berhasil — Cafe Digital</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include 'partials/navbar.php'; ?>
<main class="container">
<div class="success-box">
    <div class="success-icon">🎉</div>
    <h1>Pesanan Masuk!</h1>
    <p>Terima kasih, <strong><?= sanitize($p['nama_pemesan']) ?></strong>. Pesananmu sedang diproses dapur kami.</p>
    <table class="table" style="margin:20px 0;text-align:left">
        <tr><th>No. Pesanan</th><td><strong>#<?= $p['id_pesanan'] ?></strong></td></tr>
        <tr><th>Item</th><td><?= sanitize($p['items']) ?></td></tr>
        <tr><th>Meja</th><td><?= sanitize($p['no_meja'] ?: '-') ?></td></tr>
        <tr><th>Total</th><td><strong><?= formatRupiah($p['total_harga']) ?></strong></td></tr>
        <tr><th>Status</th>
            <td><span class="status-badge status-menunggu">⏳ Menunggu</span></td></tr>
    </table>
    <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
        <a href="menu.php" class="btn btn-primary">🍽️ Pesan Lagi</a>
        <?php if (isUserLoggedIn()): ?>
        <a href="riwayat.php" class="btn btn-secondary">📋 Riwayat Saya</a>
        <?php endif; ?>
    </div>
</div>
</main>
<footer class="footer"><p>&copy; <?= date('Y') ?> Cafe Digital</p></footer>
</body>
</html>
