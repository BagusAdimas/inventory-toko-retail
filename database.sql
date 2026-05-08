-- Database Inventaris Toko Retail
CREATE DATABASE IF NOT EXISTS toko_retail;
USE toko_retail;

-- Tabel Produk
CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    jenis ENUM('Laptop', 'Smartphone') NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    harga DECIMAL(15,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Transaksi
CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produk_id INT NOT NULL,
    jumlah INT NOT NULL,
    keterangan VARCHAR(255),
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
);

-- Data awal produk
INSERT INTO produk (nama, jenis, stok, harga) VALUES
('Laptop ASUS VivoBook 14', 'Laptop', 15, 8500000),
('Laptop Lenovo IdeaPad 3', 'Laptop', 3, 7200000),
('Laptop HP Pavilion 15', 'Laptop', 8, 9800000),
('Smartphone Samsung Galaxy A54', 'Smartphone', 20, 4500000),
('Smartphone iPhone 13', 'Smartphone', 4, 12000000),
('Smartphone Xiaomi Redmi Note 12', 'Smartphone', 2, 2800000);