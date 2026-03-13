<?php
session_start();

// Redirigir si ya está logueado
if (isset($_SESSION['usuario'])) {
    if ($_SESSION['usuario']['id_rol'] == 1) {
        header("Location: views/admin/index.php");
        exit();
    } elseif ($_SESSION['usuario']['id_rol'] == 2) {
        header("Location: views/huesped/index.php");
        exit();
    }
}

require_once 'config/conexion.php';
$conexion = obtenerConexion();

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
    $serviciosSeleccionados = is_array($_GET['servicio']) ? $_GET['servicio'] : [$_GET['servicio']];
    $serviciosSeleccionados = array_map('intval', $serviciosSeleccionados);
    $cantidadServicios = count($serviciosSeleccionados);

    $conds[] = "h.id_hotel IN (
        SELECT hs.id_hotel
        FROM hoteles_servicios hs
        WHERE hs.id_servicio IN (" . implode(',', $serviciosSeleccionados) . ")
        GROUP BY hs.id_hotel
        HAVING COUNT(DISTINCT hs.id_servicio) = $cantidadServicios
    )";
}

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

// Función para íconos de servicios
function obtenerIconoServicio($nombre)
{
    $nombre = strtolower($nombre);
    if (strpos($nombre, 'wifi') !== false) return 'bi-wifi';
    if (strpos($nombre, 'restaurante') !== false) return 'bi-cup-hot';
    if (strpos($nombre, 'comedor') !== false) return 'bi-egg-fried';
    if (strpos($nombre, 'transporte') !== false) return 'bi-car-front';
    if (strpos($nombre, 'jardín') !== false || strpos($nombre, 'jardin') !== false) return 'bi-flower1';
    if (strpos($nombre, 'pet') !== false || strpos($nombre, 'mascota') !== false) return 'bi-house-heart';
    if (strpos($nombre, 'fitness') !== false || strpos($nombre, 'gimnasio') !== false) return 'bi-heart-pulse';
    if (strpos($nombre, 'spa') !== false) return 'bi-droplet-half';
    return 'bi-star';
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hoteles Premium - Encuentra tu Estadía Perfecta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --color-primary: #F2CF1D;
            --color-secondary: #F28C0F;
            --color-accent: #D96F32;
            --color-dark: #8C2703;
            --color-darker: #591902;
            --color-light: #FFF8E7;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: var(--color-darker);
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        h5 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }

        /* Hero Section */
        /* Hero Section */
        .hero-section {
            position: relative;
            height: 800px;
            /* coincide con tu video 1920x800 */
            overflow: hidden;
        }

        /* Video fondo */
        .hero-video {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 103%;
            object-fit: cover;
            transform: translate(-50%, -50%);
            z-index: 0;
        }

        /* Capa oscura para mejorar legibilidad */
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg,
                    rgba(0, 0, 0, 0.65),
                    rgba(0, 0, 0, 0.4));
            z-index: 1;
        }

        /* Contenido encima del video */
        .hero-content {
            position: relative;
            z-index: 2;
            padding: 120px 0 80px;
        }

        /* Textos */
        .hero-title {
            font-size: 3.5rem;
            color: #fff;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero-subtitle {
            font-size: 1.3rem;
            color: #eaeaea;
            font-weight: 300;
        }


        /* Search Section */
        .search-section {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            margin-top: -60px;
            position: relative;
            z-index: 10;
        }

        .search-input,
        .search-select {
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 0.9rem 1.2rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .search-input:focus,
        .search-select:focus {
            border-color: var(--color-secondary);
            box-shadow: 0 0 0 4px rgba(242, 140, 15, 0.1);
            outline: none;
        }

        .btn-search {
            background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-accent) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 0.9rem 2.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(242, 140, 15, 0.3);
        }

        .btn-search:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(242, 140, 15, 0.4);
        }

        .btn-clear {
            background: white;
            color: var(--color-dark);
            border: 2px solid var(--color-dark);
            border-radius: 12px;
            padding: 0.9rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-clear:hover {
            background: var(--color-dark);
            color: white;
        }

        /* Services Filter */
        .services-section {
            padding: 4rem 0;
        }

        .section-title {
            font-size: 2rem;
            color: var(--color-darker);
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            border-radius: 2px;
        }

        .service-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            height: 100%;
            position: relative;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .service-card.selected {
            border-color: var(--color-secondary);
            background: linear-gradient(135deg, #FFF8E7 0%, #FFE8D6 100%);
        }

        .service-icon {
            font-size: 2.5rem;
            color: var(--color-accent);
            margin-bottom: 0.8rem;
            transition: all 0.3s ease;
        }

        .service-card.selected .service-icon {
            color: var(--color-secondary);
            transform: scale(1.1);
        }

        .service-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--color-darker);
            margin: 0;
        }

        .check-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--color-secondary);
            color: white;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            box-shadow: 0 2px 8px rgba(242, 140, 15, 0.4);
        }

        /* Hotel Cards */
        .hotels-section {
            padding: 3rem 0 5rem;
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
            background: linear-gradient(135deg, #e0e0e0 0%, #f5f5f5 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 1.1rem;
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
            color: #666;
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
            color: #999;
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
            background: #f8f9fa;
            color: var(--color-dark);
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            border: 1px solid #e0e0e0;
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
        }

        .btn-view:hover {
            background: var(--color-dark);
            color: white;
        }

        .no-results {
            text-align: center;
            padding: 5rem 2rem;
            color: #999;
        }

        .no-results i {
            font-size: 5rem;
            margin-bottom: 1.5rem;
            color: #ddd;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .search-section {
                padding: 1.5rem;
                margin-top: -40px;
            }

            .hotel-footer {
                flex-direction: column;
            }
        }

        /* Animación de parpadeo */
        @keyframes blink {

            0%,
            50%,
            100% {
                opacity: 1;
                transform: translateY(0);
            }

            25%,
            75% {
                opacity: 0;
                transform: translateY(5px);
            }
        }

        .scroll-down {
            text-align: center;
            margin-top: 150px;
            font-size: 20px;
            color: var(--color-primary);
            /* puedes usar tu paleta */
        }

        .scroll-down span {
            display: inline-block;
            animation: blink 3s infinite;
            font-weight: bold;
        }

        .service-card {
    padding: 0.5rem 0.25rem !important;
    min-height: unset !important;
}

