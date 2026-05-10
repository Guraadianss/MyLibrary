-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versi server:                 8.4.3 - MySQL Community Server - GPL
-- OS Server:                    Win64
-- HeidiSQL Versi:               12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Membuang struktur basisdata untuk db_perpustakaan
DROP DATABASE IF EXISTS `db_perpustakaan`;
CREATE DATABASE IF NOT EXISTS `db_perpustakaan` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_perpustakaan`;

-- membuang struktur untuk table db_perpustakaan.bukus
DROP TABLE IF EXISTS `bukus`;
CREATE TABLE IF NOT EXISTS `bukus` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `penulis` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_terbit` year NOT NULL,
  `kategori_id` bigint unsigned NOT NULL,
  `stok` int NOT NULL,
  `cover` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bukus_kategori_id_foreign` (`kategori_id`),
  CONSTRAINT `bukus_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategoris` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_perpustakaan.bukus: ~5 rows (lebih kurang)
DELETE FROM `bukus`;
INSERT INTO `bukus` (`id`, `judul`, `penulis`, `tahun_terbit`, `kategori_id`, `stok`, `cover`, `created_at`, `updated_at`) VALUES
	(1, 'Laskar Pelangi', 'Andrea Hirata', '2005', 1, 10, 'covers/PJ8FR06VanaXgimMibMaNg3D8SnN2IBJNw2kEURz.jpg', '2026-04-22 21:48:38', '2026-04-22 22:39:55'),
	(2, 'Bumi', 'Tere Liye', '2014', 1, 5, 'covers/HXvdy4bmFCW1Rm4UKemcY408X80HfluYJMnc7cvs.png', '2026-04-22 21:48:38', '2026-04-22 22:38:08'),
	(3, 'Matematika XII', 'Kemendikbud', '2018', 6, 20, 'covers/W2l7t5UkOpvMxtGlVFGHXNx47qGFPfzlV4IuH2VP.jpg', '2026-04-22 21:48:38', '2026-04-22 22:48:20'),
	(7, 'Malioboro at Midnight', 'Skysphire', '2023', 1, 20, 'covers/GrXWawpsNx6ACD4G0U9dILxzN2KCOO2hPpzc6xXu.jpg', '2026-04-22 22:53:32', '2026-04-22 22:53:32'),
	(8, 'Midnight Diaries', 'Skysphire', '2023', 1, 12, 'covers/DDeIZvfKHb3S8y7l6gGBeeVW5rMftrU0WCcwVmC8.jpg', '2026-04-22 22:55:01', '2026-04-22 22:55:01');

-- membuang struktur untuk table db_perpustakaan.kategoris
DROP TABLE IF EXISTS `kategoris`;
CREATE TABLE IF NOT EXISTS `kategoris` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_perpustakaan.kategoris: ~6 rows (lebih kurang)
DELETE FROM `kategoris`;
INSERT INTO `kategoris` (`id`, `nama_kategori`, `keterangan`, `created_at`, `updated_at`) VALUES
	(1, 'Novel', 'Karya sastra yang menceritakan tentang rangkaian kehidupan seorang tokoh dan orang-orang disekitarnya dengan berbagai macam watak yang ditonjolkan.', '2026-04-22 21:48:38', '2026-04-22 22:45:04'),
	(2, 'Ensiklopedia', 'Buku yang menghimpun keterangan atau uraian tentang berbagai hal dalam bidang seni dan ilmu pengetahuan.', '2026-04-22 21:48:38', '2026-04-22 22:47:09'),
	(4, 'Cerita Bergambar', 'Buku yang menggunakan gambar-gambar tidak bergerak yang disusun sedemikian rupa sehingga membentuk jalinan cerita.', '2026-04-22 22:45:46', '2026-04-22 22:45:46'),
	(5, 'Komik', 'Komik merupakan cerita yang menonjolkan pada gambar yang ditampilkan sesuai urutan peristiwa.', '2026-04-22 22:46:12', '2026-04-22 22:46:12'),
	(6, 'Teks', 'Materi pembelajaran serentak sumber asal muasal pelajaran bagi siswa-siswi yang baku.', '2026-04-22 22:48:08', '2026-04-22 22:48:08'),
	(7, 'Dongeng', 'Karya sastra kuno yang mengandung cerita luar biasa dan imajiner (fiksi) yang dianggap masyarakat umum sebagai cerita yang tidak benar-benar terjadi.', '2026-04-22 22:49:09', '2026-04-22 22:49:09');

-- membuang struktur untuk table db_perpustakaan.migrations
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_perpustakaan.migrations: ~7 rows (lebih kurang)
DELETE FROM `migrations`;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2026_02_05_235120_create_users_table', 1),
	(2, '2026_02_05_235124_create_siswas_table', 1),
	(3, '2026_02_05_235127_create_kategoris_table', 1),
	(4, '2026_02_05_235136_create_bukus_table', 1),
	(5, '2026_02_05_235138_create_peminjamans_table', 1),
	(6, '2026_04_13_022524_add_tanggal_jatuh_tempo_and_denda_to_peminjamans_table', 1),
	(7, '2026_04_23_062615_add_cover_to_bukus_table', 2);

-- membuang struktur untuk table db_perpustakaan.peminjamans
DROP TABLE IF EXISTS `peminjamans`;
CREATE TABLE IF NOT EXISTS `peminjamans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `siswa_id` bigint unsigned NOT NULL,
  `buku_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_jatuh_tempo` date DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `denda` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `peminjamans_siswa_id_foreign` (`siswa_id`),
  KEY `peminjamans_buku_id_foreign` (`buku_id`),
  KEY `peminjamans_user_id_foreign` (`user_id`),
  CONSTRAINT `peminjamans_buku_id_foreign` FOREIGN KEY (`buku_id`) REFERENCES `bukus` (`id`) ON DELETE CASCADE,
  CONSTRAINT `peminjamans_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `peminjamans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_perpustakaan.peminjamans: ~3 rows (lebih kurang)
