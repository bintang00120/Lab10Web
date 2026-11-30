CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga INT NOT NULL DEFAULT 0,
    stok INT NOT NULL DEFAULT 0
);

INSERT INTO barang (kode, nama, kategori, harga, stok) VALUES
('BRG001', 'Keyboard Mekanik', 'Elektronik', 350000, 12),
('BRG002', 'Mouse Wireless', 'Elektronik', 125000, 30),
('BRG003', 'Buku Tulis A5', 'Alat Tulis', 12000, 100);
