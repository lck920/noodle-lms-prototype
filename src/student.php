<?php
session_start();
include("conn.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Page | DLLM</title>
    <link rel="stylesheet" href="css/student.css">
</head>

<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <h1>University Online Learning System</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="student.php">Home</a></li>
                    <li><a href="send_message.php">Send Message</a></li>
                    <li><a href="inbox.php">Inbox</a></li>
                    <li><a href="change_password.php">Change Password</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="dashboard-container">
        <div class="welcome-student">
            <h2>Welcome, Student</h2>
            <p>Please select an option below.</p>
        </div>
        <div class="dashboard-options">
            <div class="option-card">
                <h3>View Courses</h3>
                <p>View all the courses.</p>
                <a href="view_courses.php" class="btn">View Courses</a>
            </div>
            <div class="option-card">
                <h3>Submit Assignment</h3>
                <p>Submit your assignments.</p>
                <a href="submit_assignment.php" class="btn">Submit Assignment</a>
            </div>
            <div class="option-card">
                <h3>Take Quiz / Exam</h3>
                <p>Take quizzes or exams.</p>
                <a href="view_quiz_exam.php" class="btn">View Quizzes / Exams</a>
            </div>
            <div class="option-card">
                <h3>Provide Feedback</h3>
                <p>Provide feedbacks to your lecturers.</p>
                <a href="provide_feedback.php" class="btn">Provide Feedback</a>
            </div>
            <div class="option-card">
                <h3>View Grades</h3>
                <p>View your grades for assignments, quizzes and exams.</p>
                <a href="view_grades.php" class="btn">View Grades</a>
            </div>
            <div class="option-card">
                <h3>View Schedule</h3>
                <p>View your course schedules.</p>
                <a href="view_schedule.php" class="btn">View Schedule</a>
            </div>
            <div class="option-card">
                <h3>View Announcement</h3>
                <p>View announcement posted by lecturers.</p>
                <a href="view_announcement.php" class="btn">View Announcement</a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; University Online Learning System BY DLLM Tech</p>
    </footer>

</body>

</html>