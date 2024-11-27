-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 23, 2024 at 03:08 AM
-- Server version: 10.6.19-MariaDB-cll-lve
-- PHP Version: 8.3.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tekhaftr_sys`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(10) UNSIGNED NOT NULL,
  `companyname` varchar(255) DEFAULT NULL,
  `tradename` varchar(255) DEFAULT NULL,
  `tin` varchar(50) DEFAULT NULL,
  `vat` varchar(50) DEFAULT NULL,
  `vat_registered_at` date DEFAULT NULL,
  `mrcnumber` varchar(255) DEFAULT NULL,
  `firstname` varchar(255) DEFAULT NULL,
  `middlename` varchar(255) DEFAULT NULL,
  `lastname` varchar(255) DEFAULT NULL,
  `cellphone` varchar(45) DEFAULT NULL,
  `workphone` varchar(45) DEFAULT NULL,
  `fax` varchar(45) DEFAULT NULL,
  `web` varchar(100) DEFAULT NULL,
  `primaryemail` varchar(255) DEFAULT NULL,
  `secondaryemail` varchar(255) DEFAULT NULL,
  `countryid` int(10) NOT NULL DEFAULT 231,
  `city` varchar(255) DEFAULT NULL,
  `subcity` varchar(255) DEFAULT NULL,
  `wereda` varchar(45) DEFAULT NULL,
  `kebele` varchar(45) DEFAULT NULL,
  `housenumber` varchar(45) DEFAULT NULL,
  `notes` longtext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `companyname`, `tradename`, `tin`, `vat`, `vat_registered_at`, `mrcnumber`, `firstname`, `middlename`, `lastname`, `cellphone`, `workphone`, `fax`, `web`, `primaryemail`, `secondaryemail`, `countryid`, `city`, `subcity`, `wereda`, `kebele`, `housenumber`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'AFRO PROCUREMENT SOLUTIONS PLC', 'AFRO PROCUREMENT SOLUTIONS PLC', '0004867093', '172682002', '2010-06-08', 'ECE0001152', 'Biniam', 'Debessay', 'Woldekidan', '+251 91 171 4690', NULL, NULL, 'www.amlionsystems.com', 'contact@amlionsystems.com', 'gm@amlionsystems.com', 231, 'Addis Ababa', 'Kirkos', '04', NULL, '432-2-20', NULL, '2016-12-13 00:00:00', '2020-07-15 23:23:32', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `agreements`
--

CREATE TABLE `agreements` (
  `id` int(10) NOT NULL,
  `contractrefnumber` varchar(255) DEFAULT NULL,
  `accountid` int(10) DEFAULT NULL,
  `clientid` int(10) DEFAULT NULL,
  `agreementtype` int(10) UNSIGNED DEFAULT NULL,
  `signatorycompanieslistid` int(10) DEFAULT NULL,
  `agreementamount` decimal(20,2) DEFAULT NULL,
  `agreementvalidityat` date DEFAULT NULL,
  `agreementsummary` longtext DEFAULT NULL,
  `agreementsigningat` date DEFAULT NULL,
  `agreementdeadline` date DEFAULT NULL,
  `witnesseslistid` int(10) DEFAULT NULL,
  `notes` longtext DEFAULT NULL,
  `isdeleted` int(10) NOT NULL DEFAULT 0,
  `deletedat` datetime DEFAULT NULL,
  `createdat` datetime DEFAULT NULL,
  `updatedat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auth_groups_users`
--

CREATE TABLE `auth_groups_users` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `group` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `auth_groups_users`
--

INSERT INTO `auth_groups_users` (`id`, `user_id`, `group`, `created_at`) VALUES
(1, 1, 'superadmin', '2024-09-24 14:48:14'),
(8, 3, 'superadmin', '2024-09-29 14:30:39'),
(14, 6, 'salesrepresentative', '2024-10-29 20:16:35'),
(15, 4, 'procurement', '2024-10-29 20:16:54'),
(16, 7, 'salesrepresentative', '2024-10-30 06:43:16'),
(20, 11, 'salesrepresentative', '2024-10-30 13:51:29'),
(21, 12, 'admin', '2024-11-01 12:24:16'),
(27, 13, 'manager', '2024-11-02 13:26:18'),
(28, 14, 'salesrepresentative', '2024-11-05 11:23:12'),
(31, 16, 'salesrepresentative', '2024-11-05 11:42:30'),
(32, 17, 'manager', '2024-11-05 12:05:06'),
(33, 18, 'procurement', '2024-11-05 12:19:11'),
(34, 19, 'salesrepresentative', '2024-11-05 12:22:04'),
(35, 20, 'procurement', '2024-11-05 16:41:59'),
(36, 21, 'procurement', '2024-11-06 09:03:51'),
(38, 15, 'marketing', '2024-11-08 14:14:06'),
(42, 22, 'salesrepresentative', '2024-11-11 12:26:48'),
(43, 23, 'salesrepresentative', '2024-11-11 12:37:43'),
(44, 24, 'procurement', '2024-11-14 14:25:42'),
(45, 10, 'salesrepresentative', '2024-11-18 12:02:11'),
(46, 8, 'salesrepresentative', '2024-11-19 10:33:51'),
(47, 5, 'manager', '2024-11-22 17:46:07'),
(48, 9, 'manager', '2024-11-22 18:56:43');

-- --------------------------------------------------------

--
-- Table structure for table `auth_identities`
--

CREATE TABLE `auth_identities` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `secret` varchar(255) NOT NULL,
  `secret2` varchar(255) DEFAULT NULL,
  `expires` datetime DEFAULT NULL,
  `extra` text DEFAULT NULL,
  `force_reset` tinyint(1) NOT NULL DEFAULT 0,
  `last_used_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `auth_identities`
--

INSERT INTO `auth_identities` (`id`, `user_id`, `type`, `name`, `secret`, `secret2`, `expires`, `extra`, `force_reset`, `last_used_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'email_password', NULL, 'biniamdebessay@gmail.com', '$2y$12$CxmzK1PO5HtIP5x8038oFunb06/qmg4klcGUViJwIySj0st6otDrS', NULL, NULL, 0, '2024-11-22 17:37:35', '2024-09-24 14:48:14', '2024-11-22 17:37:35'),
(3, 3, 'email_password', NULL, 'samuel.arkebe@gmail.com', '$2y$12$PSG.qvjlmek41c0jbOiKWex6cmkGRHzsRX0C7Ko0XTYI7z6cH9mVO', NULL, NULL, 0, '2024-11-22 17:39:06', '2024-09-29 14:28:33', '2024-11-22 17:39:06'),
(4, 4, 'email_password', NULL, 'johnmammo@gmail.com', '$2y$12$9nJQooC4ihJ559akmiCXyuTs8zNPT7NlXKLa2f/TrshL0RZOnpq3C', NULL, NULL, 0, '2024-10-27 03:12:42', '2024-09-29 14:54:27', '2024-10-27 03:12:42'),
(5, 5, 'email_password', NULL, 'yitmengistu@gmail.com', '$2y$12$23s3yihnqlE.DdOwWkDyVOvLGR80ybdbcKClO6XWu6rjy5jL430Va', NULL, NULL, 0, '2024-11-22 17:48:53', '2024-09-29 14:56:11', '2024-11-22 17:48:53'),
(6, 6, 'email_password', NULL, 'fevenmulualem580@gmail.com', '$2y$12$sV7CFCMHvC.8kn2eQMZL0uWRJmSxl2RG4mIMGPRzZ1u35u/oCUJim', NULL, NULL, 0, '2024-11-22 18:38:10', '2024-10-29 20:15:17', '2024-11-22 18:38:10'),
(7, 7, 'email_password', NULL, 'kirosbokre6@gmail.com', '$2y$12$NMGtsKRGolvoME4UOZyX8OexRbBW.6811oBWG5HtQq8aGDkknpQtO', NULL, NULL, 0, '2024-11-22 10:07:12', '2024-10-30 06:43:16', '2024-11-22 10:07:12'),
(8, 8, 'email_password', NULL, 'danieltwwelde22@gmail.com', '$2y$12$5gLW64dEAHWKiB/vGPqns.3w0WGc.Zwm5qbnf0lnzh.7qv63cC6Na', NULL, NULL, 0, '2024-11-20 09:56:29', '2024-10-30 11:49:57', '2024-11-20 09:56:29'),
(9, 9, 'email_password', NULL, 'managermqx@tekhaftrading.com', '$2y$12$WkILEWcR7cNwkgXUtdD.U.l.BPm.Mogi/J6JVrRAbEbJOU1J/E5Wu', NULL, NULL, 0, NULL, '2024-10-30 11:52:41', '2024-11-22 18:57:53'),
(10, 10, 'email_password', NULL, 'binyamgetachew27@gmail.com', '$2y$12$6vdBApXlUNAKuD8/i0WDZe5KxmcVsPuGr.9ZCyaKJUsGfA6CWbaYS', NULL, NULL, 0, '2024-11-22 15:43:17', '2024-10-30 13:49:03', '2024-11-22 15:43:17'),
(11, 11, 'email_password', NULL, 'berugonfa5@gmail.com', '$2y$12$3tqYQ7EcG6GfgIVL/VZbFe3fdcVHuisf1ca.1SHP2PPgtKghmAfzC', NULL, NULL, 0, '2024-11-21 13:57:05', '2024-10-30 13:51:29', '2024-11-21 13:57:05'),
(12, 12, 'email_password', NULL, 'it@tekhaftrading.com', '$2y$12$gZIqVf5pijbyQ9p5jY9lLOS/cM.C67g1E0KhnnMr.wKhf.mdkn.ta', NULL, NULL, 0, '2024-11-21 16:27:23', '2024-11-01 12:24:16', '2024-11-21 16:27:23'),
(13, 13, 'email_password', NULL, 'yididyafantahun@gmail.com', '$2y$12$OCNjs9Scvz8hYt0tEWO9COm77J9hkYobgiK5eANS6jFuoDMRnLYce', NULL, NULL, 0, '2024-11-22 12:20:29', '2024-11-01 12:59:11', '2024-11-22 12:20:29'),
(14, 14, 'email_password', NULL, 'hannaseifuafework@gmail.com', '$2y$12$D6/lsPbJRfZyBQW1zh1am.z5uWJZaCwU27s2m0CEDjA3yLxzz2pt6', NULL, NULL, 0, '2024-11-22 14:47:26', '2024-11-05 11:23:12', '2024-11-22 14:47:26'),
(15, 15, 'email_password', NULL, 'marketing@tekhaftrading.com', '$2y$12$1vt.dIR9l3NhP44C0YkDSuxNt4xaw1WFO.RjeL.T1q6UhJn2GdKUK', NULL, NULL, 0, '2024-11-21 09:30:01', '2024-11-05 11:33:46', '2024-11-21 09:30:01'),
(16, 16, 'email_password', NULL, 'merontesfaymit@gmail.com', '$2y$12$2MGEbNHIrZy1wUmWIbWfZ.vsrLbU9Rc3w36NoTVz.0bVfUt76mvvK', NULL, NULL, 0, '2024-11-21 14:00:54', '2024-11-05 11:42:30', '2024-11-21 14:00:54'),
(17, 17, 'email_password', NULL, 'shemsusamrawit@gmail.com', '$2y$12$Dwaso3a8IG9bgDjrC6/DmeIQorjELPwL94qXFtdcdv3G71WecX7lu', NULL, NULL, 0, '2024-11-22 12:20:45', '2024-11-05 12:05:06', '2024-11-22 12:20:45'),
(18, 18, 'email_password', NULL, 'abrhagebresenbet398@gmail.com', '$2y$12$q06VGAV/thpZ9wxDxT0H7eXxfY4DsdI30U5d6d/FaIe6vBsktP2ha', NULL, NULL, 0, '2024-11-22 14:01:08', '2024-11-05 12:19:11', '2024-11-22 14:01:08'),
(19, 19, 'email_password', NULL, 'dagimt713@gmail.com', '$2y$12$nC8Yeai8tXTzIhep8hsZY.JsycfGiuBd0eD8BIYffLJBQE.a..bK.', NULL, NULL, 0, '2024-11-22 10:30:23', '2024-11-05 12:22:04', '2024-11-22 10:30:23'),
(20, 20, 'email_password', NULL, 'legesekisanet@gmail.com', '$2y$12$vEq4c0c2bX/N/neg2MsIGu5V.lmaXfci3QZyE9AiOArzeCNV5bV/i', NULL, NULL, 0, '2024-11-07 14:06:12', '2024-11-05 16:41:59', '2024-11-07 14:06:12'),
(21, 21, 'email_password', NULL, 'john.yibrah@gmail.com', '$2y$12$hc32/LrxVkR3wNeozvK2fuPBFaVLqSACv5paiBISfl4IxTkrzQu3S', NULL, NULL, 0, '2024-11-22 15:18:31', '2024-11-06 09:03:51', '2024-11-22 15:18:31'),
(23, 11, 'magic-link', NULL, 'ef07614a3f16d62c14e7', NULL, '2024-11-06 10:43:03', NULL, 0, NULL, '2024-11-06 09:43:03', '2024-11-06 09:43:03'),
(24, 22, 'email_password', NULL, 'netsanetmanasbot@gmail.com', '$2y$12$4T5jm4aQu5fn6zC1QPJ/9uepZmHXQAjtW6OIKV3idLXWQY8pxZIhC', NULL, NULL, 0, '2024-11-22 14:33:44', '2024-11-11 12:26:48', '2024-11-22 14:33:44'),
(25, 23, 'email_password', NULL, 'gizmanzem@gmail.com', '$2y$12$05/6WtaDGIHkeeVsKAYBY.71XMqXPLXeNR6Kr7CHZgDWqDF7ZKRbO', NULL, NULL, 0, '2024-11-21 11:17:57', '2024-11-11 12:37:43', '2024-11-21 11:17:57'),
(26, 24, 'email_password', NULL, 'rmulu5634@gmail.com', '$2y$12$xNUxcevRlj83YjOWyi5ljerkTztbct3Ph/bVk/TWQ3AWvUMqw6odO', NULL, NULL, 0, '2024-11-14 16:39:18', '2024-11-14 14:25:42', '2024-11-14 16:39:18');

-- --------------------------------------------------------

--
-- Table structure for table `auth_logins`
--

CREATE TABLE `auth_logins` (
  `id` int(11) UNSIGNED NOT NULL,
  `ip_address` varchar(255) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `id_type` varchar(255) NOT NULL,
  `identifier` varchar(255) NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `date` datetime NOT NULL,
  `success` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(99, '196.191.61.253', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', NULL, '2024-10-05 15:17:40', 0),
(100, '196.191.61.253', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', NULL, '2024-10-05 15:17:51', 0),
(101, '196.191.61.253', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-05 15:17:57', 1),
(102, '196.191.61.253', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-05 15:32:47', 1),
(103, '196.191.61.253', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-05 15:45:27', 1),
(104, '196.191.61.253', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-05 15:52:53', 1),
(105, '196.191.61.253', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-05 16:10:27', 1),
(106, '196.191.61.253', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-05 16:11:04', 1),
(107, '196.191.61.253', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-05 16:16:23', 1),
(108, '196.191.61.253', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-05 16:17:37', 1),
(109, '196.191.61.242', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-05 16:48:12', 1),
(110, '196.191.61.242', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-05 16:50:43', 1),
(111, '196.191.61.242', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-05 17:16:03', 1),
(112, '196.191.61.242', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-05 17:49:23', 1),
(113, '196.190.60.196', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', NULL, '2024-10-06 11:07:34', 0),
(114, '196.190.60.196', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', NULL, '2024-10-06 11:08:08', 0),
(115, '196.190.60.196', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-06 11:17:42', 1),
(116, '196.190.62.131', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-06 16:44:50', 1),
(117, '196.190.60.107', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-07 06:51:05', 1),
(118, '102.213.68.193', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-07 09:39:30', 1),
(119, '102.213.68.193', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-07 12:19:27', 1),
(120, '196.191.221.108', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-12 08:13:45', 1),
(121, '196.189.144.250', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-13 04:46:15', 1),
(122, '196.191.61.162', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 15:18:07', 1),
(123, '196.191.61.162', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 15:46:29', 1),
(124, '196.191.61.162', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 15:46:52', 1),
(125, '196.191.61.162', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 15:47:25', 1),
(126, '196.191.61.162', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 15:47:40', 1),
(127, '196.191.61.162', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 15:48:41', 1),
(128, '196.191.61.162', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 15:50:56', 1),
(129, '196.191.61.162', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-13 15:51:29', 1),
(130, '196.191.61.162', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 15:52:22', 1),
(131, '196.191.61.162', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'mengistuhaile@tekhaf.com', 5, '2024-10-13 16:21:23', 1),
(132, '196.191.61.162', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-13 16:22:31', 1),
(133, '196.191.61.162', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-13 16:30:46', 1),
(134, '196.190.62.169', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-14 02:50:37', 1),
(135, '196.191.221.129', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-14 02:58:18', 1),
(136, '196.191.223.58', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-15 12:59:33', 1),
(137, '196.189.145.197', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-16 07:44:41', 1),
(138, '196.191.60.18', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-19 07:33:09', 1),
(139, '196.190.90.243', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-22 02:48:39', 1),
(140, '196.189.145.245', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-23 03:45:36', 1),
(141, '196.189.145.97', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-27 03:05:20', 1),
(142, '196.189.145.97', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'johnmammo@gmail.com', 4, '2024-10-27 03:12:42', 1),
(143, '196.190.90.225', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-29 02:22:13', 1),
(144, '196.190.90.191', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-29 18:43:07', 1),
(145, '196.190.90.191', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-29 19:35:28', 1),
(146, '196.190.90.191', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-29 19:53:15', 1),
(147, '196.190.90.191', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenjelo18@gmail.com', 6, '2024-10-29 20:16:06', 1),
(148, '196.190.90.191', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-29 20:16:21', 1),
(149, '196.190.90.191', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenjelo18@gmail.com', 6, '2024-10-29 20:17:13', 1),
(150, '196.190.90.191', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-29 20:26:53', 1),
(151, '196.190.90.191', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-29 20:54:23', 1),
(152, '196.190.90.191', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenjelo18@gmail.com', 6, '2024-10-29 21:08:23', 1),
(153, '196.190.90.191', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-29 21:11:29', 1),
(154, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-30 06:34:40', 1),
(155, '196.188.115.249', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-10-30 06:47:47', 1),
(156, '196.188.115.249', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-30 06:49:31', 1),
(157, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-30 10:12:28', 1),
(158, '196.190.62.239', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-30 11:16:23', 1),
(159, '196.190.62.239', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-30 11:20:33', 1),
(160, '196.190.62.239', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenjelo18@gmail.com', 6, '2024-10-30 11:21:12', 1),
(161, '196.190.62.239', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-30 11:25:11', 1),
(162, '196.190.62.239', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenjelo18@gmail.com', 6, '2024-10-30 12:06:02', 1),
(163, '196.190.62.239', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-30 12:07:27', 1),
(164, '196.191.221.43', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-31 02:22:49', 1),
(165, '196.191.221.43', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-31 02:34:18', 1),
(166, '196.190.60.157', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-31 03:50:21', 1),
(167, '196.188.115.255', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-31 05:32:20', 1),
(168, '196.189.144.136', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-31 06:46:23', 1),
(169, '196.189.144.136', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-31 06:49:49', 1),
(170, '196.189.144.136', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', '33333333@h.com', NULL, '2024-10-31 07:02:30', 0),
(171, '196.189.144.136', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-31 10:41:20', 1),
(172, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-31 15:16:50', 1),
(173, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-31 15:55:52', 1),
(174, '196.189.144.230', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-31 17:25:14', 1),
(175, '196.189.144.230', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-31 17:26:33', 1),
(176, '196.190.62.90', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-31 18:27:36', 1),
(177, '196.190.62.90', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-10-31 18:30:05', 1),
(178, '196.190.60.35', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-01 00:52:06', 1),
(179, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-01 05:20:44', 1),
(180, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-01 08:45:50', 1),
(181, '196.189.127.111', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-01 10:46:27', 1),
(182, '196.189.127.111', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-01 10:50:28', 1),
(183, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-01 11:12:46', 1),
(184, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-01 11:20:39', 1),
(185, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-01 11:53:32', 1),
(186, '196.189.145.63', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', NULL, '2024-11-01 12:03:51', 0),
(187, '196.189.145.63', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', NULL, '2024-11-01 12:04:10', 0),
(188, '196.189.145.63', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-01 12:04:39', 1),
(189, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-01 12:06:37', 1),
(190, '196.188.115.255', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/15.1 Safari/605.1.15', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-01 12:29:26', 1),
(191, '196.189.127.111', 'Mozilla/5.0 (Linux; Android 14; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.6723.60 Mobile Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-01 12:40:27', 1),
(192, '196.189.127.111', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-01 12:56:38', 1),
(193, '196.191.221.25', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-01 13:06:10', 1),
(194, '196.191.221.25', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-01 13:06:30', 1),
(195, '196.191.221.25', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-01 13:07:47', 1),
(196, '196.191.221.25', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-01 13:08:15', 1),
(197, '196.191.221.25', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-01 13:08:47', 1),
(198, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-01 14:08:25', 1),
(199, '196.189.144.75', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-01 15:21:26', 1),
(200, '196.191.221.66', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-02 04:07:13', 1),
(201, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-02 05:53:42', 1),
(202, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-02 05:53:43', 1),
(203, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:130.0) Gecko/20100101 Firefox/130.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-02 07:17:03', 1),
(204, '196.189.145.147', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-02 07:44:57', 1),
(205, '196.190.90.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:130.0) Gecko/20100101 Firefox/130.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-02 11:22:35', 1),
(206, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-02 11:59:26', 1),
(207, '196.189.127.18', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-02 12:47:36', 1),
(208, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:130.0) Gecko/20100101 Firefox/130.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-02 13:25:56', 1),
(209, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:130.0) Gecko/20100101 Firefox/130.0', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-02 13:30:25', 1),
(210, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-02 13:30:48', 1),
(211, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:130.0) Gecko/20100101 Firefox/130.0', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-02 13:31:49', 1),
(212, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:130.0) Gecko/20100101 Firefox/130.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-02 13:47:01', 1),
(213, '196.190.90.1', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36 EdgA/130.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-02 14:32:15', 1),
(214, '196.190.90.1', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36 EdgA/130.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-02 14:38:11', 1),
(215, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-02 15:11:16', 1),
(216, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-02 16:53:08', 1),
(217, '196.190.90.1', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36 EdgA/130.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-02 18:05:29', 1),
(218, '196.191.61.248', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-03 16:56:49', 1),
(219, '196.189.145.14', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-03 17:45:59', 1),
(220, '196.190.90.189', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-03 17:54:30', 1),
(221, '196.189.145.224', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-03 21:49:30', 1),
(222, '196.191.221.50', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-04 08:41:24', 1),
(223, '196.190.90.234', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-04 09:48:38', 1),
(224, '196.190.90.234', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-04 12:11:35', 1),
(225, '196.191.221.73', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-04 12:51:40', 1),
(226, '196.190.90.234', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-04 14:29:19', 1),
(227, '196.190.90.234', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-04 14:30:37', 1),
(228, '196.190.90.234', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-04 14:31:46', 1),
(229, '196.190.90.234', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-04 14:32:22', 1),
(230, '196.191.221.73', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-04 15:43:39', 1),
(231, '196.190.90.234', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-04 22:47:52', 1),
(232, '196.190.90.234', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-04 23:25:48', 1),
(233, '196.190.90.97', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 05:26:40', 1),
(234, '196.189.127.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-05 06:28:02', 1),
(235, '196.189.127.221', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 09:00:31', 1),
(236, '196.189.127.221', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-05 10:07:18', 1),
(237, '196.189.127.221', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 10:22:51', 1),
(238, '196.189.127.221', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-05 10:25:44', 1);
INSERT INTO `auth_logins` (`id`, `ip_address`, `user_agent`, `id_type`, `identifier`, `user_id`, `date`, `success`) VALUES
(239, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 10:42:39', 1),
(240, '196.189.127.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-05 10:50:53', 1),
(241, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', NULL, '2024-11-05 11:03:51', 0),
(242, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-05 11:04:00', 1),
(243, '196.191.61.152', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-05 11:09:50', 1),
(244, '196.191.61.152', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 11:13:43', 1),
(245, '196.191.60.119', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'hannaseifuafework@gmail.com', NULL, '2024-11-05 11:22:05', 0),
(246, '196.191.60.119', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'hannaseifuafework@gmail.com', NULL, '2024-11-05 11:22:17', 0),
(247, '196.191.60.119', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'hannaseifuafework@gmail.com', 14, '2024-11-05 11:23:43', 1),
(248, '196.191.61.152', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-05 11:27:19', 1),
(249, '196.191.61.152', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-05 11:29:46', 1),
(250, '196.189.145.126', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-05 11:30:58', 1),
(251, '196.191.61.152', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'dejengebreyesus13@gmail.com', NULL, '2024-11-05 11:32:45', 0),
(252, '196.191.61.152', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 11:32:53', 1),
(253, '196.191.61.152', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'dejengebreyesus13@gmail.com', 15, '2024-11-05 11:34:38', 1),
(254, '196.191.61.152', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'merontesfaymit@gmail.com', NULL, '2024-11-05 11:41:47', 0),
(255, '196.191.61.152', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 11:41:54', 1),
(256, '196.189.127.63', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'merontesfaymit@gmail.com', 16, '2024-11-05 11:49:16', 1),
(257, '196.191.61.152', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 11:56:05', 1),
(258, '196.191.223.156', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-05 12:24:03', 1),
(259, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'shemsusamrawit@gmail.com', 17, '2024-11-05 12:25:14', 1),
(260, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'shemsusamrawit@gmail.com', NULL, '2024-11-05 12:31:56', 0),
(261, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'shemsusamrawit@gmail.com', 17, '2024-11-05 12:35:25', 1),
(262, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'shemsusamrawit@gmail.com', 17, '2024-11-05 12:35:59', 1),
(263, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'shemsusamrawit@gmail.com', 17, '2024-11-05 12:36:13', 1),
(264, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 12:36:46', 1),
(265, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 12:37:08', 1),
(266, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'berugonfa5@gmail.com', NULL, '2024-11-05 12:39:07', 0),
(267, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 12:39:13', 1),
(268, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-05 12:39:56', 1),
(269, '196.191.61.186', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-05 12:43:56', 1),
(270, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 12:48:52', 1),
(271, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-05 13:06:58', 1),
(272, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 13:07:14', 1),
(273, '196.189.144.9', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 13:59:40', 1),
(274, '196.191.221.166', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-05 14:32:31', 1),
(275, '196.188.115.249', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-05 14:33:06', 1),
(276, '196.188.115.249', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-05 14:36:29', 1),
(277, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-05 14:37:55', 1),
(278, '196.188.115.255', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_6 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.6 Mobile/15E148 Safari/604.1 Edg/130.0.0.0', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-05 14:47:21', 1),
(279, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/70.0.3538.102 Safari/537.36 Edge/18.18362', 'email_password', 'merontesfaymit@gmail.com', 16, '2024-11-05 15:30:14', 1),
(280, '196.188.115.249', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-05 15:32:00', 1),
(281, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-05 15:35:43', 1),
(282, '196.189.127.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-05 15:38:23', 1),
(283, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'abrhagebresenbet398@gmail.com', 18, '2024-11-05 15:38:47', 1),
(284, '196.191.61.186', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-05 15:44:57', 1),
(285, '196.189.127.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-05 15:51:20', 1),
(286, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'abrhagebresenbet398@gmail.com', 18, '2024-11-05 16:03:14', 1),
(287, '196.189.144.9', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 16:06:11', 1),
(288, '196.189.144.9', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-05 16:14:09', 1),
(289, '196.189.144.9', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 16:14:47', 1),
(290, '196.189.144.9', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-05 16:16:16', 1),
(291, '196.189.144.9', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'abrhagebresenbet398@gmail.com', 18, '2024-11-05 16:27:33', 1),
(292, '196.189.144.9', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36 EdgA/130.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 16:37:36', 1),
(293, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt719@gmail.com', NULL, '2024-11-05 16:46:58', 0),
(294, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'legesekisanet@gmail.com', 20, '2024-11-05 16:48:36', 1),
(295, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'legesekisanet@gmail.com', 20, '2024-11-05 16:55:28', 1),
(296, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-05 17:01:35', 1),
(297, '196.189.144.9', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-05 18:03:30', 1),
(298, '196.189.145.250', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-06 03:57:27', 1),
(299, '196.190.61.147', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-06 07:48:21', 1),
(300, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'abrhagebresenbet398@gmail.com', 18, '2024-11-06 08:41:26', 1),
(301, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-06 09:01:26', 1),
(302, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'john.yibrah@gmail.com', 21, '2024-11-06 09:04:52', 1),
(303, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'john.yibrah@gmail.com', 21, '2024-11-06 09:14:36', 1),
(304, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'berugonfa5@gmail.com', NULL, '2024-11-06 09:33:01', 0),
(305, '196.189.127.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-06 09:33:06', 1),
(306, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'berugonfa5@gmail.com', NULL, '2024-11-06 09:33:13', 0),
(307, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-06 09:34:40', 1),
(308, '196.190.62.22', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-06 09:35:06', 1),
(309, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'hannaseifuafework@gmail.com', 14, '2024-11-06 09:35:35', 1),
(310, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-06 09:46:02', 1),
(311, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-06 09:47:47', 1),
(312, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/70.0.3538.102 Safari/537.36 Edge/18.18362', 'email_password', 'merontesfay@gmail.com', NULL, '2024-11-06 10:07:31', 0),
(313, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/70.0.3538.102 Safari/537.36 Edge/18.18362', 'email_password', 'merontesfaymit@gmail.com', 16, '2024-11-06 10:08:06', 1),
(314, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-06 10:12:11', 1),
(315, '196.190.52.10', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-06 10:52:01', 1),
(316, '196.190.52.10', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-06 10:52:27', 1),
(317, '196.190.52.10', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-06 10:52:55', 1),
(318, '196.190.52.10', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-06 11:04:13', 1),
(319, '196.190.52.10', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-06 11:04:29', 1),
(320, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-06 11:10:13', 1),
(321, '196.189.127.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-06 11:48:36', 1),
(322, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'merontesfaymit@gmail.com', 16, '2024-11-06 11:48:57', 1),
(323, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'merontesfaymit@gmail.com', 16, '2024-11-06 11:49:16', 1),
(324, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-06 11:52:10', 1),
(325, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'john.yibrah@gmail.com', 21, '2024-11-06 11:53:17', 1),
(326, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt719@gmail.com', NULL, '2024-11-06 11:55:43', 0),
(327, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt719@gmail.com', NULL, '2024-11-06 11:56:07', 0),
(328, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-06 11:56:32', 1),
(329, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-06 12:31:37', 1),
(330, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-06 12:31:44', 1),
(331, '196.190.61.147', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-06 13:36:46', 1),
(332, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-06 13:48:10', 1),
(333, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-06 14:03:37', 1),
(334, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'legesekisanet@GMAIL.COM', 20, '2024-11-06 14:16:58', 1),
(335, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-06 14:17:37', 1),
(336, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-06 14:30:29', 1),
(337, '196.191.223.82', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5.1 Mobile/21F90 Safari/604.1', 'email_password', 'shemsusamrawit@gmail.com', NULL, '2024-11-06 14:41:50', 0),
(338, '196.191.223.82', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5.1 Mobile/21F90 Safari/604.1', 'email_password', 'shemsusamrawit@gmail.com', NULL, '2024-11-06 14:42:00', 0),
(339, '196.191.223.82', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5.1 Mobile/21F90 Safari/604.1', 'email_password', 'shemsusamrawit@gmail.com', 17, '2024-11-06 14:42:11', 1),
(340, '196.189.127.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-06 15:50:31', 1),
(341, '196.190.62.193', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-06 16:14:15', 1),
(342, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'legesekisanet@GMAIL.COM', 20, '2024-11-06 16:20:13', 1),
(343, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-06 16:28:23', 1),
(344, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-06 17:00:46', 1),
(345, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-06 17:12:10', 1),
(346, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-06 18:36:41', 1),
(347, '196.190.62.193', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-06 20:03:09', 1),
(348, '196.190.62.193', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-06 20:42:04', 1),
(349, '196.191.223.34', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-07 04:51:10', 1),
(350, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'john.yibrah@gmail.com', 21, '2024-11-07 08:24:54', 1),
(351, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'abrhagebresenbet398@gmail.com', 18, '2024-11-07 08:47:12', 1),
(352, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-07 08:52:52', 1),
(353, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-07 09:04:06', 1),
(354, '196.190.62.76', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-07 09:06:34', 1),
(355, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'legesekisanet@GMAIL.COM', 20, '2024-11-07 09:33:11', 1),
(356, '196.190.62.76', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-07 09:44:34', 1),
(357, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-07 10:19:08', 1),
(358, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-07 10:52:07', 1),
(359, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'merontesfaymit@gmail.com', 16, '2024-11-07 12:21:19', 1),
(360, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'merontesfaymit@gmail.com', 16, '2024-11-07 12:21:20', 1),
(361, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-07 12:54:03', 1),
(362, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'legesekisanet@GMAIL.COM', 20, '2024-11-07 14:06:12', 1),
(363, '196.190.62.76', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-07 14:26:43', 1),
(364, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-07 14:27:41', 1),
(365, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-07 14:38:55', 1),
(366, '196.188.115.249', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36 OPR/114.0.0.0 (Edition Campaign 34)', 'email_password', 'it@tekhaftrading.com', NULL, '2024-11-07 15:00:34', 0),
(367, '196.188.115.249', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36 OPR/114.0.0.0 (Edition Campaign 34)', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-07 15:00:52', 1),
(368, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'hannaseifuafework@gmail.com', 14, '2024-11-07 15:26:14', 1),
(369, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-07 15:31:32', 1),
(370, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-07 15:50:15', 1),
(371, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-07 15:52:46', 1),
(372, '196.191.221.145', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-07 17:42:08', 1),
(373, '196.191.221.227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-07 20:48:46', 1),
(374, '196.189.144.138', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-08 05:54:33', 1),
(375, '196.189.144.64', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-08 08:04:20', 1),
(376, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-08 08:26:17', 1),
(377, '196.189.144.78', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-08 08:30:14', 1),
(378, '196.190.90.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-08 09:27:35', 1),
(379, '196.190.90.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-08 09:40:58', 1),
(380, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'abrhagebresenbet398@gmail.com', 18, '2024-11-08 09:41:53', 1),
(381, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-08 10:19:36', 1),
(382, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-08 10:33:39', 1),
(383, '196.191.61.177', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-08 12:13:12', 1),
(384, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-08 13:37:00', 1),
(385, '196.190.90.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'marketing@tekhaftrading.com', 15, '2024-11-08 14:11:23', 1),
(386, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36 OPR/114.0.0.0 (Edition Campaign 34)', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-08 15:40:59', 1),
(387, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'marketing@tekhaftrading.com', NULL, '2024-11-08 16:10:22', 0),
(388, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'marketing@tekhaftrading.com', 15, '2024-11-08 16:15:49', 1),
(389, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'marketing@tekhaftrading.com', 15, '2024-11-08 16:22:57', 1),
(390, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-08 16:44:40', 1),
(391, '196.191.221.253', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-08 20:57:03', 1),
(392, '196.191.221.253', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-08 22:39:22', 1),
(393, '196.190.61.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-09 08:20:49', 1),
(394, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'abrhagebresenbet398@gmail.com', 18, '2024-11-09 08:46:07', 1),
(395, '196.190.60.183', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-09 08:52:26', 1),
(396, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'hannaseifuafework@gmail.com', 14, '2024-11-09 09:09:47', 1),
(397, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'john.yibrah@gmail.com', 21, '2024-11-09 09:10:13', 1),
(398, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-09 09:14:18', 1),
(399, '196.190.60.183', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-09 09:44:33', 1),
(400, '196.191.61.206', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-09 10:25:21', 1),
(401, '196.190.60.50', 'Mozilla/5.0 (Linux; Android 13; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.6723.107 Mobile Safari/537.36', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-09 10:25:40', 1),
(402, '196.191.60.110', 'Mozilla/5.0 (Linux; Android 14; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.6723.106 Mobile Safari/537.36', 'email_password', 'hannaseifuafework@gmail.com', 14, '2024-11-09 10:25:48', 1),
(403, '196.189.145.167', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-09 10:25:53', 1),
(404, '196.189.145.60', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-09 10:26:07', 1),
(405, '196.189.145.60', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-09 10:26:08', 1),
(406, '196.190.60.128', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'merontesfaymit@gmail.com', 16, '2024-11-09 10:26:08', 1),
(407, '196.190.60.255', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'berugonfa5@gmail.com', NULL, '2024-11-09 10:27:08', 0),
(408, '196.190.60.255', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-09 10:27:28', 1),
(409, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-09 11:29:28', 1),
(410, '196.190.60.128', 'Mozilla/5.0 (Linux; Android 13; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.6723.86 Mobile Safari/537.36', 'email_password', 'merontesfaymit@gmail.com', 16, '2024-11-09 16:10:27', 1),
(411, '196.190.62.36', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-10 03:37:34', 1),
(412, '196.189.127.91', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36 EdgA/130.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-10 06:45:49', 1),
(413, '196.189.144.250', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-10 18:51:35', 1),
(414, '196.188.34.170', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'marketing@tekhaftrading.com', 15, '2024-11-10 19:28:51', 1),
(415, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-11 08:32:09', 1),
(416, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-11 08:32:17', 1),
(417, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-11 09:16:31', 1),
(418, '196.189.127.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'danieltwwelde22@gmail.com', 8, '2024-11-11 09:59:20', 1),
(419, '196.188.115.249', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-11 10:01:52', 1),
(420, '196.189.127.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-11 10:04:26', 1),
(421, '196.189.145.74', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'berugonfa5@gmail.com', NULL, '2024-11-11 10:04:41', 0),
(422, '196.189.145.74', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'berugonfa5@gmail.com', NULL, '2024-11-11 10:04:41', 0),
(423, '196.189.145.74', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'berugonfa5@gmail.com', NULL, '2024-11-11 10:05:05', 0),
(424, '196.189.145.74', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-11 10:05:34', 1),
(425, '196.189.127.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-11 10:05:42', 1),
(426, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-11 10:29:20', 1),
(427, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'hannaseifuafework@gmail.com', 14, '2024-11-11 10:31:36', 1),
(428, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'danieltwwelde22@gmail.com', 8, '2024-11-11 10:37:58', 1),
(429, '196.189.127.23', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36 EdgA/130.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-11 10:39:27', 1),
(430, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'danieltwwelde22@gmail.com', 8, '2024-11-11 10:40:14', 1),
(431, '196.189.127.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'danieltwwelde22@gmail.com', 8, '2024-11-11 10:43:14', 1),
(432, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-11 10:44:29', 1),
(433, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'shemsusamrawit@gmail.com', 17, '2024-11-11 10:47:46', 1),
(434, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-11 10:56:58', 1),
(435, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-11 11:01:08', 1),
(436, '196.189.127.158', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-11 11:05:16', 1),
(437, '196.188.115.249', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-11 11:08:14', 1),
(438, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'abrhagebresenbet398@gmail.com', 18, '2024-11-11 11:45:26', 1),
(439, '196.189.127.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'netsanetmanasbot@gmail.com', 22, '2024-11-11 12:30:07', 1),
(440, '196.189.127.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-11 12:31:49', 1),
(441, '196.189.127.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'gizmanzem@gmail.com', 23, '2024-11-11 12:39:07', 1),
(442, '196.189.127.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-11 12:39:52', 1),
(443, '196.189.127.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'gizmanzem@gmail.com', 23, '2024-11-11 12:53:34', 1),
(444, '196.189.127.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-11 13:51:07', 1),
(445, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-11 14:09:09', 1),
(446, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-11 14:18:33', 1),
(447, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'danieltwwelde22@gmail.com', 8, '2024-11-11 14:19:43', 1),
(448, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-11 14:25:36', 1),
(449, '196.191.61.240', 'Mozilla/5.0 (Linux; Android 14; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.6723.107 Mobile Safari/537.36', 'email_password', 'Gizmanzem@gmail.com', 23, '2024-11-11 15:04:00', 1),
(450, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'gizmanzem@gmail.com', 23, '2024-11-11 15:10:42', 1),
(451, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanet@gmail.com', NULL, '2024-11-11 15:19:47', 0),
(452, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanet@gmail.com', NULL, '2024-11-11 15:20:08', 0),
(453, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', NULL, '2024-11-11 15:20:48', 0),
(454, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', NULL, '2024-11-11 15:21:21', 0),
(455, '196.189.127.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-11 15:23:31', 1),
(456, '196.189.127.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'netsanetmanasbot@gmail.com', 22, '2024-11-11 15:24:49', 1),
(457, '196.189.127.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'netsanetmanasbot@gmail.com', NULL, '2024-11-11 15:25:57', 0),
(458, '196.189.127.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'netsanetmanasbot@gmail.com', 22, '2024-11-11 15:26:34', 1),
(459, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', 22, '2024-11-11 15:31:03', 1),
(460, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-11 15:33:02', 1),
(461, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-11 15:33:47', 1),
(462, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'hannaseifuafework@gmail.com', 14, '2024-11-11 15:34:03', 1),
(463, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'abrhagebresenbet398@gmail.com', 18, '2024-11-11 16:40:39', 1),
(464, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-11 16:48:39', 1),
(465, '196.189.127.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-11 17:07:35', 1),
(466, '196.189.127.226', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-11 17:31:06', 1),
(467, '196.189.127.44', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-11 18:35:14', 1),
(468, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-12 08:35:06', 1),
(469, '196.189.145.182', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-12 08:59:13', 1),
(470, '196.189.145.182', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-12 09:20:53', 1),
(471, '196.189.127.103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-12 09:23:12', 1);
INSERT INTO `auth_logins` (`id`, `ip_address`, `user_agent`, `id_type`, `identifier`, `user_id`, `date`, `success`) VALUES
(472, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'shemsusamrawit@gmail.com', 17, '2024-11-12 09:51:31', 1),
(473, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-12 10:14:24', 1),
(474, '196.189.127.103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-12 10:51:28', 1),
(475, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-12 11:03:29', 1),
(476, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'hannaseifuafework@gmail.com', 14, '2024-11-12 14:47:24', 1),
(477, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-12 14:58:18', 1),
(478, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-12 15:21:11', 1),
(479, '196.189.145.182', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-12 18:21:39', 1),
(480, '196.190.62.197', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-12 23:39:31', 1),
(481, '196.190.90.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36 EdgA/130.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-13 07:50:56', 1),
(482, '196.188.115.249', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'abrhagebresenbet398@gmail.com', 18, '2024-11-13 09:23:41', 1),
(483, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', NULL, '2024-11-13 09:33:57', 0),
(484, '196.189.127.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-13 10:09:27', 1),
(485, '196.190.60.193', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-13 10:21:56', 1),
(486, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-13 10:42:05', 1),
(487, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-13 11:08:33', 1),
(488, '196.188.115.249', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', NULL, '2024-11-13 11:13:15', 0),
(489, '196.188.115.249', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', NULL, '2024-11-13 11:13:51', 0),
(490, '196.188.115.249', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', NULL, '2024-11-13 11:14:21', 0),
(491, '196.188.115.249', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', 22, '2024-11-13 11:15:15', 1),
(492, '196.189.145.219', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-13 12:26:26', 1),
(493, '196.189.127.225', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-13 13:56:06', 1),
(494, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-13 13:57:28', 1),
(495, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-13 14:02:22', 1),
(496, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-13 14:11:04', 1),
(497, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-13 14:12:16', 1),
(498, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-13 14:25:46', 1),
(499, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', 22, '2024-11-13 15:06:37', 1),
(500, '196.189.127.225', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-13 15:11:44', 1),
(501, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-13 16:10:16', 1),
(502, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-13 16:24:04', 1),
(503, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', NULL, '2024-11-13 17:35:08', 0),
(504, '196.190.62.158', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-13 17:53:06', 1),
(505, '196.189.127.225', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36 EdgA/130.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-13 18:14:49', 1),
(506, '196.189.127.225', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36 EdgA/130.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-13 21:22:44', 1),
(507, '196.189.127.225', 'Mozilla/5.0 (Android 14; Mobile; rv:132.0) Gecko/132.0 Firefox/132.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-13 21:27:18', 1),
(508, '196.189.127.225', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-13 21:29:59', 1),
(509, '196.190.62.158', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-14 08:50:05', 1),
(510, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-14 09:17:59', 1),
(511, '196.189.127.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-14 09:37:50', 1),
(512, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', 22, '2024-11-14 09:42:58', 1),
(513, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'john.yibrah@gmail.com', 21, '2024-11-14 10:13:08', 1),
(514, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'shemsusamrawit@gmail.com', 17, '2024-11-14 10:37:50', 1),
(515, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-14 11:33:23', 1),
(516, '196.190.90.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-14 11:35:49', 1),
(517, '196.189.127.10', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-14 11:57:12', 1),
(518, '196.190.90.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'rmulu5634@gmail.com', 24, '2024-11-14 14:26:33', 1),
(519, '196.190.90.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-14 14:31:49', 1),
(520, '196.190.62.158', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-14 14:46:48', 1),
(521, '196.190.61.251', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-14 15:17:47', 1),
(522, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'rmulu5634@gmail.com', 24, '2024-11-14 16:39:18', 1),
(523, '196.191.61.148', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-14 17:38:17', 1),
(524, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-14 17:38:33', 1),
(525, '196.190.90.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-14 18:37:48', 1),
(526, '196.189.145.113', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-15 07:56:34', 1),
(527, '196.190.62.158', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-15 08:41:39', 1),
(528, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', NULL, '2024-11-15 09:06:04', 0),
(529, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', NULL, '2024-11-15 09:06:04', 0),
(530, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', NULL, '2024-11-15 09:06:30', 0),
(531, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', NULL, '2024-11-15 09:08:39', 0),
(532, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-15 09:18:56', 1),
(533, '196.189.127.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-15 09:28:06', 1),
(534, '196.191.61.30', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'berugonfa5@gmail.com', NULL, '2024-11-15 09:33:28', 0),
(535, '196.191.61.30', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-15 09:33:58', 1),
(536, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-15 09:38:00', 1),
(537, '196.189.145.152', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-15 11:02:14', 1),
(538, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', NULL, '2024-11-15 11:17:54', 0),
(539, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', NULL, '2024-11-15 11:18:13', 0),
(540, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-15 11:18:59', 1),
(541, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-15 11:27:46', 1),
(542, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-15 12:14:09', 1),
(543, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-15 14:27:11', 1),
(544, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-15 14:33:04', 1),
(545, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-15 14:34:31', 1),
(546, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', NULL, '2024-11-15 15:25:26', 0),
(547, '196.190.62.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-15 15:27:33', 1),
(548, '196.191.223.20', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-15 15:28:57', 1),
(549, '196.191.223.20', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-15 15:29:10', 1),
(550, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-15 15:44:51', 1),
(551, '196.190.62.101', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-15 17:26:29', 1),
(552, '196.191.61.53', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-15 17:52:08', 1),
(553, '196.191.61.81', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5.1 Mobile/21F90 Safari/604.1', 'email_password', 'shemsusamrawit@gmail.com', 17, '2024-11-15 22:01:30', 1),
(554, '196.189.144.26', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-16 04:00:09', 1),
(555, '196.191.60.247', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5.1 Mobile/21F90 Safari/604.1', 'email_password', 'shemsusamrawit@gmail.com', 17, '2024-11-16 07:09:46', 1),
(556, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', 22, '2024-11-16 08:43:32', 1),
(557, '196.191.61.53', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-16 08:52:14', 1),
(558, '196.189.127.21', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-16 09:20:11', 1),
(559, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'shemsusamrawit@gmail.com', 17, '2024-11-16 09:47:33', 1),
(560, '196.189.127.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-16 10:01:53', 1),
(561, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-16 10:24:59', 1),
(562, '196.191.60.247', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Mobile/15E148 Safari/604.1', 'email_password', 'shemsusamrawit@gmail.com', 17, '2024-11-16 10:39:46', 1),
(563, '196.189.127.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-16 11:29:56', 1),
(564, '196.189.127.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-16 11:31:53', 1),
(565, '196.189.127.16', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-16 11:47:53', 1),
(566, '196.190.61.206', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-16 12:00:41', 1),
(567, '196.191.60.153', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', NULL, '2024-11-16 12:08:08', 0),
(568, '196.191.60.153', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', NULL, '2024-11-16 12:08:26', 0),
(569, '196.191.60.153', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', NULL, '2024-11-16 12:09:22', 0),
(570, '196.191.60.153', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-16 12:09:45', 1),
(571, '196.189.127.21', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-16 12:21:27', 1),
(572, '196.190.62.79', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-16 13:26:25', 1),
(573, '196.191.61.53', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-16 15:18:57', 1),
(574, '196.191.61.53', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-16 15:18:58', 1),
(575, '196.190.60.115', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-16 15:41:36', 1),
(576, '196.190.62.79', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-16 16:32:51', 1),
(577, '196.190.62.79', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-16 16:34:21', 1),
(578, '196.189.144.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-17 07:49:16', 1),
(579, '196.189.144.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-17 14:38:43', 1),
(580, '196.190.62.28', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-17 14:53:12', 1),
(581, '196.189.144.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-17 18:14:11', 1),
(582, '196.191.61.201', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-18 07:09:49', 1),
(583, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'marketing@tekhaftrading.com', 15, '2024-11-18 09:02:55', 1),
(584, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', NULL, '2024-11-18 09:07:05', 0),
(585, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', 22, '2024-11-18 09:07:48', 1),
(586, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-18 09:10:35', 1),
(587, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'shemsusamrawit@gmail.com', 17, '2024-11-18 09:25:19', 1),
(588, '196.189.144.139', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-18 09:26:26', 1),
(589, '196.189.144.139', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-18 09:44:09', 1),
(590, '196.189.144.139', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-18 09:52:05', 1),
(591, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-18 09:57:30', 1),
(592, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-18 11:30:23', 1),
(593, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', 22, '2024-11-18 11:38:57', 1),
(594, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'abrhagebresenbet398@gmail.com', 18, '2024-11-18 11:42:05', 1),
(595, '196.190.60.168', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-18 11:49:39', 1),
(596, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'hannaseifuafework@gmail.com', 14, '2024-11-18 11:52:20', 1),
(597, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'shemsusamrawit@gmail.com', 17, '2024-11-18 11:54:20', 1),
(598, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-18 11:59:24', 1),
(599, '196.190.60.168', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-18 11:59:55', 1),
(600, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-18 12:01:48', 1),
(601, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-18 12:04:12', 1),
(602, '196.190.62.185', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'Gizmanzem@gmail.com', NULL, '2024-11-18 12:22:02', 0),
(603, '196.190.62.185', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'Gizmanzem@gmail.com', 23, '2024-11-18 12:22:37', 1),
(604, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-18 12:23:20', 1),
(605, '196.190.62.208', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-18 12:45:29', 1),
(606, '196.191.61.201', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-18 13:11:51', 1),
(607, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-18 14:03:50', 1),
(608, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-18 14:17:13', 1),
(609, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-18 14:28:47', 1),
(610, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', 22, '2024-11-18 14:29:18', 1),
(611, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-18 15:54:57', 1),
(612, '196.189.127.181', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'marketing@tekhaftrading.com', 15, '2024-11-18 16:24:16', 1),
(613, '196.189.144.233', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-18 18:33:40', 1),
(614, '196.191.61.201', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'john.yibrah@gmail.com', 21, '2024-11-18 20:14:54', 1),
(615, '197.156.107.28', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-18 22:31:23', 1),
(616, '196.191.61.201', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-19 05:37:37', 1),
(617, '196.191.60.213', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-19 06:47:24', 1),
(618, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', 22, '2024-11-19 08:48:56', 1),
(619, '196.188.115.249', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'john.yibrah@gmail.com', 21, '2024-11-19 09:14:32', 1),
(620, '196.190.61.174', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5.1 Mobile/21F90 Safari/604.1', 'email_password', 'shemsusamrawit@gmail.com', 17, '2024-11-19 09:59:20', 1),
(621, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-19 10:09:56', 1),
(622, '196.191.61.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-19 10:23:02', 1),
(623, '196.191.61.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-19 10:33:21', 1),
(624, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-19 11:08:30', 1),
(625, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-19 11:55:34', 1),
(626, '196.191.61.104', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-19 12:02:09', 1),
(627, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-19 12:22:21', 1),
(628, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-19 12:22:21', 1),
(629, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-19 13:18:35', 1),
(630, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-19 13:48:06', 1),
(631, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-19 13:56:59', 1),
(632, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'hannaseifuafework@gmail.com', 14, '2024-11-19 14:05:58', 1),
(633, '196.189.127.86', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-19 14:22:27', 1),
(634, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'merontesfaymit@gmail.com', 16, '2024-11-19 14:41:25', 1),
(635, '196.188.115.249', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-19 14:44:16', 1),
(636, '196.189.145.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-19 16:50:56', 1),
(637, '196.189.145.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-19 16:50:56', 1),
(638, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-19 18:13:25', 1),
(639, '196.189.145.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-20 03:00:21', 1),
(640, '196.189.145.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-20 08:36:47', 1),
(641, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-20 09:10:57', 1),
(642, '196.190.62.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-20 09:35:45', 1),
(643, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'danieltwwelde22@gmail.com', 8, '2024-11-20 09:49:45', 1),
(644, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36 Edg/130.0.0.0', 'email_password', 'danieltwwelde22@gmail.com', 8, '2024-11-20 09:56:29', 1),
(645, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-20 10:41:22', 1),
(646, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'merontesfaymit@gmail.com', 16, '2024-11-20 10:50:03', 1),
(647, '196.191.61.246', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-20 11:04:14', 1),
(648, '196.191.60.252', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-20 12:11:11', 1),
(649, '196.191.60.65', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36 EdgA/130.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-20 12:14:47', 1),
(650, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'john.yibrah@gmail.com', 21, '2024-11-20 12:15:39', 1),
(651, '196.191.60.65', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36 EdgA/130.0.0.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-20 12:21:02', 1),
(652, '196.191.61.47', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'Gizmanzem@gmail.com', 23, '2024-11-20 12:29:47', 1),
(653, '196.191.60.65', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-20 12:44:17', 1),
(654, '196.191.60.65', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'marketing@tekhaftrading.com', 15, '2024-11-20 12:44:58', 1),
(655, '196.191.60.65', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-20 13:15:19', 1),
(656, '196.191.61.235', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'john.yibrah@gmail.com', 21, '2024-11-20 18:53:49', 1),
(657, '196.190.62.234', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'marketing@tekhaftrading.com', 15, '2024-11-20 22:05:00', 1),
(658, '196.189.127.214', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-21 06:31:24', 1),
(659, '196.189.145.97', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-21 08:44:49', 1),
(660, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-21 08:58:11', 1),
(661, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-21 09:25:49', 1),
(662, '196.191.61.157', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'marketing@tekhaftrading.com', 15, '2024-11-21 09:30:01', 1),
(663, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', NULL, '2024-11-21 09:31:28', 0),
(664, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', 22, '2024-11-21 09:31:59', 1),
(665, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-21 09:41:10', 1),
(666, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'merontesfaymit@gmail.com', 16, '2024-11-21 10:43:13', 1),
(667, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'merontesfaymit@gmail.com', 16, '2024-11-21 10:43:13', 1),
(668, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-21 10:44:02', 1),
(669, '196.189.127.22', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'Gizmanzem@gmail.com', 23, '2024-11-21 11:17:57', 1),
(670, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'john.yibrah@gmail.com', 21, '2024-11-21 11:50:17', 1),
(671, '196.189.145.97', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-21 12:49:37', 1),
(672, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'berugonfa5@gmail.com', 11, '2024-11-21 13:57:05', 1),
(673, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'merontesfaymit@gmail.com', 16, '2024-11-21 14:00:54', 1),
(674, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-21 14:08:03', 1),
(675, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-21 15:22:08', 1),
(676, '196.190.62.33', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-21 16:27:10', 1),
(677, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'it@tekhaftrading.com', 12, '2024-11-21 16:27:23', 1),
(678, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-21 16:57:58', 1),
(679, '196.189.145.97', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-21 18:09:50', 1),
(680, '196.191.61.143', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-21 20:54:47', 1),
(681, '196.189.145.182', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-22 08:50:59', 1),
(682, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-22 09:01:18', 1),
(683, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-22 09:03:54', 1),
(684, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'kirosbokre6@gmail.com', 7, '2024-11-22 10:07:10', 1),
(685, '196.190.62.189', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-22 10:30:23', 1),
(686, '196.190.62.189', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36', 'email_password', 'dagimt713@gmail.com', 19, '2024-11-22 10:30:23', 1),
(687, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', NULL, '2024-11-22 11:52:31', 0),
(688, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', 22, '2024-11-22 11:53:04', 1),
(689, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-22 12:11:31', 1),
(690, '196.190.62.127', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'yididyafantahun@gmail.com', 13, '2024-11-22 12:20:29', 1),
(691, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'shemsusamrawit@gmail.com', 17, '2024-11-22 12:20:45', 1),
(692, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'abrhagebresenbet398@gmail.com', 18, '2024-11-22 14:01:08', 1),
(693, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'email_password', 'netsanetmanasbot@gmail.com', 22, '2024-11-22 14:33:44', 1),
(694, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'hannaseifuafework@gmail.com', 14, '2024-11-22 14:47:26', 1),
(695, '196.191.60.182', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-22 15:13:48', 1),
(696, '196.189.145.59', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'john.yibrah@gmail.com', 21, '2024-11-22 15:18:31', 1),
(697, '196.188.115.255', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0', 'email_password', 'binyamgetachew27@gmail.com', 10, '2024-11-22 15:43:17', 1),
(698, '196.189.145.59', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-22 15:53:35', 1),
(699, '196.189.145.59', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36', 'email_password', 'biniamdebessay@gmail.com', 1, '2024-11-22 17:37:35', 1),
(700, '196.191.61.254', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-11-22 17:39:06', 1),
(701, '196.191.61.254', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36', 'email_password', 'yitmengistu@gmail.com', 5, '2024-11-22 17:48:53', 1),
(702, '196.190.62.43', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'email_password', 'fevenmulualem580@gmail.com', 6, '2024-11-22 18:38:10', 1);

-- --------------------------------------------------------

--
-- Table structure for table `auth_permissions_users`
--

CREATE TABLE `auth_permissions_users` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `permission` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

CREATE TABLE `auth_remember_tokens` (
  `id` int(11) UNSIGNED NOT NULL,
  `selector` varchar(255) NOT NULL,
  `hashedValidator` varchar(255) NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `expires` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auth_token_logins`
--

CREATE TABLE `auth_token_logins` (
  `id` int(11) UNSIGNED NOT NULL,
  `ip_address` varchar(255) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `id_type` varchar(255) NOT NULL,
  `identifier` varchar(255) NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `date` datetime NOT NULL,
  `success` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(10) NOT NULL,
  `brandname` varchar(255) DEFAULT NULL,
  `brandstatus` int(10) DEFAULT NULL,
  `accountid` int(10) DEFAULT NULL,
  `userid` int(10) DEFAULT NULL,
  `categoryid` int(10) DEFAULT NULL,
  `createdat` datetime DEFAULT NULL,
  `updatedat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cash_register_machine`
--

CREATE TABLE `cash_register_machine` (
  `id` int(10) NOT NULL,
  `accountid` int(10) DEFAULT NULL,
  `userid` int(10) DEFAULT NULL,
  `clientid` int(10) DEFAULT NULL,
  `taxcenterid` int(10) DEFAULT NULL,
  `mrcnumber` varchar(255) DEFAULT NULL,
  `mrcdescriptions` mediumtext DEFAULT NULL,
  `mrcserialnumber` varchar(255) DEFAULT NULL,
  `mrcterminaltype` varchar(255) DEFAULT NULL,
  `mrcterminalnumber` varchar(255) DEFAULT NULL,
  `mrcmake` varchar(255) DEFAULT NULL,
  `mrcmodel` varchar(255) DEFAULT NULL,
  `totalnumberofreset` varchar(255) DEFAULT NULL,
  `mrctype` varchar(255) DEFAULT NULL,
  `lastmrcservicedate` datetime DEFAULT NULL,
  `lastphysicalreceiptnumber` varchar(255) DEFAULT NULL,
  `lastdailyzreportnumber` varchar(255) DEFAULT NULL,
  `lastrefundreceiptnumber` varchar(255) DEFAULT NULL,
  `lastprogrammemoryversion` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `isdeleted` int(10) NOT NULL DEFAULT 0,
  `deletedat` datetime DEFAULT NULL,
  `createdat` datetime DEFAULT NULL,
  `updatedat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `cash_register_machine`
--

INSERT INTO `cash_register_machine` (`id`, `accountid`, `userid`, `clientid`, `taxcenterid`, `mrcnumber`, `mrcdescriptions`, `mrcserialnumber`, `mrcterminaltype`, `mrcterminalnumber`, `mrcmake`, `mrcmodel`, `totalnumberofreset`, `mrctype`, `lastmrcservicedate`, `lastphysicalreceiptnumber`, `lastdailyzreportnumber`, `lastrefundreceiptnumber`, `lastprogrammemoryversion`, `notes`, `isdeleted`, `deletedat`, `createdat`, `updatedat`) VALUES
(19, 29, NULL, 425, NULL, 'BEN0003660', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2018-09-01 00:00:00', NULL, '1', NULL, NULL, NULL, 0, NULL, NULL, '2018-12-03 05:24:53'),
(20, 124, NULL, 1485, NULL, 'BEB000001', 'BEB000001', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2018-09-07 00:00:00', NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2018-09-07 02:38:14');

-- --------------------------------------------------------

--
-- Table structure for table `cash_register_machine_services`
--

CREATE TABLE `cash_register_machine_services` (
  `id` int(10) NOT NULL,
  `mrcid` int(10) DEFAULT NULL,
  `accountid` int(11) DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `servicetype` varchar(255) DEFAULT NULL,
  `servicestartat` datetime DEFAULT NULL,
  `serviceendat` date DEFAULT NULL,
  `nextserviceat` date DEFAULT NULL,
  `nextservicealertat` date DEFAULT NULL,
  `nextserviceremindbefore` int(10) NOT NULL DEFAULT 5,
  `ercareportreferencenumber` varchar(255) DEFAULT NULL,
  `ercareportat` datetime DEFAULT NULL,
  `isdeleted` int(10) DEFAULT NULL,
  `deletedat` datetime DEFAULT NULL,
  `createdat` datetime DEFAULT NULL,
  `updatedat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `categoryname` varchar(255) NOT NULL,
  `description` mediumtext DEFAULT NULL,
  `type` int(10) NOT NULL DEFAULT 2,
  `accountid` int(10) UNSIGNED DEFAULT NULL,
  `userid` int(10) UNSIGNED DEFAULT NULL,
  `isdeleted` int(10) UNSIGNED DEFAULT 0,
  `deletedat` datetime DEFAULT NULL,
  `createdat` datetime DEFAULT NULL,
  `updatedat` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `categoryname`, `description`, `type`, `accountid`, `userid`, `isdeleted`, `deletedat`, `createdat`, `updatedat`) VALUES
(1, 'Furniture', NULL, 0, 1, NULL, 0, NULL, '2024-10-29 23:59:59', '2024-10-29 12:59:59'),
(2, 'Medicine', NULL, 2, 1, NULL, 0, NULL, '2024-10-29 23:59:59', '2024-10-29 12:59:59');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(10) UNSIGNED NOT NULL,
  `hash_id` varchar(255) DEFAULT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `region_id` int(10) DEFAULT NULL,
  `title` varchar(255) NOT NULL DEFAULT '',
  `tin` varchar(100) DEFAULT NULL,
  `vat` varchar(45) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(45) DEFAULT NULL,
  `sub_city` varchar(45) DEFAULT NULL,
  `place` varchar(255) DEFAULT NULL,
  `zone` varchar(255) DEFAULT NULL,
  `wereda` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kebele` varchar(45) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `house_number` varchar(45) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `web` varchar(255) DEFAULT NULL,
  `phone` varchar(45) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `primary_email` varchar(255) DEFAULT NULL,
  `secondary_email` varchar(255) DEFAULT NULL,
  `notes` longtext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `hash_id`, `user_id`, `region_id`, `title`, `tin`, `vat`, `gender`, `address`, `city`, `sub_city`, `place`, `zone`, `wereda`, `kebele`, `house_number`, `web`, `phone`, `contact_person`, `position`, `primary_email`, `secondary_email`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(10, '9f5316ff6c3a541edb', 6, 8, 'Weleda', '', NULL, '', '', '', NULL, 'BUTAJIRA WALETA', '', '', '', NULL, '', '+251 92 685 4528', 'Weleda', 'UNION GM', '', NULL, '', '2024-10-30 11:22:05', '2024-11-03 17:26:40', NULL),
(11, '9f1b070cde5a61a42c', 6, 10, 'Yasin', '', NULL, '', '', '', NULL, 'BUTAJIRA WALETA', '', '', '', NULL, '', '+251 91 627 2305', 'Yasin', 'UNION MECANIZATION', '', NULL, '', '2024-10-30 11:23:05', '2024-11-03 17:26:54', NULL),
(12, '8a9f471ea0523d1531', 6, 8, 'Getu Mola', '', NULL, '', '', '', NULL, 'BUTAJIRA', '', '', '', NULL, '', '+251 94 100 8482', 'Getu Mola', 'AGRICULTURE OFFICE', '', NULL, '', '2024-10-30 11:23:46', '2024-11-03 17:22:46', NULL),
(13, 'b30a6d38b9a72a4d9c', 6, 100, 'YOUSEF BEKELA', '', NULL, '', '', '', NULL, 'BUTAJIRA', '', '', '', NULL, '', '+251 91 167 3092', 'YOUSEF BEKELA', 'ROHEBOTE TORNO GARAGE', '', NULL, 'zone MISERAQ GURAGE 	werda    MISQAN \nTRASHIER 	(HE WANT BUY FOR MAIZE TRASHIER) (2)', '2024-11-01 11:32:03', '2024-11-03 17:27:09', NULL),
(14, '5b528b29ec593814cf', 6, 13, 'AHMED', '', NULL, '', '', '', NULL, 'BUTAJIRA', '', '', '', NULL, '', '+251 91 683 9717', 'AHMED', 'JOB CREATION (GM)', '', NULL, '', '2024-11-01 11:45:44', '2024-11-03 17:19:42', NULL),
(15, 'f267098e43fc18a959', 6, 100, 'SELSHI  CHAKA', '', NULL, '', '', '', NULL, 'BUTAJIRA', '', '', '', NULL, '', '+251 91 216 7117', 'SELSHI  CHAKA', 'AGRICULTURE OFFICE MECANIZATION', '', NULL, '', '2024-11-01 13:10:19', '2024-11-03 17:25:55', NULL),
(16, 'c3a27f7b4a46df49bd', 6, 100, 'AHMED NUR', '', NULL, '', '', '', NULL, 'BUTAJIRA', '', '', '', NULL, '', '+251 91 634 7273', 'AHMED NUR', 'CROP GM', '', NULL, '', '2024-11-01 13:25:21', '2024-11-03 17:20:06', NULL),
(17, 'f285a8a1ba9a3a44ad', 6, 100, 'MULUGETA KEBED', '', NULL, '', '', '', NULL, 'BUTAJIRA', '', '', '', NULL, '', '+251 92 340 7304', 'MULUGETA KEBED', 'DEVELOPEMNT BANK GM', '', NULL, 'HE GIVE ME THE ADDRESS OF THE (3) CUSTOMERS WHO HAVE  COMPLETED DOCUMENT', '2024-11-01 13:35:49', '2024-11-03 17:25:05', NULL),
(18, '74222a9e1a6cff7274', 6, 100, 'KASAHUN GURMESA', '', NULL, '', '', '', NULL, 'BUTAJIRA', '', '', '', NULL, '', '+251 96 142 6648', 'KASAHUN GURMESA', 'AGRICULTURE OFFICE', '', NULL, 'HE GAVE ME (2) CUSTOUMER THAT HAVE IN INTEREST TO BUY', '2024-11-01 13:49:53', '2024-11-03 17:23:13', NULL),
(19, 'd6b461210064863618', 6, 13, 'KASAHUN SHEFERAW', '', NULL, '', '', '', NULL, 'BUTAJIRA', '', '', '', NULL, '', '+251 92 685 4872', 'KASAHUN SHEFERAW', 'Potential ON (DBE) PROCESS', '', NULL, '', '2024-11-01 13:53:47', '2024-11-03 17:23:33', NULL),
(20, '3640731597e7e7d5a0', 6, 13, 'DEREJE CHAKA', '', NULL, '', '', '', NULL, 'Butajira', '', '', '', NULL, '', '+251 91 124 9241', 'DEREJE CHAKA', 'Potential on (DBE) process', '', NULL, '', '2024-11-02 07:51:41', '2024-11-03 17:20:35', NULL),
(21, '25104dba566aa63f24', 6, 13, 'DEJEN ALEMAYEHU', '0037005259', NULL, '', '', '', NULL, 'Butajira', '', '', '', NULL, '', '+251 91 142 3338', 'DEJEN ALEMAYEHU', 'Potential on (DBE) process', '', NULL, '', '2024-11-02 07:57:43', '2024-11-03 17:20:24', NULL),
(22, 'e952228a50323ab1ea', 6, 13, 'Muaze Imeran', '', NULL, '', '', '', NULL, 'Werabe', '', '', '', NULL, '', '+251 92 337 2611', 'Muaze Imeran', 'AGRICULTURE OFFICE  MECANIZATION', '', NULL, '', '2024-11-02 08:00:13', '2024-11-03 17:24:41', NULL),
(23, 'b444e8f52c571bf537', 6, 13, 'MUBERA EMERAN', '', NULL, '', '', '', NULL, 'Werabe', '', '', '', NULL, '', '+251 91 308 6860', 'MUBERA EMERAN', 'AGRICULTURE OFFICE GM', '', NULL, '', '2024-11-02 08:03:09', '2024-11-03 17:24:53', NULL),
(24, '597229c82940936a01', 6, 13, 'SADEQE AHMADIN', '', NULL, '', '', '', NULL, 'Werabe', '', '', '', NULL, '', '+251 92 053 0773', 'SADEQE AHMADIN', 'AGRICULTURE OFFICE DEPUTY', '', NULL, '', '2024-11-02 08:05:52', '2024-11-03 17:25:43', NULL),
(25, '2e7da614f1e34a0092', 6, 13, 'EBRU', '', NULL, '', '', '', NULL, 'Werabe', '', '', '', NULL, '', '+251 91 224 5262', 'EBRU', 'AGRICULTURE OFFICE RESOURS TEAM LEADER', '', NULL, '', '2024-11-02 08:07:45', '2024-11-03 17:21:00', NULL),
(26, '2e7f4c163e82c4d39c', 6, 13, 'ROBA', '', NULL, '', '', '', NULL, 'Werabe', '', '', '', NULL, '', '+251 91 125 2580', 'ROBA', 'INVESTOR', '', NULL, '', '2024-11-02 08:13:31', '2024-11-03 17:25:32', NULL),
(27, '6fe1fee356d74463a9', 6, 13, 'SHEMSEDIN NASIR', '', NULL, '', '', '', NULL, 'Werabe', '', '', '', NULL, '', '+251 91 117 0012', 'SHEMSEDIN NASIR', 'UNION GM', '', NULL, '', '2024-11-02 08:15:27', '2024-11-03 17:26:15', NULL),
(28, 'ffc037ce74fdeb1a67', 6, 13, 'UMOUR ABEDELA', '', NULL, '', '', '', NULL, 'Werabe', '', '', '', NULL, '', '+251 92 637 2402', 'UMOUR ABEDELA', 'UNION MECANIZATION', '', NULL, '', '2024-11-02 08:16:42', '2024-11-03 17:26:27', NULL),
(29, 'f117a0e865772ba2d2', 6, 13, 'MOHAMED FEGESA', '', NULL, '', '', '', NULL, 'Werabe', '', '', '', NULL, '', '+251 91 005 7653', 'MOHAMED FEGESA', 'INVESTMENT OFFICE GM', '', NULL, '', '2024-11-02 11:18:31', '2024-11-03 17:24:30', NULL),
(30, '24c4ebab69f055e8a1', 6, 13, 'MERIYEM KEDIR', '', NULL, '', '', '', NULL, 'Werabe', 'SELETA', '', '', NULL, '', '+251 92 143 7105', 'MERIYEM KEDIR', 'INVESTMENT OFFICE DEPUTY GM', '', NULL, '', '2024-11-02 11:22:29', '2024-11-03 17:24:11', NULL),
(31, '0f98e3d5ff6a703ebf', 6, 13, 'NASIR', '', NULL, '', '', '', NULL, 'Werabe', 'Seleta', 'Werabe', '', NULL, '', '+251 91 774 4898', 'NASIR', 'Broker', '', NULL, '', '2024-11-02 11:27:55', '2024-11-03 17:25:19', NULL),
(32, '8f22a5e74ca746f35a', 6, 13, 'HAIELU TEFERA', '', NULL, '', '', '', NULL, 'SELETA', 'SELETA', 'SELETA', '', NULL, '', '+251 91 289 0896', 'HAIELU TEFERA', 'DEVELOPEMNT BANK GM', '', NULL, '', '2024-11-02 11:31:05', '2024-11-03 17:23:02', NULL),
(33, '075ca0ae5ee4c63392', 6, 13, 'SHEMSEDIN ', '', NULL, '', '', '', NULL, 'werabe ', 'seleta', 'werabe  ', '', NULL, '', '+251 91 317 9429', 'SHEMSEDIN ', 'JOB CREATION GM', '', NULL, '', '2024-11-04 11:18:43', '2024-11-04 11:18:43', NULL),
(34, 'db5071db8b6de876e0', 6, 13, 'HUSSEN ', '', NULL, '', '', 'HOSSANA', NULL, 'HOSSANA', 'seleta ', '', '', NULL, '', '+251 91 019 6257', 'HUSSEN ', 'COMMERCIALE BANK DISTRICT ', '', NULL, '', '2024-11-04 11:27:07', '2024-11-04 11:27:07', NULL),
(35, '09e8420e40b6c701de', 6, 13, 'GETACHEW ', '', NULL, '', '', '', NULL, 'HOSSANA', 'HADIYA', '', '', NULL, '', '+251 91 011 9623', 'GETACHEW ', 'COMMERCIALE BANK ', '', NULL, '', '2024-11-04 11:43:53', '2024-11-04 11:43:53', NULL),
(36, 'e8104e7c875072782a', 6, 13, 'TEMESEGAN ARISEDO', '', NULL, '', '', '', NULL, 'HOSSANA', 'SELETA', '', '', NULL, '', '+251 93 020 0860', 'TEMESEGAN ARISEDO', 'OROMIA COOPERATE DISTRICT', '', NULL, '', '2024-11-04 11:46:09', '2024-11-04 11:46:09', NULL),
(37, '807cbc689665b58a54', 6, 13, 'TAMERAT', '', NULL, '', '', '', NULL, 'HOSSANA', 'SELETA', '', '', NULL, '', '+251 96 016 9548', 'TAMERAT', 'INVESTMENT OFFICE GM', '', NULL, '', '2024-11-04 11:47:29', '2024-11-04 11:47:29', NULL),
(38, '90714400c6b3639af7', 6, 13, 'METEKU ZELEQ', '', NULL, '', '', '', NULL, 'HOSSANA', 'HADIYA', '', '', NULL, '', '+251 91 319 4278', 'METEKU ZELEQ', 'INVESTMENT OFFICE DEPUTY GM', '', NULL, '', '2024-11-04 11:52:08', '2024-11-04 11:52:08', NULL),
(39, '68409bcdd9a89eda00', 6, 13, 'WACHAMO UNIVERCITY', '', NULL, '', '', '', NULL, 'HOSSANA', 'HADIYA', '', '', NULL, '', '+251 91 209 4922', 'DR MULATU', 'DEPUTY PRESEDENT', '', NULL, '', '2024-11-04 11:55:05', '2024-11-04 11:55:05', NULL),
(40, '10a04bde037aa866d4', 6, 13, 'BIRHANU', '', NULL, '', '', '', NULL, 'HOSSANA', 'HADIYA', '', '', NULL, '', '+251 91 206 0524', 'BIRHANU', 'PURCHASE OFFICE', '', NULL, '', '2024-11-04 12:01:44', '2024-11-04 12:01:44', NULL),
(41, '86de84a3227b663935', 6, 13, 'DESTA', '', NULL, '', '', '', NULL, 'HOSSANA ', 'HADIYA', '', '', NULL, '', '+251 91 156 0902', 'DESTA', 'UNION GM', '', NULL, '', '2024-11-04 12:02:59', '2024-11-04 12:02:59', NULL),
(42, 'b91b188a28db285ab2', 6, 13, 'TEMESEGAN', '', NULL, '', '', '', NULL, 'HOSSANA', 'HADIYA', '', '', NULL, '', '+251 91 328 0055', 'TEMESEGAN', 'UNION MECANIZATION', '', NULL, '', '2024-11-04 12:06:08', '2024-11-04 12:06:08', NULL),
(43, 'e3e32689969f3a97c9', 6, 13, 'DESALEGN', '', NULL, '', '', '', NULL, 'DURAME', 'KEMBATA', 'DURAME', '', NULL, '', '+251 97 648 0378', 'DESALEGN', 'UNION GM', '', NULL, '', '2024-11-04 12:07:26', '2024-11-04 12:20:31', NULL),
(44, 'b7ea08e1ef9ef712ac', 6, 13, 'TESHOME', '', NULL, '', '', '', NULL, 'DURAME', 'DURAME', '', '', NULL, '', '+251 91 375 7277', 'TESHOME', 'AGRICULTURE OFFICE GM', '', NULL, '', '2024-11-04 12:08:28', '2024-11-04 12:08:28', NULL),
(45, '90bcf4738e36945fa8', 6, 13, 'ENDALEMAW MENGESHA', '', NULL, '', '', '', NULL, 'DURAME', 'KEMBATA', 'DURAME', '', NULL, '', '+251 91 183 7309', 'ENDALEMAW MENGESHA', 'DEVELOPEMNT BANK GM', '', NULL, '', '2024-11-04 12:09:31', '2024-11-18 15:27:05', NULL),
(46, '7b19acc7837c1fa230', 6, 13, 'TEKELABE', '', NULL, '', '', '', NULL, 'DURAME', 'KEMBATA ', ' DURAME', '', NULL, '', '+251 96 552 4130', 'TEKELABE', 'JOB CREATION GM', '', NULL, '', '2024-11-04 12:10:45', '2024-11-04 12:17:35', NULL),
(47, 'b9888703d71ba05f13', 6, 13, 'ALEMUSH ABERA', '', NULL, '', '', 'CITY ADMINSTRAION', NULL, 'DURAME', 'KEMBATA', 'DURAME', '', NULL, '', '+251 91 266 6965', 'ALEMUSH ABERA', 'INVESTMENT OFFICE', '', NULL, '', '2024-11-04 12:14:31', '2024-11-04 15:12:35', NULL),
(48, '902686f1962a610177', 6, 13, 'ALEMITU BEYERO', '', NULL, '', '', '', NULL, 'DURAME', 'KEMBATA', 'DURAME', '', NULL, '', '+251 92 709 3049', 'ALEMITU BEYERO', 'INVESTMENT OFFICE', '', NULL, '', '2024-11-04 15:14:23', '2024-11-04 15:14:23', NULL),
(49, '80f258331baccf5669', 6, 13, 'WENDEMU  SULETAN', '', NULL, '', '', '', NULL, 'DURAME', 'KEMBATA', 'DURAME', '', NULL, '', '+251 91 101 4161', 'WENDEMU  SULETAN', 'INVESTOR', '', NULL, '', '2024-11-04 15:16:27', '2024-11-04 15:16:27', NULL),
(50, 'f87b5f3157c9ccae07', 6, 13, 'LAPESO', '', NULL, '', '', '', NULL, 'DURAME', 'KEMBATA', 'DURAME', '', NULL, '', '+251 91 136 2153', 'LAPESO', 'INVESTOR', '', NULL, '', '2024-11-04 15:23:31', '2024-11-04 15:23:31', NULL),
(51, 'd7b6020d186a592d22', 6, 13, 'TEGEN', '', NULL, '', '', '', NULL, 'DURAME', 'KEMBATA', 'DURAME', '', NULL, '', '+251 91 122 5404', 'TEGEN', 'INVESTOR', '', NULL, '', '2024-11-04 15:26:41', '2024-11-04 15:26:41', NULL),
(52, '2cb6c1c2c86e9d6a4f', 6, 13, 'TESAGYE', '', NULL, '', '', '', NULL, 'DURAME', 'KEMBATA', 'DURAME', '', NULL, '', '+251 91 324 5876', 'TESAGYE', 'INVESTOR', '', NULL, '', '2024-11-04 15:28:05', '2024-11-04 15:28:05', NULL),
(53, 'd35a1e8c81a685fb2e', 6, 13, 'TARIKU', '', NULL, '', '', '', NULL, 'DURAME', 'KEMBATA', 'DURAME', '', NULL, '', '+251 94 655 6398', 'TARIKU', 'INVESTOR', '', NULL, '', '2024-11-04 15:29:35', '2024-11-04 15:29:35', NULL),
(54, '2fdf648b1f665f6325', 6, 13, 'YOHANES GOBEYO', '', NULL, '', '', '', NULL, 'HADERO', 'KEMBATA', 'HADERO', '', NULL, '', '+251 91 200 6889', 'YOHANES GOBEYO', 'INVESTOR', '', NULL, '', '2024-11-04 15:31:46', '2024-11-04 15:31:46', NULL),
(55, 'dca6fa583fe60558a8', 6, 10, 'SOLOMON SAOLA', '', NULL, '', '', '', NULL, 'WELAYITA SODO', 'WELAYITA', '', '', NULL, '', '+251 91 117 6247', 'SOLOMON SAOLA', 'DEVELOPEMNT BANK GM', '', NULL, '', '2024-11-04 15:50:53', '2024-11-04 15:50:53', NULL),
(56, 'f392e41de0ffe98539', 6, 10, 'WERKNESH', '', NULL, '', '', '', NULL, 'WELAYITA SODO', 'WELAYITA', '', '', NULL, '', '+251 91 233 3608', 'WERKNESH', 'INVESTEMNT OFFICE', '', NULL, '', '2024-11-04 15:59:05', '2024-11-06 18:58:44', NULL),
(57, 'bd53fd720a8f7cda5a', 6, 10, 'MERKENH', '', NULL, '', '', '', NULL, 'WELAYITA SODO', 'WELAYITA ', '', '', NULL, '', '+251 97 506 4075', 'MERKENH', 'UNION GM', '', NULL, '', '2024-11-04 16:01:41', '2024-11-04 16:01:41', NULL),
(58, '4455d5a94f74ea35ff', 6, 10, 'MESAYE', '', NULL, '', '', '', NULL, 'WELAYITA SODO ', 'WELAYITA', '', '', NULL, '', '+251 91 628 0263', 'MESAYE', 'UNION MECANIZATION', '', NULL, '', '2024-11-04 16:03:29', '2024-11-04 16:03:29', NULL),
(59, '5cf98fe036c5b61650', 6, 10, 'MESEFEN', '', NULL, '', '', '', NULL, 'WELAYITA SODO', 'WELAYITA', '', '', NULL, '', '+251 19 169 2976', 'MESEFEN', 'INVESTEMNT OFFICE DUPTH GM', '', NULL, '', '2024-11-04 16:22:33', '2024-11-04 16:22:33', NULL),
(60, 'f76ad4f0dd346f4507', 6, 10, 'WELAYITA SODO UNIVERSITY', '', NULL, '', '', '', NULL, 'WELAYITA SODO', 'WELAYITA', '', '', NULL, '', '+251 91 328 8178', 'ABEBAYW', 'DEPUTY PRESEDENT', '', NULL, '', '2024-11-04 16:25:38', '2024-11-04 22:48:52', NULL),
(61, 'ca77acbc407158a5de', 10, 8, 'Getachew T', '', NULL, '', '', 'Woliso', NULL, 'Woliso', '', '', '', NULL, '', '+251 91 180 9411', '', 'General Manager', '', NULL, '', '2024-11-05 14:41:23', '2024-11-05 14:45:18', NULL),
(62, 'fb14738d59a06d5d57', 10, 10, 'Demerew', '', NULL, '', '', '', NULL, 'Werabe', '', '', '', NULL, '', '+251 94 336 0278', '', '', '', NULL, '', '2024-11-05 14:54:42', '2024-11-05 14:54:42', NULL),
(63, 'ce8028cdda6ed6f940', 16, 5, ' habtamu ', '', NULL, '', '', '', NULL, '', '', '', '', NULL, '', '+251 92 096 0965', '', '', '', NULL, '', '2024-11-05 15:36:02', '2024-11-05 15:36:02', NULL),
(64, '2be68e543b3168c864', 6, 13, 'RAWEDA', '', NULL, '', '', '', NULL, 'HALABA', 'HALABA', '', '', NULL, '', '+251 91 325 7482', 'RAWEDA', 'INVESTMENT OFFICE', '', NULL, '', '2024-11-05 17:11:33', '2024-11-05 17:11:33', NULL),
(65, '18898d1dc651270c76', 6, 13, 'MIKAEL', '', NULL, '', '', '', NULL, 'HALABA ', 'HALABA ', '', '', NULL, '', '+251 92 883 8835', 'MIKAEL', 'UNION GM', '', NULL, '', '2024-11-05 17:20:36', '2024-11-05 17:20:36', NULL),
(66, 'cdea441d6a5375862d', 6, 13, 'MESFIN', '', NULL, '', '', '', NULL, 'HALABA', 'HALABA', '', '', NULL, '', '+251 91 685 3127', 'MESFIN', 'COMMERCIALE BANK', '', NULL, '', '2024-11-05 17:21:41', '2024-11-05 17:21:41', NULL),
(67, 'bd1e10ebe333b0188b', 6, 13, 'BERHANU', '', NULL, '', '', '', NULL, 'HALABA', 'HALABA', '', '', NULL, '', '+251 91 685 7983', 'BERHANU', 'OROMIA COOPERATE', '', NULL, '', '2024-11-05 17:24:10', '2024-11-05 17:24:10', NULL),
(68, '2592d0e548faadddfb', 6, 13, 'TEMAME ANUJO', '', NULL, '', '', '', NULL, 'HALABA', 'HALABA', 'QULETO', 'MEXOMA', NULL, '', '+251 91 628 8058', 'TEMAME ANUJO', 'UNION GM', '', NULL, '', '2024-11-05 17:25:53', '2024-11-05 17:25:53', NULL),
(69, '8f58ca9e094991c89f', 6, 13, 'SEMERU', '', NULL, '', '', '', NULL, 'HALABA', 'HALABA', '', '', NULL, '', '+251 93 916 8022', 'SEMERU', 'JOB CREATION GM', '', NULL, '', '2024-11-05 17:26:54', '2024-11-05 17:26:54', NULL),
(70, 'c1b61028ff9b815e41', 6, 13, 'ABEDLA TEMAME', '', NULL, '', '', '', NULL, 'HALABA', 'HALABA', 'WEYRA DICHO', 'BANDA', NULL, '', '+251 91 192 3162', 'ABEDLA TEMAME', 'POTENTIALE ON INVESTOR', '', NULL, '', '2024-11-05 17:28:42', '2024-11-05 17:28:42', NULL),
(71, 'ba45b7cfb91a5222de', 6, 13, 'AHEMED SHERFEDIN', '', NULL, '', '', '', NULL, 'HALABA', 'HALABA', '', '', NULL, '', '+251 91 198 8536', 'AHEMED SHERFEDIN', 'POTENTIALE ON INVESTOR ', '', NULL, '', '2024-11-05 17:30:18', '2024-11-05 17:30:18', NULL),
(72, '5f0f6889428220bb92', 6, 13, 'ABEDLQADER HUSEN', '', NULL, '', '', '', NULL, 'HALABA', 'HALABA', ' WEYRA DICHO', 'BANDA', NULL, '', '+251 93 006 9501', 'ABEDLQADER HUSEN', 'POTENTIALE ON INVESTOR ', '', NULL, '', '2024-11-05 17:32:13', '2024-11-05 17:32:13', NULL),
(73, '34db612d9eff517d93', 6, 13, 'KEDRE BADESO', '', NULL, '', '', '', NULL, 'HALABA', 'HALABA', '', '', NULL, '', '+251 92 466 3029', 'KEDRE BADESO', 'POTENTIALE ON INVESTOR', '', NULL, '', '2024-11-05 17:33:45', '2024-11-05 17:33:45', NULL),
(74, '4d6d52efbbfc9aed60', 6, 13, 'TEMAME NUREY', '', NULL, '', '', '', NULL, 'HALABA', 'HALABA', '', '', NULL, '', '+251 91 198 8467', 'TEMAME NUREY', 'POTENTIALE ON INVESTOR ', '', NULL, '', '2024-11-05 17:37:11', '2024-11-05 17:37:11', NULL),
(75, '0b73563779daa37539', 6, 13, 'MOHAMED GELATO', '', NULL, '', '', '', NULL, 'HALABA', 'HALABA', 'WEYRA DICHO', 'BANDA', NULL, '', '+251 91 383 6343', 'MOHAMED GELATO', 'POTENTIALE ON INVESTOR ', '', NULL, '', '2024-11-05 17:38:44', '2024-11-05 17:38:44', NULL),
(76, '85c9ac3e001679a375', 6, 9, 'BASHIR MOHAMED', '', NULL, '', '', '', NULL, 'JIJIGA', 'JARER', 'ARARSO', '', NULL, '', '+251 91 577 4007', 'BASHIR MOHAMED', 'POTENTIALE ON (DBE) PROCESS', '', NULL, '', '2024-11-05 17:40:43', '2024-11-05 17:40:43', NULL),
(77, '238bea6b6e2949960f', 6, 9, 'NUR BUDUL', '', NULL, '', '', '', NULL, 'JIJIGA', 'JARER', 'ARARSO', '', NULL, '', '+251 91 574 4106', 'NUR BUDUL', 'POTENTIALE ON (SHEBELL BANK)', '', NULL, '', '2024-11-05 17:42:07', '2024-11-19 14:08:06', NULL),
(78, '50f025115c3aaeaf62', 6, 9, 'ABDULSEMD RESHIED', '', NULL, '', '', '', NULL, 'JIJIGA', 'JARER', 'ARARSO', '', NULL, '', '+251 91 508 2152', 'ABDULSEMD RESHIED', 'POTENTIALE ON (SHEBELL BANK)', '', NULL, '', '2024-11-05 17:43:26', '2024-11-05 17:43:26', NULL),
(79, '4d9af1066aacbbef87', 6, 9, 'AKEBE AHMED', '', NULL, '', '', '', NULL, 'JIJIGA', 'JARER', 'DEGHABUR', '', NULL, '', '+251 91 506 9602', 'AKEBE AHMED', 'POTENTIALE ON (SHEBELL BNAK)', '', NULL, '', '2024-11-05 17:44:46', '2024-11-05 17:44:46', NULL),
(80, '715015977127ee9053', 6, 8, 'ABEBE G/MARYAME', '', NULL, '', '', '', NULL, 'METTU ', 'HORO GUDUFA', 'ABEDONGORO', '', NULL, '', '+251 91 346 2428', 'ABEBE G/MARYAME', 'POTENTIALE ON (OCG) PROCESS', '', NULL, '', '2024-11-05 17:46:18', '2024-11-05 17:46:18', NULL),
(81, 'a417dd0214055659c8', 6, 10, 'MIKI  G/KIDAN', '0049769698', NULL, '', '', '', NULL, 'MIZAN AMAN', 'BENCH SHEKO', 'GURA FARDA', 'CHODIT', NULL, '', '+251 91 896 2693', 'MIKI  G/KIDAN', 'POTENTIALE ON (DBE)PROCESS', '', NULL, '', '2024-11-05 17:49:08', '2024-11-05 17:49:08', NULL),
(82, 'c43c3c908c042c7619', 6, 8, 'RABIYA TRADING', '0000465138', NULL, '', '', '', NULL, 'METTU', 'ILLBABUR', '', '', NULL, '', '+251 91 124 0482', 'RABIYA TRADING', 'POTENTIALE ON (OCG) PROCESS', '', NULL, '', '2024-11-05 17:50:47', '2024-11-05 17:50:47', NULL),
(83, 'b39dd431d7c147ef8e', 6, 13, 'SADEQE', '', NULL, '', '', '', NULL, 'BUTAJIRA', 'MISRAQ GURAGE', 'MISQAN', 'SHUMSAR', NULL, '', '+251 92 615 6751', 'SADEQE', 'POTENTIAL ON', '', NULL, '', '2024-11-05 17:56:09', '2024-11-05 17:56:09', NULL),
(84, '4df90335a5469b3053', 6, 13, 'ABAYEN BERJA', '', NULL, '', '', '', NULL, 'BUTAJIRA', 'MISRAQ GURAGE', 'SODO', '', NULL, '', '+251 91 328 1925', 'ABAYEN BERJA', 'POTENTIAL ON PROCESS', '', NULL, '', '2024-11-05 18:01:59', '2024-11-05 18:01:59', NULL),
(85, '5254d2d1398ce584c0', 6, 13, 'SALA TESGA', '', NULL, '', '', '', NULL, 'BUTAJIRA', 'MISRAQ GURAGE', 'SODO', '', NULL, '', '+251 90 741 5588', 'SALA TESGA', 'POTENTIAL ON PROCESS', '', NULL, '', '2024-11-05 18:03:22', '2024-11-05 18:03:22', NULL),
(86, '45604280a94fed9ba8', 6, 8, 'DEREJE BAYISA', '', NULL, '', '', '', NULL, 'METTU ', 'ILLBABUR', 'METTU', '', NULL, '', '+251 91 125 9533', 'DEREJE BAYISA', 'SOLD OUT 90HP(JYYDK1343572MS)', '', NULL, '', '2024-11-05 18:05:20', '2024-11-05 18:05:20', NULL),
(87, '05f0195f23d4cf68e9', 6, 10, 'ABERA MILKO', '', NULL, '', '', '', NULL, 'WELAYIT SODO', 'WELAYIT', '', '', NULL, '', '+251 91 683 4626', 'ABERA MILKO', 'INVESTOR INFORMATION OFFICE', '', NULL, '', '2024-11-05 18:06:47', '2024-11-05 18:06:47', NULL),
(88, 'f4c6355acc61611532', 11, 8, 'dajane', '', NULL, '', '', 'asala', NULL, 'asala', '', '', '', NULL, '', '+251 91 127 3187', '', 'farmer', '', NULL, '', '2024-11-06 09:52:08', '2024-11-06 09:52:08', NULL),
(89, '7fb7855fb338b5ceda', 11, 8, 'ashenafi imx', '', NULL, '', '', 'laga tafo', NULL, 'laga tafo', '', '', '', NULL, '', '+251 92 032 0618', '', 'IMX Office', '', NULL, '', '2024-11-06 09:54:17', '2024-11-19 15:04:11', NULL),
(90, '4c5e181d0ebe410cc9', 11, 8, 'Fekadu', '', NULL, '', '', 'laga tafo', NULL, 'mandida', 'fiche', '', '', NULL, '', '+251 90 103 9191', '', 'the representative of(waldaa sharikaa shito fi Abarru)', '', NULL, '', '2024-11-06 09:54:53', '2024-11-18 15:19:51', NULL),
(91, '353dfc29ca0140cc13', 11, 8, 'batru tadese', '', NULL, '', '', 'sululta', NULL, 'sululta', '', '', '', NULL, '', '+251 95 605 4951', '', '', '', NULL, '', '2024-11-06 09:57:57', '2024-11-06 09:57:57', NULL),
(92, '9ceab23813b43f5490', 11, 13, 'kadir Elias', '', NULL, '', '', 'wolkite', NULL, 'wolkite', '', '', '', NULL, '', '+251 91 986 7117', '', 'farmer', '', NULL, '', '2024-11-06 10:01:32', '2024-11-06 10:01:32', NULL),
(93, '8b137ecd037f23d202', 6, 8, 'Buta Birru', '', NULL, '', '', '', NULL, 'Sebeta', 'Semen Shewa', 'Sululeta', 'Werasoma', NULL, '', '+251 91 204 0118', 'Buta Birru', 'Potential on (OCG)', '', NULL, '', '2024-11-06 10:18:44', '2024-11-06 10:19:25', NULL),
(94, '6834b2813daa18df49', 16, 3, 'AMBACHEW ARAYA', '', NULL, '', '', '', NULL, 'Mokeni', '', '', '', NULL, '', '+251 98 849 1163', 'AMBACHEW ARAYA', '', '', NULL, '', '2024-11-06 10:20:59', '2024-11-12 19:21:26', NULL),
(95, 'dbab2ab5f26c149f72', 6, 10, 'WELETAW TESFAYE', '', NULL, '', '', '', NULL, '', 'DAWERO', 'TARCHA', '', NULL, '', '+251 91 341 8066', 'WELETAW TESFAYE', 'POTENTIAL ON (DBE)', '', NULL, '', '2024-11-06 10:25:39', '2024-11-06 10:25:39', NULL),
(96, '3ac714479a91fdad3e', 6, 10, 'JEMAL MAKEBO', '', NULL, '', '', '', NULL, 'HALABA', 'HALABA', 'WEYRA DICHO', 'BANDA', NULL, '', '+251 91 108 1570', 'JEMAL MAKEBO', 'POTENTIAL ON INVESTOUR', '', NULL, '', '2024-11-06 10:30:07', '2024-11-06 10:30:07', NULL),
(97, '421958c62b8c4a9d4b', 6, 8, 'Gezawe Alemayew', '', NULL, '', '', '', NULL, 'Mettu', 'Illbabur', 'Mettu', '', NULL, '', '+251 91 127 8569', 'Gezawe Alemayew', 'Potential on cash ', '', NULL, '', '2024-11-06 10:38:26', '2024-11-06 10:38:26', NULL),
(98, '2fc9d2b7a368352ca1', 6, 8, 'FEKED', '', NULL, '', '', '', NULL, 'Mettu', 'ILLBABUR', 'HURUMU', '', NULL, '', '+251 91 356 0153', 'FEKED', 'Potential on Cash', '', NULL, '', '2024-11-06 10:49:55', '2024-11-06 10:51:00', NULL),
(99, '3573242d30b27539c3', 11, 8, 'digafe getaneh', '', NULL, '', '', 'adama', NULL, 'adama', '', '', '', NULL, '', '+251 91 229 9759', '', 'farmer', '', NULL, '', '2024-11-06 11:03:39', '2024-11-06 11:03:39', NULL),
(100, 'c91ca6f58934ef3c7a', 11, 8, 'gulilat bekele', '', NULL, '', '', 'adama', NULL, 'adama', '', '', '', NULL, '', '+251 93 281 1277', '', 'frarmer', '', NULL, '', '2024-11-06 11:06:44', '2024-11-06 11:06:44', NULL),
(101, '8e7859260e7dc20936', 11, 8, 'tilahun wubshet', '', NULL, '', '', 'Adama', NULL, 'Adama', '', '', '', NULL, '', '+251 91 583 2436', '', 'farmer', '', NULL, '', '2024-11-06 11:08:29', '2024-11-06 11:08:29', NULL),
(102, 'e9b46139c27b423aa3', 11, 8, 'tufa worku', '', NULL, '', '', 'adama', NULL, 'adama', '', '', '', NULL, '', '+251 91 024 3307', '', 'farmer', '', NULL, '', '2024-11-06 11:09:49', '2024-11-06 11:09:49', NULL),
(103, '03c9383344ae88d6b7', 11, 8, 'dagafe makonin', '', NULL, '', '', 'adama', NULL, 'adama', '', '', '', NULL, '', '+251 91 026 0129', '', 'farmer', '', NULL, '', '2024-11-06 11:11:39', '2024-11-06 11:11:39', NULL),
(104, 'b4988c255c921be513', 11, 8, 'bajiga malka', '', NULL, '', '', 'adama', NULL, 'adama', '', '', '', NULL, '', '+251 91 025 1941', '', '', '', NULL, '', '2024-11-06 11:13:14', '2024-11-06 11:13:14', NULL),
(105, '3642c9dfab2656c8cf', 6, 10, 'ABEBE KOSU', '', NULL, '', '', '', NULL, 'WELAYIT SODO', 'WELAYIT', 'BODITI', ' GIDO BODITI', NULL, '', '+251 91 146 1910', 'ABEBE KOSU', 'POTENTIAL ON (INVESTOUR)', '', NULL, '', '2024-11-06 11:14:05', '2024-11-06 11:14:05', NULL),
(106, '20ece06c06c8573430', 11, 8, 'bosee sanbatu', '', NULL, '', '', 'adama', NULL, 'adama', '', '', '', NULL, '', '+251 91 314 0222', '', '', '', NULL, '', '2024-11-06 11:14:41', '2024-11-06 11:14:41', NULL),
(107, '5bb579750ab4010e87', 7, 8, 'Jatani Tad', '', NULL, '', '', '', NULL, 'Yabelo', '', '', '', NULL, '', '+251 91 386 1514', 'Jatani Tad', '', '', NULL, '', '2024-11-06 11:14:53', '2024-11-06 11:14:53', NULL),
(108, '771e2ba4012be77c74', 11, 8, 'gamachu tufa', '', NULL, '', '', 'adama', NULL, 'adama', '', '', '', NULL, '', '+251 99 379 6897', '', '', '', NULL, '', '2024-11-06 11:16:13', '2024-11-06 11:16:13', NULL),
(109, '108e46d8446dfb536d', 11, 8, 'tamiru dhabii', '', NULL, '', '', 'adama', NULL, 'adama', '', '', '', NULL, '', '+251 92 230 7031', '', 'farmer', '', NULL, '', '2024-11-06 11:17:51', '2024-11-06 11:17:51', NULL),
(110, 'fe63ebf08f9b16a474', 14, 12, 'Aklilu', '', NULL, '', '', 'hawassa', NULL, '', '', '', '', NULL, '', '+251 90 120 1633', '', '', '', NULL, '', '2024-11-06 11:18:44', '2024-11-06 11:18:44', NULL),
(111, 'ad0cf8d76cc29636d2', 11, 8, 'lamii gadaa', '', NULL, '', '', 'adama', NULL, 'adama', '', '', '', NULL, '', '+251 92 230 7039', '', 'farmer', '', NULL, '', '2024-11-06 11:19:18', '2024-11-06 11:19:18', NULL),
(112, 'f24d57a5f56f8e1979', 14, 1, 'endris', '', NULL, '', '', 'addis abeba', NULL, '', '', '', '', NULL, '', '+251 91 116 4500', '', '', '', NULL, '', '2024-11-06 11:20:02', '2024-11-06 11:20:02', NULL),
(113, '64f33a1fc0bb4dc9e8', 14, 8, 'mengestu ', '', NULL, '', '', '', NULL, '', '', '', '', NULL, '', '+251 91 062 6020', '', '', '', NULL, '', '2024-11-06 11:21:08', '2024-11-06 11:21:08', NULL),
(114, 'cec56c3fdb171beeae', 7, 8, 'Kala Gimbe', '', NULL, '', '', '', NULL, 'Yabelo', '', '', '', NULL, '', '+251 91 942 5042', 'Kala Gimbe', '', '', NULL, '', '2024-11-06 11:21:54', '2024-11-06 11:21:54', NULL),
(115, 'd9abbf7d88e7e2230f', 6, 10, 'TESFAYE DUNDA', '', NULL, '', '', '', NULL, 'WELAYIT SODO', 'WELAYIT', 'BODITI', ' GIDO BODITI', NULL, '', '+251 91 193 9114', 'TESFAYE DUNDA', 'POTENTIAL ON (INVESTOUR)', '', NULL, '', '2024-11-06 11:22:39', '2024-11-06 11:22:39', NULL),
(116, '25c4598e77b645c431', 14, 8, 'wudeta', '', NULL, '', '', 'meki', NULL, '', '', '', '', NULL, '', '+251 91 286 0327', '', '', '', NULL, '', '2024-11-06 11:22:49', '2024-11-06 11:22:49', NULL),
(117, '7e9a84e308c7ea37c6', 7, 8, 'Khari Korbesa', '', NULL, '', '', '', NULL, 'yabelo', '', '', '', NULL, '', '+251 92 707 2167', 'Khari Korbesa', '', '', NULL, '', '2024-11-06 11:23:25', '2024-11-06 11:23:25', NULL),
(118, 'bc3c7b15cf80f6268d', 16, 8, 'MESELE  DEBEBE', '', NULL, '', '', 'MEKELE', NULL, '', '', '', '', NULL, '', '+251 99 209 6695', '', '', '', NULL, '', '2024-11-06 11:23:44', '2024-11-06 11:23:44', NULL),
(119, '3a6650871dd77d5ee3', 14, 3, 'mulugeta', '', NULL, '', '', 'humera', NULL, '', '', '', '', NULL, '', '+251 91 187 6600', '', '', '', NULL, '', '2024-11-06 11:23:52', '2024-11-06 11:23:52', NULL),
(120, '13d5fbf679947e412f', 6, 10, 'TADEL JARA', '', NULL, '', '', '', NULL, 'WELAYIT SODO', 'WELAYIT', '', '', NULL, '', '+251 91 120 7758', 'TADEL JARA', 'POTENTIAL ON (INVESTOUR BY CASH)', '', NULL, '', '2024-11-06 11:24:14', '2024-11-06 11:24:14', NULL),
(121, 'f5866789cb93ee9046', 11, 8, 'ararso dechasa', '', NULL, '', '', 'adama', NULL, 'adama', '', '', '', NULL, '', '+251 93 152 7493', '', 'farmer', '', NULL, '', '2024-11-06 11:24:25', '2024-11-06 11:24:25', NULL),
(122, '812ca0b9a7900dfee4', 14, 12, 'derese ', '', NULL, '', '', 'hawassa', NULL, '', '', '', '', NULL, '', '+251 91 649 9292', '', '', '', NULL, '', '2024-11-06 11:24:36', '2024-11-06 11:24:36', NULL),
(123, '0aab3efebca064b80d', 6, 10, 'ALEMU WERANA', '', NULL, '', '', '', NULL, 'WELAYIT SODO', 'WELAYIT', 'DUGUNA FANGO', 'CHERICHO', NULL, '', '+251 91 205 7934', 'ALEMU WERANA', 'POTENTIAL ON (INVESTOUR BY CBE)', '', NULL, '', '2024-11-06 11:26:02', '2024-11-06 11:26:02', NULL),
(124, 'e81c38dfc7a141d527', 16, 8, 'SULTAN EMAM WEYASA', '', NULL, '', '', '', NULL, '', '', '', '', NULL, '', '+251 91 170 2075', '', '', '', NULL, '', '2024-11-06 11:26:13', '2024-11-06 11:26:13', NULL),
(125, '899c85650b9e4c88e4', 6, 1, 'GETAHUN', '', NULL, '', '', '', NULL, '', '', '', '', NULL, '', '+251 91 162 8024', 'GETAHUN', 'POTENTIAL ON CASH', '', NULL, '', '2024-11-06 11:27:08', '2024-11-06 11:27:08', NULL),
(126, '0c9e9db95bea8872df', 16, 8, 'ZENEBE YIDAW ', '', NULL, '', '', '', NULL, '', '', '', '', NULL, '', '+251 92 096 6956', '', '', '', NULL, '', '2024-11-06 11:28:22', '2024-11-06 11:28:22', NULL),
(127, '6b0f8f833eeaf44fc8', 11, 8, 'lamii yamii', '', NULL, '', '', 'adama', NULL, 'adama', '', '', '', NULL, '', '+251 91 315 0492', '', 'farmer', '', NULL, '', '2024-11-06 11:29:32', '2024-11-06 11:29:32', NULL),
(128, 'a458ffbaa6de85d2dc', 11, 8, 'baksa aboye', '', NULL, '', '', 'adama', NULL, 'adama', '', '', '', NULL, '', '+251 91 226 2851', '', '', '', NULL, '', '2024-11-06 11:30:43', '2024-11-06 11:30:43', NULL),
(129, '606a73c313d5f66071', 16, 8, 'SHE;LEMA KETEMA ', '', NULL, '', '', '', NULL, '', '', '', '', NULL, '', '+251 91 705 4679', '', '', '', NULL, '', '2024-11-06 11:31:02', '2024-11-06 11:31:02', NULL),
(130, '6bddccad75b237c487', 11, 8, 'kurfa gudata', '', NULL, '', '', 'adama', NULL, 'adama', '', '', '', NULL, '', '+251 92 268 7113', '', 'farmer', '', NULL, '', '2024-11-06 11:32:18', '2024-11-06 11:32:18', NULL),
(131, '90c6e8036dd79125eb', 16, 8, 'Dereje degu', '', NULL, '', '', '', NULL, 'WELKITE', '', '', '', NULL, '', '+251 92 945 1330', '', '', '', NULL, '', '2024-11-06 11:34:27', '2024-11-06 11:34:27', NULL),
(132, '12d635995bf043ede6', 16, 8, 'Abeje agonafr', '', NULL, '', '', '', NULL, 'DARGE', '', '', '', NULL, '', '+251 91 013 3877', 'Abeje agonafr', '', '', NULL, '', '2024-11-06 11:36:20', '2024-11-06 20:43:01', NULL),
(133, '944f6335b9262bd442', 11, 8, 'damee bosat', '', NULL, '', '', 'adama', NULL, 'adama', '', '', '', NULL, '', '+251 94 643 6613', '', 'farmer', '', NULL, '', '2024-11-06 11:36:48', '2024-11-06 11:36:48', NULL),
(134, 'cb62d5980a071a8f86', 6, 10, 'TIHUN', '', NULL, '', '', '', NULL, 'MIZAN AMAN', 'BENCH SHEKO', '', '', NULL, '', '+251 91 301 1717', 'TIHUN', ' POTENTIAL ON INVESTOUR CASH', '', NULL, '', '2024-11-06 11:40:39', '2024-11-06 11:40:39', NULL),
(135, '38d0b233b03cc80b22', 16, 8, 'Shewa', '', NULL, '', '', '', NULL, 'welkite', '', '', '', NULL, '', '+251 91 181 9858', '', '', '', NULL, '', '2024-11-06 12:00:11', '2024-11-06 12:00:11', NULL),
(136, '0d0352a076c2c190ef', 16, 8, 'Mandafor ', '', NULL, '', '', '', NULL, 'darge', '', '', '', NULL, '', '+251 91 309 7941', '', '', '', NULL, '', '2024-11-06 12:03:38', '2024-11-06 12:03:38', NULL),
(137, 'e03c113f4b7cb12250', 16, 8, 'Solomun', '', NULL, '', '', '', NULL, 'tolay', '', '', '', NULL, '', '+251 91 194 6277', '', '', '', NULL, '', '2024-11-06 12:27:54', '2024-11-06 12:27:54', NULL),
(138, 'e6e40637b5af56100b', 16, 3, 'Asmelash ', '', NULL, '', '', '', NULL, 'mekele', '', '', '', NULL, '', '+251 91 472 5829', '', '', '', NULL, '', '2024-11-06 12:32:06', '2024-11-06 12:32:06', NULL),
(139, '94adf6199096dbf6dc', 16, 3, 'Ashenafi ', '', NULL, '', '', '', NULL, 'mokeni', '', '', '', NULL, '', '+251 90 254 1092', '', '', '', NULL, '', '2024-11-06 12:35:24', '2024-11-06 12:35:24', NULL),
(140, '0d232b934f608b7d22', 16, 3, 'Teklay ', '', NULL, '', '', '', NULL, '', '', '', '', NULL, '', '+251 91 944 3209', '', '', '', NULL, '', '2024-11-06 12:38:33', '2024-11-06 12:38:33', NULL),
(141, '9e9d0b8deda0dea4b1', 16, 6, 'Mulalem', '', NULL, '', '', '', NULL, 'gambela', '', '', '', NULL, '', '+251 91 470 6442', '', '', '', NULL, '', '2024-11-06 12:44:50', '2024-11-06 12:44:50', NULL),
(142, 'bb374f1ea99f53e485', 7, 8, 'Abel Shiferaw Getachew', '0040347732', NULL, '', '', '', NULL, 'Bale', '', '', '', NULL, '', '+251 91 390 9443', 'Abel Shiferaw Getachew', '', '', NULL, '', '2024-11-06 14:47:55', '2024-11-06 17:01:26', NULL),
(143, '41b657608d77d4b53f', 19, 10, 'ABAY GIRMA', '', NULL, '', '', '', NULL, 'WOLKITE', '', '', '', NULL, '', '+251 91 266 5476', '', '', '', NULL, 'This customer has intention to buy a 90 hp tractor with credit through Tsehaye Bank.', '2024-11-06 14:58:28', '2024-11-18 16:23:25', NULL),
(144, '7fd618224d558f232a', 16, 8, 'HABTAMU H/MARYAM', '', NULL, '', '', '', NULL, '', '', '', '', NULL, '', '+251 92 096 0965', '', '', '', NULL, '', '2024-11-06 16:14:53', '2024-11-06 16:14:53', NULL),
(145, 'a91f82dbad6b938204', 16, 3, 'GETAHUN WBETU', '', NULL, '', '', '', NULL, 'tenben', '', '', '', NULL, '', '+251 92 096 1048', '', '', '', NULL, '', '2024-11-06 16:29:55', '2024-11-06 16:29:55', NULL),
(146, 'f78d57c78c23b3a1df', 6, 8, 'Hayate Ahemed', '', NULL, '', '', '', NULL, 'Welqita', 'Welqita', '', '', NULL, '', '+251 91 295 1422', 'Hayate Ahemed', 'Potential on cash ', '', NULL, '', '2024-11-06 17:14:51', '2024-11-06 17:14:51', NULL),
(147, '96166a496f15a6db67', 7, 8, 'lula huseen', '0059688080', NULL, '', '', 'jima', NULL, '', '', '', '', NULL, '', '+251 92 502 5468', 'lula huseen', '', '', NULL, '', '2024-11-07 08:59:17', '2024-11-07 09:00:31', NULL),
(148, 'afabc807817375b4c5', 7, 10, 'Zainu Akmel Syed and  Mekia Kemal Ferge', '', NULL, '', '', 'wolkitay ', NULL, 'kebena', '', '', '', NULL, '', '+251 93 698 6205', 'Zainu Akmel Syed and  Mekia Kemal Ferge', '', '', NULL, '', '2024-11-07 09:27:21', '2024-11-07 09:27:21', NULL),
(149, '68a0e785af778f55c4', 7, 8, 'Negesa tesama', '', NULL, '', '', 'besoftu', NULL, '', '', '', '', NULL, '', '+251 92 043 9300', 'Negesa tesama', '', '', NULL, '', '2024-11-07 10:25:09', '2024-11-07 10:35:24', NULL),
(150, '29861dea4386429c88', 7, 8, 'Aregaw tilahun', '', NULL, '', '', 'WELIISO', NULL, '', '', '', '', NULL, '', '+251 91 049 7923', 'Aregaw tilahun', '', '', NULL, '', '2024-11-07 10:37:19', '2024-11-07 10:37:19', NULL),
(151, '20a8e8ca839fe821f3', 6, 13, 'Teshome Tadel', '0091364328', NULL, '', '', 'Welqita City Administration', NULL, 'Welqita', 'Gurage', 'Welkita', '02', NULL, '', '+251 91 116 2725', 'Teshome Tadel', 'Potential on (OCC) Bank', '', NULL, '', '2024-11-07 10:38:04', '2024-11-18 16:27:21', NULL),
(152, '19b07d1dc13344fe95', 7, 8, 'Burqa Ebba Hojii Misooma Qonna Waldaa Dhuunfa Itti Gaafatamummaan Isaa Murta\'ee.', '0089838363', NULL, '', '', 'yabelo', NULL, 'yabelo', '', '', '', NULL, '', '+251 91 207 3549', 'Bantayo balacho', '', '', NULL, '', '2024-11-07 10:42:23', '2024-11-08 15:51:32', NULL),
(153, '101bca4efbb13a8894', 6, 3, 'Araya Aregaw', '', NULL, '', '', '', NULL, 'Mohone', '', '', '', NULL, '', '+251 91 483 3442', 'Araya Aregaw', 'Potential on Bank Awash Process', '', NULL, '', '2024-11-07 11:02:14', '2024-11-07 11:02:14', NULL),
(154, '658230d0bbbf46f552', 6, 13, 'Yasin Omer', '', NULL, '', '', '', NULL, 'Toliy', 'Gurage', 'Toliy', '', NULL, '', '+251 91 211 4536', '', 'Potential On Cash', '', NULL, '', '2024-11-07 11:07:54', '2024-11-07 11:07:54', NULL),
(155, 'ed7b2de0dbbd9f2745', 19, 10, 'Bewenatu Mulatu', '', NULL, '', 'Darge', '', NULL, 'wolkite', '', '', '', NULL, '', '+251 95 495 0488', '', '', '', NULL, 'He is an existing customer and has intention to buy a new 90hp tractor.', '2024-11-07 12:27:55', '2024-11-20 11:53:37', NULL),
(156, '489216dab762bf29ec', 19, 10, 'Mashele Delelegne', '', NULL, '', '', '', NULL, 'Wolkite', '', '', '', NULL, '', '+251 92 924 6126', '', '', '', NULL, '', '2024-11-07 14:40:31', '2024-11-22 10:42:03', NULL),
(157, '4a6758cf8e1b4b4b8c', 19, 10, 'Birhanu Endalkachew', '', NULL, '', '', 'Wolkite', NULL, 'Wolkite', '', '', '', NULL, '', '+251 91 489 9313', '', '', '', NULL, 'This customer had a plan to sell his tractor in order to buy a new one but currently he changed his mind.', '2024-11-07 14:45:57', '2024-11-20 12:02:52', NULL),
(158, '4a6120c4b1561a1781', 19, 10, 'MOHAMED ZEWDU', '', NULL, '', 'Wolkite', 'Wolkite', NULL, '', '', '', '', NULL, '', '+251 91 126 0263', '', '', '', NULL, '', '2024-11-07 14:52:59', '2024-11-07 14:58:03', NULL),
(159, 'd2f09b4d2d848409ee', 19, 10, 'UMER  KASIM', '', NULL, '', 'Wolkite', '', NULL, '', '', '', '', NULL, '', '+251 92 096 7844', '', '', '', NULL, '', '2024-11-07 14:54:34', '2024-11-07 14:54:34', NULL),
(160, '5f1dddd5f3b4df11d0', 19, 10, 'Awraris Getachew', '', NULL, '', '', '', NULL, 'Wolkite', '', '', '', NULL, '', '+251 93 564 8756', '', '', '', NULL, '', '2024-11-07 15:03:19', '2024-11-20 12:41:01', NULL),
(161, '8710246fab22290830', 19, 10, 'Seada', '', NULL, '', '', 'Wolkite', NULL, '', '', '', '', NULL, '', '+251 91 915 3620', '', '', '', NULL, '', '2024-11-07 15:05:19', '2024-11-07 15:05:19', NULL),
(162, '1037a4ebdcc7fdd6b5', 19, 10, 'HASSEN NURIYE', '', NULL, '', '', '', NULL, '', '', '', '', NULL, '', '+251 91 718 7961', '', '', '', NULL, '', '2024-11-07 15:06:39', '2024-11-07 15:06:39', NULL),
(163, '4bb36073f3d3bbcbc7', 16, 8, 'EDALU REGESA TEDEW', '', NULL, '', '', '', NULL, '', '', '', '', NULL, '', '+251 91 286 9754', '', '', '', NULL, '', '2024-11-07 15:12:26', '2024-11-07 15:12:26', NULL),
(164, 'c9e5b92898474ff666', 19, 10, 'Ayalew ', '', NULL, '', 'Wolkite', '', NULL, '', '', '', '', NULL, '', '+251 91 192 1992', '', '', '', NULL, '', '2024-11-07 15:13:18', '2024-11-07 15:13:18', NULL),
(165, 'dc5a6dd9b4d90d0823', 16, 3, ' FILMON', '', NULL, '', '', 'MEKELE', NULL, '', '', '', '', NULL, '', '+251 94 552 1989', '', '', '', NULL, '', '2024-11-07 15:14:16', '2024-11-07 15:14:16', NULL),
(166, 'e3c00c22bda8596d15', 19, 10, 'Teshomee', '', NULL, '', '', '', NULL, 'WOLKITE', '', '', '', NULL, '', '+251 93 988 8928', '', 'Broker', '', NULL, '', '2024-11-07 15:15:29', '2024-11-07 17:19:34', NULL),
(167, '2fe59df22b26a6515b', 19, 10, 'Yisak Tare', '', NULL, '', 'Wolayita Sodo', '', NULL, 'Sodo', '', '', '', NULL, '', '+251 91 976 2428', '', '', '', NULL, '', '2024-11-07 15:18:40', '2024-11-22 13:37:24', NULL),
(168, '7057427ff1649ca619', 19, 10, 'Adugna  Tadese', '', NULL, '', '', '', NULL, 'TOLAY', '', '', '', NULL, '', '+251 91 317 8608', '', '', '', NULL, '', '2024-11-07 15:21:35', '2024-11-20 12:16:32', NULL),
(169, '9a098e874ce154a1cf', 16, 8, 'MITIKU SHIMELS', '', NULL, '', '', '', NULL, 'WAGA', '', '', '', NULL, '', '+251 91 099 1093', '', '', '', NULL, '', '2024-11-07 15:26:40', '2024-11-07 15:26:40', NULL),
(170, '369d7e3b280f54e1dc', 14, 8, 'muhe hebo ', '', NULL, '', '', 'ziway', NULL, '', '', '', '', NULL, '', '+251 97 974 9477', '', '', '', NULL, '', '2024-11-07 15:29:05', '2024-11-07 15:29:05', NULL),
(171, '958f65309df9f0924b', 16, 3, 'HAGOS EDERTA', '', NULL, '', '', 'EDERTA', NULL, '', '', '', '', NULL, '', '+251 91 470 4013', '', '', '', NULL, '', '2024-11-07 15:30:32', '2024-11-07 15:30:32', NULL),
(172, '13e78112b31a82af2e', 14, 8, 'shume', '', NULL, '', '', 'tolay', NULL, '', '', '', '', NULL, '', '+251 91 272 1524', '', '', '', NULL, '', '2024-11-07 15:31:13', '2024-11-07 15:31:13', NULL),
(173, 'd56a0a54622b874fbe', 16, 3, 'ANGESOM ', '', NULL, '', '', '', NULL, 'MEKELE', '', '', '', NULL, '', '+251 91 480 7050', '', '', '', NULL, '', '2024-11-07 15:32:12', '2024-11-07 15:32:12', NULL),
(174, '04ed6752c87fdcd1c5', 14, 3, 'Aderajew ', '', NULL, '', '', 'maytsebri', NULL, '', '', '', '', NULL, '', '+251 96 275 2221', '', '', '', NULL, '', '2024-11-07 15:32:18', '2024-11-07 15:32:18', NULL),
(175, '688b49cd77606b8169', 14, 8, 'aseresashi deribe', '', NULL, '', '', 'wilkite', NULL, '', '', '', '', NULL, '', '+251 91 233 1591', '', '', '', NULL, '', '2024-11-07 15:35:42', '2024-11-07 15:35:42', NULL),
(176, '140452fa70f3ca8b06', 16, 8, 'KASIMM', '', NULL, '', '', '', NULL, '', '', '', '', NULL, '', '+251 93 300 0139', '', '', '', NULL, '', '2024-11-07 15:37:00', '2024-11-07 15:37:00', NULL),
(177, 'b87008d7019ccedc37', 16, 3, 'KFLOM ', '', NULL, '', '', '', NULL, 'TENBEN', '', '', '', NULL, '', '+251 91 200 5470', '', '', '', NULL, '', '2024-11-07 15:40:02', '2024-11-07 15:40:02', NULL),
(178, '88af51fa168d352683', 19, 10, 'kedir', '', NULL, '', 'Darge', 'Wolkite', NULL, 'Wolkite', '', '', '', NULL, '', '+251 91 224 6491', '', '', '', NULL, '', '2024-11-07 15:40:11', '2024-11-19 14:10:20', NULL),
(179, '4fc4346eca45d236fa', 7, 8, 'Fate Doro', '', NULL, '', '', 'BORNA', NULL, 'YABELO', '', '', '', NULL, '', '+251 91 179 5581', 'Fate Doro', '', '', NULL, '', '2024-11-07 15:40:17', '2024-11-07 15:40:17', NULL),
(180, '7553f325314dbfd289', 7, 8, 'Guy Kos', '', NULL, '', '', 'BORNA', NULL, 'YABELO', '', '', '', NULL, '', '+251 91 172 1156', 'Guy Kos', '', '', NULL, '', '2024-11-07 15:41:51', '2024-11-07 15:41:51', NULL),
(181, '6577eb02660a0bea19', 14, 10, 'balcha tsege ', '', NULL, '', '', 'arebaminchi', NULL, '', '', '', '', NULL, '', '+251 92 086 4722', '', '', '', NULL, '', '2024-11-07 15:42:40', '2024-11-07 15:42:40', NULL),
(182, '507b0f45126186f7e9', 19, 10, 'AYALEW ABUKO', '', NULL, '', '', 'WOLKITE', NULL, '', '', '', '', NULL, '', '+251 91 192 1992', '', '', '', NULL, '', '2024-11-07 15:43:01', '2024-11-07 15:43:01', NULL),
(183, 'f1faf87bce81616acc', 14, 10, 'abenet tibebu ', '', NULL, '', '', 'arebaminchi', NULL, '', '', '', '', NULL, '', '+251 91 670 3121', '', '', '', NULL, '', '2024-11-07 15:43:27', '2024-11-07 15:43:27', NULL),
(184, 'fc8f3c6f593616df18', 7, 8, 'Yisha Ayele', '', NULL, '', '', 'BORNA', NULL, 'YABELO', '', '', '', NULL, '', '+251 91 262 3522', 'Yisha Ayele', '', '', NULL, '', '2024-11-07 15:43:39', '2024-11-07 15:43:39', NULL),
(185, 'c599a3692b08e55294', 14, 10, 'eziqele gudisa', '', NULL, '', '', 'arebaminchi', NULL, '', '', '', '', NULL, '', '+251 91 389 0553', '', '', '', NULL, '', '2024-11-07 15:44:18', '2024-11-07 15:44:18', NULL),
(186, 'a4d23d3f3fd8a85d20', 7, 8, 'Belayi ge/mariyami', '', NULL, '', '', 'BORNA', NULL, 'YABELO', '', '', '', NULL, '', '+251 91 617 8973', 'Belayi ge/mariyami', '', '', NULL, '', '2024-11-07 15:45:01', '2024-11-07 15:45:01', NULL),
(187, '35f83874237e965f35', 14, 10, 'erade enegole', '', NULL, '', '', 'arebaminchi', NULL, '', '', '', '', NULL, '', '+251 91 687 3554', '', '', '', NULL, '', '2024-11-07 15:45:02', '2024-11-07 15:45:02', NULL),
(188, '3052a89fdade656676', 14, 10, 'matusala maredose ', '', NULL, '', '', 'arebaminchi', NULL, '', '', '', '', NULL, '', '+251 91 698 4091', '', '', '', NULL, '', '2024-11-07 15:45:44', '2024-11-07 15:45:44', NULL),
(189, 'ad8c6e04579b6b6644', 14, 10, 'wedefit semeon ', '', NULL, '', '', 'arebaminchi', NULL, '', '', '', '', NULL, '', '+251 91 158 5795', '', '', '', NULL, '', '2024-11-07 15:46:25', '2024-11-07 15:46:25', NULL),
(190, '7b9b5cec474a339918', 7, 8, 'Malicha hala t’eyek’u', '', NULL, '', '', 'BORNA', NULL, 'YABELO', '', '', '', NULL, '', '+251 98 408 3925', 'Malicha hala t’eyek’u', '', '', NULL, '', '2024-11-07 15:46:48', '2024-11-07 15:46:48', NULL),
(191, 'a1d44a2cf0638ed178', 7, 10, 'Deyume desta', '', NULL, '', '', 'Arebamich ', NULL, 'Merabe abaya', '', '', '', NULL, '', '+251 92 657 7755', 'Deyume desta', '', '', NULL, '', '2024-11-08 08:27:51', '2024-11-08 08:27:51', NULL),
(192, '4d4a465ef9025ad017', 7, 8, 'Girima tekile', '', NULL, '', '', 'BORNA', NULL, 'YABELO', '', '', '', NULL, '', '+251 91 617 8872', 'Girima tekile', '', '', NULL, '', '2024-11-08 08:32:33', '2024-11-08 08:32:33', NULL),
(193, 'b1f38e0bf6a6b1e548', 7, 8, ' Wegene bifa', '', NULL, '', '', 'BORNA', NULL, 'YABELO', '', '', '', NULL, '', '+251 91 942 3494', ' Wegene bifa', '', '', NULL, '', '2024-11-08 08:35:07', '2024-11-08 08:35:07', NULL),
(194, '8430986d7d8534ff6a', 7, 8, 'Malicha hala', '', NULL, '', '', 'BORNA', NULL, 'YABELO', '', '', '', NULL, '', '+251 98 408 3925', 'Malicha hala', '', '', NULL, '', '2024-11-08 08:36:32', '2024-11-08 08:36:32', NULL),
(195, 'a598c3eeaff9a12b7f', 19, 10, 'Temesgen Warucha', '', NULL, '', '', 'Arbaminch', NULL, 'Around sodo', '', '', '', NULL, '', '+251 91 347 9051', '', 'Broker', '', NULL, '', '2024-11-08 11:04:17', '2024-11-21 16:36:38', NULL),
(196, '7db331ef3d4e0df513', 19, 10, 'Duresa Bedosa', '', NULL, '', '', 'tolay', NULL, 'Wolkite', '', '', '', NULL, '', '+251 91 175 0035', '', 'Customer', '', NULL, '', '2024-11-08 11:06:17', '2024-11-21 15:29:15', NULL),
(197, 'fecf44ebe375ce146a', 19, 10, 'Shibru Alaye', '', NULL, '', '', 'wolkite', NULL, 'wolkite', '', '', '', NULL, '', '+251 92 494 4614', '', 'customer', '', NULL, '', '2024-11-08 11:09:56', '2024-11-21 15:21:47', NULL),
(198, 'fe09ba934950046cd0', 19, 8, 'Desalegne likasea', '', NULL, '', '', 'Woliso', NULL, 'Woliso', '', '', '', NULL, '', '+251 92 035 2803', '', 'Broker', '', NULL, 'Due to the price of a tractor rises the broker unable to persuade a customers', '2024-11-08 11:21:18', '2024-11-19 17:02:15', NULL),
(199, 'd1e9745b8da2b95223', 19, 8, 'Wegayehu', '', NULL, '', 'Adama', 'WOLKITE', NULL, 'ADAMA ', '', '', '', NULL, '', '+251 91 309 6363', '', 'Broker', '', NULL, '', '2024-11-08 11:26:26', '2024-11-22 14:21:26', NULL),
(200, '6724fd9a79c1af9da4', 19, 10, 'Edris Kemal', '', NULL, '', '', '', NULL, 'Wolkite', '', '', '', NULL, '', '+251 93 152 2827', '', 'Customer', '', NULL, '', '2024-11-08 11:41:14', '2024-11-08 11:41:14', NULL),
(201, 'd684cc97ca5ec3b619', 19, 8, 'Getachew Demesey', '', NULL, '', '', 'Woliso', NULL, '', '', '', '', NULL, '', '+251 91 180 9411', '', '', '', NULL, '', '2024-11-08 11:43:41', '2024-11-08 11:43:41', NULL),
(202, 'b305601e48160b327f', 19, 8, 'Huttesa shorna', '', NULL, '', 'Darge', 'Gujii', NULL, 'Gujii', '', '', '', NULL, '', '+251 91 212 4509', '', '', '', NULL, '', '2024-11-08 11:45:36', '2024-11-20 12:16:13', NULL),
(203, '02586f8c375a7bcf3e', 19, 8, 'Mulualem Teka', '', NULL, '', '', 'Bale', NULL, 'Bale', '', '', '', NULL, '', '+251 91 152 2495', '', '', '', NULL, '', '2024-11-08 11:49:20', '2024-11-08 15:57:39', NULL),
(204, '1c439e3a08e8439214', 14, 1, 'Asetateke', '', NULL, '', '', 'addis abeba', NULL, 'addis abeba', '', '', '', NULL, '', '+251 93 880 8669', '', '', '', NULL, '', '2024-11-09 09:12:19', '2024-11-09 09:12:19', NULL),
(205, '60d10197dfccf24073', 14, 8, 'Ahmed umer', '', NULL, '', '', 'addis abeba', NULL, 'tolay', '', '', '', NULL, '', '+251 91 243 5713', '', '', '', NULL, '', '2024-11-09 09:13:34', '2024-11-09 09:13:34', NULL),
(206, '3dca719d553aa1daa6', 14, 8, 'sami', '', NULL, '', '', '', NULL, 'chinagsen ', '', '', '', NULL, '', '+251 91 383 7424', '', '', '', NULL, '', '2024-11-09 09:27:40', '2024-11-09 09:27:40', NULL),
(207, '69fc945453365b3516', 14, 9, 'abdi ', '', NULL, '', '', '', NULL, 'somali', '', '', '', NULL, '', '+251 91 532 1980', '', '', '', NULL, '', '2024-11-09 09:29:06', '2024-11-09 09:29:06', NULL),
(208, 'eb9b457498db09f436', 14, 12, 'abdusemet ', '', NULL, '', '', '', NULL, 'aresi ', '', '', '', NULL, '', '+251 92 269 4562', '', '', '', NULL, '', '2024-11-09 09:30:49', '2024-11-09 09:30:49', NULL),
(209, '6afc986868a9df1a86', 16, 3, 'Metsihaf', '', NULL, '', '', '', NULL, 'Mekele ', '', '', '', NULL, '', '+251 91 473 4012', '', '', '', NULL, '', '2024-11-09 16:16:10', '2024-11-09 16:16:10', NULL),
(210, '09dacae3f05acea8b5', 11, 8, 'Hasan Hedato', '', NULL, '', '', 'Arsi', NULL, 'bokoji', '', '', '', NULL, '', '+251 91 323 4371', '', 'farmer', '', NULL, '', '2024-11-11 10:18:12', '2024-11-11 10:18:12', NULL),
(211, 'aeff061e16be862ed5', 11, 8, 'Anas Adi', '', NULL, '', '', 'Arsi', NULL, 'Arsi', '', '', '', NULL, '', '+251 92 108 2529', '', '', '', NULL, '', '2024-11-11 10:24:46', '2024-11-11 10:24:46', NULL),
(212, '84c89183b02f945078', 11, 8, 'mindaye megersa', '', NULL, '', '', 'laga tafo', NULL, 'lagatafo', '', '', '', NULL, '', '+251 92 112 9343', '', 'manager', '', NULL, '', '2024-11-11 10:53:55', '2024-11-11 10:53:55', NULL),
(213, '66c3d83618bf6d0d93', 11, 8, 'Bayene', '', NULL, '', '', 'lagatafo', NULL, 'lagatafo', '', '', '', NULL, '', '+251 92 220 0337', '', 'capital goods office manager', '', NULL, '', '2024-11-11 10:55:49', '2024-11-11 10:55:49', NULL),
(214, '139ee26222f9a54d67', 11, 8, 'mariyama', '', NULL, '', '', 'Arsi', NULL, 'Arsi', '', '', '', NULL, '', '+251 92 885 4793', '', 'farmer', '', NULL, '', '2024-11-11 11:01:41', '2024-11-11 11:01:41', NULL),
(215, '55bf20b8f5ae20d78d', 11, 8, 'Mohammed Haji', '', NULL, '', '', 'Arsi', NULL, 'Arsi', '', '', '', NULL, '', '+251 96 098 5426', '', 'farmer', '', NULL, '', '2024-11-11 11:03:07', '2024-11-11 11:03:07', NULL),
(216, 'b44ef316c72fa376ea', 11, 13, 'Rashad Ahmed', '', NULL, '', '', 'wolkite', NULL, 'wolkite', '', '', '', NULL, '', '+251 91 107 7440', '', 'farmer', '', NULL, '', '2024-11-11 11:07:11', '2024-11-11 11:07:11', NULL),
(217, '8d57901655a7c49a93', 11, 8, 'daraje girma', '', NULL, '', '', 'shagar city', NULL, 'mana Abichu sub-city', '', '', '', NULL, '', '+251 91 297 2989', '', 'Agriculture office manager', '', NULL, '', '2024-11-11 11:17:41', '2024-11-11 11:17:41', NULL),
(218, 'fbf59dee6b2645984a', 6, 10, 'GIRMA BELETE', '', NULL, '', '', '', NULL, 'WELAYIT SODO', 'WELAYIT SODO', 'SODO', '', NULL, '', '+251 91 347 7411', 'GIRMA BELETE', 'POTENTIAL ON(DBE)PROCESS', '', NULL, '', '2024-11-11 11:41:56', '2024-11-11 11:43:35', NULL),
(219, '6aa792a3bf129dee33', 6, 10, 'ERMIYAS PORA', '', NULL, '', '', '', NULL, 'WELAYIT SODO', 'WELAYIT', '', '', NULL, '', '+251 91 005 3222', 'ERMIYAS PORA', 'LIZE FINANCE GM', '', NULL, '', '2024-11-11 14:33:17', '2024-11-11 14:33:17', NULL),
(220, '30fd6c544ae7b555d4', 6, 1, 'Biruk Behailu', '0048375853', NULL, '', '', '', NULL, 'Addis Abeba', '', '', '', NULL, '', '+251 93 050 5373', 'Biruk Behailu', 'POTENTIAL ON (DBE) PROCESS ', '', NULL, '125 HP ', '2024-11-11 15:12:31', '2024-11-11 15:12:31', NULL),
(221, '4c147652e925bcd232', 23, 9, 'Yusuf Gode', '', NULL, '', '', '', NULL, 'GODE', '', '', '', NULL, '', '+251 91 521 8638', 'yusuf gode', 'broker', '', NULL, '', '2024-11-11 15:13:57', '2024-11-11 15:13:57', NULL),
(222, '4e2ce9656fccf8fc48', 22, 8, 'Hurbe Lenjiso', '', NULL, '', '', 'nekemet', NULL, 'nekemet', '', '', '', NULL, '', '+251 91 219 5378', 'Hurbe Lenjiso', '', '', NULL, '', '2024-11-11 15:40:48', '2024-11-11 15:40:48', NULL),
(223, '7a7fbb109d62946fdc', 22, 8, 'Getu Worku', '', NULL, '', '', '', NULL, 'metu', '', '', '', NULL, '', '+251 91 172 1926', 'Getu Worku', 'Faremer', '', NULL, '', '2024-11-11 15:42:17', '2024-11-16 15:42:57', NULL),
(224, '4cc46a9833c27af587', 6, 10, 'Dawit Negate', '', NULL, '', '', '', NULL, 'WELAYIT SODO', 'WELAYIT', ' SODO', '', NULL, '', '+251 92 622 4465', 'Dawit Negate', 'POTENTIAL ON (DBE) PROCESS', '', NULL, '', '2024-11-11 15:42:49', '2024-11-11 15:42:49', NULL),
(225, '9eee76411ab9c4dac0', 19, 10, 'Gera Dima', '0020175150', NULL, '', '', '', NULL, 'Mizan', '', '', '', NULL, '', '+251 91 913 5016', '', 'Customer', '', NULL, '', '2024-11-11 16:42:08', '2024-11-11 16:42:08', NULL),
(226, '8defb16af3e015b9de', 22, 8, 'Reha terding', '', NULL, '', '', '', NULL, 'metu', '', '', '', NULL, '', '+251 91 124 0481', 'Reha terding', 'Faremer', '', NULL, '', '2024-11-11 16:42:32', '2024-11-11 16:42:32', NULL);
INSERT INTO `clients` (`id`, `hash_id`, `user_id`, `region_id`, `title`, `tin`, `vat`, `gender`, `address`, `city`, `sub_city`, `place`, `zone`, `wereda`, `kebele`, `house_number`, `web`, `phone`, `contact_person`, `position`, `primary_email`, `secondary_email`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(227, '46be1408227ae98b87', 22, 8, 'Abebe G/mariam', '', NULL, '', '', '', NULL, 'metu', '', '', '', NULL, '', '+251 91 219 7928', 'Abebe G/mariam', 'Faremer', '', NULL, '', '2024-11-11 16:44:20', '2024-11-11 16:44:20', NULL),
(228, '35ef42650acb606357', 22, 8, 'Guta bonsa', '', NULL, '', '', '', NULL, 'meki', '', '', '', NULL, '', '+251 91 017 0993', 'Guta bonsa', 'Faremer', '', NULL, '', '2024-11-11 16:48:24', '2024-11-11 16:48:24', NULL),
(229, 'f24b6b9ca0d0682e29', 19, 8, 'Dmese kebed', '', NULL, '', '', '', NULL, 'Tolay', '', '', '', NULL, '', '+251 91 311 1419', '', '', '', NULL, '', '2024-11-11 16:50:18', '2024-11-11 16:50:18', NULL),
(230, '319038a13ace1f0487', 22, 8, 'Shemelse adane', '', NULL, '', '', '', NULL, 'meki', '', '', '', NULL, '', '+251 91 214 9001', 'Shemelse adane', '', '', NULL, '', '2024-11-11 16:51:08', '2024-11-11 16:51:08', NULL),
(231, '498f610639dcec1d91', 19, 8, 'Desalegne ', '', NULL, '', '', '', NULL, 'ARSI', '', '', '', NULL, '', '+251 91 174 6554', '', '', '', NULL, '', '2024-11-11 16:56:54', '2024-11-21 14:42:52', NULL),
(232, '891286d5266c7ebc29', 19, 8, 'CHERU GIRMA', '', NULL, '', 'Tolay', 'WOLKITE', NULL, 'Tolay', '', '', 'Wolkite', NULL, '', '+251 94 056 6025', '', 'Broker', '', NULL, '', '2024-11-11 17:04:12', '2024-11-11 17:04:12', NULL),
(233, '5caaeeeb8af4d70b46', 6, 10, 'Sisay Yeshawu', '', NULL, '', '', '', NULL, 'Wolayita Sodo', 'Wolayita ', '', '', NULL, '', '+251 91 925 7712', 'Sisay Yeshawu ', 'Potential on investor ', '', NULL, '', '2024-11-11 18:37:56', '2024-11-11 18:37:56', NULL),
(234, '0fafaa6b8ffcfcf23d', 7, 10, 'Agricultural development farm', '', NULL, '', '', 'AREBAMICH', NULL, 'GAMO', '', '', '', NULL, '', '+251 92 451 0803', 'Dr Demissie Admasu', 'CEO', '', NULL, 'They need 26hp &20hp i gave them proforma', '2024-11-12 08:43:41', '2024-11-12 08:47:56', NULL),
(235, '9226284781b61f41b8', 6, 10, 'Tegenwork Yohanes', '', NULL, '', '', '', NULL, 'Welaiyta Sodo', 'Welaiyta', 'kendo kosha ', '', NULL, '', '+251 92 094 3010', 'Tegenwork Yohanes', 'Potential on (zemn Bank) Investor', '', NULL, '', '2024-11-12 15:00:32', '2024-11-12 15:00:32', NULL),
(236, '4ad0ce302964517a5f', 6, 10, 'Mengistu Lema', '', NULL, '', '', '', NULL, 'Welayita Sodo', 'Welayita ', 'Damot Bale', '', NULL, '', '+251 91 683 5362', 'Mengistu Lema', 'Potential on (DBE) ', '', NULL, '', '2024-11-12 15:13:32', '2024-11-12 15:13:32', NULL),
(237, '9aab2a37c843821c81', 19, 10, 'Demesew Bogale Mekonen', '', NULL, '', '', '', NULL, 'Hossana', '', '', '', NULL, '', '+251 91 153 7611', '', '', '', NULL, 'We had a discussion with this person, and he is currently performed as a broker around that area. He is giving information about Sonalika tractor for a people related to agriculture and mechanization. ', '2024-11-12 15:55:00', '2024-11-20 12:12:15', NULL),
(238, '05a5be03b3877a8bd4', 14, 8, 'miss lelise hundesa', '', NULL, '', '', 'obda', NULL, 'obda', '', '', '', NULL, '', '+251 96 881 1462', 'miss lelise hundesa', '', '', NULL, '', '2024-11-12 16:54:38', '2024-11-12 19:22:38', NULL),
(239, 'd780577680974cd0a6', 14, 8, 'aden mamo ', '', NULL, '', '', 'dareto ', NULL, 'dareto ', '', '', '', NULL, '', '+251 91 275 8534', '', '', '', NULL, '', '2024-11-12 17:03:26', '2024-11-12 17:03:26', NULL),
(240, '469c15b02f1d0764d0', 22, 8, 'Liiban Dirree', '', NULL, '', '', '', NULL, 'Dubluq', '', '', '', NULL, '', '+251 91 173 0134', 'Liiban Dirree', 'Faremer', '', NULL, '', '2024-11-13 11:18:34', '2024-11-13 11:18:34', NULL),
(241, 'a4388c8c91db99e798', 22, 8, 'Abdi Gurraacha', '', NULL, '', '', '', NULL, 'Dubluq', '', '', '', NULL, '', '+251 91 139 7791', 'Abdi Gurraacha', 'Faremer', '', NULL, '', '2024-11-13 11:20:15', '2024-11-13 11:20:15', NULL),
(242, '77f3a5e03cdb0851a7', 22, 8, 'Aden Ali Wariyo', '', NULL, '', '', '', NULL, 'Borana', '', '', '', NULL, '', '+251 91 106 7181', 'Aden Ali Wariyo', 'Faremer', '', NULL, '', '2024-11-13 11:21:40', '2024-11-13 11:21:40', NULL),
(243, 'bb23259666c0b9d7a3', 22, 8, 'Guyo Tara', '', NULL, '', '', '', NULL, 'Dubuluq', '', '', '', NULL, '', '+251 98 239 9650', 'Guyo Tara', 'Faremer', '', NULL, '', '2024-11-13 11:25:08', '2024-11-13 11:25:08', NULL),
(244, '103279ebbe367f00ef', 22, 8, 'Galgalo Dida', '', NULL, '', '', '', NULL, 'Dubluq', '', '', '', NULL, '', '+251 92 022 6012', 'Galgalo Dida', 'Faremer', '', NULL, '', '2024-11-13 11:26:45', '2024-11-13 11:26:45', NULL),
(245, 'cf0060a1c69203a883', 22, 8, 'Kadiro Abdulqadir', '', NULL, '', '', '', NULL, 'Dubluq', '', '', '', NULL, '', '+251 95 526 6224', 'Kadiro Abdulqadir', 'Faremer', '', NULL, '', '2024-11-13 11:32:50', '2024-11-13 11:32:50', NULL),
(246, '5f379bd84dc5cbde12', 22, 8, 'Abdi Bafiqadu', '', NULL, '', '', '', NULL, 'Borana', '', '', '', NULL, '', '+251 96 133 3644', 'Abdi Bafiqadu', 'Faremer', '', NULL, '', '2024-11-13 11:34:15', '2024-11-13 11:34:15', NULL),
(247, 'ac532e820b31129738', 22, 8, 'Abduraman Hajji', '', NULL, '', '', '', NULL, 'Borena', '', '', '', NULL, '', '+251 91 298 5001', 'Abduraman Hajji', 'Faremer', '', NULL, '', '2024-11-13 11:35:41', '2024-11-13 11:35:41', NULL),
(248, '82f89732104840df70', 22, 8, 'Abaguddo Huqqaa', '', NULL, '', '', '', NULL, 'borena', '', '', '', NULL, '', '+251 94 591 0429', 'Abaguddo Huqqaa', 'Faremer', '', NULL, '', '2024-11-13 11:37:28', '2024-11-13 11:37:28', NULL),
(249, 'd8a8b69c06c039815b', 22, 8, 'Dawit', '', NULL, '', '', '', NULL, 'metu', '', '', '', NULL, '', '+251 92 594 9395', 'Dawit', 'Faremer', '', NULL, '', '2024-11-13 11:39:44', '2024-11-13 11:39:44', NULL),
(250, 'e39a47415b2f114b67', 22, 8, 'Abebe', '', NULL, '', '', '', NULL, 'metu', '', '', '', NULL, '', '+251 91 219 7929', 'Abebe', 'Faremer', '', NULL, '', '2024-11-13 11:43:08', '2024-11-13 11:43:08', NULL),
(251, '08282515c3e9c7aeb7', 6, 8, 'Meaza Bkeru', '', NULL, '', '', '', NULL, 'Arsi negele', 'Merabe Arsi', 'Arsi negele', '', NULL, '', '+251 91 343 0089', 'Meaza Bekru', 'Potential on bank ', '', NULL, '', '2024-11-13 12:30:43', '2024-11-13 12:30:43', NULL),
(252, 'e80e39d1e4e1fbed08', 6, 1, 'Negussi Asefahe', '', NULL, '', '', '', NULL, 'Addis Ababa ', '', '', '', NULL, '', '+251 91 120 1565', 'Negussi Asefahe', 'Potential on Cash ', '', NULL, '', '2024-11-13 12:40:38', '2024-11-13 12:40:38', NULL),
(253, 'dd5f08b0e22115869e', 19, 10, 'Abrham Basa', '', NULL, '', 'Dimtu', 'sodo', NULL, 'Blate', '', 'Duguna Fango', '', NULL, '', '+251 92 642 2999', '', 'Broker', '', NULL, 'This broker knows someone with a buying interest of 125 hp.', '2024-11-13 14:35:04', '2024-11-13 14:35:04', NULL),
(254, 'b0c90d864af5fa5b8c', 19, 8, 'Abera Kuma', '', NULL, '', '', 'Wolsio', NULL, 'Woliso', '', '', '', NULL, '', '+251 94 127 7147', '', '', '', NULL, 'He is an existing customer,recently he has intention to buy 90HP tractor with his friends through bank also he knows people with a buying interest.', '2024-11-13 15:00:07', '2024-11-13 15:00:07', NULL),
(255, '1dee41d169eaff220d', 22, 8, 'Bonsana and family ', '', NULL, '', '', '', NULL, 'meki', '', '', '', NULL, '', '+251 93 629 1269', 'Bonsana and family ', 'Faremer', '', NULL, '', '2024-11-13 15:09:49', '2024-11-13 15:09:49', NULL),
(256, '630f46fb5ad7f3d201', 22, 8, 'Huregesa Dolo', '', NULL, '', '', '', NULL, 'Arisi negele', '', '', '', NULL, '', '+251 91 343 3603', '91Huregesa dolo3433603', 'Faremer', '', NULL, '', '2024-11-13 15:12:50', '2024-11-16 16:45:20', NULL),
(257, 'd52c84b272e8926523', 22, 8, 'Mulugeta zewde ', '', NULL, '', '', '', NULL, 'Aresenegele ', '', '', '', NULL, '', '+251 91 199 2049', 'Mulugeta zewde ', 'Faremer', '', NULL, '', '2024-11-13 15:14:46', '2024-11-13 15:14:46', NULL),
(258, '75b90df9e8b0dd32c3', 22, 3, 'Abushe girema', '', NULL, '', '', '', NULL, 'mekele', '', '', '', NULL, '', '+251 98 583 4242', 'Abushe girema', 'Faremer', '', NULL, '', '2024-11-13 15:17:58', '2024-11-13 15:17:58', NULL),
(259, 'cc361a899534cae0b4', 22, 8, 'Abile bdsa', '', NULL, '', '', '', NULL, 'shashemene', '', '', '', NULL, '', '+251 91 558 9540', 'Abile bdsa', 'Faremer', '', NULL, '', '2024-11-13 15:19:36', '2024-11-13 15:19:36', NULL),
(260, '99ad563b99afd48da1', 22, 8, 'Hayile', '', NULL, '', '', '', NULL, 'jimma', '', '', '', NULL, '', '+251 91 062 4878', 'Hayile', 'Faremer', '', NULL, '', '2024-11-13 15:21:07', '2024-11-13 15:21:07', NULL),
(261, 'fcb3f690415c46265d', 22, 8, 'kasaun', '', NULL, '', '', '', NULL, 'jimma', '', '', '', NULL, '', '+251 91 080 0227', 'kasaun', 'Faremer', '', NULL, '', '2024-11-13 15:23:11', '2024-11-13 15:23:11', NULL),
(262, '596ed3efa527b0c7c5', 22, 8, 'Birehanu direba', '', NULL, '', '', '', NULL, 'bale', '', '', '', NULL, '', '+251 92 724 0288', 'Birehanu direba', '', '', NULL, '', '2024-11-13 15:24:09', '2024-11-13 15:24:09', NULL),
(263, '24796fd17330142685', 22, 3, 'Ademe tigabu', '', NULL, '', '', '', NULL, 'mekele', '', '', '', NULL, '', '+251 91 037 5539', 'Ademe tigabu', 'Faremer', '', NULL, '', '2024-11-13 15:25:24', '2024-11-13 15:25:24', NULL),
(264, '0ae2508b912f6c2253', 22, 8, 'Kufa abu', '', NULL, '', '', '', NULL, 'bale', '', '', '', NULL, '', '+251 91 558 9538', 'Kufa abu', 'Faremer', '', NULL, '', '2024-11-13 15:28:18', '2024-11-13 15:28:18', NULL),
(265, 'add04800fa24bef1ca', 22, 8, 'Dibo tuke ', '', NULL, '', '', '', NULL, 'shashemene', '', '', '', NULL, '', '+251 91 654 3234', 'Dibo tuke ', 'Faremer', '', NULL, '', '2024-11-13 15:31:02', '2024-11-13 15:31:02', NULL),
(266, 'cf339dce4e6445369a', 22, 6, 'Atalay Asgedom', '', NULL, '', '', '', NULL, 'Gabella', '', '', '', NULL, '', '+251 91 349 5055', 'Atalay Asgedom', 'Faremer', '', NULL, '', '2024-11-13 15:32:19', '2024-11-13 15:32:19', NULL),
(267, '7f9223f2cca5a0ccc3', 19, 10, 'Adeferes yetimgeta', '', NULL, '', 'Tolay', 'wolkite', NULL, 'Tolay', '', '', '', NULL, '', '+251 93 661 3805', '', '', '', NULL, 'Due to political instability around that area, he is currently not working. ', '2024-11-13 15:33:38', '2024-11-21 11:39:30', NULL),
(268, '94d70870f827a6bb45', 22, 8, ' bunu bedeleh union ', '', NULL, '', '', '', NULL, 'metu', '', '', '', NULL, '', '+251 93 600 9438', 'Eyuel', 'union G/M', '', NULL, '', '2024-11-13 15:44:17', '2024-11-13 15:44:17', NULL),
(269, 'b1a699e844383c11df', 22, 10, 'Dagne daba', '', NULL, '', '', '', NULL, 'welekity', '', '', '', NULL, '', '+251 94 432 8954', 'Dagne daba', 'Faremer', '', NULL, '', '2024-11-13 15:45:56', '2024-11-13 15:45:56', NULL),
(270, 'bdac95b4944e8ff516', 22, 10, 'Esmale', '', NULL, '', '', '', NULL, 'welekity', '', '', '', NULL, '', '+251 96 745 1321', 'Esmale', 'Faremer', '', NULL, '', '2024-11-13 15:47:51', '2024-11-13 15:47:51', NULL),
(271, 'f2be6491749d7005fb', 22, 10, 'Bilca Gizaw', '', NULL, '', '', '', NULL, 'welekity', '', '', '', NULL, '', '+251 92 925 5490', 'Bilca Gizaw', 'Faremer', '', NULL, '', '2024-11-13 15:57:44', '2024-11-13 15:57:44', NULL),
(272, 'c2cc01dabe84f67e4a', 22, 8, 'Lema Abera', '', NULL, '', '', '', NULL, 'bale', '', '', '', NULL, '', '+251 91 289 9458', 'Lema Abera', '', '', NULL, '', '2024-11-13 15:59:19', '2024-11-13 15:59:19', NULL),
(273, '765482e4271fd85614', 22, 8, 'Abubekere ', '', NULL, '', '', '', NULL, 'bale', '', '', '', NULL, '', '+251 91 289 9457', 'Abubekere ', '', '', NULL, '', '2024-11-13 16:01:22', '2024-11-13 16:01:22', NULL),
(274, '0f6508e3f349bed5c5', 22, 8, 'kenani gutu and his friends modern agricultural work', '', NULL, '', '', '', NULL, 'Sayi', '', '', '', NULL, '', '+251 91 309 0579', 'kenani', 'Faremer', '', NULL, '', '2024-11-13 16:05:11', '2024-11-13 16:05:11', NULL),
(275, '28f0be6f3df12cb6d0', 22, 8, 'gemechu sisay and his friends modern agricultural work', '', NULL, '', '', '', NULL, 'Sayi', '', '', '', NULL, '', '+251 91 771 4450', 'Gemechu', 'Faremer', '', NULL, '', '2024-11-13 16:23:39', '2024-11-13 16:23:39', NULL),
(276, 'c132f1d1fe2bc1a6ef', 22, 8, 'Bunguli beyene and his friends modern agricultural work', '', NULL, '', '', '', NULL, 'sayi', '', '', '', NULL, '', '+251 96 579 5174', 'Bunguli beyene and his friends modern agricultural work', 'Faremer', '', NULL, '', '2024-11-13 16:26:00', '2024-11-13 16:26:00', NULL),
(277, '657ae5265de1068df7', 22, 8, 'Berecha takele and his friends modern agricultural work', '', NULL, '', '', '', NULL, 'Sayi', '', '', '', NULL, '', '+251 91 309 0576', 'Berecha takele', 'Faremer', '', NULL, '', '2024-11-13 16:31:52', '2024-11-13 16:31:52', NULL),
(278, 'ccb4a49630ca334a76', 22, 8, 'SIMALE TAMERAT AND FRIENDS', '', NULL, '', '', '', NULL, 'sayi', '', '', '', NULL, '', '+251 91 309 0575', 'SIMALE ', 'Faremer', '', NULL, '', '2024-11-13 16:32:56', '2024-11-13 16:32:56', NULL),
(279, '167e606de4994d116a', 22, 8, 'AYELU DEBESA YADETA', '', NULL, '', '', '', NULL, 'Sayi', '', '', '', NULL, '', '+251 91 041 3727', 'AYELU ', 'Faremer', '', NULL, '', '2024-11-13 16:33:52', '2024-11-13 16:33:52', NULL),
(280, '3d6c0361de9fdd34db', 22, 8, 'Musa', '', NULL, '', '', '', NULL, 'Shashemene', '', '', '', NULL, '', '+251 91 309 0572', 'Musa', '', '', NULL, '', '2024-11-13 16:36:22', '2024-11-13 16:36:22', NULL),
(281, '74735aca907255a0c5', 22, 10, 'Mulugeta Tolera', '', NULL, '', '', '', NULL, 'welekity', '', '', '', NULL, '', '+251 91 472 0022', 'Mulugeta Tolera', 'Faremer', '', NULL, '', '2024-11-13 16:46:38', '2024-11-13 16:46:38', NULL),
(282, '9fc9b25342eeff557f', 22, 10, 'Melese Berihun and semen', '', NULL, '', '', '', NULL, 'welekity', '', '', '', NULL, '', '+251 91 136 7516', 'Melese Berihun and semen', '', '', NULL, '', '2024-11-14 10:12:25', '2024-11-14 10:12:25', NULL),
(283, '50fff44f56abaae9ed', 22, 8, 'Workineh', '', NULL, '', '', '', NULL, 'alemetena', '', '', '', NULL, '', '+251 91 295 2435', 'Workineh', 'faremer', '', NULL, '', '2024-11-14 10:13:25', '2024-11-14 10:13:25', NULL),
(284, '20a4492791ce0858dc', 22, 8, 'Alemaze husen ', '', NULL, '', '', '', NULL, 'welayeta', '', '', '', NULL, '', '+251 91 190 2500', 'Alemaze husen ', 'Faremer', '', NULL, '', '2024-11-14 10:15:03', '2024-11-14 10:15:03', NULL),
(285, '24820eceaae95852f6', 22, 8, 'Tofik Yuya', '', NULL, '', '', '', NULL, 'Nono', '', '', '', NULL, '', '+251 92 357 5574', 'Tofik Yuya', 'Faremer', '', NULL, '', '2024-11-14 10:20:54', '2024-11-14 10:20:54', NULL),
(286, '03f6b5a8cfa2378fbd', 22, 8, 'Zawude Adula', '', NULL, '', '', '', NULL, 'metu', '', '', '', NULL, '', '+251 91 167 4184', 'Zawude Adula', 'Faremer', '', NULL, '', '2024-11-14 10:26:45', '2024-11-14 10:26:45', NULL),
(287, 'ea17a93c76d87ee277', 22, 1, 'Mengistu Tadesse', '', NULL, '', '', '', NULL, 'addis ababa', '', '', '', NULL, '', '+251 91 192 5123', 'Mengistu Tadesse', 'investor', '', NULL, '', '2024-11-14 10:29:00', '2024-11-14 10:29:00', NULL),
(288, '247dbe3e330c63daa4', 22, 8, 'Hbduraman', '', NULL, '', '', '', NULL, 'borana', '', '', '', NULL, '', '+251 91 298 5002', 'Hbduraman', 'Faremer', '', NULL, '', '2024-11-14 10:46:44', '2024-11-14 10:46:44', NULL),
(289, 'a3719f98eb5a9473fb', 22, 8, 'Dechasa Menite', '', NULL, '', '', '', NULL, 'metu', '', '', '', NULL, '', '+251 93 007 6434', 'Dechasa Menite', 'Faremer', '', NULL, '', '2024-11-14 10:47:40', '2024-11-14 10:47:40', NULL),
(290, '792987919fe9ec9c3e', 22, 8, 'Adugna Habate', '', NULL, '', '', '', NULL, 'Metu', '', '', '', NULL, '', '+251 91 149 2735', 'Adugna Habate', '', '', NULL, '', '2024-11-14 10:48:40', '2024-11-14 10:48:40', NULL),
(291, '21b7714634877b2146', 22, 8, 'Negese Tesema ', '', NULL, '', '', '', NULL, 'meki', '', '', '', NULL, '', '+251 92 043 9301', 'Negese Tesema ', 'Faremer', '', NULL, '', '2024-11-14 10:55:14', '2024-11-14 10:55:14', NULL),
(292, 'f499c015919206239f', 22, 8, 'Abedusemede ', '', NULL, '', '', '', NULL, 'chenagesen', '', '', '', NULL, '', '+251 91 508 2153', 'Abedusemede ', 'Faremer', '', NULL, '', '2024-11-14 10:56:34', '2024-11-14 10:56:34', NULL),
(293, '9932e97c7e242199bf', 22, 3, 'Mulugeta Haylu', '', NULL, '', '', '', NULL, 'Adiwa', '', '', '', NULL, '', '+251 91 425 2583', 'Mulugeta Haylu', 'Faremer', '', NULL, '', '2024-11-14 11:15:59', '2024-11-14 11:15:59', NULL),
(294, '3cce5512393a16b8b6', 22, 3, 'Shferaw', '', NULL, '', '', '', NULL, 'humera', '', '', '', NULL, '', '+251 92 087 0613', 'Shferaw', 'Faremer', '', NULL, '', '2024-11-14 11:19:17', '2024-11-14 11:19:17', NULL),
(295, 'bf157ffee4e6043cc5', 22, 8, 'Nagash', '', NULL, '', '', '', NULL, 'Bale', '', '', '', NULL, '', '+251 91 199 1206', 'Nagash', 'Faremer', '', NULL, '', '2024-11-14 11:20:43', '2024-11-14 11:20:43', NULL),
(296, '88d8a19b13b62f9f70', 22, 8, 'Belaye', '', NULL, '', '', '', NULL, 'bale', '', '', '', NULL, '', '+251 91 122 7751', 'Belaye', 'Faremer', '', NULL, '', '2024-11-14 11:22:14', '2024-11-14 11:22:14', NULL),
(297, '6fdab8820adaf83f2e', 22, 3, 'G/egeziyaber G/Mariyam', '', NULL, '', '', '', NULL, 'mekelle', '', '', '', NULL, '', '+251 95 584 6267', 'G/egeziyaber G/Mariyam', 'Faremer', '', NULL, '', '2024-11-14 11:25:11', '2024-11-14 11:25:11', NULL),
(298, '89733fb8f26a798b99', 22, 8, 'Nagasa Tesema', '', NULL, '', '', '', NULL, 'deberezeyite', '', '', '', NULL, '', '+251 92 043 9302', 'Nagasa Tesema', '', '', NULL, '', '2024-11-14 11:28:11', '2024-11-14 11:28:11', NULL),
(299, '8cc279367034aaf3dc', 22, 8, 'Naga Duguma', '', NULL, '', '', '', NULL, 'oromia', '', '', '', NULL, '', '+251 91 244 8059', 'Naga Duguma', '', '', NULL, '', '2024-11-14 11:29:54', '2024-11-14 11:29:54', NULL),
(300, 'eb2894d8c50e1352a7', 6, 13, 'Andalem Gutin', '', NULL, '', '', '', NULL, 'Mizan tefri', 'Mizan Aman', 'Dima', '', NULL, '', '+251 91 316 2475', 'Andalem Gutin', 'Potential on Cash', '', NULL, '', '2024-11-14 12:01:51', '2024-11-14 17:55:00', NULL),
(301, 'ad4a6ee842d9d112c0', 6, 1, 'Dr Eyasu ', '', NULL, '', '', '', NULL, 'Addis Ababa ', '', '', '', NULL, '', '+251 91 315 2431', 'Dr Eyasu', 'Potential on Cash ', '', NULL, '', '2024-11-14 14:30:11', '2024-11-14 14:30:11', NULL),
(302, '9e1557b2eabcc718f9', 11, 8, 'Abdi Mohammed', '', NULL, '', '', 'yabelo', NULL, 'borena', '', '', '', NULL, '', '+251 90 702 6457', 'Abdi Mohammed', '', '', NULL, '', '2024-11-15 11:52:21', '2024-11-16 15:42:35', NULL),
(303, '6f2547d479bd25902b', 6, 13, 'TESHOM MULATU', '', NULL, '', '', '', NULL, 'BUTAJIRA', 'MISERAQ GURAGE', 'SODO', '', NULL, '', '+251 91 297 2744', 'TESHOM MULATU', 'POTENTIALE ON (DBE) PROCESS', '', NULL, '', '2024-11-15 12:21:20', '2024-11-15 12:21:20', NULL),
(304, 'f2181369da7694d55c', 11, 8, 'kasim', '', NULL, '', '', '', NULL, 'wolkite', '', '', '', NULL, '', '+251 90 660 9148', '', 'brocker', '', NULL, '', '2024-11-15 12:26:30', '2024-11-15 12:26:30', NULL),
(305, '3639f3f5c4a5f58695', 6, 13, 'DEBOCH TADELE', '', NULL, '', '', '', NULL, 'BUTAJIRA', 'MISERAQ GURAGE', 'SODO', '', NULL, '', '+251 90 934 3651', 'DEBOCH TADELE', 'POTENTIALE  ON (DBE) PROCESS', '', NULL, '', '2024-11-15 14:37:53', '2024-11-15 14:38:28', NULL),
(306, '037c87c2301a7d4b54', 6, 13, 'TEFERA MEKONEN', '', NULL, '', '', '', NULL, 'BUTAJIRA', 'MISERAQ GURAGE', ' MISERAQ MISQAN', '', NULL, '', '+251 91 322 5553', 'TEFERA MEKONEN', 'POTENTIALE  ON (DBE) PROCESS', '', NULL, '', '2024-11-15 15:02:16', '2024-11-15 15:02:16', NULL),
(307, '8ac79484edbd9ecaae', 6, 13, 'IBRAHIM REDE', '0045645420', NULL, '', '', '', NULL, 'BUTAJIRA', 'MISERAQ GURAGE', 'MISERAQ MISQAN', '', NULL, '', '+251 91 630 5253', 'IBRAHIM REDE', 'POTENTIALE ON (DBE) PROCESS', '', NULL, '', '2024-11-15 15:08:00', '2024-11-16 04:01:34', NULL),
(308, 'f82484e2825f5dff23', 6, 13, 'ABEBE AWEDY', '', NULL, '', '', '', NULL, 'ANEGACHA', 'DURAME', 'ANEGACHA', '', NULL, '', '+251 92 642 8089', 'ABEBE AWEDY', '', '', NULL, '', '2024-11-15 18:11:57', '2024-11-15 18:11:57', NULL),
(309, 'b0fe681be9db82cd63', 6, 13, 'WENDEMU BOGALE', '', NULL, '', '', '', NULL, 'ANGACHA', 'DURAME', 'ANGACHA', '', NULL, '', '+251 91 326 6543', 'WENDEMU BOGALE', '', '', NULL, '', '2024-11-15 18:13:00', '2024-11-15 18:13:00', NULL),
(310, 'd155f61f365ced0532', 6, 13, 'DESTA SHENQO', '', NULL, '', '', '', NULL, 'ANGACHA', 'DURAME', 'ANGACHA', '', NULL, '', '+251 99 318 9613', 'DESTA SHENQO', '', '', NULL, '', '2024-11-15 18:14:45', '2024-11-15 18:14:45', NULL),
(311, '9ae9926502c9aae85e', 6, 13, 'TAREQIGN LOBONEGO', '', NULL, '', '', '', NULL, 'ANGACHA', 'DURAME', 'ANGACHA', '', NULL, '', '+251 91 330 6127', 'TAREQIGN LOBONEGO', '', '', NULL, '', '2024-11-15 18:16:34', '2024-11-15 18:16:34', NULL),
(312, '1bedf457517ff2bc61', 6, 13, 'ABERA MATIWOS', '', NULL, '', '', '', NULL, 'ANGACHA', 'DURAME', 'ANGACHA', '', NULL, '', '+251 91 200 3987', 'ABERA MATIWOS', '', '', NULL, '', '2024-11-15 18:17:44', '2024-11-15 18:17:44', NULL),
(313, 'd96756c824a316854d', 6, 13, 'Jemal Sarko', '', NULL, '', '', '', NULL, 'Misraq Misqan ', 'Misraq Gurage', 'Misraq Misqan', '', NULL, '', '+251 91 384 2742', 'Jemal Sarko ', 'Potential on DBE process ', '', NULL, '', '2024-11-16 15:44:25', '2024-11-16 15:44:25', NULL),
(314, '48150c17a0125b6fc8', 19, 10, 'Yalew wendimkun', '', NULL, '', '', '', NULL, 'Welkite', '', '', '', NULL, '', '+251 91 034 0155', '', '', '', NULL, '', '2024-11-17 14:54:52', '2024-11-17 14:54:52', NULL),
(315, '267841ae937fd67d35', 19, 8, 'Gosa Niguse woldegiorgise', '', NULL, '', '', 'Bale', NULL, 'GASERA', '', '', '', NULL, '', '+251 91 240 0488', '', '', '', NULL, '', '2024-11-17 15:11:46', '2024-11-17 16:57:37', NULL),
(316, 'a343e435f9ba40d514', 19, 6, 'Antenehe keta', '', NULL, '', '', '', NULL, 'GAMBELA', '', '', '', NULL, '', '+251 93 439 6085', '', '', '', NULL, '', '2024-11-17 15:16:54', '2024-11-17 15:16:54', NULL),
(317, '696af7052bb3eef3b1', 11, 8, 'garamo', '', NULL, '', '', 'laga tafo', NULL, 'laga tafo', '', 'dembel tafo', '', NULL, '', '+251 92 017 6599', '', 'agriculture office manager', '', NULL, '', '2024-11-18 10:42:38', '2024-11-18 10:42:38', NULL),
(318, '6ddd799742ce0453b5', 11, 8, 'mohammed Abuna', '', NULL, '', '', 'zeway', NULL, 'zeway', '', '', '', NULL, '', '+251 95 369 7827', '', '', '', NULL, '', '2024-11-18 11:03:08', '2024-11-18 11:03:08', NULL),
(319, '2818bcd09e9d49fca2', 22, 8, 'Gena Tiba', '', NULL, '', '', '', NULL, 'Arisi', '', '', '', NULL, '', '+251 91 281 2797', 'Gena Tiba', 'Faremer', '', NULL, '', '2024-11-18 11:46:07', '2024-11-18 11:46:07', NULL),
(320, '4b6959501ebcd32185', 11, 8, 'girma', '', NULL, '', '', 'mojo', NULL, 'mojo', '', '', '', NULL, '', '+251 91 336 0223', '', 'farmer', '', NULL, '', '2024-11-18 11:57:50', '2024-11-18 11:57:50', NULL),
(321, '1cbbbe4d6620b257ff', 6, 6, 'Solomon  Tsegay', '', NULL, '', '', '', NULL, 'Gambela', 'Majing ', '', '', NULL, '', '+251 93 877 8181', 'Solomon  Tsegay', 'Potential on Bank', '', NULL, '', '2024-11-18 12:11:15', '2024-11-18 12:11:15', NULL),
(322, '5e9297e3db11b45cb7', 14, 8, 'Derbe kudima ', '', NULL, '', '', '', NULL, 'woliso', '', 'amaya', 'shonke', NULL, '', '+251 92 995 8271', '', '', '', NULL, '', '2024-11-18 12:14:26', '2024-11-18 12:14:26', NULL),
(323, '5e29409379fcf97195', 14, 8, 'kumla bulo', '', NULL, '', '', '', NULL, 'woliso', '', 'amaya', 'tilo lala', NULL, '', '+251 92 484 0287', '', '', '', NULL, '', '2024-11-18 12:16:29', '2024-11-18 12:16:29', NULL),
(324, '027c0064411a50ef0e', 14, 8, 'Ayanesa beqala ', '', NULL, '', '', '', NULL, 'woliso', '', 'amaya ', 'tiro lala', NULL, '', '+251 92 114 8949', '', '', '', NULL, '', '2024-11-18 12:18:28', '2024-11-18 12:18:28', NULL),
(325, '8ad7af990da22f5360', 14, 8, 'Gosaye bonsa', '', NULL, '', '', '', NULL, 'woliso', '', 'amaya ', 'tiro lala', NULL, '', '+251 91 188 1034', '', '', '', NULL, '', '2024-11-18 12:20:11', '2024-11-18 12:20:11', NULL),
(326, '18fae153288c907ad2', 14, 8, 'Ahemdin jemal ', '', NULL, '', '', '', NULL, 'woliso', '', 'amaya ', 'tiro lala', NULL, '', '+251 92 753 6300', '', '', '', NULL, '', '2024-11-18 12:21:22', '2024-11-18 12:21:22', NULL),
(327, '9794b41cbb7aebaff9', 14, 8, 'baheru berhanu ', '', NULL, '', '', '', NULL, 'woliso', '', 'amaya ', 'cha qase ', NULL, '', '+251 98 514 9428', '', '', '', NULL, '', '2024-11-18 12:24:32', '2024-11-18 12:24:32', NULL),
(328, 'c1ad58594a46f32863', 14, 8, 'bulo debel ', '', NULL, '', '', '', NULL, 'woliso', '', 'wanchi', 'son ', NULL, '', '+251 92 082 2424', '', '', '', NULL, '', '2024-11-18 12:26:05', '2024-11-18 12:26:05', NULL),
(329, '890a1dd404ccec30ff', 14, 8, 'sisay wakjira ', '', NULL, '', '', '', NULL, 'woliso', '', 'bacho', 'boji', NULL, '', '+251 91 347 6036', '', '', '', NULL, '', '2024-11-18 12:27:26', '2024-11-18 12:27:26', NULL),
(330, '07b9328a03b0f52efe', 14, 8, 'Getinet chaka  ', '', NULL, '', '', '', NULL, 'woliso', '', 'bacho', 'w/abati', NULL, '', '+251 91 167 8950', '', '', '', NULL, '', '2024-11-18 12:30:31', '2024-11-18 12:30:31', NULL),
(331, '53135a2360efd21518', 14, 8, 'husen tsome ', '', NULL, '', '', '', NULL, 'woliso', '', 'amaya ', 'mari', NULL, '', '+251 91 212 8355', '', '', '', NULL, '', '2024-11-18 12:31:52', '2024-11-18 12:31:52', NULL),
(332, '85e4b68c87eea59fd6', 14, 8, 'Getachew zeyed ', '', NULL, '', '', '', NULL, 'wolkite ', '', '', '', NULL, '', '+251 91 224 0322', '', '', '', NULL, '', '2024-11-18 13:31:21', '2024-11-18 13:31:21', NULL),
(333, '46b68ffbb383af86a2', 10, 8, 'SENI TAKELE', '', NULL, '', '', '', NULL, 'WELEGA', '', '', '', NULL, '', '+251 91 399 1803', '', '', '', NULL, '', '2024-11-18 14:08:40', '2024-11-18 14:08:40', NULL),
(334, '4728ad26c3263f5d3a', 10, 8, 'Belachew ', '', NULL, '', '', 'adama', NULL, 'adama', '', '', '', NULL, '', '+251 96 834 1710', '', '', '', NULL, '', '2024-11-18 14:14:28', '2024-11-18 14:14:28', NULL),
(335, '9939d593218209d43e', 6, 7, 'Dabebe ', '', NULL, '', '', '', NULL, 'harari', '', 'shenkor', '', NULL, '', '+251 99 492 3026', 'Dabebe ', 'Potential on Cash  ', '', NULL, '', '2024-11-18 15:39:34', '2024-11-18 15:39:34', NULL),
(336, '9f21e90a39f7e3bcbb', 6, 10, 'DEJEN ADMASU', '', NULL, '', '', '', NULL, 'WELAYITA SODO', 'BUMEBEYE', '', '', NULL, '', '+251 91 131 1370', 'DEJEN ADMASU', 'POTENTIAL ON CASH ', '', NULL, '', '2024-11-18 15:54:32', '2024-11-18 15:54:32', NULL),
(337, '41ce47259be31dd741', 22, 8, 'Abdala Bariso', '', NULL, '', '', '', NULL, 'Shashemene', '', '', '', NULL, '', '+251 91 924 5997', 'Abdala Bariso', 'Faremer', '', NULL, '', '2024-11-18 16:20:46', '2024-11-18 16:20:46', NULL),
(338, '9a8cc43d42dbf077a6', 22, 8, 'Daraje Hundesa', '', NULL, '', '', '', NULL, 'Abo', '', '', '', NULL, '', '+251 91 188 2024', 'Daraje Hundesa', 'Faremer', '', NULL, '', '2024-11-18 16:41:39', '2024-11-18 16:41:39', NULL),
(339, '2572b814113c6fd9fa', 19, 10, 'Shambel Tekeste Abera', '', NULL, '', 'Hossana ', 'Hossana ', NULL, 'Sege', '', '', '', NULL, '', '+251 91 320 4814', '', '', '', NULL, 'He wants to buy 90hp tractor and 3 bottom disc plough.', '2024-11-18 16:43:23', '2024-11-18 16:43:23', NULL),
(340, '46a29a75e152707f23', 6, 8, 'Abdurhman Shemsi', '0005984524', NULL, '', '', '', NULL, 'bale ', 'Bale', 'sawwena', '', NULL, '', '+251 92 900 1729', 'Abdurhman Shemsi', 'Potential on (ocg) bank', '', NULL, '', '2024-11-18 16:57:44', '2024-11-18 16:57:44', NULL),
(341, 'c05c49c693bf4adcff', 19, 10, ' Belayneh Getnet', '', NULL, '', 'Wolkite', 'WOLKITE', NULL, 'Wolkite', '', '', '', NULL, '', '+251 91 314 9836', '', '', '', NULL, '', '2024-11-18 17:29:50', '2024-11-18 17:29:50', NULL),
(342, '894f074af3a4c7f7d5', 6, 13, 'Tesema Abiyo', '', NULL, '', '', '', NULL, 'Durame', 'qacha bira', 'doyogana', '', NULL, '', '+251 92 511 2586', 'Tesema Abiyo', 'Potential on ', '', NULL, '', '2024-11-19 12:30:48', '2024-11-19 12:30:48', NULL),
(343, '10c088458b8305c8ec', 6, 13, 'Addis Habete', '', NULL, '', '', '', NULL, 'durame', 'qacha bira', 'doyogana', '', NULL, '', '+251 91 568 6618', 'Addis Habete', 'Potential on ', '', NULL, '', '2024-11-19 12:32:45', '2024-11-19 12:32:45', NULL),
(344, 'b3fc2819c34c88635d', 6, 13, 'Zeleke Ersamo', '', NULL, '', '', '', NULL, 'Durame', 'qachabira', 'doyogana', '', NULL, '', '+251 93 760 7105', 'Zeleke Ersamo', 'Potential on', '', NULL, '', '2024-11-19 14:00:14', '2024-11-19 14:00:14', NULL),
(345, '74bc9e41d7855ab3c7', 6, 9, 'Ahemd Mahamed', '', NULL, '', '', '', NULL, 'JIJIGA', 'JARARA', 'Deghabur', '', NULL, '', '+251 93 195 3242', 'Ahemd Mahamed', 'Potential on (DBE)', '', NULL, '', '2024-11-19 14:16:18', '2024-11-19 14:16:18', NULL),
(346, '847aed1b63094c87b7', 6, 13, 'Adisse Tekele', '', NULL, '', '', '', NULL, 'Durame', 'qachabira', 'doyogana', '', NULL, '', '+251 93 933 9435', 'Adisse Tekele', '', '', NULL, '', '2024-11-19 14:18:40', '2024-11-19 14:18:40', NULL),
(347, '6abe3a8c214dff488a', 6, 13, 'Danial Daboch', '', NULL, '', '', '', NULL, 'DURAME', 'QACHABIRA', 'DOYOGANA', '', NULL, '', '+251 91 635 6553', 'Danial Daboch', 'potential on ', '', NULL, '', '2024-11-19 14:20:19', '2024-11-19 14:20:19', NULL),
(348, '7873419edb416241a2', 6, 13, 'Ermias Ertiro', '', NULL, '', '', '', NULL, 'durame ', 'qachabira', 'doyogana', '', NULL, '', '+251 98 871 7312', 'Ermias Ertiro', 'potential on', '', NULL, '', '2024-11-19 14:21:42', '2024-11-19 14:21:42', NULL),
(349, '72ad716dfebbfc01f9', 6, 13, 'Tadesse Bekele', '', NULL, '', '', '', NULL, 'Durame ', 'qachabira ', 'doyogana', '', NULL, '', '+251 91 365 4303', 'Tadesse Bekele', 'potential on ', '', NULL, '', '2024-11-19 14:23:06', '2024-11-19 14:23:06', NULL),
(350, '2e03f881038b1718b0', 16, 4, 'Ali ahmed ', '', NULL, '', '', '', NULL, 'Dubti', '', '', '', NULL, '', '+251 91 111 2318', '', '', '', NULL, '', '2024-11-19 14:43:41', '2024-11-19 14:43:41', NULL),
(351, '0be3855a81727e9f00', 10, 3, 'kesese', '', NULL, '', '', '', NULL, 'entcho', '', '', '', NULL, '', '+251 91 175 7454', '', '', '', NULL, '', '2024-11-19 14:47:57', '2024-11-19 14:47:57', NULL),
(352, 'd36e3ba8e4ac390afa', 6, 13, 'Gebere Chafamo', '', NULL, '', '', '', NULL, 'Durame', 'qachabira', 'doyogana', '', NULL, '', '+251 91 353 6937', 'Gebere Chafamo', 'potential on ', '', NULL, '', '2024-11-19 15:06:46', '2024-11-19 15:06:46', NULL),
(353, '23219d8857499cb86d', 6, 13, 'Bekiri Tadese', '', NULL, '', '', '', NULL, 'weleketa', '', '', '', NULL, '', '+251 96 440 0467', 'Bekiri Tadese', 'Potential on', '', NULL, '', '2024-11-19 15:16:32', '2024-11-19 15:16:32', NULL),
(354, 'b2a07987b611cd6ec7', 16, 4, 'mehamed ', '', NULL, '', '', '', NULL, 'asayta', '', '', '', NULL, '', '+251 91 188 1493', '', '', '', NULL, '', '2024-11-20 10:53:20', '2024-11-20 10:53:20', NULL),
(355, 'e0055ae8fa19cd5a8b', 6, 8, 'Hassen Kedir', '', NULL, '', '', '', NULL, 'Bale Robe', 'Bale Robe', '', '', NULL, '', '+251 98 413 3567', 'Hassen Kedir', 'Potential on cash', '', NULL, '', '2024-11-20 12:13:12', '2024-11-21 09:56:15', NULL),
(356, '7c163e40f2912bd57f', 23, 9, 'Mohammad Kamal ', '', NULL, '', '', 'Gode', NULL, 'Gode', '', '', '', NULL, '', '+251 91 064 1777', '', 'Operator ', '', NULL, 'He have contacts with potential Customers he asked for 75 Hp tractor ', '2024-11-20 12:38:03', '2024-11-20 12:38:03', NULL),
(357, 'c4d3f1ebb706d748e5', 23, 9, 'Abdi gode ', '', NULL, '', '', 'Gode', NULL, 'Gode', '', '', '', NULL, '', '+251 92 697 9962', '', 'Farmer ', '', NULL, 'He didn\'t answer his phone.i will call him tomorrow ', '2024-11-20 12:40:40', '2024-11-20 12:40:40', NULL),
(358, 'db357a808ffd1770d2', 22, 8, 'Nemegudi irreso', '', NULL, '', '', '', NULL, 'Aleme tena', '', '', '', NULL, '', '+251 94 437 3469', 'Nemegudi irreso', 'Farener', '', NULL, '', '2024-11-21 10:20:41', '2024-11-21 10:20:41', NULL),
(359, 'bee6e98c0617066727', 22, 1, 'Lemi Aga', '', NULL, '', '', '', NULL, 'Addis Ababa', '', '', '', NULL, '', '+251 91 108 3503', 'Lemi  Aga', 'Faremer', '', NULL, '', '2024-11-21 10:23:07', '2024-11-21 10:23:07', NULL),
(360, '03c7efb0bbd59f1f17', 23, 10, 'Melik farmer union ', '', NULL, '', '', 'Werabe', NULL, 'Werabe', '', '', '', NULL, '', '+251 94 926 1335', 'Ahmed ', '', '', NULL, 'There are farmers under the union wanted to by tractor ', '2024-11-21 11:27:36', '2024-11-21 11:27:36', NULL),
(361, '88b94070df0d631c98', 23, 9, 'Mechebe Mechanic', '', NULL, '', 'Wabi', 'Gode', NULL, 'Gode', '', '', '', NULL, '', '+251 93 328 5966', '', 'Mechanic', '', NULL, '', '2024-11-21 11:41:10', '2024-11-21 11:41:10', NULL),
(362, 'd23936527a4c27af0a', 19, 10, 'Hora Sura', '', NULL, '', '', '', NULL, 'Jinka', '', '', '', NULL, '', '+251 91 014 9131', '', '', '', NULL, '', '2024-11-21 14:41:50', '2024-11-21 14:41:50', NULL),
(363, 'cfe7ca8d5419149fca', 19, 10, 'Desalegne Nurga', '', NULL, '', 'Tolay', 'WOLKITE', NULL, 'Wolkite', '', '', '', NULL, '', '+251 98 214 1165', '', '', '', NULL, 'He will call me if there is any new interest.', '2024-11-21 14:56:01', '2024-11-21 14:56:01', NULL),
(364, 'f9cdd00a569d44d1be', 7, 3, 'SOLOMN DADI', '', NULL, '', '', 'MOHONE', NULL, 'MAYECWE', '', '', '', NULL, '', '+251 91 416 7967', 'SOLOMN DADI', '', '', NULL, '', '2024-11-21 15:30:59', '2024-11-21 15:30:59', NULL),
(365, '7ae64ee78b048b41c4', 7, 3, 'Ataklti Gada', '0085657493', NULL, '', '', 'MOHNE', NULL, 'MAICHEW ', '', '', '', NULL, '', '+251 90 198 3260', 'Ataklti Gada', '', '', NULL, '', '2024-11-21 15:34:12', '2024-11-21 15:34:12', NULL),
(366, 'efcb9bbc28c72abd6d', 7, 8, ' Boture Herbo', '', NULL, '', '', 'Borna', NULL, 'yablo', '', '', '', NULL, '', '+251 91 330 3056', ' Boture Herbo ', '', '', NULL, '', '2024-11-21 16:01:49', '2024-11-21 16:01:49', NULL),
(367, 'b6922307f75defa28c', 7, 8, 'wogene bifa', '', NULL, '', '', 'borna', NULL, 'yabelo', '', '', '', NULL, '', '+251 91 190 5223', '', '', '', NULL, '', '2024-11-21 16:05:34', '2024-11-21 16:05:34', NULL),
(368, '6331d378449291230b', 7, 3, 'Regen Liake', '', NULL, '', '', 'MOHONE ', NULL, 'Maichew', '', '', '', NULL, '', '+251 91 235 2337', 'Regen Liake', '', '', NULL, '', '2024-11-21 16:14:19', '2024-11-21 16:14:19', NULL),
(369, '16331ce8d45760f9c8', 6, 8, 'Zerihun Mekonen ', '', NULL, '', '', '', NULL, 'Amboo', '', '', '', NULL, '', '+251 91 198 8928', 'Zerihun Mekonen', 'Potential on cash ', '', NULL, '', '2024-11-21 16:36:12', '2024-11-21 16:36:12', NULL),
(370, '36ea94c0340677e813', 6, 1, 'Ragasa Alemu', '', NULL, '', '', '', NULL, 'Sebeta', 'Furi chef', 'Sebeta ', '', NULL, '', '+251 91 321 6546', 'Ragasa Alemu ', 'Potential on cash ', '', NULL, '', '2024-11-21 20:56:56', '2024-11-21 20:56:56', NULL),
(371, '40b214d56e206bc4d8', 22, 8, 'Ademe Tedecha', '', NULL, '', '', '', NULL, 'Yabelo', '', '', '', NULL, '', '+251 91 075 7427', 'Ademe Tedecha', 'Faremer', '', NULL, '', '2024-11-22 12:01:25', '2024-11-22 12:01:25', NULL),
(372, 'fa7131d191c243bac0', 22, 8, 'Guta Bonisa', '', NULL, '', '', '', NULL, 'meki', '', '', '', NULL, '', '+251 91 017 0992', 'Guta Bonisa', 'Faremer', '', NULL, '', '2024-11-22 12:04:07', '2024-11-22 12:04:07', NULL),
(373, 'b3136976722776108e', 22, 8, 'Shemelese Adane', '', NULL, '', '', '', NULL, 'meki', '', '', '', NULL, '', '+251 91 214 9002', 'Shemelese Adane', 'Faremer', '', NULL, '', '2024-11-22 12:06:30', '2024-11-22 12:06:30', NULL),
(374, '8e87696938fa20c472', 22, 8, 'Gabuu Bulbula', '', NULL, '', '', '', NULL, 'meki', '', '', '', NULL, '', '+251 92 147 9629', 'Gabuu Bulbula', 'Faremer', '', NULL, '', '2024-11-22 12:11:10', '2024-11-22 12:11:10', NULL),
(375, '0e9c752286df734750', 22, 8, 'Nehima Temame', '', NULL, '', '', '', NULL, 'WELEKITY', '', '', '', NULL, '', '+251 91 174 0325', 'Nehima Temame', 'Faremer', '', NULL, '', '2024-11-22 12:15:53', '2024-11-22 12:15:53', NULL),
(376, 'cd8f2bd9b7b3def96b', 22, 8, 'Webalem and friend ', '', NULL, '', '', '', NULL, 'Alemetena', '', '', '', NULL, '', '+251 91 361 2254', 'Webalem', 'Faremer', '', NULL, '', '2024-11-22 12:29:23', '2024-11-22 12:29:23', NULL),
(377, '8b46c92c69df2bcd54', 22, 8, 'Ebes and Finds', '', NULL, '', '', '', NULL, 'Alemetena', '', '', '', NULL, '', '+251 91 261 5615', 'Ebes', 'Faremer', '', NULL, '', '2024-11-22 12:33:36', '2024-11-22 12:33:36', NULL),
(378, 'ea602d549452490f90', 22, 8, 'Abedisa and  mehomed ', '', NULL, '', '', '', NULL, 'Alemetena', '', '', '', NULL, '', '+251 93 914 2074', 'Abedisa ', 'Faremer', '', NULL, '', '2024-11-22 12:36:39', '2024-11-22 12:36:39', NULL),
(379, '63ffbecf64dd3e5621', 22, 2, 'Abebe Meki', '', NULL, '', '', '', NULL, 'Bahir Dar', '', '', '', NULL, '', '+251 91 100 6993', 'Abebe Meki', 'Faremer', '', NULL, '', '2024-11-22 14:37:50', '2024-11-22 14:37:50', NULL),
(380, '11482cbb1aabca051d', 14, 8, 'DABA ', '', NULL, '', '', 'SEBETA', NULL, 'SEBETA', '', '', '', NULL, '', '+251 91 137 8669', '', '', '', NULL, '', '2024-11-22 14:48:11', '2024-11-22 14:48:11', NULL),
(381, 'b10905c60e7c0b3a2c', 6, 8, 'Sisay werqu ', '', NULL, '', '', '', NULL, 'Bale ', '', '', '', NULL, '', '+251 91 959 9858', 'Sisay werqu ', 'Potential ', '', NULL, '', '2024-11-22 15:15:09', '2024-11-22 15:15:09', NULL),
(382, 'e5b3bcc659e03ce12f', 22, 8, 'Joreje and family', '', NULL, '', '', '', NULL, 'meki', '', '', '', NULL, '', '+251 91 189 2884', 'Joreje ', 'Faremer', '', NULL, '', '2024-11-22 15:38:01', '2024-11-22 15:38:01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `client_contacts`
--

CREATE TABLE `client_contacts` (
  `id` int(10) UNSIGNED NOT NULL,
  `userid` int(10) UNSIGNED NOT NULL,
  `clientid` int(10) UNSIGNED DEFAULT NULL,
  `firstname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lastname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `departmentname` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `client_item_interests`
--

CREATE TABLE `client_item_interests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT NULL,
  `interest_level` int(11) DEFAULT 0,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `client_item_interests`
--

INSERT INTO `client_item_interests` (`id`, `user_id`, `client_id`, `item_id`, `quantity`, `interest_level`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(33, 14, 207, 446, 1, 3, '', '2024-11-09 10:28:39', '2024-11-09 10:28:39', NULL),
(34, 19, 143, 446, 1, 2, '', '2024-11-09 10:29:40', '2024-11-09 10:29:40', NULL),
(35, 11, 88, 447, 1, 3, 'we had been on conversation before this system above 2 months ,and now he is on process to finish through siinqee bank', '2024-11-11 11:22:56', '2024-11-11 11:22:56', NULL),
(36, 11, 210, 448, 1, 3, 'we had on conversation for the last 2months he has interest to buy but the banks said to him they have no enough budget so he is on process', '2024-11-11 11:41:01', '2024-11-11 11:41:01', NULL),
(37, 22, 223, 448, 1, 3, 'on process ', '2024-11-11 15:46:20', '2024-11-11 15:46:20', NULL),
(38, 11, 90, 447, 1, 3, 'they are on process for the last 2 months with capital goods office.they need to buy by group .they need tractor and thrasher', '2024-11-11 15:52:41', '2024-11-11 15:52:41', NULL),
(39, 11, 90, 101, 1, 3, '', '2024-11-12 14:28:46', '2024-11-12 14:28:46', NULL),
(40, 14, 208, 446, 1, 3, '', '2024-11-12 16:05:47', '2024-11-12 16:05:47', NULL),
(41, 14, 183, 446, 1, 3, '', '2024-11-12 16:06:34', '2024-11-12 16:06:34', NULL),
(42, 14, 181, 446, 1, 3, '', '2024-11-12 16:07:46', '2024-11-12 16:07:46', NULL),
(43, 14, 110, 446, 1, 3, '', '2024-11-12 16:09:45', '2024-11-12 16:09:45', NULL),
(44, 14, 205, 446, 1, 3, '', '2024-11-12 16:10:17', '2024-11-12 16:10:17', NULL),
(45, 6, 53, 448, 1, 2, '', '2024-11-14 17:40:51', '2024-11-14 17:40:51', NULL),
(46, 6, 53, 450, 1, 2, '', '2024-11-14 17:42:30', '2024-11-14 17:42:30', NULL),
(47, 6, 53, 452, 1, 2, '', '2024-11-14 17:42:53', '2024-11-14 17:42:53', NULL),
(48, 6, 50, 446, 1, 2, '', '2024-11-14 17:43:41', '2024-11-14 17:43:41', NULL),
(49, 6, 50, 449, 1, 2, '', '2024-11-14 17:43:55', '2024-11-14 17:43:55', NULL),
(50, 6, 300, 446, 1, 3, '', '2024-11-14 17:56:34', '2024-11-14 17:56:34', NULL),
(51, 6, 76, 446, 1, 3, '', '2024-11-14 18:01:40', '2024-11-14 18:01:40', NULL),
(52, 6, 252, 446, 1, 3, '', '2024-11-14 18:03:05', '2024-11-14 18:03:05', NULL),
(53, 6, 80, 447, 1, 3, '', '2024-11-14 18:05:35', '2024-11-14 18:05:35', NULL),
(54, 6, 82, 459, 1, 2, '', '2024-11-14 18:06:21', '2024-11-14 18:06:21', NULL),
(55, 6, 82, 446, 1, 2, '', '2024-11-14 18:06:35', '2024-11-14 18:06:35', NULL),
(56, 6, 82, 449, 1, 2, '', '2024-11-14 18:07:07', '2024-11-14 18:07:07', NULL),
(57, 6, 82, 456, 1, 2, '', '2024-11-14 18:08:03', '2024-11-14 18:08:03', NULL),
(58, 6, 84, 448, 1, 2, '', '2024-11-14 18:09:15', '2024-11-14 18:09:15', NULL),
(59, 6, 85, 448, 1, 2, '', '2024-11-14 18:09:57', '2024-11-14 18:09:57', NULL),
(60, 6, 21, 448, 1, 2, '', '2024-11-14 18:12:24', '2024-11-14 18:12:24', NULL),
(61, 6, 21, 450, 1, 2, '', '2024-11-14 18:12:39', '2024-11-14 18:12:39', NULL),
(62, 6, 21, 456, 1, 2, '', '2024-11-14 18:12:55', '2024-11-14 18:12:55', NULL),
(63, 6, 303, 446, 1, 3, '', '2024-11-15 12:25:24', '2024-11-15 12:25:24', NULL),
(64, 6, 305, 448, 1, 2, '', '2024-11-15 14:38:48', '2024-11-15 14:38:48', NULL),
(65, 6, 307, 448, 1, 3, '', '2024-11-15 15:08:24', '2024-11-15 15:08:24', NULL),
(66, 6, 307, 454, 1, 3, '', '2024-11-15 15:08:55', '2024-11-15 15:08:55', NULL),
(67, 6, 307, 452, 1, 3, '', '2024-11-15 15:09:53', '2024-11-15 15:09:53', NULL),
(68, 6, 93, 446, 1, 3, '', '2024-11-15 17:11:43', '2024-11-15 17:11:43', NULL),
(69, 6, 306, 448, 1, 2, '', '2024-11-15 17:54:50', '2024-11-15 17:54:50', NULL),
(70, 6, 146, 446, 1, 3, '', '2024-11-15 17:59:12', '2024-11-15 17:59:12', NULL),
(71, 22, 299, 446, 1, 3, '', '2024-11-16 08:55:16', '2024-11-16 08:55:16', NULL),
(72, 22, 248, 446, 1, 3, '', '2024-11-16 08:58:02', '2024-11-16 08:58:02', NULL),
(73, 22, 246, 446, 1, 3, '', '2024-11-16 09:01:03', '2024-11-16 09:01:03', NULL),
(74, 22, 241, 446, 1, 3, '', '2024-11-16 09:02:14', '2024-11-16 09:02:14', NULL),
(75, 22, 247, 450, 1, 3, '', '2024-11-16 09:04:15', '2024-11-16 09:04:15', NULL),
(76, 22, 227, 446, 1, 3, '', '2024-11-16 09:05:19', '2024-11-16 09:05:19', NULL),
(77, 22, 292, 447, 1, 3, '', '2024-11-16 09:06:32', '2024-11-16 09:06:32', NULL),
(78, 22, 259, 446, 1, 3, '', '2024-11-16 09:07:30', '2024-11-16 09:07:30', NULL),
(79, 22, 259, 447, 1, 2, '', '2024-11-16 09:09:11', '2024-11-16 09:09:11', NULL),
(80, 22, 273, 448, 1, 3, '', '2024-11-16 09:10:30', '2024-11-16 09:10:30', NULL),
(81, 22, 258, 446, 1, 3, '', '2024-11-16 09:11:29', '2024-11-16 09:11:29', NULL),
(82, 22, 263, 446, 1, 3, '', '2024-11-16 09:12:54', '2024-11-16 09:12:54', NULL),
(83, 22, 263, 449, 1, 3, '', '2024-11-16 09:13:15', '2024-11-16 09:13:15', NULL),
(84, 22, 242, 446, 1, 3, '', '2024-11-16 09:16:10', '2024-11-16 09:16:10', NULL),
(85, 22, 290, 446, 1, 3, '', '2024-11-16 09:19:58', '2024-11-16 09:19:58', NULL),
(86, 22, 266, 447, 1, 2, '', '2024-11-16 09:21:53', '2024-11-16 09:21:53', NULL),
(87, 22, 296, 446, 1, 2, '', '2024-11-16 09:25:31', '2024-11-16 09:25:31', NULL),
(88, 22, 277, 445, 1, 3, '', '2024-11-16 09:27:17', '2024-11-16 09:27:17', NULL),
(89, 22, 271, 446, 1, 3, '', '2024-11-16 09:28:43', '2024-11-16 09:28:43', NULL),
(90, 22, 262, 448, 1, 3, '', '2024-11-16 09:29:38', '2024-11-16 09:29:38', NULL),
(91, 22, 279, 445, 1, 3, '', '2024-11-16 09:44:48', '2024-11-16 09:44:48', NULL),
(92, 22, 279, 449, 1, 3, '', '2024-11-16 09:45:04', '2024-11-16 09:45:04', NULL),
(93, 22, 284, 446, 1, 3, '', '2024-11-16 09:47:24', '2024-11-16 09:47:24', NULL),
(94, 22, 284, 450, 1, 3, '', '2024-11-16 09:47:43', '2024-11-16 09:47:43', NULL),
(95, 22, 284, 455, 1, 3, '', '2024-11-16 09:48:11', '2024-11-16 09:48:11', NULL),
(96, 22, 255, 447, 1, 2, '', '2024-11-16 09:50:50', '2024-11-16 09:50:50', NULL),
(97, 22, 276, 445, 1, 3, '', '2024-11-16 09:51:59', '2024-11-16 09:51:59', NULL),
(98, 22, 276, 449, 1, 3, '', '2024-11-16 09:52:16', '2024-11-16 09:52:16', NULL),
(99, 22, 268, 446, 3, 3, '', '2024-11-16 09:53:18', '2024-11-16 09:53:18', NULL),
(100, 22, 269, 447, 4, 3, '', '2024-11-16 09:54:51', '2024-11-16 09:54:51', NULL),
(101, 22, 249, 446, 1, 3, '', '2024-11-16 09:57:37', '2024-11-16 09:57:37', NULL),
(102, 22, 289, 446, 1, 3, '', '2024-11-16 10:00:27', '2024-11-16 10:00:27', NULL),
(103, 22, 265, 447, 1, 3, '', '2024-11-16 10:01:22', '2024-11-16 10:01:22', NULL),
(104, 22, 270, 446, 1, 3, '', '2024-11-16 10:02:16', '2024-11-16 10:02:16', NULL),
(105, 22, 297, 446, 1, 2, '', '2024-11-16 10:04:00', '2024-11-16 10:04:00', NULL),
(106, 22, 244, 446, 1, 2, '', '2024-11-16 10:06:03', '2024-11-16 10:06:03', NULL),
(107, 22, 275, 445, 1, 3, '', '2024-11-16 10:07:54', '2024-11-16 10:07:54', NULL),
(108, 22, 275, 449, 1, 3, '', '2024-11-16 10:08:13', '2024-11-16 10:08:13', NULL),
(109, 22, 228, 447, 1, 2, '', '2024-11-16 10:13:26', '2024-11-16 10:13:26', NULL),
(110, 22, 243, 446, 1, 3, '', '2024-11-16 10:14:49', '2024-11-16 10:14:49', NULL),
(111, 22, 260, 446, 1, 3, '', '2024-11-16 10:15:47', '2024-11-16 10:15:47', NULL),
(112, 22, 288, 446, 1, 2, '', '2024-11-16 10:17:09', '2024-11-16 10:17:09', NULL),
(113, 22, 222, 446, 1, 3, '', '2024-11-16 10:26:47', '2024-11-16 10:26:47', NULL),
(114, 22, 256, 447, 1, 2, '', '2024-11-16 10:28:52', '2024-11-16 10:28:52', NULL),
(115, 22, 245, 446, 1, 3, '', '2024-11-16 10:29:55', '2024-11-16 10:29:55', NULL),
(116, 22, 261, 446, 1, 2, '', '2024-11-16 10:33:43', '2024-11-16 10:33:43', NULL),
(117, 6, 313, 448, 1, 3, '', '2024-11-16 15:59:07', '2024-11-16 15:59:07', NULL),
(118, 6, 313, 454, 1, 3, '', '2024-11-16 15:59:27', '2024-11-16 15:59:27', NULL),
(119, 22, 319, 448, 1, 2, '', '2024-11-18 11:47:41', '2024-11-18 11:47:41', NULL),
(120, 6, 321, 448, 1, 3, '', '2024-11-18 12:11:52', '2024-11-18 12:11:52', NULL),
(121, 6, 321, 454, 1, 3, '', '2024-11-18 12:12:09', '2024-11-18 12:12:09', NULL),
(122, 6, 97, 445, 1, 2, '', '2024-11-18 12:37:40', '2024-11-18 12:37:40', NULL),
(123, 6, 153, 446, 1, 3, '', '2024-11-18 12:40:45', '2024-11-18 12:40:45', NULL),
(124, 6, 301, 448, 1, 2, '', '2024-11-18 13:04:25', '2024-11-18 13:04:25', NULL),
(125, 10, 333, 446, 1, 2, 'He has a plan to buy 90hp or 110hp tractor. ', '2024-11-18 14:10:57', '2024-11-18 14:10:57', NULL),
(126, 22, 285, 446, 1, 3, '', '2024-11-18 14:31:02', '2024-11-18 14:31:02', NULL),
(127, 22, 285, 450, 1, 3, '', '2024-11-18 14:31:20', '2024-11-18 14:31:20', NULL),
(128, 22, 274, 445, 1, 3, '', '2024-11-18 14:34:24', '2024-11-18 14:34:24', NULL),
(129, 22, 274, 449, 1, 3, '', '2024-11-18 14:35:25', '2024-11-18 14:35:25', NULL),
(130, 22, 264, 448, 1, 2, '', '2024-11-18 14:35:52', '2024-11-18 14:35:52', NULL),
(131, 22, 272, 448, 1, 2, '', '2024-11-18 14:39:03', '2024-11-18 14:39:03', NULL),
(132, 22, 240, 447, 1, 3, '', '2024-11-18 14:40:39', '2024-11-18 14:40:39', NULL),
(133, 6, 85, 454, 1, 2, '', '2024-11-18 14:48:22', '2024-11-18 14:48:22', NULL),
(134, 6, 77, 446, 1, 2, '', '2024-11-18 14:50:29', '2024-11-18 14:50:29', NULL),
(135, 6, 95, 446, 1, 2, '', '2024-11-18 14:53:10', '2024-11-18 14:53:10', NULL),
(136, 10, 334, 461, 1, 3, 'He has a plan to buy multi-crop thresher this month (nov).', '2024-11-18 14:58:02', '2024-11-18 14:58:02', NULL),
(137, 22, 282, 446, 1, 3, '', '2024-11-18 15:10:08', '2024-11-18 15:10:08', NULL),
(138, 22, 287, 447, 1, 2, '', '2024-11-18 15:13:34', '2024-11-18 15:13:34', NULL),
(139, 22, 293, 446, 1, 3, '', '2024-11-18 15:15:24', '2024-11-18 15:15:24', NULL),
(140, 22, 281, 446, 1, 3, '', '2024-11-18 15:16:14', '2024-11-18 15:16:14', NULL),
(141, 22, 257, 447, 1, 2, '', '2024-11-18 15:17:54', '2024-11-18 15:17:54', NULL),
(142, 22, 280, 447, 1, 2, '', '2024-11-18 15:18:50', '2024-11-18 15:18:50', NULL),
(143, 22, 298, 446, 1, 3, '', '2024-11-18 15:20:16', '2024-11-18 15:20:16', NULL),
(144, 22, 295, 448, 1, 2, '', '2024-11-18 15:21:00', '2024-11-18 15:21:00', NULL),
(145, 22, 226, 446, 1, 3, '', '2024-11-18 15:21:58', '2024-11-18 15:21:58', NULL),
(146, 22, 226, 459, 1, 3, '', '2024-11-18 15:22:16', '2024-11-18 15:22:16', NULL),
(147, 22, 230, 447, 1, 2, '', '2024-11-18 15:23:37', '2024-11-18 15:23:37', NULL),
(148, 22, 294, 446, 1, 3, '', '2024-11-18 15:25:06', '2024-11-18 15:25:06', NULL),
(149, 22, 278, 445, 1, 3, '', '2024-11-18 15:25:54', '2024-11-18 15:25:54', NULL),
(150, 22, 283, 447, 1, 3, '', '2024-11-18 15:26:39', '2024-11-18 15:26:39', NULL),
(151, 22, 286, 446, 1, 3, '', '2024-11-18 15:27:31', '2024-11-18 15:27:31', NULL),
(152, 6, 335, 445, 1, 3, '', '2024-11-18 15:40:35', '2024-11-18 15:40:35', NULL),
(153, 6, 336, 446, 1, 3, '', '2024-11-18 15:55:36', '2024-11-18 15:55:36', NULL),
(154, 11, 90, 460, 1, 3, '', '2024-11-18 15:59:15', '2024-11-18 15:59:15', NULL),
(155, 6, 78, 446, 1, 2, '', '2024-11-18 16:20:06', '2024-11-18 16:20:06', NULL),
(156, 22, 337, 446, 1, 3, '', '2024-11-18 16:21:27', '2024-11-18 16:21:27', NULL),
(157, 19, 253, 448, 1, 1, '', '2024-11-18 16:25:30', '2024-11-18 16:25:30', NULL),
(158, 6, 151, 447, 1, 3, '', '2024-11-18 16:29:02', '2024-11-18 16:29:02', NULL),
(159, 6, 151, 454, 1, 3, '', '2024-11-18 16:29:37', '2024-11-18 16:29:37', NULL),
(160, 6, 151, 456, 1, 3, '', '2024-11-18 16:30:09', '2024-11-18 16:30:09', NULL),
(161, 22, 338, 446, 1, 3, '', '2024-11-18 16:42:12', '2024-11-18 16:42:12', NULL),
(162, 22, 338, 449, 1, 3, '', '2024-11-18 16:42:30', '2024-11-18 16:42:30', NULL),
(163, 6, 76, 451, 1, 3, '', '2024-11-18 16:48:55', '2024-11-18 16:48:55', NULL),
(164, 6, 340, 447, 2, 2, '', '2024-11-18 16:58:23', '2024-11-18 16:58:23', NULL),
(165, 19, 164, 446, 1, 1, 'We had a discussion with this existing customer, and he will call if there is a new interest. ', '2024-11-18 17:12:11', '2024-11-18 17:12:11', NULL),
(166, 19, 341, 446, 1, 1, '', '2024-11-18 17:33:22', '2024-11-18 17:33:22', NULL),
(167, 19, 315, 448, 1, 1, '', '2024-11-18 17:55:46', '2024-11-18 17:55:46', NULL),
(168, 19, 178, 446, 1, 2, '', '2024-11-19 14:07:52', '2024-11-19 14:07:52', NULL),
(169, 6, 349, 460, 1, 3, '', '2024-11-19 14:28:59', '2024-11-19 14:28:59', NULL),
(170, 6, 347, 446, 1, 3, '', '2024-11-19 14:43:35', '2024-11-19 14:43:35', NULL),
(171, 16, 350, 448, 1, 3, '', '2024-11-19 14:45:20', '2024-11-19 14:45:20', NULL),
(172, 10, 351, 446, 1, 2, '', '2024-11-19 14:48:50', '2024-11-19 14:48:50', NULL),
(173, 6, 346, 446, 1, 3, '', '2024-11-19 14:57:30', '2024-11-19 14:57:30', NULL),
(174, 11, 302, 455, 1, 2, '', '2024-11-19 15:00:52', '2024-11-19 15:00:52', NULL),
(175, 19, 168, 446, 1, 2, '', '2024-11-20 11:20:19', '2024-11-20 11:20:19', NULL),
(176, 6, 355, 446, 1, 3, '', '2024-11-21 09:57:02', '2024-11-21 09:57:02', NULL),
(177, 6, 355, 449, 1, 3, '', '2024-11-21 09:57:25', '2024-11-21 09:57:25', NULL),
(178, 19, 339, 446, 1, 2, '', '2024-11-21 11:13:28', '2024-11-21 11:13:28', NULL),
(179, 11, 217, 447, 1, 2, '', '2024-11-21 11:38:17', '2024-11-21 11:38:17', NULL),
(180, 11, 217, 448, 1, 2, '', '2024-11-21 11:38:51', '2024-11-21 11:38:51', NULL),
(181, 11, 217, 446, 1, 2, '', '2024-11-21 11:39:23', '2024-11-21 11:39:23', NULL),
(182, 19, 314, 446, 1, 1, '', '2024-11-21 14:16:30', '2024-11-21 14:16:30', NULL),
(183, 11, 212, 460, 1, 2, '', '2024-11-21 14:44:37', '2024-11-21 14:44:37', NULL),
(184, 11, 212, 461, 1, 2, '', '2024-11-21 14:45:57', '2024-11-21 14:45:57', NULL),
(185, 19, 363, 446, 1, 1, 'He will let me know, when there is interest', '2024-11-21 15:32:41', '2024-11-21 15:32:41', NULL),
(186, 11, 213, 447, 1, 2, '', '2024-11-21 15:46:33', '2024-11-21 15:46:33', NULL),
(187, 11, 213, 460, 1, 2, '', '2024-11-21 15:50:36', '2024-11-21 15:50:36', NULL),
(188, 19, 225, 446, 1, 2, '', '2024-11-21 15:53:31', '2024-11-21 15:53:31', NULL),
(189, 19, 201, 446, 1, 1, 'This client bought a tractor on august 28 also he recommends sonalika tractor for other relatives,freinds an d family in order to get a commission.', '2024-11-21 16:07:23', '2024-11-21 16:07:23', NULL),
(190, 19, 362, 446, 1, 1, '', '2024-11-21 16:10:13', '2024-11-21 16:10:13', NULL),
(191, 19, 195, 446, 1, 1, '', '2024-11-21 16:37:48', '2024-11-21 16:37:48', NULL),
(192, 11, 104, 460, 1, 2, '', '2024-11-21 16:40:52', '2024-11-21 16:40:52', NULL),
(193, 19, 202, 448, 1, 1, '', '2024-11-21 16:56:44', '2024-11-21 16:56:44', NULL),
(194, 19, 203, 448, 1, 1, '', '2024-11-21 17:12:43', '2024-11-21 17:12:43', NULL),
(195, 6, 353, 447, 1, 3, '', '2024-11-21 17:47:02', '2024-11-21 17:47:02', NULL),
(196, 6, 370, 445, 1, 3, '', '2024-11-21 20:57:38', '2024-11-21 20:57:38', NULL),
(197, 22, 371, 446, 2, 3, '', '2024-11-22 12:02:10', '2024-11-22 12:02:10', NULL),
(198, 22, 371, 449, 1, 2, '', '2024-11-22 12:02:28', '2024-11-22 12:02:28', NULL),
(199, 22, 371, 450, 1, 2, '', '2024-11-22 12:02:40', '2024-11-22 12:02:40', NULL),
(200, 22, 372, 447, 1, 3, '', '2024-11-22 12:04:47', '2024-11-22 12:04:47', NULL),
(201, 22, 374, 446, 1, 3, '', '2024-11-22 12:11:36', '2024-11-22 12:11:36', NULL),
(202, 22, 374, 450, 1, 3, '', '2024-11-22 12:11:51', '2024-11-22 12:11:51', NULL),
(203, 22, 375, 446, 1, 3, '', '2024-11-22 12:16:33', '2024-11-22 12:16:33', NULL),
(204, 22, 376, 447, 1, 3, '', '2024-11-22 12:30:22', '2024-11-22 12:30:22', NULL),
(205, 22, 376, 450, 1, 3, '', '2024-11-22 12:30:36', '2024-11-22 12:30:36', NULL),
(206, 22, 377, 447, 1, 3, '', '2024-11-22 12:34:07', '2024-11-22 12:34:07', NULL),
(207, 22, 377, 450, 1, 3, '', '2024-11-22 12:34:20', '2024-11-22 12:34:20', NULL),
(208, 22, 379, 461, 1, 3, '', '2024-11-22 14:40:10', '2024-11-22 14:40:10', NULL),
(209, 22, 382, 447, 1, 3, '', '2024-11-22 15:38:33', '2024-11-22 15:38:33', NULL),
(210, 22, 382, 450, 1, 3, '', '2024-11-22 15:38:47', '2024-11-22 15:38:47', NULL),
(211, 22, 382, 455, 1, 3, '', '2024-11-22 15:39:35', '2024-11-22 15:39:35', NULL),
(212, 6, 381, 448, 1, 3, 'He need more But it\'s different from other\'s ', '2024-11-22 18:40:00', '2024-11-22 18:40:00', NULL),
(213, 6, 381, 447, 1, 3, '', '2024-11-22 18:40:19', '2024-11-22 18:40:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` int(10) UNSIGNED NOT NULL,
  `capital` varchar(255) DEFAULT NULL,
  `citizenship` varchar(255) DEFAULT NULL,
  `countrycode` varchar(3) NOT NULL DEFAULT '',
  `currency` varchar(255) DEFAULT NULL,
  `currencycode` varchar(255) DEFAULT NULL,
  `currencysubunit` varchar(255) DEFAULT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `iso31662` varchar(2) NOT NULL DEFAULT '',
  `iso31663` varchar(3) NOT NULL DEFAULT '',
  `name` varchar(255) NOT NULL DEFAULT '',
  `regioncode` varchar(3) NOT NULL DEFAULT '',
  `subregioncode` varchar(3) NOT NULL DEFAULT '',
  `eea` tinyint(1) NOT NULL DEFAULT 0,
  `swappostalcode` tinyint(1) NOT NULL DEFAULT 0,
  `swapcurrencysymbol` tinyint(1) NOT NULL DEFAULT 0,
  `thousandseparator` varchar(255) DEFAULT NULL,
  `decimalseparator` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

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

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `head_of_department` varchar(100) DEFAULT NULL,
  `number_of_employees` int(11) DEFAULT NULL,
  `budget` decimal(10,2) DEFAULT NULL,
  `excerpt` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `category` varchar(20) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `title`, `description`, `location`, `head_of_department`, `number_of_employees`, `budget`, `excerpt`, `slug`, `category`, `active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Finance', '<div class=\"markdown markdown-main-panel\" dir=\"ltr\">\r\n<h2 class=\"\" data-sourcepos=\"1:1-1:40\">Finance Department description</h2>\r\n<p data-sourcepos=\"3:1-3:22\"><strong>Finance department</strong></p>\r\n<p data-sourcepos=\"5:1-5:138\">The Finance Department is responsible for overseeing the financial health and operations of [Company Name]. Our primary functions include:</p>\r\n<ul data-sourcepos=\"7:1-8:31\">\r\n<li data-sourcepos=\"7:1-7:147\"><strong>Financial Planning and Analysis:</strong> Developing financial forecasts, budgets, and strategic plans to support the company\'s growth and objectives.</li>\r\n<li data-sourcepos=\"8:1-8:31\"><strong>Accounting and Reporting:</strong> Ensuring accurate and timely financial reporting, including financial statements, tax returns, and regulatory filings.</li>\r\n<li data-sourcepos=\"9:1-9:68\"><strong>Treasury Management:</strong> Managing cash flow, investments, and risk exposure to optimize the company\'s financial resources.</li>\r\n<li data-sourcepos=\"10:1-10:135\"><strong>Financial Controls:</strong> Implementing and maintaining internal controls to safeguard assets, prevent fraud, and ensure compliance with relevant regulations.</li>\r\n<li data-sourcepos=\"11:1-12:0\"><strong>Financial Analysis:</strong> Providing financial analysis and insights to support decision-making and strategic initiatives.</li>\r\n</ul>\r\n<p data-sourcepos=\"13:1-13:297\">The Finance Department works closely with other departments within the organization to provide financial guidance, support business operations, and drive profitability.</p>\r\n</div>', 'New York', 'Brhane', 8, 0.00, '\r\nFinance Department description\r\nFinance department\r\nThe Finance Department is responsible for over...', 'financevgggg', 'Finance', 1, '2024-09-27 12:45:43', '2024-11-05 14:00:47', NULL),
(2, 'Marketing', '<div class=\"markdown markdown-main-panel\" dir=\"ltr\">\r\n<h2 class=\"\" data-sourcepos=\"1:1-1:42\">Marketing Department Description</h2>\r\n<p data-sourcepos=\"3:1-3:24\"><strong>Marketing Department</strong></p>\r\n<p data-sourcepos=\"5:1-5:145\">The Marketing Department is responsible for developing and implementing strategies to promote the organization\'s products or services and achieve its business objectives. We work closely with other departments to understand customer needs, identify market opportunities, and create effective marketing campaigns.</p>\r\n<p data-sourcepos=\"7:1-7:33\"><strong>Key responsibilities include:</strong></p>\r\n<ul data-sourcepos=\"9:1-9:1\">\r\n<li data-sourcepos=\"9:1-9:1\"><strong>Market research:</strong> Conducting research to understand customer preferences, market trends, and competitor activities.</li>\r\n<li data-sourcepos=\"10:1-10:78\"><strong>Brand management:</strong> Developing and maintaining a strong brand identity and image.</li>\r\n<li data-sourcepos=\"11:1-11:145\"><strong>Product marketing:</strong> Promoting products or services through various channels, including advertising, public relations, and digital marketing.</li>\r\n<li data-sourcepos=\"12:1-12:36\"><strong>Sales support:</strong> Providing sales teams with marketing materials and tools to help them close deals.</li>\r\n<li data-sourcepos=\"13:1-13:162\"><strong>Customer relationship management:</strong> Building and maintaining relationships with customers through targeted marketing campaigns and excellent customer service.</li>\r\n<li data-sourcepos=\"14:1-15:0\"><strong>Analytics:</strong> Measuring the effectiveness of marketing campaigns and analyzing data to improve performance.</li>\r\n</ul>\r\n<p data-sourcepos=\"16:1-16:83\"><strong>We are committed to delivering exceptional results and driving business growth.</strong></p>\r\n</div>\r\n<p> </p>', 'Chicago', 'Dejene', 5, 0.00, '\r\nMarketing Department Description\r\nMarketing Department\r\nThe Marketing Department is responsible fo...', 'marketing', 'Marketing', 1, '2024-09-27 12:45:43', '2024-11-05 14:01:06', NULL),
(3, 'Human Resources', '<div class=\"markdown markdown-main-panel\" dir=\"ltr\">\r\n<h2 class=\"\" data-sourcepos=\"1:1-1:48\">Sample Human Resources Department description</h2>\r\n<p data-sourcepos=\"3:1-3:30\"><strong>Human Resources Department</strong></p>\r\n<p data-sourcepos=\"5:1-5:124\">The Human Resources (HR) Department is responsible for overseeing all aspects of employee relations within the organization. Our primary objectives include:</p>\r\n<ul data-sourcepos=\"7:1-7:130\">\r\n<li data-sourcepos=\"7:1-7:130\"><strong>Talent Acquisition:</strong> Attracting, selecting, and hiring qualified individuals who align with the company\'s mission and values.</li>\r\n<li data-sourcepos=\"8:1-8:152\"><strong>Employee Development:</strong> Providing opportunities for professional growth, training, and development to enhance employee performance and satisfaction.</li>\r\n<li data-sourcepos=\"9:1-9:75\"><strong>Compensation and Benefits:</strong> Ensuring fair and competitive compensation packages, including salary, benefits, and incentives.</li>\r\n<li data-sourcepos=\"10:1-10:140\"><strong>Employee Relations:</strong> Fostering a positive and inclusive work environment, addressing employee concerns, and managing employee relations issues.</li>\r\n<li data-sourcepos=\"11:1-12:0\"><strong>Compliance:</strong> Ensuring adherence to all relevant labor laws, regulations, and company policies.</li>\r\n</ul>\r\n<p data-sourcepos=\"13:1-13:170\">By focusing on these key areas, the HR Department aims to create a thriving workplace that supports employee engagement, productivity, and overall organizational success.</p>\r\n</div>', 'Dallas', 'Mastewal', 5, 0.00, '\r\nSample Human Resources Department description\r\nHuman Resources Department\r\nThe Human Resources (HR...', 'human-resources', 'Human Resources', 1, '2024-09-27 12:45:43', '2024-11-05 14:00:57', NULL),
(4, 'Procurement', '<div class=\"markdown markdown-main-panel\" dir=\"ltr\">\r\n<h2 class=\"\" data-sourcepos=\"1:1-1:44\">Procurement Department description</h2>\r\n<p data-sourcepos=\"3:1-3:26\"><strong>Procurement Department</strong></p>\r\n<p data-sourcepos=\"5:1-5:142\">The Procurement Department is responsible for acquiring goods and services necessary for the organization\'s operations in a cost-effective and efficient manner. Our primary functions include:</p>\r\n<ul data-sourcepos=\"7:1-12:0\">\r\n<li data-sourcepos=\"7:1-7:148\"><strong>Vendor Management:</strong> Identifying, evaluating, and selecting reliable vendors who can provide quality products or services at competitive prices.</li>\r\n<li data-sourcepos=\"8:1-8:139\"><strong>Purchasing:</strong> Placing orders with vendors, negotiating terms and conditions, and managing the procurement process from start to finish.</li>\r\n<li data-sourcepos=\"9:1-9:165\"><strong>Contract Management:</strong> Developing and managing contracts with vendors to ensure compliance with contractual obligations and protect the organization\'s interests.</li>\r\n<li data-sourcepos=\"10:1-10:178\"><strong>Supplier Relationship Management:</strong> Building and maintaining strong relationships with suppliers to foster collaboration and ensure a continuous supply of goods and services.</li>\r\n<li data-sourcepos=\"11:1-12:0\"><strong>Cost Reduction:</strong> Implementing strategies to reduce procurement costs, such as negotiating better prices, consolidating purchases, and identifying cost-saving opportunities.</li>\r\n</ul>\r\n<p data-sourcepos=\"13:1-13:144\">By effectively managing the procurement process, the Procurement Department contributes to the organization\'s overall profitability and success.</p>\r\n</div>', NULL, 'Yohannes', 10, 0.00, '\r\nProcurement Department description\r\nProcurement Department\r\nThe Procurement Department is responsi...', 'procurement-department', NULL, 1, '2024-09-27 13:41:27', '2024-11-05 14:01:15', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(10) UNSIGNED NOT NULL,
  `clientid` int(10) UNSIGNED DEFAULT NULL,
  `userid` int(10) UNSIGNED DEFAULT NULL,
  `isinvoice` int(10) NOT NULL DEFAULT 0,
  `invoicestatusid` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `invoicenumber` varchar(255) NOT NULL,
  `clientpo` varchar(255) DEFAULT NULL,
  `ponumber` varchar(255) DEFAULT NULL,
  `invoiceat` date DEFAULT NULL,
  `dueat` date DEFAULT NULL,
  `terms` text DEFAULT NULL,
  `shipvia` varchar(255) DEFAULT NULL,
  `shipat` date DEFAULT NULL,
  `salesrepresentative` varchar(255) DEFAULT NULL,
  `discountamount` double(8,2) DEFAULT NULL,
  `totalamount` decimal(13,2) DEFAULT NULL,
  `netbalance` decimal(13,2) DEFAULT NULL,
  `taxrateid` int(10) DEFAULT NULL,
  `quoteid` int(10) UNSIGNED DEFAULT NULL,
  `quoteinvoiceid` int(10) UNSIGNED DEFAULT NULL,
  `quotenumber` varchar(45) DEFAULT NULL,
  `isamountdiscount` tinyint(1) DEFAULT NULL,
  `invoicefooter` text DEFAULT NULL,
  `partialpayment` decimal(13,2) DEFAULT NULL,
  `customernotes` varchar(1000) DEFAULT NULL,
  `statementnotes` varchar(1000) DEFAULT NULL,
  `publicnotes` text DEFAULT NULL,
  `internalnotes` varchar(1000) DEFAULT NULL,
  `customvalue1` decimal(13,2) DEFAULT NULL,
  `customvalue2` decimal(13,2) DEFAULT NULL,
  `customtextvalue2` varchar(255) DEFAULT NULL,
  `customtextvalue1` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` int(11) NOT NULL,
  `userid` int(10) UNSIGNED DEFAULT NULL,
  `invoiceid` int(10) UNSIGNED DEFAULT NULL,
  `productkey` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `itemid` int(11) UNSIGNED DEFAULT NULL,
  `itemdescription` varchar(255) DEFAULT NULL,
  `quantity` decimal(13,2) DEFAULT NULL,
  `unitprice` decimal(13,2) DEFAULT NULL,
  `amount` decimal(13,2) DEFAULT NULL,
  `taxrateid` int(10) UNSIGNED DEFAULT NULL,
  `customvalue1` varchar(255) DEFAULT NULL,
  `customvalue2` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_status`
--

CREATE TABLE `invoice_status` (
  `id` int(10) UNSIGNED NOT NULL,
  `statusname` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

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

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `account_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `category_type` varchar(100) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `vendor_id` int(11) DEFAULT NULL,
  `alternate_vendor_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `code` varchar(100) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(100) DEFAULT NULL,
  `item_condition` varchar(100) DEFAULT NULL,
  `color` varchar(100) DEFAULT NULL,
  `horse_power` varchar(100) DEFAULT NULL,
  `is_in_active` int(11) DEFAULT NULL,
  `default_tax_rate_id` int(11) DEFAULT NULL,
  `expiry_at` datetime DEFAULT NULL,
  `minimum_stock` int(11) DEFAULT NULL,
  `reorder_quantity` int(11) DEFAULT NULL,
  `part_number` varchar(100) DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `stocking_unit_measurement` varchar(100) DEFAULT NULL,
  `substitution` varchar(100) DEFAULT NULL,
  `notes` varchar(100) DEFAULT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `manufacturer_id` int(11) DEFAULT NULL,
  `manufacturer_name` varchar(100) DEFAULT NULL,
  `model_year` int(11) DEFAULT NULL,
  `model_number` varchar(100) DEFAULT NULL,
  `engine_number` varchar(100) DEFAULT NULL,
  `chassis_number` varchar(100) DEFAULT NULL,
  `engine_type` varchar(100) DEFAULT NULL,
  `engine_size` varchar(100) DEFAULT NULL,
  `engine_hp_category` varchar(100) DEFAULT NULL,
  `engine_number_of_cylinder` varchar(100) DEFAULT NULL,
  `engine_aspiration` varchar(100) DEFAULT NULL,
  `engine_bore_stroke_mm` varchar(100) DEFAULT NULL,
  `engine_displacement_cc` varchar(100) DEFAULT NULL,
  `engine_torgue_mm` varchar(100) DEFAULT NULL,
  `engine_compresison_ratio` varchar(100) DEFAULT NULL,
  `engine_rate_prm_mm` varchar(100) DEFAULT NULL,
  `engine_air_cleaner` varchar(100) DEFAULT NULL,
  `fuel_efficiency` varchar(100) DEFAULT NULL,
  `fuel_type` varchar(100) DEFAULT NULL,
  `transmission_drive` varchar(100) DEFAULT NULL,
  `transmission_clutch` varchar(100) DEFAULT NULL,
  `transmission_gear_box` varchar(100) DEFAULT NULL,
  `transmission_details` varchar(100) DEFAULT NULL,
  `speed_maximum` varchar(100) DEFAULT NULL,
  `speed_minimum` varchar(100) DEFAULT NULL,
  `brake_description` varchar(100) DEFAULT NULL,
  `brake_type_of_actuation` varchar(100) DEFAULT NULL,
  `brake_parking_brake` varchar(100) DEFAULT NULL,
  `brake_type` varchar(100) DEFAULT NULL,
  `power_take_off_rpm` varchar(100) DEFAULT NULL,
  `power_take_off_actuation` varchar(100) DEFAULT NULL,
  `power_take_off` varchar(100) DEFAULT NULL,
  `electrical_battery` varchar(100) DEFAULT NULL,
  `electrical_alternator` varchar(100) DEFAULT NULL,
  `electrical_trailer_socket` varchar(100) DEFAULT NULL,
  `electrical_starter_motor` varchar(100) DEFAULT NULL,
  `steering_type` varchar(100) DEFAULT NULL,
  `hydraulic_lifting_capacity` varchar(100) DEFAULT NULL,
  `hydraulic_three_point_linkage` varchar(100) DEFAULT NULL,
  `hydraulic_draft_control` varchar(100) DEFAULT NULL,
  `hydraulic_auxiliary_circuit` varchar(100) DEFAULT NULL,
  `hydraulic_number_of_spool_valve` varchar(100) DEFAULT NULL,
  `neutral_safety_switch` varchar(100) DEFAULT NULL,
  `pto_safety_switch` varchar(100) DEFAULT NULL,
  `clutch_safety_switch` varchar(100) DEFAULT NULL,
  `capacity_fuel_tank_liter` varchar(100) DEFAULT NULL,
  `capacity_engine_oil` varchar(100) DEFAULT NULL,
  `capacity_hydraulic_transmission` varchar(100) DEFAULT NULL,
  `turning_circle_without_brake` varchar(100) DEFAULT NULL,
  `turning_circle_with_brake` varchar(100) DEFAULT NULL,
  `tyre_front` varchar(100) DEFAULT NULL,
  `tyre_rear` varchar(100) DEFAULT NULL,
  `gross_weight_kg` varchar(100) DEFAULT NULL,
  `dimension_wheel_base_mm` varchar(100) DEFAULT NULL,
  `dimension_total_length_mm` varchar(100) DEFAULT NULL,
  `dimension_total_width_mm` varchar(100) DEFAULT NULL,
  `dimension_ground_clear_mm` varchar(100) DEFAULT NULL,
  `number_of_disk` varchar(100) DEFAULT NULL,
  `disc_diameter` varchar(100) DEFAULT NULL,
  `working_width` varchar(100) DEFAULT NULL,
  `working_depth` varchar(100) DEFAULT NULL,
  `frame` varchar(100) DEFAULT NULL,
  `bearing_in_disc_and_furrow_roller` varchar(100) DEFAULT NULL,
  `disc_adjustment` varchar(100) DEFAULT NULL,
  `furrow_wheel` varchar(100) DEFAULT NULL,
  `blade_type` varchar(100) DEFAULT NULL,
  `scrapers` varchar(100) DEFAULT NULL,
  `hitching_type` varchar(100) DEFAULT NULL,
  `power_requirement` varchar(100) DEFAULT NULL,
  `disc_distance` varchar(100) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `account_id`, `user_id`, `category_id`, `category_type`, `brand_id`, `vendor_id`, `alternate_vendor_id`, `country_id`, `code`, `title`, `description`, `quantity`, `price`, `image`, `item_condition`, `color`, `horse_power`, `is_in_active`, `default_tax_rate_id`, `expiry_at`, `minimum_stock`, `reorder_quantity`, `part_number`, `type`, `location`, `stocking_unit_measurement`, `substitution`, `notes`, `slug`, `manufacturer_id`, `manufacturer_name`, `model_year`, `model_number`, `engine_number`, `chassis_number`, `engine_type`, `engine_size`, `engine_hp_category`, `engine_number_of_cylinder`, `engine_aspiration`, `engine_bore_stroke_mm`, `engine_displacement_cc`, `engine_torgue_mm`, `engine_compresison_ratio`, `engine_rate_prm_mm`, `engine_air_cleaner`, `fuel_efficiency`, `fuel_type`, `transmission_drive`, `transmission_clutch`, `transmission_gear_box`, `transmission_details`, `speed_maximum`, `speed_minimum`, `brake_description`, `brake_type_of_actuation`, `brake_parking_brake`, `brake_type`, `power_take_off_rpm`, `power_take_off_actuation`, `power_take_off`, `electrical_battery`, `electrical_alternator`, `electrical_trailer_socket`, `electrical_starter_motor`, `steering_type`, `hydraulic_lifting_capacity`, `hydraulic_three_point_linkage`, `hydraulic_draft_control`, `hydraulic_auxiliary_circuit`, `hydraulic_number_of_spool_valve`, `neutral_safety_switch`, `pto_safety_switch`, `clutch_safety_switch`, `capacity_fuel_tank_liter`, `capacity_engine_oil`, `capacity_hydraulic_transmission`, `turning_circle_without_brake`, `turning_circle_with_brake`, `tyre_front`, `tyre_rear`, `gross_weight_kg`, `dimension_wheel_base_mm`, `dimension_total_length_mm`, `dimension_total_width_mm`, `dimension_ground_clear_mm`, `number_of_disk`, `disc_diameter`, `working_width`, `working_depth`, `frame`, `bearing_in_disc_and_furrow_roller`, `disc_adjustment`, `furrow_wheel`, `blade_type`, `scrapers`, `hitching_type`, `power_requirement`, `disc_distance`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10007460BE', 'SPINDLE SMALL (4-WD)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spindle-small-4-wd', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-10-27 10:34:36', '2024-10-27 10:34:36', NULL),
(2, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10026301AB', 'STARTING SWITCH ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'starting-switch', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-10-27 10:34:52', '2024-10-27 10:34:52', NULL),
(3, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081409AA', 'CROWN GEAR Z=70', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'crown-gear-z70', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-10-27 10:35:09', '2024-10-27 10:35:09', NULL),
(4, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10027548AE', 'WHEEL CARRIER (FRONT AXLE 4WD)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'wheel-carrier-front-axle-4wd', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-10-27 10:35:42', '2024-10-27 10:35:42', NULL),
(5, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081378AA', 'FORK 3RD-4TH', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fork-3rd-4th', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-10-27 10:36:00', '2024-10-27 10:36:00', NULL),
(6, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081457AA', 'PTO CONTROL PIN', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pto-control-pin', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-10-27 10:36:13', '2024-10-27 10:36:13', NULL),
(7, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081381AA', 'ROD 1ST-2ND', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'rod-1st-2nd', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-10-27 10:36:31', '2024-10-27 10:36:31', NULL),
(8, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '803410003BF', 'ALTERNATOR ASSY_36AMP WITH PULLEY ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', 'ADIS ABEBA', 'Each', NULL, '', 'alternator-assy_36amp-with-pulley', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-10-27 10:36:44', '2024-11-05 17:03:04', NULL),
(9, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10066723AA', 'SPIDER KIT SET (10*8) FOR MST', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spider-kit-set-108-for-mst', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-10-27 10:36:55', '2024-10-27 10:36:55', NULL),
(10, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081281AA', 'GEAR Z=46/35', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gear-z4635', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-10-27 10:37:07', '2024-10-27 10:37:07', NULL),
(11, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10023524AB', 'COOLANT ASSY ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'coolant-assy', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-10-27 10:37:29', '2024-10-27 10:37:29', NULL),
(12, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '203406001A', 'WATER PUMP REPAIR KIT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'water-pump-repair-kit', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-10-27 10:38:00', '2024-10-27 10:38:33', NULL),
(13, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20003842AA', 'BEARING 6013-2RSR', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-6013-2rsr', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-10-27 10:38:14', '2024-10-29 20:29:57', NULL),
(14, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081415AA', 'GEAR Z=27', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gear-z27', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 15:44:37', '2024-11-05 15:44:37', NULL),
(15, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081399AA', 'REDUCER ROD ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'reducer-rod', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 15:49:38', '2024-11-05 15:49:38', NULL),
(16, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10011534AA', 'BEARING NEEDLES KIT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-needles-kit', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 15:50:44', '2024-11-05 15:50:44', NULL),
(17, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '803402044A', 'HYD. PUMP ASSY._4Mtg (21.8CC) Lift', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'hyd-pump-assy_4mtg-218cc-lift', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 15:51:22', '2024-11-05 15:51:22', NULL),
(18, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '804608229A', 'FUEL FEED PUMP (PRICOL) ROTARY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fuel-feed-pump-pricol-rotary', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 15:52:21', '2024-11-05 15:52:21', NULL),
(19, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703404188A', 'CAM GEAR (30) IH', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'cam-gear-30-ih', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 15:52:59', '2024-11-05 15:52:59', NULL),
(20, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10029772AA', 'FLEXIBLE PIPE FROM STG UNIT TO STG CYL L', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'flexible-pipe-from-stg-unit-to-stg-cyl-l', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 15:53:42', '2024-11-05 15:53:42', NULL),
(21, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081999AA', 'LEVER KIT (PTO)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'lever-kit-pto', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 15:54:25', '2024-11-05 15:54:25', NULL),
(22, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081228AA', 'SLEEVE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'sleeve', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 15:55:29', '2024-11-05 15:55:29', NULL),
(23, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20003843AA', 'BALL BEARING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'ball-bearing', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 15:56:43', '2024-11-05 15:56:43', NULL),
(24, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081259AA', 'GEAR Z=36/36', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gear-z3636', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 15:57:21', '2024-11-05 15:57:21', NULL),
(25, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '803403014J', 'CONNECTING ROD ASSY (Ø100,102,105)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'connecting-rod-assy-o100102105', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 15:58:20', '2024-11-05 15:58:20', NULL),
(26, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081258AA', 'BEARING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 15:59:04', '2024-11-05 15:59:04', NULL),
(27, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081145AA', 'BEARING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 15:59:50', '2024-11-05 15:59:50', NULL),
(28, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081290AA', 'BEARING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-2', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:01:29', '2024-11-05 16:01:29', NULL),
(29, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20004025AA', 'BEARING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-3', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:04:39', '2024-11-05 16:04:39', NULL),
(30, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081264AA', 'BEARING NEEDLES ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-needles', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:05:32', '2024-11-05 16:05:32', NULL),
(31, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '800407001C', 'OIL PUMP ASSY. (4CYL)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'oil-pump-assy-4cyl', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:06:25', '2024-11-05 16:06:25', NULL),
(32, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081998AA', 'LEVER KIT (MAIN)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'lever-kit-main', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:06:57', '2024-11-05 16:06:57', NULL),
(33, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081468AA', 'GEAR Z=213', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gear-z213', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:07:53', '2024-11-05 16:07:53', NULL),
(34, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10011993AA', 'GEAR Z=60  145096', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gear-z60-145096', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:08:35', '2024-11-05 16:08:35', NULL),
(35, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081253AA', 'GEAR Z=43', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gear-z43', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:09:40', '2024-11-05 16:09:40', NULL),
(36, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081222AA', 'GEAR Z=52/33', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gear-z5233', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:10:19', '2024-11-05 16:10:19', NULL),
(37, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081428AA', 'PTO GEAR ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pto-gear', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:11:05', '2024-11-05 16:11:05', NULL),
(38, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081003AA', 'OR6212 D=53.34 SH70/80', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'or6212-d5334-sh7080', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:11:40', '2024-11-05 16:11:40', NULL),
(39, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10028489AB', 'ALUMINIUM TYPE WATER SEPARATOR', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'aluminium-type-water-separator', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:12:48', '2024-11-05 16:12:48', NULL),
(40, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081285AA', 'CENTRAL CLUTCH ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'central-clutch', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:13:52', '2024-11-05 16:13:52', NULL),
(41, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '803407007A', 'HEAT EXCHANGER (10 PLATES)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'heat-exchanger-10-plates', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:14:32', '2024-11-05 16:14:32', NULL),
(42, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '803404026A', 'TOP INTERMEDIATE GEAR ASSY. (IH)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'top-intermediate-gear-assy-ih', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:15:28', '2024-11-05 16:15:28', NULL),
(43, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20004516AA', 'BALL BEARING 6208 2RS1', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'ball-bearing-6208-2rs1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:17:32', '2024-11-05 16:17:32', NULL),
(44, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081139AA', 'BEARING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-4', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:18:12', '2024-11-05 16:18:12', NULL),
(45, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703403333A', 'TIMING GEAR_CRANK #35 (IH)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'timing-gear_crank-35-ih', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:20:40', '2024-11-05 16:20:40', NULL),
(46, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081473AA', 'SLEEVE ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'sleeve-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:21:14', '2024-11-05 16:21:14', NULL),
(47, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081004AA', 'LINK', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'link', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:21:51', '2024-11-05 16:21:51', NULL),
(48, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081367AA', 'INNER ROD', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'inner-rod', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:22:40', '2024-11-05 16:22:40', NULL),
(49, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10080965AA', 'INLET HOSE (RADIATOR TO THERMOSTAT)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'inlet-hose-radiator-to-thermostat', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:24:07', '2024-11-05 16:24:07', NULL),
(50, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '300039960A', 'BATTERY CABLE POSITIVE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'battery-cable-positive', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:24:44', '2024-11-05 16:24:44', NULL),
(51, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '40000735AB', 'HYD. HOSE FROM RIGID PIPE TO R.H STR. CYL', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'hyd-hose-from-rigid-pipe-to-rh-str-cyl', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:25:15', '2024-11-05 16:25:15', NULL),
(52, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10082646AB', 'PULL TO STOP CABLE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pull-to-stop-cable', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:25:52', '2024-11-05 16:25:52', NULL),
(53, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10067744AB', 'LIFTOMATIC CABLE ASSY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'liftomatic-cable-assy', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:26:28', '2024-11-05 16:26:28', NULL),
(54, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081303AA', 'PINN', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pinn', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:32:01', '2024-11-05 16:32:01', NULL),
(55, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081446AA', 'SPRING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spring', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:32:38', '2024-11-05 16:32:38', NULL),
(56, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081391AA', 'PIN 6X36', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-6x36', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:34:12', '2024-11-05 16:34:12', NULL),
(57, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081395AA', 'PIN D9X17', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-d9x17', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:35:29', '2024-11-05 16:35:29', NULL),
(58, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081379AA', 'BALL D3/8', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'ball-d38', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:46:11', '2024-11-05 16:46:11', NULL),
(59, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081011AA', 'ELASTIC PIN ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'elastic-pin', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:46:45', '2024-11-05 16:46:45', NULL),
(60, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081299AA', 'ROLLER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'roller', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:47:14', '2024-11-05 16:47:14', NULL),
(61, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081359AA', 'PINN ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pinn-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:48:10', '2024-11-05 16:48:10', NULL),
(62, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10067947AA', 'CROSS SLOTTED TRUSS HEAD SCREW ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'cross-slotted-truss-head-screw', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:48:37', '2024-11-05 16:48:37', NULL),
(63, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081372AA', 'WASHER ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'washer', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:49:10', '2024-11-05 16:49:10', NULL),
(64, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081301AA', 'O-RING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'o-ring', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:49:36', '2024-11-05 16:49:36', NULL),
(65, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10028334AC', 'SPHERICAL BUSHING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spherical-bushing', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:50:46', '2024-11-05 16:50:46', NULL),
(66, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081491AA', 'SPRING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spring-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:51:19', '2024-11-05 16:51:19', NULL),
(67, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081268AA', 'PIN 6X36', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-6x36-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:51:50', '2024-11-05 16:51:50', NULL),
(68, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10028493AB', 'SPHERICAL CAP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spherical-cap', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:52:19', '2024-11-05 16:52:19', NULL),
(69, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081269AA', 'BUSH ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bush', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:52:45', '2024-11-05 16:52:45', NULL),
(70, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10065221AC', 'SCREW FOR REAR ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'screw-for-rear', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:53:17', '2024-11-05 16:53:17', NULL),
(71, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10005250AE', 'CLAMP FOR FUEL CUT OFF WIRE ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'clamp-for-fuel-cut-off-wire', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:53:51', '2024-11-05 16:53:51', NULL),
(72, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081006AA', 'PIN.', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:54:23', '2024-11-05 16:54:23', NULL),
(73, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20004359AA', 'OIL SEAL (114X135X13)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'oil-seal-114x135x13', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:54:57', '2024-11-05 16:54:57', NULL),
(74, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10028336AB', 'BUSH FOR FORK DIFF. SIDE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bush-for-fork-diff-side', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:55:21', '2024-11-05 16:55:21', NULL),
(75, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10071015AC', 'FUEL TANK CAP WITH KEY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fuel-tank-cap-with-key', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:56:11', '2024-11-05 16:56:11', NULL),
(76, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081001AA', 'BALSELE 95/110X12.5', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'balsele-95110x125', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:56:42', '2024-11-05 16:56:42', NULL),
(77, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20004034AA', 'SEAL (130X160X14)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', 'ADIS ABEBA', 'Each', NULL, '', 'seal-130x160x14', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:57:16', '2024-11-05 17:02:23', NULL),
(78, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703008023D', 'FUEL PIPE (FEED PUMP TO FILTER)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fuel-pipe-feed-pump-to-filter', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:57:46', '2024-11-05 16:57:46', NULL),
(79, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10013653AA', 'GEAR 429725', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gear-429725', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:58:16', '2024-11-05 16:58:16', NULL),
(80, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10013962AA', 'PIN 414525', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-414525', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:58:49', '2024-11-05 16:58:49', NULL),
(81, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081466AA', 'GEAR Z=57 ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gear-z57', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:59:14', '2024-11-05 16:59:14', NULL),
(82, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081277AA', 'GEAR Z=52/33', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gear-z5233-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 16:59:58', '2024-11-05 16:59:58', NULL),
(83, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '21000110AA', 'STUD', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'stud', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:00:26', '2024-11-05 17:00:26', NULL),
(84, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081013AA', 'SHAFT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'shaft', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:00:55', '2024-11-05 17:00:55', NULL),
(85, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081296AA', 'DIFFERENTIAL BOX', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'differential-box', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:01:21', '2024-11-05 17:01:21', NULL),
(86, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10080996AA', 'KIT GASKRT ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'kit-gaskrt', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:02:16', '2024-11-05 17:02:16', NULL),
(87, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081390AA', 'SPRING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spring-2', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:02:44', '2024-11-05 17:02:44', NULL);
INSERT INTO `items` (`id`, `account_id`, `user_id`, `category_id`, `category_type`, `brand_id`, `vendor_id`, `alternate_vendor_id`, `country_id`, `code`, `title`, `description`, `quantity`, `price`, `image`, `item_condition`, `color`, `horse_power`, `is_in_active`, `default_tax_rate_id`, `expiry_at`, `minimum_stock`, `reorder_quantity`, `part_number`, `type`, `location`, `stocking_unit_measurement`, `substitution`, `notes`, `slug`, `manufacturer_id`, `manufacturer_name`, `model_year`, `model_number`, `engine_number`, `chassis_number`, `engine_type`, `engine_size`, `engine_hp_category`, `engine_number_of_cylinder`, `engine_aspiration`, `engine_bore_stroke_mm`, `engine_displacement_cc`, `engine_torgue_mm`, `engine_compresison_ratio`, `engine_rate_prm_mm`, `engine_air_cleaner`, `fuel_efficiency`, `fuel_type`, `transmission_drive`, `transmission_clutch`, `transmission_gear_box`, `transmission_details`, `speed_maximum`, `speed_minimum`, `brake_description`, `brake_type_of_actuation`, `brake_parking_brake`, `brake_type`, `power_take_off_rpm`, `power_take_off_actuation`, `power_take_off`, `electrical_battery`, `electrical_alternator`, `electrical_trailer_socket`, `electrical_starter_motor`, `steering_type`, `hydraulic_lifting_capacity`, `hydraulic_three_point_linkage`, `hydraulic_draft_control`, `hydraulic_auxiliary_circuit`, `hydraulic_number_of_spool_valve`, `neutral_safety_switch`, `pto_safety_switch`, `clutch_safety_switch`, `capacity_fuel_tank_liter`, `capacity_engine_oil`, `capacity_hydraulic_transmission`, `turning_circle_without_brake`, `turning_circle_with_brake`, `tyre_front`, `tyre_rear`, `gross_weight_kg`, `dimension_wheel_base_mm`, `dimension_total_length_mm`, `dimension_total_width_mm`, `dimension_ground_clear_mm`, `number_of_disk`, `disc_diameter`, `working_width`, `working_depth`, `frame`, `bearing_in_disc_and_furrow_roller`, `disc_adjustment`, `furrow_wheel`, `blade_type`, `scrapers`, `hitching_type`, `power_requirement`, `disc_distance`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(88, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081365AA', 'SPRING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spring-3', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:03:15', '2024-11-05 17:03:15', NULL),
(89, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10080987AA', 'BUSH', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bush-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:03:50', '2024-11-05 17:03:50', NULL),
(90, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '800405076A', 'TURBO ASSY (90HO)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'turbo-assy-90ho', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:04:33', '2024-11-05 17:04:33', NULL),
(91, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10027504AC', 'WASHER ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'washer-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:05:04', '2024-11-05 17:05:04', NULL),
(92, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081010AA', 'BALSELE 55/70X8-10', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'balsele-5570x8-10', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:06:41', '2024-11-05 17:06:41', NULL),
(93, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081137AA', 'BEARING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-5', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:07:07', '2024-11-05 17:07:07', NULL),
(94, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20004097AA', 'TRB BEARING 32015X(75X115X25)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'trb-bearing-32015x75x115x25', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:07:37', '2024-11-05 17:07:37', NULL),
(95, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20004098AA', 'TR BEARING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'tr-bearing', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:08:05', '2024-11-05 17:08:05', NULL),
(96, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081377AA', 'PIN D6*30', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-d630', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:08:38', '2024-11-05 17:08:38', NULL),
(97, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10013528AA', 'COVER 406478', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'cover-406478', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:09:07', '2024-11-05 17:09:07', NULL),
(98, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10065075AD', 'INTERNAL GEAR Z=73', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'internal-gear-z73', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:09:52', '2024-11-05 17:09:52', NULL),
(99, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081088AA', 'DISTRIBUTOR ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'distributor', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:11:09', '2024-11-05 17:11:09', NULL),
(100, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081238AA', 'SECONDARY SHAFT Z=27', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'secondary-shaft-z27', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:11:54', '2024-11-05 17:11:54', NULL),
(101, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10018225AD', 'FOOT THROTTLE CABLE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'foot-throttle-cable', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:12:25', '2024-11-05 17:12:25', NULL),
(102, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '900407002D', 'OIL FILTER TUBE ASSY. 4CYL (TANDEM)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'oil-filter-tube-assy-4cyl-tandem', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:12:53', '2024-11-05 17:12:53', NULL),
(103, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10028342AB', 'BUSH FOR SWIVEL HOUSING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bush-for-swivel-housing', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:13:19', '2024-11-05 17:13:19', NULL),
(104, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081361AA', 'BOOTH', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'booth', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:13:47', '2024-11-05 17:13:47', NULL),
(105, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081364AA', 'SHIM 26X16.5X1', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'shim-26x165x1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:14:16', '2024-11-05 17:14:16', NULL),
(106, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081478AA', 'SPRING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spring-4', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:14:46', '2024-11-05 17:14:46', NULL),
(107, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081298AA', 'SPRING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spring-5', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:15:10', '2024-11-05 17:15:10', NULL),
(108, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10066341AC', 'SHIM FOR SHUTTLE GEAR ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'shim-for-shuttle-gear', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:15:42', '2024-11-05 17:15:42', NULL),
(109, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10002387AA', 'SPACER DIA 72X15', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spacer-dia-72x15', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:16:07', '2024-11-05 17:16:07', NULL),
(110, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10028428AC', 'TAIL PINION & CROWN GEAR SET', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'tail-pinion-crown-gear-set', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:16:38', '2024-11-05 17:16:38', NULL),
(111, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081283AA', 'SPACER ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spacer', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:17:24', '2024-11-05 17:17:24', NULL),
(112, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20003365AA', 'HEX NUT M16X1.5 - 8SA2GS', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'hex-nut-m16x15-8sa2gs', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-05 17:18:13', '2024-11-05 17:18:13', NULL),
(113, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081138AA', 'SLEEVE PUSHER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'sleeve-pusher', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:44:31', '2024-11-06 08:44:31', NULL),
(114, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '21000018AA', 'O RING (028603)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'o-ring-028603', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:45:03', '2024-11-06 08:45:03', NULL),
(115, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10013975AA', 'PIN 572321', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-572321', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:45:31', '2024-11-06 08:45:31', NULL),
(116, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081306AA', 'PLUG M22X1.5', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'plug-m22x15', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:45:54', '2024-11-06 08:45:54', NULL),
(117, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081156AA', 'BUSH', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bush-2', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:46:15', '2024-11-06 08:46:15', NULL),
(118, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '700407001B', 'DELIVERY PIPE ASSY (4CYL)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'delivery-pipe-assy-4cyl', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:46:43', '2024-11-06 08:46:43', NULL),
(119, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703402093A', 'FRONT OIL SEAL (VITON)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'front-oil-seal-viton', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:47:09', '2024-11-06 08:47:09', NULL),
(120, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081275AA', 'SHIM KIT (FROM 2.5MM TO 3.5 MM)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'shim-kit-from-25mm-to-35-mm', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:47:38', '2024-11-06 08:47:38', NULL),
(121, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081154AA', 'SEAL RING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'seal-ring', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:48:04', '2024-11-06 08:48:04', NULL),
(122, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10002402AD', 'HOSE (RADITOR TOW.PUMP)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'hose-raditor-towpump', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:48:38', '2024-11-06 08:48:38', NULL),
(123, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10080959AA', 'HOSE (TURBO CHARGER TO CONNECTOR)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'hose-turbo-charger-to-connector', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:49:04', '2024-11-06 08:49:04', NULL),
(124, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '700402243F', 'OIL PAN', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'oil-pan', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:49:28', '2024-11-06 08:49:28', NULL),
(125, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081469AA', 'SPRING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spring-6', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:49:54', '2024-11-06 08:49:54', NULL),
(126, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20004994AB', 'SPRING WASHER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spring-washer', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:50:15', '2024-11-06 08:50:15', NULL),
(127, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081480AA', 'PLUG M22X1.5', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'plug-m22x15-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:50:39', '2024-11-06 08:50:39', NULL),
(128, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081456AA', 'BALL', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'ball', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:51:06', '2024-11-06 08:51:06', NULL),
(129, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10011532AA', 'REVERSER LEVER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'reverser-lever', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:51:28', '2024-11-06 08:51:28', NULL),
(130, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10027498AB', 'WASHER FOR PLANET GEAR', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'washer-for-planet-gear', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:52:04', '2024-11-06 08:52:04', NULL),
(131, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081479AA', 'BALL D5/16', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'ball-d516', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:52:26', '2024-11-06 08:52:26', NULL),
(132, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081376AA', 'BLOCK ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'block', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:52:49', '2024-11-06 08:52:49', NULL),
(133, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10027514AF', 'BUSH (FRONT AXLE HOUSING)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bush-front-axle-housing', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:53:09', '2024-11-06 08:53:09', NULL),
(134, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081148AA', 'CLUTCH CONTROL FORK', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'clutch-control-fork', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:55:14', '2024-11-06 08:55:14', NULL),
(135, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10027625AA', 'V-RING (FRONT AXLE 4WD)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'v-ring-front-axle-4wd', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:55:40', '2024-11-06 08:55:40', NULL),
(136, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081287AA', 'THRUST WASHER ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'thrust-washer', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:56:05', '2024-11-06 08:56:05', NULL),
(137, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081160AA', 'BEARING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-6', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:56:37', '2024-11-06 08:56:37', NULL),
(138, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081431AA', 'BEARING SUPPORT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-support', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:57:01', '2024-11-06 08:57:01', NULL),
(139, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10041069AA', 'FULCRUM RING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fulcrum-ring', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:57:24', '2024-11-06 08:57:24', NULL),
(140, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081161AA', 'COVER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'cover', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:57:51', '2024-11-06 08:57:51', NULL),
(141, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081387AA', 'INNER LEVER (FW-REV)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'inner-lever-fw-rev', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:58:14', '2024-11-06 08:58:14', NULL),
(142, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10028335AC', 'CYLINDRICAL BUSHING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'cylindrical-bushing', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:58:40', '2024-11-06 08:58:40', NULL),
(143, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081224AA', 'SPACER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spacer-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:59:05', '2024-11-06 08:59:05', NULL),
(144, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081481AA', 'FORK PIN 506', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fork-pin-506', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 08:59:30', '2024-11-06 08:59:30', NULL),
(145, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081388AA', 'PIN ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:00:05', '2024-11-06 09:00:05', NULL),
(146, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081241AA', 'BEARING NEEDLES', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-needles-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:00:34', '2024-11-06 09:00:34', NULL),
(147, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081165AA', 'PLUG M 12X1.5', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'plug-m-12x15', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:01:02', '2024-11-06 09:01:02', NULL),
(148, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081308AA', 'GRUB SCREW M10X50', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'grub-screw-m10x50', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:01:27', '2024-11-06 09:01:27', NULL),
(149, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081373AA', 'FORK 1ST-2ND', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fork-1st-2nd', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:01:53', '2024-11-06 09:01:53', NULL),
(150, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081459AA', 'SLIDING BLOCK', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'sliding-block', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:02:17', '2024-11-06 09:02:17', NULL),
(151, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10017602AD', 'PUSH PULL CABLE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'push-pull-cable', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:03:22', '2024-11-06 09:03:22', NULL),
(152, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10029770BA', 'PIPE FROM STG. UNIT TO HOSE L.H', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pipe-from-stg-unit-to-hose-lh', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:03:44', '2024-11-06 09:03:44', NULL),
(153, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10080041AD', 'STABLIZER ASSY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'stablizer-assy', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:04:11', '2024-11-06 09:04:11', NULL),
(154, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081460AA', 'PIN 6X28', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-6x28', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:04:42', '2024-11-06 09:04:42', NULL),
(155, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703401145A', 'Bearing liner Ø76 (Rear - Bottom) Lead free', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-liner-o76-rear-bottom-lead-free', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:05:15', '2024-11-06 09:05:15', NULL),
(156, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081162AA', 'SEAL RING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'seal-ring-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:05:49', '2024-11-06 09:05:49', NULL),
(157, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10080871AB', 'RUBBER PAD ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'rubber-pad', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:06:14', '2024-11-06 09:06:14', NULL),
(158, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10028543AB', 'STUD ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'stud-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:06:36', '2024-11-06 09:06:36', NULL),
(159, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '04030800017FG', 'PUNCHED WASHER DIA17-DIA30.3', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'punched-washer-dia17-dia303', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:07:09', '2024-11-06 09:07:09', NULL),
(160, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081317AA', 'BRAKE DISC', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'brake-disk', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:07:34', '2024-11-18 10:01:58', NULL),
(161, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '300135178A', 'POLY V BELT 6PK.1260', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'poly-v-belt-6pk1260', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:07:54', '2024-11-06 09:07:54', NULL),
(162, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10024727CB', 'FUEL PIPE WATER SEPARATOR TO FEED PUMP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fuel-pipe-water-separator-to-feed-pump', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:08:22', '2024-11-06 09:08:22', NULL),
(163, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081219AA', 'WASHER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'washer-2', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:09:09', '2024-11-06 09:09:09', NULL),
(164, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081297AA', 'PIN ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-2', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:10:30', '2024-11-06 09:10:30', NULL),
(165, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081242AA', 'WASHER ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'washer-3', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:10:54', '2024-11-06 09:10:54', NULL),
(166, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081429AA', 'WASHER ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'washer-4', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:11:24', '2024-11-06 09:11:24', NULL),
(167, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081150AA', 'PINN', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pinn-2', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:12:11', '2024-11-06 09:12:11', NULL),
(168, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081221AA', 'SPACER ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spacer-2', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:13:01', '2024-11-06 09:13:01', NULL),
(169, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10013963AA', 'PIN 414526', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-414526', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:13:30', '2024-11-06 09:13:30', NULL),
(170, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081292AA', 'BOLT M12X80', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bolt-m12x80', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:13:55', '2024-11-06 09:13:55', NULL),
(171, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081291AA', 'LOCKING FLANGE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'locking-flange', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:14:21', '2024-11-06 09:14:21', NULL),
(172, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10080931CG', 'HANDLE FOR PARKING BRAKE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'handle-for-parking-brake', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:14:59', '2024-11-06 09:14:59', NULL),
(173, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10095603AA', 'Safety element of 17271AA', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'safety-element-of-17271aa', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:15:22', '2024-11-06 09:15:22', NULL),
(174, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10080961AA', 'AIR CLEANER HOSE PIPE CONNECTOR ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'air-cleaner-hose-pipe-connector', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:15:46', '2024-11-06 09:15:46', NULL);
INSERT INTO `items` (`id`, `account_id`, `user_id`, `category_id`, `category_type`, `brand_id`, `vendor_id`, `alternate_vendor_id`, `country_id`, `code`, `title`, `description`, `quantity`, `price`, `image`, `item_condition`, `color`, `horse_power`, `is_in_active`, `default_tax_rate_id`, `expiry_at`, `minimum_stock`, `reorder_quantity`, `part_number`, `type`, `location`, `stocking_unit_measurement`, `substitution`, `notes`, `slug`, `manufacturer_id`, `manufacturer_name`, `model_year`, `model_number`, `engine_number`, `chassis_number`, `engine_type`, `engine_size`, `engine_hp_category`, `engine_number_of_cylinder`, `engine_aspiration`, `engine_bore_stroke_mm`, `engine_displacement_cc`, `engine_torgue_mm`, `engine_compresison_ratio`, `engine_rate_prm_mm`, `engine_air_cleaner`, `fuel_efficiency`, `fuel_type`, `transmission_drive`, `transmission_clutch`, `transmission_gear_box`, `transmission_details`, `speed_maximum`, `speed_minimum`, `brake_description`, `brake_type_of_actuation`, `brake_parking_brake`, `brake_type`, `power_take_off_rpm`, `power_take_off_actuation`, `power_take_off`, `electrical_battery`, `electrical_alternator`, `electrical_trailer_socket`, `electrical_starter_motor`, `steering_type`, `hydraulic_lifting_capacity`, `hydraulic_three_point_linkage`, `hydraulic_draft_control`, `hydraulic_auxiliary_circuit`, `hydraulic_number_of_spool_valve`, `neutral_safety_switch`, `pto_safety_switch`, `clutch_safety_switch`, `capacity_fuel_tank_liter`, `capacity_engine_oil`, `capacity_hydraulic_transmission`, `turning_circle_without_brake`, `turning_circle_with_brake`, `tyre_front`, `tyre_rear`, `gross_weight_kg`, `dimension_wheel_base_mm`, `dimension_total_length_mm`, `dimension_total_width_mm`, `dimension_ground_clear_mm`, `number_of_disk`, `disc_diameter`, `working_width`, `working_depth`, `frame`, `bearing_in_disc_and_furrow_roller`, `disc_adjustment`, `furrow_wheel`, `blade_type`, `scrapers`, `hitching_type`, `power_requirement`, `disc_distance`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(175, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081454AA', 'PTO CONTROL FORK 10081454AA', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', '10081454aapto-control-fork', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:17:30', '2024-11-06 17:34:44', NULL),
(176, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081474AA', '4WD SHAFT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', '4wd-shaft', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:18:02', '2024-11-06 09:18:02', NULL),
(177, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10011990AA', 'BUSHING 134958', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bushing-134958', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:18:23', '2024-11-06 09:18:23', NULL),
(178, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081152AA', 'LEVER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'lever', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:18:48', '2024-11-06 09:18:48', NULL),
(179, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081142AA', 'SLEEVE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'sleeve-2', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:20:34', '2024-11-06 09:20:34', NULL),
(180, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081196AA', 'PRIMARY SHAFT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'primary-shaft', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:21:13', '2024-11-06 09:21:13', NULL),
(181, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10065119AC', 'SLEEVE FOR INNER BUSH PTO ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'sleeve-for-inner-bush-pto', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:21:39', '2024-11-06 09:21:39', NULL),
(182, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081164AA', 'COVER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'cover-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:22:09', '2024-11-06 09:22:09', NULL),
(183, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '70340600IB', 'GASKET (WATER PUMP HSG.)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gasket-water-pump-hsg', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:22:34', '2024-11-06 09:22:34', NULL),
(184, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10095604AA', 'SWITCH FOR HAZARD WARNING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'switch-for-hazard-warning', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:23:01', '2024-11-06 09:23:01', NULL),
(185, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10066625AA', 'NEUTRAL SAFETY SWITCH', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'neutral-safety-switch', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:23:27', '2024-11-06 09:23:27', NULL),
(186, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10053758AA', 'CLUTCH SAFETY SWITCH', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'clutch-safety-switch', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:23:55', '2024-11-06 09:23:55', NULL),
(187, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10067786AA', 'PTO SAFETY SWITCH ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pto-safety-switch', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:30:00', '2024-11-06 09:30:00', NULL),
(188, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081575AA', 'OIL SEAL ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'oil-seal', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:41:50', '2024-11-06 09:41:50', NULL),
(189, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081435AA', 'SEAL RING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'seal-ring-2', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:42:18', '2024-11-06 09:42:18', NULL),
(190, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703405042A', 'VALVE OIL SEAL', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'valve-oil-seal', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:43:25', '2024-11-06 09:43:25', NULL),
(191, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081200AA', 'SYNCHRO RING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'synchro-ring', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:43:50', '2024-11-06 09:43:50', NULL),
(192, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081305AA', 'SPRING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spring-7', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:44:14', '2024-11-06 09:44:14', NULL),
(193, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10087861AA', 'SWITCH FOR WORK LIGHT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'switch-for-work-light', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:44:37', '2024-11-06 09:44:37', NULL),
(194, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20004036AB', 'SEAL (45X60X10)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'seal-45x60x10', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:46:50', '2024-11-06 09:46:50', NULL),
(195, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10017954AA', 'MAIN RELAY-CRDI-75', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'main-relay-crdi-75', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:47:23', '2024-11-06 09:47:23', NULL),
(196, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703401087A', 'CRLINDER LINER SEALING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'crlinder-liner-sealing', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:47:48', '2024-11-06 09:47:48', NULL),
(197, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10017862AA', 'RELAY NC & NO TYPE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'relay-nc-no-type', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:48:19', '2024-11-06 09:48:19', NULL),
(198, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10080433AA', 'DRIVEN PLATE ASSY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'driven-plate-assy', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:48:44', '2024-11-06 09:48:44', NULL),
(199, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10029416AC', 'DRIVEN PLATE ASSY.Ø 280', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'driven-plate-assyo-280', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:49:09', '2024-11-06 09:49:09', NULL),
(200, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081433AA', 'SPACER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spacer-3', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:49:35', '2024-11-06 09:49:35', NULL),
(201, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081396AA', 'REDUCER FORK', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'reducer-fork', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:50:05', '2024-11-06 09:50:05', NULL),
(202, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081453AA', 'PTO CONTROL LEVER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pto-control-lever', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:50:31', '2024-11-06 09:50:31', NULL),
(203, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081493AA', 'FORK', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fork', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:50:55', '2024-11-06 09:50:55', NULL),
(204, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081366AA', 'LEVER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'lever-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:51:19', '2024-11-06 09:51:19', NULL),
(205, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081397AA', 'SPEED FORK', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'speed-fork', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:51:51', '2024-11-06 09:51:51', NULL),
(206, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081240AA', 'SPACER ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spacer-4', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:52:17', '2024-11-06 09:52:17', NULL),
(207, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081408AA', 'O RING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'o-ring-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:52:43', '2024-11-06 09:52:43', NULL),
(208, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081140AA', 'SLEEVE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'sleeve-3', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:53:06', '2024-11-06 09:53:06', NULL),
(209, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10027561AE', 'BUSH (FRONT AXLE HSG.)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bush-front-axle-hsg', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:53:27', '2024-11-06 09:53:27', NULL),
(210, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081276AA', 'BEARING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-7', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:53:54', '2024-11-06 09:53:54', NULL),
(211, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081168AA', 'BEARING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-8', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:54:25', '2024-11-06 09:54:25', NULL),
(212, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10013949AA', 'NEEDLE CAGE KIT 374137', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'needle-cage-kit-374137', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:54:53', '2024-11-06 09:54:53', NULL),
(213, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10023560AC', 'MAGNETIC STRAINER ASSY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'magnetic-strainer-assy', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:55:53', '2024-11-06 09:55:53', NULL),
(214, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081244AA', 'SYNCHRONIZER KIT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'synchronizer-kit', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:56:33', '2024-11-06 09:56:33', NULL),
(215, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '04000135072AA', 'BALL BEARING 6207', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'ball-bearing-6207', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:57:00', '2024-11-06 09:57:00', NULL),
(216, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '903408255A', 'FEED PUMP (F002 A50 040)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'feed-pump-f002-a50-040', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:57:52', '2024-11-06 09:57:52', NULL),
(217, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081385AA', 'RODD', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'rodd', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:58:23', '2024-11-06 09:58:23', NULL),
(218, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10018421AB', 'HYD. PUMP 19CC + 16CC', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'hyd-pump-19cc-16cc', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:58:53', '2024-11-06 09:58:53', NULL),
(219, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081434AA', 'PTO COVER ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pto-cover', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:59:31', '2024-11-06 09:59:31', NULL),
(220, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10022572AD', 'DUAL CLUTCH ASSEMBLY Ø280', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'dual-clutch-assembly-o280', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 09:59:56', '2024-11-06 09:59:56', NULL),
(221, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10095095AAA', 'Filter Element for 10018298, EFHP050A10L1', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'filter-element-for-10018298-efhp050a10l1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:00:24', '2024-11-06 10:00:24', NULL),
(222, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10011516AK', 'STEERING TANK ASSY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'steering-tank-assy', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:00:47', '2024-11-06 10:00:47', NULL),
(223, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '41000745AA', 'ELEMENT ASSEMBLY, PRIMARY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'element-assembly-primary', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:01:15', '2024-11-06 10:01:15', NULL),
(224, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '803408047A', 'INJ. ASSY_P 5X0.206', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'inj-assy_p-5x0206', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:08:11', '2024-11-06 10:08:11', NULL),
(225, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '41000746AA', 'ELEMENT ASSEMBLY, SAFETY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'element-assembly-safety', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:10:40', '2024-11-06 10:10:40', NULL),
(226, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20004976AA', 'ANGULAR CONTACT CLUTCH RELEASE ASSY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'angular-contact-clutch-release-assy', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:11:09', '2024-11-06 10:11:09', NULL),
(227, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20005060AA', 'BALL BEARING 6208  ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'ball-bearing-6208', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:11:32', '2024-11-06 10:11:32', NULL),
(228, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10027538AC', 'PLANET GEAR Z=34', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'planet-gear-z34', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:11:57', '2024-11-06 10:11:57', NULL),
(229, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20003859AA', 'BALL BEARING 6008 NR ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'ball-bearing-6008-nr', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:12:25', '2024-11-06 10:12:25', NULL),
(230, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081230AA', 'BEARING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-9', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:12:52', '2024-11-06 10:12:52', NULL),
(231, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '200403078A', 'B-End liner set Ø64 (4cyl-8pcs)std. CU', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'b-end-liner-set-o64-4cyl-8pcsstd-cu', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:13:22', '2024-11-06 10:13:22', NULL),
(232, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20004024AA', 'BEARING 30209', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-30209', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:13:50', '2024-11-06 10:13:50', NULL),
(233, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081401AA', 'BEARING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-10', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:14:28', '2024-11-06 10:14:28', NULL),
(234, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '300120498A', 'GEAR Z=27 AND BUSH ASSY- 433945', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gear-z27-and-bush-assy-433945', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:15:05', '2024-11-06 10:15:05', NULL),
(235, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081414AA ', 'BEARING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-11', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:16:24', '2024-11-06 10:16:24', NULL),
(236, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10002726AA', 'FUEL FILTER KIT (MICO) 2PCS', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fuel-filter-kit-mico-2pcs', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:16:47', '2024-11-06 10:16:47', NULL),
(237, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10004836AB', 'ELEMENT OIL LUBRICANT FILTER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'element-oil-lubricant-filter', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:17:10', '2024-11-06 10:17:10', NULL),
(238, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '903408257A', 'Filter cartridge of 9034088186A ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'filter-cartridge-of-9034088186a', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:17:37', '2024-11-06 10:17:37', NULL),
(239, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10027339AB', 'HYDRAULIC FILTER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'hydraulic-filter', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:18:02', '2024-11-06 10:18:02', NULL),
(240, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '803406024I', 'WATER PUMP ASSY_TURBO (Ø90-PS)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'water-pump-assy_turbo-o90-ps', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:18:27', '2024-11-06 10:18:27', NULL),
(241, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081382AA', 'WASHER ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'washer-5', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:18:48', '2024-11-06 10:18:48', NULL),
(242, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '300370335A', 'PISTON/PIN/CIRCLIP-SET (DIA-105)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pistonpincirclip-set-dia-105', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:19:12', '2024-11-06 10:19:12', NULL),
(243, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081407AA', 'BEARING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-12', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:19:37', '2024-11-06 10:19:37', NULL),
(244, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081215AA', 'GEAR Z=34', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gear-z34', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:19:59', '2024-11-06 10:19:59', NULL),
(245, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '21000074AA', 'BEARING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-13', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:20:31', '2024-11-06 10:20:31', NULL),
(246, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081216AA', 'GEAR Z=37', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gear-z37', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:20:57', '2024-11-06 10:20:57', NULL),
(247, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081432AA', 'PTO GEAR Z=58', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pto-gear-z58', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:42:48', '2024-11-06 10:42:48', NULL),
(248, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081284AA', 'PTO SLEEVE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pto-sleeve', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:43:32', '2024-11-06 10:43:32', NULL),
(249, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081406AA', 'SEAL RING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'seal-ring-3', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:43:55', '2024-11-06 10:43:55', NULL),
(250, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10087428AA', 'MITA BUSH (900470)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'mita-bush-900470', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:44:18', '2024-11-06 10:44:18', NULL),
(251, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081430AA', 'BEARING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-14', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:44:47', '2024-11-06 10:44:47', NULL),
(252, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081214AA', 'BEARING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-15', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:45:12', '2024-11-06 10:45:12', NULL),
(253, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '11000678AA', 'Spherical Bushing and cap (kit)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spherical-bushing-and-cap-kit', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 10:45:40', '2024-11-06 10:45:40', NULL),
(254, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703402030A', 'MAIN OIL SEAL', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'main-oil-seal', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:17:54', '2024-11-06 11:17:54', NULL),
(255, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081198AA', 'SYNCHRONIZER KIT ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'synchronizer-kit-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:18:18', '2024-11-06 11:18:18', NULL),
(256, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703403265B', 'TIMING #GEAR #135 (FOR #CRANK)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'timing-gear-135-for-crank', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:18:46', '2024-11-06 11:18:46', NULL),
(257, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081439AA', 'PTO COUPLING ASSY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pto-coupling-assy', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:19:11', '2024-11-06 11:19:11', NULL),
(258, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10065074AE', 'PLANET GEAR Z=28', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'planet-gear-z28', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:19:34', '2024-11-06 11:19:34', NULL),
(259, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081261AA', 'BEARING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-16', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:19:57', '2024-11-06 11:19:57', NULL),
(260, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081452AA', 'BEARING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-17', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:20:18', '2024-11-06 11:20:18', NULL);
INSERT INTO `items` (`id`, `account_id`, `user_id`, `category_id`, `category_type`, `brand_id`, `vendor_id`, `alternate_vendor_id`, `country_id`, `code`, `title`, `description`, `quantity`, `price`, `image`, `item_condition`, `color`, `horse_power`, `is_in_active`, `default_tax_rate_id`, `expiry_at`, `minimum_stock`, `reorder_quantity`, `part_number`, `type`, `location`, `stocking_unit_measurement`, `substitution`, `notes`, `slug`, `manufacturer_id`, `manufacturer_name`, `model_year`, `model_number`, `engine_number`, `chassis_number`, `engine_type`, `engine_size`, `engine_hp_category`, `engine_number_of_cylinder`, `engine_aspiration`, `engine_bore_stroke_mm`, `engine_displacement_cc`, `engine_torgue_mm`, `engine_compresison_ratio`, `engine_rate_prm_mm`, `engine_air_cleaner`, `fuel_efficiency`, `fuel_type`, `transmission_drive`, `transmission_clutch`, `transmission_gear_box`, `transmission_details`, `speed_maximum`, `speed_minimum`, `brake_description`, `brake_type_of_actuation`, `brake_parking_brake`, `brake_type`, `power_take_off_rpm`, `power_take_off_actuation`, `power_take_off`, `electrical_battery`, `electrical_alternator`, `electrical_trailer_socket`, `electrical_starter_motor`, `steering_type`, `hydraulic_lifting_capacity`, `hydraulic_three_point_linkage`, `hydraulic_draft_control`, `hydraulic_auxiliary_circuit`, `hydraulic_number_of_spool_valve`, `neutral_safety_switch`, `pto_safety_switch`, `clutch_safety_switch`, `capacity_fuel_tank_liter`, `capacity_engine_oil`, `capacity_hydraulic_transmission`, `turning_circle_without_brake`, `turning_circle_with_brake`, `tyre_front`, `tyre_rear`, `gross_weight_kg`, `dimension_wheel_base_mm`, `dimension_total_length_mm`, `dimension_total_width_mm`, `dimension_ground_clear_mm`, `number_of_disk`, `disc_diameter`, `working_width`, `working_depth`, `frame`, `bearing_in_disc_and_furrow_roller`, `disc_adjustment`, `furrow_wheel`, `blade_type`, `scrapers`, `hitching_type`, `power_requirement`, `disc_distance`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(261, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081272AA', 'BEVEL GEAR SET Z=12/41', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bevel-gear-set-z1241', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:20:43', '2024-11-06 11:20:43', NULL),
(262, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081151AA', 'CLUTCH CONTROL FORK', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'clutch-control-fork-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:21:05', '2024-11-06 11:21:05', NULL),
(263, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081368AA', 'INNER ROD ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'inner-rod-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:21:30', '2024-11-06 11:21:30', NULL),
(264, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10013958AA', 'PIN 411492', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-411492', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:21:58', '2024-11-06 11:21:58', NULL),
(265, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10080989AA', 'BUSH', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bush-3', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:37:12', '2024-11-06 11:37:12', NULL),
(266, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10011538AA', 'INPUT SHAFT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'input-shaft', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:37:37', '2024-11-06 11:37:37', NULL),
(267, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '300168243A', 'PTO SHAFT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pto-shaft', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:37:59', '2024-11-06 11:37:59', NULL),
(268, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10065185AC', 'SEALING PLUG DIA-12', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'sealing-plug-dia-12', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:38:23', '2024-11-06 11:38:23', NULL),
(269, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, 'S1130602565FG', 'HUB SEAL ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'hub-seal', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:38:45', '2024-11-06 11:38:45', NULL),
(270, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20004023AA', 'BEARING JL819349/JL819310', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-jl819349jl819310', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:39:11', '2024-11-06 11:39:11', NULL),
(271, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081300AA', 'SLEEVE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'sleeve-4', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:39:37', '2024-11-06 11:39:37', NULL),
(272, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081450AA', 'BEARING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-18', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:40:01', '2024-11-06 11:40:01', NULL),
(273, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081177AA', 'PLUG M20.35X6', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'plug-m2035x6', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:40:23', '2024-11-06 11:40:23', NULL),
(274, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081458AA', 'PTO CONTROL LEVER ASSY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pto-control-lever-assy', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:40:46', '2024-11-06 11:40:46', NULL),
(275, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10013622AA', 'PIN 414193', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-414193', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:41:09', '2024-11-06 11:41:09', NULL),
(276, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '803407050B', 'REDUCTION VALVE ASSY (5 kgf/cm2) TURBO', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'reduction-valve-assy-5-kgfcm2-turbo', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:41:29', '2024-11-06 11:41:29', NULL),
(277, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081147AA', 'SPLIT PIN 5X14', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'split-pin-5x14', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:41:50', '2024-11-06 11:41:50', NULL),
(278, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10080050AA', 'TOP LINK ASSY ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'top-link-assy', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:42:13', '2024-11-06 11:42:13', NULL),
(279, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081369AA', 'PIN D6X26', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-d6x26', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:42:36', '2024-11-06 11:42:36', NULL),
(280, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081448AA', 'PTO COUPLING SLEEVE ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pto-coupling-sleeve', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:42:56', '2024-11-06 11:42:56', NULL),
(281, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703401143A', 'BEARING LINER Ø76 (BOTTOM) Lead free', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-liner-o76-bottom-lead-free', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:43:21', '2024-11-06 11:43:21', NULL),
(282, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10095629AA', 'FUEL TANK CAP WITH KEY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fuel-tank-cap-with-key-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:43:43', '2024-11-06 11:43:43', NULL),
(283, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081486AA', 'PIN D6X36', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-d6x36', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:44:10', '2024-11-06 11:44:10', NULL),
(284, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703401142A', 'BEARING LINER Ø76 (TOP) Lead free', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-liner-o76-top-lead-free', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:44:43', '2024-11-06 11:44:43', NULL),
(285, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081149AA', 'LEVER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'lever-2', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:45:05', '2024-11-06 11:45:05', NULL),
(286, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081012AA', 'CRANK HYDRAULIC LIFT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'crank-hydraulic-lift', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:45:26', '2024-11-06 11:45:26', NULL),
(287, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10039823AA', 'PTO OUTPUT SHAFT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pto-output-shaft', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:45:47', '2024-11-06 11:45:47', NULL),
(288, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081143AA', 'SUPPORT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'support', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:46:14', '2024-11-06 11:46:14', NULL),
(289, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10013957AA', 'FORK 406057', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fork-406057', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:46:39', '2024-11-06 11:46:39', NULL),
(290, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081289AA', 'SHAFT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'shaft-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:47:03', '2024-11-06 11:47:03', NULL),
(291, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10028755AA', 'DIA.SPR.DBL.CL.', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'diasprdblcl', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:47:22', '2024-11-06 11:47:22', NULL),
(292, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10070445AB', 'HOSE AIR CLEANER TO SUCTION PIPE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'hose-air-cleaner-to-suction-pipe', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:47:41', '2024-11-06 11:47:41', NULL),
(293, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10071294AA', 'GAS SPRING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gas-spring', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:48:01', '2024-11-06 11:48:01', NULL),
(294, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20004035AA', 'NEEDLE BEARING (25.6X4)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'needle-bearing-256x4', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:48:30', '2024-11-06 11:48:30', NULL),
(295, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10068191AA', 'FUEL COCK ASSY FOR FUEL TANK FRONT NECK', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fuel-cock-assy-for-fuel-tank-front-neck', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:48:52', '2024-11-06 11:48:52', NULL),
(296, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20004039AA', 'SEAL (33X50X9)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'seal-33x50x9', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:49:13', '2024-11-06 11:49:13', NULL),
(297, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '300044862A', 'SCREW FOR REAR AXLE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'screw-for-rear-axle', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:49:40', '2024-11-06 11:49:40', NULL),
(298, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20004038AA', 'SEAL (32X44X10)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'seal-32x44x10', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:50:03', '2024-11-06 11:50:03', NULL),
(299, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081400AA', 'SEAL RING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'seal-ring-4', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:51:01', '2024-11-06 11:51:01', NULL),
(300, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081286AA', 'DIFFERENTIAL KIT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'differential-kit', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:51:30', '2024-11-06 11:51:30', NULL),
(301, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081492AA', 'LEVER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'lever-3', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:52:19', '2024-11-06 11:52:19', NULL),
(302, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10004496AA', 'TENSION SPRING (BRAKE & CLUTCH MAJOR ASSY)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'tension-spring-brake-clutch-major-assy', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:53:18', '2024-11-06 11:53:18', NULL),
(303, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081384AA', 'SPRING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spring-8', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:54:20', '2024-11-06 11:54:20', NULL),
(304, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10011533AA', 'PTO SELECTION PLATE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pto-selection-plate', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:54:44', '2024-11-06 11:54:44', NULL),
(305, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10066726AA', 'LOCKING WASHER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'locking-washer', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:55:04', '2024-11-06 11:55:04', NULL),
(306, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081462AA', 'BOLT M8X16', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bolt-m8x16', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:55:27', '2024-11-06 11:55:27', NULL),
(307, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10028516AA', 'SPECIAL WASHER FOR FRONT AXLE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'special-washer-for-front-axle', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 11:55:53', '2024-11-06 11:55:53', NULL),
(308, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081225AA', 'SPACER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spacer-5', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:02:11', '2024-11-06 13:02:11', NULL),
(309, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081312AA', 'LEVER KIT 66722', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'lever-kit-66722', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:02:37', '2024-11-06 13:02:37', NULL),
(310, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703401140A', 'Thrust Bearing (TOP-2) Lead free', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'thrust-bearing-top-2-lead-free', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:03:01', '2024-11-06 13:03:01', NULL),
(311, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081475AA', 'SEAL RING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'seal-ring-5', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:03:23', '2024-11-06 13:03:23', NULL),
(312, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081552AA', 'BUSHING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bushing', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:03:45', '2024-11-06 13:03:45', NULL),
(313, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, 'S1130602963FG', 'SPINDLE CHUK NUT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spindle-chuk-nut', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:04:05', '2024-11-06 13:04:05', NULL),
(314, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '04020100080FG', 'INTERNAL CIRCLIP B-80', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'internal-circlip-b-80', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:04:27', '2024-11-06 13:04:27', NULL),
(315, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081255AA', 'SYNCHRONIZER KIT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'synchronizer-kit-2', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:04:50', '2024-11-06 13:04:50', NULL),
(316, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '80343068B', 'FAN ASSY. Y420 (ALMN)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fan-assy-y420-almn', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:05:14', '2024-11-06 13:05:14', NULL),
(317, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10080432AA', 'DRIVEN PLATE ASSY PTO', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'driven-plate-assy-pto', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:05:39', '2024-11-06 13:05:39', NULL),
(318, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10039758AA', 'Clutch Disc (Transmission side) L-03031', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'clutch-disc-transmission-side-l-03031', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:06:07', '2024-11-18 10:10:38', NULL),
(319, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10028761AA', 'CLUTCH DISC ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'clutch-disc', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:06:44', '2024-11-06 13:06:44', NULL),
(320, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10082001AA', 'PRESSURE PLATE FOR PTO CLUTCH', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pressure-plate-for-pto-clutch', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:07:07', '2024-11-06 13:07:07', NULL),
(321, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10066928AB', 'LAY SHAFT Z=33 (OPTIONAL HELIX)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'lay-shaft-z33-optional-helix', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:07:35', '2024-11-06 13:07:35', NULL),
(322, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20005045AB', 'NUT FOR WHEEL-FLAT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'nut-for-wheel-flat', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:08:00', '2024-11-06 13:08:00', NULL),
(323, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081502AA', 'SEAL RING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'seal-ring-6', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:08:31', '2024-11-06 13:08:31', NULL),
(324, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10087427AA', 'MITA BUSH (900354_', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'mita-bush-900354_', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:08:54', '2024-11-06 13:08:54', NULL),
(325, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '200415030A', 'ENGINE GASKET KIT 4105FLT_Overhaul', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'engine-gasket-kit-4105flt_overhaul', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:09:22', '2024-11-06 13:09:22', NULL),
(326, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '30014771AA', 'CCC Clutch thrust brg', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'ccc-clutch-thrust-brg', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:09:54', '2024-11-06 13:09:54', NULL),
(327, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081136AA', 'DISC PUSHER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'disc-pusher', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:14:53', '2024-11-06 13:14:53', NULL),
(328, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10008829AE', 'DOG CLUTCH GEAR ASSY ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'dog-clutch-gear-assy', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:15:19', '2024-11-06 13:15:19', NULL),
(329, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081576AA', 'BEARING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-19', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:15:50', '2024-11-06 13:15:50', NULL),
(330, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10082002AA', 'PRESSURE PLATE FOR MAIN CLUTCH', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pressure-plate-for-main-clutch', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:16:24', '2024-11-06 13:16:24', NULL),
(331, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081533AA', 'BEVEL GEAR SET Z=15/32', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bevel-gear-set-z1532', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:16:53', '2024-11-06 13:16:53', NULL),
(332, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10080956AC', 'RADIATOR ASSY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'radiator-assy', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:17:25', '2024-11-06 13:17:25', NULL),
(333, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '700402010D', 'GASKET OIL PAN (CAF) 4CYL', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gasket-oil-pan-caf-4cyl', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:17:48', '2024-11-06 13:17:48', NULL),
(334, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '80004025AA', 'BEARING 30307 BV ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-30307-bv', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:18:11', '2024-11-06 13:18:11', NULL),
(335, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, 'S1130602962FG', 'PLOUGH SPINDLE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'plough-spindle', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:18:38', '2024-11-06 13:18:38', NULL),
(336, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '800407066C', 'Lub oil filter ASSY. 4CYL (With new ring)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'lub-oil-filter-assy-4cyl-with-new-ring', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:19:01', '2024-11-06 13:19:01', NULL),
(337, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10039808AA', 'LEVER #440946', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'lever-440946', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:19:32', '2024-11-06 13:19:32', NULL),
(338, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10025760AD', 'FIXED GEAR 1ST (Z=32)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fixed-gear-1st-z32', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:20:01', '2024-11-06 13:20:01', NULL),
(339, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10025783AA', 'FIXED GEAR 2ND (Z=39)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fixed-gear-2nd-z39', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:20:34', '2024-11-06 13:20:34', NULL),
(340, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10082678BC', 'HYDRAULIC HOSE (RIGID PIPE TO RH STG CYL)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'hydraulic-hose-rigid-pipe-to-rh-stg-cyl', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:20:59', '2024-11-06 13:20:59', NULL),
(341, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20005491AA', 'HEX NUT M6-8 SA4GS', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'hex-nut-m6-8-sa4gs', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:21:32', '2024-11-06 13:21:32', NULL),
(342, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10026957AA', 'CAP RADIATOR 0.5-PSI', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'cap-radiator-05-psi', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:22:00', '2024-11-06 13:22:00', NULL),
(343, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703401144A', 'BEARING LINER Ø76 (Rear - TOP) Lead free', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-liner-o76-rear-top-lead-free', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:22:27', '2024-11-06 13:22:27', NULL),
(344, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081529AA', 'SEAL KIT ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'seal-kit', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:23:58', '2024-11-06 13:23:58', NULL),
(345, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10070447AC', 'GASKET FOR EXHAUST ELBOW', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gasket-for-exhaust-elbow', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:32:44', '2024-11-06 13:32:44', NULL),
(346, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, 'S113060294FG', 'SPLIT PIN ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'split-pin', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:33:10', '2024-11-06 13:33:10', NULL);
INSERT INTO `items` (`id`, `account_id`, `user_id`, `category_id`, `category_type`, `brand_id`, `vendor_id`, `alternate_vendor_id`, `country_id`, `code`, `title`, `description`, `quantity`, `price`, `image`, `item_condition`, `color`, `horse_power`, `is_in_active`, `default_tax_rate_id`, `expiry_at`, `minimum_stock`, `reorder_quantity`, `part_number`, `type`, `location`, `stocking_unit_measurement`, `substitution`, `notes`, `slug`, `manufacturer_id`, `manufacturer_name`, `model_year`, `model_number`, `engine_number`, `chassis_number`, `engine_type`, `engine_size`, `engine_hp_category`, `engine_number_of_cylinder`, `engine_aspiration`, `engine_bore_stroke_mm`, `engine_displacement_cc`, `engine_torgue_mm`, `engine_compresison_ratio`, `engine_rate_prm_mm`, `engine_air_cleaner`, `fuel_efficiency`, `fuel_type`, `transmission_drive`, `transmission_clutch`, `transmission_gear_box`, `transmission_details`, `speed_maximum`, `speed_minimum`, `brake_description`, `brake_type_of_actuation`, `brake_parking_brake`, `brake_type`, `power_take_off_rpm`, `power_take_off_actuation`, `power_take_off`, `electrical_battery`, `electrical_alternator`, `electrical_trailer_socket`, `electrical_starter_motor`, `steering_type`, `hydraulic_lifting_capacity`, `hydraulic_three_point_linkage`, `hydraulic_draft_control`, `hydraulic_auxiliary_circuit`, `hydraulic_number_of_spool_valve`, `neutral_safety_switch`, `pto_safety_switch`, `clutch_safety_switch`, `capacity_fuel_tank_liter`, `capacity_engine_oil`, `capacity_hydraulic_transmission`, `turning_circle_without_brake`, `turning_circle_with_brake`, `tyre_front`, `tyre_rear`, `gross_weight_kg`, `dimension_wheel_base_mm`, `dimension_total_length_mm`, `dimension_total_width_mm`, `dimension_ground_clear_mm`, `number_of_disk`, `disc_diameter`, `working_width`, `working_depth`, `frame`, `bearing_in_disc_and_furrow_roller`, `disc_adjustment`, `furrow_wheel`, `blade_type`, `scrapers`, `hitching_type`, `power_requirement`, `disc_distance`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(347, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081532AA', 'BUSHING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bushing-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:33:38', '2024-11-06 13:33:38', NULL),
(348, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10005405AA', 'MALE QUICK CONNECT COUPLER-1/2 BSP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'male-quick-connect-coupler-12-bsp', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:34:01', '2024-11-06 13:34:01', NULL),
(349, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20001263AA', 'NUT FORFRONT WHEEL 4WD', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'nut-forfront-wheel-4wd', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:34:24', '2024-11-06 13:34:24', NULL),
(350, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081573AA', 'TRUST WASHER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'trust-washer', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:34:45', '2024-11-06 13:34:45', NULL),
(351, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10024095AC', 'RUBBER BOOT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'rubber-boot', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:35:10', '2024-11-06 13:35:10', NULL),
(352, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081463AA', 'PTO CONTROL LEVER ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pto-control-lever-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:35:41', '2024-11-06 13:35:41', NULL),
(353, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '800410001A', 'STARTER MOTOR ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'starter-motor', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:36:09', '2024-11-06 13:36:09', NULL),
(354, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '04020100090FG', 'INTERNAL CIRCLIP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'internal-circlip', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:36:39', '2024-11-06 13:36:39', NULL),
(355, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10013499AA', 'Clutch disc 405793', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'clutch-disc-405793', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:37:11', '2024-11-06 13:37:11', NULL),
(356, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10001691AA', 'TEMP. SENSOR UNIT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'temp-sensor-unit', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:37:38', '2024-11-06 13:37:38', NULL),
(357, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081482AA', 'PIN D5X30', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-d5x30', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:38:03', '2024-11-06 13:38:03', NULL),
(358, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081455AA', 'SPRING', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spring-9', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:38:35', '2024-11-06 13:38:35', NULL),
(359, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081418AA', 'STUD BOLT M18X58', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'stud-bolt-m18x58', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:40:37', '2024-11-06 13:40:37', NULL),
(360, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081419AA', 'HALF SHAFT Z=14', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'half-shaft-z14', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:41:05', '2024-11-06 13:41:05', NULL),
(361, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '300162640AA', 'CONTROL FORK FWD-REV', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'control-fork-fwd-rev', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:41:39', '2024-11-06 13:41:39', NULL),
(362, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081229AA', 'GEAR Z=26', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gear-z26', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:42:09', '2024-11-06 13:42:09', NULL),
(363, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10080346AA', 'HEX BOLT M16X1.5X210', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'hex-bolt-m16x15x210', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:42:40', '2024-11-06 13:42:40', NULL),
(364, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '700414024A', 'EXHAUST ELBOW (4CYL.-TURBO)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'exhaust-elbow-4cyl-turbo', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:43:09', '2024-11-06 13:43:09', NULL),
(365, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081248AA', 'SYNCHIRO RING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'synchiro-ring', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:43:55', '2024-11-06 13:43:55', NULL),
(366, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10065714AB', 'O-RING 248X2.6', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'o-ring-248x26', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:44:27', '2024-11-06 13:44:27', NULL),
(367, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081302AA', 'DIFF. LOCKING PIN', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'diff-locking-pin', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:45:25', '2024-11-06 13:45:25', NULL),
(368, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081307AA', 'NUTT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'nutt', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:47:50', '2024-11-06 13:47:50', NULL),
(369, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703401138A', 'Thrust Bearing (TOP-1)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'thrust-bearing-top-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 13:48:21', '2024-11-06 13:48:21', NULL),
(370, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '700401036A', 'OIL INDICATOR ENG. (4CYL.)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'oil-indicator-eng-4cyl', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:44:00', '2024-11-06 14:44:00', NULL),
(371, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081380AA', 'BLOCK ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'block-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:44:23', '2024-11-06 14:44:23', NULL),
(372, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20004096AA', 'OIL SEAL 4B090065 (65X90.3X10)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'oil-seal-4b090065-65x903x10', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:44:48', '2024-11-06 14:44:48', NULL),
(373, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703405067F', 'GASKET (EXHAUST FLANGE + CYL HEAD)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gasket-exhaust-flange-cyl-head', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:45:15', '2024-11-06 14:45:15', NULL),
(374, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10013428AA', 'GASKET 148565', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gasket-148565', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:45:42', '2024-11-06 14:45:42', NULL),
(375, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081328AA', 'SEAL RING 20X30X7', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'seal-ring-20x30x7', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:46:13', '2024-11-06 14:46:13', NULL),
(376, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20004299AA', 'OIL SEAL (75X95X8)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'oil-seal-75x95x8', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:46:37', '2024-11-06 14:46:37', NULL),
(377, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10095096AA', 'FILTER ELEMENT FOR 10018299, EFHP050A10L4', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'filter-element-for-10018299-efhp050a10l4', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:47:10', '2024-11-06 14:47:10', NULL),
(378, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081447AA', 'BALL', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'ball-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:47:33', '2024-11-06 14:47:33', NULL),
(379, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081371AA', 'BOLT ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bolt', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:48:06', '2024-11-06 14:48:06', NULL),
(380, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081169AA', 'COVER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'cover-2', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:48:54', '2024-11-06 14:48:54', NULL),
(381, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081309AA', 'SNAP RING D.15', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'snap-ring-d15', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:55:22', '2024-11-06 14:55:22', NULL),
(382, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10027536AA', 'INTERNAL GEAR (FOR PLANET CARRIER)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'internal-gear-for-planet-carrier', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:55:49', '2024-11-06 14:55:49', NULL),
(383, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081295AA', 'PIN D12X30', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-d12x30', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:56:25', '2024-11-06 14:56:25', NULL),
(384, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081175AA', 'PLUG D38X10', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'plug-d38x10', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:56:54', '2024-11-06 14:56:54', NULL),
(385, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081374AA', 'LOCK PIN', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'lock-pin', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:57:24', '2024-11-06 14:57:24', NULL),
(386, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081005AA', 'SCREW M10X20 UNI 5925', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'screw-m10x20-uni-5925', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:57:53', '2024-11-06 14:57:53', NULL),
(387, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20001508AA', 'CLOGGING SENSOR', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'clogging-sensor', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:58:27', '2024-11-06 14:58:27', NULL),
(388, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081279AA', 'THRUST WASHER ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'thrust-washer-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:58:52', '2024-11-06 14:58:52', NULL),
(389, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '200415031B', 'Eng. Overhaul kit 4105 FLT (P TYPE)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'eng-overhaul-kit-4105-flt-p-type', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:59:17', '2024-11-06 14:59:17', NULL),
(390, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10080821AF', 'SHAFT FRONT PTO 4WD', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'shaft-front-pto-4wd', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 14:59:42', '2024-11-06 14:59:42', NULL),
(391, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10011528AA', 'PTO SHAFT (L-1285MM)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pto-shaft-l-1285mm', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:00:11', '2024-11-06 15:00:11', NULL),
(392, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10088052AA', 'CORPO SOLLEVATORE ITL FORMATO DA POS', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'corpo-sollevatore-itl-formato-da-pos', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:00:32', '2024-11-06 15:00:32', NULL),
(393, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '800408066A', 'F.I.P ASSY 4105TL ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fip-assy-4105tl', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:00:55', '2024-11-06 15:00:55', NULL),
(394, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '803413068B', 'FAN ASSY. Y420 (ALMN)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'fan-assy-y420-almn-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:20:29', '2024-11-06 15:20:29', NULL),
(395, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '803410036A', 'ALTERNATOR ASSY WITH PULLEY-65AMP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'alternator-assy-with-pulley-65amp', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:22:00', '2024-11-18 10:09:10', NULL),
(396, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '803402048A', 'HYD. PUMP ASSY (12cc)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'hyd-pump-assy-12cc', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:23:41', '2024-11-06 15:23:41', NULL),
(397, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703407134B', 'O RING (oil filter)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'o-ring-oil-filter', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:25:08', '2024-11-06 15:25:08', NULL),
(398, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703404135A', 'PUSH ROD ASSY. (L-303.5-Ø9.5)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'push-rod-assy-l-3035-o95', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:26:10', '2024-11-06 15:26:10', NULL),
(399, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703401141A', 'Thrust bearing (Bottom-2) lead free', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'thrust-bearing-bottom-2-lead-free', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:27:16', '2024-11-06 15:27:16', NULL),
(400, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703401139A', 'Thrust Bearing (Bottom-1) lead free', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'thrust-bearing-bottom-1-lead-free', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:28:17', '2024-11-06 15:28:17', NULL),
(401, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '703401098C', 'CYLINDER LINER (Ø105)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'cylinder-liner-o105', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:52:01', '2024-11-06 15:52:01', NULL),
(402, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '4030600006F ', 'PLAIN WASHER DIA 6.4 X DIA 18*1.5', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'plain-washer-dia-64-x-dia-1815', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:53:35', '2024-11-06 15:53:35', NULL),
(403, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '40000741AA', 'CCC Steering unit', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'ccc-steering-unit', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:54:25', '2024-11-06 15:54:25', NULL),
(404, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '300229311AF', 'SEAL 46X60X18.5', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'seal-46x60x185', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:55:27', '2024-11-06 15:55:27', NULL),
(405, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '300115388A', 'RADIATOR ASSY FOR 90HP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'radiator-assy-for-90hp', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:56:21', '2024-11-06 15:56:21', NULL),
(406, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '203403056A', 'PISTON RING SET (Ø105) FM', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'piston-ring-set-o105-fm', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:58:06', '2024-11-06 15:58:06', NULL),
(407, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20005044AB', 'NUT FOR WHEEL-FLAT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'nut-for-wheel-flat-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 15:59:36', '2024-11-06 15:59:36', NULL),
(408, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '20002446AB', 'WORKING LIGHTS', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'working-lights', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:02:41', '2024-11-06 16:02:41', NULL),
(409, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '11000604AA', 'KIT (shaft & gear) 63292', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'kit-shaft-gear-63292', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:03:39', '2024-11-06 16:03:39', NULL),
(410, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '11000579AA', 'SST CARRARO TRANSMISSION ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'sst-carraro-transmission', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:04:18', '2024-11-06 16:04:18', NULL),
(411, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10095602AA', 'PRIMARY ELEMENT OF 17271AA', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'primary-element-of-17271aa', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:05:19', '2024-11-06 16:05:19', NULL),
(412, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081483AA', 'GRUB - SCREW M12*25', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'grub-screw-m1225', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:30:35', '2024-11-06 16:30:35', NULL),
(413, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081449AA', 'BEARING SUPPORT', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-support-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:32:50', '2024-11-06 16:32:50', NULL),
(414, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081410AA', 'PLANETARY CARRIER ASSY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'planetary-carrier-assy', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:34:58', '2024-11-06 16:34:58', NULL),
(415, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081393AA', 'SENSOR', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'sensor', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:36:32', '2024-11-06 16:36:32', NULL),
(416, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081389AA', 'INNER ROD (FW - REV)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'inner-rod-fw-rev', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:37:27', '2024-11-06 16:37:27', NULL),
(417, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081370AA', 'INNER LEVER (FW - REV)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'inner-lever-fw-rev-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:40:27', '2024-11-06 16:40:27', NULL),
(418, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081337AA', 'BRAKES LEVER L.H.', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'brakes-lever-lh', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:42:42', '2024-11-06 16:42:42', NULL),
(419, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081333AA', 'BRAKES LEVER R.H', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'brakes-lever-rh', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:43:27', '2024-11-06 16:43:27', NULL),
(420, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081288AA', 'TRUST WASHER ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'trust-washer-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:45:17', '2024-11-06 16:45:17', NULL),
(421, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081278AA', 'RING NUT M45*1.5', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'ring-nut-m4515', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:46:39', '2024-11-06 16:46:39', NULL),
(422, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081265AA', 'SHAFT ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'shaft-2', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:48:02', '2024-11-06 16:48:02', NULL),
(423, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081263AA', 'SPACER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spacer-6', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:49:17', '2024-11-06 16:49:17', NULL),
(424, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081252AA', 'BUSH', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bush-4', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:50:52', '2024-11-06 16:50:52', NULL),
(425, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081237AA', 'BEARING ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bearing-20', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:52:15', '2024-11-06 16:52:15', NULL),
(426, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081236AA', 'SPACER ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spacer-7', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:55:50', '2024-11-06 16:55:50', NULL),
(427, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081226AA', 'GEAR Z=44', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gear-z44', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:56:59', '2024-11-06 16:56:59', NULL),
(428, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081181AA', 'PIN 15X15', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pin-15x15', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 16:59:23', '2024-11-06 16:59:23', NULL),
(429, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081133AA', 'SEAL KIT COTROL VALVE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'seal-kit-cotrol-valve', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 17:02:53', '2024-11-06 17:02:53', NULL),
(430, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10081002AA', 'PISTON', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'piston', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 17:04:24', '2024-11-06 17:04:24', NULL),
(431, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10080820AC', 'SLEEVE FOR FRONT PTO', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'sleeve-for-front-pto', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 17:05:59', '2024-11-06 17:05:59', NULL),
(432, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10070444AC', 'DRY AIR CLEANER ASSY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'dry-air-cleaner-assy', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 17:08:00', '2024-11-06 17:08:00', NULL);
INSERT INTO `items` (`id`, `account_id`, `user_id`, `category_id`, `category_type`, `brand_id`, `vendor_id`, `alternate_vendor_id`, `country_id`, `code`, `title`, `description`, `quantity`, `price`, `image`, `item_condition`, `color`, `horse_power`, `is_in_active`, `default_tax_rate_id`, `expiry_at`, `minimum_stock`, `reorder_quantity`, `part_number`, `type`, `location`, `stocking_unit_measurement`, `substitution`, `notes`, `slug`, `manufacturer_id`, `manufacturer_name`, `model_year`, `model_number`, `engine_number`, `chassis_number`, `engine_type`, `engine_size`, `engine_hp_category`, `engine_number_of_cylinder`, `engine_aspiration`, `engine_bore_stroke_mm`, `engine_displacement_cc`, `engine_torgue_mm`, `engine_compresison_ratio`, `engine_rate_prm_mm`, `engine_air_cleaner`, `fuel_efficiency`, `fuel_type`, `transmission_drive`, `transmission_clutch`, `transmission_gear_box`, `transmission_details`, `speed_maximum`, `speed_minimum`, `brake_description`, `brake_type_of_actuation`, `brake_parking_brake`, `brake_type`, `power_take_off_rpm`, `power_take_off_actuation`, `power_take_off`, `electrical_battery`, `electrical_alternator`, `electrical_trailer_socket`, `electrical_starter_motor`, `steering_type`, `hydraulic_lifting_capacity`, `hydraulic_three_point_linkage`, `hydraulic_draft_control`, `hydraulic_auxiliary_circuit`, `hydraulic_number_of_spool_valve`, `neutral_safety_switch`, `pto_safety_switch`, `clutch_safety_switch`, `capacity_fuel_tank_liter`, `capacity_engine_oil`, `capacity_hydraulic_transmission`, `turning_circle_without_brake`, `turning_circle_with_brake`, `tyre_front`, `tyre_rear`, `gross_weight_kg`, `dimension_wheel_base_mm`, `dimension_total_length_mm`, `dimension_total_width_mm`, `dimension_ground_clear_mm`, `number_of_disk`, `disc_diameter`, `working_width`, `working_depth`, `frame`, `bearing_in_disc_and_furrow_roller`, `disc_adjustment`, `furrow_wheel`, `blade_type`, `scrapers`, `hitching_type`, `power_requirement`, `disc_distance`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(433, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10065053AF', 'PTO SHAFT ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'pto-shaft-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 17:09:38', '2024-11-06 17:09:38', NULL),
(434, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10028555AA', 'FILTER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'filter', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 17:10:41', '2024-11-06 17:10:41', NULL),
(435, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10027562AD', 'Thrust Washer', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'thrust-washer-2', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 17:12:08', '2024-11-06 17:12:08', NULL),
(436, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10027555AE', 'BUSH (FRONT AXLE 4WD)', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'bush-front-axle-4wd', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 17:13:24', '2024-11-06 17:13:24', NULL),
(437, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10022575AA', 'DOUBLE CLUTCH FOR 90HP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'double-clutch-for-90hp', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 17:15:07', '2024-11-06 17:15:07', NULL),
(438, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10018473AB', 'DOUBLE CLUTCH ASSY 120HP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'double-clutch-assy-120hp', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 17:15:41', '2024-11-06 17:15:41', NULL),
(439, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10017337AF', 'PROPELLER SHAFT ASSY', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'propeller-shaft-assy', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 17:16:15', '2024-11-06 17:16:15', NULL),
(440, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10013654AA', 'GEAR 429726', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'gear-429726', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 17:17:19', '2024-11-06 17:17:19', NULL),
(441, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10013373AA', 'NEEDLE CAGE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'needle-cage', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 17:18:09', '2024-11-06 17:18:09', NULL),
(442, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '100115338A', 'INPUT SHAFT ', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'input-shaft-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 17:20:37', '2024-11-06 17:20:37', NULL),
(443, NULL, NULL, 0, 'spareparts', NULL, NULL, NULL, NULL, '10011531AA', 'SPACER', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 2, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'spacer-8', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-06 17:22:04', '2024-11-06 17:22:04', NULL),
(444, NULL, NULL, 0, 'tractors', NULL, NULL, NULL, NULL, 'WT50RX-2WD', 'TRACTOR 50HP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'tractor-50-hp', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-09 09:12:56', '2024-11-09 09:54:57', NULL),
(445, NULL, NULL, 0, 'tractors', NULL, NULL, NULL, NULL, 'WT75RX-2WD', 'TRACTOR 75HP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'tractor-75hp', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-09 09:14:09', '2024-11-09 09:54:06', NULL),
(446, NULL, NULL, 0, 'tractors', NULL, NULL, NULL, NULL, 'WT90RX-4WD', 'TRACTOR 90HP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', '90hp', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-09 09:15:14', '2024-11-09 09:52:27', NULL),
(447, NULL, NULL, 0, 'tractors', NULL, NULL, NULL, NULL, 'WT110-4WD', 'TRACTOR 110HP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'tractor-110hp', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-09 09:16:10', '2024-11-09 09:53:03', NULL),
(448, NULL, NULL, 0, 'tractors', NULL, NULL, NULL, NULL, 'WT125-4WD', 'TRACTOR 125HP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'tractor-125', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-09 09:16:53', '2024-11-09 09:54:26', NULL),
(449, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, '1LY-325', 'DISC PLOUGH - 325', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'disk-plough', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-09 09:43:00', '2024-11-18 10:00:58', NULL),
(450, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, '1LY-425', 'DISC PLOUGH - 425', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'disk-plough-1', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-09 09:43:35', '2024-11-18 10:01:17', NULL),
(451, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, '1LYQ-320', 'DISC PLOUGH-50HP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'disk-plough-50hp', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-09 09:44:39', '2024-11-18 09:59:50', NULL),
(452, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, '1BOX-1.5', 'DISC HARROW - 50HP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'disk-harrow-50hp', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-09 09:45:49', '2024-11-21 10:04:32', NULL),
(453, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, '1LYZ-425', 'HEAVY DISC PLOUGH-110HP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'heavey-disk-plough-110hp', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-09 09:46:53', '2024-11-18 10:03:02', NULL),
(454, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, '1LYZ-525', 'HEAVY DISC PLOUGH 125HP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'heavey-disk-plough', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-09 09:48:26', '2024-11-18 10:10:19', NULL),
(455, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, '1BZX-3.0', 'DISC HARROW - 1BZX 3.0', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'disk-harrow', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-09 10:06:23', '2024-11-18 10:04:41', NULL),
(456, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, '460*4MM', 'DISC HARROW FOR 1BQX-1.5', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'harrow-disk-for-1bqx-15', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-09 10:09:05', '2024-11-21 10:02:34', NULL),
(457, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, '660*6MM', 'PLOUGH DISC FOR IL YZ-325/425/525 IL Y-325/425', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'plough-disk-for-il-yz-325425525il-y-325425', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-09 10:11:38', '2024-11-18 09:57:41', NULL),
(458, NULL, NULL, 0, 'tractors', NULL, NULL, NULL, NULL, 'GT20-4WD', 'TRACTOR 20HP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'tractor-20hp', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-11 11:46:17', '2024-11-11 11:46:17', NULL),
(459, NULL, NULL, 0, 'tractors', NULL, NULL, NULL, NULL, 'GT26-4WD', 'TRACTOR 26HP', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'tractor-26hp', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-11 11:46:55', '2024-11-11 11:46:55', NULL),
(460, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, 'THR-PARCHA', 'THRESHER PARCHA', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'thresher-parcha', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-18 14:26:03', '2024-11-18 14:27:00', NULL),
(461, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, 'THR-TOKVI', 'THRESHER TOKVI', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'thresher-tokvi', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-18 14:26:14', '2024-11-18 14:27:32', NULL),
(462, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, 'THR-ENG-MAUNTED', 'THRESHER ENGINE MAUNTED', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'thresher-engine-maunted', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-18 14:26:31', '2024-11-18 14:27:57', NULL),
(463, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, 'BOOM-SPR-3M', 'BOOM SPRAYER 3M', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'boom-sprayer-3m', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-18 14:29:09', '2024-11-18 14:29:09', NULL),
(464, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, 'BOOM-SPR-6M', 'BOOM SPRAYER 6M', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'boom-sprayer-6m', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-18 14:29:25', '2024-11-18 14:29:25', NULL),
(465, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, 'BOOM-SPR-9M', 'BOOM SPRAYER 9M', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'boom-sprayer-9m', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-18 14:29:35', '2024-11-18 14:29:35', NULL),
(466, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, 'ROW-PLANT-6FEED', 'ROW PLANTER 6 FEED', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'row-planter-6-feed', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-18 14:30:02', '2024-11-18 14:30:02', NULL),
(467, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, 'ROW-PLANT-8FEED', 'ROW PLANTER 8 FEED', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'row-planter-8-feed', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-18 14:30:17', '2024-11-18 14:30:17', NULL),
(468, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, 'ROW-PLANT-10FEED', 'ROW PLANTER 10 FEED', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'row-planter-10-feed', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-18 14:30:24', '2024-11-18 14:30:24', NULL),
(469, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, 'TRAILER-3-TON', 'TRAILER 3 TONE SINGLE AXLE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'trailer-3-tone', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-18 14:31:09', '2024-11-18 14:31:32', NULL),
(470, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, 'TRAILER-6-TON', 'TRAILER 6 TONE DOUBLE AXLE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'trailer-6-tone-double-axle', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-18 14:32:11', '2024-11-18 14:32:11', NULL),
(471, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, 'CULTIVATOR-9-BLADE', 'CULTUVATOR 9 BLADE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'cultuvator-9-blade', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-18 14:33:25', '2024-11-18 14:33:25', NULL),
(472, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, 'CULTIVATOR-13-BLADE', 'CULTUVATOR 13 BLADE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'cultuvator-13-blade', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-18 14:33:34', '2024-11-18 14:33:34', NULL),
(473, NULL, NULL, 0, 'implements', NULL, NULL, NULL, NULL, 'CULTIVATOR-16-BLADE', 'CULTUVATOR 16 BLADE', '', 0, 0.00, NULL, NULL, NULL, NULL, NULL, 1, NULL, 0, 0, '', 'Stock item', '', 'Each', NULL, '', 'cultuvator-16-blade', NULL, '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '2024-11-18 14:33:46', '2024-11-18 14:33:46', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `meta_info`
--

CREATE TABLE `meta_info` (
  `id` int(11) UNSIGNED NOT NULL,
  `resource_id` int(11) UNSIGNED NOT NULL,
  `class` varchar(255) NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(16, 4, 'App\\Modules\\Departments\\Entities\\Department', 'active', 'false', '2024-09-27 13:41:27', '2024-09-27 13:41:53');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `sales_rep_id` int(10) DEFAULT NULL,
  `order_at` date DEFAULT NULL,
  `order_code` varchar(100) DEFAULT NULL,
  `order_number` varchar(100) DEFAULT NULL,
  `order_status` varchar(255) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `client_po` varchar(100) DEFAULT NULL,
  `terms` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(10) NOT NULL,
  `item_id` int(10) DEFAULT NULL,
  `quantity` int(10) DEFAULT NULL,
  `unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `tax_rate_id` int(10) DEFAULT NULL,
  `unit_measurement` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(11) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `excerpt` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `category` varchar(20) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `content`, `excerpt`, `slug`, `category`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Ethio telecom (cwr-ambo) invites all interested eligible bidders by this national competitive bid (ncb) for the procurement of 4wd extended pick up and standard double pick up rental service', '<p class=\"MsoNormal\" align=\"right\">Floating date: As of Sep 05, 2024</p>\r\n<p class=\"MsoNormal\" align=\"right\">Closing date Sep 20, 2024, 12:00 AM, 12: 00 A.M (6:00 local time)</p>\r\n<p class=\"MsoNormal\" align=\"right\">Opening date: Sep 20, 2024, 2:00 P.M, 2: 00P.M (8:00 local time)</p>\r\n<p class=\"MsoNormal\"><strong>Ethio Telecom</strong> (CWR-Ambo) invites all interested eligible Bidders by this National Competitive Bid (NCB) for the procurement of 4WD Extended Pick up and standard Double pick up Rental Service with (RFQ NO 4269734)</p>\r\n<p class=\"MsoNormal\">Interested eligible bidders may obtain further information from Ethio telecom website and inspect the bidding document upon payment of a non-refundable fee of Birr 200.00 birr (Two hundred birr only) in person from Ambo CWR Regional Office, 3rd floor, room No. 306 during Office hours (Monday to Friday).</p>\r\n<p class=\"MsoNormal\">Sealed bids marked as: “of 4WD Extended Pick up and Standard Double pick up Rental Service with (RFQ NO 4269734) and be addressed to: Ethio Telecom CWR Regional Office, Ambo Sourcing and Supply Section 3rd floor Room No.306.</p>\r\n<p class=\"MsoNormal\">* Bid proposal will be closed on Sep 20, 2024, 12:00 AM, 12:00A.M (6:00 local time)</p>\r\n<p class=\"MsoNormal\">* Bids presented by any bidder after the closing date shall not be accepted. Bids received in time and fulfilling the other formalities shall be opened in the presence of interested bidders or their legal representatives on Sep 20, 2024,2:00 P.M, 2:00P.M (8:00 local time) at Ambo, CWR Regional Office 4th floor room number 405.</p>\r\n<p class=\"MsoNormal\">Ethio telecom reserves the right to reject any time all or parts of this bid.</p>\r\n<p class=\"MsoNormal\">1. Bidders are seriously advised to read and comply with the instructions provided in this bidding document.</p>\r\n<p class=\"MsoNormal\">2. Partial bid is not allowed among the projects.</p>\r\n<p class=\"MsoNormal\">3. Types of Cars</p>\r\n<p class=\"MsoNormal\">* 4WD Extended pic up</p>\r\n<p class=\"MsoNormal\">* 4WD Standard Double pick up</p>\r\n<p class=\"MsoNormal\">Eligibility requirements</p>\r\n<p class=\"MsoNormal\">Interested all local bidders are expected to fulfill the Eligibility Requirements stated here below.</p>\r\n<p class=\"MsoNormal\">1. Bid security as required (50,000ETB)</p>\r\n<p class=\"MsoNormal\">2. Bidders should have/present a valid and renewed trade license for the year</p>\r\n<p class=\"MsoNormal\">3. Bidders should produce tax clearance certificate;</p>\r\n<p class=\"MsoNormal\">4. VAT registration Certificate</p>\r\n<p class=\"MsoNormal\">5. Presentation of Commercial and technical offers</p>\r\n<p class=\"MsoNormal\">6. Letter of Authorization to sign the bid offers</p>\r\n<p class=\"MsoNormal\">a) Anti-bribery pledge form</p>\r\n<p class=\"MsoNormal\">b) Compliance statement</p>\r\n<p class=\"MsoNormal\">7. All bids must be accompanied by a bid security which stated in the bidder’s guide/bidding document</p>\r\n<p class=\"MsoNormal\">7.1 The bid bond shall be furnished in one of the following forms only: -</p>\r\n<p class=\"MsoNormal\">CPO Amount: 50,000 ETB</p>\r\n<p class=\"MsoNormal\">a. CPO issued by a recognized domestic bank or</p>\r\n<p class=\"MsoNormal\">b. Unconditional Bank Guarantee issued by reputable domestic bank</p>\r\n<p class=\"MsoNormal\">7.2 The Bank that issues the bond as per 2.1 (b) here above shall unequivocally guarantee to pay the purchaser immediately upon the first written demand of payment. The Purchaser’s written demand of payment shall not be subject to any condition whatsoever.</p>\r\n<p class=\"MsoNormal\">The bond-issuing bank shall clearly incorporate the content stated under Clause 2.2</p>', 'Floating date: As of Sep 05, 2024\nClosing date Sep 20, 2024, 12:00 AM, 12: 00 A.M (6:00 local time)...', 'first-page', 'News', '2024-09-25 06:36:15', '2024-10-05 10:01:33', NULL),
(5, 'Dashen bank invites eligible bidder for the procurement of supply, installation, testing and commissioning of 125 kva ups', '<p class=\"MsoNormal\" align=\"center\">CALL FOR NATIONAL TENDER</p>\r\n<p class=\"MsoNormal\" align=\"center\">Open Tender NO.DBOTO0824/25</p>\r\n<p class=\"MsoNormal\">1. Dashen Bank invites all eligible and interested bidders for procurement of the under listed items.</p>\r\n<table class=\"MsoNormalTable\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">\r\n<tbody>\r\n<tr>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">S.N</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">Description</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">UM</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">Qty</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">Bid Bond Amount in ETB</p>\r\n</td>\r\n</tr>\r\n<tr>\r\n<td valign=\"top\"> </td>\r\n<td colspan=\"4\" valign=\"top\">\r\n<p class=\"MsoNormal\">LOT-V</p>\r\n</td>\r\n</tr>\r\n<tr>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">1</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">Supply, Installation, Testing and Commissioning of 125 KVA UPS</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">SET</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">1</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">400,000.00</p>\r\n</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n<p class=\"MsoNormal\">2. Interested and eligible bidders are invited to purchase and download of the bidding document via https://bids. extratenders.net/bids-shop/dashen-bank-sc/ and via https:// dashen.afrotender.com/ or afrotender.com to access the bidding document by having paid Non-refundable fee ETB 500.00 (Birr Five Hundred only) for each LOT starting from September 23, 2024.</p>\r\n<p class=\"MsoNormal\">3. Copy of renewed Trade License, VAT Registration Certificate and TIN Certificate are required while submitting the bid document.</p>\r\n<p class=\"MsoNormal\">4. Bidders shall be presented as a bid security in the form of unconditional &amp; irrevocable Bank Guarantee or cashier\'s payment order (CPO) or) at least valid for 120 days upon submission of offer. At the same time, the bid validity shall be 90 days.</p>\r\n<p class=\"MsoNormal\">5. Bidders must submit the TECHNICAL and the FINANCIAL OFFER in separate envelopes in duplicate copies labeled as original and copy accompanied by a bid security in an acceptable form as stated in the bidding document.</p>\r\n<p class=\"MsoNormal\">6. The sealed bid document shall be placed in the box prepared for this purpose on October 7, 2024, up to 5:00 PM and at the place mentioned under No. 7 below.</p>\r\n<p class=\"MsoNormal\">7. Bid opening shall be conducted in the presence of the bidder\'s or their legal representative at Dashen Bank Head quarter building, 7th floor, Supply Chain Management Department, meeting hall on October 08, 2024 @ 2:00 PM afternoon.</p>\r\n<p class=\"MsoNormal\">8. Failure to comply with any of the conditions stated above from No. 2 to 6 shall result in automatic rejection.</p>\r\n<p class=\"MsoNormal\">9. The Bank reserves the right to accept or reject the bid either partially or fully.</p>\r\n<p class=\"MsoNormal\">10. For any information you may contact with</p>\r\n<p class=\"MsoNormal\" align=\"center\">Tel no. 011 5-18-03-56 extension 3156/0041/4171 or 4107</p>\r\n<p class=\"MsoNormal\" align=\"center\">E-mail:-masho.negash@dashenbanksc.com or</p>\r\n<p class=\"MsoNormal\" align=\"center\">meseret.lemma@dashenbanksc.com</p>\r\n<p class=\"MsoNormal\" align=\"center\">Dashen Bank S.C</p>\r\n<p class=\"MsoNormal\" align=\"center\">Supply Chain Management Department, 7th Floor</p>\r\n<p class=\"MsoNormal\" align=\"center\">Sudan Street, In front of National Bank Ethiopia</p>\r\n<p class=\"MsoNormal\" align=\"center\">P.O.BOX; 12752</p>\r\n<p class=\"MsoNormal\" align=\"center\">Addis Ababa, Ethiopia</p>\r\n<p class=\"MsoNormal\" align=\"center\">Dashen Bank Always One Step ahead!</p>', 'CALL FOR NATIONAL TENDER\nOpen Tender NO.DBOTO0824/25\n1. Dashen Bank invites all eligible and inter...', 'dashen-bank-invites-eligible-bidder-for-the-procurement-of-supply-installation-testing-and-commissioning-of-125-kva-ups', 'News', '2024-09-25 17:52:21', '2024-10-05 10:01:04', '2024-10-05 10:01:04');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` int(10) UNSIGNED NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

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

CREATE TABLE `payment_status` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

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

CREATE TABLE `payment_terms` (
  `id` int(10) UNSIGNED NOT NULL,
  `numdays` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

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
-- Table structure for table `predefined_feedback`
--

CREATE TABLE `predefined_feedback` (
  `id` int(11) NOT NULL,
  `hash_id` varchar(255) DEFAULT NULL,
  `event` enum('postsales','aftersales') NOT NULL,
  `category` enum('positive','neutral','negative','other') NOT NULL,
  `feedback_text` varchar(255) NOT NULL,
  `active` tinyint(1) DEFAULT 1,
  `position` int(11) NOT NULL DEFAULT 99,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `predefined_feedback`
--

INSERT INTO `predefined_feedback` (`id`, `hash_id`, `event`, `category`, `feedback_text`, `active`, `position`, `created_at`, `updated_at`, `deleted_at`) VALUES
(12, NULL, 'postsales', 'positive', 'I don\'t have money to buy.', 1, 99, '2024-11-12 07:46:12', '2024-11-13 05:07:21', NULL),
(13, NULL, 'postsales', 'neutral', 'I don\'t have any idea.', 1, 99, '2024-11-12 07:47:31', '2024-11-12 07:47:31', NULL),
(14, NULL, 'postsales', 'neutral', 'Phone not working.', 1, 99, '2024-11-12 07:47:47', '2024-11-13 05:06:21', NULL),
(15, NULL, 'postsales', 'negative', 'Wrong number.', 1, 99, '2024-11-12 07:48:06', '2024-11-13 05:08:42', NULL),
(16, NULL, 'postsales', 'positive', 'I have interest and need credit facility.', 1, 99, '2024-11-12 07:48:31', '2024-11-12 07:48:31', NULL),
(17, NULL, 'postsales', 'negative', 'I\'m not interested.', 1, 99, '2024-11-12 07:48:49', '2024-11-12 07:48:49', NULL),
(18, NULL, 'postsales', 'negative', 'I\'ll let you know.', 1, 99, '2024-11-12 07:49:07', '2024-11-12 07:49:07', NULL),
(19, NULL, 'postsales', 'positive', 'I\'m very interested. Can you tell me more about its features and pricing.', 1, 99, '2024-11-12 07:49:49', '2024-11-13 05:07:10', NULL),
(20, NULL, 'postsales', 'positive', 'I’d like to see how the tractor performs in real farming conditions.', 1, 99, '2024-11-12 07:50:06', '2024-11-12 07:50:06', NULL),
(21, NULL, 'postsales', 'positive', 'I\'m ready to purchase. What are the next steps?', 1, 99, '2024-11-12 07:50:21', '2024-11-12 07:50:21', NULL),
(22, NULL, 'postsales', 'positive', 'I need loan facility.', 1, 99, '2024-11-12 07:53:26', '2024-11-12 07:53:38', NULL),
(23, NULL, 'postsales', 'neutral', 'Personal reason.', 1, 99, '2024-11-13 04:15:27', '2024-11-20 01:27:28', NULL),
(24, NULL, 'postsales', 'neutral', 'Language problem.', 1, 99, '2024-11-13 04:18:43', '2024-11-13 05:07:51', NULL),
(25, NULL, 'postsales', 'neutral', 'Let me think.', 1, 99, '2024-11-13 04:19:22', '2024-11-13 05:07:34', NULL),
(26, NULL, 'postsales', 'negative', 'Changed my mind.', 1, 99, '2024-11-13 04:20:23', '2024-11-13 05:00:24', NULL),
(27, NULL, 'postsales', 'neutral', 'Buying in group /Waiting for friends to collect money.', 1, 99, '2024-11-13 04:23:13', '2024-11-13 05:06:51', NULL),
(28, NULL, 'postsales', 'positive', 'Let\'s talk about post-harvest sales.', 1, 99, '2024-11-13 04:49:59', '2024-11-13 04:49:59', NULL),
(29, NULL, 'postsales', 'positive', 'The bank processing.', 1, 99, '2024-11-13 04:52:06', '2024-11-13 04:52:06', NULL),
(30, NULL, 'postsales', 'positive', 'License processing.', 1, 99, '2024-11-13 04:52:45', '2024-11-13 05:08:10', NULL),
(31, NULL, 'postsales', 'positive', 'The file was transmitted from the branch to the head office.', 1, 99, '2024-11-13 04:53:44', '2024-11-13 04:53:44', NULL),
(32, NULL, 'postsales', 'positive', 'Branch qualified.', 1, 99, '2024-11-13 04:54:01', '2024-11-13 04:54:01', NULL),
(33, NULL, 'postsales', 'positive', 'Site visit by the bank.', 1, 99, '2024-11-13 04:54:20', '2024-11-13 04:54:20', NULL),
(34, NULL, 'postsales', 'neutral', 'Bank site visit again due to price gap.', 1, 99, '2024-11-13 04:55:05', '2024-11-13 05:06:33', NULL),
(35, NULL, 'postsales', 'negative', 'Bank don\'t have budget.', 1, 99, '2024-11-13 04:55:36', '2024-11-13 04:55:36', NULL),
(36, NULL, 'postsales', 'positive', 'Bank guarantee preparation.', 1, 99, '2024-11-13 04:56:47', '2024-11-13 04:56:47', NULL),
(37, NULL, 'postsales', 'positive', 'Bank visit for tractor.', 1, 99, '2024-11-13 04:57:16', '2024-11-13 04:57:16', NULL),
(38, NULL, 'postsales', 'positive', 'Proforma/Quote issued for business plan.', 1, 99, '2024-11-13 04:57:59', '2024-11-13 04:57:59', NULL),
(39, NULL, 'postsales', 'positive', 'Proforma/Quote issued for bank approval.', 1, 99, '2024-11-13 04:58:31', '2024-11-13 04:58:31', NULL),
(40, NULL, 'postsales', 'positive', 'Plate license (ሊብሬ) process.', 1, 99, '2024-11-13 05:00:04', '2024-11-13 05:00:04', NULL),
(41, NULL, 'postsales', 'positive', 'Bank release the money.', 1, 99, '2024-11-13 05:01:27', '2024-11-13 05:01:27', NULL),
(42, NULL, 'postsales', 'positive', 'Going to bank for cash deposit.', 1, 99, '2024-11-13 05:01:57', '2024-11-13 05:01:57', NULL),
(43, NULL, 'postsales', 'positive', 'Chassis number selection.', 1, 99, '2024-11-13 05:03:21', '2024-11-13 05:03:21', NULL),
(44, NULL, 'postsales', 'positive', 'Agreement preparation.', 1, 99, '2024-11-13 05:04:02', '2024-11-13 05:04:02', NULL),
(45, NULL, 'postsales', 'positive', 'Invoice preparation.', 1, 99, '2024-11-13 05:04:44', '2024-11-13 05:04:44', NULL),
(46, NULL, 'postsales', 'positive', 'Gate pass preparation.', 1, 99, '2024-11-13 05:05:07', '2024-11-13 05:05:07', NULL),
(47, NULL, 'postsales', 'positive', 'Already bought.', 1, 99, '2024-11-13 05:05:25', '2024-11-13 05:05:25', NULL),
(48, NULL, 'postsales', 'positive', 'I need more time until fulfill the amount.', 0, 99, '2024-11-15 06:27:42', '2024-11-15 06:27:42', NULL),
(49, NULL, 'postsales', 'positive', 'I have interest.', 1, 99, '2024-11-15 06:34:08', '2024-11-15 06:34:08', NULL),
(50, NULL, 'postsales', 'positive', 'Undefined feedback.', 1, 99, '2024-11-15 06:37:33', '2024-11-15 06:37:33', NULL),
(51, NULL, 'postsales', 'neutral', 'Phone not answering.', 1, 99, '2024-11-20 01:22:05', '2024-11-20 01:23:51', NULL),
(52, NULL, 'postsales', 'positive', 'I need a discount.', 1, 99, '2024-11-20 01:25:36', '2024-11-20 01:25:36', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` int(11) NOT NULL,
  `accountid` int(10) DEFAULT NULL,
  `userid` int(10) DEFAULT NULL,
  `clientid` int(10) DEFAULT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `qpm_items`
--

CREATE TABLE `qpm_items` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `target_value` decimal(10,2) DEFAULT NULL,
  `measurement_unit` varchar(50) DEFAULT NULL,
  `measurement_frequency` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `slug` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `qpm_items`
--

INSERT INTO `qpm_items` (`id`, `title`, `description`, `target_value`, `measurement_unit`, `measurement_frequency`, `is_active`, `slug`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', 30.00, '%', 'Monthly', 1, 'defect-rate', '2024-09-27 16:40:16', '2024-09-29 13:58:18', NULL),
(2, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', 20.00, '%', 'Monthly', 1, 'ችግር-ፈቺ-ቅድሚያ-የሚሰጠው-መሆኑ', '2024-09-28 16:40:23', '2024-09-29 13:58:31', NULL),
(3, 'የተንጠራራ መሆኑ', 'የተንጠራራ መሆኑ ', 10.00, '%', 'Monthly', 1, 'የተንጠራራ-መሆኑ', '2024-09-28 16:40:26', '2024-09-29 13:58:58', NULL),
(4, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', 20.00, '%', 'Monthly', 1, 'ደንበኛ-ተኮር-መሆኑ-የሌሎች-ደንበኞች-ፍላጎት-ያካተተ-መሆኑ', '2024-09-29 13:59:28', '2024-09-29 13:59:28', NULL),
(5, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', 20.00, '%', 'Monthly', 1, 'በክፍሉ-የጋራ-አረዳድ-የተፈጠረበት-መሆኑ', '2024-09-29 14:00:00', '2024-09-29 14:00:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `qpm_measurements`
--

CREATE TABLE `qpm_measurements` (
  `id` int(11) NOT NULL,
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
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `qpm_measurements`
--

INSERT INTO `qpm_measurements` (`id`, `title`, `measurement_date`, `target_value`, `actual_value`, `measurement_unit`, `qpm_metric_id`, `qpm_item_id`, `department_id`, `user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', 30.00, 27.00, '%', 3, 1, 4, 1, '2024-10-13 10:07:20', '2024-10-13 10:07:20', NULL),
(2, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', 20.00, 18.70, '%', 3, 2, 4, 1, '2024-10-13 10:07:20', '2024-10-13 10:07:20', NULL),
(3, 'የተንጠራራ መሆኑ', '2024-10-13', 10.00, 7.80, '%', 3, 3, 4, 1, '2024-10-13 10:07:20', '2024-10-13 10:07:20', NULL),
(4, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', 20.00, 16.00, '%', 3, 4, 4, 1, '2024-10-13 10:07:20', '2024-10-13 10:07:20', NULL),
(5, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', 20.00, 19.00, '%', 3, 5, 4, 1, '2024-10-13 10:07:20', '2024-10-13 10:07:20', NULL),
(6, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', 30.00, 25.00, '%', 3, 1, 4, 3, '2024-10-13 10:14:05', '2024-10-13 10:14:05', NULL),
(7, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', 20.00, 17.50, '%', 3, 2, 4, 3, '2024-10-13 10:14:05', '2024-10-13 10:14:05', NULL),
(8, 'የተንጠራራ መሆኑ', '2024-10-13', 10.00, 9.50, '%', 3, 3, 4, 3, '2024-10-13 10:14:05', '2024-10-13 10:14:05', NULL),
(9, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', 20.00, 14.00, '%', 3, 4, 4, 3, '2024-10-13 10:14:05', '2024-10-13 10:14:05', NULL),
(10, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', 20.00, 19.00, '%', 3, 5, 4, 3, '2024-10-13 10:14:05', '2024-10-13 10:14:05', NULL),
(11, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', 30.00, 25.00, '%', 3, 1, 1, 3, '2024-10-13 12:15:27', '2024-10-13 12:15:27', NULL),
(12, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', 20.00, 17.50, '%', 3, 2, 1, 3, '2024-10-13 12:15:27', '2024-10-13 12:15:27', NULL),
(13, 'የተንጠራራ መሆኑ', '2024-10-13', 10.00, 7.80, '%', 3, 3, 1, 3, '2024-10-13 12:15:27', '2024-10-13 12:15:27', NULL),
(14, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', 20.00, 16.90, '%', 3, 4, 1, 3, '2024-10-13 12:15:27', '2024-10-13 12:15:27', NULL),
(15, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', 20.00, 18.60, '%', 3, 5, 1, 3, '2024-10-13 12:15:27', '2024-10-13 12:15:27', NULL),
(16, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', 30.00, 22.60, '%', 3, 1, 1, 1, '2024-10-13 12:20:05', '2024-10-13 12:20:05', NULL),
(17, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', 20.00, 18.90, '%', 3, 2, 1, 1, '2024-10-13 12:20:05', '2024-10-13 12:20:05', NULL),
(18, 'የተንጠራራ መሆኑ', '2024-10-13', 10.00, 9.50, '%', 3, 3, 1, 1, '2024-10-13 12:20:05', '2024-10-13 12:20:05', NULL),
(19, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', 20.00, 17.90, '%', 3, 4, 1, 1, '2024-10-13 12:20:05', '2024-10-13 12:20:05', NULL),
(20, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', 20.00, 19.20, '%', 3, 5, 1, 1, '2024-10-13 12:20:05', '2024-10-13 12:20:05', NULL),
(21, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', 30.00, 25.00, '%', 3, 1, 1, 5, '2024-10-13 13:20:42', '2024-10-13 13:20:42', NULL),
(22, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', 20.00, 15.00, '%', 3, 2, 1, 5, '2024-10-13 13:20:42', '2024-10-13 13:20:42', NULL),
(23, 'የተንጠራራ መሆኑ', '2024-10-13', 10.00, 9.00, '%', 3, 3, 1, 5, '2024-10-13 13:20:42', '2024-10-13 13:20:42', NULL),
(24, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', 20.00, 18.00, '%', 3, 4, 1, 5, '2024-10-13 13:20:42', '2024-10-13 13:20:42', NULL),
(25, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', 20.00, 18.00, '%', 3, 5, 1, 5, '2024-10-13 13:20:42', '2024-10-13 13:20:42', NULL),
(26, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', 30.00, 25.00, '%', 3, 1, 2, 5, '2024-10-13 13:21:02', '2024-10-13 13:21:02', NULL),
(27, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', 20.00, 19.00, '%', 3, 2, 2, 5, '2024-10-13 13:21:02', '2024-10-13 13:21:02', NULL),
(28, 'የተንጠራራ መሆኑ', '2024-10-13', 10.00, 8.50, '%', 3, 3, 2, 5, '2024-10-13 13:21:02', '2024-10-13 13:21:02', NULL),
(29, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', 20.00, 15.90, '%', 3, 4, 2, 5, '2024-10-13 13:21:02', '2024-10-13 13:21:02', NULL),
(30, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', 20.00, 18.90, '%', 3, 5, 2, 5, '2024-10-13 13:21:02', '2024-10-13 13:21:02', NULL),
(31, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', 30.00, 22.00, '%', 3, 1, 3, 5, '2024-10-13 13:54:26', '2024-10-13 13:54:26', NULL),
(32, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', 20.00, 16.90, '%', 3, 2, 3, 5, '2024-10-13 13:54:26', '2024-10-13 13:54:26', NULL),
(33, 'የተንጠራራ መሆኑ', '2024-10-13', 10.00, 9.00, '%', 3, 3, 3, 5, '2024-10-13 13:54:26', '2024-10-13 13:54:26', NULL),
(34, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', 20.00, 15.00, '%', 3, 4, 3, 5, '2024-10-13 13:54:26', '2024-10-13 13:54:26', NULL),
(35, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', 20.00, 13.00, '%', 3, 5, 3, 5, '2024-10-13 13:54:26', '2024-10-13 13:54:26', NULL),
(36, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', 30.00, 29.00, '%', 3, 1, 4, 5, '2024-10-13 13:56:02', '2024-10-13 13:56:02', NULL),
(37, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', 20.00, 19.00, '%', 3, 2, 4, 5, '2024-10-13 13:56:02', '2024-10-13 13:56:02', NULL),
(38, 'የተንጠራራ መሆኑ', '2024-10-13', 10.00, 9.00, '%', 3, 3, 4, 5, '2024-10-13 13:56:02', '2024-10-13 13:56:02', NULL),
(39, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', 20.00, 18.00, '%', 3, 4, 4, 5, '2024-10-13 13:56:02', '2024-10-13 13:56:02', NULL),
(40, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', 20.00, 17.00, '%', 3, 5, 4, 5, '2024-10-13 13:56:02', '2024-10-13 13:56:02', NULL),
(41, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', 30.00, 20.00, '%', 3, 1, 1, 4, '2024-10-13 13:58:07', '2024-10-13 13:58:07', NULL),
(42, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', 20.00, 15.00, '%', 3, 2, 1, 4, '2024-10-13 13:58:07', '2024-10-13 13:58:07', NULL),
(43, 'የተንጠራራ መሆኑ', '2024-10-13', 10.00, 9.00, '%', 3, 3, 1, 4, '2024-10-13 13:58:07', '2024-10-13 13:58:07', NULL),
(44, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', 20.00, 18.00, '%', 3, 4, 1, 4, '2024-10-13 13:58:07', '2024-10-13 13:58:07', NULL),
(45, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', 20.00, 17.30, '%', 3, 5, 1, 4, '2024-10-13 13:58:07', '2024-10-13 13:58:07', NULL),
(46, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', 30.00, 30.00, '%', 3, 1, 2, 4, '2024-10-13 13:58:21', '2024-10-13 13:58:21', NULL),
(47, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', 20.00, 20.00, '%', 3, 2, 2, 4, '2024-10-13 13:58:21', '2024-10-13 13:58:21', NULL),
(48, 'የተንጠራራ መሆኑ', '2024-10-13', 10.00, 10.00, '%', 3, 3, 2, 4, '2024-10-13 13:58:21', '2024-10-13 13:58:21', NULL),
(49, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', 20.00, 16.00, '%', 3, 4, 2, 4, '2024-10-13 13:58:21', '2024-10-13 13:58:21', NULL),
(50, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', 20.00, 19.00, '%', 3, 5, 2, 4, '2024-10-13 13:58:21', '2024-10-13 13:58:21', NULL),
(51, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', 30.00, 22.50, '%', 3, 1, 3, 4, '2024-10-13 13:59:20', '2024-10-13 13:59:20', NULL),
(52, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', 20.00, 16.80, '%', 3, 2, 3, 4, '2024-10-13 13:59:20', '2024-10-13 13:59:20', NULL),
(53, 'የተንጠራራ መሆኑ', '2024-10-13', 10.00, 8.60, '%', 3, 3, 3, 4, '2024-10-13 13:59:20', '2024-10-13 13:59:20', NULL),
(54, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', 20.00, 15.80, '%', 3, 4, 3, 4, '2024-10-13 13:59:20', '2024-10-13 13:59:20', NULL),
(55, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', 20.00, 16.90, '%', 3, 5, 3, 4, '2024-10-13 13:59:20', '2024-10-13 13:59:20', NULL),
(56, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-13', 30.00, 25.90, '%', 3, 1, 2, 1, '2024-10-13 14:50:55', '2024-10-13 14:50:55', NULL),
(57, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-13', 20.00, 19.00, '%', 3, 2, 2, 1, '2024-10-13 14:50:55', '2024-10-13 14:50:55', NULL),
(58, 'የተንጠራራ መሆኑ', '2024-10-13', 10.00, 9.00, '%', 3, 3, 2, 1, '2024-10-13 14:50:55', '2024-10-13 14:50:55', NULL),
(59, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-13', 20.00, 16.80, '%', 3, 4, 2, 1, '2024-10-13 14:50:55', '2024-10-13 14:50:55', NULL),
(60, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-13', 20.00, 17.50, '%', 3, 5, 2, 1, '2024-10-13 14:50:55', '2024-10-13 14:50:55', NULL),
(61, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-14', 30.00, 29.00, '%', 7, 1, 1, 1, '2024-10-14 06:14:13', '2024-10-14 06:14:13', NULL),
(62, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-14', 20.00, 19.00, '%', 7, 2, 1, 1, '2024-10-14 06:14:13', '2024-10-14 06:14:13', NULL),
(63, 'የተንጠራራ መሆኑ', '2024-10-14', 10.00, 9.00, '%', 7, 3, 1, 1, '2024-10-14 06:14:13', '2024-10-14 06:14:13', NULL),
(64, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-14', 20.00, 19.00, '%', 7, 4, 1, 1, '2024-10-14 06:14:13', '2024-10-14 06:14:13', NULL),
(65, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-14', 20.00, 19.00, '%', 7, 5, 1, 1, '2024-10-14 06:14:13', '2024-10-14 06:14:13', NULL),
(66, 'የሚለካ ግብ መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-14', 30.00, 28.00, '%', 7, 1, 1, 5, '2024-10-14 06:14:48', '2024-10-14 06:14:48', NULL),
(67, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-14', 20.00, 18.00, '%', 7, 2, 1, 5, '2024-10-14 06:14:48', '2024-10-14 06:14:48', NULL),
(68, 'የተንጠራራ መሆኑ', '2024-10-14', 10.00, 8.00, '%', 7, 3, 1, 5, '2024-10-14 06:14:48', '2024-10-14 06:14:48', NULL),
(69, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-14', 20.00, 18.00, '%', 7, 4, 1, 5, '2024-10-14 06:14:48', '2024-10-14 06:14:48', NULL),
(70, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-14', 20.00, 18.00, '%', 7, 5, 1, 5, '2024-10-14 06:14:48', '2024-10-14 06:14:48', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `qpm_metrics`
--

CREATE TABLE `qpm_metrics` (
  `id` int(11) NOT NULL,
  `period` varchar(45) DEFAULT NULL,
  `month` varchar(45) NOT NULL,
  `year` int(11) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

CREATE TABLE `receipts` (
  `id` int(10) UNSIGNED NOT NULL,
  `invoiceid` int(10) UNSIGNED NOT NULL,
  `userid` int(10) UNSIGNED DEFAULT NULL,
  `clientid` int(10) DEFAULT NULL,
  `paymentmethodid` int(10) UNSIGNED DEFAULT NULL,
  `paymentstatusid` int(10) UNSIGNED NOT NULL DEFAULT 4,
  `discountamount` decimal(10,2) DEFAULT NULL,
  `receiptamount` decimal(13,2) NOT NULL,
  `receiptat` date DEFAULT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `refunded` decimal(13,2) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `regions`
--

CREATE TABLE `regions` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `short_tile` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `regions`
--

INSERT INTO `regions` (`id`, `title`, `short_tile`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'ADDIS ABABA CITY ADMINISTRATION', 'ADDIS ABABA CITY', '2024-11-01 23:59:59', '2024-11-01 23:59:59', NULL),
(2, 'AMHARA REGION', 'AMHARA REGION', '2024-11-01 23:59:59', '2024-11-01 23:59:59', NULL),
(3, 'TIGRAY REGION', 'TIGRAY REGION', '2024-11-01 23:59:59', '2024-11-01 23:59:59', NULL),
(4, 'AFAR REGION', 'AFAR REGION', '2024-11-01 23:59:59', '2024-11-01 23:59:59', NULL),
(5, 'BENISHANGUL-GUMUZ REGION', 'BENISHANGUL-GUMUZ REGION', '2024-11-01 23:59:59', '2024-11-01 23:59:59', NULL),
(6, 'GAMBELA REGION', 'GAMBELA REGION', '2024-11-01 23:59:59', '2024-11-01 23:59:59', NULL),
(7, 'HARARI REGION', 'HARARI REGION', '2024-11-01 23:59:59', '2024-11-01 23:59:59', NULL),
(8, 'OROMIA REGION', 'OROMIA REGION', '2024-11-01 23:59:59', '2024-11-01 23:59:59', NULL),
(9, 'SOMALI REGION', 'SOMALI REGION', '2024-11-01 23:59:59', '2024-11-01 23:59:59', NULL),
(10, 'SOUTHERN NATIONS, NATIONALITIES, AND PEOPLES REGION', 'SNNP REGION', '2024-11-01 23:59:59', '2024-11-01 23:59:59', NULL),
(11, 'DIRE DAWA CITY ADMINISTRATION', 'DIRE DAWA CITY', '2024-11-01 23:59:59', '2024-11-01 23:59:59', NULL),
(12, 'SIDAMA REGION', 'SIDAMA REGION', '2024-11-01 23:59:59', '2024-11-01 23:59:59', NULL),
(13, 'CENTRAL ETHIOPIA REGION', 'CENTRAL ETHIOPIA REGION', '2024-11-01 23:59:59', '2024-11-01 23:59:59', NULL),
(100, 'UNDEFINED', 'UNDEFINED', '2024-11-01 23:59:59', '2024-11-01 23:59:59', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sales_representatives`
--

CREATE TABLE `sales_representatives` (
  `id` int(11) NOT NULL,
  `user_id` int(10) DEFAULT NULL,
  `region_id` int(10) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales_representatives`
--

INSERT INTO `sales_representatives` (`id`, `user_id`, `region_id`, `first_name`, `last_name`, `email`, `phone`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, NULL, NULL, 'Kiros', 'Bokre', 'kirosbokre6@gmail.com', '', '2024-10-29 20:10:07', '2024-10-29 20:10:07', NULL),
(2, NULL, NULL, 'Daniel', 'Tewelde', 'danieltwwelde22@gmail.com', '', '2024-10-29 20:11:07', '2024-10-29 20:11:07', NULL),
(3, NULL, NULL, 'Feven', 'Feven', 'fevenjelo18@gmail.com', '', '2024-10-29 20:13:56', '2024-10-29 20:13:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(9) NOT NULL,
  `class` varchar(255) NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(31) NOT NULL DEFAULT 'string',
  `context` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `class`, `key`, `value`, `type`, `context`, `created_at`, `updated_at`) VALUES
(1, 'Bonfire\\Widgets\\Config\\Stats', 'Stats_0', 'on', 'string', NULL, '2024-11-04 23:24:15', '2024-11-17 07:51:54'),
(2, 'Bonfire\\Widgets\\Config\\Stats', 'Stats_1', '0', 'boolean', NULL, '2024-11-04 23:24:15', '2024-11-17 07:51:54'),
(3, 'Bonfire\\Widgets\\Config\\Stats', 'Stats_2', 'on', 'string', NULL, '2024-11-04 23:24:15', '2024-11-17 07:51:54'),
(4, 'Bonfire\\Widgets\\Config\\Stats', 'Charts_0', 'on', 'string', NULL, '2024-11-04 23:24:15', '2024-11-17 07:51:54'),
(5, 'Bonfire\\Widgets\\Config\\Stats', 'Charts_1', 'on', 'string', NULL, '2024-11-04 23:24:15', '2024-11-17 07:51:54'),
(6, 'Bonfire\\Widgets\\Config\\Stats', 'Charts_2', 'on', 'string', NULL, '2024-11-04 23:24:15', '2024-11-17 07:51:54'),
(7, 'Bonfire\\Widgets\\Config\\Stats', 'Charts_3', '0', 'boolean', NULL, '2024-11-04 23:24:15', '2024-11-17 07:51:54'),
(8, 'Bonfire\\Widgets\\Config\\Stats', 'Charts_4', '0', 'boolean', NULL, '2024-11-04 23:24:15', '2024-11-17 07:51:54'),
(9, 'Bonfire\\Widgets\\Config\\Stats', 'Charts_5', '0', 'boolean', NULL, '2024-11-04 23:24:15', '2024-11-17 07:51:54'),
(10, 'Bonfire\\Widgets\\Config\\Stats', 'Charts_6', '0', 'boolean', NULL, '2024-11-04 23:24:15', '2024-11-17 07:51:54'),
(11, 'Config\\AuthGroups', 'matrix', 'a:12:{s:10:\"superadmin\";a:77:{i:0;s:12:\"admin.access\";i:1;s:14:\"admin.settings\";i:2;s:11:\"beta.access\";i:3;s:14:\"clients.create\";i:4;s:14:\"clients.delete\";i:5;s:12:\"clients.edit\";i:6;s:12:\"clients.list\";i:7;s:16:\"clients.settings\";i:8;s:12:\"clients.view\";i:9;s:16:\"consent.settings\";i:10;s:18:\"departments.create\";i:11;s:18:\"departments.delete\";i:12;s:16:\"departments.edit\";i:13;s:16:\"departments.list\";i:14;s:20:\"departments.settings\";i:15;s:16:\"departments.view\";i:16;s:11:\"groups.edit\";i:17;s:15:\"groups.settings\";i:18;s:12:\"items.create\";i:19;s:12:\"items.delete\";i:20;s:10:\"items.edit\";i:21;s:10:\"items.list\";i:22;s:14:\"items.settings\";i:23;s:10:\"items.view\";i:24;s:11:\"logs.manage\";i:25;s:9:\"logs.view\";i:26;s:7:\"me.edit\";i:27;s:11:\"me.security\";i:28;s:12:\"pages.create\";i:29;s:12:\"pages.delete\";i:30;s:10:\"pages.edit\";i:31;s:10:\"pages.list\";i:32;s:14:\"pages.settings\";i:33;s:10:\"pages.view\";i:34;s:25:\"predefinedfeedback.create\";i:35;s:23:\"predefinedfeedback.edit\";i:36;s:23:\"predefinedfeedback.list\";i:37;s:27:\"predefinedfeedback.settings\";i:38;s:23:\"predefinedfeedback.view\";i:39;s:15:\"qpmitems.create\";i:40;s:15:\"qpmitems.delete\";i:41;s:13:\"qpmitems.edit\";i:42;s:13:\"qpmitems.list\";i:43;s:17:\"qpmitems.settings\";i:44;s:13:\"qpmitems.view\";i:45;s:22:\"qpmmeasurements.create\";i:46;s:22:\"qpmmeasurements.delete\";i:47;s:20:\"qpmmeasurements.edit\";i:48;s:20:\"qpmmeasurements.list\";i:49;s:24:\"qpmmeasurements.settings\";i:50;s:20:\"qpmmeasurements.view\";i:51;s:17:\"qpmmetrics.create\";i:52;s:17:\"qpmmetrics.delete\";i:53;s:15:\"qpmmetrics.edit\";i:54;s:15:\"qpmmetrics.list\";i:55;s:19:\"qpmmetrics.settings\";i:56;s:15:\"qpmmetrics.view\";i:57;s:13:\"recycler.view\";i:58;s:12:\"reports.list\";i:59;s:16:\"reports.settings\";i:60;s:27:\"salesrepresentatives.create\";i:61;s:27:\"salesrepresentatives.delete\";i:62;s:25:\"salesrepresentatives.edit\";i:63;s:25:\"salesrepresentatives.list\";i:64;s:29:\"salesrepresentatives.settings\";i:65;s:25:\"salesrepresentatives.view\";i:66;s:16:\"site.viewOffline\";i:67;s:18:\"statusreports.list\";i:68;s:22:\"statusreports.settings\";i:69;s:12:\"users.create\";i:70;s:12:\"users.delete\";i:71;s:10:\"users.edit\";i:72;s:10:\"users.list\";i:73;s:19:\"users.manage-admins\";i:74;s:14:\"users.settings\";i:75;s:10:\"users.view\";i:76;s:16:\"widgets.settings\";}s:5:\"admin\";a:53:{i:0;s:12:\"admin.access\";i:1;s:11:\"beta.access\";i:2;s:14:\"clients.create\";i:3;s:12:\"clients.edit\";i:4;s:12:\"clients.list\";i:5;s:16:\"clients.settings\";i:6;s:12:\"clients.view\";i:7;s:16:\"consent.settings\";i:8;s:18:\"departments.create\";i:9;s:16:\"departments.edit\";i:10;s:16:\"departments.list\";i:11;s:20:\"departments.settings\";i:12;s:16:\"departments.view\";i:13;s:15:\"groups.settings\";i:14;s:12:\"items.create\";i:15;s:10:\"items.edit\";i:16;s:10:\"items.list\";i:17;s:14:\"items.settings\";i:18;s:10:\"items.view\";i:19;s:9:\"logs.view\";i:20;s:7:\"me.edit\";i:21;s:11:\"me.security\";i:22;s:25:\"predefinedfeedback.create\";i:23;s:23:\"predefinedfeedback.edit\";i:24;s:23:\"predefinedfeedback.list\";i:25;s:27:\"predefinedfeedback.settings\";i:26;s:23:\"predefinedfeedback.view\";i:27;s:15:\"qpmitems.create\";i:28;s:15:\"qpmitems.delete\";i:29;s:13:\"qpmitems.edit\";i:30;s:13:\"qpmitems.list\";i:31;s:17:\"qpmitems.settings\";i:32;s:13:\"qpmitems.view\";i:33;s:22:\"qpmmeasurements.create\";i:34;s:20:\"qpmmeasurements.edit\";i:35;s:20:\"qpmmeasurements.list\";i:36;s:24:\"qpmmeasurements.settings\";i:37;s:20:\"qpmmeasurements.view\";i:38;s:17:\"qpmmetrics.create\";i:39;s:17:\"qpmmetrics.delete\";i:40;s:15:\"qpmmetrics.edit\";i:41;s:15:\"qpmmetrics.list\";i:42;s:19:\"qpmmetrics.settings\";i:43;s:15:\"qpmmetrics.view\";i:44;s:12:\"reports.list\";i:45;s:16:\"reports.settings\";i:46;s:18:\"statusreports.list\";i:47;s:22:\"statusreports.settings\";i:48;s:12:\"users.create\";i:49;s:10:\"users.edit\";i:50;s:10:\"users.list\";i:51;s:14:\"users.settings\";i:52;s:16:\"widgets.settings\";}s:9:\"developer\";a:15:{i:0;s:12:\"admin.access\";i:1;s:14:\"admin.settings\";i:2;s:10:\"users.list\";i:3;s:12:\"users.create\";i:4;s:10:\"users.edit\";i:5;s:14:\"users.settings\";i:6;s:15:\"groups.settings\";i:7;s:6:\"beta.*\";i:8;s:16:\"site.viewOffline\";i:9;s:9:\"widgets.*\";i:10;s:9:\"consent.*\";i:11;s:10:\"recycler.*\";i:12;s:6:\"logs.*\";i:13;s:7:\"me.edit\";i:14;s:11:\"me.security\";}s:4:\"user\";a:0:{}s:4:\"beta\";a:1:{i:0;s:11:\"beta.access\";}s:7:\"manager\";a:22:{i:0;s:12:\"admin.access\";i:1;s:14:\"clients.create\";i:2;s:12:\"clients.list\";i:3;s:16:\"clients.settings\";i:4;s:12:\"clients.view\";i:5;s:16:\"departments.list\";i:6;s:12:\"items.create\";i:7;s:10:\"items.edit\";i:8;s:10:\"items.list\";i:9;s:14:\"items.settings\";i:10;s:10:\"items.view\";i:11;s:7:\"me.edit\";i:12;s:11:\"me.security\";i:13;s:25:\"predefinedfeedback.create\";i:14;s:23:\"predefinedfeedback.edit\";i:15;s:23:\"predefinedfeedback.list\";i:16;s:27:\"predefinedfeedback.settings\";i:17;s:23:\"predefinedfeedback.view\";i:18;s:12:\"reports.list\";i:19;s:16:\"reports.settings\";i:20;s:18:\"statusreports.list\";i:21;s:22:\"statusreports.settings\";}s:9:\"marketing\";a:21:{i:0;s:12:\"admin.access\";i:1;s:11:\"beta.access\";i:2;s:14:\"clients.create\";i:3;s:12:\"clients.edit\";i:4;s:12:\"clients.list\";i:5;s:16:\"clients.settings\";i:6;s:12:\"clients.view\";i:7;s:10:\"items.list\";i:8;s:14:\"items.settings\";i:9;s:10:\"items.view\";i:10;s:7:\"me.edit\";i:11;s:11:\"me.security\";i:12;s:23:\"predefinedfeedback.list\";i:13;s:27:\"predefinedfeedback.settings\";i:14;s:23:\"predefinedfeedback.view\";i:15;s:12:\"reports.list\";i:16;s:16:\"reports.settings\";i:17;s:25:\"salesrepresentatives.list\";i:18;s:29:\"salesrepresentatives.settings\";i:19;s:18:\"statusreports.list\";i:20;s:22:\"statusreports.settings\";}s:7:\"finance\";a:11:{i:0;s:12:\"admin.access\";i:1;s:7:\"me.edit\";i:2;s:11:\"me.security\";i:3;s:12:\"clients.list\";i:4;s:14:\"clients.create\";i:5;s:12:\"clients.edit\";i:6;s:16:\"clients.settings\";i:7;s:10:\"items.list\";i:8;s:12:\"items.create\";i:9;s:10:\"items.edit\";i:10;s:10:\"invoices.*\";}s:11:\"procurement\";a:8:{i:0;s:12:\"admin.access\";i:1;s:12:\"items.create\";i:2;s:10:\"items.edit\";i:3;s:10:\"items.list\";i:4;s:14:\"items.settings\";i:5;s:10:\"items.view\";i:6;s:7:\"me.edit\";i:7;s:11:\"me.security\";}s:14:\"humanresources\";a:1:{i:0;s:12:\"admin.access\";}s:19:\"salesrepresentative\";a:15:{i:0;s:12:\"admin.access\";i:1;s:11:\"beta.access\";i:2;s:14:\"clients.create\";i:3;s:12:\"clients.edit\";i:4;s:12:\"clients.list\";i:5;s:16:\"clients.settings\";i:6;s:12:\"clients.view\";i:7;s:10:\"items.list\";i:8;s:14:\"items.settings\";i:9;s:10:\"items.view\";i:10;s:7:\"me.edit\";i:11;s:11:\"me.security\";i:12;s:23:\"predefinedfeedback.list\";i:13;s:27:\"predefinedfeedback.settings\";i:14;s:23:\"predefinedfeedback.view\";}s:15:\"customersupport\";a:12:{i:0;s:12:\"admin.access\";i:1;s:12:\"clients.list\";i:2;s:16:\"clients.settings\";i:3;s:12:\"clients.view\";i:4;s:10:\"items.list\";i:5;s:14:\"items.settings\";i:6;s:10:\"items.view\";i:7;s:7:\"me.edit\";i:8;s:11:\"me.security\";i:9;s:23:\"predefinedfeedback.list\";i:10;s:27:\"predefinedfeedback.settings\";i:11;s:23:\"predefinedfeedback.view\";}}', 'array', NULL, '2024-11-05 10:24:18', '2024-11-21 20:13:16'),
(12, 'Config\\Auth', 'allowRegistration', '0', 'boolean', NULL, '2024-11-05 12:37:00', '2024-11-05 12:37:00'),
(13, 'Config\\Auth', 'minimumPasswordLength', '8', 'integer', NULL, '2024-11-05 12:37:00', '2024-11-05 12:37:00'),
(14, 'Config\\Auth', 'passwordValidators', 'a:3:{i:0;s:64:\"CodeIgniter\\Shield\\Authentication\\Passwords\\CompositionValidator\";i:1;s:68:\"CodeIgniter\\Shield\\Authentication\\Passwords\\NothingPersonalValidator\";i:2;s:63:\"CodeIgniter\\Shield\\Authentication\\Passwords\\DictionaryValidator\";}', 'array', NULL, '2024-11-05 12:37:00', '2024-11-05 12:37:00'),
(15, 'Config\\AuthGroups', 'defaultGroup', 'user', 'string', NULL, '2024-11-05 12:37:00', '2024-11-05 12:37:00'),
(16, 'Config\\Auth', 'actions', 'a:2:{s:8:\"register\";N;s:5:\"login\";N;}', 'array', NULL, '2024-11-05 12:37:00', '2024-11-05 12:37:00'),
(17, 'Config\\Auth', 'sessionConfig', 'a:4:{s:5:\"field\";s:9:\"logged_in\";s:16:\"allowRemembering\";s:1:\"1\";s:18:\"rememberCookieName\";s:8:\"remember\";s:14:\"rememberLength\";s:1:\"0\";}', 'array', NULL, '2024-11-05 12:37:00', '2024-11-05 12:37:00'),
(18, 'Config\\Users', 'useGravatar', '0', 'boolean', NULL, '2024-11-05 12:37:00', '2024-11-05 12:37:00'),
(19, 'Config\\Users', 'gravatarDefault', 'blank', 'string', NULL, '2024-11-05 12:37:00', '2024-11-05 12:37:00'),
(20, 'Config\\Users', 'avatarNameBasis', 'name', 'string', NULL, '2024-11-05 12:37:00', '2024-11-05 12:37:00'),
(21, 'Config\\Users', 'avatarResize', '0', 'boolean', NULL, '2024-11-05 12:37:00', '2024-11-05 12:37:00'),
(22, 'Config\\Site', 'siteName', 'THSys', 'string', NULL, '2024-11-05 12:49:07', '2024-11-05 12:49:22'),
(23, 'Config\\Site', 'siteOnline', '1', 'string', NULL, '2024-11-05 12:49:07', '2024-11-05 12:49:22'),
(24, 'Config\\App', 'appTimezone', 'Africa/Addis_Ababa', 'string', NULL, '2024-11-05 12:49:07', '2024-11-05 12:49:22'),
(25, 'Config\\App', 'dateFormat', 'Y-m-d', 'string', NULL, '2024-11-05 12:49:07', '2024-11-05 12:49:22'),
(26, 'Config\\App', 'timeFormat', 'H:i', 'string', NULL, '2024-11-05 12:49:07', '2024-11-05 12:49:22'),
(27, 'Config\\AuthGroups', 'groups', 'a:12:{s:10:\"superadmin\";a:2:{s:5:\"title\";s:11:\"Super admin\";s:11:\"description\";s:29:\"Complete control of the site.\";}s:5:\"admin\";a:2:{s:5:\"title\";s:5:\"Admin\";s:11:\"description\";s:38:\"Day to day administrators of the site.\";}s:9:\"developer\";a:2:{s:5:\"title\";s:9:\"Developer\";s:11:\"description\";s:17:\"Site programmers.\";}s:4:\"user\";a:2:{s:5:\"title\";s:4:\"User\";s:11:\"description\";s:95:\"Has basic access to system features, such as viewing and editing their own profile information.\";}s:4:\"beta\";a:2:{s:5:\"title\";s:9:\"Beta User\";s:11:\"description\";s:34:\"Has access to beta-level features.\";}s:7:\"manager\";a:2:{s:5:\"title\";s:7:\"Manager\";s:11:\"description\";s:78:\"Access to manage teams, assign tasks, review performance, and approve budgets.\";}s:9:\"marketing\";a:2:{s:5:\"title\";s:9:\"Marketing\";s:11:\"description\";s:278:\"Have access to CRM tools, sales reports, and marketing resources. They can update and manage customer data, track lead generation efforts, and access analytics relevant to customer engagement. Their permissions focus on customer interaction data rather than internal operations.\";}s:7:\"finance\";a:2:{s:5:\"title\";s:7:\"Finance\";s:11:\"description\";s:198:\"Manage financial records, budgets, billing information, and reporting. They have permissions to access and manage financial data, create invoices, process payments, and handle account-related tasks.\";}s:11:\"procurement\";a:2:{s:5:\"title\";s:11:\"Procurement\";s:11:\"description\";s:122:\"The Procurement team is responsible for managing and overseeing the sourcing, purchasing, and vendor management processes.\";}s:14:\"humanresources\";a:2:{s:5:\"title\";s:15:\"Human Resources\";s:11:\"description\";s:258:\"Have access to personnel data, including employee records, onboarding, and performance management tools. HR users manage sensitive information related to employees and work closely with management to support hiring, training, and employee engagement efforts.\";}s:19:\"salesrepresentative\";a:2:{s:5:\"title\";s:20:\"Sales Representative\";s:11:\"description\";s:97:\"Access to customer relationship management (CRM) tools, sales pipeline management, and reporting.\";}s:15:\"customersupport\";a:2:{s:5:\"title\";s:30:\"Customer Support / After sales\";s:11:\"description\";s:76:\"Access to customer support tickets, knowledge base, and communication tools.\";}}', 'array', NULL, '2024-11-06 04:02:22', '2024-11-11 10:57:51');

-- --------------------------------------------------------

--
-- Table structure for table `status_follow_up`
--

CREATE TABLE `status_follow_up` (
  `id` int(11) NOT NULL,
  `entity_type` enum('client','quote','invoice','other') NOT NULL,
  `entity_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `follow_up_date` date DEFAULT NULL,
  `next_follow_up_date` date DEFAULT NULL,
  `status` enum('pending','in_progress','completed','failed') NOT NULL,
  `priority` enum('low','medium','high') NOT NULL,
  `feedback_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `status_follow_up`
--

INSERT INTO `status_follow_up` (`id`, `entity_type`, `entity_id`, `user_id`, `follow_up_date`, `next_follow_up_date`, `status`, `priority`, `feedback_id`, `notes`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`) VALUES
(1, 'client', 93, 6, '2024-11-15', '2024-11-18', 'in_progress', 'high', 38, '', '2024-11-15 06:16:13', '2024-11-15 06:16:13', NULL, 6, 6),
(2, 'client', 25, 6, '2024-11-15', '2024-11-21', 'in_progress', 'medium', 22, 'HE SAID THAT HE HAVE DEMNAD 10 FARMERS BUY THEY WANT BANK LOAN AND I DO REMINED HIM TO COMINUCATE WITH DBE BRANCH THEN HE WILL LET ME KNOW.', '2024-11-15 06:21:47', '2024-11-15 06:21:47', NULL, 6, 6),
(3, 'client', 252, 6, '2024-11-15', '2024-11-18', 'in_progress', 'high', 48, '', '2024-11-15 06:28:24', '2024-11-15 06:28:24', NULL, 6, 6),
(4, 'client', 252, 6, '2024-11-15', '2024-11-18', 'in_progress', 'high', 49, 'HE WANT BUY 90HP BY CASH AFTER HE COLLECT HIS MONEY HE WILL CALL ME', '2024-11-15 06:35:10', '2024-11-15 06:35:10', NULL, 6, 6),
(5, 'client', 76, 6, '2024-11-15', '2024-11-18', 'in_progress', 'high', 39, '', '2024-11-15 06:58:18', '2024-11-15 06:58:18', NULL, 6, 6),
(6, 'client', 146, 6, '2024-11-15', '2024-11-20', 'in_progress', 'high', 48, '', '2024-11-15 07:01:02', '2024-11-15 07:01:02', NULL, 6, 6),
(7, 'client', 299, 22, '2024-11-16', '2024-11-18', 'in_progress', 'high', 49, '', '2024-11-15 21:56:14', '2024-11-15 21:56:14', NULL, 22, 22),
(8, 'client', 248, 22, '2024-11-16', '2024-11-18', 'in_progress', 'high', 49, '', '2024-11-15 22:00:02', '2024-11-15 22:00:02', NULL, 22, 22),
(9, 'client', 246, 22, '2024-11-16', '2024-11-18', 'in_progress', 'high', 49, '', '2024-11-15 22:01:29', '2024-11-15 22:01:29', NULL, 22, 22),
(10, 'client', 241, 22, '2024-11-16', '2024-11-20', 'in_progress', 'high', 49, '', '2024-11-15 22:02:37', '2024-11-15 22:02:37', NULL, 22, 22),
(11, 'client', 247, 22, '2024-11-16', '2024-11-21', 'in_progress', 'high', 49, '', '2024-11-15 22:04:37', '2024-11-15 22:04:37', NULL, 22, 22),
(12, 'client', 227, 22, '2024-11-16', '2024-11-21', 'in_progress', 'high', 22, '', '2024-11-15 22:06:00', '2024-11-15 22:06:00', NULL, 22, 22),
(13, 'client', 292, 22, '2024-11-16', '2024-11-20', 'in_progress', 'high', 35, '', '2024-11-15 22:06:56', '2024-11-15 22:06:56', NULL, 22, 22),
(14, 'client', 259, 22, '2024-11-16', '2024-11-20', 'in_progress', 'high', 32, '', '2024-11-15 22:08:19', '2024-11-15 22:08:19', NULL, 22, 22),
(15, 'client', 259, 22, '2024-11-16', '2024-11-21', 'in_progress', 'high', 22, '', '2024-11-15 22:09:49', '2024-11-15 22:09:49', NULL, 22, 22),
(16, 'client', 273, 22, '2024-11-16', '2024-11-20', 'in_progress', 'high', 32, '', '2024-11-15 22:10:59', '2024-11-15 22:10:59', NULL, 22, 22),
(17, 'client', 258, 22, '2024-11-16', '2024-11-23', 'in_progress', 'high', 16, '', '2024-11-15 22:12:10', '2024-11-15 22:12:10', NULL, 22, 22),
(18, 'client', 263, 22, '2024-11-16', '2024-11-22', 'in_progress', 'high', 16, '', '2024-11-15 22:13:41', '2024-11-15 22:13:41', NULL, 22, 22),
(19, 'client', 242, 22, '2024-11-16', '2024-11-21', 'in_progress', 'high', 49, '', '2024-11-15 22:17:05', '2024-11-15 22:17:05', NULL, 22, 22),
(20, 'client', 290, 22, '2024-11-16', '2024-11-21', 'in_progress', 'high', 49, '', '2024-11-15 22:20:22', '2024-11-15 22:20:22', NULL, 22, 22),
(21, 'client', 266, 22, '2024-11-16', '2024-11-20', 'in_progress', 'medium', 16, '', '2024-11-15 22:22:29', '2024-11-15 22:22:29', NULL, 22, 22),
(22, 'client', 296, 22, '2024-11-16', '2024-11-20', 'in_progress', 'medium', 49, '', '2024-11-15 22:26:00', '2024-11-15 22:26:00', NULL, 22, 22),
(23, 'client', 277, 22, '2024-11-16', '2024-11-20', 'in_progress', 'high', 16, '', '2024-11-15 22:27:37', '2024-11-15 22:27:37', NULL, 22, 22),
(24, 'client', 271, 22, '2024-11-16', '2024-11-20', 'in_progress', 'high', 49, '', '2024-11-15 22:29:07', '2024-11-15 22:29:07', NULL, 22, 22),
(25, 'client', 262, 22, '2024-11-16', '2024-11-20', 'in_progress', 'high', 16, '', '2024-11-15 22:30:04', '2024-11-15 22:30:04', NULL, 22, 22),
(26, 'client', 262, 22, '2024-11-16', '2024-11-20', 'in_progress', 'high', 16, '', '2024-11-15 22:31:18', '2024-11-15 22:31:18', NULL, 22, 22),
(27, 'client', 279, 22, '2024-11-16', '2024-11-29', 'completed', 'high', 47, '', '2024-11-15 22:45:29', '2024-11-15 22:45:29', NULL, 22, 22),
(28, 'client', 284, 22, '2024-11-16', '2024-11-27', 'completed', 'high', 47, '', '2024-11-15 22:48:38', '2024-11-15 22:48:38', NULL, 22, 22),
(29, 'client', 255, 22, '2024-11-16', '2024-11-27', 'in_progress', 'medium', 16, '', '2024-11-15 22:51:23', '2024-11-15 22:51:23', NULL, 22, 22),
(30, 'client', 276, 22, '2024-11-16', '2024-11-28', 'completed', 'high', 49, '', '2024-11-15 22:52:39', '2024-11-15 22:52:39', NULL, 22, 22),
(31, 'client', 268, 22, '2024-11-16', '2024-11-21', 'in_progress', 'high', 16, '', '2024-11-15 22:54:03', '2024-11-15 22:54:03', NULL, 22, 22),
(32, 'client', 269, 22, '2024-11-16', '2024-11-20', 'in_progress', 'high', 48, '', '2024-11-15 22:56:11', '2024-11-15 22:56:11', NULL, 22, 22),
(33, 'client', 249, 22, '2024-11-16', '2024-11-27', 'completed', 'high', 49, '', '2024-11-15 22:59:21', '2024-11-15 22:59:21', NULL, 22, 22),
(34, 'client', 289, 22, '2024-11-16', '2024-11-20', 'in_progress', 'high', 22, '', '2024-11-15 23:00:50', '2024-11-15 23:00:50', NULL, 22, 22),
(35, 'client', 265, 22, '2024-11-16', '2024-11-20', 'in_progress', 'high', 16, '', '2024-11-15 23:01:41', '2024-11-15 23:01:41', NULL, 22, 22),
(36, 'client', 270, 22, '2024-11-16', '2024-11-20', 'in_progress', 'medium', 48, '', '2024-11-15 23:03:11', '2024-11-15 23:03:11', NULL, 22, 22),
(37, 'client', 297, 22, '2024-11-16', '2024-11-20', 'in_progress', 'medium', 16, '', '2024-11-15 23:04:23', '2024-11-15 23:04:23', NULL, 22, 22),
(38, 'client', 244, 22, '2024-11-16', '2024-11-20', 'in_progress', 'medium', 49, '', '2024-11-15 23:06:59', '2024-11-15 23:06:59', NULL, 22, 22),
(39, 'client', 275, 22, '2024-11-16', '2024-11-26', 'completed', 'high', 49, '', '2024-11-15 23:09:55', '2024-11-15 23:09:55', NULL, 22, 22),
(40, 'client', 223, 22, '2024-11-16', '2024-11-20', 'in_progress', 'medium', 16, '', '2024-11-15 23:11:24', '2024-11-15 23:11:24', NULL, 22, 22),
(41, 'client', 228, 22, '2024-11-16', '2024-11-20', 'in_progress', 'medium', 16, '', '2024-11-15 23:14:16', '2024-11-15 23:14:16', NULL, 22, 22),
(42, 'client', 243, 22, '2024-11-16', '2024-11-20', 'in_progress', 'high', 16, '', '2024-11-15 23:15:12', '2024-11-15 23:15:12', NULL, 22, 22),
(43, 'client', 260, 22, '2024-11-16', '2024-11-20', 'in_progress', 'medium', 16, '', '2024-11-15 23:16:08', '2024-11-15 23:16:08', NULL, 22, 22),
(44, 'client', 288, 22, '2024-11-16', '2024-11-20', 'in_progress', 'high', 49, '', '2024-11-15 23:18:10', '2024-11-15 23:18:10', NULL, 22, 22),
(45, 'client', 288, 22, '2024-11-16', '2024-11-20', 'in_progress', 'high', 49, '', '2024-11-15 23:18:54', '2024-11-15 23:18:54', NULL, 22, 22),
(46, 'client', 222, 22, '2024-11-16', '2024-11-20', 'in_progress', 'high', 49, '', '2024-11-15 23:27:25', '2024-11-15 23:27:25', NULL, 22, 22),
(47, 'client', 256, 22, '2024-11-16', '2024-11-20', 'in_progress', 'medium', 16, '', '2024-11-15 23:29:14', '2024-11-15 23:29:14', NULL, 22, 22),
(48, 'client', 245, 22, '2024-11-16', '2024-11-20', 'in_progress', 'high', 22, '', '2024-11-15 23:30:22', '2024-11-15 23:30:22', NULL, 22, 22),
(49, 'client', 261, 22, '2024-11-16', '2024-11-20', 'in_progress', 'medium', 16, '', '2024-11-15 23:34:00', '2024-11-15 23:34:00', NULL, 22, 22),
(50, 'client', 261, 22, '2024-11-16', '2024-11-20', 'in_progress', 'medium', 16, '', '2024-11-15 23:34:21', '2024-11-15 23:34:21', NULL, 22, 22),
(51, 'client', 313, 6, '2024-11-16', '2024-11-21', 'in_progress', 'high', 16, '', '2024-11-16 04:45:18', '2024-11-16 04:45:18', NULL, 6, 6),
(52, 'client', 302, 11, '2024-11-18', '2024-11-25', 'in_progress', 'medium', 25, 'he want to buy tresher but dont decide which one is preferable', '2024-11-17 23:07:29', '2024-11-17 23:07:29', NULL, 11, 11),
(53, 'client', 302, 11, '2024-11-18', '2024-11-25', 'in_progress', 'medium', 25, 'he want to buy disc harrow but don\'t decide which one is preferable', '2024-11-17 23:09:02', '2024-11-17 23:09:02', NULL, 11, 11),
(54, 'client', 88, 11, '2024-11-18', '2024-11-25', 'in_progress', 'high', 29, 'he want to buy 110HP tractor he is on process with siinqee bank', '2024-11-17 23:31:46', '2024-11-17 23:31:46', NULL, 11, 11),
(55, 'client', 318, 11, '2024-11-18', '2024-11-25', 'in_progress', 'high', 49, 'he want to buy 90hp', '2024-11-18 00:05:28', '2024-11-18 00:05:28', NULL, 11, 11),
(56, 'client', 319, 22, '2024-11-18', '2024-11-30', 'in_progress', 'medium', 29, '', '2024-11-18 00:48:10', '2024-11-18 00:48:10', NULL, 22, 22),
(57, 'client', 246, 22, '2024-11-18', '2024-11-29', 'in_progress', 'high', 38, '', '2024-11-18 00:56:08', '2024-11-18 00:56:08', NULL, 22, 22),
(58, 'client', 246, 22, '2024-11-18', '2024-11-29', 'in_progress', 'high', 38, '', '2024-11-18 00:56:15', '2024-11-18 00:56:15', NULL, 22, 22),
(59, 'client', 248, 22, '2024-11-18', '2024-11-29', 'in_progress', 'high', 38, '', '2024-11-18 00:59:10', '2024-11-18 00:59:10', NULL, 22, 22),
(60, 'client', 320, 11, '2024-11-18', '2024-11-26', 'in_progress', 'high', 16, 'he want to buy 125 hp', '2024-11-18 00:59:18', '2024-11-18 00:59:18', NULL, 11, 11),
(61, 'client', 299, 22, '2024-11-18', '2024-11-29', 'in_progress', 'high', 38, '', '2024-11-18 01:00:37', '2024-11-18 01:00:37', NULL, 22, 22),
(62, 'client', 321, 6, '2024-11-18', '2024-12-02', 'in_progress', 'high', 49, '', '2024-11-18 01:13:07', '2024-11-18 01:13:07', NULL, 6, 6),
(63, 'client', 313, 6, '2024-11-18', '2024-12-02', 'in_progress', 'high', 30, '', '2024-11-18 01:15:12', '2024-11-18 01:15:12', NULL, 6, 6),
(64, 'client', 76, 6, '2024-11-18', '2024-12-02', 'in_progress', 'high', 29, '', '2024-11-18 01:18:35', '2024-11-18 01:18:35', NULL, 6, 6),
(65, 'client', 76, 6, '2024-11-18', '2024-12-02', 'in_progress', 'high', 29, '', '2024-11-18 01:19:34', '2024-11-18 01:19:34', NULL, 6, 6),
(66, 'client', 252, 6, '2024-11-18', '2024-12-03', 'in_progress', 'high', 18, '', '2024-11-18 01:22:09', '2024-11-18 01:22:09', NULL, 6, 6),
(67, 'client', 252, 6, '2024-11-18', '2024-12-03', 'in_progress', 'high', 18, '', '2024-11-18 01:22:17', '2024-11-18 01:22:17', NULL, 6, 6),
(68, 'client', 93, 6, '2024-11-18', '2024-11-22', 'in_progress', 'high', 29, '', '2024-11-18 01:23:47', '2024-11-18 01:23:47', NULL, 6, 6),
(69, 'client', 21, 6, '2024-11-18', '2024-12-04', 'in_progress', 'medium', 29, '', '2024-11-18 01:28:57', '2024-11-18 01:28:57', NULL, 6, 6),
(70, 'client', 80, 6, '2024-11-18', '2024-12-04', 'in_progress', 'high', 34, '', '2024-11-18 01:32:06', '2024-11-18 01:32:06', NULL, 6, 6),
(71, 'client', 82, 6, '2024-11-18', '2024-12-04', 'in_progress', 'medium', 29, '', '2024-11-18 01:34:26', '2024-11-18 01:34:26', NULL, 6, 6),
(72, 'client', 97, 6, '2024-11-18', '2024-12-03', 'in_progress', 'medium', 48, '', '2024-11-18 01:38:20', '2024-11-18 01:38:20', NULL, 6, 6),
(73, 'client', 153, 6, '2024-11-18', '2024-11-21', 'in_progress', 'high', 49, '', '2024-11-18 01:41:36', '2024-11-18 01:41:36', NULL, 6, 6),
(74, 'client', 97, 6, '2024-11-18', '2024-12-02', 'in_progress', 'high', 49, '', '2024-11-18 01:48:40', '2024-11-18 01:48:40', NULL, 6, 6),
(75, 'client', 301, 6, '2024-11-18', '2024-11-22', 'in_progress', 'high', 49, '', '2024-11-18 02:04:58', '2024-11-18 02:04:58', NULL, 6, 6),
(76, 'client', 285, 22, '2024-11-18', '2024-11-20', 'in_progress', 'high', 39, '', '2024-11-18 03:31:53', '2024-11-18 03:31:53', NULL, 22, 22),
(77, 'client', 274, 22, '2024-11-18', '2024-11-20', 'in_progress', 'high', 39, '', '2024-11-18 03:34:49', '2024-11-18 03:34:49', NULL, 22, 22),
(78, 'client', 264, 22, '2024-11-18', '2024-11-29', 'in_progress', 'medium', 16, '', '2024-11-18 03:36:29', '2024-11-18 03:36:29', NULL, 22, 22),
(79, 'client', 272, 22, '2024-11-18', '2024-11-29', 'in_progress', 'medium', 16, '', '2024-11-18 03:39:26', '2024-11-18 03:39:26', NULL, 22, 22),
(80, 'client', 240, 22, '2024-11-18', '2024-11-29', 'in_progress', 'high', 49, '', '2024-11-18 03:41:14', '2024-11-18 03:41:14', NULL, 22, 22),
(81, 'client', 300, 6, '2024-11-18', '2024-11-21', 'in_progress', 'high', 49, '', '2024-11-18 03:44:37', '2024-11-18 03:44:37', NULL, 6, 6),
(82, 'client', 85, 6, '2024-11-18', '2024-11-22', 'in_progress', 'medium', 29, '', '2024-11-18 03:49:26', '2024-11-18 03:49:26', NULL, 6, 6),
(83, 'client', 77, 6, '2024-11-18', '2024-11-21', 'in_progress', 'medium', 16, '', '2024-11-18 03:50:54', '2024-11-18 03:50:54', NULL, 6, 6),
(84, 'client', 95, 6, '2024-11-18', '2024-12-02', 'in_progress', 'medium', 16, '', '2024-11-18 03:53:38', '2024-11-18 03:53:38', NULL, 6, 6),
(85, 'client', 282, 22, '2024-11-18', '2024-11-28', 'in_progress', 'high', 27, '', '2024-11-18 04:10:34', '2024-11-18 04:10:34', NULL, 22, 22),
(86, 'client', 287, 22, '2024-11-18', '2024-11-28', 'in_progress', 'medium', 39, '', '2024-11-18 04:14:52', '2024-11-18 04:14:52', NULL, 22, 22),
(87, 'client', 293, 22, '2024-11-18', '2024-11-28', 'in_progress', 'medium', 16, '', '2024-11-18 04:15:44', '2024-11-18 04:15:44', NULL, 22, 22),
(88, 'client', 281, 22, '2024-11-18', '2024-11-20', 'in_progress', 'high', 41, '', '2024-11-18 04:16:50', '2024-11-18 04:16:50', NULL, 22, 22),
(89, 'client', 257, 22, '2024-11-18', '2024-11-21', 'in_progress', 'medium', 38, '', '2024-11-18 04:18:19', '2024-11-18 04:18:19', NULL, 22, 22),
(90, 'client', 280, 22, '2024-11-18', '2024-11-21', 'in_progress', 'medium', 38, '', '2024-11-18 04:19:14', '2024-11-18 04:19:14', NULL, 22, 22),
(91, 'client', 298, 22, '2024-11-18', '2024-11-22', 'in_progress', 'high', 38, '', '2024-11-18 04:20:35', '2024-11-18 04:20:35', NULL, 22, 22),
(92, 'client', 295, 22, '2024-11-18', '2024-11-22', 'in_progress', 'medium', 16, '', '2024-11-18 04:21:23', '2024-11-18 04:21:23', NULL, 22, 22),
(93, 'client', 90, 11, '2024-11-18', '2024-11-26', 'in_progress', 'high', 22, 'they need 110hp tractor and tresher', '2024-11-18 04:21:58', '2024-11-18 04:21:58', NULL, 11, 11),
(94, 'client', 226, 22, '2024-11-18', '2024-11-29', 'in_progress', 'high', 22, '', '2024-11-18 04:23:04', '2024-11-18 04:23:04', NULL, 22, 22),
(95, 'client', 230, 22, '2024-11-18', '2024-11-29', 'in_progress', 'medium', 16, '', '2024-11-18 04:24:06', '2024-11-18 04:24:06', NULL, 22, 22),
(96, 'client', 294, 22, '2024-11-18', '2024-11-29', 'in_progress', 'medium', 16, '', '2024-11-18 04:25:24', '2024-11-18 04:25:24', NULL, 22, 22),
(97, 'client', 309, 6, '2024-11-18', '2024-12-06', 'in_progress', 'medium', 49, 'HE SAID THAT HE WILL CALL ME WHEN HES READY TO BUY ', '2024-11-18 04:25:51', '2024-11-22 09:51:37', NULL, 6, 6),
(98, 'client', 309, 6, '2024-11-18', '2024-12-13', 'in_progress', 'medium', 49, 'HE SAID THAT HE WILL CALL ME WHEN HES READY TO BUY ', '2024-11-18 04:25:56', '2024-11-22 09:51:45', NULL, 6, 6),
(99, 'client', 278, 22, '2024-11-18', '2024-11-28', 'in_progress', 'high', 38, '', '2024-11-18 04:26:14', '2024-11-18 04:26:14', NULL, 22, 22),
(100, 'client', 283, 22, '2024-11-18', '2024-11-28', 'in_progress', 'high', 49, '', '2024-11-18 04:27:03', '2024-11-18 04:27:03', NULL, 22, 22),
(101, 'client', 286, 22, '2024-11-18', '2024-11-28', 'in_progress', 'high', 38, '', '2024-11-18 04:27:50', '2024-11-18 04:27:50', NULL, 22, 22),
(102, 'client', 120, 6, '2024-11-18', '2024-12-18', 'in_progress', 'low', 50, 'HE BUY FROM CASE SO FOR NEXT HE HAVE PLAN HE WILL LET ME KNOW WHEN WAS THE EXACT TIME ', '2024-11-18 04:35:05', '2024-11-22 09:51:50', NULL, 6, 6),
(103, 'client', 335, 6, '2024-11-18', '2024-12-03', 'in_progress', 'high', 49, '', '2024-11-18 04:41:03', '2024-11-18 04:41:03', NULL, 6, 6),
(104, 'client', 336, 6, '2024-11-18', '2024-11-22', 'in_progress', 'high', 49, '', '2024-11-18 04:56:08', '2024-11-18 04:56:08', NULL, 6, 6),
(105, 'client', 143, 19, '2024-11-18', '2024-12-18', 'pending', 'low', 18, '', '2024-11-18 05:02:55', '2024-11-18 05:02:55', NULL, 19, 19),
(106, 'client', 254, 19, '2024-11-18', '2024-12-18', 'pending', 'medium', 18, 'This customer moved from darge to woliso due to war around that area, but still, he has intention to buy a tractor with his friend.Also he promised me to recommend Sonalika tractor to other customers.', '2024-11-18 05:19:28', '2024-11-18 05:19:28', NULL, 19, 19),
(107, 'client', 78, 6, '2024-11-18', '2024-11-22', 'in_progress', 'medium', 16, '', '2024-11-18 05:20:53', '2024-11-18 05:20:53', NULL, 6, 6),
(108, 'client', 337, 22, '2024-11-18', '2024-11-28', 'in_progress', 'high', 38, '', '2024-11-18 05:21:53', '2024-11-18 05:21:53', NULL, 22, 22),
(109, 'client', 253, 19, '2024-11-18', '2024-12-02', 'pending', 'low', 18, '', '2024-11-18 05:27:05', '2024-11-18 05:27:05', NULL, 19, 19),
(110, 'client', 151, 6, '2024-11-18', '2024-12-02', 'in_progress', 'high', 38, '', '2024-11-18 05:30:39', '2024-11-18 05:30:39', NULL, 6, 6),
(111, 'client', 316, 19, '2024-11-18', '2024-11-25', 'pending', 'low', 18, 'This customer wants a tractor for gambela area, and I recommended him to buy a tractor above 90hp.', '2024-11-18 05:53:58', '2024-11-18 05:53:58', NULL, 19, 19),
(112, 'client', 316, 19, '2024-11-18', '2024-11-25', 'pending', 'low', 18, 'This customer wants a tractor for gambela area, and I recommended him to buy a tractor above 90hp.', '2024-11-18 05:53:58', '2024-11-18 05:53:58', NULL, 19, 19),
(113, 'client', 340, 6, '2024-11-18', '2024-12-10', 'in_progress', 'medium', 38, '', '2024-11-18 05:58:58', '2024-11-18 05:58:58', NULL, 6, 6),
(114, 'client', 164, 19, '2024-11-18', '2024-12-18', 'pending', 'low', 18, 'We had a discussion with this existing customer, and he will call if there is a new interest. ', '2024-11-18 06:11:40', '2024-11-18 06:11:40', NULL, 19, 19),
(115, 'client', 341, 19, '2024-11-18', '2024-12-18', 'pending', 'low', 37, 'He wants to buy a 90hp tractor with a credit.', '2024-11-18 06:32:33', '2024-11-18 06:32:33', NULL, 19, 19),
(116, 'client', 315, 19, '2024-11-18', '2024-11-25', 'pending', 'low', 20, 'This customer lives in bale and i gave him a phone number of an existing customer who had 125 hp tractor.', '2024-11-18 06:55:22', '2024-11-18 06:55:22', NULL, 19, 19),
(117, 'client', 315, 19, '2024-11-18', '2024-11-25', 'pending', 'low', 20, 'This customer lives in bale and i gave him a phone number of an existing customer who had 125 hp tractor.', '2024-11-18 06:55:23', '2024-11-18 06:55:23', NULL, 19, 19),
(118, 'client', 160, 19, '2024-11-18', '2024-11-22', 'pending', 'medium', 23, 'Currently he is in A.A and has a plan to visit our office and showroom.\n', '2024-11-18 07:05:10', '2024-11-18 07:05:10', NULL, 19, 19),
(119, 'client', 153, 6, '2024-11-18', '2024-12-02', 'in_progress', 'high', 48, '', '2024-11-18 07:35:35', '2024-11-18 07:35:35', NULL, 6, 6),
(120, 'client', 160, 19, '2024-11-19', '2024-11-26', 'pending', 'medium', 23, 'This customer promised me to come and buy a tractor before 2 months but suddenly he got arrested and postponed his buying interest.\n ', '2024-11-19 03:00:16', '2024-11-19 03:00:16', NULL, 19, 19),
(121, 'client', 178, 19, '2024-11-19', '2024-12-19', 'pending', 'medium', 23, 'Due to political instability and war around that area he changed his mind.', '2024-11-19 03:07:18', '2024-11-19 03:07:18', NULL, 19, 19),
(122, 'client', 108, 11, '2024-11-19', '2024-11-20', 'in_progress', 'medium', 14, '', '2024-11-19 03:49:08', '2024-11-19 03:49:08', NULL, 11, 11),
(123, 'client', 350, 16, '2024-11-19', '2024-11-19', 'in_progress', 'high', 49, '', '2024-11-19 03:49:36', '2024-11-19 03:49:36', NULL, 16, 16),
(124, 'client', 347, 6, '2024-11-19', '2024-12-02', 'in_progress', 'low', 13, 'he is not ready for now', '2024-11-19 03:56:55', '2024-11-22 09:51:54', NULL, 6, 6),
(125, 'client', 346, 6, '2024-11-19', '2024-12-03', 'pending', 'high', 20, '', '2024-11-19 03:58:42', '2024-11-19 03:58:42', NULL, 6, 6),
(126, 'client', 334, 10, '2024-11-20', '2024-11-25', 'in_progress', 'high', 19, 'he wants to know about the price; hence we did not get the price from GM, I will call him on monday.', '2024-11-19 23:46:02', '2024-11-19 23:46:02', NULL, 10, 10),
(127, 'client', 334, 10, '2024-11-20', '2024-11-25', 'in_progress', 'high', 19, 'he wants to know about the price; hence we did not get the price from GM, I will call him on Monday.', '2024-11-19 23:46:11', '2024-11-19 23:46:11', NULL, 10, 10),
(128, 'client', 351, 10, '2024-11-20', '2024-11-23', 'in_progress', 'medium', 20, 'he wants to see the tractor performing in fields. I gave him a contact number of our existing customer. ', '2024-11-19 23:49:25', '2024-11-19 23:49:25', NULL, 10, 10),
(129, 'client', 333, 10, '2024-11-20', '2024-11-23', 'in_progress', 'low', 49, 'he has a plan to buy near future.  ', '2024-11-19 23:52:09', '2024-11-19 23:52:09', NULL, 10, 10),
(130, 'client', 168, 19, '2024-11-20', '2024-11-25', 'in_progress', 'high', 49, 'He has intention to buy a new tractor within the upcoming weeks.', '2024-11-20 00:19:26', '2024-11-20 00:19:26', NULL, 19, 19),
(131, 'client', 232, 19, '2024-11-20', '2024-12-20', 'pending', 'low', 14, '', '2024-11-20 00:44:59', '2024-11-20 00:44:59', NULL, 19, 19),
(132, 'client', 267, 19, '2024-11-20', '2024-12-20', 'pending', 'low', 14, '', '2024-11-20 00:47:41', '2024-11-20 00:47:41', NULL, 19, 19),
(133, 'client', 316, 19, '2024-11-20', '2024-12-20', 'pending', 'low', 14, '', '2024-11-20 00:49:11', '2024-11-20 00:49:11', NULL, 19, 19),
(134, 'client', 157, 19, '2024-11-20', '2024-12-20', 'failed', 'low', 26, '', '2024-11-20 01:05:35', '2024-11-20 01:05:35', NULL, 19, 19),
(135, 'client', 146, 6, '2024-11-20', '2024-11-28', 'pending', 'medium', 14, '', '2024-11-20 03:08:28', '2024-11-20 03:08:28', NULL, 6, 6),
(136, 'client', 257, 22, '2024-11-21', '2024-11-30', 'in_progress', 'medium', 49, '', '2024-11-20 22:34:18', '2024-11-20 22:34:18', NULL, 22, 22),
(137, 'client', 274, 22, '2024-11-21', '2024-11-30', 'completed', 'medium', 49, '', '2024-11-20 22:35:27', '2024-11-20 22:35:27', NULL, 22, 22),
(138, 'client', 261, 22, '2024-11-21', '2024-11-30', 'in_progress', 'medium', 49, '', '2024-11-20 22:36:31', '2024-11-20 22:36:31', NULL, 22, 22),
(139, 'client', 285, 22, '2024-11-21', '2024-11-29', 'in_progress', 'high', 49, '', '2024-11-20 22:37:30', '2024-11-20 22:37:30', NULL, 22, 22),
(140, 'client', 245, 22, '2024-11-21', '2024-11-30', 'in_progress', 'medium', 49, '', '2024-11-20 22:38:45', '2024-11-20 22:38:45', NULL, 22, 22),
(141, 'client', 281, 22, '2024-11-21', '2024-11-29', 'in_progress', 'medium', 49, '', '2024-11-20 22:39:23', '2024-11-20 22:39:23', NULL, 22, 22),
(142, 'client', 77, 6, '2024-11-21', '2024-12-02', 'pending', 'medium', 14, '', '2024-11-20 22:44:04', '2024-11-20 22:44:04', NULL, 6, 6),
(143, 'client', 256, 22, '2024-11-21', '2024-11-30', 'in_progress', 'high', 22, '', '2024-11-20 22:44:56', '2024-11-20 22:44:56', NULL, 22, 22),
(144, 'client', 222, 22, '2024-11-21', '2024-11-29', 'in_progress', 'medium', 16, '', '2024-11-20 22:45:37', '2024-11-20 22:45:37', NULL, 22, 22),
(145, 'client', 288, 22, '2024-11-21', '2024-11-29', 'in_progress', 'medium', 16, '', '2024-11-20 22:46:13', '2024-11-20 22:46:13', NULL, 22, 22),
(146, 'client', 300, 6, '2024-11-21', '2024-12-02', 'in_progress', 'high', 50, '', '2024-11-20 22:46:37', '2024-11-20 22:46:37', NULL, 6, 6),
(147, 'client', 260, 22, '2024-11-21', '2024-11-30', 'in_progress', 'high', 49, '', '2024-11-20 22:46:48', '2024-11-20 22:46:48', NULL, 22, 22),
(148, 'client', 243, 22, '2024-11-21', '2024-11-30', 'in_progress', 'medium', 38, '', '2024-11-20 22:47:40', '2024-11-20 22:47:40', NULL, 22, 22),
(149, 'client', 228, 22, '2024-11-21', '2024-11-30', 'in_progress', 'medium', 16, '', '2024-11-20 22:48:09', '2024-11-20 22:48:09', NULL, 22, 22),
(150, 'client', 223, 22, '2024-11-21', '2024-11-30', 'in_progress', 'high', 29, '', '2024-11-20 22:48:51', '2024-11-20 22:48:51', NULL, 22, 22),
(151, 'client', 244, 22, '2024-11-21', '2024-11-30', 'in_progress', 'high', 49, '', '2024-11-20 22:49:47', '2024-11-20 22:49:47', NULL, 22, 22),
(152, 'client', 297, 22, '2024-11-21', '2024-11-30', 'in_progress', 'medium', 49, '', '2024-11-20 22:50:40', '2024-11-20 22:50:40', NULL, 22, 22),
(153, 'client', 270, 22, '2024-11-21', '2024-11-30', 'in_progress', 'high', 14, '', '2024-11-20 22:51:36', '2024-11-20 22:51:36', NULL, 22, 22),
(154, 'client', 265, 22, '2024-11-21', '2024-11-30', 'in_progress', 'medium', 38, '', '2024-11-20 22:52:12', '2024-11-20 22:52:12', NULL, 22, 22),
(155, 'client', 289, 22, '2024-11-21', '2024-11-30', 'in_progress', 'high', 38, '', '2024-11-20 22:52:45', '2024-11-20 22:52:45', NULL, 22, 22),
(156, 'client', 25, 6, '2024-11-21', '2024-12-03', 'in_progress', 'high', 50, 'he sent me 28 potential customer ', '2024-11-20 22:52:56', '2024-11-20 22:52:56', NULL, 6, 6),
(157, 'client', 262, 22, '2024-11-21', '2024-11-29', 'in_progress', 'medium', 38, '', '2024-11-20 22:53:19', '2024-11-20 22:53:19', NULL, 22, 22),
(158, 'client', 269, 22, '2024-11-21', '2024-11-29', 'in_progress', 'medium', 39, '', '2024-11-20 22:53:52', '2024-11-20 22:53:52', NULL, 22, 22),
(159, 'client', 271, 22, '2024-11-21', '2024-11-29', 'in_progress', 'high', 14, '', '2024-11-20 22:54:46', '2024-11-20 22:54:46', NULL, 22, 22),
(160, 'client', 277, 22, '2024-11-21', '2024-11-30', 'in_progress', 'high', 38, '', '2024-11-20 22:55:20', '2024-11-20 22:55:20', NULL, 22, 22),
(161, 'client', 296, 22, '2024-11-21', '2024-11-29', 'in_progress', 'medium', 38, '', '2024-11-20 22:55:53', '2024-11-20 22:55:53', NULL, 22, 22),
(162, 'client', 266, 22, '2024-11-21', '2024-11-30', 'in_progress', 'medium', 49, '', '2024-11-20 22:56:30', '2024-11-20 22:56:30', NULL, 22, 22),
(163, 'client', 273, 22, '2024-11-21', '2024-11-30', 'in_progress', 'high', 38, '', '2024-11-20 22:57:08', '2024-11-20 22:57:08', NULL, 22, 22),
(164, 'client', 292, 22, '2024-11-21', '2024-11-29', 'in_progress', 'medium', 16, '', '2024-11-20 22:59:35', '2024-11-20 22:59:35', NULL, 22, 22),
(165, 'client', 241, 22, '2024-11-21', '2024-11-29', 'in_progress', 'medium', 49, '', '2024-11-20 23:00:33', '2024-11-20 23:00:33', NULL, 22, 22),
(166, 'client', 280, 22, '2024-11-21', '2024-11-29', 'in_progress', 'medium', 16, '', '2024-11-20 23:01:36', '2024-11-20 23:01:36', NULL, 22, 22),
(167, 'client', 268, 22, '2024-11-21', '2024-11-29', 'in_progress', 'medium', 49, '', '2024-11-20 23:07:20', '2024-11-20 23:07:20', NULL, 22, 22),
(168, 'client', 290, 22, '2024-11-21', '2024-11-29', 'in_progress', 'medium', 38, '', '2024-11-20 23:08:26', '2024-11-20 23:08:26', NULL, 22, 22),
(169, 'client', 242, 22, '2024-11-21', '2024-11-29', 'in_progress', 'medium', 38, '', '2024-11-20 23:09:10', '2024-11-20 23:09:10', NULL, 22, 22),
(170, 'client', 259, 22, '2024-11-21', '2024-11-29', 'in_progress', 'medium', 14, '', '2024-11-20 23:09:54', '2024-11-20 23:09:54', NULL, 22, 22),
(171, 'client', 227, 22, '2024-11-21', '2024-11-29', 'in_progress', 'high', 33, '', '2024-11-20 23:10:45', '2024-11-20 23:10:45', NULL, 22, 22),
(172, 'client', 247, 22, '2024-11-21', '2024-11-30', 'in_progress', 'medium', 49, '', '2024-11-20 23:11:22', '2024-11-20 23:11:22', NULL, 22, 22),
(173, 'client', 355, 6, '2024-11-21', '2024-12-02', 'in_progress', 'high', 52, 'he deposit  150,000 birr but he want a discount ', '2024-11-20 23:19:11', '2024-11-20 23:19:11', NULL, 6, 6),
(174, 'client', 281, 22, '2024-11-21', '2024-11-29', 'completed', 'high', 49, '', '2024-11-20 23:33:56', '2024-11-20 23:33:56', NULL, 22, 22),
(175, 'client', 339, 19, '2024-11-21', '2024-12-02', 'pending', 'low', 18, 'This customer wants to know a 90hp engine and asked me for photos and videos.\n ', '2024-11-21 00:12:42', '2024-11-21 00:12:42', NULL, 19, 19),
(176, 'client', 267, 19, '2024-11-21', '2024-12-21', 'in_progress', 'low', 23, '', '2024-11-21 00:40:08', '2024-11-22 09:52:00', NULL, 19, 19),
(177, 'client', 217, 11, '2024-11-21', '2024-11-28', 'in_progress', 'medium', 38, '', '2024-11-21 00:41:22', '2024-11-21 00:41:22', NULL, 11, 11),
(178, 'client', 217, 11, '2024-11-21', '2024-11-28', 'in_progress', 'medium', 38, '', '2024-11-21 00:41:24', '2024-11-21 00:41:24', NULL, 11, 11),
(179, 'client', 232, 19, '2024-11-21', '2024-12-21', 'in_progress', 'low', 23, 'Due to unstable working environment around that area, he changed his mind.', '2024-11-21 00:47:17', '2024-11-22 09:52:04', NULL, 19, 19),
(180, 'client', 314, 19, '2024-11-21', '2024-12-21', 'in_progress', 'low', 12, 'Recently he is not interested to buy a tractor but during our last call he promised me to visit the office  for the purpose of buying a Spare part.', '2024-11-21 03:15:47', '2024-11-22 09:52:09', NULL, 19, 19),
(181, 'client', 231, 19, '2024-11-21', '2024-12-21', 'pending', 'low', 14, 'During last call this phone number was not working.\n', '2024-11-21 03:45:02', '2024-11-21 03:45:02', NULL, 19, 19),
(182, 'client', 212, 11, '2024-11-21', '2024-11-28', 'in_progress', 'medium', 18, '', '2024-11-21 03:49:54', '2024-11-21 03:49:54', NULL, 11, 11),
(183, 'client', 196, 19, '2024-11-21', '2024-12-21', 'pending', 'low', 18, 'This customer informs me that he still wants to buy a tractor.', '2024-11-21 04:27:58', '2024-11-21 04:27:58', NULL, 19, 19),
(184, 'client', 363, 19, '2024-11-21', '2024-12-21', 'pending', 'low', 18, '', '2024-11-21 04:34:23', '2024-11-21 04:34:23', NULL, 19, 19),
(185, 'client', 155, 19, '2024-11-21', '2024-12-21', 'pending', 'low', 18, 'Due to the farming season over, he is not interested at the moment.', '2024-11-21 04:36:27', '2024-11-21 04:36:27', NULL, 19, 19),
(186, 'client', 182, 19, '2024-11-21', '2024-12-21', 'pending', 'low', 18, 'He believes the current price of the tractors is too much but promise to recommend Sonalika tractors to others. ', '2024-11-21 04:41:18', '2024-11-21 04:41:18', NULL, 19, 19),
(187, 'client', 225, 19, '2024-11-21', '2024-11-29', 'in_progress', 'medium', 37, 'In our last call he told me that he will come with DBE employes for the purpose of evaluating the tractors.  ', '2024-11-21 04:49:20', '2024-11-21 04:49:20', NULL, 19, 19),
(188, 'client', 213, 11, '2024-11-21', '2024-11-29', 'in_progress', 'medium', 45, '', '2024-11-21 04:51:58', '2024-11-21 04:51:58', NULL, 11, 11),
(189, 'client', 201, 19, '2024-11-21', '2024-12-21', 'pending', 'low', 18, '', '2024-11-21 05:04:43', '2024-11-21 05:04:43', NULL, 19, 19),
(190, 'client', 362, 19, '2024-11-21', '2024-11-30', 'pending', 'low', 18, 'He has a plan to visit our office and stock within the upcoming weeks.', '2024-11-21 05:09:43', '2024-11-21 05:09:43', NULL, 19, 19),
(191, 'client', 237, 19, '2024-11-21', '2024-11-30', 'pending', 'low', 18, '', '2024-11-21 05:12:15', '2024-11-21 05:12:15', NULL, 19, 19),
(192, 'client', 211, 11, '2024-11-21', '2024-12-05', 'in_progress', 'medium', 25, '', '2024-11-21 05:30:42', '2024-11-21 05:30:42', NULL, 11, 11),
(193, 'client', 121, 11, '2024-11-21', '2024-12-02', 'in_progress', 'medium', 14, '', '2024-11-21 05:33:12', '2024-11-21 05:33:12', NULL, 11, 11),
(194, 'client', 121, 11, '2024-11-21', '2024-12-02', 'in_progress', 'medium', 14, '', '2024-11-21 05:33:17', '2024-11-21 05:33:17', NULL, 11, 11),
(195, 'client', 195, 19, '2024-11-21', '2024-12-21', 'pending', 'low', 18, '', '2024-11-21 05:37:19', '2024-11-21 05:37:19', NULL, 19, 19),
(196, 'client', 104, 11, '2024-11-21', '2024-12-05', 'in_progress', 'medium', 27, '', '2024-11-21 05:40:23', '2024-11-21 05:40:23', NULL, 11, 11),
(197, 'client', 198, 19, '2024-11-21', '2024-12-21', 'pending', 'low', 18, '', '2024-11-21 05:55:18', '2024-11-21 05:55:18', NULL, 19, 19),
(198, 'client', 202, 19, '2024-11-21', '2024-11-30', 'pending', 'low', 18, '', '2024-11-21 05:57:48', '2024-11-21 05:57:48', NULL, 19, 19),
(199, 'client', 203, 19, '2024-11-21', '2024-12-21', 'pending', 'low', 20, 'He wants a credit and at the same time needs to see a tractor performance, so that I gave our existing customer phone number awel in bale ali wereda.', '2024-11-21 06:12:13', '2024-11-21 06:12:13', NULL, 19, 19),
(200, 'client', 353, 6, '2024-11-21', '2024-11-25', 'in_progress', 'high', 16, '', '2024-11-21 06:51:18', '2024-11-21 06:51:18', NULL, 6, 6),
(201, 'client', 370, 6, '2024-11-21', '2024-11-23', 'in_progress', 'high', 19, '', '2024-11-21 09:58:11', '2024-11-21 09:58:11', NULL, 6, 6),
(202, 'client', 315, 19, '2024-11-22', '2024-11-22', 'in_progress', 'medium', 20, 'Last time I gave him an existing customer phone number, but he wants to see the tractor in our stock so that he is on the way to A.A.', '2024-11-21 22:43:49', '2024-11-21 22:43:49', NULL, 19, 19),
(203, 'client', 156, 19, '2024-11-22', '2024-12-22', 'pending', 'low', 23, 'Based on our discussion this customer interest is low but promise me to send a customer.', '2024-11-22 00:10:34', '2024-11-22 00:10:34', NULL, 19, 19),
(204, 'client', 298, 22, '2024-11-22', '2024-11-30', 'in_progress', 'high', 49, '', '2024-11-22 00:54:18', '2024-11-22 00:54:18', NULL, 22, 22),
(205, 'client', 263, 22, '2024-11-22', '2024-11-30', 'in_progress', 'high', 16, '', '2024-11-22 00:56:31', '2024-11-22 00:56:31', NULL, 22, 22),
(206, 'client', 295, 22, '2024-11-22', '2024-11-29', 'in_progress', 'medium', 16, '', '2024-11-22 00:57:32', '2024-11-22 00:57:32', NULL, 22, 22),
(207, 'client', 371, 22, '2024-11-22', '2024-11-30', 'completed', 'high', 49, '', '2024-11-22 01:03:00', '2024-11-22 01:03:00', NULL, 22, 22),
(208, 'client', 372, 22, '2024-11-22', '2024-11-29', 'in_progress', 'high', 16, '', '2024-11-22 01:05:05', '2024-11-22 01:05:05', NULL, 22, 22),
(209, 'client', 374, 22, '2024-11-22', '2024-11-30', 'completed', 'high', 49, '', '2024-11-22 01:12:09', '2024-11-22 01:12:09', NULL, 22, 22),
(210, 'client', 375, 22, '2024-11-22', '2024-11-29', 'completed', 'high', 49, '', '2024-11-22 01:16:50', '2024-11-22 01:16:50', NULL, 22, 22),
(211, 'client', 376, 22, '2024-11-22', '2024-11-29', 'completed', 'high', 49, '', '2024-11-22 01:32:33', '2024-11-22 01:32:33', NULL, 22, 22),
(212, 'client', 377, 22, '2024-11-22', '2024-11-29', 'completed', 'high', 49, '', '2024-11-22 01:35:14', '2024-11-22 01:35:14', NULL, 22, 22),
(213, 'client', 166, 19, '2024-11-22', '2024-12-22', 'pending', 'low', 51, 'He was not answering his phone during my last call.', '2024-11-22 01:40:23', '2024-11-22 01:40:23', NULL, 19, 19),
(214, 'client', 161, 19, '2024-11-22', '2024-12-22', 'pending', 'low', 51, 'She was not answering.', '2024-11-22 01:43:48', '2024-11-22 01:43:48', NULL, 19, 19),
(215, 'client', 159, 19, '2024-11-22', '2024-12-22', 'pending', 'low', 14, 'This phone number was not working.', '2024-11-22 01:51:39', '2024-11-22 01:51:39', NULL, 19, 19),
(216, 'client', 200, 19, '2024-11-22', '2024-12-02', 'pending', 'low', 18, 'I called him on friday (juma) and he was around a mousqe  but we tried to exchange information and he knows some other person with a buying interest.', '2024-11-22 02:04:15', '2024-11-22 02:04:15', NULL, 19, 19),
(217, 'client', 200, 19, '2024-11-22', '2024-12-02', 'pending', 'low', 18, 'I called him on friday (juma) and he was around a mousqe  but we tried to exchange information and he knows some other person with a buying interest.', '2024-11-22 02:04:36', '2024-11-22 02:04:36', NULL, 19, 19),
(218, 'client', 158, 19, '2024-11-22', '2024-12-22', 'pending', 'low', 14, 'His phone was not working.', '2024-11-22 02:09:46', '2024-11-22 02:09:46', NULL, 19, 19),
(219, 'client', 162, 19, '2024-11-22', '2024-12-22', 'pending', 'low', 51, 'Not answering.', '2024-11-22 02:15:44', '2024-11-22 02:15:44', NULL, 19, 19),
(220, 'client', 197, 19, '2024-11-22', '2024-12-22', 'pending', 'low', 49, 'He said currently its harvesting time and postponed his buying plan gor future.', '2024-11-22 02:26:04', '2024-11-22 02:26:04', NULL, 19, 19),
(221, 'client', 229, 19, '2024-11-22', '2024-12-22', 'pending', 'low', 26, 'He had intention to buy a new 90 hp tractor with his friend but suddenly his friend changed his mind.', '2024-11-22 02:33:58', '2024-11-22 02:33:58', NULL, 19, 19),
(222, 'client', 167, 19, '2024-11-22', '2024-12-22', 'pending', 'low', 18, 'He wants to buy a tractor by using a credit.', '2024-11-22 02:41:03', '2024-11-22 02:41:03', NULL, 19, 19),
(223, 'client', 167, 19, '2024-11-22', '2024-12-22', 'pending', 'low', 18, 'He wants to buy a tractor by using a credit.', '2024-11-22 02:41:06', '2024-11-22 02:41:06', NULL, 19, 19),
(224, 'client', 199, 19, '2024-11-22', '2024-11-30', 'pending', 'medium', 18, 'He is a mechanic in adama and maintain a couple of sonalika tractors.Also he knows well about the tractor  and  people with a buying interest.', '2024-11-22 03:29:57', '2024-11-22 03:29:57', NULL, 19, 19),
(225, 'client', 379, 22, '2024-11-22', '2024-11-29', 'in_progress', 'high', 49, '', '2024-11-22 03:40:39', '2024-11-22 03:40:39', NULL, 22, 22),
(226, 'client', 381, 6, '2024-11-22', '2024-11-25', 'in_progress', 'high', 19, '', '2024-11-22 07:40:56', '2024-11-22 07:40:56', NULL, 6, 6),
(227, 'client', 355, 6, '2024-11-22', '2024-11-25', 'in_progress', 'high', 48, '', '2024-11-22 07:41:59', '2024-11-22 07:41:59', NULL, 6, 6),
(228, 'client', 252, 6, '2024-11-22', '2024-11-25', 'in_progress', 'high', 50, 'He want  to send him a proforma to pay by his company name ', '2024-11-22 07:45:49', '2024-11-22 07:45:49', NULL, 6, 6);

-- --------------------------------------------------------

--
-- Table structure for table `tax_rates`
--

CREATE TABLE `tax_rates` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `rate` decimal(13,2) NOT NULL,
  `notes` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tax_rates`
--

INSERT INTO `tax_rates` (`id`, `title`, `rate`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'VAT - 0%', 0.00, '', '2024-10-26 14:02:25', '2024-10-26 14:02:25', NULL),
(2, 'VAT - 15%', 15.00, '', '2024-10-26 14:02:25', '2024-10-26 14:02:25', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `username` varchar(30) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `status_message` varchar(255) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `last_active` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `first_name`, `last_name`, `avatar`, `status`, `status_message`, `active`, `last_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'biniamtek', 'Biniam', 'Debessay', NULL, NULL, NULL, 1, '2024-11-22 19:06:53', '2024-09-24 14:48:14', '2024-10-30 11:55:51', NULL),
(3, 'samark', 'Samuel', 'Arkebe', NULL, NULL, NULL, 1, '2024-11-22 18:57:59', '2024-09-29 14:28:33', '2024-10-30 11:56:03', NULL),
(4, 'johnmammo', 'John', 'Mamo', NULL, NULL, NULL, 1, '2024-10-27 03:19:21', '2024-09-29 14:54:26', '2024-09-29 14:54:26', NULL),
(5, 'yitmengistu', 'Mengistu', 'Yitbarek', NULL, NULL, NULL, 1, '2024-11-22 18:08:05', '2024-09-29 14:56:10', '2024-11-22 17:46:06', NULL),
(6, 'fevenmul', 'Feven', 'Mulualem', NULL, NULL, NULL, 1, '2024-11-22 18:45:55', '2024-10-29 20:15:16', '2024-11-01 10:44:09', NULL),
(7, 'kiros.b', 'Kiros', 'Bokre', NULL, NULL, NULL, 1, '2024-11-22 12:24:50', '2024-10-30 06:43:16', '2024-10-30 06:46:25', NULL),
(8, 'danieltwwelde', 'Daniel', 'Tewelde', NULL, NULL, NULL, 1, '2024-11-20 09:56:36', '2024-10-30 11:49:57', '2024-10-30 11:49:57', NULL),
(9, 'managermqx@tekhaftrading.com', 'Haftom', 'Gebru', NULL, NULL, NULL, 1, NULL, '2024-10-30 11:52:41', '2024-11-22 18:56:43', NULL),
(10, 'binyamget', 'Biniam', 'Getachew', NULL, NULL, NULL, 1, '2024-11-22 15:43:40', '2024-10-30 13:49:03', '2024-10-30 13:49:03', NULL),
(11, 'berugonfa', 'Brhane', 'Gonfa', NULL, NULL, NULL, 1, '2024-11-21 16:45:11', '2024-10-30 13:51:29', '2024-10-30 13:51:29', NULL),
(12, 'abebegeb', 'Abebe', 'Gebretsadik', NULL, NULL, NULL, 1, '2024-11-21 16:35:19', '2024-11-01 12:24:16', '2024-11-01 12:24:16', NULL),
(13, 'yididya.f', 'Yididya', 'Fantahun', NULL, NULL, NULL, 1, '2024-11-22 12:41:56', '2024-11-01 12:59:10', '2024-11-01 13:03:12', NULL),
(14, 'hanaseif', 'Hana', 'Seifu', NULL, NULL, NULL, 1, '2024-11-22 14:48:36', '2024-11-05 11:23:11', '2024-11-05 11:23:11', NULL),
(15, 'dejengebre', 'Dejen', 'Gebreyesus', NULL, NULL, NULL, 1, '2024-11-21 09:37:20', '2024-11-05 11:33:45', '2024-11-05 11:33:45', NULL),
(16, 'merontes', 'Meron', 'Tesfay', NULL, NULL, NULL, 1, '2024-11-21 14:13:01', '2024-11-05 11:42:29', '2024-11-05 11:42:29', NULL),
(17, 'samrawit', 'Samrawit', 'Shemsu', NULL, NULL, NULL, 1, '2024-11-22 12:22:50', '2024-11-05 12:05:06', '2024-11-05 12:05:06', NULL),
(18, 'abrha.gebre', 'Abrha', 'Gebresenbet', NULL, NULL, NULL, 1, '2024-11-22 14:01:12', '2024-11-05 12:19:11', '2024-11-05 12:19:11', NULL),
(19, 'dagimmel', 'Dagim', 'Melese', NULL, NULL, NULL, 1, '2024-11-22 14:52:27', '2024-11-05 12:22:04', '2024-11-05 12:22:04', NULL),
(20, 'legesekisanet', 'Ksanet', 'Legese Abera', NULL, NULL, NULL, 1, '2024-11-07 14:09:46', '2024-11-05 16:41:59', '2024-11-05 16:41:59', NULL),
(21, 'john.yibrah', 'Yohannes', 'Yibrah', NULL, NULL, NULL, 1, '2024-11-22 15:18:38', '2024-11-06 09:03:51', '2024-11-06 09:03:51', NULL),
(22, 'netsanetm', 'Netsanet', 'Manasbot', NULL, NULL, NULL, 1, '2024-11-22 15:39:35', '2024-11-11 12:26:48', '2024-11-11 12:26:48', NULL),
(23, 'gizmanzem', 'Gizman', 'Muhi', NULL, NULL, NULL, 1, '2024-11-21 11:42:52', '2024-11-11 12:37:43', '2024-11-11 12:37:43', NULL),
(24, 'rshanhal', 'Rshan', 'Haleslasia', NULL, NULL, NULL, 1, '2024-11-14 16:44:46', '2024-11-14 14:25:41', '2024-11-14 14:25:41', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `agreements`
--
ALTER TABLE `agreements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `AgreementID` (`id`);

--
-- Indexes for table `auth_groups_users`
--
ALTER TABLE `auth_groups_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `auth_groups_users_user_id_foreign` (`user_id`);

--
-- Indexes for table `auth_identities`
--
ALTER TABLE `auth_identities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `type_secret` (`type`,`secret`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `auth_logins`
--
ALTER TABLE `auth_logins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_type_identifier` (`id_type`,`identifier`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `auth_permissions_users`
--
ALTER TABLE `auth_permissions_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `auth_permissions_users_user_id_foreign` (`user_id`);

--
-- Indexes for table `auth_remember_tokens`
--
ALTER TABLE `auth_remember_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `selector` (`selector`),
  ADD KEY `auth_remember_tokens_user_id_foreign` (`user_id`);

--
-- Indexes for table `auth_token_logins`
--
ALTER TABLE `auth_token_logins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_type_identifier` (`id_type`,`identifier`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cash_register_machine`
--
ALTER TABLE `cash_register_machine`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cash_register_machine_services`
--
ALTER TABLE `cash_register_machine_services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client_contacts`
--
ALTER TABLE `client_contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ClientContactID` (`id`,`userid`,`clientid`,`firstname`,`lastname`);

--
-- Indexes for table `client_item_interests`
--
ALTER TABLE `client_item_interests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `interest_level` (`interest_level`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `title` (`title`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoice_status`
--
ALTER TABLE `invoice_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meta_info`
--
ALTER TABLE `meta_info`
  ADD PRIMARY KEY (`id`),
  ADD KEY `resource_id` (`resource_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `Description` (`description`);

--
-- Indexes for table `payment_status`
--
ALTER TABLE `payment_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_terms`
--
ALTER TABLE `payment_terms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `predefined_feedback`
--
ALTER TABLE `predefined_feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `active` (`active`);

--
-- Indexes for table `qpm_items`
--
ALTER TABLE `qpm_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `qpm_measurements`
--
ALTER TABLE `qpm_measurements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `qpm_item_id` (`qpm_item_id`),
  ADD KEY `department_id` (`department_id`),
  ADD KEY `qpm_metric_id` (`qpm_metric_id`);

--
-- Indexes for table `qpm_metrics`
--
ALTER TABLE `qpm_metrics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `receipts`
--
ALTER TABLE `receipts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `regions`
--
ALTER TABLE `regions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_representatives`
--
ALTER TABLE `sales_representatives`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `status_follow_up`
--
ALTER TABLE `status_follow_up`
  ADD PRIMARY KEY (`id`),
  ADD KEY `entity_type` (`entity_type`),
  ADD KEY `follow_up_date` (`follow_up_date`),
  ADD KEY `entity_id` (`entity_id`);

--
-- Indexes for table `tax_rates`
--
ALTER TABLE `tax_rates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `agreements`
--
ALTER TABLE `agreements`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `auth_groups_users`
--
ALTER TABLE `auth_groups_users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `auth_identities`
--
ALTER TABLE `auth_identities`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `auth_logins`
--
ALTER TABLE `auth_logins`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=703;

--
-- AUTO_INCREMENT for table `auth_permissions_users`
--
ALTER TABLE `auth_permissions_users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `auth_remember_tokens`
--
ALTER TABLE `auth_remember_tokens`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `auth_token_logins`
--
ALTER TABLE `auth_token_logins`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cash_register_machine`
--
ALTER TABLE `cash_register_machine`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=383;

--
-- AUTO_INCREMENT for table `client_contacts`
--
ALTER TABLE `client_contacts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `client_item_interests`
--
ALTER TABLE `client_item_interests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=214;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=895;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_status`
--
ALTER TABLE `invoice_status`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=474;

--
-- AUTO_INCREMENT for table `meta_info`
--
ALTER TABLE `meta_info`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `payment_status`
--
ALTER TABLE `payment_status`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `payment_terms`
--
ALTER TABLE `payment_terms`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `predefined_feedback`
--
ALTER TABLE `predefined_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `qpm_items`
--
ALTER TABLE `qpm_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `qpm_measurements`
--
ALTER TABLE `qpm_measurements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `qpm_metrics`
--
ALTER TABLE `qpm_metrics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `receipts`
--
ALTER TABLE `receipts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `regions`
--
ALTER TABLE `regions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `sales_representatives`
--
ALTER TABLE `sales_representatives`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(9) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `status_follow_up`
--
ALTER TABLE `status_follow_up`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=229;

--
-- AUTO_INCREMENT for table `tax_rates`
--
ALTER TABLE `tax_rates`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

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
