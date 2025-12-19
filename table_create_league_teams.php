<?php
include "autenticacion.php";
include "cabecera.php";
include "config.php";

// Connect to the new database
$db_mockaroo = "bbdd_naa_mockaroo";

$conn = mysqli_connect($servername, $username, $password, $db_mockaroo);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully to bbdd_naa_mockaroo<br>";

// Create league_teams table
$sql = "CREATE TABLE league_teams (
    id INT PRIMARY KEY,
    team_name VARCHAR(100) NOT NULL,
    city VARCHAR(100) NOT NULL,
    stadium VARCHAR(100) NOT NULL,
    founded_year INT,
    league VARCHAR(100),
    budget DECIMAL(15,2)
)";

if (mysqli_query($conn, $sql)) {
    echo "Table league_teams created successfully.";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
