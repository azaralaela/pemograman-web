<?php
// includes/functions.php

function formatRupiah($angka) {
    return 'Rp&nbsp;' . number_format((float)$angka, 0, ',', '.');
}

function sanitize($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

// ── User session ──────────────────────────────────
function isUserLoggedIn() {
    return isset($_SESSION['user_id']);
}
function requireUserLogin() {
    if (!isUserLoggedIn()) {
        header('Location: ' . BASE_USER . '/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

// ── Admin session ─────────────────────────────────
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: ' . BASE_ADMIN . '/login.php');
        exit;
    }
}
