<?php
session_start();
include("conn.php");

// Check if the user is logged in and is a student
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

// Fetch announcements from the database
$query = "SELECT announcement.announcementTitle, announcement.announcementContent, course.courseName, announcement.date, announcement.time 
          FROM announcement 
          INNER JOIN course ON announcement.courseID = course.courseID 
          ORDER BY announcement.date DESC, announcement.time DESC";
$result = mysqli_query($con, $query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Announcements | DLLM</title>
    <link rel="stylesheet" href="css/view_announcement.css">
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

<div class="announcement-container">
    <h2>Announcements</h2>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Content</th>
                <th>Course</th>
                <th>Date</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['announcementTitle'] . "</td>";
                    echo "<td>" . $row['announcementContent'] . "</td>";
                    echo "<td>" . $row['courseName'] . "</td>";
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>" . $row['time'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No announcements found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<footer>
    <p>&copy; University Online Learning System</p>
</footer>

</body>
</html>
