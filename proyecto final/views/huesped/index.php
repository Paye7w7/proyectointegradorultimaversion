<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 2) {
    header("Location: ../auth/login.php");
    exit();
}

$usuario = $_SESSION['usuario'];

require_once '../../config/conexion.php';
$conexion = obtenerConexion();

// Obtener los hoteles activos
// Filtros con GET
$conds = ["h.activo = 1"];
$tipos = '';
$params = [];

if (!empty($_GET['buscar'])) {
    $conds[] = "h.nombre LIKE ?";
    $tipos .= 's';
    $params[] = '%' . $_GET['buscar'] . '%';
}
if (!empty($_GET['comunidad'])) {
    $conds[] = "h.comunidad LIKE ?";
    $tipos .= 's';
    $params[] = '%' . $_GET['comunidad'] . '%';
}
if (!empty($_GET['servicio'])) {
    // Asegurar que sea array
    $serviciosSeleccionados = is_array($_GET['servicio']) ? $_GET['servicio'] : [$_GET['servicio']];

    // Sanitizar ids a enteros
    $serviciosSeleccionados = array_map('intval', $serviciosSeleccionados);

    // Generar la cantidad de servicios seleccionados para el HAVING
    $cantidadServicios = count($serviciosSeleccionados);

    // Esto agregamos al WHERE para filtrar hoteles que tengan todos los servicios seleccionados
    $conds[] = "h.id_hotel IN (
        SELECT hs.id_hotel
        FROM hoteles_servicios hs
        WHERE hs.id_servicio IN (" . implode(',', $serviciosSeleccionados) . ")
        GROUP BY hs.id_hotel
        HAVING COUNT(DISTINCT hs.id_servicio) = $cantidadServicios
    )";
}

// Después de obtener los hoteles, obtener los favoritos del usuario
$favoritos_usuario = [];
$stmt_fav = $conexion->prepare("SELECT id_hotel FROM favoritos WHERE id_usuario = ?");
$stmt_fav->bind_param("i", $usuario['id_usuario']);
$stmt_fav->execute();
$result_fav = $stmt_fav->get_result();
while ($row_fav = $result_fav->fetch_assoc()) {
    $favoritos_usuario[] = $row_fav['id_hotel'];
}
$stmt_fav->close();

$order = '';
if (isset($_GET['orden']) && $_GET['orden'] == 'pop') {
    $order = " ORDER BY COALESCE(avg_cal.pop,0) DESC";
}

// Consulta completa con calificación promedio
$sql = "
SELECT h.*, COALESCE(avg_cal.pop,0) AS promedio
FROM hoteles h
LEFT JOIN (
  SELECT hc.id_hotel, AVG(c.calificacion) AS pop
  FROM hoteles_comentario hc
  JOIN comentarios c ON hc.id_comentario=c.id_comentario AND c.activo=1
  GROUP BY hc.id_hotel
) avg_cal ON avg_cal.id_hotel=h.id_hotel
WHERE " . implode(' AND ', $conds) . "
" . $order;

$stmt = $conexion->prepare($sql);
if ($params) $stmt->bind_param($tipos, ...$params);
$stmt->execute();
$resultado = $stmt->get_result();


