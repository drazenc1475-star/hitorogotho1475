<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: text/plain");

require "xona.php";

echo "PHP funcionando ✔\n";

// Verificar datos
if (!isset($_POST['nombre'], $_POST['calificacion'], $_POST['comentario'])) {
    echo "❌ Faltan datos recibidos\n";
    print_r($_POST);
    exit;
}

$nombre = $_POST['nombre'];
$calificacion = $_POST['calificacion'];
$comentario = $_POST['comentario'];

echo "Datos recibidos:\n";
echo "Nombre: $nombre\n";
echo "Calificación: $calificacion\n";
echo "Comentario: $comentario\n";

// Query
$sql = "INSERT INTO reseñas (nombre, calificacion, comentario)
        VALUES ('$nombre', '$calificacion', '$comentario')";

if ($conexion->query($sql)) {
    echo "✔ Insertado correctamente";
} else {
    echo "❌ Error MySQL: " . $conexion->error;
}
?>
