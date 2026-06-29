-- phpMyAdmin SQL Dump
-- version 4.9.5
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 29, 2026 at 12:47 PM
-- Server version: 5.7.40-log
-- PHP Version: 7.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sql_smartroute`
--

-- --------------------------------------------------------

--
-- Table structure for table `edges`
--

CREATE TABLE `edges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `from_node_id` bigint(20) UNSIGNED NOT NULL,
  `to_node_id` bigint(20) UNSIGNED NOT NULL,
  `distance` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `road_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `geometry` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `edges`
--

INSERT INTO `edges` (`id`, `from_node_id`, `to_node_id`, `distance`, `road_name`, `geometry`, `created_at`, `updated_at`) VALUES
(1, 5408881392, 6460734597, '89.521844797912', NULL, '[{\"lat\":\"-7.9158699\",\"lng\":\"111.468696\"},{\"lat\":\"-7.915951\",\"lng\":\"111.4695047\"}]', '2026-03-20 04:10:39', '2026-03-20 04:10:39'),
(2, 6460734597, 6392974039, '123.41129259629', NULL, '[{\"lat\":\"-7.915951\",\"lng\":\"111.4695047\"},{\"lat\":\"-7.9160804\",\"lng\":\"111.4706176\"}]', '2026-03-20 04:10:39', '2026-03-20 04:10:39'),
(3, 6392974039, 6320862420, '43.14872505297', NULL, '[{\"lat\":\"-7.9160804\",\"lng\":\"111.4706176\"},{\"lat\":\"-7.9161231\",\"lng\":\"111.471007\"}]', '2026-03-20 04:10:39', '2026-03-20 04:10:39'),
(4, 6320862420, 13114081135, '55.758954134046', NULL, '[{\"lat\":\"-7.9161231\",\"lng\":\"111.471007\"},{\"lat\":\"-7.9161783\",\"lng\":\"111.4715102\"}]', '2026-03-20 04:10:39', '2026-03-20 04:10:39'),
(5, 13114081135, 6392975455, '47.159121434285', NULL, '[{\"lat\":\"-7.9161783\",\"lng\":\"111.4715102\"},{\"lat\":\"-7.9162249\",\"lng\":\"111.4719358\"}]', '2026-03-20 04:10:39', '2026-03-20 04:10:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `edges`
--
ALTER TABLE `edges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_from_node` (`from_node_id`),
  ADD KEY `idx_to_node` (`to_node_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `edges`
--
ALTER TABLE `edges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=265976;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `edges`
--
ALTER TABLE `edges`
  ADD CONSTRAINT `edges_ibfk_1` FOREIGN KEY (`from_node_id`) REFERENCES `nodes` (`id`),
  ADD CONSTRAINT `edges_ibfk_2` FOREIGN KEY (`to_node_id`) REFERENCES `nodes` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
