<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["autenticado"]) || $_SESSION["autenticado"] !== true) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>League Teams Manager</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f1f5f9;
            font-family: Arial, Helvetica, sans-serif;
        }
        .navbar {
            background-color: #ffffff;
            border-bottom: 2px solid #22c55e;
        }
        .navbar-brand {
            font-weight: bold;
            color: #14532d !important;
        }
        .nav-link {
            color: #14532d !important;
            font-weight: 500;
        }
        .nav-link:hover {
            background-color: #dcfce7;
            border-radius: 0.25rem;
        }
        .dropdown-item:hover {
            background-color: #22c55e;
            color: white;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">

        <a class="navbar-brand" href="index.php">League Teams Manager</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav ms-auto">

                <!-- Database Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Database</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="db_create_mockaroo.php">Create Database</a></li>
                        <li><a class="dropdown-item" href="db_drop_mockaroo.php">Delete Database</a></li>
                    </ul>
                </li>

                <!-- Table Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Table</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="table_create_league_teams.php">Create Table</a></li>
                        <li><a class="dropdown-item" href="table_drop_league_teams.php">Delete Table</a></li>
                    </ul>
                </li>

                <!-- Mockaroo Tools -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Mockaroo Tools</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="mockaroo_upload_form.php">Bulk CSV Upload</a></li>
                        <li><a class="dropdown-item" href="mockaroo_list_teams.php">List Teams</a></li>
                        <li><a class="dropdown-item" href="form_update_team.php">Update Team</a></li>
                        <li><a class="dropdown-item" href="form_delete_team.php">Delete Team</a></li>
                        <li><a class="dropdown-item" href="form_search_league.php">Search by League</a></li>
                        <li><a class="dropdown-item" href="stats_team_count.php">Teams per League</a></li>
                        <li><a class="dropdown-item" href="stats_league_budget.php">Budget per League</a></li>
                        <li><a class="dropdown-item" href="backup_menu.php">Backup & Restore</a></li>
                    </ul>
                </li>

                <!-- Logout -->
                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php">Log out</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
