-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 24, 2025 at 02:25 PM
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
('101', 'chelsi p', 'cn45@gmail.com', '8896012390'),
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
  `state` varchar(15) NOT NULL,
  `ownerId` varchar(5) NOT NULL,
  `rent` varchar(5) NOT NULL,
  `type` varchar(25) NOT NULL,
  PRIMARY KEY (`PGId`),
  UNIQUE KEY `ownerId` (`ownerId`),
  UNIQUE KEY `ownerId_2` (`ownerId`),
  UNIQUE KEY `ownerId_3` (`ownerId`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pgdetail`
--

INSERT INTO `pgdetail` (`PGId`, `pgname`, `address`, `city`, `state`, `ownerId`, `rent`, `type`) VALUES
('P101', 'mahaveer complex', 'near bharat petrol pump', 'navsari', 'gujrat', 'O101', '3000', '');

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
  `Password` varchar(25) NOT NULL,
  `ConfirmPassword` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`Email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `regi`
--

INSERT INTO `regi` (`Name`, `Email`, `MobileNo`, `gender`, `Password`, `ConfirmPassword`) VALUES
('vidhi', 'vid12@gmail.com', '9848978948', 'female', '042a8ae7f9313af26957f462f', '042a8ae7f9313af26957f462f');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
