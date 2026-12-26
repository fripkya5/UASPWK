-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 21, 2026 at 09:02 AM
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
-- Database: `db_smk1suwawa`
--

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `id_jadwal` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `id_tugas` int(11) NOT NULL,
  `bertugas` enum('Belum','Ya','Tidak') NOT NULL DEFAULT 'Belum'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id_jadwal`, `id_siswa`, `hari`, `id_tugas`, `bertugas`) VALUES
(67, 63, 'Senin', 4, 'Belum'),
(68, 61, 'Senin', 2, 'Ya'),
(69, 62, 'Senin', 1, 'Belum'),
(70, 60, 'Senin', 1, 'Ya'),
(71, 58, 'Senin', 2, 'Ya'),
(73, 64, 'Senin', 4, 'Belum'),
(74, 66, 'Senin', 1, 'Belum'),
(75, 65, 'Senin', 3, 'Belum'),
(77, 67, 'Senin', 3, 'Ya'),
(78, 68, 'Selasa', 1, 'Belum'),
(79, 70, 'Selasa', 4, 'Belum'),
(80, 71, 'Selasa', 1, 'Belum'),
(81, 78, 'Selasa', 5, 'Belum'),
(82, 72, 'Selasa', 1, 'Belum'),
(83, 73, 'Selasa', 4, 'Belum'),
(84, 76, 'Selasa', 1, 'Belum'),
(85, 75, 'Selasa', 3, 'Belum'),
(86, 74, 'Selasa', 1, 'Belum');

-- --------------------------------------------------------

--
-- Table structure for table `jurusan`
--

CREATE TABLE `jurusan` (
  `id_jurusan` int(11) NOT NULL,
  `kode_jurusan` varchar(20) NOT NULL,
  `nama_jurusan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jurusan`
--

INSERT INTO `jurusan` (`id_jurusan`, `kode_jurusan`, `nama_jurusan`) VALUES
(1, 'A1', 'MPLB'),
(2, 'A2', 'RPL'),
(3, 'A3', 'TJKT'),
(4, 'A4', 'AKL'),
(5, 'B1', 'PEMASARAN'),
(6, 'B2', 'APHP');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int(11) NOT NULL,
  `nama_kelas` varchar(20) NOT NULL,
  `id_jurusan` int(11) NOT NULL,
  `wali_kelas` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`, `id_jurusan`, `wali_kelas`) VALUES
(28, 'X', 4, 'agung farad mantu'),
(29, 'XI', 6, 'Febrianto Pakaya'),
(30, 'XII', 2, 'Olivia B. Suna');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL,
  `nis` varchar(20) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `jk` enum('L','P') NOT NULL,
  `id_kelas` int(11) DEFAULT NULL,
  `tingkat` enum('X','XI','XII') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nis`, `nama_siswa`, `jk`, `id_kelas`, `tingkat`) VALUES
(58, '2312456789', 'Latifa Y. Mohamad', 'P', 28, NULL),
(60, '2312456212', 'Febrianto Pakaya', 'L', 28, NULL),
(61, '2212456776', 'Nur Afni Hunta', 'P', 29, NULL),
(62, '2213496706', 'Siti Anisa', 'P', 29, NULL),
(63, '2219452712', 'Faical Panua', 'L', 29, NULL),
(64, '3412456776', 'Agung Farad Mantu', 'L', 30, NULL),
(65, '3122456179', 'Sri Dewanti Usman', 'P', 30, NULL),
(66, '3232459239', 'Sarah Safitri Amrain', 'P', 30, NULL),
(67, '2346568710', 'salsa ananda', 'P', 28, NULL),
(68, '9876553427', 'ahmadin', 'L', 28, NULL),
(70, '9023213476', 'Dieva Pobela', 'P', 28, NULL),
(71, '076557654', 'Erzha Farha Papuutungan', 'P', 28, NULL),
(72, '0912456776', 'Icha Lauma', 'P', 29, NULL),
(73, '9765456876', 'Rahayu Isa', 'P', 29, NULL),
(74, '3212409734', 'Naila Salsabila Sanusi', 'P', 30, NULL),
(75, '9806856789', 'Iqbal R. Daud', 'L', 30, NULL),
(76, '23124765432', 'Olivia B. Suna', 'P', 30, NULL),
(78, '6319406788', 'Bayu', 'L', 29, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tugas`
--

CREATE TABLE `tugas` (
  `id_tugas` int(11) NOT NULL,
  `nama_tugas` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tugas`
--

INSERT INTO `tugas` (`id_tugas`, `nama_tugas`) VALUES
(1, 'Menyapu'),
(2, 'Mengepel'),
(3, 'Membuang Sampah'),
(4, 'Mengelap Jendela'),
(5, 'Menghapus Papan');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `username` varchar(50) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`username`, `fullname`, `phone`, `role`, `password`) VALUES
('afni', 'afni hunta', '086556465', 'ketua-XI', '$2y$10$JpXdIgFvnAnIH/QjK0ksJeGshturMYE563nlH9XLS/qfvP9YIVbbi'),
('agung', 'agung farad mantu', '082345980136', 'wali', '$2y$10$.g86sV04Lr1HoKTZ4OJMN.A5ne08QdJ9tTA/oUEvogJmUfVsSxVK2'),
('Febri', 'Febrianto Pakaya', '083278931973', 'wali', '$2y$10$NruYKcJ.NS2LHB9DZEE5I.5rHtor.Z3qz.9KKLDlBTLo08FqXrjh6'),
('feri', 'febrianto pakaya', '08234156336', 'operator', '$2y$10$ug8UfMkNxrnGjnG.LyW4fucHZJjLH0CVvowREtZAF7LkMOE/ZPvUK'),
('ipri', 'iprianti', '08667564658', 'ketua-XII', '$2y$10$np7lR5f7vc8qFsGAsxeM1O5bcFL0OZjSFOD70f6KX1tV.5KDoUrYi'),
('naila', 'naila salsabila sanusi', '08976532571', 'ketua-X', '$2y$10$WZgA4DluzNHcloQeALyV9O55IIQpz8puIlJhqo4onQmVw24m60DUm'),
('Oliv', 'Olivia B. Suna', '0889471212213', 'wali', '$2y$10$GOrD0EJeNWzHpCiHGvd3bu.ZjKSW5By3d0wFsnEylc2tiWsA4xRGu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `id_siswa` (`id_siswa`),
  ADD KEY `id_tugas` (`id_tugas`);

--
-- Indexes for table `jurusan`
--
ALTER TABLE `jurusan`
  ADD PRIMARY KEY (`id_jurusan`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD KEY `id_kelas` (`id_kelas`);

--
-- Indexes for table `tugas`
--
ALTER TABLE `tugas`
  ADD PRIMARY KEY (`id_tugas`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `jurusan`
--
ALTER TABLE `jurusan`
  MODIFY `id_jurusan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id_tugas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE,
  ADD CONSTRAINT `jadwal_ibfk_2` FOREIGN KEY (`id_tugas`) REFERENCES `tugas` (`id_tugas`) ON DELETE CASCADE;

--
-- Constraints for table `kelas`
--
ALTER TABLE `kelas`
  ADD CONSTRAINT `kelas_ibfk_1` FOREIGN KEY (`id_jurusan`) REFERENCES `jurusan` (`id_jurusan`) ON DELETE CASCADE;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
