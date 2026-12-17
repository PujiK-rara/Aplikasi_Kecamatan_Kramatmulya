-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2026 at 12:32 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kecamatan_kramatmulya`
--

-- --------------------------------------------------------

--
-- Table structure for table `disposisisurat`
--

CREATE TABLE `disposisisurat` (
  `id_disposisi` varchar(4) NOT NULL,
  `id_surat_masuk` varchar(12) NOT NULL,
  `tanggal_disposisi` date NOT NULL,
  `tujuan_disposisi` varchar(100) NOT NULL,
  `isi_disposisi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kelolasurat`
--

CREATE TABLE `kelolasurat` (
  `id_surat` varchar(12) NOT NULL,
  `jenis_surat` varchar(30) NOT NULL,
  `tanggal_surat` date NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelolasurat`
--

INSERT INTO `kelolasurat` (`id_surat`, `jenis_surat`, `tanggal_surat`, `keterangan`) VALUES
('001', 'masuk', '2026-12-08', 'Diselesaikan');

-- --------------------------------------------------------

--
-- Table structure for table `suratkeluar`
--

CREATE TABLE `suratkeluar` (
  `id_surat_keluar` varchar(12) NOT NULL,
  `nomor_surat` varchar(25) NOT NULL,
  `tanggal_surat` date NOT NULL,
  `tanggal_dikirim` date NOT NULL,
  `perihal` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suratkeluar`
--

INSERT INTO `suratkeluar` (`id_surat_keluar`, `nomor_surat`, `tanggal_surat`, `tanggal_dikirim`, `perihal`) VALUES
('001', '33446', '2026-10-13', '2026-10-14', 'Rekomendasi pencairan APBDes Ke Bojong tahun 2026'),
('002', '89066', '2026-09-03', '2026-09-05', 'Rekomendasi pencairan APBDes Ke Widarasari tahun 2026');

-- --------------------------------------------------------

--
-- Table structure for table `suratmasuk`
--

CREATE TABLE `suratmasuk` (
  `id_surat_masuk` varchar(12) NOT NULL,
  `nomor_surat` varchar(25) NOT NULL,
  `tanggal_surat` date NOT NULL,
  `tanggal_diterima` date NOT NULL,
  `perihal` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suratmasuk`
--

INSERT INTO `suratmasuk` (`id_surat_masuk`, `nomor_surat`, `tanggal_surat`, `tanggal_diterima`, `perihal`) VALUES
('001', '44444', '2026-11-01', '2026-11-02', 'Undangan Rapat Di DPRD'),
('002', '33333', '2026-12-09', '2026-12-09', 'Acara Pasar Malam di kecamatan kramatmulya');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` varchar(12) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama`, `username`, `password`, `role`) VALUES
('001', 'staf', 'staf123', '$2y$10$ta1w7PG.1uBKzLujmAmE9OD3ApRJ4U2iZ.fKByojW0M0sMgqPmW5S', 'staf umum'),
('002', 'kasubag', 'kasubag123', '$2y$10$aYfulHBMwkI5mSPLas1Kk.Tre2CSmqC8Fa7Wjejuyz9d6AcCSBZLy', 'kasubag');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `disposisisurat`
--
ALTER TABLE `disposisisurat`
  ADD PRIMARY KEY (`id_disposisi`),
  ADD UNIQUE KEY `id_surat_masuk` (`id_surat_masuk`);

--
-- Indexes for table `kelolasurat`
--
ALTER TABLE `kelolasurat`
  ADD PRIMARY KEY (`id_surat`);

--
-- Indexes for table `suratkeluar`
--
ALTER TABLE `suratkeluar`
  ADD PRIMARY KEY (`id_surat_keluar`);

--
-- Indexes for table `suratmasuk`
--
ALTER TABLE `suratmasuk`
  ADD PRIMARY KEY (`id_surat_masuk`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
