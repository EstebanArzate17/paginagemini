<?php
session_start();

/* Obtener carrito */
$carrito = $_SESSION['carrito'] ?? [];

/* Calcular total */
$total = 0;
foreach ($carrito as $item) {
    $total += $item["precio"] * $item["cantidad"];
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Carrito · Elixir</title>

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

                    <li><a href="carrito.php" class="nav-link active">🛒</a></li>
                </ul>
            </div>

        </div>
    </nav>
</header>


<main class="container py-5">

<h2 class="text-light mb-4">Tu Carrito</h2>

<?php if (empty($carrito)): ?>

    <p class="text-muted">No hay productos en tu carrito.</p>
    <a href="catalogo.php" class="btn btn-dorado mt-3">Volver al catálogo</a>

<?php else: ?>

<div class="table-responsive">
    <table class="table table-dark table-bordered align-middle">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th>Quitar</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($carrito as $id => $item): ?>
            <tr>
                <td><?= $item["nombre"] ?></td>
                <td>$<?= number_format($item["precio"], 2) ?></td>
                <td><?= $item["cantidad"] ?></td>
                <td>$<?= number_format($item["precio"] * $item["cantidad"], 2) ?></td>
                <td>
                    <a href="eliminar_carrito.php?id=<?= $id ?>" class="btn btn-sm btn-danger">X</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<h3 class="text-gold mt-4">Total: $<?= number_format($total, 2) ?></h3>

<a href="catalogo.php" class="btn btn-dorado mt-4">Seguir comprando</a>

<a href="checkout.php" class="btn btn-dorado mt-3">Finalizar Compra</a>


<?php endif; ?>

</main>

</body>
</html>
