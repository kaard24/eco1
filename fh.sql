-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 26, 2025 at 06:54 AM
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
-- Database: `fh`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang08`
--

CREATE TABLE `barang08` (
  `id_barang` int(11) NOT NULL,
  `gambar_barang` varchar(255) DEFAULT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `harga_barang` int(99) NOT NULL,
  `stok_barang` int(11) NOT NULL,
  `deskripsi_barang` text DEFAULT NULL,
  `bahan_barang` varchar(100) NOT NULL,
  `ukuran_barang` varchar(100) NOT NULL,
  `kategori_barang` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang08`
--

INSERT INTO `barang08` (`id_barang`, `gambar_barang`, `nama_barang`, `harga_barang`, `stok_barang`, `deskripsi_barang`, `bahan_barang`, `ukuran_barang`, `kategori_barang`) VALUES
(6, 'jeans_6916d44ab950a.jpg', 'Celana Jeans Stretch 1', 150000, 96, 'Celana jeans adalah pakaian yang terbuat dari bahan denim, yang awalnya digunakan sebagai pakaian kerja. Jeans memiliki potongan yang nyaman dan fleksibel, serta tahan lama. Terdapat berbagai jenis jeans, seperti skinny jeans, straight jeans, bootcut jeans, dan flare jeans, yang dapat dipadukan dengan berbagai atasan untuk menciptakan gaya yang berbeda. Jeans juga tersedia dalam berbagai warna dan finishing, memberikan fleksibilitas dalam kombinasi fashion. ', 'Jeans Stretch', '28-34', 'Jeans Pria'),
(8, 'jeans_6916d44ab950a.jpg', 'Celana Jeans Stretch 2', 150000, 99, 'Celana jeans adalah pakaian yang terbuat dari bahan denim, yang awalnya digunakan sebagai pakaian kerja. Jeans memiliki potongan yang nyaman dan fleksibel, serta tahan lama. Terdapat berbagai jenis jeans, seperti skinny jeans, straight jeans, bootcut jeans, dan flare jeans, yang dapat dipadukan dengan berbagai atasan untuk menciptakan gaya yang berbeda. Jeans juga tersedia dalam berbagai warna dan finishing, memberikan fleksibilitas dalam kombinasi fashion. ', 'Premium Denim', 'XL', 'Casual'),
(12, 'jeans_694e21a709ab5_1766728103.jpg', 'Celana Jeans Stretch 0', 150001, 1, 'ds', 'Premium Denim', 'M', 'T-Shirt');

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi08`
--

CREATE TABLE `detail_transaksi08` (
  `id_detail` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_transaksi08`
--

INSERT INTO `detail_transaksi08` (`id_detail`, `id_transaksi`, `id_barang`, `jumlah`, `harga_satuan`, `subtotal`) VALUES
(1, 1, 8, 1, 150000.00, 150000.00),
(2, 2, 6, 1, 150000.00, 150000.00),
(7, 7, 6, 1, 150000.00, 150000.00),
(8, 8, 6, 1, 150000.00, 150000.00);

-- --------------------------------------------------------

--
-- Table structure for table `keranjang08`
--

