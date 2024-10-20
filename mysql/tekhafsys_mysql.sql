-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 14, 2024 at 12:56 PM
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
-- Table structure for table `accounts`
--

DROP TABLE IF EXISTS `accounts`;
CREATE TABLE IF NOT EXISTS `accounts` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `companyname` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tradename` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tin` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `vat` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `vat_registered_at` date DEFAULT NULL,
  `mrcnumber` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `firstname` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `middlename` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `lastname` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cellphone` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `workphone` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fax` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `web` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `primaryemail` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `secondaryemail` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `countryid` int(10) NOT NULL DEFAULT '231',
  `city` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `subcity` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `wereda` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `kebele` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `housenumber` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `notes` longtext COLLATE utf8_unicode_ci,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `companyname`, `tradename`, `tin`, `vat`, `vat_registered_at`, `mrcnumber`, `firstname`, `middlename`, `lastname`, `cellphone`, `workphone`, `fax`, `web`, `primaryemail`, `secondaryemail`, `countryid`, `city`, `subcity`, `wereda`, `kebele`, `housenumber`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'AFRO PROCUREMENT SOLUTIONS PLC', 'AFRO PROCUREMENT SOLUTIONS PLC', '0004867093', '172682002', '2010-06-08', 'ECE0001152', 'Biniam', 'Debessay', 'Woldekidan', '+251 91 171 4690', NULL, NULL, 'www.amlionsystems.com', 'contact@amlionsystems.com', 'gm@amlionsystems.com', 231, 'Addis Ababa', 'Kirkos', '04', NULL, '432-2-20', NULL, '2016-12-13 00:00:00', '2020-07-15 23:23:32', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `agreements`
--

DROP TABLE IF EXISTS `agreements`;
CREATE TABLE IF NOT EXISTS `agreements` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `contractrefnumber` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `accountid` int(10) DEFAULT NULL,
  `clientid` int(10) DEFAULT NULL,
  `agreementtype` int(10) UNSIGNED DEFAULT NULL,
  `signatorycompanieslistid` int(10) DEFAULT NULL,
  `agreementamount` decimal(20,2) DEFAULT NULL,
  `agreementvalidityat` date DEFAULT NULL,
  `agreementsummary` longtext COLLATE utf8_unicode_ci,
  `agreementsigningat` date DEFAULT NULL,
  `agreementdeadline` date DEFAULT NULL,
  `witnesseslistid` int(10) DEFAULT NULL,
  `notes` longtext COLLATE utf8_unicode_ci,
  `isdeleted` int(10) NOT NULL DEFAULT '0',
  `deletedat` datetime DEFAULT NULL,
  `createdat` datetime DEFAULT NULL,
  `updatedat` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `AgreementID` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auth_groups_users`
--

DROP TABLE IF EXISTS `auth_groups_users`;
CREATE TABLE IF NOT EXISTS `auth_groups_users` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) UNSIGNED NOT NULL,
  `group` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `auth_groups_users_user_id_foreign` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `auth_groups_users`
--

INSERT INTO `auth_groups_users` (`id`, `user_id`, `group`, `created_at`) VALUES
(1, 1, 'superadmin', '2024-09-24 14:48:14'),
(8, 3, 'superadmin', '2024-09-29 14:30:39'),
(10, 5, 'admin', '2024-09-29 14:56:11'),
(15, 4, 'manager', '2024-10-13 14:17:02');

-- --------------------------------------------------------

--
-- Table structure for table `auth_identities`
--

DROP TABLE IF EXISTS `auth_identities`;
CREATE TABLE IF NOT EXISTS `auth_identities` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `secret` varchar(255) NOT NULL,
  `secret2` varchar(255) DEFAULT NULL,
  `expires` datetime DEFAULT NULL,
  `extra` text,
  `force_reset` tinyint(1) NOT NULL DEFAULT '0',
  `last_used_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `type_secret` (`type`,`secret`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `auth_identities`
--

INSERT INTO `auth_identities` (`id`, `user_id`, `type`, `name`, `secret`, `secret2`, `expires`, `extra`, `force_reset`, `last_used_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'email_password', NULL, 'biniamdebessay@gmail.com', '$2y$12$CxmzK1PO5HtIP5x8038oFunb06/qmg4klcGUViJwIySj0st6otDrS', NULL, NULL, 0, '2024-10-14 06:15:48', '2024-09-24 14:48:14', '2024-10-14 06:15:48'),
(3, 3, 'email_password', NULL, 'samuel.arkebe@gmail.com', '$2y$12$PSG.qvjlmek41c0jbOiKWex6cmkGRHzsRX0C7Ko0XTYI7z6cH9mVO', NULL, NULL, 0, '2024-10-13 14:59:45', '2024-09-29 14:28:33', '2024-10-13 14:59:45'),
(4, 4, 'email_password', NULL, 'johnmammo@gmail.com', '$2y$12$9nJQooC4ihJ559akmiCXyuTs8zNPT7NlXKLa2f/TrshL0RZOnpq3C', NULL, NULL, 0, '2024-10-13 15:38:10', '2024-09-29 14:54:27', '2024-10-13 15:38:10'),
(5, 5, 'email_password', NULL, 'mengistuhaile@tekhaf.com', '$2y$12$0MgbU4cAQlboBUdZXrvBle47nEybRY.tyYxiUnapg0DMvpyBA/lCS', NULL, NULL, 0, '2024-10-14 06:14:27', '2024-09-29 14:56:11', '2024-10-14 06:14:27');

-- --------------------------------------------------------

--
-- Table structure for table `auth_logins`
--

DROP TABLE IF EXISTS `auth_logins`;
CREATE TABLE IF NOT EXISTS `auth_logins` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(255) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `id_type` varchar(255) NOT NULL,
  `identifier` varchar(255) NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `date` datetime NOT NULL,
  `success` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_type_identifier` (`id_type`,`identifier`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=165 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `auth_logins`
--

INSERT INTO `auth_logins` (`id`, `ip_address`, `user_agent`, `id_type`, `identifier`, `user_id`, `date`, `success`) VALUES
(1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-24 15:01:38', 1),
(2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-24 15:04:42', 1),
(3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-24 17:45:27', 1),
(4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-24 17:49:14', 1),
(5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-24 17:49:24', 1),
(6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-24 18:04:11', 1),
(7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-24 18:04:51', 1),
(8, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'rahelalemu@gmail.com', 2, '2024-09-24 18:15:05', 1),
(9, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-24 18:15:44', 1),
(10, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'rahelalemu@gmail.com', 2, '2024-09-24 18:16:47', 1),
(11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-24 18:21:39', 1),
(12, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-25 14:40:39', 1),
(13, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-25 16:40:32', 1),
(14, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-25 17:46:55', 1),
(15, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'rahelalemu@yahoo.com', NULL, '2024-09-25 18:00:05', 0),
(16, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'rahelalemu@gmail.com', 2, '2024-09-25 18:00:31', 1),
(17, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-25 18:01:25', 1),
(18, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'rahelalemu@gmail.com', 2, '2024-09-25 18:01:53', 1),
(19, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-25 18:02:10', 1),
(20, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'rahelalemu@gmail.com', 2, '2024-09-26 12:14:09', 1),
(21, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-26 12:20:41', 1),
(22, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-26 12:46:36', 1),
(23, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'rahelalemu@gmail.com', 2, '2024-09-26 17:34:43', 1),
(24, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-26 17:34:53', 1),
(25, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-26 17:47:02', 1),
(26, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-26 17:50:53', 1),
(27, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-26 17:56:32', 1),
(28, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.comw', NULL, '2024-09-27 08:28:06', 0),
(29, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-27 08:28:20', 1),
(30, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'rahelalemu@gmail.com', 2, '2024-09-27 11:47:38', 1),
(31, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-27 12:48:36', 1),
(32, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-27 17:21:46', 1),
(33, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-27 18:04:02', 1),
(34, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-28 06:36:46', 1),
(35, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-28 09:29:24', 1),
(36, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-28 12:47:49', 1),
(37, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-28 12:52:39', 1),
(38, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-28 12:58:33', 1),
(39, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-28 14:58:45', 1),
(40, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-29 11:02:52', 1),
(41, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'rahelalemu@gmail.com', NULL, '2024-09-29 14:25:48', 0),
(42, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-29 14:26:01', 1),
(43, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-09-29 14:31:58', 1),
(44, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-09-29 14:41:19', 1),
(45, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-09-29 14:41:55', 1),
(46, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-09-29 14:45:25', 1),
(47, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'rahelalemu@gmail.com', NULL, '2024-09-29 14:51:16', 0),
(48, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-09-29 14:51:21', 1),
(49, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-29 17:13:30', 1),
(50, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-09-30 05:32:58', 1),
(51, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'rahelalemu@gmail.com', NULL, '2024-09-30 06:02:21', 0),
(52, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-30 06:03:56', 1),
(53, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', NULL, '2024-09-30 09:19:32', 0),
(54, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-30 09:19:43', 1),
(55, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-30 09:20:17', 1),
(56, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-30 09:57:20', 1),
(57, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-09-30 10:03:27', 1),
(58, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-30 10:03:42', 1),
(59, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-09-30 10:04:29', 1),
(60, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-30 10:04:49', 1),
(61, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-09-30 10:06:34', 1),
(62, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-30 10:06:47', 1),
(63, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-09-30 10:07:10', 1),
(64, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-30 10:07:47', 1),
(65, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-09-30 10:08:44', 1),
(66, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-30 10:29:20', 1),
(67, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-30 12:36:48', 1),
(68, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-30 13:22:53', 1),
(69, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36 Edg/129.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-30 15:08:50', 1),
(70, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-09-30 15:44:22', 1),
(71, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-01 05:30:05', 1),
(72, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-01 05:34:52', 1),
(73, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-01 05:35:06', 1),
(74, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-01 10:20:48', 1),
(75, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-01 10:21:36', 1),
(76, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-01 10:22:43', 1),
(77, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-01 10:24:10', 1),
(78, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-01 10:25:00', 1),
(79, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-01 10:25:50', 1),
(80, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-01 10:26:37', 1),
(81, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-01 10:27:27', 1),
(82, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-01 10:28:05', 1),
(83, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-01 10:28:41', 1),
(84, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-01 13:31:35', 1),
(85, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-01 13:42:11', 1),
(86, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-02 06:20:19', 1),
(87, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-02 06:22:06', 1),
(88, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-02 10:27:32', 1),
(89, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-02 10:43:01', 1),
(90, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-02 10:46:12', 1),
(91, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-02 14:14:37', 1),
(92, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-03 12:31:48', 1),
(93, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-04 09:48:27', 1),
(94, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-04 17:37:22', 1),
(95, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-04 17:41:48', 1),
(96, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-05 09:57:34', 1),
(97, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', NULL, '2024-10-05 10:00:01', 0),
(98, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-05 10:00:09', 1),
(99, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-05 11:55:07', 1),
(100, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-05 11:57:50', 1),
(101, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-05 11:59:59', 1),
(102, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-05 15:04:48', 1),
(103, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-05 15:48:23', 1),
(104, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-05 15:48:35', 1),
(105, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-05 16:12:27', 1),
(106, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-05 16:18:11', 1),
(107, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-06 11:40:19', 1),
(108, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-06 16:48:56', 1),
(109, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-09 09:09:40', 1),
(110, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-10 10:09:41', 1),
(111, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-10 13:14:49', 1),
(112, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-10 13:15:43', 1),
(113, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-10 13:39:47', 1),
(114, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-11 12:48:41', 1),
(115, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-11 13:07:03', 1),
(116, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-11 13:11:23', 1),
(117, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-11 13:16:59', 1),
(118, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-12 05:19:12', 1),
(119, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-12 09:41:24', 1),
(120, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-12 09:49:13', 1),
(121, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-12 14:20:58', 1),
(122, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-13 09:00:02', 1),
(123, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 09:27:10', 1),
(124, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-13 10:12:38', 1),
(125, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 12:19:09', 1),
(126, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'mengistuhaile@tekhaf.com', 5, '2024-10-13 13:19:41', 1),
(127, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 13:56:25', 1),
(128, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 13:56:42', 1),
(129, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 13:57:39', 1),
(130, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 14:13:41', 1),
(131, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 14:17:48', 1),
(132, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 14:18:20', 1),
(133, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 14:22:32', 1),
(134, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 14:24:51', 1),
(135, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 14:28:48', 1),
(136, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-13 14:29:09', 1),
(137, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 14:29:25', 1),
(138, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-13 14:29:59', 1),
(139, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 14:30:35', 1),
(140, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 14:32:24', 1),
(141, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 14:44:06', 1),
(142, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 14:46:06', 1),
(143, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 14:46:51', 1),
(144, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 14:49:12', 1),
(145, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 14:57:30', 1),
(146, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 14:58:52', 1),
(147, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-13 14:59:45', 1),
(148, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 15:00:34', 1),
(149, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 15:01:05', 1),
(150, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 15:04:19', 1),
(151, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 15:07:38', 1),
(152, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 15:10:00', 1),
(153, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 15:14:11', 1),
(154, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 15:35:58', 1),
(155, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 15:36:20', 1),
(156, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 15:36:30', 1),
(157, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 15:37:07', 1),
(158, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 15:37:32', 1),
(159, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 15:38:10', 1),
(160, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'mengistuhaile@tekhaf.com', 5, '2024-10-13 15:38:41', 1),
(161, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'mengistuhaile@tekhaf.com', 5, '2024-10-14 06:09:26', 1),
(162, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-14 06:11:30', 1),
(163, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'mengistuhaile@tekhaf.com', 5, '2024-10-14 06:14:27', 1),
(164, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-14 06:15:48', 1);

-- --------------------------------------------------------

--
-- Table structure for table `auth_permissions_users`
--

DROP TABLE IF EXISTS `auth_permissions_users`;
CREATE TABLE IF NOT EXISTS `auth_permissions_users` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) UNSIGNED NOT NULL,
  `permission` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `auth_permissions_users_user_id_foreign` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `auth_permissions_users`
--

INSERT INTO `auth_permissions_users` (`id`, `user_id`, `permission`, `created_at`) VALUES
(1, 4, 'me.edit', '2024-09-30 10:05:42'),
(2, 4, 'me.security', '2024-09-30 10:05:42'),
(3, 4, 'qpmmetrics.delete', '2024-09-30 10:05:42'),
(4, 4, 'qpmmetrics.edit', '2024-09-30 10:05:42'),
(5, 4, 'departments.create', '2024-10-01 05:31:33'),
(6, 4, 'departments.settings', '2024-10-01 05:31:33'),
(7, 4, 'departments.view', '2024-10-01 05:31:33');

-- --------------------------------------------------------

--
-- Table structure for table `auth_remember_tokens`
--

DROP TABLE IF EXISTS `auth_remember_tokens`;
CREATE TABLE IF NOT EXISTS `auth_remember_tokens` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `selector` varchar(255) NOT NULL,
  `hashedValidator` varchar(255) NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `expires` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `selector` (`selector`),
  KEY `auth_remember_tokens_user_id_foreign` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `auth_token_logins`
--

DROP TABLE IF EXISTS `auth_token_logins`;
CREATE TABLE IF NOT EXISTS `auth_token_logins` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(255) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `id_type` varchar(255) NOT NULL,
  `identifier` varchar(255) NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `date` datetime NOT NULL,
  `success` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_type_identifier` (`id_type`,`identifier`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
CREATE TABLE IF NOT EXISTS `brands` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `brandname` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `brandstatus` int(10) DEFAULT NULL,
  `accountid` int(10) DEFAULT NULL,
  `userid` int(10) DEFAULT NULL,
  `categoryid` int(10) DEFAULT NULL,
  `createdat` datetime DEFAULT NULL,
  `updatedat` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cash_register_machine`
--

DROP TABLE IF EXISTS `cash_register_machine`;
CREATE TABLE IF NOT EXISTS `cash_register_machine` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `accountid` int(10) DEFAULT NULL,
  `userid` int(10) DEFAULT NULL,
  `clientid` int(10) DEFAULT NULL,
  `taxcenterid` int(10) DEFAULT NULL,
  `mrcnumber` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `mrcdescriptions` mediumtext COLLATE utf8_unicode_ci,
  `mrcserialnumber` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `mrcterminaltype` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `mrcterminalnumber` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `mrcmake` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `mrcmodel` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `totalnumberofreset` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `mrctype` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `lastmrcservicedate` datetime DEFAULT NULL,
  `lastphysicalreceiptnumber` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `lastdailyzreportnumber` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `lastrefundreceiptnumber` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `lastprogrammemoryversion` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8_unicode_ci,
  `isdeleted` int(10) NOT NULL DEFAULT '0',
  `deletedat` datetime DEFAULT NULL,
  `createdat` datetime DEFAULT NULL,
  `updatedat` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `cash_register_machine`
--

INSERT INTO `cash_register_machine` (`id`, `accountid`, `userid`, `clientid`, `taxcenterid`, `mrcnumber`, `mrcdescriptions`, `mrcserialnumber`, `mrcterminaltype`, `mrcterminalnumber`, `mrcmake`, `mrcmodel`, `totalnumberofreset`, `mrctype`, `lastmrcservicedate`, `lastphysicalreceiptnumber`, `lastdailyzreportnumber`, `lastrefundreceiptnumber`, `lastprogrammemoryversion`, `notes`, `isdeleted`, `deletedat`, `createdat`, `updatedat`) VALUES
(19, 29, NULL, 425, NULL, 'BEN0003660', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2018-09-01 00:00:00', NULL, '1', NULL, NULL, NULL, 0, NULL, NULL, '2018-12-03 13:24:53'),
(20, 124, NULL, 1485, NULL, 'BEB000001', 'BEB000001', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2018-09-07 00:00:00', NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2018-09-07 09:38:14');

-- --------------------------------------------------------

--
-- Table structure for table `cash_register_machine_services`
--

DROP TABLE IF EXISTS `cash_register_machine_services`;
CREATE TABLE IF NOT EXISTS `cash_register_machine_services` (
  `id` int(10) NOT NULL,
  `mrcid` int(10) DEFAULT NULL,
  `accountid` int(11) DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `servicetype` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `servicestartat` datetime DEFAULT NULL,
  `serviceendat` date DEFAULT NULL,
  `nextserviceat` date DEFAULT NULL,
  `nextservicealertat` date DEFAULT NULL,
  `nextserviceremindbefore` int(10) NOT NULL DEFAULT '5',
  `ercareportreferencenumber` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `ercareportat` datetime DEFAULT NULL,
  `isdeleted` int(10) DEFAULT NULL,
  `deletedat` datetime DEFAULT NULL,
  `createdat` datetime DEFAULT NULL,
  `updatedat` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `categoryname` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` mediumtext COLLATE utf8_unicode_ci,
  `type` int(10) NOT NULL DEFAULT '2',
  `accountid` int(10) UNSIGNED DEFAULT NULL,
  `userid` int(10) UNSIGNED DEFAULT NULL,
  `isdeleted` int(10) UNSIGNED DEFAULT '0',
  `deletedat` datetime DEFAULT NULL,
  `createdat` datetime DEFAULT NULL,
  `updatedat` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `categoryname`, `description`, `type`, `accountid`, `userid`, `isdeleted`, `deletedat`, `createdat`, `updatedat`) VALUES
(1, 'Furniture', NULL, 2, 1, 1, 0, NULL, '2020-07-07 00:00:00', '2020-07-07 16:51:09'),
(2, 'Medicine', 'Medicine', 2, 1, 1, 0, NULL, NULL, '2020-07-07 16:51:51');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
CREATE TABLE IF NOT EXISTS `clients` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `userid` int(11) UNSIGNED DEFAULT NULL,
  `clientname` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `tin` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `vat` varchar(45) CHARACTER SET latin1 DEFAULT NULL,
  `town` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `subcity` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `kebele` varchar(45) CHARACTER SET latin1 DEFAULT NULL,
  `wereda` varchar(45) CHARACTER SET latin1 DEFAULT NULL,
  `housenumber` varchar(45) CHARACTER SET latin1 DEFAULT NULL,
  `web` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `primaryemail` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `secondaryemail` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `contactperson` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `workphone` varchar(45) CHARACTER SET latin1 DEFAULT NULL,
  `notes` longtext COLLATE utf8_unicode_ci,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1661 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `userid`, `clientname`, `tin`, `vat`, `town`, `subcity`, `kebele`, `wereda`, `housenumber`, `web`, `primaryemail`, `secondaryemail`, `contactperson`, `workphone`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1003, 3, 'GOHE PRINTING PRESS', '0001032394', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'gohe_print@yahoo.com', NULL, 'Gohe Printing Press', '0911202331', '', '2017-08-01 11:23:48', NULL, NULL),
(1004, 3, 'ABIOT GUDETA GC', '0002587611', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abiy.nigusse@yahoo.com', NULL, 'Abiot Gudeta', '0911853738', '', '2017-08-01 12:16:16', NULL, NULL),
(1005, 3, 'HILIYA ENGINEERING', '0039668945', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'musti.neji@gmail.com', NULL, 'mustefa Ahmedin', '+251911218293', '', '2017-08-01 13:54:36', NULL, NULL),
(1006, 3, 'SIMBA PRIVATE LIMITED COMPANY', '0000153443', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'simba_plc@yahoo.com', NULL, 'Serway Girma', '0911127065', '', '2017-08-02 08:58:34', NULL, NULL),
(1007, 3, 'NIAT ENGINEERING PLC', '0004727950', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'niateng@ethionet.et', NULL, 'NIAT ENGINEERING PLC', '+251-911-512716', '', '2017-08-02 09:00:42', NULL, NULL),
(1008, 3, 'ENEYEW ALEM', '0019333036', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'anteneh2002@gmail.com', NULL, 'Eneyew Alem', '0911529018', '', '2017-08-02 09:29:28', NULL, NULL),
(1009, 3, 'NGINES AFRICA', '0052362806', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'fissehat@ngines.net', NULL, 'Fisseha Tafesse', '0911827326', '', '2017-08-02 10:02:08', NULL, NULL),
(1010, 3, 'MULUGETA GIRMA CONSTRUCTION MATERIAL RENTAL', '0000541624', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'directsolarenergy90@gmail.com', NULL, 'Mulugeta Girma', '251936010972', '', '2017-08-02 14:05:38', NULL, NULL),
(1011, 3, 'ANJETA CONSTRUCTION PLC', '0051998476', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Abiot Maseresha', '0912733266', '', '2017-08-02 15:03:50', NULL, NULL),
(1012, 3, 'MAALAB SCIENTIFIC EQUIPMENTS (L) PVT LTD', '0000000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'maa@maalabs.com', NULL, 'P.K. Mahanty', '+91-40-23 801070/71/72/73', '', '2017-08-02 15:13:03', NULL, NULL),
(1013, 3, 'WONDWOSSEN ASEFFA B.C', '0000002506', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'wabcon.wa@gmail.com', NULL, 'Wondwossen Aseffa', '0911202655', '', '2017-08-03 09:43:21', NULL, NULL),
(1014, 3, 'SANYI WAKGARI GC', '0000000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hawi2w@yahoo.com', NULL, 'Hawi Wakgari', '+251 91 003 1930', NULL, '2017-08-03 16:49:10', '2017-08-08 22:56:11', NULL),
(1015, NULL, 'ANTENEH TIRUBER', '0000000000', '', '', '', '', '', '', '', '', NULL, '', '', '', '2017-08-04 10:14:55', '2017-08-04 18:14:55', NULL),
(1016, NULL, 'RELA PRINTING PRESS', '0004055942', '', '', '', '', '', '', '', 'relaprinting@yahoo.com', NULL, 'Sisay Tadesse', '+251 91 141 3886 / +251 91 152 4040', '', '2017-08-04 10:22:24', '2017-08-04 18:22:24', NULL),
(1017, NULL, 'ZEDE ENGINEERING PLC', '0003289814', '', '', '', '', '', '', '', '', NULL, 'Dr. Abiy', '0911516765', 'zede@ethionet.et, abiyzede@gmail.com', '2017-08-04 10:55:58', '2017-08-04 18:57:12', NULL),
(1018, NULL, 'BRIDGE CONSTRUCTION PLC', '0003271505', '', '', '', '', '', '', '', 'bridgeconstructionplc@yahoo.com', NULL, '', '+251 930100449', '+251 966215745\r\n\r\n+251 930100449\r\n\r\n', '2017-08-04 11:10:29', '2017-08-04 19:10:29', NULL),
(1019, 3, 'HAMRAWI PROMOTION SERVICE', '0000512043', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hamrawip@yahoo.com', NULL, 'Genet Atlaw', '0911253305/0911608809/0969145337', NULL, '2017-08-04 11:24:11', '2017-08-04 19:30:26', NULL),
(1020, 3, 'MUVE UP CONSTRUCTION PLC', '0045865673', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yaredteferi2005@gmail.com', NULL, 'Yared Tefera', '0911533159', '', '2017-08-04 16:56:58', NULL, NULL),
(1021, 3, 'WELKITE LAMESSA GENERAL CONTRACTOR', '0010802993', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'welkite2@yahoo.com', NULL, 'Tigist Yemane', '+251913567212', '', '2017-08-05 09:16:51', NULL, NULL),
(1022, 3, 'AKLILU DINKU', '0016649150', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'aklilu752@gmail.com', NULL, 'Aklilu Dinku', '0934433333', '', '2017-08-05 09:19:35', NULL, NULL),
(1023, 3, 'SOLOMON TILAHUN B.C.', '0000257290', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'stila78@yahoo.com,sollong1@gmail.com', NULL, 'Solomon Tilahun', '+251 91 167 1069 / 0911524465', '', '2017-08-05 10:05:16', NULL, NULL),
(1024, 3, 'ABESELOM ABRAHAM GENERAL CONTRACTOR', '0008048063', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abese22@gmail.com', NULL, 'Abeselom Abraham', '+2510911424734', '', '2017-08-05 10:08:05', NULL, NULL),
(1025, 3, 'ELILLY INTERNATIONAL HOTEL', '0000560448', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'info@elillyhotel.com', NULL, 'Tesfaye Amenu', '0922728318/911604941', '', '2017-08-05 10:12:17', NULL, NULL),
(1026, 3, 'ALEXANDER YIBRAH TYRE & BATTERY', '0005678136', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'aliksavana@yahoo.com', NULL, 'Alexander Yibrah', '0911651394', '', '2017-08-07 11:04:16', NULL, NULL),
(1027, 3, 'ESMAEL HAJI MUSTEFA', '0005395147', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'esmael.mustefa@gmail.com', NULL, 'Esmael Haji', '0911113432, 0931550954', '', '2017-08-07 11:17:43', NULL, NULL),
(1028, 3, 'GREEN UTOPIA TOUR & TRAVEL PLC', '0024058971', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'info@greenutopiatour.com,natiabera@yahoo.com', NULL, 'Nathnaiel Abera', '+251911233240', '', '2017-08-07 11:41:37', NULL, NULL),
(1029, 3, 'FELEMA CONSTRUCTION PLC', '0016371304', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'felemaconst@gmail.com', NULL, 'Selamawit W/Michael', '0911602663', '', '2017-08-07 13:34:52', NULL, NULL),
(1030, 3, 'SISAYTEREFE', '0008466081', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Sisay Terefe', '0925300000', '', '2017-08-08 11:50:22', NULL, NULL),
(1031, 3, 'HELEN DESTA KIDANU CONSTRUCTION', '0043853766', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'helendesta94@yahoo.com', NULL, 'Helen Desta', '0930098473', '', '2017-08-08 12:32:06', NULL, NULL),
(1032, NULL, 'AKEBA ENGINEERING PLC', '0045151333', '', 'ADDIS ABABA', '', '', '', '', '', 'sirajademv@gmail.com', NULL, 'Siraj', '0929917931', '', '2017-08-08 12:44:18', '2017-08-08 20:44:18', NULL),
(1033, 3, 'DROGA PHARMA PLC', '0045080232', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pharmadroga@gmail.com', NULL, 'Henok Teka ', '0913667537 /0112734554', '', '2017-08-08 16:40:23', NULL, NULL),
(1034, 3, 'DAVE PLUMPING', '0016929260', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dawitplumping3@gmail.com', NULL, 'Dawit Mekonnen', '0912656117', '', '2017-08-09 11:32:19', NULL, NULL),
(1035, 3, 'TSEGAYE MEKONNEN GC', '0013061784', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tsegish.wrie@gmail.com', NULL, 'tsegaye', '0913888668', '', '2017-08-09 12:11:04', NULL, NULL),
(1036, 3, 'CGCOC', '0000037598', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'songhongliang@cgcoc.com.cn', NULL, 'SONG', '0912653165', '', '2017-08-09 14:06:53', NULL, NULL),
(1037, 3, 'GIDEY TSEGAYE KASSA GWWC-3', '0001179695', '', '', '', NULL, '', '', '', '', NULL, 'Gidey Tsegaye', '0911933512', '', '2017-08-09 14:54:58', '2018-04-01 11:25:01', NULL),
(1038, 3, 'TOWERS CONSULT PLC', '0003185882', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'afework.amare.aa@gmail.com,zufmar1@gmail.com', NULL, 'Afework Amare / Dawit Tadewos', '0911232683, 0911235056, 0918773143', '', '2017-08-09 16:00:29', NULL, NULL),
(1039, 3, 'HYTECH NATURAL DRILLERS PLC', '0043515816', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'shgelebu8@gmail.com, des.fikir@gmail.com', NULL, 'Solomon Halfom Tesfya', '0910303886', NULL, '2017-08-09 16:41:55', '2017-08-10 00:44:22', NULL),
(1040, 3, 'GSI ALUMINUM IMPORT AND WORKS', '0004387510', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'gyeluv@gmail.com', NULL, 'Girum Shewangzaw', '0911259976 / 0911928380', '', '2017-08-10 10:32:38', NULL, NULL),
(1041, 3, 'HABTAMU BIAZEN DATABASE ACTIVITIES AND DATABASE ADMINISTRATION', '0001020305', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'habtamub901@gmail.com', NULL, 'Habtamu Biazen', '+251913055896', '', '2017-08-10 13:12:05', NULL, NULL),
(1042, 3, 'QUEENS HIGIENIC PLC', '0005305138', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yilmaqueens@yahoo.com', NULL, 'Yilma Kabtamu', '0911660813', '', '2017-08-10 13:15:21', NULL, NULL),
(1043, 3, 'MULUWORK GETAHUN CONSTRUCTION MACHINERY RENTAL', '0000672463', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yonas.getinet@yahoo.com', NULL, 'Yonas Getnet', '0911213539', '', '2017-08-10 13:38:29', NULL, NULL),
(1044, 3, 'NAAJIRA HUMAN MEDICINE & MEDICAL SUPPLIES WHOLESALER', '0005120884', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abeyach@gmail.com', NULL, 'Abeya', '0911822672', '', '2017-08-10 14:18:23', NULL, NULL),
(1045, 3, 'ABEBE GIRMAYE BC', '0004131063', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abebeasfaw78@yahoo.com', NULL, 'Abebe Girmay & Aberham Dissassa', '0910073217', NULL, '2017-08-10 00:00:00', NULL, NULL),
(1046, 3, 'FEKEDE ALEMU CONSTRUCTION PLC', '0004374933', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'fekeaastu2015@gmail.com', NULL, 'Fekede Alemu', '0911546688', '', '2017-08-11 09:46:28', NULL, NULL),
(1047, 3, 'ABRHAM ZERABRUK', '0044471310', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abzeryohans@gmail.com', NULL, 'Abrham Zerabruk', '0914747375, 0942731444', '', '2017-08-11 09:51:25', NULL, NULL),
(1048, 3, 'RO AB TECHNOLOGY SOLUTION P.L.C', '0044867028', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'roabtechology@gmail.com', NULL, 'Robel Gaddisse', '0911439473/0911693807', '', '2017-08-11 11:51:14', NULL, NULL),
(1049, 3, 'AH CONSULTING', '0054477787', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kedgart@ahcul.com', NULL, 'Edgart Katarahweire', '+256776947779', NULL, '2017-08-11 13:24:57', '2017-08-12 03:50:04', NULL),
(1050, 3, 'ADDIS KEBEDE GENERAL TRADING', '0006689675', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Adkeb10@gmail.com', NULL, 'Addis Kebede', '0918341070', NULL, '2017-08-11 16:18:20', '2017-08-12 03:49:50', NULL),
(1051, 3, 'DEREJE WENDEMU DERA GC', '0040939963', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dere3399@gmail.com', NULL, 'Dereje Wendemu', '0977387819', '', '2017-08-12 10:41:10', '2017-08-12 18:44:50', NULL),
(1052, 3, 'ABRAHAM ESHETU BUILDING CONTRACTOR', '0004950421', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abrahmr8@gmail.com', NULL, 'Abraham Eshetu', '+251911512824', '', '2017-08-12 10:45:25', '2017-08-12 18:48:41', NULL),
(1053, 3, 'KETOLET PHARMACEUTICALS PLC', '0051425821', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ketoletpharma38@gmail.com', NULL, 'Keresa Fetene', '0911709474/0930483838', '', '2017-08-14 10:43:35', '2017-08-14 18:50:12', NULL),
(1054, 3, 'BERHANU MULU GC', '0004901934', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'berhanumulu@yahoo.com', NULL, 'berhanu mulu', '0929932681', '', '2017-08-14 11:07:25', '2017-08-14 19:09:42', NULL),
(1055, 3, 'ASEPH ENGINEERING', '0000471573', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'btfmar@yahoo.com', NULL, 'Martha Beyene', '+251-930 32 84 66, 251- 911 243435', '', '2017-08-14 12:56:43', '2017-08-14 20:58:44', NULL),
(1056, 3, 'TES-LEGES TRADING PLC', '0004424557', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tesfaye457@Gmail.com', NULL, 'Tesfaye Legesse', '+251911507716', '', '2017-08-14 13:35:24', '2017-08-14 21:36:18', NULL),
(1057, 3, 'YAZMI TECHNOLOGY CONSULTING PLC', '0053238109', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sales@yazmi.com', NULL, 'Michael Adenew', '+251116722528', '', '2017-08-14 13:51:47', '2017-08-14 21:54:53', NULL),
(1058, 3, 'TIRWO ENGINEERING PLC', '0037610568', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'fitwie@gmail.com', NULL, 'FITWI GEBREMESKEL', '09 11 93 39 07 / 09 11 39 13 27', '', '2017-08-14 15:29:08', '2017-08-14 23:31:17', NULL),
(1059, 3, 'GEOFANA EIA & PROJECT CONSULTANCY', '0004797052', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'messedesse@gmail.com', NULL, 'Mesele Desalegn', '0930109120', '', '2017-08-14 15:31:41', '2017-08-14 23:41:13', NULL),
(1060, 3, 'PAPA GENERAL TRADING PLC', '0041375191', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abu_sis@yahoo.com', NULL, 'Abebe Kelemie', '0911217235', '', '2017-08-15 10:30:55', '2017-08-15 18:35:18', NULL),
(1061, 3, 'MIKADA ENGINEERING AND TRADING PLC', '0016231248', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Genetmillion@gmail.com', NULL, 'Genet million zeleke', '+251911453277', '', '2017-08-15 12:00:53', '2017-08-15 20:07:02', NULL),
(1062, 3, 'ZEKALAY GENERAL TRADING PLC', '0005103055', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'zekalaysales@gmail.com, nigus_azaria@yahoo.co.uk, gzekarias@rocketmail.com', NULL, 'Zekarias Hadush / Nigus G/Egziabher', '0930013701 / 0911524513', '', '2017-08-15 15:39:42', '2017-08-15 23:41:18', NULL),
(1063, 3, 'TERA COMPUTER & STATIONERY IMPORT', '0010978706', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abiy.siyum1@gmail.com', NULL, 'Abiy Siyume', '0911258853', '', '2017-08-15 16:09:49', '2017-08-16 00:14:30', NULL),
(1064, 3, 'ESKENDER JEMAL CONSTRUCTION MACHINERY RENTAL', '0005155256', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'eskenderjemal@gmail.com', NULL, 'Eskender Jemal', '093003358/0912503003', '', '2017-08-16 10:14:03', '2017-08-16 18:16:18', NULL),
(1065, 3, 'BUSINESS FRANCE', '0004845071', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'magali.pialat@businessfrance.fr, belien.gezahegn@businessfrance.fr', NULL, 'Magali Pialat, Belien Gezahegn', '0939951808', '', '2017-08-16 10:34:57', '2017-08-16 18:35:18', NULL),
(1066, 3, 'MH ENGINEERING PLC', '0000018468', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'FETENEGA@YAHOO.COM,contactitserve@gmail.com', NULL, 'FETEN NEGA', '+251 91 143 5649', 'ADD, BOLE ALEM BULIDING #2 5TH FLOOR', '2017-08-16 10:38:02', '2017-08-16 22:51:33', NULL),
(1067, NULL, 'GENFEL CAR RENT', '0024478923', '', '', '', '', '', '', '', 'genfelcarrental@gmail.com', NULL, 'Debritu Getu', '0911180996 / 0912502865 / 0929383183', '', '2017-08-16 14:10:25', '2017-08-16 22:16:25', NULL),
(1068, NULL, 'AWOL AHMED G.C.', '0046660453', '', '', '', '', '', '', '', 'awol.0105@gmail.com', NULL, 'Awol Ahmed', '', '', '2017-08-16 14:56:30', '2017-08-16 22:58:49', NULL),
(1069, NULL, 'YONAS LETTA IMPORTER', '0002151991', '', '', '', '', '', '', '', 'yonasdaily@gmail.com', NULL, '', '', '', '2017-08-16 15:04:36', '2017-08-16 23:05:00', NULL),
(1070, NULL, 'SEBSIBE GEZU BC', '0004713369', '', '', '', '', '', '', '', 'sebsibegezu2007@gmail.com', NULL, 'SEBSIBE GEZU', '+251911517534', '', '2017-08-16 15:38:34', '2017-08-16 23:38:34', NULL),
(1071, 3, 'SY GENERAL TRADING PLC', '0038404103', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sygeneraltradingplc@gmail.com', NULL, 'Sileshi Abera', '0930106500', '', '2017-08-17 09:30:33', '2017-08-17 17:32:37', NULL),
(1072, 3, 'TEWDROS YESHITLA', '0046670389', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Tewdros Yeshitla', '0911145704', '', '2017-08-17 10:11:31', '2017-08-17 18:14:25', NULL),
(1073, 3, 'NANODAS TRADE & INDUSTRY PLC', '0005943148', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'nanoplc@live.co.uk', NULL, 'Daniel Akuma', '0911255243', '', '2017-08-17 10:37:18', '2017-08-17 18:39:24', NULL),
(1074, 3, 'ABYOT AYKA WWC', '0031481044', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abyotay@gmail.com', NULL, 'Abyot Ayka', '0935401335', '', '2017-08-17 11:49:20', '2017-08-17 19:50:51', NULL),
(1075, 3, 'GRACE CAR RENT', '0003723228', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'girumbinny@yahoo.com', NULL, 'Girum Befekadu', '251911568458', '', '2017-08-17 11:52:20', '2017-08-17 19:53:52', NULL),
(1076, 3, 'RAMA CONSTRUCTION PLC.', '0000023228', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ramahq@ramaconstructionplc.com', NULL, 'Rama Construction Plc.', '0116-463290', '', '2017-08-17 14:31:26', '2017-08-17 22:32:17', NULL),
(1077, 3, 'MARAKISOFT TECHNOLOGIES PLC', '0003826419', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'info@marakisoft.com', NULL, '', '0115544646', 'Bole Aberus Building 6th floor 607A', '2017-08-17 16:18:46', '2017-08-18 00:20:48', NULL),
(1078, 3, 'HAILU MANESHO GC', '0002998624', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Hailu Manesho', '0911115476,0911150156,0911474099,0910084184', '', '2017-08-17 16:21:29', '2017-08-18 00:30:49', NULL),
(1079, NULL, 'DOUBLE M ENGINEERING AND CONSTRUCTION P.L.C', '0000014646', '', '', '', '', '', '', '', 'doublemengplc@gmail.com', NULL, 'Mesfin Tilahun', '0911206529', '', '2017-08-17 16:34:04', '2017-08-18 00:36:17', NULL),
(1080, 3, 'RUBICON ENGINEERING PLC', '0043745973', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yehenew1@gmail.com', NULL, 'Yehenew Solomon', '+251930100563', '', '2017-08-18 09:18:22', '2017-08-18 17:24:29', NULL),
(1081, 3, 'KIMFLASH TRADING PLC', '0043328142', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'meftuh@kimflash.com', NULL, 'meftuh abdella', '0912602292', '', '2017-08-18 09:25:03', '2017-08-18 17:31:15', NULL),
(1082, 3, 'GEODAN ENGINEERING PLC', '0049399819', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'geodaneng@gmail.com', NULL, 'Daniel Ayalew', '+251913344130', '', '2017-08-18 09:31:42', '2017-08-18 17:38:20', NULL),
(1083, 3, 'MENGISTU FEKADU GENERAL AND WATER WORKS CONTRACTOR', '0016180260', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mengistudure@gmail.com', NULL, 'Mengistu Fekadu', '0930012987', '', '2017-08-18 10:13:54', '2017-08-18 18:15:50', NULL),
(1084, 3, 'ABEBAW ABEBE TRANSPORTER', '9999999999', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'theabebawnote@gmail.com', NULL, 'Dereje Abebe', '0911204467/0911526242', NULL, '2017-08-18 11:01:03', '2017-09-28 10:06:25', NULL),
(1085, 3, 'KENERA INTERNATIONAL TRADING PLC', '0004395111', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kit@ethionet.et, zabera@keneraint.com', NULL, 'Zinash Abera', '0911738317', '', '2017-08-18 14:58:04', '2017-08-18 22:59:51', NULL),
(1086, 3, 'MEDHIN GEBREANENIA GENERAL TRADING', '0006726377', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'med.ganenia@gmail.com, imstill12@gmail.com', NULL, 'Medhin Gebreanenia', '+251914314390, +251911224377', '', '2017-08-18 16:16:13', '2017-08-19 00:17:57', NULL),
(1087, 3, 'AHMED YESUF GENERAL IMPORTER', '0050101594', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'anwaryesuf345@gmail.com', NULL, 'Ahmed Yesuf', '', '', '2017-08-18 16:34:29', '2017-08-19 00:36:35', NULL),
(1088, 3, 'YIRGALEM WORKU G.C.', '0003208614', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yirgalemworku@gmail.com', NULL, 'Yirgalem Worku', '+251911732017 / +251929907782', '', '2017-08-19 11:02:16', '2017-08-19 19:02:52', NULL),
(1089, 3, 'MERID TADESSE BC', '0003609587', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'meridtadesse@gmail.com', NULL, 'Merid Tadesse', '0911515434', '', '2017-08-19 11:56:29', '2017-08-19 20:05:33', NULL),
(1090, 3, 'ULTIMATE PRINTING PRESS P.L.C', '0004590733', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dzemui@yahoo.com, ultimateprintingpress@gmail.com', NULL, 'Dawit Zemui, Elsa Ashagre ', '0911207122, 0911305499, 0114661071', '', '2017-08-21 08:42:00', '2017-08-21 16:43:07', NULL),
(1091, 3, 'FANOS INTERNATIONAL TRADING', '0005964030', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'u2joel@gmail.com', NULL, 'Fanos International Trading', '0118-962462, 0911462281', '', '2017-08-21 09:51:34', '2017-08-21 17:55:18', NULL),
(1092, 3, 'CAS COMPUTER AND STATIONERY', '0026745164', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'belygun@gmail.com', NULL, 'Belay Lemlem', '0911509978', '', '2017-08-21 13:55:10', '2017-08-21 21:56:00', NULL),
(1093, 3, 'EXPLOREMORE CONSULTANTS PLC', '0054553012', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'emconsultants2017@gmail.com', NULL, 'Jibril Osman', '+251 919 31 35 44', '', '2017-08-21 15:09:48', '2017-08-21 23:12:27', NULL),
(1094, 3, 'HIRUT G/KRISTOS GWWC', '0013220421', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'solmoni1964@gmail.com', NULL, 'Hirut G/Kristos', '0911449275 / 0930078203 / 0962502626', NULL, '2017-08-21 17:39:54', '2017-08-22 02:19:19', NULL),
(1095, 3, 'YEMISRAK CHORA G.C PLC', '0015645584', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'HENOKWOLDEMICHEAL@YAHOO.COM', NULL, 'BIRUK GIRMACHEW', '0913575078', '', '2017-08-22 09:15:17', '2017-08-22 17:18:28', NULL),
(1096, 3, 'SAB MANAGEMENT & DEVELOPMENT CONSULTANCY PLC', '0004292967', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'smyt@ethionet.et', NULL, 'SAB Management & Development Consultancy PLC', '0911 404223', '', '2017-08-22 09:57:23', '2017-08-22 17:59:28', NULL),
(1097, 3, 'HUSSEN ALI', '0005235324', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Hussen Ali', '0912057884', '', '2017-08-22 09:59:59', '2017-08-22 18:06:31', NULL),
(1098, 3, 'ARTMETAL WROUGHT IRON WORKS AND SUPPLY', '0005345880', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'artmetalethiopia@gmail.com', NULL, 'Juhar Hassen', '0911505599', '', '2017-08-22 10:07:01', '2017-08-22 18:09:44', NULL),
(1099, 3, 'SOFOMOR TOUR AND TRAVEL PLC', '0003999592', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sofomar2@ethionet.et', NULL, 'Shelemew', '0911229513', '', '2017-08-22 10:30:09', '2017-08-22 18:32:04', NULL),
(1100, 3, 'WERETA INTERNATIONAL BUSINESS PLC', '0004466281', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'wib@weretaib.com', NULL, 'Tadesse Mihiretie', '091 1233521', '', '2017-08-22 10:32:17', '2017-08-22 18:38:10', NULL),
(1101, 3, 'HASSEN MOHAMMED JEMAL ', '0010636396', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Hassen Mohammed', '0911562222', '', '2017-08-22 12:48:54', '2017-08-22 20:52:10', NULL),
(1102, 3, 'NEBEYU HAILE MEKONNEN', '0044143416', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Nebeyu2_m@hotmail.com', NULL, 'Nebeyu Haile mekonnen', '0911030007', '', '2017-08-22 13:14:58', '2017-08-22 21:17:40', NULL),
(1103, 3, 'CHAIN ENGINEERING PLC', '0004734302', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mengstiet@yahoo.com', NULL, 'Mengstie Teshome', '0911970703', '', '2017-08-22 15:27:16', '2017-08-22 23:31:38', NULL),
(1104, 3, 'ABEBE HAREGEWAYN IMPORTER', '0026095854', '', '', '', NULL, '', '', '', 'rediete.a@gmail.com', NULL, 'Rediete.h Abebe', '0913307707', '', '2017-08-22 15:53:28', '2018-04-01 10:33:35', NULL),
(1105, 3, 'TADAL TRADING PLC', '0037526590', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tadaltrading@gmail.com', NULL, 'Alem Tadesse', 'tadaltrading@gmail.com', '', '2017-08-22 16:49:53', '2017-08-23 00:51:55', NULL),
(1106, 3, 'ULTIMATE CONSTRUCTION', '0005980914', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ultimateconstruction7@gmail.com', NULL, 'Birhanesilase Assefa', '0911217349/0911656249', '', '2017-08-23 09:19:10', '2017-08-23 17:21:24', NULL),
(1107, 3, 'BKAT ENGINEERING AND TRADING PLC', '0044590604', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dackbin@yahoo.com', NULL, 'Biniam Kiflu', '0930295198', NULL, '2017-08-23 09:38:50', '2017-08-23 17:42:34', NULL),
(1108, 3, 'UDS INTERNATIONAL P.L.C', '0000327684', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'info@uds-int.com', NULL, 'Mahlet Admasu', '0913053382', '', '2017-08-23 09:58:10', '2017-08-23 18:00:04', NULL),
(1109, 3, 'SYSTRON ADVERTISING PLC', '0004456662', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'systron@ethionet.et', NULL, 'Sofonias Dessalegn', '+251-911-202109', NULL, '2017-08-23 10:44:54', '2017-08-23 18:56:58', NULL),
(1112, 3, 'BERHANU KENENI BC', '0023506783', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kebera2005@gmail.com', NULL, 'Berhanu Keneni', '0915322090', NULL, '2017-08-23 10:57:40', '2017-08-23 19:04:48', NULL),
(1113, 3, 'AS COMPUTER ACCESSORY AND STATIONARY', '0037288082', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'zolaadane10@gmail.com', NULL, 'Aster Shiferaw Gizaw', '0913717274 / 0910492713', '', '2017-08-23 11:17:19', '2017-08-23 19:19:45', NULL),
(1114, 3, 'BIRUK KAL TRADING PLC', '0024940475', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bikatplc@gmail.com', NULL, 'Teferi Getachew', '251911510741', '', '2017-08-23 06:50:48', '2017-08-23 14:53:55', NULL),
(1115, 3, 'CRAFTS CONSTRUCTION PLC', '0005444997', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tesfayyisak@gmail.com', NULL, 'Yisak Tesfaye', '0912500905', '', '2017-08-23 08:17:46', '2017-08-23 16:19:34', NULL),
(1116, 3, 'DIRIBA DEFERSHA GENERAL CONTRACTOR', '0000055611', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hubenna@ymail.com', NULL, 'Diriba Defersha Amosha', '+251 11 651 41 52', '', '2017-08-24 01:14:49', '2017-08-24 09:16:09', NULL),
(1117, 3, 'PARAGON ENGINEERING PLC', '0023131716', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'demesami@yahoo.com', NULL, 'Demelash Samuel', '0911727884', '', '2017-08-24 01:18:10', '2017-08-24 09:18:31', NULL),
(1118, 3, 'ELIAS GEBREHIWOT BC', '0000728016', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'menni_2005@yahoo.com', NULL, 'Elias Gebrehiwot', '0913074998', '', '2017-08-24 01:38:28', '2017-08-24 09:38:54', NULL),
(1119, 3, 'ANSOL PRESS TECH PLC', '0040111169', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kubisole@gmail.com', NULL, 'Solomon Lemma', '0911258226', '', '2017-08-24 02:04:44', '2017-08-24 10:07:35', NULL),
(1120, 3, 'HOPE ARCHITECTS AND ENGINEERING CONSULTANCY', '0045913238', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'alem.work@yahoo.com', NULL, 'Alem Worku', '0911246826', '', '2017-08-24 03:28:23', '2017-08-24 11:30:36', NULL),
(1121, 3, 'SIGMA ENGINEERING PRODUCTS AND SOLUTIONS PLC', '0038452814', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sigmasepas@gmail.com', NULL, 'Melkamzer Tsega or Meron Denku', '0912 70 47 49 or 0913 206291', '', '2017-08-24 04:08:45', '2017-08-24 12:10:23', NULL),
(1122, 3, 'ABAT IMPORT & EXPORT PLC', '0023670053', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abatexport@gmail.com', NULL, 'Alemu Belete', '0911228571, 0116392232', '', '2017-08-24 06:02:00', '2017-08-24 14:03:37', NULL),
(1124, 3, 'WECARE PHARMACEUTICALS PLC', '0021421070', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'birshabera@outlook.com', NULL, 'Berhanu Abera', '+251911797245', NULL, '2017-08-24 07:08:48', '2017-08-24 15:09:14', NULL),
(1125, 3, 'TSEGAYE KASSAHUN PRIVATE PUBLIC TRANSPORT', '0000002496', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tsegayetransport@gmail.com', NULL, 'Tsegaye Kassahun', '0911215279 / 0913741717', '', '2017-08-25 02:13:42', '2017-08-25 10:14:27', NULL),
(1126, 3, 'MY FEND TRADING PLC', '0049325665', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'myfendplc@gmail.com', NULL, 'Girma Bersisa', '251 93 062 7627', '', '2017-08-25 04:04:09', '2017-08-25 12:05:41', NULL),
(1129, 3, 'TEKLEBERHAN AMBAYE CONSTRUCTION', '0003464279', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'girmadawit87@yahoo.com', NULL, 'Girmadawit Teshome (Tendering Officer)', '0911797403', '', '2017-08-25 06:23:15', '2017-08-25 14:25:01', NULL),
(1130, 3, 'SUDCA DEVELOPMENT CONSULTANTS', '0003458706', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'andushe@gmail.com, abiyot.tilahun18@gmail.com', NULL, 'Andualem Taye', '+251911242403 / 0912076073', '', '2017-08-28 09:40:48', '2017-08-28 17:49:25', NULL),
(1131, 3, 'LEMI CONSULTING & ENGINEERING PLC', '0046157686', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'lemiconsulting08@gmail.com', NULL, 'Hussen Endre', '+251911713388', '', '2017-08-28 11:00:45', '2017-08-28 19:03:26', NULL),
(1132, 3, 'WOYN CHEMICALS GENERAL BUSINESS PLC', '0005960632', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'woynchem@gmail.com', NULL, 'Haileyesus', '+251911524982', '', '2017-08-28 15:02:18', '2017-08-28 23:03:48', NULL),
(1133, 3, 'ADDISU BEWEKETU & YOHANNES GC', '0051306247', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ferehiwot.1234@gmail.com', NULL, 'Addisu getnet', '+251949991919', '', '2017-08-28 15:15:59', '2017-08-28 23:18:23', NULL),
(1134, 3, 'BELES ENGINEERING PLC', '0011730824', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'belesengineering@gmail.com', NULL, 'Tenalem Ayenew', '0911230110 / 091334979', '', '2017-08-28 15:18:41', '2017-08-28 23:21:04', NULL),
(1135, 3, 'BEHA CONSTRUCTION PLC', '0003208670', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yefii@yahoo.com', NULL, 'Ephrem Eyassu', NULL, NULL, '2017-08-28 15:41:26', '2018-01-19 14:26:15', NULL),
(1136, 3, 'AL-ASR INDUSTRIES PRIVATE LIMITED COMPANY', '0003885189', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abbasrao@hotmail.com', NULL, 'ASGHAR ALI MERCHANT', '002510923517272', '', '2017-08-29 09:58:53', '2017-08-29 18:00:24', NULL),
(1137, 3, 'AHADU PLC', '0000233830', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ahaduplc2008@gmail.com', NULL, 'Akilew Banthiun', '0983293259 / 0929006017 / 0913172543', '', '2017-08-31 09:06:47', '2017-08-31 17:07:39', NULL),
(1138, 3, 'GETACHEW BEGNA GC', '0004825514', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'getachewdhunfaa@yahoo.com', NULL, 'Getachew Begna', '0930000841', '', '2017-08-31 12:35:45', '2017-08-31 20:37:53', NULL),
(1139, 3, 'TEKUR ANBESA TRADING PLC.', '0000243184', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'info@inkstonersamerica.com', NULL, 'Meseker Mekuria', '091 174 5245', '', '2017-08-31 13:23:03', '2017-08-31 21:26:25', NULL),
(1140, 3, 'TSEGAYE MERAWI WWC AND GC', '0037065091', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tsegayemerawi@yahoo.com', NULL, 'Tsegaye Merawi', '0911718272,0935201286', '', '2017-08-31 13:54:17', '2017-08-31 21:56:48', NULL),
(1141, 3, 'MESFIN SOLOMON CONSTRUCTION', '0003179143', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mahcon.ma@gmail.com', NULL, 'Mesfin Solomon', '0911225766', '', '2017-08-31 14:55:30', '2017-08-31 22:57:20', NULL),
(1142, 3, 'MUGEB ENGINEERING', '0023281113', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Mulugeta G/Tensae', '0911786121', '', '2017-08-31 15:48:41', '2017-08-31 23:57:20', NULL),
(1143, 3, 'AQUASOL ENGINEERING AND TRADING PLC', '0050995681', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Aquasolplc@gmail.com', NULL, 'Getu Degefa', '+251911854625', '', '2017-08-31 16:07:52', '2017-09-01 00:08:15', NULL),
(1144, 3, 'GOBETENA ENGINEERING PLC', '0051009293', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hailu2078@gmail.com', NULL, 'Tekeste Gebrehiwot Hailu', '0911874851, 0922712049', '', '2017-09-02 09:36:28', '2017-09-02 17:36:51', NULL),
(1145, 3, 'WALAHU GC PLC', '0040283938', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ythaimano@gmail.com', NULL, 'Yemanebrehan', '+251911633657', '', '2017-09-02 10:43:45', '2017-09-02 18:45:27', NULL),
(1146, 3, 'TADELE NIGATIE GC', '0016457424', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tadiemek19@gmail.com', NULL, 'Tadele Nigatie', '0924272990', '', '2017-09-04 10:38:35', '2017-09-04 18:42:53', NULL),
(1147, 3, 'NEXUS INVESTMENT SOLUTION PLC', '0004055927', '', 'addis ababa', '', '', '', '', '', 'nexus.inv@gmail.com', NULL, 'Zereyakob Belete ', '09111611370', '', '2017-09-04 15:04:05', '2017-09-04 23:12:15', NULL),
(1148, 3, 'SIATEX SRL', '0000000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'francopiani@siatex.it', NULL, 'FRANCO PIANI', '+39335330697', '', '2017-09-05 11:51:44', '2017-09-05 19:53:29', NULL),
(1149, 3, 'TEDDY DRUGS &MEDICAL SUPPLIES IMPORTER & DISTRIBUTOR', '0000051366', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ytewodroskumsa@yahoo.com', NULL, 'Tewodros Kumsa', '0911207193 or 0932479318', '', '2017-09-05 15:28:12', '2017-09-05 23:30:26', NULL),
(1150, 3, 'WAYU GUDURU INTERNATIONAL BUSINESS PLC', '0031075260', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'shibru.wgib@gmail.com', NULL, 'Shibru Birhanu Ferede', '+251911429808', '', '2017-09-06 09:09:21', '2017-09-06 17:10:39', NULL),
(1151, 3, 'YAMI CONSTRUCTION AND MACHINERY RENTAL PLC', '0027353781', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hiwotie2006@yahoo.com', NULL, 'Hiwotie Wondem', '0944739414 / 0911066580', '', '2017-09-06 09:11:12', '2017-09-06 17:15:09', NULL),
(1152, 3, 'GMH PHARMA INDUSTRY AND TRADING P.L.C', '0044857822', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'gmhpharmaa@gmail.com', NULL, 'Berihu W/Gebriel', '+251912018690', '', '2017-09-06 09:15:52', '2017-09-06 17:18:21', NULL),
(1153, 3, 'MICRO SUN AND SOLUTIONS PLC.', '0000037187', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'salesmss@ethionet.et,melenk@mssmea.com', NULL, 'Bluye Haddis, Kalkidan Kassaye, Mekonnen Tadesse', '011 5 550 90 40', '', '2017-09-06 09:18:35', '2017-09-06 17:22:16', NULL),
(1154, 3, 'INFO MIND SOLUTIONS PLC', '0001446921', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hilina@ethiojobs.net', NULL, 'Hilina Legese', '+251911514849', '', '2017-09-06 09:22:52', '2017-09-06 17:26:57', NULL),
(1155, 3, 'LINE PLUS IMPORTER', '0008365064', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'linekinfe@yahoo.com', NULL, 'Line Kinfe', '+251913618903', '', '2017-09-06 09:27:13', '2017-09-06 17:34:33', NULL),
(1156, 3, 'MARKAN TRADING PLC', '0025001061', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tarekegn@markantrading.com', NULL, 'Tarekegn Gizaw', '+251911211757', '', '2017-09-06 10:24:28', '2017-09-06 18:26:22', NULL),
(1157, 3, 'G/HIWOT MIRUTS ELECTROMECHANICAL ENGINEERING', '0054917209', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'gmiruts@gmail.com', NULL, 'G/Hiwot Miruts', '0912811578', '', '2017-09-06 13:25:59', '2017-09-06 21:30:53', NULL),
(1158, 3, 'DIMA-MARWA INDUSTRY AND TRADING P.L.C', '0054105517', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dima.marwa1@gmail.com', NULL, 'Haki Sebhat', '+251944114101', '', '2017-09-06 16:17:44', '2017-09-07 00:19:07', NULL),
(1159, 3, 'HANNA YIGEZU', '0001463888', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hannayigezuhailu1@yahoo.com', NULL, 'Hanna Yigezu', '0911234736', '', '2017-09-08 14:54:46', '2017-09-08 22:55:10', NULL),
(1160, 3, 'YESAKOR TECHNOLOGY', '0003132167', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'girum@yesakor.com', NULL, 'Girum Assefa', '+251 91 151 9123', '', '2017-09-08 15:49:21', '2017-09-08 23:51:25', NULL),
(1161, 3, 'BROW PHARMACEUTICALS PLC', '0046134032', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'asfawmed@yahoo.com', NULL, 'Asfaw Tessema', '0911104500', '', '2017-09-09 08:51:02', '2017-09-09 16:55:27', NULL),
(1162, 3, 'RELLAY ENGINEERING PLC', '0045249261', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'habtamukidanemariam@gmail.com', NULL, 'Habtamu Kidanemariam', '0929291253', '', '2017-09-09 11:49:43', '2017-09-09 19:51:31', NULL),
(1163, 3, 'MIKESIRA IMPORTER', '0024931612', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mikesiranew@gmail.com', NULL, 'Michael Emiru', '0912116458', '', '2017-09-12 10:42:59', '2017-09-12 18:46:27', NULL),
(1164, 3, 'NEJASHI PRINTING PRESS PLC', '0000611119', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'nejashipress@gmail.com', NULL, 'Abdella Seid', '0911518687 / 0929900066', '', '2017-09-12 12:04:47', '2017-09-12 20:06:23', NULL),
(1165, 3, 'ASSEFA BERHE CONSTRUCTION', '0001556097', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'assefaberhe70@gmail.com', NULL, 'Assefa Berhe', '0920959258', '', '2017-09-12 13:35:41', '2017-09-12 21:36:59', NULL),
(1166, NULL, 'ABADIR ENGINEERING PLC', '0003023258', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abadiren@ethionet.et', NULL, 'Khalid Ali', '+251 911201353,0114422903', NULL, '2017-09-13 09:16:54', '2020-12-30 13:14:04', NULL),
(1167, 3, 'CLASSIC CONSULTING ENGINEERS PLC', '0003159137', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kebelete@gmail.com', NULL, 'Belete Ketema', '0911687661', '', '2017-09-13 14:08:26', '2017-09-13 22:10:16', NULL),
(1168, 3, 'RAIY PHARMA PLC', '0049754681', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'raiypharma@gmail.com', NULL, 'Eyerusalem Berhanemeskel', '0912053967', '', '2017-09-13 14:10:37', '2017-09-13 22:16:07', NULL),
(1169, 3, 'ELEDA MINERAL AND INDUSTRIAL TRADING PLC', '0053663145', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'eledamineraltrading@gmail.com', NULL, 'Meron Taye', '0911624454', '', '2017-09-13 14:25:25', '2017-09-13 22:27:32', NULL),
(1170, 3, 'WADA ENGINEERING PLC', '0021858029', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abebesha@yahoo.com', NULL, 'Abebe Angasa', '0911012210', '', '2017-09-13 14:58:44', '2017-09-13 23:00:01', NULL),
(1171, 3, 'ABRAHAM TEREFE', '0013991630', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abrahamterefe21@gmail.com', NULL, 'Abraham Terefe', '+251911715376', '', '2017-09-14 11:51:21', '2017-09-14 19:53:20', NULL),
(1172, 3, 'KEYLINE GENERAL PRINTING & ADVERTISING WORKS PLC', '0026392877', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'fetsumkey@gmail.com, kgpawp@gmail.com', NULL, 'Fistum Nigatu', '0911210552, 0935986031', '', '2017-09-14 13:56:34', '2017-09-14 21:57:16', NULL),
(1173, 3, 'DASSALENY NAMARRAA QIXXEESSAA', '0052468999', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Dassaleny Namarraa Qixxeessaa', '+251961626153', '', '2017-09-14 14:35:19', '2017-09-14 22:35:48', NULL),
(1174, 3, 'BIDARU CONSTRUCTION PLC', '0042902478', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'lemiejeta@yahoo.com', NULL, 'Lemmi Ejeta', '+251911503037 / +251911515555', '', '2017-09-14 14:36:16', '2017-09-14 22:44:30', NULL),
(1175, 3, 'TAF OIL PLC', '0005458236', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kassaayalew@tafoilplc.com', NULL, 'Ato Kassa', '+251930099783/90', NULL, '2017-09-15 10:27:23', '2017-09-18 11:51:04', NULL),
(1176, 3, 'CANCON CONSTRUCTION', '0017127259', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'cancon2003@gmail.com', NULL, 'Getnet Gizachew', '0911754103', '', '2017-09-15 10:47:00', '2017-09-15 18:48:17', NULL),
(1177, 3, 'BARCOT ENGINEERING AND CONSTRUCTION', '0003483779', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'barcotengandcon@gmail.com', NULL, 'Semere Beyene', '0911523022/0911470502', '', '2017-09-15 13:54:58', '2017-09-15 21:58:03', NULL),
(1178, 3, 'LILAC CONSTRUCTION', '0003994562', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'lilac.engineering@yahoo.com', NULL, 'Behailu Demeke', '0930076708', '', '2017-09-15 14:38:53', '2017-09-15 22:39:30', NULL),
(1179, 3, 'KIDITIY CONSTRUCTION', '0030377793', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kidity@gmail.com', NULL, 'Kibrom', '+251911963119 / +251912130357', '', '2017-09-15 14:54:01', '2017-09-15 22:56:44', NULL),
(1180, 3, 'ETHIO TECH ICT SOLUTION', '0052123171', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bini3347@yahoo.com', NULL, 'Biniam Demissie', '0912277951', '', '2017-09-15 14:57:07', '2017-09-15 23:00:40', NULL),
(1181, 3, 'SETS GENERAL TRADING PLC', '0000043540', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mamesets@gmail.com, yelebe@gmail.com, sets@ethionet.et', NULL, 'Zadigua Tsehay', '0911207330 / 0116459817/18', '', '2017-09-15 15:13:46', '2017-09-15 23:15:35', NULL),
(1182, 3, 'EDEN NEGASH', '0012537506', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'internationalberiki@gmail.com', NULL, 'Brhane T/Haymanot', '093007933', '', '2017-09-15 15:32:45', '2017-09-15 23:34:19', NULL),
(1183, 3, 'HMT COMPUTER IMPORTER AND SOLUTIONS', '0038766172', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hmtcomis@gmail.com', NULL, 'Hailay Mezebu', '+251911505547', '', '2017-09-16 10:53:29', '2017-09-16 18:54:37', NULL),
(1184, 3, 'MEAZA STATIONERY PLC', '0000035077', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kibrommeaza@yahoo.com', NULL, 'Berekete Hagos', '0911201841', NULL, '2017-09-16 11:06:45', '2017-09-16 11:08:40', NULL),
(1185, 3, 'HOMA CONSTRUCTION PLC', '0005962081', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'homaconstructionplc@gmail.com', NULL, 'Esayas Desalegne', '0911608908', '', '2017-09-16 11:09:32', '2017-09-16 19:10:46', NULL),
(1186, 3, 'TSEHAYE ASSEFA CONSTRUCTION', '0011659952', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tsehayeasse@gmail.com', NULL, 'Tsehaye Assefa', '+251914780672', '', '2017-09-16 11:36:11', '2017-09-16 19:37:12', NULL),
(1187, 3, 'ZM CONSTRUCTION PLC', '0050694742', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bulbulamahiber2009@gmail.com', NULL, 'Zelalem Addis', '0921559205', '', '2017-09-16 11:37:33', '2017-09-16 19:44:01', NULL),
(1188, 3, 'ABEBA CONSTRUCTION EQUIPUMENTS RENTAL', '0004867315', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'g.meskelt@yahoo.com', NULL, 'G/meskel Hagos', '0930012629/0911154029', '', '2017-09-18 11:41:29', '2017-09-18 19:43:26', NULL),
(1189, 3, 'TADESSE BENTI GC & WWC', '0007491062', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tadessebenti22@gmail.com', NULL, 'Tadesse Benti ', '0911406626', '', '2017-09-18 12:15:33', '2017-09-18 20:16:58', NULL),
(1190, 3, 'GET-AS INTERNTIONAL PLC', '0000009488', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tadeledave1@yahoo.com', NULL, 'TADELE ASSEFA', '0911211443', '', '2017-09-18 14:24:31', '2017-09-18 22:24:51', NULL),
(1191, 3, 'NEJMET WATER WELL DRILLING AND CONSTRUCTION PLC', '0004363994', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sufiyan2003@gmail.com, sufian1852@gmail.com', NULL, 'Sufian Sabir', '+251 930 033672', '', '2017-09-18 14:25:15', '2017-09-18 22:29:01', NULL),
(1192, 3, 'KAENA CONSTRUCTION PLC', '0050391137', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kaenacon@gmail.com', NULL, 'Demelash Abebe', '0911490220', '', '2017-09-18 14:45:19', '2017-09-18 22:45:40', NULL),
(1193, 3, 'UNI ARK TRADING PLC', '0004618204', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uniarktp@gmail.com', NULL, 'Atkelt Girmay', '+251 911 20 39 92', '', '2017-09-19 09:05:25', '2017-09-19 17:06:19', NULL),
(1194, 3, 'KHT TAX AND FINANCIAL SERVICE CONSULTANT & AUTHORIZED ACCOUNTANT', '0005005754', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kiroshadis1958@yahoo.com', NULL, 'KHT', '0930001683', '', '2017-09-19 09:07:11', '2017-09-19 17:13:51', NULL),
(1195, 3, 'TEWODROS & K/MARIAM WWC', '0039232077', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tewokasu@gmail.com', NULL, 'Tewodros & K/Mariam', '0914543866, 0935531153', '', '2017-09-19 09:14:36', '2017-09-19 17:20:12', NULL),
(1196, 3, 'AFEWORK GIDEY GC', '0002490110', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'afeworkgidey@yahoo.com', NULL, 'Afework Gidey', '0911512927, 0911633450, 0911244590', '', '2017-09-19 09:27:26', '2017-09-19 17:29:07', NULL),
(1197, 3, 'GETFAM HOTEL', '0000014370', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'nathnael@getfamhotel.com', NULL, 'Nathnael Tewodros', '0911082408', '', '2017-09-19 09:29:30', '2017-09-19 17:32:20', NULL),
(1198, 3, 'OMEDAD PLC', '0000041086', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'salesomedad@gmail.com', NULL, 'Tizeta Belay', '0911678567 0114-655462', '', '2017-09-19 09:33:00', '2017-09-19 17:39:55', NULL),
(1199, 3, 'KA CONSTRUCTION', '0000225992', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Agezew Arega', '0930034967', '', '2017-09-19 16:26:15', '2017-09-20 00:27:47', NULL),
(1200, 3, 'MERCY FURNITURE', '0044615477', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Kebafro@gmail.com', NULL, 'Kibrom', '0913803284', '', '2017-09-19 16:36:34', '2017-09-20 00:38:03', NULL),
(1201, 3, 'SHIKUR ABUBEKER TRANSPORT', '0000696659', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'shikurabubekertransport@gmail.com', NULL, 'Yasin Abubeker', '0910557796', '', '2017-09-19 16:58:51', '2017-09-20 00:59:43', NULL),
(1202, 3, 'TECH MAHINDRA LTD', '0000000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dk00479871@techmahindra.com', NULL, 'Daniel Mequanint', '+251911510115', '', '2017-09-19 17:00:01', '2017-09-20 01:08:33', NULL),
(1203, 3, 'DESALEGN ASRADE BC', '0000078402', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'haab280@gmail.com', NULL, 'Desalegn Asrade', '0916581400', '', '2017-09-20 10:59:32', '2017-09-20 19:01:33', NULL),
(1204, 3, 'OLANI KEBEDE AYANA CONSTRUCTION', '0044174127', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'olaniayana@gmail.com', NULL, 'Olani Kebede', '094 655 5305  /091 682 4520', '', '2017-09-21 08:20:27', '2017-09-21 16:25:20', NULL),
(1205, 3, 'SAMUEL LEMME BC', '0000377336', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tersitgmariam07@gmail.com', NULL, 'Tersit', '0910852816', '', '2017-09-21 09:37:47', '2017-09-21 17:38:35', NULL),
(1206, 3, 'AWR ENERGY AND ELECTRO-MECHANICAL WORKS', '0004381711', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'anwarmuhe@yahoo.com', NULL, 'Anwar Muhe', '0911203494', '', '2017-09-21 09:39:08', '2017-09-21 17:41:24', NULL),
(1207, 3, 'SUGEBO GENERAL CONTRACTOR', '0004546694', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'robitem2015@gmail.com', NULL, 'Temesgen Yoseph', '+251-912-044889', '', '2017-09-21 09:42:14', '2017-09-21 17:46:46', NULL),
(1208, 3, 'ETHAM INTERNATIONAL TRADING PLC', '0037898564', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'etham_inter@hotmail.com', NULL, 'Hailemichael Tekle ', '+251-911255199/98', '', '2017-09-21 09:48:36', '2017-09-21 17:56:17', NULL),
(1209, 3, 'DANIEL HAILE GC', '0007058143', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'danwoud@yahoo.com', NULL, 'Daniel Haile ', '0911652791', '', '2017-09-21 09:57:19', '2017-09-21 18:01:41', NULL),
(1210, 3, 'MAYROSE CONSTRUCTION PLC', '0039184747', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mayroseconstruction335@gmail.com', NULL, 'Temesgen Syume', '0911208863/0911515020/0118697879', '', '2017-09-21 10:32:11', '2017-09-21 18:33:56', NULL),
(1211, 3, 'HAGOS ATAKLTI LABORATORY EQUIPMENTS,CHEMICALS,COMPUTER AND STATIONARY WHOLE SALER AND IMPORTER', '0044452461', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'embru28h@gmail.com', NULL, 'Hagos Ataklti', '+251914720230', '', '2017-09-21 10:34:26', '2017-09-21 18:35:47', NULL),
(1212, 3, 'DAYE MEDIA COMMUNICATION & EVNET PLC', '0044743993', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'meseretbezu@gmail.com', NULL, 'Meseret Bezu', '0912733893', '', '2017-09-21 10:52:19', '2017-09-21 18:53:44', NULL),
(1213, 3, 'AMANUEL T/HAYMANOT', '0037056703', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Zenebe663@gmail.com', NULL, 'Zenebe T/haymanot', '0935410563', '', '2017-09-21 12:35:59', '2017-09-21 20:37:58', NULL),
(1214, 3, 'KIRMAN RESEARCH AND CONSULTANCY PLC', '0054662294', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'gemokiru@yahoo.com', NULL, 'Amanuel Adnew', '0911072142, 0913052788', '', '2017-09-21 14:52:05', '2017-09-21 22:56:40', NULL),
(1215, 3, 'SYNERGY PLC', '0000488500', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'info@synergyplc.com', NULL, 'Dawit Djeregna', '+251118959213 or +251911228858', '', '2017-09-21 15:50:10', '2017-09-21 23:52:05', NULL),
(1216, 3, 'MH SANITARY WARES AND PIPES SHOP', '0030752271', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'messay_dear@yahoo.com', NULL, 'MESSAY HAILEMARIAM', '0911116028', '', '2017-09-22 09:11:30', '2017-09-22 17:18:08', NULL),
(1217, 3, 'INFOMED TECHNOLOGIES PLC', '0000118302', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'infomed@infomedtec.com', NULL, 'Menelik Yabowork', '+251911214124', '', '2017-09-22 09:18:47', '2017-09-22 17:21:52', NULL),
(1218, 3, 'YONAS ABERA PHARMACEUTICAL', '0006762815', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'paniceface@gmail.com', NULL, 'Yonas Abera', '+251929338467', '', '2017-09-22 09:22:14', '2017-09-22 17:26:28', NULL),
(1219, 3, 'TADIOS GETACHEW', '0004250410', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'getachew.biniyam@yahoo.com', NULL, 'Biniyam Getachew', '0911246637', '', '2017-09-22 10:42:19', '2017-09-22 18:43:05', NULL),
(1220, 3, 'DEREJE DESTA PRACTICING ARCHITECTURE', '0003938781', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ddesta@yahoo.com', NULL, 'Dereje Desta', '0911682352, 0911048643', '', '2017-09-22 10:56:49', '2017-09-22 18:59:11', NULL),
(1221, 3, 'TOSEMAYAN TRADING PLC', '0040279763', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'solotil@yahoo.com', NULL, 'Solomon Tilahun', '0933917508', '', '2017-09-22 10:59:30', '2017-09-22 19:06:05', NULL),
(1222, 3, 'SHIMELIS H/YESUS GC', '0000014130', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'shimelis@yahoo.com', NULL, 'Shimelis H/yesus', '0930000603', '', '2017-09-22 14:47:14', '2017-09-22 22:48:10', NULL),
(1223, 3, 'TGYF TRADING', '0000346505', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'teshomemekonnen@gmail.com', NULL, 'Teshome Mekonnen', '0930099488', '', '2017-09-22 14:48:32', '2017-09-22 22:50:11', NULL),
(1224, 3, 'TODAY COMPUTER TECHNOLOGY PLC', '0005466291', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'fasilh@todaycomputer.com.et', NULL, 'FASIL HAILU', '0116-634323', '', '2017-09-22 14:50:35', '2017-09-22 22:58:15', NULL),
(1225, 3, 'BELAY OLANI WWC', '0000000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Belay Olani', '0910996222', '', '2017-09-22 15:31:45', '2017-09-22 23:35:59', NULL),
(1226, 3, 'KOICA ', '0016270940', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Rediet Kebede', '0911418844', '', '2017-09-22 16:32:58', '2017-09-23 00:34:14', NULL),
(1227, 3, 'SOLOMON TSEGAY BUILDING CONTRACTOR', '0011639788', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'solomontsegay2010@gmail.com', NULL, 'Solomon Tsegay', '0948452775', '', '2017-09-23 10:44:08', '2017-09-23 18:46:18', NULL),
(1228, 3, 'INNOVATIVE IT CONSULTING', '0005713006', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'meketes@gmail.com', NULL, 'Mekete Shiferaw', '+251 911 246315', '', '2017-09-25 08:27:23', '2017-09-25 16:29:21', NULL),
(1229, 3, 'GOMEJU OIL ETHIOPIA', '0042521100', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'zehab@gomejuoil.et', NULL, 'Zehab Fikerallem or Alemtsehay H/mariam', '+251 911355926 +251 911511644', '', '2017-09-25 08:30:05', '2017-09-25 16:35:47', NULL),
(1230, 3, 'ADDISHIRUT AND FRIENDS BEAUTY PARTNERSHIP', '0051516755', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Greenviewtopography@gmail.com', NULL, 'Addis G/Medhin', '251-911-405-548', '', '2017-09-25 11:08:42', '2017-09-25 19:11:44', NULL),
(1231, 3, 'NITSU CLEANING MATERIALS PLC', '0048246662', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'nitsuplc@gmail.com', NULL, 'Elsabet G/Eyesus', '0912256420', '', '2017-09-25 11:27:12', '2017-09-25 19:29:24', NULL),
(1232, 3, 'TADKOB PLC', '0000011157', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tadkob@ethionet.et', NULL, 'TADKOB PLC', '+251911508460', '', '2017-09-25 11:48:47', '2017-09-25 19:51:26', NULL),
(1233, 3, 'BIKILA ABERA GC & WWC', '0004435422', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bcasrh@gmail.com', NULL, 'Bikila Abera', '0911490511', '', '2017-09-25 12:53:59', '2017-09-25 20:56:05', NULL),
(1234, 3, 'GOGO TRADING PLC', '0030540500', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'gogoethiopia@gmail.com', NULL, 'Martha Kahsay', '0935403372', '', '2017-09-25 14:32:37', '2017-09-25 22:34:33', NULL),
(1235, 3, 'MAY COMPUTER TRADING', '0000274597', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mehadere@yahoo.com', NULL, 'Mehadere Yitagesu', '0910555555', '', '2017-09-25 15:44:15', '2017-09-25 23:45:54', NULL),
(1236, 3, 'TAM CONSTRUCTION', '0000270522', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tamelsi@yahoo.com', NULL, 'Tamrat Iyob', '+251911500500', '', '2017-09-25 16:14:10', '2017-09-26 00:18:59', NULL),
(1237, 3, 'KIVOD TRADING PLC', '0041464278', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'haregeweinabaye@gmail.com', NULL, 'Haregewein Abay', '0911126117', '', '2017-09-26 10:41:37', '2017-09-26 18:45:33', NULL);
INSERT INTO `clients` (`id`, `userid`, `clientname`, `tin`, `vat`, `town`, `subcity`, `kebele`, `wereda`, `housenumber`, `web`, `primaryemail`, `secondaryemail`, `contactperson`, `workphone`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1238, 3, 'BEREKET ENDASHAW G.C.', '0001059349', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'naatsol@yahoo.com', NULL, 'Bereket Endashaw', '+251 0114654374, 0911205480, 0930078680', '', '2017-09-28 09:25:37', '2017-09-28 17:26:56', NULL),
(1239, 3, 'MAHEBRA TIGUHAN WOOD & METALS WORK', '0016378855', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'HOSANAKASHUN@YAHOO.COM', NULL, 'Hosana Kashun', '0911956669, 0942138289, 0111268069', 'Contact Person Wude 0910821309', '2017-09-28 09:37:25', '2017-09-28 17:43:01', NULL),
(1240, 3, 'TADESSE KEBEBE GC & WWC', '0012547510', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'le_220@yahoo.com', NULL, 'Tadesse Kebebe', '0911527808, 0911812839', '', '2017-09-28 10:23:07', '2017-09-28 18:24:05', NULL),
(1241, 3, 'ZEREU ASGEDOM CONSTRUCTION MACHINERY RENTAL', '0002829132', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ZERU ASGEDOM', '+251 91 430 0352', NULL, '2017-09-28 10:53:46', '2017-09-28 10:57:47', NULL),
(1242, 3, 'MEDTECH ETHIOPIA PVT. LTD. CO.', '0000030552', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tender@medtechethiopiaplc.com, hr@medtechethiopiaplc.com, gm@medtechethiopiaplc.com', NULL, '', '0930077917 / 09 / 29', '', '2017-09-29 10:44:37', '2017-09-29 18:46:33', NULL),
(1243, 3, 'WORKNEH GUDAY BC-2', '0000029466', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'workneh2012@gmail.com', NULL, 'Workneh Guday', '0911517796', NULL, '2017-09-29 13:48:09', '2017-09-29 13:52:30', NULL),
(1244, 3, 'SYNERGY GENERAL ENGINEERING AND ICT', '0046863267', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'synerhygeneral@gmail.com', NULL, '', '0929900810', '', '2017-09-29 13:58:17', '2017-09-29 21:59:34', NULL),
(1245, 3, 'JUPITER CAR RENT', '0052656650', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'jupitercarrent@gmail.com', NULL, 'Tihtina Tesfaye', '+251118722168. +251911500666', '', '2017-09-29 14:41:10', '2017-09-29 22:42:36', NULL),
(1246, 3, 'MAXI TECH TRADING PLC', '0003215512', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abeeji@yahoo.com', NULL, 'Abebe Ejigu', '+251918341704, 0911217058, 0930098262', '', '2017-09-29 15:11:31', '2017-09-29 23:13:03', NULL),
(1247, 3, 'AZAZH GASHAW BC', '0005100321', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'AZAZHG2007@GMAIL.COM', NULL, 'Azazh Gashaw Mossa', '+251929901522, +251911258686', '', '2017-09-29 16:48:40', '2017-09-30 00:49:37', NULL),
(1248, 3, 'HAISH TESFATSION GC & MACHINERY RENT', '0003253798', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'haishts@yahoo.com', NULL, 'Haish Tesfatsion', '0911221334, 0913666900', '', '2017-09-30 11:37:50', '2017-09-30 19:39:35', NULL),
(1249, 3, 'B.T.S GENERAL CONSTRUCTION AND SUPPLIER PLC', '0021431029', NULL, 'ADDIS ABABA', NULL, NULL, NULL, NULL, NULL, 'bekiy_bb@Yahoo.com', NULL, 'Bereket', '+251929908589', NULL, '2017-09-30 13:20:38', '2017-09-30 14:30:40', NULL),
(1250, 3, 'NETRON NETWORKS PLC', '0026099199', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'info@netronnetworks.net', NULL, 'Biruk Denekew', '0912506959', '', '2017-10-02 11:29:06', '2017-10-02 19:33:35', NULL),
(1251, 3, 'AF WATER WORKS PLC', '0040411497', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'nm_afework@yahoo.com', NULL, 'AFEWORK HAILU', '+251913204264', '', '2017-10-02 11:33:49', '2017-10-02 19:38:32', NULL),
(1252, 3, 'SIYONAT HOTEL', '0002005977', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'reservation@hotelsiyonat.com,hotelsiyonat@gmail.com,meeteshet@gmail.com', NULL, 'WORASH ENGIDAW', '0930099822', '', '2017-10-02 12:13:53', '2017-10-02 20:15:20', NULL),
(1253, 3, 'SAYT ENGINEERING P.L.C', '0000025710', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tadebekele@yahoo.com, Mikibizu@gmail.com, amer.22con@gmail.com', NULL, 'Engineer Tadesse Bekele,', '0116633578', '', '2017-10-02 12:39:17', '2017-10-02 20:41:56', NULL),
(1254, 3, 'SINTAYHU & DAWIT WATER CONSTRUCTION PARTNERSHIP', '0050641134', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'naol_bulto@yahoo.com', NULL, 'Naol', '0911714329', '', '2017-10-02 15:08:20', '2017-10-02 23:09:45', NULL),
(1255, 3, 'IDCON INFRASTRUCTURE DEVELOPMENT CONSULTANT', '0003434656', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sintesh_99@yahoo.com', NULL, 'Sentayhue Demisse', '0911230246', '', '2017-10-02 15:24:38', '2017-10-02 23:26:11', NULL),
(1256, 3, 'BERHANU AND TIRUNEH ADVERTISING AND COMMUNICATION PLC', '0037996911', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Liofrzz@gmail.com', NULL, 'Tiruneh Tigabu', '0933743150', '', '2017-10-02 16:49:17', '2017-10-03 00:50:57', NULL),
(1257, 3, 'AMANUEL BERIHU WATER AND BUILDING CONSTRUCTION', '0014210123', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'aberihu@gmail.com', NULL, 'Amanuel', '0985785013', '', '2017-10-03 08:46:33', '2017-10-03 16:48:55', NULL),
(1258, 3, 'KIBCO SERVICE & INVESTMENT PLC', '0016224748', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kibco@hotmail.com', NULL, 'Kibrom Tuemelisan', '+251 91 120 1255', '', '2017-10-03 08:49:41', '2017-10-03 16:51:24', NULL),
(1259, 3, 'ALROY CONSTRUCTION PLC', '0021026665', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'whbeyene@yahoo.com', NULL, 'Wossen Hailu', '0911206998', '', '2017-10-03 08:53:31', '2017-10-03 16:54:43', NULL),
(1260, 3, 'KY GEN.WHOLESALER &R.M SUPPLY', '0008831111', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yonascoolgossaye@gmail.com', NULL, 'Yonas Gossaye', '0935401738/39/0911875564', '', '2017-10-03 08:55:18', '2017-10-03 16:56:41', NULL),
(1261, 3, 'AMBASSEL TELLER', '0000602616', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'demebetru@gmail.com', NULL, 'Demeke Betru', '+251911127921', '', '2017-10-03 09:12:20', '2017-10-03 17:14:48', NULL),
(1262, 3, 'DES SYSTEMS & SOLUTIONS PLC', '0038471347', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'saratest2014@gmail.com, esmaelaragaw@gmail.com, demmotg@gmail.com, fasikagirma@gmail.com', NULL, 'Fasika', '0912500948', '', '2017-10-03 11:14:59', '2017-10-03 19:16:42', NULL),
(1263, 3, 'MULLEGE PLC', '0000006754', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'philiposberhanu2000@gmail.com', NULL, 'Philipose Berhanu', '0947461849, 0114426023, 0114425938', '', '2017-10-03 12:07:33', '2017-10-03 20:15:02', NULL),
(1264, 3, 'DENYS', '0044498454', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'jeanfrancois.favarel@denys.com', NULL, 'JF Favarel', '0032 495 594 735', '', '2017-10-03 14:11:07', '2017-10-03 22:12:32', NULL),
(1265, 3, 'MURA CONSTRUCTION', '0000002164', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'murezalj@yahoo.com', NULL, 'Mureza', '0116556406', '', '2017-10-03 14:12:56', '2017-10-03 22:15:32', NULL),
(1266, 3, 'BSF PHARMA PHARMACEUTICAL WHOLESALE PLC', '0050087706', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tame7538@yahoo.com', NULL, 'Fikre Seifu', '0930034520', '', '2017-10-03 14:15:50', '2017-10-03 22:18:23', NULL),
(1267, 3, 'BERHAN TOBIAW BUILDING CONTRACTOR', '0000009051', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'melake.berhan@gmail.com', NULL, 'NATNAEL SIMACHEW', '0913-469972', '', '2017-10-03 14:34:55', '2017-10-03 22:36:05', NULL),
(1268, 3, 'TSEGAYE TADESSE GC 7 AND GWWC 6', '0040657598', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tolsthegreat@gmail.com', NULL, 'Tsegaye Tadesse', '+251911002211', '', '2017-10-03 15:01:09', '2017-10-03 23:02:17', NULL),
(1269, 3, 'TONETOR GENERAL CONTRACTOR', '0033316027', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tonetor_gc@yahoo.com', NULL, 'Habtemariam Yilma', '+251910060575', '', '2017-10-04 11:00:00', '2017-10-04 19:01:02', NULL),
(1270, 3, 'NEW SEASON DEVELOPMENT PLC', '0003161061', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'nsdplctender@gmail.com', NULL, 'Yonas Tilahun', '0911230597', '', '2017-10-04 11:01:50', '2017-10-04 19:11:47', NULL),
(1271, 3, 'ADAMU ASTATKE', '0024488251', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'adamtrading26@gmail.com', NULL, 'Adamu Astatke', '+251911525821', '', '2017-10-04 11:27:26', '2017-10-04 19:28:15', NULL),
(1272, 3, 'MOHAMMED SEID GENERAL TRADING', '0010584302', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mseid3451@gmail.com', NULL, 'Mohammed Seid', '0914313451', '', '2017-10-04 12:57:22', '2017-10-04 21:03:02', NULL),
(1273, 3, 'JOWRULE INDUSTRIAL & TRADING PLC', '0049202322', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'jowruletradingplc@gmail.com', NULL, 'Yohannes Gemechu', '0931076103/0911441328/0947347624', '', '2017-10-04 15:53:13', '2017-10-04 23:54:15', NULL),
(1274, 3, 'NIGAT MECHANICAL ENGINEERING S. CO.', '0001965900', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yonas.hawaz@gmail.com', NULL, 'Yonas', '0913870776', '', '2017-10-04 15:54:37', '2017-10-04 23:56:36', NULL),
(1275, 3, 'YNB COMPUTER & COMPUTER ACCESSORIE IMPRTER', '0006879804', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ynbcomputer@gmail.com', NULL, 'Yonas Nebyou', '0930004478', '', '2017-10-05 11:17:10', '2017-10-05 19:19:37', NULL),
(1276, 3, 'ANTENEH MAMMO BUILDING AND WATER WORK CONTRACTOR', '0004773543', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'fikeant@yahoo.com', NULL, 'Anteneh Mammo', '2510911723953', '', '2017-10-05 11:56:03', '2017-10-05 19:58:10', NULL),
(1277, 3, 'ACA TRANSIT & TRADING', '0047966761', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'acatransitandtrading@gmail.com', NULL, 'Amina Abedella, Moges', '0911159337, 0911622950', '', '2017-10-05 13:39:44', '2017-10-05 21:46:14', NULL),
(1278, 3, 'ALULA & DEMLEW INSURANCE BROKER', '0003391652', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'alulaanddemlew@gmail.com', NULL, 'Betremariam Melese', '0911899461', '', '2017-10-05 13:46:27', '2017-10-05 21:51:31', NULL),
(1279, 3, 'RGH BUSINESS CENTER PLC', '0007056185', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'RGH@yahoo.com', NULL, 'Gashaw Kefele', '0911246910 / 0911841436 / 0911700599', '', '2017-10-05 15:25:16', '2017-10-05 23:28:34', NULL),
(1280, 3, 'NOBLE CONSULTING SOLUTIONS PLC', '0030559632', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'endegena.ejigu@gmail.com', NULL, 'Endegena Ejigu', '+251 91 137 2266', '', '2017-10-05 16:11:23', '2017-10-06 00:13:44', NULL),
(1281, 3, 'NEW LINE PRINTING AND ADVERTISING CO', '0005059641', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'harmonyad_pro@yahoo.com', NULL, 'Dawit Shewangizaw Terefe', '251-912-157930 / 0930033590', '', '2017-10-06 08:18:55', '2017-10-06 16:21:07', NULL),
(1282, 3, 'SEGAR CAR RENT', '0021127110', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'segarcarrent@gmail.com', NULL, 'Tesfaye Tadesse', ' Telephone No	', '', '2017-10-06 08:24:08', '2017-10-06 16:25:24', NULL),
(1283, 3, 'YAMI TYRE AND STATIONERY TRADE', '0014283508', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yalew_mw@yahoo.com', NULL, 'Yalew Mekonnen Fana', '0935403743', '', '2017-10-06 09:35:42', '2017-10-06 17:37:30', NULL),
(1284, 3, 'GIRUM, DEREBE & ADDIS CONSTRUCTION PARTNERSHIP', '0022348121', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Girum Haile', '0911469036', '', '2017-10-06 10:28:42', '2017-10-06 18:29:24', NULL),
(1285, 3, 'SOLOMON BERHANU GWWC', '0030337158', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'solomonberhanu@yahoo.com', NULL, 'Solomon Berhanu', '+251 91 206 6521', '', '2017-10-06 10:29:39', '2017-10-06 18:32:49', NULL),
(1286, 3, 'ZAF  PHARMACEUTICALS PLC', '0000034599', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tiway12@gmail.com', NULL, 'Tihitinaw Gashaye', '+251924786739', '', '2017-10-06 17:02:48', '2017-10-07 01:06:00', NULL),
(1287, 3, 'TTY PHARMACEUTICALS & MEDICAL SUPPLIES PLC', '0017264132', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ttypharma@yahoo.com', NULL, 'Tewodros Tajebe', '+251 91 1960130', NULL, '2017-10-09 08:45:32', '2017-10-10 09:10:01', NULL),
(1288, 3, 'SKN TRADING PLC', '0044715018', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'seyoumnebyou@yahoo.com', NULL, 'Nebyou Seyoum', '0911170961, 0118234060', '', '2017-10-09 08:58:02', '2017-10-09 16:58:54', NULL),
(1289, 3, 'TILAHUN CHALA IMPORT & EXPORT', '0010090554', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tilekiya@yahoo.com', NULL, 'Tilahun Chala', '0930013458', '', '2017-10-09 09:00:33', '2017-10-09 17:09:35', NULL),
(1290, 3, 'HEDBEZ BUSINESS & CONSULTANCY PLC', '0016090333', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'emana_b@yahoo.com', NULL, 'Dr. Bezabih Emana, General Manager', '0911 516578', '', '2017-10-09 09:43:55', '2017-10-09 17:45:38', NULL),
(1291, 3, 'SILKROAD TRADING ENTERPRISE', '0003280725', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'senaitdina@126.com', NULL, 'Dina', '0966921266', '', '2017-10-09 11:10:11', '2017-10-09 19:12:19', NULL),
(1292, 3, 'SINSIF CONSTRUCTION', '0011033044', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yosisa2012@gmail.com', NULL, 'Sintayehu Gebissa', '0911443383', '', '2017-10-09 11:50:52', '2017-10-09 19:54:32', NULL),
(1293, 3, 'YOG STATIONARY RETAIL TRADE', '0043494701', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yohanneslakew@gmail.com', NULL, 'Yohannes Lakew', '0911436081', '', '2017-10-09 12:50:17', '2017-10-09 20:51:40', NULL),
(1294, 3, 'HAILEGIORGIS TAMERAT BC', '0000032476', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mesfht@yahoo.com', NULL, 'Mesfin Hailegiorgis', '0911251067 / 0911465942', '', '2017-10-09 14:06:02', '2017-10-09 22:07:30', NULL),
(1295, 3, 'HG AGRI-TECH PLC', '0046127971', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'agritechethiopia@gmail.com', NULL, 'Hailu Luche', '251911668209/210226', '', '2017-10-09 14:18:03', '2017-10-09 22:19:15', NULL),
(1296, 3, 'YEWONDWOSSEN DINKU GENERAL CONTRACTOR', '0004007522', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yedinku@gmail.com', NULL, 'Yewondwossen D.', '251911527065', '', '2017-10-09 14:58:05', '2017-10-09 23:07:42', NULL),
(1297, 3, 'CHINA COMMUNICATIONS CONSTRUCTION COMPANY LTD', '0004372810', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'lhuang@cfhec.com', NULL, 'Huang Lu', '0987075097', '', '2017-10-10 10:16:04', '2017-10-10 18:23:47', NULL),
(1298, 3, 'PHAREZ STATIONERY, COMPUTER & COMPUTER ACCESSORY', '0001269936', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pharezstationery@gmail.com', NULL, 'Abeye Mesfin', '0911206602', '', '2017-10-10 11:42:13', '2017-10-10 19:43:24', NULL),
(1299, 3, 'TEKALIGN GETACHOW', '0004116074', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tkgsecsol@gmail.com', NULL, 'tekalign getachow', '0911632673', '', '2017-10-10 13:41:56', '2017-10-10 21:42:19', NULL),
(1300, 3, 'LUCKY EXPORTS', '0045735259', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sh2v1984@gmail.com', NULL, 'Shiv Kumar Singh', '0116394041', '', '2017-10-10 13:43:25', '2017-10-10 21:47:26', NULL),
(1301, 3, 'NARED GENERAL TRADING PLC', '0005310416', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'shiferawhabte@yahoo.com', NULL, 'SHIFERAW HABTE', '0911222102', '', '2017-10-10 13:47:39', '2017-10-10 21:50:02', NULL),
(1302, 3, 'EAST SHADOW IMPORT AND EXPORT PLC', '0049835557', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tarmekwel@gmail.com', NULL, 'Tariku Mekonnen Weldemichael', '+251 911 43 3606', '', '2017-10-10 15:04:55', '2017-10-10 23:06:53', NULL),
(1303, 3, 'AMG CONSTRUCTION PLC', '0020153006', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mideksaaddis@yahoo.com', NULL, 'Addis Mideksa', '251911807514', '', '2017-10-10 15:07:19', '2017-10-10 23:15:57', NULL),
(1304, 3, 'GM BUSINESS PLC', '0043612391', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'eyosina@gmail.com', NULL, 'Genet kebede', '0911970263', '', '2017-10-10 16:11:51', '2017-10-11 00:15:46', NULL),
(1305, 3, 'DAWIT ABDISSA GC', '0000029665', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dawitable@yahoo.com, zenichbad@gmail.com', NULL, 'Dawit Abdissa', '0911221517', '', '2017-10-10 16:57:51', '2017-10-11 01:00:51', NULL),
(1306, 3, 'KALEB SERVICE FARMERS HOUSE', '0000007549', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tesfayegm@kalebservice.com,bezuayehu@kalebservice.com', NULL, 'Tesfaye T/Haimanot', '+251114393653, +251920544545', '', '2017-10-11 08:05:28', '2017-10-11 16:06:23', NULL),
(1307, 3, 'MELESE AND NEWAY GC PARTNERSHIP', '0049295925', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'newseihai@gmail.com', NULL, 'Melese Getachew', '+251913728159', '', '2017-10-11 08:38:04', '2017-10-11 16:39:01', NULL),
(1308, 3, 'WEBCON CONSTRUCTION', '0029230484', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'biniyamawel@gmail.com', NULL, 'biniyam', '251917552107', '', '2017-10-11 08:49:25', '2017-10-11 16:51:56', NULL),
(1309, 3, 'ACME ENGINEERING AND TRADING PLC', '0000041895', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bittyyem@gmail.com', NULL, 'Surafel Abay', '0911456345, 0911522598', '', '2017-10-11 09:44:31', '2017-10-11 17:45:09', NULL),
(1310, 3, 'BOLE AMBASSADOR HOTEL', '0002704435', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'manaye@ambassadorhotelethiopia.com', NULL, 'Manaye Tesfaye', '0931728294', '', '2017-10-11 10:17:33', '2017-10-11 18:19:53', NULL),
(1311, 3, 'ALEMAYEHU TEFERA WWCGC', '0013838455', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'alem9817@gmail.com', NULL, 'Alemayehu Tefera', '0911892981', '', '2017-10-11 11:40:54', '2017-10-11 19:43:03', NULL),
(1312, 3, 'MYDES COMPUTER TECH', '0005246108', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'fitsumthefirst@yahoo.com', NULL, 'Fitsum Kebede', '+251930013159', '', '2017-10-11 12:19:31', '2017-10-11 20:20:59', NULL),
(1313, 3, 'ASHENAFI GENERAL CONTRACTOR', '0053592468', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ashucongc@gmail.com', NULL, 'Ashenafi Tadesse', '0911087375', NULL, '2017-10-11 13:51:40', '2017-10-11 13:59:25', NULL),
(1314, 3, 'SKHAS CONSULTANCY PLC', '0005513112', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'skhasconsultancy2012@gmail.com', NULL, 'Hirut Tibebu', '0911514670', '', '2017-10-11 14:24:17', '2017-10-11 22:25:04', NULL),
(1315, 3, 'YITAB GENERAL CONTACTOR', '0002468011', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yitabgc@yahoo.com, youus.2002.td@gmail.com', NULL, 'Tamrat Dejene', '+251 92 071 8990', '', '2017-10-11 14:41:24', '2017-10-11 22:42:13', NULL),
(1316, 3, 'MAHAFUZ ABDULKADIR HASSEN', '0038961924', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mickyzgreat@gmail.com', NULL, 'Micky', '0911258848', '', '2017-10-11 14:42:27', '2017-10-11 22:44:05', NULL),
(1317, 3, 'SALEM FANUEL', '0004215734', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'salemtrusi@gmail.com', NULL, 'Salem Fanuel', '0911466761', '', '2017-10-12 09:02:47', '2017-10-12 17:09:51', NULL),
(1318, 3, 'LIFE CONSULT PLC', '0000258282', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'liconplc@gmail.com, liconplcemp@gmail.com', NULL, 'Damtew Wolde', '0911-220-952/251-114-404890/91', '', '2017-10-12 10:24:33', '2017-10-12 18:24:51', NULL),
(1319, 3, 'KIYA', '0002720793', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sheger2007@gmail.com', NULL, 'Akalu Tesfaye', '0911660135', '', '2017-10-12 10:25:29', '2017-10-12 18:28:27', NULL),
(1320, 3, 'NETEX CAYAMAN HOLDINGS CO LTD ETH BR', '0046580796', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'derek.vp@netex-cayman.com', NULL, 'SONG YANG', '0912622313', '', '2017-10-12 15:26:09', '2017-10-12 23:27:49', NULL),
(1321, 3, 'QWERTY TRADING ENTERPRISE', '0001641800', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'freezergebru@yahoo.com', NULL, 'Freezer Gebru', '+251 91 151 9083', '', '2017-10-12 15:56:50', '2017-10-13 00:00:14', NULL),
(1322, 3, 'ADWA CONSTRUCTION', '0000792092', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mesfinseyoum10@yahoo.com', NULL, 'Mesfin Seyoum', '0911603469/0911672942', '', '2017-10-13 10:47:50', '2017-10-13 18:48:25', NULL),
(1323, 3, 'KYZ TRADE, BUILDING AND ELECTRIC MATERIAL', '0051723774', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kyztrade@gmail.com', NULL, 'Zelalem', '00251912197134', '', '2017-10-13 10:56:13', '2017-10-13 18:57:40', NULL),
(1324, 3, 'REDIET W/SENBET WATER & ELECTROMECHANICAL WORKS PLC', '0021907470', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abdidereje@gmail.com', NULL, 'Abdi Dereje', '+251 911258727', '', '2017-10-13 13:05:01', '2017-10-13 21:08:30', NULL),
(1325, 3, 'ELICO-UNIVERSAL LEATHER PRODUCTS FACTORY', '0000017382', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tatek.a@yahoo.com', NULL, 'tatek adisu', '0912491182', '', '2017-10-13 13:08:44', '2017-10-13 21:11:34', NULL),
(1326, 3, 'TATEY BUSINESS PLC', '0038013681', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tateyplc@gmail.com', NULL, 'Tadesse G/Egziabher', '0911472826', '', '2017-10-14 11:16:35', '2017-10-14 19:17:12', NULL),
(1327, 3, 'DEREJE DEBEBE', '0000000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dererock@yahoo.com', NULL, 'Dereje Debebe', '0911455430', '', '2017-10-14 11:17:36', '2017-10-14 19:19:36', NULL),
(1328, 3, 'RIB INDUSTRIAL AND COMMERCIAL PLC', '0004346757', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sisayasmare@yahoo.com', NULL, 'Sisay Asmare', '00251 911 51163', '', '2017-10-14 11:19:57', '2017-10-14 19:21:50', NULL),
(1329, 3, 'ANAHOM GIDAY', '0000000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'anahom50@gmail.com', NULL, 'Anahom Giday', '0911566842', '', '2017-10-16 09:42:22', '2017-10-16 17:43:14', NULL),
(1330, 3, 'SEMHAL ELECTROMECHANICAL', '0005386274', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'semhalelecmech19@gmail.com', NULL, 'Bisrat Nega', '0930100353', '', '2017-10-16 10:25:53', '2017-10-16 18:26:35', NULL),
(1331, 3, 'ALUYO IMPORT & EXPORT', '0039012973', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bahgeb1@gmail.com', NULL, 'BAHRE GHEBRESLASIE', '+251-937-64-57-02', '', '2017-10-16 10:44:52', '2017-10-16 18:46:40', NULL),
(1332, 3, 'DEBELA NEGERI GC', '0004866865', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'debelanegeri2@gmail.com', NULL, 'Debela Negeri', '0911656440 / 0938120470', '', '2017-10-16 13:06:01', '2017-10-16 21:07:11', NULL),
(1333, 3, 'SYDNEY TRADING', '0026477204', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'emnet_b@yahoo.com', NULL, 'Emnet Belete', '+251911220716', '', '2017-10-16 13:07:44', '2017-10-16 21:14:57', NULL),
(1334, 3, 'THEODROS NIKEDIMOS GENERAL CONTRACTOR', '0013328456', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'theodrosniky@yahoo.com', NULL, 'Theodros Nikedimos', '+251 912 50 64 74/75 // +251 914 07 48 19', '', '2017-10-17 08:48:49', '2017-10-17 16:55:12', NULL),
(1335, 3, 'CBM SYSTEM INTEGRATOR PLC', '0030679777', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'david.abijaoude@groupcbm.com,cbmsystemintegrator@gmail.com', NULL, 'David Abi Jaoude', '9611680180', '', '2017-10-17 09:10:43', '2017-10-17 17:12:17', NULL),
(1336, 3, 'MATIYAS GETANEH GENERAL CONTRACTOR', '0049272473', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'matiget225@gmail.com', NULL, 'Matiyas Getaneh', '0911130365', '', '2017-10-17 10:15:18', '2017-10-17 18:19:00', NULL),
(1337, 3, 'HAGBES PLC-HEAD OFFICE', '0000025458', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hagbeshm@ethionet.et', NULL, 'Ato Aklilu Nigatu', '0912149602', '', '2017-10-17 11:05:09', '2017-10-17 19:06:58', NULL),
(1338, 3, 'YOADA CONSTRUCTION PLC', '0000013042', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kassay2010@gmail.com', NULL, 'Kassaye H/Mariam', '0911238258', '', '2017-10-17 11:18:18', '2017-10-17 19:19:26', NULL),
(1339, 3, 'LEGESSE KASEGN BC', '0003298968', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'melakadane562@gmail.com', NULL, 'Legesse Kasegn', '0911686500, 0911037940', '', '2017-10-17 14:41:44', '2017-10-17 22:47:13', NULL),
(1340, 3, 'CHOKE ENGINEERING AND BUSINESS PLC', '0047712064', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'belay.1984@gmail.com', NULL, 'Belayneh Abeje', '0911251515', NULL, '2017-10-17 15:03:00', '2017-10-17 15:08:55', NULL),
(1341, 3, 'ZION HUMAN MEDICINE & MEDICAL SUPPLIES WHOLESALER', '0044091603', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mekonen.abel15@gmail.com', NULL, 'Abel Mekonnen', '0911252268 / 0912144996', NULL, '2017-10-17 15:12:05', '2017-11-03 20:40:13', NULL),
(1342, 3, 'SS WOOD & METAL WORK', '0000028791', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'solse@ethionet.et', NULL, 'Solomon Seyoum', '0911207183', '', '2017-10-17 15:45:19', '2017-10-17 23:46:42', NULL),
(1343, 3, 'MKTY IT SERVICES PLC', '0000006818', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'MKTY@ethionet.et, teddy@mktyethiopia.com, teddy.tilahun@gmail.com, markos@mktyethiopia.com', NULL, 'Teodros Tilahun / Markos', '0911-201346', '', '2017-10-18 08:54:16', '2017-10-18 17:01:35', NULL),
(1344, 3, 'MODERN CORPORATION FOR DRILLING WATER WELLS', '0024762164', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'salman_aljabri1@yahoo.com', NULL, 'Mr. Salman Aljabri', '0914311889', '', '2017-10-18 09:02:28', '2017-10-18 17:05:21', NULL),
(1345, 3, 'SOUND ENGINEERING SOLUTIONS PLC', '0048411957', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tiyobsta_eshete@yahoo.com', NULL, 'Addisalem Eshete', '0911370782', '', '2017-10-18 09:06:18', '2017-10-18 17:09:12', NULL),
(1346, 3, 'GIGA CONSTRUCTION PLC', '0000037399', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'gheiwot@gmail.com', NULL, 'Gebreheiwot Girmay', '0911201990', '', '2017-10-18 09:09:26', '2017-10-18 17:13:29', NULL),
(1347, 3, 'ALLEANZA TRADING PLC', '0046802734', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'fasil13178@gmail.com', NULL, 'Fasil G/Meskel', '0911610497', '', '2017-10-18 09:14:02', '2017-10-18 17:20:00', NULL),
(1348, 3, 'ETHIOPIAN WATER WORKS CONSTRUCTION ENTERPRISE', '0048380057', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ewwce.wics@gmail.com', NULL, 'Abreha Berhei', '0911742636', '', '2017-10-18 09:20:16', '2017-10-18 17:24:15', NULL),
(1349, 3, 'CONNECTTECH IT AND OFFICE SOLUTIONS PLC', '0054338711', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yonidanha@gmail.com', NULL, 'Yonatan Daniel', '0911158783', '', '2017-10-18 10:21:14', '2017-10-18 18:26:06', NULL),
(1350, 3, 'SKY LIMIT INTERNATIONAL BUSINESS PLC', '0005489332', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kassaw_abebe@yahoo.com', NULL, 'Kassaw Abebe', '+251 912 080762', '', '2017-10-18 10:26:25', '2017-10-18 18:34:40', NULL),
(1351, 3, 'FOLLIUM TRADING PLC', '0006263684', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Chomba95@gmail.com', NULL, 'Mohammed Sied', '0911239106', '', '2017-10-18 10:35:27', '2017-10-18 18:42:05', NULL),
(1352, 3, 'SHIFAK INTERNATIONAL ENGINEERING CONSULTANCY', '0031388760', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Mutzsahal@gmail.com', NULL, 'Almutz Ahmed Sahal', '00249912335814', '', '2017-10-18 10:42:50', '2017-10-18 18:47:29', NULL),
(1353, 3, 'SOLOME SEMERE BUILDING MATERIALS', '0025390346', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'samihed@gmail.com', NULL, 'Samson Tekie', '0911472710', '', '2017-10-18 11:10:55', '2017-10-18 19:17:12', NULL),
(1354, 3, 'MOHAMMED JAMIE GENERAL TRADING', '0005009548', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Mamij4@yahoo.com', NULL, 'Mohammed Jamie', '0911513986', '', '2017-10-18 13:56:41', '2017-10-18 21:58:12', NULL),
(1355, 3, 'AMANO XENNO GC', '0036888616', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tracybini02@gmail.com', NULL, 'AMANO', '0913931288', '', '2017-10-18 13:58:44', '2017-10-18 22:02:53', NULL),
(1356, 3, 'EGCD CONSTRUCTION', '0030699372', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'emuwoldeab@gmail.com', NULL, 'Emebet Woldeab', '0930106032', '', '2017-10-18 15:40:35', '2017-10-18 23:41:52', NULL),
(1357, 3, 'KASAHUN HAILU B.C', '0004316218', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kasahun49@gmail.com', NULL, 'KASAHUN HAILU', '0911792079', '', '2017-10-18 16:51:59', '2017-10-19 00:52:24', NULL),
(1358, 3, 'YUSUF HIRPO GRAIN TRADE', '0005362844', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'aymenyusuf046@gmail.com', NULL, 'Yusuf Hirpo', '0930108450', '', '2017-10-19 10:15:22', '2017-10-19 18:20:53', NULL),
(1359, 3, 'CELL TELL TRADING AND MANUFACTURING PLC', '0030540937', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yeshitla.celltelltrading@gmail.com, alemek@gmail.com,', NULL, 'Yeshitela Desalegn', '+251930077348', '', '2017-10-19 12:40:56', '2017-10-19 20:42:17', NULL),
(1360, 3, 'ELIAS SISAY GENERAL CONTERACTOR', '0054661550', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ethio123@gmail.com', NULL, 'Elias Sisay', '0921750765, 0940597080	', '', '2017-10-19 12:50:45', '2017-10-19 20:52:14', NULL),
(1361, 3, 'KISTET ELECTRO MECHANICAL PLC', '0016377859', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'areaya@gmail.com', NULL, 'Areaya Seyoum', '0913368369', '', '2017-10-19 13:32:52', '2017-10-19 21:33:32', NULL),
(1362, NULL, 'EAGAL MOHAMMED', '0000000000', '', 'DIRE DAWA', '', '', '', '', '', 'mulubrhan@gmail.com', NULL, 'Eagal Mohammed', '+251946706944', '', '2017-10-19 13:39:41', '2017-10-19 21:39:41', NULL),
(1363, 3, 'SHED GENERAL CONTRACTOR PLC', '0004372808', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'shed.general@yahoo.com', NULL, 'Alem Haile', '+251 911 446395 / +251 91 120 0832', '', '2017-10-19 14:48:05', '2017-10-19 22:48:50', NULL),
(1364, 3, 'BABLE STUDIO & PRINTING', '0003183665', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bableprint@gmail.com', NULL, 'Biruk Alemayehu Abitow', '+251-911-523333', '', '2017-10-19 15:25:55', '2017-10-19 23:26:35', NULL),
(1365, 3, 'SG CONSULTING ENGINEERS PLC', '0016053307', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'adaneb1@yahoo.com', NULL, 'Adane Badelew', '+251 91 143 0901', '', '2017-10-20 10:02:11', '2017-10-20 18:04:47', NULL),
(1366, 3, 'HAYAT HAMID GENERAL TRADING', '0055541612', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'aburedwan297@gmail.com', NULL, 'Abdulsemed Abduraheman', '0918350442', '', '2017-10-20 10:52:14', '2017-10-20 18:53:16', NULL),
(1367, 3, 'TEWODROS WEGENE', '0000000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'twegene16@gmail.com', NULL, 'Tewodros Wegene', '0912685684', '', '2017-10-20 13:12:55', '2017-10-20 21:16:31', NULL),
(1368, 3, 'B.B.G ENGINEERING P.L.C', '0038027025', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bbgplc4@gmail.com', NULL, 'Besufekad G/Tsadik', '+251-911-886262', '', '2017-10-20 13:50:14', '2017-10-20 21:53:00', NULL),
(1369, 3, 'SINAN GENERAL TRADING', '0047065582', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sinangeneraltradingplc@gmail.com', NULL, 'Wasihun Teshome', '0913057031, 0937935429', '', '2017-10-20 15:13:37', '2017-10-20 23:16:08', NULL),
(1370, 3, 'GARAD PLC', '0000012628', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abubaker.s@garadplc.com', NULL, 'Abubaker Salahadin', '+251960367460', '', '2017-10-20 15:31:51', '2017-10-20 23:32:52', NULL),
(1371, 3, 'NEBIYU ESAIYAS ATBEYA', '0015718647', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Nesaiyas@yahoo.com', NULL, 'Nebiyu Esaiyas', '0911600439', '', '2017-10-20 16:36:29', '2017-10-21 00:43:46', NULL),
(1372, 3, 'AHEADON LOGISTICS PLC', '0050503984', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'derejepuna91@yahoo.com', NULL, 'Dereje Negash', '0931312931', '', '2017-10-20 16:45:24', '2017-10-21 00:52:04', NULL),
(1373, 3, 'BREAKTHROUGH CONSTRUCTION P.L.C', '0044549814', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'breakthrough2am@gmail.com', NULL, 'Aschalew Molla', '0910923858', '', '2017-10-23 08:38:49', '2017-10-23 16:39:31', NULL),
(1374, 3, 'ESAYAS YIRGA BC', '0007264690', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'eseto2010@yahoo.com', NULL, 'Esayas Yirga ', '0911523380', '', '2017-10-23 11:34:24', '2017-10-23 19:36:17', NULL),
(1375, 3, 'DEMB ENGINEERING & TRADING PLC', '0005670390', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dembeng4@gmail.com', NULL, 'Memnon Bekele', '0911851745 / 0911314808', '', '2017-10-23 13:40:31', '2017-10-23 21:42:13', NULL),
(1376, 3, 'HERITAGE PRINTING AND TRADING PLC', '0016172062', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'marketing.heritageprinting@gmail.com', NULL, 'Hanna Zemichael', '+251 11 554 13 44/45', '', '2017-10-23 13:42:41', '2017-10-23 21:45:10', NULL),
(1377, 3, 'DROPS ENGINEERING PLC', '0005389615', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'atwores2001@yahoo.com', NULL, 'Assefa Taddele', '+251914300046', '', '2017-10-23 15:49:35', '2017-10-23 23:52:00', NULL),
(1378, 3, 'ASER CONSTRUCTION PLC', '0005095896', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yemane_ab@yahoo.com,info@aserplc.com', NULL, 'Yemane Abrha', '+251116620357', '', '2017-10-24 09:51:15', '2017-10-24 17:53:07', NULL),
(1379, 3, 'HI-TECH TECHNOLOGIES', '0002212585', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'addistwdrs747@gmail.com', NULL, 'Addis Tewodros', '0913052410', '', '2017-10-24 09:53:23', '2017-10-24 17:56:14', NULL),
(1380, 3, 'ATCON ENGINEERING PLC', '0005929632', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tsegiat@gmail.com', NULL, 'Tsegie Gebrehiwot', '0911570707 / 0911525848', '', '2017-10-24 09:56:29', '2017-10-24 18:00:28', NULL),
(1381, 3, 'LAH ENGINEERING PLC', '0055370386', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'lahengineering@gmail.com', NULL, 'Merid Aychiluhim', '0911810604/0911312172/0913069048', '', '2017-10-24 11:24:21', '2017-10-24 19:29:55', NULL),
(1382, 3, 'KASSAHUN DEMESSIE B.C.', '0004370330', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kassahundemissie72@gmail.com', NULL, 'Kassahun Demessie', '+251 91 151 32 74/0911202507', '', '2017-10-24 11:30:08', '2017-10-24 19:34:41', NULL),
(1383, 3, 'SINTAYHU WORKNEH CONSTRUCTION PLC', '0040449240', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sintayhuworkneh@gmail.com', NULL, 'Sintayhu Workneh', '0911919682/ 0935982960', '', '2017-10-24 11:56:14', '2017-10-24 19:57:08', NULL),
(1384, 3, 'SASH CONSTRUCTION PLC', '0029198026', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ashtech2007@yahoo.com', NULL, 'Ashenafi Demelash', '0911864688', '', '2017-10-24 14:26:16', '2017-10-24 22:28:29', NULL),
(1385, 3, 'AYELE G/MEDHIN (AZZEMAN HOTEL)', '0000032805', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'reservation@azzemanhotel.com', NULL, 'Ayele G/Medhin', '0944115141, 0116393232', '', '2017-10-25 09:14:41', '2017-10-25 17:20:09', NULL),
(1386, 3, 'AMBALAY RAYE TRADE AND INDUSTRIAL PLC', '0006702309', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bgawinwin@yahoo.com', NULL, 'Belay Gizachew', '+251 91 120 4554', '', '2017-10-25 09:20:25', '2017-10-25 17:24:31', NULL),
(1387, 3, 'GOETHE INSTITUT', '0000000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Yonas', '0911412571', '', '2017-10-25 09:25:39', '2017-10-25 17:26:45', NULL),
(1388, 3, 'HYDRO CONSTRUCTION & ENG. CO LTD.', '0000014899', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hydro.construction@outlook.com', NULL, 'KEFYALEW TILAHUN', '0911-209887', '', '2017-10-25 09:37:22', '2017-10-25 17:38:10', NULL),
(1389, 3, 'STANDARD PRINTING ENTERPRISE', '0001158575', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yaredstan@yahoo.com', NULL, 'Yared M Bayou', '0911523360', '', '2017-10-25 09:38:24', '2017-10-25 17:45:27', NULL),
(1390, 3, 'ENQUYE IMPORT EXPORT', '0004428644', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sales@enquyeimpex.com, fikrugtsadik@gmail.com', NULL, 'Fikru Gebretsadik', '0911515444	', '', '2017-10-25 10:06:41', '2017-10-25 18:07:21', NULL),
(1391, 3, 'NESERANESE CONSTRUCTION', '0022650688', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Kalamlak Kidane', '0911467962 / 0919176361', '', '2017-10-25 12:03:20', '2017-10-25 20:07:53', NULL),
(1392, 3, 'BEREKA CONSTRUCTION', '0000505768', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kdrscon@yahoo.com, osmangiragn@yahoo.com', NULL, 'Kedir Seid Ahmed', '0911216141', '', '2017-10-25 12:45:58', '2017-10-25 20:47:35', NULL),
(1393, 3, 'MAMAY Mhret Nega', '0022901270', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'myabiza@yahoo.com', NULL, 'Abemelek Getachew, Asmelash', '0911467076, 0932091003', NULL, '2017-10-25 13:54:42', '2017-10-25 14:05:39', NULL),
(1394, 3, 'ADANE & MIKIYAS GARMENT PLC', '0037578140', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'adaneshiferaw@yahoo.com', NULL, 'Adane Shiferaw', '0911607523', '', '2017-10-25 14:31:38', '2017-10-25 22:33:36', NULL),
(1395, 3, 'ADERGUD GENERAL TRADING', '0005118481', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'afdelafdel101@gmail.com', NULL, 'Afdel', '0930073312', '', '2017-10-25 15:08:27', '2017-10-25 23:09:16', NULL),
(1396, 3, 'DEMERA CONSTRUCTION', '0004407524', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'berhaneg2002@yahoo.com', NULL, 'Berhane G/Mariam', '0914301592', '', '2017-10-25 15:19:36', '2017-10-25 23:20:19', NULL),
(1397, 3, 'DEBAB GENERAL TRADING PLC', '0003643943', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'debabtrading@yahoo.com', NULL, 'Negede Chaka', '+251930012559/+251911 25 98 20', '', '2017-10-26 09:03:14', '2017-10-26 17:04:58', NULL),
(1398, 3, 'BUBU TRADING PLC', '0055271693', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bubutrading19@gmail.com', NULL, 'Maheletay Alem', '0911301985', '', '2017-10-26 09:05:38', '2017-10-26 17:15:16', NULL),
(1399, 3, 'DETEMO RESHID', '0000868499', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'jeyedet@yahoo.com', NULL, 'Jemila Detemo', '0911310996', '', '2017-10-26 09:55:33', '2017-10-26 17:56:36', NULL),
(1400, 3, 'BAMACON ENGINEERING PLC', '0004774751', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bamaconplc@gmail.com', NULL, 'Girma Gelaw', '0911209024', '', '2017-10-26 10:25:17', '2017-10-26 18:26:58', NULL),
(1401, 3, 'TEFERI, WENDESEN & FRIENDS LEATHER & LEATHER PRODUCTS MANUFACTURING PARTNERSHIP', '0040237523', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'robelgetachew8310@gmail.com', NULL, 'Robel Getachew', '0911573302', '', '2017-10-26 14:02:46', '2017-10-26 22:04:43', NULL),
(1402, 3, 'OUSMAN ALI', '0001397630', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'addisababa560@gmail.com', NULL, 'Ousman Ali', '0913870387', '', '2017-10-26 16:31:01', '2017-10-27 00:35:45', NULL),
(1403, 3, 'CCECC Ethiopia Construction PLC', '0027440625', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1452817178@qq.com', NULL, 'Guo Zhi', '00251929107067', NULL, '2017-10-27 08:23:16', '2017-10-27 14:06:09', NULL),
(1404, 3, 'ERTAALE GENERAL CONTRACTOR PLC', '0047392026', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Nakahmusha@gmail.com', NULL, 'Ahmed kemal', '0912030146', '', '2017-10-27 08:26:50', '2017-10-27 16:29:35', NULL),
(1405, 3, 'TOLLEN CONSULTING ARCHITECTS AND ENGINEERS', '0024422515', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tollen.architects@gmail.com', NULL, 'Teklit Okubu', '+251913989775', '', '2017-10-27 08:32:09', '2017-10-27 16:40:54', NULL),
(1406, 3, 'MELAKU BUILDING CONTRACTOR', '0038275420', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'melakuzed@gmail.com', NULL, 'Melaku Gebre & Zewdu Desta', '0931582132, 0914760427', '', '2017-10-27 11:00:33', '2017-10-27 19:06:38', NULL),
(1407, 3, 'FERES MAY CONSTRUCTION PLC', '0003945942', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'gechtikue@yahoo.com', NULL, 'Ato Getachew Tikue', '+251911007076', '', '2017-10-27 13:59:41', '2017-10-27 22:02:09', NULL),
(1408, 3, 'CGCOC HANSOM BEIJING TRADING CO. LTD. ETHIOPIA BRANCH', '0000037598', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yangpengdi@chinahansom.com', NULL, 'CGCOC HANSOM Beijing Trading Co. Ltd. Ethiopia Branch', '+251-921-757043', '', '2017-10-30 10:17:16', '2017-10-30 18:19:13', NULL),
(1409, 3, 'DAWIT AND MIRAF CONSTRUCTION AND TRADING PLC', '0043695247', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dahad22003@gmail.com', NULL, 'Dawit', '0911446395', '', '2017-10-30 10:23:43', '2017-10-30 18:29:11', NULL),
(1410, 3, 'ABEM TRAVEL AND TOUR PLC', '0004088087', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abemtravelandtour@gmail.com', NULL, 'Bezawit Demissie', '0930100030', '', '2017-10-30 15:02:34', '2017-10-30 23:02:59', NULL),
(1411, 3, 'VERDANT CONSULTING PLC', '0016993819', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bezawork@vcethiopia.com', NULL, 'Biniam Getaneh / Ahadu G/Amlak', '0911695555 / 0911232126', '', '2017-10-30 15:11:15', '2017-10-30 23:14:53', NULL),
(1412, 3, 'AMANUEL WELAY ELECTRO MECHANICAL', '0041596284', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'networkeme2007@gmail.com', NULL, 'Kidanu Abreha', '0910319571', '', '2017-10-30 15:34:18', '2017-10-30 23:35:05', NULL),
(1413, 3, 'ZINAYE GEBREMEDHIN GC', '0039501957', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'gebremedhinzinaye@gmail.com', NULL, 'Zinaye Gebremedhin', '+251 91 317 1959', '', '2017-10-30 15:35:23', '2017-10-30 23:39:38', NULL),
(1414, 3, 'AXIS TRADING P.L.C', '0054747706', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'axistrading2@gmail.com', NULL, 'Yoseph Aklilu', '+251911413309', '', '2017-10-30 15:57:17', '2017-10-30 23:58:35', NULL),
(1415, 3, 'TESFAMICHAEL, YISAK, GIRMA & FRIENDS BUILDING AND ROAD CONSTRUCTION', '0055550886', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'addisliv01@gmail.com', NULL, 'Addis Alemayhue', '0912947811', '', '2017-10-31 11:54:50', '2017-10-31 19:55:51', NULL),
(1416, 3, 'WUBESHET RAHEMO GC', '0041226109', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'wubvsbire@gmail.com', NULL, 'Wubeshet Rahemo', '0931110096, 0911757172', '', '2017-10-31 12:16:30', '2017-10-31 20:22:26', NULL),
(1417, 3, 'SOLOMON ESHETE & CO.', '0001127134', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sol2000e@yahoo.com', NULL, 'SOLOMON ESHETE NEGASH', '+251911404989', '', '2017-10-31 13:25:16', '2017-10-31 21:26:54', NULL),
(1418, 3, 'ADDP PRINTING SERVICES', '0045331463', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'addprintingservices@gmail.com', NULL, 'ADDIS GEBREMESKEL BERHE', '0909540110', '', '2017-11-01 09:19:43', '2017-11-01 17:27:07', NULL),
(1419, 3, 'SCORIA ENGINEERING PLC', '0050481845', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, '', '', '', '2017-11-01 11:40:38', '2017-11-01 19:42:27', NULL),
(1420, 3, 'OLANI DEBELA BC', '0012336366', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'olanidebella@yahoo.com', NULL, 'Olani Debela', '0911181923, 0919883689', '', '2017-11-02 11:26:58', '2017-11-02 19:28:38', NULL),
(1421, 3, 'GIRMA TAFESSE GC', '0000329490', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'shiftaf@yahoo.com', NULL, 'Girma Tafesse', 'shiftaf@yahoo.com', '', '2017-11-02 11:47:28', '2017-11-02 19:50:14', NULL),
(1422, 3, 'NUED CONSTRUCTION', '0000762056', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'nah.mas456@gmail.com', NULL, 'Nahom G/Silase', '0930003121/ 0911076416', '', '2017-11-02 14:56:41', '2017-11-02 22:57:35', NULL),
(1423, 3, 'TANA CONSTRUCTION PLC', '0054685192', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tana7392@gmail.com', NULL, 'Tana Tibebu', '0918782149', '', '2017-11-02 15:15:14', '2017-11-02 23:16:38', NULL),
(1424, NULL, 'MESFIN INDUSTRIAL ENGINEERING PLC', '0000044986', '', 'Addis Ababa', '', '', '', '', '', 'amsaludamtew@gmail.com', NULL, 'Amsalu Damtew', '+251913034964, 0114709501', 'Bole sub city, behaind Anbesa Garage', '2017-11-03 10:50:00', '2017-11-03 18:50:12', NULL),
(1425, 3, 'M.Y. ALPHA GENERAL TRADING PLC', '0003161855', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'alphatourscar@gmail.com', NULL, 'Hailu Mekonnen', '0911210537', NULL, '2017-11-03 10:55:02', '2017-11-04 18:29:18', NULL),
(1426, 3, 'ANIWAR ALIY', '0042736174', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mam_mua@yahoo.com', NULL, 'Mohammed Hussien', '0911311283', NULL, '2017-11-03 13:12:49', '2017-11-03 21:19:58', NULL),
(1427, 3, 'SB AND YG CONSTRUCTION PLC', '0043767676', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sbandyg@gmail.com', NULL, 'Simon Berhe', '0911865026 / 0962172963', 'Due to over paid on last year payment (Etender ETB 2000 + VAT)\r\nI extended 3 months on the current payment.', '2017-11-03 15:14:03', '2017-11-04 02:00:46', NULL),
(1428, 3, 'INTAPS CONSULTANCY PLC', '0003970882', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'info@intaps.com, ademissew@gmail.com', NULL, '', '0116604088', '', '2017-11-04 10:24:26', '2017-11-04 18:25:16', NULL),
(1429, 3, 'ABYISSINA ENGINEERING S. CO.', '0052212299', NULL, 'ADDIS ABABA', NULL, NULL, NULL, NULL, NULL, 'tekagoytom20@gmail.com', NULL, 'Goitom Teka', '0932778275', NULL, '2017-11-06 11:03:28', '2017-11-06 20:07:38', NULL),
(1430, 3, 'INTERFACING ETHIOPIA COMPUTING PLC', '0003317669', NULL, 'ADDIS ABABA', NULL, NULL, NULL, NULL, NULL, 'interfacing33@gmail.com,berhane.haile@gmail.com', NULL, 'Eskinder Tesfu', '+251967281600/+251911125025', NULL, '2017-11-06 11:55:43', '2017-11-06 21:22:35', NULL),
(1431, 3, 'CONVERGENT TECHNOLOGIES PLC', '0004130983', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'convergent_t@yahoo.com', NULL, 'Demis Asfaw', '0911226710', '', '2017-11-07 08:03:14', '2017-11-07 17:04:37', NULL),
(1432, 3, 'ABUGIDA EDUCATIONAL CONSULTANCY AND TRAINING PLC', '0003168900', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'assefadk@gmail.com', NULL, 'Assefa Demissie', '+2510911528615', '', '2017-11-07 11:20:16', '2017-11-07 20:22:30', NULL),
(1433, 3, 'ENDAMECH TECHNICAL SERVICE', '0007851238', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'endamech@gmail.com', NULL, 'Endayenew Molla', '0929035152', '', '2017-11-07 11:35:11', '2017-11-07 20:41:20', NULL),
(1434, 3, 'BEHAILU YESHITLA GENERAL CONTRACTOR', '0017119737', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'billy1622003@gmail.com', NULL, 'Behailu Yeshitla ', '0911930715', '', '2017-11-07 14:22:18', '2017-11-07 23:24:42', NULL),
(1435, 3, 'SELAMAWIT LEGESE IMPORT', '0038298160', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'selamwitlegesse@gmail.com', NULL, 'Yonas Wolde', '0916581812', '', '2017-11-07 14:30:03', '2017-11-07 23:30:39', NULL),
(1436, 3, 'DBWH CONSTRUCTION ENTERPRISE', '0023388685', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hkbilisa@gmail.com', NULL, 'H/Mariam Kebede', '0911457616', '', '2017-11-07 15:13:00', '2017-11-08 00:16:43', NULL),
(1437, 3, 'ABEBE & SUED', '0002997577', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sabesha@gmail.com', NULL, 'Sued', '0911305688', '', '2017-11-07 15:43:05', '2017-11-08 00:46:09', NULL),
(1438, 3, 'BIRHANE HAILE BUILDING CONTRACTOR', '0000032940', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'menberewondimu@yahoo.com', NULL, 'Menbere', '+251912196723', '', '2017-11-08 11:03:43', '2017-11-08 20:06:46', NULL),
(1439, 3, 'AG NET TRADING IMPORTER & SOLUTIONS', '0038094322', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'agnetplc@gmail.com', NULL, 'Alene G/Hiwot', '0911933172, 0925473349', '', '2017-11-08 14:39:25', '2017-11-08 23:43:39', NULL),
(1440, 3, 'WARYT MULUTILA INTERNATIONAL PLC', '0000011302', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'utut1022@yahoo.com', NULL, 'Tihitina Legesse', '+251911245201', '', '2017-11-08 16:40:58', '2017-11-09 01:41:44', NULL),
(1441, 3, 'SILVER CONSTRUCTION PLC', '0051123478', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'nurilawol@gmail.com', NULL, 'Nuredin', '0912953777', '', '2017-11-08 16:42:13', '2017-11-09 01:45:05', NULL),
(1442, 3, 'ETAM CONSTRUCTION PLC', '0048087729', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'amsei164@gmail.com', NULL, 'Amsalu Felegehiwet', '+251-943-074777', '', '2017-11-09 09:02:33', '2017-11-09 18:05:42', NULL),
(1443, 3, 'DOBA INDUSTRIAL TRADING PLC', '0000025524', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'seyfualem@gmail.com, hdebalkie@yahoo.cim', NULL, 'Doba Industrial Trading PLC', '+251-911-149294 / +251-911-228628', '', '2017-11-09 09:06:00', '2017-11-09 18:09:27', NULL),
(1444, 3, 'DABBLE M CONSTRUCTION ', '0005479450', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dabblemesfin@gmail.com', NULL, 'Mesfin Mekonnen ', '0911235451', '', '2017-11-09 09:14:04', '2017-11-09 18:14:27', NULL),
(1445, 3, 'MOHAMMED ABDELA WOOD TRADE', '0026286012', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mezidasani@gmail.com', NULL, 'Mohammed Beshir', '0911235751 / 0912667247', '', '2017-11-09 09:22:09', '2017-11-09 18:29:09', NULL),
(1446, 3, 'ANDNET TRADING & PRINTERS PLC', '0000044414', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'andnettrading@gmail.com', NULL, 'Selamawit Yilma', '0025-114422464, 0114431738,00251911211017', '', '2017-11-09 09:29:54', '2017-11-09 18:39:32', NULL),
(1447, 3, 'ENDALKACHEW & TIGIST ELECTROMECHANICAL CONTRACTORS', '0038826326', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'entem123@gmail.com', NULL, 'Endalkachew Tilahun', '0930106419', '', '2017-11-09 09:39:46', '2017-11-09 18:42:05', NULL),
(1448, 3, 'MSNA TRADING PLC', '0052766632', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mohaseimnur@yahoo.com', NULL, 'Mohammed Ahmed', '251911219027/426083', '', '2017-11-09 09:46:42', '2017-11-09 18:50:36', NULL),
(1449, 3, 'D.S.M TECH TRADING PLC', '0017184911', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'samsonworku2@gmail.com', NULL, 'Samson Worku', '+251911204620', '', '2017-11-09 09:53:52', '2017-11-09 18:55:40', NULL),
(1450, 3, 'WILO SE COUNTRY REPRESENTATIVE OFFICE', '0019491969', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yonas.eshetie@wilo-emea.com', NULL, 'Belete Asnake', '+251 922866473', '', '2017-11-09 10:06:54', '2017-11-09 19:08:19', NULL),
(1451, 3, 'DH MICRO HARD TECH SOLUTION', '0005741489', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dh_microhard2020@yahoo.com', NULL, 'Dergu Alemu', '0911692240 / 0914317009', '', '2017-11-09 11:28:48', '2017-11-09 20:30:34', NULL),
(1452, 3, 'ENDBEZ TRADING', '0001035748', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'endbez@yahoo.com, rita.mesele@yahoo.com', NULL, 'Rut Mesele', '0911602222, 0911204936', '', '2017-11-09 13:37:37', '2017-11-09 22:39:16', NULL),
(1453, 3, 'TEMESEGEN WERDOFA GC', '0016952830', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Temesegen Werdofa', '0913362370', '', '2017-11-09 13:41:55', '2017-11-09 22:43:34', NULL),
(1454, 3, 'DENEKE ABEBE GENERAL CONTRACTOR', '0000018986', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'denekeabebe4gc@gmail.com', NULL, 'Sophoniass Deneke', '0911463838', '', '2017-11-09 13:43:56', '2017-11-09 22:52:08', NULL),
(1455, 3, 'AYENEW BERIHUN', '0002392822', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ayenewberihun@yahoo.com', NULL, 'Ayenew Berihun', '0911110237', '', '2017-11-09 16:04:08', '2017-11-10 01:05:46', NULL),
(1456, 3, 'ZEWEDU AYALEW GC', '0003232956', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'buzyene@gmail.com', NULL, 'Zewedu Ayalew', '0911523020', '', '2017-11-09 16:10:52', '2017-11-10 01:13:02', NULL),
(1457, 3, 'FASIL DAGNE', '0014341332', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'fasildagne99@gmail.com', NULL, 'Fasil Dagne', '0911 37 16 85', '', '2017-11-09 16:13:19', '2017-11-10 01:18:08', NULL),
(1458, 3, 'ZOBIL GLOBAL BUSINESS', '0000433525', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'zobilglobal@gmail.com', NULL, 'ESKINDER ADDISU NEGASH', '251911406140', '', '2017-11-10 12:10:51', '2017-11-10 21:12:22', NULL),
(1459, 3, 'ASTER STATIONERY & PRINTING', '0007065550', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'asterhec@gmail.com', NULL, 'Aster Wolde', '+251 91 125 1974', '', '2017-11-10 16:45:08', '2017-11-11 01:46:41', NULL),
(1460, 3, 'YUNIQUE TRADING PLC', '0048566210', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yunique2016@gmail.com', NULL, 'MR, MOHAMMED EDRIS', '0912885777 or 0944131449', '', '2017-11-11 10:10:15', '2017-11-11 19:12:28', NULL);
INSERT INTO `clients` (`id`, `userid`, `clientname`, `tin`, `vat`, `town`, `subcity`, `kebele`, `wereda`, `housenumber`, `web`, `primaryemail`, `secondaryemail`, `contactperson`, `workphone`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1461, 3, 'ZEMU ROBA', '0050349394', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abduljewad1136@gmail.com', NULL, 'Abduljewad', '0911366495', '', '2017-11-11 11:48:34', '2017-11-11 20:52:12', NULL),
(1462, 3, 'AM PHARMACEUTICAL WHOLE SALE', '0002699346', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Abelmelesse2005@gmail.com', NULL, 'Melesse Getachew', '+251911067824,0930105710,0118103737', '', '2017-11-13 10:10:46', '2017-11-13 19:12:57', NULL),
(1463, 3, 'YINGWU INFORMATION TECHNOLOGY ENABLED SERVICE', '0041699171', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'wangbb91@163.com', NULL, 'WANG BINGBING', '0944254905', '', '2017-11-13 10:32:43', '2017-11-13 19:33:13', NULL),
(1464, 3, 'TNT CONSULTING PLC', '0042960501', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tewodrosm@tntconsultancy.com', NULL, 'Tadiwos Assefa', '0911610157, 0911615671, 0911523116', '', '2017-11-13 10:33:52', '2017-11-13 19:43:04', NULL),
(1465, 3, 'MULUALEM SHIFERAW TAMIRE', '0007055191', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'samuel_megersa@yahoo.com', NULL, 'Mulualem Tamire', '0911027125', '', '2017-11-13 14:11:19', '2017-11-13 23:14:24', NULL),
(1466, 3, 'HECON GENERAL CONSTRUCTION', '0000027568', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'eshete_de@yahoo.com', NULL, 'Eshete', '0911220990', '', '2017-11-13 14:15:17', '2017-11-13 23:17:24', NULL),
(1467, 3, 'LOZA CONSTRUCTION PLC', '0004864173', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'lozamex3@gmail.com', NULL, 'Amare Abebe', '+251911243678', '', '2017-11-13 15:08:48', '2017-11-14 00:12:10', NULL),
(1468, 3, 'KASSAHUN TESFA B.C', '0002774665', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kassahuntesfa@yahoo.com', NULL, 'Kassahun Tesfa ', '0911390108', NULL, '2017-11-14 07:36:31', '2017-11-15 22:44:44', NULL),
(1469, 3, 'MISGANA ENGINEERING', '0002881821', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'misganaengineering@gmail.com', NULL, 'Misgana Wakoya', '0911256925', '', '2017-11-14 14:53:36', '2017-11-14 23:59:04', NULL),
(1470, 3, 'OVID CONSTRUCTION PLC', '0040308190', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'michael@ovid-group.com', NULL, 'Michael', '0936010564', '', '2017-11-14 15:47:28', '2017-11-15 00:48:32', NULL),
(1471, 3, 'SHAANXI HEAVY DUTY AUTOMOBILE IMPORT & EXPORT CO. LTD.', '0000000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'zhangzhikui@shacman.com', NULL, 'Charles Zhang', '0947364937', '', '2017-11-14 15:49:07', '2017-11-15 00:54:05', NULL),
(1472, 3, 'FORBES MARSHALL PVT. LTD.', '0000000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'wbiruk@forbesmarshall.com', NULL, 'Biruk Woldeyohannes', '0921339523', '', '2017-11-14 16:08:16', '2017-11-15 01:09:58', NULL),
(1473, 3, 'SQUARE ANGLE CONSTRUCTION & IMPORT', '0055468919', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mulualemsisay22@gmail.com', NULL, 'Mulualem Sisay', '0911444312', '', '2017-11-14 16:55:07', '2017-11-15 01:57:37', NULL),
(1474, 3, 'AMIO ENGINEERING PLC', '0000039455', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'agrimachinery2641amio@gmail.com,amioeng@ethionet.et', NULL, 'Hadra Awol', '+251114 16 82 66 / 0912170318/0912660912', '', '2017-11-15 08:48:15', '2017-11-15 17:49:42', NULL),
(1475, 3, 'ETHIOPIAN MOTOR SPORT ASSOCIATION ', '0002990360', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'SINKNESH G/MARKOS', '0911145195', '', '2017-11-15 09:02:10', '2017-11-15 18:03:11', NULL),
(1476, 3, 'SHUKRIA ALEWI ELECTRIC SHOP', '0029005913', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sultansherfa@gmail.com', NULL, 'Sultan Sherefa', '0911224401', '', '2017-11-15 09:57:51', '2017-11-15 18:58:13', NULL),
(1477, 3, 'TENKER TRADING PLC', '0000010270', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'gm@foyathotel.com', NULL, 'WEGENE MATHIWOS', '+251911 74 78 24', '', '2017-11-15 10:51:56', '2017-11-15 19:54:47', NULL),
(1478, 3, 'ADUGNA TOLINA GWWC', '0026837806', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'adugnatolina@yahoo.com', NULL, 'Adugna Tolina', '0911799399', '', '2017-11-15 12:13:21', '2017-11-15 21:14:42', NULL),
(1479, 3, 'CELLULAR TRADING PLC', '0046135067', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yibng47@gmail.com', NULL, 'Yibrah', '+251911259110', '', '2017-11-15 12:37:57', '2017-11-15 21:41:09', NULL),
(1480, 3, 'ASTER TEFERA CONSTRUCTION', '0036934594', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abebembr@gmail.com', NULL, 'Abebe Sinebo', '0911229164', '', '2017-11-15 15:06:42', '2017-11-16 00:10:06', NULL),
(1481, 3, 'BAHRU AND TADELE AUDIT SERVICE PARTNERSHIP', '0055130533', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tggebeyehu@gmail.com, bahrugebre@gmail.com', NULL, 'Bahru and Tadele', '0911965040', '', '2017-11-15 15:10:23', '2017-11-16 00:16:47', NULL),
(1482, 3, 'SELIHOM PRINTING PRESS', '0008024370', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'selihompp@gmail.com', NULL, 'Meron G/Egziabher', '0911248604, 0921355487, 0118494535', '', '2017-11-16 11:20:47', '2017-11-16 20:25:58', NULL),
(1483, 3, 'AKAKU MERGA GUTEMA WHOLESALE TRADE', '0055143746', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'akakumot@gmail.com', NULL, 'Akaku Merga', '0913373656', '', '2017-11-16 11:39:50', '2017-11-16 20:42:09', NULL),
(1484, 3, 'YIRDAW GETACHEW WWC', '0009169410', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yirdawgetachew63@gmail.com', NULL, 'Yirdaw Getachew', '0910090129', '', '2017-11-16 11:42:52', '2017-11-16 20:52:23', NULL),
(1485, 3, 'MENSUR MOHAMMED', '0002005936', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mensurmohammed@gmail.com', NULL, 'Mensur Mohammed', '+251911463131', '', '2017-11-16 12:18:02', '2017-11-16 21:18:53', NULL),
(1486, 3, 'BYERN PHARMA', '0016957250', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'byernpharma@ethionet.et,GirmaAkalu@gmail.com,tgirma@gmail.com', NULL, 'Girma Akalu', '+251-911-254395', '', '2017-11-16 14:57:43', '2017-11-17 00:00:33', NULL),
(1487, 3, 'BLUEHAWK CONSULTING PLC', '0051454210', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'e.sehai@gmail.com', NULL, 'Ermias Sehai', '0922 36 36 36', '', '2017-11-17 09:08:23', '2017-11-17 18:09:04', NULL),
(1488, 3, 'EYERUSALEM SOLOMON CAR DECORE', '0006669870', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'eyerusalemsolomon99@yahoo.com', NULL, 'Jerry', '+251911258725', '', '2017-11-17 09:09:19', '2017-11-17 18:19:01', NULL),
(1489, 3, 'LEMA TADESSE GC', '0016043042', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'lemaf4@yahoo.com', NULL, 'Lema Tadesse', '0911366340', '', '2017-11-17 10:44:59', '2017-11-17 19:46:35', NULL),
(1490, 3, 'STAIR B.C', '0042391712', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kefelegnabuB.C@gmail.com', NULL, 'Kefelegn Abu', '0911490543', '', '2017-11-17 12:27:50', '2017-11-17 21:30:22', NULL),
(1491, 3, 'DEBEBE MEKURIYA BUILDING, ROAD AND WATER WORKS CONTRACTOR', '0008751334', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'debebe2005@gmail.com', NULL, 'Debebe Mekuriya', '+251 91 181 3338, 0930107319', '', '2017-11-17 13:42:53', '2017-11-17 22:46:25', NULL),
(1492, 3, 'EGAG BUILDING CONSTRUCTION', '0000016598', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Tariku G/Hiwot', '0911512468', '', '2017-11-17 15:44:19', '2017-11-18 00:48:25', NULL),
(1493, 3, 'LAMMERGEIER ALUMINIUM & PVC WORKS', '0005930254', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'lamergar@gmail.com', NULL, 'Endalkachew Atekelet', '0911515092, 0911364164', '', '2017-11-18 09:38:04', '2017-11-18 18:41:08', NULL),
(1494, 3, 'KINOO PRODUCTION AND ART SOLUTION PLC', '0038017541', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'fitsumyilak@gmail.com', NULL, 'Fitsum Yilak', '0935401090', '', '2017-11-18 11:53:59', '2017-11-18 20:56:06', NULL),
(1495, 3, 'MAHLET WORKNEH HIRUYE CONSTRUCTION', '0052274527', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'worknehmahlet@yahoo.com', NULL, 'Mahlet Workneh', '0983742615', '', '2017-11-20 14:01:28', '2017-11-20 23:02:37', NULL),
(1496, 3, 'TSEDEKE MAREGU WOLDEMARIAM', '0042350415', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'akale_ld2002tek@yahoo.com', NULL, 'Tekalign Maregu', '0911258126', '', '2017-11-20 14:03:12', '2017-11-20 23:05:49', NULL),
(1497, 3, 'ADULIS CONSULTING ARCHITECTS & ENGINEERS', '0007548540', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'aduliscon@gmail.com', NULL, 'yosef Baheru', '0912041193', '', '2017-11-20 14:06:30', '2017-11-20 23:11:22', NULL),
(1498, 3, 'DANIEL YESUF MOHAMMED', '0043055221', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'davachappa@gmail.com', NULL, 'Dawit Yoseph', '0911614456', '', '2017-11-20 14:38:44', '2017-11-20 23:39:32', NULL),
(1499, 3, 'AKIYA TESHOME ADVERTISING & PRINTING', '0023070709', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'jowwy50@gmail.com', NULL, 'Akiya Teshome', '0912474806', '', '2017-11-21 08:10:32', '2017-11-21 17:11:44', NULL),
(1500, 3, 'TANA DRILLING AND INDUSTRIES PLC', '0000590589', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'zeregere@gmail.com', NULL, 'Zerabruk G.Michael', '+251911414142', '', '2017-11-21 11:54:43', '2017-11-21 20:55:30', NULL),
(1501, 3, 'MIC CONSULTANCY SERVICES', '0007677877', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yetbe2005@yahoo.com', NULL, 'Yetnayet Bekele', '+251911745314', '', '2017-11-21 11:55:47', '2017-11-21 20:57:47', NULL),
(1502, 3, 'HILAS PHARMACEUTICALS', '0024136891', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hilaspharma@gmail.com', NULL, 'Selamawit', '0930098874', '', '2017-11-21 11:58:23', '2017-11-21 20:59:41', NULL),
(1503, 3, 'KALID AND FRIENDS', '0043091223', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kamleather45@gmail.com', NULL, 'Kalid', '0911048145', '', '2017-11-21 14:31:07', '2017-11-21 23:31:55', NULL),
(1504, 3, 'R C I IMPORT', '0009905658', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'rajibef@gmail.com', NULL, 'RAGIE BEFIKADU', '0911541481', '', '2017-11-21 14:32:23', '2017-11-21 23:34:40', NULL),
(1505, 3, 'AFRICOM TECHNOLOGIES PLC', '0000147008', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'africom@ethionet.et', NULL, 'AFRICOM Technologies PLC', '+251-912-501791,+251-116 679207/14', '', '2017-11-21 15:54:54', '2017-11-22 00:56:28', NULL),
(1506, 3, 'ASYA ABDELA ALIMIRAH', '0021042528', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Asya Abdela', '0911424349', '', '2017-11-21 16:47:12', '2017-11-22 01:49:13', NULL),
(1507, 3, 'FE CONSTRUCTION PLC', '0003489897', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'feplc@yahoo.com', NULL, 'Fitsum Taye', '0911253917', '', '2017-11-22 09:01:57', '2017-11-22 18:03:34', NULL),
(1508, 3, 'ABEBA SORSE WAYU', '0004715798', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Abeba Sorse', '0910572114', '', '2017-11-22 11:39:31', '2017-11-22 20:41:34', NULL),
(1509, 3, 'KASSA SOFTWARE TRACKING PLC', '0039020944', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'findncommand@gmail.com', NULL, 'SOLOMON KASSA', '0912502204', '', '2017-11-22 11:59:39', '2017-11-22 21:01:24', NULL),
(1510, 3, 'PIXEL TRADING PLC', '0005503718', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pixeltrading1@gmail.com', NULL, 'Melaku', '0924136767', '', '2017-11-22 13:19:43', '2017-11-22 22:21:16', NULL),
(1511, 3, 'BINIAM HADGU CONSTRUCTION MACHINERY RENTAL', '0003192461', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'biniyamoh@gmail.com', NULL, 'Biniam Hadgu', '+251911 200464', '', '2017-11-22 13:22:04', '2017-11-22 22:24:48', NULL),
(1512, 3, 'YEFAM SOLAR ENERGY PLC', '0043262373', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'fasilyefamsolar1973@gmail.com', NULL, 'Fasil Alemu', '0911 607472', '', '2017-11-22 13:25:01', '2017-11-22 22:26:19', NULL),
(1513, 3, 'GFK TRADING PLC', '0029221397', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'gfktradingplc@yahoo.com', NULL, 'Ketema Kebede', '0911526818, 0118592112', '', '2017-11-22 13:26:59', '2017-11-22 22:29:44', NULL),
(1514, 3, 'LION SECURITY SERVICE PLC', '0004903263', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'lionbidbond@gmail.com, lionsecuer@yahoo.com', NULL, 'Nebiyou Worku', '+251 91 203 0653 / 0116553573 / 0911485459 / ', '', '2017-11-22 13:30:19', '2017-11-22 22:32:22', NULL),
(1515, 3, 'KUNAL TRADING PLC', '0043621223', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'anduway18@gmail.com', NULL, 'Andinet Hagos', '0911529442', '', '2017-11-22 13:33:07', '2017-11-22 22:35:14', NULL),
(1516, 3, 'AMIN ELECTROMECHANICAL CONTRACTOR', '0007709127', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mahemude.ebrahim298@gmail.com', NULL, 'Ebrahim Mahemud Hussien', '+251910691910', '', '2017-11-22 13:35:58', '2017-11-22 22:38:44', NULL),
(1517, 3, 'AHME INTERNATIONAL PLC', '0016063671', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ahme4international@gmail.com', NULL, 'Mehamed Jeamal', '0911060355/0935401590', '', '2017-11-22 13:39:47', '2017-11-22 22:43:02', NULL),
(1518, 3, 'RABIRUK COMPUTER & OFFICE MACHINE SERVICE', '0047175311', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'rabarok2016@gmail.com', NULL, 'Biruk Tesfu', '0911346209', '', '2017-11-22 14:13:56', '2017-11-22 23:18:40', NULL),
(1519, 3, 'GELAD CONSTRUCTION', '0004965731', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'gileadcon@gmail.com', NULL, 'Asefaw Taye', '0911422347', '', '2017-11-22 14:35:06', '2017-11-22 23:39:47', NULL),
(1520, 3, 'BRICCOLI IMPORT & EXPORT PLC', '0003956846', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mogedabs@yahoo.com', NULL, 'Moges Amha', '251+912-692187', '', '2017-11-23 08:06:11', '2017-11-23 17:06:44', NULL),
(1521, 3, 'ABCON PLC - RESEARCH & CONSULTING', '0002634292', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mulu.mtg@gmail.com', NULL, 'Mulu Teka', '0973 077 414 or +0115 53 14 70/0115 53 70 61/', '', '2017-11-23 10:17:58', '2017-11-23 19:19:05', NULL),
(1522, 3, 'JIMMA ENTERPRISE PLC', '0002237075', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Dawit Ferdu', '0912640746', '', '2017-11-23 15:13:02', '2017-11-24 00:16:23', NULL),
(1523, 3, 'SIHUL HAILAY GENERAL CONTRACTOR', '0051241709', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'solsol993@gmail.com', NULL, 'Sihul Hailay', '0912748629', '', '2017-11-23 16:57:37', '2017-11-24 01:58:39', NULL),
(1524, 3, 'HAWEN CONSTRUCTION', '0038285448', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hawenconstruction2000@gmail.com', NULL, 'Hayliye', '0912634897', '', '2017-11-24 07:38:41', '2017-11-24 16:40:20', NULL),
(1525, 3, 'BALPERACM TRADING PLC', '0022850173', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'balperacm2010@gmail.com', NULL, 'Daniel Ayele', '0911542728, 0911212337', '', '2017-11-24 10:52:15', '2017-11-24 19:57:12', NULL),
(1526, 3, 'MEBRATU MAMO CONSTRUCTION MATERIAL SUPPLIER', '0046698130', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Mebratu Mamo', '0912077100', '', '2017-11-24 11:11:47', '2017-11-24 20:15:27', NULL),
(1527, 3, 'GLOBAL WATER WELL DRILLING PLC', '0025055967', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'gebrutesfay37@yahoo.com', NULL, 'yirgalem kidane', '0911022191', '', '2017-11-24 12:37:09', '2017-11-24 21:39:04', NULL),
(1528, 3, 'QA PHARMACEUTICALS', '0045231029', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yagashaw@gmail.com', NULL, 'Gashaw Kebede', '0911978030', '', '2017-11-24 16:16:38', '2017-11-25 01:19:28', NULL),
(1529, 3, 'MM GENERAL BUILDINGS CONTRACTOR PLC', '0003161896', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Mesfin Mesago', '0911658628 / 0911139276 / 0923572384', '', '2017-11-27 08:18:07', '2017-11-27 17:21:14', NULL),
(1530, 3, 'KIHESUN G/HAWARIYAT BC', '0000897577', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'zelalem3000k@gmail.com', NULL, 'Kihesun G/Hawariyat', '0920651474, 0914310943', '', '2017-11-27 09:24:22', '2017-11-27 18:25:13', NULL),
(1531, 3, 'ERMIAS MERGIA G.C. & W.W.C.C.', '0000348801', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ermiasmergia@yahoo.com', NULL, 'Ermias Mergia', '+251 91 151 8994', '', '2017-11-28 07:55:41', '2017-11-28 16:56:12', NULL),
(1532, 3, 'NE-TSA PLC.', '0000006994', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'netsa.plc@ethionet.et', NULL, 'Adiam Nega', '00251114348891', '', '2017-11-28 09:10:30', '2017-11-28 18:15:10', NULL),
(1533, 3, 'HAILEYESUS CHEKOL CHARTERED CERTIFIED ACCOUNTANT AND AUTHORIZED AUDITOR', '0006548819', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hailech2011@gmail.com', NULL, 'Haileyesus Chekol', '+251 91 187 1788', '', '2017-11-28 09:58:08', '2017-11-28 19:00:10', NULL),
(1534, 3, 'YONATAN ALUMINIUM WORKS', '0007309365', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yonkeryoni21@gmail.com', NULL, 'Yonatan Abera', '0920753255', NULL, '2017-11-28 10:19:21', '2017-11-29 00:08:15', NULL),
(1535, 3, 'BORA GENERAL TRADING', '0022361544', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'teshmarly@gmail.com', NULL, 'Teshome Mitiku', '+251911257776', '', '2017-11-28 10:26:11', '2017-11-28 19:29:35', NULL),
(1536, 3, 'DAB DEVELOPMENT RESEARCH AND TRAINING', '0043773828', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dabdrt@gmail.com', NULL, 'Dereje Getu', '0936637071', '', '2017-11-28 10:29:49', '2017-11-28 19:31:50', NULL),
(1537, 3, 'PERAGO INFORMATION SYSTEMS PLC', '0038133798', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ewnetu_a@yahoo.com', NULL, 'Ewnetu Abera', '+251-911-231622', '', '2017-11-28 10:55:02', '2017-11-28 19:55:55', NULL),
(1538, 3, 'MEKONNEN G. AUDIT SERVICE', '0001477711', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mekgeb@yahoo.com', NULL, 'Mekonnen Gebeyehu', '+251 911 226567', '', '2017-11-28 11:33:45', '2017-11-28 20:35:56', NULL),
(1539, 3, 'FNT IMPORTER', '0019425364', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yeabuki@gmail.com', NULL, 'Abubaker Wabela / Fuad Nursebo', '0911888282 / 0911223071', '', '2017-11-28 12:31:14', '2017-11-28 21:33:14', NULL),
(1540, 3, 'KUMAR IMPEX', '0000000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'exports@kumarimpex.com, sales@kumarimpex.com', NULL, 'Ashok Garg', '00919811012712', '', '2017-11-28 14:35:50', '2017-11-28 23:36:56', NULL),
(1541, 3, 'WASH ENGINEERING PLC', '0004013784', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'arag2haile@yahoo.com', NULL, 'Aragaw Haile', '+251-911-517672, 251-911-517673', '', '2017-11-29 11:17:21', '2017-11-29 20:19:16', NULL),
(1542, 3, 'ADAMA INDUSTRIAL PLC', '0009088014', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yendash@yahoo.com', NULL, 'Endashaw Mulat', '0911404533', '', '2017-11-29 11:39:09', '2017-11-29 20:40:00', NULL),
(1543, 3, 'CRUISE TOUR AND TRAVEL PLC', '0016258220', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'cruisetravel.plc@gmail.com', NULL, 'Nesredin Seid', '00251911523690', '', '2017-11-29 11:40:27', '2017-11-29 20:42:43', NULL),
(1544, 3, 'DEGOL ABERA CAR RENT', '0052335016', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'a_degol@yahoo.com', NULL, 'Degol Abera', '0911668959', '', '2017-11-29 11:53:50', '2017-11-29 20:58:16', NULL),
(1545, 3, 'NATHENAEL AMANUEL', '0038766223', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'nafcpse@gmail.com', NULL, 'Nathenael', '', '', '2017-11-29 13:50:33', '2017-11-29 22:53:05', NULL),
(1546, 3, 'CITRUS INTERNATIONAL TRADING PLC', '0004807010', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'menassie2002@yahoo.com', NULL, 'Menassie Kifle', '+251911227375', '', '2017-12-01 09:42:08', '2017-12-01 18:43:49', NULL),
(1547, 3, 'FLEMING PHARMA TRADING', '0023129026', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'masreshabirhanu@gmail.com', NULL, 'Masresha Birhanu', '0911015661 / 0930076837', '', '2017-12-01 09:47:39', '2017-12-01 18:47:59', NULL),
(1548, 3, 'WEGAYEHU GETAHUN', '0048593564', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abiyotas@yahoo.com', NULL, 'Wegayehu Getahun', '0912944313', '', '2017-12-01 09:48:42', '2017-12-01 18:50:30', NULL),
(1549, 3, 'DANIEL BILATA WWC & GC', '0012830628', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Daniel Bilata', '0912042812', '', '2017-12-01 10:42:16', '2017-12-01 19:46:01', NULL),
(1550, 3, 'TADELE DEMISSIE BUILDING CONTRACTOR', '0000748951', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tadele_demissie@yahoo.com', NULL, 'Tadele Demissie', '0911680065, 0911513703', '', '2017-12-01 10:46:23', '2017-12-01 19:53:04', NULL),
(1551, 3, 'ABDI ADVERT & SHUTTER & METAL WORK', '0043626279', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abdiadvert337@Gmail.com', NULL, 'Abdi Lilebo', '+251913173783', '', '2017-12-01 10:54:12', '2017-12-01 19:57:04', NULL),
(1552, 3, 'AFRICA PRINTING PLC', '0001447134', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Yonas ', '0911539381', '', '2017-12-01 12:09:19', '2017-12-01 21:10:04', NULL),
(1553, 3, 'DYNAMIC PLANNERS PLC', '0003246662', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yongt22@gmail.com', NULL, 'Yonas Getachew', '0114668763', '', '2017-12-01 12:11:23', '2017-12-01 21:15:47', NULL),
(1554, NULL, 'BEAM IT SOLUTIONS', '0004867093', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'samuel', NULL, 'double receipt issue by name Kibco and TIN 0016224748', '2017-12-01 12:36:41', '2020-07-22 15:16:29', NULL),
(1555, 3, 'NEW DREAM ELECTRIC INSTALLATION', '0055042027', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'amanuelkidanmariam@gmail.com', NULL, 'Amanuel Kidanmariam', '+251919042049', '', '2017-12-01 12:38:58', '2017-12-01 21:45:36', NULL),
(1556, 3, 'YONAS BERHANU GWWC', '0036911576', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yoniman1310@gmail.com', NULL, 'Yonas Berhanu', '0911979574, 0913104680', '', '2017-12-01 13:19:32', '2017-12-01 22:20:48', NULL),
(1557, 3, 'DUNYA CONSULTING ARCHITECTS & ENGINEERS PLC', '0038201912', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dunyaconsult@gmail.com', NULL, 'Eskinder Gashaw', '+251935401235', '', '2017-12-01 15:28:03', '2017-12-02 00:29:30', NULL),
(1558, 3, 'LIGHT FOR NATIONS', '0011646155', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'habtetsionrahel@yahoo.com', NULL, 'Rahel', '+251-913317532', '', '2017-12-01 15:29:48', '2017-12-02 00:32:00', NULL),
(1559, 3, 'PHAR COMPUTER AND STATIONARY SALES', '0003521806', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'phminas2007@gmail.com', NULL, 'Phanuel Teffera', '0929906585', '', '2017-12-01 16:48:05', '2017-12-02 01:48:28', NULL),
(1560, 3, 'AKMEL TRADING', '0000990100', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ismakmell@gmail.com', NULL, 'Ismael Akmel', '+251912617965', '', '2017-12-01 16:49:13', '2017-12-02 01:50:47', NULL),
(1561, 3, 'GIRMA AND FASIL AUDIT SERVICE PARTNERSHIP', '0038997147', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'info@gandfauditpartners.com,fasil@gandfauditpartners.com', NULL, 'Fasil Hailu', '0911559050', '', '2017-12-02 10:07:25', '2017-12-02 19:09:10', NULL),
(1562, 3, 'ABE GECH IMPORT AND MACHINERY RENTAL', '0004696538', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abegetachew@yahoo.com', NULL, 'abebe tebeje', '251911227200', '', '2017-12-02 12:07:51', '2017-12-02 21:10:08', NULL),
(1563, 3, 'ABUIF TRADING PLC', '0048828212', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'nurukemal@gmail.com', NULL, 'Munira Mussa', '0966334565', '', '2017-12-04 09:02:22', '2017-12-04 18:03:23', NULL),
(1564, 3, 'GEZAHEGN MAMO GC', '0004913584', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'gmgcmamo55@gmail.com', NULL, 'Gezahegn Mamo', '0911386249 / 0930108259', '', '2017-12-04 09:03:52', '2017-12-04 18:09:34', NULL),
(1565, 3, 'MERRY SANITATION CHEMICALS MANUFACTURER', '0041041033', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'merry.nett@gmail.com', NULL, 'Merry Ephrem', '0923481048', '', '2017-12-04 11:06:52', '2017-12-04 20:10:44', NULL),
(1566, 3, 'MAM PHARMA', '0045696554', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pharmanapa@yahoo.com', NULL, 'Bekuma Adugna', '0911018244', '', '2017-12-04 14:37:43', '2017-12-04 23:45:14', NULL),
(1567, 3, 'MACSHEB PLC', '0000055070', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'aklilu@macsheb.com	', NULL, 'Aklilu Techanew', '0912643642', '', '2017-12-04 14:45:31', '2017-12-04 23:48:37', NULL),
(1568, 3, 'SAMUEL AND HENOK GENERAL CONSTRUCTION', '0055430223', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'fikresami@gmail.com', NULL, 'Sami', '0939093852', '', '2017-12-04 14:49:03', '2017-12-04 23:51:55', NULL),
(1569, 3, 'MULUGETA WALGA BC', '0003238676', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'cheramulugeta@gmail.com', NULL, 'Mulugeta Walga', '0911550015, 0915321842', '', '2017-12-04 14:53:09', '2017-12-05 00:00:53', NULL),
(1570, 3, 'FESASI TRADING PLC', '0046245595', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'meseretsisay97@yahoo.com', NULL, 'Meseret Sisay', '0922820881', '', '2017-12-04 15:01:49', '2017-12-05 00:06:24', NULL),
(1571, 3, 'TOWER PLC', '0000169349', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abonehg@yahoo.com', NULL, 'Aboneh Gessese', '+251911528972', '', '2017-12-04 16:50:56', '2017-12-05 01:53:38', NULL),
(1572, 3, 'BMA GWWC', '0026764000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'beleteteketel@yahoo.com', NULL, 'Belete Teketel', '0912179543', '', '2017-12-05 08:47:16', '2017-12-05 17:49:14', NULL),
(1573, 3, 'CHINA NATIONAL GEOLOGICAL AND MINING CORPORATION', '0048992608', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ephrawork@gmail.com', NULL, 'Ephrata Asrat', '0947335579', '', '2017-12-05 09:42:58', '2017-12-05 18:44:54', NULL),
(1574, 3, 'ELIAS MOHAMMED GC', '0007786495', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'eliasmebreku12@gmail.com', NULL, 'Elias Mohammed', '0915921504, 0911213661', '', '2017-12-05 11:44:24', '2017-12-05 20:48:19', NULL),
(1575, 3, 'EASY-ET TECHNOLOGY SOLUTIONS PLC', '0054662238', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'easyettechnology@gmail.com', NULL, 'Wendwosen Abebe', '0911610172', '', '2017-12-05 15:36:44', '2017-12-06 00:38:56', NULL),
(1576, 3, 'ALETA LAND GROUPS', '0001600360', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tadesseheran@gmail.com', NULL, 'Heran Tadesse', '+251912779337', '', '2017-12-05 16:35:55', '2017-12-06 01:37:27', NULL),
(1577, 3, 'GELEALU GC PLC', '0002483756', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abegirmin@yahoo.com', NULL, 'Abebe Girma', '0911 203258', '', '2017-12-05 16:38:13', '2017-12-06 01:40:01', NULL),
(1578, 3, 'ECO SAFE ENGINEERING PLC', '0024947375', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mamebaby74@gmail.com', NULL, 'Mohamed Muhi, Esayas Luelseged', '0915322110', '', '2017-12-05 16:42:06', '2017-12-06 01:43:07', NULL),
(1579, 3, 'MULUKEN YIZENGAW BC', '0004625023', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'm_yizengaw@yahoo.com', NULL, 'Muluken Yizengaw', '0911528677', '', '2017-12-06 10:22:23', '2017-12-06 19:25:03', NULL),
(1580, 3, 'YOHANNES ARGU CONSTRUCTION', '0013778551', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yohannesa09@yahoo.com', NULL, 'Yohannes Argu', '+251911640345', '', '2017-12-06 12:00:13', '2017-12-06 21:02:21', NULL),
(1581, 3, 'OPENO DEVELOPMENT CONSULTING AND TRAINING SERVICE', '0023943770', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'openocon@gmail.com', NULL, 'Wondemagegnehu Girma', '0911861725', '', '2017-12-06 12:02:36', '2017-12-06 21:05:46', NULL),
(1582, 3, 'AHMED JUHAR IMPORT', '0000040130', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'abdurehim86@gmail.com', NULL, 'Abdurehim Ahmed', '+251922989350,+251911214343', '', '2017-12-06 14:28:50', '2017-12-06 23:31:37', NULL),
(1583, 3, 'HERBER PHARMACEUTICALS PLC', '0016250592', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'heruyassefa@yahoo.com', NULL, 'Hiruy Assefa', '0930011106/05 / 0930012591', '', '2017-12-06 14:44:57', '2017-12-06 23:45:53', NULL),
(1584, 3, 'SINPHONY COMMERCE & INDUSTRY PLC', '0016897117', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Gedionl@yahoo.com', NULL, 'Gedion Legesse', '0911229472', '', '2017-12-06 15:52:18', '2017-12-07 00:53:19', NULL),
(1585, 3, 'SKY PRINTING PRESS', '0016028995', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dereje.eyasu@gmail.com', NULL, 'Dereje Eyasu', '+251916606060', '', '2017-12-06 16:33:15', '2017-12-07 01:35:19', NULL),
(1586, 3, 'NOLI GENERAL TRADING', '0030211270', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'fasilaboye@gmail.com', NULL, 'Melat Mekonnen', '+251 91 121 1188', '', '2017-12-06 16:35:37', '2017-12-07 01:37:52', NULL),
(1587, 3, 'GETACHEW ERDAPO BC', '0015060713', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'getachewerd@yahoo.com', NULL, 'Getachew Erdapo', '0911546817 / 0912648623', '', '2017-12-07 11:04:58', '2017-12-07 20:05:38', NULL),
(1588, 3, 'DAN TECHNOCRAFT PLC', '0000043936', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ephdel@yahoo.com', NULL, 'Ephrem Delelegne', '251-911708352', '', '2017-12-07 12:25:52', '2017-12-07 21:27:26', NULL),
(1589, 3, 'GOJO ENGINEERING', '0000069371', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'gojo.eng1@gmail.com', NULL, 'Tesfaye Gebeyehu/Getnet Anbessie', '091 151 48 46', '', '2017-12-07 14:26:03', '2017-12-07 23:27:31', NULL),
(1590, 3, 'LIESAK RESORT', '0003367918', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'marketing@liesakresort.com', NULL, 'Frehiwot Getachew', '0930349863', '', '2017-12-07 16:27:36', '2017-12-08 01:28:36', NULL),
(1591, 3, 'RAMCO GRAPHICS CENTER', '0003744825', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mati_s60@yahoo.com', NULL, 'Metasebia Shumeta', '0911 42 36 43 0911517562', '', '2017-12-07 16:29:12', '2017-12-08 01:30:57', NULL),
(1592, 3, 'HF TAFO PLASTIC PLC', '0000037529', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'fba2037@gmail.com', NULL, 'MRS. HIWOT FIREW', '+251911677289', '', '2017-12-07 16:31:24', '2017-12-08 01:32:49', NULL),
(1593, 3, 'LEED BUILDING TECHNOLOGY AND TRADING', '0004701642', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'leedbuilding@yahoo.com', NULL, 'MULUALEM FEREDE', '+251911517698', '', '2017-12-07 16:33:29', '2017-12-08 01:35:05', NULL),
(1594, 3, 'E-ETHIO CREDIT SYSTEM PLC', '0004602735', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ethiocredit@gmail.com', NULL, 'Solomon', '0116620017/18 0910879213,0936010687', '', '2017-12-08 09:08:48', '2017-12-08 18:10:07', NULL),
(1595, 3, 'MGSAMG TRADING AND MANUFACTURING PLC', '0044090855', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mgsamgplc@gmail.com', NULL, 'Mrs. Senait Abebe', '+251911220718', '', '2017-12-08 09:13:22', '2017-12-08 18:13:48', NULL),
(1596, 3, 'GAMO BUILDING MATERIAL', '0022729578', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, 'Girma H/Gebrieal', '0911389807, 0920985508', '', '2017-12-08 10:44:19', '2017-12-08 19:48:20', NULL),
(1597, 3, 'YONAS FEKEDE ', '0006778991', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'yfekede@gmail.com', NULL, 'Yonas Fekede', '+251930589645', 'YONAS FEKEDE & CO CHARTERED CERTIFIED ACCOUNTANTS', '2017-12-08 15:06:50', '2017-12-09 00:45:03', NULL),
(1598, 3, 'ANTENEH & ABUBEKER CONSTRUCTION TRADING', '0052070214', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'degifaa@gmail.com', NULL, 'Anteneh Degefa', '0948301828', '', '2017-12-08 15:19:03', '2017-12-09 00:20:08', NULL),
(1599, 3, 'LINE CONSTRUCTION', '0000180105', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'linecon2016@gmail.com', NULL, 'Getachew', '0911244487,0911762149', '', '2017-12-08 15:20:55', '2017-12-09 00:28:35', NULL),
(1600, 3, 'MY CHOICE ETHIOPIA TOUR (HABTU MENGESHA TOUR AND TRAVEL)', '0004113113', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'habtumengesha@yahoo.com', NULL, 'Habtu Mengesha', '+251911209543', NULL, '2017-12-08 15:39:33', '2017-12-09 00:42:58', NULL),
(1601, 3, 'PILLAR CONSTRUCTION PLC', '0003000467', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Binyam.com@gmail.com', NULL, 'Binyam W/Gebrial', '0920524259', '', '2017-12-08 15:46:53', '2017-12-09 00:47:20', NULL),
(1602, 3, 'GETAHUN JEMALE GENERAL CONSTRUCTION ', '0004852921', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '80fikirget74@gmail.com', NULL, 'Getahun Jemale', '0911748867', '', '2017-12-08 16:03:01', '2017-12-09 01:04:40', NULL),
(1603, 3, 'DAN AUTO SPARE PART', '0002523204', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ownsamsungs5@gmail.com', NULL, 'Daniel Belete', '+251915321300', '', '2017-12-09 09:57:32', '2017-12-09 19:00:30', NULL),
(1604, 3, 'GREEN SOBER ENVIRONMENTAL MANAGEMENT CONSULTANT', '0048686646', '', 'Addis Ababa', '', '', '', '', '', 'gatanegatso@gmail.com', NULL, 'Desta Kassa', '0911786811', '', '2017-12-09 13:53:53', '2018-04-01 10:28:10', NULL),
(1605, 3, 'GEREMEW GETU GENERAL CONTRACTOR', '0008829973', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'grreiget2000@gmail.com', NULL, 'Geremew Getu', '251913297273', '', '2017-12-12 08:21:48', '2017-12-12 17:24:11', NULL),
(1606, 3, 'GIRUM YOHANNES GC', '0004879853', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'girumyohannes@gmail.com', NULL, 'Girum Yohannes', '0911702630', '', '2017-12-12 09:08:41', '2017-12-12 18:09:29', NULL),
(1607, 3, 'MIRAF TEACHERS ACADEMY PLC', '0028232158', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mekuanenty@gmail.com', NULL, 'Mekuanent Yirsie', '0929247045', '', '2017-12-12 10:33:37', '2017-12-12 19:35:33', NULL),
(1608, 3, 'MULU GEBRU BC', '0001817184', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mulugebru1@yahoo.com', NULL, 'Mulu Gebru', '0911368729', '', '2017-12-12 11:40:27', '2017-12-12 20:42:24', NULL),
(1609, 3, 'SISAY HAILEMARIAM TRADING', '0037673277', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bezabihgmeskel@yahoo.com,bgeberemsekel@gmail.com', NULL, 'Bezabih G/Meskel', '0929104642', '', '2017-12-12 11:42:36', '2017-12-12 20:45:26', NULL),
(1610, 3, 'TINSAE TEKESTE & CO', '0007095569', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dtinsae@gmail.com', NULL, 'Tinsae Tekeste', '0911 14 16 47', '', '2017-12-12 11:56:05', '2017-12-12 20:57:30', NULL),
(1611, 3, 'BH TRADING & MANUFACTURING PLC', '0000041443', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bhtradinggm@gmail.com', NULL, 'Engineer Yonas Fantahun', '0974181749', '', '2017-12-12 13:49:31', '2017-12-12 22:50:29', NULL),
(1612, 3, 'MULU W/MICHAEL', '0045223601', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mwoldemichaelm@gmail.com', NULL, 'Mulu W/Michael', '0966849824', '', '2017-12-12 13:50:47', '2017-12-12 22:53:49', NULL),
(1613, 3, 'ARCH HOME TRADING PLC', '0029480918', NULL, 'ADDIS ABABA', 'Bole', NULL, NULL, NULL, NULL, 'ananemortlati@gmail.com', NULL, 'Ehete Tekle', '+251983294635', NULL, '2017-12-12 14:02:45', '2017-12-24 17:12:29', NULL),
(1614, 3, 'THREE BNY IMPORTER', '0047519984', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'negassybrhane@gmail.com', NULL, 'Negassy Brhane', '0913554969, 0940261839', '', '2017-12-12 14:10:31', '2017-12-12 23:12:30', NULL),
(1615, 3, 'SYNERGY CONSTRUCTION & TRADING', '0050893839', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'solh54@gmail.com', NULL, 'Bekalu Techane', '0912778484, 0912396047', '', '2017-12-12 14:45:56', '2017-12-12 23:51:57', NULL),
(1616, 3, 'YHA BUSINESS GROUP', '0006192861', NULL, 'ADDIS ABABA', NULL, NULL, NULL, NULL, NULL, 'yhatrade21@gmail.com', NULL, 'Mr Mitiku Bekele', '0911215414', NULL, '2017-12-12 16:32:42', '2017-12-24 17:00:30', NULL),
(1655, NULL, 'AMLION SYSTEMS PLC', '0000000000', NULL, 'Addis Ababa', 'Kirkos', '4', '4', '1226', 'http://www.AmlionSystems.com', 'gm@amlionsystems.com', 'biniamdebessay@gmail.com', 'BINIAM DEBESSAY', '+251 91 171 4690', 'Contact Person: \r\nBiniam Debessay\r\n\r\nBusiness License Number:\r\nRegistration Number:\r\n', '2020-07-13 21:10:10', '2020-07-22 15:23:49', NULL),
(1656, NULL, 'TADESSE TEKLEAB GC AND CMR', '0002606950', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'duressa517304@gmail.com', NULL, 'TADESSE TEKLEAB', '0911517304', 'Primary Interest: Machinery rental', '2020-07-22 11:34:18', '2020-07-22 15:50:44', NULL),
(1657, NULL, 'SEAWRIGHT SOD AND LAWN CARE', '0000000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, '', '', '1505 Ponce De Leon', '2020-07-22 11:36:30', '2020-07-22 11:36:30', NULL),
(1658, NULL, 'BEAM IT SOLUTIONS PLC', '0004867093', '1111111111', 'Addis Ababa', 'Kirkos', 'no', '4', '432-1-20', 'https://www.ethiotender.com', 'gm@ethiotender.com', 'finance@ethiotender.com', 'SAMUEL ARKEBE', '+251 91 143 9458', '* Special notes\r\n.Calling to Abebe\r\n. Business Meeting', '2020-07-22 12:02:23', '2020-07-22 15:17:32', NULL),
(1659, NULL, 'AFRO PROCUREMENT SOLUTIONS PLC', '0060416781', NULL, 'Addis Ababa', 'Kirkos', NULL, '4', '432-2-20', 'https://www.AfroTender.com', 'dgm@afrotender.com', 'info@afrotender.com', 'BINIAM DEBESSAY', '+251 91 171 4690', NULL, '2020-07-22 15:31:12', '2020-07-22 15:49:03', NULL),
(1660, NULL, 'MEREB ZALA TRADING PLC', '0000000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-22 15:35:08', '2020-07-22 15:35:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `client_contacts`
--

DROP TABLE IF EXISTS `client_contacts`;
CREATE TABLE IF NOT EXISTS `client_contacts` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `userid` int(10) UNSIGNED NOT NULL,
  `clientid` int(10) UNSIGNED DEFAULT NULL,
  `firstname` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `lastname` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `position` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `departmentname` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8_unicode_ci,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ClientContactID` (`id`,`userid`,`clientid`,`firstname`,`lastname`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

DROP TABLE IF EXISTS `countries`;
CREATE TABLE IF NOT EXISTS `countries` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `capital` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `citizenship` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `countrycode` varchar(3) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `currency` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `currencycode` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `currencysubunit` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fullname` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `iso31662` varchar(2) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `iso31663` varchar(3) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `regioncode` varchar(3) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `subregioncode` varchar(3) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `eea` tinyint(1) NOT NULL DEFAULT '0',
  `swappostalcode` tinyint(1) NOT NULL DEFAULT '0',
  `swapcurrencysymbol` tinyint(1) NOT NULL DEFAULT '0',
  `thousandseparator` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `decimalseparator` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=895 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `capital`, `citizenship`, `countrycode`, `currency`, `currencycode`, `currencysubunit`, `fullname`, `iso31662`, `iso31663`, `name`, `regioncode`, `subregioncode`, `eea`, `swappostalcode`, `swapcurrencysymbol`, `thousandseparator`, `decimalseparator`) VALUES
(4, 'Kabul', 'Afghan', '004', 'afghani', 'AFN', 'pul', 'Islamic Republic of Afghanistan', 'AF', 'AFG', 'Afghanistan', '142', '034', 0, 0, 0, NULL, NULL),
(8, 'Tirana', 'Albanian', '008', 'lek', 'ALL', '(qindar (pl. qindarka))', 'Republic of Albania', 'AL', 'ALB', 'Albania', '150', '039', 0, 0, 0, NULL, NULL),
(10, 'Antartica', 'of Antartica', '010', '', '', '', 'Antarctica', 'AQ', 'ATA', 'Antarctica', '', '', 0, 0, 0, NULL, NULL),
(12, 'Algiers', 'Algerian', '012', 'Algerian dinar', 'DZD', 'centime', 'People’s Democratic Republic of Algeria', 'DZ', 'DZA', 'Algeria', '002', '015', 0, 0, 0, NULL, NULL),
(16, 'Pago Pago', 'American Samoan', '016', 'US dollar', 'USD', 'cent', 'Territory of American', 'AS', 'ASM', 'American Samoa', '009', '061', 0, 0, 0, NULL, NULL),
(20, 'Andorra la Vella', 'Andorran', '020', 'euro', 'EUR', 'cent', 'Principality of Andorra', 'AD', 'AND', 'Andorra', '150', '039', 0, 0, 0, NULL, NULL),
(24, 'Luanda', 'Angolan', '024', 'kwanza', 'AOA', 'cêntimo', 'Republic of Angola', 'AO', 'AGO', 'Angola', '002', '017', 0, 0, 0, NULL, NULL),
(28, 'St John’s', 'of Antigua and Barbuda', '028', 'East Caribbean dollar', 'XCD', 'cent', 'Antigua and Barbuda', 'AG', 'ATG', 'Antigua and Barbuda', '019', '029', 0, 0, 0, NULL, NULL),
(31, 'Baku', 'Azerbaijani', '031', 'Azerbaijani manat', 'AZN', 'kepik (inv.)', 'Republic of Azerbaijan', 'AZ', 'AZE', 'Azerbaijan', '142', '145', 0, 0, 0, NULL, NULL),
(32, 'Buenos Aires', 'Argentinian', '032', 'Argentine peso', 'ARS', 'centavo', 'Argentine Republic', 'AR', 'ARG', 'Argentina', '019', '005', 0, 1, 0, NULL, NULL),
(36, 'Canberra', 'Australian', '036', 'Australian dollar', 'AUD', 'cent', 'Commonwealth of Australia', 'AU', 'AUS', 'Australia', '009', '053', 0, 0, 0, NULL, NULL),
(40, 'Vienna', 'Austrian', '040', 'euro', 'EUR', 'cent', 'Republic of Austria', 'AT', 'AUT', 'Austria', '150', '155', 1, 1, 1, NULL, NULL),
(44, 'Nassau', 'Bahamian', '044', 'Bahamian dollar', 'BSD', 'cent', 'Commonwealth of the Bahamas', 'BS', 'BHS', 'Bahamas', '019', '029', 0, 0, 0, NULL, NULL),
(48, 'Manama', 'Bahraini', '048', 'Bahraini dinar', 'BHD', 'fils (inv.)', 'Kingdom of Bahrain', 'BH', 'BHR', 'Bahrain', '142', '145', 0, 0, 0, NULL, NULL),
(50, 'Dhaka', 'Bangladeshi', '050', 'taka (inv.)', 'BDT', 'poisha (inv.)', 'People’s Republic of Bangladesh', 'BD', 'BGD', 'Bangladesh', '142', '034', 0, 0, 0, NULL, NULL),
(51, 'Yerevan', 'Armenian', '051', 'dram (inv.)', 'AMD', 'luma', 'Republic of Armenia', 'AM', 'ARM', 'Armenia', '142', '145', 0, 0, 0, NULL, NULL),
(52, 'Bridgetown', 'Barbadian', '052', 'Barbados dollar', 'BBD', 'cent', 'Barbados', 'BB', 'BRB', 'Barbados', '019', '029', 0, 0, 0, NULL, NULL),
(56, 'Brussels', 'Belgian', '056', 'euro', 'EUR', 'cent', 'Kingdom of Belgium', 'BE', 'BEL', 'Belgium', '150', '155', 1, 1, 0, NULL, NULL),
(60, 'Hamilton', 'Bermudian', '060', 'Bermuda dollar', 'BMD', 'cent', 'Bermuda', 'BM', 'BMU', 'Bermuda', '019', '021', 0, 0, 0, NULL, NULL),
(64, 'Thimphu', 'Bhutanese', '064', 'ngultrum (inv.)', 'BTN', 'chhetrum (inv.)', 'Kingdom of Bhutan', 'BT', 'BTN', 'Bhutan', '142', '034', 0, 0, 0, NULL, NULL),
(68, 'Sucre (BO1)', 'Bolivian', '068', 'boliviano', 'BOB', 'centavo', 'Plurinational State of Bolivia', 'BO', 'BOL', 'Bolivia, Plurinational State of', '019', '005', 0, 0, 0, NULL, NULL),
(70, 'Sarajevo', 'of Bosnia and Herzegovina', '070', 'convertible mark', 'BAM', 'fening', 'Bosnia and Herzegovina', 'BA', 'BIH', 'Bosnia and Herzegovina', '150', '039', 0, 0, 0, NULL, NULL),
(72, 'Gaborone', 'Botswanan', '072', 'pula (inv.)', 'BWP', 'thebe (inv.)', 'Republic of Botswana', 'BW', 'BWA', 'Botswana', '002', '018', 0, 0, 0, NULL, NULL),
(74, 'Bouvet island', 'of Bouvet island', '074', '', '', '', 'Bouvet Island', 'BV', 'BVT', 'Bouvet Island', '', '', 0, 0, 0, NULL, NULL),
(76, 'Brasilia', 'Brazilian', '076', 'real (pl. reais)', 'BRL', 'centavo', 'Federative Republic of Brazil', 'BR', 'BRA', 'Brazil', '019', '005', 0, 0, 0, NULL, NULL),
(84, 'Belmopan', 'Belizean', '084', 'Belize dollar', 'BZD', 'cent', 'Belize', 'BZ', 'BLZ', 'Belize', '019', '013', 0, 0, 0, NULL, NULL),
(86, 'Diego Garcia', 'Changosian', '086', 'US dollar', 'USD', 'cent', 'British Indian Ocean Territory', 'IO', 'IOT', 'British Indian Ocean Territory', '', '', 0, 0, 0, NULL, NULL),
(90, 'Honiara', 'Solomon Islander', '090', 'Solomon Islands dollar', 'SBD', 'cent', 'Solomon Islands', 'SB', 'SLB', 'Solomon Islands', '009', '054', 0, 0, 0, NULL, NULL),
(92, 'Road Town', 'British Virgin Islander;', '092', 'US dollar', 'USD', 'cent', 'British Virgin Islands', 'VG', 'VGB', 'Virgin Islands, British', '019', '029', 0, 0, 0, NULL, NULL),
(96, 'Bandar Seri Begawan', 'Bruneian', '096', 'Brunei dollar', 'BND', 'sen (inv.)', 'Brunei Darussalam', 'BN', 'BRN', 'Brunei Darussalam', '142', '035', 0, 0, 0, NULL, NULL),
(100, 'Sofia', 'Bulgarian', '100', 'lev (pl. leva)', 'BGN', 'stotinka', 'Republic of Bulgaria', 'BG', 'BGR', 'Bulgaria', '150', '151', 1, 0, 1, NULL, NULL),
(104, 'Yangon', 'Burmese', '104', 'kyat', 'MMK', 'pya', 'Union of Myanmar/', 'MM', 'MMR', 'Myanmar', '142', '035', 0, 0, 0, NULL, NULL),
(108, 'Bujumbura', 'Burundian', '108', 'Burundi franc', 'BIF', 'centime', 'Republic of Burundi', 'BI', 'BDI', 'Burundi', '002', '014', 0, 0, 0, NULL, NULL),
(112, 'Minsk', 'Belarusian', '112', 'Belarusian rouble', 'BYR', 'kopek', 'Republic of Belarus', 'BY', 'BLR', 'Belarus', '150', '151', 0, 0, 0, NULL, NULL),
(116, 'Phnom Penh', 'Cambodian', '116', 'riel', 'KHR', 'sen (inv.)', 'Kingdom of Cambodia', 'KH', 'KHM', 'Cambodia', '142', '035', 0, 0, 0, NULL, NULL),
(120, 'Yaoundé', 'Cameroonian', '120', 'CFA franc (BEAC)', 'XAF', 'centime', 'Republic of Cameroon', 'CM', 'CMR', 'Cameroon', '002', '017', 0, 0, 0, NULL, NULL),
(124, 'Ottawa', 'Canadian', '124', 'Canadian dollar', 'CAD', 'cent', 'Canada', 'CA', 'CAN', 'Canada', '019', '021', 0, 0, 0, NULL, NULL),
(132, 'Praia', 'Cape Verdean', '132', 'Cape Verde escudo', 'CVE', 'centavo', 'Republic of Cape Verde', 'CV', 'CPV', 'Cape Verde', '002', '011', 0, 0, 0, NULL, NULL),
(136, 'George Town', 'Caymanian', '136', 'Cayman Islands dollar', 'KYD', 'cent', 'Cayman Islands', 'KY', 'CYM', 'Cayman Islands', '019', '029', 0, 0, 0, NULL, NULL),
(140, 'Bangui', 'Central African', '140', 'CFA franc (BEAC)', 'XAF', 'centime', 'Central African Republic', 'CF', 'CAF', 'Central African Republic', '002', '017', 0, 0, 0, NULL, NULL),
(144, 'Colombo', 'Sri Lankan', '144', 'Sri Lankan rupee', 'LKR', 'cent', 'Democratic Socialist Republic of Sri Lanka', 'LK', 'LKA', 'Sri Lanka', '142', '034', 0, 0, 0, NULL, NULL),
(148, 'N’Djamena', 'Chadian', '148', 'CFA franc (BEAC)', 'XAF', 'centime', 'Republic of Chad', 'TD', 'TCD', 'Chad', '002', '017', 0, 0, 0, NULL, NULL),
(152, 'Santiago', 'Chilean', '152', 'Chilean peso', 'CLP', 'centavo', 'Republic of Chile', 'CL', 'CHL', 'Chile', '019', '005', 0, 0, 0, NULL, NULL),
(156, 'Beijing', 'Chinese', '156', 'renminbi-yuan (inv.)', 'CNY', 'jiao (10)', 'People’s Republic of China', 'CN', 'CHN', 'China', '142', '030', 0, 0, 0, NULL, NULL),
(158, 'Taipei', 'Taiwanese', '158', 'new Taiwan dollar', 'TWD', 'fen (inv.)', 'Republic of China, Taiwan (TW1)', 'TW', 'TWN', 'Taiwan, Province of China', '142', '030', 0, 0, 0, NULL, NULL),
(162, 'Flying Fish Cove', 'Christmas Islander', '162', 'Australian dollar', 'AUD', 'cent', 'Christmas Island Territory', 'CX', 'CXR', 'Christmas Island', '', '', 0, 0, 0, NULL, NULL),
(166, 'Bantam', 'Cocos Islander', '166', 'Australian dollar', 'AUD', 'cent', 'Territory of Cocos (Keeling) Islands', 'CC', 'CCK', 'Cocos (Keeling) Islands', '', '', 0, 0, 0, NULL, NULL),
(170, 'Santa Fe de Bogotá', 'Colombian', '170', 'Colombian peso', 'COP', 'centavo', 'Republic of Colombia', 'CO', 'COL', 'Colombia', '019', '005', 0, 0, 0, NULL, NULL),
(174, 'Moroni', 'Comorian', '174', 'Comorian franc', 'KMF', '', 'Union of the Comoros', 'KM', 'COM', 'Comoros', '002', '014', 0, 0, 0, NULL, NULL),
(175, 'Mamoudzou', 'Mahorais', '175', 'euro', 'EUR', 'cent', 'Departmental Collectivity of Mayotte', 'YT', 'MYT', 'Mayotte', '002', '014', 0, 0, 0, NULL, NULL),
(178, 'Brazzaville', 'Congolese', '178', 'CFA franc (BEAC)', 'XAF', 'centime', 'Republic of the Congo', 'CG', 'COG', 'Congo', '002', '017', 0, 0, 0, NULL, NULL),
(180, 'Kinshasa', 'Congolese', '180', 'Congolese franc', 'CDF', 'centime', 'Democratic Republic of the Congo', 'CD', 'COD', 'Congo, the Democratic Republic of the', '002', '017', 0, 0, 0, NULL, NULL),
(184, 'Avarua', 'Cook Islander', '184', 'New Zealand dollar', 'NZD', 'cent', 'Cook Islands', 'CK', 'COK', 'Cook Islands', '009', '061', 0, 0, 0, NULL, NULL),
(188, 'San José', 'Costa Rican', '188', 'Costa Rican colón (pl. colones)', 'CRC', 'céntimo', 'Republic of Costa Rica', 'CR', 'CRI', 'Costa Rica', '019', '013', 0, 0, 0, NULL, NULL),
(191, 'Zagreb', 'Croatian', '191', 'kuna (inv.)', 'HRK', 'lipa (inv.)', 'Republic of Croatia', 'HR', 'HRV', 'Croatia', '150', '039', 1, 0, 1, NULL, NULL),
(192, 'Havana', 'Cuban', '192', 'Cuban peso', 'CUP', 'centavo', 'Republic of Cuba', 'CU', 'CUB', 'Cuba', '019', '029', 0, 0, 0, NULL, NULL),
(196, 'Nicosia', 'Cypriot', '196', 'euro', 'EUR', 'cent', 'Republic of Cyprus', 'CY', 'CYP', 'Cyprus', '142', '145', 1, 0, 0, NULL, NULL),
(203, 'Prague', 'Czech', '203', 'Czech koruna (pl. koruny)', 'CZK', 'halér', 'Czech Republic', 'CZ', 'CZE', 'Czech Republic', '150', '151', 1, 0, 1, NULL, NULL),
(204, 'Porto Novo (BJ1)', 'Beninese', '204', 'CFA franc (BCEAO)', 'XOF', 'centime', 'Republic of Benin', 'BJ', 'BEN', 'Benin', '002', '011', 0, 0, 0, NULL, NULL),
(208, 'Copenhagen', 'Danish', '208', 'Danish krone', 'DKK', 'øre (inv.)', 'Kingdom of Denmark', 'DK', 'DNK', 'Denmark', '150', '154', 1, 1, 0, NULL, NULL),
(212, 'Roseau', 'Dominican', '212', 'East Caribbean dollar', 'XCD', 'cent', 'Commonwealth of Dominica', 'DM', 'DMA', 'Dominica', '019', '029', 0, 0, 0, NULL, NULL),
(214, 'Santo Domingo', 'Dominican', '214', 'Dominican peso', 'DOP', 'centavo', 'Dominican Republic', 'DO', 'DOM', 'Dominican Republic', '019', '029', 0, 0, 0, NULL, NULL),
(218, 'Quito', 'Ecuadorian', '218', 'US dollar', 'USD', 'cent', 'Republic of Ecuador', 'EC', 'ECU', 'Ecuador', '019', '005', 0, 0, 0, NULL, NULL),
(222, 'San Salvador', 'Salvadoran', '222', 'Salvadorian colón (pl. colones)', 'SVC', 'centavo', 'Republic of El Salvador', 'SV', 'SLV', 'El Salvador', '019', '013', 0, 0, 0, NULL, NULL),
(226, 'Malabo', 'Equatorial Guinean', '226', 'CFA franc (BEAC)', 'XAF', 'centime', 'Republic of Equatorial Guinea', 'GQ', 'GNQ', 'Equatorial Guinea', '002', '017', 0, 0, 0, NULL, NULL),
(231, 'Addis Ababa', 'Ethiopian', '231', 'birr (inv.)', 'ETB', 'cent', 'Federal Democratic Republic of Ethiopia', 'ET', 'ETH', 'Ethiopia', '002', '014', 0, 0, 0, NULL, NULL),
(232, 'Asmara', 'Eritrean', '232', 'nakfa', 'ERN', 'cent', 'State of Eritrea', 'ER', 'ERI', 'Eritrea', '002', '014', 0, 0, 0, NULL, NULL),
(233, 'Tallinn', 'Estonian', '233', 'euro', 'EUR', 'cent', 'Republic of Estonia', 'EE', 'EST', 'Estonia', '150', '154', 1, 0, 1, NULL, NULL),
(234, 'Tórshavn', 'Faeroese', '234', 'Danish krone', 'DKK', 'øre (inv.)', 'Faeroe Islands', 'FO', 'FRO', 'Faroe Islands', '150', '154', 0, 0, 0, NULL, NULL),
(238, 'Stanley', 'Falkland Islander', '238', 'Falkland Islands pound', 'FKP', 'new penny', 'Falkland Islands', 'FK', 'FLK', 'Falkland Islands (Malvinas)', '019', '005', 0, 0, 0, NULL, NULL),
(239, 'King Edward Point (Grytviken)', 'of South Georgia and the South Sandwich Islands', '239', '', '', '', 'South Georgia and the South Sandwich Islands', 'GS', 'SGS', 'South Georgia and the South Sandwich Islands', '', '', 0, 0, 0, NULL, NULL),
(242, 'Suva', 'Fijian', '242', 'Fiji dollar', 'FJD', 'cent', 'Republic of Fiji', 'FJ', 'FJI', 'Fiji', '009', '054', 0, 0, 0, NULL, NULL),
(246, 'Helsinki', 'Finnish', '246', 'euro', 'EUR', 'cent', 'Republic of Finland', 'FI', 'FIN', 'Finland', '150', '154', 1, 1, 1, NULL, NULL),
(248, 'Mariehamn', 'Åland Islander', '248', 'euro', 'EUR', 'cent', 'Åland Islands', 'AX', 'ALA', 'Åland Islands', '150', '154', 0, 0, 0, NULL, NULL),
(250, 'Paris', 'French', '250', 'euro', 'EUR', 'cent', 'French Republic', 'FR', 'FRA', 'France', '150', '155', 1, 1, 1, NULL, NULL),
(254, 'Cayenne', 'Guianese', '254', 'euro', 'EUR', 'cent', 'French Guiana', 'GF', 'GUF', 'French Guiana', '019', '005', 0, 0, 0, NULL, NULL),
(258, 'Papeete', 'Polynesian', '258', 'CFP franc', 'XPF', 'centime', 'French Polynesia', 'PF', 'PYF', 'French Polynesia', '009', '061', 0, 0, 0, NULL, NULL),
(260, 'Port-aux-Francais', 'of French Southern and Antarctic Lands', '260', 'euro', 'EUR', 'cent', 'French Southern and Antarctic Lands', 'TF', 'ATF', 'French Southern Territories', '', '', 0, 0, 0, NULL, NULL),
(262, 'Djibouti', 'Djiboutian', '262', 'Djibouti franc', 'DJF', '', 'Republic of Djibouti', 'DJ', 'DJI', 'Djibouti', '002', '014', 0, 0, 0, NULL, NULL),
(266, 'Libreville', 'Gabonese', '266', 'CFA franc (BEAC)', 'XAF', 'centime', 'Gabonese Republic', 'GA', 'GAB', 'Gabon', '002', '017', 0, 0, 0, NULL, NULL),
(268, 'Tbilisi', 'Georgian', '268', 'lari', 'GEL', 'tetri (inv.)', 'Georgia', 'GE', 'GEO', 'Georgia', '142', '145', 0, 0, 0, NULL, NULL),
(270, 'Banjul', 'Gambian', '270', 'dalasi (inv.)', 'GMD', 'butut', 'Republic of the Gambia', 'GM', 'GMB', 'Gambia', '002', '011', 0, 0, 0, NULL, NULL),
(275, NULL, 'Palestinian', '275', NULL, NULL, NULL, NULL, 'PS', 'PSE', 'Palestinian Territory, Occupied', '142', '145', 0, 0, 0, NULL, NULL),
(276, 'Berlin', 'German', '276', 'euro', 'EUR', 'cent', 'Federal Republic of Germany', 'DE', 'DEU', 'Germany', '150', '155', 1, 1, 1, NULL, NULL),
(288, 'Accra', 'Ghanaian', '288', 'Ghana cedi', 'GHS', 'pesewa', 'Republic of Ghana', 'GH', 'GHA', 'Ghana', '002', '011', 0, 0, 0, NULL, NULL),
(292, 'Gibraltar', 'Gibraltarian', '292', 'Gibraltar pound', 'GIP', 'penny', 'Gibraltar', 'GI', 'GIB', 'Gibraltar', '150', '039', 0, 0, 0, NULL, NULL),
(296, 'Tarawa', 'Kiribatian', '296', 'Australian dollar', 'AUD', 'cent', 'Republic of Kiribati', 'KI', 'KIR', 'Kiribati', '009', '057', 0, 0, 0, NULL, NULL),
(300, 'Athens', 'Greek', '300', 'euro', 'EUR', 'cent', 'Hellenic Republic', 'GR', 'GRC', 'Greece', '150', '039', 1, 0, 1, NULL, NULL),
(304, 'Nuuk', 'Greenlander', '304', 'Danish krone', 'DKK', 'øre (inv.)', 'Greenland', 'GL', 'GRL', 'Greenland', '019', '021', 0, 1, 0, NULL, NULL),
(308, 'St George’s', 'Grenadian', '308', 'East Caribbean dollar', 'XCD', 'cent', 'Grenada', 'GD', 'GRD', 'Grenada', '019', '029', 0, 0, 0, NULL, NULL),
(312, 'Basse Terre', 'Guadeloupean', '312', 'euro', 'EUR ', 'cent', 'Guadeloupe', 'GP', 'GLP', 'Guadeloupe', '019', '029', 0, 0, 0, NULL, NULL),
(316, 'Agaña (Hagåtña)', 'Guamanian', '316', 'US dollar', 'USD', 'cent', 'Territory of Guam', 'GU', 'GUM', 'Guam', '009', '057', 0, 0, 0, NULL, NULL),
(320, 'Guatemala City', 'Guatemalan', '320', 'quetzal (pl. quetzales)', 'GTQ', 'centavo', 'Republic of Guatemala', 'GT', 'GTM', 'Guatemala', '019', '013', 0, 0, 0, NULL, NULL),
(324, 'Conakry', 'Guinean', '324', 'Guinean franc', 'GNF', '', 'Republic of Guinea', 'GN', 'GIN', 'Guinea', '002', '011', 0, 0, 0, NULL, NULL),
(328, 'Georgetown', 'Guyanese', '328', 'Guyana dollar', 'GYD', 'cent', 'Cooperative Republic of Guyana', 'GY', 'GUY', 'Guyana', '019', '005', 0, 0, 0, NULL, NULL),
(332, 'Port-au-Prince', 'Haitian', '332', 'gourde', 'HTG', 'centime', 'Republic of Haiti', 'HT', 'HTI', 'Haiti', '019', '029', 0, 0, 0, NULL, NULL),
(334, 'Territory of Heard Island and McDonald Islands', 'of Territory of Heard Island and McDonald Islands', '334', '', '', '', 'Territory of Heard Island and McDonald Islands', 'HM', 'HMD', 'Heard Island and McDonald Islands', '', '', 0, 0, 0, NULL, NULL),
(336, 'Vatican City', 'of the Holy See/of the Vatican', '336', 'euro', 'EUR', 'cent', 'the Holy See/ Vatican City State', 'VA', 'VAT', 'Holy See (Vatican City State)', '150', '039', 0, 0, 0, NULL, NULL),
(340, 'Tegucigalpa', 'Honduran', '340', 'lempira', 'HNL', 'centavo', 'Republic of Honduras', 'HN', 'HND', 'Honduras', '019', '013', 0, 0, 0, NULL, NULL),
(344, '(HK3)', 'Hong Kong Chinese', '344', 'Hong Kong dollar', 'HKD', 'cent', 'Hong Kong Special Administrative Region of the People’s Republic of China (HK2)', 'HK', 'HKG', 'Hong Kong', '142', '030', 0, 0, 0, NULL, NULL),
(348, 'Budapest', 'Hungarian', '348', 'forint (inv.)', 'HUF', '(fillér (inv.))', 'Republic of Hungary', 'HU', 'HUN', 'Hungary', '150', '151', 1, 0, 1, NULL, NULL),
(352, 'Reykjavik', 'Icelander', '352', 'króna (pl. krónur)', 'ISK', '', 'Republic of Iceland', 'IS', 'ISL', 'Iceland', '150', '154', 1, 1, 1, NULL, NULL),
(356, 'New Delhi', 'Indian', '356', 'Indian rupee', 'INR', 'paisa', 'Republic of India', 'IN', 'IND', 'India', '142', '034', 0, 0, 0, NULL, NULL),
(360, 'Jakarta', 'Indonesian', '360', 'Indonesian rupiah (inv.)', 'IDR', 'sen (inv.)', 'Republic of Indonesia', 'ID', 'IDN', 'Indonesia', '142', '035', 0, 0, 0, NULL, NULL),
(364, 'Tehran', 'Iranian', '364', 'Iranian rial', 'IRR', '(dinar) (IR1)', 'Islamic Republic of Iran', 'IR', 'IRN', 'Iran, Islamic Republic of', '142', '034', 0, 0, 0, NULL, NULL),
(368, 'Baghdad', 'Iraqi', '368', 'Iraqi dinar', 'IQD', 'fils (inv.)', 'Republic of Iraq', 'IQ', 'IRQ', 'Iraq', '142', '145', 0, 0, 0, NULL, NULL),
(372, 'Dublin', 'Irish', '372', 'euro', 'EUR', 'cent', 'Ireland (IE1)', 'IE', 'IRL', 'Ireland', '150', '154', 1, 0, 0, ',', '.'),
(376, '(IL1)', 'Israeli', '376', 'shekel', 'ILS', 'agora', 'State of Israel', 'IL', 'ISR', 'Israel', '142', '145', 0, 1, 0, NULL, NULL),
(380, 'Rome', 'Italian', '380', 'euro', 'EUR', 'cent', 'Italian Republic', 'IT', 'ITA', 'Italy', '150', '039', 1, 1, 1, NULL, NULL),
(384, 'Yamoussoukro (CI1)', 'Ivorian', '384', 'CFA franc (BCEAO)', 'XOF', 'centime', 'Republic of Côte d’Ivoire', 'CI', 'CIV', 'Côte d\'Ivoire', '002', '011', 0, 0, 0, NULL, NULL),
(388, 'Kingston', 'Jamaican', '388', 'Jamaica dollar', 'JMD', 'cent', 'Jamaica', 'JM', 'JAM', 'Jamaica', '019', '029', 0, 0, 0, NULL, NULL),
(392, 'Tokyo', 'Japanese', '392', 'yen (inv.)', 'JPY', '(sen (inv.)) (JP1)', 'Japan', 'JP', 'JPN', 'Japan', '142', '030', 0, 1, 1, NULL, NULL),
(398, 'Astana', 'Kazakh', '398', 'tenge (inv.)', 'KZT', 'tiyn', 'Republic of Kazakhstan', 'KZ', 'KAZ', 'Kazakhstan', '142', '143', 0, 0, 0, NULL, NULL),
(400, 'Amman', 'Jordanian', '400', 'Jordanian dinar', 'JOD', '100 qirsh', 'Hashemite Kingdom of Jordan', 'JO', 'JOR', 'Jordan', '142', '145', 0, 0, 0, NULL, NULL),
(404, 'Nairobi', 'Kenyan', '404', 'Kenyan shilling', 'KES', 'cent', 'Republic of Kenya', 'KE', 'KEN', 'Kenya', '002', '014', 0, 0, 0, NULL, NULL),
(408, 'Pyongyang', 'North Korean', '408', 'North Korean won (inv.)', 'KPW', 'chun (inv.)', 'Democratic People’s Republic of Korea', 'KP', 'PRK', 'Korea, Democratic People\'s Republic of', '142', '030', 0, 0, 0, NULL, NULL),
(410, 'Seoul', 'South Korean', '410', 'South Korean won (inv.)', 'KRW', '(chun (inv.))', 'Republic of Korea', 'KR', 'KOR', 'Korea, Republic of', '142', '030', 0, 0, 0, NULL, NULL),
(414, 'Kuwait City', 'Kuwaiti', '414', 'Kuwaiti dinar', 'KWD', 'fils (inv.)', 'State of Kuwait', 'KW', 'KWT', 'Kuwait', '142', '145', 0, 0, 0, NULL, NULL),
(417, 'Bishkek', 'Kyrgyz', '417', 'som', 'KGS', 'tyiyn', 'Kyrgyz Republic', 'KG', 'KGZ', 'Kyrgyzstan', '142', '143', 0, 0, 0, NULL, NULL),
(418, 'Vientiane', 'Lao', '418', 'kip (inv.)', 'LAK', '(at (inv.))', 'Lao People’s Democratic Republic', 'LA', 'LAO', 'Lao People\'s Democratic Republic', '142', '035', 0, 0, 0, NULL, NULL),
(422, 'Beirut', 'Lebanese', '422', 'Lebanese pound', 'LBP', '(piastre)', 'Lebanese Republic', 'LB', 'LBN', 'Lebanon', '142', '145', 0, 0, 0, NULL, NULL),
(426, 'Maseru', 'Basotho', '426', 'loti (pl. maloti)', 'LSL', 'sente', 'Kingdom of Lesotho', 'LS', 'LSO', 'Lesotho', '002', '018', 0, 0, 0, NULL, NULL),
(428, 'Riga', 'Latvian', '428', 'euro', 'EUR', 'cent', 'Republic of Latvia', 'LV', 'LVA', 'Latvia', '150', '154', 1, 0, 0, NULL, NULL),
(430, 'Monrovia', 'Liberian', '430', 'Liberian dollar', 'LRD', 'cent', 'Republic of Liberia', 'LR', 'LBR', 'Liberia', '002', '011', 0, 0, 0, NULL, NULL),
(434, 'Tripoli', 'Libyan', '434', 'Libyan dinar', 'LYD', 'dirham', 'Socialist People’s Libyan Arab Jamahiriya', 'LY', 'LBY', 'Libya', '002', '015', 0, 0, 0, NULL, NULL),
(438, 'Vaduz', 'Liechtensteiner', '438', 'Swiss franc', 'CHF', 'centime', 'Principality of Liechtenstein', 'LI', 'LIE', 'Liechtenstein', '150', '155', 1, 0, 0, NULL, NULL),
(440, 'Vilnius', 'Lithuanian', '440', 'euro', 'EUR', 'cent', 'Republic of Lithuania', 'LT', 'LTU', 'Lithuania', '150', '154', 1, 0, 1, NULL, NULL),
(442, 'Luxembourg', 'Luxembourger', '442', 'euro', 'EUR', 'cent', 'Grand Duchy of Luxembourg', 'LU', 'LUX', 'Luxembourg', '150', '155', 1, 1, 0, NULL, NULL),
(446, 'Macao (MO3)', 'Macanese', '446', 'pataca', 'MOP', 'avo', 'Macao Special Administrative Region of the People’s Republic of China (MO2)', 'MO', 'MAC', 'Macao', '142', '030', 0, 0, 0, NULL, NULL),
(450, 'Antananarivo', 'Malagasy', '450', 'ariary', 'MGA', 'iraimbilanja (inv.)', 'Republic of Madagascar', 'MG', 'MDG', 'Madagascar', '002', '014', 0, 0, 0, NULL, NULL),
(454, 'Lilongwe', 'Malawian', '454', 'Malawian kwacha (inv.)', 'MWK', 'tambala (inv.)', 'Republic of Malawi', 'MW', 'MWI', 'Malawi', '002', '014', 0, 0, 0, NULL, NULL),
(458, 'Kuala Lumpur (MY1)', 'Malaysian', '458', 'ringgit (inv.)', 'MYR', 'sen (inv.)', 'Malaysia', 'MY', 'MYS', 'Malaysia', '142', '035', 0, 1, 0, NULL, NULL),
(462, 'Malé', 'Maldivian', '462', 'rufiyaa', 'MVR', 'laari (inv.)', 'Republic of Maldives', 'MV', 'MDV', 'Maldives', '142', '034', 0, 0, 0, NULL, NULL),
(466, 'Bamako', 'Malian', '466', 'CFA franc (BCEAO)', 'XOF', 'centime', 'Republic of Mali', 'ML', 'MLI', 'Mali', '002', '011', 0, 0, 0, NULL, NULL),
(470, 'Valletta', 'Maltese', '470', 'euro', 'EUR', 'cent', 'Republic of Malta', 'MT', 'MLT', 'Malta', '150', '039', 1, 0, 0, NULL, NULL),
(474, 'Fort-de-France', 'Martinican', '474', 'euro', 'EUR', 'cent', 'Martinique', 'MQ', 'MTQ', 'Martinique', '019', '029', 0, 0, 0, NULL, NULL),
(478, 'Nouakchott', 'Mauritanian', '478', 'ouguiya', 'MRO', 'khoum', 'Islamic Republic of Mauritania', 'MR', 'MRT', 'Mauritania', '002', '011', 0, 0, 0, NULL, NULL),
(480, 'Port Louis', 'Mauritian', '480', 'Mauritian rupee', 'MUR', 'cent', 'Republic of Mauritius', 'MU', 'MUS', 'Mauritius', '002', '014', 0, 0, 0, NULL, NULL),
(484, 'Mexico City', 'Mexican', '484', 'Mexican peso', 'MXN', 'centavo', 'United Mexican States', 'MX', 'MEX', 'Mexico', '019', '013', 0, 1, 0, NULL, NULL),
(492, 'Monaco', 'Monegasque', '492', 'euro', 'EUR', 'cent', 'Principality of Monaco', 'MC', 'MCO', 'Monaco', '150', '155', 0, 0, 0, NULL, NULL),
(496, 'Ulan Bator', 'Mongolian', '496', 'tugrik', 'MNT', 'möngö (inv.)', 'Mongolia', 'MN', 'MNG', 'Mongolia', '142', '030', 0, 0, 0, NULL, NULL),
(498, 'Chisinau', 'Moldovan', '498', 'Moldovan leu (pl. lei)', 'MDL', 'ban', 'Republic of Moldova', 'MD', 'MDA', 'Moldova, Republic of', '150', '151', 0, 0, 0, NULL, NULL),
(499, 'Podgorica', 'Montenegrin', '499', 'euro', 'EUR', 'cent', 'Montenegro', 'ME', 'MNE', 'Montenegro', '150', '039', 0, 0, 0, NULL, NULL),
(500, 'Plymouth (MS2)', 'Montserratian', '500', 'East Caribbean dollar', 'XCD', 'cent', 'Montserrat', 'MS', 'MSR', 'Montserrat', '019', '029', 0, 0, 0, NULL, NULL),
(504, 'Rabat', 'Moroccan', '504', 'Moroccan dirham', 'MAD', 'centime', 'Kingdom of Morocco', 'MA', 'MAR', 'Morocco', '002', '015', 0, 0, 0, NULL, NULL),
(508, 'Maputo', 'Mozambican', '508', 'metical', 'MZN', 'centavo', 'Republic of Mozambique', 'MZ', 'MOZ', 'Mozambique', '002', '014', 0, 0, 0, NULL, NULL),
(512, 'Muscat', 'Omani', '512', 'Omani rial', 'OMR', 'baiza', 'Sultanate of Oman', 'OM', 'OMN', 'Oman', '142', '145', 0, 0, 0, NULL, NULL),
(516, 'Windhoek', 'Namibian', '516', 'Namibian dollar', 'NAD', 'cent', 'Republic of Namibia', 'NA', 'NAM', 'Namibia', '002', '018', 0, 0, 0, NULL, NULL),
(520, 'Yaren', 'Nauruan', '520', 'Australian dollar', 'AUD', 'cent', 'Republic of Nauru', 'NR', 'NRU', 'Nauru', '009', '057', 0, 0, 0, NULL, NULL),
(524, 'Kathmandu', 'Nepalese', '524', 'Nepalese rupee', 'NPR', 'paisa (inv.)', 'Nepal', 'NP', 'NPL', 'Nepal', '142', '034', 0, 0, 0, NULL, NULL),
(528, 'Amsterdam (NL2)', 'Dutch', '528', 'euro', 'EUR', 'cent', 'Kingdom of the Netherlands', 'NL', 'NLD', 'Netherlands', '150', '155', 1, 1, 0, NULL, NULL),
(531, 'Willemstad', 'Curaçaoan', '531', 'Netherlands Antillean guilder (CW1)', 'ANG', 'cent', 'Curaçao', 'CW', 'CUW', 'Curaçao', '019', '029', 0, 0, 0, NULL, NULL),
(533, 'Oranjestad', 'Aruban', '533', 'Aruban guilder', 'AWG', 'cent', 'Aruba', 'AW', 'ABW', 'Aruba', '019', '029', 0, 0, 0, NULL, NULL),
(534, 'Philipsburg', 'Sint Maartener', '534', 'Netherlands Antillean guilder (SX1)', 'ANG', 'cent', 'Sint Maarten', 'SX', 'SXM', 'Sint Maarten (Dutch part)', '019', '029', 0, 0, 0, NULL, NULL),
(535, NULL, 'of Bonaire, Sint Eustatius and Saba', '535', 'US dollar', 'USD', 'cent', NULL, 'BQ', 'BES', 'Bonaire, Sint Eustatius and Saba', '019', '029', 0, 0, 0, NULL, NULL),
(540, 'Nouméa', 'New Caledonian', '540', 'CFP franc', 'XPF', 'centime', 'New Caledonia', 'NC', 'NCL', 'New Caledonia', '009', '054', 0, 0, 0, NULL, NULL),
(548, 'Port Vila', 'Vanuatuan', '548', 'vatu (inv.)', 'VUV', '', 'Republic of Vanuatu', 'VU', 'VUT', 'Vanuatu', '009', '054', 0, 0, 0, NULL, NULL),
(554, 'Wellington', 'New Zealander', '554', 'New Zealand dollar', 'NZD', 'cent', 'New Zealand', 'NZ', 'NZL', 'New Zealand', '009', '053', 0, 0, 0, NULL, NULL),
(558, 'Managua', 'Nicaraguan', '558', 'córdoba oro', 'NIO', 'centavo', 'Republic of Nicaragua', 'NI', 'NIC', 'Nicaragua', '019', '013', 0, 0, 0, NULL, NULL),
(562, 'Niamey', 'Nigerien', '562', 'CFA franc (BCEAO)', 'XOF', 'centime', 'Republic of Niger', 'NE', 'NER', 'Niger', '002', '011', 0, 0, 0, NULL, NULL),
(566, 'Abuja', 'Nigerian', '566', 'naira (inv.)', 'NGN', 'kobo (inv.)', 'Federal Republic of Nigeria', 'NG', 'NGA', 'Nigeria', '002', '011', 0, 0, 0, NULL, NULL),
(570, 'Alofi', 'Niuean', '570', 'New Zealand dollar', 'NZD', 'cent', 'Niue', 'NU', 'NIU', 'Niue', '009', '061', 0, 0, 0, NULL, NULL),
(574, 'Kingston', 'Norfolk Islander', '574', 'Australian dollar', 'AUD', 'cent', 'Territory of Norfolk Island', 'NF', 'NFK', 'Norfolk Island', '009', '053', 0, 0, 0, NULL, NULL),
(578, 'Oslo', 'Norwegian', '578', 'Norwegian krone (pl. kroner)', 'NOK', 'øre (inv.)', 'Kingdom of Norway', 'NO', 'NOR', 'Norway', '150', '154', 1, 0, 0, NULL, NULL),
(580, 'Saipan', 'Northern Mariana Islander', '580', 'US dollar', 'USD', 'cent', 'Commonwealth of the Northern Mariana Islands', 'MP', 'MNP', 'Northern Mariana Islands', '009', '057', 0, 0, 0, NULL, NULL),
(581, 'United States Minor Outlying Islands', 'of United States Minor Outlying Islands', '581', 'US dollar', 'USD', 'cent', 'United States Minor Outlying Islands', 'UM', 'UMI', 'United States Minor Outlying Islands', '', '', 0, 0, 0, NULL, NULL),
(583, 'Palikir', 'Micronesian', '583', 'US dollar', 'USD', 'cent', 'Federated States of Micronesia', 'FM', 'FSM', 'Micronesia, Federated States of', '009', '057', 0, 0, 0, NULL, NULL),
(584, 'Majuro', 'Marshallese', '584', 'US dollar', 'USD', 'cent', 'Republic of the Marshall Islands', 'MH', 'MHL', 'Marshall Islands', '009', '057', 0, 0, 0, NULL, NULL),
(585, 'Melekeok', 'Palauan', '585', 'US dollar', 'USD', 'cent', 'Republic of Palau', 'PW', 'PLW', 'Palau', '009', '057', 0, 0, 0, NULL, NULL),
(586, 'Islamabad', 'Pakistani', '586', 'Pakistani rupee', 'PKR', 'paisa', 'Islamic Republic of Pakistan', 'PK', 'PAK', 'Pakistan', '142', '034', 0, 0, 0, NULL, NULL),
(591, 'Panama City', 'Panamanian', '591', 'balboa', 'PAB', 'centésimo', 'Republic of Panama', 'PA', 'PAN', 'Panama', '019', '013', 0, 0, 0, NULL, NULL),
(598, 'Port Moresby', 'Papua New Guinean', '598', 'kina (inv.)', 'PGK', 'toea (inv.)', 'Independent State of Papua New Guinea', 'PG', 'PNG', 'Papua New Guinea', '009', '054', 0, 0, 0, NULL, NULL),
(600, 'Asunción', 'Paraguayan', '600', 'guaraní', 'PYG', 'céntimo', 'Republic of Paraguay', 'PY', 'PRY', 'Paraguay', '019', '005', 0, 0, 0, NULL, NULL),
(604, 'Lima', 'Peruvian', '604', 'new sol', 'PEN', 'céntimo', 'Republic of Peru', 'PE', 'PER', 'Peru', '019', '005', 0, 0, 0, NULL, NULL),
(608, 'Manila', 'Filipino', '608', 'Philippine peso', 'PHP', 'centavo', 'Republic of the Philippines', 'PH', 'PHL', 'Philippines', '142', '035', 0, 0, 0, NULL, NULL),
(612, 'Adamstown', 'Pitcairner', '612', 'New Zealand dollar', 'NZD', 'cent', 'Pitcairn Islands', 'PN', 'PCN', 'Pitcairn', '009', '061', 0, 0, 0, NULL, NULL),
(616, 'Warsaw', 'Polish', '616', 'zloty', 'PLN', 'grosz (pl. groszy)', 'Republic of Poland', 'PL', 'POL', 'Poland', '150', '151', 1, 1, 1, NULL, NULL),
(620, 'Lisbon', 'Portuguese', '620', 'euro', 'EUR', 'cent', 'Portuguese Republic', 'PT', 'PRT', 'Portugal', '150', '039', 1, 1, 1, NULL, NULL),
(624, 'Bissau', 'Guinea-Bissau national', '624', 'CFA franc (BCEAO)', 'XOF', 'centime', 'Republic of Guinea-Bissau', 'GW', 'GNB', 'Guinea-Bissau', '002', '011', 0, 0, 0, NULL, NULL),
(626, 'Dili', 'East Timorese', '626', 'US dollar', 'USD', 'cent', 'Democratic Republic of East Timor', 'TL', 'TLS', 'Timor-Leste', '142', '035', 0, 0, 0, NULL, NULL),
(630, 'San Juan', 'Puerto Rican', '630', 'US dollar', 'USD', 'cent', 'Commonwealth of Puerto Rico', 'PR', 'PRI', 'Puerto Rico', '019', '029', 0, 0, 0, NULL, NULL),
(634, 'Doha', 'Qatari', '634', 'Qatari riyal', 'QAR', 'dirham', 'State of Qatar', 'QA', 'QAT', 'Qatar', '142', '145', 0, 0, 0, NULL, NULL),
(638, 'Saint-Denis', 'Reunionese', '638', 'euro', 'EUR', 'cent', 'Réunion', 'RE', 'REU', 'Réunion', '002', '014', 0, 0, 0, NULL, NULL),
(642, 'Bucharest', 'Romanian', '642', 'Romanian leu (pl. lei)', 'RON', 'ban (pl. bani)', 'Romania', 'RO', 'ROU', 'Romania', '150', '151', 1, 0, 1, NULL, NULL),
(643, 'Moscow', 'Russian', '643', 'Russian rouble', 'RUB', 'kopek', 'Russian Federation', 'RU', 'RUS', 'Russian Federation', '150', '151', 0, 0, 0, NULL, NULL),
(646, 'Kigali', 'Rwandan; Rwandese', '646', 'Rwandese franc', 'RWF', 'centime', 'Republic of Rwanda', 'RW', 'RWA', 'Rwanda', '002', '014', 0, 0, 0, NULL, NULL),
(652, 'Gustavia', 'of Saint Barthélemy', '652', 'euro', 'EUR', 'cent', 'Collectivity of Saint Barthélemy', 'BL', 'BLM', 'Saint Barthélemy', '019', '029', 0, 0, 0, NULL, NULL),
(654, 'Jamestown', 'Saint Helenian', '654', 'Saint Helena pound', 'SHP', 'penny', 'Saint Helena, Ascension and Tristan da Cunha', 'SH', 'SHN', 'Saint Helena, Ascension and Tristan da Cunha', '002', '011', 0, 0, 0, NULL, NULL),
(659, 'Basseterre', 'Kittsian; Nevisian', '659', 'East Caribbean dollar', 'XCD', 'cent', 'Federation of Saint Kitts and Nevis', 'KN', 'KNA', 'Saint Kitts and Nevis', '019', '029', 0, 0, 0, NULL, NULL),
(660, 'The Valley', 'Anguillan', '660', 'East Caribbean dollar', 'XCD', 'cent', 'Anguilla', 'AI', 'AIA', 'Anguilla', '019', '029', 0, 0, 0, NULL, NULL),
(662, 'Castries', 'Saint Lucian', '662', 'East Caribbean dollar', 'XCD', 'cent', 'Saint Lucia', 'LC', 'LCA', 'Saint Lucia', '019', '029', 0, 0, 0, NULL, NULL),
(663, 'Marigot', 'of Saint Martin', '663', 'euro', 'EUR', 'cent', 'Collectivity of Saint Martin', 'MF', 'MAF', 'Saint Martin (French part)', '019', '029', 0, 0, 0, NULL, NULL),
(666, 'Saint-Pierre', 'St-Pierrais; Miquelonnais', '666', 'euro', 'EUR', 'cent', 'Territorial Collectivity of Saint Pierre and Miquelon', 'PM', 'SPM', 'Saint Pierre and Miquelon', '019', '021', 0, 0, 0, NULL, NULL),
(670, 'Kingstown', 'Vincentian', '670', 'East Caribbean dollar', 'XCD', 'cent', 'Saint Vincent and the Grenadines', 'VC', 'VCT', 'Saint Vincent and the Grenadines', '019', '029', 0, 0, 0, NULL, NULL),
(674, 'San Marino', 'San Marinese', '674', 'euro', 'EUR ', 'cent', 'Republic of San Marino', 'SM', 'SMR', 'San Marino', '150', '039', 0, 0, 0, NULL, NULL),
(678, 'São Tomé', 'São Toméan', '678', 'dobra', 'STD', 'centavo', 'Democratic Republic of São Tomé and Príncipe', 'ST', 'STP', 'Sao Tome and Principe', '002', '017', 0, 0, 0, NULL, NULL),
(682, 'Riyadh', 'Saudi Arabian', '682', 'riyal', 'SAR', 'halala', 'Kingdom of Saudi Arabia', 'SA', 'SAU', 'Saudi Arabia', '142', '145', 0, 0, 0, NULL, NULL),
(686, 'Dakar', 'Senegalese', '686', 'CFA franc (BCEAO)', 'XOF', 'centime', 'Republic of Senegal', 'SN', 'SEN', 'Senegal', '002', '011', 0, 0, 0, NULL, NULL),
(688, 'Belgrade', 'Serb', '688', 'Serbian dinar', 'RSD', 'para (inv.)', 'Republic of Serbia', 'RS', 'SRB', 'Serbia', '150', '039', 0, 0, 0, NULL, NULL),
(690, 'Victoria', 'Seychellois', '690', 'Seychelles rupee', 'SCR', 'cent', 'Republic of Seychelles', 'SC', 'SYC', 'Seychelles', '002', '014', 0, 0, 0, NULL, NULL),
(694, 'Freetown', 'Sierra Leonean', '694', 'leone', 'SLL', 'cent', 'Republic of Sierra Leone', 'SL', 'SLE', 'Sierra Leone', '002', '011', 0, 0, 0, NULL, NULL),
(702, 'Singapore', 'Singaporean', '702', 'Singapore dollar', 'SGD', 'cent', 'Republic of Singapore', 'SG', 'SGP', 'Singapore', '142', '035', 0, 0, 0, NULL, NULL),
(703, 'Bratislava', 'Slovak', '703', 'euro', 'EUR', 'cent', 'Slovak Republic', 'SK', 'SVK', 'Slovakia', '150', '151', 1, 0, 1, NULL, NULL),
(704, 'Hanoi', 'Vietnamese', '704', 'dong', 'VND', '(10 hào', 'Socialist Republic of Vietnam', 'VN', 'VNM', 'Viet Nam', '142', '035', 0, 0, 0, NULL, NULL),
(705, 'Ljubljana', 'Slovene', '705', 'euro', 'EUR', 'cent', 'Republic of Slovenia', 'SI', 'SVN', 'Slovenia', '150', '039', 1, 0, 1, NULL, NULL),
(706, 'Mogadishu', 'Somali', '706', 'Somali shilling', 'SOS', 'cent', 'Somali Republic', 'SO', 'SOM', 'Somalia', '002', '014', 0, 0, 0, NULL, NULL),
(710, 'Pretoria (ZA1)', 'South African', '710', 'rand', 'ZAR', 'cent', 'Republic of South Africa', 'ZA', 'ZAF', 'South Africa', '002', '018', 0, 0, 0, NULL, NULL),
(716, 'Harare', 'Zimbabwean', '716', 'Zimbabwe dollar (ZW1)', 'ZWL', 'cent', 'Republic of Zimbabwe', 'ZW', 'ZWE', 'Zimbabwe', '002', '014', 0, 0, 0, NULL, NULL),
(724, 'Madrid', 'Spaniard', '724', 'euro', 'EUR', 'cent', 'Kingdom of Spain', 'ES', 'ESP', 'Spain', '150', '039', 1, 1, 1, NULL, NULL),
(728, 'Juba', 'South Sudanese', '728', 'South Sudanese pound', 'SSP', 'piaster', 'Republic of South Sudan', 'SS', 'SSD', 'South Sudan', '002', '015', 0, 0, 0, NULL, NULL),
(729, 'Khartoum', 'Sudanese', '729', 'Sudanese pound', 'SDG', 'piastre', 'Republic of the Sudan', 'SD', 'SDN', 'Sudan', '002', '015', 0, 0, 0, NULL, NULL),
(732, 'Al aaiun', 'Sahrawi', '732', 'Moroccan dirham', 'MAD', 'centime', 'Western Sahara', 'EH', 'ESH', 'Western Sahara', '002', '015', 0, 0, 0, NULL, NULL),
(740, 'Paramaribo', 'Surinamese', '740', 'Surinamese dollar', 'SRD', 'cent', 'Republic of Suriname', 'SR', 'SUR', 'Suriname', '019', '005', 0, 0, 0, NULL, NULL),
(744, 'Longyearbyen', 'of Svalbard', '744', 'Norwegian krone (pl. kroner)', 'NOK', 'øre (inv.)', 'Svalbard and Jan Mayen', 'SJ', 'SJM', 'Svalbard and Jan Mayen', '150', '154', 0, 0, 0, NULL, NULL),
(748, 'Mbabane', 'Swazi', '748', 'lilangeni', 'SZL', 'cent', 'Kingdom of Swaziland', 'SZ', 'SWZ', 'Swaziland', '002', '018', 0, 0, 0, NULL, NULL),
(752, 'Stockholm', 'Swedish', '752', 'krona (pl. kronor)', 'SEK', 'öre (inv.)', 'Kingdom of Sweden', 'SE', 'SWE', 'Sweden', '150', '154', 1, 1, 1, NULL, NULL),
(756, 'Berne', 'Swiss', '756', 'Swiss franc', 'CHF', 'centime', 'Swiss Confederation', 'CH', 'CHE', 'Switzerland', '150', '155', 1, 1, 0, NULL, NULL),
(760, 'Damascus', 'Syrian', '760', 'Syrian pound', 'SYP', 'piastre', 'Syrian Arab Republic', 'SY', 'SYR', 'Syrian Arab Republic', '142', '145', 0, 0, 0, NULL, NULL),
(762, 'Dushanbe', 'Tajik', '762', 'somoni', 'TJS', 'diram', 'Republic of Tajikistan', 'TJ', 'TJK', 'Tajikistan', '142', '143', 0, 0, 0, NULL, NULL),
(764, 'Bangkok', 'Thai', '764', 'baht (inv.)', 'THB', 'satang (inv.)', 'Kingdom of Thailand', 'TH', 'THA', 'Thailand', '142', '035', 0, 0, 0, NULL, NULL),
(768, 'Lomé', 'Togolese', '768', 'CFA franc (BCEAO)', 'XOF', 'centime', 'Togolese Republic', 'TG', 'TGO', 'Togo', '002', '011', 0, 0, 0, NULL, NULL),
(772, '(TK2)', 'Tokelauan', '772', 'New Zealand dollar', 'NZD', 'cent', 'Tokelau', 'TK', 'TKL', 'Tokelau', '009', '061', 0, 0, 0, NULL, NULL),
(776, 'Nuku’alofa', 'Tongan', '776', 'pa’anga (inv.)', 'TOP', 'seniti (inv.)', 'Kingdom of Tonga', 'TO', 'TON', 'Tonga', '009', '061', 0, 0, 0, NULL, NULL),
(780, 'Port of Spain', 'Trinidadian; Tobagonian', '780', 'Trinidad and Tobago dollar', 'TTD', 'cent', 'Republic of Trinidad and Tobago', 'TT', 'TTO', 'Trinidad and Tobago', '019', '029', 0, 0, 0, NULL, NULL),
(784, 'Abu Dhabi', 'Emirian', '784', 'UAE dirham', 'AED', 'fils (inv.)', 'United Arab Emirates', 'AE', 'ARE', 'United Arab Emirates', '142', '145', 0, 0, 0, NULL, NULL),
(788, 'Tunis', 'Tunisian', '788', 'Tunisian dinar', 'TND', 'millime', 'Republic of Tunisia', 'TN', 'TUN', 'Tunisia', '002', '015', 0, 0, 0, NULL, NULL),
(792, 'Ankara', 'Turk', '792', 'Turkish lira (inv.)', 'TRY', 'kurus (inv.)', 'Republic of Turkey', 'TR', 'TUR', 'Turkey', '142', '145', 0, 0, 0, NULL, NULL),
(795, 'Ashgabat', 'Turkmen', '795', 'Turkmen manat (inv.)', 'TMT', 'tenge (inv.)', 'Turkmenistan', 'TM', 'TKM', 'Turkmenistan', '142', '143', 0, 0, 0, NULL, NULL),
(796, 'Cockburn Town', 'Turks and Caicos Islander', '796', 'US dollar', 'USD', 'cent', 'Turks and Caicos Islands', 'TC', 'TCA', 'Turks and Caicos Islands', '019', '029', 0, 0, 0, NULL, NULL),
(798, 'Funafuti', 'Tuvaluan', '798', 'Australian dollar', 'AUD', 'cent', 'Tuvalu', 'TV', 'TUV', 'Tuvalu', '009', '061', 0, 0, 0, NULL, NULL),
(800, 'Kampala', 'Ugandan', '800', 'Uganda shilling', 'UGX', 'cent', 'Republic of Uganda', 'UG', 'UGA', 'Uganda', '002', '014', 0, 0, 0, NULL, NULL),
(804, 'Kiev', 'Ukrainian', '804', 'hryvnia', 'UAH', 'kopiyka', 'Ukraine', 'UA', 'UKR', 'Ukraine', '150', '151', 0, 0, 0, NULL, NULL),
(807, 'Skopje', 'of the former Yugoslav Republic of Macedonia', '807', 'denar (pl. denars)', 'MKD', 'deni (inv.)', 'the former Yugoslav Republic of Macedonia', 'MK', 'MKD', 'Macedonia, the former Yugoslav Republic of', '150', '039', 0, 0, 0, NULL, NULL),
(818, 'Cairo', 'Egyptian', '818', 'Egyptian pound', 'EGP', 'piastre', 'Arab Republic of Egypt', 'EG', 'EGY', 'Egypt', '002', '015', 0, 0, 0, NULL, NULL),
(826, 'London', 'British', '826', 'pound sterling', 'GBP', 'penny (pl. pence)', 'United Kingdom of Great Britain and Northern Ireland', 'GB', 'GBR', 'United Kingdom', '150', '154', 1, 0, 0, NULL, NULL),
(831, 'St Peter Port', 'of Guernsey', '831', 'Guernsey pound (GG2)', 'GGP (GG2)', 'penny (pl. pence)', 'Bailiwick of Guernsey', 'GG', 'GGY', 'Guernsey', '150', '154', 0, 0, 0, NULL, NULL),
(832, 'St Helier', 'of Jersey', '832', 'Jersey pound (JE2)', 'JEP (JE2)', 'penny (pl. pence)', 'Bailiwick of Jersey', 'JE', 'JEY', 'Jersey', '150', '154', 0, 0, 0, NULL, NULL),
(833, 'Douglas', 'Manxman; Manxwoman', '833', 'Manx pound (IM2)', 'IMP (IM2)', 'penny (pl. pence)', 'Isle of Man', 'IM', 'IMN', 'Isle of Man', '150', '154', 0, 0, 0, NULL, NULL),
(834, 'Dodoma (TZ1)', 'Tanzanian', '834', 'Tanzanian shilling', 'TZS', 'cent', 'United Republic of Tanzania', 'TZ', 'TZA', 'Tanzania, United Republic of', '002', '014', 0, 0, 0, NULL, NULL),
(840, 'Washington DC', 'American', '840', 'US dollar', 'USD', 'cent', 'United States of America', 'US', 'USA', 'United States', '019', '021', 0, 0, 0, NULL, NULL),
(850, 'Charlotte Amalie', 'US Virgin Islander', '850', 'US dollar', 'USD', 'cent', 'United States Virgin Islands', 'VI', 'VIR', 'Virgin Islands, U.S.', '019', '029', 0, 0, 0, NULL, NULL),
(854, 'Ouagadougou', 'Burkinabe', '854', 'CFA franc (BCEAO)', 'XOF', 'centime', 'Burkina Faso', 'BF', 'BFA', 'Burkina Faso', '002', '011', 0, 0, 0, NULL, NULL),
(858, 'Montevideo', 'Uruguayan', '858', 'Uruguayan peso', 'UYU', 'centésimo', 'Eastern Republic of Uruguay', 'UY', 'URY', 'Uruguay', '019', '005', 0, 1, 0, NULL, NULL),
(860, 'Tashkent', 'Uzbek', '860', 'sum (inv.)', 'UZS', 'tiyin (inv.)', 'Republic of Uzbekistan', 'UZ', 'UZB', 'Uzbekistan', '142', '143', 0, 0, 0, NULL, NULL),
(862, 'Caracas', 'Venezuelan', '862', 'bolívar fuerte (pl. bolívares fuertes)', 'VEF', 'céntimo', 'Bolivarian Republic of Venezuela', 'VE', 'VEN', 'Venezuela, Bolivarian Republic of', '019', '005', 0, 0, 0, NULL, NULL),
(876, 'Mata-Utu', 'Wallisian; Futunan; Wallis and Futuna Islander', '876', 'CFP franc', 'XPF', 'centime', 'Wallis and Futuna', 'WF', 'WLF', 'Wallis and Futuna', '009', '061', 0, 0, 0, NULL, NULL),
(882, 'Apia', 'Samoan', '882', 'tala (inv.)', 'WST', 'sene (inv.)', 'Independent State of Samoa', 'WS', 'WSM', 'Samoa', '009', '061', 0, 0, 0, NULL, NULL),
(887, 'San’a', 'Yemenite', '887', 'Yemeni rial', 'YER', 'fils (inv.)', 'Republic of Yemen', 'YE', 'YEM', 'Yemen', '142', '145', 0, 0, 0, NULL, NULL),
(894, 'Lusaka', 'Zambian', '894', 'Zambian kwacha (inv.)', 'ZMW', 'ngwee (inv.)', 'Republic of Zambia', 'ZM', 'ZMB', 'Zambia', '002', '014', 0, 0, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
CREATE TABLE IF NOT EXISTS `departments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `description` text,
  `location` varchar(255) DEFAULT NULL,
  `head_of_department` varchar(100) DEFAULT NULL,
  `number_of_employees` int(11) DEFAULT NULL,
  `budget` decimal(10,2) DEFAULT NULL,
  `excerpt` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `category` varchar(20) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `title` (`title`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `title`, `description`, `location`, `head_of_department`, `number_of_employees`, `budget`, `excerpt`, `slug`, `category`, `active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Finance', '<div class=\"markdown markdown-main-panel\" dir=\"ltr\">\r\n<h2 class=\"\" data-sourcepos=\"1:1-1:40\">Finance Department description</h2>\r\n<p data-sourcepos=\"3:1-3:22\"><strong>Finance department</strong></p>\r\n<p data-sourcepos=\"5:1-5:138\">The Finance Department is responsible for overseeing the financial health and operations of [Company Name]. Our primary functions include:</p>\r\n<ul data-sourcepos=\"7:1-8:31\">\r\n<li data-sourcepos=\"7:1-7:147\"><strong>Financial Planning and Analysis:</strong> Developing financial forecasts, budgets, and strategic plans to support the company\'s growth and objectives.</li>\r\n<li data-sourcepos=\"8:1-8:31\"><strong>Accounting and Reporting:</strong> Ensuring accurate and timely financial reporting, including financial statements, tax returns, and regulatory filings.</li>\r\n<li data-sourcepos=\"9:1-9:68\"><strong>Treasury Management:</strong> Managing cash flow, investments, and risk exposure to optimize the company\'s financial resources.</li>\r\n<li data-sourcepos=\"10:1-10:135\"><strong>Financial Controls:</strong> Implementing and maintaining internal controls to safeguard assets, prevent fraud, and ensure compliance with relevant regulations.</li>\r\n<li data-sourcepos=\"11:1-12:0\"><strong>Financial Analysis:</strong> Providing financial analysis and insights to support decision-making and strategic initiatives.</li>\r\n</ul>\r\n<p data-sourcepos=\"13:1-13:297\">The Finance Department works closely with other departments within the organization to provide financial guidance, support business operations, and drive profitability.</p>\r\n</div>', 'New York', 'Biniam Debessay', 12, '10000000.00', '\r\nFinance Department description\r\nFinance department\r\nThe Finance Department is responsible for over...', 'financevgggg', 'Finance', 1, '2024-09-27 12:45:43', '2024-09-27 17:58:16', NULL),
(2, 'Marketing', '<div class=\"markdown markdown-main-panel\" dir=\"ltr\">\r\n<h2 class=\"\" data-sourcepos=\"1:1-1:42\">Marketing Department Description</h2>\r\n<p data-sourcepos=\"3:1-3:24\"><strong>Marketing Department</strong></p>\r\n<p data-sourcepos=\"5:1-5:145\">The Marketing Department is responsible for developing and implementing strategies to promote the organization\'s products or services and achieve its business objectives. We work closely with other departments to understand customer needs, identify market opportunities, and create effective marketing campaigns.</p>\r\n<p data-sourcepos=\"7:1-7:33\"><strong>Key responsibilities include:</strong></p>\r\n<ul data-sourcepos=\"9:1-9:1\">\r\n<li data-sourcepos=\"9:1-9:1\"><strong>Market research:</strong> Conducting research to understand customer preferences, market trends, and competitor activities.</li>\r\n<li data-sourcepos=\"10:1-10:78\"><strong>Brand management:</strong> Developing and maintaining a strong brand identity and image.</li>\r\n<li data-sourcepos=\"11:1-11:145\"><strong>Product marketing:</strong> Promoting products or services through various channels, including advertising, public relations, and digital marketing.</li>\r\n<li data-sourcepos=\"12:1-12:36\"><strong>Sales support:</strong> Providing sales teams with marketing materials and tools to help them close deals.</li>\r\n<li data-sourcepos=\"13:1-13:162\"><strong>Customer relationship management:</strong> Building and maintaining relationships with customers through targeted marketing campaigns and excellent customer service.</li>\r\n<li data-sourcepos=\"14:1-15:0\"><strong>Analytics:</strong> Measuring the effectiveness of marketing campaigns and analyzing data to improve performance.</li>\r\n</ul>\r\n<p data-sourcepos=\"16:1-16:83\"><strong>We are committed to delivering exceptional results and driving business growth.</strong></p>\r\n</div>\r\n<p> </p>', 'Chicago', 'Rahel Alemu', 5, '1000000.00', '\r\nMarketing Department Description\r\nMarketing Department\r\nThe Marketing Department is responsible fo...', 'marketing', 'Marketing', 1, '2024-09-27 12:45:43', '2024-09-27 17:58:36', NULL),
(3, 'Human Resources', '<div class=\"markdown markdown-main-panel\" dir=\"ltr\">\r\n<h2 class=\"\" data-sourcepos=\"1:1-1:48\">Sample Human Resources Department description</h2>\r\n<p data-sourcepos=\"3:1-3:30\"><strong>Human Resources Department</strong></p>\r\n<p data-sourcepos=\"5:1-5:124\">The Human Resources (HR) Department is responsible for overseeing all aspects of employee relations within the organization. Our primary objectives include:</p>\r\n<ul data-sourcepos=\"7:1-7:130\">\r\n<li data-sourcepos=\"7:1-7:130\"><strong>Talent Acquisition:</strong> Attracting, selecting, and hiring qualified individuals who align with the company\'s mission and values.</li>\r\n<li data-sourcepos=\"8:1-8:152\"><strong>Employee Development:</strong> Providing opportunities for professional growth, training, and development to enhance employee performance and satisfaction.</li>\r\n<li data-sourcepos=\"9:1-9:75\"><strong>Compensation and Benefits:</strong> Ensuring fair and competitive compensation packages, including salary, benefits, and incentives.</li>\r\n<li data-sourcepos=\"10:1-10:140\"><strong>Employee Relations:</strong> Fostering a positive and inclusive work environment, addressing employee concerns, and managing employee relations issues.</li>\r\n<li data-sourcepos=\"11:1-12:0\"><strong>Compliance:</strong> Ensuring adherence to all relevant labor laws, regulations, and company policies.</li>\r\n</ul>\r\n<p data-sourcepos=\"13:1-13:170\">By focusing on these key areas, the HR Department aims to create a thriving workplace that supports employee engagement, productivity, and overall organizational success.</p>\r\n</div>', 'Dallas', 'Hanna Mammo', 5, '2400000.00', '\r\nSample Human Resources Department description\r\nHuman Resources Department\r\nThe Human Resources (HR...', 'human-resources', 'Human Resources', 1, '2024-09-27 12:45:43', '2024-09-27 13:33:58', NULL),
(4, 'Procurement', '<div class=\"markdown markdown-main-panel\" dir=\"ltr\">\r\n<h2 class=\"\" data-sourcepos=\"1:1-1:44\">Procurement Department description</h2>\r\n<p data-sourcepos=\"3:1-3:26\"><strong>Procurement Department</strong></p>\r\n<p data-sourcepos=\"5:1-5:142\">The Procurement Department is responsible for acquiring goods and services necessary for the organization\'s operations in a cost-effective and efficient manner. Our primary functions include:</p>\r\n<ul data-sourcepos=\"7:1-12:0\">\r\n<li data-sourcepos=\"7:1-7:148\"><strong>Vendor Management:</strong> Identifying, evaluating, and selecting reliable vendors who can provide quality products or services at competitive prices.</li>\r\n<li data-sourcepos=\"8:1-8:139\"><strong>Purchasing:</strong> Placing orders with vendors, negotiating terms and conditions, and managing the procurement process from start to finish.</li>\r\n<li data-sourcepos=\"9:1-9:165\"><strong>Contract Management:</strong> Developing and managing contracts with vendors to ensure compliance with contractual obligations and protect the organization\'s interests.</li>\r\n<li data-sourcepos=\"10:1-10:178\"><strong>Supplier Relationship Management:</strong> Building and maintaining strong relationships with suppliers to foster collaboration and ensure a continuous supply of goods and services.</li>\r\n<li data-sourcepos=\"11:1-12:0\"><strong>Cost Reduction:</strong> Implementing strategies to reduce procurement costs, such as negotiating better prices, consolidating purchases, and identifying cost-saving opportunities.</li>\r\n</ul>\r\n<p data-sourcepos=\"13:1-13:144\">By effectively managing the procurement process, the Procurement Department contributes to the organization\'s overall profitability and success.</p>\r\n</div>', NULL, 'Habtom Bekele', 10, '5000000.00', '\r\nProcurement Department description\r\nProcurement Department\r\nThe Procurement Department is responsi...', 'procurement-department', NULL, 1, '2024-09-27 13:41:27', '2024-09-27 17:59:12', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
CREATE TABLE IF NOT EXISTS `invoices` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `clientid` int(10) UNSIGNED DEFAULT NULL,
  `userid` int(10) UNSIGNED DEFAULT NULL,
  `isinvoice` int(10) NOT NULL DEFAULT '0',
  `invoicestatusid` int(10) UNSIGNED NOT NULL DEFAULT '1',
  `invoicenumber` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `clientpo` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `ponumber` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `invoiceat` date DEFAULT NULL,
  `dueat` date DEFAULT NULL,
  `terms` text COLLATE utf8_unicode_ci,
  `shipvia` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `shipat` date DEFAULT NULL,
  `salesrepresentative` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `discountamount` double(8,2) DEFAULT NULL,
  `totalamount` decimal(13,2) DEFAULT NULL,
  `netbalance` decimal(13,2) DEFAULT NULL,
  `taxrateid` int(10) DEFAULT NULL,
  `quoteid` int(10) UNSIGNED DEFAULT NULL,
  `quoteinvoiceid` int(10) UNSIGNED DEFAULT NULL,
  `quotenumber` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `isamountdiscount` tinyint(1) DEFAULT NULL,
  `invoicefooter` text COLLATE utf8_unicode_ci,
  `partialpayment` decimal(13,2) DEFAULT NULL,
  `customernotes` varchar(1000) COLLATE utf8_unicode_ci DEFAULT NULL,
  `statementnotes` varchar(1000) COLLATE utf8_unicode_ci DEFAULT NULL,
  `publicnotes` text COLLATE utf8_unicode_ci,
  `internalnotes` varchar(1000) COLLATE utf8_unicode_ci DEFAULT NULL,
  `customvalue1` decimal(13,2) DEFAULT NULL,
  `customvalue2` decimal(13,2) DEFAULT NULL,
  `customtextvalue2` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `customtextvalue1` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `clientid`, `userid`, `isinvoice`, `invoicestatusid`, `invoicenumber`, `clientpo`, `ponumber`, `invoiceat`, `dueat`, `terms`, `shipvia`, `shipat`, `salesrepresentative`, `discountamount`, `totalamount`, `netbalance`, `taxrateid`, `quoteid`, `quoteinvoiceid`, `quotenumber`, `isamountdiscount`, `invoicefooter`, `partialpayment`, `customernotes`, `statementnotes`, `publicnotes`, `internalnotes`, `customvalue1`, `customvalue2`, `customtextvalue2`, `customtextvalue1`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1003, 1, 0, 1, '0212', 'GOHE-0090', NULL, '2020-07-08', '2020-07-31', NULL, NULL, NULL, 'Biniam ', NULL, '2600.00', NULL, NULL, NULL, NULL, NULL, NULL, 'FOOTER', '9.99', NULL, NULL, 'PUBLIC', 'INTERNAL', NULL, NULL, NULL, NULL, '2020-07-11 13:44:29', '2020-07-12 19:18:57', NULL),
(2, 1004, 3, 0, 1, '0203', NULL, NULL, '2020-07-01', '2020-07-31', NULL, NULL, NULL, 'Dawit', NULL, '110299.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-11 13:45:23', '2020-07-12 19:20:23', NULL),
(3, 1005, 2, 1, 1, '0199', NULL, NULL, '2020-07-09', '2020-08-30', NULL, NULL, NULL, NULL, NULL, '2500.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-12 19:51:46', NULL),
(4, 1551, 1, 1, 1, '0208', NULL, NULL, '2020-07-06', '2022-08-31', NULL, NULL, NULL, NULL, NULL, '1086.98', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-11 13:45:42', '2020-07-12 19:19:44', NULL),
(5, 1084, 3, 1, 1, '0200', NULL, NULL, '2020-07-08', '2020-07-31', NULL, NULL, NULL, NULL, NULL, '29839.60', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-16 06:53:16', NULL),
(6, 1542, 1, 1, 1, '0205', NULL, NULL, '2020-07-06', '2021-08-31', NULL, NULL, NULL, NULL, NULL, '1500.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-12 19:20:11', NULL),
(7, 1005, 2, 1, 1, '0207', NULL, NULL, '2020-07-05', '2021-08-31', NULL, NULL, NULL, NULL, NULL, '235.99', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-12 19:51:54', NULL),
(8, 1006, 3, 1, 1, '0197', NULL, NULL, '2020-07-10', '2022-08-31', NULL, NULL, NULL, NULL, NULL, '5220.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-12 19:20:56', NULL),
(9, 1003, 2, 1, 1, '0201', NULL, NULL, '2020-07-05', '2020-07-31', NULL, NULL, NULL, NULL, NULL, '23599.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-12 19:43:50', NULL),
(10, 1554, 1, 1, 1, '0206', 'BEAM-079', NULL, '2020-07-02', '2020-08-31', NULL, NULL, NULL, 'Samuel', NULL, '18824.70', NULL, NULL, NULL, NULL, NULL, NULL, 'ERP V.2.0.3. POWERED BY AFRO PROCUREMENT SOLUTIONS PLC', '0.00', NULL, NULL, 'DIRECT ALL INQUIRIES TO: MAKE DIRECT DEPOSITS TO\r\nSAMUEL A. ABAY BANK\r\n+251 911 23 00 27 / +251 911 71 4690', 'CORPORATE CLIENT', NULL, NULL, NULL, NULL, NULL, '2020-07-12 19:52:15', NULL),
(11, 1005, 2, 1, 1, '0196', NULL, NULL, '2020-07-06', '2021-08-31', NULL, NULL, NULL, NULL, NULL, '1500.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-12 19:43:31', NULL),
(12, 1006, 1, 1, 1, '0211', NULL, NULL, '2020-07-06', '2020-08-10', NULL, NULL, NULL, 'Hanna ', NULL, '1500.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-12 19:19:24', NULL),
(13, 1003, 2, 1, 1, '0202', NULL, NULL, '2020-07-04', '2020-07-31', NULL, NULL, NULL, NULL, NULL, '108698.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-12 19:52:02', NULL),
(14, 1004, 2, 1, 1, '0209', NULL, NULL, '2020-07-12', '2021-08-22', NULL, NULL, NULL, NULL, NULL, '23599.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-12 19:39:59', NULL),
(15, 1005, 1, 1, 1, '0210', NULL, NULL, '2020-07-08', '2020-08-03', NULL, NULL, NULL, 'Hanna ', NULL, '1500.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-12 19:19:31', NULL),
(16, 1403, 1, 1, 1, 'CSI-ST1-01-0000420', NULL, NULL, '2020-07-11', '2022-08-31', NULL, NULL, NULL, 'Biniam ', NULL, '1695.65', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1950.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-13 10:27:27', NULL),
(17, 1028, 1, 1, 1, '007612', '4F3S8J', NULL, '2020-07-12', '2020-07-31', NULL, NULL, NULL, 'Rahel', NULL, '31319.00', NULL, NULL, NULL, NULL, NULL, NULL, 'FOOTER 0213', '0.01', NULL, NULL, 'PUBLIC 0213', 'INTERNAL 0213', NULL, NULL, NULL, NULL, '2020-07-11 17:13:44', '2020-07-12 20:13:30', NULL),
(18, 1393, 1, 1, 1, '007611', '0214', NULL, '2020-07-12', '2020-07-31', NULL, NULL, NULL, 'Dawit', NULL, '30235.99', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-11 22:51:51', '2020-07-12 20:06:43', NULL),
(19, 1388, 1, 1, 1, '007610', '4F3S8J', NULL, '2020-07-13', '2020-08-31', NULL, NULL, NULL, 'Rahel', NULL, '8415.65', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0.01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-11 22:53:26', '2020-07-13 20:51:43', NULL),
(20, 1616, 1, 1, 1, '007611', NULL, NULL, '2020-07-13', '2020-07-13', NULL, NULL, NULL, 'Biniam ', NULL, '1695.65', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-13 22:34:30', '2020-07-13 22:51:54', NULL),
(21, 1045, 1, 1, 1, '007612', NULL, NULL, '2020-07-13', '2020-07-20', NULL, NULL, NULL, 'Biniam ', NULL, '2500.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-13 22:38:11', '2020-07-13 22:52:51', NULL),
(22, 1508, 1, 1, 1, '007613', NULL, NULL, '2020-07-13', '2020-07-19', NULL, NULL, NULL, 'Biniam ', NULL, '2600.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-13 22:45:33', '2020-07-13 22:53:11', NULL),
(23, 1616, 1, 1, 1, '007614', NULL, NULL, '2020-07-13', '2020-07-13', NULL, NULL, NULL, NULL, NULL, '2831.88', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-13 22:47:24', '2020-07-13 22:52:59', NULL),
(24, 1604, 1, 1, 1, '007615', NULL, NULL, '2020-07-13', '2020-07-27', NULL, NULL, NULL, NULL, NULL, '8509.90', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-13 22:48:29', '2020-07-13 22:52:29', NULL),
(25, 1004, 1, 1, 1, '007616', NULL, NULL, '2020-07-14', '2020-07-31', NULL, NULL, NULL, 'Biniam ', NULL, '9000.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-13 22:49:55', '2020-07-15 09:22:04', NULL),
(26, 1122, 1, 0, 1, '007617', NULL, NULL, '2020-07-13', '2020-07-31', NULL, NULL, NULL, NULL, NULL, '8263.76', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-14 05:33:39', '2020-07-14 06:30:54', NULL),
(27, 1527, 1, 0, 1, '007618', NULL, NULL, '2020-07-14', '2020-07-31', NULL, NULL, NULL, 'Rahel', NULL, '15800.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-14 05:42:07', '2020-07-15 10:33:27', NULL),
(28, 1658, 1, 0, 1, 'Q10201', NULL, NULL, '2019-07-01', '2020-07-31', NULL, NULL, NULL, 'Samuel', NULL, '499.86', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-16 09:51:26', '2020-11-03 09:27:22', NULL),
(29, 1166, NULL, 0, 1, '111', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '15040.98', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-22 11:23:12', '2020-07-22 11:23:12', NULL),
(30, 1166, NULL, 0, 1, '0025', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '8920.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-22 11:26:03', '2020-07-22 11:26:03', NULL),
(31, 1166, NULL, 0, 1, 'A025', NULL, NULL, '2020-07-22', NULL, NULL, NULL, NULL, NULL, NULL, '3935.99', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-22 11:28:19', '2020-07-22 11:28:19', NULL),
(32, 1657, NULL, 0, 1, 'Q10204', NULL, NULL, '2020-07-22', '2020-08-22', NULL, NULL, NULL, 'Biniam ', NULL, '599.88', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-22 11:33:25', '2020-07-22 11:51:30', NULL),
(33, 1196, 1, 0, 1, '00000318', NULL, NULL, '2020-11-03', NULL, NULL, NULL, NULL, 'Biniam ', NULL, '2831.88', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-11-03 09:24:47', '2020-11-03 09:27:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

DROP TABLE IF EXISTS `invoice_items`;
CREATE TABLE IF NOT EXISTS `invoice_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `userid` int(10) UNSIGNED DEFAULT NULL,
  `invoiceid` int(10) UNSIGNED DEFAULT NULL,
  `productkey` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8_unicode_ci,
  `itemid` int(11) UNSIGNED DEFAULT NULL,
  `itemdescription` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `quantity` decimal(13,2) DEFAULT NULL,
  `unitprice` decimal(13,2) DEFAULT NULL,
  `amount` decimal(13,2) DEFAULT NULL,
  `taxrateid` int(10) UNSIGNED DEFAULT NULL,
  `customvalue1` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `customvalue2` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=403 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `userid`, `invoiceid`, `productkey`, `notes`, `itemid`, `itemdescription`, `quantity`, `unitprice`, `amount`, `taxrateid`, `customvalue1`, `customvalue2`, `created_at`, `updated_at`, `deleted_at`) VALUES
(140, NULL, 1, NULL, NULL, 16, 'Garden Gloves - Cloth Med', '1.00', '2600.00', '2600.00', NULL, NULL, NULL, '2020-07-12 19:19:20', '2020-07-12 19:19:20', NULL),
(141, NULL, 12, NULL, NULL, 10, 'Redwood 12-room Bird Ho', '1.00', '1500.00', '1500.00', NULL, NULL, NULL, '2020-07-12 19:19:28', '2020-07-12 19:19:28', NULL),
(142, NULL, 15, NULL, NULL, 10, 'Redwood 12-room Bird Ho', '1.00', '1500.00', '1500.00', NULL, NULL, NULL, '2020-07-12 19:19:40', '2020-07-12 19:19:40', NULL),
(143, NULL, 4, NULL, NULL, 19, 'Bird House-white12-room Unit', '1.00', '235.99', '235.99', NULL, NULL, NULL, '2020-07-12 19:19:54', '2020-07-12 19:19:54', NULL),
(144, NULL, 4, NULL, NULL, 20, 'Bird Bath - Stone Gothic', '1.00', '850.99', '850.99', NULL, NULL, NULL, '2020-07-12 19:19:54', '2020-07-12 19:19:54', NULL),
(151, NULL, 6, NULL, NULL, 10, 'Redwood 12-room Bird Ho', '1.00', '1500.00', '1500.00', NULL, NULL, NULL, '2020-07-12 19:20:18', '2020-07-12 19:20:18', NULL),
(152, NULL, 2, NULL, NULL, 9, 'Bird Bath - Stone Gothic', '12.00', '3600.00', '43200.00', NULL, NULL, NULL, '2020-07-12 19:20:28', '2020-07-12 19:20:28', NULL),
(153, NULL, 2, NULL, NULL, 24, 'Landscaping Service - Weekly', '19.00', '2500.00', '47500.00', NULL, NULL, NULL, '2020-07-12 19:20:28', '2020-07-12 19:20:28', NULL),
(154, NULL, 2, NULL, NULL, 4, 'Bird Feeder-plastic Hanging', '100.00', '195.99', '19599.00', NULL, NULL, NULL, '2020-07-12 19:20:28', '2020-07-12 19:20:28', NULL),
(157, NULL, 8, NULL, NULL, 18, 'Taxplus Extended Level 1', '1.00', '5220.00', '5220.00', NULL, NULL, NULL, '2020-07-12 19:21:03', '2020-07-12 19:21:03', NULL),
(179, NULL, 14, NULL, NULL, 26, 'Bird House-white12-room Unit', '100.00', '235.99', '23599.00', NULL, NULL, NULL, '2020-07-12 19:40:03', '2020-07-12 19:40:03', NULL),
(187, NULL, 11, NULL, NULL, 10, 'Redwood 12-room Bird Ho', '1.00', '1500.00', '1500.00', NULL, NULL, NULL, '2020-07-12 19:43:36', '2020-07-12 19:43:36', NULL),
(188, NULL, 9, NULL, NULL, 1, 'Bird House-white12-room Unit', '100.00', '235.99', '23599.00', NULL, NULL, NULL, '2020-07-12 19:43:58', '2020-07-12 19:43:58', NULL),
(191, NULL, 3, NULL, NULL, 24, 'Landscaping Service - Weekly', '1.00', '2500.00', '2500.00', NULL, NULL, NULL, '2020-07-12 19:51:51', '2020-07-12 19:51:51', NULL),
(192, NULL, 7, NULL, NULL, 1, 'Bird House-white12-room Unit', '1.00', '235.99', '235.99', NULL, NULL, NULL, '2020-07-12 19:51:59', '2020-07-12 19:51:59', NULL),
(193, NULL, 13, NULL, NULL, 26, 'Bird House-white12-room Unit', '100.00', '235.99', '23599.00', NULL, NULL, NULL, '2020-07-12 19:52:09', '2020-07-12 19:52:09', NULL),
(194, NULL, 13, NULL, NULL, 20, 'Bird Bath - Stone Gothic', '100.00', '850.99', '85099.00', NULL, NULL, NULL, '2020-07-12 19:52:09', '2020-07-12 19:52:09', NULL),
(195, NULL, 10, NULL, NULL, 18, 'Taxplus Extended Level 1', '1.00', '5220.00', '5220.00', NULL, NULL, NULL, '2020-07-12 19:52:19', '2020-07-12 19:52:19', NULL),
(196, NULL, 10, NULL, NULL, 10, 'Redwood 12-room Bird Ho', '1.00', '1500.00', '1500.00', NULL, NULL, NULL, '2020-07-12 19:52:19', '2020-07-12 19:52:19', NULL),
(197, NULL, 10, NULL, NULL, 9, 'Bird Bath - Stone Gothic', '1.00', '3600.00', '3600.00', NULL, NULL, NULL, '2020-07-12 19:52:19', '2020-07-12 19:52:19', NULL),
(198, NULL, 10, NULL, NULL, 26, 'Bird House-white12-room Unit', '10.00', '235.99', '2359.90', NULL, NULL, NULL, '2020-07-12 19:52:19', '2020-07-12 19:52:19', NULL),
(199, NULL, 10, NULL, NULL, 20, 'Bird Bath - Stone Gothic', '5.00', '850.99', '4254.95', NULL, NULL, NULL, '2020-07-12 19:52:19', '2020-07-12 19:52:19', NULL),
(200, NULL, 10, NULL, NULL, 22, 'Bird Feeder-plastic Hanging', '15.00', '125.99', '1889.85', NULL, NULL, NULL, '2020-07-12 19:52:19', '2020-07-12 19:52:19', NULL),
(206, NULL, 18, NULL, NULL, 26, 'Bird House-white12-room Unit', '1.00', '235.99', '235.99', NULL, NULL, NULL, '2020-07-12 20:06:48', '2020-07-12 20:06:48', NULL),
(207, NULL, 18, NULL, NULL, 6, 'Landscaping Service - Weekly', '12.00', '2500.00', '30000.00', NULL, NULL, NULL, '2020-07-12 20:06:48', '2020-07-12 20:06:48', NULL),
(221, NULL, 17, NULL, NULL, 18, 'Taxplus Extended Level 1  - Special Offer', '1.00', '5220.00', '5220.00', NULL, NULL, NULL, '2020-07-12 20:13:32', '2020-07-12 20:13:32', NULL),
(222, NULL, 17, NULL, NULL, 24, 'Landscaping Service - Weekly - Corporate Level', '1.00', '2500.00', '2500.00', NULL, NULL, NULL, '2020-07-12 20:13:32', '2020-07-12 20:13:32', NULL),
(223, NULL, 17, NULL, NULL, 26, 'Bird House-white12-room Unit', '100.00', '235.99', '23599.00', NULL, NULL, NULL, '2020-07-12 20:13:32', '2020-07-12 20:13:32', NULL),
(268, NULL, 16, NULL, NULL, 28, 'Afro Basic Level 2 - Annually', '1.00', '1695.65', '1695.65', NULL, NULL, NULL, '2020-07-13 10:27:34', '2020-07-13 10:27:34', NULL),
(282, NULL, 19, NULL, NULL, 18, 'Taxplus Extended Level 1', '1.00', '5220.00', '5220.00', NULL, NULL, NULL, '2020-07-13 20:51:45', '2020-07-13 20:51:45', NULL),
(283, NULL, 19, NULL, NULL, 10, 'Redwood 12-room Bird Ho', '1.00', '1500.00', '1500.00', NULL, NULL, NULL, '2020-07-13 20:51:45', '2020-07-13 20:51:45', NULL),
(284, NULL, 19, NULL, NULL, 28, 'Afro Basic Level 2', '1.00', '1695.65', '1695.65', NULL, NULL, NULL, '2020-07-13 20:51:45', '2020-07-13 20:51:45', NULL),
(306, NULL, 20, NULL, NULL, 28, 'Afro Basic Level 2', '1.00', '1695.65', '1695.65', NULL, NULL, NULL, '2020-07-13 22:52:00', '2020-07-13 22:52:00', NULL),
(310, NULL, 24, NULL, NULL, 20, 'Bird Bath - Stone Gothic', '10.00', '850.99', '8509.90', NULL, NULL, NULL, '2020-07-13 22:52:38', '2020-07-13 22:52:38', NULL),
(314, NULL, 21, NULL, NULL, 24, 'Landscaping Service - Weekly', '1.00', '2500.00', '2500.00', NULL, NULL, NULL, '2020-07-13 22:52:55', '2020-07-13 22:52:55', NULL),
(315, NULL, 23, NULL, NULL, 19, 'Bird House-white12-room Unit', '12.00', '235.99', '2831.88', NULL, NULL, NULL, '2020-07-13 22:53:04', '2020-07-13 22:53:04', NULL),
(316, NULL, 22, NULL, NULL, 16, 'Garden Gloves - Cloth Med', '1.00', '2600.00', '2600.00', NULL, NULL, NULL, '2020-07-13 22:53:18', '2020-07-13 22:53:18', NULL),
(362, NULL, 26, NULL, NULL, 26, 'Bird House-white12-room Unit', '12.00', '235.99', '2831.88', NULL, NULL, NULL, '2020-07-14 06:30:57', '2020-07-14 06:30:57', NULL),
(363, NULL, 26, NULL, NULL, 19, 'Bird House-white12-room Unit', '12.00', '235.99', '2831.88', NULL, NULL, NULL, '2020-07-14 06:30:57', '2020-07-14 06:30:57', NULL),
(364, NULL, 26, NULL, NULL, 16, 'Garden Gloves - Cloth Med', '1.00', '2600.00', '2600.00', NULL, NULL, NULL, '2020-07-14 06:30:57', '2020-07-14 06:30:57', NULL),
(365, NULL, 25, NULL, NULL, 28, 'Afro Basic Level 2', '1.00', '1695.65', '1695.65', NULL, NULL, NULL, '2020-07-15 09:22:06', '2020-07-15 09:22:06', NULL),
(366, NULL, 25, NULL, NULL, 6, 'Landscaping Service - Weekly', '1.00', '2500.00', '2500.00', NULL, NULL, NULL, '2020-07-15 09:22:06', '2020-07-15 09:22:06', NULL),
(367, NULL, 25, NULL, NULL, 2, 'Bird Bath - Stone Gothic', '1.00', '850.99', '850.99', NULL, NULL, NULL, '2020-07-15 09:22:06', '2020-07-15 09:22:06', NULL),
(368, NULL, 27, NULL, NULL, 24, 'Landscaping Service - Weekly', '2.00', '2500.00', '5000.00', NULL, NULL, NULL, '2020-07-15 10:33:29', '2020-07-15 10:33:29', NULL),
(369, NULL, 27, NULL, NULL, 10, 'Redwood 12-room Bird Ho', '6.00', '1500.00', '9000.00', NULL, NULL, NULL, '2020-07-15 10:33:29', '2020-07-15 10:33:29', NULL),
(370, NULL, 27, NULL, NULL, 8, 'Bird Feeder-plastic Hanging', '6.00', '300.00', '1800.00', NULL, NULL, NULL, '2020-07-15 10:33:29', '2020-07-15 10:33:29', NULL),
(371, NULL, 5, NULL, NULL, 21, 'Landscaping Service - Monthly', '40.00', '745.99', '29839.60', NULL, NULL, NULL, '2020-07-16 06:53:18', '2020-07-16 06:53:18', NULL),
(382, NULL, 29, NULL, NULL, 18, 'Taxplus Extended Level 1', '1.00', '5220.00', '5220.00', NULL, NULL, NULL, NULL, NULL, NULL),
(383, NULL, 29, NULL, NULL, 11, 'Bird House-red 12-room Unit', '1.00', '3700.00', '3700.00', NULL, NULL, NULL, NULL, NULL, NULL),
(384, NULL, 29, NULL, NULL, 20, 'Bird Bath - Stone Gothic', '1.00', '850.99', '850.99', NULL, NULL, NULL, NULL, NULL, NULL),
(385, NULL, 29, NULL, NULL, 18, 'Taxplus Extended Level 1', '1.00', '5220.00', '5220.00', NULL, NULL, NULL, NULL, NULL, NULL),
(386, NULL, 29, NULL, NULL, 17, 'Landscaping Design', '1.00', '49.99', '49.99', NULL, NULL, NULL, NULL, NULL, NULL),
(387, NULL, 30, NULL, NULL, 18, 'Taxplus Extended Level 1', '1.00', '5220.00', '5220.00', NULL, NULL, NULL, NULL, NULL, NULL),
(388, NULL, 30, NULL, NULL, 11, 'Bird House-red 12-room Unit', '1.00', '3700.00', '3700.00', NULL, NULL, NULL, NULL, NULL, NULL),
(389, NULL, 31, NULL, NULL, 26, 'Bird House-white12-room Unit', '1.00', '235.99', '235.99', NULL, NULL, NULL, NULL, NULL, NULL),
(390, NULL, 31, NULL, NULL, 11, 'Bird House-red 12-room Unit', '1.00', '3700.00', '3700.00', NULL, NULL, NULL, NULL, NULL, NULL),
(394, NULL, 32, NULL, NULL, 9, 'Bird House-pole 14 Ft.', '12.00', '49.99', '599.88', NULL, NULL, NULL, '2020-07-22 11:51:50', '2020-07-22 11:51:50', NULL),
(400, NULL, 33, NULL, NULL, 19, 'Bird House-white12-room Unit', '12.00', '235.99', '2831.88', NULL, NULL, NULL, '2020-11-03 09:27:10', '2020-11-03 09:27:10', NULL),
(401, NULL, 28, NULL, NULL, 24, 'Landscaping Service - Weekly', '4.00', '49.99', '199.96', NULL, NULL, NULL, '2020-11-03 09:27:32', '2020-11-03 09:27:32', NULL),
(402, NULL, 28, NULL, NULL, 29, 'Cultivation Service', '10.00', '29.99', '299.90', NULL, NULL, NULL, '2020-11-03 09:27:32', '2020-11-03 09:27:32', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `invoice_status`
--

DROP TABLE IF EXISTS `invoice_status`;
CREATE TABLE IF NOT EXISTS `invoice_status` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `statusname` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `invoice_status`
--

INSERT INTO `invoice_status` (`id`, `statusname`) VALUES
(1, 'Draft'),
(2, 'Sent'),
(3, 'Viewed'),
(4, 'Approved'),
(5, 'Partial'),
(6, 'Paid');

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
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `accountid`, `userid`, `categoryid`, `brandid`, `clientid`, `alternateclientid`, `countryid`, `code`, `description`, `quantity`, `price`, `isinactive`, `defaulttaxrateid`, `expiryat`, `minimumstock`, `reorderquantity`, `partnumber`, `type`, `location`, `stockingunitmeasurement`, `substitution`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, NULL, NULL, 1166, 1377, NULL, '1019', 'BIRD HOUSE-WHITE12-ROOM UNIT', 900, '235.99', 0, 1, '2020-10-23', 250, 500, '300', 'Stock item', NULL, 'Each', NULL, NULL, '2020-07-01 20:45:13', '2020-08-13 13:34:20', NULL),
(2, 1, 1, NULL, NULL, 1122, 1521, NULL, '1018', 'BIRD BATH - STONE GOTHIC', 387, '850.99', 1, 1, '2020-09-30', 360, 500, NULL, 'Service', NULL, NULL, NULL, NULL, NULL, '2020-07-07 19:24:39', NULL),
(3, 1, 1, NULL, NULL, 1166, 1521, NULL, 'LAND-17600', 'PLANTING SERVICE', 489, '19.99', 0, 2, '2020-07-27', 150, 600, NULL, 'Stock item', NULL, 'Each', NULL, NULL, '2020-07-08 21:01:42', '2020-07-15 22:57:32', NULL),
(4, 1, 1, NULL, NULL, 1122, 1576, NULL, 'AVRY-10130', 'Bird Feeder-Plastic Hanging', 356, '195.99', 0, 1, '2020-03-01', 1000, 500, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-08 19:59:52', '2020-07-16 00:05:22', NULL),
(5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'LAND-17800', 'INSTALLATION SERVICE', NULL, '19.99', 0, 2, '2020-07-27', 1000, 500, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-07 20:46:39', '2020-07-15 23:00:38', NULL),
(6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'LAND-17200', 'LANDSCAPING SERVICE - MONTHLY', NULL, '89.99', 0, 2, '2020-12-31', NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-07 21:28:23', '2020-07-15 22:54:22', NULL),
(7, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'BOOK-11010', 'BGS Gardening Handbook', NULL, '50.00', 0, 2, '2020-04-01', 10, 10, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-07 20:46:51', '2020-07-28 13:21:11', NULL),
(8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'AVRY-10120', 'BIRD FEEDER-PLASTIC HANGING', NULL, '300.00', 0, NULL, '2020-07-31', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-07 19:17:48', NULL),
(9, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'AVRY-10110', 'Bird House-Pole 14 Ft.', NULL, '49.99', 0, 2, '2020-07-31', 12, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:11:18', '2020-07-22 11:38:51', NULL),
(10, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'AMITEM-019', 'REDWOOD 12-ROOM BIRD HO', NULL, '1500.00', 0, NULL, '2020-08-31', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-07 16:10:11', NULL),
(11, NULL, NULL, NULL, NULL, 1166, NULL, NULL, 'BIRD-11010', 'BIRD HOUSE-RED 12-ROOM UNIT', NULL, '3700.00', 0, NULL, '2020-08-30', 120, 120, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-07 19:12:08', NULL),
(12, 1, 1, NULL, NULL, 1166, 1377, NULL, '1016', 'BIRD HOUSE-WHITE12-ROOM UNIT', 900, '235.99', 0, 1, '2020-10-23', 250, 500, '300', NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-07 15:59:01', NULL),
(13, 1, 1, NULL, NULL, 1122, 1521, NULL, '1021', 'BIRD BATH - STONE GOTHIC', 387, '850.99', 1, 1, '2020-08-31', 360, 500, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-07 20:47:19', '2020-07-07 21:11:26', NULL),
(14, 1, 1, NULL, NULL, 1166, 1521, NULL, 'LAND-17500', 'LAWN CARE SERVICE', 489, '39.99', 0, 2, '2020-07-27', 150, 600, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-08 20:20:53', '2020-07-15 22:57:10', NULL),
(15, 1, 1, NULL, NULL, 1122, 1576, NULL, '1023', 'BIRD FEEDER-PLASTIC HANGING', 356, '139.99', 0, 1, '2022-06-01', 1000, 500, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-08 20:02:18', '2020-07-08 20:02:45', NULL),
(16, NULL, NULL, 2, NULL, 1166, 1122, 231, 'TOOL-35101', 'GARDEN GLOVES - CLOTH MED', NULL, '2600.00', 0, 1, '2020-07-31', 1000, 500, NULL, NULL, 'Addis Ababa', 'Each', NULL, '1. Good for health\r\n2. Good for nutrition', '2020-07-07 20:55:19', '2020-07-15 10:14:11', NULL),
(17, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'LAND-17400', 'LANDSCAPING DESIGN', NULL, '49.99', 0, 2, '2020-12-31', NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-07 20:46:07', '2020-07-15 22:50:51', NULL),
(18, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'AMITEM-015', 'TAXPLUS EXTENDED LEVEL 1', NULL, '5220.00', 0, 1, '2018-02-01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-07 19:26:08', NULL),
(19, 1, 1, NULL, NULL, 1166, 1377, NULL, '1020', 'BIRD HOUSE-WHITE12-ROOM UNIT', 900, '235.99', 0, 1, '2020-10-23', 250, 500, '300', NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-07 15:52:57', NULL),
(20, 1, 1, NULL, NULL, 1122, 1521, NULL, '1017', 'BIRD BATH - STONE GOTHIC', 387, '850.99', 1, 1, '2020-09-30', 360, 500, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-07 20:43:14', '2020-07-07 20:44:18', NULL),
(21, 1, 1, NULL, NULL, 1166, 1521, NULL, 'LAND-17300', 'LANDSCAPING SERVICE - MAINTENANCE', 489, '49.99', 0, 2, '2020-07-27', 150, 600, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-07 21:57:13', '2020-07-15 22:49:57', NULL),
(22, 1, 1, NULL, NULL, 1122, 1576, NULL, '1022', 'BIRD FEEDER-PLASTIC HANGING', 356, '125.99', 0, 1, '2022-06-01', 1000, 500, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-07 15:35:40', NULL),
(23, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'BOOK-10020', 'BGS GARDENING HANDBOOK', NULL, '2500.00', 0, NULL, '2020-07-27', 1000, 500, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-07 19:09:54', NULL),
(24, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'LAND-17100', 'LANDSCAPING SERVICE - WEEKLY', NULL, '49.99', 0, 2, '2020-12-31', NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-08 09:55:26', '2020-07-15 22:48:23', NULL),
(25, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'BOOK-11000', 'BGS Floral Reference Guide', NULL, '50.00', 0, 2, '2020-07-31', 10, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:12:52', '2020-07-16 09:12:52', NULL),
(26, 1, 1, NULL, NULL, 1166, 1377, NULL, '1015', 'BIRD HOUSE-WHITE12-ROOM UNIT', 900, '235.99', 0, 1, '2020-10-23', 250, 500, '300', NULL, NULL, NULL, NULL, NULL, NULL, '2020-07-07 15:58:52', NULL),
(27, NULL, NULL, 2, NULL, NULL, NULL, 356, 'MED-11010', 'ACCETAMINOPHEN', NULL, '22.00', 0, 1, '2020-12-31', 500, 200, NULL, NULL, 'Addis Ababa', 'Packet', NULL, ': a crystalline compound C8H9NO2 that is a hydroxy derivative of acetanilide and used in chemical synthesis and in medicine to relieve pain and fever', '2020-07-07 18:18:06', '2020-07-15 10:14:15', NULL),
(28, NULL, NULL, NULL, NULL, NULL, NULL, 231, 'AFBAS2', 'Afro Basic Level 2', NULL, '1695.65', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 'Each', NULL, '.SERVICE', '2020-07-13 07:23:01', '2020-07-15 23:26:24', NULL),
(29, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'LAND-17700', 'CULTIVATION SERVICE', NULL, '29.99', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-15 19:58:25', '2020-07-15 22:59:34', NULL),
(30, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'BOOK-11020', 'BGS Landscaping Techniques', NULL, '29.95', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 06:14:06', '2020-07-16 06:14:06', NULL),
(31, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'BOOK-11030', 'BGS Vegetable Garden Primer', NULL, '12.95', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 06:14:58', '2020-07-16 06:14:58', NULL),
(32, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EQFF-13100', 'Fertilizer Pump Sprayer', NULL, '49.99', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:19:12', '2020-07-16 09:19:12', NULL),
(33, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EQFF-13110', 'Fertilizer Compression Sprayer\r\n', NULL, '39.99', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:20:52', '2020-07-16 09:20:52', NULL),
(34, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EQFF-13120', 'Hand Sprayer/Mister', NULL, '9.99', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:21:24', '2020-07-16 09:21:24', NULL),
(35, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EQFF-13130', 'Hose-End Sprayer\r\n', NULL, '12.95', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:22:39', '2020-07-16 09:22:39', NULL),
(36, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EQFF-13140', 'Soil Test Kit', NULL, '19.99', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:23:00', '2020-07-16 09:23:00', NULL),
(37, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EQLW-14100', 'Aerator-Long Spike', NULL, '39.99', 0, 2, '2020-07-16', NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:26:07', '2020-07-16 09:41:11', NULL),
(38, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EQLW-14110', 'Leaf Blower/Vac', NULL, '149.99', 0, 2, '2020-07-16', NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:26:26', '2020-07-16 09:41:26', NULL),
(39, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EQLW-14120', 'Reel Mower', NULL, '49.99', 0, 2, '2020-07-16', NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:27:03', '2020-07-16 09:41:36', NULL),
(40, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EQLW-14130', 'Rotary Mower - Walk 3HP', NULL, '179.99', 0, 2, '2020-07-16', NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:38:37', '2020-07-16 09:41:46', NULL),
(41, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EQLW-14140', 'Rotary Mower - Riding 4HP', NULL, '299.99', 0, 2, '2020-07-16', NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:39:03', '2020-07-16 09:41:55', NULL),
(42, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EQLW-14150', 'Elect. Nylon String Trimmer', NULL, '59.99', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:39:33', '2020-07-16 09:39:33', NULL),
(43, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EQLW-14160', 'Seed Spreader - Broadcast', NULL, '59.99', 0, 2, '2020-07-16', NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:40:38', '2020-07-16 09:42:05', NULL),
(44, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EQLW-14170', 'Seed Spreader - Drop', NULL, '29.99', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:46:42', '2020-07-16 09:46:42', NULL),
(45, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EQLW-14180', 'Power Tiller-Rotary Cultivator', NULL, '299.99', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:47:28', '2020-07-16 09:47:28', NULL),
(46, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EQWT-15100', 'Drip Irrigation System', NULL, '129.99', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:48:18', '2020-07-16 09:48:18', NULL),
(47, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EQWT-15110', 'Garden Hose - 50 ft', NULL, '29.99', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 'Each', NULL, NULL, '2020-07-16 09:49:23', '2020-07-16 09:49:23', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `meta_info`
--

DROP TABLE IF EXISTS `meta_info`;
CREATE TABLE IF NOT EXISTS `meta_info` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `resource_id` int(11) UNSIGNED NOT NULL,
  `class` varchar(255) NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `resource_id` (`resource_id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `meta_info`
--

INSERT INTO `meta_info` (`id`, `resource_id`, `class`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 5, 'App\\Modules\\Pages\\Entities\\Page', 'published', 'true', '2024-09-25 17:52:21', '2024-09-25 17:52:21'),
(2, 5, 'App\\Modules\\Pages\\Entities\\Page', 'published', 'false', '2024-09-25 17:52:21', '2024-09-27 12:39:21'),
(3, 5, 'App\\Modules\\Pages\\Entities\\Page', 'author_name', 'Biniam Debessay', '2024-09-25 17:52:21', '2024-09-27 12:39:21'),
(4, 5, 'App\\Modules\\Pages\\Entities\\Page', 'show_author', 'false', '2024-09-25 17:52:21', '2024-09-27 12:39:21'),
(5, 5, 'App\\Modules\\Pages\\Entities\\Page', 'fb', 'https://www.facebook.com/zuck', '2024-09-25 17:52:21', '2024-09-27 12:39:21'),
(6, 5, 'App\\Modules\\Pages\\Entities\\Page', 'email', 'biniamdebessay@gmail.com', '2024-09-25 17:52:21', '2024-09-27 12:39:21'),
(7, 1, 'App\\Modules\\Pages\\Entities\\Page', 'published', 'false', '2024-09-26 16:06:05', '2024-09-26 16:06:05'),
(8, 1, 'App\\Modules\\Pages\\Entities\\Page', 'published', 'false', '2024-09-26 16:06:05', '2024-09-27 13:33:27'),
(9, 1, 'App\\Modules\\Pages\\Entities\\Page', 'author_name', 'Biniam Debessay', '2024-09-26 16:06:05', '2024-09-27 13:33:27'),
(10, 1, 'App\\Modules\\Pages\\Entities\\Page', 'show_author', 'false', '2024-09-26 16:06:05', '2024-09-27 13:33:27'),
(11, 1, 'App\\Modules\\Pages\\Entities\\Page', 'fb', 'https://fa.com/fab', '2024-09-26 16:06:05', '2024-09-27 13:33:27'),
(12, 1, 'App\\Modules\\Pages\\Entities\\Page', 'email', 'biniamdebessay@yahoo.com', '2024-09-26 16:06:05', '2024-09-27 13:33:27'),
(13, 1, 'App\\Modules\\Departments\\Entities\\Department', 'active', 'false', '2024-09-27 12:52:46', '2024-09-27 13:45:50'),
(14, 2, 'App\\Modules\\Departments\\Entities\\Department', 'active', 'false', '2024-09-27 13:31:47', '2024-09-27 13:31:47'),
(15, 3, 'App\\Modules\\Departments\\Entities\\Department', 'active', 'false', '2024-09-27 13:32:19', '2024-09-27 13:34:12'),
(16, 4, 'App\\Modules\\Departments\\Entities\\Department', 'active', 'false', '2024-09-27 13:41:27', '2024-09-27 13:41:53'),
(17, 6, 'App\\Modules\\Pages\\Entities\\Page', 'published', 'false', '2024-10-12 10:46:50', '2024-10-12 10:46:50'),
(18, 6, 'App\\Modules\\Pages\\Entities\\Page', 'published', 'false', '2024-10-12 10:46:50', '2024-10-12 10:48:18'),
(19, 6, 'App\\Modules\\Pages\\Entities\\Page', 'author_name', 'BBC', '2024-10-12 10:46:50', '2024-10-12 10:48:18'),
(20, 6, 'App\\Modules\\Pages\\Entities\\Page', 'show_author', 'false', '2024-10-12 10:46:50', '2024-10-12 10:48:18'),
(21, 6, 'App\\Modules\\Pages\\Entities\\Page', 'fb', 'https://www.facebook.com/bbcnews/', '2024-10-12 10:46:50', '2024-10-12 10:48:18'),
(22, 6, 'App\\Modules\\Pages\\Entities\\Page', 'email', 'info@bbc.com', '2024-10-12 10:46:50', '2024-10-12 10:48:18');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2020-12-28-223112', 'CodeIgniter\\Shield\\Database\\Migrations\\CreateAuthTables', 'default', 'CodeIgniter\\Shield', 1727189262, 1),
(2, '2021-07-04-041948', 'CodeIgniter\\Settings\\Database\\Migrations\\CreateSettingsTable', 'default', 'CodeIgniter\\Settings', 1727189262, 1),
(3, '2021-09-04-044800', 'App\\Database\\Migrations\\AdditionalUserFields', 'default', 'Bonfire\\{Users}', 1727189263, 1),
(4, '2021-10-05-040656', 'App\\Database\\Migrations\\CreateMetaTable', 'default', 'Bonfire\\{Users}', 1727189263, 1),
(5, '2021-11-14-143905', 'CodeIgniter\\Settings\\Database\\Migrations\\AddContextColumn', 'default', 'CodeIgniter\\Settings', 1727189263, 1),
(6, '2023-04-30-101748', 'App\\Modules\\Pages\\Database\\Migrations\\CreatePagesTable', 'default', 'App\\Modules\\{Pages}', 1727282365, 2);

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
CREATE TABLE IF NOT EXISTS `pages` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text,
  `excerpt` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `category` varchar(20) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `content`, `excerpt`, `slug`, `category`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Ethio telecom (cwr-ambo) invites all interested eligible bidders by this national competitive bid (ncb) for the procurement of 4wd extended pick up and standard double pick up rental service', '<p class=\"MsoNormal\" align=\"right\">Floating date: As of Sep 05, 2024</p>\r\n<p class=\"MsoNormal\" align=\"right\">Closing date Sep 20, 2024, 12:00 AM, 12: 00 A.M (6:00 local time)</p>\r\n<p class=\"MsoNormal\" align=\"right\">Opening date: Sep 20, 2024, 2:00 P.M, 2: 00P.M (8:00 local time)</p>\r\n<p class=\"MsoNormal\"><strong>Ethio Telecom</strong> (CWR-Ambo) invites all interested eligible Bidders by this National Competitive Bid (NCB) for the procurement of 4WD Extended Pick up and standard Double pick up Rental Service with (RFQ NO 4269734)</p>\r\n<p class=\"MsoNormal\">Interested eligible bidders may obtain further information from Ethio telecom website and inspect the bidding document upon payment of a non-refundable fee of Birr 200.00 birr (Two hundred birr only) in person from Ambo CWR Regional Office, 3rd floor, room No. 306 during Office hours (Monday to Friday).</p>\r\n<p class=\"MsoNormal\">Sealed bids marked as: “of 4WD Extended Pick up and Standard Double pick up Rental Service with (RFQ NO 4269734) and be addressed to: Ethio Telecom CWR Regional Office, Ambo Sourcing and Supply Section 3rd floor Room No.306.</p>\r\n<p class=\"MsoNormal\">* Bid proposal will be closed on Sep 20, 2024, 12:00 AM, 12:00A.M (6:00 local time)</p>\r\n<p class=\"MsoNormal\">* Bids presented by any bidder after the closing date shall not be accepted. Bids received in time and fulfilling the other formalities shall be opened in the presence of interested bidders or their legal representatives on Sep 20, 2024,2:00 P.M, 2:00P.M (8:00 local time) at Ambo, CWR Regional Office 4th floor room number 405.</p>\r\n<p class=\"MsoNormal\">Ethio telecom reserves the right to reject any time all or parts of this bid.</p>\r\n<p class=\"MsoNormal\">1. Bidders are seriously advised to read and comply with the instructions provided in this bidding document.</p>\r\n<p class=\"MsoNormal\">2. Partial bid is not allowed among the projects.</p>\r\n<p class=\"MsoNormal\">3. Types of Cars</p>\r\n<p class=\"MsoNormal\">* 4WD Extended pic up</p>\r\n<p class=\"MsoNormal\">* 4WD Standard Double pick up</p>\r\n<p class=\"MsoNormal\">Eligibility requirements</p>\r\n<p class=\"MsoNormal\">Interested all local bidders are expected to fulfill the Eligibility Requirements stated here below.</p>\r\n<p class=\"MsoNormal\">1. Bid security as required (50,000ETB)</p>\r\n<p class=\"MsoNormal\">2. Bidders should have/present a valid and renewed trade license for the year</p>\r\n<p class=\"MsoNormal\">3. Bidders should produce tax clearance certificate;</p>\r\n<p class=\"MsoNormal\">4. VAT registration Certificate</p>\r\n<p class=\"MsoNormal\">5. Presentation of Commercial and technical offers</p>\r\n<p class=\"MsoNormal\">6. Letter of Authorization to sign the bid offers</p>\r\n<p class=\"MsoNormal\">a) Anti-bribery pledge form</p>\r\n<p class=\"MsoNormal\">b) Compliance statement</p>\r\n<p class=\"MsoNormal\">7. All bids must be accompanied by a bid security which stated in the bidder’s guide/bidding document</p>\r\n<p class=\"MsoNormal\">7.1 The bid bond shall be furnished in one of the following forms only: -</p>\r\n<p class=\"MsoNormal\">CPO Amount: 50,000 ETB</p>\r\n<p class=\"MsoNormal\">a. CPO issued by a recognized domestic bank or</p>\r\n<p class=\"MsoNormal\">b. Unconditional Bank Guarantee issued by reputable domestic bank</p>\r\n<p class=\"MsoNormal\">7.2 The Bank that issues the bond as per 2.1 (b) here above shall unequivocally guarantee to pay the purchaser immediately upon the first written demand of payment. The Purchaser’s written demand of payment shall not be subject to any condition whatsoever.</p>\r\n<p class=\"MsoNormal\">The bond-issuing bank shall clearly incorporate the content stated under Clause 2.2</p>', 'Floating date: As of Sep 05, 2024\nClosing date Sep 20, 2024, 12:00 AM, 12: 00 A.M (6:00 local time)...', 'first-page', 'News', '2024-09-25 06:36:15', '2024-10-05 10:01:33', NULL),
(5, 'Dashen bank invites eligible bidder for the procurement of supply, installation, testing and commissioning of 125 kva ups', '<p class=\"MsoNormal\" align=\"center\">CALL FOR NATIONAL TENDER</p>\r\n<p class=\"MsoNormal\" align=\"center\">Open Tender NO.DBOTO0824/25</p>\r\n<p class=\"MsoNormal\">1. Dashen Bank invites all eligible and interested bidders for procurement of the under listed items.</p>\r\n<table class=\"MsoNormalTable\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">\r\n<tbody>\r\n<tr>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">S.N</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">Description</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">UM</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">Qty</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">Bid Bond Amount in ETB</p>\r\n</td>\r\n</tr>\r\n<tr>\r\n<td valign=\"top\"> </td>\r\n<td colspan=\"4\" valign=\"top\">\r\n<p class=\"MsoNormal\">LOT-V</p>\r\n</td>\r\n</tr>\r\n<tr>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">1</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">Supply, Installation, Testing and Commissioning of 125 KVA UPS</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">SET</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">1</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">400,000.00</p>\r\n</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n<p class=\"MsoNormal\">2. Interested and eligible bidders are invited to purchase and download of the bidding document via https://bids. extratenders.net/bids-shop/dashen-bank-sc/ and via https:// dashen.afrotender.com/ or afrotender.com to access the bidding document by having paid Non-refundable fee ETB 500.00 (Birr Five Hundred only) for each LOT starting from September 23, 2024.</p>\r\n<p class=\"MsoNormal\">3. Copy of renewed Trade License, VAT Registration Certificate and TIN Certificate are required while submitting the bid document.</p>\r\n<p class=\"MsoNormal\">4. Bidders shall be presented as a bid security in the form of unconditional &amp; irrevocable Bank Guarantee or cashier\'s payment order (CPO) or) at least valid for 120 days upon submission of offer. At the same time, the bid validity shall be 90 days.</p>\r\n<p class=\"MsoNormal\">5. Bidders must submit the TECHNICAL and the FINANCIAL OFFER in separate envelopes in duplicate copies labeled as original and copy accompanied by a bid security in an acceptable form as stated in the bidding document.</p>\r\n<p class=\"MsoNormal\">6. The sealed bid document shall be placed in the box prepared for this purpose on October 7, 2024, up to 5:00 PM and at the place mentioned under No. 7 below.</p>\r\n<p class=\"MsoNormal\">7. Bid opening shall be conducted in the presence of the bidder\'s or their legal representative at Dashen Bank Head quarter building, 7th floor, Supply Chain Management Department, meeting hall on October 08, 2024 @ 2:00 PM afternoon.</p>\r\n<p class=\"MsoNormal\">8. Failure to comply with any of the conditions stated above from No. 2 to 6 shall result in automatic rejection.</p>\r\n<p class=\"MsoNormal\">9. The Bank reserves the right to accept or reject the bid either partially or fully.</p>\r\n<p class=\"MsoNormal\">10. For any information you may contact with</p>\r\n<p class=\"MsoNormal\" align=\"center\">Tel no. 011 5-18-03-56 extension 3156/0041/4171 or 4107</p>\r\n<p class=\"MsoNormal\" align=\"center\">E-mail:-masho.negash@dashenbanksc.com or</p>\r\n<p class=\"MsoNormal\" align=\"center\">meseret.lemma@dashenbanksc.com</p>\r\n<p class=\"MsoNormal\" align=\"center\">Dashen Bank S.C</p>\r\n<p class=\"MsoNormal\" align=\"center\">Supply Chain Management Department, 7th Floor</p>\r\n<p class=\"MsoNormal\" align=\"center\">Sudan Street, In front of National Bank Ethiopia</p>\r\n<p class=\"MsoNormal\" align=\"center\">P.O.BOX; 12752</p>\r\n<p class=\"MsoNormal\" align=\"center\">Addis Ababa, Ethiopia</p>\r\n<p class=\"MsoNormal\" align=\"center\">Dashen Bank Always One Step ahead!</p>', 'CALL FOR NATIONAL TENDER\nOpen Tender NO.DBOTO0824/25\n1. Dashen Bank invites all eligible and inter...', 'dashen-bank-invites-eligible-bidder-for-the-procurement-of-supply-installation-testing-and-commissioning-of-125-kva-ups', 'News', '2024-09-25 17:52:21', '2024-10-05 10:01:04', '2024-10-05 10:01:04'),
(6, 'ሙዝ በዳቦ እየበሉ \'ፒኤችዲ\' የሚማሩ የዩኒቨርስቲ መምህራን ሰቆቃ', '<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">“…አስተማሪን? በጫማው ትለየዋለሁ እኮ። አንድን ጫማ ለብዙ ዓመታት ነው የምንጫማው። ብዙ ሲረገጥ የአቀማመጥ ሚዛኑን ያጣል።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">“እኛ ግቢ ብትመጣ ትደነግጣለህ። የብዙ መመህር ጫማ ተንሻፎ ነው ያለው። ድምጽ አውጥቶ ‘ጣሉኝ!’ ነው እያለ ያለው። እንዴት ትጥለዋለህ? ግማሽ ደመወዝህ ደህና ጫማ እንደማይገዛ እያወቅክ?</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">“ታች ግቢ ለምሳሌ ኮመን ኮርስ የምንሰጣቸው የኢንጂነሪንግ ተማሪዎች አሉ። 5 ዓመት ገደማ ዩኒቨርስቲ ይቆያሉ። እና ሸፋፋዋን ጫማህን ያውቋታል። ጃኬትህን ያውቋታል። ገደድ- ሸፈፍ እያልክ ስትመጣ ከርቀት ይለዩሃል። በጫማህ ባይለዩህ፣ በጃኬትህ ይለዩሃል። ደግሞ ይቀልዱብሃል። ባይቀልዱብህም እንደሚቀልዱብህ ታስባለህ። በአጠገባቸው ስታልፍ ትሸማቀቃለህ። ይህ ነገር ስሜትህን ይጎዳዋል።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">“አስበው! አንድ የኢንጂነሪንግ ተማሪ ዩኒቨርስቲ ገብቶ በኬሚካልም ይሁን በመካኒካል ኢንዱስትሪ እስኪመረቅ ድረስ አንተ መምህሩ ጫማ መቀየር አለመቻልህ...አያምም?</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">“በአጭሩ ቅድም ‘ኑሯችን ጫማችንን ነው የሚመስለው’ ያልኩህ ለዚያ ነው።”</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<h2 id=\"አንዳንድ-የሰቆቃ-እና-የሰቀቀን-ታሪኮች\" class=\"bbc-100tlxn eglt09e0\" tabindex=\"-1\">አንዳንድ የሰቆቃ እና የሰቀቀን ታሪኮች</h2>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">ይህ ጥናታዊ ዘገባ የዩኒቨርስቲ መምህራን ላይ ያጠነጥናል፤ ከእነርሱም ውስጥ ፒኤችዲ የሚማሩት ላይ ያተኩራል።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">መምህራኑ የበለጠ በተማሩ ቁጥር የበለጠ እየተራቡ እንደሆነ ያወሳሉ።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">ሦስተኛ ዲግሪያቸውን በተለይ በአዲስ አበባ ዩኒቨርስቲ እንዲሠሩ ከተለያዩ የአገሪቱ ዩኒቨርስቲዎች የተመደቡ መምህራን ለቅሷቸው የእናቱን ሞት ያረዱት ሰው ያህል ነው።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">“በተመጣጠነ ምግብ እጦት የተነሳ እየቀነጨርን ነው” ብለው ያማርራሉ።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">ቢቢሲ በርከት ያሉ የፒኤችዲ ተማሪዎችን ለወራት ቃለ መጠይቅ ሲያደርግ ቆይቷል።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">ከጉዳዩ ስፋት የተነሳ የብዙዎቹ ኑሮ በአምስት መምህራን ታሪክ ውስጥ ጨምቆ ማስቀመጡ የተሻለ መንገድ ሆኖ አግኝቶታል።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">‘ዕጩ ዶክተሮቹ’ የሰቆቃ ሕይወታቸው በቤተሰባቸው ላይ ሊያሳድር የሚችለውን ሐፍረት ለማስቀረት፣ በተማሪዎቻቸውም ላይ አሉታዊ ስሜት ለማስወገድ ማንነታቸው በፊደል ተወክሏል።</p>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<h2 id=\"ቀንም-ማታም-ቀጭን-ሽሮ-ነው-የምበላው\" class=\"bbc-100tlxn eglt09e0\" tabindex=\"-1\">“ቀንም ማታም ቀጭን ሽሮ ነው የምበላው”</h2>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">“ልጆቼንና ባለቤቴን ገጠር ትቻቸው ነው የመጣሁት።አዲስ አበባ ባመጣቸው የት ያድራሉ? ምንስ ይበላሉ?</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">እኔ ራሴ የማድረው ዶርም ውስጥ ለአራት ተዳብዬ ነው። በስተርጅና እንዲህ እኖራለሁ አላልኩም ነበር። ለዚህ 1500 ብር እከፍላለሁ።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">ሦስት ልጆች አሉኝ። በየወሩ ለቤተሰብ 7ሺህ እልክላቸዋለሁ። እጄ ላይ ስንት ቀረ? 1ሺህ ቀረችኝ። አንድ ሰው በ1ሺህ ብር አንድ ወር እንዴት ነፍሱን ያቆያል?</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">ሌላም ወጪ አለብኝ። የልጆች የትምህርት ቤት ክፍያ። 2ሺህ ብር ነው። ከየት አምጥቼ ልክፈል?</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">ከዚያም ከዚህም ተበዳድሬ እከፍላለሁ።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">የሚያቃዠኝ ልጆቼ ቢታመሙስ የሚለው ነው። እንቅልፌን አጣለሁ። እግዜር ረድቶን እስከዛሬ አልታመሙም።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">በቃ በየወሩ ጸሎቴ ልጆቼ እንዳይታመሙ ብቻ ነው። ምን ይውጠኛል? በምኔ አሳክማቸዋለሁ?</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">አንዳንዴ ችግር ሲጠናብኝ ወንድሜ አለ፤ በወር በወር እንዲደጉመኝ እለምነዋለሁ። አይጨክንብኝም። በወር 4ሺህ ብር አካባቢ ይቆርጥልኛል።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">እሱ ባይኖር ምን ይውጠኛል? ይህን ሁሉ ዓመት ተምሬ ራሴን አለመቻሌ ግን የእግር እሳት ይሆንብኛል።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">ስለ ልጆቼ ልንገርህ?</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">የአስተማሪ ልጅ መዝናናት አያውቅም። ልብስ አይቀይርም። ልጆቼ ልብሳቸው ሰውነታቸው ላይ ያልቃል። ባደጉ ቁጥር እደነግጣለሁ። ሱሪው ያጥራቸዋላ። ልብስ መግዛት ሊኖርብኝ ነው። አባት ልጁ ሲያድግ መደንገጥ አለበት? እኔ ግን እደነግጣለሁ። ምንም ማድረግ አልችልም። ከየት አምጥቼ ነው ልብስ የምገዛላቸው?</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">አስተማሪ ነኝ። ሙስና አልሠራ። እዚህ አገር ሙስና ካልሠራህ መኖር ትችላለህ እንዴ? ተወኝ በናትህ።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">ፒኤችዲ በአብዛኛው 4 ዓመት ነው የሚወስደው። በ6 ዓመት ያልጨረሱ አሉ። አእምሯቸው የተነካ አሉ። ‘ያበዱ’ መአት ልጆች አውቃለሁ። እንዴት ትማራለህ በዚህ ጭንቅ? ከአራት ኪሎ - 6ኪሎ ዞር ዞር በል። ብቻውን የሚያወራ ሰው አታጣም። የፒኤችዲ ተማሪ ነው።”</p>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<h2 id=\"ጓደኞቼን-ካየሁ-መንገድ-እቀይራለሁ\" class=\"bbc-100tlxn eglt09e0\" tabindex=\"-1\">“ጓደኞቼን ካየሁ መንገድ እቀይራለሁ”</h2>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">“ስለ ጓደኞቼ ልንገርህ?</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">ድሮ አብረውኝ የተማሩ ጓደኞቼ ብዙዎቹ ባንክ ይሠራሉ። አንዳንዶቹ ደግሞ መንግሥታዊ ያልሆኑ ድርጅቶች ውስጥ ናቸው። ይናፍቁኛል - እናፍቃቸዋለሁ። ግን በፍጹም አላገኛቸውም። ከርቀት ካየኋቸው ራሱ መንገድ እቀይራለሁ። ለምን በለኛ?</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">ልጋብዝህ ሲሉኝ ይሰማኛል። ግብዣውን ብፈልገውም ወደ ኋላ መቅረቴ ያንገበግበኛል።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">አሁን አንድ ጓደኛዬ አለ። የውጭ ድርጅት ውስጥ ነው የሚሠራው። 2500 ዶላር ገደማ ያገኛል። ኑሮው ያስቀናኛል።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">ከአንዳንዶቹ ጋር መንገድ ካገናኘን፣ ‘ተው እንጂ! አትራቀን፤ እናግዝሃለን’ ይሉኛል። እሸማቀቃለሁ። ‘ምነው አሞህ ነበር እንዴ?’ ይሉኛል። ‘ራስህንማ እንደዚህ አትጣል’ ይሉኛል።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">ብዙ ሰው ጀዝቦ ቀርቷል እኮ። እኔ እግዜር ረድቶኝ እጅ አልሰጥ ብዬ እንጂ ብዙ ልጆች እኮ አእምሯቸው ተነክቶ መንገድ ወድቀዋል። ቀልዴን መሰለህ?</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">ይሄ ይገርምሃል እንዴ? ፍቺ የፈጸሙ አሉ። ትዳራቸው የፈረሰ አውቃለሁ፤ በጭንቅ። ሱስ ውስጥ የወደቁ አሉ።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">ያበደ አስተማሪ 2 እና 3 በየዩኒቨርሰቲው አታጣም። ቀልዴን መሰለህ?</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">እኔ ራሴ አንዳንዴ እያበድኩ ይመስለኛል። ቤተሰቤ ይደውላሉ። ባለቤቴ በጣም ስትቸገር ትደውላለች።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">‘እስከመቼ ነው በዚህ ድህነት የምታኖረን? ለምንድን ነው ትምህርቱን ትተህ ሥራ የማትፈልግ?’ ትለኛለች።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">እኔም ነገሩን አስቤበት ነበር። ነገር ግን በማስተማር ላይ ነው ዕድሜዬን የፈጀሁት። እንዴት ነው አሁን ድንገት ልምድ ሳይኖረኝ ኤንጂኦ እና ባንክ የሚቀጥረኝ?</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">ማን አስተማሪን ይቀጥራል ደግሞ? የመረጥነው መንገድ በጣም ጎዳን - ወንድሜ። ከዜሮ መነሳት ይከብዳል።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">እንደነገርኩህ ጓደኞቼ አሉ። በጥሩ ጊዜ ኤንጂኦ የገቡ። በትምህርት ብዙም ያልገፉ። ጂፕላስ- 2 ቤት የገነቡ። እኔ በዚህ ዕድሜዬ ፒኤችዲ እየሠራሁ ዶርም ውስጥ ከ4 ሰው ጋር ተዳብዬ እኖራለሁ።</p>\r\n</div>\r\n<div class=\"bbc-19j92fr ebmt73l0\" dir=\"ltr\">\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">እንዴት አይሰማኝም ታዲያ?”<br><br><br><br>link:</p>\r\n<p class=\"bbc-1f7v08l e17g058b0\" dir=\"ltr\">https://www.bbc.com/amharic/articles/cpv2k0d714ro?at_bbc_team=editorial</p>\r\n</div>\r\n</div>\r\n</div>', '\r\n“…አስተማሪን? በጫማው ትለየዋለሁ እኮ። አንድን ጫማ ለብዙ ዓመታት ነው የምንጫማው። ብዙ ሲረገጥ የአቀማመጥ ሚዛኑን ያጣል።\r\n\r\n\r\n“እኛ ግቢ ብትመጣ ትደ...', 'ሙዝ-በዳቦ-እየበሉ-ፒኤችዲ-የሚማሩ-የዩኒቨርስቲ-መምህራን-ሰቆቃ', 'News', '2024-10-12 10:46:50', '2024-10-12 10:47:41', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

DROP TABLE IF EXISTS `payment_methods`;
CREATE TABLE IF NOT EXISTS `payment_methods` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `description` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `Description` (`description`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Cash', '2018-02-11 16:47:57', '2018-02-11 16:47:57', NULL),
(2, 'Check', '2018-02-11 16:47:57', '2018-02-11 16:47:57', NULL),
(3, 'AMEX', '2018-02-11 16:48:59', '2018-02-11 16:48:59', NULL),
(4, 'Mastercard', '2018-02-11 16:48:59', '2018-02-11 16:48:59', NULL),
(5, 'VISA', '2018-02-11 16:48:59', '2018-02-11 16:49:31', NULL),
(6, 'Discover', '2018-02-11 16:48:59', '2018-02-11 16:49:31', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `payment_status`
--

DROP TABLE IF EXISTS `payment_status`;
CREATE TABLE IF NOT EXISTS `payment_status` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `payment_status`
--

INSERT INTO `payment_status` (`id`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Pending', '2018-02-11 16:44:50', '2018-02-11 16:44:50', NULL),
(2, 'Voided', '2018-02-11 16:44:50', '2018-02-11 16:44:50', NULL),
(3, 'Failed', '2018-02-11 16:44:50', '2018-02-11 16:44:50', NULL),
(4, 'Completed', '2018-02-11 16:44:50', '2018-02-11 16:44:50', NULL),
(5, 'Partially refunded', '2018-02-11 16:44:50', '2018-02-11 16:44:50', NULL),
(6, 'Refunded', '2018-02-11 16:44:50', '2018-02-11 16:44:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `payment_terms`
--

DROP TABLE IF EXISTS `payment_terms`;
CREATE TABLE IF NOT EXISTS `payment_terms` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `numdays` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `payment_terms`
--

INSERT INTO `payment_terms` (`id`, `numdays`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 7, 'Net 7', '2016-08-10 10:36:49', '2016-08-10 10:36:49', NULL),
(2, 10, 'Net 10', '2016-08-10 10:36:49', '2016-08-10 10:36:49', NULL),
(3, 14, 'Net 14', '2016-08-10 10:36:49', '2016-08-10 10:36:49', NULL),
(4, 15, 'Net 15', '2016-08-10 10:36:49', '2016-08-10 10:36:49', NULL),
(5, 30, 'Net 30', '2016-08-10 10:36:49', '2016-08-10 10:36:49', NULL),
(6, 60, 'Net 60', '2016-08-10 10:36:49', '2016-08-10 10:36:49', NULL),
(7, 90, 'Net 90', '2016-08-10 10:36:49', '2016-08-10 10:36:49', NULL),
(8, -1, 'Net 0', '2016-08-10 10:38:49', '2016-08-10 10:38:49', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

DROP TABLE IF EXISTS `purchases`;
CREATE TABLE IF NOT EXISTS `purchases` (
  `id` int(11) NOT NULL,
  `accountid` int(10) DEFAULT NULL,
  `userid` int(10) DEFAULT NULL,
  `clientid` int(10) DEFAULT NULL,
  `reference` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `qpm_items`
--

DROP TABLE IF EXISTS `qpm_items`;
CREATE TABLE IF NOT EXISTS `qpm_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text,
  `target_value` decimal(10,2) DEFAULT NULL,
  `measurement_unit` varchar(50) DEFAULT NULL,
  `measurement_frequency` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `slug` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `qpm_items`
--

INSERT INTO `qpm_items` (`id`, `title`, `description`, `target_value`, `measurement_unit`, `measurement_frequency`, `is_active`, `slug`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '30.00', '%', 'Monthly', 1, 'defect-rate', '2024-09-27 16:40:16', '2024-09-29 13:58:18', NULL),
(2, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '20.00', '%', 'Monthly', 1, 'ችግር-ፈቺ-ቅድሚያ-የሚሰጠው-መሆኑ', '2024-09-28 16:40:23', '2024-09-29 13:58:31', NULL),
(3, 'የተንጠራራ መሆኑ', 'የተንጠራራ መሆኑ ', '10.00', '%', 'Monthly', 1, 'የተንጠራራ-መሆኑ', '2024-09-28 16:40:26', '2024-09-29 13:58:58', NULL),
(4, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '20.00', '%', 'Monthly', 1, 'ደንበኛ-ተኮር-መሆኑ-የሌሎች-ደንበኞች-ፍላጎት-ያካተተ-መሆኑ', '2024-09-29 13:59:28', '2024-09-29 13:59:28', NULL),
(5, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '20.00', '%', 'Monthly', 1, 'በክፍሉ-የጋራ-አረዳድ-የተፈጠረበት-መሆኑ', '2024-09-29 14:00:00', '2024-09-29 14:00:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `qpm_measurements`
--

DROP TABLE IF EXISTS `qpm_measurements`;
CREATE TABLE IF NOT EXISTS `qpm_measurements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `measurement_date` date NOT NULL,
  `target_value` decimal(10,2) DEFAULT NULL,
  `actual_value` decimal(10,2) DEFAULT NULL,
  `measurement_unit` varchar(50) DEFAULT NULL,
  `qpm_metric_id` int(11) DEFAULT NULL,
  `qpm_item_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `qpm_item_id` (`qpm_item_id`),
  KEY `department_id` (`department_id`),
  KEY `qpm_metric_id` (`qpm_metric_id`)
) ENGINE=InnoDB AUTO_INCREMENT=71 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `qpm_measurements`
--

INSERT INTO `qpm_measurements` (`id`, `title`, `measurement_date`, `target_value`, `actual_value`, `measurement_unit`, `qpm_metric_id`, `qpm_item_id`, `department_id`, `user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', '30.00', '27.00', '%', 3, 1, 4, 1, '2024-10-13 10:07:20', '2024-10-13 10:07:20', NULL),
(2, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', '20.00', '18.70', '%', 3, 2, 4, 1, '2024-10-13 10:07:20', '2024-10-13 10:07:20', NULL),
(3, 'የተንጠራራ መሆኑ', '2024-10-13', '10.00', '7.80', '%', 3, 3, 4, 1, '2024-10-13 10:07:20', '2024-10-13 10:07:20', NULL),
(4, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', '20.00', '16.00', '%', 3, 4, 4, 1, '2024-10-13 10:07:20', '2024-10-13 10:07:20', NULL),
(5, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', '20.00', '19.00', '%', 3, 5, 4, 1, '2024-10-13 10:07:20', '2024-10-13 10:07:20', NULL),
(6, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', '30.00', '25.00', '%', 3, 1, 4, 3, '2024-10-13 10:14:05', '2024-10-13 10:14:05', NULL),
(7, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', '20.00', '17.50', '%', 3, 2, 4, 3, '2024-10-13 10:14:05', '2024-10-13 10:14:05', NULL),
(8, 'የተንጠራራ መሆኑ', '2024-10-13', '10.00', '9.50', '%', 3, 3, 4, 3, '2024-10-13 10:14:05', '2024-10-13 10:14:05', NULL),
(9, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', '20.00', '14.00', '%', 3, 4, 4, 3, '2024-10-13 10:14:05', '2024-10-13 10:14:05', NULL),
(10, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', '20.00', '19.00', '%', 3, 5, 4, 3, '2024-10-13 10:14:05', '2024-10-13 10:14:05', NULL),
(11, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', '30.00', '25.00', '%', 3, 1, 1, 3, '2024-10-13 12:15:27', '2024-10-13 12:15:27', NULL),
(12, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', '20.00', '17.50', '%', 3, 2, 1, 3, '2024-10-13 12:15:27', '2024-10-13 12:15:27', NULL),
(13, 'የተንጠራራ መሆኑ', '2024-10-13', '10.00', '7.80', '%', 3, 3, 1, 3, '2024-10-13 12:15:27', '2024-10-13 12:15:27', NULL),
(14, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', '20.00', '16.90', '%', 3, 4, 1, 3, '2024-10-13 12:15:27', '2024-10-13 12:15:27', NULL),
(15, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', '20.00', '18.60', '%', 3, 5, 1, 3, '2024-10-13 12:15:27', '2024-10-13 12:15:27', NULL),
(16, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', '30.00', '22.60', '%', 3, 1, 1, 1, '2024-10-13 12:20:05', '2024-10-13 12:20:05', NULL),
(17, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', '20.00', '18.90', '%', 3, 2, 1, 1, '2024-10-13 12:20:05', '2024-10-13 12:20:05', NULL),
(18, 'የተንጠራራ መሆኑ', '2024-10-13', '10.00', '9.50', '%', 3, 3, 1, 1, '2024-10-13 12:20:05', '2024-10-13 12:20:05', NULL),
(19, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', '20.00', '17.90', '%', 3, 4, 1, 1, '2024-10-13 12:20:05', '2024-10-13 12:20:05', NULL),
(20, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', '20.00', '19.20', '%', 3, 5, 1, 1, '2024-10-13 12:20:05', '2024-10-13 12:20:05', NULL),
(21, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', '30.00', '25.00', '%', 3, 1, 1, 5, '2024-10-13 13:20:42', '2024-10-13 13:20:42', NULL),
(22, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', '20.00', '15.00', '%', 3, 2, 1, 5, '2024-10-13 13:20:42', '2024-10-13 13:20:42', NULL),
(23, 'የተንጠራራ መሆኑ', '2024-10-13', '10.00', '9.00', '%', 3, 3, 1, 5, '2024-10-13 13:20:42', '2024-10-13 13:20:42', NULL),
(24, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', '20.00', '18.00', '%', 3, 4, 1, 5, '2024-10-13 13:20:42', '2024-10-13 13:20:42', NULL),
(25, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', '20.00', '18.00', '%', 3, 5, 1, 5, '2024-10-13 13:20:42', '2024-10-13 13:20:42', NULL),
(26, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', '30.00', '25.00', '%', 3, 1, 2, 5, '2024-10-13 13:21:02', '2024-10-13 13:21:02', NULL),
(27, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', '20.00', '19.00', '%', 3, 2, 2, 5, '2024-10-13 13:21:02', '2024-10-13 13:21:02', NULL),
(28, 'የተንጠራራ መሆኑ', '2024-10-13', '10.00', '8.50', '%', 3, 3, 2, 5, '2024-10-13 13:21:02', '2024-10-13 13:21:02', NULL),
(29, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', '20.00', '15.90', '%', 3, 4, 2, 5, '2024-10-13 13:21:02', '2024-10-13 13:21:02', NULL),
(30, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', '20.00', '18.90', '%', 3, 5, 2, 5, '2024-10-13 13:21:02', '2024-10-13 13:21:02', NULL),
(31, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', '30.00', '22.00', '%', 3, 1, 3, 5, '2024-10-13 13:54:26', '2024-10-13 13:54:26', NULL),
(32, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', '20.00', '16.90', '%', 3, 2, 3, 5, '2024-10-13 13:54:26', '2024-10-13 13:54:26', NULL),
(33, 'የተንጠራራ መሆኑ', '2024-10-13', '10.00', '9.00', '%', 3, 3, 3, 5, '2024-10-13 13:54:26', '2024-10-13 13:54:26', NULL),
(34, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', '20.00', '15.00', '%', 3, 4, 3, 5, '2024-10-13 13:54:26', '2024-10-13 13:54:26', NULL),
(35, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', '20.00', '13.00', '%', 3, 5, 3, 5, '2024-10-13 13:54:26', '2024-10-13 13:54:26', NULL),
(36, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', '30.00', '29.00', '%', 3, 1, 4, 5, '2024-10-13 13:56:02', '2024-10-13 13:56:02', NULL),
(37, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', '20.00', '19.00', '%', 3, 2, 4, 5, '2024-10-13 13:56:02', '2024-10-13 13:56:02', NULL),
(38, 'የተንጠራራ መሆኑ', '2024-10-13', '10.00', '9.00', '%', 3, 3, 4, 5, '2024-10-13 13:56:02', '2024-10-13 13:56:02', NULL),
(39, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', '20.00', '18.00', '%', 3, 4, 4, 5, '2024-10-13 13:56:02', '2024-10-13 13:56:02', NULL),
(40, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', '20.00', '17.00', '%', 3, 5, 4, 5, '2024-10-13 13:56:02', '2024-10-13 13:56:02', NULL),
(41, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', '30.00', '20.00', '%', 3, 1, 1, 4, '2024-10-13 13:58:07', '2024-10-13 13:58:07', NULL),
(42, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', '20.00', '15.00', '%', 3, 2, 1, 4, '2024-10-13 13:58:07', '2024-10-13 13:58:07', NULL),
(43, 'የተንጠራራ መሆኑ', '2024-10-13', '10.00', '9.00', '%', 3, 3, 1, 4, '2024-10-13 13:58:07', '2024-10-13 13:58:07', NULL),
(44, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', '20.00', '18.00', '%', 3, 4, 1, 4, '2024-10-13 13:58:07', '2024-10-13 13:58:07', NULL),
(45, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', '20.00', '17.30', '%', 3, 5, 1, 4, '2024-10-13 13:58:07', '2024-10-13 13:58:07', NULL),
(46, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', '30.00', '30.00', '%', 3, 1, 2, 4, '2024-10-13 13:58:21', '2024-10-13 13:58:21', NULL),
(47, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', '20.00', '20.00', '%', 3, 2, 2, 4, '2024-10-13 13:58:21', '2024-10-13 13:58:21', NULL),
(48, 'የተንጠራራ መሆኑ', '2024-10-13', '10.00', '10.00', '%', 3, 3, 2, 4, '2024-10-13 13:58:21', '2024-10-13 13:58:21', NULL),
(49, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', '20.00', '16.00', '%', 3, 4, 2, 4, '2024-10-13 13:58:21', '2024-10-13 13:58:21', NULL),
(50, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', '20.00', '19.00', '%', 3, 5, 2, 4, '2024-10-13 13:58:21', '2024-10-13 13:58:21', NULL),
(51, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', '30.00', '22.50', '%', 3, 1, 3, 4, '2024-10-13 13:59:20', '2024-10-13 13:59:20', NULL),
(52, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', '20.00', '16.80', '%', 3, 2, 3, 4, '2024-10-13 13:59:20', '2024-10-13 13:59:20', NULL),
(53, 'የተንጠራራ መሆኑ', '2024-10-13', '10.00', '8.60', '%', 3, 3, 3, 4, '2024-10-13 13:59:20', '2024-10-13 13:59:20', NULL),
(54, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', '20.00', '15.80', '%', 3, 4, 3, 4, '2024-10-13 13:59:20', '2024-10-13 13:59:20', NULL),
(55, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', '20.00', '16.90', '%', 3, 5, 3, 4, '2024-10-13 13:59:20', '2024-10-13 13:59:20', NULL),
(56, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', '30.00', '25.90', '%', 3, 1, 2, 1, '2024-10-13 14:50:55', '2024-10-13 14:50:55', NULL),
(57, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', '20.00', '19.00', '%', 3, 2, 2, 1, '2024-10-13 14:50:55', '2024-10-13 14:50:55', NULL),
(58, 'የተንጠራራ መሆኑ', '2024-10-13', '10.00', '9.00', '%', 3, 3, 2, 1, '2024-10-13 14:50:55', '2024-10-13 14:50:55', NULL),
(59, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', '20.00', '16.80', '%', 3, 4, 2, 1, '2024-10-13 14:50:55', '2024-10-13 14:50:55', NULL),
(60, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', '20.00', '17.50', '%', 3, 5, 2, 1, '2024-10-13 14:50:55', '2024-10-13 14:50:55', NULL),
(61, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-14', '30.00', '29.00', '%', 7, 1, 1, 1, '2024-10-14 06:14:13', '2024-10-14 06:14:13', NULL),
(62, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-14', '20.00', '19.00', '%', 7, 2, 1, 1, '2024-10-14 06:14:13', '2024-10-14 06:14:13', NULL),
(63, 'የተንጠራራ መሆኑ', '2024-10-14', '10.00', '9.00', '%', 7, 3, 1, 1, '2024-10-14 06:14:13', '2024-10-14 06:14:13', NULL),
(64, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-14', '20.00', '19.00', '%', 7, 4, 1, 1, '2024-10-14 06:14:13', '2024-10-14 06:14:13', NULL),
(65, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-14', '20.00', '19.00', '%', 7, 5, 1, 1, '2024-10-14 06:14:13', '2024-10-14 06:14:13', NULL),
(66, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-14', '30.00', '28.00', '%', 7, 1, 1, 5, '2024-10-14 06:14:48', '2024-10-14 06:14:48', NULL),
(67, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-14', '20.00', '18.00', '%', 7, 2, 1, 5, '2024-10-14 06:14:48', '2024-10-14 06:14:48', NULL),
(68, 'የተንጠራራ መሆኑ', '2024-10-14', '10.00', '8.00', '%', 7, 3, 1, 5, '2024-10-14 06:14:48', '2024-10-14 06:14:48', NULL),
(69, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-14', '20.00', '18.00', '%', 7, 4, 1, 5, '2024-10-14 06:14:48', '2024-10-14 06:14:48', NULL),
(70, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-14', '20.00', '18.00', '%', 7, 5, 1, 5, '2024-10-14 06:14:48', '2024-10-14 06:14:48', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `qpm_metrics`
--

DROP TABLE IF EXISTS `qpm_metrics`;
CREATE TABLE IF NOT EXISTS `qpm_metrics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `period` varchar(45) DEFAULT NULL,
  `month` varchar(45) NOT NULL,
  `year` int(11) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `qpm_metrics`
--

INSERT INTO `qpm_metrics` (`id`, `period`, `month`, `year`, `slug`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2, '092024', '09', 2024, NULL, '2024-09-30 15:00:41', '2024-10-13 15:37:46', NULL),
(3, '082024', '08', 2024, NULL, '2024-09-30 15:02:45', '2024-09-30 15:04:55', NULL),
(7, '102024', '10', 2024, NULL, '2024-09-30 15:30:03', '2024-10-13 15:37:49', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `receipts`
--

DROP TABLE IF EXISTS `receipts`;
CREATE TABLE IF NOT EXISTS `receipts` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoiceid` int(10) UNSIGNED NOT NULL,
  `userid` int(10) UNSIGNED DEFAULT NULL,
  `clientid` int(10) DEFAULT NULL,
  `paymentmethodid` int(10) UNSIGNED DEFAULT NULL,
  `paymentstatusid` int(10) UNSIGNED NOT NULL DEFAULT '4',
  `discountamount` decimal(10,2) DEFAULT NULL,
  `receiptamount` decimal(13,2) NOT NULL,
  `receiptat` date DEFAULT NULL,
  `reference` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `refunded` decimal(13,2) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `id` int(9) NOT NULL AUTO_INCREMENT,
  `class` varchar(255) NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text,
  `type` varchar(31) NOT NULL DEFAULT 'string',
  `context` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `class`, `key`, `value`, `type`, `context`, `created_at`, `updated_at`) VALUES
(1, 'Config\\Site', 'siteName', 'Tekhaf', 'string', NULL, '2024-09-24 15:03:08', '2024-09-30 13:40:23'),
(2, 'Config\\Site', 'siteOnline', '1', 'string', NULL, '2024-09-24 15:03:08', '2024-09-30 13:40:23'),
(3, 'Config\\App', 'appTimezone', 'Africa/Nairobi', 'string', NULL, '2024-09-24 15:03:08', '2024-09-30 13:40:23'),
(4, 'Config\\App', 'dateFormat', 'd-m-Y', 'string', NULL, '2024-09-24 15:03:08', '2024-09-30 13:40:23'),
(5, 'Config\\App', 'timeFormat', 'H:i', 'string', NULL, '2024-09-24 15:03:08', '2024-09-30 13:40:23'),
(6, 'Config\\Auth', 'allowRegistration', '0', 'boolean', NULL, '2024-09-24 17:48:00', '2024-10-02 10:28:04'),
(7, 'Config\\Auth', 'minimumPasswordLength', '8', 'integer', NULL, '2024-09-24 17:48:00', '2024-10-02 10:28:04'),
(8, 'Config\\Auth', 'passwordValidators', 'a:3:{i:0;s:64:\"CodeIgniter\\Shield\\Authentication\\Passwords\\CompositionValidator\";i:1;s:68:\"CodeIgniter\\Shield\\Authentication\\Passwords\\NothingPersonalValidator\";i:2;s:63:\"CodeIgniter\\Shield\\Authentication\\Passwords\\DictionaryValidator\";}', 'array', NULL, '2024-09-24 17:48:00', '2024-10-02 10:28:04'),
(9, 'Config\\AuthGroups', 'defaultGroup', 'user', 'string', NULL, '2024-09-24 17:48:00', '2024-10-02 10:28:04'),
(10, 'Config\\Auth', 'actions', 'a:2:{s:8:\"register\";N;s:5:\"login\";N;}', 'array', NULL, '2024-09-24 17:48:00', '2024-10-02 10:28:04'),
(11, 'Config\\Auth', 'sessionConfig', 'a:4:{s:5:\"field\";s:9:\"logged_in\";s:16:\"allowRemembering\";s:1:\"1\";s:18:\"rememberCookieName\";s:8:\"remember\";s:14:\"rememberLength\";s:6:\"604800\";}', 'array', NULL, '2024-09-24 17:48:00', '2024-10-02 10:28:04'),
(12, 'Config\\Users', 'useGravatar', '0', 'boolean', NULL, '2024-09-24 17:48:00', '2024-10-02 10:28:04'),
(13, 'Config\\Users', 'gravatarDefault', 'blank', 'string', NULL, '2024-09-24 17:48:00', '2024-10-02 10:28:04'),
(14, 'Config\\Users', 'avatarNameBasis', 'name', 'string', NULL, '2024-09-24 17:48:00', '2024-10-02 10:28:04'),
(15, 'Config\\Users', 'avatarResize', '0', 'boolean', NULL, '2024-09-24 17:48:00', '2024-10-02 10:28:04'),
(16, 'Bonfire\\Widgets\\Config\\Stats', 'Stats_0', 'on', 'string', NULL, '2024-09-25 18:02:42', '2024-09-29 14:03:55'),
(17, 'Bonfire\\Widgets\\Config\\Stats', 'Stats_1', '0', 'boolean', NULL, '2024-09-25 18:02:42', '2024-09-29 14:03:55'),
(18, 'Bonfire\\Widgets\\Config\\Stats', 'Charts_0', 'on', 'string', NULL, '2024-09-25 18:02:42', '2024-09-29 14:03:55'),
(19, 'Bonfire\\Widgets\\Config\\Stats', 'Charts_1', '0', 'boolean', NULL, '2024-09-25 18:02:42', '2024-09-29 14:03:55'),
(20, 'Bonfire\\Widgets\\Config\\Stats', 'Charts_2', 'on', 'string', NULL, '2024-09-25 18:02:42', '2024-09-29 14:03:55'),
(21, 'Bonfire\\Widgets\\Config\\Stats', 'Charts_3', '0', 'boolean', NULL, '2024-09-25 18:02:42', '2024-09-29 14:03:55'),
(22, 'Bonfire\\Widgets\\Config\\Stats', 'Charts_4', '0', 'boolean', NULL, '2024-09-25 18:02:42', '2024-09-29 14:03:55'),
(23, 'Bonfire\\Widgets\\Config\\Stats', 'Charts_5', '0', 'boolean', NULL, '2024-09-25 18:02:42', '2024-09-29 14:03:55'),
(24, 'Bonfire\\Widgets\\Config\\Stats', 'Stats_2', 'on', 'string', NULL, '2024-09-27 13:22:58', '2024-09-29 14:03:55'),
(25, 'Bonfire\\Widgets\\Config\\Stats', 'Charts_6', '0', 'boolean', NULL, '2024-09-27 13:22:58', '2024-09-29 14:03:55'),
(26, 'Config\\Consent', 'requireConsent', '0', 'boolean', NULL, '2024-09-28 06:52:52', '2024-09-28 06:52:57'),
(27, 'Config\\Consent', 'consentLength', '180', 'string', NULL, '2024-09-28 06:52:52', '2024-09-28 06:52:57'),
(28, 'Config\\Consent', 'policyUrl', 'privacy', 'string', NULL, '2024-09-28 06:52:52', '2024-09-28 06:52:57'),
(29, 'Config\\Consent', 'policyTitle', 'Cookie Policy', 'string', NULL, '2024-09-28 06:52:52', '2024-09-28 06:52:57'),
(30, 'Config\\Consent', 'consentMessage', 'This site uses cookies to distinguish you from other users. We may also use cookies to enhance your experience or provide more targeted advertising. For more information, please see our {policy_url}', 'string', NULL, '2024-09-28 06:52:52', '2024-09-28 06:52:57'),
(31, 'Config\\Consent', 'consents', 'a:3:{s:8:\"required\";a:2:{s:4:\"name\";s:13:\"Functionality\";s:4:\"desc\";s:68:\"These cookies are required for the normal operation of this website.\";}s:11:\"performance\";a:2:{s:4:\"name\";s:11:\"Performance\";s:4:\"desc\";s:277:\"These cookies help us measure how visitors use the site, what the traffic sources are,                and which pages are popular. This helps to improve the website for everyone. If you reject these                we will be unable to use your visits to make site improvements.\";}s:9:\"targeting\";a:2:{s:4:\"name\";s:9:\"Targeting\";s:4:\"desc\";s:295:\"These are usually placed by third-party advertising networks, which may use information about                your visits to develop a profile of your interests. This information may be shared with other networks                or sites to deliver more relevant advertising across multiple sites.\";}}', 'array', NULL, '2024-09-28 06:52:52', '2024-09-28 06:52:57'),
(32, 'Config\\AuthGroups', 'matrix', 'a:6:{s:10:\"superadmin\";a:50:{i:0;s:12:\"admin.access\";i:1;s:14:\"admin.settings\";i:2;s:11:\"beta.access\";i:3;s:16:\"consent.settings\";i:4;s:18:\"departments.create\";i:5;s:18:\"departments.delete\";i:6;s:16:\"departments.edit\";i:7;s:16:\"departments.list\";i:8;s:20:\"departments.settings\";i:9;s:16:\"departments.view\";i:10;s:11:\"groups.edit\";i:11;s:15:\"groups.settings\";i:12;s:11:\"logs.manage\";i:13;s:9:\"logs.view\";i:14;s:7:\"me.edit\";i:15;s:11:\"me.security\";i:16;s:12:\"pages.create\";i:17;s:12:\"pages.delete\";i:18;s:10:\"pages.edit\";i:19;s:10:\"pages.list\";i:20;s:14:\"pages.settings\";i:21;s:10:\"pages.view\";i:22;s:15:\"qpmitems.create\";i:23;s:15:\"qpmitems.delete\";i:24;s:13:\"qpmitems.edit\";i:25;s:13:\"qpmitems.list\";i:26;s:17:\"qpmitems.settings\";i:27;s:13:\"qpmitems.view\";i:28;s:22:\"qpmmeasurements.create\";i:29;s:22:\"qpmmeasurements.delete\";i:30;s:20:\"qpmmeasurements.edit\";i:31;s:20:\"qpmmeasurements.list\";i:32;s:24:\"qpmmeasurements.settings\";i:33;s:20:\"qpmmeasurements.view\";i:34;s:17:\"qpmmetrics.create\";i:35;s:17:\"qpmmetrics.delete\";i:36;s:15:\"qpmmetrics.edit\";i:37;s:15:\"qpmmetrics.list\";i:38;s:19:\"qpmmetrics.settings\";i:39;s:15:\"qpmmetrics.view\";i:40;s:13:\"recycler.view\";i:41;s:16:\"site.viewOffline\";i:42;s:12:\"users.create\";i:43;s:12:\"users.delete\";i:44;s:10:\"users.edit\";i:45;s:10:\"users.list\";i:46;s:19:\"users.manage-admins\";i:47;s:14:\"users.settings\";i:48;s:10:\"users.view\";i:49;s:16:\"widgets.settings\";}s:5:\"admin\";a:40:{i:0;s:12:\"admin.access\";i:1;s:11:\"beta.access\";i:2;s:16:\"consent.settings\";i:3;s:18:\"departments.create\";i:4;s:18:\"departments.delete\";i:5;s:16:\"departments.edit\";i:6;s:16:\"departments.list\";i:7;s:20:\"departments.settings\";i:8;s:16:\"departments.view\";i:9;s:15:\"groups.settings\";i:10;s:9:\"logs.view\";i:11;s:7:\"me.edit\";i:12;s:11:\"me.security\";i:13;s:12:\"pages.create\";i:14;s:12:\"pages.delete\";i:15;s:10:\"pages.edit\";i:16;s:10:\"pages.list\";i:17;s:14:\"pages.settings\";i:18;s:10:\"pages.view\";i:19;s:15:\"qpmitems.create\";i:20;s:13:\"qpmitems.edit\";i:21;s:13:\"qpmitems.list\";i:22;s:17:\"qpmitems.settings\";i:23;s:13:\"qpmitems.view\";i:24;s:22:\"qpmmeasurements.create\";i:25;s:20:\"qpmmeasurements.edit\";i:26;s:20:\"qpmmeasurements.list\";i:27;s:24:\"qpmmeasurements.settings\";i:28;s:20:\"qpmmeasurements.view\";i:29;s:17:\"qpmmetrics.create\";i:30;s:15:\"qpmmetrics.edit\";i:31;s:15:\"qpmmetrics.list\";i:32;s:19:\"qpmmetrics.settings\";i:33;s:15:\"qpmmetrics.view\";i:34;s:12:\"users.create\";i:35;s:12:\"users.delete\";i:36;s:10:\"users.edit\";i:37;s:10:\"users.list\";i:38;s:14:\"users.settings\";i:39;s:16:\"widgets.settings\";}s:9:\"developer\";a:27:{i:0;s:12:\"admin.access\";i:1;s:14:\"admin.settings\";i:2;s:11:\"beta.access\";i:3;s:16:\"consent.settings\";i:4;s:18:\"departments.create\";i:5;s:16:\"departments.list\";i:6;s:15:\"groups.settings\";i:7;s:11:\"logs.manage\";i:8;s:9:\"logs.view\";i:9;s:7:\"me.edit\";i:10;s:11:\"me.security\";i:11;s:15:\"qpmitems.create\";i:12;s:13:\"qpmitems.list\";i:13;s:17:\"qpmitems.settings\";i:14;s:13:\"qpmitems.view\";i:15;s:17:\"qpmmetrics.create\";i:16;s:15:\"qpmmetrics.edit\";i:17;s:15:\"qpmmetrics.list\";i:18;s:19:\"qpmmetrics.settings\";i:19;s:15:\"qpmmetrics.view\";i:20;s:13:\"recycler.view\";i:21;s:16:\"site.viewOffline\";i:22;s:12:\"users.create\";i:23;s:10:\"users.edit\";i:24;s:10:\"users.list\";i:25;s:14:\"users.settings\";i:26;s:16:\"widgets.settings\";}s:4:\"user\";a:0:{}s:4:\"beta\";a:1:{i:0;s:11:\"beta.access\";}s:7:\"manager\";a:15:{i:0;s:12:\"admin.access\";i:1;s:16:\"departments.list\";i:2;s:16:\"departments.view\";i:3;s:7:\"me.edit\";i:4;s:11:\"me.security\";i:5;s:15:\"qpmitems.create\";i:6;s:13:\"qpmitems.list\";i:7;s:17:\"qpmitems.settings\";i:8;s:13:\"qpmitems.view\";i:9;s:22:\"qpmmeasurements.create\";i:10;s:20:\"qpmmeasurements.list\";i:11;s:20:\"qpmmeasurements.view\";i:12;s:17:\"qpmmetrics.create\";i:13;s:15:\"qpmmetrics.list\";i:14;s:15:\"qpmmetrics.view\";}}', 'array', NULL, '2024-09-28 06:53:14', '2024-10-14 06:16:39'),
(33, 'Bonfire\\Widgets\\Config\\Stats', 'Stats_3', '0', 'boolean', NULL, '2024-09-29 14:01:45', '2024-09-29 14:03:55'),
(34, 'Bonfire\\Widgets\\Config\\Stats', 'Charts_7', 'on', 'string', NULL, '2024-09-29 14:01:45', '2024-09-29 14:03:55'),
(35, 'Config\\AuthGroups', 'groups', 'a:6:{s:10:\"superadmin\";a:2:{s:5:\"title\";s:11:\"Super admin\";s:11:\"description\";s:29:\"Complete control of the site.\";}s:5:\"admin\";a:2:{s:5:\"title\";s:5:\"Admin\";s:11:\"description\";s:38:\"Day to day administrators of the site.\";}s:7:\"manager\";a:2:{s:5:\"title\";s:7:\"Manager\";s:11:\"description\";s:38:\"Day to day administrators of the site.\";}s:9:\"developer\";a:2:{s:5:\"title\";s:9:\"Developer\";s:11:\"description\";s:17:\"Site programmers.\";}s:4:\"user\";a:2:{s:5:\"title\";s:4:\"User\";s:11:\"description\";s:43:\"General users of the site. Often customers.\";}s:4:\"beta\";a:2:{s:5:\"title\";s:9:\"Beta User\";s:11:\"description\";s:34:\"Has access to beta-level features.\";}}', 'array', NULL, '2024-10-13 15:15:58', '2024-10-13 15:15:58');

-- --------------------------------------------------------

--
-- Table structure for table `taxrates`
--

DROP TABLE IF EXISTS `taxrates`;
CREATE TABLE IF NOT EXISTS `taxrates` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `rate` decimal(13,2) NOT NULL,
  `notes` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `taxrates`
--

INSERT INTO `taxrates` (`id`, `name`, `rate`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'VAT', '0.00', '', '2016-08-10 14:02:25', '2016-08-10 14:02:25', NULL),
(2, 'VAT', '15.00', '', '2016-08-10 14:02:25', '2016-08-10 14:02:25', NULL),
(3, 'TOT', '10.00', '', '2018-02-11 00:00:00', '2018-02-11 16:20:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(30) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `status_message` varchar(255) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '0',
  `last_active` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `first_name`, `last_name`, `avatar`, `status`, `status_message`, `active`, `last_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'biniamtek', 'Biniam', 'Debessay', '1_ijDZ2.jpg', NULL, NULL, 1, '2024-10-14 07:54:45', '2024-09-24 14:48:14', '2024-09-28 12:50:57', NULL),
(3, 'samark', 'Samuel', 'Arkebe', '3_dvTpP.jpg', NULL, NULL, 1, '2024-10-13 15:00:02', '2024-09-29 14:28:33', '2024-09-29 14:30:35', NULL),
(4, 'johnmammo', 'John', 'Mamo', NULL, NULL, NULL, 1, '2024-10-13 15:38:17', '2024-09-29 14:54:26', '2024-09-29 14:54:26', NULL),
(5, 'mengistuhaile', 'Mengistu', 'Haile', NULL, NULL, NULL, 1, '2024-10-14 06:15:40', '2024-09-29 14:56:10', '2024-09-29 14:56:10', NULL);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `auth_groups_users`
--
ALTER TABLE `auth_groups_users`
  ADD CONSTRAINT `auth_groups_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `auth_identities`
--
ALTER TABLE `auth_identities`
  ADD CONSTRAINT `auth_identities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `auth_permissions_users`
--
ALTER TABLE `auth_permissions_users`
  ADD CONSTRAINT `auth_permissions_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `auth_remember_tokens`
--
ALTER TABLE `auth_remember_tokens`
  ADD CONSTRAINT `auth_remember_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
