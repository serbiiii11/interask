-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 04, 2025 at 05:15 AM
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
-- Database: `sadproj`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `document_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `parent_comment_id` int(11) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `is_reupload_comment` tinyint(1) DEFAULT 0,
  `is_revision` tinyint(1) DEFAULT 0,
  `is_chosen` tinyint(1) DEFAULT 0,
  `comment_type` enum('regular','revision','reply') DEFAULT 'regular',
  `is_educator_upload` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `document_id`, `user_id`, `comment`, `parent_id`, `created_at`, `parent_comment_id`, `file_path`, `is_reupload_comment`, `is_revision`, `is_chosen`, `comment_type`, `is_educator_upload`) VALUES
(2, 21, 9, 'hello', NULL, '2025-03-21 08:27:30', NULL, NULL, 0, 0, 0, 'regular', 0),
(5, 21, 9, 'hello', NULL, '2025-03-21 08:28:16', NULL, NULL, 0, 0, 0, 'regular', 0),
(6, 21, 9, 'hello', NULL, '2025-03-21 08:29:16', NULL, NULL, 0, 0, 0, 'regular', 0),
(7, 25, 9, 'nigga', NULL, '2025-03-21 08:31:58', NULL, NULL, 0, 0, 0, 'regular', 0),
(9, 25, 9, 'nigga', NULL, '2025-03-21 08:32:41', NULL, NULL, 0, 0, 0, 'regular', 0),
(10, 25, 9, 'nigga', NULL, '2025-03-21 08:33:32', NULL, NULL, 0, 0, 0, 'regular', 0),
(11, 25, 9, 'dahahha', NULL, '2025-03-21 08:33:38', 10, NULL, 0, 0, 0, 'regular', 0),
(12, 25, 9, 'dahahha', NULL, '2025-03-21 08:33:59', 10, NULL, 0, 0, 0, 'regular', 0),
(13, 26, 9, 'dasdasd', NULL, '2025-03-21 08:34:07', NULL, NULL, 0, 0, 0, 'regular', 0),
(18, 26, 9, 'afnafas', NULL, '2025-03-21 08:35:22', NULL, NULL, 0, 0, 0, 'regular', 0),
(20, 26, 9, 'here is the revised file', NULL, '2025-03-21 08:41:09', NULL, 'uploads/67dd26254b448_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(22, 41, 11, 'Hehe', NULL, '2025-03-22 07:49:15', NULL, 'uploads/67de6b7b7fd01_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(23, 41, 11, 'Hehe', NULL, '2025-03-22 08:01:22', NULL, 'uploads/67de6e52d6c2b_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(24, 42, 11, 'taakshda', NULL, '2025-03-22 08:01:40', NULL, 'uploads/67de6e647dee7_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(25, 42, 11, 'taakshda', NULL, '2025-03-22 08:03:26', NULL, 'uploads/67de6ece5e4f0_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(26, 42, 11, 'taakshda', NULL, '2025-03-22 08:03:34', NULL, 'uploads/67de6ed645881_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(27, 46, 11, 'here', NULL, '2025-03-22 10:48:08', NULL, 'uploads/67de956878045_accounts.txt', 0, 1, 0, 'regular', 0),
(28, 46, 11, 'here', NULL, '2025-03-22 10:48:08', NULL, 'uploads/67de95687914a_accounts.txt', 0, 1, 0, 'regular', 0),
(29, 46, 11, 'here', NULL, '2025-03-22 10:48:37', NULL, 'uploads/67de958569f69_accounts.txt', 0, 1, 0, 'regular', 0),
(30, 46, 11, 'here', NULL, '2025-03-22 10:48:37', NULL, 'uploads/67de95856b0b9_accounts.txt', 0, 1, 0, 'regular', 0),
(31, 48, 11, 'Ito po', NULL, '2025-03-22 10:49:21', NULL, 'uploads/67de95b15c211_Revised_Copy of Documentation_Grp.10 (1).pdf', 0, 1, 0, 'regular', 0),
(32, 48, 11, 'Ito po', NULL, '2025-03-22 10:49:21', NULL, 'uploads/67de95b15f272_Revised_Copy of Documentation_Grp.10 (1).pdf', 0, 1, 0, 'regular', 0),
(33, 49, 11, 'HEH', NULL, '2025-03-22 11:02:25', NULL, 'uploads/67de98c19ebc3_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(34, 49, 11, 'HEH', NULL, '2025-03-22 11:02:25', NULL, 'uploads/67de98c19fd25_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 1, 1, 0, 'regular', 0),
(35, 50, 11, 'HEHE', NULL, '2025-03-22 11:07:59', NULL, 'uploads/67de9a0fa3b65_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(36, 50, 11, 'HEHE', NULL, '2025-03-22 11:07:59', NULL, 'uploads/67de9a0fa4c5f_67dd1b017950a_LETTER (1).pdf', 1, 1, 0, 'regular', 0),
(37, 51, 11, 'KJFKJS', NULL, '2025-03-22 11:14:56', NULL, 'uploads/67de9bb04cad5_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(38, 51, 11, 'KJFKJS', NULL, '2025-03-22 11:14:56', NULL, 'uploads/67de9bb04dc22_67dd1b017950a_LETTER (1).pdf', 1, 1, 0, 'regular', 0),
(39, 52, 11, 'yehboi', NULL, '2025-03-22 11:21:07', NULL, 'uploads/67de9d239bfb4_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(40, 52, 11, 'yehboi', NULL, '2025-03-22 11:21:07', NULL, 'uploads/67de9d239d22c_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 1, 1, 0, 'regular', 0),
(41, 53, 11, 'dasa', NULL, '2025-03-22 11:21:46', NULL, 'uploads/67de9d4ac4a1e_PAYMENT.txt', 0, 1, 0, 'regular', 0),
(42, 53, 11, 'dasa', NULL, '2025-03-22 11:21:46', NULL, 'uploads/67de9d4ac5ab1_PAYMENT.txt', 1, 1, 0, 'regular', 0),
(43, 53, 11, 'dasa', NULL, '2025-03-22 11:30:53', NULL, 'uploads/67de9f6d7be6b_PAYMENT.txt', 0, 1, 0, 'regular', 0),
(44, 53, 11, 'dasa', NULL, '2025-03-22 11:30:53', NULL, 'uploads/67de9f6d7cfa6_PAYMENT.txt', 1, 1, 0, 'regular', 0),
(45, 54, 11, 'I have uploaded the file :)', NULL, '2025-03-22 11:34:18', NULL, 'uploads/67dea03a1a7a9_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(46, 54, 11, 'I have uploaded the file :)', NULL, '2025-03-22 11:34:18', NULL, 'uploads/67dea03a1b646_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 1, 1, 0, 'regular', 0),
(47, 54, 13, 'HEHE', NULL, '2025-03-22 12:08:49', NULL, NULL, 0, 0, 0, 'regular', 0),
(48, 54, 13, 'ASDA', NULL, '2025-03-22 12:09:13', NULL, NULL, 0, 0, 0, 'regular', 0),
(49, 55, 11, 'EHUAI', NULL, '2025-03-22 12:19:25', NULL, 'uploads/67deaacd9cc73_Revised_Copy of Documentation_Grp.10 (1).pdf', 0, 1, 0, 'regular', 0),
(50, 55, 11, 'EHUAI', NULL, '2025-03-22 12:19:25', NULL, 'uploads/67deaacda0586_Revised_Copy of Documentation_Grp.10 (1).pdf', 1, 1, 0, 'regular', 0),
(51, 55, 13, 'LOVE', NULL, '2025-03-22 12:19:47', NULL, NULL, 0, 0, 0, 'regular', 0),
(52, 55, 13, 'ASDA', NULL, '2025-03-22 12:31:07', NULL, NULL, 0, 0, 0, 'regular', 0),
(53, 55, 13, 'ASDA', NULL, '2025-03-22 12:39:17', NULL, NULL, 0, 0, 0, 'regular', 0),
(54, 57, 11, 'ADASD', NULL, '2025-03-22 13:02:26', NULL, 'uploads/67deb4e2c2058_Revised_Copy of Documentation_Grp.10 (1).pdf', 0, 1, 0, 'regular', 0),
(55, 57, 11, 'ADASD', NULL, '2025-03-22 13:02:26', NULL, 'uploads/67deb4e2c2783_Revised_Copy of Documentation_Grp.10 (1).pdf', 1, 1, 0, 'regular', 0),
(56, 57, 13, 'MWEHE', NULL, '2025-03-22 13:03:18', NULL, NULL, 0, 0, 0, 'regular', 0),
(57, 57, 13, 'adad', NULL, '2025-03-22 13:16:32', NULL, NULL, 0, 0, 0, 'regular', 0),
(58, 57, 13, 'adad', NULL, '2025-03-22 13:40:12', NULL, NULL, 0, 0, 0, 'regular', 0),
(59, 57, 13, 'andamsd', NULL, '2025-03-22 13:40:27', NULL, NULL, 0, 0, 0, 'regular', 0),
(61, 58, 11, 'hey', NULL, '2025-03-22 16:01:27', NULL, 'uploads/67deded76a240_accounts.txt', 0, 1, 0, 'regular', 0),
(62, 58, 11, 'hey', NULL, '2025-03-22 16:01:27', NULL, 'uploads/67deded76ad41_accounts.txt', 1, 1, 0, 'regular', 0),
(63, 58, 13, 'thanks', NULL, '2025-03-22 16:01:46', NULL, NULL, 0, 0, 0, 'regular', 0),
(64, 58, 13, 'DADA', NULL, '2025-03-22 16:15:14', NULL, NULL, 0, 0, 0, 'regular', 0),
(65, 58, 13, 'ang galiong mo bossing', NULL, '2025-03-22 16:32:43', NULL, NULL, 0, 0, 0, 'regular', 0),
(66, 58, 13, '12345', NULL, '2025-03-22 16:40:46', NULL, NULL, 0, 0, 0, 'regular', 0),
(67, 58, 13, 'ang galiong mo bossing', NULL, '2025-03-22 16:46:02', NULL, NULL, 0, 0, 0, 'regular', 0),
(68, 58, 13, 'ang galiong mo bossing', NULL, '2025-03-22 16:46:09', NULL, NULL, 0, 0, 0, 'regular', 0),
(69, 58, 13, '12313123131313131313', NULL, '2025-03-22 16:49:48', NULL, NULL, 0, 0, 0, 'regular', 0),
(70, 58, 13, '1231', NULL, '2025-03-22 16:54:44', NULL, NULL, 0, 0, 0, 'regular', 0),
(71, 58, 13, '1231', NULL, '2025-03-22 17:14:03', NULL, NULL, 0, 0, 0, 'regular', 0),
(72, 58, 13, 'asdasd', NULL, '2025-03-22 17:14:11', NULL, NULL, 0, 0, 0, 'regular', 0),
(73, 58, 13, 'asda', NULL, '2025-03-22 18:30:07', NULL, NULL, 0, 0, 0, 'regular', 0),
(74, 58, 13, 'asda', NULL, '2025-03-22 18:38:48', NULL, NULL, 0, 0, 0, 'regular', 0),
(75, 59, 11, 'ASDA', NULL, '2025-03-22 18:40:22', NULL, 'uploads/67df0416bec52_accounts.txt', 0, 1, 0, 'regular', 0),
(76, 59, 11, 'ASDA', NULL, '2025-03-22 18:40:22', NULL, 'uploads/67df0416bf58a_accounts.txt', 1, 1, 0, 'regular', 0),
(77, 59, 13, 'ADAAACA', NULL, '2025-03-22 18:40:40', NULL, NULL, 0, 0, 0, 'regular', 0),
(78, 68, 15, 'jhbjh', NULL, '2025-03-23 12:20:47', NULL, 'uploads/67dffc9fc88ee_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(79, 68, 15, 'jhbjh', NULL, '2025-03-23 12:33:31', NULL, 'uploads/67dfff9b44eac_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(80, 20, 15, 'asdas', NULL, '2025-03-23 12:35:36', NULL, NULL, 0, 0, 0, 'regular', 0),
(81, 20, 15, 'asdas', NULL, '2025-03-23 12:35:36', NULL, NULL, 1, 0, 0, 'regular', 0),
(82, 69, 15, 'asd', NULL, '2025-03-23 12:57:29', NULL, 'uploads/67e0053919fa6_cod.txt', 0, 1, 0, 'regular', 0),
(83, 69, 15, 'asd', NULL, '2025-03-23 12:57:29', NULL, 'uploads/67e005391c521_cod.txt', 1, 1, 0, 'regular', 0),
(84, 69, 15, 'asd', NULL, '2025-03-23 13:02:22', NULL, 'uploads/67e0065e1d2e9_cod.txt', 0, 1, 0, 'regular', 0),
(85, 69, 15, 'asd', NULL, '2025-03-23 13:02:22', NULL, 'uploads/67e0065e1de77_cod.txt', 1, 1, 0, 'regular', 0),
(86, 70, 15, 'asd', NULL, '2025-03-23 13:03:06', NULL, 'uploads/67e0068ac26b8_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(87, 70, 15, 'asd', NULL, '2025-03-23 13:03:06', NULL, 'uploads/67e0068ac50b1_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 1, 1, 0, 'regular', 0),
(88, 74, 15, 'AD', NULL, '2025-03-23 14:14:27', NULL, 'uploads/67e01743885bf_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(89, 74, 15, 'AD', NULL, '2025-03-23 14:14:27', NULL, 'uploads/67e017438c109_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 1, 1, 0, 'regular', 0),
(90, 74, 15, 'SDASD', NULL, '2025-03-23 14:14:59', NULL, 'uploads/67e017638d8fa_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(91, 74, 15, 'SDASD', NULL, '2025-03-23 14:14:59', NULL, 'uploads/67e0176390c18_LETTER (1).pdf', 1, 1, 0, 'regular', 0),
(92, 75, 15, 'asda', NULL, '2025-03-23 14:19:37', NULL, 'uploads/67e018797f5e0_LETTER.pdf', 0, 1, 0, 'regular', 0),
(93, 75, 15, 'asda', NULL, '2025-03-23 14:19:37', NULL, 'uploads/67e018797fe5e_LETTER.pdf', 1, 1, 0, 'regular', 0),
(94, 76, 15, 'ada', NULL, '2025-03-23 14:40:05', NULL, 'uploads/67e01d453c0cd_accounts.txt', 0, 1, 0, 'regular', 0),
(95, 76, 15, 'ada', NULL, '2025-03-23 14:40:05', NULL, 'uploads/67e01d453cbc6_accounts.txt', 1, 1, 0, 'regular', 0),
(96, 76, 15, 'ada', NULL, '2025-03-23 14:42:42', NULL, 'uploads/67e01de28555b_accounts.txt', 0, 1, 0, 'regular', 0),
(97, 76, 15, 'ada', NULL, '2025-03-23 14:42:42', NULL, 'uploads/67e01de28613c_accounts.txt', 0, 1, 0, 'regular', 0),
(98, 77, 15, 'asd', NULL, '2025-03-24 02:28:47', NULL, NULL, 0, 0, 0, 'regular', 0),
(99, 77, 15, 'asd', NULL, '2025-03-24 02:28:47', NULL, NULL, 0, 0, 0, 'regular', 0),
(100, 77, 15, '', NULL, '2025-03-24 02:29:25', NULL, 'uploads/67e0c3856eae5_cod.txt', 0, 1, 0, 'regular', 0),
(101, 78, 15, 'asd', NULL, '2025-03-24 02:30:03', NULL, 'uploads/67e0c3ab049d5_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(102, 78, 15, 'asd', NULL, '2025-03-24 02:30:03', NULL, 'uploads/67e0c3ab05045_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(103, 79, 15, 'asd', NULL, '2025-03-24 02:32:05', NULL, 'uploads/67e0c425bb7d9_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(104, 79, 15, 'asd', NULL, '2025-03-24 02:32:05', NULL, 'uploads/67e0c425bc290_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 1, 1, 0, 'regular', 0),
(105, 81, 15, 'asd', NULL, '2025-03-24 02:47:08', NULL, 'uploads/67e0c7aca52d5_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(106, 81, 15, 'asd', NULL, '2025-03-24 02:47:08', NULL, 'uploads/67e0c7aca8b80_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(107, 80, 15, 'sdf', NULL, '2025-03-24 02:47:49', NULL, 'uploads/67e0c7d59ca72_CODE.txt', 0, 1, 0, 'regular', 0),
(108, 80, 15, 'sdf', NULL, '2025-03-24 02:47:49', NULL, 'uploads/67e0c7d59d7a2_CODE.txt', 0, 1, 0, 'regular', 0),
(109, 82, 15, 'asd', NULL, '2025-03-24 03:05:21', NULL, 'uploads/67e0cbf17642c_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(110, 82, 15, 'asd', NULL, '2025-03-24 03:05:21', NULL, 'uploads/67e0cbf176e79_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(111, 83, 15, 'as', NULL, '2025-03-24 03:28:37', NULL, 'uploads/67e0d1659c0e8_PAYMENT.txt', 0, 1, 0, 'regular', 0),
(112, 83, 15, 'as', NULL, '2025-03-24 03:28:37', NULL, 'uploads/67e0d1659ea7a_PAYMENT.txt', 0, 1, 0, 'regular', 0),
(113, 84, 15, 'asd', NULL, '2025-03-24 03:32:04', NULL, 'uploads/67e0d234c2d1e_CODE.txt', 0, 1, 0, 'regular', 0),
(114, 84, 15, 'asd', NULL, '2025-03-24 03:32:04', NULL, 'uploads/67e0d234c38e9_CODE.txt', 0, 1, 0, 'regular', 0),
(115, 85, 15, 'as', NULL, '2025-03-24 04:07:33', NULL, 'uploads/67e0da85b00f8_LETTER.pdf', 0, 1, 0, 'regular', 0),
(116, 85, 15, 'as', NULL, '2025-03-24 04:07:33', NULL, 'uploads/67e0da85b09f4_LETTER.pdf', 0, 1, 0, 'regular', 0),
(117, 86, 15, 'niga', NULL, '2025-03-24 04:16:05', NULL, 'uploads/67e0dc855a611_deepseek.txt', 0, 1, 0, 'regular', 0),
(118, 86, 15, 'niga', NULL, '2025-03-24 04:16:05', NULL, 'uploads/67e0dc855b195_deepseek.txt', 0, 1, 0, 'regular', 0),
(119, 86, 15, 'niga', NULL, '2025-03-24 04:24:26', NULL, 'uploads/67e0de7a8e8fe_deepseek.txt', 0, 1, 0, 'regular', 0),
(120, 86, 15, 'niga', NULL, '2025-03-24 04:24:26', NULL, 'uploads/67e0de7a8f493_deepseek.txt', 0, 1, 0, 'regular', 0),
(121, 87, 15, 'asdasd', NULL, '2025-03-24 12:41:19', NULL, 'uploads/67e152efdd17e_deepseek.txt', 0, 1, 0, 'regular', 0),
(122, 87, 15, 'asdasd', NULL, '2025-03-24 12:41:19', NULL, 'uploads/67e152efdd926_deepseek.txt', 0, 1, 0, 'regular', 0),
(123, 88, 13, 'PLease revise', NULL, '2025-03-24 13:23:36', NULL, NULL, 0, 0, 0, 'regular', 0),
(124, 88, 15, 'Here\'s the revised', NULL, '2025-03-24 13:23:56', NULL, 'uploads/67e15cecbf346_Revised_Copy of Documentation_Grp.10 (1).pdf', 0, 1, 0, 'regular', 0),
(125, 88, 15, 'Here\'s the revised', NULL, '2025-03-24 13:23:56', NULL, 'uploads/67e15cecbfffe_Revised_Copy of Documentation_Grp.10 (1).pdf', 0, 1, 0, 'regular', 0),
(126, 88, 13, 'PLease revise', NULL, '2025-03-24 13:24:07', NULL, NULL, 0, 0, 0, 'regular', 0),
(127, 90, 15, 'asd', NULL, '2025-03-25 03:54:33', NULL, 'uploads/67e228f9a6c54_LETTER.pdf', 0, 1, 0, 'regular', 0),
(128, 90, 15, 'asd', NULL, '2025-03-25 03:54:33', NULL, 'uploads/67e228f9a76c8_LETTER.pdf', 0, 1, 0, 'regular', 0),
(129, 91, 15, 'dvc', NULL, '2025-03-25 12:49:33', NULL, 'uploads/67e2a65d90afd_CORRECT REUPLOAD CODE.txt', 0, 1, 0, 'regular', 0),
(130, 91, 15, 'dvc', NULL, '2025-03-25 12:49:33', NULL, 'uploads/67e2a65d9138e_CORRECT REUPLOAD CODE.txt', 0, 1, 0, 'regular', 0),
(146, 100, 15, 'asda', NULL, '2025-03-26 05:04:34', NULL, 'uploads/67e38ae2b6664_SAVE.txt', 0, 1, 0, 'regular', 0),
(147, 100, 15, 'asda', NULL, '2025-03-26 05:04:34', NULL, 'uploads/67e38ae2b7b12_SAVE.txt', 0, 1, 0, 'regular', 0),
(148, 101, 15, 'hahaha', NULL, '2025-03-26 05:10:22', NULL, 'uploads/67e38c3e3bdf5_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(149, 101, 15, 'hahaha', NULL, '2025-03-26 05:10:22', NULL, 'uploads/67e38c3e3c883_67dd1b017950a_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(150, 102, 15, 'asda', NULL, '2025-03-26 05:18:52', NULL, 'uploads/67e38e3c4cc14_BSIT2425.pdf', 0, 1, 0, 'regular', 0),
(151, 102, 15, 'asda', NULL, '2025-03-26 05:18:52', NULL, 'uploads/67e38e3c4d409_BSIT2425.pdf', 0, 1, 0, 'regular', 0),
(152, 102, 13, 'haha', NULL, '2025-03-26 05:38:08', NULL, NULL, 0, 0, 0, 'regular', 0),
(153, 103, 15, 'ada', NULL, '2025-03-26 06:09:19', NULL, 'uploads/67e39a0f41e4f_67dd26d13c6ba_Copy of Documentation_Grp.10 (1).pdf', 0, 1, 0, 'regular', 0),
(154, 103, 15, 'ada', NULL, '2025-03-26 06:09:19', NULL, 'uploads/67e39a0f42829_67dd26d13c6ba_Copy of Documentation_Grp.10 (1).pdf', 0, 1, 0, 'regular', 0),
(155, 104, 21, 'hi', NULL, '2025-03-26 07:58:16', NULL, 'uploads/67e3b3987146d_educator.pdf', 0, 1, 0, 'regular', 0),
(156, 104, 21, 'hi', NULL, '2025-03-26 07:58:16', NULL, 'uploads/67e3b39872469_educator.pdf', 0, 1, 0, 'regular', 0),
(157, 105, 21, 'hi', NULL, '2025-03-26 08:01:08', NULL, 'uploads/67e3b444b7558_educator.pdf', 0, 1, 0, 'regular', 0),
(158, 105, 21, 'hi', NULL, '2025-03-26 08:01:08', NULL, 'uploads/67e3b444b859e_educator.pdf', 0, 1, 0, 'regular', 0),
(159, 107, 18, 'Here is your revised file', NULL, '2025-03-26 08:41:37', NULL, 'uploads/67e3bdc104888_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(160, 107, 18, 'Here is your revised file', NULL, '2025-03-26 08:41:37', NULL, 'uploads/67e3bdc1054af_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(161, 107, 15, 'Hi', NULL, '2025-03-26 08:42:43', NULL, 'uploads/67e3be03bc24f_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(162, 107, 15, 'Hi', NULL, '2025-03-26 08:42:43', NULL, 'uploads/67e3be03bcf3c_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(163, 107, 18, 'Hey', NULL, '2025-03-26 08:44:04', NULL, 'uploads/67e3be5410a0e_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(164, 107, 18, 'Hey', NULL, '2025-03-26 08:44:04', NULL, 'uploads/67e3be5414400_LETTER (1).pdf', 0, 1, 0, 'regular', 0),
(165, 109, 15, 'Here', NULL, '2025-03-30 04:54:27', NULL, 'uploads/67e8ce8313942_15D - Research paper sheet.docx', 0, 1, 0, 'regular', 0),
(166, 109, 15, 'Here', NULL, '2025-03-30 04:54:27', NULL, 'uploads/67e8ce8314438_15D - Research paper sheet.docx', 0, 1, 0, 'regular', 0),
(167, 109, 23, 'hi', NULL, '2025-03-30 05:00:30', NULL, NULL, 0, 0, 0, 'regular', 0),
(168, 109, 15, 'helo', NULL, '2025-03-30 05:00:45', NULL, NULL, 0, 0, 0, 'regular', 0),
(169, 112, 15, 'helo', NULL, '2025-03-30 05:24:29', NULL, 'uploads/67e8d58da3951_#19Lacorte_15D - Research paper.pdf', 0, 1, 0, 'regular', 0),
(170, 112, 15, 'helo', NULL, '2025-03-30 05:24:29', NULL, 'uploads/67e8d58da418e_#19Lacorte_15D - Research paper.pdf', 1, 1, 0, 'regular', 0),
(171, 112, 21, 'hi', NULL, '2025-03-30 05:26:15', NULL, 'uploads/67e8d5f70f809_educator.pdf', 0, 1, 0, 'regular', 0),
(172, 112, 21, 'hi', NULL, '2025-03-30 05:26:15', NULL, 'uploads/67e8d5f7102b1_educator.pdf', 1, 1, 0, 'regular', 0),
(173, 112, 21, 'asd', NULL, '2025-03-30 05:52:36', NULL, 'uploads/67e8dc2416020_', 0, 1, 0, 'regular', 0),
(174, 112, 21, 'asd', NULL, '2025-03-30 05:52:36', NULL, 'D:\\TUP Documents\\2ND YEAR\\XAMPPDalisay\\htdocs\\interask/uploads/67e8dc2416bd0_#19Lacorte_15D - Research paper sheet.pdf', 1, 1, 0, 'regular', 0),
(175, 112, 21, 'asd', NULL, '2025-03-30 06:02:00', NULL, 'uploads/67e8de58d7e8f_19Lacorte_15D-Researchpapersheet.pdf', 0, 1, 0, 'regular', 0),
(176, 112, 21, 'asd', NULL, '2025-03-30 06:02:00', NULL, 'uploads/67e8de58d8af3_19Lacorte_15D-Researchpapersheet.pdf', 1, 1, 0, 'regular', 0),
(177, 112, 21, 'lol', NULL, '2025-03-30 06:02:30', NULL, 'uploads/67e8de7698a2c_LETTER1.pdf', 0, 1, 0, 'regular', 0),
(178, 112, 21, 'lol', NULL, '2025-03-30 06:02:30', NULL, 'uploads/67e8de7699703_LETTER1.pdf', 1, 1, 0, 'regular', 0),
(179, 112, 21, 'asda', NULL, '2025-03-30 06:02:51', NULL, 'uploads/67e8de8b6aa6b_ESP32-BasedHumidifierCoolingSystemforHealthyandThrivingSpinach.pdf', 0, 1, 0, 'regular', 0),
(180, 112, 21, 'asda', NULL, '2025-03-30 06:02:51', NULL, 'uploads/67e8de8b6b5b1_ESP32-BasedHumidifierCoolingSystemforHealthyandThrivingSpinach.pdf', 1, 1, 1, 'regular', 0),
(181, 97, 21, 'hey', NULL, '2025-03-31 12:36:43', NULL, 'uploads/67ea8c5b911a6_19Lacorte_15D-Researchpapersheet.pdf', 0, 1, 0, 'regular', 0),
(182, 97, 21, 'hey', NULL, '2025-03-31 12:36:43', NULL, 'uploads/67ea8c5b91aef_19Lacorte_15D-Researchpapersheet.pdf', 1, 1, 1, 'regular', 0),
(183, 97, 15, 'mimam', NULL, '2025-04-01 03:12:47', NULL, 'uploads/67eb59afbd700_67de6b611d97f_67dd1b017950a_LETTER1.pdf', 0, 1, 0, 'regular', 0),
(184, 97, 15, 'mimam', NULL, '2025-04-01 03:12:47', NULL, 'uploads/67eb59afbdf0f_67de6b611d97f_67dd1b017950a_LETTER1.pdf', 1, 1, 0, 'regular', 0),
(185, 114, 21, 'hi', NULL, '2025-04-01 04:12:06', NULL, 'uploads/67eb67969b11c_CODE.txt', 0, 1, 0, 'regular', 0),
(186, 114, 21, 'hi', NULL, '2025-04-01 04:12:06', NULL, 'uploads/67eb67969ea4e_CODE.txt', 1, 1, 0, 'regular', 0),
(187, 115, 21, 'asd', NULL, '2025-04-01 04:42:40', NULL, 'uploads/67eb6ec055067_15D-Researchpapersheet.docx', 0, 1, 0, 'regular', 0),
(188, 115, 21, 'asd', NULL, '2025-04-01 04:42:40', NULL, 'uploads/67eb6ec055d60_15D-Researchpapersheet.docx', 1, 1, 0, 'regular', 0),
(189, 115, 21, 'asd', NULL, '2025-04-01 04:50:19', NULL, 'uploads/67eb708b34a3e_15D - Research paper sheet.docx', 0, 1, 0, 'regular', 0),
(190, 115, 21, 'asd', NULL, '2025-04-01 04:50:19', NULL, 'uploads/67eb708b354f5_15D - Research paper sheet.docx', 0, 1, 0, 'regular', 0),
(191, 116, 21, 'asd', NULL, '2025-04-01 04:50:25', NULL, 'uploads/67eb70919d59f_esp32cam.txt', 0, 1, 0, 'regular', 0),
(192, 116, 21, 'asd', NULL, '2025-04-01 04:50:25', NULL, 'uploads/67eb70919ddb5_esp32cam.txt', 0, 1, 0, 'regular', 0),
(193, 117, 21, 'hi', NULL, '2025-04-01 05:03:30', NULL, 'uploads/67eb73a2eae82_CODE.txt', 0, 1, 0, 'regular', 0),
(194, 117, 21, 'hi', NULL, '2025-04-01 05:03:30', NULL, 'uploads/67eb73a2ee97a_CODE.txt', 0, 1, 0, 'regular', 0),
(195, 118, 21, 'heh', NULL, '2025-04-01 05:27:27', NULL, 'uploads/67eb793fb770e_Defense-Matrix.docx', 0, 0, 0, 'regular', 0),
(196, 118, 21, 'heh', NULL, '2025-04-01 05:27:27', NULL, 'uploads/67eb793fb827d_Defense-Matrix.docx', 0, 0, 0, 'regular', 0),
(197, 118, 13, 'hi', NULL, '2025-04-01 05:34:32', NULL, NULL, 0, 0, 0, 'regular', 0),
(198, 119, 21, 'asd', NULL, '2025-04-01 05:35:39', NULL, 'uploads/67eb7b2b750c5_Defense-Matrix.docx', 0, 0, 0, 'regular', 0),
(199, 119, 21, 'asd', NULL, '2025-04-01 05:35:39', NULL, 'uploads/67eb7b2b75b90_Defense-Matrix.docx', 0, 0, 0, 'regular', 0),
(200, 120, 21, 'as', NULL, '2025-04-01 05:40:33', NULL, 'uploads/67eb7c51a3f37_TEXT CODE.txt', 0, 0, 0, 'regular', 0),
(201, 120, 21, 'as', NULL, '2025-04-01 05:40:33', NULL, 'uploads/67eb7c51a483f_TEXT CODE.txt', 0, 0, 0, 'regular', 0),
(202, 121, 21, 'hi', NULL, '2025-04-01 05:47:51', NULL, 'uploads/67eb7e07172e5_Defense-Matrix.docx', 0, 0, 0, 'regular', 0),
(203, 121, 21, 'hi', NULL, '2025-04-01 05:47:51', NULL, 'uploads/67eb7e0717b6c_Defense-Matrix.docx', 0, 0, 0, 'regular', 0),
(204, 121, 13, 'hehe', NULL, '2025-04-01 05:48:04', NULL, NULL, 0, 0, 0, 'regular', 0),
(205, 121, 13, 'hello', NULL, '2025-04-01 05:48:28', NULL, NULL, 0, 0, 0, 'regular', 0),
(206, 121, 15, 'hi', NULL, '2025-04-01 10:42:54', NULL, 'uploads/67ebc32ec55e0_Defense-Matrix.docx', 0, 0, 0, 'regular', 0),
(207, 121, 15, 'hi', NULL, '2025-04-01 10:42:54', NULL, 'uploads/67ebc32ec6352_Defense-Matrix.docx', 0, 0, 0, 'regular', 0),
(208, 121, 15, 'hi', NULL, '2025-04-01 11:10:01', NULL, 'uploads/67ebc9895f2b7_Defense-Matrix.docx', 0, 0, 0, 'regular', 0),
(209, 121, 15, 'hi', NULL, '2025-04-01 11:10:01', NULL, 'uploads/67ebc989600ce_Defense-Matrix.docx', 0, 0, 0, 'regular', 0),
(210, 123, 15, 'hi', NULL, '2025-04-01 11:51:05', NULL, 'uploads/67ebd329d2a88_BSIT-M-F-ROSTER-2425.pdf', 0, 0, 0, 'regular', 0),
(211, 123, 15, 'hi', NULL, '2025-04-01 11:51:05', NULL, 'uploads/67ebd329d3724_BSIT-M-F-ROSTER-2425.pdf', 0, 0, 0, 'regular', 0),
(212, 122, 15, 'hello', NULL, '2025-04-01 12:00:34', NULL, 'uploads/67ebd562afb56_LETTER (1).pdf', 0, 0, 0, 'regular', 0),
(213, 122, 15, 'hello', NULL, '2025-04-01 12:00:34', NULL, 'uploads/67ebd562b0c74_LETTER (1).pdf', 0, 0, 0, 'regular', 0),
(214, 96, 15, 'hey', NULL, '2025-04-01 12:10:52', NULL, 'uploads/67ebd7cc9d7e6_Defense-Matrix.docx', 0, 0, 0, 'regular', 0),
(215, 96, 15, 'hey', NULL, '2025-04-01 12:10:52', NULL, 'uploads/67ebd7cc9eab5_Defense-Matrix.docx', 0, 0, 0, 'regular', 0),
(216, 124, 15, 'hi', NULL, '2025-04-01 12:34:29', NULL, 'uploads/67ebdd5593a22_Defense-Matrix.docx', 0, 0, 0, 'regular', 0),
(217, 124, 15, 'hi', NULL, '2025-04-01 12:34:29', NULL, 'uploads/67ebdd55978c5_Defense-Matrix.docx', 0, 0, 0, 'regular', 0),
(218, 125, 15, 'hey', NULL, '2025-04-01 12:36:15', NULL, 'uploads/67ebddbf52efe_LETTER (1).pdf', 0, 0, 0, 'regular', 0),
(219, 125, 15, 'hey', NULL, '2025-04-01 12:36:15', NULL, 'uploads/67ebddbf53c5f_LETTER (1).pdf', 0, 0, 0, 'regular', 0),
(220, 124, 15, 'asd', NULL, '2025-04-01 12:47:02', NULL, 'uploads/67ebe04658d0b_#19Lacorte_15D - Research paper sheet.pdf', 0, 0, 0, 'regular', 0),
(221, 124, 15, 'asd', NULL, '2025-04-01 12:47:02', NULL, 'uploads/67ebe0465a2de_#19Lacorte_15D - Research paper sheet.pdf', 0, 0, 0, 'regular', 0),
(222, 124, 15, 'hi', NULL, '2025-04-01 12:50:21', NULL, 'uploads/67ebe10d0b0eb_#19Lacorte_15D - Research paper sheet.pdf', 0, 0, 0, 'regular', 0),
(223, 124, 15, 'hi', NULL, '2025-04-01 12:50:21', NULL, 'uploads/67ebe10d0be38_#19Lacorte_15D - Research paper sheet.pdf', 0, 0, 0, 'regular', 0),
(224, 94, 15, 'hey', NULL, '2025-04-01 12:51:43', NULL, 'uploads/67ebe15f537de_educator.pdf', 0, 0, 0, 'regular', 0),
(225, 94, 15, 'hey', NULL, '2025-04-01 12:51:43', NULL, 'uploads/67ebe15f5481e_educator.pdf', 0, 0, 0, 'regular', 0),
(226, 91, 21, 'hey', NULL, '2025-04-01 13:38:40', NULL, 'uploads/67ebec6000f82_Defense-Matrix.docx', 0, 0, 0, 'regular', 0),
(227, 91, 21, 'hey', NULL, '2025-04-01 13:38:40', NULL, 'uploads/67ebec600239a_Defense-Matrix.docx', 0, 0, 0, 'regular', 0),
(228, 126, 21, 'mwehe', NULL, '2025-04-01 23:38:24', NULL, 'uploads/67ec78f0b341b_Arduino-BSIT-2023.pdf', 0, 0, 0, 'regular', 0),
(229, 126, 21, 'mwehe', NULL, '2025-04-01 23:38:24', NULL, 'uploads/67ec78f0b4062_Arduino-BSIT-2023.pdf', 0, 0, 0, 'regular', 0),
(230, 127, 21, 'hallow', NULL, '2025-04-02 00:02:32', NULL, 'uploads/67ec7e9860eff_BSIT-M-F-ROSTER-2425.pdf', 0, 0, 0, 'regular', 0),
(231, 127, 21, 'hallow', NULL, '2025-04-02 00:02:32', NULL, 'uploads/67ec7e98625d5_BSIT-M-F-ROSTER-2425.pdf', 0, 0, 0, 'regular', 0),
(232, 128, 21, 'mwehe', NULL, '2025-04-02 00:34:55', NULL, 'uploads/67ec862ff0157_CMS-UT2-Reviewer-1.pdf', 0, 1, 0, 'revision', 0),
(233, 128, 21, 'mwehe', NULL, '2025-04-02 00:34:55', NULL, 'uploads/67ec862ff1214_CMS-UT2-Reviewer-1.pdf', 0, 1, 0, 'revision', 0),
(234, 128, 13, 'hey', NULL, '2025-04-02 00:39:47', NULL, NULL, 0, 0, 0, 'regular', 0),
(235, 128, 21, 'hi', NULL, '2025-04-02 00:39:57', 234, NULL, 0, 0, 0, 'reply', 0),
(236, 129, 21, 'hehe', NULL, '2025-04-02 01:23:46', NULL, 'uploads/67ec91a2040ef_Arduino-CompOrg-Full.pdf', 0, 1, 0, 'revision', 0),
(237, 129, 21, 'hehe', NULL, '2025-04-02 01:23:46', NULL, 'uploads/67ec91a20510c_Arduino-CompOrg-Full.pdf', 0, 1, 0, 'revision', 0),
(238, 129, 13, 'tanginamo', NULL, '2025-04-02 01:46:29', NULL, NULL, 0, 0, 0, 'regular', 0),
(239, 130, 21, 'yey', NULL, '2025-04-02 01:50:40', NULL, 'uploads/67ec97f04ccdd_Defense-Matrix.docx', 0, 1, 0, 'revision', 0),
(240, 130, 21, 'yey', NULL, '2025-04-02 01:50:40', NULL, 'uploads/67ec97f050a8c_Defense-Matrix.docx', 0, 1, 0, 'revision', 0),
(241, 130, 13, 'thankyou po hehe', NULL, '2025-04-02 01:50:59', NULL, NULL, 0, 0, 0, 'regular', 0),
(242, 131, 21, 'hehez', NULL, '2025-04-02 02:05:21', NULL, 'uploads/67ec9b6158c59_Defense-Matrix.docx', 0, 1, 0, 'revision', 0),
(243, 131, 21, 'hehez', NULL, '2025-04-02 02:05:21', NULL, 'uploads/67ec9b615ba3a_Defense-Matrix.docx', 0, 1, 0, 'revision', 0),
(244, 131, 13, './.', NULL, '2025-04-02 02:05:48', NULL, NULL, 0, 0, 0, 'regular', 0),
(245, 94, 21, 'asdasd', NULL, '2025-04-02 04:04:20', NULL, 'uploads/67ecb744ec423_group-10.txt', 0, 1, 0, 'revision', 0),
(246, 94, 21, 'asdasd', NULL, '2025-04-02 04:04:20', NULL, 'uploads/67ecb744eece6_group-10.txt', 0, 1, 0, 'revision', 0),
(247, 94, 13, 'niceu', NULL, '2025-04-02 04:04:45', NULL, NULL, 0, 0, 0, 'regular', 0),
(248, 92, 21, 'mewo', NULL, '2025-04-02 04:09:33', NULL, 'uploads/67ecb87d72169_esp32cam.txt', 0, 1, 0, 'revision', 0),
(249, 92, 21, 'mewo', NULL, '2025-04-02 04:09:33', NULL, 'uploads/67ecb87d7348e_esp32cam.txt', 0, 1, 0, 'revision', 0),
(250, 132, 21, 'asd', NULL, '2025-04-02 04:10:15', NULL, 'uploads/67ecb8a723c8c_esp32cam.txt', 0, 1, 0, 'revision', 0),
(251, 132, 21, 'asd', NULL, '2025-04-02 04:10:15', NULL, 'uploads/67ecb8a726b0d_esp32cam.txt', 0, 1, 0, 'revision', 0),
(252, 132, 13, 'yes', NULL, '2025-04-02 05:11:05', NULL, NULL, 0, 0, 0, 'regular', 0),
(253, 132, 13, 'aww', NULL, '2025-04-02 05:18:05', NULL, NULL, 0, 0, 0, 'regular', 0),
(254, 133, 21, 'heh', NULL, '2025-04-02 05:25:44', NULL, 'uploads/67ecca58934c0_Defense-Matrix.docx', 0, 1, 0, 'revision', 0),
(255, 133, 21, 'heh', NULL, '2025-04-02 05:25:44', NULL, 'uploads/67ecca58950fa_Defense-Matrix.docx', 0, 1, 0, 'revision', 0),
(256, 133, 13, 'nicw1', NULL, '2025-04-02 05:26:07', NULL, NULL, 0, 0, 0, 'regular', 0),
(257, 134, 21, 'Here is the revised!', NULL, '2025-04-02 07:26:21', NULL, 'uploads/67ece69ddd94f_Defense-Matrix.docx', 0, 1, 0, 'revision', 0),
(258, 134, 21, 'Here is the revised!', NULL, '2025-04-02 07:26:21', NULL, 'uploads/67ece69de05c5_Defense-Matrix.docx', 0, 1, 0, 'revision', 0),
(259, 134, 13, 'Thankyou!', NULL, '2025-04-02 07:27:10', NULL, NULL, 0, 0, 0, 'regular', 0),
(260, 135, 15, 'hello', NULL, '2025-04-02 09:33:43', NULL, 'uploads/67ed0477200c1_LETTER (1).pdf', 0, 1, 0, 'revision', 0),
(261, 135, 15, 'hello', NULL, '2025-04-02 09:33:43', NULL, 'uploads/67ed047721ed0_LETTER (1).pdf', 0, 1, 0, 'revision', 0),
(262, 135, 13, 'thank you', NULL, '2025-04-02 09:35:39', NULL, NULL, 0, 0, 0, 'regular', 0);

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `hired_educator_id` int(11) DEFAULT NULL,
  `educator_id` int(10) UNSIGNED DEFAULT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `upload_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `deadline` datetime DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `reuploaded_by_educator` tinyint(1) DEFAULT 0,
  `is_reuploaded` tinyint(1) DEFAULT 0,
  `is_deleted` tinyint(1) DEFAULT 0,
  `status` enum('active','deleted','past_due') NOT NULL DEFAULT 'active',
  `chosen_revision` int(11) DEFAULT NULL,
  `doc_status` enum('Open for Revision','Student Checking...','Closed for now') NOT NULL DEFAULT 'Open for Revision',
  `revised_by` int(11) DEFAULT NULL,
  `version` int(11) DEFAULT 1,
  `parent_document_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `student_id`, `hired_educator_id`, `educator_id`, `file_name`, `file_path`, `upload_date`, `deadline`, `rating`, `reuploaded_by_educator`, `is_reuploaded`, `is_deleted`, `status`, `chosen_revision`, `doc_status`, `revised_by`, `version`, `parent_document_id`, `category_id`) VALUES
(20, 9, NULL, 0, 'LETTER (1).pdf', 'uploads/67dd1b017950a_LETTER (1).pdf', '2025-03-21 07:53:37', '2025-03-21 16:00:00', NULL, 0, 1, 0, 'active', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(27, 10, NULL, 0, 'Copy of Documentation_Grp.10 (1).pdf', 'uploads/67dd26d13c6ba_Copy of Documentation_Grp.10 (1).pdf', '2025-03-21 08:44:01', '2025-03-29 16:43:00', NULL, 0, 0, 0, 'active', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(85, 13, NULL, 0, 'LETTER.pdf', 'uploads/67e0d32ab4b2c_LETTER.pdf', '2025-03-24 03:36:10', '2025-03-29 12:14:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(86, 13, NULL, 0, 'Arduino-CompOrg-Full.pdf', 'uploads/67e0dc4cb4e56_Arduino-CompOrg-Full.pdf', '2025-03-24 04:15:08', '2025-03-29 17:07:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(87, 13, NULL, 0, '67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 'uploads/67e152c461447_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', '2025-03-24 12:40:36', '2025-03-29 15:24:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(88, 13, NULL, 0, 'Revised_Copy of Documentation_Grp.10 (1).pdf', 'uploads/67e15ccfa2943_Revised_Copy of Documentation_Grp.10 (1).pdf', '2025-03-24 13:23:27', '2025-03-29 21:28:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(89, 13, NULL, 0, '67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 'uploads/67e15d35a3033_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', '2025-03-24 13:25:09', '2025-03-24 21:26:00', NULL, 0, 0, 0, 'active', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(90, 13, NULL, 0, 'LETTER (1).pdf', 'uploads/67e228efd7a8c_LETTER (1).pdf', '2025-03-25 03:54:23', '2025-04-05 11:54:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(91, 13, NULL, 0, 'CODE.txt', 'uploads/67e291c155065_CODE.txt', '2025-03-25 11:21:37', '2025-04-05 16:02:00', NULL, 0, 1, 0, 'deleted', NULL, 'Closed for now', 21, 1, NULL, NULL),
(92, 13, NULL, 0, 'e.txt', 'uploads/67e2a810e2a8b_e.txt', '2025-03-25 12:56:48', '2025-04-05 20:58:00', NULL, 0, 1, 0, 'deleted', NULL, 'Student Checking...', 21, 1, NULL, NULL),
(93, 13, NULL, 0, 'e.txt', 'uploads/67e2a84a6f1b1_e.txt', '2025-03-25 12:57:46', '2025-04-05 20:56:00', NULL, 0, 0, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(94, 13, NULL, 0, 'Arduino-CompOrg-Full.pdf', 'uploads/67e2d1af62e6b_Arduino-CompOrg-Full.pdf', '2025-03-25 15:54:23', '2025-04-05 16:53:00', NULL, 0, 1, 0, 'deleted', NULL, 'Closed for now', 21, 1, NULL, NULL),
(95, 13, NULL, 0, 'SAVE.txt', 'uploads/67e2d2558aff3_SAVE.txt', '2025-03-25 15:57:09', '2025-03-25 23:58:00', NULL, 0, 0, 0, 'active', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(96, 13, NULL, 0, 'LETTER.pdf', 'uploads/67e2ebe86802c_LETTER.pdf', '2025-03-25 17:46:16', '2025-05-10 20:29:00', NULL, 0, 1, 0, 'deleted', NULL, 'Student Checking...', 15, 1, NULL, NULL),
(97, 13, NULL, 0, 'Arduino-CompOrg-Full.pdf', 'uploads/67e2ecf065c41_Arduino-CompOrg-Full.pdf', '2025-03-25 17:50:40', '2025-04-05 01:50:00', NULL, 0, 1, 0, 'deleted', 182, 'Open for Revision', NULL, 1, NULL, NULL),
(98, 13, NULL, NULL, 'PAYMENT.txt', 'uploads/67e2f9daafd94_PAYMENT.txt', '2025-03-25 18:45:46', NULL, NULL, 0, 0, 0, 'active', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(99, 13, NULL, 0, 'smtp.txt', 'uploads/67e3153687b5d_smtp.txt', '2025-03-25 20:42:30', '2025-04-05 04:42:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(100, 13, NULL, 0, 'LETTER (1).pdf', 'uploads/67e35887d57dd_LETTER (1).pdf', '2025-03-26 01:29:43', '2025-04-05 09:29:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(101, 13, NULL, 0, 'PAYMENT.txt', 'uploads/67e38c23e4ea4_PAYMENT.txt', '2025-03-26 05:09:55', '2025-03-29 13:09:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(102, 13, NULL, 0, 'Arduino-BSIT-2023.pdf', 'uploads/67e38e2d4b21a_Arduino-BSIT-2023.pdf', '2025-03-26 05:18:37', '2025-04-05 13:18:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(103, 13, NULL, 0, '67dd1b017950a_LETTER (1).pdf', 'uploads/67e39a045c3e4_67dd1b017950a_LETTER (1).pdf', '2025-03-26 06:09:08', '2025-04-05 14:09:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(104, 13, NULL, 0, 'educator.pdf', 'uploads/67e3b386f039e_educator.pdf', '2025-03-26 07:57:58', '2025-04-05 15:57:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(105, 13, NULL, 0, 'LETTER (1).pdf', 'uploads/67e3b43510d4c_LETTER (1).pdf', '2025-03-26 08:00:53', '2025-04-04 16:00:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(106, 13, NULL, 0, 'TEXT CODE.txt', 'uploads/67e3b4af89dfe_TEXT CODE.txt', '2025-03-26 08:02:55', '2025-03-26 16:03:00', NULL, 0, 0, 0, 'active', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(107, 13, NULL, 0, 'educator.pdf', 'uploads/67e3bcfcb49b8_educator.pdf', '2025-03-26 08:38:20', '2025-03-27 16:38:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(108, 13, NULL, 0, 'TEXT CODE.txt', 'uploads/67e3bd3cccd25_TEXT CODE.txt', '2025-03-26 08:39:24', '2025-03-26 16:40:00', NULL, 0, 0, 0, 'active', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(109, 23, NULL, 0, '#19Lacorte_15D - Research paper.pdf', 'uploads/67e8cd76530cf_#19Lacorte_15D - Research paper.pdf', '2025-03-30 04:49:58', '2025-04-05 12:53:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(110, 23, NULL, 0, '#19Lacorte_15D - Research paper.pdf', 'uploads/67e8d0f352420_#19Lacorte_15D - Research paper.pdf', '2025-03-30 05:04:51', '2025-04-04 13:04:00', NULL, 0, 0, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(111, 23, NULL, 0, '#19Lacorte_15D - Research paper.pdf', 'uploads/67e8d53c98fbf_#19Lacorte_15D - Research paper.pdf', '2025-03-30 05:23:08', '2025-04-04 13:04:00', NULL, 0, 0, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(112, 23, NULL, 0, '#19Lacorte_15D - Research paper.pdf', 'uploads/67e8d57fd2c8a_#19Lacorte_15D - Research paper.pdf', '2025-03-30 05:24:15', '2025-04-04 13:24:00', NULL, 0, 1, 0, 'active', 180, 'Open for Revision', NULL, 1, NULL, NULL),
(113, 13, NULL, 0, '19Lacorte_15D-Researchpaper.pdf', 'uploads/67eb64919ce83_19Lacorte_15D-Researchpaper.pdf', '2025-04-01 03:59:13', '2025-05-10 11:59:00', NULL, 0, 0, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(114, 13, NULL, 0, '15D-Researchpapersheet.docx', 'uploads/67eb675c1e02a_15D-Researchpapersheet.docx', '2025-04-01 04:11:08', '2025-05-09 12:11:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(115, 13, NULL, 0, 'educator.pdf', 'uploads/67eb6eb20eebb_educator.pdf', '2025-04-01 04:42:26', '2025-05-10 12:42:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(116, 13, NULL, 0, '#19Lacorte_15D - Research paper sheet.pdf', 'uploads/67eb7086d9496_#19Lacorte_15D - Research paper sheet.pdf', '2025-04-01 04:50:14', '2025-05-10 12:50:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(117, 13, NULL, 0, 'SYSTEM-ANALYSIS-REVIEWER.pdf', 'uploads/67eb7343b6b63_SYSTEM-ANALYSIS-REVIEWER.pdf', '2025-04-01 05:01:55', '2025-05-10 13:02:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(118, 13, NULL, 0, 'BSIT2425.pdf', 'uploads/67eb792293a16_BSIT2425.pdf', '2025-04-01 05:26:58', '2025-05-10 13:27:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(119, 13, NULL, 0, '15D - Research paper sheet.docx', 'uploads/67eb7b22c81c2_15D - Research paper sheet.docx', '2025-04-01 05:35:30', '2025-05-09 13:35:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(120, 13, NULL, 0, '#19Lacorte_15D - Research paper sheet.pdf', 'uploads/67eb7c0d2bafb_#19Lacorte_15D - Research paper sheet.pdf', '2025-04-01 05:39:25', '2025-05-09 13:39:00', NULL, 0, 1, 0, 'deleted', NULL, 'Open for Revision', NULL, 1, NULL, NULL),
(121, 13, NULL, 0, '67dd1b017950a_LETTER (1).pdf', 'uploads/67eb7dfb0060b_67dd1b017950a_LETTER (1).pdf', '2025-04-01 05:47:39', '2025-05-09 13:47:00', NULL, 0, 1, 0, 'deleted', NULL, 'Student Checking...', 15, 1, NULL, NULL),
(122, 13, NULL, 0, 'educator.pdf', 'uploads/67eb7e8be2675_educator.pdf', '2025-04-01 05:50:03', '2025-05-09 13:50:00', NULL, 0, 1, 0, 'deleted', NULL, 'Student Checking...', 15, 1, NULL, NULL),
(123, 13, NULL, 0, 'Defense-Matrix.docx', 'uploads/67ebd319b5058_Defense-Matrix.docx', '2025-04-01 11:50:49', '2025-05-10 19:50:00', NULL, 0, 1, 0, 'deleted', NULL, 'Closed for now', 15, 1, NULL, NULL),
(124, 13, NULL, 0, 'Defense-Matrix.docx', 'uploads/67ebdd2ce04c1_Defense-Matrix.docx', '2025-04-01 12:33:48', '2025-05-10 20:33:00', NULL, 0, 1, 0, 'deleted', NULL, 'Closed for now', 15, 1, NULL, NULL),
(125, 13, NULL, 0, 'educator.pdf', 'uploads/67ebdd9f6ac1e_educator.pdf', '2025-04-01 12:35:43', '2025-05-10 20:35:00', NULL, 0, 1, 0, 'deleted', NULL, 'Student Checking...', 15, 1, NULL, NULL),
(126, 13, NULL, 0, 'LETTER.pdf', 'uploads/67ec78de9e637_LETTER.pdf', '2025-04-01 23:38:06', '2025-05-09 07:38:00', NULL, 0, 1, 0, 'deleted', NULL, 'Closed for now', 21, 1, NULL, NULL),
(127, 13, NULL, 0, 'educator.pdf', 'uploads/67ec7e5d069e1_educator.pdf', '2025-04-02 00:01:33', '2025-05-10 08:01:00', NULL, 0, 1, 0, 'deleted', NULL, 'Student Checking...', 21, 1, NULL, NULL),
(128, 13, NULL, 0, 'Title.pdf', 'uploads/67ec8617deaf1_Title.pdf', '2025-04-02 00:34:31', '2025-05-03 08:34:00', NULL, 0, 1, 0, 'deleted', NULL, 'Closed for now', 21, 1, NULL, NULL),
(129, 13, NULL, 0, '15D - Research paper sheet.docx', 'uploads/67ec913682c5d_15D - Research paper sheet.docx', '2025-04-02 01:21:58', '2025-05-10 09:21:00', NULL, 0, 1, 0, 'deleted', NULL, 'Closed for now', 21, 1, NULL, NULL),
(130, 13, NULL, 0, 'ESP32-Based Humidifier Cooling System for Healthy and Thriving Spinach.pdf', 'uploads/67ec97b95607b_ESP32-Based Humidifier Cooling System for Healthy and Thriving Spinach.pdf', '2025-04-02 01:49:45', '2025-05-09 09:49:00', NULL, 0, 1, 0, 'deleted', NULL, 'Closed for now', 21, 1, NULL, NULL),
(131, 13, NULL, 0, 'lacorteE2_PTAct_9_6_2_1_Directions.PDF', 'uploads/67ec9b46e68dd_lacorteE2_PTAct_9_6_2_1_Directions.PDF', '2025-04-02 02:04:54', '2025-05-09 10:04:00', NULL, 0, 1, 0, 'deleted', NULL, 'Closed for now', 21, 1, NULL, NULL),
(132, 13, NULL, 0, 'Defense-Matrix.docx', 'uploads/67ecb89fa765a_Defense-Matrix.docx', '2025-04-02 04:10:07', '2025-05-02 12:10:00', NULL, 0, 1, 0, 'deleted', NULL, 'Closed for now', 21, 1, NULL, NULL),
(133, 13, NULL, 0, 'DOCUMENTATION COAA .pdf', 'uploads/67ecca4c6ae21_DOCUMENTATION COAA .pdf', '2025-04-02 05:25:32', '2025-05-10 13:25:00', NULL, 0, 1, 0, 'deleted', NULL, 'Closed for now', 21, 1, NULL, NULL),
(134, 13, NULL, 0, 'esp32cam.txt', 'uploads/67ece4ca8ed68_esp32cam.txt', '2025-04-02 07:18:34', '2025-05-10 15:18:00', NULL, 0, 1, 0, 'deleted', NULL, 'Closed for now', 21, 1, NULL, NULL),
(135, 13, NULL, 0, 'CORRECT REUPLOAD CODE.txt', 'uploads/67ecea0547009_CORRECT REUPLOAD CODE.txt', '2025-04-02 07:40:53', '2025-05-10 15:40:00', NULL, 0, 1, 0, 'active', NULL, 'Closed for now', 15, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `document_status_history`
--

CREATE TABLE `document_status_history` (
  `id` int(11) NOT NULL,
  `document_id` int(11) NOT NULL,
  `status` enum('Open for Revision','Student Checking...','Closed for now') NOT NULL,
  `changed_by` int(11) NOT NULL,
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `educator`
--

CREATE TABLE `educator` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `experience` text DEFAULT NULL,
  `rating` float DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `educator_documents`
--

CREATE TABLE `educator_documents` (
  `id` int(11) NOT NULL,
  `document_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `educator_id` int(11) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `upload_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `educator_earnings`
--

CREATE TABLE `educator_earnings` (
  `id` int(11) NOT NULL,
  `educator_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `source` enum('revision','direct_revision','meeting') NOT NULL,
  `rating_id` int(11) DEFAULT NULL,
  `meeting_id` int(11) DEFAULT NULL,
  `request_id` int(11) DEFAULT NULL,
  `document_id` int(11) DEFAULT NULL,
  `earned_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `educator_reviews`
--

CREATE TABLE `educator_reviews` (
  `id` int(11) NOT NULL,
  `educator_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `review_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `educator_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hired_educator`
--

CREATE TABLE `hired_educator` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `educator_id` int(11) NOT NULL,
  `hired_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `upload_file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hired_educator`
