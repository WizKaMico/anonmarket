-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 10, 2025 at 02:44 PM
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
-- Database: `anonmarket`
--

-- --------------------------------------------------------

--
-- Table structure for table `anonmarket_product`
--

CREATE TABLE `anonmarket_product` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(10) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `product_image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `anonmarket_users`
--

CREATE TABLE `anonmarket_users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `unhashed` varchar(255) NOT NULL,
  `sol_balance` decimal(18,9) DEFAULT 0.000000000,
  `sol_php` decimal(18,9) DEFAULT 0.000000000,
  `mnemonic_phrase` text DEFAULT NULL,
  `wallet_address` varchar(255) NOT NULL,
  `private_key_base58` text NOT NULL,
  `private_key_hex` text NOT NULL,
  `created_at` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `anonmarket_users`
--

INSERT INTO `anonmarket_users` (`user_id`, `username`, `password`, `unhashed`, `sol_balance`, `sol_php`, `mnemonic_phrase`, `wallet_address`, `private_key_base58`, `private_key_hex`, `created_at`) VALUES
(1, 'mico101213', '$2y$10$RaCT27YdJRtEMn2SLfO5vebIa87YEiQU/Xza7n12Ba4/DN0jKRsq.', '@Light101213', 0.000000000, 0.000000000, 'gaze flee unfair copper wave match heart flock supply buyer clump mix', '3bub2RstFcdCkrbG9ZsQyxwuKiFiDYLvJfDFiSVFe3Lt', '53ZC8AeSPWwVigbusv37dCkYfnd9KGsVTQKQL7Mfx8rKi1ucwmz8GysBBUUaoPzAS115Kq6TccwNEZk7Jof9CENc', 'ca457787118567230797739924312f2300a2c610bbc8cf0b2711be36aa50dd5b26a894cd24b7d4132154e6d1326f9e1ede80b36679bd203ab89154fc65371bb1', '2025-07-21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anonmarket_product`
--
ALTER TABLE `anonmarket_product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `anonmarket_users`
--
ALTER TABLE `anonmarket_users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anonmarket_product`
--
ALTER TABLE `anonmarket_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `anonmarket_users`
--
ALTER TABLE `anonmarket_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
