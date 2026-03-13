<?php
session_start();
require_once '../config/conexion.php';

$conexion = obtenerConexion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['pagar'])) {
        $id_reserva = intval($_POST['id_reserva']);
        $metodo_pago = trim($_POST['metodo_pago']);

        if (empty($metodo_pago)) {
            echo "Debe seleccionar un método de pago.";
            exit();
        }

        // Insertar nuevo pago
        $sql = "INSERT INTO pagos (metodo_pago, id_reserva, activo, fecha, estado)
                VALUES (?, ?, 1, NOW(), 'pagado')";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("si", $metodo_pago, $id_reserva);

        if ($stmt->execute()) {
            $id_pago = $stmt->insert_id;

            // Actualizar estado de la reserva a 'realizada'
            $stmtUpdateReserva = $conexion->prepare("UPDATE reservas SET estado = 'realizada' WHERE id_reservas = ?");
            $stmtUpdateReserva->bind_param("i", $id_reserva);
            $stmtUpdateReserva->execute();

            header("Location: ../views/huesped/pago.php?id_reserva=$id_reserva&id_pago=$id_pago&pago=exito");
            exit();
        } else {
            echo "Error al procesar el pago: " . $conexion->error;
        }
    } elseif (isset($_POST['cancelar'])) {
        $id_reserva = intval($_POST['id_reserva']);

        // Obtener id_habitacion de la reserva para liberar la habitación
        $stmtHab = $conexion->prepare("SELECT id_habitacion FROM reservas WHERE id_reservas = ?");
        $stmtHab->bind_param("i", $id_reserva);
        $stmtHab->execute();
        $resultado = $stmtHab->get_result();

        if ($resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();
            $id_habitacion = $fila['id_habitacion'];

            // Cambiar estado de la habitación a 'libre'
            $stmtUpdateHab = $conexion->prepare("UPDATE habitaciones SET estado = 'libre' WHERE id_habitacion = ?");
            $stmtUpdateHab->bind_param("i", $id_habitacion);
            $stmtUpdateHab->execute();
        }

        // Cambiar estado de la reserva a 'cancelada'
        $sql = "UPDATE reservas SET estado = 'cancelada' WHERE id_reservas = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id_reserva);

        if ($stmt->execute()) {
            header("Location: ../views/huesped/index.php?cancelacion=exito");
            exit();
        } else {
            echo "Error al cancelar la reserva: " . $conexion->error;
        }
    }
} else {
    header("HTTP/1.1 403 Forbidden");
    exit();
}
