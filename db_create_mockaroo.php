<?php
include "autenticacion.php";
include "cabecera.php"; // mantiene el menú
include "config.php";

// Connect without selecting database
$conn = mysqli_connect($servername, $username, $password);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";

// Create new database for Mockaroo data
$sql = "CREATE DATABASE bbdd_naa_mockaroo";

if (mysqli_query($conn, $sql)) {
    echo "Database bbdd_naa_mockaroo created successfully.";
} else {
    echo "Error creating database: " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>
