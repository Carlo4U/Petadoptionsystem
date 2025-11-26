<?php
session_start();
?>

<!DOCTYPE html>
    <link rel="stylesheet" href="css/index.css">
<html>
<head>
    <title>Pet Adoption Center</title>
</head>
<body>
<div class="video-background">
    <video autoplay muted loop playsinline>
        <source src="uploads/dogvid.mp4" type="video/mp4">
    </video>
<div class="container">
    <div class="header">
        <h1 class="header-title">Wonder Pets</h1>
    </div>
    <div class="content">
    <h2>Welcome to the Pet Adoption Center</h2>
        <p>"At the Pet Adoption Center, we believe every animal deserves a loving home and every person deserves the joy of unconditional companionship. Here, tails wag, whiskers twitch, and hearts connect as we bring together pets in need and families ready to give them a second chance. Every adoption is a story of hope, love, and new beginnings—a place where bonds are made, lives are changed, and happiness is shared."</p>
    <button class="btn" type="submit" name="getstarted"><a href="login.php" class="link" >Get Bark</a></button>
    </div>
    </div>
</div>

<?php 

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        echo '<a href="admin/dashboard.php">Go to Admin Dashboard</a>';
    } else {
        echo '<a href="user/dashboard.php">Go to User Dashboard</a>';
    }
} else {
  
}
?>

</body>
</html>
