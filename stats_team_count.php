<?php
include "autenticacion.php";
include "cabecera.php";
include "config.php";


$conn = mysqli_connect($servername, $username, $password, $database);

echo "<div class='container mt-4'>";
echo "<h2>Teams per League</h2>";

$sql = "SELECT league, COUNT(*) AS total FROM league_teams GROUP BY league";
$result = mysqli_query($conn, $sql);

echo "<table class='table table-bordered mt-3'>";
echo "<tr><th>League</th><th>Total Teams</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr><td>{$row['league']}</td><td>{$row['total']}</td></tr>";
}

echo "</table>";
echo "</div>";
?>
