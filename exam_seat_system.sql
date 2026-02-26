-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 28, 2025 at 07:41 PM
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
-- Database: `exam_seat_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `approvals`
--

CREATE TABLE `approvals` (
  `approval_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `faculty_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `approvals`
--

INSERT INTO `approvals` (`approval_id`, `student_id`, `status`, `faculty_id`, `created_at`) VALUES
(1, 3, '', 1, '2025-08-28 17:34:36'),
(2, 10, '', 1, '2025-08-28 11:17:06'),
(3, 6, '', 1, '2025-08-28 17:25:51'),
(4, 6, '', 1, '2025-08-28 17:25:51'),
(5, 6, '', 1, '2025-08-28 17:25:51'),
(6, 10, '', 1, '2025-08-28 11:17:06'),
(7, 3, '', 1, '2025-08-28 17:34:36'),
(8, 6, '', 1, '2025-08-28 17:25:51'),
(9, 1, '', 1, '2025-08-28 14:46:17'),
(10, 3, '', 1, '2025-08-28 17:34:36'),
(11, 3, '', 1, '2025-08-28 17:34:36');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `course_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_code`, `course_name`) VALUES
(3, 'CSE2317', 'Computer Science 2317'),
(14, 'CSE3227', 'Data Communication'),
(15, 'CSE3228', 'Data Structure'),
(17, 'CSE2390', 'Discrete Mathematics'),
(18, 'CSE4320', 'Software Development II');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `student_id`, `course_id`) VALUES
(2, 1, 3),
(9, 3, 3),
(15, 7, 3),
(21, 8, 3),
(27, 9, 3),
(33, 5, 3),
(39, 6, 3),
(45, 1, 3),
(51, 10, 3),
(57, 2, 3),
(63, 4, 3);

-- --------------------------------------------------------

--
-- Table structure for table `exam_routine`
--

CREATE TABLE `exam_routine` (
  `exam_id` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `exam_date` date NOT NULL,
  `exam_time` time NOT NULL,
  `room_no` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_routine`
--

INSERT INTO `exam_routine` (`exam_id`, `course_code`, `course_name`, `exam_date`, `exam_time`, `room_no`) VALUES
(1, 'MATH2305', 'Mathematics III', '2025-09-01', '10:00:00', 'Room 101'),
(2, 'CSE3169', 'Operating Systems', '2025-09-03', '10:00:00', 'Room 102'),
(3, 'CSE2317', 'Data Structures', '2025-09-05', '10:00:00', 'Room 103'),
(4, 'CSE2291', 'Algorithms', '2025-09-07', '10:00:00', 'Room 104'),
(5, 'CSE3170', 'Database Systems', '2025-09-09', '10:00:00', 'Room 105'),
(6, 'CSE2366', 'Computer Networks', '2025-09-11', '10:00:00', 'Room 106');

-- --------------------------------------------------------

--
-- Table structure for table `exam_schedule`
--

CREATE TABLE `exam_schedule` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `exam_date` date NOT NULL,
  `exam_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_schedule`
--

INSERT INTO `exam_schedule` (`id`, `course_id`, `exam_date`, `exam_time`) VALUES
(3, 3, '2025-09-05', '14:00:00'),
(20, 15, '2025-09-08', '09:00:00'),
(22, 17, '2025-09-26', '09:30:00'),
(23, 18, '2025-10-02', '09:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `student_code` varchar(20) NOT NULL,
  `term` varchar(50) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `student_code`, `term`, `amount`, `created_at`) VALUES
