-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 02, 2026 at 11:00 AM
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
-- Database: `db_campusmerch`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_detail` int(11) NOT NULL,
  `id_pesanan` int(11) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_saat_pesan` decimal(10,2) DEFAULT NULL,
  `custom_nama` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id_detail`, `id_pesanan`, `id_produk`, `jumlah`, `harga_saat_pesan`, `custom_nama`) VALUES
(1, 1, 1, 1, 150000.00, NULL),
(2, 2, 1, 1, 150000.00, NULL),
(3, 3, 1, 1, 150000.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Apparel', 'Pakaian kampus seperti hoodie, kaos, jaket'),
(2, 'Alat Tulis', 'Notebook, lanyard, pena, totebag'),
(3, 'Wadah Minum', 'Tumbler, mug, botol minum'),
(4, 'Aksesori', 'Gantungan kunci, stiker, pin'),
(5, 'Paket Wisuda', 'Paket hadiah & graduation gift');

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id_notif` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `pesan` varchar(255) DEFAULT NULL,
  `status_notif` enum('belum','sudah') DEFAULT 'belum',
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`id_notif`, `id_user`, `pesan`, `status_notif`, `tanggal`) VALUES
(1, 3, 'Pesanan #2: diproses', 'sudah', '2026-06-01 20:33:41');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `tanggal_pesanan` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_harga` decimal(10,2) DEFAULT NULL,
  `status` enum('menunggu','diproses','dikirim','selesai','dibatalkan') DEFAULT 'menunggu',
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `id_user`, `tanggal_pesanan`, `total_harga`, `status`, `catatan`) VALUES
(1, 3, '2026-05-30 14:02:57', 150000.00, 'menunggu', ''),
(2, 3, '2026-06-01 20:13:26', 150000.00, 'diproses', 'cepat diantar bos'),
(3, 3, '2026-06-01 20:13:50', 150000.00, 'menunggu', ''),
(4, 3, '2026-06-01 20:14:07', 0.00, 'menunggu', ''),
(5, 3, '2026-06-01 20:14:43', 0.00, 'menunggu', '');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `harga` decimal(10,2) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `id_kategori`, `harga`, `stok`, `deskripsi`, `gambar`, `status`) VALUES
(1, 'Hoodie Campus Navy', 1, 100000.00, 47, 'Hoodie nyaman warna navy', 'Apparel-Hoodie-Navy.jpg', 'aktif'),
(2, 'Hoodie Campus Grey', 1, 100000.00, 45, 'Hoodie warna grey', 'Apparel-Hoodie-Grey.jpg', 'aktif'),
(3, 'Kaos Campus Logo', 1, 50000.00, 100, 'Kaos katun logo kampus', 'Apparel-Kaos-Logo.jpg', 'aktif'),
(4, 'Kaos Anime Campus', 1, 60000.00, 80, 'Kaos desain estetik', 'Apparel-Kaos-Anime.jpg', 'aktif'),
(5, 'Jaket Bomber Campus', 1, 120000.00, 30, 'Jaket bomber modern', 'Apparel-Jaket-Bomber.jpg', 'aktif'),
(6, 'Polo Shirt Campus', 1, 90000.00, 40, 'Polo shirt premium', 'Apparel-Polo-Shirt.jpg', 'aktif'),
(7, 'Notebook Hard Cover', 2, 20000.00, 150, 'Buku catatan hardcover', 'AT-Notebook.jpg', 'aktif'),
(8, 'Binder A4 Custom', 2, 20000.00, 100, 'Binder A4 kuat', 'AT-Binder.jpg', 'aktif'),
(9, 'Lanyard KTM Premium', 2, 15000.00, 200, 'Lanyard best seller', 'AT-Lanyard.jpg', 'aktif'),
(10, 'Pena Premium Set', 2, 20000.00, 80, 'Set pena berkualitas', 'AT-Pena-Set.jpg', 'aktif'),
(11, 'Totebag Kanvas', 2, 45000.00, 120, 'Tas kanvas kuat', 'AT-Totebag.jpg', 'aktif'),
(12, 'Pouch Laptop', 2, 55000.00, 60, 'Pelindung laptop', 'AT-Pouch.jpg', 'aktif'),
(13, 'Tumbler Stainless 500ml', 3, 65000.00, 90, 'Tumbler hot/cold', 'WM-Tumbler-500ml.jpg', 'aktif'),
(14, 'Tumbler Stainless 750ml', 3, 100000.00, 70, 'Tumbler besar', 'WM-Tumbler-750ml.jpg', 'aktif'),
(15, 'Mug Keramik Campus', 3, 25000.00, 80, 'Mug keramik logo', 'WM-Mug.jpg', 'aktif'),
(16, 'Botol Minum BPA Free', 3, 35000.00, 110, 'Botol ringan', 'WM-Botol.jpg', 'aktif'),
(17, 'Gantungan Kunci Akrilik', 4, 10000.00, 300, 'Gantungan kunci', 'Aksesori-Gantungan-Akrilik.jpg', 'aktif'),
(18, 'Gantungan Kunci Logam', 4, 20000.00, 150, 'Gantungan logam', 'Aksesori-Gantungan-Logam.jpg', 'aktif'),
(19, 'Stiker Pack Vinyl', 4, 10000.00, 500, 'Stiker vinyl', 'Aksesori-Stiker.jpg', 'aktif'),
(20, 'Pin Campus', 4, 8000.00, 250, 'Pin tas/jaket', 'Aksesori-Pin.jpg', 'aktif'),
(21, 'Boneka Wisuda', 5, 120000.00, 50, 'Boneka toga', 'Wisuda-Boneka.jpg', 'aktif'),
(22, 'Buket Wisuda + Pin', 5, 750000.00, 40, 'Buket wisuda', 'Wisuda-Buket.jpg', 'aktif'),
(23, 'Paket Maba Bundling', 5, 150000.00, 100, 'Paket welcome', 'Wisuda-Maba.jpg', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `role` enum('admin','mahasiswa') DEFAULT 'mahasiswa',
  `tanggal_daftar` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama_lengkap`, `email`, `password`, `no_hp`, `role`, `tanggal_daftar`) VALUES
(3, 'jeqish', 'jeqish123@gmail.com', '$2y$10$sXh4CjBQmO8BrwAjWn/7X./LFiTkzNQkXZI9z18jOcCdhUvAE6cdK', '0895428347285', 'mahasiswa', '2026-05-30 13:35:59'),
(4, 'admin', 'admin123@gmail.com', '$2y$10$/I8D9jS4oqb1ADVn6FnSh.V.Tfqj9sCPI4fNK9Z1claNYSV3RXXou', '08765432111', 'admin', '2026-05-30 13:45:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id_notif`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id_notif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`),
  ADD CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Constraints for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Constraints for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
