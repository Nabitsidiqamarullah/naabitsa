-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Jun 01, 2026 at 09:17 AM
-- Server version: 8.0.44
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hrd_nabitsa`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` bigint UNSIGNED NOT NULL,
  `log_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint UNSIGNED DEFAULT NULL,
  `causer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint UNSIGNED DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `batch_uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES
(1, 'leave', 'updated', 'App\\Models\\Leave', 'updated', 5, 'App\\Models\\User', 1, '{\"old\": {\"status\": \"pending\"}, \"attributes\": {\"status\": \"approved\"}}', NULL, '2026-04-25 21:31:26', '2026-04-25 21:31:26'),
(2, 'employee', 'created', 'App\\Models\\Employee', 'created', 6, 'App\\Models\\User', 3, '{\"attributes\": {\"name\": \"Adi Saputra\", \"status\": \"aktif\", \"position\": \"Team\", \"department\": \"Operations\", \"base_salary\": \"2500000.00\"}}', NULL, '2026-04-26 05:21:49', '2026-04-26 05:21:49'),
(3, 'employee', 'deleted', 'App\\Models\\Employee', 'deleted', 6, 'App\\Models\\User', 1, '{\"old\": {\"name\": \"Adi Saputra\", \"status\": \"aktif\", \"position\": \"Team\", \"department\": \"Operations\", \"base_salary\": \"2500000.00\"}}', NULL, '2026-04-26 05:24:12', '2026-04-26 05:24:12'),
(4, 'employee', 'created', 'App\\Models\\Employee', 'created', 7, 'App\\Models\\User', 1, '{\"attributes\": {\"name\": \"Ammar Sidq\", \"status\": \"aktif\", \"position\": \"Team\", \"department\": \"Operations\", \"base_salary\": \"2500000.00\"}}', NULL, '2026-04-26 05:46:23', '2026-04-26 05:46:23'),
(5, 'employee', 'deleted', 'App\\Models\\Employee', 'deleted', 5, 'App\\Models\\User', 3, '{\"old\": {\"name\": \"Firmansyah\", \"status\": \"masa_percobaan\", \"position\": \"Team\", \"department\": \"Finance\", \"base_salary\": \"5000000.00\"}}', NULL, '2026-04-26 12:51:30', '2026-04-26 12:51:30'),
(6, 'employee', 'deleted', 'App\\Models\\Employee', 'deleted', 7, 'App\\Models\\User', 3, '{\"old\": {\"name\": \"Ammar Sidq\", \"status\": \"aktif\", \"position\": \"Team\", \"department\": \"Operations\", \"base_salary\": \"2500000.00\"}}', NULL, '2026-04-26 12:52:01', '2026-04-26 12:52:01'),
(7, 'leave', 'created', 'App\\Models\\Leave', 'created', 6, 'App\\Models\\User', 6, '{\"attributes\": {\"status\": \"pending\"}}', NULL, '2026-05-05 04:05:46', '2026-05-05 04:05:46'),
(8, 'leave', 'updated', 'App\\Models\\Leave', 'updated', 6, 'App\\Models\\User', 3, '{\"old\": {\"status\": \"pending\"}, \"attributes\": {\"status\": \"approved\"}}', NULL, '2026-05-05 04:06:33', '2026-05-05 04:06:33'),
(9, 'employee', 'updated', 'App\\Models\\Employee', 'updated', 4, 'App\\Models\\User', 3, '{\"old\": {\"base_salary\": \"5000000.00\"}, \"attributes\": {\"base_salary\": \"2500000.00\"}}', NULL, '2026-05-06 22:07:19', '2026-05-06 22:07:19');

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint UNSIGNED NOT NULL,
  `employee_id` bigint UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `clock_in` time DEFAULT NULL,
  `clock_out` time DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `checkout_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `location_in` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_out` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Marketing', 'Divisi Pemasaran', '2026-04-26 12:32:46', '2026-04-26 12:32:46');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `employee_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `birth_date` date NOT NULL,
  `gender` enum('male','female') COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `join_date` date NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `leave_quota` int DEFAULT NULL COMMENT 'Jika null, ikuti default_leave_quota dari work_settings',
  `employment_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contract_end_date` date DEFAULT NULL,
  `base_salary` decimal(12,2) NOT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_account` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `npwp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bpjs_tk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bpjs_kes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `blood_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parents_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `marital_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `user_id`, `employee_id`, `name`, `email`, `phone`, `address`, `birth_date`, `gender`, `department`, `position`, `join_date`, `status`, `leave_quota`, `employment_status`, `contract_end_date`, `base_salary`, `bank_name`, `bank_account`, `npwp`, `bpjs_tk`, `bpjs_kes`, `created_at`, `updated_at`, `deleted_at`, `blood_type`, `parents_name`, `marital_status`) VALUES
