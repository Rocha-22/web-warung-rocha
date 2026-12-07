-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: db.fr-roub1.bengt.wasmernet.com    Database: db_299c2193
-- ------------------------------------------------------
-- Server version	8.4.11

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
-- Table structure for table `beritas`
--

DROP TABLE IF EXISTS `beritas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `beritas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ringkasan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `beritas`
--

LOCK TABLES `beritas` WRITE;
/*!40000 ALTER TABLE `beritas` DISABLE KEYS */;
INSERT INTO `beritas` VALUES (1,'Lonjakan Harga Telur Akhir Tahun','Berita','Harga telur ayam di tingkat peternak wilayah Sumatera Selatan dilaporkan mengalami kenaikan dari Rp22.500 menjadi Rp23.500. Lonjakan ini dipicu oleh peningkatan permintaan konsumen serta penurunan populasi ayam yang sudah tidak produktif.\r\nKepala Dinas Ketahanan Pangan dan Peternakan Ruzuan Effendi memprediksi harga di pasaran dapat melonjak lebih tinggi hingga mencapai kisaran Rp26.000 per kilogram.\r\n\r\n\"Naik. Tapi ada beberapa pasar belum mengalami lonjakan karena masih ada stok sebelumnya. Kemungkinan bakal naik,\" ujar Ruzuan, Senin (30/11/2026).\r\n\r\nBaca artikel detiksumbagsel, \"Infografis: Lonjakan Harga Telur Akhir Tahun\" selengkapnya https://www.detik.com/sumbagsel/berita/d-8777703/infografis-lonjakan-harga-telur-akhir-tahun.','lonjakan-harga-telur-akhir-tahun-1796631290.jpg','2026-12-07 07:23:42','2026-12-07 08:14:50'),(2,'Viral INNILO dari Wings Group Disebut Mirip MILO, Strategi “Amati, Tiru, Murahkan” Kembali Jadi Sorotan','Berita','Produk minuman kemasan terbaru dari Wings Group, INNILO, tengah menjadi perbincangan hangat di media sosial. Minuman cokelat dengan kandungan malt tersebut ramai dibahas karena dianggap memiliki konsep yang mirip dengan produk minuman energi cokelat yang sudah lebih dulu dikenal luas di pasar Indonesia.\r\n\r\nKemunculan INNILO memicu berbagai reaksi dari netizen. Sebagian mengaku kagum dengan keberanian Wings Group dalam memasuki segmen pasar yang selama ini telah dihuni merek-merek besar. Tak sedikit pula yang menilai langkah tersebut merupakan bagian dari strategi bisnis yang selama ini identik dengan perusahaan tersebut. Strategi Wings Group Kembali Jadi Sorotan Dalam kolom komentar unggahan yang membahas produk INNILO, banyak netizen menyoroti pola bisnis Wings Group yang dinilai kerap menghadirkan alternatif produk dengan harga lebih terjangkau dibanding pemimpin pasar. Salah satu akun menyebut strategi tersebut sudah lama diterapkan dan terbukti mampu membuat berbagai produk Wings bertahan di tengah persaingan. \"Wings strateginya gitu. Tiru dan buat lebih murah. Mereka tidak berusaha jadi nomer satu tp penjualanya di brand tertentu hampir selalu di posisi 2 atau 3 terlaris,\" tulis akun @m.amirrudin_2. Komentar tersebut mendapat respons dari banyak pengguna media sosial yang menilai strategi tersebut menjadi salah satu kekuatan utama Wings Group dalam memperluas pangsa pasar di berbagai kategori produk.\r\n\r\nSumber Artikel berjudul \"Viral INNILO dari Wings Group Disebut Mirip MILO, Strategi “Amati, Tiru, Murahkan” Kembali Jadi Sorotan\", selengkapnya dengan link: https://salatigaterkini.pikiran-rakyat.com/entertainment/pr-15810451300/viral-innilo-dari-wings-group-disebut-mirip-milo-strategi-amati-tiru-murahkan-kembali-jadi-sorotan?page=all','viral-innilo-dari-wings-group-disebut-mirip-milo-strategi-amati-tiru-murahkan-kembali-jadi-sorotan-1796631275.jpg','2026-12-07 07:33:09','2026-12-07 08:14:35');
/*!40000 ALTER TABLE `beritas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!50503 SET character_set_client = utf8mb4 */;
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
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
-- Table structure for table `galeris`
--

DROP TABLE IF EXISTS `galeris`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `galeris` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galeris`
--

LOCK TABLES `galeris` WRITE;
/*!40000 ALTER TABLE `galeris` DISABLE KEYS */;
INSERT INTO `galeris` VALUES (1,'Warung Rocha','Melayani keluarga sejak tahun 2012, Warung Rocha hadir menyediakan berbagai kebutuhan pokok harian Anda dengan harga terjangkau dan kualitas terbaik.','warung-rocha-1796631254.jpeg','2026-12-07 07:17:36','2026-12-07 08:14:14');
/*!40000 ALTER TABLE `galeris` ENABLE KEYS */;
UNLOCK TABLES;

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
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_30_171301_create_produks_table',1),(5,'2026_11_30_224555_add_role_to_users_table',1),(6,'2026_11_30_225118_create_beritas_table',1),(7,'2026_11_30_225128_create_galeris_table',1),(8,'2026_12_02_102340_add_phone_and_address_to_users_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produks`
--

