-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 13, 2026 at 07:55 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `classmanagement_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `instructors`
--

CREATE TABLE `instructors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `max_load_hours` decimal(5,2) NOT NULL DEFAULT 12.00,
  `department` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `instructors`
--

INSERT INTO `instructors` (`id`, `name`, `email`, `phone`, `max_load_hours`, `department`, `created_at`, `updated_at`) VALUES
(1, 'Prof. Ana Garcia', 'anna.garcia@school.edu', '09171234567', 12.00, 'Computer Science', '2026-02-14 15:29:04', '2026-02-14 23:00:43'),
(2, 'Dr. Roberto Santos', 'robert.brown@school.edu', '09171234568', 12.00, 'Computer Science', '2026-02-14 15:29:04', '2026-02-14 23:00:43'),
(3, 'Prof. Lilia Cruz', 'lisa.wong@school.edu', '09171234569', 12.00, 'Information Technology', '2026-02-14 15:29:04', '2026-02-14 23:00:43'),
(4, 'Marco Navarro', 'mark.lee@school.edu', '09171234570', 12.00, 'Computer Science', '2026-02-14 15:29:04', '2026-02-14 23:00:43');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_name` varchar(50) NOT NULL,
  `capacity` int(11) NOT NULL,
  `room_type` enum('Classroom','Laboratory','Lecture Hall','Seminar Room') NOT NULL,
  `building` varchar(100) DEFAULT NULL,
  `floor` int(11) DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_name`, `capacity`, `room_type`, `building`, `floor`, `is_available`, `created_at`, `updated_at`) VALUES
(1, '101-A', 50, 'Classroom', 'Building A', 1, 1, '2026-02-14 15:29:04', '2026-02-14 15:29:04'),
(2, '102-B', 45, 'Classroom', 'Building A', 1, 1, '2026-02-14 15:29:04', '2026-02-14 15:29:04'),
(3, '201-Lab', 40, 'Laboratory', 'Building B', 2, 1, '2026-02-14 15:29:04', '2026-02-14 15:29:04'),
(4, 'Hall-1', 100, 'Lecture Hall', 'Building C', 1, 1, '2026-02-14 15:29:04', '2026-02-14 15:29:04'),
(5, '301-Seminar', 30, 'Seminar Room', 'Building A', 3, 1, '2026-02-14 15:29:04', '2026-02-14 15:29:04'),
(6, '101 D LAB 2', 50, 'Seminar Room', 'buliding d', 2, 1, '2026-02-14 17:05:53', '2026-02-14 17:05:53');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` int(11) NOT NULL,
  `section_subject_id` int(11) NOT NULL,
  `room_id` int(11) DEFAULT NULL,
  `day` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `semester` int(11) DEFAULT 1 COMMENT '1st or 2nd semester',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `section_subject_id`, `room_id`, `day`, `start_time`, `end_time`, `semester`, `created_at`, `updated_at`) VALUES
(95, 82, 6, 'Monday', '06:00:00', '08:00:00', 1, '2026-03-12 12:54:24', '2026-03-12 12:54:24'),
(99, 77, 6, 'Wednesday', '06:00:00', '08:00:00', 1, '2026-03-12 23:33:56', '2026-03-12 23:33:56'),
(100, 78, 6, 'Wednesday', '08:00:00', '10:00:00', 1, '2026-03-12 23:35:26', '2026-03-12 23:35:26'),
(101, 83, 6, 'Monday', '08:00:00', '10:00:00', 1, '2026-03-12 23:36:26', '2026-03-12 23:36:26'),
(102, 76, 6, 'Monday', '10:30:00', '12:30:00', 1, '2026-03-12 23:38:34', '2026-03-12 23:38:34'),
(103, 84, 6, 'Wednesday', '10:30:00', '12:30:00', 1, '2026-03-12 23:39:53', '2026-03-12 23:39:53'),
(104, 79, 6, 'Saturday', '06:00:00', '08:00:00', 1, '2026-03-12 23:41:58', '2026-03-12 23:41:58'),
(107, 80, 6, 'Saturday', '08:00:00', '10:00:00', 1, '2026-03-12 23:45:28', '2026-03-12 23:45:28'),
(108, 81, 4, 'Saturday', '10:30:00', '12:30:00', 1, '2026-03-12 23:46:12', '2026-03-12 23:46:12');

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` int(11) NOT NULL,
  `section_name` varchar(50) NOT NULL,
  `year_level` int(11) NOT NULL COMMENT '1st, 2nd, 3rd, 4th year',
  `semester` int(11) DEFAULT 1,
  `academic_year` varchar(9) DEFAULT NULL COMMENT 'Format: 2025-2026',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_block_section` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `section_name`, `year_level`, `semester`, `academic_year`, `created_at`, `updated_at`, `is_block_section`) VALUES
(12, '110001', 1, 1, '2025-2026', '2026-03-12 12:40:29', '2026-03-12 12:40:29', 1),
(13, '110002', 1, 1, '2025-2026', '2026-03-13 00:44:32', '2026-03-13 00:44:32', 1);

-- --------------------------------------------------------

--
-- Table structure for table `section_subjects`
--

CREATE TABLE `section_subjects` (
  `id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `instructor_id` int(11) DEFAULT NULL,
  `max_students` int(11) NOT NULL DEFAULT 50,
  `schedule_pattern` varchar(10) DEFAULT 'MWF',
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `section_subjects`
--

