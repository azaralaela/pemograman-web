<?php
session_start();
define('BASE_USER',  '../user');
define('BASE_ADMIN', '../admin');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isset($_SESSION['keranjang'])) $_SESSION['keranjang'] = [];

// Hapus 1 item
if (isset($_GET['hapus'])) {
    unset($_SESSION['keranjang'][(int)$_GET['hapus']]);
    header('Location: keranjang.php'); exit;
}

// Kosongkan semua
if (isset($_GET['kosongkan'])) {
    $_SESSION['keranjang'] = [];
    header('Location: keranjang.php'); exit;
}

// Update jumlah
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach ($_POST['jumlah'] as $id => $jml) {
        $jml = max(1, (int)$jml);
        if (isset($_SESSION['keranjang'][$id])) {
            $_SESSION['keranjang'][$id]['jumlah'] = $jml;
        }
    }
    header('Location: keranjang.php?ok=update'); exit;
}

// Checkout — simpan ke database
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    if (empty($_SESSION['keranjang'])) {
        $error = 'Keranjang masih kosong.';
    } else {
        $nama  = sanitize(trim($_POST['nama_pemesan']));
        $meja  = sanitize(trim($_POST['no_meja']));
        $no_hp = sanitize(trim($_POST['no_hp']));

        if (!$nama) {
            $error = 'Nama pemesan wajib diisi.';
        } else {
            try {
                $pdo->beginTransaction();
                $total = 0;
                foreach ($_SESSION['keranjang'] as $item) {
                    $total += $item['harga'] * $item['jumlah'];
                }

                $idUser = $_SESSION['user_id'] ?? null;
                $stmt = $pdo->prepare("INSERT INTO pesanan (id_user, nama_pemesan, no_meja, no_hp, total_harga)
                                       VALUES (?,?,?,?,?)");
                $stmt->execute([$idUser, $nama, $meja, $no_hp, $total]);
                $idPesanan = $pdo->lastInsertId();

                $stmtD = $pdo->prepare("INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, subtotal)
                                        VALUES (?,?,?,?)");
                foreach ($_SESSION['keranjang'] as $id_menu => $item) {
                    $subtotal = $item['harga'] * $item['jumlah'];
                    $stmtD->execute([$idPesanan, $id_menu, $item['jumlah'], $subtotal]);
                }

                $pdo->commit();
                $_SESSION['keranjang'] = [];
                header('Location: sukses.php?id=' . $idPesanan); exit;

            } catch (Exception $e) {
                $pdo->rollBack();
                $error = 'Gagal menyimpan pesanan: ' . $e->getMessage();
            }
        }
    }
}

$total = 0;
foreach ($_SESSION['keranjang'] as $item) {
    $total += $item['harga'] * $item['jumlah'];
}
$namaDefault = isUserLoggedIn() ? $_SESSION['user_nama'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Keranjang — Cafe Digital</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<main class="container">
    <h1 class="page-title">🛒 Keranjang Belanja</h1>

    <?php if (!empty($_GET['ok'])): ?>
        <div class="alert alert-success">Keranjang berhasil diperbarui.</div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>

    <?php if (empty($_SESSION['keranjang'])): ?>
        <div class="empty-state">
            <p>🛒 Keranjangmu masih kosong.</p>
            <a href="menu.php" class="btn btn-primary">Lihat Menu</a>
        </div>
    <?php else: ?>

    <div class="cart-layout">
        <!-- Tabel item -->
        <div class="cart-items">
            <form method="POST">
                <table class="table">
                    <thead>
                        <tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($_SESSION['keranjang'] as $id => $item): ?>
                        <tr>
                            <td><strong><?= sanitize($item['nama_menu']) ?></strong></td>
                            <td><?= formatRupiah($item['harga']) ?></td>
                            <td>
                                <div class="qty-row qty-sm">
                                    <button type="button" class="qty-btn" onclick="ubahQty(this,-1)">−</button>
                                    <input type="number" name="jumlah[<?= $id ?>]" value="<?= $item['jumlah'] ?>" min="1" class="qty-input">
                                    <button type="button" class="qty-btn" onclick="ubahQty(this,1)">+</button>
                                </div>
                            </td>
                            <td><?= formatRupiah($item['harga'] * $item['jumlah']) ?></td>
                            <td>
                                <a href="keranjang.php?hapus=<?= $id ?>" class="btn-link-danger"
                                   onclick="return confirm('Hapus item ini?')">🗑️</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" style="text-align:right;font-weight:700">Total</td>
                            <td colspan="2" style="font-weight:700;color:var(--terracotta-dark)"><?= formatRupiah($total) ?></td>
                        </tr>
                    </tfoot>
                </table>
                <div style="display:flex;gap:10px;margin-bottom:20px">
                    <button type="submit" name="update" class="btn btn-secondary">🔄 Perbarui Jumlah</button>
                    <a href="keranjang.php?kosongkan=1" class="btn btn-outline"
                       onclick="return confirm('Kosongkan semua keranjang?')">Kosongkan</a>
                </div>
            </form>
        </div>

        <!-- Form checkout -->
        <div class="checkout-box">
            <h2>Data Pemesan</h2>
            <?php if (!isUserLoggedIn()): ?>
                <div class="alert alert-info">
                    💡 <a href="login.php">Login</a> untuk menyimpan riwayat pesanan secara otomatis.
                </div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Nama Pemesan <span class="req">*</span></label>
                    <input type="text" name="nama_pemesan" value="<?= sanitize($namaDefault) ?>" required placeholder="Nama kamu">
                </div>
                <div class="form-group">
                    <label>Nomor Meja</label>
                    <input type="text" name="no_meja" placeholder="Contoh: A5">
                </div>
                <div class="form-group">
                    <label>No. HP</label>
                    <input type="text" name="no_hp" placeholder="08xxxxxxxxxx">
                </div>
                <div class="total-summary">
                    <span>Total Pembayaran</span>
                    <span class="total-nominal"><?= formatRupiah($total) ?></span>
                </div>
                <button type="submit" name="checkout" class="btn btn-primary btn-block">✅ Pesan Sekarang</button>
            </form>
        </div>
    </div>

    <?php endif; ?>
</main>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> Cafe Digital</p>
</footer>

<script>
function ubahQty(btn, delta) {
    const input = btn.parentElement.querySelector('input');
    const val = parseInt(input.value) + delta;
    const min = parseInt(input.min) || 1;
    input.value = Math.max(min, val);
}
</script>
</body>
</html>
