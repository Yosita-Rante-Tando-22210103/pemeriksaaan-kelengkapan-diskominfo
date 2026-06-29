-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: db_perizinan_kominfo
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
-- Table structure for table `audit_log`
--

DROP TABLE IF EXISTS `audit_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `actor` int DEFAULT NULL,
  `aksi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `detail` text COLLATE utf8mb4_unicode_ci,
  `ip` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `timestamp` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_timestamp` (`timestamp`),
  KEY `idx_actor` (`actor`),
  CONSTRAINT `audit_log_ibfk_1` FOREIGN KEY (`actor`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_log`
--

/*!40000 ALTER TABLE `audit_log` DISABLE KEYS */;
INSERT INTO `audit_log` VALUES (1,1,'logout','users','User logged out','::1','2025-10-23 17:06:41'),(2,1,'login','users','User logged in','::1','2025-10-23 17:06:52'),(3,1,'logout','users','User logged out','::1','2025-10-23 17:23:33'),(4,3,'login','users','User logged in','::1','2025-10-23 17:23:52'),(5,3,'create','permohonan','Created permohonan ID: 1','::1','2025-10-23 17:25:48'),(6,3,'logout','users','User logged out','::1','2025-10-23 17:27:21'),(7,2,'login','users','User logged in','::1','2025-10-23 17:27:52'),(8,2,'topsis_run','topsis_run','Run ID: 1','::1','2025-10-23 17:28:42'),(9,2,'update_status','permohonan','ID: 1, Status: verifikasi','::1','2025-10-23 17:29:07'),(10,2,'logout','users','User logged out','::1','2025-10-23 17:29:18'),(11,1,'logout','users','User logged out','::1','2025-10-31 17:44:00'),(12,1,'login','users','User logged in','::1','2025-10-31 17:44:32'),(13,1,'logout','users','User logged out','::1','2025-10-31 17:45:14'),(14,2,'login','users','User logged in','::1','2025-10-31 17:45:46'),(15,2,'logout','users','User logged out','::1','2025-10-31 17:45:57'),(16,1,'login','users','User logged in','::1','2025-11-02 02:09:24'),(17,1,'logout','users','User logged out','::1','2025-11-02 02:09:58'),(18,1,'login','users','User logged in','::1','2025-11-02 02:13:29'),(19,1,'logout','users','User logged out','::1','2025-11-02 02:13:34'),(20,1,'login','users','User logged in','::1','2025-11-02 02:15:45'),(21,1,'topsis_run','topsis_run','Run ID: 2','::1','2025-11-02 02:20:09'),(22,1,'login','users','User logged in','127.0.0.1','2026-03-07 08:39:32'),(23,1,'login','users','User logged in','127.0.0.1','2026-03-07 22:20:15'),(24,1,'topsis_run','topsis_run','Run ID: 3','127.0.0.1','2026-03-07 22:48:06'),(25,1,'login','users','User logged in','127.0.0.1','2026-03-17 14:13:42'),(26,1,'login','users','User logged in','127.0.0.1','2026-04-24 12:13:17');
/*!40000 ALTER TABLE `audit_log` ENABLE KEYS */;

--
-- Table structure for table `kamus_sinonim_persyaratan`
--

