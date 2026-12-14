-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Des 2024 pada 08.29
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inventorigudang`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_log`
--

CREATE TABLE `activity_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `log_name` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `causer_type` varchar(255) DEFAULT NULL,
  `causer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `batch_uuid` char(36) DEFAULT NULL,
  `event` varchar(225) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `activity_log`
--

INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `event`, `created_at`, `updated_at`) VALUES
(18, 'default', 'created', 'App\\Models\\Jenis', 1, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":1,\"jenis_barang\":\"Rempah - rempah\",\"user_id\":1,\"created_at\":\"2024-12-14T09:50:59.000000Z\",\"updated_at\":\"2024-12-14T09:50:59.000000Z\"}}', NULL, NULL, '2024-12-14 02:51:00', '2024-12-14 02:51:00'),
(19, 'default', 'updated', 'App\\Models\\Jenis', 1, 'App\\Models\\User', 1, '{\"attributes\":{\"jenis_barang\":\"Rempah Aromatik\",\"updated_at\":\"2024-12-14T09:53:50.000000Z\"},\"old\":{\"jenis_barang\":\"Rempah - rempah\",\"updated_at\":\"2024-12-14T09:50:59.000000Z\"}}', NULL, NULL, '2024-12-14 02:53:50', '2024-12-14 02:53:50'),
(20, 'default', 'created', 'App\\Models\\Jenis', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":2,\"jenis_barang\":\"rempah\",\"user_id\":1,\"created_at\":\"2024-12-14T09:54:43.000000Z\",\"updated_at\":\"2024-12-14T09:54:43.000000Z\"}}', NULL, NULL, '2024-12-14 02:54:43', '2024-12-14 02:54:43'),
(21, 'default', 'updated', 'App\\Models\\Jenis', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"jenis_barang\":\"Rempah Kering\",\"updated_at\":\"2024-12-14T09:54:52.000000Z\"},\"old\":{\"jenis_barang\":\"rempah\",\"updated_at\":\"2024-12-14T09:54:43.000000Z\"}}', NULL, NULL, '2024-12-14 02:54:52', '2024-12-14 02:54:52'),
(22, 'default', 'created', 'App\\Models\\Jenis', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":3,\"jenis_barang\":\"Bahan Pemanis\",\"user_id\":1,\"created_at\":\"2024-12-14T09:55:05.000000Z\",\"updated_at\":\"2024-12-14T09:55:05.000000Z\"}}', NULL, NULL, '2024-12-14 02:55:05', '2024-12-14 02:55:05'),
(23, 'default', 'created', 'App\\Models\\Jenis', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":4,\"jenis_barang\":\"Kacang\",\"user_id\":1,\"created_at\":\"2024-12-14T09:56:40.000000Z\",\"updated_at\":\"2024-12-14T09:56:40.000000Z\"}}', NULL, NULL, '2024-12-14 02:56:40', '2024-12-14 02:56:40'),
(24, 'default', 'created', 'App\\Models\\Customer', 1, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":1,\"customer\":\"Cia\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T09:58:17.000000Z\",\"updated_at\":\"2024-12-14T09:58:17.000000Z\"}}', NULL, NULL, '2024-12-14 02:58:17', '2024-12-14 02:58:17'),
(25, 'default', 'created', 'App\\Models\\Customer', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":2,\"customer\":\"Roni\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T09:58:30.000000Z\",\"updated_at\":\"2024-12-14T09:58:30.000000Z\"}}', NULL, NULL, '2024-12-14 02:58:30', '2024-12-14 02:58:30'),
(26, 'default', 'updated', 'App\\Models\\Customer', 1, 'App\\Models\\User', 1, '{\"attributes\":{\"customer\":\"Kia\",\"updated_at\":\"2024-12-14T09:58:51.000000Z\"},\"old\":{\"customer\":\"Cia\",\"updated_at\":\"2024-12-14T09:58:17.000000Z\"}}', NULL, NULL, '2024-12-14 02:58:51', '2024-12-14 02:58:51'),
(27, 'default', 'created', 'App\\Models\\Customer', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":3,\"customer\":\"Josua\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T09:59:00.000000Z\",\"updated_at\":\"2024-12-14T09:59:00.000000Z\"}}', NULL, NULL, '2024-12-14 02:59:00', '2024-12-14 02:59:00'),
(28, 'default', 'created', 'App\\Models\\Supplier', 1, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":1,\"supplier\":\"Cv. Bambo\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T09:59:53.000000Z\",\"updated_at\":\"2024-12-14T09:59:53.000000Z\"}}', NULL, NULL, '2024-12-14 02:59:53', '2024-12-14 02:59:53'),
(29, 'default', 'created', 'App\\Models\\Supplier', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":2,\"supplier\":\"Cv. ZLU\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T10:00:08.000000Z\",\"updated_at\":\"2024-12-14T10:00:08.000000Z\"}}', NULL, NULL, '2024-12-14 03:00:08', '2024-12-14 03:00:08'),
(30, 'default', 'created', 'App\\Models\\Supplier', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":3,\"supplier\":\"Cv. Hrv\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T10:00:26.000000Z\",\"updated_at\":\"2024-12-14T10:00:26.000000Z\"}}', NULL, NULL, '2024-12-14 03:00:26', '2024-12-14 03:00:26'),
(31, 'default', 'created', 'App\\Models\\Supplier', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":4,\"supplier\":\"UD. Lotus\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T10:01:03.000000Z\",\"updated_at\":\"2024-12-14T10:01:03.000000Z\"}}', NULL, NULL, '2024-12-14 03:01:03', '2024-12-14 03:01:03'),
(32, 'default', 'updated', 'App\\Models\\Supplier', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"supplier\":\"UD. Hrv\",\"updated_at\":\"2024-12-14T10:01:16.000000Z\"},\"old\":{\"supplier\":\"Cv. Hrv\",\"updated_at\":\"2024-12-14T10:00:26.000000Z\"}}', NULL, NULL, '2024-12-14 03:01:16', '2024-12-14 03:01:16'),
(33, 'default', 'updated', 'App\\Models\\Supplier', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"supplier\":\"UD. ZLU\",\"updated_at\":\"2024-12-14T10:01:22.000000Z\"},\"old\":{\"supplier\":\"Cv. ZLU\",\"updated_at\":\"2024-12-14T10:00:08.000000Z\"}}', NULL, NULL, '2024-12-14 03:01:22', '2024-12-14 03:01:22'),
(34, 'default', 'updated', 'App\\Models\\Supplier', 1, 'App\\Models\\User', 1, '{\"attributes\":{\"supplier\":\"UD. Bambo\",\"updated_at\":\"2024-12-14T10:01:28.000000Z\"},\"old\":{\"supplier\":\"Cv. Bambo\",\"updated_at\":\"2024-12-14T09:59:53.000000Z\"}}', NULL, NULL, '2024-12-14 03:01:28', '2024-12-14 03:01:28'),
(35, 'default', 'created', 'App\\Models\\Supplier', 5, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":5,\"supplier\":\"UD. Mamamia\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T10:01:40.000000Z\",\"updated_at\":\"2024-12-14T10:01:40.000000Z\"}}', NULL, NULL, '2024-12-14 03:01:40', '2024-12-14 03:01:40'),
(36, 'default', 'created', 'App\\Models\\Supplier', 6, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":6,\"supplier\":\"UD. Bintang\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T10:02:02.000000Z\",\"updated_at\":\"2024-12-14T10:02:02.000000Z\"}}', NULL, NULL, '2024-12-14 03:02:02', '2024-12-14 03:02:02'),
(37, 'default', 'created', 'App\\Models\\Supplier', 7, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":7,\"supplier\":\"Cv. Top Fresh\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T10:02:20.000000Z\",\"updated_at\":\"2024-12-14T10:02:20.000000Z\"}}', NULL, NULL, '2024-12-14 03:02:20', '2024-12-14 03:02:20'),
(38, 'default', 'created', 'App\\Models\\Supplier', 8, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":8,\"supplier\":\"Cv. Mas Hijau\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T10:02:35.000000Z\",\"updated_at\":\"2024-12-14T10:02:35.000000Z\"}}', NULL, NULL, '2024-12-14 03:02:35', '2024-12-14 03:02:35'),
(39, 'default', 'created', 'App\\Models\\Supplier', 9, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":9,\"supplier\":\"Cv. SASP\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T10:02:49.000000Z\",\"updated_at\":\"2024-12-14T10:02:49.000000Z\"}}', NULL, NULL, '2024-12-14 03:02:49', '2024-12-14 03:02:49'),
(40, 'default', 'created', 'App\\Models\\Supplier', 10, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":10,\"supplier\":\"UD. Oke\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T10:03:29.000000Z\",\"updated_at\":\"2024-12-14T10:03:29.000000Z\"}}', NULL, NULL, '2024-12-14 03:03:29', '2024-12-14 03:03:29'),
(41, 'default', 'created', 'App\\Models\\Supplier', 11, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":11,\"supplier\":\"Mlm Kuning\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T10:04:12.000000Z\",\"updated_at\":\"2024-12-14T10:04:12.000000Z\"}}', NULL, NULL, '2024-12-14 03:04:12', '2024-12-14 03:04:12'),
(42, 'default', 'created', 'App\\Models\\Supplier', 12, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":12,\"supplier\":\"UD. Growes\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T10:04:21.000000Z\",\"updated_at\":\"2024-12-14T10:04:21.000000Z\"}}', NULL, NULL, '2024-12-14 03:04:21', '2024-12-14 03:04:21'),
(43, 'default', 'created', 'App\\Models\\Supplier', 13, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":13,\"supplier\":\"Cv. Sangkaya\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T10:04:34.000000Z\",\"updated_at\":\"2024-12-14T10:04:34.000000Z\"}}', NULL, NULL, '2024-12-14 03:04:34', '2024-12-14 03:04:34'),
(44, 'default', 'created', 'App\\Models\\Supplier', 14, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":14,\"supplier\":\"Cv. Bross\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T10:05:04.000000Z\",\"updated_at\":\"2024-12-14T10:05:04.000000Z\"}}', NULL, NULL, '2024-12-14 03:05:04', '2024-12-14 03:05:04'),
(45, 'default', 'created', 'App\\Models\\Supplier', 15, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":15,\"supplier\":\"UD. Bakri\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T10:05:14.000000Z\",\"updated_at\":\"2024-12-14T10:05:14.000000Z\"}}', NULL, NULL, '2024-12-14 03:05:14', '2024-12-14 03:05:14'),
(46, 'default', 'created', 'App\\Models\\Supplier', 16, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":16,\"supplier\":\"UD. Sultan\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T10:05:25.000000Z\",\"updated_at\":\"2024-12-14T10:05:25.000000Z\"}}', NULL, NULL, '2024-12-14 03:05:25', '2024-12-14 03:05:25'),
(47, 'default', 'created', 'App\\Models\\Satuan', 1, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":1,\"created_at\":\"2024-12-14T10:06:50.000000Z\",\"updated_at\":\"2024-12-14T10:06:50.000000Z\",\"satuan\":\"1\",\"user_id\":1}}', NULL, NULL, '2024-12-14 03:06:50', '2024-12-14 03:06:50'),
(48, 'default', 'created', 'App\\Models\\Satuan', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":2,\"created_at\":\"2024-12-14T10:06:55.000000Z\",\"updated_at\":\"2024-12-14T10:06:55.000000Z\",\"satuan\":\"5\",\"user_id\":1}}', NULL, NULL, '2024-12-14 03:06:55', '2024-12-14 03:06:55'),
(49, 'default', 'created', 'App\\Models\\Satuan', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":3,\"created_at\":\"2024-12-14T10:06:59.000000Z\",\"updated_at\":\"2024-12-14T10:06:59.000000Z\",\"satuan\":\"10\",\"user_id\":1}}', NULL, NULL, '2024-12-14 03:06:59', '2024-12-14 03:06:59'),
(50, 'default', 'created', 'App\\Models\\Satuan', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":4,\"created_at\":\"2024-12-14T10:07:03.000000Z\",\"updated_at\":\"2024-12-14T10:07:03.000000Z\",\"satuan\":\"15\",\"user_id\":1}}', NULL, NULL, '2024-12-14 03:07:03', '2024-12-14 03:07:03'),
(51, 'default', 'created', 'App\\Models\\Satuan', 5, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":5,\"created_at\":\"2024-12-14T10:07:08.000000Z\",\"updated_at\":\"2024-12-14T10:07:08.000000Z\",\"satuan\":\"20\",\"user_id\":1}}', NULL, NULL, '2024-12-14 03:07:08', '2024-12-14 03:07:08'),
(52, 'default', 'created', 'App\\Models\\Satuan', 6, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":6,\"created_at\":\"2024-12-14T10:07:15.000000Z\",\"updated_at\":\"2024-12-14T10:07:15.000000Z\",\"satuan\":\"50\",\"user_id\":1}}', NULL, NULL, '2024-12-14 03:07:15', '2024-12-14 03:07:15'),
(53, 'default', 'created', 'App\\Models\\Satuan', 7, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":7,\"created_at\":\"2024-12-14T10:07:20.000000Z\",\"updated_at\":\"2024-12-14T10:07:20.000000Z\",\"satuan\":\"100\",\"user_id\":1}}', NULL, NULL, '2024-12-14 03:07:20', '2024-12-14 03:07:20'),
(54, 'default', 'created', 'App\\Models\\Satuan', 8, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":8,\"created_at\":\"2024-12-14T10:38:41.000000Z\",\"updated_at\":\"2024-12-14T10:38:41.000000Z\",\"satuan\":\"25\",\"user_id\":1}}', NULL, NULL, '2024-12-14 03:38:41', '2024-12-14 03:38:41'),
(55, 'default', 'created', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":2,\"created_at\":\"2024-12-14T10:41:53.000000Z\",\"updated_at\":\"2024-12-14T10:41:53.000000Z\",\"kode_barang\":\"BRG-83869\",\"nama_barang\":\"Bawang Putih\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/WhatsApp Image 2024-12-14 at 16.41.02_25d82465.jpg\",\"stok_minimum\":50,\"stok\":0,\"user_id\":1,\"jenis_id\":1,\"satuan_id\":5}}', NULL, NULL, '2024-12-14 03:41:53', '2024-12-14 03:41:53'),
(56, 'default', 'created', 'App\\Models\\Barang', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":3,\"created_at\":\"2024-12-14T10:42:42.000000Z\",\"updated_at\":\"2024-12-14T10:42:42.000000Z\",\"kode_barang\":\"BRG-38187\",\"nama_barang\":\"Bawang Bombai\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/WhatsApp Image 2024-12-14 at 16.44.35_235642fb.jpg\",\"stok_minimum\":50,\"stok\":0,\"user_id\":1,\"jenis_id\":1,\"satuan_id\":5}}', NULL, NULL, '2024-12-14 03:42:42', '2024-12-14 03:42:42'),
(57, 'default', 'created', 'App\\Models\\Barang', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":4,\"created_at\":\"2024-12-14T10:43:24.000000Z\",\"updated_at\":\"2024-12-14T10:43:24.000000Z\",\"kode_barang\":\"BRG-38481\",\"nama_barang\":\"Bawang Merah Peking\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/WhatsApp Image 2024-12-14 at 16.44.33_117bcb20.jpg\",\"stok_minimum\":20,\"stok\":0,\"user_id\":1,\"jenis_id\":1,\"satuan_id\":3}}', NULL, NULL, '2024-12-14 03:43:24', '2024-12-14 03:43:24'),
(58, 'default', 'created', 'App\\Models\\Barang', 5, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":5,\"created_at\":\"2024-12-14T10:44:18.000000Z\",\"updated_at\":\"2024-12-14T10:44:18.000000Z\",\"kode_barang\":\"BRG-79252\",\"nama_barang\":\"Ketumbar\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/WhatsApp Image 2024-12-14 at 16.45.28_73238d37.jpg\",\"stok_minimum\":10,\"stok\":0,\"user_id\":1,\"jenis_id\":2,\"satuan_id\":8}}', NULL, NULL, '2024-12-14 03:44:18', '2024-12-14 03:44:18'),
(59, 'default', 'created', 'App\\Models\\Barang', 6, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":6,\"created_at\":\"2024-12-14T10:45:26.000000Z\",\"updated_at\":\"2024-12-14T10:45:26.000000Z\",\"kode_barang\":\"BRG-36204\",\"nama_barang\":\"Bunga Lawang\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/WhatsApp Image 2024-12-14 at 17.44.58_a94f8f68.jpg\",\"stok_minimum\":10,\"stok\":0,\"user_id\":1,\"jenis_id\":2,\"satuan_id\":3}}', NULL, NULL, '2024-12-14 03:45:26', '2024-12-14 03:45:26'),
(60, 'default', 'created', 'App\\Models\\Barang', 7, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":7,\"created_at\":\"2024-12-14T10:46:41.000000Z\",\"updated_at\":\"2024-12-14T10:46:41.000000Z\",\"kode_barang\":\"BRG-28192\",\"nama_barang\":\"Gula Merah\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/WhatsApp Image 2024-12-14 at 17.44.58_a94f8f68.jpg\",\"stok_minimum\":20,\"stok\":0,\"user_id\":1,\"jenis_id\":3,\"satuan_id\":3}}', NULL, NULL, '2024-12-14 03:46:41', '2024-12-14 03:46:41'),
(61, 'default', 'created', 'App\\Models\\Barang', 8, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":8,\"created_at\":\"2024-12-14T10:47:33.000000Z\",\"updated_at\":\"2024-12-14T10:47:33.000000Z\",\"kode_barang\":\"BRG-85754\",\"nama_barang\":\"Kacang Hijau\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/WhatsApp Image 2024-12-14 at 16.45.28_73238d37.jpg\",\"stok_minimum\":5,\"stok\":0,\"user_id\":1,\"jenis_id\":4,\"satuan_id\":8}}', NULL, NULL, '2024-12-14 03:47:33', '2024-12-14 03:47:33'),
(62, 'default', 'created', 'App\\Models\\Barang', 9, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":9,\"created_at\":\"2024-12-14T10:48:13.000000Z\",\"updated_at\":\"2024-12-14T10:48:13.000000Z\",\"kode_barang\":\"BRG-89040\",\"nama_barang\":\"Bawang Goreng\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/WhatsApp Image 2024-12-14 at 16.42.07_91fd57b5.jpg\",\"stok_minimum\":10,\"stok\":0,\"user_id\":1,\"jenis_id\":1,\"satuan_id\":2}}', NULL, NULL, '2024-12-14 03:48:13', '2024-12-14 03:48:13'),
(63, 'default', 'created', 'App\\Models\\Barang', 10, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":10,\"created_at\":\"2024-12-14T10:48:32.000000Z\",\"updated_at\":\"2024-12-14T10:48:32.000000Z\",\"kode_barang\":\"BRG-56076\",\"nama_barang\":\"Kacang Tanah\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/WhatsApp Image 2024-12-14 at 17.44.58_a94f8f68.jpg\",\"stok_minimum\":1,\"stok\":0,\"user_id\":1,\"jenis_id\":4,\"satuan_id\":6}}', NULL, NULL, '2024-12-14 03:48:32', '2024-12-14 03:48:32'),
(64, 'default', 'created', 'App\\Models\\BarangMasuk', 1, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":1,\"kode_transaksi\":\"TRX-IN-2024-12-14-8024\",\"tanggal_masuk\":\"2024-07-23\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":200,\"supplier_id\":1,\"user_id\":1,\"created_at\":\"2024-12-14T10:50:06.000000Z\",\"updated_at\":\"2024-12-14T10:50:06.000000Z\"}}', NULL, NULL, '2024-12-14 03:50:06', '2024-12-14 03:50:06'),
(65, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:50:06.000000Z\",\"stok\":200},\"old\":{\"updated_at\":\"2024-12-14T10:41:53.000000Z\",\"stok\":0}}', NULL, NULL, '2024-12-14 03:50:06', '2024-12-14 03:50:06'),
(66, 'default', 'created', 'App\\Models\\BarangMasuk', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":2,\"kode_transaksi\":\"TRX-IN-2024-12-14-1424\",\"tanggal_masuk\":\"2024-07-25\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":200,\"supplier_id\":2,\"user_id\":1,\"created_at\":\"2024-12-14T10:50:28.000000Z\",\"updated_at\":\"2024-12-14T10:50:28.000000Z\"}}', NULL, NULL, '2024-12-14 03:50:28', '2024-12-14 03:50:28'),
(67, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:50:28.000000Z\",\"stok\":400},\"old\":{\"updated_at\":\"2024-12-14T10:50:06.000000Z\",\"stok\":200}}', NULL, NULL, '2024-12-14 03:50:28', '2024-12-14 03:50:28'),
(68, 'default', 'created', 'App\\Models\\BarangMasuk', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":3,\"kode_transaksi\":\"TRX-IN-2024-12-14-8036\",\"tanggal_masuk\":\"2024-07-29\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":155,\"supplier_id\":2,\"user_id\":1,\"created_at\":\"2024-12-14T10:50:46.000000Z\",\"updated_at\":\"2024-12-14T10:50:46.000000Z\"}}', NULL, NULL, '2024-12-14 03:50:46', '2024-12-14 03:50:46'),
(69, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:50:46.000000Z\",\"stok\":555},\"old\":{\"updated_at\":\"2024-12-14T10:50:28.000000Z\",\"stok\":400}}', NULL, NULL, '2024-12-14 03:50:46', '2024-12-14 03:50:46'),
(70, 'default', 'created', 'App\\Models\\BarangMasuk', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":4,\"kode_transaksi\":\"TRX-IN-2024-12-14-2672\",\"tanggal_masuk\":\"2024-07-29\",\"nama_barang\":\"Bawang Bombai\",\"jumlah_masuk\":10,\"supplier_id\":3,\"user_id\":1,\"created_at\":\"2024-12-14T10:51:06.000000Z\",\"updated_at\":\"2024-12-14T10:51:06.000000Z\"}}', NULL, NULL, '2024-12-14 03:51:06', '2024-12-14 03:51:06'),
(71, 'default', 'updated', 'App\\Models\\Barang', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:51:06.000000Z\",\"stok\":10},\"old\":{\"updated_at\":\"2024-12-14T10:42:42.000000Z\",\"stok\":0}}', NULL, NULL, '2024-12-14 03:51:06', '2024-12-14 03:51:06'),
(72, 'default', 'created', 'App\\Models\\BarangMasuk', 5, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":5,\"kode_transaksi\":\"TRX-IN-2024-12-14-3812\",\"tanggal_masuk\":\"2024-07-30\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":200,\"supplier_id\":1,\"user_id\":1,\"created_at\":\"2024-12-14T10:51:27.000000Z\",\"updated_at\":\"2024-12-14T10:51:27.000000Z\"}}', NULL, NULL, '2024-12-14 03:51:27', '2024-12-14 03:51:27'),
(73, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:51:27.000000Z\",\"stok\":755},\"old\":{\"updated_at\":\"2024-12-14T10:50:46.000000Z\",\"stok\":555}}', NULL, NULL, '2024-12-14 03:51:27', '2024-12-14 03:51:27'),
(74, 'default', 'created', 'App\\Models\\BarangMasuk', 6, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":6,\"kode_transaksi\":\"TRX-IN-2024-12-14-0234\",\"tanggal_masuk\":\"2024-08-05\",\"nama_barang\":\"null\",\"jumlah_masuk\":150,\"supplier_id\":1,\"user_id\":1,\"created_at\":\"2024-12-14T10:51:43.000000Z\",\"updated_at\":\"2024-12-14T10:51:43.000000Z\"}}', NULL, NULL, '2024-12-14 03:51:43', '2024-12-14 03:51:43'),
(75, 'default', 'created', 'App\\Models\\BarangMasuk', 7, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":7,\"kode_transaksi\":\"TRX-IN-2024-12-14-7086\",\"tanggal_masuk\":\"2024-08-07\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":200,\"supplier_id\":4,\"user_id\":1,\"created_at\":\"2024-12-14T10:52:33.000000Z\",\"updated_at\":\"2024-12-14T10:52:33.000000Z\"}}', NULL, NULL, '2024-12-14 03:52:33', '2024-12-14 03:52:33'),
(76, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:52:33.000000Z\",\"stok\":955},\"old\":{\"updated_at\":\"2024-12-14T10:51:27.000000Z\",\"stok\":755}}', NULL, NULL, '2024-12-14 03:52:33', '2024-12-14 03:52:33'),
(77, 'default', 'created', 'App\\Models\\BarangMasuk', 8, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":8,\"kode_transaksi\":\"TRX-IN-2024-12-14-3208\",\"tanggal_masuk\":\"2024-08-07\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":100,\"supplier_id\":4,\"user_id\":1,\"created_at\":\"2024-12-14T10:52:57.000000Z\",\"updated_at\":\"2024-12-14T10:52:57.000000Z\"}}', NULL, NULL, '2024-12-14 03:52:57', '2024-12-14 03:52:57'),
(78, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:52:57.000000Z\",\"stok\":1055},\"old\":{\"updated_at\":\"2024-12-14T10:52:33.000000Z\",\"stok\":955}}', NULL, NULL, '2024-12-14 03:52:57', '2024-12-14 03:52:57'),
(79, 'default', 'created', 'App\\Models\\BarangMasuk', 9, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":9,\"kode_transaksi\":\"TRX-IN-2024-12-14-6359\",\"tanggal_masuk\":\"2024-08-24\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":200,\"supplier_id\":2,\"user_id\":1,\"created_at\":\"2024-12-14T10:53:26.000000Z\",\"updated_at\":\"2024-12-14T10:53:26.000000Z\"}}', NULL, NULL, '2024-12-14 03:53:26', '2024-12-14 03:53:26'),
(80, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:53:26.000000Z\",\"stok\":1255},\"old\":{\"updated_at\":\"2024-12-14T10:52:57.000000Z\",\"stok\":1055}}', NULL, NULL, '2024-12-14 03:53:26', '2024-12-14 03:53:26'),
(81, 'default', 'created', 'App\\Models\\BarangMasuk', 10, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":10,\"kode_transaksi\":\"TRX-IN-2024-12-14-6413\",\"tanggal_masuk\":\"2024-08-31\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":200,\"supplier_id\":5,\"user_id\":1,\"created_at\":\"2024-12-14T10:53:42.000000Z\",\"updated_at\":\"2024-12-14T10:53:42.000000Z\"}}', NULL, NULL, '2024-12-14 03:53:42', '2024-12-14 03:53:42'),
(82, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:53:42.000000Z\",\"stok\":1455},\"old\":{\"updated_at\":\"2024-12-14T10:53:26.000000Z\",\"stok\":1255}}', NULL, NULL, '2024-12-14 03:53:42', '2024-12-14 03:53:42'),
(83, 'default', 'created', 'App\\Models\\BarangMasuk', 11, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":11,\"kode_transaksi\":\"TRX-IN-2024-12-14-7486\",\"tanggal_masuk\":\"2024-09-02\",\"nama_barang\":\"null\",\"jumlah_masuk\":50,\"supplier_id\":5,\"user_id\":1,\"created_at\":\"2024-12-14T10:54:08.000000Z\",\"updated_at\":\"2024-12-14T10:54:08.000000Z\"}}', NULL, NULL, '2024-12-14 03:54:08', '2024-12-14 03:54:08'),
(84, 'default', 'created', 'App\\Models\\BarangMasuk', 12, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":12,\"kode_transaksi\":\"TRX-IN-2024-12-14-6310\",\"tanggal_masuk\":\"2024-09-24\",\"nama_barang\":\"null\",\"jumlah_masuk\":100,\"supplier_id\":6,\"user_id\":1,\"created_at\":\"2024-12-14T10:54:26.000000Z\",\"updated_at\":\"2024-12-14T10:54:26.000000Z\"}}', NULL, NULL, '2024-12-14 03:54:26', '2024-12-14 03:54:26'),
(85, 'default', 'created', 'App\\Models\\BarangMasuk', 13, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":13,\"kode_transaksi\":\"TRX-IN-2024-12-14-7556\",\"tanggal_masuk\":\"2024-09-12\",\"nama_barang\":\"null\",\"jumlah_masuk\":200,\"supplier_id\":5,\"user_id\":1,\"created_at\":\"2024-12-14T10:55:04.000000Z\",\"updated_at\":\"2024-12-14T10:55:04.000000Z\"}}', NULL, NULL, '2024-12-14 03:55:04', '2024-12-14 03:55:04'),
(86, 'default', 'deleted', 'App\\Models\\BarangMasuk', 12, 'App\\Models\\User', 1, '{\"old\":{\"id\":12,\"kode_transaksi\":\"TRX-IN-2024-12-14-6310\",\"tanggal_masuk\":\"2024-09-24\",\"nama_barang\":\"null\",\"jumlah_masuk\":100,\"supplier_id\":6,\"user_id\":1,\"created_at\":\"2024-12-14T10:54:26.000000Z\",\"updated_at\":\"2024-12-14T10:54:26.000000Z\"}}', NULL, NULL, '2024-12-14 03:55:22', '2024-12-14 03:55:22'),
(87, 'default', 'deleted', 'App\\Models\\BarangMasuk', 6, 'App\\Models\\User', 1, '{\"old\":{\"id\":6,\"kode_transaksi\":\"TRX-IN-2024-12-14-0234\",\"tanggal_masuk\":\"2024-08-05\",\"nama_barang\":\"null\",\"jumlah_masuk\":150,\"supplier_id\":1,\"user_id\":1,\"created_at\":\"2024-12-14T10:51:43.000000Z\",\"updated_at\":\"2024-12-14T10:51:43.000000Z\"}}', NULL, NULL, '2024-12-14 03:55:42', '2024-12-14 03:55:42'),
(88, 'default', 'deleted', 'App\\Models\\BarangMasuk', 11, 'App\\Models\\User', 1, '{\"old\":{\"id\":11,\"kode_transaksi\":\"TRX-IN-2024-12-14-7486\",\"tanggal_masuk\":\"2024-09-02\",\"nama_barang\":\"null\",\"jumlah_masuk\":50,\"supplier_id\":5,\"user_id\":1,\"created_at\":\"2024-12-14T10:54:08.000000Z\",\"updated_at\":\"2024-12-14T10:54:08.000000Z\"}}', NULL, NULL, '2024-12-14 03:55:53', '2024-12-14 03:55:53'),
(89, 'default', 'deleted', 'App\\Models\\BarangMasuk', 13, 'App\\Models\\User', 1, '{\"old\":{\"id\":13,\"kode_transaksi\":\"TRX-IN-2024-12-14-7556\",\"tanggal_masuk\":\"2024-09-12\",\"nama_barang\":\"null\",\"jumlah_masuk\":200,\"supplier_id\":5,\"user_id\":1,\"created_at\":\"2024-12-14T10:55:04.000000Z\",\"updated_at\":\"2024-12-14T10:55:04.000000Z\"}}', NULL, NULL, '2024-12-14 03:55:56', '2024-12-14 03:55:56'),
(90, 'default', 'created', 'App\\Models\\BarangMasuk', 14, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":14,\"kode_transaksi\":\"TRX-IN-2024-12-14-8087\",\"tanggal_masuk\":\"2024-09-12\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":200,\"supplier_id\":5,\"user_id\":1,\"created_at\":\"2024-12-14T10:56:15.000000Z\",\"updated_at\":\"2024-12-14T10:56:15.000000Z\"}}', NULL, NULL, '2024-12-14 03:56:15', '2024-12-14 03:56:15'),
(91, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:56:15.000000Z\",\"stok\":1655},\"old\":{\"updated_at\":\"2024-12-14T10:53:42.000000Z\",\"stok\":1455}}', NULL, NULL, '2024-12-14 03:56:15', '2024-12-14 03:56:15'),
(92, 'default', 'created', 'App\\Models\\BarangMasuk', 15, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":15,\"kode_transaksi\":\"TRX-IN-2024-12-14-7991\",\"tanggal_masuk\":\"2024-09-19\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":200,\"supplier_id\":8,\"user_id\":1,\"created_at\":\"2024-12-14T10:56:37.000000Z\",\"updated_at\":\"2024-12-14T10:56:37.000000Z\"}}', NULL, NULL, '2024-12-14 03:56:37', '2024-12-14 03:56:37'),
(93, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:56:37.000000Z\",\"stok\":1855},\"old\":{\"updated_at\":\"2024-12-14T10:56:15.000000Z\",\"stok\":1655}}', NULL, NULL, '2024-12-14 03:56:37', '2024-12-14 03:56:37'),
(94, 'default', 'created', 'App\\Models\\BarangMasuk', 16, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":16,\"kode_transaksi\":\"TRX-IN-2024-12-14-3871\",\"tanggal_masuk\":\"2024-09-23\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":100,\"supplier_id\":9,\"user_id\":1,\"created_at\":\"2024-12-14T10:57:06.000000Z\",\"updated_at\":\"2024-12-14T10:57:06.000000Z\"}}', NULL, NULL, '2024-12-14 03:57:06', '2024-12-14 03:57:06'),
(95, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:57:06.000000Z\",\"stok\":1955},\"old\":{\"updated_at\":\"2024-12-14T10:56:37.000000Z\",\"stok\":1855}}', NULL, NULL, '2024-12-14 03:57:06', '2024-12-14 03:57:06'),
(96, 'default', 'created', 'App\\Models\\BarangMasuk', 17, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":17,\"kode_transaksi\":\"TRX-IN-2024-12-14-2310\",\"tanggal_masuk\":\"2024-09-24\",\"nama_barang\":\"Bawang Bombai\",\"jumlah_masuk\":15,\"supplier_id\":10,\"user_id\":1,\"created_at\":\"2024-12-14T10:57:23.000000Z\",\"updated_at\":\"2024-12-14T10:57:23.000000Z\"}}', NULL, NULL, '2024-12-14 03:57:23', '2024-12-14 03:57:23'),
(97, 'default', 'updated', 'App\\Models\\Barang', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:57:23.000000Z\",\"stok\":25},\"old\":{\"updated_at\":\"2024-12-14T10:51:06.000000Z\",\"stok\":10}}', NULL, NULL, '2024-12-14 03:57:23', '2024-12-14 03:57:23'),
(98, 'default', 'created', 'App\\Models\\BarangMasuk', 18, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":18,\"kode_transaksi\":\"TRX-IN-2024-12-14-5383\",\"tanggal_masuk\":\"2024-09-27\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":200,\"supplier_id\":9,\"user_id\":1,\"created_at\":\"2024-12-14T10:57:46.000000Z\",\"updated_at\":\"2024-12-14T10:57:46.000000Z\"}}', NULL, NULL, '2024-12-14 03:57:46', '2024-12-14 03:57:46'),
(99, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:57:46.000000Z\",\"stok\":2155},\"old\":{\"updated_at\":\"2024-12-14T10:57:06.000000Z\",\"stok\":1955}}', NULL, NULL, '2024-12-14 03:57:46', '2024-12-14 03:57:46'),
(100, 'default', 'created', 'App\\Models\\BarangMasuk', 19, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":19,\"kode_transaksi\":\"TRX-IN-2024-12-14-8274\",\"tanggal_masuk\":\"2024-09-28\",\"nama_barang\":\"Bawang Bombai\",\"jumlah_masuk\":30,\"supplier_id\":10,\"user_id\":1,\"created_at\":\"2024-12-14T10:58:03.000000Z\",\"updated_at\":\"2024-12-14T10:58:03.000000Z\"}}', NULL, NULL, '2024-12-14 03:58:03', '2024-12-14 03:58:03'),
(101, 'default', 'updated', 'App\\Models\\Barang', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:58:03.000000Z\",\"stok\":55},\"old\":{\"updated_at\":\"2024-12-14T10:57:23.000000Z\",\"stok\":25}}', NULL, NULL, '2024-12-14 03:58:03', '2024-12-14 03:58:03'),
(102, 'default', 'created', 'App\\Models\\BarangMasuk', 20, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":20,\"kode_transaksi\":\"TRX-IN-2024-12-14-3154\",\"tanggal_masuk\":\"2024-10-09\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":150,\"supplier_id\":11,\"user_id\":1,\"created_at\":\"2024-12-14T10:58:36.000000Z\",\"updated_at\":\"2024-12-14T10:58:36.000000Z\"}}', NULL, NULL, '2024-12-14 03:58:36', '2024-12-14 03:58:36'),
(103, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:58:36.000000Z\",\"stok\":2305},\"old\":{\"updated_at\":\"2024-12-14T10:57:46.000000Z\",\"stok\":2155}}', NULL, NULL, '2024-12-14 03:58:36', '2024-12-14 03:58:36'),
(104, 'default', 'created', 'App\\Models\\BarangMasuk', 21, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":21,\"kode_transaksi\":\"TRX-IN-2024-12-14-6930\",\"tanggal_masuk\":\"2024-10-14\",\"nama_barang\":\"Bawang Bombai\",\"jumlah_masuk\":10,\"supplier_id\":12,\"user_id\":1,\"created_at\":\"2024-12-14T10:59:51.000000Z\",\"updated_at\":\"2024-12-14T10:59:51.000000Z\"}}', NULL, NULL, '2024-12-14 03:59:51', '2024-12-14 03:59:51'),
(105, 'default', 'updated', 'App\\Models\\Barang', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T10:59:51.000000Z\",\"stok\":65},\"old\":{\"updated_at\":\"2024-12-14T10:58:03.000000Z\",\"stok\":55}}', NULL, NULL, '2024-12-14 03:59:51', '2024-12-14 03:59:51'),
(106, 'default', 'created', 'App\\Models\\BarangMasuk', 22, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":22,\"kode_transaksi\":\"TRX-IN-2024-12-14-6221\",\"tanggal_masuk\":\"2024-10-17\",\"nama_barang\":\"Bawang Bombai\",\"jumlah_masuk\":10,\"supplier_id\":12,\"user_id\":1,\"created_at\":\"2024-12-14T11:00:03.000000Z\",\"updated_at\":\"2024-12-14T11:00:03.000000Z\"}}', NULL, NULL, '2024-12-14 04:00:03', '2024-12-14 04:00:03'),
(107, 'default', 'updated', 'App\\Models\\Barang', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:00:03.000000Z\",\"stok\":75},\"old\":{\"updated_at\":\"2024-12-14T10:59:51.000000Z\",\"stok\":65}}', NULL, NULL, '2024-12-14 04:00:03', '2024-12-14 04:00:03'),
(108, 'default', 'created', 'App\\Models\\BarangMasuk', 23, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":23,\"kode_transaksi\":\"TRX-IN-2024-12-14-0706\",\"tanggal_masuk\":\"2024-10-21\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":200,\"supplier_id\":13,\"user_id\":1,\"created_at\":\"2024-12-14T11:00:27.000000Z\",\"updated_at\":\"2024-12-14T11:00:27.000000Z\"}}', NULL, NULL, '2024-12-14 04:00:27', '2024-12-14 04:00:27'),
(109, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:00:27.000000Z\",\"stok\":2505},\"old\":{\"updated_at\":\"2024-12-14T10:58:36.000000Z\",\"stok\":2305}}', NULL, NULL, '2024-12-14 04:00:27', '2024-12-14 04:00:27'),
(110, 'default', 'created', 'App\\Models\\BarangMasuk', 24, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":24,\"kode_transaksi\":\"TRX-IN-2024-12-14-4555\",\"tanggal_masuk\":\"2024-10-29\",\"nama_barang\":\"Bawang Bombai\",\"jumlah_masuk\":15,\"supplier_id\":10,\"user_id\":1,\"created_at\":\"2024-12-14T11:00:43.000000Z\",\"updated_at\":\"2024-12-14T11:00:43.000000Z\"}}', NULL, NULL, '2024-12-14 04:00:43', '2024-12-14 04:00:43'),
(111, 'default', 'updated', 'App\\Models\\Barang', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:00:43.000000Z\",\"stok\":90},\"old\":{\"updated_at\":\"2024-12-14T11:00:03.000000Z\",\"stok\":75}}', NULL, NULL, '2024-12-14 04:00:43', '2024-12-14 04:00:43'),
(112, 'default', 'created', 'App\\Models\\BarangMasuk', 25, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":25,\"kode_transaksi\":\"TRX-IN-2024-12-14-0607\",\"tanggal_masuk\":\"2024-11-16\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":15,\"supplier_id\":14,\"user_id\":1,\"created_at\":\"2024-12-14T11:01:21.000000Z\",\"updated_at\":\"2024-12-14T11:01:21.000000Z\"}}', NULL, NULL, '2024-12-14 04:01:21', '2024-12-14 04:01:21'),
(113, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:01:21.000000Z\",\"stok\":2520},\"old\":{\"updated_at\":\"2024-12-14T11:00:27.000000Z\",\"stok\":2505}}', NULL, NULL, '2024-12-14 04:01:21', '2024-12-14 04:01:21'),
(114, 'default', 'created', 'App\\Models\\BarangMasuk', 26, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":26,\"kode_transaksi\":\"TRX-IN-2024-12-14-5375\",\"tanggal_masuk\":\"2024-11-19\",\"nama_barang\":\"Bawang Merah Peking\",\"jumlah_masuk\":50,\"supplier_id\":15,\"user_id\":1,\"created_at\":\"2024-12-14T11:01:42.000000Z\",\"updated_at\":\"2024-12-14T11:01:42.000000Z\"}}', NULL, NULL, '2024-12-14 04:01:42', '2024-12-14 04:01:42'),
(115, 'default', 'updated', 'App\\Models\\Barang', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:01:42.000000Z\",\"stok\":50},\"old\":{\"updated_at\":\"2024-12-14T10:43:24.000000Z\",\"stok\":0}}', NULL, NULL, '2024-12-14 04:01:42', '2024-12-14 04:01:42'),
(116, 'default', 'created', 'App\\Models\\BarangMasuk', 27, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":27,\"kode_transaksi\":\"TRX-IN-2024-12-14-7678\",\"tanggal_masuk\":\"2024-11-19\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":10,\"supplier_id\":14,\"user_id\":1,\"created_at\":\"2024-12-14T11:02:04.000000Z\",\"updated_at\":\"2024-12-14T11:02:04.000000Z\"}}', NULL, NULL, '2024-12-14 04:02:04', '2024-12-14 04:02:04'),
(117, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:02:04.000000Z\",\"stok\":2530},\"old\":{\"updated_at\":\"2024-12-14T11:01:21.000000Z\",\"stok\":2520}}', NULL, NULL, '2024-12-14 04:02:04', '2024-12-14 04:02:04'),
(118, 'default', 'created', 'App\\Models\\BarangMasuk', 28, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":28,\"kode_transaksi\":\"TRX-IN-2024-12-14-7480\",\"tanggal_masuk\":\"2024-11-30\",\"nama_barang\":\"Bawang Bombai\",\"jumlah_masuk\":15,\"supplier_id\":10,\"user_id\":1,\"created_at\":\"2024-12-14T11:02:20.000000Z\",\"updated_at\":\"2024-12-14T11:02:20.000000Z\"}}', NULL, NULL, '2024-12-14 04:02:20', '2024-12-14 04:02:20'),
(119, 'default', 'updated', 'App\\Models\\Barang', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:02:20.000000Z\",\"stok\":105},\"old\":{\"updated_at\":\"2024-12-14T11:00:43.000000Z\",\"stok\":90}}', NULL, NULL, '2024-12-14 04:02:20', '2024-12-14 04:02:20'),
(120, 'default', 'created', 'App\\Models\\BarangMasuk', 29, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":29,\"kode_transaksi\":\"TRX-IN-2024-12-14-7244\",\"tanggal_masuk\":\"2024-12-02\",\"nama_barang\":\"Bawang Putih\",\"jumlah_masuk\":200,\"supplier_id\":16,\"user_id\":1,\"created_at\":\"2024-12-14T11:02:40.000000Z\",\"updated_at\":\"2024-12-14T11:02:40.000000Z\"}}', NULL, NULL, '2024-12-14 04:02:40', '2024-12-14 04:02:40'),
(121, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:02:40.000000Z\",\"stok\":2730},\"old\":{\"updated_at\":\"2024-12-14T11:02:04.000000Z\",\"stok\":2530}}', NULL, NULL, '2024-12-14 04:02:40', '2024-12-14 04:02:40'),
(122, 'default', 'created', 'App\\Models\\BarangKeluar', 1, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":1,\"kode_transaksi\":\"TRX-OUT-2024-12-14-6948\",\"tanggal_keluar\":\"2024-11-04\",\"nama_barang\":\"Bawang Putih\",\"jumlah_keluar\":70,\"customer_id\":1,\"user_id\":1,\"created_at\":\"2024-12-14T11:04:19.000000Z\",\"updated_at\":\"2024-12-14T11:04:19.000000Z\"}}', NULL, NULL, '2024-12-14 04:04:19', '2024-12-14 04:04:19'),
(123, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:04:19.000000Z\",\"stok\":2660},\"old\":{\"updated_at\":\"2024-12-14T11:02:40.000000Z\",\"stok\":2730}}', NULL, NULL, '2024-12-14 04:04:19', '2024-12-14 04:04:19'),
(124, 'default', 'created', 'App\\Models\\BarangKeluar', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":2,\"kode_transaksi\":\"TRX-OUT-2024-12-14-4685\",\"tanggal_keluar\":\"2024-11-04\",\"nama_barang\":\"Bawang Merah Peking\",\"jumlah_keluar\":5,\"customer_id\":1,\"user_id\":1,\"created_at\":\"2024-12-14T11:04:31.000000Z\",\"updated_at\":\"2024-12-14T11:04:31.000000Z\"}}', NULL, NULL, '2024-12-14 04:04:31', '2024-12-14 04:04:31'),
(125, 'default', 'updated', 'App\\Models\\Barang', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:04:31.000000Z\",\"stok\":45},\"old\":{\"updated_at\":\"2024-12-14T11:01:42.000000Z\",\"stok\":50}}', NULL, NULL, '2024-12-14 04:04:31', '2024-12-14 04:04:31'),
(126, 'default', 'created', 'App\\Models\\BarangKeluar', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":3,\"kode_transaksi\":\"TRX-OUT-2024-12-14-7119\",\"tanggal_keluar\":\"2024-11-04\",\"nama_barang\":\"Bawang Bombai\",\"jumlah_keluar\":2,\"customer_id\":1,\"user_id\":1,\"created_at\":\"2024-12-14T11:04:41.000000Z\",\"updated_at\":\"2024-12-14T11:04:41.000000Z\"}}', NULL, NULL, '2024-12-14 04:04:41', '2024-12-14 04:04:41'),
(127, 'default', 'updated', 'App\\Models\\Barang', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:04:41.000000Z\",\"stok\":103},\"old\":{\"updated_at\":\"2024-12-14T11:02:20.000000Z\",\"stok\":105}}', NULL, NULL, '2024-12-14 04:04:41', '2024-12-14 04:04:41'),
(128, 'default', 'created', 'App\\Models\\BarangKeluar', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":4,\"kode_transaksi\":\"TRX-OUT-2024-12-14-2834\",\"tanggal_keluar\":\"2024-12-15\",\"nama_barang\":\"Bawang Putih\",\"jumlah_keluar\":30,\"customer_id\":2,\"user_id\":1,\"created_at\":\"2024-12-14T11:05:19.000000Z\",\"updated_at\":\"2024-12-14T11:05:19.000000Z\"}}', NULL, NULL, '2024-12-14 04:05:19', '2024-12-14 04:05:19'),
(129, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:05:19.000000Z\",\"stok\":2630},\"old\":{\"updated_at\":\"2024-12-14T11:04:19.000000Z\",\"stok\":2660}}', NULL, NULL, '2024-12-14 04:05:19', '2024-12-14 04:05:19'),
(130, 'default', 'created', 'App\\Models\\BarangKeluar', 5, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":5,\"kode_transaksi\":\"TRX-OUT-2024-12-14-2502\",\"tanggal_keluar\":\"2024-12-15\",\"nama_barang\":\"Bawang Bombai\",\"jumlah_keluar\":2,\"customer_id\":2,\"user_id\":1,\"created_at\":\"2024-12-14T11:05:32.000000Z\",\"updated_at\":\"2024-12-14T11:05:32.000000Z\"}}', NULL, NULL, '2024-12-14 04:05:32', '2024-12-14 04:05:32'),
(131, 'default', 'updated', 'App\\Models\\Barang', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:05:32.000000Z\",\"stok\":101},\"old\":{\"updated_at\":\"2024-12-14T11:04:41.000000Z\",\"stok\":103}}', NULL, NULL, '2024-12-14 04:05:32', '2024-12-14 04:05:32'),
(132, 'default', 'created', 'App\\Models\\BarangKeluar', 6, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":6,\"kode_transaksi\":\"TRX-OUT-2024-12-14-4041\",\"tanggal_keluar\":\"2024-12-15\",\"nama_barang\":\"Bawang Merah Peking\",\"jumlah_keluar\":4,\"customer_id\":2,\"user_id\":1,\"created_at\":\"2024-12-14T11:05:45.000000Z\",\"updated_at\":\"2024-12-14T11:05:45.000000Z\"}}', NULL, NULL, '2024-12-14 04:05:45', '2024-12-14 04:05:45'),
(133, 'default', 'updated', 'App\\Models\\Barang', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:05:45.000000Z\",\"stok\":41},\"old\":{\"updated_at\":\"2024-12-14T11:04:31.000000Z\",\"stok\":45}}', NULL, NULL, '2024-12-14 04:05:45', '2024-12-14 04:05:45'),
(134, 'default', 'created', 'App\\Models\\BarangKeluar', 7, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":7,\"kode_transaksi\":\"TRX-OUT-2024-12-14-4122\",\"tanggal_keluar\":\"2024-12-15\",\"nama_barang\":\"Bawang Putih\",\"jumlah_keluar\":30,\"customer_id\":2,\"user_id\":1,\"created_at\":\"2024-12-14T11:06:00.000000Z\",\"updated_at\":\"2024-12-14T11:06:00.000000Z\"}}', NULL, NULL, '2024-12-14 04:06:00', '2024-12-14 04:06:00'),
(135, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:06:00.000000Z\",\"stok\":2600},\"old\":{\"updated_at\":\"2024-12-14T11:05:19.000000Z\",\"stok\":2630}}', NULL, NULL, '2024-12-14 04:06:00', '2024-12-14 04:06:00'),
(136, 'default', 'created', 'App\\Models\\BarangKeluar', 8, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":8,\"kode_transaksi\":\"TRX-OUT-2024-12-14-0737\",\"tanggal_keluar\":\"2024-12-02\",\"nama_barang\":\"Bawang Putih\",\"jumlah_keluar\":80,\"customer_id\":1,\"user_id\":1,\"created_at\":\"2024-12-14T11:06:19.000000Z\",\"updated_at\":\"2024-12-14T11:06:19.000000Z\"}}', NULL, NULL, '2024-12-14 04:06:19', '2024-12-14 04:06:19'),
(137, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:06:19.000000Z\",\"stok\":2520},\"old\":{\"updated_at\":\"2024-12-14T11:06:00.000000Z\",\"stok\":2600}}', NULL, NULL, '2024-12-14 04:06:19', '2024-12-14 04:06:19'),
(138, 'default', 'created', 'App\\Models\\BarangKeluar', 9, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":9,\"kode_transaksi\":\"TRX-OUT-2024-12-14-8637\",\"tanggal_keluar\":\"2024-11-27\",\"nama_barang\":\"Bawang Putih\",\"jumlah_keluar\":220,\"customer_id\":3,\"user_id\":1,\"created_at\":\"2024-12-14T11:06:52.000000Z\",\"updated_at\":\"2024-12-14T11:06:52.000000Z\"}}', NULL, NULL, '2024-12-14 04:06:52', '2024-12-14 04:06:52'),
(139, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:06:52.000000Z\",\"stok\":2300},\"old\":{\"updated_at\":\"2024-12-14T11:06:19.000000Z\",\"stok\":2520}}', NULL, NULL, '2024-12-14 04:06:52', '2024-12-14 04:06:52'),
(140, 'default', 'created', 'App\\Models\\BarangKeluar', 10, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":10,\"kode_transaksi\":\"TRX-OUT-2024-12-14-2584\",\"tanggal_keluar\":\"2024-12-01\",\"nama_barang\":\"Bawang Putih\",\"jumlah_keluar\":200,\"customer_id\":3,\"user_id\":1,\"created_at\":\"2024-12-14T11:07:10.000000Z\",\"updated_at\":\"2024-12-14T11:07:10.000000Z\"}}', NULL, NULL, '2024-12-14 04:07:10', '2024-12-14 04:07:10'),
(141, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:07:10.000000Z\",\"stok\":2100},\"old\":{\"updated_at\":\"2024-12-14T11:06:52.000000Z\",\"stok\":2300}}', NULL, NULL, '2024-12-14 04:07:10', '2024-12-14 04:07:10'),
(142, 'default', 'created', 'App\\Models\\BarangKeluar', 11, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":11,\"kode_transaksi\":\"TRX-OUT-2024-12-14-0922\",\"tanggal_keluar\":\"2024-12-01\",\"nama_barang\":\"Bawang Bombai\",\"jumlah_keluar\":10,\"customer_id\":3,\"user_id\":1,\"created_at\":\"2024-12-14T11:07:22.000000Z\",\"updated_at\":\"2024-12-14T11:07:22.000000Z\"}}', NULL, NULL, '2024-12-14 04:07:22', '2024-12-14 04:07:22'),
(143, 'default', 'updated', 'App\\Models\\Barang', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:07:22.000000Z\",\"stok\":91},\"old\":{\"updated_at\":\"2024-12-14T11:05:32.000000Z\",\"stok\":101}}', NULL, NULL, '2024-12-14 04:07:22', '2024-12-14 04:07:22'),
(144, 'default', 'created', 'App\\Models\\BarangKeluar', 12, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":12,\"kode_transaksi\":\"TRX-OUT-2024-12-14-1942\",\"tanggal_keluar\":\"2024-12-01\",\"nama_barang\":\"Bawang Merah Peking\",\"jumlah_keluar\":30,\"customer_id\":3,\"user_id\":1,\"created_at\":\"2024-12-14T11:07:37.000000Z\",\"updated_at\":\"2024-12-14T11:07:37.000000Z\"}}', NULL, NULL, '2024-12-14 04:07:37', '2024-12-14 04:07:37'),
(145, 'default', 'updated', 'App\\Models\\Barang', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:07:37.000000Z\",\"stok\":11},\"old\":{\"updated_at\":\"2024-12-14T11:05:45.000000Z\",\"stok\":41}}', NULL, NULL, '2024-12-14 04:07:37', '2024-12-14 04:07:37'),
(146, 'default', 'created', 'App\\Models\\BarangKeluar', 13, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":13,\"kode_transaksi\":\"TRX-OUT-2024-12-14-1941\",\"tanggal_keluar\":\"2024-12-04\",\"nama_barang\":\"Bawang Putih\",\"jumlah_keluar\":150,\"customer_id\":3,\"user_id\":1,\"created_at\":\"2024-12-14T11:07:53.000000Z\",\"updated_at\":\"2024-12-14T11:07:53.000000Z\"}}', NULL, NULL, '2024-12-14 04:07:53', '2024-12-14 04:07:53'),
(147, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:07:53.000000Z\",\"stok\":1950},\"old\":{\"updated_at\":\"2024-12-14T11:07:10.000000Z\",\"stok\":2100}}', NULL, NULL, '2024-12-14 04:07:53', '2024-12-14 04:07:53'),
(148, 'default', 'created', 'App\\Models\\BarangKeluar', 14, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":14,\"kode_transaksi\":\"TRX-OUT-2024-12-14-9404\",\"tanggal_keluar\":\"2024-12-04\",\"nama_barang\":\"Bawang Putih\",\"jumlah_keluar\":14,\"customer_id\":3,\"user_id\":1,\"created_at\":\"2024-12-14T11:08:07.000000Z\",\"updated_at\":\"2024-12-14T11:08:07.000000Z\"}}', NULL, NULL, '2024-12-14 04:08:07', '2024-12-14 04:08:07'),
(149, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:08:07.000000Z\",\"stok\":1936},\"old\":{\"updated_at\":\"2024-12-14T11:07:53.000000Z\",\"stok\":1950}}', NULL, NULL, '2024-12-14 04:08:07', '2024-12-14 04:08:07'),
(150, 'default', 'created', 'App\\Models\\Customer', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":4,\"customer\":\"Sitohang\",\"alamat\":\"-\",\"user_id\":1,\"created_at\":\"2024-12-14T11:09:02.000000Z\",\"updated_at\":\"2024-12-14T11:09:02.000000Z\"}}', NULL, NULL, '2024-12-14 04:09:02', '2024-12-14 04:09:02'),
(151, 'default', 'created', 'App\\Models\\BarangKeluar', 15, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":15,\"kode_transaksi\":\"TRX-OUT-2024-12-14-0865\",\"tanggal_keluar\":\"2024-12-05\",\"nama_barang\":\"Bawang Putih\",\"jumlah_keluar\":6,\"customer_id\":4,\"user_id\":1,\"created_at\":\"2024-12-14T11:09:53.000000Z\",\"updated_at\":\"2024-12-14T11:09:53.000000Z\"}}', NULL, NULL, '2024-12-14 04:09:53', '2024-12-14 04:09:53'),
(152, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:09:53.000000Z\",\"stok\":1930},\"old\":{\"updated_at\":\"2024-12-14T11:08:07.000000Z\",\"stok\":1936}}', NULL, NULL, '2024-12-14 04:09:53', '2024-12-14 04:09:53'),
(153, 'default', 'created', 'App\\Models\\BarangKeluar', 16, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":16,\"kode_transaksi\":\"TRX-OUT-2024-12-14-4647\",\"tanggal_keluar\":\"2024-11-28\",\"nama_barang\":\"Bawang Putih\",\"jumlah_keluar\":30,\"customer_id\":2,\"user_id\":1,\"created_at\":\"2024-12-14T11:10:20.000000Z\",\"updated_at\":\"2024-12-14T11:10:20.000000Z\"}}', NULL, NULL, '2024-12-14 04:10:20', '2024-12-14 04:10:20'),
(154, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:10:20.000000Z\",\"stok\":1900},\"old\":{\"updated_at\":\"2024-12-14T11:09:53.000000Z\",\"stok\":1930}}', NULL, NULL, '2024-12-14 04:10:20', '2024-12-14 04:10:20'),
(155, 'default', 'created', 'App\\Models\\BarangKeluar', 17, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":17,\"kode_transaksi\":\"TRX-OUT-2024-12-14-5393\",\"tanggal_keluar\":\"2024-11-28\",\"nama_barang\":\"Bawang Bombai\",\"jumlah_keluar\":3,\"customer_id\":2,\"user_id\":1,\"created_at\":\"2024-12-14T11:10:32.000000Z\",\"updated_at\":\"2024-12-14T11:10:32.000000Z\"}}', NULL, NULL, '2024-12-14 04:10:32', '2024-12-14 04:10:32');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `event`, `created_at`, `updated_at`) VALUES
(156, 'default', 'updated', 'App\\Models\\Barang', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T11:10:32.000000Z\",\"stok\":88},\"old\":{\"updated_at\":\"2024-12-14T11:07:22.000000Z\",\"stok\":91}}', NULL, NULL, '2024-12-14 04:10:32', '2024-12-14 04:10:32'),
(157, 'default', 'created', 'App\\Models\\Customer', 5, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":5,\"customer\":\"Crosby\",\"user_id\":1,\"created_at\":\"2024-12-14T16:13:26.000000Z\",\"updated_at\":\"2024-12-14T16:13:26.000000Z\",\"nomor_telepon\":\"085156441314\"}}', NULL, NULL, '2024-12-14 09:13:27', '2024-12-14 09:13:27'),
(158, 'default', 'created', 'App\\Models\\Supplier', 17, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":17,\"supplier\":\"PT. BSS\",\"user_id\":1,\"created_at\":\"2024-12-14T16:27:10.000000Z\",\"updated_at\":\"2024-12-14T16:27:10.000000Z\",\"nomor_telepon\":\"082142446325\"}}', NULL, NULL, '2024-12-14 09:27:10', '2024-12-14 09:27:10'),
(159, 'default', 'deleted', 'App\\Models\\Customer', 5, 'App\\Models\\User', 1, '{\"old\":{\"id\":5,\"customer\":\"Crosby\",\"user_id\":1,\"created_at\":\"2024-12-14T16:13:26.000000Z\",\"updated_at\":\"2024-12-14T16:13:26.000000Z\",\"nomor_telepon\":\"085156441314\"}}', NULL, NULL, '2024-12-14 09:27:32', '2024-12-14 09:27:32'),
(160, 'default', 'deleted', 'App\\Models\\Supplier', 17, 'App\\Models\\User', 1, '{\"old\":{\"id\":17,\"supplier\":\"PT. BSS\",\"user_id\":1,\"created_at\":\"2024-12-14T16:27:10.000000Z\",\"updated_at\":\"2024-12-14T16:27:10.000000Z\",\"nomor_telepon\":\"082142446325\"}}', NULL, NULL, '2024-12-14 09:27:41', '2024-12-14 09:27:41'),
(161, 'default', 'updated', 'App\\Models\\Satuan', 1, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T16:43:44.000000Z\",\"satuan\":\"1 Kg\"},\"old\":{\"updated_at\":\"2024-12-14T10:06:50.000000Z\",\"satuan\":\"1\"}}', NULL, NULL, '2024-12-14 09:43:44', '2024-12-14 09:43:44'),
(162, 'default', 'updated', 'App\\Models\\Satuan', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T16:43:50.000000Z\",\"satuan\":\"5 Kg\"},\"old\":{\"updated_at\":\"2024-12-14T10:06:55.000000Z\",\"satuan\":\"5\"}}', NULL, NULL, '2024-12-14 09:43:50', '2024-12-14 09:43:50'),
(163, 'default', 'updated', 'App\\Models\\Satuan', 3, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T16:43:56.000000Z\",\"satuan\":\"10 Kg\"},\"old\":{\"updated_at\":\"2024-12-14T10:06:59.000000Z\",\"satuan\":\"10\"}}', NULL, NULL, '2024-12-14 09:43:56', '2024-12-14 09:43:56'),
(164, 'default', 'updated', 'App\\Models\\Satuan', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T16:44:04.000000Z\",\"satuan\":\"15 Kg\"},\"old\":{\"updated_at\":\"2024-12-14T10:07:03.000000Z\",\"satuan\":\"15\"}}', NULL, NULL, '2024-12-14 09:44:04', '2024-12-14 09:44:04'),
(165, 'default', 'updated', 'App\\Models\\Satuan', 5, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T16:44:09.000000Z\",\"satuan\":\"20 Kg\"},\"old\":{\"updated_at\":\"2024-12-14T10:07:08.000000Z\",\"satuan\":\"20\"}}', NULL, NULL, '2024-12-14 09:44:09', '2024-12-14 09:44:09'),
(166, 'default', 'updated', 'App\\Models\\Satuan', 6, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T16:44:14.000000Z\",\"satuan\":\"50 Kg\"},\"old\":{\"updated_at\":\"2024-12-14T10:07:15.000000Z\",\"satuan\":\"50\"}}', NULL, NULL, '2024-12-14 09:44:14', '2024-12-14 09:44:14'),
(167, 'default', 'updated', 'App\\Models\\Satuan', 7, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T16:44:19.000000Z\",\"satuan\":\"100 Kg\"},\"old\":{\"updated_at\":\"2024-12-14T10:07:20.000000Z\",\"satuan\":\"100\"}}', NULL, NULL, '2024-12-14 09:44:19', '2024-12-14 09:44:19'),
(168, 'default', 'updated', 'App\\Models\\Satuan', 8, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-14T16:44:24.000000Z\",\"satuan\":\"25 Kg\"},\"old\":{\"updated_at\":\"2024-12-14T10:38:41.000000Z\",\"satuan\":\"25\"}}', NULL, NULL, '2024-12-14 09:44:24', '2024-12-14 09:44:24'),
(169, 'default', 'deleted', 'App\\Models\\Jenis', 13, 'App\\Models\\User', 1, '{\"old\":{\"id\":13,\"jenis_barang\":\"b\",\"user_id\":1,\"created_at\":\"2024-12-20T05:36:22.000000Z\",\"updated_at\":\"2024-12-20T05:36:22.000000Z\"}}', NULL, 'deleted', '2024-12-19 22:40:01', '2024-12-19 22:40:01'),
(170, 'default', 'deleted', 'App\\Models\\Jenis', 12, 'App\\Models\\User', 1, '{\"old\":{\"id\":12,\"jenis_barang\":\"a\",\"user_id\":1,\"created_at\":\"2024-12-20T05:36:11.000000Z\",\"updated_at\":\"2024-12-20T05:36:11.000000Z\"}}', NULL, 'deleted', '2024-12-19 22:40:04', '2024-12-19 22:40:04'),
(171, 'default', 'created', 'App\\Models\\Jenis', 14, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":14,\"jenis_barang\":\"q\",\"user_id\":1,\"created_at\":\"2024-12-20T05:40:09.000000Z\",\"updated_at\":\"2024-12-20T05:40:09.000000Z\"}}', NULL, 'created', '2024-12-19 22:40:09', '2024-12-19 22:40:09'),
(172, 'default', 'deleted', 'App\\Models\\Jenis', 14, 'App\\Models\\User', 1, '{\"old\":{\"id\":14,\"jenis_barang\":\"q\",\"user_id\":1,\"created_at\":\"2024-12-20T05:40:09.000000Z\",\"updated_at\":\"2024-12-20T05:40:09.000000Z\"}}', NULL, 'deleted', '2024-12-19 22:40:11', '2024-12-19 22:40:11'),
(173, 'default', 'created', 'App\\Models\\Barang', 22, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":22,\"created_at\":\"2024-12-20T05:40:57.000000Z\",\"updated_at\":\"2024-12-20T05:40:57.000000Z\",\"nama_barang\":\"usu\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/logo usu.png\",\"stok_minimum\":3,\"stok\":0,\"user_id\":1,\"jenis_id\":1,\"satuan_id\":1}}', NULL, 'created', '2024-12-19 22:40:57', '2024-12-19 22:40:57'),
(174, 'default', 'created', 'App\\Models\\Barang', 23, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":23,\"created_at\":\"2024-12-20T06:11:52.000000Z\",\"updated_at\":\"2024-12-20T06:11:52.000000Z\",\"nama_barang\":\"ketan\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/ketan.png\",\"stok_minimum\":1,\"stok\":0,\"user_id\":1,\"jenis_id\":1,\"satuan_id\":1}}', NULL, 'created', '2024-12-19 23:11:52', '2024-12-19 23:11:52'),
(175, 'default', 'created', 'App\\Models\\Barang', 24, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":24,\"created_at\":\"2024-12-20T06:12:53.000000Z\",\"updated_at\":\"2024-12-20T06:12:53.000000Z\",\"nama_barang\":\"ketan\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/ketan.png\",\"stok_minimum\":1,\"stok\":0,\"user_id\":1,\"jenis_id\":1,\"satuan_id\":1}}', NULL, 'created', '2024-12-19 23:12:53', '2024-12-19 23:12:53'),
(176, 'default', 'created', 'App\\Models\\Barang', 25, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":25,\"created_at\":\"2024-12-20T06:16:38.000000Z\",\"updated_at\":\"2024-12-20T06:16:38.000000Z\",\"nama_barang\":\"Ketan Putih\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/ketan.png\",\"stok_minimum\":2,\"stok\":0,\"user_id\":1,\"jenis_id\":2,\"satuan_id\":3}}', NULL, 'created', '2024-12-19 23:16:38', '2024-12-19 23:16:38'),
(177, 'default', 'created', 'App\\Models\\Jenis', 15, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":15,\"jenis_barang\":\"Rempah\",\"user_id\":1,\"created_at\":\"2024-12-20T06:17:12.000000Z\",\"updated_at\":\"2024-12-20T06:17:12.000000Z\"}}', NULL, 'created', '2024-12-19 23:17:12', '2024-12-19 23:17:12'),
(178, 'default', 'deleted', 'App\\Models\\Jenis', 15, 'App\\Models\\User', 1, '{\"old\":{\"id\":15,\"jenis_barang\":\"Rempah\",\"user_id\":1,\"created_at\":\"2024-12-20T06:17:12.000000Z\",\"updated_at\":\"2024-12-20T06:17:12.000000Z\"}}', NULL, 'deleted', '2024-12-19 23:17:19', '2024-12-19 23:17:19'),
(179, 'default', 'updated', 'App\\Models\\Jenis', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"jenis_barang\":\"Kacangs\",\"updated_at\":\"2024-12-20T06:17:27.000000Z\"},\"old\":{\"jenis_barang\":\"Kacang\",\"updated_at\":\"2024-12-14T09:56:40.000000Z\"}}', NULL, 'updated', '2024-12-19 23:17:27', '2024-12-19 23:17:27'),
(180, 'default', 'updated', 'App\\Models\\Jenis', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"jenis_barang\":\"Kacang\",\"updated_at\":\"2024-12-20T06:17:32.000000Z\"},\"old\":{\"jenis_barang\":\"Kacangs\",\"updated_at\":\"2024-12-20T06:17:27.000000Z\"}}', NULL, 'updated', '2024-12-19 23:17:32', '2024-12-19 23:17:32'),
(181, 'default', 'created', 'App\\Models\\Satuan', 9, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":9,\"created_at\":\"2024-12-20T06:18:31.000000Z\",\"updated_at\":\"2024-12-20T06:18:31.000000Z\",\"satuan\":\"75 Kg\",\"user_id\":1}}', NULL, 'created', '2024-12-19 23:18:31', '2024-12-19 23:18:31'),
(182, 'default', 'created', 'App\\Models\\Supplier', 18, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":18,\"supplier\":\"UD. Sihite\",\"user_id\":1,\"created_at\":\"2024-12-20T06:19:20.000000Z\",\"updated_at\":\"2024-12-20T06:19:20.000000Z\",\"nomor_telepon\":\"-\"}}', NULL, 'created', '2024-12-19 23:19:20', '2024-12-19 23:19:20'),
(183, 'default', 'deleted', 'App\\Models\\Supplier', 18, 'App\\Models\\User', 1, '{\"old\":{\"id\":18,\"supplier\":\"UD. Sihite\",\"user_id\":1,\"created_at\":\"2024-12-20T06:19:20.000000Z\",\"updated_at\":\"2024-12-20T06:19:20.000000Z\",\"nomor_telepon\":\"-\"}}', NULL, 'deleted', '2024-12-19 23:19:31', '2024-12-19 23:19:31'),
(184, 'default', 'created', 'App\\Models\\Customer', 6, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":6,\"customer\":\"UD Victor\",\"user_id\":1,\"created_at\":\"2024-12-20T06:20:06.000000Z\",\"updated_at\":\"2024-12-20T06:20:06.000000Z\",\"nomor_telepon\":\"-\"}}', NULL, 'created', '2024-12-19 23:20:06', '2024-12-19 23:20:06'),
(185, 'default', 'updated', 'App\\Models\\Customer', 6, 'App\\Models\\User', 1, '{\"attributes\":{\"customer\":\"UD Victors\",\"updated_at\":\"2024-12-20T06:20:15.000000Z\"},\"old\":{\"customer\":\"UD Victor\",\"updated_at\":\"2024-12-20T06:20:06.000000Z\"}}', NULL, 'updated', '2024-12-19 23:20:15', '2024-12-19 23:20:15'),
(186, 'default', 'deleted', 'App\\Models\\Customer', 6, 'App\\Models\\User', 1, '{\"old\":{\"id\":6,\"customer\":\"UD Victors\",\"user_id\":1,\"created_at\":\"2024-12-20T06:20:06.000000Z\",\"updated_at\":\"2024-12-20T06:20:15.000000Z\",\"nomor_telepon\":\"-\"}}', NULL, 'deleted', '2024-12-19 23:20:18', '2024-12-19 23:20:18'),
(187, 'default', 'created', 'App\\Models\\BarangMasuk', 30, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":30,\"kode_transaksi\":\"TRX-IN-2024-12-20-0111\",\"tanggal_masuk\":\"2024-12-20\",\"nama_barang\":\"Gula Merah\",\"jumlah_masuk\":5,\"supplier_id\":11,\"user_id\":1,\"created_at\":\"2024-12-20T06:21:22.000000Z\",\"updated_at\":\"2024-12-20T06:21:22.000000Z\"}}', NULL, 'created', '2024-12-19 23:21:22', '2024-12-19 23:21:22'),
(188, 'default', 'updated', 'App\\Models\\Barang', 7, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-20T06:21:22.000000Z\",\"stok\":5},\"old\":{\"updated_at\":\"2024-12-16T02:54:12.000000Z\",\"stok\":0}}', NULL, 'updated', '2024-12-19 23:21:22', '2024-12-19 23:21:22'),
(189, 'default', 'created', 'App\\Models\\BarangKeluar', 18, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":18,\"kode_transaksi\":\"TRX-OUT-2024-12-20-0874\",\"tanggal_keluar\":\"2024-12-20\",\"nama_barang\":\"Gula Merah\",\"jumlah_keluar\":1,\"customer_id\":1,\"user_id\":1,\"created_at\":\"2024-12-20T06:21:59.000000Z\",\"updated_at\":\"2024-12-20T06:21:59.000000Z\"}}', NULL, 'created', '2024-12-19 23:21:59', '2024-12-19 23:21:59'),
(190, 'default', 'updated', 'App\\Models\\Barang', 7, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-20T06:21:59.000000Z\",\"stok\":4},\"old\":{\"updated_at\":\"2024-12-20T06:21:22.000000Z\",\"stok\":5}}', NULL, 'updated', '2024-12-19 23:21:59', '2024-12-19 23:21:59'),
(191, 'default', 'deleted', 'App\\Models\\BarangKeluar', 18, 'App\\Models\\User', 1, '{\"old\":{\"id\":18,\"kode_transaksi\":\"TRX-OUT-2024-12-20-0874\",\"tanggal_keluar\":\"2024-12-20\",\"nama_barang\":\"Gula Merah\",\"jumlah_keluar\":1,\"customer_id\":1,\"user_id\":1,\"created_at\":\"2024-12-20T06:21:59.000000Z\",\"updated_at\":\"2024-12-20T06:21:59.000000Z\"}}', NULL, 'deleted', '2024-12-19 23:22:09', '2024-12-19 23:22:09'),
(192, 'default', 'updated', 'App\\Models\\Barang', 7, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-20T06:22:09.000000Z\",\"stok\":5},\"old\":{\"updated_at\":\"2024-12-20T06:21:59.000000Z\",\"stok\":4}}', NULL, 'updated', '2024-12-19 23:22:09', '2024-12-19 23:22:09'),
(193, 'default', 'created', 'App\\Models\\Barang', 26, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":26,\"created_at\":\"2024-12-20T06:35:20.000000Z\",\"updated_at\":\"2024-12-20T06:35:20.000000Z\",\"nama_barang\":\"Ketan\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/ketan.png\",\"stok_minimum\":2,\"stok\":0,\"user_id\":1,\"jenis_id\":2,\"satuan_id\":3}}', NULL, 'created', '2024-12-19 23:35:21', '2024-12-19 23:35:21'),
(194, 'default', 'created', 'App\\Models\\Barang', 27, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":27,\"created_at\":\"2024-12-20T06:35:21.000000Z\",\"updated_at\":\"2024-12-20T06:35:21.000000Z\",\"nama_barang\":\"Ketan\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/ketan.png\",\"stok_minimum\":2,\"stok\":0,\"user_id\":1,\"jenis_id\":2,\"satuan_id\":3}}', NULL, 'created', '2024-12-19 23:35:21', '2024-12-19 23:35:21'),
(195, 'default', 'deleted', 'App\\Models\\Barang', 7, 'App\\Models\\User', 1, '{\"old\":{\"id\":7,\"created_at\":\"2024-12-14T10:46:41.000000Z\",\"updated_at\":\"2024-12-20T06:22:09.000000Z\",\"nama_barang\":\"Gula Merah\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/gmerah.jpg\",\"stok_minimum\":20,\"stok\":5,\"user_id\":1,\"jenis_id\":3,\"satuan_id\":3}}', NULL, 'deleted', '2024-12-19 23:35:53', '2024-12-19 23:35:53'),
(196, 'default', 'created', 'App\\Models\\Jenis', 16, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":16,\"jenis_barang\":\"Beras\",\"user_id\":1,\"created_at\":\"2024-12-20T06:36:20.000000Z\",\"updated_at\":\"2024-12-20T06:36:20.000000Z\"}}', NULL, 'created', '2024-12-19 23:36:20', '2024-12-19 23:36:20'),
(197, 'default', 'updated', 'App\\Models\\Jenis', 16, 'App\\Models\\User', 1, '{\"attributes\":{\"jenis_barang\":\"Ketan\",\"updated_at\":\"2024-12-20T06:36:31.000000Z\"},\"old\":{\"jenis_barang\":\"Beras\",\"updated_at\":\"2024-12-20T06:36:20.000000Z\"}}', NULL, 'updated', '2024-12-19 23:36:31', '2024-12-19 23:36:31'),
(198, 'default', 'deleted', 'App\\Models\\Jenis', 16, 'App\\Models\\User', 1, '{\"old\":{\"id\":16,\"jenis_barang\":\"Ketan\",\"user_id\":1,\"created_at\":\"2024-12-20T06:36:20.000000Z\",\"updated_at\":\"2024-12-20T06:36:31.000000Z\"}}', NULL, 'deleted', '2024-12-19 23:36:36', '2024-12-19 23:36:36'),
(199, 'default', 'created', 'App\\Models\\Satuan', 10, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":10,\"created_at\":\"2024-12-20T06:37:10.000000Z\",\"updated_at\":\"2024-12-20T06:37:10.000000Z\",\"satuan\":\"80 Kg\",\"user_id\":1}}', NULL, 'created', '2024-12-19 23:37:10', '2024-12-19 23:37:10'),
(200, 'default', 'deleted', 'App\\Models\\Satuan', 10, 'App\\Models\\User', 1, '{\"old\":{\"id\":10,\"created_at\":\"2024-12-20T06:37:10.000000Z\",\"updated_at\":\"2024-12-20T06:37:10.000000Z\",\"satuan\":\"80 Kg\",\"user_id\":1}}', NULL, 'deleted', '2024-12-19 23:37:17', '2024-12-19 23:37:17'),
(201, 'default', 'created', 'App\\Models\\Supplier', 19, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":19,\"supplier\":\"UD ABC\",\"user_id\":1,\"created_at\":\"2024-12-20T06:37:45.000000Z\",\"updated_at\":\"2024-12-20T06:37:45.000000Z\",\"nomor_telepon\":\"-\"}}', NULL, 'created', '2024-12-19 23:37:45', '2024-12-19 23:37:45'),
(202, 'default', 'created', 'App\\Models\\Customer', 7, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":7,\"customer\":\"Lala\",\"user_id\":1,\"created_at\":\"2024-12-20T06:38:13.000000Z\",\"updated_at\":\"2024-12-20T06:38:13.000000Z\",\"nomor_telepon\":\"-\"}}', NULL, 'created', '2024-12-19 23:38:13', '2024-12-19 23:38:13'),
(203, 'default', 'created', 'App\\Models\\Barang', 28, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":28,\"created_at\":\"2024-12-20T06:41:07.000000Z\",\"updated_at\":\"2024-12-20T06:41:07.000000Z\",\"nama_barang\":\"Ketan\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/ketan.png\",\"stok_minimum\":2,\"stok\":0,\"user_id\":1,\"jenis_id\":2,\"satuan_id\":3}}', NULL, 'created', '2024-12-19 23:41:07', '2024-12-19 23:41:07'),
(204, 'default', 'deleted', 'App\\Models\\Barang', 9, 'App\\Models\\User', 1, '{\"old\":{\"id\":9,\"created_at\":\"2024-12-14T10:48:13.000000Z\",\"updated_at\":\"2024-12-14T10:48:13.000000Z\",\"nama_barang\":\"Bawang Goreng\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/WhatsApp Image 2024-12-14 at 16.42.07_91fd57b5.jpg\",\"stok_minimum\":10,\"stok\":0,\"user_id\":1,\"jenis_id\":1,\"satuan_id\":2}}', NULL, 'deleted', '2024-12-19 23:41:26', '2024-12-19 23:41:26'),
(205, 'default', 'created', 'App\\Models\\Jenis', 17, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":17,\"jenis_barang\":\"Ketan\",\"user_id\":1,\"created_at\":\"2024-12-20T06:41:52.000000Z\",\"updated_at\":\"2024-12-20T06:41:52.000000Z\"}}', NULL, 'created', '2024-12-19 23:41:52', '2024-12-19 23:41:52'),
(206, 'default', 'updated', 'App\\Models\\Jenis', 17, 'App\\Models\\User', 1, '{\"attributes\":{\"jenis_barang\":\"beras\",\"updated_at\":\"2024-12-20T06:42:02.000000Z\"},\"old\":{\"jenis_barang\":\"Ketan\",\"updated_at\":\"2024-12-20T06:41:52.000000Z\"}}', NULL, 'updated', '2024-12-19 23:42:02', '2024-12-19 23:42:02'),
(207, 'default', 'deleted', 'App\\Models\\Jenis', 17, 'App\\Models\\User', 1, '{\"old\":{\"id\":17,\"jenis_barang\":\"beras\",\"user_id\":1,\"created_at\":\"2024-12-20T06:41:52.000000Z\",\"updated_at\":\"2024-12-20T06:42:02.000000Z\"}}', NULL, 'deleted', '2024-12-19 23:42:07', '2024-12-19 23:42:07'),
(208, 'default', 'created', 'App\\Models\\Satuan', 11, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":11,\"created_at\":\"2024-12-20T06:42:35.000000Z\",\"updated_at\":\"2024-12-20T06:42:35.000000Z\",\"satuan\":\"80 Kg\",\"user_id\":1}}', NULL, 'created', '2024-12-19 23:42:35', '2024-12-19 23:42:35'),
(209, 'default', 'created', 'App\\Models\\Supplier', 20, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":20,\"supplier\":\"UD LALA\",\"user_id\":1,\"created_at\":\"2024-12-20T06:43:40.000000Z\",\"updated_at\":\"2024-12-20T06:43:40.000000Z\",\"nomor_telepon\":\"-\"}}', NULL, 'created', '2024-12-19 23:43:40', '2024-12-19 23:43:40'),
(210, 'default', 'created', 'App\\Models\\Customer', 8, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":8,\"customer\":\"UD Victors\",\"user_id\":1,\"created_at\":\"2024-12-20T06:44:04.000000Z\",\"updated_at\":\"2024-12-20T06:44:04.000000Z\",\"nomor_telepon\":\"-\"}}', NULL, 'created', '2024-12-19 23:44:04', '2024-12-19 23:44:04'),
(211, 'default', 'updated', 'App\\Models\\Customer', 8, 'App\\Models\\User', 1, '{\"attributes\":{\"customer\":\"UD Victor\",\"updated_at\":\"2024-12-20T06:44:10.000000Z\"},\"old\":{\"customer\":\"UD Victors\",\"updated_at\":\"2024-12-20T06:44:04.000000Z\"}}', NULL, 'updated', '2024-12-19 23:44:10', '2024-12-19 23:44:10'),
(212, 'default', 'deleted', 'App\\Models\\Customer', 8, 'App\\Models\\User', 1, '{\"old\":{\"id\":8,\"customer\":\"UD Victor\",\"user_id\":1,\"created_at\":\"2024-12-20T06:44:04.000000Z\",\"updated_at\":\"2024-12-20T06:44:10.000000Z\",\"nomor_telepon\":\"-\"}}', NULL, 'deleted', '2024-12-19 23:44:13', '2024-12-19 23:44:13'),
(213, 'default', 'created', 'App\\Models\\BarangMasuk', 31, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":31,\"kode_transaksi\":\"TRX-IN-2024-12-20-8346\",\"tanggal_masuk\":\"2024-12-20\",\"nama_barang\":\"Bunga Lawang\",\"jumlah_masuk\":10,\"supplier_id\":14,\"user_id\":1,\"created_at\":\"2024-12-20T06:45:02.000000Z\",\"updated_at\":\"2024-12-20T06:45:02.000000Z\"}}', NULL, 'created', '2024-12-19 23:45:02', '2024-12-19 23:45:02'),
(214, 'default', 'updated', 'App\\Models\\Barang', 6, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-20T06:45:02.000000Z\",\"stok\":10},\"old\":{\"updated_at\":\"2024-12-14T10:45:26.000000Z\",\"stok\":0}}', NULL, 'updated', '2024-12-19 23:45:02', '2024-12-19 23:45:02'),
(215, 'default', 'created', 'App\\Models\\BarangKeluar', 19, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":19,\"kode_transaksi\":\"TRX-OUT-2024-12-20-0822\",\"tanggal_keluar\":\"2024-12-20\",\"nama_barang\":\"Bawang Putih\",\"jumlah_keluar\":50,\"customer_id\":4,\"user_id\":1,\"created_at\":\"2024-12-20T06:46:11.000000Z\",\"updated_at\":\"2024-12-20T06:46:11.000000Z\"}}', NULL, 'created', '2024-12-19 23:46:11', '2024-12-19 23:46:11'),
(216, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-20T06:46:11.000000Z\",\"stok\":1850},\"old\":{\"updated_at\":\"2024-12-14T11:10:20.000000Z\",\"stok\":1900}}', NULL, 'updated', '2024-12-19 23:46:11', '2024-12-19 23:46:11'),
(217, 'default', 'deleted', 'App\\Models\\BarangKeluar', 19, 'App\\Models\\User', 1, '{\"old\":{\"id\":19,\"kode_transaksi\":\"TRX-OUT-2024-12-20-0822\",\"tanggal_keluar\":\"2024-12-20\",\"nama_barang\":\"Bawang Putih\",\"jumlah_keluar\":50,\"customer_id\":4,\"user_id\":1,\"created_at\":\"2024-12-20T06:46:11.000000Z\",\"updated_at\":\"2024-12-20T06:46:11.000000Z\"}}', NULL, 'deleted', '2024-12-19 23:46:29', '2024-12-19 23:46:29'),
(218, 'default', 'updated', 'App\\Models\\Barang', 2, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-20T06:46:29.000000Z\",\"stok\":1900},\"old\":{\"updated_at\":\"2024-12-20T06:46:11.000000Z\",\"stok\":1850}}', NULL, 'updated', '2024-12-19 23:46:29', '2024-12-19 23:46:29'),
(219, 'default', 'created', 'App\\Models\\Barang', 29, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":29,\"created_at\":\"2024-12-20T06:50:26.000000Z\",\"updated_at\":\"2024-12-20T06:50:26.000000Z\",\"nama_barang\":\"Ketan\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/ketan.png\",\"stok_minimum\":2,\"stok\":0,\"user_id\":1,\"jenis_id\":2,\"satuan_id\":3}}', NULL, 'created', '2024-12-19 23:50:26', '2024-12-19 23:50:26'),
(220, 'default', 'created', 'App\\Models\\Jenis', 18, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":18,\"jenis_barang\":\"Beras-berasan\",\"user_id\":1,\"created_at\":\"2024-12-20T06:50:55.000000Z\",\"updated_at\":\"2024-12-20T06:50:55.000000Z\"}}', NULL, 'created', '2024-12-19 23:50:55', '2024-12-19 23:50:55'),
(221, 'default', 'updated', 'App\\Models\\Jenis', 18, 'App\\Models\\User', 1, '{\"attributes\":{\"jenis_barang\":\"ketan\",\"updated_at\":\"2024-12-20T06:51:04.000000Z\"},\"old\":{\"jenis_barang\":\"Beras-berasan\",\"updated_at\":\"2024-12-20T06:50:55.000000Z\"}}', NULL, 'updated', '2024-12-19 23:51:04', '2024-12-19 23:51:04'),
(222, 'default', 'deleted', 'App\\Models\\Jenis', 18, 'App\\Models\\User', 1, '{\"old\":{\"id\":18,\"jenis_barang\":\"ketan\",\"user_id\":1,\"created_at\":\"2024-12-20T06:50:55.000000Z\",\"updated_at\":\"2024-12-20T06:51:04.000000Z\"}}', NULL, 'deleted', '2024-12-19 23:51:08', '2024-12-19 23:51:08'),
(223, 'default', 'created', 'App\\Models\\Satuan', 12, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":12,\"created_at\":\"2024-12-20T06:51:31.000000Z\",\"updated_at\":\"2024-12-20T06:51:31.000000Z\",\"satuan\":\"120 Kg\",\"user_id\":1}}', NULL, 'created', '2024-12-19 23:51:31', '2024-12-19 23:51:31'),
(224, 'default', 'created', 'App\\Models\\Supplier', 21, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":21,\"supplier\":\"UD JON\",\"user_id\":1,\"created_at\":\"2024-12-20T06:52:29.000000Z\",\"updated_at\":\"2024-12-20T06:52:29.000000Z\",\"nomor_telepon\":\"-\"}}', NULL, 'created', '2024-12-19 23:52:29', '2024-12-19 23:52:29'),
(225, 'default', 'updated', 'App\\Models\\Supplier', 21, 'App\\Models\\User', 1, '{\"attributes\":{\"supplier\":\"UD JONS\",\"updated_at\":\"2024-12-20T06:52:38.000000Z\"},\"old\":{\"supplier\":\"UD JON\",\"updated_at\":\"2024-12-20T06:52:29.000000Z\"}}', NULL, 'updated', '2024-12-19 23:52:38', '2024-12-19 23:52:38'),
(226, 'default', 'created', 'App\\Models\\Customer', 9, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":9,\"customer\":\"Dana\",\"user_id\":1,\"created_at\":\"2024-12-20T06:52:55.000000Z\",\"updated_at\":\"2024-12-20T06:52:55.000000Z\",\"nomor_telepon\":\"-\"}}', NULL, 'created', '2024-12-19 23:52:55', '2024-12-19 23:52:55'),
(227, 'default', 'created', 'App\\Models\\BarangMasuk', 32, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":32,\"kode_transaksi\":\"TRX-IN-2024-12-20-5242\",\"tanggal_masuk\":\"2024-12-20\",\"nama_barang\":\"Kacang Tanah\",\"jumlah_masuk\":5,\"supplier_id\":10,\"user_id\":1,\"created_at\":\"2024-12-20T06:53:41.000000Z\",\"updated_at\":\"2024-12-20T06:53:41.000000Z\"}}', NULL, 'created', '2024-12-19 23:53:41', '2024-12-19 23:53:41'),
(228, 'default', 'updated', 'App\\Models\\Barang', 10, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-20T06:53:41.000000Z\",\"stok\":5},\"old\":{\"updated_at\":\"2024-12-14T10:48:32.000000Z\",\"stok\":0}}', NULL, 'updated', '2024-12-19 23:53:41', '2024-12-19 23:53:41'),
(229, 'default', 'created', 'App\\Models\\BarangKeluar', 20, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":20,\"kode_transaksi\":\"TRX-OUT-2024-12-20-6880\",\"tanggal_keluar\":\"2024-12-20\",\"nama_barang\":\"Bawang Merah Peking\",\"jumlah_keluar\":5,\"customer_id\":1,\"user_id\":1,\"created_at\":\"2024-12-20T06:54:48.000000Z\",\"updated_at\":\"2024-12-20T06:54:48.000000Z\"}}', NULL, 'created', '2024-12-19 23:54:48', '2024-12-19 23:54:48'),
(230, 'default', 'updated', 'App\\Models\\Barang', 4, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-20T06:54:48.000000Z\",\"stok\":6},\"old\":{\"updated_at\":\"2024-12-16T02:53:54.000000Z\",\"stok\":11}}', NULL, 'updated', '2024-12-19 23:54:48', '2024-12-19 23:54:48'),
(231, 'default', 'created', 'App\\Models\\Barang', 30, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":30,\"created_at\":\"2024-12-20T06:59:21.000000Z\",\"updated_at\":\"2024-12-20T06:59:21.000000Z\",\"nama_barang\":\"Ketan\",\"deskripsi\":\"-\",\"gambar\":\"gambar-barang\\/ketan.png\",\"stok_minimum\":2,\"stok\":0,\"user_id\":1,\"jenis_id\":2,\"satuan_id\":3}}', NULL, 'created', '2024-12-19 23:59:21', '2024-12-19 23:59:21'),
(232, 'default', 'created', 'App\\Models\\Jenis', 19, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":19,\"jenis_barang\":\"beras\",\"user_id\":1,\"created_at\":\"2024-12-20T06:59:43.000000Z\",\"updated_at\":\"2024-12-20T06:59:43.000000Z\"}}', NULL, 'created', '2024-12-19 23:59:43', '2024-12-19 23:59:43'),
(233, 'default', 'updated', 'App\\Models\\Jenis', 19, 'App\\Models\\User', 1, '{\"attributes\":{\"jenis_barang\":\"ketan\",\"updated_at\":\"2024-12-20T06:59:53.000000Z\"},\"old\":{\"jenis_barang\":\"beras\",\"updated_at\":\"2024-12-20T06:59:43.000000Z\"}}', NULL, 'updated', '2024-12-19 23:59:53', '2024-12-19 23:59:53'),
(234, 'default', 'deleted', 'App\\Models\\Jenis', 19, 'App\\Models\\User', 1, '{\"old\":{\"id\":19,\"jenis_barang\":\"ketan\",\"user_id\":1,\"created_at\":\"2024-12-20T06:59:43.000000Z\",\"updated_at\":\"2024-12-20T06:59:53.000000Z\"}}', NULL, 'deleted', '2024-12-19 23:59:59', '2024-12-19 23:59:59'),
(235, 'default', 'created', 'App\\Models\\Satuan', 13, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":13,\"created_at\":\"2024-12-20T07:00:26.000000Z\",\"updated_at\":\"2024-12-20T07:00:26.000000Z\",\"satuan\":\"90 Kg\",\"user_id\":1}}', NULL, 'created', '2024-12-20 00:00:26', '2024-12-20 00:00:26'),
(236, 'default', 'created', 'App\\Models\\Supplier', 22, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":22,\"supplier\":\"UD GOGO\",\"user_id\":1,\"created_at\":\"2024-12-20T07:01:09.000000Z\",\"updated_at\":\"2024-12-20T07:01:09.000000Z\",\"nomor_telepon\":\"-\"}}', NULL, 'created', '2024-12-20 00:01:09', '2024-12-20 00:01:09'),
(237, 'default', 'updated', 'App\\Models\\Supplier', 22, 'App\\Models\\User', 1, '{\"attributes\":{\"supplier\":\"UD GOLO\",\"updated_at\":\"2024-12-20T07:01:22.000000Z\"},\"old\":{\"supplier\":\"UD GOGO\",\"updated_at\":\"2024-12-20T07:01:09.000000Z\"}}', NULL, 'updated', '2024-12-20 00:01:22', '2024-12-20 00:01:22'),
(238, 'default', 'created', 'App\\Models\\Customer', 10, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":10,\"customer\":\"Sisi\",\"user_id\":1,\"created_at\":\"2024-12-20T07:01:42.000000Z\",\"updated_at\":\"2024-12-20T07:01:42.000000Z\",\"nomor_telepon\":\"-\"}}', NULL, 'created', '2024-12-20 00:01:42', '2024-12-20 00:01:42'),
(239, 'default', 'updated', 'App\\Models\\Customer', 10, 'App\\Models\\User', 1, '{\"attributes\":{\"customer\":\"Dodo\",\"updated_at\":\"2024-12-20T07:01:53.000000Z\"},\"old\":{\"customer\":\"Sisi\",\"updated_at\":\"2024-12-20T07:01:42.000000Z\"}}', NULL, 'updated', '2024-12-20 00:01:53', '2024-12-20 00:01:53'),
(240, 'default', 'deleted', 'App\\Models\\Customer', 10, 'App\\Models\\User', 1, '{\"old\":{\"id\":10,\"customer\":\"Dodo\",\"user_id\":1,\"created_at\":\"2024-12-20T07:01:42.000000Z\",\"updated_at\":\"2024-12-20T07:01:53.000000Z\",\"nomor_telepon\":\"-\"}}', NULL, 'deleted', '2024-12-20 00:01:59', '2024-12-20 00:01:59'),
(241, 'default', 'created', 'App\\Models\\BarangMasuk', 33, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":33,\"kode_transaksi\":\"TRX-IN-2024-12-20-6100\",\"tanggal_masuk\":\"2024-12-20\",\"nama_barang\":\"Kacang Hijau\",\"jumlah_masuk\":80,\"supplier_id\":8,\"user_id\":1,\"created_at\":\"2024-12-20T07:02:40.000000Z\",\"updated_at\":\"2024-12-20T07:02:40.000000Z\"}}', NULL, 'created', '2024-12-20 00:02:41', '2024-12-20 00:02:41'),
(242, 'default', 'updated', 'App\\Models\\Barang', 8, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-20T07:02:41.000000Z\",\"stok\":80},\"old\":{\"updated_at\":\"2024-12-14T10:47:33.000000Z\",\"stok\":0}}', NULL, 'updated', '2024-12-20 00:02:41', '2024-12-20 00:02:41'),
(243, 'default', 'created', 'App\\Models\\BarangKeluar', 21, 'App\\Models\\User', 1, '{\"attributes\":{\"id\":21,\"kode_transaksi\":\"TRX-OUT-2024-12-20-5082\",\"tanggal_keluar\":\"2024-12-20\",\"nama_barang\":\"Kacang Tanah\",\"jumlah_keluar\":2,\"customer_id\":4,\"user_id\":1,\"created_at\":\"2024-12-20T07:03:46.000000Z\",\"updated_at\":\"2024-12-20T07:03:46.000000Z\"}}', NULL, 'created', '2024-12-20 00:03:46', '2024-12-20 00:03:46'),
(244, 'default', 'updated', 'App\\Models\\Barang', 10, 'App\\Models\\User', 1, '{\"attributes\":{\"updated_at\":\"2024-12-20T07:03:46.000000Z\",\"stok\":3},\"old\":{\"updated_at\":\"2024-12-20T06:53:41.000000Z\",\"stok\":5}}', NULL, 'updated', '2024-12-20 00:03:46', '2024-12-20 00:03:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `barangs`
--

CREATE TABLE `barangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `stok_minimum` int(11) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_id` bigint(20) UNSIGNED NOT NULL,
  `satuan_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `barangs`
--

INSERT INTO `barangs` (`id`, `created_at`, `updated_at`, `nama_barang`, `deskripsi`, `gambar`, `stok_minimum`, `stok`, `user_id`, `jenis_id`, `satuan_id`) VALUES
(2, '2024-12-14 03:41:53', '2024-12-19 23:46:29', 'Bawang Putih', '-', 'gambar-barang/WhatsApp Image 2024-12-14 at 16.41.02_25d82465.jpg', 50, 1900, 1, 1, 5),
(3, '2024-12-14 03:42:42', '2024-12-15 19:52:16', 'Bawang Bombai', '-', 'gambar-barang/bombay3.jpg', 50, 88, 1, 1, 5),
(4, '2024-12-14 03:43:24', '2024-12-19 23:54:48', 'Bawang Merah Peking', '-', 'gambar-barang/peking.png', 20, 6, 1, 1, 3),
(5, '2024-12-14 03:44:18', '2024-12-14 03:44:18', 'Ketumbar', '-', 'gambar-barang/WhatsApp Image 2024-12-14 at 16.45.28_73238d37.jpg', 10, 0, 1, 2, 8),
(6, '2024-12-14 03:45:26', '2024-12-19 23:45:02', 'Bunga Lawang', '-', 'gambar-barang/lawang.png', 10, 10, 1, 2, 3),
(8, '2024-12-14 03:47:33', '2024-12-20 00:02:41', 'Kacang Hijau', '-', 'gambar-barang/WhatsApp Image 2024-12-14 at 16.45.28_73238d37.jpg', 5, 80, 1, 4, 8),
(10, '2024-12-14 03:48:32', '2024-12-20 00:03:46', 'Kacang Tanah', '-', 'gambar-barang/ktanah.jpg', 1, 3, 1, 4, 6),
(30, '2024-12-19 23:59:21', '2024-12-19 23:59:21', 'Ketan', '-', 'gambar-barang/ketan.png', 2, 0, 1, 2, 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang_keluars`
--

CREATE TABLE `barang_keluars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_transaksi` varchar(255) NOT NULL,
  `tanggal_keluar` date NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `jumlah_keluar` int(11) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `barang_keluars`
--

INSERT INTO `barang_keluars` (`id`, `kode_transaksi`, `tanggal_keluar`, `nama_barang`, `jumlah_keluar`, `customer_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'TRX-OUT-2024-12-14-6948', '2024-11-04', 'Bawang Putih', 70, 1, 1, '2024-12-14 04:04:19', '2024-12-14 04:04:19'),
(2, 'TRX-OUT-2024-12-14-4685', '2024-11-04', 'Bawang Merah Peking', 5, 1, 1, '2024-12-14 04:04:31', '2024-12-14 04:04:31'),
(3, 'TRX-OUT-2024-12-14-7119', '2024-11-04', 'Bawang Bombai', 2, 1, 1, '2024-12-14 04:04:41', '2024-12-14 04:04:41'),
(4, 'TRX-OUT-2024-12-14-2834', '2024-12-15', 'Bawang Putih', 30, 2, 1, '2024-12-14 04:05:19', '2024-12-14 04:05:19'),
(5, 'TRX-OUT-2024-12-14-2502', '2024-12-15', 'Bawang Bombai', 2, 2, 1, '2024-12-14 04:05:32', '2024-12-14 04:05:32'),
(6, 'TRX-OUT-2024-12-14-4041', '2024-12-15', 'Bawang Merah Peking', 4, 2, 1, '2024-12-14 04:05:45', '2024-12-14 04:05:45'),
(7, 'TRX-OUT-2024-12-14-4122', '2024-12-15', 'Bawang Putih', 30, 2, 1, '2024-12-14 04:06:00', '2024-12-14 04:06:00'),
(8, 'TRX-OUT-2024-12-14-0737', '2024-12-02', 'Bawang Putih', 80, 1, 1, '2024-12-14 04:06:19', '2024-12-14 04:06:19'),
(9, 'TRX-OUT-2024-12-14-8637', '2024-11-27', 'Bawang Putih', 220, 3, 1, '2024-12-14 04:06:52', '2024-12-14 04:06:52'),
(10, 'TRX-OUT-2024-12-14-2584', '2024-12-01', 'Bawang Putih', 200, 3, 1, '2024-12-14 04:07:10', '2024-12-14 04:07:10'),
(11, 'TRX-OUT-2024-12-14-0922', '2024-12-01', 'Bawang Bombai', 10, 3, 1, '2024-12-14 04:07:22', '2024-12-14 04:07:22'),
(12, 'TRX-OUT-2024-12-14-1942', '2024-12-01', 'Bawang Merah Peking', 30, 3, 1, '2024-12-14 04:07:37', '2024-12-14 04:07:37'),
(13, 'TRX-OUT-2024-12-14-1941', '2024-12-04', 'Bawang Putih', 150, 3, 1, '2024-12-14 04:07:53', '2024-12-14 04:07:53'),
(14, 'TRX-OUT-2024-12-14-9404', '2024-12-04', 'Bawang Putih', 14, 3, 1, '2024-12-14 04:08:07', '2024-12-14 04:08:07'),
(15, 'TRX-OUT-2024-12-14-0865', '2024-12-05', 'Bawang Putih', 6, 4, 1, '2024-12-14 04:09:53', '2024-12-14 04:09:53'),
(16, 'TRX-OUT-2024-12-14-4647', '2024-11-28', 'Bawang Putih', 30, 2, 1, '2024-12-14 04:10:20', '2024-12-14 04:10:20'),
(17, 'TRX-OUT-2024-12-14-5393', '2024-11-28', 'Bawang Bombai', 3, 2, 1, '2024-12-14 04:10:32', '2024-12-14 04:10:32'),
(20, 'TRX-OUT-2024-12-20-6880', '2024-12-20', 'Bawang Merah Peking', 5, 1, 1, '2024-12-19 23:54:48', '2024-12-19 23:54:48'),
(21, 'TRX-OUT-2024-12-20-5082', '2024-12-20', 'Kacang Tanah', 2, 4, 1, '2024-12-20 00:03:46', '2024-12-20 00:03:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang_masuks`
--

CREATE TABLE `barang_masuks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_transaksi` varchar(255) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `jumlah_masuk` int(11) NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `barang_masuks`
--

INSERT INTO `barang_masuks` (`id`, `kode_transaksi`, `tanggal_masuk`, `nama_barang`, `jumlah_masuk`, `supplier_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'TRX-IN-2024-12-14-8024', '2024-07-23', 'Bawang Putih', 200, 1, 1, '2024-12-14 03:50:06', '2024-12-14 03:50:06'),
(2, 'TRX-IN-2024-12-14-1424', '2024-07-25', 'Bawang Putih', 200, 2, 1, '2024-12-14 03:50:28', '2024-12-14 03:50:28'),
(3, 'TRX-IN-2024-12-14-8036', '2024-07-29', 'Bawang Putih', 155, 2, 1, '2024-12-14 03:50:46', '2024-12-14 03:50:46'),
(4, 'TRX-IN-2024-12-14-2672', '2024-07-29', 'Bawang Bombai', 10, 3, 1, '2024-12-14 03:51:06', '2024-12-14 03:51:06'),
(5, 'TRX-IN-2024-12-14-3812', '2024-07-30', 'Bawang Putih', 200, 1, 1, '2024-12-14 03:51:27', '2024-12-14 03:51:27'),
(7, 'TRX-IN-2024-12-14-7086', '2024-08-07', 'Bawang Putih', 200, 4, 1, '2024-12-14 03:52:33', '2024-12-14 03:52:33'),
(8, 'TRX-IN-2024-12-14-3208', '2024-08-07', 'Bawang Putih', 100, 4, 1, '2024-12-14 03:52:57', '2024-12-14 03:52:57'),
(9, 'TRX-IN-2024-12-14-6359', '2024-08-24', 'Bawang Putih', 200, 2, 1, '2024-12-14 03:53:26', '2024-12-14 03:53:26'),
(10, 'TRX-IN-2024-12-14-6413', '2024-08-31', 'Bawang Putih', 200, 5, 1, '2024-12-14 03:53:42', '2024-12-14 03:53:42'),
(14, 'TRX-IN-2024-12-14-8087', '2024-09-12', 'Bawang Putih', 200, 5, 1, '2024-12-14 03:56:15', '2024-12-14 03:56:15'),
(15, 'TRX-IN-2024-12-14-7991', '2024-09-19', 'Bawang Putih', 200, 8, 1, '2024-12-14 03:56:37', '2024-12-14 03:56:37'),
(16, 'TRX-IN-2024-12-14-3871', '2024-09-23', 'Bawang Putih', 100, 9, 1, '2024-12-14 03:57:06', '2024-12-14 03:57:06'),
(17, 'TRX-IN-2024-12-14-2310', '2024-09-24', 'Bawang Bombai', 15, 10, 1, '2024-12-14 03:57:23', '2024-12-14 03:57:23'),
(18, 'TRX-IN-2024-12-14-5383', '2024-09-27', 'Bawang Putih', 200, 9, 1, '2024-12-14 03:57:46', '2024-12-14 03:57:46'),
(19, 'TRX-IN-2024-12-14-8274', '2024-09-28', 'Bawang Bombai', 30, 10, 1, '2024-12-14 03:58:03', '2024-12-14 03:58:03'),
(20, 'TRX-IN-2024-12-14-3154', '2024-10-09', 'Bawang Putih', 150, 11, 1, '2024-12-14 03:58:36', '2024-12-14 03:58:36'),
(21, 'TRX-IN-2024-12-14-6930', '2024-10-14', 'Bawang Bombai', 10, 12, 1, '2024-12-14 03:59:51', '2024-12-14 03:59:51'),
(22, 'TRX-IN-2024-12-14-6221', '2024-10-17', 'Bawang Bombai', 10, 12, 1, '2024-12-14 04:00:03', '2024-12-14 04:00:03'),
(23, 'TRX-IN-2024-12-14-0706', '2024-10-21', 'Bawang Putih', 200, 13, 1, '2024-12-14 04:00:27', '2024-12-14 04:00:27'),
(24, 'TRX-IN-2024-12-14-4555', '2024-10-29', 'Bawang Bombai', 15, 10, 1, '2024-12-14 04:00:43', '2024-12-14 04:00:43'),
(25, 'TRX-IN-2024-12-14-0607', '2024-11-16', 'Bawang Putih', 15, 14, 1, '2024-12-14 04:01:21', '2024-12-14 04:01:21'),
(26, 'TRX-IN-2024-12-14-5375', '2024-11-19', 'Bawang Merah Peking', 50, 15, 1, '2024-12-14 04:01:42', '2024-12-14 04:01:42'),
(27, 'TRX-IN-2024-12-14-7678', '2024-11-19', 'Bawang Putih', 10, 14, 1, '2024-12-14 04:02:04', '2024-12-14 04:02:04'),
(28, 'TRX-IN-2024-12-14-7480', '2024-11-30', 'Bawang Bombai', 15, 10, 1, '2024-12-14 04:02:20', '2024-12-14 04:02:20'),
(29, 'TRX-IN-2024-12-14-7244', '2024-12-02', 'Bawang Putih', 200, 16, 1, '2024-12-14 04:02:40', '2024-12-14 04:02:40'),
(30, 'TRX-IN-2024-12-20-0111', '2024-12-20', 'Gula Merah', 5, 11, 1, '2024-12-19 23:21:22', '2024-12-19 23:21:22'),
(31, 'TRX-IN-2024-12-20-8346', '2024-12-20', 'Bunga Lawang', 10, 14, 1, '2024-12-19 23:45:02', '2024-12-19 23:45:02'),
(32, 'TRX-IN-2024-12-20-5242', '2024-12-20', 'Kacang Tanah', 5, 10, 1, '2024-12-19 23:53:41', '2024-12-19 23:53:41'),
(33, 'TRX-IN-2024-12-20-6100', '2024-12-20', 'Kacang Hijau', 80, 8, 1, '2024-12-20 00:02:40', '2024-12-20 00:02:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nomor_telepon` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `customers`
--

INSERT INTO `customers` (`id`, `customer`, `user_id`, `created_at`, `updated_at`, `nomor_telepon`) VALUES
(1, 'Kia', 1, '2024-12-14 02:58:17', '2024-12-14 02:58:51', '-'),
(2, 'Roni', 1, '2024-12-14 02:58:30', '2024-12-14 02:58:30', '-'),
(3, 'Josua', 1, '2024-12-14 02:59:00', '2024-12-14 02:59:00', '-'),
(4, 'Sitohang', 1, '2024-12-14 04:09:02', '2024-12-14 04:09:02', '-'),
(7, 'Lala', 1, '2024-12-19 23:38:13', '2024-12-19 23:38:13', '-'),
(9, 'Dana', 1, '2024-12-19 23:52:55', '2024-12-19 23:52:55', '-');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis`
--

CREATE TABLE `jenis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jenis_barang` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jenis`
--

INSERT INTO `jenis` (`id`, `jenis_barang`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'Rempah Aromatik', 1, '2024-12-14 02:50:59', '2024-12-14 02:53:50'),
(2, 'Rempah Kering', 1, '2024-12-14 02:54:43', '2024-12-14 02:54:52'),
(3, 'Bahan Pemanis', 1, '2024-12-14 02:55:05', '2024-12-14 02:55:05'),
(4, 'Kacang', 1, '2024-12-14 02:56:40', '2024-12-19 23:17:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(31, '2014_10_12_000000_create_users_table', 1),
(32, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(33, '2019_08_19_000000_create_failed_jobs_table', 1),
(34, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(35, '2024_11_30_113736_create_barangs_table', 1),
(36, '2024_11_08_012945_create_jenis_table', 1),
(37, '2024_11_12_002014_create_satuans_table', 1),
(38, '2024_11_12_232201_create_suppliers_table', 1),
(39, '2024_11_13_003355_create_customers_table', 1),
(40, '2024_11_13_013458_create_barang_masuks_table', 1),
(41, '2024_11_17_135554_create_barang_keluars_table', 1),
(42, '2024_11_28_095805_create_roles_table', 1),
(43, '2024_11_30_124154_create_activity_log_table', 1),
(44, '2024_11_30_124155_add_event_column_to_activity_log_table', 1),
(45, '2024_05_30_124156_add_batch_uuid_column_to_activity_log_table', 1),
(46, '2024_12_14_160027_rename_alamat_to_nomor_telepon_in_costumers_table', 2),
(47, '2024_12_14_162426_rename_alamat_to_nomor_telepon_in_suppliers_table', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `role`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'superadmin', 'Superadmin memiliki kendali penuh pada aplikasi termasuk manajemen User', '2024-11-15 12:57:39', '2024-11-15 12:57:39'),
(2, 'kepala gudang', 'Kepala gudang memilki akses untuk mengelola dan mencetak laporan stok, barang masuk, dan barang keluar', '2024-11-15 12:57:39', '2024-11-15 12:57:39'),
(3, 'admin gudang', 'Admin gudang memilki akses untuk mengelola stok,  barang masuk, barang keluar dan laporannya', '2024-11-15 12:57:39', '2024-11-15 12:57:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `satuans`
--

CREATE TABLE `satuans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `satuan` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `satuans`
--

INSERT INTO `satuans` (`id`, `created_at`, `updated_at`, `satuan`, `user_id`) VALUES
(1, '2024-12-14 03:06:50', '2024-12-14 09:43:44', '1 Kg', 1),
(2, '2024-12-14 03:06:55', '2024-12-14 09:43:50', '5 Kg', 1),
(3, '2024-12-14 03:06:59', '2024-12-14 09:43:56', '10 Kg', 1),
(4, '2024-12-14 03:07:03', '2024-12-14 09:44:04', '15 Kg', 1),
(5, '2024-12-14 03:07:08', '2024-12-14 09:44:09', '20 Kg', 1),
(6, '2024-12-14 03:07:15', '2024-12-14 09:44:14', '50 Kg', 1),
(7, '2024-12-14 03:07:20', '2024-12-14 09:44:19', '100 Kg', 1),
(8, '2024-12-14 03:38:41', '2024-12-14 09:44:24', '25 Kg', 1),
(9, '2024-12-19 23:18:31', '2024-12-19 23:18:31', '75 Kg', 1),
(11, '2024-12-19 23:42:35', '2024-12-19 23:42:35', '80 Kg', 1),
(12, '2024-12-19 23:51:31', '2024-12-19 23:51:31', '120 Kg', 1),
(13, '2024-12-20 00:00:26', '2024-12-20 00:00:26', '90 Kg', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nomor_telepon` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `suppliers`
--

INSERT INTO `suppliers` (`id`, `supplier`, `user_id`, `created_at`, `updated_at`, `nomor_telepon`) VALUES
(1, 'UD. Bambo', 1, '2024-12-14 02:59:53', '2024-12-14 03:01:28', '-'),
(2, 'UD. ZLU', 1, '2024-12-14 03:00:08', '2024-12-14 03:01:22', '-'),
(3, 'UD. Hrv', 1, '2024-12-14 03:00:26', '2024-12-14 03:01:16', '-'),
(4, 'UD. Lotus', 1, '2024-12-14 03:01:03', '2024-12-14 03:01:03', '-'),
(5, 'UD. Mamamia', 1, '2024-12-14 03:01:40', '2024-12-14 03:01:40', '-'),
(6, 'UD. Bintang', 1, '2024-12-14 03:02:02', '2024-12-14 03:02:02', '-'),
(7, 'Cv. Top Fresh', 1, '2024-12-14 03:02:20', '2024-12-14 03:02:20', '-'),
(8, 'Cv. Mas Hijau', 1, '2024-12-14 03:02:35', '2024-12-14 03:02:35', '-'),
(9, 'Cv. SASP', 1, '2024-12-14 03:02:49', '2024-12-14 03:02:49', '-'),
(10, 'UD. Oke', 1, '2024-12-14 03:03:29', '2024-12-14 03:03:29', '-'),
(11, 'Mlm Kuning', 1, '2024-12-14 03:04:12', '2024-12-14 03:04:12', '-'),
(12, 'UD. Growes', 1, '2024-12-14 03:04:21', '2024-12-14 03:04:21', '-'),
(13, 'Cv. Sangkaya', 1, '2024-12-14 03:04:34', '2024-12-14 03:04:34', '-'),
(14, 'Cv. Bross', 1, '2024-12-14 03:05:04', '2024-12-14 03:05:04', '-'),
(15, 'UD. Bakri', 1, '2024-12-14 03:05:14', '2024-12-14 03:05:14', '-'),
(16, 'UD. Sultan', 1, '2024-12-14 03:05:25', '2024-12-14 03:05:25', '-'),
(19, 'UD ABC', 1, '2024-12-19 23:37:45', '2024-12-19 23:37:45', '-'),
(20, 'UD LALA', 1, '2024-12-19 23:43:40', '2024-12-19 23:43:40', '-'),
(21, 'UD JONS', 1, '2024-12-19 23:52:29', '2024-12-19 23:52:38', '-'),
(22, 'UD GOLO', 1, '2024-12-20 00:01:09', '2024-12-20 00:01:22', '-');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'superadmin@gmail.com', NULL, '$2y$10$IQ0/R.HYJsqRBp1rA5y.uOXAeiEEeUIVkbmZWLbyv5n5Qj6KxWCoW', 1, NULL, '2024-11-15 12:57:38', '2024-11-15 12:57:38'),
(2, 'Kepala Gudang', 'kepalagudang@gmail.com', NULL, '$2y$10$UwMw6hqVX4cRg.4fsLFG/.z/gXeWWYbQCOu0GXZ.sa52IRxJt3zmS', 2, NULL, '2024-11-15 12:57:38', '2024-12-14 01:08:18'),
(3, 'Admin Gudang', 'admin@gmail.com', NULL, '$2y$10$Lo9C./NVcP3Enkdfxr./U.lzrph9uNknfClVS4WntfvFddpgT84QK', 3, NULL, '2024-11-15 12:57:39', '2024-12-19 23:28:16');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject` (`subject_type`,`subject_id`),
  ADD KEY `causer` (`causer_type`,`causer_id`),
  ADD KEY `activity_log_log_name_index` (`log_name`);

--
-- Indeks untuk tabel `barangs`
--
ALTER TABLE `barangs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `barang_keluars`
--
ALTER TABLE `barang_keluars`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barang_keluars_kode_transaksi_unique` (`kode_transaksi`);

--
-- Indeks untuk tabel `barang_masuks`
--
ALTER TABLE `barang_masuks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barang_masuks_kode_transaksi_unique` (`kode_transaksi`);

--
-- Indeks untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jenis`
--
ALTER TABLE `jenis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `satuans`
--
ALTER TABLE `satuans`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=245;

--
-- AUTO_INCREMENT untuk tabel `barangs`
--
ALTER TABLE `barangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `barang_keluars`
--
ALTER TABLE `barang_keluars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `barang_masuks`
--
ALTER TABLE `barang_masuks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT untuk tabel `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jenis`
--
ALTER TABLE `jenis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `satuans`
--
ALTER TABLE `satuans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
