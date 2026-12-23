-- Combined database setup and sample data for the Eyoba Men's Hair Salon.

CREATE DATABASE IF NOT EXISTS `salon_bookings`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `salon_bookings`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_super_admin` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `must_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `reset_code_hash` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reset_code_expires_at` datetime DEFAULT NULL,
  `reset_attempts` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `idx_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` tinyint(3) unsigned NOT NULL,
  `site_name` varchar(120) NOT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `logo_data` mediumblob DEFAULT NULL,
  `logo_mime` varchar(50) DEFAULT NULL,
  `primary_color` char(7) NOT NULL DEFAULT '#ffffff',
  `button_color` char(7) NOT NULL DEFAULT '#f59e0b',
  `body_bg_color` char(7) NOT NULL DEFAULT '#111827',
  `body_text_color` char(7) NOT NULL DEFAULT '#ffffff',
  `header_bg_color` char(7) NOT NULL DEFAULT '#0f172a',
  `header_text_color` char(7) NOT NULL DEFAULT '#ffffff',
  `footer_bg_color` char(7) NOT NULL DEFAULT '#0f172a',
  `footer_text_color` char(7) NOT NULL DEFAULT '#94a3b8',
  `business_address` text DEFAULT NULL,
  `phone_numbers` text DEFAULT NULL,
  `contact_items` longtext DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `x_url` varchar(255) DEFAULT NULL,
  `youtube_url` varchar(255) DEFAULT NULL,
  `tiktok_url` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `site_settings`
  (`id`, `site_name`, `primary_color`, `header_bg_color`, `header_text_color`, `footer_bg_color`, `footer_text_color`)
VALUES
  (1, 'Eyoba Men''s Hair Styles', '#f59e0b', '#0f172a', '#ffffff', '#0f172a', '#94a3b8');

CREATE TABLE IF NOT EXISTS `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `stylist_id` int(11) DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `booking_date` date NOT NULL,
  `booking_time` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `style_service` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','confirmed','completed','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_booking_date` (`booking_date`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `stylists` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `experience` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_data` mediumblob DEFAULT NULL,
  `photo_mime` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` mediumtext NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `image_data` mediumblob DEFAULT NULL,
  `image_mime` varchar(50) DEFAULT NULL,
  `date` date NOT NULL,
  `author` varchar(120) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_blog_date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `app_migrations` (
  `migration_key` varchar(120) NOT NULL,
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`migration_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `hero_slides` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(180) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_data` mediumblob NOT NULL,
  `image_mime` varchar(50) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_hero_slides_order` (`is_active`,`sort_order`,`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add defaults only when the matching account or booking is not already present.
INSERT INTO `admin_users` (`username`, `password_hash`, `full_name`)
SELECT '0926862255', '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'Administrator'
WHERE NOT EXISTS (
  SELECT 1 FROM `admin_users` WHERE `username` = '0926862255'
);

INSERT INTO `bookings`
  (`name`, `phone`, `email`, `booking_date`, `booking_time`, `style_service`, `message`, `status`)
SELECT seed.`name`, seed.`phone`, seed.`email`, seed.`booking_date`, seed.`booking_time`,
       seed.`style_service`, seed.`message`, seed.`status`
FROM (
  SELECT 'John Doe' AS `name`, '+1 (555) 123-4567' AS `phone`, 'john@example.com' AS `email`,
         '2026-01-15' AS `booking_date`, '10:00 AM' AS `booking_time`, 'Premium Haircut' AS `style_service`,
         'Looking forward to my appointment!' AS `message`, 'confirmed' AS `status`
  UNION ALL
  SELECT 'Mike Smith', '+1 (555) 234-5678', 'mike@example.com', '2026-01-16', '2:00 PM',
         'Beard Grooming', 'Need a beard trim', 'pending'
  UNION ALL
  SELECT 'Robert Johnson', '+1 (555) 345-6789', NULL, '2026-01-17', '4:00 PM',
         'Hair Styling', 'Special event styling needed', 'pending'
) AS seed
WHERE NOT EXISTS (
  SELECT 1 FROM `bookings` AS existing
  WHERE existing.`name` = seed.`name`
    AND existing.`booking_date` = seed.`booking_date`
    AND existing.`booking_time` = seed.`booking_time`
);
