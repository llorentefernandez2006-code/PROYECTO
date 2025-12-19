<?php
include "autenticacion.php";
include "cabecera.php";
include "config.php";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<div class='container mt-4'>";
echo "<h2>Processing CSV...</h2>";

if (($handle = fopen($_FILES["csv"]["tmp_name"], "r")) !== FALSE) {

    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {

        $stmt = $conn->prepare(
            "INSERT INTO league_teams (id, team_name, city, stadium, founded_year, league, budget)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param("isssisd",
            $data[0], $data[1], $data[2], $data[3], $data[4], $data[5], $data[6]
        );

        $stmt->execute();
    }

    fclose($handle);
    echo "<p class='text-success'>CSV imported successfully.</p>";
}

mysqli_close($conn);

echo "</div>";
?>
