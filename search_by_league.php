<?php
include "autenticacion.php";
include "cabecera.php";
include "config.php";


$conn = mysqli_connect($servername, $username, $password, $database);

$league = $_POST["league"];

echo "<div class='container mt-4'>";
echo "<h2>Teams in League: $league</h2>";

$stmt = $conn->prepare("SELECT * FROM league_teams WHERE league = ?");
$stmt->bind_param("s", $league);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<table class='table table-bordered mt-3'>";
    echo "<tr><th>ID</th><th>Team</th><th>City</th><th>Stadium</th><th>Founded</th><th>Budget</th></tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['team_name']}</td>
                <td>{$row['city']}</td>
                <td>{$row['stadium']}</td>
                <td>{$row['founded_year']}</td>
                <td>{$row['budget']}</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>No teams found in this league.</p>";
}

echo "</div>";
?>
