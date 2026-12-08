-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 01:40 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `myblog2026`
--

-- --------------------------------------------------------

--
-- Table structure for table `artikel`
--

CREATE TABLE `artikel` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `deskripsi` text NOT NULL,
  `tanggal` date NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `posting` enum('tidak','ya') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `artikel`
--

INSERT INTO `artikel` (`id`, `judul`, `deskripsi`, `tanggal`, `penulis`, `posting`) VALUES
(1, 'Mengenal Dasar HTML', 'HTML merupakan bahasa markup yang digunakan untuk membangun struktur halaman website.', '2026-12-01', 'Andi', 'tidak'),
(2, 'Belajar CSS untuk Pemula', 'CSS digunakan untuk mengatur tampilan, warna, ukuran, dan tata letak halaman website.', '2026-12-02', 'Budi', 'tidak'),
(3, 'Pengenalan JavaScript', 'JavaScript merupakan bahasa pemrograman yang digunakan untuk membuat website lebih interaktif.', '2026-12-03', 'Siti', 'tidak'),
(4, 'Mengenal Bahasa Pemrograman PHP', 'PHP merupakan bahasa pemrograman server side yang digunakan untuk membangun website dinamis.', '2026-12-04', 'Andi', 'tidak'),
(5, 'Dasar Database MySQL', 'MySQL merupakan sistem manajemen basis data relasional yang digunakan untuk menyimpan dan mengelola data.', '2026-12-04', 'Rina', 'tidak'),
(6, 'Konsep OOP pada PHP', 'Object Oriented Programming merupakan paradigma pemrograman yang menggunakan class dan object.', '2026-12-05', 'Budi', 'tidak'),
(7, 'Mengenal Bootstrap', 'Bootstrap merupakan framework CSS yang membantu pengembang membuat website responsif.', '2026-12-05', 'Siti', 'tidak'),
(8, 'Penggunaan Session pada PHP', 'Session digunakan untuk menyimpan informasi pengguna di sisi server selama menggunakan aplikasi.', '2026-12-06', 'Andi', 'tidak'),
(9, 'Mengenal Git dan GitHub', 'Git digunakan untuk mengelola perubahan kode program, sedangkan GitHub digunakan untuk menyimpan repository secara online.', '2026-12-07', 'Rina', 'tidak'),
(10, 'Membuat Website Dinamis dengan PHP', 'Website dinamis dapat dibangun dengan mengintegrasikan PHP dan MySQL untuk mengelola konten.', '2026-12-08', 'Budi', 'tidak');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
