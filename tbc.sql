-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 26, 2025 at 10:12 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tbc`
--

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_09_18_175227_create_tbc_cases_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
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
('miK7APYdwIWWiEgPq5c1eYIr9HhpRPZfk47TsPkj', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ1BLVFBYdWQweHlRWFYxSUhIeXFVMjhLcFEzeEVUUDE2VWZBOHh3aiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcGkvbWFwLWRhdGEiO319', 1758881453);

-- --------------------------------------------------------

--
-- Table structure for table `tbc_cases`
--

CREATE TABLE `tbc_cases` (
  `id` bigint UNSIGNED NOT NULL,
  `patient_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `patient_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` enum('male','female') COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `district` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subdistrict` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `diagnosis_date` date NOT NULL,
  `status` enum('active','recovered','deceased','treatment') COLLATE utf8mb4_unicode_ci NOT NULL,
  `symptoms` text COLLATE utf8mb4_unicode_ci,
  `treatment_notes` text COLLATE utf8mb4_unicode_ci,
  `doctor_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hospital_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbc_cases`
--

INSERT INTO `tbc_cases` (`id`, `patient_name`, `patient_id`, `date_of_birth`, `gender`, `address`, `district`, `subdistrict`, `latitude`, `longitude`, `diagnosis_date`, `status`, `symptoms`, `treatment_notes`, `doctor_name`, `hospital_name`, `created_at`, `updated_at`) VALUES
(1, 'Pasien AU 1', 'AU001', '1993-05-12', 'female', 'Lhoksukon, Aceh Utara', 'Aceh Utara', 'Lhoksukon', '5.02843000', '97.34080760', '2024-04-08', 'active', NULL, NULL, 'Dr. AU 20', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(2, 'Pasien AU 2', 'AU002', '1980-01-12', 'male', 'Matangkuli, Aceh Utara', 'Aceh Utara', 'Matangkuli', '5.03500910', '97.27571960', '2024-10-01', 'active', NULL, NULL, 'Dr. AU 12', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(3, 'Pasien AU 3', 'AU003', '1978-01-19', 'male', 'Langkahan, Aceh Utara', 'Aceh Utara', 'Langkahan', '4.92347220', '97.44898550', '2024-05-09', 'recovered', NULL, NULL, 'Dr. AU 13', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(4, 'Pasien AU 4', 'AU004', '1980-02-02', 'male', 'Paya Bakong, Aceh Utara', 'Aceh Utara', 'Paya Bakong', '4.93509350', '97.22089570', '2024-09-17', 'recovered', NULL, NULL, 'Dr. AU 15', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(5, 'Pasien AU 5', 'AU005', '1997-08-10', 'female', 'Samudera, Aceh Utara', 'Aceh Utara', 'Samudera', '5.13869780', '97.21234460', '2024-03-04', 'recovered', NULL, NULL, 'Dr. AU 11', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(6, 'Pasien AU 6', 'AU006', '1956-12-03', 'female', 'Syamtalira Aron, Aceh Utara', 'Aceh Utara', 'Syamtalira Aron', '5.09753500', '97.25206960', '2024-10-08', 'recovered', NULL, NULL, 'Dr. AU 13', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(7, 'Pasien AU 7', 'AU007', '1965-09-18', 'female', 'Lhoksukon, Aceh Utara', 'Aceh Utara', 'Lhoksukon', '5.02843000', '97.34080760', '2024-09-17', 'recovered', NULL, NULL, 'Dr. AU 1', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(8, 'Pasien AU 8', 'AU008', '1961-01-26', 'female', 'Paya Bakong, Aceh Utara', 'Aceh Utara', 'Paya Bakong', '4.93509350', '97.22089570', '2024-02-22', 'recovered', NULL, NULL, 'Dr. AU 2', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(9, 'Pasien AU 9', 'AU009', '1998-01-01', 'male', 'Syamtalira Bayu, Aceh Utara', 'Aceh Utara', 'Syamtalira Bayu', '5.08234040', '97.18124770', '2024-08-10', 'recovered', NULL, NULL, 'Dr. AU 4', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(10, 'Pasien AU 10', 'AU010', '1963-05-10', 'male', 'Tanah Pasir, Aceh Utara', 'Aceh Utara', 'Tanah Pasir', '5.13031710', '97.24734010', '2024-10-11', 'active', NULL, NULL, 'Dr. AU 10', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(11, 'Pasien AU 11', 'AU011', '1967-07-10', 'male', 'Langkahan, Aceh Utara', 'Aceh Utara', 'Langkahan', '4.92347220', '97.44898550', '2024-05-07', 'treatment', NULL, NULL, 'Dr. AU 14', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(13, 'Pasien AU 13', 'AU013', '1991-12-11', 'female', 'Tanah Jambo Aye, Aceh Utara', 'Aceh Utara', 'Tanah Jambo Aye', '5.08570180', '97.45729110', '2024-06-03', 'recovered', NULL, NULL, 'Dr. AU 15', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(14, 'Pasien AU 14', 'AU014', '1982-06-21', 'male', 'Baktiya, Aceh Utara', 'Aceh Utara', 'Baktiya', '5.07207530', '97.40788960', '2024-05-16', 'treatment', NULL, NULL, 'Dr. AU 13', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(15, 'Pasien AU 15', 'AU015', '1971-05-18', 'female', 'Paya Bakong, Aceh Utara', 'Aceh Utara', 'Paya Bakong', '4.93509350', '97.22089570', '2024-05-26', 'active', NULL, NULL, 'Dr. AU 13', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(16, 'Pasien AU 16', 'AU016', '1981-08-28', 'male', 'Syamtalira Bayu, Aceh Utara', 'Aceh Utara', 'Syamtalira Bayu', '5.08234040', '97.18124770', '2024-05-31', 'recovered', NULL, NULL, 'Dr. AU 9', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(17, 'Pasien AU 17', 'AU017', '1976-01-12', 'male', 'Syamtalira Aron, Aceh Utara', 'Aceh Utara', 'Syamtalira Aron', '5.09753500', '97.25206960', '2024-11-08', 'treatment', NULL, NULL, 'Dr. AU 6', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(18, 'Pasien AU 18', 'AU018', '1972-02-20', 'female', 'Matangkuli, Aceh Utara', 'Aceh Utara', 'Matangkuli', '5.03500910', '97.27571960', '2024-07-25', 'treatment', NULL, NULL, 'Dr. AU 5', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(19, 'Pasien AU 19', 'AU019', '1996-11-02', 'male', 'Nibong, Aceh Utara', 'Aceh Utara', 'Nibong', '5.05376510', '97.23905320', '2024-04-16', 'deceased', NULL, NULL, 'Dr. AU 5', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(20, 'Pasien AU 20', 'AU020', '1977-04-02', 'female', 'Dewantara, Aceh Utara', 'Aceh Utara', 'Dewantara', '5.23543760', '97.01814200', '2024-10-21', 'active', NULL, NULL, 'Dr. AU 14', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(21, 'Pasien AU 21', 'AU021', '1973-03-31', 'female', 'Baktiya, Aceh Utara', 'Aceh Utara', 'Baktiya', '5.07207530', '97.40788960', '2024-06-18', 'treatment', NULL, NULL, 'Dr. AU 16', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(22, 'Pasien AU 22', 'AU022', '1955-10-18', 'male', 'Meurah Mulia, Aceh Utara', 'Aceh Utara', 'Meurah Mulia', '4.98851020', '97.14679350', '2024-09-28', 'recovered', NULL, NULL, 'Dr. AU 17', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(23, 'Pasien AU 23', 'AU023', '2005-08-12', 'female', 'Tanah Luas, Aceh Utara', 'Aceh Utara', 'Tanah Luas', '5.02064600', '97.22490560', '2024-11-19', 'treatment', NULL, NULL, 'Dr. AU 15', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(24, 'Pasien AU 24', 'AU024', '1999-06-30', 'male', 'Sawang, Aceh Utara', 'Aceh Utara', 'Sawang', '5.10235143', '97.09271099', '2024-08-26', 'deceased', NULL, NULL, 'Dr. AU 17', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(25, 'Pasien AU 25', 'AU025', '1988-06-29', 'male', 'Tanah Luas, Aceh Utara', 'Aceh Utara', 'Tanah Luas', '5.02064600', '97.22490560', '2024-11-18', 'active', NULL, NULL, 'Dr. AU 18', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(26, 'Pasien AU 26', 'AU026', '1992-11-19', 'female', 'Lhoksukon, Aceh Utara', 'Aceh Utara', 'Lhoksukon', '5.02843000', '97.34080760', '2024-05-28', 'recovered', NULL, NULL, 'Dr. AU 17', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(27, 'Pasien AU 27', 'AU027', '2007-10-29', 'male', 'Langkahan, Aceh Utara', 'Aceh Utara', 'Langkahan', '4.92347220', '97.44898550', '2024-05-28', 'recovered', NULL, NULL, 'Dr. AU 19', 'RSUD Cut Meutia', '2025-09-26 03:09:03', '2025-09-26 03:09:03'),
(28, 'Pasien AU 28', 'AU028', '1978-06-21', 'male', 'Langkahan, Aceh Utara', 'Aceh Utara', 'Langkahan', '4.92347220', '97.44898550', '2024-09-13', 'active', NULL, NULL, 'Dr. AU 17', 'RSUD Cut Meutia', '2025-09-26 03:09:04', '2025-09-26 03:09:04'),
(30, 'Pasien AU 30', 'AU030', '1985-09-27', 'female', 'Sawang, Aceh Utara', 'Aceh Utara', 'Sawang', '5.10235143', '97.09271099', '2024-02-21', 'deceased', NULL, NULL, 'Dr. AU 19', 'RSUD Cut Meutia', '2025-09-26 03:09:04', '2025-09-26 03:09:04'),
(31, 'Pasien AU 31', 'AU031', '1960-04-17', 'female', 'Syamtalira Bayu, Aceh Utara', 'Aceh Utara', 'Syamtalira Bayu', '5.08234040', '97.18124770', '2024-01-24', 'recovered', NULL, NULL, 'Dr. AU 5', 'RSUD Cut Meutia', '2025-09-26 03:09:04', '2025-09-26 03:09:04'),
(32, 'Pasien AU 32', 'AU032', '2010-09-25', 'female', 'Samudera, Aceh Utara', 'Aceh Utara', 'Samudera', '5.13869780', '97.21234460', '2024-04-25', 'active', NULL, NULL, 'Dr. AU 12', 'RSUD Cut Meutia', '2025-09-26 03:09:04', '2025-09-26 03:09:04'),
(33, 'Pasien AU 33', 'AU033', '1958-03-07', 'male', 'Baktiya, Aceh Utara', 'Aceh Utara', 'Baktiya', '5.07207530', '97.40788960', '2024-03-24', 'active', NULL, NULL, 'Dr. AU 17', 'RSUD Cut Meutia', '2025-09-26 03:09:04', '2025-09-26 03:09:04'),
(34, 'Pasien AU 34', 'AU034', '1998-09-25', 'male', 'Paya Bakong, Aceh Utara', 'Aceh Utara', 'Paya Bakong', '4.93509350', '97.22089570', '2024-06-05', 'treatment', NULL, NULL, 'Dr. AU 16', 'RSUD Cut Meutia', '2025-09-26 03:09:04', '2025-09-26 03:09:04'),
(35, 'Pasien AU 35', 'AU035', '2006-10-15', 'female', 'Tanah Pasir, Aceh Utara', 'Aceh Utara', 'Tanah Pasir', '5.13031710', '97.24734010', '2024-04-21', 'deceased', NULL, NULL, 'Dr. AU 7', 'RSUD Cut Meutia', '2025-09-26 03:09:04', '2025-09-26 03:09:04'),
(36, 'Pasien AU 36', 'AU036', '1970-06-28', 'male', 'Muara Batu, Aceh Utara', 'Aceh Utara', 'Muara Batu', '5.19179193', '97.12595739', '2024-08-20', 'treatment', NULL, NULL, 'Dr. AU 9', 'RSUD Cut Meutia', '2025-09-26 03:09:04', '2025-09-26 03:09:04'),
(37, 'Pasien AU 37', 'AU037', '1995-02-25', 'female', 'Baktiya Barat, Aceh Utara', 'Aceh Utara', 'Baktiya Barat', '5.12938770', '97.34332050', '2024-10-08', 'active', NULL, NULL, 'Dr. AU 6', 'RSUD Cut Meutia', '2025-09-26 03:09:04', '2025-09-26 03:09:04'),
(38, 'Pasien AU 38', 'AU038', '1985-05-09', 'male', 'Paya Bakong, Aceh Utara', 'Aceh Utara', 'Paya Bakong', '4.93509350', '97.22089570', '2024-04-17', 'deceased', NULL, NULL, 'Dr. AU 9', 'RSUD Cut Meutia', '2025-09-26 03:09:04', '2025-09-26 03:09:04'),
(39, 'Pasien AU 39', 'AU039', '1975-09-02', 'male', 'Syamtalira Bayu, Aceh Utara', 'Aceh Utara', 'Syamtalira Bayu', '5.08234040', '97.18124770', '2024-08-08', 'deceased', NULL, NULL, 'Dr. AU 5', 'RSUD Cut Meutia', '2025-09-26 03:09:04', '2025-09-26 03:09:04'),
(40, 'Pasien AU 40', 'AU040', '1974-07-04', 'female', 'Paya Bakong, Aceh Utara', 'Aceh Utara', 'Paya Bakong', '4.93509350', '97.22089570', '2024-03-13', 'treatment', NULL, NULL, 'Dr. AU 4', 'RSUD Cut Meutia', '2025-09-26 03:09:04', '2025-09-26 03:09:04');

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
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin TBC', 'admin@tbc.com', '2025-09-26 03:08:58', '$2y$12$WY8JMmqsUlYJMB5bS197IOKd4a3iLBhyMjiXK/WYWIuYkgM9DS.9K', '7SKt9tLCczn0TYBqdf0BdsRraiDzJR1Qn0NMyxZknNQFOHkuWAvVs2y6iP4r', '2025-09-26 03:08:59', '2025-09-26 03:08:59');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tbc_cases`
--
ALTER TABLE `tbc_cases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tbc_cases_patient_id_unique` (`patient_id`);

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
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbc_cases`
--
ALTER TABLE `tbc_cases`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
