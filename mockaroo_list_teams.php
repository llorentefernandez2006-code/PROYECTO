<?php
include "autenticacion.php";
include "cabecera.php";
include "config.php";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM league_teams ORDER BY team_name";
$result = mysqli_query($conn, $sql);

echo "<div class='container mt-4'>";
echo "<h2>League Teams</h2>";

if (mysqli_num_rows($result) > 0) {
    echo "<table class='table table-bordered table-striped mt-3'>";
    echo "<tr>
            <th>ID</th>
            <th>Team</th>
            <th>City</th>
            <th>Stadium</th>
            <th>Founded</th>
            <th>League</th>
            <th>Budget (€)</th>
          </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['team_name']}</td>
                <td>{$row['city']}</td>
                <td>{$row['stadium']}</td>
                <td>{$row['founded_year']}</td>
                <td>{$row['league']}</td>
                <td>{$row['budget']}</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>No teams found.</p>";
}

echo "</div>";

mysqli_close($conn);
?>