DROP TABLE IF EXISTS `kamus_sinonim_persyaratan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kamus_sinonim_persyaratan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `izin_id` int DEFAULT NULL,
  `keyword_resmi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `variasi` text COLLATE utf8mb4_unicode_ci,
  `threshold` int DEFAULT '80',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `izin_id` (`izin_id`),
  CONSTRAINT `kamus_sinonim_persyaratan_ibfk_1` FOREIGN KEY (`izin_id`) REFERENCES `master_izin` (`id`) ON DELETE CASCADE,
  CONSTRAINT `kamus_sinonim_persyaratan_chk_1` CHECK ((`threshold` between 0 and 100))
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kamus_sinonim_persyaratan`
--

/*!40000 ALTER TABLE `kamus_sinonim_persyaratan` DISABLE KEYS */;
INSERT INTO `kamus_sinonim_persyaratan` VALUES (1,NULL,'KTP','KTP,Kartu Tanda Penduduk,Identitas,ID Card,e-KTP',75,'2025-10-23 09:19:40','2025-10-23 09:19:40'),(2,NULL,'NPWP','NPWP,Nomor Pokok Wajib Pajak,Tax ID,Pajak',75,'2025-10-23 09:19:40','2025-10-23 09:19:40'),(3,NULL,'Akta','Akta,Akta Pendirian,Akta Notaris,Deed',70,'2025-10-23 09:19:40','2025-10-23 09:19:40'),(4,NULL,'NPWP Perusahaan','NPWP,NPWP Perusahaan,NPWP PT,Tax Company',75,'2025-10-23 09:19:40','2025-10-23 09:19:40'),(5,1,'Proposal Teknis','Proposal,Proposal Teknis,Technical Proposal,Rencana Teknis',70,'2025-10-23 09:19:40','2025-10-23 09:19:40');
/*!40000 ALTER TABLE `kamus_sinonim_persyaratan` ENABLE KEYS */;

--
-- Table structure for table `master_izin`
--

DROP TABLE IF EXISTS `master_izin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_izin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_izin` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_izin` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `urgensi` tinyint DEFAULT '3',
  `status_aktif` tinyint DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_izin` (`kode_izin`),
  CONSTRAINT `master_izin_chk_1` CHECK ((`urgensi` between 1 and 5))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_izin`
--

/*!40000 ALTER TABLE `master_izin` DISABLE KEYS */;
INSERT INTO `master_izin` VALUES (1,'IZN-01','Izin Penyelenggaraan Penyiaran Radio','Izin untuk penyelenggaraan stasiun radio',4,1,'2025-10-23 09:19:38','2025-10-23 09:19:38'),(2,'IZN-02','Izin Usaha Jasa Telekomunikasi','Izin usaha di bidang telekomunikasi',5,1,'2025-10-23 09:19:38','2025-10-23 09:19:38'),(3,'IZN-03','Izin Penyelenggaraan Sistem Elektronik','Izin untuk sistem elektronik berbasis web/aplikasi',3,1,'2025-10-23 09:19:38','2025-10-23 09:19:38'),(4,'IZN-04','Izin Penyedia Jasa Internet (ISP)','Izin untuk penyedia layanan internet',4,1,'2025-10-23 09:19:38','2025-10-23 09:19:38');
/*!40000 ALTER TABLE `master_izin` ENABLE KEYS */;

--
-- Table structure for table `master_kriteria_topsis`
--

DROP TABLE IF EXISTS `master_kriteria_topsis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_kriteria_topsis` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_kriteria` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` enum('benefit','cost') COLLATE utf8mb4_unicode_ci NOT NULL,
  `bobot` decimal(5,3) NOT NULL DEFAULT '0.200',
  `rumus_sumber_data` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_kriteria` (`kode_kriteria`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_kriteria_topsis`
--

/*!40000 ALTER TABLE `master_kriteria_topsis` DISABLE KEYS */;
INSERT INTO `master_kriteria_topsis` VALUES (1,'K1','Kelengkapan Dokumen','benefit',0.350,'(jumlah persyaratan terpenuhi / total persyaratan wajib) × 100','2025-10-23 09:19:36','2025-10-23 09:19:36'),(2,'K2','Rasio Kecocokan Fuzzy Matching','benefit',0.250,'(jumlah file cocok fuzzy matching / total file diverifikasi) × 100','2025-10-23 09:19:36','2026-03-07 14:34:57'),(3,'K3','Jumlah Temuan','cost',0.150,'jumlah catatan salah format/kurang dokumen','2025-10-23 09:19:36','2025-10-23 09:19:36'),(4,'K4','Tingkat Urgensi','benefit',0.150,'nilai pada master_izin.urgensi (1-5)','2025-10-23 09:19:36','2025-10-23 09:19:36'),(5,'K5','Usia Berkas','cost',0.100,'hari sejak tanggal_unggah','2025-10-23 09:19:36','2025-10-23 09:19:36');
/*!40000 ALTER TABLE `master_kriteria_topsis` ENABLE KEYS */;

--
-- Table structure for table `master_persyaratan`
--

