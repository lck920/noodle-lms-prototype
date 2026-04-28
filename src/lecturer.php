<?php
session_start();
include("conn.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Page | DLLM</title>
    <link rel="stylesheet" href="css/lecturer.css">
</head>

<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <h1>University Online Learning System</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="lecturer.php">Home</a></li>
                    <li><a href="send_message.php">Send Message</a></li>
                    <li><a href="inbox.php">Inbox</a></li>
                    <li><a href="change_password.php">Change Password</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <div class="dashboard-container">
        <div class="welcome-lecturer">
            <h2>Welcome, Lecturer</h2>
            <p>Please select an option below.</p>
        </div>
        <div class="dashboard-options">
            <div class="option-card">
                <h3>Upload Assignment</h3>
                <p>Upload assignments for your students.</p>
                <a href="upload_assignment.php" class="btn">Upload Assignment</a>
            </div>
            <div class="option-card">
                <h3>Upload Question</h3>
                <p>Upload quiz and exam questions for your students.</p>
                <a href="upload_question.php" class="btn">Upload Question</a>
            </div>
            <div class="option-card">
                <h3>Grade Assignments</h3>
                <p>Grade student assignments</p>
                <a href="grade_assignment.php" class="btn">Grade Assignments</a>
            </div>
            <div class="option-card">
                <h3>Grade Quiz and Exams</h3>
                <p>Grade student quiz and exams</p>
                <a href="grade_quiz_exam.php" class="btn">Grade Quiz and Exams</a>
            </div>
            <div class="option-card">
                <h3>View Feedback</h3>
                <p>View feedback provided from students.</p>
                <a href="view_feedback.php" class="btn">View Feedback</a>
            </div>
            <div class="option-card">
                <h3>Post Announcement</h3>
                <p>Post announcements.</p>
                <a href="post_announcement.php" class="btn">Post Announcement</a>
            </div>
            <div class="option-card">
                <h3>Manage Schedule</h3>
                <p>Manage student schedule.</p>
                <a href="manage_schedule.php" class="btn">Manage Schedule</a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; University Online Learning System BY DLLM Tech</p>
    </footer>

</body>

</html>