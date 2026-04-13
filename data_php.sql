-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 13, 2026 at 08:16 AM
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
-- Database: `data_php`
--

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `book_id` int(11) DEFAULT NULL,
  `book_title` varchar(50) DEFAULT NULL,
  `author_name` varchar(50) DEFAULT NULL,
  `genre` varchar(50) DEFAULT NULL,
  `available_copies` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`book_id`, `book_title`, `author_name`, `genre`, `available_copies`) VALUES
(1, 'i will survive', 'sunil robert', 'motivational', 4),
(NULL, NULL, NULL, 'motivational', NULL),
(3, 'money', 'dan', 'educational', 6),
(4, 'hello', 'hen', 'sports', 5),
(3, 'fgh', 'fghj', 'fghjm', 4);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `name` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`name`, `username`, `email`, `password`, `phone`) VALUES
('Tom', 'Tom', 'tom@gmail.com', '$2y$10$qdsxpxoN9M0xpFSBLFm/6ugOXyNfPKfxLFDZlAXH4/1hPtz/VxX9G', 2147483647),
('Jerry', 'Jerry', 'jerry@gmail.com', '$2y$10$lY/cs30gvu2fd/KZFtSeUekO1/5EsdyhA7SxQB7Rc5itm71jVJ/O6', 2147483647),
('peter', 'peter', 'peter@gmail.com', '$2y$10$q3HvexuY6uYH.rWqdZE4ueLxbW8zqu2nCrlWaF50U0qxkdApErye2', 2147483647),
('bean', 'bean', 'bean@gmail.com', '$2y$10$Fo9xyFkoQuFhVg1GPUMHguOgflVqpXq/FRclS984KtPla1g9G82Q.', 234567345),
('yash', 'yash', 'yash@gmail.com', '$2y$10$jCOSImXL79xPEipLg.4OX.3XlaA52PJfsoOiaMmF2MA0kuKtbtbPu', 23456754);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
