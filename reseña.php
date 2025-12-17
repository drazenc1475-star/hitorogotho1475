<?php
// Incluir tu conexión existente
require_once 'includes/conexion.php';

// Función para guardar una nueva reseña
function guardarReseña($nombre, $calificacion, $comentario) {
    global $conexion; // Tu variable $conexion ya existe
    
    // Limpiar datos para prevenir inyección SQL
    $nombre = $conexion->real_escape_string($nombre);
    $calificacion = (int)$calificacion;
    $comentario = $conexion->real_escape_string($comentario);
    
    // Query para insertar la reseña
    $sql = "INSERT INTO reseñas (nombre, calificacion, comentario) 
            VALUES ('$nombre', $calificacion, '$comentario')";
    
    return $conexion->query($sql);
}

// Función para obtener las últimas 3 reseñas activas
function obtenerUltimasReseñas() {
    global $conexion;
    
    $sql = "SELECT nombre, calificacion, comentario, fecha 
            FROM reseñas 
            WHERE estado = 'activa' 
            ORDER BY fecha DESC 
            LIMIT 3";
    
    $resultado = $conexion->query($sql);
    
    $reseñas = [];
    if ($resultado && $resultado->num_rows > 0) {
        while ($fila = $resultado->fetch_assoc()) {
            $reseñas[] = $fila;
        }
    }
    return $reseñas;
}

// Función para obtener el promedio de calificaciones
function obtenerPromedioCalificaciones() {
    global $conexion;
    
    $sql = "SELECT AVG(calificacion) as promedio, COUNT(*) as total 
            FROM reseñas 
            WHERE estado = 'activa'";
    
    $resultado = $conexion->query($sql);
    
    if ($resultado && $fila = $resultado->fetch_assoc()) {
        return [
            'promedio' => round($fila['promedio'], 1),
            'total' => $fila['total']
        ];
    }
    
    return ['promedio' => 0, 'total' => 0];
}

// Procesar el formulario si se envió
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['nombre'], $_POST['calificacion'], $_POST['comentario'])) {
        $nombre = trim($_POST['nombre']);
        $calificacion = $_POST['calificacion'];
        $comentario = trim($_POST['comentario']);
        
        // Validaciones básicas
        if (!empty($nombre) && !empty($calificacion) && !empty($comentario)) {
            if (guardarReseña($nombre, $calificacion, $comentario)) {
                $mensaje_exito = "¡Tu reseña se ha guardado exitosamente!";
                // Recargar datos después de guardar
                $ultimas_reseñas = obtenerUltimasReseñas();
                $estadisticas = obtenerPromedioCalificaciones();
            } else {
                $mensaje_error = "Error al guardar la reseña. Intenta nuevamente.";
            }
        } else {
            $mensaje_error = "Por favor, completa todos los campos requeridos.";
        }
    }
}

