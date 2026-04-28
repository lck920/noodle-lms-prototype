<?php
session_start();
include("conn.php");

// Ensure only admins can access this page
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all students' performance data (exams, quizzes, assignments)
$query = "
    SELECT u.name AS studentName, c.courseName, 'Exam' AS type, e.examType AS category, e.date, q.questions AS task, eg.grade, eg.comments
    FROM exam_grades eg
    JOIN exam e ON eg.examID = e.examID
    JOIN course c ON e.courseID = c.courseID
    JOIN exam_questions q ON eg.questionID = q.questionID
    JOIN user u ON eg.studentID = u.userID
    
    UNION ALL
    
    SELECT u.name AS studentName, c.courseName, 'Assignment' AS type, 'Assignment' AS category, s.submissionDate AS date, a.assignmentDescription AS task, s.grade, s.comments
    FROM submitted_assignments s
    JOIN assignment a ON s.assignmentID = a.assignmentID
    JOIN course c ON a.courseID = c.courseID
    JOIN user u ON s.studentID = u.userID
    
    ORDER BY date DESC
";

$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Report | DLLM</title>
    <link rel="stylesheet" href="css/generate_report.css">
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

    <div class="report-container">
    <h2>Generate Report</h2>

    <div class="download-btn-container">
        <form action="download_report.php" method="post">
            <button type="submit" class="download-btn">Download Report</button>
        </form>
    </div>


    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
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
                        <td><?php echo $row['studentName']; ?></td>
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
        <p>No performance data available at the moment.</p>
    <?php endif; ?>
</div>


    <footer>
        <p>&copy; University Online Learning System</p>
    </footer>

</body>

</html>