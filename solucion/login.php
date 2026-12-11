<?php
// EJERCICIO 1 - Login (formulario y proceso en el mismo fichero)
require_once "bd.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usu = comprobar_usuario($_POST["nombre"], $_POST["clave"]);
    if ($usu === FALSE) {
        $error = TRUE;
    } else {
        session_start();
        $_SESSION["usuario"] = $usu;                                    // Id, Nombre y Saldo
        setcookie("ultimo_usuario", $usu["Nombre"], time() + 3600 * 24 * 7);   // cookie de 7 días
        header("Location: menu.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <h2>Tienda</h2>
    <h3>Iniciar sesión</h3>

    <?php
    if (isset($_COOKIE["ultimo_usuario"])) {
        echo "<p>Hola de nuevo, " . htmlspecialchars($_COOKIE["ultimo_usuario"]) . "</p>";
    }
    if (isset($_GET["redirigido"])) {
        echo "<p class='error'>Haga login para continuar</p>";
    }
    if (isset($error)) {
        echo "<p class='error'>Usuario o contraseña incorrectos</p>";
    }
    ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <p>Nombre: <input type="text" name="nombre" required
                value="<?php if (isset($_COOKIE["ultimo_usuario"])) echo htmlspecialchars($_COOKIE["ultimo_usuario"]); ?>"></p>
        <p>Clave: <input type="password" name="clave" required></p>
        <button type="submit">Entrar</button>
    </form>
</body>

</html>
