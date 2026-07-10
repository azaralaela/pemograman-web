<?php
// config/db.php — koneksi ke MySQL / phpMyAdmin
// Sesuaikan DB_USER / DB_PASS jika server Anda berbeda dari XAMPP default

define('DB_HOST', 'localhost');
define('DB_NAME', 'cafe_digital');
define('DB_USER', 'root');
define('DB_PASS', '');          // biarkan kosong untuk XAMPP default

try {
    $pdo = new PDO(
        "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",
        DB_USER, DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("<h2 style='color:red;font-family:sans-serif'>Koneksi database gagal!</h2>
         <p>Pesan: " . $e->getMessage() . "</p>
         <p>Pastikan:<br>
         1. XAMPP / Laragon sudah aktif (Apache + MySQL)<br>
         2. Database <b>cafe_digital</b> sudah diimport lewat phpMyAdmin<br>
         3. DB_USER dan DB_PASS di <b>config/db.php</b> sesuai server Anda</p>");
}
