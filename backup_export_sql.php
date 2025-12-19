<?php
include "autenticacion.php";
include "config.php";

$table = "league_teams";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$date = date("Y-m-d_H-i-s");
$filename = "backup_league_teams_" . $date . ".sql";

header('Content-Type: application/sql; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = "-- Backup of `$table`\n";
$output .= "-- Generated on $date\n\n";

$output .= "DROP TABLE IF EXISTS `$table`;\n\n";

$result = mysqli_query($conn, "SHOW CREATE TABLE `$table`");
$row = mysqli_fetch_assoc($result);
$output .= $row['Create Table'] . ";\n\n";

$data = mysqli_query($conn, "SELECT * FROM `$table`");

while ($row = mysqli_fetch_assoc($data)) {
    $columns = array_keys($row);
    $values = array_map(function($value) use ($conn) {
        return is_null($value) ? "NULL" : "'" . mysqli_real_escape_string($conn, $value) . "'";
    }, array_values($row));

    $output .= "INSERT INTO `$table` (`" . implode("`, `", $columns) . "`) VALUES (" . implode(", ", $values) . ");\n";
}

echo $output;
exit;
?>
