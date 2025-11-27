-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 07, 2025 at 07:57 AM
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
-- Database: `pharmacy`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_access_log`
--

CREATE TABLE `admin_access_log` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `action` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `ipAddress` varchar(50) DEFAULT NULL,
  `timestamp` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_access_log`
--

INSERT INTO `admin_access_log` (`id`, `username`, `action`, `status`, `ipAddress`, `timestamp`) VALUES
(1, 'james', 'login', 'success', '127.0.0.1', '2025-10-29 10:08:46'),
(2, 'james', 'login', 'failure', '127.0.0.1', '2025-10-29 10:09:14'),
(3, 'james', 'login', 'success', '127.0.0.1', '2025-10-29 10:09:25'),
(4, 'james', 'login', 'failure', '127.0.0.1', '2025-10-29 11:44:46'),
(5, 'james', 'login', 'failure', '127.0.0.1', '2025-10-29 11:44:51'),
(6, 'james', 'login', 'success', '127.0.0.1', '2025-10-29 11:44:55'),
(7, 'james', 'login', 'success', '127.0.0.1', '2025-10-29 11:56:52'),
(8, '0111111111', 'login', 'failure', '127.0.0.1', '2025-10-29 13:55:49'),
(9, '0111111111', 'login', 'failure', '127.0.0.1', '2025-10-29 13:56:01'),
(10, 'james', 'login', 'success', '127.0.0.1', '2025-10-29 13:56:17'),
(11, '0111111111', 'login', 'failure', '127.0.0.1', '2025-11-04 16:49:47'),
(12, '0111111111', 'login', 'failure', '127.0.0.1', '2025-11-04 16:50:03'),
(13, '0111111111', 'login', 'failure', '127.0.0.1', '2025-11-04 16:50:07'),
(14, 'Caldo', 'login', 'success', '127.0.0.1', '2025-11-04 16:51:11'),
(15, '0222222222', 'login', 'failure', '127.0.0.1', '2025-11-07 06:41:51'),
(16, 'james', 'login', 'failure', '127.0.0.1', '2025-11-07 06:42:28'),
(17, 'Caldo', 'login', 'failure', '127.0.0.1', '2025-11-07 06:42:40'),
(18, 'Caldo', 'login', 'failure', '127.0.0.1', '2025-11-07 06:42:46'),
(19, 'admin', 'login', 'success', '127.0.0.1', '2025-11-07 06:43:32'),
(20, 'admin', 'login', 'success', '127.0.0.1', '2025-11-07 06:58:49'),
(21, 'staff', 'login', 'success', '127.0.0.1', '2025-11-07 07:16:04');

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `batch` varchar(50) NOT NULL,
  `quantity` int(11) NOT NULL,
  `expiry` date NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `supplier` varchar(100) NOT NULL,
  `time_added` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`id`, `name`, `batch`, `quantity`, `expiry`, `price`, `supplier`, `time_added`) VALUES
(1, 'panado', 'B01', 20, '2026-10-30', 10000.00, 'mwita', '2025-10-29 05:04:54'),
(3, 'paracetamo', 'B02', 28, '2025-11-25', 9000.00, 'mwita', '2025-10-29 05:06:21'),
(5, 'ARV', 'B003', 25, '2027-10-31', 50000.00, 'mwita', '2025-10-29 05:30:46'),
(6, 'Mseto', 'B004', 30, '2026-10-30', 5000.00, 'Caldo', '2025-10-29 10:29:41'),
(7, 'Chestcoff', 'B005', 27, '2025-06-30', 15000.00, 'Caldo', '2025-10-29 10:30:29'),
(8, 'Sindano', 'B006', 27, '2027-07-01', 2000.00, 'Caldo', '2025-10-29 10:31:35'),
(9, 'Dawa Tatu', 'B007', 5, '2028-06-29', 3000.00, 'Caldo', '2025-10-29 10:33:11');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `date_sold` date DEFAULT NULL,
  `time_sold` datetime DEFAULT current_timestamp(),
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `medicine_id`, `quantity`, `total_amount`, `date_sold`, `time_sold`, `created_at`) VALUES
(1, 5, 6, 300000.00, NULL, '2025-10-29 09:29:26', '2025-10-29 09:29:26'),
(2, 3, 2, 18000.00, NULL, '2025-10-29 09:29:33', '2025-10-29 09:29:33'),
(5, 7, 5, 75000.00, NULL, '2025-10-29 13:49:04', '2025-10-29 13:49:04'),
(6, 7, 3, 45000.00, NULL, '2025-10-29 13:49:14', '2025-10-29 13:49:14');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `phone`, `password`, `role`) VALUES
(1, 'admin', '0111111111', '$2y$10$/ByDGCkxAKPgwdWbNT7L/.9HV7yTNL2lZygKOv7TrGPM0OR.cR5iK', 'admin'),
(2, 'staff', '0111111111', '$2y$10$mL/ME0x8cxDzHXpJoXE77ufYivD.BMMKmAUljNzkP3xqT6RrOmpGq', 'employee');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_access_log`
--
ALTER TABLE `admin_access_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medicine_id` (`medicine_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `username_2` (`username`),
  ADD KEY `role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_access_log`
--
ALTER TABLE `admin_access_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
