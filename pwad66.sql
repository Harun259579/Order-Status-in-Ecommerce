-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 25, 2025 at 08:26 AM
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
-- Database: `pwad66`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(6) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `photo`, `created_at`) VALUES
(5, 'abrar', 'abrarharun97473@gmail.com', '$2y$10$g0/ewbyY4P4t6GlHnNCZn.usYU7WuKQ2EzEXIkQfb5o4qh6KmxEuS', '1756090903-4.jpg', '2025-08-23 03:41:07');

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

CREATE TABLE `attributes` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `sizes` varchar(200) DEFAULT NULL,
  `colors` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `attributes`
--

INSERT INTO `attributes` (`id`, `product_id`, `sizes`, `colors`, `created_at`) VALUES
(5, 6, 'L,XL', '', '2025-08-06 09:45:34'),
(6, 10, '', '#b01c1c,#b3f4d3', '2025-08-10 09:52:13'),
(7, 11, 'L', '#000000,#ebe5e5', '2025-08-10 09:52:55'),
(8, 12, '', '#645e5e,#533df5', '2025-08-10 09:54:15'),
(9, 13, '', '#151313,#faf4f4', '2025-08-12 11:54:38'),
(10, 14, '', '#000000,#c2a8a8,#fdf7f7', '2025-08-12 11:55:51'),
(11, 15, '', '#221c1c,#7d1212,#ac6262', '2025-08-12 12:00:05');

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` enum('open','ordered') DEFAULT 'open',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(2, 1, 'ordered', '2025-08-23 10:11:55', '2025-08-23 10:23:44'),
(3, 1, 'ordered', '2025-08-23 10:24:24', '2025-08-23 10:24:28'),
(4, 1, 'open', '2025-08-23 10:28:00', '2025-08-23 10:28:00');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `qty`, `unit_price`, `created_at`) VALUES
(8, 4, 6, 1, 600.00, '2025-08-25 09:14:59');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(6) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `created_at`) VALUES
(1, 'Books', '2025-07-31'),
(2, 'Cloths', '2025-07-31'),
(3, 'Electronics', '2025-07-31'),
(4, 'Foods', '2025-07-31'),
(5, 'Drinks', '2025-08-12'),
(6, 'Grocery', '2025-08-12'),
(7, 'Shoes', '2025-08-12'),
(8, 'Cosmetics', '2025-08-13'),
(9, 'Fasion', '2025-08-13');

-- --------------------------------------------------------

--
-- Table structure for table `contact_message`
--

CREATE TABLE `contact_message` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(4) NOT NULL DEFAULT 0,
  `is_replied` tinyint(1) DEFAULT 0,
  `reply_text` text DEFAULT NULL,
  `replied_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `contact_message`
--

INSERT INTO `contact_message` (`id`, `name`, `email`, `subject`, `message`, `is_read`, `is_replied`, `reply_text`, `replied_at`, `created_at`) VALUES
(1, 'abrar', 'abc23@gmail.com', 'test', 'hi,now face problem in buy products', 1, 0, NULL, NULL, '2025-08-13 12:33:42'),
(2, 'asikh', 'abrarharun97473@gmail.com', 'test', 'hy bd', 1, 1, 'testing pre', '2025-08-21 11:37:37', '2025-08-19 04:04:26'),
(3, 'abrar', 'abcs@gmail.com', 'test', 'hello', 1, 0, NULL, NULL, '2025-08-19 04:34:27');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` int(11) NOT NULL,
  `code` varchar(64) NOT NULL,
  `discount_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `scope` enum('all','product') NOT NULL DEFAULT 'all',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `usage_limit` int(11) NOT NULL,
  `usage_count` int(11) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `discount_percent`, `scope`, `status`, `usage_limit`, `usage_count`, `start_date`, `end_date`, `created_at`) VALUES
(2, 't200', 5.00, 'all', 'active', 3, 0, '2025-08-24', '2025-08-28', '2025-08-25 10:09:25'),
(11, 'S44', 15.00, 'product', 'active', 4, 0, '2025-08-26', '2025-08-29', '2025-08-25 11:02:02'),
(12, 'D45', 34.00, 'product', 'active', 5, 0, '2025-08-20', '2025-08-30', '2025-08-25 11:18:21'),
(13, 'T33', 10.00, 'product', 'active', 2, 0, '2025-08-24', '2025-08-29', '2025-08-25 11:43:51');

-- --------------------------------------------------------

--
-- Table structure for table `coupon_products`
--

