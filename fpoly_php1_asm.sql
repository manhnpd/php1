-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 06, 2024 at 01:05 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fpoly_php1_xth`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `catid` int(11) NOT NULL,
  `catname` varchar(300) NOT NULL,
  `img` varchar(255) NOT NULL,
  `priority` int(11) NOT NULL DEFAULT 0,
  `created` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`catid`, `catname`, `img`, `created`, `priority`) VALUES
(1, 'Hand Bags', 'grid1.jpg', '2024-05-24 18:32:00', 2),
(2, 'Shoes', 'grid2.jpg', '2024-05-24 18:32:00', 4),
(3, 'Watches', 'grid3.jpg', '2024-05-24 18:32:53', 6),
(4, 'Suits', 'grid4.jpg', '2024-05-24 18:32:53', 8),
(5, 'Accessories', 'grid5.jpg', '2024-05-24 18:33:51', 45),
(6, 'Fragrances', 'grid6.jpg', '2024-05-24 18:33:51', 30);

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `custid` int(11) NOT NULL,
  `custname` char(50) NOT NULL,
  `password` varchar(300) NOT NULL,
  `firstname` char(50) NOT NULL,
  `lastname` char(50) NOT NULL,
  `sex` tinyint(1) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `email` char(50) NOT NULL,
  `address` varchar(300) DEFAULT NULL,
  `phone` char(20) DEFAULT NULL,
  `img` char(50) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `roles` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`custid`, `custname`, `password`, `firstname`, `lastname`, `sex`, `birthday`, `email`, `address`, `phone`, `img`, `feedback`, `roles`, `status`, `created`) VALUES
(1, 'khoacd3', '', 'Cao Đăng', 'Khoa', 1, '1990-01-18', 'khoacd3@fpt.edu.vn', NULL, '0916708870', NULL, NULL, 1, 1, '2024-05-30 17:26:56');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `proid` int(11) NOT NULL,
  `proname` varchar(300) NOT NULL,
  `img` varchar(255) NOT NULL,
  `price` decimal(11,1) NOT NULL DEFAULT 0.0,
  `pricedown` decimal(11,1) NOT NULL DEFAULT 0.0,
  `catid` int(11) NOT NULL,
  `hot` tinyint(1) NOT NULL DEFAULT 0,
  `hit` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created` datetime DEFAULT NULL,
  `priority` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`proid`, `proname`, `img`, `price`, `pricedown`, `catid`, `created`, `priority`) VALUES
(1, 'Women Maroon Top', 'shop-1.jpg', 975.0, 880.9, 2, '2024-05-24 18:56:36', 3),
(2, 'Men\'s Pink Shirt', 'shop-2.jpg', 775.0, 599.0, 4, '2024-05-24 19:28:26', 6),
(3, 'Dark Blue Top', 'shop-3.jpg', 875.0, 789.8, 2, '2024-05-24 19:28:26', 7),
(4, 'Women Tunic', 'shop-4.jpg', 475.0, 399.9, 1, '2024-05-24 19:33:54', 12),
(5, 'Yellow T-Shirt', 'shop-5.jpg', 575.0, 398.9, 4, '2024-05-24 19:33:54', 11),
(6, 'Straight Kurta', 'shop-6.jpg', 825.0, 669.8, 5, '2024-05-24 19:35:34', 15),
(7, 'White T-Shirt', 'shop-7.jpg', 675.0, 599.9, 4, '2024-05-24 19:35:34', 22),
(8, 'Blue Sweater', 'shop-8.jpg', 483.0, 339.5, 6, '2024-05-24 19:36:42', 5);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `userid` int(11) NOT NULL,
  `username` char(50) NOT NULL,
  `password` varchar(300) NOT NULL,
  `firstname` char(50) NOT NULL,
  `lastname` char(50) NOT NULL,
  `email` char(50) NOT NULL,
  `img` char(50) DEFAULT NULL,
  `roles` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`userid`, `username`, `password`, `firstname`, `lastname`, `email`, `img`, `roles`, `status`, `created`) VALUES
(1, 'khoacd3', '123456', 'Khoa', 'Cao', 'khoacd3@fpt.edu.vn', NULL, 10, 1, '2024-06-01 21:54:10'),
(2, 'gigicao', '123456', 'Gigi', 'Cao', 'gigicao@123.vn', '', 5, 1, '2024-06-02 12:07:07'),
(3, 'tragiang', '1234', 'Giang', 'Tra', 'giang@123.com', '', 1, 0, '2024-06-05 13:23:20'),
(4, 'thanhan', '1234', 'an', 'thanh', 'an@123.bn', '', 0, 0, '2024-06-06 18:10:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`catid`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`custid`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`proid`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `catid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `custid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `proid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `userid` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
