<?php
session_start();
include("conn.php"); // Include your database connection file

// Fetch all courses from the 'course' table
$course_sql = "SELECT * FROM course";
$course_result = mysqli_query($con, $course_sql);

// Check if a delete request has been sent
if (isset($_GET['delete'])) {
    $courseID = $_GET['delete'];

    // Perform delete operation
    $delete_sql = "DELETE FROM course WHERE courseID='$courseID'";
    if (mysqli_query($con, $delete_sql)) {
        echo "<script>alert('Course deleted successfully!');window.location.href='manage_course.php';</script>";
    } else {
        echo "Error deleting course: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses | DLLM</title>
    <link rel="stylesheet" href="css/manage_course.css">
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

    <div class="course-management-container">
        <h2>Manage Courses</h2>
        <table>
            <thead>
                <tr>
                    <th>Course ID</th>
                    <th>Course Name</th>
                    <th>Description</th>
                    <th>Credit Hours</th>
                    <th>Level</th>
                    <th>Lecturer ID</th>
                    <th>Schedule ID</th>
                    <th>Actions</th>
                </tr>
            </thead>
                <tbody>
                    <?php
                    // Loop through the course data and display in the table
                    if (mysqli_num_rows($course_result) > 0) {
                        while ($row = mysqli_fetch_assoc($course_result)) {
                            echo "<tr>";
                            echo "<td>" . $row['courseID'] . "</td>";
                            echo "<td>" . $row['courseName'] . "</td>";
                            echo "<td>" . $row['courseDescription'] . "</td>";
                            echo "<td>" . $row['creditHour'] . "</td>";
                            echo "<td>" . ucfirst($row['courseLevel']) . "</td>";
                            echo "<td>" . $row['lecturerID'] . "</td>";
                            echo "<td>" . $row['scheduleID'] . "</td>";
                            echo "<td>
                                <a href='edit_course.php?courseID=" . $row['courseID'] . "'>Edit</a> |
                                <a href='manage_course.php?delete=" . $row['courseID'] . "' onclick='return confirm(\"Are you sure you want to delete this course?\")'>Delete</a>
                                </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8'>No courses found.</td></tr>";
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

<?php
// Close the database connection
mysqli_close($con);
?>