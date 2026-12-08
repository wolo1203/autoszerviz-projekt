-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 02:29 PM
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
-- Database: `auto_app`
--

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `id` int(11) NOT NULL,
  `license_plate` varchar(20) NOT NULL,
  `brand_model` varchar(100) NOT NULL,
  `manufacture_year` int(11) NOT NULL,
  `mileage` int(11) DEFAULT 0,
  `service_due_date` date DEFAULT NULL,
  `status` enum('active','in_service') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`id`, `license_plate`, `brand_model`, `manufacture_year`, `mileage`, `service_due_date`, `status`, `created_at`) VALUES
(1, 'CJ 22 BTY', 'Dacia 2.0', 2000, 1200000, '2031-02-12', 'in_service', '2026-11-20 15:02:12'),
(2, 'B 12 ZBE', 'Volkswagen Passat 2.0 TDI', 2020, 156200, '2026-12-18', 'active', '2026-11-30 13:55:12'),
(3, 'CV 317 FRD', 'Ford Transit 2.0 EcoBlue', 2022, 194800, '2027-02-15', 'active', '2026-11-30 13:56:27'),
(4, 'NT 45 PAY', 'BMW 320d xDrive', 2026, 68400, '2027-06-20', 'active', '2026-11-30 13:59:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
