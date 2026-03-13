<?php
session_start();
include_once __DIR__ . '/../config/conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../auth/login.php");
    exit;
}

$conexion = obtenerConexion();
$id_usuario = $_SESSION['id_usuario'];

// Consulta corregida con el JOIN correcto
$sql = "SELECT p.id_pago, p.metodo_pago, p.fecha, p.estado, p.codigo_pago_fisico,
               r.id_reservas, r.monto_total, r.fecha_inicio, r.fecha_fin, 
               h.nombre AS nombre_hotel, hab.numero_habitacion
        FROM pagos p
        JOIN reservas r ON r.id_reservas = p.id_reserva
        JOIN habitaciones hab ON hab.id_habitacion = r.id_habitacion
        JOIN hoteles h ON h.id_hotel = hab.id_hotel
        WHERE r.id_usuario = ? AND p.activo = 1
        ORDER BY p.fecha DESC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();

$pagos = [];
while ($fila = $resultado->fetch_assoc()) {
    $pagos[] = $fila;
}
