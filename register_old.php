<?php
include "conexion.php";
session_start();

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $nombre, $email, $password);

    if (mysqli_stmt_execute($stmt)) {
        $mensaje = "Usuario registrado exitosamente. Ahora puedes iniciar sesión";
    } else {
        $mensaje = "Error al registrarse: " . mysqli_error($conn);
    }
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Elixir · Registro</title>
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
                    <?php if(isset($_SESSION['usuario_nombre'])): ?>
    <li><a class="nav-link">👤 <?php echo $_SESSION['usuario_nombre']; ?></a></li>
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
            Crear Cuenta
        </h2>

        <?php if ($mensaje != ""): ?>
            <div class="alert alert-info py-2 text-center"><?= $mensaje ?></div>
        <?php endif; ?>

        <form method="POST">

            <label class="text-light">Nombre</label>
            <input type="text" name="nombre" class="form-control mb-3" required>

            <label class="text-light">Correo electrónico</label>
            <input type="email" name="email" class="form-control mb-3" required>

            <label class="text-light">Contraseña</label>
            <input type="password" name="password" class="form-control mb-4" required>

            <button class="btn btn-dorado w-100" type="submit">Registrarse</button>

        </form>

        <p class="text-center text-muted mt-3">
            ¿Ya tienes cuenta? <a href="login.php" class="text-gold">Iniciar sesión</a>
        </p>

    </div>
</div>

</body>
</html>
