-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 30, 2026 at 06:39 AM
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
-- Database: `kost_az_zahra`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int NOT NULL,
  `nama_admin` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_admin`, `username`, `password`) VALUES
(1, 'Developer', 'developer', '$2y$10$DVK1BJNdthZTHZP..VXDXun7OY/2jBs98HZWteKz3G8ShG261jb9.'),
(2, 'Nabila', 'nabila', '$2y$12$AI8Z4bGEdxmqwOUkjUpRNuMhuw9RsGw2JbihM/oZS3YmQFmMm9Spa');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id_booking` int NOT NULL,
  `kode_booking` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_booking` date NOT NULL,
  `tanggal_masuk` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_booking` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_penyewa` int NOT NULL,
  `id_kamar` int NOT NULL,
  `id_admin` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id_booking`, `kode_booking`, `tanggal_booking`, `tanggal_masuk`, `status_booking`, `id_penyewa`, `id_kamar`, `id_admin`) VALUES
(18, NULL, '2026-06-20', '2026-06-20', 'approved', 32, 20, NULL),
(19, NULL, '2026-06-20', '2026-06-20', 'approved', 33, 1, NULL),
(20, NULL, '2026-06-20', '2026-06-20', 'approved', 34, 2, NULL),
(21, NULL, '2026-06-20', '2026-06-20', 'approved', 35, 19, NULL),
(22, NULL, '2026-06-20', '2026-06-20', 'approved', 36, 11, NULL),
(23, NULL, '2026-06-20', '2026-06-20', 'approved', 37, 27, NULL),
(24, NULL, '2026-06-20', '2026-06-20', 'approved', 38, 9, NULL),
(25, NULL, '2026-06-21', '2026-06-21', 'approved', 39, 18, NULL),
(26, NULL, '2026-06-21', '2026-06-21', 'approved', 40, 16, NULL),
(27, NULL, '2026-06-21', '2026-06-21', 'approved', 41, 15, NULL),
(28, NULL, '2026-06-21', '2026-06-21', 'approved', 42, 10, NULL),
(29, NULL, '2026-06-21', '2026-06-21', 'approved', 43, 8, NULL),
(30, NULL, '2026-06-21', '2026-06-21', 'approved', 44, 7, NULL),
(31, NULL, '2026-06-21', '2026-06-21', 'approved', 45, 17, NULL),
(32, 'BK-81635', '2026-06-22', '2026-06-22', 'cancelled', 46, 6, NULL),
(33, 'BK-21861', '2026-06-23', '2026-06-23', 'approved', 47, 3, NULL),
(34, 'BK-26654', '2026-06-24', '2026-06-24', 'approved', 48, 4, NULL),
(35, 'BK-99370', '2026-06-24', '2026-06-24', 'cancelled', 49, 6, NULL),
(36, 'BK-61087', '2026-06-29', '2026-06-29', 'approved', 50, 20, NULL),
(37, 'BK-98600', '2026-06-29', '2026-06-29', 'approved', 51, 19, NULL),
(38, 'BK-88859', '2026-06-29', '2026-06-29', 'approved', 52, 18, NULL),
(39, 'BK-79570', '2026-06-29', '2026-06-29', 'approved', 53, 17, NULL),
(40, 'BK-50545', '2026-06-29', '2026-06-29', 'rejected', 54, 16, NULL),
(41, 'BK-33804', '2026-06-29', '2026-06-29', 'rejected', 55, 16, NULL),
(42, 'BK-83673', '2026-06-30', '2026-06-30', 'pending', 56, 1, NULL),
(43, 'BK-44760', '2026-06-30', '2026-06-30', 'rejected', 57, 2, NULL),
(44, 'BK-79084', '2026-06-30', '2026-06-30', 'approved', 58, 2, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kamar`
--

CREATE TABLE `kamar` (
  `id_kamar` int NOT NULL,
  `nomor_kamar` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lantai` varchar(1) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` int NOT NULL,
  `status_kamar` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int DEFAULT '0',
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `spesifikasi` text COLLATE utf8mb4_unicode_ci,
  `fasilitas` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kamar`
--

INSERT INTO `kamar` (`id_kamar`, `nomor_kamar`, `lantai`, `harga`, `status_kamar`, `urutan`, `gambar`, `spesifikasi`, `fasilitas`) VALUES
(1, 'A1', '1', 500000, 'Booking', 18, 'kamar/ms96002XayKKRcJNhUFJ27gwlXacIjBqX1iPczcd.jpg', NULL, NULL),
(2, 'A2', '1', 500000, 'Terisi', 19, 'kamar/lfQG6L6ePMZJ8agBmR7tVKcgmcz60AdY89ddpKBi.jpg', NULL, NULL),
(3, 'A3', '1', 500000, 'Tersedia', 20, 'kamar/S2locqlaSFISi5EZfsocAvi0sVgx4fVcKG8wFtLy.jpg', NULL, NULL),
(4, 'A4', '1', 500000, 'Tersedia', 21, 'kamar/zAI85KlTn2zUDMvng1JanhYXvkC983hY1GOoyWLS.jpg', 'Ukuran 3x4m, Dekat Dapur', 'Kasur, Lemari Pakaian, Kipas, Meja, Kursi'),
(5, 'A5', '1', 500000, 'Tersedia', 22, 'kamar/vyKqM1fnLtevLqhvaiAeEReJOAHVQFi1LQvCbEWb.jpg', NULL, NULL),
(6, 'A6', '1', 500000, 'Tersedia', 11, 'kamar/ifgjbqMndI3V6peRdWfZ9SdLlLcrOTBFo0NCAqWM.jpg', 'Ukuran 3x4, Menghadap Jendela', 'Kasur, Lemari Pakaian, Kipas, Meja'),
(7, 'A7', '1', 500000, 'Tersedia', 10, 'kamar/3RKuEQZxT74j6rJujURN1X7On0bjkZ2tNCQBj6Th.jpg', 'Ukuran 3x4, Menghadap Jendela', 'Kasur, Lemari Pakaian, Kipas, Meja'),
(8, 'A8', '1', 500000, 'Tersedia', 9, 'kamar/H8r3ysAweOPwzApVkpzifLrK91es5lgYv99FNvLS.jpg', NULL, NULL),
(9, 'A9', '1', 500000, 'Tersedia', 8, 'kamar/12RnyYCXB5zWBVLElJ0eDIkU8x3h6dFBdu1O6l87.jpg', NULL, NULL),
(10, 'A10', '1', 500000, 'Tersedia', 7, 'kamar/hSW8BbbZOVGuaFXYdDYuiVbDUa9nuQAH24mjTGSb.jpg', NULL, NULL),
(11, 'B1', '1', 500000, 'Tersedia', 12, 'kamar/IGZja0e5Q5bjRKgacIQI5wAwyXjPl77KkI6dZwyS.jpg', NULL, NULL),
(12, 'B2', '1', 500000, 'Tersedia', 13, 'kamar/DU6byVevthq3VNp1ss37fXRwe7emU6zzDdQfyqzK.jpg', 'Ukuran 3x4m, Menghadap Jendela', 'Kasur, Lemari Pakaian, Meja, Kursi, Kopas'),
(13, 'B3', '1', 500000, 'Tersedia', 14, 'kamar/heuGJejaDuDyhX8WEb0LhNya0rX0UVZYsAzdnUwV.jpg', NULL, NULL),
(14, 'B4', '1', 500000, 'Tersedia', 15, 'kamar/PQ6ccbEpX3P4UT2FEtuECFBQzPx0EGvEfnq0QRq6.jpg', NULL, NULL),
(15, 'B5', '1', 500000, 'Tersedia', 6, 'kamar/ETQw8ACcjXA3Unxg8CfYfGEygwRAKDC7KWe4KcSI.jpg', NULL, NULL),
(16, 'B6', '1', 500000, 'Tersedia', 5, 'kamar/eJtdyBmNKUE74Jy7RHfWH8Xaf2uIQ8gUPPEywlI5.jpg', NULL, NULL),
(17, 'B7', '1', 500000, 'Terisi', 4, 'kamar/Z7apHXBL4UrR9y3oP4zlfF4uWWXjTDlsvCxSQvaa.jpg', 'Ukuran 3x4m, Jendela hadap luar', 'Kasur, Lemari Pakaian, Kipas, Meja'),
(18, 'B8', '1', 500000, 'Terisi', 3, 'kamar/UMB0KtBR7auX09xUR5Ew5ZaXoAhVCDl6oWEqeqa8.jpg', 'Ukuran 3x4m, Menghadap Jendela', 'Kasur, Lemari Pakaian, Kipas'),
(19, 'B9', '1', 600000, 'Terisi', 2, 'kamar/arwsdpJuCyieq97lUNnvL7DrKxM74G8aZruWiZpn.jpg', 'Ukuran 3x4m, Menghadap Jendela', 'Kasu, Lemari Pakaian, Kipas, WiFi'),
(20, 'B10', '1', 500000, 'Terisi', 1, 'kamar/bVQo9gRerBWboUEPVaIBgHi24yxCvpUhmEreo5zn.jpg', 'Ukuran 3x4m, Menghadap Jendela', 'Kasur, Lemari Pakaian, Kipas'),
(21, 'C1', '1', 500000, 'Tersedia', 33, 'kamar/jD6t4CnDgs6zeUQnkpZH3frNO5sLzCwnX79wo9kH.jpg', NULL, NULL),
(22, 'C2', '1', 500000, 'Tersedia', 32, 'kamar/PchhYDcodjELYVPz8xSLfOePm5mziPgCeUo01eCY.jpg', NULL, NULL),
(23, 'C3', '1', 500000, 'Tersedia', 31, 'kamar/y4I2o002gFeS1l5x5G6zi7GlhjnhsCTQl1Pw2yOi.jpg', NULL, NULL),
(24, 'C4', '1', 500000, 'Tersedia', 30, 'kamar/8Mp8NDUEMaVuz7J7c7sDRUOVWlgLCJ9WAcEy9Yqm.jpg', NULL, NULL),
(25, 'C5', '1', 500000, 'Tersedia', 29, 'kamar/JqVuWoOoz839oXDrGAinaGHNS76IvAzAByCDZYi3.jpg', NULL, NULL),
(26, 'C6', '1', 500000, 'Tersedia', 26, 'kamar/O4DojE755Tj5rnZJQNf3rjnOqXZdWnl9hImtU9Sr.jpg', NULL, NULL),
(27, 'C7', '1', 500000, 'Tersedia', 25, 'kamar/Xy1kBEix090r3sfZHgUNDXbJ7OMtm68Qp8UO3mUU.jpg', NULL, NULL),
(28, 'A1', '2', 500000, 'Tersedia', 18, 'kamar/LMRTctPLiYBuZmnNE0AqPJf2SR3ZvdVe28KlUTWK.jpg', NULL, NULL),
(29, 'A2', '2', 500000, 'Tersedia', 19, 'kamar/Mplv4NEAM1ljOTTe1v8KXM5ki0W8F893Ha8yzFsL.jpg', NULL, NULL),
(30, 'A3', '2', 500000, 'Tersedia', 20, 'kamar/qLlYXr9hTXT2BfhdfYi1bQVXUBmITWVsPcgPpIOQ.jpg', NULL, NULL),
(31, 'A4', '2', 500000, 'Tersedia', 21, 'kamar/phy7kFwMbGLCOH9zmqzrAQkcqq9ROcqKJrUKxeIz.jpg', NULL, NULL),
(32, 'A5', '2', 500000, 'Tersedia', 22, 'kamar/pGOMZ79WaMJnBOrtP6Tlv20DflaUVd0SZGbfid88.jpg', NULL, NULL),
(33, 'A6', '2', 500000, 'Tersedia', 11, 'kamar/jdGPl0gVw94KlvpiVDRawnfIY6Bm6wkFx1gN43xR.jpg', NULL, NULL),
(34, 'A7', '2', 500000, 'Tersedia', 10, 'kamar/kB5Lr2ZS2zh87nnflwGwWgh0PoTYWiZQqoAUNFAp.jpg', NULL, NULL),
(35, 'A8', '2', 500000, 'Tersedia', 9, 'kamar/0PGkgsjZhG9ipKG5tHty5yGY0OvjjSdWTgyj3odZ.jpg', NULL, NULL),
(36, 'A9', '2', 500000, 'Tersedia', 8, 'kamar/jdxwrHgg9KchrASGCTavEFIchH1EjX0WT9uUiQIw.jpg', NULL, NULL),
(37, 'A10', '2', 500000, 'Tersedia', 7, 'kamar/M6BISFvAd8XMtsSVSOkO5KuOkTfFcW5bwfJYLl8n.jpg', NULL, NULL),
(38, 'B1', '2', 500000, 'Tersedia', 12, 'kamar/ADe2sqIX632KzCKSL7CSrQTT2qqsjtdkuGTnMnrV.jpg', 'Ukuran 3x4m, Menghadap Jendela', 'Kasur, Lemari Pakaian, Kipas, Meja'),
(39, 'B2', '2', 500000, 'Tersedia', 13, 'kamar/poUs4518VssYCuy8YLnuvzV7vQ61GE7UUskozEwX.jpg', NULL, NULL),
(40, 'B3', '2', 500000, 'Tersedia', 14, 'kamar/6efOw9LUzbnUtlsTdoDGBWnaZBV5LXeHLcTRS0rV.jpg', NULL, NULL),
(41, 'B4', '2', 500000, 'Tersedia', 15, 'kamar/TJWYihOjybcukzmJ4xLJnxbF4ZeL3FNeRkRoxd5A.jpg', NULL, NULL),
(42, 'B5', '2', 500000, 'Tersedia', 6, 'kamar/CIQsNFxIaKxG6ylXTKxSWFtiCl5n7sy5CoYro62Q.jpg', NULL, NULL),
(43, 'B6', '2', 500000, 'Tersedia', 5, 'kamar/MTJ0ZQJfhMW1zD2FgSM53rysV4ua7CTS7880vvkX.jpg', NULL, NULL),
(44, 'B7', '2', 500000, 'Tersedia', 4, 'kamar/O0BrKjIbyd45RtDDgQuOJFFGVNeM5hrvzYPjCeGM.jpg', NULL, NULL),
(45, 'B8', '2', 500000, 'Tersedia', 3, 'kamar/WBFF3rP19sRw4Freq5mhCNG77DZmK3qqK6VX0Q2D.jpg', NULL, NULL),
(46, 'B9', '2', 500000, 'Tersedia', 2, 'kamar/WxGTOF2I9EKt6xGyqusxQT36pt0Q6owrONEws1Ha.jpg', NULL, NULL),
(47, 'B10', '2', 500000, 'Tersedia', 1, 'kamar/LGrJ1o8DSqxfxkU1pjUVPvXOGueZDmVeDndBHSIQ.jpg', NULL, NULL),
(48, 'C1', '2', 500000, 'Tersedia', 33, 'kamar/prZvBjO3KoaqVozKB1SHKAuUK7odkIRnRcRPH1Ov.jpg', NULL, NULL),
(49, 'C2', '2', 500000, 'Tersedia', 32, 'kamar/ubTcPGu0R8NNArioQ7Mo6AcBPWijd2GYCFyJ0JQ6.jpg', NULL, NULL),
(50, 'C3', '2', 500000, 'Tersedia', 31, 'kamar/QmKXJgatMDY9cdF00wI7GP4baTBTarnZErcPfE5J.jpg', NULL, NULL),
(51, 'C4', '2', 500000, 'Tersedia', 30, 'kamar/ua3SmZ8aYgIeSjFxMGY8MsQ1wsmfWRP2VgxOtHhX.jpg', NULL, NULL),
(52, 'C5', '2', 500000, 'Tersedia', 29, 'kamar/4K8DDB28n9tIw91OUTCajSWYvCujYPJ27aWmUD76.jpg', NULL, NULL),
(53, 'C6', '2', 500000, 'Tersedia', 26, 'kamar/jxMSSQmvn9vsMm2uCOsfIqcAWAukZM00RChncE6h.jpg', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '2026_06_06_043447_create_sessions_table', 2),
(3, '2026_06_14_151601_create_admin_table', 3),
(4, '2026_06_14_151601_create_booking_table', 3),
(5, '2026_06_14_151601_create_kamar_table', 3),
(6, '2026_06_14_151601_create_pembayaran_table', 3),
(7, '2026_06_14_151601_create_penyewa_table', 3),
(8, '2026_06_20_132031_add_status_penyewa_column', 4),
(9, '2026_06_22_074447_add_kode_booking_to_bookng_table', 5),
(10, '2026_06_30_040930_create_admin_table', 0),
(11, '2026_06_30_040930_create_booking_table', 0),
(12, '2026_06_30_040930_create_cache_table', 0),
(13, '2026_06_30_040930_create_cache_locks_table', 0),
(14, '2026_06_30_040930_create_kamar_table', 0),
(15, '2026_06_30_040930_create_pembayaran_table', 0),
(16, '2026_06_30_040930_create_penyewa_table', 0),
(17, '2026_06_30_040930_create_sessions_table', 0);

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int NOT NULL,
  `id_booking` int NOT NULL,
  `tanggal_pembayaran` date NOT NULL,
  `jumlah_dibayar` decimal(15,0) NOT NULL,
  `metode_pembayaran` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_pembayaran` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_booking`, `tanggal_pembayaran`, `jumlah_dibayar`, `metode_pembayaran`, `status_pembayaran`) VALUES
