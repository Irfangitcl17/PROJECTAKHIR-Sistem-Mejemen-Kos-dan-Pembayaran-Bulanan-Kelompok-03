-- MySQL dump 10.13  Distrib 5.7.43, for Win64 (x86_64)
--
-- Host: localhost    Database: sistem_menejemen_kos
-- ------------------------------------------------------
-- Server version	8.0.30

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `announcements`
--

DROP TABLE IF EXISTS `announcements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `announcements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `dibuat_oleh` bigint unsigned NOT NULL,
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `announcements_dibuat_oleh_foreign` (`dibuat_oleh`),
  CONSTRAINT `announcements_dibuat_oleh_foreign` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcements`
--

LOCK TABLES `announcements` WRITE;
/*!40000 ALTER TABLE `announcements` DISABLE KEYS */;
/*!40000 ALTER TABLE `announcements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bank_accounts`
--

DROP TABLE IF EXISTS `bank_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bank_accounts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_bank` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_rekening` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `atas_nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bank_accounts`
--

LOCK TABLES `bank_accounts` WRITE;
/*!40000 ALTER TABLE `bank_accounts` DISABLE KEYS */;
/*!40000 ALTER TABLE `bank_accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `kamar_id` bigint unsigned NOT NULL,
  `tanggal_booking` date NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `tanggal_keluar` date DEFAULT NULL,
  `alasan_keluar` text COLLATE utf8mb4_unicode_ci,
  `nominal_dp` bigint unsigned NOT NULL DEFAULT '0',
  `dp_hangus` bigint unsigned NOT NULL DEFAULT '0',
  `tenggat_dp` timestamp NULL DEFAULT NULL,
  `kebijakan_dp` text COLLATE utf8mb4_unicode_ci,
  `status` enum('menunggu','disetujui','ditolak','dibatalkan','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `dibatalkan_at` timestamp NULL DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `alasan_penolakan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bookings_user_id_status_index` (`user_id`,`status`),
  KEY `bookings_kamar_id_status_index` (`kamar_id`,`status`),
  KEY `bookings_status_index` (`status`),
  CONSTRAINT `bookings_kamar_id_foreign` FOREIGN KEY (`kamar_id`) REFERENCES `kamars` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES (1,1,2,'2026-11-24','2026-11-28',NULL,NULL,0,0,NULL,NULL,'menunggu',NULL,NULL,NULL,'2026-11-24 10:53:32','2026-11-24 10:53:32'),(2,1,3,'2026-11-04','2026-11-14',NULL,NULL,0,0,NULL,NULL,'disetujui',NULL,'Data dummy dari BookingSeeder',NULL,'2026-11-04 12:50:06','2026-11-24 12:50:06'),(3,4,4,'2026-11-03','2026-11-13',NULL,NULL,0,0,NULL,NULL,'disetujui',NULL,'Data dummy dari BookingSeeder',NULL,'2026-11-03 12:50:06','2026-11-24 12:50:06'),(4,5,5,'2026-11-02','2026-11-12',NULL,NULL,0,0,NULL,NULL,'disetujui',NULL,'Data dummy dari BookingSeeder',NULL,'2026-11-02 12:50:06','2026-11-24 12:50:06'),(5,6,17,'2026-11-01','2026-11-11',NULL,NULL,0,0,NULL,NULL,'disetujui',NULL,'Data dummy dari BookingSeeder',NULL,'2026-11-01 12:50:06','2026-11-24 12:50:06'),(6,7,18,'2026-10-31','2026-11-10',NULL,NULL,0,0,NULL,NULL,'disetujui',NULL,'Data dummy dari BookingSeeder',NULL,'2026-10-31 12:50:06','2026-11-24 12:50:06'),(7,8,2,'2026-10-30','2026-12-06',NULL,NULL,0,0,NULL,NULL,'menunggu',NULL,'Data dummy dari BookingSeeder',NULL,'2026-10-30 12:50:06','2026-11-24 12:50:06'),(8,9,7,'2026-10-29','2026-12-07',NULL,NULL,0,0,NULL,NULL,'menunggu',NULL,'Data dummy dari BookingSeeder',NULL,'2026-10-29 12:50:06','2026-11-24 12:50:06'),(9,10,8,'2026-10-28','2026-12-08',NULL,NULL,0,0,NULL,NULL,'disetujui',NULL,'Data dummy dari BookingSeeder',NULL,'2026-10-28 12:50:06','2026-11-27 09:58:44'),(10,11,9,'2026-10-27','2026-12-09',NULL,NULL,0,0,NULL,NULL,'menunggu',NULL,'Data dummy dari BookingSeeder',NULL,'2026-10-27 12:50:06','2026-11-24 12:50:06'),(11,12,10,'2026-10-26','2026-12-10',NULL,NULL,0,0,NULL,NULL,'ditolak',NULL,'Data dummy dari BookingSeeder','Kamar tidak tersedia pada tanggal yang diminta.','2026-10-26 12:50:06','2026-11-24 12:50:06'),(12,13,11,'2026-10-25','2026-12-11',NULL,NULL,0,0,NULL,NULL,'ditolak',NULL,'Data dummy dari BookingSeeder','Kamar tidak tersedia pada tanggal yang diminta.','2026-10-25 12:50:06','2026-11-24 12:50:06'),(13,14,12,'2026-10-24','2026-12-12',NULL,NULL,0,0,NULL,NULL,'ditolak',NULL,'Data dummy dari BookingSeeder','Kamar tidak tersedia pada tanggal yang diminta.','2026-10-24 12:50:06','2026-11-24 12:50:06'),(14,15,13,'2026-10-23','2026-12-13',NULL,NULL,0,0,NULL,NULL,'dibatalkan',NULL,'Data dummy dari BookingSeeder',NULL,'2026-10-23 12:50:06','2026-11-24 12:50:06'),(15,16,14,'2026-10-22','2026-12-14',NULL,NULL,0,0,NULL,NULL,'dibatalkan',NULL,'Data dummy dari BookingSeeder',NULL,'2026-10-22 12:50:06','2026-11-24 12:50:06'),(16,17,15,'2026-10-21','2026-08-12','2026-10-31',NULL,0,0,NULL,NULL,'selesai',NULL,'Data dummy dari BookingSeeder',NULL,'2026-10-21 12:50:06','2026-11-24 12:50:06'),(17,18,16,'2026-10-20','2026-08-11','2026-10-30',NULL,0,0,NULL,NULL,'selesai',NULL,'Data dummy dari BookingSeeder',NULL,'2026-10-20 12:50:06','2026-11-24 12:50:06'),(18,19,1,'2026-10-19','2026-08-10','2026-10-29',NULL,0,0,NULL,NULL,'selesai',NULL,'Data dummy dari BookingSeeder',NULL,'2026-10-19 12:50:06','2026-11-24 12:50:06'),(19,20,21,'2026-10-18','2026-08-09','2026-10-28',NULL,0,0,NULL,NULL,'selesai',NULL,'Data dummy dari BookingSeeder',NULL,'2026-10-18 12:50:06','2026-11-24 12:50:06'),(20,21,2,'2026-11-28','2026-11-28',NULL,NULL,0,0,NULL,NULL,'menunggu',NULL,NULL,NULL,'2026-11-27 23:01:32','2026-11-27 23:01:32');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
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
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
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
-- Table structure for table `complaints`
--

DROP TABLE IF EXISTS `complaints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `complaints` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `kamar_id` bigint unsigned NOT NULL,
  `ditangani_oleh` bigint unsigned DEFAULT NULL,
  `kategori` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan_petugas` text COLLATE utf8mb4_unicode_ci,
  `status` enum('baru','diproses','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baru',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaints_user_id_foreign` (`user_id`),
  KEY `complaints_kamar_id_foreign` (`kamar_id`),
  KEY `complaints_ditangani_oleh_foreign` (`ditangani_oleh`),
  KEY `complaints_status_index` (`status`),
  CONSTRAINT `complaints_ditangani_oleh_foreign` FOREIGN KEY (`ditangani_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `complaints_kamar_id_foreign` FOREIGN KEY (`kamar_id`) REFERENCES `kamars` (`id`) ON DELETE CASCADE,
  CONSTRAINT `complaints_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `complaints`
--

LOCK TABLES `complaints` WRITE;
/*!40000 ALTER TABLE `complaints` DISABLE KEYS */;
/*!40000 ALTER TABLE `complaints` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contracts`
--

DROP TABLE IF EXISTS `contracts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contracts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned NOT NULL,
  `kamar_id` bigint unsigned NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_akhir` date NOT NULL,
  `harga_sewa` bigint unsigned NOT NULL,
  `siklus_tagihan` enum('bulanan','per_3_bulan','tahunan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bulanan',
  `kondisi_awal` text COLLATE utf8mb4_unicode_ci,
  `kondisi_akhir` text COLLATE utf8mb4_unicode_ci,
  `status` enum('aktif','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contracts_booking_id_foreign` (`booking_id`),
  KEY `contracts_user_id_foreign` (`user_id`),
  KEY `contracts_kamar_id_foreign` (`kamar_id`),
  KEY `contracts_status_index` (`status`),
  CONSTRAINT `contracts_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL,
  CONSTRAINT `contracts_kamar_id_foreign` FOREIGN KEY (`kamar_id`) REFERENCES `kamars` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `contracts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contracts`
--

LOCK TABLES `contracts` WRITE;
/*!40000 ALTER TABLE `contracts` DISABLE KEYS */;
/*!40000 ALTER TABLE `contracts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `expenses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `dicatat_oleh` bigint unsigned NOT NULL,
  `kategori` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal` bigint unsigned NOT NULL,
  `tanggal_pengeluaran` date NOT NULL,
  `bukti_nota` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expenses_dicatat_oleh_foreign` (`dicatat_oleh`),
  CONSTRAINT `expenses_dicatat_oleh_foreign` FOREIGN KEY (`dicatat_oleh`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `expenses`
--

LOCK TABLES `expenses` WRITE;
/*!40000 ALTER TABLE `expenses` DISABLE KEYS */;
/*!40000 ALTER TABLE `expenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facilities`
--

DROP TABLE IF EXISTS `facilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `facilities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ikon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kategori` enum('kamar','umum') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kamar',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facilities`
--

LOCK TABLES `facilities` WRITE;
/*!40000 ALTER TABLE `facilities` DISABLE KEYS */;
INSERT INTO `facilities` VALUES (1,'AC',NULL,'kamar','2026-11-27 22:26:33','2026-11-27 22:26:33'),(2,'Wi-Fi',NULL,'kamar','2026-11-27 22:26:33','2026-11-27 22:26:33'),(3,'Lemari',NULL,'kamar','2026-11-27 22:26:33','2026-11-27 22:26:33'),(4,'Meja',NULL,'kamar','2026-11-27 22:26:33','2026-11-27 22:26:33'),(5,'CCTV',NULL,'kamar','2026-11-27 23:41:12','2026-11-27 23:41:12'),(6,'Laundry',NULL,'kamar','2026-11-27 23:41:12','2026-11-27 23:41:12');
/*!40000 ALTER TABLE `facilities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facility_kamar`
--

DROP TABLE IF EXISTS `facility_kamar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `facility_kamar` (
  `kamar_id` bigint unsigned NOT NULL,
  `facility_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`kamar_id`,`facility_id`),
  KEY `facility_kamar_facility_id_foreign` (`facility_id`),
  CONSTRAINT `facility_kamar_facility_id_foreign` FOREIGN KEY (`facility_id`) REFERENCES `facilities` (`id`) ON DELETE CASCADE,
  CONSTRAINT `facility_kamar_kamar_id_foreign` FOREIGN KEY (`kamar_id`) REFERENCES `kamars` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facility_kamar`
--

LOCK TABLES `facility_kamar` WRITE;
/*!40000 ALTER TABLE `facility_kamar` DISABLE KEYS */;
INSERT INTO `facility_kamar` VALUES (1,1),(4,1),(5,1),(6,1),(7,1),(8,1),(9,1),(10,1),(11,1),(12,1),(13,1),(14,1),(15,1),(16,1),(17,1),(18,1),(19,1),(20,1),(21,1),(22,1),(23,1),(24,1),(25,1),(26,1),(27,1),(28,1),(29,1),(30,1),(1,2),(4,2),(5,2),(6,2),(7,2),(8,2),(9,2),(10,2),(11,2),(12,2),(13,2),(14,2),(15,2),(16,2),(17,2),(18,2),(19,2),(20,2),(21,2),(22,2),(23,2),(24,2),(25,2),(26,2),(27,2),(28,2),(29,2),(30,2),(1,3),(4,3),(5,3),(6,3),(7,3),(8,3),(9,3),(10,3),(11,3),(12,3),(13,3),(14,3),(15,3),(16,3),(17,3),(18,3),(19,3),(20,3),(21,3),(22,3),(23,3),(24,3),(25,3),(26,3),(27,3),(28,3),(29,3),(30,3),(1,4),(4,4),(5,4),(6,4),(7,4),(8,4),(9,4),(10,4),(11,4),(12,4),(13,4),(14,4),(15,4),(16,4),(17,4),(18,4),(19,4),(20,4),(21,4),(22,4),(23,4),(24,4),(25,4),(26,4),(27,4),(28,4),(29,4),(30,4),(1,5),(17,5),(18,5),(19,5),(20,5),(21,5),(22,5),(23,5),(24,5),(25,5),(26,5),(27,5),(28,5),(29,5),(30,5),(1,6);
/*!40000 ALTER TABLE `facility_kamar` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoice_items`
--

DROP TABLE IF EXISTS `invoice_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tagihan_id` bigint unsigned NOT NULL,
  `nama_item` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('sewa_pokok','listrik','air','parkir','kebersihan','denda','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sewa_pokok',
  `nominal` bigint unsigned NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_items_tagihan_id_foreign` (`tagihan_id`),
  CONSTRAINT `invoice_items_tagihan_id_foreign` FOREIGN KEY (`tagihan_id`) REFERENCES `tagihans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_items`
--

LOCK TABLES `invoice_items` WRITE;
/*!40000 ALTER TABLE `invoice_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `invoice_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kamars`
--

DROP TABLE IF EXISTS `kamars`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kamars` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_kamar` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lantai` tinyint unsigned NOT NULL DEFAULT '1',
  `tipe` enum('single','double') COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` bigint unsigned NOT NULL,
  `kapasitas` tinyint unsigned NOT NULL,
  `jumlah_penghuni` tinyint unsigned NOT NULL DEFAULT '0',
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `fasilitas` json DEFAULT NULL,
  `jenis_kamar_mandi` enum('dalam_kamar','bersama') COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('tersedia','booked_dp','terisi','maintenance') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kamars_nomor_kamar_unique` (`nomor_kamar`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kamars`
--

LOCK TABLES `kamars` WRITE;
/*!40000 ALTER TABLE `kamars` DISABLE KEYS */;
INSERT INTO `kamars` VALUES (1,'B01',1,'double',2000000,2,1,NULL,'[\"AC\", \"Wi-Fi\", \"CCTV\", \"Laundry\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/KUOswjc5mkm1L5CidwqlHMd2RCN06R3lRLbjb1Wb.jpg','tersedia','2026-11-24 07:08:30','2026-11-27 23:41:12'),(2,'A01',1,'single',1500000,1,0,NULL,'[]','dalam_kamar','kamar/ZXzGu2wPdKKHf4w4hEHgb2QsFKv8QiqsE1sWL8kh.jpg','tersedia','2026-11-24 07:23:26','2026-11-27 22:53:53'),(3,'A02',1,'single',1500000,1,1,NULL,'[]','dalam_kamar','kamar/pcYWuJqLJhlodQnTwNp0yQ4njSp13kxHZWoVbhQe.jpg','terisi','2026-11-24 07:24:00','2026-11-27 23:35:46'),(4,'A03',1,'single',1500000,1,1,'Kamar Single yang nyaman untuk satu penghuni.','[\"AC\", \"Wi-Fi\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/Fd3roK3W3XxGzvqeBGC6A70YFrlpjlCoJGdneTQ3.jpg','terisi','2026-11-24 12:41:14','2026-11-27 23:37:22'),(5,'A04',1,'single',1500000,1,1,'Kamar Single yang nyaman untuk satu penghuni.','[\"AC\", \"Wi-Fi\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/s8WWV1DljsQbvrHkVvNgtcsQcihMn1QkNIYsIJnN.jpg','terisi','2026-11-24 12:41:14','2026-11-27 23:36:14'),(6,'A05',1,'single',1500000,1,0,'Kamar Single yang nyaman untuk satu penghuni.','[\"AC\", \"Wi-Fi\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/4k0eGJVHokwdL9F8N1RHnmJX0b22Xffx2EWtiqeq.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:36:30'),(7,'A06',2,'single',1500000,1,0,'Kamar Single yang nyaman untuk satu penghuni.','[\"AC\", \"Wi-Fi\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/W2CJ8brXBN5YlSnuYFl9SBGimrQL1S3OSZuJoEdD.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 22:27:49'),(8,'A07',2,'single',1500000,1,1,'Kamar Single yang nyaman untuk satu penghuni.','[\"AC\", \"Wi-Fi\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/c0SJdrtraED4hZu4FCgdwYodo0RXErlutzOVJvax.jpg','terisi','2026-11-24 12:41:14','2026-11-27 23:36:50'),(9,'A08',2,'single',1500000,1,0,'Kamar Single yang nyaman untuk satu penghuni.','[\"AC\", \"Wi-Fi\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/NBLSXiXx5sBIiNpAdcYjLyPqxXbEHcmgbddNURWh.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:37:58'),(10,'A09',2,'single',1500000,1,0,'Kamar Single yang nyaman untuk satu penghuni.','[\"AC\", \"Wi-Fi\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/uTar8PQ3gqCi8fiNmFuV0bBSmD9bez9ESnwro96w.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:38:09'),(11,'A10',2,'single',1500000,1,0,'Kamar Single yang nyaman untuk satu penghuni.','[\"AC\", \"Wi-Fi\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/fSDoLXa3xHL8pN81rgC2uIyclJjmYGWL9jTyPG4b.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:38:44'),(12,'A11',3,'single',1500000,1,0,'Kamar Single yang nyaman untuk satu penghuni.','[\"AC\", \"Wi-Fi\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/H0NFuyBu3ySGVQz2HQOKZ6x5az63uq2sKImOYbpl.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:39:05'),(13,'A12',3,'single',1500000,1,0,'Kamar Single yang nyaman untuk satu penghuni.','[\"AC\", \"Wi-Fi\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/SrRstbgIPreeUXUCqoQpnQEdXrqVeR8e3uwrmlmH.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:39:17'),(14,'A13',3,'single',1500000,1,0,'Kamar Single yang nyaman untuk satu penghuni.','[\"AC\", \"Wi-Fi\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/YR0NPZhVq77yNEsZNzdyGnxeVzONG2ENrcYm1rC1.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:39:29'),(15,'A14',3,'single',1500000,1,0,'Kamar Single yang nyaman untuk satu penghuni.','[\"AC\", \"Wi-Fi\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/1DEELx8UZawIVZryLa44RZW3mUenfoi8Nvj22O3b.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:39:46'),(16,'A15',3,'single',1500000,1,0,'Kamar Single yang nyaman untuk satu penghuni.','[\"AC\", \"Wi-Fi\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/jbJyyIC8yES64wz6UwqSb7LNtM2Z8aYGCGsJe5Mc.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:40:04'),(17,'B02',1,'double',2000000,2,2,'Kamar Double yang nyaman untuk dua penghuni.','[\"AC\", \"Wi-Fi\", \"CCTV\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/1e5JxKrgrpwr4AkOkiknNuRGh8OrjcmMklEPGxYQ.jpg','terisi','2026-11-24 12:41:14','2026-11-27 23:41:30'),(18,'B03',1,'double',2000000,2,2,'Kamar Double yang nyaman untuk dua penghuni.','[\"AC\", \"Wi-Fi\", \"CCTV\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/8XlfQiiLqyMJnRbnUXIl464WCUc49MdMuqNrfQzK.jpg','terisi','2026-11-24 12:41:14','2026-11-27 23:41:47'),(19,'B04',1,'double',2000000,2,2,'Kamar Double yang nyaman untuk dua penghuni.','[\"AC\", \"Wi-Fi\", \"CCTV\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/CmZKTGBc142TjIz4un2VUvHhwHNAoYZc8ZPZgHG2.jpg','terisi','2026-11-24 12:41:14','2026-11-27 23:42:22'),(20,'B05',1,'double',2000000,2,0,'Kamar Double yang nyaman untuk dua penghuni.','[\"AC\", \"Wi-Fi\", \"CCTV\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/2Cj85k85vpbazw7FRG0cHP8r1ehjeH5NkEnNH7Yw.jpg','maintenance','2026-11-24 12:41:14','2026-11-27 23:42:34'),(21,'B06',2,'double',2000000,2,0,'Kamar Double yang nyaman untuk dua penghuni.','[\"AC\", \"Wi-Fi\", \"CCTV\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/aq4T4jNnRyHAhCekKypS8ZG8jLSTczUORze3OJvd.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:42:46'),(22,'B07',2,'double',2000000,2,0,'Kamar Double yang nyaman untuk dua penghuni.','[\"AC\", \"Wi-Fi\", \"CCTV\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/yJ9do0nDOkXTecw7rhET79j5p69G6Th009C1gT6s.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:43:00'),(23,'B08',2,'double',2000000,2,0,'Kamar Double yang nyaman untuk dua penghuni.','[\"AC\", \"Wi-Fi\", \"CCTV\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/KdFmoJjYfG0p842ruyi5e2F3Fl6SeDlWFW75RCo0.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:43:12'),(24,'B09',2,'double',2000000,2,0,'Kamar Double yang nyaman untuk dua penghuni.','[\"AC\", \"Wi-Fi\", \"CCTV\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/SmKWHjqviLhYnPovMlcAQ9P9QxzmuxS5K6O3NzTu.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:43:28'),(25,'B10',2,'double',2000000,2,0,'Kamar Double yang nyaman untuk dua penghuni.','[\"AC\", \"Wi-Fi\", \"CCTV\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/vJitGkBbUPatiTnFFcMmkodjiz5NDhWRcyX6pgvK.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:43:45'),(26,'B11',3,'double',2000000,2,0,'Kamar Double yang nyaman untuk dua penghuni.','[\"AC\", \"Wi-Fi\", \"CCTV\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/YH3sDLu6AfTkgLvbvppByFaFDWapb9ptirWxIKGR.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:43:56'),(27,'B12',3,'double',2000000,2,0,'Kamar Double yang nyaman untuk dua penghuni.','[\"AC\", \"Wi-Fi\", \"CCTV\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/apQmeNzPMATx9Md76XBgGDwS3wYU1klGkGGcD15h.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:44:09'),(28,'B13',3,'double',2000000,2,0,'Kamar Double yang nyaman untuk dua penghuni.','[\"AC\", \"Wi-Fi\", \"CCTV\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/mNXKNMZTl2iskFWmcLDdnMynSS2xichTWbJdieaf.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:44:21'),(29,'B14',3,'double',2000000,2,0,'Kamar Double yang nyaman untuk dua penghuni.','[\"AC\", \"Wi-Fi\", \"CCTV\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/Su12tMIwyqZJOtTpqo9N7GeZB3ykHv4Af5q3Ht4I.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:44:34'),(30,'B15',3,'double',2000000,2,0,'Kamar Double yang nyaman untuk dua penghuni.','[\"AC\", \"Wi-Fi\", \"CCTV\", \"Lemari\", \"Meja\"]','dalam_kamar','kamar/FgUo54g3yTZqIS85tFjD5We3VPO7ClJ0IZalpOc5.jpg','tersedia','2026-11-24 12:41:14','2026-11-27 23:44:44');
/*!40000 ALTER TABLE `kamars` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_24_132724_create_kamars_table',2),(5,'2026_11_24_150631_add_role_to_users_table',3),(6,'2026_11_24_152414_add_role_to_users_table',4),(7,'2026_11_24_153827_add_phone_to_users_table',5),(8,'2026_11_24_161107_create_bookings_table',6),(9,'2026_11_24_161335_create_tagihans_table',7),(10,'2026_11_24_161617_create_pembayarans_table',8),(11,'2026_11_26_092314_migration add_kos_management_tables',9),(12,'2026_11_26_110001_add_lantai_to_kamars_table',9),(13,'2026_11_27_180000_add_kuitansi_to_pembayarans_table',9),(14,'2026_11_27_190000_add_alasan_keluar_to_bookings_table',9),(15,'2026_11_27_220000_create_notifications_table',10),(16,'2026_11_29_151452_add_cancellation_fields_to_bookings_table',11),(17,'2026_11_29_000000_add_booked_dp_status_to_kamars_table',12),(18,'2026_11_29_100000_add_qris_to_pembayarans_metode_pembayaran',12),(19,'2026_11_29_140000_ensure_pgsql_enum_constraints_updated',12),(20,'2026_11_29_150000_add_bukti_storage_columns_to_pembayarans_table',12),(21,'2026_11_30_100724_create_petugas_activities_table',12);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`),
  KEY `notifications_notifiable_type_notifiable_id_read_at_index` (`notifiable_type`,`notifiable_id`,`read_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
-- Table structure for table `pembayarans`
--

DROP TABLE IF EXISTS `pembayarans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pembayarans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tagihan_id` bigint unsigned DEFAULT NULL,
  `booking_id` bigint unsigned DEFAULT NULL,
  `jenis_pembayaran` enum('dp_booking','cicilan_tagihan','deposit','refund') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cicilan_tagihan',
  `user_id` bigint unsigned NOT NULL,
  `metode_pembayaran` enum('transfer','tunai','qris') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_bayar` bigint unsigned NOT NULL,
  `tanggal_pembayaran` date NOT NULL,
  `bukti_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bukti_data` longtext COLLATE utf8mb4_unicode_ci,
  `bukti_mime` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bukti_nama` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referensi_gateway` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_kuitansi` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_kuitansi` timestamp NULL DEFAULT NULL,
  `status` enum('menunggu_verifikasi','disetujui','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu_verifikasi',
  `diverifikasi_oleh` bigint unsigned DEFAULT NULL,
  `tanggal_verifikasi` timestamp NULL DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pembayarans_nomor_kuitansi_unique` (`nomor_kuitansi`),
  KEY `pembayarans_tagihan_id_foreign` (`tagihan_id`),
  KEY `pembayarans_diverifikasi_oleh_foreign` (`diverifikasi_oleh`),
  KEY `pembayarans_user_id_status_index` (`user_id`,`status`),
  KEY `pembayarans_status_index` (`status`),
  KEY `pembayarans_booking_id_foreign` (`booking_id`),
  CONSTRAINT `pembayarans_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pembayarans_diverifikasi_oleh_foreign` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pembayarans_tagihan_id_foreign` FOREIGN KEY (`tagihan_id`) REFERENCES `tagihans` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pembayarans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayarans`
--

LOCK TABLES `pembayarans` WRITE;
/*!40000 ALTER TABLE `pembayarans` DISABLE KEYS */;
INSERT INTO `pembayarans` VALUES (1,1,NULL,'cicilan_tagihan',1,'transfer',1500000,'2026-11-16',NULL,NULL,NULL,NULL,NULL,'KWT-202611-00001','2026-11-17 13:14:59','disetujui',2,'2026-11-17 13:14:59','Data dummy dari PembayaranSeeder','2026-11-24 13:14:59','2026-11-27 21:35:56'),(2,2,NULL,'cicilan_tagihan',4,'tunai',1500000,'2026-11-15',NULL,NULL,NULL,NULL,NULL,'KWT-202611-00002','2026-11-16 13:14:59','disetujui',2,'2026-11-16 13:14:59','Data dummy dari PembayaranSeeder','2026-11-24 13:14:59','2026-11-27 21:35:56'),(3,3,NULL,'cicilan_tagihan',5,'transfer',1500000,'2026-11-14',NULL,NULL,NULL,NULL,NULL,'KWT-202611-00003','2026-11-15 13:14:59','disetujui',2,'2026-11-15 13:14:59','Data dummy dari PembayaranSeeder','2026-11-24 13:14:59','2026-11-27 21:35:56'),(4,4,NULL,'cicilan_tagihan',6,'tunai',2000000,'2026-11-13',NULL,NULL,NULL,NULL,NULL,'KWT-202611-00004','2026-11-14 13:14:59','disetujui',2,'2026-11-14 13:14:59','Data dummy dari PembayaranSeeder','2026-11-24 13:14:59','2026-11-27 21:35:56'),(5,5,NULL,'cicilan_tagihan',7,'transfer',2000000,'2026-11-12',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'menunggu_verifikasi',NULL,NULL,'Data dummy dari PembayaranSeeder','2026-11-24 13:14:59','2026-11-24 13:14:59'),(6,6,NULL,'cicilan_tagihan',17,'tunai',1500000,'2026-11-11',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'menunggu_verifikasi',NULL,NULL,'Data dummy dari PembayaranSeeder','2026-11-24 13:14:59','2026-11-24 13:14:59'),(7,7,NULL,'cicilan_tagihan',18,'transfer',1500000,'2026-11-10',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'menunggu_verifikasi',NULL,NULL,'Data dummy dari PembayaranSeeder','2026-11-24 13:14:59','2026-11-24 13:14:59'),(8,8,NULL,'cicilan_tagihan',19,'tunai',2000000,'2026-11-09',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ditolak',2,'2026-11-10 13:14:59','Data dummy dari PembayaranSeeder','2026-11-24 13:14:59','2026-11-24 13:14:59'),(9,9,NULL,'cicilan_tagihan',20,'transfer',2000000,'2026-11-08',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ditolak',2,'2026-11-09 13:14:59','Data dummy dari PembayaranSeeder','2026-11-24 13:14:59','2026-11-24 13:14:59');
/*!40000 ALTER TABLE `pembayarans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `petugas_activities`
--

DROP TABLE IF EXISTS `petugas_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `petugas_activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Umum',
  `actor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Petugas Kos',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `petugas_activities_user_id_foreign` (`user_id`),
  KEY `petugas_activities_category_created_at_index` (`category`,`created_at`),
  CONSTRAINT `petugas_activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `petugas_activities`
--

LOCK TABLES `petugas_activities` WRITE;
/*!40000 ALTER TABLE `petugas_activities` DISABLE KEYS */;
/*!40000 ALTER TABLE `petugas_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `security_deposits`
--

DROP TABLE IF EXISTS `security_deposits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `security_deposits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `contract_id` bigint unsigned NOT NULL,
  `nominal_deposit` bigint unsigned NOT NULL,
  `potongan_kerusakan` bigint unsigned NOT NULL DEFAULT '0',
  `potongan_tunggakan` bigint unsigned NOT NULL DEFAULT '0',
  `nominal_dikembalikan` bigint unsigned NOT NULL DEFAULT '0',
  `catatan_potongan` text COLLATE utf8mb4_unicode_ci,
  `status` enum('ditahan','dikembalikan_sebagian','dikembalikan_penuh','hangus') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ditahan',
  `tanggal_pengembalian` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `security_deposits_contract_id_unique` (`contract_id`),
  CONSTRAINT `security_deposits_contract_id_foreign` FOREIGN KEY (`contract_id`) REFERENCES `contracts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `security_deposits`
--

LOCK TABLES `security_deposits` WRITE;
/*!40000 ALTER TABLE `security_deposits` DISABLE KEYS */;
/*!40000 ALTER TABLE `security_deposits` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('O2bJyaCuOgoNmXUmekGj6A2wneFyyWBaws2EH78F',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJWUU1WcVBMQkhKN0xCSGFGQU1UZWMweW5adENsVXgxS0ZBRzRlNWNMIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6ImhvbWUifX0=',1796040661),('uo04SDxmydCCaFAJTiVRhROYcAb0WRe2pV6lLcNy',NULL,'127.0.0.1','Mozilla/5.0 (Linux; Android 17; SM-S928B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.8154.33 Mobile Safari/537.36','eyJfdG9rZW4iOiJGUGtFbUxvUU1ueWxBRFNUUm1selpIT25WVDlQTjViZ2pWZjhQQ000IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1796052286);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tagihans`
--

DROP TABLE IF EXISTS `tagihans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tagihans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_invoice` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `booking_id` bigint unsigned NOT NULL,
  `contract_id` bigint unsigned DEFAULT NULL,
  `periode` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` bigint unsigned NOT NULL,
  `denda` bigint unsigned NOT NULL DEFAULT '0',
  `tanggal_terbit` date NOT NULL,
  `tanggal_jatuh_tempo` date NOT NULL,
  `status` enum('belum_dibayar','menunggu_verifikasi','dibayar_sebagian','lunas','terlambat','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_dibayar',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tagihans_booking_periode_unique` (`booking_id`,`periode`),
  UNIQUE KEY `tagihans_nomor_invoice_unique` (`nomor_invoice`),
  KEY `tagihans_status_index` (`status`),
  KEY `tagihans_contract_id_foreign` (`contract_id`),
  CONSTRAINT `tagihans_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `tagihans_contract_id_foreign` FOREIGN KEY (`contract_id`) REFERENCES `contracts` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tagihans`
--

LOCK TABLES `tagihans` WRITE;
/*!40000 ALTER TABLE `tagihans` DISABLE KEYS */;
INSERT INTO `tagihans` VALUES (1,NULL,2,NULL,'2026-11',1500000,0,'2026-11-14','2026-11-21','lunas','Tagihan sewa kamar periode 2026-11','2026-11-24 13:12:14','2026-11-24 13:14:59'),(2,NULL,3,NULL,'2026-11',1500000,0,'2026-11-13','2026-11-20','lunas','Tagihan sewa kamar periode 2026-11','2026-11-24 13:12:14','2026-11-24 13:14:59'),(3,NULL,4,NULL,'2026-11',1500000,0,'2026-11-12','2026-11-19','lunas','Tagihan sewa kamar periode 2026-11','2026-11-24 13:12:14','2026-11-24 13:14:59'),(4,NULL,5,NULL,'2026-11',2000000,0,'2026-11-11','2026-11-18','lunas','Tagihan sewa kamar periode 2026-11','2026-11-24 13:12:14','2026-11-24 13:14:59'),(5,NULL,6,NULL,'2026-11',2000000,175000,'2026-11-10','2026-11-17','terlambat','Tagihan sewa kamar periode 2026-11','2026-11-24 13:12:14','2026-11-27 10:11:50'),(6,NULL,16,NULL,'2026-08',1500000,2425000,'2026-08-12','2026-08-19','terlambat','Tagihan sewa kamar periode 2026-08','2026-11-24 13:12:14','2026-11-27 10:11:50'),(7,NULL,17,NULL,'2026-08',1500000,2450000,'2026-08-11','2026-08-18','terlambat','Tagihan sewa kamar periode 2026-08','2026-11-24 13:12:14','2026-11-27 10:11:50'),(8,NULL,18,NULL,'2026-08',2000000,2550000,'2026-08-10','2026-08-17','terlambat','Tagihan sewa kamar periode 2026-08','2026-11-24 13:12:14','2026-11-30 02:28:28'),(9,NULL,19,NULL,'2026-08',2000000,2575000,'2026-08-09','2026-08-16','terlambat','Tagihan sewa kamar periode 2026-08','2026-11-24 13:12:14','2026-11-30 02:28:28'),(10,NULL,16,NULL,'2026-09',1500000,1725000,'2026-09-12','2026-09-19','terlambat','Tagihan sewa kamar periode 2026-09','2026-11-24 20:18:19','2026-11-30 02:28:28'),(11,NULL,16,NULL,'2026-10',1500000,975000,'2026-10-12','2026-10-19','terlambat','Tagihan sewa kamar periode 2026-10','2026-11-24 20:18:19','2026-11-30 02:28:28'),(12,NULL,17,NULL,'2026-09',1500000,1750000,'2026-09-11','2026-09-18','terlambat','Tagihan sewa kamar periode 2026-09','2026-11-24 20:18:19','2026-11-30 02:28:28'),(13,NULL,17,NULL,'2026-10',1500000,1000000,'2026-10-11','2026-10-18','terlambat','Tagihan sewa kamar periode 2026-10','2026-11-24 20:18:19','2026-11-30 02:28:28'),(14,NULL,18,NULL,'2026-09',2000000,1775000,'2026-09-10','2026-09-17','terlambat','Tagihan sewa kamar periode 2026-09','2026-11-24 20:18:19','2026-11-30 02:28:28'),(15,NULL,18,NULL,'2026-10',2000000,1025000,'2026-10-10','2026-10-17','terlambat','Tagihan sewa kamar periode 2026-10','2026-11-24 20:18:19','2026-11-30 02:28:28'),(16,NULL,19,NULL,'2026-09',2000000,1800000,'2026-09-09','2026-09-16','terlambat','Tagihan sewa kamar periode 2026-09','2026-11-24 20:18:19','2026-11-30 02:28:28'),(17,NULL,19,NULL,'2026-10',2000000,1050000,'2026-10-09','2026-10-16','terlambat','Tagihan sewa kamar periode 2026-10','2026-11-24 20:18:19','2026-11-30 02:28:28'),(18,NULL,9,NULL,'2026-12',1500000,0,'2026-11-27','2026-12-04','belum_dibayar','Tagihan awal setelah booking disetujui.','2026-11-27 09:58:44','2026-11-27 09:58:44');
/*!40000 ALTER TABLE `tagihans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tenant_profiles`
--

DROP TABLE IF EXISTS `tenant_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tenant_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `nik` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_asal` text COLLATE utf8mb4_unicode_ci,
  `pekerjaan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak_darurat_nama` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak_darurat_telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_penghuni` enum('calon','aktif','keluar') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'calon',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tenant_profiles_user_id_unique` (`user_id`),
  CONSTRAINT `tenant_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tenant_profiles`
--

LOCK TABLES `tenant_profiles` WRITE;
/*!40000 ALTER TABLE `tenant_profiles` DISABLE KEYS */;
/*!40000 ALTER TABLE `tenant_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','petugas','penghuni') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'penghuni',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Aini','Aini@gmail.com','0888762526122',NULL,'$2y$12$SY8N24QrSCig9/EUS6I63.iWaN97w16v6HZd2JRWGiIFjCW3Spr2u','penghuni',NULL,'2026-11-24 08:54:14','2026-11-24 08:54:14'),(2,'Admin KosHaven','admin@koshaven.com','081234567890',NULL,'$2y$12$OEhZZimotvBjMS7d7gKHfOcu7nfTNnaJ5DqnBFQ0b7iG.G5b4qnXu','admin',NULL,'2026-11-24 11:12:56','2026-11-28 00:20:38'),(3,'Petugas KosHaven','petugas@koshaven.test','081234567891',NULL,'$2y$12$z/KWIRGoSNPeZUbzOrg2nexSbcyg3JS8FDjc2NKpgYvLpPFGq.vtC','petugas',NULL,'2026-11-24 11:12:56','2026-11-24 11:12:56'),(4,'Penghuni 02','penghuni02@koshaven.test','081300000002',NULL,'$2y$12$cfT9JJ60.cl9PmtXmN0uoOTc0T1TYimT7ps7g/g.WwG69EdOYwZN6','penghuni',NULL,'2026-11-24 12:50:01','2026-11-24 12:50:01'),(5,'Penghuni 03','penghuni03@koshaven.test','081300000003',NULL,'$2y$12$dkEa4AV2gSw8q55tGr6imO.TOSTmcEStqY5X03Kp4OQs8ZWlipHj2','penghuni',NULL,'2026-11-24 12:50:01','2026-11-24 12:50:01'),(6,'Penghuni 04','penghuni04@koshaven.test','081300000004',NULL,'$2y$12$KKBUmMfaZ1PRSbPgJQM7qenpB.oEZL43ELZxX7oF9yQqiFb.orseS','penghuni',NULL,'2026-11-24 12:50:01','2026-11-24 12:50:01'),(7,'Penghuni 05','penghuni05@koshaven.test','081300000005',NULL,'$2y$12$ikeXuNIWE1deUlAtyrlI/.xhHiXHbCEukUSgWQcHhi2k1p13Jo9b2','penghuni',NULL,'2026-11-24 12:50:02','2026-11-24 12:50:02'),(8,'Penghuni 06','penghuni06@koshaven.test','081300000006',NULL,'$2y$12$mMEI/MV0CQoyxUhlM50f9evb0Icy0d.kunqv.Whc99rMjZFd7DM8u','penghuni',NULL,'2026-11-24 12:50:02','2026-11-24 12:50:02'),(9,'Penghuni 07','penghuni07@koshaven.test','081300000007',NULL,'$2y$12$3kwCXQea.igmwVfnnJ8N4OpO4U5X5MlwQf1D0XJH5VI9.06ZErpHq','penghuni',NULL,'2026-11-24 12:50:02','2026-11-24 12:50:02'),(10,'Penghuni 08','penghuni08@koshaven.test','081300000008',NULL,'$2y$12$3.uAXT4GqyI1YI73WAaQkO/MGLymOrfsHnyjqKSMFWdI3W.m/D2UC','penghuni',NULL,'2026-11-24 12:50:03','2026-11-24 12:50:03'),(11,'Penghuni 09','penghuni09@koshaven.test','081300000009',NULL,'$2y$12$.MzjvJoPwgjB6aq/Y/4rt.NpEY6H4Bu7PxqABdKgNZQ6rT1Tpl8Mm','penghuni',NULL,'2026-11-24 12:50:03','2026-11-24 12:50:03'),(12,'Penghuni 10','penghuni10@koshaven.test','081300000010',NULL,'$2y$12$ME.n43az2g3SctC9kc0ea.qYynMjkFrvSeUR.3pXsTeHYEN4JqfyO','penghuni',NULL,'2026-11-24 12:50:03','2026-11-24 12:50:03'),(13,'Penghuni 11','penghuni11@koshaven.test','081300000011',NULL,'$2y$12$eyQXVsi.Adj73wHVgRx0LuBhlLfvRRnuyjxPvN4WECIewUULbfNK.','penghuni',NULL,'2026-11-24 12:50:04','2026-11-24 12:50:04'),(14,'Penghuni 12','penghuni12@koshaven.test','081300000012',NULL,'$2y$12$WKimBumPp.U2QGnD159BQuHO8.WgiKgrffxX1MG9JdRvj1OGv6DaS','penghuni',NULL,'2026-11-24 12:50:04','2026-11-24 12:50:04'),(15,'Penghuni 13','penghuni13@koshaven.test','081300000013',NULL,'$2y$12$K8NbKAHPUf/CBFT9DW6VduKRAHIk.5dt8/X.VmHLprnPAvpSYjrOO','penghuni',NULL,'2026-11-24 12:50:04','2026-11-24 12:50:04'),(16,'Penghuni 14','penghuni14@koshaven.test','081300000014',NULL,'$2y$12$NsUa80QcU8BGgEfApSuYv.And.EORXFJyNkGtrgY36/LuqzHggyWO','penghuni',NULL,'2026-11-24 12:50:05','2026-11-24 12:50:05'),(17,'Penghuni 15','penghuni15@koshaven.test','081300000015',NULL,'$2y$12$nzTTRH3tC2zt0Gg8YBnLue5JmPsKhKl42rwd9A8uLeCLmGofyg8gi','penghuni',NULL,'2026-11-24 12:50:05','2026-11-24 12:50:05'),(18,'Penghuni 16','penghuni16@koshaven.test','081300000016',NULL,'$2y$12$W3g8qHXJbKAUqVKY1CwqhOJmK3ekD5Fv5bLDlwWE8ypmxOGNYR9Eu','penghuni',NULL,'2026-11-24 12:50:05','2026-11-24 12:50:05'),(19,'Penghuni 17','penghuni17@koshaven.test','081300000017',NULL,'$2y$12$AOQj7my555UkRlEyyFcVyOd6d8kt.1YkijE.xGjvsyb626XiWDsq6','penghuni',NULL,'2026-11-24 12:50:05','2026-11-24 12:50:05'),(20,'Penghuni 18','penghuni18@koshaven.test','081300000018',NULL,'$2y$12$hVKL6mGrtFnr/GjqmhbPKO1i7kU9ZSjjX2FWjXJ690BwgNolVRKN6','penghuni',NULL,'2026-11-24 12:50:06','2026-11-24 12:50:06'),(21,'intan nuraini','intan.nr@gmail.com','082233280318',NULL,'$2y$12$Ckz4cNhFvQzpuUlHtOjSLOYZxHSQ6/bhY3VjYPg6x3D/hoCesbCAy','penghuni',NULL,'2026-11-27 09:00:29','2026-11-27 09:00:29');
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

-- Dump completed on 2026-12-01  0:26:22
