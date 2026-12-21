CREATE TABLE IF NOT EXISTS `publications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_by` bigint unsigned DEFAULT NULL,
  `category` varchar(30) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `title_bs` varchar(255) NOT NULL,
  `title_en` varchar(255) DEFAULT NULL,
  `description_bs` text DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `author_bs` varchar(255) DEFAULT NULL,
  `author_en` varchar(255) DEFAULT NULL,
  `publication_year` smallint unsigned DEFAULT NULL,
  `volume` varchar(50) DEFAULT NULL,
  `issue` varchar(50) DEFAULT NULL,
  `cover_image_path` varchar(255) DEFAULT NULL,
  `pdf_path` varchar(255) DEFAULT NULL,
  `external_url` varchar(2048) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `publications_slug_unique` (`slug`),
  KEY `idx_publications_listing` (`category`,`status`,`published_at`),
  KEY `publications_created_by_foreign` (`created_by`),
  CONSTRAINT `publications_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_11_08_000000_create_publications_table', batches.`next_batch`
FROM (
  SELECT COALESCE(MAX(`batch`), 0) + 1 AS `next_batch`
  FROM `migrations`
) AS batches
WHERE NOT EXISTS (
  SELECT 1 FROM `migrations`
  WHERE `migration` = '2026_11_08_000000_create_publications_table'
);
