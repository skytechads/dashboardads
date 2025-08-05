-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 05, 2025 at 11:59 AM
-- Server version: 10.6.22-MariaDB-cll-lve-log
-- PHP Version: 8.3.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ctloejsq_portal_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `report_data`
--

CREATE TABLE `report_data` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `report_date` date NOT NULL,
  `campaign_name` varchar(255) NOT NULL,
  `ad_format` varchar(64) DEFAULT NULL,
  `impressions` int(11) NOT NULL,
  `clicks` int(11) NOT NULL,
  `complete` int(11) DEFAULT NULL,
  `views` int(11) NOT NULL,
  `vtr_percentage` decimal(5,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `report_data`
--

INSERT INTO `report_data` (`id`, `user_id`, `report_date`, `campaign_name`, `ad_format`, `impressions`, `clicks`, `complete`, `views`, `vtr_percentage`, `created_at`) VALUES
(1, 5, '2025-06-13', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 79852, 73, NULL, 74314, 93.06, '2025-06-17 06:26:52'),
(2, 5, '2025-06-14', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 82109, 76, NULL, 78435, 95.53, '2025-06-17 06:26:52'),
(3, 5, '2025-06-15', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 81344, 75, NULL, 73452, 90.30, '2025-06-17 06:26:52'),
(4, 5, '2025-06-16', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 83706, 77, NULL, 70189, 83.85, '2025-06-17 06:26:52'),
(5, 5, '2025-06-13', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 49217, 45, NULL, 46598, 94.68, '2025-06-17 06:26:52'),
(6, 5, '2025-06-14', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 51738, 49, NULL, 48274, 93.30, '2025-06-17 06:26:52'),
(7, 5, '2025-06-15', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 50196, 46, NULL, 48891, 97.40, '2025-06-17 06:26:52'),
(8, 5, '2025-06-16', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 49643, 26, NULL, 40876, 82.34, '2025-06-17 06:26:52'),
(9, 5, '2025-06-13', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 118473, 108, NULL, 110437, 93.22, '2025-06-17 06:26:52'),
(10, 5, '2025-06-14', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 121291, 111, NULL, 116892, 96.37, '2025-06-17 06:26:52'),
(11, 5, '2025-06-15', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 119824, 110, NULL, 113120, 94.41, '2025-06-17 06:26:52'),
(12, 5, '2025-06-16', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 114990, 165, NULL, 97357, 84.67, '2025-06-17 06:26:52'),
(13, 5, '2025-06-13', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 49682, 45, NULL, 45459, 91.50, '2025-06-17 06:26:52'),
(14, 5, '2025-06-14', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 51155, 47, NULL, 49006, 95.80, '2025-06-17 06:26:52'),
(15, 5, '2025-06-15', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 50731, 46, NULL, 46924, 92.50, '2025-06-17 06:26:52'),
(16, 5, '2025-06-16', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 48766, 51, NULL, 43319, 88.83, '2025-06-17 06:26:52'),
(17, 5, '2025-06-13', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 62338, 56, NULL, 59850, 96.01, '2025-06-17 06:26:52'),
(18, 5, '2025-06-14', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 64296, 59, NULL, 58745, 91.37, '2025-06-17 06:26:52'),
(19, 5, '2025-06-15', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 63189, 57, NULL, 59957, 94.89, '2025-06-17 06:26:52'),
(20, 5, '2025-06-16', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 65807, 78, NULL, 54836, 83.33, '2025-06-17 06:26:52'),
(21, 5, '2025-06-13', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 41223, 38, NULL, 39011, 94.63, '2025-06-17 06:26:52'),
(22, 5, '2025-06-14', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 42478, 39, NULL, 38563, 90.78, '2025-06-17 06:26:52'),
(23, 5, '2025-06-15', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 41725, 38, NULL, 40125, 96.17, '2025-06-17 06:26:52'),
(24, 5, '2025-06-16', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 41935, 28, NULL, 37661, 89.81, '2025-06-17 06:26:52'),
(25, 5, '2025-06-17', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 63275, 42, NULL, 54002, 85.34, '2025-06-23 08:17:08'),
(26, 5, '2025-06-18', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 64436, 48, NULL, 57348, 89.00, '2025-06-23 08:17:08'),
(27, 5, '2025-06-19', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 60366, 57, NULL, 53018, 87.83, '2025-06-23 08:17:08'),
(28, 5, '2025-06-20', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 62621, 66, NULL, 54376, 86.83, '2025-06-23 08:17:08'),
(29, 5, '2025-06-21', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 61741, 44, NULL, 51656, 83.67, '2025-06-23 08:17:08'),
(30, 5, '2025-06-22', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 60994, 69, NULL, 51076, 83.74, '2025-06-23 08:17:09'),
(31, 5, '2025-06-17', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 43459, 36, NULL, 38121, 87.72, '2025-06-23 08:17:09'),
(32, 5, '2025-06-18', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 40226, 57, NULL, 34118, 84.82, '2025-06-23 08:17:09'),
(33, 5, '2025-06-19', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 40841, 24, NULL, 36327, 88.95, '2025-06-23 08:17:09'),
(34, 5, '2025-06-20', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 42863, 37, NULL, 36410, 84.95, '2025-06-23 08:17:09'),
(35, 5, '2025-06-21', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 40275, 43, NULL, 33289, 82.65, '2025-06-23 08:17:09'),
(36, 5, '2025-06-22', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 40856, 55, NULL, 36018, 88.16, '2025-06-23 08:17:09'),
(37, 5, '2025-06-17', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 120794, 163, NULL, 97479, 80.70, '2025-06-23 08:17:09'),
(38, 5, '2025-06-18', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 115878, 81, NULL, 93967, 81.09, '2025-06-23 08:17:09'),
(39, 5, '2025-06-19', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 116376, 170, NULL, 104012, 89.38, '2025-06-23 08:17:09'),
(40, 5, '2025-06-20', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 125747, 182, NULL, 101143, 80.43, '2025-06-23 08:17:09'),
(41, 5, '2025-06-21', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 124602, 130, NULL, 107123, 85.97, '2025-06-23 08:17:09'),
(42, 5, '2025-06-22', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 121844, 146, NULL, 107613, 88.32, '2025-06-23 08:17:09'),
(43, 5, '2025-06-17', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 48146, 40, NULL, 41156, 85.48, '2025-06-23 08:17:09'),
(44, 5, '2025-06-18', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 52872, 62, NULL, 44271, 83.73, '2025-06-23 08:17:09'),
(45, 5, '2025-06-19', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 50208, 60, NULL, 40910, 81.48, '2025-06-23 08:17:09'),
(46, 5, '2025-06-20', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 51665, 32, NULL, 45333, 87.74, '2025-06-23 08:17:09'),
(47, 5, '2025-06-21', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 52208, 56, NULL, 44992, 86.18, '2025-06-23 08:17:09'),
(48, 5, '2025-06-22', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 48055, 65, NULL, 42517, 88.48, '2025-06-23 08:17:09'),
(49, 5, '2025-06-17', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 77278, 79, NULL, 67293, 87.08, '2025-06-23 08:17:09'),
(50, 5, '2025-06-18', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 84751, 53, NULL, 76142, 89.84, '2025-06-23 08:17:09'),
(51, 5, '2025-06-19', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 79141, 73, NULL, 71107, 89.85, '2025-06-23 08:17:09'),
(52, 5, '2025-06-20', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 78367, 94, NULL, 67929, 86.68, '2025-06-23 08:17:09'),
(53, 5, '2025-06-21', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 84252, 92, NULL, 72396, 85.93, '2025-06-23 08:17:09'),
(54, 5, '2025-06-22', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 81646, 98, NULL, 73275, 89.75, '2025-06-23 08:17:09'),
(55, 5, '2025-06-17', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 52617, 45, NULL, 45365, 86.22, '2025-06-23 08:17:09'),
(56, 5, '2025-06-18', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 48079, 45, NULL, 41292, 85.88, '2025-06-23 08:17:09'),
(57, 5, '2025-06-19', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 49708, 39, NULL, 44166, 88.85, '2025-06-23 08:17:09'),
(58, 5, '2025-06-20', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 52179, 28, NULL, 44661, 85.59, '2025-06-23 08:17:09'),
(59, 5, '2025-06-21', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 52714, 27, NULL, 43545, 82.61, '2025-06-23 08:17:09'),
(60, 5, '2025-06-22', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 49962, 70, NULL, 44831, 89.73, '2025-06-23 08:17:09'),
(61, 5, '2025-06-23', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 65526, 79, NULL, 57603, 87.91, '2025-06-26 09:05:25'),
(62, 5, '2025-06-24', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 60490, 39, NULL, 53831, 88.99, '2025-06-26 09:05:25'),
(63, 5, '2025-06-25', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 64784, 71, NULL, 54323, 83.85, '2025-06-26 09:05:25'),
(64, 5, '2025-06-23', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 41554, 50, NULL, 36922, 88.85, '2025-06-26 09:05:25'),
(65, 5, '2025-06-24', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 42608, 57, NULL, 37749, 88.60, '2025-06-26 09:05:25'),
(66, 5, '2025-06-25', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 42250, 46, NULL, 36520, 86.44, '2025-06-26 09:05:25'),
(67, 5, '2025-06-23', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 125023, 110, NULL, 110750, 88.58, '2025-06-26 09:05:25'),
(68, 5, '2025-06-24', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 121531, 158, NULL, 102032, 83.96, '2025-06-26 09:05:25'),
(69, 5, '2025-06-25', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 123162, 131, NULL, 100982, 81.99, '2025-06-26 09:05:25'),
(70, 5, '2025-06-23', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 50352, 45, NULL, 41481, 82.38, '2025-06-26 09:05:25'),
(71, 5, '2025-06-24', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 50573, 50, NULL, 40830, 80.73, '2025-06-26 09:05:25'),
(72, 5, '2025-06-25', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 48799, 46, NULL, 42181, 86.44, '2025-06-26 09:05:25'),
(73, 5, '2025-06-23', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 83326, 105, NULL, 70611, 84.74, '2025-06-26 09:05:25'),
(74, 5, '2025-06-24', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 79222, 84, NULL, 69028, 87.13, '2025-06-26 09:05:25'),
(75, 5, '2025-06-25', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 84608, 73, NULL, 75591, 89.34, '2025-06-26 09:05:25'),
(76, 5, '2025-06-23', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 50443, 60, NULL, 40973, 81.23, '2025-06-26 09:05:25'),
(77, 5, '2025-06-24', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 48603, 35, NULL, 40123, 82.55, '2025-06-26 09:05:25'),
(78, 5, '2025-06-25', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 49459, 35, NULL, 43053, 87.05, '2025-06-26 09:05:25'),
(79, 5, '2025-06-26', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 64048, 41, NULL, 55665, 86.91, '2025-06-29 16:41:13'),
(80, 5, '2025-06-27', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 64670, 72, NULL, 52961, 81.89, '2025-06-29 16:41:13'),
(81, 5, '2025-06-28', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 65393, 64, NULL, 55511, 84.89, '2025-06-29 16:41:13'),
(82, 5, '2025-06-29', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 65224, 68, NULL, 53127, 81.45, '2025-06-29 16:41:13'),
(83, 5, '2025-06-26', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 40374, 54, NULL, 34854, 86.33, '2025-06-29 16:41:13'),
(84, 5, '2025-06-27', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 41371, 60, NULL, 37118, 89.72, '2025-06-29 16:41:13'),
(85, 5, '2025-06-28', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 41517, 26, NULL, 35423, 85.32, '2025-06-29 16:41:13'),
(86, 5, '2025-06-29', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 39856, 57, NULL, 35196, 88.31, '2025-06-29 16:41:13'),
(87, 5, '2025-06-26', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 122457, 138, NULL, 104934, 85.69, '2025-06-29 16:41:13'),
(88, 5, '2025-06-27', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 115126, 103, NULL, 98138, 85.24, '2025-06-29 16:41:13'),
(89, 5, '2025-06-28', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 116596, 125, NULL, 94540, 81.08, '2025-06-29 16:41:13'),
(90, 5, '2025-06-29', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 123929, 145, NULL, 110895, 89.48, '2025-06-29 16:41:13'),
(91, 5, '2025-06-26', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 48616, 51, NULL, 41874, 86.13, '2025-06-29 16:41:13'),
(92, 5, '2025-06-27', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 51500, 30, NULL, 41397, 80.38, '2025-06-29 16:41:13'),
(93, 5, '2025-06-28', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 51956, 53, NULL, 45770, 88.09, '2025-06-29 16:41:13'),
(94, 5, '2025-06-29', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 51381, 33, NULL, 45699, 88.94, '2025-06-29 16:41:13'),
(95, 5, '2025-06-26', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 83452, 100, NULL, 67928, 81.40, '2025-06-29 16:41:13'),
(96, 5, '2025-06-27', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 77497, 79, NULL, 68868, 88.87, '2025-06-29 16:41:13'),
(97, 5, '2025-06-28', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 83643, 70, NULL, 69971, 83.65, '2025-06-29 16:41:13'),
(98, 5, '2025-06-29', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 84346, 121, NULL, 72918, 86.45, '2025-06-29 16:41:13'),
(99, 5, '2025-06-26', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 50682, 42, NULL, 45253, 89.29, '2025-06-29 16:41:13'),
(100, 5, '2025-06-27', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 50611, 63, NULL, 44071, 87.08, '2025-06-29 16:41:13'),
(101, 5, '2025-06-28', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 48510, 67, NULL, 40253, 82.98, '2025-06-29 16:41:13'),
(102, 5, '2025-06-29', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 48958, 29, NULL, 43802, 89.47, '2025-06-29 16:41:13'),
(107, 5, '2025-06-30', 'Gudang Garam International Kretek_Bandung (25-34)', 'YouTube', 64997, 89, NULL, 58380, 89.82, '2025-07-01 11:36:09'),
(108, 5, '2025-06-30', 'Gudang Garam International Kretek_Bandung (35-44)', 'YouTube', 42032, 21, NULL, 37397, 88.97, '2025-07-01 11:37:00'),
(109, 5, '2025-06-30', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', 'YouTube', 123678, 64, NULL, 110873, 89.65, '2025-07-01 11:37:39'),
(110, 5, '2025-06-30', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', 'YouTube', 52394, 65, NULL, 42818, 81.72, '2025-07-01 11:38:14'),
(111, 5, '2025-06-30', 'Gudang Garam International Kretek_Jakarta (25-34)', 'YouTube', 77217, 61, NULL, 69213, 89.63, '2025-07-01 11:38:49'),
(112, 5, '2025-06-30', 'Gudang Garam International Kretek_Jakarta (35-44)', 'YouTube', 52065, 59, NULL, 42051, 80.77, '2025-07-01 11:39:24'),
(113, 5, '2025-07-01', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 61970, 48, NULL, 53739, 86.72, '2025-07-02 09:53:46'),
(114, 5, '2025-07-01', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 41736, 47, NULL, 36936, 88.50, '2025-07-02 09:53:46'),
(115, 5, '2025-07-01', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 117134, 63, NULL, 99014, 84.53, '2025-07-02 09:53:46'),
(116, 5, '2025-07-01', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 52079, 27, NULL, 44374, 85.21, '2025-07-02 09:53:46'),
(117, 5, '2025-07-01', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 83960, 101, NULL, 68749, 81.88, '2025-07-02 09:53:46'),
(118, 5, '2025-07-01', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 50575, 70, NULL, 41076, 81.22, '2025-07-02 09:53:46'),
(119, 5, '2025-07-02', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 62890, 93, NULL, 53276, 84.71, '2025-07-03 04:08:18'),
(120, 5, '2025-07-02', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 40537, 54, NULL, 34469, 85.03, '2025-07-03 04:08:18'),
(121, 5, '2025-07-02', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 119598, 99, NULL, 102477, 85.68, '2025-07-03 04:08:18'),
(122, 5, '2025-07-02', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 49124, 67, NULL, 42394, 86.30, '2025-07-03 04:08:18'),
(123, 5, '2025-07-02', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 83355, 120, NULL, 73804, 88.54, '2025-07-03 04:08:18'),
(124, 5, '2025-07-02', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 50299, 40, NULL, 43587, 86.66, '2025-07-03 04:08:18'),
(125, 5, '2025-07-03', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 61066, 50, NULL, 51583, 84.47, '2025-07-07 02:03:12'),
(126, 5, '2025-07-04', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 63071, 46, NULL, 52375, 83.04, '2025-07-07 02:03:12'),
(127, 5, '2025-07-05', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 64708, 37, NULL, 54424, 84.11, '2025-07-07 02:03:12'),
(128, 5, '2025-07-06', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 65594, 55, NULL, 56480, 86.11, '2025-07-07 02:03:12'),
(129, 5, '2025-07-03', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 41597, 44, NULL, 36805, 88.48, '2025-07-07 02:03:12'),
(130, 5, '2025-07-04', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 43790, 24, NULL, 36711, 83.83, '2025-07-07 02:03:12'),
(131, 5, '2025-07-05', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 43735, 25, NULL, 35697, 81.62, '2025-07-07 02:03:12'),
(132, 5, '2025-07-06', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 43055, 33, NULL, 35857, 83.28, '2025-07-07 02:03:12'),
(133, 5, '2025-07-03', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 118604, 111, NULL, 97204, 81.96, '2025-07-07 02:03:12'),
(134, 5, '2025-07-04', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 125366, 172, NULL, 107568, 85.80, '2025-07-07 02:03:12'),
(135, 5, '2025-07-05', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 123310, 88, NULL, 106238, 86.16, '2025-07-07 02:03:12'),
(136, 5, '2025-07-06', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 117827, 136, NULL, 99238, 84.22, '2025-07-07 02:03:12'),
(137, 5, '2025-07-03', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 50832, 63, NULL, 44458, 87.46, '2025-07-07 02:03:12'),
(138, 5, '2025-07-04', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 52808, 52, NULL, 47232, 89.44, '2025-07-07 02:03:12'),
(139, 5, '2025-07-05', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 51529, 33, NULL, 44071, 85.53, '2025-07-07 02:03:12'),
(140, 5, '2025-07-06', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 52928, 71, NULL, 44723, 84.50, '2025-07-07 02:03:12'),
(141, 5, '2025-07-03', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 80996, 92, NULL, 72297, 89.26, '2025-07-07 02:03:12'),
(142, 5, '2025-07-04', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 78835, 115, NULL, 63817, 80.95, '2025-07-07 02:03:12'),
(143, 5, '2025-07-05', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 78278, 63, NULL, 67447, 86.16, '2025-07-07 02:03:12'),
(144, 5, '2025-07-06', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 81768, 118, NULL, 69592, 85.11, '2025-07-07 02:03:12'),
(145, 5, '2025-07-03', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 52662, 75, NULL, 46548, 88.39, '2025-07-07 02:03:12'),
(146, 5, '2025-07-04', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 52443, 65, NULL, 43084, 82.15, '2025-07-07 02:03:12'),
(147, 5, '2025-07-05', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 50141, 66, NULL, 41917, 83.60, '2025-07-07 02:03:12'),
(148, 5, '2025-07-06', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 48791, 41, NULL, 42870, 87.86, '2025-07-07 02:03:12'),
(149, 7, '2025-07-01', 'Maricafe_OTT', 'Live Ad Insertion', 390123, 4370, 370617, 0, 0.00, '2025-07-07 15:18:56'),
(150, 7, '2025-07-02', 'Maricafe_OTT', 'Live Ad Insertion', 374567, 4120, 344602, 0, 0.00, '2025-07-07 15:19:47'),
(151, 7, '2025-07-03', 'Maricafe_OTT', 'Live Ad Insertion', 382901, 4600, 363756, 0, 0.00, '2025-07-07 15:20:17'),
(152, 7, '2025-07-04', 'Maricafe_OTT', 'Live Ad Insertion', 395123, 4346, 367464, 0, 0.00, '2025-07-07 15:20:45'),
(153, 7, '2025-07-05', 'Maricafe_OTT', 'Live Ad Insertion', 230567, 1844, 184454, 0, 0.00, '2025-07-07 15:21:12'),
(154, 7, '2025-07-06', 'Maricafe_OTT', 'Live Ad Insertion', 223890, 1791, 179112, 0, 0.00, '2025-07-07 15:22:43'),
(155, 7, '2025-07-07', 'Maricafe_OTT', 'Live Ad Insertion', 225987, 1808, 180789, 0, 0.00, '2025-07-07 15:29:30'),
(156, 5, '2025-07-07', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 61855, 88, NULL, 51760, 83.68, '2025-07-08 16:30:04'),
(157, 5, '2025-07-08', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 63346, 73, NULL, 55444, 87.53, '2025-07-08 16:30:05'),
(158, 5, '2025-07-07', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 41810, 35, NULL, 36902, 88.26, '2025-07-08 16:30:05'),
(159, 5, '2025-07-08', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 43455, 51, NULL, 37726, 86.82, '2025-07-08 16:30:05'),
(160, 5, '2025-07-07', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 123821, 100, NULL, 104646, 84.51, '2025-07-08 16:30:06'),
(161, 5, '2025-07-08', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 122890, 113, NULL, 110019, 89.53, '2025-07-08 16:30:06'),
(162, 5, '2025-07-07', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 50231, 67, NULL, 41394, 82.41, '2025-07-08 16:30:06'),
(163, 5, '2025-07-08', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 51435, 41, NULL, 44816, 87.13, '2025-07-08 16:30:06'),
(164, 5, '2025-07-07', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 83633, 121, NULL, 70051, 83.76, '2025-07-08 16:30:06'),
(165, 5, '2025-07-08', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 84071, 96, NULL, 70204, 83.51, '2025-07-08 16:30:06'),
(166, 5, '2025-07-07', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 49415, 56, NULL, 40030, 81.01, '2025-07-08 16:30:06'),
(167, 5, '2025-07-08', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 52526, 38, NULL, 42649, 81.20, '2025-07-08 16:30:06'),
(168, 5, '2025-07-09', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 60785, 37, NULL, 53135, 87.41, '2025-07-11 03:59:13'),
(169, 5, '2025-07-09', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 42549, 42, NULL, 36677, 86.20, '2025-07-11 03:59:13'),
(170, 5, '2025-07-09', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 124197, 117, NULL, 101726, 81.91, '2025-07-11 03:59:13'),
(171, 5, '2025-07-09', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 50706, 33, NULL, 42194, 83.21, '2025-07-11 03:59:13'),
(172, 5, '2025-07-09', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 78300, 39, NULL, 70355, 89.85, '2025-07-11 03:59:13'),
(173, 5, '2025-07-09', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 49054, 55, NULL, 44045, 89.79, '2025-07-11 03:59:13'),
(174, 5, '2025-07-10', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 62578, 72, NULL, 55352, 88.45, '2025-07-11 03:59:13'),
(175, 5, '2025-07-10', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 42921, 53, NULL, 35227, 82.07, '2025-07-11 03:59:13'),
(176, 5, '2025-07-10', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 125005, 129, NULL, 105261, 84.21, '2025-07-11 03:59:13'),
(177, 5, '2025-07-10', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 48203, 71, NULL, 39592, 82.14, '2025-07-11 03:59:13'),
(178, 5, '2025-07-10', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 81993, 110, NULL, 66205, 80.74, '2025-07-11 03:59:13'),
(179, 5, '2025-07-10', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 52308, 45, NULL, 43370, 82.91, '2025-07-11 03:59:13'),
(180, 5, '2025-07-11', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 64015, 87, NULL, 52320, 81.73, '2025-07-15 04:01:04'),
(181, 5, '2025-07-11', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 40105, 52, NULL, 35757, 89.16, '2025-07-15 04:01:04'),
(182, 5, '2025-07-11', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 124238, 91, NULL, 102803, 82.75, '2025-07-15 04:01:04'),
(183, 5, '2025-07-11', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 48060, 41, NULL, 42245, 87.90, '2025-07-15 04:01:04'),
(184, 5, '2025-07-11', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 78075, 78, NULL, 63690, 81.58, '2025-07-15 04:01:04'),
(185, 5, '2025-07-11', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 48927, 60, NULL, 40371, 82.51, '2025-07-15 04:01:04'),
(186, 5, '2025-07-12', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 65451, 97, NULL, 58077, 88.73, '2025-07-15 04:01:04'),
(187, 5, '2025-07-12', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 40004, 42, NULL, 32816, 82.03, '2025-07-15 04:01:04'),
(188, 5, '2025-07-12', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 121335, 121, NULL, 107074, 88.25, '2025-07-15 04:01:04'),
(189, 5, '2025-07-12', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 48135, 70, NULL, 38925, 80.87, '2025-07-15 04:01:04'),
(190, 5, '2025-07-12', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 84992, 89, NULL, 68676, 80.80, '2025-07-15 04:01:04'),
(191, 5, '2025-07-12', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 51014, 49, NULL, 45523, 89.24, '2025-07-15 04:01:04'),
(192, 5, '2025-07-13', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 60137, 53, NULL, 49236, 81.87, '2025-07-15 04:01:04'),
(193, 5, '2025-07-13', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 42345, 45, NULL, 34874, 82.36, '2025-07-15 04:01:04'),
(194, 5, '2025-07-13', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 121748, 123, NULL, 108847, 89.40, '2025-07-15 04:01:04'),
(195, 5, '2025-07-13', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 48297, 44, NULL, 39920, 82.66, '2025-07-15 04:01:04'),
(196, 5, '2025-07-13', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 81969, 63, NULL, 67265, 82.06, '2025-07-15 04:01:04'),
(197, 5, '2025-07-13', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 52412, 57, NULL, 42295, 80.70, '2025-07-15 04:01:04'),
(198, 5, '2025-07-14', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 63572, 86, NULL, 51173, 80.50, '2025-07-15 04:01:04'),
(199, 5, '2025-07-14', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 42457, 49, NULL, 37594, 88.55, '2025-07-15 04:01:04'),
(200, 5, '2025-07-14', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 120440, 133, NULL, 107850, 89.55, '2025-07-15 04:01:04'),
(201, 5, '2025-07-14', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 49370, 29, NULL, 41781, 84.63, '2025-07-15 04:01:04'),
(202, 5, '2025-07-14', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 82335, 88, NULL, 73342, 89.08, '2025-07-15 04:01:04'),
(203, 5, '2025-07-14', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 48115, 47, NULL, 42006, 87.30, '2025-07-15 04:01:04'),
(204, 5, '2025-07-15', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 63094, 70, NULL, 52069, 82.53, '2025-07-16 06:24:19'),
(205, 5, '2025-07-15', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 41724, 50, NULL, 36856, 88.33, '2025-07-16 06:24:19'),
(206, 5, '2025-07-15', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 119338, 74, NULL, 96699, 81.03, '2025-07-16 06:24:19'),
(207, 5, '2025-07-15', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 49616, 46, NULL, 44331, 89.35, '2025-07-16 06:24:19'),
(208, 5, '2025-07-15', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 78936, 108, NULL, 69664, 88.25, '2025-07-16 06:24:19'),
(209, 5, '2025-07-15', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 49025, 34, NULL, 43126, 87.97, '2025-07-16 06:24:19'),
(210, 5, '2025-07-16', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 65046, 49, NULL, 52753, 81.10, '2025-07-17 05:02:22'),
(211, 5, '2025-07-16', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 42990, 62, NULL, 35057, 81.55, '2025-07-17 05:02:22'),
(212, 5, '2025-07-16', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 119612, 151, NULL, 100298, 83.85, '2025-07-17 05:02:22'),
(213, 5, '2025-07-16', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 48503, 72, NULL, 40642, 83.79, '2025-07-17 05:02:22'),
(214, 5, '2025-07-16', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 80543, 105, NULL, 65390, 81.19, '2025-07-17 05:02:22'),
(215, 5, '2025-07-16', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 52839, 26, NULL, 44569, 84.35, '2025-07-17 05:02:22'),
(216, 7, '2025-07-08', 'Maricafe_OTT', 'Live Ad Insertion', 393456, 4406, 373783, 0, 0.00, '2025-07-17 13:18:15'),
(217, 7, '2025-07-09', 'Maricafe_OTT', 'Live Ad Insertion', 531381, 5845, 488871, 0, 0.00, '2025-07-17 13:19:10'),
(218, 7, '2025-07-10', 'Maricafe_OTT', 'Live Ad Insertion', 576495, 6918, 547670, 0, 0.00, '2025-07-17 13:19:53'),
(219, 7, '2025-07-11', 'Maricafe_OTT', 'Live Ad Insertion', 581665, 6398, 540948, 0, 0.00, '2025-07-17 13:20:23'),
(220, 7, '2025-07-12', 'Maricafe_OTT', 'Live Ad Insertion', 336770, 2694, 269416, 0, 0.00, '2025-07-17 13:21:12'),
(221, 7, '2025-07-13', 'Maricafe_OTT', 'Live Ad Insertion', 312083, 2497, 249666, 0, 0.00, '2025-07-17 13:21:57'),
(222, 7, '2025-07-14', 'Maricafe_OTT', 'Live Ad Insertion', 314982, 2520, 251985, 0, 0.00, '2025-07-17 13:22:42'),
(223, 7, '2025-07-15', 'Maricafe_OTT', 'Live Ad Insertion', 532328, 5962, 505712, 0, 0.00, '2025-07-17 13:23:40'),
(224, 7, '2025-07-16', 'Maricafe_OTT', 'Live Ad Insertion', 556798, 6127, 512254, 0, 0.00, '2025-07-17 13:24:28'),
(225, 5, '2025-07-17', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 61342, 40, NULL, 54767, 89.28, '2025-07-18 06:09:49'),
(226, 5, '2025-07-17', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 41619, 43, NULL, 36346, 87.33, '2025-07-18 06:09:49'),
(227, 5, '2025-07-17', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 123985, 145, NULL, 103208, 83.24, '2025-07-18 06:09:49'),
(228, 5, '2025-07-17', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 53028, 29, NULL, 44060, 83.09, '2025-07-18 06:09:49'),
(229, 5, '2025-07-17', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 82607, 74, NULL, 68684, 83.15, '2025-07-18 06:09:49'),
(230, 5, '2025-07-17', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 50324, 61, NULL, 44413, 88.25, '2025-07-18 06:09:49'),
(231, 5, '2025-07-18', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 66296, 79, NULL, 59377, 89.56, '2025-07-21 07:22:27'),
(232, 5, '2025-07-18', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 43016, 47, NULL, 36881, 85.74, '2025-07-21 07:22:27'),
(233, 5, '2025-07-18', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 114166, 147, NULL, 101883, 89.24, '2025-07-21 07:22:27'),
(234, 5, '2025-07-18', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 52673, 67, NULL, 42632, 80.94, '2025-07-21 07:22:29'),
(235, 5, '2025-07-18', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 83036, 47, NULL, 74585, 89.82, '2025-07-21 07:22:29'),
(236, 5, '2025-07-18', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 49270, 43, NULL, 43510, 88.31, '2025-07-21 07:22:29'),
(237, 5, '2025-07-19', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 62064, 57, NULL, 55156, 88.87, '2025-07-21 07:23:30'),
(238, 5, '2025-07-19', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 39845, 56, NULL, 32477, 81.51, '2025-07-21 07:23:30'),
(239, 5, '2025-07-19', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 118580, 97, NULL, 102126, 86.12, '2025-07-21 07:23:30'),
(240, 5, '2025-07-19', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 49075, 39, NULL, 40932, 83.41, '2025-07-21 07:23:30'),
(241, 5, '2025-07-19', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 80543, 94, NULL, 67375, 83.65, '2025-07-21 07:23:30'),
(242, 5, '2025-07-19', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 51167, 72, NULL, 41861, 81.81, '2025-07-21 07:23:30'),
(243, 5, '2025-07-20', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 64959, 70, NULL, 53422, 82.24, '2025-07-21 07:23:48'),
(244, 5, '2025-07-20', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 42983, 62, NULL, 38086, 88.61, '2025-07-21 07:23:49'),
(245, 5, '2025-07-20', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 121395, 179, NULL, 101970, 84.00, '2025-07-21 07:23:49'),
(246, 5, '2025-07-20', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 52293, 39, NULL, 45510, 87.03, '2025-07-21 07:23:49'),
(247, 5, '2025-07-20', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 81043, 109, NULL, 64868, 80.04, '2025-07-21 07:23:49'),
(248, 5, '2025-07-20', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 51059, 32, NULL, 44548, 87.25, '2025-07-21 07:23:49'),
(249, 5, '2025-07-21', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 61191, 62, NULL, 49441, 80.80, '2025-07-25 11:32:57'),
(250, 5, '2025-07-21', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 41706, 59, NULL, 37482, 89.87, '2025-07-25 11:32:57'),
(251, 5, '2025-07-21', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 122716, 170, NULL, 108133, 88.12, '2025-07-25 11:32:57'),
(252, 5, '2025-07-21', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 49115, 49, NULL, 39972, 81.38, '2025-07-25 11:32:57'),
(253, 5, '2025-07-21', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 84316, 117, NULL, 73195, 86.81, '2025-07-25 11:32:57'),
(254, 5, '2025-07-21', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 52833, 38, NULL, 42602, 80.64, '2025-07-25 11:32:57'),
(255, 5, '2025-07-22', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 62103, 66, NULL, 54347, 87.51, '2025-07-25 11:36:12'),
(256, 5, '2025-07-22', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 43527, 34, NULL, 35835, 82.33, '2025-07-25 11:36:12'),
(257, 5, '2025-07-22', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 114105, 87, NULL, 92326, 80.91, '2025-07-25 11:36:12'),
(258, 5, '2025-07-22', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 49275, 25, NULL, 43078, 87.42, '2025-07-25 11:36:12'),
(259, 5, '2025-07-22', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 82169, 107, NULL, 66483, 80.91, '2025-07-25 11:36:12'),
(260, 5, '2025-07-22', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 52127, 29, NULL, 43015, 82.52, '2025-07-25 11:36:12'),
(261, 5, '2025-07-23', 'Gudang Garam International Kretek_Bandung (25-34)', NULL, 60146, 37, NULL, 52571, 87.41, '2025-07-25 11:36:19'),
(262, 5, '2025-07-23', 'Gudang Garam International Kretek_Bandung (35-44)', NULL, 39793, 39, NULL, 33616, 84.48, '2025-07-25 11:36:19'),
(263, 5, '2025-07-23', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (25-34)', NULL, 125008, 85, NULL, 106585, 85.26, '2025-07-25 11:36:19'),
(264, 5, '2025-07-23', 'Gudang Garam International Kretek_Bogor, Tangerang, Bekasi, Karawang (35-44)', NULL, 49977, 41, NULL, 41898, 83.83, '2025-07-25 11:36:19'),
(265, 5, '2025-07-23', 'Gudang Garam International Kretek_Jakarta (25-34)', NULL, 78004, 65, NULL, 70146, 89.93, '2025-07-25 11:36:19'),
(266, 5, '2025-07-23', 'Gudang Garam International Kretek_Jakarta (35-44)', NULL, 48369, 35, NULL, 41037, 84.84, '2025-07-25 11:36:19'),
(267, 7, '2025-07-17', 'Maricafe_OTT', 'Live Ad Insertion', 789123, 6824, 749667, 0, 0.00, '2025-07-28 07:09:00'),
(268, 7, '2025-07-18', 'Maricafe_OTT', 'Live Ad Insertion', 823567, 7959, 672917, 0, 0.00, '2025-07-28 07:09:49'),
(269, 7, '2025-07-19', 'Maricafe_OTT', 'Live Ad Insertion', 815981, 6528, 652785, 0, 0.00, '2025-07-28 07:10:24'),
(270, 7, '2025-07-20', 'Maricafe_OTT', 'Live Ad Insertion', 860345, 6083, 608276, 0, 0.00, '2025-07-28 07:11:03'),
(271, 7, '2025-07-21', 'Maricafe_OTT', 'Live Ad Insertion', 895879, 6367, 636703, 0, 0.00, '2025-07-28 07:11:31'),
(272, 7, '2025-07-22', 'Maricafe_OTT', 'Live Ad Insertion', 830129, 9297, 788623, 0, 0.00, '2025-07-28 07:12:11'),
(273, 7, '2025-07-23', 'Maricafe_OTT', 'Live Ad Insertion', 845237, 8197, 785618, 0, 0.00, '2025-07-28 07:12:51'),
(274, 7, '2025-07-24', 'Maricafe_OTT', 'Live Ad Insertion', 888903, 9467, 749458, 0, 0.00, '2025-07-28 07:13:38'),
(275, 7, '2025-07-25', 'Maricafe_OTT', 'Live Ad Insertion', 949319, 9342, 889866, 0, 0.00, '2025-07-28 07:14:08'),
(276, 7, '2025-07-26', 'Maricafe_OTT', 'Live Ad Insertion', 824111, 5793, 679289, 0, 0.00, '2025-07-28 07:14:42'),
(277, 7, '2025-07-27', 'Maricafe_OTT', 'Live Ad Insertion', 870563, 6164, 616450, 0, 0.00, '2025-07-28 07:20:34'),
(278, 7, '2025-07-28', 'Maricafe_OTT', 'Live Ad Insertion', 835009, 5880, 788007, 0, 0.00, '2025-07-31 14:20:15'),
(279, 7, '2025-07-29', 'Maricafe_OTT', 'Live Ad Insertion', 801451, 8976, 761378, 0, 0.00, '2025-07-31 14:21:02'),
(280, 7, '2025-07-30', 'Maricafe_OTT', 'Live Ad Insertion', 865237, 8417, 804018, 0, 0.00, '2025-07-31 14:21:41'),
(281, 7, '2025-07-31', 'Maricafe_OTT', 'Live Ad Insertion', 820789, 9849, 779750, 0, 0.00, '2025-07-31 14:24:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `role` enum('admin','client') NOT NULL,
  `business_type` varchar(50) NOT NULL DEFAULT 'YouTube' COMMENT 'Tipe bisnis advertiser, cth: YouTube, OTT',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `role`, `business_type`, `created_at`) VALUES
(3, 'admin', '$2y$10$fJdBUVXz1Lzk6zKyUP6FMukxNm8tQbFFv6hG/jM/Qkzj5AT7o1MOG', 'Admin Utama', 'admin', 'YouTube', '2025-06-12 06:38:29'),
(5, 'omnicom_gudanggaram', '$2y$10$bI.cuwYRYeF53q9CRxSh4u4h3KiQUKq9m9xccH9oHQm7ikvt0LXCy', 'OMD Gudang Garam', 'client', 'YouTube', '2025-06-17 04:40:44'),
(7, 'omnicom_maricafe', '$2y$10$DmwfeRlwvNulaHI9r.jv9uIvcxf.aP3150id3mx/VUKRFRiYaKiHq', 'OMD Maricafe', 'client', 'OTT', '2025-06-30 14:05:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `report_data`
--
ALTER TABLE `report_data`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `report_data`
--
ALTER TABLE `report_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=282;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `report_data`
--
ALTER TABLE `report_data`
  ADD CONSTRAINT `report_data_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
