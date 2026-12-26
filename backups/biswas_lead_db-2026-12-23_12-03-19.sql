-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: biswas_lead_db
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba','i:1;',1797835688),('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer','i:1797835688;',1797835688);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `client_files`
--

DROP TABLE IF EXISTS `client_files`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `client_files` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint(20) unsigned NOT NULL,
  `uploaded_by` bigint(20) unsigned NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(20) NOT NULL,
  `file_size` bigint(20) unsigned NOT NULL,
  `document_type` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `client_files_file_path_unique` (`file_path`),
  KEY `client_files_uploaded_by_foreign` (`uploaded_by`),
  KEY `client_files_client_id_created_at_index` (`client_id`,`created_at`),
  CONSTRAINT `client_files_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `client_files_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `client_files`
--

LOCK TABLES `client_files` WRITE;
/*!40000 ALTER TABLE `client_files` DISABLE KEYS */;
INSERT INTO `client_files` VALUES (1,2,1,'KIU_CSE4100_Project_Proposal_Group(3).pdf','client-files/bff3b8b3-a3ed-4168-b873-40280fc1ebd5.pdf','pdf',692499,'proposal','2026-12-21 00:36:57','2026-12-21 00:36:57');
/*!40000 ALTER TABLE `client_files` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `leads`
--

DROP TABLE IF EXISTS `leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `leads` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `priority` varchar(255) NOT NULL DEFAULT 'medium',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'New',
  PRIMARY KEY (`id`),
  KEY `leads_priority_index` (`priority`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `leads`
--

LOCK TABLES `leads` WRITE;
/*!40000 ALTER TABLE `leads` DISABLE KEYS */;
INSERT INTO `leads` VALUES (1,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I am a web developer','medium','2026-11-26 06:59:34','2026-11-28 10:14:08','Contacted'),(2,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I am a web developer','medium','2026-11-26 07:00:02','2026-11-28 10:18:21','Closed'),(3,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I am a web developer','medium','2026-11-26 07:00:22','2026-11-26 07:00:22','New'),(4,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I am a web developer','medium','2026-11-26 07:00:23','2026-11-26 07:00:23','New'),(5,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I am a web developer','medium','2026-11-26 07:00:25','2026-11-26 07:00:25','New'),(6,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I am a web developer','medium','2026-11-26 07:00:28','2026-11-26 07:00:28','New'),(7,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I am a web developer','medium','2026-11-26 07:00:30','2026-11-26 07:00:30','New'),(8,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I am a web developer','medium','2026-11-26 07:00:31','2026-11-26 07:00:31','New'),(9,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I am a web developer','medium','2026-11-26 07:00:33','2026-11-26 07:00:33','New'),(10,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I am a web developer','medium','2026-11-26 07:00:35','2026-11-26 07:00:35','New'),(11,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I am a web developer','medium','2026-11-26 07:00:36','2026-11-26 07:00:36','New'),(12,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I am a web developer','medium','2026-11-26 07:00:38','2026-11-26 07:00:38','New'),(13,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I am a web developer','medium','2026-11-26 07:00:41','2026-11-26 07:00:41','New'),(14,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I need a business website.','medium','2026-11-26 07:03:51','2026-11-26 07:03:51','New'),(15,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I need a business website.','medium','2026-11-26 07:13:01','2026-11-26 07:13:01','New'),(16,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I need a business website.','medium','2026-11-26 07:13:03','2026-11-26 07:13:03','New'),(17,'Sukhen Chandra Das','sukhen@gmail.com','01755292433','I need a business website.','medium','2026-11-26 07:13:06','2026-11-26 07:13:06','New'),(18,'Sukhen Das','sukhen@gmail.com','01712345678','I am interested in your services.','medium','2026-11-27 08:48:07','2026-11-27 08:48:07','New'),(19,'alert(\'test\')Sukhen','sukhen@example.com','01712345678','Hello I need information.','medium','2026-11-27 08:53:05','2026-11-27 08:53:05','New'),(22,'Sukhen Chandra Das sukhen','sukhenchandradas1010@gmail.com','01945949715','aabs','medium','2026-12-15 03:05:58','2026-12-15 03:05:58','pending'),(23,'Sukhen Chandra Das sukhen','sukhenchandradas1010@gmail.com','01945949715','abc','medium','2026-12-15 03:13:44','2026-12-15 03:13:44','pending'),(25,'Sukhen Chandra Das sukhen','sukhenchandradas1010@gmail.com','01945949715','i am n8n automation enginner.','medium','2026-12-15 03:27:31','2026-12-15 03:27:31','pending'),(26,'Sukhen Chandra Das sukhen','sukhenchandradas1010@gmail.com','01945949715','I am a full stack web developer','medium','2026-12-15 10:34:45','2026-12-15 10:34:45','New'),(27,'Sukhen Das','sukhen@gmail.com','01712345678','I need a website urgently.','medium','2026-12-18 00:13:26','2026-12-18 00:13:26','pending'),(28,'Karim Hasan','karim@gmail.com','01812345678','I need a business website.','medium','2026-12-18 00:14:21','2026-12-18 00:14:21','pending'),(29,'Sadia Akter','sadia@gmail.com','01912345678','I want some information.','medium','2026-12-18 00:16:52','2026-12-18 00:16:52','pending'),(30,'Sukhen Das','sukhen@gmail.com','01712345678','I need a website urgently.','high','2026-12-18 00:22:40','2026-12-18 00:22:40','pending'),(31,'Karim Hasan','karim@gmail.com','01812345678','I need a business website.','medium','2026-12-18 00:23:27','2026-12-18 00:23:27','pending'),(32,'Sadia Akter','sadia@gmail.com','01912345678','I want some information.','low','2026-12-18 00:23:53','2026-12-18 00:23:53','pending');
/*!40000 ALTER TABLE `leads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_21_071045_create_personal_access_tokens_table',1),(5,'2026_11_21_071504_create_leads_table',1),(6,'2026_11_28_150834_add_role_to_users_table',2),(7,'2026_11_28_150940_add_status_to_leads_table',3),(8,'2026_12_18_021006_create_projects_table',4),(9,'2026_12_18_021007_create_milestones_table',4),(10,'2026_12_18_021013_add_role_to_users_table',4),(11,'2026_12_18_033337_create_projects_table',5),(12,'2026_12_18_033606_create_milestones_table',5),(13,'2026_12_18_054846_add_priority_to_leads_table',6),(14,'2026_12_21_052931_create_client_files_table',7);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `milestones`
--

DROP TABLE IF EXISTS `milestones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `milestones` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `project_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `due_date` date DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `milestones_project_id_status_index` (`project_id`,`status`),
  CONSTRAINT `milestones_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `milestones`
--

LOCK TABLES `milestones` WRITE;
/*!40000 ALTER TABLE `milestones` DISABLE KEYS */;
INSERT INTO `milestones` VALUES (1,1,'Database Design','Complete database schema and relationships.','In Progress','2027-01-10',NULL,'2026-12-17 23:07:11','2026-12-17 23:07:11');
/*!40000 ALTER TABLE `milestones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
INSERT INTO `personal_access_tokens` VALUES (1,'App\\Models\\User',1,'admin-api-token','b32e51f2bcc6ba852a911cb74257a9ff363b4837eda3127b9d643f1bc2d03fd0','[\"*\"]','2026-11-28 10:23:28',NULL,'2026-11-28 09:55:34','2026-11-28 10:23:28'),(2,'App\\Models\\User',1,'admin-api-token','836d82f2c22ddc52a5a478e0f630bca9e87d7bad92d8b8e3137436942459b809','[\"*\"]','2026-12-15 10:52:38',NULL,'2026-12-15 10:22:57','2026-12-15 10:52:38'),(3,'App\\Models\\User',1,'admin-api-token','095b386db2ce77d928706b76a44f61764fb4145fc51a331abba7dea66a98392d','[\"*\"]',NULL,NULL,'2026-12-15 10:24:32','2026-12-15 10:24:32'),(4,'App\\Models\\User',2,'client-portal','1386aea30269681612cacfc0d4f5d6b9c47563aa279112ade7c62d7705d5d749','[\"*\"]','2026-12-17 23:12:05',NULL,'2026-12-17 21:44:56','2026-12-17 23:12:05'),(5,'App\\Models\\User',2,'client-portal','6dce50d15a2f194ca14e21c548cc31e2556cafb96bd7983b9ec38c1e013a1eca','[\"*\"]',NULL,NULL,'2026-12-17 21:49:21','2026-12-17 21:49:21'),(7,'App\\Models\\User',1,'admin-api-token','402605edc5ce7c4207507a9e8fa719dbcaa2661ddccc863381ddb0fc3be2fd70','[\"*\"]','2026-12-17 23:07:11',NULL,'2026-12-17 22:38:04','2026-12-17 23:07:11'),(8,'App\\Models\\User',1,'admin-api-token','6507afe90c121ed9c17a2e9098c904e73e5b08f22c6ed41ba468960d4da0d32d','[\"*\"]','2026-12-21 00:39:52',NULL,'2026-12-21 00:22:53','2026-12-21 00:39:52'),(9,'App\\Models\\User',2,'client-portal','1325db0b817912e9a90eb26427d774e99c8001602b51f97e21170d6cb4aaa7de','[\"*\"]','2026-12-21 00:49:06',NULL,'2026-12-21 00:47:09','2026-12-21 00:49:06');
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `projects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint(20) unsigned NOT NULL,
  `project_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `progress` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `start_date` date DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `projects_client_id_status_index` (`client_id`,`status`),
  CONSTRAINT `projects_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES (1,2,'University Management System','A web-based university management system.','Pending',0,'2026-12-18','2027-03-18','2026-12-17 23:04:31','2026-12-17 23:04:31');
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('bjvfVME97lyCHdA8rRAxLREKizdogRVqWSzFXbbs',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.148.0 Chrome/150.0.7871.250 Electron/43.8.10 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiOUoxN1RGQUFtcDM1MnVHMXFMOTJMUFJOa2NVc25DMjBqVHAxWkRmOCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1795879977),('g1kvRI4N0LjkwrEGIAFnTvm97lBGYfB0mlV6IuSF',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.151.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUm41SWh4VFh4VHU2dVlqajdlUlRlMVdZNk1sUFRMbUVqTUFIOTRpNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797563815),('GyE0gggM78cnXMK7SBTo23HjxnNvT1B7ttxC8J9Y',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.148.0 Chrome/150.0.7871.250 Electron/43.8.10 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSDNUM05UTVlNUHNVQ2t4V1FMRWhPQUgzeFNIcFhubkNXbFRqRmduNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1795790577),('J3qTB1mDfMvqj0j1Yf5SvLQjPbODq58jvqz2Ohkr',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.151.1 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiMjgxZXFCZE80cXdTeEY3ZTBjeVlHeXFRVDlTd1JqSnByajU5dkR1VSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797831711),('llgdC1AifnHpE9aawxGqlXsKGK5scWYis0rQgf1P',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.151.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiQXBzVVZWVlUwRFVLeTZCdmliNzhma1BiUXRBSUlFWUdjUE1VeFc3QSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797574165),('nOKl2Y6cBMOFWc8gkORySazrY2RNfWca0po1mGnn',NULL,'127.0.0.1','PostmanRuntime/7.53.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiYzRhZ3dyUHdhVGZ6UFFtajZtb3VFRXdLZWZBMkJ0U0VGSVZVNWQzMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797570675),('NTx8PX1qFVqNFpgrhDioUQP4Q16cF3TQxkFZvQ5m',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.150.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoieERIV1VZNmNuYnI0WXl2eTlqaEpWdjBKSEtBZWVLUktodXc0ZGExOCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797325477),('nuJWLpDHxqJZJDx0A14VyxLmKQPTIfmw4WVn4YtL',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.147.0 Chrome/150.0.7871.250 Electron/43.8.9 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoib1ZBUmdxS2tXZDhnNGdaeEh0N0Q3UkRrcXE5SzE5cTQyMGNWNXpLSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1795698765),('p23ltNEb8E6KZMTmVGHnfVVfHiqAdddqkcBGQZrP',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.150.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiU2RIRjhaQUJhYjZvdEVnYmNBa1RKeVpxa0ZuTnpBN08yeERocE5qRCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797317785),('UW9Zou7C8xOK86KXteiln0MSt3FyYpOkQg2Xu34U',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiZGRFTTBDQU4xZmFqcUJTbDRxdjF0R2g3c0tEN0VDZEwyZ2FaZHhEYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797317838),('Y6WdAk5UY4QRNkXovAsFRpiCWCZOjBdGHyKeZFEJ',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.150.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiY0pCV21ReDFvaEo3WUZoc0ZMTEpVSlFPdjg2azhiVUw4SEsyaXN3NCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797356317);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin','admin@gmail.com',NULL,'$2y$12$.AZEWz6JlITuX8lEAFSBFeY.8606odx5feTfD87onGSYhFk12OXua','admin',NULL,'2026-11-28 09:25:13','2026-12-21 00:20:14'),(2,'Test Client','client1@gmail.com',NULL,'$2y$12$jFtAk.TfgAthj0dSpZfGtOJGpWPyajDdDCLlBXqxiWnMdrWSwJ9KG','client',NULL,'2026-12-17 21:44:56','2026-12-21 00:44:36');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'biswas_lead_db'
--

--
-- Dumping routines for database 'biswas_lead_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-23 12:03:19
