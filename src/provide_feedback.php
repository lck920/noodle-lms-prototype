<?php
session_start();
include("conn.php");

if (isset($_POST['submit'])) {
    $lecturerID = mysqli_real_escape_string($con, $_POST['lecturerID']);
    $feedbackContent = mysqli_real_escape_string($con, $_POST['feedbackContent']);
    $studentID = $_SESSION['userID']; // Assuming studentID is stored in the session
    $date = date("Y-m-d");
    $time = date("H:i:s");

    $query = "INSERT INTO feedback (studentID, lecturerID, feedbackContent, date, time) 
              VALUES ('$studentID', '$lecturerID', '$feedbackContent', '$date', '$time')";

    if (mysqli_query($con, $query)) {
        echo "<script>alert('Feedback submitted successfully!'); window.location.href='provide_feedback.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($con) . "'); window.location.href='provide_feedback.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/provide_feedback.css">
    <title>Provide Feedback | DLLM</title>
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

<div class="feedback-container">
    <h2>Provide Feedback</h2>
    <form action="provide_feedback.php" method="POST">
        <label for="lecturerID">Select Lecturer:</label>
        <select name="lecturerID" id="lecturerID" required>
            <option value="" disabled selected>Select a lecturer</option>
            <?php
            // Fetch all lecturers
            $sql = "SELECT userID, name FROM user WHERE role = 'lecturer'";
            $result = mysqli_query($con, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='{$row['userID']}'>{$row['name']}</option>";
            }
            ?>
        </select>

        <label for="feedbackContent">Feedback:</label>
        <textarea id="feedbackContent" name="feedbackContent" required></textarea>

        <button type="submit" name="submit">Submit Feedback</button>
    </form>
</div>

<footer>
    <p>&copy; University Online Learning System BY DLLM Tech</p>
</footer>

</body>
</html>
