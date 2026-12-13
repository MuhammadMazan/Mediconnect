-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2026 at 11:37 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mediconnect_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `hospital_id` bigint(20) UNSIGNED NOT NULL,
  `appointment_date` date NOT NULL,
  `token_number` int(10) UNSIGNED NOT NULL,
  `estimated_time` time NOT NULL,
  `status` enum('booked','serving','completed','missed','cancelled') NOT NULL DEFAULT 'booked',
  `symptoms` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `hospital_id`, `appointment_date`, `token_number`, `estimated_time`, `status`, `symptoms`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2026-12-09', 1, '09:00:00', 'completed', 'Mild fever and sore throat for 2 days', '2026-12-12 15:55:39', '2026-12-12 15:55:39'),
(2, 1, 1, 1, '2026-12-12', 1, '09:00:00', 'serving', NULL, '2026-12-12 16:25:17', '2026-12-12 16:33:50'),
(3, 1, 4, 5, '2026-12-12', 1, '11:00:00', 'booked', NULL, '2026-12-12 16:48:41', '2026-12-12 16:48:41'),
(4, 1, 1, 1, '2026-12-13', 1, '09:00:00', 'booked', NULL, '2026-12-12 16:59:09', '2026-12-12 16:59:09');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 'Bilal Ahmed', 'bilal@example.com', 'OPD Timing Inquiry', 'Are evening OPD tokens available on weekends at Sheikh Zayed Hospital?', 0, '2026-12-12 15:55:39', '2026-12-12 15:55:39'),
(2, 'Muhammad Mazan', 'chmazanryk91@gmail.com', 'OPD', 'Time?', 1, '2026-12-12 16:16:51', '2026-12-12 17:03:58'),
(3, 'Ali Hassan', 'patient@mediconnect.pk', 'opd', 'time', 1, '2026-12-12 17:00:36', '2026-12-12 17:03:52');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hospital_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `hospital_id`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'General Medicine', 'Diagnosis and treatment of fever, infections, diabetes, and blood pressure.', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(2, 2, 'Cardiology', 'Heart and blood vessel care, ECG, and hypertension management.', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(3, 3, 'Pediatrics', 'Child healthcare, vaccinations, and pediatric OPD.', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(4, 4, 'Cardiology', 'Specialized cardiac outpatient department.', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(5, 5, 'Dermatology', 'Skin, hair, and allergy treatments.', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `specialty` varchar(255) NOT NULL,
  `qualification` varchar(255) NOT NULL,
  `experience_years` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `phone` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `user_id`, `department_id`, `specialty`, `qualification`, `experience_years`, `phone`, `bio`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'General Physician', 'MBBS, FCPS (Medicine)', 9, '0300-1112233', 'Senior General Physician specializing in internal medicine, seasonal fevers, and chronic disease care.', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(2, 3, 3, 'Pediatrician', 'MBBS, DCH, FCPS (Pediatrics)', 7, '0301-2223344', 'Child specialist focused on newborn care, nutrition, and childhood infections.', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(3, 4, 4, 'Cardiologist', 'MBBS, FCPS (Cardiology)', 12, '0302-3334455', 'Consultant Cardiologist treating hypertension, chest pain, and heart rhythm disorders.', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(4, 5, 5, 'Dermatologist', 'MBBS, MCPS (Dermatology)', 6, '0303-4445566', 'Specialist in clinical dermatology, eczema, acne, and skin allergies.', 1, '2026-12-12 15:55:39', '2026-12-12 15:55:39');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_hospital`
--

CREATE TABLE `doctor_hospital` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `hospital_id` bigint(20) UNSIGNED NOT NULL,
  `fee` decimal(8,2) NOT NULL DEFAULT 1000.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctor_hospital`
--

INSERT INTO `doctor_hospital` (`id`, `doctor_id`, `hospital_id`, `fee`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1000.00, 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(2, 1, 2, 1500.00, 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(3, 2, 3, 800.00, 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(4, 3, 4, 1200.00, 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(5, 4, 5, 2500.00, 1, '2026-12-12 15:55:39', '2026-12-12 15:55:39');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

CREATE TABLE `hospitals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` enum('Government','Private') NOT NULL,
  `city` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hospitals`
--

INSERT INTO `hospitals` (`id`, `name`, `category`, `city`, `address`, `phone`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Sheikh Zayed Medical College & Hospital', 'Government', 'Rahim Yar Khan', 'Jail Road, Rahim Yar Khan', '068-9230161', 'Major tertiary care teaching hospital serving Rahim Yar Khan and surrounding districts.', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(2, 'Al-Shifa Medical Complex', 'Private', 'Rahim Yar Khan', 'Hospital Road, Rahim Yar Khan', '068-5874411', 'Modern private multi-specialty hospital with outpatient clinics and diagnostic labs.', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(3, 'Bahawal Victoria Hospital', 'Government', 'Bahawalpur', 'Circular Road, Bahawalpur', '062-9250431', 'Historic public sector teaching hospital providing affordable specialist OPD care.', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(4, 'Nishtar Hospital', 'Government', 'Multan', 'Nishtar Road, Multan', '061-9200231', 'Largest public healthcare facility in South Punjab with specialized departments.', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(5, 'Doctors Hospital & Medical Center', 'Private', 'Lahore', '152-G/1 Canal Bank, Johar Town, Lahore', '042-35302701', 'Leading private healthcare center offering specialist consultations and diagnostics.', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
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
-- Table structure for table `medical_records`
--

CREATE TABLE `medical_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `appointment_id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `diagnosis` text NOT NULL,
  `prescription` text NOT NULL,
  `notes` text DEFAULT NULL,
  `next_visit_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medical_records`
--

INSERT INTO `medical_records` (`id`, `appointment_id`, `patient_id`, `doctor_id`, `diagnosis`, `prescription`, `notes`, `next_visit_date`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'Acute Viral Pharyngitis', '1. Tab Panadol 500mg (1+1+1 for 3 days)\n2. Cap Amoxicillin 500mg (1+0+1 for 5 days)\n3. Warm saline gargles twice daily', 'Drink plenty of fluids and take rest.', '2026-12-19', '2026-12-12 15:55:39', '2026-12-12 15:55:39');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_01_000001_add_role_and_status_to_users_table', 2),
(5, '2026_01_01_000002_create_patients_table', 2),
(6, '2026_01_01_000003_create_hospitals_table', 2),
(7, '2026_01_01_000004_create_departments_table', 2),
(8, '2026_01_01_000005_create_doctors_table', 2),
(9, '2026_01_01_000006_create_doctor_hospital_table', 2),
(10, '2026_01_01_000007_create_schedules_table', 2),
(11, '2026_01_01_000008_create_appointments_table', 2),
(12, '2026_01_01_000009_create_medical_records_table', 2),
(13, '2026_01_01_000010_create_reviews_table', 2),
(14, '2026_01_01_000011_create_contact_messages_table', 2);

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
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `age` int(10) UNSIGNED DEFAULT NULL,
  `blood_group` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `user_id`, `phone`, `gender`, `age`, `blood_group`, `city`, `address`, `created_at`, `updated_at`) VALUES
(1, 6, '0304-5556677', 'Male', 24, 'B+', 'Rahim Yar Khan', 'Model Town, Rahim Yar Khan', '2026-12-12 15:55:39', '2026-12-12 15:55:39');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `appointment_id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `appointment_id`, `patient_id`, `doctor_id`, `rating`, `comment`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 5, 'Very polite doctor and clear prescription. Token system saved a lot of waiting time.', '2026-12-12 15:55:39', '2026-12-12 15:55:39');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `hospital_id` bigint(20) UNSIGNED NOT NULL,
  `day_of_week` varchar(255) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `doctor_id`, `hospital_id`, `day_of_week`, `start_time`, `end_time`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Monday', '09:00:00', '23:00:00', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(2, 1, 1, 'Tuesday', '09:00:00', '23:00:00', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(3, 1, 1, 'Wednesday', '09:00:00', '23:00:00', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(4, 1, 1, 'Thursday', '09:00:00', '23:00:00', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(5, 1, 1, 'Friday', '09:00:00', '23:00:00', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(6, 1, 1, 'Saturday', '09:00:00', '23:00:00', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(7, 1, 1, 'Sunday', '09:00:00', '23:00:00', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(8, 2, 3, 'Monday', '10:00:00', '15:00:00', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(9, 2, 3, 'Wednesday', '10:00:00', '15:00:00', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(10, 2, 3, 'Friday', '10:00:00', '15:00:00', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(11, 3, 4, 'Tuesday', '14:00:00', '20:00:00', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(12, 3, 4, 'Thursday', '14:00:00', '20:00:00', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(13, 3, 4, 'Saturday', '14:00:00', '20:00:00', 1, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(14, 4, 5, 'Monday', '11:00:00', '18:00:00', 1, '2026-12-12 15:55:39', '2026-12-12 15:55:39'),
(15, 4, 5, 'Tuesday', '11:00:00', '18:00:00', 1, '2026-12-12 15:55:39', '2026-12-12 15:55:39'),
(16, 4, 5, 'Thursday', '11:00:00', '18:00:00', 1, '2026-12-12 15:55:39', '2026-12-12 15:55:39'),
(17, 4, 5, 'Saturday', '11:00:00', '18:00:00', 1, '2026-12-12 15:55:39', '2026-12-12 15:55:39');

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
('BgKiWD0zsPoDMLLp6DLu55bdjIkiBlvjXmGEW7xv', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJhTExqNXZ3cW9GalNOeUdMSFM1MXpUVzBJVGRCNnFZU2l3VXdZMnFxIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6ImhvbWUifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjYsInBhc3N3b3JkX2hhc2hfd2ViIjoiYzMwNTI2NTk2M2RkMTliNjM1MjU5M2JhYWZhOTM4YzhlNTU0NWNjYzVjZmY2NTE2NGE5MDllYzM3MTVmMTJjMCJ9', 1797113196);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('patient','doctor','admin') NOT NULL DEFAULT 'patient',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'System Admin', 'admin@mediconnect.pk', NULL, '$2y$12$h5YAZNzQN.RGJAv3I09Hl.Ydw7uzQxKqBPKUS7X80mzSeEe6xzlKe', 'admin', 1, NULL, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(2, 'Dr. Ahmed Raza', 'doctor@mediconnect.pk', NULL, '$2y$12$CIyXpSSv.p43yVs1dMJCl.ed4eRwMiEFxpakG2bkZA5psVmlwhwEq', 'doctor', 1, NULL, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(3, 'Dr. Sara Khan', 'sara@mediconnect.pk', NULL, '$2y$12$.hYbHOHbYyN0zAKH50JWguO0hatmC9Qqp1kiOBupQzet84iK7MYp2', 'doctor', 1, NULL, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(4, 'Dr. Usman Tariq', 'usman@mediconnect.pk', NULL, '$2y$12$uhe5TRbh3LFqKTjSA94cMO.LBjv/nKM2sTxSo4xcagGxuxQn7Cos2', 'doctor', 1, NULL, '2026-12-12 15:55:38', '2026-12-12 15:55:38'),
(5, 'Dr. Ayesha Malik', 'ayesha@mediconnect.pk', NULL, '$2y$12$qpSoLlZ4jQfW1yv3PVzjGe6uyR9GQYYyCcEiVKGJiAQQxDKykzVf2', 'doctor', 1, NULL, '2026-12-12 15:55:39', '2026-12-12 15:55:39'),
(6, 'Ali Hassan', 'patient@mediconnect.pk', NULL, '$2y$12$JmUZchr0bgFCWwLSGm1Ddu4ztRizDSQh0HZ0BmkSpFLfeiRY9yomm', 'patient', 1, NULL, '2026-12-12 15:55:39', '2026-12-12 15:55:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_doctor_hospital_date_token` (`doctor_id`,`hospital_id`,`appointment_date`,`token_number`),
  ADD KEY `appointments_patient_id_foreign` (`patient_id`),
  ADD KEY `appointments_hospital_id_foreign` (`hospital_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `departments_hospital_id_foreign` (`hospital_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctors_user_id_foreign` (`user_id`),
  ADD KEY `doctors_department_id_foreign` (`department_id`);

--
-- Indexes for table `doctor_hospital`
--
ALTER TABLE `doctor_hospital`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `doctor_hospital_doctor_id_hospital_id_unique` (`doctor_id`,`hospital_id`),
  ADD KEY `doctor_hospital_hospital_id_foreign` (`hospital_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `medical_records_appointment_id_unique` (`appointment_id`),
  ADD KEY `medical_records_patient_id_foreign` (`patient_id`),
  ADD KEY `medical_records_doctor_id_foreign` (`doctor_id`);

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
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patients_user_id_foreign` (`user_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reviews_appointment_id_unique` (`appointment_id`),
  ADD KEY `reviews_patient_id_foreign` (`patient_id`),
  ADD KEY `reviews_doctor_id_foreign` (`doctor_id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `schedules_doctor_id_foreign` (`doctor_id`),
  ADD KEY `schedules_hospital_id_foreign` (`hospital_id`);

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `doctor_hospital`
--
ALTER TABLE `doctor_hospital`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hospitals`
--
ALTER TABLE `hospitals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medical_records`
--
ALTER TABLE `medical_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_hospital_id_foreign` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `departments_hospital_id_foreign` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `doctors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `doctor_hospital`
--
ALTER TABLE `doctor_hospital`
  ADD CONSTRAINT `doctor_hospital_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `doctor_hospital_hospital_id_foreign` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD CONSTRAINT `medical_records_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medical_records_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medical_records_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_hospital_id_foreign` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
