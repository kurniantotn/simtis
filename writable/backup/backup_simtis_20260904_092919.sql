-- Backup SIMTIS
-- Tanggal  : 2026-09-04 09:29:19
-- Database : simtisdb

SET FOREIGN_KEY_CHECKS=0;

-- --------------------------------------------------------
-- Struktur tabel `kecamatans`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `kecamatans`;
CREATE TABLE `kecamatans` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `nama_kecamatan` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data tabel `kecamatans`
INSERT INTO `kecamatans` (`id`, `nama_kecamatan`, `created_at`, `updated_at`) VALUES
('2', 'Arjosari', '2026-05-20 06:44:32', '2026-08-10 13:45:13'),
('3', 'Bandar', '2026-05-20 06:44:45', '2026-05-20 06:44:45'),
('4', 'Donorojo', '2026-05-20 06:45:01', '2026-05-20 06:45:01'),
('5', 'Kebonagung', '2026-05-20 06:45:18', '2026-05-20 06:45:18'),
('6', 'Nawangan', '2026-05-20 06:47:11', '2026-05-20 06:47:11'),
('7', 'Ngadirojo', '2026-05-20 06:47:25', '2026-05-20 06:47:25'),
('8', 'Pacitan', '2026-05-20 06:47:35', '2026-05-20 06:47:35'),
('9', 'Pringkuku', '2026-05-20 06:47:45', '2026-05-20 06:47:45'),
('10', 'Punung', '2026-05-20 06:47:54', '2026-05-20 06:47:54'),
('11', 'Sudimoro', '2026-05-20 06:48:07', '2026-05-20 06:48:07'),
('12', 'Tegalombo', '2026-05-20 06:48:21', '2026-05-20 06:48:21'),
('13', 'Tulakan', '2026-05-20 06:48:32', '2026-05-20 06:48:32');

-- --------------------------------------------------------
-- Struktur tabel `roles`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data tabel `roles`
INSERT INTO `roles` (`id`, `nama`, `keterangan`, `created_at`, `updated_at`) VALUES
('1', 'administrator', 'Administrator Sistem', '2026-05-19 23:18:40', '2026-05-19 16:35:43'),
('2', 'admin', 'Admin Pengelola', '2026-05-19 23:18:40', '2026-05-19 23:18:40'),
('4', 'ka_upt', 'Kepala UPT', '2026-05-19 23:18:40', '2026-05-19 23:18:40'),
('5', 'operator', 'Operator Input', '2026-05-19 16:36:44', '2026-08-10 13:45:03'),
('6', 'kadin', 'Kepala Dinas', '2026-08-10 16:15:05', '2026-08-10 16:15:05'),
('7', 'kabid', 'Kepala Bidang', '2026-09-04 00:23:10', '2026-09-04 00:23:10');

-- --------------------------------------------------------
-- Struktur tabel `sopirs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `sopirs`;
CREATE TABLE `sopirs` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `nama_sopir` varchar(100) NOT NULL,
  `nomor_handphone` varchar(20) NOT NULL,
  `id_truck` int(11) unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sopirs_id_truck_foreign` (`id_truck`),
  CONSTRAINT `sopirs_id_truck_foreign` FOREIGN KEY (`id_truck`) REFERENCES `trucks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data tabel `sopirs`
INSERT INTO `sopirs` (`id`, `nama_sopir`, `nomor_handphone`, `id_truck`, `created_at`, `updated_at`) VALUES
('14', 'Anggyan', '085729338996', '13', '2026-06-10 02:23:31', '2026-06-10 02:23:31'),
('15', 'dhodit', '085729338996', '14', '2026-07-31 02:24:33', '2026-07-31 02:24:33');

-- --------------------------------------------------------
-- Struktur tabel `timbangans`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `timbangans`;
CREATE TABLE `timbangans` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `ticket` varchar(50) NOT NULL,
  `tanggal_timbang1` date NOT NULL,
  `jam_timbang1` time NOT NULL,
  `tanggal_timbang2` date DEFAULT NULL,
  `jam_timbang2` time DEFAULT NULL,
  `id_truck` int(11) unsigned NOT NULL,
  `id_tps` int(11) unsigned NOT NULL,
  `id_sopir` int(11) unsigned NOT NULL,
  `relasi` varchar(100) NOT NULL,
  `berat1` int(11) NOT NULL,
  `berat2` int(11) NOT NULL,
  `berat_netto` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `total` bigint(20) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ticket` (`ticket`),
  KEY `timbangans_id_truck_foreign` (`id_truck`),
  KEY `timbangans_id_tps_foreign` (`id_tps`),
  KEY `timbangans_id_sopir_foreign` (`id_sopir`),
  CONSTRAINT `timbangans_id_sopir_foreign` FOREIGN KEY (`id_sopir`) REFERENCES `sopirs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `timbangans_id_tps_foreign` FOREIGN KEY (`id_tps`) REFERENCES `tps` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `timbangans_id_truck_foreign` FOREIGN KEY (`id_truck`) REFERENCES `trucks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=120 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data tabel `timbangans`
