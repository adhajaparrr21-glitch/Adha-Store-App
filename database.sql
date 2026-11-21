CREATE DATABASE IF NOT EXISTS adhastore;
USE adhastore;

-- 1. Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel Produk (Sudah Termasuk Kolom tipe_paket)
CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_app VARCHAR(50) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    varian VARCHAR(50) NOT NULL,
    harga INT NOT NULL,
    tipe_paket VARCHAR(20) DEFAULT 'Umum',
    gambar VARCHAR(100) DEFAULT 'default.png'
);

-- 3. Sample Data Produk (Paket Pelajar & Paket Umum)
INSERT INTO produk (nama_app, kategori, varian, harga, tipe_paket) VALUES
-- Paket Pelajar / Mahasiswa
('Canva Pro', 'Desain', 'Member 1 Bulan', 5000, 'Pelajar'),
('ChatGPT AI', 'AI', 'GO Sharing NOGAR', 8000, 'Pelajar'),
('ChatGPT AI', 'AI', 'Plus Sharing', 15000, 'Pelajar'),
('Gemini AI', 'AI', 'Tautan NOGAR', 12000, 'Pelajar'),
('Spotify', 'Musik', 'Famplan NOGAR', 8000, 'Pelajar'),
('YouTube Premium', 'Streaming', 'Indplan', 7000, 'Pelajar'),
('Zoom', 'Belajar', 'Pribadi 100 Peserta', 5000, 'Pelajar'),

-- Paket Umum
('Netflix', 'Streaming', '1P1U 1 Bulan', 35000, 'Umum'),
('Netflix', 'Streaming', 'SemiPrivate 1 Bulan', 45000, 'Umum'),
('Spotify', 'Musik', 'Indplan Private', 15000, 'Umum'),
('CapCut', 'Desain', 'Private 1 Bulan', 20000, 'Umum'),
('Viu', 'Streaming', 'AntiLimit Private', 12000, 'Umum');