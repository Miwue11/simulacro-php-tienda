<?php
// EJERCICIO 5 - Procesa la inserción
require_once "sesiones.php";
require_once "bd.php";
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
    <?php
    require "cabecera.php";

    try {
        $bd = conectar();
        $sentencia = $bd->prepare("INSERT INTO productos (Nombre, Precio, Stock) VALUES (:nom, :pre, :sto)");
        $sentencia->execute(array(
            ":nom" => $_POST["nombre"],
            ":pre" => $_POST["precio"],
            ":sto" => $_POST["stock"]
        ));

        if ($sentencia->rowCount() == 1) {
            echo "<p class='ok'>Producto insertado con Id " . $bd->lastInsertId() . "</p>";
        } else {
            echo "<p class='error'>Error al insertar</p>";
        }
    } catch (PDOException $e) {
        echo "<p class='error'>Error: " . $e->getMessage() . "</p>";
    }

    $bd = null;
    echo "<a href='menu.php'>Volver</a>";
    ?>
</body>

</html>
