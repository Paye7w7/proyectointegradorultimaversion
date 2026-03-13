<?php
// ============================================
// ARCHIVO ÚNICO: Gestión de Equipamiento de Habitaciones
// ============================================

require_once '../../config/conexion.php';

// Iniciar sesión
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario sea admin o superadmin (rol 1 o 3)
if (!isset($_SESSION['usuario']) || !in_array($_SESSION['usuario']['rol'], [1, 3])) {
    header('Location: ../../index.php');
    exit();
}

$es_superadmin = ($_SESSION['usuario']['rol'] == 3);
$id_usuario = $_SESSION['usuario']['id_usuario'];
$id_hotel_admin = $_SESSION['usuario']['id_hotel'] ?? null;

// ============================================
// PROCESAR ACCIONES
// ============================================

$action = $_GET['action'] ?? 'equipamientos';
$id = $_GET['id'] ?? null;

$conn = obtenerConexion();

// ============================================
// CRUD DE EQUIPAMIENTO (TIPOS DE EQUIPAMIENTO)
// ============================================

// CREAR NUEVO TIPO DE EQUIPAMIENTO
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'store_equipamiento') {
    $nombre = trim($_POST['nombre'] ?? '');
    $icono = trim($_POST['icono'] ?? 'bi-star');

    $errors = [];

    if (empty($nombre)) $errors[] = "El nombre del equipamiento es requerido";

    if (empty($errors)) {
        $query = "INSERT INTO equipamiento_habitacion (nombre, icono, activo) VALUES (?, ?, 1)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $nombre, $icono);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Tipo de equipamiento creado exitosamente";
        } else {
            $errors[] = "Error al crear el equipamiento";
        }
        $stmt->close();
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_data'] = $_POST;
    }

    $conn->close();
    header('Location: equipamiento.php?action=equipamientos');
    exit();
}

// ACTUALIZAR TIPO DE EQUIPAMIENTO
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'update_equipamiento' && $id) {
    $nombre = trim($_POST['nombre'] ?? '');
    $icono = trim($_POST['icono'] ?? 'bi-star');
    $activo = isset($_POST['activo']) ? 1 : 0;

    $errors = [];

    if (empty($nombre)) $errors[] = "El nombre del equipamiento es requerido";

    if (empty($errors)) {
        $query = "UPDATE equipamiento_habitacion SET nombre = ?, icono = ?, activo = ? WHERE id_equipamiento = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssii", $nombre, $icono, $activo, $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Tipo de equipamiento actualizado exitosamente";
        } else {
            $errors[] = "Error al actualizar el equipamiento";
        }
        $stmt->close();
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_data'] = $_POST;
        $conn->close();
        header("Location: equipamiento.php?action=edit_equipamiento&id=$id");
        exit();
    }

    $conn->close();
    header('Location: equipamiento.php?action=equipamientos');
    exit();
}

// ELIMINAR TIPO DE EQUIPAMIENTO (solo superadmin)
if ($action == 'delete_equipamiento' && $id && $es_superadmin) {
    $check = $conn->prepare("SELECT COUNT(*) as total FROM habitacion_equipamiento WHERE id_equipamiento = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();
    $row = $result->fetch_assoc();

    if ($row['total'] > 0) {
        $_SESSION['error'] = "No se puede eliminar porque está siendo usado en habitaciones. Puedes desactivarlo en su lugar.";
    } else {
        $query = "DELETE FROM equipamiento_habitacion WHERE id_equipamiento = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Tipo de equipamiento eliminado exitosamente";
        } else {
            $_SESSION['error'] = "Error al eliminar el equipamiento";
        }
        $stmt->close();
    }

    $conn->close();
    header('Location: equipamiento.php?action=equipamientos');
    exit();
}

// ACTIVAR/DESACTIVAR TIPO DE EQUIPAMIENTO (solo superadmin)
if ($action == 'toggle_estado' && $id && $es_superadmin) {
    $stmt = $conn->prepare("SELECT activo FROM equipamiento_habitacion WHERE id_equipamiento = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    $nuevo_estado = $row['activo'] ? 0 : 1;
    $mensaje = $row['activo'] ? 'desactivado' : 'activado';

    $query = "UPDATE equipamiento_habitacion SET activo = ? WHERE id_equipamiento = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $nuevo_estado, $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Tipo de equipamiento $mensaje exitosamente";
    } else {
        $_SESSION['error'] = "Error al cambiar el estado";
    }
    $stmt->close();

    $conn->close();
    header('Location: equipamiento.php?action=equipamientos');
    exit();
}

