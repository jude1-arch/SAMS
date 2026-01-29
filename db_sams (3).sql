-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 23, 2025 at 03:15 PM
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
-- Database: `db_sams`
--

-- --------------------------------------------------------

--
-- Table structure for table `activated_semesters`
--

CREATE TABLE `activated_semesters` (
  `id` bigint(20) NOT NULL,
  `semester_id` bigint(20) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activated_semesters`
--

INSERT INTO `activated_semesters` (`id`, `semester_id`, `created_at`) VALUES
(1, 1, '2025-10-18 22:40:36'),
(2, 3, '2025-10-18 22:56:19'),
(3, 4, '2025-10-18 22:56:19'),
(4, 5, '2025-10-18 22:56:19'),
(5, 6, '2025-10-18 22:56:19'),
(6, 7, '2025-10-18 22:56:19'),
(7, 8, '2025-10-18 22:56:19'),
(8, 9, '2025-10-18 22:56:19'),
(14, 10, '2025-10-19 05:39:24');

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(100) NOT NULL COMMENT 'The action performed (CREATE, UPDATE, DELETE, LOGIN, LOGOUT, etc.)',
  `resource` varchar(100) NOT NULL COMMENT 'The resource/entity affected (User, Application, Scholarship, etc.)',
  `resource_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'The ID of the resource affected',
  `description` text DEFAULT NULL COMMENT 'Human readable description of the action',
  `ip_address` varchar(45) DEFAULT NULL COMMENT 'IP address of the user',
  `user_agent` text DEFAULT NULL COMMENT 'User agent string from browser',
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Additional data about the action (old values, new values, etc.)' CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `resource`, `resource_id`, `description`, `ip_address`, `user_agent`, `metadata`, `created_at`) VALUES
(1, 1, 'LOGOUT', 'User', 1, 'User \'superadmin\' logged out', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 22:12:25'),
(2, 1, 'LOGIN', 'User', 1, 'User \'superadmin\' logged in successfully', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 22:12:43'),
(3, 1, 'SYSTEM', 'System', NULL, 'Cleaned up 0 old activity logs (keeping last 365 days)', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '{\"days_kept\": 365, \"deleted_count\": 0}', '2025-11-06 22:15:41'),
(4, 1, 'SYSTEM', 'System', NULL, 'Cleaned up 0 old activity logs (keeping last 30 days)', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '{\"days_kept\": 30, \"deleted_count\": 0}', '2025-11-06 22:16:06'),
(5, 1, 'DOWNLOAD_TEMPLATE', 'Student', NULL, 'Downloaded student import template', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 22:46:13'),
(6, 1, 'CREATE_CAMPUS_ADMIN', 'User', 23, 'Created new campus admin', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '{\"campusId\": 2, \"lastName\": \"asdads\", \"username\": \"asd.asdads\", \"firstName\": \"asd\", \"middleName\": \"asdad\"}', '2025-11-06 22:49:57'),
(7, 1, 'LOGOUT', 'User', 1, 'User \'superadmin\' logged out', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 22:53:36'),
(8, 2, 'LOGIN', 'User', 2, 'User \'head_admin\' logged in successfully', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 22:53:41'),
(9, 2, 'LOGOUT', 'User', 2, 'User \'head_admin\' logged out', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 22:56:02'),
(10, 1, 'LOGIN', 'User', 1, 'User \'superadmin\' logged in successfully', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 22:56:07'),
(11, 1, 'LOGOUT', 'User', 1, 'User \'superadmin\' logged out', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 22:56:32'),
(12, 20, 'LOGIN', 'User', 20, 'User \'2020-00015\' logged in successfully', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 23:08:35'),
(13, 20, 'UPDATE', 'StudentProfile', 20, 'Updated personal profile information', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 23:33:50'),
(14, 20, 'UPLOAD', 'StudentAvatar', 20, 'Uploaded file: avatar_20_1762472286.jpg', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '{\"filename\": \"avatar_20_1762472286.jpg\"}', '2025-11-06 23:38:06'),
(15, 20, 'DELETE', 'StudentAvatar', 20, 'Removed profile avatar', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 23:40:21'),
(16, 20, 'UPLOAD', 'StudentAvatar', 20, 'Uploaded file: avatar_20_1762472429.jpg', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '{\"filename\": \"avatar_20_1762472429.jpg\"}', '2025-11-06 23:40:29'),
(17, 20, 'LOGOUT', 'User', 20, 'User \'2020-00015\' logged out', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 23:43:27'),
(18, 20, 'LOGIN', 'User', 20, 'User \'2020-00015\' logged in successfully', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 23:43:50'),
(19, 20, 'DELETE', 'StudentAvatar', 20, 'Removed profile avatar', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 23:45:46'),
(20, 20, 'UPLOAD', 'StudentAvatar', 20, 'Uploaded file: avatar_20_1762472922.jpg', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '{\"filename\": \"avatar_20_1762472922.jpg\"}', '2025-11-06 23:48:42'),
(21, 20, 'LOGOUT', 'User', 20, 'User \'2020-00015\' logged out', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 23:51:40'),
(22, NULL, 'LOGIN_FAILED', 'User', NULL, 'Failed login attempt for user \'avatar_20_1762472286.jpg\'', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 23:52:07'),
(23, 20, 'LOGIN', 'User', 20, 'User \'2020-00015\' logged in successfully', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-06 23:52:16'),
(24, 20, 'UPDATE', 'StudentProfile', 20, 'Updated personal profile information', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 00:03:14'),
(25, 20, 'LOGOUT', 'User', 20, 'User \'2020-00015\' logged out', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 00:04:43'),
(26, 1, 'LOGIN', 'User', 1, 'User \'superadmin\' logged in successfully', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 00:05:33'),
(27, 20, 'LOGIN', 'User', 20, 'User \'2020-00015\' logged in successfully', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 00:08:18'),
(28, 20, 'UPDATE', 'StudentProfile', 20, 'Updated personal profile information', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '{\"email\": \"mel.asuncion.mina@gmail.com\", \"address\": \"Brgy. San Juan, Santo Nino\", \"religion_id\": 9, \"contact_number\": \"09955853167\", \"civil_status_id\": 3, \"sibling_order_id\": 7, \"indigenous_affiliation_id\": 6, \"parents_monthly_income_id\": 4}', '2025-11-07 00:08:39'),
(29, 20, 'LOGOUT', 'User', 20, 'User \'2020-00015\' logged out', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 00:13:47'),
(30, 20, 'LOGIN', 'User', 20, 'User \'2020-00015\' logged in successfully', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 00:14:18'),
(31, 20, 'LOGOUT', 'User', 20, 'User \'2020-00015\' logged out', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 00:15:02'),
(32, NULL, 'PASSWORD_RESET_REQUESTED', 'User', 20, 'Password reset requested for student ID: 2020-00015', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 00:31:37'),
(33, NULL, 'PASSWORD_RESET_REQUESTED', 'User', 20, 'Password reset requested for student ID: 2020-00015', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 00:39:29'),
(34, NULL, 'PASSWORD_RESET_COMPLETED', 'User', 20, 'Password successfully reset for student ID: 2020-00015', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 00:48:59'),
(35, NULL, 'LOGIN_FAILED', 'User', NULL, 'Failed login attempt for user \'2020-00015\'', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 00:49:16'),
(36, 20, 'LOGIN', 'User', 20, 'User \'2020-00015\' logged in successfully', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 00:49:22'),
(37, 20, 'LOGOUT', 'User', 20, 'User \'2020-00015\' logged out', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 00:49:31'),
(38, 1, 'LOGIN', 'User', 1, 'User \'superadmin\' logged in successfully', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 00:49:36'),
(39, 1, 'LOGOUT', 'User', 1, 'User \'superadmin\' logged out', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 00:50:20'),
(40, 1, 'RESTORE_ARCHIVED_STUDENT', 'Archive', NULL, 'Restored archived student with ID: 23', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 01:03:51'),
(41, 1, 'LOGOUT', 'User', 1, 'User \'superadmin\' logged out', '::1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-07 01:04:01'),
(42, 25, 'LOGOUT', 'User', 25, 'User \'jude.michael\' logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', NULL, '2025-11-19 09:14:51'),
(43, 1, 'LOGIN', 'User', 1, 'User \'superadmin\' logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', NULL, '2025-11-19 09:14:58'),
(44, 27, 'LOGOUT', 'User', 27, 'User \'2221111\' logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-19 09:33:13'),
(45, NULL, 'LOGIN_FAILED', 'User', NULL, 'Failed login attempt for user \'123123\'', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-19 09:33:18'),
(46, NULL, 'LOGIN_FAILED', 'User', NULL, 'Failed login attempt for user \'jude.michael\'', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-19 09:33:46'),
(47, 1, 'BULK_IMPORT', 'Student', NULL, 'Bulk imported students', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '{\"imported_count\":500,\"failed_count\":0,\"total_count\":500,\"failed_data\":[]}', '2025-11-19 09:33:53'),
(48, 2, 'LOGIN', 'User', 2, 'User \'head_admin\' logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-19 09:33:54'),
(49, 2, 'CREATE_CAMPUS_ADMIN', 'User', 24, 'Created new campus admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '{\"firstName\":\"jude\",\"middleName\":\"\",\"lastName\":\"michael\",\"campusId\":1,\"username\":\"jude.michael\"}', '2025-11-19 09:34:17'),
(50, 2, 'LOGOUT', 'User', 2, 'User \'head_admin\' logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-19 11:09:09'),
(51, NULL, 'ACCOUNT_ACTIVATION', 'User', NULL, 'Account activated for student ID No: STU20250001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-19 11:10:22'),
(52, 25, 'LOGIN', 'User', 25, 'User \'STU20250001\' logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, '2025-11-19 11:10:42'),
(53, 25, 'APPLICATION_SUBMISSION', 'Application', NULL, 'Submitted scholarship application for Nichole Krueger', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '{\"application_id\":\"1\",\"student_id_no\":\"STU20250001\",\"status\":\"Pending\",\"is_renewal\":0,\"student_first_name\":\"Nichole\",\"student_last_name\":\"Krueger\",\"scholarship_id\":\"31\"}', '2025-11-19 11:11:20');

-- --------------------------------------------------------

--
-- Table structure for table `admin_profile`
--

CREATE TABLE `admin_profile` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_profile`
--

INSERT INTO `admin_profile` (`id`, `first_name`, `middle_name`, `last_name`, `user_id`, `created_at`) VALUES
(2, 'Admin 1', NULL, 'Last Name', 1, '2025-09-01 06:45:45'),
(3, 'Admin 2', NULL, 'Name last', 2, '2025-09-02 09:21:40'),
(7, 'Carla Marie', 'L', 'Sumigad', 9, '2025-10-04 23:37:26'),
(9, 'Roger', 'P', 'Rumpon', 11, '2025-10-04 23:40:13'),
(10, 'Froilan', 'A', 'Pacris Jr', 12, '2025-10-04 23:40:58'),
(11, 'Policarpio', 'L', 'Mabborang Jr', 13, '2025-10-04 23:41:38'),
(12, 'Florante Victor', 'M', 'Balatico', 14, '2025-10-04 23:42:16'),
(13, 'Hitler', 'C', 'Dangatan', 15, '2025-10-04 23:42:42'),
(14, 'Rodel Francisco', 'T', 'Alegado', 16, '2025-10-04 23:43:16'),
(15, 'Ma Haidee', 'A', 'Mabborang', 17, '2025-10-04 23:43:53'),
(16, 't', 't', 't', 22, '2025-11-06 22:47:09'),
(17, 'asd', 'asdad', 'asdads', 23, '2025-11-06 22:49:57'),
(18, 'jude', '', 'michael', 24, '2025-11-19 09:34:17');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` bigint(20) NOT NULL,
  `status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `is_renewal` tinyint(1) NOT NULL DEFAULT 0,
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `rejection_remarks` varchar(255) DEFAULT NULL,
  `student_id_no` varchar(100) NOT NULL,
  `student_first_name` varchar(100) NOT NULL,
  `student_middle_name` varchar(100) DEFAULT NULL,
  `student_last_name` varchar(100) NOT NULL,
  `student_suffix` varchar(100) DEFAULT NULL,
  `student_sex` varchar(100) NOT NULL,
  `student_birthdate` varchar(100) NOT NULL,
  `student_age` int(11) NOT NULL,
  `student_email` varchar(100) DEFAULT NULL,
  `student_contact_number` varchar(50) NOT NULL,
  `student_civil_status` varchar(100) DEFAULT NULL,
  `student_religion` varchar(100) DEFAULT NULL,
  `student_sibling_order` varchar(20) DEFAULT NULL,
  `student_indigenous_affiliation` varchar(100) DEFAULT NULL,
  `student_monthly_income_of_parents` varchar(100) DEFAULT NULL,
  `student_citizenship` varchar(100) NOT NULL,
  `student_address` varchar(500) NOT NULL,
  `student_year_level` varchar(10) NOT NULL,
  `student_department` varchar(100) DEFAULT NULL,
  `student_program` varchar(100) DEFAULT NULL,
  `scholarship_id` bigint(20) NOT NULL,
  `archived_at` datetime DEFAULT NULL,
  `school_year_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `status`, `is_renewal`, `approved_at`, `rejected_at`, `rejection_remarks`, `student_id_no`, `student_first_name`, `student_middle_name`, `student_last_name`, `student_suffix`, `student_sex`, `student_birthdate`, `student_age`, `student_email`, `student_contact_number`, `student_civil_status`, `student_religion`, `student_sibling_order`, `student_indigenous_affiliation`, `student_monthly_income_of_parents`, `student_citizenship`, `student_address`, `student_year_level`, `student_department`, `student_program`, `scholarship_id`, `archived_at`, `school_year_id`, `created_at`) VALUES
(1, 'Pending', 0, NULL, NULL, NULL, 'STU20250001', 'Nichole', 'Justin', 'Krueger', NULL, 'Female', '1999-05-10', 26, NULL, '09800664787', '1', '5', '4', '4', '3', 'Dual Citizenship', '014 Robbins Forest Suite 800, Michaelchester, OK 62473', '1st', 'College of Human Kinetics', 'Bachelor of Science in Exercise and Sports Sciences', 31, NULL, 10, '2025-11-19 11:11:20');

-- --------------------------------------------------------

--
-- Table structure for table `campuses`
--

CREATE TABLE `campuses` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `campuses`
--

INSERT INTO `campuses` (`id`, `name`, `address`, `is_active`, `created_at`) VALUES
(1, 'Carig', 'Tuguegarao', 1, '2025-09-03 00:18:10'),
(2, 'Andrews', 'Tuguegarao', 1, '2025-09-03 00:18:10'),
(3, 'Aparri', 'Aparri', 1, '2025-09-03 00:18:10'),
(4, 'Lasam', 'Lasam', 1, '2025-09-03 00:18:10'),
(5, 'Gonzaga', 'Gonzaga', 1, '2025-09-03 00:18:10'),
(6, 'Lal-lo', 'Lal-lo', 1, '2025-09-03 00:18:10'),
(7, 'Piat', 'Piat', 1, '2025-09-03 00:18:10'),
(8, 'Sanchez Mira', 'Sanchez Mira', 1, '2025-09-03 00:18:10'),
(9, 'Solana-lara', 'Solana', 1, '2025-09-03 00:18:10');

-- --------------------------------------------------------

--
-- Table structure for table `civil_statuses`
--

CREATE TABLE `civil_statuses` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `civil_statuses`
--

INSERT INTO `civil_statuses` (`id`, `name`, `is_active`, `created_at`) VALUES
(1, 'Single', 1, '2025-09-09 23:40:26'),
(2, 'Married', 1, '2025-09-10 17:24:55'),
(3, 'Divorced', 1, '2025-09-10 17:24:55'),
(4, 'Widowed', 1, '2025-09-10 17:24:55');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `description` varchar(100) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `campus_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `code`, `description`, `is_active`, `campus_id`, `created_at`) VALUES
(1, 'CICS', 'College of Information and Computing Sciences', 1, 1, '2025-09-06 01:57:25'),
(2, 'COEA', 'College of Engineering and Architecture', 1, 1, '2025-09-06 01:57:25'),
(3, 'CHK', 'College of Human Kinetics', 1, 1, '2025-09-06 01:57:25'),
(4, 'CPAD', 'College of Public Administration', 1, 1, '2025-09-06 01:57:25'),
(5, 'CM', 'College of Medicine', 1, 1, '2025-09-06 01:57:25'),
(6, 'CIT', 'College of Industrial Technology', 1, 1, '2025-09-06 01:57:25'),
(7, 'CVM', 'College of Veterinary Medicine', 1, 1, '2025-09-06 01:57:25'),
(8, 'CHASS', 'College of Humanities and Social Sciences', 1, 1, '2025-09-06 01:57:25'),
(9, 'CNSM', 'College of Natural Sciences and Mathematics', 1, 1, '2025-09-06 01:57:25'),
(10, 'CAHS', 'College of Allied Health Sciences', 1, 2, '2025-09-06 01:57:25'),
(11, 'CBEA', 'College of Business, Entrepreneurship and Accountancy', 1, 2, '2025-09-06 01:57:25'),
(12, 'CHM', 'College of Hospitality Management', 1, 2, '2025-09-06 01:57:25'),
(13, 'CTE', 'College of Teacher Education', 1, 2, '2025-09-06 01:57:25'),
(14, 'CBEA', 'College of Business, Entrepreneurship and Accountancy', 1, 3, '2025-09-06 01:57:25'),
(15, 'CCJE', 'College of Criminal Justice Education', 1, 3, '2025-09-06 01:57:25'),
(16, 'CFAS', 'College of Fisheries and Aquatic Sciences', 1, 3, '2025-09-06 01:57:25'),
(17, 'CHM', 'College of Hospitality Management', 1, 3, '2025-09-06 01:57:25'),
(18, 'CIT', 'College of Industrial Technology', 1, 3, '2025-09-06 01:57:25'),
(19, 'CICS', 'College of Information and Computing Sciences', 1, 3, '2025-09-06 01:57:25'),
(20, 'CTED', 'College of Teacher Education', 1, 3, '2025-09-06 01:57:25'),
(21, 'CIT', 'College of Industrial Technology', 1, 4, '2025-09-06 01:57:25'),
(22, 'CICS', 'College of Information and Computing Sciences', 1, 4, '2025-09-06 01:57:25'),
(23, 'CTED', 'College of Teacher Education', 1, 4, '2025-09-06 01:57:25'),
(24, 'CAG', 'College of Agriculture', 1, 5, '2025-09-06 01:57:25'),
(25, 'CBEA', 'College of Business, Entrepreneurship and Accountancy', 1, 5, '2025-09-06 01:57:25'),
(26, 'CHM', 'College of Hospitality Management', 1, 5, '2025-09-06 01:57:25'),
(27, 'CICS', 'College of Information and Computing Sciences', 1, 5, '2025-09-06 01:57:25'),
(28, 'CTED', 'College of Teacher Education', 1, 5, '2025-09-06 01:57:25'),
(29, 'CAG', 'College of Agriculture', 1, 6, '2025-09-06 01:57:25'),
(30, 'CHM', 'College of Hospitality Management', 1, 6, '2025-09-06 01:57:25'),
(31, 'CICS', 'College of Information and Computing Sciences', 1, 6, '2025-09-06 01:57:25'),
(32, 'CTED', 'College of Teacher Education', 1, 6, '2025-09-06 01:57:25'),
(33, 'CAG', 'College of Agriculture', 1, 7, '2025-09-06 01:57:25'),
(34, 'CCJE', 'College of Criminal Justice Education', 1, 7, '2025-09-06 01:57:25'),
(35, 'CICS', 'College of Information and Computing Sciences', 1, 7, '2025-09-06 01:57:25'),
(36, 'CTED', 'College of Teacher Education', 1, 7, '2025-09-06 01:57:25'),
(37, 'CAG', 'College of Agriculture', 1, 8, '2025-09-06 01:57:25'),
(38, 'CBEA', 'College of Business, Entrepreneurship and Accountancy', 1, 8, '2025-09-06 01:57:25'),
(39, 'CCJE', 'College of Criminal Justice Education', 1, 8, '2025-09-06 01:57:25'),
(40, 'CEA', 'College of Engineering and Architecture', 1, 8, '2025-09-06 01:57:25'),
(41, 'CHM', 'College of Hospitality Management', 1, 8, '2025-09-06 01:57:25'),
(42, 'CIT', 'College of Industrial Technology', 1, 8, '2025-09-06 01:57:25'),
(43, 'CICS', 'College of Information and Computing Sciences', 1, 8, '2025-09-06 01:57:25'),
(44, 'CTED', 'College of Teacher Education', 1, 8, '2025-09-06 01:57:25'),
(45, 'CAG', 'College of Agriculture', 1, 9, '2025-09-06 01:57:25'),
(46, 'CCJE', 'College of Criminal Justice Education', 1, 9, '2025-09-06 01:57:25'),
(47, 'CICS', 'College of Information and Computing Sciences', 1, 9, '2025-09-06 01:57:25');

-- --------------------------------------------------------

--
-- Table structure for table `email_logs`
--

CREATE TABLE `email_logs` (
  `id` bigint(20) NOT NULL,
  `recepient` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('Pending','Sent','Failed') NOT NULL DEFAULT 'Pending',
  `error_message` text DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `flood_control`
--

CREATE TABLE `flood_control` (
  `id` bigint(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `ip_address` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `failed_count` int(11) NOT NULL DEFAULT 1,
  `expires_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flood_control`
--

INSERT INTO `flood_control` (`id`, `user_id`, `ip_address`, `failed_count`, `expires_at`, `created_at`) VALUES
(5, 1, NULL, 3, '2025-11-07 05:28:23', '2025-10-19 06:33:44'),
(6, NULL, '::1', 3, '2025-11-19 17:38:46', '2025-11-07 07:52:07'),
(7, 20, NULL, 1, '2025-11-07 08:54:16', '2025-11-07 08:49:16');

-- --------------------------------------------------------

--
-- Table structure for table `indigenous_affiliations`
--

CREATE TABLE `indigenous_affiliations` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `indigenous_affiliations`
--

INSERT INTO `indigenous_affiliations` (`id`, `name`, `is_active`, `created_at`) VALUES
(1, 'Ilocano', 1, '2025-09-09 23:41:33'),
(2, 'Tagalog', 1, '2025-09-10 17:31:21'),
(3, 'Itawes', 1, '2025-09-10 17:31:21'),
(4, 'Ibanag', 1, '2025-09-10 17:31:21'),
(5, 'Igorot', 1, '2025-09-10 17:31:21'),
(6, 'Aeta', 1, '2025-09-10 17:31:21'),
(7, 'Lumad', 1, '2025-09-10 17:31:21'),
(8, 'Mangyan', 1, '2025-09-10 17:31:21'),
(9, 'Badjao', 1, '2025-09-10 17:31:21'),
(10, 'Other', 1, '2025-09-10 17:31:21');

-- --------------------------------------------------------

--
-- Table structure for table `in_app_notifications`
--

CREATE TABLE `in_app_notifications` (
  `id` bigint(20) NOT NULL,
  `title` varchar(50) NOT NULL,
  `message` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `in_app_notifications`
--

INSERT INTO `in_app_notifications` (`id`, `title`, `message`, `link`, `is_read`, `read_at`, `user_id`, `created_at`) VALUES
(1, 'New Application', 'New scholarship application submitted by Ryan Ocampo Cruz. Please review the application.', '/admin/scholarship-management/applications', 1, '2025-10-18 13:36:27', 12, '2025-10-18 05:25:36'),
(2, 'Application Approved', 'Congratulations! You\'re scholarship application has been approved.', '/my-applications/10002', 1, '2025-10-19 06:17:40', 20, '2025-10-18 22:16:09'),
(3, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 9, '2025-10-18 23:03:07'),
(4, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 11, '2025-10-18 23:03:07'),
(5, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 1, '2025-10-19 12:59:23', 12, '2025-10-18 23:03:07'),
(6, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 13, '2025-10-18 23:03:07'),
(7, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 14, '2025-10-18 23:03:08'),
(8, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 15, '2025-10-18 23:03:08'),
(9, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 16, '2025-10-18 23:03:08'),
(10, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 17, '2025-10-18 23:03:08'),
(11, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 9, '2025-10-19 05:26:06'),
(12, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 11, '2025-10-19 05:26:06'),
(13, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 1, '2025-10-19 13:46:58', 12, '2025-10-19 05:26:06'),
(14, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 13, '2025-10-19 05:26:06'),
(15, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 14, '2025-10-19 05:26:06'),
(16, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 15, '2025-10-19 05:26:06'),
(17, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 16, '2025-10-19 05:26:06'),
(18, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 17, '2025-10-19 05:26:06'),
(19, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 9, '2025-10-19 05:38:06'),
(20, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 11, '2025-10-19 05:38:06'),
(21, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 1, '2025-10-19 13:46:57', 12, '2025-10-19 05:38:06'),
(22, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 13, '2025-10-19 05:38:06'),
(23, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 14, '2025-10-19 05:38:06'),
(24, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 15, '2025-10-19 05:38:06'),
(25, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 16, '2025-10-19 05:38:06'),
(26, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 17, '2025-10-19 05:38:06'),
(27, 'New Application', 'New scholarship application submitted by Ryan Ocampo Cruz. Please review the application.', '/admin/scholarship-management/applications', 1, '2025-10-19 13:46:55', 12, '2025-10-19 05:42:41'),
(28, 'Application Approved', 'Congratulations! You\'re scholarship application has been approved.', '/my-applications/10003', 1, '2025-10-19 13:44:32', 20, '2025-10-19 05:43:59'),
(29, 'New Application', 'New scholarship application submitted by Ryan Ocampo Cruz. Please review the application.', '/admin/scholarship-management/applications', 1, '2025-10-19 13:46:54', 12, '2025-10-19 05:45:47'),
(30, 'Application Approved', 'Congratulations! You\'re scholarship application has been approved.', '/my-applications/10004', 1, '2025-10-19 13:46:42', 20, '2025-10-19 05:46:24'),
(31, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 9, '2025-10-19 05:47:38'),
(32, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 11, '2025-10-19 05:47:38'),
(33, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 1, '2025-10-22 00:18:44', 12, '2025-10-19 05:47:38'),
(34, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 13, '2025-10-19 05:47:38'),
(35, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 14, '2025-10-19 05:47:38'),
(36, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 15, '2025-10-19 05:47:38'),
(37, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 16, '2025-10-19 05:47:38'),
(38, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 17, '2025-10-19 05:47:38'),
(39, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 9, '2025-10-23 21:19:26'),
(40, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 11, '2025-10-23 21:19:26'),
(41, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 12, '2025-10-23 21:19:26'),
(42, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 13, '2025-10-23 21:19:26'),
(43, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 14, '2025-10-23 21:19:26'),
(44, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 15, '2025-10-23 21:19:26'),
(45, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 16, '2025-10-23 21:19:26'),
(46, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 17, '2025-10-23 21:19:26'),
(47, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 9, '2025-10-26 06:14:00'),
(48, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 11, '2025-10-26 06:14:00'),
(49, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 12, '2025-10-26 06:14:00'),
(50, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 13, '2025-10-26 06:14:00'),
(51, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 14, '2025-10-26 06:14:00'),
(52, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 15, '2025-10-26 06:14:00'),
(53, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 16, '2025-10-26 06:14:00'),
(54, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 17, '2025-10-26 06:14:00'),
(55, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 9, '2025-11-06 20:26:53'),
(56, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 11, '2025-11-06 20:26:53'),
(57, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 12, '2025-11-06 20:26:53'),
(58, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 13, '2025-11-06 20:26:53'),
(59, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 14, '2025-11-06 20:26:53'),
(60, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 15, '2025-11-06 20:26:53'),
(61, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 16, '2025-11-06 20:26:53'),
(62, 'New Semester', 'New Semester has been activated. Please check the scholarship listings page to update the deadlines of for renewal scholarships.', '/admin/master-files/scholarship-listings', 0, NULL, 17, '2025-11-06 20:26:53'),
(63, 'New Application', 'New scholarship application submitted by Nichole Justin Krueger. Please review the application.', '/admin/scholarship-management/applications', 0, NULL, 11, '2025-11-19 11:11:20'),
(64, 'New Application', 'New scholarship application submitted by Nichole Justin Krueger. Please review the application.', '/admin/scholarship-management/applications', 0, NULL, 24, '2025-11-19 11:11:20');

-- --------------------------------------------------------

--
-- Table structure for table `parents_monthly_incomes`
--

CREATE TABLE `parents_monthly_incomes` (
  `id` int(11) NOT NULL,
  `range` varchar(100) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parents_monthly_incomes`
--

INSERT INTO `parents_monthly_incomes` (`id`, `range`, `is_active`, `created_at`) VALUES
(1, '₱25,000.00 up', 1, '2025-09-09 23:42:14'),
(2, '₱20,001.00 - ₱24,999.00', 1, '2025-09-10 17:32:19'),
(3, '₱15,001.00 - ₱20,000.00', 1, '2025-09-10 17:32:19'),
(4, '₱10,001.00 - ₱15,000.00', 1, '2025-09-10 17:32:19'),
(5, '₱5,001.00 - ₱10,000.00', 1, '2025-09-10 17:32:19'),
(6, '₱5,000.00 and below', 1, '2025-09-10 17:32:19');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `student_id` bigint(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(100) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_used` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `previous_scholarship_ids`
--

CREATE TABLE `previous_scholarship_ids` (
  `id` bigint(20) NOT NULL,
  `current_id` bigint(20) NOT NULL,
  `previous_id` bigint(20) NOT NULL,
  `application_id` bigint(20) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `description` varchar(100) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `department_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `code`, `description`, `is_active`, `department_id`, `created_at`) VALUES
(138, 'BSIT', 'Bachelor of Science in Information Technology', 1, 1, '2025-09-08 16:44:39'),
(139, 'BSCS', 'Bachelor of Science in Computer Science', 1, 1, '2025-09-08 16:44:39'),
(140, 'BSIS', 'Bachelor of Science in Information Systems', 1, 1, '2025-09-08 16:44:39'),
(141, 'BSABE', 'Bachelor of Science in Agricultural and Biosystems Engineering', 1, 2, '2025-09-08 16:44:39'),
(142, 'BSCHE', 'Bachelor of Science in Chemical Engineering', 1, 2, '2025-09-08 16:44:39'),
(143, 'BSCPE', 'Bachelor of Science in Computer Engineering', 1, 2, '2025-09-08 16:44:39'),
(144, 'BSECE', 'Bachelor of Science in Electronics Engineering', 1, 2, '2025-09-08 16:44:39'),
(145, 'BSCE', 'Bachelor of Science in Civil Engineering', 1, 2, '2025-09-08 16:44:39'),
(146, 'BSEE', 'Bachelor of Science in Electrical Engineering', 1, 2, '2025-09-08 16:44:39'),
(147, 'BSGE', 'Bachelor of Science in Geodetic Engineering', 1, 2, '2025-09-08 16:44:39'),
(148, 'BPED-S', 'Bachelor in Physical Education (BPED-SPE)', 1, 3, '2025-09-08 16:44:39'),
(149, 'BPED-S', 'Bachelor in Physical Education (BPED-SWM)', 1, 3, '2025-09-08 16:44:39'),
(150, 'BPED', 'Bachelor of Physical Education', 1, 3, '2025-09-08 16:44:39'),
(151, 'BSESS', 'Bachelor of Science in Exercise and Sports Sciences', 1, 3, '2025-09-08 16:44:39'),
(152, 'PHYED', 'Physical Education', 1, 3, '2025-09-08 16:44:39'),
(153, 'BPA', 'Bachelor of Public Administration', 1, 4, '2025-09-08 16:44:39'),
(154, 'BPA-ET', 'Bachelor of Public Administration - ETEEAP', 1, 4, '2025-09-08 16:44:39'),
(155, 'BSSW', 'Bachelor of Science in Social Work', 1, 4, '2025-09-08 16:44:39'),
(156, 'BSCRIM', 'Bachelor of Science in Criminology', 1, 4, '2025-09-08 16:44:39'),
(157, 'MD', 'Doctor of Medicine', 1, 5, '2025-09-08 16:44:39'),
(158, 'BSIT-A', 'BS in Industrial Tech major in Architectural Drafting', 1, 6, '2025-09-08 16:44:39'),
(159, 'BSIT-A', 'BS in Industrial Tech major in Automotive Technology', 1, 6, '2025-09-08 16:44:39'),
(160, 'BSIT-E', 'BS in Industrial Tech major in Electrical Technology', 1, 6, '2025-09-08 16:44:39'),
(161, 'BSIT-E', 'BS in Industrial Tech major in Electronics Technology', 1, 6, '2025-09-08 16:44:39'),
(162, 'BSIT-F', 'BS in Industrial Tech major in Foods Technology', 1, 6, '2025-09-08 16:44:39'),
(163, 'BSIT-F', 'BS in Industrial Tech major in Fashion & Apparel Tech', 1, 6, '2025-09-08 16:44:39'),
(164, 'BSIT-M', 'BS in Industrial Tech major in Mechanical Technology', 1, 6, '2025-09-08 16:44:39'),
(165, 'BSIT-H', 'BS in Industrial Tech major in HVAC Tech', 1, 6, '2025-09-08 16:44:39'),
(166, 'CIT-CE', 'Certificate in Industrial Technology (2-3 years)', 1, 6, '2025-09-08 16:44:39'),
(167, 'DVM', 'Doctor of Veterinary Medicine', 1, 7, '2025-09-08 16:44:39'),
(168, 'AB ECO', 'Bachelor of Arts in Economics', 1, 8, '2025-09-08 16:44:39'),
(169, 'ABELS', 'Bachelor of Arts in English Language Studies', 1, 8, '2025-09-08 16:44:39'),
(170, 'AB COM', 'Bachelor of Arts in Communication', 1, 8, '2025-09-08 16:44:39'),
(171, 'AB POL', 'Bachelor of Arts in Political Science', 1, 8, '2025-09-08 16:44:39'),
(172, 'BSGC', 'Bachelor of Science in Guidance and Counseling', 1, 8, '2025-09-08 16:44:39'),
(173, 'BSICC', 'Bachelor of Science in Industrial and Commercial Communication', 1, 8, '2025-09-08 16:44:39'),
(174, 'BSPSY', 'Bachelor of Science in Psychology', 1, 8, '2025-09-08 16:44:39'),
(175, 'BHUMSE', 'Bachelor in Human Services', 1, 8, '2025-09-08 16:44:39'),
(176, 'BSDEVC', 'Bachelor of Science in Development Communication', 1, 8, '2025-09-08 16:44:39'),
(177, 'BSBIO', 'Bachelor of Science in Biology', 1, 9, '2025-09-08 16:44:39'),
(178, 'BSCHEM', 'Bachelor of Science in Chemistry', 1, 9, '2025-09-08 16:44:39'),
(179, 'BSENVS', 'Bachelor of Science in Environmental Science', 1, 9, '2025-09-08 16:44:39'),
(180, 'BSMATH', 'Bachelor of Science in Mathematics', 1, 9, '2025-09-08 16:44:39'),
(181, 'BSPHYS', 'Bachelor of Science in Physics', 1, 9, '2025-09-08 16:44:39'),
(182, 'BSMLS', 'Bachelor of Science in Medical Laboratory Science', 1, 10, '2025-09-08 16:44:39'),
(183, 'BSND', 'Bachelor of Science in Nutrition and Dietetics', 1, 10, '2025-09-08 16:44:39'),
(184, 'BSPH', 'Bachelor of Science in Public Health', 1, 10, '2025-09-08 16:44:39'),
(185, 'BSRT', 'Bachelor of Science in Respiratory Therapy', 1, 10, '2025-09-08 16:44:39'),
(186, 'BSA', 'Bachelor of Science in Accountancy', 1, 11, '2025-09-08 16:44:39'),
(187, 'BSBA-F', 'Bachelor of Science in Business Administration major in Financial Management', 1, 11, '2025-09-08 16:44:39'),
(188, 'BSBA-M', 'Bachelor of Science in Business Administration major in Marketing Management', 1, 11, '2025-09-08 16:44:39'),
(189, 'BSEntr', 'Bachelor of Science in Entrepreneurship', 1, 11, '2025-09-08 16:44:39'),
(190, 'BSLM', 'Bachelor of Science in Legal Management', 1, 11, '2025-09-08 16:44:39'),
(191, 'BSHM', 'Bachelor of Science in Hospitality Management', 1, 12, '2025-09-08 16:44:39'),
(192, 'BCAEd', 'Bachelor of Culture and Arts Education', 1, 13, '2025-09-08 16:44:39'),
(193, 'BECEd', 'Bachelor of Early Childhood Education', 1, 13, '2025-09-08 16:44:39'),
(194, 'BEEd', 'Bachelor of Elementary Education', 1, 13, '2025-09-08 16:44:39'),
(195, 'BSEd-E', 'Bachelor of Secondary Education major in English', 1, 13, '2025-09-08 16:44:39'),
(196, 'BSEd-F', 'Bachelor of Secondary Education major in Filipino', 1, 13, '2025-09-08 16:44:39'),
(197, 'BSEd-M', 'Bachelor of Secondary Education major in Mathematics', 1, 13, '2025-09-08 16:44:39'),
(198, 'BSEd-S', 'Bachelor of Secondary Education major in Social Studies', 1, 13, '2025-09-08 16:44:39'),
(199, 'BTVTEd', 'Bachelor of Technical-Vocational Teacher Education major in Electronics Technology', 1, 13, '2025-09-08 16:44:39'),
(200, 'BTVTEd', 'Bachelor of Technical-Vocational Teacher Education major in Food Service Management', 1, 13, '2025-09-08 16:44:39'),
(201, 'BTLEd-', 'Bachelor of Technology and Livelihood Education major in Home Economics', 1, 13, '2025-09-08 16:44:39'),
(202, 'BSAIS', 'Bachelor of Science in Accounting Information System', 1, 14, '2025-09-08 16:44:39'),
(203, 'BSCRIM', 'Bachelor of Science in Criminology', 1, 15, '2025-09-08 16:44:39'),
(204, 'BSF', 'Bachelor of Science in Fisheries', 1, 16, '2025-09-08 16:44:39'),
(205, 'BSHM', 'Bachelor of Science in Hospitality Management', 1, 17, '2025-09-08 16:44:39'),
(206, 'BSIT-A', 'Bachelor of Science in Industrial Technology major in Automotive Technology', 1, 18, '2025-09-08 16:44:39'),
(207, 'BSIT-E', 'Bachelor of Science in Industrial Technology major in Electrical Technology', 1, 18, '2025-09-08 16:44:39'),
(208, 'BSIT-E', 'Bachelor of Science in Industrial Technology major in Electronics Technology', 1, 18, '2025-09-08 16:44:39'),
(209, 'BSIT', 'Bachelor of Science in Information Technology', 1, 19, '2025-09-08 16:44:39'),
(210, 'BEEd', 'Bachelor of Elementary Education', 1, 20, '2025-09-08 16:44:39'),
(211, 'BSEd-E', 'Bachelor of Secondary Education major in English', 1, 20, '2025-09-08 16:44:39'),
(212, 'BSEd-M', 'Bachelor of Secondary Education major in Mathematics', 1, 20, '2025-09-08 16:44:39'),
(213, 'BSEd-S', 'Bachelor of Secondary Education major in Science', 1, 20, '2025-09-08 16:44:39'),
(214, 'BSIT-A', 'Bachelor of Science in Industrial Technology major in Automotive Technology', 1, 21, '2025-09-08 16:44:39'),
(215, 'BSIT-E', 'Bachelor of Science in Industrial Technology major in Electronics Technology', 1, 21, '2025-09-08 16:44:39'),
(216, 'BSIT-F', 'Bachelor of Science in Industrial Technology major in Food Technology', 1, 21, '2025-09-08 16:44:39'),
(217, 'BSIT-M', 'Bachelor of Science in Industrial Technology major in Mechanical Technology', 1, 21, '2025-09-08 16:44:39'),
(218, 'BSIT', 'Bachelor of Science in Information Technology', 1, 22, '2025-09-08 16:44:39'),
(219, 'BEEd', 'Bachelor of Elementary Education', 1, 23, '2025-09-08 16:44:39'),
(220, 'BSEd-E', 'Bachelor of Secondary Education major in English', 1, 23, '2025-09-08 16:44:39'),
(221, 'BSA-AS', 'Bachelor of Science in Agriculture major in Animal Science', 1, 24, '2025-09-08 16:44:39'),
(222, 'BSA-CS', 'Bachelor of Science in Agriculture major in Crop Science', 1, 24, '2025-09-08 16:44:39'),
(223, 'DAT', 'Diploma in Agricultural Technology', 1, 24, '2025-09-08 16:44:39'),
(224, 'BSAIS', 'Bachelor of Science in Accounting Information System', 1, 25, '2025-09-08 16:44:39'),
(225, 'BSHM', 'Bachelor of Science in Hospitality Management', 1, 26, '2025-09-08 16:44:39'),
(226, 'BSIT', 'Bachelor of Science in Information Technology', 1, 27, '2025-09-08 16:44:39'),
(227, 'BEEd', 'Bachelor of Elementary Education', 1, 28, '2025-09-08 16:44:39'),
(228, 'BSEd-E', 'Bachelor of Secondary Education major in English', 1, 28, '2025-09-08 16:44:39'),
(229, 'BSEd-F', 'Bachelor of Secondary Education major in Filipino', 1, 28, '2025-09-08 16:44:39'),
(230, 'BSA-AS', 'Bachelor of Science in Agriculture major in Animal Science', 1, 29, '2025-09-08 16:44:39'),
(231, 'BSA-CS', 'Bachelor of Science in Agriculture major in Crop Science', 1, 29, '2025-09-08 16:44:39'),
(232, 'DAT', 'Diploma in Agricultural Technology', 1, 29, '2025-09-08 16:44:39'),
(233, 'BSHM', 'Bachelor of Science in Hospitality Management', 1, 30, '2025-09-08 16:44:39'),
(234, 'BSIT', 'Bachelor of Science in Information Technology', 1, 31, '2025-09-08 16:44:39'),
(235, 'BEEd', 'Bachelor of Elementary Education', 1, 32, '2025-09-08 16:44:39'),
(236, 'BSEd-E', 'Bachelor of Secondary Education major in English', 1, 32, '2025-09-08 16:44:39'),
(237, 'BSEd-F', 'Bachelor of Secondary Education major in Filipino', 1, 32, '2025-09-08 16:44:39'),
(238, 'BSEd-M', 'Bachelor of Secondary Education major in Mathematics', 1, 32, '2025-09-08 16:44:39'),
(239, 'BSEd-S', 'Bachelor of Secondary Education major in Science', 1, 32, '2025-09-08 16:44:39'),
(240, 'BSEd-S', 'Bachelor of Secondary Education major in Social Studies', 1, 32, '2025-09-08 16:44:39'),
(241, 'BSA-AS', 'Bachelor of Science in Agriculture major in Animal Science', 1, 33, '2025-09-08 16:44:39'),
(242, 'BSA-CS', 'Bachelor of Science in Agriculture major in Crop Science', 1, 33, '2025-09-08 16:44:39'),
(243, 'DAT', 'Diploma in Agricultural Technology', 1, 33, '2025-09-08 16:44:39'),
(244, 'BSCRIM', 'Bachelor of Science in Criminology', 1, 34, '2025-09-08 16:44:39'),
(245, 'BSIT', 'Bachelor of Science in Information Technology', 1, 35, '2025-09-08 16:44:39'),
(246, 'BEEd', 'Bachelor of Elementary Education', 1, 36, '2025-09-08 16:44:39'),
(247, 'BSEd-E', 'Bachelor of Secondary Education major in English', 1, 36, '2025-09-08 16:44:39'),
(248, 'BSEd-F', 'Bachelor of Secondary Education major in Filipino', 1, 36, '2025-09-08 16:44:39'),
(249, 'BSEd-M', 'Bachelor of Secondary Education major in Mathematics', 1, 36, '2025-09-08 16:44:39'),
(250, 'BSEd-S', 'Bachelor of Secondary Education major in Social Studies', 1, 36, '2025-09-08 16:44:39'),
(251, 'BTLEd-', 'Bachelor of Technology and Livelihood Education major in Home Economics', 1, 36, '2025-09-08 16:44:39'),
(252, 'BSA-AS', 'Bachelor of Science in Agriculture major in Animal Science', 1, 37, '2025-09-08 16:44:39'),
(253, 'BSA-CS', 'Bachelor of Science in Agriculture major in Crop Science', 1, 37, '2025-09-08 16:44:39'),
(254, 'DAT', 'Diploma in Agricultural Technology', 1, 37, '2025-09-08 16:44:39'),
(255, 'BSAIS', 'Bachelor of Science in Accounting Information System', 1, 38, '2025-09-08 16:44:39'),
(256, 'BSCRIM', 'Bachelor of Science in Criminology', 1, 39, '2025-09-08 16:44:39'),
(257, 'BSABE', 'Bachelor of Science in Agricultural and Biosystems Engineering', 1, 40, '2025-09-08 16:44:39'),
(258, 'BSHM', 'Bachelor of Science in Hospitality Management', 1, 41, '2025-09-08 16:44:39'),
(259, 'BSIT-A', 'Bachelor of Science in Industrial Technology major in Automotive Technology', 1, 42, '2025-09-08 16:44:39'),
(260, 'BSIT-D', 'Bachelor of Science in Industrial Technology major in Drafting Technology', 1, 42, '2025-09-08 16:44:39'),
(261, 'BSIT-E', 'Bachelor of Science in Industrial Technology major in Electrical Technology', 1, 42, '2025-09-08 16:44:39'),
(262, 'BSIT-E', 'Bachelor of Science in Industrial Technology major in Electronics Technology', 1, 42, '2025-09-08 16:44:39'),
(263, 'BSIT', 'Bachelor of Science in Information Technology', 1, 43, '2025-09-08 16:44:39'),
(264, 'BEEd', 'Bachelor of Elementary Education', 1, 44, '2025-09-08 16:44:39'),
(265, 'BSEd-E', 'Bachelor of Secondary Education major in English', 1, 44, '2025-09-08 16:44:39'),
(266, 'BSEd-F', 'Bachelor of Secondary Education major in Filipino', 1, 44, '2025-09-08 16:44:39'),
(267, 'BSEd-M', 'Bachelor of Secondary Education major in Mathematics', 1, 44, '2025-09-08 16:44:39'),
(268, 'BSEd-S', 'Bachelor of Secondary Education major in Science', 1, 44, '2025-09-08 16:44:39'),
(269, 'BSA-AS', 'Bachelor of Science in Agriculture major in Animal Science', 1, 45, '2025-09-08 16:44:39'),
(270, 'BSCRIM', 'Bachelor of Science in Criminology', 1, 46, '2025-09-08 16:44:39'),
(271, 'BSIT', 'Bachelor of Science in Information Technology', 1, 47, '2025-09-08 16:44:39'),
(272, 'BLISS', 'Bachelor of Library and information Science', 1, 1, '2025-09-08 16:44:39'),
(273, 'BMMA', 'Bachelor of Multimedia Arts', 1, 1, '2025-09-08 16:44:39');

-- --------------------------------------------------------

--
-- Table structure for table `religions`
--

CREATE TABLE `religions` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `religions`
--

INSERT INTO `religions` (`id`, `name`, `is_active`, `created_at`) VALUES
(1, 'Roman Catholic', 1, '2025-09-09 23:42:50'),
(2, 'Protestant', 1, '2025-09-10 17:29:36'),
(3, 'Iglesia ni Cristo', 1, '2025-09-10 17:29:36'),
(4, 'Seventh-day Adventist', 1, '2025-09-10 17:29:36'),
(5, 'Jehova\'s Witnesses', 1, '2025-09-10 17:29:36'),
(6, 'Baptist', 1, '2025-09-10 17:29:36'),
(7, 'Islam', 1, '2025-09-10 17:29:36'),
(8, 'Buddhism', 1, '2025-09-10 17:29:36'),
(9, 'Hinduism', 1, '2025-09-10 17:29:36'),
(10, 'Other', 1, '2025-09-10 17:29:36');

-- --------------------------------------------------------

--
-- Table structure for table `renewal_applications`
--

CREATE TABLE `renewal_applications` (
  `id` bigint(20) NOT NULL,
  `status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `is_renewal` tinyint(1) NOT NULL DEFAULT 0,
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `rejection_remarks` varchar(255) DEFAULT NULL,
  `student_id_no` varchar(100) NOT NULL,
  `student_first_name` varchar(100) NOT NULL,
  `student_middle_name` varchar(100) DEFAULT NULL,
  `student_last_name` varchar(100) NOT NULL,
  `student_suffix` varchar(100) DEFAULT NULL,
  `student_sex` varchar(100) NOT NULL,
  `student_birthdate` varchar(100) NOT NULL,
  `student_age` int(11) NOT NULL,
  `student_email` varchar(100) DEFAULT NULL,
  `student_contact_number` varchar(50) NOT NULL,
  `student_civil_status` varchar(100) DEFAULT NULL,
  `student_religion` varchar(100) DEFAULT NULL,
  `student_sibling_order` varchar(20) DEFAULT NULL,
  `student_indigenous_affiliation` varchar(100) DEFAULT NULL,
  `student_monthly_income_of_parents` varchar(100) DEFAULT NULL,
  `student_citizenship` varchar(100) NOT NULL,
  `student_address` varchar(500) NOT NULL,
  `student_year_level` varchar(10) NOT NULL,
  `student_department` varchar(100) DEFAULT NULL,
  `student_program` varchar(100) DEFAULT NULL,
  `scholarship_id` bigint(20) NOT NULL,
  `school_year_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `renewal_scholarships`
--

CREATE TABLE `renewal_scholarships` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `details` text NOT NULL,
  `deadline` date DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `sponsor` varchar(100) NOT NULL,
  `type` enum('Academic','Non-Academic') NOT NULL,
  `is_renewable` tinyint(1) NOT NULL DEFAULT 0,
  `is_exclusive` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `offer_type` enum('Inhouse','Local-Government','Local-Private','International') DEFAULT NULL,
  `display_image_path` varchar(255) DEFAULT NULL,
  `previous_ids` text DEFAULT NULL,
  `campus_id` int(11) NOT NULL,
  `semester_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `renewal_scholarship_requirements`
--

CREATE TABLE `renewal_scholarship_requirements` (
  `id` bigint(20) NOT NULL,
  `is_optional` tinyint(1) NOT NULL DEFAULT 0,
  `scholarship_id` bigint(20) NOT NULL,
  `requirement_type_id` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `renewed_application_ids`
--

CREATE TABLE `renewed_application_ids` (
  `id` bigint(20) NOT NULL,
  `application_id` bigint(20) NOT NULL,
  `student_id_no` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `requirement_types`
--

CREATE TABLE `requirement_types` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `normalized_name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requirement_types`
--

INSERT INTO `requirement_types` (`id`, `name`, `normalized_name`, `created_at`) VALUES
(1, 'Certificate of Good Moral Character', 'certificate_of_good_moral_character', '2025-10-05 10:10:09'),
(2, 'Transcript of Records', 'transcript_of_records', '2025-10-05 10:10:09'),
(3, 'Income Tax Return (ITR)', 'income_tax_return_itr', '2025-10-05 10:10:09'),
(4, 'Certificate of Indigency', 'certificate_of_indigency', '2025-10-05 10:10:09'),
(5, 'Letter of Recommendation', 'letter_of_recommendation', '2025-10-05 10:10:09'),
(6, 'Personal Statement', 'personal_statement', '2025-10-05 10:10:09'),
(7, 'Birth Certificate', 'birth_certificate', '2025-10-05 10:10:09'),
(8, 'Valid ID', 'valid_id', '2025-10-05 10:10:09'),
(9, 'Barangay Clearance', 'barangay_clearance', '2025-10-05 10:10:09'),
(10, 'Report Card', 'report_card', '2025-10-05 10:10:09'),
(11, 'Certificate of Enrollment', 'certificate_of_enrollment', '2025-10-05 10:10:09'),
(12, 'Passport Size Photo (2x2)', 'passport_size_photo_2x2', '2025-10-05 10:10:09'),
(13, 'Medical Certificate', 'medical_certificate', '2025-10-05 10:10:09'),
(14, 'Parent\'s Income Certificate', 'parents_income_certificate', '2025-10-05 10:10:09'),
(15, 'Sworn Affidavit of Support', 'sworn_affidavit_of_support', '2025-10-05 10:10:09'),
(16, 'Certificate of Registration', 'certificate_of_registration', '2025-10-05 10:10:09'),
(17, 'Academic Essay', 'academic_essay', '2025-10-05 10:10:09'),
(18, 'Community Service Certificate', 'community_service_certificate', '2025-10-05 10:10:09'),
(19, 'Athletic Achievement Certificate', 'athletic_achievement_certificate', '2025-10-05 10:10:09'),
(20, 'Arts Portfolio', 'arts_portfolio', '2025-10-05 10:10:09'),
(21, 'Research Proposal', 'research_proposal', '2025-10-05 10:10:09'),
(22, 'Interview Attendance', 'interview_attendance', '2025-10-05 10:10:09'),
(23, 'Language Proficiency Certificate', 'language_proficiency_certificate', '2025-10-05 10:10:09'),
(24, 'Leadership Certificate', 'leadership_certificate', '2025-10-05 10:10:09'),
(25, 'New Requirement', 'New_Requirement', '2025-10-19 05:30:42'),
(26, 'New requirement for new applications', 'New_requirement_for_new_applications', '2025-10-19 06:03:54');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'superadmin', 'Highest level administrator', '2025-08-31 13:51:39'),
(2, 'head_admin', 'Oversees scholarship operations at the uni-wide level', '2025-08-31 13:53:25'),
(3, 'campus_admin', 'Manages scholarships and student applications within their campus', '2025-08-31 13:54:48'),
(4, 'student', 'Applies for scholarships and tracks application status', '2025-08-31 13:55:14');

-- --------------------------------------------------------

--
-- Table structure for table `scholarships`
--

CREATE TABLE `scholarships` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `details` text NOT NULL,
  `deadline` date DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `sponsor` varchar(100) NOT NULL,
  `type` enum('Academic','Non-Academic') NOT NULL,
  `is_renewable` tinyint(1) NOT NULL DEFAULT 0,
  `is_exclusive` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `offer_type` enum('Inhouse','Local-Government','Local-Private','International') DEFAULT NULL,
  `display_image_path` varchar(255) DEFAULT NULL,
  `previous_ids` text DEFAULT NULL,
  `campus_id` int(11) NOT NULL,
  `semester_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `scholarships`
--

INSERT INTO `scholarships` (`id`, `name`, `description`, `details`, `deadline`, `amount`, `sponsor`, `type`, `is_renewable`, `is_exclusive`, `is_active`, `offer_type`, `display_image_path`, `previous_ids`, `campus_id`, `semester_id`, `created_at`) VALUES
(1, 'Excellence in Chemistry Scholarship', 'Academic excellence award in Chemistry', 'The Excellence in Chemistry Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Chemistry. This scholarship program, generously funded by Local Government Unit, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 50,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Chemistry, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-10', 50000.00, 'Local Government Unit', 'Non-Academic', 1, 1, 1, 'International', NULL, NULL, 8, 10, '2025-10-05 10:10:56'),
(5, 'Nursing Innovation Scholarship', 'Educational grant for deserving Nursing scholars', 'The Nursing Innovation Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Nursing. This scholarship program, generously funded by San Miguel Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 40,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Nursing, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-11-12', 40000.00, 'San Miguel Foundation', 'Non-Academic', 0, 0, 1, 'Local-Private', NULL, NULL, 8, 10, '2025-10-05 10:10:56'),
(6, 'Distinguished Environmental Studies Student Grant', 'Financial assistance for outstanding students in Environmental Studies', 'The Distinguished Environmental Studies Student Grant is a prestigious program designed to support exceptional students pursuing excellence in Environmental Studies. This scholarship program, generously funded by Department of Education, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Environmental Studies, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-09', 25000.00, 'Department of Education', 'Non-Academic', 1, 0, 1, 'Local-Private', NULL, NULL, 2, 10, '2025-10-05 10:10:56'),
(9, 'Rising Stars in Technology', 'Financial assistance for outstanding students in Technology', 'The Rising Stars in Technology is a prestigious program designed to support exceptional students pursuing excellence in Technology. This scholarship program, generously funded by City Government, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 10,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Technology, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-18', 10000.00, 'City Government', 'Academic', 0, 1, 1, 'Inhouse', NULL, NULL, 5, 10, '2025-10-05 10:10:56'),
(10, 'MVP Foundation Merit Award', 'Support program for aspiring Mathematics professionals', 'The MVP Foundation Merit Award is a prestigious program designed to support exceptional students pursuing excellence in Mathematics. This scholarship program, generously funded by MVP Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 100,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Mathematics, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-15', 100000.00, 'MVP Foundation', 'Non-Academic', 1, 1, 1, 'Inhouse', NULL, NULL, 8, 10, '2025-10-05 10:10:56'),
(13, 'Provincial Government Achievers Scholarship', 'Financial assistance for outstanding students in Medicine', 'The Provincial Government Achievers Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Medicine. This scholarship program, generously funded by Provincial Government, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 75,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Medicine, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-04-26', 75000.00, 'Provincial Government', 'Non-Academic', 1, 0, 1, 'Inhouse', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(14, 'Excellence in Philosophy Scholarship', 'Educational grant for deserving Philosophy scholars', 'The Excellence in Philosophy Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Philosophy. This scholarship program, generously funded by UNESCO Philippines, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Philosophy, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-04-02', 25000.00, 'UNESCO Philippines', 'Academic', 1, 0, 1, 'Local-Private', NULL, NULL, 5, 10, '2025-10-05 10:10:56'),
(15, 'UNESCO Philippines Educational Assistance Program', 'Support program for aspiring Engineering professionals', 'The UNESCO Philippines Educational Assistance Program is a prestigious program designed to support exceptional students pursuing excellence in Engineering. This scholarship program, generously funded by UNESCO Philippines, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 40,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Engineering, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-11-30', 40000.00, 'UNESCO Philippines', 'Academic', 0, 1, 1, 'Inhouse', NULL, NULL, 3, 10, '2025-10-05 10:10:56'),
(16, 'Provincial Government Achievers Scholarship', 'Academic excellence award in Medicine', 'The Provincial Government Achievers Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Medicine. This scholarship program, generously funded by Provincial Government, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 5,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Medicine, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-09', 5000.00, 'Provincial Government', 'Academic', 1, 0, 1, 'International', NULL, NULL, 9, 10, '2025-10-05 10:10:56'),
(17, 'Asian Development Bank Educational Assistance Program', 'Educational grant for deserving Social Sciences scholars', 'The Asian Development Bank Educational Assistance Program is a prestigious program designed to support exceptional students pursuing excellence in Social Sciences. This scholarship program, generously funded by Asian Development Bank, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 50,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Social Sciences, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-02', 50000.00, 'Asian Development Bank', 'Non-Academic', 1, 0, 1, 'Local-Government', NULL, NULL, 2, 10, '2025-10-05 10:10:56'),
(18, 'Jollibee Foundation Educational Assistance Program', 'Academic excellence award in Psychology', 'The Jollibee Foundation Educational Assistance Program is a prestigious program designed to support exceptional students pursuing excellence in Psychology. This scholarship program, generously funded by Jollibee Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Psychology, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-10', 20000.00, 'Jollibee Foundation', 'Academic', 0, 1, 1, 'International', NULL, NULL, 2, 10, '2025-10-05 10:10:56'),
(19, 'Environmental Studies Achievement Grant', 'Support program for aspiring Environmental Studies professionals', 'The Environmental Studies Achievement Grant is a prestigious program designed to support exceptional students pursuing excellence in Environmental Studies. This scholarship program, generously funded by MVP Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Environmental Studies, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-09', 20000.00, 'MVP Foundation', 'Non-Academic', 0, 1, 1, 'Local-Government', NULL, NULL, 9, 10, '2025-10-05 10:10:56'),
(23, 'Provincial Government Achievers Scholarship', 'Academic excellence award in Nursing', 'The Provincial Government Achievers Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Nursing. This scholarship program, generously funded by Provincial Government, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 40,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Nursing, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-18', 40000.00, 'Provincial Government', 'Academic', 1, 0, 1, 'International', NULL, NULL, 6, 10, '2025-10-05 10:10:56'),
(26, 'Literature Innovation Scholarship', 'Financial assistance for outstanding students in Literature', 'The Literature Innovation Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Literature. This scholarship program, generously funded by SM Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Literature, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-11-03', 20000.00, 'SM Foundation', 'Academic', 0, 0, 1, 'International', NULL, NULL, 1, 10, '2025-10-05 10:10:56'),
(30, 'CHED Educational Support Fund', 'Financial assistance for outstanding students in Social Sciences', 'The CHED Educational Support Fund is a prestigious program designed to support exceptional students pursuing excellence in Social Sciences. This scholarship program, generously funded by CHED, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Social Sciences, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-05', 20000.00, 'CHED', 'Non-Academic', 1, 0, 1, 'Local-Private', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(31, 'SM Foundation Merit Award', 'Support program for aspiring Biology professionals', 'The SM Foundation Merit Award is a prestigious program designed to support exceptional students pursuing excellence in Biology. This scholarship program, generously funded by SM Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 75,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Biology, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-17', 75000.00, 'SM Foundation', 'Non-Academic', 1, 0, 1, 'International', NULL, NULL, 1, 10, '2025-10-05 10:10:56'),
(32, 'City Government Achievers Scholarship', 'Merit-based scholarship supporting Nursing students', 'The City Government Achievers Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Nursing. This scholarship program, generously funded by City Government, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 15,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Nursing, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-15', 15000.00, 'City Government', 'Academic', 1, 1, 1, 'International', NULL, NULL, 5, 10, '2025-10-05 10:10:56'),
(33, 'Outstanding History Student Award', 'Academic excellence award in History', 'The Outstanding History Student Award is a prestigious program designed to support exceptional students pursuing excellence in History. This scholarship program, generously funded by MVP Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of History, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-05', 20000.00, 'MVP Foundation', 'Non-Academic', 0, 0, 1, 'Local-Government', NULL, NULL, 4, 10, '2025-10-05 10:10:56'),
(35, 'Academic Excellence in Physics', 'Merit-based scholarship supporting Physics students', 'The Academic Excellence in Physics is a prestigious program designed to support exceptional students pursuing excellence in Physics. This scholarship program, generously funded by Lions Club, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 50,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Physics, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-25', 50000.00, 'Lions Club', 'Academic', 1, 0, 1, 'Inhouse', NULL, NULL, 4, 10, '2025-10-05 10:10:56'),
(37, 'Agriculture Innovation Scholarship', 'Educational grant for deserving Agriculture scholars', 'The Agriculture Innovation Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Agriculture. This scholarship program, generously funded by Department of Education, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 30,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Agriculture, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-27', 30000.00, 'Department of Education', 'Non-Academic', 0, 0, 1, 'International', NULL, NULL, 9, 10, '2025-10-05 10:10:56'),
(38, 'Chemistry Innovation Scholarship', 'Merit-based scholarship supporting Chemistry students', 'The Chemistry Innovation Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Chemistry. This scholarship program, generously funded by Lions Club, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 50,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Chemistry, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-11-28', 50000.00, 'Lions Club', 'Non-Academic', 1, 0, 1, 'Local-Private', NULL, NULL, 3, 10, '2025-10-05 10:10:56');
INSERT INTO `scholarships` (`id`, `name`, `description`, `details`, `deadline`, `amount`, `sponsor`, `type`, `is_renewable`, `is_exclusive`, `is_active`, `offer_type`, `display_image_path`, `previous_ids`, `campus_id`, `semester_id`, `created_at`) VALUES
(40, 'Excellence in Literature Scholarship', 'Educational grant for deserving Literature scholars', 'The Excellence in Literature Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Literature. This scholarship program, generously funded by Lions Club, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 50,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Literature, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-21', 50000.00, 'Lions Club', 'Non-Academic', 0, 0, 1, 'Inhouse', NULL, NULL, 6, 10, '2025-10-05 10:10:56'),
(41, 'Local Government Unit Educational Assistance Program', 'Support program for aspiring Business professionals', 'The Local Government Unit Educational Assistance Program is a prestigious program designed to support exceptional students pursuing excellence in Business. This scholarship program, generously funded by Local Government Unit, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Business, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-17', 20000.00, 'Local Government Unit', 'Non-Academic', 1, 0, 1, 'Inhouse', NULL, NULL, 8, 10, '2025-10-05 10:10:56'),
(45, 'Future Leaders in Literature', 'Financial assistance for outstanding students in Literature', 'The Future Leaders in Literature is a prestigious program designed to support exceptional students pursuing excellence in Literature. This scholarship program, generously funded by City Government, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 75,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Literature, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-15', 75000.00, 'City Government', 'Academic', 0, 1, 1, 'International', NULL, NULL, 4, 10, '2025-10-05 10:10:56'),
(47, 'SM Foundation Community Scholar Program', 'Academic excellence award in History', 'The SM Foundation Community Scholar Program is a prestigious program designed to support exceptional students pursuing excellence in History. This scholarship program, generously funded by SM Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 10,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of History, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-09', 10000.00, 'SM Foundation', 'Non-Academic', 0, 0, 1, 'Local-Private', NULL, NULL, 3, 10, '2025-10-05 10:10:56'),
(48, 'Outstanding Economics Student Award', 'Merit-based scholarship supporting Economics students', 'The Outstanding Economics Student Award is a prestigious program designed to support exceptional students pursuing excellence in Economics. This scholarship program, generously funded by ABS-CBN Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 15,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Economics, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-11-08', 15000.00, 'ABS-CBN Foundation', 'Non-Academic', 1, 1, 1, 'Local-Government', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(53, 'Outstanding Arts Student Award', 'Academic excellence award in Arts', 'The Outstanding Arts Student Award is a prestigious program designed to support exceptional students pursuing excellence in Arts. This scholarship program, generously funded by CHED, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 75,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Arts, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-02', 75000.00, 'CHED', 'Academic', 0, 1, 1, 'International', NULL, NULL, 4, 10, '2025-10-05 10:10:56'),
(58, 'Outstanding Biology Student Award', 'Support program for aspiring Biology professionals', 'The Outstanding Biology Student Award is a prestigious program designed to support exceptional students pursuing excellence in Biology. This scholarship program, generously funded by GMA Kapuso Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 75,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Biology, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-03', 75000.00, 'GMA Kapuso Foundation', 'Non-Academic', 0, 0, 1, 'Inhouse', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(61, 'Economics Achievement Grant', 'Academic excellence award in Economics', 'The Economics Achievement Grant is a prestigious program designed to support exceptional students pursuing excellence in Economics. This scholarship program, generously funded by UNICEF Philippines, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 75,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Economics, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-08', 75000.00, 'UNICEF Philippines', 'Non-Academic', 0, 1, 1, 'Local-Government', NULL, NULL, 4, 10, '2025-10-05 10:10:56'),
(63, 'Department of Education Educational Assistance Program', 'Academic excellence award in Architecture', 'The Department of Education Educational Assistance Program is a prestigious program designed to support exceptional students pursuing excellence in Architecture. This scholarship program, generously funded by Department of Education, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Architecture, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-17', 20000.00, 'Department of Education', 'Non-Academic', 1, 0, 1, 'International', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(64, 'MVP Foundation Merit Award', 'Academic excellence award in Science', 'The MVP Foundation Merit Award is a prestigious program designed to support exceptional students pursuing excellence in Science. This scholarship program, generously funded by MVP Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 10,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Science, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-11-09', 10000.00, 'MVP Foundation', 'Non-Academic', 0, 0, 1, 'International', NULL, NULL, 5, 10, '2025-10-05 10:10:56'),
(66, 'Ayala Foundation Community Scholar Program', 'Support program for aspiring Medicine professionals', 'The Ayala Foundation Community Scholar Program is a prestigious program designed to support exceptional students pursuing excellence in Medicine. This scholarship program, generously funded by Ayala Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Medicine, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-04-15', 25000.00, 'Ayala Foundation', 'Academic', 1, 0, 1, 'Local-Government', NULL, NULL, 8, 10, '2025-10-05 10:10:56'),
(70, 'Agriculture Academic Support Grant', 'Support program for aspiring Agriculture professionals', 'The Agriculture Academic Support Grant is a prestigious program designed to support exceptional students pursuing excellence in Agriculture. This scholarship program, generously funded by BDO Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 5,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Agriculture, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-04-27', 5000.00, 'BDO Foundation', 'Non-Academic', 0, 0, 1, 'Local-Private', NULL, NULL, 6, 10, '2025-10-05 10:10:56'),
(71, 'Pioneers in Physics Award', 'Support program for aspiring Physics professionals', 'The Pioneers in Physics Award is a prestigious program designed to support exceptional students pursuing excellence in Physics. This scholarship program, generously funded by ABS-CBN Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 40,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Physics, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-16', 40000.00, 'ABS-CBN Foundation', 'Non-Academic', 1, 0, 1, 'International', NULL, NULL, 2, 10, '2025-10-05 10:10:56'),
(72, 'Academic Excellence in Technology', 'Support program for aspiring Technology professionals', 'The Academic Excellence in Technology is a prestigious program designed to support exceptional students pursuing excellence in Technology. This scholarship program, generously funded by GMA Kapuso Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Technology, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-23', 25000.00, 'GMA Kapuso Foundation', 'Academic', 1, 0, 1, 'International', NULL, NULL, 5, 10, '2025-10-05 10:10:56'),
(78, 'BDO Foundation Educational Assistance Program', 'Merit-based scholarship supporting Science students', 'The BDO Foundation Educational Assistance Program is a prestigious program designed to support exceptional students pursuing excellence in Science. This scholarship program, generously funded by BDO Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 40,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Science, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-24', 40000.00, 'BDO Foundation', 'Academic', 1, 1, 1, 'Inhouse', NULL, NULL, 1, 10, '2025-10-05 10:10:56'),
(79, 'San Miguel Foundation Community Scholar Program', 'Support program for aspiring Education professionals', 'The San Miguel Foundation Community Scholar Program is a prestigious program designed to support exceptional students pursuing excellence in Education. This scholarship program, generously funded by San Miguel Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 75,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Education, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-29', 75000.00, 'San Miguel Foundation', 'Non-Academic', 1, 1, 1, 'Local-Private', NULL, NULL, 2, 10, '2025-10-05 10:10:56'),
(80, 'GMA Kapuso Foundation Merit Award', 'Financial assistance for outstanding students in Technology', 'The GMA Kapuso Foundation Merit Award is a prestigious program designed to support exceptional students pursuing excellence in Technology. This scholarship program, generously funded by GMA Kapuso Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 100,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Technology, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-28', 100000.00, 'GMA Kapuso Foundation', 'Academic', 0, 1, 1, 'Local-Government', NULL, NULL, 8, 10, '2025-10-05 10:10:56'),
(82, 'Pioneers in Physics Award', 'Academic excellence award in Physics', 'The Pioneers in Physics Award is a prestigious program designed to support exceptional students pursuing excellence in Physics. This scholarship program, generously funded by Department of Education, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 15,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Physics, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-25', 15000.00, 'Department of Education', 'Non-Academic', 0, 0, 1, 'International', NULL, NULL, 9, 10, '2025-10-05 10:10:56'),
(83, 'Lions Club Achievers Scholarship', 'Support program for aspiring History professionals', 'The Lions Club Achievers Scholarship is a prestigious program designed to support exceptional students pursuing excellence in History. This scholarship program, generously funded by Lions Club, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 75,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of History, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-21', 75000.00, 'Lions Club', 'Academic', 0, 1, 1, 'Local-Government', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(84, 'Pioneers in Technology Award', 'Financial assistance for outstanding students in Technology', 'The Pioneers in Technology Award is a prestigious program designed to support exceptional students pursuing excellence in Technology. This scholarship program, generously funded by ABS-CBN Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 100,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Technology, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-21', 100000.00, 'ABS-CBN Foundation', 'Non-Academic', 0, 0, 1, 'International', NULL, NULL, 5, 10, '2025-10-05 10:10:56'),
(85, 'Philosophy Achievement Grant', 'Support program for aspiring Philosophy professionals', 'The Philosophy Achievement Grant is a prestigious program designed to support exceptional students pursuing excellence in Philosophy. This scholarship program, generously funded by BDO Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 5,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Philosophy, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-02', 5000.00, 'BDO Foundation', 'Academic', 0, 0, 1, 'Inhouse', NULL, NULL, 4, 10, '2025-10-05 10:10:56');
INSERT INTO `scholarships` (`id`, `name`, `description`, `details`, `deadline`, `amount`, `sponsor`, `type`, `is_renewable`, `is_exclusive`, `is_active`, `offer_type`, `display_image_path`, `previous_ids`, `campus_id`, `semester_id`, `created_at`) VALUES
(86, 'Cagayan Valley Alumni Educational Support Fund', 'Academic excellence award in Biology', 'The Cagayan Valley Alumni Educational Support Fund is a prestigious program designed to support exceptional students pursuing excellence in Biology. This scholarship program, generously funded by Cagayan Valley Alumni, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 100,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Biology, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-09', 100000.00, 'Cagayan Valley Alumni', 'Non-Academic', 1, 0, 1, 'International', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(87, 'Outstanding Arts Student Award', 'Support program for aspiring Arts professionals', 'The Outstanding Arts Student Award is a prestigious program designed to support exceptional students pursuing excellence in Arts. This scholarship program, generously funded by Local Government Unit, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 100,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Arts, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-19', 100000.00, 'Local Government Unit', 'Academic', 0, 1, 1, 'Inhouse', NULL, NULL, 8, 10, '2025-10-05 10:10:56'),
(89, 'Asian Development Bank Educational Assistance Program', 'Merit-based scholarship supporting Architecture students', 'The Asian Development Bank Educational Assistance Program is a prestigious program designed to support exceptional students pursuing excellence in Architecture. This scholarship program, generously funded by Asian Development Bank, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Architecture, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-26', 25000.00, 'Asian Development Bank', 'Non-Academic', 1, 0, 1, 'Local-Private', NULL, NULL, 8, 10, '2025-10-05 10:10:56'),
(90, 'Distinguished Social Sciences Student Grant', 'Financial assistance for outstanding students in Social Sciences', 'The Distinguished Social Sciences Student Grant is a prestigious program designed to support exceptional students pursuing excellence in Social Sciences. This scholarship program, generously funded by City Government, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 100,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Social Sciences, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-24', 100000.00, 'City Government', 'Non-Academic', 1, 0, 1, 'Inhouse', NULL, NULL, 2, 10, '2025-10-05 10:10:56'),
(93, 'San Miguel Foundation Educational Assistance Program', 'Support program for aspiring Arts professionals', 'The San Miguel Foundation Educational Assistance Program is a prestigious program designed to support exceptional students pursuing excellence in Arts. This scholarship program, generously funded by San Miguel Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 5,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Arts, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-22', 5000.00, 'San Miguel Foundation', 'Non-Academic', 0, 1, 1, 'International', NULL, NULL, 4, 10, '2025-10-05 10:10:56'),
(94, 'Outstanding Education Student Award', 'Academic excellence award in Education', 'The Outstanding Education Student Award is a prestigious program designed to support exceptional students pursuing excellence in Education. This scholarship program, generously funded by Local Government Unit, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 15,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Education, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-30', 15000.00, 'Local Government Unit', 'Non-Academic', 0, 0, 1, 'International', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(95, 'Social Sciences Achievement Grant', 'Educational grant for deserving Social Sciences scholars', 'The Social Sciences Achievement Grant is a prestigious program designed to support exceptional students pursuing excellence in Social Sciences. This scholarship program, generously funded by Lions Club, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Social Sciences, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-06', 20000.00, 'Lions Club', 'Academic', 0, 1, 1, 'International', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(96, 'Rising Stars in Mathematics', 'Educational grant for deserving Mathematics scholars', 'The Rising Stars in Mathematics is a prestigious program designed to support exceptional students pursuing excellence in Mathematics. This scholarship program, generously funded by ABS-CBN Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Mathematics, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-14', 25000.00, 'ABS-CBN Foundation', 'Non-Academic', 1, 0, 1, 'International', NULL, NULL, 5, 10, '2025-10-05 10:10:56'),
(97, 'Distinguished Business Student Grant', 'Financial assistance for outstanding students in Business', 'The Distinguished Business Student Grant is a prestigious program designed to support exceptional students pursuing excellence in Business. This scholarship program, generously funded by Rotary Club, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 100,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Business, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-18', 100000.00, 'Rotary Club', 'Non-Academic', 0, 0, 1, 'Local-Private', NULL, NULL, 8, 10, '2025-10-05 10:10:56'),
(99, 'Academic Excellence in Management', 'Support program for aspiring Management professionals', 'The Academic Excellence in Management is a prestigious program designed to support exceptional students pursuing excellence in Management. This scholarship program, generously funded by CHED, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 30,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Management, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-28', 30000.00, 'CHED', 'Academic', 1, 0, 1, 'Local-Private', NULL, NULL, 4, 10, '2025-10-05 10:10:56'),
(102, 'Excellence in Communication Scholarship', 'Financial assistance for outstanding students in Communication', 'The Excellence in Communication Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Communication. This scholarship program, generously funded by Asian Development Bank, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 100,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Communication, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-02', 100000.00, 'Asian Development Bank', 'Academic', 0, 0, 1, 'Local-Government', NULL, NULL, 9, 10, '2025-10-05 10:10:56'),
(104, 'City Government Educational Assistance Program', 'Academic excellence award in Environmental Studies', 'The City Government Educational Assistance Program is a prestigious program designed to support exceptional students pursuing excellence in Environmental Studies. This scholarship program, generously funded by City Government, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 10,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Environmental Studies, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-24', 10000.00, 'City Government', 'Academic', 0, 0, 1, 'Local-Private', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(105, 'Excellence in Architecture Scholarship', 'Academic excellence award in Architecture', 'The Excellence in Architecture Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Architecture. This scholarship program, generously funded by CHED, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 30,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Architecture, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-15', 30000.00, 'CHED', 'Academic', 0, 1, 1, 'Local-Private', NULL, NULL, 2, 10, '2025-10-05 10:10:56'),
(106, 'Asian Development Bank Achievers Scholarship', 'Support program for aspiring Communication professionals', 'The Asian Development Bank Achievers Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Communication. This scholarship program, generously funded by Asian Development Bank, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 15,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Communication, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-18', 15000.00, 'Asian Development Bank', 'Non-Academic', 1, 1, 1, 'Local-Private', NULL, NULL, 2, 10, '2025-10-05 10:10:56'),
(107, 'San Miguel Foundation Educational Assistance Program', 'Merit-based scholarship supporting Communication students', 'The San Miguel Foundation Educational Assistance Program is a prestigious program designed to support exceptional students pursuing excellence in Communication. This scholarship program, generously funded by San Miguel Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 50,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Communication, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-04-11', 50000.00, 'San Miguel Foundation', 'Non-Academic', 1, 0, 1, 'Local-Private', NULL, NULL, 3, 10, '2025-10-05 10:10:56'),
(108, 'Future Leaders in Economics', 'Merit-based scholarship supporting Economics students', 'The Future Leaders in Economics is a prestigious program designed to support exceptional students pursuing excellence in Economics. This scholarship program, generously funded by BPI Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 5,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Economics, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-11-07', 5000.00, 'BPI Foundation', 'Academic', 0, 0, 1, 'International', NULL, NULL, 1, 10, '2025-10-05 10:10:56'),
(111, 'Pioneers in Economics Award', 'Support program for aspiring Economics professionals', 'The Pioneers in Economics Award is a prestigious program designed to support exceptional students pursuing excellence in Economics. This scholarship program, generously funded by UNICEF Philippines, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Economics, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-31', 25000.00, 'UNICEF Philippines', 'Non-Academic', 1, 1, 1, 'Local-Private', NULL, NULL, 4, 10, '2025-10-05 10:10:56'),
(120, 'City Government Educational Support Fund', 'Merit-based scholarship supporting Philosophy students', 'The City Government Educational Support Fund is a prestigious program designed to support exceptional students pursuing excellence in Philosophy. This scholarship program, generously funded by City Government, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Philosophy, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-04-08', 25000.00, 'City Government', 'Academic', 0, 1, 1, 'Local-Government', NULL, NULL, 6, 10, '2025-10-05 10:10:56'),
(121, 'Distinguished Technology Student Grant', 'Educational grant for deserving Technology scholars', 'The Distinguished Technology Student Grant is a prestigious program designed to support exceptional students pursuing excellence in Technology. This scholarship program, generously funded by SM Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 50,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Technology, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-21', 50000.00, 'SM Foundation', 'Non-Academic', 0, 1, 1, 'Inhouse', NULL, NULL, 4, 10, '2025-10-05 10:10:56'),
(127, 'Outstanding Agriculture Student Award', 'Educational grant for deserving Agriculture scholars', 'The Outstanding Agriculture Student Award is a prestigious program designed to support exceptional students pursuing excellence in Agriculture. This scholarship program, generously funded by BPI Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Agriculture, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-19', 20000.00, 'BPI Foundation', 'Non-Academic', 1, 1, 1, 'Local-Government', NULL, NULL, 9, 10, '2025-10-05 10:10:56'),
(132, 'Academic Excellence in Social Sciences', 'Academic excellence award in Social Sciences', 'The Academic Excellence in Social Sciences is a prestigious program designed to support exceptional students pursuing excellence in Social Sciences. This scholarship program, generously funded by Gokongwei Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Social Sciences, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-25', 20000.00, 'Gokongwei Foundation', 'Non-Academic', 0, 0, 1, 'Local-Government', NULL, NULL, 6, 10, '2025-10-05 10:10:56');
INSERT INTO `scholarships` (`id`, `name`, `description`, `details`, `deadline`, `amount`, `sponsor`, `type`, `is_renewable`, `is_exclusive`, `is_active`, `offer_type`, `display_image_path`, `previous_ids`, `campus_id`, `semester_id`, `created_at`) VALUES
(134, 'Metrobank Foundation Educational Assistance Program', 'Academic excellence award in Philosophy', 'The Metrobank Foundation Educational Assistance Program is a prestigious program designed to support exceptional students pursuing excellence in Philosophy. This scholarship program, generously funded by Metrobank Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Philosophy, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-04-22', 20000.00, 'Metrobank Foundation', 'Academic', 1, 1, 1, 'Inhouse', NULL, NULL, 8, 10, '2025-10-05 10:10:56'),
(136, 'Philosophy Academic Support Grant', 'Educational grant for deserving Philosophy scholars', 'The Philosophy Academic Support Grant is a prestigious program designed to support exceptional students pursuing excellence in Philosophy. This scholarship program, generously funded by Kiwanis International, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 100,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Philosophy, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-22', 100000.00, 'Kiwanis International', 'Non-Academic', 0, 0, 1, 'Local-Private', NULL, NULL, 4, 10, '2025-10-05 10:10:56'),
(138, 'Distinguished Biology Student Grant', 'Support program for aspiring Biology professionals', 'The Distinguished Biology Student Grant is a prestigious program designed to support exceptional students pursuing excellence in Biology. This scholarship program, generously funded by ABS-CBN Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Biology, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-16', 25000.00, 'ABS-CBN Foundation', 'Academic', 1, 1, 1, 'Inhouse', NULL, NULL, 5, 10, '2025-10-05 10:10:56'),
(142, 'Communication Academic Support Grant', 'Academic excellence award in Communication', 'The Communication Academic Support Grant is a prestigious program designed to support exceptional students pursuing excellence in Communication. This scholarship program, generously funded by Ayala Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Communication, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-04-27', 25000.00, 'Ayala Foundation', 'Non-Academic', 0, 1, 1, 'International', NULL, NULL, 5, 10, '2025-10-05 10:10:56'),
(143, 'Rising Stars in Technology', 'Academic excellence award in Technology', 'The Rising Stars in Technology is a prestigious program designed to support exceptional students pursuing excellence in Technology. This scholarship program, generously funded by BDO Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 75,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Technology, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-07', 75000.00, 'BDO Foundation', 'Non-Academic', 1, 0, 1, 'International', NULL, NULL, 2, 10, '2025-10-05 10:10:56'),
(145, 'Arts Innovation Scholarship', 'Financial assistance for outstanding students in Arts', 'The Arts Innovation Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Arts. This scholarship program, generously funded by Jollibee Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Arts, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-03', 20000.00, 'Jollibee Foundation', 'Academic', 0, 0, 1, 'International', NULL, NULL, 2, 10, '2025-10-05 10:10:56'),
(146, 'SM Foundation Achievers Scholarship', 'Support program for aspiring Chemistry professionals', 'The SM Foundation Achievers Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Chemistry. This scholarship program, generously funded by SM Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 10,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Chemistry, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-04-19', 10000.00, 'SM Foundation', 'Non-Academic', 1, 0, 1, 'Local-Private', NULL, NULL, 2, 10, '2025-10-05 10:10:56'),
(148, 'Chemistry Innovation Scholarship', 'Financial assistance for outstanding students in Chemistry', 'The Chemistry Innovation Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Chemistry. This scholarship program, generously funded by BDO Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 75,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Chemistry, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-12', 75000.00, 'BDO Foundation', 'Non-Academic', 1, 0, 1, 'International', NULL, NULL, 4, 10, '2025-10-05 10:10:56'),
(150, 'Distinguished Psychology Student Grant', 'Financial assistance for outstanding students in Psychology', 'The Distinguished Psychology Student Grant is a prestigious program designed to support exceptional students pursuing excellence in Psychology. This scholarship program, generously funded by Lions Club, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 30,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Psychology, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-14', 30000.00, 'Lions Club', 'Non-Academic', 0, 1, 1, 'Local-Government', NULL, NULL, 5, 10, '2025-10-05 10:10:56'),
(152, 'History Achievement Grant', 'Academic excellence award in History', 'The History Achievement Grant is a prestigious program designed to support exceptional students pursuing excellence in History. This scholarship program, generously funded by Provincial Government, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 15,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of History, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-02', 15000.00, 'Provincial Government', 'Non-Academic', 0, 0, 1, 'Local-Private', NULL, NULL, 5, 10, '2025-10-05 10:10:56'),
(154, 'Academic Excellence in Engineering', 'Educational grant for deserving Engineering scholars', 'The Academic Excellence in Engineering is a prestigious program designed to support exceptional students pursuing excellence in Engineering. This scholarship program, generously funded by Local Government Unit, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 40,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Engineering, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-04-04', 40000.00, 'Local Government Unit', 'Non-Academic', 1, 1, 1, 'Local-Private', NULL, NULL, 3, 10, '2025-10-05 10:10:56'),
(155, 'Rising Stars in Communication', 'Merit-based scholarship supporting Communication students', 'The Rising Stars in Communication is a prestigious program designed to support exceptional students pursuing excellence in Communication. This scholarship program, generously funded by MVP Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Communication, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-24', 25000.00, 'MVP Foundation', 'Academic', 0, 0, 1, 'Inhouse', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(157, 'Distinguished Environmental Studies Student Grant', 'Support program for aspiring Environmental Studies professionals', 'The Distinguished Environmental Studies Student Grant is a prestigious program designed to support exceptional students pursuing excellence in Environmental Studies. This scholarship program, generously funded by BPI Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 15,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Environmental Studies, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-25', 15000.00, 'BPI Foundation', 'Academic', 0, 0, 1, 'Inhouse', NULL, NULL, 2, 10, '2025-10-05 10:10:56'),
(158, 'Arts Achievement Grant', 'Financial assistance for outstanding students in Arts', 'The Arts Achievement Grant is a prestigious program designed to support exceptional students pursuing excellence in Arts. This scholarship program, generously funded by BDO Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 10,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Arts, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-04-18', 10000.00, 'BDO Foundation', 'Non-Academic', 0, 1, 1, 'Local-Private', NULL, NULL, 4, 10, '2025-10-05 10:10:56'),
(163, 'BPI Foundation Achievers Scholarship', 'Educational grant for deserving Nursing scholars', 'The BPI Foundation Achievers Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Nursing. This scholarship program, generously funded by BPI Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Nursing, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-21', 25000.00, 'BPI Foundation', 'Non-Academic', 1, 1, 1, 'International', NULL, NULL, 6, 10, '2025-10-05 10:10:56'),
(166, 'Academic Excellence in Education', 'Academic excellence award in Education', 'The Academic Excellence in Education is a prestigious program designed to support exceptional students pursuing excellence in Education. This scholarship program, generously funded by Cagayan Valley Alumni, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 50,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Education, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-04', 50000.00, 'Cagayan Valley Alumni', 'Academic', 0, 0, 1, 'Local-Private', NULL, NULL, 9, 10, '2025-10-05 10:10:56'),
(167, 'Education Academic Support Grant', 'Academic excellence award in Education', 'The Education Academic Support Grant is a prestigious program designed to support exceptional students pursuing excellence in Education. This scholarship program, generously funded by ABS-CBN Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 30,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Education, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-13', 30000.00, 'ABS-CBN Foundation', 'Academic', 1, 0, 1, 'Local-Private', NULL, NULL, 4, 10, '2025-10-05 10:10:56'),
(168, 'Rising Stars in Computer Science', 'Merit-based scholarship supporting Computer Science students', 'The Rising Stars in Computer Science is a prestigious program designed to support exceptional students pursuing excellence in Computer Science. This scholarship program, generously funded by Local Government Unit, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 5,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Computer Science, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-10', 5000.00, 'Local Government Unit', 'Academic', 1, 0, 1, 'Inhouse', NULL, NULL, 8, 10, '2025-10-05 10:10:56'),
(169, 'Department of Education Achievers Scholarship', 'Merit-based scholarship supporting Economics students', 'The Department of Education Achievers Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Economics. This scholarship program, generously funded by Department of Education, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 5,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Economics, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-29', 5000.00, 'Department of Education', 'Academic', 1, 1, 1, 'Inhouse', NULL, NULL, 8, 10, '2025-10-05 10:10:56'),
(171, 'CHED Achievers Scholarship', 'Educational grant for deserving Computer Science scholars', 'The CHED Achievers Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Computer Science. This scholarship program, generously funded by CHED, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Computer Science, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-04-12', 20000.00, 'CHED', 'Academic', 1, 0, 1, 'Local-Private', NULL, NULL, 1, 10, '2025-10-05 10:10:56'),
(172, 'Future Leaders in Psychology', 'Academic excellence award in Psychology', 'The Future Leaders in Psychology is a prestigious program designed to support exceptional students pursuing excellence in Psychology. This scholarship program, generously funded by Metrobank Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Psychology, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-04-21', 25000.00, 'Metrobank Foundation', 'Non-Academic', 1, 0, 1, 'International', NULL, NULL, 8, 10, '2025-10-05 10:10:56');
INSERT INTO `scholarships` (`id`, `name`, `description`, `details`, `deadline`, `amount`, `sponsor`, `type`, `is_renewable`, `is_exclusive`, `is_active`, `offer_type`, `display_image_path`, `previous_ids`, `campus_id`, `semester_id`, `created_at`) VALUES
(173, 'Pioneers in Social Sciences Award', 'Academic excellence award in Social Sciences', 'The Pioneers in Social Sciences Award is a prestigious program designed to support exceptional students pursuing excellence in Social Sciences. This scholarship program, generously funded by Rotary Club, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 100,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Social Sciences, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-17', 100000.00, 'Rotary Club', 'Academic', 1, 0, 1, 'Inhouse', NULL, NULL, 2, 10, '2025-10-05 10:10:56'),
(174, 'Provincial Government Community Scholar Program', 'Merit-based scholarship supporting Architecture students', 'The Provincial Government Community Scholar Program is a prestigious program designed to support exceptional students pursuing excellence in Architecture. This scholarship program, generously funded by Provincial Government, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 15,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Architecture, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-13', 15000.00, 'Provincial Government', 'Non-Academic', 1, 0, 1, 'Local-Private', NULL, NULL, 8, 10, '2025-10-05 10:10:56'),
(176, 'Ayala Foundation Achievers Scholarship', 'Financial assistance for outstanding students in Computer Science', 'The Ayala Foundation Achievers Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Computer Science. This scholarship program, generously funded by Ayala Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 100,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Computer Science, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-12', 100000.00, 'Ayala Foundation', 'Non-Academic', 0, 0, 1, 'Local-Government', NULL, NULL, 6, 10, '2025-10-05 10:10:56'),
(178, 'Department of Education Community Scholar Program', 'Support program for aspiring Science professionals', 'The Department of Education Community Scholar Program is a prestigious program designed to support exceptional students pursuing excellence in Science. This scholarship program, generously funded by Department of Education, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 100,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Science, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-16', 100000.00, 'Department of Education', 'Non-Academic', 1, 1, 1, 'Local-Private', NULL, NULL, 4, 10, '2025-10-05 10:10:56'),
(179, 'Agriculture Innovation Scholarship', 'Academic excellence award in Agriculture', 'The Agriculture Innovation Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Agriculture. This scholarship program, generously funded by Local Government Unit, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 5,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Agriculture, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-25', 5000.00, 'Local Government Unit', 'Academic', 0, 0, 1, 'Local-Government', NULL, NULL, 2, 10, '2025-10-05 10:10:56'),
(180, 'Rising Stars in Environmental Studies', 'Merit-based scholarship supporting Environmental Studies students', 'The Rising Stars in Environmental Studies is a prestigious program designed to support exceptional students pursuing excellence in Environmental Studies. This scholarship program, generously funded by UNICEF Philippines, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Environmental Studies, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-11-02', 20000.00, 'UNICEF Philippines', 'Non-Academic', 0, 0, 1, 'Inhouse', NULL, NULL, 6, 10, '2025-10-05 10:10:56'),
(181, 'Technology Academic Support Grant', 'Support program for aspiring Technology professionals', 'The Technology Academic Support Grant is a prestigious program designed to support exceptional students pursuing excellence in Technology. This scholarship program, generously funded by Provincial Government, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 15,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Technology, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-26', 15000.00, 'Provincial Government', 'Non-Academic', 1, 1, 1, 'Inhouse', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(182, 'Excellence in Mathematics Scholarship', 'Support program for aspiring Mathematics professionals', 'The Excellence in Mathematics Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Mathematics. This scholarship program, generously funded by Provincial Government, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Mathematics, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-07', 25000.00, 'Provincial Government', 'Non-Academic', 0, 1, 1, 'Local-Government', NULL, NULL, 5, 10, '2025-10-05 10:10:56'),
(184, 'Rising Stars in Medicine', 'Educational grant for deserving Medicine scholars', 'The Rising Stars in Medicine is a prestigious program designed to support exceptional students pursuing excellence in Medicine. This scholarship program, generously funded by Metrobank Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 50,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Medicine, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-02', 50000.00, 'Metrobank Foundation', 'Non-Academic', 0, 1, 1, 'International', NULL, NULL, 3, 10, '2025-10-05 10:10:56'),
(186, 'SM Foundation Community Scholar Program', 'Financial assistance for outstanding students in Engineering', 'The SM Foundation Community Scholar Program is a prestigious program designed to support exceptional students pursuing excellence in Engineering. This scholarship program, generously funded by SM Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 10,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Engineering, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-01', 10000.00, 'SM Foundation', 'Academic', 0, 1, 1, 'Inhouse', NULL, NULL, 1, 10, '2025-10-05 10:10:56'),
(188, 'Rising Stars in Business', 'Financial assistance for outstanding students in Business', 'The Rising Stars in Business is a prestigious program designed to support exceptional students pursuing excellence in Business. This scholarship program, generously funded by Metrobank Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 75,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Business, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-31', 75000.00, 'Metrobank Foundation', 'Academic', 1, 0, 1, 'Local-Government', NULL, NULL, 1, 10, '2025-10-05 10:10:56'),
(193, 'Distinguished Philosophy Student Grant', 'Financial assistance for outstanding students in Philosophy', 'The Distinguished Philosophy Student Grant is a prestigious program designed to support exceptional students pursuing excellence in Philosophy. This scholarship program, generously funded by Kiwanis International, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 10,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Philosophy, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-30', 10000.00, 'Kiwanis International', 'Academic', 1, 1, 1, 'Local-Government', NULL, NULL, 5, 10, '2025-10-05 10:10:56'),
(196, 'Excellence in Chemistry Scholarship', 'Merit-based scholarship supporting Chemistry students', 'The Excellence in Chemistry Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Chemistry. This scholarship program, generously funded by Kiwanis International, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 10,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Chemistry, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-11-09', 10000.00, 'Kiwanis International', 'Academic', 0, 1, 1, 'International', NULL, NULL, 5, 10, '2025-10-05 10:10:56'),
(198, 'Future Leaders in Engineering', 'Support program for aspiring Engineering professionals', 'The Future Leaders in Engineering is a prestigious program designed to support exceptional students pursuing excellence in Engineering. This scholarship program, generously funded by GMA Kapuso Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 100,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Engineering, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-23', 100000.00, 'GMA Kapuso Foundation', 'Academic', 0, 0, 1, 'Local-Private', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(199, 'Future Leaders in Business', 'Financial assistance for outstanding students in Business', 'The Future Leaders in Business is a prestigious program designed to support exceptional students pursuing excellence in Business. This scholarship program, generously funded by Jollibee Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 15,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Business, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-04-01', 15000.00, 'Jollibee Foundation', 'Academic', 0, 0, 1, 'Local-Private', NULL, NULL, 1, 10, '2025-10-05 10:10:56'),
(201, 'Social Sciences Academic Support Grant', 'Financial assistance for outstanding students in Social Sciences', 'The Social Sciences Academic Support Grant is a prestigious program designed to support exceptional students pursuing excellence in Social Sciences. This scholarship program, generously funded by Metrobank Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 75,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Social Sciences, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-11-27', 75000.00, 'Metrobank Foundation', 'Academic', 1, 0, 1, 'Inhouse', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(205, 'History Achievement Grant', 'Educational grant for deserving History scholars', 'The History Achievement Grant is a prestigious program designed to support exceptional students pursuing excellence in History. This scholarship program, generously funded by Provincial Government, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of History, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-06', 20000.00, 'Provincial Government', 'Academic', 1, 0, 1, 'Local-Private', NULL, NULL, 3, 10, '2025-10-05 10:10:56'),
(207, 'Pioneers in Mathematics Award', 'Educational grant for deserving Mathematics scholars', 'The Pioneers in Mathematics Award is a prestigious program designed to support exceptional students pursuing excellence in Mathematics. This scholarship program, generously funded by UNICEF Philippines, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 40,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Mathematics, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-18', 40000.00, 'UNICEF Philippines', 'Non-Academic', 0, 0, 1, 'Inhouse', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(208, 'Distinguished Business Student Grant', 'Merit-based scholarship supporting Business students', 'The Distinguished Business Student Grant is a prestigious program designed to support exceptional students pursuing excellence in Business. This scholarship program, generously funded by SM Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 30,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Business, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-04-22', 30000.00, 'SM Foundation', 'Academic', 0, 0, 1, 'Local-Government', NULL, NULL, 1, 10, '2025-10-05 10:10:56'),
(210, 'Physics Academic Support Grant', 'Merit-based scholarship supporting Physics students', 'The Physics Academic Support Grant is a prestigious program designed to support exceptional students pursuing excellence in Physics. This scholarship program, generously funded by BDO Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 10,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Physics, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-22', 10000.00, 'BDO Foundation', 'Non-Academic', 0, 0, 1, 'International', NULL, NULL, 5, 10, '2025-10-05 10:10:56'),
(212, 'Academic Excellence in Architecture', 'Support program for aspiring Architecture professionals', 'The Academic Excellence in Architecture is a prestigious program designed to support exceptional students pursuing excellence in Architecture. This scholarship program, generously funded by SM Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 100,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Architecture, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-28', 100000.00, 'SM Foundation', 'Academic', 1, 0, 1, 'Local-Private', NULL, NULL, 6, 10, '2025-10-05 10:10:56');
INSERT INTO `scholarships` (`id`, `name`, `description`, `details`, `deadline`, `amount`, `sponsor`, `type`, `is_renewable`, `is_exclusive`, `is_active`, `offer_type`, `display_image_path`, `previous_ids`, `campus_id`, `semester_id`, `created_at`) VALUES
(213, 'Rotary Club Educational Assistance Program', 'Financial assistance for outstanding students in Engineering', 'The Rotary Club Educational Assistance Program is a prestigious program designed to support exceptional students pursuing excellence in Engineering. This scholarship program, generously funded by Rotary Club, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 75,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Engineering, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-25', 75000.00, 'Rotary Club', 'Academic', 1, 0, 1, 'Local-Private', NULL, NULL, 9, 10, '2025-10-05 10:10:56'),
(220, 'Provincial Government Educational Support Fund', 'Financial assistance for outstanding students in Environmental Studies', 'The Provincial Government Educational Support Fund is a prestigious program designed to support exceptional students pursuing excellence in Environmental Studies. This scholarship program, generously funded by Provincial Government, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 75,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Environmental Studies, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-01', 75000.00, 'Provincial Government', 'Academic', 0, 1, 1, 'Local-Private', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(221, 'Pioneers in Literature Award', 'Academic excellence award in Literature', 'The Pioneers in Literature Award is a prestigious program designed to support exceptional students pursuing excellence in Literature. This scholarship program, generously funded by Local Government Unit, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 15,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Literature, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-08', 15000.00, 'Local Government Unit', 'Academic', 0, 0, 1, 'International', NULL, NULL, 1, 10, '2025-10-05 10:10:56'),
(222, 'Physics Achievement Grant', 'Academic excellence award in Physics', 'The Physics Achievement Grant is a prestigious program designed to support exceptional students pursuing excellence in Physics. This scholarship program, generously funded by CHED, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Physics, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-08', 25000.00, 'CHED', 'Non-Academic', 0, 0, 1, 'Local-Government', NULL, NULL, 6, 10, '2025-10-05 10:10:56'),
(224, 'UNICEF Philippines Educational Support Fund', 'Financial assistance for outstanding students in Literature', 'The UNICEF Philippines Educational Support Fund is a prestigious program designed to support exceptional students pursuing excellence in Literature. This scholarship program, generously funded by UNICEF Philippines, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Literature, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-26', 20000.00, 'UNICEF Philippines', 'Academic', 0, 1, 1, 'Local-Government', NULL, NULL, 8, 10, '2025-10-05 10:10:56'),
(225, 'Academic Excellence in Business', 'Support program for aspiring Business professionals', 'The Academic Excellence in Business is a prestigious program designed to support exceptional students pursuing excellence in Business. This scholarship program, generously funded by GMA Kapuso Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 30,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Business, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-17', 30000.00, 'GMA Kapuso Foundation', 'Non-Academic', 1, 0, 1, 'Inhouse', NULL, NULL, 1, 10, '2025-10-05 10:10:56'),
(229, 'Literature Innovation Scholarship', 'Merit-based scholarship supporting Literature students', 'The Literature Innovation Scholarship is a prestigious program designed to support exceptional students pursuing excellence in Literature. This scholarship program, generously funded by Jollibee Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 10,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Literature, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-02-13', 10000.00, 'Jollibee Foundation', 'Non-Academic', 0, 1, 1, 'Local-Private', NULL, NULL, 3, 10, '2025-10-05 10:10:56'),
(230, 'Future Leaders in Philosophy', 'Academic excellence award in Philosophy', 'The Future Leaders in Philosophy is a prestigious program designed to support exceptional students pursuing excellence in Philosophy. This scholarship program, generously funded by Metrobank Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Philosophy, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-08', 25000.00, 'Metrobank Foundation', 'Academic', 0, 0, 1, 'Local-Private', NULL, NULL, 1, 10, '2025-10-05 10:10:56'),
(231, 'Academic Excellence in Nursing', 'Educational grant for deserving Nursing scholars', 'The Academic Excellence in Nursing is a prestigious program designed to support exceptional students pursuing excellence in Nursing. This scholarship program, generously funded by Kiwanis International, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 50,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Nursing, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-11-11', 50000.00, 'Kiwanis International', 'Academic', 0, 1, 1, 'Local-Private', NULL, NULL, 2, 10, '2025-10-05 10:10:56'),
(238, 'MVP Foundation Educational Assistance Program', 'Financial assistance for outstanding students in Philosophy', 'The MVP Foundation Educational Assistance Program is a prestigious program designed to support exceptional students pursuing excellence in Philosophy. This scholarship program, generously funded by MVP Foundation, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 100,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is exclusively available to selected qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Philosophy, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-28', 100000.00, 'MVP Foundation', 'Academic', 0, 0, 1, 'Local-Government', NULL, NULL, 4, 10, '2025-10-05 10:10:56'),
(240, 'Business Achievement Grant', 'Academic excellence award in Business', 'The Business Achievement Grant is a prestigious program designed to support exceptional students pursuing excellence in Business. This scholarship program, generously funded by UNICEF Philippines, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this renewable scholarship will benefit from continuous support throughout their academic journey. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Business, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-11-06', 20000.00, 'UNICEF Philippines', 'Academic', 1, 0, 1, 'Local-Government', NULL, NULL, 7, 10, '2025-10-05 10:10:56'),
(242, 'Rising Stars in Arts', 'Educational grant for deserving Arts scholars', 'The Rising Stars in Arts is a prestigious program designed to support exceptional students pursuing excellence in Arts. This scholarship program, generously funded by Provincial Government, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Arts, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2025-12-07', 25000.00, 'Provincial Government', 'Non-Academic', 0, 0, 1, 'Local-Private', NULL, NULL, 1, 10, '2025-10-05 10:10:56'),
(247, 'Future Leaders in Engineering', 'Academic excellence award in Engineering', 'The Future Leaders in Engineering is a prestigious program designed to support exceptional students pursuing excellence in Engineering. This scholarship program, generously funded by Department of Education, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 25,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Engineering, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis non-academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-01-12', 25000.00, 'Department of Education', 'Non-Academic', 0, 1, 1, 'Inhouse', NULL, NULL, 1, 10, '2025-10-05 10:10:56'),
(249, 'Pioneers in Arts Award', 'Academic excellence award in Arts', 'The Pioneers in Arts Award is a prestigious program designed to support exceptional students pursuing excellence in Arts. This scholarship program, generously funded by Kiwanis International, aims to nurture and develop the next generation of leaders and professionals who will contribute significantly to national development and global progress.\n\nEstablished to address the financial barriers that prevent talented students from achieving their full academic potential, this scholarship provides comprehensive support valued at PHP 20,000.00. The program recognizes that financial constraints should never be an obstacle to quality education, and seeks to empower deserving students through sustained educational assistance.\n\nRecipients of this scholarship will benefit from one-time financial assistance. The program is open to all qualified applicants, ensuring that support reaches those who demonstrate both academic merit and financial need.\n\nBeyond financial assistance, scholars gain access to a network of alumni and professionals in the field of Arts, providing mentorship opportunities, career guidance, and professional development workshops. The scholarship program also includes regular academic monitoring and support services to ensure scholars maintain excellent academic performance and successfully complete their degree programs.\n\nThis academic scholarship emphasizes the importance of maintaining high academic standards while also encouraging scholars to engage in community service and extracurricular activities. Scholars are expected to maintain a minimum GPA, participate in scholarship program activities, and demonstrate leadership qualities within their campus communities.\n\nThe application process is rigorous but fair, designed to identify students who not only excel academically but also demonstrate strong character, leadership potential, and commitment to using their education for the betterment of society. All qualified students are encouraged to apply and take advantage of this exceptional educational opportunity.', '2026-03-29', 20000.00, 'Kiwanis International', 'Academic', 0, 0, 1, 'Local-Government', NULL, NULL, 6, 10, '2025-10-05 10:10:56');

-- --------------------------------------------------------

--
-- Table structure for table `scholarship_requirements`
--

CREATE TABLE `scholarship_requirements` (
  `id` bigint(20) NOT NULL,
  `is_optional` tinyint(1) NOT NULL DEFAULT 0,
  `scholarship_id` bigint(20) NOT NULL,
  `requirement_type_id` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `scholarship_requirements`
--

INSERT INTO `scholarship_requirements` (`id`, `is_optional`, `scholarship_id`, `requirement_type_id`) VALUES
(1, 0, 1, 9),
(2, 0, 1, 14),
(15, 0, 5, 15),
(16, 0, 5, 17),
(17, 0, 5, 23),
(18, 1, 5, 4),
(19, 0, 5, 14),
(20, 1, 6, 8),
(21, 1, 6, 11),
(22, 1, 6, 3),
(23, 0, 6, 20),
(32, 0, 9, 22),
(33, 0, 9, 17),
(34, 0, 10, 2),
(35, 0, 10, 17),
(36, 0, 10, 4),
(37, 0, 10, 6),
(45, 0, 13, 10),
(46, 1, 13, 3),
(47, 0, 14, 21),
(48, 0, 14, 8),
(49, 0, 15, 4),
(50, 0, 15, 18),
(51, 0, 16, 11),
(52, 0, 16, 17),
(53, 0, 17, 2),
(54, 0, 17, 22),
(55, 0, 17, 12),
(56, 0, 18, 18),
(57, 0, 18, 22),
(58, 0, 19, 24),
(59, 0, 19, 17),
(60, 1, 19, 2),
(75, 1, 23, 13),
(76, 0, 23, 4),
(77, 0, 23, 1),
(84, 0, 26, 8),
(85, 1, 26, 24),
(95, 0, 30, 7),
(96, 1, 30, 5),
(97, 0, 30, 12),
(98, 1, 30, 4),
(99, 0, 30, 6),
(100, 1, 31, 9),
(101, 0, 31, 18),
(102, 0, 31, 1),
(103, 0, 32, 10),
(104, 0, 32, 17),
(105, 0, 32, 24),
(106, 0, 33, 19),
(107, 0, 33, 23),
(108, 0, 33, 17),
(109, 1, 33, 10),
(110, 1, 33, 11),
(116, 0, 35, 11),
(117, 0, 35, 22),
(118, 0, 35, 12),
(123, 1, 37, 23),
(124, 1, 37, 18),
(125, 0, 37, 9),
(126, 0, 37, 15),
(127, 1, 37, 12),
(128, 0, 38, 17),
(129, 1, 38, 8),
(130, 1, 38, 1),
(131, 0, 38, 23),
(136, 1, 40, 5),
(137, 1, 40, 11),
(138, 1, 41, 7),
(139, 1, 41, 22),
(140, 0, 41, 24),
(152, 1, 45, 19),
(153, 1, 45, 23),
(154, 0, 45, 10),
(155, 1, 45, 14),
(156, 0, 45, 13),
(160, 0, 47, 23),
(161, 1, 47, 10),
(162, 0, 47, 24),
(163, 0, 48, 3),
(164, 0, 48, 6),
(165, 1, 48, 20),
(166, 0, 48, 23),
(184, 0, 53, 5),
(185, 0, 53, 15),
(186, 1, 53, 14),
(187, 0, 53, 13),
(188, 1, 53, 9),
(203, 0, 58, 8),
(204, 0, 58, 7),
(205, 0, 58, 12),
(214, 0, 61, 5),
(215, 0, 61, 21),
(218, 0, 63, 2),
(219, 0, 63, 12),
(220, 0, 63, 14),
(221, 1, 63, 20),
(222, 0, 64, 10),
(223, 0, 64, 22),
(224, 0, 64, 8),
(230, 0, 66, 5),
(231, 0, 66, 19),
(232, 0, 66, 22),
(233, 0, 66, 14),
(242, 0, 70, 9),
(243, 0, 70, 4),
(244, 0, 70, 3),
(245, 1, 70, 22),
(246, 1, 71, 18),
(247, 1, 71, 22),
(248, 1, 71, 11),
(249, 0, 71, 7),
(250, 0, 72, 8),
(251, 1, 72, 18),
(252, 0, 72, 10),
(271, 1, 78, 14),
(272, 0, 78, 12),
(273, 1, 79, 6),
(274, 1, 79, 7),
(275, 0, 79, 10),
(276, 0, 79, 5),
(277, 0, 80, 7),
(278, 1, 80, 13),
(284, 0, 82, 21),
(285, 0, 82, 14),
(286, 1, 82, 6),
(287, 0, 82, 4),
(288, 0, 83, 17),
(289, 0, 83, 15),
(290, 0, 83, 2),
(291, 0, 83, 16),
(292, 0, 83, 5),
(293, 0, 84, 16),
(294, 0, 84, 3),
(295, 0, 85, 11),
(296, 0, 85, 19),
(297, 0, 85, 9),
(298, 0, 86, 3),
(299, 0, 86, 8),
(300, 0, 86, 12),
(301, 1, 87, 4),
(302, 0, 87, 5),
(303, 0, 87, 18),
(308, 0, 89, 19),
(309, 0, 89, 23),
(310, 0, 89, 8),
(311, 0, 90, 2),
(312, 0, 90, 21),
(313, 0, 90, 6),
(323, 0, 93, 17),
(324, 0, 93, 5),
(325, 0, 93, 13),
(326, 0, 93, 7),
(327, 0, 93, 10),
(328, 0, 94, 11),
(329, 0, 94, 16),
(330, 0, 94, 7),
(331, 0, 94, 17),
(332, 0, 95, 13),
(333, 0, 95, 9),
(334, 0, 95, 3),
(335, 1, 96, 6),
(336, 0, 96, 15),
(337, 0, 96, 18),
(338, 1, 97, 24),
(339, 0, 97, 4),
(340, 0, 97, 12),
(341, 0, 97, 15),
(342, 1, 97, 6),
(348, 0, 99, 5),
(349, 0, 99, 6),
(350, 1, 99, 11),
(351, 1, 99, 4),
(352, 0, 99, 16),
(358, 1, 102, 15),
(359, 1, 102, 1),
(362, 1, 104, 5),
(363, 0, 104, 9),
(364, 0, 104, 24),
(365, 1, 105, 21),
(366, 0, 105, 1),
(367, 0, 106, 10),
(368, 0, 106, 12),
(369, 0, 106, 15),
(370, 0, 106, 2),
(371, 0, 107, 2),
(372, 1, 107, 9),
(373, 0, 107, 19),
(374, 0, 108, 6),
(375, 0, 108, 17),
(376, 0, 108, 15),
(385, 1, 111, 12),
(386, 0, 111, 19),
(387, 0, 111, 5),
(388, 0, 111, 22),
(389, 1, 111, 17),
(417, 0, 120, 13),
(418, 1, 120, 8),
(419, 0, 120, 9),
(420, 0, 121, 2),
(421, 0, 121, 16),
(438, 0, 127, 22),
(439, 0, 127, 23),
(440, 0, 127, 8),
(456, 0, 132, 21),
(457, 0, 132, 17),
(458, 0, 132, 3),
(459, 0, 132, 18),
(464, 0, 134, 14),
(465, 0, 134, 6),
(466, 0, 134, 5),
(467, 0, 134, 13),
(468, 1, 134, 4),
(473, 1, 136, 4),
(474, 1, 136, 13),
(475, 1, 136, 22),
(476, 0, 136, 24),
(479, 1, 138, 19),
(480, 0, 138, 1),
(481, 1, 138, 3),
(496, 0, 142, 2),
(497, 0, 142, 13),
(498, 0, 142, 17),
(499, 1, 142, 7),
(500, 1, 142, 9),
(501, 1, 143, 19),
(502, 1, 143, 10),
(506, 1, 145, 3),
(507, 0, 145, 19),
(508, 0, 145, 1),
(509, 1, 145, 24),
(510, 1, 146, 6),
(511, 0, 146, 24),
(512, 0, 146, 22),
(517, 0, 148, 3),
(518, 0, 148, 18),
(519, 1, 148, 17),
(523, 0, 150, 22),
(524, 1, 150, 9),
(525, 0, 150, 17),
(530, 1, 152, 10),
(531, 1, 152, 22),
(532, 0, 152, 23),
(538, 1, 154, 5),
(539, 1, 154, 7),
(540, 0, 154, 18),
(541, 0, 154, 6),
(542, 0, 155, 2),
(543, 1, 155, 9),
(544, 1, 155, 21),
(545, 0, 155, 10),
(548, 1, 157, 17),
(549, 0, 157, 16),
(550, 0, 157, 3),
(551, 0, 157, 2),
(552, 0, 158, 12),
(553, 1, 158, 5),
(554, 0, 158, 22),
(555, 0, 158, 9),
(569, 0, 163, 1),
(570, 1, 163, 20),
(579, 0, 166, 11),
(580, 0, 166, 21),
(581, 0, 166, 3),
(582, 0, 166, 17),
(583, 0, 167, 13),
(584, 0, 167, 23),
(585, 0, 168, 1),
(586, 0, 168, 4),
(587, 1, 168, 6),
(588, 0, 169, 6),
(589, 1, 169, 19),
(590, 0, 169, 5),
(593, 1, 171, 2),
(594, 0, 171, 13),
(595, 0, 171, 22),
(596, 0, 171, 19),
(597, 1, 171, 24),
(598, 0, 172, 14),
(599, 0, 172, 20),
(600, 0, 173, 5),
(601, 0, 173, 10),
(602, 1, 173, 12),
(603, 0, 174, 19),
(604, 1, 174, 4),
(605, 0, 174, 9),
(610, 1, 176, 7),
(611, 0, 176, 4),
(612, 0, 176, 9),
(613, 1, 176, 14),
(614, 0, 176, 19),
(619, 1, 178, 20),
(620, 0, 178, 24),
(621, 0, 178, 1),
(622, 0, 179, 22),
(623, 1, 179, 6),
(624, 1, 180, 6),
(625, 1, 180, 5),
(626, 0, 180, 15),
(627, 1, 180, 2),
(628, 0, 181, 1),
(629, 0, 181, 15),
(630, 0, 181, 13),
(631, 0, 182, 5),
(632, 0, 182, 4),
(633, 1, 182, 21),
(636, 0, 184, 19),
(637, 0, 184, 13),
(638, 1, 184, 14),
(639, 0, 184, 10),
(644, 1, 186, 6),
(645, 0, 186, 15),
(646, 1, 186, 21),
(650, 1, 188, 2),
(651, 1, 188, 5),
(652, 1, 188, 16),
(653, 1, 188, 11),
(654, 0, 188, 14),
(666, 0, 193, 23),
(667, 0, 193, 24),
(668, 1, 193, 4),
(673, 0, 196, 21),
(674, 0, 196, 20),
(675, 0, 196, 13),
(676, 1, 196, 19),
(680, 0, 198, 24),
(681, 0, 198, 17),
(682, 0, 198, 22),
(683, 0, 198, 23),
(684, 1, 198, 15),
(685, 1, 199, 8),
(686, 1, 199, 4),
(687, 0, 199, 24),
(692, 0, 201, 6),
(693, 1, 201, 20),
(701, 0, 205, 12),
(702, 0, 205, 23),
(703, 0, 205, 8),
(704, 0, 205, 3),
(705, 0, 205, 16),
(710, 1, 207, 18),
(711, 0, 207, 21),
(712, 0, 208, 2),
(713, 0, 208, 11),
(714, 0, 208, 19),
(715, 1, 208, 24),
(721, 1, 210, 21),
(722, 1, 210, 4),
(723, 1, 210, 19),
(724, 0, 210, 14),
(725, 1, 210, 3),
(728, 0, 212, 17),
(729, 1, 212, 9),
(730, 0, 213, 1),
(731, 0, 213, 16),
(748, 0, 220, 19),
(749, 1, 220, 16),
(750, 0, 220, 15),
(751, 1, 220, 9),
(752, 1, 220, 3),
(753, 0, 221, 3),
(754, 0, 221, 7),
(755, 1, 221, 12),
(756, 1, 222, 21),
(757, 1, 222, 5),
(758, 1, 222, 3),
(759, 0, 222, 2),
(764, 0, 224, 16),
(765, 1, 224, 23),
(766, 1, 224, 11),
(767, 0, 225, 8),
(768, 0, 225, 12),
(769, 0, 225, 2),
(780, 0, 229, 9),
(781, 0, 229, 13),
(782, 1, 229, 2),
(783, 0, 229, 5),
(784, 1, 230, 3),
(785, 0, 230, 6),
(786, 0, 230, 2),
(787, 0, 231, 12),
(788, 1, 231, 7),
(789, 0, 231, 17),
(790, 0, 231, 2),
(791, 0, 231, 14),
(811, 1, 238, 16),
(812, 1, 238, 1),
(813, 1, 238, 13),
(814, 1, 238, 12),
(819, 0, 240, 10),
(820, 0, 240, 13),
(825, 0, 242, 19),
(826, 0, 242, 7),
(827, 1, 242, 10),
(828, 0, 242, 22),
(842, 0, 247, 1),
(843, 0, 247, 6),
(844, 0, 247, 3),
(845, 1, 247, 20),
(846, 0, 247, 13),
(850, 1, 249, 3),
(851, 0, 249, 22),
(852, 1, 249, 12),
(853, 1, 249, 8),
(854, 1, 249, 24);

-- --------------------------------------------------------

--
-- Table structure for table `semesters`
--

CREATE TABLE `semesters` (
  `id` bigint(20) NOT NULL,
  `semester` enum('1st','2nd') NOT NULL,
  `start_year` int(11) NOT NULL,
  `end_year` int(11) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `semesters`
--

INSERT INTO `semesters` (`id`, `semester`, `start_year`, `end_year`, `is_active`, `created_at`) VALUES
(1, '2nd', 2025, 2026, 0, '2025-09-09 05:18:51'),
(3, '1st', 2025, 2026, 0, '2025-09-09 05:18:51'),
(4, '2nd', 2026, 2027, 0, '2025-09-09 05:18:51'),
(5, '1st', 2027, 2028, 0, '2025-09-09 05:18:51'),
(6, '2nd', 2027, 2028, 0, '2025-09-09 05:18:51'),
(7, '1st', 2028, 2029, 0, '2025-09-09 05:18:51'),
(8, '2nd', 2028, 2029, 0, '2025-09-09 05:18:51'),
(9, '1st', 2029, 2030, 0, '2025-09-09 05:18:51'),
(10, '2nd', 2029, 2030, 1, '2025-09-09 05:18:51'),
(14, '1st', 2030, 2031, 0, '2025-09-16 02:35:56'),
(15, '2nd', 2030, 2031, 0, '2025-09-16 02:36:07'),
(16, '1st', 2031, 2032, 0, '2025-09-24 04:34:35');

-- --------------------------------------------------------

--
-- Table structure for table `session`
--

CREATE TABLE `session` (
  `id` bigint(20) NOT NULL,
  `session_token` varchar(64) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `is_remember_me` tinyint(1) NOT NULL DEFAULT 0,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `user_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sibling_orders`
--

CREATE TABLE `sibling_orders` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sibling_orders`
--

INSERT INTO `sibling_orders` (`id`, `name`, `is_active`, `created_at`) VALUES
(1, '1st', 1, '2025-09-09 23:40:44'),
(2, '2nd', 1, '2025-09-10 17:33:06'),
(3, '3rd', 1, '2025-09-10 17:33:06'),
(4, '4th', 1, '2025-09-10 17:33:06'),
(5, '5th', 1, '2025-09-10 17:33:06'),
(6, '6th', 1, '2025-09-10 17:33:06'),
(7, '7th', 1, '2025-09-10 17:33:06'),
(8, '8th', 1, '2025-09-10 17:33:06'),
(9, '9th', 1, '2025-09-10 17:33:06'),
(10, '10th', 1, '2025-09-10 17:33:06');

-- --------------------------------------------------------

--
-- Table structure for table `students_masterlist`
--

CREATE TABLE `students_masterlist` (
  `id` bigint(20) NOT NULL,
  `id_number` varchar(20) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `suffix` varchar(20) DEFAULT NULL,
  `sex` varchar(7) NOT NULL,
  `birthdate` date NOT NULL,
  `age` int(11) NOT NULL,
  `year_level` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `citizenship` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `civil_status_id` int(11) NOT NULL,
  `campus_id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `sibling_order_id` int(11) NOT NULL,
  `indigenous_affiliation_id` int(11) NOT NULL,
  `parents_monthly_income_id` int(11) NOT NULL,
  `religion_id` int(11) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `archived_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_account_activations`
--

CREATE TABLE `student_account_activations` (
  `id` bigint(20) NOT NULL,
  `student_id` bigint(20) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(64) NOT NULL,
  `campus_id` int(11) NOT NULL,
  `auth_code` text NOT NULL,
  `email` varchar(100) NOT NULL,
  `is_used` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `uploaded_requirements`
--

CREATE TABLE `uploaded_requirements` (
  `id` bigint(20) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `normalized_filename` varchar(500) NOT NULL,
  `file_type` varchar(50) NOT NULL,
  `file_size` varchar(100) NOT NULL,
  `application_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(64) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `student_id` bigint(20) DEFAULT NULL,
  `role_id` int(11) NOT NULL,
  `campus_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `remember_token` varchar(100) DEFAULT NULL,
  `remember_token_expires_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `is_active`, `email_verified_at`, `student_id`, `role_id`, `campus_id`, `created_at`, `remember_token`, `remember_token_expires_at`) VALUES
(1, 'superadmin', '$2y$10$nVdWVZObap/Aw0jYAbtxVeHH9r1NZhYAFSYHCbiuMzFQy.LFfpiCS', 1, NULL, NULL, 1, NULL, '2025-09-01 06:45:07', NULL, NULL),
(2, 'head_admin', '$2a$12$auf1LWxJL8hpYPw5K/x9DexeUcn7ZNrBUtkemq4yt3AZlem3DNf0y', 1, NULL, NULL, 2, NULL, '2025-09-02 09:21:14', NULL, NULL),
(9, 'carla.marie.sumigad', '$2y$10$M5PfxRw57K9df6yraafIS.3xcDJUpTw4MizeGlFm1k2znpL8S0/CO', 1, NULL, NULL, 3, 2, '2025-10-04 23:37:26', NULL, NULL),
(11, 'roger.rumpon', '$2y$10$Yfy0bFOrjzNVbIJ.6LYhTuhk6dfmn1vtM8PsP8KjSpRQJ.p46ABIq', 1, NULL, NULL, 3, 1, '2025-10-04 23:40:13', NULL, NULL),
(12, 'froilan.pacris.jr', '$2y$10$KoUApBZ4sLz3zIJxmclJuOOIwpOS3WVhUlnDPl9jOeNv.oExcHRza', 1, NULL, NULL, 3, 5, '2025-10-04 23:40:58', NULL, NULL),
(13, 'policarpio.mabborang.jr', '$2y$10$BP6mdkAVW3o0SS4LWvNHueM7giFYbhnj.oeR.j9yHEBha6HAHYB3W', 1, NULL, NULL, 3, 6, '2025-10-04 23:41:38', NULL, NULL),
(14, 'florante.victor.balatico', '$2y$10$dX3Au2QCQr5qkSEgDvUCZedj58WjvAbDiXgmz5m32ojuuGW7Kszee', 1, NULL, NULL, 3, 4, '2025-10-04 23:42:16', NULL, NULL),
(15, 'hitler.dangatan', '$2y$10$c.zFWsmytLjd4yM9Ql5Cau9kebV173Rd6/bWxqEy95Tf5wc0BeXeC', 1, NULL, NULL, 3, 7, '2025-10-04 23:42:42', NULL, NULL),
(16, 'rodel.francisco.alegado', '$2y$10$J.19RGdbsg3QZQf064YJeuGGqBRLOhmtpdyPp8u/D.iaLJJHUkvlC', 1, NULL, NULL, 3, 8, '2025-10-04 23:43:16', NULL, NULL),
(17, 'ma.haidee.mabborang', '$2y$10$7aU.P0HsCkZFtkAB3/oCbeOSsNzGlr8wmCki.JnYwIJ7eRHUEcjEy', 1, NULL, NULL, 3, 9, '2025-10-04 23:43:53', NULL, NULL),
(20, '2020-00015', '$2y$12$IlwEHUrUHzKvO6W4NQbW5.NLA/ZHPrDEDSXEblN4QSQ7e900Iq9Fu', 1, '2025-10-05 19:20:38', 8431, 4, 5, '2025-10-05 11:20:38', NULL, NULL),
(21, '2020-46072', '$2y$10$lweL244Ov4l.PpGtngP3HOZsSgbpxc6y9nXIq22aHoG/n4ZGLwf06', 1, '2025-10-05 22:55:32', 2, 4, 5, '2025-10-05 14:55:32', NULL, NULL),
(22, 'aa', '$2y$12$yDY9b9UMWa.FzteSwtj5Q.KhFUo.fzTlLao6LG7HTtyOTJsNFwc8G', 1, NULL, NULL, 3, 9, '2025-11-06 22:47:09', NULL, NULL),
(23, 'asd.asdads', '$2y$12$p6SzaPMnKLi/zrqSrOD2levdHwiFPooMZnXRVxi.4Rx1INdMk7ESy', 1, NULL, NULL, 3, 2, '2025-11-06 22:49:57', NULL, NULL),
(24, 'jude.michael', '$2y$10$8kru22qPb4R.M3ajFSHdBu7x4BxQf5HlIkHvLIbq5Fg7AUFH0bo2q', 1, NULL, NULL, 3, 1, '2025-11-19 09:34:17', NULL, NULL),
(25, 'STU20250001', '$2y$10$LlG1irak.B3acmE.i.fQw.AxHg2Tn6FxmDzD4Rdg9bXKdTPdB7x9K', 1, '2025-11-19 11:10:33', 1, 4, 1, '2025-11-19 11:10:33', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activated_semesters`
--
ALTER TABLE `activated_semesters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `activated_semesters_unique` (`semester_id`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_profile`
--
ALTER TABLE `admin_profile`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_profile_users_FK` (`user_id`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `applications_scholarships_FK` (`scholarship_id`),
  ADD KEY `applications_school_years_FK` (`school_year_id`);

--
-- Indexes for table `campuses`
--
ALTER TABLE `campuses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `campuses_unique` (`name`);

--
-- Indexes for table `civil_statuses`
--
ALTER TABLE `civil_statuses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `civil_statuses_unique` (`name`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `departments_campuses_FK` (`campus_id`);

--
-- Indexes for table `email_logs`
--
ALTER TABLE `email_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `flood_control`
--
ALTER TABLE `flood_control`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `indigenous_affiliations`
--
ALTER TABLE `indigenous_affiliations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `indigenous_affiliations_unique` (`name`);

--
-- Indexes for table `in_app_notifications`
--
ALTER TABLE `in_app_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `in_app_notifications_users_FK` (`user_id`);

--
-- Indexes for table `parents_monthly_incomes`
--
ALTER TABLE `parents_monthly_incomes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `parents_monthly_incomes_unique` (`range`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_student_id` (`student_id`);

--
-- Indexes for table `previous_scholarship_ids`
--
ALTER TABLE `previous_scholarship_ids`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `programs_departments_FK` (`department_id`);

--
-- Indexes for table `religions`
--
ALTER TABLE `religions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `religions_unique` (`name`);

--
-- Indexes for table `renewal_applications`
--
ALTER TABLE `renewal_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `applications_scholarships_FK` (`scholarship_id`) USING BTREE,
  ADD KEY `applications_school_years_FK` (`school_year_id`) USING BTREE;

--
-- Indexes for table `renewal_scholarships`
--
ALTER TABLE `renewal_scholarships`
  ADD PRIMARY KEY (`id`),
  ADD KEY `scholarships_campuses_FK` (`campus_id`) USING BTREE,
  ADD KEY `scholarships_semesters_FK` (`semester_id`) USING BTREE;

--
-- Indexes for table `renewal_scholarship_requirements`
--
ALTER TABLE `renewal_scholarship_requirements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `scholarship_requirements_requirement_types_FK` (`requirement_type_id`) USING BTREE,
  ADD KEY `scholarship_requirements_scholarships_FK` (`scholarship_id`) USING BTREE;

--
-- Indexes for table `renewed_application_ids`
--
ALTER TABLE `renewed_application_ids`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requirement_types`
--
ALTER TABLE `requirement_types`
  ADD UNIQUE KEY `requirement_types_unique` (`id`),
  ADD UNIQUE KEY `requirement_types_unique_1` (`name`),
  ADD UNIQUE KEY `requirement_types_unique_2` (`normalized_name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_unique` (`name`);

--
-- Indexes for table `scholarships`
--
ALTER TABLE `scholarships`
  ADD PRIMARY KEY (`id`),
  ADD KEY `scholarships_campuses_FK` (`campus_id`),
  ADD KEY `scholarships_semesters_FK` (`semester_id`);

--
-- Indexes for table `scholarship_requirements`
--
ALTER TABLE `scholarship_requirements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `scholarship_requirements_requirement_types_FK` (`requirement_type_id`),
  ADD KEY `scholarship_requirements_scholarships_FK` (`scholarship_id`);

--
-- Indexes for table `semesters`
--
ALTER TABLE `semesters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `session`
--
ALTER TABLE `session`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `session_unique` (`session_token`),
  ADD KEY `session_users_FK` (`user_id`);

--
-- Indexes for table `sibling_orders`
--
ALTER TABLE `sibling_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sibling_orders_unique` (`name`);

--
-- Indexes for table `students_masterlist`
--
ALTER TABLE `students_masterlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_masterlist_unique` (`id_number`),
  ADD KEY `students_masterlist_civil_statuses_FK` (`civil_status_id`),
  ADD KEY `students_masterlist_campuses_FK` (`campus_id`),
  ADD KEY `students_masterlist_departments_FK` (`department_id`),
  ADD KEY `students_masterlist_programs_FK` (`program_id`),
  ADD KEY `students_masterlist_sibling_orders_FK` (`sibling_order_id`),
  ADD KEY `students_masterlist_indigenous_affiliations_FK` (`indigenous_affiliation_id`),
  ADD KEY `students_masterlist_parents_monthly_incomes_FK` (`parents_monthly_income_id`),
  ADD KEY `students_masterlist_religions_FK` (`religion_id`);

--
-- Indexes for table `student_account_activations`
--
ALTER TABLE `student_account_activations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_account_activations_unique` (`student_id`);

--
-- Indexes for table `uploaded_requirements`
--
ALTER TABLE `uploaded_requirements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `uploaded_requirements_applications_FK` (`application_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_unique` (`username`),
  ADD KEY `users_roles_FK` (`role_id`),
  ADD KEY `users_students_masterlist_FK` (`student_id`),
  ADD KEY `users_campuses_FK` (`campus_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activated_semesters`
--
ALTER TABLE `activated_semesters`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `admin_profile`
--
ALTER TABLE `admin_profile`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `campuses`
--
ALTER TABLE `campuses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `civil_statuses`
--
ALTER TABLE `civil_statuses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `email_logs`
--
ALTER TABLE `email_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `flood_control`
--
ALTER TABLE `flood_control`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `indigenous_affiliations`
--
ALTER TABLE `indigenous_affiliations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `in_app_notifications`
--
ALTER TABLE `in_app_notifications`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `parents_monthly_incomes`
--
ALTER TABLE `parents_monthly_incomes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `previous_scholarship_ids`
--
ALTER TABLE `previous_scholarship_ids`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=275;

--
-- AUTO_INCREMENT for table `religions`
--
ALTER TABLE `religions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `renewal_applications`
--
ALTER TABLE `renewal_applications`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `renewal_scholarships`
--
ALTER TABLE `renewal_scholarships`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `renewal_scholarship_requirements`
--
ALTER TABLE `renewal_scholarship_requirements`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `renewed_application_ids`
--
ALTER TABLE `renewed_application_ids`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `requirement_types`
--
ALTER TABLE `requirement_types`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `scholarships`
--
ALTER TABLE `scholarships`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=469;

--
-- AUTO_INCREMENT for table `scholarship_requirements`
--
ALTER TABLE `scholarship_requirements`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1794;

--
-- AUTO_INCREMENT for table `semesters`
--
ALTER TABLE `semesters`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `session`
--
ALTER TABLE `session`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sibling_orders`
--
ALTER TABLE `sibling_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `students_masterlist`
--
ALTER TABLE `students_masterlist`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_account_activations`
--
ALTER TABLE `student_account_activations`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `uploaded_requirements`
--
ALTER TABLE `uploaded_requirements`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_profile`
--
ALTER TABLE `admin_profile`
  ADD CONSTRAINT `admin_profile_users_FK` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_scholarships_FK` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `applications_school_years_FK` FOREIGN KEY (`school_year_id`) REFERENCES `semesters` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `departments_campuses_FK` FOREIGN KEY (`campus_id`) REFERENCES `campuses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `in_app_notifications`
--
ALTER TABLE `in_app_notifications`
  ADD CONSTRAINT `in_app_notifications_users_FK` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `fk_student` FOREIGN KEY (`student_id`) REFERENCES `students_masterlist` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `programs`
--
ALTER TABLE `programs`
  ADD CONSTRAINT `programs_departments_FK` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `renewal_applications`
--
ALTER TABLE `renewal_applications`
  ADD CONSTRAINT `applications_scholarships_FK_copy` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `applications_school_years_FK_copy` FOREIGN KEY (`school_year_id`) REFERENCES `semesters` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `renewal_scholarships`
--
ALTER TABLE `renewal_scholarships`
  ADD CONSTRAINT `scholarships_campuses_FK_copy` FOREIGN KEY (`campus_id`) REFERENCES `campuses` (`id`),
  ADD CONSTRAINT `scholarships_semesters_FK_copy` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`);

--
-- Constraints for table `renewal_scholarship_requirements`
--
ALTER TABLE `renewal_scholarship_requirements`
  ADD CONSTRAINT `scholarship_requirements_requirement_types_FK_copy` FOREIGN KEY (`requirement_type_id`) REFERENCES `requirement_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `scholarship_requirements_scholarships_FK_copy` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `scholarships`
--
ALTER TABLE `scholarships`
  ADD CONSTRAINT `scholarships_campuses_FK` FOREIGN KEY (`campus_id`) REFERENCES `campuses` (`id`),
  ADD CONSTRAINT `scholarships_semesters_FK` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`);

--
-- Constraints for table `scholarship_requirements`
--
ALTER TABLE `scholarship_requirements`
  ADD CONSTRAINT `scholarship_requirements_requirement_types_FK` FOREIGN KEY (`requirement_type_id`) REFERENCES `requirement_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `scholarship_requirements_scholarships_FK` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `session`
--
ALTER TABLE `session`
  ADD CONSTRAINT `session_users_FK` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `students_masterlist`
--
ALTER TABLE `students_masterlist`
  ADD CONSTRAINT `students_masterlist_campuses_FK` FOREIGN KEY (`campus_id`) REFERENCES `campuses` (`id`),
  ADD CONSTRAINT `students_masterlist_civil_statuses_FK` FOREIGN KEY (`civil_status_id`) REFERENCES `civil_statuses` (`id`),
  ADD CONSTRAINT `students_masterlist_departments_FK` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`),
  ADD CONSTRAINT `students_masterlist_indigenous_affiliations_FK` FOREIGN KEY (`indigenous_affiliation_id`) REFERENCES `indigenous_affiliations` (`id`),
  ADD CONSTRAINT `students_masterlist_parents_monthly_incomes_FK` FOREIGN KEY (`parents_monthly_income_id`) REFERENCES `parents_monthly_incomes` (`id`),
  ADD CONSTRAINT `students_masterlist_religions_FK` FOREIGN KEY (`religion_id`) REFERENCES `religions` (`id`),
  ADD CONSTRAINT `students_masterlist_sibling_orders_FK` FOREIGN KEY (`sibling_order_id`) REFERENCES `sibling_orders` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
