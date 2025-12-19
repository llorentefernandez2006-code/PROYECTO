<?php
include "autenticacion.php";
include "cabecera.php";
include "config.php";



// Connect without selecting a database
$conn = mysqli_connect($servername, $username, $password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<div class='container mt-4'>";
echo "<h2>Dropping Mockaroo Database</h2>";

$sql = "DROP DATABASE IF EXISTS $database";

if (mysqli_query($conn, $sql)) {
    echo "<p class='text-success'>Database <strong>$database</strong> deleted successfully.</p>";
} else {
    echo "<p class='text-danger'>Error deleting database: " . mysqli_error($conn) . "</p>";
}

mysqli_close($conn);
echo "</div>";
?>
