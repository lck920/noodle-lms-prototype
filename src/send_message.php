<?php
session_start();
include("conn.php"); // Include your database connection

// Ensure the user is logged in and the role is set in the session
if (!isset($_SESSION['userID']) || !isset($_SESSION['role'])) {
    // If not logged in or role is not defined, redirect to the login page
    header("Location: login.php");
    exit();
}

// Get the logged-in user ID and role from session
$userID = $_SESSION['userID'];
$userRole = $_SESSION['role']; // Assuming role is stored in the session (student, lecturer, admin)


// Fetch all users for the "To" dropdown
$user_sql = "SELECT userID, name FROM user";
$user_result = mysqli_query($con, $user_sql);

// Handle message form submission
if (isset($_POST['sendBtn'])) {
    $fromID = $userID; // Sender is the logged-in user
    $toID = mysqli_real_escape_string($con, $_POST['toID']);
    $messageContent = mysqli_real_escape_string($con, $_POST['messageContent']);
    $date = date('Y-m-d');
    $time = date('H:i:s');

    // Insert the message into the message table
    $sql = "INSERT INTO message (fromID, toID, messageContent, date, time) 
            VALUES ('$fromID', '$toID', '$messageContent', '$date', '$time')";

    if (mysqli_query($con, $sql)) {
        // Redirect based on user role
        if ($userRole == 'student') {
            header("Location: student.php");
        } elseif ($userRole == 'lecturer') {
            header("Location: lecturer.php");
        } elseif ($userRole == 'admin') {
            header("Location: admin.php");
        }
        exit();
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Message | DLLM</title>
    <link rel="stylesheet" href="css/send_message.css">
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
                                if ($userRole == 'student') {
                                    echo 'student.php';
                                } elseif ($userRole == 'lecturer') {
                                    echo 'lecturer.php';
                                } elseif ($userRole == 'admin') {
                                    echo 'admin.php';
                                } else {
                                    echo 'login.php'; // Fallback in case the role is not set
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

<div class="message-container">
    <h2>Send Message</h2>
    <form action="send_message.php" method="POST">
        <label for="toID">To:</label>
        <select name="toID" id="toID" required>
            <option value="">Select Recipient</option>
            <?php
            while ($row = mysqli_fetch_assoc($user_result)) {
                echo "<option value='{$row['userID']}'>{$row['name']}</option>";
            }
            ?>
        </select>

        <label for="messageContent">Message:</label>
        <textarea name="messageContent" id="messageContent" rows="5" required></textarea>

        <button type="submit" name="sendBtn">Send Message</button>
    </form>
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
