CREATE DATABASE IF NOT EXISTS kostmate
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kostmate;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  no_hp VARCHAR(15) NULL,
  role ENUM('admin','penghuni') NOT NULL DEFAULT 'penghuni',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS rooms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nomor_kamar VARCHAR(20) NOT NULL UNIQUE,
  nama_kamar VARCHAR(100) NOT NULL,
  harga_sewa DECIMAL(12,2) NOT NULL,
  fasilitas TEXT NULL,
  status ENUM('tersedia','terisi','perbaikan') NOT NULL DEFAULT 'tersedia',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Data awal untuk pengujian CRUD.
INSERT IGNORE INTO rooms (nomor_kamar, nama_kamar, harga_sewa, fasilitas, status) VALUES
('A01', 'Kamar Standar', 750000, 'Kasur, lemari, kamar mandi luar', 'tersedia'),
('A02', 'Kamar Deluxe', 1000000, 'Kasur, lemari, meja belajar, Wi-Fi', 'tersedia');
