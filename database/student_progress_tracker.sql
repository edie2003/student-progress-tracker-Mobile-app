-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2026 at 10:45 AM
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
-- Database: `student_progress_tracker`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `activity_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `activity_type` enum('academic','extracurricular','sports','arts','workshop','industrial_visit','other') NOT NULL,
  `class_id` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `organized_by` int(11) DEFAULT NULL,
  `max_participants` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `approval_log`
--

CREATE TABLE `approval_log` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` enum('approved','rejected','suspended','reactivated') NOT NULL,
  `performed_by` int(11) NOT NULL,
  `reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `approval_log`
--

INSERT INTO `approval_log` (`log_id`, `user_id`, `action`, `performed_by`, `reason`, `created_at`) VALUES
(1, 9, 'approved', 5, NULL, '2026-10-02 06:17:39'),
(2, 11, 'approved', 5, NULL, '2026-10-28 11:34:13');

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `assignment_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `subject_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `due_date` date NOT NULL,
  `total_marks` decimal(5,2) DEFAULT 100.00,
  `assignment_type` enum('homework','quiz','project','lab','practical','presentation','industrial_attachment') DEFAULT 'homework',
  `attachment_url` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `assignment_submissions`
--

CREATE TABLE `assignment_submissions` (
  `submission_id` int(11) NOT NULL,
  `assignment_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `submission_date` datetime DEFAULT current_timestamp(),
  `file_url` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('pending','submitted','graded','late','missing') DEFAULT 'pending',
  `score` decimal(5,2) DEFAULT NULL,
  `grade` varchar(2) DEFAULT NULL,
  `graded_by` int(11) DEFAULT NULL,
  `graded_at` datetime DEFAULT NULL,
  `feedback` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `check_in_time` time DEFAULT NULL,
  `check_out_time` time DEFAULT NULL,
  `status` enum('present','absent','late','excused') NOT NULL,
  `marked_by` int(11) NOT NULL,
  `qr_code` varchar(50) DEFAULT NULL,
  `location_lat` decimal(10,8) DEFAULT NULL,
  `location_long` decimal(10,8) DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`attendance_id`, `student_id`, `module_id`, `date`, `check_in_time`, `check_out_time`, `status`, `marked_by`, `qr_code`, `location_lat`, `location_long`, `notes`) VALUES
(1, 1, 1, '2026-08-25', NULL, NULL, 'present', 2, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `class_id` int(11) NOT NULL,
  `class_code` varchar(20) NOT NULL,
  `class_name` varchar(100) NOT NULL,
  `course_id` int(11) NOT NULL,
  `year_level` int(11) NOT NULL COMMENT '1, 2, 3, 4',
  `semester_number` int(11) DEFAULT 1 COMMENT '1, 2',
  `academic_year` varchar(10) DEFAULT NULL COMMENT '2026/2027',
  `max_students` int(11) DEFAULT 30,
  `current_students` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`class_id`, `class_code`, `class_name`, `course_id`, `year_level`, `semester_number`, `academic_year`, `max_students`, `current_students`, `is_active`, `created_at`) VALUES
(1, 'IT-Y1-S1', 'IT Year 1 - Semester 1', 1, 1, 1, '2026/2027', 30, 0, 1, '2026-09-17 17:52:55'),
(2, 'IT-Y1-S2', 'IT Year 1 - Semester 2', 1, 1, 2, '2026/2027', 30, 0, 1, '2026-09-17 17:52:55'),
(3, 'IT-Y2-S1', 'IT Year 2 - Semester 1', 1, 2, 1, '2026/2027', 30, 0, 1, '2026-09-17 17:52:55'),
(4, 'IT-Y2-S2', 'IT Year 2 - Semester 2', 1, 2, 2, '2026/2027', 30, 0, 1, '2026-09-17 17:52:55');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `duration_weeks` int(11) NOT NULL,
  `credits` int(11) DEFAULT 0,
  `department_id` int(11) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `course_code`, `course_name`, `description`, `duration_weeks`, `credits`, `department_id`, `is_active`) VALUES
(1, 'IT-101', 'Certificate in Information Technology', NULL, 52, 0, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `department_id` int(11) NOT NULL,
  `department_code` varchar(20) NOT NULL,
  `department_name` varchar(100) NOT NULL,
  `head_of_department` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`department_id`, `department_code`, `department_name`, `head_of_department`, `created_at`) VALUES
(1, 'IT', 'Information Technology', NULL, '2026-08-27 10:41:22'),
(2, 'ELEC', 'Electrical Installation', NULL, '2026-08-27 10:41:22');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `grade_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `assessment_type` enum('quiz','exam','assignment','project','practical','final') NOT NULL,
  `assessment_title` varchar(100) DEFAULT NULL,
  `score` decimal(5,2) NOT NULL,
  `total_marks` decimal(5,2) NOT NULL,
  `percentage` decimal(5,2) GENERATED ALWAYS AS (round(`score` / `total_marks` * 100,2)) STORED,
  `grade_point` decimal(3,2) DEFAULT NULL,
  `letter_grade` varchar(2) DEFAULT NULL,
  `term` int(11) DEFAULT NULL,
  `academic_year` varchar(10) DEFAULT NULL,
  `entered_by` int(11) NOT NULL,
  `date_entered` date DEFAULT curdate(),
  `is_published` tinyint(1) DEFAULT 0
) ;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`grade_id`, `student_id`, `module_id`, `assessment_type`, `assessment_title`, `score`, `total_marks`, `grade_point`, `letter_grade`, `term`, `academic_year`, `entered_by`, `date_entered`, `is_published`) VALUES
(1, 1, 1, 'quiz', 'Quiz 1 - SQL Basics', 18.00, 20.00, NULL, NULL, NULL, NULL, 2, '2026-08-27', 0);

-- --------------------------------------------------------

--
-- Table structure for table `instructors`
--

CREATE TABLE `instructors` (
  `instructor_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `employee_number` varchar(20) NOT NULL,
  `department_id` int(11) NOT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `date_hired` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instructors`
--

INSERT INTO `instructors` (`instructor_id`, `user_id`, `employee_number`, `department_id`, `specialization`, `qualification`, `date_hired`) VALUES
(1, 2, 'EMP-001', 1, 'Software Development', NULL, NULL),
(2, 7, 'EMP-7', 1, '', NULL, NULL),
(3, 9, 'EMP-9', 1, '', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `leave_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `module_id` int(11) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` text NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reviewed_by` int(11) DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `review_notes` text DEFAULT NULL
) ;

