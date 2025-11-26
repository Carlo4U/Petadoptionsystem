<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];


$sql = "SELECT r.*, p.name, p.photo
        FROM adoption_requests r
        JOIN pets p ON r.pet_id = p.pet_id
        WHERE r.user_id = $user_id";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Adoption Requests</title>
    <link rel="stylesheet" href="css/requests.css">
</head>
<body>

<h1 class="title">My Adoption Requests</h1>

<div class="table-wrapper">
<table class="request-table">
    <tr>
        <th>Pet Image</th>
        <th>Pet Name</th>
        <th>Message</th>
        <th>Status</th>
        <th>Date</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td>
                <img src="../uploads/<?php echo $row['photo']; ?>" class="pet-img">
            </td>

            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['message']; ?></td>

            <td>
                <span class="status <?php echo strtolower($row['status']); ?>">
                    <?php echo ucfirst($row['status']); ?>
                </span>
            </td>

            <td><?php echo $row['date']; ?></td>
        </tr>
    <?php } ?>

</table>
</div>

<div class="actions">
    <a href="dashboard.php" class="btn">Back to Dashboard</a>
</div>

</body>
</html>

