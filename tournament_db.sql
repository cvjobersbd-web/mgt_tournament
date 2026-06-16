-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 16, 2026 at 08:01 AM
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
-- Database: `tournament_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `tournament_data`
--

CREATE TABLE `tournament_data` (
  `id` int(11) NOT NULL,
  `bracket_key` varchar(100) NOT NULL,
  `team_name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tournament_data`
--

INSERT INTO `tournament_data` (`id`, `bracket_key`, `team_name`, `created_at`, `updated_at`) VALUES
(1, 'l1_t1', 'SOUL V CLOSE', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(2, 'l1_t2', 'BLOOD HEX ', '2026-06-15 10:38:48', '2026-06-15 11:06:36'),
(3, 'l2_t1', 'EXTINCTION DOMINATORS', '2026-06-15 10:38:48', '2026-06-15 11:06:36'),
(4, 'l2_t2', 'RAISING PHOENIX', '2026-06-15 10:38:48', '2026-06-15 11:06:36'),
(5, 'l3_t1', ' Hunter', '2026-06-15 10:38:48', '2026-06-15 11:06:36'),
(6, 'l3_t2', 'A1 E sports ', '2026-06-15 10:38:48', '2026-06-15 11:06:36'),
(7, 'l4_t1', '④ⓧTEAM\"√', '2026-06-15 10:38:48', '2026-06-15 11:06:36'),
(8, 'l4_t2', 'Uchiha Clan ', '2026-06-15 10:38:48', '2026-06-15 11:06:36'),
(9, 'lq1_t1', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(10, 'lq1_t2', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(11, 'lq2_t1', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(12, 'lq2_t2', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(13, 'ls_t1', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(14, 'ls_t2', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(15, 'r1_t1', 'Radiation ', '2026-06-15 10:38:48', '2026-06-15 11:06:36'),
(16, 'r1_t2', 'INSIDIOUS E-SPORTS ', '2026-06-15 10:38:48', '2026-06-15 11:06:36'),
(17, 'r2_t1', 'IMMORTAL XT', '2026-06-15 10:38:48', '2026-06-15 11:06:36'),
(18, 'r2_t2', 'Red Bull', '2026-06-15 10:38:48', '2026-06-15 11:07:49'),
(19, 'r3_t1', 'NO BESTIE', '2026-06-15 10:38:48', '2026-06-16 05:34:12'),
(20, 'r3_t2', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(21, 'r4_t1', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(22, 'r4_t2', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(23, 'rq1_t1', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(24, 'rq1_t2', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(25, 'rq2_t1', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(26, 'rq2_t2', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(27, 'rs_t1', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(28, 'rs_t2', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(29, 'final_t1', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(30, 'final_t2', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48'),
(31, 'champion', '', '2026-06-15 10:38:48', '2026-06-15 10:38:48');

-- --------------------------------------------------------

--
-- Table structure for table `tournament_settings`
--

CREATE TABLE `tournament_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tournament_settings`
--

INSERT INTO `tournament_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'version', '1.0', '2026-06-15 10:37:38'),
(2, 'last_saved', '2026-06-16 11:34:12', '2026-06-16 05:34:12'),
(3, 'tournament_name', 'MGT ESPORTS CS TOURNAMENT', '2026-06-15 10:37:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tournament_data`
--
ALTER TABLE `tournament_data`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bracket_key` (`bracket_key`),
  ADD KEY `idx_bracket_key` (`bracket_key`);

--
-- Indexes for table `tournament_settings`
--
ALTER TABLE `tournament_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`),
  ADD KEY `idx_setting_key` (`setting_key`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tournament_data`
--
ALTER TABLE `tournament_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=218;

--
-- AUTO_INCREMENT for table `tournament_settings`
--
ALTER TABLE `tournament_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
