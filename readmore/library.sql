-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 24, 2025 at 08:02 AM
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
-- Database: `library`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_book`
--

DROP TABLE IF EXISTS `add_book`;
CREATE TABLE IF NOT EXISTS `add_book` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `author` varchar(255) DEFAULT NULL,
  `price` int DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `publication` varchar(255) DEFAULT NULL,
  `details` text,
  `image` blob,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `add_book`
--

INSERT INTO `add_book` (`id`, `name`, `author`, `price`, `category`, `publication`, `details`, `image`) VALUES
(16, 'Tagged for Life: Will you be my wife?', ' Aditya Nighhot', 240, 'english', 'Penguin Random House', 'Romantic, Love story', 0x696d6167652f313735383639373338395f72312e6a7067),
(17, ' The Boy with a Broken Heart', ' Durjoy Datta', 340, 'english', 'Penguin Random House', 'Broken boy story, Romantic, Love story', 0x696d6167652f313735383639373436385f72332e706e67),
(18, 'Un Me...it\\\'s Complicated', ' Dr. Aditya R. Nighhot', 220, 'english', 'Fingerprint! Publishing', ' Love story, Romantic', 0x696d6167652f313735383639373534325f722e6a7067),
(19, ' The Alchemist (A Graphic Novel)', 'Paulo Coelho', 300, 'english', 'K-Books', 'Graphic novel, Fantasy fiction', 0x696d6167652f313735383639373730365f72342e6a7067),
(20, ' Jane Eyre (Illustrated Classics)', ' Charlotte Brontë', 150, 'english', 'Penguin Random House', 'Classic fiction, Illustrated, Romance', 0x696d6167652f313735383639373830365f72352e706e67),
(21, ' Until Love Sets Us Apart', 'Dr. Aditya R. Nighhot', 230, 'english', 'Fingerprint! Publishing', 'Love story, Romantic', 0x696d6167652f313735383639373930315f72322e6a7067),
(22, 'Adhor Nagara Vage (Part-1)', 'Mohanlal Agrawal', 350, 'Gujrati', 'Aghor Prakashan', 'Spiritual and mysterious tale', 0x696d6167652f313735383639383533375f67312e6a7067),
(23, ' Adhor Nagara Vage (Part-2)', ' Mohanlal Agrawal', 350, 'Gujrati', 'Aghor Prakashan', ' Spiritual and mysterious tale', 0x696d6167652f313735383639383631365f672e6a7067),
(24, ' Ek Sanjni Mulakat', ' Chandrakant Bakshi', 200, 'Gujrati', ' Navbharat Sahitya Mandir', ' Novel, Romantic', 0x696d6167652f313735383639383731335f67322e706e67),
(25, 'Manvini Bhavai', 'Pannalal Patel', 250, 'Gujrati', 'Sadhana Prakashan', ' Social novel, Classic', 0x696d6167652f313735383639383831315f67332e706e67),
(26, 'Krishnayan', 'Kagel D. Vaidya', 400, 'Gujrati', 'Pravin publication', 'Spiritual, Religious', 0x696d6167652f313735383639383838395f67342e706e67),
(27, ' Gauri Dhire Chalo', ' Vaidya Mohanlal Chunilal Dhami', 280, 'Gujrati', 'Gujarat sahitya Academy', ' Historical, Romantic tale', 0x696d6167652f313735383639383938335f67352e706e67),
(28, 'Gunahon Ka Devta', ' Dharamvir Bharati', 250, 'Hindi', 'Navbharat', 'Classic novel, a tragic love story', 0x696d6167652f313735383730303138345f682e706e67),
(29, ' Safar Ke Beech', ' Deepti Kulshreshtha', 180, 'Hindi', 'Vani Prakashan', ' Collection of short stories', 0x696d6167652f313735383730303236375f68312e706e67),
(30, ': Tera Naam Ishq', ' Ajay Singh Rana', 270, 'Hindi', ' Samyik Prakashan', ' A love story', 0x696d6167652f313735383730303334335f68322e706e67),
(31, ' Godan', ' Premchand', 220, 'Hindi', 'Gujarat sahitya Academy', 'A social realist novel', 0x696d6167652f313735383730303433305f68332e706e67),
(32, ' Adhure Se Poore', ' Ravi Mishra', 240, 'Hindi', 'Navbharat', 'Based on love and life', 0x696d6167652f313735383730303439375f68342e706e67),
(33, 'Mere Papa Ki Love Story', ' Raju Vyankat Swami', 260, 'Hindi', ' Navbharat Sahitya Mandir', ' A love story', 0x696d6167652f313735383730303536345f68352e706e67);

-- --------------------------------------------------------

--
-- Table structure for table `add_category`
--

DROP TABLE IF EXISTS `add_category`;
CREATE TABLE IF NOT EXISTS `add_category` (
  `category` varchar(200) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `add_category`
--

INSERT INTO `add_category` (`category`) VALUES
('Hindi'),
('English'),
('Gujrati');

-- --------------------------------------------------------

--
-- Table structure for table `add_publication`
--

DROP TABLE IF EXISTS `add_publication`;
CREATE TABLE IF NOT EXISTS `add_publication` (
  `publication` varchar(200) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `add_publication`
--

INSERT INTO `add_publication` (`publication`) VALUES
('Navbharat'),
('Penguin Random House'),
('R.R. sheath company'),
('Arunodaya Publication'),
('K-Books'),
('Shree Sarda Book-House'),
('Gujarat sahitya Academy'),
('Pravin publication'),
('Fingerprint! Publishing'),
('Aghor Prakashan'),
(' Navbharat Sahitya Mandir'),
('Sadhana Prakashan'),
('Vani Prakashan'),
(' Samyik Prakashan');

-- --------------------------------------------------------

--
-- Table structure for table `book_issue`
--

DROP TABLE IF EXISTS `book_issue`;
CREATE TABLE IF NOT EXISTS `book_issue` (
  `id` int NOT NULL AUTO_INCREMENT,
  `book_id` int NOT NULL,
  `student_id` int NOT NULL,
  `issue_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `is_returned` tinyint(1) DEFAULT '0',
  `actual_return_date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `book_issue`
--

INSERT INTO `book_issue` (`id`, `book_id`, `student_id`, `issue_date`, `return_date`, `is_returned`, `actual_return_date`) VALUES
(4, 5, 3, '2025-06-30', '2025-07-15', 1, '2025-07-02'),
(3, 4, 3, '2025-06-30', '2025-07-15', 1, '2025-06-30'),
(5, 4, 3, '2025-07-02', '2025-07-17', 1, '2025-07-02'),
(6, 4, 3, '2025-07-03', '2025-07-31', 1, '2025-07-03'),
(7, 5, 3, '2025-07-29', '2025-08-13', 1, '2025-08-27'),
(8, 19, 3, '2025-09-24', '2025-10-09', 0, NULL),
(9, 30, 3, '2025-09-24', '2025-10-09', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `librarians`
--

DROP TABLE IF EXISTS `librarians`;
CREATE TABLE IF NOT EXISTS `librarians` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `password` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;

--
-- Dumping data for table `librarians`
--

INSERT INTO `librarians` (`id`, `name`, `password`) VALUES
(2, 'lisa', '0707'),
(3, 'hetu', '2211');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
CREATE TABLE IF NOT EXISTS `students` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `standard` varchar(50) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`email`),
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `standard`, `gender`, `phone`, `email`, `password`) VALUES
(3, 'AAYUSHI', 'TY-BCA', 'Female', '7069199456', 'a123@gmail.com', 'a123'),
(4, 'PRIYA', 'FY-BCA', 'Female', '8765432109', 'priya@gmail.com', 'p123'),
(5, 'SIMRAN', 'TY-BCA', 'Female', '6543210987', 'simran@gmail.com', 's123');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
