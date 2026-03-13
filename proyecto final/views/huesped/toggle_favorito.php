<?php
// D:\7mo\proyecto final\views\huesped\toggle_favorito.php
session_start();
require_once '../../config/conexion.php';

header('Content-Type: application/json');

// Verificar que el usuario sea huésped (rol 2)
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 2) {
    echo json_encode(['success' => false, 'mensaje' => 'No autorizado']);
    exit();
}

$action = $_GET['action'] ?? '';
$id_hotel = $_GET['id'] ?? 0;
$id_usuario = $_SESSION['usuario']['id_usuario'];

$conn = obtenerConexion();

if ($action == 'toggle') {
    // Verificar si ya existe
    $check = $conn->prepare("SELECT id_favorito FROM favoritos WHERE id_usuario = ? AND id_hotel = ?");
    $check->bind_param("ii", $id_usuario, $id_hotel);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows > 0) {
        // Quitar de favoritos
        $delete = $conn->prepare("DELETE FROM favoritos WHERE id_usuario = ? AND id_hotel = ?");
        $delete->bind_param("ii", $id_usuario, $id_hotel);
        $delete->execute();
        echo json_encode(['success' => true, 'es_favorito' => false, 'mensaje' => 'Hotel eliminado de favoritos']);
    } else {
        // Agregar a favoritos
        $insert = $conn->prepare("INSERT INTO favoritos (id_usuario, id_hotel, fecha_agregado) VALUES (?, ?, NOW())");
        $insert->bind_param("ii", $id_usuario, $id_hotel);
        $insert->execute();
        echo json_encode(['success' => true, 'es_favorito' => true, 'mensaje' => 'Hotel agregado a favoritos']);
    }
} else {
    echo json_encode(['success' => false, 'mensaje' => 'Acción no válida']);
}
?>