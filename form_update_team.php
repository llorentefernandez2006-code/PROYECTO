<?php
include "autenticacion.php";
include "cabecera.php";
?>

<div class="container mt-4">
    <h2>Update Team Information</h2>
    <p>Enter the ID of the team you want to update.</p>

    <form action="data_update_team.php" method="post">

        <label class="form-label">Team ID:</label>
        <input type="number" name="id" class="form-control" required>

        <label class="form-label mt-3">New Stadium:</label>
        <input type="text" name="stadium" class="form-control" required>

        <label class="form-label mt-3">New Budget (€):</label>
        <input type="number" name="budget" class="form-control" step="0.01" required>

        <button type="submit" class="btn btn-primary mt-3">Update Team</button>
    </form>
</div>
