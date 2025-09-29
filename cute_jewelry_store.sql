-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 29, 2025 at 08:53 AM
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
-- Database: `cute_jewelry_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `name_on_card` varchar(100) DEFAULT NULL,
  `card_no` varchar(20) DEFAULT NULL,
  `cvv` varchar(5) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `created_at`, `name_on_card`, `card_no`, `cvv`, `status`) VALUES
(1, 1, 0.00, '2025-09-28 08:18:11', NULL, NULL, NULL, 'Pending'),
(2, 1, 499.00, '2025-09-28 08:32:02', NULL, NULL, NULL, 'Pending'),
(3, 1, 499.00, '2025-09-28 08:41:18', NULL, NULL, NULL, 'Pending'),
(4, 1, 648.00, '2025-09-28 08:49:30', NULL, NULL, NULL, 'Pending'),
(5, 1, 499.00, '2025-09-28 10:29:39', NULL, NULL, NULL, 'Pending'),
(6, 1, 299.00, '2025-09-28 11:37:39', NULL, NULL, NULL, 'Pending'),
(7, 1, 1546.00, '2025-09-28 11:57:30', 'ghanishta', '1010101010101010', '456', 'Pending'),
(8, 1, 4587.00, '2025-09-28 11:58:22', 'ghanishta', '1234567891234567', '456', 'Pending'),
(9, 1, 2195.00, '2025-09-28 13:14:44', 'ayu', '1234567891234567', '789', 'Pending'),
(10, 1, 2394.00, '2025-09-28 13:38:52', NULL, NULL, NULL, 'Pending'),
(11, 2, 1796.00, '2025-09-28 14:12:31', NULL, NULL, NULL, 'Pending'),
(12, 2, 1497.00, '2025-09-28 14:21:15', NULL, NULL, NULL, 'Pending'),
(13, 2, 998.00, '2025-09-28 14:27:25', NULL, NULL, NULL, 'Paid'),
(14, 2, 898.00, '2025-09-28 14:30:54', NULL, NULL, NULL, 'Paid'),
(15, 1, 698.00, '2025-09-29 05:13:56', NULL, NULL, NULL, 'Paid'),
(16, 1, 1645.00, '2025-09-29 06:52:55', NULL, NULL, NULL, 'Paid');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`) VALUES
(1, 13, 2, 2),
(2, 14, 2, 1),
(3, 14, 4, 1),
(4, 15, 3, 2),
(5, 16, 5, 4),
(6, 16, 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`) VALUES
(1, 'Floral Stud Earrings', 'Tiny pastel flower stud earrings, perfect for everyday wear.', 299.00, 'earrings1.jpg'),
(2, 'Bunny Pendant Necklace', 'Cute bunny charm necklace in silver tone.', 499.00, 'necklace1.jpg'),
(3, 'Moon & Star Ring', 'Adjustable silver ring with moon and star design.', 349.00, 'ring1.jpg'),
(4, 'Heart Charm Bracelet', 'Delicate bracelet with tiny heart charms.', 399.00, 'bracelet1.jpg'),
(5, 'Strawberry Dangle Earrings', 'Sweet strawberry-shaped dangle earrings.', 299.00, 'earrings2.jpg'),
(6, 'Butterfly Anklet', 'Pastel butterfly anklet for a playful look.', 449.00, 'anklet1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `signup`
--

CREATE TABLE `signup` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_pic` varchar(255) DEFAULT 'default.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`) VALUES
(1, 'ghanishta@gmail.com', '$2y$10$UU8xMj.KcZVjuSRGeF8/XOYUoZaNx0vHr9SRmFIoJZN222V3xwTpK'),
(2, 'shy@gmail.com', '$2y$10$6Bw6nHSksE6ZNjkcBTiFYOdDPMNZJ7faKVm.TfnqJXa4PyhnMfjYS'),
(3, 'meena@hotmail', '$2y$10$Gynp9WGzC9x66I8xyeiSUutMNjOVtrJnlEnvJqUNquvdPCQCgzY6e');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `signup`
--
ALTER TABLE `signup`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `signup`
--
ALTER TABLE `signup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
