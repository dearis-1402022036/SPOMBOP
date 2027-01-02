-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 02, 2027 at 12:29 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kinclong`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_22_070106_create_pelanggan_table', 1),
(5, '2026_12_22_070116_create_paket_layanan_table', 1),
(6, '2026_12_22_070137_create_transaksi_cuci_table', 1),
(7, '2026_12_22_074938_update_tables_for_roles_and_booking', 2),
(8, '2026_12_22_174735_rapikan_kolom_transaksi_cuci_table', 3),
(9, '2027_01_01_083405_add_payment_and_voucher_columns_to_transaksi_cuci_table', 4),
(10, '2027_01_01_091244_add_tipe_kendaraan_to_pelanggan_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `paket_layanan`
--

CREATE TABLE `paket_layanan` (
  `id_paket` bigint(20) UNSIGNED NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `harga_motor` int(11) NOT NULL,
  `harga_mobil` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `paket_layanan`
--

INSERT INTO `paket_layanan` (`id_paket`, `nama_paket`, `harga_motor`, `harga_mobil`, `created_at`, `updated_at`) VALUES
(1, 'Cuci Steam Biasa', 15000, 35000, '2026-12-22 01:06:30', '2026-12-22 01:06:30'),
(2, 'Cuci Salju (Snow Wash)', 20000, 50000, '2026-12-22 01:06:30', '2026-12-22 01:06:30'),
(3, 'Cuci Komplit + Wax', 30000, 75000, '2026-12-22 01:06:30', '2026-12-22 01:06:30'),
(4, 'Perawatan Mesin', 50000, 100000, '2027-01-01 15:04:09', '2027-01-01 15:04:09');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `no_plat` varchar(15) NOT NULL,
  `jenis_kendaraan` enum('Motor','Mobil') NOT NULL,
  `tipe_kendaraan` varchar(100) DEFAULT NULL,
  `jumlah_voucher` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `user_id`, `nama_pelanggan`, `no_hp`, `no_plat`, `jenis_kendaraan`, `tipe_kendaraan`, `jumlah_voucher`, `created_at`, `updated_at`) VALUES
(1, 2, 'Khabid Purnomo', '084277881902', 'B 1842 KZT', 'Mobil', NULL, 1, '2026-12-22 01:24:08', '2027-01-01 02:37:09'),
(2, 3, 'Dofa', '084277887865', 'D 1342 ABC', 'Motor', NULL, 1, '2026-12-22 11:13:11', '2026-12-28 06:25:20'),
(3, 4, 'Dearis Mahendra', '083112275293', 'E 2027 PRB', 'Mobil', 'Toyota Avanza', 6, '2027-01-01 02:34:11', '2027-01-01 03:01:46');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('PBtxswij1nm0yFZxLqq5HegbsFJFLBeOssbnaIWl', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJsckl4dGtFTjJhTjRpZ2xHZ1pFWDVRQmx2alEwU2xSWUdiTGRrblIxIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9wYWtldCIsInJvdXRlIjoiYWRtaW4ucGFrZXQifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiNDk1MzQxY2I0M2ZmNzY3NzMxZjY3NDFhNjFhNTk0MGYwNDQ5NGE0MzA4ZjcyODdlYTM5NWM4MDE3ODYxNTA2NiJ9', 1798815863);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_cuci`
--

