<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

$usuario = $_SESSION['usuario'];

// Conexión a la base de datos
require_once '../../config/conexion.php';
$conexion = obtenerConexion();

// Obtener estadísticas del hotel del administrador
$id_usuario = $usuario['id_usuario'];

// 1. Obtener el hotel del administrador
$sql_hotel = "SELECT id_hotel, nombre FROM hoteles WHERE id_usuario = ? AND activo = 1 LIMIT 1";
$stmt_hotel = $conexion->prepare($sql_hotel);
$stmt_hotel->bind_param("i", $id_usuario);
$stmt_hotel->execute();
$result_hotel = $stmt_hotel->get_result();
$hotel = $result_hotel->fetch_assoc();
$id_hotel = $hotel ? $hotel['id_hotel'] : null;

// Inicializar estadísticas
$estadisticas = [
    'total_reservas' => 0,
    'reservas_activas' => 0,
    'total_habitaciones' => 0,
    'habitaciones_libres' => 0,
    'total_comentarios' => 0,
    'calificacion_promedio' => 0,
    'ganancias_totales' => 0,
    'ganancias_mes_actual' => 0,
    'pagos_pendientes' => 0
];

// Datos para el gráfico (últimos 6 meses)
$meses_grafico = [];
$reservas_grafico = [];
$ganancias_grafico = [];

