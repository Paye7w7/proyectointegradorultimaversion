<?php
// ============================================
// ARCHIVO ÚNICO: Favoritos (Huésped)
// ============================================

require_once '../../config/conexion.php';

// Iniciar sesión
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario sea huésped (rol 2)
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 2) {
    header('Location: ../../index.php');
    exit();
}

// ============================================
// PROCESAR ACCIONES
// ============================================

$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

$conn = obtenerConexion();
$id_usuario = $_SESSION['usuario']['id_usuario'];

// AGREGAR A FAVORITOS
if ($action == 'add' && $id) {
    // Verificar que el hotel existe
    $check_hotel = $conn->prepare("SELECT id_hotel, nombre FROM hoteles WHERE id_hotel = ? AND activo = 1");
    $check_hotel->bind_param("i", $id);
    $check_hotel->execute();
    $hotel = $check_hotel->get_result()->fetch_assoc();

    if ($hotel) {
        // Intentar agregar a favoritos
        $query = "INSERT IGNORE INTO favoritos (id_usuario, id_hotel, fecha_agregado) VALUES (?, ?, NOW())";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ii", $id_usuario, $id);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $_SESSION['success'] = "Hotel agregado a favoritos";
        } else {
            $_SESSION['error'] = "El hotel ya está en tus favoritos";
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = "Hotel no encontrado";
    }

    $check_hotel->close();
    header('Location: favoritos.php');
    exit();
}

// QUITAR DE FAVORITOS
if ($action == 'remove' && $id) {
    $query = "DELETE FROM favoritos WHERE id_favorito = ? AND id_usuario = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $id, $id_usuario);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $_SESSION['success'] = "Hotel eliminado de favoritos";
    } else {
        $_SESSION['error'] = "No se pudo eliminar el favorito";
    }

    $stmt->close();
    header('Location: favoritos.php');
    exit();
}

// LIMPIAR TODOS LOS FAVORITOS
if ($action == 'clear') {
    $query = "DELETE FROM favoritos WHERE id_usuario = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_usuario);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Todos los favoritos han sido eliminados";
    } else {
        $_SESSION['error'] = "Error al limpiar favoritos";
    }

    $stmt->close();
    header('Location: favoritos.php');
    exit();
}

// ============================================
// OBTENER FAVORITOS DEL USUARIO
// ============================================

$favoritos = [];
$query = "SELECT f.id_favorito, f.fecha_agregado, 
                 h.id_hotel, h.nombre as hotel_nombre, h.imagen, h.comunidad, h.informacion,
                 (SELECT COUNT(*) FROM habitaciones WHERE id_hotel = h.id_hotel AND activo = 1) as total_habitaciones,
                 (SELECT MIN(precio_noche) FROM habitaciones WHERE id_hotel = h.id_hotel AND activo = 1) as precio_desde
          FROM favoritos f
          JOIN hoteles h ON f.id_hotel = h.id_hotel
          WHERE f.id_usuario = ? AND h.activo = 1
          ORDER BY f.fecha_agregado DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();
$favoritos = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$total_favoritos = count($favoritos);

// Obtener hoteles recomendados (los más populares)
$recomendados = [];
$recomendados_query = "SELECT h.id_hotel, h.nombre, h.imagen, h.comunidad,
                       COUNT(f.id_favorito) as total_favoritos
                       FROM hoteles h
                       LEFT JOIN favoritos f ON h.id_hotel = f.id_hotel
                       WHERE h.activo = 1
                       GROUP BY h.id_hotel
                       ORDER BY total_favoritos DESC, h.nombre ASC
                       LIMIT 4";
$recomendados_result = $conn->query($recomendados_query);
if ($recomendados_result) {
    $recomendados = $recomendados_result->fetch_all(MYSQLI_ASSOC);
}

$conn->close();