.service-icon {
    font-size: 1.2rem !important;
}

.service-name {
    font-size: 0.7rem !important;
    margin-top: 0.2rem !important;
    line-height: 1.2 !important;
}

.check-badge {
    width: 16px !important;
    height: 16px !important;
    top: 2px !important;
    right: 2px !important;
}

.check-badge i {
    font-size: 0.6rem !important;
}
    </style>
</head>

<body>
    <?php include 'views/partials/navbar_publico.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">

        <!-- Video de fondo -->
        <video class="hero-video" autoplay muted loop playsinline>
            <source src="assets/videos/hero.mp4" type="video/mp4">
            Tu navegador no soporta video HTML5.
        </video>

        <!-- Capa oscura opcional -->
        <div class="hero-overlay"></div>

        <div class="container hero-content">
            <div class="text-center">
                <h1 class="hero-title">Descubre Experiencias Únicas</h1>
                <p class="hero-subtitle">Encuentra el hotel perfecto para tu próxima aventura</p>
                <h1 class="hero-title">En la ISLA DEL SOL</h1>
            </div>
        </div>
        <!-- Debajo de tu hero-content -->
        <div class="scroll-down">
            <span>⬇ DESLICE ⬇</span>
        </div>

    </section>


    <!-- Search Section -->
    <div class="container">
        <div class="search-section">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nombre del Hotel</label>
                    <input type="text" name="buscar" class="form-control search-input" placeholder="Buscar hotel..." value="<?= htmlspecialchars($_GET['buscar'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Comunidad</label>
                    <input type="text" name="comunidad" class="form-control search-input" placeholder="Ciudad o región" value="<?= htmlspecialchars($_GET['comunidad'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Ordenar por</label>
                    <select name="orden" class="form-select search-select">
                        <option value="">Predeterminado</option>
                        <option value="pop" <?= (($_GET['orden'] ?? '') === 'pop') ? 'selected' : ''; ?>>Más Populares</option>
                    </select>
                </div>

                <div class="col-md-1">
                    <button type="submit" class="btn btn-search w-100">
                        <i class="bi bi-search"></i>
                    </button>
                </div>

                <div class="col-md-1">
                    <a href="index.php" class="btn btn-clear w-100">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Services Filter -->
    <section class="services-section">
        <div class="container">
            <div class="mb-4">
                <h2 class="section-title">Servicios y Comodidades</h2>
                <p class="text-muted mt-3">Selecciona los servicios que deseas en tu estadía</p>
            </div>

            <div class="row g-2">
    <?php
    $servicios = $conexion->query("SELECT id_servicio, nombre FROM servicios WHERE activo = 1 ORDER BY nombre ASC");

    $iconos = [
        'wifi' => 'bi-wifi',
        'restaurante' => 'bi-cup-hot',
        'comida' => 'bi-egg-fried',
        'comedor' => 'bi-egg-fried',
        'pet' => 'bi-house-heart',
        'mascota' => 'bi-house-heart',
        'fitness' => 'bi-heart-pulse',
        'gimnasio' => 'bi-heart-pulse',
        'spa' => 'bi-droplet-half',
        'balcon' => 'bi-building',
        'accesible' => 'bi-person-wheelchair',
        'transporte' => 'bi-car-front',
        'jardin' => 'bi-flower1',
        'jardín' => 'bi-flower1',
        'servicio' => 'bi-clock-history',
    ];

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
        $icono = 'bi-star';

        foreach ($iconos as $clave => $i) {
            if (strpos($nombre, $clave) !== false) {
                $icono = $i;
                break;
            }
        }

        $idServ = (int)$s['id_servicio'];
        $seleccionado = in_array($idServ, $serviciosSeleccionados);

        $nuevosServicios = $serviciosSeleccionados;
        if ($seleccionado) {
            $nuevosServicios = array_filter($nuevosServicios, fn($x) => $x !== $idServ);
        } else {
            $nuevosServicios[] = $idServ;
        }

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
        <div class="col-4 col-sm-3 col-md-2 col-lg-2">
            <a href="<?= $url ?>" class="text-decoration-none">
                <div class="service-card <?= $seleccionado ? 'selected' : '' ?>">
                    <?php if ($seleccionado): ?>
                        <div class="check-badge">
                            <i class="bi bi-check-lg"></i>
                        </div>
                    <?php endif; ?>
                    <i class="bi <?= $icono ?> service-icon"></i>
                    <p class="service-name"><?= htmlspecialchars($s['nombre']) ?></p>
                </div>
            </a>
        </div>
    <?php endwhile; ?>