CREATE TABLE `coupon_products` (
  `id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coupon_products`
--

INSERT INTO `coupon_products` (`id`, `coupon_id`, `product_id`) VALUES
(11, 11, 10),
(13, 12, 18),
(14, 13, 6);

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `change_type` enum('in','out') NOT NULL,
  `quantity` int(11) NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `product_id`, `change_type`, `quantity`, `remarks`, `created_at`) VALUES
(1, 6, 'in', 20, 'Denim T-Shirt', '2025-08-06 10:27:04'),
(2, 6, 'out', 50, 'Sold by Hasan', '2025-08-06 10:31:59'),
(3, 9, 'in', 5, '', '2025-08-06 10:33:25'),
(4, 9, 'in', 5, '', '2025-08-06 10:33:54');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `unit_price` int(8) NOT NULL,
  `selling_price` int(8) NOT NULL,
  `stock_amount` int(11) DEFAULT NULL,
  `has_attributes` tinyint(1) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `book_type` varchar(50) DEFAULT NULL,
  `virtual_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `description`, `product_image`, `unit_price`, `selling_price`, `stock_amount`, `has_attributes`, `category_id`, `book_type`, `virtual_file`, `created_at`) VALUES
(6, 'T-Shirt', 'Denim T-Shirt', '1754473534_t-shirt.jpg', 500, 600, 70, 1, 2, NULL, NULL, '2025-08-06 09:45:34'),
(9, 'Laravel12 Tutorial', 'TaTa McGrow Hill', '1754473942_laravel12.jpg', 750, 1200, 60, 0, 1, 'downloadable', '1754473942_file-sample_150kB.pdf', '2025-08-06 09:52:22'),
(10, 'Three Pcs', 'lorem ipsum dolor sit ammet', '1754819533_threepcs.jpg', 650, 1000, 50, 1, 2, NULL, NULL, '2025-08-10 09:52:13'),
(11, 'Trouser', 'lorem ipsum dololr sit ammet', '1754819575_trouser.jpg', 300, 450, 100, 1, 2, NULL, NULL, '2025-08-10 09:52:55'),
(12, 'Samsung Galaxy S25 Ultra', 'lorem ipsum dolor sit amet', '1754819655_phone.jpg', 100000, 115000, 20, 1, 3, NULL, NULL, '2025-08-10 09:54:15'),
(13, 'Shoes', 'Best Quality', '1754999678_3.jpg', 1200, 1500, 120, 1, 7, NULL, NULL, '2025-08-12 11:54:38'),
(14, 'Shoes', 'High Quality', '1754999751_5.jpg', 1200, 1500, 120, 1, 7, NULL, NULL, '2025-08-12 11:55:51'),
(15, 'Freez', 'Samsung ', '1755000005_6.jpg', 70000, 90000, 134, 1, 3, NULL, NULL, '2025-08-12 12:00:05'),
(17, 'Freez', 'Best Quality', '1755000088_8.jpg', 70000, 90000, 134, 0, 3, NULL, NULL, '2025-08-12 12:01:28'),
(18, 'Soft Drinks', 'Best Quality', '1755000284_9.jpg', 550, 700, 12134, 0, 5, NULL, NULL, '2025-08-12 12:04:44');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(6) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `token` varchar(150) NOT NULL,
  `verified` tinyint(1) NOT NULL DEFAULT 0,
  `reset_token` varchar(150) NOT NULL,
  `reset_expires` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `token`, `verified`, `reset_token`, `reset_expires`, `created_at`) VALUES
(1, 'Abrar', 'abrarharun97473@gmail.com', '$2y$10$33deHVogglVRfsYiS0xPz.A.lElhMReBwELW25VVVla4J2QLQ2HKu', '', 1, '', '0000-00-00 00:00:00', '2025-08-13 09:20:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_cart_product` (`cart_id`,`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_message`
--
ALTER TABLE `contact_message`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contact_email` (`email`),
  ADD KEY `idx_contact_replied` (`is_replied`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_code` (`code`);

--
-- Indexes for table `coupon_products`
--
ALTER TABLE `coupon_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_coupon_product` (`coupon_id`,`product_id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `attributes`
--
ALTER TABLE `attributes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `contact_message`
--
ALTER TABLE `contact_message`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `coupon_products`
--
ALTER TABLE `coupon_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attributes`
--
ALTER TABLE `attributes`
  ADD CONSTRAINT `attributes_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `coupon_products`
--
ALTER TABLE `coupon_products`
  ADD CONSTRAINT `coupon_products_ibfk_1` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
