<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

require_once __DIR__ . '/../config/conexion.php';
$conexion = obtenerConexion();

$id_usuario = intval($_SESSION['usuario']['id_usuario']);

$sql = "SELECT c.comentario, c.calificacion, c.fecha, c.activo,
               h.nombre AS nombre_hotel, u.nombre AS nombre_usuario
        FROM comentarios c
        INNER JOIN hoteles_comentario hc ON c.id_comentario = hc.id_comentario
        INNER JOIN hoteles h ON hc.id_hotel = h.id_hotel
        INNER JOIN usuarios u ON c.id_usuario = u.id_usuario
        WHERE h.id_usuario = ?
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
