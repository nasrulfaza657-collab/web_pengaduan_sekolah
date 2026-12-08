CREATE DATABASE IF NOT EXISTS pengaduan_sekolah;
USE pengaduan_sekolah;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL,
  role ENUM('pelapor','petugas','admin') NOT NULL,
  foto VARCHAR(255) NULL DEFAULT NULL);
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY, nama_kategori VARCHAR(100) NOT NULL);
CREATE TABLE complaints (
  id INT AUTO_INCREMENT PRIMARY KEY, nomor_pengaduan VARCHAR(30) NOT NULL UNIQUE,
  user_id INT NOT NULL, category_id INT NOT NULL, judul VARCHAR(150) NOT NULL,
  isi TEXT NOT NULL, tanggal DATETIME NOT NULL, bukti VARCHAR(100) NULL,
  status ENUM('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (category_id) REFERENCES categories(id));
INSERT INTO users (nama,username,password,role) VALUES
('Administrator','admin','$2y$10$abcdefghijklmnopqrstuuxD0vCwu/f2ahNVJLL35ZYA2xuiRyPH6','admin'),
('Petugas Contoh','petugas','$2y$10$abcdefghijklmnopqrstuuxD0vCwu/f2ahNVJLL35ZYA2xuiRyPH6','petugas'),
('Pelapor Contoh','pelapor','$2y$10$abcdefghijklmnopqrstuuxD0vCwu/f2ahNVJLL35ZYA2xuiRyPH6','pelapor');
INSERT INTO categories (nama_kategori) VALUES ('Sarana dan Prasarana'),('Kebersihan'),('Pelayanan Administrasi'),('Pembelajaran');
