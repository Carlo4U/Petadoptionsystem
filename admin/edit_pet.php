<?php
session_start();
include '../includes/db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM pets WHERE pet_id=$id";
$pet = mysqli_fetch_assoc(mysqli_query($conn, $sql));

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $breed = $_POST['breed'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $status = $_POST['status'];
    $description = $_POST['description'];
    
    // If no new photo, keep old
    if (!empty($_FILES['photo']['name'])) {
        $photo = $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], "../uploads/" . $photo);
    } else {
        $photo = $pet['photo'];
    }

    $update = "UPDATE pets SET 
            name='$name', type='$type', breed='$breed', age='$age',
            gender='$gender', status='$status', description='$description',
            photo='$photo'
            WHERE pet_id=$id";

    mysqli_query($conn, $update);

    header("Location: pets.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Pet</title>
<style>
    /* Reset some default styles */
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #333;
    }

    .container {
        background: #fff;
        padding: 30px 40px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        width: 100%;
        max-width: 500px;
    }

    h1 {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"],
    select,
    textarea {
        width: 100%;
        padding: 12px 15px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 1rem;
        transition: border 0.3s, box-shadow 0.3s;
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    select:focus,
    textarea:focus,
    input[type="file"]:focus {
        border-color: #2575fc;
        box-shadow: 0 0 8px rgba(37, 117, 252, 0.3);
        outline: none;
    }

    textarea {
        resize: vertical;
        min-height: 80px;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #2575fc;
        border: none;
        border-radius: 8px;
        color: #fff;
        font-size: 1rem;
        cursor: pointer;
        transition: background 0.3s;
    }

    button:hover {
        background: #6a11cb;
    }

    img {
        display: block;
        margin: 0 auto 15px;
        border-radius: 10px;
    }
</style>
</head>
<body>

<div class="container">
    <h1>Edit Pet</h1>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="name" value="<?= $pet['name'] ?>" placeholder="Pet Name" required>
        <input type="text" name="type" value="<?= $pet['type'] ?>" placeholder="Type" required>
        <input type="text" name="breed" value="<?= $pet['breed'] ?>" placeholder="Breed" required>
        <input type="number" name="age" value="<?= $pet['age'] ?>" placeholder="Age" required>
        <input type="text" name="gender" value="<?= $pet['gender'] ?>" placeholder="Gender" required>

        <select name="status">
            <option value="Available" <?= $pet['status']=="Available"?"selected":"" ?>>Available</option>
            <option value="Adopted" <?= $pet['status']=="Adopted"?"selected":"" ?>>Adopted</option>
        </select>

        <textarea name="description" placeholder="Description"><?= $pet['description'] ?></textarea>

        <img src="../uploads/<?= $pet['photo'] ?>" width="120" alt="Pet Photo">
        <input type="file" name="photo">

        <button type="submit" name="update">Update Pet</button>
    </form>
</div>

</body>
</html>

