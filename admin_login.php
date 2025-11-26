<?php
session_start();
include 'includes/db.php';

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check admin table
    $stmt = mysqli_prepare($conn, "SELECT admin_id, name, email, password, role FROM admins WHERE email=?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password'])) {
            // Set admin session
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['role'] = $admin['role']; // 'admin'

            // Redirect to admin dashboard
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "Admin email not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/login.css">
    <title>Admin Login</title>
</head>
<body>

<div class="container">

<div class="left">
    <div class="logo">
        <img src="uploads/paw2.png" alt="Logo">
        <span>Wonder Pets Admin</span>
    </div>
    <div>
        <p>Hi Admin!</p>
        <h2>Welcome back. Manage the Wonder Pets system</h2>
    </div>
</div>

<div class="right">
<h1>Admin Login</h1>
<p class="description">Enter your credentials to access the admin dashboard 🐾.</p>

<?php if (!empty($error)) { ?>
    <p class="error-message"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">
    <label>Email</label>
    <input type="email" name="email" placeholder="Enter your Email" required>

    <label>Password</label>
    <input type="password" name="password" placeholder="********" required>

    <div class="button-container">
        <button type="submit" class="btn">Login</button>
    </div>
</form>

<p class="footer-text">Don't have an account? <a href="admin_signup.php">Sign Up</a></p>
</div>

</div>

</body>
</html>
