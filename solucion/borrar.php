<?php
// EJERCICIO 6 - Procesa el borrado
require_once "sesiones.php";
require_once "bd.php";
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
    <?php
    require "cabecera.php";

    $bd = conectar();
    $sentencia = $bd->prepare("DELETE FROM productos WHERE Id = ?");
    $sentencia->execute(array($_POST["id"]));

    if ($sentencia->rowCount() == 1) {
        echo "<p class='ok'>Producto borrado.</p>";
    } else {
        echo "<p class='error'>No existe ningún producto con ese Id.</p>";
    }

    $bd = null;
    echo "<a href='menu.php'>Volver</a>";
    ?>
</body>

</html>
