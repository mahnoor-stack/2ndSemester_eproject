-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 16, 2025 at 06:07 AM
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
-- Database: `lab-automationdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `login_register`
--

CREATE TABLE `login_register` (
  `id` int(11) NOT NULL,
  `tester_id` varchar(20) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_register`
--

INSERT INTO `login_register` (`id`, `tester_id`, `name`, `email`, `password`, `role`) VALUES
(1, NULL, 'Mahnoor Asif', 'mahnoor804@gmail.com', 'a1b2c3', 'admin'),
(2, 'TST002', 'Aman Waseem', 'aman123@gmail.com', 'aman123', 'tester'),
(3, 'TST003', 'Ahmad Hassan', 'ahmadha55an@gmail.com', 'hassan55', 'tester'),
(4, 'TST004', 'Atif Aslam', 'atif123@gmail.com', 'aslam123', 'tester'),
(5, NULL, 'Mahnoor Asif', 'mahnoor804@gmail.com', 'a1b2c3', 'admin'),
(6, NULL, 'Mahnoor Asif', 'mahnoor804@gmail.com', '13579', 'cpri'),
(7, NULL, 'Sara Khan', 'sarakhan678@gmail.com', 'sara678', 'cpri');

-- --------------------------------------------------------

--
-- Table structure for table `productsdata`
--