// ============================================
// CRUD DE ASIGNACIÓN DE EQUIPAMIENTO A HABITACIONES
// ============================================

// ASIGNAR EQUIPAMIENTO A HABITACIÓN
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'store_asignacion') {
    $id_habitacion = (int)($_POST['id_habitacion'] ?? 0);
    $id_equipamiento = (int)($_POST['id_equipamiento'] ?? 0);
    $cantidad = (int)($_POST['cantidad'] ?? 1);

    $errors = [];

    if ($id_habitacion <= 0) $errors[] = "Debe seleccionar una habitación";
    if ($id_equipamiento <= 0) $errors[] = "Debe seleccionar un equipamiento";
    if ($cantidad < 1) $cantidad = 1;

    if (empty($errors) && !$es_superadmin) {
        $check = $conn->prepare("SELECT id_hotel FROM habitaciones WHERE id_habitacion = ?");
        $check->bind_param("i", $id_habitacion);
        $check->execute();
        $result = $check->get_result();
        $habitacion = $result->fetch_assoc();

        if (!$habitacion || $habitacion['id_hotel'] != $id_hotel_admin) {
            $errors[] = "No tienes permiso para asignar equipamiento a esta habitación";
        }
    }

    if (empty($errors)) {
        $check = $conn->prepare("SELECT id_habitacion_equip FROM habitacion_equipamiento WHERE id_habitacion = ? AND id_equipamiento = ?");
        $check->bind_param("ii", $id_habitacion, $id_equipamiento);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $query = "UPDATE habitacion_equipamiento SET cantidad = cantidad + ? WHERE id_habitacion = ? AND id_equipamiento = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("iii", $cantidad, $id_habitacion, $id_equipamiento);
        } else {
            $query = "INSERT INTO habitacion_equipamiento (id_habitacion, id_equipamiento, cantidad) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("iii", $id_habitacion, $id_equipamiento, $cantidad);
        }

        if ($stmt->execute()) {
            $_SESSION['success'] = "Equipamiento asignado a la habitación exitosamente";
        } else {
            $errors[] = "Error al asignar el equipamiento";
        }
        $stmt->close();
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
    }

    $conn->close();
    header('Location: equipamiento.php?action=asignar');
    exit();
}

// EDITAR ASIGNACIÓN
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'update_asignacion' && $id) {
    $cantidad = (int)($_POST['cantidad'] ?? 1);

    if ($cantidad > 0) {
        $query = "UPDATE habitacion_equipamiento SET cantidad = ? WHERE id_habitacion_equip = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ii", $cantidad, $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Cantidad actualizada exitosamente";
        } else {
            $_SESSION['error'] = "Error al actualizar la cantidad";
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = "La cantidad debe ser mayor a 0";
    }

    $conn->close();
    header('Location: equipamiento.php');
    exit();
}

// ELIMINAR ASIGNACIÓN
if ($action == 'delete_asignacion' && $id) {
    if (!$es_superadmin) {
        $check = $conn->prepare("
            SELECT h.id_hotel 
            FROM habitacion_equipamiento he
            JOIN habitaciones h ON he.id_habitacion = h.id_habitacion
            WHERE he.id_habitacion_equip = ?
        ");
        $check->bind_param("i", $id);
        $check->execute();
        $result = $check->get_result();
        $row = $result->fetch_assoc();

        if (!$row || $row['id_hotel'] != $id_hotel_admin) {
            $_SESSION['error'] = "No tienes permiso para eliminar esta asignación";
            $conn->close();
            header('Location: equipamiento.php');
            exit();
        }
    }

    $query = "DELETE FROM habitacion_equipamiento WHERE id_habitacion_equip = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Equipamiento removido de la habitación exitosamente";
    } else {
        $_SESSION['error'] = "Error al remover el equipamiento";
    }
    $stmt->close();

    $conn->close();
    header('Location: equipamiento.php');
    exit();
}

