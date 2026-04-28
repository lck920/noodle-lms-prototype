<?php
session_start();
include("conn.php");

// Ensure only lecturers can access this page
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'lecturer') {
    header("Location: login.php");
    exit();
}

// Fetch ungraded exam/quiz answers
$query = "SELECT ea.answerID, ea.studentID, ea.examID, ea.questionID, ea.selectedAnswer, u.name AS studentName, e.examType, c.courseName, q.questions 
          FROM exam_answers ea
          JOIN user u ON ea.studentID = u.userID
          JOIN exam e ON ea.examID = e.examID
          JOIN course c ON e.courseID = c.courseID
          JOIN exam_questions q ON ea.questionID = q.questionID
          WHERE ea.answerID NOT IN (SELECT answerID FROM exam_grades)";  // Exclude already graded answers
$result = mysqli_query($con, $query);

// Handle grade submission
if (isset($_POST['submit'])) {
    $answerID = $_POST['answerID'];
    $studentID = $_POST['studentID'];
    $examID = $_POST['examID'];
    $questionID = $_POST['questionID'];
    $lecturerID = $_SESSION['userID'];
    $grade = mysqli_real_escape_string($con, $_POST['grade']);
    $comments = mysqli_real_escape_string($con, $_POST['comments']);

    // Insert the grade and comments into the exam_grades table
    $insertGradeQuery = "INSERT INTO exam_grades (studentID, examID, questionID, lecturerID, grade, comments) 
                         VALUES ('$studentID', '$examID', '$questionID', '$lecturerID', '$grade', '$comments')";
    
    if (mysqli_query($con, $insertGradeQuery)) {
        echo "<script>alert('Grade submitted successfully!'); window.location.href='grade_quiz_exam.php';</script>";
    } else {
        echo "<script>alert('Error submitting grade: " . mysqli_error($con) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grade Exams and Quizzes | DLLM</title>
    <link rel="stylesheet" href="css/grade_quiz_exam.css">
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
    <h2>Grade Submitted Exams/Quizzes</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Exam Type</th>
                    <th>Question</th>
                    <th>Student's Answer</th>
                    <th>Grade</th>
                    <th>Comments</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <form action="grade_quiz_exam.php" method="POST">
                            <td><?php echo $row['studentName']; ?></td>
                            <td><?php echo $row['courseName']; ?></td>
                            <td><?php echo ucfirst($row['examType']); ?></td>
                            <td><?php echo $row['questions']; ?></td>
                            <td><?php echo $row['selectedAnswer']; ?></td>
                            <td><input type="number" step="0.01" name="grade" required></td>
                            <td><textarea name="comments" rows="2" placeholder="Add comments..."></textarea></td>
                            <td>
                                <input type="hidden" name="answerID" value="<?php echo $row['answerID']; ?>">
                                <input type="hidden" name="studentID" value="<?php echo $row['studentID']; ?>">
                                <input type="hidden" name="examID" value="<?php echo $row['examID']; ?>">
                                <input type="hidden" name="questionID" value="<?php echo $row['questionID']; ?>">
                            </td>
                            <button type="submit" name="submit">Submit</button>
                        </form>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No submissions available for grading.</p>
    <?php endif; ?>
</div>

<footer>
    <p>&copy; University Online Learning System</p>
</footer>

</body>
</html>
