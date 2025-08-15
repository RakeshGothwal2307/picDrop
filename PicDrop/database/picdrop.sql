-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 06, 2025 at 05:26 AM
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
-- Database: `picdrop`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `address` text NOT NULL,
  `house_detail` varchar(255) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `phone_code` varchar(10) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `use_my_number` tinyint(1) NOT NULL DEFAULT 0,
  `label` enum('home','shop','other') NOT NULL DEFAULT 'home',
  `latitude` varchar(255) DEFAULT NULL,
  `longitude` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `firstname` varchar(255) DEFAULT NULL,
  `lastname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `phone` bigint(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `firstname`, `lastname`, `email`, `email_verified_at`, `password`, `image`, `phone`, `address`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Aniket', 'Kumar', 'picdrop@admin.com', NULL, '$2y$12$cEThNTpUD4bXMkqc5H8Jv.FcR/egrZeia0ipBAOgZ0iFIAGzEpSJO', '777524.jpg', 9980099800, 'Road No. 1, Near GVK One Mall, Telangana, Hyderabad, 500034', NULL, '2025-03-27 01:07:46', '2025-08-04 11:47:12');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mail_settings`
--

CREATE TABLE `mail_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mail_transport` varchar(255) DEFAULT NULL,
  `mail_host` varchar(255) DEFAULT NULL,
  `mail_port` varchar(255) DEFAULT NULL,
  `mail_username` varchar(255) DEFAULT NULL,
  `mail_password` varchar(255) DEFAULT NULL,
  `mail_encryption` varchar(255) DEFAULT NULL,
  `mail_from` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mail_settings`
--

INSERT INTO `mail_settings` (`id`, `mail_transport`, `mail_host`, `mail_port`, `mail_username`, `mail_password`, `mail_encryption`, `mail_from`, `created_at`, `updated_at`) VALUES
(1, 'smtp', 'smtp.gmail.com', '587', 'rahulkanodia650@gmail.com', 'xwsgkgzduomuwnzu', 'tls', 'info@admin.com', '2025-03-27 01:07:46', '2025-03-27 01:58:24');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(23, '0001_01_01_000000_create_users_table', 1),
(24, '0001_01_01_000001_create_cache_table', 1),
(25, '0001_01_01_000002_create_jobs_table', 1),
(26, '2014_10_12_100000_create_password_resets_table', 1),
(27, '2024_09_26_152026_create_admins_table', 1),
(28, '2024_09_26_152850_create_settings_table', 1),
(31, '2025_03_22_053833_create_contact_us_table', 1),
(33, '2025_03_23_130916_create_personal_access_tokens_table', 1),
(34, '2025_03_27_063027_create_mail_settings_table', 1),
(35, '2025_03_27_124056_create_services_table', 2),
(36, '2025_03_28_091456_create_pages_table', 3),
(37, '2025_04_10_103357_create_notifications_table', 4),
(38, '2025_08_05_175310_create_addresses_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `name`, `content`, `created_at`, `updated_at`) VALUES
(1, 'FAQs', '[{\"que\":\"What services does PicDrop offer?\",\"ans\":\"PicDrop provides quick and efficient local transport and delivery services using two- and three-wheelers\\u2014perfect for sending goods, parcels, or documents across town.\"},{\"que\":\"Is PicDrop available in my city?\",\"ans\":\"PicDrop is expanding fast! Check our app or website to see if we operate in your city or locality.\"},{\"que\":\"Can I schedule a delivery in advance with PicDrop?\",\"ans\":\"Yes, you can pre-book your deliveries with PicDrop and choose the pickup time that suits you best.\"},{\"que\":\"Do I need to create an account to use PicDrop?\",\"ans\":\"No account is needed for one-time bookings. But creating an account lets you track deliveries, save addresses, and get faster service.\"},{\"que\":\"How will I know the status of my delivery?\",\"ans\":\"With PicDrop, you\\u2019ll get real-time tracking updates and instant notifications via SMS or in-app alerts.\"}]', '2025-03-28 09:51:07', '2025-08-05 12:40:28'),
(2, 'Help', '<p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\">Welcome to Woye! These Terms and Conditions (\"Terms\") govern your use of the Woye website and mobile application (collectively, the \"Services\"). By accessing or using our Services, you agree to comply with these Terms. If you do not agree with these Terms, you must not use our Services.</p><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">1. Acceptance of Terms</span></p><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\">By using our Services, you confirm that you are at least [18] years old, or the legal age of majority in your jurisdiction. If you are using the Services on behalf of an organization, you represent that you have the authority to bind that organization to these Terms.</p><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">2. Use of Services</span></p><ul style=\"font-family: Gilroy; padding: 0px 0px 0px 2rem; margin-right: 0px; margin-left: 0px; list-style: none; color: rgb(33, 37, 41); font-size: 15px;\"><li style=\"padding: 0px; margin: 0px;\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">License:</span>&nbsp;Woye grants you a limited, non-exclusive, non-transferable license to access and use the Services for personal, non-commercial purposes.</li><li style=\"padding: 0px; margin: 0px;\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">Prohibited Activities:</span>&nbsp;You agree not to engage in any of the following:<ul style=\"padding: 0px 0px 0px 2rem; margin-right: 0px; margin-left: 0px; list-style: none;\"><li style=\"padding: 0px; margin: 0px;\">Violate any applicable laws or regulations.</li><li style=\"padding: 0px; margin: 0px;\">Use the Services for illegal, harmful, or fraudulent activities.</li><li style=\"padding: 0px; margin: 0px;\">Distribute viruses or harmful code.</li><li style=\"padding: 0px; margin: 0px;\">Attempt to reverse engineer, decompile, or otherwise manipulate the Services.</li><li style=\"padding: 0px; margin: 0px;\">Impersonate any person or entity or mislead others about your affiliation with Woye.</li></ul></li></ul><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">3. Account Registration</span></p><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\">To access certain features of our Services, you may need to create an account. When you register, you agree to provide accurate and complete information. You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account.</p><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">4. Payment and Transactions</span></p><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\">Certain features of the Services may require payments. If you make any purchases or transactions, you agree to provide valid payment information. You acknowledge and agree that we may process payments using third-party payment processors, and that all payments are subject to the payment processor’s terms and conditions.</p><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">5. Privacy Policy</span></p><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\">By using our Services, you consent to the collection, use, and disclosure of your information as described in our&nbsp;<a rel=\"noopener\" href=\"https://urlsdemo.online/woy/admin/pages#\" style=\"padding: 0px; margin: 0px; color: rgb(0, 123, 255);\">Privacy&nbsp;Policy</a>.</p><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">6. Intellectual Property</span></p><ul style=\"font-family: Gilroy; padding: 0px 0px 0px 2rem; margin-right: 0px; margin-left: 0px; list-style: none; color: rgb(33, 37, 41); font-size: 15px;\"><li style=\"padding: 0px; margin: 0px;\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">Ownership:</span>&nbsp;All content, logos, trademarks, and intellectual property within the Services are owned by Woye or our licensors. You are granted no rights to these materials except for the limited license to use the Services.</li><li style=\"padding: 0px; margin: 0px;\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">User-Generated Content:</span>&nbsp;If you submit any content to the Services, including reviews, comments, or feedback, you grant Woye a perpetual, royalty-free license to use, display, and distribute that content.</li></ul><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">7. Termination</span></p><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\">Woye may suspend or terminate your access to the Services at any time for any reason, including if you violate these Terms. Upon termination, you must immediately cease using the Services and any related content.</p><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">8. Disclaimers and Limitation of Liability</span></p><ul style=\"font-family: Gilroy; padding: 0px 0px 0px 2rem; margin-right: 0px; margin-left: 0px; list-style: none; color: rgb(33, 37, 41); font-size: 15px;\"><li style=\"padding: 0px; margin: 0px;\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">Disclaimers:</span>&nbsp;The Services are provided \"as is\" without warranties of any kind, either express or implied. We do not guarantee that the Services will be uninterrupted or error-free.</li><li style=\"padding: 0px; margin: 0px;\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">Limitation of Liability:</span>&nbsp;To the fullest extent permitted by law, Woye is not liable for any indirect, incidental, special, or consequential damages arising from your use or inability to use the Services, even if we have been advised of the possibility of such damages.</li></ul><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">9. Indemnification</span></p><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\">You agree to indemnify and hold Woye, its affiliates, officers, directors, employees, and agents harmless from any claims, damages, losses, and expenses arising out of your use of the Services or your violation of these Terms.</p><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">10. Governing Law and Dispute Resolution</span></p><ul style=\"font-family: Gilroy; padding: 0px 0px 0px 2rem; margin-right: 0px; margin-left: 0px; list-style: none; color: rgb(33, 37, 41); font-size: 15px;\"><li style=\"padding: 0px; margin: 0px;\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">Governing Law:</span>&nbsp;These Terms are governed by and construed in accordance with the laws of [Insert Jurisdiction], without regard to its conflict of law principles.</li><li style=\"padding: 0px; margin: 0px;\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">Dispute Resolution:</span>&nbsp;Any disputes or claims arising from these Terms or your use of the Services will be resolved through binding arbitration in [Insert Location], and you waive any right to participate in class actions or class arbitrations.</li></ul><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\"><span style=\"font-weight: bolder; padding: 0px; margin: 0px;\">11. Modifications</span></p><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\">Woye reserves the right to modify, update, or change these Terms at any time. Any changes will be posted on this page, and the revised Terms will be effective immediately upon posting. It is your responsibility to review these Terms periodically.</p>', '2025-03-28 09:50:55', '2025-03-28 04:08:11'),
(3, 'Privacy_Policy', '<h3 data-start=\"184\" data-end=\"210\" class=\"\">🛡️ <strong data-start=\"192\" data-end=\"210\">Privacy Policy</strong></h3>\r\n<p data-start=\"212\" data-end=\"246\" class=\"\"><strong data-start=\"212\" data-end=\"231\">Effective Date:</strong> April 10, 2025</p>\r\n<p data-start=\"248\" data-end=\"468\" class=\"\">Welcome to our website. We value your privacy and are committed to protecting your personal information. This Privacy Policy explains how we collect, use, and safeguard your data when you visit or interact with our site.</p>\r\n<hr data-start=\"470\" data-end=\"473\" class=\"\">\r\n<h3 data-start=\"475\" data-end=\"508\" class=\"\">1. <strong data-start=\"482\" data-end=\"508\">Information We Collect</strong></h3>\r\n<p data-start=\"510\" data-end=\"560\" class=\"\">We may collect the following types of information:</p>\r\n<ul data-start=\"562\" data-end=\"850\">\r\n<li data-start=\"562\" data-end=\"712\" class=\"\">\r\n<p data-start=\"564\" data-end=\"712\" class=\"\"><strong data-start=\"564\" data-end=\"589\">Personal Information:</strong> such as your name, email address, or any details you voluntarily provide when subscribing to newsletters or contacting us.</p>\r\n</li>\r\n<li data-start=\"713\" data-end=\"850\" class=\"\">\r\n<p data-start=\"715\" data-end=\"850\" class=\"\"><strong data-start=\"715\" data-end=\"744\">Non-Personal Information:</strong> such as browser type, device information, IP address, and pages visited, used to improve your experience.</p>\r\n</li>\r\n</ul>\r\n<hr data-start=\"852\" data-end=\"855\" class=\"\">\r\n<h3 data-start=\"857\" data-end=\"895\" class=\"\">2. <strong data-start=\"864\" data-end=\"895\">How We Use Your Information</strong></h3>\r\n<p data-start=\"897\" data-end=\"933\" class=\"\">We use the collected information to:</p>\r\n<ul data-start=\"935\" data-end=\"1140\">\r\n<li data-start=\"935\" data-end=\"983\" class=\"\">\r\n<p data-start=\"937\" data-end=\"983\" class=\"\">Provide and maintain our content and services.</p>\r\n</li>\r\n<li data-start=\"984\" data-end=\"1036\" class=\"\">\r\n<p data-start=\"986\" data-end=\"1036\" class=\"\">Improve user experience and website functionality.</p>\r\n</li>\r\n<li data-start=\"1037\" data-end=\"1077\" class=\"\">\r\n<p data-start=\"1039\" data-end=\"1077\" class=\"\">Respond to your inquiries or feedback.</p>\r\n</li>\r\n<li data-start=\"1078\" data-end=\"1140\" class=\"\">\r\n<p data-start=\"1080\" data-end=\"1140\" class=\"\">Send occasional newsletters or updates (only if you opt-in).</p>\r\n</li>\r\n</ul>\r\n<hr data-start=\"1142\" data-end=\"1145\" class=\"\">\r\n<h3 data-start=\"1147\" data-end=\"1191\" class=\"\">3. <strong data-start=\"1154\" data-end=\"1191\">Cookies and Tracking Technologies</strong></h3>\r\n<p data-start=\"1193\" data-end=\"1374\" class=\"\">We may use cookies and similar technologies to enhance your experience. You can disable cookies in your browser settings, but some features of the website may not function properly.</p>\r\n<hr data-start=\"1376\" data-end=\"1379\" class=\"\">\r\n<h3 data-start=\"1381\" data-end=\"1409\" class=\"\">4. <strong data-start=\"1388\" data-end=\"1409\">Third-Party Links</strong></h3>\r\n<p data-start=\"1411\" data-end=\"1607\" class=\"\">Our website may contain links to third-party sites. We are not responsible for the privacy practices or content of those sites. Please review their privacy policies before sharing any information.</p>\r\n<hr data-start=\"1609\" data-end=\"1612\" class=\"\">\r\n<h3 data-start=\"1614\" data-end=\"1638\" class=\"\">5. <strong data-start=\"1621\" data-end=\"1638\">Data Security</strong></h3>\r\n<p data-start=\"1640\" data-end=\"1800\" class=\"\">We implement appropriate technical and organizational measures to protect your information. However, no method of transmission over the internet is 100% secure.</p>\r\n<hr data-start=\"1802\" data-end=\"1805\" class=\"\">\r\n<h3 data-start=\"1807\" data-end=\"1829\" class=\"\">6. <strong data-start=\"1814\" data-end=\"1829\">Your Rights</strong></h3>\r\n<p data-start=\"1831\" data-end=\"1885\" class=\"\">Depending on your location, you may have the right to:</p>\r\n<ul data-start=\"1887\" data-end=\"2034\">\r\n<li data-start=\"1887\" data-end=\"1941\" class=\"\">\r\n<p data-start=\"1889\" data-end=\"1941\" class=\"\">Access, update, or delete your personal information.</p>\r\n</li>\r\n<li data-start=\"1942\" data-end=\"1981\" class=\"\">\r\n<p data-start=\"1944\" data-end=\"1981\" class=\"\">Withdraw consent for data processing.</p>\r\n</li>\r\n<li data-start=\"1982\" data-end=\"2034\" class=\"\">\r\n<p data-start=\"1984\" data-end=\"2034\" class=\"\">File a complaint with a data protection authority.</p>\r\n</li>\r\n</ul>\r\n<hr data-start=\"2036\" data-end=\"2039\" class=\"\">\r\n<h3 data-start=\"2041\" data-end=\"2070\" class=\"\">7. <strong data-start=\"2048\" data-end=\"2070\">Children’s Privacy</strong></h3>\r\n<p data-start=\"2072\" data-end=\"2197\" class=\"\">Our website is not intended for children under the age of 13. We do not knowingly collect personal information from children.</p>\r\n<hr data-start=\"2199\" data-end=\"2202\" class=\"\">\r\n<h3 data-start=\"2204\" data-end=\"2237\" class=\"\">8. <strong data-start=\"2211\" data-end=\"2237\">Changes to This Policy</strong></h3>\r\n<p data-start=\"2239\" data-end=\"2359\" class=\"\">We may update this Privacy Policy from time to time. Changes will be posted on this page with an updated effective date.</p>\r\n<hr data-start=\"2361\" data-end=\"2364\" class=\"\">\r\n<h3 data-start=\"2366\" data-end=\"2387\" class=\"\">9. <strong data-start=\"2373\" data-end=\"2387\">Contact Us</strong></h3>\r\n<p data-start=\"2389\" data-end=\"2481\" class=\"\">If you have any questions or concerns about this Privacy Policy, feel free to contact us at:</p>\r\n<p data-start=\"2483\" data-end=\"2549\" class=\"\">📧 <strong data-start=\"2486\" data-end=\"2496\">Email:</strong> <a data-start=\"2497\" data-end=\"2513\" class=\"\" rel=\"noopener\">info@example.com</a><br data-start=\"2513\" data-end=\"2516\">\r\n🌐 <strong data-start=\"2519\" data-end=\"2531\">Website:</strong> <a data-start=\"2532\" data-end=\"2547\" rel=\"noopener\" target=\"_new\" class=\"\" href=\"http://www.example.com\">www.example.com</a></p>', '2025-03-28 09:51:00', '2025-04-10 05:39:00'),
(4, 'Terms_Conditions', '<h3 data-start=\"219\" data-end=\"250\" class=\"\">📜 <strong data-start=\"226\" data-end=\"250\">Terms and Conditions</strong></h3><p data-start=\"252\" data-end=\"286\" class=\"\"><strong data-start=\"252\" data-end=\"271\">Effective Date:</strong> April 10, 2025</p><p data-start=\"288\" data-end=\"485\" class=\"\">Welcome to Admin Panel. By accessing or using our website, you agree to comply with and be bound by the following Terms and Conditions. Please read them carefully before using the site.</p><hr data-start=\"487\" data-end=\"490\" class=\"\"><h3 data-start=\"492\" data-end=\"522\" class=\"\">1. <strong data-start=\"499\" data-end=\"522\">Acceptance of Terms</strong></h3><p data-start=\"524\" data-end=\"659\" class=\"\">By using this website, you agree to these Terms and Conditions and our Privacy Policy. If you do not agree, please do not use the site.</p><hr data-start=\"661\" data-end=\"664\" class=\"\"><h3 data-start=\"666\" data-end=\"691\" class=\"\">2. <strong data-start=\"673\" data-end=\"691\">Use of Website</strong></h3><p data-start=\"693\" data-end=\"853\" class=\"\">You agree to use this website only for lawful purposes and in a way that does not infringe the rights of others or restrict their use and enjoyment of the site.</p><p data-start=\"855\" data-end=\"867\" class=\"\">You may not:</p><ul data-start=\"869\" data-end=\"1087\">\r\n<li data-start=\"869\" data-end=\"956\" class=\"\">\r\n<p data-start=\"871\" data-end=\"956\" class=\"\">Use the website in any way that causes damage to the site or affects its performance.</p>\r\n</li>\r\n<li data-start=\"957\" data-end=\"1018\" class=\"\">\r\n<p data-start=\"959\" data-end=\"1018\" class=\"\">Attempt to access data that you are not authorized to view.</p>\r\n</li>\r\n<li data-start=\"1019\" data-end=\"1087\" class=\"\">\r\n<p data-start=\"1021\" data-end=\"1087\" class=\"\">Post or transmit any malicious content, spam, or harmful material.</p>\r\n</li>\r\n</ul><hr data-start=\"1089\" data-end=\"1092\" class=\"\"><h3 data-start=\"1094\" data-end=\"1126\" class=\"\">3. <strong data-start=\"1101\" data-end=\"1126\">Intellectual Property</strong></h3><p data-start=\"1128\" data-end=\"1358\" class=\"\">All content on this website, including text, images, graphics, logos, and design, is the property of <strong data-start=\"1229\" data-end=\"1252\">[Your Website Name]</strong> and is protected by copyright laws. You may not reproduce or redistribute any content without permission.</p><hr data-start=\"1360\" data-end=\"1363\" class=\"\"><h3 data-start=\"1365\" data-end=\"1398\" class=\"\">4. <strong data-start=\"1372\" data-end=\"1398\">User-Generated Content</strong></h3><p data-start=\"1400\" data-end=\"1638\" class=\"\">If you submit content (e.g., comments, articles), you grant us a non-exclusive, royalty-free license to use, reproduce, and distribute it. You are responsible for ensuring that your content does not violate any laws or third-party rights.</p><hr data-start=\"1640\" data-end=\"1643\" class=\"\"><h3 data-start=\"1645\" data-end=\"1673\" class=\"\">5. <strong data-start=\"1652\" data-end=\"1673\">Third-Party Links</strong></h3><p data-start=\"1675\" data-end=\"1854\" class=\"\">Our website may contain links to third-party websites. We are not responsible for the content or privacy practices of those sites. Visiting any external links is at your own risk.</p><hr data-start=\"1856\" data-end=\"1859\" class=\"\"><h3 data-start=\"1861\" data-end=\"1896\" class=\"\">6. <strong data-start=\"1868\" data-end=\"1896\">Disclaimer of Warranties</strong></h3><p data-start=\"1898\" data-end=\"2056\" class=\"\">The content on this website is provided “as is” without warranties of any kind. We do not guarantee the accuracy, reliability, or completeness of the content.</p><hr data-start=\"2058\" data-end=\"2061\" class=\"\"><h3 data-start=\"2063\" data-end=\"2097\" class=\"\">7. <strong data-start=\"2070\" data-end=\"2097\">Limitation of Liability</strong></h3><p data-start=\"2099\" data-end=\"2306\" class=\"\">To the fullest extent permitted by law, <strong data-start=\"2139\" data-end=\"2162\">[Your Website Name]</strong> shall not be liable for any direct, indirect, incidental, or consequential damages arising out of your use of or inability to use this website.</p><hr data-start=\"2308\" data-end=\"2311\" class=\"\"><h3 data-start=\"2313\" data-end=\"2346\" class=\"\">8. <strong data-start=\"2320\" data-end=\"2346\">Modifications to Terms</strong></h3><p data-start=\"2348\" data-end=\"2489\" class=\"\">We reserve the right to update or modify these Terms at any time. Continued use of the site after changes means you accept the revised terms.</p><hr data-start=\"2491\" data-end=\"2494\" class=\"\"><h3 data-start=\"2496\" data-end=\"2520\" class=\"\">9. <strong data-start=\"2503\" data-end=\"2520\">Governing Law</strong></h3><p data-start=\"2522\" data-end=\"2690\" class=\"\">These Terms and Conditions are governed by and construed in accordance with the laws of [Your Country/State], and you agree to submit to the jurisdiction of its courts.</p><hr data-start=\"2692\" data-end=\"2695\" class=\"\"><h3 data-start=\"2697\" data-end=\"2719\" class=\"\">10. <strong data-start=\"2705\" data-end=\"2719\">Contact Us</strong></h3><p data-start=\"2721\" data-end=\"2805\" class=\"\">If you have any questions about these Terms and Conditions, feel free to contact us:</p><p style=\"font-family: Gilroy; padding: 0px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; border: 0px; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; font-size: 15px; line-height: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; color: rgb(33, 37, 41);\">\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p data-start=\"2807\" data-end=\"2873\" class=\"\">📧 <strong data-start=\"2810\" data-end=\"2820\">Email:</strong> <a data-start=\"2821\" data-end=\"2837\" class=\"\" rel=\"noopener\">info@example.com</a><br data-start=\"2837\" data-end=\"2840\">\r\n🌐 <strong data-start=\"2843\" data-end=\"2855\">Website:</strong> <a data-start=\"2856\" data-end=\"2871\" rel=\"noopener\" target=\"_new\" class=\"\" href=\"http://www.example.com\">www.example.com</a></p>', '2025-03-28 09:51:03', '2025-04-10 05:37:43');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`, `updated_at`) VALUES
('pickdrop@mailinator.com', '1ithmSTAmBTzxgn6rmGeXwtrgxvPjaLs9FMPaEtIkuGWvKEWCxnbgFmuHMyzywUD', '2025-08-04 10:42:49', '2025-08-04 10:42:49');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 1, 'my-app-token', '34d3f20e5d7509c3dae2d961d9a3688f1183d8488629f92556c927d3cd0db0b8', '[\"*\"]', NULL, NULL, '2025-03-29 00:59:54', '2025-03-29 00:59:54'),
(2, 'App\\Models\\User', 1, 'my-app-token', 'd6cb5324e945e2b0ff604da5c4348dc776c42104016968091f2eb83a77c6e4cc', '[\"*\"]', NULL, NULL, '2025-03-29 01:04:56', '2025-03-29 01:04:56');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `min_weight` int(11) DEFAULT NULL,
  `max_weight` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `slug`, `image`, `description`, `min_weight`, `max_weight`, `status`, `created_at`, `updated_at`) VALUES
