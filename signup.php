<?php
include 'includes/db.php';
session_start();

if (isset($_POST['signup'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password_raw = $_POST['password'];

    // Hash password
    $password = password_hash($password_raw, PASSWORD_DEFAULT);

    // Check if email already exists
    $check_sql = "SELECT id FROM users WHERE email = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "s", $email);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);

    if (mysqli_stmt_num_rows($check_stmt) > 0) {
        $error = "Email already exists. Please try another.";
    } else {

        // Insert new user
        $insert_sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')";
        $insert_stmt = mysqli_prepare($conn, $insert_sql);
        mysqli_stmt_bind_param($insert_stmt, "sss", $name, $email, $password);

        if (mysqli_stmt_execute($insert_stmt)) {
            header("Location: login.php?signup=success");
            exit();
        } else {
            $error = "Something went wrong. Try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/signup.css">
    <title>Sign Up</title>
</head>
<body>

<div class="container">


<div class="left">
    <div class="logo">
        <img src="uploads/paw2.png" alt="Logo">
        <span>Wonder Pets</span>
    </div>
    <div>
        <p>Hello friend!</p>
        <h2>Create an account and join our caring community</h2>
    </div>
</div>


<div class="right">
<h1>Sign Up</h1>
<p class="description">Become part of the Wonder Pets family. 🐾</p>

<?php if (isset($error)) { ?>
    <p class="error-message"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

    <label>Full Name</label>
    <input type="text" name="name" placeholder="Enter your Name" required>

    <label>Email</label>
    <input type="email" name="email" placeholder="Enter your Email" required>

    <label>Password</label>
    <input type="password" name="password" placeholder="********" required>

    <div class="button-container">
        <button type="submit" name="signup" class="btn">Create Account</button>
    </div>
</form>

<p class="footer-text">Already have an account? <a href="login.php">Login</a></p>

</div>
</div>

</body>
</html>
