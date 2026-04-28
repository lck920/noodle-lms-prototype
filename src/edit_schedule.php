<?php
session_start();
include("conn.php"); // Include your database connection

// Check if a scheduleID is provided in the URL
if (isset($_GET['scheduleID'])) {
    $scheduleID = $_GET['scheduleID'];

    // Fetch the schedule details
    $schedule_sql = "SELECT * FROM schedule WHERE scheduleID='$scheduleID'";
    $schedule_result = mysqli_query($con, $schedule_sql);
    $schedule = mysqli_fetch_assoc($schedule_result);

    // If the form is submitted
    if (isset($_POST['updateBtn'])) {
        $newDate = mysqli_real_escape_string($con, $_POST['scheduleDate']);
        $newTime = mysqli_real_escape_string($con, $_POST['scheduleTime']);

        // Update the schedule in the database
        $update_sql = "UPDATE schedule SET date='$newDate', time='$newTime' WHERE scheduleID='$scheduleID'";

        if (mysqli_query($con, $update_sql)) {
            echo "<script>alert('Schedule updated successfully!');window.location.href='manage_schedule.php';</script>";
        } else {
            echo "Error updating schedule: " . mysqli_error($con);
        }
    }
} else {
    // If no scheduleID is provided, redirect to manage_schedule.php
    header("Location: manage_schedule.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Schedule | DLLM</title>
    <link rel="stylesheet" href="css/edit_schedule.css">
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

    <div class="edit-schedule-container">
        <div class="edit-schedule-box">
            <h2>Edit Schedule</h2>
            <form action="edit_schedule.php?scheduleID=<?php echo $scheduleID; ?>" method="POST">
                <label for="scheduleDate">Schedule Date:</label>
                <input type="date" id="scheduleDate" name="scheduleDate" value="<?php echo $schedule['date']; ?>" required>

                <label for="scheduleTime">Schedule Time:</label>
                <input type="time" id="scheduleTime" name="scheduleTime" value="<?php echo $schedule['time']; ?>" required>

                <button type="submit" name="updateBtn">Update Schedule</button>
            </form>
        </div>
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