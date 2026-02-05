-- phpMyAdmin SQL Dump
-- version 4.8.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 05, 2026 at 08:16 PM
-- Server version: 10.1.32-MariaDB
-- PHP Version: 7.2.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `spnaivebayes3`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `id_session` char(100) NOT NULL,
  `no_telp` int(12) NOT NULL,
  `email` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`username`, `password`, `nama_lengkap`, `id_session`, `no_telp`, `email`) VALUES
('admin', '21232f297a57a5a743894a0e4a801fc3', 'Azis Ardi Pranowo', '9557lc7vpbi6jis1onu4fgd2oe', 0, 'aziz@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `aturan`
--

CREATE TABLE `aturan` (
  `id_aturan` int(4) NOT NULL,
  `kd_penyakit` char(2) NOT NULL,
  `kd_gejala` char(3) NOT NULL,
  `nilai_probabilitas` double(6,6) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `aturan`
--

INSERT INTO `aturan` (`id_aturan`, `kd_penyakit`, `kd_gejala`, `nilai_probabilitas`) VALUES
(114, 'K1', 'G01', 0.100000),
(115, 'K1', 'G02', 0.100000),
(116, 'K1', 'G03', 0.050000),
(117, 'K1', 'G04', 0.050000),
(118, 'K1', 'G05', 0.050000),
(119, 'K2', 'G01', 0.500000),
(120, 'K2', 'G02', 0.400000),
(121, 'K2', 'G03', 0.300000),
(122, 'K2', 'G04', 0.300000),
(123, 'K2', 'G05', 0.250000),
(124, 'K3', 'G01', 0.750000),
(125, 'K3', 'G02', 0.800000),
(126, 'K3', 'G03', 0.700000),
(127, 'K3', 'G04', 0.650000),
(128, 'K3', 'G05', 0.600000),
(129, 'K4', 'G01', 0.900000),
(130, 'K4', 'G02', 0.900000),
(131, 'K4', 'G03', 0.850000),
(132, 'K4', 'G04', 0.850000),
(133, 'K4', 'G05', 0.800000);

-- --------------------------------------------------------

--
-- Table structure for table `bukutamu`
--

CREATE TABLE `bukutamu` (
  `id_bukutamu` int(5) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `pesan` text NOT NULL,
  `captcha` char(6) NOT NULL,
  `tanggal` date NOT NULL,
  `publish` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `diagnosa`
--

CREATE TABLE `diagnosa` (
  `kd_diagnosa` int(11) NOT NULL,
  `kd_gejala` char(3) NOT NULL,
  `kd_penyakit` char(2) NOT NULL,
  `idpasien` int(10) DEFAULT NULL,
  `nama` varchar(30) DEFAULT NULL,
  `jenis_kelamin` varchar(30) DEFAULT NULL,
  `usia` varchar(50) DEFAULT NULL,
  `alamat` varchar(30) DEFAULT NULL,
  `nilai` double(6,6) NOT NULL,
  `tgl_diagnosa` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `diagnosa`
--

INSERT INTO `diagnosa` (`kd_diagnosa`, `kd_gejala`, `kd_penyakit`, `idpasien`, `nama`, `jenis_kelamin`, `usia`, `alamat`, `nilai`, `tgl_diagnosa`) VALUES
(601, 'G01', 'K4', 0, '', '', '', '', 0.900000, '2026-02-06'),
(602, 'G02', 'K4', 0, '', '', '', '', 0.900000, '2026-02-06'),
(603, 'G03', 'K4', 0, '', '', '', '', 0.850000, '2026-02-06'),
(604, 'G04', 'K4', 0, '', '', '', '', 0.850000, '2026-02-06'),
(605, 'G05', 'K4', 0, '', '', '', '', 0.800000, '2026-02-06'),
(606, 'G01', 'K4', 630, 'Mohamad Rahmat', 'Laki-laki', '19', 'te', 0.900000, '2026-02-06'),
(607, 'G02', 'K4', 630, 'Mohamad Rahmat', 'Laki-laki', '19', 'te', 0.900000, '2026-02-06'),
(608, 'G03', 'K4', 630, 'Mohamad Rahmat', 'Laki-laki', '19', 'te', 0.850000, '2026-02-06'),
(609, 'G04', 'K4', 630, 'Mohamad Rahmat', 'Laki-laki', '19', 'te', 0.850000, '2026-02-06'),
(610, 'G05', 'K4', 630, 'Mohamad Rahmat', 'Laki-laki', '19', 'te', 0.800000, '2026-02-06'),
(611, 'G01', 'K4', 631, 'Mohamad Rahmat', 'Laki-laki', '19', 'te', 0.900000, '2026-02-06'),
(612, 'G02', 'K4', 631, 'Mohamad Rahmat', 'Laki-laki', '19', 'te', 0.900000, '2026-02-06'),
(613, 'G03', 'K4', 631, 'Mohamad Rahmat', 'Laki-laki', '19', 'te', 0.850000, '2026-02-06'),
(614, 'G04', 'K4', 631, 'Mohamad Rahmat', 'Laki-laki', '19', 'te', 0.850000, '2026-02-06'),
(615, 'G05', 'K4', 631, 'Mohamad Rahmat', 'Laki-laki', '19', 'te', 0.800000, '2026-02-06');

-- --------------------------------------------------------

--
-- Table structure for table `gejala`
--

CREATE TABLE `gejala` (
  `kd_gejala` char(3) NOT NULL,
  `nm_gejala` varchar(64) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gejala`
--

INSERT INTO `gejala` (`kd_gejala`, `nm_gejala`) VALUES
('G01', 'Bermain game lebih dari 4 jam per hari'),
('G02', 'Sulit berhenti bermain game'),
('G03', 'Mengabaikan tugas sekolah'),
('G04', 'Kurang tidur karena bermain game'),
('G05', 'Mudah marah jika dilarang bermain');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `idpasien` int(10) NOT NULL,
  `nama` varchar(30) NOT NULL,
  `jenis_kelamin` varchar(30) DEFAULT NULL,
  `usia` varchar(50) NOT NULL,
  `alamat` varchar(30) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`idpasien`, `nama`, `jenis_kelamin`, `usia`, `alamat`) VALUES
(631, 'Mohamad Rahmat', 'Laki-laki', '19', 'te'),
(630, 'Mohamad Rahmat', 'Laki-laki', '19', 'te'),
(629, 'Mohamad Rahmat', 'Laki-laki', '19', 'tes');

-- --------------------------------------------------------

--
-- Table structure for table `penyakit`
--

CREATE TABLE `penyakit` (
  `kd_penyakit` char(2) NOT NULL,
  `nm_penyakit` varchar(255) NOT NULL,
  `pencegahan` text NOT NULL,
  `pengobatan` text NOT NULL,
  `np_populasi` double(6,6) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `penyakit`
--

INSERT INTO `penyakit` (`kd_penyakit`, `nm_penyakit`, `pencegahan`, `pengobatan`, `np_populasi`) VALUES
('K1', 'Tidak Kecanduan', 'Membatasi waktu bermain dan menjaga keseimbangan belajar', 'Tetap lakukan pengawasan dan aktivitas positif', 0.250000),
('K2', 'Kecanduan Ringan', 'Mengatur jadwal bermain dan belajar', 'Kurangi durasi bermain secara bertahap', 0.250000),
('K3', 'Kecanduan Sedang', 'Pengawasan orang tua dan pembatasan akses game', 'Konseling ringan dan pendampingan', 0.250000),
('K4', 'Kecanduan Berat', 'Pendampingan intensif dan pembatasan perangkat', 'Konsultasi psikolog dan terapi', 0.250000);

-- --------------------------------------------------------

--
-- Table structure for table `tmp_diagnosa`
--

CREATE TABLE `tmp_diagnosa` (
  `ID` varchar(100) NOT NULL,
  `kd_penyakit` char(2) NOT NULL,
  `hasil_hitung` double(6,6) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tmp_diagnosa`
--

INSERT INTO `tmp_diagnosa` (`ID`, `kd_penyakit`, `hasil_hitung`) VALUES
('127001', 'H2', 0.000000),
('::1', 'K4', 0.735577),
('::1', 'K3', 0.257353),
('::1', 'K2', 0.007070),
('::1', 'K1', 0.000000);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `aturan`
--
ALTER TABLE `aturan`
  ADD PRIMARY KEY (`id_aturan`);

--
-- Indexes for table `bukutamu`
--
ALTER TABLE `bukutamu`
  ADD PRIMARY KEY (`id_bukutamu`);

--
-- Indexes for table `diagnosa`
--
ALTER TABLE `diagnosa`
  ADD PRIMARY KEY (`kd_diagnosa`);

--
-- Indexes for table `gejala`
--
ALTER TABLE `gejala`
  ADD PRIMARY KEY (`kd_gejala`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`idpasien`);

--
-- Indexes for table `penyakit`
--
ALTER TABLE `penyakit`
  ADD PRIMARY KEY (`kd_penyakit`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aturan`
--
ALTER TABLE `aturan`
  MODIFY `id_aturan` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=134;

--
-- AUTO_INCREMENT for table `bukutamu`
--
ALTER TABLE `bukutamu`
  MODIFY `id_bukutamu` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `diagnosa`
--
ALTER TABLE `diagnosa`
  MODIFY `kd_diagnosa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=616;

--
-- AUTO_INCREMENT for table `pasien`
--
ALTER TABLE `pasien`
  MODIFY `idpasien` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=632;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
