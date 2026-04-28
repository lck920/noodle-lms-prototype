<?php
session_start();
include("conn.php");

// make sure that user is logged in and  role is set in the session
if (!isset($_SESSION['userID']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

// Get the logged-in user ID
$userID = $_SESSION['userID'];
$role = $_SESSION['role']; 

// Fetch all messages sent to the current user
$sql = "SELECT m.messageID, u.name AS sender, m.messageContent, m.date, m.time 
        FROM message m
        JOIN user u ON m.fromID = u.userID
        WHERE m.toID = '$userID' 
        ORDER BY m.date DESC, m.time DESC";

$result = mysqli_query($con, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inbox | DLLM</title>
    <link rel="stylesheet" href="css/inbox.css">
</head>
<body>

<header>
        <div class="header-container">
            <div class="logo">
                <h1>University Online Learning System</h1>
            </div>
            <nav>
                <ul>
                    <li>
                        <a href="
                            <?php 
                                if ($role == 'student') {
                                    echo 'student.php';
                                } elseif ($role == 'lecturer') {
                                    echo 'lecturer.php';
                                } elseif ($role == 'admin') {
                                    echo 'admin.php';
                                } else {
                                    echo 'login.php'; 
                                }
                            ?>
                        ">Home</a>
                    </li>
                    <li><a href="send_message.php">Send Message</a></li>
                    <li><a href="inbox.php">Inbox</a></li>
                    <li><a href="change_password.php">Change Password</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

<div class="inbox-container">
    <h2>Inbox</h2>
    <table>
        <thead>
            <tr>
                <th>From</th>
                <th>Message</th>
                <th>Date</th>
                <th>Time</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['sender'] . "</td>";
                    echo "<td>" . substr($row['messageContent'], 0, 50) . "...</td>"; // Show a snippet of the message
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>" . $row['time'] . "</td>";
                    echo "<td><a href='message_details.php?messageID=" . $row['messageID'] . "' class='action-link'>Read Message</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No messages found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<footer>
    <p>&copy; University Online Learning System BY DLLM Tech</p>
</footer>

</body>
</html>


<?php
// Close the database connection
mysqli_close($con);
?>