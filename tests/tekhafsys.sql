-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 05, 2024 at 01:29 PM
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
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `auth_groups_users`
--

INSERT INTO `auth_groups_users` (`id`, `user_id`, `group`, `created_at`) VALUES
(1, 1, 'superadmin', '2024-09-24 14:48:14'),
(8, 3, 'superadmin', '2024-09-29 14:30:39'),
(10, 5, 'admin', '2024-09-29 14:56:11'),
(13, 4, 'manager', '2024-10-01 05:34:29');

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
(1, 1, 'email_password', NULL, 'biniamdebessay@gmail.com', '$2y$12$CxmzK1PO5HtIP5x8038oFunb06/qmg4klcGUViJwIySj0st6otDrS', NULL, NULL, 0, '2024-10-05 09:57:34', '2024-09-24 14:48:14', '2024-10-05 09:57:34'),
(3, 3, 'email_password', NULL, 'samuel.arkebe@gmail.com', '$2y$12$PSG.qvjlmek41c0jbOiKWex6cmkGRHzsRX0C7Ko0XTYI7z6cH9mVO', NULL, NULL, 0, '2024-10-05 10:00:09', '2024-09-29 14:28:33', '2024-10-05 10:00:09'),
(4, 4, 'email_password', NULL, 'johnmammo@gmail.com', '$2y$12$9nJQooC4ihJ559akmiCXyuTs8zNPT7NlXKLa2f/TrshL0RZOnpq3C', NULL, NULL, 0, '2024-10-04 17:37:22', '2024-09-29 14:54:27', '2024-10-04 17:37:22'),
(5, 5, 'email_password', NULL, 'mengistuhaile@tekhaf.com', '$2y$12$0MgbU4cAQlboBUdZXrvBle47nEybRY.tyYxiUnapg0DMvpyBA/lCS', NULL, NULL, 0, NULL, '2024-09-29 14:56:11', '2024-09-29 14:56:21');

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
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4;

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
(98, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'email_password', 'samuel.arkebe@gmail.com', 3, '2024-10-05 10:00:09', 1);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4;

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `content`, `excerpt`, `slug`, `category`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Ethio telecom (cwr-ambo) invites all interested eligible bidders by this national competitive bid (ncb) for the procurement of 4wd extended pick up and standard double pick up rental service', '<p class=\"MsoNormal\" align=\"right\">Floating date: As of Sep 05, 2024</p>\r\n<p class=\"MsoNormal\" align=\"right\">Closing date Sep 20, 2024, 12:00 AM, 12: 00 A.M (6:00 local time)</p>\r\n<p class=\"MsoNormal\" align=\"right\">Opening date: Sep 20, 2024, 2:00 P.M, 2: 00P.M (8:00 local time)</p>\r\n<p class=\"MsoNormal\"><strong>Ethio Telecom</strong> (CWR-Ambo) invites all interested eligible Bidders by this National Competitive Bid (NCB) for the procurement of 4WD Extended Pick up and standard Double pick up Rental Service with (RFQ NO 4269734)</p>\r\n<p class=\"MsoNormal\">Interested eligible bidders may obtain further information from Ethio telecom website and inspect the bidding document upon payment of a non-refundable fee of Birr 200.00 birr (Two hundred birr only) in person from Ambo CWR Regional Office, 3rd floor, room No. 306 during Office hours (Monday to Friday).</p>\r\n<p class=\"MsoNormal\">Sealed bids marked as: “of 4WD Extended Pick up and Standard Double pick up Rental Service with (RFQ NO 4269734) and be addressed to: Ethio Telecom CWR Regional Office, Ambo Sourcing and Supply Section 3rd floor Room No.306.</p>\r\n<p class=\"MsoNormal\">* Bid proposal will be closed on Sep 20, 2024, 12:00 AM, 12:00A.M (6:00 local time)</p>\r\n<p class=\"MsoNormal\">* Bids presented by any bidder after the closing date shall not be accepted. Bids received in time and fulfilling the other formalities shall be opened in the presence of interested bidders or their legal representatives on Sep 20, 2024,2:00 P.M, 2:00P.M (8:00 local time) at Ambo, CWR Regional Office 4th floor room number 405.</p>\r\n<p class=\"MsoNormal\">Ethio telecom reserves the right to reject any time all or parts of this bid.</p>\r\n<p class=\"MsoNormal\">1. Bidders are seriously advised to read and comply with the instructions provided in this bidding document.</p>\r\n<p class=\"MsoNormal\">2. Partial bid is not allowed among the projects.</p>\r\n<p class=\"MsoNormal\">3. Types of Cars</p>\r\n<p class=\"MsoNormal\">* 4WD Extended pic up</p>\r\n<p class=\"MsoNormal\">* 4WD Standard Double pick up</p>\r\n<p class=\"MsoNormal\">Eligibility requirements</p>\r\n<p class=\"MsoNormal\">Interested all local bidders are expected to fulfill the Eligibility Requirements stated here below.</p>\r\n<p class=\"MsoNormal\">1. Bid security as required (50,000ETB)</p>\r\n<p class=\"MsoNormal\">2. Bidders should have/present a valid and renewed trade license for the year</p>\r\n<p class=\"MsoNormal\">3. Bidders should produce tax clearance certificate;</p>\r\n<p class=\"MsoNormal\">4. VAT registration Certificate</p>\r\n<p class=\"MsoNormal\">5. Presentation of Commercial and technical offers</p>\r\n<p class=\"MsoNormal\">6. Letter of Authorization to sign the bid offers</p>\r\n<p class=\"MsoNormal\">a) Anti-bribery pledge form</p>\r\n<p class=\"MsoNormal\">b) Compliance statement</p>\r\n<p class=\"MsoNormal\">7. All bids must be accompanied by a bid security which stated in the bidder’s guide/bidding document</p>\r\n<p class=\"MsoNormal\">7.1 The bid bond shall be furnished in one of the following forms only: -</p>\r\n<p class=\"MsoNormal\">CPO Amount: 50,000 ETB</p>\r\n<p class=\"MsoNormal\">a. CPO issued by a recognized domestic bank or</p>\r\n<p class=\"MsoNormal\">b. Unconditional Bank Guarantee issued by reputable domestic bank</p>\r\n<p class=\"MsoNormal\">7.2 The Bank that issues the bond as per 2.1 (b) here above shall unequivocally guarantee to pay the purchaser immediately upon the first written demand of payment. The Purchaser’s written demand of payment shall not be subject to any condition whatsoever.</p>\r\n<p class=\"MsoNormal\">The bond-issuing bank shall clearly incorporate the content stated under Clause 2.2</p>', 'Floating date: As of Sep 05, 2024\nClosing date Sep 20, 2024, 12:00 AM, 12: 00 A.M (6:00 local time)...', 'first-page', 'News', '2024-09-25 06:36:15', '2024-10-05 10:01:33', NULL),
(5, 'Dashen bank invites eligible bidder for the procurement of supply, installation, testing and commissioning of 125 kva ups', '<p class=\"MsoNormal\" align=\"center\">CALL FOR NATIONAL TENDER</p>\r\n<p class=\"MsoNormal\" align=\"center\">Open Tender NO.DBOTO0824/25</p>\r\n<p class=\"MsoNormal\">1. Dashen Bank invites all eligible and interested bidders for procurement of the under listed items.</p>\r\n<table class=\"MsoNormalTable\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">\r\n<tbody>\r\n<tr>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">S.N</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">Description</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">UM</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">Qty</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">Bid Bond Amount in ETB</p>\r\n</td>\r\n</tr>\r\n<tr>\r\n<td valign=\"top\"> </td>\r\n<td colspan=\"4\" valign=\"top\">\r\n<p class=\"MsoNormal\">LOT-V</p>\r\n</td>\r\n</tr>\r\n<tr>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">1</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">Supply, Installation, Testing and Commissioning of 125 KVA UPS</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">SET</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">1</p>\r\n</td>\r\n<td valign=\"top\">\r\n<p class=\"MsoNormal\">400,000.00</p>\r\n</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n<p class=\"MsoNormal\">2. Interested and eligible bidders are invited to purchase and download of the bidding document via https://bids. extratenders.net/bids-shop/dashen-bank-sc/ and via https:// dashen.afrotender.com/ or afrotender.com to access the bidding document by having paid Non-refundable fee ETB 500.00 (Birr Five Hundred only) for each LOT starting from September 23, 2024.</p>\r\n<p class=\"MsoNormal\">3. Copy of renewed Trade License, VAT Registration Certificate and TIN Certificate are required while submitting the bid document.</p>\r\n<p class=\"MsoNormal\">4. Bidders shall be presented as a bid security in the form of unconditional &amp; irrevocable Bank Guarantee or cashier\'s payment order (CPO) or) at least valid for 120 days upon submission of offer. At the same time, the bid validity shall be 90 days.</p>\r\n<p class=\"MsoNormal\">5. Bidders must submit the TECHNICAL and the FINANCIAL OFFER in separate envelopes in duplicate copies labeled as original and copy accompanied by a bid security in an acceptable form as stated in the bidding document.</p>\r\n<p class=\"MsoNormal\">6. The sealed bid document shall be placed in the box prepared for this purpose on October 7, 2024, up to 5:00 PM and at the place mentioned under No. 7 below.</p>\r\n<p class=\"MsoNormal\">7. Bid opening shall be conducted in the presence of the bidder\'s or their legal representative at Dashen Bank Head quarter building, 7th floor, Supply Chain Management Department, meeting hall on October 08, 2024 @ 2:00 PM afternoon.</p>\r\n<p class=\"MsoNormal\">8. Failure to comply with any of the conditions stated above from No. 2 to 6 shall result in automatic rejection.</p>\r\n<p class=\"MsoNormal\">9. The Bank reserves the right to accept or reject the bid either partially or fully.</p>\r\n<p class=\"MsoNormal\">10. For any information you may contact with</p>\r\n<p class=\"MsoNormal\" align=\"center\">Tel no. 011 5-18-03-56 extension 3156/0041/4171 or 4107</p>\r\n<p class=\"MsoNormal\" align=\"center\">E-mail:-masho.negash@dashenbanksc.com or</p>\r\n<p class=\"MsoNormal\" align=\"center\">meseret.lemma@dashenbanksc.com</p>\r\n<p class=\"MsoNormal\" align=\"center\">Dashen Bank S.C</p>\r\n<p class=\"MsoNormal\" align=\"center\">Supply Chain Management Department, 7th Floor</p>\r\n<p class=\"MsoNormal\" align=\"center\">Sudan Street, In front of National Bank Ethiopia</p>\r\n<p class=\"MsoNormal\" align=\"center\">P.O.BOX; 12752</p>\r\n<p class=\"MsoNormal\" align=\"center\">Addis Ababa, Ethiopia</p>\r\n<p class=\"MsoNormal\" align=\"center\">Dashen Bank Always One Step ahead!</p>', 'CALL FOR NATIONAL TENDER\nOpen Tender NO.DBOTO0824/25\n1. Dashen Bank invites all eligible and inter...', 'dashen-bank-invites-eligible-bidder-for-the-procurement-of-supply-installation-testing-and-commissioning-of-125-kva-ups', 'News', '2024-09-25 17:52:21', '2024-10-05 10:01:04', '2024-10-05 10:01:04');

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
(1, 'የሚለካ ግብ  መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ', 'የሚለካ ግብ  መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ', '30.00', '%', 'Monthly', 1, 'defect-rate', '2024-09-27 16:40:16', '2024-09-29 13:58:18', NULL),
(2, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '20.00', '%', 'Monthly', 1, 'ችግር-ፈቺ-ቅድሚያ-የሚሰጠው-መሆኑ', '2024-09-28 16:40:23', '2024-09-29 13:58:31', NULL),
(3, 'የተንጠራራ መሆኑ ', 'የተንጠራራ መሆኑ ', '10.00', '%', 'Monthly', 1, 'የተንጠራራ-መሆኑ', '2024-09-28 16:40:26', '2024-09-29 13:58:58', NULL),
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
  `actual_value` decimal(10,2) NOT NULL,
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
  KEY `department_id` (`department_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `qpm_measurements`
--

INSERT INTO `qpm_measurements` (`id`, `title`, `measurement_date`, `target_value`, `actual_value`, `measurement_unit`, `qpm_metric_id`, `qpm_item_id`, `department_id`, `user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'የሚለካ ግብ  መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-04', '30.00', '28.00', '%', 9, 1, 1, 3, '2024-10-03 13:21:14', '2024-10-04 13:21:14', NULL),
(2, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-04', '20.00', '19.00', '%', 9, 2, 1, 3, '2024-10-03 13:21:14', '2024-10-04 13:21:14', NULL),
(3, 'የተንጠራራ መሆኑ ', '2024-10-04', '10.00', '9.00', '%', 9, 3, 1, 3, '2024-10-03 13:21:14', '2024-10-04 13:21:14', NULL),
(4, 'ደንበኛ ተኮር መሆኑ (የሌሎች ደንበኞች ፍላጎት ያካተተ መሆኑ)', '2024-10-04', '20.00', '19.00', '%', 9, 4, 1, 3, '2024-10-03 13:21:14', '2024-10-04 13:21:14', NULL),
(5, 'በክፍሉ የጋራ አረዳድ የተፈጠረበት መሆኑ', '2024-10-04', '20.00', '20.00', '%', 9, 5, 1, 3, '2024-10-03 13:21:14', '2024-10-04 13:21:14', NULL),
(6, 'የሚለካ ግብ  መቀመጡ (መጠን፤ ጥራት፤ ወጪ፤ ጊዜ)', '2024-10-04', '30.00', '30.00', '%', 9, 1, 2, 3, '2024-10-03 13:21:14', '2024-10-04 13:21:14', NULL),
(7, 'ችግር ፈቺ ቅድሚያ የሚሰጠው መሆኑ', '2024-10-04', '20.00', '20.00', '%', 9, 2, 2, 3, '2024-10-03 13:21:14', '2024-10-04 13:21:14', NULL);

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
(2, '092024', '09', 2024, NULL, '2024-09-30 15:00:41', '2024-09-30 15:00:41', NULL),
(3, '082024', '08', 2024, NULL, '2024-09-30 15:02:45', '2024-09-30 15:04:55', NULL),
(6, '022024', '02', 2024, NULL, '2024-09-30 15:29:45', '2024-09-30 15:29:45', NULL),
(7, '102024', '10', 2024, NULL, '2024-09-30 15:30:03', '2024-09-30 15:30:03', NULL),
(8, '032024', '03', 2024, NULL, '2024-09-30 15:37:17', '2024-09-30 15:37:17', NULL),
(9, '112024', '11', 2024, NULL, '2024-09-30 15:37:27', '2024-10-04 11:11:29', NULL);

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
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4;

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
(32, 'Config\\AuthGroups', 'matrix', 'a:6:{s:10:\"superadmin\";a:44:{i:0;s:12:\"admin.access\";i:1;s:14:\"admin.settings\";i:2;s:11:\"beta.access\";i:3;s:16:\"consent.settings\";i:4;s:18:\"departments.create\";i:5;s:18:\"departments.delete\";i:6;s:16:\"departments.edit\";i:7;s:16:\"departments.list\";i:8;s:20:\"departments.settings\";i:9;s:16:\"departments.view\";i:10;s:11:\"groups.edit\";i:11;s:15:\"groups.settings\";i:12;s:11:\"logs.manage\";i:13;s:9:\"logs.view\";i:14;s:7:\"me.edit\";i:15;s:11:\"me.security\";i:16;s:12:\"pages.create\";i:17;s:12:\"pages.delete\";i:18;s:10:\"pages.edit\";i:19;s:10:\"pages.list\";i:20;s:14:\"pages.settings\";i:21;s:10:\"pages.view\";i:22;s:15:\"qpmitems.create\";i:23;s:15:\"qpmitems.delete\";i:24;s:13:\"qpmitems.edit\";i:25;s:13:\"qpmitems.list\";i:26;s:17:\"qpmitems.settings\";i:27;s:13:\"qpmitems.view\";i:28;s:17:\"qpmmetrics.create\";i:29;s:17:\"qpmmetrics.delete\";i:30;s:15:\"qpmmetrics.edit\";i:31;s:15:\"qpmmetrics.list\";i:32;s:19:\"qpmmetrics.settings\";i:33;s:15:\"qpmmetrics.view\";i:34;s:13:\"recycler.view\";i:35;s:16:\"site.viewOffline\";i:36;s:12:\"users.create\";i:37;s:12:\"users.delete\";i:38;s:10:\"users.edit\";i:39;s:10:\"users.list\";i:40;s:19:\"users.manage-admins\";i:41;s:14:\"users.settings\";i:42;s:10:\"users.view\";i:43;s:16:\"widgets.settings\";}s:5:\"admin\";a:35:{i:0;s:12:\"admin.access\";i:1;s:11:\"beta.access\";i:2;s:16:\"consent.settings\";i:3;s:18:\"departments.create\";i:4;s:18:\"departments.delete\";i:5;s:16:\"departments.edit\";i:6;s:16:\"departments.list\";i:7;s:20:\"departments.settings\";i:8;s:16:\"departments.view\";i:9;s:15:\"groups.settings\";i:10;s:9:\"logs.view\";i:11;s:7:\"me.edit\";i:12;s:11:\"me.security\";i:13;s:12:\"pages.create\";i:14;s:12:\"pages.delete\";i:15;s:10:\"pages.edit\";i:16;s:10:\"pages.list\";i:17;s:14:\"pages.settings\";i:18;s:10:\"pages.view\";i:19;s:15:\"qpmitems.create\";i:20;s:13:\"qpmitems.edit\";i:21;s:13:\"qpmitems.list\";i:22;s:17:\"qpmitems.settings\";i:23;s:13:\"qpmitems.view\";i:24;s:17:\"qpmmetrics.create\";i:25;s:15:\"qpmmetrics.edit\";i:26;s:15:\"qpmmetrics.list\";i:27;s:19:\"qpmmetrics.settings\";i:28;s:15:\"qpmmetrics.view\";i:29;s:12:\"users.create\";i:30;s:12:\"users.delete\";i:31;s:10:\"users.edit\";i:32;s:10:\"users.list\";i:33;s:14:\"users.settings\";i:34;s:16:\"widgets.settings\";}s:9:\"developer\";a:26:{i:0;s:12:\"admin.access\";i:1;s:14:\"admin.settings\";i:2;s:11:\"beta.access\";i:3;s:16:\"consent.settings\";i:4;s:16:\"departments.list\";i:5;s:15:\"groups.settings\";i:6;s:11:\"logs.manage\";i:7;s:9:\"logs.view\";i:8;s:7:\"me.edit\";i:9;s:11:\"me.security\";i:10;s:15:\"qpmitems.create\";i:11;s:13:\"qpmitems.list\";i:12;s:17:\"qpmitems.settings\";i:13;s:13:\"qpmitems.view\";i:14;s:17:\"qpmmetrics.create\";i:15;s:15:\"qpmmetrics.edit\";i:16;s:15:\"qpmmetrics.list\";i:17;s:19:\"qpmmetrics.settings\";i:18;s:15:\"qpmmetrics.view\";i:19;s:13:\"recycler.view\";i:20;s:16:\"site.viewOffline\";i:21;s:12:\"users.create\";i:22;s:10:\"users.edit\";i:23;s:10:\"users.list\";i:24;s:14:\"users.settings\";i:25;s:16:\"widgets.settings\";}s:4:\"user\";a:0:{}s:4:\"beta\";a:1:{i:0;s:11:\"beta.access\";}s:7:\"manager\";a:13:{i:0;s:12:\"admin.access\";i:1;s:16:\"departments.list\";i:2;s:16:\"departments.view\";i:3;s:7:\"me.edit\";i:4;s:11:\"me.security\";i:5;s:15:\"qpmitems.create\";i:6;s:13:\"qpmitems.list\";i:7;s:17:\"qpmitems.settings\";i:8;s:13:\"qpmitems.view\";i:9;s:17:\"qpmmetrics.create\";i:10;s:15:\"qpmmetrics.list\";i:11;s:19:\"qpmmetrics.settings\";i:12;s:15:\"qpmmetrics.view\";}}', 'array', NULL, '2024-09-28 06:53:14', '2024-10-01 10:28:33'),
(33, 'Bonfire\\Widgets\\Config\\Stats', 'Stats_3', '0', 'boolean', NULL, '2024-09-29 14:01:45', '2024-09-29 14:03:55'),
(34, 'Bonfire\\Widgets\\Config\\Stats', 'Charts_7', 'on', 'string', NULL, '2024-09-29 14:01:45', '2024-09-29 14:03:55');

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
(1, 'biniamtek', 'Biniam', 'Debessay', '1_ijDZ2.jpg', NULL, NULL, 1, '2024-10-05 09:59:49', '2024-09-24 14:48:14', '2024-09-28 12:50:57', NULL),
(3, 'samark', 'Samuel', 'Arkebe', '3_dvTpP.jpg', NULL, NULL, 1, '2024-10-05 10:11:22', '2024-09-29 14:28:33', '2024-09-29 14:30:35', NULL),
(4, 'johnmammo', 'John', 'Mamo', NULL, NULL, NULL, 1, '2024-10-04 17:40:56', '2024-09-29 14:54:26', '2024-09-29 14:54:26', NULL),
(5, 'mengistuhaile', 'Mengistu', 'Haile', NULL, NULL, NULL, 1, NULL, '2024-09-29 14:56:10', '2024-09-29 14:56:10', NULL);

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
