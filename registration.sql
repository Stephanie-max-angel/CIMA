-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 30, 2025 at 03:04 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `registration`
--

-- --------------------------------------------------------

--
-- Table structure for table `sign_in`
--

DROP TABLE IF EXISTS `sign_in`;
CREATE TABLE IF NOT EXISTS `sign_in` (
  `id` int NOT NULL AUTO_INCREMENT,
  `signin_username` varchar(20) NOT NULL,
  `signin_email` varchar(40) NOT NULL,
  `signin_password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `signin_email` (`signin_email`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sign_in`
--

INSERT INTO `sign_in` (`id`, `signin_username`, `signin_email`, `signin_password`) VALUES
(1, 'steph', 'stephanieedeigba@gmail.com', ''),
(11, 'Omome', 'omo@gmail.com', '$2y$10$pG22vAKJ0E2gpLRkwHKJhOTuuS9ANnlLEbtaK4iklxcvDg3m9iOQy'),
(12, 'grace', 'grace@gmail.com', '$2y$10$MPv49tW.y7QrtpQq2vIZK.wIRnp9gCx6Z4kykayVWKzWMR4hWw0/C');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
