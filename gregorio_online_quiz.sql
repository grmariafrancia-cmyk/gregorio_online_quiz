-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2025 at 11:05 AM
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
-- Database: `gregorio_online_quiz`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `title`, `description`, `created_by`) VALUES
(1, 'Web Systems and Technologies', 'Learning Laravel and Database Design.', 2);

-- --------------------------------------------------------

--
-- Table structure for table `question`
--

CREATE TABLE `question` (
  `question_id` int(11) NOT NULL,
  `quiz_id` int(11) DEFAULT NULL,
  `question_text` text NOT NULL,
  `question_type` varchar(50) DEFAULT NULL,
  `points` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `question`
--

INSERT INTO `question` (`question_id`, `quiz_id`, `question_text`, `question_type`, `points`) VALUES
(1, 1, 'What is the default template engine used by Laravel?', 'multiple_choice', 2),
(2, 1, 'Which directory contains the controller files in Laravel?', 'multiple_choice', 2),
(3, 1, 'Which command is used to start the Laravel development server?', 'multiple_choice', 2),
(4, 1, 'Laravel is based on which programming language?', 'multiple_choice', 2),
(5, 1, 'What is the name of Laravel\'s ORM?', 'multiple_choice', 2),
(6, 1, 'Where are the database configuration settings located?', 'multiple_choice', 2),
(7, 1, 'Which folder stores the HTML files (Blade templates)?', 'multiple_choice', 2),
(8, 1, 'Laravel migrations are like version control for your database.', 'true_false', 2),
(9, 1, 'The \".env\" file should be committed to Github/Version Control.', 'true_false', 2),
(10, 1, 'Middleware provides a convenient mechanism for inspecting HTTP requests.', 'true_false', 2);

-- --------------------------------------------------------

--
-- Table structure for table `question_options`
--

CREATE TABLE `question_options` (
  `question_option_id` int(11) NOT NULL,
  `question_id` int(11) DEFAULT NULL,
  `option_text` text DEFAULT NULL,
  `is_correct` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `question_options`
--

INSERT INTO `question_options` (`question_option_id`, `question_id`, `option_text`, `is_correct`) VALUES
(1, 1, 'Twig', 0),
(2, 1, 'Blade', 1),
(3, 1, 'Smarty', 0),
(4, 2, 'app/Http/Controllers', 1),
(5, 2, 'routes/Controllers', 0),
(6, 2, 'resources/views', 0),
(7, 3, 'php artisan start', 0),
(8, 3, 'php artisan run', 0),
(9, 3, 'php artisan serve', 1),
(10, 4, 'Python', 0),
(11, 4, 'PHP', 1),
(12, 4, 'Ruby', 0),
(13, 5, 'Eloquent', 1),
(14, 5, 'Hibernate', 0),
(15, 5, 'Doctrine', 0),
(16, 6, 'config/database.php', 0),
(17, 6, '.env file', 1),
(18, 6, 'public/index.php', 0),
(19, 7, 'app/Views', 0),
(20, 7, 'resources/views', 1),
(21, 7, 'public/views', 0),
(22, 8, 'True', 1),
(23, 8, 'False', 0),
(24, 9, 'True', 0),
(25, 9, 'False', 1),
(26, 10, 'True', 1),
(27, 10, 'False', 0);

-- --------------------------------------------------------

--
-- Table structure for table `quizzez`
--

CREATE TABLE `quizzez` (
  `quiz_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `instructor_id` int(11) DEFAULT NULL,
  `total_points` int(11) DEFAULT NULL,
  `time_limit_minutes` int(11) DEFAULT NULL,
  `available_from` datetime DEFAULT NULL,
  `available_until` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quizzez`
--

INSERT INTO `quizzez` (`quiz_id`, `title`, `course_id`, `instructor_id`, `total_points`, `time_limit_minutes`, `available_from`, `available_until`) VALUES
(1, 'Module 1: Laravel Fundamentals', 1, 2, 20, 20, '2025-12-15 09:17:58', '2025-12-21 09:17:58');

-- --------------------------------------------------------

--
-- Table structure for table `submissions`
--

CREATE TABLE `submissions` (
  `submission_id` int(11) NOT NULL,
  `quiz_id` int(11) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `graded_at` datetime DEFAULT NULL,
  `total_score` int(11) DEFAULT NULL,
  `feedback` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `submissions`
--

INSERT INTO `submissions` (`submission_id`, `quiz_id`, `student_id`, `submitted_at`, `graded_at`, `total_score`, `feedback`) VALUES
(1, 1, 3, '2025-12-16 09:17:58', '2025-12-16 09:17:58', 20, 'Perfect score, Yannie!'),
(2, 1, 3, '2025-12-16 09:20:46', '2025-12-16 09:20:46', 8, 'System Auto-graded'),
(3, 1, 3, '2025-12-16 09:53:25', '2025-12-16 09:53:25', 0, 'System Auto-graded'),
(4, 1, 3, '2025-12-16 09:54:23', '2025-12-16 09:54:23', 12, 'System Auto-graded');

-- --------------------------------------------------------

--
-- Table structure for table `submitted_answer`
--

CREATE TABLE `submitted_answer` (
  `submitted_id` int(11) NOT NULL,
  `submission_id` int(11) DEFAULT NULL,
  `question_id` int(11) DEFAULT NULL,
  `selected_option_id` int(11) DEFAULT NULL,
  `answer_text` text DEFAULT NULL,
  `is_correct` tinyint(1) DEFAULT NULL,
  `score_awarded` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `submitted_answer`
--

INSERT INTO `submitted_answer` (`submitted_id`, `submission_id`, `question_id`, `selected_option_id`, `answer_text`, `is_correct`, `score_awarded`) VALUES
(1, 1, 1, 2, NULL, 1, 2),
(2, 1, 2, 4, NULL, 1, 2),
(3, 1, 3, 9, NULL, 1, 2),
(4, 1, 4, 11, NULL, 1, 2),
(5, 1, 5, 13, NULL, 1, 2),
(6, 1, 6, 17, NULL, 1, 2),
(7, 1, 7, 20, NULL, 1, 2),
(8, 1, 8, 22, NULL, 1, 2),
(9, 1, 9, 25, NULL, 1, 2),
(10, 1, 10, 26, NULL, 1, 2),
(11, 2, 1, 1, NULL, 0, 0),
(12, 2, 2, 5, NULL, 0, 0),
(13, 2, 3, 8, NULL, 0, 0),
(14, 2, 4, 11, NULL, 1, 2),
(15, 2, 5, 15, NULL, 0, 0),
(16, 2, 6, 16, NULL, 0, 0),
(17, 2, 7, 20, NULL, 1, 2),
(18, 2, 8, 22, NULL, 1, 2),
(19, 2, 9, 24, NULL, 0, 0),
(20, 2, 10, 26, NULL, 1, 2),
(21, 4, 1, 2, NULL, 1, 2),
(22, 4, 2, 5, NULL, 0, 0),
(23, 4, 3, 8, NULL, 0, 0),
(24, 4, 4, 11, NULL, 1, 2),
(25, 4, 5, 14, NULL, 0, 0),
(26, 4, 6, 17, NULL, 1, 2),
(27, 4, 7, 20, NULL, 1, 2),
(28, 4, 8, 22, NULL, 1, 2),
(29, 4, 9, 25, NULL, 1, 2),
(30, 4, 10, 27, NULL, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `system_configuration`
--

CREATE TABLE `system_configuration` (
  `system_config_id` int(11) NOT NULL,
  `config_key` varchar(100) NOT NULL,
  `config_value` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_configuration`
--

INSERT INTO `system_configuration` (`system_config_id`, `config_key`, `config_value`, `description`) VALUES
(1, 'grading_logic', 'automatic', 'System automatically calculates scores for objective types.');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `teacher_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `hired_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`teacher_id`, `user_id`, `department`, `hired_at`) VALUES
(1, 2, 'College of Computer Studies', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `username`, `email`, `password_hash`) VALUES
(1, 'sys_admin', 'admin@edu.ph', '$2y$12$73bp5LlOKoIcICDOTbllvuPVFddqSqHRNAEt9mtdWMb48NzUTuQvK'),
(2, 'instructor_francia', 'francia@edu.ph', '$2y$12$h6RT0j/ZJ1oy0o3hKkPj6.H/T4kC9RF62Fx.Q7stS86obuC7FPBoC'),
(3, 'student_yannie', 'yannie@edu.ph', '$2y$12$73bp5LlOKoIcICDOTbllvuPVFddqSqHRNAEt9mtdWMb48NzUTuQvK');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `question`
--
ALTER TABLE `question`
  ADD PRIMARY KEY (`question_id`),
  ADD KEY `quiz_id` (`quiz_id`);

--
-- Indexes for table `question_options`
--
ALTER TABLE `question_options`
  ADD PRIMARY KEY (`question_option_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `quizzez`
--
ALTER TABLE `quizzez`
  ADD PRIMARY KEY (`quiz_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `instructor_id` (`instructor_id`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`submission_id`),
  ADD KEY `quiz_id` (`quiz_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `submitted_answer`
--
ALTER TABLE `submitted_answer`
  ADD PRIMARY KEY (`submitted_id`),
  ADD KEY `submission_id` (`submission_id`),
  ADD KEY `question_id` (`question_id`),
  ADD KEY `selected_option_id` (`selected_option_id`);

--
-- Indexes for table `system_configuration`
--
ALTER TABLE `system_configuration`
  ADD PRIMARY KEY (`system_config_id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`teacher_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `question`
--
ALTER TABLE `question`
  MODIFY `question_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `question_options`
--
ALTER TABLE `question_options`
  MODIFY `question_option_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `quizzez`
--
ALTER TABLE `quizzez`
  MODIFY `quiz_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `submission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `submitted_answer`
--
ALTER TABLE `submitted_answer`
  MODIFY `submitted_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `system_configuration`
--
ALTER TABLE `system_configuration`
  MODIFY `system_config_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `teacher_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `user` (`user_id`);

--
-- Constraints for table `question`
--
ALTER TABLE `question`
  ADD CONSTRAINT `question_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzez` (`quiz_id`);

--
-- Constraints for table `question_options`
--
ALTER TABLE `question_options`
  ADD CONSTRAINT `question_options_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `question` (`question_id`);

--
-- Constraints for table `quizzez`
--
ALTER TABLE `quizzez`
  ADD CONSTRAINT `quizzez_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`),
  ADD CONSTRAINT `quizzez_ibfk_2` FOREIGN KEY (`instructor_id`) REFERENCES `user` (`user_id`);

--
-- Constraints for table `submissions`
--
ALTER TABLE `submissions`
  ADD CONSTRAINT `submissions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzez` (`quiz_id`),
  ADD CONSTRAINT `submissions_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `user` (`user_id`);

--
-- Constraints for table `submitted_answer`
--
ALTER TABLE `submitted_answer`
  ADD CONSTRAINT `submitted_answer_ibfk_1` FOREIGN KEY (`submission_id`) REFERENCES `submissions` (`submission_id`),
  ADD CONSTRAINT `submitted_answer_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `question` (`question_id`),
  ADD CONSTRAINT `submitted_answer_ibfk_3` FOREIGN KEY (`selected_option_id`) REFERENCES `question_options` (`question_option_id`);

--
-- Constraints for table `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `teachers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