// Función para obtener ícono por nombre de servicio
function obtenerIconoServicio($nombre)
{
    $nombre = strtolower($nombre);
    if (strpos($nombre, 'wifi') !== false) return 'bi-wifi';
    if (strpos($nombre, 'restaurante') !== false) return 'bi-cup-hot';
    if (strpos($nombre, 'comedor') !== false) return 'bi-egg-fried';
    if (strpos($nombre, 'transporte') !== false) return 'bi-car-front';
    if (strpos($nombre, 'jardín') !== false || strpos($nombre, 'jardin') !== false) return 'bi-flower1';
    return 'bi-star';
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido - Sistema de reservas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #F2CF1D;
            --color-secondary: #F28C0F;
            --color-accent: #D96F32;
            --color-dark: #8C2703;
            --color-darker: #591902;
            --color-light: #FFF8E7;
            --color-bg: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            --color-white: #FFFFFF;
            --color-gray: #6c757d;
            --color-light-gray: #f8f9fa;
            --color-shadow: rgba(89, 25, 2, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--color-bg);
            color: var(--color-darker);
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--color-darker);
        }

        /* Profile section */
        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--color-primary);
            box-shadow: 0 4px 15px rgba(242, 207, 29, 0.3);
        }

        .profile-initials {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-darker);
            font-weight: 600;
            font-size: 1.8rem;
            border: 4px solid var(--color-primary);
            box-shadow: 0 4px 15px rgba(242, 207, 29, 0.3);
        }

        .welcome-section {
            background: var(--color-white);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 8px 30px var(--color-shadow);
            border: 1px solid rgba(217, 111, 50, 0.1);
        }

        .card {
            border: 1px solid rgba(217, 111, 50, 0.1);
            border-radius: 15px;
            box-shadow: 0 4px 20px var(--color-shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(89, 25, 2, 0.2);
        }

        .hotel-img {
            height: 220px;
            object-fit: cover;
            width: 100%;
            transition: transform 0.5s ease;
        }

        .card:hover .hotel-img {
            transform: scale(1.05);
        }

        .hotel-img-placeholder {
            height: 220px;
            background: linear-gradient(135deg, var(--color-light), #e9ecef);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-gray);
            font-size: 1rem;
        }

        .badge {
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 25px;
        }

        .badge i {
            margin-right: 6px;
        }

        .habitacion-img {
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
        }

        .modal-habitaciones .modal-body {
            max-height: 70vh;
            overflow-y: auto;
        }

        /* Estilos para el botón de IA - POSICIÓN MODIFICADA */
        .ia-reserva-btn {
            position: fixed;
            top: 600px;
            right: 20px;
            z-index: 1000;
            background: linear-gradient(135deg, var(--color-accent) 0%, var(--color-dark) 100%);
            border: none;
            border-radius: 50px;
            padding: 14px 24px;
            color: var(--color-light);
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            font-size: 15px;
            box-shadow: 0 8px 25px rgba(217, 111, 50, 0.4);
            transition: all 0.3s ease;
            animation: pulse 2s infinite;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .ia-reserva-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(217, 111, 50, 0.6);
            background: linear-gradient(135deg, var(--color-dark) 0%, var(--color-darker) 100%);
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 8px 25px rgba(217, 111, 50, 0.4);
            }

            50% {
                box-shadow: 0 8px 35px rgba(217, 111, 50, 0.8);
            }

            100% {
                box-shadow: 0 8px 25px rgba(217, 111, 50, 0.4);
            }
        }

        /* Estilos para el popup de IA */
        .ia-popup {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1050;
            background: var(--color-white);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 550px;
            width: 90%;
            display: none;
            overflow: hidden;
            border: 2px solid var(--color-primary);
        }

        .ia-popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            display: none;
            backdrop-filter: blur(5px);
        }

        .ia-popup-header {
            background: linear-gradient(135deg, var(--color-darker) 0%, var(--color-dark) 50%, var(--color-accent) 100%);
            color: var(--color-light);
            padding: 25px;
            border-radius: 18px 18px 0 0;
            position: relative;
            font-family: 'Playfair Display', serif;
        }

        .ia-popup-close {
            position: absolute;
            top: 20px;
            right: 25px;
            background: none;
            border: none;
            color: var(--color-light);
            font-size: 28px;
            cursor: pointer;
            transition: transform 0.3s ease;
            line-height: 1;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .ia-popup-close:hover {
            transform: scale(1.2);
            background: rgba(255, 255, 255, 0.1);
        }

        .ia-popup-body {
            padding: 35px;
            text-align: center;
            background: var(--color-light);
        }

        .ia-popup-icon {
            font-size: 56px;
            color: var(--color-primary);
            margin-bottom: 25px;
            display: inline-block;
            padding: 15px;
            background: rgba(242, 207, 29, 0.1);
            border-radius: 50%;
        }

        .ia-popup-btn {
            background: linear-gradient(135deg, var(--color-accent) 0%, var(--color-dark) 100%);
            border: none;
            border-radius: 25px;
            padding: 14px 35px;
            color: var(--color-light);
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            margin: 10px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 5px 20px rgba(217, 111, 50, 0.3);
        }

        .ia-popup-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(217, 111, 50, 0.5);
            background: linear-gradient(135deg, var(--color-dark) 0%, var(--color-darker) 100%);
        }

        .btn-outline-primary {
            border: 2px solid var(--color-accent);
            color: var(--color-accent);
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background: var(--color-accent);
            color: var(--color-light);
            transform: translateY(-2px);
        }

        /* Service filter cards */
        .service-card {
            background: var(--color-white);
            border: 2px solid rgba(217, 111, 50, 0.1);
            border-radius: 12px;
            padding: 20px 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
        }

        .service-card:hover {
            border-color: var(--color-accent);
            box-shadow: 0 8px 25px var(--color-shadow);
            transform: translateY(-5px);
        }

        .service-card.selected {
            background: linear-gradient(135deg, rgba(242, 207, 29, 0.1), rgba(217, 111, 50, 0.1));
            border-color: var(--color-primary);
            box-shadow: 0 8px 25px rgba(242, 207, 29, 0.2);
        }

        .service-card i {
            font-size: 28px;
            color: var(--color-accent);
            margin-bottom: 12px;
            transition: all 0.3s ease;
        }

        .service-card.selected i {
            color: var(--color-primary);
            transform: scale(1.1);
        }

        .check-icon {
            position: absolute;
            top: 12px;
            right: 12px;
            color: var(--color-primary);
            font-size: 20px;
            z-index: 10;
            background: var(--color-white);
            border-radius: 50%;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 10px rgba(242, 207, 29, 0.3);
        }

        /* Alert styling */
        .alert-warning {
            background: linear-gradient(135deg, rgba(242, 207, 29, 0.1), rgba(242, 140, 15, 0.1));
            border: 2px solid var(--color-primary);
            color: var(--color-darker);
            border-radius: 15px;
            padding: 1.2rem 1.5rem;
            font-weight: 500;
            backdrop-filter: blur(10px);
            font-family: 'Montserrat', sans-serif;
        }

        /* Form styling */
        .form-control,
        .form-select {
            border: 2px solid rgba(217, 111, 50, 0.2);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--color-accent);
            box-shadow: 0 0 0 3px rgba(217, 111, 50, 0.2);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--color-accent), var(--color-dark));
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(217, 111, 50, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--color-dark), var(--color-darker));
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(217, 111, 50, 0.4);
        }

        .btn-secondary {
            background: var(--color-light);
            color: var(--color-darker);
            border: 2px solid rgba(217, 111, 50, 0.2);
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: var(--color-primary);
            border-color: var(--color-primary);
            transform: translateY(-2px);
        }

        /* Rating stars */
        .rating-stars {
            color: var(--color-primary);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .ia-reserva-btn {
                top: auto;
                bottom: 20px;
                right: 20px;
                padding: 12px 20px;
                font-size: 14px;
            }

            .profile-img,
            .profile-initials {
                width: 100px;
                height: 100px;
                font-size: 1.5rem;
            }

            .welcome-section {
                padding: 1.5rem;
            }

            .hotel-img,
            .hotel-img-placeholder {
                height: 180px;
            }

            .ia-popup {
                width: 95%;
                max-width: 95%;
            }

            .ia-popup-body {
                padding: 25px;
            }
        }

        @media (max-width: 576px) {
            .ia-reserva-btn {
                bottom: 15px;
                right: 15px;
                padding: 10px 16px;
                font-size: 13px;
            }

            .ia-popup-btn {
                padding: 12px 25px;
                margin: 5px;
                font-size: 14px;
            }
        }

        /* Custom scrollbar */
        .modal-body::-webkit-scrollbar {
            width: 8px;
        }

        .modal-body::-webkit-scrollbar-track {
            background: var(--color-light);
            border-radius: 4px;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: var(--color-accent);
            border-radius: 4px;
        }

        .modal-body::-webkit-scrollbar-thumb:hover {
            background: var(--color-dark);
        }

        /* Text utilities */
        .text-accent {
            color: var(--color-accent) !important;
        }

        .text-primary-color {
            color: var(--color-primary) !important;
        }

        .text-gradient {
            background: linear-gradient(135deg, var(--color-primary), var(--color-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Hotel Cards */
        .hotels-section {
            padding: 3rem 0 5rem;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--color-darker);
            margin-bottom: 0;
        }

        .hotel-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .hotel-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .hotel-image {
            width: 100%;
            height: 280px;
            object-fit: cover;
            position: relative;
        }

        .hotel-image-placeholder {
            width: 100%;
            height: 280px;
            background: linear-gradient(135deg, var(--color-light) 0%, #f5f5f5 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-gray);
            font-size: 1.1rem;
        }

        .hotel-image-placeholder i {
            font-size: 3rem;
            color: var(--color-accent);
        }

        .hotel-body {
            padding: 2rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .hotel-title {
            font-size: 1.5rem;
            color: var(--color-darker);
            margin-bottom: 0.8rem;
            font-weight: 700;
            font-family: 'Playfair Display', serif;
        }

        .hotel-location {
            color: var(--color-accent);
            font-size: 0.95rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .hotel-description {
            color: var(--color-text-light);
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            flex-grow: 1;
        }

        .rating-section {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            padding: 0.8rem;
            background: var(--color-light);
            border-radius: 10px;
        }

        .rating-number {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--color-dark);
        }

        .stars {
            color: var(--color-primary);
        }

        .rating-count {
            color: var(--color-gray);
            font-size: 0.85rem;
        }

        .rooms-badge {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: var(--color-darker);
            padding: 0.6rem 1.2rem;
            border-radius: 10px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .services-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .service-badge {
            background: var(--color-light-gray);
            color: var(--color-dark);
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            border: 1px solid var(--color-border);
            font-family: 'Montserrat', sans-serif;
        }

        .hotel-footer {
            padding: 0 2rem 2rem;
            display: flex;
            gap: 1rem;
        }

        .btn-reserve {
            background: linear-gradient(135deg, var(--color-dark) 0%, var(--color-darker) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 1rem;
            font-weight: 600;
            flex: 1;
            transition: all 0.3s ease;
            font-family: 'Montserrat', sans-serif;
            text-decoration: none;
            text-align: center;
        }

        .btn-reserve:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(89, 25, 2, 0.3);
            color: white;
        }

        .btn-view {
            background: white;
            color: var(--color-dark);
            border: 2px solid var(--color-dark);
            border-radius: 12px;
            padding: 1rem;
            font-weight: 600;
            flex: 1;
            transition: all 0.3s ease;
            font-family: 'Montserrat', sans-serif;
        }

        .btn-view:hover {
            background: var(--color-dark);
            color: white;
        }

        .no-results {
            text-align: center;
            padding: 5rem 2rem;
            color: var(--color-gray);
        }

        .no-results i {
            font-size: 5rem;
            margin-bottom: 1.5rem;
            color: var(--color-light);
        }

        .no-results h3 {
            font-family: 'Playfair Display', serif;
            color: var(--color-darker);
            margin-bottom: 1rem;
        }

        .no-results p {
            color: var(--color-text-light);
            font-size: 1rem;
        }
    </style>
</head>

<body>
    <?php include '../partials/navbar.php'; ?>
    <?php include '../IA/chatbot.php'; ?>

    <!-- Botón flotante de IA para reservas - MODIFICADO para ir directamente -->
    <button class="ia-reserva-btn" onclick="irAIA()">
        <i class="bi bi-robot"></i>
        <span>IA Reservas</span>
    </button>

    <!-- Popup de IA -->
    <div class="ia-popup-overlay" id="iaPopupOverlay" onclick="cerrarPopupIA()"></div>
    <div class="ia-popup" id="iaPopup">
        <div class="ia-popup-header">
            <h4 class="mb-0"><i class="bi bi-robot me-2"></i>Asistente IA de Reservas</h4>
            <button class="ia-popup-close" onclick="cerrarPopupIA()">&times;</button>
        </div>
        <div class="ia-popup-body">
            <div class="ia-popup-icon">
                <i class="bi bi-stars"></i>
            </div>
            <h5 class="text-accent mb-3" style="font-family: 'Playfair Display', serif;">¡Ya está disponible nuestra IA para hacer reservas!</h5>
            <p class="text-muted mb-4" style="font-family: 'Montserrat', sans-serif;">
                Nuestra inteligencia artificial te ayudará a encontrar el hotel perfecto según tus preferencias,
                fechas disponibles y presupuesto. ¡Experimenta la reserva más fácil y rápida!
            </p>
            <div class="d-flex justify-content-center flex-wrap">
                <button class="ia-popup-btn" onclick="irAIA()">
                    <i class="bi bi-play-circle me-2"></i>Probar Ahora
                </button>
                <button class="btn btn-outline-primary" onclick="cerrarPopupIA()">
                    <i class="bi bi-clock me-2"></i>Recordar después
                </button>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['cancelacion']) && $_GET['cancelacion'] === 'exito'): ?>
        <div id="alert-cancelacion" class="alert alert-warning" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            Reserva cancelada exitosamente.
        </div>

        <script>
            // Esperar 2 segundos y ocultar el mensaje
            setTimeout(() => {
                const alertBox = document.getElementById('alert-cancelacion');
                if (alertBox) {
                    alertBox.style.transition = 'opacity 0.5s ease';
                    alertBox.style.opacity = '0';
                    setTimeout(() => alertBox.remove(), 500);
                }
            }, 2000);
        </script>
    <?php endif; ?>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <?php if (!empty($usuario['imagen'])): ?>
                            <img src="../../img/usuarios/<?php echo $usuario['imagen']; ?>" class="profile-img mb-3" alt="Foto de perfil">
                        <?php else: ?>
                            <div class="profile-initials mb-3">
                                <?php
                                $iniciales = substr($usuario['nombre'], 0, 1) . substr($usuario['apellido_paterno'], 0, 1);
                                echo strtoupper($iniciales);
                                ?>
                            </div>
                        <?php endif; ?>
                        <h4><?php echo htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido_paterno'] . ' ' . $usuario['apellido_materno']); ?></h4>
                        <p class="text-muted">Huésped</p>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="welcome-section">
                    <h1>Bienvenido, <?php echo htmlspecialchars($usuario['nombre']); ?></h1>
                    <p class="lead">Gracias por ser parte de nuestro sistema de hoteles.</p>
                    <p>Desde aquí podrás realizar reservas, ver tus estadías anteriores y gestionar tu perfil.</p>

                    <div class="mt-4">
                        <a href="mis-reservas.php" class="btn btn-primary me-2">
                            <i class="bi bi-calendar-check me-1"></i>Ver mis reservas
                        </a>
                        <a href="mis_pagos.php" class="btn btn-primary me-2">
                            <i class="bi bi-credit-card me-1"></i>Ver mis pagos
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!--este es el filtrado de busqueda y filtros para buscar hoteles-->
        <div class="row mb-4 mt-4">
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">Buscar por nombre</label>
                            <input type="text" name="buscar" class="form-control" placeholder="Nombre del hotel" value="<?= htmlspecialchars($_GET['buscar'] ?? '') ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Buscar por comunidad</label>
                            <input
                                type="text"
                                name="comunidad"
                                class="form-control"
                                placeholder="Escribe la comunidad"
                                value="<?= htmlspecialchars($_GET['comunidad'] ?? '') ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Orden</label>
                            <select name="orden" class="form-select">
                                <option value="">Por defecto</option>
                                <option value="pop" <?= (($_GET['orden'] ?? '') === 'pop') ? 'selected' : ''; ?>>Más populares</option>
                            </select>
                        </div>

                        <div class="col-md-1 d-grid">
                            <button type="submit" class="btn btn-primary">Filtrar</button>
                        </div>

                        <div class="col-md-1 d-grid">
                            <a href="index.php" class="btn btn-secondary">Limpiar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Filtro visual de servicios - versión compacta con íconos -->
        <h5 class="mb-3 text-accent">Personaliza tu viaje con estos servicios</h5>
        <div class="row g-2 position-relative">
            <?php
            $servicios = $conexion->query("SELECT id_servicio, nombre FROM servicios WHERE activo = 1 ORDER BY nombre ASC");

            // Obtener servicios seleccionados del query string
            $serviciosSeleccionados = [];
            if (isset($_GET['servicio'])) {
                if (is_array($_GET['servicio'])) {
                    $serviciosSeleccionados = array_map('intval', $_GET['servicio']);
                } else {
                    $serviciosSeleccionados = [intval($_GET['servicio'])];
                }
            }

            while ($s = $servicios->fetch_assoc()):
                $nombre = strtolower($s['nombre']);
                $icono = 'bi-star'; // ícono por defecto

                // Asignar íconos específicos
                if (strpos($nombre, 'wifi') !== false) $icono = 'bi-wifi';
                elseif (strpos($nombre, 'restaurante') !== false) $icono = 'bi-cup-hot';
                elseif (strpos($nombre, 'comida') !== false || strpos($nombre, 'comedor') !== false) $icono = 'bi-egg-fried';
                elseif (strpos($nombre, 'pet') !== false || strpos($nombre, 'mascota') !== false) $icono = 'bi-heart';
                elseif (strpos($nombre, 'fitness') !== false || strpos($nombre, 'gimnasio') !== false) $icono = 'bi-activity';
                elseif (strpos($nombre, 'spa') !== false) $icono = 'bi-gem';
                elseif (strpos($nombre, 'transporte') !== false) $icono = 'bi-car-front';
                elseif (strpos($nombre, 'jardin') !== false || strpos($nombre, 'jardín') !== false) $icono = 'bi-flower1';
                elseif (strpos($nombre, 'accesible') !== false) $icono = 'bi-person-wheelchair';

                $idServ = (int)$s['id_servicio'];
                $seleccionado = in_array($idServ, $serviciosSeleccionados);

                // Construir nuevo array de servicios para la URL
                $nuevosServicios = $serviciosSeleccionados;

                if ($seleccionado) {
                    $nuevosServicios = array_filter($nuevosServicios, fn($x) => $x !== $idServ);
                } else {
                    $nuevosServicios[] = $idServ;
                }

                // Construir query string
                $query = $_GET;
                $query['servicio'] = $nuevosServicios;
                $queryStrings = [];

                foreach ($query as $key => $val) {
                    if ($key === 'servicio' && is_array($val)) {
                        foreach ($val as $v) {
                            $queryStrings[] = urlencode($key) . '[]=' . urlencode($v);
                        }
                    } else {
                        $queryStrings[] = urlencode($key) . '=' . urlencode($val);
                    }
                }
                $url = '?' . implode('&', $queryStrings);
            ?>
                <div class="col-6 col-sm-4 col-md-3 col-lg-2 position-relative">
                    <a href="<?= $url ?>" class="text-decoration-none">
                        <div class="service-card <?= $seleccionado ? 'selected' : '' ?>">
                            <?php if ($seleccionado): ?>
                                <i class="bi bi-check-circle-fill check-icon"></i>
                            <?php endif; ?>
                            <i class="bi <?= $icono ?> fs-3 mb-2"></i>
                            <small class="text-dark d-block"><?= htmlspecialchars($s['nombre']) ?></small>
                        </div>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>

        <?php include 'hoteles_recomendados.php'; ?>

        <!-- Sección de Hoteles -->
        <section class="hotels-section">
            <div class="container">
                <div class="mb-5">
                    <h2 class="section-title">
                        <i class="bi bi-building me-2 text-accent"></i>
                        Hoteles Disponibles
                    </h2>
                </div>

                <div class="row g-4">
                    <?php if ($resultado && $resultado->num_rows > 0): ?>
                        <?php while ($hotel = $resultado->fetch_assoc()): ?>
                            <?php
                            $idHotel = $hotel['id_hotel'];
                            $es_favorito = in_array($idHotel, $favoritos_usuario);

                            // Obtener servicios del hotel
                            $stmtServicios = $conexion->prepare("
                        SELECT s.nombre 
                        FROM servicios s
                        INNER JOIN hoteles_servicios hs ON s.id_servicio = hs.id_servicio
                        WHERE hs.id_hotel = ? AND s.activo = 1
                    ");
                            $stmtServicios->bind_param("i", $idHotel);
                            $stmtServicios->execute();
                            $resultServicios = $stmtServicios->get_result();
                            $servicios = [];
                            while ($rowServicio = $resultServicios->fetch_assoc()) {
                                $servicios[] = $rowServicio['nombre'];
                            }

                            // Obtener cantidad de habitaciones disponibles
                            $stmtHabitaciones = $conexion->prepare("
                        SELECT COUNT(*) as total 
                        FROM habitaciones 
                        WHERE id_hotel = ? AND activo = 1 AND estado = 'libre'
                    ");
                            $stmtHabitaciones->bind_param("i", $idHotel);
                            $stmtHabitaciones->execute();
                            $resultHabitaciones = $stmtHabitaciones->get_result();
                            $totalHabitaciones = $resultHabitaciones->fetch_assoc()['total'];

                            // Obtener calificación promedio y cantidad de opiniones
                            $stmtCalificacion = $conexion->prepare("
                        SELECT AVG(c.calificacion) as promedio, COUNT(*) as total_opiniones
                        FROM comentarios c
                        INNER JOIN hoteles_comentario hc ON c.id_comentario = hc.id_comentario
                        WHERE hc.id_hotel = ? AND c.activo = 1
                    ");
                            $stmtCalificacion->bind_param("i", $idHotel);
                            $stmtCalificacion->execute();
                            $resultCalificacion = $stmtCalificacion->get_result();
                            $calificacionData = $resultCalificacion->fetch_assoc();
                            $calificacionPromedio = $calificacionData['promedio'];
                            $totalOpiniones = $calificacionData['total_opiniones'];
                            ?>

                            <div class="col-md-6 col-lg-4">
                                <div class="hotel-card position-relative">
                                    <!-- Botón de favoritos -->
                                    <div class="position-absolute top-0 end-0 m-3" style="z-index: 10;">
                                        <a href="favoritos.php?action=add&id=<?php echo $idHotel; ?>"
                                            class="btn <?php echo $es_favorito ? 'btn-danger' : 'btn-outline-danger'; ?> btn-sm rounded-circle p-2"
                                            style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: <?php echo $es_favorito ? '#ff4757' : 'white'; ?>; border: 2px solid #ff4757;"
                                            onclick="event.preventDefault(); agregarFavorito(<?php echo $idHotel; ?>, this);"
                                            title="<?php echo $es_favorito ? 'Quitar de favoritos' : 'Agregar a favoritos'; ?>">
                                            <i class="bi <?php echo $es_favorito ? 'bi-heart-fill' : 'bi-heart'; ?>" style="font-size: 1.2rem; color: <?php echo $es_favorito ? 'white' : '#ff4757'; ?>;"></i>
                                        </a>
                                    </div>

                                    <?php if (!empty($hotel['imagen'])): ?>
                                        <img src="../../img/hoteles/<?php echo $hotel['imagen']; ?>"
                                            class="hotel-image"
                                            alt="<?php echo htmlspecialchars($hotel['nombre']); ?>">
                                    <?php else: ?>
                                        <div class="hotel-image-placeholder">
                                            <i class="bi bi-building"></i>
                                        </div>
                                    <?php endif; ?>

                                    <div class="hotel-body">
                                        <h3 class="hotel-title"><?php echo htmlspecialchars($hotel['nombre']); ?></h3>

                                        <div class="hotel-location">
                                            <i class="bi bi-geo-alt-fill"></i>
                                            <?php echo htmlspecialchars($hotel['comunidad']); ?>
                                        </div>

                                        <p class="hotel-description">
                                            <?php
                                            $info = $hotel['informacion'];
                                            echo htmlspecialchars(strlen($info) > 120 ? substr($info, 0, 120) . '...' : $info);
                                            ?>
                                        </p>

                                        <?php if ($calificacionPromedio !== null): ?>
                                            <div class="rating-section">
                                                <span class="rating-number"><?php echo number_format($calificacionPromedio, 1); ?></span>
                                                <div class="stars">
                                                    <?php
                                                    $estrellasLlenas = floor($calificacionPromedio);
                                                    $mediaEstrella = ($calificacionPromedio - $estrellasLlenas) >= 0.5 ? 1 : 0;
                                                    $estrellasVacias = 5 - $estrellasLlenas - $mediaEstrella;

                                                    for ($i = 0; $i < $estrellasLlenas; $i++) {
                                                        echo '<i class="bi bi-star-fill"></i>';
                                                    }
                                                    if ($mediaEstrella) {
                                                        echo '<i class="bi bi-star-half"></i>';
                                                    }
                                                    for ($i = 0; $i < $estrellasVacias; $i++) {
                                                        echo '<i class="bi bi-star"></i>';
                                                    }
                                                    ?>
                                                </div>
                                                <span class="rating-count">(<?php echo $totalOpiniones; ?>)</span>
                                            </div>
                                        <?php else: ?>
                                            <div class="rating-section">
                                                <span class="text-muted">Sin calificaciones</span>
                                            </div>
                                        <?php endif; ?>

                                        <div class="rooms-badge">
                                            <i class="bi bi-door-open-fill"></i>
                                            <?php echo $totalHabitaciones; ?> habitaciones libres
                                        </div>

                                        <?php if (!empty($servicios)): ?>
                                            <div class="services-list">
                                                <?php foreach ($servicios as $servicio): ?>
                                                    <span class="service-badge">
                                                        <i class="bi <?php echo obtenerIconoServicio($servicio); ?>"></i>
                                                        <?php echo htmlspecialchars($servicio); ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="hotel-footer">
                                        <button class="btn btn-view"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalHabitaciones"
                                            data-hotel-id="<?php echo $idHotel; ?>"
                                            data-hotel-nombre="<?php echo htmlspecialchars($hotel['nombre']); ?>">
                                            Ver habitaciones
                                        </button>
                                        <a href="hotel.php?id_hotel=<?php echo $idHotel; ?>" class="btn btn-reserve">
                                            Ver hotel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="no-results">
                                <i class="bi bi-search"></i>
                                <h3>No se encontraron hoteles</h3>
                                <p>Intenta ajustar los filtros de búsqueda para ver más resultados</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Modal para mostrar habitaciones -->
        <div class="modal fade" id="modalHabitaciones" tabindex="-1" aria-labelledby="modalHabitacionesLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalHabitacionesLabel">Habitaciones disponibles</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="contenidoHabitaciones">
                            <div class="text-center my-5">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Cargando...</span>
                                </div>
                                <p>Cargando habitaciones...</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para mostrar habitaciones -->
    <div class="modal fade" id="modalHabitaciones" tabindex="-1" aria-labelledby="modalHabitacionesLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalHabitacionesLabel">Habitaciones disponibles</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="contenidoHabitaciones">
                        <div class="text-center my-5">
                            <div class="spinner-border text-primary-color" role="status">
                                <span class="visually-hidden">Cargando...</span>
                            </div>
                            <p>Cargando habitaciones...</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let popupCerradoManualmente = false;

        // Función para mostrar el popup de IA
        function mostrarPopupIA() {
            if (!popupCerradoManualmente) {
                document.getElementById('iaPopup').style.display = 'block';
                document.getElementById('iaPopupOverlay').style.display = 'block';
            }
        }

        // Función para cerrar el popup de IA
        function cerrarPopupIA() {
            document.getElementById('iaPopup').style.display = 'none';
            document.getElementById('iaPopupOverlay').style.display = 'none';
            popupCerradoManualmente = true;
        }

        // Función para ir a la IA de reservas
        function irAIA() {
            window.location.href = '../../ollama/public/index.php';
        }

        // Mostrar el popup automáticamente después de 3 segundos
        setTimeout(() => {
            mostrarPopupIA();
        }, 3000);

        // Manejar la apertura del modal
        document.addEventListener('DOMContentLoaded', function() {
            const modalHabitaciones = document.getElementById('modalHabitaciones');

            modalHabitaciones.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const hotelId = button.getAttribute('data-hotel-id');
                const hotelNombre = button.getAttribute('data-hotel-nombre');

                const modalTitle = modalHabitaciones.querySelector('.modal-title');
                modalTitle.textContent = `Habitaciones disponibles - ${hotelNombre}`;

                fetch(`../../controllers/habitacionesHuespedController.php?hotel_id=${hotelId}`)
                    .then(response => response.text())
                    .then(data => {
                        document.getElementById('contenidoHabitaciones').innerHTML = data;
                    })
                    .catch(error => {
                        document.getElementById('contenidoHabitaciones').innerHTML = `
                            <div class="alert alert-danger">
                                Error al cargar las habitaciones. Por favor, intente nuevamente.
                            </div>
                        `;
                        console.error('Error:', error);
                    });
            });

            modalHabitaciones.addEventListener('hidden.bs.modal', function() {
                document.getElementById('contenidoHabitaciones').innerHTML = `
                    <div class="text-center my-5">
                        <div class="spinner-border text-primary-color" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                        <p>Cargando habitaciones...</p>
                    </div>
                `;
            });
        });


        // Función para agregar/quitar favoritos sin recargar la página
        function agregarFavorito(hotelId, elemento) {
            event.preventDefault();

            fetch(`favoritos.php?action=toggle&id=${hotelId}`, {
                    method: 'GET'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Cambiar el ícono y color del botón
                        const icono = elemento.querySelector('i');
                        if (data.es_favorito) {
                            elemento.classList.remove('btn-outline-danger');
                            elemento.classList.add('btn-danger');
                            elemento.style.background = '#ff4757';
                            icono.classList.remove('bi-heart');
                            icono.classList.add('bi-heart-fill');
                            icono.style.color = 'white';
                            elemento.title = 'Quitar de favoritos';
                        } else {
                            elemento.classList.remove('btn-danger');
                            elemento.classList.add('btn-outline-danger');
                            elemento.style.background = 'white';
                            icono.classList.remove('bi-heart-fill');
                            icono.classList.add('bi-heart');
                            icono.style.color = '#ff4757';
                            elemento.title = 'Agregar a favoritos';
                        }

                        // Mostrar mensaje de éxito (opcional)
                        const alerta = document.createElement('div');
                        alerta.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3';
                        alerta.style.zIndex = '9999';
                        alerta.innerHTML = `
                <i class="bi bi-check-circle-fill me-2"></i>
                ${data.mensaje}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
                        document.body.appendChild(alerta);

                        setTimeout(() => {
                            alerta.remove();
                        }, 3000);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }


        // Función para agregar/quitar favoritos sin recargar la página
        function agregarFavorito(hotelId, elemento) {
            event.preventDefault();

            fetch(`toggle_favorito.php?action=toggle&id=${hotelId}`, {
                    method: 'GET'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Cambiar el ícono y color del botón
                        const icono = elemento.querySelector('i');
                        if (data.es_favorito) {
                            elemento.classList.remove('btn-outline-danger');
                            elemento.classList.add('btn-danger');
                            elemento.style.background = '#ff4757';
                            icono.classList.remove('bi-heart');
                            icono.classList.add('bi-heart-fill');
                            icono.style.color = 'white';
                            elemento.title = 'Quitar de favoritos';
                        } else {
                            elemento.classList.remove('btn-danger');
                            elemento.classList.add('btn-outline-danger');
                            elemento.style.background = 'white';
                            icono.classList.remove('bi-heart-fill');
                            icono.classList.add('bi-heart');
                            icono.style.color = '#ff4757';
                            elemento.title = 'Agregar a favoritos';
                        }

                        // Mostrar mensaje de éxito
                        const alerta = document.createElement('div');
                        alerta.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3';
                        alerta.style.zIndex = '9999';
                        alerta.innerHTML = `
                <i class="bi bi-check-circle-fill me-2"></i>
                ${data.mensaje}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
                        document.body.appendChild(alerta);

                        setTimeout(() => {
                            alerta.remove();
                        }, 3000);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }
    </script>
</body>

</html>