CREATE TABLE `keranjang08` (
  `id_keranjang` int(11) NOT NULL,
  `id_login` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `tanggal_tambah` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keranjang08`
--

INSERT INTO `keranjang08` (`id_keranjang`, `id_login`, `id_barang`, `jumlah`, `subtotal`, `tanggal_tambah`) VALUES
(9, 6, 6, 1, 150000.00, '2025-12-26 05:08:56'),
(10, 6, 12, 1, 150001.00, '2025-12-26 05:53:05');

-- --------------------------------------------------------

--
-- Table structure for table `login08`
--

CREATE TABLE `login08` (
  `id_login` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `hobi` varchar(100) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `email` varchar(50) NOT NULL,
  `pekerjaan` varchar(50) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `level` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login08`
--

INSERT INTO `login08` (`id_login`, `username`, `password`, `jenis_kelamin`, `hobi`, `no_hp`, `email`, `pekerjaan`, `alamat`, `level`) VALUES
(4, 'rahmat1', '5445b8826cce14187a2286dcd09f821d', 'L', 'syle', '081286177348', 'rahmat23@gmail.com', 'karyawan swasta', 'jln.tanah kusir 2', 'user'),
(5, 'admin', '0192023a7bbd73250516f069df18b500', 'L', 'admin', '0999998767', 'admin22@gmail.com', 'admin', 'jl.admin', 'admin'),
(6, 'ra', '25d55ad283aa400af464c76d713c07ad', 'L', 'admin', '0999998768', 'admin2@gmail.com', 'admin', 'gred', 'user'),
(7, 'fsh', '670b14728ad9902aecba32e22fa4f6bd', 'L', 'membaca', '08123456789', 'in@gmail.com', 'admin', 'zj', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi08`
--

CREATE TABLE `transaksi08` (
  `id_transaksi` int(11) NOT NULL,
  `id_login` int(11) NOT NULL,
  `tanggal_transaksi` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_harga` decimal(10,2) NOT NULL,
  `metode_pembayaran` enum('Cash','Transfer Bank','E-Wallet','COD') NOT NULL DEFAULT 'Cash',
  `nama_penerima` varchar(100) NOT NULL,
  `alamat_pengiriman` text NOT NULL,
  `no_hp_penerima` varchar(15) NOT NULL,
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi08`
--

INSERT INTO `transaksi08` (`id_transaksi`, `id_login`, `tanggal_transaksi`, `total_harga`, `metode_pembayaran`, `nama_penerima`, `alamat_pengiriman`, `no_hp_penerima`, `catatan`) VALUES
(1, 6, '2025-12-16 11:08:04', 150000.00, 'Cash', 'ra', 'gred', '0999998768', ''),
(2, 6, '2025-12-16 11:36:00', 150000.00, 'Cash', 'ra', 'gred', '0999998768', 'tai'),
(7, 6, '2025-12-16 11:59:26', 150000.00, 'Cash', 'ra', 'gred', '0999998768', ''),
(8, 6, '2025-12-26 05:14:20', 150000.00, 'Transfer Bank', 'ra', 'gred', '0999998768', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang08`
--
ALTER TABLE `barang08`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `detail_transaksi08`
--
ALTER TABLE `detail_transaksi08`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_transaksi` (`id_transaksi`),
  ADD KEY `detail_transaksi08_ibfk_2` (`id_barang`);

--
-- Indexes for table `keranjang08`
--
ALTER TABLE `keranjang08`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD KEY `fk_keranjang_login` (`id_login`),
  ADD KEY `fk_keranjang_barang` (`id_barang`);

--
-- Indexes for table `login08`
--
ALTER TABLE `login08`
  ADD PRIMARY KEY (`id_login`);

--
-- Indexes for table `transaksi08`
--
ALTER TABLE `transaksi08`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_login` (`id_login`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang08`
--
ALTER TABLE `barang08`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `detail_transaksi08`
--
ALTER TABLE `detail_transaksi08`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `keranjang08`
--
ALTER TABLE `keranjang08`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `login08`
--
ALTER TABLE `login08`
  MODIFY `id_login` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `transaksi08`
--
ALTER TABLE `transaksi08`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_transaksi08`
--
ALTER TABLE `detail_transaksi08`
  ADD CONSTRAINT `detail_transaksi08_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi08` (`id_transaksi`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_transaksi08_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `barang08` (`id_barang`) ON DELETE CASCADE;

--
-- Constraints for table `keranjang08`
--
ALTER TABLE `keranjang08`
  ADD CONSTRAINT `fk_keranjang_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang08` (`id_barang`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_keranjang_login` FOREIGN KEY (`id_login`) REFERENCES `login08` (`id_login`) ON DELETE CASCADE;

--
-- Constraints for table `transaksi08`
--
ALTER TABLE `transaksi08`
  ADD CONSTRAINT `transaksi08_ibfk_1` FOREIGN KEY (`id_login`) REFERENCES `login08` (`id_login`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
