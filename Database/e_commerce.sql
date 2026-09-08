-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 12, 2025 at 12:31 PM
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
-- Database: `e_commerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer_reviews`
--

CREATE TABLE `customer_reviews` (
  `review_id` varchar(50) NOT NULL,
  `review_date` date DEFAULT NULL,
  `review_time` time DEFAULT NULL,
  `rating` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_reviews`
--

INSERT INTO `customer_reviews` (`review_id`, `review_date`, `review_time`, `rating`) VALUES
('12', '4635-01-03', '01:12:00', 1),
('4', '2024-01-09', '12:01:00', 3),
('67', '2027-09-06', '09:08:00', 4);

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `inventory_id` int(11) NOT NULL,
  `serial_no` varchar(50) NOT NULL,
  `location` varchar(100) NOT NULL,
  `stock_status` enum('LowStock','CanStock','InStock') NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`inventory_id`, `serial_no`, `location`, `stock_status`, `product_id`, `order_id`) VALUES
(2, '67', 'lahore', 'CanStock', 78, 2),
(3, '90', 'faisalabad', 'LowStock', 78, 2),
(7, '45', 'faisalabad', 'InStock', 78, 2);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `order_date` varchar(50) DEFAULT NULL,
  `payment_method` varchar(20) DEFAULT NULL,
  `order_status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `order_date`, `payment_method`, `order_status`) VALUES
(0, '6', 'credit card', 'cancelled'),
(2, '12', 'cash', 'cancelled'),
(13, '12', 'on', 'on'),
(14, '12', 'credit card', 'delivered'),
(15, '23/06/2024', 'credit card', 'delivered'),
(18, '2026-07-06', 'credit card', 'processed');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `review_id` varchar(50) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `price`, `description`, `review_id`, `order_id`) VALUES
(0, 'laptop', 230000.00, 'good qaulity', '4', 2),
(45, 'mobile', 6700.00, 'good qaulity', '12', 13),
(76, 'charger', 2000.00, 'charging fastly', '4', 2),
(78, 'mobile', 5400.00, 'good qaulity', '4', 2);

-- --------------------------------------------------------

--
-- Table structure for table `user_account`
--

CREATE TABLE `user_account` (
  `user_id` int(11) NOT NULL,
  `order_history` varchar(255) DEFAULT NULL,
  `phone1` bigint(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `house_no` int(11) DEFAULT NULL,
  `street_no` int(11) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `review_id` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_account`
--

INSERT INTO `user_account` (`user_id`, `order_history`, `phone1`, `email`, `password`, `house_no`, `street_no`, `order_id`, `review_id`) VALUES
(2, 'good', 3039489484, 'jameel99117@gmail.com', '$2y$10$ZQW2QL3svT6CnCkAfkUKT.nk0h9XfFXpUHR1rGLi0NTT27ocNOzi6', 12, 13, 2, '4'),
(3, 'good', 987654, '231400001@gift.edu.pk', '$2y$10$y.x4MbH0.NHleF4pMkd0T.0ruPj5KS7G/LIUGXMKpotsmvlfSWz.a', 34, 43, 2, '4'),
(5, 'on way', 3034884898, '231400001@gift.edu.pk', '$2y$10$a9u9ioz6cC5vz2SWfMqh5OuK9M5NZ.VKbf.G2CNBYuzU94AYUM8Um', 56, 12, 14, '12'),
(6, 'on way', 3034884898, '231400096@gift.edu.pk', '$2y$10$aCoZCmzBp90Tq/HRGYS1HOR4GJTb5oEyNkwomHSeBzZg0dsYtgae6', 56, 12, 14, '12'),
(7, 'dont delivered', 3065652801, '231400001@gift.edu.pk', '$2y$10$4AZ/DEuLkbslro.9UOrOD.AIVMBTRsG8MQ.Lbg9HamHoo0cZEpd4q', 45, 13, 14, '12'),
(67, 'good', 28927728282, 'jameel99117@gmail.com', '$2y$10$yd8e6Z9o0kbj3Bl0GqtLZu8/tGly/5y8Sc6UwwTwaTFx6LwbjWD3i', 13, 65, 2, '4');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer_reviews`
--
ALTER TABLE `customer_reviews`
  ADD PRIMARY KEY (`review_id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`inventory_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `review_id` (`review_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `user_account`
--
ALTER TABLE `user_account`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `review_id` (`review_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `inventory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_account`
--
ALTER TABLE `user_account`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`),
  ADD CONSTRAINT `inventory_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`review_id`) REFERENCES `customer_reviews` (`review_id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);

--
-- Constraints for table `user_account`
--
ALTER TABLE `user_account`
  ADD CONSTRAINT `user_account_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `user_account_ibfk_2` FOREIGN KEY (`review_id`) REFERENCES `customer_reviews` (`review_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
