<?php
// EJERCICIO 2 - Cerrar sesión
require_once "sesiones.php";
comprobar_sesion();

$_SESSION = [];                                  // 1. vaciar variables de sesión
setcookie(session_name(), "", time() - 1000, "/");   // 2. borrar la cookie de sesión
session_destroy();                               // 3. destruir la sesión

header("Location: login.php");
exit;
