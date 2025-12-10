-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Dec 10, 2025 at 05:15 PM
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
-- Database: `uc`
--

-- --------------------------------------------------------

--
-- Table structure for table `custom_units`
--

CREATE TABLE `custom_units` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `unit_name` varchar(50) DEFAULT NULL,
  `base_unit` varchar(50) DEFAULT NULL,
  `conversion_factor` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `custom_units`
--

INSERT INTO `custom_units` (`id`, `username`, `category`, `unit_name`, `base_unit`, `conversion_factor`) VALUES
(11, 'abi', 'length', 'Appleq', 'Centimeter', 0.03),
(14, 'abi', 'length', 'Appleq1', 'Kilometer', 2000),
(15, 'abi', 'time', 's', 'Hour', 7200),
(16, 'abi', 'weight', 'dd', 'Pound', 907.184),
(18, 'abi', 'volume', 'SS', 'Gallon', 113.56230000000001),
(19, 'abi', 'length', 'Handspan22', 'Meter', 3);

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

CREATE TABLE `history` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `input_value` double DEFAULT NULL,
  `from_unit` varchar(50) DEFAULT NULL,
  `to_unit` varchar(50) DEFAULT NULL,
  `result` double DEFAULT NULL,
  `example` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `history`
--

INSERT INTO `history` (`id`, `username`, `type`, `input_value`, `from_unit`, `to_unit`, `result`, `example`) VALUES
(1, 's', 'length', 123, 'Centimeter', 'Meter', 1.23, NULL),
(2, 's', 'temperature', 100, 'Fahrenheit', 'Celsius', 37.777777777778, NULL),
(3, 'abi', 'length', 133, 'Meter', 'Centimeter', 13300, NULL),
(4, 'abi', 'length', 18, 'Meter', 'Centimeter', 1800, NULL),
(5, 'abi', 'length', 2, 'Meter', 'Centimeter', 200, NULL),
(6, 'abi', 'length', 1000, 'Meter', 'Kilometer', 1, NULL),
(7, 'abi', 'length', 170, 'cm', 'm', 1.7, '📏 Like a key or coin'),
(8, 'abi', 'length', 120, 'cm', 'm', 1.2, '📏 Like a key or coin'),
(9, 'abi', 'length', 190, 'cm', 'm', 1.9000000000000001, '📏 Like a key or coin'),
(10, 'abi', 'length', 1000, 'cm', 'm', 10, '✏️ Like a pencil length'),
(11, 'abi', 'Length', 180, 'Centimeter', 'Meter', 1.8, ''),
(12, 's', 'Weight', 23, 'Kilometer', 'Gram', 0, ''),
(13, 's', 'Weight', 156, 'Kilogram', 'Gram', 156000, ''),
(14, 's', 'Weight', 156, 'Kilogram', 'Gram', 156000, ''),
(15, 's', 'Length', 667, 'Meter', 'Centimeter', 66700, 'Very tall structure (like a tower).'),
(16, 's', 'length', 123, 'Centimeter', 'Meter', 1.23, 'Length of a pen'),
(17, 'abi', 'weight', 95, 'Kilogram', 'Pound', 209.43931991745887, 'Motorbike weight'),
(18, 'abi', 'weight', 100, '0', 'Gram', 100000, NULL),
(19, 'abi', 'length', 10, '0', 'Centimeter', 2000, NULL),
(20, 'abi', 'length', 10, '0', 'Meter', 20, NULL),
(21, 'abi', 'length', 10, '0', 'Meter', 20, NULL),
(22, 'abi', 'length', 100, '0', 'Meter', 300, NULL),
(23, 'abi', 'length', 100, '0', 'Meter', 300, NULL),
(24, 'abi', 'length', 100, '0', 'Meter', 1, NULL),
(25, 'abi', 'length', 100, '0', 'Meter', 1, NULL),
(26, 'abi', 'length', 200, '0', 'Kilometer', 0.2, NULL),
(27, 'abi', 'length', 123, '0', 'Centimeter', 12300, NULL),
(28, 'abi', 'length', 123, '0', 'Centimeter', 12300, NULL),
(29, 'abi', 'length', 123, '0', 'Centimeter', 12300, NULL),
(30, 'abi', 'length', 123, '0', 'Centimeter', 12300, NULL),
(31, 'abi', 'length', 33, 'Kilometer', 'Meter', 33000, NULL),
(32, 'abi', 'length', 33, 'Kilometer', 'Meter', 33000, NULL),
(33, 'abi', 'length', 33, 'Apple', 'Centimeter', 9900, NULL),
(34, 'abi', 'length', 33, 'Apple', 'Centimeter', 9900, NULL),
(35, 'abi', 'length', 200, 'Handspan11', 'Meter', 4, NULL),
(36, 'abi', 'length', 2, 'ap', 'Centimeter', 400, NULL),
(37, 'abi', 'length', 5, 'Meter', 'Centimeter', 500, NULL),
(38, 'abi', 'length', 5, 'Meter', 'Centimeter', 500, NULL),
(39, 'abi', 'length', 2, 'Appleq1', 'Meter', 4000, NULL),
(40, 'abi', 'length', 2, 'Kilometer', 'Appleq1', 1, NULL),
(41, 'abi', 'length', 4, 'Kilometer', 'Appleq1', 2, NULL),
(42, 'abi', 'length', 4, 'Kilometer', 'Appleq1', 2, NULL),
(43, 'abi', 'time', 2, 'Hour', 'Minute', 120, NULL),
(44, 'abi', 'time', 1, 's', 'Minute', 120, NULL),
(45, 'abi', 'speed', 120, 'Kilometer per Hour', 'Meter per Second', 33.333360000000006, NULL),
(46, 'abi', 'time', 2, 'e', 'Second', 240, NULL),
(47, 'abi', 'data', 1, 'Bit', 'Byte', 0.125, NULL),
(48, 'abi', 'data', 1, 'Byte', 'Bit', 8, NULL),
(49, 'abi', 'energy', 22, 'Kilojoule', 'Joule', 22000, NULL),
(50, 'abi', 'length', 180, 'Centimeter', 'Meter', 1.8, '📏 Like an adult man height'),
(51, 'abi', 'length', 190, 'Centimeter', 'Meter', 1.9000000000000001, '📏 Like an adult man height'),
(52, 'abi', 'length', 201, 'Centimeter', 'Meter', 2.0100000000000002, '🌳 Like a small tree or room height'),
(53, 'abi', 'length', 201, 'Meter', 'Kilometer', 0.201, '🚀 Very large distance (taller than most buildings)'),
(54, 'abi', 'length', 180, 'Meter', 'Kilometer', 0.18, '🚀 Very large distance (taller than most buildings)'),
(55, 'abi', 'length', 500, 'Meter', 'Kilometer', 0.5, '🚀 Very large distance (taller than most buildings)'),
(56, 'abi', 'length', 1000, 'Meter', 'Kilometer', 1, '🚀 Very large distance (taller than most buildings)'),
(57, 'abi', 'length', 500, 'Meter', 'Centimeter', 50000, '🚀 Very large distance (taller than most buildings)'),
(58, 'abi', 'length', 300, 'Meter', 'Centimeter', 30000, '🚀 Very large distance (taller than most buildings)'),
(59, 'abi', 'length', 200, 'Meter', 'Centimeter', 20000, '🚀 Very large distance (taller than most buildings)'),
(60, 'abi', 'length', 180, 'Meter', 'Centimeter', 18000, '🚀 Very large distance (taller than most buildings)'),
(61, 'abi', 'length', 180, 'Centimeter', 'Meter', 1.8, '📏 Like an adult man height'),
(62, 'abi', 'length', 180, 'Centimeter', 'Meter', 1.8, '📏 Like an adult man height'),
(63, 'abi', 'weight', 90, 'Kilogram', 'Gram', 90000, '👨 Like an adult man weight'),
(64, 'abi', 'weight', 200, 'Kilogram', 'Pound', 440.9248840367555, '🏍️ Like a motorbike weight'),
(65, 'abi', 'weight', 200, 'Pound', 'Kilogram', 90.7184, '👨 Like an adult man weight'),
(66, 'abi', 'weight', 250, 'Pound', 'Gram', 113398, '🏍️ Like a motorbike weight'),
(67, 'abi', 'weight', 250, 'Pound', 'Gram', 113398, '🏍️ Like a motorbike weight'),
(68, 'abi', 'weight', 2000, 'Kilogram', 'Pound', 4409.248840367555, '🚚 Like a heavy truck or more'),
(69, 'abi', 'weight', 2000, 'Pound', 'Kilogram', 907.184, '🚗 Like a small car weight'),
(70, 'abi', 'length', 2000, 'Centimeter', 'Kilometer', 0.02, '🚶 Short walking distance (same street)'),
(71, 'abi', 'length', 2000, 'Kilometer', 'Meter', 2000000, '🚀 Very large height (taller than most buildings)'),
(72, 'abi', 'length', 500, 'Meter', 'Centimeter', 50000, '🏢 Very tall structure or building height'),
(73, 'abi', 'length', 200, 'Appleq', 'Foot', 19.685039370078737, '🏢 Like a small building height'),
(74, 'abi', 'length', 500, 'Inch', 'Appleq', 423.3333333333333, '🏢 Like a small building height'),
(75, 'abi', 'speed', 155, 'Kilometer per Hour', 'Meter per Second', 43.05559, '✈️ Very fast (like an airplane)'),
(76, 'abi', 'speed', 100, 'Kilometer per Hour', 'Mile per Hour', 62.13716893342879, '🚗 Highway car speed'),
(77, 'abi', 'weight', 90, 'Kilogram', 'Gram', 90000, '👨 Like an adult man weight'),
(78, 'abi', 'time', 2, 'Hour', 'Minute', 120, '🕒 Part of a day'),
(79, 'abi', 'time', 24, 'Hour', 'Minute', 1440, '📅 A few days'),
(80, 'abi', 'time', 25, 'Hour', 'Minute', 1500, '📅 A few days'),
(81, 'abi', 'time', 1, 'Day', 'Hour', 24, '📅 A few days'),
(82, 'abi', 'time', 24, 'Hour', 'Day', 1, '📅 A few days'),
(83, 'abi', 'time', 45, 'Day', 'Week', 6.428571428571428, '🗓️ Longer than a week'),
(84, 'abi', 'length', 128, 'Centimeter', 'Meter', 1.28, '🧒 Like a school child height'),
(85, 'abi', 'length', 4, 'Handspan22', 'Centimeter', 1200, '🏢 Very tall structure or building height'),
(86, 'abi', 'speed', 152, 'Kilometer per Hour', 'Meter per Second', 42.222256, '✈️ Very fast (like an airplane)'),
(87, 'abi', 'length', 180, 'Centimeter', 'Meter', 1.8, '👨 Like an adult man height'),
(88, 'abi', 'length', 1000, 'Meter', 'Centimeter', 100000, '🏢 Very tall structure or building height'),
(89, 'abi', 'length', 190, 'Centimeter', 'Meter', 1.9000000000000001, '👨 Like an adult man height'),
(90, 'abi', 'length', 500, 'Meter', 'Kilometer', 0.5, '🚶‍♂️ Walk across a neighbourhood'),
(91, 'abi', 'length', 190, 'Centimeter', 'Meter', 1.9000000000000001, '👨 Like an adult man height');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `password`) VALUES
(1, 's', '12'),
(2, 'abi', '12'),
(3, 'abi', '12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `custom_units`
--
ALTER TABLE `custom_units`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `history`
--
ALTER TABLE `history`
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
-- AUTO_INCREMENT for table `custom_units`
--
ALTER TABLE `custom_units`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `history`
--
ALTER TABLE `history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
