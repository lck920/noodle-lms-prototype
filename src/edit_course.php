<?php
session_start();
include("conn.php"); // Include your database connection file

if (isset($_GET['courseID'])) {
    $courseID = $_GET['courseID'];

    // Fetch the existing course details based on courseID
    $course_sql = "SELECT * FROM course WHERE courseID='$courseID'";
    $course_result = mysqli_query($con, $course_sql);

    if (mysqli_num_rows($course_result) == 1) {
        $course = mysqli_fetch_assoc($course_result);
    } else {
        echo "<script>alert('Course not found.');window.location.href='manage_course.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('No course selected.');window.location.href='manage_course.php';</script>";
    exit();
}

// Handle form submission
if (isset($_POST['updateBtn'])) {
    $courseName = mysqli_real_escape_string($con, $_POST['courseName']);
    $courseDescription = mysqli_real_escape_string($con, $_POST['courseDescription']);
    $creditHour = mysqli_real_escape_string($con, $_POST['creditHour']);
    $courseLevel = mysqli_real_escape_string($con, $_POST['courseLevel']);
    $lecturerID = mysqli_real_escape_string($con, $_POST['lecturerID']);

    // Update query
    $update_sql = "UPDATE course SET 
        courseName='$courseName', 
        courseDescription='$courseDescription', 
        creditHour='$creditHour', 
        courseLevel='$courseLevel', 
        lecturerID='$lecturerID' 
        WHERE courseID='$courseID'";

    if (mysqli_query($con, $update_sql)) {
        echo "<script>alert('Course updated successfully!');window.location.href='manage_course.php';</script>";
    } else {
        echo "Error updating course: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course | DLLM</title>
    <link rel="stylesheet" href="css/edit_course.css">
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

<div class="edit-course-container">
    <div class="edit-course-box">
        <h2>Edit Course</h2>
        <form action="edit_course.php?courseID=<?php echo $courseID; ?>" method="POST">
            <label for="courseName">Course Name:</label>
            <input type="text" id="courseName" name="courseName" value="<?php echo $course['courseName']; ?>" required>

            <label for="courseDescription">Course Description:</label>
            <textarea id="courseDescription" name="courseDescription" required><?php echo $course['courseDescription']; ?></textarea>

            <label for="creditHour">Credit Hours:</label>
            <input type="number" id="creditHour" name="creditHour" value="<?php echo $course['creditHour']; ?>" required>

            <label for="courseLevel">Course Level:</label>
            <select id="courseLevel" name="courseLevel" required>
                <option value="beginner" <?php if ($course['courseLevel'] == 'beginner') echo 'selected'; ?>>Beginner</option>
                <option value="intermediate" <?php if ($course['courseLevel'] == 'intermediate') echo 'selected'; ?>>Intermediate</option>
                <option value="advanced" <?php if ($course['courseLevel'] == 'advanced') echo 'selected'; ?>>Advanced</option>
            </select>

            <label for="lecturerID">Select Lecturer:</label>
            <select id="lecturerID" name="lecturerID" required>
                <?php
                // Debugging: ensure lecturer_result is populated
                $lecturer_sql = "SELECT userID, name FROM user WHERE role='lecturer'";
                $lecturer_result = mysqli_query($con, $lecturer_sql);

                if (mysqli_num_rows($lecturer_result) > 0) {
                    while ($row = mysqli_fetch_assoc($lecturer_result)) {
                        $selected = ($row['userID'] == $course['lecturerID']) ? 'selected' : '';
                        echo "<option value='{$row['userID']}' $selected>{$row['name']}</option>";
                    }
                } else {
                    echo "<option>No lecturers available</option>";
                }
                ?>
            </select>
            
            <button type="submit" name="updateBtn">Update Course</button>
        </form>
    </div>
</div>

<footer>
    <p>&copy; University Online Learning System BY DLLM Tech</p>
</footer>

</body>
</html>

<?php
// Move mysqli_close to the end of the script after all queries
mysqli_close($con);
?>
