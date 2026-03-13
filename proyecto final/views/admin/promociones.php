<?php
// ============================================
// ARCHIVO ÚNICO: Controlador + Vista
// ============================================

require_once '../../config/conexion.php';

// Iniciar sesión
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// PROCESAR ACCIONES (DELETE, RESTORE, POST)
// ============================================

$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

// Conectar a la base de datos
$conn = obtenerConexion();

// ELIMINAR (soft delete)
if ($action == 'delete' && $id) {
    $query = "UPDATE promociones SET activo = 0 WHERE id_promocion = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Promoción eliminada exitosamente";
    } else {
        $_SESSION['error'] = "Error al eliminar la promoción";
    }
    $stmt->close();
    $conn->close();
    header('Location: promociones.php');
    exit();
}

// RESTAURAR
if ($action == 'restore' && $id) {
    $query = "UPDATE promociones SET activo = 1 WHERE id_promocion = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Promoción restaurada exitosamente";
    } else {
        $_SESSION['error'] = "Error al restaurar la promoción";
    }
    $stmt->close();
    $conn->close();
    header('Location: promociones.php');
    exit();
}

// GUARDAR NUEVA PROMOCIÓN
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'store') {
    // IMPORTANTE: Capturar correctamente el id_hotel según tu estructura de sesión
    if (isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] == 1) {
        // Si es admin, usa el hotel de su sesión (está en $_SESSION['usuario']['id_hotel'])
        $id_hotel = $_SESSION['usuario']['id_hotel'] ?? null;
    } else {
        // Si es superadmin, usa el seleccionado en el formulario
        $id_hotel = $_POST['id_hotel'] ?? null;
    }
    
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $descuento = (float)($_POST['descuento_porcentaje'] ?? 0);
    $fecha_inicio = $_POST['fecha_inicio'] ?? '';
    $fecha_fin = $_POST['fecha_fin'] ?? '';
    $codigo = strtoupper(trim($_POST['codigo_promocion'] ?? ''));
    
    $errors = [];
    
    // Validaciones
    if (empty($id_hotel)) $errors[] = "El hotel es requerido";
    if (empty($nombre)) $errors[] = "El nombre es requerido";
    if ($descuento <= 0 || $descuento > 100) $errors[] = "El descuento debe ser entre 1 y 100";
    if (empty($fecha_inicio)) $errors[] = "La fecha de inicio es requerida";
    if (empty($fecha_fin)) $errors[] = "La fecha de fin es requerida";
    if (empty($codigo)) $errors[] = "El código es requerido";
    if (!empty($fecha_inicio) && !empty($fecha_fin) && strtotime($fecha_fin) <= strtotime($fecha_inicio)) {
        $errors[] = "La fecha de fin debe ser posterior a la fecha de inicio";
    }
    
    // Verificar código único
    if (empty($errors)) {
        $check = $conn->prepare("SELECT COUNT(*) as total FROM promociones WHERE codigo_promocion = ?");
        $check->bind_param("s", $codigo);
        $check->execute();
        $result = $check->get_result();
        $row = $result->fetch_assoc();
        if ($row['total'] > 0) $errors[] = "El código de promoción ya existe";
        $check->close();
    }
    
    if (empty($errors)) {
        $query = "INSERT INTO promociones (id_hotel, nombre, descripcion, descuento_porcentaje, fecha_inicio, fecha_fin, codigo_promocion) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("issssss", $id_hotel, $nombre, $descripcion, $descuento, $fecha_inicio, $fecha_fin, $codigo);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Promoción creada exitosamente";
        } else {
            $errors[] = "Error al crear la promoción: " . $conn->error;
        }
        $stmt->close();
    }
    
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_data'] = $_POST;
        $conn->close();
        header('Location: promociones.php?action=create');
        exit();
    }
    
    $conn->close();
    header('Location: promociones.php');
    exit();
}

