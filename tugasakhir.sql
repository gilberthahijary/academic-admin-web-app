-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2025 at 03:35 PM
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
-- Database: `tugasakhir`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_ID` char(2) NOT NULL,
  `admin_USER` char(30) NOT NULL,
  `admin_PASS` char(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_ID`, `admin_USER`, `admin_PASS`) VALUES
('11', 'admin@yahoo.com', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `bimbinganskripsi`
--

CREATE TABLE `bimbinganskripsi` (
  `dosen_NIDN` varchar(20) NOT NULL,
  `mhs_NPM` varchar(20) NOT NULL,
  `tanggal_bimbingan` date NOT NULL,
  `isi_bimbingan` text NOT NULL,
  `file_dokumen` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bimbinganskripsi`
--

INSERT INTO `bimbinganskripsi` (`dosen_NIDN`, `mhs_NPM`, `tanggal_bimbingan`, `isi_bimbingan`, `file_dokumen`) VALUES
('825230135', '82529002', '2025-11-26', 'Memperbarui kode syntax', 'HOWTOVi.pdf'),
('825230135', '82529001', '2025-12-06', 'test0000', 'Section_7.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `dosen_NIDN` char(10) NOT NULL,
  `dosen_NIK` char(8) NOT NULL,
  `dosen_Nama` char(30) NOT NULL,
  `dosen_Ket` varchar(160) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`dosen_NIDN`, `dosen_NIK`, `dosen_Nama`, `dosen_Ket`) VALUES
('825230134', '31720001', 'Stefani Viranessa', 'Dosen Baru'),
('825230135', '31720002', 'Lenny Marsha', 'Dosen OBP');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `mhs_NPM` int(9) NOT NULL,
  `mhs_Nama` char(40) NOT NULL,
  `mhs_Alamat` varchar(100) NOT NULL,
  `mhs_DOB` date NOT NULL,
  `mhs_Ket` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`mhs_NPM`, `mhs_Nama`, `mhs_Alamat`, `mhs_DOB`, `mhs_Ket`) VALUES
(82529001, 'Cinta Laura', 'Jl. Taman S. Parman, No.1, Grogol, Jakarta Barat', '2025-11-24', 'Mahasiswa Sistem Informasi kelas C'),
(82529002, 'Andre Ha', 'Jl. Taman S. Parman, No.2, Grogol, Jakarta Barat', '2025-11-24', 'Mahasiswa Sistem Informasi kelas C'),
(82529003, 'Clarissa', 'Jl. Taman S. Parman, No.3, Grogol, Jakarta Barat', '2025-11-26', 'Mahasiswa Sistem Informasi kelas C'),
(82529004, 'Benjamin Timotiuss', 'Jl. Taman S. Parman, No.4, Grogol, Jakarta Barat', '2025-11-26', 'Mahasiswa Sistem Informasi kelas C'),
(82529005, 'Gilbert', 'Jl. Taman S. Parman, No.5, Grogol, Jakarta Barat', '2025-11-26', 'Mahasiswa Sistem Informasi kelas C');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `pel_Id` int(9) NOT NULL,
  `pel_Nama` varchar(40) NOT NULL,
  `pel_Telp` varchar(20) DEFAULT NULL,
  `pel_Alamat` varchar(255) NOT NULL,
  `pel_Dokumen` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`pel_Id`, `pel_Nama`, `pel_Telp`, `pel_Alamat`, `pel_Dokumen`) VALUES
(825210001, 'Calo', '08190000001', 'Jl Tebet Raya No.1', 'landscape5.jpg'),
(825210002, 'lyloid', '08190000002', 'Jl Tebet Raya No.2', 'landscape3.jpg'),
(825210003, 'xyura', '08190000003', 'Jl Tebet Raya No.3', 'landscape2.jpg'),
(825210004, 'xaaaaa', '08190000004', 'xaaaa', 'No_Image_Available.png');

-- --------------------------------------------------------

--
-- Table structure for table `penasihat`
--

CREATE TABLE `penasihat` (
  `mhs_NPM` int(9) NOT NULL,
  `dosen_NIDN` char(10) NOT NULL,
  `penasihat_FILE` char(60) NOT NULL,
  `penasihat_KET` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penasihat`
--

INSERT INTO `penasihat` (`mhs_NPM`, `dosen_NIDN`, `penasihat_FILE`, `penasihat_KET`) VALUES
(825190003, '', 'Cuplikan layar 2025-07-31 233359.png', 'mantab'),
(825190001, '', 'Cuplikan layar 2025-07-22 125107.png', 'dosen muda FTI '),
(825190002, 'asdasd', 'Cuplikan layar 2025-07-22 131337.png', 'Mabaa'),
(82529001, '825230134', 'Cuplikan layar 2025-07-22 131337.png', 'dosen muda FTI');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `pes_Id` int(11) NOT NULL,
  `pel_Id` int(9) NOT NULL,
  `prd_Id` int(9) NOT NULL,
  `pes_Tanggal` date NOT NULL,
  `pes_Qty` int(5) NOT NULL,
  `pes_Dokumen` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`pes_Id`, `pel_Id`, `prd_Id`, `pes_Tanggal`, `pes_Qty`, `pes_Dokumen`) VALUES
(1, 825210001, 825270001, '2025-12-05', 1, 'landscape1.jpg'),
(4, 825210002, 825270002, '2025-12-05', 2, 'landscape2.jpg'),
(5, 825210003, 825270003, '2025-12-05', 2, 'landscape5.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `pesertaskripsi`
--

CREATE TABLE `pesertaskripsi` (
  `mhs_NPM` int(9) NOT NULL,
  `peserta_SEMT` char(6) NOT NULL,
  `peserta_THAKD` varchar(30) DEFAULT NULL,
  `peserta_TGLDAFTAR` date NOT NULL,
  `peserta_judul` char(80) NOT NULL,
  `peserta_penjelasan` text DEFAULT NULL,
  `peserta_dokument` char(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesertaskripsi`
--

INSERT INTO `pesertaskripsi` (`mhs_NPM`, `peserta_SEMT`, `peserta_THAKD`, `peserta_TGLDAFTAR`, `peserta_judul`, `peserta_penjelasan`, `peserta_dokument`) VALUES
(82529001, 'Ganjil', '2024-2025', '2025-11-24', 'Pengembangan Game Edukasi', 'test 1', 'Cuplikan layar 2025-07-22 125107.png'),
(82529002, 'Ganjil', '2024-2025', '2025-11-24', 'Pengembangan Web Bakti Sosial', 'test 2', 'Cuplikan layar 2025-07-22 131337.png'),
(82529003, 'Ganjil', '2024-2025', '2025-11-26', 'Pengembangan Layanan Seluler', 'test 3', 'landscape1.jpg'),
(82529004, 'Ganjil', '2024-2025', '2025-11-26', 'Pengembangan Game 2d', 'test 4', 'landscape2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `prd_Id` int(9) NOT NULL,
  `prd_Nama` varchar(40) NOT NULL,
  `prd_Bahan` varchar(100) NOT NULL,
  `prd_Ukuran` varchar(40) NOT NULL,
  `prd_Dokumen` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`prd_Id`, `prd_Nama`, `prd_Bahan`, `prd_Ukuran`, `prd_Dokumen`) VALUES
(825270001, 'Lemari Kayu', 'Kayu Jati', 'Sedang', 'landscape1.jpg'),
(825270002, 'Meja ', 'Kayu Mahoni', 'Sedang', 'landscape2.jpg'),
(825270003, 'Kursi ', 'Kayu Jaktim', 'Sedang', 'landscape3.jpg'),
(825270004, 'Tongkat', 'Kayu Jaksel', 'Sedang', 'landscape4.jpg'),
(825270005, 'Papan', 'Kayu Jakut', 'Besar', 'landscape6.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `ujianskripsi`
--

CREATE TABLE `ujianskripsi` (
  `mhs_NPM` varchar(20) NOT NULL,
  `dosen_NIDN` varchar(20) NOT NULL,
  `tanggal_ujian` date NOT NULL,
  `waktu_ujian` time NOT NULL,
  `foto_ujian` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ujianskripsi`
--

INSERT INTO `ujianskripsi` (`mhs_NPM`, `dosen_NIDN`, `tanggal_ujian`, `waktu_ujian`, `foto_ujian`) VALUES
('82529001', '825230134', '2025-11-27', '09:45:00', 'landscape6.jpg'),
('82529002', '825230135', '2025-11-26', '09:45:00', 'landscape5.jpg'),
('82529003', '825230134', '2025-11-26', '09:45:00', 'landscape3.jpg'),
('82529004', '825230135', '2025-11-26', '09:45:00', 'landscape8.jpg'),
('82529005', '825230134', '2025-12-06', '09:40:00', 'landscape7.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_ID`);

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`dosen_NIDN`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`mhs_NPM`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`pes_Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `pes_Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
