<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if ($_POST["confirmar"] === "yes") {
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit;
    }

    if ($_POST["confirmar"] === "no") {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logout Confirmation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #dc2626, #7f1d1d);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, Helvetica, sans-serif;
        }

        .logout-card {
            width: 420px;
            background: #ffffff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
            animation: fadeIn 0.6s ease-in-out;
            text-align: center;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logout-title {
            font-weight: bold;
            color: #7f1d1d;
            margin-bottom: 20px;
        }

        .btn-yes {
            background-color: #dc2626;
            border: none;
        }

        .btn-yes:hover {
            background-color: #b91c1c;
        }

        .btn-no {
            background-color: #6b7280;
            border: none;
        }

        .btn-no:hover {
            background-color: #4b5563;
        }

        .icon-circle {
            width: 80px;
            height: 80px;
            background-color: #fee2e2;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px auto;
            font-size: 40px;
            color: #7f1d1d;
        }
    </style>
</head>

<body>

<div class="logout-card">

    <div class="icon-circle">
        🚪
    </div>

    <h3 class="logout-title">Logout Confirmation</h3>

    <p>Are you sure you want to log out?</p>

    <form method="post" class="mt-4">
        <button type="submit" name="confirmar" value="yes" class="btn btn-yes text-white w-100 mb-2">
            Yes, log me out
        </button>

        <button type="submit" name="confirmar" value="no" class="btn btn-no text-white w-100">
            No, go back
        </button>
    </form>

</div>

</body>
</html>
