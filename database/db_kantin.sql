-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 01, 2027 at 06:06 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kantin`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id_detail` int NOT NULL,
  `id_transaksi` int NOT NULL,
  `id_menu` int NOT NULL,
  `jumlah` int NOT NULL,
  `subtotal` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kantin`
--

CREATE TABLE `kantin` (
  `id_kantin` int NOT NULL,
  `id_penjual` int NOT NULL,
  `nama_kantin` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status_buka` enum('buka','tutup') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'buka'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kantin`
--

INSERT INTO `kantin` (`id_kantin`, `id_penjual`, `nama_kantin`, `status_buka`) VALUES
(1, 2, 'Kantin Bu Siti', 'buka'),
(2, 4, 'Kantin Bu Laras', 'buka'),
(3, 5, 'Kantin Pak Budi', 'buka');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id_menu` int NOT NULL,
  `id_kantin` int NOT NULL,
  `nama_menu` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `harga` int NOT NULL,
  `status_menu` enum('tersedia','habis') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'tersedia',
  `status_verifikasi` enum('menunggu','disetujui','ditolak') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'menunggu',
  `catatan_admin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id_menu`, `id_kantin`, `nama_menu`, `harga`, `status_menu`, `status_verifikasi`, `catatan_admin`) VALUES
(1, 1, 'Ayam Geprek', 15000, 'habis', 'menunggu', NULL),
(2, 1, 'Nasi Goreng', 12000, 'tersedia', 'menunggu', NULL),
(3, 2, 'Martabak Telor', 6000, 'tersedia', 'menunggu', NULL),
(4, 2, 'Cuanki', 10000, 'tersedia', 'menunggu', NULL),
(5, 2, 'Mie Ayam', 12000, 'habis', 'menunggu', NULL),
(6, 2, 'Es Teh', 3000, 'tersedia', 'menunggu', NULL),
(7, 2, 'Susu Nobo', 4000, 'tersedia', 'menunggu', NULL),
(8, 2, 'Kopi  Cappucino', 5000, 'tersedia', 'menunggu', NULL),
(9, 2, 'Gabin', 3000, 'tersedia', 'menunggu', NULL),
(10, 2, 'Risol', 3000, 'tersedia', 'menunggu', NULL),
(11, 2, 'Martabak Manis', 2500, 'habis', 'menunggu', NULL),
(12, 2, 'Mie Jebew', 11000, 'tersedia', 'menunggu', NULL),
(13, 1, 'Nasi Rames', 10000, 'tersedia', 'menunggu', NULL),
(14, 1, 'Jus Alpukat', 8000, 'tersedia', 'menunggu', NULL),
(15, 1, 'Seblak', 15000, 'tersedia', 'menunggu', NULL),
(16, 1, 'Jus Mangga', 8000, 'habis', 'menunggu', NULL),
(17, 1, 'Cireng', 5000, 'tersedia', 'menunggu', NULL),
(18, 1, 'Es Milo', 6000, 'tersedia', 'menunggu', NULL),
(19, 1, 'Ketela Goreng', 3000, 'tersedia', 'menunggu', NULL),
(20, 1, 'Pizza Mini', 3500, 'tersedia', 'menunggu', NULL),
(21, 1, 'Lontong Bumbu', 11000, 'tersedia', 'menunggu', NULL),
(22, 3, 'Opor Ayam', 8000, 'tersedia', 'menunggu', NULL),
(23, 3, 'Mendoan', 1500, 'tersedia', 'menunggu', NULL),
(24, 3, 'Bakso', 10000, 'tersedia', 'menunggu', NULL),
(25, 3, 'Cookies', 5000, 'tersedia', 'menunggu', NULL),
(26, 3, 'Tahu Masak', 8000, 'tersedia', 'menunggu', NULL),
(27, 3, 'Kopi Hangat', 5000, 'tersedia', 'menunggu', NULL),
(28, 3, 'Makaroni', 2500, 'tersedia', 'menunggu', NULL),
(29, 3, 'Le Mineral', 3000, 'tersedia', 'menunggu', NULL),
(30, 3, 'Teh Pucuk', 4000, 'tersedia', 'menunggu', NULL),
(31, 3, 'Piscok', 2000, 'tersedia', 'menunggu', NULL),
(32, 3, 'Brownies', 5000, 'habis', 'menunggu', NULL),
(33, 1, 'Beng-beng', 2000, 'tersedia', 'menunggu', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int NOT NULL,
  `id_user` int NOT NULL,
  `tanggal` date NOT NULL,
  `jam_ambil` time NOT NULL,
  `catatan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `total` int NOT NULL,
  `status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Diproses'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_users` int NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('Administrator','Penjual','Pembeli') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Pembeli',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_users`, `nama`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Admin Sajira', 'adminsajira', '$2y$10$s8EW0OBgK4Q3Wt.xMfGNg.SAVM4Akxm0oeH6v7bGLbYCn/alnU95W', 'Administrator', '2026-12-27 10:32:14'),
(2, 'Bu Siti', 'penjual1', '$2y$10$.jzsThKAkGynqSVSPvH/nOCbfVqHPOHfsgJyY4LuV1mkKrLk4Jtlu', 'Penjual', '2027-01-01 07:09:57'),
(3, 'nadia', 'nadia', '$2y$10$50VzF5aUeImm4X581BOY1.iHzm68S1sdPM08DJQtzh8/SVYbk70u2', 'Pembeli', '2027-01-01 09:12:22'),
(4, 'Bu Laras', 'penjual2', '$2y$10$VsGOMOG8iwQbTzuRGlkoGeGaaojkvXY.Fz.dZ9Hu.CAP/EhcvWmRy', 'Penjual', '2027-01-01 17:25:30'),
(5, 'Pak Budi', 'penjual3', '$2y$10$vwODe5dTZo68p/EMznYtHuyxCiM52DO05KiEHGELSj6.C4.KhihjS', 'Penjual', '2027-01-01 17:45:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_transaksi` (`id_transaksi`),
  ADD KEY `id_menu` (`id_menu`);

--
-- Indexes for table `kantin`
--
ALTER TABLE `kantin`
  ADD PRIMARY KEY (`id_kantin`),
  ADD KEY `id_penjual` (`id_penjual`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`),
  ADD KEY `id_kantin` (`id_kantin`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_users`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kantin`
--
ALTER TABLE `kantin`
  MODIFY `id_kantin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_users` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `kantin`
--
ALTER TABLE `kantin`
  ADD CONSTRAINT `kantin_ibfk_1` FOREIGN KEY (`id_penjual`) REFERENCES `users` (`id_users`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `menu`
--
ALTER TABLE `menu`
  ADD CONSTRAINT `menu_ibfk_1` FOREIGN KEY (`id_kantin`) REFERENCES `kantin` (`id_kantin`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_users`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
