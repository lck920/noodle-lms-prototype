<?php
session_start();
include("conn.php");

// Ensure only students can access this page
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

// Fetch all available exams from the database
$query = "SELECT e.examID, e.examType, e.date, c.courseName 
          FROM exam e
          JOIN course c ON e.courseID = c.courseID";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Quiz/Exam | DLLM</title>
    <link rel="stylesheet" href="css/view_quiz_exam.css">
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
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>
</header>

<div class="exam-list-container">
    <h2>Available Exams/Quizzes</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['courseName']; ?></td>
                        <td><?php echo ucfirst($row['examType']); ?></td>
                        <td><?php echo date('d-m-Y', strtotime($row['date'])); ?></td>
                        <td><a href="take_quiz_exam.php?examID=<?php echo $row['examID']; ?>">Take Exam</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No available exams or quizzes at the moment.</p>
    <?php endif; ?>
</div>

<footer>
    <p>&copy; University Online Learning System</p>
</footer>

</body>
</html>