DELETE FROM `peminjamans`;
INSERT INTO `peminjamans` (`id`, `siswa_id`, `buku_id`, `user_id`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `tanggal_kembali`, `status`, `denda`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, 2, '2024-02-01', NULL, NULL, 'dipinjam', 0, '2026-04-22 21:48:38', '2026-04-22 21:48:38'),
	(2, 2, 2, 2, '2024-02-02', NULL, '2024-02-05', 'dikembalikan', 0, '2026-04-22 21:48:38', '2026-04-22 21:48:38'),
	(3, 3, 3, 2, '2024-02-03', NULL, NULL, 'dipinjam', 0, '2026-04-22 21:48:38', '2026-04-22 21:48:38');

-- membuang struktur untuk table db_perpustakaan.siswas
DROP TABLE IF EXISTS `siswas`;
CREATE TABLE IF NOT EXISTS `siswas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nis` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jurusan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `siswas_nis_unique` (`nis`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_perpustakaan.siswas: ~8 rows (lebih kurang)
DELETE FROM `siswas`;
INSERT INTO `siswas` (`id`, `nama`, `nis`, `kelas`, `jurusan`, `created_at`, `updated_at`) VALUES
	(1, 'Christian Najuar Luwisandro', '1001', 'X', 'Teknik Jaringan dan Komputer', '2026-04-22 21:48:38', '2026-04-22 21:57:27'),
	(2, 'Abi Hu Syahfarel', '1000', 'XI', 'Pengembangan Perangkat Lunak dan Gim', '2026-04-22 21:48:38', '2026-04-22 21:57:20'),
	(3, 'I Made Tristan Hope Firdaus', '1002', 'XI', 'Desain Komunikasi Visual', '2026-04-22 21:48:38', '2026-04-22 21:58:19'),
	(4, 'Komang Aditya Putra Dharmawan', '1004', 'XII', 'Desain Komunikasi Visual', '2026-04-22 21:48:38', '2026-04-22 22:00:31'),
	(5, 'Ida Ayu Ina Putrimurti', '1005', 'X', 'Bisnis Digital', '2026-04-22 21:48:38', '2026-04-22 22:00:26'),
	(6, 'Putu Intan Susilawati', '8021', 'X', 'Desain Komunikasi Visual', '2026-04-22 21:55:16', '2026-04-22 21:55:16'),
	(7, 'Sir Aceng Smith', '1199', 'XI', 'Pengembangan Perangkat Lunak dan Gim', '2026-04-23 08:00:09', '2026-04-23 08:00:09'),
	(8, 'Muhammad Glenn Valentino', '6767', 'X', 'Pengembangan Perangkat Lunak dan Gim', '2026-04-23 08:05:47', '2026-04-23 08:05:47');

-- membuang struktur untuk table db_perpustakaan.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','petugas') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_perpustakaan.users: ~3 rows (lebih kurang)
DELETE FROM `users`;
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Administrator', 'admin@gmail.com', NULL, '$2y$12$EeHyoMfW9I.iU1cu5B1JCuv8il2C6evt1YKgafFkUH2jXIzgbSMCy', 'admin', NULL, '2026-04-22 21:48:38', '2026-04-22 21:48:38'),
	(2, 'Petugas Perpustakaan', 'petugas@gmail.com', NULL, '$2y$12$z9pg63wrQBqwNZL1Nl6o5ecOM5j3yClzWtX96h1J89Mm8AlqTiZEu', 'petugas', NULL, '2026-04-22 21:48:38', '2026-04-22 21:48:38'),
	(3, 'Galih', 'ikadekgalih@gmail.com', NULL, '$2y$12$gKlYKM434iqCDStxF8XlG.3JAkyND0xngJ7qubL5T2s3SM3bfVhma', 'petugas', 'SYsHTA1MdgnPw4nLO8i9cxhYdGI0D7wM7nWj0TtfMyKVJFGXDkXYidzeiC5n', '2026-04-22 21:53:35', '2026-04-22 21:53:35');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
