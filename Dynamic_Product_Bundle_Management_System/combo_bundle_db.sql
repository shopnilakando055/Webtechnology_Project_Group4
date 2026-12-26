-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2026 at 04:16 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `combo_bundle_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_code` varchar(30) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bundle_tier` varchar(80) NOT NULL,
  `items_summary` text NOT NULL,
  `size` varchar(10) NOT NULL DEFAULT 'M',
  `quantity` int(11) NOT NULL DEFAULT 1,
  `subtotal` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Processing',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `delivery_man_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `user_id`, `bundle_tier`, `items_summary`, `size`, `quantity`, `subtotal`, `discount_amount`, `total_amount`, `status`, `created_at`, `delivery_man_id`) VALUES
(4, 'ORD-6907', 8, 'Any 2 Items (5% OFF)', 'Shirt (Maroon), T-shirt (White)', 'XXL', 1, 2000.00, 100.00, 1900.00, 'Processing', '2026-12-13 14:47:11', 6),
(5, 'ORD-4990', 8, 'Full Combo (8% OFF)', 'Shirt (Maroon), T-shirt (White), Pant (Maroon)', 'M', 1, 3250.00, 260.00, 2990.00, 'Delivered', '2026-12-13 14:48:27', 7),
(6, 'ORD-3264', 9, 'Any 2 Items (5% OFF)', 'Shirt (Maroon), T-shirt (White)', 'XXL', 1, 2000.00, 100.00, 1900.00, 'Processing', '2026-12-13 15:10:23', 7);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `color` varchar(50) NOT NULL,
  `color_hex` varchar(20) NOT NULL DEFAULT '#6B1426',
  `sizes` varchar(60) NOT NULL DEFAULT 'S,M,L,XL,XXL',
  `stock_status` varchar(30) NOT NULL DEFAULT 'In Stock',
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `color`, `color_hex`, `sizes`, `stock_status`, `image_path`, `created_at`) VALUES
(1, 'Oxford Shirt - Maroon', 'Shirt', 1250.00, 'Maroon', '#6B1426', 'S,M,L,XL,XXL', 'In Stock', 'assets/images/shirt-maroon.jpg', '2026-12-10 17:23:33'),
(2, 'Oxford Shirt - Navy', 'Shirt', 1250.00, 'Navy', '#1C274C', 'S,M,L,XL,XXL', 'In Stock', 'assets/images/shirt-navy.jpg', '2026-12-10 17:23:33'),
(3, 'Oxford Shirt - Olive', 'Shirt', 1250.00, 'Olive', '#4A533E', 'S,M,L,XL,XXL', 'In Stock', 'assets/images/shirt-olive.jpg', '2026-12-10 17:23:33'),
(4, 'Oxford Shirt - Black', 'Shirt', 1250.00, 'Black', '#1F1F1F', 'S,M,L,XL,XXL', 'In Stock', 'assets/images/shirt-black.jpg', '2026-12-10 17:23:33'),
(5, 'Oxford Shirt - Beige', 'Shirt', 1250.00, 'Beige', '#D9C9B6', 'S,M,L,XL,XXL', 'In Stock', 'assets/images/shirt-beige.jpg', '2026-12-10 17:23:33'),
(6, 'Crewneck T-Shirt - White', 'T-shirt', 750.00, 'White', '#FFFFFF', 'S,M,L,XL,XXL', 'In Stock', 'assets/images/tshirt-white.jpg', '2026-12-10 17:23:33'),
(7, 'Crewneck T-Shirt - Black', 'T-shirt', 750.00, 'Black', '#181818', 'S,M,L,XL,XXL', 'In Stock', 'assets/images/tshirt-black.jpg', '2026-12-10 17:23:33'),
(8, 'Crewneck T-Shirt - Slate Gray', 'T-shirt', 750.00, 'Slate Gray', '#71717A', 'S,M,L,XL,XXL', 'In Stock', 'assets/images/tshirt-slategray.jpg', '2026-12-10 17:23:33'),
(9, 'Crewneck T-Shirt - Navy', 'T-shirt', 750.00, 'Navy', '#1C274C', 'S,M,L,XL,XXL', 'In Stock', 'assets/images/tshirt-navy.jpg', '2026-12-10 17:23:33'),
(10, 'Crewneck T-Shirt - Cream', 'T-shirt', 750.00, 'Cream', '#F5EFE6', 'S,M,L,XL,XXL', 'In Stock', 'assets/images/tshirt-cream.jpg', '2026-12-10 17:23:33'),
(11, 'Chino Pant - Maroon', 'Pant', 1250.00, 'Maroon', '#6B1426', 'S,M,L,XL,XXL', 'In Stock', 'assets/images/pant-maroon.jpg', '2026-12-10 17:23:33'),
(12, 'Chino Pant - Navy', 'Pant', 1250.00, 'Navy', '#1C274C', 'S,M,L,XL,XXL', 'In Stock', 'assets/images/pant-navy.jpg', '2026-12-10 17:23:33'),
(13, 'Chino Pant - Black', 'Pant', 1250.00, 'Black', '#1F1F1F', 'S,M,L,XL,XXL', 'In Stock', 'assets/images/pant-black.jpg', '2026-12-10 17:23:33'),
(14, 'Chino Pant - Olive', 'Pant', 1250.00, 'Olive', '#4A533E', 'S,M,L,XL,XXL', 'In Stock', 'assets/images/pant-olive.jpg', '2026-12-10 17:23:33'),
(15, 'Chino Pant - Khaki', 'Pant', 1250.00, 'Khaki', '#C8B89E', 'S,M,L,XL,XXL', 'In Stock', 'assets/images/pant-khaki.jpg', '2026-12-10 17:23:33');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `order_id`, `rating`, `comment`, `created_at`) VALUES
(1, 1, 8, 5, 4, 'avarage', '2026-12-13 14:52:19');

