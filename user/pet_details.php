<?php
session_start();
include '../includes/db.php';

// Check if 'id' is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Redirect if no ID is provided
    header("Location: view_pets.php");
    exit();
}

// Sanitize input
$id = intval($_GET['id']); // ensures $id is an integer

// Prepare and execute query safely
$stmt = $conn->prepare("SELECT * FROM pets WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

// Check if pet exists
if ($result->num_rows === 0) {
    echo "<p>Pet not found!</p>";
    exit();
}

$pet = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($pet['name']); ?> - Pet Details</title>
</head>
<body>
    <h2><?php echo htmlspecialchars($pet['name']); ?></h2>
    <img src="../uploads/<?php echo htmlspecialchars($pet['photo']); ?>" width="200" alt="<?php echo htmlspecialchars($pet['name']); ?>">

    <p>Type: <?php echo htmlspecialchars($pet['type']); ?></p>
    <p>Breed: <?php echo htmlspecialchars($pet['breed']); ?></p>
    <p>Age: <?php echo htmlspecialchars($pet['age']); ?></p>
    <p>Description: <?php echo htmlspecialchars($pet['description']); ?></p>

    <a href="request_adoption.php?id=<?php echo $pet['id']; ?>">Request Adoption</a>
</body>
</html>