(3, 7, '00001', 'Mansyur', 'mans123@gmail.com', '089787654556', 'Pasjay', '1999-11-04', 'male', 'IT', 'Manager', '2020-08-01', 'aktif', NULL, NULL, NULL, 6000000.00, NULL, NULL, NULL, NULL, NULL, '2026-04-21 19:30:43', '2026-04-22 20:07:27', '2026-04-22 20:07:27', NULL, NULL, NULL),
(4, 6, '00002', 'Nabit Sidiq A', 'nabit@karyawan1.com', '0856786567', 'Pasjay', '2003-02-01', 'male', 'Marketing', 'Manager', '2026-04-22', 'aktif', NULL, 'pkwtt', '2026-10-22', 2500000.00, 'BCA', NULL, NULL, NULL, NULL, '2026-04-22 03:19:17', '2026-05-06 22:24:32', NULL, 'A', NULL, 'lajang'),
(5, 8, '00003', 'Firmansyah', 'firman@karyawan2.com', '087676561132', 'Lomang', '1999-04-05', 'male', 'Finance', 'Team', '2026-04-23', 'masa_percobaan', NULL, NULL, NULL, 5000000.00, NULL, NULL, NULL, NULL, NULL, '2026-04-22 23:12:39', '2026-04-26 12:51:29', '2026-04-26 12:51:29', NULL, NULL, NULL),
(6, 9, '00004', 'Adi Saputra', 'adi@karyawan2.com', '087987675434', 'JB Lanud', '2001-03-01', 'male', 'Operations', 'Team', '2026-04-12', 'aktif', NULL, 'pkwt', '2026-08-29', 2500000.00, 'BCA', NULL, NULL, NULL, NULL, '2026-04-26 05:21:49', '2026-04-26 05:24:12', '2026-04-26 05:24:12', NULL, NULL, NULL),
(7, 10, '00005', 'Ammar Sidq', 'ammar@karyawan2.com', '089765644432', 'JB Lanud', '2001-08-13', 'male', 'Operations', 'Team', '2026-04-26', 'aktif', NULL, 'pkwt', '2028-05-27', 2500000.00, NULL, NULL, NULL, NULL, NULL, '2026-04-26 05:46:23', '2026-04-26 12:52:01', '2026-04-26 12:52:01', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_applications`
--

CREATE TABLE `job_applications` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `job_vacancy_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cover_letter` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `resume_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `additional_documents` json DEFAULT NULL,
  `status` enum('pending','shortlisted','interviewed','accepted','rejected') COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `interview_date` timestamp NULL DEFAULT NULL,
  `interviewer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expected_salary` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_applications`
--

INSERT INTO `job_applications` (`id`, `user_id`, `job_vacancy_id`, `name`, `email`, `phone`, `cover_letter`, `resume_path`, `additional_documents`, `status`, `notes`, `interview_date`, `interviewer`, `expected_salary`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, NULL, 2, 'NADAR', 'NADAR123@admin.com', '08576545654', 'BAGUS', 'resumes/U7aOB0laUiMdmv7V51KflQgGhQy4r6zbPCebaoVp.pdf', NULL, 'pending', NULL, '2026-04-23 00:47:00', NULL, 5000000.00, '2026-04-21 17:38:02', '2026-04-21 17:55:01', '2026-04-21 17:55:01'),
(2, NULL, 3, 'Amarullah', 'nabitsidiq123@gmail.com', '085865457788', 'tertarik aja, karena saya berpengalaman dibdang marketing 4 tahun dan mencapai pencapaian yang bombastis sekian terimagaju wassalam semoga diterima ya', 'resumes/eeWsuZaNbmUZLSaXgMLod3cznMzR9lQOPLc5J5iK.pdf', NULL, 'interviewed', 'b', '2026-04-28 07:31:00', NULL, 4000000.00, '2026-04-26 07:26:41', '2026-04-26 07:32:06', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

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
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_vacancies`
--

CREATE TABLE `job_vacancies` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `requirements` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `quota` int NOT NULL,
  `salary_min` decimal(12,2) NOT NULL,
  `salary_max` decimal(12,2) NOT NULL,
  `employment_type` enum('full_time','part_time','contract','internship') COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_vacancies`
--

INSERT INTO `job_vacancies` (`id`, `title`, `department`, `position`, `description`, `requirements`, `quota`, `salary_min`, `salary_max`, `employment_type`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Dibutuhkan segera Team Operasional', 'Operations', 'Kepala gudang', 'Minimal Lulusan SMA/SMA Sederaja', 'Bertaqwa kepada Allah SWT', 1, 2000000.00, 3500000.00, 'full_time', '2026-04-22', '2026-04-30', 'active', '2026-04-21 17:19:17', '2026-04-22 20:02:01', '2026-04-22 20:02:01'),
(2, 'Dibutuhkan Manager', 'HR', 'Manager', 'Lulusan s3', 'Sholat', 1, 8000000.00, 15000000.00, 'full_time', '2026-04-22', '2026-04-30', 'active', '2026-04-21 17:24:05', '2026-04-22 20:01:57', '2026-04-22 20:01:57'),
(3, 'Dibutuhkan segera Team Marketing', 'Marketing', 'Manager', 'Minimal Lulusan S1-Manajemen', 'Minimal Lulusan S1-Manajemen\r\nPengalaman 2 tahun di Marketing', 2, 3000000.00, 4500000.00, 'full_time', '2026-04-26', '2026-04-30', 'active', '2026-04-26 07:23:31', '2026-04-26 07:23:31', NULL),
(4, 'Desain Grafis', 'IT', 'Mnajer', 'ftghujioiuyftyuh', 'edecdc', 2, 12000000.00, 2000000000.00, 'internship', '2026-05-05', '2026-05-21', 'active', '2026-05-05 04:01:09', '2026-06-01 08:27:20', '2026-06-01 08:27:20');

-- --------------------------------------------------------

--
-- Table structure for table `leaves`
--

CREATE TABLE `leaves` (
  `id` bigint UNSIGNED NOT NULL,
  `employee_id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `duration` int NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachment_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL,
  `approved_by` bigint UNSIGNED DEFAULT NULL,
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `attachment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delegate_to` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delegate_task` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leaves`
--

INSERT INTO `leaves` (`id`, `employee_id`, `type`, `start_date`, `end_date`, `duration`, `reason`, `attachment_path`, `status`, `approved_by`, `rejection_reason`, `created_at`, `updated_at`, `deleted_at`, `attachment`, `delegate_to`, `delegate_task`) VALUES
(1, 4, 'Sick', '2026-04-22', '2026-04-24', 3, 'Istirahat 3 hari', NULL, 'pending', NULL, NULL, '2026-04-22 04:34:10', '2026-04-22 04:34:10', NULL, NULL, NULL, NULL),
(2, 4, 'Annual', '2026-04-22', '2026-04-25', 4, 'w', NULL, 'pending', NULL, NULL, '2026-04-22 04:36:31', '2026-04-22 04:38:40', NULL, NULL, NULL, NULL),
(3, 4, 'Annual', '2026-04-22', '2026-04-22', 1, 'd', NULL, 'rejected', NULL, 'gak bisa ya', '2026-04-22 04:41:07', '2026-04-22 20:00:05', NULL, NULL, NULL, NULL),
(4, 4, 'annual', '2026-04-23', '2026-04-30', 8, '12', NULL, 'approved', 3, NULL, '2026-04-22 19:35:44', '2026-04-22 19:57:10', NULL, NULL, NULL, NULL),
(5, 5, 'important_reason', '2026-04-26', '2026-04-29', 4, 'Nikahan', NULL, 'approved', 1, NULL, '2026-04-25 19:20:25', '2026-04-25 21:31:26', NULL, NULL, NULL, NULL),
(6, 4, 'sick', '2026-05-05', '2026-05-07', 3, 'Istirahat 3 hari', NULL, 'approved', 3, NULL, '2026-05-05 04:05:46', '2026-05-05 04:06:33', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `collection_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `conversions_disk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` bigint UNSIGNED NOT NULL,
  `manipulations` json NOT NULL,
  `custom_properties` json NOT NULL,
  `generated_conversions` json NOT NULL,
  `responsive_images` json NOT NULL,
  `order_column` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `model_type`, `model_id`, `uuid`, `collection_name`, `name`, `file_name`, `mime_type`, `disk`, `conversions_disk`, `size`, `manipulations`, `custom_properties`, `generated_conversions`, `responsive_images`, `order_column`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Employee', 6, 'c3b34384-af92-4431-bddb-00fe10ca4be8', 'ktp', 'Screenshot 2026-04-23 at 13.04.20', 'Screenshot-2026-04-23-at-13.04.20.png', 'image/png', 'public', 'public', 244328, '[]', '[]', '[]', '[]', 1, '2026-04-26 05:21:49', '2026-04-26 05:21:49');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2014_10_12_000000_create_users_table', 1),
(4, '2024_01_01_000000_create_departments_table', 1),
(5, '2024_01_01_000001_create_positions_table', 1),
(6, '2025_01_27_125253_create_permission_tables', 1),
(7, '2025_01_27_125727_create_employees_table', 1),
(8, '2025_01_27_125753_create_attendances_table', 1),
(9, '2025_01_27_125816_create_payrolls_table', 1),
(10, '2025_01_27_125845_create_job_vacancies_table', 1),
(11, '2025_01_27_125846_create_job_applications_table', 1),
(12, '2025_01_27_125942_create_leaves_table', 1),
(13, '2025_02_10_041418_create_sessions_table', 1),
(14, '2026_04_20_000001_add_role_to_users_table', 1),
(15, '2026_04_21_152644_create_hr_work_settings_table', 1),
(16, '2026_04_26_030148_create_overtimes_table', 2),
(17, '2026_04_26_030753_create_activity_log_table', 3),
(18, '2026_04_26_030754_add_event_column_to_activity_log_table', 3),
(19, '2026_04_26_030755_add_batch_uuid_column_to_activity_log_table', 3),
(20, '2026_04_26_035540_add_contract_fields_to_employees_table', 4),
(21, '2026_04_26_040255_create_media_table', 5),
(22, '2026_04_26_141730_add_user_id_nullable_to_job_applications_table', 6),
(23, '2026_04_22_105920_add_user_id_to_employees_table', 7),
(24, '2026_04_29_000000_add_email_based_identification_indexes', 7),
(25, '2026_05_07_035353_add_overtime_rate_to_work_settings_table', 8),
(26, '2026_05_07_035451_create_overtimes_table', 8),
(27, '2026_05_07_051353_add_personal_data_fields_to_employees_table', 9),
(28, '2026_05_12_095722_add_leave_quota_fields_to_tables', 10),
(29, '2026_05_24_113140_add_attachment_and_delegation_to_leaves_table', 11),
(30, '2026_05_24_113845_add_checkout_status_to_attendances_table', 12),
(31, '2026_06_01_160608_create_password_reset_tokens_table', 13);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `overtimes`
--

CREATE TABLE `overtimes` (
  `id` bigint UNSIGNED NOT NULL,
  `employee_id` bigint UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `duration_hours` decimal(5,2) DEFAULT NULL,
  `rate_per_hour` decimal(15,2) DEFAULT NULL,
  `total_amount` decimal(15,2) DEFAULT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `approved_by_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `overtimes`
--

INSERT INTO `overtimes` (`id`, `employee_id`, `date`, `start_time`, `end_time`, `duration_hours`, `rate_per_hour`, `total_amount`, `reason`, `status`, `approved_by_id`, `created_at`, `updated_at`) VALUES
(1, 4, '2026-05-07', '17:00:00', '21:00:00', 4.00, 0.00, 0.00, 'Menyelesaikan Packing', 'approved', 3, '2026-05-06 21:17:15', '2026-05-06 21:19:18'),
(2, 4, '2026-05-20', '18:00:00', '20:00:00', NULL, NULL, NULL, 'Packing', 'rejected', 3, '2026-05-20 04:36:25', '2026-05-20 04:38:01'),
(3, 4, '2026-05-20', '11:40:00', '12:00:00', 0.33, 15000.00, 5000.00, 'Kirim Paket', 'approved', 3, '2026-05-20 04:37:04', '2026-05-20 04:37:27'),
(4, 4, '2026-05-20', '18:00:00', '21:00:00', 3.00, 15000.00, 45000.00, 'Packing', 'approved', 3, '2026-05-20 06:45:42', '2026-05-20 06:46:02');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('nabit@karyawan1.com', '$2y$12$LQ0Q6KsLsVaZh5ktH3RHy.CLialP74cf4OPD5mKLnliGhMrhXXjFm', '2026-06-01 09:06:55');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `positions`
--

CREATE TABLE `positions` (
  `id` bigint UNSIGNED NOT NULL,
  `department_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('Roeu73YKiZFot1tOfWw5YvOVNeV1xDiD8Qm6WsQD', 1, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSVVHY0ZqalBURGhxMG9JSHZWS1dMcmRWc1h5R1ZPQVU2elI0RFM0MiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9qb2JzIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1780305205);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'superadmin@superadmin.com', NULL, '$2y$12$JQGjCiLcwSr.1iIWKzKI1OUxYXuxd2DGvTDSwECdCL7lwkF2RDh12', 1, 'super_admin', NULL, '2026-04-21 09:27:44', '2026-06-01 08:14:12'),
(3, 'Admin HRD', 'admin@hrd.com', NULL, '$2y$12$XdGE/zGqH1eMRPNvbl2R9e0.VYPjQ6CyDRH.zLdjshfJ3TIp0dlWu', 1, 'admin', NULL, NULL, '2026-04-28 08:56:27'),
(6, 'Nabit Sidiq A', 'nabit@karyawan1.com', NULL, '$2y$12$XPuHZMGlpf72QM8n6J6.iewM.nOC6/9RrAsapmF2ImjhJfulhLu3C', 0, 'employee', '3CbuqDrKWySraiXl313U2vYOqgiJd0dMWoTamd8ycka1TMl7SYY2phEFq0ll', '2026-04-22 03:13:15', '2026-04-22 03:13:15');

-- --------------------------------------------------------

--
-- Table structure for table `work_settings`
--

CREATE TABLE `work_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `office_latitude` decimal(10,8) DEFAULT NULL,
  `office_longitude` decimal(11,8) DEFAULT NULL,
  `max_radius_meters` int NOT NULL DEFAULT '100',
  `default_leave_quota` int NOT NULL DEFAULT '12',
  `work_start_time` time NOT NULL DEFAULT '08:00:00',
  `work_end_time` time NOT NULL DEFAULT '17:00:00',
  `overtime_rate_per_hour` decimal(15,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `work_settings`
--

INSERT INTO `work_settings` (`id`, `office_latitude`, `office_longitude`, `max_radius_meters`, `default_leave_quota`, `work_start_time`, `work_end_time`, `overtime_rate_per_hour`, `created_at`, `updated_at`) VALUES
(1, -7.33623890, 108.19715840, 10, 12, '07:30:00', '16:00:00', 10000.00, '2026-05-06 21:27:04', '2026-06-01 04:47:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject` (`subject_type`,`subject_id`),
  ADD KEY `causer` (`causer_type`,`causer_id`),
  ADD KEY `activity_log_log_name_index` (`log_name`);

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendances_employee_id_foreign` (`employee_id`);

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
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `departments_name_unique` (`name`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employees_employee_id_unique` (`employee_id`),
  ADD UNIQUE KEY `employees_email_unique` (`email`);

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
-- Indexes for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_email_per_vacancy` (`email`,`job_vacancy_id`),
  ADD KEY `job_applications_job_vacancy_id_foreign` (`job_vacancy_id`),
  ADD KEY `job_applications_email_index` (`email`),
  ADD KEY `job_applications_email_status_index` (`email`,`status`),
  ADD KEY `job_applications_created_at_index` (`created_at`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_vacancies`
--
ALTER TABLE `job_vacancies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leaves`
--
ALTER TABLE `leaves`
  ADD PRIMARY KEY (`id`),
  ADD KEY `leaves_employee_id_foreign` (`employee_id`),
  ADD KEY `leaves_approved_by_foreign` (`approved_by`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `media_uuid_unique` (`uuid`),
  ADD KEY `media_model_type_model_id_index` (`model_type`,`model_id`),
  ADD KEY `media_order_column_index` (`order_column`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `overtimes`
--
ALTER TABLE `overtimes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `overtimes_employee_id_foreign` (`employee_id`),
  ADD KEY `overtimes_approved_by_id_foreign` (`approved_by_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `positions`
--
ALTER TABLE `positions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `positions_name_unique` (`name`),
  ADD KEY `positions_department_id_foreign` (`department_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `work_settings`
--
ALTER TABLE `work_settings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_applications`
--
ALTER TABLE `job_applications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `job_vacancies`
--
ALTER TABLE `job_vacancies`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `leaves`
--
ALTER TABLE `leaves`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `overtimes`
--
ALTER TABLE `overtimes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `positions`
--
ALTER TABLE `positions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `work_settings`
--
ALTER TABLE `work_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD CONSTRAINT `job_applications_job_vacancy_id_foreign` FOREIGN KEY (`job_vacancy_id`) REFERENCES `job_vacancies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leaves`
--
ALTER TABLE `leaves`
  ADD CONSTRAINT `leaves_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `leaves_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `overtimes`
--
ALTER TABLE `overtimes`
  ADD CONSTRAINT `overtimes_approved_by_id_foreign` FOREIGN KEY (`approved_by_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `overtimes_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `positions`
--
ALTER TABLE `positions`
  ADD CONSTRAINT `positions_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
