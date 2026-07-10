# ☕ Cafe Digital — Sistem Pemesanan & Manajemen Cafe
## Panduan Instalasi Lengkap

---

## STRUKTUR PROYEK
```
cafe-digital/
├── index.php              ← Landing page (pilih User / Admin)
├── database.sql           ← Import ini ke phpMyAdmin dulu!
├── config/
│   └── db.php             ← Koneksi database
├── includes/
│   └── functions.php      ← Helper fungsi global
├── css/
│   └── style.css          ← Semua styling
├── assets/menu/           ← Upload gambar menu disini
│
├── user/                  ← SECTION PELANGGAN
│   ├── login.php          ← Login pelanggan
│   ├── register.php       ← Daftar akun baru
│   ├── logout.php
│   ├── menu.php           ← Lihat & cari menu (bisa tanpa login)
│   ├── keranjang.php      ← Keranjang & checkout
│   ├── sukses.php         ← Konfirmasi pesanan berhasil
│   ├── riwayat.php        ← Riwayat pesanan (butuh login)
│   └── partials/
│       └── navbar.php
│
└── admin/                 ← SECTION ADMIN
    ├── register_admin.php ← SEKALI PAKAI untuk buat akun admin
    ├── login.php          ← Login admin
    ├── logout.php
    ├── dashboard.php      ← Statistik & pesanan terbaru
    ├── kategori.php       ← CRUD kategori
    ├── menu.php           ← Daftar menu + hapus
    ├── menu_form.php      ← Tambah / edit menu
    ├── pesanan.php        ← Kelola semua pesanan
    ├── users.php          ← Lihat data pelanggan terdaftar
    └── partials/
        └── sidebar.php
```

---

## LANGKAH INSTALASI

### 1. Letakkan folder di htdocs
Salin folder `cafe-digital` ke:
- **XAMPP**: `C:\xampp\htdocs\cafe-digital`
- **Laragon**: `C:\laragon\www\cafe-digital`

### 2. Jalankan Apache + MySQL
Buka XAMPP Control Panel → klik **Start** pada Apache dan MySQL.

### 3. Import database ke phpMyAdmin
1. Buka browser → http://localhost/phpmyadmin
2. Klik **"New"** (kiri atas) → buat database bernama `cafe_digital`
3. Setelah database terbuat, klik tab **"Import"**
4. Pilih file `cafe-digital/database.sql`
5. Klik **"Go"** / **"Impor"**

### 4. Buat akun Admin pertama
Buka: http://localhost/cafe-digital/admin/register_admin.php
- Isi username, nama, dan password
- Klik "Buat Akun Admin"
- **Setelah berhasil, hapus atau rename file register_admin.php!**

### 5. Buka aplikasi
- **Landing page**: http://localhost/cafe-digital/
- **Login User**: http://localhost/cafe-digital/user/login.php
- **Login Admin**: http://localhost/cafe-digital/admin/login.php

---

## FITUR PER SECTION

### 👤 SECTION USER (Pelanggan)
| Halaman | Fitur |
|---------|-------|
| register.php | Daftar akun baru dengan email & password |
| login.php | Login dengan email & password |
| menu.php | Lihat semua menu, filter kategori, cari, tambah ke keranjang (**bisa tanpa login**) |
| keranjang.php | Lihat keranjang, ubah jumlah, hapus item, **checkout/pesan** |
| sukses.php | Konfirmasi pesanan berhasil + nomor pesanan |
| riwayat.php | Riwayat pesanan milik akun yang login saja (**wajib login**) |

### 🛠️ SECTION ADMIN
| Halaman | Fitur |
|---------|-------|
| dashboard.php | Statistik: total menu, user, pesanan hari ini, pendapatan, pesanan menunggu |
| kategori.php | **CRUD** kategori menu (Create, Read, Update, Delete) |
| menu.php | Lihat & hapus menu, filter + cari |
| menu_form.php | **Tambah & Edit** menu (nama, kategori, harga, stok, status, upload gambar) |
| pesanan.php | Lihat semua pesanan, **update status** (Menunggu→Diproses→Selesai/Dibatalkan), **hapus** |
| users.php | Lihat data pelanggan terdaftar + jumlah pesanan & total belanja |

---

## KONFIGURASI DATABASE
Edit `config/db.php` jika perlu:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'cafe_digital');
define('DB_USER', 'root');
define('DB_PASS', '');   // ← isi jika MySQL Anda pakai password
```

---

## TEKNOLOGI YANG DIGUNAKAN
- **PHP 7.4+** (PDO, password_hash, session)
- **MySQL** via phpMyAdmin
- **HTML5 + CSS3** (Flexbox, Grid, responsif)
- **Google Fonts** (Fraunces + Inter)
- **Tanpa framework** — murni PHP native
