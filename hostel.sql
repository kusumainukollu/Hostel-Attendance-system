-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 09, 2025 at 05:19 AM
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
-- Database: `hostel`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `student_id` varchar(50) NOT NULL,
  `block` enum('Delight','Elite','Priyadarshini') NOT NULL,
  `room_no` varchar(20) NOT NULL,
  `date` date NOT NULL,
  `status` enum('Present','Absent') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `marked_by` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`student_id`, `block`, `room_no`, `date`, `status`, `created_at`, `marked_by`, `username`) VALUES
('211FA010100', 'Delight', '', '2025-03-06', 'Present', '2025-03-06 06:20:28', '', ''),
('211FA01099', 'Delight', '', '2025-03-08', 'Present', '2025-03-08 05:23:03', '', ''),
('221', 'Delight', '', '2025-02-24', 'Present', '2025-02-24 03:16:25', '', ''),
('221FA01001', 'Delight', '', '2025-03-06', 'Present', '2025-03-06 06:20:10', '', ''),
('221FA01002', 'Delight', '', '2025-03-08', 'Present', '2025-03-08 05:23:39', '', ''),
('221FJ01001', 'Delight', '', '2025-03-06', 'Present', '2025-03-06 06:18:44', '', ''),
('221FJ01002', 'Delight', '', '2025-03-06', 'Present', '2025-03-06 06:19:12', '', ''),
('221FJ01005', 'Delight', '', '2025-02-25', 'Present', '2025-02-25 07:09:23', '', ''),
('221FJ01022', 'Delight', '', '2025-03-06', 'Present', '2025-03-06 06:18:44', '', ''),
('221FJ01023', 'Delight', '', '2025-03-06', 'Present', '2025-03-06 06:18:28', '', ''),
('221FJ01077', 'Delight', '', '2025-03-06', 'Present', '2025-03-06 06:18:57', '', ''),
('231FA01001', 'Delight', '', '2025-03-06', 'Present', '2025-03-06 06:19:29', '', ''),
('231FA01002', 'Delight', '', '2025-03-08', 'Present', '2025-03-08 05:23:27', '', ''),
('231FA01003', 'Delight', '', '2025-03-08', 'Present', '2025-03-08 05:22:51', '', ''),
('231FA01004', 'Delight', '', '2025-03-06', 'Present', '2025-03-06 06:19:41', '', ''),
('241', 'Delight', '', '2025-02-24', 'Present', '2025-02-24 03:16:25', '', ''),
('241FA01001', 'Delight', '', '2025-03-06', 'Present', '2025-03-06 06:18:16', '', ''),
('241FA01002', 'Delight', '', '2025-03-08', 'Present', '2025-03-08 05:23:15', '', ''),
('241FA01003', 'Delight', '', '2025-03-08', 'Present', '2025-03-08 05:22:39', '', ''),
('241FA01004', 'Delight', '', '2025-03-06', 'Present', '2025-03-06 06:18:57', '', ''),
('241FA18193', 'Delight', '', '2025-03-06', 'Present', '2025-03-06 06:18:44', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `name` varchar(100) NOT NULL,
  `mobile` int(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `blockname` varchar(100) NOT NULL,
  `roomnumber` int(10) NOT NULL,
  `querymessage` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`name`, `mobile`, `email`, `blockname`, `roomnumber`, `querymessage`) VALUES
('Apurupa', 2147483647, 'rupa@gmail.com', 'delight', 104, 'attendance doubt'),
('Apurupa', 2147483647, 'rupa@gmail.com', 'delight', 104, 'attendance doubt');

-- --------------------------------------------------------

--
-- Table structure for table `hostels`
--

CREATE TABLE `hostels` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `block` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hostels`
--

INSERT INTO `hostels` (`id`, `name`, `block`) VALUES
(1, 'Delight Hostel', 'Delight'),
(2, 'Elite Hostel', 'Elite'),
(3, 'Priyadarshini Hostel', 'Priyadarshini');

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `room_no` varchar(10) NOT NULL,
  `leave_type` varchar(255) NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `reason` text NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_requests`
--

INSERT INTO `leave_requests` (`id`, `student_id`, `username`, `room_no`, `leave_type`, `from_date`, `to_date`, `reason`, `status`, `applied_at`) VALUES
(7, 1, 'TestUser', '101', 'Sick Leave', '2024-03-10', '2024-03-12', 'Feeling unwell', 'Pending', '2025-03-08 18:36:41');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `block` varchar(50) NOT NULL,
  `room_no` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `block`, `room_no`) VALUES
