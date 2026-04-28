-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 30, 2024 at 06:55 AM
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
-- Database: `sdp`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcement`
--

CREATE TABLE `announcement` (
  `announcementID` int(11) NOT NULL,
  `courseID` int(11) DEFAULT NULL,
  `lecturerID` int(11) DEFAULT NULL,
  `announcementTitle` varchar(255) DEFAULT NULL,
  `announcementContent` text DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `assignment`
--

CREATE TABLE `assignment` (
  `assignmentID` int(11) NOT NULL,
  `courseID` int(11) NOT NULL,
  `assignmentFile` varchar(255) NOT NULL,
  `assignmentDescription` text NOT NULL,
  `dueDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assignment`
--

INSERT INTO `assignment` (`assignmentID`, `courseID`, `assignmentFile`, `assignmentDescription`, `dueDate`) VALUES
(4, 18, 'Java Assignment Documentation.docx', 'Java Assignment', '2024-11-21');

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `courseID` int(11) NOT NULL,
  `courseName` varchar(100) NOT NULL,
  `courseDescription` text NOT NULL,
  `creditHour` int(11) NOT NULL,
  `courseLevel` enum('beginner','intermediate','advanced') NOT NULL,
  `lecturerID` int(11) NOT NULL,
  `scheduleID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`courseID`, `courseName`, `courseDescription`, `creditHour`, `courseLevel`, `lecturerID`, `scheduleID`) VALUES
(18, 'Maths', 'Maths is very easy', 6, 'beginner', 5, 10),
(19, 'SDP', 'Software Development Project', 3, 'advanced', 2, 11);

-- --------------------------------------------------------

--
-- Table structure for table `exam`
--

CREATE TABLE `exam` (
  `examID` int(11) NOT NULL,
  `courseID` int(11) DEFAULT NULL,
  `examType` enum('quiz','exam') NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam`
--

INSERT INTO `exam` (`examID`, `courseID`, `examType`, `date`) VALUES
(5, 18, 'quiz', '1111-11-11'),
(6, 18, 'quiz', '2024-10-28');

-- --------------------------------------------------------

--
-- Table structure for table `exam_answers`
--

CREATE TABLE `exam_answers` (
  `answerID` int(11) NOT NULL,
  `studentID` int(11) DEFAULT NULL,
  `examID` int(11) DEFAULT NULL,
  `questionID` int(11) DEFAULT NULL,
  `selectedAnswer` text NOT NULL,
  `submissionDate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_answers`
--

INSERT INTO `exam_answers` (`answerID`, `studentID`, `examID`, `questionID`, `selectedAnswer`, `submissionDate`) VALUES
(21, 6, 5, 15, 'Maths', '2024-10-28 13:23:22'),
(22, 6, 5, 15, 'Maths', '2024-10-28 14:18:32'),
(23, 6, 6, 16, 'OS', '2024-10-28 14:18:48'),
(24, 6, 6, 17, 'SDP', '2024-10-28 14:18:48');

-- --------------------------------------------------------

--
-- Table structure for table `exam_grades`
--

CREATE TABLE `exam_grades` (
  `gradeID` int(11) NOT NULL,
  `studentID` int(11) DEFAULT NULL,
  `examID` int(11) DEFAULT NULL,
  `questionID` int(11) DEFAULT NULL,
  `lecturerID` int(11) DEFAULT NULL,
  `grade` decimal(4,2) DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `gradingDate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_grades`
--

INSERT INTO `exam_grades` (`gradeID`, `studentID`, `examID`, `questionID`, `lecturerID`, `grade`, `comments`, `gradingDate`) VALUES
(3, 6, 6, 17, 5, 99.00, 'Good', '2024-10-28 14:20:58');

-- --------------------------------------------------------

--
-- Table structure for table `exam_questions`
--

CREATE TABLE `exam_questions` (
  `questionID` int(11) NOT NULL,
  `examID` int(11) DEFAULT NULL,
  `questions` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_questions`
--

INSERT INTO `exam_questions` (`questionID`, `examID`, `questions`) VALUES
(15, 5, 'What is maths'),
(16, 6, 'What is OS?'),
(17, 6, 'Define SDP');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedbackID` int(11) NOT NULL,
  `studentID` int(11) NOT NULL,
  `lecturerID` int(11) NOT NULL,
  `feedbackContent` text NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedbackID`, `studentID`, `lecturerID`, `feedbackContent`, `date`, `time`) VALUES
