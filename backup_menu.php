<?php
include "autenticacion.php";
include "cabecera.php";
?>

<div class="container mt-4">
    <h2>Backup & Restore</h2>
    <p>Select an option below:</p>

    <a href="backup_export_sql.php" class="btn btn-success mb-3">Create Backup (SQL)</a>

    <hr>

    <h4>Restore Backup</h4>
    <p>Select a .sql file to restore the table.</p>

    <form action="backup_restore_process.php" method="post" enctype="multipart/form-data">
        <input type="file" name="backup_file" class="form-control" required>
        <button type="submit" class="btn btn-primary mt-3">Restore Backup</button>
    </form>
</div>
