<?php
// user/partials/navbar.php
// Harus include SETELAH session_start() dan isUserLoggedIn() tersedia
$totalKeranjang = 0;
if (isset($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        $totalKeranjang += $item['jumlah'];
    }
}
$halamanAktif = basename($_SERVER['PHP_SELF']);
?>
<header class="navbar">
    <a href="../index.php" class="navbar-brand">☕ Cafe Digital</a>
    <nav class="navbar-links">
        <a href="menu.php" class="<?= $halamanAktif === 'menu.php' ? 'active' : '' ?>">🍽️ Menu</a>
        <a href="keranjang.php" class="<?= $halamanAktif === 'keranjang.php' ? 'active' : '' ?>">
            🛒 Keranjang
            <?php if ($totalKeranjang > 0): ?>
                <span class="badge"><?= $totalKeranjang ?></span>
            <?php endif; ?>
        </a>
        <?php if (isUserLoggedIn()): ?>
            <a href="riwayat.php" class="<?= $halamanAktif === 'riwayat.php' ? 'active' : '' ?>">📋 Pesanan Saya</a>
            <span class="navbar-user">👤 <?= sanitize($_SESSION['user_nama']) ?></span>
            <a href="logout.php" class="btn-logout-nav">Keluar</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary btn-nav-login">Login</a>
        <?php endif; ?>
    </nav>
</header>
