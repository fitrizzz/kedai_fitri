-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2025 at 02:11 PM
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
-- Database: `kedai_fitri`
--

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `idpengguna` varchar(4) NOT NULL,
  `password` varchar(8) NOT NULL,
  `namapengguna` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`idpengguna`, `password`, `namapengguna`) VALUES
('P001', '123', 'ARIB\r\n'),
('P002', '123', 'FARHAN\r\n'),
('P003', '123', 'HAFIZ\r\n'),
('P004', '123', 'HAZIQ\r\n'),
('P005', '123', 'HAU YU\r\n'),
('P006', '123', 'REYEN');

-- --------------------------------------------------------

--
-- Table structure for table `penjual`
--

CREATE TABLE `penjual` (
  `idpenjual` varchar(4) NOT NULL,
  `password` varchar(8) NOT NULL,
  `namapenjual` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penjual`
--

INSERT INTO `penjual` (`idpenjual`, `password`, `namapenjual`) VALUES
('PE01', '123', 'LIM'),
('PE02', '456', 'ARIF');

-- --------------------------------------------------------

--
-- Table structure for table `pilihan`
--

CREATE TABLE `pilihan` (
  `idpilihan` int(30) NOT NULL,
  `idpengguna` varchar(4) NOT NULL,
  `idtablet` varchar(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pilihan`
--

INSERT INTO `pilihan` (`idpilihan`, `idpengguna`, `idtablet`) VALUES
(2, 'P001', 'PR02');

-- --------------------------------------------------------

--
-- Table structure for table `tablet`
--

CREATE TABLE `tablet` (
  `idtablet` varchar(4) NOT NULL,
  `namatablet` varchar(8) NOT NULL,
  `keterangan` varchar(100) NOT NULL,
  `gambar` varchar(20) NOT NULL,
  `harga` double(6,2) NOT NULL,
  `idpenjual` varchar(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tablet`
--

INSERT INTO `tablet` (`idtablet`, `namatablet`, `keterangan`, `gambar`, `harga`, `idpenjual`) VALUES
('PR01', 'INFINIX ', 'RAM : 16GB ROM : 512GB\r\nCPU : HELIO 25', 'PR01.png', 240.00, 'PE01'),
('PR02', 'REALME W', 'RAM : 4GB ROM : 64GB\r\nCPU : SNAPDRAGON 256 ', 'PR02.png', 315.00, 'PE01'),
('PR03', 'ASUS GG', 'RAM : 16GB\r\nROM : 128GB\r\nCPU : SNAPDRAGON 35', 'PR03.png', 257.00, 'PE01'),
('PR04', 'INFINIX ', 'RAM : 16GB ROM : 512GB CPU : HELIO 76', 'PR04.png', 350.00, 'PE01'),
('PR05', 'REALME P', 'RAM : 16GB ROM : 128GB\r\nCPU : SNAPDRAGON 45', 'PR05.png', 500.00, 'PE01'),
('PR06', 'ASUS PRI', 'RAM : 16GB ROM : 64GB CPU : HELIO 32', 'PR06.png', 237.00, 'PE02'),
('PR07', 'INFINIX ', 'RAM : 4GB ROM : 64GB CPU : SNAPDRAGON 888', 'PR07.png', 577.00, 'PE02'),
('PR08', 'EALME TA', 'RAM : 8GB ROM : 128GB\r\nCPU : HELIO 21', 'PR08.png', 235.00, 'PE02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`idpengguna`);

--
-- Indexes for table `penjual`
--
ALTER TABLE `penjual`
  ADD PRIMARY KEY (`idpenjual`);

--
-- Indexes for table `pilihan`
--
ALTER TABLE `pilihan`
  ADD PRIMARY KEY (`idpilihan`),
  ADD KEY `idpengguna` (`idpengguna`),
  ADD KEY `idtablet` (`idtablet`);

--
-- Indexes for table `tablet`
--
ALTER TABLE `tablet`
  ADD PRIMARY KEY (`idtablet`),
  ADD KEY `idpenjual` (`idpenjual`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pilihan`
--
ALTER TABLE `pilihan`
  MODIFY `idpilihan` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pilihan`
--
ALTER TABLE `pilihan`
  ADD CONSTRAINT `pilihan_pengguna` FOREIGN KEY (`idpengguna`) REFERENCES `pengguna` (`idpengguna`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pilihan_tablet` FOREIGN KEY (`idtablet`) REFERENCES `tablet` (`idtablet`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tablet`
--
ALTER TABLE `tablet`
  ADD CONSTRAINT `tablet_penjual` FOREIGN KEY (`idpenjual`) REFERENCES `penjual` (`idpenjual`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
