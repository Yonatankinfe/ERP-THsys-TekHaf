-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 27, 2024 at 08:05 AM
-- Server version: 5.7.31
-- PHP Version: 7.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tekhafsys`
--

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

DROP TABLE IF EXISTS `items`;
CREATE TABLE IF NOT EXISTS `items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `accountid` int(10) DEFAULT NULL,
  `userid` int(10) DEFAULT NULL,
  `categoryid` int(10) DEFAULT NULL,
  `brandid` int(10) DEFAULT NULL,
  `clientid` int(10) DEFAULT NULL,
  `alternateclientid` int(10) DEFAULT NULL,
  `countryid` int(10) DEFAULT NULL,
  `code` varchar(255) DEFAULT NULL,
  `description` mediumtext,
  `quantity` int(10) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `isinactive` int(10) NOT NULL DEFAULT '0',
  `defaulttaxrateid` int(10) DEFAULT NULL,
  `expiryat` date DEFAULT NULL,
  `minimumstock` int(10) DEFAULT NULL,
  `reorderquantity` int(10) DEFAULT NULL,
  `partnumber` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `stockingunitmeasurement` varchar(255) DEFAULT NULL,
  `substitution` varchar(255) DEFAULT NULL,
  `notes` varchar(1000) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
