<?php
if (isset($_POST['submitBtn'])) {
    include("conn.php");

    // Sanitize and retrieve the form data
    $courseName = mysqli_real_escape_string($con, $_POST['courseName']);
    $courseDescription = mysqli_real_escape_string($con, $_POST['courseDescription']);
    $creditHour = mysqli_real_escape_string($con, $_POST['creditHour']);
    $courseLevel = mysqli_real_escape_string($con, $_POST['courseLevel']);
    $lecturerID = mysqli_real_escape_string($con, $_POST['lecturerID']);
    $scheduleDate = mysqli_real_escape_string($con, $_POST['scheduleDate']);
    $scheduleTime = mysqli_real_escape_string($con, $_POST['scheduleTime']);

    // Step 1: Insert the schedule data into the 'schedule' table
    $schedule_sql = "INSERT INTO schedule (date, time) VALUES ('$scheduleDate', '$scheduleTime')";

    if (mysqli_query($con, $schedule_sql)) {
        // Step 2: Get the auto-generated scheduleID
        $scheduleID = mysqli_insert_id($con);

        // Step 3: Insert the course data into the 'course' table with the new scheduleID
        $course_sql = "INSERT INTO course (courseName, courseDescription, creditHour, courseLevel, lecturerID, scheduleID)
                       VALUES ('$courseName', '$courseDescription', '$creditHour', '$courseLevel', '$lecturerID', '$scheduleID')";

        if (mysqli_query($con, $course_sql)) {
            echo "<script>alert('Course and Schedule added successfully!');window.location.href='admin.php';</script>";
        } else {
            echo "Error adding course: " . mysqli_error($con);
        }
    } else {
        echo "Error adding schedule: " . mysqli_error($con);
    }

    // Close the connection
    mysqli_close($con);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Course | DLLM</title>
    <link rel="stylesheet" href="css/add_course.css">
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

    <div class="add_course-container">
        <div class="add_course-box">
            <h2>Add New Course</h2>
            <form action="add_course.php" method="POST">
                <label for="courseName">Course Name:</label>
                <input type="text" id="courseName" name="courseName" required>

                <label for="courseDescription">Course Description:</label>
                <textarea id="courseDescription" name="courseDescription" required></textarea>

                <label for="creditHour">Credit Hours:</label>
                <input type="number" id="creditHour" name="creditHour" required>

                <label for="courseLevel">Course Level:</label>
                <select id="courseLevel" name="courseLevel" required>
                    <option value="beginner">Beginner</option>
                    <option value="intermediate">Intermediate</option>
                    <option value="advanced">Advanced</option>
                </select>

                <label for="lecturerID">Select Lecturer:</label>
                <select id="lecturerID" name="lecturerID" required>
                    <?php
                    include("conn.php");
                    $lecturer_sql = "SELECT userID, name FROM user WHERE role='lecturer'";
                    $lecturer_result = mysqli_query($con, $lecturer_sql);
                    while ($row = mysqli_fetch_assoc($lecturer_result)) {
                        echo "<option value='{$row['userID']}'>{$row['name']}</option>";
                    }
                    mysqli_close($con);
                    ?>
                </select>

                <label for="scheduleDate">Schedule Date:</label>
                <input type="date" id="scheduleDate" name="scheduleDate" required>

                <label for="scheduleTime">Schedule Time:</label>
                <input type="time" id="scheduleTime" name="scheduleTime" required>

                <button type="submit" name="submitBtn">Add Course</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; University Online Learning System BY DLLM Tech</p>
    </footer>

</body>

</html>