<?php
session_start();
include '../includes/db.php';

$pet_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$sql = "INSERT INTO adoption_requests (user_id, pet_id, status)
        VALUES ($user_id, $pet_id, 'pending')";
mysqli_query($conn, $sql);

header("Location: my_requests.php");
exit();
?>
