<?php
session_start();

if ($_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wonder Pets</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">Wonder Pets</div>

    <ul class="nav-links" id="navMenu">
        <!-- Backup
        <li><a href="view_pets.php">View All Pets</a></li>
        <li><a href="my_requests.php">View Request</a></li>
        <li><a href="request_adoption.php">View Updates</a></li> -->
        <li><a href="dashboard.php">Home</a></li>
        <li><a href="view_pets.php">View Pet</a></li>
        <li><a href="my_requests.php">My pet</a></li>
        <a href="view_pets.php" class="nav-btn">Adopt Now</a>
    </ul>

    <a href="../logout.php" class="btn">Logout</a>


    <div class="hamburger" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>
</nav>

<section class="hero">
    <div class="left">
        <p class="section-label">ABOUT US</p>
        <h1>Bring home<br>a new best<br>friend by<br>adopting</h1>
        <p class="desc">
            Adopt a furry companion and add them to your family 
            as your new best friend!
        </p>

        <div class="btn-group">
            <a href="#" class="btn-primary">Adopt now</a>
            <a href="#" class="btn-secondary">Donate</a>
        </div>
    </div>

    <div class="right">
        <div class="card">
            <img src="../uploads/rabit.jpg" alt="Pet" class="card-img">

            <div class="overlay">
                <p class="label">OUR PROGRAM</p>
                <h2>From abandoned<br>to adored:<br>The journey of<br>a homeless pet</h2>

                <div class="play-section">
                    <button class="play-btn">▶</button>
                    <span>Watch how our<br>program works</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="adopt-info">
    <div class="adopt-box">
        <h2>Why Adopt a Pet?</h2>
        <p>
            Every year, thousands of loving animals wait for a second chance. 
            By adopting, you’re not only giving a homeless pet a forever home —
            you’re also opening your heart to a loyal companion who will bring
            joy, love, and purpose into your life.
        </p>

        <div class="adopt-stats">
            <div class="stat">
                <h3>500+</h3>
                <span>Pets Rescued</span>
            </div>

            <div class="stat">
                <h3>250+</h3>
                <span>Successful Adoptions</span>
            </div>

            <div class="stat">
                <h3>50+</h3>
                <span>Active Volunteers</span>
            </div>
        </div>

        <a href="view_pets.php" class="adopt-btn">Meet Our Pets</a>
    </div>
</section>

<script src="javascript/dash-script.js"></script>
</body>
</html>
