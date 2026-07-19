/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.4.12-MariaDB, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: aujcshxx_moni
-- ------------------------------------------------------
-- Server version	11.4.12-MariaDB-cll-lve

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_action_index` (`user_id`,`action`),
  KEY `activity_logs_created_at_index` (`created_at`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=63 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES
(1,NULL,'logout','102.90.103.156','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"time\\\":\\\"2026-07-05 01:56:21\\\"}\"','2026-07-05 05:56:21','2026-07-05 05:56:21'),
(2,NULL,'login','102.90.103.156','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-05 01:56:30\\\"}\"','2026-07-05 05:56:30','2026-07-05 05:56:30'),
(3,NULL,'logout','102.90.103.156','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"time\\\":\\\"2026-07-05 01:58:03\\\"}\"','2026-07-05 05:58:03','2026-07-05 05:58:03'),
(4,NULL,'login','102.90.103.156','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-05 01:59:45\\\"}\"','2026-07-05 05:59:45','2026-07-05 05:59:45'),
(5,NULL,'login','102.90.103.156','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-05 02:13:17\\\"}\"','2026-07-05 06:13:17','2026-07-05 06:13:17'),
(6,NULL,'logout','102.90.103.156','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-05 02:26:19\\\"}\"','2026-07-05 06:26:19','2026-07-05 06:26:19'),
(7,NULL,'login','102.90.103.156','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-05 02:27:03\\\"}\"','2026-07-05 06:27:03','2026-07-05 06:27:03'),
(8,NULL,'logout','102.90.103.156','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-05 02:30:58\\\"}\"','2026-07-05 06:30:58','2026-07-05 06:30:58'),
(9,NULL,'logout','102.90.103.156','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"time\\\":\\\"2026-07-05 02:34:09\\\"}\"','2026-07-05 06:34:09','2026-07-05 06:34:09'),
(10,NULL,'logout','102.90.103.156','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"time\\\":\\\"2026-07-05 02:54:50\\\"}\"','2026-07-05 06:54:50','2026-07-05 06:54:50'),
(11,NULL,'logout','102.90.103.156','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"time\\\":\\\"2026-07-05 03:04:26\\\"}\"','2026-07-05 07:04:26','2026-07-05 07:04:26'),
(12,NULL,'logout','102.90.103.156','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"time\\\":\\\"2026-07-05 03:07:23\\\"}\"','2026-07-05 07:07:23','2026-07-05 07:07:23'),
(13,NULL,'logout','102.90.103.156','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"time\\\":\\\"2026-07-05 03:08:51\\\"}\"','2026-07-05 07:08:51','2026-07-05 07:08:51'),
(14,NULL,'login','102.90.103.156','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-05 03:09:01\\\"}\"','2026-07-05 07:09:01','2026-07-05 07:09:01'),
(15,NULL,'logout','102.90.103.156','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"time\\\":\\\"2026-07-05 03:10:40\\\"}\"','2026-07-05 07:10:40','2026-07-05 07:10:40'),
(16,NULL,'login','102.90.103.156','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-05 03:10:50\\\"}\"','2026-07-05 07:10:50','2026-07-05 07:10:50'),
(17,NULL,'login','102.90.103.156','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-05 03:13:49\\\"}\"','2026-07-05 07:13:49','2026-07-05 07:13:49'),
(18,NULL,'logout','102.90.103.156','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-05 03:41:50\\\"}\"','2026-07-05 07:41:50','2026-07-05 07:41:50'),
(19,NULL,'login','102.90.103.156','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"phone\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-05 03:42:18\\\"}\"','2026-07-05 07:42:18','2026-07-05 07:42:18'),
(20,NULL,'logout','102.90.103.156','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-05 03:42:26\\\"}\"','2026-07-05 07:42:26','2026-07-05 07:42:26'),
(21,NULL,'login','102.90.103.156','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"phone\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-05 03:44:05\\\"}\"','2026-07-05 07:44:05','2026-07-05 07:44:05'),
(22,NULL,'login','102.90.103.156','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"login_method\\\":\\\"phone\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-05 03:54:46\\\"}\"','2026-07-05 07:54:46','2026-07-05 07:54:46'),
(23,NULL,'logout','102.90.116.46','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-05 06:51:26\\\"}\"','2026-07-05 10:51:26','2026-07-05 10:51:26'),
(24,NULL,'login','102.90.116.46','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"phone\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-05 07:05:01\\\"}\"','2026-07-05 11:05:01','2026-07-05 11:05:01'),
(25,NULL,'logout','102.90.116.46','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-05 07:58:21\\\"}\"','2026-07-05 11:58:21','2026-07-05 11:58:21'),
(26,NULL,'login','102.90.116.46','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"phone\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-05 07:58:55\\\"}\"','2026-07-05 11:58:55','2026-07-05 11:58:55'),
(27,NULL,'referral_bonus','102.90.116.46','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"referred_user_id\\\":8,\\\"amount\\\":60,\\\"level\\\":\\\"level1\\\",\\\"percentage\\\":20}\"','2026-07-05 20:15:06','2026-07-05 20:15:06'),
(28,NULL,'referral_bonus','102.90.116.46','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"referred_user_id\\\":9,\\\"amount\\\":60,\\\"level\\\":\\\"level1\\\",\\\"percentage\\\":20}\"','2026-07-05 20:40:47','2026-07-05 20:40:47'),
(29,12,'login','102.90.116.46','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-05 17:50:21\\\"}\"','2026-07-05 21:50:21','2026-07-05 21:50:21'),
(30,12,'logout','102.90.116.46','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-05 18:05:38\\\"}\"','2026-07-05 22:05:38','2026-07-05 22:05:38'),
(31,12,'login','102.90.116.46','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-05 18:06:26\\\"}\"','2026-07-05 22:06:26','2026-07-05 22:06:26'),
(32,12,'logout','102.90.96.24','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-06 11:18:12\\\"}\"','2026-07-06 15:18:12','2026-07-06 15:18:12'),
(33,12,'login','102.90.96.24','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-06 11:57:17\\\"}\"','2026-07-06 15:57:17','2026-07-06 15:57:17'),
(34,12,'logout','102.90.96.24','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-06 16:45:04\\\"}\"','2026-07-06 20:45:04','2026-07-06 20:45:04'),
(35,12,'login','102.90.97.24','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-07 05:54:09\\\"}\"','2026-07-07 09:54:09','2026-07-07 09:54:09'),
(36,12,'logout','102.90.97.24','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-07 10:37:37\\\"}\"','2026-07-07 14:37:37','2026-07-07 14:37:37'),
(37,12,'login','102.90.98.196','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-08 04:46:29\\\"}\"','2026-07-08 08:46:29','2026-07-08 08:46:29'),
(38,13,'login','102.90.98.196','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-08 15:35:05\\\"}\"','2026-07-08 19:35:05','2026-07-08 19:35:05'),
(39,13,'login','102.90.98.196','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-08 15:44:01\\\"}\"','2026-07-08 19:44:01','2026-07-08 19:44:01'),
(40,13,'logout','102.90.98.196','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-08 15:46:52\\\"}\"','2026-07-08 19:46:52','2026-07-08 19:46:52'),
(41,13,'login','102.90.98.196','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-08 15:47:26\\\"}\"','2026-07-08 19:47:26','2026-07-08 19:47:26'),
(42,13,'logout','102.90.98.196','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-08 15:47:35\\\"}\"','2026-07-08 19:47:35','2026-07-08 19:47:35'),
(43,NULL,'logout','102.90.98.196','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-08 15:48:21\\\"}\"','2026-07-08 19:48:21','2026-07-08 19:48:21'),
(44,13,'login','102.90.98.196','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-08 15:48:35\\\"}\"','2026-07-08 19:48:35','2026-07-08 19:48:35'),
(45,13,'logout','102.90.98.196','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-08 15:48:46\\\"}\"','2026-07-08 19:48:46','2026-07-08 19:48:46'),
(46,NULL,'login','102.90.98.196','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-08 15:49:43\\\"}\"','2026-07-08 19:49:43','2026-07-08 19:49:43'),
(47,NULL,'logout','102.90.98.196','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-08 15:50:06\\\"}\"','2026-07-08 19:50:06','2026-07-08 19:50:06'),
(48,13,'login','102.90.98.196','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-08 15:50:25\\\"}\"','2026-07-08 19:50:25','2026-07-08 19:50:25'),
(49,12,'logout','102.90.116.193','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"time\\\":\\\"2026-07-09 13:09:15\\\"}\"','2026-07-09 17:09:15','2026-07-09 17:09:15'),
(50,12,'login','102.90.116.193','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-09 13:25:40\\\"}\"','2026-07-09 17:25:40','2026-07-09 17:25:40'),
(51,12,'logout','102.90.116.193','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"time\\\":\\\"2026-07-09 13:26:05\\\"}\"','2026-07-09 17:26:05','2026-07-09 17:26:05'),
(52,12,'logout','102.90.116.193','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-09 13:29:26\\\"}\"','2026-07-09 17:29:26','2026-07-09 17:29:26'),
(53,12,'login','102.90.116.193','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-09 13:40:25\\\"}\"','2026-07-09 17:40:25','2026-07-09 17:40:25'),
(54,12,'logout','102.90.116.193','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-09 13:42:07\\\"}\"','2026-07-09 17:42:07','2026-07-09 17:42:07'),
(55,12,'logout','102.90.116.193','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"time\\\":\\\"2026-07-09 13:42:16\\\"}\"','2026-07-09 17:42:16','2026-07-09 17:42:16'),
(56,12,'login','102.90.116.193','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-09 13:56:12\\\"}\"','2026-07-09 17:56:12','2026-07-09 17:56:12'),
(57,12,'login','102.90.116.193','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-09 14:41:43\\\"}\"','2026-07-09 18:41:43','2026-07-09 18:41:43'),
(58,12,'logout','102.90.102.187','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"time\\\":\\\"2026-07-09 20:11:01\\\"}\"','2026-07-10 00:11:01','2026-07-10 00:11:01'),
(59,12,'login','102.90.102.187','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Mobile Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-09 21:13:55\\\"}\"','2026-07-10 01:13:55','2026-07-10 01:13:55'),
(60,12,'login','102.90.102.207','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-10 11:12:34\\\"}\"','2026-07-10 15:12:34','2026-07-10 15:12:34'),
(61,12,'logout','102.90.97.191','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"time\\\":\\\"2026-07-10 15:38:10\\\"}\"','2026-07-10 19:38:10','2026-07-10 19:38:10'),
(62,12,'login','102.90.97.191','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','\"{\\\"login_method\\\":\\\"email\\\",\\\"location\\\":\\\"Port Harcourt, Rivers State, Nigeria\\\",\\\"time\\\":\\\"2026-07-10 15:39:39\\\"}\"','2026-07-10 19:39:39','2026-07-10 19:39:39');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admins` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','admin','manager') NOT NULL DEFAULT 'admin',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `phone` varchar(255) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `two_factor_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `two_factor_code` varchar(255) DEFAULT NULL,
  `two_factor_expires_at` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `last_login_ip` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_email_unique` (`email`),
  KEY `admins_email_index` (`email`),
  KEY `admins_role_index` (`role`),
  KEY `admins_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES
