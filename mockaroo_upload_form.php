<?php
include "autenticacion.php";
include "cabecera.php";
?>

<div class="container mt-4">
    <h2>Bulk CSV Upload (Mockaroo)</h2>
    <p>Select the CSV file generated from Mockaroo.</p>

    <form action="mockaroo_upload_process.php" method="post" enctype="multipart/form-data">
        <input type="file" name="csv" accept=".csv" class="form-control" required>
        <button type="submit" class="btn btn-success mt-3">Upload CSV</button>
    </form>
</div>
