-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: autooto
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
-- Current Database: `autooto`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `autooto` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `autooto`;

--
-- Table structure for table `bengkel`
--

DROP TABLE IF EXISTS `bengkel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bengkel` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kota` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Bandar Lampung',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_bengkel_no_telp` (`no_telp`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bengkel`
--

LOCK TABLES `bengkel` WRITE;
/*!40000 ALTER TABLE `bengkel` DISABLE KEYS */;
INSERT INTO `bengkel` VALUES (1,'Maju Motor','Jl. Teuku Umar No. 12, Kedaton','0721701234','Bandar Lampung','2026-12-10 23:09:52','2026-12-10 23:09:52'),(2,'Sinar Jaya Motor','Jl. Z.A. Pagar Alam No. 45, Rajabasa','0721781122','Bandar Lampung','2026-12-10 23:09:52','2026-12-10 23:09:52'),(3,'Rajabasa Auto Service','Jl. Soekarno-Hatta No. 88, Rajabasa','0721702345','Bandar Lampung','2026-12-10 23:09:52','2026-12-10 23:09:52'),(4,'Tunas Toyota Way Halim','Jl. Sultan Agung No. 3, Way Halim','0721787000','Bandar Lampung','2026-12-10 23:09:52','2026-12-10 23:09:52'),(5,'AHASS Kedaton','Jl. Teuku Umar No. 101, Kedaton','0721704567','Bandar Lampung','2026-12-10 23:09:52','2026-12-10 23:09:52'),(6,'Planet Ban Antasari','Jl. Pangeran Antasari No. 20, Tanjung Baru','0721261234','Bandar Lampung','2026-12-10 23:09:52','2026-12-10 23:09:52'),(7,'Bengkel Berkah Tanjung Karang','Jl. Kartini No. 55, Tanjung Karang','0721252345','Bandar Lampung','2026-12-10 23:09:52','2026-12-10 23:09:52'),(8,'Yamaha Flagship Lampung','Jl. Raden Intan No. 70, Enggal','0721263456','Bandar Lampung','2026-12-10 23:09:52','2026-12-10 23:09:52'),(9,'Honda Lampung Service','Jl. Ikan Tenggiri No. 9, Teluk Betung','0721484567','Bandar Lampung','2026-12-10 23:09:52','2026-12-10 23:09:52'),(10,'Bengkel Sejahtera Way Kandis','Jl. Pulau Sebesi No. 14, Sukarame','0721771234','Bandar Lampung','2026-12-10 23:09:52','2026-12-10 23:09:52'),(11,'Auto2000 Lampung','Jl. Yos Sudarso No. 1, Panjang','0721488000','Bandar Lampung','2026-12-10 23:09:52','2026-12-10 23:09:52'),(12,'Bengkel Mandiri Sukarame','Jl. Ryacudu No. 30, Sukarame','0721773456','Bandar Lampung','2026-12-10 23:09:52','2026-12-10 23:09:52'),(13,'Bengkel Sumber Rejeki','Jl. Imam Bonjol No. 210, Kemiling','0721271234','Bandar Lampung','2026-12-10 23:09:52','2026-12-10 23:09:52'),(14,'Bengkel Jaya Abadi','Jl. A.H. Nasution No. 5','072541234','Metro','2026-12-10 23:09:52','2026-12-10 23:09:52'),(15,'Natar Motor','Jl. Raya Natar No. 77','072191234','Lampung Selatan','2026-12-10 23:09:52','2026-12-10 23:09:52');
/*!40000 ALTER TABLE `bengkel` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_servis`
--

DROP TABLE IF EXISTS `detail_servis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_servis` (
  `servis_id` bigint unsigned NOT NULL,
  `jenis_servis_id` bigint unsigned NOT NULL,
  `biaya_jasa` decimal(12,2) NOT NULL,
  PRIMARY KEY (`servis_id`,`jenis_servis_id`),
  KEY `fk_ds_jenis` (`jenis_servis_id`),
  CONSTRAINT `fk_ds_jenis` FOREIGN KEY (`jenis_servis_id`) REFERENCES `jenis_servis` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_ds_servis` FOREIGN KEY (`servis_id`) REFERENCES `servis` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ck_detail_servis_biaya` CHECK ((`biaya_jasa` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_servis`
--

LOCK TABLES `detail_servis` WRITE;
/*!40000 ALTER TABLE `detail_servis` DISABLE KEYS */;
INSERT INTO `detail_servis` VALUES (1,1,50000.00),(1,2,150000.00),(2,1,25000.00),(2,11,50000.00),(3,3,75000.00),(4,1,25000.00),(5,2,175000.00),(5,5,30000.00),(6,1,60000.00),(7,11,60000.00),(8,13,40000.00),(9,7,100000.00),(10,1,25000.00),(11,1,55000.00),(12,15,80000.00),(13,8,30000.00),(13,9,75000.00),(14,12,40000.00),(15,1,50000.00),(16,3,40000.00);
/*!40000 ALTER TABLE `detail_servis` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_ds_after_insert` AFTER INSERT ON `detail_servis` FOR EACH ROW BEGIN
    IF @autooto_seed IS NULL THEN
        CALL sp_hitung_total_servis(NEW.servis_id);
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_ds_after_delete` AFTER DELETE ON `detail_servis` FOR EACH ROW BEGIN
    IF @autooto_seed IS NULL THEN
        CALL sp_hitung_total_servis(OLD.servis_id);
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `detail_suku_cadang`
--

DROP TABLE IF EXISTS `detail_suku_cadang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_suku_cadang` (
  `servis_id` bigint unsigned NOT NULL,
  `suku_cadang_id` bigint unsigned NOT NULL,
  `qty` int NOT NULL,
  `harga_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(14,2) GENERATED ALWAYS AS ((`qty` * `harga_satuan`)) STORED,
  PRIMARY KEY (`servis_id`,`suku_cadang_id`),
  KEY `fk_dsc_suku_cadang` (`suku_cadang_id`),
  CONSTRAINT `fk_dsc_servis` FOREIGN KEY (`servis_id`) REFERENCES `servis` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_dsc_suku_cadang` FOREIGN KEY (`suku_cadang_id`) REFERENCES `suku_cadang` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `ck_dsc_harga` CHECK ((`harga_satuan` >= 0)),
  CONSTRAINT `ck_dsc_qty` CHECK ((`qty` > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_suku_cadang`
--

LOCK TABLES `detail_suku_cadang` WRITE;
/*!40000 ALTER TABLE `detail_suku_cadang` DISABLE KEYS */;
INSERT INTO `detail_suku_cadang` (`servis_id`, `suku_cadang_id`, `qty`, `harga_satuan`) VALUES (1,1,4,85000.00),(1,5,1,45000.00),(2,2,1,55000.00),(2,3,1,20000.00),(3,11,1,180000.00),(4,2,1,55000.00),(5,6,1,90000.00),(5,8,4,110000.00),(6,1,4,85000.00),(6,5,1,45000.00),(7,17,1,140000.00),(9,18,1,120000.00),(10,2,1,55000.00),(11,1,3,85000.00),(12,9,1,25000.00),(13,12,1,750000.00),(13,16,2,35000.00),(14,14,1,320000.00),(15,1,4,85000.00),(16,10,1,65000.00);
/*!40000 ALTER TABLE `detail_suku_cadang` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_dsc_before_insert` BEFORE INSERT ON `detail_suku_cadang` FOR EACH ROW BEGIN
    DECLARE v_stok INT;
    DECLARE v_nama VARCHAR(100);
    DECLARE v_pesan VARCHAR(255);

    IF @autooto_seed IS NULL THEN
        SELECT stok, nama INTO v_stok, v_nama
          FROM suku_cadang
         WHERE id = NEW.suku_cadang_id
           FOR UPDATE;

        IF v_stok IS NULL OR v_stok < NEW.qty THEN
            SET v_pesan = CONCAT('Stok suku cadang tidak mencukupi: ', COALESCE(v_nama, '?'),
                                 ' (sisa ', COALESCE(v_stok, 0), ', diminta ', NEW.qty, ')');
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = v_pesan;
        END IF;
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_dsc_after_insert` AFTER INSERT ON `detail_suku_cadang` FOR EACH ROW BEGIN
    IF @autooto_seed IS NULL THEN
        UPDATE suku_cadang SET stok = stok - NEW.qty WHERE id = NEW.suku_cadang_id;
        CALL sp_hitung_total_servis(NEW.servis_id);
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_dsc_after_delete` AFTER DELETE ON `detail_suku_cadang` FOR EACH ROW BEGIN
    IF @autooto_seed IS NULL THEN
        UPDATE suku_cadang SET stok = stok + OLD.qty WHERE id = OLD.suku_cadang_id;
        CALL sp_hitung_total_servis(OLD.servis_id);
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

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
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jenis_servis`
--

DROP TABLE IF EXISTS `jenis_servis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jenis_servis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `interval_hari` smallint unsigned NOT NULL,
  `biaya_jasa_standar` decimal(12,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_jenis_servis_nama` (`nama`),
  CONSTRAINT `ck_jenis_servis_biaya` CHECK ((`biaya_jasa_standar` >= 0)),
  CONSTRAINT `ck_jenis_servis_interval` CHECK ((`interval_hari` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jenis_servis`
--

LOCK TABLES `jenis_servis` WRITE;
/*!40000 ALTER TABLE `jenis_servis` DISABLE KEYS */;
INSERT INTO `jenis_servis` VALUES (1,'Ganti Oli Mesin',90,50000.00),(2,'Tune Up',180,150000.00),(3,'Servis Rem',120,75000.00),(4,'Spooring & Balancing',180,120000.00),(5,'Ganti Filter Udara',180,30000.00),(6,'Ganti Busi',365,25000.00),(7,'Servis AC',180,100000.00),(8,'Ganti Aki',730,30000.00),(9,'Kuras Radiator',365,75000.00),(10,'Ganti Oli Transmisi',365,60000.00),(11,'Servis CVT',120,50000.00),(12,'Ganti Rantai & Gir',365,40000.00),(13,'Rotasi Ban',120,40000.00),(14,'Ganti Minyak Rem',365,50000.00),(15,'Servis Injeksi',180,80000.00);
/*!40000 ALTER TABLE `jenis_servis` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kendaraan`
--

DROP TABLE IF EXISTS `kendaraan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kendaraan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `plat_nomor` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL,
  `merk` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('motor','mobil') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` smallint unsigned NOT NULL,
  `sopir_id` bigint unsigned DEFAULT NULL,
  `km_terakhir` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kendaraan_plat` (`plat_nomor`),
  KEY `fk_kendaraan_sopir` (`sopir_id`),
  CONSTRAINT `fk_kendaraan_sopir` FOREIGN KEY (`sopir_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `ck_kendaraan_tahun` CHECK ((`tahun` between 1990 and 2100))
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kendaraan`
--

LOCK TABLES `kendaraan` WRITE;
/*!40000 ALTER TABLE `kendaraan` DISABLE KEYS */;
INSERT INTO `kendaraan` VALUES (1,'BE 1234 AB','Toyota','Avanza','mobil',2019,2,47000,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(2,'BE 5678 CD','Honda','Vario 125','motor',2021,3,18900,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(3,'BE 2468 GH','Honda','Beat','motor',2020,2,22100,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(4,'BE 1357 JK','Daihatsu','Xenia','mobil',2018,3,61000,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(5,'BE 8899 KL','Mitsubishi','Xpander','mobil',2022,5,15400,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(6,'BE 4321 MN','Yamaha','NMAX','motor',2022,6,12500,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(7,'B 1987 PQR','Toyota','Innova','mobil',2017,7,98000,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(8,'BE 7766 RS','Suzuki','Ertiga','mobil',2020,8,54000,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(9,'BE 3344 TU','Yamaha','Aerox','motor',2023,9,8000,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(10,'BE 5511 UV','Honda','Brio','mobil',2021,10,30500,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(11,'B 2233 WXY','Honda','PCX 160','motor',2021,11,25000,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(12,'BE 9090 XY','Toyota','Rush','mobil',2019,12,72000,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(13,'BE 6611 ZA','Suzuki','Satria F150','motor',2016,14,41000,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(14,'BE 1122 AC','Daihatsu','Gran Max','mobil',2015,15,150300,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(15,'BE 3030 BD','Kawasaki','KLX 150','motor',2019,NULL,0,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(16,'BE 4747 CE','Toyota','Hilux','mobil',2018,NULL,0,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(17,'B 1001 DFG','Isuzu','Elf','mobil',2016,13,0,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(18,'BE 8080 EF','Honda','Supra X 125','motor',2014,5,0,'2026-12-10 23:09:52','2026-12-10 23:09:52');
/*!40000 ALTER TABLE `kendaraan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `log_audit`
--

DROP TABLE IF EXISTS `log_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `log_audit` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tabel` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `aksi` enum('INSERT','UPDATE','DELETE') COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_data` bigint unsigned NOT NULL,
  `data_lama` json DEFAULT NULL,
  `data_baru` json DEFAULT NULL,
  `waktu` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_log_audit_data` (`tabel`,`id_data`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `log_audit`
--

LOCK TABLES `log_audit` WRITE;
/*!40000 ALTER TABLE `log_audit` DISABLE KEYS */;
INSERT INTO `log_audit` VALUES (1,'servis','INSERT',1,NULL,'{\"tanggal\": \"2026-09-02\", \"km_servis\": 45200, \"no_servis\": \"SRV-202609-0001\", \"bengkel_id\": 1, \"total_biaya\": 585000.00, \"kendaraan_id\": 1}','2026-09-02 10:00:00'),(2,'servis','INSERT',2,NULL,'{\"tanggal\": \"2026-09-17\", \"km_servis\": 18350, \"no_servis\": \"SRV-202609-0002\", \"bengkel_id\": 2, \"total_biaya\": 150000.00, \"kendaraan_id\": 2}','2026-09-17 10:00:00'),(3,'servis','INSERT',3,NULL,'{\"tanggal\": \"2026-11-11\", \"km_servis\": 47000, \"no_servis\": \"SRV-202611-0003\", \"bengkel_id\": 1, \"total_biaya\": 255000.00, \"kendaraan_id\": 1}','2026-11-11 10:00:00'),(4,'servis','INSERT',4,NULL,'{\"tanggal\": \"2026-09-07\", \"km_servis\": 22100, \"no_servis\": \"SRV-202609-0004\", \"bengkel_id\": 5, \"total_biaya\": 80000.00, \"kendaraan_id\": 3}','2026-09-07 10:00:00'),(5,'servis','INSERT',5,NULL,'{\"tanggal\": \"2026-06-18\", \"km_servis\": 61000, \"no_servis\": \"SRV-202606-0005\", \"bengkel_id\": 4, \"total_biaya\": 735000.00, \"kendaraan_id\": 4}','2026-06-18 10:00:00'),(6,'servis','INSERT',6,NULL,'{\"tanggal\": \"2026-11-01\", \"km_servis\": 15400, \"no_servis\": \"SRV-202611-0006\", \"bengkel_id\": 11, \"total_biaya\": 445000.00, \"kendaraan_id\": 5}','2026-11-01 10:00:00'),(7,'servis','INSERT',7,NULL,'{\"tanggal\": \"2026-08-08\", \"km_servis\": 12500, \"no_servis\": \"SRV-202608-0007\", \"bengkel_id\": 8, \"total_biaya\": 200000.00, \"kendaraan_id\": 6}','2026-08-08 10:00:00'),(8,'servis','INSERT',8,NULL,'{\"tanggal\": \"2026-08-18\", \"km_servis\": 98000, \"no_servis\": \"SRV-202608-0008\", \"bengkel_id\": 6, \"total_biaya\": 40000.00, \"kendaraan_id\": 7}','2026-08-18 10:00:00'),(9,'servis','INSERT',9,NULL,'{\"tanggal\": \"2026-05-25\", \"km_servis\": 54000, \"no_servis\": \"SRV-202605-0009\", \"bengkel_id\": 7, \"total_biaya\": 220000.00, \"kendaraan_id\": 8}','2026-05-25 10:00:00'),(10,'servis','INSERT',10,NULL,'{\"tanggal\": \"2026-11-21\", \"km_servis\": 8000, \"no_servis\": \"SRV-202611-0010\", \"bengkel_id\": 8, \"total_biaya\": 80000.00, \"kendaraan_id\": 9}','2026-11-21 10:00:00'),(11,'servis','INSERT',11,NULL,'{\"tanggal\": \"2026-10-12\", \"km_servis\": 30500, \"no_servis\": \"SRV-202610-0011\", \"bengkel_id\": 9, \"total_biaya\": 310000.00, \"kendaraan_id\": 10}','2026-10-12 10:00:00'),(12,'servis','INSERT',12,NULL,'{\"tanggal\": \"2026-12-01\", \"km_servis\": 25000, \"no_servis\": \"SRV-202612-0012\", \"bengkel_id\": 5, \"total_biaya\": 105000.00, \"kendaraan_id\": 11}','2026-12-01 10:00:00'),(16,'servis','UPDATE',3,'{\"catatan\": null, \"km_servis\": 46900}','{\"catatan\": \"Rem berdecit\", \"km_servis\": 47000}','2026-11-12 09:15:00'),(17,'servis','UPDATE',6,'{\"bengkel_id\": 4}','{\"bengkel_id\": 11}','2026-11-02 14:20:00'),(18,'servis','DELETE',17,'{\"catatan\": \"Input ganda, dihapus admin\", \"no_servis\": \"SRV-DUPLIKAT\", \"kendaraan_id\": 5}',NULL,'2026-11-03 08:05:00');
/*!40000 ALTER TABLE `log_audit` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_reset_tokens_table',1),(3,'2019_08_19_000000_create_failed_jobs_table',1),(4,'2019_12_14_000001_create_personal_access_tokens_table',1),(5,'2026_12_11_000001_create_bengkel_table',1),(6,'2026_12_11_000002_create_kendaraan_table',1),(7,'2026_12_11_000003_create_jenis_servis_table',1),(8,'2026_12_11_000004_create_suku_cadang_table',1),(9,'2026_12_11_000005_create_servis_table',1),(10,'2026_12_11_000006_create_detail_servis_table',1),(11,'2026_12_11_000007_create_detail_suku_cadang_table',1),(12,'2026_12_11_000008_create_log_audit_table',1),(13,'2026_12_11_000100_create_database_objects',1);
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
-- Table structure for table `servis`
--

DROP TABLE IF EXISTS `servis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `servis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `no_servis` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kendaraan_id` bigint unsigned NOT NULL,
  `bengkel_id` bigint unsigned NOT NULL,
  `dicatat_oleh` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `km_servis` int unsigned NOT NULL DEFAULT '0',
  `total_biaya` decimal(14,2) NOT NULL DEFAULT '0.00',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_servis_no` (`no_servis`),
  KEY `fk_servis_bengkel` (`bengkel_id`),
  KEY `fk_servis_pencatat` (`dicatat_oleh`),
  KEY `idx_servis_tanggal` (`tanggal`),
  KEY `idx_servis_kendaraan_tanggal` (`kendaraan_id`,`tanggal`),
  CONSTRAINT `fk_servis_bengkel` FOREIGN KEY (`bengkel_id`) REFERENCES `bengkel` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_servis_kendaraan` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_servis_pencatat` FOREIGN KEY (`dicatat_oleh`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `ck_servis_total` CHECK ((`total_biaya` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `servis`
--

LOCK TABLES `servis` WRITE;
/*!40000 ALTER TABLE `servis` DISABLE KEYS */;
INSERT INTO `servis` VALUES (1,'SRV-202609-0001',1,1,1,'2026-09-02',45200,585000.00,'Servis berkala, oli + tune up','2026-12-10 23:09:52','2026-12-10 23:09:52'),(2,'SRV-202609-0002',2,2,3,'2026-09-17',18350,150000.00,'Dicatat sendiri oleh sopir','2026-12-10 23:09:52','2026-12-10 23:09:52'),(3,'SRV-202611-0003',1,1,1,'2026-11-11',47000,255000.00,'Rem berdecit','2026-12-10 23:09:52','2026-12-10 23:09:52'),(4,'SRV-202609-0004',3,5,2,'2026-09-07',22100,80000.00,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(5,'SRV-202606-0005',4,4,1,'2026-06-18',61000,735000.00,'Mesin brebet saat dingin','2026-12-10 23:09:52','2026-12-10 23:09:52'),(6,'SRV-202611-0006',5,11,4,'2026-11-01',15400,445000.00,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(7,'SRV-202608-0007',6,8,1,'2026-08-08',12500,200000.00,'Tarikan berat, ganti v-belt','2026-12-10 23:09:52','2026-12-10 23:09:52'),(8,'SRV-202608-0008',7,6,4,'2026-08-18',98000,40000.00,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(9,'SRV-202605-0009',8,7,1,'2026-05-25',54000,220000.00,'AC kurang dingin','2026-12-10 23:09:52','2026-12-10 23:09:52'),(10,'SRV-202611-0010',9,8,1,'2026-11-21',8000,80000.00,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(11,'SRV-202610-0011',10,9,1,'2026-10-12',30500,310000.00,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(12,'SRV-202612-0012',11,5,1,'2026-12-01',25000,105000.00,'Lampu check engine menyala','2026-12-10 23:09:52','2026-12-10 23:09:52'),(13,'SRV-202512-0013',12,3,4,'2025-12-16',72000,925000.00,'Aki soak + radiator','2026-12-10 23:09:52','2026-12-10 23:09:52'),(14,'SRV-202512-0014',13,10,1,'2025-12-06',41000,360000.00,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(15,'SRV-202612-0015',14,12,1,'2026-12-06',150300,390000.00,'Kendaraan operasional','2026-12-10 23:09:52','2026-12-10 23:09:52'),(16,'SRV-202612-0016',2,2,3,'2026-12-08',18900,105000.00,'Kampas rem depan tipis','2026-12-10 23:09:52','2026-12-10 23:09:52');
/*!40000 ALTER TABLE `servis` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_servis_after_insert` AFTER INSERT ON `servis` FOR EACH ROW BEGIN
    IF @autooto_seed IS NULL THEN
        UPDATE kendaraan
           SET km_terakhir = GREATEST(km_terakhir, NEW.km_servis)
         WHERE id = NEW.kendaraan_id;

        INSERT INTO log_audit (tabel, aksi, id_data, data_lama, data_baru)
        VALUES ('servis', 'INSERT', NEW.id, NULL,
                JSON_OBJECT('no_servis', NEW.no_servis, 'kendaraan_id', NEW.kendaraan_id,
                            'bengkel_id', NEW.bengkel_id, 'dicatat_oleh', NEW.dicatat_oleh,
                            'tanggal', NEW.tanggal, 'km_servis', NEW.km_servis,
                            'total_biaya', NEW.total_biaya, 'catatan', NEW.catatan));
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_servis_after_update` AFTER UPDATE ON `servis` FOR EACH ROW BEGIN
    IF @autooto_seed IS NULL AND NOT (
           OLD.no_servis    <=> NEW.no_servis
       AND OLD.kendaraan_id <=> NEW.kendaraan_id
       AND OLD.bengkel_id   <=> NEW.bengkel_id
       AND OLD.dicatat_oleh <=> NEW.dicatat_oleh
       AND OLD.tanggal      <=> NEW.tanggal
       AND OLD.km_servis    <=> NEW.km_servis
       AND OLD.catatan      <=> NEW.catatan
    ) THEN
        UPDATE kendaraan
           SET km_terakhir = GREATEST(km_terakhir, NEW.km_servis)
         WHERE id = NEW.kendaraan_id;

        INSERT INTO log_audit (tabel, aksi, id_data, data_lama, data_baru)
        VALUES ('servis', 'UPDATE', NEW.id,
                JSON_OBJECT('no_servis', OLD.no_servis, 'kendaraan_id', OLD.kendaraan_id,
                            'bengkel_id', OLD.bengkel_id, 'tanggal', OLD.tanggal,
                            'km_servis', OLD.km_servis, 'total_biaya', OLD.total_biaya,
                            'catatan', OLD.catatan),
                JSON_OBJECT('no_servis', NEW.no_servis, 'kendaraan_id', NEW.kendaraan_id,
                            'bengkel_id', NEW.bengkel_id, 'tanggal', NEW.tanggal,
                            'km_servis', NEW.km_servis, 'total_biaya', NEW.total_biaya,
                            'catatan', NEW.catatan));
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_servis_before_delete` BEFORE DELETE ON `servis` FOR EACH ROW BEGIN
    IF @autooto_seed IS NULL THEN
        UPDATE suku_cadang sc
          JOIN detail_suku_cadang d ON d.suku_cadang_id = sc.id
           SET sc.stok = sc.stok + d.qty
         WHERE d.servis_id = OLD.id;
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_servis_after_delete` AFTER DELETE ON `servis` FOR EACH ROW BEGIN
    IF @autooto_seed IS NULL THEN
        INSERT INTO log_audit (tabel, aksi, id_data, data_lama, data_baru)
        VALUES ('servis', 'DELETE', OLD.id,
                JSON_OBJECT('no_servis', OLD.no_servis, 'kendaraan_id', OLD.kendaraan_id,
                            'bengkel_id', OLD.bengkel_id, 'dicatat_oleh', OLD.dicatat_oleh,
                            'tanggal', OLD.tanggal, 'km_servis', OLD.km_servis,
                            'total_biaya', OLD.total_biaya, 'catatan', OLD.catatan),
                NULL);
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `suku_cadang`
--

DROP TABLE IF EXISTS `suku_cadang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `suku_cadang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `satuan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_suku_cadang_kode` (`kode`),
  CONSTRAINT `ck_suku_cadang_harga` CHECK ((`harga` >= 0)),
  CONSTRAINT `ck_suku_cadang_stok` CHECK ((`stok` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suku_cadang`
--

LOCK TABLES `suku_cadang` WRITE;
/*!40000 ALTER TABLE `suku_cadang` DISABLE KEYS */;
INSERT INTO `suku_cadang` VALUES (1,'OLI-001','Oli Mesin 10W-40','liter',85000.00,40),(2,'OLI-002','Oli Motor 0.8L','botol',55000.00,30),(3,'OLI-003','Oli Gardan Motor','botol',20000.00,25),(4,'OLI-004','Oli Transmisi ATF','liter',95000.00,15),(5,'FLT-001','Filter Oli Mobil','pcs',45000.00,20),(6,'FLT-002','Filter Udara Mobil','pcs',90000.00,12),(7,'FLT-003','Filter Udara Motor','pcs',55000.00,10),(8,'BSI-001','Busi Iridium Mobil','pcs',110000.00,16),(9,'BSI-002','Busi Motor','pcs',25000.00,30),(10,'KMP-001','Kampas Rem Motor','set',65000.00,14),(11,'KMP-002','Kampas Rem Mobil','set',180000.00,8),(12,'AKI-001','Aki Mobil NS40','pcs',750000.00,4),(13,'AKI-002','Aki Motor GTZ5S','pcs',250000.00,5),(14,'RTN-001','Rantai + Gir Set','set',320000.00,3),(15,'MRM-001','Minyak Rem DOT 4','botol',45000.00,10),(16,'CLN-001','Coolant Radiator','liter',35000.00,2),(17,'VBT-001','V-Belt CVT','pcs',140000.00,0),(18,'FRE-001','Freon AC R134a','kaleng',120000.00,6);
/*!40000 ALTER TABLE `suku_cadang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','sopir') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sopir',
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin AutoOto','admin@autooto.test','2026-12-10 23:09:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin','081170000000',1,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(2,'Budi Santoso','budi@autooto.test','2026-12-10 23:09:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','sopir','081270001111',1,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(3,'Sari Wulandari','sari@autooto.test','2026-12-10 23:09:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','sopir','081370002222',1,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(4,'Dewi Lestari','dewi@autooto.test','2026-12-10 23:09:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin','081170003333',1,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(5,'Andi Pratama','andi@autooto.test','2026-12-10 23:09:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','sopir','082179004444',1,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(6,'Rizky Ramadhan','rizky@autooto.test','2026-12-10 23:09:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','sopir','082279005555',1,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(7,'Fajar Nugroho','fajar@autooto.test','2026-12-10 23:09:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','sopir','085279006666',1,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(8,'Siti Aminah','siti@autooto.test','2026-12-10 23:09:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','sopir','085379007777',1,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(9,'Agus Setiawan','agus@autooto.test','2026-12-10 23:09:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','sopir','081379008888',1,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(10,'Hendra Gunawan','hendra@autooto.test','2026-12-10 23:09:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','sopir','081279009999',1,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(11,'Yusuf Hidayat','yusuf@autooto.test','2026-12-10 23:09:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','sopir','081379101010',1,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(12,'Putri Maharani','putri@autooto.test','2026-12-10 23:09:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','sopir','082179111111',1,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(13,'Joko Susilo','joko@autooto.test','2026-12-10 23:09:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','sopir','085279121212',0,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(14,'Nanda Saputra','nanda@autooto.test','2026-12-10 23:09:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','sopir','085379131313',1,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52'),(15,'Wahyu Kurniawan','wahyu@autooto.test','2026-12-10 23:09:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','sopir','081279141414',1,NULL,'2026-12-10 23:09:52','2026-12-10 23:09:52');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `v_riwayat_servis`
--

DROP TABLE IF EXISTS `v_riwayat_servis`;
/*!50001 DROP VIEW IF EXISTS `v_riwayat_servis`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `v_riwayat_servis` AS SELECT 
 1 AS `servis_id`,
 1 AS `no_servis`,
 1 AS `tanggal`,
 1 AS `km_servis`,
 1 AS `total_biaya`,
 1 AS `catatan`,
 1 AS `kendaraan_id`,
 1 AS `plat_nomor`,
 1 AS `merk`,
 1 AS `model`,
 1 AS `jenis_kendaraan`,
 1 AS `sopir_id`,
 1 AS `nama_sopir`,
 1 AS `bengkel_id`,
 1 AS `nama_bengkel`,
 1 AS `kota_bengkel`,
 1 AS `dicatat_oleh`,
 1 AS `nama_pencatat`,
 1 AS `jumlah_jasa`,
 1 AS `daftar_jasa`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `v_status_pengingat`
--

DROP TABLE IF EXISTS `v_status_pengingat`;
/*!50001 DROP VIEW IF EXISTS `v_status_pengingat`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `v_status_pengingat` AS SELECT 
 1 AS `kendaraan_id`,
 1 AS `plat_nomor`,
 1 AS `merk`,
 1 AS `model`,
 1 AS `jenis_kendaraan`,
 1 AS `sopir_id`,
 1 AS `nama_sopir`,
 1 AS `jenis_servis_id`,
 1 AS `nama_jenis_servis`,
 1 AS `interval_hari`,
 1 AS `servis_terakhir_id`,
 1 AS `tanggal_terakhir`,
 1 AS `km_terakhir_servis`,
 1 AS `tanggal_berikutnya`,
 1 AS `sisa_hari`,
 1 AS `status`*/;
SET character_set_client = @saved_cs_client;

--
-- Dumping events for database 'autooto'
--

--
-- Dumping routines for database 'autooto'
--
/*!50003 DROP FUNCTION IF EXISTS `fn_no_servis_berikutnya` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` FUNCTION `fn_no_servis_berikutnya`(p_tanggal DATE) RETURNS varchar(20) CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci
    READS SQL DATA
BEGIN
    DECLARE v_prefix VARCHAR(12);
    DECLARE v_urut   INT;

    SET v_prefix = CONCAT('SRV-', DATE_FORMAT(p_tanggal, '%Y%m'), '-');

    SELECT COALESCE(MAX(CAST(SUBSTRING_INDEX(no_servis, '-', -1) AS UNSIGNED)), 0) + 1
      INTO v_urut
      FROM servis
     WHERE no_servis LIKE CONCAT(v_prefix, '%');

    RETURN CONCAT(v_prefix, LPAD(v_urut, 4, '0'));
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP FUNCTION IF EXISTS `fn_status_servis` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` FUNCTION `fn_status_servis`(p_tgl_berikutnya DATE) RETURNS varchar(10) CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci
    NO SQL
    COMMENT 'Status pengingat: Terlambat (<0 hari), Segera (0-7 hari), Aman (>7 hari)'
BEGIN
    DECLARE v_sisa INT;
    SET v_sisa = DATEDIFF(p_tgl_berikutnya, CURDATE());

    IF v_sisa < 0 THEN
        RETURN 'Terlambat';
    ELSEIF v_sisa <= 7 THEN
        RETURN 'Segera';
    END IF;
    RETURN 'Aman';
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_catat_servis` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_catat_servis`(
    IN  p_kendaraan_id    BIGINT UNSIGNED,
    IN  p_bengkel_id      BIGINT UNSIGNED,
    IN  p_user_id         BIGINT UNSIGNED,
    IN  p_tanggal         DATE,
    IN  p_km              INT UNSIGNED,
    IN  p_jenis_servis_id BIGINT UNSIGNED,
    IN  p_biaya_jasa      DECIMAL(12,2),
    IN  p_suku_cadang_id  BIGINT UNSIGNED,   -- boleh NULL
    IN  p_qty             INT,
    OUT p_servis_id       BIGINT UNSIGNED
)
BEGIN
    DECLARE v_harga DECIMAL(12,2);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;        -- batalkan header + detail yang sempat tersimpan
        SET p_servis_id = NULL;
        RESIGNAL;        -- teruskan pesan error asli (mis. stok tidak cukup)
    END;

    START TRANSACTION;

    INSERT INTO servis (no_servis, kendaraan_id, bengkel_id, dicatat_oleh, tanggal, km_servis, created_at, updated_at)
    VALUES (fn_no_servis_berikutnya(p_tanggal), p_kendaraan_id, p_bengkel_id, p_user_id, p_tanggal, p_km, NOW(), NOW());
    SET p_servis_id = LAST_INSERT_ID();

    INSERT INTO detail_servis (servis_id, jenis_servis_id, biaya_jasa)
    VALUES (p_servis_id, p_jenis_servis_id, p_biaya_jasa);

    IF p_suku_cadang_id IS NOT NULL THEN





        SELECT harga INTO v_harga FROM suku_cadang WHERE id = p_suku_cadang_id;

        INSERT INTO detail_suku_cadang (servis_id, suku_cadang_id, qty, harga_satuan)
        VALUES (p_servis_id, p_suku_cadang_id, p_qty, COALESCE(v_harga, 0));
    END IF;

    COMMIT;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_hitung_total_servis` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_hitung_total_servis`(IN p_servis_id BIGINT UNSIGNED)
BEGIN
    UPDATE servis s
       SET s.total_biaya =
             (SELECT COALESCE(SUM(ds.biaya_jasa), 0)
                FROM detail_servis ds WHERE ds.servis_id = p_servis_id)
           + (SELECT COALESCE(SUM(dsc.subtotal), 0)
                FROM detail_suku_cadang dsc WHERE dsc.servis_id = p_servis_id)
     WHERE s.id = p_servis_id;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_laporan_biaya` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_laporan_biaya`(IN p_tahun SMALLINT, IN p_bulan TINYINT)
BEGIN

    IF p_bulan IS NOT NULL AND (p_bulan < 1 OR p_bulan > 12) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Bulan harus antara 1 dan 12';
    END IF;

    SELECT  b.id                      AS bengkel_id,
            b.nama                    AS nama_bengkel,
            COUNT(s.id)               AS jumlah_servis,
            SUM(s.total_biaya)        AS total_biaya,
            ROUND(AVG(s.total_biaya), 2) AS rata_rata_biaya,
            MIN(s.total_biaya)        AS biaya_terendah,
            MAX(s.total_biaya)        AS biaya_tertinggi
      FROM servis s
      JOIN bengkel b ON b.id = s.bengkel_id
     WHERE YEAR(s.tanggal) = p_tahun
       AND (p_bulan IS NULL OR MONTH(s.tanggal) = p_bulan)
     GROUP BY b.id, b.nama
    HAVING SUM(s.total_biaya) > 0          -- hanya bengkel yang ada transaksinya bernilai
     ORDER BY total_biaya DESC;

    SELECT  k.jenis                   AS jenis_kendaraan,
            COUNT(s.id)               AS jumlah_servis,
            COUNT(DISTINCT k.id)      AS jumlah_kendaraan,
            SUM(s.total_biaya)        AS total_biaya,
            ROUND(AVG(s.total_biaya), 2) AS rata_rata_biaya
      FROM servis s
      JOIN kendaraan k ON k.id = s.kendaraan_id
     WHERE YEAR(s.tanggal) = p_tahun
       AND (p_bulan IS NULL OR MONTH(s.tanggal) = p_bulan)
     GROUP BY k.jenis
    HAVING COUNT(s.id) >= 1
     ORDER BY total_biaya DESC;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Current Database: `autooto`
--

USE `autooto`;

--
-- Final view structure for view `v_riwayat_servis`
--

/*!50001 DROP VIEW IF EXISTS `v_riwayat_servis`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `v_riwayat_servis` AS select `s`.`id` AS `servis_id`,`s`.`no_servis` AS `no_servis`,`s`.`tanggal` AS `tanggal`,`s`.`km_servis` AS `km_servis`,`s`.`total_biaya` AS `total_biaya`,`s`.`catatan` AS `catatan`,`k`.`id` AS `kendaraan_id`,`k`.`plat_nomor` AS `plat_nomor`,`k`.`merk` AS `merk`,`k`.`model` AS `model`,`k`.`jenis` AS `jenis_kendaraan`,`k`.`sopir_id` AS `sopir_id`,`sopir`.`name` AS `nama_sopir`,`b`.`id` AS `bengkel_id`,`b`.`nama` AS `nama_bengkel`,`b`.`kota` AS `kota_bengkel`,`s`.`dicatat_oleh` AS `dicatat_oleh`,`pencatat`.`name` AS `nama_pencatat`,count(`ds`.`jenis_servis_id`) AS `jumlah_jasa`,group_concat(`js`.`nama` order by `js`.`nama` ASC separator ', ') AS `daftar_jasa` from ((((((`servis` `s` join `kendaraan` `k` on((`k`.`id` = `s`.`kendaraan_id`))) join `bengkel` `b` on((`b`.`id` = `s`.`bengkel_id`))) join `users` `pencatat` on((`pencatat`.`id` = `s`.`dicatat_oleh`))) left join `users` `sopir` on((`sopir`.`id` = `k`.`sopir_id`))) left join `detail_servis` `ds` on((`ds`.`servis_id` = `s`.`id`))) left join `jenis_servis` `js` on((`js`.`id` = `ds`.`jenis_servis_id`))) group by `s`.`id` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `v_status_pengingat`
--

/*!50001 DROP VIEW IF EXISTS `v_status_pengingat`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `v_status_pengingat` AS select `t`.`kendaraan_id` AS `kendaraan_id`,`k`.`plat_nomor` AS `plat_nomor`,`k`.`merk` AS `merk`,`k`.`model` AS `model`,`k`.`jenis` AS `jenis_kendaraan`,`k`.`sopir_id` AS `sopir_id`,`u`.`name` AS `nama_sopir`,`t`.`jenis_servis_id` AS `jenis_servis_id`,`js`.`nama` AS `nama_jenis_servis`,`js`.`interval_hari` AS `interval_hari`,`t`.`servis_id` AS `servis_terakhir_id`,`t`.`tanggal` AS `tanggal_terakhir`,`t`.`km_servis` AS `km_terakhir_servis`,(`t`.`tanggal` + interval `js`.`interval_hari` day) AS `tanggal_berikutnya`,(to_days((`t`.`tanggal` + interval `js`.`interval_hari` day)) - to_days(curdate())) AS `sisa_hari`,(case when ((to_days((`t`.`tanggal` + interval `js`.`interval_hari` day)) - to_days(curdate())) < 0) then 'Terlambat' when ((to_days((`t`.`tanggal` + interval `js`.`interval_hari` day)) - to_days(curdate())) <= 7) then 'Segera' else 'Aman' end) AS `status` from ((((select `s`.`id` AS `servis_id`,`s`.`kendaraan_id` AS `kendaraan_id`,`s`.`tanggal` AS `tanggal`,`s`.`km_servis` AS `km_servis`,`ds`.`jenis_servis_id` AS `jenis_servis_id`,row_number() OVER (PARTITION BY `s`.`kendaraan_id`,`ds`.`jenis_servis_id` ORDER BY `s`.`tanggal` desc,`s`.`id` desc )  AS `rn` from (`servis` `s` join `detail_servis` `ds` on((`ds`.`servis_id` = `s`.`id`)))) `t` join `kendaraan` `k` on((`k`.`id` = `t`.`kendaraan_id`))) join `jenis_servis` `js` on((`js`.`id` = `t`.`jenis_servis_id`))) left join `users` `u` on((`u`.`id` = `k`.`sopir_id`))) where (`t`.`rn` = 1) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-11  6:09:52
