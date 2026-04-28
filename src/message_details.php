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

// Get messageID from the URL
$messageID = $_GET['messageID'];

// Fetch the message details
$sql = "SELECT m.messageContent, u1.name AS sender, u2.name AS receiver, m.date, m.time 
        FROM message m
        JOIN user u1 ON m.fromID = u1.userID
        JOIN user u2 ON m.toID = u2.userID
        WHERE m.messageID = '$messageID'";

$result = mysqli_query($con, $sql);
$message = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Details | DLLM</title>
    <link rel="stylesheet" href="css/message_details.css">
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
                                    echo 'login.php'; // Fallback if the role is not set correctly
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

<div class="message-details-container">
    <h2>Message Details</h2>
    <p><strong>From:</strong> <?php echo $message['sender']; ?></p>
    <p><strong>To:</strong> <?php echo $message['receiver']; ?></p>
    <p><strong>Date:</strong> <?php echo $message['date']; ?></p>
    <p><strong>Time:</strong> <?php echo $message['time']; ?></p>
    <p><strong>Message:</strong></p>
    <p><?php echo $message['messageContent']; ?></p>

    <a href="inbox.php">Back</a>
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
