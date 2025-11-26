<?php
session_start();
include '../includes/db.php';

if ($_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT r.*, p.name AS pet_name, p.photo
        FROM adoption_requests r
        JOIN pets p ON r.pet_id = p.pet_id
        WHERE r.user_id = $user_id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head><title>My Requests</title></head>
<body>

<h1>My Adoption Requests</h1>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<div style="border:1px solid #ccc; margin-bottom:15px; padding:10px;">
    <img src="../uploads/<?= $row['photo'] ?>" width="100"><br>
    <h3><?= $row['pet_name'] ?></h3>
    <p>Status: <strong><?= $row['status'] ?></strong></p>
    <p>Message: <?= $row['message'] ?></p>
    <p>Date: <?= $row['request_date'] ?></p>
</div>
<?php } ?>

</body>
</html>
