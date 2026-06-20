-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 14, 2026 at 04:32 AM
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
-- Database: `uniconnect`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'master_admin', '$2y$10$7rK79EUTK54P0Qhsh13/EOdKq.pCgN8N0Z/XzG7zP4v.Mh7sBvSWq', '2026-06-08 15:37:31');

-- --------------------------------------------------------

--
-- Table structure for table `chat_groups`
--

CREATE TABLE `chat_groups` (
  `group_id` int(11) NOT NULL,
  `group_name` varchar(100) NOT NULL,
  `created_by` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat_groups`
--

INSERT INTO `chat_groups` (`group_id`, `group_name`, `created_by`, `created_at`) VALUES
(15, 'group1', '0112320232', '2026-06-12 18:57:34'),
(17, 'cs', '0112320230', '2026-06-13 18:39:39');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `comment_text` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `course_code` varchar(50) NOT NULL,
  `course_name` varchar(200) NOT NULL,
  `credit` int(11) NOT NULL DEFAULT 3
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `course_code`, `course_name`, `credit`) VALUES
(1, 'ENGI101', 'Intensive English I', 3),
(2, 'ENGI102', 'Intensive English II', 3),
(3, 'SEEE101', 'Society, Environment and Engineering Ethics', 3),
(4, 'PM101', 'Project Management', 3),
(5, 'PHY101', 'Physics', 3),
(6, 'PHY101L', 'Physics Laboratory', 1),
(7, 'BEE101', 'Biology for Engineers', 3),
(8, 'FCA101', 'Fundamental Calculus', 3),
(9, 'CLA101', 'Calculus and Linear Algebra', 3),
(10, 'CGVA101', 'Coordinate Geometry and Vector Analysis', 3),
(11, 'PS101', 'Probability and Statistics', 3),
(12, 'EC101', 'Electrical Circuits', 3),
(13, 'ELT101', 'Electronics', 3),
(14, 'ELT101L', 'Electronics Laboratory', 1),
(15, 'GC101', 'Green Computing', 3),
(16, 'ICS101', 'Introduction to Computer Systems', 3),
(17, 'SPL101', 'Structured Programming Language', 3),
(18, 'SPL101L', 'Structured Programming Language Laboratory', 1),
(19, 'OOP101', 'Object Oriented Programming', 3),
(20, 'OOP101L', 'Object Oriented Programming Laboratory', 1),
(21, 'AOOP101L', 'Advanced Object Oriented Programming Lab', 1),
(22, 'WEB101', 'Web Programming', 3),
(23, 'MAD101', 'Mobile Application Development', 3),
(24, 'DLD101', 'Digital Logic Design', 3),
(25, 'DLD101L', 'Digital Logic Design Laboratory', 1),
(26, 'CA101', 'Computer Architecture', 3),
(27, 'MMC101', 'Microprocessors and Microcontrollers', 3),
(28, 'MMC101L', 'Microprocessors and Microcontrollers Laboratory', 1),
(29, 'DM101', 'Discrete Mathematics', 3),
(30, 'DSAI101', 'Data Structure and Algorithms I', 3),
(31, 'DSAI101L', 'Data Structure and Algorithms I Laboratory', 1),
(32, 'AI101', 'Artificial Intelligence', 3),
(33, 'AI101L', 'Artificial Intelligence Laboratory', 1),
(34, 'DBMS101', 'Database Management Systems', 3),
(35, 'DBMS101L', 'Database Management Systems Laboratory', 1);

-- --------------------------------------------------------

--
-- Table structure for table `course_connections`
--

CREATE TABLE `course_connections` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `semester` varchar(30) NOT NULL,
  `course_code` varchar(50) NOT NULL,
  `section` varchar(10) NOT NULL,
  `connected_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_connections`
--

INSERT INTO `course_connections` (`id`, `student_id`, `semester`, `course_code`, `section`, `connected_at`) VALUES
(9, '0112330022', '', 'AI101', 'D', '2026-06-09 23:16:23'),
(13, '0112330009', 'Summer 2026', 'CA101', 'A', '0000-00-00 00:00:00'),
(16, '0112320233', 'Summer 2026', 'AI101', 'C', '2026-06-13 17:11:23'),
(17, '0112320232', 'Summer 2026', 'AI101', 'C', '2026-06-13 17:11:23'),
(19, '0112320233', 'Summer 2026', 'CA101', 'B', '2026-06-13 17:18:29'),
(20, '0112320232', 'Summer 2026', 'CA101', 'B', '2026-06-13 17:19:04'),
(21, '0112320235', 'Summer 2026', 'CA101', 'B', '2026-06-13 17:22:37'),
(22, '0112330235', 'Summer 2026', 'CA101', 'B', '2026-06-14 00:01:07'),
(23, '01122022', 'Summer 2026', 'CA101', 'B', '2026-06-14 06:19:33');

-- --------------------------------------------------------

--
-- Table structure for table `course_sections`
--

CREATE TABLE `course_sections` (
  `id` int(11) NOT NULL,
  `semester` varchar(30) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `section_name` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_sections`
--

INSERT INTO `course_sections` (`id`, `semester`, `course_code`, `section_name`) VALUES
(1, '', 'AI101', 'A '),
(2, '', 'AI101', 'B'),
(3, '', 'AI101', 'C'),
(4, 'Summer 2026', 'AI101', 'A '),
(5, 'Summer 2026', 'AI101', 'B'),
(6, 'Summer 2026', 'AI101', 'C'),
(7, 'Summer 2026', 'AI101', 'D'),
(8, 'Summer 2026', 'AI101', 'F'),
(9, 'Summer 2026', 'CA101', 'A'),
(10, 'Summer 2026', 'CA101', 'B'),
(11, 'Summer 2026', 'CA101', 'C'),
(12, 'Summer 2026', 'CA101', 'D'),
(13, 'Summer 2026', 'CA101', 'F');

-- --------------------------------------------------------

--
-- Table structure for table `group_members`
--

CREATE TABLE `group_members` (
  `group_id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `joined_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group_members`
--

INSERT INTO `group_members` (`group_id`, `student_id`, `joined_at`) VALUES
(15, '0112320232', '2026-06-13 00:57:34'),
(15, '0112320233', '2026-06-13 00:57:45'),
(15, '0112320235', '2026-06-13 17:56:04'),
(17, '0112320230', '2026-06-14 00:39:39'),
(17, '0112320233', '2026-06-14 00:39:56'),
(17, '0112320232', '2026-06-14 00:40:08');

-- --------------------------------------------------------

--
-- Table structure for table `group_messages`
--

CREATE TABLE `group_messages` (
  `gmsg_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `sender_id` varchar(50) NOT NULL,
  `message_text` text NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group_messages`
--

INSERT INTO `group_messages` (`gmsg_id`, `group_id`, `sender_id`, `message_text`, `file_path`, `file_type`, `sent_at`) VALUES
(16, 15, '0112320232', 'hi', '', '', '2026-06-12 18:57:49'),
(17, 15, '0112320233', 'hi', '', '', '2026-06-12 18:58:05'),
(18, 17, '0112320230', 'hi', '', '', '2026-06-13 18:40:02'),
(19, 17, '0112320232', 'hello', '', '', '2026-06-13 18:40:38'),
(20, 17, '0112320232', '', 'uploads/1781376047_wc1728096.jpg', 'jpg', '2026-06-13 18:40:47');

-- --------------------------------------------------------

--
-- Table structure for table `hub_direct_messages`
--

CREATE TABLE `hub_direct_messages` (
  `id` int(11) NOT NULL,
  `course_code` varchar(50) NOT NULL,
  `semester` varchar(50) NOT NULL,
  `section` varchar(20) NOT NULL,
  `sender_id` varchar(50) NOT NULL,
  `sender_name` varchar(100) NOT NULL,
  `receiver_id` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hub_messages`
--

CREATE TABLE `hub_messages` (
  `id` int(11) NOT NULL,
  `semester` varchar(50) NOT NULL,
  `course_code` varchar(50) NOT NULL,
  `section` varchar(10) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hub_messages`
--

INSERT INTO `hub_messages` (`id`, `semester`, `course_code`, `section`, `student_id`, `message`, `created_at`) VALUES
(1, 'Summer 2026', 'AI101', 'A', '0112330009', 'hi', '2026-06-10 05:37:36'),
(2, 'Summer 2026', 'AI101', 'A', '0112320232', 'hi', '2026-06-13 11:01:36'),
(3, 'Summer 2026', 'AI101', 'C', '0112320233', 'hi', '2026-06-13 11:07:01'),
(4, 'Summer 2026', 'AI101', 'C', '0112320232', 'hi', '2026-06-13 11:08:12'),
(5, 'Summer 2026', 'AI101', 'C', '0112320233', 'hello', '2026-06-13 11:18:14'),
(6, 'Summer 2026', 'CA101', 'B', '0112320233', '🎉 muntasir ahmed created/joined the Section B hub! You\'re the first member here.', '2026-06-13 11:18:29'),
(7, 'Summer 2026', 'CA101', 'B', '0112320233', 'hi', '2026-06-13 11:18:49'),
(8, 'Summer 2026', 'CA101', 'B', '0112320232', '🎉 Jisanullah Siddique has joined the Section B hub! Say hi to your new coursemate (2 members now).', '2026-06-13 11:19:04'),
(9, 'Summer 2026', 'CA101', 'B', '0112320232', 'hi', '2026-06-13 11:19:16'),
(10, 'Summer 2026', 'CA101', 'B', '0112320235', '🎉 Hisham Hasan has joined the Section B hub! Say hi to your new coursemate (3 members now).', '2026-06-13 11:22:37'),
(11, 'Summer 2026', 'CA101', 'B', '0112320235', 'hi', '2026-06-13 11:22:45'),
(12, 'Summer 2026', 'CA101', 'B', '0112330235', '🎉 Siam Sultan has joined the Section B hub! Say hi to your new coursemate (4 members now).', '2026-06-13 18:01:07'),
(13, 'Summer 2026', 'CA101', 'B', '01122022', '🎉 Adman Nabid has joined the Section B hub! Say hi to your new coursemate (5 members now).', '2026-06-14 00:19:33');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` varchar(50) NOT NULL,
  `receiver_id` varchar(50) NOT NULL,
  `message_text` text NOT NULL,
  `sent_at` datetime NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `file_type` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message_text`, `sent_at`, `file_path`, `file_type`) VALUES
(1, '0112330009', '0112330022', 'hi', '2026-06-03 21:25:56', NULL, NULL),
(2, '0112330022', '0112330009', 'hi', '2026-06-03 21:48:04', '', ''),
(3, '0112330022', '0112330009', '', '2026-06-03 21:48:30', 'uploads/1780501710_tommy.jpg', 'jpg'),
(4, '0112330022', '0112330009', '', '2026-06-06 20:24:27', 'uploads/1780755867_tommy.jpg', 'jpg'),
(5, '0112330022', '0112330009', 'hi', '2026-06-06 20:31:05', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `message_votes`
--

CREATE TABLE `message_votes` (
  `id` int(11) NOT NULL,
  `message_id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `vote_type` enum('up','down') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message_votes`
--

INSERT INTO `message_votes` (`id`, `message_id`, `user_id`, `vote_type`) VALUES
(1, 1, '0112330022', 'up'),
(2, 4, '0112330022', 'up');

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `note_id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `course_id` int(11) NOT NULL,
  `exam_type` enum('midterm','final','quiz','assignment','other') NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `thumbnail_path` varchar(255) DEFAULT NULL,
  `download_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`note_id`, `user_id`, `title`, `description`, `course_id`, `exam_type`, `file_path`, `thumbnail_path`, `download_count`, `created_at`) VALUES
(1, '0112330022', 'final notes', NULL, 33, 'midterm', 'file:///G:/My%20Drive/A%20First%20Course%20in%20Differential%20Equations%20with%20Application-Dennis_G._Zill,%2010th%20ed.pdf', NULL, 0, '2026-05-26 11:32:43'),
(2, '0112330022', 'uniconnect_view', NULL, 35, 'midterm', 'file:///C:/Users/Sayma%20Akter%20Safa/OneDrive/Pictures/Screenshots/Screenshot%20(319).png', NULL, 0, '2026-05-26 11:34:27'),
(3, '0112330022', 'jijij', NULL, 32, 'midterm', 'file:///G:/My%20Drive/A%20First%20Course%20in%20Differential%20Equations%20with%20Application-Dennis_G._Zill,%2010th%20ed.pdf', NULL, 0, '2026-06-07 07:08:57');

-- --------------------------------------------------------

--
-- Table structure for table `note_reviews`
--

CREATE TABLE `note_reviews` (
  `review_id` int(11) NOT NULL,
  `note_id` int(11) NOT NULL,
  `reviewer_id` varchar(50) NOT NULL,
  `rating_category` enum('very_helpful','average','not_helpful') NOT NULL,
  `review_text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `sender_id` varchar(50) DEFAULT NULL,
  `type` enum('like_post','comment_post','reply_comment','new_pm','new_note_upload','note_reviewed','reputation_gained','class_reminder','system_announcement') NOT NULL,
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `post_id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `content` text NOT NULL,
  `post_image_url` varchar(255) DEFAULT NULL,
  `category` enum('general','academic','buy-sell','lost-found') NOT NULL DEFAULT 'general',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `media_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`post_id`, `user_id`, `content`, `post_image_url`, `category`, `created_at`, `media_path`) VALUES
(2, '0112330022', 'hi!!!', NULL, 'general', '2026-05-30 13:43:16', ''),
(3, '0112330022', 'picture', NULL, 'general', '2026-05-30 13:52:07', 'uploads/1780149127_6a1aeb875f680.jpg'),
(4, '0112330022', 'picture', NULL, 'general', '2026-05-30 13:53:47', 'uploads/1780149227_6a1aebeb5c468.jpg'),
(5, '0112330009', 'life is so peramoy', NULL, 'general', '2026-06-03 15:55:43', ''),
(6, '0112330022', 'hi', NULL, 'general', '2026-06-06 14:31:55', ''),
(7, '0112330022', 'hlw world', NULL, 'general', '2026-06-07 05:34:47', 'uploads/1780810487_6a2502f7d83b2.jpg'),
(8, '0112320232', 'Cybertron', NULL, 'general', '2026-06-13 16:19:47', 'uploads/1781367587_6a2d83239e3ed.jpg'),
(9, '0112330235', '#OptimusPrime', NULL, 'general', '2026-06-13 18:04:37', 'uploads/1781373877_6a2d9bb5ca7df.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `post_comments`
--

CREATE TABLE `post_comments` (
  `comment_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `comment_text` text NOT NULL,
  `commented_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post_comments`
--

INSERT INTO `post_comments` (`comment_id`, `post_id`, `user_id`, `comment_text`, `commented_at`) VALUES
(1, 3, '0112330022', 'nice', '2026-05-30 13:53:10'),
(3, 6, '0112330022', 'nice', '2026-06-07 07:12:14');

-- --------------------------------------------------------

--
-- Table structure for table `post_likes`
--

CREATE TABLE `post_likes` (
  `like_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post_likes`
--

INSERT INTO `post_likes` (`like_id`, `post_id`, `user_id`, `created_at`) VALUES
(2, 2, '0112330022', '2026-05-30 13:52:56'),
(3, 3, '0112330022', '2026-05-30 13:53:01'),
(4, 5, '0112330009', '2026-06-03 15:55:57');

-- --------------------------------------------------------

--
-- Table structure for table `reputation_votes`
--

CREATE TABLE `reputation_votes` (
  `id` int(11) NOT NULL,
  `voter_id` varchar(50) NOT NULL,
  `target_id` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `routine`
--

CREATE TABLE `routine` (
  `routine_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `section` varchar(10) NOT NULL,
  `day_of_week` enum('sunday','monday','tuesday','wednesday','thursday','friday','saturday') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `room_number` varchar(10) NOT NULL,
  `is_exam` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `section_messages`
--

CREATE TABLE `section_messages` (
  `id` int(11) NOT NULL,
  `course_code` varchar(50) NOT NULL,
  `section` varchar(10) NOT NULL,
  `sender_id` varchar(50) NOT NULL,
  `message_text` text NOT NULL,
  `sent_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `section_messages`
--

INSERT INTO `section_messages` (`id`, `course_code`, `section`, `sender_id`, `message_text`, `sent_at`) VALUES
(1, 'DBMS101', 'A', '0112330009', 'hi', '2026-06-04 23:52:07'),
(2, 'DBMS101', 'A', '0112330022', 'hii', '2026-06-06 20:30:16'),
(3, 'DBMS101', 'A', '0112330022', 'hi', '2026-06-07 13:02:32'),
(4, 'DBMS101', 'A', '0112330009', 'hi', '2026-06-07 13:03:29');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `skill_id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `skill_name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `student_id` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `department` varchar(50) NOT NULL,
  `reputation_points` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `trimester` varchar(20) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `profile_completion` tinyint(4) DEFAULT 0,
  `status` varchar(255) DEFAULT 'Offline now',
  `reputation_score` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`student_id`, `full_name`, `email`, `password`, `department`, `reputation_points`, `created_at`, `trimester`, `profile_picture`, `bio`, `profile_completion`, `status`, `reputation_score`) VALUES
('01122022', 'Adman Nabid', 'nabid2020@bscse.uiu.ac.bd', '$2y$10$RCZ8gF29q3Uu3GOdgsIqheRvwBFUHw6x3NbvYQDGC4P.5FbdrwNgy', 'CSE', 0, '2026-06-14 00:18:56', 'Summer 2026', NULL, NULL, 0, 'Offline now', 0),
('0112320230', 'mustafizur Rahman Shebab', 'Shebab2020@bscse.uiu.ac.bd', '$2y$10$hnkI4grpL.Ncnfh9S1.zHeL0yCzIK9.NcD8/F9pdB7uvVvEBFSrla', 'CSE', 0, '2026-06-13 18:34:58', 'Summer 2026', NULL, NULL, 0, 'Offline now', 0),
('0112320232', 'Jisanullah Siddique', 'jisan2020@bscse.uiu.ac.bd', '$2y$10$8izbedlJDd/WZRoM5HQJCujd79CslEx6TOnj5kbhktNFYIT/IeiJG', 'CSE', 0, '2026-06-10 10:30:54', 'Fall 2026', NULL, NULL, 0, 'Active now', 0),
('0112320233', 'muntasir ahmed', 'muntasir2020@bscse.uiu.ac.bd', '$2y$10$D8SXHMog4vxIARvjkytJA.c0DgDzUpphFa3jkhJTCjA2YVyRJBx0e', 'CSE', 0, '2026-06-11 18:22:12', 'Summer 2026', NULL, NULL, 0, 'Offline now', 0),
('0112320235', 'Hisham Hasan', 'hisam2020@bscse.uiu.ac.bd', '$2y$10$GHvXSHYw1fkJ8m/zpSV2UuS8LUYVPThSe5e3G8N8Rmiop76JXVJ0K', 'CSE', 0, '2026-06-13 11:22:14', 'Spring 2026', NULL, NULL, 0, 'Offline now', 0),
('0112330009', 'oishi jahan', 'ojahan2330009@bscse.uiu.ac.bd', '$2y$10$WQBgCVRliFUFQ77R5Motn.D6Qi1PK0lpS4Jeo.O61.t1kFWCgA4Hu', 'CSE', 10, '2026-06-03 04:09:45', 'Fall 2023', NULL, NULL, 0, 'Offline now', 0),
('0112330022', 'Sayma Akter', 'sakter2330022@bscse.uiu.ac.bd', '$2y$10$4zoiHLciRjLQvEh8lc4/neywDMRiLub6oscSILN4rUnEhD6yw0sKi', 'CSE', 30, '2026-05-26 05:03:33', 'Spring 2026', NULL, NULL, 0, 'Offline now', 0),
('0112330033', 'Oboni Noor', 'noor2330033@bscse.uiu.ac.bd', '$2y$10$a.uWXbDDwObnOYD/1zrA..oZqFP//0VJ8bjwn8jyu6cU5AthOxGvK', 'CSE', 0, '2026-06-10 05:40:30', 'Fall 2023', NULL, NULL, 0, 'Offline now', 0),
('0112330235', 'Siam Sultan', 'siam2020@bscse.uiu.ac.bd', '$2y$10$rKq5a9Dg42jqTu/e2zA64.59knH1Xl3v6eUpz6yQ4zu6auz5eWEDi', 'CSE', 0, '2026-06-13 17:58:20', 'Spring 2026', NULL, NULL, 0, 'Offline now', 0),
('0112350235', 'mustafizur Rahman', 'mustafizur202@bscse.uiu.ac.bd', '$2y$10$afMQtxM7LiOqneKmQrchPuUwjHGuh/BluVnKWJMmGoDeq1DPlOgou', 'CSE', 0, '2026-06-13 18:29:22', 'Spring 2026', NULL, NULL, 0, 'Offline now', 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_courses`
--

CREATE TABLE `user_courses` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `course_id` int(11) NOT NULL,
  `section` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_courses`
--

INSERT INTO `user_courses` (`id`, `student_id`, `course_id`, `section`) VALUES
(1, '0112330022', 33, 'G'),
(2, '0112330009', 33, 'G'),
(3, '0112330022', 9, 'B'),
(4, '0112330022', 10, 'N'),
(5, '0112330009', 9, 'N'),
(6, '0112330022', 7, 'A');

-- --------------------------------------------------------

--
-- Table structure for table `user_courses_profile`
--

CREATE TABLE `user_courses_profile` (
  `user_course_profile_id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `course_id` int(11) NOT NULL,
  `section` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_courses_profile`
--

INSERT INTO `user_courses_profile` (`user_course_profile_id`, `user_id`, `course_id`, `section`) VALUES
(1, '0112330022', 7, 'B'),
(2, '0112330022', 33, 'G');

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
-- Indexes for table `chat_groups`
--
ALTER TABLE `chat_groups`
  ADD PRIMARY KEY (`group_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `fk_comments_post_id` (`post_id`),
  ADD KEY `fk_comments_user_id` (`user_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD UNIQUE KEY `course_code` (`course_code`);

--
-- Indexes for table `course_connections`
--
ALTER TABLE `course_connections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course_sections`
--
ALTER TABLE `course_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_code` (`course_code`);

--
-- Indexes for table `group_members`
--
ALTER TABLE `group_members`
  ADD KEY `group_id` (`group_id`);

--
-- Indexes for table `group_messages`
--
ALTER TABLE `group_messages`
  ADD PRIMARY KEY (`gmsg_id`),
  ADD KEY `group_id` (`group_id`);

--
-- Indexes for table `hub_direct_messages`
--
ALTER TABLE `hub_direct_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_thread` (`course_code`,`semester`,`section`,`sender_id`,`receiver_id`);

--
-- Indexes for table `hub_messages`
--
ALTER TABLE `hub_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message_votes`
--
ALTER TABLE `message_votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_message_vote` (`message_id`,`user_id`);

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`note_id`),
  ADD KEY `fk_notes_user_id` (`user_id`),
  ADD KEY `fk_notes_course_id` (`course_id`);

--
-- Indexes for table `note_reviews`
--
ALTER TABLE `note_reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD UNIQUE KEY `note_id` (`note_id`,`reviewer_id`),
  ADD KEY `fk_note_reviews_reviewer_id` (`reviewer_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `fk_notifications_user_id` (`user_id`),
  ADD KEY `fk_notifications_sender_id` (`sender_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `fk_posts_user_id` (`user_id`);

--
-- Indexes for table `post_comments`
--
ALTER TABLE `post_comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `post_likes`
--
ALTER TABLE `post_likes`
  ADD PRIMARY KEY (`like_id`),
  ADD UNIQUE KEY `post_id` (`post_id`,`user_id`),
  ADD KEY `fk_post_likes_user_id` (`user_id`);

--
-- Indexes for table `reputation_votes`
--
ALTER TABLE `reputation_votes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `routine`
--
ALTER TABLE `routine`
  ADD PRIMARY KEY (`routine_id`),
  ADD KEY `fk_routine_course_id` (`course_id`);

--
-- Indexes for table `section_messages`
--
ALTER TABLE `section_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`skill_id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`skill_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_courses`
--
ALTER TABLE `user_courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `user_courses_profile`
--
ALTER TABLE `user_courses_profile`
  ADD PRIMARY KEY (`user_course_profile_id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`course_id`,`section`),
  ADD KEY `fk_ucp_course_id` (`course_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `chat_groups`
--
ALTER TABLE `chat_groups`
  MODIFY `group_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `course_connections`
--
ALTER TABLE `course_connections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `course_sections`
--
ALTER TABLE `course_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `group_messages`
--
ALTER TABLE `group_messages`
  MODIFY `gmsg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `hub_direct_messages`
--
ALTER TABLE `hub_direct_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hub_messages`
--
ALTER TABLE `hub_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `message_votes`
--
ALTER TABLE `message_votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `note_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `note_reviews`
--
ALTER TABLE `note_reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `post_comments`
--
ALTER TABLE `post_comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `post_likes`
--
ALTER TABLE `post_likes`
  MODIFY `like_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `reputation_votes`
--
ALTER TABLE `reputation_votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `routine`
--
ALTER TABLE `routine`
  MODIFY `routine_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `section_messages`
--
ALTER TABLE `section_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `skill_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_courses`
--
ALTER TABLE `user_courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user_courses_profile`
--
ALTER TABLE `user_courses_profile`
  MODIFY `user_course_profile_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `fk_comments_post_id` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_comments_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `course_sections`
--
ALTER TABLE `course_sections`
  ADD CONSTRAINT `course_sections_ibfk_1` FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`) ON DELETE CASCADE;

--
-- Constraints for table `group_members`
--
ALTER TABLE `group_members`
  ADD CONSTRAINT `group_members_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `chat_groups` (`group_id`) ON DELETE CASCADE;

--
-- Constraints for table `group_messages`
--
ALTER TABLE `group_messages`
  ADD CONSTRAINT `group_messages_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `chat_groups` (`group_id`) ON DELETE CASCADE;

--
-- Constraints for table `notes`
--
ALTER TABLE `notes`
  ADD CONSTRAINT `fk_notes_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_notes_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `note_reviews`
--
ALTER TABLE `note_reviews`
  ADD CONSTRAINT `fk_note_reviews_note_id` FOREIGN KEY (`note_id`) REFERENCES `notes` (`note_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_note_reviews_reviewer_id` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_sender_id` FOREIGN KEY (`sender_id`) REFERENCES `users` (`student_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_notifications_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `fk_posts_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `post_comments`
--
ALTER TABLE `post_comments`
  ADD CONSTRAINT `post_comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `post_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `post_likes`
--
ALTER TABLE `post_likes`
  ADD CONSTRAINT `fk_post_likes_post_id` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_post_likes_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `routine`
--
ALTER TABLE `routine`
  ADD CONSTRAINT `fk_routine_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE;

--
-- Constraints for table `skills`
--
ALTER TABLE `skills`
  ADD CONSTRAINT `fk_skills_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_courses`
--
ALTER TABLE `user_courses`
  ADD CONSTRAINT `user_courses_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_courses_profile`
--
ALTER TABLE `user_courses_profile`
  ADD CONSTRAINT `fk_ucp_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ucp_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`student_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
