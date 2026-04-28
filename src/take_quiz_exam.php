<?php
session_start();
include("conn.php");

// ensure that only students can access this page
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

// check if examID is passed in the URL
if (isset($_GET['examID'])) {
    $examID = $_GET['examID']; // get examID from the URL
} else {
    //   show error if examID is missing
    echo "<script>alert('No exam selected!'); window.location.href='available_exams.php';</script>";
    exit();
}

// get exam questions based on examID
$query = "SELECT * FROM exam_questions WHERE examID = ?";
$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "i", $examID);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// save answer if form is submitted
if (isset($_POST['submitQuiz'])) {
    $studentID = $_SESSION['userID'];

    foreach ($_POST['answers'] as $questionID => $selectedAnswer) {
        $query = "INSERT INTO exam_answers (studentID, examID, questionID, selectedAnswer) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, "iiis", $studentID, $examID, $questionID, $selectedAnswer);
        mysqli_stmt_execute($stmt);
    }

    echo "<script>alert('Quiz/Exam submitted successfully!'); window.location.href='student.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Quiz/Exam</title>
    <link rel="stylesheet" href="css/take_quiz_exam.css">
</head>
<body>

<header>
    <div class="header-container">
        <div class="logo">
            <h1>University Online Learning System</h1>
        </div>
        <nav>
            <ul>
                <li><a href="student_dashboard.php">Home</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>
</header>

<div class="exam-container">
    <div class="exam-box">
        <h2>Take Quiz/Exam</h2>
        <form action="take_quiz_exam.php?examID=<?php echo $examID; ?>" method="POST">
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='question'>";
                echo "<p>{$row['questions']}</p>";
                echo "<textarea name='answers[{$row['questionID']}]' rows='3' required></textarea>";
                echo "</div>";
            }
            ?>
            <button type="submit" name="submitQuiz">Submit Quiz/Exam</button>
        </form>
    </div>
</div>

<footer>
    <p>&copy; University Online Learning System</p>
</footer>

</body>
</html>
