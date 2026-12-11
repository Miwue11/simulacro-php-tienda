<?php
// EJERCICIO 7 - Consulta con parámetro: productos con precio menor o igual que el indicado
require_once "sesiones.php";
require_once "bd.php";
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
    <?php
    require "cabecera.php";

    $max = $_POST["max"];
    $bd = conectar();
    $sentencia = $bd->prepare("SELECT * FROM productos WHERE Precio <= ? ORDER BY Precio");
    $sentencia->execute(array($max));

    echo "<h3>Productos de $max € o menos</h3>";

    if ($sentencia->rowCount() == 0) {
        echo "<p class='error'>No hay productos con ese precio.</p>";
    } else {
        echo "<table>";
        echo "<tr><th>Nombre</th><th>Precio</th><th>Stock</th></tr>";
        foreach ($sentencia as $prod) {
            echo "<tr>
                    <td>" . $prod["Nombre"] . "</td>
                    <td>" . $prod["Precio"] . " €</td>
                    <td>" . $prod["Stock"] . "</td>
                  </tr>";
        }
        echo "</table>";
        echo "<p>Encontrados: " . $sentencia->rowCount() . "</p>";
    }

    $bd = null;
    echo "<a href='buscarForm.php'>Nueva búsqueda</a> <a href='menu.php'>Volver</a>";
    ?>
</body>

</html>
