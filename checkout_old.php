<?php
session_start();
$carrito = $_SESSION['carrito'] ?? [];

if (empty($carrito)) {
    header("Location: catalogo.php?compra=ok");
exit();

}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Finalizar Compra · Elixir</title>
<link rel="stylesheet" href="./style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="theme-dark">

<div class="container py-5">

    <h2 class="text-light mb-4">Finalizar Compra</h2>

    <form action="procesar_compra.php" method="POST" class="bg-dark p-4 rounded">

        <h5 class="text-gold mb-3">Información del Titular</h5>

        <div class="mb-3">
            <label class="form-label text-light">Nombre del titular</label>
            <input type="text" name="titular" class="form-control" required>
        </div>

        <h5 class="text-gold mt-4 mb-3">Información de la Tarjeta</h5>

        <div class="mb-3">
            <label class="form-label text-light">Número de tarjeta</label>
            <input type="text" name="tarjeta" class="form-control" maxlength="16" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label text-light">Expira</label>
                <input type="month" name="expira" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label text-light">CVV</label>
                <input type="text" name="cvv" maxlength="3" class="form-control" required>
            </div>
        </div>

        <h5 class="text-gold mt-4 mb-3">Dirección de Envío</h5>

        <div class="mb-3">
            <label class="form-label text-light">Dirección</label>
            <input type="text" name="direccion" class="form-control" required>
        </div>

        <button class="btn btn-dorado w-100 mt-3">Confirmar Compra</button>

    </form>

</div>

</body>
</html>
