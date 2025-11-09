-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 07, 2025 at 03:24 PM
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
-- Database: `student`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `password`) VALUES
(1, 'admin1', 'admin123'),
(2, 'event_admin', 'event2025'),
(3, 'faculty_head', 'faculty@123'),
(4, 'tech_admin', 'techpass'),
(5, 'main_admin', 'root123');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `cat_id` int(11) NOT NULL,
  `cat_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`cat_id`, `cat_name`) VALUES
(1, 'Workshop'),
(2, 'Hackathon'),
(3, 'Webinar'),
(4, 'Seminar'),
(5, 'Cultural');

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `dep_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `num_students` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`dep_id`, `name`, `num_students`) VALUES
(1, 'Computer Science', 250),
(2, 'Information Technology', 200),
(3, 'Mechanical Engineering', 180),
(4, 'Civil Engineering', 160),
(5, 'Electrical Engineering', 170),
(6, 'Electronics Engineering', 150),
(7, 'Management Studies', 220);

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `event_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `venue` varchar(150) DEFAULT NULL,
  `dep_id` int(11) DEFAULT NULL,
  `dep_name` varchar(100) DEFAULT NULL,
  `cat_id` int(11) DEFAULT NULL,
  `cat_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `name`, `date`, `time`, `venue`, `dep_id`, `dep_name`, `cat_id`, `cat_name`) VALUES
(1, 'AI and Robotics Workshop', '2025-11-10', '10:00:00', 'Main Auditorium', 1, 'Computer Science', 1, 'Workshop'),
(2, 'Tech Hackathon 2025', '2025-11-15', '09:00:00', 'Innovation Lab', 2, 'Information Technology', 2, 'Hackathon'),
(3, 'Smart Cities Seminar', '2025-11-20', '11:00:00', 'Civil Hall', 4, 'Civil Engineering', 4, 'Seminar'),
(4, 'Green Energy Webinar', '2025-11-22', '14:00:00', 'Online', 5, 'Electrical Engineering', 3, 'Webinar'),
(5, 'Startup Fest 2025', '2025-11-25', '13:30:00', 'Auditorium B', 7, 'Management Studies', 5, 'Cultural');

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `reg_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `nic` varchar(20) NOT NULL,
  `position` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`reg_id`, `name`, `nic`, `position`) VALUES
(1, 'Dr. Nimal Perera', '901234567V', 'Dean'),
(2, 'Ms. Sithmi Fernando', '951234567V', 'Lecturer'),
(3, 'Mr. Kanishka Silva', '880987654V', 'HOD'),
(4, 'Dr. Nadeesha Wijesinghe', '900112233V', 'Senior Lecturer'),
(5, 'Mr. Chathura Jayasena', '920223344V', 'Assistant Lecturer');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `st_id` int(11) NOT NULL,
  `st_name` varchar(100) NOT NULL,
  `contact` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `dep_id` int(11) DEFAULT NULL,
  `dep_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`st_id`, `st_name`, `contact`, `email`, `username`, `password`, `dep_id`, `dep_name`) VALUES
(1, 'Kavindu Perera', '0712345678', 'kavindu@gmail.com', 'kavindu_p', 'pass123', 1, 'Computer Science'),
(2, 'Sithmi Fernando', '0776543210', 'sithmi@gmail.com', 'sithmi_f', 'mypassword', 2, 'Information Technology'),
(3, 'Tharindu Silva', '0709876543', 'tharindu@gmail.com', 'tharindu_s', 'secure123', 3, 'Mechanical Engineering'),
(4, 'Nadeesha Jayasuriya', '0723456789', 'nadeesha@gmail.com', 'nadeesha_j', 'admin123', 5, 'Electrical Engineering'),
(5, 'Ravindu Jayasinghe', '0754321098', 'ravindu@gmail.com', 'ravindu_j', '12345', 7, 'Management Studies'),
(6, 'Sithu Adhikari', '0749330240', 'hello@gmail.com', 'sith123', '$2y$10$P1Uh2pobgl.5W4t2YD5mAui4o20otdZcWnP2Wpf9EO94xQ8vXM9F6', 1, 'Computer Science');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`dep_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`event_id`),
  ADD KEY `dep_id` (`dep_id`),
  ADD KEY `cat_id` (`cat_id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`reg_id`),
  ADD UNIQUE KEY `nic` (`nic`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`st_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `dep_id` (`dep_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `dep_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `reg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `st_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`dep_id`) REFERENCES `department` (`dep_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `events_ibfk_2` FOREIGN KEY (`cat_id`) REFERENCES `category` (`cat_id`) ON DELETE SET NULL;

--
-- Constraints for table `student`
--
ALTER TABLE `student`
  ADD CONSTRAINT `student_ibfk_1` FOREIGN KEY (`dep_id`) REFERENCES `department` (`dep_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
