<?php
session_start();
session_destroy(); // Destroy all session data
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout | DLLM</title>
    <link rel="stylesheet" href="css/logout.css">
</head>

<body>

    <header>
        <div class="header-container">
            <div class="logo">
                <h1>University Online Learning System</h1>
            </div>
        </div>
    </header>

    <div class="logout-container">
        <div class="logout-box">
            <h2>Logout</h2>
            <p>You have been logged out successfully.</p>

            <div class="link">
                <a href="login.php">Login</a>
            </div>

            <div class="link">
                <a href="#">Go to Home</a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; University Online Learning System BY DLLM Tech</p>
    </footer>

</body>

</html>