(1, '41230301945', 'Fall-2025', 2000.00, '2025-08-28 14:30:06'),
(2, '41230301964', 'Fall-2025', 4500.00, '2025-08-28 14:30:06'),
(3, '41230301356', 'Fall-2025', 1000.00, '2025-08-28 14:30:06'),
(4, '41230301967', 'Fall-2025', 4800.00, '2025-08-28 14:30:06'),
(5, '41230301937', 'Fall-2025', 2000.00, '2025-08-28 14:30:06'),
(6, '41230301942', 'Fall-2025', 1500.00, '2025-08-28 14:30:06'),
(7, '41230301933', 'Fall-2025', 4600.00, '2025-08-28 14:30:06'),
(8, '41230301934', 'Fall-2025', 3000.00, '2025-08-28 14:30:06'),
(9, '41230301935', 'Fall-2025', 2000.00, '2025-08-28 14:30:06'),
(10, '41230301958', 'Fall-2025', 1000.00, '2025-08-28 14:30:06');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_no` varchar(50) NOT NULL,
  `capacity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_no`, `capacity`, `created_at`) VALUES
(1, 'A-101', 40, '2025-08-23 17:22:40'),
(2, 'A-102', 35, '2025-08-23 17:22:40'),
(3, 'B-201', 50, '2025-08-23 17:22:40'),
(4, 'B-202', 45, '2025-08-23 17:22:40'),
(5, 'C-301', 60, '2025-08-23 17:22:40');

-- --------------------------------------------------------

--
-- Table structure for table `seat_allocations`
--

CREATE TABLE `seat_allocations` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `room_no` varchar(50) DEFAULT NULL,
  `seat_no` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seat_allocations`
--

INSERT INTO `seat_allocations` (`id`, `student_id`, `course_id`, `room_no`, `seat_no`) VALUES
(118, 3, 3, 'C-301', 'S1'),
(119, 7, 3, 'C-301', 'S2'),
(120, 8, 3, 'C-301', 'S3'),
(121, 9, 3, 'C-301', 'S4'),
(122, 5, 3, 'C-301', 'S5'),
(123, 6, 3, 'C-301', 'S6'),
(124, 1, 3, 'C-301', 'S7'),
(125, 1, 3, 'C-301', 'S8'),
(126, 10, 3, 'C-301', 'S9'),
(127, 2, 3, 'C-301', 'S10'),
(128, 4, 3, 'C-301', 'S11');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `student_code` varchar(20) NOT NULL,
  `initial_password` varchar(255) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `department` varchar(50) DEFAULT NULL,
  `batch` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `payment_status` enum('pending','paid') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `student_code`, `initial_password`, `name`, `department`, `batch`, `password`, `payment_status`, `created_at`) VALUES
(1, '41230301945', NULL, 'Sudipa Biswas', 'CSE', '23rd', '123456', 'paid', '2025-08-23 09:03:15'),
(2, '41230301964', '123456', 'Sakib Khan Rony', 'CSE', '23rd', '123456', 'paid', '2025-08-23 09:03:15'),
(3, '41230301356', '123456', 'Sumaiya Khatun', 'CSE', '23rd', '123456', 'pending', '2025-08-23 09:03:15'),
(4, '41230301967', NULL, 'Masum Rana', 'CSE', '23rd', '123456', 'paid', '2025-08-23 09:03:15'),
(5, '41230301937', NULL, 'Roman Mia', 'CSE', '23rd', '123456', 'paid', '2025-08-23 09:03:15'),
(6, '41230301942', '123456', 'Mostafizur Rahman', 'CSE', '23rd', '123456', 'pending', '2025-08-23 09:03:15'),
(7, '41230301933', '123456', 'Pranto Debnath', 'CSE', '23rd', '123456', 'paid', '2025-08-23 09:03:15'),
(8, '41230301934', '123456', 'Abdullah Al Sakil', 'CSE', '23rd', '123456', 'paid', '2025-08-23 09:03:15'),
(9, '41230301935', '123456', 'Abdullah Al Sakib', 'CSE', '23rd', '123456', 'paid', '2025-08-23 09:03:15'),
(10, '41230301958', '123456', 'Niloy Chandra Das', 'CSE', '23rd', '123456', 'pending', '2025-08-23 09:03:15');

-- --------------------------------------------------------

--
-- Table structure for table `student_fees`
--

