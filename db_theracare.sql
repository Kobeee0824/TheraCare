-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2025 at 06:53 AM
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
  `diagnosis_by` varchar(255) DEFAULT NULL,
  `recommend_followup` tinyint(1) NOT NULL DEFAULT 0,
  `counseling_notes` text DEFAULT NULL,
  `cancellation_reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments_tbl`
--

INSERT INTO `appointments_tbl` (`id`, `username`, `datepicked`, `timeslot`, `status`, `dateCreated`, `dateUpdated`, `first_name`, `last_name`, `grade_level`, `accepted_by`, `rejection_reason`, `reason`, `diagnosis_notes`, `diagnosis_by`, `recommend_followup`, `counseling_notes`, `cancellation_reason`) VALUES
(141, '2023-001', '2025-05-01', '10:00 AM - 11:00 AM', 'completed', '2025-05-11 13:57:48', '2025-08-10 12:02:59', 'Juan', 'Cruz', '11', 'GC-004', NULL, 'Anxiety', 'iltgiyutyliuy', 'GC-004', 0, NULL, NULL),
(142, '2023-001', '2025-05-02', '03:00 PM - 04:00 PM', 'rejected', '2025-05-11 13:58:07', '2025-05-14 22:09:36', 'Juan', 'Cruz', '11', 'GC-001', 'No', 'Career Counseling', NULL, NULL, 0, NULL, NULL),
(143, '2023-001', '2025-06-05', '01:00 PM - 02:00 PM', 'completed', '2025-05-11 13:58:32', '2025-10-15 14:13:25', 'Juan', 'Cruz', '11', 'GC-001', NULL, 'Self-Esteem', 'Test October 15, 2025', 'GC-001', 0, NULL, NULL),
(145, '2023-001', '2025-08-15', '02:00 PM - 03:00 PM', 'cancelled', '2025-05-11 13:58:50', '2025-05-15 22:25:08', 'Juan', 'Cruz', '11', NULL, NULL, 'Relationship Issues', NULL, NULL, 0, NULL, NULL),
(146, '2023-002', '2025-05-30', '02:00 PM - 03:00 PM', 'completed', '2025-05-11 13:59:17', '2025-08-10 12:01:39', 'Michael', 'Blender', '12', 'GC-004', NULL, 'Anxiety', 'may anklelities sa left foot', 'GC-004', 0, NULL, NULL),
(147, '2023-002', '2025-06-09', '11:00 AM - 12:00 PM', 'accepted', '2025-05-11 13:59:25', '2025-08-10 12:00:27', 'Michael', 'Blender', '12', 'GC-004', NULL, 'Self-Esteem', NULL, NULL, 0, NULL, NULL),
(148, '2023-002', '2025-08-08', '08:00 AM - 09:00 AM', 'completed', '2025-05-11 13:59:33', '2025-08-10 12:00:40', 'Michael', 'Blender', '12', 'GC-004', NULL, 'Relationship Issues', 'i dunnoi', 'GC-004', 0, NULL, NULL),
(149, '2023-002', '2025-05-28', '11:00 AM - 12:00 PM', 'completed', '2025-05-11 13:59:40', '2025-08-10 11:59:50', 'Michael', 'Blender', '12', 'GC-004', NULL, 'Career Counseling', '', 'GC-004', 0, NULL, NULL),
(150, '2023-002', '2025-11-21', '10:00 AM - 11:00 AM', 'rejected', '2025-05-11 13:59:50', '2025-05-11 14:01:06', 'Michael', 'Blender', '12', 'GC-001', 'Sorry I cannot', 'Depression', NULL, NULL, 0, NULL, NULL),
(151, '2023-002', '2025-09-10', '08:00 AM - 09:00 AM', 'completed', '2025-05-11 14:00:06', '2025-08-10 11:40:38', 'Michael', 'Blender', '12', 'GC-001', NULL, 'Anxiety', 'Hi', 'GC-001', 0, NULL, NULL),
(152, '2023-003', '2025-05-01', '02:00 PM - 03:00 PM', 'rejected', '2025-05-14 22:03:11', '2025-05-14 22:10:24', 'They', 'View', '11', 'GC-001', 'No', 'Depression', NULL, NULL, 0, NULL, NULL),
(153, 'GC-003', '2025-05-01', '11:00 AM - 12:00 PM', 'accepted', '2025-05-15 21:34:05', '2025-08-08 02:23:45', 'Carl', 'Towns', NULL, 'GC-003', NULL, 'Anxiety', NULL, NULL, 0, NULL, NULL),
(154, '2023-001', '2025-05-02', '04:00 PM - 05:00 PM', 'accepted', '2025-05-17 04:14:11', '2025-08-08 02:23:43', 'Juan', 'Cruz', '11', 'GC-003', NULL, 'Anxiety', NULL, NULL, 0, NULL, NULL),
(155, '2023-009', '2025-05-16', '11:00 AM - 12:00 PM', 'completed', '2025-05-18 09:12:38', '2025-10-15 14:13:51', 'Kiele', 'hernandez', '12', 'GC-001', NULL, 'Depression', 'Test October 15, 2025', 'GC-001', 0, NULL, NULL),
(157, '2023-009', '2025-05-23', '08:00 AM - 09:00 AM', 'completed', '2025-05-18 09:26:36', '2025-10-15 14:13:43', 'Kiele', 'hernandez', '12', 'GC-001', NULL, 'Relationship Issues', 'Test October 15, 2025', 'GC-001', 0, NULL, NULL),
(159, '2023-009', '2025-05-27', '11:00 AM - 12:00 PM', 'completed', '2025-05-18 10:13:08', '2025-08-15 14:20:19', 'Kiele', 'hernandez', '12', 'GC-001', NULL, 'Depression', 'test', 'GC-001', 0, NULL, NULL),
(160, '2023-009', '2025-05-19', '01:00 PM - 02:00 PM', 'completed', '2025-05-18 10:55:15', '2025-08-09 12:49:50', 'Kiele', 'hernandez', '12', 'GC-001', NULL, 'Anxiety', 'check', 'GC-001', 0, NULL, NULL),
(165, '2023-004', '2025-08-13', '08:00 AM - 09:00 AM', 'completed', '2025-08-09 13:11:37', '2025-08-09 13:29:55', 'Le', 'James', '10', 'GC-001', NULL, 'test', 'test1', 'GC-001', 0, NULL, NULL),
(166, '2023-004', '2025-08-25', '04:00 PM - 05:00 PM', 'completed', '2025-08-09 13:32:27', '2025-08-09 13:33:35', 'Le', 'James', '10', 'GC-001', NULL, 'check', 'check', 'GC-001', 0, NULL, NULL),
(167, '2023-045', '2025-08-14', '01:00 PM - 02:00 PM', 'completed', '2025-08-10 11:42:39', '2025-08-10 11:44:03', 'Gian', 'Gloco', '9', 'GC-001', NULL, 'Career Counseling', 'May ubo sa utak', 'GC-001', 0, NULL, NULL),
(168, '2023-004', '2025-08-22', '11:00 AM - 12:00 PM', 'accepted', '2025-08-10 12:09:21', '2025-08-10 12:09:44', 'Le', 'James', '10', 'GC-004', NULL, 'I h8 myself', NULL, NULL, 0, NULL, NULL),
(169, '2023-045', '2025-10-16', '01:00 PM - 02:00 PM', 'completed', '2025-08-10 12:22:33', '2025-08-10 13:53:06', 'Gian', 'Gloco', '9', 'GC-004', NULL, 'Anxiety', 'wala', 'GC-004', 0, NULL, NULL),
(170, '2023-045', '2025-08-28', '03:00 PM - 04:00 PM', 'completed', '2025-08-10 13:50:17', '2025-08-10 13:51:59', 'Gian', 'Gloco', '9', 'GC-004', NULL, 'Relationship Issues', 'mnisadas', 'GC-004', 0, NULL, NULL),
(171, '2023-004', '2025-08-28', '04:00 PM - 05:00 PM', 'completed', '2025-08-15 11:11:20', '2025-08-15 11:12:26', 'Le', 'James', '10', 'GC-001', NULL, 'just talk', 'based on our consultation, you are ...', 'GC-001', 0, NULL, NULL),
(172, '2023-004', '2025-08-25', '08:00 AM - 09:00 AM', 'completed', '2025-08-15 13:53:59', '2025-08-15 13:57:31', 'Le', 'James', '10', 'GC-001', NULL, 'nervous', 'based on our consultation, you are doing good!', 'GC-001', 0, NULL, NULL),
(173, '2023-004', '2025-09-25', '08:00 AM - 09:00 AM', 'cancelled', '2025-09-11 10:02:49', '2025-09-11 10:02:54', 'Le', 'James', '10', NULL, NULL, 'test', NULL, NULL, 0, NULL, NULL),
(174, '2023-004', '2025-09-25', '08:00 AM - 09:00 AM', 'completed', '2025-09-11 10:03:06', '2025-10-15 14:12:08', 'Le', 'James', '10', 'GC-001', NULL, 'test', 'test October 15, 2025', 'GC-001', 0, NULL, NULL),
(175, '2023-045', '2025-09-29', '02:00 PM - 03:00 PM', 'cancelled', '2025-09-27 01:24:25', '2025-10-21 13:41:29', 'Gian', 'Gloco', '9', 'GC-004', NULL, 'Testing 9/27/2025', NULL, NULL, 0, NULL, 'YOU GHOSTED ME 9;41 10/21'),
(176, '2023-045', '2025-10-31', '01:00 PM - 02:00 PM', 'completed', '2025-10-02 16:39:20', '2025-10-02 17:10:41', 'Gian', 'Gloco', '9', 'GC-004', NULL, 'Appointment testing hosting 10/3', 'Testing hosting 10/3 part 2', 'GC-004', 0, NULL, NULL),
(177, '2023-045', '2025-09-26', '08:00 AM - 09:00 AM', 'cancelled', '2025-10-02 17:12:02', '2025-10-02 17:12:17', 'Gian', 'Gloco', '9', NULL, NULL, 'Self-Esteem', NULL, NULL, 0, NULL, NULL),
(178, '2023-045', '2025-11-11', '01:00 PM - 02:00 PM', 'rejected', '2025-10-02 17:12:14', '2025-10-02 17:12:39', 'Gian', 'Gloco', '9', 'GC-004', 'Testing hosting 10/3', 'Relationship Issues', NULL, NULL, 0, NULL, NULL),
(179, '2023-001', '2025-10-17', '11:00 AM - 12:00 PM', 'completed', '2025-10-03 07:07:50', '2025-10-15 14:13:17', 'Juan', 'Cruz', '11', 'GC-001', NULL, 'Relationship Issues', 'Test October 15, 2025', 'GC-001', 0, NULL, NULL),
(180, '2023-004', '2025-10-31', '08:00 AM - 09:00 AM', 'cancelled', '2025-10-03 10:46:57', '2025-10-03 10:47:28', 'Le', 'James', '10', NULL, NULL, 'Anxiety', NULL, NULL, 0, NULL, NULL),
(181, '2023-004', '2025-10-30', '08:00 AM - 09:00 AM', 'cancelled', '2025-10-03 12:02:10', '2025-10-15 13:58:38', 'Le', 'James', '10', NULL, NULL, 'Stress Management', NULL, NULL, 0, NULL, NULL),
(182, '2023-001', '2025-10-16', '08:00 AM - 09:00 AM', 'rejected', '2025-10-06 06:47:41', '2025-10-06 06:48:12', 'Juan', 'Cruz', '11', 'GC-004', 'busy', 'Test test 1', NULL, NULL, 0, NULL, NULL),
(183, '2023-001', '2025-10-02', '10:00 AM - 11:00 AM', 'pending', '2025-10-06 07:13:41', '2025-10-06 07:13:41', 'Juan', 'Cruz', '11', NULL, NULL, 'test', NULL, NULL, 0, NULL, NULL),
(184, '2023-001', '2025-10-01', '08:00 AM - 09:00 AM', 'completed', '2025-10-06 07:14:08', '2025-11-10 10:53:20', 'Juan', 'Cruz', '11', 'GC-001', NULL, 'Depression', 'You have been feeling down lately emotionally drained, unmotivated, and disconnected from the things that used to bring you joy. It’s been hard to concentrate, and even small tasks feel overwhelming.', 'GC-001', 0, NULL, NULL),
(185, '2023-001', '2025-05-01', '10:00 AM - 11:00 AM', 'cancelled', '2025-10-06 07:15:10', '2025-10-21 14:59:11', 'Juan', 'Cruz', '11', NULL, NULL, 'Anxiety', NULL, NULL, 0, NULL, NULL),
(186, '2023-001', '2025-10-16', '01:00 PM - 02:00 PM', 'completed', '2025-10-06 07:15:43', '2025-10-07 06:24:57', 'Juan', 'Cruz', '11', 'GC-004', NULL, 'test', 'test', 'GC-004', 0, NULL, NULL),
(187, '2023-045', '2025-10-16', '02:00 PM - 03:00 PM', 'completed', '2025-10-06 07:44:49', '2025-10-08 08:55:32', 'Gian', 'Gloco', '9', 'GC-004', NULL, 'Self-Esteem', 'edit test complete oct 7', 'GC-004', 0, NULL, NULL),
(188, '2023-001', '2025-10-23', '09:00 AM - 10:00 AM', 'completed', '2025-10-07 02:58:52', '2025-10-15 14:13:08', 'Juan', 'Cruz', '11', 'GC-001', NULL, 'Anxiety', 'Test October 15, 2025', 'GC-001', 0, NULL, NULL),
(189, '2023-004', '2025-10-09', '03:00 PM - 04:00 PM', 'completed', '2025-10-07 03:24:32', '2025-10-09 08:38:59', 'Le', 'James', '10', 'GC-004', NULL, 'test oct 7', 'test done', 'GC-004', 0, NULL, NULL),
(190, '2023-004', '2025-10-31', '02:00 PM - 03:00 PM', 'completed', '2025-10-15 13:58:18', '2025-10-15 14:18:11', 'Le', 'James', '10', 'GC-001', NULL, 'Test October 15, 2025', 'Test October 15, 2025', 'GC-001', 0, NULL, NULL),
(191, '2023-004', '2025-10-20', '10:00 AM - 11:00 AM', 'completed', '2025-10-18 13:43:23', '2025-10-18 13:55:54', 'Le', 'James', '10', 'GC-001', NULL, 'Testing 10/19/2025', 'Ok 10/19-2025', 'GC-001', 0, NULL, NULL),
(192, '2023-004', '2025-10-24', '08:00 AM - 09:00 AM', 'cancelled', '2025-10-18 13:45:08', '2025-10-18 13:47:09', 'Le', 'James', '10', NULL, NULL, 'Depression', NULL, NULL, 0, NULL, NULL),
(193, '2023-001', '2025-10-20', '08:00 AM - 09:00 AM', 'completed', '2025-10-19 02:44:18', '2025-10-19 03:05:19', 'Juan', 'Cruz', '11', 'GC-001', NULL, 'Love life', 'finish', 'GC-001', 0, NULL, NULL),
(194, '2023-001', '2026-01-01', '04:00 PM - 05:00 PM', 'cancelled', '2025-10-19 02:57:59', '2025-10-21 13:40:28', 'Juan', 'Cruz', '11', 'GC-004', NULL, 'Anxiety', NULL, NULL, 0, NULL, 'you ghosted me!!!!'),
(195, '2023-004', '2025-10-24', '08:00 AM - 09:00 AM', 'completed', '2025-10-19 14:08:49', '2025-11-07 15:09:25', 'Le', 'James', '10', 'GC-001', NULL, 'test', '11;09pm 11/7/2025 reco for another session', 'GC-001', 1, NULL, NULL),
(196, '2023-004', '2025-12-10', '08:00 AM - 09:00 AM', 'cancelled', '2025-10-20 14:25:03', '2025-10-21 14:47:29', 'Le', 'James', '10', NULL, NULL, 'Anxiety', NULL, NULL, 0, NULL, NULL),
(197, '2023-004', '2025-12-01', '08:00 AM - 09:00 AM', 'cancelled', '2025-10-20 14:43:49', '2025-10-21 14:47:17', 'Le', 'James', '10', NULL, NULL, 'Anxiety', NULL, NULL, 0, NULL, NULL),
(198, '2023-001', '2025-10-23', '03:00 PM - 04:00 PM', 'cancelled', '2025-10-21 14:40:04', '2025-10-21 14:44:09', 'Juan', 'Cruz', '12', 'GC-001', NULL, 'Depression', NULL, NULL, 0, NULL, 'Emergency kailangan ko umalis'),
(199, '2023-004', '2025-10-22', '02:00 PM - 03:00 PM', 'cancelled', '2025-10-21 14:54:23', '2025-10-21 14:54:53', 'Le', 'James', '10', 'GC-001', NULL, 'Relationship Issues', NULL, NULL, 0, NULL, '10;54pm'),
(200, '2023-001', '2025-10-23', '03:00 PM - 04:00 PM', 'cancelled', '2025-10-21 14:59:48', '2025-10-25 07:58:30', 'Juan', 'Cruz', '12', 'GC-001', NULL, 'Career Counseling', NULL, NULL, 0, NULL, 'no show si idol'),
(201, '2023-045', '2025-10-22', '01:00 PM - 02:00 PM', 'accepted', '2025-10-22 04:21:24', '2025-10-22 11:18:58', 'Gian', 'Gloco', '9', 'GC-004', NULL, '12:21PM October 22', NULL, NULL, 0, NULL, NULL),
(202, '2023-004', '2025-11-19', '01:00 PM - 02:00 PM', 'rejected', '2025-11-07 07:15:10', '2025-11-07 07:15:56', 'Le', 'James', '10', 'GC-2025-01', 'urent meeting', 'rest', NULL, NULL, 0, NULL, NULL),
(203, '2023-004', '2025-11-19', '01:00 PM - 02:00 PM', 'completed', '2025-11-07 07:16:14', '2025-11-07 07:17:55', 'Le', 'James', '10', 'GC-2025-01', NULL, 'Relationship Issues', 'test', 'GC-2025-01', 0, NULL, NULL),
(204, '2023-045', '2025-11-21', '03:00 PM - 04:00 PM', 'completed', '2025-11-07 15:09:55', '2025-11-07 15:23:45', 'Gian', 'Gloco', '9', 'GC-001', NULL, 'Career Counseling', '11;10pm reco test', 'GC-001', 1, 'Confidential ', NULL),
(205, '2023-004', '2025-11-19', '08:00 AM - 09:00 AM', 'completed', '2025-11-08 12:41:32', '2025-11-11 03:35:01', 'Le', 'James', '10', 'GC-001', NULL, 'Career Counseling', '', 'GC-001', 1, NULL, NULL),
(206, '2023-004', '2025-11-26', '01:00 PM - 02:00 PM', 'completed', '2025-11-08 12:50:15', '2025-11-22 14:49:46', 'Le', 'James', '10', 'GC-001', NULL, 'Relationship Issues', 'Finish', 'GC-001', 1, NULL, NULL),
(207, '2023-045', '2025-11-17', '09:00 AM - 10:00 AM', 'accepted', '2025-11-09 06:39:45', '2025-11-09 06:40:56', 'Gian', 'Gloco', '9', 'GC-004', NULL, 'Depression', NULL, NULL, 0, NULL, NULL),
(208, '2023-045', '2025-11-12', '08:00 AM - 09:00 AM', 'rejected', '2025-11-09 07:07:52', '2025-11-09 07:08:44', 'Gian', 'Gloco', '9', 'GC-004', 'urgentmeeting', 'Financial', NULL, NULL, 0, NULL, NULL),
(209, '2023-045', '2025-11-12', '08:00 AM - 09:00 AM', 'cancelled', '2025-11-09 07:32:07', '2025-11-09 07:32:10', 'Gian', 'Gloco', '9', NULL, NULL, 'Depression', NULL, NULL, 0, NULL, NULL),
(210, '2023-045', '2025-11-12', '09:00 AM - 10:00 AM', 'accepted', '2025-11-09 07:33:03', '2025-11-09 07:35:22', 'Gian', 'Gloco', '9', 'GC-004', NULL, 'Anxiety', NULL, NULL, 0, NULL, NULL),
(211, '2023-001', '2025-11-14', '08:00 AM - 09:00 AM', 'accepted', '2025-11-09 08:30:17', '2025-11-09 08:30:57', 'Juan', 'Cruz', '12', 'GC-004', NULL, 'Financial', NULL, NULL, 0, NULL, NULL),
(212, '22-0310', '2025-12-18', '11:00 AM - 12:00 PM', 'accepted', '2025-11-10 07:10:30', '2025-11-12 07:10:10', 'Zane Inigo', 'Adversalo', '4', 'GC-004', NULL, 'Anxiety', NULL, NULL, 0, NULL, NULL),
(213, '2023-001', '2025-11-11', '08:00 AM - 09:00 AM', 'completed', '2025-11-10 09:56:46', '2025-11-11 03:36:16', 'Juan', 'Cruz', '12', 'GC-001', NULL, 'Depression', 'Tesst ko lang', 'GC-001', 1, NULL, NULL),
(214, '2023-001', '2025-11-11', '08:00 AM - 09:00 AM', 'cancelled', '2025-11-10 10:01:26', '2025-11-10 10:01:32', 'Juan', 'Cruz', '12', NULL, NULL, 'Relationship Issues', NULL, NULL, 0, NULL, NULL),
(215, '24-0028', '2025-11-21', '08:00 AM - 09:00 AM', 'completed', '2025-11-10 11:16:52', '2025-11-11 09:16:16', 'Stephanie', 'Quiman', '8', 'GC-002', NULL, 'Stress Management', 'finish', 'GC-002', 0, NULL, NULL),
(216, '25-0010', '2025-11-10', '09:00 AM - 10:00 AM', 'completed', '2025-11-10 11:16:54', '2025-11-11 08:46:55', 'Stephanie', 'Quiman', '11', 'GC-002', NULL, 'Career Counseling', 'Comeback next week', 'GC-002', 1, 'This person needs care', NULL),
(217, '2023-004', '2025-11-12', '02:00 PM - 03:00 PM', 'completed', '2025-11-10 11:16:55', '2025-11-11 14:06:53', 'Le', 'James', '10', 'GC-001', NULL, 'grade consultaiton', 'Good job!', 'GC-001', 0, NULL, NULL),
(218, '16-0154', '2025-11-12', '11:00 AM - 12:00 PM', 'completed', '2025-11-11 06:08:15', '2025-11-11 08:44:52', 'Abigail', 'David', '7', 'GC-001', NULL, 'Career Counseling', 'Needs a follow up consultation', 'GC-001', 1, 'Needs attention', NULL),
(219, '2023-045', '2025-11-14', '11:00 AM - 12:00 PM', 'completed', '2025-11-11 09:32:10', '2025-11-11 09:35:59', 'Gian', 'Gloco', '9', 'GC-004', NULL, 'Tired', 'test 11//11/2025', 'GC-004', 1, NULL, NULL),
(220, '2023-001', '2025-11-24', '01:00 PM - 02:00 PM', 'cancelled', '2025-11-11 10:40:51', '2025-11-11 10:41:24', 'Juan', 'Cruz', '12', NULL, NULL, 'I h8 myself', NULL, NULL, 0, NULL, NULL),
(221, '2023-004', '2025-11-17', '02:00 PM - 03:00 PM', 'completed', '2025-11-14 06:32:31', '2025-11-14 06:35:00', 'Le', 'James', '10', 'GC-001', NULL, 'sad lang', 'hello Sixtus I', 'GC-001', 1, NULL, NULL),
(222, '2023-004', '2025-11-20', '02:00 PM - 03:00 PM', 'completed', '2025-11-17 13:10:18', '2025-11-17 13:12:09', 'Le', 'James', '10', 'GC-001', NULL, 'Depression', 'test', 'GC-001', 0, NULL, NULL),
(223, '2023-004', '2025-11-28', '08:00 AM - 09:00 AM', 'completed', '2025-11-18 15:49:25', '2025-11-18 15:54:15', 'Le', 'James', '10', 'GC-001', NULL, 'cloudflare is back', 'good job po!', 'GC-001', 1, 'for guidance counselors only :) as recommended', NULL),
(224, '2023-004', '2025-12-01', '01:00 PM - 02:00 PM', 'cancelled', '2025-11-22 14:44:45', '2025-11-22 14:45:40', 'Le', 'James', '10', NULL, NULL, 'For defense', NULL, NULL, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `community_blog_tbl`
--

CREATE TABLE `community_blog_tbl` (
  `blog_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `content` text NOT NULL,
  `timestamp` datetime DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0,
  `is_pinned` tinyint(1) DEFAULT 0,
  `deletion_timestamp` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `community_blog_tbl`
--

INSERT INTO `community_blog_tbl` (`blog_id`, `username`, `content`, `timestamp`, `is_deleted`, `is_pinned`, `deletion_timestamp`) VALUES
(27, '2023-001', 'Hi', '2025-05-03 23:27:45', 0, 0, NULL),
(28, '2023-001', 'Hello', '2025-05-03 23:27:57', 0, 0, NULL),
(29, '2023-001', 'surjfjfkdljfklsdjflksajdflksdjfskldjfsdkljfsdkljfsdlkjfsdklfjskljfskdljfskldfjsklfjsdklfjsklfjsdklfjsklfjskldfjsdklfjsdklfjsdklfjskldfjsdkljfsdklfjlskdfjslkdfjsliodkfjskldfjskldfjsdklfjsdklfljsdfsdlakfjlaskdfjsdklfjasdlfjasdoifjasdiofusarioftguweritguwriotuw4triw-0WTRU24iyt358yt79rtiqpour9preqwyuetrohgpJWIORTH7W4YT084548GH0EKJitkhwutyh', '2025-05-04 07:59:27', 0, 0, NULL),
(30, '2023-001', 'SDTAVOPG;8IREYP9AEURY9PAERTYABERP9EQABRTHHHHHHQHAQAQAQAQAQAQ;QQQQQQQ;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;Q;QEARP8TYPAE58IH0PE58IAY\'P0WI5Y0PA9850PSI\'50PYIS5PO\'Y\'IOSR5POEY9SR5P;O\'Y9\'S4P;4SSS4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4S4', '2025-05-04 07:59:57', 0, 0, NULL),
(32, '2023-002', 'omg im so happpyyy!!!! testing', '2025-05-05 16:16:00', 0, 0, NULL),
(33, '2023-001', 'hello asnflsjdnglkjsrdhfglieru jnoie5u4ty8o54u7il jnb l kqe uop9', '2025-05-05 20:48:06', 0, 0, NULL),
(41, '2023-003', 'hellooo', '2025-05-14 22:01:31', 0, 0, NULL),
(42, '2023-001', 'helllooo pooooo', '2025-05-16 01:03:28', 0, 0, NULL),
(44, '2023-001', 'hellol!', '2025-05-17 03:31:01', 0, 0, NULL),
(45, '2023-001', 'K ! l l', '2025-05-18 10:49:00', 0, 0, NULL),
(46, '2023-001', 'HELLO GOODMORNING', '2025-05-18 10:49:54', 0, 0, NULL),
(47, 'GC-001', 'good mornminmg', '2025-08-08 03:03:31', 0, 0, NULL),
(48, 'GC-004', 'Heloooo', '2025-08-10 12:13:22', 0, 0, NULL),
(50, 'ADMIN-002', 'few more days before school :)', '2025-08-15 12:28:55', 0, 0, NULL),
(2183, 'I am struggling with anxiety and need support from', 'js_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2184, 'Mental health resources have been helpful for my r', 'js_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2185, 'Therapy sessions are making a difference in my lif', 'js_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2186, 'Looking for wellness tips to manage daily stress', 'js_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2187, 'Community support has been amazing during difficul', 'js_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2188, 'Need advice on coping with anxiety and depression', 'js_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2189, 'Wellness journey has been challenging but rewardin', 'js_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2190, 'Mental health awareness is important for everyone', 'js_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2191, 'ANXIETY is affecting my daily life', 'case_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2192, 'Mental Health resources are available', 'case_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2193, 'THERAPY sessions help with recovery', 'case_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2194, 'Wellness tips for STRESS management', 'case_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2195, 'I am struggling with anxiety disorders', 'partial_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2196, 'Mental health awareness is important', 'partial_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2197, 'Therapy sessions are helpful', 'partial_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2198, 'Wellness programs are available', 'partial_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2199, 'Community support groups exist', 'partial_test_1758433334', '2025-09-21 13:42:14', 0, 0, NULL),
(2246, 'edit_test_user_1758434443', 'Original content for editing test', '2025-09-21 14:00:43', 0, 0, NULL),
(2248, 'edit_test_user_1758434510', 'Original content for editing test', '2025-09-21 14:01:50', 0, 0, NULL),
(2250, 'edit_test_user_1758434520', 'Original content for editing test', '2025-09-21 14:02:00', 0, 0, NULL),
(2253, 'edit_test_user_1758434539', 'Original content for editing test', '2025-09-21 14:02:19', 0, 0, NULL),
(2255, 'edit_test_user_1758434553', 'Original content for editing test', '2025-09-21 14:02:33', 0, 0, NULL),
(2257, 'edit_test_user_1758434573', 'Original content for editing test', '2025-09-21 14:02:53', 0, 0, NULL),
(2260, 'edit_test_user_1758434593', 'Original content for editing test', '2025-09-21 14:03:13', 0, 0, NULL),
(2261, '2023-045', 'Hosting teesting 10/3', '2025-10-02 16:33:39', 0, 0, NULL),
(2262, 'GC-004', 'Consultant testing hosting 10/3', '2025-10-02 16:42:11', 0, 0, NULL),
(2263, 'ADMIN-002', 'Admin comm blog testing hosting 10/3', '2025-10-02 16:47:59', 0, 0, NULL),
(2265, '2023-004', 'oct 6', '2025-10-06 07:31:39', 0, 0, NULL),
(2268, 'GC-004', 'Test October 15, 2025', '2025-10-15 14:09:16', 0, 0, NULL),
(2269, 'ADMIN-002', 'Test October 15, 2025 Admin', '2025-10-15 14:54:23', 0, 0, NULL),
(2271, '2023-004', 'Test 10/19/25', '2025-10-18 13:36:26', 0, 0, NULL),
(2274, 'ADMIN-002', 'test', '2025-10-19 13:55:51', 0, 0, NULL),
(2276, 'ADMIN-002', 'test 10:36pm ', '2025-10-19 14:36:33', 0, 0, NULL),
(2277, 'ADMIN-002', 'Testing', '2025-10-19 14:38:18', 0, 0, NULL),
(2279, 'ADMIN-002', '10:38 PM October 19, 2025', '2025-10-19 14:39:02', 0, 0, NULL),
(2280, 'ADMIN-002', 'Testing 10:49 PM October 19, 2025', '2025-10-19 14:49:54', 0, 0, NULL),
(2284, '2023-001', 'Post 11:54pm', '2025-10-19 15:54:30', 0, 0, NULL),
(2325, '2023-045', 'Test ', '2025-11-09 06:35:50', 0, 0, NULL),
(2330, '22-0310', 'Stay Safe Pilipinas!', '2025-11-10 07:07:44', 0, 0, NULL),
(2331, '22-0310', 'hello world please stay safe', '2025-11-10 08:42:41', 0, 0, NULL),
(2332, '25-0010', 'Hello po', '2025-11-10 11:12:44', 0, 0, NULL),
(2333, '2023-004', 'hello po ', '2025-11-10 11:12:46', 0, 0, NULL),
(2334, '24-0028', 'stay safe everyone!', '2025-11-10 11:12:59', 0, 0, NULL),
(2335, '2023-004', 'hello', '2025-11-11 06:06:15', 0, 0, NULL),
(2336, '16-0154', 'hi', '2025-11-11 06:06:16', 0, 0, NULL),
(2337, '2023-045', '11/11', '2025-11-11 09:28:35', 0, 0, NULL),
(2342, '12-0530', 'Helloo! Stay safe, everyoneee!', '2025-11-11 10:56:21', 0, 1, NULL),
(2343, '13-0162', 'Hello pu! Stay safe kau dyan <3', '2025-11-11 12:40:04', 0, 1, NULL),
(2350, '14-00089', 'Hhahahahhahahahhaha', '2025-11-14 06:25:57', 0, 0, NULL),
(2351, '14-00089', 'Ibabalik kita ', '2025-11-14 06:26:18', 0, 0, NULL),
(2353, '2026-001', 'Exempted kayo sa quiz lahat ng andito!!', '2025-11-14 06:27:03', 0, 0, NULL),
(2355, '14-00089', 'Ryeuhdeuheuhhd', '2025-11-14 06:27:30', 0, 0, NULL),
(2356, '2023-004', 'cloudflare is back!', '2025-11-18 15:46:09', 0, 1, NULL);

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
(46, '2023-045', 'Teqst 2 testing hostingg', 'sadasdsadsada 10/3', '2025-08-07 18:30:25'),
(56, '2023-004', 'How my day went by...', 'Today was an amazing day considering the fact that our Prelim Exam has just ended...', '2025-10-03 11:05:13'),
(67, '2023-004', 'hello', 'hello', '2025-10-07 06:03:14'),
(68, '2023-018', 'Journal Testing', 'Test', '2025-10-09 02:31:27'),
(83, '2023-004', 'today', 'description 2', '2025-10-09 08:13:51'),
(85, '2023-004', 'Today is a good day...', 'Just woke up in the morning gotta thank God. I don\'t know but today seems kinda hot. I need umbrella', '2025-10-15 13:46:32'),
(90, '2023-001', 'SAMPLE 2', 'I love music', '2025-10-26 05:27:52'),
(91, '2023-001', 'SAMPLE 1', 'I have a wonderful day', '2025-10-26 05:32:34'),
(97, '2023-001', 'uwan', 'test', '2025-11-09 08:24:56'),
(98, '22-0310', 'hello', 'hello Philippines pls stay safe sa bagyo.', '2025-11-10 07:04:41'),
(99, '22-0310', 'hello', 'hello world', '2025-11-10 08:41:20'),
(100, '2023-004', 'hello', 'hello', '2025-11-10 11:09:37'),
(101, '25-0010', 'good day', 'hi', '2025-11-10 11:09:38'),
(102, '24-0028', 'hello', 'hi', '2025-11-10 11:09:42'),
(103, '16-0154', 'hello', 'hello', '2025-11-11 06:04:41'),
(104, '2023-004', 'hello', 'hello', '2025-11-11 06:04:41'),
(105, '2023-001', 'nov 11', 'journal', '2025-11-11 08:09:04'),
(106, '2025-001', 'Test', 'Capstone hard af', '2025-11-11 10:26:43'),
(107, '12-0530', 'Angas', 'Galing galing woah', '2025-11-11 10:28:19'),
(109, '12-0530', 'SIP', 'SIP SIP, ako ay naaapi sa dami ng SIP', '2025-11-11 10:57:38'),
(110, '13-0162', 'Pers Tyme', 'Excited na medyo tinatamad na medyo pagod na sa buhay. Sana maging ok naman ung day ko tomorrow and sana ren chill muna ung back to school after long weekends.', '2025-11-11 12:38:00'),
(111, '2023-004', 'Test', 'Test', '2025-11-14 06:19:30');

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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `source` varchar(255) NOT NULL DEFAULT '' COMMENT 'Source/creator attribution',
  `copyright_agreement` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'User agreed to copyright compliance',
  `uploader_name` varchar(255) NOT NULL DEFAULT '' COMMENT 'Name of the consultant who uploaded',
  `upload_date` timestamp NULL DEFAULT current_timestamp() COMMENT 'When the material was uploaded'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `learning_materials`
--

INSERT INTO `learning_materials` (`id`, `title`, `description`, `file_path`, `material_type`, `thumbnail`, `created_at`, `source`, `copyright_agreement`, `uploader_name`, `upload_date`) VALUES
(60, 'Mental Health Awareness', 'This material can help you understand more about Mental Health.', 'https://www.youtube.com/embed/ExEXOfe81Nc', 'youtube', NULL, '2025-10-15 14:28:38', 'https://www.youtube.com/watch?v=ExEXOfe81Nc', 1, 'Maria Reyes', '2025-10-15 22:28:38'),
(65, 'Mental Health Program Event on October 29, 2025', 'Everyone is encouraged to attend the program event on October 29, 2025 from 1:00 pm to 3:00 pm at SAS Gymnasium.', 'uploads/1760539715_mental health poster sample.jpg', 'file', 'uploads/1760539715_thumb_mental health upload file thumbnail.png', '2025-10-15 14:48:35', 'Mrs. Maria Reyes', 1, 'Maria Reyes', '2025-10-15 22:48:35'),
(66, 'The Importance of Mental Health Awareness', 'This an article that helps you to better understand Mental Health.', 'https://www.pinerest.org/newsroom/articles/mental-health-awareness-blog/', 'article', 'uploads/1760539839_mental health article link thumbnail.jpg', '2025-10-15 14:50:39', 'https://www.pinerest.org/newsroom/articles/mental-health-awareness-blog/', 1, 'Maria Reyes', '2025-10-15 22:50:39'),
(67, 'Mental Health', 'Test 10/19', 'https://www.youtube.com/embed/NQcYZplTXnQ', 'youtube', NULL, '2025-10-18 14:05:24', 'https://www.youtube.com/watch?v=NQcYZplTXnQ', 1, 'Maria Reyes', '2025-10-18 22:05:24');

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
(666, '2023-045', 5, 'Mood teesting hosting 10/3', '2025-10-02 16:37:49', '2025-10-02 16:37:49'),
(667, '2023-004', 5, 'deployed na :)', '2025-10-02 17:20:54', '2025-10-02 17:20:54'),
(668, '2023-004', 4, 'test', '2025-10-02 17:22:13', '2025-10-02 17:22:13'),
(669, '2023-001', 5, 'Test1 mobile', '2025-10-03 02:49:31', '2025-10-03 02:49:31'),
(670, '2023-004', 2, 'feeling a little bit scared...', '2025-10-03 11:08:52', '2025-10-03 11:08:52'),
(671, '2023-045', 1, 'sd;jglfalkddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddd', '2025-10-06 06:22:28', '2025-10-06 06:22:28'),
(672, '2023-001', 4, 'test', '2025-10-06 07:19:57', '2025-10-06 07:19:57'),
(673, '2023-004', 5, 'test', '2025-10-06 07:23:34', '2025-10-06 07:23:34'),
(674, '2023-001', 2, 'N/a', '2025-10-06 09:13:19', '2025-10-06 09:13:19'),
(675, '2023-004', 1, 'testing angry time is 9:42pm 10/6', '2025-10-06 13:42:55', '2025-10-06 13:42:55'),
(676, '2023-004', 5, 'testing 9;56pm october 6', '2025-10-06 21:56:47', '2025-10-06 21:56:47'),
(677, '2023-045', 5, 'testing 10;57pm', '2025-10-06 22:57:12', '2025-10-06 22:57:12'),
(678, '2023-004', 3, 'testing lang po hehe', '2025-10-06 23:03:14', '2025-10-06 23:03:14'),
(679, '2023-004', 1, 'ttest 10/7 10:47am', '2025-10-07 10:47:40', '2025-10-07 10:47:40'),
(680, '2023-001', 5, 'just happy', '2025-10-07 11:00:06', '2025-10-07 11:00:06'),
(681, '2023-004', 2, 'I dont know what will i do', '2025-10-07 11:20:49', '2025-10-07 11:20:49'),
(682, '2023-004', 3, 'malungkot ako', '2025-10-07 14:04:47', '2025-10-07 14:04:47'),
(683, '2023-045', 5, 'Cool day 😊', '2025-10-08 03:43:15', '2025-10-08 03:43:15'),
(684, '2023-045', 4, 'Testing 045', '2025-10-08 15:17:07', '2025-10-08 15:17:07'),
(685, '2023-004', 5, 'happy oct 9 1:39 am', '2025-10-09 01:39:18', '2025-10-09 01:39:18'),
(686, '2023-004', 4, 'test', '2025-10-09 02:11:19', '2025-10-09 02:11:19'),
(687, '2023-004', 1, 'test 8am', '2025-10-09 08:00:28', '2025-10-09 08:00:28'),
(688, '2023-045', 4, 'test 10-9 8:07am', '2025-10-09 08:07:29', '2025-10-09 08:07:29'),
(689, '2023-045', 1, '10-9 11:34am', '2025-10-09 11:34:28', '2025-10-09 11:34:28'),
(690, '2023-004', 5, 'happy 10/9', '2025-10-09 16:17:21', '2025-10-09 16:17:21'),
(691, '2023-004', 5, 'Today is a good day...', '2025-10-15 21:47:55', '2025-10-15 21:47:55'),
(692, '2023-004', 2, 'feeling anxious...', '2025-10-15 21:48:33', '2025-10-15 21:48:33'),
(693, '2023-001', 5, 'Test Oct 15', '2025-10-15 23:46:19', '2025-10-15 23:46:19'),
(694, '2023-004', 4, 'Test Neutral October 16, 2025', '2025-10-16 00:16:27', '2025-10-16 00:16:27'),
(695, '2023-004', 3, 'Test 2 Oct 16, 2025', '2025-10-16 01:08:49', '2025-10-16 01:08:49'),
(696, '2023-004', 1, 'Test October 17, 2025', '2025-10-17 04:05:46', '2025-10-17 04:05:46'),
(697, '2023-001', 5, 'Test October 17, 2025', '2025-10-17 22:55:56', '2025-10-17 22:55:56'),
(698, '2023-004', 2, 'Test', '2025-10-18 00:01:47', '2025-10-18 00:01:47'),
(699, '2023-004', 3, 'test oct 18, 2025', '2025-10-18 00:02:21', '2025-10-18 00:02:21'),
(700, '2023-004', 5, 'Happy at 10/18-2025', '2025-10-18 21:29:44', '2025-10-18 21:29:44'),
(701, '2023-001', 5, 'Happy', '2025-10-19 10:47:14', '2025-10-19 10:47:14'),
(702, '2023-001', 1, 'Angry', '2025-10-19 10:47:24', '2025-10-19 10:47:24'),
(703, '2023-001', 4, 'Neutral', '2025-10-19 10:47:31', '2025-10-19 10:47:31'),
(704, '2023-004', 5, 'Test 1010', '2025-10-19 10:47:33', '2025-10-19 10:47:33'),
(705, '2023-001', 2, 'Anxious', '2025-10-19 10:47:39', '2025-10-19 10:47:39'),
(706, '2023-001', 3, 'Sad.', '2025-10-19 10:47:48', '2025-10-19 10:47:48'),
(707, '2023-001', 4, 'time check 9:46am', '2025-10-20 09:46:52', '2025-10-20 09:46:52'),
(708, '2023-045', 1, '5;59pm', '2025-10-20 17:59:13', '2025-10-20 17:59:13'),
(709, '2023-045', 5, 'Happy', '2025-10-20 18:36:40', '2025-10-20 18:36:40'),
(710, '2023-045', 2, 'test', '2025-10-20 18:50:38', '2025-10-20 18:50:38'),
(711, '2023-004', 4, '4;34pm', '2025-10-21 16:34:40', '2025-10-21 16:34:40'),
(712, '2023-001', 5, 'ready for final defense', '2025-10-23 14:21:02', '2025-10-23 14:21:02'),
(713, '2023-001', 5, 'Kasi happy lang', '2025-10-25 15:59:56', '2025-10-25 15:59:56'),
(714, '2023-004', 5, 'test', '2025-11-07 13:42:50', '2025-11-07 13:42:50'),
(715, '2023-004', 5, 'happy', '2025-11-07 15:06:45', '2025-11-07 15:06:45'),
(716, '2023-001', 3, 'sad', '2025-11-08 15:36:57', '2025-11-08 15:36:57'),
(717, '2023-001', 5, 'happy', '2025-11-08 15:39:57', '2025-11-08 15:39:57'),
(718, '2023-045', 5, 'Test', '2025-11-09 14:32:42', '2025-11-09 14:32:42'),
(719, '2023-045', 3, 'TEst', '2025-11-09 14:33:36', '2025-11-09 14:33:36'),
(720, '2023-045', 2, 'Test', '2025-11-09 15:00:50', '2025-11-09 15:00:50'),
(721, '2023-001', 5, 'Test', '2025-11-09 16:26:35', '2025-11-09 16:26:35'),
(722, '22-0310', 5, 'i\'m feeling happy', '2025-11-10 15:06:51', '2025-11-10 15:06:51'),
(723, '22-0310', 4, 'neutral', '2025-11-10 16:41:45', '2025-11-10 16:41:45'),
(724, '25-0010', 2, 'Daming peta', '2025-11-10 19:10:49', '2025-11-10 19:10:49'),
(725, '2023-004', 5, 'happy', '2025-11-10 19:10:54', '2025-11-10 19:10:54'),
(726, '2023-004', 5, 'hello', '2025-11-11 14:05:17', '2025-11-11 14:05:17'),
(727, '16-0154', 5, 'hi', '2025-11-11 14:05:17', '2025-11-11 14:05:17'),
(728, '2023-001', 5, 'Test nov 11', '2025-11-11 16:09:44', '2025-11-11 16:09:44'),
(729, '2023-045', 1, 'angry test', '2025-11-11 17:26:37', '2025-11-11 17:26:37'),
(730, '2025-001', 5, 'Happy 11/11/2025', '2025-11-11 18:29:08', '2025-11-11 18:29:08'),
(731, '12-0530', 3, 'Ayoko na po, may pasok bukas huhu :CC 11/11/2025', '2025-11-11 18:50:31', '2025-11-11 18:50:31'),
(732, '13-0162', 4, 'Waley naman aku masyado nararamdaman sa pagbabalik sa school. Tapos ko narin naman din halos lahat ng need kung gawen so chill muna akez.', '2025-11-11 20:38:56', '2025-11-11 20:38:56'),
(733, '12-0530', 2, 'Presentation na namin bukaaaass oh noooo so anxiety-inducing ANXIETY-INDUCING??? HAHAHBSHABDHSBA', '2025-11-11 22:07:27', '2025-11-11 22:07:27'),
(734, '14-00089', 5, 'Okay lang miss ko na siya', '2025-11-14 14:20:21', '2025-11-14 14:20:21'),
(735, '14-00089', 1, 'Bithchshhsduhwd', '2025-11-14 14:20:28', '2025-11-14 14:20:28'),
(736, '14-00089', 4, 'I misss uu', '2025-11-14 14:20:36', '2025-11-14 14:20:36'),
(737, '17-0215', 4, 'gutom', '2025-11-14 14:20:43', '2025-11-14 14:20:43'),
(738, '2023-004', 5, 'graduating na kami hehehe', '2025-11-14 14:21:39', '2025-11-14 14:21:39'),
(739, '2023-004', 5, 'cloudflare is back!', '2025-11-18 23:38:41', '2025-11-18 23:38:41'),
(740, '2023-004', 5, 'cloudflare is finally back 11:44pm', '2025-11-18 23:44:51', '2025-11-18 23:44:51'),
(741, '07-0451', 5, 'test', '2025-11-19 00:10:49', '2025-11-19 00:10:49'),
(742, '2023-004', 1, 'test', '2025-11-22 02:20:43', '2025-11-22 02:20:43'),
(743, '2023-004', 2, 'Test', '2025-11-22 19:08:02', '2025-11-22 19:08:02'),
(744, '2023-004', 5, 'I am happy tonight 11/22', '2025-11-22 22:29:29', '2025-11-22 22:29:29'),
(745, '2023-001', 5, 'Happy Day! ❤️', '2025-11-23 10:01:51', '2025-11-23 10:01:51'),
(746, '2023-001', 1, 'Pissed off!', '2025-11-23 10:02:34', '2025-11-23 10:02:34');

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
(21, 15, '2025-09-27 01:26:34', '[\"40\",\"118\",\"153\",\"181\",\"189\"]', '[\"153\",\"181\",\"189\"]', 'yes', 'test 2 9/27/2025'),
(22, 15, '2025-10-02 16:38:40', '[\"9\",\"158\",\"82\",\"76\",\"56\"]', '[\"9\"]', 'yes', 'Testing Self assessment hosting 10/3'),
(23, 9, '2025-10-02 17:26:51', '[\"33\",\"86\",\"119\",\"127\",\"134\",\"154\",\"79\",\"104\",\"169\",\"29\",\"46\",\"54\",\"137\",\"172\",\"197\",\"56\",\"126\",\"133\"]', '[\"154\",\"79\",\"46\",\"172\",\"197\"]', 'yes', 'test'),
(24, 1, '2025-10-02 18:01:04', '[\"94\"]', '[\"94\"]', 'yes', 'testing self assessment hosting part 2 student'),
(25, 1, '2025-10-02 18:03:14', '[\"134\",\"2\",\"105\",\"53\",\"75\",\"109\",\"93\"]', '[\"134\",\"109\"]', 'yes', 'testing self assessment part 3 student '),
(26, 9, '2025-10-03 11:40:45', '[\"1\",\"64\",\"71\",\"101\",\"20\",\"80\",\"29\",\"81\",\"185\",\"116\",\"136\",\"117\",\"172\",\"63\",\"110\"]', '[\"1\",\"80\",\"116\",\"136\",\"63\",\"110\"]', 'yes', 'The selected concerns made me question my existence... '),
(27, 15, '2025-10-03 18:02:27', '[\"1\",\"33\",\"41\",\"49\",\"155\",\"175\",\"183\",\"191\",\"105\",\"113\",\"157\",\"163\",\"60\",\"81\",\"106\",\"124\",\"151\",\"197\",\"16\",\"56\",\"85\",\"93\",\"118\",\"126\",\"153\",\"161\",\"181\",\"189\"]', '[\"1\",\"41\",\"105\",\"197\",\"56\",\"85\",\"189\"]', 'yes', 'testing self assessment hosting 10/4'),
(28, 15, '2025-10-05 04:56:26', '[\"49\"]', '[\"49\"]', 'no', 'Test'),
(29, 15, '2025-10-05 13:58:23', '[\"189\"]', '[\"189\"]', 'no', 'test'),
(30, 15, '2025-10-05 14:03:52', '[\"78\"]', '[\"78\"]', 'yes', 'sdsdsd'),
(31, 9, '2025-10-06 07:33:18', '[\"33\",\"127\",\"18\",\"50\",\"71\",\"79\",\"20\",\"45\",\"150\",\"46\",\"82\",\"15\",\"84\",\"63\",\"93\"]', '[\"127\",\"20\",\"45\",\"150\",\"84\",\"63\"]', 'no', 'test lang '),
(32, 9, '2025-10-07 03:31:43', '[\"9\",\"127\",\"134\",\"10\",\"50\",\"101\",\"12\",\"60\",\"81\",\"82\",\"108\",\"84\",\"109\",\"8\",\"56\",\"99\",\"196\"]', '[\"101\",\"108\"]', 'yes', 'test oct 7, 2025'),
(33, 9, '2025-10-07 06:11:36', '[\"21\",\"97\",\"116\",\"143\",\"171\"]', '[\"143\",\"171\"]', 'no', 'reason'),
(34, 15, '2025-10-07 11:35:54', '[\"25\"]', '[\"25\"]', 'yes', 'yes'),
(35, 15, '2025-10-07 11:44:00', '[\"1\",\"9\",\"21\"]', '[\"1\"]', 'yes', 'ersdasdd'),
(37, 9, '2025-10-09 08:26:13', '[\"9\",\"17\",\"41\",\"86\",\"71\",\"87\"]', '[\"17\"]', 'yes', 'test'),
(38, 9, '2025-10-15 13:55:17', '[\"64\",\"103\",\"127\",\"174\",\"10\",\"65\",\"79\",\"101\",\"147\",\"44\",\"102\",\"105\",\"129\",\"60\",\"81\",\"122\",\"22\",\"46\",\"23\",\"55\",\"24\",\"40\",\"85\",\"126\"]', '[\"103\",\"101\",\"147\",\"105\",\"129\",\"60\",\"40\",\"85\",\"126\"]', 'yes', 'Test October 15, 2025'),
(39, 9, '2025-10-18 13:40:33', '[\"1\",\"10\",\"20\",\"13\",\"22\"]', '[\"1\"]', 'yes', 'Test 10/18/2025'),
(40, 15, '2025-10-19 02:48:53', '[\"29\"]', '[\"29\"]', 'no', 'None'),
(41, 1, '2025-10-19 02:57:26', '[\"2\",\"10\",\"18\",\"26\",\"34\"]', '[\"2\",\"10\",\"18\",\"26\"]', 'yes', 'no'),
(42, 9, '2025-10-19 02:58:25', '[\"64\",\"18\",\"20\"]', '[\"64\",\"18\"]', 'no', 'No'),
(43, 15, '2025-10-19 10:00:49', '[\"9\",\"17\",\"21\"]', '[\"21\"]', 'yes', 'testing'),
(44, 1, '2025-10-20 01:37:43', '[\"1\",\"64\",\"103\",\"10\"]', '[\"1\",\"64\"]', 'no', 'time check 9:37am'),
(45, 9, '2025-10-20 09:08:06', '[\"1\",\"10\",\"66\",\"130\",\"23\"]', '[\"66\",\"130\",\"23\"]', 'yes', 'test'),
(46, 9, '2025-10-20 09:20:47', '[\"1\",\"33\"]', '[\"1\"]', 'yes', '5:20pm'),
(47, 9, '2025-10-20 09:23:40', '[\"18\"]', '[\"18\"]', 'yes', '5:23pm'),
(48, 15, '2025-10-20 09:28:03', '[\"9\",\"21\",\"33\"]', '[\"9\"]', 'yes', '5:27PM'),
(49, 15, '2025-10-20 09:31:40', '[\"52\",\"66\",\"88\",\"130\",\"141\",\"150\",\"15\"]', '[\"141\",\"150\"]', 'yes', '5:31pm'),
(50, 15, '2025-10-20 09:35:01', '[\"59\",\"106\",\"16\"]', '[\"16\"]', 'yes', '5:34pm'),
(51, 15, '2025-10-20 09:39:14', '[\"1\",\"9\",\"146\",\"154\",\"157\",\"163\",\"91\",\"188\",\"145\"]', '[\"146\",\"157\",\"188\"]', 'yes', '5:39pm'),
(52, 15, '2025-10-20 09:43:39', '[\"153\",\"167\",\"173\",\"189\",\"196\"]', '[\"189\"]', 'yes', '5:43pm'),
(53, 15, '2025-10-20 09:57:02', '[\"33\",\"192\"]', '[\"192\"]', 'yes', '5:56pm'),
(54, 15, '2025-10-20 10:12:21', '[\"7\"]', '[\"7\"]', 'yes', '6;12pm'),
(55, 9, '2025-10-21 08:33:55', '[\"132\",\"137\",\"144\",\"152\",\"160\",\"166\",\"172\",\"180\",\"173\"]', '[\"160\",\"180\",\"173\"]', 'yes', '4;33pm'),
(56, 1, '2025-10-21 09:47:11', '[\"1\",\"41\",\"111\",\"119\",\"127\"]', '[\"41\",\"111\"]', 'no', 'Time check 5:47pm'),
(57, 15, '2025-10-22 11:18:08', '[\"140\",\"75\",\"23\",\"145\"]', '[\"23\"]', 'yes', 'pdf test'),
(58, 15, '2025-10-22 11:24:08', '[\"1\",\"59\"]', '[\"1\",\"59\"]', 'yes', '7;24pm'),
(59, 1, '2025-10-25 08:02:41', '[\"112\",\"120\",\"183\",\"149\",\"67\",\"38\"]', '[\"112\",\"149\",\"67\"]', 'yes', 'mkghuk'),
(60, 9, '2025-11-07 07:13:04', '[\"70\",\"112\",\"140\",\"184\",\"192\",\"158\",\"185\"]', '[\"140\",\"184\"]', 'yes', 'yes'),
(61, 9, '2025-11-08 13:22:23', '[\"9\",\"50\",\"71\",\"139\",\"52\",\"102\",\"122\",\"150\",\"82\",\"136\",\"55\",\"125\",\"144\",\"24\",\"126\",\"133\"]', '[\"150\",\"125\",\"126\"]', 'yes', 'good!'),
(62, 9, '2025-11-08 13:43:09', '[\"192\",\"199\",\"53\",\"60\",\"108\",\"116\",\"47\",\"84\",\"56\",\"99\"]', '[\"60\",\"84\"]', 'yes', 'test'),
(63, 9, '2025-11-08 14:01:28', '[\"33\",\"70\",\"79\",\"101\",\"105\",\"129\",\"185\",\"143\",\"125\",\"24\"]', '[\"185\",\"143\"]', 'yes', 'test'),
(64, 15, '2025-11-08 14:02:00', '[\"64\",\"182\",\"95\",\"5\"]', '[\"95\"]', 'yes', 'Test pdf file '),
(65, 15, '2025-11-09 06:38:40', '[\"1\",\"9\",\"25\",\"2\",\"71\",\"44\",\"52\",\"178\",\"14\"]', '[\"1\"]', 'yes', 'test'),
(66, 15, '2025-11-09 06:53:57', '[\"139\",\"13\",\"56\"]', '[\"56\"]', 'yes', 'test 253'),
(67, 15, '2025-11-09 07:06:28', '[\"1\",\"9\",\"33\",\"42\",\"65\",\"12\",\"36\",\"5\",\"13\",\"98\",\"108\"]', '[\"33\"]', 'yes', 'TEst'),
(68, 15, '2025-11-09 07:30:48', '[\"1\",\"25\",\"34\",\"71\",\"5\",\"53\"]', '[\"25\",\"53\"]', 'no', 'Test'),
(69, 1, '2025-11-09 08:29:33', '[\"1\",\"9\",\"95\",\"192\",\"14\"]', '[\"192\"]', 'yes', 'Test'),
(70, 585, '2025-11-10 07:09:35', '[\"57\",\"103\",\"127\",\"42\",\"104\",\"102\",\"199\",\"81\",\"122\",\"143\",\"109\",\"172\",\"99\",\"126\"]', '[\"103\",\"199\",\"126\"]', 'yes', 'Test '),
(71, 585, '2025-11-10 08:43:37', '[\"138\",\"182\",\"18\",\"58\",\"12\",\"36\"]', '[\"138\",\"182\"]', 'yes', 'good'),
(72, 1, '2025-11-10 09:30:18', '[\"70\",\"138\",\"182\"]', '[\"182\"]', 'no', 'hello test 1'),
(73, 9, '2025-11-10 11:14:21', '[\"64\",\"134\",\"42\",\"44\",\"105\",\"136\",\"84\",\"133\"]', '[\"64\",\"134\",\"42\"]', 'yes', 'test'),
(74, 588, '2025-11-10 11:14:35', '[\"1\",\"33\",\"134\"]', '[\"33\"]', 'yes', 'Trouble getting sleep, too much school work load'),
(75, 587, '2025-11-10 11:15:03', '[\"86\"]', '[\"86\"]', 'yes', '…'),
(76, 9, '2025-11-11 06:07:26', '[\"64\",\"175\",\"12\"]', '[\"64\"]', 'yes', 'hello'),
(77, 589, '2025-11-11 06:07:27', '[\"86\"]', '[\"86\"]', 'yes', 'hi'),
(78, 15, '2025-11-11 09:30:17', '[\"72\",\"169\",\"177\"]', '[\"177\"]', 'no', 'Test 1//11'),
(79, 1, '2025-11-11 10:38:24', '[\"17\",\"44\",\"81\"]', '[\"44\"]', 'yes', 'Yes it mine'),
(80, 598, '2025-11-11 12:43:54', '[\"1\",\"25\",\"49\",\"111\",\"119\"]', '[\"1\",\"49\",\"119\"]', 'yes', 'Not that I am terribly bothered by these because, honestly, I\\\'ve had these most of my life, so I already know how to live with them. Still, sometimes the occasional triggers, like my allergies and having to stay up late, will result in me literally falling asleep anywhere in class, which can sometimes disrupt my routine, which is what bothers me. '),
(81, 583, '2025-11-11 14:54:14', '[\"94\",\"127\",\"128\",\"183\",\"105\",\"129\",\"114\",\"158\",\"143\",\"165\",\"166\",\"172\",\"63\",\"93\"]', '[\"114\",\"165\"]', 'yes', 'test'),
(82, 9, '2025-11-12 08:41:38', '[\"33\",\"134\",\"154\",\"42\",\"104\",\"128\",\"139\",\"183\",\"80\",\"102\",\"140\",\"29\",\"53\",\"14\",\"30\",\"46\",\"61\",\"82\",\"91\",\"116\",\"124\",\"143\",\"151\",\"171\",\"179\",\"7\",\"15\",\"23\",\"39\",\"47\",\"55\",\"69\",\"76\",\"100\",\"109\",\"132\",\"137\",\"160\",\"166\",\"188\",\"197\",\"16\",\"24\",\"32\",\"56\",\"63\",\"77\",\"93\",\"99\",\"110\",\"126\",\"133\",\"161\",\"167\",\"189\",\"196\"]', '[\"33\",\"134\",\"154\",\"104\",\"128\",\"139\",\"80\",\"102\",\"140\",\"53\",\"14\",\"30\",\"61\",\"82\",\"91\",\"124\",\"143\",\"151\",\"179\",\"7\",\"15\",\"39\",\"47\",\"55\",\"76\",\"100\",\"109\",\"137\",\"160\",\"166\"]', 'yes', 'help'),
(83, 9, '2025-11-13 05:19:46', '[\"93\",\"99\"]', '[\"93\",\"99\"]', 'yes', 'Test color'),
(84, 9, '2025-11-14 06:29:47', '[\"2\",\"104\",\"66\",\"105\",\"141\",\"185\",\"46\",\"75\"]', '[\"104\",\"105\",\"185\"]', 'yes', 'im sad'),
(85, 539, '2025-11-17 22:24:06', '[\"99\"]', '[\"99\"]', 'yes', '11;/18/2025  self assessment testing'),
(86, 539, '2025-11-17 22:25:59', '[\"1\",\"2\",\"4\"]', '[\"1\",\"2\",\"4\"]', 'yes', 'try again'),
(87, 539, '2025-11-17 22:37:00', '[\"1\",\"9\",\"17\",\"2\",\"10\",\"18\",\"4\",\"12\",\"20\",\"5\",\"13\",\"29\"]', '[\"1\",\"10\",\"18\",\"12\",\"20\",\"5\"]', 'yes', 'Testing agian pari2'),
(88, 539, '2025-11-17 22:44:46', '[\"127\",\"146\",\"182\",\"170\",\"193\",\"100\",\"132\",\"137\"]', '[\"193\",\"137\"]', 'yes', 'testiiiiiiiiingggg'),
(89, 9, '2025-11-18 15:47:14', '[\"1\",\"33\",\"64\",\"34\",\"71\",\"72\",\"89\",\"68\",\"108\",\"47\",\"76\",\"133\"]', '[\"33\",\"68\"]', 'yes', 'cloudflare is back'),
(90, 9, '2025-11-22 14:39:43', '[\"147\",\"20\"]', '[\"147\"]', 'yes', 'Yes 11/22');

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
(6, '2023-045', 'gian.louis@school.edu', '2025-09-14 16:29:22', 'Completed', '91JCygTr'),
(7, '2023-045', 'gian.louis@school.edu', '2025-10-02 17:04:51', 'Completed', 'g1digftp'),
(8, '2023-024', 'jose.lisa@school.edu', '2025-10-03 12:48:28', 'Completed', 'VWMklptH'),
(9, 'ADMIN-100', 'testadminemail@school.edu', '2025-10-06 06:41:44', 'Completed', 'NvO731pt'),
(10, '2023-001', 'juan.cruz@school.edu', '2025-10-07 03:14:56', 'Completed', '5FzarHyy'),
(11, 'ADMIN-100', 'testadminemail@school.edu', '2025-10-07 06:35:41', 'Completed', 'Olkc16g7'),
(12, '2023-001', 'juan.cruz@school.edu', '2025-10-08 07:14:27', 'Completed', 'w3tgKmXI'),
(13, '2023-018', 'juan.anna@school.edu', '2025-10-09 02:28:03', 'Completed', 'uApTiKPk'),
(14, '2023-045', 'gian.louis@school.edu', '2025-10-09 08:47:37', 'Completed', 'sjF1ecG3'),
(15, '2023-100', 'kai.sotto@school.edu', '2025-10-15 15:16:54', 'Completed', 'abxuaA4M'),
(16, '2023-100', 'kai.sotto@school.edu', '2025-10-18 14:20:40', 'Completed', 'jsLmxwN1'),
(17, '2025-001', 'm1gu3l.rivera@gmail.com', '2025-11-01 14:08:58', 'Completed', 'ouC02XP7'),
(18, '2025-001', 'm1gu3l.rivera@gmail.com', '2025-11-01 14:17:01', 'Completed', 's3vnUTiv'),
(19, '2025-001', 'm1gu3l.rivera@gmail.com', '2025-11-01 14:32:11', 'Completed', 'BiQ6wLRl'),
(20, '2025-001', 'm1gu3l.rivera@gmail.com', '2025-11-01 14:41:32', 'Completed', '3IZgcXfZ'),
(21, '2025-001', 'm1gu3l.rivera@gmail.com', '2025-11-01 14:44:04', 'Completed', 'krPHZ7GD'),
(22, '2025-001', 'm1gu3l.rivera@gmail.com', '2025-11-01 14:46:57', 'Completed', 'gi2oD0b3'),
(23, '2025-001', 'm1gu3l.rivera@gmail.com', '2025-11-01 14:48:52', 'Completed', 'TIy6308m'),
(24, 'GC-2025-01', 'rosemarie.bernal@standrew.edu', '2025-11-07 07:02:22', 'Completed', '7XLwqeo3'),
(25, '07-0451', 'hernandezkiele@gmail.com', '2025-11-07 16:31:37', 'Completed', 'X1uhDVKR'),
(26, '07-0451', 'hernandezkiele@gmail.com', '2025-11-08 14:36:05', 'Completed', 'vlfJJMmQ'),
(27, '2025-001', 'm1gu3l.rivera@gmail.com', '2025-11-11 09:45:34', 'Completed', 'aRedMiCL'),
(28, '2025-001', 'm1gu3l.rivera@gmail.com', '2025-11-13 09:45:12', 'Completed', 'Am2BeyEZ'),
(29, '2025-001', 'm1gu3l.rivera@gmail.com', '2025-11-17 22:22:47', 'Completed', 'EEeDs2GV'),
(30, '07-0451', 'hernandezkiele@gmail.com', '2025-11-18 04:48:38', 'Completed', 'A16BJ3pj'),
(31, '07-0451', 'hernandezkiele@gmail.com', '2025-11-18 16:08:46', 'Completed', 'MoG849mC'),
(32, '07-0451', 'hernandezkiele@gmail.com', '2025-11-22 15:07:22', 'Completed', 'DDvKu3Vh');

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
(1, '2023-001', '$2y$10$d.x8lbHn2op82Hl.yY542OhzsBNahGFsPkiyycY/./nsAkyGm6bGq', 'Juan', 'Dela', 'Cruz', 'juan.cruz@school.edu', 'student', '12', 'C', NULL, '2025-04-20 10:57:16', '2025-11-22 08:10:08', 'uploads/default.png', 0, 0),
(2, 'GC-001', '$2y$10$CJXuhZRTPlFQW.3dkL/T8.vhPa12QNev9EQvbmBCMyTktY6UM2l8S', 'Maria', 'Santos', 'Reyes', 'maria.reyes@school.edu', 'staff', NULL, NULL, '2025-08-10 05:41:38', '2025-04-20 10:57:16', '2025-08-10 05:41:38', NULL, 0, 0),
(3, 'ADMIN-001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'System', 'User', 'admin@theracare.ph', 'admin', NULL, NULL, NULL, '2025-04-20 10:57:16', '2025-04-20 10:57:16', NULL, 1, 0),
(4, '2023-002', '$2y$10$p5WNd7rbnkkC.TKLuHSJceUrLhRgGJMr8BmSKgiOk9OgP2xsC9x1G', 'Michael', 'Fast', 'Blender', 'michael.blender@school.edu', 'student', '12', 'C', NULL, '2025-04-20 02:57:16', '2025-10-19 03:12:18', NULL, 0, 0),
(5, 'GC-002', '$2y$10$ScpxQWyGIb.hsfGmBk7isOEDkQfq.9XxIrbsBpcs1JTJWqeDKswKa', 'Andrei', 'Jordan', 'Peele', 'andrei.peele@school.edu', 'staff', NULL, NULL, NULL, '2025-04-20 02:57:16', '2025-05-16 16:10:48', NULL, 0, 0),
(6, 'GC-003', '$2y$10$hcruDOA7/Aoi0U/5H9qzN.Pm53g4zC0YhIRlvio1qMHohZDA9eYn6', 'Carl', 'Anthony', 'Towns', 'carl.towns@school.edu', 'staff', NULL, NULL, NULL, '2025-04-19 18:57:16', '2025-08-07 18:23:33', NULL, 0, 0),
(7, '2023-003', '$2y$10$wVyZb0MM3r8K2EFVfOaAreYqEA3ZdZNMlZMRzklvmo4avhw.AmfJ6', 'They', 'Jah', 'View', 'they.view@school.edu', 'student', '12', 'C', NULL, '2025-04-19 18:57:16', '2025-10-19 03:12:18', NULL, 0, 0),
(8, 'GC-004', '$2y$10$x.CJzlRLY3uhtZe4NC4wguIZnAA.EJuek.h8yG.qtEQyx22Yp6Ssy', 'Stepehn', 'Dell', 'Curry', 'stephen.curry@school.edu', 'staff', NULL, NULL, '2025-08-10 05:42:12', '2025-04-19 10:57:16', '2025-08-10 05:42:12', NULL, 0, 0),
(9, '2023-004', '$2y$10$rHmZAJv4FoDCnmSvX3xRp.ZJh1Zozg5.oM8IV5WnijkzhHEoMsEZq', 'Le', 'Bron', 'James', 'l.bj@school.edu', 'student', '10', 'B', NULL, '2025-04-19 10:57:16', '2025-11-18 15:43:28', NULL, 0, 0),
(10, '2023-006', '$2a$12$Cn3hjj1v0KZ.7TZ29PtklOKaK060e5WJj8ma6XkhhyZCXnrKHox2u', 'Carlo', 'Kal', 'Beau', 'carlo.beau@school.edu', 'student', '10', 'A', NULL, '2025-04-19 02:57:16', '2025-11-09 07:13:55', NULL, 1, 0),
(12, '2023-008', '$2y$10$2B6p..xJ0HZNPZElihMcveN8StegWQaqizdl0B3Qd9fO.B.fZ9FiK', 'Charles', 'Velasco', 'Suazon', 'charles.suazon@school.edu', 'student', '12', 'C', NULL, '2025-04-19 02:57:16', '2025-10-18 15:10:58', NULL, 0, 0),
(13, '2023-009', '$2y$10$c0.csfrhAsBbyg8UXQOq6uz2bWukMWUcDMNXmQWxOtYeeNYKueCp2', 'Kiele', 'Mañuele', 'hernandez', 'kiele.mañuele@school.edu', 'student', '12', 'B', NULL, '2025-04-19 02:57:16', '2025-05-18 01:12:02', NULL, 0, 0),
(14, '2023-010', '$2y$10$lkbDHsk2O7borXFwYENr3.E.WpfeGwZT6UWNtI5i2CVauhFxHwayC', 'Joshua', 'Paolo', 'Marinda', 'joshua.marinda@school.edu', 'student', '12', 'B', NULL, '2025-04-19 02:57:16', '2025-11-08 06:17:23', NULL, 0, 0),
(15, '2023-045', '$2y$10$LqmLeZNnvxOonSYHH9dTquWxIi/MpJHo7V2jzTdxSPYcNxs5FXlHy', 'Gian', 'Louis', 'Gloco', 'gian.louis@school.edu', 'student', '9', 'E', NULL, '2025-04-18 18:57:16', '2025-10-19 15:05:36', NULL, 0, 0),
(16, '2023-011', '$2y$10$lU7HYaqK7zKnusydy0O4m.V4aBvWbCGoWEFZyITwZ/rTBOu15qgUG', 'Nhil', 'Angelo', 'Diaz', 'nhil.diaz@school.edu', 'student', '10', 'C', NULL, '2025-04-18 18:57:16', '2025-10-08 07:16:21', NULL, 0, 0),
(17, '2023-012', '$2a$12$Cn3hjj1v0KZ.7TZ29PtklOKaK060e5WJj8ma6XkhhyZCXnrKHox2u', 'Jawn', 'Vanilla', 'Tejero', 'jawn.tejero@school.edu', 'student', '12', 'B', NULL, '2025-04-18 18:57:16', '2025-04-19 10:53:45', NULL, 1, 0),
(18, '2023-013', '$2a$12$Cn3hjj1v0KZ.7TZ29PtklOKaK060e5WJj8ma6XkhhyZCXnrKHox2u', 'Ken', 'Neth', 'Rieza', 'ken.rieza@school.edu', 'student', '9', 'D', NULL, '2025-04-18 18:57:16', '2025-04-19 10:53:45', NULL, 1, 0),
(19, '2023-014', '$2a$12$Cn3hjj1v0KZ.7TZ29PtklOKaK060e5WJj8ma6XkhhyZCXnrKHox2u', 'Chris', 'Topher', 'Navs', 'chris.navs@school.edu', 'student', '9', 'A', NULL, '2025-04-18 18:57:16', '2025-11-13 08:52:56', NULL, 1, 1),
(20, '2023-015', '$2a$12$Cn3hjj1v0KZ.7TZ29PtklOKaK060e5WJj8ma6XkhhyZCXnrKHox2u', 'Leland', 'Shako', 'Bernal', 'leland.bernal@school.edu', 'student', '11', 'St. Matthew 1', NULL, '2025-04-18 18:57:16', '2025-11-07 15:58:41', NULL, 1, 0),
(21, 'ADMIN-002', '$2y$10$gr9HxMmnB8VS7VxOr/XPn.rvfLs.Du0W/pv6kk0ef6xOV55fRzExO', 'Admin', 'Phil', 'Jackson', 'admin.phil.jackson@school.edu', 'admin', NULL, NULL, NULL, '2025-04-18 22:57:16', '2025-08-15 16:16:51', NULL, 0, 0),
(528, '2023-018', '$2y$10$j1AACx27uc8G5/fEBLAyj.V6JVh2bRegQN8fzAWzM7Z1YBl3NqtxW', 'Anna', 'Raul', 'Juan', 'juan.anna@school.edu', 'student', '13', 'B', NULL, '2025-10-19 03:12:18', '2025-10-19 03:16:55', NULL, 1, 0),
(529, '2023-019', '$2y$10$rMnq6Myw.xGJqA.3D7I6JOPo6oLx3FXKEdEfyfVDSnm6UEXi7kWlG', 'Lim', 'Gonzales', 'Miguel', 'miguel.lim@school.edu', 'student', '13', 'C', NULL, '2025-10-19 03:12:18', '2025-10-19 03:16:55', NULL, 1, 0),
(530, '2023-020', '$2y$10$RB3jefyy7XwDMdBdFGmpk.SwTwWXFaaxSYu2f96rWNZdX4sCOJDn2', 'Mark', 'Gutierrez', 'Reyes', 'reyes.mark@school.edu', 'student', '13', 'B', NULL, '2025-10-19 03:12:18', '2025-10-19 03:16:55', NULL, 1, 0),
(531, '2023-021', '$2y$10$jyqFr2dR1F9jDmruTPwG6.1WB6MWRiMP2Y2VbGrav02wul11paika', 'Santos', 'Franco', 'Maria', 'maria.santos@school.edu', 'student', '13', 'B', NULL, '2025-10-19 03:12:18', '2025-10-19 03:16:55', NULL, 1, 0),
(532, '2023-022', '$2y$10$L8jbElbhwjNH60A/mL42HOcXRRQYKqs7I8SNxInTKx5IcOJTuhnta', 'Carlos', 'Carlo', 'Santos', 'santos.carlos@school.edu', 'student', '13', 'B', NULL, '2025-10-19 03:12:18', '2025-10-19 03:16:55', NULL, 1, 0),
(533, '2023-023', '$2y$10$RV4MUUgyNAD9V6NHACVK6O1QsQUeNQUBXnOaSdcqT.L0etrt1O0oe', 'Flores', 'Cedrik', 'Dela Vega', 'dela vega.flores@school.edu', 'student', '13', 'A', NULL, '2025-10-19 03:12:18', '2025-10-19 03:16:55', NULL, 1, 0),
(534, '2023-024', '$2y$10$EH7vzRrtbGQEfg9bKcfWSe/mTx547sudyKT.m.7qY4IvPN0HnuFP.', 'Lisa', 'Ivan', 'Jose', 'jose.lisa@school.edu', 'student', '13', 'A', NULL, '2025-10-19 03:12:18', '2025-10-19 03:16:55', NULL, 1, 0),
(535, '2023-025', '$2y$10$oj3t9kwkuMA4FGBt5QzZu.Xwf4GRoJ9SZKeIsyJX21XmdLD28peEa', 'Gonzales', 'Jan', 'Luis', 'luis.gonzales@school.edu', 'student', '13', 'C', NULL, '2025-10-19 03:12:18', '2025-10-19 03:16:55', NULL, 1, 0),
(536, 'GC-008', '$2y$10$kJyh8Aj0471.Rizmj3VhduG9nJ2wC8M8P/9ue3or27UgNXnVSxETq', 'Peter', 'Kevin', 'Tan', 'tan.peter@school.edu', 'staff', '', '', NULL, '2025-10-19 03:12:18', '2025-10-19 03:12:18', NULL, 1, 0),
(537, 'ADMIN-003', '$2y$10$C6MUjFnAj6f/D0CNUSWjoO9.jvvq.NrTRnB0gG7BqTXo6DFgTnSpO', 'Diego', 'Vir', 'Anna', 'anna.diego@school.edu', 'admin', '', '', NULL, '2025-10-19 03:12:18', '2025-10-19 03:12:18', NULL, 1, 0),
(538, '2023-017', '$2y$10$T4vi1Z9kGN06EAPv7zPGYOR62Alo6w4Ut2TS8DhcRshbjGQm9Iocy', 'Tan', 'Carlo', 'Cruz', 'cruz.tan@school.edu', 'student', '13', 'A', NULL, '2025-10-19 03:16:55', '2025-10-19 03:16:55', NULL, 1, 0),
(539, '2025-001', '$2y$10$k/ZFxb24cxoNwOktxjqCm.7TbKaYgx5uHV5mighgJd9MWCLv7gP.i', 'Miguel', 'Pelayo', 'Rivera', 'm1gu3l.rivera@gmail.com', 'student', '12', 'B', NULL, '2025-11-01 14:07:12', '2025-11-17 22:23:31', NULL, 0, 0),
(540, 'GC-2025-01', '$2y$10$gnom1V8sC8sgvSQPuxeleOqdqYwqLv3K/kdawC6hosxz38xU6EZm6', 'Rosemarie', 'De Guzman', 'Bernal', 'rosemarie.bernal@standrew.edu', 'staff', '', '', NULL, '2025-11-06 13:31:59', '2025-11-07 07:03:09', NULL, 0, 0),
(541, 'GC-2025-02', '$2y$10$.2BOikSLBibnOWuPMkTaTe7.rFdcf1IRFUybIBVnQ0KgrTPB.xLEy', 'Rowenna', 'Torres', 'Moroña', 'rowenna.moroña@standrew.edu', 'staff', '', '', NULL, '2025-11-06 13:31:59', '2025-11-06 13:31:59', NULL, 1, 0),
(542, 'GC-2025-03', '$2y$10$hRV6qu/IV9jcJmGTDolAR.CmcVuaNAnrTJFvqvMP/lJVjidoK453S', 'Angel', '', 'Dela Isla', 'angel.delaisla@standrew.edu', 'staff', '', '', NULL, '2025-11-06 13:31:59', '2025-11-06 13:33:12', NULL, 1, 0),
(583, '07-0451', '$2y$10$tGC4G11gK/zFDHyrIPJK3OVwTnc3ZKEtoG0D3VAU3szjEw0Yd8b6y', 'Kiele Manuele', 'Acosta', 'Hernandez', 'hernandezkiele@gmail.com', 'student', '12', 'St. Benedict', NULL, '2025-11-07 14:46:47', '2025-11-22 15:07:57', NULL, 1, 0),
(584, '2025-888', '$2y$10$6.Nbg/ySkiS70gO9CGzuNuSlYBT4HB5AjC3opdMgvkdV/y02mJg7S', 'Derza', 'Dixon', 'Myaz', 'dixon.myaz@school.edu', 'student', '12', 'St. Joseph III', NULL, '2025-11-07 16:01:18', '2025-11-07 16:01:18', NULL, 1, 0),
(585, '22-0310', '$2y$10$/SvV0lJvEOh2oDrHRBUebOe3FvmHn7kVI6fCeP8c/U0QykmZ1xTem', 'Zane Inigo', 'Hernandez', 'Adversalo', 'zaneadversalo@gmail.com', 'student', '4', 'St. Lorenzo Ruiz', NULL, '2025-11-10 07:00:38', '2025-11-10 07:01:20', NULL, 0, 0),
(587, '24-0028', '$2y$10$9Bf5kwAWKykzT.zHP8JsYOugS8PMrAP3cA/tPJeE5O0wBxKpyM6oi', 'Stephanie', 'Calderon', 'Quiman', 'stephanie.calderon@school.edu', 'student', '8', 'St. Aloysius Gonzaga', NULL, '2025-11-10 11:00:24', '2025-11-10 11:05:58', NULL, 0, 0),
(588, '25-0010', '$2y$10$ItzNrlduEbwoqFNkapo9I.cfEYvhqxAfoNVcx5ynzZIRv4XZo82KC', 'Stephen', 'Calderon', 'Quiman', 'stephenbrian@gmail.com', 'student', '11', 'St. Leo II', NULL, '2025-11-10 11:01:40', '2025-11-10 12:16:42', NULL, 0, 0),
(589, '16-0154', '$2y$10$Uh.IXYvTwTs0wWKqu0r/VudJtVCtUQephAF3oS9ef0KlY1PCZGRem', 'Abigail', 'Valerio', 'David', 'abigail.david@school.edu', 'student', '7', 'St. Augustine', NULL, '2025-11-11 05:44:33', '2025-11-11 06:03:42', NULL, 0, 0),
(592, '24-0118', '$2y$10$cYzXl3Rtg47poX5Hx4jbz.v55/iWfCDWU4IVqreNlJHZUJotobjGe', 'Jouhan Paul', 'Z', 'Glino', 'jouhanglino0323@gmail.com', 'student', '12', 'St. Sixtus III', NULL, '2025-11-11 09:47:53', '2025-11-11 09:47:53', NULL, 1, 0),
(593, '24-0264', '$2y$10$F1ncFHp1pfOJ1z6BzqAqjeUp7AyzR/q20ICleBG/TasEkAaKnN.0q', 'Jurgens', 'C', 'Allanigue', 'allaniguegenzs880@gmail.com', 'student', '12', 'St. Sixtus III', NULL, '2025-11-11 09:49:36', '2025-11-11 09:49:36', NULL, 1, 0),
(594, '25-0272', '$2y$10$vJrU1bLY8E6w7BzG2vxxcOVonzZoSMPOmT2eV3rvI4NKD8vdaHbsG', 'Vincent Hanzel', 'E', 'Jinang', 'vincet.jinang@school.edu', 'student', '11', 'St. Silverius', NULL, '2025-11-11 09:51:05', '2025-11-11 09:51:05', NULL, 1, 0),
(595, '20-0056', '$2y$10$cwjUfUrrdDNP0LVMBpYf3.cEPbJUybdbNBJJ4m/Y9Rfn4qOsFl146', 'Teddy Joseph', 'B', 'Banzon', 'teddiejesph@gmail.com', 'student', '12', 'St. John XXIII', NULL, '2025-11-11 09:52:14', '2025-11-11 09:52:14', NULL, 1, 0),
(597, '12-0530', '$2y$10$mYNWZ2khxFJpTLayrggMAOCkLjAINjl73CWpj2KYeKOutmauzfM8.', 'Jaeden Loixelle', '', 'Villa', 'jdnvilla@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-11 10:08:59', '2025-11-11 10:24:40', NULL, 0, 0),
(598, '13-0162', '$2y$10$qmHiQRRJ7unX2YSq4VWbAuBFeGVoW2A8ctU9BbKSVyHA24M6inKwS', 'Daphne Jermaina', 'N.', 'Orsais', 'dafunipdoopatjamaldotcom@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-11 10:08:59', '2025-11-12 07:05:21', NULL, 0, 0),
(599, '14-00311', '$2y$10$YFYVoJ8anBfh.JNXUwqEoO0PchH5vNr9Nz9PFW/zmJaIqUcSsiQfC', 'Rianne Angela', 'P.', 'Santos', 'rianneangelasantos@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-11 10:08:59', '2025-11-11 10:53:22', NULL, 0, 0),
(600, '67-619', '$2y$10$Cr8YCGHGwkGPvex1o.Ts.e5dCPAp8UM/yNr6jxapYMKJGe0X3fk42', 'Derrisa', 'Dixon', 'Maiahz', 'dd.maiahz@school.edu', 'student', '12', 'C', NULL, '2025-11-13 08:16:19', '2025-11-13 08:16:19', NULL, 1, 0),
(601, 'sadasdas', '$2y$10$/lBjppMCnCRVhJeNszBfs.nGJh.JZzz4mTK0t4ViYYjSNgODbzq/.', 'asdasdasd', 'sadasdasd', 'dasdasd', 'asdasdasd@school.edu', 'student', '12', 'A', NULL, '2025-11-13 08:30:27', '2025-11-13 09:30:51', NULL, 1, 0),
(602, 'asdasd', '$2y$10$GMwODZVt4VPhJyeO1.T/wO/I2W6aEcm4rZXBdR8jOTEgbYOFtPiOa', 'sadasd', 'sadsad', 'sadasd', 'asdasdsadasd@school.edu', 'student', '11', 'A', NULL, '2025-11-13 08:30:55', '2025-11-13 08:30:55', NULL, 1, 0),
(603, '2023-2222', '$2y$10$RGcf64/VBHmAklUsUG2mSuECU5TD4kQzXzD9zTp/UK6xmBQzkbRne', 'Mike', 'Hunt', 'Isbald', 'mike.isbald@school.edu', 'student', '9', 'A', NULL, '2025-11-13 08:42:09', '2025-11-13 08:42:09', NULL, 1, 0),
(604, '14-00089', '$2y$10$sfrKHqGCzwfkcdrRViSmMum1UJVcScWQE3swAG9QNO07tbPZwB4y6', 'Arvin', 'Dominic', 'Arellano', 'arvinarellano86@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 16:17:27', '2025-11-14 06:19:02', NULL, 0, 0),
(605, '14-00141', '$2y$10$gpacmlSqtDybe5N0OmcLlu6Eu3quO4GoEZF.0gp2JZCbiVVBclvEi', 'Jairo', 'Joseph', 'Bernardo', 'bernardojairo310@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 16:49:18', '2025-11-13 16:49:18', NULL, 1, 0),
(606, '12-0439', '$2y$10$pDxh0PhcDbYd9AFnU270Nu3lXH1NA32defOv73IPWsZYcpJlpByhW', 'Jose Ian', 'Arboladura', 'Carpio', 'joseacarpio116@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 16:49:18', '2025-11-13 16:49:18', NULL, 1, 0),
(607, '20-0002', '$2y$10$E.9jipvxUB.4dq7HybItYON52tzic8aBxUmbBjEADHBcZn9EPncrC', 'Art Lester', 'Mirana', 'Francisco', 'art081478@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 16:49:18', '2025-11-13 16:49:18', NULL, 1, 0),
(608, '13-0276', '$2y$10$SCFYsGZ.Y7rWqZ.3eWLHiez3ur8FDzFeK85RhYKvM5.WgPyP/tMu6', 'Nizzar Hayden', 'Ramos', 'Galano', 'coldapoy@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 16:49:18', '2025-11-13 16:49:18', NULL, 1, 0),
(609, '23-0247', '$2y$10$yqFcAsW9DFWnSZaVf2ABh.Uq8lZV/0h3tbd0/V9ud2P9i3fyINTJq', 'Jorenz', 'Lamosere', 'Narisma', 'jorenznarisma9@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 16:49:18', '2025-11-13 16:49:18', NULL, 1, 0),
(610, '14-00296', '$2y$10$zq4HQZb5RnA6XKPZ7/vOHO9vgJV1UhxeatnduvXaWSSrR.y7U4Oru', 'Julian Matthew', 'Perez', 'Patulot', 'jmpatulot123@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 16:49:18', '2025-11-13 16:49:18', NULL, 1, 0),
(611, '13-0039', '$2y$10$fz8xtTqTm3W.AYjCiwoKI.RmSmTyvEN24yuyvaBZKpQ5Tfa8Swi7u', 'Jerald', 'Paredes', 'Viseral', 'viseraljerald13@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 16:49:18', '2025-11-14 06:17:11', NULL, 0, 0),
(612, '18-0059', '$2y$10$lx6mDShitukiZY.eYnEn..VexyOZg7N4BhS7LhdHrSeNox/W0RaRC', 'Ma Angelina Wanna', 'Estrella', 'Cantoria', 'wannacantoria@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 16:49:19', '2025-11-13 17:01:02', NULL, 1, 0),
(613, '13-0175', '$2y$10$QxOCVQ2iLQzHSSmaseD4KOcZH6vAY2fxYk8dGgtJYVxkPu5zZcXne', 'Maria Ysabella', 'Ballon', 'Ida', 'rria.ballon@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 16:49:19', '2025-11-14 06:23:36', NULL, 0, 0),
(614, '12-0398', '$2y$10$DwdHnERVsbIfFoOsW/HdwO/eq1UvIEZf5fDmr5i.KudDFJEZEW2ZC', 'Joice', 'Denice', 'Lim', 'limdenice15@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 16:49:19', '2025-11-13 16:49:19', NULL, 1, 0),
(615, '18-0130', '$2y$10$O3yVzrwui9.zC0JF5/1yj.xNA1mZo9ZaGR6mHd6/.o/E5rr4uZIk2', 'Yukie', 'Recto', 'Relloma', 'yukiegirl17@yahoo.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 16:49:19', '2025-11-13 16:49:19', NULL, 1, 0),
(616, '23-0195', '$2y$10$i.s7/mG9mV7SSZZ8ysc03undR77rPv6t1y.JH0ho5zDmXBI0ektya', 'Alicia', 'Almaden', 'Siarez', 'aliciaasiarez.shs@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 16:49:19', '2025-11-13 16:49:19', NULL, 1, 0),
(617, '15-0045', '$2y$10$stSnOOWD7rMQdmNe13KVIuTaiRcDI9/rXt1WNKJLb9U0Kdt6ujC12', 'Caitlin Micah', 'Dayrit', 'Sicat', 'siatcaitlinmicah@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 16:49:19', '2025-11-14 06:21:32', NULL, 0, 0),
(618, '17-0215', '$2y$10$MCXaxZPtAJvN89neffd7ju0C8EW4cecMEoSDu7vOOBVE/B/aRAbnC', 'Sofia Daniela', 'Gallanosa', 'Garcia', 'sofiadaniellagarcia@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 17:02:58', '2025-11-14 06:15:54', NULL, 0, 0),
(619, '12-0540', '$2y$10$KDzyM2lPFQiJh.Akc7ofRetIgFDrVthUTLJo/9ehKsXwRRIen0kcG', 'Xzerina Kamea', 'Leonardo', 'Salva', 'xklsalva@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 17:05:43', '2025-11-13 17:05:43', NULL, 1, 0),
(621, '12-0542', '$2y$10$ckPE7Hy74HQ2W8n0ddesgeYNmSpBZH0M6e.VxoocWG2yv/R3ZYSpe', 'Xian Mikhael', 'Rivera', 'Puelong', 'xmpuelong@gmail.com', 'student', '12', 'St. Sixtus I', NULL, '2025-11-13 17:23:35', '2025-11-13 17:23:35', NULL, 1, 0);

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
  ADD PRIMARY KEY (`blog_id`),
  ADD KEY `idx_is_deleted` (`is_deleted`),
  ADD KEY `idx_is_pinned` (`is_pinned`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=225;

--
-- AUTO_INCREMENT for table `community_blog_tbl`
--
ALTER TABLE `community_blog_tbl`
  MODIFY `blog_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2360;

--
-- AUTO_INCREMENT for table `journals`
--
ALTER TABLE `journals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `learning_materials`
--
ALTER TABLE `learning_materials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `mood_entries`
--
ALTER TABLE `mood_entries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=747;

--
-- AUTO_INCREMENT for table `mooney_assessments`
--
ALTER TABLE `mooney_assessments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `password_reset_requests`
--
ALTER TABLE `password_reset_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=683;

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
