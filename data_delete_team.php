<?php
include "autenticacion.php";
include "cabecera.php";
include "config.php";


$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$id = $_POST["id"];

echo "<div class='container mt-4'>";
echo "<h2>Deleting Team...</h2>";

$stmt = $conn->prepare("DELETE FROM league_teams WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "<p class='text-success'>Team with ID <strong>$id</strong> deleted successfully.</p>";
    } else {
        echo "<p class='text-warning'>No team found with ID $id.</p>";
    }
} else {
    echo "<p class='text-danger'>Error deleting team: " . $stmt->error . "</p>";
}

$stmt->close();
$conn->close();

echo "</div>";
?>
