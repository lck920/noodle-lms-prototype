<?php
session_start();
include("conn.php"); // Include your database connection

// Fetch all schedules from the 'schedule' table
$schedule_sql = "SELECT schedule.scheduleID, schedule.date, schedule.time, course.courseName
                 FROM schedule
                 LEFT JOIN course ON schedule.courseID = course.courseID";
$schedule_result = mysqli_query($con, $schedule_sql);

// Check if a delete request has been sent
if (isset($_GET['delete'])) {
    $scheduleID = $_GET['delete'];

    // Perform delete operation
    $delete_sql = "DELETE FROM schedule WHERE scheduleID='$scheduleID'";
    if (mysqli_query($con, $delete_sql)) {
        echo "<script>alert('Schedule deleted successfully!');window.location.href='manage_schedule.php';</script>";
    } else {
        echo "Error deleting schedule: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Schedules | DLLM</title>
    <link rel="stylesheet" href="css/manage_schedule.css">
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

    <div class="schedule-management-container">
        <h2>Manage Schedules</h2>
        <table>
            <thead>
                <tr>
                    <th>Schedule ID</th>
                    <th>Course Name</th>
                    <th>Schedule Date</th>
                    <th>Schedule Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Loop through the schedule data and display in the table
                if (mysqli_num_rows($schedule_result) > 0) {
                    while ($row = mysqli_fetch_assoc($schedule_result)) {
                        echo "<tr>";
                        echo "<td>" . $row['scheduleID'] . "</td>";
                        echo "<td>" . ($row['courseName'] ? $row['courseName'] : 'Unassigned') . "</td>";
                        echo "<td>" . $row['date'] . "</td>";
                        echo "<td>" . $row['time'] . "</td>";
                        echo "<td>
                            <a href='edit_schedule.php?scheduleID=" . $row['scheduleID'] . "'>Edit</a> |
                            <a href='manage_schedule.php?delete=" . $row['scheduleID'] . "' onclick='return confirm(\"Are you sure you want to delete this schedule?\")'>Delete</a>
                            </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No schedules found.</td></tr>";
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