-- --------------------------------------------------------

--
-- Table structure for table `saved_combos`
--

CREATE TABLE `saved_combos` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `combo_name` varchar(120) NOT NULL,
  `discount_label` varchar(30) NOT NULL DEFAULT '8% OFF',
  `details` text NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `saved_combos`
--

INSERT INTO `saved_combos` (`id`, `user_id`, `combo_name`, `discount_label`, `details`, `total_price`, `created_at`) VALUES
(4, 8, 'Custom Combo (XXL)', '5% OFF', 'Shirt (Maroon), T-shirt (White) • Size: XXL', 1900.00, '2026-12-13 14:47:11'),
(5, 8, 'Custom Combo (M)', '8% OFF', 'Shirt (Maroon), T-shirt (White), Pant (Maroon) • Size: M', 2990.00, '2026-12-13 14:48:27'),
(6, 9, 'Custom Combo (XXL)', '5% OFF', 'Shirt (Maroon), T-shirt (White) • Size: XXL', 1900.00, '2026-12-13 15:10:23');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT '',
  `city` varchar(100) DEFAULT '',
  `address` varchar(255) DEFAULT '',
  `role` enum('customer','admin','manager','delivery') DEFAULT 'customer',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `city`, `address`, `role`, `created_at`) VALUES
(4, 'SHOPNIL AKANDO', 'shopnilakando055@gmail.com', '$2y$12$pdGrnHGmI7LsIXY53zND8eoDRK869PL5cKhioFdlLqvAvBpX1Sj4G', '', '', '', 'admin', '2026-12-13 14:32:54'),
(5, 'Shaheel Ahmed', 'shaheel@gmail.com', '$2y$12$.733N0DyjW.eOrG48bCe5.gxD4frRxyeBadhbhU9AA56M4QeuLSgW', '', '', '', 'manager', '2026-12-13 14:34:42'),
(6, 'Hridoy', 'hridoy@gmail.com', '$2y$12$QI3532Dqdt5a/yDQhfETvOcMCHgC1D/eLXhGTxZ6QEft0mI2wn6bG', '', '', '', 'delivery', '2026-12-13 14:43:52'),
(7, 'Shahid', 'shahid@gmail.com', '$2y$12$RpH.wK/PkkMGu7eCQ2TySObXYMRqSqeTJGTuUflvzptW4simHIqIm', '', '', '', 'delivery', '2026-12-13 14:45:51'),
(8, 'Rudaba', 'rudaba@gmail.com', '$2y$12$bwBjGKiL6Qq5zdh3a9lGZObWX1y8tQ2xmhDQ3l036qob9s.McKWNK', '01791883411', 'chattogram', 'halishohor', 'customer', '2026-12-13 14:46:43'),
(9, 'Abul Hossain', 'abulhossain@gmail.com', '$2y$12$7mK/n.82XqVJWUQSHqejauBVnLE3UQSn5jWGo5IPCECUcAdUfnq22', '0178963254', 'Fulbari', 'Fulbari, Dinajpur', 'customer', '2026-12-13 15:10:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`),
  ADD KEY `fk_orders_user` (`user_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_reviews_product` (`product_id`),
  ADD KEY `fk_reviews_user` (`user_id`),
  ADD KEY `fk_reviews_order` (`order_id`);

--
-- Indexes for table `saved_combos`
--
ALTER TABLE `saved_combos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_saved_combos_user` (`user_id`);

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
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `saved_combos`
--
ALTER TABLE `saved_combos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_reviews_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `saved_combos`
--
ALTER TABLE `saved_combos`
  ADD CONSTRAINT `fk_saved_combos_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
