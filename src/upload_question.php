<?php
session_start();
include("conn.php");

// check if the user is a lecturer
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'lecturer') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $courseID = mysqli_real_escape_string($con, $_POST['courseID']);
    $examType = mysqli_real_escape_string($con, $_POST['examType']);
    $examDate = mysqli_real_escape_string($con, $_POST['date']);
    $questions = $_POST['questions']; // array of question

    // insert exam details into the exam table
    $query = "INSERT INTO exam (courseID, examType, date) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "iss", $courseID, $examType, $examDate);

    if (mysqli_stmt_execute($stmt)) {
        $examID = mysqli_insert_id($con); // get last exam id

        // insert each question into the exam_questions table
        $questionsQuery = "INSERT INTO exam_questions (examID, questions) VALUES (?, ?)";
        $stmt = mysqli_prepare($con, $questionsQuery);
        foreach ($questions as $question) {
            mysqli_stmt_bind_param($stmt, "is", $examID, $question);
            if (!mysqli_stmt_execute($stmt)) {
                echo "<script>alert('Error uploading question: " . mysqli_error($con) . "');</script>";
                exit();
            }
        }
        echo "<script>alert('Exam/Quiz questions uploaded successfully!'); window.location.href='upload_question.php';</script>";
    } else {
        echo "<script>alert('Error uploading exam: " . mysqli_error($con) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Questions | University Online Learning System</title>
    <link rel="stylesheet" href="css/upload_question.css">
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
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="upload-question-container">
        <div class="upload-question-box">
            <h2>Upload Questions</h2>
            <form action="upload_question.php" method="POST">
                <label for="courseID">Select Course:</label>
                <select name="courseID" required>
                    <option value="" disabled selected>Select a course</option>
                    <?php
                    // Fetch all courses from the database
                    $sql = "SELECT courseID, courseName FROM course";
                    $result = mysqli_query($con, $sql);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='{$row['courseID']}'>{$row['courseName']}</option>";
                    }
                    ?>
                </select>

                <label for="examType">Exam Type:</label>
                <select name="examType" required>
                    <option value="quiz">Quiz</option>
                    <option value="exam">Exam</option>
                </select>

                <label for="date">Date:</label>
                <input type="date" name="date" required>

                <label for="questions">Questions:</label>
                <div id="questionContainer">
                    <div class="question-box">
                        <textarea name="questions[]" rows="3" placeholder="Enter question here" required></textarea>
                    </div>
                </div>

                <button type="button" onclick="addQuestion()">Add Another Question</button><br><br>

                <button type="submit" name="submit">Upload</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; University Online Learning System</p>
    </footer>

    <script>
        // Function to add more question input boxes
        function addQuestion() {
            const questionContainer = document.getElementById("questionContainer");
            const newQuestionDiv = document.createElement("div");
            newQuestionDiv.classList.add("question-box");

            newQuestionDiv.innerHTML = `<textarea name="questions[]" rows="3" placeholder="Enter another question" required></textarea>`;
            questionContainer.appendChild(newQuestionDiv);
        }
    </script>
</body>

</html>