--
-- Dumping data for table `leave_requests`
--

INSERT INTO `leave_requests` (`leave_id`, `student_id`, `module_id`, `start_date`, `end_date`, `reason`, `status`, `requested_at`, `reviewed_by`, `reviewed_at`, `review_notes`) VALUES
(1, 1, 1, '2026-09-01', '2026-09-02', 'Medical appointment', 'approved', '2026-08-27 10:41:22', 2, '2026-08-28 09:00:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `module_id` int(11) NOT NULL,
  `module_code` varchar(20) NOT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `module_name` varchar(100) NOT NULL,
  `course_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `credits` int(11) DEFAULT 0,
  `semester` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`module_id`, `module_code`, `subject_id`, `module_name`, `course_id`, `instructor_id`, `credits`, `semester`, `description`) VALUES
(1, 'IT-101-M1', NULL, 'Database Fundamentals', 1, 1, 0, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('attendance','grade','announcement','reminder','system') NOT NULL,
  `title` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `user_id`, `type`, `title`, `message`, `is_read`, `link`, `created_at`) VALUES
(1, 6, 'system', 'Enrolled', 'You have been enrolled in a class.', 0, 'dashboard.php', '2026-09-22 10:26:25'),
(2, 1, 'system', 'New Instructor Application', 'xxx has applied as an instructor and needs approval.', 0, 'approvals.php', '2026-10-01 05:02:50'),
(3, 5, 'system', 'New Instructor Application', 'xxx has applied as an instructor and needs approval.', 1, 'approvals.php', '2026-10-01 05:02:50'),
(4, 1, 'system', 'New Student Registration', 'xxxx has registered and needs enrollment approval.', 0, 'approvals.php', '2026-10-01 05:07:37'),
(5, 5, 'system', 'New Student Registration', 'xxxx has registered and needs enrollment approval.', 1, 'approvals.php', '2026-10-01 05:07:37'),
(6, 1, 'system', 'New Parent Registration', 'cvvvv has registered as a parent and needs approval.', 0, 'approvals.php', '2026-10-01 05:09:00'),
(7, 5, 'system', 'New Parent Registration', 'cvvvv has registered as a parent and needs approval.', 1, 'approvals.php', '2026-10-01 05:09:00'),
(8, 9, 'system', 'Account Approved', 'Your account has been approved. You can now login.', 1, 'login.php', '2026-10-02 06:17:39'),
(9, 11, 'system', 'Account Approved', 'Your account has been approved. You can now login.', 0, 'login.php', '2026-10-28 11:34:13');

-- --------------------------------------------------------

--
-- Table structure for table `parents`
--

CREATE TABLE `parents` (
  `parent_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `relationship` varchar(50) DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parents`
--

INSERT INTO `parents` (`parent_id`, `user_id`, `student_id`, `relationship`, `occupation`) VALUES
(1, 4, 1, 'Mother', NULL),
(7, 8, 2, 'Guardian', NULL),
(8, 11, 2, 'Guardian', NULL),
(9, 11, 1, 'Mother', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `token_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `reset_code_hash` char(64) DEFAULT NULL,
  `reset_code_attempts` int(11) DEFAULT 0,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`token_id`, `user_id`, `token_hash`, `reset_code_hash`, `reset_code_attempts`, `expires_at`, `used_at`, `ip_address`, `user_agent`, `created_at`) VALUES
(15, 5, '1342d01efeb4d4f1ae3495d1d3b2ac0a5e0d5c42c1e2b983d4c515c55ef02fa7', 'bd16756a4224da00a0e8c87abd5b221faae1e9678a8cc6919e54f710d91d717e', 0, '2026-09-09 22:52:46', '2026-09-09 21:54:53', '10.246.172.27', 'okhttp/4.12.0', '2026-09-09 18:52:46');

-- --------------------------------------------------------

--
-- Table structure for table `qr_codes`
--

CREATE TABLE `qr_codes` (
  `qr_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `session_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `qr_code` varchar(255) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `expires_at` datetime DEFAULT NULL,
  `created_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `qr_codes`
--

INSERT INTO `qr_codes` (`qr_id`, `module_id`, `session_date`, `start_time`, `end_time`, `qr_code`, `is_active`, `expires_at`, `created_by`) VALUES
(1, 1, '2026-09-17', '00:03:41', '00:18:41', 'QR-8213A445', 1, '2026-09-18 00:18:41', 5);

-- --------------------------------------------------------

--
-- Table structure for table `rate_limits`
--

CREATE TABLE `rate_limits` (
  `id` int(11) NOT NULL,
  `identifier` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `report_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `report_type` enum('individual','class','cohort','attendance','performance') NOT NULL,
  `generated_by` int(11) NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `generated_date` datetime DEFAULT current_timestamp(),
  `parameters` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`parameters`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`report_id`, `student_id`, `course_id`, `report_type`, `generated_by`, `file_path`, `generated_date`, `parameters`) VALUES
