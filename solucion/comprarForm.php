<?php
// EJERCICIO 8 - Formulario de compra
require_once "sesiones.php";
comprobar_sesion();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Comprar producto</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php require "cabecera.php"; ?>
    <h3>Comprar producto</h3>
    <p>Mira el Id en el <a href="listar.php">listado de productos</a>.</p>
    <form action="comprar.php" method="post">
        <p>Id del producto: <input type="number" name="id" required></p>
        <button type="submit">Comprar</button>
    </form>
    <a href="menu.php">Volver</a>
</body>

</html>
