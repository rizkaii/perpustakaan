-- =============================================================
--  SiManPus – Sistem Manajemen Perpustakaan
--  Database : perpustakaan
--  Dibuat dari Laravel migrations + seeders
-- =============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- -------------------------------------------------------------
-- Buat & gunakan database
-- -------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `perpustakaan`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `perpustakaan`;

-- =============================================================
-- 1. TABEL SISTEM LARAVEL (users, sessions, cache, jobs, dsb.)
-- =============================================================

-- -------------------------------------------------------------
-- users
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id`                BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `name`              VARCHAR(255)     NOT NULL,
  `email`             VARCHAR(255)     NOT NULL,
  `role`              ENUM('admin','user') NOT NULL DEFAULT 'user',
  `email_verified_at` TIMESTAMP        NULL DEFAULT NULL,
  `password`          VARCHAR(255)     NOT NULL,
  `remember_token`    VARCHAR(100)     NULL DEFAULT NULL,
  `created_at`        TIMESTAMP        NULL DEFAULT NULL,
  `updated_at`        TIMESTAMP        NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- password_reset_tokens
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email`      VARCHAR(255) NOT NULL,
  `token`      VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP    NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- sessions
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sessions` (
  `id`            VARCHAR(255)     NOT NULL,
  `user_id`       BIGINT UNSIGNED  NULL DEFAULT NULL,
  `ip_address`    VARCHAR(45)      NULL DEFAULT NULL,
  `user_agent`    TEXT             NULL DEFAULT NULL,
  `payload`       LONGTEXT         NOT NULL,
  `last_activity` INT              NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- cache
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `cache` (
  `key`        VARCHAR(255) NOT NULL,
  `value`      MEDIUMTEXT   NOT NULL,
  `expiration` INT          NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- cache_locks
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key`        VARCHAR(255) NOT NULL,
  `owner`      VARCHAR(255) NOT NULL,
  `expiration` INT          NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- jobs
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `jobs` (
  `id`           BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `queue`        VARCHAR(255)     NOT NULL,
  `payload`      LONGTEXT         NOT NULL,
  `attempts`     TINYINT UNSIGNED NOT NULL,
  `reserved_at`  INT UNSIGNED     NULL DEFAULT NULL,
  `available_at` INT UNSIGNED     NOT NULL,
  `created_at`   INT UNSIGNED     NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- job_batches
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id`              VARCHAR(255) NOT NULL,
  `name`            VARCHAR(255) NOT NULL,
  `total_jobs`      INT          NOT NULL,
  `pending_jobs`    INT          NOT NULL,
  `failed_jobs`     INT          NOT NULL,
  `failed_job_ids`  LONGTEXT     NOT NULL,
  `options`         MEDIUMTEXT   NULL DEFAULT NULL,
  `cancelled_at`    INT          NULL DEFAULT NULL,
  `created_at`      INT          NOT NULL,
  `finished_at`     INT          NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- failed_jobs
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid`       VARCHAR(255)    NOT NULL,
  `connection` TEXT            NOT NULL,
  `queue`      TEXT            NOT NULL,
  `payload`    LONGTEXT        NOT NULL,
  `exception`  LONGTEXT        NOT NULL,
  `failed_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- migrations (tabel internal Laravel untuk tracking migrasi)
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `migrations` (
  `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch`     INT          NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- 2. TABEL APLIKASI PERPUSTAKAAN
-- =============================================================

-- -------------------------------------------------------------
-- categories  (harus dibuat sebelum books)
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
  `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_kategori`  VARCHAR(100)    NOT NULL,
  `deskripsi`      TEXT            NULL DEFAULT NULL,
  `created_at`     TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`     TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- books  (FK → categories)
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `books` (
  `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul`        VARCHAR(255)    NOT NULL,
  `pengarang`    VARCHAR(150)    NOT NULL,
  `penerbit`     VARCHAR(150)    NOT NULL,
  `tahun_terbit` YEAR            NOT NULL,
  `category_id`  BIGINT UNSIGNED NOT NULL,
  `isbn`         VARCHAR(20)     NOT NULL,
  `stok`         INT UNSIGNED    NOT NULL DEFAULT 0,
  `cover`        VARCHAR(255)    NULL DEFAULT NULL,
  `cover_url`    TEXT            NULL DEFAULT NULL,
  `created_at`   TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`   TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `books_isbn_unique` (`isbn`),
  KEY `books_category_id_foreign` (`category_id`),
  CONSTRAINT `books_category_id_foreign`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- members  (FK → users)
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `members` (
  `id`          BIGINT UNSIGNED          NOT NULL AUTO_INCREMENT,
  `user_id`     BIGINT UNSIGNED          NULL DEFAULT NULL,
  `nama`        VARCHAR(150)             NOT NULL,
  `no_anggota`  VARCHAR(20)              NOT NULL,
  `email`       VARCHAR(100)             NOT NULL,
  `no_telp`     VARCHAR(20)              NULL DEFAULT NULL,
  `alamat`      TEXT                     NULL DEFAULT NULL,
  `foto`        VARCHAR(255)             NULL DEFAULT NULL,
  `status`      ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at`  TIMESTAMP                NULL DEFAULT NULL,
  `updated_at`  TIMESTAMP                NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `members_no_anggota_unique` (`no_anggota`),
  UNIQUE KEY `members_email_unique` (`email`),
  KEY `members_user_id_foreign` (`user_id`),
  CONSTRAINT `members_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- borrowings  (FK → users (×3), books)
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `borrowings` (
  `id`                   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_peminjaman`      VARCHAR(255)    NOT NULL,
  `user_id`              BIGINT UNSIGNED NOT NULL,
  `book_id`              BIGINT UNSIGNED NOT NULL,
  `jumlah`               INT             NOT NULL DEFAULT 1,
  `tanggal_peminjaman`   DATE            NOT NULL,
  `tanggal_jatuh_tempo`  DATE            NOT NULL,
  `tanggal_pengembalian` DATE            NULL DEFAULT NULL,
  `status`               ENUM('pending','approved','borrowed','returned','rejected')
                                         NOT NULL DEFAULT 'pending',
  `hari_terlambat`       INT             NOT NULL DEFAULT 0,
  `denda`                DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  `catatan_admin`        TEXT            NULL DEFAULT NULL,
  `approved_by`          BIGINT UNSIGNED NULL DEFAULT NULL,
  `approved_at`          TIMESTAMP       NULL DEFAULT NULL,
  `returned_by`          BIGINT UNSIGNED NULL DEFAULT NULL,
  `returned_at`          TIMESTAMP       NULL DEFAULT NULL,
  `created_at`           TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`           TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `borrowings_kode_peminjaman_unique` (`kode_peminjaman`),
  KEY `borrowings_user_id_foreign` (`user_id`),
  KEY `borrowings_book_id_foreign` (`book_id`),
  KEY `borrowings_approved_by_foreign` (`approved_by`),
  KEY `borrowings_returned_by_foreign` (`returned_by`),
  CONSTRAINT `borrowings_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `borrowings_book_id_foreign`
    FOREIGN KEY (`book_id`) REFERENCES `books` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `borrowings_approved_by_foreign`
    FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `borrowings_returned_by_foreign`
    FOREIGN KEY (`returned_by`) REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- 3. DATA AWAL (dari DatabaseSeeder)
--    Password di-hash dengan bcrypt (12 rounds)
--    admin123  → $2y$12$...
--    user123   → $2y$12$...
-- =============================================================

INSERT INTO `users` (`name`, `email`, `role`, `password`, `created_at`, `updated_at`) VALUES
  ('Administrator', 'admin@perpustakaan.com', 'admin',
   '$2y$12$SGPZhbCpU/enNeM2gqXBEu3LKtKrTkRN2pSQpjPvrPU4B0ehjp3Be',
   NOW(), NOW()),
  ('Pengguna', 'user@perpustakaan.com', 'user',
   '$2y$12$7/qPBacoQTB8hdPjnxgc0.mp/xNLKU.YZcJMDXP3wl6bW3bJsbDgq',
   NOW(), NOW());

-- =============================================================
-- 4. TRACKING MIGRASI LARAVEL
--    (opsional – agar php artisan migrate:status tidak error)
-- =============================================================

INSERT INTO `migrations` (`migration`, `batch`) VALUES
  ('0001_01_01_000000_create_users_table', 1),
  ('0001_01_01_000001_create_cache_table', 1),
  ('0001_01_01_000002_create_jobs_table', 1),
  ('2024_01_01_000001_create_categories_table', 1),
  ('2024_01_01_000002_create_books_table', 1),
  ('2024_01_01_000003_create_members_table', 1),
  ('2024_01_01_000004_add_role_to_users_table', 1),
  ('2024_11_07_000001_modify_books_cover_to_url', 1),
  ('2024_11_07_000002_create_borrowings_table', 1),
  ('2024_11_07_000003_add_user_id_to_members_table', 1);

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================================
-- SELESAI
-- Untuk menjalankan: mysql -u root perpustakaan < perpustakaan.sql
-- Atau import via phpMyAdmin / HeidiSQL / TablePlus
-- =============================================================
