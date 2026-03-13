<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 2) {
    header("Location: ../views/auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_reserva = intval($_POST['id_reserva']);
    $id_habitacion = intval($_POST['id_habitacion']);
    $accion = $_POST['accion']; // 'confirmar' o 'cancelar'

    $conexion = obtenerConexion();

    if ($accion === 'confirmar') {
        // Confirmar reserva
        $sql1 = "UPDATE reservas SET estado = 'realizada' WHERE id_reservas = ?";
        $stmt1 = $conexion->prepare($sql1);
        $stmt1->bind_param("i", $id_reserva);
        $stmt1->execute();

        $sql2 = "UPDATE habitaciones SET estado = 'ocupada' WHERE id_habitacion = ?";
        $stmt2 = $conexion->prepare($sql2);
        $stmt2->bind_param("i", $id_habitacion);
        $stmt2->execute();

    } elseif ($accion === 'cancelar') {
        // Cancelar reserva
        $sql1 = "UPDATE reservas SET estado = 'cancelada' WHERE id_reservas = ?";
        $stmt1 = $conexion->prepare($sql1);
        $stmt1->bind_param("i", $id_reserva);
        $stmt1->execute();

        $sql2 = "UPDATE habitaciones SET estado = 'libre' WHERE id_habitacion = ?";
        $stmt2 = $conexion->prepare($sql2);
        $stmt2->bind_param("i", $id_habitacion);
        $stmt2->execute();
    }

    $stmt1->close();
    $stmt2->close();
    $conexion->close();

    header("Location: ../views/huesped/mis-reservas.php?accion=ok");
    exit();
} else {
    header("Location: ../views/huesped/mis-reservas.php");
    exit();
}
