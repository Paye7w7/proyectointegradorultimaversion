<?php
// controllers/admin/promociones.php
require_once 'config/conexion.php';

// Verificar sesión
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación
if (!isset($_SESSION['id_usuario'])) {
    header('Location: /auth/login.php');
    exit();
}

// Verificar rol (1=Admin, 3=SuperAdmin)
if (!in_array($_SESSION['id_rol'], [1, 3])) {
    header('Location: /index.php');
    exit();
}

// ============================================
// DEFINIR VARIABLES PARA LA VISTA
// ============================================
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

// ============================================
// PROCESAR ACCIONES POST
// ============================================

// Guardar nueva promoción
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'store') {
    $conn = obtenerConexion();
    
    $id_hotel = ($_SESSION['id_rol'] == 1) ? $_SESSION['id_hotel'] : $_POST['id_hotel'];
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion'] ?? '');
    $descuento = (float)$_POST['descuento_porcentaje'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $codigo = strtoupper(trim($_POST['codigo_promocion']));
    
    // Validaciones básicas
    $errors = [];
    
    if (empty($nombre)) $errors[] = "El nombre es requerido";
    if (empty($descuento) || $descuento <= 0 || $descuento > 100) $errors[] = "El descuento debe ser entre 1 y 100";
    if (empty($fecha_inicio)) $errors[] = "La fecha de inicio es requerida";
    if (empty($fecha_fin)) $errors[] = "La fecha de fin es requerida";
    if (empty($codigo)) $errors[] = "El código es requerido";
    if (strtotime($fecha_fin) <= strtotime($fecha_inicio)) $errors[] = "La fecha de fin debe ser posterior a la fecha de inicio";
    
    // Verificar si el código ya existe
    if (empty($errors)) {
        $check = $conn->prepare("SELECT COUNT(*) as total FROM promociones WHERE codigo_promocion = ?");
        $check->bind_param("s", $codigo);
        $check->execute();
        $result = $check->get_result();
        $row = $result->fetch_assoc();
        
        if ($row['total'] > 0) {
            $errors[] = "El código de promoción ya existe";
        }
    }
    
    if (empty($errors)) {
        $query = "INSERT INTO promociones (id_hotel, nombre, descripcion, descuento_porcentaje, fecha_inicio, fecha_fin, codigo_promocion) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("issssss", $id_hotel, $nombre, $descripcion, $descuento, $fecha_inicio, $fecha_fin, $codigo);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Promoción creada exitosamente";
            
            // Registrar en logs
            $log = $conn->prepare("INSERT INTO logs (id_usuario, accion, tabla_afectada, id_registro_afectado, detalle, fecha) VALUES (?, 'CREACION', 'promociones', ?, ?, NOW())");
            $detalle = "Creó promoción: $nombre con código: $codigo";
            $log->bind_param("iis", $_SESSION['id_usuario'], $conn->insert_id, $detalle);
            $log->execute();
            
            $conn->close();
            header('Location: /admin/promociones.php');
            exit();
        } else {
            $errors[] = "Error al crear la promoción";
        }
    }
    
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_data'] = $_POST;
        $conn->close();
        header('Location: /admin/promociones.php?action=create');
        exit();
    }
    
    $conn->close();
}