CREATE TABLE `transaksi_cuci` (
  `id_transaksi` bigint(20) UNSIGNED NOT NULL,
  `no_transaksi` varchar(20) DEFAULT NULL,
  `id_pelanggan` bigint(20) UNSIGNED NOT NULL,
  `id_paket` bigint(20) UNSIGNED NOT NULL,
  `no_antrean` int(10) UNSIGNED DEFAULT NULL,
  `harga_satuan` int(11) NOT NULL,
  `klaim_voucher` tinyint(1) NOT NULL DEFAULT 0,
  `voucher_perubahan` smallint(6) NOT NULL DEFAULT 0,
  `sisa_voucher` int(10) UNSIGNED DEFAULT NULL,
  `total_bayar` int(11) NOT NULL,
  `metode_pembayaran` enum('tunai','transfer','qris','voucher') NOT NULL DEFAULT 'tunai',
  `uang_diterima` int(10) UNSIGNED DEFAULT NULL,
  `kembalian` int(10) UNSIGNED DEFAULT NULL,
  `status_pengerjaan` enum('menunggu','dicuci','selesai') NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi_cuci`
--

INSERT INTO `transaksi_cuci` (`id_transaksi`, `no_transaksi`, `id_pelanggan`, `id_paket`, `no_antrean`, `harga_satuan`, `klaim_voucher`, `voucher_perubahan`, `sisa_voucher`, `total_bayar`, `metode_pembayaran`, `uang_diterima`, `kembalian`, `status_pengerjaan`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, 1, NULL, 15000, 0, 1, 1, 15000, 'tunai', NULL, NULL, 'selesai', '2026-12-22 17:38:56', '2027-01-01 09:37:09'),
(2, NULL, 2, 1, NULL, 15000, 0, 0, NULL, 15000, 'tunai', NULL, NULL, 'selesai', '2026-12-22 18:13:50', '2026-12-28 13:25:20'),
(3, 'K-0003', 3, 3, NULL, 75000, 0, 1, 1, 75000, 'tunai', 100000, 25000, 'selesai', '2027-01-01 09:35:35', '2027-01-01 09:36:27'),
(4, 'K-0004', 3, 2, NULL, 50000, 0, 1, 2, 50000, 'transfer', NULL, NULL, 'selesai', '2027-01-01 09:38:09', '2027-01-01 09:45:35'),
(5, 'K-0005', 3, 3, NULL, 75000, 0, 1, 3, 75000, 'qris', NULL, NULL, 'selesai', '2027-01-01 09:46:05', '2027-01-01 09:46:33'),
(6, 'K-0006', 3, 1, NULL, 35000, 0, 1, 4, 35000, 'tunai', 50000, 15000, 'selesai', '2027-01-01 09:47:01', '2027-01-01 09:47:14'),
(7, 'K-0007', 3, 1, NULL, 35000, 0, 1, 5, 35000, 'tunai', 100000, 65000, 'selesai', '2027-01-01 09:47:30', '2027-01-01 09:47:44'),
(8, 'K-0008', 3, 3, NULL, 75000, 0, 1, 6, 75000, 'tunai', 100000, 25000, 'selesai', '2027-01-01 10:01:31', '2027-01-01 10:01:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Petugas Kinclong', 'admin@kinclong.id', 'admin', NULL, '$2y$12$.WylQTKOa1WzHaXSb8z3Ju4g4bWq9Vm7xulvTrf8YxY5nbeQITcdK', NULL, '2026-12-22 00:27:52', '2026-12-22 09:09:37'),
(2, 'Khabid Purnomo', 'khabidpurnomo@gmail.com', 'user', NULL, '$2y$12$BxtyUjfclTGV7jQuE/FBHemfzNlb7zxMoExnyc22oLiy44ddnmP1S', NULL, '2026-12-22 01:21:04', '2026-12-22 01:21:04'),
(3, 'Dofa', 'dofayuliano@gmail.com', 'user', NULL, '$2y$12$itn9qrWAt82zf1Ryl6ksi.bKvAVySw8/NstHdm7jNtN3TFQCSGEzO', NULL, '2026-12-22 11:12:12', '2026-12-22 11:12:12'),
(4, 'Dearis Mahendra', 'dearismahendra@gmail.com', 'user', NULL, '$2y$12$4ffvvKDH4qkQnwGmTnXk6uworZQe5fA3BR4my7NKSbKVKEyz27Y/.', NULL, '2027-01-01 02:09:16', '2027-01-01 02:09:16');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paket_layanan`
--
ALTER TABLE `paket_layanan`
  ADD PRIMARY KEY (`id_paket`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `pelanggan_user_id_unique` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `transaksi_cuci`
--
ALTER TABLE `transaksi_cuci`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD UNIQUE KEY `transaksi_cuci_no_transaksi_unique` (`no_transaksi`),
  ADD KEY `transaksi_cuci_id_pelanggan_foreign` (`id_pelanggan`),
  ADD KEY `transaksi_cuci_id_paket_foreign` (`id_paket`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `paket_layanan`
--
ALTER TABLE `paket_layanan`
  MODIFY `id_paket` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `transaksi_cuci`
--
ALTER TABLE `transaksi_cuci`
  MODIFY `id_transaksi` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD CONSTRAINT `pelanggan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transaksi_cuci`
--
ALTER TABLE `transaksi_cuci`
  ADD CONSTRAINT `transaksi_cuci_id_paket_foreign` FOREIGN KEY (`id_paket`) REFERENCES `paket_layanan` (`id_paket`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_cuci_id_pelanggan_foreign` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