INSERT INTO `section_subjects` (`id`, `section_id`, `subject_id`, `instructor_id`, `max_students`, `schedule_pattern`, `start_time`, `end_time`, `room_id`, `created_at`, `updated_at`) VALUES
(76, 12, 1, 1, 50, 'MWF', NULL, NULL, NULL, '2026-03-12 12:44:00', '2026-03-12 12:52:27'),
(77, 12, 2, 3, 50, 'MWF', NULL, NULL, NULL, '2026-03-12 12:44:00', '2026-03-12 12:51:42'),
(78, 12, 3, 2, 50, 'MWF', NULL, NULL, NULL, '2026-03-12 12:44:00', '2026-03-12 12:52:14'),
(79, 12, 7, 2, 50, 'MWF', NULL, NULL, NULL, '2026-03-12 12:44:00', '2026-03-12 12:52:04'),
(80, 12, 8, 2, 50, 'MWF', NULL, NULL, NULL, '2026-03-12 12:44:00', '2026-03-12 12:53:30'),
(81, 12, 9, 4, 50, 'MWF', NULL, NULL, NULL, '2026-03-12 12:44:00', '2026-03-12 12:52:45'),
(82, 12, 10, 4, 50, 'MWF', NULL, NULL, NULL, '2026-03-12 12:44:00', '2026-03-12 12:51:53'),
(83, 12, 11, 3, 50, 'MWF', NULL, NULL, NULL, '2026-03-12 12:44:00', '2026-03-12 12:51:32'),
(84, 12, 12, 1, 50, 'MWF', NULL, NULL, NULL, '2026-03-12 12:44:00', '2026-03-12 12:53:01'),
(85, 13, 1, NULL, 50, 'MWF', NULL, NULL, NULL, '2026-03-13 00:45:41', '2026-03-13 00:45:41'),
(86, 13, 2, NULL, 50, 'MWF', NULL, NULL, NULL, '2026-03-13 00:45:41', '2026-03-13 00:45:41'),
(87, 13, 3, NULL, 50, 'MWF', NULL, NULL, NULL, '2026-03-13 00:45:41', '2026-03-13 00:45:41'),
(88, 13, 7, NULL, 50, 'MWF', NULL, NULL, NULL, '2026-03-13 00:45:41', '2026-03-13 00:45:41'),
(89, 13, 8, NULL, 50, 'MWF', NULL, NULL, NULL, '2026-03-13 00:45:41', '2026-03-13 00:45:41'),
(90, 13, 9, NULL, 50, 'MWF', NULL, NULL, NULL, '2026-03-13 00:45:41', '2026-03-13 00:45:41'),
(91, 13, 10, NULL, 50, 'MWF', NULL, NULL, NULL, '2026-03-13 00:45:41', '2026-03-13 00:45:41'),
(92, 13, 11, NULL, 50, 'MWF', NULL, NULL, NULL, '2026-03-13 00:45:41', '2026-03-13 00:45:41'),
(93, 13, 12, NULL, 50, 'MWF', NULL, NULL, NULL, '2026-03-13 00:45:41', '2026-03-13 00:45:41');

-- --------------------------------------------------------

--
-- Table structure for table `student_grades`
--

