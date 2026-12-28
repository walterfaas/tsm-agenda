# ************************************************************
# Sequel Ace SQL dump
# Version 20117
#
# https://sequel-ace.com/
# https://github.com/Sequel-Ace/Sequel-Ace
#
# Host: localhost (MySQL 9.6.0)
# Database: tsm_agenda
# Generation Time: 2026-12-28 08:13:39 +0000
# ************************************************************


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
SET NAMES utf8mb4;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE='NO_AUTO_VALUE_ON_ZERO', SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


# Dump of table cache
# ------------------------------------------------------------

DROP TABLE IF EXISTS `cache`;

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;

INSERT INTO `cache` (`key`, `value`, `expiration`)
VALUES
	('tsm-agenda-cache-5c785c036466adea360111aa28563bfd556b5fba','i:2;',1798051036),
	('tsm-agenda-cache-5c785c036466adea360111aa28563bfd556b5fba:timer','i:1798051036;',1798051036),
	('tsm-agenda-cache-a75f3f172bfb296f2e10cbfc6dfc1883','i:3;',1798051036),
	('tsm-agenda-cache-a75f3f172bfb296f2e10cbfc6dfc1883:timer','i:1798051036;',1798051036),
	('tsm-agenda-cache-event_settings.id','i:1;',1798051036);

/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table cache_locks
# ------------------------------------------------------------

DROP TABLE IF EXISTS `cache_locks`;

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table days
# ------------------------------------------------------------

DROP TABLE IF EXISTS `days`;

CREATE TABLE `days` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `days_date_unique` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `days` WRITE;
/*!40000 ALTER TABLE `days` DISABLE KEYS */;

