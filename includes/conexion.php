<?php
$conexion = new mysqli("localhost", "root", "", "mapa_interactivo");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Si quieres verificar que funciona, puedes descomentar esto:
// echo "Conexión exitosa";
?>