CREATE TABLE `student_grades` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `section_subject_id` int(11) NOT NULL,
  `grade` varchar(2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_sections`
--

CREATE TABLE `student_sections` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `enrollment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Active','Dropped','Completed') DEFAULT 'Active',
  `grade` varchar(2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `subject_name` varchar(150) NOT NULL,
  `units` decimal(3,1) NOT NULL,
  `year_level` int(11) DEFAULT 1,
  `semester` int(11) DEFAULT 1,
  `category` enum('Core','Elective','GE','Major','Minor','Laboratory') NOT NULL,
  `course` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `program_code` varchar(10) DEFAULT 'BSIT'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `subject_code`, `subject_name`, `units`, `year_level`, `semester`, `category`, `course`, `description`, `created_at`, `updated_at`, `program_code`) VALUES
(1, 'GE1', 'Understanding the Self', 3.0, 1, 1, 'GE', 'BSIT', 'General Education - Understanding the Self', '2026-03-12 02:53:03', '2026-03-13 01:50:54', 'BSIT'),
(2, 'GE2', 'Readings in Philippine History', 3.0, 1, 1, 'GE', 'BSIT', 'General Education - Philippine History', '2026-03-12 02:53:03', '2026-03-13 01:50:54', 'BSIT'),
(3, 'GE3', 'The Contemporary World', 3.0, 1, 1, 'GE', 'BSIT', 'General Education - Contemporary World', '2026-03-12 02:53:03', '2026-03-13 01:50:54', 'BSIT'),
(7, 'KOMFIL', 'Kontekstwalisadong Komunikasyon sa Filipino', 3.0, 1, 1, 'GE', 'BSIT', 'General Education - Filipino Communication', '2026-03-12 02:53:03', '2026-03-13 01:50:54', 'BSIT'),
(8, 'NSTP1', 'National Service Training Program 1', 3.0, 1, 1, 'Core', 'BSIT', 'Core Course - NSTP', '2026-03-12 02:53:03', '2026-03-13 01:50:54', 'BSIT'),
(9, 'PE1', 'Physical Fitness', 3.0, 1, 1, 'Core', 'BSIT', 'Core Course - Physical Education', '2026-03-12 02:53:03', '2026-03-13 02:00:40', 'BSIT'),
(10, 'CC101', 'Introduction to Computing', 3.0, 1, 1, 'Major', 'BSIT', NULL, '2026-03-12 02:56:46', '2026-03-13 01:50:54', 'BSIT'),
(11, 'CC102', 'Computer Programming 1', 3.0, 1, 1, 'Major', 'BSIT', NULL, '2026-03-12 02:56:46', '2026-03-13 01:50:54', 'BSIT'),
(12, 'GE4', 'Mathematics in the Modern World', 3.0, 1, 1, 'Major', 'BSIT', NULL, '2026-03-12 02:56:46', '2026-03-13 01:50:54', 'BSIT');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Academic Head','Registrar','Faculty','Student') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Dr. Maria Santos', 'maria.santos@school.edu', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', 'Academic Head', '2026-02-14 15:29:04', '2026-02-14 15:29:04'),
(2, 'Juan Reyes', 'john.reyes@school.edu', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', 'Registrar', '2026-02-14 15:29:04', '2026-02-14 23:00:43'),
(3, 'Prof. Ana Garcia', 'anna.garcia@school.edu', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', 'Faculty', '2026-02-14 15:29:04', '2026-02-14 23:00:43'),
(4, 'Rosa Fernandez', 'emma.johnson@school.edu', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', 'Student', '2026-02-14 15:29:04', '2026-02-14 23:00:43'),
(5, 'Marco Navarro', 'mark.lee@school.edu', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', 'Faculty', '2026-02-14 15:29:04', '2026-02-14 23:00:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `instructors`
--
ALTER TABLE `instructors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_name` (`room_name`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `section_subject_id` (`section_subject_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_section` (`section_name`,`year_level`,`academic_year`);

--
-- Indexes for table `section_subjects`
--
ALTER TABLE `section_subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_section_subject` (`section_id`,`subject_id`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `instructor_id` (`instructor_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `student_grades`
--
ALTER TABLE `student_grades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_student_subject_grade` (`student_id`,`section_subject_id`),
  ADD KEY `section_subject_id` (`section_subject_id`);

--
-- Indexes for table `student_sections`
--
ALTER TABLE `student_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_enrollment` (`student_id`,`section_id`),
  ADD KEY `section_id` (`section_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subject_code` (`subject_code`),
  ADD KEY `idx_subjects_course` (`course`);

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
-- AUTO_INCREMENT for table `instructors`
--
ALTER TABLE `instructors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `section_subjects`
--
ALTER TABLE `section_subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `student_grades`
--
ALTER TABLE `student_grades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_sections`
--
ALTER TABLE `student_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`section_subject_id`) REFERENCES `section_subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `section_subjects`
--
ALTER TABLE `section_subjects`
  ADD CONSTRAINT `section_subjects_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `section_subjects_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `section_subjects_ibfk_3` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `section_subjects_ibfk_4` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `student_grades`
--
ALTER TABLE `student_grades`
  ADD CONSTRAINT `student_grades_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_grades_ibfk_2` FOREIGN KEY (`section_subject_id`) REFERENCES `section_subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_sections`
--
ALTER TABLE `student_sections`
  ADD CONSTRAINT `student_sections_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_sections_ibfk_2` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
