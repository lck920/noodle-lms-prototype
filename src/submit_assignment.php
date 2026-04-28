<?php
session_start();
include("conn.php");

// Check if the user is logged in and is a student
if (!isset($_SESSION['userID']) || $_SESSION['role'] !== 'student') {
    die("Access denied. You must be logged in as a student to submit assignments.");
}

if (isset($_POST['submitBtn'])) {
    $assignmentID = mysqli_real_escape_string($con, $_POST['assignmentID']);
    $submissionDescription = mysqli_real_escape_string($con, $_POST['submissionDescription']);
    $submissionDate = date("Y-m-d");
    $submissionTime = date("H:i:s");

    // Get the studentID from the session (since it's the same as userID for students)
    $studentID = $_SESSION['userID'];

    // File upload logic
    $submittedFile = $_FILES['submittedFile']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($submittedFile);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Allow only certain file formats
    if ($fileType != "pdf" && $fileType != "docx" && $fileType != "txt") {
        echo "<script>alert('Only PDF, DOCX, and TXT files are allowed.');</script>";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES['submittedFile']['tmp_name'], $target_file)) {
            // Insert data into the submitted_assignments table
            $sql = "INSERT INTO submitted_assignments (assignmentID, studentID, submittedFile, submissionDescription, submissionDate, submissionTime) 
                    VALUES ('$assignmentID', '$studentID', '$submittedFile', '$submissionDescription', '$submissionDate', '$submissionTime')";
            if (mysqli_query($con, $sql)) {
                echo "<script>alert('Assignment submitted successfully!');window.location.href='student.php';</script>";
            } else {
                echo "<script>alert('Error submitting assignment: " . mysqli_error($con) . "');</script>";
            }
        } else {
            echo "<script>alert('Error uploading file.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Assignment | DLLM</title>
    <link rel="stylesheet" href="css/submit_assignment.css">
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

<div class="assignment-container">
<div class="assignment-box">
<h2>Submit Assignment</h2>
    <form action="submit_assignment.php" method="POST" enctype="multipart/form-data">
        <label for="assignmentID">Select Assignment:</label>
        <select id="assignmentID" name="assignmentID" required>
            <option value="" disabled selected>Select an assignment</option>
            <?php
            $sql = "SELECT assignmentID, assignmentDescription FROM assignment";
            $result = mysqli_query($con, $sql);
            if (!$result) {
                die("Query failed: " . mysqli_error($con)); // Added error handling
            }
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='{$row['assignmentID']}'>{$row['assignmentDescription']}</option>";
            }
            ?>
        </select>

        <label for="submittedFile">Upload Your Assignment:</label>
        <input type="file" id="submittedFile" name="submittedFile" required>

        <label for="submissionDescription">Submission Description:</label>
        <textarea id="submissionDescription" name="submissionDescription" required></textarea>

        <button type="submit" name="submitBtn">Submit Assignment</button>
    </form>
        </div>
</div>

<footer>
    <p>&copy; University Online Learning System BY DLLM Tech</p>
</footer>

</body>
</html>
