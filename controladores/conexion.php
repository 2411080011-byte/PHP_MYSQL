<?php
//INFO DE MI BD:
$_servidor = "localhost";
$_usuario = "Jesus";
$_contra = "admin123";
$_bd = "ventas";

//Conexion con la base de datos
$conexion = new mysqli($_servidor, $_usuario, $_contra, $_bd);

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

?>