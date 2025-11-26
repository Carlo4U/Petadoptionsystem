<?php
session_start();
include '../includes/db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT r.*, u.name AS user_name, p.name AS pet_name, p.photo 
        FROM adoption_requests r
        JOIN users u ON r.user_id = u.id
        JOIN pets p ON r.pet_id = p.pet_id
        ORDER BY r.request_id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Adoption Requests</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f5f7fa;
        margin: 0;
        padding: 20px;
        color: #333;
    }

    h1 {
        text-align: center;
        margin-bottom: 30px;
        color: #2575fc;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    th, td {
        padding: 15px 20px;
        text-align: left;
    }

    th {
        background-color: #2575fc;
        color: #fff;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.9rem;
    }

    tr {
        border-bottom: 1px solid #e0e0e0;
        transition: background 0.3s;
    }

    tr:hover {
        background: #f0f4ff;
    }

    td img {
        border-radius: 8px;
        vertical-align: middle;
        margin-right: 10px;
    }

    a {
        text-decoration: none;
        color: #2575fc;
        font-weight: 500;
        margin-right: 8px;
        transition: color 0.3s;
    }

    a:hover {
        color: #6a11cb;
    }

    @media (max-width: 768px) {
        table, thead, tbody, th, td, tr {
            display: block;
        }

        tr {
            margin-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
        }

        th {
            display: none;
        }

        td {
            display: flex;
            justify-content: space-between;
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
        }

        td::before {
            content: attr(data-label);
            font-weight: 600;
            color: #555;
        }

        td img {
            margin-right: 10px;
        }
    }
</style>
</head>
<body>

<h1>Adoption Requests</h1>

<table>
    <thead>
        <tr>
            <th>Pet</th>
            <th>User</th>
            <th>Message</th>
            <th>Status</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td data-label="Pet"><img src="../uploads/<?= $row['photo'] ?>" width="60"> <?= $row['pet_name'] ?></td>
            <td data-label="User"><?= $row['user_name'] ?></td>
            <td data-label="Message"><?= $row['message'] ?></td>
            <td data-label="Status"><?= $row['status'] ?></td>
            <td data-label="Date"><?= $row['request_date'] ?></td>
            <td data-label="Actions">
                <?php if ($row['status'] == "Pending") { ?>
                    <a href="approve.php?id=<?= $row['request_id'] ?>">Approve</a>
                    <a href="reject.php?id=<?= $row['request_id'] ?>">Reject</a>
                <?php } else { ?>
                    No Action
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>

