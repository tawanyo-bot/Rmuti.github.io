-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 11, 2025 at 06:11 PM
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
-- Database: `borrow_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `borrow_forms`
--

CREATE TABLE `borrow_forms` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `parentName` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `studentName` varchar(100) DEFAULT NULL,
  `idcard` varchar(20) DEFAULT NULL,
  `classYear` varchar(20) DEFAULT NULL,
  `major` varchar(50) DEFAULT NULL,
  `eduYear` varchar(10) DEFAULT NULL,
  `parentId` varchar(20) DEFAULT NULL,
  `relation` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `classGroup` varchar(50) DEFAULT NULL,
  `uniformFee` decimal(10,2) DEFAULT NULL,
  `supplyFee` decimal(10,2) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `bankAccount` varchar(50) DEFAULT NULL,
  `bankName` varchar(100) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `consent` tinyint(1) DEFAULT NULL,
  `idcard_file` varchar(255) DEFAULT NULL,
  `house_file` varchar(255) DEFAULT NULL,
  `transfer_slip` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrow_forms`
--

INSERT INTO `borrow_forms` (`id`, `user_id`, `parentName`, `phone`, `address`, `studentName`, `idcard`, `classYear`, `major`, `eduYear`, `parentId`, `relation`, `dob`, `age`, `classGroup`, `uniformFee`, `supplyFee`, `email`, `bankAccount`, `bankName`, `note`, `consent`, `idcard_file`, `house_file`, `transfer_slip`, `created_at`) VALUES
(21, 5, 'ตะวัน ยศศักดิ์', '0926252251', 'ASD', 'ตะวัน ยศศักดิ์', '1100401268109', 'ปวส.2', 'คอมพิวเตอร์ธุรกิจ', '2568', '12345678912345', 'มารดา', '2025-11-05', 20, 'tc2r1', 950.00, 260.00, 'tawanyossak@gmail.com', '123-456-789-11', 'กรุงไทย', 'ASD', 1, 'uploads/idcard_file_69135b16066a1.jpg', 'uploads/house_file_69135b1606afd.jpg', 'uploads/transfer_slip_69135b1606e06.jpg', '2025-11-11 15:49:42'),
(22, 5, 'ตะวัน ยศศักดิ์', '0926252251', 'ASD', 'ตะวัน ยศศักดิ์', '1100401268109', 'ปวส.2', 'คอมพิวเตอร์ธุรกิจ', '2568', '12345678912345', 'มารดา', '2025-11-05', 20, 'tc2r1', 950.00, 260.00, 'tawanyossak@gmail.com', '123-456-789-11', 'กรุงไทย', 'ASD', 1, 'uploads/idcard_file_69135d1a484b1.jpg', 'uploads/house_file_69135d1a48b79.jpg', 'uploads/transfer_slip_69135d1a48f31.jpg', '2025-11-11 15:58:18'),
(24, 5, 'มังกร', '0812345678', 'เ้่', 'ตะวัน ยศศักดิ์', '1100401268109', 'ปวช.3', 'ไฟฟ้า', '2568', '110041268109', 'มารดา', '2025-11-04', 80, 'tc2r1', 950.00, 260.00, '', '', '', '', 1, 'uploads/idcard_file_6913657993609.jpg', 'uploads/house_file_6913657993f0d.jpg', '', '2025-11-11 16:34:01'),
(25, 5, 'มังกร', '0926252251', 'ีส', 'ตะวัน ยศศักดิ์', '12345678912345', 'ปวช.3', 'ไฟฟ้า', '2568', '11041268109', 'ผู้ปกครอง', '2025-11-14', 50, 'tc2r1', 950.00, 260.00, 'tawanyossak@gmail.com', '123-456-789-11', 'กรุงไทย', 'สใีร', 1, 'uploads/idcard_file_69136ae8e9340.png', 'uploads/house_file_69136ae8e9c04.png', '', '2025-11-11 16:57:12'),
(26, 7, 'มังกร', '0957834088', 'asd', 'ตะวัน ยศศักดิ์', '1100401268109', 'ปวช.2', 'ไฟฟ้า', '2568', '11041268109', 'บิดา', '2025-11-06', 20, 'tc2r1', 950.00, 260.00, 'tawanyossak@gmail.com', '123-456-789-11', 'กรุงไทย', 'dfg', 1, 'uploads/idcard_file_69136c11c11cf.jpg', 'uploads/house_file_69136c11c13e5.jpg', '', '2025-11-11 17:02:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `borrow_forms`
--
ALTER TABLE `borrow_forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `borrow_forms`
--
ALTER TABLE `borrow_forms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `borrow_forms`
--
ALTER TABLE `borrow_forms`
  ADD CONSTRAINT `borrow_forms_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
