<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

require_once __DIR__ . '/../config/conexion.php';
$conexion = obtenerConexion();

// Procesar click en "Marcar como pagado"
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['marcar_pagado'], $_POST['id_pago'])) {
    $id_pago = intval($_POST['id_pago']);
    $stmtUpd = $conexion->prepare("UPDATE pagos SET estado='pagado' WHERE id_pago=?");
    $stmtUpd->bind_param("i", $id_pago);
    $stmtUpd->execute();
    $stmtUpd->close();
    header("Location: ../views/admin/pagos.php");
    exit();
}

// Obtener lista de pagos del administrador logueado
$id_admin = $_SESSION['usuario']['id_usuario'];
$sql = "SELECT 
            p.id_pago, p.metodo_pago, p.fecha, p.estado, p.activo,
            r.monto_total, h.numero_habitacion, ht.nombre AS nombre_hotel,
            p.codigo_pago_fisico
        FROM pagos p
        INNER JOIN reservas r ON p.id_reserva = r.id_reservas
        INNER JOIN habitaciones h ON r.id_habitacion = h.id_habitacion
        INNER JOIN hoteles ht ON h.id_hotel = ht.id_hotel
        WHERE ht.id_usuario = ?
        ORDER BY p.fecha DESC";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_admin);
$stmt->execute();
$resultado = $stmt->get_result();

$pagos = [];
while ($fila = $resultado->fetch_assoc()) {
    $pagos[] = $fila;
}

$stmt->close();
$conexion->close();
