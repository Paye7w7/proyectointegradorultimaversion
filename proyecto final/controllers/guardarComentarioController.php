<?php
require_once '../config/conexion.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_usuario = intval($_POST['id_usuario']);
    $id_hotel = intval($_POST['id_hotel']);
    $comentario = trim($_POST['comentario']);
    $calificacion = intval($_POST['calificacion']);

    if ($comentario && $calificacion >= 1 && $calificacion <= 5) {
        $conexion = obtenerConexion();

        // Insertar en comentarios incluyendo el campo comentario
        $sqlComentario = "INSERT INTO comentarios (activo, id_usuario, calificacion, fecha, comentario) VALUES (1, ?, ?, NOW(), ?)";
        $stmt = $conexion->prepare($sqlComentario);
        $stmt->bind_param("iis", $id_usuario, $calificacion, $comentario);
        $stmt->execute();

        $id_comentario = $conexion->insert_id;
        $stmt->close();

        // Insertar en la tabla pivote hoteles_comentario
        $sqlPivote = "INSERT INTO hoteles_comentario (id_hotel, id_comentario) VALUES (?, ?)";
        $stmt2 = $conexion->prepare($sqlPivote);
        $stmt2->bind_param("ii", $id_hotel, $id_comentario);
        $stmt2->execute();
        $stmt2->close();

        $conexion->close();

        header("Location: ../views/huesped/hotel.php?id_hotel=$id_hotel&comentario=ok");
        exit();
    } else {
        header("Location: ../views/huesped/hotel.php?id_hotel=$id_hotel&error=1");
        exit();
    }
}
?>
