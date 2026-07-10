<?php
session_start();
define('BASE_USER',  '../user');
define('BASE_ADMIN', '../admin');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (isUserLoggedIn()) { header('Location: menu.php'); exit; }

$error = '';
$redirect = sanitize($_GET['redirect'] ?? 'menu.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']    = $user['id_user'];
        $_SESSION['user_nama']  = $user['nama'];
        $_SESSION['user_email'] = $user['email'];
        // Simpan keranjang guest ke session user (jika ada)
        header('Location: ' . (strpos($redirect, 'user/') !== false ? basename($redirect) : 'menu.php'));
        exit;
    } else {
        $error = 'Email atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login Pelanggan — Cafe Digital</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth-body">
<div class="auth-wrap">
    <a href="../index.php" class="auth-back">← Beranda</a>
    <div class="auth-box">
        <div class="auth-logo">☕</div>
        <h1>Login Pelanggan</h1>
        <p class="auth-sub">Masuk untuk memesan menu favoritmu</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" novalidate autocomplete="off">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="email@contoh.com" autocomplete="off" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" autocomplete="new-password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>
        <p class="auth-switch">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
        <hr class="lcard-divider">
        <a href="menu.php" class="lcard-guest" style="display:block;text-align:center">Lanjut tanpa login (tamu) →</a>
    </div>
</div>
</body>
</html>
