-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versi server:                 8.0.30 - MySQL Community Server - GPL
-- OS Server:                    Win64
-- HeidiSQL Versi:               12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Membuang struktur basisdata untuk db_blackspider
CREATE DATABASE IF NOT EXISTS `db_blackspider` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_blackspider`;

-- membuang struktur untuk table db_blackspider.articles
CREATE TABLE IF NOT EXISTS `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `author` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `published_at` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_blackspider.articles: ~2 rows (lebih kurang)
INSERT INTO `articles` (`id`, `title`, `category`, `author`, `content`, `image`, `published_at`, `created_at`, `updated_at`) VALUES
	(1, 'Tips Memilih Subwoofer Aktif untuk Sound System Lapangan', 'Edukasi Audio', 'Tim Teknis BlackSpider', 'Memilih subwoofer aktif untuk kebutuhan panggung dan lapangan membutuhkan perhatian khusus pada daya RMS, ukuran driver (15 inch atau 18 inch), serta modul amplifier Class-D. Seri BlackSpider GT-15 Active Subwoofer hadir dengan daya 800 Watt Continuous dan DSP onboard untuk menghasilkan dentuman bass yang solid tanpa distorsi.', 'images/products/gt15.jpg', '2026-12-01', '2026-12-11 09:00:09', '2026-12-11 09:00:09'),
	(2, 'Keunggulan Komponen Speaker Woofer BlackSpider Seri Pro', 'Berita Produk', 'Admin PT Maja Agung Elektrindo', 'Setiap komponen driver woofer BlackSpider ukuran 6.5 inch hingga 15 inch diproduksi menggunakan voice coil tahan panas dan magnet ferrite berdaya tinggi. Seluruh unit melewati tahap Quality Control ketat di pabrik Cikupa sebelum didistribusikan ke seluruh mitra toko audio di Indonesia.', 'images/products/speaker15in.jpg', '2026-12-05', '2026-12-11 09:00:09', '2026-12-11 09:00:09');

-- membuang struktur untuk table db_blackspider.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_blackspider.cache: ~0 rows (lebih kurang)

-- membuang struktur untuk table db_blackspider.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_blackspider.cache_locks: ~0 rows (lebih kurang)

-- membuang struktur untuk table db_blackspider.company_profiles
CREATE TABLE IF NOT EXISTS `company_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `about_short` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `about_detail` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `vision` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `mission` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `operational_hours` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_blackspider.company_profiles: ~1 rows (lebih kurang)
INSERT INTO `company_profiles` (`id`, `company_name`, `brand_name`, `about_short`, `about_detail`, `vision`, `mission`, `address`, `phone`, `email`, `operational_hours`, `logo`, `created_at`, `updated_at`) VALUES
	(1, 'PT Maja Agung Elektrindo', 'BlackSpider', 'Kami adalah perusahaan yang bergerak di bidang penyediaan sound system dan speaker profesional dengan merk andalan BlackSpider. Kami melayani kebutuhan audio panggung, aula, tempat ibadah, karaoke, dan komponen audio berkualitas.', 'PT Maja Agung Elektrindo adalah perusahaan yang bergerak di bidang perakitan dan distribusi peralatan audio serta sound system profesional di Indonesia. Produk speaker BlackSpider banyak digunakan untuk sound system lapangan, panggung pertunjukan, acara hajatan, ruang karaoke, aula sekolah, hingga sound sistem tempat ibadah karena kualitas suaranya yang kuat dan harganya yang ramah di kantong.', 'Menjadi penyedia solusi speaker dan sound system terpercaya di Indonesia yang memberikan kualitas audio maksimal dengan harga yang terjangkau bagi seluruh masyarakat.', 'Menghadirkan produk speaker BlackSpider yang awet dan tahan lama.\nMenjaga kontrol kualitas (Quality Control) pada setiap produk audio.\nMemberikan pelayanan terbaik dan ketersediaan stok yang memadai.\nMenjalin kerjasama yang baik dengan mitra toko audio di berbagai daerah.', 'Jalan Industri Raya III Blok AD No.3, Bunder, Kec. Cikupa, Kabupaten Tangerang, Banten 15136', '(031) 8989-1234 / (021) 5902220', 'info@majaagung.co.id', 'Senin - Jumat: 08.00 - 17.00 WIB', 'images/products/box450.jpg', '2026-12-11 09:00:09', '2026-12-11 09:00:09');

-- membuang struktur untuk table db_blackspider.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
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

-- Membuang data untuk tabel db_blackspider.failed_jobs: ~0 rows (lebih kurang)

-- membuang struktur untuk table db_blackspider.galleries
CREATE TABLE IF NOT EXISTS `galleries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_blackspider.galleries: ~3 rows (lebih kurang)
INSERT INTO `galleries` (`id`, `title`, `category`, `description`, `image`, `created_at`, `updated_at`) VALUES
	(1, 'Unit Produksi Box Speaker BS-450 Pro', 'Produk & Perakitan', 'Hasil perakitan box speaker pasif profesional dua arah dengan finishing polyurea tahan cuaca.', 'images/products/box450.jpg', '2026-12-11 09:00:09', '2026-12-11 09:00:09'),
	(2, 'Pengujian Audio Stage Monitor JBO-15', 'Quality Control', 'Proses uji respons frekuensi dan artikulasi vokal sebelum pengiriman ke distributor.', 'images/products/jbo15.jpg', '2026-12-11 09:00:09', '2026-12-11 09:00:09'),
	(3, 'Paket Audio System KA-130 untuk Aula & Ibadah', 'Instalasi Audio', 'Set audio lengkap terintegrasi amplifier dan equalizer grafik 7-band.', 'images/products/ka130.jpg', '2026-12-11 09:00:09', '2026-12-11 09:00:09');