// ACTUALIZAR PROMOCIÓN
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'update' && $id) {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $descuento = (float)($_POST['descuento_porcentaje'] ?? 0);
    $fecha_inicio = $_POST['fecha_inicio'] ?? '';
    $fecha_fin = $_POST['fecha_fin'] ?? '';
    $codigo = strtoupper(trim($_POST['codigo_promocion'] ?? ''));
    
    $errors = [];
    
    if (empty($nombre)) $errors[] = "El nombre es requerido";
    if ($descuento <= 0 || $descuento > 100) $errors[] = "El descuento debe ser entre 1 y 100";
    if (empty($fecha_inicio)) $errors[] = "La fecha de inicio es requerida";
    if (empty($fecha_fin)) $errors[] = "La fecha de fin es requerida";
    if (empty($codigo)) $errors[] = "El código es requerido";
    if (!empty($fecha_inicio) && !empty($fecha_fin) && strtotime($fecha_fin) <= strtotime($fecha_inicio)) {
        $errors[] = "La fecha de fin debe ser posterior a la fecha de inicio";
    }
    
    // Verificar código único (excluyendo actual)
    if (empty($errors)) {
        $check = $conn->prepare("SELECT COUNT(*) as total FROM promociones WHERE codigo_promocion = ? AND id_promocion != ?");
        $check->bind_param("si", $codigo, $id);
        $check->execute();
        $result = $check->get_result();
        $row = $result->fetch_assoc();
        if ($row['total'] > 0) $errors[] = "El código de promoción ya existe";
        $check->close();
    }
    
    if (empty($errors)) {
        $query = "UPDATE promociones SET nombre = ?, descripcion = ?, descuento_porcentaje = ?, fecha_inicio = ?, fecha_fin = ?, codigo_promocion = ? WHERE id_promocion = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssssssi", $nombre, $descripcion, $descuento, $fecha_inicio, $fecha_fin, $codigo, $id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Promoción actualizada exitosamente";
        } else {
            $errors[] = "Error al actualizar la promoción";
        }
        $stmt->close();
    }
    
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_data'] = $_POST;
        $conn->close();
        header("Location: promociones.php?action=edit&id=$id");
        exit();
    }
    
    $conn->close();
    header('Location: promociones.php');
    exit();
}

// ============================================
// OBTENER DATOS PARA LAS VISTAS
// ============================================

$promociones = [];
$promocion = null;
$hoteles = [];
$logs = [];

// LISTADO (INDEX) - MODIFICAR ESTA PARTE
if ($action == 'index') {
    $query = "SELECT p.*, h.nombre as nombre_hotel 
              FROM promociones p
              JOIN hoteles h ON p.id_hotel = h.id_hotel";
    
    // 👇 AGREGAR ESTE FILTRO
    if (isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] == 1) {
        // Si es admin, filtrar por su hotel
        $id_hotel = $_SESSION['usuario']['id_hotel'] ?? 0;
        $query .= " WHERE p.id_hotel = " . $id_hotel;
    }
    // 👆 HASTA AQUÍ EL FILTRO
    
    $query .= " ORDER BY p.fecha_inicio DESC";
    
    $result = $conn->query($query);
    if ($result) {
        $promociones = $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Hoteles para filtro (solo si es superadmin)
    if (isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] == 3) {
        $hoteles_result = $conn->query("SELECT id_hotel, nombre FROM hoteles WHERE activo = 1 ORDER BY nombre");
        if ($hoteles_result) {
            $hoteles = $hoteles_result->fetch_all(MYSQLI_ASSOC);
        }
    }
}

// EDITAR
if ($action == 'edit' && $id) {
    $stmt = $conn->prepare("SELECT p.*, h.nombre as nombre_hotel FROM promociones p JOIN hoteles h ON p.id_hotel = h.id_hotel WHERE p.id_promocion = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $promocion = $result->fetch_assoc();
    $stmt->close();
    
    // Hoteles para superadmin
    if (isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] == 3) {
        $hoteles_result = $conn->query("SELECT id_hotel, nombre FROM hoteles WHERE activo = 1 ORDER BY nombre");
        if ($hoteles_result) {
            $hoteles = $hoteles_result->fetch_all(MYSQLI_ASSOC);
        }
    }
}