if ($id_hotel) {
    // 2. Estadísticas de reservas
    $sql_reservas = "SELECT 
        COUNT(*) as total_reservas,
        SUM(CASE WHEN r.activo = 1 AND r.estado = 'realizada' THEN 1 ELSE 0 END) as reservas_activas
        FROM reservas r
        INNER JOIN habitaciones h ON r.id_habitacion = h.id_habitacion
        WHERE h.id_hotel = ? AND r.activo = 1";

    $stmt_reservas = $conexion->prepare($sql_reservas);
    $stmt_reservas->bind_param("i", $id_hotel);
    $stmt_reservas->execute();
    $result_reservas = $stmt_reservas->get_result();
    $reservas_data = $result_reservas->fetch_assoc();

    if ($reservas_data) {
        $estadisticas['total_reservas'] = $reservas_data['total_reservas'] ?: 0;
        $estadisticas['reservas_activas'] = $reservas_data['reservas_activas'] ?: 0;
    }

    // 3. Estadísticas de habitaciones
    $sql_habitaciones = "SELECT 
        COUNT(*) as total_habitaciones,
        SUM(CASE WHEN estado = 'libre' THEN 1 ELSE 0 END) as habitaciones_libres
        FROM habitaciones 
        WHERE id_hotel = ? AND activo = 1";

    $stmt_habitaciones = $conexion->prepare($sql_habitaciones);
    $stmt_habitaciones->bind_param("i", $id_hotel);
    $stmt_habitaciones->execute();
    $result_habitaciones = $stmt_habitaciones->get_result();
    $habitaciones_data = $result_habitaciones->fetch_assoc();

    if ($habitaciones_data) {
        $estadisticas['total_habitaciones'] = $habitaciones_data['total_habitaciones'] ?: 0;
        $estadisticas['habitaciones_libres'] = $habitaciones_data['habitaciones_libres'] ?: 0;
    }

    // 4. Estadísticas de comentarios
    $sql_comentarios = "SELECT 
        COUNT(*) as total_comentarios,
        AVG(c.calificacion) as calificacion_promedio
        FROM comentarios c
        INNER JOIN hoteles_comentario hc ON c.id_comentario = hc.id_comentario
        WHERE hc.id_hotel = ? AND c.activo = 1";

    $stmt_comentarios = $conexion->prepare($sql_comentarios);
    $stmt_comentarios->bind_param("i", $id_hotel);
    $stmt_comentarios->execute();
    $result_comentarios = $stmt_comentarios->get_result();
    $comentarios_data = $result_comentarios->fetch_assoc();

    if ($comentarios_data) {
        $estadisticas['total_comentarios'] = $comentarios_data['total_comentarios'] ?: 0;
        $estadisticas['calificacion_promedio'] = $comentarios_data['calificacion_promedio'] ? number_format($comentarios_data['calificacion_promedio'], 1) : '0.0';
    }

    // 5. Estadísticas de ganancias (convertir a Bolivianos)
    $tasa_cambio = 6.96; // 1 USD = 6.96 BOB (tasa aproximada)
    $sql_ganancias = "SELECT 
        SUM(r.monto_total) as ganancias_totales_usd,
        SUM(CASE WHEN MONTH(r.fecha_inicio) = MONTH(CURRENT_DATE()) 
                AND YEAR(r.fecha_inicio) = YEAR(CURRENT_DATE()) 
                AND r.estado = 'realizada' THEN r.monto_total ELSE 0 END) as ganancias_mes_actual_usd
        FROM reservas r
        INNER JOIN habitaciones h ON r.id_habitacion = h.id_habitacion
        WHERE h.id_hotel = ? AND r.activo = 1 AND r.estado = 'realizada'";

    $stmt_ganancias = $conexion->prepare($sql_ganancias);
    $stmt_ganancias->bind_param("i", $id_hotel);
    $stmt_ganancias->execute();
    $result_ganancias = $stmt_ganancias->get_result();
    $ganancias_data = $result_ganancias->fetch_assoc();

    if ($ganancias_data) {
        $ganancias_totales_usd = $ganancias_data['ganancias_totales_usd'] ?: 0;
        $ganancias_mes_usd = $ganancias_data['ganancias_mes_actual_usd'] ?: 0;

        $estadisticas['ganancias_totales'] = number_format($ganancias_totales_usd * $tasa_cambio, 2);
        $estadisticas['ganancias_mes_actual'] = number_format($ganancias_mes_usd * $tasa_cambio, 2);
    }

    // 6. Pagos pendientes
    $sql_pagos = "SELECT COUNT(*) as pagos_pendientes
        FROM pagos p
        INNER JOIN reservas r ON p.id_reserva = r.id_reservas
        INNER JOIN habitaciones h ON r.id_habitacion = h.id_habitacion
        WHERE h.id_hotel = ? AND p.estado = 'pendiente' AND p.activo = 1";

    $stmt_pagos = $conexion->prepare($sql_pagos);
    $stmt_pagos->bind_param("i", $id_hotel);
    $stmt_pagos->execute();
    $result_pagos = $stmt_pagos->get_result();
    $pagos_data = $result_pagos->fetch_assoc();

    if ($pagos_data) {
        $estadisticas['pagos_pendientes'] = $pagos_data['pagos_pendientes'] ?: 0;
    }

    // 7. Obtener reservas recientes para el calendario
    $sql_reservas_recientes = "SELECT 
        r.id_reservas,
        r.fecha_inicio,
        r.fecha_fin,
        u.nombre as nombre_cliente,
        h.numero_habitacion,
        r.monto_total,
        r.estado
        FROM reservas r
        INNER JOIN habitaciones h ON r.id_habitacion = h.id_habitacion
        INNER JOIN usuarios u ON r.id_usuario = u.id_usuario
        WHERE h.id_hotel = ? AND r.activo = 1
        ORDER BY r.fecha_inicio DESC
        LIMIT 10";

    $stmt_reservas_recientes = $conexion->prepare($sql_reservas_recientes);
    $stmt_reservas_recientes->bind_param("i", $id_hotel);
    $stmt_reservas_recientes->execute();
    $result_reservas_recientes = $stmt_reservas_recientes->get_result();
    $reservas_recientes = [];

    while ($row = $result_reservas_recientes->fetch_assoc()) {
        $reservas_recientes[] = $row;
    }

    // 8. Datos para gráfico de últimos 6 meses
    $sql_grafico = "SELECT 
        DATE_FORMAT(r.fecha_inicio, '%Y-%m') as mes,
        MONTHNAME(r.fecha_inicio) as nombre_mes,
        COUNT(*) as total_reservas,
        SUM(r.monto_total) as ganancias_usd
        FROM reservas r
        INNER JOIN habitaciones h ON r.id_habitacion = h.id_habitacion
        WHERE h.id_hotel = ? 
        AND r.activo = 1 
        AND r.estado = 'realizada'
        AND r.fecha_inicio >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
        GROUP BY DATE_FORMAT(r.fecha_inicio, '%Y-%m'), MONTHNAME(r.fecha_inicio)
        ORDER BY mes";

    $stmt_grafico = $conexion->prepare($sql_grafico);
    $stmt_grafico->bind_param("i", $id_hotel);
    $stmt_grafico->execute();
    $result_grafico = $stmt_grafico->get_result();

    while ($row = $result_grafico->fetch_assoc()) {
        $meses_grafico[] = substr($row['nombre_mes'], 0, 3);
        $reservas_grafico[] = $row['total_reservas'];
        $ganancias_grafico[] = $row['ganancias_usd'] * $tasa_cambio;
    }

    // Si no hay datos de gráfico, mostrar últimos 6 meses vacíos
    if (empty($meses_grafico)) {
        $meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        $current_month = date('n') - 1;

        for ($i = 5; $i >= 0; $i--) {
            $index = ($current_month - $i + 12) % 12;
            $meses_grafico[] = $meses[$index];
            $reservas_grafico[] = 0;
            $ganancias_grafico[] = 0;
        }
    }
}

