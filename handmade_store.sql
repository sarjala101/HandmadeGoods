-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2025 at 02:38 PM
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
-- Database: `handmade_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `app_users`
--

CREATE TABLE `app_users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `app_users`
--

INSERT INTO `app_users` (`id`, `username`, `email`, `password`, `created_at`, `role`) VALUES
(1, 'adminuser', 'adminuser@example.com', '$2y$10$JmrNCZUQG08OqwpPuInt8.3jXivRe86JLKNOAnmtkf5dpWNnjb0zO', '2025-08-07 09:18:49', 'admin'),
(2, 'testuser', 'testuser@example.com', '$2y$10$JmrNCZUQG08OqwpPuInt8.3jXivRe86JLKNOAnmtkf5dpWNnjb0zO', '2025-08-07 09:18:49', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `added_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `user_email`, `product_id`, `product_name`, `product_image`, `price`, `quantity`, `added_on`) VALUES
(8, 'testuser@example.com', 60, 'Plant Holder', '../wooden/plant.jpg', 120.00, 1, '2025-12-19 12:38:35'),
(9, 'testuser@example.com', 55, 'Spoon Set', '../wooden/spoon.jpg', 40.00, 1, '2025-12-19 12:42:13'),
(10, 'testuser@example.com', 56, 'Wood Vase', '../wooden/vase.jpg', 65.00, 1, '2025-12-19 13:27:27');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_email`, `total`, `created_at`) VALUES
(1, 'testuser@example.com', 720.00, '2025-12-16 18:26:16'),
(2, 'testuser@example.com', 565.00, '2025-12-19 18:20:33');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 4, 2, 50.00),
(2, 1, 5, 2, 150.00),
(3, 1, 2, 4, 80.00),
(4, 2, 1, 2, 60.00),
(5, 2, 11, 1, 45.00),
(6, 2, 47, 1, 80.00),
(7, 2, 3, 1, 70.00),
(8, 2, 23, 1, 120.00),
(9, 2, 7, 1, 30.00),
(10, 2, 46, 1, 100.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `category`, `image`) VALUES
(1, 'Pure Hemp Bag', 60.00, 'fabrics', '../img/fabrics/pure_hemp_bag.jpg'),
(2, 'Wall Clock', 80.00, 'wooden', '../img/wooden4.webp'),
(3, 'Pottery Mug', 70.00, 'ceramics', '../img/mug.webp'),
(4, 'Artisan Cup', 50.00, 'ceramics', '../img/artisancup.jpeg'),
(5, 'Kantha Bedsheet', 150.00, 'fabrics', '../img/fabrics/kantha.jpg'),
(6, 'Custom Cushion Cover', 50.00, 'fabrics', '../img/fabrics/embo.jpg'),
(7, 'Candle Holder', 30.00, 'wooden', '../img/wooden/shelf.webp'),
(8, 'Wooden Vase', 55.00, 'wooden', '../img/wooden/v2.jpg'),
(9, 'Ceramic Platter', 130.00, 'ceramics', '../img/ceramics/platter.webp'),
(10, 'Custom Ceramic Mug', 75.00, 'ceramics', '../img/ceramics/cusm.webp'),
(11, 'Chopping Board', 45.00, 'wooden', '../img/wooden/chopping.jpeg'),
(12, 'Embroidered Cushion', 55.00, 'fabrics', '../img/fabrics/cush.webp'),
(13, 'Ceramic Pottery Vase', 120.00, 'ceramics', '../img/ceramics/cvase.webp'),
(14, '3 Tiny Ceramic Vases', 180.00, 'ceramics', '../img/ceramics/3v.webp'),
(15, 'Pottery Bowl', 70.00, 'ceramics', '../img/ceramics/bowl.avif'),
(16, 'Shallow Ceramic Planter', 50.00, 'ceramics', '../img/ceramics/planter.jpg'),
(17, 'Custom Ceramic Mugs', 45.00, 'ceramics', '../img/ceramics/cus.webp'),
(18, 'Custom Mugs', 55.00, 'ceramics', '../img/ceramics/cusm.webp'),
(19, 'Ceramic Vase', 80.00, 'ceramics', '../img/ceramics/v3.avif'),
(20, 'Serving Platter', 150.00, 'ceramics', '../img/ceramics/platter.webp'),
(21, 'Turquoise Plate', 130.00, 'ceramics', '../img/ceramics/p.avif'),
(22, 'Dinner Ware', 120.00, 'ceramics', '../img/ceramics/dinner.webp'),
(23, 'Floral Plates', 120.00, 'ceramics', '../img/ceramics/floral.jpg'),
(37, 'Hobo Bag', 110.00, 'fabrics', '../img/fabrics/hoho.webp'),
(38, 'Sling Crossbody Bag', 180.00, 'fabrics', '../img/fabrics/il_fullxfull.810838653_9r8k.avif'),
(39, 'Floral Crossbody Bag', 170.00, 'fabrics', '../img/fabrics/floral.jpg'),
(40, 'Pashmina Shawl', 50.00, 'fabrics', '../img/fabrics/pas.webp'),
(41, 'Kantha Bed Cover', 150.00, 'fabrics', '../img/fabrics/kantha.jpg'),
(42, 'Kantha Quilt', 200.00, 'fabrics', '../img/fabrics/k2.jpg'),
(43, 'Vintage Boho Cushion Cover', 130.00, 'fabrics', '../img/fabrics/cush.webp'),
(44, 'Fabric Key Wallet', 60.00, 'fabrics', '../img/fabrics/key.jpg'),
(45, 'Tote Bag', 50.00, 'fabrics', '../img/fabrics/tote.jpg'),
(46, 'Quilted Bag', 100.00, 'fabrics', '../img/fabrics/quilted.webp'),
(47, 'Handmade Shoulder Bag', 80.00, 'fabrics', '../img/fabrics/shoul.avif'),
(49, 'Fruit Bowl', 60.00, 'wooden', 'wooden/w1.jpg'),
(50, 'Personalized Chopping Board', 55.00, 'wooden', 'wooden/chopping.jpeg'),
(51, 'Mapel Trays', 70.00, 'wooden', 'wooden/mapel.jpg'),
(52, 'Wooden Clock', 99.00, 'wooden', 'wooden/clock.webp'),
(53, 'Pallet Clock', 110.00, 'wooden', 'wooden/cloc2.jpg'),
(54, 'Wall Shelf', 55.00, 'wooden', 'wooden/shelf.webp'),
(55, 'Spoon Set', 40.00, 'wooden', 'wooden/spoon.jpg'),
(56, 'Wood Vase', 65.00, 'wooden', 'wooden/vase.jpg'),
(57, 'Timber Edge Floating Shelves', 50.00, 'wooden', 'wooden/sh.webp'),
(58, 'Wood Vase (Classic)', 60.00, 'wooden', 'wooden/v2.jpg'),
(59, 'Hexagon Shelves', 50.00, 'wooden', 'wooden/hexa.webp'),
(60, 'Plant Holder', 120.00, 'wooden', 'wooden/plant.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `app_users`
--
ALTER TABLE `app_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`);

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
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_product` (`name`,`category`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `app_users`
--
ALTER TABLE `app_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
