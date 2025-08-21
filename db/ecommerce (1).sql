-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `shop_admin_user`
--

CREATE TABLE `shop_admin_user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shop_admin_user`
--

INSERT INTO `shop_admin_user` (`id`, `username`, `password`, `created_at`) VALUES
(2, 'admin', '$2y$10$D6Q5cvh.AlmgK09EbbQIA.6ZXuRUyUvb0/2yDo7/eL/0Du6iXSrTm', '2025-07-20 07:05:24');

-- --------------------------------------------------------

--
-- Table structure for table `shop_categories`
--

CREATE TABLE `shop_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shop_categories`
--

INSERT INTO `shop_categories` (`id`, `name`) VALUES
(1, 'Building Materials'),
(2, 'Food Products'),
(3, 'Machines'),
(4, 'Furniture and Beddings'),
(5, 'Electronics'),
(6, 'School Items'),
(7, 'Farm Materials'),
(8, 'Cutlery');

-- --------------------------------------------------------

--
-- Table structure for table `shop_orders`
--

CREATE TABLE `shop_orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `mpesa_number` varchar(20) DEFAULT NULL,
  `transaction_code` varchar(100) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'Pending',
  `tracking_number` varchar(100) DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shop_orders`
--

INSERT INTO `shop_orders` (`id`, `customer_name`, `customer_email`, `city`, `mpesa_number`, `transaction_code`, `total`, `created_at`, `status`, `tracking_number`, `updated_at`) VALUES
(1, 'Selvarani Rajendran', 'selvarani@gmail.com', 'Dublin', '0745855222', 'TXCSASDS', 66950.00, '2025-07-20 09:07:11', 'Processing', NULL, '2025-07-20 10:21:53');

-- --------------------------------------------------------

--
-- Table structure for table `shop_order_items`
--

CREATE TABLE `shop_order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shop_order_items`
--

INSERT INTO `shop_order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 3, 1, 24500.00),
(2, 1, 1, 1, 4950.00),
(3, 1, 2, 1, 37500.00);

-- --------------------------------------------------------

--
-- Table structure for table `shop_products`
--

CREATE TABLE `shop_products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` varchar(551) DEFAULT NULL,
  `category` varchar(551) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shop_products`
--