(1,'Super Admin','admin@monnified.com','$2y$12$yHmJeoWwY.it1sEJk9gjV.S3MVsFWee.T/.0pUtrDxkG.PtGPx3Dm','super_admin',1,NULL,NULL,0,NULL,NULL,'2026-07-10 19:39:57','102.90.97.191',NULL,'2026-07-09 20:48:18','2026-07-10 19:39:57'),
(2,'Celestine Eze','ceze46321@gmail.com','$2y$12$6q4FYr5KGz3ovUHWnXhvC.HtWP0r2zwnE7R.qUsslOTIAb04LSCY.','super_admin',1,'09021802484',NULL,0,NULL,NULL,NULL,NULL,NULL,'2026-07-10 01:09:53','2026-07-10 01:09:53');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `investment_packages`
--

DROP TABLE IF EXISTS `investment_packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `investment_packages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `daily_return` decimal(15,2) NOT NULL,
  `duration_days` int(11) NOT NULL DEFAULT 60,
  `total_return` decimal(15,2) NOT NULL,
  `min_deposit` decimal(15,2) NOT NULL,
  `min_withdrawal` decimal(15,2) NOT NULL,
  `withdrawal_charge` decimal(5,2) NOT NULL DEFAULT 15.00,
  `welcome_bonus` decimal(15,2) NOT NULL DEFAULT 1000.00,
  `referral_bonus_level1` decimal(5,2) NOT NULL DEFAULT 20.00,
  `referral_bonus_level2` decimal(5,2) NOT NULL DEFAULT 2.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `max_purchases` int(11) NOT NULL DEFAULT 5,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `investment_packages_slug_unique` (`slug`),
  KEY `investment_packages_is_active_index` (`is_active`),
  KEY `investment_packages_slug_index` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `investment_packages`
--

