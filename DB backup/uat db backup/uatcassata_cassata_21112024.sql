-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 21, 2024 at 06:16 PM
-- Server version: 8.0.40
-- PHP Version: 8.3.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uatcassata_cassata`
--

-- --------------------------------------------------------

--
-- Table structure for table `app_masters`
--

CREATE TABLE `app_masters` (
  `id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `app_masters`
--

INSERT INTO `app_masters` (`id`, `type`, `value`, `created_at`, `updated_at`) VALUES
(1, 'department', 'Human Resources', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(2, 'department', 'Research and Development', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(3, 'department', 'Sales', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(4, 'department', 'Information Technology', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(5, 'department', 'Finance', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(6, 'department', 'Business Administration', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(7, 'department', 'Financial Accounting', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(8, 'department', 'Operations Management', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(9, 'department', 'Customer Service', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(10, 'bia_category_values', 'Low', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(11, 'bia_category_values', 'Medium', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(12, 'bia_category_values', 'High', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(13, 'bia_category_values', 'Severe', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(14, 'bia_criticality_values', 'Non-Critical', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(15, 'bia_criticality_values', 'Business-Critical', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(16, 'bia_criticality_values', 'Mission-Critical', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(17, 'threat_status_values', 'Active', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(18, 'threat_status_values', 'End of Life (EoL)', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(19, 'threat_status_values', 'End of Support (EoS)', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(20, 'threat_status_values', 'Legacy', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(21, 'threat_status_values', 'Retired', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(22, 'risk_categorization', 'People', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(23, 'risk_categorization', 'Process', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(24, 'risk_categorization', 'Technology', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(25, 'risk_action_required', 'Accept', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(26, 'risk_action_required', 'Transfer', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(27, 'risk_action_required', 'Avoid', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(28, 'risk_action_required', 'Mitigate', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(29, 'risk_status', 'Open', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(30, 'risk_status', 'Archived', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(31, 'control_types', 'Corrective', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(32, 'control_types', 'Preventive', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(33, 'control_types', 'Detective', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(34, 'implementation_status', 'Implemented', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(35, 'implementation_status', 'Planed', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(36, 'document_classifications', 'Public', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(37, 'document_classifications', 'Internal', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(38, 'document_classifications', 'Confidential', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(39, 'document_classifications', 'Restricted', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(40, 'dsar_request_type', 'D1', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(41, 'dsar_request_type', 'D2', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(42, 'dsar_request_type', 'D3', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(43, 'dsar_request_type', 'D4', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(44, 'dsar_request_type', 'D5', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(45, 'dsar_status', 'Open', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(46, 'dsar_status', 'Close', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(47, 'dsar_status', 'Disputed', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(48, 'dsar_status', 'Rejected', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(49, 'dsar_response_sent', 'Sent', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(50, 'dsar_response_sent', 'Planned', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(51, 'dsar_response_sent', 'On Hold', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(52, 'dbp_status', 'Fail', '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(53, 'dbp_status', 'Pass', '2024-10-18 15:30:12', '2024-10-18 15:30:12');

-- --------------------------------------------------------

--
-- Table structure for table `bias`
--

CREATE TABLE `bias` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `year` year NOT NULL,
  `is_final` tinyint NOT NULL DEFAULT '0',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bia_ratings`
--

CREATE TABLE `bia_ratings` (
  `id` bigint UNSIGNED NOT NULL,
  `bia_id` bigint UNSIGNED DEFAULT NULL,
  `threat_asset_id` bigint UNSIGNED DEFAULT NULL,
  `confidentiality` tinyint NOT NULL,
  `integrity` tinyint NOT NULL,
  `availability` tinyint NOT NULL,
  `criticality` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `compliance` enum('Low','Medium','High','Severe') COLLATE utf8mb4_unicode_ci NOT NULL,
  `financial` enum('Low','Medium','High','Severe') COLLATE utf8mb4_unicode_ci NOT NULL,
  `operational` enum('Low','Medium','High','Severe') COLLATE utf8mb4_unicode_ci NOT NULL,
  `reputational` enum('Low','Medium','High','Severe') COLLATE utf8mb4_unicode_ci NOT NULL,
  `health_safety` enum('Low','Medium','High','Severe') COLLATE utf8mb4_unicode_ci NOT NULL,
  `sustainability` enum('Low','Medium','High','Severe') COLLATE utf8mb4_unicode_ci NOT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_final` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color_code` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `tenant_id`, `type`, `name`, `color_code`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, NULL, 'document', 'Policy', '#642e4c', 1, 1, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(2, NULL, 'document', 'Procedure', '#5fb56c', 1, 1, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(3, NULL, 'document', 'Process', '#8aa428', 1, 1, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(4, NULL, 'document', 'SOP', '#d73e4a', 1, 1, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(5, NULL, 'document', 'Guideline', '#bcbcfa', 1, 1, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(6, NULL, 'document', 'Agreements', '#b68293', 1, 1, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(7, NULL, 'document', 'Contracts', '#b47e0d', 1, 1, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(8, NULL, 'document', 'Audit Report', '#628d70', 1, 1, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(9, NULL, 'document', 'Notice', '#51cbc8', 1, 1, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(10, NULL, 'document', 'Statement of Applicability', '#0B615E', 1, 1, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(11, NULL, 'document', 'Minutes of Meeting', '#F5A9A9', 1, 1, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hod` bigint UNSIGNED DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `tenant_id`, `name`, `hod`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'Human Resources', NULL, 1, 2, NULL, '2024-09-22 03:07:58', '2024-09-22 03:07:58'),
(2, 1, 'Research and Development', NULL, 1, 2, NULL, '2024-09-22 03:07:58', '2024-09-22 03:07:58'),
(3, 1, 'Sales', NULL, 1, 2, NULL, '2024-09-22 03:07:58', '2024-09-22 03:07:58'),
(4, 1, 'Information Technology', NULL, 1, 2, NULL, '2024-09-22 03:07:58', '2024-09-22 03:07:58'),
(5, 1, 'Finance', NULL, 1, 2, NULL, '2024-09-22 03:07:58', '2024-09-22 03:07:58'),
(6, 1, 'Business Administration', NULL, 1, 2, NULL, '2024-09-22 03:07:58', '2024-09-22 03:07:58'),
(7, 1, 'Financial Accounting', NULL, 1, 2, NULL, '2024-09-22 03:07:58', '2024-09-22 03:07:58'),
(8, 1, 'Operations Management', NULL, 1, 2, NULL, '2024-09-22 03:07:58', '2024-09-22 03:07:58'),
(9, 1, 'Customer Service', NULL, 1, 2, NULL, '2024-09-22 03:07:58', '2024-09-22 03:07:58'),
(10, 2, 'Human Resources', NULL, 1, 1, NULL, '2024-09-22 03:07:59', '2024-09-22 03:07:59'),
(11, 2, 'Research and Development', NULL, 1, 1, NULL, '2024-09-22 03:07:59', '2024-09-22 03:07:59'),
(12, 2, 'Sales', NULL, 1, 1, NULL, '2024-09-22 03:07:59', '2024-09-22 03:07:59'),
(13, 2, 'Information Technology', NULL, 1, 1, NULL, '2024-09-22 03:07:59', '2024-09-22 03:07:59'),
(14, 2, 'Finance', NULL, 1, 1, NULL, '2024-09-22 03:07:59', '2024-09-22 03:07:59'),
(15, 2, 'Business Administration', NULL, 1, 1, NULL, '2024-09-22 03:07:59', '2024-09-22 03:07:59'),
(16, 2, 'Financial Accounting', NULL, 1, 1, NULL, '2024-09-22 03:07:59', '2024-09-22 03:07:59'),
(17, 2, 'Operations Management', NULL, 1, 1, NULL, '2024-09-22 03:07:59', '2024-09-22 03:07:59'),
(18, 2, 'Customer Service', NULL, 1, 1, NULL, '2024-09-22 03:07:59', '2024-09-22 03:07:59'),
(19, 3, 'Human Resources', NULL, 1, 1, NULL, '2024-09-22 03:07:59', '2024-09-22 03:07:59'),
(20, 3, 'Research and Development', NULL, 1, 1, NULL, '2024-09-22 03:07:59', '2024-09-22 03:07:59'),
(21, 3, 'Sales', NULL, 1, 1, NULL, '2024-09-22 03:07:59', '2024-09-22 03:07:59'),
(22, 3, 'Information Technology', NULL, 1, 1, NULL, '2024-09-22 03:07:59', '2024-09-22 03:07:59'),
(23, 3, 'Finance', NULL, 1, 1, NULL, '2024-09-22 03:07:59', '2024-09-22 03:07:59'),
(24, 3, 'Business Administration', NULL, 1, 1, NULL, '2024-09-22 03:07:59', '2024-09-22 03:07:59'),
(25, 3, 'Financial Accounting', NULL, 1, 1, NULL, '2024-09-22 03:07:59', '2024-09-22 03:07:59'),
(26, 3, 'Operations Management', NULL, 1, 1, NULL, '2024-09-22 03:08:00', '2024-09-22 03:08:00'),
(27, 3, 'Customer Service', NULL, 1, 1, NULL, '2024-09-22 03:08:00', '2024-09-22 03:08:00'),
(28, 4, 'Human Resources', NULL, 1, 1, NULL, '2024-09-22 03:08:00', '2024-09-22 03:08:00'),
(29, 4, 'Research and Development', NULL, 1, 1, NULL, '2024-09-22 03:08:00', '2024-09-22 03:08:00'),
(30, 4, 'Sales', NULL, 1, 1, NULL, '2024-09-22 03:08:00', '2024-09-22 03:08:00'),
(31, 4, 'Information Technology', NULL, 1, 1, NULL, '2024-09-22 03:08:00', '2024-09-22 03:08:00'),
(32, 4, 'Finance', NULL, 1, 1, NULL, '2024-09-22 03:08:00', '2024-09-22 03:08:00'),
(33, 4, 'Business Administration', NULL, 1, 1, NULL, '2024-09-22 03:08:00', '2024-09-22 03:08:00'),
(34, 4, 'Financial Accounting', NULL, 1, 1, NULL, '2024-09-22 03:08:00', '2024-09-22 03:08:00'),
(35, 4, 'Operations Management', NULL, 1, 1, NULL, '2024-09-22 03:08:00', '2024-09-22 03:08:00'),
(36, 4, 'Customer Service', NULL, 1, 1, NULL, '2024-09-22 03:08:00', '2024-09-22 03:08:00'),
(46, 6, 'Information Technology', NULL, 1, 1, NULL, '2024-09-24 06:03:53', '2024-09-24 06:03:53'),
(47, 7, 'Human Resources', NULL, 1, 1, NULL, '2024-09-25 04:35:39', '2024-09-25 04:35:39'),
(48, 7, 'Research and Development', NULL, 1, 1, NULL, '2024-09-25 04:35:39', '2024-09-25 04:35:39'),
(49, 7, 'Sales', NULL, 1, 1, NULL, '2024-09-25 04:35:39', '2024-09-25 04:35:39'),
(50, 7, 'Information Technology', NULL, 1, 1, NULL, '2024-09-25 04:35:39', '2024-09-25 04:35:39'),
(51, 7, 'Finance', NULL, 1, 1, NULL, '2024-09-25 04:35:39', '2024-09-25 04:35:39'),
(52, 7, 'Business Administration', NULL, 1, 1, NULL, '2024-09-25 04:35:39', '2024-09-25 04:35:39'),
(53, 7, 'Financial Accounting', NULL, 1, 1, NULL, '2024-09-25 04:35:39', '2024-09-25 04:35:39'),
(54, 7, 'Operations Management', NULL, 1, 1, NULL, '2024-09-25 04:35:39', '2024-09-25 04:35:39'),
(55, 7, 'Customer Service', NULL, 1, 1, NULL, '2024-09-25 04:35:39', '2024-09-25 04:35:39'),
(56, 8, 'Human Resources', 19, 1, 1, 19, '2024-09-25 04:42:51', '2024-09-28 06:45:27'),
(57, 8, 'Research and Development', NULL, 1, 1, NULL, '2024-09-25 04:42:51', '2024-09-25 04:42:51'),
(58, 8, 'Sales', NULL, 1, 1, NULL, '2024-09-25 04:42:51', '2024-09-25 04:42:51'),
(59, 8, 'Information Technology', 19, 1, 1, 19, '2024-09-25 04:42:51', '2024-09-28 06:44:45'),
(61, 8, 'Business Administration', NULL, 1, 1, NULL, '2024-09-25 04:42:51', '2024-09-25 04:42:51'),
(62, 8, 'Financial Accounting', NULL, 1, 1, NULL, '2024-09-25 04:42:51', '2024-09-25 04:42:51'),
(63, 8, 'Operations Management', NULL, 1, 1, NULL, '2024-09-25 04:42:51', '2024-09-25 04:42:51'),
(64, 8, 'Customer Service', NULL, 1, 1, NULL, '2024-09-25 04:42:51', '2024-09-25 04:42:51'),
(74, 8, 'review', 19, 1, 19, NULL, '2024-09-28 06:50:25', '2024-09-28 06:50:25'),
(75, 8, 'Microsoft team', 39, 1, 29, NULL, '2024-10-07 00:02:17', '2024-10-07 00:02:17'),
(85, 10, 'Human Resources', NULL, 1, 1, NULL, '2024-10-14 06:16:50', '2024-10-14 06:16:50'),
(86, 10, 'Research and Development', NULL, 1, 1, NULL, '2024-10-14 06:16:50', '2024-10-14 06:16:50'),
(87, 10, 'Sales', NULL, 1, 1, NULL, '2024-10-14 06:16:50', '2024-10-14 06:16:50'),
(88, 10, 'Information Technology', 44, 1, 1, NULL, '2024-10-14 06:16:50', '2024-10-14 06:20:16'),
(89, 10, 'Finance', NULL, 1, 1, NULL, '2024-10-14 06:16:50', '2024-10-14 06:16:50'),
(90, 10, 'Business Administration', NULL, 1, 1, NULL, '2024-10-14 06:16:50', '2024-10-14 06:16:50'),
(91, 10, 'Financial Accounting', NULL, 1, 1, NULL, '2024-10-14 06:16:50', '2024-10-14 06:16:50'),
(92, 10, 'Operations Management', NULL, 1, 1, NULL, '2024-10-14 06:16:50', '2024-10-14 06:16:50'),
(93, 10, 'Customer Service', NULL, 1, 1, NULL, '2024-10-14 06:16:50', '2024-10-14 06:16:50');

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `document_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `document_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `version` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` bigint UNSIGNED DEFAULT NULL,
  `short_description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `document_description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `previous_version` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL,
  `classification` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_cloudinary_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `uploader` bigint UNSIGNED DEFAULT NULL,
  `upload_date` date NOT NULL,
  `hod` bigint UNSIGNED DEFAULT NULL,
  `owner` bigint UNSIGNED DEFAULT NULL,
  `owner_department_id` bigint UNSIGNED DEFAULT NULL,
  `reviewer` bigint UNSIGNED DEFAULT NULL,
  `approver` bigint UNSIGNED DEFAULT NULL,
  `rejected_by` bigint UNSIGNED DEFAULT NULL,
  `rejected_from` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_stage` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `current_status` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `effective_on` date DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `tenant_id`, `document_name`, `document_id`, `version`, `category_id`, `short_description`, `document_description`, `previous_version`, `classification`, `file`, `file_cloudinary_id`, `uploader`, `upload_date`, `hod`, `owner`, `owner_department_id`, `reviewer`, `approver`, `rejected_by`, `rejected_from`, `current_stage`, `current_status`, `effective_on`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(2, 8, 'test', '8998', '8997', 1, 'test', '<p>test</p>', 'No', 'Public', '', '', 29, '2024-09-28', 19, 29, 56, 19, 29, NULL, NULL, 'published', 'Published', '2024-09-28', 29, 29, '2024-09-28 06:55:59', '2024-09-28 07:14:22');

-- --------------------------------------------------------

--
-- Table structure for table `document_departments`
--

CREATE TABLE `document_departments` (
  `id` bigint UNSIGNED NOT NULL,
  `document_id` bigint UNSIGNED DEFAULT NULL,
  `department_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `document_departments`
--

INSERT INTO `document_departments` (`id`, `document_id`, `department_id`, `created_at`, `updated_at`) VALUES
(9, 2, 56, '2024-09-28 06:55:59', '2024-09-28 06:55:59');

-- --------------------------------------------------------

--
-- Table structure for table `document_groups`
--

CREATE TABLE `document_groups` (
  `id` bigint UNSIGNED NOT NULL,
  `document_id` bigint UNSIGNED DEFAULT NULL,
  `group_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `document_groups`
--

INSERT INTO `document_groups` (`id`, `document_id`, `group_id`, `created_at`, `updated_at`) VALUES
(2, 2, 2, '2024-09-28 12:25:59', '2024-09-28 12:25:59');

-- --------------------------------------------------------

--
-- Table structure for table `document_histories`
--

CREATE TABLE `document_histories` (
  `id` bigint UNSIGNED NOT NULL,
  `document_id` bigint UNSIGNED DEFAULT NULL,
  `user_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_cloudinary_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `comments` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `document_histories`
--

INSERT INTO `document_histories` (`id`, `document_id`, `user_type`, `user_id`, `status`, `file`, `file_cloudinary_id`, `comments`, `created_by`, `created_at`, `updated_at`) VALUES
(5, 2, 'uploader', 29, 'accepted', '', '', '', 29, '2024-09-28 06:55:59', '2024-09-28 06:55:59'),
(6, 2, 'owner', 29, 'accepted', '', '', '', 29, '2024-09-28 06:55:59', '2024-09-28 06:55:59'),
(7, 2, 'reviewer', 19, 'accepted', '', '', 'your documents has been approved', 19, '2024-09-28 06:58:54', '2024-09-28 06:58:54'),
(14, 2, 'approver', 29, 'approved', '', '', 'Good', 29, '2024-09-28 07:14:22', '2024-09-28 07:14:22');

-- --------------------------------------------------------

--
-- Table structure for table `document_users`
--

CREATE TABLE `document_users` (
  `id` bigint UNSIGNED NOT NULL,
  `document_id` bigint UNSIGNED DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `document_users`
--

INSERT INTO `document_users` (`id`, `document_id`, `user_id`, `created_at`, `updated_at`) VALUES
(5, 2, 19, '2024-09-28 06:55:59', '2024-09-28 06:55:59'),
(6, 2, 29, '2024-09-28 06:55:59', '2024-09-28 06:55:59');

-- --------------------------------------------------------

--
-- Table structure for table `document_versions`
--

CREATE TABLE `document_versions` (
  `id` bigint UNSIGNED NOT NULL,
  `document_id` bigint UNSIGNED DEFAULT NULL,
  `version` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nature_of_change` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prepared_by` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prepared_designation` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prepared_date` date NOT NULL,
  `reviewed_by` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reviewed_designation` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reviewed_date` date NOT NULL,
  `approved_by` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `approved_designation` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `approved_date` date NOT NULL,
  `released_on` date NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dpia_questions`
--

CREATE TABLE `dpia_questions` (
  `id` bigint UNSIGNED NOT NULL,
  `step` tinyint DEFAULT NULL,
  `question` text COLLATE utf8mb4_unicode_ci,
  `explanation` longtext COLLATE utf8mb4_unicode_ci,
  `ref` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requirement` longtext COLLATE utf8mb4_unicode_ci,
  `dropdown_show` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dpia_questions`
--

INSERT INTO `dpia_questions` (`id`, `step`, `question`, `explanation`, `ref`, `requirement`, `dropdown_show`, `created_at`, `updated_at`) VALUES
(1, 1, 'Will the project/process or its output involve the processing of personal information?', 'Personal information is information about people who can be identified from that information or in combination with other information. If YES please give details i.e. whose and what categories of personal data (PHI OR PII). Processing includes storing data as well as collecting, accessing, updating, sharing, destroying etc.', NULL, NULL, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(2, 1, 'Will the project involve processing confidential information that is not personal data?', 'Examples include, but are not confined to:\n                    <ul>\n                        <li>Unpublished research data that has been received or created under conditions of confidentiality or would if lost or disclosed significantly impact on the success of a research project</li>\n                        <li>Information received in confidence e.g., legal advice from solicitors, trade secrets and other proprietary information received from contractors, suppliers, and partners e.g., under a non-disclosure agreement</li>\n                        <li>Information that would substantially prejudice the organization or another party’s intellectual property rights, commercial interests, or competitive edge if it were disclosed</li>\n                    </ul>', NULL, NULL, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(3, 1, 'Will the project involve the use of an external contractor or supplier (i.e., not a member of the organization Group) to process personal data or other confidential information? This includes hosting or maintaining IT systems and applications.', 'If YES and you have already identified a potential supplier or suppliers please give details and confirmation that the following safeguard is in place: The organisation processing the data has agreed to sign the organization data processor or data controller/data controller data sharing agreement or one that has been endorsed by the DPO/Compliance Manager as having equivalent assurance for the rights of data subjects.', NULL, NULL, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(4, 1, 'Will the project involve transfers of personal data outside of the UAE, to organisations that are not members of the organization Group?', 'If YES please indicate which country and seek advice from the DPO/Compliance Manager.', NULL, NULL, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(5, 1, 'Will the project involve processing special categories of personal data?', 'Special categories of data means personal data about one of the following: racial or ethnic origin; political opinions; religious or philosophical beliefs; trade union membership; physical or mental health; sex life or sexual orientation; proven or alleged offences.', NULL, NULL, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(6, 1, 'Will the project involve processing other high risk personal data?', 'High risk personal data includes the following:\n                    <ul>\n                        <li>Information that could be used to commit identity fraud such as payment card, personal bank account and other financial information and national identifiers, such as national insurance numbers and copies of passports and visas</li>\n                        <li>Personal information relating to vulnerable adults and children</li>\n                        <li>Detailed profiles of individuals; including information about work performance, salaries or personal life that would cause significant damage or distress to that person if disclosed</li>\n                        <li>Spreadsheets with PHI obtained by health partners, information about individual cases of patient medical history</li>\n                        <li>Sensitive employee-related negotiations which could adversely affect staff’s privacy</li>\n                        <li>Security information that would compromise the safety of individuals if disclosed</li>\n                        <li>Any other personal information that would cause damage or distress to individuals if disclosed without their consent</li>\n                    </ul>', NULL, NULL, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(7, 1, 'Will the project involve the collection of any new categories of personal information about individuals that we don’t already collect about them?', 'If YES please give details such as any new type of data that is needed for the project or must be collected to meet the business case or working of the application as required by the organization or DOH. If not sure please give details of your query to DPO.', NULL, NULL, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(8, 1, 'Will the project compel individuals to provide personal information about themselves (e.g., to receive a service or if participation is not voluntary)?', 'If YES please give details. If not sure please give details of your query here.', NULL, NULL, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(9, 1, 'Will information about individuals be disclosed to organisations or people who have not previously had routine access to the information?', 'If YES please give details. If not sure please give details of your query here.', NULL, NULL, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(10, 1, 'Are you using information about individuals for a purpose it is not currently used for, or in a way not currently used?', 'If YES please give details. If not sure please give details of your query here.', NULL, NULL, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(11, 1, 'Does the project involve you using technology which might be perceived as being privacy intrusive (e.g., the use of biometrics or facial recognition)?', 'If YES please give details. If not sure please give details of your query here.', NULL, NULL, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(12, 1, 'Will the project result in organization making decisions or taking action against individuals in ways which can have a significant impact on them (e.g., a decision on an employee that could affect the outcome of their job or analytics on patient data that could adversely impact their medical decisions)?', 'If YES please give details. If not sure please give details of your query here.', NULL, NULL, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(13, 2, NULL, NULL, '', 'Step 1: Describe the information flows', 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(14, 2, NULL, NULL, 'REQ 01', 'A flow diagram must be included to explain the data flows. Is such diagram available?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(15, 2, NULL, NULL, 'REQ 02', 'Why will the information be collected/used?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(16, 2, NULL, NULL, 'REQ 03', 'What information will be processed?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(17, 2, NULL, NULL, 'REQ 04', 'What number of individuals will have their data processed (approximately)?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(18, 2, NULL, NULL, 'REQ 05', 'How will the information be obtained (e.g. provided by individual, collected on behalf of the ADHDS Group)?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(19, 2, NULL, NULL, 'REQ 06', 'If the data is to be processed by a contractor, partner or other third party on behalf of the ADHDS please provide copies of the following:', 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(20, 2, NULL, NULL, 'REQ 06/A', 'Signed data processor/data sharing agreement or NDA or one conforming to equivalent DOH standards;', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(21, 2, NULL, NULL, 'REQ 06/B', 'Details of relevant security certifications held by the contractor (e.g. PCI-DSS, ISO 27001 or ISO 27701 as/if applicable);', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(22, 2, NULL, NULL, 'REQ 06/C', 'Contractor’s information security and privacy policies', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(23, 2, NULL, NULL, 'REQ 07', 'Describe how the information will be collected (e.g. electronically, on paper or both)?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(24, 2, NULL, NULL, 'REQ 08', 'Describe the security controls to be applied to the process of collection (e.g. secure document upload, secure portal).', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(25, 2, NULL, NULL, 'REQ 09', 'How will information be secured in transit?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(26, 2, NULL, NULL, 'REQ 10', 'How will the information be stored (e.g. IT system used, database, filing cabinet)?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(27, 2, NULL, NULL, 'REQ 11', 'How will the information be destroyed (e.g. secure erasure, cross cut shredder, confidential waste disposal)?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(28, 2, NULL, NULL, 'REQ 12', 'Who will need to have access to the information (e.g. list individuals and staff groups)? In the answer include a description of the security controls to be applied to control access on a business need to see basis.', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(29, 2, NULL, NULL, 'REQ 13', 'With whom will the data be shared (e.g. individuals, third parties)? In the answer include a description of the security controls to be applied to control access on a business need to see basis.', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(30, 2, NULL, NULL, 'REQ 14', 'Step 2: Describe Stakeholders and Consultations', 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(31, 2, NULL, NULL, 'REQ 14', 'List the details of the stakeholders involved during this DPIA process and their roles. Example, process owner, concerned IT contact, developers details if applicable, data owners and custodians.', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(32, 2, NULL, NULL, 'REQ 15', 'Principle 1: Personal data shall be processed lawfully, fairly and in a way that is transparent to the data subject (“maintaining the lawfulness, fairness and transparency” (HAVE WE VALIDATED)', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(33, 2, NULL, NULL, 'REQ 15/A', 'Will you tell individuals about the purpose of the project, the use of their personal data and who to contact if they want to find out more?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(34, 2, NULL, NULL, 'REQ 15/B', 'Does our existing privacy notice cover the scope of this data processing?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(35, 2, NULL, NULL, 'REQ 15/C', 'Are we relying on consent which has previously been given?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(36, 2, NULL, NULL, 'REQ 16', 'Principle 2: Personal data shall be collected for specified, explicit and legitimate purposes and not further processed in a manner that is incompatible with those purposes; (purpose limitation)', 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(37, 2, NULL, NULL, 'REQ 16/A', 'Have we identified all the purposes for the data processing?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(38, 2, NULL, NULL, 'REQ 16/B', 'Have we identified potential new purposes as the scope of the project expands?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(39, 2, NULL, NULL, 'REQ 16/C', 'Do the privacy notices need to be reviewed periodically during the course of the project to reflect these changes?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(40, 2, NULL, NULL, 'REQ 17', 'Principle 3: Personal data shall be adequate, relevant and limited to what is necessary in relation to the purposes for which they are processed (data minimisation)', 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(41, 2, NULL, NULL, 'REQ 17/A', 'Is the quality of the information good enough for the intended purposes?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(42, 2, NULL, NULL, 'REQ 17/B', 'Is all of the information necessary for the purpose?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(43, 2, NULL, NULL, 'REQ 17/C', 'How will you prevent function creep (i.e. the gradual widening of the use of a technology or system beyond the purpose for which it was originally intended)?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(44, 2, NULL, NULL, 'REQ 18', 'Principle 4: Personal data shall be accurate and, where necessary, kept up to date; every reasonable step must be taken to ensure that personal data that are inaccurate, having regard to the purposes for which they are processed, are erased or rectified without delay (accuracy)', 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(45, 2, NULL, NULL, 'REQ 18/A', 'Can we trace all the steps and its evidence on changes done on the original data from the day of collection to deletion? (process allows you to amend data when necessary and retain any audit trail of changes)', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(46, 2, NULL, NULL, 'REQ 18/B', 'Will you make it easy for individuals to update their data securely?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(47, 2, NULL, NULL, 'REQ 19', 'Principle 5: Personal data shall be kept in a form which permits identification of data subjects for no longer than is necessary for the purposes for which the personal data are processed; (storage limitation)', 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(48, 2, NULL, NULL, 'REQ 19/A', 'Are the data retention requirements defined for the project/activity?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(49, 2, NULL, NULL, 'REQ 19/B', 'Can PII/PHI be anonymised or masked or encrypted if required during storage?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(50, 2, NULL, NULL, 'REQ 20', 'Principle 6: Personal data shall be processed in a manner that ensures appropriate security of the personal data, including protection against unauthorised or unlawful processing and against accidental loss, destruction or damage, using appropriate technical or organisational measures (integrity and confidentiality)', 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(51, 2, NULL, NULL, 'REQ 20/A', 'Does the project/activity have implemented access controls to limit unauthorised access?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(52, 2, NULL, NULL, 'REQ 20/B', 'Is there a way to detect any data breach or related security incidents?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(53, 2, NULL, NULL, 'REQ 20/C', 'Have we considered backup process for data and is the storage location defined?', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12');

-- --------------------------------------------------------

--
-- Table structure for table `dpia_risks`
--

CREATE TABLE `dpia_risks` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `year` year NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dpia_risk_details`
--

CREATE TABLE `dpia_risk_details` (
  `id` bigint UNSIGNED NOT NULL,
  `dpia_risk_id` bigint UNSIGNED DEFAULT NULL,
  `dpia_question_id` bigint UNSIGNED DEFAULT NULL,
  `answer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dsars`
--

CREATE TABLE `dsars` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `reference_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_received` date DEFAULT NULL,
  `department_id` bigint UNSIGNED DEFAULT NULL,
  `assigned_to` bigint UNSIGNED DEFAULT NULL,
  `data_subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `request_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `response_sent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `additional_notes` text COLLATE utf8mb4_unicode_ci,
  `grc_dpo_notes` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_templates`
--

CREATE TABLE `email_templates` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `variables` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_templates`
--

INSERT INTO `email_templates` (`id`, `tenant_id`, `name`, `subject`, `body`, `variables`, `created_by`, `updated_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Send Welcome Tenant Email', 'Welcome to [app_name] - Verify Your Email and Create Your Password', '<p>Hi [tenant_manager],</p>\n		\n		<p>Thank you for signing up for [app_name]! We\'re excited to welcome you on board. Your username is :</p>\n		<p><b>Username : [tenant_manager_username]</b></p>\n		<p>To get started, PLEASE verify your email address and create a password.</p>\n		[verification_link]\n\n		\n		<p>Once you\'ve verified your email, you can create a secure password for your [app_name] account. Your password will be used to log in and access all subscribed features of the application.</p>\n		<p> We appreciate your prompt verification and password creation to ensure security of your account.<p>\n		<p>Here are some tips for creating a strong password:</p>\n\n		<p>Length: Your password must be at least 9 characters long.\n		Complexity: It should include a mix of:\n			Uppercase letters (A-Z)\n			Lowercase letters (a-z)\n			Numbers (0-9)\n			Special characters (e.g., !, @, #, $, %)<p>\n		\n		<p>Confirm Your Password:\n			Re-enter your password to confirm it.<p>\n		\n		<p>Avoid using easily guessable information such as your name, birthday, or common words.\n		Consider using a passphrase<p>\n\n		<p>Let\'s Get Started!</p>\n\n		<p>Sincerely,</p>\n\n		<p>The [app_name] Team </p>', '[app_name],[tenant_manager],[master_tenant_username],[verification_link],[master_user_email]', NULL, NULL, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(2, NULL, 'Send Welcome User Email', 'Welcome to [app_name] - Verify Your Email and Create Your Password', '<p>Hello [tenant_user_name],</p>\n\n			<p>Your [tenant_name] Manager, [tenant_manager] , provisioned your access to [app_name].</p>\n			<p>Your username is :[username]</p>\n			<p>To get started, PLEASE verify your email address and create a password.</p>\n\n			[verification_link]\n\n		<p>Once you\'ve verified your email, you can create a secure password for your [app_name] account. Your password will be used to log in and access all subscribed features of the application.</p>\n		<p> We appreciate your prompt verification and password creation to ensure security of your account.<p>\n		<p>Here are some tips for creating a strong password:</p>\n\n		<p>Length: Your password must be at least 9 characters long.\n		Complexity: It should include a mix of:\n			Uppercase letters (A-Z)\n			Lowercase letters (a-z)\n			Numbers (0-9)\n			Special characters (e.g., !, @, #, $, %)<p>\n		\n		<p>Confirm Your Password:\n			Re-enter your password to confirm it.<p>\n		\n		<p>Avoid using easily guessable information such as your name, birthday, or common words.\n		Consider using a passphrase<p>\n\n			<p>Let\'s Get Started!</p>\n\n			<p>Sincerely,</p>\n\n			<p>The [app_name] Team </p>', '[name],[tenant_user_name],[tenant_master_name],[verification_link],[username]', NULL, NULL, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(3, NULL, 'Verification Code Email', 'Verification Code', '<p>Hi [username],</p>\n        <p>Your Verification Code: [code]</p>\n\n		<p>Sincerely,</p>\n\n		<p>The [app_name] Team </p>', '[app_name],[code],[username]', NULL, NULL, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(4, NULL, 'Document Owner Assigned', 'You are now a \'Document Owner\' [document_id] ([version])', '<p>Hi [owner],</p>\n		<p>[from_user] has uploaded a document ([document_name]) and select you as a owner</p>\n		<p>[review_link]</p>\n\n		<p>I hope this email finds you well.<p>\n		<p>I am writing to inform you that the attached document, [document_name] has been now uploaded and you\'re assigned as the owner of this document. Please review / update for accuracy & completeness and take it forward for next course of action.<p>\n\n\n		<p>Sincerely,</p>\n\n		<p>The [app_name] Team </p>', '[app_name],[document_id],[version][from_user],[owner],[review_link],[document_name]', NULL, NULL, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(5, NULL, 'Document Reviewer Assigned', 'Review Document [document_id] ([version])', '<p>Hi [user_reviewer],</p>\n\n		<p>I hope this email finds you well.<p>\n		<p>[from_user] has selected you as reviewer for the document ([document_name]). Please review and provide your inputs to improve the document or pursue approval, as needed. Please click on below link for more details </p>\n		<p>[review_link]</p>\n\n		<p>Sincerely,</p>\n\n		<p>The [app_name] Team </p>', '[app_name],[document_id],[version][from_user],[user_reviewer],[review_link],[document_name]', NULL, NULL, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(6, NULL, 'Document Sent for Approval', 'Approve / Reject Document [document_id] ([version])', '<p>Hi [user_approver],</p>\n		<p>I hope this email finds you well.\n <p>[from_user_reviewer] has selected you as approver for the document ([document_name]). Please review and provide your inputs to improve the document or approve, as you see fit.  Please click on below link for more details </p>\n		<p>[review_link]</p>\n\n		<p>Sincerely,</p>\n\n		<p>The [app_name] Team </p>\n\n', '[app_name],[document_id],[version][from_user],[user_approver],[review_link],[document_name]', NULL, NULL, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(7, NULL, 'Document Approved', 'Document Appoved successfully [document_id] ([version])', '<p>Hi [user_owner],</p>\n		<p>I hope this email finds you well.<p> \n		<p>CONGRATULATIONS. Document ([document_name]) has been successfully approved and it will be published on [effective_date]. </p>\n		\n		<p>Please discuss with appropriate stakeholders if there is a need to change the \'effective date\', the date on which this document will be published automatically to wider audience.<p>\n		<p>Sincerely,</p>\n\n		<p>The [app_name] Team </p>', '[app_name],[document_id],[version],[user_owner],[document_name],[effective_date]', NULL, NULL, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(8, NULL, 'Document Published', 'Document Published successfully [document_id] ([version])', '<p>Hi [user_owner],</p>\n		<p>I hope this email finds you well.<p> \n		<p>CONGRATULATIONS. Document ([document_name]) has been successfully published. </p>\n		<p>Sincerely,</p>\n\n		<p>The [app_name] Team </p>', '[app_name],[document_id],[version],[owner],[document_name]', NULL, NULL, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(9, NULL, 'Document Rejected', 'Document Rejected [document_id] ([version])', '<p>Hi [user],</p>\n		<p>Document ([document_name]) has been rejected by [rejected_user] </p>\n		<p>Comments from [rejected_user]: [comments]</p>\n		<p>[review_link]</p>\n		<p>Sincerely,</p>\n\n		<p>The [app_name] Team </p>', '[app_name],[document_id],[version],[user],[document_name],[rejected_user],[comments],[review_link]', NULL, NULL, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(10, NULL, 'Reset Password Link', 'Reset Password Link Requested', '<p>Hi [username],</p>\n        <p>Please click on below link to reset your new password.</p>\n        <p>[reset_password_link]</p>\n		<p>Sincerely,</p>\n\n		<p>The [app_name] Team </p>', '[app_name],[reset_password_link],[username]', NULL, NULL, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(11, NULL, 'Approval Request for MRR', 'Approval Request received for MRR', '<p>Hi [username],</p>\n        <p>Please click on below link to approve the MRR</p>\n        <p>[approval_link]</p>\n		<p>Sincerely,</p>\n\n		<p>The [app_name] Team </p>', '[app_name],[approval_link],[username]', NULL, NULL, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(12, NULL, 'Asset Owner Email', 'Assignment as Asset Owner for [asset_class]', '<p>Hi [username],</p>\n        <p>I hope this message finds you well. As part of our ongoing risk management efforts, we are in the process of formally assigning asset owners to ensure that each asset is managed with the appropriate level of oversight and accountability.</p>\n        <p>I am writing to inform you that you have been identified as the most suitable candidate to take on the role of Asset Owner for [asset_class]. Your responsibility will include overseeing the asset\'s lifecycle, ensuring it aligns with our risk management policies, and maintaining its integrity and security.</p>\n        <p>Please click on below link to update the Business Impact Assessment</p>\n        <p>[link]</p>\n        <p>Thank you for your cooperation and commitment to maintaining the security and integrity of our assets.</p>\n		<p>Sincerely,</p>\n		<p>The [app_name] Team </p>', '[app_name],[link],[username]', NULL, NULL, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(13, NULL, 'PBD Assign Email', 'Assignment of Privacy by Design (PBD) Task #[pbd_assessment_id]', '<p>Hi [username],</p>\n        <p>[from_username] has assigned you the Privacy by Design (PBD), which is critical to ensuring that our project aligns with privacy and data protection standards from the outset. Please review the task and start implementing the necessary measures to integrate privacy into the design and architecture of the system.</p>\n        <p>[link]</p>\n        <p>Feel free to reach out if you need any further details or clarification regarding this assignment.</p>\n        <p>Thank you for taking this on!</p>\n		<p>Sincerely,</p>\n		<p>The [app_name] Team </p>', '[app_name],[link],[username],[from_username],][pbd_assessment_id],[link]', NULL, NULL, NULL, '2024-10-18 15:30:12', '2024-10-18 15:30:12');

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
-- Table structure for table `groups`
--

CREATE TABLE `groups` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `is_default` tinyint NOT NULL DEFAULT '0',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `groups`
--

INSERT INTO `groups` (`id`, `tenant_id`, `name`, `status`, `is_default`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(2, 8, 'testing', 1, 1, 19, NULL, '2024-09-28 06:49:49', '2024-09-28 06:49:49'),
(4, 8, 'GRC ALL', 1, 0, 29, NULL, '2024-10-07 00:08:07', '2024-10-07 00:08:07');

-- --------------------------------------------------------

--
-- Table structure for table `internal_audit_controls`
--

CREATE TABLE `internal_audit_controls` (
  `id` bigint UNSIGNED NOT NULL,
  `internal_audit_report_id` bigint UNSIGNED DEFAULT NULL,
  `control_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `control_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `control_description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditor_observations` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `internal_audit_departments`
--

CREATE TABLE `internal_audit_departments` (
  `id` bigint UNSIGNED NOT NULL,
  `internal_audit_report_id` bigint UNSIGNED DEFAULT NULL,
  `department_id` bigint UNSIGNED DEFAULT NULL,
  `project` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `audit_date` date NOT NULL,
  `from_audit_time` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `to_audit_time` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditor_remarks` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `internal_audit_reports`
--

CREATE TABLE `internal_audit_reports` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `iso_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `report_disclaimer` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `background` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `internal_audit_rational` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `internal_audit_statement` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `internal_audit_methodology` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `principle_of_internal_auditing` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `scope` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `executive_summary` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `overall_rating` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `additional_recommendations` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `linked_evidence_library` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `detailed_observation_list` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `general_observations` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditee_rational` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_closure_date` date NOT NULL,
  `department_ownership` bigint UNSIGNED DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `is_final` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `iso_mrrs`
--

CREATE TABLE `iso_mrrs` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `iso_type` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mrr_type` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mrr_date` date DEFAULT NULL,
  `internal_audit` longtext COLLATE utf8mb4_unicode_ci,
  `compliance` longtext COLLATE utf8mb4_unicode_ci,
  `techniques` longtext COLLATE utf8mb4_unicode_ci,
  `results_of_measurements` longtext COLLATE utf8mb4_unicode_ci,
  `it_non_it_incidents` longtext COLLATE utf8mb4_unicode_ci,
  `changes` longtext COLLATE utf8mb4_unicode_ci,
  `trends` longtext COLLATE utf8mb4_unicode_ci,
  `feedback` longtext COLLATE utf8mb4_unicode_ci,
  `business_circumstances` longtext COLLATE utf8mb4_unicode_ci,
  `recommendations` longtext COLLATE utf8mb4_unicode_ci,
  `other_points` longtext COLLATE utf8mb4_unicode_ci,
  `mode_of_meeting` longtext COLLATE utf8mb4_unicode_ci,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `iso_mrr_periodics`
--

CREATE TABLE `iso_mrr_periodics` (
  `id` bigint UNSIGNED NOT NULL,
  `iso_mrr_id` bigint UNSIGNED DEFAULT NULL,
  `periodic_review` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `iso_mrr_users`
--

CREATE TABLE `iso_mrr_users` (
  `id` bigint UNSIGNED NOT NULL,
  `iso_mrr_id` bigint UNSIGNED DEFAULT NULL,
  `type` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `signature` tinyint DEFAULT NULL,
  `signature_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `iso_soas`
--

CREATE TABLE `iso_soas` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `iso_soa_details`
--

CREATE TABLE `iso_soa_details` (
  `id` bigint UNSIGNED NOT NULL,
  `iso_soa_id` bigint UNSIGNED DEFAULT NULL,
  `control_category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `control_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `control_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `control_description` longtext COLLATE utf8mb4_unicode_ci,
  `type_of_control` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action_required_for_control` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `control_confidentiality` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `preserve_integrity` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ensure_availability` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicability` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `justification` longtext COLLATE utf8mb4_unicode_ci,
  `implementation_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `compensatory_controls` longtext COLLATE utf8mb4_unicode_ci,
  `policy` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `process` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `procedure` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `template` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` bigint UNSIGNED NOT NULL,
  `medially_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `medially_id` bigint UNSIGNED NOT NULL,
  `file_url` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `parent_id` int DEFAULT NULL,
  `route_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `permission_name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `table` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort` int NOT NULL,
  `svg_icon` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `menu_for` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all',
  `status` tinyint NOT NULL,
  `is_automatic` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `name`, `parent_id`, `route_name`, `permission_name`, `table`, `sort`, `svg_icon`, `menu_for`, `status`, `is_automatic`, `created_at`, `updated_at`) VALUES
(1, 'User Management', NULL, '', 'tenants_view,tenants_create,tenants_edit,tenants_delete,users_view,users_create,users_edit,users_delete,roles_view,roles_create,roles_edit,roles_delete,groups_view,groups_create,groups_edit,groups_delete,departments_view,departments_create,departments_edit,departments_delete,users_import', '', 1, '<svg  xmlns=\"http://www.w3.org/2000/svg\"  width=\"24\"  height=\"24\"  viewBox=\"0 0 24 24\"  fill=\"none\"  stroke=\"currentColor\"  stroke-width=\"2\"  stroke-linecap=\"round\"  stroke-linejoin=\"round\"  class=\"icon icon-tabler icons-tabler-outline icon-tabler-users\"><path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"/><path d=\"M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0\" /><path d=\"M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2\" /><path d=\"M16 3.13a4 4 0 0 1 0 7.75\" /><path d=\"M21 21v-2a4 4 0 0 0 -3 -3.85\" /></svg>', 'all', 1, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(2, 'Tenants', 1, '', 'tenants_view,tenants_create,tenants_edit,tenants_delete', '', 1, '', 'super', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(3, 'View Tenants', 2, 'user.tenants.index', 'tenants_view', '', 1, '', 'super', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(4, 'Add Tenant', 2, 'user.tenants.create', 'tenants_create', '', 2, '', 'super', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(5, 'Users', 1, '', 'users_view,users_create,users_edit,users_delete', '', 3, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(6, 'View Users', 5, 'user.users.index', 'users_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(7, 'Add User', 5, 'user.users.create', 'users_create', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(8, 'Roles', 1, '', 'roles_view,roles_create,roles_edit,roles_delete', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(9, 'View Roles', 8, 'user.roles.index', 'roles_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(10, 'Add Role', 8, 'user.roles.create', 'roles_create', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(11, 'Import Users', 5, 'user.users.import', 'users_import', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(12, 'Settings', NULL, '', 'smtp_settings', '', 10, '<svg  xmlns=\"http://www.w3.org/2000/svg\"  width=\"24\"  height=\"24\"  viewBox=\"0 0 24 24\"  fill=\"none\"  stroke=\"currentColor\"  stroke-width=\"2\"  stroke-linecap=\"round\"  stroke-linejoin=\"round\"  class=\"icon icon-tabler icons-tabler-outline icon-tabler-settings\"><path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"/><path d=\"M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z\" /><path d=\"M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0\" /></svg>', 'tenant', 1, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(13, 'SMTP Settings', 12, 'user.smtp.settings', 'smtp_settings', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(14, 'Groups', 1, '', 'groups_view,groups_create,groups_edit,groups_delete', '', 4, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(15, 'View Groups', 14, 'user.groups.index', 'groups_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(16, 'Add Group', 14, 'user.groups.create', 'groups_create', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(17, 'Document Management', NULL, '', 'documents_view,documents_create,documents_upload,documents_review', '', 2, '<svg  xmlns=\"http://www.w3.org/2000/svg\"  width=\"24\"  height=\"24\"  viewBox=\"0 0 24 24\"  fill=\"none\"  stroke=\"currentColor\"  stroke-width=\"2\"  stroke-linecap=\"round\"  stroke-linejoin=\"round\"  class=\"icon icon-tabler icons-tabler-outline icon-tabler-files\"><path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"/><path d=\"M15 3v4a1 1 0 0 0 1 1h4\" /><path d=\"M18 17h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h4l5 5v7a2 2 0 0 1 -2 2z\" /><path d=\"M16 17v2a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h2\" /></svg>', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(18, 'View Documents', 17, 'user.documents.index', 'documents_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(19, 'Upload Document', 17, 'user.documents.upload', 'documents_upload', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(20, 'Create Document', 17, 'user.documents.create', 'documents_create', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(21, 'Documents to Review', 17, 'user.documents.review', 'documents_review', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(22, 'Departments', 1, '', 'departments_view,departments_create,departments_edit,departments_delete', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(23, 'View Departments', 22, 'user.departments.index', 'departments_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(24, 'Add Department', 22, 'user.departments.create', 'departments_create', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(25, 'Risk Management', NULL, '', 'risk_matrix_view,threat_profile_view,threat_profile_edit,threat_definition_view,threat_defination_edit,risk_register_view,risk_register_edit,risk_register_create,risk_register_edit,business_impact_assessment', '', 2, '<svg  xmlns=\"http://www.w3.org/2000/svg\"  width=\"24\"  height=\"24\"  viewBox=\"0 0 24 24\"  fill=\"none\"  stroke=\"currentColor\"  stroke-width=\"2\"  stroke-linecap=\"round\"  stroke-linejoin=\"round\"  class=\"icon icon-tabler icons-tabler-outline icon-tabler-files\"><path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"/><path d=\"M15 3v4a1 1 0 0 0 1 1h4\" /><path d=\"M18 17h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h4l5 5v7a2 2 0 0 1 -2 2z\" /><path d=\"M16 17v2a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h2\" /></svg>', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(26, 'Threat Profile', 25, 'user.threat.profile', 'threat_profile_view', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(27, 'Business Impact Assessment', 25, 'user.bia.index', 'business_impact_assessment', '', 3, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(28, 'Threat Defination', 25, 'user.threat.defination', 'threat_definition_view', '', 4, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(29, 'Risk Matrix', 25, 'user.risk.matrix', 'risk_matrix_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(30, 'Risk Register', 25, 'user.risk.register', 'risk_register_view', '', 5, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(31, 'ISO Management', NULL, '', 'iso_27001_soa_view,iso_27001_mrr_view,iso_27001_mrr_create,iso_27701_soa_view,iso_27701_mrr_view,iso_27701_mrr_create,iso_22301_soa_view,iso_22301_mrr_view,iso_22301_mrr_create,iso_27001_internalaudit_view,iso_27701_internalaudit_view,iso_22301_internalaudit_view,iso_27001_internalaudit_create,iso_27701_internalaudit_create,iso_22301_internalaudit_create,iso_22301_internalaudit_edit,iso_27001_internalaudit_edit,iso_27701_internalaudit_edit', '', 6, '<svg  xmlns=\"http://www.w3.org/2000/svg\"  width=\"24\"  height=\"24\"  viewBox=\"0 0 24 24\"  fill=\"none\"  stroke=\"currentColor\"  stroke-width=\"2\"  stroke-linecap=\"round\"  stroke-linejoin=\"round\"  class=\"icon icon-tabler icons-tabler-outline icon-tabler-files\"><path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"/><path d=\"M15 3v4a1 1 0 0 0 1 1h4\" /><path d=\"M18 17h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h4l5 5v7a2 2 0 0 1 -2 2z\" /><path d=\"M16 17v2a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h2\" /></svg>', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(32, 'ISO 27001', 31, '', 'iso_27001_soa_view,iso_27001_mrr_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(33, 'SOA 27001', 32, 'user.iso27001.soa', 'iso_27001_soa_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(34, 'MRR 27001', 32, 'user.iso27001.mrr', 'iso_27001_mrr_view', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(35, 'ISO 27701', 31, '', 'iso_27701_soa_view,iso_27701_mrr_view', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(36, 'SOA 27701', 35, 'user.iso27701.soa', 'iso_27701_soa_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(37, 'MRR 27701', 35, 'user.iso27701.mrr', 'iso_27701_mrr_view', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(38, 'ISO 22301', 31, '', 'iso_22301_soa_view,iso_22301_mrr_view', '', 3, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(39, 'SOA 22301', 38, 'user.iso22301.soa', 'iso_22301_soa_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(40, 'MRR 22301', 38, 'user.iso22301.mrr', 'iso_22301_mrr_view', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(41, 'Privacy Management', NULL, '', 'privacy_framework_dpdp_view,privacy_framework_pdp_view,privacy_data_inventory_view,privacy_data_classification_view,privacy_dpia_view,privacy_tra_view,privacy_raa_view,privacy_tia_view,privacy_services_compliance_internalaudit_view,privacy_ropa_view,privacy_consent_management_view,privacy_website_dsar_view,privacy_email_dsar_view,privacy_breach_management_view,privacy_pbd_view,privacy_pbd_create,privacy_pbd_edit,privacy_services_compliance_internalaudit_create,privacy_services_compliance_internalaudit_edit,privacy_services_compliance_dsar_view,privacy_services_compliance_dsar_create,privacy_services_compliance_dsar_edit,privacy_services_compliance_dsar_delete', '', 6, '<svg  xmlns=\"http://www.w3.org/2000/svg\"  width=\"24\"  height=\"24\"  viewBox=\"0 0 24 24\"  fill=\"none\"  stroke=\"currentColor\"  stroke-width=\"2\"  stroke-linecap=\"round\"  stroke-linejoin=\"round\"  class=\"icon icon-tabler icons-tabler-outline icon-tabler-files\"><path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"/><path d=\"M15 3v4a1 1 0 0 0 1 1h4\" /><path d=\"M18 17h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h4l5 5v7a2 2 0 0 1 -2 2z\" /><path d=\"M16 17v2a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h2\" /></svg>', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(45, 'Data Management', 41, '', 'privacy_data_inventory_view,privacy_data_classification_view', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(46, 'Data Inventory', 45, 'user.data_management.inventory', 'privacy_data_inventory_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(47, 'Data Classification', 45, 'user.data_management.classification', 'privacy_data_classification_view', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(48, 'Risk Assessment', 41, '', 'privacy_dpia_view,privacy_tra_view,privacy_raa_view,privacy_tia_view,privacy_pbd_view', '', 3, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(49, 'Data Protection Impact Assessment (DPIA)', 48, 'user.risk_assessment.dpia', 'privacy_dpia_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(52, 'Transfer Impact Assessment (TIA)', 48, 'user.risk_assessment.tia', 'privacy_tia_view', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(53, 'Compliance', 41, '', 'privacy_services_compliance_internalaudit_view,privacy_ropa_view,privacy_consent_management_view,privacy_dsar_view,privacy_website_dsar_view,privacy_email_dsar_view,privacy_breach_management_view', '', 4, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(54, 'Internal Audit', 53, 'user.privacyservices.compliance.internalaudit', 'privacy_services_compliance_internalaudit_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(55, 'Record of Processing Activities (RoPA)', 53, 'user.privacy_services.compliance.ropa', 'privacy_ropa_view', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(56, 'Consent Management', 53, 'user.compliance.consent', 'privacy_consent_management_view', '', 3, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(57, 'Data Subject Access Request (DSAR)', 53, 'user.privacy_services.compliance.dsar.index', 'privacy_services_compliance_dsar_view', '', 4, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(60, 'Breach Response Plan', 53, 'user.compliance.breach', 'privacy_breach_management_view', '', 5, '', 'tenant', 0, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(61, 'Incident Management', NULL, '', 'incident_record_view,incident_breach_management_view', '', 5, '<svg  xmlns=\"http://www.w3.org/2000/svg\"  width=\"24\"  height=\"24\"  viewBox=\"0 0 24 24\"  fill=\"none\"  stroke=\"currentColor\"  stroke-width=\"2\"  stroke-linecap=\"round\"  stroke-linejoin=\"round\"  class=\"icon icon-tabler icons-tabler-outline icon-tabler-files\"><path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"/><path d=\"M15 3v4a1 1 0 0 0 1 1h4\" /><path d=\"M18 17h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h4l5 5v7a2 2 0 0 1 -2 2z\" /><path d=\"M16 17v2a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h2\" /></svg>', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(62, 'Record Incident', 61, '', 'incident_record_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(63, 'Breach Management', 61, '', 'incident_breach_management_view', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(64, 'Internal Audit 27001', 32, 'user.iso27001.internalaudit', 'iso_27001_internalaudit_view', '', 3, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(65, 'Internal Audit 27701', 35, 'user.iso27701.internalaudit', 'iso_27701_internalaudit_view', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(67, 'Internal Audit 22301', 38, 'user.iso22301.internalaudit', 'iso_22301_internalaudit_view', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(68, 'Privacy by Design (PBD)', 48, 'user.risk_assessment.pbd', 'privacy_pbd_view', '', 4, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(69, 'Framework Management', NULL, '', 'privacy_framework_managment_view,privacy_framework_managment_create_framework_view,privacy_framework_managment_soa27001_view,privacy_framework_managment_mrr27001_view,privacy_framework_managment_internal_audit27001_view,privacy_framework_managment_dgl_ksa_view,privacy_framework_managment_dgl_ksa_soa27001_view,privacy_framework_managment_dgl_ksa_mrr27001_view,privacy_framework_managment_internal_dgl_ksa_audit27001_view,privacy_framework_managment_dpindia_india_view,privacy_framework_managment_dpindia_india_soa27001_view,privacy_framework_managment_dpindia_india_mrr27001_view,privacy_framework_managment_internal_dpindia_india_audit27001_view,privacy_framework_managment_hipa_usa_view,privacy_framework_managment_hipa_usa_soa27001_view,privacy_framework_managment_hipa_usa_mrr27001_view,privacy_framework_managment_internal_hipa_usa_audit27001_view,privacy_framework_managment_pdpl_ksa_view,privacy_framework_managment_pdpl_ksa_soa27001_view,privacy_framework_managment_pdpl_ksa_mrr27001_view,privacy_framework_managment_internal_pdpl_ksa_audit27001_view', '', 7, '<svg  xmlns=\"http://www.w3.org/2000/svg\"  width=\"24\"  height=\"24\"  viewBox=\"0 0 24 24\"  fill=\"none\"  stroke=\"currentColor\"  stroke-width=\"2\"  stroke-linecap=\"round\"  stroke-linejoin=\"round\"  class=\"icon icon-tabler icons-tabler-outline icon-tabler-files\"><path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"/><path d=\"M15 3v4a1 1 0 0 0 1 1h4\" /><path d=\"M18 17h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h4l5 5v7a2 2 0 0 1 -2 2z\" /><path d=\"M16 17v2a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h2\" /></svg>', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(70, 'Create Framework', 69, '', '', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(71, 'SOA 27001', 70, 'user.framework.management.iso27001.soa', 'privacy_framework_managment_soa27001_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(72, 'MRR 27001', 70, 'user.framework.management.iso27001.mrr', 'privacy_framework_managment_mrr27001_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(73, 'Internal audit 27001', 70, 'user.framework.management.iso27001.internalaudit', 'privacy_framework_managment_internal_audit27001_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(74, 'DGL (KSA)', 69, '', 'privacy_framework_managment_dgl_ksa_view', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(75, 'SOA 27001', 74, 'user.framework.management.dgl.iso27001.soa', 'privacy_framework_managment_dgl_ksa_soa27001_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(76, 'MRR 27001', 74, 'user.framework.management.dgl.iso27001.mrr', 'privacy_framework_managment_dgl_ksa_mrr27001_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(77, 'Internal audit 27001', 74, 'user.framework.management.dgl.iso27001.internalaudit', 'privacy_framework_managment_internal_dgl_ksa_audit27001_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(78, 'DPDP (INDIA)', 69, '', 'privacy_framework_managment_dpindia_india_view', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(79, 'SOA 27001', 78, 'user.framework.management.dpindia.iso27001.soa', 'privacy_framework_managment_dpindia_india_soa27001_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(80, 'MRR 27001', 78, 'user.framework.management.dpindia.iso27001.mrr', 'privacy_framework_managment_dpindia_india_mrr27001_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(81, 'Internal audit 27001', 78, 'user.framework.management.dpindia.iso27001.internalaudit', 'privacy_framework_managment_internal_dpindia_india_audit27001_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(82, 'HIPPA (US)', 69, '', 'privacy_framework_managment_hipa_usa_view', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(83, 'SOA 27001', 82, 'user.framework.management.hipusa.iso27001.soa', 'privacy_framework_managment_hipa_usa_soa27001_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(84, 'MRR 27001', 82, 'user.framework.management.hipusa.iso27001.mrr', 'privacy_framework_managment_hipa_usa_mrr27001_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(85, 'Internal audit 27001', 82, 'user.framework.management.hipusa.iso27001.internalaudit', 'privacy_framework_managment_internal_hipa_usa_audit27001_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(86, 'PDPL (KSA)', 69, '', 'privacy_framework_managment_pdpl_ksa_view', '', 2, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(87, 'SOA 27001', 86, 'user.framework.management.pdpl.iso27001.soa', 'privacy_framework_managment_pdpl_ksa_soa27001_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(88, 'MRR 27001', 86, 'user.framework.management.pdpl.iso27001.mrr', 'privacy_framework_managment_pdpl_ksa_mrr27001_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(89, 'Internal audit 27001', 86, 'user.framework.management.pdpl.iso27001.internalaudit', 'privacy_framework_managment_internal_pdpl_ksa_audit27001_view', '', 1, '', 'tenant', 1, 0, '2024-10-18 15:30:12', '2024-10-18 15:30:12');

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
(1, '2014_10_12_000000_create_tenants_table', 1),
(2, '2014_10_12_000000_create_users_table', 1),
(3, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(4, '2014_10_12_100000_create_password_resets_table', 1),
(5, '2019_08_19_000000_create_failed_jobs_table', 1),
(6, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(7, '2020_06_14_000001_create_media_table', 1),
(8, '2024_04_23_090207_create_permission_tables', 1),
(9, '2024_04_24_165737_create_menu_items_table', 1),
(10, '2024_04_26_144931_create_jobs_table', 1),
(11, '2024_05_02_145151_add_new_columns_to_tenants_table', 1),
(12, '2024_05_07_114943_create_email_templates_table', 1),
(13, '2024_05_12_231010_create_job_batches_table', 1),
(14, '2024_05_15_143911_create_groups_table', 1),
(15, '2024_05_15_143922_create_user_groups_table', 1),
(16, '2024_05_18_125209_create_categories_table', 1),
(17, '2024_05_18_125209_create_departments_table', 1),
(18, '2024_05_18_125209_create_references_table', 1),
(19, '2024_05_18_125210_create_documents_table', 1),
(20, '2024_05_18_125214_create_document_groups_table', 1),
(21, '2024_05_22_105508_create_document_histories_table', 1),
(22, '2024_05_22_125537_create_document_users_table', 1),
(23, '2024_05_23_102747_create_document_versions_table', 1),
(24, '2024_06_02_124319_create_user_notifications_table', 1),
(25, '2024_06_22_125850_add_department_id_to_users_table', 1),
(26, '2024_06_22_130200_create_app_masters_table', 1),
(27, '2024_06_22_155933_create_document_departments_table', 1),
(28, '2024_06_28_115145_create_threats_table', 1),
(29, '2024_06_28_115149_create_threat_profiles_table', 1),
(30, '2024_06_28_121830_add_parent_id_to_threat_profiles_table', 1),
(31, '2024_06_28_155645_create_threat_profile_options_table', 1),
(32, '2024_07_05_111921_create_bias_table', 1),
(33, '2024_07_05_112853_create_bia_ratings_table', 1),
(34, '2024_07_07_132419_create_threat_definations_table', 1),
(35, '2024_07_07_132454_create_threat_defination_details_table', 1),
(36, '2024_07_13_144641_create_rating_details_table', 1),
(37, '2024_07_15_142918_create_request_demos_table', 1),
(38, '2024_07_20_101147_create_risk_registers_table', 1),
(39, '2024_07_20_101156_create_risk_register_details_table', 1),
(40, '2024_08_04_131615_create_iso_soas_table', 1),
(41, '2024_08_04_131752_create_iso_soa_details_table', 1),
(42, '2024_08_07_161256_update_iso_soa_details_table', 1),
(43, '2024_08_11_133957_create_iso_mrrs_table', 1),
(44, '2024_08_11_134447_create_iso_mrr_users_table', 1),
(45, '2024_08_11_225030_create_iso_mrr_periodics_table', 1),
(46, '2024_08_24_113618_create_dpia_questions_table', 1),
(47, '2024_08_24_113618_create_dpia_risks_table', 1),
(48, '2024_08_24_113625_create_dpia_risk_details_table', 1),
(49, '2024_08_31_111319_create_tia_risks_table', 1),
(50, '2024_08_31_111339_create_tia_risk_details_table', 1),
(51, '2024_09_15_185149_create_internal_audit_reports_table', 1),
(52, '2024_09_15_185312_create_internal_audit_departments_table', 1),
(53, '2024_09_15_190009_create_internal_audit_controls_table', 1),
(54, '2024_09_22_131737_create_ropas_table', 1),
(55, '2024_09_22_132007_create_ropa_details_table', 1),
(56, '2024_09_24_203455_create_test_cron_logs_table', 1),
(57, '2024_10_02_112341_create_dsars_table', 1),
(58, '2024_10_05_143606_create_pbds_table', 1),
(59, '2024_10_05_143610_create_pbd_details_table', 1),
(60, '2024_10_05_145954_create_pbd_users_table', 1),
(61, '2024_10_18_143602_create_pbd_detail_notes_table', 1);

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

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 3),
(3, 'App\\Models\\User', 4),
(3, 'App\\Models\\User', 5),
(3, 'App\\Models\\User', 6),
(3, 'App\\Models\\User', 7),
(4, 'App\\Models\\User', 8),
(5, 'App\\Models\\User', 9),
(6, 'App\\Models\\User', 10),
(9, 'App\\Models\\User', 17),
(10, 'App\\Models\\User', 18),
(11, 'App\\Models\\User', 19),
(14, 'App\\Models\\User', 29),
(15, 'App\\Models\\User', 29),
(15, 'App\\Models\\User', 30),
(14, 'App\\Models\\User', 31),
(15, 'App\\Models\\User', 31),
(14, 'App\\Models\\User', 32),
(15, 'App\\Models\\User', 32),
(18, 'App\\Models\\User', 32),
(15, 'App\\Models\\User', 33),
(3, 'App\\Models\\User', 34),
(3, 'App\\Models\\User', 35),
(15, 'App\\Models\\User', 36),
(14, 'App\\Models\\User', 37),
(14, 'App\\Models\\User', 38),
(15, 'App\\Models\\User', 38),
(14, 'App\\Models\\User', 39),
(15, 'App\\Models\\User', 39),
(18, 'App\\Models\\User', 39),
(19, 'App\\Models\\User', 39),
(22, 'App\\Models\\User', 43),
(23, 'App\\Models\\User', 44);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `pbds`
--

CREATE TABLE `pbds` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `pbd_assessment_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department_id` bigint UNSIGNED DEFAULT NULL,
  `project_process_function` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Open',
  `assigned_to` bigint UNSIGNED DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pbd_details`
--

CREATE TABLE `pbd_details` (
  `id` bigint UNSIGNED NOT NULL,
  `pbd_id` bigint UNSIGNED DEFAULT NULL,
  `principle` longtext COLLATE utf8mb4_unicode_ci,
  `assessment_criteria` longtext COLLATE utf8mb4_unicode_ci,
  `illustrative_control_activities` longtext COLLATE utf8mb4_unicode_ci,
  `initial_check` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `final_check` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pbd_detail_notes`
--

CREATE TABLE `pbd_detail_notes` (
  `id` bigint UNSIGNED NOT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pbd_detail_id` bigint UNSIGNED DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `notes` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pbd_users`
--

CREATE TABLE `pbd_users` (
  `id` bigint UNSIGNED NOT NULL,
  `pbd_id` bigint UNSIGNED DEFAULT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `url`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'tenants_view', 'web', 'user/tenants', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(2, 'tenants_create', 'web', 'user/tenants/create', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(3, 'tenants_edit', 'web', 'user/tenants/{tenant}/edit', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(4, 'tenants_delete', 'web', 'user/tenants/{tenant}', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(5, 'tenants_login', 'web', 'user/tenants/{tenant}/login', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(6, 'roles_view', 'web', 'user/roles', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(7, 'roles_create', 'web', 'user/roles/create', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(8, 'roles_edit', 'web', 'user/roles/{role}/edit', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(9, 'roles_delete', 'web', 'user/roles/{role}', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(10, 'users_view', 'web', 'user/users', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(11, 'users_create', 'web', 'user/users/create', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(12, 'users_edit', 'web', 'user/users/{user}/edit', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(13, 'users_delete', 'web', 'user/users/{user}', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(14, 'users_import', 'web', 'user/import-users', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(15, 'smtp_settings', 'web', 'user/smtp-settings', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(16, 'groups_view', 'web', 'user/groups', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(17, 'groups_create', 'web', 'user/groups/create', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(18, 'groups_edit', 'web', 'user/groups/{group}/edit', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(19, 'groups_delete', 'web', 'user/groups/{group}', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(20, 'departments_view', 'web', 'user/departments', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(21, 'departments_create', 'web', 'user/departments/create', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(22, 'departments_edit', 'web', 'user/departments/{department}/edit', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(23, 'departments_delete', 'web', 'user/departments/{department}', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(24, 'documents_view', 'web', 'user/documents', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(25, 'documents_create', 'web', 'user/documents/create', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(26, 'documents_upload', 'web', 'user/documents/upload', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(27, 'documents_review', 'web', 'user/documents/review', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(28, 'threat_profile_view', 'web', 'user/threat/profiles', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(29, 'threat_profile_edit', 'web', 'user/threat/profile/update', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(30, 'business_impact_assessment', 'web', 'user/business-impact-assessment', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(31, 'threat_definition_view', 'web', 'user/threat/defination', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(32, 'threat_definition_edit', 'web', 'user/threat/defination/update', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(33, 'risk_matrix_view', 'web', 'user/risk/matrix', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(34, 'risk_register_view', 'web', 'user/risk/register', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(35, 'risk_register_create', 'web', 'user/register/create', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(36, 'risk_register_edit', 'web', 'user/register/update', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(37, 'iso_27001_soa_view', 'web', 'user/iso27001/soa', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(38, 'iso_27001_mrr_view', 'web', 'user/iso27001/mrr', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(39, 'iso_27001_mrr_create', 'web', 'user/iso27001/mrr/create', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(40, 'iso_27701_soa_view', 'web', 'user/iso27701/soa', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(41, 'iso_27701_mrr_view', 'web', 'user/iso27701/mrr', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(42, 'iso_27701_mrr_create', 'web', 'user/iso27701/mrr/create', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(43, 'iso_22301_soa_view', 'web', 'user/iso22301/soa', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(44, 'iso_22301_mrr_view', 'web', 'user/iso22301/mrr', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(45, 'iso_22301_mrr_create', 'web', 'user/iso22301/mrr/create', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(46, 'iso_22301_internalaudit_view', 'web', 'user/iso22301/internalaudit', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(47, 'iso_22301_internalaudit_create', 'web', 'user/iso22301/internalaudit/create', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(48, 'iso_22301_internalaudit_edit', 'web', 'user/iso22301/internalaudit/{internalaudit}/edit', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(49, 'iso_27001_internalaudit_view', 'web', 'user/iso27001/internalaudit', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(50, 'iso_27001_internalaudit_create', 'web', 'user/iso27001/internalaudit/create', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(51, 'iso_27001_internalaudit_edit', 'web', 'user/iso27001/internalaudit/{internalaudit}/edit', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(52, 'iso_27701_internalaudit_view', 'web', 'user/iso27701/internalaudit', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(53, 'iso_27701_internalaudit_create', 'web', 'user/iso27701/internalaudit/create', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(54, 'iso_27701_internalaudit_edit', 'web', 'user/iso27701/internalaudit/{internalaudit}/edit', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(55, 'privacy_services_compliance_internalaudit_view', 'web', 'user/privacy-services/compliance/internalaudit', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(56, 'privacy_services_compliance_internalaudit_create', 'web', 'user/privacy-services/compliance/internalaudit/create', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(57, 'privacy_services_compliance_internalaudit_edit', 'web', 'user/privacy-services/compliance/internalaudit/{internalaudit}/edit', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(58, 'privacy_framework_dpdp_view', 'web', 'user/iso27001/soa', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(59, 'privacy_framework_pdp_view', 'web', 'user/iso27001/mrr', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(60, 'privacy_data_management_view', 'web', 'user/data_management', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(61, 'privacy_data_inventory_view', 'web', 'user/data_management/inventory', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(62, 'privacy_data_classification_view', 'web', 'user/data_management/classification', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(63, 'privacy_risk_assessment_view', 'web', 'user/risk_assessment', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(64, 'privacy_dpia_view', 'web', 'user/risk_assessment/dpia', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(65, 'privacy_tra_view', 'web', 'user/risk_assessment/tra', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(66, 'privacy_raa_view', 'web', 'user/risk_assessment/raa', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(67, 'privacy_tia_view', 'web', 'user/risk_assessment/tia', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(68, 'privacy_pbd_view', 'web', 'user/privacy-services/risk-assessment/pbd', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(69, 'privacy_pbd_create', 'web', 'user/privacy-services/risk-assessment/pbd/create', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(70, 'privacy_pbd_edit', 'web', 'user/privacy-services/risk-assessment/pbd/{pbd}/edit', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(71, 'privacy_compliance_view', 'web', 'user/compliance', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(72, 'privacy_internal_audit_view', 'web', 'user/compliance/audit', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(73, 'privacy_ropa_view', 'web', 'user/compliance/ropa', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(74, 'privacy_consent_management_view', 'web', 'user/compliance/consent', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(75, 'privacy_website_dsar_view', 'web', 'user/compliance/dsar/website', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(76, 'privacy_email_dsar_view', 'web', 'user/compliance/dsar/email', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(77, 'privacy_breach_management_view', 'web', 'user/compliance/breach', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(78, 'incident_record_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(79, 'incident_breach_management_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(80, 'privacy_framework_managment_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(81, 'privacy_framework_managment_create_framework_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(82, 'privacy_framework_managment_soa27001_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(83, 'privacy_framework_managment_mrr27001_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(84, 'privacy_framework_managment_internal_audit27001_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(85, 'privacy_framework_managment_dgl_ksa_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(86, 'privacy_framework_managment_dgl_ksa_soa27001_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(87, 'privacy_framework_managment_dgl_ksa_mrr27001_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(88, 'privacy_framework_managment_internal_dgl_ksa_audit27001_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(89, 'privacy_framework_managment_dpindia_india_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(90, 'privacy_framework_managment_dpindia_india_soa27001_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(91, 'privacy_framework_managment_dpindia_india_mrr27001_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(92, 'privacy_framework_managment_internal_dpindia_india_audit27001_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(93, 'privacy_framework_managment_hipa_usa_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(94, 'privacy_framework_managment_hipa_usa_soa27001_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(95, 'privacy_framework_managment_hipa_usa_mrr27001_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(96, 'privacy_framework_managment_internal_hipa_usa_audit27001_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(97, 'privacy_framework_managment_pdpl_ksa_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(98, 'privacy_framework_managment_pdpl_ksa_soa27001_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(99, 'privacy_framework_managment_pdpl_ksa_mrr27001_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(100, 'privacy_framework_managment_internal_pdpl_ksa_audit27001_view', 'web', '', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(101, 'privacy_services_compliance_dsar_view', 'web', 'user/privacy-services/compliance/dsar', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(102, 'privacy_services_compliance_dsar_create', 'web', 'user/privacy-services/compliance/dsar/create', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(103, 'privacy_services_compliance_dsar_edit', 'web', 'user/privacy-services/compliance/dsar/{dsar}/edit', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL),
(104, 'privacy_services_compliance_dsar_delete', 'web', 'user/privacy-services/compliance/dsar/{dsar}', '2024-10-18 15:30:11', '2024-10-18 15:30:11', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rating_details`
--

CREATE TABLE `rating_details` (
  `id` bigint UNSIGNED NOT NULL,
  `nice_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_value` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort` smallint NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rating_details`
--

INSERT INTO `rating_details` (`id`, `nice_name`, `key`, `value`, `display_value`, `color_code`, `description`, `sort`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Risk Rating', 'risk_rating', '21 to 25', 'Critical', '#640000', '', 5, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(2, 'Risk Rating', 'risk_rating', '16 to 20', 'High', '#FF0000', '', 5, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(3, 'Risk Rating', 'risk_rating', '6 to 15', 'Moderate', '#FFC000', '', 5, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(4, 'Risk Rating', 'risk_rating', '1 to 5', 'Low', '#008000', '', 5, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(5, 'Impact Rating', 'impact_rating', '5', 'Critical', '#FF0000', 'Severe / highest impact if the confidentiality/ integrity/ availability of the asset is compromised. It would most probably result in very high business / financial loss, which may be disastrous', 1, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(6, 'Impact Rating', 'impact_rating', '4', 'Major', '#ED7D31', 'Significant impact if the confidentiality/ integrity/ availability of the asset is compromised. It would probably result in significant business / financial loss', 1, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(7, 'Impact Rating', 'impact_rating', '3', 'Moderate', '#FFC000', 'Considerable impact if the confidentiality/ integrity/ availability of the asset is compromised. It may result in considerable level of business / financial loss, if disclosed to unauthorized users', 1, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(8, 'Impact Rating', 'impact_rating', '2', 'Minor', '#A9D0BE', 'Limited impact if the confidentiality/ integrity/ availability of the asset is compromised.', 1, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(9, 'Impact Rating', 'impact_rating', '1', 'Low', '#008000', 'Insignificant impact if the confidentiality/ integrity/ availability of the asset is compromised.', 1, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(10, 'Likelihood Rating', 'likelihood_rating', '5', 'Almost Certain', '', 'Exploitation requires very minimal resources where there is maximum opportunity and hence the risk is almost certain to occur. The event is expected to occur more than once per year', 3, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(11, 'Likelihood Rating', 'likelihood_rating', '4', 'High', '', 'Exploitation required minimal resources where there is maximum opportunity and hence the risk is likely to occur. The event is expected to occur once in a 2 year range', 3, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(12, 'Likelihood Rating', 'likelihood_rating', '3', 'Medium', '', 'Exploitation required minimal resources where there is little opportunity and hence there is a possible chance that the risk will occur. The event is expected to occur once in 2-5 year range', 3, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(13, 'Likelihood Rating', 'likelihood_rating', '2', 'Low', '', 'Exploitation requires a high degree of resources where there is minimal opportunity and hence is unlikely to occur. The event is expected to occur once in 5-10 year range', 3, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(14, 'Likelihood Rating', 'likelihood_rating', '1', 'Almost Impossible', '', 'Exploitation requires a very high degree of resources where there is minimal opportunity and hence extremely unlikely to occur. The event is expected to occur once in 10-15 year range', 3, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(15, 'Threat Rating', 'threat_rating', '5', '5', '', 'Successful exploitation by a threat actor could result to disruption of a business operation for prolonged periods of time which may lead to reputation loss', 2, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(16, 'Threat Rating', 'threat_rating', '4', '4', '', 'Successful exploitation by a threat actor could result to disruption of a business operation for prolonged periods of time', 2, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(17, 'Threat Rating', 'threat_rating', '3', '3', '', 'Successful exploitation by a threat actor could disrupt normal business operations for a short period of time', 2, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(18, 'Threat Rating', 'threat_rating', '2', '2', '', 'Successful exploitation by a threat actor would result to productivity degradation or inconvenience to a business', 2, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(19, 'Threat Rating', 'threat_rating', '1', '1', '', 'Successful exploitation by a threat actor will not impact the business', 2, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(20, 'Vulnerability Rating', 'vulnerability_rating', '5', '5', '', '1. No documentation\n                            2. No standard practices followed\n                            3. No awareness among users / actioners', 4, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(21, 'Vulnerability Rating', 'vulnerability_rating', '4', '4', '', '1. Standard practice is being followed; however, it is neither documented nor approved.\n                            2. No record maintenance\n                            3. No review and audit', 4, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(22, 'Vulnerability Rating', 'vulnerability_rating', '3', '3', '', '1. Process is defined and documented\n                            2. No proper communication\n                            3. No regular and updated record maintenance\n                            4. No review and audit', 4, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(23, 'Vulnerability Rating', 'vulnerability_rating', '2', '2', '', '1. Process is defined (Formal) and documented, communicated and records are being maintained properly\n                            2. No review and audit\n                            3. No improvement shown during the last period', 4, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(24, 'Vulnerability Rating', 'vulnerability_rating', '1', '1', '', '1. Process is defined (Formal) and documented, Communicated and Records are being maintained properly, Reviewed and audited,\n                            2. Initiated the process to improve upon the same', 4, 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12');

-- --------------------------------------------------------

--
-- Table structure for table `references`
--

CREATE TABLE `references` (
  `id` bigint UNSIGNED NOT NULL,
  `parent_id` int DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `references`
--

INSERT INTO `references` (`id`, `parent_id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Cybersecurity', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(2, 1, 'ISO 27001', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(3, 1, 'NIST SP 800-53', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(4, 1, 'NIST CSF', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(5, 1, 'PCI DSS', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(6, 1, 'HIPAA', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(7, NULL, 'Data Privacy', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(8, 7, 'GDPR', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(9, 7, 'DPDPA', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(10, 7, 'PDPL', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(11, 7, 'ISO 27701', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(12, NULL, 'OT Security', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(13, 12, 'ISA/IEC 62443', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(14, 12, 'NERC CIP', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(15, 12, 'EU DORA', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(16, NULL, 'Risk Management', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(17, 16, 'ISO 27005', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12'),
(18, 16, 'NIST SP 800-30', 1, '2024-10-18 15:30:12', '2024-10-18 15:30:12');

-- --------------------------------------------------------

--
-- Table structure for table `request_demos`
--

CREATE TABLE `request_demos` (
  `id` bigint UNSIGNED NOT NULL,
  `requester_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organization_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `comments` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `risk_registers`
--

CREATE TABLE `risk_registers` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `year` year NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `risk_register_details`
--

CREATE TABLE `risk_register_details` (
  `id` bigint UNSIGNED NOT NULL,
  `risk_register_id` bigint UNSIGNED DEFAULT NULL,
  `threat_defination_detail_id` bigint UNSIGNED DEFAULT NULL,
  `risk_id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `risk_description` longtext COLLATE utf8mb4_unicode_ci,
  `risk_categorization` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `risk_likelihood` tinyint DEFAULT NULL,
  `risk_impact` tinyint DEFAULT NULL,
  `risk_rating` smallint DEFAULT NULL,
  `action_required` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `risk_treatment_plan` longtext COLLATE utf8mb4_unicode_ci,
  `target_date` date DEFAULT NULL,
  `risk_owner` bigint UNSIGNED DEFAULT NULL,
  `control_type` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `additional_controls` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `additional_control_owner` bigint UNSIGNED DEFAULT NULL,
  `status` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `nice_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'master',
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `is_default` tinyint NOT NULL DEFAULT '0',
  `is_automatic` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `nice_name`, `role_type`, `tenant_id`, `guard_name`, `status`, `is_default`, `is_automatic`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`) VALUES
(1, 'Super Admin', 'Super Admin', 'super', NULL, 'web', 1, 0, 1, '2024-09-22 03:07:58', '2024-09-22 03:07:58', NULL, NULL, NULL),
(2, '4638417226647629017251622e711f589d615d560b820a03865334a', 'Star', 'master', 1, 'web', 1, 0, 1, '2024-09-22 03:07:58', '2024-10-02 02:27:11', NULL, 1, 1),
(3, '7926172699427975f8d0ab1ae703c7acaa6202328396a9a4ccf440', 'Role 1', 'user', 1, 'web', 1, 1, 0, '2024-09-22 03:07:59', '2024-10-11 04:37:32', NULL, 2, 2),
(4, '745331725727768982854fa1d305c9b1e3314aa843a47c6f71f6608', 'Demo', 'master', 2, 'web', 1, 0, 1, '2024-09-22 03:07:59', '2024-10-02 02:27:14', NULL, 1, 1),
(5, '9861726171531cf002ecc3433f0fa78da82cb66910f4cc273f323', 'Test', 'master', 3, 'web', 1, 0, 1, '2024-09-22 03:07:59', '2024-10-02 02:27:17', NULL, 1, 1),
(6, '5326217263303226ccbeec1d22f3db1e82082c01b8d951dc5c27383', 'Master', 'master', 4, 'web', 1, 0, 1, '2024-09-22 03:08:00', '2024-10-02 02:27:21', NULL, 1, 1),
(9, '373731727177633346879b8accb5b8878b6ac15635114d3d2548cfe', 'APIT', 'master', 6, 'web', 1, 0, 1, '2024-09-24 06:03:53', '2024-10-02 02:27:34', NULL, 1, 1),
(10, '834417272587398af2212fa6bb0da471e2fa18568845917848a59f', 'shhubhu', 'master', 7, 'web', 1, 0, 1, '2024-09-25 04:35:39', '2024-10-02 02:27:37', NULL, 1, 1),
(11, '8520417272591711b854e8cff3ac2ed69eca7e33c006a5562686e3e', 'srini', 'master', 8, 'web', 1, 0, 1, '2024-09-25 04:42:51', '2024-10-02 02:27:39', NULL, 1, 1),
(14, '2847317275258100d97ed136e00e841a579a4c5dbc7f02752165c4f', 'superadmin', 'user', 8, 'web', 1, 1, 0, '2024-09-28 06:46:50', '2024-09-28 06:46:50', NULL, 19, NULL),
(15, '965781727525885e471f5e2b2b4ea0b1bd6048bfc8aaaa889b891fb', 'full acess', 'user', 8, 'web', 1, 0, 0, '2024-09-28 06:48:05', '2024-09-28 06:48:05', NULL, 19, NULL),
(18, '31248172794576250af3c9c138317c7b6603f08814e7f94b2fb2259', 'Test', 'user', 8, 'web', 1, 0, 0, '2024-10-03 03:26:02', '2024-10-03 03:26:02', NULL, 32, NULL),
(19, '4640517282793830558e879cc3a125824e90a704887f22ddd5dd6e0', 'Team leader', 'user', 8, 'web', 1, 0, 0, '2024-10-07 00:06:23', '2024-10-07 00:06:23', NULL, 29, NULL),
(22, '868781728906410904a0e4f2fcb47fda9a8c03ce1024d634acf7083', 'mayank', 'master', 10, 'web', 1, 0, 1, '2024-10-14 06:16:50', '2024-10-14 06:16:50', NULL, 1, NULL),
(23, '523961728906580652e582af87987fd3d66ef464a7740a26200190d', 'testing', 'user', 10, 'web', 1, 0, 0, '2024-10-14 06:19:40', '2024-10-14 06:19:40', NULL, 43, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 2),
(7, 2),
(8, 2),
(9, 2),
(10, 2),
(11, 2),
(12, 2),
(13, 2),
(14, 2),
(15, 2),
(16, 2),
(17, 2),
(18, 2),
(19, 2),
(20, 2),
(21, 2),
(22, 2),
(23, 2),
(24, 2),
(25, 2),
(26, 2),
(27, 2),
(28, 2),
(29, 2),
(30, 2),
(31, 2),
(32, 2),
(33, 2),
(34, 2),
(35, 2),
(36, 2),
(37, 2),
(38, 2),
(39, 2),
(40, 2),
(41, 2),
(42, 2),
(43, 2),
(44, 2),
(45, 2),
(46, 2),
(47, 2),
(48, 2),
(49, 2),
(50, 2),
(51, 2),
(52, 2),
(53, 2),
(54, 2),
(55, 2),
(56, 2),
(57, 2),
(58, 2),
(59, 2),
(61, 2),
(62, 2),
(64, 2),
(65, 2),
(66, 2),
(67, 2),
(68, 2),
(69, 2),
(70, 2),
(73, 2),
(74, 2),
(75, 2),
(76, 2),
(77, 2),
(78, 2),
(79, 2),
(80, 2),
(81, 2),
(82, 2),
(83, 2),
(84, 2),
(85, 2),
(86, 2),
(87, 2),
(88, 2),
(89, 2),
(90, 2),
(91, 2),
(92, 2),
(93, 2),
(94, 2),
(95, 2),
(96, 2),
(97, 2),
(98, 2),
(99, 2),
(100, 2),
(101, 2),
(102, 2),
(103, 2),
(104, 2),
(6, 3),
(7, 3),
(8, 3),
(9, 3),
(10, 3),
(11, 3),
(12, 3),
(13, 3),
(14, 3),
(15, 3),
(16, 3),
(17, 3),
(18, 3),
(19, 3),
(20, 3),
(21, 3),
(22, 3),
(23, 3),
(24, 3),
(25, 3),
(26, 3),
(27, 3),
(28, 3),
(29, 3),
(30, 3),
(31, 3),
(32, 3),
(33, 3),
(34, 3),
(35, 3),
(36, 3),
(37, 3),
(38, 3),
(39, 3),
(40, 3),
(41, 3),
(42, 3),
(43, 3),
(44, 3),
(45, 3),
(46, 3),
(47, 3),
(48, 3),
(49, 3),
(50, 3),
(51, 3),
(52, 3),
(53, 3),
(54, 3),
(55, 3),
(56, 3),
(57, 3),
(58, 3),
(59, 3),
(61, 3),
(62, 3),
(64, 3),
(65, 3),
(66, 3),
(67, 3),
(68, 3),
(69, 3),
(70, 3),
(73, 3),
(74, 3),
(75, 3),
(76, 3),
(77, 3),
(78, 3),
(79, 3),
(80, 3),
(81, 3),
(82, 3),
(83, 3),
(84, 3),
(85, 3),
(86, 3),
(87, 3),
(88, 3),
(89, 3),
(90, 3),
(91, 3),
(92, 3),
(93, 3),
(94, 3),
(95, 3),
(96, 3),
(97, 3),
(98, 3),
(99, 3),
(100, 3),
(101, 3),
(102, 3),
(103, 3),
(104, 3),
(6, 4),
(7, 4),
(8, 4),
(9, 4),
(10, 4),
(11, 4),
(12, 4),
(13, 4),
(14, 4),
(15, 4),
(16, 4),
(17, 4),
(18, 4),
(19, 4),
(20, 4),
(21, 4),
(22, 4),
(23, 4),
(24, 4),
(25, 4),
(26, 4),
(27, 4),
(28, 4),
(29, 4),
(30, 4),
(31, 4),
(32, 4),
(33, 4),
(34, 4),
(35, 4),
(36, 4),
(37, 4),
(38, 4),
(39, 4),
(40, 4),
(41, 4),
(42, 4),
(43, 4),
(44, 4),
(45, 4),
(46, 4),
(47, 4),
(48, 4),
(49, 4),
(50, 4),
(51, 4),
(52, 4),
(53, 4),
(54, 4),
(55, 4),
(56, 4),
(57, 4),
(58, 4),
(59, 4),
(61, 4),
(62, 4),
(64, 4),
(65, 4),
(66, 4),
(67, 4),
(68, 4),
(69, 4),
(70, 4),
(73, 4),
(74, 4),
(75, 4),
(76, 4),
(77, 4),
(78, 4),
(79, 4),
(80, 4),
(81, 4),
(82, 4),
(83, 4),
(84, 4),
(85, 4),
(86, 4),
(87, 4),
(88, 4),
(89, 4),
(90, 4),
(91, 4),
(92, 4),
(93, 4),
(94, 4),
(95, 4),
(96, 4),
(97, 4),
(98, 4),
(99, 4),
(100, 4),
(101, 4),
(102, 4),
(103, 4),
(104, 4),
(6, 5),
(7, 5),
(8, 5),
(9, 5),
(10, 5),
(11, 5),
(12, 5),
(13, 5),
(14, 5),
(15, 5),
(16, 5),
(17, 5),
(18, 5),
(19, 5),
(20, 5),
(21, 5),
(22, 5),
(23, 5),
(24, 5),
(25, 5),
(26, 5),
(27, 5),
(28, 5),
(29, 5),
(30, 5),
(31, 5),
(32, 5),
(33, 5),
(34, 5),
(35, 5),
(36, 5),
(37, 5),
(38, 5),
(39, 5),
(40, 5),
(41, 5),
(42, 5),
(43, 5),
(44, 5),
(45, 5),
(46, 5),
(47, 5),
(48, 5),
(49, 5),
(50, 5),
(51, 5),
(52, 5),
(53, 5),
(54, 5),
(55, 5),
(56, 5),
(57, 5),
(58, 5),
(59, 5),
(61, 5),
(62, 5),
(64, 5),
(65, 5),
(66, 5),
(67, 5),
(68, 5),
(69, 5),
(70, 5),
(73, 5),
(74, 5),
(75, 5),
(76, 5),
(77, 5),
(78, 5),
(79, 5),
(80, 5),
(81, 5),
(82, 5),
(83, 5),
(84, 5),
(85, 5),
(86, 5),
(87, 5),
(88, 5),
(89, 5),
(90, 5),
(91, 5),
(92, 5),
(93, 5),
(94, 5),
(95, 5),
(96, 5),
(97, 5),
(98, 5),
(99, 5),
(100, 5),
(101, 5),
(102, 5),
(103, 5),
(104, 5),
(6, 6),
(7, 6),
(8, 6),
(9, 6),
(10, 6),
(11, 6),
(12, 6),
(13, 6),
(14, 6),
(15, 6),
(16, 6),
(17, 6),
(18, 6),
(19, 6),
(20, 6),
(21, 6),
(22, 6),
(23, 6),
(24, 6),
(25, 6),
(26, 6),
(27, 6),
(28, 6),
(29, 6),
(30, 6),
(31, 6),
(32, 6),
(33, 6),
(34, 6),
(35, 6),
(36, 6),
(37, 6),
(38, 6),
(39, 6),
(40, 6),
(41, 6),
(42, 6),
(43, 6),
(44, 6),
(45, 6),
(46, 6),
(47, 6),
(48, 6),
(49, 6),
(50, 6),
(51, 6),
(52, 6),
(53, 6),
(54, 6),
(55, 6),
(56, 6),
(57, 6),
(58, 6),
(59, 6),
(61, 6),
(62, 6),
(64, 6),
(65, 6),
(66, 6),
(67, 6),
(68, 6),
(69, 6),
(70, 6),
(73, 6),
(74, 6),
(75, 6),
(76, 6),
(77, 6),
(78, 6),
(79, 6),
(80, 6),
(81, 6),
(82, 6),
(83, 6),
(84, 6),
(85, 6),
(86, 6),
(87, 6),
(88, 6),
(89, 6),
(90, 6),
(91, 6),
(92, 6),
(93, 6),
(94, 6),
(95, 6),
(96, 6),
(97, 6),
(98, 6),
(99, 6),
(100, 6),
(101, 6),
(102, 6),
(103, 6),
(104, 6),
(6, 9),
(7, 9),
(8, 9),
(9, 9),
(10, 9),
(11, 9),
(12, 9),
(13, 9),
(14, 9),
(15, 9),
(16, 9),
(17, 9),
(18, 9),
(19, 9),
(20, 9),
(21, 9),
(22, 9),
(23, 9),
(24, 9),
(25, 9),
(26, 9),
(27, 9),
(28, 9),
(29, 9),
(30, 9),
(31, 9),
(32, 9),
(33, 9),
(34, 9),
(35, 9),
(36, 9),
(37, 9),
(38, 9),
(39, 9),
(40, 9),
(41, 9),
(42, 9),
(43, 9),
(44, 9),
(45, 9),
(46, 9),
(47, 9),
(48, 9),
(49, 9),
(50, 9),
(51, 9),
(52, 9),
(53, 9),
(54, 9),
(55, 9),
(56, 9),
(57, 9),
(58, 9),
(59, 9),
(61, 9),
(62, 9),
(64, 9),
(65, 9),
(66, 9),
(67, 9),
(68, 9),
(69, 9),
(70, 9),
(73, 9),
(74, 9),
(75, 9),
(76, 9),
(77, 9),
(78, 9),
(79, 9),
(80, 9),
(81, 9),
(82, 9),
(83, 9),
(84, 9),
(85, 9),
(86, 9),
(87, 9),
(88, 9),
(89, 9),
(90, 9),
(91, 9),
(92, 9),
(93, 9),
(94, 9),
(95, 9),
(96, 9),
(97, 9),
(98, 9),
(99, 9),
(100, 9),
(101, 9),
(102, 9),
(103, 9),
(104, 9),
(6, 10),
(7, 10),
(8, 10),
(9, 10),
(10, 10),
(11, 10),
(12, 10),
(13, 10),
(14, 10),
(15, 10),
(16, 10),
(17, 10),
(18, 10),
(19, 10),
(20, 10),
(21, 10),
(22, 10),
(23, 10),
(24, 10),
(25, 10),
(26, 10),
(27, 10),
(28, 10),
(29, 10),
(30, 10),
(31, 10),
(32, 10),
(33, 10),
(34, 10),
(35, 10),
(36, 10),
(37, 10),
(38, 10),
(39, 10),
(40, 10),
(41, 10),
(42, 10),
(43, 10),
(44, 10),
(45, 10),
(46, 10),
(47, 10),
(48, 10),
(49, 10),
(50, 10),
(51, 10),
(52, 10),
(53, 10),
(54, 10),
(55, 10),
(56, 10),
(57, 10),
(58, 10),
(59, 10),
(61, 10),
(62, 10),
(64, 10),
(65, 10),
(66, 10),
(67, 10),
(68, 10),
(69, 10),
(70, 10),
(73, 10),
(74, 10),
(75, 10),
(76, 10),
(77, 10),
(78, 10),
(79, 10),
(80, 10),
(81, 10),
(82, 10),
(83, 10),
(84, 10),
(85, 10),
(86, 10),
(87, 10),
(88, 10),
(89, 10),
(90, 10),
(91, 10),
(92, 10),
(93, 10),
(94, 10),
(95, 10),
(96, 10),
(97, 10),
(98, 10),
(99, 10),
(100, 10),
(101, 10),
(102, 10),
(103, 10),
(104, 10),
(6, 11),
(7, 11),
(8, 11),
(9, 11),
(10, 11),
(11, 11),
(12, 11),
(13, 11),
(14, 11),
(15, 11),
(16, 11),
(17, 11),
(18, 11),
(19, 11),
(20, 11),
(21, 11),
(22, 11),
(23, 11),
(24, 11),
(25, 11),
(26, 11),
(27, 11),
(28, 11),
(29, 11),
(30, 11),
(31, 11),
(32, 11),
(33, 11),
(34, 11),
(35, 11),
(36, 11),
(37, 11),
(38, 11),
(39, 11),
(40, 11),
(41, 11),
(42, 11),
(43, 11),
(44, 11),
(45, 11),
(46, 11),
(47, 11),
(48, 11),
(49, 11),
(50, 11),
(51, 11),
(52, 11),
(53, 11),
(54, 11),
(55, 11),
(56, 11),
(57, 11),
(58, 11),
(59, 11),
(61, 11),
(62, 11),
(64, 11),
(65, 11),
(66, 11),
(67, 11),
(68, 11),
(69, 11),
(70, 11),
(73, 11),
(74, 11),
(75, 11),
(76, 11),
(77, 11),
(78, 11),
(79, 11),
(80, 11),
(81, 11),
(82, 11),
(83, 11),
(84, 11),
(85, 11),
(86, 11),
(87, 11),
(88, 11),
(89, 11),
(90, 11),
(91, 11),
(92, 11),
(93, 11),
(94, 11),
(95, 11),
(96, 11),
(97, 11),
(98, 11),
(99, 11),
(100, 11),
(101, 11),
(102, 11),
(103, 11),
(104, 11),
(6, 14),
(7, 14),
(8, 14),
(9, 14),
(10, 14),
(11, 14),
(12, 14),
(13, 14),
(14, 14),
(15, 14),
(16, 14),
(17, 14),
(18, 14),
(19, 14),
(20, 14),
(21, 14),
(22, 14),
(23, 14),
(24, 14),
(25, 14),
(26, 14),
(27, 14),
(28, 14),
(29, 14),
(30, 14),
(31, 14),
(32, 14),
(33, 14),
(34, 14),
(35, 14),
(36, 14),
(37, 14),
(38, 14),
(39, 14),
(40, 14),
(41, 14),
(42, 14),
(43, 14),
(44, 14),
(45, 14),
(58, 14),
(59, 14),
(61, 14),
(62, 14),
(64, 14),
(65, 14),
(66, 14),
(67, 14),
(69, 14),
(70, 14),
(71, 14),
(72, 14),
(73, 14),
(74, 14),
(75, 14),
(76, 14),
(77, 14),
(6, 15),
(7, 15),
(8, 15),
(9, 15),
(10, 15),
(11, 15),
(12, 15),
(13, 15),
(14, 15),
(15, 15),
(16, 15),
(17, 15),
(18, 15),
(19, 15),
(20, 15),
(21, 15),
(22, 15),
(23, 15),
(24, 15),
(25, 15),
(26, 15),
(27, 15),
(28, 15),
(29, 15),
(30, 15),
(31, 15),
(32, 15),
(33, 15),
(34, 15),
(35, 15),
(36, 15),
(37, 15),
(38, 15),
(39, 15),
(40, 15),
(41, 15),
(42, 15),
(43, 15),
(44, 15),
(45, 15),
(58, 15),
(59, 15),
(61, 15),
(62, 15),
(64, 15),
(65, 15),
(66, 15),
(67, 15),
(69, 15),
(70, 15),
(71, 15),
(72, 15),
(73, 15),
(74, 15),
(75, 15),
(76, 15),
(77, 15),
(6, 18),
(7, 18),
(8, 18),
(9, 18),
(10, 18),
(11, 18),
(12, 18),
(13, 18),
(14, 18),
(15, 18),
(16, 18),
(17, 18),
(18, 18),
(19, 18),
(20, 18),
(21, 18),
(22, 18),
(23, 18),
(24, 18),
(25, 18),
(26, 18),
(27, 18),
(28, 18),
(29, 18),
(30, 18),
(31, 18),
(32, 18),
(33, 18),
(34, 18),
(35, 18),
(36, 18),
(37, 18),
(38, 18),
(39, 18),
(40, 18),
(41, 18),
(42, 18),
(43, 18),
(44, 18),
(45, 18),
(58, 18),
(59, 18),
(61, 18),
(62, 18),
(64, 18),
(65, 18),
(66, 18),
(67, 18),
(69, 18),
(70, 18),
(71, 18),
(72, 18),
(73, 18),
(74, 18),
(75, 18),
(76, 18),
(77, 18),
(6, 19),
(7, 19),
(8, 19),
(9, 19),
(10, 19),
(11, 19),
(12, 19),
(13, 19),
(14, 19),
(15, 19),
(16, 19),
(17, 19),
(18, 19),
(19, 19),
(20, 19),
(21, 19),
(22, 19),
(23, 19),
(24, 19),
(25, 19),
(26, 19),
(27, 19),
(28, 19),
(29, 19),
(30, 19),
(31, 19),
(32, 19),
(33, 19),
(34, 19),
(35, 19),
(36, 19),
(37, 19),
(38, 19),
(39, 19),
(40, 19),
(41, 19),
(42, 19),
(43, 19),
(44, 19),
(45, 19),
(46, 19),
(49, 19),
(52, 19),
(58, 19),
(59, 19),
(61, 19),
(62, 19),
(64, 19),
(65, 19),
(66, 19),
(67, 19),
(69, 19),
(70, 19),
(71, 19),
(72, 19),
(73, 19),
(74, 19),
(75, 19),
(76, 19),
(77, 19),
(6, 22),
(7, 22),
(8, 22),
(9, 22),
(10, 22),
(11, 22),
(12, 22),
(13, 22),
(14, 22),
(15, 22),
(16, 22),
(17, 22),
(18, 22),
(19, 22),
(20, 22),
(21, 22),
(22, 22),
(23, 22),
(24, 22),
(25, 22),
(26, 22),
(27, 22),
(28, 22),
(29, 22),
(30, 22),
(31, 22),
(32, 22),
(33, 22),
(34, 22),
(35, 22),
(36, 22),
(37, 22),
(38, 22),
(39, 22),
(40, 22),
(41, 22),
(42, 22),
(43, 22),
(44, 22),
(45, 22),
(46, 22),
(47, 22),
(48, 22),
(49, 22),
(50, 22),
(51, 22),
(52, 22),
(53, 22),
(54, 22),
(55, 22),
(56, 22),
(57, 22),
(58, 22),
(59, 22),
(61, 22),
(62, 22),
(64, 22),
(65, 22),
(66, 22),
(67, 22),
(68, 22),
(69, 22),
(70, 22),
(73, 22),
(74, 22),
(75, 22),
(76, 22),
(77, 22),
(78, 22),
(79, 22),
(80, 22),
(81, 22),
(82, 22),
(83, 22),
(84, 22),
(85, 22),
(86, 22),
(87, 22),
(88, 22),
(89, 22),
(90, 22),
(91, 22),
(92, 22),
(93, 22),
(94, 22),
(95, 22),
(96, 22),
(97, 22),
(98, 22),
(99, 22),
(100, 22),
(101, 22),
(102, 22),
(103, 22),
(104, 22),
(6, 23),
(7, 23),
(8, 23),
(9, 23),
(10, 23),
(11, 23),
(12, 23),
(13, 23),
(14, 23),
(15, 23),
(16, 23),
(17, 23),
(18, 23),
(19, 23),
(20, 23),
(21, 23),
(22, 23),
(23, 23),
(24, 23),
(25, 23),
(26, 23),
(27, 23),
(28, 23),
(29, 23),
(30, 23),
(31, 23),
(32, 23),
(33, 23),
(34, 23),
(35, 23),
(36, 23),
(37, 23),
(38, 23),
(39, 23),
(40, 23),
(41, 23),
(42, 23),
(43, 23),
(44, 23),
(45, 23),
(46, 23),
(47, 23),
(48, 23),
(49, 23),
(50, 23),
(51, 23),
(52, 23),
(53, 23),
(54, 23),
(55, 23),
(56, 23),
(57, 23),
(58, 23),
(59, 23),
(61, 23),
(62, 23),
(64, 23),
(65, 23),
(66, 23),
(67, 23),
(68, 23),
(69, 23),
(70, 23),
(73, 23),
(74, 23),
(75, 23),
(76, 23),
(77, 23),
(78, 23),
(79, 23),
(80, 23),
(81, 23),
(82, 23),
(83, 23),
(84, 23),
(85, 23),
(86, 23),
(87, 23),
(88, 23),
(89, 23),
(90, 23),
(91, 23),
(92, 23),
(93, 23),
(94, 23),
(95, 23),
(96, 23),
(97, 23),
(98, 23),
(99, 23),
(100, 23),
(101, 23),
(102, 23),
(103, 23),
(104, 23);

-- --------------------------------------------------------

--
-- Table structure for table `ropas`
--

CREATE TABLE `ropas` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `year` year NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ropa_details`
--

CREATE TABLE `ropa_details` (
  `id` bigint UNSIGNED NOT NULL,
  `ropa_id` bigint UNSIGNED DEFAULT NULL,
  `record_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activity_name` text COLLATE utf8mb4_unicode_ci,
  `data_controller` text COLLATE utf8mb4_unicode_ci,
  `data_processor` text COLLATE utf8mb4_unicode_ci,
  `purpose_of_processing` text COLLATE utf8mb4_unicode_ci,
  `category_of_data_subject` text COLLATE utf8mb4_unicode_ci,
  `personal_data_categories` text COLLATE utf8mb4_unicode_ci,
  `retention_period` text COLLATE utf8mb4_unicode_ci,
  `security_measures` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--

CREATE TABLE `tenants` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo_cloudinary_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subdomain` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modules` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mail_driver` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_host` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_port` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_encryption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_from_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `master_user_id` bigint UNSIGNED DEFAULT NULL,
  `master_role_id` bigint UNSIGNED DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tenants`
--

INSERT INTO `tenants` (`id`, `tenant_name`, `short_name`, `logo`, `logo_cloudinary_id`, `address`, `website`, `subdomain`, `modules`, `mail_driver`, `mail_host`, `mail_port`, `mail_encryption`, `mail_username`, `mail_password`, `mail_from_address`, `master_user_id`, `master_role_id`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'StarWarz', 'STAR', '', '', 'dELHI', 'abc.com', '', '1,12,17,25,31,41,61,69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 2, NULL, NULL, '2024-08-02 18:59:22', '2024-10-11 09:49:32'),
(2, 'Demo.Tenant', 'DEMO', 'tenants/2/logos/tree-XqVq9-1725727768.jpg', '', 'N.Delhi', 'www.DemoTenant.com', '', '1,12,17,25,31,41,61,69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, 4, NULL, NULL, '2024-09-07 11:19:28', '2024-10-11 09:49:25'),
(3, 'Test.Tenant', 'TEST', 'tenants/3/logos/tree-oRIwB-1726171531.jpg', '', '105, Blore', 'www.testtenant.com', '', '1,12,17,25,31,41,61,69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, 5, NULL, NULL, '2024-09-12 14:35:31', '2024-10-09 00:20:54'),
(4, 'ABC Enterprise', 'ABCE', 'tenants/4/logos/tree-1pkwY-1726330322.jpg', '', '123, Banglore', 'www.ABC.Com', '', '1,12,17,25,31,41,61,69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, 6, NULL, NULL, '2024-09-14 10:42:02', '2024-10-11 09:49:19'),
(6, 'Alliance Pro IT', 'APIT', 'tenants/6/logos/APLogo-yYqtX-1727177633.jpg', '', 'Raheza, HiTec City', 'www.allianceproit.com', '', '1,12,17,25,31,41,61,69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 17, 9, NULL, NULL, '2024-09-24 06:03:53', '2024-10-11 09:49:10'),
(7, 'mohan', 'DASH', 'tenants/7/logos/WhatsApp Image 2024-09-16 at 9.23.35 PM-Ewocp-1727258739.jpeg', '', 'Hyderabad', 'www.info.com', '', '1,12,17,25,31,41,61,69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 18, 10, NULL, NULL, '2024-09-25 04:35:39', '2024-10-11 09:49:06'),
(8, 'wipro', 'TYUI', 'tenants/8/logos/WhatsApp Image 2024-09-16 at 9.23.35 PM-9MCae-1727259171.jpeg', '', 'hyd', 'www.wipro.com', '', '1,12,17,25,31,41,61,69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 19, 11, NULL, NULL, '2024-09-25 04:42:51', '2024-10-11 09:49:01'),
(10, 'fanta', 'FANT', 'tenants/10/logos/WhatsApp Image 2024-09-16 at 9.23.35 PM-iNeLI-1728906410.jpeg', '', 'madhapur', 'www.fanta.com', '', '1,12,17,25,31,41,61,69', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 43, 22, NULL, NULL, '2024-10-14 06:16:50', '2024-10-14 06:16:50');

-- --------------------------------------------------------

--
-- Table structure for table `test_cron_logs`
--

CREATE TABLE `test_cron_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `log_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `emails` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `threats`
--

CREATE TABLE `threats` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `year` year NOT NULL,
  `is_final` tinyint NOT NULL DEFAULT '0',
  `approved_by` bigint UNSIGNED DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `threat_definations`
--

CREATE TABLE `threat_definations` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `year` year NOT NULL,
  `is_final` tinyint NOT NULL DEFAULT '0',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `threat_defination_details`
--

CREATE TABLE `threat_defination_details` (
  `id` bigint UNSIGNED NOT NULL,
  `threat_defination_id` bigint UNSIGNED DEFAULT NULL,
  `threat_asset_id` bigint UNSIGNED DEFAULT NULL,
  `threat_profile_id` bigint UNSIGNED DEFAULT NULL,
  `reference_ids` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `threat_rating` tinyint NOT NULL,
  `confidentiality` tinyint NOT NULL,
  `integrity` tinyint NOT NULL,
  `availability` tinyint NOT NULL,
  `specific_vulnerabilities` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `required_control` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `control_strength` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `control_reference` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `vulnerability_rating` tinyint NOT NULL,
  `severity_rating` tinyint NOT NULL,
  `likelihood_rating` tinyint NOT NULL,
  `impact_rating` tinyint NOT NULL,
  `risk_value` decimal(10,2) NOT NULL,
  `risk_rating` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `threat_id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `threat_profiles`
--

CREATE TABLE `threat_profiles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `threat_id` bigint UNSIGNED DEFAULT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `asset_owner` bigint UNSIGNED DEFAULT NULL,
  `asset_status` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `row_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'column',
  `rating` smallint DEFAULT NULL,
  `yes_count` int NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `threat_profile_options`
--

CREATE TABLE `threat_profile_options` (
  `id` bigint UNSIGNED NOT NULL,
  `threat_asset_id` bigint UNSIGNED DEFAULT NULL,
  `threat_profile_id` bigint UNSIGNED DEFAULT NULL,
  `option` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tia_risks`
--

CREATE TABLE `tia_risks` (
  `id` bigint UNSIGNED NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `year` year NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tia_risk_details`
--

CREATE TABLE `tia_risk_details` (
  `id` bigint UNSIGNED NOT NULL,
  `tia_risk_id` bigint UNSIGNED DEFAULT NULL,
  `reference_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `description_of_data_transfer` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_organization` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `data_categories_shared` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose_of_sharing` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `notification_procedures` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `destruction_request_procedures` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `middle_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `emp_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `profile_photo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user.jpg',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department_id` bigint UNSIGNED DEFAULT NULL,
  `status` tinyint NOT NULL,
  `verification_code` varchar(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `first_name`, `middle_name`, `last_name`, `emp_id`, `user_type`, `tenant_id`, `username`, `email`, `profile_photo`, `email_verified_at`, `password`, `department_id`, `status`, `verification_code`, `remember_token`, `last_login`, `created_at`, `updated_at`, `created_by`, `updated_by`, `deleted_at`) VALUES
(1, 'Super Admin', 'Super', '', 'Admin', NULL, 'super', NULL, 'superadmin', 'super@yopmail.com', 'user.jpg', NULL, '$2y$12$ihybbYez1HhbMt.4YI3ofuM6H5.PUZ6HUsUm1ABuRcULReoBGt31e', NULL, 1, '', NULL, '2024-09-22 14:07:58', '2024-09-22 03:07:58', '2024-09-22 03:07:58', NULL, NULL, NULL),
(2, 'Star Warz', 'Star', '', 'Warz', 'STAR0000', 'tenant_master', 1, 'STAR0001', 'SW-TM@yopmail.com', 'user.jpg', NULL, '$2y$12$ZuQZKi/Q6Xr/BFHCEPXlO.9cPzZDQzO60B0jT/4TMXL6uWFQUqmx.', 4, 1, '', NULL, '2024-09-22 14:07:58', '2024-09-22 03:07:58', '2024-09-22 03:07:58', 1, NULL, NULL),
(3, 'HOD-Tech', 'HOD', '', 'Tech', '100', 'tenant_user', 1, 'STAR0002', 'SW-TechHead@yopmail.com', 'user.jpg', NULL, '$2y$12$vr4g0KTgWnvJHdzMj8kjU.IM7EPq3.rxhrDaainUVgubODbqX1GSS', 4, 1, '', NULL, '2024-09-22 14:07:58', '2024-09-22 03:07:59', '2024-09-22 03:07:59', 1, NULL, NULL),
(4, 'SWDoc', 'SW', '', 'Doc', '101', 'tenant_user', 1, 'STAR0003', 'SWDocUploader@yopmail.com', 'user.jpg', NULL, '$2y$12$25l2lajj8AP5UGw0y9EcbuAxHmoFkZztILOkrr5/GzUKs1vZBWn7u', 4, 1, '', NULL, '2024-09-22 14:07:59', '2024-09-22 03:07:59', '2024-09-22 03:07:59', 1, NULL, NULL),
(5, 'SWDocReviewer', 'SWDoc', '', 'Reviewer', '102', 'tenant_user', 1, 'STAR0004', 'SWDOCReviwr@yopmail.com', 'user.jpg', NULL, '$2y$12$BU88JHGXMyTZxZW6AfJ/QOY3X7mDPZUrNaYasSkjZjJs0RE6W5S/y', 4, 1, '', NULL, '2024-09-22 14:07:59', '2024-09-22 03:07:59', '2024-09-22 03:07:59', 1, NULL, NULL),
(6, 'SWDocAprvr', 'SWDoc', '', 'Aprvr', '103', 'tenant_user', 1, 'STAR0005', 'SWDocAprvr@yopmail.com', 'user.jpg', NULL, '$2y$12$SToAiBfQE8ehyy9iKaEUHerIJTuBabk6fdBiWrxwOW80bb4gZVA9q', 4, 1, '', NULL, '2024-09-22 14:07:59', '2024-09-22 03:07:59', '2024-09-22 03:07:59', 1, NULL, NULL),
(7, 'SWDocOwner', 'SWDoc', '', 'Owner', '104', 'tenant_user', 1, 'STAR0006', 'SWDocOwner@yopmail.com', 'user.jpg', NULL, '$2y$12$8Nrdxvl7x.f4Oe9ehIocu.ZXPJSalSOj9sBIGGW7WLpsgHcGnpcNW', 4, 1, '', NULL, '2024-09-22 14:07:59', '2024-09-22 03:07:59', '2024-09-22 03:07:59', 2, NULL, NULL),
(8, 'Demo Tenant', 'Demo', '', 'Tenant', 'Demo0000', 'tenant_master', 2, 'DEMO0001', 'Demotenant@yopmail.com', 'user.jpg', NULL, '$2y$12$.4hu7FfVRuWNiDC51fWc2uMvvT33IojBor8lMAGR88Zhwbwp/o49W', 10, 1, '', NULL, '2024-09-22 14:07:59', '2024-09-22 03:07:59', '2024-09-22 03:07:59', 1, NULL, NULL),
(9, 'Test Tenant', 'Test', '', 'Tenant', 'Test0000', 'tenant_master', 3, 'TEST0001', 'test.tenant@yopmail.com', 'user.jpg', NULL, '$2y$12$VOoYZEEojstBWU2iQTPa9usC5kOZDSmNqIYjNmRaty.DQzTpPdPTi', 19, 1, '', NULL, '2024-09-22 14:07:59', '2024-09-22 03:07:59', '2024-09-22 03:08:00', 1, NULL, NULL),
(10, 'Master ABCE', 'Master', '', 'ABCE', 'ABCE0000', 'tenant_master', 4, 'ABCE0001', 'Master.ABC@yopmail.com', 'user.jpg', NULL, '$2y$12$siHU9AKvcELq1DgGObcl3OWrd.Na3ruaCLgCoo73zrfXhN4WfbyLu', 33, 1, '', NULL, '2024-09-22 14:08:00', '2024-09-22 03:08:00', '2024-09-22 03:08:00', 1, NULL, NULL),
(17, 'APIT Mgr', 'APIT', '', 'Mgr', 'APIT0000', 'tenant_master', 6, 'APIT0001', 'Sowmya.v@allianceproit.com', 'user.jpg', NULL, '$2y$12$ASsV2xaDrtWavntJVtvg1eZ9xHNL..kE3JwpV2C/XiILhi3eKDJaq', 46, 1, '', NULL, NULL, '2024-09-24 06:03:53', '2024-10-01 07:18:52', 1, NULL, NULL),
(18, 'shhubhu huaa rajuio', 'shhubhu', 'huaa', 'rajuio', 'dash0000', 'tenant_master', 7, 'DASH0001', 'mayanksingh.R@allianceproit.com', 'user.jpg', NULL, '', 48, 1, '', NULL, NULL, '2024-09-25 04:35:39', '2024-10-02 23:31:20', 1, NULL, NULL),
(19, 'srini srini srini', 'srini', 'srini', 'srini', 'tyui0000', 'tenant_master', 8, 'TYUI0001', 'grc@allianceproit.com', 'user.jpg', NULL, '', 56, 1, '', NULL, NULL, '2024-09-25 04:42:51', '2024-09-28 04:18:01', 1, NULL, NULL),
(29, 'akhil sai sai', 'akhil', 'sai', 'sai', '12345', 'tenant_user', 8, 'TYUI0002', 'akhilsaiakhi278@gmail.com', 'user.jpg', NULL, '$2y$12$kyMSIDUz8ADmxGesv/dgFeDfts4qyE6lsjOgxo80Iqg8BReFR1zHy', 56, 1, '', NULL, NULL, '2024-09-28 06:51:08', '2024-09-28 06:51:35', 19, NULL, NULL),
(32, 'lavanya lav nya', 'lavanya', 'lav', 'nya', '87766', 'tenant_user', 8, 'TYUI0005', 'lavanya.n@allianceproit.com', 'user.jpg', NULL, '$2y$12$7QexEJY3xcBFJqYskRyiJOgivezj/D4czjiwd6mIzZUqrzuX0zKZC', 56, 1, '', NULL, NULL, '2024-09-28 07:07:10', '2024-09-28 07:09:53', 19, NULL, NULL),
(34, 'IT Domain', 'IT', '', 'Domain', 'EMP-IT100', 'tenant_user', 1, 'STAR0007', 'it1@yopmail.com', 'user.jpg', NULL, '', 4, 1, '', NULL, NULL, '2024-09-29 03:37:01', '2024-09-29 03:37:01', NULL, NULL, NULL),
(35, 'HR Domain', 'HR', '', 'Domain', 'EMP-IT101', 'tenant_user', 1, 'STAR0008', 'hr1@yopmail.com', 'user.jpg', NULL, '', 1, 1, '', NULL, NULL, '2024-09-29 03:37:01', '2024-09-29 03:37:01', NULL, NULL, NULL),
(39, 'Rohit Ram', 'Rohit', '', 'Ram', '4455', 'tenant_user', 8, 'TYUI0007', 'rohitpasala7@gmail.com', 'user.jpg', NULL, '$2y$12$tpZZtIcuDE9abZj/xdSro.ya5rOG1Cank5okN5UZbD3orzNnrVkh2', 59, 1, '', NULL, NULL, '2024-10-03 03:27:41', '2024-10-03 03:32:21', 32, NULL, NULL),
(43, 'mayank singh rajput', 'mayank', 'singh', 'rajput', 'fant0000', 'tenant_master', 10, 'FANT0001', 'matrixallice@gmail.com', 'user.jpg', NULL, '$2y$12$3wpqiae8sO94Yf35cJuHw.Is7NS3.9D23sAk1oXo4p104lVZtMEpC', 88, 1, '', NULL, NULL, '2024-10-14 06:16:50', '2024-10-14 06:18:43', 1, NULL, NULL),
(44, 'sowmya sowmya som', 'sowmya', 'sowmya', 'som', '7899', 'tenant_user', 10, 'FANT0002', 'v.sowmya9151@gmail.com', 'user.jpg', NULL, '$2y$12$h0qEd6HFKT/4Mlue50RTP.OXznBZHoKwmt8KOPVnbNqEzMtcbfRHO', 88, 1, '', NULL, NULL, '2024-10-14 06:20:16', '2024-10-14 06:20:48', 43, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_groups`
--

CREATE TABLE `user_groups` (
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `group_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_groups`
--

INSERT INTO `user_groups` (`user_id`, `group_id`) VALUES
(11, 1),
(13, 1),
(14, 1),
(15, 1),
(19, 2),
(29, 3),
(31, 3),
(32, 3),
(39, 3),
(29, 4),
(31, 4),
(32, 4),
(39, 4);

-- --------------------------------------------------------

--
-- Table structure for table `user_notifications`
--

CREATE TABLE `user_notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `document_id` bigint UNSIGNED DEFAULT NULL,
  `notification_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `redirect_uri` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiry_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `app_masters`
--
ALTER TABLE `app_masters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bias`
--
ALTER TABLE `bias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bias_tenant_id_index` (`tenant_id`),
  ADD KEY `bias_created_by_index` (`created_by`),
  ADD KEY `bias_updated_by_index` (`updated_by`);

--
-- Indexes for table `bia_ratings`
--
ALTER TABLE `bia_ratings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bia_ratings_bia_id_index` (`bia_id`),
  ADD KEY `bia_ratings_threat_asset_id_index` (`threat_asset_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categories_tenant_id_index` (`tenant_id`),
  ADD KEY `categories_created_by_index` (`created_by`),
  ADD KEY `categories_updated_by_index` (`updated_by`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `departments_tenant_id_index` (`tenant_id`),
  ADD KEY `departments_hod_index` (`hod`),
  ADD KEY `departments_created_by_index` (`created_by`),
  ADD KEY `departments_updated_by_index` (`updated_by`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `documents_tenant_id_index` (`tenant_id`),
  ADD KEY `documents_document_id_index` (`document_id`),
  ADD KEY `documents_version_index` (`version`),
  ADD KEY `documents_category_id_index` (`category_id`),
  ADD KEY `documents_uploader_index` (`uploader`),
  ADD KEY `documents_hod_index` (`hod`),
  ADD KEY `documents_owner_index` (`owner`),
  ADD KEY `documents_owner_department_id_index` (`owner_department_id`),
  ADD KEY `documents_reviewer_index` (`reviewer`),
  ADD KEY `documents_approver_index` (`approver`),
  ADD KEY `documents_rejected_by_index` (`rejected_by`),
  ADD KEY `documents_current_stage_index` (`current_stage`),
  ADD KEY `documents_current_status_index` (`current_status`),
  ADD KEY `documents_created_by_index` (`created_by`),
  ADD KEY `documents_updated_by_index` (`updated_by`);

--
-- Indexes for table `document_departments`
--
ALTER TABLE `document_departments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_departments_document_id_index` (`document_id`),
  ADD KEY `document_departments_department_id_index` (`department_id`);

--
-- Indexes for table `document_groups`
--
ALTER TABLE `document_groups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_groups_document_id_index` (`document_id`),
  ADD KEY `document_groups_group_id_index` (`group_id`);

--
-- Indexes for table `document_histories`
--
ALTER TABLE `document_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_histories_document_id_index` (`document_id`),
  ADD KEY `document_histories_user_id_index` (`user_id`),
  ADD KEY `document_histories_created_by_index` (`created_by`);

--
-- Indexes for table `document_users`
--
ALTER TABLE `document_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_users_document_id_index` (`document_id`),
  ADD KEY `document_users_user_id_index` (`user_id`);

--
-- Indexes for table `document_versions`
--
ALTER TABLE `document_versions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_versions_document_id_index` (`document_id`),
  ADD KEY `document_versions_created_by_index` (`created_by`);

--
-- Indexes for table `dpia_questions`
--
ALTER TABLE `dpia_questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dpia_risks`
--
ALTER TABLE `dpia_risks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dpia_risks_tenant_id_index` (`tenant_id`),
  ADD KEY `dpia_risks_created_by_index` (`created_by`);

--
-- Indexes for table `dpia_risk_details`
--
ALTER TABLE `dpia_risk_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dpia_risk_details_dpia_risk_id_index` (`dpia_risk_id`),
  ADD KEY `dpia_risk_details_dpia_question_id_index` (`dpia_question_id`);

--
-- Indexes for table `dsars`
--
ALTER TABLE `dsars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dsars_tenant_id_index` (`tenant_id`),
  ADD KEY `dsars_department_id_index` (`department_id`),
  ADD KEY `dsars_assigned_to_index` (`assigned_to`),
  ADD KEY `dsars_created_by_index` (`created_by`),
  ADD KEY `dsars_updated_by_index` (`updated_by`);

--
-- Indexes for table `email_templates`
--
ALTER TABLE `email_templates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email_templates_tenant_id_index` (`tenant_id`),
  ADD KEY `email_templates_created_by_index` (`created_by`),
  ADD KEY `email_templates_updated_by_index` (`updated_by`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `groups_tenant_id_index` (`tenant_id`),
  ADD KEY `groups_created_by_index` (`created_by`),
  ADD KEY `groups_updated_by_index` (`updated_by`);

--
-- Indexes for table `internal_audit_controls`
--
ALTER TABLE `internal_audit_controls`
  ADD PRIMARY KEY (`id`),
  ADD KEY `internal_audit_controls_internal_audit_report_id_index` (`internal_audit_report_id`);

--
-- Indexes for table `internal_audit_departments`
--
ALTER TABLE `internal_audit_departments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `internal_audit_departments_internal_audit_report_id_index` (`internal_audit_report_id`),
  ADD KEY `internal_audit_departments_department_id_index` (`department_id`);

--
-- Indexes for table `internal_audit_reports`
--
ALTER TABLE `internal_audit_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `internal_audit_reports_tenant_id_index` (`tenant_id`),
  ADD KEY `internal_audit_reports_department_ownership_index` (`department_ownership`),
  ADD KEY `internal_audit_reports_created_by_index` (`created_by`),
  ADD KEY `internal_audit_reports_updated_by_index` (`updated_by`);

--
-- Indexes for table `iso_mrrs`
--
ALTER TABLE `iso_mrrs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `iso_mrrs_tenant_id_index` (`tenant_id`),
  ADD KEY `iso_mrrs_created_by_index` (`created_by`),
  ADD KEY `iso_mrrs_updated_by_index` (`updated_by`);

--
-- Indexes for table `iso_mrr_periodics`
--
ALTER TABLE `iso_mrr_periodics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `iso_mrr_periodics_iso_mrr_id_index` (`iso_mrr_id`);

--
-- Indexes for table `iso_mrr_users`
--
ALTER TABLE `iso_mrr_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `iso_mrr_users_iso_mrr_id_index` (`iso_mrr_id`),
  ADD KEY `iso_mrr_users_user_id_index` (`user_id`);

--
-- Indexes for table `iso_soas`
--
ALTER TABLE `iso_soas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `iso_soas_tenant_id_index` (`tenant_id`),
  ADD KEY `iso_soas_created_by_index` (`created_by`),
  ADD KEY `iso_soas_updated_by_index` (`updated_by`);

--
-- Indexes for table `iso_soa_details`
--
ALTER TABLE `iso_soa_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `iso_soa_details_iso_soa_id_index` (`iso_soa_id`);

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
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `media_medially_type_medially_id_index` (`medially_type`,`medially_id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_items_parent_id_index` (`parent_id`);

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
-- Indexes for table `pbds`
--
ALTER TABLE `pbds`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pbds_tenant_id_index` (`tenant_id`),
  ADD KEY `pbds_department_id_index` (`department_id`),
  ADD KEY `pbds_assigned_to_index` (`assigned_to`),
  ADD KEY `pbds_created_by_index` (`created_by`),
  ADD KEY `pbds_updated_by_index` (`updated_by`);

--
-- Indexes for table `pbd_details`
--
ALTER TABLE `pbd_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pbd_details_pbd_id_index` (`pbd_id`);

--
-- Indexes for table `pbd_detail_notes`
--
ALTER TABLE `pbd_detail_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pbd_detail_notes_pbd_detail_id_index` (`pbd_detail_id`),
  ADD KEY `pbd_detail_notes_user_id_index` (`user_id`);

--
-- Indexes for table `pbd_users`
--
ALTER TABLE `pbd_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pbd_users_pbd_id_index` (`pbd_id`),
  ADD KEY `pbd_users_tenant_id_index` (`tenant_id`),
  ADD KEY `pbd_users_user_id_index` (`user_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `rating_details`
--
ALTER TABLE `rating_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `references`
--
ALTER TABLE `references`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `request_demos`
--
ALTER TABLE `request_demos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `risk_registers`
--
ALTER TABLE `risk_registers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `risk_registers_tenant_id_index` (`tenant_id`),
  ADD KEY `risk_registers_created_by_index` (`created_by`),
  ADD KEY `risk_registers_updated_by_index` (`updated_by`);

--
-- Indexes for table `risk_register_details`
--
ALTER TABLE `risk_register_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `risk_register_details_risk_register_id_index` (`risk_register_id`),
  ADD KEY `risk_register_details_threat_defination_detail_id_index` (`threat_defination_detail_id`),
  ADD KEY `risk_register_details_risk_id_index` (`risk_id`),
  ADD KEY `risk_register_details_risk_owner_index` (`risk_owner`),
  ADD KEY `risk_register_details_additional_control_owner_index` (`additional_control_owner`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`),
  ADD KEY `roles_tenant_id_index` (`tenant_id`),
  ADD KEY `roles_created_by_index` (`created_by`),
  ADD KEY `roles_updated_by_index` (`updated_by`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `ropas`
--
ALTER TABLE `ropas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ropas_tenant_id_index` (`tenant_id`),
  ADD KEY `ropas_created_by_index` (`created_by`),
  ADD KEY `ropas_updated_by_index` (`updated_by`);

--
-- Indexes for table `ropa_details`
--
ALTER TABLE `ropa_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ropa_details_ropa_id_index` (`ropa_id`);

--
-- Indexes for table `tenants`
--
ALTER TABLE `tenants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tenants_master_user_id_index` (`master_user_id`),
  ADD KEY `tenants_master_role_id_index` (`master_role_id`),
  ADD KEY `tenants_created_by_index` (`created_by`),
  ADD KEY `tenants_updated_by_index` (`updated_by`);

--
-- Indexes for table `test_cron_logs`
--
ALTER TABLE `test_cron_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `threats`
--
ALTER TABLE `threats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `threats_tenant_id_index` (`tenant_id`),
  ADD KEY `threats_year_index` (`year`),
  ADD KEY `threats_approved_by_index` (`approved_by`),
  ADD KEY `threats_created_by_index` (`created_by`),
  ADD KEY `threats_updated_by_index` (`updated_by`);

--
-- Indexes for table `threat_definations`
--
ALTER TABLE `threat_definations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `threat_definations_tenant_id_index` (`tenant_id`),
  ADD KEY `threat_definations_created_by_index` (`created_by`),
  ADD KEY `threat_definations_updated_by_index` (`updated_by`);

--
-- Indexes for table `threat_defination_details`
--
ALTER TABLE `threat_defination_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `threat_defination_details_threat_defination_id_index` (`threat_defination_id`),
  ADD KEY `threat_defination_details_threat_asset_id_index` (`threat_asset_id`),
  ADD KEY `threat_defination_details_threat_profile_id_index` (`threat_profile_id`),
  ADD KEY `threat_defination_details_threat_id_index` (`threat_id`);

--
-- Indexes for table `threat_profiles`
--
ALTER TABLE `threat_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `threat_profiles_threat_id_index` (`threat_id`),
  ADD KEY `threat_profiles_asset_owner_index` (`asset_owner`),
  ADD KEY `threat_profiles_created_by_index` (`created_by`),
  ADD KEY `threat_profiles_updated_by_index` (`updated_by`),
  ADD KEY `threat_profiles_parent_id_index` (`parent_id`);

--
-- Indexes for table `threat_profile_options`
--
ALTER TABLE `threat_profile_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `threat_profile_options_threat_asset_id_index` (`threat_asset_id`),
  ADD KEY `threat_profile_options_threat_profile_id_index` (`threat_profile_id`),
  ADD KEY `threat_profile_options_created_by_index` (`created_by`),
  ADD KEY `threat_profile_options_updated_by_index` (`updated_by`);

--
-- Indexes for table `tia_risks`
--
ALTER TABLE `tia_risks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tia_risks_tenant_id_index` (`tenant_id`),
  ADD KEY `tia_risks_created_by_index` (`created_by`);

--
-- Indexes for table `tia_risk_details`
--
ALTER TABLE `tia_risk_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tia_risk_details_tia_risk_id_index` (`tia_risk_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD KEY `users_tenant_id_index` (`tenant_id`),
  ADD KEY `users_created_by_index` (`created_by`),
  ADD KEY `users_updated_by_index` (`updated_by`),
  ADD KEY `users_department_id_index` (`department_id`);

--
-- Indexes for table `user_groups`
--
ALTER TABLE `user_groups`
  ADD KEY `user_groups_user_id_index` (`user_id`),
  ADD KEY `user_groups_group_id_index` (`group_id`);

--
-- Indexes for table `user_notifications`
--
ALTER TABLE `user_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_notifications_user_id_index` (`user_id`),
  ADD KEY `user_notifications_document_id_index` (`document_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `app_masters`
--
ALTER TABLE `app_masters`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `bias`
--
ALTER TABLE `bias`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bia_ratings`
--
ALTER TABLE `bia_ratings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `document_departments`
--
ALTER TABLE `document_departments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `document_groups`
--
ALTER TABLE `document_groups`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `document_histories`
--
ALTER TABLE `document_histories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `document_users`
--
ALTER TABLE `document_users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `document_versions`
--
ALTER TABLE `document_versions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dpia_questions`
--
ALTER TABLE `dpia_questions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `dpia_risks`
--
ALTER TABLE `dpia_risks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dpia_risk_details`
--
ALTER TABLE `dpia_risk_details`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dsars`
--
ALTER TABLE `dsars`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_templates`
--
ALTER TABLE `email_templates`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `groups`
--
ALTER TABLE `groups`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `internal_audit_controls`
--
ALTER TABLE `internal_audit_controls`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `internal_audit_departments`
--
ALTER TABLE `internal_audit_departments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `internal_audit_reports`
--
ALTER TABLE `internal_audit_reports`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `iso_mrrs`
--
ALTER TABLE `iso_mrrs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `iso_mrr_periodics`
--
ALTER TABLE `iso_mrr_periodics`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `iso_mrr_users`
--
ALTER TABLE `iso_mrr_users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `iso_soas`
--
ALTER TABLE `iso_soas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `iso_soa_details`
--
ALTER TABLE `iso_soa_details`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `pbds`
--
ALTER TABLE `pbds`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pbd_details`
--
ALTER TABLE `pbd_details`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pbd_detail_notes`
--
ALTER TABLE `pbd_detail_notes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pbd_users`
--
ALTER TABLE `pbd_users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rating_details`
--
ALTER TABLE `rating_details`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `references`
--
ALTER TABLE `references`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `request_demos`
--
ALTER TABLE `request_demos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `risk_registers`
--
ALTER TABLE `risk_registers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `risk_register_details`
--
ALTER TABLE `risk_register_details`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `ropas`
--
ALTER TABLE `ropas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ropa_details`
--
ALTER TABLE `ropa_details`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tenants`
--
ALTER TABLE `tenants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `test_cron_logs`
--
ALTER TABLE `test_cron_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `threats`
--
ALTER TABLE `threats`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `threat_definations`
--
ALTER TABLE `threat_definations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `threat_defination_details`
--
ALTER TABLE `threat_defination_details`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `threat_profiles`
--
ALTER TABLE `threat_profiles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `threat_profile_options`
--
ALTER TABLE `threat_profile_options`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tia_risks`
--
ALTER TABLE `tia_risks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tia_risk_details`
--
ALTER TABLE `tia_risk_details`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `user_notifications`
--
ALTER TABLE `user_notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bias`
--
ALTER TABLE `bias`
  ADD CONSTRAINT `bias_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bias_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bias_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bia_ratings`
--
ALTER TABLE `bia_ratings`
  ADD CONSTRAINT `bia_ratings_bia_id_foreign` FOREIGN KEY (`bia_id`) REFERENCES `bias` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bia_ratings_threat_asset_id_foreign` FOREIGN KEY (`threat_asset_id`) REFERENCES `threat_profiles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `categories_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `categories_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `departments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `departments_hod_foreign` FOREIGN KEY (`hod`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `departments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `departments_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_approver_foreign` FOREIGN KEY (`approver`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_hod_foreign` FOREIGN KEY (`hod`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_owner_department_id_foreign` FOREIGN KEY (`owner_department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_owner_foreign` FOREIGN KEY (`owner`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_rejected_by_foreign` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_reviewer_foreign` FOREIGN KEY (`reviewer`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_uploader_foreign` FOREIGN KEY (`uploader`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `document_departments`
--
ALTER TABLE `document_departments`
  ADD CONSTRAINT `document_departments_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `document_departments_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `document_groups`
--
ALTER TABLE `document_groups`
  ADD CONSTRAINT `document_groups_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `document_groups_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `document_histories`
--
ALTER TABLE `document_histories`
  ADD CONSTRAINT `document_histories_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `document_histories_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `document_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `document_users`
--
ALTER TABLE `document_users`
  ADD CONSTRAINT `document_users_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `document_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `document_versions`
--
ALTER TABLE `document_versions`
  ADD CONSTRAINT `document_versions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `document_versions_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `dpia_risks`
--
ALTER TABLE `dpia_risks`
  ADD CONSTRAINT `dpia_risks_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `dpia_risks_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `dpia_risk_details`
--
ALTER TABLE `dpia_risk_details`
  ADD CONSTRAINT `dpia_risk_details_dpia_question_id_foreign` FOREIGN KEY (`dpia_question_id`) REFERENCES `dpia_questions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `dpia_risk_details_dpia_risk_id_foreign` FOREIGN KEY (`dpia_risk_id`) REFERENCES `dpia_risks` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `dsars`
--
ALTER TABLE `dsars`
  ADD CONSTRAINT `dsars_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `dsars_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `dsars_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `dsars_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `dsars_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `email_templates`
--
ALTER TABLE `email_templates`
  ADD CONSTRAINT `email_templates_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `email_templates_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `email_templates_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `groups`
--
ALTER TABLE `groups`
  ADD CONSTRAINT `groups_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `groups_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `groups_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `internal_audit_controls`
--
ALTER TABLE `internal_audit_controls`
  ADD CONSTRAINT `internal_audit_controls_internal_audit_report_id_foreign` FOREIGN KEY (`internal_audit_report_id`) REFERENCES `internal_audit_reports` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `internal_audit_departments`
--
ALTER TABLE `internal_audit_departments`
  ADD CONSTRAINT `internal_audit_departments_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `internal_audit_departments_internal_audit_report_id_foreign` FOREIGN KEY (`internal_audit_report_id`) REFERENCES `internal_audit_reports` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `internal_audit_reports`
--
ALTER TABLE `internal_audit_reports`
  ADD CONSTRAINT `internal_audit_reports_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `internal_audit_reports_department_ownership_foreign` FOREIGN KEY (`department_ownership`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `internal_audit_reports_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `internal_audit_reports_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `iso_mrrs`
--
ALTER TABLE `iso_mrrs`
  ADD CONSTRAINT `iso_mrrs_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `iso_mrrs_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `iso_mrrs_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `iso_mrr_periodics`
--
ALTER TABLE `iso_mrr_periodics`
  ADD CONSTRAINT `iso_mrr_periodics_iso_mrr_id_foreign` FOREIGN KEY (`iso_mrr_id`) REFERENCES `iso_mrrs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `iso_mrr_users`
--
ALTER TABLE `iso_mrr_users`
  ADD CONSTRAINT `iso_mrr_users_iso_mrr_id_foreign` FOREIGN KEY (`iso_mrr_id`) REFERENCES `iso_mrrs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `iso_mrr_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `iso_soas`
--
ALTER TABLE `iso_soas`
  ADD CONSTRAINT `iso_soas_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `iso_soas_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `iso_soas_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `iso_soa_details`
--
ALTER TABLE `iso_soa_details`
  ADD CONSTRAINT `iso_soa_details_iso_soa_id_foreign` FOREIGN KEY (`iso_soa_id`) REFERENCES `iso_soas` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `pbds`
--
ALTER TABLE `pbds`
  ADD CONSTRAINT `pbds_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pbds_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pbds_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pbds_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pbds_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pbd_details`
--
ALTER TABLE `pbd_details`
  ADD CONSTRAINT `pbd_details_pbd_id_foreign` FOREIGN KEY (`pbd_id`) REFERENCES `pbds` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pbd_detail_notes`
--
ALTER TABLE `pbd_detail_notes`
  ADD CONSTRAINT `pbd_detail_notes_pbd_detail_id_foreign` FOREIGN KEY (`pbd_detail_id`) REFERENCES `pbd_details` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pbd_detail_notes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pbd_users`
--
ALTER TABLE `pbd_users`
  ADD CONSTRAINT `pbd_users_pbd_id_foreign` FOREIGN KEY (`pbd_id`) REFERENCES `pbds` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pbd_users_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pbd_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `risk_registers`
--
ALTER TABLE `risk_registers`
  ADD CONSTRAINT `risk_registers_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `risk_registers_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `risk_registers_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `risk_register_details`
--
ALTER TABLE `risk_register_details`
  ADD CONSTRAINT `risk_register_details_additional_control_owner_foreign` FOREIGN KEY (`additional_control_owner`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `risk_register_details_risk_owner_foreign` FOREIGN KEY (`risk_owner`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `risk_register_details_risk_register_id_foreign` FOREIGN KEY (`risk_register_id`) REFERENCES `risk_registers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `risk_register_details_threat_defination_detail_id_foreign` FOREIGN KEY (`threat_defination_detail_id`) REFERENCES `threat_defination_details` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `roles`
--
ALTER TABLE `roles`
  ADD CONSTRAINT `roles_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `roles_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `roles_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ropas`
--
ALTER TABLE `ropas`
  ADD CONSTRAINT `ropas_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ropas_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ropas_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ropa_details`
--
ALTER TABLE `ropa_details`
  ADD CONSTRAINT `ropa_details_ropa_id_foreign` FOREIGN KEY (`ropa_id`) REFERENCES `ropas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tenants`
--
ALTER TABLE `tenants`
  ADD CONSTRAINT `tenants_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tenants_master_role_id_foreign` FOREIGN KEY (`master_role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tenants_master_user_id_foreign` FOREIGN KEY (`master_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tenants_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `threats`
--
ALTER TABLE `threats`
  ADD CONSTRAINT `threats_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `threats_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `threats_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `threats_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `threat_definations`
--
ALTER TABLE `threat_definations`
  ADD CONSTRAINT `threat_definations_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `threat_definations_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `threat_definations_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `threat_defination_details`
--
ALTER TABLE `threat_defination_details`
  ADD CONSTRAINT `threat_defination_details_threat_asset_id_foreign` FOREIGN KEY (`threat_asset_id`) REFERENCES `threat_profiles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `threat_defination_details_threat_defination_id_foreign` FOREIGN KEY (`threat_defination_id`) REFERENCES `threat_definations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `threat_defination_details_threat_profile_id_foreign` FOREIGN KEY (`threat_profile_id`) REFERENCES `threat_profiles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `threat_profiles`
--
ALTER TABLE `threat_profiles`
  ADD CONSTRAINT `threat_profiles_asset_owner_foreign` FOREIGN KEY (`asset_owner`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `threat_profiles_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `threat_profiles_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `threat_profiles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `threat_profiles_threat_id_foreign` FOREIGN KEY (`threat_id`) REFERENCES `threats` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `threat_profiles_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `threat_profile_options`
--
ALTER TABLE `threat_profile_options`
  ADD CONSTRAINT `threat_profile_options_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `threat_profile_options_threat_asset_id_foreign` FOREIGN KEY (`threat_asset_id`) REFERENCES `threat_profiles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `threat_profile_options_threat_profile_id_foreign` FOREIGN KEY (`threat_profile_id`) REFERENCES `threat_profiles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `threat_profile_options_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tia_risks`
--
ALTER TABLE `tia_risks`
  ADD CONSTRAINT `tia_risks_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tia_risks_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tia_risk_details`
--
ALTER TABLE `tia_risk_details`
  ADD CONSTRAINT `tia_risk_details_tia_risk_id_foreign` FOREIGN KEY (`tia_risk_id`) REFERENCES `tia_risks` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `users_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `users_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `users_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_groups`
--
ALTER TABLE `user_groups`
  ADD CONSTRAINT `user_groups_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_groups_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_notifications`
--
ALTER TABLE `user_notifications`
  ADD CONSTRAINT `user_notifications_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
