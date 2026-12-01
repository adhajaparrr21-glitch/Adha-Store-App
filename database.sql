CREATE DATABASE IF NOT EXISTS adhastore;
USE adhastore;

-- 1. Tabel Users (Mendukung RBAC Admin/User & 3 Status Pengguna)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    status_pengguna ENUM('Pelajar', 'Mahasiswa', 'Umum') DEFAULT 'Umum',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel Produk (Mendukung Stok & 3 Kategori Paket)
CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_app VARCHAR(50) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    varian VARCHAR(50) NOT NULL,
    harga INT NOT NULL,
    stok INT DEFAULT 10,
    tipe_paket ENUM('Pelajar', 'Mahasiswa', 'Umum') DEFAULT 'Umum',
    gambar VARCHAR(100) DEFAULT 'default.png'
);

-- 3. Tabel Orders (Pencatatan Invoice & Metode Pembayaran)
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_order VARCHAR(20) NOT NULL UNIQUE,
    user_id INT NULL,
    nama_pembeli VARCHAR(100) NOT NULL,
    produk_id INT NOT NULL,
    nama_produk VARCHAR(100) NOT NULL,
    total_harga INT NOT NULL,
    metode_bayar ENUM('QRIS', 'Bank Mandiri') DEFAULT 'QRIS',
    status_order ENUM('Pending', 'Selesai', 'Dibatalkan') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Sample Data Produk (Pelajar, Mahasiswa, Umum)
INSERT INTO produk (nama_app, kategori, varian, harga, stok, tipe_paket) VALUES
('Canva Pro', 'Desain', 'Member 1 Bulan', 5000, 15, 'Pelajar'),
('Zoom Pro', 'Belajar', 'Pribadi 100 Peserta', 5000, 10, 'Pelajar'),
('ChatGPT Plus', 'AI', 'Plus Sharing 1 Bulan', 15000, 8, 'Mahasiswa'),
('Gemini AI Pro', 'AI', 'Tautan Edu 1 Bulan', 12000, 12, 'Mahasiswa'),
('Spotify', 'Musik', 'Famplan 1 Bulan', 8000, 20, 'Mahasiswa'),
('Netflix', 'Streaming', '1P1U 1 Bulan', 35000, 7, 'Umum'),
('CapCut Pro', 'Desain', 'Private 1 Bulan', 20000, 10, 'Umum'),
('YouTube Premium', 'Streaming', 'Indplan 1 Bulan', 10000, 14, 'Umum');