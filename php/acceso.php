<?php
session_start();

include "../includes/conexion.php"; // Ajusta si tu ruta es diferente

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $usuario = $conexion->real_escape_string($usuario);
    $password = $conexion->real_escape_string($password);

    // COLUMNA 1: usuario
    // COLUMNA 2: contraseña  (CON Ñ)
    $sql = "SELECT * FROM usuario 
            WHERE usuario='$usuario' 
            AND contraseña='$password'
            LIMIT 1";

    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {

        $_SESSION['usuario'] = $usuario;

        header("Location: ../in.html"); // Página después del login
        exit;

    } else {
        echo "<script>
                alert('Usuario o contraseña incorrectos');
                window.location='../acceso.html';
              </script>";
    }
}
?>
