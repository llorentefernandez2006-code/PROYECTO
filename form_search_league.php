<?php
include "autenticacion.php";
include "cabecera.php";
?>

<div class="container mt-4">
    <h2>Search Teams by League</h2>

    <form action="search_by_league.php" method="post">
        <label class="form-label">League:</label>
        <input type="text" name="league" class="form-control" required>

        <button type="submit" class="btn btn-primary mt-3">Search</button>
    </form>
</div>