(18, 6, 5, 'This lecturer is very good', '2024-10-28', '07:25:59');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `messageID` int(11) NOT NULL,
  `fromID` int(11) NOT NULL,
  `toID` int(11) NOT NULL,
  `messageContent` text NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`messageID`, `fromID`, `toID`, `messageContent`, `date`, `time`) VALUES
(4, 6, 5, 'Hi !', '2024-10-28', '07:31:31');

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

CREATE TABLE `schedule` (
  `scheduleID` int(11) NOT NULL,
  `courseID` int(11) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedule`
--

INSERT INTO `schedule` (`scheduleID`, `courseID`, `date`, `time`) VALUES
(9, 0, '2024-10-28', '11:13:00'),
(10, 0, '1111-11-10', '11:11:00'),
(11, 0, '2024-10-30', '20:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `submitted_assignments`
--

CREATE TABLE `submitted_assignments` (
  `submissionID` int(11) NOT NULL,
  `assignmentID` int(11) DEFAULT NULL,
  `studentID` int(11) DEFAULT NULL,
  `submittedFile` varchar(255) DEFAULT NULL,
  `submissionDate` date DEFAULT NULL,
  `submissionTime` time DEFAULT NULL,
  `submissionDescription` text DEFAULT NULL,
  `grade` decimal(4,2) DEFAULT NULL,
  `comments` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `submitted_assignments`
--

INSERT INTO `submitted_assignments` (`submissionID`, `assignmentID`, `studentID`, `submittedFile`, `submissionDate`, `submissionTime`, `submissionDescription`, `grade`, `comments`) VALUES
(9, 4, 6, 'Java Assignment Documentation.docx', '2024-10-28', '07:23:51', 'Java Answer', 97.00, 'Very good!');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `userID` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','lecturer','student') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`userID`, `name`, `password`, `email`, `role`) VALUES
(1, 'Lee Chun Kit', 'KillerNoob99', 'chunkit042@gmail.com', 'student'),
(2, 'Lecturer A', 'killernoob99', 'lecturer@gmail.com', 'lecturer'),
(3, 'Admin', 'killernoob99', 'admin@gmail.com', 'admin'),
(4, 'Admin 1', 'admin1', 'admin1@gmail.com', 'admin'),
(5, 'Lecturer 1', 'lecturer2', 'lecturer1@gmail.com', 'lecturer'),
(6, 'Student 1', 'student1', 'student1@gmail.com', 'student');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcement`
--
ALTER TABLE `announcement`
  ADD PRIMARY KEY (`announcementID`),
  ADD KEY `courseID` (`courseID`),
  ADD KEY `lecturerID` (`lecturerID`);

--
-- Indexes for table `assignment`
--
ALTER TABLE `assignment`
  ADD PRIMARY KEY (`assignmentID`),
  ADD KEY `fk_course_id` (`courseID`);

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`courseID`),
  ADD KEY `fk_lecturer_id` (`lecturerID`),
  ADD KEY `fk_schedule_id` (`scheduleID`);

--
-- Indexes for table `exam`
--
ALTER TABLE `exam`
  ADD PRIMARY KEY (`examID`),
  ADD KEY `courseID` (`courseID`);

--
-- Indexes for table `exam_answers`
--
ALTER TABLE `exam_answers`
  ADD PRIMARY KEY (`answerID`),
  ADD KEY `studentID` (`studentID`),
  ADD KEY `examID` (`examID`),
  ADD KEY `questionID` (`questionID`);

--
-- Indexes for table `exam_grades`
--
ALTER TABLE `exam_grades`
  ADD PRIMARY KEY (`gradeID`),
  ADD KEY `studentID` (`studentID`),
  ADD KEY `examID` (`examID`),
  ADD KEY `questionID` (`questionID`),
  ADD KEY `lecturerID` (`lecturerID`);

