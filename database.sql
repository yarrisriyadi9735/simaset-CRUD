-- Membuat database, dua tabel, dan data contoh
CREATE DATABASE IF NOT EXISTS simaset_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE simaset_db;
CREATE TABLE IF NOT EXISTS pengguna (
  id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS produk (
  id_produk INT AUTO_INCREMENT PRIMARY KEY,
  nama_produk VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  stok INT NOT NULL
) ENGINE=InnoDB;
INSERT IGNORE INTO pengguna VALUES (1,'Andi Saputra','andi@example.com'),(2,'Siti Aminah','siti@example.com');
INSERT IGNORE INTO produk VALUES (1,'Keyboard Mekanik',450000,12),(2,'Mouse Wireless',150000,30);