(17, 18, '2026-06-20', '150000', 'QRIS', 'lunas'),
(18, 19, '2026-06-20', '150000', 'QRIS', 'lunas'),
(19, 20, '2026-06-20', '150000', 'QRIS', 'lunas'),
(20, 21, '2026-06-20', '180000', 'QRIS', 'lunas'),
(21, 22, '2026-06-20', '150000', 'QRIS', 'lunas'),
(22, 23, '2026-06-20', '150000', 'QRIS', 'lunas'),
(23, 24, '2026-06-20', '150000', 'QRIS', 'lunas'),
(24, 25, '2026-06-21', '150000', 'QRIS', 'lunas'),
(25, 26, '2026-06-21', '150000', 'QRIS', 'lunas'),
(26, 27, '2026-06-21', '150000', 'QRIS', 'lunas'),
(27, 28, '2026-06-21', '150000', 'QRIS', 'lunas'),
(28, 29, '2026-06-21', '150000', 'QRIS', 'lunas'),
(29, 30, '2026-06-21', '150000', 'QRIS', 'lunas'),
(30, 31, '2026-06-21', '150000', 'QRIS', 'lunas'),
(31, 32, '2026-06-22', '150000', 'QRIS', 'refund_pending'),
(32, 33, '2026-06-23', '150000', 'QRIS', 'lunas'),
(33, 34, '2026-06-24', '150000', 'QRIS', 'lunas'),
(34, 35, '2026-06-24', '150000', 'QRIS', 'refund_pending'),
(35, 36, '2026-06-29', '150000', 'QRIS', 'lunas'),
(36, 37, '2026-06-29', '180000', 'QRIS', 'lunas'),
(37, 38, '2026-06-29', '150000', 'QRIS', 'lunas'),
(38, 39, '2026-06-29', '150000', 'QRIS', 'lunas'),
(39, 40, '2026-06-29', '150000', 'QRIS', 'gagal'),
(40, 41, '2026-06-29', '150000', 'QRIS', 'gagal'),
(41, 42, '2026-06-30', '150000', 'QRIS', 'pending'),
(42, 43, '2026-06-30', '150000', 'QRIS', 'gagal'),
(43, 44, '2026-06-30', '150000', 'QRIS', 'lunas');