CREATE TABLE `productsdata` (
  `serial_number` int(11) NOT NULL,
  `product_code` varchar(10) NOT NULL,
  `revision` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `status` varchar(20) NOT NULL,
  `date_added` date NOT NULL,
  `product_id` varchar(20) DEFAULT NULL,
  `assigned_tester` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `productsdata`
--

INSERT INTO `productsdata` (`serial_number`, `product_code`, `revision`, `product_name`, `category`, `quantity`, `status`, `date_added`, `product_id`, `assigned_tester`) VALUES
(1, 'RES', 1, 'Wirewound Resistor 50W', 'Electronic', 15, 'Sent to CPRI', '2025-07-11', 'RES0100001', 'TST003'),
(2, 'FUS', 1, 'Thermal Fuse', 'Electrical', 20, 'pending', '2025-07-11', 'FUS0100002', 'TST004'),
(3, 'PCB', 3, 'Sensor Interface Board', 'Electronic', 32, '', '2025-07-11', 'PCB0300003', 'TST003'),
(4, 'SEN', 2, 'IR Obstacle Sensor', 'Electronic', 12, '', '2025-07-11', 'SEN0200004', 'TST004'),
(5, 'CAP', 3, 'Electrolytic Capacitor 10uF', 'Electronic', 20, '', '2025-07-11', 'CAP0300005', 'TST002'),
(6, 'IND', 10, 'Common Mode Inductor', 'Electronic', 11, '', '2025-07-11', 'IND1000006', 'TST002'),
(7, 'SWG', 3, 'Automatic Transfer Switch', 'Electronic', 5, '', '2025-07-11', 'SWG0300007', 'TST002'),
(8, 'FUS', 32, 'Thermal Fuse', 'Electrical', 4, '', '2025-07-11', 'FUS3200008', 'TST003'),
(9, 'CAP', 7, 'Electrolytic Capacitor 10uF', 'Electronic', 4, '', '2025-07-15', 'CAP0700009', 'TST002'),
(10, 'RES', 6, 'Wirewound Resistor 50W', 'Electronic', 20, '', '2025-07-15', 'RES0600010', 'TST003'),
(11, 'SEN', 12, 'IR Obstacle Sensor', 'Electronic', 14, '', '2025-07-15', 'SEN1200011', 'TST004'),
(12, 'CIR', 23, 'Air Circuit Breaker (ACB)', 'Electrical', 15, '', '2025-07-16', 'CIR2300012', 'TST003'),
(13, 'PCB', 21, 'Sensor Interface Board', 'Electronic', 29, '', '2025-07-16', 'PCB2100013', ''),
(14, 'CIR', 23, 'Air Circuit Breaker (ACB)', 'Electrical', 15, '', '2025-07-16', 'CIR2300014', 'TST004'),
(15, 'RES', 4, 'Wirewound Resistor 50W', 'Electronic', 4, '', '2025-07-16', 'RES0400015', 'TST003'),
(16, 'IND', 19, 'Common Mode Inductor', 'Electronic', 25, '', '2025-07-16', 'IND1900016', 'TST002'),
(17, 'CAP', 35, 'Electrolytic Capacitor 10uF', 'Electronic', 13, '', '2025-07-16', 'CAP3500017', 'TST003'),
(18, 'RES', 4, 'Thermal Fuse', 'Electrical', 12, '', '2025-07-16', 'RES0400018', 'TST002'),
(19, 'PCB', 8, 'Sensor Interface Board', 'Electronic', 34, '', '2025-07-16', 'PCB0800019', 'TST002');

-- --------------------------------------------------------

--
-- Table structure for table `testingdata`
--

CREATE TABLE `testingdata` (
  `roll_number` int(11) NOT NULL,
  `product_code` varchar(255) DEFAULT NULL,
  `testing_code` varchar(255) DEFAULT NULL,
  `revision` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `criteria` varchar(255) DEFAULT NULL,
  `test_status` varchar(255) DEFAULT NULL,
  `tested_by` varchar(255) DEFAULT NULL,
  `date_added` date DEFAULT NULL,
  `testing_id` varchar(20) DEFAULT NULL,
  `product_id` varchar(20) DEFAULT NULL,
  `cpri_comment` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testingdata`
--

INSERT INTO `testingdata` (`roll_number`, `product_code`, `testing_code`, `revision`, `product_name`, `type`, `criteria`, `test_status`, `tested_by`, `date_added`, `testing_id`, `product_id`, `cpri_comment`) VALUES
(1, 'RES', 'DT', 1, 'Wirewound Resistor 50W', 'Resistance Value Test', 'Response time under 20ms', 'Approved by CPRI', 'TST003', '2025-07-11', 'RES01DT00001', 'RES0100001', ''),
(2, 'FUS', 'ET', 2, 'Thermal Fuse', 'Tripping Time Test', 'Response time under 20ms', 'Approved by CPRI', 'TST004', '2025-07-11', 'FUS02ET00002', 'FUS0200002', 'aaaaaaaaaaa'),
(3, 'PCB', 'ST', 3, 'Sensor Interface Board', 'Short Circuit Test', 'Current limit < 5A', 'Approved by CPRI', 'TST003', '2025-07-11', 'PCB03ST00003', 'PCB0300003', 'good'),
(4, 'IND', 'ST', 3, 'Common Mode Inductor', 'Functional Verification', 'Response time under 20ms', 'Rejected by CPRI', 'TST002', '2025-07-11', 'IND03ST00004', 'IND0300004', 'improve testing'),
(5, 'CAP', 'ST', 4, 'Electrolytic Capacitor 10uF', 'High Voltage Test', 'Must pass 440V for 1 minute', 'Rejected by CPRI', 'TST002', '2025-07-11', 'CAP04ST00005', 'CAP0400005', 'improve testing'),
(6, 'FUS', 'ET', 3, 'Thermal Fuse', 'Continuity Check', 'Current limit < 5A', 'Approved by CPRI', 'TST004', '2025-07-11', 'FUS03ET00006', 'FUS0300006', 'good'),
(7, 'SWG', 'DT', 3, 'Automatic Transfer Switch', 'High Voltage Test', 'Must pass 440V for 1 minute', 'Rejected by CPRI', 'TST002', '2025-07-11', 'SWG03DT00007', 'SWG0300007', 'improve testing'),
(8, 'FUS', 'VT', 4, 'Electrolytic Capacitor 10uF', 'Continuity Check', 'Current limit < 5A', 'Approved by CPRI', 'TST003', '2025-07-11', 'FUS04VT00008', 'FUS0400008', 'goog'),
(9, 'SEN', 'IT', 4, 'IR Obstacle Sensor', 'Accuracy Calibration', 'Current limit < 5A', 'Rejected by CPRI', 'TST004', '2025-07-15', 'SEN04IT00009', 'SEN0400009', ''),
(10, 'CAP', 'ST', 4, 'Electrolytic Capacitor 10uF', 'Capacitance Test', 'Response time under 20ms', 'Approved by CPRI', 'TST002', '2025-07-15', 'CAP04ST00010', 'CAP0400010', 'good'),
(11, 'RES', 'ET', 16, 'Wirewound Resistor 50W', 'Resistance Value Test', 'Must pass 440V for 1 minute', 'Rejected by CPRI', 'TST003', '2025-07-15', 'RES16ET00011', 'RES1600011', 'very bad'),
(12, 'IND', 'IT', 19, 'Common Mode Inductor', 'Insulation Resistance', 'Response time under 20ms', 'Rejected by CPRI', 'TST002', '2025-07-16', 'IND19IT00012', 'IND1900012', ''),
(13, 'CIR', 'ENV', 23, 'Air Circuit Breaker (ACB)', 'Tripping Time Test', 'Current limit < 5A', 'Approved by CPRI', 'TST004', '2025-07-16', 'CIR23ENV00013', 'CIR2300013', ''),
(14, 'CIR', 'IT', 23, 'Air Circuit Breaker (ACB)', 'Inductance Value Test', 'Must pass 440V for 1 minute', 'Approved by CPRI', 'TST003', '2025-07-16', 'CIR23IT00014', 'CIR2300014', ''),
(15, 'RES', 'FT', 4, 'Wirewound Resistor 50W', 'Tripping Time Test', 'Response time under 20ms', 'Approved by CPRI', 'TST003', '2025-07-16', 'RES04FT00015', 'RES0400015', ''),
(16, 'CAP', 'DT', 35, 'Electrolytic Capacitor 10uF', 'Capacitance Test', 'Must pass 440V for 1 minute', 'Rejected by CPRI', 'TST003', '2025-07-16', 'CAP35DT00016', 'CAP3500016', ''),
(17, 'FUS', 'DT', 67, 'Thermal Fuse', 'Tripping Time Test', 'Current limit < 5A', 'Sent to CPRI', 'TST002', '2025-07-16', 'FUS67DT00017', 'FUS6700017', NULL),
(18, 'PCB', 'IT', 67, 'Sensor Interface Board', 'Functional Verification', 'Response time under 20ms', 'Sent to CPRI', 'TST002', '2025-07-16', 'PCB67IT00018', 'PCB6700018', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `login_register`
--
ALTER TABLE `login_register`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `productsdata`
--
ALTER TABLE `productsdata`
  ADD PRIMARY KEY (`serial_number`),
  ADD UNIQUE KEY `product_id` (`product_id`);

--
-- Indexes for table `testingdata`
--
ALTER TABLE `testingdata`
  ADD PRIMARY KEY (`roll_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `login_register`
--
ALTER TABLE `login_register`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `productsdata`
--
ALTER TABLE `productsdata`
  MODIFY `serial_number` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `testingdata`
--
ALTER TABLE `testingdata`
  MODIFY `roll_number` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