DROP TABLE IF EXISTS `produks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `produks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` int NOT NULL,
  `stok` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tersedia',
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produks`
--

LOCK TABLES `produks` WRITE;
/*!40000 ALTER TABLE `produks` DISABLE KEYS */;
INSERT INTO `produks` VALUES (1,'Beras Ramos Pulen 5 Kg','Beras & Biji-bijian',74000,'Tersedia','beras-ramos.jpg','Beras putih bersih dan pulen untuk konsumsi harian keluarga.','2026-12-07 07:05:14','2026-12-07 07:05:14'),(2,'Beras Pandan Wangi 2.5 Kg','Beras & Biji-bijian',41000,'Tersedia','beras-pandan.jpg','Beras wangi alami dengan tekstur nasi lembut.','2026-12-07 07:05:15','2026-12-07 07:05:15'),(3,'Kacang Hijau Kupas 500 gr','Beras & Biji-bijian',14000,'Tersedia','kacang-hijau.jpg','Kacang hijau kering pilihan untuk bubur atau kue.','2026-12-07 07:05:15','2026-12-07 07:05:15'),(4,'Minyak Goreng Kemasan 2 Liter','Minyak & Mentega',36000,'Tersedia','minyak-2l.jpg','Minyak goreng sawit jernih untuk menggoreng dan menumis.','2026-12-07 07:05:15','2026-12-07 07:05:15'),(5,'Minyak Goreng Pouch 1 Liter','Minyak & Mentega',18500,'Tersedia','minyak-1l.jpg','Kemasan praktis 1 liter untuk kebutuhan rumah tangga.','2026-12-07 07:05:16','2026-12-07 07:05:16'),(6,'Margarin Sachet 200 gr','Minyak & Mentega',9500,'Tersedia','margarin-200g.jpg','Cocok untuk olesan roti, tumisan, dan adonan kue.','2026-12-07 07:05:16','2026-12-07 07:05:16'),(7,'Gula Pasir Putih 1 Kg','Gula & Kopi',17500,'Tersedia','gula-1kg.jpg','Gula kristal putih bersih untuk minuman dan masakan.','2026-12-07 07:05:17','2026-12-07 07:05:17'),(8,'Gula Merah Aren 500 gr','Gula & Kopi',16000,'Tersedia','gula-merah.jpg','Gula batok alami untuk kolak, wedang, dan bumbu.','2026-12-07 07:05:17','2026-12-07 07:05:17'),(9,'Kopi Bubuk Hitam 250 gr','Gula & Kopi',19000,'Tersedia','kopi-250g.jpg','Kopi bubuk aromatik untuk seduhan pagi atau malam.','2026-12-07 07:05:17','2026-12-07 07:05:17'),(10,'Teh Celup Kotak Isi 25','Gula & Kopi',7500,'Tersedia','teh-25.jpg','Teh celup praktis untuk sajian hangat keluarga.','2026-12-07 07:05:18','2026-12-07 07:05:18'),(11,'Telur Ayam Negeri 1 Kg','Telur & Mie Instan',28000,'Tersedia','telur-1kg.jpg','Telur segar pilihan dengan cangkang utuh.','2026-12-07 07:05:18','2026-12-07 07:05:18'),(12,'Aqua galon 19 Liter','Air Minum & Minuman',22000,'Tersedia','aqua-19l.jpg','Air mineral kemasan 19 liter untuk kebutuhan rumah tangga.','2026-12-07 07:05:18','2026-12-07 07:05:18'),(13,'Aqua botol 600 ml','Air Minum & Minuman',3000,'Habis','aqua-600ml.jpg','Air mineral kemasan 600 ml untuk kebutuhan sehari-hari.','2026-12-07 07:05:19','2026-12-07 07:05:19'),(14,'Mie Instan Goreng','Telur & Mie Instan',4000,'Tersedia','mie-goreng.jpg','Mie instan goreng dengan bumbu khas untuk sajian cepat dan lezat.','2026-12-07 07:05:19','2026-12-07 07:05:19'),(15,'Mie Instan Kuah Soto','Telur & Mie Instan',3500,'Tersedia','mie-soto.jpg','Mie kuah rasa soto gurih untuk menu praktis.','2026-12-07 07:05:19','2026-12-07 07:05:19');
/*!40000 ALTER TABLE `produks` ENABLE KEYS */;
UNLOCK TABLES;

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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Rizky Rocha','admin','admin@warungrocha.id',NULL,NULL,'2026-12-07 07:05:14','$2y$12$4xfrV7UAJ1nu9NSvf8591uwYfvCvK10mM4JwCww4nzGvOq3PibQyy','admin','Noi4l5eVsQ','2026-12-07 07:05:14','2026-12-07 07:05:14'),(2,'Warung Rocha','ochawarung','ochawarung@gmail.com','089737473','Tangerang',NULL,'$2y$12$1hRYv2iw0Skte47rsobHau2.0bmzKEWTmsaMgifzh9mwIW0GLVjda','admin',NULL,'2026-12-07 07:19:37','2026-12-07 07:19:37');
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

-- Dump completed on 2026-12-07 15:51:53
