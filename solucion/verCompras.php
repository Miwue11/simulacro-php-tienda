<?php
// EJERCICIO 9 - Leer compras.txt línea a línea y pintarlo en una lista
require_once "sesiones.php";
comprobar_sesion();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Historial de compras</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php
    require "cabecera.php";
    echo "<h3>Historial de compras</h3>";

    if (!file_exists("compras.txt")) {
        echo "<p>Todavía no hay compras.</p>";
    } else {
        $fichero = fopen("compras.txt", "r");
        echo "<ul>";
        while (!feof($fichero)) {
            $linea = fgets($fichero);
            if (trim($linea) != "") {          // la última línea viene vacía
                echo "<li>" . htmlspecialchars($linea) . "</li>";
            }
        }
        echo "</ul>";
        fclose($fichero);
    }

    echo "<a href='menu.php'>Volver</a>";
    ?>
</body>

</html>
