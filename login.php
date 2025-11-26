<?php
include 'includes/db.php';
session_start();

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];


    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            
 
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: user/dashboard.php");
            }
            exit();

        } else {
            $error = "Incorrect password.";
        }

    } else {
        $error = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html>
    <link rel="stylesheet" href="css/login.css">
<head>
    <title>Login</title>
</head>
<body>

<div class="container">



<div class="left">
    <div class="logo">
        <img src="uploads/paw2.png" alt="Logo">
    <span>Wonder Pets</span>
    </div>
<div>
<p>Hi there!</p>
<h2>Welcome back. Continue your journey of compassion</h2>
</div>
</div>



<div class="right">
<h1>Login</h1>
<p class="description">Paws up, you’re back! Log in and let the wagging begin. 🐾.</p>

<?php if (isset($error)) { ?>
    <p class="error-message"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">
    <label>Email</label>
    <input type="email" name="email" placeholder="Enter your Email" required>

    <label>Password</label>
    <input type="password" name="password" placeholder="********" required>

    <div class="button-container">
        <button type="submit" name="login" class="btn">Login</button>
    </div>
</form>



<p class="footer-text">or continue with</p>

<p class="footer-text">Already have an account? <a href="signup.php">Signup</a></p>
</div>


</div>

</body>
</html>
