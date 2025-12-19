<?php
include "autenticacion.php";
include "cabecera.php";
include "config.php";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<div class='container mt-4'>";
echo "<h2>Restoring Backup...</h2>";

if (!isset($_FILES["backup_file"])) {
    die("<p class='text-danger'>No file uploaded.</p>");
}

$sqlContent = file_get_contents($_FILES["backup_file"]["tmp_name"]);

if (!$sqlContent) {
    die("<p class='text-danger'>Error reading backup file.</p>");
}

$queries = explode(";", $sqlContent);

foreach ($queries as $query) {
    $query = trim($query);
    if ($query !== "") {
        if (!mysqli_query($conn, $query)) {
            echo "<p class='text-danger'>Error executing query: " . mysqli_error($conn) . "</p>";
        }
    }
}

echo "<p class='text-success'>Backup restored successfully.</p>";
echo "</div>";

mysqli_close($conn);
?>
