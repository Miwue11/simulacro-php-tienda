<?php
// EJERCICIO 7 - Formulario de búsqueda
require_once "sesiones.php";
comprobar_sesion();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Buscar productos</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php require "cabecera.php"; ?>
    <h3>Buscar productos por precio</h3>
    <form action="buscar.php" method="post">
        <p>Precio máximo: <input type="number" name="max" step="0.01" min="0" required></p>
        <button type="submit">Buscar</button>
    </form>
    <a href="menu.php">Volver</a>
</body>

</html>
