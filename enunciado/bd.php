<?php
// FUNCIONES AUXILIARES (te las da el profesor, no hay que tocarlas)

date_default_timezone_set("Europe/Madrid");

/* Devuelve la conexión a la base de datos tienda */
function conectar()
{
    $cadena_conexion = "mysql:dbname=tienda;host=127.0.0.1";
    $usuario = "root";
    $pdw = "";
    $bd = new PDO($cadena_conexion, $usuario, $pdw);
    $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $bd;
}

/* Comprueba nombre y clave en la tabla clientes.
   Devuelve un array con Id, Nombre y Saldo, o FALSE si no coinciden */
function comprobar_usuario($nombre, $clave)
{
    $bd = conectar();
    $sentencia = $bd->prepare("SELECT Id, Nombre, Saldo FROM clientes WHERE Nombre = :nom AND Clave = :clav");
    $sentencia->execute(array(":nom" => $nombre, ":clav" => $clave));
    if ($sentencia->rowCount() == 1) {
        return $sentencia->fetch();
    }
    return FALSE;
}