INSERT INTO `timbangans` (`id`, `ticket`, `tanggal_timbang1`, `jam_timbang1`, `tanggal_timbang2`, `jam_timbang2`, `id_truck`, `id_tps`, `id_sopir`, `relasi`, `berat1`, `berat2`, `berat_netto`, `harga`, `total`, `keterangan`, `created_at`, `updated_at`) VALUES
('112', 'TKT-260706031131', '2026-07-06', '03:10:00', '2026-07-06', '10:11:00', '13', '16', '14', 'Dinas Lingkungan Hidup', '6720', '1000', '5720', '250', '1430000', 'oke', '2026-07-06 03:11:31', '2026-08-08 07:55:14'),
('113', 'TKT-260808075346', '2026-08-08', '07:53:00', '2026-08-08', '14:53:00', '13', '16', '14', 'Dinas Lingkungan Hidup', '6720', '4600', '2120', '250', '530000', 'oke', '2026-08-08 07:53:46', '2026-08-08 07:53:46'),
('114', 'TKT-260808081128', '2026-08-08', '08:10:00', '2026-08-08', '15:11:00', '14', '17', '15', 'Dinas Lingkungan Hidup', '6720', '5231', '1489', '0', '0', 'fix', '2026-08-08 08:11:28', '2026-09-04 09:18:16'),
('117', 'TKT-260809205500', '2026-08-09', '20:54:00', '2026-08-23', '20:54:00', '13', '16', '14', '', '6500', '4800', '1700', '0', '0', '', '2026-08-09 20:55:00', '2026-08-10 13:45:31'),
('119', 'TKT-260904090100', '2026-09-04', '05:00:00', '2026-09-04', '05:55:00', '13', '16', '14', 'Dinas PUPR', '5000', '4700', '300', '0', '0', '', '2026-09-04 09:01:00', '2026-09-04 09:17:33');

-- --------------------------------------------------------
-- Struktur tabel `tps`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `tps`;
CREATE TABLE `tps` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `nama_tps` varchar(100) NOT NULL,
  `kecamatan` varchar(100) NOT NULL,
  `id_sopir` int(11) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `kode` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tps_sopir_cascade` (`id_sopir`),
  CONSTRAINT `tps_sopir_cascade` FOREIGN KEY (`id_sopir`) REFERENCES `sopirs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data tabel `tps`
INSERT INTO `tps` (`id`, `nama_tps`, `kecamatan`, `id_sopir`, `created_at`, `updated_at`, `kode`) VALUES
('16', 'TPS Tanjungsari 1', 'Pacitan', '14', '2026-06-10 02:24:25', '2026-06-10 02:24:25', 'TPS-11667184'),
('17', 'TPS TelengRia', 'Pacitan', '15', '2026-07-31 02:25:18', '2026-07-31 02:25:18', 'TPS-24688374'),
('18', 'TPS Minulyo', 'Pacitan', '15', '2026-09-04 08:52:25', '2026-09-04 08:52:25', 'TPS-22994865');

-- --------------------------------------------------------
-- Struktur tabel `trucks`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `trucks`;
CREATE TABLE `trucks` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_polisi` varchar(20) NOT NULL,
  `jenis` varchar(100) NOT NULL,
  `kapasitas` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data tabel `trucks`
INSERT INTO `trucks` (`id`, `nomor_polisi`, `jenis`, `kapasitas`, `created_at`, `updated_at`) VALUES
('13', 'AE 8010 XP', 'Truk Bak Terbuka', '4800', '2026-06-10 02:22:54', '2026-08-10 13:45:19'),
('14', 'AE 1234 XP', 'Truk Bak Terbuka', '5231', '2026-07-31 02:24:01', '2026-07-31 02:24:01');

-- --------------------------------------------------------
-- Struktur tabel `users`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT 'operator',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data tabel `users`
INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
('2', 'Kurnianto Tri Nugroho', 'kurnianto@aknpacitan.ac.id', '$2y$10$anx7YC1y4r6xjItqxkmdTeU.b7XYC/pHAdIOCFX1gsZhg/Vd1amym', 'administrator', '2026-05-19 16:20:10', '2026-05-19 16:20:10'),
('4', 'Bagus', 'bagus@gmail.com', '$2y$10$DhP0OfKZLddGUqZa5r8VyeCaj9gUxGWmXBG1XvkmhvT4LG0wvyYeW', 'operator', '2026-08-10 12:12:06', '2026-08-10 12:12:06'),
('5', 'Ngadimin', 'ngadimin@gmail.com', '$2y$10$psoi95qMPD3chaYujiy3MOSTpOZzIVmZ9FqAwJVzLCfSO2JieCTdm', 'ka_upt', '2026-08-10 13:37:31', '2026-08-10 13:40:52'),
('6', 'Dhodit', 'dhodit@gmail.com', '$2y$10$ph38ukfEuSA00Vnx00VQ.uHWbVLBVU6pqRzoQb4pvpCIjFkw0eape', 'admin', '2026-08-10 16:09:29', '2026-08-10 16:09:29'),
('7', 'Syahrul', 'syahrul@gmail.com', '$2y$10$QZi/4D5s2RABIGmmCIQrLeyiZxumY1X4bToOnYvvMbTx3P1IAGDwu', 'administrator', '2026-08-10 16:12:13', '2026-08-10 16:12:13'),
('8', 'Bu Cici', 'cici@gmail.com', '$2y$10$cR3GNDneRdrchjgG3MZy0.BplwsC2FWclgP4yqX98vDct7239QHVa', 'kadin', '2026-08-10 16:18:01', '2026-09-04 00:26:59'),
('9', 'Pak Kabid', 'kabid@gmail.com', '$2y$10$3xDxs..JBLo4Z/Hs0rMZ1unujMyY0z8N0pccuQXAxOUx7j.yHaXtS', 'kabid', '2026-09-04 00:27:41', '2026-09-04 00:27:41'),
('10', 'Andri', 'andri@gmail.com', '$2y$10$lPIpyEiXmEsCGCEr4BR/sug8D9SafL2FV631nV9f2hdFRlKjgW1C6', 'ka_upt', '2026-09-04 09:22:58', '2026-09-04 09:22:58');

SET FOREIGN_KEY_CHECKS=1;
