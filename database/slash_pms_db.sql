-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2024 at 05:48 AM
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
-- Database: `slash_pms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `aid` int(10) NOT NULL,
  `eid` int(10) NOT NULL,
  `time_in` time NOT NULL,
  `time_out` time NOT NULL,
  `date_today` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`aid`, `eid`, `time_in`, `time_out`, `date_today`) VALUES
(21, 4, '10:41:25', '12:36:24', '2018-03-15'),
(23, 2, '11:04:43', '11:27:27', '2018-03-15'),
(24, 2, '07:52:02', '00:00:00', '2018-03-16'),
(25, 2, '07:52:58', '07:53:00', '2018-04-10');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `log_id` int(10) NOT NULL,
  `user_id` int(10) NOT NULL,
  `action` varchar(255) NOT NULL,
  `entity_type` varchar(50) DEFAULT NULL,
  `entity_id` int(10) DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `details` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`log_id`, `user_id`, `action`, `entity_type`, `entity_id`, `timestamp`, `details`) VALUES
(1, 5, 'Added new employee', 'employee', 4, '2024-11-10 05:04:23', 'Added employee ochoa Donna'),
(2, 5, 'Added new employee', 'employee', 5, '2024-11-10 05:04:39', 'Added employee Rovira Jovelyn'),
(3, 5, 'Added new employee', 'employee', 6, '2024-11-10 05:04:55', 'Added employee Eman Benamira'),
(4, 1, 'Added new user', 'user', 4, '2024-11-10 05:05:30', NULL),
(5, 1, 'Added new user', 'user', 5, '2024-11-10 05:05:43', NULL),
(6, 4, 'Updated position details', 'position', 4, '2024-11-10 05:16:29', 'Department changed from \'2000\' to \'4000\''),
(7, 4, 'Updated position details', 'position', 4, '2024-11-10 05:16:30', ''),
(8, 4, 'Updated position details', 'position', 4, '2024-11-10 05:16:30', ''),
(9, 4, 'Updated position details', 'position', 4, '2024-11-10 05:16:30', ''),
(10, 4, 'Updated position details', 'position', 4, '2024-11-10 05:16:30', ''),
(11, 4, 'Updated position details', 'position', 4, '2024-11-10 05:17:43', 'Department changed from \'4000\' to \'2000\''),
(12, 4, 'Updated position details', 'position', 4, '2024-11-10 05:17:44', ''),
(13, 4, 'Updated position details', 'position', 4, '2024-11-10 05:17:44', ''),
(14, 4, 'Updated position details', 'position', 4, '2024-11-10 05:17:44', ''),
(15, 4, 'Updated position details', 'position', 4, '2024-11-10 05:17:44', ''),
(16, 4, 'Updated position details', 'position', 4, '2024-11-10 05:18:50', 'Position name changed from \'Head\' to \'Head dada\', Department changed from \'2000\' to \'4000\''),
(17, 4, 'Updated position details', 'position', 4, '2024-11-10 05:18:50', ''),
(18, 4, 'Updated position details', 'position', 4, '2024-11-10 05:18:50', ''),
(19, 4, 'Updated position details', 'position', 4, '2024-11-10 05:18:50', ''),
(20, 4, 'Updated position details', 'position', 4, '2024-11-10 05:18:50', ''),
(21, 4, 'Updated position details', 'position', 2, '2024-11-10 05:22:44', 'Position name changed from \'Junior\' to \'\', Department changed from \'1000\' to \'3000\''),
(22, 4, 'Updated position details', 'position', 2, '2024-11-10 05:25:40', 'Department changed from \'3000\' to \'44000\''),
(23, 4, 'Updated position details', 'position', 2, '2024-11-10 05:26:02', 'Position name changed from \'\' to \'Junior\''),
(24, 4, 'Updated position details', 'position', 2, '2024-11-10 05:26:02', ''),
(25, 4, 'Updated position details', 'position', 2, '2024-11-10 05:26:02', ''),
(26, 4, 'Updated position details', 'position', 2, '2024-11-10 05:26:03', ''),
(27, 4, 'Updated position details', 'position', 2, '2024-11-10 05:26:03', ''),
(28, 4, 'Updated position details', 'position', 4, '2024-11-10 05:34:31', 'Position name changed from \'Head dada\' to \'Head\''),
(29, 4, 'Updated position details', 'position', 4, '2024-11-10 05:34:46', 'Department changed from \'4000\' to \'2222000\''),
(30, 4, 'Added new position', 'position', 6, '2024-11-10 05:35:20', 'Added position \'samplee\' in department \'123\''),
(31, 4, 'Added new division', 'project_division', 9, '2024-11-10 05:35:35', 'Added division \'dsa\' with project type \'3\''),
(32, 4, 'Updated division details', 'division', 9, '2024-11-10 05:35:57', 'Project type changed from \'3\' to \'1\''),
(33, 4, 'Added new team', 'team', 2, '2024-11-10 05:37:11', 'Created new team with leader ID \'4\''),
(34, 4, 'Added new team', 'team', 3, '2024-11-10 05:39:19', 'Created new team with leader \'ochoa Donna\' and members: Eman Benamira'),
(35, 4, 'Added new project', 'project', 5, '2024-11-10 05:40:44', 'Added project \'test\' with type \'1\''),
(36, 4, 'Added new project', 'project', 8, '2024-11-10 05:44:55', 'Added project \'AI TESTING\''),
(37, 4, 'Updated project details', 'project', 8, '2024-11-10 05:45:43', 'Channel changed from \'AI TESTING\' to \'s\''),
(38, 4, 'Updated division deadline', 'project_partition', 21, '2024-11-10 05:45:43', 'Updated deadline for division ID 21 from \'0000-00-00\' to \'\''),
(39, 4, 'Updated division deadline', 'project_partition', 22, '2024-11-10 05:45:43', 'Updated deadline for division ID 22 from \'0000-00-00\' to \'\''),
(40, 4, 'Updated division deadline', 'project_partition', 23, '2024-11-10 05:45:43', 'Updated deadline for division ID 23 from \'0000-00-00\' to \'\''),
(41, 4, 'Updated division deadline', 'project_partition', 24, '2024-11-10 05:45:43', 'Updated deadline for division ID 24 from \'0000-00-00\' to \'\''),
(42, 4, 'Updated division deadline', 'project_partition', 25, '2024-11-10 05:45:43', 'Updated deadline for division ID 25 from \'0000-00-00\' to \'\''),
(43, 4, 'Updated division deadline', 'project_partition', 26, '2024-11-10 05:45:43', 'Updated deadline for division ID 26 from \'0000-00-00\' to \'\''),
(44, 4, 'Updated division deadline', 'project_partition', 27, '2024-11-10 05:45:43', 'Updated deadline for division ID 27 from \'0000-00-00\' to \'\''),
(45, 4, 'Updated division deadline', 'project_partition', 28, '2024-11-10 05:45:43', 'Updated deadline for division ID 28 from \'0000-00-00\' to \'\''),
(46, 4, 'Updated division deadline', 'project_partition', 29, '2024-11-10 05:45:43', 'Updated deadline for division ID 29 from \'0000-00-00\' to \'\''),
(47, 4, 'Updated project details', 'project', 8, '2024-11-10 05:47:37', 'Channel changed from \'s\' to \'sdsadsadsadsa\''),
(48, 4, 'Updated division deadline', 'project_partition', 21, '2024-11-10 05:47:37', 'Updated deadline for division ID 21 from \'0000-00-00\' to \'\''),
(49, 4, 'Updated division deadline', 'project_partition', 22, '2024-11-10 05:47:37', 'Updated deadline for division ID 22 from \'0000-00-00\' to \'\''),
(50, 4, 'Updated division deadline', 'project_partition', 23, '2024-11-10 05:47:37', 'Updated deadline for division ID 23 from \'0000-00-00\' to \'\''),
(51, 4, 'Updated division deadline', 'project_partition', 24, '2024-11-10 05:47:37', 'Updated deadline for division ID 24 from \'0000-00-00\' to \'\''),
(52, 4, 'Updated division deadline', 'project_partition', 25, '2024-11-10 05:47:37', 'Updated deadline for division ID 25 from \'0000-00-00\' to \'\''),
(53, 4, 'Updated division deadline', 'project_partition', 26, '2024-11-10 05:47:37', 'Updated deadline for division ID 26 from \'0000-00-00\' to \'\''),
(54, 4, 'Updated division deadline', 'project_partition', 27, '2024-11-10 05:47:37', 'Updated deadline for division ID 27 from \'0000-00-00\' to \'\''),
(55, 4, 'Updated division deadline', 'project_partition', 28, '2024-11-10 05:47:37', 'Updated deadline for division ID 28 from \'0000-00-00\' to \'\''),
(56, 4, 'Updated division deadline', 'project_partition', 29, '2024-11-10 05:47:37', 'Updated deadline for division ID 29 from \'0000-00-00\' to \'\''),
(57, 4, 'Updated project details', 'project', 8, '2024-11-10 05:52:39', 'Channel changed from \'sdsadsadsadsa\' to \'eman\r\n\''),
(58, 4, 'Updated division deadline', 'project_partition', 21, '2024-11-10 05:52:39', 'Updated deadline for division ID 21 from \'0000-00-00\' to \'\''),
(59, 4, 'Updated division deadline', 'project_partition', 22, '2024-11-10 05:52:39', 'Updated deadline for division ID 22 from \'0000-00-00\' to \'\''),
(60, 4, 'Updated division deadline', 'project_partition', 23, '2024-11-10 05:52:39', 'Updated deadline for division ID 23 from \'0000-00-00\' to \'\''),
(61, 4, 'Updated division deadline', 'project_partition', 24, '2024-11-10 05:52:39', 'Updated deadline for division ID 24 from \'0000-00-00\' to \'\''),
(62, 4, 'Updated division deadline', 'project_partition', 25, '2024-11-10 05:52:40', 'Updated deadline for division ID 25 from \'0000-00-00\' to \'\''),
(63, 4, 'Updated division deadline', 'project_partition', 26, '2024-11-10 05:52:40', 'Updated deadline for division ID 26 from \'0000-00-00\' to \'\''),
(64, 4, 'Updated division deadline', 'project_partition', 27, '2024-11-10 05:52:40', 'Updated deadline for division ID 27 from \'0000-00-00\' to \'\''),
(65, 4, 'Updated division deadline', 'project_partition', 28, '2024-11-10 05:52:40', 'Updated deadline for division ID 28 from \'0000-00-00\' to \'\''),
(66, 4, 'Updated division deadline', 'project_partition', 29, '2024-11-10 05:52:40', 'Updated deadline for division ID 29 from \'0000-00-00\' to \'\''),
(67, 4, 'Added new project', 'project', 9, '2024-11-10 05:53:39', 'Added project \'testing\''),
(68, 4, 'Updated division deadline', 'project_partition', 30, '2024-11-10 05:54:01', 'Updated deadline for division ID 30 from \'2024-11-11\' to \'2024-11-12\''),
(69, 4, 'Updated project details', 'project', 9, '2024-11-10 05:54:26', 'Project name changed from \'testing\' to \'eman\''),
(70, 4, 'Updated employee details', 'employee', 6, '2024-11-10 06:05:10', 'changed from \'1\' to \'2\''),
(71, 4, 'Updated employee details', 'employee', 6, '2024-11-10 06:07:27', 'IO status changed from \'Inactive\' to \'Active\''),
(72, 4, 'Updated user details', 'user', 1, '2024-11-17 06:59:35', 'Status changed from \'1\' to \'2\''),
(73, 4, 'Updated user details', 'user', 1, '2024-11-17 07:03:00', 'Status changed from \'2\' to \'1\''),
(74, 4, 'Updated team status', 'team', 2, '2024-11-17 07:03:45', 'Team status updated to \'Inactive\''),
(75, 4, 'Updated team status', 'team', 2, '2024-11-17 07:03:53', 'Team status updated to \'Active\''),
(76, 4, 'Updated user details', 'user', 1, '2024-11-17 07:06:18', 'Status changed from \'Active\' to \'Inactive\''),
(77, 4, 'Updated user details', 'user', 1, '2024-11-17 07:06:29', 'Status changed from \'Inactive\' to \'Active\''),
(78, 4, 'Updated user details', 'user', 1, '2024-11-17 07:06:38', 'Password changed'),
(79, 4, 'Updated project details', 'project', 9, '2024-11-17 07:07:19', 'Status changed from \'1\' to \'2\''),
(80, 4, 'Updated project details', 'project', 5, '2024-11-17 07:09:47', 'Team ID changed from \'3\' to \'2\', Status changed from \'Ongoing\' to \'Canceled\''),
(81, 4, 'Updated division deadline', 'project_partition', 12, '2024-11-17 07:09:47', 'Updated deadline for division ID 12 from \'0000-00-00\' to \'\''),
(82, 4, 'Updated division deadline', 'project_partition', 13, '2024-11-17 07:09:47', 'Updated deadline for division ID 13 from \'0000-00-00\' to \'\''),
(83, 4, 'Updated division deadline', 'project_partition', 14, '2024-11-17 07:09:48', 'Updated deadline for division ID 14 from \'0000-00-00\' to \'\''),
(84, 4, 'Updated division deadline', 'project_partition', 15, '2024-11-17 07:09:48', 'Updated deadline for division ID 15 from \'0000-00-00\' to \'\''),
(85, 4, 'Updated division deadline', 'project_partition', 16, '2024-11-17 07:09:48', 'Updated deadline for division ID 16 from \'0000-00-00\' to \'\''),
(86, 4, 'Updated division deadline', 'project_partition', 17, '2024-11-17 07:09:48', 'Updated deadline for division ID 17 from \'0000-00-00\' to \'\''),
(87, 4, 'Updated division deadline', 'project_partition', 18, '2024-11-17 07:09:48', 'Updated deadline for division ID 18 from \'0000-00-00\' to \'\''),
(88, 4, 'Updated division deadline', 'project_partition', 19, '2024-11-17 07:09:48', 'Updated deadline for division ID 19 from \'0000-00-00\' to \'\''),
(89, 4, 'Updated division deadline', 'project_partition', 20, '2024-11-17 07:09:48', 'Updated deadline for division ID 20 from \'0000-00-00\' to \'\''),
(90, 4, 'Updated project details', 'project', 8, '2024-11-17 07:10:11', 'Team ID changed from \'2\' to \'3\', Status changed from \'1\' to \'2\''),
(91, 4, 'Updated division deadline', 'project_partition', 21, '2024-11-17 07:10:11', 'Updated deadline for division ID 21 from \'0000-00-00\' to \'\''),
(92, 4, 'Updated division deadline', 'project_partition', 22, '2024-11-17 07:10:11', 'Updated deadline for division ID 22 from \'0000-00-00\' to \'\''),
(93, 4, 'Updated division deadline', 'project_partition', 23, '2024-11-17 07:10:11', 'Updated deadline for division ID 23 from \'0000-00-00\' to \'\''),
(94, 4, 'Updated division deadline', 'project_partition', 24, '2024-11-17 07:10:11', 'Updated deadline for division ID 24 from \'0000-00-00\' to \'\''),
(95, 4, 'Updated division deadline', 'project_partition', 25, '2024-11-17 07:10:11', 'Updated deadline for division ID 25 from \'0000-00-00\' to \'\''),
(96, 4, 'Updated division deadline', 'project_partition', 26, '2024-11-17 07:10:11', 'Updated deadline for division ID 26 from \'0000-00-00\' to \'\''),
(97, 4, 'Updated division deadline', 'project_partition', 27, '2024-11-17 07:10:11', 'Updated deadline for division ID 27 from \'0000-00-00\' to \'\''),
(98, 4, 'Updated division deadline', 'project_partition', 28, '2024-11-17 07:10:11', 'Updated deadline for division ID 28 from \'0000-00-00\' to \'\''),
(99, 4, 'Updated division deadline', 'project_partition', 29, '2024-11-17 07:10:11', 'Updated deadline for division ID 29 from \'0000-00-00\' to \'\''),
(100, 4, 'Updated project details', 'project', 8, '2024-11-17 07:10:40', 'Status changed from \'2\' to \'1\''),
(101, 4, 'Updated division deadline', 'project_partition', 21, '2024-11-17 07:10:40', 'Updated deadline for division ID 21 from \'0000-00-00\' to \'\''),
(102, 4, 'Updated division deadline', 'project_partition', 22, '2024-11-17 07:10:40', 'Updated deadline for division ID 22 from \'0000-00-00\' to \'\''),
(103, 4, 'Updated division deadline', 'project_partition', 23, '2024-11-17 07:10:40', 'Updated deadline for division ID 23 from \'0000-00-00\' to \'\''),
(104, 4, 'Updated division deadline', 'project_partition', 24, '2024-11-17 07:10:41', 'Updated deadline for division ID 24 from \'0000-00-00\' to \'\''),
(105, 4, 'Updated division deadline', 'project_partition', 25, '2024-11-17 07:10:41', 'Updated deadline for division ID 25 from \'0000-00-00\' to \'\''),
(106, 4, 'Updated division deadline', 'project_partition', 26, '2024-11-17 07:10:41', 'Updated deadline for division ID 26 from \'0000-00-00\' to \'\''),
(107, 4, 'Updated division deadline', 'project_partition', 27, '2024-11-17 07:10:41', 'Updated deadline for division ID 27 from \'0000-00-00\' to \'\''),
(108, 4, 'Updated division deadline', 'project_partition', 28, '2024-11-17 07:10:41', 'Updated deadline for division ID 28 from \'0000-00-00\' to \'\''),
(109, 4, 'Updated division deadline', 'project_partition', 29, '2024-11-17 07:10:41', 'Updated deadline for division ID 29 from \'0000-00-00\' to \'\''),
(110, 4, 'Updated division deadline', 'project_partition', 21, '2024-11-17 07:14:18', 'Updated deadline for division ID 21 from \'0000-00-00\' to \'\''),
(111, 4, 'Updated division deadline', 'project_partition', 22, '2024-11-17 07:14:18', 'Updated deadline for division ID 22 from \'0000-00-00\' to \'\''),
(112, 4, 'Updated division deadline', 'project_partition', 23, '2024-11-17 07:14:18', 'Updated deadline for division ID 23 from \'0000-00-00\' to \'\''),
(113, 4, 'Updated division deadline', 'project_partition', 24, '2024-11-17 07:14:18', 'Updated deadline for division ID 24 from \'0000-00-00\' to \'\''),
(114, 4, 'Updated division deadline', 'project_partition', 25, '2024-11-17 07:14:19', 'Updated deadline for division ID 25 from \'0000-00-00\' to \'\''),
(115, 4, 'Updated division deadline', 'project_partition', 26, '2024-11-17 07:14:19', 'Updated deadline for division ID 26 from \'0000-00-00\' to \'\''),
(116, 4, 'Updated division deadline', 'project_partition', 27, '2024-11-17 07:14:19', 'Updated deadline for division ID 27 from \'0000-00-00\' to \'\''),
(117, 4, 'Updated division deadline', 'project_partition', 28, '2024-11-17 07:14:19', 'Updated deadline for division ID 28 from \'0000-00-00\' to \'\''),
(118, 4, 'Updated division deadline', 'project_partition', 29, '2024-11-17 07:14:19', 'Updated deadline for division ID 29 from \'0000-00-00\' to \'\''),
(119, 4, 'Updated division deadline', 'project_partition', 21, '2024-11-17 07:14:50', 'Updated deadline for division ID 21 from \'0000-00-00\' to \'\''),
(120, 4, 'Updated division deadline', 'project_partition', 22, '2024-11-17 07:14:50', 'Updated deadline for division ID 22 from \'0000-00-00\' to \'\''),
(121, 4, 'Updated division deadline', 'project_partition', 23, '2024-11-17 07:14:50', 'Updated deadline for division ID 23 from \'0000-00-00\' to \'\''),
(122, 4, 'Updated division deadline', 'project_partition', 24, '2024-11-17 07:14:51', 'Updated deadline for division ID 24 from \'0000-00-00\' to \'\''),
(123, 4, 'Updated division deadline', 'project_partition', 25, '2024-11-17 07:14:51', 'Updated deadline for division ID 25 from \'0000-00-00\' to \'\''),
(124, 4, 'Updated division deadline', 'project_partition', 26, '2024-11-17 07:14:51', 'Updated deadline for division ID 26 from \'0000-00-00\' to \'\''),
(125, 4, 'Updated division deadline', 'project_partition', 27, '2024-11-17 07:14:51', 'Updated deadline for division ID 27 from \'0000-00-00\' to \'\''),
(126, 4, 'Updated division deadline', 'project_partition', 28, '2024-11-17 07:14:51', 'Updated deadline for division ID 28 from \'0000-00-00\' to \'\''),
(127, 4, 'Updated division deadline', 'project_partition', 29, '2024-11-17 07:14:51', 'Updated deadline for division ID 29 from \'0000-00-00\' to \'\''),
(128, 4, 'Updated division deadline', 'project_partition', 21, '2024-11-17 07:16:08', 'Updated deadline for division ID 21 from \'0000-00-00\' to \'\''),
(129, 4, 'Updated division deadline', 'project_partition', 22, '2024-11-17 07:16:08', 'Updated deadline for division ID 22 from \'0000-00-00\' to \'\''),
(130, 4, 'Updated division deadline', 'project_partition', 23, '2024-11-17 07:16:08', 'Updated deadline for division ID 23 from \'0000-00-00\' to \'\''),
(131, 4, 'Updated division deadline', 'project_partition', 24, '2024-11-17 07:16:08', 'Updated deadline for division ID 24 from \'0000-00-00\' to \'\''),
(132, 4, 'Updated division deadline', 'project_partition', 25, '2024-11-17 07:16:08', 'Updated deadline for division ID 25 from \'0000-00-00\' to \'\''),
(133, 4, 'Updated division deadline', 'project_partition', 26, '2024-11-17 07:16:08', 'Updated deadline for division ID 26 from \'0000-00-00\' to \'\''),
(134, 4, 'Updated division deadline', 'project_partition', 27, '2024-11-17 07:16:08', 'Updated deadline for division ID 27 from \'0000-00-00\' to \'\''),
(135, 4, 'Updated division deadline', 'project_partition', 28, '2024-11-17 07:16:08', 'Updated deadline for division ID 28 from \'0000-00-00\' to \'\''),
(136, 4, 'Updated division deadline', 'project_partition', 29, '2024-11-17 07:16:08', 'Updated deadline for division ID 29 from \'0000-00-00\' to \'\''),
(137, 4, 'Updated division deadline', 'project_partition', 21, '2024-11-17 07:17:12', 'Updated deadline for division ID 21 from \'0000-00-00\' to \'\''),
(138, 4, 'Updated division deadline', 'project_partition', 22, '2024-11-17 07:17:12', 'Updated deadline for division ID 22 from \'0000-00-00\' to \'\''),
(139, 4, 'Updated division deadline', 'project_partition', 23, '2024-11-17 07:17:12', 'Updated deadline for division ID 23 from \'0000-00-00\' to \'\''),
(140, 4, 'Updated division deadline', 'project_partition', 24, '2024-11-17 07:17:12', 'Updated deadline for division ID 24 from \'0000-00-00\' to \'\''),
(141, 4, 'Updated division deadline', 'project_partition', 25, '2024-11-17 07:17:12', 'Updated deadline for division ID 25 from \'0000-00-00\' to \'\''),
(142, 4, 'Updated division deadline', 'project_partition', 26, '2024-11-17 07:17:12', 'Updated deadline for division ID 26 from \'0000-00-00\' to \'\''),
(143, 4, 'Updated division deadline', 'project_partition', 27, '2024-11-17 07:17:12', 'Updated deadline for division ID 27 from \'0000-00-00\' to \'\''),
(144, 4, 'Updated division deadline', 'project_partition', 28, '2024-11-17 07:17:12', 'Updated deadline for division ID 28 from \'0000-00-00\' to \'\''),
(145, 4, 'Updated division deadline', 'project_partition', 29, '2024-11-17 07:17:12', 'Updated deadline for division ID 29 from \'0000-00-00\' to \'\''),
(146, 4, 'Updated project details', 'project', 9, '2024-11-17 07:17:28', 'Team ID changed from \'2\' to \'3\''),
(147, 4, 'Updated project details', 'project', 9, '2024-11-17 07:17:37', 'Status changed from \'2\' to \'1\''),
(148, 4, 'Updated project details', 'project', 9, '2024-11-17 07:17:50', 'Status changed from \'1\' to \'2\''),
(149, 4, 'Updated project details', 'project', 8, '2024-11-17 07:18:08', 'Team ID changed from \'3\' to \'2\''),
(150, 4, 'Updated division deadline', 'project_partition', 21, '2024-11-17 07:18:08', 'Updated deadline for division ID 21 from \'0000-00-00\' to \'\''),
(151, 4, 'Updated division deadline', 'project_partition', 22, '2024-11-17 07:18:08', 'Updated deadline for division ID 22 from \'0000-00-00\' to \'\''),
(152, 4, 'Updated division deadline', 'project_partition', 23, '2024-11-17 07:18:09', 'Updated deadline for division ID 23 from \'0000-00-00\' to \'\''),
(153, 4, 'Updated division deadline', 'project_partition', 24, '2024-11-17 07:18:09', 'Updated deadline for division ID 24 from \'0000-00-00\' to \'\''),
(154, 4, 'Updated division deadline', 'project_partition', 25, '2024-11-17 07:18:09', 'Updated deadline for division ID 25 from \'0000-00-00\' to \'\''),
(155, 4, 'Updated division deadline', 'project_partition', 26, '2024-11-17 07:18:09', 'Updated deadline for division ID 26 from \'0000-00-00\' to \'\''),
(156, 4, 'Updated division deadline', 'project_partition', 27, '2024-11-17 07:18:09', 'Updated deadline for division ID 27 from \'0000-00-00\' to \'\''),
(157, 4, 'Updated division deadline', 'project_partition', 28, '2024-11-17 07:18:09', 'Updated deadline for division ID 28 from \'0000-00-00\' to \'\''),
(158, 4, 'Updated division deadline', 'project_partition', 29, '2024-11-17 07:18:09', 'Updated deadline for division ID 29 from \'0000-00-00\' to \'\''),
(159, 4, 'Added new project', 'project', 10, '2024-11-17 07:22:14', 'Added project \'test\''),
(160, 4, 'Updated division deadline', 'project_partition', 39, '2024-11-17 07:23:44', 'Updated deadline for division ID 39 from \'0000-00-00\' to \'\''),
(161, 4, 'Updated division deadline', 'project_partition', 40, '2024-11-17 07:23:45', 'Updated deadline for division ID 40 from \'0000-00-00\' to \'\''),
(162, 4, 'Updated division deadline', 'project_partition', 41, '2024-11-17 07:23:45', 'Updated deadline for division ID 41 from \'0000-00-00\' to \'\''),
(163, 4, 'Updated division deadline', 'project_partition', 42, '2024-11-17 07:23:45', 'Updated deadline for division ID 42 from \'0000-00-00\' to \'\''),
(164, 4, 'Updated division deadline', 'project_partition', 43, '2024-11-17 07:23:45', 'Updated deadline for division ID 43 from \'0000-00-00\' to \'\''),
(165, 4, 'Updated division deadline', 'project_partition', 44, '2024-11-17 07:23:45', 'Updated deadline for division ID 44 from \'0000-00-00\' to \'\''),
(166, 4, 'Updated division deadline', 'project_partition', 45, '2024-11-17 07:23:45', 'Updated deadline for division ID 45 from \'0000-00-00\' to \'\''),
(167, 4, 'Updated division deadline', 'project_partition', 46, '2024-11-17 07:23:45', 'Updated deadline for division ID 46 from \'0000-00-00\' to \'\''),
(168, 4, 'Updated division deadline', 'project_partition', 47, '2024-11-17 07:23:45', 'Updated deadline for division ID 47 from \'0000-00-00\' to \'\''),
(169, 4, 'Updated project details', 'project', 10, '2024-11-17 07:24:00', 'Status changed from \'Ongoing\' to \'Finished\''),
(170, 4, 'Updated division deadline', 'project_partition', 39, '2024-11-17 07:24:00', 'Updated deadline for division ID 39 from \'0000-00-00\' to \'\''),
(171, 4, 'Updated division deadline', 'project_partition', 40, '2024-11-17 07:24:01', 'Updated deadline for division ID 40 from \'0000-00-00\' to \'\''),
(172, 4, 'Updated division deadline', 'project_partition', 41, '2024-11-17 07:24:01', 'Updated deadline for division ID 41 from \'0000-00-00\' to \'\''),
(173, 4, 'Updated division deadline', 'project_partition', 42, '2024-11-17 07:24:01', 'Updated deadline for division ID 42 from \'0000-00-00\' to \'\''),
(174, 4, 'Updated division deadline', 'project_partition', 43, '2024-11-17 07:24:01', 'Updated deadline for division ID 43 from \'0000-00-00\' to \'\''),
(175, 4, 'Updated division deadline', 'project_partition', 44, '2024-11-17 07:24:01', 'Updated deadline for division ID 44 from \'0000-00-00\' to \'\''),
(176, 4, 'Updated division deadline', 'project_partition', 45, '2024-11-17 07:24:01', 'Updated deadline for division ID 45 from \'0000-00-00\' to \'\''),
(177, 4, 'Updated division deadline', 'project_partition', 46, '2024-11-17 07:24:01', 'Updated deadline for division ID 46 from \'0000-00-00\' to \'\''),
(178, 4, 'Updated division deadline', 'project_partition', 47, '2024-11-17 07:24:01', 'Updated deadline for division ID 47 from \'0000-00-00\' to \'\''),
(179, 4, 'Updated project details', 'project', 10, '2024-11-17 07:28:05', 'Status changed from \'Finished\' to \'Ongoing\''),
(180, 4, 'Updated division deadline', 'project_partition', 39, '2024-11-17 07:28:05', 'Updated deadline for division ID 39 from \'0000-00-00\' to \'\''),
(181, 4, 'Updated division deadline', 'project_partition', 40, '2024-11-17 07:28:05', 'Updated deadline for division ID 40 from \'0000-00-00\' to \'\''),
(182, 4, 'Updated division deadline', 'project_partition', 41, '2024-11-17 07:28:05', 'Updated deadline for division ID 41 from \'0000-00-00\' to \'\''),
(183, 4, 'Updated division deadline', 'project_partition', 42, '2024-11-17 07:28:05', 'Updated deadline for division ID 42 from \'0000-00-00\' to \'\''),
(184, 4, 'Updated division deadline', 'project_partition', 43, '2024-11-17 07:28:05', 'Updated deadline for division ID 43 from \'0000-00-00\' to \'\''),
(185, 4, 'Updated division deadline', 'project_partition', 44, '2024-11-17 07:28:05', 'Updated deadline for division ID 44 from \'0000-00-00\' to \'\''),
(186, 4, 'Updated division deadline', 'project_partition', 45, '2024-11-17 07:28:05', 'Updated deadline for division ID 45 from \'0000-00-00\' to \'\''),
(187, 4, 'Updated division deadline', 'project_partition', 46, '2024-11-17 07:28:05', 'Updated deadline for division ID 46 from \'0000-00-00\' to \'\''),
(188, 4, 'Updated division deadline', 'project_partition', 47, '2024-11-17 07:28:05', 'Updated deadline for division ID 47 from \'0000-00-00\' to \'\''),
(189, 4, 'Updated project details', 'project', 10, '2024-11-17 07:28:23', 'Status changed from \'Ongoing\' to \'Finished\''),
(190, 4, 'Updated division deadline', 'project_partition', 39, '2024-11-17 07:28:23', 'Updated deadline for division ID 39 from \'0000-00-00\' to \'\''),
(191, 4, 'Updated division deadline', 'project_partition', 40, '2024-11-17 07:28:23', 'Updated deadline for division ID 40 from \'0000-00-00\' to \'\''),
(192, 4, 'Updated division deadline', 'project_partition', 41, '2024-11-17 07:28:23', 'Updated deadline for division ID 41 from \'0000-00-00\' to \'\''),
(193, 4, 'Updated division deadline', 'project_partition', 42, '2024-11-17 07:28:23', 'Updated deadline for division ID 42 from \'0000-00-00\' to \'\''),
(194, 4, 'Updated division deadline', 'project_partition', 43, '2024-11-17 07:28:23', 'Updated deadline for division ID 43 from \'0000-00-00\' to \'\''),
(195, 4, 'Updated division deadline', 'project_partition', 44, '2024-11-17 07:28:23', 'Updated deadline for division ID 44 from \'0000-00-00\' to \'\''),
(196, 4, 'Updated division deadline', 'project_partition', 45, '2024-11-17 07:28:23', 'Updated deadline for division ID 45 from \'0000-00-00\' to \'\''),
(197, 4, 'Updated division deadline', 'project_partition', 46, '2024-11-17 07:28:23', 'Updated deadline for division ID 46 from \'0000-00-00\' to \'\''),
(198, 4, 'Updated division deadline', 'project_partition', 47, '2024-11-17 07:28:24', 'Updated deadline for division ID 47 from \'0000-00-00\' to \'\''),
(199, 4, 'Updated project details', 'project', 10, '2024-11-17 07:36:33', 'Status changed from \'Finished\' to \'Ongoing\''),
(200, 4, 'Updated project details', 'project', 10, '2024-11-17 07:37:04', 'Status changed from \'Ongoing\' to \'Finished\''),
(201, 4, 'Updated project details', 'project', 10, '2024-11-17 07:37:18', 'Status changed from \'Finished\' to \'Ongoing\''),
(202, 4, 'Updated division deadline', 'project_partition', 39, '2024-11-17 07:43:52', 'Updated deadline for division ID 39 from \'0000-00-00\' to \'2024-11-07\''),
(203, 4, 'Updated division deadline', 'project_partition', 40, '2024-11-17 07:43:52', 'Updated deadline for division ID 40 from \'0000-00-00\' to \'\''),
(204, 4, 'Updated division deadline', 'project_partition', 41, '2024-11-17 07:43:52', 'Updated deadline for division ID 41 from \'0000-00-00\' to \'\''),
(205, 4, 'Updated division deadline', 'project_partition', 42, '2024-11-17 07:43:52', 'Updated deadline for division ID 42 from \'0000-00-00\' to \'\''),
(206, 4, 'Updated division deadline', 'project_partition', 43, '2024-11-17 07:43:52', 'Updated deadline for division ID 43 from \'0000-00-00\' to \'\''),
(207, 4, 'Updated division deadline', 'project_partition', 44, '2024-11-17 07:43:52', 'Updated deadline for division ID 44 from \'0000-00-00\' to \'\''),
(208, 4, 'Updated division deadline', 'project_partition', 45, '2024-11-17 07:43:52', 'Updated deadline for division ID 45 from \'0000-00-00\' to \'\''),
(209, 4, 'Updated division deadline', 'project_partition', 46, '2024-11-17 07:43:53', 'Updated deadline for division ID 46 from \'0000-00-00\' to \'\''),
(210, 4, 'Updated division deadline', 'project_partition', 47, '2024-11-17 07:43:53', 'Updated deadline for division ID 47 from \'0000-00-00\' to \'\''),
(211, 4, 'Updated division deadline', 'project_partition', 40, '2024-11-17 07:46:01', 'Updated deadline for division ID 40 from \'0000-00-00\' to \'2024-11-18\''),
(212, 4, 'Updated division deadline', 'project_partition', 41, '2024-11-17 07:46:01', 'Updated deadline for division ID 41 from \'0000-00-00\' to \'\''),
(213, 4, 'Updated division deadline', 'project_partition', 42, '2024-11-17 07:46:01', 'Updated deadline for division ID 42 from \'0000-00-00\' to \'\''),
(214, 4, 'Updated division deadline', 'project_partition', 43, '2024-11-17 07:46:01', 'Updated deadline for division ID 43 from \'0000-00-00\' to \'\''),
(215, 4, 'Updated division deadline', 'project_partition', 44, '2024-11-17 07:46:01', 'Updated deadline for division ID 44 from \'0000-00-00\' to \'\''),
(216, 4, 'Updated division deadline', 'project_partition', 45, '2024-11-17 07:46:01', 'Updated deadline for division ID 45 from \'0000-00-00\' to \'\''),
(217, 4, 'Updated division deadline', 'project_partition', 46, '2024-11-17 07:46:01', 'Updated deadline for division ID 46 from \'0000-00-00\' to \'\''),
(218, 4, 'Updated division deadline', 'project_partition', 47, '2024-11-17 07:46:01', 'Updated deadline for division ID 47 from \'0000-00-00\' to \'\''),
(219, 4, 'Updated project details', 'project', 10, '2024-11-17 07:46:23', 'Status changed from \'Ongoing\' to \'Finished\''),
(220, 4, 'Updated division deadline', 'project_partition', 41, '2024-11-17 07:46:23', 'Updated deadline for division ID 41 from \'0000-00-00\' to \'\''),
(221, 4, 'Updated division deadline', 'project_partition', 42, '2024-11-17 07:46:23', 'Updated deadline for division ID 42 from \'0000-00-00\' to \'\''),
(222, 4, 'Updated division deadline', 'project_partition', 43, '2024-11-17 07:46:23', 'Updated deadline for division ID 43 from \'0000-00-00\' to \'\''),
(223, 4, 'Updated division deadline', 'project_partition', 44, '2024-11-17 07:46:23', 'Updated deadline for division ID 44 from \'0000-00-00\' to \'\''),
(224, 4, 'Updated division deadline', 'project_partition', 45, '2024-11-17 07:46:23', 'Updated deadline for division ID 45 from \'0000-00-00\' to \'\''),
(225, 4, 'Updated division deadline', 'project_partition', 46, '2024-11-17 07:46:23', 'Updated deadline for division ID 46 from \'0000-00-00\' to \'\''),
(226, 4, 'Updated division deadline', 'project_partition', 47, '2024-11-17 07:46:23', 'Updated deadline for division ID 47 from \'0000-00-00\' to \'\''),
(227, 4, 'Updated project details', 'project', 10, '2024-11-17 07:46:37', 'Status changed from \'Finished\' to \'Ongoing\''),
(228, 4, 'Updated division deadline', 'project_partition', 41, '2024-11-17 07:46:37', 'Updated deadline for division ID 41 from \'0000-00-00\' to \'\''),
(229, 4, 'Updated division deadline', 'project_partition', 42, '2024-11-17 07:46:37', 'Updated deadline for division ID 42 from \'0000-00-00\' to \'\''),
(230, 4, 'Updated division deadline', 'project_partition', 43, '2024-11-17 07:46:37', 'Updated deadline for division ID 43 from \'0000-00-00\' to \'\''),
(231, 4, 'Updated division deadline', 'project_partition', 44, '2024-11-17 07:46:37', 'Updated deadline for division ID 44 from \'0000-00-00\' to \'\''),
(232, 4, 'Updated division deadline', 'project_partition', 45, '2024-11-17 07:46:37', 'Updated deadline for division ID 45 from \'0000-00-00\' to \'\''),
(233, 4, 'Updated division deadline', 'project_partition', 46, '2024-11-17 07:46:37', 'Updated deadline for division ID 46 from \'0000-00-00\' to \'\''),
(234, 4, 'Updated division deadline', 'project_partition', 47, '2024-11-17 07:46:37', 'Updated deadline for division ID 47 from \'0000-00-00\' to \'\''),
(235, 4, 'Updated project details', 'project', 9, '2024-11-17 07:51:48', 'Team ID changed from \'3\' to \'2\', Status changed from \'2\' to \'1\', Status changed from \'Finished\' to \'Ongoing\''),
(236, 4, 'Updated project details', 'project', 9, '2024-11-17 07:52:28', 'Status changed from \'1\' to \'2\', Status changed from \'Ongoing\' to \'Finished\''),
(237, 4, 'Updated project details', 'project', 9, '2024-11-17 07:53:14', 'Status changed from \'Finished\' to \'Ongoing\''),
(238, 4, 'Updated division deadline', 'project_partition', 38, '2024-11-17 07:59:31', 'Updated deadline for division ID 38 from \'2024-11-19\' to \'\''),
(239, 4, 'Updated division deadline', 'project_partition', 38, '2024-11-17 07:59:58', 'Updated deadline for division ID 38 from \'0000-00-00\' to \'2024-11-19\''),
(240, 4, 'Updated project details', 'project', 10, '2024-11-17 08:00:26', 'Status changed from \'Ongoing\' to \'Finished\''),
(241, 4, 'Updated division deadline', 'project_partition', 41, '2024-11-17 08:00:26', 'Updated deadline for division ID 41 from \'0000-00-00\' to \'\''),
(242, 4, 'Updated division deadline', 'project_partition', 42, '2024-11-17 08:00:26', 'Updated deadline for division ID 42 from \'0000-00-00\' to \'\''),
(243, 4, 'Updated division deadline', 'project_partition', 43, '2024-11-17 08:00:26', 'Updated deadline for division ID 43 from \'0000-00-00\' to \'\''),
(244, 4, 'Updated division deadline', 'project_partition', 44, '2024-11-17 08:00:26', 'Updated deadline for division ID 44 from \'0000-00-00\' to \'\''),
(245, 4, 'Updated division deadline', 'project_partition', 45, '2024-11-17 08:00:26', 'Updated deadline for division ID 45 from \'0000-00-00\' to \'\''),
(246, 4, 'Updated division deadline', 'project_partition', 46, '2024-11-17 08:00:26', 'Updated deadline for division ID 46 from \'0000-00-00\' to \'\''),
(247, 4, 'Updated division deadline', 'project_partition', 47, '2024-11-17 08:00:26', 'Updated deadline for division ID 47 from \'0000-00-00\' to \'\''),
(248, 4, 'Updated project details', 'project', 10, '2024-11-17 08:02:46', 'Status changed from \'Finished\' to \'Ongoing\''),
(249, 4, 'Updated division deadline', 'project_partition', 41, '2024-11-17 08:02:46', 'Updated deadline for division ID 41 from \'0000-00-00\' to \'\''),
(250, 4, 'Updated division deadline', 'project_partition', 42, '2024-11-17 08:02:46', 'Updated deadline for division ID 42 from \'0000-00-00\' to \'\''),
(251, 4, 'Updated division deadline', 'project_partition', 43, '2024-11-17 08:02:46', 'Updated deadline for division ID 43 from \'0000-00-00\' to \'\''),
(252, 4, 'Updated division deadline', 'project_partition', 44, '2024-11-17 08:02:46', 'Updated deadline for division ID 44 from \'0000-00-00\' to \'\''),
(253, 4, 'Updated division deadline', 'project_partition', 45, '2024-11-17 08:02:46', 'Updated deadline for division ID 45 from \'0000-00-00\' to \'\''),
(254, 4, 'Updated division deadline', 'project_partition', 46, '2024-11-17 08:02:46', 'Updated deadline for division ID 46 from \'0000-00-00\' to \'\''),
(255, 4, 'Updated division deadline', 'project_partition', 47, '2024-11-17 08:02:46', 'Updated deadline for division ID 47 from \'0000-00-00\' to \'\''),
(256, 4, 'Added new project', 'project', 11, '2024-11-17 08:03:43', 'Added project \'by\''),
(257, 4, 'Updated division deadline', 'project_partition', 55, '2024-11-17 08:04:02', 'Updated deadline for division ID 55 from \'2024-11-25\' to \'2024-11-26\''),
(258, 4, 'Updated division deadline', 'project_partition', 56, '2024-11-17 08:04:02', 'Updated deadline for division ID 56 from \'0000-00-00\' to \'\''),
(259, 4, 'Updated division deadline', 'project_partition', 56, '2024-11-17 08:05:18', 'Updated deadline for division ID 56 from \'0000-00-00\' to \'2024-11-28\''),
(260, 4, 'Updated division deadline', 'project_partition', 48, '2024-11-17 08:05:45', 'Updated deadline for division ID 48 from \'2024-11-18\' to \'2024-11-19\''),
(261, 4, 'Added project progress', 'project_progress', 22, '2024-11-17 08:07:55', 'Added progress for division \'Unknown Division\' with progress set to \'10%\' and remarks: \'d\''),
(262, 4, 'Added project progress', 'project_progress', 23, '2024-11-17 08:10:54', 'Added progress for division \'Unknown Division\' with progress set to \'10%\' and remarks: \'a\''),
(263, 4, 'Added project progress', 'project_progress', 24, '2024-11-17 08:12:49', 'Added progress for division ID \'49\' (name not found) with progress set to \'10%\' and remarks: \'x\''),
(264, 4, 'Added project progress', 'project_progress', 25, '2024-11-17 08:19:57', 'Added progress for division \'Division ID \'48\' (name not found)\' with progress set to \'10%\' and remarks: \'q\''),
(265, 4, 'Added project progress', 'project_progress', 26, '2024-11-17 08:42:19', 'Added progress for division \'Unknown Division\' with progress set to \'10%\' and remarks: \'3\''),
(266, 4, 'Added project progress', 'project_progress', 27, '2024-11-17 08:44:11', 'Added progress for division \'Division ID \'49\' (name not found)\' with progress set to \'10%\' and remarks: \'bvbv\''),
(267, 4, 'Added project progress', 'project_progress', 28, '2024-11-17 08:55:54', 'Added progress for division \'Presentation\' with progress set to \'10%\' and remarks: \'test\''),
(268, 4, 'Added project progress', 'project_progress', 29, '2024-11-17 08:56:38', 'Added progress for division \'Closed Sales\' with progress set to \'90%\' and remarks: \'TANGINA GAGANA KANA BA?\''),
(269, 4, 'Updated project progress', 'project_progress', 29, '2024-11-17 09:00:07', 'Updated progress for division \'Closed Sales\': Progress changed from \'90%\' to \'40%\''),
(270, 4, 'Updated project progress', 'project_progress', 29, '2024-11-17 09:01:36', 'Updated progress for division \'Closed Sales\': Remarks changed from \'TANGINA GAGANA KANA BA?\' to \'TANGINA GAGANA KANA BA  sss?\''),
(271, 4, 'Added new project', 'project', 12, '2024-11-18 03:18:43', 'Added project \'test\''),
(272, 4, 'Added new project', 'project', 13, '2024-11-18 03:18:44', 'Added project \'test\''),
(273, 4, 'Added new project', 'project', 14, '2024-11-18 03:39:52', 'Added project \'d\''),
(274, 4, 'Added new project', 'project', 15, '2024-11-18 04:06:46', 'Added project \'test\''),
(275, 4, 'Updated project details', 'project', 15, '2024-11-18 04:19:20', 'Deadline changed from \'2024-12-31\' to \'2024-11-30\', Start date changed from \'2024-12-01\' to \'2024-11-01\', Team ID changed from \'2\' to \'\', Status changed from \'Ongoing\' to \'\''),
(276, 4, 'Updated division deadline', 'project_partition', 84, '2024-11-18 04:19:20', 'Updated deadline for division ID 84 from \'0000-00-00\' to \'\''),
(277, 4, 'Updated division deadline', 'project_partition', 85, '2024-11-18 04:19:20', 'Updated deadline for division ID 85 from \'0000-00-00\' to \'\''),
(278, 4, 'Updated division deadline', 'project_partition', 86, '2024-11-18 04:19:20', 'Updated deadline for division ID 86 from \'0000-00-00\' to \'\''),
(279, 4, 'Updated division deadline', 'project_partition', 87, '2024-11-18 04:19:20', 'Updated deadline for division ID 87 from \'0000-00-00\' to \'\''),
(280, 4, 'Updated division deadline', 'project_partition', 88, '2024-11-18 04:19:20', 'Updated deadline for division ID 88 from \'0000-00-00\' to \'\''),
(281, 4, 'Updated division deadline', 'project_partition', 89, '2024-11-18 04:19:20', 'Updated deadline for division ID 89 from \'0000-00-00\' to \'\''),
(282, 4, 'Updated division deadline', 'project_partition', 90, '2024-11-18 04:19:20', 'Updated deadline for division ID 90 from \'0000-00-00\' to \'\''),
(283, 4, 'Updated division deadline', 'project_partition', 91, '2024-11-18 04:19:20', 'Updated deadline for division ID 91 from \'0000-00-00\' to \'\''),
(284, 4, 'Updated division deadline', 'project_partition', 92, '2024-11-18 04:19:20', 'Updated deadline for division ID 92 from \'0000-00-00\' to \'\''),
(285, 4, 'Updated project progress', 'project_progress', 15, '2024-11-18 04:19:20', 'Updated progress for division \'Unknown Division\': '),
(286, 4, 'Updated project details', 'project', 14, '2024-11-18 04:19:56', 'Project name changed from \'d\' to \'ytytytyt\', License changed from \'\' to \'s\', Location changed from \'\' to \'s\', Cost changed from \'\' to \'10,000.50\', Team ID changed from \'3\' to \'\', Status changed from \'Ongoing\' to \'\''),
(287, 4, 'Updated division deadline', 'project_partition', 75, '2024-11-18 04:19:56', 'Updated deadline for division ID 75 from \'2024-12-31\' to \'\''),
(288, 4, 'Updated division deadline', 'project_partition', 76, '2024-11-18 04:19:56', 'Updated deadline for division ID 76 from \'0000-00-00\' to \'\''),
(289, 4, 'Updated division deadline', 'project_partition', 77, '2024-11-18 04:19:56', 'Updated deadline for division ID 77 from \'0000-00-00\' to \'\''),
(290, 4, 'Updated division deadline', 'project_partition', 78, '2024-11-18 04:19:56', 'Updated deadline for division ID 78 from \'0000-00-00\' to \'\''),
(291, 4, 'Updated division deadline', 'project_partition', 79, '2024-11-18 04:19:56', 'Updated deadline for division ID 79 from \'0000-00-00\' to \'\''),
(292, 4, 'Updated division deadline', 'project_partition', 80, '2024-11-18 04:19:56', 'Updated deadline for division ID 80 from \'0000-00-00\' to \'\''),
(293, 4, 'Updated division deadline', 'project_partition', 81, '2024-11-18 04:19:56', 'Updated deadline for division ID 81 from \'0000-00-00\' to \'\''),
(294, 4, 'Updated division deadline', 'project_partition', 82, '2024-11-18 04:19:56', 'Updated deadline for division ID 82 from \'0000-00-00\' to \'\''),
(295, 4, 'Updated division deadline', 'project_partition', 83, '2024-11-18 04:19:56', 'Updated deadline for division ID 83 from \'0000-00-00\' to \'\''),
(296, 4, 'Updated project progress', 'project_progress', 14, '2024-11-18 04:19:56', 'Updated progress for division \'Unknown Division\': '),
(297, 4, 'Added new project', 'project', 16, '2024-11-18 04:30:04', 'Added project \'qqqqq\''),
(298, 4, 'Updated project details', 'project', 16, '2024-11-18 04:42:04', 'Team ID changed from \'2\' to \'\', Status changed from \'Ongoing\' to \'\''),
(299, 4, 'Updated division deadline', 'project_partition', 93, '2024-11-18 04:42:04', 'Updated deadline for division ID 93 from \'0000-00-00\' to \'2024-11-01\''),
(300, 4, 'Updated division deadline', 'project_partition', 94, '2024-11-18 04:42:04', 'Updated deadline for division ID 94 from \'0000-00-00\' to \'2024-11-01\''),
(301, 4, 'Updated division deadline', 'project_partition', 95, '2024-11-18 04:42:04', 'Updated deadline for division ID 95 from \'0000-00-00\' to \'2024-11-09\''),
(302, 4, 'Updated division deadline', 'project_partition', 96, '2024-11-18 04:42:04', 'Updated deadline for division ID 96 from \'0000-00-00\' to \'\''),
(303, 4, 'Updated division deadline', 'project_partition', 97, '2024-11-18 04:42:04', 'Updated deadline for division ID 97 from \'0000-00-00\' to \'\''),
(304, 4, 'Updated division deadline', 'project_partition', 98, '2024-11-18 04:42:04', 'Updated deadline for division ID 98 from \'0000-00-00\' to \'\''),
(305, 4, 'Updated division deadline', 'project_partition', 99, '2024-11-18 04:42:04', 'Updated deadline for division ID 99 from \'0000-00-00\' to \'\''),
(306, 4, 'Updated division deadline', 'project_partition', 100, '2024-11-18 04:42:04', 'Updated deadline for division ID 100 from \'0000-00-00\' to \'\''),
(307, 4, 'Updated division deadline', 'project_partition', 101, '2024-11-18 04:42:04', 'Updated deadline for division ID 101 from \'0000-00-00\' to \'\''),
(308, 4, 'Updated project progress', 'project_progress', 16, '2024-11-18 04:42:04', 'Updated progress for division \'Unknown Division\': '),
(309, 4, 'Updated project details', 'project', 13, '2024-11-18 04:45:56', 'Team ID changed from \'3\' to \'\', Status changed from \'Ongoing\' to \'\''),
(310, 4, 'Updated division deadline', 'project_partition', 66, '2024-11-18 04:45:56', 'Updated deadline for division ID 66 from \'2024-12-22\' to \'2024-11-27\''),
(311, 4, 'Updated division deadline', 'project_partition', 67, '2024-11-18 04:45:57', 'Updated deadline for division ID 67 from \'2024-10-01\' to \'2024-11-29\''),
(312, 4, 'Updated division deadline', 'project_partition', 68, '2024-11-18 04:45:57', 'Updated deadline for division ID 68 from \'0000-00-00\' to \'\''),
(313, 4, 'Updated division deadline', 'project_partition', 69, '2024-11-18 04:45:57', 'Updated deadline for division ID 69 from \'0000-00-00\' to \'\''),
(314, 4, 'Updated division deadline', 'project_partition', 70, '2024-11-18 04:45:57', 'Updated deadline for division ID 70 from \'0000-00-00\' to \'\''),
(315, 4, 'Updated division deadline', 'project_partition', 71, '2024-11-18 04:45:57', 'Updated deadline for division ID 71 from \'0000-00-00\' to \'\''),
(316, 4, 'Updated division deadline', 'project_partition', 72, '2024-11-18 04:45:57', 'Updated deadline for division ID 72 from \'0000-00-00\' to \'\''),
(317, 4, 'Updated division deadline', 'project_partition', 73, '2024-11-18 04:45:57', 'Updated deadline for division ID 73 from \'0000-00-00\' to \'\''),
(318, 4, 'Updated division deadline', 'project_partition', 74, '2024-11-18 04:45:57', 'Updated deadline for division ID 74 from \'0000-00-00\' to \'\''),
(319, 4, 'Updated project progress', 'project_progress', 13, '2024-11-18 04:45:57', 'Updated progress for division \'Unknown Division\': '),
(320, 4, 'Updated project details', 'project', 12, '2024-11-18 04:46:16', 'Team ID changed from \'3\' to \'\', Status changed from \'Ongoing\' to \'\''),
(321, 4, 'Updated division deadline', 'project_partition', 57, '2024-11-18 04:46:16', 'Updated deadline for division ID 57 from \'2024-12-22\' to \'2024-11-19\''),
(322, 4, 'Updated division deadline', 'project_partition', 58, '2024-11-18 04:46:16', 'Updated deadline for division ID 58 from \'2024-10-01\' to \'2024-11-20\''),
(323, 4, 'Updated division deadline', 'project_partition', 59, '2024-11-18 04:46:17', 'Updated deadline for division ID 59 from \'0000-00-00\' to \'\''),
(324, 4, 'Updated division deadline', 'project_partition', 60, '2024-11-18 04:46:17', 'Updated deadline for division ID 60 from \'0000-00-00\' to \'\''),
(325, 4, 'Updated division deadline', 'project_partition', 61, '2024-11-18 04:46:17', 'Updated deadline for division ID 61 from \'0000-00-00\' to \'\''),
(326, 4, 'Updated division deadline', 'project_partition', 62, '2024-11-18 04:46:17', 'Updated deadline for division ID 62 from \'0000-00-00\' to \'\''),
(327, 4, 'Updated division deadline', 'project_partition', 63, '2024-11-18 04:46:17', 'Updated deadline for division ID 63 from \'0000-00-00\' to \'\''),
(328, 4, 'Updated division deadline', 'project_partition', 64, '2024-11-18 04:46:17', 'Updated deadline for division ID 64 from \'0000-00-00\' to \'\''),
(329, 4, 'Updated division deadline', 'project_partition', 65, '2024-11-18 04:46:17', 'Updated deadline for division ID 65 from \'0000-00-00\' to \'\''),
(330, 4, 'Updated project progress', 'project_progress', 12, '2024-11-18 04:46:17', 'Updated progress for division \'Unknown Division\': '),
(331, 4, 'Updated division deadline', 'project_partition', 48, '2024-11-18 04:47:04', 'Updated deadline for division ID 48 from \'2024-11-19\' to \'2024-11-18\''),
(332, 4, 'Updated project progress', 'project_progress', 11, '2024-11-18 04:47:04', 'Updated progress for division \'Unknown Division\': '),
(333, 4, 'Updated division deadline', 'project_partition', 48, '2024-11-18 04:47:17', 'Updated deadline for division ID 48 from \'2024-11-18\' to \'2024-11-19\''),
(334, 4, 'Updated project progress', 'project_progress', 11, '2024-11-18 04:47:17', 'Updated progress for division \'Unknown Division\': '),
(335, 4, 'Updated project details', 'project', 11, '2024-11-18 04:56:40', 'Team ID changed from \'2\' to \'\''),
(336, 4, 'Updated project progress', 'project_progress', 11, '2024-11-18 04:56:40', 'Updated progress for division \'Unknown Division\': '),
(337, 4, 'Updated project details', 'project', 11, '2024-11-18 04:56:49', 'Team ID changed from \'0\' to \'\', Status changed from \'Ongoing\' to \'Finished\''),
(338, 4, 'Updated project progress', 'project_progress', 11, '2024-11-18 04:56:49', 'Updated progress for division \'Unknown Division\': '),
(339, 4, 'Updated project details', 'project', 11, '2024-11-18 04:57:03', 'Team ID changed from \'0\' to \'\', Status changed from \'Finished\' to \'Ongoing\''),
(340, 4, 'Updated project progress', 'project_progress', 11, '2024-11-18 04:57:03', 'Updated progress for division \'Unknown Division\': '),
(341, 4, 'Updated project details', 'project', 11, '2024-11-18 04:57:52', 'Team ID changed from \'0\' to \'2\''),
(342, 4, 'Updated project progress', 'project_progress', 11, '2024-11-18 04:57:52', 'Updated progress for division \'Unknown Division\': '),
(343, 4, 'Updated project progress', 'project_progress', 11, '2024-11-18 04:58:02', 'Updated progress for division \'Unknown Division\': '),
(344, 4, 'Updated division deadline', 'project_partition', 48, '2024-11-18 05:08:56', 'Updated deadline for division ID 48 from \'2024-11-19\' to \'2024-11-17\''),
(345, 4, 'Updated project progress', 'project_progress', 11, '2024-11-18 05:08:56', 'Updated progress for division \'Unknown Division\': '),
(346, 4, 'Updated division deadline', 'project_partition', 48, '2024-11-18 05:09:04', 'Updated deadline for division ID 48 from \'2024-11-17\' to \'2024-11-18\''),
(347, 4, 'Updated project progress', 'project_progress', 11, '2024-11-18 05:09:04', 'Updated progress for division \'Unknown Division\': ');
INSERT INTO `audit_logs` (`log_id`, `user_id`, `action`, `entity_type`, `entity_id`, `timestamp`, `details`) VALUES
(348, 4, 'Updated division deadline', 'project_partition', 48, '2024-11-18 05:09:41', 'Updated deadline for division ID 48 from \'2024-11-18\' to \'2024-11-17\''),
(349, 4, 'Updated project progress', 'project_progress', 11, '2024-11-18 05:09:42', 'Updated progress for division \'Unknown Division\': '),
(350, 4, 'Added new project', 'project', 17, '2024-11-18 05:11:39', 'Added project \'FULL TEST\''),
(351, 4, 'Updated project details', 'project', 17, '2024-11-18 05:11:52', 'Location changed from \'\' to \'FULL TEST\''),
(352, 4, 'Updated project progress', 'project_progress', 17, '2024-11-18 05:11:53', 'Updated progress for division \'Unknown Division\': '),
(353, 4, 'Added project progress', 'project_progress', 30, '2024-11-18 05:55:13', 'Added progress for division \'Development\' with progress set to \'30%\' and remarks: \'dsa\''),
(354, 4, 'Added project progress', 'project_progress', 31, '2024-11-18 05:55:23', 'Added progress for division \'QA / iUAT\' with progress set to \'41%\' and remarks: \'d\''),
(355, 4, 'Added project progress', 'project_progress', 32, '2024-11-18 05:55:27', 'Added progress for division \'POC - Installation/Deployment\' with progress set to \'80%\' and remarks: \'s\''),
(356, 4, 'Added project progress', 'project_progress', 33, '2024-11-18 05:55:31', 'Added progress for division \'PO\' with progress set to \'20%\' and remarks: \'d\''),
(357, 4, 'Added project progress', 'project_progress', 34, '2024-11-18 05:55:35', 'Added progress for division \'Closed Sales\' with progress set to \'80%\' and remarks: \'a\''),
(358, 4, 'Added project progress', 'project_progress', 35, '2024-11-18 05:55:45', 'Added progress for division \'Presentation\' with progress set to \'100%\' and remarks: \'da\''),
(359, 4, 'Added project progress', 'project_progress', 36, '2024-11-18 05:55:55', 'Added progress for division \'QA / iUAT\' with progress set to \'80%\' and remarks: \'da\''),
(360, 4, 'Added project progress', 'project_progress', 37, '2024-11-18 05:55:58', 'Added progress for division \'Development\' with progress set to \'90%\' and remarks: \'da\''),
(361, 4, 'Added project progress', 'project_progress', 38, '2024-11-18 05:56:09', 'Added progress for division \'Presentation\' with progress set to \'30%\' and remarks: \'a\''),
(362, 4, 'Added project progress', 'project_progress', 39, '2024-11-18 05:56:13', 'Added progress for division \'UAT\' with progress set to \'80%\' and remarks: \'d\''),
(363, 4, 'Added project progress', 'project_progress', 40, '2024-11-18 05:56:18', 'Added progress for division \'POC - Installation/Deployment\' with progress set to \'80%\' and remarks: \'a\''),
(364, 4, 'Added project progress', 'project_progress', 41, '2024-11-18 05:56:24', 'Added progress for division \'POC - Production\' with progress set to \'70d%\' and remarks: \'a\''),
(365, 4, 'Added project progress', 'project_progress', 42, '2024-11-18 05:56:29', 'Added progress for division \'PO\' with progress set to \'20%\' and remarks: \'d\''),
(366, 4, 'Added project progress', 'project_progress', 43, '2024-11-18 05:56:34', 'Added progress for division \'Closed Sales\' with progress set to \'56%\' and remarks: \'d\''),
(367, 4, 'Added new project', 'project', 18, '2024-11-24 13:53:54', 'Added project \'test notif\''),
(368, 4, 'Added new user', 'user', 6, '2024-11-24 15:34:59', NULL),
(369, 4, 'Added new employee', 'employee', 7, '2024-11-24 16:12:26', 'Added employee tobi tobi'),
(370, 4, 'Updated project details', 'project', 11, '2024-11-24 16:13:28', 'Deadline changed from \'2024-11-30\' to \'2024-12-31\''),
(371, 4, 'Updated division deadline', 'project_partition', 48, '2024-11-24 16:13:28', 'Updated deadline for division ID 48 from \'2024-11-22\' to \'2024-11-23\''),
(372, 4, 'Updated project progress', 'project_progress', 11, '2024-11-24 16:13:28', 'Updated progress for division \'Unknown Division\': '),
(373, 4, 'Added project progress', 'project_progress', 44, '2024-11-24 16:13:52', 'Added progress for division \'Presentation\' with progress set to \'10%\' and remarks: \'dada\''),
(374, 4, 'Updated project progress', 'project_progress', 44, '2024-11-24 16:14:14', 'Updated progress for division \'Presentation\': Progress changed from \'10%\' to \'30%\', Remarks changed from \'dada\' to \'dadas\''),
(375, 4, 'Added new user', 'user', 7, '2024-11-24 16:17:14', NULL),
(376, 4, 'Updated user details', 'user', 7, '2024-11-24 16:17:52', 'User type changed from \'1\' to \'2\''),
(377, 4, 'Updated project progress', 'project_progress', NULL, '2024-11-24 16:17:52', 'Updated progress for division \'Unknown Division\': '),
(378, 4, 'Updated employee details', 'employee', 6, '2024-11-25 04:39:51', 'Address changed from \'d\' to \'bilibiran\r\n\''),
(379, 4, 'Updated project progress', 'project_progress', 6, '2024-11-25 04:39:52', 'Updated progress for division \'Unknown Division\': '),
(380, 4, 'Updated employee details', 'employee', 6, '2024-11-25 04:40:01', 'Address changed from \'bilibiran\r\n\' to \'bilibirans\r\n\''),
(381, 4, 'Updated project progress', 'project_progress', 6, '2024-11-25 04:40:01', 'Updated progress for division \'Unknown Division\': '),
(382, 4, 'Updated employee details', 'employee', 6, '2024-11-25 04:40:10', 'Address changed from \'bilibirans\r\n\' to \'bilibiran\''),
(383, 4, 'Updated project progress', 'project_progress', 6, '2024-11-25 04:40:10', 'Updated progress for division \'Unknown Division\': '),
(384, 4, 'Updated employee details', 'employee', 6, '2024-11-25 04:40:15', 'Address changed from \'bilibiran\' to \'bilibirans\''),
(385, 4, 'Updated project progress', 'project_progress', 6, '2024-11-25 04:40:15', 'Updated progress for division \'Unknown Division\': '),
(386, 4, 'Updated employee details', 'employee', 6, '2024-11-25 04:40:24', 'Address changed from \'bilibirans\' to \'dsahdsaidusahuidhsaiuhdiusahdisahiudsahui\''),
(387, 4, 'Updated project progress', 'project_progress', 6, '2024-11-25 04:40:25', 'Updated progress for division \'Unknown Division\': '),
(388, 4, 'Updated employee details', 'employee', 6, '2024-11-25 04:43:16', 'Address changed from \'dsahdsaidusahuidhsaiuhdiusahdisahiudsahui\' to \'bilibiran\r\n\''),
(389, 4, 'Updated project progress', 'project_progress', 6, '2024-11-25 04:43:16', 'Updated progress for division \'Unknown Division\': '),
(390, 4, 'Updated employee details', 'employee', 6, '2024-11-25 04:45:18', 'Address changed from \'bilibiran\r\n\' to \'bilibiranaa\r\n\''),
(391, 4, 'Updated project progress', 'project_progress', 6, '2024-11-25 04:45:18', 'Updated progress for division \'Unknown Division\': '),
(392, 4, 'Updated employee details', 'employee', 6, '2024-11-25 04:47:17', 'Lastname changed from \'Benamira\' to \'Benamiradsadsadsa\', Firstname changed from \'Eman\' to \'Emandsadasdsa\', Middlename changed from \'\' to \'dsadsadsadsadas\', Address changed from \'bilibiranaa\r\n\' to \'bilibiranaadsadsa\r\nsdadadasdadasdsadasdsadasdsad\', Status changed from \'Inactive\' to \'Inactive\', Position changed from \'3\' to \'1\', Employee status changed from \'Active\' to \'Inactive\''),
(393, 4, 'Updated project progress', 'project_progress', 6, '2024-11-25 04:47:17', 'Updated progress for division \'Unknown Division\': '),
(394, 4, 'Updated employee details', 'employee', 4, '2024-11-25 04:47:25', 'Address changed from \'ds\' to \'tayata\''),
(395, 4, 'Updated project progress', 'project_progress', 4, '2024-11-25 04:47:25', 'Updated progress for division \'Unknown Division\': '),
(396, 4, 'Updated employee details', 'employee', 6, '2024-11-25 04:52:51', 'Lastname changed from \'Benamiradsadsadsa\' to \'Benamira\', Firstname changed from \'Emandsadasdsa\' to \'Eman\', Middlename changed from \'dsadsadsadsadas\' to \'\', Address changed from \'bilibiranaadsadsa\r\nsdadadasdadasdsadasdsadasdsad\' to \'binangonan\', Employee status changed from \'Inactive\' to \'Active\''),
(397, 4, 'Added project progress', 'project_progress', 45, '2024-11-25 04:53:21', 'Added progress for division \'Development\' with progress set to \'50%\' and remarks: \'s\''),
(398, 4, 'Updated project details', 'project', 18, '2024-11-25 04:54:50', 'Project name changed from \'test notif\' to \'test notifssss\''),
(399, 4, 'Updated division deadline', 'project_partition', 111, '2024-11-25 04:54:50', 'Updated deadline for division ID 111 from \'0000-00-00\' to \'\''),
(400, 4, 'Updated division deadline', 'project_partition', 112, '2024-11-25 04:54:50', 'Updated deadline for division ID 112 from \'0000-00-00\' to \'\''),
(401, 4, 'Updated division deadline', 'project_partition', 113, '2024-11-25 04:54:50', 'Updated deadline for division ID 113 from \'0000-00-00\' to \'\''),
(402, 4, 'Updated division deadline', 'project_partition', 114, '2024-11-25 04:54:50', 'Updated deadline for division ID 114 from \'0000-00-00\' to \'\''),
(403, 4, 'Updated division deadline', 'project_partition', 115, '2024-11-25 04:54:50', 'Updated deadline for division ID 115 from \'0000-00-00\' to \'\''),
(404, 4, 'Updated division deadline', 'project_partition', 116, '2024-11-25 04:54:50', 'Updated deadline for division ID 116 from \'0000-00-00\' to \'\''),
(405, 4, 'Updated division deadline', 'project_partition', 117, '2024-11-25 04:54:50', 'Updated deadline for division ID 117 from \'0000-00-00\' to \'\''),
(406, 4, 'Updated division deadline', 'project_partition', 118, '2024-11-25 04:54:50', 'Updated deadline for division ID 118 from \'0000-00-00\' to \'\''),
(407, 4, 'Updated division deadline', 'project_partition', 119, '2024-11-25 04:54:50', 'Updated deadline for division ID 119 from \'0000-00-00\' to \'\''),
(408, 4, 'Updated project details', 'project', 18, '2024-11-25 05:07:01', 'Project name changed from \'test notifssss\' to \'test logssss\''),
(409, 4, 'Updated project details', 'project', 18, '2024-11-25 05:07:41', 'Deadline changed from \'2024-11-25\' to \'2024-12-31\', Start date changed from \'2024-11-01\' to \'2024-11-25\''),
(410, 4, 'Updated division deadline', 'project_partition', 112, '2024-11-25 05:08:29', 'Updated deadline for division ID 112 from \'2024-11-27\' to \'2024-11-28\''),
(411, 4, 'Updated project details', 'project', 18, '2024-11-25 05:10:34', 'Project name changed from \'test logssss\' to \'test logssssa\''),
(412, 4, 'Updated division deadline', 'project_partition', 114, '2024-11-25 05:10:34', 'Updated deadline for division ID 114 from \'None\' to \'\''),
(413, 4, 'Updated division deadline', 'project_partition', 115, '2024-11-25 05:10:34', 'Updated deadline for division ID 115 from \'None\' to \'\''),
(414, 4, 'Updated division deadline', 'project_partition', 116, '2024-11-25 05:10:34', 'Updated deadline for division ID 116 from \'None\' to \'\''),
(415, 4, 'Updated division deadline', 'project_partition', 117, '2024-11-25 05:10:34', 'Updated deadline for division ID 117 from \'None\' to \'\''),
(416, 4, 'Updated division deadline', 'project_partition', 118, '2024-11-25 05:10:34', 'Updated deadline for division ID 118 from \'None\' to \'\''),
(417, 4, 'Updated division deadline', 'project_partition', 119, '2024-11-25 05:10:34', 'Updated deadline for division ID 119 from \'None\' to \'\''),
(418, 4, 'Updated division deadline', 'project_partition', 114, '2024-11-25 05:10:50', 'Updated deadline for division ID 114 from \'None\' to \'2024-11-30\''),
(419, 4, 'Updated division deadline', 'project_partition', 115, '2024-11-25 05:10:50', 'Updated deadline for division ID 115 from \'None\' to \'\''),
(420, 4, 'Updated division deadline', 'project_partition', 116, '2024-11-25 05:10:50', 'Updated deadline for division ID 116 from \'None\' to \'\''),
(421, 4, 'Updated division deadline', 'project_partition', 117, '2024-11-25 05:10:50', 'Updated deadline for division ID 117 from \'None\' to \'\''),
(422, 4, 'Updated division deadline', 'project_partition', 118, '2024-11-25 05:10:50', 'Updated deadline for division ID 118 from \'None\' to \'\''),
(423, 4, 'Updated division deadline', 'project_partition', 119, '2024-11-25 05:10:50', 'Updated deadline for division ID 119 from \'None\' to \'\''),
(424, 4, 'Updated division deadline', 'project_partition', 115, '2024-11-25 05:14:08', 'Updated deadline for division ID 115 from \'None\' to \'2024-12-01\''),
(425, 4, 'Updated division deadline', 'project_partition', 115, '2024-11-25 05:14:46', 'Updated deadline for division ID 115 from \'2024-12-01\' to \'2024-12-03\''),
(426, 4, 'Updated division deadline', 'project_partition', 116, '2024-11-25 05:18:40', 'Updated deadline for division \'POC - Production\' in project \'test logssssa\' from \'0000-00-00\' to \'2024-12-10\''),
(427, 4, 'Updated division deadline', 'project_partition', 117, '2024-11-25 05:18:40', 'Updated deadline for division \'Closed Sales\' in project \'test logssssa\' from \'0000-00-00\' to \'\''),
(428, 4, 'Updated division deadline', 'project_partition', 118, '2024-11-25 05:18:40', 'Updated deadline for division \'PO\' in project \'test logssssa\' from \'0000-00-00\' to \'\''),
(429, 4, 'Updated division deadline', 'project_partition', 119, '2024-11-25 05:18:40', 'Updated deadline for division \'dsa\' in project \'test logssssa\' from \'0000-00-00\' to \'\''),
(430, 4, 'Updated division deadline', 'project_partition', 117, '2024-11-25 05:21:06', 'Updated deadline for division \'Closed Sales\' in project \'test logssssa\' from \'0000-00-00\' to \'2024-12-12\''),
(431, 4, 'Updated division deadline', 'project_partition', 118, '2024-11-25 05:21:06', 'Updated deadline for division \'PO\' in project \'test logssssa\' from \'0000-00-00\' to \'\''),
(432, 4, 'Updated division deadline', 'project_partition', 119, '2024-11-25 05:21:06', 'Updated deadline for division \'dsa\' in project \'test logssssa\' from \'0000-00-00\' to \'\''),
(433, 4, 'Set division deadline', 'project_partition', 118, '2024-11-25 05:26:21', 'Set new deadline for division \'PO\' in project \'test logssssa\' to \'2024-12-20\''),
(434, 4, 'Set division deadline', 'project_partition', 119, '2024-11-25 05:26:38', 'Set new deadline for division \'dsa\' in project \'test logssssa\' to \'2024-12-24\''),
(435, 4, 'Added project progress', 'project_progress', 46, '2024-11-25 14:13:28', 'Added progress for division \'QA / iUAT\' with progress set to \'50%\' and remarks: \'popo\''),
(436, 4, 'Added project progress', 'project_progress', 47, '2024-11-25 14:24:54', 'Added progress for division \'Presentation\' in project \'test logssssa\' with progress set to \'90%\' and remarks: \'dadada\''),
(437, 4, 'Updated division deadline', 'project_partition', 119, '2024-11-25 14:28:59', 'Updated deadline for division \'dsa\' in project \'test logssssa\' from \'2024-12-24\' to \'2024-12-22\''),
(438, 4, 'Updated user details', 'user', 6, '2024-11-25 14:30:22', 'Status changed from \'Active\' to \'Inactive\''),
(439, 4, 'Updated user details', 'user', 6, '2024-11-25 14:30:37', 'Status changed from \'Inactive\' to \'Active\''),
(440, 4, 'Updated employee details', 'employee', 6, '2024-11-25 14:30:48', 'Employee status changed from \'Active\' to \'Inactive\''),
(441, 4, 'Updated employee details', 'employee', 6, '2024-11-25 14:31:00', 'Employee status changed from \'Inactive\' to \'Active\''),
(442, 4, 'Added new team', 'team', 4, '2024-11-25 15:27:32', 'Created new team with leader \'Rovira Jovelyn\' and members: tobi tobi'),
(443, 5, 'Added new project', 'project', 19, '2024-11-25 16:07:29', 'Added project \'test 321321321\''),
(444, 5, 'Added new team', 'team', 5, '2024-11-25 16:13:46', 'Created new team with leader \'Rovira Jovelyn\' and members: Eman Benamira'),
(445, 4, 'Added project progress', 'project_progress', 48, '2024-11-25 17:20:36', 'Added progress for division \'UAT\' in project \'test logssssa\' with progress set to \'90%\' and remarks: \'dsadsadsadsadsa\''),
(446, 4, 'Added project progress', 'project_progress', 49, '2024-11-25 17:21:47', 'Added progress for division \'Development\' in project \'eman\' with progress set to \'50%\' and remarks: \'dd\''),
(447, 4, 'Added project progress', 'project_progress', 50, '2024-11-26 13:07:43', 'Added progress for division \'QA / iUAT\' in project \'eman\' with progress set to \'80%\' and remarks: \'testing\''),
(448, 4, 'Updated project details', 'project', 19, '2024-11-26 13:08:18', 'Team ID changed from \'4\' to \'2\', Status changed from \'Ongoing\' to \'Finished\''),
(449, 4, 'Added new employee', 'employee', 8, '2024-11-27 16:30:57', 'Added employee sample sample'),
(450, 4, 'Updated employee details', 'employee', 8, '2024-11-27 16:31:09', 'Employee status changed from \'Active\' to \'Inactive\''),
(451, 4, 'Updated user details', 'user', 6, '2024-11-27 16:32:50', 'User type changed from \'2\' to \'1\''),
(452, 4, 'Updated user details', 'user', 6, '2024-11-27 16:32:59', 'User type changed from \'1\' to \'2\''),
(453, 4, 'Updated team status', 'team', 2, '2024-11-27 16:33:21', 'Team status updated to \'Inactive\''),
(454, 4, 'Updated team status', 'team', 2, '2024-11-27 16:33:22', 'Team status updated to \'Active\''),
(455, 4, 'Added new employee', 'employee', 9, '2024-11-27 17:30:12', 'Added employee Sandy Aguirre'),
(456, 4, 'Added new employee', 'employee', 10, '2024-11-27 17:31:00', 'Added employee Edmond  Camba'),
(457, 4, 'Added new employee', 'employee', 11, '2024-11-27 17:32:20', 'Added employee Ray Marvin  Dimaculangan'),
(458, 4, 'Added new employee', 'employee', 12, '2024-11-27 17:33:13', 'Added employee Judon  Arroyo'),
(459, 4, 'Added new employee', 'employee', 13, '2024-11-27 17:36:12', 'Added employee Art  Mancol'),
(460, 4, 'Added new employee', 'employee', 14, '2024-11-27 17:38:47', 'Added employee Rocky  Cabansag'),
(461, 4, 'Added new employee', 'employee', 15, '2024-11-27 17:39:26', 'Added employee Mark Lester  Paredes'),
(462, 4, 'Added new team', 'team', 6, '2024-11-27 17:42:03', 'Created new team with leader \'ochoa Donna\' and members: Ray Marvin  Dimaculangan, Art  Mancol'),
(463, 4, 'Added new team', 'team', 7, '2024-11-27 17:44:55', 'Created new team with leader \'Rovira Jovelyn\' and members: Mark Lester  Paredes, Judon  Arroyo, Eman Benamira'),
(464, 4, 'Added new project', 'project', 20, '2024-11-27 17:49:57', 'Added project \'NOC\''),
(465, 4, 'Added project progress', 'project_progress', 51, '2024-11-27 17:50:15', 'Added progress for division \'Development\' in project \'NOC\' with progress set to \'100%\' and remarks: \'Test\''),
(466, 4, 'Added project progress', 'project_progress', 52, '2024-11-27 17:50:27', 'Added progress for division \'QA / iUAT\' in project \'NOC\' with progress set to \'100%\' and remarks: \'test\''),
(467, 4, 'Added project progress', 'project_progress', 53, '2024-11-27 17:50:47', 'Added progress for division \'Presentation\' in project \'NOC\' with progress set to \'200%\' and remarks: \'test\''),
(468, 4, 'Added project progress', 'project_progress', 54, '2024-11-27 17:51:00', 'Added progress for division \'UAT\' in project \'NOC\' with progress set to \'100%\' and remarks: \'test\''),
(469, 4, 'Added project progress', 'project_progress', 55, '2024-11-27 17:51:23', 'Added progress for division \'POC - Installation/Deployment\' in project \'NOC\' with progress set to \'100%\' and remarks: \'test\''),
(470, 4, 'Added project progress', 'project_progress', 56, '2024-11-27 17:51:37', 'Added progress for division \'POC - Production\' in project \'NOC\' with progress set to \'50%\' and remarks: \'test\''),
(471, 4, 'Updated project progress', 'project_progress', 53, '2024-11-27 17:53:03', 'Updated progress for division \'Presentation\' in project \'NOC\': Progress changed from \'200%\' to \'100%\''),
(472, 4, 'Added new project', 'project', 21, '2024-11-27 17:56:11', 'Added project \'CSAT \''),
(473, 4, 'Added project progress', 'project_progress', 57, '2024-11-27 17:56:32', 'Added progress for division \'Development\' in project \'CSAT \' with progress set to \'100%\' and remarks: \'test\''),
(474, 4, 'Added project progress', 'project_progress', 58, '2024-11-27 17:56:39', 'Added progress for division \'QA / iUAT\' in project \'CSAT \' with progress set to \'100%\' and remarks: \'test\''),
(475, 4, 'Added project progress', 'project_progress', 59, '2024-11-27 17:56:50', 'Added progress for division \'Presentation\' in project \'CSAT \' with progress set to \'test%\' and remarks: \'test\''),
(476, 4, 'Added project progress', 'project_progress', 60, '2024-11-27 17:56:59', 'Added progress for division \'Presentation\' in project \'CSAT \' with progress set to \'test%\' and remarks: \'test\''),
(477, 4, 'Updated project progress', 'project_progress', 59, '2024-11-27 17:58:29', 'Updated progress for division \'Presentation\' in project \'CSAT \': Progress changed from \'0%\' to \'100%\''),
(478, 4, 'Updated project progress', 'project_progress', 60, '2024-11-27 17:58:39', 'Updated progress for division \'Closed Sales\' in project \'CSAT \': Progress changed from \'0%\' to \'100%\', Division changed from \'Presentation\' to \'Closed Sales\''),
(479, 4, 'Added project progress', 'project_progress', 61, '2024-11-27 17:58:47', 'Added progress for division \'UAT\' in project \'CSAT \' with progress set to \'100%\' and remarks: \'test\''),
(480, 4, 'Added project progress', 'project_progress', 62, '2024-11-27 17:58:56', 'Added progress for division \'POC - Installation/Deployment\' in project \'CSAT \' with progress set to \'100%\' and remarks: \'test\''),
(481, 4, 'Added project progress', 'project_progress', 63, '2024-11-27 17:59:08', 'Added progress for division \'POC - Production\' in project \'CSAT \' with progress set to \'100%\' and remarks: \'test\''),
(482, 4, 'Added project progress', 'project_progress', 64, '2024-11-27 17:59:17', 'Added progress for division \'PO\' in project \'CSAT \' with progress set to \'100%\' and remarks: \'test\''),
(483, 4, 'Updated project details', 'project', 21, '2024-11-27 18:01:16', 'Status changed from \'Ongoing\' to \'Finished\''),
(484, 4, 'Added new project', 'project', 22, '2024-11-27 18:04:59', 'Added project \'One OTT\''),
(485, 4, 'Updated project details', 'project', 22, '2024-11-27 18:05:27', 'Status changed from \'Ongoing\' to \'Canceled\''),
(486, 5, 'Updated project progress', 'project_progress', 56, '2024-11-27 19:23:54', 'Updated progress for division \'POC - Production\' in project \'NOC\': Progress changed from \'50%\' to \'80%\''),
(487, 5, 'Updated project progress', 'project_progress', 56, '2024-11-27 19:26:01', 'Updated progress for division \'POC - Production\' in project \'NOC\': Progress changed from \'80%\' to \'40%\''),
(488, 5, 'Added project progress', 'project_progress', 65, '2024-11-27 19:26:15', 'Added progress for division \'PO\' in project \'NOC\' with progress set to \'dsadsa%\' and remarks: \'a\''),
(489, 4, 'Added new project', 'project', 23, '2024-11-27 22:54:34', 'Added project \'SPC\''),
(490, 4, 'Added project progress', 'project_progress', 66, '2024-11-27 22:54:51', 'Added progress for division \'Development\' in project \'SPC\' with progress set to \'80%\' and remarks: \'test\''),
(491, 4, 'Added new project', 'project', 24, '2024-11-27 22:59:32', 'Added project \'GKT\''),
(492, 4, 'Added project progress', 'project_progress', 67, '2024-11-27 23:00:58', 'Added progress for division \'Development\' in project \'GKT\' with progress set to \'100%\' and remarks: \'test\''),
(493, 4, 'Added project progress', 'project_progress', 68, '2024-11-27 23:01:09', 'Added progress for division \'QA / iUAT\' in project \'GKT\' with progress set to \'100%\' and remarks: \'test\''),
(494, 4, 'Added project progress', 'project_progress', 69, '2024-11-27 23:01:18', 'Added progress for division \'Presentation\' in project \'GKT\' with progress set to \'100%\' and remarks: \'test\''),
(495, 4, 'Added project progress', 'project_progress', 70, '2024-11-27 23:01:33', 'Added progress for division \'UAT\' in project \'GKT\' with progress set to \'20%\' and remarks: \'test\''),
(496, 4, 'Updated user details', 'user', 5, '2024-11-27 23:03:15', 'Username changed from \'Jovelyn\' to \'jovy\''),
(497, 5, 'Added new team', 'team', 8, '2024-11-27 23:04:10', 'Created new team with leader \'Rovira Jovelyn\' and members: Sandy Aguirre, Ray Marvin  Dimaculangan, Art  Mancol, Mark Lester  Paredes'),
(498, 5, 'Added new project', 'project', 25, '2024-11-27 23:06:59', 'Added project \'SMS\''),
(499, 5, 'Added project progress', 'project_progress', 71, '2024-11-27 23:07:15', 'Added progress for division \'Development\' in project \'SMS\' with progress set to \'100%\' and remarks: \'test\''),
(500, 5, 'Added project progress', 'project_progress', 72, '2024-11-27 23:07:21', 'Added progress for division \'QA / iUAT\' in project \'SMS\' with progress set to \'100%\' and remarks: \'test\''),
(501, 5, 'Added project progress', 'project_progress', 73, '2024-11-27 23:07:28', 'Added progress for division \'Presentation\' in project \'SMS\' with progress set to \'100%\' and remarks: \'test\''),
(502, 5, 'Added project progress', 'project_progress', 74, '2024-11-27 23:07:38', 'Added progress for division \'UAT\' in project \'SMS\' with progress set to \'100%\' and remarks: \'test\''),
(503, 5, 'Added project progress', 'project_progress', 75, '2024-11-27 23:07:45', 'Added progress for division \'POC - Installation/Deployment\' in project \'SMS\' with progress set to \'100%\' and remarks: \'test\''),
(504, 5, 'Added project progress', 'project_progress', 76, '2024-11-27 23:07:58', 'Added progress for division \'POC - Production\' in project \'SMS\' with progress set to \'100%\' and remarks: \'test\''),
(505, 5, 'Added project progress', 'project_progress', 77, '2024-11-27 23:08:13', 'Added progress for division \'Closed Sales\' in project \'SMS\' with progress set to \'40%\' and remarks: \'test\''),
(506, 5, 'Added new team', 'team', 9, '2024-11-27 23:59:47', 'Created new team with leader \'Rovira Jovelyn\' and members: Eman Benamira, Edmond  Camba'),
(507, 5, 'Added new team', 'team', 10, '2024-11-28 00:08:21', 'Created new team with leader \'Rovira Jovelyn\' and members: Eman Benamira'),
(508, 5, 'Added new project', 'project', 26, '2024-11-28 00:08:33', 'Added project \'test\''),
(509, 5, 'Updated project details', 'project', 26, '2024-11-28 00:09:30', 'Deadline changed from \'0000-00-00\' to \'\', Start date changed from \'0000-00-00\' to \'\''),
(510, 5, 'Updated project details', 'project', 26, '2024-11-28 00:12:53', 'Deadline changed from \'0000-00-00\' to \'\', Start date changed from \'0000-00-00\' to \'\''),
(511, 5, 'Updated project details', 'project', 26, '2024-11-28 00:13:28', 'Deadline changed from \'0000-00-00\' to \'\', Start date changed from \'0000-00-00\' to \'\', Status changed from \'Ongoing\' to \'Finished\''),
(512, 5, 'Updated project team', 'team', 10, '2024-11-28 00:13:48', NULL),
(513, 5, 'Updated project team', 'team', 10, '2024-11-28 00:13:57', NULL),
(514, 5, 'Updated project team', 'team', 10, '2024-11-28 00:38:51', NULL),
(515, 5, 'Updated project team', 'team', 10, '2024-11-28 00:39:00', NULL),
(516, 5, 'Updated project team', 'team', 10, '2024-11-28 00:39:20', NULL),
(517, 5, 'Added new team', 'team', 11, '2024-11-28 00:41:51', 'Created new team with leader \'Rovira Jovelyn\' and members: Art  Mancol, Mark Lester  Paredes, Ray Marvin  Dimaculangan'),
(518, 5, 'Added new project', 'project', 27, '2024-11-28 00:46:17', 'Added project \'SMS\''),
(519, 5, 'Added new project', 'project', 28, '2024-11-28 00:46:18', 'Added project \'SMS\''),
(520, 5, 'Added project progress', 'project_progress', 78, '2024-11-28 00:46:50', 'Added progress for division \'Development\' in project \'SMS\' with progress set to \'100%\' and remarks: \'test\''),
(521, 5, 'Added project progress', 'project_progress', 79, '2024-11-28 00:47:03', 'Added progress for division \'QA / iUAT\' in project \'SMS\' with progress set to \'100%\' and remarks: \'test\''),
(522, 5, 'Added project progress', 'project_progress', 80, '2024-11-28 00:47:08', 'Added progress for division \'Presentation\' in project \'SMS\' with progress set to \'100%\' and remarks: \'test\''),
(523, 5, 'Added project progress', 'project_progress', 81, '2024-11-28 00:47:15', 'Added progress for division \'UAT\' in project \'SMS\' with progress set to \'100%\' and remarks: \'test\''),
(524, 5, 'Added project progress', 'project_progress', 82, '2024-11-28 00:47:20', 'Added progress for division \'POC - Installation/Deployment\' in project \'SMS\' with progress set to \'100%\' and remarks: \'test\''),
(525, 5, 'Added project progress', 'project_progress', 83, '2024-11-28 00:47:26', 'Added progress for division \'POC - Production\' in project \'SMS\' with progress set to \'100%\' and remarks: \'test\''),
(526, 5, 'Added project progress', 'project_progress', 84, '2024-11-28 00:47:32', 'Added progress for division \'Closed Sales\' in project \'SMS\' with progress set to \'100%\' and remarks: \'test\''),
(527, 5, 'Added project progress', 'project_progress', 85, '2024-11-28 00:47:41', 'Added progress for division \'PO\' in project \'SMS\' with progress set to \'100%\' and remarks: \'test\''),
(528, 5, 'Updated project details', 'project', 28, '2024-11-28 00:50:01', 'Project name changed from \'SMS\' to \'ADMEREX\', Client changed from \'Client 1\' to \'Client 2\', Team ID changed from \'10\' to \'11\''),
(529, 5, 'Updated project details', 'project', 27, '2024-11-28 00:50:21', 'Status changed from \'Ongoing\' to \'Finished\''),
(530, 5, 'Updated project details', 'project', 28, '2024-11-28 00:50:44', 'Status changed from \'Ongoing\' to \'Canceled\''),
(531, 5, 'Added new team', 'team', 12, '2024-11-28 00:52:37', 'Created new team with leader \'Rovira Jovelyn\' and members: Art  Mancol, Sandy Aguirre, Rocky  Cabansag'),
(532, 5, 'Added new project', 'project', 29, '2024-11-28 00:55:03', 'Added project \'NOC\''),
(533, 5, 'Added project progress', 'project_progress', 86, '2024-11-28 00:55:17', 'Added progress for division \'Development\' in project \'NOC\' with progress set to \'100%\' and remarks: \'test\''),
(534, 5, 'Added project progress', 'project_progress', 87, '2024-11-28 00:55:25', 'Added progress for division \'QA / iUAT\' in project \'NOC\' with progress set to \'100%\' and remarks: \'test\''),
(535, 5, 'Added project progress', 'project_progress', 88, '2024-11-28 00:55:32', 'Added progress for division \'Presentation\' in project \'NOC\' with progress set to \'100%\' and remarks: \'test\''),
(536, 5, 'Added project progress', 'project_progress', 89, '2024-11-28 00:55:41', 'Added progress for division \'UAT\' in project \'NOC\' with progress set to \'50%\' and remarks: \'test\''),
(537, 4, 'Added new team', 'team', 13, '2024-11-28 00:57:45', 'Created new team with leader \'ochoa Donna\' and members: Eman Benamira, Mark Lester  Paredes, Edmond  Camba'),
(538, 4, 'Added new project', 'project', 30, '2024-11-28 00:59:59', 'Added project \'GKC\''),
(539, 4, 'Added project progress', 'project_progress', 90, '2024-11-28 01:00:18', 'Added progress for division \'Development\' in project \'GKC\' with progress set to \'100%\' and remarks: \'test\''),
(540, 4, 'Added project progress', 'project_progress', 91, '2024-11-28 01:00:26', 'Added progress for division \'QA / iUAT\' in project \'GKC\' with progress set to \'100%\' and remarks: \'test\''),
(541, 4, 'Added project progress', 'project_progress', 92, '2024-11-28 01:00:34', 'Added progress for division \'Presentation\' in project \'GKC\' with progress set to \'100%\' and remarks: \'test\''),
(542, 4, 'Added project progress', 'project_progress', 93, '2024-11-28 01:00:44', 'Added progress for division \'UAT\' in project \'GKC\' with progress set to \'100%\' and remarks: \'test\''),
(543, 4, 'Added project progress', 'project_progress', 94, '2024-11-28 01:00:53', 'Added progress for division \'POC - Installation/Deployment\' in project \'GKC\' with progress set to \'100%\' and remarks: \'test\''),
(544, 4, 'Added project progress', 'project_progress', 95, '2024-11-28 01:01:00', 'Added progress for division \'POC - Production\' in project \'GKC\' with progress set to \'100%\' and remarks: \'test\''),
(545, 4, 'Updated project progress', 'project_progress', 89, '2024-11-28 01:26:24', 'Updated progress for division \'UAT\' in project \'NOC\': Progress changed from \'50%\' to \'100%\''),
(546, 4, 'Updated project progress', 'project_progress', 95, '2024-11-28 01:27:11', 'Updated progress for division \'POC - Production\' in project \'GKC\': Progress changed from \'100%\' to \'50%\''),
(547, 4, 'Updated project progress', 'project_progress', 93, '2024-11-28 01:27:30', 'Updated progress for division \'UAT\' in project \'GKC\': Progress changed from \'100%\' to \'40%\''),
(548, 4, 'Added project progress', 'project_progress', 96, '2024-11-28 01:27:55', 'Added progress for division \'Closed Sales\' in project \'GKC\' with progress set to \'90%\' and remarks: \'test\''),
(549, 4, 'Added project progress', 'project_progress', 97, '2024-11-28 01:28:06', 'Added progress for division \'PO\' in project \'GKC\' with progress set to \'20%\' and remarks: \'test\''),
(550, 4, 'Added project progress', 'project_progress', 98, '2024-11-28 01:28:42', 'Added progress for division \'POC - Installation/Deployment\' in project \'NOC\' with progress set to \'50%\' and remarks: \'test\''),
(551, 4, 'Added project progress', 'project_progress', 99, '2024-11-28 01:28:50', 'Added progress for division \'POC - Installation/Deployment\' in project \'NOC\' with progress set to \'90%\' and remarks: \'test\''),
(552, 4, 'Added project progress', 'project_progress', 100, '2024-11-28 01:28:58', 'Added progress for division \'POC - Production\' in project \'NOC\' with progress set to \'20%\' and remarks: \'test\''),
(553, 4, 'Added project progress', 'project_progress', 101, '2024-11-28 01:29:10', 'Added progress for division \'POC - Production\' in project \'NOC\' with progress set to \'90%\' and remarks: \'test\''),
(554, 4, 'Updated project progress', 'project_progress', 99, '2024-11-28 01:29:27', 'Updated progress for division \'POC - Installation/Deployment\' in project \'NOC\': Progress changed from \'90%\' to \'30%\''),
(555, 4, 'Updated project progress', 'project_progress', 98, '2024-11-28 01:29:34', 'Updated progress for division \'POC - Installation/Deployment\' in project \'NOC\': Progress changed from \'50%\' to \'20%\''),
(556, 4, 'Added project progress', 'project_progress', 102, '2024-11-28 01:29:45', 'Added progress for division \'Closed Sales\' in project \'NOC\' with progress set to \'20%\' and remarks: \'test\''),
(557, 4, 'Added project progress', 'project_progress', 103, '2024-11-28 01:29:53', 'Added progress for division \'PO\' in project \'NOC\' with progress set to \'90%\' and remarks: \'test\''),
(558, 4, 'Updated project progress', 'project_progress', 88, '2024-11-28 01:30:02', 'Updated progress for division \'Presentation\' in project \'NOC\': Progress changed from \'100%\' to \'40%\''),
(559, 4, 'Added new employee', 'employee', 16, '2024-11-28 02:26:43', 'Added employee art test'),
(560, 4, 'Added new team', 'team', 14, '2024-11-28 02:34:27', 'Created new team with leader \'ochoa Donna\' and members: '),
(561, 4, 'Updated project team', 'team', 14, '2024-11-28 02:34:51', NULL),
(562, 4, 'Added new project', 'project', 31, '2024-11-28 02:42:48', 'Added project \'testt\''),
(563, 4, 'Added project progress', 'project_progress', 104, '2024-11-28 02:48:33', 'Added progress for division \'Development\' in project \'testt\' with progress set to \'80%\' and remarks: \'test\''),
(564, 4, 'Added project progress', 'project_progress', 105, '2024-11-28 02:50:28', 'Added progress for division \'Development\' in project \'testt\' with progress set to \'20%\' and remarks: \'test\''),
(565, 4, 'Added new project', 'project', 32, '2024-11-29 05:19:20', 'Added project \'sss\''),
(566, 4, 'Added project progress', 'project_progress', 106, '2024-11-29 05:36:09', 'Added progress for division \'Development\' in project \'sss\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(567, 4, 'Added project progress', 'project_progress', 107, '2024-11-29 05:36:25', 'Added progress for division \'QA / iUAT\' in project \'sss\' with progress set to \'40%\' and remarks: \'Completed stages: 2 of 5\''),
(568, 4, 'Added project progress', 'project_progress', 108, '2024-11-29 05:36:34', 'Added progress for division \'Presentation\' in project \'sss\' with progress set to \'100%\' and remarks: \'Completed stages: 5 of 5\''),
(569, 4, 'Added project progress', 'project_progress', 109, '2024-11-29 05:40:31', 'Added progress for division \'UAT\' in project \'sss\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(570, 4, 'Added project progress', 'project_progress', 110, '2024-11-29 05:40:36', 'Added progress for division \'UAT\' in project \'sss\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(571, 4, 'Added project progress', 'project_progress', 111, '2024-11-29 05:40:48', 'Added progress for division \'UAT\' in project \'sss\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(572, 4, 'Added project progress', 'project_progress', 112, '2024-11-29 05:45:34', 'Added progress for division \'POC - Installation/Deployment\' in project \'sss\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(573, 4, 'Added project progress', 'project_progress', 113, '2024-11-29 05:48:51', 'Added progress for division \'PO\' in project \'sss\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(574, 4, 'Added project progress', 'project_progress', 114, '2024-11-29 05:52:01', 'Added progress for division \'PO\' in project \'sss\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(575, 4, 'Added project progress', 'project_progress', 115, '2024-11-29 05:52:13', 'Added progress for division \'PO\' in project \'sss\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(576, 4, 'Added project progress', 'project_progress', 116, '2024-11-29 05:52:26', 'Added progress for division \'PO\' in project \'sss\' with progress set to \'40%\' and remarks: \'Completed stages: 2 of 5\''),
(577, 4, 'Added project progress', 'project_progress', 117, '2024-11-29 05:52:40', 'Added progress for division \'Development\' in project \'sss\' with progress set to \'40%\' and remarks: \'Completed stages: 2 of 5\''),
(578, 4, 'Added project progress', 'project_progress', 118, '2024-11-29 05:52:58', 'Added progress for division \'Development\' in project \'sss\' with progress set to \'40%\' and remarks: \'Completed stages: 2 of 5 dsadsadsajudjsuajidusa\r\n\r\n\''),
(579, 4, 'Added new project', 'project', 33, '2024-11-29 06:03:07', 'Added project \'lex\''),
(580, 4, 'Added project progress', 'project_progress', 125, '2024-11-29 06:09:36', 'Added progress for division \'UAT\' in project \'lex\' with progress set to \'40%\' and remarks: \'Completed stages: 2 of 5\''),
(581, 4, 'Added project progress', 'project_progress', 126, '2024-11-29 06:09:43', 'Added progress for division \'UAT\' in project \'lex\' with progress set to \'40%\' and remarks: \'Completed stages: 2 of 5\''),
(582, 4, 'Added project progress', 'project_progress', 127, '2024-11-29 13:07:30', 'Added progress for division \'Development\' in project \'lex\' with progress set to \'40%\' and remarks: \'Completed stages: 2 of 5\''),
(583, 4, 'Added project progress', 'project_progress', 128, '2024-11-29 13:07:42', 'Added progress for division \'Development\' in project \'lex\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(584, 4, 'Added project progress', 'project_progress', 129, '2024-11-29 13:08:00', 'Added progress for division \'Development\' in project \'lex\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(585, 4, 'Added project progress', 'project_progress', 130, '2024-11-29 13:15:55', 'Added progress for division \'Closed Sales\' in project \'lex\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(586, 4, 'Added project progress', 'project_progress', 131, '2024-11-29 13:16:00', 'Added progress for division \'Closed Sales\' in project \'lex\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(587, 4, 'Added project progress', 'project_progress', 132, '2024-11-29 13:16:05', 'Added progress for division \'Closed Sales\' in project \'lex\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(588, 4, 'Added project progress', 'project_progress', 133, '2024-11-29 13:16:12', 'Added progress for division \'Closed Sales\' in project \'lex\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(589, 4, 'Added project progress', 'project_progress', 134, '2024-11-29 13:16:15', 'Added progress for division \'Closed Sales\' in project \'lex\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(590, 4, 'Added new project', 'project', 34, '2024-11-29 13:39:34', 'Added project \'testing\''),
(591, 4, 'Added project progress', 'project_progress', 135, '2024-11-29 13:41:08', 'Added progress for division \'Development\' in project \'testing\' with progress set to \'100%\' and remarks: \'Completed progress: 100%\''),
(592, 4, 'Added project progress', 'project_progress', 136, '2024-11-29 13:41:14', 'Added progress for division \'Presentation\' in project \'testing\' with progress set to \'100%\' and remarks: \'Completed progress: 100%\''),
(593, 4, 'Added new project', 'project', 35, '2024-11-29 13:41:40', 'Added project \'testing 2\''),
(594, 4, 'Added project progress', 'project_progress', 137, '2024-11-29 13:56:57', 'Added progress for division \'UAT\' in project \'testing 2\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(595, 4, 'Added project progress', 'project_progress', 138, '2024-11-29 14:12:17', 'Added progress for division \'Development\' in project \'testing 2\' with progress set to \'10%\' and remarks: \'Completed stages: 1\''),
(596, 4, 'Added project progress', 'project_progress', 139, '2024-11-29 14:12:34', 'Added progress for division \'Development\' in project \'testing 2\' with progress set to \'10%\' and remarks: \'Completed stages: 1\''),
(597, 4, 'Added project progress', 'project_progress', 140, '2024-11-29 14:12:44', 'Added progress for division \'QA / iUAT\' in project \'testing 2\' with progress set to \'20%\' and remarks: \'Completed stages: 1\''),
(598, 4, 'Added project progress', 'project_progress', 141, '2024-11-29 14:15:29', 'Added progress for division \'Development\' in project \'testing 2\' with progress set to \'10%\' and remarks: \'Completed stages: 1\''),
(599, 4, 'Added project progress', 'project_progress', 142, '2024-11-29 14:15:36', 'Added progress for division \'Development\' in project \'testing 2\' with progress set to \'100%\' and remarks: \'Completed stages: 1\''),
(600, 4, 'Updated project progress', 'project_progress', 135, '2024-11-29 14:16:22', 'Updated progress for division \'Development\' in project \'testing\': Progress changed from \'100%\' to \'10%\''),
(601, 4, 'Added project progress', 'project_progress', 143, '2024-11-29 14:16:34', 'Added progress for division \'Development\' in project \'testing\' with progress set to \'80%\' and remarks: \'Completed stages: 1\''),
(602, 4, 'Added project progress', 'project_progress', 144, '2024-11-29 14:16:45', 'Added progress for division \'Development\' in project \'testing\' with progress set to \'10%\' and remarks: \'Completed stages: 1\''),
(603, 4, 'Updated project progress', 'project_progress', 143, '2024-11-29 14:16:56', 'Updated progress for division \'Development\' in project \'testing\': Progress changed from \'80%\' to \'10%\''),
(604, 4, 'Added new project', 'project', 36, '2024-11-29 14:17:30', 'Added project \'alex\''),
(605, 4, 'Added project progress', 'project_progress', 145, '2024-11-29 14:21:12', 'Added progress for division \'Development\' in project \'alex\' with progress set to \'10%\' and remarks: \'Completed stages: 1\''),
(606, 4, 'Added project progress', 'project_progress', 146, '2024-11-29 14:21:23', 'Added progress for division \'Development\' in project \'alex\' with progress set to \'10%\' and remarks: \'Completed stages: 1\''),
(607, 4, 'Added project progress', 'project_progress', 147, '2024-11-29 14:21:33', 'Added progress for division \'Development\' in project \'alex\' with progress set to \'10%\' and remarks: \'Completed stages: 1\''),
(608, 4, 'Added new project', 'project', 37, '2024-11-29 14:24:37', 'Added project \'emamamam\''),
(609, 4, 'Added project progress', 'project_progress', 148, '2024-11-29 14:24:44', 'Added progress for division \'Development\' in project \'emamamam\' with progress set to \'10%\' and remarks: \'Completed stages: 1\''),
(610, 4, 'Added project progress', 'project_progress', 149, '2024-11-29 14:24:52', 'Added progress for division \'Development\' in project \'emamamam\' with progress set to \'7%\' and remarks: \'Completed stages: 1\''),
(611, 4, 'Added project progress', 'project_progress', 150, '2024-11-29 14:25:00', 'Added progress for division \'Development\' in project \'emamamam\' with progress set to \'3%\' and remarks: \'Completed stages: 1\''),
(612, 4, 'Added project progress', 'project_progress', 151, '2024-11-29 14:31:34', 'Added progress for division \'Development\' in project \'emamamam\' with progress set to \'10%\' and remarks: \'Completed stages: 1\''),
(613, 4, 'Added project progress', 'project_progress', 152, '2024-11-29 14:37:49', 'Added progress for division \'Development\' in project \'emamamam\' with progress set to \'10%\' and remarks: \'Completed stages: 1\''),
(614, 4, 'Added project progress', 'project_progress', 153, '2024-11-29 14:37:53', 'Added progress for division \'Development\' in project \'emamamam\' with progress set to \'10%\' and remarks: \'Completed stages: 1\''),
(615, 4, 'Added project progress', 'project_progress', 154, '2024-11-29 14:38:09', 'Added progress for division \'Development\' in project \'emamamam\' with progress set to \'110%\' and remarks: \'Completed stages: 12\''),
(616, 4, 'Added project progress', 'project_progress', 155, '2024-11-29 14:38:22', 'Added progress for division \'Presentation\' in project \'emamamam\' with progress set to \'40%\' and remarks: \'Completed stages: 1\''),
(617, 4, 'Added project progress', 'project_progress', 156, '2024-11-29 14:39:05', 'Added progress for division \'QA / iUAT\' in project \'emamamam\' with progress set to \'100%\' and remarks: \'Completed stages: 1\''),
(618, 4, 'Added project progress', 'project_progress', 157, '2024-11-29 14:39:57', 'Added progress for division \'UAT\' in project \'emamamam\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(619, 4, 'Added new project', 'project', 38, '2024-11-29 14:46:38', 'Added project \'dadadadada\''),
(620, 4, 'Added project progress', 'project_progress', 158, '2024-11-29 14:47:06', 'Added progress for division \'QA / iUAT\' in project \'dadadadada\' with progress set to \'20%\' and remarks: \'Completed stages: 1\''),
(621, 4, 'Added project progress', 'project_progress', 159, '2024-11-29 14:55:46', 'Added progress for division \'Presentation\' in project \'dadadadada\' with progress set to \'20%\' and remarks: \'Completed stages: 1\''),
(622, 4, 'Added project progress', 'project_progress', 160, '2024-11-29 14:55:51', 'Added progress for division \'Presentation\' in project \'dadadadada\' with progress set to \'60%\' and remarks: \'Completed stages: 1\''),
(623, 4, 'Added project progress', 'project_progress', 161, '2024-11-29 14:56:59', 'Added progress for division \'PO\' in project \'dadadadada\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(624, 4, 'Added project progress', 'project_progress', 162, '2024-11-29 15:35:19', 'Added progress for division \'UAT\' in project \'dadadadada\' with progress set to \'20%\' and remarks: \'Completed stages: 1 of 5\''),
(625, 4, 'Added project progress', 'project_progress', 163, '2024-11-29 15:44:21', 'Added progress for division \'Closed Sales\' in project \'dadadadada\' with progress set to \'20%\' and remarks: \'Completed stages: 1\''),
(626, 4, 'Added project progress', 'project_progress', 164, '2024-11-29 16:12:21', 'Added progress for division \'QA / iUAT\' in project \'dadadadada\' with progress set to \'40%\' and remarks: \'Completed stages: 2\''),
(627, 4, 'Added project progress', 'project_progress', 165, '2024-11-29 16:17:04', 'Added progress for division \'UAT\' in project \'dadadadada\' with progress set to \'40%\' and remarks: \'Completed stages: 2\''),
(628, 4, 'Added project progress', 'project_progress', 166, '2024-11-29 16:19:11', 'Added progress for division \'UAT\' in project \'dadadadada\' with progress set to \'80%\' and remarks: \'Completed stages: 4\''),
(629, 4, 'Added project progress', 'project_progress', 167, '2024-11-29 16:25:36', 'Added progress for division \'PO\' in project \'dadadadada\' with progress set to \'40%\' and remarks: \'Completed stages: 2\''),
(630, 4, 'Added project progress', 'project_progress', 168, '2024-11-29 16:25:53', 'Added progress for division \'Closed Sales\' in project \'dadadadada\' with progress set to \'40%\' and remarks: \'Completed stages: 2\'');

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `eid` int(10) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `midname` varchar(50) NOT NULL,
  `bday` date NOT NULL,
  `contact_no` varchar(15) NOT NULL,
  `address` varchar(100) NOT NULL,
  `pid` int(10) NOT NULL,
  `status` varchar(30) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `ecode` varchar(10) NOT NULL,
  `date_added` date NOT NULL DEFAULT current_timestamp(),
  `e_pic` varchar(100) NOT NULL,
  `date_employment` date NOT NULL,
  `io` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`eid`, `lastname`, `firstname`, `midname`, `bday`, `contact_no`, `address`, `pid`, `status`, `gender`, `ecode`, `date_added`, `e_pic`, `date_employment`, `io`) VALUES
(1, 'Administrator', 'Admin', '', '1987-06-23', '12345678', 'Sample', 1, 'Single', 'Male', '78945', '0000-00-00', '9642_avatar.jpg', '0000-00-00', 1),
(4, 'Donna', 'ochoa', '', '2024-11-10', '09152812490', 'tayata', 5, 'Project Manager', 'Female', '1001', '2024-11-10', 'no_image.jpg', '2024-11-10', 1),
(5, 'Jovelyn', 'Rovira', '', '2024-11-10', '09152812490', 'd', 5, 'Project Manager', 'Female', '1001', '2024-11-10', 'no_image.jpg', '2024-11-10', 1),
(6, 'Benamira', 'Eman', '', '2024-11-10', '09152812490', 'binangonan', 1, 'Software Development team', 'Male', '1001', '2024-11-10', 'no_image.jpg', '2024-11-10', 1),
(9, 'Aguirre', 'Sandy', '', '2024-11-28', '09297777777', 'Cainta', 1, 'Software Development team', 'Male', '1001', '2024-11-27', 'no_image.jpg', '2024-11-28', 1),
(10, 'Camba', 'Edmond ', '', '2024-11-28', '09299999999', 'taytay', 1, 'QA and Pre-Sales Software Qual', 'Male', '1001', '2024-11-27', 'no_image.jpg', '2024-11-28', 1),
(11, 'Dimaculangan', 'Ray Marvin ', '', '2024-11-28', '09297558888', 'manila', 1, 'Technical Helpdesk Department', 'Male', '1001', '2024-11-27', 'no_image.jpg', '2024-11-28', 1),
(12, 'Arroyo', 'Judon ', '', '2024-11-28', '09297886666', 'bohol', 1, 'R&D Network and Telephony', 'Male', '1001', '2024-11-27', 'no_image.jpg', '2024-11-28', 1),
(13, 'Mancol', 'Art ', '', '2024-11-28', '09297884459', 'Antipolo', 2, 'QA and Pre-Sales Software Qual', 'Male', '1001', '2024-11-27', 'no_image.jpg', '2024-11-28', 1),
(14, 'Cabansag', 'Rocky ', '', '2024-11-28', '09298777767', 'Bicol', 3, 'Technical Helpdesk Department', 'Male', '1001', '2024-11-27', 'no_image.jpg', '2024-11-28', 1),
(15, 'Paredes', 'Mark Lester ', '', '2024-11-28', '09297777777', 'Manila', 4, 'Software Development team', 'Male', '1001', '2024-11-27', 'no_image.jpg', '2024-11-28', 1),
(16, 'test', 'art', '', '2024-11-28', '09299999999', 'test', 2, 'QA and Pre-Sales Software Qual', 'Female', '1001', '2024-11-28', 'no_image.jpg', '2024-11-28', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `project_id` int(10) NOT NULL,
  `message` varchar(255) NOT NULL,
  `link` varchar(255) NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `position`
--

CREATE TABLE `position` (
  `pid` int(10) NOT NULL,
  `position` varchar(100) NOT NULL,
  `dept` int(10) NOT NULL,
  `p_type` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `position`
--

INSERT INTO `position` (`pid`, `position`, `dept`, `p_type`) VALUES
(1, 'Manager', 3000, ''),
(2, 'Junior', 44000, ''),
(3, 'Senior', 1500, ''),
(4, 'Head', 2222000, ''),
(5, 'Project Manager', 2000, '');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `project_id` int(10) NOT NULL,
  `project` varchar(100) NOT NULL,
  `location` varchar(100) NOT NULL,
  `description` varchar(100) NOT NULL,
  `stat` varchar(100) NOT NULL,
  `license` varchar(100) NOT NULL,
  `marks` varchar(100) NOT NULL,
  `timeline` date NOT NULL,
  `overall_cost` varchar(10) NOT NULL,
  `start_date` date NOT NULL,
  `deadline` date NOT NULL,
  `site_pic` varchar(100) NOT NULL,
  `tid` int(10) NOT NULL,
  `proposed_project` int(5) NOT NULL,
  `channel` varchar(50) DEFAULT NULL,
  `date_added` date NOT NULL,
  `client` varchar(100) NOT NULL,
  `io` int(5) NOT NULL,
  `email_sent` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`project_id`, `project`, `location`, `description`, `stat`, `license`, `marks`, `timeline`, `overall_cost`, `start_date`, `deadline`, `site_pic`, `tid`, `proposed_project`, `channel`, `date_added`, `client`, `io`, `email_sent`) VALUES
(26, 'test', 'test', 'test', '', 'test', '', '0000-00-00', '1,000,000', '0000-00-00', '0000-00-00', 'no_image.jpg', 10, 1, 'test', '2024-11-28', 'test', 2, NULL),
(27, 'SMS', 'Cainta', 'Network Provider', '', '10', '', '0000-00-00', '1,000,000', '2024-11-28', '2024-12-31', 'no_image.jpg', 10, 2, 'Customer Relationship Management', '2024-11-28', 'Client 1', 2, NULL),
(28, 'ADMEREX', 'Cainta', 'Network Provider', '', '10', '', '0000-00-00', '1,000,000', '2024-11-28', '2024-12-31', 'no_image.jpg', 11, 2, 'Customer Relationship Management', '2024-11-28', 'Client 2', 3, NULL),
(29, 'NOC', 'pasay', 'CSAT - Voice and Non-Voice\r\n\r\n', '', '20', '', '0000-00-00', '12,000,000', '2024-11-28', '2024-12-31', 'no_image.jpg', 12, 3, 'Customer Relationship Management', '2024-11-28', 'Client 3', 1, NULL),
(30, 'GKC', 'taytay', 'Non-Voice Social Media', '', '10', '', '0000-00-00', '1,000,000', '2024-11-28', '2024-12-31', 'no_image.jpg', 13, 2, 'Customer Relationship Management', '2024-11-28', 'Client 4', 1, NULL),
(31, 'testt', 'cainta', 'test', '', '10', '', '0000-00-00', '200,000', '2024-11-28', '2024-12-31', 'no_image.jpg', 14, 3, 'CRM', '2024-11-28', 'test client', 1, NULL),
(32, 'sss', 'sss', 'sss', '', 'sss', '', '0000-00-00', '10,000.50', '0000-00-00', '0000-00-00', 'no_image.jpg', 13, 1, 'sss', '2024-11-29', 'sss', 1, NULL),
(33, 'lex', 'lex', 'lex', '', 'lex', '', '0000-00-00', '10,000.50', '0000-00-00', '0000-00-00', 'no_image.jpg', 13, 1, 'lex', '2024-11-29', 'lex', 1, NULL),
(34, 'testing', '', 'testing', '', 'testing', '', '0000-00-00', '25,000', '0000-00-00', '0000-00-00', 'no_image.jpg', 13, 2, 'testing', '2024-11-29', 'testing', 1, NULL),
(35, 'testing 2', 'testing 2', 'testing 2', '', 'testing 2', '', '0000-00-00', '10,000.50', '0000-00-00', '0000-00-00', 'no_image.jpg', 14, 2, 'testing 2', '2024-11-29', 'testing 2', 1, NULL),
(36, 'alex', 'alex', 'alex', '', 'alex', '', '0000-00-00', '10,000.50', '0000-00-00', '0000-00-00', 'no_image.jpg', 14, 1, 'alex', '2024-11-29', 'alex', 1, NULL),
(37, 'emamamam', 'emamamam', 'emamamam', '', 'emamamam', '', '0000-00-00', '10,000.50', '0000-00-00', '0000-00-00', 'no_image.jpg', 13, 2, 'emamamam', '2024-11-29', 'emamamam', 1, NULL),
(38, 'dadadadada', 'dadadadada', 'dadadadada', '', 'dadadadada', '', '0000-00-00', '10,000.50', '0000-00-00', '0000-00-00', 'no_image.jpg', 13, 1, 'dadadadada', '2024-11-29', 'dadadadada', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `project_division`
--

CREATE TABLE `project_division` (
  `pd_id` int(11) NOT NULL,
  `division` varchar(100) NOT NULL,
  `project_type` int(11) NOT NULL,
  `difficulty_rating` int(3) DEFAULT 50
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `project_division`
--

INSERT INTO `project_division` (`pd_id`, `division`, `project_type`, `difficulty_rating`) VALUES
(1, 'Development', 1, 60),
(2, 'QA / iUAT', 1, 20),
(3, 'Presentation', 1, 1),
(4, 'UAT', 1, 1),
(5, 'POC - Installation/Deployment', 1, 50),
(6, 'POC - Production', 1, 50),
(7, 'Closed Sales', 1, 20),
(8, 'PO', 1, 10);

-- --------------------------------------------------------

--
-- Table structure for table `project_partition`
--

CREATE TABLE `project_partition` (
  `pp_id` int(10) NOT NULL,
  `project_id` int(10) NOT NULL,
  `pd_id` int(10) NOT NULL,
  `email_sent` date DEFAULT NULL,
  `duration_deadline` date DEFAULT NULL,
  `duration` int(10) DEFAULT 0,
  `suggested_deadline` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `project_partition`
--

INSERT INTO `project_partition` (`pp_id`, `project_id`, `pd_id`, `email_sent`, `duration_deadline`, `duration`, `suggested_deadline`) VALUES
(129, 20, 1, NULL, '2024-12-04', 0, NULL),
(130, 20, 2, NULL, '2024-12-07', 0, NULL),
(131, 20, 3, NULL, '2024-12-10', 0, NULL),
(132, 20, 4, NULL, '2024-12-13', 0, NULL),
(133, 20, 5, NULL, '2024-12-17', 0, NULL),
(134, 20, 6, NULL, '2024-12-21', 0, NULL),
(135, 20, 7, NULL, '2024-12-25', 0, NULL),
(136, 20, 8, NULL, '2024-12-31', 0, NULL),
(137, 21, 1, NULL, '2024-11-30', 0, NULL),
(138, 21, 2, NULL, '2024-12-03', 0, NULL),
(139, 21, 3, NULL, '2024-12-06', 0, NULL),
(140, 21, 4, NULL, '2024-12-10', 0, NULL),
(141, 21, 5, NULL, '2024-12-18', 0, NULL),
(142, 21, 6, NULL, '2024-12-23', 0, NULL),
(143, 21, 7, NULL, '2024-12-27', 0, NULL),
(144, 21, 8, NULL, '2024-12-31', 0, NULL),
(145, 22, 1, NULL, '2024-11-29', 0, NULL),
(146, 22, 2, NULL, '2024-12-01', 0, NULL),
(147, 22, 3, NULL, '2024-12-02', 0, NULL),
(148, 22, 4, NULL, '2024-12-03', 0, NULL),
(149, 22, 5, NULL, '2024-12-04', 0, NULL),
(150, 22, 6, NULL, '2024-12-05', 0, NULL),
(151, 22, 7, NULL, '2024-12-06', 0, NULL),
(152, 22, 8, NULL, '2024-12-07', 0, NULL),
(153, 23, 1, NULL, '2024-12-03', 0, NULL),
(154, 23, 2, NULL, '2024-12-05', 0, NULL),
(155, 23, 3, NULL, '2024-12-06', 0, NULL),
(156, 23, 4, NULL, '2024-12-07', 0, NULL),
(157, 23, 5, NULL, '2024-12-18', 0, NULL),
(158, 23, 6, NULL, '2024-12-24', 0, NULL),
(159, 23, 7, NULL, '2024-12-27', 0, NULL),
(160, 23, 8, NULL, '2024-12-31', 0, NULL),
(161, 24, 1, NULL, '2024-12-03', 0, NULL),
(162, 24, 2, NULL, '2024-12-05', 0, NULL),
(163, 24, 3, NULL, '2024-12-09', 0, NULL),
(164, 24, 4, NULL, '2024-12-12', 0, NULL),
(165, 24, 5, NULL, '2024-12-17', 0, NULL),
(166, 24, 6, NULL, '2024-12-24', 0, NULL),
(167, 24, 7, NULL, '2024-12-27', 0, NULL),
(168, 24, 8, NULL, '2024-12-31', 0, NULL),
(169, 25, 1, NULL, '2024-12-03', 0, NULL),
(170, 25, 2, NULL, '2024-12-07', 0, NULL),
(171, 25, 3, NULL, '2024-12-11', 0, NULL),
(172, 25, 4, NULL, '2024-12-17', 0, NULL),
(173, 25, 5, NULL, '2024-12-21', 0, NULL),
(174, 25, 6, NULL, '2024-12-25', 0, NULL),
(175, 25, 7, NULL, '2024-12-28', 0, NULL),
(176, 25, 8, NULL, '2024-12-31', 0, NULL),
(177, 26, 1, NULL, '0000-00-00', 0, NULL),
(178, 26, 2, NULL, '0000-00-00', 0, NULL),
(179, 26, 3, NULL, '0000-00-00', 0, NULL),
(180, 26, 4, NULL, '0000-00-00', 0, NULL),
(181, 26, 5, NULL, '0000-00-00', 0, NULL),
(182, 26, 6, NULL, '0000-00-00', 0, NULL),
(183, 26, 7, NULL, '0000-00-00', 0, NULL),
(184, 26, 8, NULL, '0000-00-00', 0, NULL),
(185, 27, 1, NULL, '2024-11-30', 0, NULL),
(186, 27, 2, NULL, '2024-12-03', 0, NULL),
(187, 27, 3, NULL, '2024-12-06', 0, NULL),
(188, 27, 4, NULL, '2024-12-10', 0, NULL),
(189, 27, 5, NULL, '2024-12-21', 0, NULL),
(190, 27, 6, NULL, '2024-12-24', 0, NULL),
(191, 27, 7, NULL, '2024-12-27', 0, NULL),
(192, 27, 8, NULL, '2024-12-31', 0, NULL),
(193, 28, 1, NULL, '2024-11-30', 0, NULL),
(194, 28, 2, NULL, '2024-12-03', 0, NULL),
(195, 28, 3, NULL, '2024-12-06', 0, NULL),
(196, 28, 4, NULL, '2024-12-10', 0, NULL),
(197, 28, 5, NULL, '2024-12-21', 0, NULL),
(198, 28, 6, NULL, '2024-12-24', 0, NULL),
(199, 28, 7, NULL, '2024-12-27', 0, NULL),
(200, 28, 8, NULL, '2024-12-31', 0, NULL),
(201, 29, 1, NULL, '2024-11-30', 0, NULL),
(202, 29, 2, NULL, '2024-12-04', 0, NULL),
(203, 29, 3, NULL, '2024-12-14', 0, NULL),
(204, 29, 4, NULL, '2024-12-17', 0, NULL),
(205, 29, 5, NULL, '2024-12-21', 0, NULL),
(206, 29, 6, NULL, '2024-12-25', 0, NULL),
(207, 29, 7, NULL, '2024-12-28', 0, NULL),
(208, 29, 8, NULL, '2024-12-31', 0, NULL),
(209, 30, 1, NULL, '2024-11-30', 0, NULL),
(210, 30, 2, NULL, '2024-12-04', 0, NULL),
(211, 30, 3, NULL, '2024-12-13', 0, NULL),
(212, 30, 4, NULL, '2024-12-18', 0, NULL),
(213, 30, 5, NULL, '2024-12-24', 0, NULL),
(214, 30, 6, NULL, '2024-12-27', 0, NULL),
(215, 30, 7, NULL, '2024-12-29', 0, NULL),
(216, 30, 8, NULL, '2024-12-31', 0, NULL),
(217, 31, 1, NULL, '2024-11-30', 0, NULL),
(218, 31, 2, NULL, '2024-12-04', 0, NULL),
(219, 31, 3, NULL, '2024-12-07', 0, NULL),
(220, 31, 4, NULL, '2024-12-17', 0, NULL),
(221, 31, 5, NULL, '2024-12-21', 0, NULL),
(222, 31, 6, NULL, '2024-12-24', 0, NULL),
(223, 31, 7, NULL, '2024-12-27', 0, NULL),
(224, 31, 8, NULL, '2024-12-31', 0, NULL),
(225, 32, 1, NULL, '0000-00-00', 0, NULL),
(226, 32, 2, NULL, '0000-00-00', 0, NULL),
(227, 32, 3, NULL, '0000-00-00', 0, NULL),
(228, 32, 4, NULL, '0000-00-00', 0, NULL),
(229, 32, 5, NULL, '0000-00-00', 0, NULL),
(230, 32, 6, NULL, '0000-00-00', 0, NULL),
(231, 32, 7, NULL, '0000-00-00', 0, NULL),
(232, 32, 8, NULL, '0000-00-00', 0, NULL),
(233, 33, 1, NULL, '0000-00-00', 0, NULL),
(234, 33, 2, NULL, '0000-00-00', 0, NULL),
(235, 33, 3, NULL, '0000-00-00', 0, NULL),
(236, 33, 4, NULL, '0000-00-00', 0, NULL),
(237, 33, 5, NULL, '0000-00-00', 0, NULL),
(238, 33, 6, NULL, '0000-00-00', 0, NULL),
(239, 33, 7, NULL, '0000-00-00', 0, NULL),
(240, 33, 8, NULL, '0000-00-00', 0, NULL),
(241, 34, 1, NULL, '0000-00-00', 0, NULL),
(242, 34, 2, NULL, '0000-00-00', 0, NULL),
(243, 34, 3, NULL, '0000-00-00', 0, NULL),
(244, 34, 4, NULL, '0000-00-00', 0, NULL),
(245, 34, 5, NULL, '0000-00-00', 0, NULL),
(246, 34, 6, NULL, '0000-00-00', 0, NULL),
(247, 34, 7, NULL, '0000-00-00', 0, NULL),
(248, 34, 8, NULL, '0000-00-00', 0, NULL),
(249, 35, 1, NULL, '0000-00-00', 0, NULL),
(250, 35, 2, NULL, '0000-00-00', 0, NULL),
(251, 35, 3, NULL, '0000-00-00', 0, NULL),
(252, 35, 4, NULL, '0000-00-00', 0, NULL),
(253, 35, 5, NULL, '0000-00-00', 0, NULL),
(254, 35, 6, NULL, '0000-00-00', 0, NULL),
(255, 35, 7, NULL, '0000-00-00', 0, NULL),
(256, 35, 8, NULL, '0000-00-00', 0, NULL),
(257, 36, 1, NULL, '0000-00-00', 0, NULL),
(258, 36, 2, NULL, '0000-00-00', 0, NULL),
(259, 36, 3, NULL, '0000-00-00', 0, NULL),
(260, 36, 4, NULL, '0000-00-00', 0, NULL),
(261, 36, 5, NULL, '0000-00-00', 0, NULL),
(262, 36, 6, NULL, '0000-00-00', 0, NULL),
(263, 36, 7, NULL, '0000-00-00', 0, NULL),
(264, 36, 8, NULL, '0000-00-00', 0, NULL),
(265, 37, 1, NULL, '0000-00-00', 0, NULL),
(266, 37, 2, NULL, '0000-00-00', 0, NULL),
(267, 37, 3, NULL, '0000-00-00', 0, NULL),
(268, 37, 4, NULL, '0000-00-00', 0, NULL),
(269, 37, 5, NULL, '0000-00-00', 0, NULL),
(270, 37, 6, NULL, '0000-00-00', 0, NULL),
(271, 37, 7, NULL, '0000-00-00', 0, NULL),
(272, 37, 8, NULL, '0000-00-00', 0, NULL),
(273, 38, 1, NULL, '0000-00-00', 0, NULL),
(274, 38, 2, NULL, '0000-00-00', 0, NULL),
(275, 38, 3, NULL, '0000-00-00', 0, NULL),
(276, 38, 4, NULL, '0000-00-00', 0, NULL),
(277, 38, 5, NULL, '0000-00-00', 0, NULL),
(278, 38, 6, NULL, '0000-00-00', 0, NULL),
(279, 38, 7, NULL, '0000-00-00', 0, NULL),
(280, 38, 8, NULL, '0000-00-00', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `project_progress`
--

CREATE TABLE `project_progress` (
  `prog_id` int(10) NOT NULL,
  `pp_id` int(10) NOT NULL,
  `progress` int(2) NOT NULL,
  `date_added` date NOT NULL,
  `remarks` varchar(100) NOT NULL,
  `partition_img` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `project_progress`
--

INSERT INTO `project_progress` (`prog_id`, `pp_id`, `progress`, `date_added`, `remarks`, `partition_img`) VALUES
(51, 129, 100, '2024-11-27', 'Test', ''),
(52, 130, 100, '2024-11-27', 'test', ''),
(53, 131, 100, '2024-11-27', 'test', ''),
(54, 132, 100, '2024-11-27', 'test', ''),
(55, 133, 100, '2024-11-27', 'test', ''),
(56, 134, 40, '2024-11-27', 'test', ''),
(57, 137, 100, '2024-11-27', 'test', ''),
(58, 138, 100, '2024-11-27', 'test', ''),
(59, 139, 100, '2024-11-27', 'test', ''),
(60, 143, 100, '2024-11-27', 'test', ''),
(61, 140, 100, '2024-11-27', 'test', ''),
(62, 141, 100, '2024-11-27', 'test', ''),
(63, 142, 100, '2024-11-27', 'test', ''),
(64, 144, 100, '2024-11-27', 'test', ''),
(65, 136, 0, '2024-11-27', 'a', ''),
(66, 153, 80, '2024-11-27', 'test', ''),
(67, 161, 100, '2024-11-27', 'test', ''),
(68, 162, 100, '2024-11-27', 'test', ''),
(69, 163, 100, '2024-11-27', 'test', ''),
(70, 164, 20, '2024-11-27', 'test', ''),
(71, 169, 100, '2024-11-27', 'test', ''),
(72, 170, 100, '2024-11-27', 'test', ''),
(73, 171, 100, '2024-11-27', 'test', ''),
(74, 172, 100, '2024-11-27', 'test', ''),
(75, 173, 100, '2024-11-27', 'test', ''),
(76, 174, 100, '2024-11-27', 'test', ''),
(77, 175, 40, '2024-11-27', 'test', ''),
(78, 185, 100, '2024-11-28', 'test', ''),
(79, 186, 100, '2024-11-28', 'test', ''),
(80, 187, 100, '2024-11-28', 'test', ''),
(81, 188, 100, '2024-11-28', 'test', ''),
(82, 189, 100, '2024-11-28', 'test', ''),
(83, 190, 100, '2024-11-28', 'test', ''),
(84, 191, 100, '2024-11-28', 'test', ''),
(85, 192, 100, '2024-11-28', 'test', ''),
(86, 201, 100, '2024-11-28', 'test', ''),
(87, 202, 100, '2024-11-28', 'test', ''),
(88, 203, 40, '2024-11-28', 'test', ''),
(89, 204, 100, '2024-11-28', 'test', ''),
(90, 209, 100, '2024-11-28', 'test', ''),
(91, 210, 100, '2024-11-28', 'test', ''),
(92, 211, 100, '2024-11-28', 'test', ''),
(93, 212, 40, '2024-11-28', 'test', ''),
(94, 213, 100, '2024-11-28', 'test', ''),
(95, 214, 50, '2024-11-28', 'test', ''),
(96, 215, 90, '2024-11-28', 'test', ''),
(97, 216, 20, '2024-11-28', 'test', ''),
(98, 205, 20, '2024-11-28', 'test', ''),
(99, 205, 30, '2024-11-28', 'test', ''),
(100, 206, 20, '2024-11-28', 'test', ''),
(101, 206, 90, '2024-11-28', 'test', ''),
(102, 207, 20, '2024-11-28', 'test', ''),
(103, 208, 90, '2024-11-28', 'test', ''),
(104, 217, 80, '2024-11-28', 'test', ''),
(105, 217, 20, '2024-11-28', 'test', ''),
(106, 225, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(107, 226, 40, '2024-11-29', 'Completed stages: 2 of 5', ''),
(108, 227, 100, '2024-11-29', 'Completed stages: 5 of 5', ''),
(109, 228, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(110, 228, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(111, 228, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(112, 229, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(113, 232, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(114, 232, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(115, 232, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(116, 232, 40, '2024-11-29', 'Completed stages: 2 of 5', ''),
(117, 225, 40, '2024-11-29', 'Completed stages: 2 of 5', ''),
(118, 225, 40, '2024-11-29', 'Completed stages: 2 of 5 dsadsadsajudjsuajidusa\r\n\r\n', ''),
(119, 233, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(120, 234, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(121, 234, 40, '2024-11-29', 'Completed stages: 2 of 5', ''),
(122, 235, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(123, 235, 40, '2024-11-29', 'Completed stages: 2 of 5', ''),
(124, 240, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(125, 236, 40, '2024-11-29', 'Completed stages: 2 of 5', ''),
(126, 236, 40, '2024-11-29', 'Completed stages: 2 of 5', ''),
(127, 233, 40, '2024-11-29', 'Completed stages: 2 of 5', ''),
(128, 233, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(129, 233, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(130, 239, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(131, 239, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(132, 239, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(133, 239, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(134, 239, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(135, 241, 10, '2024-11-29', 'Completed progress: 100%', ''),
(136, 243, 100, '2024-11-29', 'Completed progress: 100%', ''),
(137, 252, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(138, 249, 10, '2024-11-29', 'Completed stages: 1', ''),
(139, 249, 10, '2024-11-29', 'Completed stages: 1', ''),
(140, 250, 20, '2024-11-29', 'Completed stages: 1', ''),
(141, 249, 10, '2024-11-29', 'Completed stages: 1', ''),
(142, 249, 100, '2024-11-29', 'Completed stages: 1', ''),
(143, 241, 10, '2024-11-29', 'Completed stages: 1', ''),
(144, 241, 10, '2024-11-29', 'Completed stages: 1', ''),
(145, 257, 10, '2024-11-29', 'Completed stages: 1', ''),
(146, 257, 10, '2024-11-29', 'Completed stages: 1', ''),
(147, 257, 10, '2024-11-29', 'Completed stages: 1', ''),
(148, 265, 10, '2024-11-29', 'Completed stages: 1', ''),
(149, 265, 7, '2024-11-29', 'Completed stages: 1', ''),
(150, 265, 3, '2024-11-29', 'Completed stages: 1', ''),
(151, 265, 10, '2024-11-29', 'Completed stages: 1', ''),
(152, 265, 10, '2024-11-29', 'Completed stages: 1', ''),
(153, 265, 10, '2024-11-29', 'Completed stages: 1', ''),
(154, 265, 110, '2024-11-29', 'Completed stages: 12', ''),
(155, 267, 40, '2024-11-29', 'Completed stages: 1', ''),
(156, 266, 100, '2024-11-29', 'Completed stages: 1', ''),
(157, 268, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(158, 274, 20, '2024-11-29', 'Completed stages: 1', ''),
(159, 275, 20, '2024-11-29', 'Completed stages: 1', ''),
(160, 275, 60, '2024-11-29', 'Completed stages: 1', ''),
(161, 280, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(162, 276, 20, '2024-11-29', 'Completed stages: 1 of 5', ''),
(163, 279, 20, '2024-11-29', 'Completed stages: 1', ''),
(164, 274, 40, '2024-11-30', 'Completed stages: 2', ''),
(165, 276, 40, '2024-11-30', 'Completed stages: 2', ''),
(166, 276, 80, '2024-11-30', 'Completed stages: 4', ''),
(167, 280, 40, '2024-11-30', 'Completed stages: 2', ''),
(168, 279, 40, '2024-11-30', 'Completed stages: 2', '');

-- --------------------------------------------------------

--
-- Table structure for table `project_team`
--

CREATE TABLE `project_team` (
  `tid` int(10) NOT NULL,
  `date_added` date NOT NULL,
  `eid` int(10) NOT NULL,
  `pio` int(2) NOT NULL,
  `team_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `project_team`