// ============================================
// CARGAR EQUIPAMIENTO POR DEFECTO (SOLO SUPERADMIN)
// ============================================
if ($es_superadmin && isset($_GET['cargar_default'])) {
    $equipamiento_default = [
        ['TV LED 32"', 'bi-tv'],
        ['TV LED 42"', 'bi-tv'],
        ['TV LED 50"', 'bi-tv'],
        ['Aire acondicionado', 'bi-snow'],
        ['Ventilador', 'bi-fan'],
        ['Calefacción', 'bi-thermometer-sun'],
        ['Caja fuerte', 'bi-safe'],
        ['Minibar', 'bi-droplet'],
        ['Cafetera', 'bi-cup'],
        ['Microondas', 'bi-egg-fried'],
        ['Hervidor de agua', 'bi-cup-hot'],
        ['Secador de pelo', 'bi-wind'],
        ['Plancha', 'bi-brightness-alt-high'],
        ['WiFi', 'bi-wifi'],
        ['Escritorio', 'bi-laptop'],
        ['Sillón', 'bi-person-workspace'],
        ['Sofá cama', 'bi-layout-three-columns'],
        ['Cuna para bebé', 'bi-egg'],
        ['Toallas', 'bi-droplet-half'],
        ['Sábanas extras', 'bi-grid-3x3'],
        ['Almohadas extras', 'bi-square'],
        ['Baño privado', 'bi-water'],
        ['Baño compartido', 'bi-droplet'],
        ['Jacuzzi', 'bi-brightness-high'],
        ['Balcón', 'bi-door-open'],
        ['Vista al mar', 'bi-eye'],
        ['Vista a la montaña', 'bi-tree'],
        ['Teléfono', 'bi-telephone'],
        ['Despertador', 'bi-alarm'],
        ['Prensa diaria', 'bi-newspaper'],
        ['Servicio a la habitación', 'bi-bell'],
        ['Acceso discapacitados', 'bi-person-wheelchair'],
        ['Ascensor', 'bi-arrow-up'],
        ['Estacionamiento', 'bi-car-front']
    ];

    $insertados = 0;
    $existentes = 0;

    foreach ($equipamiento_default as $item) {
        $check = $conn->prepare("SELECT id_equipamiento FROM equipamiento_habitacion WHERE nombre = ?");
        $check->bind_param("s", $item[0]);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows == 0) {
            $insert = $conn->prepare("INSERT INTO equipamiento_habitacion (nombre, icono, activo) VALUES (?, ?, 1)");
            $insert->bind_param("ss", $item[0], $item[1]);
            if ($insert->execute()) {
                $insertados++;
            }
            $insert->close();
        } else {
            $existentes++;
        }
        $check->close();
    }

    $_SESSION['success'] = "Se insertaron $insertados nuevos equipamientos. $existentes ya existían.";
    header('Location: equipamiento.php?action=equipamientos');
    exit();
}

// ============================================
// OBTENER DATOS PARA LAS VISTAS
// ============================================

$equipamientos = [];
$asignaciones = [];
$habitaciones = [];
$hoteles = [];

$query_equip = "SELECT * FROM equipamiento_habitacion ORDER BY activo DESC, nombre ASC";
$result_equip = $conn->query($query_equip);
if ($result_equip) {
    $equipamientos = $result_equip->fetch_all(MYSQLI_ASSOC);
}

if ($es_superadmin) {
    $query_hab = "
        SELECT h.id_habitacion, h.numero_habitacion, h.piso, ht.nombre as hotel_nombre
        FROM habitaciones h
        JOIN hoteles ht ON h.id_hotel = ht.id_hotel
        WHERE h.activo = 1
        ORDER BY ht.nombre, h.piso, h.numero_habitacion
    ";
    $result_hab = $conn->query($query_hab);
    if ($result_hab) {
        $habitaciones = $result_hab->fetch_all(MYSQLI_ASSOC);
    }
    $hoteles = $conn->query("SELECT id_hotel, nombre FROM hoteles WHERE activo = 1 ORDER BY nombre")->fetch_all(MYSQLI_ASSOC);
} else {
    $query_hab = "
        SELECT id_habitacion, numero_habitacion, piso
        FROM habitaciones
        WHERE id_hotel = ? AND activo = 1
        ORDER BY piso, numero_habitacion
    ";
    $stmt_hab = $conn->prepare($query_hab);
    $stmt_hab->bind_param("i", $id_hotel_admin);
    $stmt_hab->execute();
    $habitaciones = $stmt_hab->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt_hab->close();
}

