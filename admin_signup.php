<?php
session_start();
include 'includes/db.php';

$error = "";
$success = "";

if (isset($_POST['signup'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $plain_password = $_POST['password'];
    $password = password_hash($plain_password, PASSWORD_DEFAULT);

    // Check if email exists
    $check = mysqli_prepare($conn, "SELECT id FROM admins WHERE email = ?");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    $result = mysqli_stmt_get_result($check);

    if (mysqli_num_rows($result) > 0) {
        $error = "Email is already registered!";
    } else {
        // Insert new admin
        $insert = mysqli_prepare($conn, 
            "INSERT INTO admins (name, email, password) VALUES (?, ?, ?)"
        );
        mysqli_stmt_bind_param($insert, "sss", $name, $email, $password);

        if (mysqli_stmt_execute($insert)) {
            $success = "Admin account created successfully! You may now log in.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Signup</title>
    <link rel="stylesheet" href="css/signup.css">
</head>
<body>

<div class="container">

    <!-- LEFT SIDE -->
    <div class="left">
        <div class="logo">
            <img src="../uploads/paw2.png" alt="Logo">
            <span>Wonder Pets Admin</span>
        </div>

        <p>Hello Admin!</p>
        <h2>Create an account to manage the system and help more pets find homes.</h2>
    </div>

    <!-- RIGHT SIDE -->
    <div class="right">
        <h1>Admin Sign Up</h1>
        <p class="description">Fill in the details below to create your admin account 🐾.</p>

        <?php if (!empty($error)) { ?>
            <p class="error-message"><?= $error ?></p>
        <?php } ?>

        <?php if (!empty($success)) { ?>
            <p class="success-message"><?= $success ?></p>
        <?php } ?>

        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter your name" required>

            <label>Email</label>
            <input type="email" name="email" placeholder="admin@example.com" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="********" required>

            <div class="button-container">
                <button type="submit" name="signup" class="btn">Create Admin</button>
            </div>
        </form>

        <p class="footer-text">
            Already have an account?  
            <a href="admin_login.php">Login</a>
        </p>
    </div>

</div>

</body>
</html>
