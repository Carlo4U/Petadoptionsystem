<?php
session_start();
include '../includes/db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT * FROM pets";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Pets</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: #fff;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }

        .add-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 20px;
            transition: background 0.3s;
        }

        .add-button:hover {
            background-color: #45a049;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background-color: #3498db;
            color: white;
            font-weight: 600;
            border-radius: 5px;
        }

        tr {
            background-color: #ffffff;
            transition: background 0.3s;
        }

        tr:hover {
            background-color: #f1f5f8;
        }

        td img {
            border-radius: 8px;
        }

        .actions a {
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
            margin: 0 5px;
            transition: color 0.2s;
        }

        .actions a:hover {
            color: #2c3e50;
        }

        @media (max-width: 768px) {
            th, td {
                padding: 8px;
                font-size: 14px;
            }

            .add-button {
                padding: 8px 15px;
                font-size: 14px;
            }

            td img {
                width: 60px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Manage Pets</h1>
    <a href="add_pet.php" class="add-button">➕ Add New Pet</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Photo</th>
            <th>Name</th>
            <th>Type</th>
            <th>Gender</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['pet_id'] ?></td>
                <td><img src="../uploads/<?= $row['photo'] ?>" width="80" alt="<?= $row['name'] ?>"></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['type'] ?></td>
                <td><?= $row['gender'] ?></td>
                <td><?= $row['status'] ?></td>
                <td class="actions">
                    <a href="edit_pet.php?id=<?= $row['pet_id'] ?>">Edit</a> |
                    <a href="delete_pet.php?id=<?= $row['pet_id'] ?>" onclick="return confirm('Delete this pet?');">Delete</a>
                </td>
            </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>