$conexion->close();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Sistema de Hoteles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --color-primary: #F2CF1D;
            --color-secondary: #F28C0F;
            --color-accent: #D96F32;
            --color-dark: #8C2703;
            --color-darker: #591902;
            --color-light: #FFF8E7;
            --color-bg: #f8f9fa;
            --color-white: #ffffff;
            --color-text: #333333;
            --color-text-light: #666666;
            --color-border: rgba(217, 111, 50, 0.1);
            --color-shadow: rgba(89, 25, 2, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--color-bg);
            color: var(--color-darker);
            min-height: 100vh;
        }

        /* Contenedor principal TWIN con límite */
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        @media (min-width: 1400px) {
            .dashboard-container {
                max-width: 1320px;
            }
        }

        /* Profile Section */
        .profile-section {
            background: linear-gradient(135deg, var(--color-darker) 0%, var(--color-dark) 50%, var(--color-accent) 100%);
            border-radius: 20px;
            padding: 2rem;
            color: var(--color-light);
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px var(--color-shadow);
            position: relative;
            overflow: hidden;
        }

        .profile-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="%23ffffff" opacity="0.05"/></svg>');
            background-size: cover;
        }

        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--color-primary);
            box-shadow: 0 4px 15px rgba(242, 207, 29, 0.3);
            margin-right: 2rem;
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
            margin-right: 2rem;
        }

        .profile-info {
            flex: 1;
        }

        .profile-info h1 {
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            color: var(--color-light);
        }

        .profile-info p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 1.5rem;
        }

        .hotel-info {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 1rem;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            gap: 1rem;
        }

        .hotel-info i {
            color: var(--color-primary);
            font-size: 1.5rem;
        }

        /* Stats Grid - 2x3 en desktop, 1x6 en mobile */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        .stat-card {
            background: var(--color-white);
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px var(--color-shadow);
            border: 1px solid var(--color-border);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(89, 25, 2, 0.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .stat-icon.reservas {
            background: linear-gradient(135deg, var(--color-accent), var(--color-dark));
            color: var(--color-light);
        }

        .stat-icon.habitaciones {
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            color: var(--color-darker);
        }

        .stat-icon.comentarios {
            background: linear-gradient(135deg, #6c5ce7, #a29bfe);
            color: var(--color-light);
        }

        .stat-icon.ganancias {
            background: linear-gradient(135deg, #00b894, #55efc4);
            color: var(--color-darker);
        }

        .stat-icon.calificacion {
            background: linear-gradient(135deg, var(--color-primary), #fdcb6e);
            color: var(--color-darker);
        }

        .stat-icon.pagos {
            background: linear-gradient(135deg, #e17055, #fab1a0);
            color: var(--color-light);
        }

        .stat-content {
            flex: 1;
        }

        .stat-content h3 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-darker);
            margin-bottom: 0.2rem;
        }

        .stat-content p {
            color: var(--color-text-light);
            font-size: 0.9rem;
            margin: 0;
        }

        /* Main Content Grid - 2 columnas con límites */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 992px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Contenedores con límites específicos */
        .chart-container,
        .calendar-container,
        .recent-reservations {
            background: var(--color-white);
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px var(--color-shadow);
            border: 1px solid var(--color-border);
            max-width: 100%;
            overflow: hidden;
        }

        .chart-container {
            min-height: 400px;
            display: flex;
            flex-direction: column;
        }

        .calendar-container {
            min-height: 400px;
            display: flex;
            flex-direction: column;
        }

        .chart-header,
        .calendar-header,
        .reservations-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-shrink: 0;
        }

        .chart-header h3,
        .calendar-header h3,
        .reservations-header h3 {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--color-darker);
            margin: 0;
        }

        /* Límite para el canvas del gráfico */
        #reservationsChart {
            width: 100% !important;
            height: 300px !important;
            flex-grow: 1;
        }

        /* Límite para el calendario */
        #calendar {
            width: 100% !important;
            flex-grow: 1;
        }

        .fc {
            font-family: 'Montserrat', sans-serif;
        }

        .fc .fc-toolbar-title {
            font-size: 1.4rem !important;
            color: var(--color-darker);
            font-weight: 600;
        }

        .fc .fc-button {
            background-color: var(--color-primary) !important;
            border-color: var(--color-primary) !important;
            color: var(--color-darker) !important;
            font-weight: 500;
            border-radius: 8px !important;
            padding: 0.4rem 0.8rem !important;
            font-size: 0.9rem !important;
        }

        .fc .fc-button:hover {
            background-color: var(--color-secondary) !important;
            border-color: var(--color-secondary) !important;
        }

        .fc .fc-button-primary:disabled {
            background-color: var(--color-light) !important;
            border-color: var(--color-border) !important;
            color: var(--color-text-light) !important;
        }

        .fc-event {
            background: linear-gradient(135deg, var(--color-accent), var(--color-dark)) !important;
            border: none !important;
            border-radius: 6px !important;
            padding: 2px 4px !important;
            font-size: 0.85rem !important;
            margin: 2px 0 !important;
        }

        /* Recent Reservations con scroll limitado */
        .recent-reservations {
            margin-top: 2rem;
            max-height: 500px;
            display: flex;
            flex-direction: column;
        }

        .reservations-list {
            overflow-y: auto;
            flex-grow: 1;
            max-height: 400px;
            padding-right: 5px;
        }

        .reservations-list::-webkit-scrollbar {
            width: 6px;
        }

        .reservations-list::-webkit-scrollbar-track {
            background: var(--color-light);
            border-radius: 3px;
        }

        .reservations-list::-webkit-scrollbar-thumb {
            background: var(--color-accent);
            border-radius: 3px;
        }

        .reservation-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            border-radius: 10px;
            background: var(--color-light);
            margin-bottom: 0.8rem;
            transition: all 0.3s ease;
        }

        .reservation-item:hover {
            transform: translateX(5px);
            background: rgba(242, 207, 29, 0.1);
        }

        .reservation-date {
            background: var(--color-primary);
            color: var(--color-darker);
            padding: 0.8rem 1.2rem;
            border-radius: 8px;
            text-align: center;
            margin-right: 1.5rem;
            font-weight: 600;
            min-width: 100px;
            flex-shrink: 0;
        }

        .reservation-date .day {
            font-size: 1.5rem;
            display: block;
            line-height: 1;
        }

        .reservation-date .month {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .reservation-info {
            flex: 1;
            min-width: 0;
        }

        .reservation-info h4 {
            font-size: 1rem;
            margin-bottom: 0.3rem;
            color: var(--color-darker);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .reservation-info p {
            font-size: 0.9rem;
            color: var(--color-text-light);
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .reservation-status {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            flex-shrink: 0;
        }

        .status-realizada {
            background: #d4edda;
            color: #155724;
        }

        .status-cancelada {
            background: #f8d7da;
            color: #721c24;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--color-accent), var(--color-dark));
            border: none;
            border-radius: 12px;
            padding: 1rem 2rem;
            font-weight: 600;
            color: var(--color-light);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            flex: 1;
            min-width: 200px;
            justify-content: center;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--color-dark), var(--color-darker));
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(217, 111, 50, 0.3);
            color: var(--color-light);
        }

        .btn-secondary {
            background: var(--color-light);
            border: 2px solid var(--color-accent);
            color: var(--color-accent);
            border-radius: 12px;
            padding: 1rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            flex: 1;
            min-width: 200px;
            justify-content: center;
        }

        .btn-secondary:hover {
            background: var(--color-accent);
            color: var(--color-light);
            transform: translateY(-2px);
        }

        /* No Hotel Message */
        .no-hotel-message {
            text-align: center;
            padding: 3rem;
            background: var(--color-white);
            border-radius: 20px;
            box-shadow: 0 5px 20px var(--color-shadow);
            margin: 2rem 0;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .no-hotel-message i {
            font-size: 4rem;
            color: var(--color-primary);
            margin-bottom: 1.5rem;
        }

        .no-hotel-message h3 {
            color: var(--color-darker);
            margin-bottom: 1rem;
        }

        .no-hotel-message p {
            color: var(--color-text-light);
            margin-bottom: 2rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 1rem;
            }

            .profile-section {
                flex-direction: column;
                text-align: center;
                padding: 1.5rem;
            }

            .profile-img,
            .profile-initials {
                margin-right: 0;
                margin-bottom: 1.5rem;
                width: 100px;
                height: 100px;
                font-size: 1.5rem;
            }

            .content-grid {
                gap: 1rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
                min-width: auto;
            }

            .reservation-item {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }

            .reservation-date {
                margin-right: 0;
                width: 100%;
            }
        }

        /* Moneda */
        .currency {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <?php include '../partials/navbaradmin.php'; ?>

    <div class="dashboard-container">
        <!-- Profile Section -->
        <div class="profile-section d-flex align-items-center">
            <?php if ($usuario['imagen']): ?>
                <img src="../../img/usuarios/<?php echo $usuario['imagen']; ?>" class="profile-img" alt="Foto de perfil">
            <?php else: ?>
                <div class="profile-initials">
                    <?php
                    $iniciales = substr($usuario['nombre'], 0, 1) . substr($usuario['apellido_paterno'], 0, 1);
                    echo strtoupper($iniciales);
                    ?>
                </div>
            <?php endif; ?>

            <div class="profile-info">
                <h1>Bienvenido, <?php echo htmlspecialchars($usuario['nombre']); ?></h1>
                <p>Panel de Administración del Sistema de Hoteles</p>

                <?php if ($hotel): ?>
                    <div class="hotel-info">
                        <i class="bi bi-building"></i>
                        <div>
                            <strong>Hotel activo:</strong>
                            <span><?php echo htmlspecialchars($hotel['nombre']); ?></span>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="hotel-info">
                        <i class="bi bi-exclamation-triangle"></i>
                        <div>
                            <strong>No tienes un hotel registrado</strong>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($id_hotel): ?>
            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon reservas">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $estadisticas['total_reservas']; ?></h3>
                        <p>Total de Reservas</p>
                        <small><?php echo $estadisticas['reservas_activas']; ?> activas</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon habitaciones">
                        <i class="bi bi-door-closed"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $estadisticas['total_habitaciones']; ?></h3>
                        <p>Habitaciones Totales</p>
                        <small><?php echo $estadisticas['habitaciones_libres']; ?> disponibles</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon comentarios">
                        <i class="bi bi-chat-text"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $estadisticas['total_comentarios']; ?></h3>
                        <p>Comentarios Recibidos</p>
                        <small>Calificación: <?php echo $estadisticas['calificacion_promedio']; ?>/5</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon ganancias">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="currency">Bs. <?php echo $estadisticas['ganancias_totales']; ?></h3>
                        <p>Ganancias Totales</p>
                        <small class="currency">Bs. <?php echo $estadisticas['ganancias_mes_actual']; ?> este mes</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon calificacion">
                        <i class="bi bi-star"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $estadisticas['calificacion_promedio']; ?></h3>
                        <p>Calificación Promedio</p>
                        <small>de <?php echo $estadisticas['total_comentarios']; ?> opiniones</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon pagos">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $estadisticas['pagos_pendientes']; ?></h3>
                        <p>Pagos Pendientes</p>
                        <small>Requieren atención</small>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="content-grid">
                <!-- Chart Section -->
                <div class="chart-container">
                    <div class="chart-header">
                        <h3><i class="bi bi-bar-chart me-2"></i>Reservas y Ganancias (Últimos 6 meses)</h3>
                    </div>
                    <canvas id="reservationsChart"></canvas>
                </div>

                <!-- Calendar Section -->
                <div class="calendar-container">
                    <div class="calendar-header">
                        <h3><i class="bi bi-calendar-week me-2"></i>Calendario de Reservas</h3>
                    </div>
                    <div id="calendar"></div>
                </div>
            </div>

            <!-- Recent Reservations -->
            <div class="recent-reservations">
                <div class="reservations-header">
                    <h3><i class="bi bi-clock-history me-2"></i>Reservas Recientes</h3>
                    <a href="reservas_admin.php" class="btn btn-sm btn-primary">Ver todas</a>
                </div>

                <div class="reservations-list">
                    <?php if (!empty($reservas_recientes)): ?>
                        <?php foreach ($reservas_recientes as $reserva): ?>
                            <div class="reservation-item">
                                <div class="reservation-date">
                                    <span class="day"><?php echo date('d', strtotime($reserva['fecha_inicio'])); ?></span>
                                    <span class="month"><?php echo date('M', strtotime($reserva['fecha_inicio'])); ?></span>
                                </div>
                                <div class="reservation-info">
                                    <h4><?php echo htmlspecialchars($reserva['nombre_cliente']); ?></h4>
                                    <p class="currency">Habitación <?php echo htmlspecialchars($reserva['numero_habitacion']); ?> • Bs. <?php echo number_format($reserva['monto_total'] * 6.96, 2); ?></p>
                                </div>
                                <span class="reservation-status status-<?php echo strtolower($reserva['estado']); ?>">
                                    <?php echo ucfirst($reserva['estado']); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">No hay reservas recientes</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="gestion-hotel.php" class="btn-primary">
                    <i class="bi bi-building"></i>
                    Gestionar Mi Hotel
                </a>
                <a href="reservas_admin.php" class="btn-secondary">
                    <i class="bi bi-list-check"></i>
                    Ver Todas las Reservas
                </a>
                <a href="pagos.php" class="btn-secondary">
                    <i class="bi bi-credit-card"></i>
                    Gestionar Pagos
                </a>
                <a href="comentarios.php" class="btn-secondary">
                    <i class="bi bi-chat-text"></i>
                    Ver Comentarios
                </a>
            </div>

        <?php else: ?>
            <!-- No Hotel Message -->
            <div class="no-hotel-message">
                <i class="bi bi-building-slash"></i>
                <h3>No tienes un hotel registrado</h3>
                <p>Para comenzar a utilizar el panel de administración, primero debes registrar tu hotel.</p>
                <a href="registro-hotel.php" class="btn-primary">
                    <i class="bi bi-plus-circle"></i>
                    Registrar Mi Hotel
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- FullCalendar JS -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/es.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if ($id_hotel): ?>
                // Chart.js - Reservations Chart
                const ctx = document.getElementById('reservationsChart').getContext('2d');
                const reservationsChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode($meses_grafico); ?>,
                        datasets: [{
                            label: 'Reservas',
                            data: <?php echo json_encode($reservas_grafico); ?>,
                            borderColor: '#D96F32',
                            backgroundColor: 'rgba(217, 111, 50, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            yAxisID: 'y'
                        }, {
                            label: 'Ganancias (Bs.)',
                            data: <?php echo json_encode($ganancias_grafico); ?>,
                            borderColor: '#F2CF1D',
                            backgroundColor: 'rgba(242, 207, 29, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            yAxisID: 'y1'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        family: 'Montserrat',
                                        size: 12
                                    },
                                    padding: 20
                                }
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label.includes('Ganancias')) {
                                            return label + ': Bs. ' + context.parsed.y.toFixed(2);
                                        }
                                        return label + ': ' + context.parsed.y;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                type: 'linear',
                                display: true,
                                position: 'left',
                                title: {
                                    display: true,
                                    text: 'Número de Reservas',
                                    font: {
                                        family: 'Montserrat',
                                        size: 12
                                    }
                                },
                                ticks: {
                                    font: {
                                        family: 'Montserrat'
                                    }
                                },
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)'
                                }
                            },
                            y1: {
                                type: 'linear',
                                display: true,
                                position: 'right',
                                title: {
                                    display: true,
                                    text: 'Ganancias (Bs.)',
                                    font: {
                                        family: 'Montserrat',
                                        size: 12
                                    }
                                },
                                ticks: {
                                    font: {
                                        family: 'Montserrat'
                                    },
                                    callback: function(value) {
                                        return 'Bs. ' + value.toFixed(2);
                                    }
                                },
                                grid: {
                                    drawOnChartArea: false,
                                }
                            },
                            x: {
                                ticks: {
                                    font: {
                                        family: 'Montserrat'
                                    }
                                },
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)'
                                }
                            }
                        }
                    }
                });

                // FullCalendar
                const calendarEl = document.getElementById('calendar');
                const calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    locale: 'es',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek'
                    },
                    events: [
                        <?php if (!empty($reservas_recientes)): ?>
                            <?php foreach ($reservas_recientes as $reserva): ?> {
                                    title: '<?php echo addslashes($reserva["nombre_cliente"]); ?> - Hab. <?php echo addslashes($reserva["numero_habitacion"]); ?>',
                                    start: '<?php echo $reserva["fecha_inicio"]; ?>',
                                    end: '<?php echo date('Y-m-d', strtotime($reserva["fecha_fin"] . ' +1 day')); ?>',
                                    backgroundColor: '<?php echo $reserva["estado"] == "realizada" ? "#28a745" : "#dc3545"; ?>',
                                    borderColor: '<?php echo $reserva["estado"] == "realizada" ? "#218838" : "#c82333"; ?>',
                                    extendedProps: {
                                        monto: 'Bs. <?php echo number_format($reserva["monto_total"] * 6.96, 2); ?>',
                                        estado: '<?php echo $reserva["estado"]; ?>'
                                    }
                                },
                            <?php endforeach; ?>
                        <?php endif; ?>
                    ],
                    eventDisplay: 'block',
                    height: 'auto',
                    contentHeight: 350,
                    eventMouseEnter: function(info) {
                        info.el.style.transform = 'scale(1.05)';
                        info.el.style.transition = 'transform 0.3s ease';
                    },
                    eventMouseLeave: function(info) {
                        info.el.style.transform = 'scale(1)';
                    },
                    eventClick: function(info) {
                        const monto = info.event.extendedProps.monto;
                        const estado = info.event.extendedProps.estado;
                        alert('Cliente: ' + info.event.title + '\nMonto: ' + monto + '\nEstado: ' + estado);
                    }
                });
                calendar.render();
            <?php endif; ?>
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>