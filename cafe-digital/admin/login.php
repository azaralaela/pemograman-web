<?php
session_start();
define('BASE_USER',  '../user');
define('BASE_ADMIN', '../admin');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (isAdminLoggedIn()) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id']   = $admin['id_admin'];
        $_SESSION['admin_nama'] = $admin['nama_lengkap'];
        header('Location: dashboard.php'); exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login Admin — Cafe Digital</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth-body">
<div class="auth-wrap">
    <a href="../index.php" class="auth-back">← Beranda</a>
    <div class="auth-box">
        <div class="auth-logo">🛠️</div>
        <h1>Login Admin</h1>
        <p class="auth-sub">Kelola menu, pesanan & laporan cafe</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" novalidate autocomplete="off">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" autocomplete="off" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" autocomplete="new-password" required>
            </div>
            <button type="submit" class="btn btn-espresso btn-block">Masuk sebagai Admin</button>
        </form>
        <p class="auth-switch">Belum ada akun admin?
            <a href="register_admin.php">Buat di sini</a>
        </p>
    </div>
</div>
</body>
</html>
