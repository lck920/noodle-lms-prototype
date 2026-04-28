<?php
session_start();
include("conn.php");


if (isset($_POST['uploadBtn'])) {
    $courseID = $_POST['courseID'];
    $assignmentFile = $_FILES['assignmentFile']['name'];
    $assignmentDescription = mysqli_real_escape_string($con, $_POST['assignmentDescription']); 
    $dueDate = $_POST['dueDate'];

    // upload file directory
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($_FILES["assignmentFile"]["name"]);

    // Upload file
    if (move_uploaded_file($_FILES["assignmentFile"]["tmp_name"], $targetFile)) {
        $sql = "INSERT INTO assignment (courseID, assignmentFile, assignmentDescription, dueDate) 
                VALUES ('$courseID', '$assignmentFile', '$assignmentDescription', '$dueDate')";
        if (mysqli_query($con, $sql)) {
            echo "<script>alert('Assignment uploaded successfully!');</script>";
        } else {
            echo "Error: " . mysqli_error($con);
        }
    } else {
        echo "Sorry, Error uploading file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Assignment | DLLM</title>
    <link rel="stylesheet" href="css/upload_assignment.css">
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

    <div class="assignment-container">
    <div class="assignment-box">
            <h2>Upload Assignment</h2> 
            <form action="upload_assignment.php" method="POST" enctype="multipart/form-data">
                <label for="courseID">Select Course:</label>
                <select id="courseID" name="courseID" required>
                    <?php
                    $lecturerID = $_SESSION['userID'];
                    $courses = mysqli_query($con, "SELECT * FROM course WHERE lecturerID = '$lecturerID'");
                    while ($row = mysqli_fetch_assoc($courses)) {
                        echo "<option value='{$row['courseID']}'>{$row['courseName']}</option>";
                    }
                    ?>
                </select>

                <label for="assignmentFile">Assignment File:</label>
                <input type="file" id="assignmentFile" name="assignmentFile" required>

                <label for="assignmentDescription">Assignment Description:</label>
                <textarea id="assignmentDescription" name="assignmentDescription" required></textarea>

                <label for="dueDate">Due Date:</label>
                <input type="date" id="dueDate" name="dueDate" required>

                <button type="submit" name="uploadBtn">Upload Assignment</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; University Online Learning System BY DLLM Tech</p>
    </footer>

</body>

</html>