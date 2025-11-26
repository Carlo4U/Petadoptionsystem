<?php
session_start();
include '../includes/db.php';

if ($_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT * FROM pets WHERE status='Available'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Pets</title>
    <link rel="stylesheet" href="css/viewpets.css">


</head>
<body>

<!-- NAV -->
<nav class="navbar">
    <div class="logo">Wonder Pets</div>

    <ul class="nav-links" id="navMenu">
        <li><a href="dashboard.php">Home</a></li>
        <li><a href="view_pets.php">View Pet</a></li>
        <li><a href="my_requests.php">My Pet</a></li>
        <a href="view_pets.php" class="nav-btn">Adopt Now</a>
    </ul>

    <a href="../logout.php" class="btn">Logout</a>
</nav>


<h1 class="title">Available Pets</h1>

<div class="pets-container">

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <div class="pet-card">
        <img src="../uploads/<?= $row['photo'] ?>" alt="Pet Photo">

        <div class="pet-info">
            <h3><?= $row['name'] ?></h3>
            <p><?= $row['breed'] ?></p>

            <button 
                class="view-btn"
                data-name="<?= htmlspecialchars($row['name'], ENT_QUOTES) ?>"
                data-breed="<?= htmlspecialchars($row['breed'], ENT_QUOTES) ?>"
                data-status="<?= htmlspecialchars($row['status'], ENT_QUOTES) ?>"
                data-photo="../uploads/<?= rawurlencode($row['photo']) ?>"
                data-id="<?= (int)$row['pet_id'] ?>"
            >
            View Details
            </button>

            <a href="adopt.php?id=<?= $row['pet_id'] ?>" class="adopt-btn">Adopt</a>
        </div>
    </div>

<?php } ?>
</div>


<!-- ---------------- MODAL HTML ---------------- -->
<div id="petModal" class="modal" aria-hidden="true">
  <div class="modal-box">
    <button class="modal-close" id="modalClose">&times;</button>

    <img id="modalPhoto" class="modal-photo" src="" alt="Pet Photo">

    <h2 id="modalName" class="modal-title"></h2>

    <p><strong>Breed:</strong> <span id="modalBreed"></span></p>
    <p><strong>Status:</strong> <span id="modalStatus"></span></p>

    <a id="modalAdoptBtn" class="adopt-btn" href="#">Adopt Now</a>
  </div>
</div>

<!-- ---------------- MODAL JS ---------------- -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const modal = document.getElementById("petModal");
    const modalPhoto = document.getElementById("modalPhoto");
    const modalName = document.getElementById("modalName");
    const modalBreed = document.getElementById("modalBreed");
    const modalStatus = document.getElementById("modalStatus");
    const modalAdoptBtn = document.getElementById("modalAdoptBtn");
    const modalClose = document.getElementById("modalClose");

    document.querySelectorAll(".view-btn").forEach(btn => {
        btn.addEventListener("click", () => {
            modalName.textContent = btn.dataset.name;
            modalBreed.textContent = btn.dataset.breed;
            modalStatus.textContent = btn.dataset.status;
            modalPhoto.src = btn.dataset.photo;
            modalAdoptBtn.href = "adopt.php?id=" + btn.dataset.id;

            modal.classList.add("show");
        });
    });

    modalClose.addEventListener("click", () => modal.classList.remove("show"));

    modal.addEventListener("click", (e) => {
        if (e.target === modal) modal.classList.remove("show");
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") modal.classList.remove("show");
    });

});
</script>

</body>
</html>
