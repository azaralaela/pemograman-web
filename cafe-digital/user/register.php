<?php
session_start();
define('BASE_USER',  '../user');
define('BASE_ADMIN', '../admin');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (isUserLoggedIn()) { header('Location: menu.php'); exit; }

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = sanitize(trim($_POST['nama']));
    $email    = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $no_hp    = sanitize(trim($_POST['no_hp']));
    $password = $_POST['password'];
    $konfirm  = $_POST['konfirm'];

    if (!$nama || !$email || !$password) {
        $error = 'Nama, email, dan password wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $konfirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $cek = $pdo->prepare("SELECT id_user FROM users WHERE email = ?");
        $cek->execute([$email]);
        if ($cek->fetch()) {
            $error = 'Email sudah terdaftar. Silakan login.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, no_hp) VALUES (?,?,?,?)");
            $stmt->execute([$nama, $email, $hash, $no_hp]);
            $success = 'Akun berhasil dibuat! Silakan login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Daftar Akun — Cafe Digital</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth-body">
<div class="auth-wrap">
    <a href="../index.php" class="auth-back">← Beranda</a>
    <div class="auth-box">
        <div class="auth-logo">☕</div>
        <h1>Daftar Akun</h1>
        <p class="auth-sub">Buat akun untuk memesan di Cafe Digital</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?>
                <br><a href="login.php">Login sekarang →</a>
            </div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <form method="POST" novalidate autocomplete="off">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Nama kamu" autocomplete="off" required autofocus>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="email@contoh.com" autocomplete="off" required>
            </div>
            <div class="form-group">
                <label>No. HP (opsional)</label>
                <input type="text" name="no_hp" placeholder="08xxxxxxxxxx" autocomplete="off">
            </div>
            <div class="form-group">
                <label>Password <small>(min. 6 karakter)</small></label>
                <input type="password" name="password" autocomplete="new-password" required>
            </div>
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="konfirm" autocomplete="new-password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Daftar</button>
        </form>
        <p class="auth-switch">Sudah punya akun? <a href="login.php">Login di sini</a></p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
