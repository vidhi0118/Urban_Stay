-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 28, 2025 at 06:04 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `pgdetail`
--

DROP TABLE IF EXISTS `pgdetail`;
CREATE TABLE IF NOT EXISTS `pgdetail` (
  `PGId` varchar(5) NOT NULL,
  `pgname` varchar(25) NOT NULL,
  `address` varchar(30) NOT NULL,
  `city` varchar(15) NOT NULL,
  `image` varchar(150) NOT NULL,
  `state` varchar(15) NOT NULL,
  `ownerId` varchar(5) NOT NULL,
  `type` varchar(25) NOT NULL,
  PRIMARY KEY (`PGId`),
  UNIQUE KEY `ownerId` (`ownerId`),
  UNIQUE KEY `ownerId_2` (`ownerId`),
  UNIQUE KEY `ownerId_3` (`ownerId`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pgdetail`
--

INSERT INTO `pgdetail` (`PGId`, `pgname`, `address`, `city`, `image`, `state`, `ownerId`, `type`) VALUES
('101', 'mahavir pg', 'surat', 'surat', 'Picture1.jpg', 'gujrat', '101', 'room without kitchen'),
('102', 'shree ganeshay', 'gauharbag', 'bilimora', '2 types.jpg', 'gujrat', '102', 'room with kitchen');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
