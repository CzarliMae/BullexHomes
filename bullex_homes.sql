-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 11, 2026 at 03:11 PM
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
-- Database: `bullex_homes`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `activity` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`log_id`, `user_id`, `activity`, `created_at`) VALUES
(1, 1, 'Logged In', '2026-07-11 09:40:33'),
(2, 2, 'Logged In', '2026-07-11 09:41:09'),
(3, 2, 'Logged Out', '2026-07-11 10:01:48'),
(4, 1, 'Logged In', '2026-07-11 10:01:49'),
(5, 1, 'Logged Out', '2026-07-11 10:01:55'),
(6, 1, 'Logged In', '2026-07-11 10:06:06'),
(7, 1, 'Logged Out', '2026-07-11 10:16:03'),
(8, 1, 'Logged In', '2026-07-11 10:54:35'),
(9, 1, 'Logged Out', '2026-07-11 10:54:38'),
(10, 2, 'Logged In', '2026-07-11 10:54:48'),
(11, 2, 'Logged Out', '2026-07-11 12:11:59'),
(12, 1, 'Logged In', '2026-07-11 12:43:01'),
(13, 1, 'Logged Out', '2026-07-11 12:43:03'),
(14, 2, 'Logged In', '2026-07-11 12:43:15'),
(15, 2, 'Logged Out', '2026-07-11 12:47:40'),
(16, 1, 'Logged In', '2026-07-11 12:47:44'),
(17, 1, 'Logged Out', '2026-07-11 12:52:32');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(1, 'Modern Container Homes'),
(2, 'Luxury Prefab'),
(3, 'Office Units'),
(4, 'Prefab Warehouse'),
(5, 'Prefab Villas'),
(6, 'Kiosk and Guard House'),
(7, 'Garden Office'),
(8, 'Tiny Prefab Cabin'),
(9, 'Outdoor Kitchen'),
(10, 'Rustic Container Cabin'),
(11, 'Container Gym'),
(12, 'Creative Studio'),
(13, 'Luxury Dream House');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `status` enum('Pending','Processing','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `products` (`product_id`, `category_id`, `product_name`, `description`, `price`, `stock`, `image`) VALUES
(1, 1, 'Modern One-Bedroom', 'A comfortable one-bedroom container home for personal living or vacation use.', 850000.00, 4, 'home1.png'),
(2, 2, 'Luxury Family Home', 'A spacious prefab home designed for refined family living.', 1650000.00, 3, 'home2.png'),
(3, 3, 'Compact Office Unit', 'A practical and stylish container workspace for small businesses.', 625000.00, 6, 'home3.png'),
(4, 4, 'Pre-Engineered Warehouse', 'A durable wide-span prefab warehouse for commercial and industrial use.', 2450000.00, 2, 'prefab-warehouse.png'),
(5, 5, 'Tropical Two-Story Villa', 'A premium modular villa with broad windows and a sheltered terrace.', 3200000.00, 2, 'prefab-villa.png'),
(6, 6, 'Compact Service Kiosk', 'A compact prefab kiosk suitable for security, service, or retail use.', 285000.00, 8, 'prefab-kiosk.png'),
(7, 7, 'Glass Garden Office', 'A quiet glass-walled garden workspace with a warm modern interior.', 475000.00, 5, 'home4.jpg'),
(8, 8, 'Warm Timber Cabin', 'A cozy compact prefab cabin for backyard living or weekend stays.', 695000.00, 4, 'home5.jpg'),
(9, 9, 'Container Outdoor Kitchen', 'An open-air container kitchen and entertainment space.', 540000.00, 4, 'home6.jpg'),
(10, 10, 'Rustic Woodland Cabin', 'A container cabin finished in warm timber for a natural retreat.', 785000.00, 3, 'home7.jpg'),
(11, 11, 'Two-Level Container Gym', 'A commercial-ready modular fitness studio with two training levels.', 1450000.00, 2, 'home8.jpg'),
(12, 12, 'Glass Creative Studio', 'A bright glass-fronted container studio for creative or office work.', 595000.00, 5, 'home9.jpg'),
(13, 13, 'Luxury Dream House', 'A bold multi-level luxury home concept with generous entertainment spaces.', 4850000.00, 1, 'home10.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(111) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `role` enum('admin','buyer') NOT NULL DEFAULT 'buyer',
  `verified` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `fullname`, `email`, `password`, `address`, `contact`, `role`, `verified`, `created_at`, `image`) VALUES
(1, 'Czarli Mae M. Tolentino', 'cmtolentino1@fit.edu.ph', '$2y$10$5PVqEU/somT1Fz5XCM64wOWvpog2ItE1W1curTifbAbFMhVBuhFmi', '14-C Tower 2 Avida Towers San Lazaro Santa Cruz', '09629152417', 'admin', 0, '2026-07-11 09:38:03', NULL),
(2, 'Sean Liam A. Bolor', 'sabolor@fit.edu.ph', '$2y$10$Iq/qyXo4Z3rKHICP.gM1de4l3zkYmZrjqjvsORgiBBRbDVJ5rKBPK', '957 Eloisa St. Sampaloc Manila', '09768877889', 'buyer', 0, '2026-07-11 09:40:18', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