</div>
        </div>
    </section>

    <!-- Hotels Section -->
    <section class="hotels-section">
        <div class="container">
            <div class="mb-5">
                <h2 class="section-title">Hoteles Disponibles</h2>
            </div>

            <div class="row g-4">
                <?php if ($resultado && $resultado->num_rows > 0): ?>
                    <?php while ($hotel = $resultado->fetch_assoc()): ?>
                        <?php
                        $idHotel = $hotel['id_hotel'];

                        // Servicios
                        $stmtServicios = $conexion->prepare("
                            SELECT s.nombre 
                            FROM servicios s
                            INNER JOIN hoteles_servicios hs ON s.id_servicio = hs.id_servicio
                            WHERE hs.id_hotel = ? AND s.activo = 1
                            LIMIT 4
                        ");
                        $stmtServicios->bind_param("i", $idHotel);
                        $stmtServicios->execute();
                        $resultServicios = $stmtServicios->get_result();
                        $servicios = [];
                        while ($rowServicio = $resultServicios->fetch_assoc()) {
                            $servicios[] = $rowServicio['nombre'];
                        }

                        // Habitaciones disponibles
                        $stmtHabitaciones = $conexion->prepare("
                            SELECT COUNT(*) as total 
                            FROM habitaciones 
                            WHERE id_hotel = ? AND activo = 1 AND estado = 'libre'
                        ");
                        $stmtHabitaciones->bind_param("i", $idHotel);
                        $stmtHabitaciones->execute();
                        $resultHabitaciones = $stmtHabitaciones->get_result();
                        $totalHabitaciones = $resultHabitaciones->fetch_assoc()['total'];

                        // Calificación
                        $stmtCalificacion = $conexion->prepare("
                            SELECT AVG(c.calificacion) as promedio, COUNT(*) as total_opiniones
                            FROM comentarios c
                            INNER JOIN hoteles_comentario hc ON c.id_comentario = hc.id_comentario
                            WHERE hc.id_hotel = ? AND c.activo = 1");
                        $stmtCalificacion->bind_param("i", $idHotel);
                        $stmtCalificacion->execute();
                        $resultCalificacion = $stmtCalificacion->get_result();
                        $calificacionData = $resultCalificacion->fetch_assoc();
                        $calificacionPromedio = $calificacionData['promedio'];
                        $totalOpiniones = $calificacionData['total_opiniones'];
                        ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="hotel-card">
                                <?php if (!empty($hotel['imagen'])): ?>
                                    <img src="img/hoteles/<?php echo $hotel['imagen']; ?>" class="hotel-image" alt="<?php echo htmlspecialchars($hotel['nombre']); ?>">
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
                                    <a href="views/auth/login.php" class="btn btn-reserve">Reservar Ahora</a>
                                    <a href="views/huesped/hotelpublica.php?id_hotel=<?php echo $idHotel; ?>" class="btn btn-view">Ver Detalles</a>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>