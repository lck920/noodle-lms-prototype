<?php
session_start();
include("conn.php");

// Ensure only students can access this page
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

// Fetch all courses from the database
$query = "SELECT * FROM course";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Courses | DLLM</title>
    <link rel="stylesheet" href="css/view_courses.css">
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

<div class="courses-container">
    <h2>Available Courses</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Course Name</th>
                    <th>Description</th>
                    <th>Credit Hours</th>
                    <th>Level</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['courseName']; ?></td>
                        <td><?php echo $row['courseDescription']; ?></td>
                        <td><?php echo $row['creditHour']; ?></td>
                        <td><?php echo ucfirst($row['courseLevel']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No courses available at the moment.</p>
    <?php endif; ?>
</div>

<footer>
    <p>&copy; University Online Learning System</p>
</footer>

</body>
</html>