INSERT INTO `days` (`id`, `date`, `label`, `sort_order`, `created_at`, `updated_at`)
VALUES
	(1,'2026-12-23','Dag 1 — Kick-off',1,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(2,'2026-12-24','Dag 2 — Social',2,'2026-12-23 15:05:32','2026-12-23 15:05:32');

/*!40000 ALTER TABLE `days` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table devices
# ------------------------------------------------------------

DROP TABLE IF EXISTS `devices`;

CREATE TABLE `devices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `lesson_group_id` bigint unsigned DEFAULT NULL,
  `first_seen_at` timestamp NOT NULL,
  `last_seen_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `devices_uuid_unique` (`uuid`),
  KEY `devices_lesson_group_id_foreign` (`lesson_group_id`),
  CONSTRAINT `devices_lesson_group_id_foreign` FOREIGN KEY (`lesson_group_id`) REFERENCES `lesson_groups` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `devices` WRITE;
/*!40000 ALTER TABLE `devices` DISABLE KEYS */;

INSERT INTO `devices` (`id`, `uuid`, `display_name`, `user_agent`, `lesson_group_id`, `first_seen_at`, `last_seen_at`, `created_at`, `updated_at`)
VALUES
	(1,'c971613e-1d9a-41fd-9d2c-513f42f7e7cf',NULL,'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36',2,'2026-12-23 17:52:58','2026-12-23 18:36:16','2026-12-23 17:52:58','2026-12-23 18:36:16');

/*!40000 ALTER TABLE `devices` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table event_settings
# ------------------------------------------------------------

DROP TABLE IF EXISTS `event_settings`;

CREATE TABLE `event_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `app_active` tinyint(1) NOT NULL DEFAULT '1',
  `event_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'TripleStepMadness',
  `timezone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Europe/Amsterdam',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `event_settings` WRITE;
/*!40000 ALTER TABLE `event_settings` DISABLE KEYS */;

INSERT INTO `event_settings` (`id`, `app_active`, `event_name`, `timezone`, `created_at`, `updated_at`)
VALUES
	(1,1,'TripleStepMadness','Europe/Amsterdam','2026-12-23 15:05:32','2026-12-23 15:05:32');

/*!40000 ALTER TABLE `event_settings` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table failed_jobs
# ------------------------------------------------------------

DROP TABLE IF EXISTS `failed_jobs`;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table instructors
# ------------------------------------------------------------

DROP TABLE IF EXISTS `instructors`;

CREATE TABLE `instructors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `instructors` WRITE;
/*!40000 ALTER TABLE `instructors` DISABLE KEYS */;

INSERT INTO `instructors` (`id`, `name`, `sort_order`, `created_at`, `updated_at`)
VALUES
	(1,'Jamie & Kim',1,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(2,'Noah & Eva',2,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(3,'TSM team',3,'2026-12-23 15:05:32','2026-12-23 15:05:32');

/*!40000 ALTER TABLE `instructors` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table job_batches
# ------------------------------------------------------------

DROP TABLE IF EXISTS `job_batches`;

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



# Dump of table jobs
# ------------------------------------------------------------

DROP TABLE IF EXISTS `jobs`;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table lesson_groups
# ------------------------------------------------------------

DROP TABLE IF EXISTS `lesson_groups`;

CREATE TABLE `lesson_groups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lesson_groups_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `lesson_groups` WRITE;
/*!40000 ALTER TABLE `lesson_groups` DISABLE KEYS */;

INSERT INTO `lesson_groups` (`id`, `name`, `code`, `sort_order`, `created_at`, `updated_at`)
VALUES
	(1,'Groep Boogie Aa','BW-A',1,'2026-12-23 15:05:32','2026-12-23 18:10:06'),
	(2,'Groep Lindy B','LH-B',2,'2026-12-23 15:05:32','2026-12-23 15:05:32');

/*!40000 ALTER TABLE `lesson_groups` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table lessons
# ------------------------------------------------------------

DROP TABLE IF EXISTS `lessons`;

CREATE TABLE `lessons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `time_slot_id` bigint unsigned NOT NULL,
  `lesson_group_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `instructor_id` bigint unsigned DEFAULT NULL,
  `location_id` bigint unsigned DEFAULT NULL,
  `dance_style` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lessons_time_slot_id_foreign` (`time_slot_id`),
  KEY `lessons_lesson_group_id_foreign` (`lesson_group_id`),
  KEY `lessons_instructor_id_foreign` (`instructor_id`),
  KEY `lessons_location_id_foreign` (`location_id`),
  CONSTRAINT `lessons_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `lessons_lesson_group_id_foreign` FOREIGN KEY (`lesson_group_id`) REFERENCES `lesson_groups` (`id`) ON DELETE SET NULL,
  CONSTRAINT `lessons_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `lessons_time_slot_id_foreign` FOREIGN KEY (`time_slot_id`) REFERENCES `time_slots` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `lessons` WRITE;
/*!40000 ALTER TABLE `lessons` DISABLE KEYS */;

INSERT INTO `lessons` (`id`, `time_slot_id`, `lesson_group_id`, `title`, `instructor_id`, `location_id`, `dance_style`, `notes`, `sort_order`, `created_at`, `updated_at`)
VALUES
	(1,1,1,'Boogie basics',1,1,'boogie_woogie',NULL,1,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(2,1,2,'Lindy hop swing-out',2,2,'lindy_hop',NULL,2,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(3,2,1,'Boogie basics',1,1,'boogie_woogie',NULL,1,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(4,2,2,'Lindy hop swing-out',2,2,'lindy_hop',NULL,2,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(5,3,1,'Boogie basics',1,1,'boogie_woogie',NULL,1,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(6,3,2,'Lindy hop swing-out',2,2,'lindy_hop',NULL,2,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(7,3,NULL,'Gemeenschappelijke warming-up',3,3,'both',NULL,0,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(8,4,1,'Boogie basics',1,1,'boogie_woogie',NULL,1,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(9,4,2,'Lindy hop swing-out',2,2,'lindy_hop',NULL,2,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(10,5,1,'Boogie basics',1,1,'boogie_woogie',NULL,1,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(11,5,2,'Lindy hop swing-out',2,2,'lindy_hop',NULL,2,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(12,6,1,'Boogie variaties',1,1,'boogie_woogie',NULL,1,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(13,6,2,'Lindy combos',2,2,'lindy_hop',NULL,2,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(14,7,1,'Boogie variaties',1,1,'boogie_woogie',NULL,1,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(15,7,2,'Lindy combos',2,2,'lindy_hop',NULL,2,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(16,8,1,'Boogie variaties',1,1,'boogie_woogie',NULL,1,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(17,8,2,'Lindy combos',2,2,'lindy_hop',NULL,2,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(18,8,NULL,'Gemeenschappelijke warming-up',3,3,'both',NULL,0,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(19,9,1,'Boogie variaties',1,1,'boogie_woogie',NULL,1,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(20,9,2,'Lindy combos',2,2,'lindy_hop',NULL,2,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(21,10,1,'Boogie variaties',1,1,'boogie_woogie',NULL,1,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(22,10,2,'Lindy combos',2,2,'lindy_hop',NULL,2,'2026-12-23 15:05:32','2026-12-23 15:05:32');

/*!40000 ALTER TABLE `lessons` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table locations
# ------------------------------------------------------------

DROP TABLE IF EXISTS `locations`;

CREATE TABLE `locations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `locations` WRITE;
/*!40000 ALTER TABLE `locations` DISABLE KEYS */;

INSERT INTO `locations` (`id`, `name`, `sort_order`, `created_at`, `updated_at`)
VALUES
	(1,'Zaal 1',1,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(2,'Zaal 2',2,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(3,'Main hall',3,'2026-12-23 15:05:32','2026-12-23 15:05:32');

/*!40000 ALTER TABLE `locations` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table migrations
# ------------------------------------------------------------

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;

INSERT INTO `migrations` (`id`, `migration`, `batch`)
VALUES
	(1,'0001_01_01_000000_create_users_table',1),
	(2,'0001_01_01_000001_create_cache_table',1),
	(3,'0001_01_01_000002_create_jobs_table',1),
	(4,'2025_11_30_120000_create_tsm_domain_tables',1),
	(5,'2025_11_30_120001_add_is_admin_to_users_table',1),
	(6,'2025_11_30_140000_create_notification_campaigns_tables',1),
	(7,'2025_11_30_150000_add_sort_order_to_lesson_groups_table',1),
	(8,'2025_11_30_160000_create_instructors_and_locations_tables',1);

/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table notification_campaigns
# ------------------------------------------------------------

DROP TABLE IF EXISTS `notification_campaigns`;

CREATE TABLE `notification_campaigns` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `scheduled_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `sent_count` int unsigned NOT NULL DEFAULT '0',
  `failed_count` int unsigned NOT NULL DEFAULT '0',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notification_campaigns_created_by_foreign` (`created_by`),
  CONSTRAINT `notification_campaigns_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table notification_logs
# ------------------------------------------------------------

DROP TABLE IF EXISTS `notification_logs`;

CREATE TABLE `notification_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `notification_campaign_id` bigint unsigned NOT NULL,
  `push_subscription_id` bigint unsigned DEFAULT NULL,
  `success` tinyint(1) NOT NULL DEFAULT '0',
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `notification_logs_notification_campaign_id_foreign` (`notification_campaign_id`),
  KEY `notification_logs_push_subscription_id_foreign` (`push_subscription_id`),
  CONSTRAINT `notification_logs_notification_campaign_id_foreign` FOREIGN KEY (`notification_campaign_id`) REFERENCES `notification_campaigns` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notification_logs_push_subscription_id_foreign` FOREIGN KEY (`push_subscription_id`) REFERENCES `push_subscriptions` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table password_reset_tokens
# ------------------------------------------------------------

DROP TABLE IF EXISTS `password_reset_tokens`;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table push_subscriptions
# ------------------------------------------------------------

DROP TABLE IF EXISTS `push_subscriptions`;

CREATE TABLE `push_subscriptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint unsigned NOT NULL,
  `endpoint` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `public_key` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `auth_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content_encoding` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `push_subscriptions_device_id_endpoint_unique` (`device_id`,`endpoint`),
  CONSTRAINT `push_subscriptions_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table sessions
# ------------------------------------------------------------

DROP TABLE IF EXISTS `sessions`;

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

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`)
VALUES
	('1NxdssXPoTCu2095gL7AEXYVinRCtPXgEKGWbii2',NULL,'127.0.0.1','HerdApplications','eyJfdG9rZW4iOiJseUp4UllPU2c2WmNzVHg5bjJaczl6eUhNNnV2QzJNd1J2bWk1TzFCIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC90c20tYWdlbmRhLnRlc3QiLCJyb3V0ZSI6ImFnZW5kYS5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1798048369),
	('iI4xbhMde5WznarI7q26oIPra3D2p3jkJjzkv73Q',1,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJPamFBRUtrMUZHTGV2STREa3pZYlZ2RDZzdjVyYW4xU1RBcVkwQmp4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC90c20tYXBwLnRlc3RcL2FkbWluXC9sb2NhdGlvbnMiLCJyb3V0ZSI6ImFkbWluLmxvY2F0aW9ucy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6ImRmNTM2ZmM3YzAxYjhkNWExZTJiNWM4ZDFlZjk1NjdlZmFiNjk4ZWVkM2U3MDkzMWQzYTM4YjM1ZjNjYWVkZTAifQ==',1798051009),
	('rerai9VF0JKHee2WpiUd5x23F5zSHayY89XqPUlt',NULL,'127.0.0.1','curl/8.7.1','eyJfdG9rZW4iOiJkYlZMWjZtdjUwS2JobWVGbHQ4RmZieGZmWFBZbU9pcDA2T3Y2dEd2IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1798038345);

/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table time_slots
# ------------------------------------------------------------

DROP TABLE IF EXISTS `time_slots`;

CREATE TABLE `time_slots` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `day_id` bigint unsigned NOT NULL,
  `starts_at` time NOT NULL,
  `ends_at` time NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `time_slots_day_id_foreign` (`day_id`),
  CONSTRAINT `time_slots_day_id_foreign` FOREIGN KEY (`day_id`) REFERENCES `days` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `time_slots` WRITE;
/*!40000 ALTER TABLE `time_slots` DISABLE KEYS */;

INSERT INTO `time_slots` (`id`, `day_id`, `starts_at`, `ends_at`, `sort_order`, `created_at`, `updated_at`)
VALUES
	(1,1,'09:00:00','10:00:00',1,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(2,1,'10:15:00','11:15:00',2,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(3,1,'11:30:00','12:30:00',3,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(4,1,'14:00:00','15:00:00',4,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(5,1,'15:15:00','16:15:00',5,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(6,2,'09:00:00','10:00:00',1,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(7,2,'10:15:00','11:15:00',2,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(8,2,'11:30:00','12:30:00',3,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(9,2,'14:00:00','15:00:00',4,'2026-12-23 15:05:32','2026-12-23 15:05:32'),
	(10,2,'15:15:00','16:15:00',5,'2026-12-23 15:05:32','2026-12-23 15:05:32');

/*!40000 ALTER TABLE `time_slots` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table users
# ------------------------------------------------------------

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;

INSERT INTO `users` (`id`, `name`, `email`, `is_admin`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`)
VALUES
	(1,'TSM Walter','daanenwalt@gmail.com',1,NULL,'$2y$12$R6WAFmoyCMOVdsoQV08zqOGv30k3yI172D0CObUlgo/fr2RDHu7K6',NULL,'2026-12-23 17:49:26','2026-12-23 18:07:33');

/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;



/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
