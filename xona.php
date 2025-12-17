<?php
$host = "localhost";
$user = "root";        // tu usuario
$pass = "";            // tu contraseña
$db   = "reseña";  // tu base de datos

$conexion = new mysqli($host, $user, $pass, $db);

if ($conexion->connect_error) {
    die(json_encode([
        "status" => "error",
        "message" => "Error de conexión: " . $conexion->connect_error
    ]));
}

$conexion->set_charset("utf8");
?>
