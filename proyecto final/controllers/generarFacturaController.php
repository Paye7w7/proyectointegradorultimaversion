<?php
session_start();
require_once '../config/conexion.php';

$conexion = obtenerConexion();

if (!isset($_GET['id_pago'])) {
    header("Location: ../views/huesped/index.php?error=factura_sin_pago");
    exit();
}

$id_pago = intval($_GET['id_pago']);

// Verificar si la factura ya existe
$sqlExiste = "SELECT id_factura FROM facturas WHERE id_pago = ?";
$stmt = $conexion->prepare($sqlExiste);
$stmt->bind_param("i", $id_pago);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    // Insertar nueva factura
    $sqlInsert = "INSERT INTO facturas (id_pago, activo, fecha) VALUES (?, 1, NOW())";
    $stmtInsert = $conexion->prepare($sqlInsert);
    $stmtInsert->bind_param("i", $id_pago);
    $stmtInsert->execute();
}

// Redirigir a la vista de la factura
header("Location: ../views/huesped/factura.php?id_pago=" . $id_pago);
exit();