LOCK TABLES `investment_packages` WRITE;
/*!40000 ALTER TABLE `investment_packages` DISABLE KEYS */;
INSERT INTO `investment_packages` VALUES
(1,'Monni Starter','monni-starter',3000.00,1050.00,60,63000.00,3000.00,1000.00,15.00,1000.00,20.00,2.00,1,1,3,'2026-07-10 15:51:11','2026-07-10 19:40:18'),
(2,'Monni Basic','monni-basic',5000.00,1750.00,60,105000.00,5000.00,1000.00,15.00,1000.00,20.00,2.00,1,2,5,'2026-07-10 15:51:11','2026-07-10 15:51:11'),
(3,'Monni Silver','monni-silver',10000.00,3500.00,60,210000.00,10000.00,1000.00,15.00,1000.00,20.00,2.00,1,3,5,'2026-07-10 15:51:11','2026-07-10 15:51:11'),
(4,'Monni Gold','monni-gold',15000.00,5250.00,60,315000.00,15000.00,1000.00,15.00,1000.00,20.00,2.00,1,4,5,'2026-07-10 15:51:11','2026-07-10 15:51:11'),
(5,'Monni Platinum','monni-platinum',20000.00,7000.00,60,420000.00,20000.00,1000.00,15.00,1000.00,20.00,2.00,1,5,5,'2026-07-10 15:51:11','2026-07-10 15:51:11'),
(6,'Monni Diamond','monni-diamond',30000.00,10500.00,60,630000.00,30000.00,1000.00,15.00,1000.00,20.00,2.00,1,6,5,'2026-07-10 15:51:11','2026-07-10 15:51:11'),
(7,'Monni Premium','monni-premium',50000.00,17500.00,60,1050000.00,50000.00,1000.00,15.00,1000.00,20.00,2.00,1,7,5,'2026-07-10 15:51:11','2026-07-10 15:51:11'),
(8,'Monni Executive','monni-executive',80000.00,28000.00,60,1680000.00,80000.00,1000.00,15.00,1000.00,20.00,2.00,1,8,5,'2026-07-10 15:51:11','2026-07-10 15:51:11'),
(9,'Monni Elite','monni-elite',100000.00,35000.00,60,2100000.00,100000.00,1000.00,15.00,1000.00,20.00,2.00,1,9,5,'2026-07-10 15:51:11','2026-07-10 15:51:11'),
(10,'Monni Investor','monni-investor',200000.00,70000.00,60,4200000.00,200000.00,1000.00,15.00,1000.00,20.00,2.00,1,10,5,'2026-07-10 15:51:11','2026-07-10 15:51:11'),
(11,'Monni Wealth Builder','monni-wealth-builder',500000.00,105000.00,60,6300000.00,500000.00,1000.00,15.00,1000.00,20.00,2.00,1,11,5,'2026-07-10 15:51:11','2026-07-10 15:51:11'),
(12,'Monni Wealth Creator','monni-wealth-creator',500000.00,175000.00,60,10500000.00,500000.00,1000.00,15.00,1000.00,20.00,2.00,1,12,5,'2026-07-10 15:51:11','2026-07-10 15:51:11'),
(13,'Monni Legacy','monni-legacy',1000000.00,350000.00,60,21000000.00,1000000.00,1000.00,15.00,1000.00,20.00,2.00,1,13,5,'2026-07-10 15:51:11','2026-07-10 15:51:11');
/*!40000 ALTER TABLE `investment_packages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'2026_07_04_104135_create_users_table',1),
(2,'2026_07_04_104136_create_transactions_table',2),
(3,'2019_12_14_000001_create_personal_access_tokens_table',3),
(4,'2026_07_04_103213_create_investment_packages_table',3),
(5,'2026_07_04_103213_create_user_investments_table',3),
(6,'2026_07_04_103213_create_user_profiles_table',3),
(7,'2026_07_04_103214_create_activity_logs_table',4),
(8,'2026_07_04_103214_create_notifications_table',4),
(9,'2026_07_04_103214_create_referral_earnings_table',4),
(10,'2026_07_04_103214_create_team_rewards_table',4),
(11,'2026_07_04_103214_create_withdrawal_requests_table',4),
(12,'2026_07_04_113159_recreate_users_table',5),
(13,'2026_07_04_113915_update_transactions_table_add_user_id',6),
(14,'2026_07_04_114838_recreate_transactions_table',7),
(15,'2026_07_05_010344_add_level3_to_referral_earnings',8),
(16,'2026_07_05_024241_create_password_reset_tokens_table',9),
(17,'2026_07_05_124005_add_bank_details_to_users_table',10),
(18,'2026_07_05_150745_add_investment_limits_to_users_table',11),
(19,'2026_07_05_151137_create_tasks_table',11),
(20,'2026_07_06_035400_update_withdrawal_status_enum',12),
(21,'2026_07_09_162837_create_admins_table',13),
(22,'2026_07_09_171317_add_polymorphic_columns_to_transactions_table',14),
(23,'2026_07_09_174252_add_refund_to_transactions_type_enum',15),
(24,'2026_07_09_174335_add_disbursed_to_withdrawal_requests_status_enum',15),
(25,'2026_07_10_115035_add_max_purchases_to_investment_packages_table',16),
(26,'2026_07_10_115241_update_transactions_type_enum',17);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'general',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_user_id_is_read_index` (`user_id`,`is_read`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=110 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES
(60,12,'Welcome to Monnified! 🎉','You have received ₦300 welcome bonus added to your earnings. Start investing to earn daily returns!','welcome',0,'\"{\\\"bonus_amount\\\":300}\"','2026-07-05 21:45:11','2026-07-05 21:45:11'),
(61,12,'Deposit Successful! 💰','Your deposit of ₦4,000.00 has been credited to your wallet.','deposit',1,'\"{\\\"amount\\\":\\\"4000.00\\\",\\\"transaction_id\\\":\\\"DEP-OFW87WADFA\\\"}\"','2026-07-05 21:46:10','2026-07-08 20:29:08'),
(62,12,'Investment Successful! 🎉','You invested ₦3,000.00 in Monni Starter. First earning of ₦1,050.00 credited!','investment',0,'\"{\\\"package_id\\\":1,\\\"investment_id\\\":12,\\\"amount\\\":\\\"3000.00\\\"}\"','2026-07-05 21:47:21','2026-07-05 21:47:21'),
(63,12,'Withdrawal Request Submitted 💰','Your withdrawal request of ₦850.00 has been submitted.','withdrawal',0,'\"{\\\"amount\\\":850,\\\"request_id\\\":9}\"','2026-07-06 03:31:23','2026-07-06 03:31:23'),
(64,12,'Deposit Successful 💰','Your deposit of ₦5,000.00 has been credited to your wallet.','deposit',0,'\"{\\\"amount\\\":5000,\\\"transaction_id\\\":\\\"DEP-T4XEUICGFX\\\"}\"','2026-07-06 08:39:41','2026-07-06 08:39:41'),
(65,12,'Investment Successful! 🎉','You invested ₦3,000.00 in Monni Starter. First earning of ₦1,050.00 credited instantly!','investment',1,'\"{\\\"package_id\\\":1,\\\"investment_id\\\":13,\\\"amount\\\":\\\"3000.00\\\",\\\"first_earning\\\":\\\"1050.00\\\"}\"','2026-07-06 09:06:54','2026-07-06 09:28:09'),
(66,12,'Bank Details Updated 🏦','Your bank details have been updated successfully.','profile',1,'\"{\\\"updated_at\\\":\\\"2026-07-06T05:08:27.391781Z\\\"}\"','2026-07-06 09:08:27','2026-07-06 09:27:34'),
(67,12,'Bank Details Updated 🏦','Your bank details have been updated successfully.','profile',1,'\"{\\\"updated_at\\\":\\\"2026-07-06T05:12:58.543474Z\\\"}\"','2026-07-06 09:12:58','2026-07-06 09:39:32'),
(68,12,'Withdrawal Requested 🏦','Your withdrawal of ₦850.00 has been requested. It will be processed at midnight.','withdrawal',1,'\"{\\\"amount\\\":850,\\\"bank\\\":\\\"Fcmb\\\",\\\"request_id\\\":10}\"','2026-07-06 09:13:29','2026-07-06 09:28:23'),
(69,12,'Bank Details Updated 🏦','Your bank details have been updated successfully.','profile',1,'\"{\\\"updated_at\\\":\\\"2026-07-06T05:22:21.184249Z\\\"}\"','2026-07-06 09:22:21','2026-07-06 09:25:28'),
(70,12,'Investment Successful! 🎉','You invested ₦3,000.00 in Monni Starter. First earning of ₦1,050.00 credited instantly!','investment',1,'\"{\\\"package_id\\\":1,\\\"investment_id\\\":14,\\\"amount\\\":\\\"3000.00\\\",\\\"first_earning\\\":\\\"1050.00\\\"}\"','2026-07-06 13:57:10','2026-07-06 13:58:20'),
(71,12,'Bank Details Updated 🏦','Your bank details have been updated successfully.','profile',1,'\"{\\\"updated_at\\\":\\\"2026-07-06T11:16:31.150077Z\\\"}\"','2026-07-06 15:16:31','2026-07-06 20:44:03'),
(72,12,'Withdrawal Requested 🏦','Your withdrawal of ₦1,700.00 has been requested. It will be processed at midnight.','withdrawal',0,'\"{\\\"amount\\\":1700,\\\"bank\\\":\\\"Fcmb\\\",\\\"request_id\\\":11}\"','2026-07-08 19:23:31','2026-07-08 19:23:31'),
(73,12,'Investment Successful! 🎉','You invested ₦3,000.00 in Monni Starter. First earning of ₦1,050.00 credited instantly!','investment',0,'\"{\\\"package_id\\\":1,\\\"investment_id\\\":15,\\\"amount\\\":\\\"3000.00\\\",\\\"first_earning\\\":\\\"1050.00\\\"}\"','2026-07-08 19:24:33','2026-07-08 19:24:33'),
(74,13,'Welcome to Monnified! 🎉','You have received ₦300 welcome bonus added to your earnings. Start investing to earn daily returns!','welcome',1,'\"{\\\"bonus_amount\\\":300}\"','2026-07-08 19:32:51','2026-07-08 19:33:46'),
(75,13,'Deposit Successful! 💰','Your deposit of ₦5,000.00 has been credited to your wallet.','deposit',0,'\"{\\\"amount\\\":\\\"5000.00\\\",\\\"transaction_id\\\":\\\"DEP-V1M7CFC6J3\\\"}\"','2026-07-08 19:35:19','2026-07-08 19:35:19'),
(76,12,'Referral Bonus Received! 🎉','You received ₦60.00 as Level 1 (20%) referral bonus from Celestine Eze for their first deposit.','referral_bonus',0,'\"{\\\"amount\\\":60,\\\"referred_user\\\":\\\"Celestine Eze\\\",\\\"level\\\":\\\"Level 1 (20%)\\\"}\"','2026-07-08 19:35:19','2026-07-08 19:35:19'),
(77,12,'Bank Details Updated 🏦','Your bank details have been updated successfully.','profile',0,'\"{\\\"updated_at\\\":\\\"2026-07-08T15:42:57.128942Z\\\"}\"','2026-07-08 19:42:57','2026-07-08 19:42:57'),
(78,12,'Referral Bonus! 🎉','You earned ₦600.00 as Level1 referral commission from Celestine Eze\'s investment.','referral_bonus',0,'\"{\\\"amount\\\":600,\\\"level\\\":\\\"level1\\\",\\\"percentage\\\":20,\\\"investment_id\\\":16}\"','2026-07-08 19:45:15','2026-07-08 19:45:15'),
(79,13,'Investment Successful! 🎉','You invested ₦3,000.00 in Monni Starter. First earning of ₦1,050.00 credited instantly!','investment',0,'\"{\\\"package_id\\\":1,\\\"investment_id\\\":16,\\\"amount\\\":\\\"3000.00\\\",\\\"first_earning\\\":\\\"1050.00\\\"}\"','2026-07-08 19:45:15','2026-07-08 19:45:15'),
(82,13,'Referral Bonus Received! 🎉','You received ₦60.00 as Level 1 (20%) referral bonus from Celestine Eze for their first deposit.','referral_bonus',0,'\"{\\\"amount\\\":60,\\\"referred_user\\\":\\\"Celestine Eze\\\",\\\"level\\\":\\\"Level 1 (20%)\\\"}\"','2026-07-08 19:49:59','2026-07-08 19:49:59'),
(83,12,'Deposit Successful! 💰','Your deposit of ₦4,000.00 has been credited to your wallet.','deposit',0,'\"{\\\"amount\\\":\\\"4000.00\\\",\\\"transaction_id\\\":\\\"DEP-A9TZRZTNSQ\\\"}\"','2026-07-08 20:13:59','2026-07-08 20:13:59'),
(84,12,'Investment Successful! 🎉','You invested ₦3,000.00 in Monni Starter. First earning of ₦1,050.00 credited instantly!','investment',1,'\"{\\\"package_id\\\":1,\\\"investment_id\\\":17,\\\"amount\\\":\\\"3000.00\\\",\\\"first_earning\\\":\\\"1050.00\\\"}\"','2026-07-08 20:14:29','2026-07-08 20:39:46'),
(85,12,'Investment Successful! 🎉','You invested ₦5,000.00 in Monni Basic. First earning of ₦1,750.00 credited instantly!','investment',0,'\"{\\\"package_id\\\":2,\\\"investment_id\\\":18,\\\"amount\\\":\\\"5000.00\\\",\\\"first_earning\\\":\\\"1750.00\\\"}\"','2026-07-08 20:40:48','2026-07-08 20:40:48'),
(86,12,'Bank Details Updated 🏦','Your bank details have been updated successfully.','profile',0,'\"{\\\"updated_at\\\":\\\"2026-07-09T13:41:33.681071Z\\\"}\"','2026-07-09 17:41:33','2026-07-09 17:41:33'),
(87,12,'Withdrawal Completed ✅','Your withdrawal of ₦1,700.00 has been disbursed to your bank account.','withdrawal',0,'\"{\\\"withdrawal_id\\\":11,\\\"amount\\\":\\\"1700.00\\\"}\"','2026-07-09 21:46:00','2026-07-09 21:46:00'),
(88,12,'Withdrawal Rejected ❌','Your withdrawal of ₦1,000.00 has been rejected. Reason: nothing','withdrawal',0,'\"{\\\"withdrawal_id\\\":10,\\\"amount\\\":\\\"1000.00\\\",\\\"reason\\\":\\\"nothing\\\"}\"','2026-07-09 21:46:30','2026-07-09 21:46:30'),
(89,15,'Welcome to Monnified! 🎉','You have received ₦300 welcome bonus added to your earnings. Start investing to earn daily returns!','welcome',0,'\"{\\\"bonus_amount\\\":300}\"','2026-07-10 11:01:28','2026-07-10 11:01:28'),
(90,15,'Deposit Successful! 💰','Your deposit of ₦5,000.00 has been credited to your wallet.','deposit',0,'\"{\\\"amount\\\":\\\"5000.00\\\",\\\"transaction_id\\\":\\\"DEP-XWUPEQM9PF\\\"}\"','2026-07-10 11:01:50','2026-07-10 11:01:50'),
(91,12,'Referral Bonus Received! 🎉','You received ₦60.00 as Level 1 (20%) referral bonus from Celestine Eze for their first deposit.','referral_bonus',0,'\"{\\\"amount\\\":60,\\\"referred_user\\\":\\\"Celestine Eze\\\",\\\"level\\\":\\\"Level 1 (20%)\\\"}\"','2026-07-10 11:01:50','2026-07-10 11:01:50'),
(92,12,'Task Reward Claimed! 🎉','You claimed ₦500.00 for completing \"Invite 2 Persons\".','task_reward',0,'\"{\\\"task_id\\\":1,\\\"amount\\\":\\\"500.00\\\"}\"','2026-07-10 15:57:50','2026-07-10 15:57:50'),
(93,12,'Deposit Successful! 💰','Your deposit of ₦5,000.00 has been credited to your wallet.','deposit',0,'\"{\\\"amount\\\":\\\"5000.00\\\",\\\"transaction_id\\\":\\\"DEP-PDJRRILS8G\\\"}\"','2026-07-10 16:16:19','2026-07-10 16:16:19'),
(94,12,'Deposit Successful! 💰','Your deposit of ₦3,600.00 has been credited to your wallet.','deposit',0,'\"{\\\"amount\\\":\\\"3600.00\\\",\\\"transaction_id\\\":\\\"DEP-RALSEOMWXK\\\"}\"','2026-07-10 16:22:17','2026-07-10 16:22:17'),
(95,12,'Deposit Successful! 💰','Your deposit of ₦3,600.00 has been credited to your wallet.','deposit',0,'\"{\\\"amount\\\":\\\"3600.00\\\",\\\"transaction_id\\\":\\\"DEP-6VBTLLOP16\\\"}\"','2026-07-10 16:30:32','2026-07-10 16:30:32'),
(96,12,'Deposit Successful! 💰','Your deposit of ₦4,000.00 has been credited to your wallet.','deposit',0,'\"{\\\"amount\\\":\\\"4000.00\\\",\\\"transaction_id\\\":\\\"DEP-RTRMOHC7AD\\\"}\"','2026-07-10 16:38:48','2026-07-10 16:38:48'),
(97,12,'Deposit Successful! 💰','Your deposit of ₦3,600.00 has been credited to your wallet.','deposit',0,'\"{\\\"amount\\\":\\\"3600.00\\\",\\\"transaction_id\\\":\\\"DEP-JQRVNRQFRP\\\"}\"','2026-07-10 16:41:10','2026-07-10 16:41:10'),
(98,12,'Withdrawal Requested 🏦','Your withdrawal of ₦3,400.00 has been requested. It will be processed at midnight.','withdrawal',0,'\"{\\\"amount\\\":3400,\\\"bank\\\":\\\"Fcmb\\\",\\\"request_id\\\":12}\"','2026-07-10 16:47:54','2026-07-10 16:47:54'),
(99,12,'Withdrawal Requested 🏦','Your withdrawal of ₦850.00 has been requested. It will be processed at midnight.','withdrawal',0,'\"{\\\"amount\\\":850,\\\"bank\\\":\\\"Fcmb\\\",\\\"request_id\\\":13}\"','2026-07-10 16:48:50','2026-07-10 16:48:50'),
(100,12,'Withdrawal Requested 🏦','Your withdrawal of ₦850.00 has been requested. It will be processed at midnight.','withdrawal',0,'\"{\\\"amount\\\":850,\\\"bank\\\":\\\"Fcmb\\\",\\\"request_id\\\":14}\"','2026-07-10 16:49:30','2026-07-10 16:49:30'),
(101,12,'Investment Successful! 🎉','You invested ₦5,000.00 in Monni Basic. First earning of ₦1,750.00 credited instantly!','investment',0,'\"{\\\"package_id\\\":2,\\\"investment_id\\\":19,\\\"amount\\\":\\\"5000.00\\\",\\\"first_earning\\\":\\\"1750.00\\\"}\"','2026-07-10 16:54:38','2026-07-10 16:54:38'),
(102,12,'Investment Successful! 🎉','You invested ₦5,000.00 in Monni Basic. First earning of ₦1,750.00 credited instantly!','investment',0,'\"{\\\"package_id\\\":2,\\\"investment_id\\\":20,\\\"amount\\\":\\\"5000.00\\\",\\\"first_earning\\\":\\\"1750.00\\\"}\"','2026-07-10 16:57:27','2026-07-10 16:57:27'),
(103,12,'Withdrawal Rejected ❌','Your withdrawal of ₦1,000.00 has been rejected. Reason: Network error','withdrawal',1,'\"{\\\"withdrawal_id\\\":14,\\\"amount\\\":\\\"1000.00\\\",\\\"reason\\\":\\\"Network error\\\"}\"','2026-07-10 17:07:42','2026-07-10 17:08:48'),
(104,12,'Withdrawal Requested 🏦','Your withdrawal of ₦2,550.00 has been requested. It will be processed at midnight.','withdrawal',0,'\"{\\\"amount\\\":2550,\\\"bank\\\":\\\"Fcmb\\\",\\\"request_id\\\":15}\"','2026-07-10 18:04:31','2026-07-10 18:04:31'),
(105,12,'Deposit Successful! 💰','Your deposit of ₦3,800.00 has been credited to your wallet.','deposit',0,'\"{\\\"amount\\\":\\\"3800.00\\\",\\\"transaction_id\\\":\\\"DEP-JNCU79DZDF\\\"}\"','2026-07-10 18:05:02','2026-07-10 18:05:02'),
(106,12,'Investment Successful! 🎉','You invested ₦5,000.00 in Monni Basic. First earning of ₦1,750.00 credited instantly!','investment',0,'\"{\\\"package_id\\\":2,\\\"investment_id\\\":21,\\\"amount\\\":\\\"5000.00\\\",\\\"first_earning\\\":\\\"1750.00\\\"}\"','2026-07-10 18:05:22','2026-07-10 18:05:22'),
(107,12,'Withdrawal Requested 🏦','Your withdrawal of ₦850.00 has been requested. It will be processed at midnight.','withdrawal',0,'\"{\\\"amount\\\":850,\\\"bank\\\":\\\"Fcmb\\\",\\\"request_id\\\":16}\"','2026-07-10 19:35:17','2026-07-10 19:35:17'),
(108,12,'Investment Successful! 🎉','You invested ₦5,000.00 in Monni Basic. First earning of ₦1,750.00 credited instantly!','investment',0,'\"{\\\"package_id\\\":2,\\\"investment_id\\\":22,\\\"amount\\\":\\\"5000.00\\\",\\\"first_earning\\\":\\\"1750.00\\\"}\"','2026-07-10 19:35:38','2026-07-10 19:35:38'),
(109,12,'Deposit Successful! 💰','Your deposit of ₦4,000.00 has been credited to your wallet.','deposit',0,'\"{\\\"amount\\\":\\\"4000.00\\\",\\\"transaction_id\\\":\\\"DEP-J0GBJRLVKM\\\"}\"','2026-07-10 19:36:06','2026-07-10 19:36:06');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `referral_earnings`
--

DROP TABLE IF EXISTS `referral_earnings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `referral_earnings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `referred_user_id` bigint(20) unsigned NOT NULL,
  `investment_id` bigint(20) unsigned DEFAULT NULL,
  `level` enum('level1','level2','level3') NOT NULL,
  `percentage` decimal(5,2) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `status` enum('pending','credited','failed') NOT NULL DEFAULT 'pending',
  `credited_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `referral_earnings_referred_user_id_foreign` (`referred_user_id`),
  KEY `referral_earnings_investment_id_foreign` (`investment_id`),
  KEY `referral_earnings_user_id_level_index` (`user_id`,`level`),
  KEY `referral_earnings_status_index` (`status`),
  CONSTRAINT `referral_earnings_investment_id_foreign` FOREIGN KEY (`investment_id`) REFERENCES `user_investments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `referral_earnings_referred_user_id_foreign` FOREIGN KEY (`referred_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `referral_earnings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `referral_earnings`
--

LOCK TABLES `referral_earnings` WRITE;
/*!40000 ALTER TABLE `referral_earnings` DISABLE KEYS */;
INSERT INTO `referral_earnings` VALUES
(14,12,13,NULL,'level1',20.00,60.00,'credited','2026-07-08 19:35:19','2026-07-08 19:35:19','2026-07-08 19:35:19'),
(15,12,13,16,'level1',20.00,600.00,'credited','2026-07-08 19:45:15','2026-07-08 19:45:15','2026-07-08 19:45:15'),
(17,12,15,NULL,'level1',20.00,60.00,'credited','2026-07-10 11:01:50','2026-07-10 11:01:50','2026-07-10 11:01:50');
/*!40000 ALTER TABLE `referral_earnings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tasks`
--

DROP TABLE IF EXISTS `tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tasks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'referral',
  `target_count` int(11) NOT NULL,
  `reward_amount` decimal(15,2) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tasks`
--

LOCK TABLES `tasks` WRITE;
/*!40000 ALTER TABLE `tasks` DISABLE KEYS */;
INSERT INTO `tasks` VALUES
(1,'Invite 2 Persons','Get 2 referrals to make their first deposit','referral',2,500.00,'👥',1,1,'2026-07-05 21:29:01','2026-07-05 21:29:01'),
(2,'Invite 5 Persons','Get 5 referrals to make their first deposit','referral',5,3000.00,'👥',1,2,'2026-07-05 21:29:01','2026-07-05 21:29:01'),
(3,'Invite 10 Persons','Get 10 referrals to make their first deposit','referral',10,8000.00,'👥',1,3,'2026-07-05 21:29:01','2026-07-05 21:29:01'),
(4,'Invite 30 Persons','Get 30 referrals to make their first deposit','referral',30,12000.00,'👥',1,4,'2026-07-05 21:29:01','2026-07-05 21:29:01'),
(5,'Invite 45 Persons','Get 45 referrals to make their first deposit','referral',45,20000.00,'👥',1,5,'2026-07-05 21:29:01','2026-07-05 21:29:01'),
(6,'Invite 60 Persons','Get 60 referrals to make their first deposit','referral',60,28000.00,'👥',1,6,'2026-07-05 21:29:01','2026-07-05 21:29:01'),
(7,'Invite 80 Persons','Get 80 referrals to make their first deposit','referral',80,40000.00,'👥',1,7,'2026-07-05 21:29:01','2026-07-05 21:29:01');
/*!40000 ALTER TABLE `tasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `team_rewards`
--

DROP TABLE IF EXISTS `team_rewards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `team_rewards` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `level` int(11) NOT NULL,
  `members_count` int(11) NOT NULL,
  `reward_amount` decimal(15,2) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('pending','credited','failed') NOT NULL DEFAULT 'pending',
  `credited_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `team_rewards_user_id_level_index` (`user_id`,`level`),
  CONSTRAINT `team_rewards_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `team_rewards`
--

LOCK TABLES `team_rewards` WRITE;
/*!40000 ALTER TABLE `team_rewards` DISABLE KEYS */;
/*!40000 ALTER TABLE `team_rewards` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `investment_id` bigint(20) unsigned DEFAULT NULL,
  `transaction_id` varchar(255) NOT NULL,
  `type` enum('deposit','withdrawal','investment','daily_earning','referral_bonus','welcome_bonus','team_bonus','investment_completed','refund','adjustment','task_reward') NOT NULL,
  `status` enum('pending','processing','completed','failed','cancelled') NOT NULL DEFAULT 'pending',
  `amount` decimal(15,2) NOT NULL,
  `charge` decimal(15,2) NOT NULL DEFAULT 0.00,
  `net_amount` decimal(15,2) NOT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `transactionable_type` varchar(255) DEFAULT NULL,
  `transactionable_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `transactions_transaction_id_unique` (`transaction_id`),
  KEY `transactions_user_id_type_index` (`user_id`,`type`),
  KEY `transactions_status_index` (`status`),
  KEY `transactions_transaction_id_index` (`transaction_id`),
  KEY `transactions_transactionable_type_transactionable_id_index` (`transactionable_type`,`transactionable_id`),
  KEY `transactions_investment_id_foreign` (`investment_id`),
  CONSTRAINT `transactions_investment_id_foreign` FOREIGN KEY (`investment_id`) REFERENCES `user_investments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=132 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transactions`
--

LOCK TABLES `transactions` WRITE;
/*!40000 ALTER TABLE `transactions` DISABLE KEYS */;
INSERT INTO `transactions` VALUES
(62,12,NULL,'WELCOME-EVDABZCICT','welcome_bonus','completed',300.00,0.00,300.00,NULL,NULL,'Welcome bonus for joining Monnified',NULL,'2026-07-05 21:45:11','2026-07-05 21:45:11','2026-07-05 21:45:11',NULL,NULL),
(63,12,NULL,'DEP-OFW87WADFA','deposit','completed',4000.00,0.00,4000.00,NULL,NULL,'Deposit via Monnify','\"{\\\"method\\\":\\\"monnify\\\",\\\"identifier\\\":\\\"ceze46321@gmail.com\\\"}\"','2026-07-05 21:46:10','2026-07-05 21:46:10','2026-07-05 21:46:10',NULL,NULL),
(64,12,NULL,'INV-WQ04OKNSF5','investment','completed',3000.00,0.00,3000.00,NULL,NULL,'Investment in Monni Starter using Wallet','\"{\\\"package_id\\\":1,\\\"investment_id\\\":12,\\\"payment_source\\\":\\\"wallet\\\"}\"','2026-07-05 21:47:21','2026-07-05 21:47:21','2026-07-05 21:47:21',NULL,NULL),
(65,12,NULL,'DAILY-6Y9Z5NXSZ0','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Instant first day earning from Monni Starter','\"{\\\"investment_id\\\":12}\"','2026-07-05 21:47:21','2026-07-05 21:47:21','2026-07-05 21:47:21',NULL,NULL),
(66,12,NULL,'WITHDRAW-S5SKXXR5JI','withdrawal','pending',1000.00,150.00,850.00,NULL,NULL,'Withdrawal request to AFcmb','\"{\\\"bank_name\\\":\\\"AFcmb\\\",\\\"account_number\\\":\\\"63784483883\\\",\\\"account_name\\\":\\\"Eze celestine\\\",\\\"request_id\\\":9}\"',NULL,'2026-07-06 03:31:23','2026-07-06 03:31:23',NULL,NULL),
(67,12,NULL,'DEP-T4XEUICGFX','deposit','completed',5000.00,0.00,5000.00,'opay',NULL,'Deposit via Opay','\"{\\\"method\\\":\\\"opay\\\",\\\"identifier\\\":\\\"9659599486866\\\"}\"','2026-07-06 08:39:41','2026-07-06 08:39:41','2026-07-06 08:39:41',NULL,NULL),
(68,12,NULL,'INV-TPQ0XFJ4S2','investment','completed',3000.00,0.00,3000.00,NULL,NULL,'Investment in Monni Starter using Wallet','\"{\\\"package_id\\\":1,\\\"investment_id\\\":13,\\\"payment_source\\\":\\\"wallet\\\"}\"','2026-07-06 09:06:54','2026-07-06 09:06:54','2026-07-06 09:06:54',NULL,NULL),
(69,12,NULL,'DAILY-LQ7ADG1NKK','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Instant first day earning from Monni Starter','\"{\\\"investment_id\\\":13}\"','2026-07-06 09:06:54','2026-07-06 09:06:54','2026-07-06 09:06:54',NULL,NULL),
(70,12,NULL,'WIT-Q4BCSJHZS8','withdrawal','pending',1000.00,150.00,850.00,NULL,NULL,'Withdrawal request to Fcmb','\"{\\\"bank_name\\\":\\\"Fcmb\\\",\\\"account_number\\\":\\\"63784483883\\\",\\\"account_name\\\":\\\"Eze celestine\\\",\\\"request_id\\\":10}\"',NULL,'2026-07-06 09:13:29','2026-07-06 09:13:29',NULL,NULL),
(71,12,NULL,'INV-6LWZANITP7','investment','completed',3000.00,0.00,3000.00,NULL,NULL,'Investment in Monni Starter using Wallet','\"{\\\"package_id\\\":1,\\\"investment_id\\\":14,\\\"payment_source\\\":\\\"wallet\\\"}\"','2026-07-06 13:57:10','2026-07-06 13:57:10','2026-07-06 13:57:10',NULL,NULL),
(72,12,NULL,'DAILY-XMVW8UFOEM','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Instant first day earning from Monni Starter','\"{\\\"investment_id\\\":14}\"','2026-07-06 13:57:10','2026-07-06 13:57:10','2026-07-06 13:57:10',NULL,NULL),
(73,12,NULL,'DAILY-DYU6NV5M7M','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Daily earning from Monni Starter','\"{\\\"investment_id\\\":12,\\\"day\\\":2}\"','2026-07-08 19:13:19','2026-07-08 19:13:19','2026-07-08 19:13:19',NULL,NULL),
(74,12,NULL,'DAILY-T8JMIQHECU','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Daily earning from Monni Starter','\"{\\\"investment_id\\\":13,\\\"day\\\":2}\"','2026-07-08 19:13:19','2026-07-08 19:13:19','2026-07-08 19:13:19',NULL,NULL),
(75,12,NULL,'DAILY-WG8CDP9IIN','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Daily earning from Monni Starter','\"{\\\"investment_id\\\":14,\\\"day\\\":2}\"','2026-07-08 19:13:19','2026-07-08 19:13:19','2026-07-08 19:13:19',NULL,NULL),
(76,12,NULL,'WIT-UZ8RJFPUUG','withdrawal','pending',2000.00,300.00,1700.00,NULL,NULL,'Withdrawal request to Fcmb','\"{\\\"bank_name\\\":\\\"Fcmb\\\",\\\"account_number\\\":\\\"63784483883\\\",\\\"account_name\\\":\\\"Eze celestine\\\",\\\"request_id\\\":11}\"',NULL,'2026-07-08 19:23:31','2026-07-08 19:23:31',NULL,NULL),
(77,12,NULL,'INV-R0U8K8DLHZ','investment','completed',3000.00,0.00,3000.00,NULL,NULL,'Investment in Monni Starter using Wallet','\"{\\\"package_id\\\":1,\\\"investment_id\\\":15,\\\"payment_source\\\":\\\"wallet\\\"}\"','2026-07-08 19:24:33','2026-07-08 19:24:33','2026-07-08 19:24:33',NULL,NULL),
(78,12,NULL,'DAILY-X0JJMA8HKM','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Instant first day earning from Monni Starter','\"{\\\"investment_id\\\":15}\"','2026-07-08 19:24:33','2026-07-08 19:24:33','2026-07-08 19:24:33',NULL,NULL),
(79,13,NULL,'WELCOME-0XFJWEY4GP','welcome_bonus','completed',300.00,0.00,300.00,NULL,NULL,'Welcome bonus for joining Monnified',NULL,'2026-07-08 19:32:51','2026-07-08 19:32:51','2026-07-08 19:32:51',NULL,NULL),
(80,13,NULL,'DEP-V1M7CFC6J3','deposit','completed',5000.00,0.00,5000.00,NULL,NULL,'Deposit via Monnify','\"{\\\"method\\\":\\\"monnify\\\",\\\"identifier\\\":\\\"ceze46321@gmail.com\\\"}\"','2026-07-08 19:35:19','2026-07-08 19:35:19','2026-07-08 19:35:19',NULL,NULL),
(81,12,NULL,'REF-0ZACDS19JJ','referral_bonus','completed',60.00,0.00,60.00,NULL,NULL,'Level 1 (20%) referral bonus from Celestine Eze','\"{\\\"referred_user_id\\\":13,\\\"level\\\":\\\"level1\\\",\\\"percentage\\\":20}\"','2026-07-08 19:35:19','2026-07-08 19:35:19','2026-07-08 19:35:19',NULL,NULL),
(82,13,NULL,'INV-H2IAS75VT6','investment','completed',3000.00,0.00,3000.00,NULL,NULL,'Investment in Monni Starter using Wallet','\"{\\\"package_id\\\":1,\\\"investment_id\\\":16,\\\"payment_source\\\":\\\"wallet\\\"}\"','2026-07-08 19:45:15','2026-07-08 19:45:15','2026-07-08 19:45:15',NULL,NULL),
(83,12,NULL,'REF-ITNH1GYHLF','referral_bonus','completed',600.00,0.00,600.00,NULL,NULL,'Level1 referral commission from Celestine Eze','\"{\\\"referred_user_id\\\":13,\\\"level\\\":\\\"level1\\\",\\\"percentage\\\":20,\\\"investment_id\\\":16}\"','2026-07-08 19:45:15','2026-07-08 19:45:15','2026-07-08 19:45:15',NULL,NULL),
(84,13,NULL,'DAILY-Y7DESCHSAV','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Instant first day earning from Monni Starter','\"{\\\"investment_id\\\":16}\"','2026-07-08 19:45:15','2026-07-08 19:45:15','2026-07-08 19:45:15',NULL,NULL),
(87,13,NULL,'REF-AYINZP9Y6N','referral_bonus','completed',60.00,0.00,60.00,NULL,NULL,'Level 1 (20%) referral bonus from Celestine Eze','\"{\\\"referred_user_id\\\":14,\\\"level\\\":\\\"level1\\\",\\\"percentage\\\":20}\"','2026-07-08 19:49:59','2026-07-08 19:49:59','2026-07-08 19:49:59',NULL,NULL),
(88,12,NULL,'DEP-A9TZRZTNSQ','deposit','completed',4000.00,0.00,4000.00,NULL,NULL,'Deposit via Monnify','\"{\\\"method\\\":\\\"monnify\\\",\\\"identifier\\\":\\\"ceze46321@gmail.com\\\"}\"','2026-07-08 20:13:59','2026-07-08 20:13:59','2026-07-08 20:13:59',NULL,NULL),
(89,12,NULL,'INV-MVIWTJ6DIL','investment','completed',3000.00,0.00,3000.00,NULL,NULL,'Investment in Monni Starter using Earnings','\"{\\\"package_id\\\":1,\\\"investment_id\\\":17,\\\"payment_source\\\":\\\"earnings\\\"}\"','2026-07-08 20:14:29','2026-07-08 20:14:29','2026-07-08 20:14:29',NULL,NULL),
(90,12,NULL,'DAILY-OYRZKPQCP0','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Instant first day earning from Monni Starter','\"{\\\"investment_id\\\":17}\"','2026-07-08 20:14:29','2026-07-08 20:14:29','2026-07-08 20:14:29',NULL,NULL),
(91,12,NULL,'INV-TFO39XIAF4','investment','completed',5000.00,0.00,5000.00,NULL,NULL,'Investment in Monni Basic using ₦4,150.00 from wallet + ₦850.00 from earnings','\"{\\\"package_id\\\":2,\\\"investment_id\\\":18,\\\"payment_source\\\":\\\"combined\\\",\\\"wallet_deducted\\\":4150,\\\"earnings_deducted\\\":850}\"','2026-07-08 20:40:48','2026-07-08 20:40:48','2026-07-08 20:40:48',NULL,NULL),
(92,12,NULL,'DAILY-UFZ0RSDJ8J','daily_earning','completed',1750.00,0.00,1750.00,NULL,NULL,'Instant first day earning from Monni Basic','\"{\\\"investment_id\\\":18}\"','2026-07-08 20:40:48','2026-07-08 20:40:48','2026-07-08 20:40:48',NULL,NULL),
(93,12,NULL,'DAILY-4QWUNJZEWW','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Daily earning from Monni Starter','\"{\\\"investment_id\\\":12,\\\"day\\\":3}\"','2026-07-09 19:15:26','2026-07-09 19:15:26','2026-07-09 19:15:26',NULL,NULL),
(94,12,NULL,'DAILY-LI3KQLXRHV','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Daily earning from Monni Starter','\"{\\\"investment_id\\\":13,\\\"day\\\":3}\"','2026-07-09 19:15:26','2026-07-09 19:15:26','2026-07-09 19:15:26',NULL,NULL),
(95,12,NULL,'DAILY-44RF3CXXY1','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Daily earning from Monni Starter','\"{\\\"investment_id\\\":14,\\\"day\\\":3}\"','2026-07-09 19:15:26','2026-07-09 19:15:26','2026-07-09 19:15:26',NULL,NULL),
(96,12,NULL,'DAILY-P2MEC9ZUKF','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Daily earning from Monni Starter','\"{\\\"investment_id\\\":15,\\\"day\\\":2}\"','2026-07-09 19:25:27','2026-07-09 19:25:27','2026-07-09 19:25:27',NULL,NULL),
(97,13,NULL,'DAILY-1AXZTQCWZ7','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Daily earning from Monni Starter','\"{\\\"investment_id\\\":16,\\\"day\\\":2}\"','2026-07-09 19:45:23','2026-07-09 19:45:23','2026-07-09 19:45:23',NULL,NULL),
(98,12,NULL,'DAILY-6A4FC8F4CF409','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Daily earning from Monni Starter','\"{\\\"investment_id\\\":17,\\\"day\\\":2}\"','2026-07-09 20:14:44','2026-07-09 20:14:44','2026-07-09 20:14:44',NULL,NULL),
(99,12,NULL,'DAILY-YZEXSAOWS7','daily_earning','completed',1750.00,0.00,1750.00,NULL,NULL,'Daily earning from Monni Basic','\"{\\\"investment_id\\\":18,\\\"day\\\":2}\"','2026-07-09 20:40:50','2026-07-09 20:40:50','2026-07-09 20:40:50',NULL,NULL),
(100,12,NULL,'REF-6A4FDE76C0ECB','refund','completed',1000.00,0.00,1000.00,NULL,NULL,'Refund for rejected withdrawal #10','\"{\\\"withdrawal_id\\\":10,\\\"reason\\\":\\\"nothing\\\"}\"','2026-07-09 21:46:30','2026-07-09 21:46:30','2026-07-09 21:46:30',NULL,NULL),
(101,15,NULL,'WELCOME-KJ0F1MQU0C','welcome_bonus','completed',300.00,0.00,300.00,NULL,NULL,'Welcome bonus for joining Monnified',NULL,'2026-07-10 11:01:28','2026-07-10 11:01:28','2026-07-10 11:01:28',NULL,NULL),
(102,15,NULL,'DEP-XWUPEQM9PF','deposit','completed',5000.00,0.00,5000.00,NULL,NULL,'Deposit via Paga','\"{\\\"method\\\":\\\"paga\\\",\\\"identifier\\\":\\\"968584258\\\"}\"','2026-07-10 11:01:50','2026-07-10 11:01:50','2026-07-10 11:01:50',NULL,NULL),
(103,12,NULL,'REF-CHCKIBXRON','referral_bonus','completed',60.00,0.00,60.00,NULL,NULL,'Level 1 (20%) referral bonus from Celestine Eze','\"{\\\"referred_user_id\\\":15,\\\"level\\\":\\\"level1\\\",\\\"percentage\\\":20}\"','2026-07-10 11:01:50','2026-07-10 11:01:50','2026-07-10 11:01:50',NULL,NULL),
(104,12,NULL,'TASK-LH7SDOTMMQ','task_reward','completed',500.00,0.00,500.00,NULL,NULL,'Task reward: Invite 2 Persons','\"{\\\"task_id\\\":1}\"','2026-07-10 15:57:50','2026-07-10 15:57:50','2026-07-10 15:57:50',NULL,NULL),
(105,12,NULL,'DEP-PDJRRILS8G','deposit','completed',5000.00,0.00,5000.00,NULL,NULL,'Deposit via Opay','\"{\\\"method\\\":\\\"opay\\\",\\\"identifier\\\":\\\"9659599486866\\\"}\"','2026-07-10 16:16:19','2026-07-10 16:16:19','2026-07-10 16:16:19',NULL,NULL),
(106,12,NULL,'DEP-RALSEOMWXK','deposit','completed',3600.00,0.00,3600.00,NULL,NULL,'Deposit via Opay','\"{\\\"method\\\":\\\"opay\\\",\\\"identifier\\\":\\\"9659599486866\\\"}\"','2026-07-10 16:22:17','2026-07-10 16:22:17','2026-07-10 16:22:17',NULL,NULL),
(107,12,NULL,'DEP-6VBTLLOP16','deposit','completed',3600.00,0.00,3600.00,NULL,NULL,'Deposit via Opay','\"{\\\"method\\\":\\\"opay\\\",\\\"identifier\\\":\\\"9659599486866\\\"}\"','2026-07-10 16:30:32','2026-07-10 16:30:32','2026-07-10 16:30:32',NULL,NULL),
(108,12,NULL,'DEP-TEST-6A50E74E8487B','deposit','completed',5000.00,0.00,5000.00,NULL,NULL,'Test deposit','\"{\\\"method\\\":\\\"Bank Transfer\\\"}\"','2026-07-10 16:36:30','2026-07-10 16:36:30','2026-07-10 16:36:30',NULL,NULL),
(109,12,NULL,'DEP-RTRMOHC7AD','deposit','completed',4000.00,0.00,4000.00,NULL,NULL,'Deposit via Opay','\"{\\\"method\\\":\\\"opay\\\",\\\"identifier\\\":\\\"9659599486866\\\"}\"','2026-07-10 16:38:48','2026-07-10 16:38:48','2026-07-10 16:38:48',NULL,NULL),
(110,12,NULL,'DEP-JQRVNRQFRP','deposit','completed',3600.00,0.00,3600.00,NULL,NULL,'Deposit via Monnify','\"{\\\"method\\\":\\\"monnify\\\",\\\"identifier\\\":\\\"ceze46321@gmail.com\\\"}\"','2026-07-10 16:41:10','2026-07-10 16:41:10','2026-07-10 16:41:10',NULL,NULL),
(111,12,NULL,'WIT-MLQBQSAFWN','withdrawal','pending',4000.00,600.00,3400.00,NULL,NULL,'Withdrawal request to Fcmb','\"{\\\"bank_name\\\":\\\"Fcmb\\\",\\\"account_number\\\":\\\"4648949010\\\",\\\"account_name\\\":\\\"Eze celestine\\\",\\\"request_id\\\":12}\"',NULL,'2026-07-10 16:47:54','2026-07-10 16:47:54',NULL,NULL),
(112,12,NULL,'WIT-M6ECF2U3YV','withdrawal','pending',1000.00,150.00,850.00,NULL,NULL,'Withdrawal request to Fcmb','\"{\\\"bank_name\\\":\\\"Fcmb\\\",\\\"account_number\\\":\\\"4648949010\\\",\\\"account_name\\\":\\\"Eze celestine\\\",\\\"request_id\\\":13}\"',NULL,'2026-07-10 16:48:50','2026-07-10 16:48:50',NULL,NULL),
(113,12,NULL,'WIT-QMANSBKCRD','withdrawal','pending',1000.00,150.00,850.00,NULL,NULL,'Withdrawal request to Fcmb','\"{\\\"bank_name\\\":\\\"Fcmb\\\",\\\"account_number\\\":\\\"4648949010\\\",\\\"account_name\\\":\\\"Eze celestine\\\",\\\"request_id\\\":14}\"',NULL,'2026-07-10 16:49:30','2026-07-10 16:49:30',NULL,NULL),
(114,12,NULL,'INV-CGPPUVGOL7','investment','completed',5000.00,0.00,5000.00,NULL,NULL,'Investment in Monni Basic using ₦5,000.00 from wallet','\"{\\\"package_id\\\":2,\\\"investment_id\\\":19,\\\"payment_source\\\":\\\"wallet\\\",\\\"wallet_deducted\\\":\\\"5000.00\\\",\\\"earnings_deducted\\\":0}\"','2026-07-10 16:54:38','2026-07-10 16:54:38','2026-07-10 16:54:38',NULL,NULL),
(115,12,NULL,'DAILY-BGHLNMDFB2','daily_earning','completed',1750.00,0.00,1750.00,NULL,NULL,'Instant first day earning from Monni Basic','\"{\\\"investment_id\\\":19}\"','2026-07-10 16:54:38','2026-07-10 16:54:38','2026-07-10 16:54:38',NULL,NULL),
(116,12,NULL,'INV-TVYVKFC61O','investment','completed',5000.00,0.00,5000.00,NULL,NULL,'Investment in Monni Basic using ₦5,000.00 from wallet','\"{\\\"package_id\\\":2,\\\"investment_id\\\":20,\\\"payment_source\\\":\\\"wallet\\\",\\\"wallet_deducted\\\":\\\"5000.00\\\",\\\"earnings_deducted\\\":0}\"','2026-07-10 16:57:27','2026-07-10 16:57:27','2026-07-10 16:57:27',NULL,NULL),
(117,12,NULL,'DAILY-WVYYPA1G1C','daily_earning','completed',1750.00,0.00,1750.00,NULL,NULL,'Instant first day earning from Monni Basic','\"{\\\"investment_id\\\":20}\"','2026-07-10 16:57:27','2026-07-10 16:57:27','2026-07-10 16:57:27',NULL,NULL),
(118,12,NULL,'REF-6A50EE9E43F57','refund','completed',1000.00,0.00,1000.00,NULL,NULL,'Refund for rejected withdrawal #14','\"{\\\"withdrawal_id\\\":14,\\\"reason\\\":\\\"Network error\\\"}\"','2026-07-10 17:07:42','2026-07-10 17:07:42','2026-07-10 17:07:42',NULL,NULL),
(119,12,NULL,'WIT-WG6Z4HALAD','withdrawal','pending',3000.00,450.00,2550.00,NULL,NULL,'Withdrawal request to Fcmb','\"{\\\"bank_name\\\":\\\"Fcmb\\\",\\\"account_number\\\":\\\"4648949010\\\",\\\"account_name\\\":\\\"Eze celestine\\\",\\\"request_id\\\":15}\"',NULL,'2026-07-10 18:04:31','2026-07-10 18:04:31',NULL,NULL),
(120,12,NULL,'DEP-JNCU79DZDF','deposit','completed',3800.00,0.00,3800.00,NULL,NULL,'Deposit via Opay','\"{\\\"method\\\":\\\"opay\\\",\\\"identifier\\\":\\\"9659599486866\\\"}\"','2026-07-10 18:05:02','2026-07-10 18:05:02','2026-07-10 18:05:02',NULL,NULL),
(121,12,NULL,'INV-KESKOIK5TL','investment','completed',5000.00,0.00,5000.00,NULL,NULL,'Investment in Monni Basic using ₦5,000.00 from wallet','\"{\\\"package_id\\\":2,\\\"investment_id\\\":21,\\\"payment_source\\\":\\\"wallet\\\",\\\"wallet_deducted\\\":\\\"5000.00\\\",\\\"earnings_deducted\\\":0}\"','2026-07-10 18:05:22','2026-07-10 18:05:22','2026-07-10 18:05:22',NULL,NULL),
(122,12,NULL,'DAILY-FACNU34WDO','daily_earning','completed',1750.00,0.00,1750.00,NULL,NULL,'Instant first day earning from Monni Basic','\"{\\\"investment_id\\\":21}\"','2026-07-10 18:05:22','2026-07-10 18:05:22','2026-07-10 18:05:22',NULL,NULL),
(123,12,NULL,'DAILY-KOQB7VFWAI','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Daily earning from Monni Starter','\"{\\\"investment_id\\\":12,\\\"day\\\":4}\"','2026-07-10 19:15:26','2026-07-10 19:15:26','2026-07-10 19:15:26',NULL,NULL),
(124,12,NULL,'DAILY-UNQCWHWTLH','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Daily earning from Monni Starter','\"{\\\"investment_id\\\":13,\\\"day\\\":4}\"','2026-07-10 19:15:26','2026-07-10 19:15:26','2026-07-10 19:15:26',NULL,NULL),
(125,12,NULL,'DAILY-B30WBDSW1F','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Daily earning from Monni Starter','\"{\\\"investment_id\\\":14,\\\"day\\\":4}\"','2026-07-10 19:15:26','2026-07-10 19:15:26','2026-07-10 19:15:26',NULL,NULL),
(126,12,NULL,'DAILY-PDEBX9EOOZ','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Daily earning from Monni Starter','\"{\\\"investment_id\\\":15,\\\"day\\\":3}\"','2026-07-10 19:30:20','2026-07-10 19:30:20','2026-07-10 19:30:20',NULL,NULL),
(127,12,NULL,'WIT-AXM5R3G9R2','withdrawal','pending',1000.00,150.00,850.00,NULL,NULL,'Withdrawal request to Fcmb','\"{\\\"bank_name\\\":\\\"Fcmb\\\",\\\"account_number\\\":\\\"4648949010\\\",\\\"account_name\\\":\\\"Eze celestine\\\",\\\"request_id\\\":16}\"',NULL,'2026-07-10 19:35:17','2026-07-10 19:35:17',NULL,NULL),
(128,12,NULL,'INV-O7JPJVC3WB','investment','completed',5000.00,0.00,5000.00,NULL,NULL,'Investment in Monni Basic using ₦5,000.00 from wallet','\"{\\\"package_id\\\":2,\\\"investment_id\\\":22,\\\"payment_source\\\":\\\"wallet\\\",\\\"wallet_deducted\\\":\\\"5000.00\\\",\\\"earnings_deducted\\\":0}\"','2026-07-10 19:35:38','2026-07-10 19:35:38','2026-07-10 19:35:38',NULL,NULL),
(129,12,NULL,'DAILY-WHHXU1ZGNJ','daily_earning','completed',1750.00,0.00,1750.00,NULL,NULL,'Instant first day earning from Monni Basic','\"{\\\"investment_id\\\":22}\"','2026-07-10 19:35:38','2026-07-10 19:35:38','2026-07-10 19:35:38',NULL,NULL),
(130,12,NULL,'DEP-J0GBJRLVKM','deposit','completed',4000.00,0.00,4000.00,NULL,NULL,'Deposit via Monnify','\"{\\\"method\\\":\\\"monnify\\\",\\\"identifier\\\":\\\"ceze46321@gmail.com\\\"}\"','2026-07-10 19:36:06','2026-07-10 19:36:06','2026-07-10 19:36:06',NULL,NULL),
(131,13,NULL,'DAILY-IO9LMH00FH','daily_earning','completed',1050.00,0.00,1050.00,NULL,NULL,'Daily earning from Monni Starter','\"{\\\"investment_id\\\":16,\\\"day\\\":3}\"','2026-07-10 19:50:41','2026-07-10 19:50:41','2026-07-10 19:50:41',NULL,NULL);
/*!40000 ALTER TABLE `transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_investments`
--

DROP TABLE IF EXISTS `user_investments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_investments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `package_id` bigint(20) unsigned NOT NULL,
  `amount_invested` decimal(15,2) NOT NULL,
  `daily_return` decimal(15,2) NOT NULL,
  `duration_days` int(11) NOT NULL,
  `days_elapsed` int(11) NOT NULL DEFAULT 0,
  `total_earned` decimal(15,2) NOT NULL DEFAULT 0.00,
  `expected_return` decimal(15,2) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('active','completed','cancelled') NOT NULL DEFAULT 'active',
  `last_earning_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_investments_package_id_foreign` (`package_id`),
  KEY `user_investments_user_id_status_index` (`user_id`,`status`),
  KEY `user_investments_end_date_index` (`end_date`),
  CONSTRAINT `user_investments_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `investment_packages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_investments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_investments`
--

LOCK TABLES `user_investments` WRITE;
/*!40000 ALTER TABLE `user_investments` DISABLE KEYS */;
INSERT INTO `user_investments` VALUES
(12,12,1,3000.00,1050.00,60,4,4200.00,63000.00,'2026-07-05','2026-09-03','active','2026-07-10 19:15:26','2026-07-05 21:47:21','2026-07-10 19:15:26'),
(13,12,1,3000.00,1050.00,60,4,4200.00,63000.00,'2026-07-06','2026-09-04','active','2026-07-10 19:15:26','2026-07-06 09:06:54','2026-07-10 19:15:26'),
(14,12,1,3000.00,1050.00,60,4,4200.00,63000.00,'2026-07-06','2026-09-04','active','2026-07-10 19:15:26','2026-07-06 13:57:10','2026-07-10 19:15:26'),
(15,12,1,3000.00,1050.00,60,3,3150.00,63000.00,'2026-07-08','2026-09-06','active','2026-07-10 19:30:20','2026-07-08 19:24:33','2026-07-10 19:30:20'),
(16,13,1,3000.00,1050.00,60,3,3150.00,63000.00,'2026-07-08','2026-09-06','active','2026-07-10 19:50:41','2026-07-08 19:45:15','2026-07-10 19:50:41'),
(17,12,1,3000.00,1050.00,60,2,2100.00,63000.00,'2026-07-08','2026-09-06','active','2026-07-09 20:14:44','2026-07-08 20:14:29','2026-07-09 20:14:44'),
(18,12,2,5000.00,1750.00,60,2,3500.00,105000.00,'2026-07-08','2026-09-06','active','2026-07-09 20:40:50','2026-07-08 20:40:48','2026-07-09 20:40:50'),
(19,12,2,5000.00,1750.00,60,1,1750.00,105000.00,'2026-07-10','2026-09-08','active','2026-07-10 16:54:38','2026-07-10 16:54:38','2026-07-10 16:54:38'),
(20,12,2,5000.00,1750.00,60,1,1750.00,105000.00,'2026-07-10','2026-09-08','active','2026-07-10 16:57:27','2026-07-10 16:57:27','2026-07-10 16:57:27'),
(21,12,2,5000.00,1750.00,60,1,1750.00,105000.00,'2026-07-10','2026-09-08','active','2026-07-10 18:05:22','2026-07-10 18:05:22','2026-07-10 18:05:22'),
(22,12,2,5000.00,1750.00,60,1,1750.00,105000.00,'2026-07-10','2026-09-08','active','2026-07-10 19:35:38','2026-07-10 19:35:38','2026-07-10 19:35:38');
/*!40000 ALTER TABLE `user_investments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_profiles`
--

DROP TABLE IF EXISTS `user_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `account_name` varchar(255) DEFAULT NULL,
  `bank_code` varchar(255) DEFAULT NULL,
  `nin` varchar(255) DEFAULT NULL,
  `bvn` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `country` varchar(255) NOT NULL DEFAULT 'Nigeria',
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_profiles_user_id_index` (`user_id`),
  CONSTRAINT `user_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_profiles`
--

LOCK TABLES `user_profiles` WRITE;
/*!40000 ALTER TABLE `user_profiles` DISABLE KEYS */;
INSERT INTO `user_profiles` VALUES
(11,12,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'Nigeria',NULL,'2026-07-05 21:45:11','2026-07-05 21:45:11'),
(12,13,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'Nigeria',NULL,'2026-07-08 19:32:51','2026-07-08 19:32:51'),
(14,15,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'Nigeria',NULL,'2026-07-10 11:01:28','2026-07-10 11:01:28');
/*!40000 ALTER TABLE `user_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_tasks`
--

DROP TABLE IF EXISTS `user_tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_tasks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `task_id` bigint(20) unsigned NOT NULL,
  `status` enum('pending','completed','claimed') NOT NULL DEFAULT 'pending',
  `claimed_at` timestamp NULL DEFAULT NULL,
  `progress` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_tasks_user_id_task_id_unique` (`user_id`,`task_id`),
  KEY `user_tasks_task_id_foreign` (`task_id`),
  CONSTRAINT `user_tasks_task_id_foreign` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_tasks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_tasks`
--

LOCK TABLES `user_tasks` WRITE;
/*!40000 ALTER TABLE `user_tasks` DISABLE KEYS */;
INSERT INTO `user_tasks` VALUES
(5,12,1,'claimed','2026-07-10 15:57:50',2,'2026-07-10 11:01:50','2026-07-10 15:57:50');
/*!40000 ALTER TABLE `user_tasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `account_name` varchar(255) DEFAULT NULL,
  `bank_code` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `referral_code` varchar(255) NOT NULL,
  `referrer_id` bigint(20) unsigned DEFAULT NULL,
  `wallet_balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `referral_earnings` decimal(15,2) NOT NULL DEFAULT 0.00,
  `investment_earnings` decimal(15,2) NOT NULL DEFAULT 0.00,
  `team_bonus` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_earnings` decimal(15,2) NOT NULL DEFAULT 0.00,
  `package_purchase_counts` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`package_purchase_counts`)),
  `welcome_bonus_claimed` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','active','suspended') NOT NULL DEFAULT 'pending',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_phone_unique` (`phone`),
  UNIQUE KEY `users_referral_code_unique` (`referral_code`),
  KEY `users_referral_code_index` (`referral_code`),
  KEY `users_referrer_id_index` (`referrer_id`),
  KEY `users_email_index` (`email`),
  KEY `users_phone_index` (`phone`),
  KEY `users_status_index` (`status`),
  CONSTRAINT `users_referrer_id_foreign` FOREIGN KEY (`referrer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(12,'Celestine Eze','ceze46321@gmail.com','9021802484','Fcmb','4648949010','Eze celestine',NULL,'$2y$12$h.KmzpijmDVLt.SBxMZo/uYYo44Cv21jzrDHw0jNxNVKKIpcp9rOq','JVVZTBIC',NULL,7600.00,720.00,28350.00,0.00,14020.00,'{\"1\":5,\"2\":5}',300.00,'active',NULL,NULL,'2026-07-05 21:45:11','2026-07-10 19:36:06'),
(13,'Celestine Eze','ceze46321+121@gmail.com','9021802480',NULL,NULL,NULL,NULL,'$2y$12$H4gh4VhTFyQxkrnjUJSB/Ouv07HKdG9b/rjuSCgnsXW10FskKiWbu','EYH1QIHC',12,2000.00,60.00,3150.00,0.00,3510.00,'{\"1\":1}',300.00,'active',NULL,NULL,'2026-07-08 19:32:51','2026-07-10 19:50:41'),
(15,'Celestine Eze','ceze46321+116@gmail.com','9021802489',NULL,NULL,NULL,NULL,'$2y$12$VIz1LDtQSvKz8FltsyAj8.XkMiQ9rd.USan003SFgB55mSfG9Myna','O1PB9MWP',12,5000.00,0.00,0.00,0.00,300.00,NULL,300.00,'active',NULL,NULL,'2026-07-10 11:01:28','2026-07-10 11:01:50');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `withdrawal_requests`
--

DROP TABLE IF EXISTS `withdrawal_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `withdrawal_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `charge` decimal(15,2) NOT NULL DEFAULT 0.00,
  `net_amount` decimal(15,2) NOT NULL,
  `bank_name` varchar(255) NOT NULL,
  `account_number` varchar(255) NOT NULL,
  `account_name` varchar(255) NOT NULL,
  `status` enum('pending','processing','disbursed','failed') DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `withdrawal_requests_user_id_status_index` (`user_id`,`status`),
  CONSTRAINT `withdrawal_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `withdrawal_requests`
--

LOCK TABLES `withdrawal_requests` WRITE;
/*!40000 ALTER TABLE `withdrawal_requests` DISABLE KEYS */;
INSERT INTO `withdrawal_requests` VALUES
(9,12,1000.00,150.00,850.00,'AFcmb','63784483883','Eze celestine','pending',NULL,NULL,NULL,'2026-07-06 03:31:22','2026-07-06 03:31:22'),
(10,12,1000.00,150.00,850.00,'Fcmb','63784483883','Eze celestine','failed','nothing',NULL,NULL,'2026-07-06 09:13:29','2026-07-09 21:46:30'),
(11,12,2000.00,300.00,1700.00,'Fcmb','63784483883','Eze celestine','disbursed',NULL,NULL,'2026-07-09 21:46:00','2026-07-08 19:23:31','2026-07-09 21:46:00'),
(12,12,4000.00,600.00,3400.00,'Fcmb','4648949010','Eze celestine','pending',NULL,NULL,NULL,'2026-07-10 16:47:54','2026-07-10 16:47:54'),
(13,12,1000.00,150.00,850.00,'Fcmb','4648949010','Eze celestine','pending',NULL,NULL,NULL,'2026-07-10 16:48:50','2026-07-10 16:48:50'),
(14,12,1000.00,150.00,850.00,'Fcmb','4648949010','Eze celestine','failed','Network error',NULL,NULL,'2026-07-10 16:49:30','2026-07-10 17:07:42'),
(15,12,3000.00,450.00,2550.00,'Fcmb','4648949010','Eze celestine','pending',NULL,NULL,NULL,'2026-07-10 18:04:31','2026-07-10 18:04:31'),
(16,12,1000.00,150.00,850.00,'Fcmb','4648949010','Eze celestine','pending',NULL,NULL,NULL,'2026-07-10 19:35:17','2026-07-10 19:35:17');
/*!40000 ALTER TABLE `withdrawal_requests` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-07-10 11:50:51
