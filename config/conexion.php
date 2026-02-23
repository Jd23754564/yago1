<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$bbdd = "gestion_pedidos";

$conexion = mysqli_connect($servidor, $usuario, $password, $bbdd);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

mysqli_set_charset($conexion, "utf8");
?>
