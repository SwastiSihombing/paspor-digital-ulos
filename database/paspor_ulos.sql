-- =============================================================================
-- Paspor Digital Ulos - struktur dan data contoh database
-- =============================================================================
-- Dibuat dari: php artisan migrate:fresh --seed (MySQL 8.0, utf8mb4_unicode_ci)
-- Untuk hosting yang tidak bisa menjalankan php artisan, dan sebagai lampiran
-- database untuk ketentuan lomba.
--
-- Cara impor:
--   1. Buat database kosong (utf8mb4) di panel hosting.
--   2. Impor berkas ini lewat phpMyAdmin, atau:
--        mysql -u PENGGUNA -p NAMA_DATABASE < database/paspor_ulos.sql
--   3. Isi DB_* di .env sesuai database tersebut.
--
-- Isi data (semuanya data contoh/fiktif):
--   - Akun demo: admin@pasporulos.test (admin) dan verifikator@pasporulos.test
--     (verifikator), keduanya berkata sandi "password". GANTI lewat menu
--     "Ubah password" segera setelah situs online.
--   - Penenun, booking, dan nomor WhatsApp (62000000xxxx) adalah fiktif.
--   - Tabel sessions, cache, jobs, dan log_scan sengaja kosong.
--   - Baris foto_proses menunjuk berkas di storage/app/public/foto-proses yang
--     TIDAK ikut dalam berkas SQL ini. Bila berkasnya tidak ada, halaman
--     menampilkan gambar corak pengganti. Jalankan
--       php artisan db:seed --class=PulihkanFotoContohSeeder --force
--     bila hosting mendukung artisan, untuk memulihkan foto contoh.
-- =============================================================================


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
DROP TABLE IF EXISTS `booking_kunjungan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `booking_kunjungan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `penenun_id` bigint unsigned NOT NULL,
  `nama_pengunjung` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_whatsapp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_kunjungan` date NOT NULL,
  `jumlah_orang` tinyint unsigned NOT NULL,
  `jenis_kegiatan` enum('lihat_proses','kelas_tenun') COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `status` enum('menunggu','dikonfirmasi','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `booking_kunjungan_penenun_id_foreign` (`penenun_id`),
  CONSTRAINT `booking_kunjungan_penenun_id_foreign` FOREIGN KEY (`penenun_id`) REFERENCES `penenun` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `booking_kunjungan` WRITE;
/*!40000 ALTER TABLE `booking_kunjungan` DISABLE KEYS */;
INSERT INTO `booking_kunjungan` (`id`, `penenun_id`, `nama_pengunjung`, `no_whatsapp`, `tanggal_kunjungan`, `jumlah_orang`, `jenis_kegiatan`, `catatan`, `status`, `created_at`, `updated_at`) VALUES (1,1,'Pengunjung Contoh A','620000000101','2026-12-10',2,'lihat_proses','Ingin melihat proses pewarnaan benang.','menunggu','2026-12-07 07:09:07','2026-12-07 07:09:07'),(2,2,'Pengunjung Contoh B','620000000102','2026-12-12',4,'kelas_tenun',NULL,'menunggu','2026-12-07 07:09:07','2026-12-07 07:09:07'),(3,1,'Pengunjung Contoh C','620000000103','2026-12-17',4,'lihat_proses','Datang bersama keluarga.','dikonfirmasi','2026-12-07 07:09:07','2026-12-07 07:09:07'),(4,2,'Pengunjung Contoh D','620000000104','2026-11-30',3,'kelas_tenun',NULL,'selesai','2026-12-07 07:09:07','2026-12-07 07:09:07'),(5,1,'Pengunjung Contoh E','620000000105','2026-12-05',1,'lihat_proses','Batal karena cuaca.','dibatalkan','2026-12-07 07:09:07','2026-12-07 07:09:07');
/*!40000 ALTER TABLE `booking_kunjungan` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `foto_proses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `foto_proses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ulos_id` bigint unsigned NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahap` enum('di_alat_tenun','selesai') COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `foto_proses_ulos_id_foreign` (`ulos_id`),
  CONSTRAINT `foto_proses_ulos_id_foreign` FOREIGN KEY (`ulos_id`) REFERENCES `ulos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `foto_proses` WRITE;
