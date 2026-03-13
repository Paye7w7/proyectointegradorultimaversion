<?php
session_start();
header('Content-Type: application/json');
include_once '../config/conexion.php';

$conexion = obtenerConexion();

$input = json_decode(file_get_contents('php://input'), true);
$pregunta = strtolower(trim($input['pregunta'] ?? ''));

// Asegúrate de que el admin esté logueado
if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['respuesta' => 'Debes iniciar sesión.']);
    exit;
}

$id_admin = $_SESSION['id_usuario'];

// Consulta base para identificar los hoteles del admin
$queryHoteles = "SELECT id_hotel FROM hoteles WHERE id_usuario = ?";
$stmtHoteles = $conexion->prepare($queryHoteles);
$stmtHoteles->bind_param("i", $id_admin);
$stmtHoteles->execute();
$resultHoteles = $stmtHoteles->get_result();

$idHoteles = [];
while ($row = $resultHoteles->fetch_assoc()) {
    $idHoteles[] = $row['id_hotel'];
}

$respuesta = "No entendí tu solicitud.";

if (str_contains($pregunta, 'reserva')) {
    $ids = implode(',', $idHoteles);
    $query = "
        SELECT r.id_reservas, r.fecha_inicio, r.fecha_fin, r.estado, u.nombre
        FROM reservas r
        JOIN habitaciones h ON r.id_habitacion = h.id_habitacion
        JOIN hoteles ho ON h.id_hotel = ho.id_hotel
        JOIN usuarios u ON r.id_usuario = u.id_usuario
        WHERE ho.id_hotel IN ($ids) AND r.activo = 1
        ORDER BY r.fecha_inicio DESC
        LIMIT 5";
    $result = $conexion->query($query);

    $reservas = [];
    while ($row = $result->fetch_assoc()) {
        $reservas[] = "Reserva #{$row['id_reservas']} de {$row['nombre']} - del {$row['fecha_inicio']} al {$row['fecha_fin']} [{$row['estado']}]";
    }

    $respuesta = count($reservas) ? implode("<br>", $reservas) : "No hay reservas recientes.";

} elseif (str_contains($pregunta, 'pago')) {
    $ids = implode(',', $idHoteles);
    $query = "
        SELECT p.id_pago, p.metodo_pago, p.estado, p.fecha
        FROM pagos p
        JOIN reservas r ON p.id_reserva = r.id_reservas
        JOIN habitaciones h ON r.id_habitacion = h.id_habitacion
        JOIN hoteles ho ON h.id_hotel = ho.id_hotel
        WHERE ho.id_hotel IN ($ids) AND p.activo = 1
        ORDER BY p.fecha DESC
        LIMIT 5";
    $result = $conexion->query($query);

    $pagos = [];
    while ($row = $result->fetch_assoc()) {
        $pagos[] = "Pago #{$row['id_pago']} - {$row['metodo_pago']} - {$row['estado']} - {$row['fecha']}";
    }

    $respuesta = count($pagos) ? implode("<br>", $pagos) : "No hay pagos recientes.";
}

echo json_encode(['respuesta' => $respuesta]);
