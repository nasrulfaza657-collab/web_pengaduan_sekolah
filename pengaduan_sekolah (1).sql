-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 05:18 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pengaduan_sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `nama_kategori`) VALUES
(4, 'Administrasi & Akademik'),
(3, 'Keamanan & Ketertiban'),
(2, 'Kebersihan & Lingkungan'),
(5, 'Layanan Kantin & UKS'),
(1, 'Sarana & Prasarana');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(10) UNSIGNED NOT NULL,
  `nomor_pengaduan` varchar(30) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `judul` varchar(150) NOT NULL,
  `isi` text NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('menunggu','diproses','selesai','ditolak') NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `bukti` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `nomor_pengaduan`, `user_id`, `category_id`, `judul`, `isi`, `tanggal`, `status`, `created_at`, `bukti`) VALUES
(1, 'ADU-20261201-001', 3, 1, 'Lampu kelas XII IPA 1 mati', 'Dua lampu neon di bagian belakang ruang kelas XII IPA 1 padam sejak pagi.', '2026-12-01', 'selesai', '2026-12-01 00:21:17', NULL),
(2, 'ADU-20261201-581', 4, 3, 'kemalingan', 'telah ditemukan maling motor', '2026-12-01', 'diproses', '2026-12-01 00:42:40', NULL),
(3, 'ADU-20261201-048', 2, 2, 'kelas XII RPL sangat kotor', 'kelas sangat kotor', '2026-12-01', 'diproses', '2026-12-01 00:53:29', NULL),
(4, 'ADU-20261201-671', 4, 2, 'lingkungan sekolah yang kotor', 'halaman pada kotor semua,ruang kelas kotor', '2026-12-01', 'diproses', '2026-12-01 04:15:27', NULL),
(5, 'PGD-20261208-0005', 5, 2, 'lantai kotor', 'lantai kls 12 kotor', '2026-12-08', 'selesai', '2026-12-08 04:07:18', 'f469152dbe851fd75637845d.webp');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas','pelapor') NOT NULL DEFAULT 'pelapor',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `created_at`, `foto`) VALUES
(1, 'Administrator', 'admin', '$2y$12$gqCuV1xMCTpnjuEuoe1MneM32dI8iyMG8RoJjJQLJWCPZyXnuQ07i', 'admin', '2026-12-01 00:20:52', 'user_1_52c91b81.jpg'),
(2, 'Petugas Sekolah', 'petugas', '$2y$12$5FmzBjnN0WSMgJ2Xv1B/r.sjcFtEtYxhZN/0vECSRI3XO0bcxMzJS', 'petugas', '2026-12-01 00:20:52', NULL),
(3, 'Budi Santos', 'pelapor1', 'pelapor123', 'pelapor', '2026-12-01 00:20:52', NULL),
(4, 'Pelapor Demo', 'pelapor', '$2y$12$wYKehgjaCbidSDPwQLwUkeOT.8MKkxdkUHbaU7deeXXPu9hWLE8om', 'pelapor', '2026-12-01 00:39:04', NULL),
(5, 'faza', 'faza', '$2y$12$Noa7pOfvuw1nG0PiscTPvuHE/ZnvR3yD.AirLIDu9dTuzSoEpgudy', 'pelapor', '2026-12-08 01:12:33', 'user_5_ccc12a1f.webp'),
(6, 'argan', 'giat', '$2y$12$1NhyGA9DoCUPWmP5Kj361O/F7EzkwZJLLPLTe5uoj4/9Md/nlzv/m', 'pelapor', '2026-12-08 01:35:49', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_pengaduan` (`nomor_pengaduan`),
  ADD KEY `fk_complaints_user` (`user_id`),
  ADD KEY `fk_complaints_category` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `fk_complaints_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_complaints_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
