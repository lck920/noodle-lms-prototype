<?php
session_start();

$login_successful = false;

if (isset($_POST['loginBtn'])) {
    include("conn.php");

    $email = mysqli_real_escape_string($con, $_POST['email']);  
    $password = mysqli_real_escape_string($con, $_POST['password']);  

    // check if user exist
    $user_sql = "SELECT * FROM user WHERE email='$email' AND password='$password'";
    $user_result = mysqli_query($con, $user_sql);

    if (mysqli_num_rows($user_result) == 1) {
        $user_row = mysqli_fetch_assoc($user_result);

        $_SESSION['userID'] = $user_row['userID'];
        $_SESSION['username'] = $user_row['name'];
        $_SESSION['role'] = $user_row['role']; // role can be 'admin', 'lecturer', 'student'

        $login_successful = true;

        // redirect based on user role 
        if ($user_row['role'] == 'admin') {
            header("Location: admin.php");
        } elseif ($user_row['role'] == 'lecturer') {
            header("Location: lecturer.php");
        } elseif ($user_row['role'] == 'student') {
            header("Location: student.php");
        }
        exit();
    } else {
        // show error if invalid details are inputted
        $error = "Invalid email or password.";
        echo "<p style='color:red;'>$error</p>";
    }

    // close the database connection
    mysqli_close($con);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page | DLLM</title>
    <link rel="stylesheet" href="css/login.css">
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

    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <img src="images/logo.png" alt="Logo" class="logo">
            </div>
            <form action="login.php" method="POST">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required placeholder="Enter Email"> 

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required placeholder="Enter Password">

                <button type="submit" name="loginBtn">Login</button>

                <div class="forgot_password">
                    <a href="forgot_password.php">Forgot password?</a>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; University Online Learning System BY DLLM Tech</p>
    </footer>

</body>

</html>