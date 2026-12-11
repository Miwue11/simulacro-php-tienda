<?php
// EJERCICIO 8 - Compra con TRANSACCIÓN: quitar saldo al cliente + bajar stock del producto.
// O se hacen las dos cosas, o ninguna.
// EJERCICIO 9 - Si la compra va bien, se apunta en compras.txt
require_once "sesiones.php";
require_once "bd.php";
comprobar_sesion();

// Proceso ANTES del HTML para que la cabecera ya muestre el saldo actualizado
$idCliente = $_SESSION["usuario"]["Id"];
$bd = conectar();

// 1. Busco el producto para saber su nombre y su precio
$sentencia = $bd->prepare("SELECT * FROM productos WHERE Id = ?");
$sentencia->execute(array($_POST["id"]));

if ($sentencia->rowCount() == 0) {
    $mensaje = "<p class='error'>No existe ese producto.</p>";
} else {
    $prod = $sentencia->fetch();
    $precio = $prod["Precio"];

    try {
        $bd->beginTransaction();

        // 2. Quitar el saldo al cliente (solo si le llega)
        $s1 = $bd->prepare("UPDATE clientes SET Saldo = Saldo - ? WHERE Id = ? AND Saldo >= ?");
        $s1->execute(array($precio, $idCliente, $precio));

        // 3. Bajar el stock (solo si queda)
        $s2 = $bd->prepare("UPDATE productos SET Stock = Stock - 1 WHERE Id = ? AND Stock > 0");
        $s2->execute(array($prod["Id"]));

        if ($s1->rowCount() == 1 && $s2->rowCount() == 1) {
            $bd->commit();                                    // todo bien: se guardan los dos cambios
            $_SESSION["usuario"]["Saldo"] -= $precio;          // actualizo el saldo de la sesión
            $mensaje = "<p class='ok'>Has comprado " . $prod["Nombre"] . " por $precio €</p>";

            // EJERCICIO 9 - escribir al final del fichero (modo "a")
            $fichero = fopen("compras.txt", "a");
            fputs($fichero, date("d/m/Y H:i") . " - " . $_SESSION["usuario"]["Nombre"] . " compró " . $prod["Nombre"] . " por $precio €\n");
            fclose($fichero);
        } else {
            $bd->rollBack();                                  // algo falló: se deshace todo
            $mensaje = "<p class='error'>Compra cancelada: no tienes saldo suficiente o no queda stock.</p>";
        }
    } catch (PDOException $e) {
        $bd->rollBack();
        $mensaje = "<p class='error'>Error: " . $e->getMessage() . "</p>";
    }
}
$bd = null;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Comprar producto</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php
    require "cabecera.php";
    echo "<h3>Compra</h3>";
    echo $mensaje;
    echo "<a href='comprarForm.php'>Comprar otro</a> <a href='menu.php'>Volver</a>";
    ?>
</body>

</html>
