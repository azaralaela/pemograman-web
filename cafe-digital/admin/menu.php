<?php
session_start();
define('BASE_USER',  '../user');
define('BASE_ADMIN', '../admin');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdminLogin();

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    // Cek jika sudah ada di pesanan
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM detail_pesanan WHERE id_menu=?");
    $stmt->execute([$id]);
    if ($stmt->fetchColumn() > 0) {
        header('Location: menu.php?err='.urlencode('Menu tidak bisa dihapus karena sudah ada di data pesanan.')); exit;
    }
    $pdo->prepare("DELETE FROM menu WHERE id_menu=?")->execute([$id]);
    header('Location: menu.php?msg='.urlencode('Menu berhasil dihapus.')); exit;
}

$cari = trim($_GET['cari'] ?? '');
$idKat = (int)($_GET['kategori'] ?? 0);

$sql = "SELECT m.*, k.nama_kategori FROM menu m JOIN kategori k ON k.id_kategori=m.id_kategori WHERE 1=1";
$params = [];
if ($cari) { $sql .= " AND m.nama_menu LIKE ?"; $params[] = "%$cari%"; }
if ($idKat) { $sql .= " AND m.id_kategori=?"; $params[] = $idKat; }
$sql .= " ORDER BY k.nama_kategori, m.nama_menu";
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$menuList = $stmt->fetchAll();

$kategoriList = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
$msg = $_GET['msg'] ?? ''; $err = $_GET['err'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Kelola Menu — Admin</title><link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-body">
<?php include 'partials/sidebar.php'; ?>
<main class="admin-content">
    <header class="admin-topbar">
        <h1>🍽️ Kelola Menu</h1>
        <a href="menu_form.php" class="btn btn-primary">+ Tambah Menu</a>
    </header>

    <?php if ($msg): ?><div class="alert alert-success"><?= sanitize($msg) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-error"><?= sanitize($err) ?></div><?php endif; ?>

    <form method="GET" class="search-row">
        <input type="text" name="cari" placeholder="🔍 Cari nama menu..." value="<?= sanitize($cari) ?>">
        <select name="kategori">
            <option value="">Semua Kategori</option>
            <?php foreach ($kategoriList as $k): ?>
                <option value="<?= $k['id_kategori'] ?>" <?= $idKat==(int)$k['id_kategori']?'selected':'' ?>>
                    <?= sanitize($k['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
        <a href="menu.php" class="btn btn-outline">Reset</a>
    </form>

    <table class="table">
        <thead>
            <tr><th>Gambar</th><th>Nama Menu</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php if (empty($menuList)): ?>
            <tr><td colspan="7" class="empty-state">Tidak ada menu ditemukan.</td></tr>
        <?php endif; ?>
        <?php foreach ($menuList as $m): ?>
        <tr>
            <td>
                <?php $imgPath = __DIR__ . '/../assets/menu/' . $m['gambar']; ?>
                <?php if ($m['gambar'] && $m['gambar'] !== 'default.jpg' && file_exists($imgPath)): ?>
                    <img src="../assets/menu/<?= sanitize($m['gambar']) ?>" class="thumb" alt="">
                <?php else: ?>
                    <span class="thumb-placeholder">🍽️</span>
                <?php endif; ?>
            </td>
            <td><strong><?= sanitize($m['nama_menu']) ?></strong>
                <br><small style="color:var(--kopi-700)"><?= sanitize(mb_substr($m['deskripsi'],0,50)) ?>...</small>
            </td>
            <td><?= sanitize($m['nama_kategori']) ?></td>
            <td><?= formatRupiah($m['harga']) ?></td>
            <td><?= $m['stok'] ?></td>
            <td>
                <span class="status-badge <?= $m['status']==='tersedia' ? 'status-selesai' : 'status-dibatalkan' ?>">
                    <?= $m['status'] === 'tersedia' ? '✅ Tersedia' : '❌ Habis' ?>
                </span>
            </td>
            <td>
                <a href="menu_form.php?id=<?= $m['id_menu'] ?>" class="btn btn-sm btn-secondary">✏️ Edit</a>
                <a href="menu.php?hapus=<?= $m['id_menu'] ?>" class="btn btn-sm btn-danger"
                   onclick="return confirm('Hapus menu ini secara permanen?')">🗑️</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>
