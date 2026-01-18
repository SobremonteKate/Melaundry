-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 13, 2025 at 11:24 AM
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
-- Database: `melaundrydb`
--

-- --------------------------------------------------------

--
-- Table structure for table `admintbl`
--

CREATE TABLE `admintbl` (
  `userID` int(11) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `usertype` enum('admin','employee') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admintbl`
--

INSERT INTO `admintbl` (`userID`, `email`, `username`, `password_hash`, `usertype`) VALUES
(1, 'probablewoman@gmail.com', 'admin', '$2y$10$EksEO/ICfE/MQZYByD4vk.3W2I833nf5kKWS8sgx6HO1fsHrIuFk.', 'admin'),
(2, 'kvsobremonte@kld.edu.ph', 'emp1', '$2y$10$4Pr8faBQnWui5nPm8xhkZu36NkjpdQtT..DdsOtTdjy0pQmHaR/4K', 'employee');

-- --------------------------------------------------------

--
-- Table structure for table `customertbl`
--

CREATE TABLE `customertbl` (
  `customerID` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customertbl`
--

INSERT INTO `customertbl` (`customerID`, `fullname`, `contact`, `address`) VALUES
(1, 'Kim Wonpil', '09340923493', 'Salitran'),
(2, 'Park Sungjin', '34234324354', 'Salitran'),
(40, 'Etak Sobremonte', '09691400733', 'Salitran'),
(51, 'Princess Macaraob', '09347623478', 'Area C'),
(52, 'Kim Jennie', '09121344343', 'Area C'),
(55, 'Nicki Minaj', '09523492384', 'Salitran II'),
(58, 'Maria Makiling', '09457834192', 'Langkaan II');

-- --------------------------------------------------------

--
-- Table structure for table `dailytotaltbl`
--

CREATE TABLE `dailytotaltbl` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `dailySales` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dailytotaltbl`
--

INSERT INTO `dailytotaltbl` (`id`, `date`, `dailySales`) VALUES
(1, '2002-09-27', 900),
(2, '2005-10-25', 600),
(3, '2025-05-04', 150),
(4, '2025-05-06', 1840),
(5, '2002-09-27', 900),
(6, '2005-10-25', 600);

-- --------------------------------------------------------

--
-- Table structure for table `statustbl`
--

CREATE TABLE `statustbl` (
  `statusID` int(11) NOT NULL,
  `transactionID` int(11) NOT NULL,
  `laundryStat` enum('Pending','Completed') DEFAULT 'Pending',
  `paymentStat` enum('Pending Payment','Paid','Failed') DEFAULT 'Pending Payment'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `statustbl`
--

INSERT INTO `statustbl` (`statusID`, `transactionID`, `laundryStat`, `paymentStat`) VALUES
(1, 1, 'Pending', 'Pending Payment'),
(2, 2, 'Completed', 'Pending Payment'),
(17, 17, 'Completed', 'Paid'),
(26, 26, 'Pending', 'Paid'),
(27, 27, 'Completed', 'Paid'),
(28, 28, 'Completed', 'Paid'),
(31, 31, 'Completed', 'Pending Payment');

-- --------------------------------------------------------

--
-- Table structure for table `transactiontbl`
--

CREATE TABLE `transactiontbl` (
  `transactionID` int(11) NOT NULL,
  `customerID` int(11) NOT NULL,
  `transactionDate` date NOT NULL,
  `soapVar` varchar(100) DEFAULT NULL,
  `soapUsage` int(11) DEFAULT NULL,
  `load` int(11) DEFAULT NULL,
  `servicesAvail` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `mop` enum('Cash','Gcash','Card','Other') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactiontbl`
--

INSERT INTO `transactiontbl` (`transactionID`, `customerID`, `transactionDate`, `soapVar`, `soapUsage`, `load`, `servicesAvail`, `amount`, `mop`) VALUES
(1, 1, '2025-05-15', 'Detergent Powder and Fabcon', 3, 4, 'Wash and Dry with Fold', 600.00, 'Gcash'),
(2, 2, '2025-05-11', 'Self Provided', 5, 2, 'Dry Only', 900.00, 'Cash'),
(17, 40, '2025-05-14', 'Self Provided', 5, 2, 'Dry Only', 150.00, 'Gcash'),
(26, 51, '2025-05-13', 'Fabcon only', 2, 3, 'Wash and Dry with Customer-provided Detergent', 436.00, 'Cash'),
(27, 52, '2025-05-12', 'Self Provided', 3, 4, 'Wash Only with Customer-provided Detergent', 280.00, 'Cash'),
(28, 55, '2025-05-16', 'Detergent Powder and fabcon', 2, 2, 'Wash Only with Customer-provided Detergent', 188.00, 'Gcash'),
(31, 58, '2025-05-16', 'Detergent Powder only', 2, 3, 'Wash and Dry', 572.00, 'Gcash');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admintbl`
--
ALTER TABLE `admintbl`
  ADD PRIMARY KEY (`userID`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `customertbl`
--
ALTER TABLE `customertbl`
  ADD PRIMARY KEY (`customerID`);

--
-- Indexes for table `dailytotaltbl`
--
ALTER TABLE `dailytotaltbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `statustbl`
--
ALTER TABLE `statustbl`
  ADD PRIMARY KEY (`statusID`),
  ADD KEY `transactionID` (`transactionID`);

--
-- Indexes for table `transactiontbl`
--
ALTER TABLE `transactiontbl`
  ADD PRIMARY KEY (`transactionID`),
  ADD KEY `customerID` (`customerID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admintbl`
--
ALTER TABLE `admintbl`
  MODIFY `userID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `customertbl`
--
ALTER TABLE `customertbl`
  MODIFY `customerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `dailytotaltbl`
--
ALTER TABLE `dailytotaltbl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `statustbl`
--
ALTER TABLE `statustbl`
  MODIFY `statusID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `transactiontbl`
--
ALTER TABLE `transactiontbl`
  MODIFY `transactionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `statustbl`
--
ALTER TABLE `statustbl`
  ADD CONSTRAINT `statustbl_ibfk_1` FOREIGN KEY (`transactionID`) REFERENCES `transactiontbl` (`transactionID`);

--
-- Constraints for table `transactiontbl`
--
ALTER TABLE `transactiontbl`
  ADD CONSTRAINT `transactiontbl_ibfk_1` FOREIGN KEY (`customerID`) REFERENCES `customertbl` (`customerID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
