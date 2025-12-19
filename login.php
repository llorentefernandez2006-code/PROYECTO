<?php
session_start();


if (isset($_SESSION["autenticado"]) && $_SESSION["autenticado"] === true) {
    header("Location: index.php");
    exit;
}



if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = $_POST["usuario"] ?? "";
    $clave = $_POST["clave"] ?? "";

    if ($usuario === "admin" && $clave === "P4ssw0rd") {
        $_SESSION["autenticado"] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = "Incorrect username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - League Teams Manager</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #22c55e, #14532d);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, Helvetica, sans-serif;
        }

        .login-card {
            width: 380px;
            background: #ffffff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-title {
            font-weight: bold;
            color: #14532d;
            text-align: center;
            margin-bottom: 20px;
        }

        .btn-login {
            background-color: #22c55e;
            border: none;
        }

        .btn-login:hover {
            background-color: #16a34a;
        }

        .logo-circle {
            width: 80px;
            height: 80px;
            background-color: #dcfce7;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px auto;
            font-size: 40px;
            color: #14532d;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="logo-circle">
        ⚽
    </div>

    <h3 class="login-title">League Teams Manager</h3>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger text-center">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="post">

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="usuario" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="clave" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-login w-100 text-white mt-2">Log In</button>

    </form>

</div>

</body>
</html>
