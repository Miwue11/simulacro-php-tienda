<?php
// EJERCICIO 4 - Listado de productos en tabla
require_once "sesiones.php";
require_once "bd.php";
comprobar_sesion();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Productos</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php
    require "cabecera.php";

    $bd = conectar();
    $result = $bd->query("SELECT * FROM productos");

    echo "<h3>Lista de productos</h3>";
    echo "<table>";
    echo "<tr><th>Id</th><th>Nombre</th><th>Precio</th><th>Stock</th></tr>";
    foreach ($result as $prod) {
        echo "<tr>
                <td>" . $prod["Id"] . "</td>
                <td>" . $prod["Nombre"] . "</td>
                <td>" . $prod["Precio"] . " €</td>
                <td>" . $prod["Stock"] . "</td>
              </tr>";
    }
    echo "</table>";
    echo "<p>Total: " . $result->rowCount() . " productos</p>";

    $bd = null;
    echo "<a href='menu.php'>Volver</a>";
    ?>
</body>

</html>
