<?php
session_start();
define('BASE_USER',  '../user');
define('BASE_ADMIN', '../admin');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdminLogin();

$cari = trim($_GET['cari'] ?? '');
$sql = "SELECT u.*, COUNT(p.id_pesanan) jml_pesanan,
               COALESCE(SUM(p.total_harga),0) total_belanja
        FROM users u LEFT JOIN pesanan p ON p.id_user=u.id_user";
$params = [];
if ($cari) { $sql .= " WHERE u.nama LIKE ? OR u.email LIKE ?"; $params[] = "%$cari%"; $params[] = "%$cari%"; }
$sql .= " GROUP BY u.id_user ORDER BY u.created_at DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Data User — Admin</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-body">
<?php include 'partials/sidebar.php'; ?>
<main class="admin-content">
    <header class="admin-topbar">
        <h1>👥 Data Pelanggan Terdaftar</h1>
        <span class="badge-count"><?= count($users) ?> pengguna</span>
    </header>

    <form method="GET" class="search-row" style="margin-bottom:18px">
        <input type="text" name="cari" placeholder="🔍 Cari nama atau email..." value="<?= sanitize($cari) ?>">
        <button type="submit" class="btn btn-secondary">Cari</button>
        <?php if ($cari): ?><a href="users.php" class="btn btn-outline">Reset</a><?php endif; ?>
    </form>

    <table class="table">
        <thead>
            <tr><th>#</th><th>Nama</th><th>Email</th><th>No. HP</th><th>Pesanan</th><th>Total Belanja</th><th>Daftar Sejak</th></tr>
        </thead>
        <tbody>
        <?php if (empty($users)): ?>
            <tr><td colspan="7" class="empty-state">Belum ada pengguna terdaftar.</td></tr>
        <?php endif; ?>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id_user'] ?></td>
            <td><strong><?= sanitize($u['nama']) ?></strong></td>
            <td><?= sanitize($u['email']) ?></td>
            <td><?= sanitize($u['no_hp'] ?: '-') ?></td>
            <td><span class="badge" style="background:var(--kopi-500)"><?= $u['jml_pesanan'] ?></span></td>
            <td><?= formatRupiah($u['total_belanja']) ?></td>
            <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>
