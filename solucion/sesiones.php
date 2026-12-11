<?php
// EJERCICIO 2 - Si no hay sesión iniciada, vuelve al login
function comprobar_sesion()
{
    session_start();
    if (!isset($_SESSION["usuario"])) {
        header("Location: login.php?redirigido=true");
        exit;
    }
}
