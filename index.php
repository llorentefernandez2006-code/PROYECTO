<?php
include "autenticacion.php";
include "cabecera.php";
?>

<div class="container mt-5">

    <div class="alert alert-success shadow-sm">
        <h4 class="alert-heading">Welcome to the League Teams Manager</h4>
        <p>
            This application manages football league teams using data generated from Mockaroo.
            You can create the database, create or delete the table, upload CSV files, update teams,
            delete teams, search by league, and view statistics.
        </p>
    </div>

    <div class="card shadow border-0 mt-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">System Overview</h5>
        </div>

        <div class="card-body">
            <p class="lead">
                This project is an evolution of the EX5 assignment.  
                Instead of working with the MyGuests table, the system now uses a new database:
                <strong>bbdd_naa_mockaroo</strong>, populated with realistic data generated using Mockaroo.
            </p>

            <h5>Main Functionalities</h5>

            <div class="row mt-3">
                <div class="col-md-6">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Create/Delete Database</li>
                        <li class="list-group-item">Create/Delete Table</li>
                        <li class="list-group-item">Bulk CSV Upload</li>
                        <li class="list-group-item">List All Teams</li>
                        <li class="list-group-item">Backup & Restore (SQL)</li>
                    </ul>
                </div>

                <div class="col-md-6">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Update Team Information</li>
                        <li class="list-group-item">Delete Team by ID</li>
                        <li class="list-group-item">Search Teams by League</li>
                        <li class="list-group-item">Statistics: Teams per League & Budget per League</li>
                    </ul>
                </div>
            </div>

            <hr>

            <p class="text-muted">
                This project will be reviewed on <strong>December 19th</strong>.
                Make sure the application is available on the local network during the presentation.
            </p>
        </div>
    </div>

</div>