(1, NULL, NULL, 'performance', 5, NULL, '2026-09-20 22:49:23', '{\"date_from\":\"2026-08-21\",\"date_to\":\"2026-09-20\"}'),
(2, NULL, NULL, 'attendance', 5, NULL, '2026-09-21 23:32:52', '[]'),
(3, NULL, NULL, 'attendance', 5, NULL, '2026-09-21 23:32:54', '[]');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `reg_number` varchar(20) NOT NULL,
  `course_id` int(11) NOT NULL,
  `class_id` int(11) DEFAULT NULL,
  `enrollment_date` date NOT NULL,
  `enrollment_status` enum('pending','active','completed','dropped') DEFAULT 'pending',
  `enrolled_by` int(11) DEFAULT NULL,
  `enrolled_at` datetime DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('M','F','Other') DEFAULT NULL,
  `address` text DEFAULT NULL,
  `guardian_name` varchar(100) DEFAULT NULL,
  `guardian_contact` varchar(15) DEFAULT NULL,
  `guardian_email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `user_id`, `reg_number`, `course_id`, `class_id`, `enrollment_date`, `enrollment_status`, `enrolled_by`, `enrolled_at`, `date_of_birth`, `gender`, `address`, `guardian_name`, `guardian_contact`, `guardian_email`) VALUES
(1, 3, 'REG-2026-001', 1, 1, '2026-02-01', 'active', 1, '2026-09-17 23:35:44', NULL, NULL, NULL, 'Nakato Grace', '0700000000', NULL),
(2, 6, 'REG-2026-4188', 1, 3, '2026-09-17', 'active', 5, '2026-09-22 13:26:25', NULL, NULL, NULL, '', '', NULL),
(3, 10, 'REG-2026-8924', 1, NULL, '2026-10-01', 'active', NULL, '2026-10-01 08:07:37', NULL, NULL, NULL, '', '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `student_activities`
--

CREATE TABLE `student_activities` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `activity_id` int(11) NOT NULL,
  `participation_status` enum('registered','attended','completed','cancelled','absent') DEFAULT 'registered',
  `score` decimal(5,2) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_classes`
--

CREATE TABLE `student_classes` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `enrollment_date` date DEFAULT curdate(),
  `status` enum('active','completed','dropped','suspended') DEFAULT 'active',
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_classes`
--

INSERT INTO `student_classes` (`id`, `student_id`, `class_id`, `enrollment_date`, `status`, `is_active`) VALUES
(1, 1, 1, '2026-09-17', 'active', 1),
(2, 2, 3, '2026-09-22', 'active', 1);

-- --------------------------------------------------------

--
-- Table structure for table `student_interventions`
--

CREATE TABLE `student_interventions` (
  `intervention_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` int(11) NOT NULL,
  `intervention_type` enum('academic_support','attendance_follow_up','parent_contact','counselling','other') NOT NULL DEFAULT 'other',
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `priority` enum('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
  `status` enum('open','in_progress','completed','cancelled') NOT NULL DEFAULT 'open',
  `assigned_to` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `completed_by` int(11) DEFAULT NULL,
  `outcome` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_progress_alerts`
--

