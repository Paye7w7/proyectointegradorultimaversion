<?php
// Evitar error si la sesión ya está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

require_once __DIR__ . '/../config/conexion.php';

$conexion = obtenerConexion();

$id_admin = $_SESSION['usuario']['id_usuario'];

// Consulta para obtener las reservas de los hoteles que le pertenecen al administrador
$sql = "SELECT 
            r.id_reservas,
            r.fecha_inicio,
            r.fecha_fin,
            r.monto_total,
            r.estado,
            r.activo,
            h.numero_habitacion,
            h.imagenes,
            ht.nombre AS nombre_hotel
        FROM reservas r
        INNER JOIN habitaciones h ON r.id_habitacion = h.id_habitacion
        INNER JOIN hoteles ht ON h.id_hotel = ht.id_hotel
        WHERE ht.id_usuario = ?
        ORDER BY r.fecha_inicio DESC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_admin);
$stmt->execute();
$resultado = $stmt->get_result();

$reservas = [];
while ($fila = $resultado->fetch_assoc()) {
    $reservas[] = $fila;
}

$stmt->close();
$conexion->close();
?>
