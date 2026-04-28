<?php
session_start();
include("conn.php");

// Ensure only lecturers can access this page
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'lecturer') {
    header("Location: login.php");
    exit();
}

// Fetch submitted assignments from the database
$query = "SELECT sa.submissionID, sa.assignmentID, sa.studentID, sa.submittedFile, sa.submissionDescription, sa.submissionDate, sa.submissionTime, 
                 u.name AS studentName, a.assignmentDescription, a.dueDate, c.courseName
          FROM submitted_assignments sa
          JOIN user u ON sa.studentID = u.userID
          JOIN assignment a ON sa.assignmentID = a.assignmentID
          JOIN course c ON a.courseID = c.courseID";
$result = mysqli_query($con, $query);

// Check if the form has been submitted to update the grade and comments
if (isset($_POST['submit'])) {
    $submissionID = $_POST['submissionID'];
    $grade = mysqli_real_escape_string($con, $_POST['grade']);
    $comments = mysqli_real_escape_string($con, $_POST['comments']);

    // Update the grade and comments for the selected submission
    $updateQuery = "UPDATE submitted_assignments
                    SET grade = '$grade', comments = '$comments' 
                    WHERE submissionID = '$submissionID'";
    
    if (mysqli_query($con, $updateQuery)) {
        echo "<script>alert('Grade submitted successfully!'); window.location.href='grade_assignment.php';</script>";
    } else {
        echo "Error updating record: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grade Assignments | DLLM</title>
    <link rel="stylesheet" href="css/grade_assignment.css">
</head>
<body>

<header>
        <div class="header-container">
            <div class="logo">
                <h1>University Online Learning System</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="lecturer.php">Home</a></li>
                    <li><a href="send_message.php">Send Message</a></li>
                    <li><a href="inbox.php">Inbox</a></li>
                    <li><a href="change_password.php">Change Password</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

<div class="grade-list-container">
    <h2>Grade Submitted Assignments</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Assignment Description</th>
                    <th>Submission</th>
                    <th>Submission Date</th>
                    <th>Grade</th>
                    <th>Comments</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <form action="grade_assignment.php" method="POST">
                            <td><?php echo $row['studentName']; ?></td>
                            <td><?php echo $row['courseName']; ?></td>
                            <td><?php echo $row['assignmentDescription']; ?></td>
                            <td><a href="uploads/<?php echo $row['submittedFile']; ?>" target="_blank">View Submission</a></td>
                            <td><?php echo date('d-m-Y', strtotime($row['submissionDate'])) . ' ' . $row['submissionTime']; ?></td>
                            <td><input type="number" step="0.01" name="grade" required></td>
                            <td><textarea name="comments" rows="2" placeholder="Add comments here..."></textarea></td>
                            <td>
                                <input type="hidden" name="submissionID" value="<?php echo $row['submissionID']; ?>">
                            </td>
                            <button type="submit" name="submit">Submit</button>
                        </form>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No assignments available for grading.</p>
    <?php endif; ?>
</div>

<footer>
    <p>&copy; University Online Learning System</p>
</footer>

</body>
</html>