(19, 'Four Wheeler', 'four-wheeler', '700200.jpg', 'Suitable for transporting goods from 300 kg up to 1500 kg.', 300, 1500, 1, '2025-04-10 06:42:00', '2025-08-03 02:35:14'),
(20, 'Three Wheeler', 'three-wheeler', '275223.jpeg', 'Ideal for carrying loads between 100 kg and 400 kg.', 100, 400, 1, '2025-04-10 06:43:00', '2025-08-03 02:34:54'),
(21, 'Two Wheeler', 'two-wheeler', '319326.jpg', 'Best for lightweight parcels ranging from 1 kg to 50 kg.', 1, 50, 1, '2025-04-10 06:44:00', '2025-08-03 02:34:30');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('3YuUHgVUTBZQDC6cCIZIhm7bjLuxxexAt5JT6Bjb', NULL, '127.0.0.1', 'PostmanRuntime/7.45.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZGZSU3dEWmx2a3VJR0N0Y2E0NjA1MW9NTHFpNXZEbHROakNYcFFxQyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1754421324),
('TNr6AZa8gWtwJ6QWmDyscOR25b9YtxSqJdFUjK4D', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNzRZOW5KMmRHd3VWNjU0QVdNQnluYXJxdHl4bEhSa0g5VDVFVjJSTSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MjoibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjM4OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vbXktcHJvZmlsZSI7fX0=', 1754418259);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `web_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `footer_text` varchar(255) DEFAULT NULL,
  `content` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `header_logo` varchar(255) DEFAULT NULL,
  `footer_logo` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `pinterest` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `web_name`, `email`, `phone`, `address`, `footer_text`, `content`, `favicon`, `header_logo`, `footer_logo`, `facebook`, `instagram`, `linkedin`, `twitter`, `youtube`, `pinterest`, `created_at`, `updated_at`) VALUES
(1, 'PicDrop', 'contact@picdrop.com', '9876543210', '456 Knowledge Avenue, New Delhi, India', 'Copyright © 2025 PicDrop. All rights reserved.', 'PicDrop delivers smarter, faster local transport—moving your goods with ease across the city.', '198154.png', '544159.png', '773109.png', 'https://www.facebook.com/picdrop/', 'https://www.instagram.com/picdrop/', 'https://www.linkedin.com/in/picdrop/', 'https://www.twitter.com/in/picdrop/', 'https://www.youtube.com/in/picdrop/', 'https://www.pinterest.com/in/picdrop/', '2025-03-27 01:07:46', '2025-08-04 13:30:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `firstname` varchar(255) DEFAULT NULL,
  `lastname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone_code` varchar(10) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `device_token` text DEFAULT NULL,
  `notification` tinyint(1) DEFAULT 1,
  `step` varchar(50) DEFAULT NULL,
  `otp` varchar(10) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `phone_code`, `phone`, `device_token`, `notification`, `step`, `otp`, `email_verified_at`, `password`, `image`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Jhon', 'Donald', 'sylvain@mailinator.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, '$2y$12$cEThNTpUD4bXMkqc5H8Jv.FcR/egrZeia0ipBAOgZ0iFIAGzEpSJO', '466180.jpg', 1, NULL, '2025-03-27 23:13:00', '2025-03-27 23:13:00'),
(2, 'Kofi', 'Zaney', 'kofi@mailinator.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '999211.jpg', 1, NULL, '2025-03-28 07:51:28', '2025-04-10 05:19:05'),
(5, 'Noah', 'Johnson', 'noah.johnson@mailinator.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '567428.jpg', 1, NULL, '2025-04-08 04:15:00', '2025-04-10 05:23:33'),
(6, 'Emma', 'Williams', 'emma.williams@mailinator.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '234016.jpg', 1, NULL, '2025-04-07 08:50:00', '2025-04-10 05:23:43'),
(7, 'Oliver', 'Brown', 'oliver.brown@mailinator.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '142510.jpg', 1, NULL, '2025-04-06 05:30:00', '2025-04-10 05:24:18'),
(8, 'Sophia', 'Jones', 'sophia.jones@mailinator.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '559286.jpg', 1, NULL, '2025-04-05 11:00:00', '2025-04-10 05:26:31'),
(9, 'Elijah', 'Garcia', 'elijah.garcia@mailinator.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '455640.jpg', 1, NULL, '2025-04-04 04:45:00', '2025-04-10 05:26:41'),
(10, 'Mia', 'Martinez', 'mia.martinez@mailinator.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '504588.jpg', 1, NULL, '2025-04-03 08:20:00', '2025-04-10 05:26:51'),
(11, 'James', 'Davis', 'james.davis@mailinator.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '269511.jpg', 1, NULL, '2025-04-02 06:35:00', '2025-04-10 05:27:05'),
(12, 'Charlotte', 'Lopez', 'charlotte.lopez@mailinator.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '968410.jpg', 1, NULL, '2025-04-01 10:10:00', '2025-04-10 05:27:18'),
(13, 'Lucas', 'Clark', 'lucas.clark@mailinator.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, '592127.jpg', 1, NULL, '2025-03-31 05:55:00', '2025-04-10 05:27:46'),
(14, 'John', 'Doe', 'john@example.com', NULL, NULL, NULL, 1, NULL, NULL, NULL, '$2y$12$6w1H3Wziy2.AqFXmoIEIteSYpy1ET78bRMUvVEhc8MHpI.uvZmU3i', NULL, 0, NULL, '2025-08-05 15:18:06', '2025-08-05 15:18:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `addresses_user_id_foreign` (`user_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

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
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mail_settings`
--
ALTER TABLE `mail_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `services_slug_unique` (`slug`) USING BTREE;

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mail_settings`
--
ALTER TABLE `mail_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
