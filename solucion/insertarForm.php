<?php
// EJERCICIO 5 - Formulario de inserción
require_once "sesiones.php";
comprobar_sesion();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Insertar producto</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php require "cabecera.php"; ?>
    <h3>Insertar producto</h3>
    <form action="insertar.php" method="post">
        <p>Nombre: <input type="text" name="nombre" required></p>
        <p>Precio: <input type="number" name="precio" step="0.01" min="0" required></p>
        <p>Stock: <input type="number" name="stock" min="0" required></p>
        <button type="submit">Insertar</button>
    </form>
    <a href="menu.php">Volver</a>
</body>

</html>