// Actualizar promoción
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'update' && $id) {
    $conn = obtenerConexion();
    
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion'] ?? '');
    $descuento = (float)$_POST['descuento_porcentaje'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $codigo = strtoupper(trim($_POST['codigo_promocion']));
    
    // Validaciones básicas
    $errors = [];
    
    if (empty($nombre)) $errors[] = "El nombre es requerido";
    if (empty($descuento) || $descuento <= 0 || $descuento > 100) $errors[] = "El descuento debe ser entre 1 y 100";
    if (empty($fecha_inicio)) $errors[] = "La fecha de inicio es requerida";
    if (empty($fecha_fin)) $errors[] = "La fecha de fin es requerida";
    if (empty($codigo)) $errors[] = "El código es requerido";
    if (strtotime($fecha_fin) <= strtotime($fecha_inicio)) $errors[] = "La fecha de fin debe ser posterior a la fecha de inicio";
    
    // Verificar si el código ya existe (excluyendo el actual)
    if (empty($errors)) {
        $check = $conn->prepare("SELECT COUNT(*) as total FROM promociones WHERE codigo_promocion = ? AND id_promocion != ?");
        $check->bind_param("si", $codigo, $id);
        $check->execute();
        $result = $check->get_result();
        $row = $result->fetch_assoc();
        
        if ($row['total'] > 0) {
            $errors[] = "El código de promoción ya existe";
        }
    }
    
    if (empty($errors)) {
        $query = "UPDATE promociones SET nombre = ?, descripcion = ?, descuento_porcentaje = ?, fecha_inicio = ?, fecha_fin = ?, codigo_promocion = ? WHERE id_promocion = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssssssi", $nombre, $descripcion, $descuento, $fecha_inicio, $fecha_fin, $codigo, $id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Promoción actualizada exitosamente";
            
            // Registrar en logs
            $log = $conn->prepare("INSERT INTO logs (id_usuario, accion, tabla_afectada, id_registro_afectado, detalle, fecha) VALUES (?, 'ACTUALIZACION', 'promociones', ?, ?, NOW())");
            $detalle = "Actualizó promoción: $nombre";
            $log->bind_param("iis", $_SESSION['id_usuario'], $id, $detalle);
            $log->execute();
            
            $conn->close();
            header('Location: /admin/promociones.php');
            exit();
        } else {
            $errors[] = "Error al actualizar la promoción";
        }
    }
    
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_data'] = $_POST;
        $conn->close();
        header("Location: /admin/promociones.php?action=edit&id=$id");
        exit();
    }
    
    $conn->close();
}

// ============================================
// ACCIONES GET
// ============================================

$conn = obtenerConexion();

// Eliminar (soft delete)
if ($action == 'delete' && $id) {
    // Verificar permisos
    if ($_SESSION['id_rol'] == 1) { // Admin
        $check = $conn->prepare("SELECT id_hotel FROM promociones WHERE id_promocion = ?");
        $check->bind_param("i", $id);
        $check->execute();
        $result = $check->get_result();
        $promo = $result->fetch_assoc();
        
        if ($promo['id_hotel'] != $_SESSION['id_hotel']) {
            $_SESSION['error'] = "No tienes permiso para eliminar esta promoción";
            $conn->close();
            header('Location: /admin/promociones.php');
            exit();
        }
    }
    
    $query = "UPDATE promociones SET activo = 0 WHERE id_promocion = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Promoción eliminada exitosamente";
        
        // Registrar en logs
        $log = $conn->prepare("INSERT INTO logs (id_usuario, accion, tabla_afectada, id_registro_afectado, detalle, fecha) VALUES (?, 'ELIMINACION', 'promociones', ?, ?, NOW())");
        $detalle = "Eliminó promoción ID: $id";
        $log->bind_param("iis", $_SESSION['id_usuario'], $id, $detalle);
        $log->execute();
    } else {
        $_SESSION['error'] = "Error al eliminar la promoción";
    }
    
    $conn->close();
    header('Location: /admin/promociones.php');
    exit();
}

// Restaurar
if ($action == 'restore' && $id) {
    // Verificar permisos
    if ($_SESSION['id_rol'] == 1) { // Admin
        $check = $conn->prepare("SELECT id_hotel FROM promociones WHERE id_promocion = ?");
        $check->bind_param("i", $id);
        $check->execute();
        $result = $check->get_result();
        $promo = $result->fetch_assoc();
        
        if ($promo['id_hotel'] != $_SESSION['id_hotel']) {
            $_SESSION['error'] = "No tienes permiso para restaurar esta promoción";
            $conn->close();
            header('Location: /admin/promociones.php');
            exit();
        }
    }
    
    $query = "UPDATE promociones SET activo = 1 WHERE id_promocion = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Promoción restaurada exitosamente";
        
        // Registrar en logs
        $log = $conn->prepare("INSERT INTO logs (id_usuario, accion, tabla_afectada, id_registro_afectado, detalle, fecha) VALUES (?, 'RESTAURACION', 'promociones', ?, ?, NOW())");
        $detalle = "Restauró promoción ID: $id";
        $log->bind_param("iis", $_SESSION['id_usuario'], $id, $detalle);
        $log->execute();
    } else {
        $_SESSION['error'] = "Error al restaurar la promoción";
    }
    
    $conn->close();
    header('Location: /admin/promociones.php');
    exit();
}

// ============================================
// OBTENER DATOS PARA LAS VISTAS
// ============================================

