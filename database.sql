-- ============================================================
  -- Create and select database
  -- ============================================================
  CREATE DATABASE IF NOT EXISTS `magura_db`
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

  USE `magura_db`;

  SET FOREIGN_KEY_CHECKS = 0;

  -- Drop application tables
  DROP TABLE IF EXISTS `histori_aktivitas`;
  DROP TABLE IF EXISTS `barang_masuk`;
  DROP TABLE IF EXISTS `barang_keluar`;
  DROP TABLE IF EXISTS `barang`;
  DROP TABLE IF EXISTS `supplier`;
  DROP TABLE IF EXISTS `kategori`;
  DROP TABLE IF EXISTS `users`;

  -- Drop Laravel system tables
  DROP TABLE IF EXISTS `sessions`;
  DROP TABLE IF EXISTS `cache`;
  DROP TABLE IF EXISTS `cache_locks`;
  DROP TABLE IF EXISTS `jobs`;
  DROP TABLE IF EXISTS `job_batches`;
  DROP TABLE IF EXISTS `failed_jobs`;

  SET FOREIGN_KEY_CHECKS = 1;

  -- --------------------------------------------------------
  -- 1. Users Table
  -- --------------------------------------------------------
  CREATE TABLE `users` (
    `id_user` bigint unsigned NOT NULL AUTO_INCREMENT,
    `nama` varchar(50) NOT NULL,
    `email` varchar(50) DEFAULT NULL,
    `id_pegawai` varchar(50) DEFAULT NULL,
    `role` varchar(50) DEFAULT 'admin',
    `password` varchar(255) NOT NULL,
    `remember_token` varchar(100) DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id_user`),
    UNIQUE KEY `users_email_unique` (`email`),
    UNIQUE KEY `users_id_pegawai_unique` (`id_pegawai`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

  -- --------------------------------------------------------
  -- 2. Tabel Kategori
  -- --------------------------------------------------------
  CREATE TABLE `kategori` (
    `id_kategori` bigint unsigned NOT NULL AUTO_INCREMENT,
    `nama_kategori` varchar(50) NOT NULL,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id_kategori`),
    UNIQUE KEY `kategori_nama_kategori_unique` (`nama_kategori`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

  -- --------------------------------------------------------
  -- 3. Tabel Supplier
  -- --------------------------------------------------------
  CREATE TABLE `supplier` (
    `id_supplier` bigint unsigned NOT NULL AUTO_INCREMENT,
    `nama_supplier` varchar(50) NOT NULL,
    `divisi` varchar(50) DEFAULT NULL,
    `kontak` varchar(50) DEFAULT NULL,
    `no_telp` varchar(13) NOT NULL,
    `email` varchar(50) DEFAULT NULL,
    `alamat` varchar(250) DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id_supplier`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

  -- --------------------------------------------------------
  -- 4. Tabel Barang
  -- --------------------------------------------------------
  CREATE TABLE `barang` (
    `id_barang` bigint unsigned NOT NULL AUTO_INCREMENT,
    `nama_barang` varchar(50) NOT NULL,
    `id_kategori` bigint unsigned DEFAULT NULL,
    `id_supplier` bigint unsigned DEFAULT NULL,
    `stok` int unsigned NOT NULL DEFAULT 0,
    `min_stok` int unsigned NOT NULL DEFAULT 10,
    `harga` int unsigned NOT NULL DEFAULT 0,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    `deleted_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id_barang`),
    KEY `barang_id_kategori_foreign` (`id_kategori`),
    KEY `barang_id_supplier_foreign` (`id_supplier`),
    CONSTRAINT `barang_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE SET NULL,
    CONSTRAINT `barang_id_supplier_foreign` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`) ON DELETE SET NULL
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

  -- --------------------------------------------------------
  -- 5. Tabel Barang Masuk
  -- --------------------------------------------------------
  CREATE TABLE `barang_masuk` (
    `id_masuk` bigint unsigned NOT NULL AUTO_INCREMENT,
    `id_barang` bigint unsigned NOT NULL,
    `id_user` bigint unsigned DEFAULT NULL,
    `jumlah` int unsigned NOT NULL,
    `tanggal` date NOT NULL,
    `deskripsi` text DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    `deleted_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id_masuk`),
    KEY `barang_masuk_id_barang_foreign` (`id_barang`),
    KEY `barang_masuk_id_user_foreign` (`id_user`),
    KEY `barang_masuk_tanggal_index` (`tanggal`),
    CONSTRAINT `barang_masuk_id_barang_foreign` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE RESTRICT,
    CONSTRAINT `barang_masuk_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

  -- --------------------------------------------------------
  -- 6. Tabel Barang Keluar
  -- --------------------------------------------------------
  CREATE TABLE `barang_keluar` (
    `id_keluar` bigint unsigned NOT NULL AUTO_INCREMENT,
    `id_barang` bigint unsigned NOT NULL,
    `id_user` bigint unsigned DEFAULT NULL,
    `jumlah` int unsigned NOT NULL,
    `tanggal` date NOT NULL,
    `deskripsi` text DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    `deleted_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id_keluar`),
    KEY `barang_keluar_id_barang_foreign` (`id_barang`),
    KEY `barang_keluar_id_user_foreign` (`id_user`),
    KEY `barang_keluar_tanggal_index` (`tanggal`),
    CONSTRAINT `barang_keluar_id_barang_foreign` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE RESTRICT,
    CONSTRAINT `barang_keluar_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

  -- --------------------------------------------------------
  -- 7. Histori Aktivitas Table
  -- --------------------------------------------------------
  CREATE TABLE `histori_aktivitas` (
    `id_histori` bigint unsigned NOT NULL AUTO_INCREMENT,
    `id_user` bigint unsigned DEFAULT NULL,
    `aksi` varchar(50) NOT NULL,
    `id_kategori` bigint unsigned DEFAULT NULL,
    `item_id` varchar(20) DEFAULT NULL,
    `deskripsi` text NOT NULL,
    `tanggal` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id_histori`),
    KEY `histori_aktivitas_id_user_foreign` (`id_user`),
    KEY `histori_aktivitas_tanggal_index` (`tanggal`),
    CONSTRAINT `histori_aktivitas_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

  -- --------------------------------------------------------
  -- 8. Laravel System Tables
  -- --------------------------------------------------------

  CREATE TABLE `sessions` (
    `id`            varchar(255) NOT NULL,
    `user_id`       bigint unsigned DEFAULT NULL,
    `ip_address`    varchar(45) DEFAULT NULL,
    `user_agent`    text DEFAULT NULL,
    `payload`       longtext NOT NULL,
    `last_activity` int NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sessions_user_id_index` (`user_id`),
    KEY `sessions_last_activity_index` (`last_activity`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

  CREATE TABLE `cache` (
    `key`        varchar(255) NOT NULL,
    `value`      mediumtext NOT NULL,
    `expiration` int NOT NULL,
    PRIMARY KEY (`key`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

  CREATE TABLE `cache_locks` (
    `key`        varchar(255) NOT NULL,
    `owner`      varchar(255) NOT NULL,
    `expiration` int NOT NULL,
    PRIMARY KEY (`key`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

  CREATE TABLE `jobs` (
    `id`           bigint unsigned NOT NULL AUTO_INCREMENT,
    `queue`        varchar(255) NOT NULL,
    `payload`      longtext NOT NULL,
    `attempts`     tinyint unsigned NOT NULL,
    `reserved_at`  int unsigned DEFAULT NULL,
    `available_at` int unsigned NOT NULL,
    `created_at`   int unsigned NOT NULL,
    PRIMARY KEY (`id`),
    KEY `jobs_queue_index` (`queue`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

  CREATE TABLE `job_batches` (
    `id`             varchar(255) NOT NULL,
    `name`           varchar(255) NOT NULL,
    `total_jobs`     int NOT NULL,
    `pending_jobs`   int NOT NULL,
    `failed_jobs`    int NOT NULL,
    `failed_job_ids` longtext NOT NULL,
    `options`        mediumtext DEFAULT NULL,
    `cancelled_at`   int DEFAULT NULL,
    `created_at`     int NOT NULL,
    `finished_at`    int DEFAULT NULL,
    PRIMARY KEY (`id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

  CREATE TABLE `failed_jobs` (
    `id`         bigint unsigned NOT NULL AUTO_INCREMENT,
    `uuid`       varchar(255) NOT NULL,
    `connection` text NOT NULL,
    `queue`      text NOT NULL,
    `payload`    longtext NOT NULL,
    `exception`  longtext NOT NULL,
    `failed_at`  timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

  -- --------------------------------------------------------
  -- Initial Seed Data
  -- --------------------------------------------------------
  INSERT INTO `users` (`id_user`, `nama`, `email`, `id_pegawai`, `role`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
  (1, 'Super Admin', 'superadmin@magura.com', 'EMP0001', 'super_admin', '$2y$12$tuVWe2JpPmhuxct6SYiGN.dJQceIUoLJhK5ohA5QtiKlVq9epaRoa', NULL, NOW(), NOW()),
  (2, 'Shofi', 'shofi@magura.com', 'EMP0002', 'admin', '$2y$12$tuVWe2JpPmhuxct6SYiGN.dJQceIUoLJhK5ohA5QtiKlVq9epaRoa', NULL, NOW(), NOW()),
  (3, 'Cahya', 'cahya@magura.com', 'EMP0003', 'admin', '$2y$12$tuVWe2JpPmhuxct6SYiGN.dJQceIUoLJhK5ohA5QtiKlVq9epaRoa', NULL, NOW(), NOW()),
  (4, 'Robi', 'robi@magura.com', 'EMP0004', 'manager', '$2y$12$tuVWe2JpPmhuxct6SYiGN.dJQceIUoLJhK5ohA5QtiKlVq9epaRoa', NULL, NOW(), NOW());
