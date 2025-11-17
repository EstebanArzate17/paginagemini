<?php
session_start();
include "conexion.php";

$carrito = $_SESSION['carrito'] ?? [];

if (empty($carrito)) {
    die("Carrito vacío.");
}

// Validar stock
foreach ($carrito as $id => $item) {

    $sql = "SELECT stock FROM productos WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $prod = mysqli_fetch_assoc($res);

    if (!$prod || $prod['stock'] < $item['cantidad']) {
        die("No hay suficiente stock de: " . $item['nombre']);
    }
}

// Descontar stock
foreach ($carrito as $id => $item) {
    $sql = "UPDATE productos SET stock = stock - ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $item['cantidad'], $id);
    mysqli_stmt_execute($stmt);
}

// Limpiar carrito
unset($_SESSION['carrito']);

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Compra Exitosa</title>
<link rel="stylesheet" href="./style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="theme-dark">

<div class="container text-center py-5">
    <h1 class="text-gold mb-4">¡Gracias por tu compra!</h1>
    <p class="text-light">Tu pedido ha sido procesado correctamente.</p>
    <a href="index.php" class="btn btn-dorado mt-3">Volver al inicio</a>
</div>

</body>
</html>
