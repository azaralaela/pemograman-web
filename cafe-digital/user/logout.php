<?php
session_start();
// Hapus hanya sesi user, bukan admin
unset($_SESSION['user_id'], $_SESSION['user_nama'], $_SESSION['user_email'], $_SESSION['keranjang']);
header('Location: login.php');
exit;
