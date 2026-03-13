<?php
session_start();
require_once '../config/conexion.php';

$conexion = obtenerConexion();

// ✅ Procesar Pago Físico por AJAX
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pago_fisico'])) {
    header('Content-Type: application/json');

    $id_habitacion = intval($_POST['id_habitacion']);
    $id_usuario = intval($_POST['id_usuario']);
    $precio_noche = floatval($_POST['precio_noche']);
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];

    if ($fecha_inicio >= $fecha_fin) {
        echo json_encode(['success' => false, 'message' => 'La fecha de fin debe ser posterior a la de inicio.']);
        exit();
    }

    $inicio = new DateTime($fecha_inicio);
    $fin = new DateTime($fecha_fin);
    $noches = $inicio->diff($fin)->days;
    $monto_total = $noches * $precio_noche;

    // Insertar reserva
    $sql = "INSERT INTO reservas (fecha_inicio, fecha_fin, monto_total, estado, id_habitacion, id_usuario, activo)
            VALUES (?, ?, ?, 'realizada', ?, ?, 1)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssdii", $fecha_inicio, $fecha_fin, $monto_total, $id_habitacion, $id_usuario);

    if ($stmt->execute()) {
        $id_reserva = $stmt->insert_id;
        $conexion->query("UPDATE habitaciones SET estado = 'ocupada' WHERE id_habitacion = $id_habitacion");

        // Insertar pago físico
        $codigo_pago = rand(100000, 999999);
        $metodo = 'Pago físico';
        $estado = 'pendiente';

        $sqlPago = "INSERT INTO pagos (metodo_pago, id_reserva, activo, fecha, estado, codigo_pago_fisico)
                    VALUES (?, ?, 1, NOW(), ?, ?)";
        $stmtPago = $conexion->prepare($sqlPago);
        $stmtPago->bind_param("sisi", $metodo, $id_reserva, $estado, $codigo_pago);

        if ($stmtPago->execute()) {
            echo json_encode(['success' => true, 'codigo' => $codigo_pago]);
            exit();
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al registrar el pago físico.']);
            exit();
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al registrar la reserva.']);
        exit();
    }
}

// ✅ Procesar Reservas normales o con pago online
if ($_SERVER['REQUEST_METHOD'] == 'POST' && (isset($_POST['reservar']) || isset($_POST['pagar']))) {
    $id_habitacion = intval($_POST['id_habitacion']);
    $id_usuario = intval($_POST['id_usuario']);
    $precio_noche = floatval($_POST['precio_noche']);
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];

    if ($fecha_inicio >= $fecha_fin) {
        echo "La fecha de fin debe ser posterior a la fecha de inicio.";
        exit();
    }

    $inicio = new DateTime($fecha_inicio);
    $fin = new DateTime($fecha_fin);
    $noches = $inicio->diff($fin)->days;
    $monto_total = $noches * $precio_noche;

    $sql = "INSERT INTO reservas (fecha_inicio, fecha_fin, monto_total, estado, id_habitacion, id_usuario, activo)
            VALUES (?, ?, ?, 'realizada', ?, ?, 1)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssdii", $fecha_inicio, $fecha_fin, $monto_total, $id_habitacion, $id_usuario);

    if ($stmt->execute()) {
        $id_reserva = $stmt->insert_id;

        $conexion->query("UPDATE habitaciones SET estado = 'ocupada' WHERE id_habitacion = $id_habitacion");

        if (isset($_POST['pagar'])) {
            header("Location: ../views/huesped/pago.php?id_reserva=" . $id_reserva);
        } else {
            header("Location: ../views/huesped/index.php?reserva=ok");
        }
        exit();
    } else {
        echo "Error al guardar la reserva: " . $conexion->error;
    }
}
