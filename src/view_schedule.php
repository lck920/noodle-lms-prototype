<?php
session_start();
include("conn.php"); // Include your database connection

// Ensure only students can access this page
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$studentID = $_SESSION['userID'];

// Fetch the student's courses and related schedules
$query = "
    SELECT c.courseName, s.date, s.time 
    FROM schedule s
    JOIN course c ON s.scheduleID = c.scheduleID
    JOIN user u ON u.userID = '$studentID'
    WHERE u.role = 'student'
";

$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Schedule | DLLM</title>
    <link rel="stylesheet" href="css/view_schedule.css">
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

<div class="schedule-container">
    <h2>Your Schedule</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Date</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['courseName']; ?></td>
                        <td><?php echo date('d-m-Y', strtotime($row['date'])); ?></td>
                        <td><?php echo date('H:i', strtotime($row['time'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No schedule available.</p>
    <?php endif; ?>
</div>

<footer>
    <p>&copy; University Online Learning System</p>
</footer>

</body>
</html>

<?php
// Close the database connection
mysqli_close($con);
?>