--

INSERT INTO `project_team` (`tid`, `date_added`, `eid`, `pio`, `team_name`) VALUES
(10, '2024-11-28', 5, 1, 'SMS'),
(11, '2024-11-28', 5, 1, 'ADMEREX'),
(12, '2024-11-28', 5, 1, 'NOC'),
(13, '2024-11-28', 4, 1, 'GKC'),
(14, '2024-11-28', 4, 1, 'test');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `report_id` int(10) NOT NULL,
  `report_type` varchar(50) NOT NULL,
  `project_id` int(10) NOT NULL,
  `status` varchar(20) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`report_id`, `report_type`, `project_id`, `status`, `created_at`) VALUES
(1, 'sample', 101, 'completed', '2024-11-10 05:02:52'),
(2, 'isa pang sample', 102, 'in progress', '2024-11-10 05:02:52');

-- --------------------------------------------------------

--
-- Table structure for table `team_member`
--

CREATE TABLE `team_member` (
  `tm_id` int(10) NOT NULL,
  `tid` int(10) NOT NULL,
  `eid` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `team_member`
--

INSERT INTO `team_member` (`tm_id`, `tid`, `eid`) VALUES
(25, 10, 6),
(26, 10, 10),
(27, 10, 12),
(28, 11, 13),
(29, 11, 15),
(30, 11, 11),
(31, 12, 13),
(32, 12, 9),
(33, 12, 14),
(34, 13, 6),
(35, 13, 15),
(36, 13, 10),
(37, 14, 16),
(38, 14, 9);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `uid` int(10) NOT NULL,
  `eid` int(5) NOT NULL,
  `user_type` int(5) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `io` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`uid`, `eid`, `user_type`, `username`, `password`, `io`) VALUES
