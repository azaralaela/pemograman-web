<?php
session_start();
define('BASE_USER',  '../user');
define('BASE_ADMIN', '../admin');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdminLogin();

$msg = '';

if (isset($_POST['tambah'])) {
    $nama = sanitize(trim($_POST['nama_kategori']));
    if ($nama) { $pdo->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)")->execute([$nama]); $msg='Kategori ditambahkan.'; }
}
if (isset($_POST['edit'])) {
    $id = (int)$_POST['id_kategori'];
    $nama = sanitize(trim($_POST['nama_kategori_edit']));
    if ($nama) { $pdo->prepare("UPDATE kategori SET nama_kategori=? WHERE id_kategori=?")->execute([$nama,$id]); $msg='Kategori diperbarui.'; }
}
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $cek = $pdo->prepare("SELECT COUNT(*) FROM menu WHERE id_kategori=?");
    $cek->execute([$id]);
    if ($cek->fetchColumn() > 0) {
        $msg = 'Tidak bisa dihapus: masih ada menu dalam kategori ini.';
    } else {
        $pdo->prepare("DELETE FROM kategori WHERE id_kategori=?")->execute([$id]);
        header('Location: kategori.php?msg='.urlencode('Kategori dihapus.')); exit;
    }
}
if (!empty($_GET['msg'])) $msg = $_GET['msg'];

$daftar = $pdo->query("SELECT k.*, COUNT(m.id_menu) jml FROM kategori k LEFT JOIN menu m ON m.id_kategori=k.id_kategori GROUP BY k.id_kategori ORDER BY k.nama_kategori")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Kategori — Admin</title><link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-body">
<?php include 'partials/sidebar.php'; ?>
<main class="admin-content">
    <header class="admin-topbar"><h1>🏷️ Kelola Kategori</h1></header>

    <?php if ($msg): ?><div class="alert alert-success"><?= sanitize($msg) ?></div><?php endif; ?>

    <div class="admin-two-col">
        <!-- Form tambah -->
        <div class="card">
            <h2>Tambah Kategori</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" placeholder="mis. Paket Hemat" required>
                </div>
                <button type="submit" name="tambah" class="btn btn-primary">+ Tambah</button>
            </form>
        </div>

        <!-- Tabel -->
        <div class="card">
            <h2>Daftar Kategori</h2>
            <table class="table">
                <thead><tr><th>Nama</th><th>Jml Menu</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($daftar as $k): ?>
                <tr>
                    <form method="POST" style="display:contents">
                    <input type="hidden" name="id_kategori" value="<?= $k['id_kategori'] ?>">
                    <td><input type="text" name="nama_kategori_edit" value="<?= sanitize($k['nama_kategori']) ?>" class="inline-input"></td>
                    <td><?= $k['jml'] ?></td>
                    <td>
                        <button type="submit" name="edit" class="btn btn-sm btn-secondary">Simpan</button>
                    </form>
                        <a href="kategori.php?hapus=<?= $k['id_kategori'] ?>" class="btn btn-sm btn-danger"
                           onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
