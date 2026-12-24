-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql-javadzademahammad.alwaysdata.net
-- Generation Time: Dec 24, 2026 at 05:59 PM
-- Server version: 10.11.20-MariaDB
-- PHP Version: 8.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `javadzademahammad_hwp`
--

-- --------------------------------------------------------

--
-- Table structure for table `CATEGORIES`
--

CREATE TABLE `CATEGORIES` (
  `idCategory` int(11) NOT NULL,
  `category` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `CATEGORIES`
--

INSERT INTO `CATEGORIES` (`idCategory`, `category`) VALUES
(1, 'Study'),
(2, 'Work'),
(3, 'Personal'),
(4, 'Health'),
(5, 'Leisure');

-- --------------------------------------------------------

--
-- Table structure for table `DIFFICULTIES`
--

CREATE TABLE `DIFFICULTIES` (
  `idDifficulty` int(11) NOT NULL,
  `difficulty` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `DIFFICULTIES`
--

INSERT INTO `DIFFICULTIES` (`idDifficulty`, `difficulty`) VALUES
(1, 'Easy'),
(2, 'Medium'),
(3, 'Hard');

-- --------------------------------------------------------

--
-- Table structure for table `PRIORITIES`
--

CREATE TABLE `PRIORITIES` (
  `idPriority` int(11) NOT NULL,
  `priority` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `PRIORITIES`
--

INSERT INTO `PRIORITIES` (`idPriority`, `priority`) VALUES
(1, 'Very Important'),
(2, 'Important'),
(3, 'Necessary'),
(4, 'Not Important'),
(5, 'Optional');

-- --------------------------------------------------------

--
-- Table structure for table `STATUSES`
--

CREATE TABLE `STATUSES` (
  `idStatus` int(11) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `STATUSES`
--

INSERT INTO `STATUSES` (`idStatus`, `status`) VALUES
(1, 'Pending'),
(2, 'In Progress'),
(3, 'Completed'),
(4, 'Cancelled');

-- --------------------------------------------------------

--
-- Table structure for table `TAGS`
--

CREATE TABLE `TAGS` (
  `idTag` int(11) NOT NULL,
  `label` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `TAGS`
--

INSERT INTO `TAGS` (`idTag`, `label`) VALUES
(1, 'Urgent'),
(2, 'Long-term'),
(3, 'Quick'),
(4, 'Group'),
(5, 'Solo');

-- --------------------------------------------------------

--
-- Table structure for table `TASKS`
--

CREATE TABLE `TASKS` (
  `idTask` int(11) NOT NULL,
  `taskName` varchar(50) NOT NULL,
  `taskDescription` text DEFAULT NULL,
  `startDate` date NOT NULL,
  `endDate` date DEFAULT NULL,
  `idUser` int(11) NOT NULL,
  `idStatus` int(11) NOT NULL,
  `idDifficulty` int(11) NOT NULL,
  `idPriority` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `TASKS`
--

INSERT INTO `TASKS` (`idTask`, `taskName`, `taskDescription`, `startDate`, `endDate`, `idUser`, `idStatus`, `idDifficulty`, `idPriority`) VALUES
(1, 'Math Homework', 'Complete integration exercises', '2025-04-01', '2025-04-10', 1, 2, 3, 1),
(2, 'Database Project', '', '2025-04-05', '2025-05-01', 1, 2, 3, 1),
(3, 'Gym Session', 'Workout for 1 hour', '2025-04-03', '2025-04-03', 2, 3, 1, 4),
(4, 'Read Book', 'Read 50 pages of any book', '2025-04-02', '2025-04-15', 3, 1, 1, 3),
(5, 'Team Meeting', 'Discuss progress', '2025-04-07', '2025-04-07', 2, 4, 2, 2),
(6, 'Frontend Review', 'Fix UI bugs and responsive design', '2025-04-08', '2025-04-12', 1, 3, 2, 2),
(7, 'Doctor Visit', 'Routine check-up for braces', '2025-04-09', '2025-04-09', 3, 4, 1, 2),
(11, 'Test HWP Task', 'Testing categories and tags', '2026-12-18', NULL, 1, 1, 2, 3),
(12, 'Test HWP Task', 'Testing categories and tags', '2026-12-18', NULL, 1, 1, 2, 3),
(13, 'Test HWP Task', 'Testing categories and tags', '2026-12-18', NULL, 1, 1, 2, 3),
(14, 'Test HWP Task', 'Testing categories and tags', '2026-12-18', NULL, 1, 1, 2, 3),
(15, 'Test HWP Task', 'Testing categories and tags', '2026-12-18', NULL, 1, 2, 2, 3),
(16, 'Test HWP Task', 'Testing categories and tags', '2026-12-18', NULL, 1, 3, 2, 3);

-- --------------------------------------------------------

--
-- Table structure for table `TO_ASSOCIATE`
--

CREATE TABLE `TO_ASSOCIATE` (
  `addedDate` date NOT NULL,
  `idTask` int(11) NOT NULL,
  `idTag` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `TO_ASSOCIATE`
--

INSERT INTO `TO_ASSOCIATE` (`addedDate`, `idTask`, `idTag`) VALUES
('2025-04-01', 1, 1),
('2025-04-01', 1, 3),
('2025-04-05', 2, 1),
('2025-04-05', 2, 4),
('2025-04-03', 3, 3),
('2025-04-02', 4, 2),
('2025-04-07', 5, 4),
('2025-04-08', 6, 5),
('2026-12-18', 11, 1),
('2026-12-18', 11, 3),
('2026-12-18', 12, 1),
('2026-12-18', 12, 3),
('2026-12-18', 13, 1),
('2026-12-18', 13, 3),
('2026-12-18', 14, 1),
('2026-12-18', 14, 3),
('2026-12-18', 15, 1),
('2026-12-18', 15, 3),
('2026-12-18', 16, 1),
('2026-12-18', 16, 3);

-- --------------------------------------------------------

--
-- Table structure for table `TO_CONTAIN`
--

CREATE TABLE `TO_CONTAIN` (
  `idTask` int(11) NOT NULL,
  `idCategory` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `TO_CONTAIN`
--

INSERT INTO `TO_CONTAIN` (`idTask`, `idCategory`) VALUES
(1, 1),
(1, 3),
(2, 1),
(2, 2),
(3, 4),
(4, 5),
(5, 2),
(6, 2),
(7, 4),
(11, 1),
(11, 2),
(12, 1),
(12, 2),
(13, 1),
(13, 2),
(14, 1),
(14, 2),
(15, 1),
(15, 2),
(16, 1),
(16, 2);

-- --------------------------------------------------------

--
-- Table structure for table `USERS`
--

CREATE TABLE `USERS` (
  `idUser` int(11) NOT NULL,
  `firstName` varchar(50) NOT NULL,
  `lastName` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `registrationDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `USERS`
--

INSERT INTO `USERS` (`idUser`, `firstName`, `lastName`, `email`, `registrationDate`) VALUES
(1, 'Mahammad', 'Javadzade', 'm.javadzade@ufaz.az', '2025-01-10'),
(2, 'Sergen', 'Yalcin', 'sergen.yalcin@bjk.tr', '2025-02-15'),
(3, 'Quaresma', 'Ricardo', 'r.quaresma7@gmail.com', '2025-03-01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `CATEGORIES`
--
ALTER TABLE `CATEGORIES`
  ADD PRIMARY KEY (`idCategory`);

--
-- Indexes for table `DIFFICULTIES`
--
ALTER TABLE `DIFFICULTIES`
  ADD PRIMARY KEY (`idDifficulty`);

--
-- Indexes for table `PRIORITIES`
--
ALTER TABLE `PRIORITIES`
  ADD PRIMARY KEY (`idPriority`);

--
-- Indexes for table `STATUSES`
--
ALTER TABLE `STATUSES`
  ADD PRIMARY KEY (`idStatus`);

--
-- Indexes for table `TAGS`
--
ALTER TABLE `TAGS`
  ADD PRIMARY KEY (`idTag`);

--
-- Indexes for table `TASKS`
--
ALTER TABLE `TASKS`
  ADD PRIMARY KEY (`idTask`),
  ADD KEY `idUser` (`idUser`),
  ADD KEY `idStatus` (`idStatus`),
  ADD KEY `idDifficulty` (`idDifficulty`),
  ADD KEY `idPriority` (`idPriority`);

--
-- Indexes for table `TO_ASSOCIATE`
--
ALTER TABLE `TO_ASSOCIATE`
  ADD PRIMARY KEY (`idTask`,`idTag`),
  ADD UNIQUE KEY `idTask` (`idTask`,`idTag`),
  ADD KEY `idTag` (`idTag`);

--
-- Indexes for table `TO_CONTAIN`
--
ALTER TABLE `TO_CONTAIN`
  ADD PRIMARY KEY (`idTask`,`idCategory`),
  ADD UNIQUE KEY `idTask` (`idTask`,`idCategory`),
  ADD KEY `idCategory` (`idCategory`);

--
-- Indexes for table `USERS`
--
ALTER TABLE `USERS`
  ADD PRIMARY KEY (`idUser`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `TASKS`
--
ALTER TABLE `TASKS`
  MODIFY `idTask` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `TASKS`
--
ALTER TABLE `TASKS`
  ADD CONSTRAINT `TASKS_ibfk_1` FOREIGN KEY (`idUser`) REFERENCES `USERS` (`idUser`),
  ADD CONSTRAINT `TASKS_ibfk_2` FOREIGN KEY (`idStatus`) REFERENCES `STATUSES` (`idStatus`),
  ADD CONSTRAINT `TASKS_ibfk_3` FOREIGN KEY (`idDifficulty`) REFERENCES `DIFFICULTIES` (`idDifficulty`),
  ADD CONSTRAINT `TASKS_ibfk_4` FOREIGN KEY (`idPriority`) REFERENCES `PRIORITIES` (`idPriority`);

--
-- Constraints for table `TO_ASSOCIATE`
--
ALTER TABLE `TO_ASSOCIATE`
  ADD CONSTRAINT `TO_ASSOCIATE_ibfk_1` FOREIGN KEY (`idTask`) REFERENCES `TASKS` (`idTask`),
  ADD CONSTRAINT `TO_ASSOCIATE_ibfk_2` FOREIGN KEY (`idTag`) REFERENCES `TAGS` (`idTag`);

--
-- Constraints for table `TO_CONTAIN`
--
ALTER TABLE `TO_CONTAIN`
  ADD CONSTRAINT `TO_CONTAIN_ibfk_1` FOREIGN KEY (`idTask`) REFERENCES `TASKS` (`idTask`),
  ADD CONSTRAINT `TO_CONTAIN_ibfk_2` FOREIGN KEY (`idCategory`) REFERENCES `CATEGORIES` (`idCategory`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
