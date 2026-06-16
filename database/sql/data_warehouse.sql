-- =====================================================================
-- DATA WAREHOUSE - TOKO RETAIL ONLINE (Star Schema)
-- Tugas UAS Data Warehouse - UPN "Veteran" Jawa Timur
-- =====================================================================
-- File ini berisi:
--   1. Struktur tabel (DDL) Star Schema
--   2. Data sampel (DML)
--   3. 3 Query bisnis untuk Data Warehouse
-- Database: MySQL / MariaDB
-- =====================================================================

CREATE DATABASE IF NOT EXISTS data_warehouse;
USE data_warehouse;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS fact_penjualan;
DROP TABLE IF EXISTS dim_produk;
DROP TABLE IF EXISTS dim_pelanggan;
DROP TABLE IF EXISTS dim_waktu;
SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- 1. STRUKTUR TABEL (STAR SCHEMA)
-- =====================================================================

-- Tabel Dimensi: Produk
CREATE TABLE dim_produk (
    id_produk    INT AUTO_INCREMENT PRIMARY KEY,
    kode_produk  VARCHAR(20)   NOT NULL UNIQUE,
    nama_produk  VARCHAR(100)  NOT NULL,
    kategori     VARCHAR(50)   NOT NULL,
    harga        DECIMAL(10,2) NOT NULL
);

-- Tabel Dimensi: Pelanggan
CREATE TABLE dim_pelanggan (
    id_pelanggan   INT AUTO_INCREMENT PRIMARY KEY,
    kode_pelanggan VARCHAR(20)  NOT NULL UNIQUE,
    nama_pelanggan VARCHAR(100) NOT NULL,
    jenis_kelamin  ENUM('L','P') NOT NULL,
    kota           VARCHAR(50)  NOT NULL
);

-- Tabel Dimensi: Waktu
CREATE TABLE dim_waktu (
    id_waktu   INT AUTO_INCREMENT PRIMARY KEY,
    tanggal    DATE        NOT NULL UNIQUE,
    tahun      INT         NOT NULL,
    bulan      INT         NOT NULL,
    bulan_nama VARCHAR(20) NOT NULL,
    kuartal    INT         NOT NULL
);

-- Tabel Fakta: Penjualan
CREATE TABLE fact_penjualan (
    id_penjualan INT AUTO_INCREMENT PRIMARY KEY,
    id_produk    INT NOT NULL,
    id_pelanggan INT NOT NULL,
    id_waktu     INT NOT NULL,
    jumlah       INT NOT NULL,
    harga_satuan DECIMAL(10,2) NOT NULL,
    total_harga  DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_produk)    REFERENCES dim_produk(id_produk),
    FOREIGN KEY (id_pelanggan) REFERENCES dim_pelanggan(id_pelanggan),
    FOREIGN KEY (id_waktu)     REFERENCES dim_waktu(id_waktu)
);

-- =====================================================================
-- 2. DATA SAMPEL
-- =====================================================================

INSERT INTO dim_produk (kode_produk, nama_produk, kategori, harga) VALUES
('P001', 'Laptop Asus VivoBook',    'Elektronik', 8500000),
('P002', 'Smartphone Samsung A55',  'Elektronik', 5200000),
('P003', 'Kemeja Flanel Pria',      'Pakaian',     175000),
('P004', 'Jaket Hoodie Unisex',     'Pakaian',     250000),
('P005', 'Tas Ransel Eiger',        'Aksesoris',   450000);

INSERT INTO dim_pelanggan (kode_pelanggan, nama_pelanggan, jenis_kelamin, kota) VALUES
('C001', 'Budi Santoso',  'L', 'Surabaya'),
('C002', 'Siti Aminah',   'P', 'Sidoarjo'),
('C003', 'Agus Wijaya',   'L', 'Malang'),
('C004', 'Dewi Lestari',  'P', 'Gresik'),
('C005', 'Eko Prasetyo',  'L', 'Surabaya');

INSERT INTO dim_waktu (tanggal, tahun, bulan, bulan_nama, kuartal) VALUES
('2025-01-15', 2025, 1, 'Januari',  1),
('2025-02-10', 2025, 2, 'Februari', 1),
('2025-03-05', 2025, 3, 'Maret',    1),
('2025-04-20', 2025, 4, 'April',    2),
('2025-05-25', 2025, 5, 'Mei',      2),
('2025-06-12', 2025, 6, 'Juni',     2);

INSERT INTO fact_penjualan (id_produk, id_pelanggan, id_waktu, jumlah, harga_satuan, total_harga) VALUES
(1, 1, 1, 1, 8500000, 8500000),
(2, 2, 1, 2, 5200000, 10400000),
(3, 3, 2, 3,  175000,   525000),
(5, 4, 2, 1,  450000,   450000),
(2, 5, 3, 1, 5200000,  5200000),
(4, 1, 3, 2,  250000,   500000),
(1, 3, 4, 1, 8500000,  8500000),
(3, 2, 4, 5,  175000,   875000),
(5, 5, 5, 2,  450000,   900000),
(4, 4, 5, 3,  250000,   750000),
(2, 1, 6, 1, 5200000,  5200000),
(3, 5, 6, 4,  175000,   700000);

-- =====================================================================
-- 3. QUERY BISNIS DATA WAREHOUSE
-- =====================================================================

-- Query 1: Total penjualan per produk
-- (nama_produk, total_terjual, total_pendapatan)
SELECT
    p.nama_produk,
    SUM(f.jumlah)      AS total_terjual,
    SUM(f.total_harga) AS total_pendapatan
FROM fact_penjualan f
JOIN dim_produk p ON f.id_produk = p.id_produk
GROUP BY p.nama_produk
ORDER BY total_pendapatan DESC;

-- Query 2: Tren penjualan per bulan
-- (bulan_nama, total_pendapatan)
SELECT
    w.bulan_nama,
    SUM(f.total_harga) AS total_pendapatan
FROM fact_penjualan f
JOIN dim_waktu w ON f.id_waktu = w.id_waktu
GROUP BY w.bulan, w.bulan_nama
ORDER BY w.bulan;

-- Query 3: Pelanggan dengan belanja tertinggi
-- (nama_pelanggan, total_belanja, jumlah_transaksi)
SELECT
    c.nama_pelanggan,
    SUM(f.total_harga)      AS total_belanja,
    COUNT(f.id_penjualan)   AS jumlah_transaksi
FROM fact_penjualan f
JOIN dim_pelanggan c ON f.id_pelanggan = c.id_pelanggan
GROUP BY c.nama_pelanggan
ORDER BY total_belanja DESC;

-- =====================================================================
-- BONUS: Implementasi OLAP SLICE (filter kategori produk)
-- Contoh: hanya kategori 'Elektronik'
-- =====================================================================
SELECT
    p.nama_produk,
    SUM(f.jumlah)      AS total_terjual,
    SUM(f.total_harga) AS total_pendapatan
FROM fact_penjualan f
JOIN dim_produk p ON f.id_produk = p.id_produk
WHERE p.kategori = 'Elektronik'
GROUP BY p.nama_produk
ORDER BY total_pendapatan DESC;
