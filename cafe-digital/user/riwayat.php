<?php
session_start();
define('BASE_USER',  '../user');
define('BASE_ADMIN', '../admin');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

requireUserLogin(); // Halaman ini WAJIB login

$idUser = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT p.* FROM pesanan p
                        WHERE p.id_user = ?
                        ORDER BY p.tanggal_pesan DESC");
$stmt->execute([$idUser]);
$pesananList = $stmt->fetchAll();

function getDetail($pdo, $idPesanan) {
    $s = $pdo->prepare("SELECT d.jumlah, d.subtotal, m.nama_menu
                         FROM detail_pesanan d JOIN menu m ON m.id_menu = d.id_menu
                         WHERE d.id_pesanan = ?");
    $s->execute([$idPesanan]);
    return $s->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pesanan Saya — Cafe Digital</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include 'partials/navbar.php'; ?>

<main class="container">
    <h1 class="page-title">📋 Pesanan Saya</h1>

    <?php if (empty($pesananList)): ?>
        <div class="empty-state">
            <p>Belum ada pesanan. Yuk pesan sekarang!</p>
            <a href="menu.php" class="btn btn-primary">Lihat Menu</a>
        </div>
    <?php else: ?>
        <?php foreach ($pesananList as $p): ?>
        <div class="order-card">
            <div class="order-card-header">
                <span>Pesanan #<?= $p['id_pesanan'] ?>
                    — <?= date('d M Y, H:i', strtotime($p['tanggal_pesan'])) ?>
                </span>
                <span class="status-badge status-<?= $p['status_pesanan'] ?>">
                    <?= ucfirst($p['status_pesanan']) ?>
                </span>
            </div>
            <ul class="order-items">
                <?php foreach (getDetail($pdo, $p['id_pesanan']) as $d): ?>
                    <li><?= sanitize($d['nama_menu']) ?> ×<?= $d['jumlah'] ?>
                        <span style="float:right"><?= formatRupiah($d['subtotal']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px">
                <span>Meja: <strong><?= sanitize($p['no_meja'] ?: '-') ?></strong></span>
                <span>Total: <strong style="color:var(--terracotta-dark)"><?= formatRupiah($p['total_harga']) ?></strong></span>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</main>

<footer class="footer"><p>&copy; <?= date('Y') ?> Cafe Digital</p></footer>
</body>
</html>
