-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 25, 2025 at 08:23 AM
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
-- Database: `courier_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`) VALUES
(1, 'Admin', 'admin@gmail.com', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `agent`
--

CREATE TABLE `agent` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `agent`
--

INSERT INTO `agent` (`id`, `name`, `email`, `password`, `city`) VALUES
(1, 'Laiba', 'laiba@gmail.com', 'laiba123', 'karachi'),
(2, 'Faiz', 'faiz@gmail.com', 'faiz123', 'Islamabad'),
(4, 'Sehaam Ahmed', 'sehaam@gmail.com', 'sehaam123', 'karachi'),
(5, 'Afifa', 'afifa@gmail.com', 'afifa123', 'lahore'),
(6, 'Atif', 'atif@gmail.com', 'atif123', 'quetta'),
(7, 'Shaheer', 'shaheer@gmail.com', 'shaheer123', 'sialkot'),
(8, 'Hussain', 'hussain@gmail.com', 'hussain123', 'multan');

-- --------------------------------------------------------

--
-- Table structure for table `courier`
--

CREATE TABLE `courier` (
  `id` int(11) NOT NULL,
  `consignment_no` varchar(100) DEFAULT NULL,
  `sender_name` varchar(100) DEFAULT NULL,
  `sender_contact` varchar(15) NOT NULL,
  `sender_city` varchar(100) DEFAULT NULL,
  `receiver_name` varchar(100) DEFAULT NULL,
  `receiver_contact` varchar(15) NOT NULL,
  `receiver_city` varchar(100) DEFAULT NULL,
  `weight` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courier`
--

INSERT INTO `courier` (`id`, `consignment_no`, `sender_name`, `sender_contact`, `sender_city`, `receiver_name`, `receiver_contact`, `receiver_city`, `weight`, `price`, `status`, `created_at`) VALUES
(11, 'CN6894c9cd74c45', 'Ali Raza', '03000696969', 'Islamabad', 'Ahmed ali', '03111234567', 'Multan', '2.94 kg', 1000.00, 'Pending', '2025-08-07 12:44:13'),
(12, 'CN6894f1dc0b2a5', 'Ruhab Ahmed', '0300069696', ' Karachi', 'Ahmed ali', '03111234567', 'Multan', '4 kg', 600.00, 'Delivered', '2025-08-07 15:35:08'),
(13, 'CN68957a805f27c', 'Mubashir', '036651468512', 'quetta', 'Ahad Ali', '03111234567', 'swat', '6 lit', 1200.00, 'Cancelled', '2025-08-08 01:18:08'),
(14, 'CN689597184f6c6', 'Umama Imran ', '036651468558', ' Karachi', 'Anaya Ahmed', '02515820036', 'Lahore', '4.5 kg', 1000.00, 'In Transit', '2025-08-08 03:20:08'),
(15, 'CN68959741a0960', 'Ali Raza', '036651468512', 'Islamabad', 'Sana Khan', '03111234567', 'Hyderabad', '5 g', 600.00, 'Delivered', '2025-08-08 03:20:49'),
(16, 'CN68961a53ce13b', 'Armaan', '036651468512', 'Lahore', 'Umair saeed', '02515820036', 'karachi', '2.8 lit', 700.00, 'Cancelled', '2025-08-08 12:40:03'),
(17, 'CN68961c75e0225', 'Muqit', '036651468512', 'peshawar', 'Daniyal Shah', '02515820036', 'swat', '10 g', 600.00, 'Cancelled', '2025-08-08 12:49:09'),
(18, 'CN68961d53d8704', 'Laiba Sheikh', '0300069696', 'Hyderabad', 'Ahad Raza', '02515820036', 'swat', '5 g', 1000.00, 'Delivered', '2025-08-08 12:52:51'),
(19, 'CN689704a182d8e', 'Aliza', '03001234567', 'peshawar', 'Daniyal Shah', '03025582689', 'karachi', '5 kg', 350.00, 'Delivered', '2025-08-09 05:19:45'),
(22, 'CN68984c9e2b98a', 'Ali Raza', '03000696969', 'quetta', 'Sana Khan', '03002445357', 'karachi', '2 kg', 600.00, 'Pending', '2025-08-10 04:39:10'),
(23, 'CN68984da17bda3', 'Ali Raza', '03001234567', 'Muree', 'Daniyal Shah', '03002445357', 'Peshawar', '5 kg', 1000.00, 'In Transit', '2025-08-10 04:43:29'),
(24, 'CN6898502d77881', 'Ali Raza', '03001234567', 'Muree', 'Daniyal Shah', '03002445357', 'Peshawar', '5 kg', 1000.00, 'Pending', '2025-08-10 04:54:21'),
(25, 'CN6898522f2a326', 'Ayesha ali', '03000696969', 'peshawar', 'Aryaan Khan', '03002445357', 'Lahore', '4 kg', 1000.00, 'In Transit', '2025-08-10 05:02:55'),
(26, 'CN689852dbea197', 'Ayesha ali', '03000696969', 'peshawar', 'Aryaan Khan', '03002445357', 'Lahore', '4 kg', 1000.00, 'Delivered', '2025-08-10 05:05:47'),
(27, 'CN689852df33f30', 'Ayesha ali', '03000696969', 'peshawar', 'Aryaan Khan', '03002445357', 'Lahore', '4 kg', 1000.00, 'Delivered', '2025-08-10 05:05:51'),
(28, 'CN689f50cc31ef6', 'Danish farooq', '0321222925', 'Islamabad', 'Ayeza danish', '03002445357', 'Hyderabad', '3 kg', 1200.00, 'Pending', '2025-08-15 12:22:52'),
(30, 'CN68a40d9e8e342', 'mehrunnisa', '03185731854', 'quetta', 'mahnoor', '03181759428', 'multan', '3 kg', 700.00, 'In Transit', '2025-08-19 02:37:34'),
(40, 'CN68ab174d1906d', 'Hadi', '03840771648', 'kashmir', 'Zahida', '0371697126', 'karachi', '5 kg', 850.00, 'Pending', '2025-08-24 10:44:45');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(30) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `address` varchar(50) NOT NULL,
  `city` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `address`, `city`, `password`) VALUES
(1, 'Ali Raza	', 'aliraza@gmail.com', '03000696969', 'gulshan', 'karachi', 'aliraza123\r\n'),
(2, 'Mubashir', 'mubashir@gmail.com', '036651468512', 'B 25', 'quetta', 'mubashir123'),
(3, 'Danish farooq', 'danishfarooq@gmail.com', '0321222925', 'Malir ', 'karachi', 'danishfarooq123'),
(4, 'Ruhab Ahmed', 'ruhabahmed@gmail.com', '0300069696', 'Model town ', 'multan', 'ruhabahmed123');

-- --------------------------------------------------------

--
-- Table structure for table `sms_history`
--

CREATE TABLE `sms_history` (
  `id` int(11) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `sent_at` datetime NOT NULL,
  `status` varchar(20) DEFAULT 'SENT'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sms_history`
--

INSERT INTO `sms_history` (`id`, `phone_number`, `message`, `sent_at`, `status`) VALUES
(1, '03002445357', 'Your courier with Consignment No: CN689f50cc31ef6 has been delivered on 2025-08-15. Thank you for using our service.', '2025-08-15 20:50:26', 'SENT'),
(2, '03002445357', 'Your courier with Consignment No: CN689f50cc31ef6 has been delivered on 2025-08-15. Thank you for using our service.', '2025-08-15 22:08:51', 'SENT'),
(3, '03002445357', 'Your courier with Consignment No: CN689f50cc31ef6 has been delivered on 2025-08-15. Thank you for using our service.', '2025-08-15 22:09:21', 'SENT'),
(4, '03002445357', 'Your courier with Consignment No: CN689f50cc31ef6 has been delivered on 2025-08-15. Thank you for using our service.', '2025-08-15 22:09:33', 'SENT'),
(5, '03002445357', 'Your courier with Consignment No: CN689f50cc31ef6 has been delivered on 2025-08-15. Thank you for using our service.', '2025-08-15 22:37:06', 'SENT'),
(6, '03111234567', 'Your courier with Consignment No: CN6894c9cd74c45 has been delivered on 2025-08-15. Thank you for using our service.', '2025-08-15 22:37:23', 'SENT'),
(7, '03111234567', 'Your courier with Consignment No: CN6894c9cd74c45 has been delivered on 2025-08-15. Thank you for using our service.', '2025-08-15 22:42:35', 'SENT'),
(8, '03002445357', 'Your courier with Consignment No: CN689f50cc31ef6 has been delivered on 2025-08-15. Thank you for using our service.', '2025-08-15 22:51:19', 'SENT'),
(9, '03111234567', 'Your courier with Consignment No: CN6894c9cd74c45 has been delivered on 2025-08-16. Thank you for using our service.', '2025-08-16 21:24:20', 'SENT');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `agent`
--
ALTER TABLE `agent`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `courier`
--
ALTER TABLE `courier`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `consignment_no` (`consignment_no`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sms_history`
--
ALTER TABLE `sms_history`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `agent`
--
ALTER TABLE `agent`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `courier`
--
ALTER TABLE `courier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sms_history`
--
ALTER TABLE `sms_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