/*!40000 ALTER TABLE `foto_proses` DISABLE KEYS */;
INSERT INTO `foto_proses` (`id`, `ulos_id`, `file_path`, `tahap`, `keterangan`, `created_at`, `updated_at`) VALUES (1,1,'foto-proses/u2XkGpdED1of5pRIzbwM27oMZtoVhQlgg3WFKGlW.jpg','di_alat_tenun','Foto contoh untuk demo','2026-12-07 07:09:06','2026-12-07 07:09:06'),(2,1,'foto-proses/RqBkbDHfg5djDh01kiFoCAgCMFznagIuK6peVX1u.jpg','selesai','Foto contoh untuk demo','2026-12-07 07:09:06','2026-12-07 07:09:06'),(3,2,'foto-proses/wk50Jj3FtXalbI6xEMzKOwlZS5ffkz1jqYngNc0H.jpg','di_alat_tenun','Foto contoh untuk demo','2026-12-07 07:09:07','2026-12-07 07:09:07'),(4,3,'foto-proses/sCbTuIrS2PbbNyQLDfNRhSEyRXCeY1Qy6gZfdHDe.jpg','di_alat_tenun','Foto contoh untuk demo','2026-12-07 07:09:07','2026-12-07 07:09:07'),(5,3,'foto-proses/EtEtyaeUWbvJb87dzlP9l1KWS55xCRD9gKfgo3Sm.jpg','di_alat_tenun','Foto contoh untuk demo','2026-12-07 07:09:07','2026-12-07 07:09:07'),(6,3,'foto-proses/aBCbRB30s32XRigSbtyEWLKerWOjRL2BcH5NWFEA.jpg','selesai','Foto contoh untuk demo','2026-12-07 07:09:07','2026-12-07 07:09:07'),(7,4,'foto-proses/OmKW2yyiZWmawmlPYZFNbIOJJTphnR454SoyDyWq.jpg','di_alat_tenun','Foto contoh untuk demo','2026-12-07 07:09:07','2026-12-07 07:09:07');
/*!40000 ALTER TABLE `foto_proses` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jenis_ulos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jenis_ulos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `makna` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `penggunaan_adat` text COLLATE utf8mb4_unicode_ci,
  `asal_daerah` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sumber_referensi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jenis_ulos` WRITE;
/*!40000 ALTER TABLE `jenis_ulos` DISABLE KEYS */;
INSERT INTO `jenis_ulos` (`id`, `nama`, `makna`, `penggunaan_adat`, `asal_daerah`, `foto`, `sumber_referensi`, `created_at`, `updated_at`) VALUES (1,'Ragi Hotang','Ulos Ragi Hotang membawa harapan agar penerimanya diberi hasil yang terbaik dan tekun dalam bekerja.','Dipakai dalam pesta pernikahan dan juga dalam upacara kematian.','Batak Toba, Sumatera Utara',NULL,'Desiani, I. F. (2022). Simbol dalam Kain Ulos pada Suku Batak Toba. Jurnal Ilmu Budaya, 18(2). https://journal.unilak.ac.id/index.php/jib/article/download/9466/3754\nSinulingga, J., Tampubolon, R. B., & Siahaan, P. (2024). Motif Ulos Ragi Hotang Etnik Batak Toba: Kajian Semiotik Sosial. Jurnal Pendidikan Tambusai, 8(2). https://jptam.org/index.php/jptam/article/download/15681/11795/28745','2026-12-07 07:09:06','2026-12-07 07:09:06'),(2,'Ragidup','Warna, corak, dan pola Ulos Ragidup memberi kesan seolah-olah hidup, sehingga ulos ini menjadi simbol kehidupan. Ragidup tergolong ulos berderajat tinggi dan sulit dibuat.',NULL,'Batak Toba, Sumatera Utara',NULL,'Desiani, I. F. (2022). Simbol dalam Kain Ulos pada Suku Batak Toba. Jurnal Ilmu Budaya, 18(2). https://journal.unilak.ac.id/index.php/jib/article/download/9466/3754\nSitohang, D. H., Siregar, A., & Nurhidayati, S. A. (2023). Sejarah dan Makna Ulos Batak Toba. Jurnal Ilmiah Widya Pustaka Pendidikan, 11(2), 27-34. https://jiwpp.unram.ac.id/index.php/widya/article/download/116/102','2026-12-07 07:09:06','2026-12-07 07:09:06'),(3,'Sibolang','Ulos Sibolang diberikan dengan harapan agar penerimanya berhati-hati dalam kekerabatan dan menghormati keluarga pihak istri.',NULL,'Batak Toba, Sumatera Utara',NULL,'Desiani, I. F. (2022). Simbol dalam Kain Ulos pada Suku Batak Toba. Jurnal Ilmu Budaya, 18(2). https://journal.unilak.ac.id/index.php/jib/article/download/9466/3754','2026-12-07 07:09:06','2026-12-07 07:09:06'),(4,'Sadum','Ulos Sadum memiliki banyak ragam motif (tercatat 27 motif), dan masing-masing motif memiliki makna simbolik.',NULL,'Batak Toba, Sumatera Utara',NULL,'Wesnina, Suliyanthini, D., & Pardede, A. F. R. (2024). Studi tentang Ulos Sadum. Prosiding Pendidikan Teknik Boga Busana, 19(1). https://journal.uny.ac.id/index.php/ptbb/article/view/82630','2026-12-07 07:09:06','2026-12-07 07:09:06'),(5,'Mangiring','Ulos Mangiring adalah salah satu jenis ulos adat Batak Toba yang memiliki fungsi dan makna simbolik dalam acara adat di Kabupaten Samosir.',NULL,'Batak Toba, Sumatera Utara',NULL,'Rodearni, S., Melay, R., & Tugiman. (2018). Makna Simbolik dan Fungsi Ulos Masyarakat Batak Toba Kabupaten Samosir. Jurnal Online Mahasiswa (JOM) Bidang Keguruan dan Ilmu Pendidikan, 5(1). https://jom.unri.ac.id/index.php/JOMFKIP/article/download/19524/18871','2026-12-07 07:09:06','2026-12-07 07:09:06');
/*!40000 ALTER TABLE `jenis_ulos` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `log_scan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `log_scan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ulos_id` bigint unsigned NOT NULL,
  `ip_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `log_scan_ulos_id_foreign` (`ulos_id`),
  CONSTRAINT `log_scan_ulos_id_foreign` FOREIGN KEY (`ulos_id`) REFERENCES `ulos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `log_scan` WRITE;
/*!40000 ALTER TABLE `log_scan` DISABLE KEYS */;
/*!40000 ALTER TABLE `log_scan` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_04_000001_create_penenun_table',1),(5,'2026_12_04_000002_create_jenis_ulos_table',1),(6,'2026_12_04_000003_create_ulos_table',1),(7,'2026_12_04_000004_create_foto_proses_table',1),(8,'2026_12_04_000005_create_booking_kunjungan_table',1),(9,'2026_12_04_000006_create_log_scan_table',1),(10,'2026_12_07_095156_add_slug_to_penenun_table',1),(11,'2026_12_07_132918_ubah_hari_tersedia_penenun_menjadi_json',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `penenun`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `penenun` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `desa` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kecamatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kabupaten` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cerita` text COLLATE utf8mb4_unicode_ci,
  `no_whatsapp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `terima_kunjungan` tinyint(1) NOT NULL DEFAULT '0',
  `hari_tersedia` json DEFAULT NULL,
  `status_verifikasi` enum('menunggu','terverifikasi','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `diverifikasi_oleh` bigint unsigned DEFAULT NULL,
  `tanggal_verifikasi` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penenun_slug_unique` (`slug`),
  KEY `penenun_diverifikasi_oleh_foreign` (`diverifikasi_oleh`),
  CONSTRAINT `penenun_diverifikasi_oleh_foreign` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `penenun` WRITE;
/*!40000 ALTER TABLE `penenun` DISABLE KEYS */;
INSERT INTO `penenun` (`id`, `nama`, `slug`, `foto`, `desa`, `kecamatan`, `kabupaten`, `cerita`, `no_whatsapp`, `terima_kunjungan`, `hari_tersedia`, `status_verifikasi`, `diverifikasi_oleh`, `tanggal_verifikasi`, `created_at`, `updated_at`) VALUES (1,'Rosdiana Simbolon','rosdiana-simbolon',NULL,'Desa Contoh A','Pangururan','Samosir','Belajar menenun dari ibunya sejak usia belasan tahun.\nKini menenun di teras rumah dan senang menunjukkan prosesnya kepada tamu yang datang.','620000000001',1,'[1, 3, 6]','terverifikasi',1,'2026-11-02','2026-12-07 07:09:06','2026-12-07 07:09:06'),(2,'Lamtiur Sitanggang','lamtiur-sitanggang',NULL,'Desa Contoh B','Simanindo','Samosir','Menenun bersama kelompok penenun di desanya. Paling sering mengerjakan ulos berukuran besar yang butuh waktu lebih dari sebulan.','620000000002',1,'[0, 5]','terverifikasi',1,'2026-11-09','2026-12-07 07:09:06','2026-12-07 07:09:06'),(3,'Hotmaida Pardede','hotmaida-pardede',NULL,'Desa Contoh C','Balige','Toba','Baru mendaftar dan sedang menunggu verifikasi.','620000000003',0,NULL,'menunggu',NULL,NULL,'2026-12-07 07:09:06','2026-12-07 07:09:06');
/*!40000 ALTER TABLE `penenun` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `ulos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ulos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_paspor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penenun_id` bigint unsigned NOT NULL,
  `jenis_ulos_id` bigint unsigned NOT NULL,
  `bahan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ukuran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `warna` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lama_pengerjaan_hari` int unsigned DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `harga` int unsigned DEFAULT NULL,
  `status_paspor` enum('draft','terverifikasi','dicabut') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ulos_kode_paspor_unique` (`kode_paspor`),
  KEY `ulos_penenun_id_foreign` (`penenun_id`),
  KEY `ulos_jenis_ulos_id_foreign` (`jenis_ulos_id`),
  CONSTRAINT `ulos_jenis_ulos_id_foreign` FOREIGN KEY (`jenis_ulos_id`) REFERENCES `jenis_ulos` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ulos_penenun_id_foreign` FOREIGN KEY (`penenun_id`) REFERENCES `penenun` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `ulos` WRITE;
/*!40000 ALTER TABLE `ulos` DISABLE KEYS */;
INSERT INTO `ulos` (`id`, `kode_paspor`, `penenun_id`, `jenis_ulos_id`, `bahan`, `ukuran`, `warna`, `lama_pengerjaan_hari`, `tanggal_selesai`, `harga`, `status_paspor`, `created_at`, `updated_at`) VALUES (1,'PDU-2026-0001',1,1,'Benang katun','200 x 70 cm','Merah marun',21,'2026-10-05',850000,'terverifikasi','2026-12-07 07:09:06','2026-12-07 07:09:06'),(2,'PDU-2026-0002',1,4,'Benang katun','200 x 70 cm','Merah cerah',14,'2026-10-20',600000,'terverifikasi','2026-12-07 07:09:06','2026-12-07 07:09:06'),(3,'PDU-2026-0003',2,2,'Benang katun','200 x 70 cm','Merah dan hitam',45,'2026-11-01',2500000,'terverifikasi','2026-12-07 07:09:07','2026-12-07 07:09:07'),(4,'PDU-2026-0004',2,3,'Benang katun','200 x 70 cm','Biru tua',18,'2026-11-15',700000,'draft','2026-12-07 07:09:07','2026-12-07 07:09:07'),(5,'PDU-2026-0005',3,5,'Benang katun','200 x 70 cm','Merah bata',NULL,NULL,NULL,'draft','2026-12-07 07:09:07','2026-12-07 07:09:07');
/*!40000 ALTER TABLE `ulos` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','verifikator') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'verifikator',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES (1,'Admin Paspor Ulos','admin@pasporulos.test',NULL,'$2y$12$446pp3CfCwWZxvz/fKdPYOPU.rKS9Dj7rl7xigc3MEIL1ZzNzbzR6','admin',NULL,'2026-12-07 07:09:05','2026-12-07 07:09:05'),(2,'Verifikator Paspor Ulos','verifikator@pasporulos.test',NULL,'$2y$12$O3kxh0TG3kiARBWfTywScepEFe8HxpmkXXLlYfnGGfToKpzP4ClMS','verifikator',NULL,'2026-12-07 07:09:06','2026-12-07 07:09:06');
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

