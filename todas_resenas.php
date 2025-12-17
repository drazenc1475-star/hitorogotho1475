<?php
require_once 'conexion.php';

// Obtener todas las reseñas
$sql = "SELECT nombre, calificacion, comentario, fecha 
        FROM reseñas 
        WHERE estado = 'activa' 
        ORDER BY fecha DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todas las Reseñas - Xonacatlán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h1 class="text-center mb-4">Todas las Reseñas</h1>
        
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <a href="reseña.php" class="btn btn-primary mb-3">
                    <i class="fas fa-arrow-left me-2"></i> Volver
                </a>
                
                <?php if ($resultado && $resultado->num_rows > 0): ?>
                    <?php while ($resena = $resultado->fetch_assoc()): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <h5><?php echo htmlspecialchars($resena['nombre']); ?></h5>
                                <div>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <?php if ($i <= $resena['calificacion']): ?>
                                            <i class="fas fa-star text-warning"></i>
                                        <?php else: ?>
                                            <i class="far fa-star text-secondary"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p class="mt-2"><?php echo nl2br(htmlspecialchars($resena['comentario'])); ?></p>
                            <small class="text-muted">
                                <?php echo date('d/m/Y H:i', strtotime($resena['fecha'])); ?>
                            </small>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="alert alert-info">No hay reseñas para mostrar.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>