<?php
session_start();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Quiénes somos Elixir">
  <title>Elixir · Quiénes Somos</title>
  <link rel="icon" href="img/favicon-placeholder.png">
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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

<main class="container py-5">
    <header class="mb-4">
      <h2 class="text-light">Quiénes Somos</h2>
      <p class="lead text-muted">historias y valores detrás de nuestras fragancias</p>
    </header>

    <section class="accordion" id="accordionElixir">
      <div class="accordion-item">
        <h3 class="accordion-header" id="headingOne">
          <button class="accordion-button collapsed bg-dark text-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
            Sobre Nosotros
          </button>
        </h3>
        <div id="collapseOne" class="accordion-collapse collapse">
          <div class="accordion-body text-muted">
            <p>Elixir es una casa independiente dedicada a la creación de perfumes con ingredientes seleccionados y procesos artesanales</p>
            <p>Materia prima de calidad y diseño de envases pensado para la experiencia sensorial</p>
          </div>
        </div>
      </div>

      <div class="accordion-item">
        <h3 class="accordion-header" id="headingTwo">
          <button class="accordion-button collapsed bg-dark text-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
            Misión
          </button>
        </h3>
        <div id="collapseTwo" class="accordion-collapse collapse">
          <div class="accordion-body text-muted">
            <p>Nuestra misión es ofrecer fragancias que evoquen recuerdos y emociones a través de composiciones excepcionales</p>
          </div>
        </div>
      </div>

      <div class="accordion-item">
        <h3 class="accordion-header" id="headingThree">
          <button class="accordion-button collapsed bg-dark text-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
            Visión
          </button>
        </h3>
        <div id="collapseThree" class="accordion-collapse collapse">
          <div class="accordion-body text-muted">
            <p>Ser referente en perfumería fina a nivel regional manteniendo ética en el abastecimiento y excelencia en producto</p>
          </div>
        </div>
      </div>

      <div class="accordion-item">
        <h3 class="accordion-header" id="headingFour">
          <button class="accordion-button collapsed bg-dark text-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
            Valores
          </button>
        </h3>
        <div id="collapseFour" class="accordion-collapse collapse">
          <div class="accordion-body text-muted">
            <ul>
              <li>Calidad superior</li>
              <li>Sostenibilidad</li>
              <li>Transparencia</li>
              <li>Creatividad</li>
            </ul>
          </div>
        </div>
      </div>
    </section>
</main>

<footer class="site-footer py-4">
    <div class="container d-md-flex justify-content-between align-items-center">
      <div>
        <a class="logo-footer" href="index.php">Elixir</a>
        <p class="mb-0 small text-muted">© 2025 Elixir Todos los derechos reservados</p>
      </div>
      <div class="text-md-end">
        <p class="mb-1 small text-muted">Contacto: hola@elixir.com</p>
        <div class="socials">
          <a href="#" class="me-2 text-light"><i class="fab fa-instagram"></i></a>
          <a href="#" class="me-2 text-light"><i class="fab fa-facebook"></i></a>
          <a href="#" class="text-light"><i class="fab fa-twitter"></i></a>
        </div>
      </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
