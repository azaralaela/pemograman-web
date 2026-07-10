-- ============================================================
-- DATABASE: cafe_digital
-- ============================================================

CREATE DATABASE IF NOT EXISTS cafe_digital DEFAULT CHARACTER SET utf8mb4;
USE cafe_digital;

-- ------------------------------------------------
-- TABEL: users (pelanggan yang punya akun login)
-- ------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id_user     INT AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    no_hp       VARCHAR(20),
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ------------------------------------------------
-- TABEL: admin
-- ------------------------------------------------
CREATE TABLE IF NOT EXISTS admin (
    id_admin     INT AUTO_INCREMENT PRIMARY KEY,
    username     VARCHAR(50) NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ------------------------------------------------
-- TABEL: kategori
-- ------------------------------------------------
CREATE TABLE IF NOT EXISTS kategori (
    id_kategori  INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(60) NOT NULL
);

INSERT INTO kategori (nama_kategori) VALUES
('Makanan Utama'), ('Minuman'), ('Snack'), ('Dessert');

-- ------------------------------------------------
-- TABEL: menu
-- ------------------------------------------------
CREATE TABLE IF NOT EXISTS menu (
    id_menu      INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori  INT NOT NULL,
    nama_menu    VARCHAR(100) NOT NULL,
    deskripsi    TEXT,
    harga        DECIMAL(10,2) NOT NULL,
    gambar       VARCHAR(255) DEFAULT 'default.jpg',
    stok         INT DEFAULT 0,
    status       ENUM('tersedia','habis') DEFAULT 'tersedia',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE CASCADE
);

INSERT INTO menu (id_kategori, nama_menu, deskripsi, harga, stok, status) VALUES
(1, 'Nasi Goreng Spesial',    'Nasi goreng telur ayam suwir + kerupuk',    28000, 20, 'tersedia'),
(1, 'Mie Ayam Bakso',         'Mie ayam dengan bakso sapi pilihan',        22000, 15, 'tersedia'),
(2, 'Es Kopi Susu Gula Aren', 'Kopi susu khas dengan gula aren asli',      18000, 30, 'tersedia'),
(2, 'Matcha Latte',           'Matcha premium dengan susu segar',          20000, 25, 'tersedia'),
(3, 'Kentang Goreng',         'Kentang goreng renyah + saus sambal',       15000, 40, 'tersedia'),
(4, 'Brownies Lava',          'Brownies coklat dengan lelehan coklat panas',17000,10,'tersedia');
(5, 'Popcorn',                'Cemilan berbahan jagung dengan rasa gurih  ',18000,10,'tersedia');
(6, 'Sandwich',               'Roti panggang isi daging,telur,keju lumer,sayur segar,dan mayones.',25000,10,'tersedia');
(7, 'Fruit Sando',            'Roti lembut khas Jepang isi whipped cream tebal dan potongan buah segar pilihan.',20000,10,'tersedia');
(8, 'Dubai Chewy Cookie',     'Kuki viral yang menggunakan isian kunafa dan pasta pistacio',20000,10,'tersedia');
(9, 'Rice Bowl',              'Toping ayam krispi/daging sapi, disiram saus pilihan (teriyaki/mentai) dan telur mata sapi',30000,20,'tersedia');
(10, 'Steak',                 'Daging sapi pilihan premium yang dipanggang juicy',30000,20,'tersedia');
(11, 'Lychee Tea',            'Teh hitam segar dengan sirup manis dan buah leci asli.',15000,20,'tersedia');
(12, 'Americano',            'Kopi hitam klasik dari kombinasi espresso murni dan air panas.',28000,20,'tersedia');
(13, 'Cappucino',            'Paduan seimbang espresso, susu hangat, dan busa susu yang lembut.',28000,20,'tersedia');

-- ------------------------------------------------
-- TABEL: pesanan (header transaksi)
-- ------------------------------------------------
CREATE TABLE IF NOT EXISTS pesanan (
    id_pesanan     INT AUTO_INCREMENT PRIMARY KEY,
    id_user        INT,
    nama_pemesan   VARCHAR(100) NOT NULL,
    no_meja        VARCHAR(10),
    no_hp          VARCHAR(20),
    total_harga    DECIMAL(10,2) NOT NULL DEFAULT 0,
    status_pesanan ENUM('menunggu','diproses','selesai','dibatalkan') DEFAULT 'menunggu',
    tanggal_pesan  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE SET NULL
);

-- ------------------------------------------------
-- TABEL: detail_pesanan
-- ------------------------------------------------
CREATE TABLE IF NOT EXISTS detail_pesanan (
    id_detail  INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    id_menu    INT NOT NULL,
    jumlah     INT NOT NULL,
    subtotal   DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE,
    FOREIGN KEY (id_menu)    REFERENCES menu(id_menu)    ON DELETE CASCADE
);

-- ============================================================
-- CATATAN: Akun admin & user dibuat lewat halaman register
-- di browser (bukan lewat SQL) supaya password ter-hash PHP.
--   Admin: cafe-digital/admin/register_admin.php
--   User : cafe-digital/user/register.php
-- Setelah membuat akun admin pertama, hapus register_admin.php
-- ============================================================
