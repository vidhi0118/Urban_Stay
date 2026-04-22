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
-- Table structure for table `owner`
--

DROP TABLE IF EXISTS `owner`;
CREATE TABLE IF NOT EXISTS `owner` (
  `ownerId` varchar(5) NOT NULL,
  `oname` varchar(25) NOT NULL,
  `email` varchar(30) NOT NULL,
  `mobileno` varchar(10) NOT NULL,
  PRIMARY KEY (`ownerId`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `owner`
--

INSERT INTO `owner` (`ownerId`, `oname`, `email`, `mobileno`) VALUES
('101', 'freya patel', 'fpatel@gmail.com', '9865784585'),
('102', 'dhruvi gandhi', 'dhruvi4@gmail.com', '8966301297');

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

-- --------------------------------------------------------

--
-- Table structure for table `regi`
--

DROP TABLE IF EXISTS `regi`;
CREATE TABLE IF NOT EXISTS `regi` (
  `Name` varchar(25) NOT NULL,
  `Email` varchar(30) NOT NULL,
  `MobileNo` varchar(10) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `Password` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `ConfirmPassword` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`Email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `regi`
--

INSERT INTO `regi` (`Name`, `Email`, `MobileNo`, `gender`, `Password`, `ConfirmPassword`) VALUES
('o', 'v112@yahoo.com', '9895466985', 'female', 'ef7f64a6be7c3a14ec006760e', 'ef7f64a6be7c3a14ec006760e'),
('o', 'v12@yahoo.com', '9895466985', 'female', 'e25cad48657fc28b86222b99b', 'e25cad48657fc28b86222b99b'),
('vidhi', 'vid12@gmail.com', '9848978948', 'female', '042a8ae7f9313af26957f462f', '042a8ae7f9313af26957f462f'),
('vidhijgefye', 'fefhgu@fhefu.com', '5648454845', 'female', '227b177aefcc53b09a12b7689', '227b177aefcc53b09a12b7689'),
('nidhi', 'nidhi12@gmail.com', '9894598745', 'female', '121d62c5443a420a975bea5d8', '121d62c5443a420a975bea5d8'),
('fneruihreuf', 'jagu@gmail.com', '8798456845', 'female', '1359e309d995e4cf526017afa', '1359e309d995e4cf526017afa');

-- --------------------------------------------------------

--
-- Table structure for table `room`
--

DROP TABLE IF EXISTS `room`;
CREATE TABLE IF NOT EXISTS `room` (
  `roomno` varchar(5) NOT NULL,
  `capacity` varchar(50) NOT NULL,
  `availability` varchar(50) NOT NULL,
  `amount` varchar(50) NOT NULL,
  `image` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
