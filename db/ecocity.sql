-- MySQL dump 10.13  Distrib 8.0.44, for Win64 (x86_64)
--
-- Host: 127.0.1.30    Database: ecocity
-- ------------------------------------------------------
-- Server version	8.0.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `applications`
--

DROP TABLE IF EXISTS `applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `team` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direction_id` bigint unsigned NOT NULL,
  `times` json NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `applications_direction_id_foreign` (`direction_id`),
  KEY `applications_name_index` (`name`),
  KEY `applications_email_index` (`email`),
  KEY `applications_phone_index` (`phone`),
  KEY `applications_team_index` (`team`),
  KEY `applications_status_index` (`status`),
  CONSTRAINT `applications_direction_id_foreign` FOREIGN KEY (`direction_id`) REFERENCES `directions` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `audit`
--

DROP TABLE IF EXISTS `audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `object` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target` int DEFAULT NULL,
  `changes` json NOT NULL,
  `ip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_user_id_foreign` (`user_id`),
  KEY `audit_action_index` (`action`),
  KEY `audit_object_index` (`object`),
  KEY `audit_target_index` (`target`),
  KEY `audit_ip_index` (`ip`),
  CONSTRAINT `audit_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint unsigned NOT NULL,
  `team_id` bigint unsigned NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `active_team` bigint unsigned GENERATED ALWAYS AS (if((`status` in (_utf8mb4'yes',_utf8mb4'wait')),`team_id`,NULL)) STORED,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookings_event_id_active_team_unique` (`event_id`,`active_team`),
  KEY `bookings_team_id_foreign` (`team_id`),
  KEY `bookings_status_index` (`status`),
  CONSTRAINT `bookings_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`),
  CONSTRAINT `bookings_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `directions`
--

DROP TABLE IF EXISTS `directions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `directions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `directions_name_index` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direction_id` bigint unsigned NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `starts` datetime NOT NULL,
  `ends` datetime NOT NULL,
  `opens` datetime NOT NULL,
  `closes` datetime NOT NULL,
  `capacity` int NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `version` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `events_direction_id_foreign` (`direction_id`),
  KEY `events_name_index` (`name`),
  KEY `events_address_index` (`address`),
  KEY `events_starts_index` (`starts`),
  KEY `events_ends_index` (`ends`),
  KEY `events_opens_index` (`opens`),
  KEY `events_closes_index` (`closes`),
  KEY `events_capacity_index` (`capacity`),
  KEY `events_status_index` (`status`),
  KEY `events_image_index` (`image`),
  KEY `events_version_index` (`version`),
  CONSTRAINT `events_direction_id_foreign` FOREIGN KEY (`direction_id`) REFERENCES `directions` (`id`),
  CONSTRAINT `events_chk_1` CHECK ((`capacity` > 0)),
  CONSTRAINT `events_chk_2` CHECK ((`ends` > `starts`)),
  CONSTRAINT `events_chk_3` CHECK ((`closes` >= `opens`))
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `history`
--

DROP TABLE IF EXISTS `history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `history` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `previous` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `history_event_id_foreign` (`event_id`),
  KEY `history_user_id_foreign` (`user_id`),
  KEY `history_previous_index` (`previous`),
  KEY `history_status_index` (`status`),
  CONSTRAINT `history_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`),
  CONSTRAINT `history_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `invites`
--

DROP TABLE IF EXISTS `invites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invites` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `team_id` bigint unsigned NOT NULL,
  `digest` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires` datetime NOT NULL,
  `uses` int NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invites_digest_unique` (`digest`),
  KEY `invites_team_id_foreign` (`team_id`),
  KEY `invites_expires_index` (`expires`),
  KEY `invites_uses_index` (`uses`),
  KEY `invites_revoked_index` (`revoked`),
  CONSTRAINT `invites_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `members`
--

DROP TABLE IF EXISTS `members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `team_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `ended` datetime DEFAULT NULL,
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active_user` bigint unsigned GENERATED ALWAYS AS (if((`ended` is null),`user_id`,NULL)) STORED,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `members_active_user_unique` (`active_user`),
  KEY `members_team_id_foreign` (`team_id`),
  KEY `members_user_id_foreign` (`user_id`),
  KEY `members_ended_index` (`ended`),
  KEY `members_reason_index` (`reason`),
  CONSTRAINT `members_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`),
  CONSTRAINT `members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `notices`
--

DROP TABLE IF EXISTS `notices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `seen` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notices_user_id_foreign` (`user_id`),
  KEY `notices_seen_index` (`seen`),
  CONSTRAINT `notices_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `participants`
