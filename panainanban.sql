-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 24, 2026 at 04:28 PM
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
-- Database: `panainanban`
--

-- --------------------------------------------------------

--
-- Table structure for table `account_table`
--

CREATE TABLE `account_table` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `product` varchar(100) DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `purchase` decimal(10,2) DEFAULT NULL,
  `balance1` decimal(10,2) DEFAULT NULL,
  `sales` decimal(10,2) DEFAULT NULL,
  `handcash` decimal(10,2) DEFAULT NULL,
  `gpay` decimal(10,2) DEFAULT NULL,
  `totalag` decimal(10,2) DEFAULT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `advance` decimal(10,2) DEFAULT NULL,
  `balance2` decimal(10,2) DEFAULT NULL,
  `firstcredit` decimal(10,2) DEFAULT 0.00,
  `paidamount` decimal(10,2) DEFAULT 0.00,
  `notes` varchar(255) DEFAULT NULL,
  `creditdetails` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `account_table`
--

INSERT INTO `account_table` (`id`, `staff_id`, `date`, `product`, `unit`, `purchase`, `balance1`, `sales`, `handcash`, `gpay`, `totalag`, `salary`, `advance`, `balance2`, `firstcredit`, `paidamount`, `notes`, `creditdetails`) VALUES
(3, 117, '2026-01-18', 'Nungu', 'pices', 140.00, 80.00, 60.00, 2140.00, 4230.00, 6370.00, 1592.50, 0.00, 1592.50, 0.00, 1592.50, '', 0),
(6, 117, '2026-01-19', 'Nungu', 'pices', 35.00, 0.00, 35.00, 2600.00, 1660.00, 4260.00, 1065.00, 0.00, 1065.00, 0.00, 1065.00, '', 2658),
(7, 118, '2026-01-19', 'Nungu', 'pices', 35.00, 0.00, 35.00, 800.00, 2710.00, 3510.00, 877.50, 0.00, 877.50, 0.00, 877.50, '', 0),
(8, 117, '2026-01-20', 'Nungu', 'pices', 60.00, 0.00, 60.00, 3960.00, 1040.00, 5000.00, 1250.00, 2000.00, -750.00, 0.00, -750.00, 'Gpay', 1908),
(9, 118, '2026-01-18', 'Nungu', 'pices', 60.00, 20.00, 40.00, 1600.00, 4920.00, 6520.00, 1630.00, 0.00, 1630.00, -31938.55, -30308.55, '', -30309);

-- --------------------------------------------------------

--
-- Table structure for table `login_table`
--

CREATE TABLE `login_table` (
  `id` int(20) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `last_logout` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_table`
--

INSERT INTO `login_table` (`id`, `username`, `email`, `password`, `last_logout`) VALUES
(1, 'admin123', 'admin@gmail.com', '$2y$10$WS84brzT6B5WGNWH/TsfF.brTEtQuRdkyKjPilGE2RNYoEvj.Aqv2', '2026-01-09 11:51:05');

-- --------------------------------------------------------

--
-- Table structure for table `panaicode_table`
--

CREATE TABLE `panaicode_table` (
  `id` int(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `last_logout` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `panaicode_table`
--

INSERT INTO `panaicode_table` (`id`, `username`, `email`, `password`, `last_logout`) VALUES
(1, 'admin123', 'admin@gmail.com', '$2y$10$WS84brzT6B5WGNWH/TsfF.brTEtQuRdkyKjPilGE2RNYoEvj.Aqv2', '2025-12-09 07:53:15'),
(2, 'uma', 'uma@gmail.com', '$2y$10$aILDVKdN4zDXCLi7GJpJ7.Qf9PvlpJAlFrgzR3oAiS.UKtxm4zmay', '2025-12-09 08:09:10');

-- --------------------------------------------------------

--
-- Table structure for table `product_table`
--

CREATE TABLE `product_table` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_table`
--

INSERT INTO `product_table` (`id`, `name`) VALUES
(1, 'Nungu'),
(2, 'karupatti'),
(3, 'panaivellam'),
(4, 'chillusakkarai'),
(5, 'shaai'),
(6, 'toothpaste');

-- --------------------------------------------------------

--
-- Table structure for table `staff_table`
--

CREATE TABLE `staff_table` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(200) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `adhar` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_table`
--

INSERT INTO `staff_table` (`id`, `name`, `phone`, `address`, `image`, `adhar`) VALUES
(117, 'Sathish', '1236547890', 'VPNR', NULL, ''),
(118, 'Mahesh', '3456123365', '', NULL, ''),
(119, 'Ramadurai', '7894563218', '', NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `unit_table`
--

CREATE TABLE `unit_table` (
  `id` int(11) NOT NULL,
  `units` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `unit_table`
--

INSERT INTO `unit_table` (`id`, `units`) VALUES
(1, 'pices'),
(2, 'kilogram(tin)'),
(3, 'kilogram'),
(4, 'dozen'),
(5, 'packet');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account_table`
--
ALTER TABLE `account_table`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `login_table`
--
ALTER TABLE `login_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `panaicode_table`
--
ALTER TABLE `panaicode_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_table`
--
ALTER TABLE `product_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_table`
--
ALTER TABLE `staff_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `unit_table`
--
ALTER TABLE `unit_table`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account_table`
--
ALTER TABLE `account_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `login_table`
--
ALTER TABLE `login_table`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `panaicode_table`
--
ALTER TABLE `panaicode_table`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product_table`
--
ALTER TABLE `product_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `staff_table`
--
ALTER TABLE `staff_table`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT for table `unit_table`
--
ALTER TABLE `unit_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `account_table`
--
ALTER TABLE `account_table`
  ADD CONSTRAINT `account_table_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff_table` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
