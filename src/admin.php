<?php
session_start();
include("conn.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page | DLLM</title>
    <link rel="stylesheet" href="css/admin.css">
</head>

<body>

<header>
        <div class="header-container">
            <div class="logo">
                <h1>University Online Learning System</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="admin.php">Home</a></li>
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
        <div class="welcome-admin">
            <h2>Welcome, Admin</h2>
            <p>Please select an option below.</p>
        </div>
        <div class="dashboard-options">
            <div class="option-card">
                <h3>Manage Users</h3>
                <p>View, edit, or delete users.</p>
                <a href="manage_user.php" class="btn">Manage Users</a>
            </div>
            <div class="option-card">
                <h3>Create New Users</h3>
                <p>Create a new admin, lecturer, or student to the system.</p>
                <a href="create_account.php" class="btn">Create Account</a>
            </div>
            <div class="option-card">
                <h3>Manage Courses</h3>
                <p>View, edit, or delete courses.</p>
                <a href="manage_course.php" class="btn">Manage Courses</a>
            </div>
            <div class="option-card">
                <h3>Add New Course</h3>
                <p>Add a new course to the system.</p>
                <a href="add_course.php" class="btn">Add Course</a>
            </div>
            <div class="option-card">
                <h3>Manage Schedule</h3>
                <p>Manage the course schedules.</p>
                <a href="manage_schedule.php" class="btn">Manage Schedule</a>
            </div>
            <div class="option-card">
                <h3>Generate Reports</h3>
                <p>Generate reports on user and course data.</p>
                <a href="generate_report.php" class="btn">Generate Reports</a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; University Online Learning System BY DLLM Tech</p>
    </footer>

</body>

</html>