-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 22, 2026 at 02:59 PM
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
-- Database: `test`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `balance` decimal(10,2) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `city`, `salary`, `balance`, `password`) VALUES
(1, 'abdullah hamdi', 'abdallah@gmail.com', '01116598371', 'Fayoum', 35000.00, 500000.00, '12345678'),
(2, 'Tariq Salem', 'tariq@gmail.com', '01100000002', 'Cairo', 18000.00, 320000.00, '12345678'),
(3, 'Mona Adel', 'mona@gmail.com', '01200000003', 'Cairo', 30000.00, 750000.00, '12345678'),
(4, 'Sara Fouad', 'sara@gmail.com', '01000000004', 'Alexandria', 15000.00, 90000.00, '12345678'),
(5, 'Khaled Omar', 'khaled@gmail.com', '01100000005', 'Alexandria', 22000.00, 410000.00, '12345678'),
(6, 'Nour Ali', 'nour@gmail.com', '01200000006', 'Alexandria', 12000.00, 60000.00, '12345678'),
(7, 'Youssef Ibrahim', 'youssef@gmail.com', '01000000007', 'Giza', 35000.00, 820000.00, '12345678'),
(8, 'Hana Mostafa', 'hana@gmail.com', '01100000008', 'Giza', 17000.00, 150000.00, '12345678'),
(9, 'Omar Farouk', 'omar@gmail.com', '01200000009', 'Mansoura', 21000.00, 260000.00, '12345678'),
(10, 'Laila Samir', 'laila@gmail.com', '01000000010', 'Mansoura', 16000.00, 80000.00, '12345678'),
(11, 'Mostafa Kamel', 'mostafa@gmail.com', '01100000011', 'Tanta', 19000.00, 130000.00, '12345678'),
(12, 'Fatma Zahra', 'fatma@gmail.com', '01200000012', 'Tanta', 28000.00, 610000.00, '12345678');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `job_title` varchar(50) DEFAULT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `manager_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `name`, `job_title`, `salary`, `manager_id`) VALUES
(1, 'Magdi Saleh', 'General Manager', 40000.00, NULL),
(2, 'Hany Fawzi', 'Sales Manager', 28000.00, 1),
(3, 'Rania Ezz', 'HR Manager', 26000.00, 1),
(4, 'Ali Kamal', 'Sales Rep', 15000.00, 2),
(5, 'Dina Naser', 'Sales Rep', 14500.00, 2),
(6, 'Tarek Selim', 'Accountant', 18000.00, 1),
(7, 'Menna Adel', 'HR Assistant', 12000.00, 3),
(8, 'Hassan Shawki', 'Junior Sales', 10000.00, 4);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `order_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `order_date`) VALUES
(1, 2, '2026-01-05'),
(2, 2, '2026-01-12'),
(3, 2, '2026-01-20'),
(4, 2, '2026-02-01'),
(5, 2, '2026-02-10'),
(6, 2, '2026-02-18'),
(7, 2, '2026-03-02'),
(8, 2, '2026-03-15'),
(9, 2, '2026-03-25'),
(10, 1, '2026-01-07'),
(11, 1, '2026-01-25'),
(12, 1, '2026-02-14'),
(13, 1, '2026-03-01'),
(14, 1, '2026-03-20'),
(15, 3, '2026-01-15'),
(16, 3, '2026-02-20'),
(17, 3, '2026-03-10'),
(18, 4, '2026-01-30'),
(19, 4, '2026-03-05'),
(20, 5, '2026-02-08'),
(21, 5, '2026-03-18'),
(22, 7, '2026-02-12'),
(23, 7, '2026-03-22'),
(24, 6, '2026-02-25'),
(25, 12, '2026-03-08');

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
(1, 1, 1, 500),
(2, 1, 4, 300),
(3, 2, 5, 800),
(4, 2, 7, 200),
(5, 3, 1, 700),
(6, 4, 3, 150),
(7, 4, 10, 100),
(8, 5, 8, 400),
(9, 6, 1, 900),
(10, 6, 5, 600),
(11, 7, 6, 250),
(12, 8, 2, 350),
(13, 9, 4, 450),
(14, 10, 1, 600),
(15, 11, 9, 200),
(16, 11, 8, 300),
(17, 12, 5, 1000),
(18, 13, 10, 150),
(19, 14, 7, 300),
(20, 14, 3, 200),
(21, 15, 1, 800),
(22, 15, 4, 500),
(23, 16, 8, 350),
(24, 17, 6, 400),
(25, 18, 2, 250),
(26, 19, 5, 700),
(27, 19, 1, 400),
(28, 20, 9, 150),
(29, 21, 10, 200),
(30, 21, 3, 250),
(31, 22, 1, 1000),
(32, 23, 4, 600),
(33, 23, 5, 500),
(34, 24, 7, 150),
(35, 25, 8, 250),
(36, 25, 1, 300);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`) VALUES
(1, 'Milk', 12.50),
(2, 'Orange Juice', 8.00),
(3, 'Cheese', 45.00),
(4, 'Bread', 5.00),
(5, 'Water', 4.00),
(6, 'Chocolate', 20.00),
(7, 'Eggs', 30.00),
(8, 'Rice', 55.00),
(9, 'Chicken', 90.00),
(10, 'Coffee', 120.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `manager_id` (`manager_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`manager_id`) REFERENCES `employees` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
