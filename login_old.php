<?php
session_start();
include "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {

        if (password_verify($password, $row["password"])) {

            $_SESSION["usuario"] = $row["id"];
             $_SESSION["usuario_nombre"] = $row["nombre"];
            header("Location: index.php");
            exit();

        } else {
            $mensaje = "Contraseña incorrecta";
        }

    } else {
        $mensaje = "El correo no existe";
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Elixir · Login</title>
<link rel="icon" href="img/favicon-placeholder.png">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./style.css">
</head>

<body class="theme-dark">

<header>
    <nav class="navbar navbar-dark navbar-expand-lg py-3">
        <div class="container">
            <a href="index.php" class="navbar-brand logo-title">Elixir</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navMenu">
                <ul class="navbar-nav gap-3">
                    <li><a href="index.php" class="nav-link">Inicio</a></li>
                    <li><a href="catalogo.php" class="nav-link">Catálogo</a></li>
                    <li><a href="quienes_somos.php" class="nav-link">Quiénes Somos</a></li>
                    <?php if (isset($_SESSION['usuario_nombre'])): ?>
    <li class="nav-item">
        <a class="nav-link">👤 <?= $_SESSION['usuario_nombre'] ?></a>
    </li>
    <li class="nav-item">
        <a href="logout.php" class="nav-link text-danger">Cerrar sesión</a>
    </li>
<?php else: ?>
    <li><a href="login.php" class="nav-link">Login</a></li>
<?php endif; ?>


                    <li><a href="carrito.php" class="nav-link">🛒</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="p-4 rounded" style="background:#111; border:1px solid rgba(255,215,0,0.3); width:350px;">
        
        <h2 class="text-center mb-4" style="background:var(--grad-dorado); -webkit-background-clip:text; -webkit-text-fill-color:transparent;">
            Iniciar Sesión
        </h2>

        <?php if ($mensaje != ""): ?>
            <div class="alert alert-danger py-2 text-center"><?= $mensaje ?></div>
        <?php endif; ?>

        <form method="POST">

            <label class="text-light">Correo electrónico</label>
            <input type="email" name="email" class="form-control mb-3" required>

            <label class="text-light">Contraseña</label>
            <input type="password" name="password" class="form-control mb-4" required>

            <button class="btn btn-dorado w-100">Entrar</button>

        </form>

        <p class="text-center text-muted mt-3">
            ¿No tienes cuenta? <a href="register.php" class="text-gold">Crear una</a>
        </p>

    </div>
</div>

</body>
</html>
