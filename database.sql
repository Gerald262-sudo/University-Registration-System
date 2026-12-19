CREATE DATABASE IF NOT EXISTS `bbit 2023` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_uca1400_ai_ci;
USE `bbit 2023`;

CREATE TABLE `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_name` varchar(30) NOT NULL,
  `phone_number` varchar(100) NOT NULL,
  `university` varchar(180) NOT NULL,
  `email` varchar(150) NOT NULL,
  `course_name` varchar(50) NOT NULL,
  `kcse_grade` varchar(10) NOT NULL,
  `kcse_year` varchar(10) NOT NULL,
  `intake` varchar(30) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_email_intake` (`email`, `intake`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;