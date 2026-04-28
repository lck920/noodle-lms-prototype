<?php
session_start();
include("conn.php");

// Ensure only students can access this page
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$studentID = $_SESSION['userID'];

// Fetch both exam/quiz grades and assignment grades for the student
$query = "
    SELECT 'Exam' AS type, e.examType AS category, e.date, c.courseName, q.questions AS task, eg.grade, eg.comments
    FROM exam_grades eg
    JOIN exam e ON eg.examID = e.examID
    JOIN course c ON e.courseID = c.courseID
    JOIN exam_questions q ON eg.questionID = q.questionID
    WHERE eg.studentID = '$studentID'
    
    UNION ALL
    
    SELECT 'Assignment' AS type, 'Assignment' AS category, s.submissionDate AS date, c.courseName, a.assignmentDescription AS task, s.grade, s.comments
    FROM submitted_assignments s
    JOIN assignment a ON s.assignmentID = a.assignmentID
    JOIN course c ON a.courseID = c.courseID
    WHERE s.studentID = '$studentID'
    
    ORDER BY date DESC
";

$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Grades | DLLM</title>
    <link rel="stylesheet" href="css/view_grades.css">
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

<div class="grades-container">
    <h2>Your Grades</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Type</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Task</th>
                    <th>Grade</th>
                    <th>Comments</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['courseName']; ?></td>
                        <td><?php echo $row['type']; ?></td>
                        <td><?php echo $row['category']; ?></td>
                        <td><?php echo date('d-m-Y', strtotime($row['date'])); ?></td>
                        <td><?php echo $row['task']; ?></td>
                        <td><?php echo $row['grade']; ?></td>
                        <td><?php echo $row['comments']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>You have no graded submissions yet.</p>
    <?php endif; ?>
</div>

<footer>
    <p>&copy; University Online Learning System</p>
</footer>

</body>
</html>