(1, 1, 1, 'admin', '@admin', 1),
(4, 4, 1, 'Donna', '@admin', 1),
(5, 5, 1, 'jovy', '@admin', 1),
(6, 6, 2, 'eman', '@admin', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`eid`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `position`
--
ALTER TABLE `position`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`project_id`);

--
-- Indexes for table `project_division`
--
ALTER TABLE `project_division`
  ADD PRIMARY KEY (`pd_id`);

--
-- Indexes for table `project_partition`
--
ALTER TABLE `project_partition`
  ADD PRIMARY KEY (`pp_id`);

--
-- Indexes for table `project_progress`
--
ALTER TABLE `project_progress`
  ADD PRIMARY KEY (`prog_id`);

--
-- Indexes for table `project_team`
--
ALTER TABLE `project_team`
  ADD PRIMARY KEY (`tid`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`report_id`);

--
-- Indexes for table `team_member`
--
ALTER TABLE `team_member`
  ADD PRIMARY KEY (`tm_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`uid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `aid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `log_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=631;

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `eid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `position`
--
ALTER TABLE `position`
  MODIFY `pid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `project_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `project_division`
--
ALTER TABLE `project_division`
  MODIFY `pd_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `project_partition`
--
ALTER TABLE `project_partition`
  MODIFY `pp_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=281;

--
-- AUTO_INCREMENT for table `project_progress`
--
ALTER TABLE `project_progress`
  MODIFY `prog_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=169;

--
-- AUTO_INCREMENT for table `project_team`
--
ALTER TABLE `project_team`
  MODIFY `tid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `report_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `team_member`
--
ALTER TABLE `team_member`
  MODIFY `tm_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `uid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
