-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 16, 2025 at 12:59 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `manajemen_nilai1`
--

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int NOT NULL,
  `kelas` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `kelas`) VALUES
(1, 'XI RPL 1'),
(2, 'XI RPL 2'),
(3, 'XI RPL 3'),
(4, 'XI RPL 4');

-- --------------------------------------------------------

--
-- Table structure for table `mapel`
--

CREATE TABLE `mapel` (
  `id_mapel` int NOT NULL,
  `mapel` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mapel`
--

INSERT INTO `mapel` (`id_mapel`, `mapel`) VALUES
(11, 'Matematika'),
(12, 'Bahasa Indonesia'),
(13, 'Bahasa Inggris'),
(14, 'Fisika'),
(15, 'Kimia'),
(16, 'Biologi'),
(17, 'Ekonomi'),
(18, 'Sosiologi'),
(19, 'Sejarah'),
(20, 'PKN');

-- --------------------------------------------------------

--
-- Table structure for table `nilai`
--

CREATE TABLE `nilai` (
  `id_nilai` int NOT NULL,
  `id_siswa` int DEFAULT NULL,
  `id_mapel` int DEFAULT NULL,
  `nilai` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nilai`
--

INSERT INTO `nilai` (`id_nilai`, `id_siswa`, `id_mapel`, `nilai`) VALUES
(17, 4, 17, 70),
(18, 5, 18, 95),
(19, 6, 19, 82),
(21, 3, 13, 100),
(30, 24, 11, 76),
(31, 22, 11, 100),
(32, 23, 11, 100),
(33, 21, 18, 100),
(34, 22, 19, 90),
(35, 1, 18, 100),
(36, 25, 11, 10),
(39, 27, 11, 100),
(40, 24, 11, 100),
(41, 24, 15, 100),
(42, 1, 11, 80),
(43, 26, 13, 91),
(44, 26, 12, 79);

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int NOT NULL,
  `nama_siswa` varchar(80) COLLATE utf8mb4_general_ci NOT NULL,
  `kelas` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nama_siswa`, `kelas`, `alamat`) VALUES
(1, 'Andi', 'XI RPL 2', 'Jl. Merdeka No.1'),
(2, 'Budi', 'XI RPL 2', 'Jl. Mawar No.2'),
(3, 'Citra', 'XI RPL 2', 'Jl. Melati No.3'),
(4, 'Dewi', 'XI RPL 2', 'Jl. Kenanga No.4'),
(5, 'Eka', 'XI RPL 2', 'Jl. Anggrek No.5'),
(6, 'Fajar', 'XI RPL 2', 'Jl. Dahlia No.6'),
(7, 'Gina', 'XI RPL 2', 'Jl. Sakura No.7'),
(8, 'Hendra', 'XI RPL 2', 'Jl. Flamboyan No.8'),
(9, 'Intan', 'XI RPL 2', 'Jl. Melur No.9'),
(10, 'Joko', 'XI RPL 2', 'Jl. Teratai No.10'),
(21, 'Nova Maulana', 'XI RPL 2', 'gadobangkong'),
(22, 'Hilman Nur Maulana', 'XI RPL 2', 'Batujajar'),
(23, 'Zahra Alia Fadila', 'XI RPL 2', 'cikalong'),
(24, 'M Resky Aditya', 'X PPLG 2', 'bbc\r\n'),
(25, 'razaqa', 'X PPLG 2', 'kamarung'),
(26, 'alfian', 'X PPLG 2', 'permata'),
(27, 'saeropi', 'X PPLG 2', 'gado');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `username` varchar(46) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','siswa','','') COLLATE utf8mb4_general_ci NOT NULL,
  `id_siswa` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `role`, `id_siswa`) VALUES
(61, 'admin1', '12345', 'admin', NULL),
(62, 'admin2', '12345', 'admin', NULL),
(63, 'andi', '12345', 'siswa', 1),
(64, 'budi', '12345', 'siswa', 2),
(65, 'citra', '12345', 'siswa', 3),
(66, 'dewi', '12345', 'siswa', 4),
(67, 'eka', '12345', 'siswa', 5),
(68, 'fajar', '12345', 'siswa', 6),
(69, 'gina', '12345', 'siswa', 7),
(70, 'hendra', '12345', 'siswa', 8),
(71, 'intan', '12345', 'siswa', 9),
(72, 'joko', '12345', 'siswa', 10),
(73, 'nova', '12345', 'siswa', 21),
(74, 'resky2', '12345', 'siswa', 24),
(76, 'pakgugun', '12345', 'admin', NULL),
(77, 'admin10', '12345', 'admin', NULL),
(78, 'rzq', '123', 'siswa', 25),
(79, 'fian salto', '12345', 'siswa', 26),
(80, 'saeopi', '12345', 'siswa', 27);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `mapel`
--
ALTER TABLE `mapel`
  ADD PRIMARY KEY (`id_mapel`);

--
-- Indexes for table `nilai`
--
ALTER TABLE `nilai`
  ADD PRIMARY KEY (`id_nilai`),
  ADD KEY `id_siswa` (`id_siswa`),
  ADD KEY `id_mapel` (`id_mapel`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `id_siswa` (`id_siswa`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id_mapel` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `nilai`
--
ALTER TABLE `nilai`
  MODIFY `id_nilai` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `nilai`
--
ALTER TABLE `nilai`
  ADD CONSTRAINT `nilai_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `nilai_ibfk_2` FOREIGN KEY (`id_mapel`) REFERENCES `mapel` (`id_mapel`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
