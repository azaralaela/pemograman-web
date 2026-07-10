<?php
session_start();
define('BASE_USER',  '../user');
define('BASE_ADMIN', '../admin');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdminLogin();

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id     = (int)$_POST['id_pesanan'];
    $status = $_POST['status_pesanan'];
    $allowed = ['menunggu','diproses','selesai','dibatalkan'];
    if (in_array($status, $allowed)) {
        $pdo->prepare("UPDATE pesanan SET status_pesanan=? WHERE id_pesanan=?")->execute([$status,$id]);
    }
    header('Location: pesanan.php?msg='.urlencode('Status pesanan diperbarui.')); exit;
}

// Hapus pesanan
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $pdo->prepare("DELETE FROM pesanan WHERE id_pesanan=?")->execute([$id]);
    header('Location: pesanan.php?msg='.urlencode('Pesanan dihapus.')); exit;
}

$filterStatus = $_GET['status'] ?? '';
$cari = trim($_GET['cari'] ?? '');

$sql = "SELECT p.* FROM pesanan p WHERE 1=1";
$params = [];
if ($filterStatus) { $sql .= " AND p.status_pesanan=?"; $params[] = $filterStatus; }
if ($cari) { $sql .= " AND (p.nama_pemesan LIKE ? OR p.no_meja LIKE ?)"; $params[] = "%$cari%"; $params[] = "%$cari%"; }
$sql .= " ORDER BY p.tanggal_pesan DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$pesananList = $stmt->fetchAll();

function getDetailPesanan($pdo, $id) {
    $s = $pdo->prepare("SELECT d.*, m.nama_menu FROM detail_pesanan d JOIN menu m ON m.id_menu=d.id_menu WHERE d.id_pesanan=?");
    $s->execute([$id]);
    return $s->fetchAll();
}

$msg = $_GET['msg'] ?? '';
$detailOpen = (int)($_GET['detail'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Kelola Pesanan — Admin</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-body">
<?php include 'partials/sidebar.php'; ?>
<main class="admin-content">
    <header class="admin-topbar"><h1>🧾 Kelola Pesanan</h1></header>

    <?php if ($msg): ?><div class="alert alert-success"><?= sanitize($msg) ?></div><?php endif; ?>

    <div class="filter-bar" style="margin-bottom:14px">
        <a href="pesanan.php" class="filter-chip <?= $filterStatus===''?'active':'' ?>">Semua</a>
        <?php foreach (['menunggu'=>'⏳','diproses'=>'🔄','selesai'=>'✅','dibatalkan'=>'❌'] as $s => $ico): ?>
        <a href="pesanan.php?status=<?= $s ?><?= $cari?'&cari='.urlencode($cari):'' ?>"
           class="filter-chip <?= $filterStatus===$s?'active':'' ?>"><?= $ico ?> <?= ucfirst($s) ?></a>
        <?php endforeach; ?>
    </div>

    <form method="GET" class="search-row" style="margin-bottom:18px">
        <?php if ($filterStatus): ?><input type="hidden" name="status" value="<?= sanitize($filterStatus) ?>"><?php endif; ?>
        <input type="text" name="cari" placeholder="🔍 Cari nama/meja..." value="<?= sanitize($cari) ?>">
        <button type="submit" class="btn btn-secondary">Cari</button>
        <?php if ($cari): ?><a href="pesanan.php<?= $filterStatus?'?status='.$filterStatus:'' ?>" class="btn btn-outline">✕</a><?php endif; ?>
    </form>

    <?php if (empty($pesananList)): ?>
        <div class="empty-state"><p>Tidak ada pesanan ditemukan.</p></div>
    <?php endif; ?>

    <?php foreach ($pesananList as $p): ?>
    <div class="order-card <?= $detailOpen===$p['id_pesanan'] ? 'order-card-open' : '' ?>">
        <div class="order-card-header">
            <div>
                <strong>#<?= $p['id_pesanan'] ?></strong> &mdash;
                <?= sanitize($p['nama_pemesan']) ?>
                <?php if ($p['no_meja']): ?> · Meja <strong><?= sanitize($p['no_meja']) ?></strong><?php endif; ?>
                <br>
                <small style="color:var(--kopi-700)"><?= date('d M Y, H:i', strtotime($p['tanggal_pesan'])) ?></small>
            </div>
            <span class="status-badge status-<?= $p['status_pesanan'] ?>"><?= ucfirst($p['status_pesanan']) ?></span>
        </div>

        <!-- Detail item -->
        <ul class="order-items">
        <?php foreach (getDetailPesanan($pdo, $p['id_pesanan']) as $d): ?>
            <li>
                <?= sanitize($d['nama_menu']) ?> ×<?= $d['jumlah'] ?>
                <span class="item-subtotal"><?= formatRupiah($d['subtotal']) ?></span>
            </li>
        <?php endforeach; ?>
        </ul>

        <div class="order-footer">
            <span>Total: <strong style="color:var(--terracotta-dark)"><?= formatRupiah($p['total_harga']) ?></strong></span>
            <?php if ($p['no_hp']): ?>
            <span>HP: <?= sanitize($p['no_hp']) ?></span>
            <?php endif; ?>
        </div>

        <div class="order-actions">
            <form method="POST" class="form-inline">
                <input type="hidden" name="id_pesanan" value="<?= $p['id_pesanan'] ?>">
                <label style="font-size:.82rem;font-weight:600">Ubah Status:</label>
                <select name="status_pesanan">
                    <option value="menunggu"   <?= $p['status_pesanan']==='menunggu'?'selected':'' ?>>⏳ Menunggu</option>
                    <option value="diproses"   <?= $p['status_pesanan']==='diproses'?'selected':'' ?>>🔄 Diproses</option>
                    <option value="selesai"    <?= $p['status_pesanan']==='selesai'?'selected':'' ?>>✅ Selesai</option>
                    <option value="dibatalkan" <?= $p['status_pesanan']==='dibatalkan'?'selected':'' ?>>❌ Dibatalkan</option>
                </select>
                <button type="submit" name="update_status" class="btn btn-sm btn-secondary">Update</button>
            </form>
            <a href="pesanan.php?hapus=<?= $p['id_pesanan'] ?><?= $filterStatus?'&status='.$filterStatus:'' ?>"
               class="btn btn-sm btn-danger"
               onclick="return confirm('Hapus pesanan #<?= $p['id_pesanan'] ?> secara permanen?')">🗑️ Hapus</a>
        </div>
    </div>
    <?php endforeach; ?>
</main>
</body>
</html>