-- membuang struktur untuk table db_blackspider.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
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

-- Membuang data untuk tabel db_blackspider.jobs: ~0 rows (lebih kurang)

-- membuang struktur untuk table db_blackspider.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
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

-- Membuang data untuk tabel db_blackspider.job_batches: ~0 rows (lebih kurang)

-- membuang struktur untuk table db_blackspider.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_blackspider.migrations: ~7 rows (lebih kurang)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_10_16_160351_create_speakers_table', 1),
	(5, '2026_12_10_000001_create_company_profiles_table', 1),
	(6, '2026_12_10_000002_create_articles_table', 1),
	(7, '2026_12_10_000003_create_galleries_table', 1);

-- membuang struktur untuk table db_blackspider.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_blackspider.password_reset_tokens: ~0 rows (lebih kurang)

-- membuang struktur untuk table db_blackspider.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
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

-- Membuang data untuk tabel db_blackspider.sessions: ~0 rows (lebih kurang)

-- membuang struktur untuk table db_blackspider.speakers
CREATE TABLE IF NOT EXISTS `speakers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `power_rating` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `impedance` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `frequency_response` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_blackspider.speakers: ~10 rows (lebih kurang)
INSERT INTO `speakers` (`id`, `name`, `category`, `power_rating`, `impedance`, `frequency_response`, `price`, `description`, `image`, `created_at`, `updated_at`) VALUES
	(1, 'BlackSpider Box BS-450 Pro', 'Box Speaker', '450 Watt RMS / 900 Watt Peak', '8 Ohm', '40 Hz - 18 kHz', 1850000.00, 'Box speaker pasif profesional dua arah dengan konstruksi bodi kayu kokoh dan finishing polyurea tahan cuaca. Cocok untuk acara indoor maupun outdoor skala menengah.', 'images/products/box450.jpg', '2026-12-11 09:00:09', '2026-12-11 09:00:09'),
	(2, 'BlackSpider BT-2210 Portable', 'Portable Audio', '120 Watt Peak', '4 Ohm', '50 Hz - 20 kHz', 750000.00, 'Speaker portable serbaguna dengan konektivitas Bluetooth 5.0, baterai tahan hingga 8 jam pemakaian, input gitar, dan dual microphone nirkabel untuk karaoke mobile.', 'images/products/bt2210.jpg', '2026-12-11 09:00:09', '2026-12-11 09:00:09'),
	(3, 'BlackSpider CS-350 Karaoke', 'Karaoke Speaker', '350 Watt RMS', '8 Ohm', '45 Hz - 20 kHz', 1250000.00, 'Dirancang khusus untuk sistem audio ruang karaoke keluarga dan komersial dengan vokal yang jernih, treble halus, serta bass bulat yang nyaman di telinga.', 'images/products/cs350.jpg', '2026-12-11 09:00:09', '2026-12-11 09:00:09'),
	(4, 'BlackSpider GT-15 Active Subwoofer', 'Subwoofer Aktif', '800 Watt Continuous / 1600 Watt Max', '8 Ohm', '32 Hz - 250 Hz', 3450000.00, 'Subwoofer aktif 15 inch dengan modul amplifier Class-D bertenaga besar dan DSP onboard. Memberikan dentuman frekuensi rendah yang bertenaga dan solid untuk sound system panggung.', 'images/products/gt15.jpg', '2026-12-11 09:00:09', '2026-12-11 09:00:09'),
	(5, 'BlackSpider JBO-15 Stage Monitor', 'Stage Monitor', '500 Watt RMS', '8 Ohm', '45 Hz - 19 kHz', 2650000.00, 'Floor monitor panggung 15 inch dengan sudut dispersi optimal untuk musisi dan panggung pertunjukan live. Memiliki sensitivitas tinggi dan artikulasi vokal transparan.', 'images/products/jbo15.jpg', '2026-12-11 09:00:09', '2026-12-11 09:00:09'),
	(6, 'BlackSpider KA-130 Audio System', 'Power Audio Set', '600 Watt Total System', '4 - 8 Ohm', '38 Hz - 22 kHz', 2950000.00, 'Paket set audio lengkap terintegrasi amplifier & mixer dengan equalizer grafik 7-band. Solusi praktis untuk aula pertemuan, rumah ibadah, dan sekolah.', 'images/products/ka130.jpg', '2026-12-11 09:00:09', '2026-12-11 09:00:09'),
	(7, 'BlackSpider Woofer Pro 10 Inch', 'Komponen Speaker', '300 Watt RMS', '8 Ohm', '50 Hz - 4.5 kHz', 620000.00, 'Komponen driver woofer 10 inch dengan voice coil tahan panas dan konus kertas berlapis khusus. Menghasilkan respon frekuensi midrange dan bass yang presisi.', 'images/products/speaker10in.jpg', '2026-12-11 09:00:09', '2026-12-11 09:00:09'),
	(8, 'BlackSpider Subwoofer Heavy 15 Inch', 'Komponen Speaker', '1000 Watt Max', '8 Ohm', '30 Hz - 3 kHz', 1450000.00, 'Driver komponen subwoofer 15 inch dengan magnet ferrite ganda berukuran besar dan sasis die-cast aluminium kokoh untuk daya tahan pemakaian jangka panjang tanpa distorsi.', 'images/products/speaker15in.jpg', '2026-12-11 09:00:09', '2026-12-11 09:00:09'),
	(9, 'BlackSpider Mid-Bass 6.5 Inch', 'Komponen Speaker', '150 Watt RMS', '4 Ohm', '65 Hz - 8 kHz', 380000.00, 'Komponen speaker mid-bass 6.5 inch ideal untuk aplikasi car audio maupun sistem speaker compact 2-way rumahan dengan efisiensi tinggi.', 'images/products/speaker6in.jpg', '2026-12-11 09:00:09', '2026-12-11 09:00:09'),
	(10, 'BlackSpider Line Array 8 Inch', 'Komponen Speaker', '250 Watt RMS', '8 Ohm', '60 Hz - 6 kHz', 540000.00, 'Komponen khusus modul line array dengan magnet neodymium ringan berdaya magnet tinggi, dirancang untuk proyeksi suara jarak jauh yang jernih dan konsisten.', 'images/products/speaker8in.jpg', '2026-12-11 09:00:09', '2026-12-11 09:00:09');

-- membuang struktur untuk table db_blackspider.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_blackspider.users: ~1 rows (lebih kurang)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Administrator BlackSpider', 'admin@majaagung.co.id', NULL, '$2y$12$VIS4aKsltq7BnDg31/neeuODtpexnv.ytwszMR5rdb6Jofx5UxW7i', NULL, '2026-12-11 09:00:09', '2026-12-11 09:00:09');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
