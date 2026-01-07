-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 07, 2026 at 11:40 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `petshop12`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `nama`, `email`, `created_at`) VALUES
(1, 'admin', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9', 'Administrator', 'admin@petshop.com', '2025-12-25 15:51:07');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `nama`, `no_hp`, `alamat`, `created_at`) VALUES
(2, 'imar1', '298282', 'jl apa aja', '2025-12-26 02:03:57'),
(6, 'budi', '082175688090', 'jl.mato merah', '2025-12-26 06:25:37'),
(8, 'satya', '082156789021', 'jalan apaaja', '2025-12-26 07:47:37'),
(9, 'ria', '09093023', 'aappadkpa', '2025-12-26 07:53:19'),
(11, 'rehan', '82178905010', 'jalan lebak jaya no5', '2025-12-26 17:48:39'),
(12, 'imam', '082156893410', 'jalan demang lebar daun', '2025-12-26 17:59:23'),
(13, 'reza ', '082154674589', 'jalan mangkunegara aja', '2025-12-26 18:07:31'),
(14, 'abdul', '0392358693456', 'lupa alamat', '2025-12-26 18:11:11'),
(15, 'zaqza', '082175803956', 'jalan demang lebar daun', '2025-12-27 02:54:53'),
(16, 'fimri', '04324546793', 'jl demang', '2025-12-30 14:16:56'),
(17, 'apis', '3238232382', 'jl demang', '2026-01-07 07:46:01'),
(18, 'abdul', '2882383283', 'jl demang', '2026-01-07 10:01:36');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama`, `harga`, `stok`) VALUES
(7, 'kalung anjing', 100000, 20),
(10, 'Kalung Kucing', 50000, 20),
(11, 'Makanan Kucing', 35000, 60),
(12, 'Tempat Tidur Kucing', 150000, 55),
(13, 'Shampo Kucing', 55000, 80),
(14, 'Mainan Bola Kucing', 20000, 100),
(15, 'Makanan Anjing', 40000, 70),
(16, 'Tempat Makan Anjing', 25000, 30),
(17, 'Sisir Anjing', 15000, 40);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `pelanggan_id` int(11) DEFAULT NULL,
  `produk_id` int(11) NOT NULL,
  `total` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','selesai','batal') DEFAULT 'selesai',
  `metode_pembayaran` varchar(30) DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `pelanggan_id`, `produk_id`, `total`, `created_at`, `status`, `metode_pembayaran`, `admin_id`, `keterangan`) VALUES
(7, 6, 7, 140000, '2025-12-26 06:41:50', 'selesai', NULL, NULL, NULL),
(8, 2, 7, 120000, '2025-12-26 07:01:27', 'selesai', NULL, NULL, NULL),
(10, 8, 7, 200000, '2025-12-26 07:48:02', 'selesai', NULL, NULL, NULL),
(12, 9, 7, 100000, '2025-12-09 17:00:00', 'selesai', NULL, NULL, NULL),
(14, 11, 14, 20000, '2025-12-26 17:00:00', 'selesai', 'Transfer', NULL, 'tidak ada'),
(15, 12, 17, 15000, '2025-12-26 17:00:00', 'selesai', 'Transfer', NULL, 'tidak ada'),
(16, 13, 12, 150000, '2025-12-26 17:00:00', 'selesai', 'Transfer', NULL, 'tidak ada'),
(17, 14, 17, 30000, '2025-12-26 18:11:36', 'pending', 'Transfer', NULL, ''),
(18, 15, 10, 50000, '2025-12-26 17:00:00', 'selesai', NULL, NULL, 'tidak ada'),
(20, 17, 16, 25000, '2026-01-06 17:00:00', 'selesai', NULL, NULL, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