--

INSERT INTO `hired_educator` (`id`, `student_id`, `educator_id`, `hired_at`, `upload_file`) VALUES
(3, 10, 9, '2025-03-21 08:47:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `login_history`
--

CREATE TABLE `login_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `login_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `ip_address` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_history`
--

INSERT INTO `login_history` (`id`, `user_id`, `username`, `login_time`, `ip_address`) VALUES
(2, 4, 'AdminS2A', '2025-02-19 05:04:04', '::1'),
(4, 4, 'AdminS2A', '2025-02-19 08:11:16', '::1'),
(5, 4, 'AdminS2A', '2025-02-20 04:11:44', '::1'),
(6, 4, 'AdminS2A', '2025-02-20 04:13:52', '::1'),
(7, 5, 'KC LACORTE', '2025-02-20 04:16:24', '::1'),
(8, 4, 'AdminS2A', '2025-02-20 04:16:41', '::1'),
(10, 4, 'AdminS2A', '2025-02-20 04:32:41', '::1'),
(11, 4, 'AdminS2A', '2025-02-24 19:26:08', '::1'),
(12, 4, 'AdminS2A', '2025-02-24 19:26:27', '::1'),
(13, 4, 'AdminS2A', '2025-02-24 19:26:27', '::1'),
(14, 4, 'AdminS2A', '2025-02-24 19:27:17', '::1'),
(15, 4, 'AdminS2A', '2025-02-27 02:35:13', '::1'),
(16, 4, 'AdminS2A', '2025-02-27 12:08:53', '::1'),
(17, 4, 'AdminS2A', '2025-02-27 12:23:50', '::1'),
(18, 4, 'AdminS2A', '2025-02-27 12:38:12', '::1'),
(19, 4, 'AdminS2A', '2025-02-27 15:59:40', '::1'),
(20, 4, 'AdminS2A', '2025-03-02 05:09:58', '::1'),
(22, 4, 'AdminS2A', '2025-03-02 05:19:05', '::1'),
(24, 4, 'AdminS2A', '2025-03-02 05:23:26', '::1'),
(26, 4, 'AdminS2A', '2025-03-02 05:43:09', '::1'),
(27, 9, 'kc@gmail.com', '2025-03-02 05:45:06', '::1'),
(28, 9, 'kc@gmail.com', '2025-03-02 05:49:40', '::1'),
(29, 9, 'kc@gmail.com', '2025-03-02 05:57:53', '::1'),
(30, 9, 'kc@gmail.com', '2025-03-02 05:59:04', '::1'),
(33, 4, 'AdminS2A', '2025-03-02 06:01:33', '::1'),
(35, 9, 'kc@gmail.com', '2025-03-02 06:03:17', '::1'),
(41, 10, 'Paul Dom', '2025-03-12 01:37:29', '::1'),
(42, 9, 'kc@gmail.com', '2025-03-12 01:46:43', '::1'),
(44, 9, 'kc@gmail.com', '2025-03-12 02:08:05', '::1'),
(45, 10, 'Paul Dom', '2025-03-12 02:08:32', '::1'),
(46, 9, 'kc@gmail.com', '2025-03-12 02:13:12', '::1'),
(48, 4, 'AdminS2A', '2025-03-12 05:29:53', '::1'),
(49, 9, 'kc@gmail.com', '2025-03-12 09:32:15', '::1'),
(50, 4, 'AdminS2A', '2025-03-12 09:34:03', '::1'),
(52, 10, 'Paul Dom', '2025-03-12 09:36:16', '::1'),
(53, 9, 'kc@gmail.com', '2025-03-12 09:36:54', '::1'),
(54, 4, 'AdminS2A', '2025-03-12 10:30:12', '::1'),
(56, 9, 'kc@gmail.com', '2025-03-12 10:32:30', '::1'),
(58, 9, 'kc@gmail.com', '2025-03-18 04:50:16', '::1'),
(60, 9, 'kc@gmail.com', '2025-03-18 05:26:03', '::1'),
(64, 9, 'kc@gmail.com', '2025-03-21 07:52:07', '::1'),
(65, 9, 'kc@gmail.com', '2025-03-21 07:55:07', '::1'),
(67, 9, 'kc@gmail.com', '2025-03-21 07:56:38', '::1'),
(68, 10, 'Paul Dom', '2025-03-21 08:42:16', '::1'),
(69, 9, 'kc@gmail.com', '2025-03-21 08:43:32', '::1'),
(73, 9, 'kc@gmail.com', '2025-03-21 09:30:25', '::1'),
(74, 11, 'Pau', '2025-03-21 09:33:13', '::1'),
(75, 9, 'kc@gmail.com', '2025-03-21 09:35:23', '::1'),
(76, 11, 'Pau', '2025-03-21 09:35:38', '::1'),
(78, 9, 'kc@gmail.com', '2025-03-21 11:36:06', '::1'),
(81, 9, 'kc@gmail.com', '2025-03-21 12:03:30', '::1'),
(82, 11, 'Pau', '2025-03-21 12:04:21', '::1'),
(84, 9, 'kc@gmail.com', '2025-03-22 04:35:44', '::1'),
(85, 11, 'Pau', '2025-03-22 04:36:07', '::1'),
(86, 13, 'Keisea', '2025-03-22 06:20:37', '::1'),
(87, 11, 'Pau', '2025-03-22 06:21:05', '::1'),
(88, 13, 'Keisea', '2025-03-22 10:43:58', '::1'),
(89, 11, 'Pau', '2025-03-22 10:44:38', '::1'),
(90, 13, 'Keisea', '2025-03-22 15:49:17', '::1'),
(91, 11, 'Pau', '2025-03-22 15:49:48', '::1'),
(92, 13, 'Keisea', '2025-03-22 16:47:56', '::1'),
(93, 4, 'AdminS2A', '2025-03-22 17:29:38', '::1'),
(94, 4, 'AdminS2A', '2025-03-22 17:36:35', '::1'),
(95, 4, 'AdminS2A', '2025-03-22 17:39:29', '::1'),
(96, 4, 'AdminS2A', '2025-03-22 17:51:12', '::1'),
(97, 4, 'AdminS2A', '2025-03-22 18:01:39', '::1'),
(98, 4, 'AdminS2A', '2025-03-22 18:03:46', '::1'),
(99, 4, 'AdminS2A', '2025-03-22 18:03:59', '::1'),
(100, 4, 'AdminS2A', '2025-03-22 18:15:02', '::1'),
(101, 4, 'AdminS2A', '2025-03-22 18:16:02', '::1'),
(102, 4, 'AdminS2A', '2025-03-22 18:18:10', '::1'),
(103, 13, 'Keisea', '2025-03-22 18:29:59', '::1'),
(104, 4, 'AdminS2A', '2025-03-23 01:40:28', '::1'),
(105, 13, 'Keisea', '2025-03-23 01:40:53', '::1'),
(106, 13, 'Keisea', '2025-03-23 02:40:59', '::1'),
(107, 15, 'Pau Pau', '2025-03-23 02:56:06', '::1'),
(108, 13, 'Keisea', '2025-03-23 02:56:55', '::1'),
(109, 15, 'Pau Pau', '2025-03-23 02:59:08', '::1'),
(110, 9, 'kc@gmail.com', '2025-03-23 03:01:37', '::1'),
(111, 15, 'Pau Pau', '2025-03-23 03:08:36', '::1'),
(112, 13, 'Keisea', '2025-03-23 07:01:12', '::1'),
(113, 15, 'Pau Pau', '2025-03-23 07:01:35', '::1'),
(115, 13, 'Keisea', '2025-03-23 10:50:16', '::1'),
(116, 13, 'Keisea', '2025-03-23 12:37:01', '::1'),
(117, 11, 'Pau', '2025-03-23 12:37:27', '::1'),
(118, 15, 'Pau Pau', '2025-03-23 12:39:31', '::1'),
(119, 13, 'Keisea', '2025-03-24 02:24:00', '::1'),
(120, 15, 'Pau Pau', '2025-03-24 02:24:37', '::1'),
(121, 4, 'AdminS2A', '2025-03-24 04:33:21', '::1'),
(122, 13, 'Keisea', '2025-03-24 04:33:44', '::1'),
(123, 13, 'Keisea', '2025-03-24 06:46:04', '::1'),
(124, 13, 'Keisea', '2025-03-24 08:45:49', '::1'),
(125, 15, 'Pau Pau', '2025-03-24 08:46:14', '::1'),
(126, 15, 'Pau Pau', '2025-03-24 12:02:24', '::1'),
(127, 13, 'Keisea', '2025-03-24 12:02:49', '::1'),
(128, 4, 'AdminS2A', '2025-03-24 12:53:56', '::1'),
(129, 13, 'Keisea', '2025-03-24 13:04:07', '::1'),
(130, 4, 'AdminS2A', '2025-03-24 13:10:05', '::1'),
(131, 4, 'AdminS2A', '2025-03-24 13:17:55', '::1'),
(134, 4, 'AdminS2A', '2025-03-24 13:21:51', '::1'),
(135, 13, 'Keisea', '2025-03-24 13:22:39', '::1'),
(136, 15, 'Pau Pau', '2025-03-24 13:22:59', '::1'),
(137, 4, 'AdminS2A', '2025-03-25 01:50:51', '::1'),
(138, 13, 'Keisea', '2025-03-25 01:58:44', '::1'),
(139, 15, 'Pau Pau', '2025-03-25 01:59:24', '::1'),
(140, 4, 'AdminS2A', '2025-03-25 02:08:39', '::1'),
(141, 13, 'Keisea', '2025-03-25 02:25:49', '::1'),
(142, 11, 'Pau', '2025-03-25 02:26:56', '::1'),
(143, 11, 'Pau', '2025-03-25 02:29:18', '::1'),
(144, 15, 'Pau Pau', '2025-03-25 02:29:42', '::1'),
(145, 15, 'Pau Pau', '2025-03-25 02:42:17', '::1'),
(146, 4, 'AdminS2A', '2025-03-25 03:41:23', '::1'),
(147, 13, 'Keisea', '2025-03-25 03:44:25', '::1'),
(148, 15, 'Pau Pau', '2025-03-25 03:48:38', '::1'),
(149, 13, 'Keisea', '2025-03-25 10:46:02', '::1'),
(150, 15, 'Pau Pau', '2025-03-25 10:47:11', '::1'),
(151, 4, 'AdminS2A', '2025-03-25 13:06:03', '::1'),
(152, 13, 'Keisea', '2025-03-25 14:33:12', '::1'),
(153, 18, 'Richard Ainthony Iddurut', '2025-03-25 15:15:10', '::1'),
(156, 4, 'AdminS2A', '2025-03-25 16:01:32', '::1'),
(157, 13, 'Keisea', '2025-03-25 16:10:07', '::1'),
(158, 15, 'Pau Pau', '2025-03-25 16:11:59', '::1'),
(160, 13, 'Keisea', '2025-03-25 19:16:51', '::1'),
(161, 13, 'Keisea', '2025-03-25 19:18:05', '::1'),
(162, 13, 'Keisea', '2025-03-25 19:20:38', '::1'),
(164, 13, 'Keisea', '2025-03-25 20:42:19', '::1'),
(165, 13, 'Keisea', '2025-03-25 22:54:49', '::1'),
(166, 15, 'Pau Pau', '2025-03-25 22:55:02', '::1'),
(168, 4, 'AdminS2A', '2025-03-26 04:26:55', '::1'),
(169, 13, 'Keisea', '2025-03-26 04:40:45', '::1'),
(170, 4, 'AdminS2A', '2025-03-26 04:41:43', '::1'),
(171, 13, 'Keisea', '2025-03-26 04:56:41', '::1'),
(172, 15, 'Pau Pau', '2025-03-26 04:57:20', '::1'),
(173, 13, 'Keisea', '2025-03-26 05:06:04', '::1'),
(174, 4, 'AdminS2A', '2025-03-26 07:47:47', '::1'),
(175, 13, 'Keisea', '2025-03-26 07:52:52', '::1'),
(176, 21, 'keisi', '2025-03-26 07:54:07', '::1'),
(177, 13, 'Keisea', '2025-03-26 08:33:45', '::1'),
(178, 18, 'Richard Ainthony Iddurut', '2025-03-26 08:34:40', '::1'),
(179, 4, 'AdminS2A', '2025-03-26 08:35:20', '::1'),
(180, 15, 'Pau Pau', '2025-03-26 08:36:30', '::1'),
(181, 13, 'Keisea', '2025-03-26 08:37:56', '::1'),
(182, 18, 'Richard Ainthony Iddurut', '2025-03-26 08:41:19', '::1'),
(183, 15, 'Pau Pau', '2025-03-26 08:42:14', '::1'),
(184, 13, 'Keisea', '2025-03-30 02:10:41', '::1'),
(185, 13, 'Keisea', '2025-03-30 03:50:29', '::1'),
(186, 13, 'Keisea', '2025-03-30 04:11:28', '::1'),
(187, 4, 'AdminS2A', '2025-03-30 04:27:06', '::1'),
(188, 23, 'Sherwing', '2025-03-30 04:34:43', '::1'),
(189, 4, 'AdminS2A', '2025-03-30 04:37:15', '::1'),
(190, 13, 'Keisea', '2025-03-30 04:37:29', '::1'),
(191, 23, 'Sherwing', '2025-03-30 04:37:47', '::1'),
(192, 23, 'Sherwing', '2025-03-30 04:38:24', '::1'),
(193, 15, 'Pau Pau', '2025-03-30 04:50:28', '::1'),
(194, 4, 'AdminS2A', '2025-03-30 05:25:31', '::1'),
(195, 21, 'keisi', '2025-03-30 05:26:02', '::1'),
(196, 15, 'Pau Pau', '2025-03-30 06:05:48', '::1'),
(197, 21, 'keisi', '2025-03-30 06:05:58', '::1'),
(198, 13, 'Keisea', '2025-03-31 12:14:55', '::1'),
(199, 21, 'keisi', '2025-03-31 12:21:43', '::1'),
(200, 21, 'keisi', '2025-03-31 12:31:53', '::1'),
(201, 13, 'Keisea', '2025-03-31 12:33:46', '::1'),
(202, 13, 'Keisea', '2025-04-01 03:03:22', '::1'),
(203, 15, 'Pau Pau', '2025-04-01 03:03:58', '::1'),
(204, 21, 'keisi', '2025-04-01 03:04:22', '::1'),
(205, 15, 'Pau Pau', '2025-04-01 03:12:37', '::1'),
(206, 13, 'Keisea', '2025-04-01 03:51:52', '::1'),
(207, 13, 'Keisea', '2025-04-01 04:07:16', '::1'),
(208, 13, 'Keisea', '2025-04-01 04:10:09', '::1'),
(209, 21, 'keisi', '2025-04-01 04:10:33', '::1'),
(210, 13, 'Keisea', '2025-04-01 10:06:09', '::1'),
(211, 15, 'Pau Pau', '2025-04-01 10:06:37', '::1'),
(212, 15, 'Pau Pau', '2025-04-01 10:06:44', '::1'),
(213, 13, 'Keisea', '2025-04-01 10:09:36', '::1'),
(214, 15, 'Pau Pau', '2025-04-01 10:12:08', '::1'),
(215, 13, 'Keisea', '2025-04-01 10:21:10', '::1'),
(216, 15, 'Pau Pau', '2025-04-01 10:42:35', '::1'),
(217, 13, 'Keisea', '2025-04-01 11:12:09', '::1'),
(218, 13, 'Keisea', '2025-04-01 11:13:50', '::1'),
(219, 13, 'Keisea', '2025-04-01 11:34:20', '::1'),
(220, 15, 'Pau Pau', '2025-04-01 11:34:54', '::1'),
(221, 21, 'keisi', '2025-04-01 11:35:17', '::1'),
(222, 15, 'Pau Pau', '2025-04-01 11:39:42', '::1'),
(223, 21, 'keisi', '2025-04-01 12:35:02', '::1'),
(224, 15, 'Pau Pau', '2025-04-01 12:35:17', '::1'),
(225, 13, 'Keisea', '2025-04-01 13:37:52', '::1'),
(226, 21, 'keisi', '2025-04-01 13:38:24', '::1'),
(227, 13, 'Keisea', '2025-04-01 23:34:12', '::1'),
(228, 21, 'keisi', '2025-04-01 23:37:48', '::1'),
(229, 13, 'Keisea', '2025-04-02 05:01:24', '::1'),
(230, 21, 'keisi', '2025-04-02 05:02:57', '::1'),
(231, 13, 'Keisea', '2025-04-02 07:17:25', '::1'),
(232, 21, 'keisi', '2025-04-02 07:19:02', '::1'),
(233, 21, 'keisi', '2025-04-02 07:23:48', '::1'),
(234, 13, 'Keisea', '2025-04-02 07:24:11', '::1'),
(235, 13, 'Keisea', '2025-04-02 09:32:58', '::1'),
(236, 15, 'Pau Pau', '2025-04-02 09:33:09', '::1'),
(237, 21, 'keisi', '2025-04-02 09:34:01', '::1'),
(238, 15, 'Pau Pau', '2025-04-02 09:34:19', '::1');

-- --------------------------------------------------------

--
-- Table structure for table `meeting_requests`
--

CREATE TABLE `meeting_requests` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `educator_id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `educator_email` varchar(100) NOT NULL,
  `meet_link` varchar(255) NOT NULL,
  `reason` text NOT NULL,
  `proposed_time` datetime NOT NULL,
  `status` enum('Pending','Accepted','Declined','Completed','Rated') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `completed_at` datetime DEFAULT NULL,
  `rated_at` datetime DEFAULT NULL,
  `meeting_time` datetime DEFAULT NULL,
  `payment_amount` decimal(10,2) DEFAULT 1200.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meeting_requests`
--

INSERT INTO `meeting_requests` (`id`, `student_id`, `educator_id`, `student_name`, `educator_email`, `meet_link`, `reason`, `proposed_time`, `status`, `created_at`, `completed_at`, `rated_at`, `meeting_time`, `payment_amount`) VALUES
(1, 13, 18, 'Keisi Lacorte', 'richardainthony@gmail.com', 'https://meet.google.com/jta-citb-iim', 'For Tutoring purposes', '2025-03-28 08:09:00', 'Pending', '2025-03-25 15:16:02', NULL, NULL, NULL, 1200.00),
(2, 13, 18, 'Keisi Lacorte', 'richardainthony@gmail.com', 'https://meet.google.com/jta-citb-iim', 'For Tutoring purposes', '2025-03-28 08:09:00', 'Pending', '2025-03-25 15:20:46', NULL, NULL, NULL, 1200.00),
(3, 13, 19, 'Keisi Lacorte', 'kclacorte27@gmail.com', 'https://meet.google.com/isv-pqer-wsy?authuser=1', 'Pakyu', '2025-04-03 23:24:00', 'Pending', '2025-03-25 15:24:32', NULL, NULL, NULL, 1200.00),
(4, 13, 19, 'Keisi Lacorte', 'kclacorte27@gmail.com', 'https://meet.google.com/sbv-dwnq-fgt', 'yeh', '2025-04-05 00:37:00', 'Pending', '2025-03-25 16:38:32', NULL, NULL, NULL, 1200.00),
(5, 13, 19, 'Keisi Lacorte', 'kclacorte27@gmail.com', 'https://meet.google.com/ydv-fvio-rzr', 'hehe', '2025-03-29 09:12:00', 'Rated', '2025-03-26 01:12:13', NULL, NULL, NULL, 1200.00),
(6, 13, 19, 'Keisi Lacorte', 'kclacorte27@gmail.com', 'https://meet.google.com/ydv-fvio-rzr', 'asdasd', '2025-04-05 09:15:00', 'Rated', '2025-03-26 01:15:37', NULL, NULL, NULL, 1200.00),
(7, 13, 19, 'Keisi Lacorte', 'kclacorte27@gmail.com', 'https://mail.google.com/mail/u/1/#inbox', 'Hello', '2025-04-05 09:27:00', 'Rated', '2025-03-26 01:27:51', NULL, NULL, NULL, 1200.00),
(8, 13, 19, 'Keisi Lacorte', 'kclacorte27@gmail.com', 'https://meet.google.com/qwt-iqup-aqd', 'hi', '2025-04-05 09:43:00', 'Rated', '2025-03-26 01:43:42', NULL, NULL, NULL, 1200.00),
(9, 13, 19, 'Keisi Lacorte', 'kclacorte27@gmail.com', 'https://meet.google.com/qwt-iqup-aqd', 'saag', '2025-04-05 09:44:00', 'Pending', '2025-03-26 01:45:04', NULL, NULL, NULL, 1200.00),
(10, 13, 19, 'Keisi Lacorte', 'kclacorte27@gmail.com', 'https://meet.google.com/eov-ssqa-fxm', 'gheh', '2025-04-05 09:52:00', 'Rated', '2025-03-26 01:53:04', NULL, NULL, NULL, 1200.00),
(11, 13, 15, 'Keisi Lacorte', 'mpcalungsod@gmail.com', 'https://meet.google.com/hgq-jipa-geb', 'hi', '2025-04-05 14:11:00', 'Pending', '2025-03-26 06:11:53', NULL, NULL, NULL, 1200.00),
(12, 13, 19, 'Keisi Lacorte', 'kclacorte27@gmail.com', 'https://meet.google.com/hgq-jipa-geb', 'hdahd', '2025-04-05 14:12:00', 'Rated', '2025-03-26 06:12:27', NULL, NULL, NULL, 1200.00),
(13, 13, 21, 'Keisi Lacorte', 'kclacorte27@gmail.com', 'https://meet.google.com/rec-ynno-dwm', 'hi', '2025-04-05 15:54:00', 'Rated', '2025-03-26 07:55:05', NULL, NULL, NULL, 1200.00),
(14, 13, 21, 'Keisi Lacorte', 'kclacorte27@gmail.com', 'https://meet.google.com/jbi-hccv-uth', 'Hello', '2025-05-04 11:06:00', 'Rated', '2025-04-02 03:06:54', NULL, NULL, NULL, 1200.00),
(15, 13, 21, 'Keisi Lacorte', 'kclacorte27@gmail.com', 'https://meet.google.com/szp-nfie-gdc', 'hey', '2025-05-10 11:19:00', 'Pending', '2025-04-02 03:19:10', NULL, NULL, NULL, 1200.00),
(16, 13, 21, 'Keisi Lacorte', 'kclacorte27@gmail.com', 'https://meet.google.com/dfn-rmbg-kca', 'low', '2025-05-03 11:46:00', 'Pending', '2025-04-02 03:46:59', NULL, NULL, NULL, 1200.00),
(17, 13, 21, 'Keisi Lacorte', 'kclacorte27@gmail.com', 'https://meet.google.com/dfn-rmbg-kca', 'low', '2025-05-03 11:46:00', 'Completed', '2025-04-02 04:02:53', NULL, NULL, NULL, 1200.00);

-- --------------------------------------------------------

--
-- Table structure for table `payment_history`
--

CREATE TABLE `payment_history` (
  `id` int(11) NOT NULL,
  `educator_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `status` enum('pending','processed','completed','failed') DEFAULT 'pending',
  `transaction_reference` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `document_id` int(11) DEFAULT NULL,
  `request_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `educator_id` int(11) DEFAULT NULL,
  `rating` int(11) NOT NULL,
  `comment` text DEFAULT NULL,
  `rated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `notification_sent` tinyint(1) DEFAULT 0,
  `service_type` enum('revision','direct_revision','meeting') DEFAULT 'revision',
  `payment_amount` decimal(10,2) DEFAULT NULL,
  `meeting_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `document_id`, `request_id`, `user_id`, `educator_id`, `rating`, `comment`, `rated_at`, `notification_sent`, `service_type`, `payment_amount`, `meeting_id`) VALUES
(26, 92, NULL, 13, NULL, 5, NULL, '2025-03-25 17:08:07', 1, '', NULL, NULL),
(27, 96, NULL, 13, NULL, 10, NULL, '2025-03-25 17:46:55', 1, '', NULL, NULL),
(28, 97, NULL, 13, NULL, 9, NULL, '2025-03-25 17:51:19', 1, '', NULL, NULL),
(31, 97, NULL, 13, NULL, 6, NULL, '2025-03-25 19:52:21', 1, '', NULL, NULL),
(32, 99, NULL, 13, NULL, 7, NULL, '2025-03-25 20:42:55', 1, '', NULL, NULL),
(37, 100, NULL, 13, NULL, 9, NULL, '2025-03-26 01:30:12', 0, 'revision', NULL, NULL),
(38, 100, NULL, 13, NULL, 1, NULL, '2025-03-26 01:30:43', 0, 'revision', NULL, NULL),
(39, 100, NULL, 13, NULL, 1, NULL, '2025-03-26 01:35:22', 0, 'revision', NULL, NULL),
(43, 102, NULL, 13, 15, 5, NULL, '2025-03-26 05:19:05', 1, 'revision', NULL, NULL),
(44, 102, NULL, 13, 15, 5, NULL, '2025-03-26 05:28:30', 1, 'revision', NULL, NULL),
(45, 102, NULL, 13, 15, 8, NULL, '2025-03-26 05:38:24', 1, 'revision', 140.00, NULL),
(46, 103, NULL, 13, 15, 5, NULL, '2025-03-26 06:09:32', 1, 'revision', 90.00, NULL),
(48, NULL, NULL, 21, NULL, 6, 'heillo', '2025-03-26 07:55:49', 0, 'meeting', 220.00, NULL),
(49, 104, NULL, 13, 21, 10, NULL, '2025-03-26 07:58:28', 1, 'revision', 180.00, NULL),
(50, 104, NULL, 13, 21, 10, NULL, '2025-03-26 07:59:23', 1, 'revision', 180.00, NULL),
(51, 105, NULL, 13, 21, 5, NULL, '2025-03-26 08:01:19', 1, 'revision', 90.00, NULL),
(52, 107, NULL, 13, 18, 5, NULL, '2025-03-26 08:48:36', 1, 'revision', 90.00, NULL),
(53, 109, NULL, 23, 15, 5, NULL, '2025-03-30 04:57:37', 1, 'revision', 90.00, NULL),
(54, 117, NULL, 13, 21, 1, NULL, '2025-04-01 05:04:02', 1, 'revision', 50.00, NULL),
(55, 118, NULL, 13, 21, 10, NULL, '2025-04-01 05:27:57', 1, 'revision', 180.00, NULL),
(56, 118, NULL, 13, 21, 1, NULL, '2025-04-01 05:34:42', 1, 'revision', 50.00, NULL),
(57, 121, NULL, 13, 21, 5, NULL, '2025-04-01 05:48:37', 1, 'revision', 90.00, NULL),
(58, 123, NULL, 13, 15, 10, NULL, '2025-04-01 11:51:37', 1, 'revision', 180.00, NULL),
(59, 124, NULL, 13, 15, 9, NULL, '2025-04-01 12:50:48', 1, 'revision', 160.00, NULL),
(60, 91, NULL, 13, 21, 1, NULL, '2025-04-01 13:39:30', 1, 'revision', 50.00, NULL),
(61, 126, NULL, 13, 21, 4, NULL, '2025-04-01 23:49:41', 1, 'revision', 80.00, NULL),
(62, 128, NULL, 13, 21, 10, NULL, '2025-04-02 00:40:41', 1, 'revision', 180.00, NULL),
(63, 129, NULL, 13, 21, 0, 'tanginamo', '2025-04-02 01:46:29', 1, 'revision', 750.00, NULL),
(64, 130, NULL, 13, 21, 0, 'thankyou po hehe', '2025-04-02 01:50:59', 1, 'revision', 750.00, NULL),
(65, 131, NULL, 13, 21, 0, './.', '2025-04-02 02:05:48', 1, 'revision', 750.00, NULL),
(66, NULL, NULL, 21, NULL, 5, 'Very nice', '2025-04-02 03:07:17', 0, 'meeting', 180.00, NULL),
(67, NULL, NULL, 21, NULL, 7, 'Aww', '2025-04-02 03:19:30', 0, 'meeting', 240.00, NULL),
(68, NULL, NULL, 13, 21, 10, 'miaw', '2025-04-02 04:03:07', 1, 'meeting', 1200.00, 17),
(69, 94, NULL, 13, 21, 0, 'niceu', '2025-04-02 04:04:45', 1, 'revision', 750.00, NULL),
(70, 132, NULL, 13, 21, 6, '0', '2025-04-02 05:11:05', 1, 'revision', 750.00, NULL),
(71, 133, NULL, 13, 21, 8, '0', '2025-04-02 05:26:07', 1, 'revision', 750.00, NULL),
(72, 134, NULL, 13, 21, 10, '0', '2025-04-02 07:27:10', 1, 'revision', 750.00, NULL),
(73, 135, NULL, 13, 15, 7, '0', '2025-04-02 09:35:39', 1, 'revision', 750.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `educator_id` int(11) NOT NULL,
  `document_id` int(11) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `deadline` datetime NOT NULL,
  `comment` text NOT NULL,
  `decline_reason` text DEFAULT NULL,
  `educator_file_path` varchar(255) DEFAULT NULL,
  `educator_comment` text DEFAULT NULL,
  `revision_file_path` varchar(255) DEFAULT NULL,
  `revision_comment` text DEFAULT NULL,
  `student_rating` int(11) DEFAULT NULL,
  `student_feedback` text DEFAULT NULL,
  `status` enum('Pending','Accepted','Completed','Declined','deleted') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `student_id`, `educator_id`, `document_id`, `file_path`, `deadline`, `comment`, `decline_reason`, `educator_file_path`, `educator_comment`, `revision_file_path`, `revision_comment`, `student_rating`, `student_feedback`, `status`) VALUES
(6, 13, 15, NULL, 'uploads/67dfbdda64902_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', '2025-04-05 20:47:00', 'HEHE', NULL, NULL, NULL, 'uploads/67e2a349301ab_CODE.txt', 'dasda', NULL, NULL, 'deleted'),
(7, 13, 15, NULL, 'uploads/67e0e0c773e0c_BSIT-M-F-ROSTER-2425.pdf', '2025-04-05 20:47:00', 'Hi', 'On Restday', NULL, NULL, 'uploads/67e28a02cbcfe_67dd1b017950a_LETTER (1).pdf', 'here!!\r\n', NULL, NULL, 'deleted'),
(8, 13, 15, NULL, 'uploads/67e0ed356e0bb_PAYMENT.txt', '2025-04-05 13:27:00', 'mimam', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'deleted'),
(9, 13, 15, NULL, 'uploads/67e0f06666824_CORRECT REUPLOAD CODE.txt', '2025-04-05 13:40:00', 'hehee', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'deleted'),
(10, 13, 15, NULL, 'uploads/67e1201465d96_Revised_Copy of Documentation_Grp.10 (1).pdf', '2025-03-29 17:04:00', 'ada', NULL, NULL, NULL, 'uploads/67e1297c13009_CODE.txt', 'hi', NULL, NULL, 'deleted'),
(11, 13, 15, NULL, 'uploads/67e12a577874a_Arduino-BSIT-2023.pdf', '2025-04-05 17:48:00', 'asdada', NULL, NULL, NULL, 'uploads/67e12a7ae7635_SAVE.txt', 'asdasd', NULL, NULL, 'deleted'),
(12, 13, 15, NULL, 'uploads/67e131f6a3f6e_LETTER (1).pdf', '2025-04-04 18:20:00', 'asda', NULL, NULL, NULL, 'uploads/67e135556cf14_67dd1b017950a_LETTER (1).pdf', 'yayayy', NULL, NULL, 'deleted'),
(13, 13, 15, NULL, 'uploads/67e13c68514f5_Arduino-CompOrg-Full.pdf', '2025-04-05 19:05:00', 'testing', NULL, NULL, NULL, 'uploads/67e13c8de0596_LETTER (1).pdf', 'checking\r\n', NULL, NULL, 'deleted'),
(14, 13, 15, NULL, 'uploads/67e15d6ebfb95_Lacorte_RESEARCH PAPER .pdf', '2025-03-31 21:30:00', 'Please give some revisions on my paper grammar and punctuations', NULL, NULL, NULL, 'uploads/67e15db090751_GROUP3_SEATWORK-with-ANSWER-KEY.pdf', ' already changed the grammar and punctuations', NULL, NULL, 'deleted'),
(15, 13, 15, NULL, 'uploads/67e289e9a228f_LETTER (1).pdf', '2025-03-31 18:48:00', 'revise', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'deleted'),
(16, 13, 15, NULL, 'uploads/67e295878af59_SAVE.txt', '2025-04-05 20:35:00', 'adfgd', 'Not yet Available', NULL, NULL, NULL, NULL, NULL, NULL, 'deleted'),
(24, 13, 15, NULL, 'uploads/67e39a558049f_67dd1b017950a_LETTER (1).pdf', '2025-04-05 14:10:00', 'pleasee', NULL, NULL, NULL, 'uploads/67e39a6852e0f_67dd1b017950a_LETTER (1).pdf', 'afad', NULL, NULL, 'Completed'),
(26, 13, 18, NULL, 'uploads/67e3bd1d40b87_67dd1b017950a_LETTER (1).pdf', '2025-03-27 16:38:00', 'Please revise this.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `reuploaded_files`
--

CREATE TABLE `reuploaded_files` (
  `id` int(11) NOT NULL,
  `document_id` int(11) NOT NULL,
  `educator_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `comment` text DEFAULT NULL,
  `upload_date` datetime DEFAULT current_timestamp(),
  `rating` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reuploaded_files`
--

INSERT INTO `reuploaded_files` (`id`, `document_id`, `educator_id`, `file_path`, `comment`, `upload_date`, `rating`) VALUES
(1, 27, 11, 'uploads/67de72a99c423_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 'HERE IS YOUR REVISED FILE', '2025-03-22 16:19:53', NULL),
(2, 27, 11, 'uploads/67de73d79d7f3_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 'HERE IS YOUR REVISED FILE', '2025-03-22 16:24:55', NULL),
(3, 27, 11, 'uploads/67de747a8160e_67de6b611d97f_67dd1b017950a_LETTER (1).pdf', 'HERE IS YOUR REVISED FILE', '2025-03-22 16:27:38', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `userss`
--

CREATE TABLE `userss` (
  `id` int(11) NOT NULL,
  `firstname` varchar(50) DEFAULT NULL,
  `lastname` varchar(50) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `education` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `user_as` enum('Admin','Student','Educator') NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `school_name` varchar(255) DEFAULT NULL,
  `last_school_graduated` varchar(255) DEFAULT NULL,
  `occupation` varchar(255) DEFAULT NULL,
  `field_of_expertise` varchar(255) DEFAULT NULL,
  `is_online` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `userss`
--

INSERT INTO `userss` (`id`, `firstname`, `lastname`, `dob`, `education`, `username`, `password`, `email`, `phone`, `user_as`, `profile_picture`, `school_name`, `last_school_graduated`, `occupation`, `field_of_expertise`, `is_online`) VALUES
(4, 'Admin', 'S2A', '2025-02-19', 'Doctor\'s Degree', 'AdminS2A', '$2y$10$b/F6rH6WozPFRk4o6mkz0O3Ud/DUKyIFm2kOexstFFhEtGwobUg3G', 'admin123@gmail.com', '09930065091', 'Admin', '67b552bc9d72f_00A19130-D1D7-4CFA-AFCE-BD1F5735D0CF.jpg', NULL, NULL, NULL, NULL, 1),
(5, 'KC', 'Lacorte', '2025-02-05', 'Undergraduate', 'KC LACORTE', '$2y$10$kVJ/F6d0T0evtXgyQ.J7YuPQiAzMVud0CYusHp5fIF1KRpPZUvSEy', 'kclacorte@gmail.com', '09950806443', 'Admin', '67b6ac8b396c8_364-3646121_technological-university-of-the-philippines-logo.png', NULL, NULL, NULL, NULL, 0),
(9, 'KC', 'Lacorte', '2025-03-06', 'Doctor\'s Degree', 'kc@gmail.com', '$2y$10$lhMB4uOW/NSjmDiMs9/.2e1FzV4LcqwaNc7RJjktpKZXV8oU2Oiaq', 'kc@gmail.com', '092342094724', 'Educator', '67c3f0530d974_export_1732186085264.JPG', NULL, NULL, NULL, NULL, 0),
(10, 'Paul', 'Dominic', '2025-02-26', 'Undergraduate', 'Paul Dom', '$2y$10$Y1H11zGtwARoffw7RPh50eQVsdlyzOIz7UMEWotsqgzSqgKTyZofa', 'pual@gmail.com', '0990790896', 'Student', '67d0e551a86d2_sprockets.jpg', NULL, NULL, NULL, NULL, 1),
(11, 'Mary Pauline', 'Calungsod', '2006-01-19', 'Undergraduate', 'Pau', '$2y$10$PfLpHkf7adi343rt94HSbeZFottJnJLQwatpYGc1vCLQ0yhfpnDFu', 'mp_calungsod@gmail.com', '09224600293', 'Educator', '67dd324f14f2f_kaoruko.png', NULL, NULL, NULL, NULL, 0),
(13, 'Keisi', 'Lacorte', '2004-08-27', 'Undergraduate', 'Keisea', '$2y$10$eg/y2jpiTK9h/mdHH3BaF.0ieVRsdtP9aZkiuE9lKSrg10ccrfAM2', 'keisi@gmail.com', '09183372957', 'Student', '67de5694bc4c8_mimam.png', NULL, NULL, NULL, NULL, 1),
(15, 'Maryy Pau', 'Calungsodd', '2006-01-20', 'Graduated', 'Pau Pau', '$2y$10$QvAeX788atrMelyu1yw98ukr/YrIihNVTpR4TduoT7GGVrh98F7wK', 'mpcalungsod@gmail.com', '09183372957', 'Educator', '67df7839e0d82_kawaiikaoruko.png', NULL, 'TUP-Taguig', 'Information Technology', 'AI Specialist', 1),
(18, 'Richard Ainthony', 'Iddurut', '2004-10-02', 'Graduated', 'Richard Ainthony Iddurut', '$2y$10$6YFVLUg1AanThKy4E5Jn.enPaSR9/c7d7W6SGZP/1uFXsq6o/d.mq', 'richardainthony@gmail.com', '09458363013', 'Educator', '67e2c874db40c_image.png', NULL, NULL, NULL, NULL, 1),
(21, 'kc', 'lac', '2025-04-04', 'Graduated', 'keisi', '$2y$10$Z85W7agUmxq5/nYRYgjBk.oP.pWUlvl8tPDW9s1fG7HTPg0TlAYIi', 'kclacorte27@gmail.com', '09183372957', 'Educator', '67e3b29689737_mimam.png', NULL, NULL, NULL, NULL, 0),
(23, 'Sharwin', 'Marbella', '2015-11-27', 'Grade 9', 'Sherwing', '$2y$10$fmjDCGPKlIasjy0hIiGaUe9VLFLrl7IKOb.50iAMdq3irJ2djh.Vm', 'shar@gmail.com', '09183372957', 'Student', '67e8c9d6e8c7a_AstaYuno.png', 'Lems', NULL, NULL, NULL, 1),
(24, 'Ferdinand', 'Magellan', '2007-12-30', 'College', 'Ferdi', '$2y$10$G05HGzabdfpEeTvDj1g.bed.LyYhoSHg1sKpxTg7.zXn2eEX0QneC', 'ferdimag@gmail.com', '0912832312312', 'Student', '67ece5ec4d35e_Use Case Diagram.drawio (1).png', 'TUP-T', NULL, NULL, NULL, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_document_user_created` (`document_id`,`user_id`,`created_at`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `expert_id` (`educator_id`),
  ADD KEY `fk_documents_hired_expert` (`hired_educator_id`);

--
-- Indexes for table `document_status_history`
--
ALTER TABLE `document_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_id` (`document_id`),
  ADD KEY `changed_by` (`changed_by`);

--
-- Indexes for table `educator`
--
ALTER TABLE `educator`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `educator_documents`
--
ALTER TABLE `educator_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_id` (`document_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `expert_id` (`educator_id`);

--
-- Indexes for table `educator_earnings`
--
ALTER TABLE `educator_earnings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `educator_id` (`educator_id`),
  ADD KEY `rating_id` (`rating_id`),
  ADD KEY `meeting_id` (`meeting_id`);

--
-- Indexes for table `educator_reviews`
--
ALTER TABLE `educator_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expert_id` (`educator_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `expert_id` (`educator_id`);

--
-- Indexes for table `hired_educator`
--
ALTER TABLE `hired_educator`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expert_id` (`educator_id`),
  ADD KEY `fk_hired_student` (`student_id`);

--
-- Indexes for table `login_history`
--
ALTER TABLE `login_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `meeting_requests`
--
ALTER TABLE `meeting_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `educator_id` (`educator_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `payment_history`
--
ALTER TABLE `payment_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `educator_id` (`educator_id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_document_id` (`document_id`),
  ADD KEY `fk_meeting_id` (`meeting_id`),
  ADD KEY `idx_rated_at` (`rated_at`),
  ADD KEY `idx_service_type` (`service_type`),
  ADD KEY `idx_educator_rated` (`educator_id`,`rated_at`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `expert_id` (`educator_id`);

--
-- Indexes for table `reuploaded_files`
--
ALTER TABLE `reuploaded_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_id` (`document_id`),
  ADD KEY `expert_id` (`educator_id`);

--
-- Indexes for table `userss`
--
ALTER TABLE `userss`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=263;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;

--
-- AUTO_INCREMENT for table `document_status_history`
--
ALTER TABLE `document_status_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `educator`
--
ALTER TABLE `educator`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `educator_documents`
--
ALTER TABLE `educator_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `educator_earnings`
--
ALTER TABLE `educator_earnings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `educator_reviews`
--
ALTER TABLE `educator_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hired_educator`
--
ALTER TABLE `hired_educator`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `login_history`
--
ALTER TABLE `login_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=239;

--
-- AUTO_INCREMENT for table `meeting_requests`
--
ALTER TABLE `meeting_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `payment_history`
--
ALTER TABLE `payment_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `reuploaded_files`
--
ALTER TABLE `reuploaded_files`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `userss`
--
ALTER TABLE `userss`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `userss` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_documents_hired_expert` FOREIGN KEY (`hired_educator_id`) REFERENCES `hired_educator` (`id`);

--
-- Constraints for table `document_status_history`
--
ALTER TABLE `document_status_history`
  ADD CONSTRAINT `fk_status_history_document` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`),
  ADD CONSTRAINT `fk_status_history_user` FOREIGN KEY (`changed_by`) REFERENCES `userss` (`id`);

--
-- Constraints for table `educator`
--
ALTER TABLE `educator`
  ADD CONSTRAINT `educator_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `userss` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `educator_documents`
--
ALTER TABLE `educator_documents`
  ADD CONSTRAINT `educator_documents_ibfk_1` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `educator_documents_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `userss` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `educator_documents_ibfk_3` FOREIGN KEY (`educator_id`) REFERENCES `userss` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `educator_earnings`
--
ALTER TABLE `educator_earnings`
  ADD CONSTRAINT `fk_earnings_educator` FOREIGN KEY (`educator_id`) REFERENCES `userss` (`id`),
  ADD CONSTRAINT `fk_earnings_meeting` FOREIGN KEY (`meeting_id`) REFERENCES `meeting_requests` (`id`),
  ADD CONSTRAINT `fk_earnings_rating` FOREIGN KEY (`rating_id`) REFERENCES `ratings` (`id`);

--
-- Constraints for table `educator_reviews`
--
ALTER TABLE `educator_reviews`
  ADD CONSTRAINT `educator_reviews_ibfk_1` FOREIGN KEY (`educator_id`) REFERENCES `userss` (`id`),
  ADD CONSTRAINT `educator_reviews_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `userss` (`id`);

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `userss` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`educator_id`) REFERENCES `userss` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hired_educator`
--
ALTER TABLE `hired_educator`
  ADD CONSTRAINT `fk_hired_student` FOREIGN KEY (`student_id`) REFERENCES `userss` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hired_educator_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `userss` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hired_educator_ibfk_2` FOREIGN KEY (`educator_id`) REFERENCES `userss` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `login_history`
--
ALTER TABLE `login_history`
  ADD CONSTRAINT `login_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `userss` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payment_history`
--
ALTER TABLE `payment_history`
  ADD CONSTRAINT `fk_payment_educator` FOREIGN KEY (`educator_id`) REFERENCES `userss` (`id`);

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `fk_document_id` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_meeting_id` FOREIGN KEY (`meeting_id`) REFERENCES `meeting_requests` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_ratings_document` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `userss` (`id`),
  ADD CONSTRAINT `ratings_ibfk_3` FOREIGN KEY (`educator_id`) REFERENCES `userss` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `requests`
--
ALTER TABLE `requests`
  ADD CONSTRAINT `requests_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `userss` (`id`),
  ADD CONSTRAINT `requests_ibfk_2` FOREIGN KEY (`educator_id`) REFERENCES `userss` (`id`);

--
-- Constraints for table `reuploaded_files`
--
ALTER TABLE `reuploaded_files`
  ADD CONSTRAINT `reuploaded_files_ibfk_1` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`),
  ADD CONSTRAINT `reuploaded_files_ibfk_2` FOREIGN KEY (`educator_id`) REFERENCES `userss` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