DROP TABLE IF EXISTS `master_persyaratan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_persyaratan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `izin_id` int NOT NULL,
  `nama_persyaratan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `wajib` tinyint DEFAULT '1',
  `contoh_nama_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ekstensi_diizinkan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'pdf,jpg,jpeg,png',
  `bobot_default` decimal(5,2) DEFAULT '1.00',
  `prioritas_tampil` int DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `izin_id` (`izin_id`),
  CONSTRAINT `master_persyaratan_ibfk_1` FOREIGN KEY (`izin_id`) REFERENCES `master_izin` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_persyaratan`
--

/*!40000 ALTER TABLE `master_persyaratan` DISABLE KEYS */;
INSERT INTO `master_persyaratan` VALUES (1,1,'KTP Pemohon',1,'1234567890123456_KTP.pdf','pdf,jpg,jpeg,png',1.00,1,'2025-10-23 09:19:40','2025-10-23 09:19:40'),(2,1,'NPWP Perusahaan',1,'123456789012345_NPWP.pdf','pdf,jpg,jpeg,png',1.00,2,'2025-10-23 09:19:40','2025-10-23 09:19:40'),(3,1,'Akta Pendirian Perusahaan',1,'Akta_Pendirian_PT_Radio.pdf','pdf',1.00,3,'2025-10-23 09:19:40','2025-10-23 09:19:40'),(4,1,'Surat Izin Lokasi',1,'Lokasi_Stasiun_Radio.pdf','pdf',1.00,4,'2025-10-23 09:19:40','2025-10-23 09:19:40'),(5,1,'Proposal Teknis Penyiaran',1,'Proposal_Radio_FM.pdf','pdf,doc,docx',1.00,5,'2025-10-23 09:19:40','2025-10-23 09:19:40'),(6,2,'KTP Direktur',1,'1234567890123456_KTP_Direktur.pdf','pdf,jpg,jpeg,png',1.00,1,'2025-10-23 09:19:40','2025-10-23 09:19:40'),(7,2,'NPWP Perusahaan',1,'123456789012345_NPWP.pdf','pdf,jpg,jpeg,png',1.00,2,'2025-10-23 09:19:40','2025-10-23 09:19:40'),(8,2,'NIB (Nomor Induk Berusaha)',1,'NIB_Telekomunikasi.pdf','pdf',1.00,3,'2025-10-23 09:19:40','2025-10-23 09:19:40'),(9,2,'Surat Domisili Usaha',1,'Domisili_Usaha.pdf','pdf',1.00,4,'2025-10-23 09:19:40','2025-10-23 09:19:40');
/*!40000 ALTER TABLE `master_persyaratan` ENABLE KEYS */;

--
-- Table structure for table `pemohon`
--

DROP TABLE IF EXISTS `pemohon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pemohon` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nik_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik_partial` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telp` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_nik_hash` (`nik_hash`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pemohon`
--

/*!40000 ALTER TABLE `pemohon` DISABLE KEYS */;
INSERT INTO `pemohon` VALUES (1,'2ef49739ca90a5d43977aaed126641af6c4cac3751aec17e7659435e74920469','123456****012131','admin','admin@admin.com','0821928292829','Jln. Admin No 9','2025-10-23 09:25:47','2025-10-23 09:25:47');
/*!40000 ALTER TABLE `pemohon` ENABLE KEYS */;

--
-- Table structure for table `permohonan`
--

