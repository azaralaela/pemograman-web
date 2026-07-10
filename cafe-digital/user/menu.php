<?php
session_start();
define('BASE_USER',  '../user');
define('BASE_ADMIN', '../admin');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isset($_SESSION['keranjang'])) $_SESSION['keranjang'] = [];

// Tambah ke keranjang (siapapun bisa, login atau tidak)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_keranjang'])) {
    $id_menu = (int)$_POST['id_menu'];
    $jumlah  = max(1, (int)$_POST['jumlah']);

    $stmt = $pdo->prepare("SELECT * FROM menu WHERE id_menu = ? AND status = 'tersedia' AND stok > 0");
    $stmt->execute([$id_menu]);
    $m = $stmt->fetch();

    if ($m) {
        if (isset($_SESSION['keranjang'][$id_menu])) {
            $_SESSION['keranjang'][$id_menu]['jumlah'] += $jumlah;
        } else {
            $_SESSION['keranjang'][$id_menu] = [
                'nama_menu' => $m['nama_menu'],
                'harga'     => (float)$m['harga'],
                'jumlah'    => $jumlah,
            ];
        }
        header('Location: menu.php?ok=' . urlencode($m['nama_menu']));
    } else {
        header('Location: menu.php?err=stok');
    }
    exit;
}

// Filter kategori
$idKat = (int)($_GET['kategori'] ?? 0);
$cari  = trim($_GET['cari'] ?? '');

$sql = "SELECT m.*, k.nama_kategori FROM menu m
        JOIN kategori k ON m.id_kategori = k.id_kategori WHERE 1=1";
$params = [];
if ($idKat > 0)   { $sql .= " AND m.id_kategori = ?"; $params[] = $idKat; }
if ($cari !== '')  { $sql .= " AND m.nama_menu LIKE ?"; $params[] = "%$cari%"; }
$sql .= " ORDER BY k.nama_kategori, m.nama_menu";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$menuList = $stmt->fetchAll();

