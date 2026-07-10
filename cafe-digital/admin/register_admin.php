<?php
session_start();
define('BASE_USER',  '../user');
define('BASE_ADMIN', '../admin');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$msg = ''; $ok = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize(trim($_POST['username']));
    $nama     = sanitize(trim($_POST['nama_lengkap']));
    $password = $_POST['password'];

    if (!$username || !$nama || !$password) {
        $msg = 'Semua field wajib diisi.';
    } elseif (strlen($password) < 6) {
        $msg = 'Password minimal 6 karakter.';
    } else {
        $cek = $pdo->prepare("SELECT id_admin FROM admin WHERE username = ?");
        $cek->execute([$username]);
        if ($cek->fetch()) {
            $msg = 'Username sudah digunakan.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare("INSERT INTO admin (username, password, nama_lengkap) VALUES (?,?,?)")
                ->execute([$username, $hash, $nama]);
            $ok = true;
            $msg = 'Akun admin berhasil dibuat!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Register Admin</title>
<link rel="stylesheet" href="../css/style.css"></head>
<body class="auth-body">
<div class="auth-wrap">
    <div class="auth-box">
        <div class="auth-logo">🛠️</div>
        <h1>Buat Akun Admin</h1>
        <p class="auth-sub">Jalankan halaman ini SEKALI lalu hapus file-nya.</p>
        <?php if ($msg): ?>
            <div class="alert <?= $ok ? 'alert-success' : 'alert-error' ?>"><?= $msg ?></div>
        <?php endif; ?>
        <?php if (!$ok): ?>
        <form method="POST">
            <div class="form-group"><label>Username</label>
                <input type="text" name="username" required></div>
            <div class="form-group"><label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required></div>
            <div class="form-group"><label>Password</label>
                <input type="password" name="password" required></div>
            <button type="submit" class="btn btn-primary btn-block">Buat Akun Admin</button>
        </form>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary btn-block">Login Admin Sekarang →</a>
        <?php endif; ?>
    </div>
</div>
</body></html>