--
-- Indexes for table `exam_questions`
--
ALTER TABLE `exam_questions`
  ADD PRIMARY KEY (`questionID`),
  ADD KEY `examID` (`examID`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedbackID`),
  ADD KEY `fk_feedback_student_id` (`studentID`),
  ADD KEY `fk_feedback_lecturer_id` (`lecturerID`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`messageID`),
  ADD KEY `fk_from_id` (`fromID`),
  ADD KEY `fk_to_id` (`toID`);

--
-- Indexes for table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`scheduleID`),
  ADD KEY `courseID` (`courseID`);

--
-- Indexes for table `submitted_assignments`
--
ALTER TABLE `submitted_assignments`
  ADD PRIMARY KEY (`submissionID`),
  ADD KEY `assignmentID` (`assignmentID`),
  ADD KEY `studentID` (`studentID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcement`
--
ALTER TABLE `announcement`
  MODIFY `announcementID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `assignment`
--
ALTER TABLE `assignment`
  MODIFY `assignmentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `courseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `exam`
--
ALTER TABLE `exam`
  MODIFY `examID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `exam_answers`
--
ALTER TABLE `exam_answers`
  MODIFY `answerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `exam_grades`
--
ALTER TABLE `exam_grades`
  MODIFY `gradeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `exam_questions`
--
ALTER TABLE `exam_questions`
  MODIFY `questionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedbackID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `messageID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `scheduleID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `submitted_assignments`
--
ALTER TABLE `submitted_assignments`
  MODIFY `submissionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `userID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcement`
--
ALTER TABLE `announcement`
  ADD CONSTRAINT `announcement_ibfk_1` FOREIGN KEY (`courseID`) REFERENCES `course` (`courseID`),
  ADD CONSTRAINT `announcement_ibfk_2` FOREIGN KEY (`lecturerID`) REFERENCES `user` (`userID`);

--
-- Constraints for table `assignment`
--
ALTER TABLE `assignment`
  ADD CONSTRAINT `fk_course_id` FOREIGN KEY (`courseID`) REFERENCES `course` (`courseID`);

--
-- Constraints for table `course`
--
ALTER TABLE `course`
  ADD CONSTRAINT `fk_lecturer_id` FOREIGN KEY (`lecturerID`) REFERENCES `user` (`userID`),
  ADD CONSTRAINT `fk_schedule_id` FOREIGN KEY (`scheduleID`) REFERENCES `schedule` (`scheduleID`);

--
-- Constraints for table `exam`
--
ALTER TABLE `exam`
  ADD CONSTRAINT `exam_ibfk_1` FOREIGN KEY (`courseID`) REFERENCES `course` (`courseID`) ON DELETE CASCADE;

--
-- Constraints for table `exam_answers`
--
ALTER TABLE `exam_answers`
  ADD CONSTRAINT `exam_answers_ibfk_1` FOREIGN KEY (`studentID`) REFERENCES `user` (`userID`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_answers_ibfk_2` FOREIGN KEY (`examID`) REFERENCES `exam` (`examID`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_answers_ibfk_3` FOREIGN KEY (`questionID`) REFERENCES `exam_questions` (`questionID`) ON DELETE CASCADE;

--
-- Constraints for table `exam_grades`
--
ALTER TABLE `exam_grades`
  ADD CONSTRAINT `exam_grades_ibfk_1` FOREIGN KEY (`studentID`) REFERENCES `user` (`userID`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_grades_ibfk_2` FOREIGN KEY (`examID`) REFERENCES `exam` (`examID`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_grades_ibfk_3` FOREIGN KEY (`questionID`) REFERENCES `exam_questions` (`questionID`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_grades_ibfk_4` FOREIGN KEY (`lecturerID`) REFERENCES `user` (`userID`) ON DELETE CASCADE;

--
-- Constraints for table `exam_questions`
--
ALTER TABLE `exam_questions`
  ADD CONSTRAINT `exam_questions_ibfk_1` FOREIGN KEY (`examID`) REFERENCES `exam` (`examID`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `fk_feedback_lecturer_id` FOREIGN KEY (`lecturerID`) REFERENCES `user` (`userID`),
  ADD CONSTRAINT `fk_feedback_student_id` FOREIGN KEY (`studentID`) REFERENCES `user` (`userID`);

--
-- Constraints for table `message`
--
ALTER TABLE `message`
  ADD CONSTRAINT `fk_from_id` FOREIGN KEY (`fromID`) REFERENCES `user` (`userID`),
  ADD CONSTRAINT `fk_to_id` FOREIGN KEY (`toID`) REFERENCES `user` (`userID`);

--
-- Constraints for table `submitted_assignments`
--
ALTER TABLE `submitted_assignments`
  ADD CONSTRAINT `submitted_assignments_ibfk_1` FOREIGN KEY (`assignmentID`) REFERENCES `assignment` (`assignmentID`),
  ADD CONSTRAINT `submitted_assignments_ibfk_2` FOREIGN KEY (`studentID`) REFERENCES `user` (`userID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
