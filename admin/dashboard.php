<?php
session_start();

// Protect Admin Dashboard
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/admin.css">
    <title>Admin Dashboard</title>

    <style>
        /* Highlight active nav link */
        .nav-links li a.active {
            color: #d4af37;
            font-weight: bold;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">Admin Dashboard</div>

    <ul class="nav-links" id="navMenu">
        <li><a href="pets.php" class="<?= basename($_SERVER['PHP_SELF']) == 'pets.php' ? 'active' : '' ?>">Manage Pets</a></li>
        <li><a href="request.php" class="<?= basename($_SERVER['PHP_SELF']) == 'request.php' ? 'active' : '' ?>">View Requests</a></li>
    </ul>

    <a href="../logout.php" class="btn">Logout</a>

    <div class="hamburger" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>
</nav>

<div class="dashboard-content">
    <h1>Welcome Admin</h1>
    <p>Select an option in the navigation bar to manage pets or review adoption requests.</p>
</div>

</body>
</html>
