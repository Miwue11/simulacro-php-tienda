<?php
// EJERCICIO 3 - Menú de opciones
require_once "sesiones.php";
comprobar_sesion();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Menú</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php require "cabecera.php"; ?>
    <h2>Tienda</h2>
    <h3>Opciones disponibles</h3>
    <div class="container">
        <a href="listar.php">Listado de productos</a>
        <a href="insertarForm.php">Insertar producto</a>
        <a href="borrarForm.php">Borrar producto</a>
        <a href="buscarForm.php">Buscar productos por precio</a>
        <a href="comprarForm.php">Comprar producto</a>
        <a href="verCompras.php">Ver historial de compras</a>
    </div>
</body>

</html>
