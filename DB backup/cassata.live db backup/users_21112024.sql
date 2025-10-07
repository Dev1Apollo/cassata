-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 21, 2024 at 06:07 PM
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
-- Database: `cassatacloud_cassata`
--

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
(1, 'Cassata Super Administrator', 'Super', '', 'Admin', NULL, 'super', NULL, 'superadmin', 'super@yopmail.com', 'user.jpg', NULL, '$2y$10$dbNr7ZIniShOkJC8YmKMBeM8ep6HDHGBYFspCh/MZlMRjO4mPWXDO', NULL, 1, '', NULL, '2024-09-22 14:07:58', '2024-09-22 03:07:58', '2024-09-22 03:07:58', NULL, NULL, NULL),
(2, 'Star Warz', 'Star', '', 'Warz', 'STAR0000', 'tenant_master', 1, 'STAR0001', 'SW-TM@yopmail.com', 'user.jpg', NULL, '$2y$12$ZuQZKi/Q6Xr/BFHCEPXlO.9cPzZDQzO60B0jT/4TMXL6uWFQUqmx.', 4, 1, '', NULL, '2024-09-22 14:07:58', '2024-09-22 03:07:58', '2024-09-22 03:07:58', 1, NULL, NULL),
(3, 'HOD-Tech', 'HOD', '', 'Tech', '100', 'tenant_user', 1, 'STAR0002', 'SW-TechHead@yopmail.com', 'user.jpg', NULL, '$2y$12$vr4g0KTgWnvJHdzMj8kjU.IM7EPq3.rxhrDaainUVgubODbqX1GSS', 4, 1, '', NULL, '2024-09-22 14:07:58', '2024-09-22 03:07:59', '2024-09-22 03:07:59', 1, NULL, NULL),
(4, 'SWDoc', 'SW', '', 'Doc', '101', 'tenant_user', 1, 'STAR0003', 'SWDocUploader@yopmail.com', 'user.jpg', NULL, '$2y$12$25l2lajj8AP5UGw0y9EcbuAxHmoFkZztILOkrr5/GzUKs1vZBWn7u', 4, 1, '', NULL, '2024-09-22 14:07:59', '2024-09-22 03:07:59', '2024-09-22 03:07:59', 1, NULL, NULL),
(5, 'SWDocReviewer', 'SWDoc', '', 'Reviewer', '102', 'tenant_user', 1, 'STAR0004', 'SWDOCReviwr@yopmail.com', 'user.jpg', NULL, '$2y$12$BU88JHGXMyTZxZW6AfJ/QOY3X7mDPZUrNaYasSkjZjJs0RE6W5S/y', 4, 1, '', NULL, '2024-09-22 14:07:59', '2024-09-22 03:07:59', '2024-09-22 03:07:59', 1, NULL, NULL),
(6, 'SWDocAprvr', 'SWDoc', '', 'Aprvr', '103', 'tenant_user', 1, 'STAR0005', 'SWDocAprvr@yopmail.com', 'user.jpg', NULL, '$2y$12$SToAiBfQE8ehyy9iKaEUHerIJTuBabk6fdBiWrxwOW80bb4gZVA9q', 4, 1, '', NULL, '2024-09-22 14:07:59', '2024-09-22 03:07:59', '2024-09-22 03:07:59', 1, NULL, NULL),
(7, 'SWDocOwner', 'SWDoc', '', 'Owner', '104', 'tenant_user', 1, 'STAR0006', 'SWDocOwner@yopmail.com', 'user.jpg', NULL, '$2y$12$8Nrdxvl7x.f4Oe9ehIocu.ZXPJSalSOj9sBIGGW7WLpsgHcGnpcNW', 4, 1, '', NULL, '2024-09-22 14:07:59', '2024-09-22 03:07:59', '2024-09-22 03:07:59', 2, NULL, NULL),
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
(44, 'mayank singh rajput 2', 'mayank2', 'singh2', 'rajput2', 'fant0000', 'tenant_master', 10, 'FANT0003', 'matrixallice2@gmail.com', 'user.jpg', NULL, '$2y$12$3wpqiae8sO94Yf35cJuHw.Is7NS3.9D23sAk1oXo4p104lVZtMEpC', 88, 1, '', NULL, NULL, '2024-10-14 06:16:50', '2024-10-14 06:18:43', 1, NULL, NULL),
(45, 'sowmya sowmya som', 'sowmya', 'sowmya', 'som', '7899', 'tenant_user', 10, 'FANT0002', 'v.sowmya9151@gmail.com', 'user.jpg', NULL, '$2y$12$h0qEd6HFKT/4Mlue50RTP.OXznBZHoKwmt8KOPVnbNqEzMtcbfRHO', 88, 1, '', NULL, NULL, '2024-10-14 06:20:16', '2024-10-14 06:20:48', 43, NULL, NULL),
(46, 'Ricky Jha', 'Ricky Jha', '', 'superadmin', NULL, 'super', NULL, 'jricky', 'super2@yopmail.com', 'user.jpg', NULL, '$2y$10$.uShY7g.cTGpuZn8zVlCGe8f00tKg8g7.tm0fUzN34EAFeFBE4Q.q', NULL, 1, '', NULL, '2024-09-22 14:07:58', '2024-09-22 03:07:58', '2024-09-22 03:07:58', NULL, NULL, NULL),
(47, 'BVJ Srinivas', 'BVJ Srinivas', '', 'superadmin', NULL, 'super', NULL, 'bsrini', 'super3@yopmail.com', 'user.jpg', NULL, '$2y$10$djhIs6W81OiKBqUG1hmynepRj9jabi9wSGDWDmBW852xeKmrtz7.i', NULL, 1, '', NULL, '2024-09-22 14:07:58', '2024-09-22 03:07:58', '2024-09-22 03:07:58', NULL, NULL, NULL),
(48, 'mayank rajput', 'mayank', '', 'rajput', 'maya0000', 'tenant_master', 11, 'MAYA0001', 'mayank@yopmail.com', 'user.jpg', NULL, '$2y$12$2hwgDFwZFXMo5yB3wJ.NLeYA.eO..TcOs2/ne2W5m3Ijx5O2q98Iq', 94, 1, '', NULL, NULL, '2024-11-10 16:37:47', '2024-11-11 06:37:13', 1, 1, NULL),
(51, 'GXP Security', 'GXP', '', 'Security', 'GXPS0000', 'tenant_master', 13, 'GXPS0001', 'Georgeo.pulikkathara@outlook.com', 'user.jpg', NULL, '', 113, 1, '', NULL, NULL, '2024-11-11 06:23:11', '2024-11-11 06:24:43', 1, NULL, NULL),
(70, 'manish rajput', 'manish', '', 'rajput', '78900', 'tenant_user', 11, 'MAYA0002', 'manish@yopmail.com', 'user.jpg', NULL, '$2y$12$JPyN71pIFbsZ8IKMO1Gq2epp1XEDE9IdP.eq5j7rOwTuApp6Zebwy', 94, 1, '', NULL, NULL, '2024-11-18 06:16:42', '2024-11-18 06:18:22', 48, NULL, NULL),
(71, 'kamal singh', 'kamal', '', 'singh', '78965', 'tenant_user', 11, 'MAYA0003', 'kamal@yopmail.com', 'user.jpg', NULL, '$2y$12$AwEYnixhWp.Xa2qBiTKuOOzUUbgoKandXJCUzOaD/pCWvXfa8RlEe', 94, 1, '', NULL, NULL, '2024-11-18 06:21:41', '2024-11-18 06:23:30', 48, NULL, NULL),
(72, 'shivam singh', 'shivam', '', 'singh', '789899', 'tenant_user', 11, 'MAYA0004', 'shivam@yopmail.com', 'user.jpg', NULL, '', 131, 1, '', NULL, NULL, '2024-11-18 06:25:45', '2024-11-18 06:25:45', 48, NULL, NULL),
(73, 'atul gupta', 'atul', '', 'gupta', '765434', 'tenant_user', 11, 'MAYA0005', 'atul@yopmail.com', 'user.jpg', NULL, '', 131, 1, '', NULL, NULL, '2024-11-18 06:26:20', '2024-11-18 06:26:20', 48, NULL, NULL),
(74, 'vipin mishra', 'vipin', '', 'mishra', '78990', 'tenant_user', 11, 'MAYA0006', 'vipin@yopmail.com', 'user.jpg', NULL, '', 131, 1, '', NULL, NULL, '2024-11-18 06:26:47', '2024-11-18 06:26:47', 48, NULL, NULL),
(75, 'kushal singh', 'kushal', '', 'singh', '988725', 'tenant_user', 11, 'MAYA0007', 'kushal@yopmail.com', 'user.jpg', NULL, '', 131, 1, '', NULL, NULL, '2024-11-18 06:27:16', '2024-11-18 06:27:16', 48, NULL, NULL),
(76, 'aman singh', 'aman', '', 'singh', '766524', 'tenant_user', 11, 'MAYA0008', 'aman@yopmail.com', 'user.jpg', NULL, '', 131, 1, '', NULL, NULL, '2024-11-18 06:27:40', '2024-11-18 06:27:40', 48, NULL, NULL),
(77, 'vinay mishra', 'vinay', '', 'mishra', '905676', 'tenant_user', 11, 'MAYA0009', 'vinay@yopmail.com', 'user.jpg', NULL, '', 131, 1, '', NULL, NULL, '2024-11-18 06:28:22', '2024-11-18 06:28:22', 48, NULL, NULL),
(78, 'syed khan', 'syed', '', 'khan', '876145', 'tenant_user', 11, 'MAYA0010', 'syed@yopmail.com', 'user.jpg', NULL, '', 131, 1, '', NULL, NULL, '2024-11-18 06:29:13', '2024-11-18 06:29:13', 48, NULL, NULL),
(79, 'gautam yadav', 'gautam', '', 'yadav', '877612', 'tenant_user', 11, 'MAYA0011', 'gautam@yopmail.com', 'user.jpg', NULL, '', 131, 1, '', NULL, NULL, '2024-11-18 06:30:04', '2024-11-18 06:30:04', 48, NULL, NULL),
(80, 'imran quadri', 'imran', '', 'quadri', '098123', 'tenant_user', 11, 'MAYA0012', 'imran@yopmail.com', 'user.jpg', NULL, '', 94, 1, '', NULL, NULL, '2024-11-18 06:30:39', '2024-11-18 06:30:39', 48, NULL, NULL),
(81, 'ravi mishra', 'ravi', '', 'mishra', '900877', 'tenant_user', 11, 'MAYA0013', 'ravi@yupmail.com', 'user.jpg', NULL, '', 131, 1, '', NULL, NULL, '2024-11-18 06:31:11', '2024-11-18 06:31:11', 48, NULL, NULL),
(82, 'kishore yadav', 'kishore', '', 'yadav', '789345', 'tenant_user', 11, 'MAYA0014', 'kishore@yopmail.com', 'user.jpg', NULL, '', 131, 1, '', NULL, NULL, '2024-11-18 06:33:06', '2024-11-18 06:33:06', 48, NULL, NULL),
(83, 'gulam jaffer', 'gulam', '', 'jaffer', '765456', 'tenant_user', 11, 'MAYA0015', 'gulam@yopmail.com', 'user.jpg', NULL, '', 131, 1, '', NULL, NULL, '2024-11-18 06:33:40', '2024-11-18 06:33:40', 48, NULL, NULL),
(84, 'tom jerry', 'tom', '', 'jerry', '677765', 'tenant_user', 11, 'MAYA0016', 'tom@yopmail.com', 'user.jpg', NULL, '', 131, 1, '', NULL, NULL, '2024-11-18 06:34:14', '2024-11-18 06:34:14', 48, NULL, NULL),
(85, 'cam iston', 'cam', '', 'iston', 'campus', 'tenant_user', 11, 'MAYA0017', 'campus@yopmail.com', 'user.jpg', NULL, '', 131, 1, '', NULL, NULL, '2024-11-18 06:35:05', '2024-11-18 06:35:05', 48, NULL, NULL),
(86, 'rakesh singh', 'rakesh', '', 'singh', '871234', 'tenant_user', 11, 'MAYA0018', 'rakesh@yopmail.com', 'user.jpg', NULL, '', 131, 1, '', NULL, NULL, '2024-11-18 06:35:38', '2024-11-18 06:35:38', 48, NULL, NULL),
(87, 'manoj singh', 'manoj', '', 'singh', 'mohan', 'tenant_user', 11, 'MAYA0019', 'manoj@yupmail.com', 'user.jpg', NULL, '', 94, 1, '', NULL, NULL, '2024-11-18 06:36:17', '2024-11-18 06:36:17', 48, NULL, NULL),
(88, 'kailash kher', 'kailash', '', 'kher', '7890345', 'tenant_user', 11, 'MAYA0020', 'kher@yopmail.com', 'user.jpg', NULL, '', 131, 1, '', NULL, NULL, '2024-11-18 06:37:46', '2024-11-18 06:37:46', 48, NULL, NULL);

--
-- Indexes for dumped tables
--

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `users_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `users_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `users_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
