<?php
include "autenticacion.php";
include "cabecera.php";
?>

<div class="container mt-4">
    <h2>Delete Team</h2>
    <p>Enter the ID of the team you want to delete.</p>

    <form action="data_delete_team.php" method="post">
        <label class="form-label">Team ID:</label>
        <input type="number" name="id" class="form-control" required>

        <button type="submit" class="btn btn-danger mt-3">Delete Team</button>
    </form>
</div>
