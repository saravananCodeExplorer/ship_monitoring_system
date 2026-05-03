-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 27, 2025 at 11:46 AM
-- Server version: 10.4.18-MariaDB
-- PHP Version: 7.4.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ship_monitoring`
--

-- --------------------------------------------------------

--
-- Table structure for table `sensor_data`
--

CREATE TABLE `sensor_data` (
  `id` int(11) NOT NULL,
  `temperature` float DEFAULT NULL,
  `humidity` float DEFAULT NULL,
  `water_quality` float DEFAULT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sensor_data`
--

INSERT INTO `sensor_data` (`id`, `temperature`, `humidity`, `water_quality`, `recorded_at`) VALUES
(3, 29.7, 68.4, 7.8, '2025-02-26 10:41:18'),
(4, 27.9, 64.1, 7, '2025-02-26 10:41:18'),
(5, 31.2, 72.5, 8.5, '2025-02-26 10:41:18'),
(6, 26.5, 60, 6.8, '2025-02-26 10:41:18'),
(7, 30.8, 74.2, 8.7, '2025-02-26 10:41:18'),
(8, 28.3, 66.8, 7.3, '2025-02-26 10:41:18'),
(9, 29, 67.1, 7.6, '2025-02-26 10:41:18'),
(10, 28.5, 65.2, 7.5, '2025-02-26 05:11:18'),
(11, 30.1, 70.3, 8.2, '2025-02-26 05:11:18'),
(12, 29.7, 68.4, 7.8, '2025-02-26 05:11:18'),
(13, 27.9, 64.1, 7, '2025-02-26 05:11:18'),
(14, 31.2, 72.5, 8.5, '2025-02-26 05:11:18'),
(15, 39, 6.7, 7.8, '2025-02-27 06:15:15');

-- --------------------------------------------------------

--
-- Table structure for table `ship_details`
--

CREATE TABLE `ship_details` (
  `id` int(11) NOT NULL,
  `ship_name` varchar(100) NOT NULL,
  `product_stored` varchar(255) NOT NULL,
  `delivery_country` varchar(100) NOT NULL,
  `active_status` enum('Active','Inactive') NOT NULL,
  `current_location` varchar(255) NOT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ship_details`
--

INSERT INTO `ship_details` (`id`, `ship_name`, `product_stored`, `delivery_country`, `active_status`, `current_location`, `recorded_at`) VALUES
(2, 'Sea Voyager', 'Textiles', 'India', 'Active', 'Mumbai Port', '2025-02-27 07:11:46'),
(3, 'Wave Rider', 'Furniture', 'UK', 'Active', 'English Channel', '2025-02-27 07:11:46'),
(4, 'Blue Horizon', 'Food Supplies', 'Australia', 'Active', 'Sydney Harbor', '2025-02-27 07:11:46'),
(5, 'Aqua Queen', 'Chemicals', 'Germany', 'Inactive', 'Hamburg Port', '2025-02-27 07:11:46'),
(6, 'Titanic II', 'Luxury Goods', 'France', 'Active', 'Mediterranean Sea', '2025-02-27 07:11:46'),
(7, 'Neptune Express', 'Oil & Gas', 'UAE', 'Inactive', 'Dubai Dockyard', '2025-02-27 07:11:46'),
(8, 'Marine Star', 'Automobile Parts', 'Japan', 'Active', 'Tokyo Bay', '2025-02-27 07:11:46'),
(9, 'Atlantic Breeze', 'Medicines', 'Canada', 'Active', 'Hudson Bay', '2025-02-27 07:11:46'),
(10, 'Pacific Titan', 'Raw Materials', 'Brazil', 'Inactive', 'Rio de Janeiro Port', '2025-02-27 07:11:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `sensor_data`
--
ALTER TABLE `sensor_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ship_details`
--
ALTER TABLE `ship_details`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `sensor_data`
--
ALTER TABLE `sensor_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `ship_details`
--
ALTER TABLE `ship_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
-- --------------------------------------------------------
-- New Tables for Expanded Modules
-- --------------------------------------------------------

--
-- Table structure for table `environmental_compliance`
--
CREATE TABLE `environmental_compliance` (
  `id` int(11) NOT NULL,
  `regulation_name` varchar(255) NOT NULL,
  `compliance_status` enum('Compliant','Non-Compliant','Pending') DEFAULT 'Pending',
  `last_inspection` date DEFAULT NULL,
  `next_due_date` date DEFAULT NULL,
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Table structure for table `waste_management`
--
CREATE TABLE `waste_management` (
  `id` int(11) NOT NULL,
  `waste_type` varchar(100) NOT NULL,
  `quantity` varchar(50) NOT NULL,
  `disposal_method` varchar(255) NOT NULL,
  `disposal_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `location` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Table structure for table `crew_training`
--
CREATE TABLE `crew_training` (
  `id` int(11) NOT NULL,
  `crew_name` varchar(255) NOT NULL,
  `training_module` varchar(255) NOT NULL,
  `completion_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `certificate_status` enum('Active','Expired','Pending') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Table structure for table `emergency_preparedness`
--
CREATE TABLE `emergency_preparedness` (
  `id` int(11) NOT NULL,
  `drill_type` varchar(255) NOT NULL,
  `drill_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `participants_count` int(11) DEFAULT 0,
  `outcome` text DEFAULT NULL,
  `status` enum('Successful','Needs Improvement','Scheduled') DEFAULT 'Scheduled'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for new tables
--
ALTER TABLE `environmental_compliance` ADD PRIMARY KEY (`id`);
ALTER TABLE `waste_management` ADD PRIMARY KEY (`id`);
ALTER TABLE `crew_training` ADD PRIMARY KEY (`id`);
ALTER TABLE `emergency_preparedness` ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for new tables
--
ALTER TABLE `environmental_compliance` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `waste_management` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `crew_training` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `emergency_preparedness` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Table structure for table `contact_submissions`
--

CREATE TABLE `contact_submissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
