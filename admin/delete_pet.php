<?php
session_start();
include '../includes/db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = intval($_GET['id']); // Make sure the ID is an integer

// Delete related adoption requests first
$deleteRequests = "DELETE FROM adoption_requests WHERE pet_id = $id";
if (!mysqli_query($conn, $deleteRequests)) {
    die("Error deleting adoption requests: " . mysqli_error($conn));
}

// Now delete the pet
$deletePet = "DELETE FROM pets WHERE pet_id = $id";
if (!mysqli_query($conn, $deletePet)) {
    die("Error deleting pet: " . mysqli_error($conn));
}

// Redirect to pets page
header("Location: pets.php");
exit();
?>