$query_asig = "
    SELECT 
        he.id_habitacion_equip,
        he.cantidad,
        h.id_habitacion,
        h.numero_habitacion,
        h.piso,
        ht.nombre as hotel_nombre,
        e.id_equipamiento,
        e.nombre as equipamiento_nombre,
        e.icono
    FROM habitacion_equipamiento he
    JOIN habitaciones h ON he.id_habitacion = h.id_habitacion
    JOIN hoteles ht ON h.id_hotel = ht.id_hotel
    JOIN equipamiento_habitacion e ON he.id_equipamiento = e.id_equipamiento
    WHERE e.activo = 1
";

if (!$es_superadmin) {
    $query_asig .= " AND h.id_hotel = ?";
    $stmt_asig = $conn->prepare($query_asig);
    $stmt_asig->bind_param("i", $id_hotel_admin);
} else {
    $stmt_asig = $conn->prepare($query_asig);
}

$stmt_asig->execute();
$asignaciones = $stmt_asig->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_asig->close();

$equipamiento_edit = null;
if ($action == 'edit_equipamiento' && $id) {
    $stmt = $conn->prepare("SELECT * FROM equipamiento_habitacion WHERE id_equipamiento = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $equipamiento_edit = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$asignacion_edit = null;
if ($action == 'edit_asignacion' && $id) {
    $stmt = $conn->prepare("
        SELECT he.*, h.numero_habitacion, e.nombre as equipamiento_nombre
        FROM habitacion_equipamiento he
        JOIN habitaciones h ON he.id_habitacion = h.id_habitacion
        JOIN equipamiento_habitacion e ON he.id_equipamiento = e.id_equipamiento
        WHERE he.id_habitacion_equip = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $asignacion_edit = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Equipamiento - Alojate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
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
            margin-bottom: 20px;
        }

        .navbar-brand {
            color: var(--color-primary) !important;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .main-content {
            padding: 20px 30px;
        }

        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(89, 25, 2, 0.075);
            margin-bottom: 1.5rem;
            border: 1px solid rgba(217, 111, 50, 0.2);
            border-radius: 10px;
        }

        .card-header {
            background: linear-gradient(135deg, var(--color-light), #FFF);
            font-weight: 600;
            color: var(--color-darker);
            border-bottom: 2px solid var(--color-primary);
            border-radius: 10px 10px 0 0 !important;
            padding: 1rem 1.5rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        .badge {
            font-size: 0.9rem;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            border: none;
            color: var(--color-darker);
            font-weight: 600;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--color-secondary), var(--color-accent));
            color: var(--color-light);
        }

        .btn-warning {
            background: linear-gradient(135deg, #FFC107, #FD7E14);
            border: none;
            color: var(--color-darker);
        }

        .btn-info {
            background: linear-gradient(135deg, #0dcaf0, #0d6efd);
            border: none;
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545, #b02a37);
            border: none;
        }

        .btn-success {
            background: linear-gradient(135deg, #198754, #146c43);
            border: none;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            border: none;
        }

        .table thead th {
            background: linear-gradient(135deg, var(--color-darker), var(--color-dark));
            color: white;
            border: none;
            font-weight: 500;
            padding: 1rem;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }

        .equipamiento-badge {
            background: var(--color-light);
            border: 1px solid var(--color-accent);
            border-radius: 20px;
            padding: 5px 12px;
            margin: 3px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .equipamiento-badge i {
            color: var(--color-primary);
        }

        .equipamiento-card {
            transition: all 0.3s ease;
            height: 100%;
        }

        .equipamiento-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(89, 25, 2, 0.15);
        }

        .estado-badge {
            position: absolute;
            top: 10px;
            right: 10px;
        }

        .action-buttons {
            margin-top: 15px;
            display: flex;
            justify-content: center;
            gap: 5px;
        }

        .btn-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>

    <?php include '../partials/navbaradmin.php'; ?>

    <div class="main-content">
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['errors']) && is_array($_SESSION['errors'])): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($_SESSION['errors'] as $error): ?>
                        <li><i class="bi bi-dot"></i> <?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php unset($_SESSION['errors']); ?>
        <?php endif; ?>

        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link <?php echo $action == 'index' ? 'active' : ''; ?>" href="?action=index">
                    <i class="bi bi-list-ul"></i> Asignaciones
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $action == 'equipamientos' || $action == 'crear_equipamiento' || $action == 'edit_equipamiento' ? 'active' : ''; ?>" href="?action=equipamientos">
                    <i class="bi bi-grid"></i> Tipos de Equipamiento
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $action == 'asignar' ? 'active' : ''; ?>" href="?action=asignar">
                    <i class="bi bi-plus-circle"></i> Asignar Equipamiento
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $action == 'crear_equipamiento' ? 'active' : ''; ?>" href="?action=crear_equipamiento">
                    <i class="bi bi-plus-lg"></i> Nuevo Tipo
                </a>
            </li>
        </ul>

        <?php if ($action == 'index'): ?>
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-list-ul"></i> Equipamiento por Habitación
                </div>
                <div class="card-body">
                    <?php if (empty($asignaciones)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-tools" style="font-size: 3rem; color: #dee2e6;"></i>
                            <p class="text-muted mt-3">No hay equipamiento asignado a habitaciones</p>
                            <a href="?action=asignar" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Asignar equipamiento
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Hotel</th>
                                        <th>Habitación</th>
                                        <th>Equipamiento</th>
                                        <th>Cantidad</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($asignaciones as $asig): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($asig['hotel_nombre']); ?></td>
                                            <td>
                                                <strong>#<?php echo $asig['numero_habitacion']; ?></strong>
                                                <br><small class="text-muted">Piso <?php echo $asig['piso']; ?></small>
                                            </td>
                                            <td>
                                                <span class="equipamiento-badge">
                                                    <i class="bi <?php echo $asig['icono']; ?>"></i>
                                                    <?php echo htmlspecialchars($asig['equipamiento_nombre']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-info"><?php echo $asig['cantidad']; ?></span>
                                            </td>
                                            <td>
                                                <a href="?action=edit_asignacion&id=<?php echo $asig['id_habitacion_equip']; ?>" 
                                                   class="btn btn-sm btn-warning" title="Editar cantidad">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="?action=delete_asignacion&id=<?php echo $asig['id_habitacion_equip']; ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('¿Remover este equipamiento de la habitación?')"
                                                   title="Remover">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        <?php elseif ($action == 'equipamientos'): ?>
            
            <div class="header-actions">
                <h3><i class="bi bi-grid"></i> Tipos de Equipamiento</h3>
                <div>
                    <a href="?action=crear_equipamiento" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Nuevo Tipo
                    </a>
                    <?php if ($es_superadmin): ?>
                    <a href="?action=cargar_default" class="btn btn-success" onclick="return confirm('¿Cargar equipamiento por defecto?')">
                        <i class="bi bi-download"></i> Cargar por Defecto
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="row">
                <?php if (empty($equipamientos)): ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center py-5">
                            <i class="bi bi-tools" style="font-size: 3rem;"></i>
                            <h4 class="mt-3">No hay tipos de equipamiento registrados</h4>
                            <p class="mb-4">Comienza creando tu primer tipo de equipamiento.</p>
                            <div>
                                <a href="?action=crear_equipamiento" class="btn btn-primary btn-lg">
                                    <i class="bi bi-plus-lg"></i> Crear Nuevo
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($equipamientos as $eq): ?>
                        <div class="col-md-4 col-lg-3 mb-4">
                            <div class="card equipamiento-card position-relative">
                                <?php if ($es_superadmin): ?>
                                <div class="estado-badge">
                                    <span class="badge <?php echo $eq['activo'] ? 'bg-success' : 'bg-secondary'; ?>">
                                        <?php echo $eq['activo'] ? 'Activo' : 'Inactivo'; ?>
                                    </span>
                                </div>
                                <?php endif; ?>
                                
                                <div class="card-body text-center">
                                    <i class="bi <?php echo $eq['icono']; ?>" style="font-size: 2.5rem; color: var(--color-primary);"></i>
                                    <h5 class="mt-3"><?php echo htmlspecialchars($eq['nombre']); ?></h5>
                                    
                                    <?php if ($es_superadmin): ?>
                                    <div class="action-buttons">
                                        <a href="?action=edit_equipamiento&id=<?php echo $eq['id_equipamiento']; ?>" 
                                           class="btn btn-sm btn-warning btn-circle" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="?action=toggle_estado&id=<?php echo $eq['id_equipamiento']; ?>" 
                                           class="btn btn-sm <?php echo $eq['activo'] ? 'btn-secondary' : 'btn-success'; ?> btn-circle" 
                                           title="<?php echo $eq['activo'] ? 'Desactivar' : 'Activar'; ?>">
                                            <i class="bi <?php echo $eq['activo'] ? 'bi-pause-circle' : 'bi-play-circle'; ?>"></i>
                                        </a>
                                        <a href="?action=delete_equipamiento&id=<?php echo $eq['id_equipamiento']; ?>" 
                                           class="btn btn-sm btn-danger btn-circle" 
                                           onclick="return confirm('¿Eliminar este tipo de equipamiento?')"
                                           title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        <?php elseif ($action == 'crear_equipamiento'): ?>
            
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-plus-lg"></i> Nuevo Tipo de Equipamiento
                </div>
                <div class="card-body">
                    <form method="POST" action="?action=store_equipamiento">
                        <div class="mb-3">
                            <label class="form-label">Nombre del equipamiento <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nombre"
                                value="<?php echo isset($_SESSION['old_data']['nombre']) ? htmlspecialchars($_SESSION['old_data']['nombre']) : ''; ?>"
                                placeholder="Ej: TV LED, Aire acondicionado, Caja fuerte..." required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ícono Bootstrap Icons</label>
                            <select class="form-control" name="icono" id="iconoSelect">
                                <option value="bi-tv">TV / Pantalla</option>
                                <option value="bi-snow">Aire acondicionado</option>
                                <option value="bi-wifi">WiFi</option>
                                <option value="bi-safe">Caja fuerte</option>
                                <option value="bi-cup">Cafetera</option>
                                <option value="bi-droplet">Minibar</option>
                                <option value="bi-brightness-high">Ventilador</option>
                                <option value="bi-fan">Ventilador de techo</option>
                                <option value="bi-thermometer-sun">Calefacción</option>
                                <option value="bi-door-open">Puerta</option>
                                <option value="bi-shield-check">Seguridad</option>
                                <option value="bi-star">Estrella</option>
                                <option value="bi-egg-fried">Microondas</option>
                                <option value="bi-cup-hot">Hervidor</option>
                                <option value="bi-wind">Secador</option>
                                <option value="bi-laptop">Escritorio</option>
                                <option value="bi-water">Baño</option>
                                <option value="bi-eye">Vista</option>
                                <option value="bi-tree">Vista montaña</option>
                                <option value="bi-telephone">Teléfono</option>
                                <option value="bi-alarm">Despertador</option>
                                <option value="bi-bell">Servicio</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Vista previa:</label>
                            <div class="p-3 border rounded text-center">
                                <i id="iconoPreview" class="bi bi-tv" style="font-size: 2rem; color: var(--color-primary);"></i>
                            </div>
                        </div>

                        <hr>
                        <div class="text-end">
                            <a href="?action=equipamientos" class="btn btn-secondary me-2">Cancelar</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Crear Equipamiento
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        <?php elseif ($action == 'edit_equipamiento' && $equipamiento_edit): ?>
            
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-pencil"></i> Editar Equipamiento: <?php echo htmlspecialchars($equipamiento_edit['nombre']); ?>
                </div>
                <div class="card-body">
                    <form method="POST" action="?action=update_equipamiento&id=<?php echo $equipamiento_edit['id_equipamiento']; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Nombre del equipamiento <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nombre"
                                value="<?php echo isset($_SESSION['old_data']['nombre']) ? htmlspecialchars($_SESSION['old_data']['nombre']) : htmlspecialchars($equipamiento_edit['nombre']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ícono Bootstrap Icons</label>
                            <select class="form-control" name="icono" id="iconoSelectEdit">
                                <option value="bi-tv" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-tv' ? 'selected' : ''; ?>>TV / Pantalla</option>
                                <option value="bi-snow" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-snow' ? 'selected' : ''; ?>>Aire acondicionado</option>
                                <option value="bi-wifi" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-wifi' ? 'selected' : ''; ?>>WiFi</option>
                                <option value="bi-safe" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-safe' ? 'selected' : ''; ?>>Caja fuerte</option>
                                <option value="bi-cup" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-cup' ? 'selected' : ''; ?>>Cafetera</option>
                                <option value="bi-droplet" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-droplet' ? 'selected' : ''; ?>>Minibar</option>
                                <option value="bi-brightness-high" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-brightness-high' ? 'selected' : ''; ?>>Ventilador</option>
                                <option value="bi-fan" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-fan' ? 'selected' : ''; ?>>Ventilador de techo</option>
                                <option value="bi-thermometer-sun" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-thermometer-sun' ? 'selected' : ''; ?>>Calefacción</option>
                                <option value="bi-egg-fried" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-egg-fried' ? 'selected' : ''; ?>>Microondas</option>
                                <option value="bi-cup-hot" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-cup-hot' ? 'selected' : ''; ?>>Hervidor</option>
                                <option value="bi-wind" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-wind' ? 'selected' : ''; ?>>Secador</option>
                                <option value="bi-laptop" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-laptop' ? 'selected' : ''; ?>>Escritorio</option>
                                <option value="bi-water" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-water' ? 'selected' : ''; ?>>Baño</option>
                                <option value="bi-eye" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-eye' ? 'selected' : ''; ?>>Vista</option>
                                <option value="bi-tree" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-tree' ? 'selected' : ''; ?>>Vista montaña</option>
                                <option value="bi-telephone" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-telephone' ? 'selected' : ''; ?>>Teléfono</option>
                                <option value="bi-alarm" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-alarm' ? 'selected' : ''; ?>>Despertador</option>
                                <option value="bi-bell" <?php echo ($_SESSION['old_data']['icono'] ?? $equipamiento_edit['icono']) == 'bi-bell' ? 'selected' : ''; ?>>Servicio</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="activo" id="activoCheck"
                                    <?php echo (isset($_SESSION['old_data']['activo']) ? $_SESSION['old_data']['activo'] : $equipamiento_edit['activo']) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="activoCheck">Equipamiento activo</label>
                            </div>
                        </div>

                        <hr>
                        <div class="text-end">
                            <a href="?action=equipamientos" class="btn btn-secondary me-2">Cancelar</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Actualizar
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        <?php elseif ($action == 'asignar'): ?>
            
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-plus-circle"></i> Asignar Equipamiento a Habitación
                </div>
                <div class="card-body">
                    <form method="POST" action="?action=store_asignacion">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Habitación <span class="text-danger">*</span></label>
                                <select class="form-control" name="id_habitacion" required>
                                    <option value="">Seleccione una habitación</option>
                                    <?php foreach ($habitaciones as $hab): ?>
                                        <option value="<?php echo $hab['id_habitacion']; ?>">
                                            <?php
                                            if ($es_superadmin) {
                                                echo $hab['hotel_nombre'] . ' - ';
                                            }
                                            echo 'Hab #' . $hab['numero_habitacion'] . ' (Piso ' . $hab['piso'] . ')';
                                            ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Equipamiento <span class="text-danger">*</span></label>
                                <select class="form-control" name="id_equipamiento" required>
                                    <option value="">Seleccione equipamiento</option>
                                    <?php foreach ($equipamientos as $eq): ?>
                                        <?php if ($eq['activo']): ?>
                                            <option value="<?php echo $eq['id_equipamiento']; ?>">
                                                <?php echo htmlspecialchars($eq['nombre']); ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-2 mb-3">
                                <label class="form-label">Cantidad</label>
                                <input type="number" class="form-control" name="cantidad" value="1" min="1">
                            </div>
                        </div>

                        <hr>
                        <div class="text-end">
                            <a href="?action=index" class="btn btn-secondary me-2">Cancelar</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Asignar Equipamiento
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        <?php elseif ($action == 'edit_asignacion' && $asignacion_edit): ?>
            
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-pencil"></i> Editar Asignación
                </div>
                <div class="card-body">
                    <p><strong>Habitación:</strong> #<?php echo $asignacion_edit['numero_habitacion']; ?></p>
                    <p><strong>Equipamiento:</strong> <?php echo htmlspecialchars($asignacion_edit['equipamiento_nombre']); ?></p>

                    <form method="POST" action="?action=update_asignacion&id=<?php echo $asignacion_edit['id_habitacion_equip']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Cantidad</label>
                            <input type="number" class="form-control" name="cantidad"
                                value="<?php echo isset($_SESSION['old_data']['cantidad']) ? $_SESSION['old_data']['cantidad'] : $asignacion_edit['cantidad']; ?>"
                                min="1" required>
                        </div>

                        <hr>
                        <div class="text-end">
                            <a href="?action=index" class="btn btn-secondary me-2">Cancelar</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Actualizar Cantidad
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('iconoSelect')?.addEventListener('change', function() {
            document.getElementById('iconoPreview').className = 'bi ' + this.value;
        });
    </script>
    
    <?php unset($_SESSION['old_data']); ?>
</body>
</html>