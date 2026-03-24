-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 24, 2026 at 05:16 PM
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
-- Database: `finance_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `type` enum('income','expense') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `description`, `amount`, `type`, `created_at`, `date`) VALUES
(1, 0, '', 0.00, '', '2026-03-21 17:54:02', '2026-03-22 00:22:01'),
(2, 0, 'food', 10000.00, 'income', '2026-03-21 17:58:27', '2026-03-22 00:22:01'),
(3, 0, 'sal', 54000.00, 'income', '2026-03-21 18:03:02', '2026-03-22 00:22:01'),
(4, 0, 'sal', 54000.00, 'income', '2026-03-21 18:14:29', '2026-03-22 00:22:01'),
(5, 1, 'sal', 20000.00, 'income', '2026-03-22 04:05:30', '2026-03-22 09:35:30'),
(6, 5, 'sal', 20000.00, 'income', '2026-03-22 04:21:05', '2026-03-22 09:51:05'),
(7, 5, 'cloths', 5000.00, 'expense', '2026-03-24 06:36:21', '2026-03-24 12:06:21'),
(8, 5, 'trip', 2000.00, 'expense', '2026-03-24 14:56:33', '2026-03-24 20:26:33'),
(9, 9, 'salary', 500000.00, 'income', '2026-03-24 15:57:04', '2026-03-24 21:27:04'),
(10, 9, 'transport', 1000.00, 'expense', '2026-03-24 15:59:16', '2026-03-24 21:29:16'),
(11, 9, 'grocessry', 15000.00, 'expense', '2026-03-24 16:04:06', '2026-03-24 21:34:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(5, NULL, 'dillkushw@gmail.com', '$2y$10$Z0fe/IELXql0apRLKZ4fxemkx6mqa63hg/8ZVL8wooeY5US4Uy74C', '2026-03-21 18:56:00'),
(9, 'Dewni', 'dilkush@gmail.com', '$2y$10$QdamiIXSTHhUncDzbxRxX.8PrBAjTtmSO4RL1D9OmwVbVhw3sq.SG', '2026-03-24 15:41:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
