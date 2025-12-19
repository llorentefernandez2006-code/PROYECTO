<?php
include "autenticacion.php";
include "cabecera.php";
?>

<div class="container mt-4">
    <h2>Restore Backup</h2>

    <form action="backup_restore_process.php" method="post" enctype="multipart/form-data">
        <label class="form-label">Select SQL Backup File:</label>
        <input type="file" name="backup_file" class="form-control" required>

        <button type="submit" class="btn btn-primary mt-3">Restore</button>
    </form>
</div>
