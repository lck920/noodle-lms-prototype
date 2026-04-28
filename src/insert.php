<?php
if (isset($_POST['submitBtn'])) {
    include("conn.php");

    $email = mysqli_real_escape_string($con, $_POST['email']);
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $retype = mysqli_real_escape_string($con, $_POST['confirm_password']);
    $role = mysqli_real_escape_string($con, $_POST['role']);  // Role selection (admin, student, lecturer)

    // check if password match
    if ($password !== $retype) {
        echo "<script>alert('Passwords do not match.');window.location.href='signup.php';</script>";
        exit();
    }

    // generate user id
    $userID = uniqid('user', true);

    // query to add the new user with their role
    $sql = "INSERT INTO user (name, password, email, role)
            VALUES ('$name', '$password', '$email', '$role')";

    // handle query if error
    if (!mysqli_query($con, $sql)) {
        die('Error: ' . mysqli_error($con));
    } else {
        echo '<script>alert("New account has been created!");window.location.href = "admin.php";</script>';
    }

    // close the connection
    mysqli_close($con);
} else {
    echo "<script>alert('Please fill in the required fields.');window.location.href='create_account.php';</script>";
}
?>