DROP TABLE IF EXISTS `permohonan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permohonan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pemohon_id` int DEFAULT NULL,
  `pemohon_nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pemohon_nik_encrypted` text COLLATE utf8mb4_unicode_ci,
  `izin_id` int NOT NULL,
  `tanggal_unggah` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` enum('baru','verifikasi','revisi','selesai') COLLATE utf8mb4_unicode_ci DEFAULT 'baru',
  `sla_target` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `pemohon_id` (`pemohon_id`),
  KEY `izin_id` (`izin_id`),
  KEY `idx_status` (`status`),
  KEY `idx_tanggal` (`tanggal_unggah`),
  CONSTRAINT `permohonan_ibfk_1` FOREIGN KEY (`pemohon_id`) REFERENCES `pemohon` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_ibfk_2` FOREIGN KEY (`izin_id`) REFERENCES `master_izin` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permohonan`
--

/*!40000 ALTER TABLE `permohonan` DISABLE KEYS */;
INSERT INTO `permohonan` VALUES (1,1,'admin','VTlvSW1RVjUySStvd0FEeFUyWWlCTGRrdEZLWUNEa2dVOTNONTN6c1kyWT0=',2,'2025-10-23 17:25:48','verifikasi',NULL,'2025-10-23 09:25:48','2025-10-23 09:29:07');
/*!40000 ALTER TABLE `permohonan` ENABLE KEYS */;

--
-- Table structure for table `permohonan_file`
--

DROP TABLE IF EXISTS `permohonan_file`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permohonan_file` (
  `id` int NOT NULL AUTO_INCREMENT,
  `permohonan_id` int NOT NULL,
  `persyaratan_id` int DEFAULT NULL,
  `nama_file_asli` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `path_file` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ekstensi` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ukuran_byte` bigint DEFAULT NULL,
  `hash_sha256` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hasil_verifikasi` enum('pass','fail','pending') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `alasan_verifikasi` text COLLATE utf8mb4_unicode_ci,
  `mapped_to` int DEFAULT NULL,
  `similarity` decimal(5,2) DEFAULT '0.00',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `permohonan_id` (`permohonan_id`),
  KEY `persyaratan_id` (`persyaratan_id`),
  KEY `mapped_to` (`mapped_to`),
  CONSTRAINT `permohonan_file_ibfk_1` FOREIGN KEY (`permohonan_id`) REFERENCES `permohonan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permohonan_file_ibfk_2` FOREIGN KEY (`persyaratan_id`) REFERENCES `master_persyaratan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_file_ibfk_3` FOREIGN KEY (`mapped_to`) REFERENCES `master_persyaratan` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permohonan_file`
--

/*!40000 ALTER TABLE `permohonan_file` DISABLE KEYS */;
INSERT INTO `permohonan_file` VALUES (1,1,NULL,'screenshot_error_2025-10-22.png','C:\\xampp\\htdocs\\project2\\config/../uploads/1/68f9f49c1f0aa_1761211548.png','image/png','png',68,'d014edc031656dd8a5cb7740ed900d658ba3108ff6fcb977fc3ff4f758c10f0b','fail','Tidak dapat dicocokkan dengan persyaratan manapun',NULL,0.00,'2025-10-23 09:25:48','2025-10-23 09:25:48');
/*!40000 ALTER TABLE `permohonan_file` ENABLE KEYS */;

--
-- Table structure for table `referensi_penamaan_berkas`
--

DROP TABLE IF EXISTS `referensi_penamaan_berkas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `referensi_penamaan_berkas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `template` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `referensi_penamaan_berkas`
--

/*!40000 ALTER TABLE `referensi_penamaan_berkas` DISABLE KEYS */;
INSERT INTO `referensi_penamaan_berkas` VALUES (1,'NIK_Nama_JenisDokumen.pdf','Format standar: NIK (16 digit) + underscore + Nama + underscore + Jenis Dokumen','2025-10-23 09:19:41','2025-10-23 09:19:41'),(2,'NPWP_NamaPerusahaan.pdf','Format NPWP: 15 digit + underscore + Nama Perusahaan','2025-10-23 09:19:41','2025-10-23 09:19:41'),(3,'Akta_NamaPerusahaan.pdf','Format Akta: Awalan Akta + underscore + Nama Perusahaan','2025-10-23 09:19:41','2025-10-23 09:19:41');
/*!40000 ALTER TABLE `referensi_penamaan_berkas` ENABLE KEYS */;

--
-- Table structure for table `topsis_detail`
--

DROP TABLE IF EXISTS `topsis_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `topsis_detail` (
  `id` int NOT NULL AUTO_INCREMENT,
  `run_id` int NOT NULL,
  `permohonan_id` int NOT NULL,
  `k1_kelengkapan` decimal(5,2) DEFAULT '0.00',
  `k2_rasio_fuzzy` decimal(5,2) DEFAULT '0.00',
  `k3_temuan` int DEFAULT '0',
  `k4_urgensi` tinyint DEFAULT '3',
  `k5_usia_hari` int DEFAULT '0',
  `skor` decimal(10,6) DEFAULT '0.000000',
  `ranking` int DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `run_id` (`run_id`),
  KEY `permohonan_id` (`permohonan_id`),
  CONSTRAINT `topsis_detail_ibfk_1` FOREIGN KEY (`run_id`) REFERENCES `topsis_run` (`id`) ON DELETE CASCADE,
  CONSTRAINT `topsis_detail_ibfk_2` FOREIGN KEY (`permohonan_id`) REFERENCES `permohonan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `topsis_detail`
--

/*!40000 ALTER TABLE `topsis_detail` DISABLE KEYS */;
INSERT INTO `topsis_detail` VALUES (1,1,1,0.00,0.00,1,5,0,0.000000,1,'2025-10-23 09:28:42'),(2,2,1,0.00,0.00,1,5,0,0.000000,1,'2025-11-01 18:20:09'),(3,3,1,0.00,0.00,1,5,0,0.000000,1,'2026-03-07 14:48:06');
/*!40000 ALTER TABLE `topsis_detail` ENABLE KEYS */;

--
-- Table structure for table `topsis_run`
--

DROP TABLE IF EXISTS `topsis_run`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `topsis_run` (
  `id` int NOT NULL AUTO_INCREMENT,
  `waktu` datetime DEFAULT CURRENT_TIMESTAMP,
  `w1` decimal(5,3) DEFAULT '0.350',
  `w2` decimal(5,3) DEFAULT '0.250',
  `w3` decimal(5,3) DEFAULT '0.150',
  `w4` decimal(5,3) DEFAULT '0.150',
  `w5` decimal(5,3) DEFAULT '0.100',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `topsis_run`
--

/*!40000 ALTER TABLE `topsis_run` DISABLE KEYS */;
INSERT INTO `topsis_run` VALUES (1,'2025-10-23 17:28:41',0.350,0.250,0.150,0.150,0.100,'Run otomatis untuk 1 permohonan','2025-10-23 09:28:41'),(2,'2025-11-02 02:20:09',0.350,0.250,0.150,0.150,0.100,'Run otomatis untuk 1 permohonan','2025-11-01 18:20:09'),(3,'2026-03-07 22:48:06',0.350,0.250,0.150,0.150,0.100,'Run otomatis untuk 1 permohonan','2026-03-07 14:48:06');
/*!40000 ALTER TABLE `topsis_run` ENABLE KEYS */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','verifikator','frontdesk') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'frontdesk',
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_login` datetime DEFAULT NULL,
  `status_aktif` tinyint DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator','admin@kominfo-tomohon.go.id','admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','2026-04-24 12:13:17',1,'2025-10-23 09:01:49','2026-04-24 04:13:17'),(2,'Verifikator 1','verifikator@kominfo-tomohon.go.id','verifikator','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','2025-10-31 17:45:46',1,'2025-10-23 09:01:49','2025-10-31 09:45:46'),(3,'Front Desk','frontdesk@kominfo-tomohon.go.id','frontdesk','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','2025-10-23 17:23:51',1,'2025-10-23 09:01:49','2025-10-23 09:23:51');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;

--
-- Table structure for table `verifikasi`
--

DROP TABLE IF EXISTS `verifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `verifikasi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `permohonan_id` int NOT NULL,
  `verifikator` int DEFAULT NULL,
  `waktu` datetime DEFAULT CURRENT_TIMESTAMP,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `kelengkapan_persen` decimal(5,2) DEFAULT '0.00',
  `rasio_fuzzy_match` decimal(5,2) DEFAULT '0.00',
  `temuan_count` int DEFAULT '0',
  `usia_berkas_hari` int DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `permohonan_id` (`permohonan_id`),
  KEY `verifikator` (`verifikator`),
  CONSTRAINT `verifikasi_ibfk_1` FOREIGN KEY (`permohonan_id`) REFERENCES `permohonan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `verifikasi_ibfk_2` FOREIGN KEY (`verifikator`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `verifikasi`
--

/*!40000 ALTER TABLE `verifikasi` DISABLE KEYS */;
INSERT INTO `verifikasi` VALUES (1,1,NULL,'2025-10-23 17:28:42',NULL,0.00,0.00,1,0,'2025-10-23 09:28:42','2025-10-23 09:28:42');
/*!40000 ALTER TABLE `verifikasi` ENABLE KEYS */;

--
-- Dumping routines for database 'db_perizinan_kominfo'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-04-25 12:46:12