// Obtener datos para mostrar (solo si no se acaba de guardar una reseña)
if (!isset($ultimas_reseñas)) {
    $ultimas_reseñas = obtenerUltimasReseñas();
}
if (!isset($estadisticas)) {
    $estadisticas = obtenerPromedioCalificaciones();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reseñas - Xonacatlán Interactivo</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        :root {
            --color-rojo: #630a10;
            --color-amarillo: #f9d423;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 80px;
        }
        
        /* BARRA DE NAVEGACIÓN - usa la misma que tu página principal */
        .navbar-xona {
            background-color: var(--color-rojo) !important;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            height: 70px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        .navbar-xona .navbar-brand,
        .navbar-xona .nav-link {
            color: var(--color-amarillo) !important;
            font-weight: 500;
        }
        
        .navbar-xona .nav-link:hover {
            color: #ffeb3b !important;
            background-color: rgba(153, 27, 27, 0.3);
            border-radius: 5px;
        }
        
        .btn-xona {
            background-color: var(--color-amarillo) !important;
            color: var(--color-rojo) !important;
            border: 2px solid var(--color-rojo) !important;
            font-weight: 600;
        }
        
        .btn-xona:hover {
            background-color: #e6c21f !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .star-rating .star {
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .star-rating .star:hover {
            transform: scale(1.2);
        }
        
        .review-card {
            border-left: 4px solid var(--color-rojo);
            transition: all 0.3s;
            height: 100%;
        }
        
        .review-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(99, 10, 16, 0.1);
        }
        
        .card-promedio {
            border: 2px solid var(--color-rojo);
            background: linear-gradient(135deg, #fff 0%, #f9f9f9 100%);
        }
    </style>
</head>
<body>
    <!-- Barra de Navegación - COPIAR LA MISMA DE TU PÁGINA PRINCIPAL -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-xona">
        <div class="container">
            <a class="navbar-brand" href="in.html">
                <i class="fas fa-map-marked-alt me-2"></i>
                <strong>Xonacatlán Interactivo</strong>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="in.html"><i class="fas fa-home me-1"></i> Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="historia.html"><i class="fas fa-book me-1"></i> Historias</a></li>
                    <li class="nav-item"><a class="nav-link" href="NuestrosSitios.html"><i class="fas fa-map-pin me-1"></i> Sitios</a></li>
                    <li class="nav-item"><a class="nav-link" href="arte.html"><i class="fas fa-utensils me-1"></i> Cultura</a></li>
                    <li class="nav-item"><a class="nav-link active" href="reseña.php"><i class="fas fa-comment-dots me-1"></i> Reseñas</a></li>
                    <li class="nav-item"><a class="nav-link" href="ventas1.html"><i class="fas fa-shopping-cart me-1"></i> Carrito</a></li>
                    <li class="nav-item"><a class="nav-link" href="acercade.html"><i class="fas fa-info-circle me-1"></i> Acerca de</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Mensajes de éxito/error -->
        <?php if (isset($mensaje_exito)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo $mensaje_exito; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php elseif (isset($mensaje_error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo $mensaje_error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Resumen de Calificación -->
        <div class="card card-promedio mb-5 shadow">
            <div class="card-body py-4">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <h2 class="text-dark mb-3">Calificación Promedio</h2>
                        <div class="display-1 fw-bold text-primary"><?php echo $estadisticas['promedio']; ?><span class="fs-4 text-muted">/5.0</span></div>
                        <div class="star-rating mb-3">
                            <?php
                            $promedio = $estadisticas['promedio'];
                            for ($i = 1; $i <= 5; $i++):
                                $icon = ($i <= $promedio) ? 'fas fa-star' : 'far fa-star';
                                $color = ($i <= floor($promedio)) ? 'text-warning' : 'text-secondary';
                            ?>
                            <i class="<?php echo $icon; ?> fa-2x <?php echo $color; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="text-muted"><i class="fas fa-users me-1"></i> Basado en <?php echo $estadisticas['total']; ?> reseñas</p>
                    </div>
                    <div class="col-md-6 text-center">
                        <button class="btn btn-xona btn-lg px-5 py-3" data-bs-toggle="modal" data-bs-target="#resenaModal">
                            <i class="fas fa-pen me-2"></i> Compartir Mi Experiencia
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Últimas 3 Reseñas -->
        <h2 class="mb-4 text-dark border-bottom pb-3">
            <i class="fas fa-comments me-2"></i>Últimas Reseñas
        </h2>
        
        <div class="row g-4">
            <?php if (empty($ultimas_reseñas)): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center py-4">
                        <i class="fas fa-info-circle fa-2x mb-3"></i>
                        <h4>Aún no hay reseñas</h4>
                        <p>¡Sé el primero en compartir tu experiencia en Xonacatlán!</p>
                        <button class="btn btn-xona mt-2" data-bs-toggle="modal" data-bs-target="#resenaModal">
                            <i class="fas fa-pen me-2"></i> Escribir Primera Reseña
                        </button>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($ultimas_reseñas as $resena): ?>
                <div class="col-md-4">
                    <div class="card review-card shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title text-primary mb-0">
                                    <i class="fas fa-user-circle me-2"></i><?php echo htmlspecialchars($resena['nombre']); ?>
                                </h5>
                                <div class="star-rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <?php if ($i <= $resena['calificacion']): ?>
                                            <i class="fas fa-star text-warning"></i>
                                        <?php else: ?>
                                            <i class="far fa-star text-secondary"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p class="card-text flex-grow-1"><?php echo nl2br(htmlspecialchars($resena['comentario'])); ?></p>
                            <div class="mt-3 pt-3 border-top">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    <?php echo date('d/m/Y', strtotime($resena['fecha'])); ?>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Botón para ver todas las reseñas -->
        <?php if (!empty($ultimas_reseñas)): ?>
        <div class="text-center mt-5">
            <a href="todas_resenas.php" class="btn btn-outline-primary btn-lg">
                <i class="fas fa-list me-2"></i> Ver Todas las Reseñas
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Modal para Nueva Reseña -->
    <div class="modal fade" id="resenaModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" action="" id="formResena">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-edit me-2"></i>Comparte Tu Experiencia en Xonacatlán
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Nombre/Alias -->
                        <div class="mb-4">
                            <label for="nombre" class="form-label fw-bold">
                                <i class="fas fa-user me-1"></i>Tu Nombre o Alias
                            </label>
                            <input type="text" class="form-control form-control-lg" id="nombre" name="nombre" 
                                   placeholder="Ej: Juan Pérez, María G., Visitante feliz" required>
                            <div class="form-text">Puedes usar tu nombre real o un alias.</div>
                        </div>
                        
                        <!-- Calificación con Estrellas -->
                        <div class="mb-4">
                            <label class="form-label fw-bold d-block">
                                <i class="fas fa-star me-1"></i>Calificación
                            </label>
                            <div class="star-rating d-flex justify-content-center" id="starRating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="far fa-star fa-3x star mx-2" data-value="<?php echo $i; ?>"
                                   style="cursor: pointer; transition: all 0.2s;"></i>
                                <?php endfor; ?>
                            </div>
                            <div class="text-center mt-2">
                                <span id="rating-text" class="text-muted">Selecciona una calificación</span>
                            </div>
                            <input type="hidden" name="calificacion" id="calificacion" value="0" required>
                        </div>
                        
                        <!-- Comentario -->
                        <div class="mb-3">
                            <label for="comentario" class="form-label fw-bold">
                                <i class="fas fa-comment-dots me-1"></i>Tu Comentario
                            </label>
                            <textarea class="form-control" id="comentario" name="comentario" 
                                      rows="5" placeholder="Cuéntanos sobre tu visita: ¿Qué lugares conociste? ¿Qué te gustó más? ¿Recomendarías Xonacatlán a otros?" required></textarea>
                            <div class="form-text">Tu reseña será visible para todos los visitantes.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Cancelar
                        </button>
                        <button type="submit" class="btn btn-xona">
                            <i class="fas fa-paper-plane me-1"></i>Publicar Reseña
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container text-center">
            <p class="mb-0">© 2025 Xonacatlán Interactivo. Todas las reseñas son de visitantes reales.</p>
        </div>
    </footer>

    <script>
        // Sistema de Estrellas Interactivo
        const stars = document.querySelectorAll('.star');
        const calificacionInput = document.getElementById('calificacion');
        const ratingText = document.getElementById('rating-text');
        const ratingDescriptions = [
            "Selecciona una calificación",
            "Muy mala",
            "Mala",
            "Regular",
            "Buena",
            "Excelente"
        ];
        
        function updateStars(rating) {
            stars.forEach(star => {
                const starValue = parseInt(star.getAttribute('data-value'));
                if (starValue <= rating) {
                    star.classList.remove('far');
                    star.classList.add('fas', 'text-warning');
                } else {
                    star.classList.remove('fas', 'text-warning');
                    star.classList.add('far');
                }
            });
            
            calificacionInput.value = rating;
            ratingText.textContent = ratingDescriptions[rating];
            ratingText.className = rating > 0 ? 'fw-bold text-primary' : 'text-muted';
        }
        
        stars.forEach(star => {
            star.addEventListener('click', function() {
                const value = parseInt(this.getAttribute('data-value'));
                updateStars(value);
            });
            
            star.addEventListener('mouseover', function() {
                const hoverValue = parseInt(this.getAttribute('data-value'));
                stars.forEach(s => {
                    const starValue = parseInt(s.getAttribute('data-value'));
                    if (starValue <= hoverValue) {
                        s.classList.add('text-warning');
                    } else {
                        s.classList.remove('text-warning');
                    }
                });
            });
            
            star.addEventListener('mouseout', function() {
                const currentValue = parseInt(calificacionInput.value);
                updateStars(currentValue);
            });
        });
        
        // Validación antes de enviar
        document.getElementById('formResena').addEventListener('submit', function(e) {
            if (calificacionInput.value === '0') {
                e.preventDefault();
                alert('Por favor, selecciona una calificación con las estrellas.');
                return false;
            }
        });
        
        // Limpiar al cerrar modal
        document.getElementById('resenaModal').addEventListener('hidden.bs.modal', function () {
            updateStars(0);
            document.getElementById('formResena').reset();
        });
    </script>
</body>
</html>