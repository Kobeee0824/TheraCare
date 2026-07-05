-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 02, 2025 at 03:32 PM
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
-- Database: `db_theracare`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments_tbl`
--

CREATE TABLE `appointments_tbl` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `datepicked` date NOT NULL,
  `timeslot` varchar(20) NOT NULL,
  `status` enum('pending','accepted','rejected','cancelled','completed') NOT NULL,
  `dateCreated` datetime DEFAULT current_timestamp(),
  `dateUpdated` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `grade_level` varchar(50) DEFAULT NULL,
  `accepted_by` varchar(255) DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `reason` varchar(255) NOT NULL,
  `diagnosis_notes` text DEFAULT NULL,
  `diagnosis_by` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments_tbl`
--

INSERT INTO `appointments_tbl` (`id`, `username`, `datepicked`, `timeslot`, `status`, `dateCreated`, `dateUpdated`, `first_name`, `last_name`, `grade_level`, `accepted_by`, `rejection_reason`, `reason`, `diagnosis_notes`, `diagnosis_by`) VALUES
(141, '2023-001', '2025-05-01', '10:00 AM - 11:00 AM', 'completed', '2025-05-11 13:57:48', '2025-08-10 12:02:59', 'Juan', 'Cruz', '11', 'GC-004', NULL, 'Anxiety', 'iltgiyutyliuy', 'GC-004'),
(142, '2023-001', '2025-05-02', '03:00 PM - 04:00 PM', 'rejected', '2025-05-11 13:58:07', '2025-05-14 22:09:36', 'Juan', 'Cruz', '11', 'GC-001', 'No', 'Career Counseling', NULL, NULL),
(143, '2023-001', '2025-06-05', '01:00 PM - 02:00 PM', 'accepted', '2025-05-11 13:58:32', '2025-08-10 14:10:28', 'Juan', 'Cruz', '11', 'GC-001', NULL, 'Self-Esteem', NULL, NULL),
(145, '2023-001', '2025-08-15', '02:00 PM - 03:00 PM', 'cancelled', '2025-05-11 13:58:50', '2025-05-15 22:25:08', 'Juan', 'Cruz', '11', NULL, NULL, 'Relationship Issues', NULL, NULL),
(146, '2023-002', '2025-05-30', '02:00 PM - 03:00 PM', 'completed', '2025-05-11 13:59:17', '2025-08-10 12:01:39', 'Michael', 'Blender', '12', 'GC-004', NULL, 'Anxiety', 'may anklelities sa left foot', 'GC-004'),
(147, '2023-002', '2025-06-09', '11:00 AM - 12:00 PM', 'accepted', '2025-05-11 13:59:25', '2025-08-10 12:00:27', 'Michael', 'Blender', '12', 'GC-004', NULL, 'Self-Esteem', NULL, NULL),
(148, '2023-002', '2025-08-08', '08:00 AM - 09:00 AM', 'completed', '2025-05-11 13:59:33', '2025-08-10 12:00:40', 'Michael', 'Blender', '12', 'GC-004', NULL, 'Relationship Issues', 'i dunnoi', 'GC-004'),
(149, '2023-002', '2025-05-28', '11:00 AM - 12:00 PM', 'completed', '2025-05-11 13:59:40', '2025-08-10 11:59:50', 'Michael', 'Blender', '12', 'GC-004', NULL, 'Career Counseling', '', 'GC-004'),
(150, '2023-002', '2025-11-21', '10:00 AM - 11:00 AM', 'rejected', '2025-05-11 13:59:50', '2025-05-11 14:01:06', 'Michael', 'Blender', '12', 'GC-001', 'Sorry I cannot', 'Depression', NULL, NULL),
(151, '2023-002', '2025-09-10', '08:00 AM - 09:00 AM', 'completed', '2025-05-11 14:00:06', '2025-08-10 11:40:38', 'Michael', 'Blender', '12', 'GC-001', NULL, 'Anxiety', 'Hi', 'GC-001'),
(152, '2023-003', '2025-05-01', '02:00 PM - 03:00 PM', 'rejected', '2025-05-14 22:03:11', '2025-05-14 22:10:24', 'They', 'View', '11', 'GC-001', 'No', 'Depression', NULL, NULL),
(153, 'GC-003', '2025-05-01', '11:00 AM - 12:00 PM', 'accepted', '2025-05-15 21:34:05', '2025-08-08 02:23:45', 'Carl', 'Towns', NULL, 'GC-003', NULL, 'Anxiety', NULL, NULL),
(154, '2023-001', '2025-05-02', '04:00 PM - 05:00 PM', 'accepted', '2025-05-17 04:14:11', '2025-08-08 02:23:43', 'Juan', 'Cruz', '11', 'GC-003', NULL, 'Anxiety', NULL, NULL),
(155, '2023-009', '2025-05-16', '11:00 AM - 12:00 PM', 'accepted', '2025-05-18 09:12:38', '2025-05-18 09:12:56', 'Kiele', 'hernandez', '12', 'GC-001', NULL, 'Depression', NULL, NULL),
(157, '2023-009', '2025-05-23', '08:00 AM - 09:00 AM', 'accepted', '2025-05-18 09:26:36', '2025-05-18 09:26:52', 'Kiele', 'hernandez', '12', 'GC-001', NULL, 'Relationship Issues', NULL, NULL),
(159, '2023-009', '2025-05-27', '11:00 AM - 12:00 PM', 'completed', '2025-05-18 10:13:08', '2025-08-15 14:20:19', 'Kiele', 'hernandez', '12', 'GC-001', NULL, 'Depression', 'test', 'GC-001'),
(160, '2023-009', '2025-05-19', '01:00 PM - 02:00 PM', 'completed', '2025-05-18 10:55:15', '2025-08-09 12:49:50', 'Kiele', 'hernandez', '12', 'GC-001', NULL, 'Anxiety', 'check', 'GC-001'),
(165, '2023-004', '2025-08-13', '08:00 AM - 09:00 AM', 'completed', '2025-08-09 13:11:37', '2025-08-09 13:29:55', 'Le', 'James', '10', 'GC-001', NULL, 'test', 'test1', 'GC-001'),
(166, '2023-004', '2025-08-25', '04:00 PM - 05:00 PM', 'completed', '2025-08-09 13:32:27', '2025-08-09 13:33:35', 'Le', 'James', '10', 'GC-001', NULL, 'check', 'check', 'GC-001'),
(167, '2023-045', '2025-08-14', '01:00 PM - 02:00 PM', 'completed', '2025-08-10 11:42:39', '2025-08-10 11:44:03', 'Gian', 'Gloco', '9', 'GC-001', NULL, 'Career Counseling', 'May ubo sa utak', 'GC-001'),
(168, '2023-004', '2025-08-22', '11:00 AM - 12:00 PM', 'accepted', '2025-08-10 12:09:21', '2025-08-10 12:09:44', 'Le', 'James', '10', 'GC-004', NULL, 'I h8 myself', NULL, NULL),
(169, '2023-045', '2025-10-16', '01:00 PM - 02:00 PM', 'completed', '2025-08-10 12:22:33', '2025-08-10 13:53:06', 'Gian', 'Gloco', '9', 'GC-004', NULL, 'Anxiety', 'wala', 'GC-004'),
(170, '2023-045', '2025-08-28', '03:00 PM - 04:00 PM', 'completed', '2025-08-10 13:50:17', '2025-08-10 13:51:59', 'Gian', 'Gloco', '9', 'GC-004', NULL, 'Relationship Issues', 'mnisadas', 'GC-004'),
(171, '2023-004', '2025-08-28', '04:00 PM - 05:00 PM', 'completed', '2025-08-15 11:11:20', '2025-08-15 11:12:26', 'Le', 'James', '10', 'GC-001', NULL, 'just talk', 'based on our consultation, you are ...', 'GC-001'),
(172, '2023-004', '2025-08-25', '08:00 AM - 09:00 AM', 'completed', '2025-08-15 13:53:59', '2025-08-15 13:57:31', 'Le', 'James', '10', 'GC-001', NULL, 'nervous', 'based on our consultation, you are doing good!', 'GC-001'),
(173, '2023-004', '2025-09-25', '08:00 AM - 09:00 AM', 'cancelled', '2025-09-11 10:02:49', '2025-09-11 10:02:54', 'Le', 'James', '10', NULL, NULL, 'test', NULL, NULL),
(174, '2023-004', '2025-09-25', '08:00 AM - 09:00 AM', 'accepted', '2025-09-11 10:03:06', '2025-09-11 10:03:22', 'Le', 'James', '10', 'GC-001', NULL, 'test', NULL, NULL),
(175, '2023-045', '2025-09-29', '02:00 PM - 03:00 PM', 'accepted', '2025-09-27 01:24:25', '2025-09-27 01:24:41', 'Gian', 'Gloco', '9', 'GC-004', NULL, 'Testing 9/27/2025', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `community_blog_tbl`
--

CREATE TABLE `community_blog_tbl` (
  `blog_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `content` text NOT NULL,
  `timestamp` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `community_blog_tbl`
--

INSERT INTO `community_blog_tbl` (`blog_id`, `username`, `content`, `timestamp`) VALUES
(27, '2023-001', 'Hi', '2025-05-03 23:27:45'),
(28, '2023-001', 'Hello', '2025-05-03 23:27:57'),
(29, '2023-001', 'surjfjfkdljfklsdjflksajdflksdjfskldjfsdkljfsdkljfsdlkjfsdklfjskljfskdljfskldfjsklfjsdklfjsklfjsdklfjsklfjskldfjsdklfjsdklfjsdklfjskldfjsdkljfsdklfjlskdfjslkdfjsliodkfjskldfjskldfjsdklfjsdklfljsdfsdlakfjlaskdfjsdklfjasdlfjasdoifjasdiofusarioftguweritguwriotuw4triw-0WTRU24iyt358yt79rtiqpour9preqwyuetrohgpJWIORTH7W4YT084548GH0EKJitkhwutyh', '2025-05-04 07:59:27'),
(30, '2023-001', 'SDTAVOPG;8IREYP9AEURY9PAERTYABERP9EQABRTHHHHHHQHAQAQAQAQAQAQ;QQQQQQQ;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;QEARP8TYPAE58IH0PE58IAY\'P0WI5Y0PA9850PSI\'50PYIS5PO\'Y\'IOSR5POEY9SR5P;O\'Y9\'S4P;4SSS4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4', '2025-05-04 07:59:57'),
(32, '2023-002', 'omg im so happpyyy!!!! testing', '2025-05-05 16:16:00'),
(33, '2023-001', 'hello asnflsjdnglkjsrdhfglieru jnoie5u4ty8o54u7il jnb l kqe uop9', '2025-05-05 20:48:06'),
(41, '2023-003', 'hellooo', '2025-05-14 22:01:31'),
(42, '2023-001', 'helllooo pooooo', '2025-05-16 01:03:28'),
(44, '2023-001', 'hellol!', '2025-05-17 03:31:01'),
(45, '2023-001', 'K ! l l', '2025-05-18 10:49:00'),
(46, '2023-001', 'HELLO GOODMORNING', '2025-05-18 10:49:54'),
(47, 'GC-001', 'good mornminmg', '2025-08-08 03:03:31'),
(48, 'GC-004', 'Heloooo', '2025-08-10 12:13:22'),
(50, 'ADMIN-002', 'few more days before school :)', '2025-08-15 12:28:55'),
(2183, 'I am struggling with anxiety and need support from', 'js_test_1758433334', '2025-09-21 13:42:14'),
(2184, 'Mental health resources have been helpful for my r', 'js_test_1758433334', '2025-09-21 13:42:14'),
(2185, 'Therapy sessions are making a difference in my lif', 'js_test_1758433334', '2025-09-21 13:42:14'),
(2186, 'Looking for wellness tips to manage daily stress', 'js_test_1758433334', '2025-09-21 13:42:14'),
(2187, 'Community support has been amazing during difficul', 'js_test_1758433334', '2025-09-21 13:42:14'),
(2188, 'Need advice on coping with anxiety and depression', 'js_test_1758433334', '2025-09-21 13:42:14'),
(2189, 'Wellness journey has been challenging but rewardin', 'js_test_1758433334', '2025-09-21 13:42:14'),
(2190, 'Mental health awareness is important for everyone', 'js_test_1758433334', '2025-09-21 13:42:14'),
(2191, 'ANXIETY is affecting my daily life', 'case_test_1758433334', '2025-09-21 13:42:14'),
(2192, 'Mental Health resources are available', 'case_test_1758433334', '2025-09-21 13:42:14'),
(2193, 'THERAPY sessions help with recovery', 'case_test_1758433334', '2025-09-21 13:42:14'),
(2194, 'Wellness tips for STRESS management', 'case_test_1758433334', '2025-09-21 13:42:14'),
(2195, 'I am struggling with anxiety disorders', 'partial_test_1758433334', '2025-09-21 13:42:14'),
(2196, 'Mental health awareness is important', 'partial_test_1758433334', '2025-09-21 13:42:14'),
(2197, 'Therapy sessions are helpful', 'partial_test_1758433334', '2025-09-21 13:42:14'),
(2198, 'Wellness programs are available', 'partial_test_1758433334', '2025-09-21 13:42:14'),
(2199, 'Community support groups exist', 'partial_test_1758433334', '2025-09-21 13:42:14'),
(2246, 'edit_test_user_1758434443', 'Original content for editing test', '2025-09-21 14:00:43'),
(2248, 'edit_test_user_1758434510', 'Original content for editing test', '2025-09-21 14:01:50'),
(2250, 'edit_test_user_1758434520', 'Original content for editing test', '2025-09-21 14:02:00'),
(2253, 'edit_test_user_1758434539', 'Original content for editing test', '2025-09-21 14:02:19'),
(2255, 'edit_test_user_1758434553', 'Original content for editing test', '2025-09-21 14:02:33'),
(2257, 'edit_test_user_1758434573', 'Original content for editing test', '2025-09-21 14:02:53'),
(2260, 'edit_test_user_1758434593', 'Original content for editing test', '2025-09-21 14:03:13');

-- --------------------------------------------------------

--
-- Table structure for table `journals`
--

CREATE TABLE `journals` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `journals`
--

INSERT INTO `journals` (`id`, `username`, `title`, `body`, `created_at`) VALUES
(27, '2023-002', 'testting', 'yawa', '2025-05-05 08:14:06'),
(29, '2023-003', 'Hello', 'nothing actually heloooo', '2025-05-14 13:56:54'),
(30, '2023-003', 'test 2', 'testing', '2025-05-14 13:57:08'),
(31, '2023-003', 'test 3', 'sereeolikgtueqrlkjuytilerjylkertQJY5TELKI;H/ELK:halqrdtkhjkltej h/lqtrj brlkqyujqrtlkyhjklet.rJYHKLU QJ6KLQJTFGK,LHJK,.ARTJHKL.AR TJHK.,ATRJYHK.QRTAJH.KARDJTHK.ARTJUHK.WARTJHK,EJakt,.h jkartjylkAEJTGK.JDTHK,QAJR6LK.YJe5lkyj', '2025-05-14 13:57:34'),
(37, '2023-001', 'testing 2', 'Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.\n\nThe standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.', '2025-05-17 12:58:26'),
(38, '2023-001', 'testing 3', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', '2025-05-17 13:05:11'),
(39, '2023-001', 'testing 4', 'sad asd asd asd asd asd asd asd asd asd asd asd asd asd asd asd asd asd asd asd', '2025-05-17 13:14:23'),
(40, '2023-001', 'test 5', 'as dasd asd asd asd asd asd asd 234234234 234 234 234', '2025-05-17 13:14:52'),
(41, '2023-001', 'test 6', 'sad asd 32re sadgf t4ry tertghqrthj465yhg', '2025-05-17 13:15:00'),
(42, '2023-001', 'test 7', 'sad asdsadsa das das da', '2025-05-17 13:19:04'),
(45, '2023-045', 'Test', 'sadasdsadsadsadsadas', '2025-08-07 18:25:22'),
(46, '2023-045', 'Teqst 2', 'sadasdsadsada', '2025-08-07 18:30:25');

-- --------------------------------------------------------

--
-- Table structure for table `learning_materials`
--

CREATE TABLE `learning_materials` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` text NOT NULL,
  `material_type` enum('file','youtube','article') NOT NULL,
  `thumbnail` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `learning_materials`
--

INSERT INTO `learning_materials` (`id`, `title`, `description`, `file_path`, `material_type`, `thumbnail`, `created_at`) VALUES
(21, 'Taylor Swift - Red (Taylor\'s Version) (Lyric Video)', 'Official lyric video by Taylor Swift performing “Red (Taylor’s Version)” – off her Red (Taylor’s Version) album. Listen to the album here: https://taylor.lnk.to/redtaylorsversion', 'https://www.youtube.com/embed/R_rUYuFtNO4', 'youtube', NULL, '2025-09-12 15:46:30'),
(22, 'Mental Health', 'This is an article about mental health that can guide you.', 'https://www.who.int/news-room/fact-sheets/detail/mental-health-strengthening-our-response', 'article', 'uploads/1757692052_breathing.jpg', '2025-09-12 15:47:32'),
(24, 'DINO CORNEL x Ninong Ry', 'Test', 'https://www.youtube.com/embed/qHXXehD-Fjs', 'youtube', NULL, '2025-09-14 12:30:11'),
(25, 'PeenoisePodcast', 'wdejrislfhkfsssssssfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfsfs', 'https://www.youtube.com/embed/BEiwkp6nrOA', 'youtube', NULL, '2025-10-02 10:15:48');

-- --------------------------------------------------------

--
-- Table structure for table `mood_entries`
--

CREATE TABLE `mood_entries` (
  `id` int(11) NOT NULL,
  `username` varchar(20) NOT NULL,
  `mood_level` tinyint(4) NOT NULL COMMENT '1-5 scale',
  `notes` text DEFAULT NULL,
  `entry_time` datetime NOT NULL DEFAULT current_timestamp(),
  `entry_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mood_entries`
--

INSERT INTO `mood_entries` (`id`, `username`, `mood_level`, `notes`, `entry_time`, `entry_date`) VALUES
(176, '2023-001', 5, '2023-001', '2025-05-08 13:18:25', '2025-05-08 13:18:25'),
(177, '2023-001', 2, 'yes', '2025-05-11 22:06:50', '2025-05-11 22:06:50'),
(178, '2023-001', 3, 'no', '2025-05-11 22:07:06', '2025-05-11 22:07:06'),
(179, '2023-001', 5, 'happiesstttt', '2025-05-11 22:07:15', '2025-05-11 22:07:15'),
(180, '2023-003', 5, 'Happy Syempre', '2025-05-14 21:59:22', '2025-05-14 21:59:22'),
(181, '2023-001', 5, 'happy', '2025-05-16 21:50:56', '2025-05-16 21:50:56'),
(182, '2023-001', 1, 'im very angry', '2025-05-16 21:51:06', '2025-05-16 21:51:06'),
(183, '2023-001', 5, 'superr', '2025-05-16 21:51:19', '2025-05-16 21:51:19'),
(184, '2023-001', 5, 'soaferrr', '2025-05-16 21:51:25', '2025-05-16 21:51:25'),
(185, '2023-001', 5, 'yesss', '2025-05-16 23:44:39', '2025-05-16 23:44:39'),
(186, '2023-001', 3, 'AAAAwww', '2025-05-17 02:54:42', '2025-05-17 02:54:42'),
(187, '2023-001', 5, 'Yeeeyyy!', '2025-05-17 02:54:57', '2025-05-17 02:54:57'),
(188, '2023-003', 4, 'saks lang', '2025-05-17 20:10:56', '2025-05-17 20:10:56'),
(189, '2023-009', 5, 'hiiiiii', '2025-05-18 09:12:14', '2025-05-18 09:12:14'),
(200, '2023-009', 3, 'huhuhu', '2025-05-18 09:22:41', '2025-05-18 09:22:41'),
(201, '2023-009', 2, 'hmmm', '2025-05-18 09:23:48', '2025-05-18 09:23:48'),
(202, '2023-009', 1, 'whyyyyy', '2025-05-18 09:23:55', '2025-05-18 09:23:55'),
(203, '2023-009', 5, 'heheheh', '2025-05-18 09:24:01', '2025-05-18 09:24:01'),
(204, '2023-009', 3, 'why me', '2025-05-18 09:24:10', '2025-05-18 09:24:10'),
(208, '2023-002', 3, 'bakiittt', '2025-05-18 09:32:29', '2025-05-18 09:32:29'),
(209, '2023-002', 5, 'hihihi', '2025-05-18 09:32:54', '2025-05-18 09:32:54'),
(210, '2023-009', 5, 'HAHAHA', '2025-05-18 09:51:42', '2025-05-18 09:51:42'),
(211, '2023-001', 5, 'hello im under the water', '2025-05-18 09:54:26', '2025-05-18 09:54:26'),
(212, '2023-001', 5, 'hello 2', '2025-05-18 10:01:07', '2025-05-18 10:01:07'),
(213, '2023-001', 5, 'gawa ni sir archie', '2025-05-18 10:15:27', '2025-05-18 10:15:27'),
(214, '2023-009', 3, 'IM SAD', '2025-05-18 10:53:54', '2025-05-18 10:53:54'),
(215, '2023-045', 5, 'very very happy', '2025-08-08 02:16:05', '2025-08-08 02:16:05'),
(216, '2023-045', 5, 'happiest day', '2025-08-08 02:16:11', '2025-08-08 02:16:11'),
(217, '2023-045', 1, 'angry asf', '2025-08-08 02:16:17', '2025-08-08 02:16:17'),
(218, '2023-004', 1, 'asdasdsadsadsadsadsadsadsadasd4543534543', '2025-08-08 02:21:30', '2025-08-08 02:21:30'),
(219, '2023-004', 3, 'asdasdsadasferty456u756iu657', '2025-08-08 03:08:36', '2025-08-08 03:08:36'),
(220, '2023-004', 2, 'sdadsadasdasd', '2025-08-08 03:08:43', '2025-08-08 03:08:43'),
(221, '2023-045', 4, 'oaky', '2025-08-08 03:09:58', '2025-08-08 03:09:58'),
(222, '2023-045', 1, 'mad', '2025-08-08 03:10:02', '2025-08-08 03:10:02'),
(223, '2023-045', 3, 'sad asf', '2025-08-08 03:10:05', '2025-08-08 03:10:05'),
(234, '2023-004', 3, 'sad asf', '2025-08-08 03:25:34', '2025-08-08 03:25:34'),
(235, '2023-004', 1, 'asdasdff34tgehgethhrth', '2025-08-08 03:25:38', '2025-08-08 03:25:38'),
(236, '2023-004', 4, 'sdfsadgrseg', '2025-08-08 03:25:41', '2025-08-08 03:25:41'),
(237, '2023-004', 4, 'dfgdfgsdfgdfsgf', '2025-08-08 03:25:44', '2025-08-08 03:25:44'),
(238, '2023-004', 5, 'dfgsdfgwfgsfdgdsfgs', '2025-08-08 03:25:47', '2025-08-08 03:25:47'),
(239, '2023-004', 5, 'happy for the progress :)', '2025-08-09 12:51:04', '2025-08-09 12:51:04'),
(240, '2023-004', 5, 'test', '2025-08-09 12:53:25', '2025-08-09 12:53:25'),
(241, '2023-004', 5, 'happy kasi may progress :)', '2025-08-09 13:31:54', '2025-08-09 13:31:54'),
(242, '2023-004', 3, 'sadddddddddddddddddddd', '2025-08-10 12:19:03', '2025-08-10 12:19:03'),
(243, '2023-045', 1, 'haaaaaaaatttttteeeeeeee', '2025-08-10 12:21:36', '2025-08-10 12:21:36'),
(244, '2023-045', 4, 'okay lang', '2025-08-10 13:50:49', '2025-08-10 13:50:49'),
(245, '2023-004', 5, 'try', '2025-08-15 11:10:57', '2025-08-15 11:10:57'),
(246, '2023-004', 5, 'happy because of the progress', '2025-08-15 13:53:33', '2025-08-15 13:53:33'),
(247, '2023-016', 5, 'happy because of the progress :)', '2025-08-16 08:34:42', '2025-08-16 08:34:42'),
(248, '2023-008', 5, 'happy for the progress hehe', '2025-08-16 10:50:53', '2025-08-16 10:50:53'),
(249, '2023-004', 5, 'test', '2025-09-11 10:00:57', '2025-09-11 10:00:57'),
(250, '2023-004', 5, 'happy because of the progress :)', '2025-09-12 11:08:00', '2025-09-12 11:08:00'),
(251, '2023-004', 1, 'di naman talaga', '2025-09-12 11:14:34', '2025-09-12 11:14:34'),
(252, '2023-004', 2, 'try', '2025-09-12 11:25:17', '2025-09-12 11:25:17'),
(253, 'student_test_2023-99', 5, 'Feeling great today! Had a wonderful day at school.', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(255, 'student_test_2023-99', 5, 'Student happy', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(258, 'student_test_2023-99', 2, 'Student anxious', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(260, 'student_test_2023-99', 5, 'Happy today', '2025-09-20 09:06:43', '2025-09-20 03:06:43'),
(261, 'student_test_2023-99', 4, 'Neutral yesterday', '2025-09-20 09:06:43', '2025-09-19 03:06:43'),
(262, 'student_test_2023-99', 3, 'Sad last week', '2025-09-20 09:06:43', '2025-09-13 03:06:43'),
(263, 'student_test_2023-99', 2, 'Anxious last month', '2025-09-20 09:06:43', '2025-08-21 03:06:43'),
(264, 'student_test_2023-99', 5, 'Test entry 0 for mood 5', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(265, 'student_test_2023-99', 5, 'Test entry 1 for mood 5', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(266, 'student_test_2023-99', 5, 'Test entry 2 for mood 5', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(267, 'student_test_2023-99', 4, 'Test entry 0 for mood 4', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(268, 'student_test_2023-99', 4, 'Test entry 1 for mood 4', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(269, 'student_test_2023-99', 3, 'Test entry 0 for mood 3', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(270, 'student_test_2023-99', 2, 'Test entry 0 for mood 2', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(271, 'student_test_2023-99', 1, 'Test entry 0 for mood 1', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(272, 'student_test_2023-99', 2, 'Trend entry', '2025-09-20 09:06:43', '2025-09-14 03:06:43'),
(273, 'student_test_2023-99', 3, 'Trend entry', '2025-09-20 09:06:43', '2025-09-15 03:06:43'),
(274, 'student_test_2023-99', 4, 'Trend entry', '2025-09-20 09:06:43', '2025-09-16 03:06:43'),
(275, 'student_test_2023-99', 4, 'Trend entry', '2025-09-20 09:06:43', '2025-09-17 03:06:43'),
(276, 'student_test_2023-99', 5, 'Trend entry', '2025-09-20 09:06:43', '2025-09-18 03:06:43'),
(277, 'student_test_2023-99', 5, 'Trend entry', '2025-09-20 09:06:43', '2025-09-19 03:06:43'),
(278, 'student_test_2023-99', 5, 'Trend entry', '2025-09-20 09:06:43', '2025-09-20 03:06:43'),
(279, 'student_test_2023-99', 5, 'This mood entry should include user profile information.', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(280, 'student_test_2023-99', 1, 'Concurrent mood entry 0', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(281, 'student_test_2023-99', 2, 'Concurrent mood entry 1', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(282, 'student_test_2023-99', 3, 'Concurrent mood entry 2', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(283, 'student_test_2023-99', 4, 'Concurrent mood entry 3', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(284, 'student_test_2023-99', 5, 'Concurrent mood entry 4', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(285, 'student_test_2023-99', 1, 'Concurrent mood entry 5', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(286, 'student_test_2023-99', 2, 'Concurrent mood entry 6', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(287, 'student_test_2023-99', 3, 'Concurrent mood entry 7', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(288, 'student_test_2023-99', 4, 'Concurrent mood entry 8', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(289, 'student_test_2023-99', 5, 'Concurrent mood entry 9', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(290, 'student_test_2023-99', 2, 'Test mood entry 1 for cleanup', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(291, 'student_test_2023-99', 3, 'Test mood entry 2 for cleanup', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(292, 'student_test_2023-99', 4, 'Test mood entry 3 for cleanup', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(293, 'student_test_2023-99', 5, 'Test mood entry 4 for cleanup', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(294, 'student_test_2023-99', 1, 'Test mood entry 5 for cleanup', '2025-09-20 09:06:43', '2025-09-20 09:06:43'),
(295, 'student_mood_test_20', 5, 'This is a real test mood entry for backend functionality testing.', '2025-09-21 00:09:47', '2025-09-21 00:09:47'),
(296, 'student_mood_test_20', 1, 'Test notes for mood level validation', '2025-09-21 00:09:47', '2025-09-21 00:09:47'),
(297, 'student_mood_test_20', 2, 'Test notes for mood level validation', '2025-09-21 00:09:47', '2025-09-21 00:09:47'),
(298, 'student_mood_test_20', 3, 'Test notes for mood level validation', '2025-09-21 00:09:47', '2025-09-21 00:09:47'),
(299, 'student_mood_test_20', 4, 'Test notes for mood level validation', '2025-09-21 00:09:47', '2025-09-21 00:09:47'),
(300, 'student_mood_test_20', 5, 'Test notes for mood level validation', '2025-09-21 00:09:47', '2025-09-21 00:09:47'),
(301, 'student_mood_test_20', 0, 'Test notes for mood level validation', '2025-09-21 00:09:47', '2025-09-21 00:09:47'),
(302, 'student_mood_test_20', -1, 'Test notes for mood level validation', '2025-09-21 00:09:47', '2025-09-21 00:09:47'),
(303, 'student_mood_test_20', 6, 'Test notes for mood level validation', '2025-09-21 00:09:47', '2025-09-21 00:09:47'),
(304, 'student_mood_test_20', 10, 'Test notes for mood level validation', '2025-09-21 00:09:47', '2025-09-21 00:09:47'),
(305, 'student_mood_test_20', 4, 'Test content for timestamp handling', '2025-09-21 00:09:47', '2025-09-21 00:09:47'),
(306, 'student_mood_test_20', 3, 'Test content for response handling', '2025-09-21 00:09:47', '2025-09-21 00:09:47'),
(307, 'student_mood_test_20', 2, 'Test AJAX request content', '2025-09-21 00:09:47', '2025-09-21 00:09:47'),
(308, 'student_mood_test_20', 5, 'This is a real test mood entry for backend functionality testing.', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(309, 'student_mood_test_20', 1, 'Test notes for mood level validation', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(310, 'student_mood_test_20', 2, 'Test notes for mood level validation', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(311, 'student_mood_test_20', 3, 'Test notes for mood level validation', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(312, 'student_mood_test_20', 4, 'Test notes for mood level validation', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(313, 'student_mood_test_20', 5, 'Test notes for mood level validation', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(314, 'student_mood_test_20', 0, 'Test notes for mood level validation', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(315, 'student_mood_test_20', -1, 'Test notes for mood level validation', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(316, 'student_mood_test_20', 6, 'Test notes for mood level validation', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(317, 'student_mood_test_20', 10, 'Test notes for mood level validation', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(318, 'student_mood_test_20', 5, 'This is valid content', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(319, 'student_mood_test_20', 5, 'Hello world!', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(320, 'student_mood_test_20', 5, 'I am feeling better today.', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(321, 'student_mood_test_20', 5, 'Thank you for the support.', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(322, 'student_mood_test_20', 5, 'This is a longer post with multiple sentences. It contains various words and punctuation marks!', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(323, 'student_mood_test_20', 5, '', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(324, 'student_mood_test_20', 4, 'Test content for timestamp handling', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(325, 'student_mood_test_20', 3, 'Test content for response handling', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(326, 'student_mood_test_20', 2, 'Test AJAX request content', '2025-09-21 00:10:34', '2025-09-21 00:10:34'),
(403, 'student_test_2023-99', 5, 'Feeling great today! Had a wonderful day at school.', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(405, 'student_test_2023-99', 5, 'Student happy', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(408, 'student_test_2023-99', 2, 'Student anxious', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(410, 'student_test_2023-99', 5, 'Happy today', '2025-09-21 00:30:49', '2025-09-20 18:30:49'),
(411, 'student_test_2023-99', 4, 'Neutral yesterday', '2025-09-21 00:30:49', '2025-09-19 18:30:49'),
(412, 'student_test_2023-99', 3, 'Sad last week', '2025-09-21 00:30:49', '2025-09-13 18:30:49'),
(413, 'student_test_2023-99', 2, 'Anxious last month', '2025-09-21 00:30:49', '2025-08-21 18:30:49'),
(414, 'student_test_2023-99', 5, 'Test entry 0 for mood 5', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(415, 'student_test_2023-99', 5, 'Test entry 1 for mood 5', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(416, 'student_test_2023-99', 5, 'Test entry 2 for mood 5', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(417, 'student_test_2023-99', 4, 'Test entry 0 for mood 4', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(418, 'student_test_2023-99', 4, 'Test entry 1 for mood 4', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(419, 'student_test_2023-99', 3, 'Test entry 0 for mood 3', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(420, 'student_test_2023-99', 2, 'Test entry 0 for mood 2', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(421, 'student_test_2023-99', 1, 'Test entry 0 for mood 1', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(422, 'student_test_2023-99', 2, 'Trend entry', '2025-09-21 00:30:49', '2025-09-14 18:30:49'),
(423, 'student_test_2023-99', 3, 'Trend entry', '2025-09-21 00:30:49', '2025-09-15 18:30:49'),
(424, 'student_test_2023-99', 4, 'Trend entry', '2025-09-21 00:30:49', '2025-09-16 18:30:49'),
(425, 'student_test_2023-99', 4, 'Trend entry', '2025-09-21 00:30:49', '2025-09-17 18:30:49'),
(426, 'student_test_2023-99', 5, 'Trend entry', '2025-09-21 00:30:49', '2025-09-18 18:30:49'),
(427, 'student_test_2023-99', 5, 'Trend entry', '2025-09-21 00:30:49', '2025-09-19 18:30:49'),
(428, 'student_test_2023-99', 5, 'Trend entry', '2025-09-21 00:30:49', '2025-09-20 18:30:49'),
(429, 'student_test_2023-99', 5, 'This mood entry should include user profile information.', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(430, 'student_test_2023-99', 1, 'Concurrent mood entry 0', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(431, 'student_test_2023-99', 2, 'Concurrent mood entry 1', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(432, 'student_test_2023-99', 3, 'Concurrent mood entry 2', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(433, 'student_test_2023-99', 4, 'Concurrent mood entry 3', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(434, 'student_test_2023-99', 5, 'Concurrent mood entry 4', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(435, 'student_test_2023-99', 1, 'Concurrent mood entry 5', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(436, 'student_test_2023-99', 2, 'Concurrent mood entry 6', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(437, 'student_test_2023-99', 3, 'Concurrent mood entry 7', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(438, 'student_test_2023-99', 4, 'Concurrent mood entry 8', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(439, 'student_test_2023-99', 5, 'Concurrent mood entry 9', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(440, 'student_test_2023-99', 2, 'Test mood entry 1 for cleanup', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(441, 'student_test_2023-99', 3, 'Test mood entry 2 for cleanup', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(442, 'student_test_2023-99', 4, 'Test mood entry 3 for cleanup', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(443, 'student_test_2023-99', 5, 'Test mood entry 4 for cleanup', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(444, 'student_test_2023-99', 1, 'Test mood entry 5 for cleanup', '2025-09-21 00:30:49', '2025-09-21 00:30:49'),
(464, 'student_test_2023-99', 5, 'Feeling great today! Had a wonderful day at school.', '2025-09-21 00:31:49', '2025-09-21 00:31:49'),
(466, 'student_test_2023-99', 5, 'Student happy', '2025-09-21 00:31:49', '2025-09-21 00:31:49'),
(469, 'student_test_2023-99', 2, 'Student anxious', '2025-09-21 00:31:49', '2025-09-21 00:31:49'),
(471, 'student_test_2023-99', 5, 'Happy today', '2025-09-21 00:31:49', '2025-09-20 18:31:49'),
(472, 'student_test_2023-99', 4, 'Neutral yesterday', '2025-09-21 00:31:49', '2025-09-19 18:31:49'),
(473, 'student_test_2023-99', 3, 'Sad last week', '2025-09-21 00:31:49', '2025-09-13 18:31:49'),
(474, 'student_test_2023-99', 2, 'Anxious last month', '2025-09-21 00:31:49', '2025-08-21 18:31:49'),
(475, 'student_test_2023-99', 5, 'Test entry 0 for mood 5', '2025-09-21 00:31:49', '2025-09-21 00:31:49'),
(476, 'student_test_2023-99', 5, 'Test entry 1 for mood 5', '2025-09-21 00:31:49', '2025-09-21 00:31:49'),
(477, 'student_test_2023-99', 5, 'Test entry 2 for mood 5', '2025-09-21 00:31:49', '2025-09-21 00:31:49'),
(478, 'student_test_2023-99', 4, 'Test entry 0 for mood 4', '2025-09-21 00:31:49', '2025-09-21 00:31:49'),
(479, 'student_test_2023-99', 4, 'Test entry 1 for mood 4', '2025-09-21 00:31:49', '2025-09-21 00:31:49'),
(480, 'student_test_2023-99', 3, 'Test entry 0 for mood 3', '2025-09-21 00:31:49', '2025-09-21 00:31:49'),
(481, 'student_test_2023-99', 2, 'Test entry 0 for mood 2', '2025-09-21 00:31:49', '2025-09-21 00:31:49'),
(482, 'student_test_2023-99', 1, 'Test entry 0 for mood 1', '2025-09-21 00:31:49', '2025-09-21 00:31:49'),
(483, 'student_test_2023-99', 2, 'Trend entry', '2025-09-21 00:31:49', '2025-09-14 18:31:49'),
(484, 'student_test_2023-99', 3, 'Trend entry', '2025-09-21 00:31:49', '2025-09-15 18:31:49'),
(485, 'student_test_2023-99', 4, 'Trend entry', '2025-09-21 00:31:49', '2025-09-16 18:31:49'),
(486, 'student_test_2023-99', 4, 'Trend entry', '2025-09-21 00:31:49', '2025-09-17 18:31:49'),
(487, 'student_test_2023-99', 5, 'Trend entry', '2025-09-21 00:31:49', '2025-09-18 18:31:49'),
(488, 'student_test_2023-99', 5, 'Trend entry', '2025-09-21 00:31:49', '2025-09-19 18:31:49'),
(489, 'student_test_2023-99', 5, 'Trend entry', '2025-09-21 00:31:49', '2025-09-20 18:31:49'),
(490, 'student_test_2023-99', 5, 'This mood entry should include user profile information.', '2025-09-21 00:31:49', '2025-09-21 00:31:49'),
(491, 'student_test_2023-99', 1, 'Concurrent mood entry 0', '2025-09-21 00:31:49', '2025-09-21 00:31:49'),
(492, 'student_test_2023-99', 2, 'Concurrent mood entry 1', '2025-09-21 00:31:49', '2025-09-21 00:31:49'),
(493, 'student_test_2023-99', 3, 'Concurrent mood entry 2', '2025-09-21 00:31:49', '2025-09-21 00:31:49'),
(494, 'student_test_2023-99', 4, 'Concurrent mood entry 3', '2025-09-21 00:31:49', '2025-09-21 00:31:49'),
(495, 'student_test_2023-99', 5, 'Concurrent mood entry 4', '2025-09-21 00:31:50', '2025-09-21 00:31:50'),
(496, 'student_test_2023-99', 1, 'Concurrent mood entry 5', '2025-09-21 00:31:50', '2025-09-21 00:31:50'),
(497, 'student_test_2023-99', 2, 'Concurrent mood entry 6', '2025-09-21 00:31:50', '2025-09-21 00:31:50'),
(498, 'student_test_2023-99', 3, 'Concurrent mood entry 7', '2025-09-21 00:31:50', '2025-09-21 00:31:50'),
(499, 'student_test_2023-99', 4, 'Concurrent mood entry 8', '2025-09-21 00:31:50', '2025-09-21 00:31:50'),
(500, 'student_test_2023-99', 5, 'Concurrent mood entry 9', '2025-09-21 00:31:50', '2025-09-21 00:31:50'),
(501, 'student_test_2023-99', 2, 'Test mood entry 1 for cleanup', '2025-09-21 00:31:50', '2025-09-21 00:31:50'),
(502, 'student_test_2023-99', 3, 'Test mood entry 2 for cleanup', '2025-09-21 00:31:50', '2025-09-21 00:31:50'),
(503, 'student_test_2023-99', 4, 'Test mood entry 3 for cleanup', '2025-09-21 00:31:50', '2025-09-21 00:31:50'),
(504, 'student_test_2023-99', 5, 'Test mood entry 4 for cleanup', '2025-09-21 00:31:50', '2025-09-21 00:31:50'),
(505, 'student_test_2023-99', 1, 'Test mood entry 5 for cleanup', '2025-09-21 00:31:50', '2025-09-21 00:31:50'),
(544, 'student_test_2023-99', 5, 'Feeling great today! Had a wonderful day at school.', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(546, 'student_test_2023-99', 5, 'Student happy', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(549, 'student_test_2023-99', 2, 'Student anxious', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(551, 'student_test_2023-99', 5, 'Happy today', '2025-09-21 14:59:00', '2025-09-21 08:59:00'),
(552, 'student_test_2023-99', 4, 'Neutral yesterday', '2025-09-21 14:59:00', '2025-09-20 08:59:00'),
(553, 'student_test_2023-99', 3, 'Sad last week', '2025-09-21 14:59:00', '2025-09-14 08:59:00'),
(554, 'student_test_2023-99', 2, 'Anxious last month', '2025-09-21 14:59:00', '2025-08-22 08:59:00'),
(555, 'student_test_2023-99', 5, 'Test entry 0 for mood 5', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(556, 'student_test_2023-99', 5, 'Test entry 1 for mood 5', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(557, 'student_test_2023-99', 5, 'Test entry 2 for mood 5', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(558, 'student_test_2023-99', 4, 'Test entry 0 for mood 4', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(559, 'student_test_2023-99', 4, 'Test entry 1 for mood 4', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(560, 'student_test_2023-99', 3, 'Test entry 0 for mood 3', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(561, 'student_test_2023-99', 2, 'Test entry 0 for mood 2', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(562, 'student_test_2023-99', 1, 'Test entry 0 for mood 1', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(563, 'student_test_2023-99', 2, 'Trend entry', '2025-09-21 14:59:00', '2025-09-15 08:59:00'),
(564, 'student_test_2023-99', 3, 'Trend entry', '2025-09-21 14:59:00', '2025-09-16 08:59:00'),
(565, 'student_test_2023-99', 4, 'Trend entry', '2025-09-21 14:59:00', '2025-09-17 08:59:00'),
(566, 'student_test_2023-99', 4, 'Trend entry', '2025-09-21 14:59:00', '2025-09-18 08:59:00'),
(567, 'student_test_2023-99', 5, 'Trend entry', '2025-09-21 14:59:00', '2025-09-19 08:59:00'),
(568, 'student_test_2023-99', 5, 'Trend entry', '2025-09-21 14:59:00', '2025-09-20 08:59:00'),
(569, 'student_test_2023-99', 5, 'Trend entry', '2025-09-21 14:59:00', '2025-09-21 08:59:00'),
(570, 'student_test_2023-99', 5, 'This mood entry should include user profile information.', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(571, 'student_test_2023-99', 1, 'Concurrent mood entry 0', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(572, 'student_test_2023-99', 2, 'Concurrent mood entry 1', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(573, 'student_test_2023-99', 3, 'Concurrent mood entry 2', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(574, 'student_test_2023-99', 4, 'Concurrent mood entry 3', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(575, 'student_test_2023-99', 5, 'Concurrent mood entry 4', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(576, 'student_test_2023-99', 1, 'Concurrent mood entry 5', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(577, 'student_test_2023-99', 2, 'Concurrent mood entry 6', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(578, 'student_test_2023-99', 3, 'Concurrent mood entry 7', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(579, 'student_test_2023-99', 4, 'Concurrent mood entry 8', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(580, 'student_test_2023-99', 5, 'Concurrent mood entry 9', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(581, 'student_test_2023-99', 2, 'Test mood entry 1 for cleanup', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(582, 'student_test_2023-99', 3, 'Test mood entry 2 for cleanup', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(583, 'student_test_2023-99', 4, 'Test mood entry 3 for cleanup', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(584, 'student_test_2023-99', 5, 'Test mood entry 4 for cleanup', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(585, 'student_test_2023-99', 1, 'Test mood entry 5 for cleanup', '2025-09-21 14:59:00', '2025-09-21 14:59:00'),
(605, 'student_test_2023-99', 5, 'Feeling great today! Had a wonderful day at school.', '2025-09-21 14:59:37', '2025-09-21 14:59:37'),
(607, 'student_test_2023-99', 5, 'Student happy', '2025-09-21 14:59:37', '2025-09-21 14:59:37'),
(610, 'student_test_2023-99', 2, 'Student anxious', '2025-09-21 14:59:37', '2025-09-21 14:59:37'),
(612, 'student_test_2023-99', 5, 'Happy today', '2025-09-21 14:59:37', '2025-09-21 08:59:37'),
(613, 'student_test_2023-99', 4, 'Neutral yesterday', '2025-09-21 14:59:37', '2025-09-20 08:59:37'),
(614, 'student_test_2023-99', 3, 'Sad last week', '2025-09-21 14:59:37', '2025-09-14 08:59:37'),
(615, 'student_test_2023-99', 2, 'Anxious last month', '2025-09-21 14:59:37', '2025-08-22 08:59:37'),
(616, 'student_test_2023-99', 5, 'Test entry 0 for mood 5', '2025-09-21 14:59:37', '2025-09-21 14:59:37'),
(617, 'student_test_2023-99', 5, 'Test entry 1 for mood 5', '2025-09-21 14:59:37', '2025-09-21 14:59:37'),
(618, 'student_test_2023-99', 5, 'Test entry 2 for mood 5', '2025-09-21 14:59:37', '2025-09-21 14:59:37'),
(619, 'student_test_2023-99', 4, 'Test entry 0 for mood 4', '2025-09-21 14:59:37', '2025-09-21 14:59:37'),
(620, 'student_test_2023-99', 4, 'Test entry 1 for mood 4', '2025-09-21 14:59:37', '2025-09-21 14:59:37'),
(621, 'student_test_2023-99', 3, 'Test entry 0 for mood 3', '2025-09-21 14:59:37', '2025-09-21 14:59:37'),
(622, 'student_test_2023-99', 2, 'Test entry 0 for mood 2', '2025-09-21 14:59:37', '2025-09-21 14:59:37'),
(623, 'student_test_2023-99', 1, 'Test entry 0 for mood 1', '2025-09-21 14:59:37', '2025-09-21 14:59:37'),
(624, 'student_test_2023-99', 2, 'Trend entry', '2025-09-21 14:59:37', '2025-09-15 08:59:37'),
(625, 'student_test_2023-99', 3, 'Trend entry', '2025-09-21 14:59:37', '2025-09-16 08:59:37'),
(626, 'student_test_2023-99', 4, 'Trend entry', '2025-09-21 14:59:37', '2025-09-17 08:59:37'),
(627, 'student_test_2023-99', 4, 'Trend entry', '2025-09-21 14:59:37', '2025-09-18 08:59:37'),
(628, 'student_test_2023-99', 5, 'Trend entry', '2025-09-21 14:59:37', '2025-09-19 08:59:37'),
(629, 'student_test_2023-99', 5, 'Trend entry', '2025-09-21 14:59:37', '2025-09-20 08:59:37'),
(630, 'student_test_2023-99', 5, 'Trend entry', '2025-09-21 14:59:37', '2025-09-21 08:59:37'),
(631, 'student_test_2023-99', 5, 'This mood entry should include user profile information.', '2025-09-21 14:59:37', '2025-09-21 14:59:37'),
(632, 'student_test_2023-99', 1, 'Concurrent mood entry 0', '2025-09-21 14:59:38', '2025-09-21 14:59:38'),
(633, 'student_test_2023-99', 2, 'Concurrent mood entry 1', '2025-09-21 14:59:38', '2025-09-21 14:59:38'),
(634, 'student_test_2023-99', 3, 'Concurrent mood entry 2', '2025-09-21 14:59:38', '2025-09-21 14:59:38'),
(635, 'student_test_2023-99', 4, 'Concurrent mood entry 3', '2025-09-21 14:59:38', '2025-09-21 14:59:38'),
(636, 'student_test_2023-99', 5, 'Concurrent mood entry 4', '2025-09-21 14:59:38', '2025-09-21 14:59:38'),
(637, 'student_test_2023-99', 1, 'Concurrent mood entry 5', '2025-09-21 14:59:38', '2025-09-21 14:59:38'),
(638, 'student_test_2023-99', 2, 'Concurrent mood entry 6', '2025-09-21 14:59:38', '2025-09-21 14:59:38'),
(639, 'student_test_2023-99', 3, 'Concurrent mood entry 7', '2025-09-21 14:59:38', '2025-09-21 14:59:38'),
(640, 'student_test_2023-99', 4, 'Concurrent mood entry 8', '2025-09-21 14:59:38', '2025-09-21 14:59:38'),
(641, 'student_test_2023-99', 5, 'Concurrent mood entry 9', '2025-09-21 14:59:38', '2025-09-21 14:59:38'),
(642, 'student_test_2023-99', 2, 'Test mood entry 1 for cleanup', '2025-09-21 14:59:38', '2025-09-21 14:59:38'),
(643, 'student_test_2023-99', 3, 'Test mood entry 2 for cleanup', '2025-09-21 14:59:38', '2025-09-21 14:59:38'),
(644, 'student_test_2023-99', 4, 'Test mood entry 3 for cleanup', '2025-09-21 14:59:38', '2025-09-21 14:59:38'),
(645, 'student_test_2023-99', 5, 'Test mood entry 4 for cleanup', '2025-09-21 14:59:38', '2025-09-21 14:59:38'),
(646, 'student_test_2023-99', 1, 'Test mood entry 5 for cleanup', '2025-09-21 14:59:38', '2025-09-21 14:59:38');

-- --------------------------------------------------------

--
-- Table structure for table `mooney_assessments`
--

CREATE TABLE `mooney_assessments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `assessment_date` datetime DEFAULT current_timestamp(),
  `concerns_selected` text DEFAULT NULL,
  `primary_concerns` text DEFAULT NULL,
  `well_rounded` enum('yes','no') DEFAULT NULL,
  `summary` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mooney_assessments`
--

INSERT INTO `mooney_assessments` (`id`, `user_id`, `assessment_date`, `concerns_selected`, `primary_concerns`, `well_rounded`, `summary`) VALUES
(8, 15, '2025-08-26 16:41:43', '[\"1\",\"2\",\"3\",\"5\",\"6\",\"7\"]', '[\"3\",\"7\"]', 'yes', 'yuyhkjhlkjjkljkljl'),
(9, 15, '2025-08-29 12:13:26', '[\"1\",\"6\",\"11\",\"16\"]', '[\"1\",\"11\"]', 'yes', 'no'),
(10, 15, '2025-08-29 12:20:51', '[\"151\",\"154\",\"155\"]', '[\"151\",\"154\",\"155\"]', 'yes', 'its a struggle for real ngl'),
(20, 15, '2025-09-27 01:24:07', '[\"97\"]', '[\"97\"]', 'yes', 'testing 9/27/2025'),
(21, 15, '2025-09-27 01:26:34', '[\"40\",\"118\",\"153\",\"181\",\"189\"]', '[\"153\",\"181\",\"189\"]', 'yes', 'test 2 9/27/2025');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_requests`
--

CREATE TABLE `password_reset_requests` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `request_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Pending','Completed') DEFAULT 'Pending',
  `generated_password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_reset_requests`
--

INSERT INTO `password_reset_requests` (`id`, `username`, `email`, `request_time`, `status`, `generated_password`) VALUES
(6, '2023-045', 'gian.louis@school.edu', '2025-09-14 16:29:22', 'Completed', '91JCygTr');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(20) NOT NULL COMMENT 'Student/Staff ID number',
  `password` varchar(255) NOT NULL COMMENT 'Hashed password',
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `user_type` enum('student','staff','admin') NOT NULL,
  `grade_level` varchar(10) DEFAULT NULL COMMENT 'For students only',
  `section` varchar(20) DEFAULT NULL COMMENT 'For students only',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `profileimage` varchar(255) DEFAULT NULL,
  `is_default_password` tinyint(1) NOT NULL DEFAULT 1,
  `is_archived` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `first_name`, `middle_name`, `last_name`, `email`, `user_type`, `grade_level`, `section`, `last_login`, `created_at`, `updated_at`, `profileimage`, `is_default_password`, `is_archived`) VALUES
(1, '2023-001', '$2y$10$gxLkS/4dRLyIxPnQv.r6Ie.Qs.V28uYy3Wm256GUKCYo8QtC6Wp6S', 'Juan', 'Dela', 'Cruz', 'juan.cruz@school.edu', 'student', '11', 'B', NULL, '2025-04-20 10:57:16', '2025-09-14 17:06:09', 'uploads/default.png', 0, 0),
(2, 'GC-001', '$2y$10$CJXuhZRTPlFQW.3dkL/T8.vhPa12QNev9EQvbmBCMyTktY6UM2l8S', 'Maria', 'Santos', 'Reyes', 'maria.reyes@school.edu', 'staff', NULL, NULL, '2025-08-10 05:41:38', '2025-04-20 10:57:16', '2025-08-10 05:41:38', NULL, 0, 0),
(3, 'ADMIN-001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'System', 'User', 'admin@theracare.ph', 'admin', NULL, NULL, NULL, '2025-04-20 10:57:16', '2025-04-20 10:57:16', NULL, 1, 0),
(4, '2023-002', '$2y$10$p5WNd7rbnkkC.TKLuHSJceUrLhRgGJMr8BmSKgiOk9OgP2xsC9x1G', 'Michael', 'Fast', 'Blender', 'michael.blender@school.edu', 'student', '12', 'A', NULL, '2025-04-20 02:57:16', '2025-05-08 08:52:32', NULL, 0, 0),
(5, 'GC-002', '$2y$10$ScpxQWyGIb.hsfGmBk7isOEDkQfq.9XxIrbsBpcs1JTJWqeDKswKa', 'Andrei', 'Jordan', 'Peele', 'andrei.peele@school.edu', 'staff', NULL, NULL, NULL, '2025-04-20 02:57:16', '2025-05-16 16:10:48', NULL, 0, 0),
(6, 'GC-003', '$2y$10$hcruDOA7/Aoi0U/5H9qzN.Pm53g4zC0YhIRlvio1qMHohZDA9eYn6', 'Carl', 'Anthony', 'Towns', 'carl.towns@school.edu', 'staff', NULL, NULL, NULL, '2025-04-19 18:57:16', '2025-08-07 18:23:33', NULL, 0, 0),
(7, '2023-003', '$2y$10$wVyZb0MM3r8K2EFVfOaAreYqEA3ZdZNMlZMRzklvmo4avhw.AmfJ6', 'They', 'Jah', 'View', 'they.view@school.edu', 'student', '11', 'A', NULL, '2025-04-19 18:57:16', '2025-05-16 16:19:02', NULL, 0, 0),
(8, 'GC-004', '$2y$10$x.CJzlRLY3uhtZe4NC4wguIZnAA.EJuek.h8yG.qtEQyx22Yp6Ssy', 'Stepehn', 'Dell', 'Curry', 'stephen.curry@school.edu', 'staff', NULL, NULL, '2025-08-10 05:42:12', '2025-04-19 10:57:16', '2025-08-10 05:42:12', NULL, 0, 0),
(9, '2023-004', '$2y$10$DJ3MGqlZkGTItFMSOiYWpOqQZWBz4C5rJs1uR47sXb1ACCtNsJE/u', 'Le', 'Bron', 'James', 'l.bj@school.edu', 'student', '10', 'B', NULL, '2025-04-19 10:57:16', '2025-08-07 17:55:07', NULL, 0, 0),
(10, '2023-006', '$2a$12$Cn3hjj1v0KZ.7TZ29PtklOKaK060e5WJj8ma6XkhhyZCXnrKHox2u', 'Carlo', 'Kal', 'Beau', 'carlo.beau@school.edu', 'student', '10', 'A', NULL, '2025-04-19 02:57:16', '2025-04-19 18:53:45', NULL, 1, 0),
(11, '2023-007', '$2a$12$Cn3hjj1v0KZ.7TZ29PtklOKaK060e5WJj8ma6XkhhyZCXnrKHox2u', 'Miguel', 'Pelayo', 'Rivera', 'miguel.rivera@school.edu', 'student', '12', 'B', NULL, '2025-04-19 02:57:16', '2025-04-19 18:53:45', NULL, 1, 0),
(12, '2023-008', '$2y$10$2B6p..xJ0HZNPZElihMcveN8StegWQaqizdl0B3Qd9fO.B.fZ9FiK', 'Charles', 'Velasco', 'Suazon', 'charles.suazon@school.edu', 'student', '11', 'A', NULL, '2025-04-19 02:57:16', '2025-08-16 15:03:37', NULL, 0, 0),
(13, '2023-009', '$2y$10$c0.csfrhAsBbyg8UXQOq6uz2bWukMWUcDMNXmQWxOtYeeNYKueCp2', 'Kiele', 'Mañuele', 'hernandez', 'kiele.mañuele@school.edu', 'student', '12', 'B', NULL, '2025-04-19 02:57:16', '2025-05-18 01:12:02', NULL, 0, 0),
(14, '2023-010', '$2a$12$Cn3hjj1v0KZ.7TZ29PtklOKaK060e5WJj8ma6XkhhyZCXnrKHox2u', 'Joshua', 'Paolo', 'Marinda', 'joshua.marinda@school.edu', 'student', '12', 'B', NULL, '2025-04-19 02:57:16', '2025-04-19 18:53:45', NULL, 1, 0),
(15, '2023-045', '$2y$10$zvZ5scdP4r0baF5bywLEJOD8v19WO565D.sT3c8t4ykDcxbIjmT0m', 'Gian', 'Louis', 'Gloco', 'gian.louis@school.edu', 'student', '9', 'E', NULL, '2025-04-18 18:57:16', '2025-09-14 16:30:05', NULL, 0, 0),
(16, '2023-011', '$2a$12$Cn3hjj1v0KZ.7TZ29PtklOKaK060e5WJj8ma6XkhhyZCXnrKHox2u', 'Nhil', 'Angelo', 'Diaz', 'nhil.diaz@school.edu', 'student', '10', 'C', NULL, '2025-04-18 18:57:16', '2025-04-19 10:53:45', NULL, 1, 0),
(17, '2023-012', '$2a$12$Cn3hjj1v0KZ.7TZ29PtklOKaK060e5WJj8ma6XkhhyZCXnrKHox2u', 'Jawn', 'Vanilla', 'Tejero', 'jawn.tejero@school.edu', 'student', '12', 'B', NULL, '2025-04-18 18:57:16', '2025-04-19 10:53:45', NULL, 1, 0),
(18, '2023-013', '$2a$12$Cn3hjj1v0KZ.7TZ29PtklOKaK060e5WJj8ma6XkhhyZCXnrKHox2u', 'Ken', 'Neth', 'Rieza', 'ken.rieza@school.edu', 'student', '9', 'D', NULL, '2025-04-18 18:57:16', '2025-04-19 10:53:45', NULL, 1, 0),
(19, '2023-014', '$2a$12$Cn3hjj1v0KZ.7TZ29PtklOKaK060e5WJj8ma6XkhhyZCXnrKHox2u', 'Chris', 'Topher', 'Navs', 'chris.navs@school.edu', 'student', '9', 'A', NULL, '2025-04-18 18:57:16', '2025-04-19 10:53:45', NULL, 1, 0),
(20, '2023-015', '$2a$12$Cn3hjj1v0KZ.7TZ29PtklOKaK060e5WJj8ma6XkhhyZCXnrKHox2u', 'Leland', 'Shako', 'Bernal', 'leland.bernal@school.edu', 'student', '11', 'B', NULL, '2025-04-18 18:57:16', '2025-04-19 10:53:45', NULL, 1, 0),
(21, 'ADMIN-002', '$2y$10$gr9HxMmnB8VS7VxOr/XPn.rvfLs.Du0W/pv6kk0ef6xOV55fRzExO', 'Admin', 'Phil', 'Jackson', 'admin.phil.jackson@school.edu', 'admin', NULL, NULL, NULL, '2025-04-18 22:57:16', '2025-08-15 16:16:51', NULL, 0, 0),
(175, '2023-017', '$2y$10$RuK7HrBkjLYby9UC/2Q9i.BQIPh.dIK3zdR2kon8xT.FtilfIQ6C6', 'Tan', 'Carlo', 'Cruz', 'cruz.tan@school.edu', 'student', '11', 'A', NULL, '2025-09-14 17:10:27', '2025-09-14 17:10:27', NULL, 1, 0),
(176, '2023-018', '$2y$10$FbIheAuOaNPHL.I6OEsnP.6bzb.oyq1cdjQzCD/3/cAC6eWDoGC56', 'Anna', 'Raul', 'Juan', 'juan.anna@school.edu', 'student', '11', 'B', NULL, '2025-09-14 17:10:27', '2025-09-14 17:10:27', NULL, 1, 0),
(177, '2023-019', '$2y$10$/9EITiK0cM04bMoCfMy1JuLzF4X3IJlTEtHnhnHJsGiORfilRpL1O', 'Lim', 'Gonzales', 'Miguel', 'miguel.lim@school.edu', 'student', '11', 'C', NULL, '2025-09-14 17:10:27', '2025-09-14 17:10:27', NULL, 1, 0),
(178, '2023-020', '$2y$10$VirymA9WcY4ol7du5MqjMeGWx9EdOGvPICHRk4PsFH4svrX3NXT2e', 'Mark', 'Gutierrez', 'Reyes', 'reyes.mark@school.edu', 'student', '11', 'B', NULL, '2025-09-14 17:10:27', '2025-09-14 17:10:27', NULL, 1, 0),
(179, '2023-021', '$2y$10$p3Jze8vMXVEaK3s3qpm/4Oup7pSXirmMK79m.73SbCSVEW4R.RCIq', 'Santos', 'Franco', 'Maria', 'maria.santos@school.edu', 'student', '11', 'B', NULL, '2025-09-14 17:10:27', '2025-09-14 17:10:27', NULL, 1, 0),
(180, '2023-022', '$2y$10$dg6DYM3xtQkDf7gmhCNscu6FZjXHj6wOnXLwzjlcPlaWfhsUK8x4u', 'Carlos', 'Carlo', 'Santos', 'santos.carlos@school.edu', 'student', '12', 'B', NULL, '2025-09-14 17:10:27', '2025-09-14 17:10:27', NULL, 1, 0),
(181, '2023-023', '$2y$10$tXg/eRqz//G0il5OI1ckV.S64/zkieFAbRbfK1h5dsRajiCiiTjt6', 'Flores', 'Cedrik', 'Dela Vega', 'dela vega.flores@school.edu', 'student', '12', 'A', NULL, '2025-09-14 17:10:27', '2025-09-14 17:10:27', NULL, 1, 0),
(182, '2023-024', '$2y$10$9L1Ms7TwVnFk.DmnSzaht.SakRB50hBhzH8iCO4SCdtQPItbwfNaW', 'Lisa', 'Ivan', 'Jose', 'jose.lisa@school.edu', 'student', '12', 'A', NULL, '2025-09-14 17:10:27', '2025-09-14 17:10:27', NULL, 1, 0),
(183, '2023-025', '$2y$10$B5WujMyw8ECVVCmI9Eg.aOmiQVEUJyZiITXsiha8VD0yanRNRpiXS', 'Gonzales', 'Jan', 'Luis', 'luis.gonzales@school.edu', 'student', '12', 'C', NULL, '2025-09-14 17:10:27', '2025-09-14 17:10:27', NULL, 1, 0),
(184, 'GC-008', '$2y$10$2.LgOED/FcVfbFMsCVcoCOzJ5QZL4EBVA18RCP7IbzZYs/Sr9k9su', 'Peter', 'Kevin', 'Tan', 'tan.peter@school.edu', 'staff', '', '', NULL, '2025-09-14 17:10:27', '2025-09-14 17:10:27', NULL, 1, 0),
(185, 'ADMIN-003', '$2y$10$lYKG.nP7MdlD.PMjs1hh5O/dDmF7PXfm7PlCC3GfUKLZAPw2126j2', 'Diego', 'Vir', 'Anna', 'anna.diego@school.edu', 'admin', '', '', NULL, '2025-09-14 17:10:27', '2025-09-14 17:10:27', NULL, 1, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments_tbl`
--
ALTER TABLE `appointments_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `community_blog_tbl`
--
ALTER TABLE `community_blog_tbl`
  ADD PRIMARY KEY (`blog_id`);

--
-- Indexes for table `journals`
--
ALTER TABLE `journals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `learning_materials`
--
ALTER TABLE `learning_materials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mood_entries`
--
ALTER TABLE `mood_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`username`),
  ADD KEY `entry_time` (`entry_time`);

--
-- Indexes for table `mooney_assessments`
--
ALTER TABLE `mooney_assessments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `password_reset_requests`
--
ALTER TABLE `password_reset_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments_tbl`
--
ALTER TABLE `appointments_tbl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=176;

--
-- AUTO_INCREMENT for table `community_blog_tbl`
--
ALTER TABLE `community_blog_tbl`
  MODIFY `blog_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2261;

--
-- AUTO_INCREMENT for table `journals`
--
ALTER TABLE `journals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `learning_materials`
--
ALTER TABLE `learning_materials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `mood_entries`
--
ALTER TABLE `mood_entries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=666;

--
-- AUTO_INCREMENT for table `mooney_assessments`
--
ALTER TABLE `mooney_assessments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `password_reset_requests`
--
ALTER TABLE `password_reset_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=456;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `mooney_assessments`
--
ALTER TABLE `mooney_assessments`
  ADD CONSTRAINT `mooney_assessments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
