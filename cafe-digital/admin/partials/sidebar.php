<?php
// admin/partials/sidebar.php
$hal = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar">
    <div class="admin-brand">
        ☕ Cafe Digital
        <small>Panel Admin</small>
    </div>
    <nav class="admin-nav">
        <a href="dashboard.php" class="<?= $hal==='dashboard.php'?'active':'' ?>">📊 Dashboard</a>
        <a href="kategori.php"  class="<?= $hal==='kategori.php'?'active':'' ?>">🏷️ Kategori</a>
        <a href="menu.php"      class="<?= $hal==='menu.php'||$hal==='menu_form.php'?'active':'' ?>">🍽️ Kelola Menu</a>
        <a href="pesanan.php"   class="<?= $hal==='pesanan.php'?'active':'' ?>">🧾 Kelola Pesanan</a>
        <a href="users.php"     class="<?= $hal==='users.php'?'active':'' ?>">👥 Data User</a>
        <a href="../user/menu.php" target="_blank" class="sidebar-ext">🌐 Lihat Sisi Pelanggan ↗</a>
        <a href="logout.php" class="logout-link">🚪 Logout</a>
    </nav>
</aside>
