<?php
session_start();
include 'conexion.php';

/* -----------------------------------------
   INICIALIZAR CARRITO
------------------------------------------ */
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

/* Contador carrito */
$cart_count = 0;
foreach ($_SESSION['carrito'] as $c) {
    $cart_count += $c['cantidad'] ?? 1;
}

/* -----------------------------------------
   AGREGAR AL CARRITO (POST)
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

    header("Location: catalogo.php");
    exit();
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Catálogo de perfumes Elixir">
  <title>Elixir · Catálogo</title>

  <link rel="icon" href="img/favicon-placeholder.png">
  <link href="https://fonts.googleapis.com/css2?family=GreatVibes&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
                    <li><a href="catalogo.php" class="nav-link active">Catálogo</a></li>
                    <li><a href="quienes_somos.php" class="nav-link">Quiénes Somos</a></li>
                    <?php if(isset($_SESSION['usuario_nombre'])): ?>
    <li><a class="nav-link">👤 <?php echo $_SESSION['usuario_nombre']; ?></a></li>
<?php else: ?>
    <li><a href="login.php" class="nav-link">Login</a></li>
<?php endif; ?>

                    <li><a href="carrito.php" class="nav-link">🛒 <span><?= $cart_count ?></span></a></li>
                </ul>
            </div>

        </div>
    </nav>
</header>


<main class="container py-5">

    <header class="mb-4 d-flex justify-content-between align-items-center">
        <h2 class="text-light mb-0">Nuestro Catálogo</h2>
        <p class="text-muted mb-0">Selección boutique de perfumes</p>
    </header>

    <div class="row g-4">

<!-- PRODUCTO 1 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/scandal.webp" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">JPG Scandal Absolu</h3>
        <p class="price text-gold mb-3">$2000 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="1">
            <input type="hidden" name="nombre" value="JPG Scandal Absolu">
            <input type="hidden" name="precio" value="2000">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 2 -->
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

<!-- PRODUCTO 3 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/clubnuitman.jpg" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">Club de Nuit Man</h3>
        <p class="price text-gold mb-3">$450 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="3">
            <input type="hidden" name="nombre" value="Club de Nuit Man">
            <input type="hidden" name="precio" value="450">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 4 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/erosV.jpg" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">Eros Versace</h3>
        <p class="price text-gold mb-3">$1300 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="4">
            <input type="hidden" name="nombre" value="Eros Versace">
            <input type="hidden" name="precio" value="1300">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 5 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/hawas.jpg" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">Rasasi Hawas</h3>
        <p class="price text-gold mb-3">$500 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="5">
            <input type="hidden" name="nombre" value="Rasasi Hawas">
            <input type="hidden" name="precio" value="500">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 6 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/invictus.jpg" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">Invictus</h3>
        <p class="price text-gold mb-3">$1700 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="6">
            <input type="hidden" name="nombre" value="Invictus">
            <input type="hidden" name="precio" value="1700">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 7 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/khamrah.jpg" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">Khamrah</h3>
        <p class="price text-gold mb-3">$600 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="7">
            <input type="hidden" name="nombre" value="Khamrah">
            <input type="hidden" name="precio" value="600">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 8 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/limitado.webp" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">Scandal Mujer</h3>
        <p class="price text-gold mb-3">$2000 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="8">
            <input type="hidden" name="nombre" value="Scandal Mujer">
            <input type="hidden" name="precio" value="2000">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 9 -->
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

<!-- PRODUCTO 10 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/ylsedp.webp" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">YSL Y EDP</h3>
        <p class="price text-gold mb-3">$2500 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="10">
            <input type="hidden" name="nombre" value="YSL Y EDP">
            <input type="hidden" name="precio" value="2500">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 11 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/dumontRED.webp" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">Dumont Nitro Red</h3>
        <p class="price text-gold mb-3">$600 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="11">
            <input type="hidden" name="nombre" value="Dumont Nitro Red">
            <input type="hidden" name="precio" value="600">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 12 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/9pm.webp" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">9 PM</h3>
        <p class="price text-gold mb-3">$600 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="12">
            <input type="hidden" name="nombre" value="9 PM">
            <input type="hidden" name="precio" value="600">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 13 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/lebeauP.avif" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">JPG Le Beau Parfum</h3>
        <p class="price text-gold mb-3">$1800 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="13">
            <input type="hidden" name="nombre" value="JPG Le Beau Parfum">
            <input type="hidden" name="precio" value="1800">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 14 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/mandarynsky.jpg" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">Odyssey Mandarin Sky</h3>
        <p class="price text-gold mb-3">$700 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="14">
            <input type="hidden" name="nombre" value="Odyssey Mandarin Sky">
            <input type="hidden" name="precio" value="700">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 15 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/halloweenmanx.jpg" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">Halloween Man X</h3>
        <p class="price text-gold mb-3">$700 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="15">
            <input type="hidden" name="nombre" value="Halloween Man X">
            <input type="hidden" name="precio" value="700">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 16 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/creed.webp" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">Aventus Creed</h3>
        <p class="price text-gold mb-3">$6500 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="16">
            <input type="hidden" name="nombre" value="Aventus Creed">
            <input type="hidden" name="precio" value="6500">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 17 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/santal33.webp" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">Santal 33</h3>
        <p class="price text-gold mb-3">$7000 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="17">
            <input type="hidden" name="nombre" value="Santal 33">
            <input type="hidden" name="precio" value="7000">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 18 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/tomford.avif" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">Tom Ford Oud Wood EDP</h3>
        <p class="price text-gold mb-3">$4500 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="18">
            <input type="hidden" name="nombre" value="Tom Ford Oud Wood EDP">
            <input type="hidden" name="precio" value="4500">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 19 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/carolinah.jpg" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">Carolina Herrera Bad Boy Elixir</h3>
        <p class="price text-gold mb-3">$2100 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="19">
            <input type="hidden" name="nombre" value="Carolina Herrera Bad Boy Elixir">
            <input type="hidden" name="precio" value="2100">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

<!-- PRODUCTO 20 -->
<div class="col-12 col-sm-6 col-lg-3">
    <article class="product-card h-100 p-3">
        <img src="img/matanichos.jpg" class="img-fluid mb-3 rounded" style="height:260px; object-fit:cover;">
        <h3 class="h6 text-light mb-2">Nautica Voyage</h3>
        <p class="price text-gold mb-3">$300 MXN</p>
        <form method="POST">
            <input type="hidden" name="id" value="20">
            <input type="hidden" name="nombre" value="Nautica Voyage">
            <input type="hidden" name="precio" value="300">
            <button class="btn btn-dorado w-100" name="agregar_carrito">Agregar al carrito</button>
        </form>
    </article>
</div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