$kategoriList = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Menu — Cafe Digital</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<main class="container">

    <?php if (!empty($_GET['ok'])): ?>
        <div class="alert alert-success">
            ✅ <strong><?= sanitize($_GET['ok']) ?></strong> berhasil ditambahkan ke keranjang.
            <a href="keranjang.php">Lihat keranjang →</a>
        </div>
    <?php endif; ?>
    <?php if (!empty($_GET['err'])): ?>
        <div class="alert alert-error">Stok menu ini sudah habis.</div>
    <?php endif; ?>

    <div class="hero">
        <h1>Menu Kami</h1>
        <p>Pesan langsung dari meja, makanan & minuman segar siap diantar.</p>
    </div>

    <!-- Search + Filter -->
    <form method="GET" class="menu-search-row">
        <input type="text" name="cari" placeholder="🔍 Cari menu..." value="<?= sanitize($cari) ?>">
        <?php if ($idKat): ?>
            <input type="hidden" name="kategori" value="<?= $idKat ?>">
        <?php endif; ?>
        <button type="submit" class="btn btn-secondary">Cari</button>
        <?php if ($cari): ?>
            <a href="menu.php<?= $idKat ? '?kategori='.$idKat : '' ?>" class="btn btn-outline">✕ Hapus</a>
        <?php endif; ?>
    </form>

    <div class="filter-bar">
        <a href="menu.php<?= $cari ? '?cari='.urlencode($cari) : '' ?>"
           class="filter-chip <?= $idKat === 0 ? 'active' : '' ?>">Semua</a>
        <?php foreach ($kategoriList as $k): ?>
            <a href="menu.php?kategori=<?= $k['id_kategori'] ?><?= $cari ? '&cari='.urlencode($cari) : '' ?>"
               class="filter-chip <?= $idKat === (int)$k['id_kategori'] ? 'active' : '' ?>">
                <?= sanitize($k['nama_kategori']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($menuList)): ?>
        <div class="empty-state">
            <p>😔 Tidak ada menu yang ditemukan.</p>
            <a href="menu.php" class="btn btn-secondary">Lihat semua menu</a>
        </div>
    <?php else: ?>
    <div class="menu-grid">
        <?php foreach ($menuList as $m): ?>
        <div class="menu-card <?= $m['status'] === 'habis' || $m['stok'] <= 0 ? 'card-habis' : '' ?>">
            <div class="menu-card-img">
                <?php
                $imgFile = __DIR__ . '/../assets/menu/' . $m['gambar'];
                if ($m['gambar'] && $m['gambar'] !== 'default.jpg' && file_exists($imgFile)):
                ?>
                    <img src="../assets/menu/<?= sanitize($m['gambar']) ?>" alt="<?= sanitize($m['nama_menu']) ?>">
                <?php else: ?>
                    <span class="menu-emoji">
                        <?php
                        $nama_menu = $m['nama_menu'];
                        $kat = $m['nama_kategori'];

                        // 1. Cek berdasarkan kata kunci NAMA MENU
                        $emoji_menu = [
                            'Dubai Chewy' => '🍪💚',
                            'Fruit Sando' => '🍓',
                            'Sandwich'    => '🥪',
                            'Rice Bowl'   => '🍚',
                            'Steak'       => '🥩',
                            'Lychee Tea'  => '🍹',
                            'Americano'   => '☕',
                            'Cappuccino'  => '☕',
                            'Mie Ayam'    => '🍜',
                            'Popcorn'     => '🍿',
                            'Matcha Latte'=> '🍵',
                            'Americano'   => '☕',
                            'Cappucino'   => '☕',
                            'Kopi Susu Gula Aren'   => '☕ 🌴',
                        ];

                         // 2. Cek berdasarkan KATEGORI (jika nama menu di atas tidak ada yang cocok)
                        $emoji_kategori = [
                            'Makanan' => '🍛',
                            'Minuman' => '🥤',
                            'Snack'   => '🍟',
                            'Dessert' => '🍫'
                        ];

                        $emoji_tampil = '';

                        // Jalankan pengecekan nama menu
                        foreach ($emoji_menu as $kunci_menu => $em) {
                        if (stripos($nama_menu, $kunci_menu) !== false) {
                            $emoji_tampil = $em;
                            break;
                            }
                        }

                        // Jika nama menu tidak cocok, jalankan pengecekan kategori
                        if ($emoji_tampil === '') {
                            foreach ($emoji_kategori as $kunci_kat => $ek) {
                                if (stripos($kat, $kunci_kat) !== false) {
                                $emoji_tampil = $ek;
                                break;
                                }
                            }
                        }

                        // Jika semuanya tidak ada yang cocok, gunakan emoji default piring sendok
                        if ($emoji_tampil === '') {
                            $emoji_tampil = '🍽️';
                        }

                        echo $emoji_tampil;
                        ?>
                    </span>
                <?php endif; ?>
                <?php if ($m['status'] === 'habis' || $m['stok'] <= 0): ?>
                    <span class="tag-habis">Habis</span>
                <?php endif; ?>
                <span class="tag-kategori"><?= sanitize($m['nama_kategori']) ?></span>
            </div>
            <div class="menu-card-body">
                <h3><?= sanitize($m['nama_menu']) ?></h3>
                <p class="menu-desc"><?= sanitize($m['deskripsi']) ?></p>
                <p class="menu-price"><?= formatRupiah($m['harga']) ?></p>

                <?php if ($m['status'] === 'tersedia' && $m['stok'] > 0): ?>
                <form method="POST" class="form-add-cart">
                    <input type="hidden" name="id_menu" value="<?= $m['id_menu'] ?>">
                    <div class="qty-row">
                        <button type="button" class="qty-btn" onclick="ubahQty(this,-1)">−</button>
                        <input type="number" name="jumlah" value="1" min="1" max="<?= $m['stok'] ?>" class="qty-input" readonly>
                        <button type="button" class="qty-btn" onclick="ubahQty(this,1)">+</button>
                    </div>
                    <button type="submit" name="tambah_keranjang" class="btn btn-primary btn-block">
                        🛒 Tambah ke Keranjang
                    </button>
                </form>
                <?php else: ?>
                    <button class="btn btn-disabled btn-block" disabled>Stok Habis</button>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

</main>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> Cafe Digital — Sistem Pemesanan Online</p>
</footer>

<script>
function ubahQty(btn, delta) {
    const input = btn.parentElement.querySelector('input');
    const val = parseInt(input.value) + delta;
    const min = parseInt(input.min);
    const max = parseInt(input.max);
    input.value = Math.max(min, Math.min(max, val));
}
</script>
</body>
</html>
