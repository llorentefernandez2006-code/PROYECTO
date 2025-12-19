<?php
include "autenticacion.php";
include "cabecera.php";
include "config.php";



$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<div class='container mt-4'>";
echo "<h2>Dropping League Teams Table</h2>";

$sql = "DROP TABLE IF EXISTS league_teams";

if (mysqli_query($conn, $sql)) {
    echo "<p class='text-success'>Table <strong>league_teams</strong> deleted successfully.</p>";
} else {
    echo "<p class='text-danger'>Error deleting table: " . mysqli_error($conn) . "</p>";
}

mysqli_close($conn);
echo "</div>";
?>
