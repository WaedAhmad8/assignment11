-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 29, 2026 at 07:55 PM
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
-- Database: `student_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `major` varchar(100) NOT NULL,
  `gpa` decimal(3,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `email`, `major`, `gpa`, `created_at`, `updated_at`) VALUES
(1, 'Ahmad Hassan', 'ahmad@mail.com', 'Computer Science', 3.85, '2026-12-28 20:35:21', '2026-12-28 20:35:21'),
(2, 'Sara Ali', 'sara@mail.com', 'Information Technology', 3.92, '2026-12-28 20:35:21', '2026-12-28 20:35:21'),
(3, 'Omar Khalid', 'omar@mail.com', 'Computer Science', 3.45, '2026-12-28 20:35:21', '2026-12-28 20:35:21'),
(4, 'Layla Ahmed', 'layla@mail.com', 'Data Science', 3.78, '2026-12-28 20:35:21', '2026-12-28 20:35:21'),
(5, 'Khaled Naser', 'khaled@mail.com', 'Cybersecurity', 3.60, '2026-12-28 20:35:21', '2026-12-28 20:35:21'),
(6, 'Fatima Yousef', 'fatima@mail.com', 'Computer Science', 3.95, '2026-12-28 20:35:21', '2026-12-28 20:35:21'),
(7, 'Mohammed Ali', 'mohammed@mail.com', 'Information Technology', 3.30, '2026-12-28 20:35:21', '2026-12-28 20:35:21'),
(8, 'Noor Ibrahim', 'noor@mail.com', 'Data Science', 3.70, '2026-12-28 20:35:21', '2026-12-28 20:35:21'),
(9, 'Yasser Mahmoud', 'yasser@mail.com', 'Cybersecurity', 3.55, '2026-12-28 20:35:21', '2026-12-28 20:35:21'),
(10, 'Huda Salem', 'huda@mail.com', 'Computer Science', 3.88, '2026-12-28 20:35:21', '2026-12-28 20:35:21'),
(11, 'Ali Kamal', 'ali@mail.com', 'Information Technology', 3.42, '2026-12-28 20:35:21', '2026-12-28 20:35:21'),
(12, 'Rana Adel', 'rana@mail.com', 'Data Science', 3.65, '2026-12-28 20:35:21', '2026-12-28 20:35:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
