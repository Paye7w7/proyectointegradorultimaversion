<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once __DIR__ . '/../config/conexion.php';
$conexion = obtenerConexion();

$id_usuario = intval($_SESSION['usuario']['id_usuario']);

// ✅ Manejar edición de comentario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar'])) {
    $id_comentario = intval($_POST['id_comentario']);
    $comentario = trim($_POST['comentario']);
    $calificacion = intval($_POST['calificacion']);

    if (!empty($comentario) && $calificacion >= 1 && $calificacion <= 5) {
        $sqlUpdate = "UPDATE comentarios SET comentario = ?, calificacion = ? WHERE id_comentario = ? AND id_usuario = ?";
        $stmt = $conexion->prepare($sqlUpdate);
        $stmt->bind_param("siii", $comentario, $calificacion, $id_comentario, $id_usuario);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: ../views/huesped/mis_comentarios.php");
    exit();
}


// Acción para activar comentario
if (isset($_GET['activar'])) {
    $id_comentario = intval($_GET['activar']);
    $sqlActivar = "UPDATE comentarios SET activo = 1 WHERE id_comentario = ? AND id_usuario = ?";
    $stmt = $conexion->prepare($sqlActivar);
    $stmt->bind_param("ii", $id_comentario, $id_usuario);
    $stmt->execute();
    $stmt->close();

    header("Location: ../views/huesped/mis_comentarios.php");
    exit();
}


if (isset($_GET['desactivar'])) {
    $id_comentario = intval($_GET['desactivar']);
    $sqlDesactivar = "UPDATE comentarios SET activo = 0 WHERE id_comentario = ? AND id_usuario = ?";
    $stmt = $conexion->prepare($sqlDesactivar);
    $stmt->bind_param("ii", $id_comentario, $id_usuario);
    $stmt->execute();
    $stmt->close();

    header("Location: ../views/huesped/mis_comentarios.php");
    exit();
}

if (isset($_GET['eliminar'])) {
    $id_comentario = intval($_GET['eliminar']);

    // Eliminar comentario de tabla pivote primero
    $sqlDeletePivote = "DELETE FROM hoteles_comentario WHERE id_comentario = ? LIMIT 1";
    $stmt = $conexion->prepare($sqlDeletePivote);
    $stmt->bind_param("i", $id_comentario);
    $stmt->execute();
    $stmt->close();

    // Eliminar comentario
    $sqlDeleteComentario = "DELETE FROM comentarios WHERE id_comentario = ? AND id_usuario = ? LIMIT 1";
    $stmt = $conexion->prepare($sqlDeleteComentario);
    $stmt->bind_param("ii", $id_comentario, $id_usuario);
    $stmt->execute();
    $stmt->close();

    header("Location: ../views/huesped/mis_comentarios.php");
    exit();
}

// Obtener todos los comentarios del usuario (activos y desactivados)
$sql = "SELECT c.id_comentario, c.comentario, c.calificacion, c.fecha, c.activo, h.nombre AS nombre_hotel
        FROM comentarios c
        INNER JOIN hoteles_comentario hc ON c.id_comentario = hc.id_comentario
        INNER JOIN hoteles h ON hc.id_hotel = h.id_hotel
        WHERE c.id_usuario = ?
        ORDER BY c.fecha DESC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();

$comentarios = [];
while ($fila = $resultado->fetch_assoc()) {
    $comentarios[] = $fila;
}

$stmt->close();
$conexion->close();
?>