--

DROP TABLE IF EXISTS `participants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `participants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `present` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `participants_booking_id_user_id_unique` (`booking_id`,`user_id`),
  KEY `participants_user_id_foreign` (`user_id`),
  KEY `participants_present_index` (`present`),
  CONSTRAINT `participants_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`),
  CONSTRAINT `participants_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `requests`
--

DROP TABLE IF EXISTS `requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `team_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `requests_team_id_foreign` (`team_id`),
  KEY `requests_user_id_foreign` (`user_id`),
  KEY `requests_status_index` (`status`),
  KEY `requests_reason_index` (`reason`),
  CONSTRAINT `requests_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`),
  CONSTRAINT `requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `teams`
--

DROP TABLE IF EXISTS `teams`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `teams` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `captain_id` bigint unsigned DEFAULT NULL,
  `ended` datetime DEFAULT NULL,
  `active_name` varchar(255) COLLATE utf8mb4_unicode_ci GENERATED ALWAYS AS (if((`ended` is null),`name`,NULL)) STORED,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `teams_active_name_unique` (`active_name`),
  KEY `teams_captain_id_foreign` (`captain_id`),
  KEY `teams_name_index` (`name`),
  KEY `teams_ended_index` (`ended`),
  CONSTRAINT `teams_captain_id_foreign` FOREIGN KEY (`captain_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `admin` tinyint(1) NOT NULL DEFAULT '0',
  `temporary` tinyint(1) NOT NULL DEFAULT '0',
  `blocked` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_phone_unique` (`phone`),
  KEY `users_name_index` (`name`),
  KEY `users_created_at_index` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
-- MySQL dump 10.13  Distrib 8.0.44, for Win64 (x86_64)
--
-- Host: 127.0.1.30    Database: ecocity
-- ------------------------------------------------------
-- Server version	8.0.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1);
INSERT INTO `migrations` VALUES (2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO `migrations` VALUES (3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO `migrations` VALUES (4,'2026_01_01_000000_platform',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Адриан Сергеевич Иванов','user01@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345601',0,0,NULL);
INSERT INTO `users` VALUES (2,'Донат Дмитриевич Кабанов','user02@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345602',0,0,NULL);
INSERT INTO `users` VALUES (3,'Ситникова Ника Борисовна','user03@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345603',0,0,NULL);
INSERT INTO `users` VALUES (4,'Наталья Александровна Гущина','user04@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345604',0,0,NULL);
INSERT INTO `users` VALUES (5,'Кондратьев Аркадий Андреевич','user05@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345605',0,0,NULL);
INSERT INTO `users` VALUES (6,'Юлия Евгеньевна Стрелкова','user06@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345606',0,0,NULL);
INSERT INTO `users` VALUES (7,'Таисия Львовна Блохина','user07@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345607',0,0,NULL);
INSERT INTO `users` VALUES (8,'Кузьма Дмитриевич Прохоров','user08@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345608',0,0,NULL);
INSERT INTO `users` VALUES (9,'Рената Фёдоровна Щербакова','user09@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345609',0,0,NULL);
INSERT INTO `users` VALUES (10,'Яковлева Эльвира Сергеевна','user10@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345610',0,0,NULL);
INSERT INTO `users` VALUES (11,'Ларионов Валерий Фёдорович','user11@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345611',0,0,NULL);
INSERT INTO `users` VALUES (12,'Никифоров Тимур Сергеевич','user12@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345612',0,0,NULL);
INSERT INTO `users` VALUES (13,'Харитонова Софья Максимовна','user13@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345613',0,0,NULL);
INSERT INTO `users` VALUES (14,'Сорокина Василиса Борисовна','user14@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345614',0,0,NULL);
INSERT INTO `users` VALUES (15,'Захарова Нина Ивановна','user15@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345615',0,0,NULL);
INSERT INTO `users` VALUES (16,'Воронова Лидия Фёдоровна','user16@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345616',0,0,NULL);
INSERT INTO `users` VALUES (17,'Большакова Злата Александровна','user17@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345617',0,0,NULL);
INSERT INTO `users` VALUES (18,'Изольда Дмитриевна Воронцова','user18@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345618',0,0,NULL);
INSERT INTO `users` VALUES (19,'Злата Владимировна Баранова','user19@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345619',0,0,NULL);
INSERT INTO `users` VALUES (20,'Михайлов Адам Борисович','user20@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345620',0,0,NULL);
INSERT INTO `users` VALUES (21,'Болеслав Фёдорович Кудряшов','user21@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345621',0,0,NULL);
INSERT INTO `users` VALUES (22,'Носова Вера Евгеньевна','user22@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345622',0,0,NULL);
INSERT INTO `users` VALUES (23,'Кристина Андреевна Полякова','user23@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345623',0,0,NULL);
INSERT INTO `users` VALUES (24,'Зуев Богдан Львович','user24@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345624',0,0,NULL);
INSERT INTO `users` VALUES (25,'Игнатьева Варвара Максимовна','user25@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345625',0,0,NULL);
INSERT INTO `users` VALUES (26,'Клементина Сергеевна Романова','user26@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345626',0,0,NULL);
INSERT INTO `users` VALUES (27,'Диана Владимировна Ефимова','user27@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345627',0,0,NULL);
INSERT INTO `users` VALUES (28,'Котов Ярослав Фёдорович','user28@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345628',0,0,NULL);
INSERT INTO `users` VALUES (29,'Олеся Ивановна Константинова','user29@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345629',0,0,NULL);
INSERT INTO `users` VALUES (30,'Василиса Владимировна Мамонтова','user30@ecocity.wsk',NULL,'$2y$12$iSJclgLQpGlKjTn.q1C.6OMuhyLbc/3EGva/gikhDb8ZKX9zCNSiK',NULL,'2026-10-19 05:19:49','2026-12-18 05:19:49','+77012345630',0,0,'Нарушение правил сообщества');
INSERT INTO `users` VALUES (31,'Администратор EcoCity','admin@ecocity.wsk',NULL,'$2y$12$Uv4cMTitFDn3ODh2bCWubexs5S2/X0Wer7dCEmx9iEmOdu5jCBYIu',NULL,'2026-10-19 05:19:50','2026-12-18 05:19:50',NULL,1,0,NULL);
INSERT INTO `users` VALUES (32,'Второй администратор','admin2@ecocity.wsk',NULL,'$2y$12$RjN41ANPrq8I0A8QyiJIquhLbZ4R9IO9hyW8.mGj0EoECmY2fdcze',NULL,'2026-10-19 05:19:50','2026-12-18 05:19:50',NULL,1,0,NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `directions`
--

LOCK TABLES `directions` WRITE;
/*!40000 ALTER TABLE `directions` DISABLE KEYS */;
INSERT INTO `directions` VALUES (1,'Уборка парков и скверов','2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `directions` VALUES (2,'Очистка берегов водоёмов','2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `directions` VALUES (3,'Уборка городских улиц','2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `directions` VALUES (4,'Озеленение территорий','2026-12-18 05:19:50','2026-12-18 05:19:50');
/*!40000 ALTER TABLE `directions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `teams`
--

LOCK TABLES `teams` WRITE;
/*!40000 ALTER TABLE `teams` DISABLE KEYS */;
INSERT INTO `teams` (`id`, `name`, `description`, `captain_id`, `ended`, `created_at`, `updated_at`) VALUES (1,'Зелёный патруль',NULL,1,NULL,'2026-11-03 05:19:50','2026-12-18 05:19:50');
INSERT INTO `teams` (`id`, `name`, `description`, `captain_id`, `ended`, `created_at`, `updated_at`) VALUES (2,'Чистый берег',NULL,6,NULL,'2026-11-03 05:19:50','2026-12-18 05:19:50');
INSERT INTO `teams` (`id`, `name`, `description`, `captain_id`, `ended`, `created_at`, `updated_at`) VALUES (3,'Эко-десант',NULL,13,NULL,'2026-11-03 05:19:50','2026-12-18 05:19:50');
INSERT INTO `teams` (`id`, `name`, `description`, `captain_id`, `ended`, `created_at`, `updated_at`) VALUES (4,'Листопад',NULL,21,NULL,'2026-11-03 05:19:50','2026-12-18 05:19:50');
INSERT INTO `teams` (`id`, `name`, `description`, `captain_id`, `ended`, `created_at`, `updated_at`) VALUES (5,'Городские садовники',NULL,24,NULL,'2026-11-03 05:19:50','2026-12-18 05:19:50');
INSERT INTO `teams` (`id`, `name`, `description`, `captain_id`, `ended`, `created_at`, `updated_at`) VALUES (6,'Одиночка',NULL,26,NULL,'2026-11-03 05:19:50','2026-12-18 05:19:50');
INSERT INTO `teams` (`id`, `name`, `description`, `captain_id`, `ended`, `created_at`, `updated_at`) VALUES (7,'Старая гвардия',NULL,NULL,'2026-11-18 10:19:50','2026-11-03 05:19:50','2026-12-18 05:19:50');
/*!40000 ALTER TABLE `teams` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `members`
--

LOCK TABLES `members` WRITE;
/*!40000 ALTER TABLE `members` DISABLE KEYS */;
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (1,1,1,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (2,1,2,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (3,1,3,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (4,1,4,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (5,1,5,NULL,NULL,'2026-12-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (6,2,6,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (7,2,7,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (8,2,8,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (9,2,9,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (10,2,10,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (11,2,11,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (12,2,12,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (13,3,13,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (14,3,14,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (15,3,15,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (16,3,16,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (17,3,17,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (18,3,18,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (19,3,19,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (20,3,20,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (21,4,21,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (22,4,22,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (23,4,23,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (24,5,24,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (25,5,25,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (26,6,26,NULL,NULL,'2026-11-08 05:19:50','2026-12-18 05:19:50');
INSERT INTO `members` (`id`, `team_id`, `user_id`, `ended`, `reason`, `created_at`, `updated_at`) VALUES (27,7,27,'2026-11-18 10:19:50','Команда расформирована','2026-11-08 05:19:50','2026-12-18 05:19:50');
/*!40000 ALTER TABLE `members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `requests`
--

LOCK TABLES `requests` WRITE;
/*!40000 ALTER TABLE `requests` DISABLE KEYS */;
INSERT INTO `requests` VALUES (1,4,27,'pending',NULL,'2026-12-17 05:19:50','2026-12-18 03:19:50');
INSERT INTO `requests` VALUES (2,1,28,'pending',NULL,'2026-12-17 05:19:50','2026-12-18 03:19:50');
INSERT INTO `requests` VALUES (3,3,28,'pending',NULL,'2026-12-17 05:19:50','2026-12-18 03:19:50');
INSERT INTO `requests` VALUES (4,2,29,'no',NULL,'2026-12-17 05:19:50','2026-12-18 03:19:50');
/*!40000 ALTER TABLE `requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `invites`
--

LOCK TABLES `invites` WRITE;
/*!40000 ALTER TABLE `invites` DISABLE KEYS */;
INSERT INTO `invites` VALUES (1,2,'cbd8f1b417015a1fc501b5f27bf3ec16a9d7bf1339ee6a2d7010785cbfd72049','2026-12-21 10:19:50',0,0,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `invites` VALUES (2,2,'81c799a9f61191b9b7fd95abc388644848070f5c6e54e6716675239ea526ae04','2026-12-18 09:19:50',0,0,'2026-12-18 05:19:50','2026-12-18 05:19:50');
/*!40000 ALTER TABLE `invites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `events`
--

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES (1,'Субботник в Центральном парке',1,'Астана, Центральный парк','Очистим аллеи от мусора и соберём сухие ветки вдоль прогулочных дорожек.','2026-12-25 05:00:00','2026-12-25 09:00:00','2026-12-12 19:00:00','2026-12-23 18:00:00',20,'open',NULL,NULL,1,'2026-11-12 05:19:50','2026-12-18 05:19:50');
INSERT INTO `events` VALUES (2,'Очистка берега реки Есиль',2,'Астана, Мост «Атырау»','Соберём пластик и стекло у воды, передадим отходы на переработку.','2026-12-25 08:00:00','2026-12-25 12:00:00','2026-12-12 19:00:00','2026-12-24 18:00:00',15,'open',NULL,NULL,1,'2026-11-12 05:19:50','2026-12-18 05:19:50');
INSERT INTO `events` VALUES (3,'Чистые улицы Старого города',3,'Астана, ул. Кенесары, 15','Очистим тротуары и дворы вместе с соседями. Перчатки и мешки выдадим на месте.','2026-12-30 04:00:00','2026-12-30 07:00:00','2026-12-14 19:00:00','2026-12-28 18:00:00',10,'open',NULL,NULL,1,'2026-11-12 05:19:50','2026-12-18 05:19:50');
INSERT INTO `events` VALUES (4,'Высадка деревьев в сквере Победы',4,'Астана, Сквер Победы','Посадим молодые деревья и подготовим почву. Садовый инвентарь предоставим.','2026-12-20 05:00:00','2026-12-20 10:00:00','2026-12-07 19:00:00','2026-12-17 18:00:00',30,'closed',NULL,NULL,1,'2026-11-12 05:19:50','2026-12-18 05:19:50');
INSERT INTO `events` VALUES (5,'Весенняя уборка набережной',2,'Астана, Набережная Есиля','Соберём пластик и стекло у воды, передадим отходы на переработку.','2026-11-28 05:00:00','2026-11-28 08:00:00','2026-11-12 19:00:00','2026-11-26 18:00:00',25,'done',NULL,NULL,1,'2026-11-12 05:19:50','2026-12-18 05:19:50');
INSERT INTO `events` VALUES (6,'Эко-марафон',3,'Астана, Площадь Республики','Очистим тротуары и дворы вместе с соседями. Перчатки и мешки выдадим на месте.','2027-01-02 03:00:00','2027-01-02 07:00:00','2026-12-07 19:00:00','2026-12-28 18:00:00',50,'cancelled','Неблагоприятный прогноз погоды: штормовое предупреждение',NULL,1,'2026-11-12 05:19:50','2026-12-18 05:19:50');
INSERT INTO `events` VALUES (7,'Озеленение школьного двора',4,'Астана, Школа № 8','Посадим молодые деревья и подготовим почву. Садовый инвентарь предоставим.','2027-01-17 05:00:00','2027-01-17 08:00:00','2026-12-22 19:00:00','2027-01-12 18:00:00',20,'draft',NULL,NULL,1,'2026-11-12 05:19:50','2026-12-18 05:19:50');
INSERT INTO `events` VALUES (8,'Уборка лесопарка',1,'Астана, Лесопарк','Очистим аллеи от мусора и соберём сухие ветки вдоль прогулочных дорожек.','2027-01-12 05:00:00','2027-01-12 09:00:00','2026-12-19 19:00:00','2027-01-07 18:00:00',40,'open',NULL,NULL,1,'2026-11-12 05:19:50','2026-12-18 05:19:50');
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `history`
--

LOCK TABLES `history` WRITE;
/*!40000 ALTER TABLE `history` DISABLE KEYS */;
INSERT INTO `history` VALUES (1,1,31,'draft','open',NULL,'2026-12-12 14:00:00','2026-12-18 05:19:50');
INSERT INTO `history` VALUES (2,2,31,'draft','open',NULL,'2026-12-12 14:00:00','2026-12-18 05:19:50');
INSERT INTO `history` VALUES (3,3,31,'draft','open',NULL,'2026-12-14 14:00:00','2026-12-18 05:19:50');
INSERT INTO `history` VALUES (4,4,31,'draft','open',NULL,'2026-12-07 14:00:00','2026-12-18 05:19:50');
INSERT INTO `history` VALUES (5,4,31,'open','closed',NULL,'2026-12-17 13:00:00','2026-12-18 05:19:50');
INSERT INTO `history` VALUES (6,5,31,'draft','open',NULL,'2026-11-12 14:00:00','2026-12-18 05:19:50');
INSERT INTO `history` VALUES (7,5,31,'open','closed',NULL,'2026-11-26 13:00:00','2026-12-18 05:19:50');
INSERT INTO `history` VALUES (8,5,31,'closed','done',NULL,'2026-11-28 03:00:00','2026-12-18 05:19:50');
INSERT INTO `history` VALUES (9,6,31,'draft','open',NULL,'2026-12-07 14:00:00','2026-12-18 05:19:50');
INSERT INTO `history` VALUES (10,6,31,'open','cancelled',NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `history` VALUES (11,8,31,'draft','open',NULL,'2026-12-17 14:00:00','2026-12-18 05:19:50');
/*!40000 ALTER TABLE `history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` (`id`, `event_id`, `team_id`, `status`, `reason`, `created_at`, `updated_at`) VALUES (1,1,1,'yes',NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `bookings` (`id`, `event_id`, `team_id`, `status`, `reason`, `created_at`, `updated_at`) VALUES (2,1,2,'yes',NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `bookings` (`id`, `event_id`, `team_id`, `status`, `reason`, `created_at`, `updated_at`) VALUES (3,2,3,'yes',NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `bookings` (`id`, `event_id`, `team_id`, `status`, `reason`, `created_at`, `updated_at`) VALUES (4,3,3,'yes',NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `bookings` (`id`, `event_id`, `team_id`, `status`, `reason`, `created_at`, `updated_at`) VALUES (5,3,1,'wait',NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `bookings` (`id`, `event_id`, `team_id`, `status`, `reason`, `created_at`, `updated_at`) VALUES (6,4,4,'yes',NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `bookings` (`id`, `event_id`, `team_id`, `status`, `reason`, `created_at`, `updated_at`) VALUES (7,4,5,'yes',NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `bookings` (`id`, `event_id`, `team_id`, `status`, `reason`, `created_at`, `updated_at`) VALUES (8,5,1,'yes',NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `bookings` (`id`, `event_id`, `team_id`, `status`, `reason`, `created_at`, `updated_at`) VALUES (9,5,3,'yes',NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `bookings` (`id`, `event_id`, `team_id`, `status`, `reason`, `created_at`, `updated_at`) VALUES (10,6,2,'cancelled',NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `participants`
--

LOCK TABLES `participants` WRITE;
/*!40000 ALTER TABLE `participants` DISABLE KEYS */;
INSERT INTO `participants` VALUES (1,1,1,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (2,1,2,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (3,1,3,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (4,1,4,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (5,1,5,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (6,2,6,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (7,2,7,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (8,2,8,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (9,2,9,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (10,2,10,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (11,2,11,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (12,2,12,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (13,3,13,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (14,3,14,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (15,3,15,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (16,3,16,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (17,3,17,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (18,3,18,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (19,3,19,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (20,3,20,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (21,4,13,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (22,4,14,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (23,4,15,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (24,4,16,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (25,4,17,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (26,4,18,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (27,4,19,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (28,4,20,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (29,5,1,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (30,5,2,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (31,5,3,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (32,5,4,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (33,5,5,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (34,6,21,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (35,6,22,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (36,6,23,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (37,7,24,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (38,7,25,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (39,8,1,1,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (40,8,2,1,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (41,8,3,1,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (42,8,4,1,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (43,9,13,1,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (44,9,14,1,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (45,9,15,1,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (46,9,16,1,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (47,9,17,1,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (48,9,18,1,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (49,9,19,0,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (50,9,20,0,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (51,10,6,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (52,10,7,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (53,10,8,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (54,10,9,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (55,10,10,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (56,10,11,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `participants` VALUES (57,10,12,NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
/*!40000 ALTER TABLE `participants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `applications`
--

LOCK TABLES `applications` WRITE;
/*!40000 ALTER TABLE `applications` DISABLE KEYS */;
INSERT INTO `applications` VALUES (1,'Фролова Рената Львовна','guest0@example.org','+77025554400',NULL,1,'[\"Выходные дни\"]',NULL,'pending',NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `applications` VALUES (2,'Никитин Тарас Борисович','guest1@example.org','+77025554401','Листопад',1,'[\"Выходные дни\"]',NULL,'pending',NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `applications` VALUES (3,'Елизавета Борисовна Смирнова','guest2@example.org','+77025554402','Новые лица',1,'[\"Выходные дни\"]',NULL,'pending',NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `applications` VALUES (4,'Олеся Ивановна Константинова','user29@ecocity.wsk','+77012345629',NULL,1,'[\"Выходные дни\"]',NULL,'yes',NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `applications` VALUES (5,'Оксана Ивановна Воробьёва','guest4@example.org','+77025554404',NULL,1,'[\"Выходные дни\"]',NULL,'no',NULL,'2026-12-18 05:19:50','2026-12-18 05:19:50');
/*!40000 ALTER TABLE `applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `notices`
--

LOCK TABLES `notices` WRITE;
/*!40000 ALTER TABLE `notices` DISABLE KEYS */;
INSERT INTO `notices` VALUES (1,1,'Добро пожаловать',1,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `notices` VALUES (2,1,'Команда зарегистрирована',0,'2026-12-18 05:19:50','2026-12-18 05:19:50');
INSERT INTO `notices` VALUES (3,1,'Новая заявка',0,'2026-12-18 05:19:50','2026-12-18 05:19:50');
/*!40000 ALTER TABLE `notices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `audit`
--

LOCK TABLES `audit` WRITE;
/*!40000 ALTER TABLE `audit` DISABLE KEYS */;
/*!40000 ALTER TABLE `audit` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