CREATE TABLE `student_progress_alerts` (
  `alert_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` int(11) NOT NULL,
  `metric_id` bigint(20) UNSIGNED DEFAULT NULL,
  `alert_type` varchar(50) NOT NULL COMMENT 'Examples: low_attendance, low_grade, missing_work, declining_performance',
  `severity` enum('info','warning','high','critical') NOT NULL DEFAULT 'warning',
  `status` enum('open','acknowledged','resolved','dismissed') NOT NULL DEFAULT 'open',
  `metric_key` varchar(50) DEFAULT NULL,
  `observed_value` decimal(8,2) DEFAULT NULL,
  `threshold_value` decimal(8,2) DEFAULT NULL,
  `message` text NOT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `resolved_by` int(11) DEFAULT NULL,
  `resolution_note` text DEFAULT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_progress_alerts`
--

INSERT INTO `student_progress_alerts` (`alert_id`, `student_id`, `metric_id`, `alert_type`, `severity`, `status`, `metric_key`, `observed_value`, `threshold_value`, `message`, `assigned_to`, `resolved_by`, `resolution_note`, `resolved_at`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'declining_performance', 'warning', 'resolved', 'overall_progress_score', 100.00, 989.99, 'Overall progress declined by 900 points since the previous snapshot.', NULL, NULL, 'Automatically resolved after progress changed.', '2026-10-27 23:19:59', '2026-10-27 20:16:56', '2026-10-27 20:19:59');

-- --------------------------------------------------------

--
-- Table structure for table `student_progress_comments`
--

CREATE TABLE `student_progress_comments` (
  `comment_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` int(11) NOT NULL,
  `comment_type` enum('observation','strength','concern','meeting','general') NOT NULL DEFAULT 'general',
  `visibility` enum('staff_only','student_visible','parent_visible') NOT NULL DEFAULT 'staff_only',
  `body` text NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_progress_history`
--

CREATE TABLE `student_progress_history` (
  `history_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` int(11) NOT NULL,
  `metric_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'Related calculated snapshot, when applicable',
  `academic_year` varchar(10) DEFAULT NULL,
  `term` int(11) DEFAULT NULL,
  `record_type` enum('metric','target','status','note') NOT NULL,
  `metric_key` varchar(50) DEFAULT NULL,
  `old_value` decimal(8,2) DEFAULT NULL,
  `new_value` decimal(8,2) DEFAULT NULL,
  `unit` varchar(20) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `recorded_by` int(11) DEFAULT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_progress_history`
--

INSERT INTO `student_progress_history` (`history_id`, `student_id`, `metric_id`, `academic_year`, `term`, `record_type`, `metric_key`, `old_value`, `new_value`, `unit`, `details`, `recorded_by`, `recorded_at`) VALUES
(2, 1, 2, '2026', NULL, 'metric', 'overall_progress_score', 999.99, 100.00, 'percent', 'Automated weighted progress calculation', 3, '2026-10-27 20:16:56'),
(3, 1, 3, '2026', NULL, 'metric', 'overall_progress_score', 100.00, 100.00, 'percent', 'Automated weighted progress calculation', 3, '2026-10-27 20:19:59'),
(4, 3, 4, '2026', NULL, 'metric', 'overall_progress_score', NULL, NULL, 'percent', 'Automated weighted progress calculation', 10, '2026-10-27 21:01:48'),
(5, 3, 5, '2026', NULL, 'metric', 'overall_progress_score', NULL, NULL, 'percent', 'Automated weighted progress calculation', 10, '2026-10-27 21:02:34'),
(6, 2, 6, '2026', NULL, 'metric', 'overall_progress_score', NULL, NULL, 'percent', 'Automated weighted progress calculation', 6, '2026-10-28 11:15:38'),
(7, 2, 7, '2026', NULL, 'metric', 'overall_progress_score', NULL, NULL, 'percent', 'Automated weighted progress calculation', 6, '2026-10-28 11:16:27'),
(8, 2, 8, '2026', NULL, 'metric', 'overall_progress_score', NULL, NULL, 'percent', 'Automated weighted progress calculation', 8, '2026-10-28 11:23:44'),
(9, 2, 9, '2026', NULL, 'metric', 'overall_progress_score', NULL, NULL, 'percent', 'Automated weighted progress calculation', 8, '2026-10-28 11:24:06'),
(10, 2, 10, '2026', NULL, 'metric', 'overall_progress_score', NULL, NULL, 'percent', 'Automated weighted progress calculation', 6, '2026-10-28 11:26:26'),
(11, 2, 11, '2026', NULL, 'metric', 'overall_progress_score', NULL, NULL, 'percent', 'Automated weighted progress calculation', 6, '2026-10-29 04:49:21'),
(12, 2, 12, '2026', NULL, 'metric', 'overall_progress_score', NULL, NULL, 'percent', 'Automated weighted progress calculation', 6, '2026-10-29 04:49:22'),
(13, 2, 13, '2026', NULL, 'metric', 'overall_progress_score', NULL, NULL, 'percent', 'Automated weighted progress calculation', 6, '2026-10-29 04:52:30');

-- --------------------------------------------------------

--
-- Table structure for table `student_progress_metrics`
--

CREATE TABLE `student_progress_metrics` (
  `metric_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` int(11) NOT NULL,
  `academic_year` varchar(10) NOT NULL,
  `term` int(11) DEFAULT NULL,
  `attendance_rate` decimal(5,2) DEFAULT NULL,
  `average_grade_percent` decimal(5,2) DEFAULT NULL,
  `gpa` decimal(5,2) DEFAULT NULL,
  `assignment_completion_rate` decimal(5,2) DEFAULT NULL,
  `participation_score` decimal(5,2) DEFAULT NULL,
  `behavior_score` decimal(5,2) DEFAULT NULL,
  `overall_progress_score` decimal(5,2) DEFAULT NULL,
  `progress_status` enum('not_assessed','on_track','watch','at_risk','critical') NOT NULL DEFAULT 'not_assessed',
  `calculation_version` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `calculated_by` int(11) DEFAULT NULL COMMENT 'NULL for an automated calculation',
  `calculated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Dumping data for table `student_progress_metrics`
--

INSERT INTO `student_progress_metrics` (`metric_id`, `student_id`, `academic_year`, `term`, `attendance_rate`, `average_grade_percent`, `gpa`, `assignment_completion_rate`, `participation_score`, `behavior_score`, `overall_progress_score`, `progress_status`, `calculation_version`, `calculated_by`, `calculated_at`) VALUES
(2, 1, '2026', NULL, 100.00, NULL, NULL, NULL, NULL, NULL, 100.00, 'on_track', 1, 3, '2026-10-27 20:16:56'),
(3, 1, '2026', NULL, 100.00, NULL, NULL, NULL, NULL, NULL, 100.00, 'on_track', 1, 3, '2026-10-27 20:19:59'),
(4, 3, '2026', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'not_assessed', 1, 10, '2026-10-27 21:01:48'),
(5, 3, '2026', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'not_assessed', 1, 10, '2026-10-27 21:02:34'),
(6, 2, '2026', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'not_assessed', 1, 6, '2026-10-28 11:15:38'),
(7, 2, '2026', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'not_assessed', 1, 6, '2026-10-28 11:16:27'),
(8, 2, '2026', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'not_assessed', 1, 8, '2026-10-28 11:23:44'),
(9, 2, '2026', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'not_assessed', 1, 8, '2026-10-28 11:24:06'),
(10, 2, '2026', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'not_assessed', 1, 6, '2026-10-28 11:26:26'),
(11, 2, '2026', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'not_assessed', 1, 6, '2026-10-29 04:49:21'),
(12, 2, '2026', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'not_assessed', 1, 6, '2026-10-29 04:49:22'),
(13, 2, '2026', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'not_assessed', 1, 6, '2026-10-29 04:52:30');

-- --------------------------------------------------------

--
-- Table structure for table `student_progress_targets`
--

CREATE TABLE `student_progress_targets` (
  `target_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` int(11) NOT NULL,
  `module_id` int(11) DEFAULT NULL COMMENT 'NULL means a student-wide target',
  `academic_year` varchar(10) NOT NULL,
  `term` int(11) DEFAULT NULL,
  `metric_key` varchar(50) NOT NULL COMMENT 'Examples: attendance_rate, average_grade, assignment_completion',
  `target_value` decimal(8,2) NOT NULL,
  `unit` varchar(20) DEFAULT NULL COMMENT 'Examples: percent, GPA, points',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `subject_id` int(11) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `subject_name` varchar(150) NOT NULL,
  `subject_description` text DEFAULT NULL,
  `class_id` int(11) NOT NULL,
  `credits` int(11) DEFAULT 3,
  `theory_hours` int(11) DEFAULT 30,
  `practical_hours` int(11) DEFAULT 30,
  `is_core` tinyint(1) DEFAULT 1 COMMENT '1=Core, 0=Elective',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`subject_id`, `subject_code`, `subject_name`, `subject_description`, `class_id`, `credits`, `theory_hours`, `practical_hours`, `is_core`, `is_active`, `created_at`) VALUES
(1, 'IT-Y1S1-DB', 'Database Fundamentals', NULL, 1, 3, 30, 30, 1, 1, '2026-09-17 17:52:55'),
(2, 'IT-Y1S1-WEB', 'Web Development', NULL, 1, 3, 30, 30, 1, 1, '2026-09-17 17:52:55'),
(3, 'IT-Y1S1-PROG', 'Programming Basics', NULL, 1, 3, 30, 30, 1, 1, '2026-09-17 17:52:55'),
(4, 'IT-Y1S1-HW', 'Computer Hardware', NULL, 1, 2, 20, 30, 1, 1, '2026-09-17 17:52:55'),
(5, 'IT-Y1S2-ADV', 'Advanced Programming', NULL, 2, 3, 30, 30, 1, 1, '2026-09-17 17:52:55'),
(6, 'IT-Y1S2-NET', 'Networking Basics', NULL, 2, 3, 30, 30, 1, 1, '2026-09-17 17:52:55'),
(7, 'IT-Y1S2-DB2', 'Database Management Systems', NULL, 2, 3, 30, 30, 1, 1, '2026-09-17 17:52:55'),
(8, 'IT-Y1S2-IND', 'Industrial Attachment', NULL, 2, 4, 0, 80, 1, 1, '2026-09-17 17:52:55');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `setting_id` int(11) NOT NULL,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_group` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`setting_id`, `setting_key`, `setting_value`, `setting_group`, `description`, `updated_by`, `updated_at`) VALUES
(1, 'grade_threshold', '50', 'academic', 'Minimum percentage to pass a module', 5, '2026-09-20 19:48:02'),
(2, 'max_credits', '24', 'academic', 'Maximum credits per semester', 5, '2026-09-20 19:48:02'),
(3, 'pass_mark', '50', 'academic', 'Pass mark threshold', 5, '2026-09-20 19:48:02'),
(4, 'academic_year', '2026/2027', 'academic', 'Current academic year', 5, '2026-09-20 19:48:02'),
(5, 'current_term', '1', 'academic', 'Current term', 5, '2026-09-20 19:48:02'),
(6, 'attendance_threshold', '75', 'attendance', 'Low attendance alert threshold', 5, '2026-09-20 19:48:02'),
(7, 'late_checkin', '15', 'attendance', 'Grace period in minutes', 5, '2026-09-20 19:48:02'),
(8, 'qr_expiry', '15', 'attendance', 'QR code validity in minutes', 5, '2026-09-20 19:48:02'),
(9, 'auto_absent', '30', 'attendance', 'Auto-mark absent after minutes', 5, '2026-09-20 19:48:02'),
(10, 'max_leave', '5', 'attendance', 'Max leave days per request', 5, '2026-09-20 19:48:02'),
(11, 'email_notifications', '1', 'notifications', 'Enable email notifications', 5, '2026-09-20 19:48:02'),
(12, 'grade_alerts', '1', 'notifications', 'Send grade published alerts', 5, '2026-09-20 19:48:02'),
(13, 'attendance_alerts', '1', 'notifications', 'Send attendance alerts', 5, '2026-09-20 19:48:02'),
(14, 'assignment_reminders', '1', 'notifications', 'Send assignment reminders', 5, '2026-09-20 19:48:02'),
(15, 'reminder_days', '2', 'notifications', 'Days before deadline to remind', 5, '2026-09-20 19:48:02'),
(16, 'require_approval', '1', 'security', 'Require admin approval for new users', 5, '2026-09-20 19:48:02'),
(17, 'min_password', '8', 'security', 'Minimum password length', 5, '2026-09-20 19:48:02'),
(18, 'session_timeout', '60', 'security', 'Session timeout in minutes', 5, '2026-09-20 19:48:02'),
(19, 'max_login_attempts', '5', 'security', 'Max login attempts before lockout', 5, '2026-09-20 19:48:03'),
(20, 'rate_limit', '60', 'security', 'API rate limit per minute', 5, '2026-09-20 19:48:03'),
(21, 'institution_name', 'Vocational School', 'system', 'Institution name', 5, '2026-09-20 19:48:03'),
(22, 'timezone', 'Africa/Kampala', 'system', 'System timezone', 5, '2026-09-20 19:48:03'),
(23, 'maintenance_mode', '0', 'system', 'Maintenance mode toggle', 5, '2026-09-20 19:48:03'),
(24, 'allow_self_registration', '1', 'system', 'Allow student self-registration', 5, '2026-09-20 19:48:03'),
(25, 'pagination_size', '25', 'system', 'Default pagination size', 5, '2026-09-20 19:48:03');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_classes`
--

CREATE TABLE `teacher_classes` (
  `id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `assigned_date` date DEFAULT curdate(),
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher_classes`
--

INSERT INTO `teacher_classes` (`id`, `instructor_id`, `class_id`, `assigned_date`, `is_active`) VALUES
(4, 2, 1, '2026-09-22', 1),
(5, 1, 1, '2026-09-22', 1),
(6, 1, 2, '2026-09-22', 1);

-- --------------------------------------------------------

--
-- Table structure for table `teacher_subjects`
--

CREATE TABLE `teacher_subjects` (
  `id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `assigned_date` date DEFAULT curdate(),
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher_subjects`
--

INSERT INTO `teacher_subjects` (`id`, `instructor_id`, `subject_id`, `assigned_date`, `is_active`) VALUES
(3, 2, 2, '2026-09-22', 1),
(4, 1, 1, '2026-09-22', 1),
(5, 1, 2, '2026-09-22', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `role` enum('student','instructor','parent','admin') NOT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `approval_status` enum('pending','approved','rejected','suspended') DEFAULT 'approved',
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `username`, `email`, `password_hash`, `phone_number`, `role`, `profile_pic`, `is_active`, `approval_status`, `approved_by`, `approved_at`, `rejection_reason`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'Admin ', 'user1', 'admin@vocschool.ac.ug', '$2y$10$mD27WguIYI5N0r7g/OL9P.1iwOeniSUeuQwDaC.fJ3wObN94QCfmK', NULL, 'admin', NULL, 1, 'approved', NULL, NULL, NULL, '2026-10-27 23:15:12', '2026-08-27 10:41:22', '2026-11-26 09:43:34'),
(2, 'Mr. Okello James', 'user2', 'okello@vocschool.ac.ug', '$2y$10$AYfzLK2RqEPRcWQnOkKD9egzUo2KnabWmPyU0hFJDS7OUNnsGB1bC', NULL, 'instructor', NULL, 1, 'approved', NULL, NULL, NULL, NULL, '2026-08-27 10:41:22', '2026-09-17 17:52:55'),
(3, 'Nakabugo Margret', 'user3', 'margret@vocschool.ac.ug', '$2y$10$W.tFMR66VY4m/TlAvOuTgeNxamSsKWzWvF.oHUpbS0BDwcOFuLsHe', NULL, 'student', NULL, 1, 'approved', NULL, NULL, NULL, '2026-08-31 18:51:22', '2026-08-27 10:41:22', '2026-09-17 17:52:55'),
(4, 'Mrs. Nakato Grace', 'user4', 'nakato@vocschool.ac.ug', '$2y$10$BzXi729pQTd9qOvVhMTIrupp7RQwfa4dPJGfWat1SjXC0K9e/57Ci', NULL, 'parent', NULL, 1, 'approved', NULL, NULL, NULL, NULL, '2026-08-27 10:41:22', '2026-09-17 17:52:55'),
(5, 'Kawuma Edward', 'user5', 'kawumaedward100@gmail.com', '$2y$12$gCIXLQjqRBBjIAJuefYQP.ENUJpOnamQXGOvLua/1iFIliPd/fQSi', '', 'admin', 'user_5_3b5f494647945c19.jpg', 1, 'approved', NULL, NULL, NULL, '2026-11-18 15:27:28', '2026-08-29 13:21:38', '2026-11-18 12:27:28'),
(6, 'Student', 'user6', 'kawumaeddie16@gmail.com', '$2y$12$D7IYPmhDae5G8GLpIBfj0eu.ZEpbg778zVmBrPkMZrOErZ8jpJ7MO', '', 'student', NULL, 1, 'approved', NULL, NULL, NULL, '2026-10-29 07:48:55', '2026-09-17 13:38:10', '2026-10-29 04:48:55'),
(7, 'Instructor', 'user7', 'kkk87375@gmail.com', '$2y$12$Qi4gSgTyvxQEiqqGvKl2T.z3AvLl2hNuMdh.CnpTEc3Up2UgFkCga', '', 'instructor', NULL, 1, 'approved', NULL, NULL, NULL, '2026-09-17 16:44:19', '2026-09-17 13:43:47', '2026-09-17 17:52:55'),
(8, 'parent', 'user8', 'eddiek21506@gmail.com', '$2y$12$IsXZErDqk/fPYdE6ko3g4OjbbV0NvZLO0EFs972rKYfV0Oq9hi/5i', '', 'parent', NULL, 1, 'approved', NULL, NULL, NULL, '2026-10-28 14:23:43', '2026-09-17 13:46:37', '2026-10-28 11:23:43'),
(9, 'kawuma2 edie', 'user1790830970', 'kawumaedward1@gmail.com', '$2y$12$CbYe2rsdvV.DPCMnqbHDmOkdcB62jHzVLozb95qfIrXjYrR0G6RGa', '', 'instructor', NULL, 1, 'approved', 5, '2026-10-02 09:17:39', NULL, '2026-10-28 00:03:53', '2026-10-01 05:02:50', '2026-11-26 09:43:02'),
(10, 'Kawuma Edie', 'user1790831257', 'kawumaedward2@gmail.com', '$2y$12$ImfZX20c0JZbsEqx3OcyseqCgTcfwK5L76S5SUvrIU13bF3VBmdtK', '', 'student', NULL, 1, 'approved', NULL, NULL, NULL, '2026-10-28 00:01:46', '2026-10-01 05:07:37', '2026-11-26 09:42:35'),
(11, 'cvvvv Number', 'user1790831340', 'kawumaedward3@gmail.com', '$2y$12$s6yvoSozJCuQa966aeHR.Oalyb2kmPWYJce4OFvJKhoD0w6XOZ9wy', '', 'parent', NULL, 1, 'approved', 5, '2026-10-28 14:34:13', NULL, NULL, '2026-10-01 05:09:00', '2026-11-26 09:44:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`activity_id`),
  ADD KEY `fk_activity_class` (`class_id`),
  ADD KEY `fk_activity_organizer` (`organized_by`);

--
-- Indexes for table `approval_log`
--
ALTER TABLE `approval_log`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `fk_log_user` (`user_id`),
  ADD KEY `fk_log_performer` (`performed_by`);

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`assignment_id`),
  ADD KEY `fk_assignment_subject` (`subject_id`),
  ADD KEY `fk_assignment_class` (`class_id`),
  ADD KEY `fk_assignment_creator` (`created_by`);

--
-- Indexes for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  ADD PRIMARY KEY (`submission_id`),
  ADD UNIQUE KEY `uq_assignment_student` (`assignment_id`,`student_id`),
  ADD KEY `fk_as_student` (`student_id`),
  ADD KEY `fk_as_grader` (`graded_by`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD UNIQUE KEY `uq_attendance_once` (`student_id`,`module_id`,`date`),
  ADD KEY `fk_attendance_module` (`module_id`),
  ADD KEY `fk_attendance_marker` (`marked_by`),
  ADD KEY `idx_attendance_lookup` (`student_id`,`date`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`class_id`),
  ADD UNIQUE KEY `class_code` (`class_code`),
  ADD UNIQUE KEY `uq_class_code` (`class_code`),
  ADD KEY `fk_class_course` (`course_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD UNIQUE KEY `course_code` (`course_code`),
  ADD KEY `fk_course_department` (`department_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`department_id`),
  ADD UNIQUE KEY `department_code` (`department_code`),
  ADD KEY `fk_dept_head` (`head_of_department`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`grade_id`),
  ADD KEY `fk_grade_student` (`student_id`),
  ADD KEY `fk_grade_module` (`module_id`),
  ADD KEY `fk_grade_enterer` (`entered_by`);

--
-- Indexes for table `instructors`
--
ALTER TABLE `instructors`
  ADD PRIMARY KEY (`instructor_id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `employee_number` (`employee_number`),
  ADD KEY `fk_instructor_department` (`department_id`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`leave_id`),
  ADD KEY `fk_leave_module` (`module_id`),
  ADD KEY `fk_leave_reviewer` (`reviewed_by`),
  ADD KEY `idx_leave_student_status` (`student_id`,`status`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`module_id`),
  ADD UNIQUE KEY `module_code` (`module_code`),
  ADD KEY `fk_module_course` (`course_id`),
  ADD KEY `fk_module_instructor` (`instructor_id`),
  ADD KEY `fk_module_subject` (`subject_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `idx_notifications_unread` (`user_id`,`is_read`);

--
-- Indexes for table `parents`
--
ALTER TABLE `parents`
  ADD PRIMARY KEY (`parent_id`),
  ADD UNIQUE KEY `uq_parent_student` (`user_id`,`student_id`),
  ADD KEY `fk_parent_student` (`student_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`token_id`),
  ADD UNIQUE KEY `uq_password_reset_token_hash` (`token_hash`),
  ADD KEY `idx_password_reset_user` (`user_id`);

--
-- Indexes for table `qr_codes`
--
ALTER TABLE `qr_codes`
  ADD PRIMARY KEY (`qr_id`),
  ADD UNIQUE KEY `qr_code` (`qr_code`),
  ADD KEY `fk_qr_module` (`module_id`),
  ADD KEY `fk_qr_creator` (`created_by`);

--
-- Indexes for table `rate_limits`
--
ALTER TABLE `rate_limits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_identifier` (`identifier`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `fk_report_student` (`student_id`),
  ADD KEY `fk_report_course` (`course_id`),
  ADD KEY `fk_report_generator` (`generated_by`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `reg_number` (`reg_number`),
  ADD KEY `fk_student_course` (`course_id`),
  ADD KEY `fk_student_class` (`class_id`),
  ADD KEY `fk_student_enroller` (`enrolled_by`);

--
-- Indexes for table `student_activities`
--
ALTER TABLE `student_activities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_student_activity` (`student_id`,`activity_id`),
  ADD KEY `fk_sa_activity` (`activity_id`);

--
-- Indexes for table `student_classes`
--
ALTER TABLE `student_classes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_student_class` (`student_id`,`class_id`),
  ADD KEY `fk_sc_class` (`class_id`);

--
-- Indexes for table `student_interventions`
--
ALTER TABLE `student_interventions`
  ADD PRIMARY KEY (`intervention_id`),
  ADD KEY `idx_si_student_status` (`student_id`,`status`),
  ADD KEY `idx_si_assignee_status` (`assigned_to`,`status`),
  ADD KEY `idx_si_priority_due` (`priority`,`due_date`),
  ADD KEY `idx_si_creator` (`created_by`),
  ADD KEY `idx_si_completer` (`completed_by`);

--
-- Indexes for table `student_progress_alerts`
--
ALTER TABLE `student_progress_alerts`
  ADD PRIMARY KEY (`alert_id`),
  ADD KEY `idx_spa_student_status` (`student_id`,`status`,`created_at`),
  ADD KEY `idx_spa_severity_status` (`severity`,`status`,`created_at`),
  ADD KEY `idx_spa_metric` (`metric_id`),
  ADD KEY `idx_spa_assignee` (`assigned_to`,`status`),
  ADD KEY `idx_spa_resolver` (`resolved_by`);

--
-- Indexes for table `student_progress_comments`
--
ALTER TABLE `student_progress_comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `idx_spc_student_time` (`student_id`,`created_at`),
  ADD KEY `idx_spc_visibility` (`student_id`,`visibility`),
  ADD KEY `idx_spc_creator` (`created_by`);

--
-- Indexes for table `student_progress_history`
--
ALTER TABLE `student_progress_history`
  ADD PRIMARY KEY (`history_id`),
  ADD KEY `idx_sph_student_time` (`student_id`,`recorded_at`),
  ADD KEY `idx_sph_metric` (`metric_id`),
  ADD KEY `idx_sph_type_period` (`record_type`,`academic_year`,`term`),
  ADD KEY `idx_sph_recorder` (`recorded_by`);

--
-- Indexes for table `student_progress_metrics`
--
ALTER TABLE `student_progress_metrics`
  ADD PRIMARY KEY (`metric_id`),
  ADD KEY `idx_spm_student_period` (`student_id`,`academic_year`,`term`,`calculated_at`),
  ADD KEY `idx_spm_status` (`progress_status`,`calculated_at`),
  ADD KEY `idx_spm_calculated_by` (`calculated_by`);

--
-- Indexes for table `student_progress_targets`
--
ALTER TABLE `student_progress_targets`
  ADD PRIMARY KEY (`target_id`),
  ADD KEY `idx_spt_student_period` (`student_id`,`academic_year`,`term`),
  ADD KEY `idx_spt_module` (`module_id`),
  ADD KEY `idx_spt_active` (`student_id`,`is_active`),
  ADD KEY `idx_spt_created_by` (`created_by`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`subject_id`),
  ADD UNIQUE KEY `subject_code` (`subject_code`),
  ADD UNIQUE KEY `uq_subject_code` (`subject_code`),
  ADD KEY `fk_subject_class` (`class_id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`setting_id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`),
  ADD KEY `fk_setting_updater` (`updated_by`);

--
-- Indexes for table `teacher_classes`
--
ALTER TABLE `teacher_classes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_teacher_class` (`instructor_id`,`class_id`),
  ADD KEY `fk_tc_class` (`class_id`);

--
-- Indexes for table `teacher_subjects`
--
ALTER TABLE `teacher_subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_teacher_subject` (`instructor_id`,`subject_id`),
  ADD KEY `fk_ts_subject` (`subject_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_users_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `activity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `approval_log`
--
ALTER TABLE `approval_log`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  MODIFY `submission_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `class_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `grade_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instructors`
--
ALTER TABLE `instructors`
  MODIFY `instructor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `leave_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `module_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `parents`
--
ALTER TABLE `parents`
  MODIFY `parent_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  MODIFY `token_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `qr_codes`
--
ALTER TABLE `qr_codes`
  MODIFY `qr_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rate_limits`
--
ALTER TABLE `rate_limits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `student_activities`
--
ALTER TABLE `student_activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_classes`
--
ALTER TABLE `student_classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `student_interventions`
--
ALTER TABLE `student_interventions`
  MODIFY `intervention_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_progress_alerts`
--
ALTER TABLE `student_progress_alerts`
  MODIFY `alert_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `student_progress_comments`
--
ALTER TABLE `student_progress_comments`
  MODIFY `comment_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_progress_history`
--
ALTER TABLE `student_progress_history`
  MODIFY `history_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `student_progress_metrics`
--
ALTER TABLE `student_progress_metrics`
  MODIFY `metric_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_progress_targets`
--
ALTER TABLE `student_progress_targets`
  MODIFY `target_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `setting_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `teacher_classes`
--
ALTER TABLE `teacher_classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `teacher_subjects`
--
ALTER TABLE `teacher_subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activities`
--
ALTER TABLE `activities`
  ADD CONSTRAINT `fk_activity_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_activity_organizer` FOREIGN KEY (`organized_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `approval_log`
--
ALTER TABLE `approval_log`
  ADD CONSTRAINT `fk_log_performer` FOREIGN KEY (`performed_by`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `fk_assignment_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_assignment_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_assignment_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`) ON DELETE CASCADE;

--
-- Constraints for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  ADD CONSTRAINT `fk_as_assignment` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`assignment_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_as_grader` FOREIGN KEY (`graded_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_as_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `fk_attendance_marker` FOREIGN KEY (`marked_by`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_attendance_module` FOREIGN KEY (`module_id`) REFERENCES `modules` (`module_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_attendance_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `fk_class_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `fk_course_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON UPDATE CASCADE;

--
-- Constraints for table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `fk_dept_head` FOREIGN KEY (`head_of_department`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `fk_grade_enterer` FOREIGN KEY (`entered_by`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_grade_module` FOREIGN KEY (`module_id`) REFERENCES `modules` (`module_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_grade_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `instructors`
--
ALTER TABLE `instructors`
  ADD CONSTRAINT `fk_instructor_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`),
  ADD CONSTRAINT `fk_instructor_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD CONSTRAINT `fk_leave_module` FOREIGN KEY (`module_id`) REFERENCES `modules` (`module_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_leave_reviewer` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_leave_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `modules`
--
ALTER TABLE `modules`
  ADD CONSTRAINT `fk_module_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_module_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`instructor_id`),
  ADD CONSTRAINT `fk_module_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notification_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `parents`
--
ALTER TABLE `parents`
  ADD CONSTRAINT `fk_parent_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_parent_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD CONSTRAINT `fk_password_reset_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `qr_codes`
--
ALTER TABLE `qr_codes`
  ADD CONSTRAINT `fk_qr_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_qr_module` FOREIGN KEY (`module_id`) REFERENCES `modules` (`module_id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `fk_report_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_report_generator` FOREIGN KEY (`generated_by`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_report_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk_student_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_student_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`),
  ADD CONSTRAINT `fk_student_enroller` FOREIGN KEY (`enrolled_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_student_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `student_activities`
--
ALTER TABLE `student_activities`
  ADD CONSTRAINT `fk_sa_activity` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`activity_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_sa_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `student_classes`
--
ALTER TABLE `student_classes`
  ADD CONSTRAINT `fk_sc_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_sc_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `student_interventions`
--
ALTER TABLE `student_interventions`
  ADD CONSTRAINT `fk_si_assignee` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_si_completer` FOREIGN KEY (`completed_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_si_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_si_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `student_progress_alerts`
--
ALTER TABLE `student_progress_alerts`
  ADD CONSTRAINT `fk_spa_assignee` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_spa_metric` FOREIGN KEY (`metric_id`) REFERENCES `student_progress_metrics` (`metric_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_spa_resolver` FOREIGN KEY (`resolved_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_spa_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `student_progress_comments`
--
ALTER TABLE `student_progress_comments`
  ADD CONSTRAINT `fk_spc_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_spc_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `student_progress_history`
--
ALTER TABLE `student_progress_history`
  ADD CONSTRAINT `fk_sph_metric` FOREIGN KEY (`metric_id`) REFERENCES `student_progress_metrics` (`metric_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_sph_recorder` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_sph_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `student_progress_metrics`
--
ALTER TABLE `student_progress_metrics`
  ADD CONSTRAINT `fk_spm_calculator` FOREIGN KEY (`calculated_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_spm_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `student_progress_targets`
--
ALTER TABLE `student_progress_targets`
  ADD CONSTRAINT `fk_spt_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_spt_module` FOREIGN KEY (`module_id`) REFERENCES `modules` (`module_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_spt_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `fk_subject_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`) ON DELETE CASCADE;

--
-- Constraints for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD CONSTRAINT `fk_setting_updater` FOREIGN KEY (`updated_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `teacher_classes`
--
ALTER TABLE `teacher_classes`
  ADD CONSTRAINT `fk_tc_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_tc_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`instructor_id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_subjects`
--
ALTER TABLE `teacher_subjects`
  ADD CONSTRAINT `fk_ts_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`instructor_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ts_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
