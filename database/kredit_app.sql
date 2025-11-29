-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Nov 2025 pada 16.04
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
-- Database: `kredit_app`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `assessments`
--

CREATE TABLE `assessments` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `loan_amount` decimal(14,2) NOT NULL,
  `loan_tenor` int(11) NOT NULL,
  `purpose` varchar(255) DEFAULT NULL,
  `score` int(11) DEFAULT 0,
  `decision` varchar(50) DEFAULT 'Pending',
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `assessments`
--

INSERT INTO `assessments` (`id`, `customer_id`, `loan_amount`, `loan_tenor`, `purpose`, `score`, `decision`, `note`, `created_at`) VALUES
(1, 12, 4000000.00, 12, 'biaya usaha', 80, 'Layak', 'harus dibayar tepat waktu ya', '2025-11-27 13:40:13'),
(2, 1, 15000000.00, 12, 'Modal usaha kecil', 75, 'Layak', 'Penghasilan stabil dan riwayat bagus', '2025-11-27 13:55:47'),
(3, 2, 8000000.00, 10, 'Renovasi rumah', 65, 'Dipertimbangkan', 'Pendapatan cukup, tenor pendek', '2025-11-27 13:55:47'),
(4, 3, 12000000.00, 18, 'Biaya pendidikan', 82, 'Layak', 'Pendapatan tinggi, risiko rendah', '2025-11-27 13:55:47'),
(5, 4, 25000000.00, 24, 'Pembelian kendaraan', 55, 'Dipertimbangkan', 'Jumlah pinjaman cukup besar', '2025-11-27 13:55:47'),
(6, 5, 10000000.00, 12, 'Modal toko', 48, 'Tidak Layak', 'Pendapatan kurang stabil', '2025-11-27 13:55:47'),
(7, 6, 6000000.00, 6, 'Biaya kesehatan', 60, 'Dipertimbangkan', 'Kemampuan bayar masih cukup', '2025-11-27 13:55:47'),
(8, 7, 15000000.00, 20, 'Usaha sampingan', 50, 'Dipertimbangkan', 'Score borderline, butuh evaluasi tambahan', '2025-11-27 13:55:47'),
(9, 8, 20000000.00, 24, 'Pengembangan usaha', 22, 'Tidak Layak', 'Riwayat keuangan baik', '2025-11-27 13:55:47'),
(10, 9, 9000000.00, 8, 'Biaya menikah', 45, 'Tidak Layak', 'Pendapatan tidak mendukung tenor', '2025-11-27 13:55:47'),
(11, 10, 18000000.00, 18, 'Kontrak usaha kecil', 88, 'Layak', 'Risiko rendah dan pendapatan kuat', '2025-11-27 13:55:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `nik` varchar(50) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `income` decimal(12,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `customers`
--

INSERT INTO `customers` (`id`, `full_name`, `nik`, `phone`, `address`, `income`, `created_at`) VALUES
(1, 'HERI FIRMAN WAHYU HIDAYAT', '3275011201993323', '08780347199', 'BEKASI BARAT', 7000000.00, '2025-11-27 13:23:13'),
(2, 'MICHAEL ANDREA AQUINO', '3275011201998763', '087927739190', 'Serang Baru Cibarusah', 5000000.00, '2025-11-27 13:28:27'),
(3, 'Budi Santoso', '3275011201990001', '081234567890', 'Jakarta Barat', 5500000.00, '2025-11-27 13:55:11'),
(4, 'Siti Aminah', '3201022403880002', '082233445566', 'Bandung Timur', 4500000.00, '2025-11-27 13:55:11'),
(5, 'Andi Wijaya', '3303020101800003', '085712345678', 'Semarang', 6200000.00, '2025-11-27 13:55:11'),
(6, 'Putri Kusuma', '3578012101950004', '081399887766', 'Surabaya', 7500000.00, '2025-11-27 13:55:11'),
(7, 'Rizky Ramadhan', '3174010902990005', '083812345987', 'Bekasi', 5000000.00, '2025-11-27 13:55:11'),
(8, 'Dewi Lestari', '3211041509970006', '089601234123', 'Bogor', 4000000.00, '2025-11-27 13:55:11'),
(9, 'Ahmad Fauzan', '3374042408910007', '082311009988', 'Solo', 5200000.00, '2025-11-27 13:55:11'),
(10, 'Nadia Chairunnisa', '3475090801010008', '081277661144', 'Yogyakarta', 6800000.00, '2025-11-27 13:55:11'),
(11, 'Dani Firmansyah', '3674031710920009', '085211556677', 'Tangerang', 4800000.00, '2025-11-27 13:55:11'),
(12, 'Melati Ayu', '3604022106970010', '081365443322', 'Cilegon', 7100000.00, '2025-11-27 13:55:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`) VALUES
(1, 'admin', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9', 'Administrator');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `assessments`
--
ALTER TABLE `assessments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indeks untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `assessments`
--
ALTER TABLE `assessments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `assessments`
--
ALTER TABLE `assessments`
  ADD CONSTRAINT `assessments_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
