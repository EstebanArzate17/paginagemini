<?php
session_start();

$id = $_GET['id'] ?? null;
$nombre = $_GET['nombre'] ?? null;
$precio = $_GET['precio'] ?? null;

if (!$id || !$nombre || !$precio) {
    die("Datos inválidos.");
}

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

if (isset($_SESSION['carrito'][$id])) {
    $_SESSION['carrito'][$id]['cantidad']++;
} else {
    $_SESSION['carrito'][$id] = [
        "nombre" => $nombre,
        "precio" => floatval($precio),
        "cantidad" => 1
    ];
}

header("Location: carrito.php");
exit();
