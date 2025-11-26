<?php
include '../includes/db.php';

$id = $_GET['id'];

$sql = "UPDATE adoption_requests SET status='Rejected' WHERE request_id=$id";
mysqli_query($conn, $sql);

header("Location: request.php");
?>
