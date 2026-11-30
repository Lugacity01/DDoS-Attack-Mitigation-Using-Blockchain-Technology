-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 28, 2022 at 02:03 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `softchain`
--

-- --------------------------------------------------------

--
-- Table structure for table `coins`
--

CREATE TABLE `coins` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `symb` varchar(255) NOT NULL,
  `price` varchar(255) NOT NULL,
  `datee` varchar(255) NOT NULL,
  `ptg` varchar(255) NOT NULL,
  `ratee` varchar(255) NOT NULL,
  `qty` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coins`
--

INSERT INTO `coins` (`id`, `title`, `symb`, `price`, `datee`, `ptg`, `ratee`, `qty`) VALUES
(1, 'Bitcoin', 'BTC', '15000', '2022-11-28 01:43:25', '5', '+', 1);

-- --------------------------------------------------------

--
-- Table structure for table `funds`
--

CREATE TABLE `funds` (
  `id` int(11) NOT NULL,
  `walletid` varchar(255) NOT NULL,
  `bank` varchar(255) NOT NULL,
  `amt` varchar(255) NOT NULL,
  `datee` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `funds`
--

INSERT INTO `funds` (`id`, `walletid`, `bank`, `amt`, `datee`) VALUES
(1, 'aab36137fe32ac4d1dff16d3b6087a6ba1cc455931d61f1ebae9ea4ea9db', 'GTB', '1000', '2022-11-28 01:24:45');

-- --------------------------------------------------------

--
-- Table structure for table `phases`
--

CREATE TABLE `phases` (
  `id` int(11) NOT NULL,
  `phase` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phases`
--

INSERT INTO `phases` (`id`, `phase`) VALUES
(1, 'buy'),
(2, 'cat'),
(3, 'dog'),
(4, 'pet'),
(5, 'owl'),
(6, 'hole'),
(7, 'come'),
(8, 'shield'),
(9, 'at'),
(10, 'clear'),
(11, 'dig'),
(12, 'bus'),
(13, 'box'),
(14, 'allow'),
(15, 'fan'),
(16, 'bush');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `coin_id` varchar(255) NOT NULL,
  `walletid` varchar(255) NOT NULL,
  `amt` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `datee` varchar(255) NOT NULL,
  `stat` varchar(255) NOT NULL,
  `wallet_id` varchar(255) NOT NULL DEFAULT 'Softcrypto'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `coin_id`, `walletid`, `amt`, `qty`, `datee`, `stat`, `wallet_id`) VALUES
(1, 'BTC', 'aab36137fe32ac4d1dff16d3b6087a6ba1cc455931d61f1ebae9ea4ea9db', '500', '0.03333', '2022-11-28 01:33:39', 'buy', 'Softcrypto'),
(2, 'BTC', 'aab36137fe32ac4d1dff16d3b6087a6ba1cc455931d61f1ebae9ea4ea9db', '150', '0.01', '2022-11-28 01:34:50', 'sell', 'Softcrypto');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `ID` int(11) NOT NULL,
  `walletid` text NOT NULL,
  `fnam` text NOT NULL,
  `onam` text NOT NULL,
  `snam` text NOT NULL,
  `gender` text NOT NULL,
  `country` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `stat` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`ID`, `walletid`, `fnam`, `onam`, `snam`, `gender`, `country`, `email`, `password`, `stat`) VALUES
(1, 'aab36137fe32ac4d1dff16d3b6087a6ba1cc455931d61f1ebae9ea4ea9db', 'Taye', 'James', 'Adeboye', 'Male', 'Nigeria', 'hardeybohyeh@gmail.com', 'user', 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_phase`
--

CREATE TABLE `user_phase` (
  `id` int(11) NOT NULL,
  `walletid` varchar(255) NOT NULL,
  `phase` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_phase`
--

INSERT INTO `user_phase` (`id`, `walletid`, `phase`) VALUES
(1, 'aab36137fe32ac4d1dff16d3b6087a6ba1cc455931d61f1ebae9ea4ea9db', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `coins`
--
ALTER TABLE `coins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `funds`
--
ALTER TABLE `funds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `phases`
--
ALTER TABLE `phases`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `user_phase`
--
ALTER TABLE `user_phase`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `coins`
--
ALTER TABLE `coins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `funds`
--
ALTER TABLE `funds`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `phases`
--
ALTER TABLE `phases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_phase`
--
ALTER TABLE `user_phase`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
