-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;



-- Dumping structure for table newpadelbookingdb.booking
DROP TABLE IF EXISTS `booking`;
CREATE TABLE IF NOT EXISTS `booking` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `lapangan_id` int DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `total_harga` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled') COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `kode_booking` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_booking` (`kode_booking`),
  KEY `user_id` (`user_id`),
  KEY `lapangan_id` (`lapangan_id`),
  CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`lapangan_id`) REFERENCES `lapangan` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table newpadelbookingdb.booking: ~6 rows (approximately)
INSERT INTO `booking` (`id`, `user_id`, `lapangan_id`, `tanggal`, `jam_mulai`, `jam_selesai`, `total_harga`, `status`, `created_at`, `kode_booking`) VALUES
	(1, 1, 1, '2026-04-08', '13:00:00', '15:00:00', 200000.00, 'confirmed', '2026-04-08 13:11:36', NULL),
	(2, 1, 2, '2026-04-08', '08:00:00', '10:00:00', 300000.00, 'confirmed', '2026-04-08 13:42:56', NULL),
	(3, 1, 3, '2026-04-08', '10:00:00', '00:00:00', -2000000.00, 'confirmed', '2026-04-08 14:36:25', NULL),
	(4, 1, 1, '2026-04-15', '01:21:00', '03:21:00', 200000.00, 'confirmed', '2026-04-15 03:21:31', NULL),
	(5, 1, 1, '2026-04-23', '14:25:00', '16:26:00', 201666.67, 'confirmed', '2026-04-23 05:23:40', NULL),
	(6, 1, 2, '2026-04-23', '14:25:00', '16:26:00', 302500.00, 'confirmed', '2026-04-23 05:28:37', NULL),
	(7, 1, 3, '2026-04-23', '14:50:00', '15:50:00', 200000.00, 'confirmed', '2026-04-23 05:49:46', 'PDL-9AC3CD04');

-- Dumping structure for table newpadelbookingdb.lapangan
DROP TABLE IF EXISTS `lapangan`;
CREATE TABLE IF NOT EXISTS `lapangan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_lapangan` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `harga_per_jam` decimal(10,2) DEFAULT NULL,
  `status` enum('tersedia','tidak tersedia') COLLATE utf8mb4_general_ci DEFAULT 'tersedia',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table newpadelbookingdb.lapangan: ~3 rows (approximately)
INSERT INTO `lapangan` (`id`, `nama_lapangan`, `harga_per_jam`, `status`) VALUES
	(1, 'Lapangan A', 100000.00, 'tersedia'),
	(2, 'Lapangan B', 150000.00, 'tersedia'),
	(3, 'Lapangan C', 200000.00, 'tersedia');

-- Dumping structure for table newpadelbookingdb.pembayaran
DROP TABLE IF EXISTS `pembayaran`;
CREATE TABLE IF NOT EXISTS `pembayaran` (
  `id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int DEFAULT NULL,
  `jumlah` decimal(10,2) DEFAULT NULL,
  `metode` enum('transfer','cash','qris') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('pending','lunas') COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `booking_id` (`booking_id`),
  CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table newpadelbookingdb.pembayaran: ~7 rows (approximately)
INSERT INTO `pembayaran` (`id`, `booking_id`, `jumlah`, `metode`, `status`, `created_at`) VALUES
	(1, 1, 200000.00, 'cash', 'lunas', '2026-04-08 13:12:03'),
	(2, 2, 300000.00, 'transfer', 'lunas', '2026-04-08 13:43:01'),
	(3, 3, -2000000.00, 'transfer', 'lunas', '2026-04-08 14:36:28'),
	(4, 3, -2000000.00, 'transfer', 'lunas', '2026-04-08 14:36:38'),
	(5, 4, 200000.00, 'cash', 'lunas', '2026-04-15 03:21:34'),
	(6, 5, 201666.67, 'cash', 'lunas', '2026-04-23 05:23:56'),
	(7, 6, 302500.00, 'cash', 'lunas', '2026-04-23 05:28:42'),
	(8, 7, 200000.00, 'cash', 'lunas', '2026-04-23 05:49:49');

-- Dumping structure for table newpadelbookingdb.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` enum('user','admin') COLLATE utf8mb4_general_ci DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table newpadelbookingdb.users: ~2 rows (approximately)
INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `created_at`) VALUES
	(1, 'Rafly', 'raflyarrasyid78@gmail.com', '$2y$10$/92mQmwmSlJxaMokm2JMQ.gdNUHkuQIZbTCBfJkrArdDY2iQw19Le', 'user', '2026-04-08 12:41:56'),
	(6, 'Admin', 'admin@padel.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-04-23 05:42:10');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