(1, 'Delight', '101'),
(2, 'Delight', '102'),
(3, 'Elite', '201'),
(4, 'Elite', '202'),
(5, 'Priyadarshini', '301'),
(6, 'Priyadarshini', '302');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`) VALUES
(1, 'John Doe');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `student_id` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','warden','admin') NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `year` varchar(20) DEFAULT NULL,
  `branch` varchar(50) DEFAULT NULL,
  `block` enum('Delight','Elite','Priyadarshini') NOT NULL,
  `room_no` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`student_id`, `username`, `password`, `role`, `mobile`, `email`, `year`, `branch`, `block`, `room_no`, `created_at`) VALUES
('211FA010100', 'lily', 'password123', 'student', '9187654321', 'lily@example.com', '4', 'Civil Engineering', 'Delight', '401', '2025-02-17 17:01:04'),
('211FA01099', 'zara', 'password123', 'student', '9098765432', 'zara@example.com', '4', 'Mechanical', 'Priyadarshini', '490', '2025-02-17 17:01:04'),
('221FA01001', 'amelia', 'password123', 'student', '9901234567', 'amelia@example.com', '3', 'Computer Science', 'Delight', '301', '2025-02-17 17:01:04'),
('221FA01002', 'harper', 'password123', 'student', '9012345678', 'harper@example.com', '3', 'Electronics', 'Elite', '302', '2025-02-17 17:01:04'),
('221FJ01001', 'sudha', '$2y$10$FUqDvwIIaZQw5kD6..cNS.j/XmY5C2tRvvMzKGZYMcjATGKTOFYI6', 'student', '6302097283', 'sudha@gmail.com', '2', 'cse', 'Delight', '103', '2025-02-21 15:11:40'),
('221FJ01002', 'sai', '$2y$10$9V0Ae/nr09dWEi0PM2zmueL7wgyhLQIb.KluJisVY4A3qE.gxZilu', 'student', '6302097283', 'sai@gmail.com', '2', 'cse', 'Delight', '108', '2025-02-24 05:39:15'),
('221FJ01005', 'varshitha', '$2y$10$6wc1fJwlYlhuwu4BJA4xn.CdOaAyCXk1cfr6wOnpjz4p/qFQSKaWu', 'student', '9951122345', 'varshi@gmail.com', '3', 'FT', 'Delight', '108', '2025-02-25 07:08:44'),
('221FJ01022', 'lakshmi', '$2y$10$YPbJoQT3MqOZJZWvBqWo0uK1O5qTmugBhz3wOxXkecAaaTLcwTF6e', 'student', '7013690531', 'lakshmi@gmail.com', '3', 'cse', 'Delight', '103', '2025-02-17 16:27:17'),
('221FJ01023', 'yagna', '$2y$10$zLnHTTNr8Rxs5TYrd.VHNu9LsKPC8X9RlZq4iERjaSn8MS2r2Lzoe', 'student', '7013690531', 'yag@gmail.com', '3', 'cse', 'Delight', '102', '2025-02-17 17:03:13'),
('221FJ01077', 'Apurupa', '$2y$10$hRBgA3kCn8enOCGdbFhBjud7OPTi0BL792Tl48Hllm10LNgfR9OXu', 'student', '9951144175', 'rupa@gmail.com', '4', 'cse', 'Delight', '104', '2025-02-18 04:49:58'),
('231FA01001', 'lilly', 'password123', 'student', '9567890123', 'lilly@example.com', '2', 'Computer Science', 'Delight', '201', '2025-02-17 17:01:04'),
('231FA01002', 'ava', 'password123', 'student', '9678901234', 'ava@example.com', '2', 'Electronics', 'Elite', '202', '2025-02-17 17:01:04'),
('231FA01003', 'mia', 'password123', 'student', '9789012345', 'mia@example.com', '2', 'Mechanical', 'Priyadarshini', '203', '2025-02-17 17:01:04'),
('231FA01004', 'isabella', 'password123', 'student', '9890123456', 'isabella@example.com', '2', 'Civil Engineering', 'Delight', '204', '2025-02-17 17:01:04'),
('241FA01001', 'alice', 'password123', 'student', '9123456789', 'alice@example.com', '1', 'Computer Science', 'Delight', '101', '2025-02-17 17:01:04'),
('241FA01002', 'sophia', 'password123', 'student', '9234567890', 'sophia@example.com', '1', 'Electronics', 'Elite', '102', '2025-02-17 17:01:04'),
('241FA01003', 'eva', 'password123', 'student', '9345678901', 'eva@example.com', '1', 'Mechanical', 'Priyadarshini', '103', '2025-02-17 17:01:04'),
('241FA01004', 'olivia', 'password123', 'student', '9456789012', 'olivia@example.com', '1', 'Civil Engineering', 'Delight', '104', '2025-02-17 17:01:04'),
('241FA18193', 'manogna', '$2y$10$evuKslSXw5/jrzXJL2TShuWumLlTiV.SUedWswUOr/Lqq0F/wArBW', 'student', '7780511512', 'manu@gmail.com', '3', 'Bca', 'Delight', '103', '2025-02-18 05:54:19'),
('3401', 'padmaja', '$2y$10$UoTTXtY98vZr1ef7xqI18.CfK//UrPg1em9oyg2o0sMHN6lSI/zI6', 'warden', '6302097283', 'padmaja@gmail.com', '', '', 'Delight', '', '2025-02-20 04:22:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`student_id`);

--
-- Indexes for table `hostels`
--
ALTER TABLE `hostels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `leave_requests_ibfk_1` (`student_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_no` (`room_no`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hostels`
--
ALTER TABLE `hostels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD CONSTRAINT `leave_requests_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