// VER DETALLES
if ($action == 'show' && $id) {
    $stmt = $conn->prepare("SELECT p.*, h.nombre as nombre_hotel FROM promociones p JOIN hoteles h ON p.id_hotel = h.id_hotel WHERE p.id_promocion = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $promocion = $result->fetch_assoc();
    $stmt->close();
    
    // Logs
    $log_stmt = $conn->prepare("SELECT l.*, u.nombre as usuario_nombre 
                                FROM logs l 
                                LEFT JOIN usuarios u ON l.id_usuario = u.id_usuario 
                                WHERE l.tabla_afectada = 'promociones' AND l.id_registro_afectado = ? 
                                ORDER BY l.fecha DESC LIMIT 20");
    $log_stmt->bind_param("i", $id);
    $log_stmt->execute();
    $log_result = $log_stmt->get_result();
    $logs = $log_result->fetch_all(MYSQLI_ASSOC);
    $log_stmt->close();
}

// CREAR (solo para superadmin)
if ($action == 'create') {
    // Para superadmin, obtener hoteles
    if (isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] == 3) {
        $hoteles_result = $conn->query("SELECT id_hotel, nombre FROM hoteles WHERE activo = 1 ORDER BY nombre");
        if ($hoteles_result) {
            $hoteles = $hoteles_result->fetch_all(MYSQLI_ASSOC);
        }
    }
}

$conn->close();

// ============================================
// A PARTIR DE AQUÍ ES LA VISTA HTML
// ============================================
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php 
        if ($action == 'create') echo 'Nueva Promoción';
        elseif ($action == 'edit') echo 'Editar Promoción';
        elseif ($action == 'show') echo 'Detalles de Promoción';
        else echo 'Gestión de Promociones';
    ?> - Alojate</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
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
            background-color: #f5f5f5;
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            padding: 0;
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
        
        .table-hover tbody tr:hover {
            background-color: rgba(242, 207, 29, 0.05);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            border-left: 4px solid #28a745;
            border-radius: 8px;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            border-left: 4px solid #dc3545;
            border-radius: 8px;
        }
        
        .code-display {
            font-family: monospace;
            font-size: 1.1rem;
            letter-spacing: 1px;
            background: linear-gradient(135deg, var(--color-dark), var(--color-accent));
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
        }
        
        .form-control, .form-select {
            border: 1px solid rgba(217, 111, 50, 0.2);
            border-radius: 8px;
            padding: 0.6rem 1rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 0.2rem rgba(242, 207, 29, 0.25);
        }
        
        .btn-group .btn {
            margin: 0 2px;
            border-radius: 6px !important;
        }
        
        .required-field {
            color: #dc3545;
            font-weight: bold;
        }
        
        .hotel-info {
            background-color: #e9ecef;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid var(--color-primary);
        }
    </style>
</head>
<body>

    <?php include '../partials/navbaradmin.php'; ?>

    <div class="container-fluid">
        <div class="row">
            <main class="col-12 px-md-4 main-content">
                
                <!-- Barra de título -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2" style="color: var(--color-darker);">
                        <?php 
                        if ($action == 'create') echo 'Nueva Promoción';
                        elseif ($action == 'edit') echo 'Editar Promoción';
                        elseif ($action == 'show') echo 'Detalles de Promoción';
                        else echo 'Gestión de Promociones';
                        ?>
                    </h1>
                    
                    <?php if ($action === 'index'): ?>
                        <a href="?action=create" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Nueva Promoción
                        </a>
                    <?php elseif ($action === 'show' && isset($id)): ?>
                        <div>
                            <a href="?action=edit&id=<?php echo $id; ?>" class="btn btn-warning">
                                <i class="bi bi-pencil-square"></i> Editar
                            </a>
                            <a href="promociones.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Volver
                            </a>
                        </div>
                    <?php elseif ($action !== 'index'): ?>
                        <a href="promociones.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Mensajes -->
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle-fill"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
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

                <!-- ==================== VISTA INDEX ==================== -->
                <?php if ($action === 'index'): ?>
                    
                    <!-- Filtros -->
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-funnel"></i> Filtrar Promociones
                        </div>
                        <div class="card-body">
                            <form method="GET" action="" class="row g-3">
                                <input type="hidden" name="action" value="index">
                                
                                <div class="col-md-3">
                                    <label class="form-label">Estado</label>
                                    <select name="estado" class="form-select">
                                        <option value="activas" <?php echo (isset($_GET['estado']) && $_GET['estado'] === 'activas') ? 'selected' : ''; ?>>Activas</option>
                                        <option value="todas" <?php echo (isset($_GET['estado']) && $_GET['estado'] === 'todas') ? 'selected' : ''; ?>>Todas</option>
                                        <option value="inactivas" <?php echo (isset($_GET['estado']) && $_GET['estado'] === 'inactivas') ? 'selected' : ''; ?>>Inactivas</option>
                                    </select>
                                </div>
                                
                                <?php if (isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] == 3 && !empty($hoteles)): ?>
                                <div class="col-md-3">
                                    <label class="form-label">Hotel</label>
                                    <select name="id_hotel" class="form-select">
                                        <option value="">Todos los hoteles</option>
                                        <?php foreach ($hoteles as $hotel): ?>
                                            <option value="<?php echo $hotel['id_hotel']; ?>">
                                                <?php echo htmlspecialchars($hotel['nombre']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <?php endif; ?>
                                
                                <div class="col-md-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-search"></i> Filtrar
                                    </button>
                                    <a href="promociones.php" class="btn btn-secondary ms-2">
                                        <i class="bi bi-arrow-counterclockwise"></i> Limpiar
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Tabla -->
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Hotel</th>
                                            <th>Nombre</th>
                                            <th>Código</th>
                                            <th>Descuento</th>
                                            <th>Vigencia</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($promociones)): ?>
                                            <tr>
                                                <td colspan="8" class="text-center py-4">
                                                    <i class="bi bi-info-circle" style="font-size: 2rem; color: var(--color-accent);"></i>
                                                    <p class="text-muted mt-2">No hay promociones registradas</p>
                                                    <a href="?action=create" class="btn btn-primary btn-sm">
                                                        <i class="bi bi-plus-circle"></i> Crear promoción
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($promociones as $promo): ?>
                                                <tr>
                                                    <td><span class="badge bg-secondary">#<?php echo $promo['id_promocion']; ?></span></td>
                                                    <td><strong><?php echo htmlspecialchars($promo['nombre_hotel']); ?></strong></td>
                                                    <td><?php echo htmlspecialchars($promo['nombre']); ?></td>
                                                    <td><span class="code-display"><?php echo $promo['codigo_promocion']; ?></span></td>
                                                    <td><span class="badge bg-success"><?php echo $promo['descuento_porcentaje']; ?>%</span></td>
                                                    <td>
                                                        <small>
                                                            <?php echo date('d/m/Y', strtotime($promo['fecha_inicio'])); ?> - 
                                                            <?php echo date('d/m/Y', strtotime($promo['fecha_fin'])); ?>
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <?php 
                                                        $hoy = date('Y-m-d');
                                                        $activa = ($promo['activo'] == 1 && $promo['fecha_inicio'] <= $hoy && $promo['fecha_fin'] >= $hoy);
                                                        ?>
                                                        <?php if ($activa): ?>
                                                            <span class="badge bg-success">Activa</span>
                                                        <?php elseif ($promo['activo'] == 0): ?>
                                                            <span class="badge bg-danger">Inactiva</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-warning text-dark">Vencida</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="?action=show&id=<?php echo $promo['id_promocion']; ?>" class="btn btn-sm btn-info" title="Ver">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                            <a href="?action=edit&id=<?php echo $promo['id_promocion']; ?>" class="btn btn-sm btn-warning" title="Editar">
                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                            <?php if ($promo['activo'] == 1): ?>
                                                                <a href="?action=delete&id=<?php echo $promo['id_promocion']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Desactivar esta promoción?')" title="Desactivar">
                                                                    <i class="bi bi-trash"></i>
                                                                </a>
                                                            <?php else: ?>
                                                                <a href="?action=restore&id=<?php echo $promo['id_promocion']; ?>" class="btn btn-sm btn-success" onclick="return confirm('¿Restaurar esta promoción?')" title="Restaurar">
                                                                    <i class="bi bi-arrow-clockwise"></i>
                                                                </a>
                                                            <?php endif; ?>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                <!-- ==================== VISTA CREATE ==================== -->
                <?php elseif ($action === 'create'): ?>
                    
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-plus-circle"></i> Datos de la nueva promoción
                        </div>
                        <div class="card-body">
                            
                            <?php if (isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] == 1): ?>
                                <!-- Si es admin, mostrar hotel asignado (solo lectura) -->
                                <div class="hotel-info">
                                    <i class="bi bi-building"></i> 
                                    <strong>Hotel asignado:</strong> 
                                    <?php echo htmlspecialchars($_SESSION['usuario']['nombre_hotel'] ?? 'Hotel no asignado'); ?>
                                </div>
                                <!-- Campo oculto con el id_hotel -->
                                <input type="hidden" name="id_hotel" value="<?php echo $_SESSION['usuario']['id_hotel'] ?? ''; ?>">
                            <?php endif; ?>
                            
                            <form method="POST" action="?action=store">
                                
                                <?php if (isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] == 3 && !empty($hoteles)): ?>
                                <div class="mb-3">
                                    <label class="form-label">Hotel <span class="required-field">*</span></label>
                                    <select class="form-control" name="id_hotel" required>
                                        <option value="">-- Seleccione un hotel --</option>
                                        <?php foreach ($hoteles as $hotel): ?>
                                            <option value="<?php echo $hotel['id_hotel']; ?>" 
                                                <?php echo (isset($_SESSION['old_data']['id_hotel']) && $_SESSION['old_data']['id_hotel'] == $hotel['id_hotel']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($hotel['nombre']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <?php endif; ?>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nombre <span class="required-field">*</span></label>
                                        <input type="text" class="form-control" name="nombre" 
                                               value="<?php echo isset($_SESSION['old_data']['nombre']) ? htmlspecialchars($_SESSION['old_data']['nombre']) : ''; ?>" 
                                               required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Código <span class="required-field">*</span></label>
                                        <input type="text" class="form-control" name="codigo_promocion" 
                                               value="<?php echo isset($_SESSION['old_data']['codigo_promocion']) ? htmlspecialchars($_SESSION['old_data']['codigo_promocion']) : ''; ?>" 
                                               required placeholder="Ej: VERANO2024">
                                        <small class="text-muted">Se guardará en mayúsculas automáticamente</small>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Descripción</label>
                                    <textarea class="form-control" name="descripcion" rows="3"><?php echo isset($_SESSION['old_data']['descripcion']) ? htmlspecialchars($_SESSION['old_data']['descripcion']) : ''; ?></textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Descuento (%) <span class="required-field">*</span></label>
                                        <input type="number" class="form-control" name="descuento_porcentaje" 
                                               value="<?php echo isset($_SESSION['old_data']['descuento_porcentaje']) ? htmlspecialchars($_SESSION['old_data']['descuento_porcentaje']) : ''; ?>" 
                                               required min="1" max="100" step="0.01">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Fecha Inicio <span class="required-field">*</span></label>
                                        <input type="date" class="form-control" name="fecha_inicio" 
                                               value="<?php echo isset($_SESSION['old_data']['fecha_inicio']) ? htmlspecialchars($_SESSION['old_data']['fecha_inicio']) : ''; ?>" 
                                               required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Fecha Fin <span class="required-field">*</span></label>
                                        <input type="date" class="form-control" name="fecha_fin" 
                                               value="<?php echo isset($_SESSION['old_data']['fecha_fin']) ? htmlspecialchars($_SESSION['old_data']['fecha_fin']) : ''; ?>" required>
                                    </div>
                                </div>

                                <hr>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-lg"></i> Guardar Promoción
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                <!-- ==================== VISTA EDIT ==================== -->
                <?php elseif ($action === 'edit' && isset($promocion)): ?>
                    
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-pencil-square"></i> Editando: <?php echo htmlspecialchars($promocion['nombre']); ?>
                        </div>
                        <div class="card-body">
                            
                            <div class="hotel-info">
                                <i class="bi bi-building"></i> 
                                <strong>Hotel:</strong> <?php echo htmlspecialchars($promocion['nombre_hotel']); ?>
                                <?php if ($promocion['activo'] == 0): ?>
                                    <span class="badge bg-danger ms-2">INACTIVA</span>
                                <?php endif; ?>
                            </div>
                            
                            <form method="POST" action="?action=update&id=<?php echo $promocion['id_promocion']; ?>">
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nombre <span class="required-field">*</span></label>
                                        <input type="text" class="form-control" name="nombre" 
                                               value="<?php echo isset($_SESSION['old_data']['nombre']) ? htmlspecialchars($_SESSION['old_data']['nombre']) : htmlspecialchars($promocion['nombre']); ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Código <span class="required-field">*</span></label>
                                        <input type="text" class="form-control" name="codigo_promocion" 
                                               value="<?php echo isset($_SESSION['old_data']['codigo_promocion']) ? htmlspecialchars($_SESSION['old_data']['codigo_promocion']) : htmlspecialchars($promocion['codigo_promocion']); ?>" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Descripción</label>
                                    <textarea class="form-control" name="descripcion" rows="3"><?php echo isset($_SESSION['old_data']['descripcion']) ? htmlspecialchars($_SESSION['old_data']['descripcion']) : htmlspecialchars($promocion['descripcion'] ?? ''); ?></textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Descuento (%) <span class="required-field">*</span></label>
                                        <input type="number" class="form-control" name="descuento_porcentaje" 
                                               value="<?php echo isset($_SESSION['old_data']['descuento_porcentaje']) ? htmlspecialchars($_SESSION['old_data']['descuento_porcentaje']) : $promocion['descuento_porcentaje']; ?>" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Fecha Inicio <span class="required-field">*</span></label>
                                        <input type="date" class="form-control" name="fecha_inicio" 
                                               value="<?php echo isset($_SESSION['old_data']['fecha_inicio']) ? htmlspecialchars($_SESSION['old_data']['fecha_inicio']) : $promocion['fecha_inicio']; ?>" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Fecha Fin <span class="required-field">*</span></label>
                                        <input type="date" class="form-control" name="fecha_fin" 
                                               value="<?php echo isset($_SESSION['old_data']['fecha_fin']) ? htmlspecialchars($_SESSION['old_data']['fecha_fin']) : $promocion['fecha_fin']; ?>" required>
                                    </div>
                                </div>

                                <hr>
                                <div class="text-end">
                                    <?php if ($promocion['activo'] == 0): ?>
                                        <a href="?action=restore&id=<?php echo $promocion['id_promocion']; ?>" class="btn btn-success me-2" onclick="return confirm('¿Restaurar esta promoción?')">
                                            <i class="bi bi-arrow-clockwise"></i> Restaurar
                                        </a>
                                    <?php endif; ?>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-lg"></i> Actualizar Promoción
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                <!-- ==================== VISTA SHOW ==================== -->
                <?php elseif ($action === 'show' && isset($promocion)): ?>
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <i class="bi bi-info-circle"></i> Información General
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr><th>ID:</th><td>#<?php echo $promocion['id_promocion']; ?></td></tr>
                                        <tr><th>Hotel:</th><td><span class="badge bg-primary"><?php echo htmlspecialchars($promocion['nombre_hotel']); ?></span></td></tr>
                                        <tr><th>Nombre:</th><td><?php echo htmlspecialchars($promocion['nombre']); ?></td></tr>
                                        <tr><th>Código:</th><td><span class="badge bg-secondary"><?php echo $promocion['codigo_promocion']; ?></span></td></tr>
                                        <tr><th>Descripción:</th><td><?php echo nl2br(htmlspecialchars($promocion['descripcion'] ?? 'Sin descripción')); ?></td></tr>
                                        <tr><th>Descuento:</th><td><span class="badge bg-success"><?php echo $promocion['descuento_porcentaje']; ?>%</span></td></tr>
                                        <tr><th>Fecha Inicio:</th><td><?php echo date('d/m/Y', strtotime($promocion['fecha_inicio'])); ?></td></tr>
                                        <tr><th>Fecha Fin:</th><td><?php echo date('d/m/Y', strtotime($promocion['fecha_fin'])); ?></td></tr>
                                        <tr><th>Estado:</th><td>
                                            <?php 
                                            $hoy = date('Y-m-d');
                                            $activa = ($promocion['activo'] == 1 && $promocion['fecha_inicio'] <= $hoy && $promocion['fecha_fin'] >= $hoy);
                                            ?>
                                            <?php if ($activa): ?>
                                                <span class="badge bg-success">Activa</span>
                                            <?php elseif ($promocion['activo'] == 0): ?>
                                                <span class="badge bg-danger">Inactiva</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning">Vencida</span>
                                            <?php endif; ?>
                                        </td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php endif; ?>
                
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Validación de fechas
        <?php if ($action === 'create' || $action === 'edit'): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const fechaInicio = document.querySelector('input[name="fecha_inicio"]');
            const fechaFin = document.querySelector('input[name="fecha_fin"]');
            
            if (fechaInicio && fechaFin) {
                fechaInicio.addEventListener('change', function() {
                    fechaFin.min = this.value;
                });
            }
        });
        <?php endif; ?>
    </script>
    
    <?php 
    // Limpiar datos de sesión
    unset($_SESSION['old_data']); 
    ?>
</body>
</html>