-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 05, 2025 at 01:34 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 7.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ftl-gym`
--

-- --------------------------------------------------------

--
-- Table structure for table `book_room`
--

CREATE TABLE `book_room` (
  `id_booking` int(11) NOT NULL,
  `id_room` int(11) DEFAULT NULL,
  `unit` varchar(256) DEFAULT NULL,
  `meeting_date` datetime DEFAULT NULL,
  `time_start` time DEFAULT NULL,
  `time_end` time DEFAULT NULL,
  `audience` decimal(10,0) DEFAULT NULL,
  `consumption` varchar(256) DEFAULT NULL,
  `amount_consumption` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `meeting_room`
--

CREATE TABLE `meeting_room` (
  `id_room` int(11) NOT NULL,
  `name_room` varchar(256) DEFAULT NULL,
  `capacity` decimal(12,0) DEFAULT NULL,
  `location` varchar(256) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `meeting_room`
--

INSERT INTO `meeting_room` (`id_room`, `name_room`, `capacity`, `location`) VALUES
(1, 'Ruang Prambanan', '10', 'Head Office'),
(2, 'Ruang Borobudur', '15', 'Head Office'),
(3, 'Ruang Mendut', '10', 'Head Office');

-- --------------------------------------------------------

--
-- Table structure for table `t_unit`
--

CREATE TABLE `t_unit` (
  `id_unit` int(11) NOT NULL,
  `code_unit` varchar(64) DEFAULT NULL,
  `name_unit` varchar(256) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `t_unit`
--

INSERT INTO `t_unit` (`id_unit`, `code_unit`, `name_unit`) VALUES
(0, NULL, 'UNIT GA'),
(1, 'U001', 'UNIT SDM'),
(2, 'U002', 'UNIT FINANCE'),
(3, 'U003', 'UNIT PROCUREMENT'),
(5, NULL, 'UNIT IT');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `book_room`
--
ALTER TABLE `book_room`
  ADD PRIMARY KEY (`id_booking`);

--
-- Indexes for table `meeting_room`
--
ALTER TABLE `meeting_room`
  ADD PRIMARY KEY (`id_room`);

--
-- Indexes for table `t_unit`
--
ALTER TABLE `t_unit`
  ADD PRIMARY KEY (`id_unit`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
