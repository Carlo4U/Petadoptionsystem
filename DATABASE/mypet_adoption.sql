-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2025 at 04:14 AM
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
-- Database: `mypet_adoption`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(20) NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `username`, `email`, `password`, `created_at`, `role`) VALUES
(1, 'awdawdawd', '', 'admin1234@gmail.com', '$2y$10$TM5bDvUGbJc4cF1gyXQAsu74LQUtHMBE1W8NIqIs5gtPMIULOt0nC', '2025-11-26 01:08:20', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `adoption_requests`
--

CREATE TABLE `adoption_requests` (
  `request_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `pet_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('Pending','Approved','Declined') DEFAULT 'Pending',
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `request_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adoption_requests`
--

INSERT INTO `adoption_requests` (`request_id`, `user_id`, `pet_id`, `message`, `status`, `date`, `request_date`) VALUES
(4, 4, 4, 'awdawdawd', 'Approved', '2025-11-25 10:03:18', '2025-11-25 18:03:18');

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `pet_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `breed` varchar(255) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `status` enum('Available','Adopted') DEFAULT 'Available',
  `description` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`pet_id`, `name`, `type`, `breed`, `age`, `gender`, `status`, `description`, `photo`) VALUES
(3, 'jazz', 'Golden', 'Golden ', 1, 'male', 'Available', 'Jazz the clingy', '1.avif'),
(4, 'mike', 'awda', 'awdawd', 1, 'male', 'Available', 'awdawdaw', '2.webp'),
(5, 'awdawd', 'awdaw', 'dawda', 1, 'male', 'Available', 'awdawdawdawdawd', '3.webp'),
(6, 'adawd', 'awdawda', 'wdawdawd', 1, 'male', 'Available', 'awdadawdawd', '4.webp');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, 'carlo jsutine suba', 'subacarlo431@gmail.com', '$2y$10$8cTZ1reMw5kckoCcLt66K.htYiY2uCAOpxzrDPnOlij6BTwEoHcGe', 'user'),
(2, 'Administrator', 'admin@example.com', '$2y$10$2jXlPbWud/xh8pAFblvYcOwE8J2/K6iYG3PaY5E9OQj1YhMn3hfXW', 'admin'),
(3, 'Carlo Justine', 'Masteradmin@gmail.com', '$2y$10$nD9U6wji849JkZEE4S2QkuH9e7tqvMKJvKvd6UhatvHzGAWDwL.Ey', 'admin'),
(4, 'jett', 'jett@gmail.com', '$2y$10$dVb2N1mIh6ZlDW5JkLTx9.kw.TlbdwUI0KCh7hzFHstSxUiRmwg/2', 'user'),
(5, 'celtech', 'brim@gmail.com', '$2y$10$WmegCQyiWqxoJ.RXb9fEa.NUcx5OIYLV1ogj1HH7bk1BWunuFnBge', 'user'),
(6, 'renzo rivera', 'renzo@gmail.com', '$2y$10$AXIucf0/w61ilGR1MmnX3ONHerVZBJfTOvLMmJdDjZlM.XHErm7dO', 'user'),
(7, 'renzo rivera', 'renzo1@gmail.com', '$2y$10$e6M/E8sBjVkyv2n2J7RGdOPA1sK5cmDu2LvIk.DcCB9EeOdM4D5oK', 'user'),
(8, 'ADS-CARL', 'carl@gmail.com', '$2y$10$kM9pkxW7xkEoDGwntWdpv.OTQ7TFk/UkNiYtywvzg2e2Sf1HJPa5i', 'user'),
(9, 'carlo justine', 'carlojustine@gmail.com', '$2y$10$S6EjGGod4KjIU7wDiqTk.Ok.Zn4mcz.ETshY84JssSGb193JnOcda', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `adoption_requests`
--
ALTER TABLE `adoption_requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `pet_id` (`pet_id`);

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`pet_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `adoption_requests`
--
ALTER TABLE `adoption_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
  MODIFY `pet_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `adoption_requests`
--
ALTER TABLE `adoption_requests`
  ADD CONSTRAINT `adoption_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `adoption_requests_ibfk_2` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`pet_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
