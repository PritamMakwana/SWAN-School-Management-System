-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 02, 2025 at 05:07 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `swan`
--

-- --------------------------------------------------------

--
-- Table structure for table `avatars`
--

CREATE TABLE `avatars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `avatar_image` varchar(191) DEFAULT NULL,
  `title` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `avatars`
--

INSERT INTO `avatars` (`id`, `avatar_image`, `title`, `created_at`, `updated_at`) VALUES
(6, 'http://127.0.0.1:8000/avatar_image/1728570778c035d9dc0f.jpg', 'user 13', '2024-10-10 09:16:44', '2024-10-10 14:32:58'),
(7, 'http://127.0.0.1:8000/avatar_image/172855327553e18d7768.jpg', 'user 2', '2024-10-10 09:25:20', '2024-10-10 09:41:15'),
(8, 'http://127.0.0.1:8000/avatar_image/17285529073b04ad32e0.jpg', 'user 3', '2024-10-10 09:25:30', '2024-10-10 09:35:07'),
(9, 'http://127.0.0.1:8000/avatar_image/1728553263583178e302.jpg', 'user 4', '2024-10-10 09:41:03', '2024-10-10 09:41:03');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(191) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(191) NOT NULL,
  `owner` varchar(191) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `configurations`
--

CREATE TABLE `configurations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `config` text DEFAULT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `configurations`
--

