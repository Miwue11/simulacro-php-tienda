<!-- EJERCICIO 3 - Cabecera: se incluye con require "cabecera.php" dentro del <body> -->
<header>
    Usuario: <b><?php echo htmlspecialchars($_SESSION["usuario"]["Nombre"]); ?></b>
    | Saldo: <?php echo number_format($_SESSION["usuario"]["Saldo"], 2); ?> €
    <a href="menu.php">Menú</a>
    <a href="logout.php">Cerrar sesión</a>
</header>
