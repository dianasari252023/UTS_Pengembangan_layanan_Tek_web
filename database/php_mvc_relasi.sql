-- Database PHP MVC sederhana dengan relasi
-- Import file ini melalui phpMyAdmin atau MySQL CLI.

CREATE DATABASE IF NOT EXISTS php_mvc_relasi
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE php_mvc_relasi;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS transaksi;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS supplier;
DROP TABLE IF EXISTS kategori;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE supplier (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_supplier VARCHAR(30) NOT NULL UNIQUE,
    nama_supplier VARCHAR(120) NOT NULL,
    telepon VARCHAR(30) NULL,
    alamat TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_produk VARCHAR(30) NOT NULL UNIQUE,
    nama_produk VARCHAR(120) NOT NULL,
    kategori_id INT NOT NULL,
    supplier_id INT NOT NULL,
    harga DECIMAL(15,2) NOT NULL DEFAULT 0,
    stok INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_produk_kategori
        FOREIGN KEY (kategori_id) REFERENCES kategori(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_produk_supplier
        FOREIGN KEY (supplier_id) REFERENCES supplier(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi VARCHAR(30) NOT NULL UNIQUE,
    tanggal DATE NOT NULL,
    produk_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(15,2) NOT NULL DEFAULT 0,
    total_harga DECIMAL(15,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_transaksi_produk
        FOREIGN KEY (produk_id) REFERENCES produk(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Elektronik', 'Produk perangkat elektronik dan aksesoris.'),
('ATK', 'Alat tulis kantor dan perlengkapan administrasi.'),
('Sembako', 'Kebutuhan pokok harian.');

INSERT INTO supplier (kode_supplier, nama_supplier, telepon, alamat) VALUES
('SUP-001', 'PT Sumber Makmur', '081234567890', 'Jakarta'),
('SUP-002', 'CV Mandiri Jaya', '082345678901', 'Bandung'),
('SUP-003', 'UD Sejahtera', '083456789012', 'Surabaya');

INSERT INTO produk (kode_produk, nama_produk, kategori_id, supplier_id, harga, stok) VALUES
('PRD-001', 'Keyboard Wireless', 1, 1, 150000, 20),
('PRD-002', 'Buku Tulis', 2, 2, 5000, 120),
('PRD-003', 'Beras 5 Kg', 3, 3, 72000, 35);

INSERT INTO transaksi (kode_transaksi, tanggal, produk_id, jumlah, harga_satuan, total_harga) VALUES
('TRX-001', '2026-04-20', 1, 2, 150000, 300000),
('TRX-002', '2026-04-21', 2, 10, 5000, 50000),
('TRX-003', '2026-04-22', 3, 3, 72000, 216000);
