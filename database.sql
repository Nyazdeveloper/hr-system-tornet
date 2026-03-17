-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: hr_system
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
-- Table structure for table `employee_logs`
--

DROP TABLE IF EXISTS `employee_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `employee_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `action` varchar(255) NOT NULL,
  `entity` varchar(255) NOT NULL DEFAULT 'employee',
  `entity_id` bigint(20) unsigned DEFAULT NULL,
  `changes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`changes`)),
  `performed_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employee_logs`
--

LOCK TABLES `employee_logs` WRITE;
/*!40000 ALTER TABLE `employee_logs` DISABLE KEYS */;
INSERT INTO `employee_logs` VALUES (1,'created','employee',27,'{\"old\":null,\"new\":{\"name\":\"Jane Smith\",\"email\":\"jane@company.com\",\"salary\":\"5000.00\",\"position_id\":1,\"manager_id\":1,\"updated_at\":\"2026-03-15T21:00:03.000000Z\",\"created_at\":\"2026-03-15T21:00:03.000000Z\",\"id\":27}}',1,'2026-03-15 18:00:03','2026-03-15 18:00:03');
/*!40000 ALTER TABLE `employee_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `employees` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `salary` decimal(10,2) NOT NULL,
  `position_id` bigint(20) unsigned NOT NULL,
  `manager_id` bigint(20) unsigned DEFAULT NULL,
  `is_founder` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `employees_email_unique` (`email`),
  KEY `employees_position_id_foreign` (`position_id`),
  KEY `employees_manager_id_foreign` (`manager_id`),
  CONSTRAINT `employees_manager_id_foreign` FOREIGN KEY (`manager_id`) REFERENCES `employees` (`id`),
  CONSTRAINT `employees_position_id_foreign` FOREIGN KEY (`position_id`) REFERENCES `positions` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employees`
--

LOCK TABLES `employees` WRITE;
/*!40000 ALTER TABLE `employees` DISABLE KEYS */;
INSERT INTO `employees` VALUES (1,'Dr. John Founder','founder@company.com',15000.00,1,NULL,1,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(2,'Dr. Kole Zboncak','gmckenzie@example.org',3834.00,10,1,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(3,'Wilma Flatley','hberge@example.net',4404.00,2,1,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(4,'Ivory Gaylord','hartmann.monty@example.org',8954.00,4,1,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(5,'Susana Hauck','volkman.manuel@example.net',2217.00,2,1,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(6,'Madison Lind','mgoodwin@example.org',7981.00,1,1,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(7,'Miss Alexanne Turner DDS','valentin59@example.com',6898.00,2,2,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(8,'Bertha Treutel DDS','jadyn.wunsch@example.com',6278.00,5,2,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(9,'Zoila Carroll','bogisich.ena@example.net',2537.00,6,2,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(10,'Dr. Eldora Zboncak IV','anastasia61@example.com',1581.00,7,2,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(11,'Dr. Donna Bernhard','bode.lucy@example.org',3942.00,10,3,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(12,'Janae Bogan','unique.hamill@example.net',5839.00,8,3,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(13,'Leatha Nikolaus','clemens34@example.net',2921.00,5,3,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(14,'Maye Heidenreich DVM','oabbott@example.org',8929.00,10,3,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(15,'Arne Bergstrom','vmorissette@example.net',2916.00,10,4,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(16,'Cole Muller','clare.kunde@example.org',3898.00,7,4,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(17,'Lucile Feest','camden.will@example.net',9164.00,2,4,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(18,'Dr. Reymundo Hammes MD','dewitt76@example.net',4616.00,6,4,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(19,'Ms. Clotilde Lueilwitz','brekke.nico@example.org',8639.00,5,5,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(20,'Dr. Paxton Collins MD','kyleigh00@example.net',1693.00,3,5,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(21,'Jewel Buckridge','pnicolas@example.net',5736.00,5,5,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(22,'Mrs. Carlie Cremin III','cprohaska@example.org',1531.00,1,5,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(23,'Antonietta Grimes IV','ehirthe@example.com',2922.00,9,6,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(24,'Keegan Sawayn','champlin.gerson@example.org',4652.00,4,6,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(25,'Prof. Maximilian Brekke','schimmel.kali@example.net',9134.00,5,6,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(26,'Felton Kuvalis III','raynor.crawford@example.net',8687.00,6,6,0,'2026-03-15 17:47:34','2026-03-15 17:47:34'),(27,'Jane Smith','jane@company.com',5000.00,1,1,0,'2026-03-15 18:00:03','2026-03-15 18:00:03'),(28,'Prof. Jessica Maggio PhD','ottilie68@example.com',5341.00,1,1,0,'2026-03-15 18:10:08','2026-03-15 18:10:08'),(29,'Dr. Sherwood Monahan DVM','talon14@example.com',8666.00,10,1,0,'2026-03-15 18:10:08','2026-03-15 18:10:08'),(30,'Prof. Jarret Bayer IV','misael.lynch@example.net',6465.00,10,1,0,'2026-03-15 18:10:08','2026-03-15 18:10:08'),(31,'Davonte Mosciski','jayden.oberbrunner@example.net',2535.00,7,1,0,'2026-03-15 18:10:09','2026-03-15 18:10:09'),(32,'Raheem Grady','tod.boehm@example.org',4143.00,8,1,0,'2026-03-15 18:10:09','2026-03-15 18:10:09'),(33,'Francisco Dach','ryley55@example.org',8924.00,6,1,0,'2026-03-15 18:10:17','2026-03-15 18:10:17'),(34,'Mustafa Rau','chloe.willms@example.net',9337.00,10,1,0,'2026-03-15 18:10:17','2026-03-15 18:10:17'),(35,'Mr. Monserrate Bashirian DDS','murray.toby@example.org',7442.00,8,1,0,'2026-03-15 18:10:17','2026-03-15 18:10:17'),(36,'Friedrich Bednar','weimann.juanita@example.com',5014.00,7,1,0,'2026-03-15 18:10:17','2026-03-15 18:10:17'),(37,'Layla Bartell','lucy.gusikowski@example.com',2394.00,6,1,0,'2026-03-15 18:10:17','2026-03-15 18:10:17'),(38,'Miss Sally Tromp','rubye07@example.net',2399.00,7,1,0,'2026-03-15 18:10:17','2026-03-15 18:10:17'),(39,'Alexandria Macejkovic','anna.pollich@example.net',2716.00,7,1,0,'2026-03-15 18:10:17','2026-03-15 18:10:17'),(40,'Benny Dach','conroy.nicholas@example.org',4359.00,9,1,0,'2026-03-15 18:10:17','2026-03-15 18:10:17'),(41,'Mrs. Veda Bergstrom','martin25@example.net',5377.00,1,1,0,'2026-03-15 18:10:17','2026-03-15 18:10:17'),(42,'Mylene Ritchie','nkozey@example.com',9017.00,7,1,0,'2026-03-15 18:10:17','2026-03-15 18:10:17');
/*!40000 ALTER TABLE `employees` ENABLE KEYS */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_03_15_194729_create_personal_access_tokens_table',1),(5,'2026_03_15_202435_create_positions_table',1),(6,'2026_03_15_202605_create_employees_table',1),(7,'2026_03_15_202706_create_salary_histories_table',1),(8,'2026_03_15_202729_create_employee_logs_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
INSERT INTO `personal_access_tokens` VALUES (1,'App\\Models\\User',1,'api-token','8b25171a28bb579235862888e600e356513d2751dd0636fbf6a25e06887c7ab5','[\"*\"]',NULL,NULL,'2026-03-15 17:50:36','2026-03-15 17:50:36'),(2,'App\\Models\\User',1,'api-token','096178f6a498845b47d99e7251f3aed4b80d10a060e921c268f4f52eabce3732','[\"*\"]','2026-03-15 18:00:47',NULL,'2026-03-15 17:53:23','2026-03-15 18:00:47');
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `positions`
--

DROP TABLE IF EXISTS `positions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `positions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `positions`
--

LOCK TABLES `positions` WRITE;
/*!40000 ALTER TABLE `positions` DISABLE KEYS */;
INSERT INTO `positions` VALUES (1,'Food Service Manager','Eum magni nam consequatur.','2026-03-15 17:47:34','2026-03-15 17:47:34'),(2,'Pharmacy Aide','Necessitatibus corrupti voluptatum aut et doloribus in suscipit.','2026-03-15 17:47:34','2026-03-15 17:47:34'),(3,'Software Engineer','Qui harum minus aut.','2026-03-15 17:47:34','2026-03-15 17:47:34'),(4,'Sales and Related Workers','Maiores quia id ducimus molestiae.','2026-03-15 17:47:34','2026-03-15 17:47:34'),(5,'Elementary School Teacher','Dicta rem veritatis sunt in sapiente minus.','2026-03-15 17:47:34','2026-03-15 17:47:34'),(6,'Oil Service Unit Operator','Sunt quam quibusdam optio facilis.','2026-03-15 17:47:34','2026-03-15 17:47:34'),(7,'Lifeguard','Possimus optio ut quia est hic sint.','2026-03-15 17:47:34','2026-03-15 17:47:34'),(8,'Photographic Processing Machine Operator','Facere vel sunt veniam nulla.','2026-03-15 17:47:34','2026-03-15 17:47:34'),(9,'Compliance Officers','Sed soluta consectetur adipisci iusto sit.','2026-03-15 17:47:34','2026-03-15 17:47:34'),(10,'Credit Checker','Voluptatum qui blanditiis possimus minima laborum illo aut.','2026-03-15 17:47:34','2026-03-15 17:47:34');
/*!40000 ALTER TABLE `positions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `salary_histories`
--

DROP TABLE IF EXISTS `salary_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `salary_histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint(20) unsigned NOT NULL,
  `old_salary` decimal(10,2) NOT NULL,
  `new_salary` decimal(10,2) NOT NULL,
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `salary_histories_employee_id_foreign` (`employee_id`),
  CONSTRAINT `salary_histories_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salary_histories`
--

LOCK TABLES `salary_histories` WRITE;
/*!40000 ALTER TABLE `salary_histories` DISABLE KEYS */;
/*!40000 ALTER TABLE `salary_histories` ENABLE KEYS */;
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
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin User','admin@hr.com','2026-03-15 17:47:34','$2y$12$ZB.Bhm6eMIc35bLP8lHH0u4/DK3SeTjdgNIl5yCvXsXKDra/ArgD2','z0BGmmU3zv','2026-03-15 17:47:34','2026-03-15 17:47:34');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-03-17 21:37:40
