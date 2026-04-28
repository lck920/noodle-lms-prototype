<?php
// Start session and include database connection
session_start();
include("conn.php");

// Handle form submission for posting an announcement
if (isset($_POST['submit'])) {
    $courseID = $_POST['courseID'];
    $announcementTitle = $_POST['title'];
    $announcementContent = $_POST['content'];
    $lecturerID = $_SESSION['userID']; // Assuming the lecturer is logged in
    $date = date("Y-m-d");
    $time = date("H:i:s");

    // Insert announcement into the database
    $query = "INSERT INTO announcement (courseID, lecturerID, announcementTitle, announcementContent, date, time) 
              VALUES ('$courseID', '$lecturerID', '$announcementTitle', '$announcementContent', '$date', '$time')";
    
    if (mysqli_query($con, $query)) {
        echo "<script>alert('Announcement posted successfully!');</script>";
    } else {
        echo "<script>alert('Error posting announcement: " . mysqli_error($con) . "');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Announcement | DLLM</title>
    <link rel="stylesheet" href="css/post_announcement.css">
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

<div class="post-announcement-container">
    <h2>Post Announcement</h2>
    <form action="post_announcement.php" method="POST">
        <label for="courseID">Select Course:</label>
        <select name="courseID" id="courseID" required>
            <option value="" disabled selected>Select a course</option>
            <?php
            // Fetch courses from the course table
            $query = "SELECT courseID, courseName FROM course"; 
            $result = mysqli_query($con, $query); // Ensure the database connection variable is correct
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<option value="' . $row['courseID'] . '">' . $row['courseName'] . '</option>';
                }
            } else {
                echo '<option value="" disabled>No courses available</option>';
            }
            ?>
        </select>

        <label for="title">Title:</label>
        <input type="text" id="title" name="title" required>

        <label for="content">Content:</label>
        <textarea id="content" name="content" required></textarea>

        <button type="submit" name="submit">Post Announcement</button>
    </form>
</div>

<footer>
    <p>&copy; University Online Learning System</p>
</footer>

</body>
</html>
