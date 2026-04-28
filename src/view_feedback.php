<?php
session_start();
include("conn.php");

// Check if user is logged in as a lecturer
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'lecturer') {
    echo "<script>alert('Access denied! You must be logged in as a lecturer.'); window.location.href='login.php';</script>";
    exit();
}

$lecturerID = $_SESSION['userID'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/view_feedback.css">
    <title>View Feedback | DLLM</title>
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

<div class="feedback-container">
    <h2>Feedback from Students</h2>

    <table>
        <thead>
            <tr>
                <th>Student Name</th>
                <th>Feedback</th>
                <th>Date</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch feedback for the logged-in lecturer
            $query = "SELECT feedback.feedbackContent, feedback.date, feedback.time, user.name AS studentName
                      FROM feedback
                      JOIN user ON feedback.studentID = user.userID
                      WHERE feedback.lecturerID = '$lecturerID'
                      ORDER BY feedback.date DESC, feedback.time DESC";
            $result = mysqli_query($con, $query);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$row['studentName']}</td>
                            <td>{$row['feedbackContent']}</td>
                            <td>{$row['date']}</td>
                            <td>{$row['time']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No feedback available.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<footer>
    <p>&copy; University Online Learning System BY DLLM Tech</p>
</footer>

</body>
</html>