INSERT INTO `configurations` (`id`, `config`, `value`, `created_at`, `updated_at`) VALUES
(1, 'config_app_name', 'SWAN ADMIN', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(2, 'config_app_currency', 'INR', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(3, 'config_app_lang', 'en', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(4, 'config_app_logo', '', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(5, 'config_login_image', '', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(6, 'config_app_favicon_icon', '', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(7, 'config_app_timestamp', 'Asia/Kolkata', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(8, 'config_color_scheme_class', 'bg-primary', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(9, 'config_right_footer_1', 'NCC', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(10, 'config_right_footer_2', 'V.1.0.0', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(11, 'config_left_footer_1', 'All rights reserved', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(12, 'config_left_footer_2', '©', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(13, 'config_is_footer_fixed', 'fixed-footer', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(14, 'config_is_header_fixed', 'fixed-header', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(15, 'config_is_sidebar_fixed', 'fixed-sidebar', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(16, 'config_is_checked_notification', 'fixed-notification', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(17, 'config_mail_mailer', 'smtp', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(18, 'config_mail_host', 'smtp.mailtrap.io', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(19, 'config_mail_port', '2525', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(20, 'config_mail_encryption', '63b0729bfa34df', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(21, 'config_mail_username', 'dbc68a55f74a49', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(22, 'config_mail_password', 'tls', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(23, 'config_mail_from', 'admin@codheunger.in', '2024-07-15 09:19:37', '2024-07-15 09:19:37'),
(24, 'config_certificate_quality', '1.0', '2024-07-15 09:19:37', '2024-07-15 09:19:37');

-- --------------------------------------------------------

--
-- Table structure for table `divisions`
--

CREATE TABLE `divisions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `class_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `divisions`
--

INSERT INTO `divisions` (`id`, `class_name`, `created_at`, `updated_at`) VALUES
(1, 'Class 1', '2024-07-29 06:50:43', '2024-07-29 06:50:43'),
(2, 'Class 2', '2024-07-29 06:50:43', '2024-07-29 06:50:43'),
(3, 'Class 3', '2024-07-29 06:50:43', '2024-07-29 06:50:43'),
(4, 'Class 4', '2024-07-29 06:50:43', '2024-07-29 06:50:43'),
(5, 'Class 5', '2024-07-29 06:50:43', '2024-07-29 06:50:43'),
(6, 'Class 6', '2024-07-29 06:50:43', '2024-07-29 06:50:43'),
(7, 'Class 7', '2024-07-29 06:50:43', '2024-07-29 06:50:43'),
(8, 'Class 8', '2024-07-29 06:50:43', '2024-07-29 06:50:43'),
(9, 'Class 9', '2024-07-29 06:50:43', '2024-07-29 06:50:43'),
(10, 'Class 10', '2024-07-29 06:50:43', '2024-07-29 06:50:43');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `features`
--

CREATE TABLE `features` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` text NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `features`
--

INSERT INTO `features` (`id`, `title`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Feature 2', 'Lorem ipsum feature 2 description', 'http://127.0.0.1:8000/features/images/17211130027674841b34.jpg', 'active', '2024-07-15 09:23:00', '2024-07-16 06:56:42'),
(3, 'hrf', 'dfdasdf', 'http://127.0.0.1:8000/features/images/1721112996d9702be6d9.jpg', 'active', '2024-07-16 06:56:36', '2024-07-16 06:56:36');

-- --------------------------------------------------------

--
-- Table structure for table `home_sliders`
--

CREATE TABLE `home_sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) DEFAULT NULL,
  `image` text NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_sliders`
--

INSERT INTO `home_sliders` (`id`, `title`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'slider 1', 'http://localhost:8000/home_sliders/images/17210353245a124caacf.jpg', 'active', '2024-07-15 09:22:04', '2024-07-15 09:22:04'),
(2, 'slider 2', 'http://localhost:8000/home_sliders/images/1721035337fd57e92f11.jpg', 'active', '2024-07-15 09:22:17', '2024-07-15 09:22:17');

-- --------------------------------------------------------

--
-- Table structure for table `manage_notifications`
--

CREATE TABLE `manage_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `from_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `to_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(191) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `manage_notifications`
--

INSERT INTO `manage_notifications` (`id`, `from_user_id`, `to_user_id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(1, 13, 3, 'Proposal', 'rohan has proposal is now requested for hire.', '2025-01-16 14:59:59', '2025-01-16 14:59:59'),
(2, 13, 3, 'Proposal', 'rohan has proposal is now requested for hire.', '2025-01-16 15:01:03', '2025-01-16 15:01:03');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2016_06_01_000001_create_oauth_auth_codes_table', 1),
(4, '2016_06_01_000002_create_oauth_access_tokens_table', 1),
(5, '2016_06_01_000003_create_oauth_refresh_tokens_table', 1),
(6, '2016_06_01_000004_create_oauth_clients_table', 1),
(7, '2016_06_01_000005_create_oauth_personal_access_clients_table', 1),
(8, '2019_08_19_000000_create_failed_jobs_table', 1),
(9, '2021_04_28_163357_create_configurations_table', 1),
(10, '2024_07_04_174758_create_cache_table', 1),
(11, '2024_07_04_174924_create_sessions_table', 1),
(12, '2024_07_05_092448_create_home_sliders_table', 1),
(13, '2024_07_07_182303_create_features_table', 1),
(14, '2024_07_15_204050_create_videos_table', 2),
(15, '2024_07_25_144036_create_divisions_table', 3),
(16, '2024_07_25_152635_create_subjects_table', 3),
(17, '2024_07_25_160359_create_user_details_table', 3),
(18, '2024_07_25_163710_create_parent_kids_table', 3),
(19, '2024_07_25_164043_create_tutor_classes_table', 3),
(20, '2024_07_25_164443_create_tutor_subjects_table', 3),
(21, '2024_08_06_150437_add_thumbnail_to_videos_table', 4),
(22, '2024_08_08_173124_add_user_type_to_videos_table', 5),
(23, '2024_08_09_162016_create_schools_table', 6),
(24, '2024_08_23_182219_add_address_fields_to_schools_table', 7),
(25, '2024_08_26_200335_add_identification_id_fields_to_user_details_table', 8),
(26, '2024_09_04_185419_add_gender_fields_to_user_details_table', 9),
(27, '2024_09_04_193431_add_gender_fields_to_user_details_table', 10),
(28, '2024_09_05_133849_alter_user_id_foreign_key_in_parent_kids_table', 11),
(30, '2024_09_10_193912_add_expertise_to_tutor_subjects_table', 12),
(31, '2024_09_12_181917_add_division_id_to_tutor_subjects_table', 13),
(32, '2024_09_13_165452_create_tutor_proposals_table', 14),
(33, '2024_09_13_165858_create_tutor_proposal_kids_table', 14),
(34, '2024_09_13_171724_create_tutor_proposals_table', 15),
(36, '2024_09_13_171934_create_tutor_proposal_kids_table', 16),
(37, '2024_10_10_124627_create_avatars_table', 17),
(38, '2024_10_10_155750_add_avatar_image_to_user_details_table', 18),
(40, '2024_10_10_165402_add_is_watched_to_videos_table', 19),
(41, '2024_10_10_181644_add_upi_columns_to_user_details_table', 20),
(44, '2024_10_14_180154_add_firebase_token_to_user_details_table', 22),
(45, '2024_10_18_141513_create_tutor_division_charges_table', 23),
(47, '2024_10_18_142207_create_student_tutor_weekly_routines_table', 24),
(48, '2024_10_28_185013_create_pages_table', 25),
(50, '2024_11_15_161435_create_parent_exams_table', 26),
(51, '2024_11_15_190621_create_parent_exams_students_subjects_markings_table', 27),
(52, '2024_11_23_190655_add_user_id_column_to_parent_exams_table', 28),
(53, '2024_11_26_164706_create_user_videos_table', 29),
(54, '2024_12_16_231956_add_soft_deletes_to_users_table', 29),
(55, '2024_12_23_162333_create_tutor_parent_kid_sessions_table', 30),
(56, '2024_12_23_181335_parent_tutor_payment_details', 31),
(57, '2024_12_30_220549_add_parent_kid_to_parent_tutor_payment_details_table', 32),
(60, '2024_10_10_191226_create_notifications_table', 34),
(61, '2025_01_09_185244_add_type_to_notifications_table', 34),
(62, '2025_01_09_140455_create_manage_notifications_table', 35);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(191) DEFAULT NULL,
  `link` varchar(191) DEFAULT NULL,
  `type` enum('parent','tutor') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `title`, `description`, `image`, `link`, `type`, `created_at`, `updated_at`) VALUES
(1, 'Pritma', 'djkwha', 'http://127.0.0.1:8000/notification_images/17364296619885dada28.png', 'oaiwdh oiajdioj', 'parent', '2025-01-09 13:34:21', '2025-01-09 13:34:21'),
(2, 'pritam34', 'dawdawd', 'http://127.0.0.1:8000/notification_images/173643127818fc791fda.png', 'dawd', 'parent', '2025-01-09 14:01:18', '2025-01-09 14:01:18'),
(3, 'pritam34', 'dawdawd', 'http://127.0.0.1:8000/notification_images/1736432396977983c7c5.png', 'dawd', 'parent', '2025-01-09 14:19:56', '2025-01-09 14:19:56'),
(4, 'dawd', 'dawdaw dawd', 'http://127.0.0.1:8000/notification_images/1736432456385d89e53a.jpg', 'oaiwdh oiajdioj', 'tutor', '2025-01-09 14:20:56', '2025-01-09 14:20:56'),
(5, 'hello', 'dawd awd', 'http://127.0.0.1:8000/notification_images/173643258743a60cedee.png', 'oaiwdh oiajdioj', 'parent', '2025-01-09 14:23:07', '2025-01-09 14:23:07'),
(6, 'pritma', 'hello', 'http://127.0.0.1:8000/notification_images/173643311427ea1f4975.jpg', 'youtube', 'parent', '2025-01-09 14:31:54', '2025-01-09 14:31:54'),
(7, '1hjkasd', '1dawd', 'http://127.0.0.1:8000/notification_images/1736433182e4de7c6899.png', 'oaiwdh oiajdioj', 'parent', '2025-01-09 14:33:02', '2025-01-09 14:33:02'),
(8, '1hello', '2jknsefd', 'http://127.0.0.1:8000/notification_images/1736433338a471ed49be.jpg', 'google', 'parent', '2025-01-09 14:35:38', '2025-01-09 14:35:38'),
(9, '4 tutor', '5 description', 'http://127.0.0.1:8000/notification_images/1736433401d320530b1b.png', 'www', 'tutor', '2025-01-09 14:36:41', '2025-01-09 14:36:41'),
(10, 'dwa', 'daw', 'http://127.0.0.1:8000/notification_images/17364336085b76d50b83.jpg', 'oaiwdh oiajdioj', 'parent', '2025-01-09 14:40:08', '2025-01-09 14:40:08');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_access_tokens`
--

CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) DEFAULT NULL,
  `scopes` text DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `oauth_access_tokens`
--

INSERT INTO `oauth_access_tokens` (`id`, `user_id`, `client_id`, `name`, `scopes`, `revoked`, `created_at`, `updated_at`, `expires_at`) VALUES
('00ab40fbf8739db9047091689b2c2e33f1c8569d62d5b364d732e4f38c87ab9920bc276a242d50ff', 12, 3, 'userToken', '[]', 0, '2024-10-28 09:49:53', '2024-10-28 09:49:55', '2025-10-28 15:19:53'),
('00c1727a07fa4ed25f7f80a9291f122eeb0b64aade3f249d2f8ac7617812df7e5ac9a266a9fce0e1', 3, 1, 'userToken', '[]', 0, '2024-07-30 11:09:04', '2024-07-30 11:09:04', '2025-07-30 16:39:04'),
('0b0b0b534db85858c679ac5af0180013253cc0dd0ba6bf8009f1d2bf67587b24ea282dc984e917a1', 3, 1, 'userToken', '[]', 0, '2024-08-16 09:26:10', '2024-08-16 09:26:10', '2025-08-16 14:56:10'),
('1170031495b9f3eaf42deed418113902cd74456cff3374b52a8d950ed2100af2354eb6bd22e9481c', 3, 1, 'userToken', '[]', 0, '2024-08-16 08:47:51', '2024-08-16 08:47:51', '2025-08-16 14:17:51'),
('11da258ef5a7f9bb04a2243c0aa28ff250180c13fbd668f8e700e2a81a20d765d4029415d33fbe54', 13, 3, 'userToken', '[]', 0, '2025-01-16 14:56:48', '2025-01-16 14:56:50', '2026-01-16 20:26:48'),
('180f045789b4e93c8c2433d7add806bf86ad67f880f75187156272de25f1c5d594a77eec74636011', 8, 3, 'userToken', '[]', 0, '2024-09-04 13:12:55', '2024-09-04 13:12:55', '2025-09-04 18:42:55'),
('1bd971d38f225e95c028d1c675ec35d697fe3db138657c1d2c79e902d664e80c98fb9708317ce46e', 13, 3, 'userToken', '[]', 0, '2024-11-19 09:08:45', '2024-11-19 09:08:45', '2025-11-19 14:38:45'),
('23e51cbe04439fe367459bb0c974157d1050b6e15784313c65067ff2d62dd99d8c0ea623665b2b7f', 2, 1, 'userToken', '[]', 0, '2024-07-29 08:04:22', '2024-07-29 08:04:22', '2025-07-29 13:34:22'),
('2675364af893a40a978057d594c4e9b5c795dfad983a90f1a8678473edf5ed4269dd14aed3e2e9b7', 20, 3, 'userToken', '[]', 0, '2024-09-23 15:00:40', '2024-09-23 15:00:40', '2025-09-23 20:30:40'),
('29ec8ea47291853db9f7735620746080df4f171bb149f3fb2a3f521fc48b4ee45ea1173e297eebc5', 9, 3, 'userToken', '[]', 0, '2024-09-04 13:32:33', '2024-09-04 13:32:34', '2025-09-04 19:02:33'),
('2baa36e62427a44c19babba72ef2de5016a13bf41d007a1e83dbedec30e89b7f7f7b3d443d2ccb8e', 12, 3, 'userToken', '[]', 0, '2024-10-10 11:06:53', '2024-10-10 11:06:53', '2025-10-10 16:36:53'),
('41042e37b7d39f77c68e2d2bd9c93a2f88171a2a5c3c5550f1e3b527a457cfc763be3a4783f70055', 11, 3, 'userToken', '[]', 0, '2024-12-26 13:13:14', '2024-12-26 13:13:14', '2025-12-26 18:43:14'),
('41b2462035e7a0928efad9ee5a90d8daa3d2a79e4ead2f6c2a6fc0268579806cbbc4406b150eb7f1', 12, 3, 'userToken', '[]', 0, '2024-10-18 09:17:57', '2024-10-18 09:17:58', '2025-10-18 14:47:57'),
('4972a47dd757e95c5f041740d93af5e46fbe2108ee54520ecc4fa5942b8add3c7bdd846ce728eafa', 15, 3, 'userToken', '[]', 0, '2024-09-13 12:44:05', '2024-09-13 12:44:05', '2025-09-13 18:14:05'),
('4dd0e09ef1167370f974628cc867a32da9f12057ceebb76ca80f00ebfdd25899ee3388a7bae00772', 12, 3, 'userToken', '[]', 0, '2024-09-13 14:25:01', '2024-09-13 14:25:01', '2025-09-13 19:55:01'),
('4e4c2f218431236adeef5e4fd9e3ce3ffed5eecedfeb43385dc91a5f0db1f59b7b60fe266c881f55', 16, 3, 'userToken', '[]', 0, '2024-09-23 14:34:07', '2024-09-23 14:34:08', '2025-09-23 20:04:07'),
('4e7a35faccc722c7d0342f213a78454029fb6f3df0f5add9f259d1bcca6d677197ce0ffc4b29c20d', 8, 3, 'userToken', '[]', 0, '2024-09-04 14:13:09', '2024-09-04 14:13:09', '2025-09-04 19:43:09'),
('561d1fb27456d93df9c8f2b8154457a4b11ccc38e84dab62c3ad4f9f5cd78e660655eef76e257a69', 1, 3, 'userToken', '[]', 0, '2024-08-16 13:13:23', '2024-08-16 13:13:23', '2025-08-16 18:43:23'),
('563b88430e84626ab00efbbbdd45a8628e357fcaf27ff596d82bc488d8aff0c73f6122ecfd0efe31', 11, 3, 'userToken', '[]', 0, '2024-11-13 13:03:51', '2024-11-13 13:03:51', '2025-11-13 18:33:51'),
('586fc96a6e4f29ed1a5756a3f94a287a34ac09d2d204e268cc5465b12e2178c04af57a575229487d', 8, 3, 'userToken', '[]', 0, '2024-12-26 13:11:06', '2024-12-26 13:11:07', '2025-12-26 18:41:06'),
('5c5828c8973395fd8021b2b7f978bae51e4eab2b71c24688b97dea0a38f241e6e21f19d7803b14a1', 3, 3, 'userToken', '[]', 0, '2024-08-16 10:14:14', '2024-08-16 10:14:14', '2025-08-16 15:44:14'),
('5e7a7ffc47372a216540d2b694cf03e570487d1c3c048f7c44e68dccbe9ac1ed81bf730afd4479b9', 13, 3, 'userToken', '[]', 0, '2024-10-28 10:08:41', '2024-10-28 10:08:41', '2025-10-28 15:38:41'),
('66a804efce42d4599f0a658e6ca99f1cf4dc97af051c1415683ee36600da98c64adc3930a7f88fde', 12, 3, 'userToken', '[]', 0, '2024-10-28 12:12:25', '2024-10-28 12:12:25', '2025-10-28 17:42:25'),
('67c9308f4b37198f8ca6599f6c8bd1e1d52f979caff32a309fd6bc990b388c12ca3eb88e3499e67a', 16, 3, 'userToken', '[]', 0, '2024-09-23 14:59:10', '2024-09-23 14:59:10', '2025-09-23 20:29:10'),
('68dc51e56efaf0c8328ea970a49356e3b596ceaed7606dabf75a15f5e0ed168ef908ca33224a0cd0', 8, 3, 'userToken', '[]', 0, '2024-09-05 06:30:03', '2024-09-05 06:30:04', '2025-09-05 12:00:03'),
('6e4ff1a169235ee42c296da8c41862538bbe46363773e96efcdcf88785ccad5bebd94e9b8140f3e2', 11, 3, 'userToken', '[]', 0, '2024-09-05 06:55:22', '2024-09-05 06:55:22', '2025-09-05 12:25:22'),
('718f555cde432bcae44274e25dbd0e919d712fcf39cdaae70a5b5af2273b9b92bc3cc2975f54ffc9', 11, 3, 'userToken', '[]', 0, '2024-11-19 09:05:27', '2024-11-19 09:05:27', '2025-11-19 14:35:27'),
('79e2a75583b8fd8841fa161837ed9162a318a5aab4b47193625489c83e6a314f02d285a454719770', 8, 3, 'userToken', '[]', 0, '2024-12-23 11:32:26', '2024-12-23 11:32:26', '2025-12-23 17:02:26'),
('7c83b27c59a89d51348653ccc8872190422b887b9bb9afe403f7dbcb8ee92beebc8a3c06d3213f49', 3, 3, 'userToken', '[]', 0, '2024-08-16 13:04:45', '2024-08-16 13:04:45', '2025-08-16 18:34:45'),
('7e1b8902b9dc1760afc84f37e5bcfbabc4f17e045fa600d17fab8b8fc0059f5c34759788847db5df', 11, 3, 'userToken', '[]', 0, '2024-11-15 12:08:38', '2024-11-15 12:08:38', '2025-11-15 17:38:38'),
('7f76370ff9895974216866ff1830ce0f5d0485fbce661bd999d360490c5784fa68f916d7c0da8339', 12, 3, 'userToken', '[]', 0, '2024-09-12 12:05:58', '2024-09-12 12:05:59', '2025-09-12 17:35:58'),
('833697114a4bf9be41db6758a5d7f4fd7a89aa31eced6235d37450e2be576845427100ee6a3b9a4b', 13, 3, 'userToken', '[]', 0, '2024-10-10 12:08:56', '2024-10-10 12:08:57', '2025-10-10 17:38:56'),
('8ab6308d733466f6e0f480dfd8e2740e3f5ab63a7f228e5771438ca9272acea011def27b4ef94fc6', 4, 1, 'userToken', '[]', 0, '2024-08-16 08:55:39', '2024-08-16 08:55:39', '2025-08-16 14:25:39'),
('90d7f176ae2cb8411c1348e1016c2b259d23bb92b94223af9e1b11408b29eeaa95e88705e1465f14', 6, 3, 'userToken', '[]', 0, '2024-08-26 15:14:18', '2024-08-26 15:14:18', '2025-08-26 20:44:18'),
('95fa47820cff630a3869c7c8ae92ad9005014b4d3bc56aaadddfe7f06ba8bf857f42517c0ad3e146', 8, 3, 'userToken', '[]', 0, '2024-12-23 11:21:36', '2024-12-23 11:21:36', '2025-12-23 16:51:36'),
('9805cc803e99a6109163dc8b5bcedd044a2641a3857c1c3e668df99306402d85a2dc80272ce71727', 11, 3, 'userToken', '[]', 0, '2024-09-06 06:56:07', '2024-09-06 06:56:08', '2025-09-06 12:26:07'),
('9d0efd4b4cc7cab683e806ac7555a75d976500caa144a458acc744580c75cc6b3ec41b6a0354d58e', 13, 3, 'userToken', '[]', 0, '2025-01-10 08:15:39', '2025-01-10 08:15:40', '2026-01-10 13:45:39'),
('9e7aa72c5f58e6bcf7ee3f88e60aaafff9e482c942f8afefcf7499d951b55b2b9ae8be351c8274ac', 13, 3, 'userToken', '[]', 0, '2024-10-14 13:03:14', '2024-10-14 13:03:15', '2025-10-14 18:33:14'),
('a47d72b4122e8ee1f9cdd6019bdc8b4f06c45569120886ff188624a0e1310064b1beca77b6f1b27e', 10, 3, 'userToken', '[]', 0, '2024-09-04 14:10:10', '2024-09-04 14:10:10', '2025-09-04 19:40:10'),
('a5ecb87757dbd2fd33b5a2ad5c1f025fd8a48e475ff9ce8c57b43be597ee01cf7fd2fb3fea0023a6', 2, 1, 'userToken', '[]', 0, '2024-07-29 08:07:10', '2024-07-29 08:07:10', '2025-07-29 13:37:10'),
('a699bbf1e54a5b4431c0e413b414a511daf8037a88fc69aaff19730d69dcb5847798c69ce17de239', 7, 3, 'userToken', '[]', 0, '2024-08-26 15:15:59', '2024-08-26 15:15:59', '2025-08-26 20:45:59'),
('adcad77a3620cda8c0e6e9c223b0cc4ab8b950f8ad5fc799dc0ea132a699b9600d9011b76ca58b4f', 4, 3, 'userToken', '[]', 0, '2024-08-26 15:07:48', '2024-08-26 15:07:48', '2025-08-26 20:37:48'),
('adda0e9256a6d4319d66189583ad59b67d15b842b58adec4ea82affdb89ce80c91d5b3a92903c913', 3, 3, 'userToken', '[]', 0, '2024-08-16 11:10:11', '2024-08-16 11:10:11', '2025-08-16 16:40:11'),
('af3bf67f5ece0e36956365f5c78e997f7031c026de1b0cf644cb56ad9b353312d2accfd8e27d621c', 12, 3, 'userToken', '[]', 0, '2024-09-05 08:14:10', '2024-09-05 08:14:10', '2025-09-05 13:44:10'),
('b59b0d1316ade9cbf6a479c3b376f3606b6d3adc550be5bc8f15a771d618c31f73512260f9c2747a', 3, 1, 'userToken', '[]', 0, '2024-07-30 11:03:28', '2024-07-30 11:03:29', '2025-07-30 16:33:28'),
('bd95fc0dc548b17519921d8b22570c1258f1ef7edbe10cc0b083cc2014fb87bc45decc588d877760', 2, 3, 'userToken', '[]', 0, '2024-09-05 06:25:49', '2024-09-05 06:25:49', '2025-09-05 11:55:49'),
('bf449827cc9f13aa0a03f81c01f9a2dbcec559e3155ec25230c135ed7934371d73fd6b7fba040f6a', 3, 3, 'userToken', '[]', 0, '2024-08-16 09:56:31', '2024-08-16 09:56:31', '2025-08-16 15:26:31'),
('c437eb11fcf9a71ea56f81573bded81e6ad788ebd7d0efd871c18a77ebd51fc846feae53d47d7620', 17, 3, 'userToken', '[]', 0, '2024-09-23 14:36:25', '2024-09-23 14:36:25', '2025-09-23 20:06:25'),
('c46f0a6ed51ba7d5391ff155a15d18f052a0941ce53f80bd0ffc8ba655720cbfac8089e4a9b87e27', 3, 1, 'userToken', '[]', 0, '2024-08-16 09:51:53', '2024-08-16 09:51:53', '2025-08-16 15:21:53'),
('c8847e201bd447bd525585add77928713b536738293df58855e94779e41d084a928851e4301a7dc2', 4, 3, 'userToken', '[]', 0, '2024-08-16 13:16:51', '2024-08-16 13:16:51', '2025-08-16 18:46:51'),
('cae6b3fec00afdd4c114501f1c770317892cfa799612b691cd20c87d92282caa538ea43fe96df0d1', 8, 3, 'userToken', '[]', 0, '2024-09-04 13:12:43', '2024-09-04 13:12:44', '2025-09-04 18:42:43'),
('cec954493697067af9bb8247908f6ea7adb7cadf47f74595eab7f2fda3fcff6f52ed36af53b0130e', 4, 3, 'userToken', '[]', 0, '2024-08-16 12:55:00', '2024-08-16 12:55:00', '2025-08-16 18:25:00'),
('cf07d9fed8b3a9db97450a0ac0efc5e3b1d49f70e886584afe8a52f2c719f61f12ddc4f7c845f967', 3, 1, 'userToken', '[]', 0, '2024-07-30 11:08:59', '2024-07-30 11:08:59', '2025-07-30 16:38:59'),
('d2dacb31cc9ecf0f59d75fbb464d2ad6c8c4337a4c197e3208ff6640ef8f572b36a695b9b375ee98', 5, 3, 'userToken', '[]', 0, '2024-08-26 15:04:20', '2024-08-26 15:04:20', '2025-08-26 20:34:20'),
('d30f3d76816b3166f5961d9cadd87ad18bf646122e624cf4cf855f325cc8e92b2a5329d102f7fbd9', 4, 1, 'userToken', '[]', 0, '2024-08-16 08:49:53', '2024-08-16 08:49:53', '2025-08-16 14:19:53'),
('d50c792af16656c7eb5a2979428143dc3d1a8465d23919f2f4bf8e0f37a2fd3f31e6f06c74301157', 3, 3, 'userToken', '[]', 0, '2024-08-16 13:57:48', '2024-08-16 13:57:48', '2025-08-16 19:27:48'),
('d9b71c77e358ad4dc8d32cd8b0afa4ebfd1abd563527fa8dcb6ef9516b8e1eb80a01084530a7e148', 10, 3, 'userToken', '[]', 0, '2024-09-04 13:37:12', '2024-09-04 13:37:12', '2025-09-04 19:07:12'),
('de9b98694de894cc717cac32a8a1758633e72e727da96d7fa5442d2a6f37777e0169e10bba45cad7', 11, 3, 'userToken', '[]', 0, '2024-11-13 12:50:53', '2024-11-13 12:50:54', '2025-11-13 18:20:53'),
('e2585cce57de9fa79f664445150fb339bb80faf6ede266c7c757949c691827fc8872ee1001e7791a', 3, 1, 'userToken', '[]', 0, '2024-08-16 09:38:48', '2024-08-16 09:38:48', '2025-08-16 15:08:48'),
('e7783f562342bb4f8ca7c2e470bc061e479fb4e830c2fbc720568a3bb2d06a4aa87ae2d90ec46076', 13, 3, 'userToken', '[]', 0, '2024-09-09 13:34:13', '2024-09-09 13:34:15', '2025-09-09 19:04:13'),
('e85f3a76d4804137ecb4e234dc08b1882d9fa34334ed4a96877a75243b1adda3288f7261c4998733', 4, 3, 'userToken', '[]', 0, '2024-08-16 10:57:51', '2024-08-16 10:57:52', '2025-08-16 16:27:51'),
('ea10ca090c14866cf2fd52b72bf3a289b7ac09fd0febbf5a6ef5513552e6236550bc512367c968ff', 15, 3, 'userToken', '[]', 0, '2024-09-13 13:50:15', '2024-09-13 13:50:15', '2025-09-13 19:20:15'),
('ea2870aaa845a3d4995a7cb08330ea3b51892dac524ee6a037634a9d85ccdb9a7245fb1056bb6dd9', 12, 3, 'userToken', '[]', 0, '2024-09-10 13:58:52', '2024-09-10 13:58:52', '2025-09-10 19:28:52'),
('ea6658be96998f15e966ec0b4267e40bacd182c28c4ef9c467fa4c17d68e1dd77135842d21423775', 3, 1, 'userToken', '[]', 0, '2024-08-16 09:04:31', '2024-08-16 09:04:31', '2025-08-16 14:34:31'),
('f4bfdd3668e68edc17b8cf8a1e0e0f329dc22289fa553951cbbe9a8a3e6bd13ceff7ef84e571f04d', 12, 3, 'userToken', '[]', 0, '2024-09-13 12:11:21', '2024-09-13 12:11:21', '2025-09-13 17:41:21'),
('f52978bd8898f3cd30e02d411740a0fd9ddda2f29957088d173761d9612703fdb72ad8852d19bd9c', 3, 3, 'userToken', '[]', 0, '2024-08-16 11:12:05', '2024-08-16 11:12:05', '2025-08-16 16:42:05'),
('f8d642adad40d913bb672dc9dcac1eef8fd5535790ade3739d72e7479c4dd3b619b5e245e7b588c2', 17, 3, 'userToken', '[]', 0, '2024-09-23 14:45:26', '2024-09-23 14:45:26', '2025-09-23 20:15:26'),
('fd54e485c251c94561fe9f7d8446451c3ee4bb0eac1d9369a7331cd664ec0666f9a4ed0af898d420', 18, 3, 'userToken', '[]', 0, '2024-09-23 14:37:39', '2024-09-23 14:37:39', '2025-09-23 20:07:39');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_auth_codes`
--

CREATE TABLE `oauth_auth_codes` (
  `id` varchar(100) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `scopes` text DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_clients`
--

CREATE TABLE `oauth_clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `secret` varchar(100) DEFAULT NULL,
  `provider` varchar(191) DEFAULT NULL,
  `redirect` text NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `oauth_clients`
--

INSERT INTO `oauth_clients` (`id`, `user_id`, `name`, `secret`, `provider`, `redirect`, `personal_access_client`, `password_client`, `revoked`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Laravel Personal Access Client', 'AcFZSZAyWBjlnADp85WbPGniykRrCiaAB0foISDj', NULL, 'http://localhost', 1, 0, 0, '2024-07-29 08:04:08', '2024-07-29 08:04:08'),
(2, NULL, 'Laravel Password Grant Client', 'LOWQV9g2RvANqSWi1onMsB8kuVXUAjWBIbsmpjWF', 'users', 'http://localhost', 0, 1, 0, '2024-07-29 08:04:08', '2024-07-29 08:04:08'),
(3, NULL, 'Laravel Personal Access Client', 'ITSpKtkd64zYJ0lEJAdIOYxJJtT6eqgcOcYqcHxn', NULL, 'http://localhost', 1, 0, 0, '2024-08-16 09:56:12', '2024-08-16 09:56:12'),
(4, NULL, 'Laravel Password Grant Client', 'zlkcLiqLtWhcWDhZBMS9ffaNmg40LaHnqIbwiAbi', 'users', 'http://localhost', 0, 1, 0, '2024-08-16 09:56:12', '2024-08-16 09:56:12');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_personal_access_clients`
--

CREATE TABLE `oauth_personal_access_clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `oauth_personal_access_clients`
--

INSERT INTO `oauth_personal_access_clients` (`id`, `client_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2024-07-29 08:04:08', '2024-07-29 08:04:08'),
(2, 3, '2024-08-16 09:56:12', '2024-08-16 09:56:12');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_refresh_tokens`
--

CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) NOT NULL,
  `access_token_id` varchar(100) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) DEFAULT NULL,
  `slug` varchar(191) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(3, 'About Us', 'about-us', '<p><strong>Anpouedf<br />\r\n<em>oak;dljwad ad</em></strong></p>\r\n\r\n<ol>\r\n	<li><strong><em>&nbsp;apodjklaw;dplkad</em></strong></li>\r\n	<li><strong><em>wd</em></strong></li>\r\n	<li><strong><em>awd</em></strong></li>\r\n	<li><strong><em>awdwd</em></strong></li>\r\n</ol>', '2024-10-28 14:24:42', '2024-10-28 14:24:42'),
(4, 'contact Us', 'contact-us', '<p>contact Us<br />\r\n<strong>contact Us</strong></p>\r\n\r\n<p><strong>contact Us</strong></p>\r\n\r\n<p><strong>contact Us</strong></p>\r\n\r\n<blockquote>\r\n<p><strong>wadawdawd</strong></p>\r\n\r\n<table border=\"1\" cellpadding=\"1\" cellspacing=\"1\" style=\"width:500px\">\r\n	<tbody>\r\n		<tr>\r\n			<td>wdaw</td>\r\n			<td>dawd</td>\r\n		</tr>\r\n		<tr>\r\n			<td>daw</td>\r\n			<td>d</td>\r\n		</tr>\r\n		<tr>\r\n			<td>daw</td>\r\n			<td>daw</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p>&nbsp;</p>\r\n</blockquote>', '2024-10-28 14:26:36', '2024-10-28 14:26:36');

-- --------------------------------------------------------

--
-- Table structure for table `parent_exams`
--

CREATE TABLE `parent_exams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(191) DEFAULT NULL,
  `total_number` decimal(8,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parent_exams`
--

INSERT INTO `parent_exams` (`id`, `user_id`, `name`, `total_number`, `created_at`, `updated_at`) VALUES
(1, NULL, 'sohan maheta', 40.00, '2024-11-15 13:22:44', '2024-11-15 13:22:44'),
(2, NULL, 'mohan maheta', 50.00, '2024-11-15 13:23:18', '2024-11-15 13:23:18'),
(3, NULL, 'rohan maheta', 60.00, '2024-11-15 13:23:28', '2024-11-15 13:23:28');

-- --------------------------------------------------------

--
-- Table structure for table `parent_exams_students_subjects_markings`
--

CREATE TABLE `parent_exams_students_subjects_markings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_exam_id` bigint(20) UNSIGNED NOT NULL,
  `parent_kids_id` bigint(20) UNSIGNED NOT NULL,
  `subject_name` varchar(191) DEFAULT NULL,
  `number` decimal(8,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parent_exams_students_subjects_markings`
--

INSERT INTO `parent_exams_students_subjects_markings` (`id`, `parent_exam_id`, `parent_kids_id`, `subject_name`, `number`, `created_at`, `updated_at`) VALUES
(1, 3, 4, 'English', 55.00, '2024-11-15 13:58:00', '2024-11-15 14:00:07'),
(3, 2, 14, 'English', 69.00, '2024-11-15 14:01:39', '2024-11-15 14:36:06'),
(4, 1, 12, 'Gujarati', 34.00, '2024-11-15 14:27:55', '2024-11-15 14:27:55'),
(5, 2, 14, 'Kathoivad', 99.00, '2024-11-15 14:28:01', '2024-11-15 14:29:25');

-- --------------------------------------------------------

--
-- Table structure for table `parent_kids`
--

CREATE TABLE `parent_kids` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_name` varchar(191) NOT NULL,
  `division_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parent_kids`
--

INSERT INTO `parent_kids` (`id`, `student_name`, `division_id`, `user_id`, `created_at`, `updated_at`) VALUES
(3, 'golu sharma', 3, 4, '2024-08-16 11:02:45', '2024-08-16 11:02:45'),
(4, 'Rakesh Yadav', 3, 4, '2024-08-16 11:03:07', '2024-08-16 11:03:07'),
(11, 'roman one', 2, 11, '2024-09-05 08:11:26', '2024-09-05 08:11:26'),
(12, 'roman two', 2, 11, '2024-09-05 08:11:37', '2024-09-05 08:11:37'),
(13, 'roman three', 7, 11, '2024-09-05 08:11:44', '2024-09-05 08:11:44'),
(14, 'roman four', 10, 11, '2024-09-05 08:12:02', '2024-09-05 08:12:02'),
(15, 'aman cena', 1, 15, '2024-09-13 12:47:40', '2024-09-13 12:47:40'),
(16, 'beny cena', 2, 15, '2024-09-13 12:48:01', '2024-09-13 12:48:01'),
(17, 'cekhar cena', 3, 15, '2024-09-13 12:48:39', '2024-09-13 12:48:39'),
(18, 'makwana parth', 5, 13, '2024-10-28 12:04:11', '2024-10-28 12:04:11'),
(19, 'makwana nayan', 10, 13, '2024-10-28 12:04:11', '2024-10-28 12:04:11'),
(20, 'suresh meheata', 5, 13, '2024-11-19 09:27:00', '2024-11-19 09:27:00'),
(21, 'tarkh meheata', 5, 13, '2024-11-19 09:27:11', '2024-11-19 09:27:11'),
(22, 'rajesh khana', 5, 13, '2024-11-19 09:28:06', '2024-11-19 09:28:06');

-- --------------------------------------------------------

--
-- Table structure for table `parent_tutor_payment_details`
--

CREATE TABLE `parent_tutor_payment_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED DEFAULT NULL,
  `teaching_amount` decimal(10,2) DEFAULT NULL,
  `send_via` enum('online','cash') NOT NULL DEFAULT 'cash',
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tutor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `teaching_amount_status` enum('pending','paid') NOT NULL DEFAULT 'pending',
  `commission_amount` decimal(10,2) DEFAULT NULL,
  `commission_amount_status` enum('success','failure','pending') NOT NULL DEFAULT 'pending',
  `transaction_id` int(11) DEFAULT NULL,
  `api_response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`api_response`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parent_tutor_payment_details`
--

INSERT INTO `parent_tutor_payment_details` (`id`, `student_id`, `teaching_amount`, `send_via`, `parent_id`, `tutor_id`, `teaching_amount_status`, `commission_amount`, `commission_amount_status`, `transaction_id`, `api_response`, `created_at`, `updated_at`) VALUES
(1, NULL, 500.00, 'online', 11, 8, 'paid', 50.00, 'success', 12345, '{\"status\": \"success\", \"message\": \"Payment successful\"}', '2024-12-23 14:37:01', '2024-12-23 14:37:01'),
(2, NULL, 500.00, 'online', 11, 8, 'paid', 50.00, 'success', 12345, '{\"status\": \"success\", \"message\": \"Payment successful\"}', '2024-12-23 14:37:33', '2024-12-23 14:37:33');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `schools`
--

CREATE TABLE `schools` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(191) DEFAULT NULL,
  `country` varchar(191) DEFAULT NULL,
  `state` varchar(191) DEFAULT NULL,
  `city` varchar(191) DEFAULT NULL,
  `pincode` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schools`
--

INSERT INTO `schools` (`id`, `title`, `description`, `image`, `country`, `state`, `city`, `pincode`, `created_at`, `updated_at`) VALUES
(2, 'wda', 'adx', 'http://127.0.0.1:8000/SchoolImages/17232028268ec72d5436.jpg', 'India', 'Gujarat', 'ahmedabad', '380001', '2024-08-09 11:27:06', '2024-12-26 14:09:19'),
(3, 'scz1', 'wads ws1', 'http://127.0.0.1:8000/SchoolImages/172320283577ec7d1b2d.jpg', 'India', 'Gujarat', 'Amreli', '365601', '2024-08-09 11:27:15', '2024-08-23 13:21:33'),
(5, 'sad', 'qsa', 'http://127.0.0.1:8000/SchoolImages/17232057751c27693556.jpg', 'India', 'Gujarat', 'amreli', '365601', '2024-08-09 12:15:52', '2024-12-26 14:09:39'),
(7, 'admin', 'admin description', 'http://127.0.0.1:8000/SchoolImages/1724419328dbf709e4bb.png', 'India 1', 'Gujarat1', 'Amreli1', '36560102', '2024-08-23 13:22:08', '2024-08-23 13:22:08'),
(8, 'Nesciunt ut qui obc', 'Et nemo nihil quisqu', 'http://127.0.0.1:8000/SchoolImages/1735222146b25f98be51.png', 'Aut occaecat nostrum', 'Ad vero recusandae', 'Quasi nulla pariatur', '23424', '2024-12-26 14:09:06', '2024-12-26 14:09:06'),
(9, 'KK', 'bca', 'http://127.0.0.1:8000/SchoolImages/1735222265a98cb30061.jpg', 'India', 'Gujarat', 'rajkot', '340014', '2024-12-26 14:11:05', '2024-12-26 14:11:05'),
(10, 'pragana', 'secondary', 'http://127.0.0.1:8000/SchoolImages/173522241782117dbdfa.png', 'India', 'Gujarat', 'ahmedabad', '380001', '2024-12-26 14:13:37', '2024-12-26 14:13:37');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(191) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_tutor_weekly_routines`
--

CREATE TABLE `student_tutor_weekly_routines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tutor_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED DEFAULT NULL,
  `week` varchar(191) DEFAULT NULL,
  `subjects` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_tutor_weekly_routines`
--

INSERT INTO `student_tutor_weekly_routines` (`id`, `tutor_id`, `student_id`, `week`, `subjects`, `created_at`, `updated_at`) VALUES
(1, 8, 11, 'monday', 'math', '2024-10-18 11:39:28', '2024-10-18 11:39:28'),
(2, 12, 22, 'tuesday', 'hindi', '2024-11-19 10:04:24', '2024-11-19 10:04:24'),
(3, 12, 20, 'wednesday', 'science', '2024-11-20 10:04:24', '2024-11-20 10:04:24');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subject_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `subject_name`, `created_at`, `updated_at`) VALUES
(1, 'Hindi', '2024-07-29 06:50:43', '2024-07-29 06:50:43'),
(2, 'English', '2024-07-29 06:50:43', '2024-07-29 06:50:43'),
(3, 'Maths', '2024-07-29 06:50:43', '2024-07-29 06:50:43'),
(4, 'Physics', '2024-07-29 06:50:43', '2024-07-29 06:50:43'),
(5, 'Chemistry', '2024-07-29 06:50:43', '2024-07-29 06:50:43'),
(6, 'Biology', '2024-07-29 06:50:43', '2024-07-29 06:50:43'),
(7, 'Sanskrit', '2024-07-29 06:50:43', '2024-07-29 06:50:43');

-- --------------------------------------------------------

--
-- Table structure for table `tutor_classes`
--

CREATE TABLE `tutor_classes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `division_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tutor_classes`
--

INSERT INTO `tutor_classes` (`id`, `user_id`, `division_id`, `created_at`, `updated_at`) VALUES
(7, 3, 5, NULL, NULL),
(8, 3, 6, NULL, NULL),
(9, 3, 7, NULL, NULL),
(13, 2, 4, NULL, NULL),
(14, 2, 3, NULL, NULL),
(15, 2, 2, NULL, NULL),
(16, 8, 8, NULL, NULL),
(17, 8, 9, NULL, NULL),
(18, 8, 5, NULL, NULL),
(19, 8, 4, NULL, NULL),
(29, 12, 7, '2024-09-12 13:27:51', '2024-09-12 13:27:51'),
(30, 12, 8, '2024-09-12 13:31:51', '2024-09-12 13:31:51'),
(31, 12, 9, '2024-09-12 13:34:16', '2024-09-12 13:34:16'),
(32, 12, 10, '2024-09-12 13:36:54', '2024-09-12 13:36:54'),
(34, 12, 2, '2024-09-12 13:43:02', '2024-09-12 13:43:02'),
(35, 12, 1, '2024-09-12 13:53:20', '2024-09-12 13:53:20');

-- --------------------------------------------------------

--
-- Table structure for table `tutor_division_charges`
--

CREATE TABLE `tutor_division_charges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tutor_id` bigint(20) UNSIGNED NOT NULL,
  `division_id` bigint(20) UNSIGNED NOT NULL,
  `half_hour_charge` decimal(8,2) DEFAULT NULL,
  `full_hour_charge` decimal(8,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tutor_division_charges`
--

INSERT INTO `tutor_division_charges` (`id`, `tutor_id`, `division_id`, `half_hour_charge`, `full_hour_charge`, `created_at`, `updated_at`) VALUES
(1, 12, 2, 50.00, 100.00, '2024-10-18 09:25:19', '2024-10-18 09:25:19'),
(2, 12, 3, 1991.00, 3991.00, '2024-10-18 09:29:10', '2024-10-18 09:39:54'),
(3, 12, 4, 10.00, 20.00, '2024-10-18 09:29:28', '2024-10-18 09:29:28'),
(4, 12, 5, 19.00, 39.00, '2024-10-18 09:40:42', '2024-10-18 09:42:30'),
(5, 8, 3, 10.00, 20.00, '2024-11-13 13:26:35', '2024-11-13 13:26:35'),
(6, 8, 6, 20.00, 30.00, '2024-11-13 13:26:35', '2024-11-13 13:26:35');

-- --------------------------------------------------------

--
-- Table structure for table `tutor_parent_kid_sessions`
--

CREATE TABLE `tutor_parent_kid_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_kid_id` bigint(20) UNSIGNED NOT NULL,
  `tutor_id` bigint(20) UNSIGNED NOT NULL,
  `monthly_fee` decimal(8,2) DEFAULT NULL,
  `coaching_timing` varchar(191) DEFAULT NULL,
  `monthly_payout_date` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tutor_parent_kid_sessions`
--

INSERT INTO `tutor_parent_kid_sessions` (`id`, `parent_kid_id`, `tutor_id`, `monthly_fee`, `coaching_timing`, `monthly_payout_date`, `created_at`, `updated_at`) VALUES
(1, 4, 8, 300.00, '10:30 to 11:30', '10/01/25', '2024-12-23 11:33:04', '2024-12-23 11:33:04'),
(2, 4, 8, 400.00, '11:30 to 12:30', '12/01/25', '2024-12-23 11:34:31', '2024-12-23 11:34:31');

-- --------------------------------------------------------

--
-- Table structure for table `tutor_proposals`
--

CREATE TABLE `tutor_proposals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED NOT NULL,
  `tutor_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('request_to_hire','accepted_by_tutor','rejected_by_tutor','approve_by_parent') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tutor_proposals`
--

INSERT INTO `tutor_proposals` (`id`, `parent_id`, `tutor_id`, `status`, `created_at`, `updated_at`) VALUES
(13, 13, 12, 'request_to_hire', '2024-10-28 10:10:28', '2024-10-28 10:15:19'),
(14, 14, 8, 'accepted_by_tutor', '2024-10-28 09:54:56', '2024-10-28 09:54:56'),
(15, 15, 2, 'approve_by_parent', '2024-10-28 09:54:56', '2024-10-28 09:54:56'),
(16, 13, 8, 'rejected_by_tutor', '2024-10-28 09:54:56', '2024-10-28 09:54:56'),
(18, 13, 12, 'request_to_hire', '2024-10-28 09:55:51', '2024-10-28 10:15:19'),
(19, 13, 12, 'request_to_hire', '2024-10-28 11:06:29', '2025-01-16 15:01:03'),
(20, 13, 12, 'request_to_hire', '2024-10-28 11:04:59', '2025-01-16 15:01:03');

-- --------------------------------------------------------

--
-- Table structure for table `tutor_proposal_kids`
--

CREATE TABLE `tutor_proposal_kids` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tutor_proposal_id` bigint(20) UNSIGNED NOT NULL,
  `accepted` enum('YES','NO') DEFAULT 'NO',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tutor_subjects`
--

CREATE TABLE `tutor_subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `division_id` bigint(20) UNSIGNED DEFAULT NULL,
  `expertise` enum('YES','NO') NOT NULL DEFAULT 'NO',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tutor_subjects`
--

INSERT INTO `tutor_subjects` (`id`, `user_id`, `subject_id`, `division_id`, `expertise`, `created_at`, `updated_at`) VALUES
(4, 3, 3, 1, 'NO', NULL, NULL),
(5, 3, 7, 2, 'NO', NULL, NULL),
(6, 3, 4, 3, 'NO', NULL, NULL),
(7, 3, 3, 2, 'NO', NULL, NULL),
(8, 3, 7, 6, 'NO', NULL, NULL),
(9, 3, 4, 1, 'NO', NULL, NULL),
(13, 2, 6, 1, 'NO', NULL, NULL),
(14, 2, 2, 1, 'NO', NULL, NULL),
(15, 2, 1, 1, 'NO', NULL, NULL),
(16, 2, 7, 2, 'NO', NULL, NULL),
(17, 8, 5, 5, 'NO', NULL, NULL),
(18, 8, 6, 5, 'NO', NULL, NULL),
(19, 8, 7, 5, 'NO', NULL, NULL),
(20, 8, 3, 5, 'NO', NULL, NULL),
(35, 12, 3, 7, 'YES', '2024-09-12 13:27:51', '2024-09-12 13:27:51'),
(36, 12, 4, 7, 'YES', '2024-09-12 13:29:10', '2024-09-12 13:29:10'),
(37, 12, 5, 7, 'YES', '2024-09-12 13:29:53', '2024-09-12 13:29:53'),
(38, 12, 5, 8, 'YES', '2024-09-12 13:33:59', '2024-09-12 13:33:59'),
(39, 12, 6, 8, 'YES', '2024-09-12 13:34:07', '2024-09-12 13:34:07'),
(40, 12, 6, 9, 'YES', '2024-09-12 13:34:16', '2024-09-12 13:34:16'),
(41, 12, 1, 10, 'NO', '2024-09-12 13:37:08', '2024-09-12 13:37:08'),
(42, 12, 2, 10, 'NO', '2024-09-12 13:37:14', '2024-09-12 13:37:14'),
(43, 12, 1, 2, 'NO', '2024-09-12 13:57:51', '2024-09-12 13:57:51'),
(44, 12, 2, 2, 'NO', '2024-09-12 13:58:05', '2024-09-12 13:58:05'),
(45, 12, 3, 2, 'NO', '2024-09-12 14:16:49', '2024-09-12 14:16:49'),
(46, 12, 4, 2, 'NO', '2024-09-12 14:16:53', '2024-09-12 14:16:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('admin','parent','tutor') DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `email_otp` varchar(191) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `type`, `name`, `email`, `email_otp`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'admin', 'admin', 'admin@swan.com', NULL, NULL, '$2y$10$b/n5PbFHSTXh6HETubNjeuCZJhSACBQADunr.Wz62B1rw4y3I2qHG', NULL, '2024-07-15 09:19:37', '2024-08-06 09:26:04', NULL),
(2, 'tutor', 'Tutor Boss', 'tutor@gmail.com', '575320', NULL, '$2y$10$wPyw9FrGBllHQ72Ul5NTh.PkyTF7YVb1q54t6kAbLac0PVGaYcuiC', NULL, '2024-07-29 06:54:27', '2024-07-29 06:54:27', NULL),
(3, 'tutor', 'paresh vaghela', 'paresh@gmail.com', '954051', NULL, '$2y$10$tQ24pwSu/PbC.wicAGpYI.X3a9Zo71xpl5C2.DtCVv20rtM9nX4NK', NULL, '2024-07-30 11:02:56', '2024-08-16 13:59:57', NULL),
(4, 'parent', 'gopal makwana', 'gopal@gmail.com', '559798', NULL, '$2y$10$Z6/jAs.H7BDWJg6M05sx9eSN1igoIwku59/9RXf5VCzem9uxnPxsm', NULL, '2024-08-16 08:49:12', '2024-08-16 13:43:07', NULL),
(8, 'tutor', 'rock', 'rock@gmail.com', '723742', NULL, '$2y$10$qN/avl.0whtsACNeBYZ00.3eWhaxn4xz4tZ.H0lzlnBpOI4PIP9GO', NULL, '2024-09-04 13:12:21', '2024-09-04 13:12:21', NULL),
(11, 'parent', 'roman', 'roman@gmail.com', '217841', NULL, '$2y$10$8yY4f7151eXsRR3Qn1c.p.LL4LwoBxmBhOL9ySAQJlKeyTV66NY.u', NULL, '2024-09-05 06:55:06', '2024-09-05 06:55:06', NULL),
(12, 'tutor', 'brock lasnar', 'brock@gmail.com', '460767', NULL, '$2y$10$ddyf0b2xyTw2lfTxiygoX.GwH83HJJguzQarM3Pxhd506bkDjHXKq', NULL, '2024-09-05 08:13:54', '2024-10-10 11:11:53', NULL),
(13, 'parent', 'rohan', 'rohan@gmail.com', '827180', NULL, '$2y$10$ftR5QvEL1.WSj0CZGaYoTe7sR1zanay4P6kmim4ni2pExqgnXnBpO', NULL, '2024-09-09 13:33:31', '2024-09-09 13:33:31', NULL),
(14, 'parent', 'pritma', 'quantumitinnovation@gmail.com', '219786', NULL, '$2y$10$qCtsgxNlfitymJdH7HOhmel0cpNB/mwhdA0pg.ZChUaYZAN2JlSQ2', NULL, '2024-09-09 13:50:32', '2024-09-09 14:11:19', NULL),
(15, 'parent', 'john', 'pritamphp.quantumitinnovation@gmail.com', '448134', NULL, '$2y$10$eUSDZN5X8z9TdCS7/ISAcevBZWo4L7h0UMm169.ZYcel01TRuKHyi', NULL, '2024-09-13 12:42:48', '2024-09-13 12:42:48', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `identification_id` varchar(191) DEFAULT NULL,
  `mobile_number` varchar(191) DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `state` varchar(191) DEFAULT NULL,
  `city` varchar(191) DEFAULT NULL,
  `pincode` varchar(191) DEFAULT NULL,
  `full_address` text DEFAULT NULL,
  `photo` varchar(191) DEFAULT NULL,
  `avatar_image` varchar(191) DEFAULT NULL,
  `upi_id` varchar(191) DEFAULT NULL,
  `upi_number` varchar(191) DEFAULT NULL,
  `firebase_token` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`id`, `user_id`, `identification_id`, `mobile_number`, `gender`, `state`, `city`, `pincode`, `full_address`, `photo`, `avatar_image`, `upi_id`, `upi_number`, `firebase_token`, `created_at`, `updated_at`) VALUES
(3, 3, NULL, '9090909090', NULL, 'Up', 'lakhanau', '805644', 'goragav maruti four-way', 'http://127.0.0.1:8000/userphoto/image/1723816848a0c3cfe93b.jpg', NULL, NULL, NULL, NULL, '2024-07-30 11:08:32', '2024-08-16 14:00:48'),
(4, 4, NULL, '5656565656', NULL, 'andhapadesh', 'liyan', '6767564', '56 market side top house', 'http://127.0.0.1:8000/userphoto/image/17238164937b013d35ba.jpg', NULL, NULL, NULL, NULL, '2024-08-16 11:01:29', '2024-08-16 13:54:53'),
(22, 8, 'TUT0409202403', '1334567891', NULL, 'gp', 'damouai', '805644', 'rajakot', 'http://127.0.0.1:8000/userphoto/image/1725459220dce8d341e2.jpg', NULL, NULL, NULL, NULL, '2024-09-04 14:13:40', '2024-09-04 14:13:40'),
(23, 2, 'TUT0509202401', '1534567891', NULL, 'gp', 'tutor nager', '805644', 'bhopal', 'http://127.0.0.1:8000/userphoto/image/1725517619dfdf84622e.jpg', NULL, NULL, NULL, NULL, '2024-09-05 06:26:59', '2024-09-05 06:26:59'),
(24, 11, 'PAR0509202402', '8734567891', NULL, 'romanji', 'roamn nager', '805644', 'samuo', 'http://127.0.0.1:8000/userphoto/image/17255194680a4fd5fc56.jpg', NULL, NULL, NULL, NULL, '2024-09-05 06:57:48', '2024-09-05 06:57:48'),
(26, 12, 'TUT0509202402', '9090909090', 'male', 'new york', 'supex city', '805644', 'rakhi gali supex city,newyork', 'http://127.0.0.1:8000/userphoto/image/17255244171fe8c18951.jpg', 'http://localhost:8000/user_avatar_image/image/172855881810665f3271.jpg', NULL, NULL, NULL, '2024-09-05 08:20:17', '2024-10-10 11:13:38'),
(27, 13, 'PAR02', '9939927757', 'male', 'gujarat', 'gavadaka', '878746', 'gujarat,gavadaka 56673', 'http://127.0.0.1:8000/userphoto/image/1725889071c75af09f86.jpg', NULL, '25', '23142', 'qiuwkdj', '2024-09-09 13:37:51', '2024-10-14 13:15:57'),
(28, 15, 'PAR02', '9094567891', NULL, 'us', 'new york', '878747', 'new york,us,878741', 'http://127.0.0.1:8000/userphoto/image/1726231570ed646e5f83.jpg', NULL, NULL, NULL, NULL, '2024-09-13 12:46:10', '2024-09-13 12:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `user_videos`
--

CREATE TABLE `user_videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `video_id` bigint(20) UNSIGNED NOT NULL,
  `is_watched` enum('watched','notwatched') NOT NULL DEFAULT 'notwatched',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `video_file_path` varchar(191) DEFAULT NULL,
  `video_link` varchar(191) DEFAULT NULL,
  `is_watched` enum('watched','notwatched') NOT NULL DEFAULT 'notwatched',
  `user_type` enum('parent','tutor','guest') DEFAULT NULL,
  `thumbnail_image` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `title`, `description`, `video_file_path`, `video_link`, `is_watched`, `user_type`, `thumbnail_image`, `created_at`, `updated_at`) VALUES
(2, 'Max', 'wadw sfawd', 'http://127.0.0.1:8000/Videos/1722937872340f71a4ab.mp4', '', 'notwatched', 'guest', '', '2024-08-06 09:51:12', '2024-08-23 12:33:42'),
(4, 'pritam', 'wadac asads', '', 'https://www.w3schools.com/tags/movie.mp4', 'watched', 'tutor', 'http://127.0.0.1:8000/Thumbnails/1723119234ac5a4734be.jpg', '2024-08-08 12:13:54', '2024-10-10 11:50:37'),
(5, 'dwwd wda', 'qwd', 'http://127.0.0.1:8000/Videos/1724416645fae56e8583.mp4', '', 'notwatched', 'guest', 'http://127.0.0.1:8000/Thumbnails/172441664513caf5b58a.png', '2024-08-23 12:37:25', '2024-08-23 12:37:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `avatars`
--
ALTER TABLE `avatars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `configurations`
--
ALTER TABLE `configurations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `divisions`
--
ALTER TABLE `divisions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `features`
--
ALTER TABLE `features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_sliders`
--
ALTER TABLE `home_sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `manage_notifications`
--
ALTER TABLE `manage_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `manage_notifications_from_user_id_foreign` (`from_user_id`),
  ADD KEY `manage_notifications_to_user_id_foreign` (`to_user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `oauth_access_tokens`
--
ALTER TABLE `oauth_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_access_tokens_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_auth_codes`
--
ALTER TABLE `oauth_auth_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_auth_codes_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_clients_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `oauth_refresh_tokens`
--
ALTER TABLE `oauth_refresh_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parent_exams`
--
ALTER TABLE `parent_exams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_exams_user_id_foreign` (`user_id`);

--
-- Indexes for table `parent_exams_students_subjects_markings`
--
ALTER TABLE `parent_exams_students_subjects_markings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_exams_students_subjects_markings_parent_exam_id_foreign` (`parent_exam_id`),
  ADD KEY `parent_exams_students_subjects_markings_parent_kids_id_foreign` (`parent_kids_id`);

--
-- Indexes for table `parent_kids`
--
ALTER TABLE `parent_kids`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_kids_division_id_foreign` (`division_id`),
  ADD KEY `parent_kids_user_id_foreign` (`user_id`);

--
-- Indexes for table `parent_tutor_payment_details`
--
ALTER TABLE `parent_tutor_payment_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_tutor_payment_details_parent_id_foreign` (`parent_id`),
  ADD KEY `parent_tutor_payment_details_tutor_id_foreign` (`tutor_id`),
  ADD KEY `parent_tutor_payment_details_student_id_foreign` (`student_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `schools`
--
ALTER TABLE `schools`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `student_tutor_weekly_routines`
--
ALTER TABLE `student_tutor_weekly_routines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_tutor_weekly_routines_student_id_foreign` (`student_id`),
  ADD KEY `student_tutor_weekly_routines_tutor_id_foreign` (`tutor_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tutor_classes`
--
ALTER TABLE `tutor_classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tutor_classes_user_id_foreign` (`user_id`),
  ADD KEY `tutor_classes_division_id_foreign` (`division_id`);

--
-- Indexes for table `tutor_division_charges`
--
ALTER TABLE `tutor_division_charges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tutor_division_charges_tutor_id_foreign` (`tutor_id`),
  ADD KEY `tutor_division_charges_division_id_foreign` (`division_id`);

--
-- Indexes for table `tutor_parent_kid_sessions`
--
ALTER TABLE `tutor_parent_kid_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tutor_parent_kid_sessions_parent_kid_id_foreign` (`parent_kid_id`),
  ADD KEY `tutor_parent_kid_sessions_tutor_id_foreign` (`tutor_id`);

--
-- Indexes for table `tutor_proposals`
--
ALTER TABLE `tutor_proposals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tutor_proposals_parent_id_foreign` (`parent_id`),
  ADD KEY `tutor_proposals_tutor_id_foreign` (`tutor_id`);

--
-- Indexes for table `tutor_proposal_kids`
--
ALTER TABLE `tutor_proposal_kids`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tutor_proposal_kids_tutor_proposal_id_foreign` (`tutor_proposal_id`);

--
-- Indexes for table `tutor_subjects`
--
ALTER TABLE `tutor_subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tutor_subjects_user_id_foreign` (`user_id`),
  ADD KEY `tutor_subjects_subject_id_foreign` (`subject_id`),
  ADD KEY `tutor_subjects_division_id_foreign` (`division_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_details`
--
ALTER TABLE `user_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_details_user_id_foreign` (`user_id`);

--
-- Indexes for table `user_videos`
--
ALTER TABLE `user_videos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_videos_user_id_foreign` (`user_id`),
  ADD KEY `user_videos_video_id_foreign` (`video_id`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `avatars`
--
ALTER TABLE `avatars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `configurations`
--
ALTER TABLE `configurations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `divisions`
--
ALTER TABLE `divisions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `features`
--
ALTER TABLE `features`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `home_sliders`
--
ALTER TABLE `home_sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `manage_notifications`
--
ALTER TABLE `manage_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `parent_exams`
--
ALTER TABLE `parent_exams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `parent_exams_students_subjects_markings`
--
ALTER TABLE `parent_exams_students_subjects_markings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `parent_kids`
--
ALTER TABLE `parent_kids`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `parent_tutor_payment_details`
--
ALTER TABLE `parent_tutor_payment_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `schools`
--
ALTER TABLE `schools`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `student_tutor_weekly_routines`
--
ALTER TABLE `student_tutor_weekly_routines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tutor_classes`
--
ALTER TABLE `tutor_classes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `tutor_division_charges`
--
ALTER TABLE `tutor_division_charges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tutor_parent_kid_sessions`
--
ALTER TABLE `tutor_parent_kid_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tutor_proposals`
--
ALTER TABLE `tutor_proposals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tutor_proposal_kids`
--
ALTER TABLE `tutor_proposal_kids`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tutor_subjects`
--
ALTER TABLE `tutor_subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `user_details`
--
ALTER TABLE `user_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `user_videos`
--
ALTER TABLE `user_videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `manage_notifications`
--
ALTER TABLE `manage_notifications`
  ADD CONSTRAINT `manage_notifications_from_user_id_foreign` FOREIGN KEY (`from_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `manage_notifications_to_user_id_foreign` FOREIGN KEY (`to_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `parent_exams`
--
ALTER TABLE `parent_exams`
  ADD CONSTRAINT `parent_exams_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `parent_exams_students_subjects_markings`
--
ALTER TABLE `parent_exams_students_subjects_markings`
  ADD CONSTRAINT `parent_exams_students_subjects_markings_parent_exam_id_foreign` FOREIGN KEY (`parent_exam_id`) REFERENCES `parent_exams` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `parent_exams_students_subjects_markings_parent_kids_id_foreign` FOREIGN KEY (`parent_kids_id`) REFERENCES `parent_kids` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `parent_kids`
--
ALTER TABLE `parent_kids`
  ADD CONSTRAINT `parent_kids_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `parent_kids_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `user_details` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `parent_tutor_payment_details`
--
ALTER TABLE `parent_tutor_payment_details`
  ADD CONSTRAINT `parent_tutor_payment_details_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `parent_tutor_payment_details_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `parent_kids` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `parent_tutor_payment_details_tutor_id_foreign` FOREIGN KEY (`tutor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_tutor_weekly_routines`
--
ALTER TABLE `student_tutor_weekly_routines`
  ADD CONSTRAINT `student_tutor_weekly_routines_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `parent_kids` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `student_tutor_weekly_routines_tutor_id_foreign` FOREIGN KEY (`tutor_id`) REFERENCES `user_details` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `tutor_classes`
--
ALTER TABLE `tutor_classes`
  ADD CONSTRAINT `tutor_classes_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tutor_classes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `user_details` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `tutor_division_charges`
--
ALTER TABLE `tutor_division_charges`
  ADD CONSTRAINT `tutor_division_charges_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tutor_division_charges_tutor_id_foreign` FOREIGN KEY (`tutor_id`) REFERENCES `user_details` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `tutor_parent_kid_sessions`
--
ALTER TABLE `tutor_parent_kid_sessions`
  ADD CONSTRAINT `tutor_parent_kid_sessions_parent_kid_id_foreign` FOREIGN KEY (`parent_kid_id`) REFERENCES `parent_kids` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tutor_parent_kid_sessions_tutor_id_foreign` FOREIGN KEY (`tutor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tutor_proposals`
--
ALTER TABLE `tutor_proposals`
  ADD CONSTRAINT `tutor_proposals_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tutor_proposals_tutor_id_foreign` FOREIGN KEY (`tutor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tutor_proposal_kids`
--
ALTER TABLE `tutor_proposal_kids`
  ADD CONSTRAINT `tutor_proposal_kids_tutor_proposal_id_foreign` FOREIGN KEY (`tutor_proposal_id`) REFERENCES `tutor_proposals` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tutor_subjects`
--
ALTER TABLE `tutor_subjects`
  ADD CONSTRAINT `tutor_subjects_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tutor_subjects_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tutor_subjects_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `user_details` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_details`
--
ALTER TABLE `user_details`
  ADD CONSTRAINT `user_details_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_videos`
--
ALTER TABLE `user_videos`
  ADD CONSTRAINT `user_videos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_videos_video_id_foreign` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
