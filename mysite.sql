-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 02, 2026 at 11:46 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mysite`
--

-- --------------------------------------------------------

--
-- Table structure for table `contractor_agreements`
--

CREATE TABLE `contractor_agreements` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `contractor_name` varchar(255) DEFAULT NULL,
  `prepayment` decimal(10,2) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `payment_status` enum('pending','paid') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contractor_agreements`
--

INSERT INTO `contractor_agreements` (`id`, `user_id`, `company_name`, `contractor_name`, `prepayment`, `start_date`, `end_date`, `payment_status`, `created_at`) VALUES
(1, 0, 'mengistu web', 'hhhhh', 1000.00, '2026-01-01', '2026-01-23', 'paid', '2026-01-27 08:36:34'),
(2, 1, 'mengistu web', 'hhhhh', 1000.00, '2026-01-01', '2026-01-23', 'paid', '2026-01-27 08:51:14'),
(3, 1, 'df tvesdtrestdrtbgtfhctybujt', 'dbturdnjmtrij', 20000.00, '2026-01-02', '2026-01-09', 'paid', '2026-01-27 10:46:40'),
(4, 3, 'df tvesdtrestdrtbgtfhctybujt', 'dbturdnjmtrij', 20000.00, '2026-01-02', '2026-01-09', 'paid', '2026-01-27 10:48:02'),
(5, 3, 'df tvesdtrestdrtbgtfhctybujt', 'dbturdnjmtrij', 20000.00, '2026-01-02', '2026-01-09', 'paid', '2026-01-27 10:48:08'),
(6, 1, 'tthiiinoi j', 'iojimo', 2000.00, '2026-01-14', '2026-01-22', 'paid', '2026-01-28 04:18:44');

-- --------------------------------------------------------

--
-- Table structure for table `project_proposals`
--

CREATE TABLE `project_proposals` (
  `id` int(11) NOT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `filepath` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `service` varchar(30) NOT NULL,
  `message` text NOT NULL,
  `status` enum('pending','approved') DEFAULT 'pending',
  `response` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `name`, `email`, `service`, `message`, `status`, `response`, `created_at`) VALUES
(1, 'meynem sis mengistu', 'mree@gmail.com', '', 'i ame wonderfull on you job but for know iwant you to biuled website on this content', 'approved', 'youre request got ancer', '2026-01-26 19:36:49'),
(2, 'meynem sis mengistu', 'mree@gmail.com', '', 'i ame wonderfull on you job but for know iwant you to biuled website on this content', 'approved', NULL, '2026-01-26 19:52:57'),
(3, 'meynem sis mengistu', 'mree@gmail.com', '', 'i ame wonderfull on you job but for know iwant you to biuled website on this content', 'approved', NULL, '2026-01-26 19:53:00'),
(4, 'meynem sis mengistu', 'mree@gmail.com', '', 'i ame wonderfull on you job but for know iwant you to biuled website on this content', 'approved', NULL, '2026-01-26 19:53:03'),
(5, 'meynem sis mengistu', 'mree@gmail.com', '', 'jyfgyhftgygrd f ctg', 'approved', NULL, '2026-01-27 03:26:02'),
(6, 'meynem sis mengistu', 'mree@gmail.com', '', 'ddssdd', 'approved', NULL, '2026-01-27 03:59:28'),
(7, 'meynem sis mengistu', 'mree@gmail.com', '', 'i ame wonderfull on you job but for know iwant you to biuled website on this content', 'approved', NULL, '2026-01-27 04:02:43'),
(8, 'meynem sis mengistu', 'mree@gmail.com', 'web_dev', 'ihhi', 'approved', 'you requeste is accepted', '2026-01-27 04:18:14'),
(9, 'meynem sis mengistu', 'abidi@gmail.com', 'web_dev', '', 'approved', NULL, '2026-01-27 04:57:58'),
(10, 'meynem sis mengistu', 'abidi@gmail.com', 'web_dev', '', 'approved', NULL, '2026-01-27 04:59:46'),
(11, 'meynem sis mengistu', 'abidi@gmail.com', 'web_dev', 'gdgbcv', 'approved', NULL, '2026-01-27 04:59:58'),
(12, 'meynem sis mengistu', 'abidi@gmail.com', 'web_dev', 'khnkjnk', 'approved', NULL, '2026-01-27 05:28:09'),
(13, 'meynem sis mengistu', 'abidi@gmail.com', 'uiux', 'dadc', 'approved', NULL, '2026-01-27 05:35:56'),
(14, 'meynem sis mengistu', 'abidi@gmail.com', 'uiux', 'ljkj', 'approved', NULL, '2026-01-27 08:55:45'),
(15, 'meynem sis mengistu', 'abidi@gmail.com', 'uiux', 'ljkj', 'approved', NULL, '2026-01-27 08:57:06'),
(16, 'meynem sis mengistu', 'abidi@gmail.com', 'web_dev', 'gyugyu', 'approved', 'vg ghjfcfujdftfuhnrfhfh hfd', '2026-01-27 09:11:12'),
(17, 'meynem sis mengistu', 'abidi@gmail.com', 'web_dev', 'gmiktyguiitgij', 'approved', NULL, '2026-01-27 10:43:34'),
(18, 'meynem sis mengistu', 'abidi@gmail.com', 'web_dev', ';mlmo ljojj', 'approved', NULL, '2026-01-28 04:17:13');

-- --------------------------------------------------------

--
-- Table structure for table `uploads`
--

CREATE TABLE `uploads` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `file_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `uploads`
--

INSERT INTO `uploads` (`id`, `user_id`, `file_name`, `status`, `uploaded_at`, `file_type`) VALUES
(1, 1, 'Job Interview@UrjiiJobs.pdf', 'Approved', '2026-01-28 17:51:53', ''),
(2, 1, 'ጥር 16፣ ሀዋሳ.pdf', 'Approved', '2026-01-28 18:12:06', 'pdf'),
(3, 1, 'ጥር 16፣ ሀዋሳ.pdf', 'Approved', '2026-01-28 18:36:47', 'pdf');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','manager','admin') DEFAULT 'user',
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `status`) VALUES
(1, 'user', '$2y$10$5ZrfFmSxAccdkFYyz4F6M.09LYtuhTbL5TMbaqcXme7vStWy6hYCu', 'user', 'active'),
(2, 'manager', '$2y$10$I4xqgtRACZbATwBK5jXfX.94dBmpkR0/OaQEGPJbkWWOeNSHPkx3m', 'manager', 'active'),
(3, 'admin', '$2y$10$l9HgKuWuZzvCL4HI9HQpEuc9PCzrh9EFYQMIc.hK3mgX21oGkEGN2', 'admin', 'active'),
(4, 'mengistu', '$2y$10$ZOYreiYqLcS71gsIxmP5V.D0uyHNIBRiS7kC9vVtFNASHyu3akMI2', 'admin', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contractor_agreements`
--
ALTER TABLE `contractor_agreements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project_proposals`
--
ALTER TABLE `project_proposals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `uploads`
--
ALTER TABLE `uploads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contractor_agreements`
--
ALTER TABLE `contractor_agreements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `project_proposals`
--
ALTER TABLE `project_proposals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `uploads`
--
ALTER TABLE `uploads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
