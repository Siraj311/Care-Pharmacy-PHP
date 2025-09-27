-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 26, 2025 at 06:39 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pharmacy_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`images`)),
  `note` text DEFAULT NULL,
  `delivery_address` varchar(255) NOT NULL,
  `delivery_time` int(11) NOT NULL,
  `status` enum('pending','quoted','accepted','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `user_id`, `images`, `note`, `delivery_address`, `delivery_time`, `status`, `created_at`, `updated_at`) VALUES
(2, 2, '[\"uploads\\/prescriptions\\/68d5d244858bd_dummy.jpeg\",\"uploads\\/prescriptions\\/68d5d24485aae_sample-2.webp\",\"uploads\\/prescriptions\\/68d5d24485c49_sample-receipt.webp\"]', 'I really need these urgent !', 'No 40, Main Rd, Colombo.', 2, 'pending', '2025-09-25 23:37:40', '2025-09-25 23:37:40'),
(3, 2, '[\"uploads\\/prescriptions\\/68d5d33b6c232_sample-2.webp\",\"uploads\\/prescriptions\\/68d5d33b6c440_dummy.jpeg\",\"uploads\\/prescriptions\\/68d5d33b6c5ff_sample-receipt.webp\"]', 'Need These medicines.', 'No 5, Flower Rd, Gampaha', 24, 'pending', '2025-09-25 23:41:47', '2025-09-25 23:41:47'),
(4, 2, '[\"uploads\\/prescriptions\\/68d5d362ae9b4_sample-receipt.webp\",\"uploads\\/prescriptions\\/68d5d362aeb98_dummy.jpeg\",\"uploads\\/prescriptions\\/68d5d362aed43_sample-2.webp\"]', 'I need these.', 'No 10, Main Rd, Kandy', 48, 'pending', '2025-09-25 23:42:26', '2025-09-25 23:42:26'),
(5, 2, '[\"uploads\\/prescriptions\\/68d5d3a1c6342_sample-2.webp\",\"uploads\\/prescriptions\\/68d5d3a1c656c_sample-receipt.webp\",\"uploads\\/prescriptions\\/68d5d3a1c675c_sample-receipt.webp\",\"uploads\\/prescriptions\\/68d5d3a1c69ed_dummy.jpeg\",\"uploads\\/prescriptions\\/68d5d3a1c6be0_sample-2.webp\"]', 'I want these medicines with proper packing.', 'No 1, Hettiyawatta Mw, Wattala.', 4, 'pending', '2025-09-25 23:43:29', '2025-09-25 23:43:29');

-- --------------------------------------------------------

--
-- Table structure for table `quotations`
--

CREATE TABLE `quotations` (
  `id` int(11) NOT NULL,
  `prescription_id` int(11) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quotation_items`
--

CREATE TABLE `quotation_items` (
  `id` int(11) NOT NULL,
  `prescription_id` int(11) NOT NULL,
  `drug` varchar(255) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `quotation_items`
--

INSERT INTO `quotation_items` (`id`, `prescription_id`, `drug`, `unit_price`, `quantity`) VALUES
(1, 5, 'amolixine 500mg', 10.00, 5),
(2, 5, 'amolixine 500mg', 10.00, 5),
(3, 4, 'amolixine 500mg', 10.00, 2),
(4, 4, 'paracetamol 500mg', 20.00, 10),
(5, 4, 'paracetamol 500mg', 20.00, 10),
(6, 5, 'paracetamol 500mg', 12.00, 3),
(7, 5, 'paracetamol 500mg', 99.00, 65),
(8, 5, 'paracetamol 500mg', 88.00, 77),
(9, 5, 'paracetamol 500mg', 55.00, 55),
(10, 5, 'paracetamol 500mg', 55.00, 55),
(11, 4, 'amolixine 500mg', 12.00, 45),
(12, 4, 'amolixine 500mg', 12.00, 45),
(13, 4, 'amolixine 500mg', 12.00, 45),
(14, 4, 'amolixine 500mg', 12.00, 45),
(15, 4, 'amolixine 500mg', 12.00, 45),
(16, 4, 'amolixine 500mg', 12.00, 45),
(17, 3, 'paracetamol 500mg', 11.00, 11),
(18, 3, 'paracetamol 500mg', 1.00, 12),
(19, 3, 'amolixine 500mg', 2.00, 2),
(20, 3, 'paracetamol 500mg', 22.00, 22),
(21, 3, 'paracetamol 500mg', 4.00, 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `contact`, `address`, `email`, `password`, `is_admin`, `date`) VALUES
(2, 'siraj', '123', '81 / 2 / J / 1, Sangaraja Mw, Hunupitiya', 'siraj@gmail.com', '$2y$10$LEesWnde8j3/TW3k0DihW.2apx9k3LGDpt74jHYCWURpb/zXxeFjC', 0, '2025-09-25 23:55:39'),
(4, 'pharmacy', '123', 'No 10, Main Rd, Galle', 'pharmacy@gmail.com', '$2y$10$n/bySfoJKK4HyDb7i4y03e0L0PvniAUXoEA1hJ5i1PwQ.RnJf90G6', 1, '2025-09-26 05:38:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `quotations`
--
ALTER TABLE `quotations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_quotation_prescription` (`prescription_id`);

--
-- Indexes for table `quotation_items`
--
ALTER TABLE `quotation_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_prescription_item` (`prescription_id`);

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
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `quotations`
--
ALTER TABLE `quotations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quotation_items`
--
ALTER TABLE `quotation_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quotations`
--
ALTER TABLE `quotations`
  ADD CONSTRAINT `fk_quotation_prescription` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quotation_items`
--
ALTER TABLE `quotation_items`
  ADD CONSTRAINT `fk_prescription_item` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
