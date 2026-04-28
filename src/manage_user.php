<?php
session_start();
include("conn.php"); // Include your database connection file

// Fetch all users from the 'user' table
$user_sql = "SELECT * FROM user";
$user_result = mysqli_query($con, $user_sql);

// Check if a delete request has been sent
if (isset($_GET['delete'])) {
    $userID = $_GET['delete'];

    // Perform delete operation
    $delete_sql = "DELETE FROM user WHERE userID='$userID'";
    if (mysqli_query($con, $delete_sql)) {
        echo "<script>alert('User deleted successfully!');window.location.href='manage_users.php';</script>";
    } else {
        echo "Error deleting user: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | DLLM</title>
    <link rel="stylesheet" href="css/manage_user.css">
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
        <h2>Manage Users</h2>
        <table>
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Loop through the user data and display in the table
                if (mysqli_num_rows($user_result) > 0) {
                    while ($row = mysqli_fetch_assoc($user_result)) {
                        echo "<tr>";
                        echo "<td>" . $row['userID'] . "</td>";
                        echo "<td>" . $row['name'] . "</td>";
                        echo "<td>" . $row['email'] . "</td>";
                        echo "<td>" . ucfirst($row['role']) . "</td>";
                        echo "<td>
                            <a href='edit_user.php?userID=" . $row['userID'] . "'>Edit</a> |
                            <a href='manage_user.php?delete=" . $row['userID'] . "' onclick='return confirm(\"Are you sure you want to delete this user?\")'>Delete</a>
                            </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No users found.</td></tr>";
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