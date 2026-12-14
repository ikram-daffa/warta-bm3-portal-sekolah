/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: db_portal_bm3
-- ------------------------------------------------------
-- Server version	10.11.16-MariaDB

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
-- Current Database: `db_portal_bm3`
--

/*!40000 DROP DATABASE IF EXISTS `db_portal_bm3`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `db_portal_bm3` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `db_portal_bm3`;

--
-- Table structure for table `agenda_rsvps`
--

DROP TABLE IF EXISTS `agenda_rsvps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `agenda_rsvps` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `agenda_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `attendance_status` varchar(24) NOT NULL DEFAULT 'going',
  `note` varchar(200) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `agenda_rsvps_agenda_id_user_id_unique` (`agenda_id`,`user_id`),
  KEY `agenda_rsvps_user_id_foreign` (`user_id`),
  CONSTRAINT `agenda_rsvps_agenda_id_foreign` FOREIGN KEY (`agenda_id`) REFERENCES `agendas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `agenda_rsvps_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agenda_rsvps`
--

LOCK TABLES `agenda_rsvps` WRITE;
/*!40000 ALTER TABLE `agenda_rsvps` DISABLE KEYS */;
INSERT INTO `agenda_rsvps` VALUES
(1,1,4,'going','Siap demonstrasi Modul A, B, dan C mewakili XI PPLG 2.','2026-12-11 06:10:16','2026-12-11 06:10:16'),
(2,1,2,'going','Hadir meliput jalannya presentasi finalis.','2026-12-11 06:10:16','2026-12-11 06:10:16');
/*!40000 ALTER TABLE `agenda_rsvps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `agendas`
--

DROP TABLE IF EXISTS `agendas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `agendas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `creator_id` bigint(20) unsigned NOT NULL,
  `title` varchar(180) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `category` varchar(32) NOT NULL DEFAULT 'akademik',
  `target_audience` varchar(24) NOT NULL DEFAULT 'all',
  `department_scope` varchar(100) NOT NULL DEFAULT 'Semua Jurusan',
  `description` text NOT NULL,
  `location` varchar(160) NOT NULL,
  `organizer` varchar(120) NOT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `is_all_day` tinyint(1) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(24) NOT NULL DEFAULT 'published',
  `registration_link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `agendas_slug_unique` (`slug`),
  KEY `agendas_creator_id_foreign` (`creator_id`),
  KEY `agendas_status_starts_at_index` (`status`,`starts_at`),
  CONSTRAINT `agendas_creator_id_foreign` FOREIGN KEY (`creator_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agendas`
--

LOCK TABLES `agendas` WRITE;
/*!40000 ALTER TABLE `agendas` DISABLE KEYS */;
INSERT INTO `agendas` VALUES
(1,1,'Presentasi & Demonstrasi Hasil Karya Lomba Web Development (3 Modul)','presentasi-dan-demonstrasi-lomba-web-development-pplg-2026','lomba','students','Kelas 11 & 12 PPLG','Sesi demonstrasi aplikasi lokal, pemeriksaan kode sumber, basis data, serta tanya jawab langsung di hadapan dewan juri untuk Modul A (Portal Berita & Agenda Laravel), Modul B (Permainan Phytons), dan Modul C (YukPilih).','Lab Utama PPLG & Ruang Presentasi Multimedia','Panitia Kompetisi PPLG SMK Bina Mandiri Multimedia','2026-12-21 08:00:00','2026-12-21 15:00:00',0,1,'published',NULL,'2026-12-11 06:10:16','2026-12-11 06:10:16'),
(2,2,'Sesi Uji Coba Mandiri & Pengecekan Berkas Pendukung Peserta Lomba PPLG','klinik-teknis-pengecekan-lokal-xampp-dan-berkas-erd-peserta-lomba','lomba','students','Delegasi Kelas 11 & 12 PPLG','Pemeriksaan akhir kesiapan server lokal XAMPP, kelengkapan data uji seeder, aksesibilitas repositori GitHub, serta diagram ERD & Flowchart sebelum hari penjurian.','Lab Pengembangan Perangkat Lunak 2','Klub Pemrograman & Jurnalistik PPLG BM3','2026-12-14 13:30:00','2026-12-14 16:00:00',0,1,'published',NULL,'2026-12-11 06:10:16','2026-12-11 06:10:16'),
(3,2,'Pekan Classmeet Antarjurusan: Futsal, Speed Poster & Tantangan Logika','pembukaan-pekan-classmeet-antarjurusan-semester-ganjil','osis','students','Semua Jurusan (Kelas 10, 11, 12)','Kompetisi persahabatan antarkelas pasca-penilaian semester meliputi pertandingan futsal, lomba desain poster 90 menit, dan kuis ketangkasan logika.','Lapangan Utama & Aula Kreatif BM3','OSIS SMK Bina Mandiri Multimedia','2026-12-16 07:30:00','2026-12-17 14:30:00',0,0,'published',NULL,'2026-12-11 06:10:16','2026-12-11 06:10:16'),
(4,3,'Gelar Karya Proyek Akhir Semester PPLG, DKV, TJKT & Broadcasting','gelar-karya-kolaborasi-multimedia-dan-rekayasa-perangkat-lunak','acara_sekolah','all','Semua Jurusan','Pameran terbuka karya aplikasi siswa, instalasi desain komunikasi visual, topologi jaringan kampus, serta pemutaran film pendek karya siswa SMK Bina Mandiri Multimedia.','Aula Utama SMK Bina Mandiri Multimedia','Bidang Kurikulum & Kepala Program Keahlian','2026-12-18 08:30:00','2026-12-18 14:00:00',0,1,'published',NULL,'2026-12-11 06:10:16','2026-12-11 06:10:16'),
(5,1,'Pembagian Rapor Semester Ganjil & Konsultasi Akademik Wali Kelas','pembagian-rapor-semester-ganjil-dan-konsultasi-orang-tua','akademik','parents','Orang Tua / Wali Siswa Kelas 10–12','Pengambilan laporan capaian kompetensi semester ganjil yang dibagi dalam dua sesi pagi dan siang di ruang kelas masing-masing.','Ruang Kelas Masing-Masing Jurusan','Wakasek Kurikulum & Wali Kelas BM3','2026-12-23 08:00:00','2026-12-23 12:30:00',0,0,'published',NULL,'2026-12-11 06:10:16','2026-12-11 06:10:16'),
(6,1,'Pembekalan Portofolio GitHub & Etika Kerja Praktik Kerja Lapangan (PKL)','pembekalan-industri-dan-portofolio-digital-peserta-pkl','industri','students','Siswa Persiapan PKL Semua Jurusan','Lokakarya penataan portofolio proyek digital, penulisan dokumentasi teknis, serta simulasi komunikasi kerja bersama tim Hubungan Industri.','Aula Utama SMK Bina Mandiri Multimedia','Hubungan Industri (Hubin) BM3','2026-12-26 09:00:00','2026-12-26 12:00:00',0,0,'published',NULL,'2026-12-11 06:10:16','2026-12-11 06:10:16'),
(7,1,'Rapat Koordinasi Guru Pembina & Redaksi Jurnalistik Siswa','rapat-koordinasi-redaksi-buletin-semester-genap','akademik','teachers','Pembina Ekskul & Tim Humas','Penyusunan kalender liputan kegiatan semester genap dan evaluasi alur publikasi informasi satu pintu.','Ruang Rapat Humas Lantai 2','Wakasek Humas SMK Bina Mandiri Multimedia','2026-12-09 13:00:00','2026-12-09 15:00:00',0,0,'published',NULL,'2026-12-11 06:10:16','2026-12-11 06:10:16');
/*!40000 ALTER TABLE `agendas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bookmarks`
--

DROP TABLE IF EXISTS `bookmarks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bookmarks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `post_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookmarks_user_id_post_id_unique` (`user_id`,`post_id`),
  KEY `bookmarks_post_id_foreign` (`post_id`),
  CONSTRAINT `bookmarks_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookmarks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookmarks`
--

LOCK TABLES `bookmarks` WRITE;
/*!40000 ALTER TABLE `bookmarks` DISABLE KEYS */;
INSERT INTO `bookmarks` VALUES
(1,4,2,'2026-12-11 06:10:16','2026-12-11 06:10:16');
/*!40000 ALTER TABLE `bookmarks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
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
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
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
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `accent_tone` varchar(24) NOT NULL DEFAULT 'vermilion',
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'Pengumuman Akademik','pengumuman-akademik','Edaran resmi kurikulum, jadwal ujian, pembagian rapor, dan ketentuan akademik sekolah.','vermilion',1,'2026-12-11 06:10:16','2026-12-11 06:10:16'),
(2,'Prestasi & Kompetisi','prestasi-kompetisi','Liputan lomba kompetensi siswa, hackathon internal, serta pencapaian delegasi SMK BM3.','forest',2,'2026-12-11 06:10:16','2026-12-11 06:10:16'),
(3,'Kegiatan OSIS & Ekskul','kegiatan-osis-ekskul','Agenda classmeet, program kerja OSIS, dan aktivitas ekstrakurikuler kreatif.','amber',3,'2026-12-11 06:10:16','2026-12-11 06:10:16'),
(4,'Karya & Inovasi Jurusan','karya-inovasi-jurusan','Sorotan proyek perangkat lunak PPLG, desain visual DKV, jaringan TJKT, dan produksi siaran BCF.','ink',4,'2026-12-11 06:10:16','2026-12-11 06:10:16'),
(5,'Dunia Industri & PKL','dunia-industri-pkl','Informasi praktik kerja lapangan, kelas industri, dan persiapan karier lulusan.','forest',5,'2026-12-11 06:10:16','2026-12-11 06:10:16');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `comments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `body` text NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comments_user_id_foreign` (`user_id`),
  KEY `comments_post_id_is_approved_index` (`post_id`,`is_approved`),
  CONSTRAINT `comments_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comments`
--

LOCK TABLES `comments` WRITE;
/*!40000 ALTER TABLE `comments` DISABLE KEYS */;
INSERT INTO `comments` VALUES
(1,1,4,'Sangat membantu adanya daftar periksa berkas ERD dan panduan lokal di satu portal, jadi tim kelas kami tidak takut ada syarat yang terlewat.',1,'2026-12-11 06:10:16','2026-12-11 06:10:16'),
(2,2,2,'Jadwal presentasi tanggal 21 Desember sudah kami tautkan juga ke menu Agenda Sekolah lengkap dengan unduhan pengingat kalender.',1,'2026-12-11 06:10:16','2026-12-11 06:10:16');
/*!40000 ALTER TABLE `comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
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
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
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
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_12_11_122859_create_categories_table',1),
(5,'2026_12_11_122901_create_posts_table',1),
(6,'2026_12_11_122903_create_post_revisions_table',1),
(7,'2026_12_11_122906_create_agendas_table',1),
(8,'2026_12_11_122909_create_agenda_rsvps_table',1),
(9,'2026_12_11_122911_create_comments_table',1),
(10,'2026_12_11_122914_create_bookmarks_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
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
-- Table structure for table `post_revisions`
--

DROP TABLE IF EXISTS `post_revisions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `post_revisions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint(20) unsigned NOT NULL,
  `actor_id` bigint(20) unsigned NOT NULL,
  `from_status` varchar(24) DEFAULT NULL,
  `to_status` varchar(24) NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `post_revisions_post_id_foreign` (`post_id`),
  KEY `post_revisions_actor_id_foreign` (`actor_id`),
  CONSTRAINT `post_revisions_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `post_revisions_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `post_revisions`
--

LOCK TABLES `post_revisions` WRITE;
/*!40000 ALTER TABLE `post_revisions` DISABLE KEYS */;
INSERT INTO `post_revisions` VALUES
(1,1,2,'draft','pending_review','Mengajukan liputan utama kompetisi Web Development 3 Modul PPLG.','2026-12-09 03:10:16','2026-12-11 06:10:16'),
(2,1,1,'pending_review','published','Data tanggal presentasi 21 Desember 2026 sudah akurat. Diterbitkan sebagai berita utama.','2026-12-09 06:10:16','2026-12-11 06:10:16'),
(3,7,2,'draft','pending_review','Mohon peninjauan pembina untuk jadwal pembukaan Pekan Classmeet.','2026-12-11 03:10:16','2026-12-11 06:10:16'),
(4,8,1,'pending_review','needs_revision','Tolong lengkapi jam operasional peminjaman sore hari (15.30 - 17.00 WIB) dan sebutkan nama kepala laboratorium yang menandatangani formulir izin sebelum diterbitkan.','2026-12-10 12:10:16','2026-12-11 06:10:16');
/*!40000 ALTER TABLE `post_revisions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `posts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `author_id` bigint(20) unsigned NOT NULL,
  `reviewer_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `excerpt` text NOT NULL,
  `body` longtext NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `cover_caption` varchar(255) DEFAULT NULL,
  `status` varchar(24) NOT NULL DEFAULT 'draft',
  `target_audience` varchar(24) NOT NULL DEFAULT 'all',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `is_urgent` tinyint(1) NOT NULL DEFAULT 0,
  `revision_note` text DEFAULT NULL,
  `reading_time_minutes` smallint(5) unsigned NOT NULL DEFAULT 1,
  `views_count` int(10) unsigned NOT NULL DEFAULT 0,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `posts_slug_unique` (`slug`),
  KEY `posts_category_id_foreign` (`category_id`),
  KEY `posts_author_id_foreign` (`author_id`),
  KEY `posts_reviewer_id_foreign` (`reviewer_id`),
  KEY `posts_status_published_at_index` (`status`,`published_at`),
  KEY `posts_status_target_audience_index` (`status`,`target_audience`),
  CONSTRAINT `posts_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `posts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `posts_reviewer_id_foreign` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posts`
--

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` VALUES
(1,2,2,1,'Kompetisi Web Development Kelas 11 & 12 PPLG Tantang Siswa Bangun Tiga Modul Aplikasi Utuh','kompetisi-web-development-pplg-tiga-modul-desember-2026','Perwakilan setiap kelas PPLG SMK Bina Mandiri Multimedia merancang portal berita Laravel, permainan Python, dan sistem jajak pendapat menjelang sesi demonstrasi 21 Desember.','<p>Program Keahlian Pengembangan Perangkat Lunak dan Gim (PPLG) SMK Bina Mandiri Multimedia resmi menggelar kompetisi internal pengembangan aplikasi lintas tiga modul untuk seluruh perwakilan kelas 11 dan 12. Setiap kelas mengirimkan satu hingga lima delegasi terbaik yang mengerjakan proyek secara mandiri dari rumah dengan standar rekayasa perangkat lunak nyata.</p>\n<h2>Tiga Modul dengan Fokus Arsitektur Berbeda</h2>\n<p>Berbeda dari latihan praktikum biasa, kompetisi akhir semester ini menguji keluwesan peserta dalam tiga ranah sekaligus: <strong>Modul A</strong> mewajibkan pembangunan Portal Berita dan Agenda Sekolah berbasis framework Laravel, <strong>Modul B</strong> menantang logika interaktif melalui Permainan Phytons, sementara <strong>Modul C</strong> menguji perancangan Sistem Jajak Pendapat YukPilih.</p>\n<p>Panitia menegaskan bahwa peserta diperbolehkan memanfaatkan dokumentasi internet, referensi terbuka, serta asisten kecerdasan buatan selama proses pengembangan, namun setiap peserta wajib memahami struktur kode secara menyeluruh untuk menjawab sesi tanya jawab langsung di hadapan dewan juri.</p>\n<blockquote>Keberhasilan proyek tidak semata diukur dari tampilan antarmuka, melainkan dari kelengkapan alur kerja, kesiapan eksekusi lokal, kerapian basis data, serta kemampuan peserta menjelaskan keputusan teknis di balik kodenya.</blockquote>\n<h2>Persiapan Berkas & Demonstrasi 21 Desember 2026</h2>\n<p>Seluruh tautan repositori kode sumber wajib dapat diakses oleh juri lengkap dengan petunjuk instalasi lokal, daftar akun uji, skema ERD basis data, serta diagram alur sistem. Puncak presentasi dan demonstrasi langsung dijadwalkan berlangsung pada Senin, 21 Desember 2026.</p>','/images/covers/pplg-competition.jpg','Kolaborasi siswa PPLG merancang arsitektur aplikasi web tiga modul di laboratorium komputer (Foto ilustrasi simulasi portal lomba).','published','students',1,0,0,NULL,2,288,'2026-12-09 03:10:16','2026-12-09 06:10:16','2026-12-11 06:10:16','2026-12-11 06:41:17'),
(2,1,1,1,'Edaran Resmi: Ketentuan Pengumpulan Repositori, Akun Uji, dan Diagram Pendukung Demonstrasi 21 Desember','edaran-resmi-ketentuan-pengumpulan-kode-sumber-dan-berkas-demo-lomba-pplg','Seluruh peserta lomba Web Development kelas 11 dan 12 PPLG wajib memastikan aplikasi berjalan di lingkungan lokal beserta dokumen ERD dan panduan eksekusi.','<p>Diberitahukan kepada seluruh perwakilan kelas 11 dan kelas 12 PPLG SMK Bina Mandiri Multimedia bahwa pengumpulan karya kompetisi tiga modul harus memenuhi daftar periksa kesiapan teknis sebelum hari presentasi.</p>\n<h2>Daftar Periksa Wajib Peserta</h2>\n<ul>\n<li>Tautan kode sumber (GitHub atau repositori daring) untuk masing-masing modul telah diatur publik atau dapat diakses penuh oleh tim juri.</li>\n<li>Aplikasi Modul A wajib menggunakan framework Laravel dan dapat dijalankan secara lokal tanpa kendala koneksi basis data.</li>\n<li>Menyertakan dokumen petunjuk menjalankan aplikasi secara lokal (README), daftar akun uji setiap peran, serta data awal (seeder).</li>\n<li>Melampirkan berkas perancangan berupa Entity Relationship Diagram (ERD) dan Flowchart alur kerja utama aplikasi.</li>\n</ul>\n<p>Peserta diimbau melakukan uji coba mandiri pada perangkat presentasi minimal sehari sebelum jadwal demonstrasi tanggal 21 Desember 2026 agar proses penilaian berjalan tepat waktu dan tertib.</p>','/images/covers/academic-edaran.jpg','Berkas edaran teknis dan penjadwalan demonstrasi proyek akhir semester (Foto ilustrasi simulasi redaksi).','published','all',0,1,1,NULL,1,412,'2026-12-10 01:10:16','2026-12-10 02:10:16','2026-12-11 06:10:16','2026-12-11 06:10:16'),
(3,4,3,1,'Kolaborasi Empat Jurusan di Gelar Karya Akhir Semester: Dari Sistem Informasi Sekolah hingga Produksi Siaran Langsung','kolaborasi-lintas-jurusan-gelar-karya-multimedia-dan-aplikasi-siswa-bm3','Siswa PPLG, DKV, TJKT, dan Broadcasting berkolaborasi menata ruang pamer proyek terpadu di Aula Utama SMK Bina Mandiri Multimedia.','<p>Suasana laboratorium kreatif dan aula utama SMK Bina Mandiri Multimedia tampak lebih sibuk pada pekan penutup semester ganjil. Empat jurusan unggulan menyatukan hasil proyek berbasis masalah nyata ke dalam satu pameran terkurasi yang terbuka bagi guru serta orang tua murid.</p>\n<h2>Sinergi Teknis di Balik Layar</h2>\n<p>Tim siswa PPLG menyiapkan aplikasi web layanan kampus dan purwarupa gim edukasi, sementara rekan-rekan Desain Komunikasi Visual (DKV) merancang identitas visual pameran serta tata letak katalog cetak. Di sisi infrastruktur, siswa TJKT membangun jaringan lokal khusus server demonstrasi agar pengunjung dapat mencoba aplikasi langsung lewat ponsel masing-masing tanpa hambatan kuota.</p>\n<p>Seluruh rangkaian presentasi panggung direkam dan disiarkan melalui kanal internal oleh tim produksi Broadcasting dan Perfilman (BCF), menghadirkan standar dokumentasi acara layaknya ruang siar profesional.</p>','/images/covers/multimedia-showcase.jpg','Persiapan ruang pamer kolaborasi proyek empat jurusan SMK Bina Mandiri Multimedia (Foto ilustrasi simulasi redaksi).','published','all',0,0,0,NULL,1,196,'2026-12-08 04:10:16','2026-12-08 06:10:16','2026-12-11 06:10:16','2026-12-11 06:10:16'),
(4,3,2,1,'Mengakhiri Info Tercecer di Grup Chat, OSIS & Humas BM3 Terapkan Meja Redaksi Satu Pintu','redaksi-osis-luncurkan-alur-pengiriman-liputan-siswa-terverifikasi','Pengurus ekstrakurikuler kini dapat mengirim naskah berita dan usulan jadwal acara melalui alur kurasi berjenjang sebelum tayang ke warga sekolah.','<p>Selama ini pengumuman lomba, perubahan ruang kegiatan, hingga dokumentasi prestasi ekstrakurikuler kerap tertumpuk oleh ratusan percakapan harian di grup pesan instan kelas. Akibatnya, banyak siswa maupun wali murid melewatkan tenggat pendaftaran penting.</p>\n<h2>Alur Tulis, Tinjau, dan Terbit</h2>\n<p>Melalui sistem meja redaksi Warta BM3, setiap pengurus OSIS dan koordinator ekstrakurikuler memiliki akses sebagai redaktur untuk menyusun draf berita lengkap dengan ringkasan, kategori rubrik, serta sasaran pembaca. Naskah yang diajukan otomatis masuk ke antrean kurasi pembina untuk diperiksa kelengkapan fakta dan bahasanya.</p>\n<p>Apabila terdapat data waktu atau lokasi yang belum rinci, pembina dapat mengembalikan draf dengan catatan revisi terstruktur yang langsung terlihat di dasbor penulis tanpa perlu bertukar berkas terpisah.</p>','/images/covers/osis-newsroom.jpg','Rapat penyuntingan naskah redaksi jurnalisme siswa bersama tim dokumentasi (Foto ilustrasi simulasi redaksi).','published','all',0,0,0,NULL,1,168,'2026-12-07 03:10:16','2026-12-07 06:10:16','2026-12-11 06:10:16','2026-12-11 06:10:16'),
(5,1,1,1,'Panduan Kehadiran Orang Tua/Wali pada Pembagian Rapor Semester Ganjil & Sesi Konsultasi Akademik','panduan-orang-tua-pengambilan-rapor-semester-ganjil-dan-konsultasi-wali-kelas','Jadwal kedatangan dibagi dalam dua sesi per tingkat kelas untuk menjaga kenyamanan konsultasi perkembangan belajar siswa bersama wali kelas.','<p>Menjelang berakhirnya kegiatan pembelajaran semester ganjil tahun ajaran berjalan, SMK Bina Mandiri Multimedia mengundang Bapak/Ibu Orang Tua atau Wali Siswa untuk hadir dalam agenda pengambilan laporan hasil belajar sekaligus diskusi perkembangan kompetensi putra-putrinya.</p>\n<h2>Pembagian Sesi Kedatangan</h2>\n<ul>\n<li><strong>Sesi Pagi (08.00 – 10.00 WIB):</strong> Orang tua/wali siswa Kelas X seluruh program keahlian dan Kelas XI PPLG &amp; DKV.</li>\n<li><strong>Sesi Siang (10.30 – 12.30 WIB):</strong> Orang tua/wali siswa Kelas XI TJKT &amp; BCF serta seluruh Kelas XII.</li>\n</ul>\n<p>Bapak/Ibu dapat menyimpan jadwal ini langsung ke kalender ponsel melalui halaman Agenda Sekolah agar memperoleh pengingat otomatis sehari sebelum acara.</p>','/images/covers/parent-rapor.jpg','Penataan ruang kelas untuk sesi konsultasi akademik orang tua dan wali kelas (Foto ilustrasi simulasi redaksi).','published','parents',0,1,0,NULL,1,231,'2026-12-06 06:10:16','2026-12-06 06:10:16','2026-12-11 06:10:16','2026-12-11 06:10:16'),
(6,5,1,1,'Pembekalan Praktik Kerja Lapangan: Siswa Disiapkan Merapikan Repositori Portofolio dan Komunikasi Tim','pembekalan-portofolio-git-dan-etika-kerja-jelang-pkl-kelas-12','Hubungan Industri BM3 membekali siswa dengan kebiasaan dokumentasi proyek, pengelolaan versi kode, serta disiplin komunikasi kerja.','<p>Kesiapan teknis di ruang praktik perlu diimbangi dengan kerapian dokumentasi ketika siswa terjun ke lingkungan kerja profesional. Dalam sesi pembekalan Praktik Kerja Lapangan (PKL) pekan ini, tim Hubungan Industri menekankan pentingnya portofolio yang dapat diverifikasi secara langsung.</p>\n<p>Bagi siswa rumpun teknologi informasi dan kreatif, kerapian struktur repositori GitHub, kejelasan berkas dokumentasi proyek, serta ketepatan waktu pelaporan progres harian menjadi pembeda utama saat proses penempatan di mitra industri.</p>','/images/covers/industry-pkl.jpg','Sesi pembekalan kesiapan portofolio digital dan budaya kerja industri siswa kelas 12 (Foto ilustrasi simulasi redaksi).','published','students',0,0,0,NULL,1,143,'2026-12-05 06:10:16','2026-12-05 06:10:16','2026-12-11 06:10:16','2026-12-11 06:10:16'),
(7,3,2,NULL,'Bagan Pertandingan Pekan Classmeet Antarjurusan BM3: Futsal, Desain Poster Cepat, dan Adu Logika Koding','usulan-liputan-persiapan-pekan-classmeet-e-sport-dan-futsal-antarjurusan','OSIS menyiapkan tiga cabang kompetisi persahabatan pasca-ujian untuk mempererat kekompakan siswa kelas 10 hingga kelas 12.','<p>Setelah merampungkan rangkaian penilaian akhir semester, pengurus OSIS SMK Bina Mandiri Multimedia telah menyusun bagan pertandingan Pekan Classmeet yang menggabungkan olahraga lapangan dan tantangan kreatif khas sekolah multimedia.</p>\n<p>Selain turnamen futsal antarkelas di lapangan utama, tahun ini panitia menambahkan cabang <em>Speed Poster Challenge</em> selama 90 menit serta kuis cepat pemecahan masalah algoritma bagi perwakilan kelas.</p>','/images/covers/osis-newsroom.jpg','Draf naskah OSIS yang siap ditinjau oleh pembina di Meja Redaksi.','pending_review','students',0,0,0,NULL,1,0,'2026-12-11 03:10:16',NULL,'2026-12-11 06:10:16','2026-12-11 06:10:16'),
(8,4,3,1,'Tata Cara Peminjaman Studio Kamera & Ruang Podcast BM3 untuk Proyek Ekstrakurikuler','draf-jadwal-penggunaan-studio-produksi-bcf-semester-genap','Panduan alur reservasi alat dokumentasi dan ruang rekam suara bagi pengurus ekskul di luar jam praktikum.','<p>Untuk menjaga ketersediaan perangkat produksi bersama, peminjaman ruang podcast dan unit kamera dokumentasi sekolah kini wajib didaftarkan minimal dua hari kerja sebelum kegiatan berlangsung.</p>','/images/covers/multimedia-showcase.jpg','Draf panduan penggunaan studio bersama.','needs_revision','students',0,0,0,'Tolong lengkapi jam operasional peminjaman sore hari (15.30 - 17.00 WIB) dan sebutkan nama kepala laboratorium yang menandatangani formulir izin sebelum diterbitkan.',1,0,'2026-12-10 06:10:16',NULL,'2026-12-11 06:10:16','2026-12-11 06:10:16');
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
INSERT INTO `sessions` VALUES
('3RwwMGexT3xPg2nbVdEsZ7gNTSgloxar1GGqtLuO',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiI0WWpOZGtnVm5FMXFSajRHWlJEUmY1NDRVT2RrdGNEQTFZNlc0NW4yIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZ2VuZGEiLCJyb3V0ZSI6ImFnZW5kYXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1796994683),
('CgkiSivM0B8sF34ZkJliXovvyGT0scAJfLKqqrDD',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJmOG5mQkp0WjROUjZFcGtzMExqTXdobjBaM25rNUdkOHZnaFI3OU1GIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZ2VuZGEiLCJyb3V0ZSI6ImFnZW5kYXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1796996107),
('HFuR5iwaZSafB1uJzLd1Gzf5cWdV8MZ1Fbt7ZAq5',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJuc21ESWlGbVozaTlhUlJQS1BZbktkbnJzSG9MN21VSXBQMUJEc3ZLIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9iZXJpdGFcL2tvbXBldGlzaS13ZWItZGV2ZWxvcG1lbnQtcHBsZy10aWdhLW1vZHVsLWRlc2VtYmVyLTIwMjYiLCJyb3V0ZSI6InBvc3RzLnNob3cifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJ2aWV3ZWRfcG9zdF8xIjp0cnVlfQ==',1796994672),
('j00b5KbUBywwBt8KKbqNE3rV7JQN1ZHKJ3RJiJHO',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJxMkxaMTJ0YzJwN2xidjlMMVlQOGs5OWlBeEVvMHU5Y1R0NVUzS1drIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9iZXJpdGFcL2tvbXBldGlzaS13ZWItZGV2ZWxvcG1lbnQtcHBsZy10aWdhLW1vZHVsLWRlc2VtYmVyLTIwMjYiLCJyb3V0ZSI6InBvc3RzLnNob3cifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJ2aWV3ZWRfcG9zdF8xIjp0cnVlfQ==',1796996094),
('JA0IbIgEYAavJFD3ef96iPgipXVPE3K9fCzaLJ9U',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiIwVklNaEVUdzhiTldvNjhBTUhrVFdERm1raEVqSGFUVjVDV0ZQelhRIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9iZXJpdGFcL2tvbXBldGlzaS13ZWItZGV2ZWxvcG1lbnQtcHBsZy10aWdhLW1vZHVsLWRlc2VtYmVyLTIwMjYiLCJyb3V0ZSI6InBvc3RzLnNob3cifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJ2aWV3ZWRfcG9zdF8xIjp0cnVlfQ==',1796996485),
('sxQG9aMNmdqpYV6aVPD4aa8qqgd3mdg6PAjl5UKJ',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJPemdPOU1KaVhIOGgxQllkbWR5T3pBWkRRdmFiaEh4TGlYWU5QVzdZIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9iZXJpdGFcL2tvbXBldGlzaS13ZWItZGV2ZWxvcG1lbnQtcHBsZy10aWdhLW1vZHVsLWRlc2VtYmVyLTIwMjYiLCJyb3V0ZSI6InBvc3RzLnNob3cifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJ2aWV3ZWRfcG9zdF8xIjp0cnVlfQ==',1796995983),
('xEZenvg1sbVVzresSkBupDYXKEj9MW6FSmH6tdE0',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJHaHBXUzRrQnh3UnBEZGVYZDByNUxVMUJoVDFPZmNEbXF3bDh0T3hBIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZ2VuZGEiLCJyb3V0ZSI6ImFnZW5kYXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1796996494),
('zfBdzf2aUWi773mYJtD1SOMsjT9p3XZHOcLXB7OM',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJBMmsyb2Q5b3dycEhJSE13cm00MkdZaTJ2TlFSVGVrbzlza3l3bllGIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZ2VuZGEiLCJyb3V0ZSI6ImFnZW5kYXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1796995992);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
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
  `role` varchar(24) NOT NULL DEFAULT 'student',
  `unit` varchar(120) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Hendra Wijaya, S.Kom.','pembina@bm3.sch.id','admin','Wakasek Humas & Pembina Redaksi BM3','Penanggung jawab kurasi buletin resmi, publikasi berita sekolah, dan sinkronisasi kalender akademik SMK Bina Mandiri Multimedia.','2026-12-11 06:10:16','$2y$12$JeobzS2dSTjKMdS0omVoser968yWIGCij9e5uq1O/4Z3RU1QClDTW',NULL,'2026-12-11 06:10:16','2026-12-11 06:10:16'),
(2,'Nadia Putri Pratama','redaksi.osis@bm3.sch.id','editor','Divisi Jurnalistik OSIS — XII PPLG 1','Redaktur siswa yang meliput agenda kompetisi teknologi, kegiatan OSIS, serta inovasi laboratorium PPLG.','2026-12-11 06:10:16','$2y$12$JeobzS2dSTjKMdS0omVoser968yWIGCij9e5uq1O/4Z3RU1QClDTW',NULL,'2026-12-11 06:10:16','2026-12-11 06:10:16'),
(3,'Rafi Akbar Ramadhan','jurnalistik@bm3.sch.id','editor','Ekskul BM3 Creative Press — XI DKV 2','Jurnalis visual dan dokumentasi pameran karya siswa lintas jurusan multimedia.','2026-12-11 06:10:16','$2y$12$JeobzS2dSTjKMdS0omVoser968yWIGCij9e5uq1O/4Z3RU1QClDTW',NULL,'2026-12-11 06:10:16','2026-12-11 06:10:16'),
(4,'Dimas Arya Saputra','siswa.pplg@bm3.sch.id','student','Siswa Kelas XI PPLG 2','Peserta kelas pengembangan perangkat lunak yang aktif mengikuti kompetisi web development sekolah.','2026-12-11 06:10:16','$2y$12$JeobzS2dSTjKMdS0omVoser968yWIGCij9e5uq1O/4Z3RU1QClDTW',NULL,'2026-12-11 06:10:16','2026-12-11 06:10:16');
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

-- Dump completed on 2026-12-14 18:46:45
