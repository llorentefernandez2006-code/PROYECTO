<?php
include "autenticacion.php";
include "cabecera.php";
include "config.php";


$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$id = $_POST["id"];
$stadium = $_POST["stadium"];
$budget = $_POST["budget"];

echo "<div class='container mt-4'>";
echo "<h2>Updating Team...</h2>";

$stmt = $conn->prepare(
    "UPDATE league_teams 
     SET stadium = ?, budget = ?
     WHERE id = ?"
);

if (!$stmt) {
    die("<p class='text-danger'>Prepare failed: " . $conn->error . "</p>");
}

$stmt->bind_param("sdi", $stadium, $budget, $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "<p class='text-success'>Team with ID <strong>$id</strong> updated successfully.</p>";
    } else {
        echo "<p class='text-warning'>No changes made. The ID may not exist.</p>";
    }
} else {
    echo "<p class='text-danger'>Error updating team: " . $stmt->error . "</p>";
}

$stmt->close();
$conn->close();

echo "</div>";
?>
