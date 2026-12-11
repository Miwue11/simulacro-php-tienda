<?php
// EJERCICIO 6 - Formulario de borrado
require_once "sesiones.php";
comprobar_sesion();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Borrar producto</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php require "cabecera.php"; ?>
    <h3>Borrar producto</h3>
    <form action="borrar.php" method="post">
        <p>Id del producto: <input type="number" name="id" required></p>
        <button type="submit">Borrar</button>
    </form>
    <a href="menu.php">Volver</a>
</body>

</html>
