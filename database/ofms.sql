-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 15, 2024 at 06:07 AM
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
-- Database: `jcwjhlvk_ofms`
--

-- --------------------------------------------------------

--
-- Table structure for table `archive`
--

CREATE TABLE `archive` (
  `id` int(11) NOT NULL,
  `req_id` int(11) NOT NULL,
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `archive`
--

INSERT INTO `archive` (`id`, `req_id`, `timestamp`) VALUES
(1, 2, '2023-12-17 01:36:04.626496'),
(2, 3, '2023-12-17 01:39:35.918534'),
(3, 4, '2023-12-17 01:44:19.908785'),
(4, 1, '2023-12-17 08:01:23.763601'),
(5, 6, '2024-02-13 18:55:50.494278');

-- --------------------------------------------------------

--
-- Table structure for table `college`
--

CREATE TABLE `college` (
  `id` int(11) NOT NULL,
  `abbreviation` varchar(25) NOT NULL,
  `description` varchar(100) NOT NULL,
  `timestamp` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `college`
--

INSERT INTO `college` (`id`, `abbreviation`, `description`, `timestamp`) VALUES
(1, 'CAS', 'College of Arts and Sciences', '2024-02-14'),
(2, 'CBM', 'College of Business and Management', '2024-02-14'),
(3, 'CITE', 'College of Information Technology Education', '2024-02-14');

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `id` int(11) NOT NULL,
  `dept_abbreviation` varchar(15) NOT NULL,
  `dept_description` varchar(100) NOT NULL,
  `status` varchar(10) NOT NULL,
  `c_id` int(11) NOT NULL,
  `timestamp` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`id`, `dept_abbreviation`, `dept_description`, `status`, `c_id`, `timestamp`) VALUES
(1, 'DOL', 'Department of Languages', '1', 1, '2024-02-14'),
(2, 'DBM', 'Department of Business and Management', '1', 2, '2024-02-14'),
(3, 'DMNS', 'Department of Mathematics and Natural Sciences', '1', 1, '2024-02-14'),
(4, 'DCS', 'Department of Computer Science', '1', 3, '2024-02-14');

-- --------------------------------------------------------

--
-- Table structure for table `employee_list`
--

CREATE TABLE `employee_list` (
  `id` int(11) NOT NULL,
  `firstname` text NOT NULL,
  `middlename` text NOT NULL,
  `lastname` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `gender` varchar(10) NOT NULL,
  `position` varchar(25) NOT NULL,
  `type` int(11) NOT NULL DEFAULT 2 COMMENT '2- Registrar Users',
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `avatar` text DEFAULT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_list`
--

INSERT INTO `employee_list` (`id`, `firstname`, `middlename`, `lastname`, `email`, `password`, `gender`, `position`, `type`, `status`, `avatar`, `date_created`, `date_updated`) VALUES
(72, 'John Paul', 'Lumanao', 'Castanares', 'jplcastanares@nemsu.edu.ph', '827ccb0eea8a706c4c34a16891f84e7b', 'Male', 'Registrar Staff', 2, 1, 'uploads/avatars/72.png?v=1702789008', '2023-12-16 15:05:07', '2023-12-17 12:56:48'),
(73, 'Ian', 'V', 'Sagaral', 'ian@nemsu.edu.ph', '827ccb0eea8a706c4c34a16891f84e7b', 'Male', 'Staff', 2, 1, 'uploads/avatars/73.png?v=1702799161', '2023-12-17 15:42:43', '2023-12-17 15:46:01');

-- --------------------------------------------------------

--
-- Table structure for table `file_list`
--

CREATE TABLE `file_list` (
  `id` int(11) NOT NULL,
  `student_id` varchar(15) NOT NULL,
  `file_name` int(11) NOT NULL,
  `file` varchar(100) NOT NULL,
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `file_list`
--

INSERT INTO `file_list` (`id`, `student_id`, `file_name`, `file`, `timestamp`) VALUES
(29, '20-00012', 2, '', '2024-02-14 22:18:20.822448');

-- --------------------------------------------------------

--
-- Table structure for table `pie_chart`
--

CREATE TABLE `pie_chart` (
  `id` int(11) NOT NULL,
  `category` varchar(30) NOT NULL,
  `value` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pie_chart`
--

INSERT INTO `pie_chart` (`id`, `category`, `value`) VALUES
(1, 'Complete Requirements', 0),
(2, 'Incomplete Requirements', 2);

-- --------------------------------------------------------

--
-- Table structure for table `program`
--

CREATE TABLE `program` (
  `id` int(11) NOT NULL,
  `prog_abbreviation` varchar(15) NOT NULL,
  `prog_description` varchar(100) NOT NULL,
  `status` varchar(10) NOT NULL,
  `d_id` int(11) NOT NULL,
  `c_id` int(11) NOT NULL,
  `timestamp` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `program`
--

INSERT INTO `program` (`id`, `prog_abbreviation`, `prog_description`, `status`, `d_id`, `c_id`, `timestamp`) VALUES
(1, 'BSBA-FM', 'Bachelor of Science in Financial Management', '1', 2, 2, '2024-02-14'),
(2, 'BSCS', 'Bachelor of Science in Computer Science', '1', 4, 3, '2024-02-14');

-- --------------------------------------------------------

--
-- Table structure for table `requirements`
--

CREATE TABLE `requirements` (
  `id` int(11) NOT NULL,
  `req_name` varchar(50) NOT NULL,
  `file_type` varchar(25) NOT NULL,
  `status` int(11) NOT NULL COMMENT '0 - Inactive\r\n1 - Active',
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requirements`
--

INSERT INTO `requirements` (`id`, `req_name`, `file_type`, `status`, `timestamp`) VALUES
(1, 'PSA Birth Certificate', 'PDF', 1, '2023-12-16 09:44:43.034661'),
(2, 'Form 137-A', 'PDF', 1, '2023-12-16 09:46:53.983637'),
(4, 'TOR (for Transferee)', 'PDF', 1, '2023-12-16 09:56:14.837670'),
(6, 'SHS / HS Report Card / ALS Card', 'PDF', 1, '2024-02-13 16:58:18.046358'),
(7, 'Good Moral', 'PDF', 1, '2024-01-10 04:10:29.822000'),
(8, 'Entrance Exam Result', 'PDF', 1, '2024-01-10 04:13:19.474408'),
(9, 'Medical Certificate', 'PDF', 1, '2024-01-10 04:13:36.519877');

-- --------------------------------------------------------

--
-- Table structure for table `student_info`
--

CREATE TABLE `student_info` (
  `id` int(11) NOT NULL,
  `student_id` varchar(15) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `extension` varchar(5) NOT NULL,
  `p_id` int(11) NOT NULL,
  `d_id` int(11) NOT NULL,
  `status` int(11) NOT NULL COMMENT '1 - Compelete\r\n0 - Incomplete',
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_info`
--

INSERT INTO `student_info` (`id`, `student_id`, `first_name`, `middle_name`, `last_name`, `extension`, `p_id`, `d_id`, `status`, `timestamp`) VALUES
(8, '20-01234', 'Juan', 'Santa', 'Cruz', '', 1, 2, 0, '2024-02-14 12:26:52.881197'),
(9, '20-00012', 'Jane', '', 'Pacquiao', '', 2, 4, 0, '2024-02-14 12:29:09.104285');

-- --------------------------------------------------------

--
-- Table structure for table `system_info`
--

CREATE TABLE `system_info` (
  `id` int(11) NOT NULL,
  `meta_field` text NOT NULL,
  `meta_value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_info`
--

INSERT INTO `system_info` (`id`, `meta_field`, `meta_value`) VALUES
(1, 'name', 'Optimizing File Management System'),
(6, 'short_name', 'NEMSU-OFMS_Registrar'),
(11, 'logo', 'uploads/logo.png?v=1677938539'),
(13, 'user_avatar', 'uploads/user_avatar.jpg'),
(14, 'cover', 'uploads/nemsu-bg.jpg?v=1678051238');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `salutation` varchar(10) NOT NULL,
  `firstname` varchar(250) NOT NULL,
  `middlename` text DEFAULT NULL,
  `lastname` varchar(250) NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `avatar` text DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `type` tinyint(1) NOT NULL DEFAULT 0,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `salutation`, `firstname`, `middlename`, `lastname`, `email`, `password`, `avatar`, `last_login`, `type`, `date_added`, `date_updated`) VALUES
(29, 'Ms.', 'Lynnet', '', 'Sarvida', 'admin@nemsu.edu.ph', '0192023a7bbd73250516f069df18b500', 'uploads/avatars/29.png?v=1683358737', NULL, 1, '2023-04-30 09:09:02', '2023-12-17 09:50:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `archive`
--
ALTER TABLE `archive`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `college`
--
ALTER TABLE `college`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_list`
--
ALTER TABLE `employee_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `file_list`
--
ALTER TABLE `file_list`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `pie_chart`
--
ALTER TABLE `pie_chart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `program`
--
ALTER TABLE `program`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requirements`
--
ALTER TABLE `requirements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_info`
--
ALTER TABLE `student_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_info`
--
ALTER TABLE `system_info`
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
-- AUTO_INCREMENT for table `archive`
--
ALTER TABLE `archive`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `college`
--
ALTER TABLE `college`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `employee_list`
--
ALTER TABLE `employee_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `file_list`
--
ALTER TABLE `file_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `pie_chart`
--
ALTER TABLE `pie_chart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `program`
--
ALTER TABLE `program`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `requirements`
--
ALTER TABLE `requirements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `student_info`
--
ALTER TABLE `student_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `system_info`
--
ALTER TABLE `system_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