-- --------------------------------------------------------

--
-- Table structure for table `penyewa`
--

CREATE TABLE `penyewa` (
  `id_penyewa` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_penyewa` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'nonaktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penyewa`
--

INSERT INTO `penyewa` (`id_penyewa`, `nama`, `no_hp`, `alamat`, `status_penyewa`) VALUES
(32, 'Sayur Kangkung', '123123123123', 'Kebun Pak Suripto', 'nonaktif'),
(33, 'Sayur Bayam', '123123123123', 'Kebun Pak Jayadi', 'nonaktif'),
(34, 'Sayur Sawi', '354345345345', 'Kebun Pak Udin', 'nonaktif'),
(35, 'Sayur Paku', '678678678678', 'Kebun Pak Udin', 'nonaktif'),
(36, 'Sayur Brocoli', '123098345876', 'Kebun Pak Samsul', 'nonaktif'),
(37, 'Kacang Panjang', '987345982345', 'Kebun Pak Ahmed', 'nonaktif'),
(38, 'Labu', '345978234987', 'Kebun Pak Joyo', 'nonaktif'),
(39, 'Kacang Polong', '123876345876', 'Bekasi', 'nonaktif'),
(40, 'Nila Goreng', '123098345876', 'Cikampek', 'nonaktif'),
(41, 'Koi Goreng', '675876345876', 'Kolam Pak Jamal', 'nonaktif'),
(42, 'Nasi Kentang', '3485384836', 'Warung Pak Lurah', 'nonaktif'),
(43, 'Torpedo Sapi', '345876234098', 'Sapi Pak Amir', 'nonaktif'),
(44, 'Tempura', '3453486234298', 'Dari Warung Pak Juki Di Jepang', 'nonaktif'),
(45, 'Jangkrik Goreng', '456678345678', 'Cikampek', 'nonaktif'),
(46, 'Developer', '085716663288', 'Kikus', 'nonaktif'),
(47, 'Samsudin', '082286699285', 'TENJOOOOOOO TEMENNYA TUBAGUS', 'nonaktif'),
(48, 'developer', '085716663288', 'Ciater', 'nonaktif'),
(49, 'Nasi Developer', '085716663288', 'Ciater', 'nonaktif'),
(50, 'Nasi Iga Bakar', '123345123345', 'Kampus Viktor', 'aktif'),
(51, 'Bakar Bakar', '234345234345', 'Bakarang', 'aktif'),
(52, 'Fathur', '234345324234', 'Bekasi', 'aktif'),
(53, 'Kan', '56345456234', 'makan', 'aktif'),
(54, 'kabakdfbaksdbf', '34534345345', 'efefawerf', 'nonaktif'),
(55, 'Ikan Knanannt', '3453453563', 'asfasdfasfd', 'nonaktif'),
(56, 'makanan lele', '23443552341', 'empang pak yasin', 'nonaktif'),
(57, 'Nenek GIla', '081947310523', 'Kost Kamal', 'nonaktif'),
(58, 'Bini Diaz', '081947310523', 'Depok', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('3kWpKDvQXRNK9z8vjgbOc36e1YIXqslThJu6IvwS', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'eyJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sIl90b2tlbiI6Im1EbHNrV2x4OUF1aG1GRmcwMGZBNGJjRXphcGp3c1JMWHdVem50dG8iLCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6Im1haW4ifX0=', 1782791840);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id_booking`),
  ADD UNIQUE KEY `booking_kode_booking_unique` (`kode_booking`),
  ADD KEY `id_penyewa` (`id_penyewa`),
  ADD KEY `id_kamar` (`id_kamar`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id_kamar`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `pembayaran_id_booking_index` (`id_booking`);

--
-- Indexes for table `penyewa`
--
ALTER TABLE `penyewa`
  ADD PRIMARY KEY (`id_penyewa`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id_booking` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id_kamar` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `penyewa`
--
ALTER TABLE `penyewa`
  MODIFY `id_penyewa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
