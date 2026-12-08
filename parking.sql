-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2026 at 03:57 PM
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
-- Database: `parking`
--

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `usn` int(11) NOT NULL,
  `pass` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`usn`, `pass`) VALUES
(446699887, '$2y$10$VptROkHj0D2nrKbw/quVGeLYY5UTZm3IrfzPTQSK65IUKtCRnLt86'),
(2147483647, '$2y$10$ebo9EkIuFo2liHv8OVXvsO1ehz.hT6G/s6B.Kykvu4.NFllSOlgvu'),
(88, '$2y$10$AOD3prn0R0F93G9ozqrCF.odC.J11mmSSJ4t2B4SIlrQjemOYR3KG');

-- --------------------------------------------------------

--
-- Table structure for table `propriétaire`
--

CREATE TABLE `propriétaire` (
  `cin` varchar(20) NOT NULL,
  `nom` varchar(20) NOT NULL,
  `tel` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `propriétaire`
--

INSERT INTO `propriétaire` (`cin`, `nom`, `tel`) VALUES
('', '', ''),
('AD778899', 'ayoub', '06558877'),
('AD779966', 'mama africa', '06554477788');

-- --------------------------------------------------------

--
-- Table structure for table `voiture`
--

CREATE TABLE `voiture` (
  `mle` varchar(20) NOT NULL,
  `marque` varchar(20) NOT NULL,
  `coleur` varchar(20) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `cin` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `voiture`
--

INSERT INTO `voiture` (`mle`, `marque`, `coleur`, `date`, `cin`) VALUES
('123456789', 'lomber', 'blanch', '0000-00-00', 'AD778899'),
('128899', 'dacia', 'lghelkrh', '2008-01-26', 'AD779966'),
('1996', 'mecidice', 'black', '2026-01-09', 'AD778899'),
('202220222022a', 'lomber', 'blanch', '2026-01-09', 'AD779966'),
('22222222222222222222', 'lomber', 'blanch', '2026-01-08', 'AD778899'),
('2fdjkb', 'lomber', 'lghelkrh', '0000-00-00', 'AD778899'),
('44444444444444', 'pigue', 'rkjeek', '2026-08-01', 'AD779966'),
('66666666666666666666', 'dacia', 'blanch', '2026-01-08', 'AD778899'),
('6699887744a33669', 'lomber', 'blanch', '0000-00-00', 'AD779966'),
('a77889966554444G', 'pigue', 'blanch', '2026-01-09', 'AD779966'),
('AD445566', 'lomber', 'blanch', '2026-01-05', 'AD778899'),
('jjydbnd55588', 'pigue', 'gris', '2026-01-03', 'AD778899'),
('knbfrk', 'lomber', 'blanch', '2026-01-05', 'AD778899'),
('knbfrk55', 'lomber', 'blanch', '2026-01-09', 'AD779966'),
('mle88889999444466', 'lomber', 'blanch', '2026-01-09', 'AD779966'),
('mle889966', 'dacia', 'gris', '2026-01-05', 'AD778899'),
('mle889966777', 'lomber', 'blanch', '0000-00-00', 'AD779966');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `propriétaire`
--
ALTER TABLE `propriétaire`
  ADD PRIMARY KEY (`cin`);

--
-- Indexes for table `voiture`
--
ALTER TABLE `voiture`
  ADD PRIMARY KEY (`mle`),
  ADD KEY `cin` (`cin`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `voiture`
--
ALTER TABLE `voiture`
  ADD CONSTRAINT `voiture_ibfk_1` FOREIGN KEY (`cin`) REFERENCES `propriétaire` (`cin`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
