<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 2) {
    header("Location: ../views/auth/login.php");
    exit();
}

$id_usuario = $_SESSION['usuario']['id_usuario'];
$conexion = obtenerConexion();

$sql = "
    SELECT r.*, h.numero_habitacion, h.id_hotel, ht.nombre AS nombre_hotel
    FROM reservas r
    INNER JOIN habitaciones h ON r.id_habitacion = h.id_habitacion
    INNER JOIN hoteles ht ON h.id_hotel = ht.id_hotel
    WHERE r.id_usuario = ? AND r.activo = 1
    ORDER BY r.fecha_inicio DESC
";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();

$reservas = [];
while ($row = $resultado->fetch_assoc()) {
    $reservas[] = $row;
}

$stmt->close();
$conexion->close();
