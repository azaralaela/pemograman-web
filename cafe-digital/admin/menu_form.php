<?php
session_start();
define('BASE_USER',  '../user');
define('BASE_ADMIN', '../admin');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdminLogin();

$id = (int)($_GET['id'] ?? 0);
$editMode = $id > 0;
$menu = ['id_kategori'=>'','nama_menu'=>'','deskripsi'=>'','harga'=>'','stok'=>0,'status'=>'tersedia','gambar'=>''];
$error = '';

if ($editMode) {
    $s = $pdo->prepare("SELECT * FROM menu WHERE id_menu=?"); $s->execute([$id]);
    $found = $s->fetch();
    if ($found) $menu = $found; else $editMode = false;
}

$kategoriList = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kategori = (int)$_POST['id_kategori'];
    $nama_menu   = sanitize(trim($_POST['nama_menu']));
    $deskripsi   = sanitize(trim($_POST['deskripsi']));
    $harga       = (float)$_POST['harga'];
    $stok        = (int)$_POST['stok'];
    $status      = $_POST['status'] === 'habis' ? 'habis' : 'tersedia';
    $gambarNama  = $menu['gambar'];

    if (!$nama_menu || !$id_kategori || $harga <= 0) {
        $error = 'Nama menu, kategori, dan harga wajib diisi dengan benar.';
    }

    if (!$error && !empty($_FILES['gambar']['name'])) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg','jpeg','png','webp','gif'])) {
            $error = 'Format gambar harus jpg, jpeg, png, webp, atau gif.';
        } else {
            $gambarNama = 'menu_' . time() . '.' . $ext;
            $tujuan = __DIR__ . '/../assets/menu/' . $gambarNama;
            if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $tujuan)) {
                $error = 'Gagal mengupload gambar. Pastikan folder assets/menu dapat ditulis.';
            }
        }
    }

    if (!$error) {
        if ($editMode) {
            $pdo->prepare("UPDATE menu SET id_kategori=?,nama_menu=?,deskripsi=?,harga=?,stok=?,status=?,gambar=? WHERE id_menu=?")
                ->execute([$id_kategori,$nama_menu,$deskripsi,$harga,$stok,$status,$gambarNama ?: 'default.jpg',$id]);
            $msg = 'Menu berhasil diperbarui.';
        } else {
            $pdo->prepare("INSERT INTO menu (id_kategori,nama_menu,deskripsi,harga,stok,status,gambar) VALUES (?,?,?,?,?,?,?)")
                ->execute([$id_kategori,$nama_menu,$deskripsi,$harga,$stok,$status,$gambarNama ?: 'default.jpg']);
            $msg = 'Menu berhasil ditambahkan.';
        }
        header('Location: menu.php?msg='.urlencode($msg)); exit;
    } else {
        $menu = compact('id_kategori','nama_menu','deskripsi','harga','stok','status') + ['gambar'=>$gambarNama];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $editMode?'Edit':'Tambah' ?> Menu — Admin</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-body">
<?php include 'partials/sidebar.php'; ?>
<main class="admin-content">
    <header class="admin-topbar">
        <h1><?= $editMode ? '✏️ Edit Menu' : '➕ Tambah Menu Baru' ?></h1>
        <a href="menu.php" class="btn btn-outline">← Kembali</a>
    </header>

    <?php if ($error): ?><div class="alert alert-error"><?= sanitize($error) ?></div><?php endif; ?>

    <div class="card form-card">
        <form method="POST" enctype="multipart/form-data">

            <div class="form-row-2">
                <div class="form-group">
                    <label>Nama Menu <span class="req">*</span></label>
                    <input type="text" name="nama_menu" value="<?= sanitize($menu['nama_menu']) ?>" required placeholder="mis. Mie Goreng Spesial">
                </div>
                <div class="form-group">
                    <label>Kategori <span class="req">*</span></label>
                    <select name="id_kategori" required>
                        <option value="">-- Pilih --</option>
                        <?php foreach ($kategoriList as $k): ?>
                        <option value="<?= $k['id_kategori'] ?>" <?= (string)$menu['id_kategori']===(string)$k['id_kategori']?'selected':'' ?>>
                            <?= sanitize($k['nama_kategori']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="3" placeholder="Ceritakan tentang menu ini..."><?= sanitize($menu['deskripsi']) ?></textarea>
            </div>

            <div class="form-row-3">
                <div class="form-group">
                    <label>Harga (Rp) <span class="req">*</span></label>
                    <input type="number" name="harga" value="<?= $menu['harga'] ?>" min="1" required placeholder="25000">
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" value="<?= $menu['stok'] ?>" min="0" required>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="tersedia" <?= $menu['status']==='tersedia'?'selected':'' ?>>✅ Tersedia</option>
                        <option value="habis"    <?= $menu['status']==='habis'?'selected':'' ?>>❌ Habis</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Gambar Menu</label>
                <?php $imgPath = __DIR__ . '/../assets/menu/' . $menu['gambar']; ?>
                <?php if (!empty($menu['gambar']) && $menu['gambar']!=='default.jpg' && file_exists($imgPath)): ?>
                    <div style="margin-bottom:8px">
                        <img src="../assets/menu/<?= sanitize($menu['gambar']) ?>" class="preview-img">
                        <small style="display:block;color:var(--kopi-700)">Gambar saat ini — upload baru untuk mengganti.</small>
                    </div>
                <?php endif; ?>
                <input type="file" name="gambar" accept="image/*">
                <small>Format: JPG, PNG, WebP, GIF (maks. 2MB)</small>
            </div>

            <div style="display:flex;gap:10px;margin-top:10px">
                <button type="submit" class="btn btn-primary">
                    <?= $editMode ? '💾 Simpan Perubahan' : '✅ Tambah Menu' ?>
                </button>
                <a href="menu.php" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</main>
</body>
</html>
