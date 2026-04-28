<?php
session_start();
include("conn.php"); // Include your database connection

// Check if the form is submitted
if (isset($_POST['submitBtn'])) {
    // Get the user's ID from the session (assuming the user is logged in)
    $userID = $_SESSION['userID'];

    // Sanitize and retrieve the form data
    $oldPassword = mysqli_real_escape_string($con, $_POST['old_password']);
    $newPassword = mysqli_real_escape_string($con, $_POST['new_password']);
    $confirmPassword = mysqli_real_escape_string($con, $_POST['confirm_password']);

    // Fetch the user's current password from the database
    $sql = "SELECT password FROM user WHERE userID = '$userID'";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);

    // Verify if the old password matches the current password in the database
    if ($oldPassword === $row['password']) {
        // Check if the new password and confirm password match
        if ($newPassword === $confirmPassword) {
            // Update the user's password in the database
            $updateSql = "UPDATE user SET password = '$newPassword' WHERE userID = '$userID'";
            if (mysqli_query($con, $updateSql)) {
                echo "<script>alert('Password updated successfully!');window.location.href='login.php';</script>";
            } else {
                echo "Error updating password: " . mysqli_error($con);
            }
        } else {
            echo "<script>alert('New password and confirmation do not match.');window.location.href='change_password.php';</script>";
        }
    } else {
        echo "<script>alert('Old password is incorrect.');window.location.href='change_password.php';</script>";
    }

    // Close the connection
    mysqli_close($con);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password | DLLM</title>
    <link rel="stylesheet" href="css/change_password.css">
</head>

<body>

    <header>
        <div class="header-container">
            <div class="logo">
                <h1>University Online Learning System</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="change-password-container">
        <div class="change-password-box">
            <h2>Change Password</h2>
            <form action="change_password.php" method="POST">
                <label for="old_password">Old Password:</label>
                <input type="password" id="old_password" name="old_password" required>

                <label for="new_password">New Password:</label>
                <input type="password" id="new_password" name="new_password" required>

                <label for="confirm_password">Confirm New Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>

                <button type="submit" name="submitBtn">Update Password</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; University Online Learning System BY DLLM Tech</p>
    </footer>

</body>

</html>