CREATE TABLE `student_fees` (
  `id` int(11) NOT NULL,
  `student_code` varchar(20) NOT NULL,
  `term` varchar(50) NOT NULL,
  `total_fee` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_fees`
--

INSERT INTO `student_fees` (`id`, `student_code`, `term`, `total_fee`, `created_at`) VALUES
(1, '41230301945', 'Fall-2025', 5000.00, '2025-08-28 14:29:39'),
(2, '41230301964', 'Fall-2025', 4500.00, '2025-08-28 14:29:39'),
(3, '41230301356', 'Fall-2025', 4000.00, '2025-08-28 14:29:39'),
(4, '41230301967', 'Fall-2025', 4800.00, '2025-08-28 14:29:39'),
(5, '41230301937', 'Fall-2025', 4700.00, '2025-08-28 14:29:39'),
(6, '41230301942', 'Fall-2025', 4300.00, '2025-08-28 14:29:39'),
(7, '41230301933', 'Fall-2025', 4600.00, '2025-08-28 14:29:39'),
(8, '41230301934', 'Fall-2025', 4200.00, '2025-08-28 14:29:39'),
(9, '41230301935', 'Fall-2025', 4100.00, '2025-08-28 14:29:39'),
(10, '41230301958', 'Fall-2025', 4400.00, '2025-08-28 14:29:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','faculty') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin1', 'Admin@123', 'admin'),
(2, 'Md Tahsin Rahman', 'Faculty@123', 'faculty');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_student_term_balance`
-- (See below for the actual view)
--
CREATE TABLE `v_student_term_balance` (
`student_code` varchar(20)
,`name` varchar(100)
,`department` varchar(50)
,`batch` varchar(20)
,`term` varchar(50)
,`total_fee` decimal(10,2)
,`paid` decimal(32,2)
,`due` decimal(33,2)
);

-- --------------------------------------------------------

--
-- Structure for view `v_student_term_balance`
--
DROP TABLE IF EXISTS `v_student_term_balance`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_student_term_balance`  AS SELECT `s`.`student_code` AS `student_code`, `s`.`name` AS `name`, `s`.`department` AS `department`, `s`.`batch` AS `batch`, `f`.`term` AS `term`, `f`.`total_fee` AS `total_fee`, coalesce(sum(`p`.`amount`),0) AS `paid`, `f`.`total_fee`- coalesce(sum(`p`.`amount`),0) AS `due` FROM ((`students` `s` join `student_fees` `f` on(`s`.`student_code` = `f`.`student_code`)) left join `payments` `p` on(`s`.`student_code` = `p`.`student_code` and `f`.`term` = `p`.`term`)) GROUP BY `s`.`student_code`, `s`.`name`, `s`.`department`, `s`.`batch`, `f`.`term`, `f`.`total_fee` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `approvals`
--
ALTER TABLE `approvals`
  ADD PRIMARY KEY (`approval_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_code` (`course_code`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_enroll_student` (`student_id`),
  ADD KEY `fk_enroll_course` (`course_id`);

--
-- Indexes for table `exam_routine`
--
ALTER TABLE `exam_routine`
  ADD PRIMARY KEY (`exam_id`);

--
-- Indexes for table `exam_schedule`
--
ALTER TABLE `exam_schedule`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `seat_allocations`
--
ALTER TABLE `seat_allocations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `student_code` (`student_code`),
  ADD UNIQUE KEY `student_code_2` (`student_code`),
  ADD UNIQUE KEY `student_code_3` (`student_code`);

--
-- Indexes for table `student_fees`
--
ALTER TABLE `student_fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `approvals`
--
ALTER TABLE `approvals`
  MODIFY `approval_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `exam_routine`
--
ALTER TABLE `exam_routine`
  MODIFY `exam_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `exam_schedule`
--
ALTER TABLE `exam_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `seat_allocations`
--
ALTER TABLE `seat_allocations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=129;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `student_fees`
--
ALTER TABLE `student_fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `approvals`
--
ALTER TABLE `approvals`
  ADD CONSTRAINT `approvals_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `fk_enroll_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_enroll_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `exam_schedule`
--
ALTER TABLE `exam_schedule`
  ADD CONSTRAINT `exam_schedule_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `seat_allocations`
--
ALTER TABLE `seat_allocations`
  ADD CONSTRAINT `seat_allocations_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `seat_allocations_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
