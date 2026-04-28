<?php
session_start();
include("conn.php"); 

// check if userid is provided in url
if (isset($_GET['userID'])) {
    $userID = $_GET['userID'];

    // get current user from user table
    $user_sql = "SELECT * FROM user WHERE userID='$userID'";
    $user_result = mysqli_query($con, $user_sql);

    // if user exists
    if (mysqli_num_rows($user_result) == 1) {
        $user = mysqli_fetch_assoc($user_result); // store user data into $user array
    } else {
        echo "<script>alert('User not found.');window.location.href='manage_users.php';</script>";
        exit();
    }
}

// update user data if form is submitted
if (isset($_POST['updateBtn'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $role = mysqli_real_escape_string($con, $_POST['role']);

    // update user in user table
    $update_sql = "UPDATE user SET name='$name', email='$email', role='$role' WHERE userID='$userID'";

    if (mysqli_query($con, $update_sql)) {
        echo "<script>alert('User updated successfully!');window.location.href='manage_users.php';</script>";
    } else {
        echo "Error updating record: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User | DLLM</title>
    <link rel="stylesheet" href="css/edit_user.css">
</head>

<body>

<header>
        <div class="header-container">
            <div class="logo">
                <h1>University Online Learning System</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="admin.php">Home</a></li>
                    <li><a href="send_message.php">Send Message</a></li>
                    <li><a href="inbox.php">Inbox</a></li>
                    <li><a href="change_password.php">Change Password</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="user-management-container">
        <h2>Edit User</h2>

        <form action="edit_user.php?userID=<?php echo $userID; ?>" method="POST">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?php echo $user['name']; ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo $user['email']; ?>" required>

            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="admin" <?php if ($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                <option value="lecturer" <?php if ($user['role'] == 'lecturer') echo 'selected'; ?>>Lecturer</option>
                <option value="student" <?php if ($user['role'] == 'student') echo 'selected'; ?>>Student</option>
            </select>

            <button type="submit" name="updateBtn">Update User</button>
        </form>
    </div>

    <footer>
        <p>&copy; University Online Learning System BY DLLM Tech</p>
    </footer>

</body>

</html>

<?php
mysqli_close($con);
?>