INSERT INTO `shop_products` (`id`, `name`, `price`, `image`, `description`, `category`, `created_at`) VALUES
(1, '3 in 1 Blender signature', 4950.00, '3-1-blender-signature_1692276811.jpg', '3 in 1 Blender signature\n', '2', '2025-06-19 20:47:45'),
(2, 'spark 10 pro 256gb/8gb', 37500.00, 'spark-10-pro-256gb-8gb_1686846562.jpg', 'spark 10 pro 256gb/8gb\n', '5', '2025-06-19 20:47:45'),
(3, 'OPPO A17 64GB/3RAM', 24500.00, 'oppo-a17-64gb-3ram_1686849900.jpg', 'OPPO A17 64GB/3RAM\n', '5', '2025-06-19 20:47:45'),
(4, 'OPPO A77 128GB/4RAM', 30000.00, 'oppo-a77-128gb-4ram_1686849844.jpg', 'OPPO A77 128GB/4RAM\n', '5', '2025-06-19 20:47:45'),
(5, 'OPPO A77S 128GB/8RAM', 33600.00, 'oppo-a77s-128gb-8ram_1686849820.jpg', 'OPPO A77S 128GB/8RAM\n', '5', '2025-06-19 20:47:45'),
(6, 'stand fan', 4500.00, 'stand-fan_1686850165.jpg', 'stand fan&nbsp;\n', '5', '2025-06-19 20:47:45'),
(7, 'four stand net', 1900.00, 'four-stand-net_1686847627.jpg', 'four stand net&nbsp;\n', '4', '2025-06-19 20:47:45'),
(8, 'round net', 1050.00, 'round-net_1686850067.jpg', 'round net\n', '4', '2025-06-19 20:47:45'),
(9, 'WHEAT FLOUR 24 kgs', 2150.00, 'wheat-flour-24-kgs_1707333303.jpg', 'WHEAT FLOUR\n', '2', '2025-06-19 20:47:45'),
(10, 'COOKING OIL 10L', 2550.00, 'cooking-oil-10l_1686847367.jpg', 'COOKING OIL 10L\n', '2', '2025-06-19 20:47:45'),
(11, 'MAIZE FLOUR', 1950.00, 'maize-flour_1707333452.jpg', 'MAIZE FLOUR\n', '2', '2025-06-19 20:47:45'),
(12, 'BEDSHEET 5*6', 1250.00, 'bedsheet-5-6_1686846968.jpg', 'BEDSHEET 5*6&nbsp;\n', '4', '2025-06-19 20:47:45'),
(13, 'BEDSHEET 6*6', 2500.00, 'bedsheet-6-6_1686846925.jpg', 'BEDSHEET 6*6&nbsp;\n', '4', '2025-06-19 20:47:45'),
(14, 'ACME CHAIR', 850.00, 'acme-chair_1686847160.jpg', 'ACME CHAIR\n', '4', '2025-06-19 20:47:45'),
(15, 'KIDS CHAIR', 350.00, NULL, 'KIDS CHAIR\n', '4', '2025-06-19 20:47:45'),
(16, 'Bed double decker 5*6/4.5*6', 26500.00, 'bed-double-decker-5-6-4-5-6.jpg', 'Bed double decker 5*6/4.5*6\n', '4', '2025-06-19 20:47:45'),
(17, 'Bed double decker 4.5*6/4*6', 22500.00, 'bed-double-decker-4-5-6-4-6.jpg', 'Bed double decker 4.5*6/4*6\n', '4', '2025-06-19 20:47:45'),
(18, 'Bed double decker 4*6', 17000.00, 'bed-double-decker-4-6.jpg', 'Bed double decker 4*6\n', '4', '2025-06-19 20:47:45'),
(19, 'Bed double decker 3*6', 16000.00, 'bed-double-decker-3-6.jpg', 'Bed double decker 3*6\n', '4', '2025-06-19 20:47:45'),
(20, 'Bed double decker 3.5*6', 15500.00, 'bed-double-decker-3-5-6.jpg', 'Bed double decker 3.5*6\n', '4', '2025-06-19 20:47:45'),
(21, 'nyumba max box profile 3m', 2200.00, 'nyumba-max-box-profile-3m.jpeg', 'nyumba max box profile 3m\n', '1', '2025-06-19 20:47:45'),
(22, 'nyumba max box profile 2.5m', 1800.00, 'nyumba-max-box-profile-2-5m.jpeg', 'nyumba max box profile 2.5m\n', '1', '2025-06-19 20:47:45'),
(23, 'Water pipes 2\"', 5200.00, 'water-pipes-2.jpg', 'Water pipes 2&quot;&nbsp;\n', '3', '2025-06-19 20:47:45'),
(24, 'Water pipes 3\"', 6500.00, 'water-pipes-3.jpg', 'Water pipes 3&quot;&nbsp;\n', '3', '2025-06-19 20:47:45'),
(25, 'Water pipe plastic 3\"', 25500.00, 'water-pipe-plastic-3.jpg', 'Water pipe plastic 3&quot;&nbsp;\n', '3', '2025-06-19 20:47:45'),
(26, 'Water pipe plastic 2\"', 14000.00, 'water-pipe-plastic-2.jpg', 'Water pipe plastic 2&quot;&nbsp;\n', '3', '2025-06-19 20:47:45'),
(27, 'bed BLUEGAM 6*6', 24500.00, 'bed-mahogany-6-6.jpg', 'bed BLUEGAM 6*6\n', '4', '2025-06-19 20:47:45'),
(28, 'bed mahogany 5*6', 19500.00, 'bed-mahogany-5-6.jpg', 'bed mahogany 5*6\n', '5', '2025-06-19 20:47:45'),
(29, 'bed mahogany 4.5*6', 17500.00, 'bed-mahogany-4-5-6.jpg', 'bed mahogany 4.5*6\n', '4', '2025-06-19 20:47:45'),
(30, 'Tile 30 *30', 1200.00, 'tile-30-30_1692626830.webp', 'Tile 30 *30\n', '1', '2025-06-19 20:47:45'),
(31, 'Tile 40 *40', 1500.00, 'tile-40-40_1692626788.webp', 'Tile 40 *40&nbsp;\n', '1', '2025-06-19 20:47:45'),
(32, 'Black Plates', 3950.00, NULL, 'Black Plates&nbsp;\n', '1', '2025-06-19 20:47:45'),
(33, 'Cement Rhino/Mombasa cement', 1000.00, NULL, 'Cement Rhino\n', '1', '2025-06-19 20:47:45'),
(34, 'black pipes 2\"', 4950.00, NULL, 'black pipes 2&quot;\n', '1', '2025-06-19 20:47:45'),
(35, 'Square Tube 0.75\"', 800.00, 'square-tube-3-4_1692367651.jpg', 'Square Tube 0.75&quot;\n', '1', '2025-06-19 20:47:45'),
(36, 'Timber 4*2', 50.00, NULL, 'Timber 4*2\n', '1', '2025-06-19 20:47:45'),
(37, 'Timber 2*2', 30.00, NULL, 'Timber 2*2\n', '1', '2025-06-19 20:47:45'),
(38, 'Timber 3*2', 40.00, NULL, 'Timber 3*2\n', '1', '2025-06-19 20:47:45'),
(39, 'Phantom Xpro 256GB 12Ram', 79500.00, NULL, 'Phantom Xpro 256GB 12Ram\n', '5', '2025-06-19 20:47:45'),
(40, 'Bucket 60 L', 750.00, NULL, 'Bucket 60 L\n', '4', '2025-06-19 20:47:45'),
(41, 'Big basin', 500.00, 'big-basin_1721280242.jpg', 'Big basin&nbsp;\n', '4', '2025-06-19 20:47:45'),
(42, 'LESO', 850.00, NULL, 'LESO\n', '4', '2025-06-19 20:47:45'),
(43, 'UMBRELLA', 600.00, NULL, 'UMBRELLA\n', '4', '2025-06-19 20:47:45'),
(44, 'HEATER 1.7l REDBERRY', 1750.00, NULL, 'HEATER 1.7l REDBERRY\n', '2', '2025-06-19 20:47:45'),
(45, 'THERMOS 1.8L', 1000.00, NULL, 'THERMOS 1.8L\n', '2', '2025-06-19 20:47:45'),
(46, 'THERMOS 3.2L', 1450.00, NULL, 'THERMOS 3.2L\n', '2', '2025-06-19 20:47:45'),
(47, 'Two stand NET 4by6,5by6,6by6', 5500.00, 'two-stand-net-4by6-5by6-6by6_1698926691.jpg', 'Two stand NET 4by6,5by6,6by6\n', '4', '2025-06-19 20:47:45'),
(48, 'Extension', 500.00, NULL, 'Extension\n', '5', '2025-06-19 20:47:45'),
(49, 'Curtains with sheer', 3500.00, NULL, 'Curtains with sheer\n', '4', '2025-06-19 20:47:45'),
(50, 'Curtains without sheer', 2000.00, NULL, 'Curtains without sheer\n', '4', '2025-06-19 20:47:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `shop_admin_user`
--
ALTER TABLE `shop_admin_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `shop_categories`
--
ALTER TABLE `shop_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shop_orders`
--
ALTER TABLE `shop_orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shop_order_items`
--
ALTER TABLE `shop_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `shop_products`
--
ALTER TABLE `shop_products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `shop_admin_user`
--
ALTER TABLE `shop_admin_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `shop_categories`
--
ALTER TABLE `shop_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `shop_orders`
--
ALTER TABLE `shop_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `shop_order_items`
--
ALTER TABLE `shop_order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `shop_products`
--
ALTER TABLE `shop_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `shop_order_items`
--
ALTER TABLE `shop_order_items`
  ADD CONSTRAINT `shop_order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `shop_orders` (`id`),
  ADD CONSTRAINT `shop_order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `shop_products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