// ============================================
// VISTA HTML
// ============================================
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Hoteles Favoritos - Alojate</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --color-primary: #F2CF1D;
            --color-secondary: #F28C0F;
            --color-accent: #D96F32;
            --color-dark: #8C2703;
            --color-darker: #591902;
            --color-light: #FFF8E7;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar-custom {
            background: linear-gradient(135deg, var(--color-darker), var(--color-dark));
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            color: var(--color-primary) !important;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .main-content {
            padding: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-header {
            background: white;
            padding: 25px 30px;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            border-left: 5px solid var(--color-primary);
        }

        .stats-card {
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            color: var(--color-darker);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(242, 207, 29, 0.3);
        }

        .favorito-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid rgba(217, 111, 50, 0.1);
        }

        .favorito-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(89, 25, 2, 0.15);
        }

        .hotel-imagen {
            height: 200px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .hotel-imagen::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50px;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.5), transparent);
        }

        .favorito-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.9);
            color: var(--color-darker);
            padding: 8px 12px;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
            backdrop-filter: blur(5px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            z-index: 2;
        }

        .favorito-badge i {
            color: #ff4757;
        }

        .hotel-info {
            padding: 20px;
        }

        .hotel-nombre {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--color-darker);
            margin-bottom: 8px;
        }

        .hotel-ubicacion {
            color: #6c757d;
            font-size: 0.95rem;
            margin-bottom: 12px;
        }

        .hotel-ubicacion i {
            color: var(--color-primary);
        }

        .hotel-descripcion {
            color: #495057;
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .hotel-stats {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
            margin-bottom: 15px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-weight: 700;
            color: var(--color-darker);
            font-size: 1.1rem;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.8rem;
        }

        .precio-desde {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--color-secondary);
        }

        .btn-favorito {
            background: white;
            border: 2px solid #ff4757;
            color: #ff4757;
            border-radius: 25px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-favorito:hover {
            background: #ff4757;
            color: white;
        }

        .btn-favorito i {
            margin-right: 5px;
        }

        .btn-ver-hotel {
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            color: var(--color-darker);
            border: none;
            border-radius: 25px;
            padding: 8px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-ver-hotel:hover {
            transform: scale(1.05);
            color: white;
        }

        .empty-favorites {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        }

        .empty-icon {
            font-size: 5rem;
            color: #dee2e6;
            margin-bottom: 20px;
        }

        .recomendado-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid rgba(217, 111, 50, 0.1);
        }

        .recomendado-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(89, 25, 2, 0.1);
        }

        .recomendado-img {
            height: 120px;
            background-size: cover;
            background-position: center;
        }

        .recomendado-body {
            padding: 12px;
        }

        .recomendado-nombre {
            font-weight: 600;
            color: var(--color-darker);
            margin-bottom: 5px;
        }

        .recomendado-favoritos {
            color: #ff4757;
            font-size: 0.9rem;
        }

        .alert {
            border-radius: 10px;
            border: none;
            padding: 15px 20px;
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            border-left: 4px solid #28a745;
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            border-left: 4px solid #dc3545;
        }

        .fecha-agregado {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 5px;
        }

        .fecha-agregado i {
            color: var(--color-primary);
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <?php include '../partials/navbar.php'; ?>

    <div class="main-content">

        <!-- Mensajes -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i> <?php echo $_SESSION['success'];
                                                                unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $_SESSION['error'];
                                                                        unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Header con estadísticas -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-5 fw-bold" style="color: var(--color-darker);">
                        <i class="bi bi-heart-fill" style="color: #ff4757;"></i> Mis Hoteles Favoritos
                    </h1>
                    <p class="lead mb-0">Guarda tus hoteles preferidos y accede rápidamente a ellos</p>
                </div>
                <div class="col-md-4">
                    <div class="stats-card text-center">
                        <h3 class="display-4 fw-bold mb-0"><?php echo $total_favoritos; ?></h3>
                        <p class="mb-0">Hoteles guardados</p>
                        <?php if ($total_favoritos > 0): ?>
                            <a href="?action=clear" class="btn btn-sm btn-outline-dark mt-2" onclick="return confirm('¿Eliminar todos tus favoritos?')">
                                <i class="bi bi-trash"></i> Limpiar todos
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <?php if (empty($favoritos)): ?>
            <!-- Estado vacío -->
            <div class="empty-favorites">
                <div class="empty-icon">
                    <i class="bi bi-heart"></i>
                </div>
                <h3 class="mb-3" style="color: var(--color-darker);">No tienes hoteles favoritos</h3>
                <p class="text-muted mb-4">Explora nuestros hoteles y guarda tus preferidos para acceder rápidamente</p>
                <a href="buscar.php" class="btn btn-primary btn-lg">
                    <i class="bi bi-search"></i> Buscar Hoteles
                </a>
            </div>

            <!-- Hoteles recomendados -->
            <?php if (!empty($recomendados)): ?>
                <div class="mt-5">
                    <h3 class="mb-4" style="color: var(--color-darker);">
                        <i class="bi bi-star-fill" style="color: var(--color-primary);"></i>
                        Hoteles populares
                    </h3>
                    <div class="row g-4">
                        <?php foreach ($recomendados as $hotel): ?>
                            <div class="col-md-3">
                                <div class="recomendado-card">
                                    <div class="recomendado-img" style="background-image: url('../../img/hoteles/<?php echo $hotel['imagen'] ?? 'default.jpg'; ?>');"></div>
                                    <div class="recomendado-body">
                                        <div class="recomendado-nombre"><?php echo htmlspecialchars($hotel['nombre']); ?></div>
                                        <div class="recomendado-favoritos">
                                            <i class="bi bi-heart-fill"></i> <?php echo $hotel['total_favoritos']; ?> favoritos
                                        </div>
                                        <a href="hotel.php?id_hotel=<?php echo $hotel['id_hotel']; ?>" class="btn btn-sm btn-outline-primary mt-2 w-100">
                                            Ver hotel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        <?php else: ?>

            <!-- Grid de favoritos -->
            <div class="row g-4">
                <?php foreach ($favoritos as $favorito): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="favorito-card">
                            <div class="hotel-imagen" style="background-image: url('../../img/hoteles/<?php echo $favorito['imagen'] ?? 'default.jpg'; ?>');">
                                <div class="favorito-badge">
                                    <i class="bi bi-heart-fill"></i> Favorito
                                </div>
                            </div>

                            <div class="hotel-info">
                                <div class="fecha-agregado">
                                    <i class="bi bi-clock"></i> Agregado el <?php echo date('d/m/Y', strtotime($favorito['fecha_agregado'])); ?>
                                </div>

                                <h3 class="hotel-nombre"><?php echo htmlspecialchars($favorito['hotel_nombre']); ?></h3>

                                <div class="hotel-ubicacion">
                                    <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($favorito['comunidad'] ?? 'Ubicación no especificada'); ?>
                                </div>

                                <div class="hotel-descripcion">
                                    <?php echo htmlspecialchars(substr($favorito['informacion'] ?? 'Sin descripción', 0, 120)) . '...'; ?>
                                </div>

                                <div class="hotel-stats">
                                    <div class="stat-item">
                                        <div class="stat-value"><?php echo $favorito['total_habitaciones']; ?></div>
                                        <div class="stat-label">Habitaciones</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-value"><?php echo $favorito['precio_desde'] ? '$' . number_format($favorito['precio_desde'], 0) : 'N/A'; ?></div>
                                        <div class="stat-label">Desde</div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="hotel.php?id_hotel=<?php echo $favorito['id_hotel']; ?>" class="btn btn-ver-hotel">
                                        <i class="bi bi-eye"></i> Ver hotel
                                    </a>
                                    <a href="?action=remove&id=<?php echo $favorito['id_favorito']; ?>"
                                        class="btn btn-favorito"
                                        onclick="return confirm('¿Quitar este hotel de favoritos?')">
                                        <i class="bi bi-heartbreak"></i> Quitar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Botón para explorar más hoteles -->
            <div class="text-center mt-5">
                <a href="../huesped/index.php" class="btn btn-outline-primary btn-lg">
                    <i class="bi bi-plus-circle"></i> Explorar más hoteles
                </a>
            </div>

        <?php endif; ?>

    </div>

    <!-- Footer simple -->
    <footer class="bg-light text-center text-muted py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> Alojate - Todos los derechos reservados</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Auto-cerrar alertas
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 500);
            });
        }, 4000);
    </script>
</body>

</html>