// Para el listado (index)
if ($action == 'index') {
    $id_hotel = null;
    $estado = $_GET['estado'] ?? 'activas';
    
    // Filtro por hotel según rol
    if ($_SESSION['id_rol'] == 1) {
        $id_hotel = $_SESSION['id_hotel'];
    } elseif ($_SESSION['id_rol'] == 3 && !empty($_GET['id_hotel'])) {
        $id_hotel = (int)$_GET['id_hotel'];
    }
    
    // Construir query
    $query = "SELECT p.*, h.nombre as nombre_hotel 
              FROM promociones p
              JOIN hoteles h ON p.id_hotel = h.id_hotel";
    
    $where = [];
    $params = [];
    $types = "";
    
    if ($id_hotel) {
        $where[] = "p.id_hotel = ?";
        $params[] = $id_hotel;
        $types .= "i";
    }
    
    if ($estado == 'activas') {
        $where[] = "p.activo = 1";
    } elseif ($estado == 'inactivas') {
        $where[] = "p.activo = 0";
    }
    
    if (!empty($where)) {
        $query .= " WHERE " . implode(" AND ", $where);
    }
    
    $query .= " ORDER BY p.fecha_inicio DESC";
    
    $stmt = $conn->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $promociones = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Obtener hoteles para filtro (solo SuperAdmin)
    $hoteles = [];
    if ($_SESSION['id_rol'] == 3) {
        $hoteles = $conn->query("SELECT id_hotel, nombre FROM hoteles WHERE activo = 1 ORDER BY nombre")->fetch_all(MYSQLI_ASSOC);
    }
}

// Para edición (edit)
if ($action == 'edit' && $id) {
    $stmt = $conn->prepare("SELECT p.*, h.nombre as nombre_hotel FROM promociones p JOIN hoteles h ON p.id_hotel = h.id_hotel WHERE p.id_promocion = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $promocion = $stmt->get_result()->fetch_assoc();
    
    if (!$promocion) {
        $_SESSION['error'] = "Promoción no encontrada";
        $conn->close();
        header('Location: /admin/promociones.php');
        exit();
    }
    
    // Verificar permisos
    if ($_SESSION['id_rol'] == 1 && $promocion['id_hotel'] != $_SESSION['id_hotel']) {
        $_SESSION['error'] = "No tienes permiso para editar esta promoción";
        $conn->close();
        header('Location: /admin/promociones.php');
        exit();
    }
    
    // Obtener hoteles para SuperAdmin
    $hoteles = [];
    if ($_SESSION['id_rol'] == 3) {
        $hoteles = $conn->query("SELECT id_hotel, nombre FROM hoteles WHERE activo = 1 ORDER BY nombre")->fetch_all(MYSQLI_ASSOC);
    }
}

// Para ver detalles (show)
if ($action == 'show' && $id) {
    $stmt = $conn->prepare("SELECT p.*, h.nombre as nombre_hotel FROM promociones p JOIN hoteles h ON p.id_hotel = h.id_hotel WHERE p.id_promocion = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $promocion = $stmt->get_result()->fetch_assoc();
    
    if (!$promocion) {
        $_SESSION['error'] = "Promoción no encontrada";
        $conn->close();
        header('Location: /admin/promociones.php');
        exit();
    }
    
    // Verificar permisos
    if ($_SESSION['id_rol'] == 1 && $promocion['id_hotel'] != $_SESSION['id_hotel']) {
        $_SESSION['error'] = "No tienes permiso para ver esta promoción";
        $conn->close();
        header('Location: /admin/promociones.php');
        exit();
    }
    
    // Obtener logs
    $logs = $conn->prepare("SELECT l.*, u.nombre as usuario_nombre 
                            FROM logs l 
                            LEFT JOIN usuarios u ON l.id_usuario = u.id_usuario 
                            WHERE l.tabla_afectada = 'promociones' AND l.id_registro_afectado = ? 
                            ORDER BY l.fecha DESC LIMIT 20");
    $logs->bind_param("i", $id);
    $logs->execute();
    $logs = $logs->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Para crear (create)
if ($action == 'create' && $_SESSION['id_rol'] == 3) {
    $hoteles = $conn->query("SELECT id_hotel, nombre FROM hoteles WHERE activo = 1 ORDER BY nombre")->fetch_all(MYSQLI_ASSOC);
}

$conn->close();

// ============================================
// INCLUIR LA VISTA
// ============================================
require_once 'views/admin/promociones.php';
?>