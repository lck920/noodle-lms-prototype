<?php
if (isset($_POST['resetBtn'])) {
    include("conn.php");

    // Get and sanitize the inputs
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $old_password = mysqli_real_escape_string($con, $_POST['old_password']);
    $new_password = mysqli_real_escape_string($con, $_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($con, $_POST['confirm_password']);

    // Check if new password and confirm password match
    if ($new_password !== $confirm_password) {
        echo "<script>alert('New passwords do not match.');window.location.href='forgot_password.php';</script>";
        exit();
    }

    // Check if the user exists in the 'user' table with the given email and old password
    $user_sql = "SELECT * FROM user WHERE email='$email' AND password='$old_password'";
    $user_result = mysqli_query($con, $user_sql);

    if (mysqli_num_rows($user_result) == 1) {
        // If user exists, update the password
        $update_sql = "UPDATE user SET password='$new_password' WHERE email='$email'";
        if (mysqli_query($con, $update_sql)) {
            echo "<script>alert('Password reset successful!');window.location.href='login.php';</script>";
        } else {
            echo "<script>alert('Error updating password. Please try again later.');</script>";
        }
    } else {
        // If credentials don't match
        echo "<script>alert('Invalid email or old password.');window.location.href='forgot_password.php';</script>";
    }

    // Close the database connection
    mysqli_close($con);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | DLLM</title>
    <link rel="stylesheet" href="css/forgot_password.css">
</head>
<body>
<header>
        <div class="header-container">
            <div class="logo">
                <h1>University Online Learning System</h1>
            </div>
            <nav>
                <ul>
                </ul>
            </nav>
        </div>
    </header>

    <div class="forgot-password-container">
        <div class="forgot-password-box">
            <h2>Reset Password</h2>
            <form action="forgot_password.php" method="POST">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required placeholder="Enter email">

                <label for="old_password">Old Password:</label>
                <input type="password" id="old_password" name="old_password" required placeholder="Enter old password">

                <label for="new_password">New Password:</label>
                <input type="password" id="new_password" name="new_password" required placeholder="Enter new password">

                <label for="confirm_password">Confirm New Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required placeholder="Re-enter new password">

                <button type="submit" name="resetBtn">Reset Password</button>
            </form>
            <p class="back-to-login"><a href="login.php">Back to Login</a></p>
        </div>
    </div>

    <footer>
        <p>&copy; University Online Learning System BY DLLM Tech</p>
    </footer>

</body>
</html>