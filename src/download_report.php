<?php
session_start();
include("conn.php");

// ensure only admin can access
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// get grades query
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

// set header
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=report.csv');

// create a file pointer
$output = fopen('php://output', 'w');

// output the heading
fputcsv($output, array('Student Name', 'Course', 'Type', 'Category', 'Date', 'Task', 'Grade', 'Comments'));

// output the rows
while ($row = mysqli_fetch_assoc($result)) {
    // Convert the date to the desired format
    $row['date'] = date('d-m-Y', strtotime($row['date']));
    fputcsv($output, $row);
}

// close output stream
fclose($output);
exit();
?>
