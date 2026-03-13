<?php
include_once '../../config/conexion.php';

function obtenerDatosHotel($idUsuario) {
    $conexion = obtenerConexion();

    $stmt = $conexion->prepare("SELECT * FROM hoteles WHERE id_usuario = ? AND activo = 1 LIMIT 1");
    $stmt->bind_param("i", $idUsuario);
    $stmt->execute();
    $hotel = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // Obtener servicios actuales del hotel
    $stmt = $conexion->prepare("SELECT id_servicio FROM hoteles_servicios WHERE id_hotel = ?");
    $stmt->bind_param("i", $hotel['id_hotel']);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $servicios = [];
    while ($row = $resultado->fetch_assoc()) {
        $servicios[] = $row['id_servicio'];
    }
    $stmt->close();

    $hotel['servicios'] = $servicios;
    return $hotel;
}

function obtenerServiciosDisponibles() {
    $conexion = obtenerConexion();
    $res = $conexion->query("SELECT * FROM servicios WHERE activo = 1");
    return $res->fetch_all(MYSQLI_ASSOC);
}

function obtenerTiposHotelesDisponibles() {
    $conexion = obtenerConexion();
    $res = $conexion->query("SELECT * FROM tipos_hoteles");
    return $res->fetch_all(MYSQLI_ASSOC);
}

function crearNuevoServicio($nombre) {
    $conexion = obtenerConexion();
    $stmt = $conexion->prepare("INSERT INTO servicios (nombre, activo) VALUES (?, 1)");
    $stmt->bind_param("s", $nombre);
    $stmt->execute();
    return $conexion->insert_id;
}

function actualizarHotel($data, $imagen) {
    $conexion = obtenerConexion();

    // Actualizar datos del hotel
    $stmt = $conexion->prepare("UPDATE hoteles SET nombre=?, comunidad=?, informacion=?, id_tipo_hotel=?, imagen=? WHERE id_hotel=?");
    $stmt->bind_param("sssssi", $data['nombre'], $data['comunidad'], $data['informacion'], $data['id_tipo_hotel'], $imagen, $data['id_hotel']);
    $stmt->execute();
    $stmt->close();

    // Actualizar servicios
    $conexion->query("DELETE FROM hoteles_servicios WHERE id_hotel = " . $data['id_hotel']);
    foreach ($data['servicios'] as $idServicio) {
        $conexion->query("INSERT INTO hoteles_servicios (id_hotel, id_servicio) VALUES (" . intval($data['id_hotel']) . ", " . intval($idServicio) . ")");
    }
}
?>
