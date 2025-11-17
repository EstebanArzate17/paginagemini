<?php
session_start();
include 'conexion.php';

/* -----------------------------------------
   CARRITO
------------------------------------------ */

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$cart_count = 0;
foreach ($_SESSION['carrito'] as $c) {
    $cart_count += $c['cantidad'] ?? 1;
}


/* -----------------------------------------
   AGREGAR AL CARRITO DESDE INICIO
------------------------------------------ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar_carrito'])) {

    $pid = intval($_POST['id']);
    $pname = $_POST['nombre'];
    $pprice = floatval($_POST['precio']);

    if (isset($_SESSION['carrito'][$pid])) {
        $_SESSION['carrito'][$pid]['cantidad']++;
    } else {
        $_SESSION['carrito'][$pid] = [
            'id' => $pid,
            'nombre' => $pname,
            'precio' => $pprice,
            'cantidad' => 1
        ];
    }

    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Elixir - Fragancias de lujo, perfumes de diseñador y árabes">
    <title>Elixir - Inicio</title>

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

                    <!-- LOGIN / NOMBRE DEL USUARIO -->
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

                    <!-- CARRITO -->
                    <li>
                        <a href="carrito.php" class="nav-link">🛒 
                            <span><?= $cart_count ?></span>
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
</header>


<main>

    <!-- CARRUSEL -->
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">

            <div class="carousel-item active">
                <img src="img/scandal.webp" class="d-block w-100" alt="Fragancias de firma">
                <div class="carousel-caption">
                    <h5>Fragancias de Firma</h5>
                    <p>Elegancia que perdura</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="img/limitado.webp" class="d-block w-100" alt="Ediciones limitadas">
                <div class="carousel-caption">
                    <h5>Ediciones Limitadas</h5>
                    <p>Exclusividad en cada gota</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="img/savage.webp" class="d-block w-100" alt="Regalos memorables">
                <div class="carousel-caption">
                    <h5>Regalos Memorables</h5>
                    <p>El detalle perfecto</p>
                </div>
            </div>

        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- DESTACADOS -->
    <section class="container py-5">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="section-title">Destacados</h2>
            <a href="catalogo.php" class="nav-link">Ver todo</a>
        </div>

        <div class="row g-4 mt-3">

            <!-- DIOR SAUVAGE -->
            <div class="col-12 col-sm-6 col-lg-3">
                <article class="product-card h-100 p-3">
                    <img src="img/savage.webp" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
                    <h3 class="h6 text-light mb-2">Dior Sauvage</h3>
                    <p class="price text-gold mb-3">$2850 MXN</p>

                    <form method="POST">
                        <input type="hidden" name="id" value="9">
                        <input type="hidden" name="nombre" value="Dior Sauvage">
                        <input type="hidden" name="precio" value="2850">
                        <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
                    </form>
                </article>
            </div>

            <!-- BLEU DE CHANEL -->
            <div class="col-12 col-sm-6 col-lg-3">
                <article class="product-card h-100 p-3">
                    <img src="img/bleu.jpg" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
                    <h3 class="h6 text-light mb-2">Bleu de Chanel Parfum</h3>
                    <p class="price text-gold mb-3">$3500 MXN</p>

                    <form method="POST">
                        <input type="hidden" name="id" value="2">
                        <input type="hidden" name="nombre" value="Bleu de Chanel Parfum">
                        <input type="hidden" name="precio" value="3500">
                        <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
                    </form>
                </article>
            </div>

            <!-- YSL Y -->
            <div class="col-12 col-sm-6 col-lg-3">
                <article class="product-card h-100 p-3">
                    <img src="img/ylsedp.webp" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
                    <h3 class="h6 text-light mb-2">Y Saint Laurent EDP</h3>
                    <p class="price text-gold mb-3">$2500 MXN</p>

                    <form method="POST">
                        <input type="hidden" name="id" value="10">
                        <input type="hidden" name="nombre" value="Y Saint Laurent EDP">
                        <input type="hidden" name="precio" value="2500">
                        <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
                    </form>
                </article>
            </div>

            <!-- EROS -->
            <div class="col-12 col-sm-6 col-lg-3">
                <article class="product-card h-100 p-3">
                    <img src="img/erosV.jpg" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
                    <h3 class="h6 text-light mb-2">Versace Eros</h3>
                    <p class="price text-gold mb-3">$1300 MXN</p>

                    <form method="POST">
                        <input type="hidden" name="id" value="4">
                        <input type="hidden" name="nombre" value="Versace Eros">
                        <input type="hidden" name="precio" value="1300">
                        <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
                    </form>
                </article>
            </div>

        </div>
    </section>

    <!-- SOBRE NOSOTROS -->
    <section class="text-center py-5">
        <h2 class="section-title">Sobre nosotros</h2>
        <p class="w-75 mx-auto">
            Elixir nace de la pasión por las fragancias finas y la búsqueda de ingredientes selectos que transmiten elegancia y carácter.
        </p>
        <a href="quienes_somos.php" class="btn btn-dorado mt-3">Conocer más</a>
    </section>

</main>

<footer class="text-center mt-5">
    <p class="logo-title">Elixir</p>
    <p>© 2025 Elixir Todos los derechos reservados</p>
    <p>Contacto: hola@elixir.com</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
