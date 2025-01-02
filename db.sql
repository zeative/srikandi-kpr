-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: laravel
-- ------------------------------------------------------
-- Server version	8.0.30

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
-- Table structure for table `inputs`
--

DROP TABLE IF EXISTS `inputs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inputs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pengajuan_id` bigint unsigned NOT NULL,
  `item` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inputs_pengajuan_id_foreign` (`pengajuan_id`),
  CONSTRAINT `inputs_pengajuan_id_foreign` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inputs`
--

LOCK TABLES `inputs` WRITE;
/*!40000 ALTER TABLE `inputs` DISABLE KEYS */;
INSERT INTO `inputs` VALUES (13,2,'Fotocopy KTP Suami Istri','2024-12-31 00:49:48','2024-12-31 00:49:48'),(14,2,'Fotocopy Kartu Keluarga','2024-12-31 00:49:48','2024-12-31 00:49:48'),(15,2,'Fotocopy buku nikah/surat cerai /akta kematian','2024-12-31 00:49:48','2024-12-31 00:49:48'),(16,2,'Fotocopy NPWP','2024-12-31 00:49:48','2024-12-31 00:49:48'),(17,2,'Slip Gaji','2024-12-31 00:49:48','2024-12-31 00:49:48'),(18,2,'Mutasi Rekening Koran','2024-12-31 00:49:48','2024-12-31 00:49:48'),(19,2,'Pas foto 3x4 warna','2024-12-31 00:49:48','2024-12-31 00:49:48'),(20,2,'Materai 10 rb sesuai aplikasi bank','2024-12-31 00:49:48','2024-12-31 00:49:48'),(21,2,'Fotocopy ID Card / Kartu Pegawai','2024-12-31 00:49:48','2024-12-31 00:49:48'),(22,2,'Surat keterangan masa kerja/ Fc. SK','2024-12-31 00:49:48','2024-12-31 00:49:48'),(23,2,'Surat keterangan Domisili','2024-12-31 00:49:49','2024-12-31 00:49:49'),(24,2,'Fotocopy BPJS / KIS','2024-12-31 00:49:49','2024-12-31 00:49:49');
/*!40000 ALTER TABLE `inputs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `inputs_id` bigint unsigned NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `media_inputs_id_foreign` (`inputs_id`),
  CONSTRAINT `media_inputs_id_foreign` FOREIGN KEY (`inputs_id`) REFERENCES `inputs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
INSERT INTO `media` VALUES (26,13,'uploads/rs9OAhcAveCmNaa6Qh1RQTPUXAp8D4h3MsyAzIX3.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(27,13,'uploads/lThpeIaqchuf0mKRsvcxxhaW1vZUd1bFJxlJEYec.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(28,14,'uploads/K3ER9FUsi2tDfhCzZBt82VD3YJbHKxgqi0dn1EMR.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(29,14,'uploads/JaLaTgcbtwCCXUZBUP25PEgchJP8sj9gskCmIXER.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(30,15,'uploads/M8BbR8uthfQbVzEeScYB3XbmEWMzxLDnQDLyQXs6.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(31,15,'uploads/uGoOkpNaxcpisvp3bemEmxKv0zD6GJXo0b9J87jC.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(32,16,'uploads/I9EHzyF7hhZkRAPCgY6NMDpfHolCRww1Sc4C3Cn3.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(33,16,'uploads/t0hlAPJXKYxt7Cb5aEDhHS6EPlSnNVrM3OEuYg62.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(34,17,'uploads/YvjGcKcOveEXHPtfuoEkVcIZsYVP1cfXnK0fIpOI.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(35,17,'uploads/XEGCBxmGhFw50u7FWH7FZuhev3yZGs27P9lgJff0.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(36,18,'uploads/xrPIobV88FhfItyjRfbI3waLfNdxsZxQMx042jGe.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(37,18,'uploads/uhTasDylobTHkRPKbk5MheZlxgxouKE1MVZzw4At.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(38,19,'uploads/ecF34hdNQTuTrgQqGxpYubbCYDOOpfkPlac7aT7s.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(39,19,'uploads/3WGZ4ubIKW9WgNu1E38AMZlnZrXehhyaRP3r2b5a.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(40,20,'uploads/cqUgZtt9oJD9Awb3SpVi4QsYdBqkci1RjnRz3cLH.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(41,20,'uploads/S4T8FWvqGblGx7YzN86muCUvXler2AldO12Kf0wn.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(42,21,'uploads/34yWmSBMdeZxYkTykrSyvRWGbTJpQNnQbtJFr4Qq.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(43,21,'uploads/HbkOwL4efMt8mWZobEeEXizAkomZUCOeq3cdqjoX.png','2024-12-31 00:49:48','2024-12-31 00:49:48'),(44,22,'uploads/sJvzTezxZn1g7mfvgmklJGFLa5xZrJ5g5G8H7VcR.png','2024-12-31 00:49:49','2024-12-31 00:49:49'),(45,22,'uploads/Ti8a9pWfjAA4SkrVqKjThDw9BifRJNbxCOj1ptnO.png','2024-12-31 00:49:49','2024-12-31 00:49:49'),(46,23,'uploads/uImhmLGIPVIhkjEVToobrtdx6ei1Lnyd9hdHHF7Q.png','2024-12-31 00:49:49','2024-12-31 00:49:49'),(47,23,'uploads/dtmBA1EOyhEZQAKN2SwduwN3lpOuTCfkeuczzxR7.png','2024-12-31 00:49:49','2024-12-31 00:49:49'),(48,24,'uploads/LmvdcPL0mwUtS6ufyMh3gzI2hu0c0B2wBqDFIDdN.png','2024-12-31 00:49:49','2024-12-31 00:49:49'),(49,24,'uploads/787ssx4hwmmxTCtIGG5SZ9OVDVmRf9p4G2zlIowE.png','2024-12-31 00:49:49','2024-12-31 00:49:49');
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
UNLOCK TABLES;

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2019_12_14_000001_create_personal_access_tokens_table',1),(3,'2024_12_15_023539_create_pengajuan_tabel',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengajuan`
--

DROP TABLE IF EXISTS `pengajuan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengajuan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `type` enum('karyawan','wirausaha') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','approved','rejected','returned') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pengajuan_user_id_foreign` (`user_id`),
  CONSTRAINT `pengajuan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengajuan`
--

LOCK TABLES `pengajuan` WRITE;
/*!40000 ALTER TABLE `pengajuan` DISABLE KEYS */;
INSERT INTO `pengajuan` VALUES (2,2,'karyawan','pending',NULL,'2024-12-31 00:49:48','2024-12-31 00:49:48');
/*!40000 ALTER TABLE `pengajuan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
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
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('nasabah','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'nasabah',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_phone_unique` (`phone`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','08123456789','admin@gmail.com','admin','$2y$12$KfEny/kMseQ9Tq5/j3iV9OrQHoByrzqeigCL1BszYMo7T3F.pvM/.',NULL,'2024-12-19 07:12:00','2024-12-19 07:12:00'),(2,'user','08123456788','user@gmail.com','admin','$2y$12$Og1Js1a2ZseMo5Z3YRT9Ceh1/YR1Bl.rTP7jdjsZsCnfbp27V.QDG',NULL,'2024-12-19 07:13:03','2024-12-19 07:13:03');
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

-- Dump completed on 2025-01-01 16:29:38
