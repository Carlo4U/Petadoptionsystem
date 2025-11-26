<?php
session_start();
include '../includes/db.php';

if ($_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit();
}

$pet_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

if (isset($_POST['send'])) {
    $message = $_POST['message'];

    $sql = "INSERT INTO adoption_requests (user_id, pet_id, message)
            VALUES ($user_id, $pet_id, '$message')";

    mysqli_query($conn, $sql);

    header("Location: my_requests.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Adopt Pet</title>
    <link rel="stylesheet" href="css/adopt.css">
</head>
<body>

<div class="container">
    <h1 class="title">Adoption Request</h1>

    <div class="form-card">
        <form method="POST">
             <label for="owner_name">Your Full Name</label>
            <input type="text" id="owner_name" name="owner_name" placeholder="Enter your name" required>

            <!-- Pet Experience -->
            <label for="experience">Do you have any prior pet experience?</label>
            <textarea id="experience" name="experience" placeholder="Describe your experience with pets" required></textarea>
            <label>Why do you want to adopt this pet?</label>
            <textarea name="message" required></textarea>

            <button type="submit" name="send" class="submit-btn">
                Send Request
            </button>
        </form>
    </div>
</div>

</body>
</html>


